<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1565 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI328U($l1 + 160);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 264) & 0xFFFFFFFF, ($l1 + 168) & 0xFFFFFFFF, 72);
F1038::run(($l4 + 264) & 0xFFFFFFFF);
do {
$t2 = (($l3 & 1) === 0);
if ($t2) { break 1; }
F1566::run(($l4 + 264) & 0xFFFFFFFF);
} while (false);
$t3 = __loadI32($l0);
$l1 = $t3;
do {
$t4 = __loadI64($l0 + 8);
$l5 = $t4;
$t5 = __loadI64($l0 + 16);
$l6 = $t5;
$t6 = __ltu64($l5, $l6);
if ($t6) { break 1; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l1, $l5, $l6, 584, 2472131761);
$t7 = __loadI32($l4 + 40);
$l1 = $t7;
$t8 = __loadI64($l4 + 48);
$l6 = $t8;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l6);
__storeI32($l0, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l5 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l1 + 104) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF, 72);
__storeI64($l1 + 80, -4647714812233515008);
__storeI64($l1 + 72, -4647714812233515008);
__storeI328($l1, 17);
__storeI64($l1 + 40, 0);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 88, 0);
__storeI64($l1 + 96, 0);
__storeI64($l0 + 8, __add64($l5, 1));
$t9 = __loadI64($l2);
__storeI64($l1 + 8, $t9);
$t10 = __loadI64($l2 + 8);
__storeI64($l1 + 16, $t10);
$t11 = __loadI64($l2 + 16);
__storeI64($l1 + 24, $t11);
$t12 = __loadI64($l2 + 24);
__storeI64($l1 + 32, $t12);
break 2;
} while (false);
do {
$t13 = __loadI328U($l1);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 112) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 152);
$l1 = ($l4 + 168) & 0xFFFFFFFF;
F1038::run($l1);
do {
$t15 = (($l3 & 1) === 0);
if ($t15) { break 1; }
F1566::run($l1);
} while (false);
$t16 = __loadI32($l0);
$l1 = $t16;
do {
$t17 = __loadI64($l0 + 8);
$l5 = $t17;
$t18 = __loadI64($l0 + 16);
$l6 = $t18;
$t19 = __ltu64($l5, $l6);
if ($t19) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l5, $l6, 584, 2472131761);
$t20 = __loadI32($l4 + 24);
$l1 = $t20;
$t21 = __loadI64($l4 + 32);
$l6 = $t21;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l6);
__storeI32($l0, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l5 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l1 + 104) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF, 152);
__storeI64($l1 + 80, -4647714812233515008);
__storeI64($l1 + 72, -4647714812233515008);
__storeI328($l1, 18);
__storeI64($l1 + 40, 0);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 88, 0);
__storeI64($l1 + 96, 0);
__storeI64($l0 + 8, __add64($l5, 1));
$t22 = __loadI64($l2);
__storeI64($l1 + 8, $t22);
$t23 = __loadI64($l2 + 8);
__storeI64($l1 + 16, $t23);
$t24 = __loadI64($l2 + 16);
__storeI64($l1 + 24, $t24);
$t25 = __loadI64($l2 + 24);
__storeI64($l1 + 32, $t25);
break 2;
} while (false);
$t26 = __loadI328U($l1 + 240);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 56) & 0xFFFFFFFF, ($l1 + 248) & 0xFFFFFFFF, 56);
F1038::run(($l4 + 56) & 0xFFFFFFFF);
do {
$t28 = (($l3 & 1) === 0);
if ($t28) { break 1; }
F1566::run(($l4 + 56) & 0xFFFFFFFF);
} while (false);
$t29 = __loadI32($l0);
$l1 = $t29;
do {
$t30 = __loadI64($l0 + 8);
$l5 = $t30;
$t31 = __loadI64($l0 + 16);
$l6 = $t31;
$t32 = __ltu64($l5, $l6);
if ($t32) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l5, $l6, 584, 2472131761);
$t33 = __loadI32($l4 + 8);
$l1 = $t33;
$t34 = __loadI64($l4 + 16);
$l6 = $t34;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l6);
__storeI32($l0, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l5 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l1 + 104) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, 56);
__storeI64($l1 + 80, -4647714812233515008);
__storeI64($l1 + 72, -4647714812233515008);
__storeI328($l1, 19);
__storeI64($l1 + 40, 0);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 88, 0);
__storeI64($l1 + 96, 0);
__storeI64($l0 + 8, __add64($l5, 1));
$t35 = __loadI64($l2);
__storeI64($l1 + 8, $t35);
$t36 = __loadI64($l2 + 8);
__storeI64($l1 + 16, $t36);
$t37 = __loadI64($l2 + 16);
__storeI64($l1 + 24, $t37);
$t38 = __loadI64($l2 + 24);
__storeI64($l1 + 32, $t38);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 336) & 0xFFFFFFFF;
}
}
