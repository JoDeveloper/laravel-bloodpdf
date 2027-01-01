<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2658 {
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
F2708::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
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
$t11 = __loadI328U($l8 + 3);
$t12 = __loadI328U($l8 + 2);
$t13 = __loadI328U($l8 + 4);
$t14 = __loadI328U($l8 + 5);
$t15 = __loadI328U($l8 + 7);
$t16 = __loadI328U($l8 + 6);
$t17 = __loadI328U($l8 + 12);
$t18 = __loadI328U($l8 + 13);
$t19 = __loadI328U($l8 + 15);
$t20 = __loadI328U($l8 + 14);
$t21 = __loadI328U($l8 + 8);
$t22 = __loadI328U($l8 + 9);
$t23 = __loadI328U($l8 + 11);
$t24 = __loadI328U($l8 + 10);
$l8 = (((((int)((((($t9 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t10 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t11 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t12 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((((($t13 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t14 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t15 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t16 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((((($t17 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t18 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t19 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t20 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((((($t21 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t22 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t23 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t24 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t25 = (($l8 & 65535) === 0);
if ($t25) { break 1; }
$l3 = __add64($l3, ((__ctz32($l8))));
break 2;
} while (false);
do {
$l3 = __add64($l7, 17);
$t26 = !__ltu64($l3, $l2);
if ($t26) { break 1; }
$t27 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = ((((($t27 + 4294967248) & 0xFFFFFFFF) & 255) < 10)) ? (__add64($l7, 18)) : $l3;
} while (false);
do {
$t28 = !__ltu64($l3, $l2);
if ($t28) { break 1; }
$t29 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = __add64($l3, (((int)((((($t29 + 4294967248) & 0xFFFFFFFF) & 255) < 10)))));
} while (false);
$t30 = !__ltu64($l3, $l2);
if ($t30) { break 1; }
$t31 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t32 = (((($t31 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t32) { break 1; }
F2708::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l2, __add64($l3, 1));
$t33 = __loadI64($l4 + 72);
$l5 = $t33;
$t34 = __loadI64($l4 + 64);
$l6 = $t34;
break 2;
} while (false);
do {
$t35 = !__ltu64($l3, $l2);
if ($t35) { break 1; }
$t36 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t37 = ($t36 !== 46);
if ($t37) { break 1; }
do {
$l7 = __add64($l3, 1);
$t38 = __ltu64(15, (__sub64($l2, $l7)));
if ($t38) { break 1; }
F2709::run($l4, $l1, $l2, $l7, 0);
$t39 = __loadI64($l4 + 8);
$l5 = $t39;
$t40 = __loadI64($l4);
$l6 = $t40;
break 3;
} while (false);
do {
$l8 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t41 = __loadI328U($l8);
$t42 = __loadI328U($l8 + 1);
$t43 = __loadI328U($l8 + 3);
$t44 = __loadI328U($l8 + 2);
$t45 = __loadI328U($l8 + 4);
$t46 = __loadI328U($l8 + 5);
$t47 = __loadI328U($l8 + 7);
$t48 = __loadI328U($l8 + 6);
$t49 = __loadI328U($l8 + 12);
$t50 = __loadI328U($l8 + 13);
$t51 = __loadI328U($l8 + 15);
$t52 = __loadI328U($l8 + 14);
$t53 = __loadI328U($l8 + 8);
$t54 = __loadI328U($l8 + 9);
$t55 = __loadI328U($l8 + 11);
$t56 = __loadI328U($l8 + 10);
$l8 = ((((((int)((((($t41 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t42 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t43 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t44 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((((($t45 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t46 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t47 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t48 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((((($t49 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t50 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t51 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t52 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((((($t53 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) | ((((int)((((($t54 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((((($t55 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((((($t56 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t57 = $l8;
if ($t57) { break 1; }
F2709::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, __add64($l3, 17), 1);
$t58 = __loadI64($l4 + 24);
$l5 = $t58;
$t59 = __loadI64($l4 + 16);
$l6 = $t59;
break 3;
} while (false);
$t60 = $l8 & 1;
if ($t60) { break 2; }
$l3 = __add64($l7, ((__ctz32($l8))));
} while (false);
$l6 = 0;
do {
$t61 = !__ltu64($l3, $l2);
if ($t61) { break 1; }
$t62 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t63 = (($t62 & 223) !== 69);
if ($t63) { break 1; }
F2710::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2, $l3);
$t64 = __loadI64($l4 + 40);
$l5 = $t64;
$t65 = __loadI64($l4 + 32);
$l6 = $t65;
break 2;
} while (false);
$l5 = $l3;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
