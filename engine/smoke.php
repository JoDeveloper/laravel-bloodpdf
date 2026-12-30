<?php

declare(strict_types=1);

/** Test the worker protocol with PHP only. */
$legacy = ($argv[1] ?? '') === '--legacy';
if ($argc !== ($legacy ? 3 : 2)) {
    fwrite(STDERR, "Usage: php engine/smoke.php [--legacy] WORKER\n");
    exit(2);
}

function run_process(array $command, string $input = ''): array
{
    $inputFile = tmpfile();
    $outputFile = tmpfile();
    $errorFile = tmpfile();
    if ($inputFile === false || $outputFile === false || $errorFile === false) {
        throw new RuntimeException('Could not create temporary files for the worker process.');
    }
    $offset = 0;
    while ($offset < strlen($input)) {
        $written = fwrite($inputFile, substr($input, $offset));
        if ($written === false || $written === 0) {
            throw new RuntimeException('Could not write the worker input.');
        }
        $offset += $written;
    }
    fflush($inputFile);
    rewind($inputFile);
    $process = proc_open($command, [
        0 => $inputFile,
        1 => $outputFile,
        2 => $errorFile,
    ], $pipes);
    if (! is_resource($process)) {
        throw new RuntimeException('Could not start '.implode(' ', $command));
    }
    $code = proc_close($process);
    rewind($outputFile);
    rewind($errorFile);
    $stdout = stream_get_contents($outputFile);
    $stderr = stream_get_contents($errorFile);
    fclose($inputFile);
    fclose($outputFile);
    fclose($errorFile);

    return [$code, $stdout, $stderr];
}

function check(bool $condition, string $message): void
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
}

function run_checked(array $command, string $input = ''): string
{
    [$code, $stdout, $stderr] = run_process($command, $input);
    check($code === 0, implode(' ', $command)." failed with code {$code}: ".trim($stderr));

    return $stdout;
}

function frame(string $data): string
{
    return pack('N', strlen($data)).$data;
}

function paper(string $worker, string $size, array $flags = [], string $content = '<p>Label</p>'): string
{
    return run_checked(array_merge([$worker, '--page-size', $size, '--margin', '0'], $flags), $content);
}

$worker = realpath($argv[$argc - 1]);
check($worker !== false && is_executable($worker), 'Worker is missing or not executable.');

function chart(string $worker, string $type, int $width = 320, int $height = 160): string
{
    $option = [
        'title' => ['text' => 'Été يونيو'],
        'series' => [['type' => $type, 'data' => $type === 'pie' ? [1, 2, 3] : [3, 8, 6]]],
    ];
    if (in_array($type, ['scatter', 'bubble'], true)) {
        $option['xAxis'] = $option['yAxis'] = ['type' => 'value', 'min' => 0, 'max' => 10];
        $option['series'][0]['data'] = [['x' => 3, 'y' => 6], ['x' => 7, 'y' => 2]];
        if ($type === 'bubble') {
            $option['series'][0]['data'][0]['r'] = 9;
        }
    } elseif (in_array($type, ['radar', 'polarArea'], true)) {
        $option['rAxis'] = ['data' => ['Jan', 'Feb', 'Mar'], 'min' => 0, 'max' => 10];
    } elseif ($type === 'doughnut') {
        $option['series'][0]['type'] = 'pie';
        $option['series'][0]['radius'] = [20, 50];
    } elseif ($type !== 'pie') {
        $option['xAxis'] = ['type' => 'category', 'data' => ['Jan', 'Feb', 'Mar']];
        $option['yAxis'] = ['type' => 'value'];
    }
    $payload = json_encode([
        'width' => $width,
        'height' => $height,
        'option' => $option,
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    return run_checked([$worker, '--chart'], $payload);
}

$svg = $legacy
    ? '<svg width="320" height="160" viewBox="0 0 320 160" xmlns="http://www.w3.org/2000/svg"><path d="M20 140H300M40 120L100 80L160 100L220 40L280 60" fill="none" stroke="#077c71" stroke-width="4"/><circle cx="40" cy="120" r="4" fill="#077c71"/><circle cx="100" cy="80" r="4" fill="#077c71"/><circle cx="160" cy="100" r="4" fill="#077c71"/><circle cx="220" cy="40" r="4" fill="#077c71"/><circle cx="280" cy="60" r="4" fill="#077c71"/></svg>'
    : chart($worker, 'bar');
check(str_contains($svg, '<svg') && str_contains($svg, $legacy ? '<path' : '<rect'), 'Blood chart did not return a vector SVG.');
if (! $legacy) {
    foreach (['line', 'pie', 'doughnut', 'radar', 'polarArea', 'scatter', 'bubble'] as $type) {
        $chart = chart($worker, $type);
        $shape = match ($type) {
            'bubble' => 'r="9"',
            'radar', 'scatter' => '<circle',
            default => '<path',
        };
        check(str_contains($chart, '<svg') && str_contains($chart, $shape), "Blood {$type} chart did not return a vector SVG.");
        check(str_contains($chart, 'Été يونيو'), "Blood {$type} chart lost UTF-8 text.");
    }
    $plot = [
        'axes' => [
            ['position' => 'right', 'name' => 'Revenue', 'ticks' => [['at' => 0.5, 'label' => '1000']]],
            ['position' => 'bottom', 'ticks' => [['at' => 0, 'label' => 'Jan 1']]],
        ],
        'series' => [[
            'type' => 'line', 'lineStyle' => ['dash' => [7, 3]], 'areaStyle' => ['color' => '#127766'],
            'data' => [['x' => 0, 'y' => 0.3, 'base' => 0.1], ['x' => 1, 'y' => 0.9, 'base' => 0.4]],
        ]],
    ];
    $request = json_encode(['width' => 320, 'height' => 160, 'option' => $plot], JSON_THROW_ON_ERROR);
    $plotSvg = run_checked([$worker, '--chart'], $request);
    foreach (['>Revenue<', '>Jan 1<', '>1000<', 'stroke-dasharray="7 3"', 'fill="#127766"'] as $part) {
        check(str_contains($plotSvg, $part), 'Multi-axis chart is missing a label, stroke or area.');
    }
    $svg .= $plotSvg;
    $paints = [
        ['type' => 'linear', 'id' => 'ink1', 'stops' => [['offset' => 0, 'color' => '#005566'], ['offset' => 1, 'color' => '#cee']]],
        ['type' => 'pattern', 'id' => 'ink2', 'motif' => 'dots', 'color' => '#ec6733', 'size' => 12],
    ];
    $drawing = [
        ['type' => 'rect', 'x' => 0, 'y' => 0, 'width' => 80, 'height' => 40, 'fill' => 'url(#ink1)'],
        ['type' => 'circle', 'cx' => 120, 'cy' => 30, 'r' => 24, 'fill' => 'url(#ink2)'],
        ['type' => 'text', 'x' => 175, 'y' => 32, 'text' => 'Sales & costs'],
    ];
    $extra = ['paints' => $paints, 'series' => [['type' => 'custom', 'drawing' => $drawing]]];
    $custom = run_checked([$worker, '--chart'], json_encode(['width' => 320, 'height' => 60, 'option' => $extra], JSON_THROW_ON_ERROR));
    foreach (['<linearGradient', '<pattern', 'fill="url(#ink1)"', 'Sales &amp; costs'] as $part) {
        check(str_contains($custom, $part), 'Native drawing or local paint is missing.');
    }
    $svg .= $custom;
    $plot['series'][0]['areaStyle'] = ['id' => 'band', 'above' => '#087d74', 'below' => '#f90', 'target' => 1];
    $plot['series'][] = ['type' => 'line', 'data' => [['x' => 0, 'y' => 0.8], ['x' => 0.3, 'y' => 0.6], ['x' => 1, 'y' => 0.2]]];
    $bands = run_checked([$worker, '--chart'], json_encode(['width' => 320, 'height' => 160, 'option' => $plot], JSON_THROW_ON_ERROR));
    check(str_contains($bands, '<clipPath') && str_contains($bands, 'fill="#087d74"') && str_contains($bands, 'fill="#f90"'), 'Split chart fills failed.');
    $svg .= $bands;
    $plot['annotations'] = [['type' => 'line', 'x1' => 0, 'y1' => 0.5, 'x2' => 1, 'y2' => 0.5, 'label' => ['text' => 'Goal']]];
    $plot['series'][0]['dataLabels'] = ['show' => true];
    $plot['series'][0]['dataLabelText'] = ['30%', '90%'];
    $plot['afterDraw'] = [['type' => 'text', 'x' => 250, 'y' => 20, 'text' => 'Overlay']];
    $layered = run_checked([$worker, '--chart'], json_encode(['width' => 320, 'height' => 160, 'option' => $plot], JSON_THROW_ON_ERROR));
    foreach (['>Goal<', '>Overlay<', '>90%<'] as $part) {
        check(str_contains($layered, $part), 'Chart labels, annotations or drawing hooks failed.');
    }
    $svg .= $layered;
    $tile = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAIAAAD91JpzAAAAEklEQVR42mMQDJ38PlWVAUIBACFaBOUBF1CyAAAAAElFTkSuQmCC';
    $texture = [
        'paints' => [['type' => 'pattern', 'image' => $tile, 'id' => 'tile', 'width' => 20, 'height' => 20]],
        'series' => [['type' => 'custom', 'drawing' => [['type' => 'rect', 'width' => 100, 'height' => 80, 'fill' => 'url(#tile)']]]],
    ];
    $imageSvg = run_checked([$worker, '--chart'], json_encode(['width' => 100, 'height' => 80, 'option' => $texture], JSON_THROW_ON_ERROR));
    check(substr_count($imageSvg, $tile) === 1, 'Chart did not reuse its image tile.');
    $imagePdf = run_checked([$worker, '--stdin', '--output', '-'], '<html><body>'.$imageSvg.'</body></html>');
    check(substr_count($imagePdf, '/Subtype /Image') === 1, 'Image tile must appear once in the PDF.');
    [$code, $stdout, $stderr] = run_process([$worker, '--chart'], '{"width":0,"height":160,"option":{"series":[{"type":"bar"}]}}');
    check($code === 2 && $stdout === '' && $stderr !== '', 'Invalid chart dimensions were accepted.');
    [$code, $stdout, $stderr] = run_process([$worker, '--chart'], '{"width":320,"height":160,"option":{"series":[{"type":"unsupported"}]}}');
    check($code === 2 && $stdout === '' && $stderr !== '', 'Invalid chart type was accepted.');
}

$html = '<!doctype html><body><!--'.str_repeat(' ', 70000)."--><h1 style='color:oklch(62% .2 50)'>Sales</h1>{$svg}";
$args = [$worker, '--stdin', '--output', '-', '--page-size', 'LETTER', '--landscape', '--margin', '10mm'];
$pdf = run_checked($args, $html);
check(str_starts_with($pdf, '%PDF-') && str_ends_with(rtrim($pdf), '%%EOF'), 'Worker returned an incomplete PDF.');
check(str_contains($pdf, '/MediaBox [0 0 792 612]') && ! str_contains($pdf, '/Subtype /Image'), 'Chart was not embedded as vector output.');

if ($legacy) {
    [$code] = run_process([$worker, '--page-size', 'invalid']);
    check($code !== 0, 'Malformed paper size was accepted.');
} else {
    foreach (['invalid', '4in,', '4in,0', '1mm,3in', '1in,2in,3in', '1in,-2in', 'nan,2in',
        '4in 6in 7in', '4in 6in,7in', '4in,,6in', '4in,6in,7in', ',4in'] as $size) {
        [$code, $stdout, $stderr] = run_process([$worker, '--page-size', $size], '');
        check($code === 2 && $stdout === '' && $stderr !== '', "Malformed page size was accepted: {$size}");
    }

    check(str_contains(paper($worker, '100mm,50mm'), '/MediaBox [0 0 283.92 142.08]'), 'Comma paper size failed.');
    check(str_contains(paper($worker, '800px,260px'), '/MediaBox [0 0 600 194.88]'), 'Pixel paper size failed.');
    check(str_contains(paper($worker, '100px,132px'), '/MediaBox [0 0 75.12 98.88]'), 'Small pixel paper size failed.');
    check(str_contains(paper($worker, '4in,6in'), '/MediaBox [0 0 288 432]'), 'Comma inch paper size failed.');
    check(str_contains(paper($worker, '4in 6in'), '/MediaBox [0 0 288 432]'), 'Space-separated paper size failed.');
    check(str_contains(paper($worker, "  4in\t6in  "), '/MediaBox [0 0 288 432]'), 'Whitespace paper size failed.');
    check(str_contains(paper($worker, '4in , 6in'), '/MediaBox [0 0 288 432]'), 'Comma whitespace paper size failed.');
    check(str_contains(paper($worker, 'Tabloid'), '/MediaBox [0 0 792 1224]'), 'Named paper size failed.');

    $label = '<style>@page {size:100mm 50mm}</style>Order';
    check(str_contains(paper($worker, 'A4', [], $label), '/MediaBox [0 0 282.96 142.08]'), 'CSS paper preference failed.');
    check(str_contains(paper($worker, 'A4', ['--no-prefer-css-page-size'], $label), '/MediaBox [0 0 841.92 595.92]'), 'Explicit paper preference failed.');
    check(str_contains(paper($worker, '961px,601px', ['--exact-page-size']), '/MediaBox [0 0 720.75 450.75]'), 'Exact page size failed.');

    // Native print controls are passed directly to BloodPDF.
    foreach (['0', '0.09', '2.01', 'nan', 'bad'] as $scale) {
        [$code, $stdout, $stderr] = run_process([$worker, '--scale', $scale], '<p>Scaled</p>');
        check($code === 2 && $stdout === '' && $stderr !== '', "Invalid scale was accepted: {$scale}");
    }
    $scaled = run_checked([$worker, '--scale', '0.8'], '<p>Scaled</p>');
    check(str_starts_with($scaled, '%PDF-') && str_contains($scaled, '/MediaBox [0 0 595.92 841.92]'), 'Print scale failed.');
    $tagged = run_checked([$worker, '--tagged'], '<html><head><title>Tagged</title></head><body><p>Tagged</p></body></html>');
    check(str_starts_with($tagged, '%PDF-') && str_contains($tagged, '/StructTreeRoot'), 'Tagged PDF failed.');

    $paged = <<<'HTML'
        <style>
        @page { margin: 40pt; @top-center { content: element(head); } }
        header { position: running(head) }
        .chapter { bookmark-level: 1; bookmark-label: "Chapter " content() }
        .note { float: footnote }
        a::after { content: leader(dotted) target-counter(attr(href), page) }
        </style>
        <header>Report</header><a href="#end">Contents</a>
        <div id="end" class="chapter" style="break-before:page">Two</div>
        <p>Details<span class="note">Source</span></p>
        HTML;
    $report = run_checked([$worker, '--tagged', '--full-layout', '0'], $paged);
    check(preg_match_all('~/Type\s*/Page\b~', $report) === 2 && str_contains($report, '/StructTreeRoot')
        && str_contains($report, '(Chapter Two)'), 'Paged media, bookmarks or tagged footnotes failed.');
    $mixed = run_checked([$worker, '--tagged', '--batch', '1', '--full-layout', '1'], frame('First').frame($paged).frame('Last'));
    check($mixed === frame(run_checked([$worker, '--tagged'], 'First')).frame($report).frame(run_checked([$worker, '--tagged'], 'Last')),
        'Paged media changed a neighboring batch document.');
    $links = run_checked([$worker], '<a href="https://example.org/">Docs</a><a href="file:///local.txt">Local</a>');
    check(str_contains($links, '/URI (https://example.org/)') && ! str_contains($links, 'file:///local.txt'), 'PDF link filtering failed.');
    $fit = '<style>body{margin:0}div{height:785px}p{height:10px;margin:0;break-inside:avoid}</style><div></div><p></p>';
    check(preg_match_all('~/Type\s*/Page\b~', paper($worker, 'A5', [], $fit)) === 1, 'A5 usable height failed.');
    check(preg_match_all('~/Type\s*/Page\b~', paper($worker, 'A4', ['--landscape'], $fit)) === 1, 'A4 landscape usable height failed.');
}

$batch = array_merge($args, ['--batch', '1']);
$small = '<h1>Invoice № 5</h1>';
$css = '<style>@page{size:400px 300px}h1{color:#214263}</style>';
$first = $css.'<h1>First</h1>';
$second = $css.'<h1 style="margin:0">Second</h1>';
$changed = str_replace('#214263', '#678abc', $first);
$table = '<table>'.str_repeat('<tr><td>Part (A)\\B</td><td class="price">12.00</td></tr>', 300).'</table><p class="price">Total 3600.00</p>';
$stream = $css.'<style>.price{text-align:right}</style>'.$table;
$variant = str_replace(['400px', 'right'], ['500px', 'left'], $stream);
$documents = [$small, $html, '', $first, $second, $changed, $first, $css.$table, $stream, str_replace('Part (A)', 'Part (B)', $stream), $variant, $stream, $small];
$expected = '';
foreach ($documents as $document) {
    $expected .= frame(run_checked($args, $document));
}
[$batchCode, $batchOutput, $batchError] = run_process($batch, implode('', array_map('frame', $documents)));
check($batchCode === 0 && $batchError === '' && $batchOutput === $expected, 'Batch output differs from single-document rendering.');
foreach (["\0\0", substr(frame($small), 0, -1)] as $broken) {
    [$code] = run_process($batch, $broken);
    check($code === 2, 'Malformed batch input was accepted.');
}

if (! $legacy) {
    $missing = '<img src="private.png" alt="Logo"><img src="private.png" alt="">';
    $background = '<div style="background-image:url(private.jpg)">Cover</div>';
    $invalid = '<img src="data:image/png;base64,AA==">';
    [$code, $output, $error] = run_process($args, $missing);
    check($code === 0 && str_starts_with($output, '%PDF-') && $error === "bloodpdf: warning: 0 image-unresolved\n", 'Single image warning failed.');
    [$code, $output, $error] = run_process($batch, implode('', array_map('frame', [$missing, $small, $background, $invalid, $small])));
    check($code === 0 && substr_count($output, '%PDF-') === 5 && $error === "bloodpdf: warning: 0 image-unresolved\nbloodpdf: warning: 2 background-unresolved\nbloodpdf: warning: 3 image-decode\n", 'Batch image warnings failed.');
}

$templates = array_merge($args, ['--templates', '1']);
$header = '<!--'.str_repeat(' ', 70000).'--><div style="font-size:10px;position:fixed;top:4px">Invoice</div>';
$footer = '<div style="font-size:10px">Page <span class="pageNumber"></span> of <span class="totalPages"></span></div>';
$prefix = frame($header).frame($footer);
$templateDocuments = [$small, $stream, $small];
$single = array_map(static fn (string $document): string => run_checked($templates, $prefix.$document), $templateDocuments);
check($single[0] !== run_checked($args, $small), 'Template was not applied.');
[$code, $output, $error] = run_process(array_merge($templates, ['--batch', '1']), $prefix.implode('', array_map('frame', $templateDocuments)));
check($code === 0 && $error === '' && $output === implode('', array_map('frame', $single)), 'Template batch state leaked between documents.');
foreach (["\xff\xff\xff\xff", substr(frame($header), 0, -1), frame('')."\0", substr($prefix, 0, -1)] as $broken) {
    [$code, $output, $error] = run_process($templates, $broken);
    check($code === 2 && $output === '' && str_contains($error, 'truncated'), 'Truncated template input was accepted.');
}

fwrite(STDOUT, basename($worker).' rendered a '.strlen($pdf)." byte PDF with a vector chart\n");
