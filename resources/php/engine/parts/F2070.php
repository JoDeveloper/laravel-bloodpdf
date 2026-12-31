<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2070 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 2;
do {
$t0 = !__ltu64($l3, $l2);
if ($t0) { break 1; }
do {
$t1 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = __add64($l3, (((int)(($t1 === 45)))));
$t2 = __ltu64($l7, $l2);
if ($t2) { break 1; }
$l6 = 1;
break 2;
} while (false);
$t3 = __loadI328U((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t3;
$t4 = (((($l8 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t4) { break 1; }
$l3 = __add64($l7, 1);
do {
$t5 = (($l8 & 255) === 48);
if ($t5) { break 1; }
do {
$t6 = __ltu64(15, (__sub64($l2, $l3)));
if ($t6) { break 1; }
F2075::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
$t7 = __loadI64($l4 + 56);
$l5 = $t7;
$t8 = __loadI64($l4 + 48);
$l6 = $t8;
break 3;
} while (false);
do {
$l8 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = __loadI328U($l8);
$t10 = __loadI328U($l8 + 1);
$t11 = __loadI328U($l8 + 2);
$t12 = __loadI328U($l8 + 3);
$t13 = __loadI328U($l8 + 4);
$t14 = __loadI328U($l8 + 5);
$t15 = __loadI328U($l8 + 6);
$t16 = __loadI328U($l8 + 7);
$t17 = __loadI328U($l8 + 8);
$t18 = __loadI328U($l8 + 9);
$t19 = __loadI328U($l8 + 10);
$t20 = __loadI328U($l8 + 11);
$t21 = __loadI328U($l8 + 12);
$t22 = __loadI328U($l8 + 13);
$t23 = __loadI328U($l8 + 14);
$t24 = __loadI328U($l8 + 15);
$t25 = F748::run((0 - ((int)((((($t9 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t10 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t11 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t12 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t13 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t14 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t15 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t16 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t17 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t18 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t19 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t20 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t21 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t22 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t23 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t24 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF);
$l8 = $t25;
$t26 = ($l8 === 0);
if ($t26) { break 1; }
$l3 = __add64($l3, ((__ctz32($l8))));
break 2;
} while (false);
do {
$l3 = __add64($l7, 17);
$t27 = !__ltu64($l3, $l2);
if ($t27) { break 1; }
$t28 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = ((((($t28 + 4294967248) & 0xFFFFFFFF) & 255) < 10)) ? (__add64($l7, 18)) : $l3;
} while (false);
do {
$t29 = !__ltu64($l3, $l2);
if ($t29) { break 1; }
$t30 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = __add64($l3, (((int)((((($t30 + 4294967248) & 0xFFFFFFFF) & 255) < 10)))));
} while (false);
$t31 = !__ltu64($l3, $l2);
if ($t31) { break 1; }
$t32 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t33 = (((($t32 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t33) { break 1; }
F2075::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l2, __add64($l3, 1));
$t34 = __loadI64($l4 + 72);
$l5 = $t34;
$t35 = __loadI64($l4 + 64);
$l6 = $t35;
break 2;
} while (false);
do {
$t36 = !__ltu64($l3, $l2);
if ($t36) { break 1; }
$t37 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t38 = ($t37 !== 46);
if ($t38) { break 1; }
do {
$l7 = __add64($l3, 1);
$t39 = __ltu64(15, (__sub64($l2, $l7)));
if ($t39) { break 1; }
F2076::run($l4, $l1, $l2, $l7, 0);
$t40 = __loadI64($l4 + 8);
$l5 = $t40;
$t41 = __loadI64($l4);
$l6 = $t41;
break 3;
} while (false);
do {
$l8 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t42 = __loadI328U($l8);
$t43 = __loadI328U($l8 + 1);
$t44 = __loadI328U($l8 + 2);
$t45 = __loadI328U($l8 + 3);
$t46 = __loadI328U($l8 + 4);
$t47 = __loadI328U($l8 + 5);
$t48 = __loadI328U($l8 + 6);
$t49 = __loadI328U($l8 + 7);
$t50 = __loadI328U($l8 + 8);
$t51 = __loadI328U($l8 + 9);
$t52 = __loadI328U($l8 + 10);
$t53 = __loadI328U($l8 + 11);
$t54 = __loadI328U($l8 + 12);
$t55 = __loadI328U($l8 + 13);
$t56 = __loadI328U($l8 + 14);
$t57 = __loadI328U($l8 + 15);
$t58 = F748::run((0 - ((int)((((($t42 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t43 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t44 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t45 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t46 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t47 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t48 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t49 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t50 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t51 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t52 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t53 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t54 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t55 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t56 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF, (0 - ((int)((((($t57 + 4294967238) & 0xFFFFFFFF) & 255) < 246)))) & 0xFFFFFFFF);
$l8 = $t58;
$t59 = $l8;
if ($t59) { break 1; }
F2076::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, __add64($l3, 17), 1);
$t60 = __loadI64($l4 + 24);
$l5 = $t60;
$t61 = __loadI64($l4 + 16);
$l6 = $t61;
break 3;
} while (false);
$t62 = $l8 & 1;
if ($t62) { break 2; }
$l3 = __add64($l7, ((__ctz32($l8))));
} while (false);
$l6 = 0;
do {
$t63 = !__ltu64($l3, $l2);
if ($t63) { break 1; }
$t64 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t65 = (($t64 & 223) !== 69);
if ($t65) { break 1; }
F2077::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2, $l3);
$t66 = __loadI64($l4 + 40);
$l5 = $t66;
$t67 = __loadI64($l4 + 32);
$l6 = $t67;
break 2;
} while (false);
$l5 = $l3;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
