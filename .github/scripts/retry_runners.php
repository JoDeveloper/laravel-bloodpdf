<?php

declare(strict_types=1);

/** Select a single safe retry for a failed GitHub Actions run. */
const RETRY_WORKFLOWS = [
    '.github/workflows/tests.yml',
    '.github/workflows/engine.yml',
    '.github/workflows/upstream.yml',
];
const NO_RUNNER_MESSAGE = 'the job was not acquired by runner of type hosted even after multiple attempts';

/** @return array<string, mixed> */
function github_api(string $path, bool $paginate = false): array
{
    $repository = getenv('GITHUB_REPOSITORY');
    if (! is_string($repository) || $repository === '') {
        throw new RuntimeException('GITHUB_REPOSITORY is required.');
    }

    $command = ['gh', 'api', 'repos/'.$repository.'/'.$path];
    if ($paginate) {
        $command[] = '--paginate';
        $command[] = '--slurp';
    }
    $process = proc_open($command, [1 => ['pipe', 'w'], 2 => STDERR], $pipes);
    if (! is_resource($process)) {
        throw new RuntimeException('Could not start gh.');
    }
    $stdout = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $status = proc_close($process);
    if ($status !== 0) {
        throw new RuntimeException('gh api failed with exit code '.$status.'.');
    }

    $decoded = json_decode($stdout, true);
    if (! is_array($decoded)) {
        throw new RuntimeException('gh api returned invalid JSON.');
    }

    return $decoded;
}

/** @param array<string, mixed> $job */
function unavailable_runner(array $job, callable $api): bool
{
    if (! in_array($job['conclusion'] ?? null, ['failure', 'cancelled', 'timed_out'], true)
        || ! empty($job['runner_id']) || ! empty($job['runner_name'])
        || ($job['steps'] ?? null) !== []) {
        return false;
    }

    $url = $job['check_run_url'] ?? '';
    if (! is_string($url) || ! preg_match('/\/(\d+)$/', $url, $match)) {
        return false;
    }
    $pages = $api('check-runs/'.$match[1].'/annotations?per_page=100', true);
    foreach ($pages as $page) {
        if (! is_array($page)) {
            continue;
        }
        foreach ($page as $entry) {
            if (! is_array($entry)) {
                continue;
            }
            $message = $entry['message'] ?? '';
            if (($entry['annotation_level'] ?? null) === 'failure'
                && is_string($message)
                && strtolower(rtrim(trim($message), '.')) === NO_RUNNER_MESSAGE) {
                return true;
            }
        }
    }

    return false;
}

function retry_target(int $runId, ?callable $api = null): string
{
    $api ??= 'github_api';
    $attempt = 'actions/runs/'.$runId.'/attempts/1';
    $run = $api($attempt);
    $path = $run['path'] ?? '';
    $workflow = is_string($path) ? explode('@', $path, 2)[0] : '';
    $repository = getenv('GITHUB_REPOSITORY');
    if (! is_string($repository) || ! in_array($workflow, RETRY_WORKFLOWS, true)
        || ($run['status'] ?? null) !== 'completed' || ($run['conclusion'] ?? null) !== 'failure'
        || (($run['head_repository']['full_name'] ?? null) !== $repository)) {
        return '';
    }

    $pages = $api($attempt.'/jobs?per_page=100', true);
    $jobs = [];
    foreach ($pages as $page) {
        if (is_array($page) && is_array($page['jobs'] ?? null)) {
            array_push($jobs, ...$page['jobs']);
        }
    }
    $failed = array_values(array_filter($jobs, static fn ($job): bool => is_array($job)
        && ! in_array($job['conclusion'] ?? null, ['success', 'skipped', 'neutral'], true)));
    $blocked = array_values(array_filter($failed, static fn (array $job): bool => unavailable_runner($job, $api)));

    // GitHub reruns dependents too. Drafts can succeed even when a review fails.
    if ($workflow === '.github/workflows/upstream.yml'
        && array_filter($jobs, static fn ($job): bool => is_array($job)
            && str_starts_with((string) ($job['name'] ?? ''), 'draft-reviews')
            && ($job['conclusion'] ?? null) === 'success')) {
        $blocked = array_values(array_filter($blocked, static fn (array $job): bool => str_starts_with((string) ($job['name'] ?? ''), 'draft-reviews')));
    }

    if (count($blocked) === 1) {
        return 'jobs/'.(int) $blocked[0]['id'].'/rerun';
    }
    if ($blocked !== [] && count($blocked) === count($failed)) {
        return 'runs/'.$runId.'/rerun-failed-jobs';
    }

    // A bulk retry would also restart unrelated failures.
    return '';
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    $runId = filter_var(getenv('RUN_ID'), FILTER_VALIDATE_INT);
    if ($runId === false || $runId === null || $runId < 1) {
        throw new RuntimeException('RUN_ID must be a positive integer.');
    }
    $target = retry_target($runId);
    $message = 'Run '.$runId.', first attempt. '.($target !== '' ? 'Selected `'.$target.'`.' : 'No safe retry.');
    echo $message, PHP_EOL;
    foreach (['GITHUB_STEP_SUMMARY' => $message, 'GITHUB_OUTPUT' => 'target='.$target] as $variable => $line) {
        $file = getenv($variable);
        if (is_string($file) && $file !== '') {
            file_put_contents($file, $line.PHP_EOL, FILE_APPEND | LOCK_EX);
        }
    }
}
