<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1132 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = __loadI328U($l1 + 2728);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 2736);
$t3 = ($t2 !== $l3);
if ($t3) { break 1; }
$t4 = __loadI64($l1 + 2768);
__storeI64($l0 + 24, $t4);
$t5 = __loadI64($l1 + 2760);
__storeI64($l0 + 16, $t5);
$t6 = __loadI64($l1 + 2752);
__storeI64($l0 + 8, $t6);
$t7 = __loadI64($l1 + 2744);
__storeI64($l0, $t7);
break 2;
} while (false);
$t8 = __loadI64($l1 + 264);
$t9 = !__ltu64($l3, $t8);
if ($t9) { break 2; }
$t10 = __loadI32($l1 + 256);
F1139::run(($l4 + 48) & 0xFFFFFFFF, $l2, ($t10 + (__mul32($l3, 2936))) & 0xFFFFFFFF);
__storeI32($l1 + 2736, $l3);
__storeI328($l1 + 2728, 1);
$t11 = __loadI64($l4 + 72);
__storeI64($l4 + 40, $t11);
$t12 = __loadI64($l4 + 64);
__storeI64($l4 + 32, $t12);
$t13 = __loadI64($l4 + 56);
__storeI64($l4 + 24, $t13);
$t14 = __loadI64($l4 + 48);
__storeI64($l4 + 16, $t14);
__copy($__bloodpdfEngineM, ($l1 + 2740) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, 36);
$t15 = __loadI64($l4 + 72);
__storeI64($l0 + 24, $t15);
$t16 = __loadI64($l4 + 64);
__storeI64($l0 + 16, $t16);
$t17 = __loadI64($l4 + 56);
__storeI64($l0 + 8, $t17);
$t18 = __loadI64($l4 + 48);
__storeI64($l0, $t18);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(858062416, 13);
throw new \RuntimeException('wasm trap: unreachable');
}
}
