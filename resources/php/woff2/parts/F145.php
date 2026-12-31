<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F145 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l1 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
$t0 = __loadI32($l0);
F60::run(($l1 + 8) & 0xFFFFFFFF, $l0, $t0, 1, 4, 12);
do {
$t1 = __loadI32($l1 + 8);
$l0 = $t1;
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = __loadI32($l1 + 12);
F7::run($l0, $t3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfWoff2G0 = ($l1 + 16) & 0xFFFFFFFF;
}
}
