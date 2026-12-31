<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2122 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __ltu64($l1, $l3);
if ($t0) { break 1; }
F2114::run(($l4 + 24) & 0xFFFFFFFF, $l2, $l3);
$t1 = __loadI64($l4 + 24);
$l5 = $t1;
$t2 = !__ltu64($l5, $l3);
if ($t2) { break 1; }
$t3 = __loadI64($l4 + 32);
$l6 = $t3;
$t4 = !__ltu64($l6, $l3);
if ($t4) { break 1; }
$l7 = 0;
__storeI64($l4 + 72, 0);
$l8 = ($l6 & 0xFFFFFFFF);
$l9 = ($l0 + $l8) & 0xFFFFFFFF;
$l10 = ($l5 & 0xFFFFFFFF);
$l11 = ($l0 + $l10) & 0xFFFFFFFF;
$l12 = __sub64($l1, $l3);
$l13 = __add64($l12, 1);
$t5 = __loadI328U((($l2 + $l8) & 0xFFFFFFFF));
$l14 = $t5;
$t6 = __loadI328U((($l2 + $l10) & 0xFFFFFFFF));
$l15 = $t6;
do {
do {
do {
$t7 = !__ltu64(126, $l12);
if ($t7) { break 1; }
$l16 = __add64($l12, -127);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = __ltu64($l16, $l7);
if ($t8) { break 2; }
F2124::run($l4, $l11, $l13, $l9, $l13, $l7, $l13, $l15, $l14);
$t9 = __loadI64($l4);
$l7 = $t9;
$t10 = __loadI64($l4 + 8);
$l5 = $t10;
$t11 = __loadI64($l4 + 16);
$l17 = $t11;
$t12 = (($l5 | $l17) === 0);
if ($t12) { break 2; }
$l18 = (int)(($l5 === 0));
$l6 = ($l18) ? 0 : $l17;
$l5 = ($l18) ? $l17 : $l5;
$l19 = __add64($l7, 64);
$l17 = ($l18) ? $l19 : $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l5 === 0);
if ($t13) { break 2; }
do {
$l6 = __add64($l17, (__ctz64($l5)));
$t14 = __ltu64($l12, $l6);
if ($t14) { break 1; }
$t15 = F2126::run($l0, $l1, $l6, $l2, $l3);
$t16 = $t15 & 1;
if ($t16) { break 7; }
$t17 = F2127::run($l0, $l1, $l6, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF);
$t18 = $t17 & 1;
if ($t18) { break 8; }
} while (false);
$l5 = (__add64($l5, -1)) & $l5;
$t19 = ($l5 !== 0);
if ($t19) { continue 1; }
break;
}
$l6 = 0;
$l5 = $l20;
$l17 = $l19;
$t20 = ($l20 !== 0);
if ($t20) { continue 2; }
} while (false);
break;
}
$l7 = __add64($l7, 128);
continue 1;
}
} while (false);
$l21 = ($l7 & 0xFFFFFFFF);
$l18 = ($l0 + (($l10 + $l21) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l0 + (($l8 + $l21) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t21 = __ltu64(31, (__sub64($l13, $l7)));
if ($t21) { break 1; }
$l15 = $l15 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = __ltu64($l12, $l7);
if ($t22) { break 6; }
do {
$t23 = __loadI328U($l18);
$t24 = ($t23 !== $l15);
if ($t24) { break 1; }
$t25 = __loadI328U($l8);
$t26 = ($t25 !== ($l14 & 255));
if ($t26) { break 1; }
do {
$t27 = F2126::run($l0, $l1, $l7, $l2, $l3);
$t28 = (($t27 & 1) === 0);
if ($t28) { break 1; }
$l1 = $l7;
break 8;
} while (false);
$t29 = F2127::run($l0, $l1, $l7, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 1; }
$l6 = $l7;
break 6;
} while (false);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
F2125::run(($l4 + 40) & 0xFFFFFFFF, $l11, $l13, $l9, $l13, $l7, $l15, $l14);
$t31 = __loadI328U($l4 + 71);
$l10 = $t31;
$t32 = __loadI328U($l4 + 70);
$l21 = $t32;
$t33 = __loadI328U($l4 + 69);
$l22 = $t33;
$t34 = __loadI328U($l4 + 68);
$l23 = $t34;
$t35 = __loadI328U($l4 + 67);
$l24 = $t35;
$t36 = __loadI328U($l4 + 66);
$l25 = $t36;
$t37 = __loadI328U($l4 + 65);
$l26 = $t37;
$t38 = __loadI328U($l4 + 64);
$l27 = $t38;
$t39 = __loadI328U($l4 + 63);
$l28 = $t39;
$t40 = __loadI328U($l4 + 62);
$l29 = $t40;
$t41 = __loadI328U($l4 + 61);
$l30 = $t41;
$t42 = __loadI328U($l4 + 60);
$l31 = $t42;
$t43 = __loadI328U($l4 + 59);
$l32 = $t43;
$t44 = __loadI328U($l4 + 58);
$l33 = $t44;
$t45 = __loadI328U($l4 + 57);
$l34 = $t45;
$t46 = __loadI328U($l4 + 56);
$l35 = $t46;
$t47 = __loadI328U($l4 + 40);
$t48 = __loadI328U($l4 + 41);
$t49 = __loadI328U($l4 + 42);
$t50 = __loadI328U($l4 + 43);
$t51 = __loadI328U($l4 + 44);
$t52 = __loadI328U($l4 + 45);
$t53 = __loadI328U($l4 + 46);
$t54 = __loadI328U($l4 + 47);
$t55 = __loadI328U($l4 + 48);
$t56 = __loadI328U($l4 + 49);
$t57 = __loadI328U($l4 + 50);
$t58 = __loadI328U($l4 + 51);
$t59 = __loadI328U($l4 + 52);
$t60 = __loadI328U($l4 + 53);
$t61 = __loadI328U($l4 + 54);
$t62 = __loadI328U($l4 + 55);
$t63 = F748::run((0 - ($t47 & 1)) & 0xFFFFFFFF, (0 - ($t48 & 1)) & 0xFFFFFFFF, (0 - ($t49 & 1)) & 0xFFFFFFFF, (0 - ($t50 & 1)) & 0xFFFFFFFF, (0 - ($t51 & 1)) & 0xFFFFFFFF, (0 - ($t52 & 1)) & 0xFFFFFFFF, (0 - ($t53 & 1)) & 0xFFFFFFFF, (0 - ($t54 & 1)) & 0xFFFFFFFF, (0 - ($t55 & 1)) & 0xFFFFFFFF, (0 - ($t56 & 1)) & 0xFFFFFFFF, (0 - ($t57 & 1)) & 0xFFFFFFFF, (0 - ($t58 & 1)) & 0xFFFFFFFF, (0 - ($t59 & 1)) & 0xFFFFFFFF, (0 - ($t60 & 1)) & 0xFFFFFFFF, (0 - ($t61 & 1)) & 0xFFFFFFFF, (0 - ($t62 & 1)) & 0xFFFFFFFF);
$t64 = F748::run((0 - ($l35 & 1)) & 0xFFFFFFFF, (0 - ($l34 & 1)) & 0xFFFFFFFF, (0 - ($l33 & 1)) & 0xFFFFFFFF, (0 - ($l32 & 1)) & 0xFFFFFFFF, (0 - ($l31 & 1)) & 0xFFFFFFFF, (0 - ($l30 & 1)) & 0xFFFFFFFF, (0 - ($l29 & 1)) & 0xFFFFFFFF, (0 - ($l28 & 1)) & 0xFFFFFFFF, (0 - ($l27 & 1)) & 0xFFFFFFFF, (0 - ($l26 & 1)) & 0xFFFFFFFF, (0 - ($l25 & 1)) & 0xFFFFFFFF, (0 - ($l24 & 1)) & 0xFFFFFFFF, (0 - ($l23 & 1)) & 0xFFFFFFFF, (0 - ($l22 & 1)) & 0xFFFFFFFF, (0 - ($l21 & 1)) & 0xFFFFFFFF, (0 - ($l10 & 1)) & 0xFFFFFFFF);
$l5 = ($t63 | (($t64 << (16 & 31)) & 0xFFFFFFFF));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = ($l5 === 0);
if ($t65) { break 2; }
do {
$l6 = __add64((__ctz64($l5)), $l7);
$t66 = __ltu64($l12, $l6);
if ($t66) { break 1; }
$t67 = F2126::run($l0, $l1, $l6, $l2, $l3);
$t68 = $t67 & 1;
if ($t68) { break 5; }
$t69 = F2127::run($l0, $l1, $l6, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF);
$t70 = $t69 & 1;
if ($t70) { break 6; }
} while (false);
$l5 = (__add64($l5, -1)) & $l5;
continue 1;
}
} while (false);
$l18 = ($l18 + 32) & 0xFFFFFFFF;
$l8 = ($l8 + 32) & 0xFFFFFFFF;
$l7 = __add64($l7, 32);
continue 1;
}
} while (false);
$l1 = $l6;
break 2;
} while (false);
$l5 = __add64($l6, 1);
$t71 = F2128::run(($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l1, $l5), $l2, $l3);
$l1 = __add64($t71, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}
