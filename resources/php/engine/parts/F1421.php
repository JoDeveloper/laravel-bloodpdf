<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1421 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
$l10 = ($l0 + (((($l6 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t0 = __loadI3216U((($l10 + 676) & 0xFFFFFFFF));
$l11 = $t0;
$t1 = __loadI3216U((($l10 + 678) & 0xFFFFFFFF));
$l10 = $t1;
$t2 = ($l11 >= $l10);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 552);
$l12 = $t3;
$t4 = __loadI64($l8 + 8);
$l6 = $t4;
$l13 = $l10;
$l14 = $l11;
$t5 = F1422::run($l6, __sub64($l13, $l14));
$l15 = $t5;
__storeI32($l9 + 28, $l15);
$l6 = ((__ltu64($l6, 512)) ? $l6 : 512) << (3 & 63);
$l16 = (__ltu64(64, $l6)) ? $l6 : 64;
$l11 = (int)(($l12 !== 0));
$l17 = (int)(($l12 === 0));
$l18 = $l7 & 255;
$l19 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l14;
$t6 = ($l20 === $l13);
if ($t6) { break 3; }
$t7 = ($l15 === 0);
if ($t7) { break 3; }
$l14 = __add64($l20, 1);
$l21 = 1 << ($l20 & 63);
do {
$t8 = $l17;
if ($t8) { break 1; }
do {
$t9 = (($l11 & 1) === 0);
if ($t9) { break 1; }
$t10 = __loadI64($l8 + 8);
$l22 = $t10;
$l6 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l6 & 0xFFFFFFFF);
$l10 = ((__mul32($l11, 20)) + 18) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l11;
$l24 = $l6;
$t11 = ($l22 === $l24);
if ($t11) { break 2; }
$t12 = __loadI32($l8);
$l25 = $t12;
do {
$t13 = ($l18 === 0);
if ($t13) { break 1; }
$l26 = ($l25 + $l10) & 0xFFFFFFFF;
$l6 = __add64($l24, 1);
$l10 = ($l10 + 20) & 0xFFFFFFFF;
$l11 = ($l23 + 1) & 0xFFFFFFFF;
$t14 = __loadI328U($l26);
$t15 = ($t14 !== $l18);
if ($t15) { continue 2; }
} while (false);
break;
}
$l6 = __add64($l24, 1);
do {
$t16 = __loadI3216U((($l25 + (__mul32($l23, 20))) & 0xFFFFFFFF) + 12);
$l10 = $t16;
$t17 = __ltu64($l10, $l12);
if ($t17) { break 1; }
$l19 = -1;
break 4;
} while (false);
$t18 = __loadI32($l0 + 544);
$t19 = __loadI64((($t18 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t19 | $l19;
continue 2;
} while (false);
break;
}
$t20 = ($l19 === 0);
if ($t20) { break 5; }
} while (false);
$l11 = 0;
$t21 = (($l19 & $l21) === 0);
if ($t21) { continue 2; }
} while (false);
$t22 = __loadI64($l0 + 528);
$t23 = !__ltu64($l20, $t22);
if ($t23) { break 2; }
$t24 = __loadI64($l0 + 504);
$t25 = __loadI32($l0 + 520);
$t26 = __loadI3216U((($t25 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t26;
$t27 = !__ltu64($l23, $t24);
if ($t27) { continue 1; }
$t28 = __loadI32($l0 + 496);
$t29 = __loadI32((($t28 + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t29;
$l25 = $l10 >> (16 & 31);
$l10 = $l10 & 65535;
$t30 = ($l25 >= $l10);
if ($t30) { continue 1; }
do {
$l6 = $l25;
$l24 = __mul64($l6, 5);
$t31 = __loadI64($l0 + 480);
$t32 = !__ltu64($l24, $t31);
if ($t32) { break 1; }
$t33 = __loadI32($l0 + 472);
$t34 = __loadI32((($t33 + (((($l24 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = ($l17 | ((int)(($t34 > 83886079)))) | ((int)(__ltu64(1, (__sub64($l10, $l6)))));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t35 = $l15;
if ($t35) { break 1; }
$l15 = 0;
continue 4;
} while (false);
$t36 = __loadI64($l8 + 8);
$l24 = $t36;
$l24 = (__ltu64($l24, $l6)) ? $l6 : $l24;
$l10 = ((__mul32((($l6 & 0xFFFFFFFF)), 20)) + 12) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l24 === $l6);
if ($t37) { continue 4; }
do {
do {
$t38 = ($l18 === 0);
if ($t38) { break 1; }
$t39 = __loadI32($l8);
$t40 = __loadI328U((((($t39 + $l10) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF));
$t41 = ($t40 !== $l18);
if ($t41) { break 2; }
} while (false);
do {
$t42 = $l17;
if ($t42) { break 1; }
$t43 = __loadI32($l8);
$t44 = __loadI3216U((($t43 + $l10) & 0xFFFFFFFF));
$l25 = $t44;
$t45 = !__ltu64($l25, $l12);
if ($t45) { break 1; }
$t46 = __loadI32($l0 + 544);
$t47 = __loadI64((($t46 + (($l25 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t48 = (($t47 & $l21) === 0);
if ($t48) { break 2; }
} while (false);
F1423::run(($l9 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l23, $l6, $l7, 0, $l16, ($l9 + 28) & 0xFFFFFFFF, $l8);
do {
do {
do {
do {
$t49 = __loadI64($l9 + 8);
$t50 = ($t49 !== 1);
if ($t50) { break 1; }
$t51 = __loadI64($l9 + 16);
$l27 = $t51;
$t52 = ($l26 === 0);
if ($t52) { break 2; }
$l11 = ((int)(($l12 !== 0))) | $l11;
break 3;
} while (false);
$l6 = __add64($l6, 1);
break 3;
} while (false);
$t53 = __loadI64($l8 + 8);
$l24 = $t53;
$l20 = (__ltu64($l27, $l24)) ? $l27 : $l24;
$l24 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = !__ltu64($l24, $l20);
if ($t54) { break 2; }
$l22 = -1;
do {
$t55 = __loadI32($l8);
$t56 = __loadI3216U((($t55 + $l10) & 0xFFFFFFFF));
$l25 = $t56;
$t57 = !__ltu64($l25, $l12);
if ($t57) { break 1; }
$t58 = __loadI32($l0 + 544);
$t59 = __loadI64((($t58 + (($l25 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l22 = $t59 | $l19;
} while (false);
$l24 = __add64($l24, 1);
$l10 = ($l10 + 20) & 0xFFFFFFFF;
$l19 = $l22;
continue 1;
}
} while (false);
$l6 = __add64($l6, 1);
$l6 = (__ltu64($l6, $l27)) ? $l27 : $l6;
} while (false);
$t60 = __loadI32($l9 + 28);
$l15 = $t60;
continue 3;
} while (false);
$l10 = ($l10 + 20) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
break;
}
} while (false);
break;
}
F41::run(1526019093, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1526019093, 133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
}
}
