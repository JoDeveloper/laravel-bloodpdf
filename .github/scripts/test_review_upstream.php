<?php

declare(strict_types=1);

require __DIR__.'/update_workers.php';

function test_assert(bool $condition, string $message): void
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
}

function test_same(mixed $expected, mixed $actual, string $message): void
{
    test_assert($expected === $actual, $message.' Expected '.var_export($expected, true).' got '.var_export($actual, true));
}

function test_output(string $key): mixed
{
    $lines = file('output', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach (array_reverse($lines) as $line) {
        [$name, $value] = array_pad(explode('=', $line, 2), 2, '');
        if ($name === $key) {
            return json_decode($value, true, flags: JSON_THROW_ON_ERROR);
        }
    }
    throw new RuntimeException("Missing output {$key}.");
}

function with_test_environment(callable $callback): void
{
    $root = getcwd();
    $directory = sys_get_temp_dir().'/bloodpdf-review-'.bin2hex(random_bytes(6));
    mkdir($directory.'/package/engine/core', 0777, true);
    file_put_contents($directory.'/package/engine/core/package.blood', 'version: "1.5.2"');
    file_put_contents($directory.'/output', '');
    chdir($directory);
    $previous = [];
    foreach (['GITHUB_OUTPUT' => $directory.'/output', 'GITHUB_RUN_ID' => '1', 'GITHUB_REPOSITORY' => 'JoDeveloper/laravel-bloodpdf', 'SOURCE_REF' => '', 'CANDIDATE_TAG' => '', 'CHECKS' => '', 'GITHUB_EVENT_NAME' => 'schedule', 'GITHUB_REF' => 'refs/heads/main', 'GITHUB_SHA' => str_repeat('a', 40), 'TIMINGS' => '', 'PATCH_SHA256' => '', 'WORKERS_SHA256' => ''] as $key => $value) {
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
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($iterator as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($directory);
    }
}

$tests = [];
$tests['command runner returns child output and exit status'] = static function (): void {
    $payload = str_repeat('x', 131072);
    foreach ([null, 5.0] as $timeout) {
        $actual = command_result([PHP_BINARY, '-r', 'echo stream_get_contents(STDIN); fwrite(STDERR, "test"); exit(3);'], null, $payload, $timeout);
        test_assert([3, $payload, 'test'] === $actual, 'Child process status or streams changed.');
    }
};
$tests['stable tag validation'] = static function (): void {
    test_same([1, 5, 4], stable_version('v1.5.4'), 'stable version');
    try {
        stable_version('main');
        throw new RuntimeException('Invalid tag was accepted.');
    } catch (InvalidArgumentException) {
    }
};
$tests['workflow remains scheduled and push-triggered'] = static function (): void {
    $workflow = file_get_contents(dirname(__DIR__).'/workflows/upstream.yml');
    test_assert(str_contains($workflow, 'branches: [main]'), 'workflow push trigger');
    test_assert(str_contains($workflow, "cron: '17,47 * * * *'"), 'workflow schedule');
    test_assert(str_contains($workflow, 'cancel-in-progress: false'), 'workflow concurrency');
    $candidate = file_get_contents(dirname(__DIR__).'/workflows/upstream-release.yml');
    $writer = strstr($candidate, '  propose:');
    test_assert(str_contains($writer, "github.event_name == 'push'"), 'automatic push condition');
    test_assert(str_contains($writer, "github.event_name == 'schedule'"), 'schedule condition');
    test_assert(str_contains($writer, "github.ref == 'refs/heads/main'"), 'main condition');
    test_assert(! str_contains($writer, 'workflow_dispatch'), 'manual runs are read-only');
    test_assert(substr_count($candidate, 'contents: write') === 1, 'single writer');
    foreach (['build', 'bundle', 'tests', 'benchmark'] as $job) {
        test_assert(str_contains($candidate, "needs.{$job}.result == 'success'"), "missing gate for {$job}");
    }
    $workers = file_get_contents(dirname(__DIR__).'/workflows/build-workers.yml');
    foreach (WORKER_TARGETS as $target) {
        test_assert(str_contains($workers, "target: {$target}\n"), "missing build for {$target}");
    }
    test_assert(preg_match_all('/^ +sha256: [a-f0-9]{64}$/m', $workers) === 5, 'compiler checksums');
};
$tests['discovery returns ordered stable releases'] = static function (): void {
    with_test_environment(static function (): void {
        $GLOBALS['review_command_runner'] = static function (array $command): array {
            return str_contains(implode(' ', $command), 'pr list')
                ? [0, '[]', '']
                : [0, "v1.5.4\nv1.5.1\nv1.5.3\nv1.5.3\nv1.5.10\nv1.6.0-beta\n", ''];
        };
        discover();
        test_same([['tag' => 'v1.5.3'], ['tag' => 'v1.5.4'], ['tag' => 'v1.5.10']], test_output('matrix')['include'], 'candidate matrix');
        test_same(true, test_output('has_candidates'), 'candidate flag');
        unset($GLOBALS['review_command_runner']);
    });
};
$tests['existing reports and pull requests are skipped'] = static function (): void {
    with_test_environment(static function (string $directory): void {
        mkdir($directory.'/docs/upstream-reviews', 0777, true);
        touch($directory.'/docs/upstream-reviews/v1.5.4.md');
        $GLOBALS['review_command_runner'] = static function (array $command): array {
            return [0, str_contains(implode(' ', $command), 'pr list') ? '[{"number":1}]' : "v1.5.3\nv1.5.4\n", ''];
        };
        discover();
        test_same(false, test_output('has_candidates'), 'empty candidate flag');
        unset($GLOBALS['review_command_runner']);
    });
};
$tests['manual discovery validates refs'] = static function (): void {
    with_test_environment(static function (): void {
        putenv('SOURCE_REF=v1.8.1');
        putenv('CANDIDATE_TAG=v1.5.4');
        $GLOBALS['review_command_runner'] = static fn (): array => [0, '', ''];
        discover();
        test_same([['tag' => 'v1.5.4']], test_output('matrix')['include'], 'manual matrix');
        foreach (['main', '0'] as $ref) {
            putenv('SOURCE_REF='.$ref);
            try {
                discover();
                throw new RuntimeException('Invalid source ref was accepted.');
            } catch (InvalidArgumentException) {
            }
        }
        unset($GLOBALS['review_command_runner']);
    });
};
$tests['inspection reports conflicts without applying a partial patch'] = static function (): void {
    with_test_environment(static function (string $directory): void {
        command(['git', 'init', '-q', 'package']);
        $core = $directory.'/package/engine/core/';
        $patch = '';
        foreach (['core/layout.blood', 'core/pdf.blood', 'core/engine_test.blood', 'cli/example.blood'] as $file) {
            $patch .= "diff --git a/{$file} b/{$file}\n--- a/{$file}\n+++ b/{$file}\n@@ -1 +1 @@\n-old\n+new\n";
        }
        file_put_contents($core.'layout.blood', "old\n");
        file_put_contents($core.'pdf.blood', "local\n");
        file_put_contents($core.'engine_test.blood', "local\n");
        putenv('CANDIDATE_TAG=v1.5.4');
        inspect($patch);
        test_same('conflict', test_output('review')['status'], 'inspection status');
        test_same(['engine/core/engine_test.blood', 'engine/core/pdf.blood'], test_output('review')['conflicts'], 'conflict paths');
        test_same("old\n", file_get_contents($core.'layout.blood'), 'partial patch');
        file_put_contents($core.'pdf.blood', "old\n");
        file_put_contents($core.'engine_test.blood', "old\n");
        inspect($patch);
        test_same('applied', test_output('review')['status'], 'clean patch');
        test_same("new\n", file_get_contents($core.'layout.blood'), 'applied content');
    });
};
$tests['reports escape paths and keep one report per release'] = static function (): void {
    with_test_environment(static function (): void {
        $data = ['base' => 'v1.5.2', 'candidate' => 'v1.5.4', 'status' => 'conflict', 'paths' => ['engine/core/<bad>.blood'], 'conflicts' => ['engine/core/<bad>.blood']];
        foreach (['v1.5.3', 'v1.5.4'] as $tag) {
            $data['candidate'] = $tag;
            putenv('REVIEW='.json_encode($data, JSON_THROW_ON_ERROR));
            report();
            $content = file_get_contents('upstream-review-'.$tag.'.md');
            test_assert(str_contains($content, 'Review BloodPDF '.$tag), 'report title');
            test_assert(str_contains($content, 'engine/core/_bad_.blood'), 'escaped path');
            test_assert(! str_contains($content, '<bad>'), 'raw path');
        }
    });
};
$tests['only complete worker sets can be bundled'] = static function (): void {
    foreach ([false, true] as $complete) {
        with_test_environment(static function () use ($complete): void {
            foreach (WORKER_TARGETS as $target) {
                if (! $complete && $target === 'macos-x64') {
                    continue;
                }
                $dir = 'incoming/v1.5.4-worker-'.$target;
                mkdir($dir, 0755, true);
                file_put_contents($dir.'/bloodpdf-'.$target, $target);
            }
            try {
                assemble_workers('v1.5.4');
                test_assert($complete, 'incomplete set was bundled');
            } catch (RuntimeException $e) {
                test_assert(! $complete && str_contains($e->getMessage(), 'macos-x64'), 'unexpected assembly failure');
                test_assert(! file_exists('workers.tar'), 'partial bundle published');

                return;
            }
            $hash = hash_file('sha256', 'workers.tar');
            verify_artifact('workers.tar', $hash);
            install_workers('workers.tar', $hash);
            command(['tar', '-cf', 'wrong.tar', 'resources/SHA256SUMS']);
            try {
                install_workers('wrong.tar', hash_file('sha256', 'wrong.tar'));
                throw new LogicException('incomplete tar accepted');
            } catch (RuntimeException $e) {
                test_assert(str_contains($e->getMessage(), 'regular worker files'), 'archive allowlist');
            }
            test_same(5, count(file('resources/SHA256SUMS')), 'checksum count');
            test_same(6, count(explode("\n", trim(command(['tar', '-tf', 'workers.tar'])))), 'archive member count');
            file_put_contents('workers.tar', 'changed', FILE_APPEND);
            try {
                verify_artifact('workers.tar', $hash);
                throw new LogicException('changed archive accepted');
            } catch (RuntimeException $e) {
                test_assert(str_contains($e->getMessage(), 'mismatched'), 'digest check');
            }
        });
    }
};
$tests['only fully tested automatic runs propose code and binaries'] = static function (): void {
    foreach (['success', 'conflict', 'failed', 'manual', 'stale', 'tampered', 'invalid-time'] as $scenario) {
        with_test_environment(static function () use ($scenario): void {
            $status = $scenario === 'conflict' ? 'conflict' : 'applied';
            $data = ['base' => 'v1.5.2', 'candidate' => 'v1.5.4', 'commit' => str_repeat('b', 40), 'status' => $status, 'paths' => ['engine/core/src/layout.blood'], 'conflicts' => []];
            putenv('REVIEW='.json_encode($data, JSON_THROW_ON_ERROR));
            putenv('CHECKS='.($scenario === 'failed' ? 'blocked' : 'success'));
            putenv('TIMINGS='.($scenario === 'invalid-time' ? '[0,1]' : '[12.3,11.9]'));
            putenv('CANDIDATE_TAG=v1.5.4');
            if ($scenario === 'manual') {
                putenv('GITHUB_EVENT_NAME=workflow_dispatch');
            }
            mkdir('artifacts');
            file_put_contents('artifacts/candidate.patch', 'patch');
            file_put_contents('artifacts/workers.tar', 'workers');
            putenv('PATCH_SHA256='.hash('sha256', $scenario === 'tampered' ? 'other' : 'patch'));
            putenv('WORKERS_SHA256='.hash('sha256', 'workers'));
            $members = ['resources/SHA256SUMS'];
            $hashes = '';
            mkdir('resources/bin', 0755, true);
            foreach (WORKER_TARGETS as $target) {
                $file = 'resources/bin/bloodpdf-'.$target;
                $members[] = $file;
                file_put_contents($file, $target);
                $hashes .= hash('sha256', $target).'  '.basename($file)."\n";
            }
            file_put_contents('resources/SHA256SUMS', $hashes);
            $calls = [];
            $GLOBALS['review_command_runner'] = static function (array $command) use (&$calls, $scenario, $members): string {
                $line = implode(' ', $command);
                $calls[] = $line;

                return match (true) {
                    str_starts_with($line, 'gh pr list') => '[]',
                    $line === 'tar -tf artifacts/workers.tar' => implode("\n", $members),
                    $line === 'tar -tvf artifacts/workers.tar' => str_repeat("-rw\n", count($members)),
                    $line === 'git rev-parse HEAD' => getenv('GITHUB_SHA'),
                    $line === 'git ls-remote --heads origin refs/heads/main' => ($scenario === 'stale' ? 'changed' : getenv('GITHUB_SHA'))."\trefs/heads/main\n",
                    default => '',
                };
            };
            try {
                propose_update();
                test_assert(in_array($scenario, ['success', 'failed', 'conflict'], true), "unexpected PR for {$scenario}");
                $ready = $scenario === 'success';
                $log = implode("\n", $calls);
                test_assert(str_contains($log, 'gh pr create '), 'missing PR');
                test_same(! $ready, str_contains($log, 'gh pr create --draft'), 'PR state');
                test_same($ready, str_contains($log, 'git apply --index'), 'source gate');
                test_same($ready, str_contains($log, 'tar -xf'), 'bundle gate');
                test_assert(str_contains($log, 'git push origin HEAD:refs/heads/automation/bloodpdf-v1.5.4'), 'destination branch');
                test_assert(! str_contains($log, 'pr merge'), 'unexpected merge');
            } catch (RuntimeException $e) {
                test_assert(in_array($scenario, ['manual', 'stale', 'tampered', 'invalid-time'], true), $e->getMessage());
                test_assert(! str_contains(implode("\n", $calls), 'git push'), 'unexpected write');
            } finally {
                unset($GLOBALS['review_command_runner']);
            }
        });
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
