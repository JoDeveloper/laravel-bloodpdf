<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1299 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$l4 = __shru64($l1, 11);
$t0 = __loadI64($l0 + 56);
$l5 = $t0;
$t1 = !__ltu64($l4, $l5);
if ($t1) { break 1; }
$l1 = $l1 & 2047;
$t2 = __loadI32($l0 + 48);
$l6 = $t2;
$l7 = ($l4 & 0xFFFFFFFF);
do {
$t3 = __loadI64($l0 + 64);
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l5);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l6);
F1307::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 90695905);
$t5 = __loadI32($l3 + 8);
$l6 = $t5;
$t6 = __loadI64($l3 + 16);
$l4 = $t6;
$t7 = __loadI64($l3 + 24);
__storeI64($l0 + 64, $t7);
__storeI64($l0 + 56, $l4);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l6);
} while (false);
$l0 = ($l6 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t8 = __loadI64($l0 + 8);
$l4 = $t8;
$t9 = !__ltu64($l1, $l4);
if ($t9) { break 2; }
$t10 = __loadI32($l0);
$l6 = $t10;
do {
$t11 = __loadI64($l0 + 16);
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l4);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l6);
F1308::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 90695905);
$t13 = __loadI32($l3 + 8);
$l6 = $t13;
$t14 = __loadI64($l3 + 16);
$l4 = $t14;
$t15 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t15);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l6);
} while (false);
__storeF32((($l6 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(45347952, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(45347952, 0);
throw new \RuntimeException('wasm trap: unreachable');
}
}
