<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2094 {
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
$l6 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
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
$t2 = F2051::run($l0, $l1, __add64($l2, 1));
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
$t9 = F2051::run($l0, $l1, $l2);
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
$t10 = !__ltu64($l2, $l1);
if ($t10) { break 1; }
$t11 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t11;
$t12 = ($l9 === 123);
if ($t12) { break 2; }
$t13 = ($l9 !== 91);
if ($t13) { break 1; }
$t14 = F2149::run($l0, $l1, $l2, $l10, $l4, $l5);
$l11 = $t14;
break 5;
} while (false);
__storeI328($l6 + 30, 0);
$t15 = F2145::run($l0, $l1, $l2, 93, $l4, ($l6 + 30) & 0xFFFFFFFF);
$l11 = $t15;
$t16 = __loadI328U($l6 + 30);
$l9 = $t16;
$t17 = ($l9 === 44);
if ($t17) { break 2; }
$t18 = ($l9 !== 93);
if ($t18) { break 3; }
$l1 = __add64($l11, 1);
break 9;
} while (false);
$t19 = F2148::run($l0, $l1, $l2, $l10, 0, $l4, $l5);
$l11 = $t19;
break 3;
} while (false);
$l2 = __add64($l11, 1);
$t20 = ($l3 !== 0);
if ($t20) { continue 6; }
$t21 = __loadI64($l4 + 8);
$t22 = ($t21 !== 8);
if ($t22) { continue 6; }
break 5;
} while (false);
$t23 = ($l11 !== 0);
if ($t23) { break 2; }
$t24 = F2146::run($l0, $l1, $l2, $l10, $l4, $l5);
$l11 = $t24;
} while (false);
$t25 = ($l11 === 0);
if ($t25) { break 2; }
} while (false);
do {
do {
$t26 = !__ltu64($l11, $l1);
if ($t26) { break 1; }
$t27 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t28 = ($t27 >= 33);
if ($t28) { break 2; }
} while (false);
$t29 = F2051::run($l0, $l1, $l11);
$l11 = $t29;
} while (false);
do {
do {
$t30 = !__ltu64($l11, $l1);
if ($t30) { break 1; }
do {
$t31 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t31;
$t32 = ($l9 === 44);
if ($t32) { break 1; }
$t33 = ($l9 !== 93);
if ($t33) { break 2; }
$l1 = __add64($l11, 1);
break 7;
} while (false);
$l2 = __add64($l11, 1);
$t34 = ($l7 === 0);
if ($t34) { break 2; }
$t35 = __loadI64($l4 + 8);
$t36 = ($t35 !== 1);
if ($t36) { break 2; }
$t37 = !__ltu64($l2, $l1);
if ($t37) { break 2; }
$t38 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t39 = ($t38 !== 123);
if ($t39) { break 2; }
__storeI64($l6 + 352, 0);
__storeI64($l6 + 36, 0);
__storeI32($l6 + 32, 309776);
__storeI64($l6 + 44, 0);
__storeI32($l6 + 52, 0);
__storeI64($l6 + 60, 0);
__storeI32($l6 + 56, 309776);
__storeI64($l6 + 68, 0);
__storeI32($l6 + 76, 0);
__storeI64($l6 + 84, 0);
__storeI32($l6 + 80, 309776);
__storeI64($l6 + 92, 0);
__storeI32($l6 + 100, 0);
__storeI64($l6 + 108, 0);
__storeI32($l6 + 104, 309776);
__storeI64($l6 + 116, 0);
__storeI32($l6 + 124, 0);
__storeI32($l6 + 128, 309776);
__storeI32($l6 + 148, 0);
__storeI64($l6 + 140, 0);
__storeI64($l6 + 132, 0);
__storeI64($l6 + 156, 0);
__storeI32($l6 + 152, 309776);
__storeI64($l6 + 164, 0);
__storeI32($l6 + 172, 0);
__storeI64($l6 + 180, 0);
__storeI32($l6 + 176, 309776);
__storeI64($l6 + 188, 0);
__storeI32($l6 + 196, 0);
__storeI32($l6 + 200, 309776);
__storeI328($l6 + 360, 0);
__fill($__bloodpdfEngineM, ($l6 + 204) & 0xFFFFFFFF, 0, 148);
__storeI328($l6 + 361, 2);
do {
$t40 = __loadI32($l4);
$l9 = $t40;
$t41 = __loadI328U($l9);
$t42 = ($t41 !== 5);
if ($t42) { break 1; }
$t43 = __loadI64($l9 + 16);
$l12 = $t43;
$t44 = __ltu64((__add64($l12, -9)), -8);
if ($t44) { break 1; }
$l13 = ($l6 + 352) & 0xFFFFFFFF;
$l14 = ($l6 + 288) & 0xFFFFFFFF;
$l15 = ($l6 + 224) & 0xFFFFFFFF;
$t45 = __loadI32($l9 + 8);
$l16 = $t45;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l17 === $l12);
if ($t46) { break 2; }
$l18 = ($l17 & 0xFFFFFFFF);
$l19 = __mul32($l18, 24);
$l20 = ($l16 + $l19) & 0xFFFFFFFF;
$t47 = __loadI64($l20 + 16);
$l11 = $t47;
$t48 = __loadI64($l20 + 8);
$l9 = (int)(($l11 < -6917529027641081856));
$l21 = ($l9) ? ((__shru64($l11, 56)) & 31) : $t48;
$t49 = __ltu64(5, $l21);
if ($t49) { break 3; }
$l17 = __add64($l17, 1);
$t50 = __loadI32($l20);
$l7 = ($l9) ? $l20 : $t50;
$l22 = 34;
$l23 = 8;
$l11 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l11 === 0);
if ($t51) { break 2; }
$t52 = __loadI328S($l7);
$l9 = $t52;
$t53 = (__s32($l9) < __s32(32));
if ($t53) { break 5; }
$t54 = ($l9 === 34);
if ($t54) { break 5; }
$t55 = (($l9 & 255) === 92);
if ($t55) { break 5; }
$l11 = __add64($l11, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l22 = ((__s32($l9)) << ($l23 & 63)) | $l22;
$l23 = __add64($l23, 8);
continue 1;
}
} while (false);
$l9 = ($l18 << (3 & 31)) & 0xFFFFFFFF;
__storeI64((($l15 + $l9) & 0xFFFFFFFF), $l22 | (3809792 << (($l21 << (3 & 63)) & 63)));
$l11 = __add64($l21, 3);
__storeI64((($l14 + $l9) & 0xFFFFFFFF), (($l11 === 8)) ? -1 : ((-1 << (($l11 << (3 & 63)) & 63)) ^ -1));
__storeI648((($l13 + $l18) & 0xFFFFFFFF), $l11);
$t56 = __loadI64($l20);
__storeI64($l6 + 376, $t56);
$t57 = __loadI64($l20 + 8);
__storeI64($l6 + 384, $t57);
$t58 = __loadI64($l20 + 16);
$l11 = $t58;
__storeI64($l6 + 392, $l11);
do {
do {
$t59 = ($l11 > 0);
if ($t59) { break 1; }
$t60 = ($l11 !== -5764607523034234880);
if ($t60) { break 2; }
} while (false);
F179::run(($l6 + 376) & 0xFFFFFFFF);
} while (false);
do {
$l9 = ((($l6 + 32) & 0xFFFFFFFF) + $l19) & 0xFFFFFFFF;
$t61 = __loadI64($l9 + 16);
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F61::run($l9);
} while (false);
$t63 = __loadI64($l6 + 392);
__storeI64($l9 + 16, $t63);
$t64 = __loadI64($l6 + 384);
__storeI64($l9 + 8, $t64);
$t65 = __loadI64($l6 + 376);
__storeI64($l9, $t65);
continue 1;
}
} while (false);
__storeI328($l6 + 361, 1);
__storeI648($l6 + 360, $l12);
} while (false);
$l24 = __add64($l3, 2);
$l22 = __add64($l1, -8);
$t66 = __loadI328U($l6 + 360);
$l9 = $t66;
$l17 = ((($l9 < 8)) ? $l9 : 8);
$l16 = ($l6 + 232) & 0xFFFFFFFF;
$l18 = ($l6 + 353) & 0xFFFFFFFF;
$t67 = __loadI328U($l6 + 361);
$l7 = $t67;
$t68 = __loadI648U($l6 + 352);
$l25 = $t68;
$t69 = __loadI64($l6 + 288);
$l12 = $t69;
$t70 = __loadI64($l6 + 224);
$l21 = $t70;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t71 = !__ltu64($l2, $l1);
if ($t71) { break 1; }
$t72 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t73 = ($t72 > 32);
if ($t73) { break 1; }
$t74 = F2051::run($l0, $l1, $l2);
$l2 = $t74;
} while (false);
do {
do {
do {
do {
do {
$t75 = !__ltu64($l2, $l1);
if ($t75) { break 1; }
$t76 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t77 = ($t76 !== 123);
if ($t77) { break 1; }
$t78 = __loadI64($l5 + 16);
$l11 = $t78;
do {
do {
do {
do {
do {
do {
do {
$t79 = (($l7 & 255) !== 1);
if ($t79) { break 1; }
$t80 = __ltu64($l10, $l11);
if ($t80) { break 2; }
} while (false);
$l26 = __add64($l2, 1);
$t81 = __ltu64($l26, $l1);
if ($t81) { break 2; }
$t82 = __loadI64($l4 + 8);
$l23 = $t82;
break 6;
} while (false);
$t83 = __loadI64($l4 + 8);
$l26 = $t83;
$t84 = __ltu64($l1, 8);
if ($t84) { break 2; }
$l13 = ((int)(($l3 !== 0))) | ((int)(__ltu64(7, $l26)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t85 = !__ltu64($l2, $l22);
if ($t85) { break 4; }
$l11 = __add64($l2, 1);
$t86 = __loadI64((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t87 = (($t86 & $l12) !== $l21);
if ($t87) { break 4; }
__storeI64($l6 + 392, 0);
__storeI64($l6 + 384, 0);
__storeI64($l6 + 376, 0);
F1845::run(($l6 + 376) & 0xFFFFFFFF, $l17);
$l23 = __add64($l11, $l25);
$l11 = 1;
$l9 = $l16;
$l7 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI328($l6 + 375, 0);
$t88 = F2147::run($l0, $l1, $l23, 125, ($l6 + 376) & 0xFFFFFFFF, ($l6 + 375) & 0xFFFFFFFF);
$l2 = $t88;
do {
$t89 = __loadI328U($l6 + 375);
$l20 = $t89;
$t90 = ($l20 === 44);
if ($t90) { break 1; }
$t91 = ($l20 !== 125);
if ($t91) { break 3; }
$t92 = __loadI32($l6 + 376);
$t93 = __loadI64($l6 + 384);
$t94 = __loadI64($l6 + 392);
F2140::run(($l6 + 32) & 0xFFFFFFFF, $l11, $t92, $t93, $t94, $l4);
$l11 = __add64($l2, 1);
$t95 = __loadI64($l4 + 8);
$l23 = $t95;
$t96 = (($l13 | ((int)(__ltu64($l23, 8)))) !== 1);
if ($t96) { break 9; }
$t97 = !__ltu64($l2, $l1);
if ($t97) { break 9; }
$t98 = !__ltu64(1, (__sub64($l1, $l11)));
if ($t98) { break 9; }
$t99 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t100 = ($t99 !== 44);
if ($t100) { break 9; }
$l2 = __add64($l2, 2);
$t101 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t102 = ($t101 === 123);
if ($t102) { continue 4; }
break 9;
} while (false);
$l23 = __add64($l2, 1);
$t103 = !__ltu64($l11, $l17);
if ($t103) { break 4; }
$t104 = !__ltu64($l2, $l22);
if ($t104) { break 4; }
$t105 = __loadI64((($l9 + 64) & 0xFFFFFFFF));
$t106 = __loadI64((($l0 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t107 = __loadI64($l9);
$t108 = (($t105 & $t106) !== $t107);
if ($t108) { break 4; }
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
$t109 = __loadI648U($l7);
$l23 = __add64($l23, $t109);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t110 = __loadI32($l6 + 376);
$t111 = __loadI64($l6 + 384);
$t112 = __loadI64($l6 + 392);
$t113 = F2150::run($l0, $l1, $l23, $l2, $l24, ($l6 + 32) & 0xFFFFFFFF, $l11, $t110, $t111, $t112, $l4, $l5);
$l11 = $t113;
break 4;
} while (false);
$t114 = __loadI32($l6 + 376);
$t115 = __loadI64($l6 + 384);
$t116 = __loadI64($l6 + 392);
$t117 = F2151::run($l0, $l1, $l23, $l24, ($l6 + 32) & 0xFFFFFFFF, $l11, $t114, $t115, $t116, $l4, $l5);
$l11 = $t117;
break 3;
} while (false);
$t118 = __loadI64($l4 + 8);
$l23 = $t118;
$t119 = __loadI328U((($l0 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t120 = ($t119 !== 125);
if ($t120) { break 4; }
$t121 = !__ltu64($l10, $l11);
if ($t121) { break 4; }
$t122 = __loadI32($l4);
$l9 = $t122;
do {
$t123 = __loadI64($l4 + 16);
$l11 = $t123;
$t124 = __ltu64($l23, $l11);
if ($t124) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l9, $l23, $l11, 56, 3782672081);
$t125 = __loadI32($l6 + 8);
$l9 = $t125;
$t126 = __loadI64($l6 + 16);
$l11 = $t126;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l11);
__storeI32($l4, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l23 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI328($l9, 5);
__fill($__bloodpdfEngineM, ($l9 + 8) & 0xFFFFFFFF, 0, 48);
__storeI64($l4 + 8, __add64($l23, 1));
$l11 = __add64($l2, 2);
break 8;
} while (false);
$t127 = F2148::run($l0, $l1, $l2, $l10, 0, $l4, $l5);
$l11 = $t127;
} while (false);
$t128 = ($l11 === 0);
if ($t128) { break 5; }
$t129 = __loadI64($l4 + 8);
$l23 = $t129;
} while (false);
do {
$t130 = ($l23 === (__add64($l26, 1)));
if ($t130) { break 1; }
$l19 = 0;
$l7 = 1;
break 6;
} while (false);
$l7 = 1;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$t131 = (($l19 & 255) < 4);
if ($t131) { break 5; }
$l7 = 2;
__storeI328($l6 + 361, 2);
break 5;
} while (false);
$l11 = 0;
do {
$t132 = __ltu64($l23, 2);
if ($t132) { break 1; }
$t133 = __loadI32($l4);
$l9 = ($t133 + (__mul32((($l23 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t134 = __loadI328U((($l9 + 4294967240) & 0xFFFFFFFF));
$t135 = ($t134 !== 5);
if ($t135) { break 1; }
$t136 = __loadI64((($l9 + 4294967256) & 0xFFFFFFFF));
$l23 = $t136;
$t137 = ($l23 === 0);
if ($t137) { break 1; }
$t138 = __loadI328U((($l9 + 4294967184) & 0xFFFFFFFF));
$t139 = ($t138 !== 5);
if ($t139) { break 1; }
$t140 = __loadI64((($l9 + 4294967200) & 0xFFFFFFFF));
$l11 = (($t140 === $l23)) ? $l23 : 0;
} while (false);
$t141 = F2148::run($l0, $l1, $l2, $l10, $l11, $l4, $l5);
$l11 = $t141;
break 2;
} while (false);
__storeI328($l6 + 31, 0);
$t142 = F2145::run($l0, $l1, $l2, 93, $l4, ($l6 + 31) & 0xFFFFFFFF);
$l11 = $t142;
do {
do {
$t143 = __loadI328U($l6 + 31);
$l9 = $t143;
$t144 = ($l9 === 44);
if ($t144) { break 1; }
$t145 = ($l9 !== 93);
if ($t145) { break 2; }
$l1 = __add64($l11, 1);
F2152::run(($l6 + 32) & 0xFFFFFFFF);
break 13;
} while (false);
$l2 = __add64($l11, 1);
$t146 = __loadI64($l4 + 8);
$l11 = $t146;
$t147 = ($l3 !== 0);
if ($t147) { continue 6; }
$t148 = ($l11 !== 8);
if ($t148) { continue 6; }
break 5;
} while (false);
$t149 = ($l11 !== 0);
if ($t149) { break 3; }
$t150 = F2146::run($l0, $l1, $l2, $l10, $l4, $l5);
$l11 = $t150;
} while (false);
$t151 = ($l11 !== 0);
if ($t151) { break 2; }
} while (false);
F2152::run(($l6 + 32) & 0xFFFFFFFF);
break 6;
} while (false);
do {
do {
$t152 = !__ltu64($l11, $l1);
if ($t152) { break 1; }
$t153 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t154 = ($t153 >= 33);
if ($t154) { break 2; }
} while (false);
$t155 = F2051::run($l0, $l1, $l11);
$l11 = $t155;
} while (false);
do {
do {
$t156 = !__ltu64($l11, $l1);
if ($t156) { break 1; }
do {
$t157 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t157;
$t158 = ($l9 !== 44);
if ($t158) { break 1; }
$l2 = __add64($l11, 1);
$t159 = __loadI64($l4 + 8);
$l11 = $t159;
$t160 = ($l3 !== 0);
if ($t160) { continue 5; }
$t161 = ($l11 !== 8);
if ($t161) { continue 5; }
break 4;
} while (false);
F2152::run(($l6 + 32) & 0xFFFFFFFF);
$t162 = ($l9 !== 93);
if ($t162) { break 2; }
$l1 = __add64($l11, 1);
break 10;
} while (false);
F2152::run(($l6 + 32) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 24, 6);
$l1 = 0;
__storeI64($l5 + 8, 0);
__storeI64($l5, $l11);
break 8;
} while (false);
F2153::run($l4, $l8, $l2, $l1);
continue 1;
}
} while (false);
__storeI328($l5 + 24, 6);
$l1 = 0;
__storeI64($l5 + 8, 0);
__storeI64($l5, $l11);
break 5;
} while (false);
$t163 = ($l3 !== 0);
if ($t163) { continue 3; }
$t164 = __loadI64($l4 + 8);
$t165 = ($t164 !== 8);
if ($t165) { continue 3; }
break 2;
} while (false);
$l1 = 0;
break 3;
} while (false);
F2153::run($l4, $l8, $l2, $l1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 400) & 0xFFFFFFFF;
return $l1;
}
}
