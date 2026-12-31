<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F59 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l5 = 0;
$l5 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l5;
F60::run(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
do {
$t0 = __loadI32($l5 + 8);
$l4 = $t0;
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = __loadI32($l5 + 12);
F7::run($l4, $t2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfWoff2G0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
