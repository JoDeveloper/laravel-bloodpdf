<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1526 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = __loadF64($l1);
$l8 = $t0;
$t1 = ($l8 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 12);
$l9 = $t2;
$t3 = ($l9 < 2);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 11);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
do {
$t6 = ($l9 !== 2);
if ($t6) { break 1; }
$t7 = __loadI64($l2);
__storeI64($l7 + 48, $t7);
$t8 = __loadI64($l2 + 8);
__storeI64($l7 + 56, $t8);
$t9 = __loadI64($l2 + 16);
__storeI64($l7 + 64, $t9);
$t10 = __loadI64($l2 + 24);
__storeI64($l7 + 72, $t10);
$t11 = __loadI32($l0);
$l2 = $t11;
$t12 = __loadI32($l1 + 8);
$l9 = $t12;
do {
$t13 = __loadI64($l0 + 8);
$l10 = $t13;
$t14 = __loadI64($l0 + 16);
$l11 = $t14;
$t15 = __ltu64($l10, $l11);
if ($t15) { break 1; }
F68::run(($l7 + 8) & 0xFFFFFFFF, $l2, $l10, $l11, 584, 898663611);
$t16 = __loadI32($l7 + 8);
$l2 = $t16;
$t17 = __loadI64($l7 + 16);
$l11 = $t17;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l2);
} while (false);
$l1 = ($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l1, 15);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l7 + 41) & 0xFFFFFFFF, 39);
__storeI64($l1 + 80, -4647714812233515008);
__storeI64($l1 + 72, -4647714812233515008);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 40, 0);
__storeI64($l1 + 88, 0);
__storeI64($l1 + 96, 0);
__storeI32($l1 + 104, $l9);
__storeI64($l0 + 8, __add64($l10, 1));
break 2;
} while (false);
$t18 = __loadI32($l0);
$l2 = $t18;
do {
$t19 = __loadI64($l0 + 8);
$l10 = $t19;
$t20 = __loadI64($l0 + 16);
$l11 = $t20;
$t21 = __ltu64($l10, $l11);
if ($t21) { break 1; }
F68::run(($l7 + 24) & 0xFFFFFFFF, $l2, $l10, $l11, 584, 898663611);
$t22 = __loadI32($l7 + 24);
$l2 = $t22;
$t23 = __loadI64($l7 + 32);
$l11 = $t23;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l2);
} while (false);
__storeI64($l0 + 8, __add64($l10, 1));
$l0 = ($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t24 = __loadI32($l1 + 8);
__storeI32($l0 + 40, $t24);
__storeI328($l0 + 56, $l9);
__storeF64($l0 + 48, $l8);
__storeF64($l0 + 32, $l6);
__storeF64($l0 + 24, $l5);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l3);
__storeI328($l0, 20);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
}
}
