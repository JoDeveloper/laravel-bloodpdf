<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2731 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l9 = __add64($l4, -8);
$t0 = __loadI64($l7);
$l10 = $t0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l5;
$t1 = !__ltu64($l11, $l6);
if ($t1) { break 2; }
$t2 = __ltu64(767, $l2);
if ($t2) { break 2; }
do {
do {
do {
do {
do {
do {
do {
$l12 = __sub64($l6, $l11);
$t3 = __ltu64($l12, 16);
if ($t3) { break 1; }
$t4 = __ltu64($l2, 753);
if ($t4) { break 2; }
} while (false);
$t5 = __ltu64($l12, 8);
if ($t5) { break 3; }
$t6 = !__ltu64($l2, 761);
if ($t6) { break 3; }
do {
$t7 = __ltu64($l4, 8);
if ($t7) { break 1; }
$t8 = !__ltu64($l9, $l11);
if ($t8) { break 3; }
} while (false);
F48::run(1956224739, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = __ltu64($l4, $l11);
if ($t9) { break 3; }
$t10 = !__ltu64(15, (__sub64($l4, $l11)));
if ($t10) { break 3; }
$l13 = ($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t11 = __loadI328U($l13);
$l14 = $t11 ^ 48;
$t12 = __loadI328U($l13 + 1);
$l15 = $t12 ^ 48;
$t13 = __loadI328U($l13 + 3);
$l16 = $t13 ^ 48;
$t14 = __loadI328U($l13 + 2);
$l17 = $t14 ^ 48;
$t15 = __loadI328U($l13 + 4);
$l18 = $t15 ^ 48;
$t16 = __loadI328U($l13 + 5);
$l19 = $t16 ^ 48;
$t17 = __loadI328U($l13 + 7);
$l20 = $t17 ^ 48;
$t18 = __loadI328U($l13 + 6);
$l21 = $t18 ^ 48;
$t19 = __loadI328U($l13 + 12);
$l22 = $t19 ^ 48;
$t20 = __loadI328U($l13 + 13);
$l23 = $t20 ^ 48;
$t21 = __loadI328U($l13 + 15);
$l24 = $t21 ^ 48;
$t22 = __loadI328U($l13 + 14);
$l25 = $t22 ^ 48;
$t23 = __loadI328U($l13 + 8);
$l26 = $t23 ^ 48;
$t24 = __loadI328U($l13 + 9);
$l27 = $t24 ^ 48;
$t25 = __loadI328U($l13 + 11);
$l28 = $t25 ^ 48;
$t26 = __loadI328U($l13 + 10);
$l13 = $t26 ^ 48;
$t27 = ((((((int)((($l14 & 255) > 9))) | ((((int)((($l15 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l16 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l17 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l18 & 255) > 9))) | ((((int)((($l19 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l20 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l21 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l22 & 255) > 9))) | ((((int)((($l23 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l24 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l25 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l26 & 255) > 9))) | ((((int)((($l27 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l28 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l13 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ($t27) { break 2; }
$t28 = F2605::run($l14, $l15, $l17, $l16, $l18, $l19, $l21, $l20, $l26, $l27, $l13, $l28, $l22, $l23, $l25, $l24);
$t29 = F2735::run($l0, 44, $l1, 10000000000000000, $t28);
$l1 = $t29;
$l10 = __add64($l10, -16);
__storeI64($l7, $l10);
$l5 = __add64($l11, 16);
$l2 = __add64($l2, 16);
continue 6;
} while (false);
$t30 = __loadI64((($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = $t30 ^ 3472328296227680304;
$t31 = ((((__add64($l12, 434041037028460038)) | $l12) & -1085102592571150096) !== 0);
if ($t31) { break 1; }
$t32 = F2628::run($l12);
$t33 = F2735::run($l0, 44, $l1, 100000000, $t32);
$l1 = $t33;
$l10 = __add64($l10, -8);
__storeI64($l7, $l10);
$l5 = __add64($l11, 8);
$l2 = __add64($l2, 8);
continue 5;
} while (false);
$l29 = 0;
$l12 = __sub64($l4, $l11);
$l30 = (__ltu64($l4, $l12)) ? 0 : $l12;
$l13 = ($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = __add64($l2, $l12);
$l5 = __add64($l11, $l12);
$t34 = !__ltu64($l5, $l6);
if ($t34) { break 4; }
$t35 = __ltu64(14, $l12);
if ($t35) { break 4; }
$t36 = __ltu64(767, $l31);
if ($t36) { break 4; }
$t37 = ($l30 === $l12);
if ($t37) { break 3; }
do {
$t38 = __loadI328U($l13);
$l14 = $t38;
$t39 = ($l14 !== 46);
if ($t39) { break 1; }
$l5 = __add64($l5, 1);
break 5;
} while (false);
$l14 = ($l14 + 4294967248) & 0xFFFFFFFF;
$t40 = (($l14 & 255) > 9);
if ($t40) { break 4; }
$l29 = __add64((__mul64($l29, 10)), ($l14 & 255));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
F48::run(1956224739, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1956224739, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t41 = ($l12 === 0);
if ($t41) { break 1; }
$t42 = __loadI64((((((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1288248) & 0xFFFFFFFF));
$t43 = F2735::run($l0, 44, $l1, $t42, $l29);
$l1 = $t43;
$l10 = __sub64($l10, $l12);
__storeI64($l7, $l10);
$l2 = $l31;
continue 2;
} while (false);
$t44 = ($l5 !== $l11);
if ($t44) { continue 1; }
break;
}
} while (false);
do {
do {
do {
$t45 = ($l2 !== 768);
if ($t45) { break 1; }
$l12 = __sub64(0, $l11);
$l13 = ($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = !__ltu64($l11, $l6);
if ($t46) { break 2; }
$t47 = !__ltu64(15, (__add64($l6, $l12)));
if ($t47) { break 2; }
$t48 = __ltu64($l4, $l11);
if ($t48) { break 4; }
$t49 = !__ltu64(15, (__add64($l4, $l12)));
if ($t49) { break 4; }
do {
$t50 = __loadI328U($l13);
$l15 = $t50;
$t51 = __loadI328U($l13 + 1);
$l16 = $t51;
$t52 = __loadI328U($l13 + 3);
$l17 = $t52;
$t53 = __loadI328U($l13 + 2);
$l18 = $t53;
$t54 = __loadI328U($l13 + 4);
$l19 = $t54;
$t55 = __loadI328U($l13 + 5);
$l20 = $t55;
$t56 = __loadI328U($l13 + 7);
$l21 = $t56;
$t57 = __loadI328U($l13 + 6);
$l22 = $t57;
$t58 = __loadI328U($l13 + 12);
$l23 = $t58;
$t59 = __loadI328U($l13 + 13);
$l24 = $t59;
$t60 = __loadI328U($l13 + 15);
$l25 = $t60;
$t61 = __loadI328U($l13 + 14);
$l26 = $t61;
$t62 = __loadI328U($l13 + 8);
$l27 = $t62;
$t63 = __loadI328U($l13 + 9);
$l28 = $t63;
$t64 = __loadI328U($l13 + 11);
$l32 = $t64;
$t65 = __loadI328U($l13 + 10);
$l33 = $t65;
$l3 = ((((((int)(($l15 !== 48))) | ((((int)(($l16 !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l17 !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l18 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l19 !== 48))) | ((((int)(($l20 !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l21 !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l22 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l23 !== 48))) | ((((int)(($l24 !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l25 !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l26 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l27 !== 48))) | ((((int)(($l28 !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l32 !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l33 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t66 = ($l3 === 0);
if ($t66) { break 1; }
$t67 = ((((((int)((($l15 ^ 48) > 9))) | ((((int)((($l16 ^ 48) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l17 ^ 48) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l18 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l19 ^ 48) > 9))) | ((((int)((($l20 ^ 48) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l21 ^ 48) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l22 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l23 ^ 48) > 9))) | ((((int)((($l24 ^ 48) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l25 ^ 48) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l26 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l27 ^ 48) > 9))) | ((((int)((($l28 ^ 48) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l32 ^ 48) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l33 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ($t67) { break 3; }
} while (false);
$l12 = __add64($l12, -16);
$l13 = ($l13 + 16) & 0xFFFFFFFF;
$l11 = __add64($l11, 16);
$l14 = ((int)(($l3 !== 0))) | $l14;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = !__ltu64($l11, $l6);
if ($t68) { break 2; }
$t69 = !__ltu64($l11, $l4);
if ($t69) { break 5; }
do {
do {
$t70 = __loadI328U($l13);
$t71 = ($t70 + 4294967250) & 0xFFFFFFFF;
if ($t71 === 0) { break 2; } elseif ($t71 === 1) { break 1; } elseif ($t71 === 2) { break 2; } else { break 1; }
} while (false);
$l14 = 1;
} while (false);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
$l2 = 768;
$t72 = (($l14 & 1) === 0);
if ($t72) { break 1; }
$t73 = F2735::run($l0, 44, $l1, 10, 1);
$l1 = $t73;
__storeI64($l7, __add64($l10, -1));
$l2 = 769;
} while (false);
__storeI64($l8, $l2);
$s0 = $l1;
return $s0;
} while (false);
F48::run(1956224739, 243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1956224739, 286);
throw new \RuntimeException('wasm trap: unreachable');
}
}
