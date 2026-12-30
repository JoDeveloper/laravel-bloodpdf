<?php

declare(strict_types=1);

require_once __DIR__.'/review_upstream.php';

/** Fetch just the two release snapshots. Never run upstream scripts or import their workspace. */
function fetch_snapshot(string $directory, string $tag): string
{
    stable_version($tag);
    command([
        'git', 'clone', '--no-checkout', '--depth=1', '--filter=blob:none', '--single-branch',
        '--branch', $tag, 'https://github.com/'.UPSTREAM_REPOSITORY.'.git', $directory,
    ]);
    $commit = trim(command(['git', 'rev-parse', '--verify', 'refs/tags/'.$tag.'^{commit}'], $directory));
    restore_snapshot($directory, $commit);

    return $commit;
}

function restore_snapshot(string $directory, string $commit): void
{
    $paths = ['core', 'LICENSE', 'workspace.blood'];
    $tree = command(['git', 'ls-tree', '-rz', $commit, '--', ...$paths], $directory);
    foreach (explode("\0", rtrim($tree, "\0")) as $entry) {
        if (! preg_match('~^100644 blob [a-f0-9]{40}\t(?:LICENSE|workspace\.blood|core/(?:package|src/[a-zA-Z0-9_]+)\.blood)$~D', $entry)) {
            throw new RuntimeException('Upstream contains an unexpected file, mode or path. Inspect the release manually.');
        }
    }
    command(['git', 'restore', '--source='.$commit, '--worktree', '--', ...$paths], $directory);
}

function read_source(string $file): string
{
    if (! is_file($file) || is_link($file) || ($text = file_get_contents($file)) === false || str_contains($text, "\0")) {
        throw new RuntimeException("Expected a regular text file at {$file}.");
    }

    return $text;
}

function source_files(string $directory): array
{
    $paths = [];
    foreach (glob($directory.'/core/src/*.blood') ?: [] as $file) {
        $paths['core/src/'.basename($file)] = read_source($file);
    }
    if (! $paths) {
        throw new RuntimeException('Missing BloodPDF core sources.');
    }

    return $paths;
}

/** A null value denotes a missing file. A conflicting edit never wins by default. */
function merge_source(?string $ours, ?string $base, ?string $theirs): string|false|null
{
    if ($ours === $base || $ours === $theirs) {
        return $theirs;
    }
    if ($theirs === $base) {
        return $ours;
    }
    if ($ours === null || $theirs === null || $base === null) {
        return false;
    }

    $files = [];
    try {
        foreach ([$ours, $base, $theirs] as $text) {
            $file = tmpfile();
            if (! $file || fwrite($file, $text) !== strlen($text) || ! fflush($file)) {
                throw new RuntimeException('Failed to prepare a three-way merge.');
            }
            $files[] = $file;
        }
        $paths = array_map(static fn ($file) => stream_get_meta_data($file)['uri'], $files);
        [$code, $merged, $error] = command_result(['git', 'merge-file', '-p', ...$paths]);
        if ($code < 0 || $code > 127) {
            throw new RuntimeException('Git merge failed. '.$error);
        }

        return $code === 0 ? $merged : false;
    } finally {
        foreach ($files as $file) {
            fclose($file);
        }
    }
}

function test_names(string $text): array
{
    preg_match_all('/^test\s+"(?:[^"\\\\]|\\\\.)*"/m', $text, $matches);

    return $matches[0];
}

function toolchain(string $directory): string
{
    if (! preg_match('/^\s*toolchain:\s*"([0-9.]+)"\s*$/m', read_source($directory.'/workspace.blood'), $match)) {
        throw new RuntimeException('Unable to determine the Blood toolchain.');
    }

    return $match[1];
}

function bump_manifest(string $manifest, string $base, string $tag): string
{
    $result = str_replace('version: "'.substr($base, 1).'"', 'version: "'.substr($tag, 1).'"', $manifest, $count);
    if ($count !== 1) {
        throw new RuntimeException('Embedded package versions must match before upgrading.');
    }

    return $result;
}

/** Only stage the merged Blood core, local version pins and documentation links. */
function prepare_merge(string $base, string $tag, string $oldCommit, string $newCommit): array
{
    stable_version($base);
    if (stable_version($tag) <= stable_version($base) || $base !== base_version()
        || ! preg_match('/^[a-f0-9]{40}$/D', $oldCommit) || ! preg_match('/^[a-f0-9]{40}$/D', $newCommit)) {
        throw new InvalidArgumentException('Expected a newer stable release with pinned commits.');
    }
    $old = source_files('upstream-base');
    $new = source_files('upstream-next');
    $local = source_files(package_path('engine'));
    $changes = [];
    $conflicts = [];
    $paths = [];
    $tree = 'https://github.com/'.UPSTREAM_REPOSITORY.'/tree/';
    $engineReadme = str_replace(
        '[BloodPDF '.substr($base, 1).']('.$tree.$oldCommit.')',
        '[BloodPDF '.substr($tag, 1).']('.$tree.$newCommit.')',
        read_source(package_path('engine/README.md')), $count,
    );
    if ($count !== 1) {
        $conflicts[] = 'engine/README.md';
    }
    if (read_source('upstream-next/LICENSE') !== read_source(package_path('engine/LICENSE'))) {
        $conflicts[] = 'engine/LICENSE';
    }
    if (toolchain('upstream-next') !== toolchain(package_path('engine'))) {
        $conflicts[] = 'engine/workspace.blood';
    }
    $manifest = read_source(package_path('engine/core/package.blood'));
    $updated = bump_manifest($manifest, $base, $tag);
    if (read_source('upstream-base/core/package.blood') !== $manifest || read_source('upstream-next/core/package.blood') !== $updated) {
        // A changed dependency, capability or entry point needs a maintainer.
        $conflicts[] = 'engine/core/package.blood';
    }
    foreach (array_keys($old + $new) as $file) {
        $original = $old[$file] ?? null;
        $next = $new[$file] ?? null;
        $ours = $local[$file] ?? null;
        if ($original === $next) {
            continue;
        }
        $path = 'engine/'.$file;
        $paths[] = $path;
        $merged = merge_source($ours, $original, $next);
        if ($merged === false || array_diff(test_names($ours ?? ''), test_names($merged ?? ''))
            || array_diff(test_names($next ?? ''), test_names($merged ?? ''))) {
            $conflicts[] = $path;
        } elseif ($merged !== $ours) {
            $changes[$path] = $merged;
        }
    }

    $report = [
        'base' => $base, 'candidate' => $tag, 'commit' => $newCommit, 'paths' => $paths,
        'status' => $conflicts ? 'conflict' : 'applied', 'conflicts' => $conflicts,
    ];
    if ($conflicts) {
        return $report;
    }
    $changes['engine/core/package.blood'] = $updated;
    $changes['engine/worker/package.blood'] = bump_manifest(read_source(package_path('engine/worker/package.blood')), $base, $tag);
    $changes['engine/README.md'] = $engineReadme;
    $release = 'https://github.com/'.UPSTREAM_REPOSITORY.'/releases/tag/';
    foreach (['README.md', 'docs/rendering.md'] as $file) {
        $changes[$file] = str_replace(
            '[BloodPDF '.substr($base, 1).']('.$release.$base.')',
            '[BloodPDF '.substr($tag, 1).']('.$release.$tag.')',
            read_source(package_path($file)),
        );
    }

    foreach ($changes as $path => $text) {
        $file = package_path($path);
        if (is_link($file) || ($text === null ? ! unlink($file) : file_put_contents($file, $text) !== strlen($text))) {
            throw new RuntimeException("Could not update {$path}.");
        }
    }
    command(['git', 'add', '--', ...array_keys($changes)], package_path());
    $patch = command(['git', 'diff', '--cached', '--no-renames', '--full-index', '--binary'], package_path());
    if ($patch === '' || file_put_contents('candidate.patch', $patch) !== strlen($patch)) {
        throw new RuntimeException('Could not export the merged source patch.');
    }
    write_output('patch_sha256', hash('sha256', $patch));

    return $report;
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $base = base_version();
    $tag = (string) getenv('CANDIDATE_TAG');
    $result = prepare_merge($base, $tag, fetch_snapshot('upstream-base', $base), fetch_snapshot('upstream-next', $tag));
    write_output('review', json_encode($result, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
    write_output('status', $result['status']);
    echo json_encode($result, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL;
}
