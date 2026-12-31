<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1805 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F64::run(($l3 + 200) & 0xFFFFFFFF, $l1);
$t0 = __loadI32($l3 + 200);
$l4 = $t0;
do {
do {
$t1 = __loadI64($l3 + 208);
$l5 = $t1;
$t2 = !__ltu64((__add64($l5, -5)), -4);
if ($t2) { break 1; }
$t3 = __loadI64($l3 + 216);
F69::run($l4, $l5, $t3);
__storeI328($l0, 0);
break 2;
} while (false);
$l6 = ($l0 + 80) & 0xFFFFFFFF;
$l7 = ($l0 + 56) & 0xFFFFFFFF;
$l8 = ($l0 + 32) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ($l3 + 88) & 0xFFFFFFFF;
$l11 = ($l3 + 64) & 0xFFFFFFFF;
$l12 = ((($l3 + 16) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l13 = ($l3 + 119) & 0xFFFFFFFF;
$l1 = (($l3 + 168) & 0xFFFFFFFF) | 1;
$l14 = 0;
$l15 = 0;
$t4 = __loadI64($l3 + 216);
$l16 = $t4;
$l17 = 0;
$l18 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l5 === $l15);
if ($t5) { break 2; }
F82::run(($l3 + 168) & 0xFFFFFFFF, ($l4 + $l17) & 0xFFFFFFFF, $l2);
$t6 = __loadI64($l1);
__storeI64($l3 + 112, $t6);
$t7 = __loadI64($l1 + 8);
__storeI64($l3 + 120, $t7);
$t8 = __loadI64($l1 + 16);
__storeI64($l3 + 128, $t8);
$t9 = __loadI64($l1 + 23);
__storeI64($l3 + 135, $t9);
$t10 = __loadI328U($l3 + 168);
$t11 = ($t10 !== 1);
if ($t11) { break 3; }
$t12 = __loadI64($l13 + 16);
__storeI64($l3 + 160, $t12);
$t13 = __loadI64($l13 + 8);
__storeI64($l3 + 152, $t13);
$t14 = __loadI64($l13);
__storeI64($l3 + 144, $t14);
do {
$t15 = __ltu64($l15, $l18);
if ($t15) { break 1; }
F68::run($l3, $l14, $l15, $l18, 24, 1790582401);
$t16 = __loadI32($l3);
$l14 = $t16;
$t17 = __loadI64($l3 + 8);
$l18 = $t17;
} while (false);
$t18 = __loadI64($l3 + 144);
$l19 = $t18;
$t19 = __loadI64($l3 + 152);
$l20 = $t19;
$l21 = ($l14 + $l17) & 0xFFFFFFFF;
$t20 = __loadI64($l3 + 160);
__storeI64($l21 + 16, $t20);
__storeI64($l21 + 8, $l20);
__storeI64($l21, $l19);
$l15 = __add64($l15, 1);
$l17 = ($l17 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F69::run($l4, $l5, $l16);
$l15 = __add64($l5, -1);
$t21 = __ltu64(3, $l15);
if ($t21) { break 6; }
$t22 = ($l15 & 0xFFFFFFFF);
if ($t22 === 0) { break 2; } elseif ($t22 === 1) { break 3; } elseif ($t22 === 2) { break 4; } elseif ($t22 === 3) { break 5; } else { break 2; }
} while (false);
F69::run($l4, $l5, $l16);
do {
$t23 = ($l18 === 0);
if ($t23) { break 1; }
F70::run($l14);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
$t24 = __loadI64($l14 + 16);
__storeI64($l3 + 32, $t24);
$t25 = __loadI64($l14 + 8);
__storeI64($l3 + 24, $t25);
$t26 = __loadI64($l14);
__storeI64($l3 + 16, $t26);
$t27 = __loadI64($l14 + 16);
__storeI64($l12 + 16, $t27);
$t28 = __loadI64($l14 + 8);
__storeI64($l12 + 8, $t28);
$t29 = __loadI64($l14);
__storeI64($l12, $t29);
$t30 = __loadI64($l14 + 16);
__storeI64($l11 + 16, $t30);
$t31 = __loadI64($l14 + 8);
__storeI64($l11 + 8, $t31);
$t32 = __loadI64($l14);
__storeI64($l11, $t32);
$t33 = __loadI64($l14);
__storeI64($l10, $t33);
$t34 = __loadI64($l14 + 8);
__storeI64($l10 + 8, $t34);
$t35 = __loadI64($l14 + 16);
__storeI64($l10 + 16, $t35);
do {
$t36 = ($l18 === 0);
if ($t36) { break 1; }
F70::run($l14);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l9, ($l3 + 16) & 0xFFFFFFFF, 96);
break 5;
} while (false);
$t37 = __loadI64($l14 + 16);
__storeI64($l9 + 16, $t37);
$t38 = __loadI64($l14 + 8);
__storeI64($l9 + 8, $t38);
$t39 = __loadI64($l14);
__storeI64($l9, $t39);
$l1 = ($l14 + 40) & 0xFFFFFFFF;
$t40 = __loadI64($l1);
__storeI64($l8 + 16, $t40);
$l17 = ($l14 + 32) & 0xFFFFFFFF;
$t41 = __loadI64($l17);
__storeI64($l8 + 8, $t41);
$l13 = ($l14 + 24) & 0xFFFFFFFF;
$t42 = __loadI64($l13);
__storeI64($l8, $t42);
$t43 = __loadI64($l14);
__storeI64($l7, $t43);
$t44 = __loadI64($l14 + 8);
__storeI64($l7 + 8, $t44);
$t45 = __loadI64($l14 + 16);
__storeI64($l7 + 16, $t45);
$t46 = __loadI64($l1);
__storeI64($l6 + 16, $t46);
$t47 = __loadI64($l13);
__storeI64($l6, $t47);
$t48 = __loadI64($l17);
__storeI64($l6 + 8, $t48);
do {
$t49 = ($l18 === 0);
if ($t49) { break 1; }
F70::run($l14);
} while (false);
__storeI328($l0, 1);
break 4;
} while (false);
$t50 = __loadI64($l14 + 16);
__storeI64($l9 + 16, $t50);
$t51 = __loadI64($l14 + 8);
__storeI64($l9 + 8, $t51);
$t52 = __loadI64($l14);
__storeI64($l9, $t52);
$l1 = ($l14 + 40) & 0xFFFFFFFF;
$t53 = __loadI64($l1);
__storeI64($l8 + 16, $t53);
$l17 = ($l14 + 32) & 0xFFFFFFFF;
$t54 = __loadI64($l17);
__storeI64($l8 + 8, $t54);
$l13 = ($l14 + 24) & 0xFFFFFFFF;
$t55 = __loadI64($l13);
__storeI64($l8, $t55);
$t56 = __loadI64((($l14 + 48) & 0xFFFFFFFF));
__storeI64($l7, $t56);
$t57 = __loadI64((($l14 + 56) & 0xFFFFFFFF));
__storeI64($l7 + 8, $t57);
$t58 = __loadI64((($l14 + 64) & 0xFFFFFFFF));
__storeI64($l7 + 16, $t58);
$t59 = __loadI64($l1);
__storeI64($l6 + 16, $t59);
$t60 = __loadI64($l13);
__storeI64($l6, $t60);
$t61 = __loadI64($l17);
__storeI64($l6 + 8, $t61);
do {
$t62 = ($l18 === 0);
if ($t62) { break 1; }
F70::run($l14);
} while (false);
__storeI328($l0, 1);
break 3;
} while (false);
$t63 = __loadI64($l14 + 16);
__storeI64($l9 + 16, $t63);
$t64 = __loadI64($l14 + 8);
__storeI64($l9 + 8, $t64);
$t65 = __loadI64($l14);
__storeI64($l9, $t65);
$t66 = __loadI64((($l14 + 40) & 0xFFFFFFFF));
__storeI64($l8 + 16, $t66);
$t67 = __loadI64((($l14 + 32) & 0xFFFFFFFF));
__storeI64($l8 + 8, $t67);
$t68 = __loadI64((($l14 + 24) & 0xFFFFFFFF));
__storeI64($l8, $t68);
$t69 = __loadI64((($l14 + 64) & 0xFFFFFFFF));
__storeI64($l7 + 16, $t69);
$t70 = __loadI64((($l14 + 56) & 0xFFFFFFFF));
__storeI64($l7 + 8, $t70);
$t71 = __loadI64((($l14 + 48) & 0xFFFFFFFF));
__storeI64($l7, $t71);
$t72 = __loadI64((($l14 + 72) & 0xFFFFFFFF));
__storeI64($l6, $t72);
$t73 = __loadI64((($l14 + 80) & 0xFFFFFFFF));
__storeI64($l6 + 8, $t73);
$t74 = __loadI64((($l14 + 88) & 0xFFFFFFFF));
__storeI64($l6 + 16, $t74);
do {
$t75 = ($l18 === 0);
if ($t75) { break 1; }
F70::run($l14);
} while (false);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t76 = ($l18 === 0);
if ($t76) { break 1; }
F70::run($l14);
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
}
}
