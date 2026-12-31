<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F83 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l2;
do {
$t0 = __loadI32($l1);
$t1 = ($t0 !== 4294967295);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 12);
$l3 = $t2;
__storeI32($l2 + 24, 0);
__storeI64($l2 + 16, 4294967296);
$t3 = __loadI32($l3);
$l3 = $t3;
$t4 = __loadI32($l3);
$t5 = __loadI32($l3 + 4);
$t6 = F68::run(($l2 + 16) & 0xFFFFFFFF, 1053572, $t4, $t5);
$t7 = __loadI32($l2 + 24);
$l3 = $t7;
__storeI32($l2 + 8, $l3);
$t8 = __loadI64($l2 + 16);
$l4 = $t8;
__storeI64($l2, $l4);
__storeI32($l1 + 8, $l3);
__storeI64($l1, $l4);
} while (false);
$t9 = __loadI32($l1 + 8);
$l3 = $t9;
__storeI32($l1 + 8, 0);
$t10 = __loadI64($l1);
$l4 = $t10;
__storeI64($l1, 4294967296);
__storeI32($l2 + 24, $l3);
__storeI64($l2 + 16, $l4);
do {
$t11 = F1::run(12);
$l1 = $t11;
$t12 = $l1;
if ($t12) { break 1; }
F10::run(4, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = __loadI32($l2 + 24);
__storeI32($l1 + 8, $t13);
$t14 = __loadI64($l2 + 16);
__storeI64($l1, $t14);
__storeI32($l0 + 4, 1053888);
__storeI32($l0, $l1);
$__bloodpdfWoff2G0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
