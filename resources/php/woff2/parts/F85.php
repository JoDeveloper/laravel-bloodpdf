<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F85 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l3 = 0;
$l3 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l3;
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 >= $l2);
if ($t0) { break 1; }
F7::run(0, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = __loadI32($l0);
$l2 = $t1;
$t2 = __loadI32($l0 + 4);
$t3 = $l2;
$l2 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$l2 = (($l2 > 8)) ? $l2 : 8;
F86::run(($l3 + 4) & 0xFFFFFFFF, $t3, $t2, $l2);
do {
$t4 = __loadI32($l3 + 4);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadI32($l3 + 8);
$t7 = __loadI32($l3 + 12);
F7::run($t6, $t7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI32($l3 + 8);
$l1 = $t8;
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l1);
$__bloodpdfWoff2G0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
