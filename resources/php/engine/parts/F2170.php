<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2170 {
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
F41::run(1956224739, 77);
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
$t13 = __loadI328U($l13 + 2);
$l16 = $t13 ^ 48;
$t14 = __loadI328U($l13 + 3);
$l17 = $t14 ^ 48;
$t15 = __loadI328U($l13 + 4);
$l18 = $t15 ^ 48;
$t16 = __loadI328U($l13 + 5);
$l19 = $t16 ^ 48;
$t17 = __loadI328U($l13 + 6);
$l20 = $t17 ^ 48;
$t18 = __loadI328U($l13 + 7);
$l21 = $t18 ^ 48;
$t19 = __loadI328U($l13 + 8);
$l22 = $t19 ^ 48;
$t20 = __loadI328U($l13 + 9);
$l23 = $t20 ^ 48;
$t21 = __loadI328U($l13 + 10);
$l24 = $t21 ^ 48;
$t22 = __loadI328U($l13 + 11);
$l25 = $t22 ^ 48;
$t23 = __loadI328U($l13 + 12);
$l26 = $t23 ^ 48;
$t24 = __loadI328U($l13 + 13);
$l27 = $t24 ^ 48;
$t25 = __loadI328U($l13 + 14);
$l28 = $t25 ^ 48;
$t26 = __loadI328U($l13 + 15);
$l13 = $t26 ^ 48;
$t27 = F2012::run((int)((($l14 & 255) < 10)), (int)((($l15 & 255) < 10)), (int)((($l16 & 255) < 10)), (int)((($l17 & 255) < 10)), (int)((($l18 & 255) < 10)), (int)((($l19 & 255) < 10)), (int)((($l20 & 255) < 10)), (int)((($l21 & 255) < 10)), (int)((($l22 & 255) < 10)), (int)((($l23 & 255) < 10)), (int)((($l24 & 255) < 10)), (int)((($l25 & 255) < 10)), (int)((($l26 & 255) < 10)), (int)((($l27 & 255) < 10)), (int)((($l28 & 255) < 10)), (int)((($l13 & 255) < 10)));
$t28 = ($t27 === 0);
if ($t28) { break 2; }
$t29 = F2054::run($l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l13);
$t30 = F2171::run($l0, 44, $l1, 10000000000000000, $t29);
$l1 = $t30;
$l10 = __add64($l10, -16);
__storeI64($l7, $l10);
$l5 = __add64($l11, 16);
$l2 = __add64($l2, 16);
continue 6;
} while (false);
$t31 = __loadI64((($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = $t31 ^ 3472328296227680304;
$t32 = ((((__add64($l12, 434041037028460038)) | $l12) & -1085102592571150096) !== 0);
if ($t32) { break 1; }
$t33 = F2096::run($l12);
$t34 = F2171::run($l0, 44, $l1, 100000000, $t33);
$l1 = $t34;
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
$t35 = !__ltu64($l5, $l6);
if ($t35) { break 4; }
$t36 = __ltu64(14, $l12);
if ($t36) { break 4; }
$t37 = __ltu64(767, $l31);
if ($t37) { break 4; }
$t38 = ($l30 === $l12);
if ($t38) { break 3; }
do {
$t39 = __loadI328U($l13);
$l14 = $t39;
$t40 = ($l14 !== 46);
if ($t40) { break 1; }
$l5 = __add64($l5, 1);
break 5;
} while (false);
$l14 = ($l14 + 4294967248) & 0xFFFFFFFF;
$t41 = (($l14 & 255) > 9);
if ($t41) { break 4; }
$l29 = __add64((__mul64($l29, 10)), ($l14 & 255));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
F41::run(1956224739, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1956224739, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t42 = ($l12 === 0);
if ($t42) { break 1; }
$t43 = __loadI64((((((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 428456) & 0xFFFFFFFF));
$t44 = F2171::run($l0, 44, $l1, $t43, $l29);
$l1 = $t44;
$l10 = __sub64($l10, $l12);
__storeI64($l7, $l10);
$l2 = $l31;
continue 2;
} while (false);
$t45 = ($l5 !== $l11);
if ($t45) { continue 1; }
break;
}
} while (false);
do {
do {
do {
$t46 = ($l2 !== 768);
if ($t46) { break 1; }
$l12 = __sub64(0, $l11);
$l13 = ($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = !__ltu64($l11, $l6);
if ($t47) { break 2; }
$t48 = !__ltu64(15, (__add64($l6, $l12)));
if ($t48) { break 2; }
$t49 = __ltu64($l4, $l11);
if ($t49) { break 4; }
$t50 = !__ltu64(15, (__add64($l4, $l12)));
if ($t50) { break 4; }
do {
$t51 = __loadI328U($l13);
$l15 = $t51;
$t52 = __loadI328U($l13 + 1);
$l16 = $t52;
$t53 = __loadI328U($l13 + 2);
$l17 = $t53;
$t54 = __loadI328U($l13 + 3);
$l18 = $t54;
$t55 = __loadI328U($l13 + 4);
$l19 = $t55;
$t56 = __loadI328U($l13 + 5);
$l20 = $t56;
$t57 = __loadI328U($l13 + 6);
$l21 = $t57;
$t58 = __loadI328U($l13 + 7);
$l22 = $t58;
$t59 = __loadI328U($l13 + 8);
$l23 = $t59;
$t60 = __loadI328U($l13 + 9);
$l24 = $t60;
$t61 = __loadI328U($l13 + 10);
$l25 = $t61;
$t62 = __loadI328U($l13 + 11);
$l26 = $t62;
$t63 = __loadI328U($l13 + 12);
$l27 = $t63;
$t64 = __loadI328U($l13 + 13);
$l28 = $t64;
$t65 = __loadI328U($l13 + 14);
$l32 = $t65;
$t66 = __loadI328U($l13 + 15);
$l33 = $t66;
$t67 = F2013::run((int)(($l15 !== 48)), (int)(($l16 !== 48)), (int)(($l17 !== 48)), (int)(($l18 !== 48)), (int)(($l19 !== 48)), (int)(($l20 !== 48)), (int)(($l21 !== 48)), (int)(($l22 !== 48)), (int)(($l23 !== 48)), (int)(($l24 !== 48)), (int)(($l25 !== 48)), (int)(($l26 !== 48)), (int)(($l27 !== 48)), (int)(($l28 !== 48)), (int)(($l32 !== 48)), (int)(($l33 !== 48)));
$l3 = $t67;
$t68 = ($l3 === 0);
if ($t68) { break 1; }
$t69 = F2012::run((int)((($l15 ^ 48) < 10)), (int)((($l16 ^ 48) < 10)), (int)((($l17 ^ 48) < 10)), (int)((($l18 ^ 48) < 10)), (int)((($l19 ^ 48) < 10)), (int)((($l20 ^ 48) < 10)), (int)((($l21 ^ 48) < 10)), (int)((($l22 ^ 48) < 10)), (int)((($l23 ^ 48) < 10)), (int)((($l24 ^ 48) < 10)), (int)((($l25 ^ 48) < 10)), (int)((($l26 ^ 48) < 10)), (int)((($l27 ^ 48) < 10)), (int)((($l28 ^ 48) < 10)), (int)((($l32 ^ 48) < 10)), (int)((($l33 ^ 48) < 10)));
$t70 = ($t69 === 0);
if ($t70) { break 3; }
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
$t71 = !__ltu64($l11, $l6);
if ($t71) { break 2; }
$t72 = !__ltu64($l11, $l4);
if ($t72) { break 5; }
do {
do {
$t73 = __loadI328U($l13);
$t74 = ($t73 + 4294967250) & 0xFFFFFFFF;
if ($t74 === 0) { break 2; } elseif ($t74 === 1) { break 1; } elseif ($t74 === 2) { break 2; } else { break 1; }
} while (false);
$l14 = 1;
} while (false);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
$l2 = 768;
$t75 = (($l14 & 1) === 0);
if ($t75) { break 1; }
$t76 = F2171::run($l0, 44, $l1, 10, 1);
$l1 = $t76;
__storeI64($l7, __add64($l10, -1));
$l2 = 769;
} while (false);
__storeI64($l8, $l2);
$s0 = $l1;
return $s0;
} while (false);
F41::run(1956224739, 243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1956224739, 286);
throw new \RuntimeException('wasm trap: unreachable');
}
}
