<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1664 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = (((int)(($l3 > (0.0)))) === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l0);
$l6 = $t1;
do {
$t2 = __loadI64($l0 + 8);
$l7 = $t2;
$t3 = __loadI64($l0 + 16);
$l8 = $t3;
$t4 = __ltu64($l7, $l8);
if ($t4) { break 1; }
F68::run(($l5 + 40) & 0xFFFFFFFF, $l6, $l7, $l8, 584, 4158499805);
$t5 = __loadI32($l5 + 40);
$l6 = $t5;
$t6 = __loadI64($l5 + 48);
$l8 = $t6;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l6);
} while (false);
__storeI328((($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
__storeI64($l5 + 56, 0);
__storeI64($l5 + 64, 0);
$t7 = __loadI64($l1);
__storeI64($l5 + 80, $t7);
$t8 = __loadI64($l1 + 8);
__storeI64($l5 + 88, $t8);
$t9 = __loadI64($l1 + 16);
__storeI64($l5 + 96, $t9);
$t10 = __loadI64($l1 + 24);
__storeI64($l5 + 104, $t10);
do {
$l9 = __add64($l7, 1);
$t11 = __ltu64($l9, $l8);
if ($t11) { break 1; }
F68::run(($l5 + 24) & 0xFFFFFFFF, $l6, $l9, $l8, 584, 4158499805);
$t12 = __loadI32($l5 + 24);
$l6 = $t12;
$t13 = __loadI64($l5 + 32);
$l8 = $t13;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l6);
} while (false);
$l6 = ($l6 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l6, 12);
__copy($__bloodpdfEngineM, ($l6 + 1) & 0xFFFFFFFF, ($l5 + 73) & 0xFFFFFFFF, 39);
__storeI64($l6 + 80, -4647714812233515008);
__storeI64($l6 + 72, -4647714812233515008);
__storeF64($l6 + 64, $l2);
__storeF64($l6 + 56, $l2);
__storeF64($l6 + 48, $l2);
__storeF64($l6 + 40, $l2);
$t14 = __loadI64($l5 + 56);
__storeI64($l6 + 88, $t14);
$t15 = __loadI64($l5 + 64);
__storeI64($l6 + 96, $t15);
__storeI64($l0 + 8, __add64($l7, 2));
$t16 = __loadF64($l1);
$t17 = __loadF64($l1 + 8);
$t18 = __loadF64($l1 + 24);
F1656::run($l0, $t16, $t17, $l3, $t18, 0.0, $l4);
$t19 = __loadI32($l0);
$l6 = $t19;
do {
$t20 = __loadI64($l0 + 8);
$l7 = $t20;
$t21 = __loadI64($l0 + 16);
$l8 = $t21;
$t22 = __ltu64($l7, $l8);
if ($t22) { break 1; }
F68::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l7, $l8, 584, 4158499805);
$t23 = __loadI32($l5 + 8);
$l6 = $t23;
$t24 = __loadI64($l5 + 16);
$l8 = $t24;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l6);
} while (false);
__storeI64($l0 + 8, __add64($l7, 1));
__storeI328((($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
}
}
