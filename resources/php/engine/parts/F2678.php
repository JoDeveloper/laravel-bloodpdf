<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2678 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$t0 = __loadI64($l5 + 16);
$t1 = __ltu64($l3, $t0);
if ($t1) { break 1; }
__storeI328($l5 + 24, 2);
$l1 = 0;
__storeI64($l5 + 8, 0);
__storeI64($l5, $l2);
break 2;
} while (false);
$l7 = 0;
do {
$t2 = F2602::run($l0, $l1, __add64($l2, 1));
$l8 = $t2;
$t3 = !__ltu64($l8, $l1);
if ($t3) { break 1; }
do {
$t4 = __loadI328U((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t4;
$t5 = ($l9 !== 93);
if ($t5) { break 1; }
$l1 = __add64($l8, 1);
break 3;
} while (false);
$l7 = (int)(($l9 === 123));
} while (false);
$l10 = __add64($l3, 1);
$l2 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t6 = !__ltu64($l2, $l1);
if ($t6) { break 1; }
$t7 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t8 = ($t7 > 32);
if ($t8) { break 1; }
$t9 = F2602::run($l0, $l1, $l2);
$l2 = $t9;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t10 = !__ltu64($l2, $l1);
if ($t10) { break 1; }
$t11 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t11;
$t12 = ($l9 === 123);
if ($t12) { break 2; }
$t13 = ($l9 !== 91);
if ($t13) { break 1; }
$t14 = F2676::run($l0, $l1, $l2, $l10, $l4, $l5);
$l11 = $t14;
break 6;
} while (false);
__storeI328($l6 + 14, 0);
$t15 = F2680::run($l0, $l1, $l2, 93, $l4, ($l6 + 14) & 0xFFFFFFFF);
$l11 = $t15;
$t16 = __loadI328U($l6 + 14);
$l9 = $t16;
$t17 = ($l9 === 44);
if ($t17) { break 3; }
$t18 = ($l9 !== 93);
if ($t18) { break 2; }
$l1 = __add64($l11, 1);
break 10;
} while (false);
$t19 = __loadI64($l4 + 8);
$t20 = (($l7 & ((int)(($t19 === 1)))) !== 1);
if ($t20) { break 3; }
__storeI64($l6 + 336, 0);
__storeI64($l6 + 20, 0);
__storeI32($l6 + 16, 1097345);
__storeI64($l6 + 28, 0);
__storeI32($l6 + 36, 0);
__storeI64($l6 + 44, 0);
__storeI32($l6 + 40, 1097345);
__storeI64($l6 + 52, 0);
__storeI32($l6 + 60, 0);
__storeI64($l6 + 68, 0);
__storeI32($l6 + 64, 1097345);
__storeI64($l6 + 76, 0);
__storeI32($l6 + 84, 0);
__storeI64($l6 + 92, 0);
__storeI32($l6 + 88, 1097345);
__storeI64($l6 + 100, 0);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 112, 1097345);
__storeI32($l6 + 132, 0);
__storeI64($l6 + 124, 0);
__storeI64($l6 + 116, 0);
__storeI64($l6 + 140, 0);
__storeI32($l6 + 136, 1097345);
__storeI64($l6 + 148, 0);
__storeI32($l6 + 156, 0);
__storeI64($l6 + 164, 0);
__storeI32($l6 + 160, 1097345);
__storeI64($l6 + 172, 0);
__storeI32($l6 + 180, 0);
__storeI32($l6 + 184, 1097345);
__storeI328($l6 + 344, 0);
__fill($__bloodpdfEngineM, ($l6 + 188) & 0xFFFFFFFF, 0, 148);
__storeI328($l6 + 345, 2);
do {
$t21 = __loadI32($l4);
$l9 = $t21;
$t22 = __loadI328U($l9);
$t23 = ($t22 !== 5);
if ($t23) { break 1; }
$t24 = __loadI64($l9 + 16);
$l12 = $t24;
$t25 = __ltu64((__add64($l12, -9)), -8);
if ($t25) { break 1; }
$l13 = ($l6 + 336) & 0xFFFFFFFF;
$l14 = ($l6 + 272) & 0xFFFFFFFF;
$l15 = ($l6 + 208) & 0xFFFFFFFF;
$t26 = __loadI32($l9 + 8);
$l16 = $t26;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l17 === $l12);
if ($t27) { break 2; }
$l18 = ($l17 & 0xFFFFFFFF);
$l19 = __mul32($l18, 24);
$l20 = ($l16 + $l19) & 0xFFFFFFFF;
$t28 = __loadI64($l20 + 16);
$l11 = $t28;
$t29 = __loadI64($l20 + 8);
$l9 = (int)(($l11 < -6917529027641081856));
$l21 = ($l9) ? ((__shru64($l11, 56)) & 31) : $t29;
$t30 = __ltu64(5, $l21);
if ($t30) { break 3; }
$l17 = __add64($l17, 1);
$t31 = __loadI32($l20);
$l7 = ($l9) ? $l20 : $t31;
$l22 = 34;
$l23 = 8;
$l11 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l11 === 0);
if ($t32) { break 2; }
$t33 = __loadI328U($l7);
$l9 = $t33;
$t34 = ($l9 < 32);
if ($t34) { break 5; }
$t35 = (__s32((__s8_32($l9 & 255))) < __s32(0));
if ($t35) { break 5; }
$l24 = $l9 & 255;
$t36 = ($l24 === 34);
if ($t36) { break 5; }
$t37 = ($l24 === 92);
if ($t37) { break 5; }
$l11 = __add64($l11, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l22 = (($l9 & 255) << ($l23 & 63)) | $l22;
$l23 = __add64($l23, 8);
continue 1;
}
} while (false);
$l9 = ($l18 << (3 & 31)) & 0xFFFFFFFF;
__storeI64((($l15 + $l9) & 0xFFFFFFFF), $l22 | (3809792 << (($l21 << (3 & 63)) & 63)));
$l11 = __add64($l21, 3);
__storeI64((($l14 + $l9) & 0xFFFFFFFF), (($l11 === 8)) ? -1 : ((-1 << (($l11 << (3 & 63)) & 63)) ^ -1));
__storeI648((($l13 + $l18) & 0xFFFFFFFF), $l11);
$t38 = __loadI64($l20);
__storeI64($l6 + 360, $t38);
$t39 = __loadI64($l20 + 8);
__storeI64($l6 + 368, $t39);
$t40 = __loadI64($l20 + 16);
$l11 = $t40;
__storeI64($l6 + 376, $l11);
do {
do {
$t41 = ($l11 > 0);
if ($t41) { break 1; }
$t42 = ($l11 !== -5764607523034234880);
if ($t42) { break 2; }
} while (false);
F73::run(($l6 + 360) & 0xFFFFFFFF);
} while (false);
do {
$l9 = ((($l6 + 16) & 0xFFFFFFFF) + $l19) & 0xFFFFFFFF;
$t43 = __loadI64($l9 + 16);
$t44 = ($t43 < 1);
if ($t44) { break 1; }
F64::run($l9);
} while (false);
$t45 = __loadI64($l6 + 376);
__storeI64($l9 + 16, $t45);
$t46 = __loadI64($l6 + 368);
__storeI64($l9 + 8, $t46);
$t47 = __loadI64($l6 + 360);
__storeI64($l9, $t47);
continue 1;
}
} while (false);
__storeI328($l6 + 345, 1);
__storeI648($l6 + 344, $l12);
} while (false);
$l20 = ($l0 + 1) & 0xFFFFFFFF;
$t48 = __loadI648U($l6 + 336);
$l25 = __add64($t48, 1);
$l26 = __add64($l3, 2);
$l22 = __add64($l1, -8);
$t49 = __loadI328U($l6 + 344);
$l9 = $t49;
$l17 = ((($l9 < 8)) ? $l9 : 8);
$l16 = ($l6 + 216) & 0xFFFFFFFF;
$l18 = ($l6 + 337) & 0xFFFFFFFF;
$t50 = __loadI64($l6 + 272);
$l12 = $t50;
$t51 = __loadI64($l6 + 208);
$l21 = $t51;
$t52 = __loadI328U($l6 + 345);
$l7 = $t52;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t53 = !__ltu64($l2, $l1);
if ($t53) { break 1; }
$t54 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t55 = ($t54 > 32);
if ($t55) { break 1; }
$t56 = F2602::run($l0, $l1, $l2);
$l2 = $t56;
} while (false);
do {
do {
do {
do {
do {
$t57 = !__ltu64($l2, $l1);
if ($t57) { break 1; }
$t58 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t59 = ($t58 !== 123);
if ($t59) { break 1; }
$t60 = __loadI64($l5 + 16);
$l11 = $t60;
do {
do {
do {
do {
do {
$t61 = (($l7 & 255) !== 1);
if ($t61) { break 1; }
$t62 = __ltu64($l10, $l11);
if ($t62) { break 2; }
} while (false);
$l23 = __add64($l2, 1);
$t63 = __ltu64($l23, $l1);
if ($t63) { break 2; }
break 4;
} while (false);
$t64 = __loadI64($l4 + 8);
$l27 = $t64;
do {
do {
$t65 = __ltu64($l1, 8);
if ($t65) { break 1; }
$l13 = ((int)(($l3 !== 0))) | ((int)(__ltu64(7, $l27)));
$l23 = $l27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t66 = !__ltu64($l2, $l22);
if ($t66) { break 1; }
$t67 = __loadI64((($l20 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t68 = (($t67 & $l12) === $l21);
if ($t68) { break 2; }
} while (false);
$t69 = __loadI32($l4);
$t70 = F2681::run($t69, $l23);
$t71 = F2675::run($l0, $l1, $l2, $l10, $t70, $l4, $l5);
$l11 = $t71;
break 5;
} while (false);
__storeI64($l6 + 376, 0);
__storeI64($l6 + 368, 0);
__storeI64($l6 + 360, 0);
F2152::run(($l6 + 360) & 0xFFFFFFFF, $l17);
$l23 = __add64($l2, $l25);
$l11 = 1;
$l9 = $l16;
$l7 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI328($l6 + 359, 0);
$t72 = F2682::run($l0, $l1, $l23, 125, ($l6 + 360) & 0xFFFFFFFF, ($l6 + 359) & 0xFFFFFFFF);
$l2 = $t72;
do {
$t73 = __loadI328U($l6 + 359);
$l24 = $t73;
$t74 = ($l24 === 44);
if ($t74) { break 1; }
$t75 = ($l24 !== 125);
if ($t75) { break 4; }
$t76 = __loadI32($l6 + 360);
$t77 = __loadI64($l6 + 368);
$t78 = __loadI64($l6 + 376);
F2683::run(($l6 + 16) & 0xFFFFFFFF, $l11, $t76, $t77, $t78, $l4);
$l11 = __add64($l2, 1);
$t79 = __loadI64($l4 + 8);
$l23 = $t79;
$t80 = (($l13 | ((int)(__ltu64($l23, 8)))) !== 1);
if ($t80) { break 8; }
$t81 = !__ltu64($l2, $l1);
if ($t81) { break 8; }
$t82 = !__ltu64(1, (__sub64($l1, $l11)));
if ($t82) { break 8; }
$t83 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t84 = ($t83 !== 44);
if ($t84) { break 8; }
$l2 = __add64($l2, 2);
$t85 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t86 = ($t85 === 123);
if ($t86) { continue 3; }
break 8;
} while (false);
$l23 = __add64($l2, 1);
do {
$t87 = !__ltu64($l11, $l17);
if ($t87) { break 1; }
$t88 = !__ltu64($l2, $l22);
if ($t88) { break 1; }
$t89 = __loadI64((($l9 + 64) & 0xFFFFFFFF));
$t90 = __loadI64((($l0 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t91 = __loadI64($l9);
$t92 = (($t89 & $t90) !== $t91);
if ($t92) { break 1; }
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
$t93 = __loadI648U($l7);
$l23 = __add64($l23, $t93);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
$t94 = __loadI32($l6 + 360);
$t95 = __loadI64($l6 + 368);
$t96 = __loadI64($l6 + 376);
$t97 = F2684::run($l0, $l1, $l23, $l26, ($l6 + 16) & 0xFFFFFFFF, $l11, $t94, $t95, $t96, $l4, $l5);
$l11 = $t97;
break 3;
} while (false);
$t98 = __loadI32($l6 + 360);
$t99 = __loadI64($l6 + 368);
$t100 = __loadI64($l6 + 376);
$t101 = F2685::run($l0, $l1, $l23, $l2, $l26, ($l6 + 16) & 0xFFFFFFFF, $l11, $t98, $t99, $t100, $l4, $l5);
$l11 = $t101;
break 2;
} while (false);
$t102 = F2675::run($l0, $l1, $l2, $l10, 0, $l4, $l5);
$l11 = $t102;
} while (false);
$t103 = ($l11 === 0);
if ($t103) { break 6; }
$t104 = __loadI64($l4 + 8);
$t105 = ($t104 !== (__add64($l27, 1)));
if ($t105) { break 2; }
$l7 = 1;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$t106 = (($l19 & 255) < 4);
if ($t106) { break 7; }
$l7 = 2;
__storeI328($l6 + 345, 2);
break 7;
} while (false);
$t107 = __loadI328U((($l0 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t108 = ($t107 !== 125);
if ($t108) { break 2; }
$t109 = !__ltu64($l10, $l11);
if ($t109) { break 2; }
$t110 = F74::run($l4, 56, 3782672081);
$l9 = $t110;
__storeI328($l9, 5);
__fill($__bloodpdfEngineM, ($l9 + 8) & 0xFFFFFFFF, 0, 48);
$l11 = __add64($l2, 2);
break 6;
} while (false);
$l19 = 0;
$l7 = 1;
break 5;
} while (false);
$t111 = __loadI32($l4);
$t112 = __loadI64($l4 + 8);
$t113 = F2681::run($t111, $t112);
$t114 = F2675::run($l0, $l1, $l2, $l10, $t113, $l4, $l5);
$l11 = $t114;
break 2;
} while (false);
__storeI328($l6 + 15, 0);
$t115 = F2680::run($l0, $l1, $l2, 93, $l4, ($l6 + 15) & 0xFFFFFFFF);
$l11 = $t115;
do {
do {
$t116 = __loadI328U($l6 + 15);
$l9 = $t116;
$t117 = ($l9 === 44);
if ($t117) { break 1; }
$t118 = ($l9 !== 93);
if ($t118) { break 2; }
$l1 = __add64($l11, 1);
F2686::run(($l6 + 16) & 0xFFFFFFFF);
break 16;
} while (false);
$l2 = __add64($l11, 1);
$t119 = ($l3 !== 0);
if ($t119) { continue 6; }
$t120 = __loadI64($l4 + 8);
$t121 = ($t120 !== 8);
if ($t121) { continue 6; }
break 5;
} while (false);
$t122 = ($l11 !== 0);
if ($t122) { break 3; }
$t123 = F2674::run($l0, $l1, $l2, $l10, $l4, $l5);
$l11 = $t123;
} while (false);
$t124 = ($l11 !== 0);
if ($t124) { break 2; }
} while (false);
F2686::run(($l6 + 16) & 0xFFFFFFFF);
break 8;
} while (false);
do {
do {
$t125 = !__ltu64($l11, $l1);
if ($t125) { break 1; }
$t126 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t127 = ($t126 >= 33);
if ($t127) { break 2; }
} while (false);
$t128 = F2602::run($l0, $l1, $l11);
$l11 = $t128;
} while (false);
do {
do {
$t129 = !__ltu64($l11, $l1);
if ($t129) { break 1; }
do {
$t130 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t130;
$t131 = ($l9 !== 44);
if ($t131) { break 1; }
$l2 = __add64($l11, 1);
$t132 = ($l3 !== 0);
if ($t132) { continue 5; }
$t133 = __loadI64($l4 + 8);
$t134 = ($t133 !== 8);
if ($t134) { continue 5; }
break 4;
} while (false);
F2686::run(($l6 + 16) & 0xFFFFFFFF);
$t135 = ($l9 !== 93);
if ($t135) { break 2; }
$l1 = __add64($l11, 1);
break 13;
} while (false);
F2686::run(($l6 + 16) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 24, 6);
$l1 = 0;
__storeI64($l5 + 8, 0);
__storeI64($l5, $l11);
break 11;
} while (false);
F2687::run($l4, $l8, $l2, $l1);
continue 1;
}
} while (false);
$t136 = ($l11 !== 0);
if ($t136) { break 5; }
$t137 = F2674::run($l0, $l1, $l2, $l10, $l4, $l5);
$l11 = $t137;
break 3;
} while (false);
$l2 = __add64($l11, 1);
$t138 = ($l3 !== 0);
if ($t138) { continue 6; }
$t139 = __loadI64($l4 + 8);
$t140 = ($t139 !== 8);
if ($t140) { continue 6; }
break 5;
} while (false);
$t141 = F2675::run($l0, $l1, $l2, $l10, 0, $l4, $l5);
$l11 = $t141;
} while (false);
$t142 = (((int)(($l11 === 0))) === 0);
if ($t142) { break 2; }
} while (false);
$l1 = 0;
break 4;
} while (false);
do {
do {
$t143 = !__ltu64($l11, $l1);
if ($t143) { break 1; }
$t144 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t145 = ($t144 >= 33);
if ($t145) { break 2; }
} while (false);
$t146 = F2602::run($l0, $l1, $l11);
$l11 = $t146;
} while (false);
do {
$t147 = !__ltu64($l11, $l1);
if ($t147) { break 1; }
do {
$t148 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t148;
$t149 = ($l9 === 44);
if ($t149) { break 1; }
$t150 = ($l9 !== 93);
if ($t150) { break 2; }
$l1 = __add64($l11, 1);
break 5;
} while (false);
$l2 = __add64($l11, 1);
$t151 = ($l3 !== 0);
if ($t151) { continue 3; }
$t152 = __loadI64($l4 + 8);
$t153 = ($t152 !== 8);
if ($t153) { continue 3; }
break 2;
} while (false);
__storeI328($l5 + 24, 6);
$l1 = 0;
__storeI64($l5 + 8, 0);
__storeI64($l5, $l11);
break 3;
} while (false);
F2687::run($l4, $l8, $l2, $l1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 384) & 0xFFFFFFFF;
return $l1;
}
}
