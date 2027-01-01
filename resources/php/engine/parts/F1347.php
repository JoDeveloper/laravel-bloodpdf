<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1347 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l8 = ($__bloodpdfEngineG0 - 1808) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 288) & 0xFFFFFFFF, 0, 48);
do {
do {
$t0 = __loadI328U($l7);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadF64($l5 + 16);
$t3 = __loadF64($l5 + 24);
F1348::run(($l8 + 336) & 0xFFFFFFFF, $l3, $t2, $t3);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 336) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF, 1472);
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 32) & 0xFFFFFFFF, 0, 128);
F1349::run(($l8 + 288) & 0xFFFFFFFF, $l3, $l4, $l5, $l2, $l6, ($l8 + 336) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF, 1);
do {
do {
$t4 = __loadI64($l8 + 320);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l7 = ($l8 + 312) & 0xFFFFFFFF;
$t6 = __loadI64($l7);
$l9 = $t6;
__storeI64($l7, 0);
$t7 = __loadI64($l7 + 8);
$l10 = $t7;
__storeI64($l7 + 8, 0);
$t8 = __loadI64($l7 + 16);
$l11 = $t8;
__storeI64($l7 + 16, 0);
__storeI64($l8 + 24, $l11);
__storeI64($l8 + 16, $l10);
__storeI64($l8 + 8, $l9);
F1350::run(($l8 + 160) & 0xFFFFFFFF, $l1, ($l8 + 8) & 0xFFFFFFFF);
F1349::run(($l8 + 32) & 0xFFFFFFFF, $l3, $l4, $l5, $l2, $l6, ($l8 + 336) & 0xFFFFFFFF, ($l8 + 160) & 0xFFFFFFFF, 1);
F341::run(($l8 + 336) & 0xFFFFFFFF);
$t9 = __loadI32($l8 + 288);
$t10 = __loadI64($l8 + 296);
$t11 = __loadI64($l8 + 304);
F1351::run($t9, $t10, $t11, 0, 0, 0);
__copy($__bloodpdfEngineM, ($l8 + 288) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF, 48);
$t12 = __loadI32($l8 + 312);
$t13 = __loadI64($l8 + 320);
$t14 = __loadI64($l8 + 328);
F1352::run($t12, $t13, $t14);
break 2;
} while (false);
$t15 = __loadI32($l8 + 312);
$t16 = __loadI64($l8 + 328);
F1352::run($t15, 0, $t16);
F341::run(($l8 + 336) & 0xFFFFFFFF);
} while (false);
$t17 = __loadI64($l8 + 304);
__storeI64($l0 + 16, $t17);
$t18 = __loadI64($l8 + 296);
__storeI64($l0 + 8, $t18);
$t19 = __loadI64($l8 + 288);
__storeI64($l0, $t19);
$__bloodpdfEngineG0 = ($l8 + 1808) & 0xFFFFFFFF;
}
}
