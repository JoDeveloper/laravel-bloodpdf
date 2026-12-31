<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2134 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 1;
do {
do {
$t0 = (((int)(($l2 === 0))) === 0);
if ($t0) { break 1; }
$l5 = 0;
break 2;
} while (false);
$t1 = __loadI328U($l1);
$l6 = $t1;
$l7 = (($l6 === 45)) ? (PHP_INT_MIN) : 0;
$l6 = ($l6 + 4294967253) & 0xFFFFFFFF;
$l8 = $l6 & 4294967293;
do {
do {
do {
do {
do {
do {
do {
$l9 = ((int)((($l6 & 253) === 0)));
$l10 = __sub64($l2, $l9);
$t2 = __ltu64($l10, 16);
if ($t2) { break 1; }
do {
$l6 = ($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF;
$t3 = __loadI32($l6);
$l8 = $t3 ^ 808464432;
$l11 = ((($l8 + 101058054) & 0xFFFFFFFF) | $l8) & 4042322160;
$t4 = $l11;
if ($t4) { break 1; }
do {
$t5 = ($l10 !== 16);
if ($t5) { break 1; }
$t6 = __loadI328U($l6);
$l8 = $t6 ^ 48;
$t7 = __loadI328U($l6 + 1);
$l11 = $t7 ^ 48;
$t8 = __loadI328U($l6 + 2);
$l12 = $t8 ^ 48;
$t9 = __loadI328U($l6 + 3);
$l13 = $t9 ^ 48;
$t10 = __loadI328U($l6 + 4);
$l14 = $t10 ^ 48;
$t11 = __loadI328U($l6 + 5);
$l15 = $t11 ^ 48;
$t12 = __loadI328U($l6 + 6);
$l16 = $t12 ^ 48;
$t13 = __loadI328U($l6 + 7);
$l17 = $t13 ^ 48;
$t14 = __loadI328U($l6 + 8);
$l18 = $t14 ^ 48;
$t15 = __loadI328U($l6 + 9);
$l19 = $t15 ^ 48;
$t16 = __loadI328U($l6 + 10);
$l20 = $t16 ^ 48;
$t17 = __loadI328U($l6 + 11);
$l21 = $t17 ^ 48;
$t18 = __loadI328U($l6 + 12);
$l22 = $t18 ^ 48;
$t19 = __loadI328U($l6 + 13);
$l23 = $t19 ^ 48;
$t20 = __loadI328U($l6 + 14);
$l24 = $t20 ^ 48;
$t21 = __loadI328U($l6 + 15);
$l6 = $t21 ^ 48;
$t22 = F2013::run((int)((($l8 & 255) > 9)), (int)((($l11 & 255) > 9)), (int)((($l12 & 255) > 9)), (int)((($l13 & 255) > 9)), (int)((($l14 & 255) > 9)), (int)((($l15 & 255) > 9)), (int)((($l16 & 255) > 9)), (int)((($l17 & 255) > 9)), (int)((($l18 & 255) > 9)), (int)((($l19 & 255) > 9)), (int)((($l20 & 255) > 9)), (int)((($l21 & 255) > 9)), (int)((($l22 & 255) > 9)), (int)((($l23 & 255) > 9)), (int)((($l24 & 255) > 9)), (int)((($l6 & 255) > 9)));
$t23 = $t22;
if ($t23) { break 1; }
$t24 = F2054::run($l8, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l6);
$l5 = $l7 | (\unpack('q', \pack('e', (__u64tof($t24))))[1]);
break 4;
} while (false);
F2192::run($l3, $l1, $l2, $l9, 0, 0);
$t25 = __loadI64($l3 + 8);
$l5 = $t25;
$t26 = __loadI64($l3);
$l4 = $t26;
break 9;
} while (false);
do {
$l11 = __ctz32($l11);
$l6 = $l11 & 24;
$t27 = ($l6 === 0);
if ($t27) { break 1; }
$l10 = __add64((($l11 >> (3 & 31))), $l9);
$l25 = ((__mul32((((__mul32((($l8 << (((32 - $l6) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF), 2561)) >> (8 & 31)) & 16711935), 6553601)) >> (16 & 31));
$t28 = ((($l8 >> ($l6 & 31)) & 255) !== 30);
if ($t28) { break 7; }
do {
$l5 = __add64($l10, 1);
$l9 = __sub64($l2, $l5);
$t29 = __ltu64(15, $l9);
if ($t29) { break 1; }
do {
$l8 = ((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t30 = __loadI328U($l8);
$l6 = ($l9 & 0xFFFFFFFF);
$t31 = __loadI328U((($l6 + 428024) & 0xFFFFFFFF));
$l11 = ($t30 ^ 48) & $t31;
$t32 = __loadI328U($l8 + 1);
$t33 = __loadI328U((($l6 + 428025) & 0xFFFFFFFF));
$l12 = ($t32 ^ 48) & $t33;
$t34 = __loadI328U($l8 + 2);
$t35 = __loadI328U((($l6 + 428026) & 0xFFFFFFFF));
$l13 = ($t34 ^ 48) & $t35;
$t36 = __loadI328U($l8 + 3);
$t37 = __loadI328U((($l6 + 428027) & 0xFFFFFFFF));
$l14 = ($t36 ^ 48) & $t37;
$t38 = __loadI328U($l8 + 4);
$t39 = __loadI328U((($l6 + 428028) & 0xFFFFFFFF));
$l15 = ($t38 ^ 48) & $t39;
$t40 = __loadI328U($l8 + 5);
$t41 = __loadI328U((($l6 + 428029) & 0xFFFFFFFF));
$l16 = ($t40 ^ 48) & $t41;
$t42 = __loadI328U($l8 + 6);
$t43 = __loadI328U((($l6 + 428030) & 0xFFFFFFFF));
$l17 = ($t42 ^ 48) & $t43;
$t44 = __loadI328U($l8 + 7);
$t45 = __loadI328U((($l6 + 428031) & 0xFFFFFFFF));
$l18 = ($t44 ^ 48) & $t45;
$t46 = __loadI328U($l8 + 8);
$t47 = __loadI328U((($l6 + 428032) & 0xFFFFFFFF));
$l19 = ($t46 ^ 48) & $t47;
$t48 = __loadI328U($l8 + 9);
$t49 = __loadI328U((($l6 + 428033) & 0xFFFFFFFF));
$l20 = ($t48 ^ 48) & $t49;
$t50 = __loadI328U($l8 + 10);
$t51 = __loadI328U((($l6 + 428034) & 0xFFFFFFFF));
$l21 = ($t50 ^ 48) & $t51;
$t52 = __loadI328U($l8 + 11);
$t53 = __loadI328U((($l6 + 428035) & 0xFFFFFFFF));
$l22 = ($t52 ^ 48) & $t53;
$t54 = __loadI328U($l8 + 12);
$t55 = __loadI328U((($l6 + 428036) & 0xFFFFFFFF));
$l23 = ($t54 ^ 48) & $t55;
$t56 = __loadI328U($l8 + 13);
$t57 = __loadI328U((($l6 + 428037) & 0xFFFFFFFF));
$l24 = ($t56 ^ 48) & $t57;
$t58 = __loadI328U($l8 + 14);
$t59 = __loadI328U((($l6 + 428038) & 0xFFFFFFFF));
$l26 = ($t58 ^ 48) & $t59;
$t60 = __loadI328U($l8 + 15);
$t61 = __loadI328U((($l6 + 428039) & 0xFFFFFFFF));
$l8 = ($t60 ^ 48) & $t61;
$t62 = F2013::run((int)((($l11 & 255) > 9)), (int)((($l12 & 255) > 9)), (int)((($l13 & 255) > 9)), (int)((($l14 & 255) > 9)), (int)((($l15 & 255) > 9)), (int)((($l16 & 255) > 9)), (int)((($l17 & 255) > 9)), (int)((($l18 & 255) > 9)), (int)((($l19 & 255) > 9)), (int)((($l20 & 255) > 9)), (int)((($l21 & 255) > 9)), (int)((($l22 & 255) > 9)), (int)((($l23 & 255) > 9)), (int)((($l24 & 255) > 9)), (int)((($l26 & 255) > 9)), (int)((($l8 & 255) > 9)));
$t63 = ($t62 === 0);
if ($t63) { break 1; }
F2192::run(($l3 + 48) & 0xFFFFFFFF, $l1, $l2, $l10, $l25, 1);
$t64 = __loadI64($l3 + 56);
$l5 = $t64;
$t65 = __loadI64($l3 + 48);
$l4 = $t65;
break 11;
} while (false);
$t66 = __loadI64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 428456) & 0xFFFFFFFF));
$t67 = F2054::run($l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l26, $l8);
F2056::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, __add64((__mul64($t66, $l25)), $t67), __sub64(0, $l9), $l7);
$t68 = __loadI64($l3 + 40);
$l5 = $t68;
$t69 = __loadI64($l3 + 32);
$l4 = $t69;
break 10;
} while (false);
do {
do {
$l6 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t70 = __loadI328U($l6);
$l8 = $t70 ^ 48;
$t71 = __loadI328U($l6 + 1);
$l11 = $t71 ^ 48;
$t72 = __loadI328U($l6 + 2);
$l12 = $t72 ^ 48;
$t73 = __loadI328U($l6 + 3);
$l13 = $t73 ^ 48;
$t74 = __loadI328U($l6 + 4);
$l14 = $t74 ^ 48;
$t75 = __loadI328U($l6 + 5);
$l15 = $t75 ^ 48;
$t76 = __loadI328U($l6 + 6);
$l16 = $t76 ^ 48;
$t77 = __loadI328U($l6 + 7);
$l17 = $t77 ^ 48;
$t78 = __loadI328U($l6 + 8);
$l18 = $t78 ^ 48;
$t79 = __loadI328U($l6 + 9);
$l19 = $t79 ^ 48;
$t80 = __loadI328U($l6 + 10);
$l20 = $t80 ^ 48;
$t81 = __loadI328U($l6 + 11);
$l21 = $t81 ^ 48;
$t82 = __loadI328U($l6 + 12);
$l22 = $t82 ^ 48;
$t83 = __loadI328U($l6 + 13);
$l23 = $t83 ^ 48;
$t84 = __loadI328U($l6 + 14);
$l24 = $t84 ^ 48;
$t85 = __loadI328U($l6 + 15);
$l26 = $t85 ^ 48;
$t86 = F748::run((0 - ((int)((($l8 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l11 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l12 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l13 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l14 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l15 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l16 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l17 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l18 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l19 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l20 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l21 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l22 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l23 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l24 & 255) > 9)))) & 0xFFFFFFFF, (0 - ((int)((($l26 & 255) > 9)))) & 0xFFFFFFFF);
$l6 = $t86;
$t87 = $l6;
if ($t87) { break 1; }
$t88 = F2054::run($l8, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l26);
$l25 = __add64($t88, (__mul64($l25, 10000000000000000)));
$l9 = __add64($l10, 17);
$t89 = __ltu64($l9, $l2);
if ($t89) { break 2; }
break 7;
} while (false);
$l6 = (__ctz32($l6)) & 15;
$l10 = $l6;
do {
$t90 = ($l6 === 0);
if ($t90) { break 1; }
$t91 = __loadI328U((($l6 + 428240) & 0xFFFFFFFF));
$t92 = __loadI328U((($l6 + 428241) & 0xFFFFFFFF));
$t93 = __loadI328U((($l6 + 428242) & 0xFFFFFFFF));
$t94 = __loadI328U((($l6 + 428243) & 0xFFFFFFFF));
$t95 = __loadI328U((($l6 + 428244) & 0xFFFFFFFF));
$t96 = __loadI328U((($l6 + 428245) & 0xFFFFFFFF));
$t97 = __loadI328U((($l6 + 428246) & 0xFFFFFFFF));
$t98 = __loadI328U((($l6 + 428247) & 0xFFFFFFFF));
$t99 = __loadI328U((($l6 + 428248) & 0xFFFFFFFF));
$t100 = __loadI328U((($l6 + 428249) & 0xFFFFFFFF));
$t101 = __loadI328U((($l6 + 428250) & 0xFFFFFFFF));
$t102 = __loadI328U((($l6 + 428251) & 0xFFFFFFFF));
$t103 = __loadI328U((($l6 + 428252) & 0xFFFFFFFF));
$t104 = __loadI328U((($l6 + 428253) & 0xFFFFFFFF));
$t105 = __loadI328U((($l6 + 428254) & 0xFFFFFFFF));
$t106 = __loadI328U((($l6 + 428255) & 0xFFFFFFFF));
F802::run(($l3 + 128) & 0xFFFFFFFF, $l8, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l26, $t91, $t92, $t93, $t94, $t95, $t96, $t97, $t98, $t99, $t100, $t101, $t102, $t103, $t104, $t105, $t106);
$t107 = __loadI328U($l3 + 128);
$t108 = __loadI328U($l3 + 129);
$t109 = __loadI328U($l3 + 130);
$t110 = __loadI328U($l3 + 131);
$t111 = __loadI328U($l3 + 132);
$t112 = __loadI328U($l3 + 133);
$t113 = __loadI328U($l3 + 134);
$t114 = __loadI328U($l3 + 135);
$t115 = __loadI328U($l3 + 136);
$t116 = __loadI328U($l3 + 137);
$t117 = __loadI328U($l3 + 138);
$t118 = __loadI328U($l3 + 139);
$t119 = __loadI328U($l3 + 140);
$t120 = __loadI328U($l3 + 141);
$t121 = __loadI328U($l3 + 142);
$t122 = __loadI328U($l3 + 143);
$t123 = F2054::run($t107, $t108, $t109, $t110, $t111, $t112, $t113, $t114, $t115, $t116, $t117, $t118, $t119, $t120, $t121, $t122);
$t124 = __loadI64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 428456) & 0xFFFFFFFF));
$l25 = __add64($t123, (__mul64($t124, $l25)));
} while (false);
$l10 = __add64($l5, $l10);
break 7;
} while (false);
do {
$t125 = ($l25 !== 0);
if ($t125) { break 1; }
F2193::run(($l3 + 64) & 0xFFFFFFFF, $l1, $l2, $l9, 0, -16, 1);
$t126 = __loadI64($l3 + 72);
$l5 = $t126;
$t127 = __loadI64($l3 + 64);
$l4 = $t127;
break 10;
} while (false);
do {
$t128 = __ltu64(999999999999999999, $l25);
if ($t128) { break 1; }
$t129 = __loadI328U((($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = ($t129 + 4294967248) & 0xFFFFFFFF;
$t130 = (($l6 & 255) > 9);
if ($t130) { break 1; }
$l25 = __add64((__mul64($l25, 10)), ($l6 & 255));
$l9 = __add64($l10, 18);
$t131 = !__ltu64($l9, $l2);
if ($t131) { break 1; }
$t132 = __ltu64(999999999999999999, $l25);
if ($t132) { break 1; }
$t133 = __loadI328U((($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = ($t133 + 4294967248) & 0xFFFFFFFF;
$l8 = (int)((($l6 & 255) < 10));
$l9 = ($l8) ? (__add64($l10, 19)) : $l9;
$l25 = ($l8) ? (__add64((__mul64($l25, 10)), ($l6 & 255))) : $l25;
} while (false);
$t134 = !__ltu64($l9, $l2);
if ($t134) { break 5; }
$t135 = __loadI328U((($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t136 = (((($t135 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t136) { break 5; }
F2193::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l2, $l9, $l25, __sub64($l5, $l9), 1);
$t137 = __loadI64($l3 + 88);
$l5 = $t137;
$t138 = __loadI64($l3 + 80);
$l4 = $t138;
break 9;
} while (false);
F2182::run(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t139 = __loadI64($l3 + 24);
$l5 = $t139;
$t140 = __loadI64($l3 + 16);
$l4 = $t140;
break 8;
} while (false);
do {
do {
do {
do {
do {
do {
$t141 = __ltu64(7, $l10);
if ($t141) { break 1; }
$t142 = !__ltu64(3, $l10);
if ($t142) { break 2; }
$t143 = __loadI32((($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF));
$l27 = __sub64(8, $l10);
$t144 = __loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l25 = (((($t143 ^ 808464432)) << (($l27 << (3 & 63)) & 63)) & 4294967295) | ((($t144 ^ 808464432)) << (32 & 63));
$l5 = ((__add64($l25, 434041037028460038)) | $l25) & -1085102592571150096;
$t145 = (((int)(($l5 === 0))) === 0);
if ($t145) { break 3; }
$t146 = F2096::run($l25);
$l5 = $l7 | (\unpack('q', \pack('e', (__u64tof($t146))))[1]);
break 7;
} while (false);
do {
$t147 = __loadI64((($l1 + ((int)((($l8 & 255) === 0)))) & 0xFFFFFFFF));
$l25 = $t147 ^ 3472328296227680304;
$l5 = ((__add64($l25, 434041037028460038)) | $l25) & -1085102592571150096;
$t148 = ($l5 === 0);
if ($t148) { break 1; }
$l28 = __ctz64($l5);
$l29 = __shru64($l28, 3);
do {
$l28 = $l28 & 56;
$t149 = (((__shru64($l25, $l28)) & 255) !== 30);
if ($t149) { break 1; }
$t150 = ($l25 & ((-1 << ($l28 & 63)) ^ -1)) << (8 & 63);
$l28 = -256 << ($l28 & 63);
$l25 = $t150 | ($l28 & $l25);
do {
do {
do {
$l5 = $l28 & $l5;
$t151 = (((int)(($l5 === 0))) === 0);
if ($t151) { break 1; }
$t152 = F2096::run($l25);
$l5 = $t152;
$t153 = ($l10 !== 8);
if ($t153) { break 2; }
$t154 = __loadF64(((((((($l29 & 0xFFFFFFFF)) ^ 7) << (3 & 31)) & 0xFFFFFFFF) + 428272) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (__fdiv((__u64tof($l5)), $t154))))[1]);
break 11;
} while (false);
$l28 = __add64($l29, 1);
$l27 = __ctz64($l5);
$l10 = __shru64($l27, 3);
$t155 = ($l29 !== 0);
if ($t155) { break 2; }
$t156 = __ltu64($l28, $l10);
if ($t156) { break 2; }
F2182::run(($l3 + 168) & 0xFFFFFFFF, $l1, $l2);
$t157 = __loadI64($l3 + 176);
$l5 = $t157;
$t158 = __loadI64($l3 + 168);
$l4 = $t158;
break 16;
} while (false);
$l29 = __add64((($l8 & 255) ? 1 : 2), $l29);
F2187::run(($l3 + 312) & 0xFFFFFFFF, $l1, $l2, $l9 | 8, $l2, $l5);
$t159 = __loadI64($l3 + 312);
$l25 = $t159;
do {
$t160 = __loadI64($l3 + 320);
$l10 = $t160;
$t161 = ($l10 !== $l2);
if ($t161) { break 1; }
$t162 = __loadF64(((((((((__sub64($l2, $l29)) & 0xFFFFFFFF)) & 15) << (3 & 31)) & 0xFFFFFFFF) + 428272) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (__fdiv(((float)$l25), $t162))))[1]);
break 10;
} while (false);
$l5 = __sub64($l29, $l10);
break 14;
} while (false);
$l5 = __sub64($l28, $l10);
$l10 = __add64($l10, $l9);
$t163 = F2096::run($l25 << ((__sub64(0, ($l27 & 56))) & 63));
$l25 = $t163;
break 13;
} while (false);
$t164 = ($l29 === 0);
if ($t164) { break 8; }
$l10 = __add64($l29, $l9);
$l5 = 0;
$t165 = F2096::run($l25 << ((__sub64(64, $l28)) & 63));
$l25 = $t165;
break 12;
} while (false);
$t166 = F2096::run($l25);
$l5 = $t166;
$t167 = ($l10 === 8);
if ($t167) { break 3; }
F2187::run(($l3 + 312) & 0xFFFFFFFF, $l1, $l2, $l9 | 8, $l2, $l5);
$t168 = __loadI64($l3 + 320);
$l10 = $t168;
$t169 = __loadI64($l3 + 312);
$l25 = $t169;
do {
$t170 = __loadI328U($l3 + 328);
$t171 = ($t170 !== 1);
if ($t171) { break 1; }
F2192::run(($l3 + 152) & 0xFFFFFFFF, $l1, $l2, $l10, $l25, 1);
$t172 = __loadI64($l3 + 160);
$l5 = $t172;
$t173 = __loadI64($l3 + 152);
$l4 = $t173;
break 13;
} while (false);
$t174 = ($l10 !== $l2);
if ($t174) { break 10; }
$l5 = $l7 | (\unpack('q', \pack('e', ((float)$l25)))[1]);
break 6;
} while (false);
$l4 = 1;
$l5 = 1;
$t175 = !__ltu64($l9, $l2);
if ($t175) { break 11; }
do {
$l8 = $l8 & 255;
$t176 = __loadI328U((($l1 + ((int)(($l8 === 0)))) & 0xFFFFFFFF));
$l6 = ($t176 + 4294967248) & 0xFFFFFFFF;
$t177 = (($l6 & 255) < 10);
if ($t177) { break 1; }
F2182::run(($l3 + 232) & 0xFFFFFFFF, $l1, $l2);
$t178 = __loadI64($l3 + 240);
$l5 = $t178;
$t179 = __loadI64($l3 + 232);
$l4 = $t179;
break 12;
} while (false);
$l5 = $l6 & 255;
$l4 = ($l8) ? 1 : 2;
$t180 = !__ltu64($l4, $l2);
if ($t180) { break 4; }
do {
$t181 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t181;
$l11 = ($l8 + 4294967248) & 0xFFFFFFFF;
$t182 = (($l11 & 255) > 9);
if ($t182) { break 1; }
$l5 = __add64((__mul64($l5, 10)), ($l11 & 255));
$l4 = $l9 | 2;
$t183 = !__ltu64($l4, $l2);
if ($t183) { break 5; }
do {
$t184 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t184;
$l8 = ($l6 + 4294967248) & 0xFFFFFFFF;
$t185 = (($l8 & 255) > 9);
if ($t185) { break 1; }
$l5 = __add64((__mul64($l5, 10)), ($l8 & 255));
break 6;
} while (false);
$t186 = (($l6 & 255) === 46);
if ($t186) { break 5; }
F2182::run(($l3 + 248) & 0xFFFFFFFF, $l1, $l2);
$t187 = __loadI64($l3 + 256);
$l5 = $t187;
$t188 = __loadI64($l3 + 248);
$l4 = $t188;
break 12;
} while (false);
do {
do {
$t189 = (($l8 & 255) === 46);
if ($t189) { break 1; }
$t190 = (($l8 & 223) === 69);
if ($t190) { break 2; }
break 5;
} while (false);
$l4 = $l9 | 2;
$t191 = !__ltu64($l4, $l2);
if ($t191) { break 5; }
do {
$t192 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = ($t192 + 4294967248) & 0xFFFFFFFF;
$t193 = (($l6 & 255) < 10);
if ($t193) { break 1; }
F2182::run(($l3 + 264) & 0xFFFFFFFF, $l1, $l2);
$t194 = __loadI64($l3 + 272);
$l5 = $t194;
$t195 = __loadI64($l3 + 264);
$l4 = $t195;
break 13;
} while (false);
$l5 = $l7 | (\unpack('q', \pack('e', (__fdiv((__u64tof((__add64((__mul64($l5, 10)), ($l6 & 255))))), (10.0)))))[1]);
break 6;
} while (false);
$l5 = $l9 | 2;
$t196 = !__ltu64($l5, $l2);
if ($t196) { break 3; }
do {
$t197 = __loadI328U((($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = (($t197 + 4294967248) & 0xFFFFFFFF) & 255;
$t198 = ($l8 < 10);
if ($t198) { break 1; }
F2182::run(($l3 + 280) & 0xFFFFFFFF, $l1, $l2);
$t199 = __loadI64($l3 + 288);
$l5 = $t199;
$t200 = __loadI64($l3 + 280);
$l4 = $t200;
break 12;
} while (false);
$t201 = __loadF64((((($l8 << (3 & 31)) & 0xFFFFFFFF) + 428272) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', ($t201 * ((float)($l6 & 255)))))[1]);
break 5;
} while (false);
$l28 = __ctz64($l5);
$l29 = __shru64($l28, 3);
do {
do {
$l28 = $l28 & 56;
$t202 = (((__shru64($l25, $l28)) & 255) !== 30);
if ($t202) { break 1; }
$t203 = ($l25 & ((-1 << ($l28 & 63)) ^ -1)) << (8 & 63);
$l28 = -256 << ($l28 & 63);
$l25 = $t203 | ($l28 & $l25);
do {
$l5 = $l28 & $l5;
$t204 = (((int)(($l5 === 0))) === 0);
if ($t204) { break 1; }
$t205 = F2096::run($l25);
$t206 = __loadF64(((((((($l29 & 0xFFFFFFFF)) ^ 7) << (3 & 31)) & 0xFFFFFFFF) + 428272) & 0xFFFFFFFF));
$l5 = $l7 | (\unpack('q', \pack('e', (__fdiv((__u64tof($t205)), $t206))))[1]);
break 7;
} while (false);
do {
$l30 = __add64($l29, 1);
$l31 = __ctz64($l5);
$l28 = __shru64($l31, 3);
$t207 = __ltu64($l30, $l28);
if ($t207) { break 1; }
$t208 = __ltu64($l27, $l29);
if ($t208) { break 1; }
F2182::run(($l3 + 200) & 0xFFFFFFFF, $l1, $l2);
$t209 = __loadI64($l3 + 208);
$l5 = $t209;
$t210 = __loadI64($l3 + 200);
$l4 = $t210;
break 13;
} while (false);
$l5 = __sub64($l30, $l28);
$t211 = F2096::run($l25 << ((__sub64(0, ($l31 & 56))) & 63));
$l25 = $t211;
break 2;
} while (false);
do {
$t212 = __ltu64($l27, $l29);
if ($t212) { break 1; }
F2182::run(($l3 + 216) & 0xFFFFFFFF, $l1, $l2);
$t213 = __loadI64($l3 + 224);
$l5 = $t213;
$t214 = __loadI64($l3 + 216);
$l4 = $t214;
break 12;
} while (false);
$l5 = 0;
$t215 = F2096::run($l25 << ((__sub64(64, $l28)) & 63));
$l25 = $t215;
$l28 = $l29;
} while (false);
$l10 = __add64((__add64(($l10 | -8), $l9)), $l28);
break 9;
} while (false);
$l5 = $l7 | (\unpack('q', \pack('e', (__u64tof($l5))))[1]);
break 3;
} while (false);
F2182::run(($l3 + 296) & 0xFFFFFFFF, $l1, $l2);
$t216 = __loadI64($l3 + 304);
$l5 = $t216;
$t217 = __loadI64($l3 + 296);
$l4 = $t217;
break 8;
} while (false);
$l5 = $l7 | (\unpack('q', \pack('e', (__u64tof($l5))))[1]);
} while (false);
$l4 = 0;
break 6;
} while (false);
F2182::run(($l3 + 184) & 0xFFFFFFFF, $l1, $l2);
$t218 = __loadI64($l3 + 192);
$l5 = $t218;
$t219 = __loadI64($l3 + 184);
$l4 = $t219;
break 5;
} while (false);
$l10 = $l9;
} while (false);
$l5 = __sub64($l5, $l10);
break 2;
} while (false);
$l5 = 0;
} while (false);
do {
$t220 = !__ltu64($l10, $l2);
if ($t220) { break 1; }
F2188::run(($l3 + 112) & 0xFFFFFFFF, $l1, $l2, $l10, $l5);
$t221 = __loadI64($l3 + 120);
$l5 = $t221;
$t222 = __loadI64($l3 + 112);
$t223 = ($t222 !== 0);
if ($t223) { break 2; }
} while (false);
F2056::run(($l3 + 96) & 0xFFFFFFFF, $l1, $l2, $l25, $l5, $l7);
$t224 = __loadI64($l3 + 104);
$l5 = $t224;
$t225 = __loadI64($l3 + 96);
$l4 = $t225;
} while (false);
__storeI64($l0, $l4);
__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
}
}
