<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F116 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l15 = ($__bloodpdfEngineG0 - 3472) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
$t0 = __loadF64($l5 + 24);
$l16 = $t0;
$t1 = F117::run($l1, $l2, $l16);
$l17 = $t1;
$t2 = F118::run($l1, $l2, $l16);
$l18 = -$t2;
$l19 = 0.0;
do {
$t3 = __loadI328U($l8 + 120);
$l20 = $t3;
$t4 = ($l20 !== 1);
if ($t4) { break 1; }
$t5 = __loadF64($l8);
$l19 = $t5;
} while (false);
$t6 = __loadF64($l8 + 88);
$l21 = $t6;
$t7 = __loadI64($l1 + 32);
$t8 = __loadF64($l8 + 32);
$t9 = __loadF64($l8 + 40);
$t10 = __loadF64($l8 + 48);
$t11 = __loadF64($l8 + 56);
$t12 = __loadF64($l8 + 64);
$t13 = __loadF64($l8 + 72);
$t14 = F119::run(((int)(($l2 > 13))) & ((int)(__ltu64(((($l2 + 4294967282) & 0xFFFFFFFF)), $t7))), $l5, $l17, $l18, $t8, $t9, $t10, $t11, $t12, $t13, $l10);
$l22 = $t14;
$t15 = __loadF64($l10 + 16);
$l23 = $l22 + $t15;
$l24 = $l9 + $l19;
$t16 = __loadI328U($l5 + 60);
$l25 = $t16;
$t17 = __loadF64($l8 + 96);
$l26 = $t17;
$l19 = \abs($l26);
do {
do {
do {
do {
do {
$t18 = ((\abs($l22)) > (0.001));
if ($t18) { break 1; }
$t19 = ($l19 > (0.001));
if ($t19) { break 1; }
$t20 = (($l25 & 255) === 0);
if ($t20) { break 2; }
} while (false);
$l27 = 1;
$t21 = (($l25 & 255) < 6);
if ($t21) { break 4; }
$t22 = ($l19 > (0.001));
if ($t22) { break 4; }
$t23 = (($l25 & 255) === 7);
if ($t23) { break 2; }
$l27 = 0;
break 4;
} while (false);
$t24 = __loadI328U((($l5 + 16) & 0xFFFFFFFF));
$t25 = ($t24 === 0);
if ($t25) { break 2; }
$l27 = 1;
break 3;
} while (false);
$t26 = __loadI328U($l10 + 72);
$l27 = $t26;
break 2;
} while (false);
$t27 = __loadI328U($l10 + 72);
$l27 = $t27 ^ 1;
} while (false);
$l19 = $l23 + $l26;
$l22 = $l24 + $l21;
do {
do {
do {
do {
do {
$t28 = __loadI3216U($l5 + 48);
$l25 = $t28;
$t29 = ($l25 === 0);
if ($t29) { break 1; }
$l28 = $l2;
$l29 = __add64($l28, -14);
$t30 = __ltu64($l28, $l29);
if ($t30) { break 3; }
$t31 = __loadI64($l1 + 32);
$t32 = !__ltu64($l29, $t31);
if ($t32) { break 4; }
$t33 = __loadI32($l1 + 24);
$l4 = $t33;
F120::run(($l15 + 328) & 0xFFFFFFFF, $l3, 0);
$l4 = ($l4 + (__mul32((($l29 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$t34 = __loadI32($l15 + 328);
$l30 = $t34;
do {
do {
$t35 = __loadI64($l15 + 336);
$t36 = __loadI64($l3 + 16);
$l29 = $t36;
$t37 = __loadI64($l3 + 8);
$t38 = __ltu64($t35, ((($l29 < -6917529027641081856)) ? ((__shru64($l29, 56)) & 31) : $t37));
if ($t38) { break 1; }
$t39 = F121::run($l4, $l25, $l30);
$l30 = $t39;
break 2;
} while (false);
$t40 = __loadI64($l3 + 16);
$l29 = $t40;
__storeI64($l15 + 360, $l29);
$t41 = __loadI64($l3 + 8);
__storeI64($l15 + 352, $t41);
$t42 = __loadI64($l3);
__storeI64($l15 + 344, $t42);
do {
do {
$t43 = ($l29 > 0);
if ($t43) { break 1; }
$t44 = ($l29 !== -5764607523034234880);
if ($t44) { break 2; }
} while (false);
F73::run(($l15 + 344) & 0xFFFFFFFF);
$t45 = __loadI64($l15 + 360);
$l29 = $t45;
} while (false);
$t46 = __loadI32($l15 + 344);
$t47 = __loadI32($l15 + 348);
$t48 = __loadI64($l15 + 352);
$t49 = F122::run($l4, $t46, $t47, $t48, $l29);
$l31 = $t49;
do {
$t50 = ((($l30 + 4294840320) & 0xFFFFFFFF) > 2815);
if ($t50) { break 1; }
__storeI328($l4 + 1608, 1);
} while (false);
$t51 = F123::run($l4, $l25, $l31 | 1073741824, 65535);
$l30 = $t51;
} while (false);
$l4 = ($l15 + 136) & 0xFFFFFFFF;
$l31 = ($l15 + 184) & 0xFFFFFFFF;
$l23 = $l16;
do {
$t52 = ($l16 <= (0.0));
if ($t52) { break 1; }
$l23 = (__fdiv((\floor((($l16 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l27 = $l27 & 1;
$t53 = __loadF64($l5 + 32);
$l24 = $t53;
$t54 = F124::run($l1, $l2, $l25, $l16, $l24);
$l16 = $t54;
F75::run($l15, 0, 0, 0, 2, 1076341059);
$t55 = __loadI64($l15 + 8);
$l29 = $t55;
$t56 = __loadI32($l15);
$l1 = $t56;
__storeI3216($l1, $l30);
__storeI64($l15 + 168, 1);
__storeI32($l15 + 164, 0);
__storeI64($l15 + 176, $l29);
__storeI32($l15 + 160, $l1);
__fill($__bloodpdfEngineM, ($l15 + 16) & 0xFFFFFFFF, 0, 120);
__fill($__bloodpdfEngineM, $l31, 0, 48);
$t57 = __loadI64($l3 + 16);
__storeI64($l4 + 16, $t57);
$t58 = __loadI64($l3);
__storeI64($l4, $t58);
$t59 = __loadI64($l3 + 8);
__storeI64($l4 + 8, $t59);
$t60 = __loadI32($l5 + 52);
__storeI32($l15 + 309, $t60);
do {
do {
$t61 = __loadI64($l15 + 152);
$l29 = $t61;
$t62 = ($l29 > 0);
if ($t62) { break 1; }
$t63 = ($l29 !== -5764607523034234880);
if ($t63) { break 2; }
} while (false);
F73::run($l4);
} while (false);
__storeI32($l15 + 300, 0);
__storeI32($l15 + 296, $l2);
__storeF64($l15 + 240, $l19);
__storeF64($l15 + 232, $l22);
__storeI328($l15 + 314, 1);
__storeF64($l15 + 272, $l16);
__storeI64($l15 + 264, 0);
__storeF64($l15 + 256, $l24);
__storeF64($l15 + 248, $l23);
__storeI32($l15 + 305, 0);
__storeI328($l15 + 304, 0);
__storeI64($l15 + 280, 0);
__storeI64($l15 + 288, 0);
__storeI32($l15 + 315, 0);
__storeI328($l15 + 319, 0);
__storeI328($l15 + 313, $l27);
$t64 = __loadI328U($l5 + 63);
__storeI328($l15 + 320, $t64);
$t65 = F125::run(($l0 + 1752) & 0xFFFFFFFF, ($l15 + 16) & 0xFFFFFFFF);
$l25 = $t65;
F126::run(($l15 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$l30 = ($l0 + 1752) & 0xFFFFFFFF;
$t66 = __loadF64($l5 + 32);
$t67 = __loadF64($l5 + 40);
$t68 = __loadI328U($l5 + 57);
$t69 = __loadI328U($l5 + 58);
$t70 = __loadI328U($l5 + 63);
$t71 = F127::run($l1, $l30, $l2, $l3, $l16, ($l5 + 52) & 0xFFFFFFFF, $l22, $l19, $t66, $t67, $l27, $t68, $t69, $t70);
$l25 = $t71;
do {
$t72 = __loadI328U($l10 + 73);
$l27 = $t72;
$t73 = ($l27 !== 1);
if ($t73) { break 1; }
F105::run($l30, $l25, $l3);
} while (false);
$t74 = __loadI3216U($l5 + 50);
$l3 = $t74;
do {
do {
$t75 = __loadI328U($l5 + 62);
$l31 = $t75;
$t76 = $l31;
if ($t76) { break 1; }
$t77 = (($l3 & 65535) === 0);
if ($t77) { break 2; }
} while (false);
F128::run($l30, $l25, $l31, __fdiv(((float)__s32((__s16_32($l3 & 65535)))), (2000.0)));
} while (false);
$t78 = __loadI64($l4 + 16);
$l29 = $t78;
$t79 = __loadI64($l4 + 8);
$t80 = (((($l29 < -6917529027641081856)) ? ((__shru64($l29, 56)) & 31) : $t79) === 0);
if ($t80) { break 1; }
$t81 = ($l2 < 14);
if ($t81) { break 1; }
$t82 = $l27;
if ($t82) { break 1; }
$t83 = __loadI64($l1 + 32);
$t84 = !__ltu64(((($l2 + 4294967282) & 0xFFFFFFFF)), $t83);
if ($t84) { break 1; }
F129::run($l30, $l25, $l4);
} while (false);
$l1 = ($l0 + 1752) & 0xFFFFFFFF;
$t85 = __loadI32($l8 + 108);
F106::run($l1, $l25, $t85);
do {
$t86 = __loadI32($l8 + 112);
$l2 = $t86;
$t87 = ($l2 === 4294967295);
if ($t87) { break 1; }
$t88 = __loadI64($l0 + 3448);
$l29 = $t88;
$t89 = !__ltu64($l2, $l29);
if ($t89) { break 1; }
$t90 = __loadI32($l0 + 3440);
$l4 = $t90;
$t91 = __loadI32((((($l4 + (__mul32($l2, 224))) & 0xFFFFFFFF) + 208) & 0xFFFFFFFF));
$t92 = ($t91 !== 4294967295);
if ($t92) { break 1; }
do {
$t93 = __loadI64($l0 + 3456);
$t94 = ($t93 !== 0);
if ($t94) { break 1; }
__storeI64($l15 + 360, 0);
__storeI64($l15 + 352, $l29);
__storeI32($l15 + 348, 0);
__storeI32($l15 + 344, $l4);
F130::run(($l15 + 344) & 0xFFFFFFFF, $l29, $l29, 451675573);
$t95 = __loadI32($l15 + 344);
$l4 = $t95;
$t96 = __loadI64($l15 + 352);
$l29 = $t96;
$t97 = __loadI64($l15 + 360);
__storeI64($l0 + 3456, $t97);
__storeI64($l0 + 3448, $l29);
__storeI32($l0 + 3444, 0);
__storeI32($l0 + 3440, $l4);
} while (false);
__storeI32((((($l4 + (__mul32($l2, 224))) & 0xFFFFFFFF) + 208) & 0xFFFFFFFF), $l25);
} while (false);
do {
$t98 = __loadI32($l8 + 116);
$l2 = $t98;
$t99 = ($l2 === 4294967295);
if ($t99) { break 1; }
$t100 = __loadI64($l0 + 3448);
$l29 = $t100;
$t101 = !__ltu64($l2, $l29);
if ($t101) { break 1; }
$t102 = __loadI32($l0 + 3440);
$l4 = $t102;
$t103 = __loadI32((((($l4 + (__mul32($l2, 224))) & 0xFFFFFFFF) + 212) & 0xFFFFFFFF));
$t104 = ($t103 !== 4294967295);
if ($t104) { break 1; }
do {
$t105 = __loadI64($l0 + 3456);
$t106 = ($t105 !== 0);
if ($t106) { break 1; }
__storeI64($l15 + 360, 0);
__storeI64($l15 + 352, $l29);
__storeI32($l15 + 348, 0);
__storeI32($l15 + 344, $l4);
F130::run(($l15 + 344) & 0xFFFFFFFF, $l29, $l29, 451675573);
$t107 = __loadI32($l15 + 344);
$l4 = $t107;
$t108 = __loadI64($l15 + 352);
$l29 = $t108;
$t109 = __loadI64($l15 + 360);
__storeI64($l0 + 3456, $t109);
__storeI64($l0 + 3448, $l29);
__storeI32($l0 + 3444, 0);
__storeI32($l0 + 3440, $l4);
} while (false);
__storeI32((((($l4 + (__mul32($l2, 224))) & 0xFFFFFFFF) + 212) & 0xFFFFFFFF), $l25);
} while (false);
do {
$t110 = F131::run($l1, $l25);
$l16 = $t110;
$t111 = ($l16 > (0.0));
if ($t111) { break 1; }
$t112 = __loadF64($l8 + 80);
$l16 = $t112;
} while (false);
do {
do {
$t113 = __loadI328U($l5 + 56);
$t114 = ($t113 === 0);
if ($t114) { break 1; }
$t115 = __loadF64($l8);
$t116 = __loadF64($l8 + 8);
$l16 = (($l9 + $l16) + $t115) + $t116;
break 2;
} while (false);
$l2 = (($l12 === 0)) ? $l13 : (((($l11 + (__mul32((($l12 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF);
$l21 = $l9 + $l21;
do {
do {
$t117 = ($l20 === 0);
if ($t117) { break 1; }
$t118 = __loadF64($l8 + 16);
$t119 = __loadF64($l8 + 24);
$t120 = __loadF64($l8);
$t121 = __loadF64($l8 + 8);
$l23 = ($l16 + $t120) + $t121;
$t122 = __loadF64($l10 + 40);
F132::run($l0, $l6, $l7, $l21, $l22, $l19, $l17, $l18, $t118, $t119, $l23, $l16, $l25, 1, $t122, $l2);
$l16 = $l23;
break 2;
} while (false);
do {
do {
do {
$t123 = __loadI32($l8 + 104);
$l5 = $t123;
$t124 = ($l5 !== 4294967295);
if ($t124) { break 1; }
$t125 = __loadI64($l7 + 16);
$l29 = $t125;
$t126 = __loadI64($l7 + 8);
$t127 = (((($l29 < -6917529027641081856)) ? ((__shru64($l29, 56)) & 31) : $t126) !== 0);
if ($t127) { break 2; }
$t128 = __loadI328U($l8 + 121);
$t129 = $t128;
if ($t129) { break 2; }
F133::run($l14, $l25);
break 4;
} while (false);
$t130 = __loadI64($l0 + 264);
$l29 = $l5;
$t131 = !__ltu64($l29, $t130);
if ($t131) { break 7; }
do {
$t132 = __loadI32($l0 + 256);
$l8 = ($t132 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t133 = F134::run($l8, 1000.0);
$t134 = $t133 & 1;
if ($t134) { break 1; }
$t135 = __loadI328U($l8 + 3035);
$t136 = ($t135 === 2);
if ($t136) { break 3; }
} while (false);
do {
$t137 = __loadI64($l0 + 3544);
$l12 = $t137;
$t138 = (($l12 & 255) !== 1);
if ($t138) { break 1; }
$t139 = ($l5 !== (((__shru64($l12, 32)) & 0xFFFFFFFF)));
if ($t139) { break 1; }
$t140 = __loadI32($l0 + 3552);
$l5 = $t140;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l15 + 344) & 0xFFFFFFFF, $l8, 3128);
F135::run(($l15 + 344) & 0xFFFFFFFF);
__storeI32($l15 + 3368, 0);
__storeI328($l15 + 3379, 2);
do {
$t141 = __loadI328U($l15 + 944);
$t142 = ($t141 !== 1);
if ($t142) { break 1; }
F136::run(($l15 + 944) & 0xFFFFFFFF);
} while (false);
__storeI328($l15 + 944, 0);
do {
$t143 = __loadI328U($l15 + 520);
$t144 = ($t143 !== 1);
if ($t144) { break 1; }
F137::run(($l15 + 520) & 0xFFFFFFFF);
} while (false);
__storeI328($l15 + 520, 0);
do {
$t145 = __loadI64($l15 + 2864);
$t146 = ($t145 < 1);
if ($t146) { break 1; }
F64::run(($l15 + 2848) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 2852, 0);
__storeI32($l15 + 2848, 1097374);
__storeI64($l15 + 2860, 0);
__storeI32($l15 + 2868, 0);
$t147 = __loadI32($l15 + 2872);
$t148 = __loadI64($l15 + 2880);
$t149 = __loadI64($l15 + 2888);
F138::run($t147, $t148, $t149);
__storeI64($l15 + 2888, 0);
__storeI64($l15 + 2880, 0);
__storeI64($l15 + 2872, 0);
$l1 = ($l15 + 2128) & 0xFFFFFFFF;
do {
$t150 = __loadI64($l15 + 2144);
$t151 = ($t150 === 0);
if ($t151) { break 1; }
$t152 = __loadI6432U($l15 + 2128);
F85::run($t152);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeI64($l15 + 3040, 0);
__storeI64($l15 + 3047, 0);
__storeI64($l15 + 3056, 0);
__storeI64($l15 + 3063, 0);
__storeI64($l15 + 3072, 0);
__storeI64($l15 + 3079, 0);
__storeI64($l15 + 3088, 0);
__storeI64($l15 + 3095, 0);
__fill($__bloodpdfEngineM, ($l15 + 1104) & 0xFFFFFFFF, 0, 64);
__storeI64($l15 + 2032, 0);
__storeI64($l15 + 1144, -4647714812233515008);
__storeI64($l15 + 1136, -4647714812233515008);
__storeI64($l15 + 2040, 0);
__storeI64($l15 + 2056, 0);
__storeI328($l15 + 2048, 1);
__storeI64($l15 + 2064, 0);
__storeI64($l15 + 2080, 0);
__storeI328($l15 + 2072, 1);
__storeI64($l15 + 2088, 0);
__storeI64($l15 + 2104, 0);
__storeI328($l15 + 2096, 1);
__storeI64($l15 + 2112, 0);
__storeI328($l15 + 2120, 1);
__storeI64($l15 + 1944, 0);
__storeI64($l15 + 1936, 0);
__storeI328($l15 + 1952, 1);
__storeI64($l15 + 1968, 0);
__storeI64($l15 + 1960, 0);
__storeI328($l15 + 1976, 1);
__storeI64($l15 + 1984, 0);
__storeI64($l15 + 1992, 0);
__storeI328($l15 + 2000, 1);
__storeI64($l15 + 2008, 0);
__storeI64($l15 + 2016, 0);
__storeI328($l15 + 2024, 1);
__storeI64($l15 + 3104, 0);
__storeI64($l15 + 3111, 0);
__storeI3216($l15 + 3382, 0);
__storeI328($l15 + 3384, 0);
do {
do {
$t153 = __loadI328U($l8 + 3059);
$t154 = $t153;
if ($t154) { break 1; }
$t155 = __loadI328U($l8 + 3060);
$t156 = $t155;
if ($t156) { break 1; }
$t157 = __loadI328U($l8 + 3061);
$t158 = ($t157 !== 1);
if ($t158) { break 2; }
} while (false);
__storeI328($l15 + 3405, 0);
__storeI3216($l15 + 3403, 0);
__storeI32($l15 + 3332, $l5);
} while (false);
$t159 = F139::run($l0, ($l15 + 344) & 0xFFFFFFFF);
$l5 = $t159;
__storeI32($l0 + 3552, $l5);
__storeI64($l0 + 3544, ($l29 << (32 & 63)) | 1);
break 2;
} while (false);
$t160 = __loadI32($l0 + 304);
$l5 = $t160;
} while (false);
$t161 = __loadF64($l10 + 40);
F132::run($l0, $l5, $l7, $l21, $l22, $l19, $l17, $l18, 0.0, 0.0, $l16, $l16, $l25, 1, $t161, $l2);
} while (false);
$l16 = $l9 + $l16;
} while (false);
$__bloodpdfEngineG0 = ($l15 + 3472) & 0xFFFFFFFF;
$s0 = $l16;
return $s0;
} while (false);
F45::run(538170529, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(538170529, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1022440117, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
