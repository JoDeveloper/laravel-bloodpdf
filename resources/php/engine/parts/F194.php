<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F194 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 6576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 1360) & 0xFFFFFFFF;
F189::run(($l7 + 560) & 0xFFFFFFFF, $l8, $l3);
$t0 = __loadI64($l7 + 576);
$l9 = $t0;
__storeI64($l7 + 6400, $l9);
$t1 = __loadI64($l7 + 568);
__storeI64($l7 + 6392, $t1);
$t2 = __loadI64($l7 + 560);
__storeI64($l7 + 6384, $t2);
$l10 = 0;
do {
$t3 = __loadI64($l1 + 1344);
$l11 = $l3;
$t4 = !__ltu64($l11, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 1336);
$t6 = __loadI32((($t5 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t6;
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
$t7 = __loadI64($l1 + 264);
$t8 = !__ltu64($l10, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l1 + 256);
$l12 = ($t9 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
F148::run(($l7 + 6352) & 0xFFFFFFFF, $l12, $l4);
F149::run(($l7 + 6320) & 0xFFFFFFFF, $l12);
F150::run(($l7 + 6288) & 0xFFFFFFFF, $l12, $l4);
$t10 = __loadI32($l12 + 1848);
$t11 = __loadI64((($l12 + 1856) & 0xFFFFFFFF));
$t12 = __loadI3216U($l12 + 2828);
$t13 = __loadI328U($l12 + 2865);
$t14 = __loadF64($l12 + 2784);
$t15 = F158::run($l2, $t10, $t11, $t12, $t13, $t14);
$l13 = $t15;
$t16 = __loadF64($l12 + 2632);
$l14 = $t16;
$l15 = (($l14 > (0.0))) ? $l14 : (10.0);
$t17 = F235::run($l2, $l13, $l15);
$l16 = $t17;
$t18 = F236::run($l2, $l13, $l15);
$l17 = $t18;
__storeI64($l7 + 1800, 0);
__storeI64($l7 + 1792, 8);
__storeI32($l7 + 1788, 0);
__storeI32($l7 + 1784, 272107);
$t19 = __loadI328U($l12 + 2916);
$l18 = $t19;
do {
do {
do {
$t20 = F1385::run($l8, $l3, ($l7 + 1784) & 0xFFFFFFFF);
$l19 = $t20;
$l20 = $l19 & 1;
$t21 = $l20;
if ($t21) { break 1; }
$t22 = __loadI328U($l12 + 2830);
$t23 = $t22;
if ($t23) { break 2; }
$t24 = __loadI32($l12 + 2844);
$l21 = $t24;
__storeI32($l7 + 6284, $l21);
$l22 = 4294931712;
$l23 = 4293616421;
$l24 = 4285953654;
break 3;
} while (false);
$l23 = 4290290580;
__storeI32($l7 + 6284, 4290290580);
$l24 = 4290032820;
$l21 = 4290290580;
$l22 = 4290290580;
break 2;
} while (false);
$t25 = __loadI32($l12 + 2844);
$l21 = $t25;
__storeI32($l7 + 6284, $l21);
$l24 = 4285953654;
$t26 = __loadI32($l12 + 2831);
$l22 = $t26;
$l23 = $l22;
} while (false);
__storeI64($l7 + 1776, 0);
__storeI64($l7 + 1768, 32);
__storeI32($l7 + 1764, 0);
__storeI32($l7 + 1760, 282791);
$t27 = F58::run(($l7 + 1760) & 0xFFFFFFFF, ($l7 + 6384) & 0xFFFFFFFF);
$l25 = $t27;
do {
$t28 = ($l9 < 1);
if ($t28) { break 1; }
F61::run(($l7 + 6384) & 0xFFFFFFFF);
} while (false);
$l20 = ($l20) ? 4292990411 : 4287329380;
do {
do {
do {
do {
do {
$t29 = $l25;
if ($t29 === 0) { break 1; } elseif ($t29 === 1) { break 2; } elseif ($t29 === 2) { break 3; } elseif ($t29 === 3) { break 4; } else { break 5; }
} while (false);
$l9 = 0;
__storeI64($l7 + 1752, 0);
$l11 = 4;
__storeI64($l7 + 1744, 4);
$l25 = 0;
__storeI32($l7 + 1740, 0);
__storeI32($l7 + 1736, 270504);
F157::run(($l7 + 816) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1736) & 0xFFFFFFFF);
$l26 = 263469;
do {
$t30 = __loadI328U($l7 + 816);
$t31 = ($t30 !== 1);
if ($t31) { break 1; }
$t32 = __loadI64($l7 + 840);
$l9 = $t32;
$t33 = __loadI64($l7 + 832);
$l11 = $t33;
$t34 = __loadI32($l7 + 828);
$l25 = $t34;
$t35 = __loadI32($l7 + 824);
$l26 = $t35;
} while (false);
__storeI64($l7 + 1720, $l11);
__storeI32($l7 + 1716, $l25);
__storeI32($l7 + 1712, $l26);
__storeI64($l7 + 1728, $l9);
F60::run(($l7 + 216) & 0xFFFFFFFF, ($l7 + 1712) & 0xFFFFFFFF);
$t36 = __loadI64($l7 + 232);
$l11 = $t36;
__storeI64($l7 + 6272, $l11);
$t37 = __loadI64($l7 + 224);
__storeI64($l7 + 6264, $t37);
$t38 = __loadI64($l7 + 216);
__storeI64($l7 + 6256, $t38);
do {
$t39 = ($l9 < 1);
if ($t39) { break 1; }
F61::run(($l7 + 1712) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 1704, 0);
__storeI64($l7 + 1696, 64);
__storeI32($l7 + 1692, 0);
__storeI32($l7 + 1688, 297766);
$t40 = F58::run(($l7 + 1688) & 0xFFFFFFFF, ($l7 + 6256) & 0xFFFFFFFF);
$l25 = $t40;
do {
$t41 = ($l11 < 1);
if ($t41) { break 1; }
F61::run(($l7 + 6256) & 0xFFFFFFFF);
} while (false);
do {
$t42 = $l25;
if ($t42) { break 1; }
__storeI64($l7 + 6176, 0);
__storeI64($l7 + 6168, 0);
__storeI64($l7 + 6160, 0);
__storeI64($l7 + 6152, 0);
__storeI64($l7 + 6184, 0);
__storeI64($l7 + 6192, 0);
__storeI64($l7 + 6200, 0);
__storeI64($l7 + 6240, -4294967296);
__storeI32($l7 + 6236, $l10);
__storeI32($l7 + 6232, 0);
__storeI64($l7 + 6248, 562949953421312);
__storeI64($l7 + 6208, -4167731427214848790);
__storeI64($l7 + 6224, -4167731427214848790);
__storeI64($l7 + 6216, 0);
F959::run($l1, ($l7 + 6152) & 0xFFFFFFFF, $l3, $l6);
__copy($__bloodpdfEngineM, $l0, ($l7 + 6152) & 0xFFFFFFFF, 104);
break 14;
} while (false);
do {
$t43 = ($l25 > 2);
if ($t43) { break 1; }
F197::run(($l7 + 128) & 0xFFFFFFFF, ($l12 + 1320) & 0xFFFFFFFF, $l4);
$l14 = 9.75;
do {
$t44 = __loadI64($l7 + 128);
$t45 = ($t44 !== 1);
if ($t45) { break 1; }
$l14 = 6.0;
$t46 = __loadI64($l7 + 136);
$l9 = $t46;
$l27 = \unpack('e', \pack('q', $l9))[1];
$t47 = ($l27 < (6.0));
if ($t47) { break 1; }
$t48 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t48) { break 1; }
$l14 = (($l27 > (6.0))) ? $l27 : (\unpack('e', \pack('q', ($l9 & 4618441417868443648)))[1]);
} while (false);
do {
$t49 = __loadF64($l7 + 6288);
$t50 = ($t49 != (0.0));
if ($t50) { break 1; }
$t51 = __loadF64($l7 + 6296);
$t52 = ($t51 != (0.0));
if ($t52) { break 1; }
$t53 = __loadF64($l7 + 6304);
$t54 = ($t53 != (0.0));
if ($t54) { break 1; }
$t55 = __loadF64($l7 + 6312);
$t56 = ($t55 != (0.0));
if ($t56) { break 1; }
__storeI64($l7 + 6296, 4612248968380809216);
__storeI64($l7 + 6288, 4612248968380809216);
$l20 = (int)(($l25 === 1));
__storeF64($l7 + 6312, ($l20) ? (3.0) : (3.75));
__storeF64($l7 + 6304, ($l20) ? (2.25) : (0.0));
} while (false);
__storeI64($l7 + 1680, 0);
__storeI64($l7 + 1672, 7);
__storeI32($l7 + 1668, 0);
__storeI32($l7 + 1664, 272116);
$t57 = F1385::run($l8, $l3, ($l7 + 1664) & 0xFFFFFFFF);
$l20 = $t57;
__storeI64($l7 + 6144, 0);
__storeI64($l7 + 6136, 0);
__storeI64($l7 + 6128, 0);
do {
do {
$t58 = ($l25 !== 1);
if ($t58) { break 1; }
do {
$t59 = (($l20 & 1) === 0);
if ($t59) { break 1; }
$l8 = (((((((float)($l22 & 255)) * (0.2126)) + (((float)(($l22 >> (8 & 31)) & 255)) * (0.7152))) + (((float)(($l22 >> (16 & 31)) & 255)) * (0.0722))) > (180.0))) ? 4278190080 : 4294967295;
F1656::run(($l7 + 6128) & 0xFFFFFFFF, 0.0, 0.0, $l14, $l14, 1.5, $l22);
F68::run(($l7 + 112) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
$t60 = __loadI64($l7 + 120);
$l11 = $t60;
$t61 = __loadI32($l7 + 112);
$l25 = $t61;
__storeF64($l25 + 16, $l14 * (0.5));
$l27 = $l14 * (0.2);
__storeF64($l25 + 8, $l27);
__storeI328($l25, 0);
__storeF64((($l25 + 128) & 0xFFFFFFFF), $l27);
__storeF64((($l25 + 120) & 0xFFFFFFFF), $l14 * (0.8));
__storeI328((($l25 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l25 + 72) & 0xFFFFFFFF), $l14 * (0.7));
__storeF64((($l25 + 64) & 0xFFFFFFFF), $l14 * (0.4));
__storeI328((($l25 + 56) & 0xFFFFFFFF), 1);
$l27 = $l14 * (0.16);
$t62 = __loadI32($l7 + 6128);
$l20 = $t62;
do {
$t63 = __loadI64($l7 + 6136);
$l9 = $t63;
$t64 = __loadI64($l7 + 6144);
$l28 = $t64;
$t65 = __ltu64($l9, $l28);
if ($t65) { break 1; }
F68::run(($l7 + 96) & 0xFFFFFFFF, $l20, $l9, $l28, 584, 1139211297);
__storeI64($l7 + 6128, 0);
$t66 = __loadI32($l7 + 96);
$l20 = $t66;
__storeI32($l7 + 6128, $l20);
$t67 = __loadI64($l7 + 104);
__storeI64($l7 + 6144, $t67);
} while (false);
$l20 = ($l20 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l20 + 560, 1.0);
__storeF64($l20 + 552, 1.0);
__storeF64($l20 + 544, 0.0);
__storeF64($l20 + 536, $l27);
__storeI64($l20 + 512, 0);
__storeI64($l20 + 504, $l11);
__storeI64($l20 + 496, 3);
__storeI32($l20 + 492, 0);
__storeI32($l20 + 488, $l25);
__storeI328($l20 + 408, 0);
__storeI328($l20 + 328, 0);
__storeI328($l20 + 168, 0);
__storeI328($l20 + 8, 0);
__storeI328($l20, 22);
__storeI64($l20 + 520, 0);
__storeI64($l20 + 528, 0);
__storeI32($l20 + 568, 0);
__storeI32($l20 + 578, 0);
__storeI32($l20 + 574, $l8);
__storeI3216($l20 + 572, 256);
__storeI64($l7 + 6136, __add64($l9, 1));
break 3;
} while (false);
F1656::run(($l7 + 6128) & 0xFFFFFFFF, 0.0, 0.0, $l14, $l14, 1.5, 4294967295);
$l27 = 1.0;
do {
$l15 = $l14 + (-0.75);
$t68 = ($l15 < (1.0));
if ($t68) { break 1; }
$l9 = \unpack('q', \pack('e', $l15))[1];
$t69 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t69) { break 1; }
$l27 = (($l15 > (1.0))) ? $l15 : (\unpack('e', \pack('q', ($l9 & 4607182418800017408)))[1]);
} while (false);
F1657::run(($l7 + 6128) & 0xFFFFFFFF, 0.375, 0.375, $l27, $l27, 1.125, $l24);
break 2;
} while (false);
$l27 = $l14 * (0.4846153846153846);
$l15 = $l27 + $l27;
$l4 = ($l14 - $l15) * (0.5);
F1656::run(($l7 + 6128) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l27, 4294967295);
$l27 = $l14 * (0.46153846153846156);
$l15 = $l27 + $l27;
$l4 = ($l14 - $l15) * (0.5);
$l20 = $l20 & 1;
F1657::run(($l7 + 6128) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l27, ($l20) ? $l22 : $l24);
$t70 = ($l20 === 0);
if ($t70) { break 1; }
$l27 = $l14 * (0.3);
$l15 = $l27 + $l27;
$l4 = ($l14 - $l15) * (0.5);
F1656::run(($l7 + 6128) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l27, $l22);
} while (false);
F1658::run($l0, $l1, $l3, $l10, ($l7 + 6288) & 0xFFFFFFFF, $l14, $l14, ($l7 + 6128) & 0xFFFFFFFF, $l6);
break 14;
} while (false);
do {
do {
do {
$t71 = ($l25 + 4294967293) & 0xFFFFFFFF;
if ($t71 === 0) { break 1; } elseif ($t71 === 1) { break 2; } else { break 3; }
} while (false);
$t72 = F1659::run(($l12 + 1320) & 0xFFFFFFFF, $l4, 24.0, 96.75);
$l14 = $t72;
$t73 = F1659::run(($l12 + 1344) & 0xFFFFFFFF, $l5, 10.0, 12.0);
$l27 = $t73;
do {
$t74 = __loadF64($l7 + 6288);
$t75 = ($t74 != (0.0));
if ($t75) { break 1; }
$t76 = __loadF64($l7 + 6296);
$t77 = ($t76 != (0.0));
if ($t77) { break 1; }
$t78 = __loadF64($l7 + 6304);
$t79 = ($t78 != (0.0));
if ($t79) { break 1; }
$t80 = __loadF64($l7 + 6312);
$t81 = ($t80 != (0.0));
if ($t81) { break 1; }
__storeI64($l7 + 6312, 4609434218613702656);
__storeI64($l7 + 6304, 4609434218613702656);
__storeI64($l7 + 6296, 4609434218613702656);
__storeI64($l7 + 6288, 4609434218613702656);
} while (false);
__storeI64($l7 + 1656, 0);
__storeI64($l7 + 1648, 3);
__storeI32($l7 + 1644, 0);
__storeI32($l7 + 1640, 267378);
F1660::run(($l7 + 200) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1640) & 0xFFFFFFFF);
__storeI64($l7 + 1632, 0);
__storeI64($l7 + 1624, 3);
__storeI32($l7 + 1620, 0);
__storeI32($l7 + 1616, 263278);
$t82 = __loadF64($l7 + 208);
$l15 = $t82;
$t83 = __loadI64($l7 + 200);
$l9 = $t83;
F1660::run(($l7 + 184) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1616) & 0xFFFFFFFF);
__storeI64($l7 + 1608, 0);
__storeI64($l7 + 1600, 5);
__storeI32($l7 + 1596, 0);
__storeI32($l7 + 1592, 270031);
$t84 = __loadF64($l7 + 192);
$l5 = $t84;
$t85 = __loadI64($l7 + 184);
$l11 = $t85;
F1660::run(($l7 + 168) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1592) & 0xFFFFFFFF);
$l4 = 0.5;
do {
$l5 = (($l11 === 0)) ? (100.0) : $l5;
$l15 = (($l9 === 0)) ? (0.0) : $l15;
$t86 = (((int)(($l5 > $l15))) === 0);
if ($t86) { break 1; }
$t87 = __loadI64($l7 + 176);
$t88 = __loadI64($l7 + 168);
$l15 = __fdiv((((($t88 === 0)) ? (($l15 + $l5) * (0.5)) : (\unpack('e', \pack('q', $t87))[1])) - $l15), ($l5 - $l15));
$l4 = (($l15 < (0.0))) ? (0.0) : ((($l15 > (1.0))) ? (1.0) : $l15);
} while (false);
__storeI64($l7 + 6120, 0);
__storeI64($l7 + 6112, 0);
__storeI64($l7 + 6104, 0);
$l5 = ($l27 + (-4.5)) * (0.5);
F1656::run(($l7 + 6104) & 0xFFFFFFFF, 0.0, $l5, $l14, 4.5, 2.25, 4293978338);
$l15 = $l14 + (-10.5);
$l15 = $l4 * ((($l15 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807))) ? (0.0) : $l15) : (0.0));
F1656::run(($l7 + 6104) & 0xFFFFFFFF, 0.0, $l5, $l15 + (5.25), 4.5, 2.25, $l23);
F1656::run(($l7 + 6104) & 0xFFFFFFFF, $l15, ($l27 + (-10.5)) * (0.5), 10.5, 10.5, 5.25, $l23);
F1658::run($l0, $l1, $l3, $l10, ($l7 + 6288) & 0xFFFFFFFF, $l14, $l27, ($l7 + 6104) & 0xFFFFFFFF, $l6);
break 15;
} while (false);
$t89 = F1659::run(($l12 + 1320) & 0xFFFFFFFF, $l4, 14.0, 26.0);
$l14 = $t89;
$t90 = F1659::run(($l12 + 1344) & 0xFFFFFFFF, $l5, 12.0, 16.0);
$l27 = $t90;
__storeI64($l7 + 1584, 0);
__storeI64($l7 + 1576, 5);
__storeI32($l7 + 1572, 0);
__storeI32($l7 + 1568, 270031);
F157::run(($l7 + 6048) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1568) & 0xFFFFFFFF);
do {
do {
$t91 = __loadI328U($l7 + 6048);
$t92 = $t91;
if ($t92) { break 1; }
$l25 = 4278190080;
break 2;
} while (false);
$t93 = __loadI64($l7 + 6072);
__storeI64($l7 + 6096, $t93);
$t94 = __loadI64($l7 + 6064);
__storeI64($l7 + 6088, $t94);
$t95 = __loadI64($l7 + 6056);
__storeI64($l7 + 6080, $t95);
$t96 = F1084::run(($l7 + 6080) & 0xFFFFFFFF);
$l9 = $t96;
$l25 = ((__shru64($l9, 8)) & 0xFFFFFFFF);
do {
$t97 = __loadI64($l7 + 6096);
$t98 = ($t97 < 1);
if ($t98) { break 1; }
F61::run(($l7 + 6080) & 0xFFFFFFFF);
} while (false);
$l25 = ((($l9 & 255) === 0)) ? 4278190080 : $l25;
} while (false);
__storeI64($l7 + 6040, 0);
__storeI64($l7 + 6032, 0);
__storeI64($l7 + 6024, 0);
F1656::run(($l7 + 6024) & 0xFFFFFFFF, 0.0, 0.0, $l14, $l27, 2.0, 4294967295);
F1657::run(($l7 + 6024) & 0xFFFFFFFF, 0.5, 0.5, $l14 + (-1.0), $l27 + (-1.0), 2.0, $l20);
$l5 = 1.0;
$l15 = 1.0;
do {
$l4 = $l14 + (-5.0);
$t99 = ($l4 < (1.0));
if ($t99) { break 1; }
$l15 = 1.0;
$l9 = \unpack('q', \pack('e', $l4))[1];
$t100 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t100) { break 1; }
$l15 = (($l4 > (1.0))) ? $l4 : (\unpack('e', \pack('q', ($l9 & 4607182418800017408)))[1]);
} while (false);
do {
$l4 = $l27 + (-5.0);
$t101 = ($l4 < (1.0));
if ($t101) { break 1; }
$l9 = \unpack('q', \pack('e', $l4))[1];
$t102 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t102) { break 1; }
$l5 = (($l4 > (1.0))) ? $l4 : (\unpack('e', \pack('q', ($l9 & 4607182418800017408)))[1]);
} while (false);
F1656::run(($l7 + 6024) & 0xFFFFFFFF, 2.5, 2.5, $l15, $l5, 1.0, $l25);
F1658::run($l0, $l1, $l3, $l10, ($l7 + 6288) & 0xFFFFFFFF, $l14, $l27, ($l7 + 6024) & 0xFFFFFFFF, $l6);
break 14;
} while (false);
do {
$t103 = ((($l25 + 4294967291) & 0xFFFFFFFF) > 2);
if ($t103) { break 1; }
$l9 = 0;
__storeI64($l7 + 1560, 0);
__storeI64($l7 + 1552, 5);
$l22 = 0;
__storeI32($l7 + 1548, 0);
__storeI32($l7 + 1544, 270031);
F157::run(($l7 + 784) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1544) & 0xFFFFFFFF);
do {
do {
do {
do {
$t104 = __loadI328U($l7 + 784);
$t105 = $t104;
if ($t105) { break 1; }
$l11 = 6;
$l8 = 264504;
$t106 = ($l25 + 4294967290) & 0xFFFFFFFF;
if ($t106 === 0) { break 4; } elseif ($t106 === 1) { break 2; } else { break 3; }
} while (false);
$t107 = __loadI64($l7 + 808);
$l9 = $t107;
$t108 = __loadI64($l7 + 800);
$l11 = $t108;
$t109 = __loadI32($l7 + 796);
$l22 = $t109;
$t110 = __loadI32($l7 + 792);
$l8 = $t110;
break 3;
} while (false);
$l11 = 5;
$l8 = 264908;
break 2;
} while (false);
$l8 = 267146;
} while (false);
__storeI64($l7 + 6008, $l11);
__storeI32($l7 + 6004, $l22);
__storeI32($l7 + 6000, $l8);
__storeI64($l7 + 6016, $l9);
$t111 = __loadF64($l12 + 2648);
$t112 = __loadI328U($l12 + 2916);
$t113 = F160::run($l2, $l13, ($l7 + 6000) & 0xFFFFFFFF, $l15, $t111, $t112);
$l14 = $t113;
$t114 = __loadF64($l7 + 6376);
$l27 = $t114;
$l27 = (($l27 > (0.0))) ? $l27 : (8.0);
__storeF64($l7 + 5992, $l27);
$t115 = __loadF64($l7 + 6360);
$l29 = $t115;
$l29 = (($l29 > (0.0))) ? $l29 : (8.0);
__storeF64($l7 + 5976, $l29);
$t116 = __loadF64($l7 + 6352);
$l30 = $t116;
$l30 = (($l30 > (0.0))) ? $l30 : (3.5);
__storeF64($l7 + 5968, $l30);
$t117 = __loadF64($l7 + 6368);
$l31 = $t117;
$l31 = (($l31 > (0.0))) ? $l31 : (3.5);
__storeF64($l7 + 5984, $l31);
$t118 = F1659::run(($l12 + 1320) & 0xFFFFFFFF, $l4, 16.0, ($l29 + ($l14 + $l27)) + (2.0));
$l4 = $t118;
$t119 = F1659::run(($l12 + 1344) & 0xFFFFFFFF, $l5, 12.0, ((($l16 - $l17) + $l30) + $l31) + (2.0));
$l5 = $t119;
F1655::run(($l7 + 6552) & 0xFFFFFFFF, $l1, $l10, ($l7 + 6320) & 0xFFFFFFFF, 4294571505, $l20, 3.0, 0);
$t120 = __loadI32($l7 + 6552);
$l20 = $t120;
$t121 = F55::run($l27, ($l4 - $l14) * (0.5));
$t122 = __loadF64($l7 + 6560);
$t123 = F243::run($l2, ($l1 + 1632) & 0xFFFFFFFF, $l13, ($l7 + 6000) & 0xFFFFFFFF, $l15, ($l7 + 6284) & 0xFFFFFFFF, $t121, ($l17 + ($l16 + $l5)) * (0.5), $t122, 0.0, 1, $l18, 0);
$l25 = $t123;
do {
$t124 = ($l9 < 1);
if ($t124) { break 1; }
F61::run(($l7 + 6000) & 0xFFFFFFFF);
} while (false);
F1661::run($l0, $l1, $l3, $l20, ($l7 + 6288) & 0xFFFFFFFF, ($l7 + 5968) & 0xFFFFFFFF, ($l7 + 6320) & 0xFFFFFFFF, $l4, $l5, $l25, 1, $l6);
break 14;
} while (false);
__storeI64($l7 + 1536, 0);
__storeI64($l7 + 1528, 5);
__storeI32($l7 + 1524, 0);
__storeI32($l7 + 1520, 270031);
F157::run(($l7 + 752) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1520) & 0xFFFFFFFF);
$l22 = 309776;
$l23 = 0;
$l28 = 0;
$l11 = 0;
do {
$t125 = __loadI328U($l7 + 752);
$t126 = ($t125 !== 1);
if ($t126) { break 1; }
$t127 = __loadI64($l7 + 776);
$l11 = $t127;
$t128 = __loadI64($l7 + 768);
$l28 = $t128;
$t129 = __loadI32($l7 + 764);
$l23 = $t129;
$t130 = __loadI32($l7 + 760);
$l22 = $t130;
} while (false);
__storeI64($l7 + 5960, $l11);
__storeI64($l7 + 5952, $l28);
__storeI32($l7 + 5948, $l23);
__storeI32($l7 + 5944, $l22);
__storeI64($l7 + 1512, 0);
__storeI64($l7 + 1504, 11);
__storeI32($l7 + 1500, 0);
__storeI32($l7 + 1496, 266542);
F157::run(($l7 + 720) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1496) & 0xFFFFFFFF);
do {
do {
$t131 = __loadI328U($l7 + 720);
$t132 = $t131;
if ($t132) { break 1; }
__storeI64($l7 + 5924, 0);
__storeI32($l7 + 5920, 309776);
__storeI64($l7 + 5932, 0);
__storeI32($l7 + 5940, 0);
break 2;
} while (false);
$t133 = __loadI64($l7 + 744);
__storeI64($l7 + 5936, $t133);
$t134 = __loadI64($l7 + 736);
__storeI64($l7 + 5928, $t134);
$t135 = __loadI64($l7 + 728);
__storeI64($l7 + 5920, $t135);
} while (false);
do {
do {
$t136 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l28) !== 0);
if ($t136) { break 1; }
$t137 = __loadI64($l7 + 5936);
$l9 = $t137;
$t138 = __loadI64($l7 + 5928);
$l25 = (int)((((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t138) === 0));
do {
$t139 = ($l11 < 1);
if ($t139) { break 1; }
F61::run(($l7 + 5944) & 0xFFFFFFFF);
} while (false);
$l21 = ($l25) ? $l21 : 4290290580;
$t140 = __loadI64($l7 + 5936);
$l11 = $t140;
$t141 = __loadI64($l7 + 5928);
$l28 = $t141;
$t142 = __loadI32($l7 + 5924);
$l23 = $t142;
$t143 = __loadI32($l7 + 5920);
$l22 = $t143;
break 2;
} while (false);
$t144 = __loadI64($l7 + 5936);
$l9 = $t144;
do {
$t145 = ($l25 !== 8);
if ($t145) { break 1; }
do {
$t146 = ($l9 < 1);
if ($t146) { break 1; }
F61::run(($l7 + 5920) & 0xFFFFFFFF);
} while (false);
F1362::run(($l7 + 5896) & 0xFFFFFFFF, ($l7 + 5944) & 0xFFFFFFFF);
do {
$t147 = ($l11 < 1);
if ($t147) { break 1; }
F61::run(($l7 + 5944) & 0xFFFFFFFF);
} while (false);
$t148 = __loadI64($l7 + 5904);
$l32 = $t148;
do {
$t149 = __loadI64($l7 + 5912);
$t150 = ($t149 === 0);
if ($t150) { break 1; }
$t151 = __loadI6432U($l7 + 5896);
F70::run($t151);
} while (false);
$l22 = 309776;
$l33 = 0;
$l34 = (($l7 + 6456) & 0xFFFFFFFF);
$l9 = 0;
$l23 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = ($l22 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = $l33;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t152 = ($l32 === $l9);
if ($t152) { break 6; }
do {
$t153 = ($l11 < 1);
if ($t153) { break 1; }
$l35 = __add64($l28, 3);
$t154 = __ltu64($l11, $l35);
if ($t154) { break 3; }
$t155 = __loadI328U(0 + 262244);
__storeI328($l25 + 2, $t155);
$t156 = __loadI3216U(0 + 262242);
__storeI3216($l25, $t156);
$l9 = __add64($l9, 1);
$l25 = ($l25 + 3) & 0xFFFFFFFF;
$l28 = $l35;
continue 2;
} while (false);
break;
}
$l9 = __add64($l9, 1);
break 2;
} while (false);
$l9 = __add64($l9, 1);
$l33 = $l28;
} while (false);
__storeI64($l7 + 6472, $l11);
__storeI64($l7 + 6464, $l33);
__storeI32($l7 + 6460, $l23);
__storeI32($l7 + 6456, $l22);
F301::run(($l7 + 144) & 0xFFFFFFFF, $l34, 262242, 3, 1139211297);
$t157 = __loadI64($l7 + 160);
$l11 = $t157;
$t158 = __loadI64($l7 + 152);
$l33 = $t158;
$t159 = __loadI32($l7 + 148);
$l23 = $t159;
$t160 = __loadI32($l7 + 144);
$l22 = $t160;
continue 1;
}
} while (false);
$t161 = ($l9 < 1);
if ($t161) { break 1; }
F61::run(($l7 + 5920) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 5876, $l23);
__storeI32($l7 + 5872, $l22);
__storeI64($l7 + 1488, 0);
__storeI64($l7 + 1480, 4);
$l25 = 0;
__storeI32($l7 + 1476, 0);
__storeI32($l7 + 1472, 269859);
$t162 = __loadF64($l7 + 6376);
$l14 = $t162;
$l14 = (($l14 > (0.0))) ? $l14 : (4.0);
__storeF64($l7 + 5864, $l14);
$t163 = __loadF64($l7 + 6368);
$l27 = $t163;
$l27 = (($l27 > (0.0))) ? $l27 : (2.0);
__storeF64($l7 + 5856, $l27);
$t164 = __loadF64($l7 + 6352);
$l29 = $t164;
$l29 = (($l29 > (0.0))) ? $l29 : (2.0);
__storeF64($l7 + 5840, $l29);
$t165 = __loadF64($l7 + 6360);
$l30 = $t165;
$l30 = (($l30 > (0.0))) ? $l30 : (4.0);
__storeF64($l7 + 5848, $l30);
__storeI64($l7 + 5880, $l28);
__storeI64($l7 + 5888, $l11);
$t166 = F1386::run($l8, $l3, ($l7 + 1472) & 0xFFFFFFFF, 20);
$l8 = $t166;
__storeI64($l7 + 1464, 0);
__storeI64($l7 + 1456, 1);
__storeI32($l7 + 1452, 0);
__storeI32($l7 + 1448, 301448);
$l22 = 1;
$t167 = __loadF64($l12 + 2648);
$t168 = __loadI328U($l12 + 2916);
$t169 = F160::run($l2, $l13, ($l7 + 1448) & 0xFFFFFFFF, $l15, $t167, $t168);
$l31 = $t169;
$t170 = __loadF64($l7 + 6344);
$t171 = __loadF64($l7 + 6328);
$t172 = F54::run((($l30 + ($l14 + ((((float)$l8) + (1.0)) * ((($l31 > (1.0))) ? $l31 : ($l15 * (0.56)))))) + $t170) + $t171, $l4);
$t173 = F1659::run(($l12 + 1320) & 0xFFFFFFFF, $l4, 16.0, $t172);
$l4 = $t173;
$t174 = F1659::run(($l12 + 1344) & 0xFFFFFFFF, $l5, 12.0, ((($l16 - $l17) + $l29) + $l27) + (2.0));
$l27 = $t174;
F1655::run(($l7 + 6552) & 0xFFFFFFFF, $l1, $l10, ($l7 + 6320) & 0xFFFFFFFF, ($l19 & 1) ? 4294769400 : 4294967295, $l20, 2.5, 1);
__storeI32($l7 + 5836, $l21);
$t175 = __loadI32($l7 + 6552);
$l20 = $t175;
do {
do {
do {
$t176 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l28) === 0);
if ($t176) { break 1; }
$t177 = __loadF64($l7 + 6344);
$t178 = __loadF64($l7 + 6560);
$t179 = F243::run($l2, ($l1 + 1632) & 0xFFFFFFFF, $l13, ($l7 + 5872) & 0xFFFFFFFF, $l15, ($l7 + 5836) & 0xFFFFFFFF, $l14 + $t177, ($l17 + ($l16 + $l27)) * (0.5), $t178, 0.0, 1, $l18, 0);
$l25 = $t179;
$t180 = ($l11 >= 1);
if ($t180) { break 2; }
break 3;
} while (false);
$l22 = 0;
$t181 = ($l11 < 1);
if ($t181) { break 2; }
} while (false);
F61::run(($l7 + 5872) & 0xFFFFFFFF);
} while (false);
F1661::run($l0, $l1, $l3, $l20, ($l7 + 6288) & 0xFFFFFFFF, ($l7 + 5840) & 0xFFFFFFFF, ($l7 + 6320) & 0xFFFFFFFF, $l4, $l27, $l25, $l22, $l6);
break 13;
} while (false);
__storeI64($l7 + 1440, 0);
__storeI64($l7 + 1432, 4);
__storeI32($l7 + 1428, 0);
__storeI32($l7 + 1424, 265605);
$t182 = F1386::run($l8, $l3, ($l7 + 1424) & 0xFFFFFFFF, 20);
$l25 = $t182;
__storeI64($l7 + 1416, 0);
__storeI64($l7 + 1408, 4);
__storeI32($l7 + 1404, 0);
__storeI32($l7 + 1400, 265132);
$t183 = F1386::run($l8, $l3, ($l7 + 1400) & 0xFFFFFFFF, 2);
$l22 = $t183;
$t184 = F159::run($l2, $l13, $l12);
$l17 = $t184;
__storeI64($l7 + 1392, 0);
__storeI64($l7 + 1384, 1);
__storeI32($l7 + 1380, 0);
__storeI32($l7 + 1376, 301448);
$t185 = __loadF64($l7 + 6376);
$l14 = $t185;
$l14 = (($l14 > (0.0))) ? $l14 : (1.5);
__storeF64($l7 + 5824, $l14);
$t186 = __loadF64($l7 + 6360);
$l27 = $t186;
$l27 = (($l27 > (0.0))) ? $l27 : (1.5);
__storeF64($l7 + 5808, $l27);
$t187 = __loadF64($l7 + 6352);
$l29 = $t187;
$l30 = (($l29 > (0.0))) ? $l29 : (1.5);
__storeF64($l7 + 5800, $l30);
$t188 = __loadF64($l7 + 6368);
$l29 = $t188;
$l29 = (($l29 > (0.0))) ? $l29 : (1.5);
__storeF64($l7 + 5816, $l29);
$t189 = __loadF64($l12 + 2648);
$t190 = __loadI328U($l12 + 2916);
$t191 = F160::run($l2, $l13, ($l7 + 1376) & 0xFFFFFFFF, $l15, $t189, $t190);
$l31 = $t191;
$t192 = __loadF64($l7 + 6344);
$t193 = __loadF64($l7 + 6328);
$t194 = F54::run((($l27 + ($l14 + (((($l31 > (1.0))) ? $l31 : ($l15 * (0.6))) * ((float)$l25)))) + $t192) + $t193, $l4);
$t195 = F1659::run(($l12 + 1320) & 0xFFFFFFFF, $l4, 30.0, $t194);
$l31 = $t195;
$t196 = __loadF64($l7 + 6320);
$t197 = __loadF64($l7 + 6336);
$t198 = F1659::run(($l12 + 1344) & 0xFFFFFFFF, $l5, 16.0, ((((($l17 * ((float)$l22)) + $l30) + $l29) + $t196) + $t197) + (1.5));
$l36 = $t198;
F1655::run(($l7 + 6552) & 0xFFFFFFFF, $l1, $l10, ($l7 + 6320) & 0xFFFFFFFF, ($l19 & 1) ? 4294769400 : 4294967295, $l20, 2.5, 1);
$t199 = __loadF64($l7 + 6560);
$l4 = $t199;
$t200 = __loadI32($l7 + 6552);
$l12 = $t200;
F365::run(($l7 + 2864) & 0xFFFFFFFF, $l1, $l12);
__storeI328($l7 + 5735, 3);
F1190::run(($l7 + 264) & 0xFFFFFFFF, $l8, $l3);
__storeI32($l7 + 2844, 0);
__storeI64($l7 + 1368, 0);
__storeI64($l7 + 1360, 11);
__storeI32($l7 + 1356, 0);
__storeI32($l7 + 1352, 266542);
$t201 = __loadI64($l7 + 280);
__storeI64($l7 + 2856, $t201);
$t202 = __loadI64($l7 + 272);
__storeI64($l7 + 2848, $t202);
$t203 = __loadI32($l7 + 264);
__storeI32($l7 + 2840, $t203);
F157::run(($l7 + 688) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1352) & 0xFFFFFFFF);
do {
do {
$t204 = __loadI328U($l7 + 688);
$t205 = $t204;
if ($t205) { break 1; }
__storeI64($l7 + 2820, 0);
__storeI32($l7 + 2816, 309776);
__storeI64($l7 + 2828, 0);
__storeI32($l7 + 2836, 0);
break 2;
} while (false);
$t206 = __loadI64($l7 + 712);
__storeI64($l7 + 2832, $t206);
$t207 = __loadI64($l7 + 704);
__storeI64($l7 + 2824, $t207);
$t208 = __loadI64($l7 + 696);
__storeI64($l7 + 2816, $t208);
} while (false);
F59::run(($l7 + 240) & 0xFFFFFFFF, ($l7 + 2840) & 0xFFFFFFFF);
$t209 = __loadI64($l7 + 256);
$l9 = $t209;
__storeI64($l7 + 1344, $l9);
$t210 = __loadI64($l7 + 248);
$l11 = $t210;
__storeI64($l7 + 1336, $l11);
$t211 = __loadI64($l7 + 240);
__storeI64($l7 + 1328, $t211);
$l11 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l11;
do {
$t212 = ($l9 < 1);
if ($t212) { break 1; }
F61::run(($l7 + 1328) & 0xFFFFFFFF);
} while (false);
do {
$t213 = ($l11 === 0);
if ($t213) { break 1; }
$t214 = __loadI64($l7 + 2832);
$l9 = $t214;
break 10;
} while (false);
$t215 = __loadI64($l7 + 2832);
$l9 = $t215;
$t216 = __loadI64($l7 + 2824);
$t217 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t216) === 0);
if ($t217) { break 9; }
$l20 = ($l7 + 2816) & 0xFFFFFFFF;
$l21 = 4290290580;
$t218 = __loadI64($l7 + 2856);
$t219 = ($t218 < 1);
if ($t219) { break 11; }
$l25 = ($l7 + 2840) & 0xFFFFFFFF;
break 10;
} while (false);
__storeI64($l7 + 1320, 0);
__storeI64($l7 + 1312, 8);
__storeI32($l7 + 1308, 0);
__storeI32($l7 + 1304, 270872);
$t220 = F1385::run($l8, $l3, ($l7 + 1304) & 0xFFFFFFFF);
$l37 = $t220;
__storeI64($l7 + 1296, 0);
__storeI64($l7 + 1288, 4);
__storeI32($l7 + 1284, 0);
__storeI32($l7 + 1280, 269859);
$t221 = F1386::run($l8, $l3, ($l7 + 1280) & 0xFFFFFFFF, 0);
$l26 = $t221;
__storeI64($l7 + 2764, 0);
__storeI32($l7 + 2760, 309776);
__storeI64($l7 + 2772, 0);
__storeI32($l7 + 2780, 0);
__storeI64($l7 + 2740, 0);
__storeI32($l7 + 2736, 309776);
__storeI64($l7 + 2748, 0);
__storeI32($l7 + 2756, 0);
$l20 = 4294967295;
do {
$t222 = __loadI64($l1 + 1512);
$l9 = $t222;
$t223 = !__ltu64($l11, $l9);
if ($t223) { break 1; }
$t224 = __loadI32($l1 + 1504);
$t225 = __loadI32((($t224 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4);
$l20 = $t225;
} while (false);
$l38 = 0;
$l19 = 0;
$l39 = 0;
$l35 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t226 = ($l20 === 4294967295);
if ($t226) { break 2; }
$l11 = $l20;
$t227 = !__ltu64($l11, $l9);
if ($t227) { break 6; }
do {
$t228 = __loadI32($l1 + 1504);
$l23 = __mul32($l20, 28);
$l25 = ($t228 + $l23) & 0xFFFFFFFF;
$t229 = __loadI328U($l25 + 26);
$t230 = ($t229 !== 1);
if ($t230) { break 1; }
__storeI64($l7 + 1272, 0);
__storeI64($l7 + 1264, 6);
__storeI32($l7 + 1260, 0);
__storeI32($l7 + 1256, 267153);
do {
$t231 = F545::run($l8, $l20, ($l7 + 1256) & 0xFFFFFFFF);
$t232 = $t231 & 1;
if ($t232) { break 1; }
__storeI64($l7 + 1248, 0);
__storeI64($l7 + 1240, 8);
__storeI32($l7 + 1236, 0);
__storeI32($l7 + 1232, 266794);
$t233 = F545::run($l8, $l20, ($l7 + 1232) & 0xFFFFFFFF);
$t234 = (($t233 & 1) === 0);
if ($t234) { break 2; }
} while (false);
__storeI64($l7 + 1224, 0);
__storeI64($l7 + 1216, 8);
__storeI32($l7 + 1212, 0);
__storeI32($l7 + 1208, 266794);
do {
$t235 = F545::run($l8, $l20, ($l7 + 1208) & 0xFFFFFFFF);
$l22 = $t235 & 1;
$t236 = ($l22 === 0);
if ($t236) { break 1; }
$t237 = __loadI32($l25 + 4);
$l20 = $t237;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t238 = ($l20 === 4294967295);
if ($t238) { break 2; }
$t239 = __loadI64($l1 + 1512);
$l9 = $l20;
$t240 = !__ltu64($l9, $t239);
if ($t240) { break 10; }
do {
$t241 = __loadI32($l1 + 1504);
$l25 = __mul32($l20, 28);
$t242 = __loadI328U((($t241 + $l25) & 0xFFFFFFFF) + 26);
$t243 = ($t242 !== 1);
if ($t243) { break 1; }
__storeI64($l7 + 1200, 0);
__storeI64($l7 + 1192, 6);
__storeI32($l7 + 1188, 0);
__storeI32($l7 + 1184, 267153);
$t244 = F545::run($l8, $l20, ($l7 + 1184) & 0xFFFFFFFF);
$t245 = (($t244 & 1) === 0);
if ($t245) { break 1; }
F1190::run(($l7 + 504) & 0xFFFFFFFF, $l8, $l20);
__storeI32($l7 + 1164, 0);
$t246 = __loadI64($l7 + 520);
__storeI64($l7 + 1176, $t246);
$t247 = __loadI64($l7 + 512);
__storeI64($l7 + 1168, $t247);
$t248 = __loadI32($l7 + 504);
__storeI32($l7 + 1160, $t248);
F59::run(($l7 + 480) & 0xFFFFFFFF, ($l7 + 1160) & 0xFFFFFFFF);
$t249 = __loadI64($l7 + 496);
$l32 = $t249;
__storeI64($l7 + 2728, $l32);
$t250 = __loadI64($l7 + 488);
__storeI64($l7 + 2720, $t250);
$t251 = __loadI64($l7 + 480);
__storeI64($l7 + 2712, $t251);
do {
$t252 = __loadI64($l7 + 1176);
$t253 = ($t252 < 1);
if ($t253) { break 1; }
F61::run(($l7 + 1160) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 1144, 8);
__storeI32($l7 + 1140, 0);
__storeI32($l7 + 1136, 272010);
__storeI64($l7 + 1152, 0);
$t254 = F1385::run($l8, $l20, ($l7 + 1136) & 0xFFFFFFFF);
$l20 = $t254;
$t255 = __loadI64($l7 + 2728);
$l28 = $t255;
__storeI64($l7 + 672, $l28);
$t256 = __loadI64($l7 + 2720);
__storeI64($l7 + 664, $t256);
$t257 = __loadI64($l7 + 2712);
__storeI64($l7 + 656, $t257);
$l21 = $l20 & 1;
do {
do {
$t258 = ($l28 > 0);
if ($t258) { break 1; }
$t259 = ($l28 !== -5764607523034234880);
if ($t259) { break 2; }
} while (false);
F179::run(($l7 + 656) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 680, $l21);
do {
$t260 = __ltu64($l35, $l39);
if ($t260) { break 1; }
F180::run(($l7 + 464) & 0xFFFFFFFF, $l19, $l35, $l39, 32, 1139211297);
$t261 = __loadI64($l7 + 472);
$l39 = $t261;
$t262 = __loadI32($l7 + 464);
$l38 = $t262;
$l19 = $l38;
} while (false);
$l20 = ($l19 + (((($l35 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t263 = __loadI64($l7 + 672);
__storeI64($l20 + 16, $t263);
$t264 = __loadI64($l7 + 664);
__storeI64($l20 + 8, $t264);
$t265 = __loadI64($l7 + 656);
__storeI64($l20, $t265);
$t266 = __loadI64($l7 + 680);
__storeI64($l20 + 24, $t266);
do {
$t267 = __loadI64($l7 + 2752);
$l28 = $t267;
$t268 = __loadI64($l7 + 2744);
$t269 = (((($l28 < -6917529027641081856)) ? ((__shru64($l28, 56)) & 31) : $t268) !== 0);
if ($t269) { break 1; }
$t270 = __loadI64($l7 + 2728);
$l33 = $t270;
__storeI64($l7 + 648, $l33);
$t271 = __loadI64($l7 + 2720);
__storeI64($l7 + 640, $t271);
$t272 = __loadI64($l7 + 2712);
__storeI64($l7 + 632, $t272);
do {
do {
$t273 = ($l33 > 0);
if ($t273) { break 1; }
$t274 = ($l33 !== -5764607523034234880);
if ($t274) { break 2; }
} while (false);
F179::run(($l7 + 632) & 0xFFFFFFFF);
} while (false);
do {
$t275 = ($l28 < 1);
if ($t275) { break 1; }
F61::run(($l7 + 2736) & 0xFFFFFFFF);
} while (false);
$t276 = __loadI64($l7 + 648);
__storeI64($l7 + 2752, $t276);
$t277 = __loadI64($l7 + 640);
__storeI64($l7 + 2744, $t277);
$t278 = __loadI64($l7 + 632);
__storeI64($l7 + 2736, $t278);
} while (false);
$l35 = __add64($l35, 1);
do {
do {
$t279 = ($l21 === 0);
if ($t279) { break 1; }
$t280 = __loadI64($l7 + 2776);
$l28 = $t280;
$t281 = __loadI64($l7 + 2768);
$t282 = (((int)((((($l28 < -6917529027641081856)) ? ((__shru64($l28, 56)) & 31) : $t281) === 0))) === 0);
if ($t282) { break 2; }
do {
$t283 = ($l28 < 1);
if ($t283) { break 1; }
F61::run(($l7 + 2760) & 0xFFFFFFFF);
} while (false);
$t284 = __loadI64($l7 + 2728);
__storeI64($l7 + 2776, $t284);
$t285 = __loadI64($l7 + 2720);
__storeI64($l7 + 2768, $t285);
$t286 = __loadI64($l7 + 2712);
__storeI64($l7 + 2760, $t286);
break 3;
} while (false);
$t287 = ($l32 < 1);
if ($t287) { break 2; }
F61::run(($l7 + 2712) & 0xFFFFFFFF);
break 2;
} while (false);
$t288 = ($l32 < 1);
if ($t288) { break 1; }
F61::run(($l7 + 2712) & 0xFFFFFFFF);
} while (false);
$l20 = 4294967295;
$t289 = ($l22 === 0);
if ($t289) { continue 1; }
$t290 = __loadI64($l1 + 1512);
$t291 = !__ltu64($l9, $t290);
if ($t291) { continue 1; }
$t292 = __loadI32($l1 + 1504);
$t293 = __loadI32((($t292 + $l25) & 0xFFFFFFFF) + 8);
$l20 = $t293;
continue 1;
}
} while (false);
$t294 = __loadI64($l1 + 1512);
$l9 = $t294;
} while (false);
$l20 = 4294967295;
$t295 = !__ltu64($l11, $l9);
if ($t295) { continue 1; }
$t296 = __loadI32($l1 + 1504);
$t297 = __loadI32((($t296 + $l23) & 0xFFFFFFFF) + 8);
$l20 = $t297;
continue 1;
}
} while (false);
do {
$t298 = ($l37 ^ 4294967295) & ((int)(($l26 < 2)));
if ($t298) { break 1; }
do {
$t299 = __loadI64($l7 + 2752);
$t300 = ($t299 < 1);
if ($t300) { break 1; }
F61::run(($l7 + 2736) & 0xFFFFFFFF);
} while (false);
do {
$t301 = __loadI64($l7 + 2776);
$t302 = ($t301 < 1);
if ($t302) { break 1; }
F61::run(($l7 + 2760) & 0xFFFFFFFF);
} while (false);
$l14 = 24.0;
$l9 = $l35;
$l20 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t303 = ($l9 === 0);
if ($t303) { break 2; }
$t304 = __loadF64($l12 + 2648);
$t305 = __loadI328U($l12 + 2916);
$t306 = F160::run($l2, $l13, $l20, $l15, $t304, $t305);
$l27 = $t306;
$l14 = (($l27 > $l14)) ? $l27 : $l14;
$l9 = __add64($l9, -1);
$l20 = ($l20 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l27 = 12.75;
do {
$l29 = ($l16 - $l17) + (1.5);
$t307 = ($l29 < (12.75));
if ($t307) { break 1; }
$l9 = \unpack('q', \pack('e', $l29))[1];
$t308 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t308) { break 1; }
$l27 = (($l29 > (12.75))) ? $l29 : (\unpack('e', \pack('q', ($l9 & 4623367229960880128)))[1]);
} while (false);
$l20 = ($l26) ? $l26 : 4;
__storeI64($l7 + 2704, 0);
__storeI64($l7 + 2696, 0);
__storeI64($l7 + 2688, 0);
__storeI64($l7 + 2680, 0);
$t309 = __loadI64($l12 + 1320);
__storeI64($l7 + 2656, $t309);
$t310 = __loadI64($l12 + 1328);
__storeI64($l7 + 2664, $t310);
$t311 = __loadI64($l12 + 1336);
__storeI64($l7 + 2672, $t311);
$t312 = __loadI64($l12 + 1344);
__storeI64($l7 + 2632, $t312);
$t313 = __loadI64($l12 + 1352);
__storeI64($l7 + 2640, $t313);
$t314 = __loadI64($l12 + 1360);
__storeI64($l7 + 2648, $t314);
F1655::run(($l7 + 6552) & 0xFFFFFFFF, $l1, $l10, ($l7 + 6320) & 0xFFFFFFFF, 4294967295, $l24, 0.0, 1);
$t315 = __loadF64($l7 + 6560);
$l40 = $t315;
$t316 = __loadI32($l7 + 6552);
$l10 = $t316;
$t317 = __loadF64($l7 + 6320);
$l31 = $t317;
$t318 = __loadF64($l7 + 6336);
$l36 = $t318;
F197::run(($l7 + 320) & 0xFFFFFFFF, ($l7 + 2656) & 0xFFFFFFFF, $l4);
$t319 = __loadF64($l7 + 6344);
$t320 = __loadF64($l7 + 6328);
$l30 = $t319 + $t320;
do {
do {
$t321 = __loadI64($l7 + 320);
$t322 = ($t321 !== 1);
if ($t322) { break 1; }
$l29 = 24.0;
$t323 = __loadI64($l7 + 328);
$l9 = $t323;
$l14 = \unpack('e', \pack('q', $l9))[1];
$t324 = ($l14 < (24.0));
if ($t324) { break 2; }
$t325 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t325) { break 2; }
$l29 = (($l14 > (24.0))) ? $l14 : (\unpack('e', \pack('q', ($l9 & 4627448617123184640)))[1]);
break 2;
} while (false);
$l29 = 46.5;
do {
$l14 = $l14 + (4.5);
$t326 = ($l14 < (46.5));
if ($t326) { break 1; }
$l9 = \unpack('q', \pack('e', $l14))[1];
$t327 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t327) { break 1; }
$l29 = (($l14 > (46.5))) ? $l14 : (\unpack('e', \pack('q', ($l9 & 4631741110518022144)))[1]);
} while (false);
$t328 = F54::run($l30 + $l29, $l4);
$l29 = $t328;
} while (false);
$l9 = $l20;
$l14 = $l31 + $l36;
F197::run(($l7 + 304) & 0xFFFFFFFF, ($l7 + 2632) & 0xFFFFFFFF, $l5);
do {
do {
$t329 = __loadI64($l7 + 304);
$t330 = ($t329 !== 1);
if ($t330) { break 1; }
$t331 = __loadI64($l7 + 312);
$t332 = F55::run($l27, \unpack('e', \pack('q', $t331))[1]);
$l5 = $t332;
break 2;
} while (false);
$l5 = ($l27 * ((float)$l20)) + $l14;
} while (false);
$l14 = $l5 - $l14;
$l31 = (($l14 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l14))[1]) & 9223372036854775807))) ? (0.0) : $l14) : (0.0);
$l14 = $l29 - $l30;
$l4 = (($l14 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l14))[1]) & 9223372036854775807))) ? (0.0) : $l14) : (0.0);
$l32 = (__ltu64($l35, $l9)) ? $l35 : $l9;
$l23 = ($l19 + 4294967264) & 0xFFFFFFFF;
$l24 = ($l1 + 1632) & 0xFFFFFFFF;
$l16 = ($l17 + ($l16 + $l27)) * (0.5);
$t333 = __loadI32($l1 + 1848);
$l19 = $t333;
$l21 = 0;
$l8 = 0;
$l34 = 0;
$l11 = 0;
$l9 = 0;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = ($l23 + (((($l9 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t334 = ($l32 === $l9);
if ($t334) { break 3; }
$l14 = $l27 * (__u64tof($l9));
do {
$t335 = __loadI328U((($l25 + 56) & 0xFFFFFFFF));
$t336 = ($t335 === 0);
if ($t336) { break 1; }
__storeI64($l7 + 624, 0);
__storeI64($l7 + 616, 0);
__storeI64($l7 + 608, 0);
__storeI64($l7 + 600, 0);
__storeI64($l7 + 584, 0);
__storeI64($l7 + 592, 0);
do {
$t337 = __ltu64($l11, $l34);
if ($t337) { break 1; }
F68::run(($l7 + 288) & 0xFFFFFFFF, $l8, $l11, $l34, 584, 1139211297);
$t338 = __loadI64($l7 + 296);
$l34 = $t338;
$t339 = __loadI32($l7 + 288);
$l21 = $t339;
$l8 = $l21;
} while (false);
$l20 = ($l8 + (__mul32((($l11 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l20 + 32, $l27);
__storeF64($l20 + 24, $l4);
__storeF64($l20 + 16, $l14);
__storeI64($l20 + 8, 0);
__storeI328($l20, 15);
$t340 = __loadI64($l7 + 616);
__storeI64($l20 + 56, $t340);
$t341 = __loadI64($l7 + 608);
__storeI64($l20 + 48, $t341);
$t342 = __loadI64($l7 + 600);
__storeI64($l20 + 40, $t342);
$t343 = __loadI64($l7 + 624);
$l28 = $t343;
__storeI64($l20 + 80, -4647714812233515008);
__storeI64($l20 + 72, -4647714812233515008);
__storeI64($l20 + 64, $l28);
$t344 = __loadI64($l7 + 592);
$l28 = $t344;
$t345 = __loadI64($l7 + 584);
$l33 = $t345;
__storeI32($l20 + 104, 4291743438);
__storeI64($l20 + 88, $l33);
__storeI64($l20 + 96, $l28);
$l11 = __add64($l11, 1);
} while (false);
$l20 = ($l25 + 48) & 0xFFFFFFFF;
$l22 = ($l25 + 40) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
$l25 = ($l25 + 32) & 0xFFFFFFFF;
$t346 = __loadI64($l20);
$l28 = $t346;
$t347 = __loadI64($l22);
$t348 = (((($l28 < -6917529027641081856)) ? ((__shru64($l28, 56)) & 31) : $t347) === 0);
if ($t348) { continue 1; }
break;
}
$t349 = __loadF64($l7 + 6344);
$t350 = __loadF64($l7 + 6320);
$t351 = F243::run($l2, $l24, $l13, $l25, $l15, ($l7 + 6284) & 0xFFFFFFFF, $t349 + (1.5), ($l16 + ($l14 + $t350)) + (-0.75), $l40, 0.0, 1, $l18, 0);
$l12 = (($l12 & 65535) + 1) & 0xFFFFFFFF;
$t352 = (($l12 & 65535) === $l12);
if ($t352) { continue 1; }
break;
}
F38::run(569605648, 1647);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1662::run($l38, $l35, $l39);
F1661::run(($l7 + 2528) & 0xFFFFFFFF, $l1, $l3, $l10, ($l7 + 6288) & 0xFFFFFFFF, ($l7 + 2680) & 0xFFFFFFFF, ($l7 + 6320) & 0xFFFFFFFF, $l29, $l5, $l19, $l12, $l6);
__storeF64($l7 + 1128, $l31);
__storeF64($l7 + 1120, $l4);
$t353 = __loadF64($l7 + 6320);
__storeF64($l7 + 1112, $t353);
$t354 = __loadF64($l7 + 6344);
__storeF64($l7 + 1104, $t354);
$l20 = ($l1 + 2808) & 0xFFFFFFFF;
F253::run(($l7 + 2528) & 0xFFFFFFFF, ($l7 + 1104) & 0xFFFFFFFF, ($l1 + 1880) & 0xFFFFFFFF, $l20);
do {
do {
$t355 = ($l11 === 0);
if ($t355) { break 1; }
$t356 = F254::run(($l7 + 2528) & 0xFFFFFFFF, $l20);
$l9 = $t356;
$t357 = __loadI64($l1 + 2816);
$l28 = $t357;
$t358 = !__ltu64($l9, $l28);
if ($t358) { break 9; }
$t359 = __loadI32($l1 + 2808);
$l25 = $t359;
do {
$t360 = __loadI64($l1 + 2824);
$t361 = ($t360 !== 0);
if ($t361) { break 1; }
__storeI64($l7 + 6432, 0);
__storeI64($l7 + 6448, 0);
__storeI64($l7 + 6440, $l28);
__storeI32($l7 + 6432, $l25);
F255::run(($l7 + 6432) & 0xFFFFFFFF, $l28, $l28, 1139211297);
$t362 = __loadI32($l7 + 6432);
$l25 = $t362;
__storeI32($l20, $l25);
$t363 = __loadI64($l7 + 6440);
__storeI64($l20 + 8, $t363);
$t364 = __loadI64($l7 + 6448);
__storeI64($l20 + 16, $t364);
} while (false);
$l20 = ($l25 + (__mul32((($l9 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t365 = __loadI32($l20 + 240);
$t366 = __loadI64($l20 + 248);
$t367 = __loadI64($l20 + 256);
F420::run($t365, $t366, $t367);
__storeI64($l20 + 256, $l34);
__storeI64($l20 + 248, $l11);
__storeI32($l20 + 244, 0);
__storeI32($l20 + 240, $l21);
break 2;
} while (false);
F420::run($l21, 0, $l34);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l7 + 2528) & 0xFFFFFFFF, 104);
break 12;
} while (false);
F1662::run($l38, $l35, $l39);
do {
do {
do {
$t368 = __loadI64($l7 + 2776);
$l9 = $t368;
$t369 = __loadI64($l7 + 2768);
$t370 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t369) === 0);
if ($t370) { break 1; }
$l20 = ($l7 + 2760) & 0xFFFFFFFF;
$t371 = __loadI64($l7 + 2752);
$t372 = ($t371 < 1);
if ($t372) { break 3; }
$l25 = ($l7 + 2736) & 0xFFFFFFFF;
break 2;
} while (false);
$l20 = ($l7 + 2736) & 0xFFFFFFFF;
$t373 = ($l9 < 1);
if ($t373) { break 2; }
$l25 = ($l7 + 2760) & 0xFFFFFFFF;
} while (false);
F61::run($l25);
} while (false);
$t374 = __loadI64($l20);
$l9 = $t374;
$t375 = __loadI64($l20 + 8);
$l11 = $t375;
$t376 = __loadI64($l20 + 16);
__storeI64($l7 + 2520, $t376);
__storeI64($l7 + 2512, $l11);
__storeI64($l7 + 2504, $l9);
$t377 = __loadF64($l12 + 2648);
$t378 = __loadI328U($l12 + 2916);
$t379 = F160::run($l2, $l13, ($l7 + 2504) & 0xFFFFFFFF, $l15, $t377, $t378);
$l31 = $t379;
$t380 = __loadF64($l7 + 6352);
$l14 = $t380;
$l20 = (int)(($l14 > (0.0)));
$l27 = 12.75;
do {
$t381 = __loadF64($l7 + 6360);
$l29 = $t381;
$l9 = \unpack('q', \pack('e', $l29))[1];
$t382 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t382) { break 1; }
do {
$t383 = (((int)(($l29 > (12.75)))) === 0);
if ($t383) { break 1; }
$l27 = $l29;
break 2;
} while (false);
$l27 = (($l29 < (12.75))) ? (12.75) : (\unpack('e', \pack('q', ($l9 & 4623367229960880128)))[1]);
} while (false);
$l30 = ($l20) ? $l14 : (1.5);
$t384 = __loadF64($l7 + 6368);
$l14 = $t384;
$l36 = (($l14 > (0.0))) ? $l14 : (1.5);
$l14 = 3.0;
do {
$t385 = __loadF64($l7 + 6376);
$l29 = $t385;
$l9 = \unpack('q', \pack('e', $l29))[1];
$t386 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t386) { break 1; }
do {
$t387 = (((int)(($l29 > (3.0)))) === 0);
if ($t387) { break 1; }
$l14 = $l29;
break 2;
} while (false);
$l14 = (($l29 < (3.0))) ? (3.0) : (\unpack('e', \pack('q', ($l9 & 4613937818241073152)))[1]);
} while (false);
__storeF64($l7 + 2496, $l14);
__storeF64($l7 + 2488, $l36);
__storeF64($l7 + 2480, $l27);
__storeF64($l7 + 2472, $l30);
F197::run(($l7 + 448) & 0xFFFFFFFF, ($l12 + 1320) & 0xFFFFFFFF, $l4);
do {
do {
$t388 = __loadI64($l7 + 448);
$t389 = ($t388 !== 1);
if ($t389) { break 1; }
$l31 = 30.0;
$t390 = __loadI64($l7 + 456);
$l9 = $t390;
$l27 = \unpack('e', \pack('q', $l9))[1];
$t391 = ($l27 < (30.0));
if ($t391) { break 2; }
$t392 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t392) { break 2; }
$l31 = (($l27 > (30.0))) ? $l27 : (\unpack('e', \pack('q', ($l9 & 4629137466983448576)))[1]);
break 2;
} while (false);
$l29 = 60.0;
do {
$t393 = __loadF64($l7 + 6344);
$t394 = $l27 + ($l31 + $l14);
$l27 = $t393;
$t395 = __loadF64($l7 + 6328);
$l31 = $t395;
$l40 = $l27 + $l31;
$l27 = $t394 + ((($l27 == (0.0))) ? ((($l31 == (0.0))) ? (1.5) : $l40) : $l40);
$t396 = ($l27 < (60.0));
if ($t396) { break 1; }
$l9 = \unpack('q', \pack('e', $l27))[1];
$t397 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t397) { break 1; }
$l29 = (($l27 > (60.0))) ? $l27 : (\unpack('e', \pack('q', ($l9 & 4633641066610819072)))[1]);
} while (false);
$t398 = F54::run($l29, $l4);
$l31 = $t398;
} while (false);
F197::run(($l7 + 432) & 0xFFFFFFFF, ($l12 + 1344) & 0xFFFFFFFF, $l5);
do {
do {
$t399 = __loadI64($l7 + 432);
$t400 = ($t399 !== 1);
if ($t400) { break 1; }
$l29 = 12.0;
$t401 = __loadI64($l7 + 440);
$l9 = $t401;
$l27 = \unpack('e', \pack('q', $l9))[1];
$t402 = ($l27 < (12.0));
if ($t402) { break 2; }
$t403 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t403) { break 2; }
$l29 = (($l27 > (12.0))) ? $l27 : (\unpack('e', \pack('q', ($l9 & 4622945017495814144)))[1]);
break 2;
} while (false);
$l29 = 16.5;
$l27 = ((($l16 - $l17) + $l30) + $l36) + (1.5);
$t404 = ($l27 < (16.5));
if ($t404) { break 1; }
$l9 = \unpack('q', \pack('e', $l27))[1];
$t405 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t405) { break 1; }
$l29 = (($l27 > (16.5))) ? $l27 : (\unpack('e', \pack('q', ($l9 & 4625337554797854720)))[1]);
} while (false);
F1655::run(($l7 + 6552) & 0xFFFFFFFF, $l1, $l10, ($l7 + 6320) & 0xFFFFFFFF, 4294967295, $l24, 1.5, 1);
$t406 = __loadF64($l7 + 6320);
$t407 = __loadF64($l7 + 6336);
$l27 = ($l29 - $t406) - $t407;
$l36 = (__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l27))[1]) & 9223372036854775807))) ? (0.0) : $l27;
$l21 = (int)(($l27 > (0.0)));
$t408 = __loadF64($l7 + 6344);
$l4 = $t408;
$t409 = __loadF64($l7 + 6328);
$l27 = ($l31 - $l4) - $t409;
$l30 = (($l27 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l27))[1]) & 9223372036854775807))) ? (0.0) : $l27) : (0.0);
$t410 = __loadI32($l7 + 6552);
$l10 = $t410;
do {
do {
do {
do {
$t411 = __loadI64($l7 + 2520);
$l9 = $t411;
$t412 = __loadI64($l7 + 2512);
$t413 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t412) === 0);
if ($t413) { break 1; }
$t414 = __loadF64($l7 + 6560);
F1205::run(($l7 + 2232) & 0xFFFFFFFF, $l2, $l13, ($l7 + 2504) & 0xFFFFFFFF, $l15, ($l7 + 6284) & 0xFFFFFFFF, $l14 + $l4, ($l17 + ($l16 + $l29)) * (0.5), $t414, 0.0, $l18);
do {
$t415 = __loadI64($l7 + 2520);
$t416 = ($t415 < 1);
if ($t416) { break 1; }
F61::run(($l7 + 2504) & 0xFFFFFFFF);
} while (false);
$l27 = 8.0;
do {
$l14 = ($l30 - $l14) + (-11.0);
$t417 = ($l14 < (8.0));
if ($t417) { break 1; }
$l9 = \unpack('q', \pack('e', $l14))[1];
$t418 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t418) { break 1; }
$l27 = (($l14 > (8.0))) ? $l14 : (\unpack('e', \pack('q', ($l9 & 4620693217682128896)))[1]);
} while (false);
$t419 = __loadF64($l7 + 2416);
$l14 = $t419;
$t420 = ($l14 > ($l27 + (0.5)));
if ($t420) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 1992) & 0xFFFFFFFF, ($l7 + 2232) & 0xFFFFFFFF, 240);
break 3;
} while (false);
$l20 = 0;
$l22 = 0;
$t421 = ($l9 < 1);
if ($t421) { break 3; }
F61::run(($l7 + 2504) & 0xFFFFFFFF);
$l22 = 0;
$l20 = 0;
break 3;
} while (false);
do {
$t422 = (((int)(($l14 <= ($l27 + (0.01))))) === 0);
if ($t422) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 1992) & 0xFFFFFFFF, ($l7 + 2232) & 0xFFFFFFFF, 240);
break 2;
} while (false);
$t423 = __loadI32($l7 + 2440);
$l22 = $t423;
$t424 = F1363::run($l2, $l22);
$l20 = $t424;
__storeI64($l7 + 6544, 0);
__storeI64($l7 + 6536, 3);
__storeI32($l7 + 6532, 0);
__storeI32($l7 + 6528, $l20);
do {
do {
$t425 = __loadF64($l7 + 2392);
$l4 = $t425;
$t426 = __loadF64($l7 + 2400);
$l15 = $t426;
$t427 = F160::run($l2, $l22, ($l7 + 6528) & 0xFFFFFFFF, $l4, $l15, $l18);
$l5 = $t427;
$t428 = ($l5 >= $l27);
if ($t428) { break 1; }
$t429 = __loadI328U($l7 + 2458);
$t430 = (($t429 & 1) === 0);
if ($t430) { break 2; }
} while (false);
$t431 = __loadF64($l7 + 2376);
$t432 = __loadF64($l7 + 2384);
F1205::run(($l7 + 1992) & 0xFFFFFFFF, $l2, $l22, ($l7 + 6528) & 0xFFFFFFFF, $l4, ($l7 + 2453) & 0xFFFFFFFF, $t431, $t432, $l15, 0.0, $l18);
do {
$t433 = __loadI64($l7 + 6544);
$t434 = ($t433 < 1);
if ($t434) { break 1; }
F61::run(($l7 + 6528) & 0xFFFFFFFF);
} while (false);
F98::run(($l7 + 2232) & 0xFFFFFFFF);
break 2;
} while (false);
F1362::run(($l7 + 6504) & 0xFFFFFFFF, ($l7 + 2280) & 0xFFFFFFFF);
$l14 = 0.0;
$l12 = ((int)(($l15 == (0.0)))) & ((int)((($l18 & 255) !== 1)));
$l9 = 0;
$l8 = 0;
$t435 = __loadI64($l7 + 6512);
$l11 = $t435;
$l20 = 0;
$l28 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t436 = ($l11 === $l9);
if ($t436) { break 1; }
$t437 = __loadI32($l7 + 6504);
$l23 = $t437;
$l25 = ($l23 + $l20) & 0xFFFFFFFF;
$t438 = __loadI32($l25);
$t439 = F1281::run($l2, $l22, $t438, $l4, $l12);
$l14 = $l14 + ($t439 + $l15);
$t440 = (((int)((($l5 + $l14) > $l27))) === 0);
if ($t440) { break 2; }
$t441 = __loadI64($l7 + 6520);
$t442 = (((int)(($t441 === 0))) === 0);
if ($t442) { break 5; }
break 6;
} while (false);
$t443 = __loadI64($l7 + 6520);
$t444 = (((int)(($t443 === 0))) === 0);
if ($t444) { break 3; }
$l9 = $l11;
break 5;
} while (false);
$t445 = __loadI32($l25);
$l25 = $t445;
do {
$t446 = __ltu64($l9, $l28);
if ($t446) { break 1; }
F68::run(($l7 + 416) & 0xFFFFFFFF, $l8, $l9, $l28, 4, 2100440179);
$t447 = __loadI32($l7 + 416);
$l8 = $t447;
$t448 = __loadI64($l7 + 424);
$l28 = $t448;
} while (false);
__storeI32((($l8 + $l20) & 0xFFFFFFFF), $l25);
$l9 = __add64($l9, 1);
$l20 = ($l20 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t449 = __loadI32($l7 + 6504);
$l23 = $t449;
$l9 = $l11;
} while (false);
F70::run($l23);
} while (false);
F1663::run(($l7 + 392) & 0xFFFFFFFF, $l8, $l9);
__storeI32($l7 + 6484, 0);
$t450 = __loadI64($l7 + 408);
$l9 = $t450;
__storeI64($l7 + 6496, $l9);
$t451 = __loadI64($l7 + 400);
$l11 = $t451;
__storeI64($l7 + 6488, $l11);
$t452 = __loadI32($l7 + 392);
$l20 = $t452;
__storeI32($l7 + 6480, $l20);
do {
$t453 = ($l28 === 0);
if ($t453) { break 1; }
F70::run($l8);
} while (false);
do {
$t454 = __loadI64($l7 + 6544);
$l28 = $t454;
$t455 = __loadI64($l7 + 6536);
$l25 = (int)(($l28 < -6917529027641081856));
$l28 = ($l25) ? ((__shru64($l28, 56)) & 31) : $t455;
$t456 = ($l28 === 0);
if ($t456) { break 1; }
$t457 = __loadI32($l7 + 6528);
$l25 = ($l25) ? (($l7 + 6528) & 0xFFFFFFFF) : $t457;
do {
$t458 = ($l20 === 0);
if ($t458) { break 1; }
$t459 = ($l9 < 1);
if ($t459) { break 1; }
$t460 = __ltu64($l9, $l11);
if ($t460) { break 1; }
$t461 = __ltu64((__sub64($l9, $l11)), $l28);
if ($t461) { break 1; }
do {
$l22 = ($l28 & 0xFFFFFFFF);
$t462 = ($l22 === 0);
if ($t462) { break 1; }
__copy($__bloodpdfEngineM, ($l20 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l25, $l22);
} while (false);
__storeI64($l7 + 6488, __add64($l11, $l28));
break 2;
} while (false);
__storeI64($l7 + 6568, $l9);
__storeI64($l7 + 6560, $l11);
__storeI32($l7 + 6556, 0);
__storeI32($l7 + 6552, $l20);
F265::run(($l7 + 368) & 0xFFFFFFFF, (($l7 + 6552) & 0xFFFFFFFF), $l25, $l28, 2100440179);
$t463 = __loadI64($l7 + 384);
$l9 = $t463;
__storeI64($l7 + 6496, $l9);
$t464 = __loadI64($l7 + 376);
__storeI64($l7 + 6488, $t464);
$t465 = __loadI64($l7 + 368);
__storeI64($l7 + 6480, $t465);
} while (false);
do {
$t466 = __loadI64($l7 + 6544);
$t467 = ($t466 < 1);
if ($t467) { break 1; }
F61::run(($l7 + 6528) & 0xFFFFFFFF);
} while (false);
$t468 = __loadI32($l7 + 2440);
$t469 = __loadF64($l7 + 2392);
$t470 = __loadF64($l7 + 2376);
$t471 = __loadF64($l7 + 2384);
$t472 = __loadF64($l7 + 2400);
$t473 = __loadF64($l7 + 2408);
F1205::run(($l7 + 1992) & 0xFFFFFFFF, $l2, $t468, ($l7 + 6480) & 0xFFFFFFFF, $t469, ($l7 + 2453) & 0xFFFFFFFF, $t470, $t471, $t472, $t473, $l18);
do {
$t474 = ($l9 < 1);
if ($t474) { break 1; }
F61::run(($l7 + 6480) & 0xFFFFFFFF);
} while (false);
F98::run(($l7 + 2232) & 0xFFFFFFFF);
} while (false);
$t475 = F242::run(($l1 + 1632) & 0xFFFFFFFF, ($l7 + 1992) & 0xFFFFFFFF);
$l22 = $t475;
F98::run(($l7 + 1992) & 0xFFFFFFFF);
$l20 = 1;
} while (false);
$l27 = ($l21) ? $l36 : (0.0);
$l14 = 4.0;
do {
$l15 = $l30 + (-8.25);
$t476 = ($l15 < (4.0));
if ($t476) { break 1; }
$l9 = \unpack('q', \pack('e', $l15))[1];
$t477 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t477) { break 1; }
$l14 = (($l15 > (4.0))) ? $l15 : (\unpack('e', \pack('q', ($l9 & 4616189618054758400)))[1]);
} while (false);
F68::run(($l7 + 352) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
$t478 = __loadI64($l7 + 360);
$l11 = $t478;
$t479 = __loadI32($l7 + 352);
$l25 = $t479;
$l15 = $l27 * (0.5);
$l4 = $l15 + (-1.5);
__storeF64($l25 + 16, $l4);
__storeF64($l25 + 8, $l14 + (-3.0));
__storeI328($l25, 0);
__storeF64((($l25 + 128) & 0xFFFFFFFF), $l4);
__storeF64((($l25 + 120) & 0xFFFFFFFF), $l14 + (3.0));
__storeI328((($l25 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l25 + 72) & 0xFFFFFFFF), $l15 + (1.5));
__storeF64((($l25 + 64) & 0xFFFFFFFF), $l14);
__storeI328((($l25 + 56) & 0xFFFFFFFF), 1);
F1661::run(($l7 + 1888) & 0xFFFFFFFF, $l1, $l3, $l10, ($l7 + 6288) & 0xFFFFFFFF, ($l7 + 2472) & 0xFFFFFFFF, ($l7 + 6320) & 0xFFFFFFFF, $l31, $l29, $l22, $l20, $l6);
__storeF64($l7 + 1096, $l27);
__storeF64($l7 + 1088, $l30);
$t480 = __loadF64($l7 + 6320);
__storeF64($l7 + 1080, $t480);
$t481 = __loadF64($l7 + 6344);
__storeF64($l7 + 1072, $t481);
$l22 = ($l1 + 2808) & 0xFFFFFFFF;
F253::run(($l7 + 1888) & 0xFFFFFFFF, ($l7 + 1072) & 0xFFFFFFFF, ($l1 + 1880) & 0xFFFFFFFF, $l22);
$t482 = F254::run(($l7 + 1888) & 0xFFFFFFFF, $l22);
$l9 = $t482;
F68::run(($l7 + 336) & 0xFFFFFFFF, 0, 0, 0, 584, 1139211297);
$t483 = __loadI64($l7 + 344);
$l28 = $t483;
$t484 = __loadI32($l7 + 336);
$l20 = $t484;
__storeI64($l20 + 560, 4607182418800017408);
__storeI64($l20 + 552, 4607182418800017408);
__storeI64($l20 + 544, 0);
__storeI64($l20 + 536, 4609434218613702656);
__storeI64($l20 + 512, 0);
__storeI64($l20 + 504, $l11);
__storeI64($l20 + 496, 3);
__storeI32($l20 + 492, 0);
__storeI32($l20 + 488, $l25);
__storeI328($l20 + 408, 0);
__storeI328($l20 + 328, 0);
__storeI328($l20 + 168, 0);
__storeI328($l20 + 8, 0);
__storeI328($l20, 22);
__storeI64($l20 + 520, 0);
__storeI64($l20 + 528, 0);
__storeI32($l20 + 568, 0);
__storeI64($l20 + 574, 4278190080);
__storeI3216($l20 + 572, 256);
$t485 = __loadI64($l1 + 2816);
$l11 = $t485;
$t486 = !__ltu64($l9, $l11);
if ($t486) { break 7; }
$t487 = __loadI32($l1 + 2808);
$l25 = $t487;
do {
$t488 = __loadI64($l1 + 2824);
$t489 = ($t488 !== 0);
if ($t489) { break 1; }
__storeI64($l7 + 6408, 0);
__storeI64($l7 + 6424, 0);
__storeI64($l7 + 6416, $l11);
__storeI32($l7 + 6408, $l25);
F255::run(($l7 + 6408) & 0xFFFFFFFF, $l11, $l11, 1139211297);
$t490 = __loadI32($l7 + 6408);
$l25 = $t490;
__storeI32($l22, $l25);
$t491 = __loadI64($l7 + 6416);
__storeI64($l22 + 8, $t491);
$t492 = __loadI64($l7 + 6424);
__storeI64($l22 + 16, $t492);
} while (false);
$l1 = ($l25 + (__mul32((($l9 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t493 = __loadI32($l1 + 240);
$t494 = __loadI64($l1 + 248);
$t495 = __loadI64($l1 + 256);
F420::run($t493, $t494, $t495);
__storeI64($l1 + 256, $l28);
__storeI64($l1 + 248, 1);
__storeI32($l1 + 244, 0);
__storeI32($l1 + 240, $l20);
__copy($__bloodpdfEngineM, $l0, ($l7 + 1888) & 0xFFFFFFFF, 104);
break 11;
} while (false);
$l14 = 4.5;
$t496 = F1659::run(($l12 + 1320) & 0xFFFFFFFF, $l4, 20.0, 120.0);
$l27 = $t496;
$t497 = F1659::run(($l12 + 1344) & 0xFFFFFFFF, $l5, 4.5, 12.0);
$l15 = $t497;
__storeI64($l7 + 1064, 0);
__storeI64($l7 + 1056, 3);
__storeI32($l7 + 1052, 0);
__storeI32($l7 + 1048, 263278);
F1660::run(($l7 + 544) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1048) & 0xFFFFFFFF);
__storeI64($l7 + 1040, 0);
__storeI64($l7 + 1032, 5);
__storeI32($l7 + 1028, 0);
__storeI32($l7 + 1024, 270031);
$t498 = __loadI64($l7 + 552);
$l9 = $t498;
$t499 = __loadI64($l7 + 544);
$l11 = $t499;
F1660::run(($l7 + 528) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1024) & 0xFFFFFFFF);
$l17 = 0.35;
do {
$t500 = __loadI64($l7 + 528);
$t501 = ($t500 !== 1);
if ($t501) { break 1; }
$t502 = __loadI64($l7 + 536);
$l28 = $t502;
$l5 = 0.001;
do {
$l4 = (($l11 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l9))[1]);
$t503 = ($l4 < (0.001));
if ($t503) { break 1; }
$l9 = \unpack('q', \pack('e', $l4))[1];
$t504 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t504) { break 1; }
$l5 = (($l4 > (0.001))) ? $l4 : (\unpack('e', \pack('q', ($l9 & 4562254508917369340)))[1]);
} while (false);
$l4 = __fdiv((\unpack('e', \pack('q', $l28))[1]), $l5);
$l17 = (($l4 < (0.0))) ? (0.0) : ((($l4 > (1.0))) ? (1.0) : $l4);
} while (false);
do {
$l9 = \unpack('q', \pack('e', $l15))[1];
$t505 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t505) { break 1; }
$l14 = $l15;
$t506 = ($l15 < (4.5));
if ($t506) { break 1; }
$l14 = (($l15 > (4.5))) ? (4.5) : (\unpack('e', \pack('q', ($l9 | 4616752568008179712)))[1]);
} while (false);
__storeF64($l7 + 1880, $l14);
__storeF64($l7 + 1872, $l27);
__storeI64($l7 + 1856, 0);
__storeI64($l7 + 1832, 0);
__storeI64($l7 + 1840, 0);
__storeI64($l7 + 1848, 0);
$l4 = ($l15 - $l14) + (-1.5);
$l5 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
__storeF64($l7 + 1864, $l5);
$l16 = $l14 * (0.5);
F1656::run(($l7 + 1832) & 0xFFFFFFFF, 0.0, $l5, $l27, $l14, $l16, 4293914607);
F1664::run(($l7 + 1832) & 0xFFFFFFFF, ($l7 + 1856) & 0xFFFFFFFF, $l16, (\floor(((($l27 * (1.3333333333333333)) * $l17) + (1.0E-9)))) * (0.75), $l22);
$l29 = 1.0;
$l4 = 1.0;
do {
$l17 = $l27 + (-0.75);
$t507 = ($l17 < (1.0));
if ($t507) { break 1; }
$l4 = 1.0;
$l9 = \unpack('q', \pack('e', $l17))[1];
$t508 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t508) { break 1; }
$l4 = (($l17 > (1.0))) ? $l17 : (\unpack('e', \pack('q', ($l9 & 4607182418800017408)))[1]);
} while (false);
$l5 = $l5 + (0.375);
do {
$l14 = $l14 + (-0.75);
$t509 = ($l14 < (1.0));
if ($t509) { break 1; }
$l9 = \unpack('q', \pack('e', $l14))[1];
$t510 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t510) { break 1; }
$l29 = (($l14 > (1.0))) ? $l14 : (\unpack('e', \pack('q', ($l9 & 4607182418800017408)))[1]);
} while (false);
$l14 = $l16 + (-0.375);
F1657::run(($l7 + 1832) & 0xFFFFFFFF, 0.375, $l5, $l4, $l29, (($l14 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l14))[1]) & 9223372036854775807))) ? (0.0) : $l14) : (0.0), 2155247222);
F1658::run($l0, $l1, $l3, $l10, ($l7 + 6288) & 0xFFFFFFFF, $l27, $l15, ($l7 + 1832) & 0xFFFFFFFF, $l6);
break 10;
} while (false);
$t511 = F1659::run(($l12 + 1320) & 0xFFFFFFFF, $l4, 20.0, 100.0);
$l27 = $t511;
$t512 = F1659::run(($l12 + 1344) & 0xFFFFFFFF, $l5, 4.5, 12.0);
$l15 = $t512;
__storeI64($l7 + 1016, 0);
__storeI64($l7 + 1008, 3);
__storeI32($l7 + 1004, 0);
__storeI32($l7 + 1000, 267378);
F1660::run(($l7 + 80) & 0xFFFFFFFF, $l8, $l3, ($l7 + 1000) & 0xFFFFFFFF);
__storeI64($l7 + 992, 0);
__storeI64($l7 + 984, 3);
__storeI32($l7 + 980, 0);
__storeI32($l7 + 976, 263278);
$t513 = __loadF64($l7 + 88);
$l14 = $t513;
$t514 = __loadI64($l7 + 80);
$l9 = $t514;
F1660::run(($l7 + 64) & 0xFFFFFFFF, $l8, $l3, ($l7 + 976) & 0xFFFFFFFF);
__storeI64($l7 + 968, 0);
__storeI64($l7 + 960, 5);
__storeI32($l7 + 956, 0);
__storeI32($l7 + 952, 270031);
$t515 = __loadF64($l7 + 72);
$l4 = $t515;
$t516 = __loadI64($l7 + 64);
$l11 = $t516;
F1660::run(($l7 + 48) & 0xFFFFFFFF, $l8, $l3, ($l7 + 952) & 0xFFFFFFFF);
$l17 = 0.0;
$l14 = (($l9 === 0)) ? (0.0) : $l14;
$t517 = __loadF64($l7 + 56);
$t518 = __loadI64($l7 + 48);
$l4 = (($l11 === 0)) ? (1.0) : $l4;
$t519 = F55::run($l14, $l4);
$t520 = F620::run((($t518 === 0)) ? $l14 : $t517, $l14, $t519);
$l5 = $t520;
do {
$t521 = (((int)(($l4 > $l14))) === 0);
if ($t521) { break 1; }
$l16 = __fdiv(($l5 - $l14), ($l4 - $l14));
$l17 = (($l16 < (0.0))) ? (0.0) : ((($l16 > (1.0))) ? (1.0) : $l16);
} while (false);
__storeI64($l7 + 944, 0);
__storeI64($l7 + 936, 3);
__storeI32($l7 + 932, 0);
__storeI32($l7 + 928, 263326);
F1660::run(($l7 + 32) & 0xFFFFFFFF, $l8, $l3, ($l7 + 928) & 0xFFFFFFFF);
__storeI64($l7 + 920, 0);
__storeI64($l7 + 912, 4);
__storeI32($l7 + 908, 0);
__storeI32($l7 + 904, 269176);
$t522 = __loadF64($l7 + 40);
$l16 = $t522;
$t523 = __loadI64($l7 + 32);
$l9 = $t523;
F1660::run(($l7 + 16) & 0xFFFFFFFF, $l8, $l3, ($l7 + 904) & 0xFFFFFFFF);
__storeI64($l7 + 896, 0);
__storeI64($l7 + 888, 7);
__storeI32($l7 + 884, 0);
__storeI32($l7 + 880, 267711);
$t524 = __loadF64($l7 + 24);
$l29 = $t524;
$t525 = __loadI64($l7 + 16);
$l11 = $t525;
F1660::run($l7, $l8, $l3, ($l7 + 880) & 0xFFFFFFFF);
$l4 = (($l11 === 0)) ? $l4 : $l29;
$l25 = (int)(($l5 > $l4));
$l14 = (($l9 === 0)) ? $l14 : $l16;
$l22 = (int)(($l5 < $l14));
$l20 = ($l22) ? 4278237695 : (($l25) ? 4278237695 : 4279270416);
do {
$t526 = __loadI64($l7);
$t527 = ($t526 !== 1);
if ($t527) { break 1; }
$t528 = __loadI64($l7 + 8);
$l5 = \unpack('e', \pack('q', $t528))[1];
$l20 = (($l14 >= $l5)) ? (($l25) ? 4278270936 : $l20) : $l20;
$l20 = ($l22) ? ((($l4 <= $l5)) ? 4278270936 : $l20) : $l20;
} while (false);
$l14 = 4.5;
do {
$l9 = \unpack('q', \pack('e', $l15))[1];
$t529 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t529) { break 1; }
$l14 = $l15;
$t530 = ($l15 < (4.5));
if ($t530) { break 1; }
$l14 = (($l15 > (4.5))) ? (4.5) : (\unpack('e', \pack('q', ($l9 | 4616752568008179712)))[1]);
} while (false);
__storeI64($l7 + 1824, 0);
__storeI64($l7 + 1816, 0);
__storeI64($l7 + 1808, 0);
$l4 = ($l15 - $l14) + (-0.75);
$l5 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$l30 = $l14 * (0.5);
F1656::run(($l7 + 1808) & 0xFFFFFFFF, 0.0, $l5, $l27, $l14, $l30, 4293914607);
$l29 = 1.0;
$l4 = 1.0;
do {
$l16 = $l27 + (-0.75);
$t531 = ($l16 < (1.0));
if ($t531) { break 1; }
$l4 = 1.0;
$l9 = \unpack('q', \pack('e', $l16))[1];
$t532 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t532) { break 1; }
$l4 = (($l16 > (1.0))) ? $l16 : (\unpack('e', \pack('q', ($l9 & 4607182418800017408)))[1]);
} while (false);
$l31 = $l5 + (0.375);
do {
$l16 = $l14 + (-0.75);
$t533 = ($l16 < (1.0));
if ($t533) { break 1; }
$l9 = \unpack('q', \pack('e', $l16))[1];
$t534 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t534) { break 1; }
$l29 = (($l16 > (1.0))) ? $l16 : (\unpack('e', \pack('q', ($l9 & 4607182418800017408)))[1]);
} while (false);
$l16 = $l30 + (-0.375);
F1657::run(($l7 + 1808) & 0xFFFFFFFF, 0.375, $l31, $l4, $l29, (($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0), 4285953654);
$l4 = ($l27 * (1.3333333333333333)) + (-2.0);
$l16 = (\floor((($l17 * ((($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0))) + (0.5)))) * (0.75);
$l4 = 1.0;
do {
$l14 = $l14 + (-1.5);
$t535 = ($l14 < (1.0));
if ($t535) { break 1; }
$l9 = \unpack('q', \pack('e', $l14))[1];
$t536 = __ltu64(9218868437227405312, ($l9 & 9223372036854775807));
if ($t536) { break 1; }
$l4 = (($l14 > (1.0))) ? $l14 : (\unpack('e', \pack('q', ($l9 & 4607182418800017408)))[1]);
} while (false);
__storeI64($l7 + 848, 4604930618986332160);
__storeF64($l7 + 856, $l5 + (0.75));
$l14 = $l27 + (-1.5);
__storeF64($l7 + 864, (($l14 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l14))[1]) & 9223372036854775807))) ? (0.0) : $l14) : (0.0));
__storeF64($l7 + 872, $l4);
F1664::run(($l7 + 1808) & 0xFFFFFFFF, ($l7 + 848) & 0xFFFFFFFF, $l4 * (0.5), $l16, $l20);
F1658::run($l0, $l1, $l3, $l10, ($l7 + 6288) & 0xFFFFFFFF, $l27, $l15, ($l7 + 1808) & 0xFFFFFFFF, $l6);
break 9;
} while (false);
F41::run(569605648, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(569605648, 1319);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(569605648, 1367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(569605648, 1687);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(569605648, 1985);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l20 = ($l7 + 2840) & 0xFFFFFFFF;
$t537 = ($l9 < 1);
if ($t537) { break 2; }
$l25 = ($l7 + 2816) & 0xFFFFFFFF;
} while (false);
F61::run($l25);
} while (false);
__storeI32($l7 + 2788, $l21);
$t538 = __loadI64($l20 + 16);
$l9 = $t538;
__storeI64($l7 + 2808, $l9);
$t539 = __loadI64($l20 + 8);
$l11 = $t539;
__storeI64($l7 + 2800, $l11);
$t540 = __loadI64($l20);
__storeI64($l7 + 2792, $t540);
$t541 = __loadI32($l1 + 1848);
$l23 = $t541;
do {
do {
$t542 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l11) === 0);
if ($t542) { break 1; }
$l5 = 10.0;
do {
$t543 = __loadF64($l7 + 6344);
$l29 = $t543;
$t544 = __loadF64($l7 + 6328);
$l27 = ((($l31 - $l14) - $l27) - $l29) - $t544;
$t545 = ($l27 < (10.0));
if ($t545) { break 1; }
$l11 = \unpack('q', \pack('e', $l27))[1];
$t546 = __ltu64(9218868437227405312, ($l11 & 9223372036854775807));
if ($t546) { break 1; }
$l5 = (($l27 > (10.0))) ? $l27 : (\unpack('e', \pack('q', ($l11 & 4621819117588971520)))[1]);
} while (false);
F1665::run(($l7 + 6552) & 0xFFFFFFFF, $l2, $l13, ($l7 + 2792) & 0xFFFFFFFF, $l15, $l5, ($l7 + 2864) & 0xFFFFFFFF);
do {
$t547 = ($l9 < 1);
if ($t547) { break 1; }
F61::run(($l7 + 2792) & 0xFFFFFFFF);
} while (false);
$l22 = ($l1 + 1632) & 0xFFFFFFFF;
$l29 = $l14 + $l29;
F918::run(($l7 + 2864) & 0xFFFFFFFF);
$t548 = __loadF64($l7 + 6320);
$l14 = $l30 + $t548;
$t549 = __loadF64($l7 + 6336);
$l5 = ($l36 - $t549) + (1.0);
$t550 = __loadI64($l7 + 6568);
$l28 = $t550;
$t551 = __loadI64($l7 + 6560);
$l11 = $t551;
$l8 = ($l11 & 0xFFFFFFFF);
$l9 = 0;
$t552 = __loadI32($l7 + 6552);
$l21 = $t552;
$l20 = $l21;
$l25 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t553 = ($l11 === $l9);
if ($t553) { break 2; }
do {
$l27 = $l17 + $l14;
$t554 = (((int)(($l27 > $l5))) === 0);
if ($t554) { break 1; }
F1666::run($l21, $l11, $l28);
$l8 = $l25;
break 6;
} while (false);
$t555 = F243::run($l2, $l22, $l13, $l20, $l15, ($l7 + 2788) & 0xFFFFFFFF, $l29, $l16 + $l14, $l4, 0.0, 1, $l18, 0);
$t556 = ($l9 === 65535);
if ($t556) { break 3; }
$l9 = __add64($l9, 1);
$l20 = ($l20 + 48) & 0xFFFFFFFF;
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$l14 = $l27;
continue 1;
}
} while (false);
F1666::run($l21, $l11, $l28);
break 3;
} while (false);
F38::run(569605648, 1266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t557 = ($l9 < 1);
if ($t557) { break 1; }
F61::run(($l7 + 2792) & 0xFFFFFFFF);
} while (false);
F918::run(($l7 + 2864) & 0xFFFFFFFF);
$l8 = 0;
} while (false);
F1661::run($l0, $l1, $l3, $l12, ($l7 + 6288) & 0xFFFFFFFF, ($l7 + 5800) & 0xFFFFFFFF, ($l7 + 6320) & 0xFFFFFFFF, $l31, $l36, $l23, $l8, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 6576) & 0xFFFFFFFF;
}
}
