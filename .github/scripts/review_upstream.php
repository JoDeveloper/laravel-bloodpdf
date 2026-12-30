<?php

declare(strict_types=1);

/** Review stable BloodPDF releases against the embedded engine. */
const UPSTREAM_REPOSITORY = 'ilyasakin/bloodpdf';
const STABLE_TAG_PATTERN = '/^v[0-9]+\.[0-9]+\.[0-9]+$/D';

/** @return array{0:int,1:string,2:string} */
function command_result(array $command, ?string $cwd = null, ?string $stdin = null, ?float $timeout = null): array
{
    if (isset($GLOBALS['review_command_runner']) && is_callable($GLOBALS['review_command_runner'])) {
        $result = ($GLOBALS['review_command_runner'])($command, $cwd, $stdin);
        if (is_array($result) && count($result) === 3) {
            return [(int) $result[0], (string) $result[1], (string) $result[2]];
        }

        return [0, (string) $result, ''];
    }

    // Temporary streams keep large patches and diagnostics from deadlocking a child
    // that fills one pipe while the parent is still writing another.
    $input = tmpfile();
    $output = tmpfile();
    $error = tmpfile();
    if (! is_resource($input) || ! is_resource($output) || ! is_resource($error)) {
        throw new RuntimeException('Could not allocate command streams.');
    }
    if ($stdin !== null) {
        fwrite($input, $stdin);
        rewind($input);
    }
    $descriptors = [0 => $input, 1 => $output, 2 => $error];
    $process = proc_open($command, $descriptors, $pipes, $cwd, null, ['bypass_shell' => true]);
    if (! is_resource($process)) {
        throw new RuntimeException('Could not start command: '.implode(' ', $command));
    }
    $started = microtime(true);
    $exitCode = null;
    while ($timeout !== null) {
        $status = proc_get_status($process);
        if (! $status['running']) {
            // PHP 8.2 only returns the exit code on the first status read.
            $exitCode = $status['exitcode'];
            break;
        }
        if (microtime(true) - $started >= $timeout) {
            proc_terminate($process);
            proc_close($process);
            fclose($input);
            fclose($output);
            fclose($error);

            return [124, '', 'Command timed out after '.(int) $timeout.' seconds.'];
        }
        usleep(200);
    }
    $code = proc_close($process);
    rewind($output);
    rewind($error);
    $stdout = stream_get_contents($output);
    $stderr = stream_get_contents($error);
    fclose($input);
    fclose($output);
    fclose($error);

    return [$exitCode ?? $code, $stdout, $stderr];
}

function command(array $command, ?string $cwd = null, ?string $stdin = null, ?float $timeout = null): string
{
    [$code, $stdout, $stderr] = command_result($command, $cwd, $stdin, $timeout);
    if ($code !== 0) {
        throw new RuntimeException(trim($stderr) !== '' ? trim($stderr) : 'Command failed with exit code '.$code.'.');
    }

    return $stdout;
}

function stable_version(string $tag): array
{
    if (preg_match(STABLE_TAG_PATTERN, $tag) !== 1) {
        throw new InvalidArgumentException("Expected a stable release tag, got {$tag}.");
    }

    return array_map('intval', explode('.', substr($tag, 1)));
}

function write_output(string $key, string $value): void
{
    $target = getenv('GITHUB_OUTPUT');
    if (is_string($target) && $target !== '') {
        file_put_contents($target, $key.'='.$value.PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}

function package_path(string $path = ''): string
{
    return getcwd().'/package'.($path === '' ? '' : '/'.$path);
}

function base_version(): string
{
    $manifest = file_get_contents(package_path('engine/core/package.blood'));
    if ($manifest === false || preg_match('/version:\s*"([^"\r\n]+)"/', $manifest, $match) !== 1) {
        throw new RuntimeException('Could not read embedded engine version.');
    }

    $tag = 'v'.ltrim($match[1], 'v');
    stable_version($tag);

    return $tag;
}

function validate_inputs(): void
{
    $source = (string) getenv('SOURCE_REF');
    $candidate = (string) getenv('CANDIDATE_TAG');
    if ($source !== '') {
        stable_version($source);
    }
    if ($candidate !== '') {
        stable_version($candidate);
    }
}

/** @return list<string> */
function stable_releases(): array
{
    $json = command([
        'gh', 'api', '--paginate', 'repos/'.UPSTREAM_REPOSITORY.'/releases?per_page=100',
        '--jq', '.[] | select(.draft == false and .prerelease == false) | .tag_name',
    ]);
    $tags = [];
    foreach (preg_split('/\R/', trim($json)) ?: [] as $tag) {
        if ($tag !== '' && preg_match(STABLE_TAG_PATTERN, $tag) === 1) {
            $tags[$tag] = true;
        }
    }
    $tags = array_keys($tags);
    usort($tags, static fn (string $a, string $b): int => version_compare($a, $b));

    return $tags;
}

function reviewed(string $tag): bool
{
    $branch = 'automation/bloodpdf-'.$tag;
    $json = command([
        'gh', 'pr', 'list', '--repo', (string) getenv('GITHUB_REPOSITORY'), '--state', 'all',
        '--head', $branch, '--json', 'number',
    ]);
    $prs = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

    return $prs !== [] || is_file(getcwd().'/docs/upstream-reviews/'.$tag.'.md');
}

function discover(): void
{
    $base = base_version();
    validate_inputs();
    $manual = (string) getenv('CANDIDATE_TAG');
    if ($manual !== '') {
        $candidates = [$manual];
    } else {
        $baseVersion = stable_version($base);
        $candidates = array_values(array_filter(
            stable_releases(),
            static fn (string $tag): bool => stable_version($tag) > $baseVersion && ! reviewed($tag),
        ));
    }
    foreach ($candidates as $tag) {
        if (stable_version($tag) <= stable_version($base)) {
            throw new InvalidArgumentException("Candidate must be newer than embedded engine {$base}.");
        }
    }
    write_output('matrix', json_encode(['include' => array_map(static fn (string $tag): array => ['tag' => $tag], $candidates)], JSON_THROW_ON_ERROR));
    write_output('has_candidates', $candidates === [] ? 'false' : 'true');
    echo 'Embedded engine: '.$base.'; candidates: '.($candidates === [] ? 'none' : implode(', ', $candidates)).PHP_EOL;
}

function upstream_diff(string $base, string $candidate): string
{
    return command([
        'gh', 'api', '-H', 'Accept: application/vnd.github.diff',
        'repos/'.UPSTREAM_REPOSITORY.'/compare/'.$base.'...'.$candidate,
    ]);
}

function inspect(?string $patch = null): void
{
    $base = base_version();
    $candidate = (string) getenv('CANDIDATE_TAG');
    stable_version($candidate);
    if (stable_version($candidate) <= stable_version($base)) {
        throw new InvalidArgumentException("Candidate {$candidate} is not newer than embedded engine {$base}.");
    }
    $patch ??= upstream_diff($base, $candidate);
    $apply = ['git', 'apply', '-C2', '--directory=engine', '--include=engine/core/*'];
    $stats = command([...$apply, '--numstat'], package_path(), $patch);
    $paths = [];
    foreach (preg_split('/\R/', trim($stats)) ?: [] as $row) {
        $fields = explode("\t", $row, 3);
        if (count($fields) >= 3) {
            $paths[$fields[2]] = true;
        }
    }
    $paths = array_keys($paths);
    sort($paths);
    foreach ($paths as $path) {
        $parts = explode('/', $path);
        if (! str_starts_with($path, 'engine/core/') || in_array('..', $parts, true)) {
            throw new RuntimeException('Upstream patch contains an unsafe path.');
        }
    }
    $changed = array_values(array_filter($paths, static fn (string $path): bool => $path !== 'engine/core/package.blood'));
    $status = 'unchanged';
    $conflicts = [];
    if ($changed !== []) {
        [$code, , $stderr] = command_result($apply, package_path(), $patch);
        $status = $code === 0 ? 'applied' : 'conflict';
        if ($code !== 0) {
            foreach ($paths as $path) {
                [$pathCode] = command_result([...array_slice($apply, 0, -1), '--include='.$path, '--check'], package_path(), $patch);
                if ($pathCode !== 0) {
                    $conflicts[] = $path;
                }
            }
            if ($conflicts === []) {
                throw new RuntimeException('Unable to apply the upstream patch'.($stderr === '' ? '' : ': '.trim($stderr)));
            }
        }
    }
    $report = ['base' => $base, 'candidate' => $candidate, 'paths' => $paths, 'status' => $status, 'conflicts' => $conflicts];
    write_output('review', json_encode($report, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
    write_output('status', $status);
    echo json_encode($report, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES).PHP_EOL;
}

function benchmark(): void
{
    $html = '<style>table{width:100%}td{padding:2px}</style><table>'.str_repeat('<tr><td>Invoice item</td><td>35.20</td></tr>', 180).'</table>';
    $binaries = [realpath(getcwd().'/baseline-worker'), realpath(package_path('resources/bin/bloodpdf-linux-x64'))];
    if ($binaries[0] === false || $binaries[1] === false) {
        throw new RuntimeException('Benchmark workers are missing.');
    }
    $orderedBinaries = $binaries;
    $samples = [$binaries[0] => [], $binaries[1] => []];
    for ($round = 0; $round < 17; $round++) {
        foreach ($binaries as $binary) {
            $start = hrtime(true);
            $pdf = command([$binary, '--stdin', '--output', '-', '--margin', '10mm'], null, $html, 30);
            if (! str_starts_with($pdf, '%PDF-') || ! str_ends_with(rtrim($pdf), '%%EOF')) {
                throw new RuntimeException('Benchmark did not render a PDF.');
            }
            if ($round > 0) {
                $samples[$binary][] = (hrtime(true) - $start) / 1_000_000;
            }
        }
        $binaries = [$binaries[1], $binaries[0]];
    }
    $medians = [];
    foreach ($orderedBinaries as $binary) {
        $values = $samples[$binary];
        sort($values);
        $middle = intdiv(count($values), 2);
        $medians[] = count($values) % 2 === 0 ? ($values[$middle - 1] + $values[$middle]) / 2 : $values[$middle];
    }
    write_output('timings', json_encode($medians, JSON_THROW_ON_ERROR));
}

function review_data(): array
{
    $data = json_decode((string) getenv('REVIEW'), true, flags: JSON_THROW_ON_ERROR);
    $data['timings'] = null;
    if ($data['status'] === 'applied' && getenv('CHECKS') === 'success') {
        $times = json_decode((string) getenv('TIMINGS'), true, flags: JSON_THROW_ON_ERROR);
        if (! is_array($times) || ! array_is_list($times) || count($times) !== 2) {
            throw new RuntimeException('Missing benchmark results.');
        }
        foreach ($times as $time) {
            if ((! is_int($time) && ! is_float($time)) || ! is_finite($time) || $time <= 0) {
                throw new RuntimeException('Invalid benchmark results.');
            }
        }
        $data['timings'] = $times;
    }

    return $data;
}

function report(): void
{
    $data = review_data();
    $markdown = render_report($data);
    $name = 'upstream-review-'.$data['candidate'];
    file_put_contents($name.'.md', $markdown);
    file_put_contents($name.'.json', json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
}

function render_report(array $data): string
{
    $base = (string) ($data['base'] ?? '');
    $candidate = (string) ($data['candidate'] ?? '');
    stable_version($base);
    if (stable_version($candidate) <= stable_version($base) || ! in_array($data['status'] ?? '', ['applied', 'conflict', 'unchanged'], true)) {
        throw new InvalidArgumentException('Invalid comparison.');
    }
    $url = 'https://github.com/'.UPSTREAM_REPOSITORY;
    $run = 'https://github.com/'.getenv('GITHUB_REPOSITORY').'/actions/runs/'.getenv('GITHUB_RUN_ID');
    $lines = [
        '# Review BloodPDF '.$candidate, '',
        "[Release notes]({$url}/releases/tag/{$candidate}) · [Changes since {$base}]({$url}/compare/{$base}...{$candidate}) · [Check logs]({$run})", '',
    ];
    if (isset($data['commit'])) {
        if (! preg_match('/^[0-9a-f]{40}$/D', $data['commit'])) {
            throw new InvalidArgumentException('Invalid upstream commit.');
        }
        $lines[] = 'Upstream commit ['.substr($data['commit'], 0, 12).']('.$url.'/commit/'.$data['commit'].')';
        $lines[] = '';
    }
    if ($data['status'] === 'unchanged') {
        $lines[] = 'No embedded core code changed. Build and timing checks were skipped.';
    } elseif ($data['status'] === 'conflict') {
        $lines[] = 'Automatic merging stopped to protect local changes or package requirements. Review the listed files before testing.';
    } elseif (! empty($data['timings'])) {
        [$before, $after] = $data['timings'];
        $lines[] = isset($data['commit'])
            ? 'Blood tests, smoke tests for all five workers and the full Laravel test matrix passed.'
            : 'Core tests, worker smoke tests and Laravel Native checks passed.';
        $lines[] = '';
        $lines[] = sprintf('Median time for a 180-row invoice on Linux x64 was %.2f ms with the bundled worker and %.2f ms with the candidate (%+.1f%%).', $before, $after, ($after / $before - 1) * 100);
    } else {
        $lines[] = 'Candidate checks did not pass. Review the failed step in the check logs.';
    }
    if ($data['conflicts'] !== []) {
        $lines[] = '';
        $lines[] = '## Conflicting files';
        $lines[] = '';
        foreach ($data['conflicts'] as $path) {
            $lines[] = '- `'.safe_path($path).'`';
        }
    }
    if ($data['paths'] !== []) {
        $lines[] = '';
        $lines[] = '## Embedded files';
        $lines[] = '';
        foreach (array_slice($data['paths'], 0, 100) as $path) {
            $lines[] = '- `'.safe_path($path).'`';
        }
        if (count($data['paths']) > 100) {
            $lines[] = 'See the comparison for the remaining files.';
        }
    }
    $lines[] = '';
    $lines[] = isset($data['commit']) && ! empty($data['timings'])
        ? 'Review the merged core, worker checksums and any changes to the upstream CLI or public API before releasing.'
        : 'This report contains no upgrade. Rebuild and test all platforms before shipping.';
    $lines[] = '';

    return implode("\n", $lines);
}

function safe_path(string $path): string
{
    return preg_replace('/[^A-Za-z0-9_\.\/-]/', '_', $path) ?? $path;
}

$commands = [
    'validate-inputs' => 'validate_inputs',
    'discover' => 'discover',
    'inspect' => 'inspect',
    'benchmark' => 'benchmark',
    'report' => 'report',
];

if (PHP_SAPI === 'cli' && realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    $name = $argv[1] ?? '';
    if (! isset($commands[$name])) {
        fwrite(STDERR, "Usage: review_upstream.php <validate-inputs|discover|inspect|benchmark|report>\n");
        exit(2);
    }
    try {
        $commands[$name]();
    } catch (Throwable $exception) {
        fwrite(STDERR, $exception->getMessage().PHP_EOL);
        exit(1);
    }
}
