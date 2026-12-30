<?php

declare(strict_types=1);

require __DIR__.'/merge_upstream.php';

function merge_test_assert(bool $condition, string $message): void
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
}

function merge_test_same(mixed $expected, mixed $actual, string $message): void
{
    merge_test_assert($expected === $actual, $message.' Expected '.var_export($expected, true).' got '.var_export($actual, true));
}

function merge_test_remove(string $path): void
{
    if (is_link($path) || is_file($path)) {
        unlink($path);

        return;
    }
    if (! is_dir($path)) {
        return;
    }
    foreach (scandir($path) ?: [] as $name) {
        if ($name !== '.' && $name !== '..') {
            merge_test_remove($path.'/'.$name);
        }
    }
    rmdir($path);
}

function merge_test_write(string $path, string $contents): void
{
    $parent = dirname($path);
    if (! is_dir($parent)) {
        mkdir($parent, 0777, true);
    }
    merge_test_same(strlen($contents), file_put_contents($path, $contents), 'Could not write '.$path.'.');
}

function merge_test_git(string $directory, array $arguments): string
{
    return command(['git', ...$arguments], $directory);
}

/** Build the smallest package tree that exercises the guarded update path. */
function merge_test_fixture(string $directory, array $overrides = []): void
{
    $baseCore = <<<'BLOOD'
header
base
three
BLOOD;
    $nextCore = <<<'BLOOD'
upstream
base
three
BLOOD;
    $localCore = <<<'BLOOD'
header
base
custom
BLOOD;
    $baseTests = <<<'BLOOD'
header
test "base"
tail
BLOOD;
    $nextTests = <<<'BLOOD'
header
test "base"
tail
test "new"
BLOOD;
    $localTests = <<<'BLOOD'
custom-header
test "base"
tail
BLOOD;
    $basePackage = "Package {\n    name: \"bloodpdf\"\n    version: \"1.6.0\"\n    caps: []\n}\n";
    $nextPackage = "Package {\n    name: \"bloodpdf\"\n    version: \"1.7.0\"\n    caps: []\n}\n";
    $localPackage = $basePackage;
    $baseWorkspace = "Workspace {\n    members: [\"core\", \"worker\"]\n    toolchain: \"0.0.25\"\n}\n";
    $nextWorkspace = $baseWorkspace;
    $localWorkspace = $baseWorkspace;

    $baseFiles = [
        'core/src/layout.blood' => $baseCore,
        'core/src/layout_test.blood' => $baseTests,
        'core/package.blood' => $basePackage,
        'LICENSE' => "Blood license\n",
        'workspace.blood' => $baseWorkspace,
    ];
    $nextFiles = [
        'core/src/layout.blood' => $nextCore,
        'core/src/layout_test.blood' => $nextTests,
        'core/src/new.blood' => "new upstream file\n",
        'core/package.blood' => $nextPackage,
        'LICENSE' => "Blood license\n",
        'workspace.blood' => $nextWorkspace,
    ];
    $localFiles = [
        'engine/core/src/layout.blood' => $localCore,
        'engine/core/src/layout_test.blood' => $localTests,
        'engine/core/src/effects.blood' => "local custom feature\n",
        'engine/core/package.blood' => $localPackage,
        'engine/LICENSE' => "Blood license\n",
        'engine/workspace.blood' => $localWorkspace,
        'engine/worker/package.blood' => "Package {\n    name: \"bloodpdf.worker\"\n    version: \"1.6.0\"\n}\n",
        'engine/README.md' => 'Build from [BloodPDF 1.6.0](https://github.com/ilyasakin/bloodpdf/tree/'.str_repeat('a', 40).")\n",
        'README.md' => "Bundled [BloodPDF 1.6.0](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.6.0)\n",
        'docs/rendering.md' => "Bundled [BloodPDF 1.6.0](https://github.com/ilyasakin/bloodpdf/releases/tag/v1.6.0)\n",
    ];
    foreach ($overrides as $name => $value) {
        if (str_starts_with($name, 'base/')) {
            $baseFiles[substr($name, 5)] = $value;
        } elseif (str_starts_with($name, 'next/')) {
            $nextFiles[substr($name, 5)] = $value;
        } else {
            $localFiles[$name] = $value;
        }
    }
    foreach ($baseFiles as $name => $value) {
        merge_test_write($directory.'/upstream-base/'.$name, $value);
    }
    foreach ($nextFiles as $name => $value) {
        merge_test_write($directory.'/upstream-next/'.$name, $value);
    }
    foreach ($localFiles as $name => $value) {
        merge_test_write($directory.'/package/'.$name, $value);
    }
    merge_test_git($directory.'/package', ['init', '-q']);
    merge_test_git($directory.'/package', ['add', '.']);
    merge_test_git($directory.'/package', ['-c', 'user.name=Test', '-c', 'user.email=test@example.invalid', 'commit', '-qm', 'fixture']);
    merge_test_write($directory.'/output', '');
}

function merge_test_output(string $directory, string $key): string
{
    foreach (array_reverse(file($directory.'/output', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []) as $line) {
        [$name, $value] = array_pad(explode('=', $line, 2), 2, '');
        if ($name === $key) {
            return $value;
        }
    }
    throw new RuntimeException('Missing workflow output '.$key.'.');
}

function with_merge_environment(callable $callback, array $overrides = []): void
{
    $root = getcwd();
    $directory = sys_get_temp_dir().'/bloodpdf-merge-'.bin2hex(random_bytes(6));
    mkdir($directory, 0777, true);
    merge_test_fixture($directory, $overrides);
    chdir($directory);
    $previous = [];
    foreach (['GITHUB_OUTPUT' => $directory.'/output', 'GITHUB_REPOSITORY' => 'JoDeveloper/laravel-bloodpdf'] as $key => $value) {
        $previous[$key] = getenv($key);
        putenv($key.'='.$value);
    }
    try {
        $callback($directory);
    } finally {
        chdir($root);
        foreach ($previous as $key => $value) {
            putenv($key.($value === false ? '' : '='.$value));
        }
        merge_test_remove($directory);
    }
}

$tests = [];

$tests['merge_source handles clean edits, identical edits, deletions and conflicts'] = static function (): void {
    merge_test_same("ours\n", merge_source("ours\n", "base\n", "base\n"), 'ours-only edit');
    merge_test_same("theirs\n", merge_source("base\n", "base\n", "theirs\n"), 'theirs-only edit');
    merge_test_same("same\n", merge_source("same\n", "base\n", "same\n"), 'identical edit');
    merge_test_same("new\n", merge_source(null, null, "new\n"), 'new file');
    merge_test_same(false, merge_source("local deletion\n", "base\n", null), 'deletion conflict');
    merge_test_same(false, merge_source("ours\n", "base\n", "theirs\n"), 'text conflict');
    merge_test_same("ours\nbase\ntheirs\n", merge_source("ours\nbase\nthree\n", "one\nbase\nthree\n", "one\nbase\ntheirs\n"), 'independent edits');
};

$tests['prepare_merge applies a clean three-way upgrade and preserves custom files'] = static function (): void {
    with_merge_environment(static function (string $directory): void {
        $result = prepare_merge('v1.6.0', 'v1.7.0', str_repeat('a', 40), str_repeat('b', 40));
        merge_test_same('applied', $result['status'], 'clean update status');
        merge_test_same([], $result['conflicts'], 'clean update conflicts');
        merge_test_assert(str_contains(file_get_contents($directory.'/package/engine/core/src/layout.blood'), 'custom'), 'local layout change was lost');
        merge_test_assert(str_contains(file_get_contents($directory.'/package/engine/core/src/layout.blood'), 'upstream'), 'upstream layout change was lost');
        merge_test_assert(str_contains(file_get_contents($directory.'/package/engine/core/src/layout_test.blood'), 'custom-header'), 'local test file change was lost');
        merge_test_assert(str_contains(file_get_contents($directory.'/package/engine/core/src/layout_test.blood'), 'test "new"'), 'upstream test was lost');
        merge_test_assert(is_file($directory.'/package/engine/core/src/new.blood'), 'new core file was not added');
        merge_test_same("local custom feature\n", file_get_contents($directory.'/package/engine/core/src/effects.blood'), 'custom-only file changed');
        merge_test_assert(str_contains(file_get_contents($directory.'/package/engine/core/package.blood'), '1.7.0'), 'core version was not bumped');
        merge_test_assert(str_contains(file_get_contents($directory.'/package/engine/worker/package.blood'), '1.7.0'), 'worker version was not bumped');
        merge_test_assert(str_contains(file_get_contents($directory.'/package/engine/README.md'), str_repeat('b', 40)), 'engine source link was not updated');
        merge_test_assert(str_contains(file_get_contents($directory.'/package/README.md'), 'releases/tag/v1.7.0'), 'package release link was not updated');
        $patch = file_get_contents($directory.'/candidate.patch');
        merge_test_assert(is_string($patch) && $patch !== '', 'candidate patch was not written');
        merge_test_same(hash('sha256', $patch), merge_test_output($directory, 'patch_sha256'), 'patch digest');
    });
};

$tests['prepare_merge returns a conflict without partially modifying the package'] = static function (): void {
    with_merge_environment(static function (string $directory): void {
        merge_test_write($directory.'/package/engine/core/src/layout.blood', "local\nbase\nlocal\n");
        $before = file_get_contents($directory.'/package/engine/core/src/layout.blood');
        $result = prepare_merge('v1.6.0', 'v1.7.0', str_repeat('a', 40), str_repeat('b', 40));
        merge_test_same('conflict', $result['status'], 'conflict status');
        merge_test_assert(in_array('engine/core/src/layout.blood', $result['conflicts'], true), 'conflict file was not reported');
        merge_test_same($before, file_get_contents($directory.'/package/engine/core/src/layout.blood'), 'conflict modified local source');
        merge_test_assert(! is_file($directory.'/candidate.patch'), 'conflict exported a patch');
    });
};

$tests['prepare_merge protects test removals and metadata drift'] = static function (): void {
    with_merge_environment(static function (string $directory): void {
        merge_test_write($directory.'/package/engine/README.md', 'Pinned to a different commit');
        merge_test_write($directory.'/upstream-next/core/src/layout_test.blood', "header\ntail\n");
        merge_test_write($directory.'/upstream-next/workspace.blood', "Workspace {\n    members: [\"core\"]\n    toolchain: \"0.0.26\"\n}\n");
        merge_test_write($directory.'/upstream-next/core/package.blood', "Package {\n    name: \"bloodpdf\"\n    version: \"1.7.0\"\n    caps: [.Unsafe]\n}\n");
        $result = prepare_merge('v1.6.0', 'v1.7.0', str_repeat('a', 40), str_repeat('b', 40));
        merge_test_same('conflict', $result['status'], 'metadata conflict status');
        merge_test_assert(in_array('engine/core/src/layout_test.blood', $result['conflicts'], true), 'test removal was not reported');
        merge_test_assert(in_array('engine/README.md', $result['conflicts'], true), 'base commit mismatch was not reported');
        merge_test_assert(in_array('engine/workspace.blood', $result['conflicts'], true), 'toolchain drift was not reported');
        merge_test_assert(in_array('engine/core/package.blood', $result['conflicts'], true), 'capability drift was not reported');
        merge_test_assert(! is_file($directory.'/candidate.patch'), 'metadata conflict exported a patch');
    });
};

$tests['restore_snapshot rejects symlinks and unexpected modes'] = static function (): void {
    $root = getcwd();
    $directory = sys_get_temp_dir().'/bloodpdf-snapshot-'.bin2hex(random_bytes(6));
    mkdir($directory.'/repo/core/src', 0777, true);
    merge_test_write($directory.'/repo/core/package.blood', "Package {}\n");
    merge_test_write($directory.'/repo/LICENSE', "license\n");
    merge_test_write($directory.'/repo/workspace.blood', "Workspace {}\n");
    merge_test_write($directory.'/repo/core/src/regular.blood', "ok\n");
    symlink('regular.blood', $directory.'/repo/core/src/link.blood');
    merge_test_git($directory.'/repo', ['init', '-q']);
    merge_test_git($directory.'/repo', ['add', '.']);
    merge_test_git($directory.'/repo', ['-c', 'user.name=Test', '-c', 'user.email=test@example.invalid', 'commit', '-qm', 'snapshot']);
    $commit = trim(merge_test_git($directory.'/repo', ['rev-parse', 'HEAD']));
    try {
        restore_snapshot($directory.'/repo', $commit);
        throw new RuntimeException('Symlink snapshot was accepted.');
    } catch (RuntimeException $exception) {
        merge_test_assert(str_contains($exception->getMessage(), 'unexpected file'), 'wrong symlink error');
    } finally {
        chdir($root);
        merge_test_remove($directory);
    }
};

$passed = 0;
foreach ($tests as $name => $test) {
    try {
        $test();
        $passed++;
        echo "ok - {$name}\n";
    } catch (Throwable $exception) {
        fwrite(STDERR, "not ok - {$name}: {$exception->getMessage()}\n");
        exit(1);
    }
}
echo "{$passed} tests passed\n";
