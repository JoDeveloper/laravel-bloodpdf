<?php

declare(strict_types=1);

require __DIR__.'/retry_runners.php';

function retry_test_assert(bool $condition, string $message): void
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
}

/** @return array<string, mixed> */
function retry_test_job(int $id, string $name = 'Build macos-arm64', string $conclusion = 'cancelled', array $fields = []): array
{
    return array_merge([
        'id' => $id,
        'name' => $name,
        'conclusion' => $conclusion,
        'runner_id' => 0,
        'runner_name' => '',
        'steps' => [],
        'check_run_url' => 'https://api.github.com/repos/JoDeveloper/laravel-bloodpdf/check-runs/'.$id,
    ], $fields);
}

$repository = 'JoDeveloper/laravel-bloodpdf';
putenv('GITHUB_REPOSITORY='.$repository);
$run = [
    'path' => '.github/workflows/engine.yml',
    'status' => 'completed',
    'conclusion' => 'failure',
    'head_repository' => ['full_name' => $repository],
];
$error = [
    'annotation_level' => 'failure',
    'message' => 'The job was not acquired by Runner of type hosted even after multiple attempts',
];

$check = static function (array $jobs, string $expected, array ...$annotations) use (&$run): void {
    $calls = 0;
    $api = static function (string $path, bool $paginate = false) use (&$calls, $run, $jobs, $annotations): array {
        $calls++;
        if ($calls === 1) {
            return $run;
        }
        if ($calls === 2) {
            return [['jobs' => $jobs]];
        }

        return $annotations[$calls - 3] ?? [];
    };

    retry_test_assert(retry_target(123, $api) === $expected, 'Unexpected retry target.');
};

$check([
    retry_test_job(1), retry_test_job(2, 'Build linux-x64', 'success'), retry_test_job(3, 'Test Windows x64', 'skipped'),
], 'jobs/1/rerun', [[], [$error]]);

foreach (['main', 'refs/heads/main'] as $ref) {
    $run['path'] = '.github/workflows/tests.yml@'.$ref;
    $candidate = retry_test_job(8, fields: ['check_run_url' => 'https://api.github.com/repos/owner/repo/check-runs/99']);
    $check([$candidate], 'jobs/8/rerun', [[$error]]);
}
$run['path'] = '.github/workflows/engine.yml';
foreach ([
    ['annotation_level' => 'notice', 'message' => $error['message']],
    ['annotation_level' => 'failure', 'message' => 'Internal server error'],
    ['annotation_level' => 'failure', 'message' => 'The operation was canceled.'],
] as $annotation) {
    $check([retry_test_job(1)], '', [[$annotation]]);
}
$check([
    retry_test_job(1, fields: ['runner_id' => 42]),
    retry_test_job(2, fields: ['runner_name' => 'GitHub Actions 1']),
    retry_test_job(3, 'Build linux-x64', 'failure', ['steps' => [['name' => 'PHPUnit']]]),
], '');
$check([retry_test_job(1), retry_test_job(2, 'Build linux-x64', 'failure'), retry_test_job(3, conclusion: 'success')], 'runs/123/rerun-failed-jobs', [[$error]], [[$error]]);
$broken = retry_test_job(4, 'Build linux-x64', 'failure', ['runner_id' => 42]);
$check([retry_test_job(1), retry_test_job(2, 'Build linux-x64', 'failure'), $broken], '', [[$error]], [[$error]]);
$check([retry_test_job(1), $broken], 'jobs/1/rerun', [[$error]]);
$run['path'] = '.github/workflows/upstream.yml@main';
$check([retry_test_job(1, 'review (v1.6.0)'), retry_test_job(2, 'draft-reviews (v1.6.1)', 'success')], '', [[$error]]);

foreach ([
    ['path' => '.github/workflows/retry-runners.yml'],
    ['head_repository' => null],
    ['head_repository' => ['full_name' => 'fork/example']],
    ['conclusion' => 'cancelled'],
    ['conclusion' => 'success'],
    ['status' => 'queued'],
] as $change) {
    $run['path'] = '.github/workflows/engine.yml';
    $candidateRun = $run;
    $run = array_merge($run, $change);
    $check([retry_test_job(1)], '', [[$error]]);
    $run = $candidateRun;
}
$workflow = file_get_contents(__DIR__.'/../workflows/retry-runners.yml');
retry_test_assert(is_string($workflow), 'Could not read retry workflow.');
retry_test_assert(str_contains($workflow, "if: github.event_name == 'workflow_run' && needs.inspect.outputs.target != ''"), 'Missing retry guard.');
retry_test_assert(str_contains($workflow, 'github.event.workflow_run.run_attempt == 1'), 'Missing first-attempt guard.');
retry_test_assert(str_contains($workflow, 'run: php .github/scripts/retry_runners.php'), 'Workflow must invoke the PHP helper.');
retry_test_assert(! str_contains($workflow, 'python3'), 'Retry workflow must not invoke Python.');

echo "retry_runners.php tests passed\n";
