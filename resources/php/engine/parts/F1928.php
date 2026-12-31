<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1928 {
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
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 12304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__fill($__bloodpdfEngineM, ($l6 + 3296) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l6 + 3240) & 0xFFFFFFFF, 0, 56);
$t0 = __loadI64($l0 + 3008);
$l7 = $t0;
$l8 = ($l7 & 0xFFFFFFFF);
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t1 = __loadI32($l0 + 3000);
$l10 = $t1;
$l11 = ((((($l8 << (5 & 31)) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l12 = $l7;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l12 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = __loadI64((($l11 + 16) & 0xFFFFFFFF));
$l13 = $t3;
$t4 = __loadI64((($l11 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
$t5 = ((($l14) ? ((__shru64($l13, 56)) & 31) : $t4) !== 8);
if ($t5) { break 1; }
$t6 = __loadI32($l11);
$t7 = __loadI64((($l14) ? $l11 : $t6));
$t8 = ($t7 === 7310590615319703398);
if ($t8) { break 2; }
} while (false);
$l12 = __add64($l12, -1);
$l11 = ($l11 + 4294967264) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t9 = __loadI32($l11 + 24);
$l11 = $t9;
$l14 = ($l11 + 1) & 0xFFFFFFFF;
$t10 = (__s32($l14) < __s32($l11));
if ($t10) { break 4; }
do {
$t11 = __loadI64($l0 + 3016);
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l6 + 12280, 0);
__storeI64($l6 + 12296, 0);
__storeI64($l6 + 12288, $l7);
__storeI32($l6 + 12280, $l10);
F1215::run(($l6 + 12280) & 0xFFFFFFFF, $l7, $l7, 3114795723);
$t13 = __loadI32($l6 + 12280);
$l10 = $t13;
__storeI32($l0 + 3000, $l10);
$t14 = __loadI64($l6 + 12288);
__storeI64($l0 + 3008, $t14);
$t15 = __loadI64($l6 + 12296);
__storeI64($l0 + 3016, $t15);
} while (false);
$l11 = ($l9 << (5 & 31)) & 0xFFFFFFFF;
__storeI32((($l10 + $l11) & 0xFFFFFFFF) + 24, $l14);
$t16 = __loadI32((($l10 + $l11) & 0xFFFFFFFF) + 24);
$l11 = $t16;
$l15 = ((__s32($l11) > __s32(1))) ? $l11 : 1;
break 2;
} while (false);
$t17 = __loadI32($l0 + 3268);
$l15 = ($t17 + 1) & 0xFFFFFFFF;
$t18 = ($l15 === 0);
if ($t18) { break 2; }
__storeI32($l0 + 3268, $l15);
do {
$t19 = __loadI64($l0 + 3016);
$l12 = $t19;
$t20 = __ltu64($l7, $l12);
if ($t20) { break 1; }
F180::run(($l6 + 128) & 0xFFFFFFFF, $l10, $l7, $l12, 32, 3114795723);
$t21 = __loadI32($l6 + 128);
$l10 = $t21;
$t22 = __loadI64($l6 + 136);
$l12 = $t22;
__storeI64($l0 + 3000, 0);
__storeI64($l0 + 3016, $l12);
__storeI32($l0 + 3000, $l10);
} while (false);
__storeI64($l0 + 3008, __add64($l7, 1));
$l11 = ($l10 + (($l8 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l11 + 28, 0);
__storeI32($l11 + 24, $l15);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 8);
__storeI32($l11 + 4, 0);
__storeI32($l11, 270162);
} while (false);
do {
$t23 = __loadI64($l0 + 264);
$t24 = !__ltu64($l3, $t23);
if ($t24) { break 1; }
$t25 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l6 + 9224) & 0xFFFFFFFF, ($t25 + (__mul32($l3, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l6 + 9224) & 0xFFFFFFFF);
$t26 = __loadI328U($l6 + 12154);
$l16 = $t26;
$t27 = __loadI328U($l6 + 12153);
$l17 = $t27;
F582::run(($l6 + 112) & 0xFFFFFFFF, ($l0 + 952) & 0xFFFFFFFF, $l2);
F582::run(($l6 + 96) & 0xFFFFFFFF, ($l0 + 1080) & 0xFFFFFFFF, $l2);
do {
$t28 = __loadI64($l0 + 264);
$t29 = __loadI64($l6 + 112);
$l12 = $t29;
$l11 = ((($l12 & 255) === 0)) ? $l4 : (((__shru64($l12, 32)) & 0xFFFFFFFF));
$t30 = !__ltu64($l11, $t28);
if ($t30) { break 1; }
$t31 = __loadI64($l6 + 96);
$l12 = $t31;
$t32 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l6 + 6288) & 0xFFFFFFFF, ($t32 + (__mul32($l11, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l6 + 6288) & 0xFFFFFFFF);
do {
$t33 = __loadI64($l0 + 264);
$l18 = ((($l12 & 255) === 0)) ? $l3 : (((__shru64($l12, 32)) & 0xFFFFFFFF));
$t34 = !__ltu64($l18, $t33);
if ($t34) { break 1; }
$t35 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l6 + 3352) & 0xFFFFFFFF, ($t35 + (__mul32($l18, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l6 + 3352) & 0xFFFFFFFF);
$t36 = __loadI32($l6 + 8328);
$t37 = __loadI64($l6 + 8336);
$l12 = $t37;
F1929::run(($l6 + 3296) & 0xFFFFFFFF, $l0, (($l12 === 0)) ? 437376 : $t36, $l12, $l2);
F918::run(($l6 + 6288) & 0xFFFFFFFF);
$t38 = __loadI328U($l6 + 3297);
$l19 = $t38;
$t39 = __loadI328U($l6 + 3296);
$l20 = $t39;
$t40 = __loadI32($l6 + 5392);
$t41 = __loadI64($l6 + 5400);
$l12 = $t41;
F1929::run(($l6 + 3240) & 0xFFFFFFFF, $l0, (($l12 === 0)) ? 437376 : $t40, $l12, $l2);
F918::run(($l6 + 3352) & 0xFFFFFFFF);
__storeI64($l6 + 144, 0);
__storeI64($l6 + 152, 0);
__storeI64($l6 + 160, 0);
__storeI64($l6 + 168, 0);
__storeI64($l6 + 176, 0);
__storeI64($l6 + 184, 0);
__storeI64($l6 + 192, 0);
$l9 = ((($l6 + 3240) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l14 = ((($l6 + 3240) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l8 = ((($l6 + 3296) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = ((($l6 + 3296) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t42 = __loadI32($l0 + 3120);
$l11 = $t42;
$t43 = __loadI64($l0 + 3128);
$l21 = $t43;
$l4 = ($l21 & 0xFFFFFFFF);
$t44 = __loadI328U($l6 + 3241);
$l22 = $t44;
$t45 = __loadI328U($l6 + 3240);
$l23 = $t45;
do {
$t46 = __loadI64($l0 + 3136);
$l12 = $t46;
$t47 = __ltu64($l21, $l12);
if ($t47) { break 1; }
F180::run(($l6 + 80) & 0xFFFFFFFF, $l11, $l21, $l12, 224, 2081889827);
$t48 = __loadI32($l6 + 80);
$l11 = $t48;
$t49 = __loadI64($l6 + 88);
$l12 = $t49;
__storeI64($l0 + 3120, 0);
__storeI64($l0 + 3136, $l12);
__storeI32($l0 + 3120, $l11);
} while (false);
$l11 = ($l11 + (__mul32($l4, 224))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l11, ($l6 + 144) & 0xFFFFFFFF, 56);
__storeI64($l11 + 96, 0);
__storeI64($l11 + 88, -4294967296);
__storeI32($l11 + 84, $l3);
__storeI32($l11 + 80, 0);
__storeI64($l11 + 72, -4167731427214848790);
__storeI64($l11 + 64, 0);
__storeI64($l11 + 56, -4167731427214848790);
$t50 = __loadI64($l10);
__storeI64($l11 + 104, $t50);
$t51 = __loadI64($l10 + 8);
__storeI64($l11 + 112, $t51);
$t52 = __loadI64($l10 + 16);
__storeI64($l11 + 120, $t52);
$t53 = __loadI64($l8);
__storeI64($l11 + 128, $t53);
$t54 = __loadI64($l8 + 8);
__storeI64($l11 + 136, $t54);
$t55 = __loadI64($l8 + 16);
__storeI64($l11 + 144, $t55);
__storeI32($l11 + 200, $l4);
__storeI32($l11 + 204, $l15);
__storeI328($l11 + 221, $l23);
__storeI328($l11 + 220, $l20);
__storeI328($l11 + 219, $l22);
__storeI328($l11 + 218, $l19);
__storeI328($l11 + 217, $l16);
__storeI328($l11 + 216, $l17);
__storeI64($l11 + 208, -1);
$t56 = __loadI64($l9);
__storeI64($l11 + 176, $t56);
$t57 = __loadI64($l14 + 16);
__storeI64($l11 + 168, $t57);
$t58 = __loadI64($l14 + 8);
__storeI64($l11 + 160, $t58);
$t59 = __loadI64($l14);
__storeI64($l11 + 152, $t59);
$t60 = __loadI64($l9 + 8);
__storeI64($l11 + 184, $t60);
$t61 = __loadI64($l9 + 16);
__storeI64($l11 + 192, $t61);
__storeI64($l0 + 3128, __add64($l21, 1));
__copy($__bloodpdfEngineM, ($l6 + 304) & 0xFFFFFFFF, ($l6 + 9224) & 0xFFFFFFFF, 2936);
F167::run(($l6 + 304) & 0xFFFFFFFF);
F918::run(($l6 + 9224) & 0xFFFFFFFF);
__storeI328($l6 + 3205, 0);
__storeI328($l6 + 3232, 0);
do {
$t62 = __loadI328U($l6 + 3155);
$t63 = ($t62 !== 2);
if ($t63) { break 1; }
__storeI328($l6 + 3155, 0);
} while (false);
$t64 = F168::run($l0, ($l6 + 304) & 0xFFFFFFFF);
$l9 = $t64;
do {
$t65 = __loadI64($l0 + 1344);
$l12 = $t65;
$l24 = $l2;
$t66 = !__ltu64($l24, $l12);
if ($t66) { break 1; }
$t67 = __loadI32($l0 + 1336);
$l11 = $t67;
do {
$t68 = __loadI64($l0 + 1352);
$t69 = ($t68 !== 0);
if ($t69) { break 1; }
__storeI64($l6 + 12208, 0);
__storeI64($l6 + 12224, 0);
__storeI64($l6 + 12216, $l12);
__storeI32($l6 + 12208, $l11);
F169::run(($l6 + 12208) & 0xFFFFFFFF, $l12, $l12, 2081889827);
$t70 = __loadI32($l6 + 12208);
$l11 = $t70;
__storeI32($l0 + 1336, $l11);
$t71 = __loadI64($l6 + 12216);
__storeI64($l0 + 1344, $t71);
$t72 = __loadI64($l6 + 12224);
__storeI64($l0 + 1352, $t72);
} while (false);
__storeI32((($l11 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l11 = 4294967295;
do {
$t73 = __loadI64($l0 + 1512);
$l13 = $t73;
$t74 = !__ltu64($l24, $l13);
if ($t74) { break 1; }
$t75 = __loadI32($l0 + 1504);
$t76 = __loadI32((($t75 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4);
$l11 = $t76;
} while (false);
$l8 = ($l0 + 1360) & 0xFFFFFFFF;
$l10 = 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t77 = ($l11 === 4294967295);
if ($t77) { break 1; }
$l12 = $l11;
$t78 = !__ltu64($l12, $l13);
if ($t78) { break 5; }
do {
do {
$t79 = __loadI32($l0 + 1504);
$l14 = __mul32($l11, 28);
$t80 = __loadI328U((($t79 + $l14) & 0xFFFFFFFF) + 26);
$t81 = ($t80 + 4294967295) & 0xFFFFFFFF;
if ($t81 === 0) { break 2; } elseif ($t81 === 1) { break 1; } else { break 13; }
} while (false);
F1225::run(($l6 + 32) & 0xFFFFFFFF, $l8, $l11);
$t82 = __loadI64($l6 + 48);
__storeI64($l6 + 12296, $t82);
$t83 = __loadI64($l6 + 40);
__storeI64($l6 + 12288, $t83);
$t84 = __loadI64($l6 + 32);
__storeI64($l6 + 12280, $t84);
F59::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 12280) & 0xFFFFFFFF);
$t85 = __loadI64($l6 + 24);
$l13 = $t85;
__storeI64($l6 + 12272, $l13);
$t86 = __loadI64($l6 + 16);
$l7 = $t86;
__storeI64($l6 + 12264, $l7);
$t87 = __loadI64($l6 + 8);
__storeI64($l6 + 12256, $t87);
do {
$t88 = __loadI64($l6 + 12296);
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F61::run(($l6 + 12280) & 0xFFFFFFFF);
} while (false);
$l7 = (($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l7;
do {
$t90 = ($l13 < 1);
if ($t90) { break 1; }
F61::run(($l6 + 12256) & 0xFFFFFFFF);
} while (false);
$t91 = ($l7 === 0);
if ($t91) { break 12; }
break 4;
} while (false);
F189::run(($l6 + 56) & 0xFFFFFFFF, $l8, $l11);
$t92 = __loadI64($l6 + 72);
$l13 = $t92;
__storeI64($l6 + 12248, $l13);
$t93 = __loadI64($l6 + 64);
__storeI64($l6 + 12240, $t93);
$t94 = __loadI64($l6 + 56);
__storeI64($l6 + 12232, $t94);
$t95 = F980::run(($l6 + 12232) & 0xFFFFFFFF);
$l9 = $t95;
do {
$t96 = ($l13 < 1);
if ($t96) { break 1; }
F61::run(($l6 + 12232) & 0xFFFFFFFF);
} while (false);
$t97 = $l9 & 1;
if ($t97) { break 11; }
$l9 = 0;
do {
$t98 = __loadI64($l0 + 1344);
$t99 = !__ltu64($l12, $t98);
if ($t99) { break 1; }
$t100 = __loadI32($l0 + 1336);
$t101 = __loadI32((($t100 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t101;
} while (false);
$t102 = __loadI64($l0 + 264);
$t103 = !__ltu64($l9, $t102);
if ($t103) { break 6; }
do {
$t104 = __loadI32($l0 + 256);
$t105 = __loadI328U((($t104 + (__mul32($l9, 2936))) & 0xFFFFFFFF) + 2851);
$l9 = $t105;
$t106 = ($l9 + 4294967278) & 0xFFFFFFFF;
if ($t106 === 0) { break 11; } elseif ($t106 === 1) { break 4; } elseif ($t106 === 2) { break 1; } else { break 3; }
} while (false);
$l11 = 4294967295;
$t107 = __loadI64($l0 + 1512);
$l13 = $t107;
$t108 = !__ltu64($l12, $l13);
if ($t108) { continue 12; }
$t109 = __loadI32($l0 + 1504);
$t110 = __loadI32((($t109 + $l14) & 0xFFFFFFFF) + 8);
$l11 = $t110;
continue 12;
} while (false);
$l11 = (($l10 === 4294967295)) ? $l2 : $l10;
break 3;
} while (false);
$t111 = ($l9 < 2);
if ($t111) { break 8; }
} while (false);
$l11 = $l2;
} while (false);
$t112 = __loadI32($l0 + 3272);
$l9 = $t112;
__storeI32($l0 + 3272, $l11);
$t113 = __loadI32($l0 + 3276);
$l14 = $t113;
__storeI32($l0 + 3276, $l2);
$t114 = __loadI32($l0 + 3280);
$l8 = $t114;
__storeI32($l0 + 3280, $l18);
$t115 = __loadI32($l0 + 3284);
$l10 = $t115;
__storeI32($l0 + 3284, $l4);
$t116 = __loadI328U($l0 + 3294);
$l15 = $t116;
__storeI328($l0 + 3294, 1);
$l25 = 1.0;
$l26 = 1.0;
do {
$t117 = __loadF64($l0 + 2792);
$t118 = __loadF64($l0 + 3208);
$l27 = $t117 - $t118;
$t119 = ($l27 < (1.0));
if ($t119) { break 1; }
$l26 = 1.0;
$l12 = \unpack('q', \pack('e', $l27))[1];
$t120 = __ltu64(9218868437227405312, ($l12 & 9223372036854775807));
if ($t120) { break 1; }
$l26 = (($l27 > (1.0))) ? $l27 : (\unpack('e', \pack('q', ($l12 & 4607182418800017408)))[1]);
} while (false);
do {
$t121 = __loadF64($l0 + 2800);
$l27 = $t121;
$t122 = ($l27 < (1.0));
if ($t122) { break 1; }
$l12 = \unpack('q', \pack('e', $l27))[1];
$t123 = __ltu64(9218868437227405312, ($l12 & 9223372036854775807));
if ($t123) { break 1; }
$l25 = (($l27 > (1.0))) ? $l27 : (\unpack('e', \pack('q', ($l12 & 4607182418800017408)))[1]);
} while (false);
F170::run(($l6 + 200) & 0xFFFFFFFF, $l0, $l1, $l2, $l26, $l25, $l5, 0, 0.0);
$t124 = __loadF64($l6 + 208);
$l26 = $t124;
do {
do {
$t125 = __loadF64($l6 + 200);
$l27 = $t125;
$t126 = ((\abs($l27)) > (0.001));
if ($t126) { break 1; }
$t127 = (((int)(((\abs($l26)) > (0.001)))) === 0);
if ($t127) { break 2; }
} while (false);
F171::run($l0, ($l6 + 200) & 0xFFFFFFFF, -$l27, -$l26);
} while (false);
do {
$t128 = (($l17 & 255) === 0);
if ($t128) { break 1; }
$l17 = ($l0 + 1880) & 0xFFFFFFFF;
$t129 = __loadI32($l0 + 2808);
$t130 = __loadI64($l0 + 2816);
$l12 = $t130;
$t131 = F1930::run(($l6 + 200) & 0xFFFFFFFF, $l17, (($l12 === 0)) ? 437376 : $t129, $l12, 0);
$l26 = $t131;
$t132 = (((int)(($l26 > (0.0)))) === 0);
if ($t132) { break 1; }
$t133 = __loadI64($l0 + 2016);
$t134 = __loadI32($l6 + 288);
$l11 = $t134;
$t135 = !__ltu64($l11, $t133);
if ($t135) { break 4; }
$t136 = __loadI32($l0 + 2008);
$l11 = ($t136 + (__mul32($l11, 96))) & 0xFFFFFFFF;
$t137 = __loadF64($l11 + 72);
$t138 = __loadF64($l11 + 40);
$t139 = __loadF64($l11 + 56);
$l27 = $t139;
$t140 = __loadF64($l11 + 88);
$l25 = $t140;
$l26 = $t137 + (($t138 + ($l26 + $l27)) + $l25);
$t141 = __loadF64($l6 + 216);
$t142 = (((int)(($l26 < $t141))) === 0);
if ($t142) { break 1; }
$t143 = __loadF64($l6 + 200);
$l28 = $t143;
do {
$t144 = __loadI32($l0 + 2808);
$t145 = __loadI64($l0 + 2816);
$l12 = $t145;
$t146 = F173::run(($l6 + 200) & 0xFFFFFFFF, $l17, ($l0 + 1632) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $t144, $l12, 0);
$l29 = $t146;
$t147 = (((int)(($l29 < (1000000000000000.0)))) === 0);
if ($t147) { break 1; }
$l27 = $l27 + ($l25 + $l28);
$t148 = (((int)(($l29 > ($l27 + (0.01))))) === 0);
if ($t148) { break 1; }
F174::run($l0, ($l6 + 200) & 0xFFFFFFFF, $l27 - $l29);
} while (false);
__storeF64($l6 + 216, $l26);
} while (false);
$t149 = __loadI64($l0 + 1344);
$l12 = $t149;
$t150 = !__ltu64($l24, $l12);
if ($t150) { break 4; }
$t151 = __loadI32($l0 + 1336);
$l11 = $t151;
do {
$t152 = __loadI64($l0 + 1352);
$t153 = ($t152 !== 0);
if ($t153) { break 1; }
__storeI64($l6 + 12184, 0);
__storeI64($l6 + 12200, 0);
__storeI64($l6 + 12192, $l12);
__storeI32($l6 + 12184, $l11);
F169::run(($l6 + 12184) & 0xFFFFFFFF, $l12, $l12, 2081889827);
$t154 = __loadI32($l6 + 12184);
$l11 = $t154;
__storeI32($l0 + 1336, $l11);
$t155 = __loadI64($l6 + 12192);
__storeI64($l0 + 1344, $t155);
$t156 = __loadI64($l6 + 12200);
__storeI64($l0 + 1352, $t156);
} while (false);
__storeI32((($l11 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
__storeI32($l0 + 3284, $l10);
__storeI32($l0 + 3280, $l8);
__storeI32($l0 + 3276, $l14);
__storeI32($l0 + 3272, $l9);
__storeI328($l0 + 3294, $l15);
$t157 = __loadI64($l0 + 3128);
$l12 = $t157;
$t158 = !__ltu64(($l21 & 4294967295), $l12);
if ($t158) { break 5; }
$t159 = __loadI32($l0 + 3120);
$l11 = $t159;
do {
$t160 = __loadI64($l0 + 3136);
$t161 = ($t160 !== 0);
if ($t161) { break 1; }
__storeI64($l6 + 12160, 0);
__storeI64($l6 + 12176, 0);
__storeI64($l6 + 12168, $l12);
__storeI32($l6 + 12160, $l11);
F246::run(($l6 + 12160) & 0xFFFFFFFF, $l12, $l12, 2081889827);
$t162 = __loadI32($l6 + 12160);
$l11 = $t162;
__storeI32($l0 + 3120, $l11);
$t163 = __loadI64($l6 + 12168);
__storeI64($l0 + 3128, $t163);
$t164 = __loadI64($l6 + 12176);
__storeI64($l0 + 3136, $t164);
} while (false);
$l11 = ($l11 + (__mul32($l4, 224))) & 0xFFFFFFFF;
$t165 = __loadI32((($l11 + 32) & 0xFFFFFFFF));
$t166 = __loadI64((($l11 + 40) & 0xFFFFFFFF));
$t167 = __loadI64((($l11 + 48) & 0xFFFFFFFF));
F141::run($t165, $t166, $t167);
__copy($__bloodpdfEngineM, $l11, ($l6 + 200) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 12304) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F41::run(496522081, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(496522081, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1040944913, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1040944913, 329);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1040944913, 356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = (($l10 === 4294967295)) ? $l11 : $l10;
} while (false);
$l11 = 4294967295;
$t168 = __loadI64($l0 + 1512);
$l13 = $t168;
$t169 = !__ltu64($l12, $l13);
if ($t169) { continue 1; }
$t170 = __loadI32($l0 + 1504);
$t171 = __loadI32((($t170 + $l14) & 0xFFFFFFFF) + 8);
$l11 = $t171;
continue 1;
}
} while (false);
F41::run(1040944913, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1040944913, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1040944913, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1040944913, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1557397861, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1557397861, 29);
throw new \RuntimeException('wasm trap: unreachable');
}
}
