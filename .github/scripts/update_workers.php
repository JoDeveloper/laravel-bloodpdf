<?php

declare(strict_types=1);

require_once __DIR__.'/review_upstream.php';

const WORKER_TARGETS = ['linux-arm64', 'linux-x64', 'macos-arm64', 'macos-x64', 'windows-x64.exe'];

/** Collect one executable from each isolated build. Never fall back to an old packaged worker. */
function assemble_workers(string $tag): void
{
    $prefix = '';
    if ($tag !== '') {
        stable_version($tag);
        $prefix = $tag.'-';
    }
    if (! mkdir('resources/bin', 0755, true)) {
        throw new RuntimeException('Expected an empty staging area.');
    }
    $files = [];
    $checksums = '';
    foreach (WORKER_TARGETS as $target) {
        $name = 'bloodpdf-'.$target;
        $directory = 'incoming/'.$prefix.'worker-'.$target;
        $source = $directory.'/'.$name;
        if (! is_dir($directory) || is_link($directory) || scandir($directory) !== ['.', '..', $name]
            || ! is_file($source) || is_link($source) || ! filesize($source)) {
            throw new RuntimeException('Missing or invalid worker artifact for '.$target);
        }
        $file = 'resources/bin/'.$name;
        if (! copy($source, $file) || ! chmod($file, 0755)) {
            throw new RuntimeException('Could not stage '.$target);
        }
        $files[] = $file;
        $checksums .= hash_file('sha256', $file).'  '.$name."\n";
    }
    if (file_put_contents('resources/SHA256SUMS', $checksums) !== strlen($checksums)) {
        throw new RuntimeException('Could not write worker checksums.');
    }
    command(['tar', '-cf', 'workers.tar', 'resources/SHA256SUMS', ...$files]);
    write_output('workers_sha256', hash_file('sha256', 'workers.tar'));
}

function verify_artifact(string $file, string $sha256): void
{
    if (! preg_match('/^[0-9a-f]{64}$/D', $sha256) || ! is_file($file) || is_link($file)
        || ! hash_equals($sha256, hash_file('sha256', $file))) {
        throw new RuntimeException('Missing or mismatched artifact: '.$file);
    }
}

/** Validate the archive independently before extracting into a privileged checkout. */
function install_workers(string $archive, string $workersHash): void
{
    verify_artifact($archive, $workersHash);
    $expected = ['resources/SHA256SUMS'];
    foreach (WORKER_TARGETS as $target) {
        $expected[] = 'resources/bin/bloodpdf-'.$target;
    }
    $paths = preg_split('/\R/', rtrim(command(['tar', '-tf', $archive]), "\r\n"));
    $listing = command(['tar', '-tvf', $archive]);
    if ($paths !== $expected || preg_match_all('/^-/m', $listing) !== count($expected)) {
        throw new RuntimeException('Expected only the checksum manifest and five regular worker files.');
    }
    command(['tar', '-xf', $archive]);
    $checksums = '';
    foreach (WORKER_TARGETS as $target) {
        $file = 'resources/bin/bloodpdf-'.$target;
        if (is_link($file) || ! is_file($file) || ! filesize($file)) {
            throw new RuntimeException('Invalid worker file for '.$target);
        }
        $checksums .= hash_file('sha256', $file).'  '.basename($file)."\n";
    }
    if (file_get_contents('resources/SHA256SUMS') !== $checksums) {
        throw new RuntimeException('Worker checksum mismatch.');
    }
}

/** The writer uses only artifacts pinned by the read-only merge and assembly jobs. */
function stage_upgrade(string $patchHash, string $workersHash): void
{
    verify_artifact('artifacts/candidate.patch', $patchHash);
    install_workers('artifacts/workers.tar', $workersHash);
    command(['git', 'apply', '--index', 'artifacts/candidate.patch']);
    $files = array_map(static fn (string $target) => 'resources/bin/bloodpdf-'.$target, WORKER_TARGETS);
    command(['git', 'add', '--chmod=+x', '--', ...$files]);
    command(['git', 'add', '--', 'resources/SHA256SUMS']);
}

function propose_update(): void
{
    $tag = (string) getenv('CANDIDATE_TAG');
    stable_version($tag);
    if (! in_array(getenv('GITHUB_EVENT_NAME'), ['schedule', 'push'], true) || getenv('GITHUB_REF') !== 'refs/heads/main') {
        throw new RuntimeException('Only automatic runs on main may open pull requests.');
    }
    if (reviewed($tag)) {
        echo "Already reviewed {$tag}.\n";

        return;
    }
    $sha = trim(command(['git', 'rev-parse', 'HEAD']));
    $main = command(['git', 'ls-remote', '--heads', 'origin', 'refs/heads/main']);
    if ($sha !== getenv('GITHUB_SHA') || ! str_starts_with($main, $sha."\t")) {
        throw new RuntimeException('Main changed during testing. The next run will start from the new commit.');
    }
    $data = review_data();
    if ($data['candidate'] !== $tag) {
        throw new RuntimeException('Wrong release in the merge report.');
    }
    $markdown = render_report($data);
    $ready = $data['status'] === 'applied' && $data['timings'] !== null;
    if ($ready) {
        stage_upgrade((string) getenv('PATCH_SHA256'), (string) getenv('WORKERS_SHA256'));
    }
    $branch = 'automation/bloodpdf-'.$tag;
    $target = 'docs/upstream-reviews/'.$tag.'.md';
    if (! is_dir(dirname($target))) {
        mkdir(dirname($target), 0755, true);
    }
    if (file_put_contents($target, $markdown) !== strlen($markdown)) {
        throw new RuntimeException('Could not write the review report.');
    }
    command(['git', 'add', '--', $target]);
    $title = ($ready ? 'Upgrade to BloodPDF ' : 'Review BloodPDF ').$tag;
    // A failed PR creation can leave a branch behind. Reuse only the identical tested tree.
    if (trim(command(['git', 'ls-remote', '--heads', 'origin', 'refs/heads/'.$branch])) !== '') {
        command(['git', 'fetch', 'origin', 'refs/heads/'.$branch]);
        if (command(['git', 'rev-parse', 'FETCH_HEAD^']) !== $sha."\n"
            || command(['git', 'rev-parse', 'FETCH_HEAD^{tree}']) !== command(['git', 'write-tree'])) {
            throw new RuntimeException('The update branch already exists with different content. Review it manually.');
        }
    } else {
        command(['git', '-c', 'user.name=github-actions[bot]', '-c', 'user.email=41898282+github-actions[bot]@users.noreply.github.com', 'commit', '-m', $title]);
        command(['git', 'push', 'origin', 'HEAD:refs/heads/'.$branch]);
    }
    echo command(['gh', 'pr', 'create', ...($ready ? [] : ['--draft']), '--base', 'main', '--head', $branch, '--title', $title, '--body-file', $target]);
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    match ($argv[1] ?? '') {
        'assemble' => assemble_workers((string) getenv('CANDIDATE_TAG')),
        'stage' => stage_upgrade((string) getenv('PATCH_SHA256'), (string) getenv('WORKERS_SHA256')),
        'propose' => propose_update(),
        default => throw new InvalidArgumentException('Expected assemble, stage or propose.'),
    };
}
