<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F58 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l2;
F57::run(($l2 + 4) & 0xFFFFFFFF, $l1, 1, 1, 1);
$t0 = __loadI32($l2 + 8);
$l3 = $t0;
do {
$t1 = __loadI32($l2 + 4);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadI32($l2 + 12);
F7::run($l3, $t3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = __loadI32($l2 + 12);
$l4 = $t4;
__storeI32($l0 + 8, $l1);
__storeI32($l0 + 4, $l4);
__storeI32($l0, $l3);
$__bloodpdfWoff2G0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
