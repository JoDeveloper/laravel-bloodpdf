<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F34 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
$t0 = __loadI32($l0);
$l2 = $t0;
$t1 = __loadI32($l0 + 4);
$t2 = $l2;
$l2 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > 8)) ? $l2 : 8;
F33::run(($l1 + 4) & 0xFFFFFFFF, $t2, $t1, $l2);
do {
$t3 = __loadI32($l1 + 4);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 8);
$t6 = __loadI32($l1 + 12);
F7::run($t5, $t6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = __loadI32($l1 + 8);
$l3 = $t7;
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l3);
$__bloodpdfWoff2G0 = ($l1 + 16) & 0xFFFFFFFF;
}
}
