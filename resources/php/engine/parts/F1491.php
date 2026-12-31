<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1491 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l12 = ($__bloodpdfEngineG0 - 18320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l0 + 3256);
$l13 = $t0;
$t1 = __loadI64($l2 + 8);
$l14 = $t1;
$l15 = ($l14 & 0xFFFFFFFF);
$l16 = ($l13 + $l15) & 0xFFFFFFFF;
$t2 = ($l16 < $l13);
if ($t2) { break 1; }
do {
$t3 = ($l16 < 128);
if ($t3) { break 1; }
do {
$t4 = __loadI64($l10 + 16);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = __loadI6432U($l10);
F70::run($t6);
} while (false);
do {
$t7 = ($l14 === 0);
if ($t7) { break 1; }
$t8 = __loadI32($l2);
F1500::run(((($t8 + (__mul32($l15, 656))) & 0xFFFFFFFF) + 4294966904) & 0xFFFFFFFF);
break 10;
} while (false);
F1500::run($l11);
break 9;
} while (false);
$l13 = 0;
do {
$t9 = __loadI64($l0 + 1344);
$l17 = $l3;
$t10 = !__ltu64($l17, $t9);
if ($t10) { break 1; }
$t11 = __loadI32($l0 + 1336);
$t12 = __loadI32((($t11 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t12;
} while (false);
do {
$t13 = F1506::run($l0, $l13, $l4, $l5);
$l16 = $t13;
$t14 = ($l16 === $l13);
if ($t14) { break 1; }
$t15 = __loadI64($l0 + 1344);
$l18 = $t15;
$t16 = !__ltu64($l17, $l18);
if ($t16) { break 3; }
$t17 = __loadI32($l0 + 1336);
$l13 = $t17;
do {
$t18 = __loadI64($l0 + 1352);
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l12 + 4032, 0);
__storeI64($l12 + 4048, 0);
__storeI64($l12 + 4040, $l18);
__storeI32($l12 + 4032, $l13);
F169::run(($l12 + 4032) & 0xFFFFFFFF, $l18, $l18, 225951231);
$t20 = __loadI32($l12 + 4032);
$l13 = $t20;
__storeI32($l0 + 1336, $l13);
$t21 = __loadI64($l12 + 4040);
__storeI64($l0 + 1344, $t21);
$t22 = __loadI64($l12 + 4048);
__storeI64($l0 + 1352, $t22);
} while (false);
__storeI32((($l13 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
} while (false);
$t23 = __loadI64($l10 + 8);
$l19 = $t23;
$l16 = ($l0 + 1360) & 0xFFFFFFFF;
F189::run(($l12 + 416) & 0xFFFFFFFF, $l16, $l3);
$t24 = __loadI64($l12 + 432);
$l20 = $t24;
__storeI64($l12 + 5392, $l20);
$t25 = __loadI64($l12 + 424);
$l18 = $t25;
__storeI64($l12 + 5384, $l18);
$t26 = __loadI32($l12 + 420);
__storeI32($l12 + 5380, $t26);
$t27 = __loadI32($l12 + 416);
$l21 = $t27;
__storeI32($l12 + 5376, $l21);
$l13 = 0;
do {
$t28 = __loadI64($l0 + 1344);
$t29 = !__ltu64($l17, $t28);
if ($t29) { break 1; }
$t30 = __loadI32($l0 + 1336);
$t31 = __loadI32((($t30 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t31;
} while (false);
$t32 = __loadI64($l0 + 264);
$t33 = !__ltu64($l13, $t32);
if ($t33) { break 3; }
$t34 = __loadI32($l0 + 256);
$l13 = ($t34 + (__mul32($l13, 2936))) & 0xFFFFFFFF;
F148::run(($l12 + 15360) & 0xFFFFFFFF, $l13, $l4);
F149::run(($l12 + 12424) & 0xFFFFFFFF, $l13);
F150::run(($l12 + 9408) & 0xFFFFFFFF, $l13, $l4);
do {
$l22 = (($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $l18;
$l18 = __add64($l22, -6);
$t35 = __ltu64(2, $l18);
if ($t35) { break 1; }
do {
do {
do {
$t36 = ($l18 & 0xFFFFFFFF);
if ($t36 === 0) { break 2; } elseif ($t36 === 1) { break 4; } elseif ($t36 === 2) { break 1; } else { break 2; }
} while (false);
$t37 = __loadI64(((($l20 < -6917529027641081856)) ? (($l12 + 5376) & 0xFFFFFFFF) : $l21));
$t38 = ($t37 !== 8387236756199926118);
if ($t38) { break 3; }
$t39 = __loadF64($l12 + 12424);
$t40 = ($t39 != (0.0));
if ($t40) { break 3; }
$t41 = __loadF64($l12 + 12432);
$t42 = ($t41 != (0.0));
if ($t42) { break 3; }
$t43 = __loadF64($l12 + 12440);
$t44 = ($t43 != (0.0));
if ($t44) { break 3; }
$t45 = __loadF64($l12 + 12448);
$t46 = ($t45 != (0.0));
if ($t46) { break 3; }
__storeI64($l12 + 12448, 4604930618986332160);
__storeI64($l12 + 12440, 4604930618986332160);
__storeI64($l12 + 12432, 4604930618986332160);
__storeI64($l12 + 12424, 4604930618986332160);
$t47 = __loadF64($l12 + 15360);
$t48 = ($t47 != (0.0));
if ($t48) { break 3; }
$t49 = __loadF64($l12 + 15384);
$t50 = ($t49 != (0.0));
if ($t50) { break 3; }
$l23 = 10.0;
$l24 = 8.0;
break 2;
} while (false);
$t51 = F20::run((($l20 < -6917529027641081856)) ? (($l12 + 5376) & 0xFFFFFFFF) : $l21, 267139, 6);
$t52 = $t51;
if ($t52) { break 2; }
$t53 = __loadI328U((($l13 + 2843) & 0xFFFFFFFF));
$t54 = $t53;
if ($t54) { break 2; }
$t55 = __loadI328U($l13 + 424);
$t56 = $t55;
if ($t56) { break 2; }
$t57 = __loadF64($l12 + 12424);
$t58 = ($t57 != (0.0));
if ($t58) { break 2; }
__storeI64($l12 + 12448, 4604930618986332160);
__storeI64($l12 + 12440, 4604930618986332160);
__storeI64($l12 + 12432, 4604930618986332160);
__storeI64($l12 + 12424, 4604930618986332160);
$t59 = __loadF64($l12 + 15360);
$t60 = ($t59 != (0.0));
if ($t60) { break 2; }
$t61 = __loadF64($l12 + 15384);
$t62 = ($t61 != (0.0));
if ($t62) { break 2; }
$l23 = 8.0;
$l24 = 3.5;
} while (false);
__storeF64($l12 + 15360, $l24);
__storeF64($l12 + 15368, $l23);
__storeF64($l12 + 15376, $l24);
__storeF64($l12 + 15384, $l23);
} while (false);
$t63 = __loadF64($l12 + 12440);
$l25 = $t63;
$t64 = __loadF64($l12 + 12424);
$l23 = $t64;
$t65 = __loadF64($l12 + 15376);
$l26 = $t65;
$t66 = __loadF64($l12 + 15360);
$l24 = $t66;
F1696::run(($l12 + 400) & 0xFFFFFFFF, $l0, $l1, $l3, $l13, ($l12 + 15360) & 0xFFFFFFFF, ($l12 + 12424) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l12 + 9408) & 0xFFFFFFFF);
$l27 = $l25 + ($l23 + ($l24 + $l26));
$t67 = __loadF64($l12 + 408);
$l28 = $t67;
$t68 = __loadF64($l12 + 400);
$l8 = $t68;
do {
do {
$t69 = __loadI328U($l9);
$l29 = $t69;
$t70 = ($l29 !== 1);
if ($t70) { break 1; }
$l30 = 0.0;
$t71 = __loadF64($l9 + 8);
$l31 = $t71 - $l27;
$t72 = ($l31 < (0.0));
if ($t72) { break 2; }
$t73 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l31))[1]) & 9223372036854775807));
if ($t73) { break 2; }
$l30 = (($l31 > (0.0))) ? $l31 : (0.0);
break 2;
} while (false);
F197::run(($l12 + 384) & 0xFFFFFFFF, ($l13 + 1344) & 0xFFFFFFFF, $l5);
do {
$t74 = __loadI64($l12 + 384);
$t75 = ($t74 !== 1);
if ($t75) { break 1; }
$t76 = __loadI328U((($l13 + 2853) & 0xFFFFFFFF));
$t77 = __loadI64($l12 + 392);
$t78 = F1056::run($t76, \unpack('e', \pack('q', $t77))[1], $l24, $l26, $l23, $l25);
$t79 = F1103::run($l13, $t78, $l5, $l24, $l26, $l23, $l25);
$l30 = $t79;
break 2;
} while (false);
$l30 = -1.0;
$t80 = __loadF64($l13 + 2752);
$t81 = (((int)(($t80 > (0.001)))) === 0);
if ($t81) { break 1; }
$t82 = (((int)(($l8 > (0.0)))) === 0);
if ($t82) { break 1; }
$t83 = F1102::run($l13, $l8, ($l12 + 15360) & 0xFFFFFFFF, ($l12 + 12424) & 0xFFFFFFFF);
$t84 = F1103::run($l13, $t83, $l5, $l24, $l26, $l23, $l25);
$l30 = $t84;
} while (false);
$t85 = __loadF64($l13 + 2704);
$l31 = $t85;
$l32 = (($l31 > (0.0))) ? $l31 : (12.0);
do {
do {
$t86 = __loadI32($l13 + 2820);
$l33 = $t86;
$t87 = ($l33 > 1);
if ($t87) { break 1; }
F197::run(($l12 + 368) & 0xFFFFFFFF, ($l13 + 2160) & 0xFFFFFFFF, $l8);
$t88 = __loadI64($l12 + 368);
$t89 = (((int)(($t88 === 0))) === 0);
if ($t89) { break 1; }
$l18 = 1;
$l31 = $l8;
break 2;
} while (false);
F197::run(($l12 + 352) & 0xFFFFFFFF, ($l13 + 2160) & 0xFFFFFFFF, $l8);
$l18 = 1;
do {
do {
do {
do {
do {
$t90 = __loadI64($l12 + 352);
$t91 = ($t90 === 1);
if ($t91) { break 1; }
$l34 = $l33;
$l18 = 0;
break 2;
} while (false);
do {
$t92 = __loadF64($l12 + 360);
$l31 = $t92;
$t93 = (((int)(($l31 > (1.0)))) === 0);
if ($t93) { break 1; }
$l18 = __sat_u64((__fdiv(($l8 + $l32), ($l32 + $l31))));
$l18 = (__ltu64(1, $l18)) ? $l18 : 1;
} while (false);
$l34 = $l33;
$t94 = ($l18 === 0);
if ($t94) { break 1; }
$t95 = ($l33 > 1);
if ($t95) { break 2; }
} while (false);
$l18 = (($l33 > 1)) ? $l34 : ((__ltu64(1, $l18)) ? $l18 : 1);
break 2;
} while (false);
$t96 = !__ltu64($l18, $l34);
if ($t96) { break 2; }
} while (false);
$l34 = $l18;
$l31 = $l8;
$t97 = __ltu64($l18, 2);
if ($t97) { break 2; }
} while (false);
$l31 = 20.0;
do {
$l35 = __fdiv(($l8 - ($l32 * (__u64tof((__add64($l34, -1)))))), (__u64tof($l34)));
$t98 = ($l35 < (20.0));
if ($t98) { break 1; }
$l18 = \unpack('q', \pack('e', $l35))[1];
$t99 = __ltu64(9218868437227405312, ($l18 & 9223372036854775807));
if ($t99) { break 1; }
$l31 = (($l35 > (20.0))) ? $l35 : (\unpack('e', \pack('q', ($l18 & 4626322717216342016)))[1]);
} while (false);
$l18 = $l34;
} while (false);
F145::run(($l12 + 336) & 0xFFFFFFFF, $l0, $l3);
$l36 = 1;
do {
$t100 = __loadI648U($l12 + 336);
$t101 = ($t100 !== 0);
if ($t101) { break 1; }
$t102 = __loadI32($l0 + 3272);
$l36 = (int)(($t102 === $l3));
} while (false);
F146::run(($l12 + 320) & 0xFFFFFFFF, $l0, $l3);
$t103 = __loadI648U($l12 + 320);
$l34 = $t103;
$t104 = __loadI328U((($l13 + 2851) & 0xFFFFFFFF));
$l37 = $t104;
$t105 = F1228::run($l16, $l3, $l37);
$l38 = $t105;
do {
do {
do {
$t106 = ($l22 !== 4);
if ($t106) { break 1; }
$l39 = 1;
$t107 = __loadI32(((($l20 < -6917529027641081856)) ? (($l12 + 5376) & 0xFFFFFFFF) : $l21));
$t108 = ((($l38 | ((int)(($t107 === 2036625250)))) & 1) === 0);
if ($t108) { break 2; }
break 3;
} while (false);
$l39 = 1;
$t109 = $l38 & 1;
if ($t109) { break 2; }
} while (false);
$l39 = 0;
} while (false);
$l40 = 1;
$l33 = 1;
do {
$t110 = (($l37 & 255) === 1);
if ($t110) { break 1; }
$l33 = 1;
$t111 = __loadI328U($l13 + 2854);
$t112 = $t111;
if ($t112) { break 1; }
$l33 = 1;
$t113 = __loadI328U($l13 + 2901);
$t114 = $t113;
if ($t114) { break 1; }
$l33 = 1;
$t115 = __loadI328U($l13 + 2852);
$t116 = (($t115 & 6) === 2);
if ($t116) { break 1; }
$l33 = ((int)(__ltu64(1, $l18))) | ($l38 | ((int)((($l7 & 255) !== 0))));
} while (false);
$l7 = 0;
do {
$t117 = __loadI64($l0 + 1512);
$l41 = $t117;
$t118 = !__ltu64($l17, $l41);
if ($t118) { break 1; }
$t119 = __loadI32($l0 + 1504);
$l42 = $t119;
$t120 = __loadI32((($l42 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4);
$l38 = $t120;
$t121 = ($l38 === 4294967295);
if ($t121) { break 1; }
do {
do {
$t122 = !__ltu64($l38, $l41);
if ($t122) { break 1; }
$l40 = 0;
$l7 = ($l42 + (__mul32($l38, 28))) & 0xFFFFFFFF;
$t123 = __loadI32($l7 + 8);
$t124 = ($t123 === 4294967295);
if ($t124) { break 2; }
$l7 = 0;
break 3;
} while (false);
F41::run(1231175189, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t125 = __loadI328U($l7 + 26);
$l7 = (int)(($t125 === 2));
} while (false);
do {
do {
do {
$t126 = ($l19 !== 0);
if ($t126) { break 1; }
$t127 = ($l18 !== 1);
if ($t127) { break 1; }
$t128 = (($l7 & ((int)(($l29 === 0)))) === 0);
if ($t128) { break 1; }
$t129 = $l36 | ((int)(($l34 !== 0)));
if ($t129) { break 1; }
$l42 = 0;
$t130 = __loadI328U($l13 + 2871);
$t131 = ($t130 > 1);
if ($t131) { break 2; }
$t132 = __loadF64($l13 + 2664);
$t133 = ($t132 != (0.0));
if ($t133) { break 2; }
$t134 = __loadF64($l13 + 2792);
$t135 = ($t134 != (0.0));
if ($t135) { break 2; }
$t136 = __loadF64($l13 + 2656);
$t137 = ($t136 != (0.0));
if ($t137) { break 2; }
$t138 = __loadI328U($l13 + 2915);
$t139 = $t138;
if ($t139) { break 2; }
$t140 = __loadI328U($l13 + 2911);
$t141 = $t140;
if ($t141) { break 2; }
$t142 = __loadI328U($l13 + 2917);
$t143 = $t142;
if ($t143) { break 2; }
$t144 = __loadI328U($l13 + 2918);
$t145 = $t144;
if ($t145) { break 2; }
$t146 = __loadI328U($l13 + 2919);
$t147 = $t146;
if ($t147) { break 2; }
$t148 = __loadI328U($l13 + 2912);
$t149 = ($t148 === 6);
if ($t149) { break 2; }
do {
$t150 = (($l37 & 255) !== 18);
if ($t150) { break 1; }
$t151 = __loadI328U($l13 + 2885);
$t152 = $t151;
if ($t152) { break 3; }
} while (false);
$t153 = __loadI328U($l13 + 2878);
$t154 = $t153;
if ($t154) { break 2; }
$t155 = __loadI328U($l13 + 2881);
$t156 = $t155;
if ($t156) { break 2; }
$t157 = __loadI32($l13 + 2824);
$t158 = $t157;
if ($t158) { break 2; }
$t159 = __loadI32($l0 + 3252);
$t160 = (__s32($t159) > __s32(4294967295));
if ($t160) { break 2; }
F582::run(($l12 + 304) & 0xFFFFFFFF, ($l0 + 696) & 0xFFFFFFFF, $l3);
$t161 = __loadI648U($l12 + 304);
$t162 = ($t161 !== 0);
if ($t162) { break 2; }
F582::run(($l12 + 288) & 0xFFFFFFFF, ($l0 + 824) & 0xFFFFFFFF, $l3);
$t163 = __loadI648U($l12 + 288);
$t164 = ($t163 !== 0);
if ($t164) { break 2; }
do {
$l41 = __add64($l22, -6);
$t165 = __ltu64(2, $l41);
if ($t165) { break 1; }
$l7 = (($l20 < -6917529027641081856)) ? (($l12 + 5376) & 0xFFFFFFFF) : $l21;
do {
do {
do {
$t166 = ($l41 & 0xFFFFFFFF);
if ($t166 === 0) { break 3; } elseif ($t166 === 1) { break 1; } elseif ($t166 === 2) { break 2; } else { break 3; }
} while (false);
$t167 = __loadI6432U(((((($l20 < -6917529027641081856)) ? (($l12 + 5376) & 0xFFFFFFFF) : $l21) + 3) & 0xFFFFFFFF));
$t168 = __loadI6432U($l7);
$l41 = ($t167 << (32 & 63)) | $t168;
$l42 = ((int)(($l41 !== 8317138478814225764))) & ((int)(($l41 !== 8751164148549514611)));
break 5;
} while (false);
$t169 = __loadI64($l7);
$t170 = ($t169 !== 8387236756199926118);
if ($t170) { break 2; }
break 4;
} while (false);
$t171 = __loadI6432U(((((($l20 < -6917529027641081856)) ? (($l12 + 5376) & 0xFFFFFFFF) : $l21) + 2) & 0xFFFFFFFF));
$t172 = __loadI6432U($l7);
$t173 = ((($t171 << (32 & 63)) | $t172) === 7957707110105773410);
if ($t173) { break 3; }
} while (false);
$l42 = 1;
break 2;
} while (false);
$l38 = 1;
$l42 = 0;
$t174 = $l29;
if ($t174) { break 2; }
} while (false);
F197::run(($l12 + 272) & 0xFFFFFFFF, ($l13 + 1344) & 0xFFFFFFFF, $l5);
$t175 = __loadI64($l12 + 272);
$l38 = (int)(($t175 !== 0));
} while (false);
$l7 = 1;
do {
$t176 = $l33 & 1;
if ($t176) { break 1; }
do {
$t177 = ($l22 !== 4);
if ($t177) { break 1; }
$t178 = __loadI32(((($l20 < -6917529027641081856)) ? (($l12 + 5376) & 0xFFFFFFFF) : $l21));
$t179 = ($t178 === 2036625250);
if ($t179) { break 2; }
} while (false);
$l7 = 0;
} while (false);
$t180 = __loadF64($l12 + 15384);
$l35 = $t180;
$t181 = __loadF64($l12 + 12448);
$l43 = $t181;
$t182 = F269::run($l13);
$l29 = $t182;
$l33 = 0;
do {
$t183 = ($l22 !== 2);
if ($t183) { break 1; }
$t184 = __loadI3216U(((($l20 < -6917529027641081856)) ? (($l12 + 5376) & 0xFFFFFFFF) : $l21));
$l33 = $l40 & ((int)(($t184 === 29288)));
} while (false);
$t185 = __loadI328U($l13 + 2871);
$l13 = $t185;
do {
$t186 = ($l20 < 1);
if ($t186) { break 1; }
F61::run(($l12 + 5376) & 0xFFFFFFFF);
} while (false);
$t187 = __loadI64($l12 + 15384);
__storeI64($l12 + 3848, $t187);
$t188 = __loadI64($l12 + 15376);
__storeI64($l12 + 3840, $t188);
$t189 = __loadI64($l12 + 15368);
__storeI64($l12 + 3832, $t189);
$t190 = __loadI64($l12 + 15360);
__storeI64($l12 + 3824, $t190);
$t191 = __loadI64($l12 + 12424);
__storeI64($l12 + 3856, $t191);
$t192 = __loadI64($l12 + 12432);
__storeI64($l12 + 3864, $t192);
$t193 = __loadI64($l12 + 12440);
__storeI64($l12 + 3872, $t193);
$t194 = __loadI64($l12 + 12448);
__storeI64($l12 + 3880, $t194);
$t195 = __loadI64($l12 + 9408);
__storeI64($l12 + 3888, $t195);
$t196 = __loadI64($l12 + 9416);
__storeI64($l12 + 3896, $t196);
$t197 = __loadI64($l12 + 9424);
__storeI64($l12 + 3904, $t197);
$t198 = __loadI64($l12 + 9432);
__storeI64($l12 + 3912, $t198);
__storeI328($l12 + 4023, $l33);
__storeI328($l12 + 4022, $l39);
__storeI328($l12 + 4017, $l29 & 1);
__storeI328($l12 + 4016, $l38);
__storeF64($l12 + 3976, $l30);
__storeF64($l12 + 3968, $l27);
$l27 = $l23 + $l24;
__storeF64($l12 + 3960, $l27);
__storeF64($l12 + 3952, $l43 + $l35);
__storeF64($l12 + 3944, $l28);
__storeI328($l12 + 4026, (int)(($l34 !== 0)));
__storeI328($l12 + 4024, $l42);
__storeF64($l12 + 4008, $l32);
__storeI328($l12 + 4025, $l36);
__storeI328($l12 + 4021, (int)((($l13 & 255) === 0)));
__storeI328($l12 + 4018, $l7 & 1);
$t199 = __loadI64($l9 + 8);
__storeI64($l12 + 3928, $t199);
$t200 = __loadI64($l9);
__storeI64($l12 + 3920, $t200);
__storeI328($l12 + 4020, (((int)(($l26 > (0.0)))) | ($l7 | ((int)(($l25 > (0.0)))))) & 1);
__storeI328($l12 + 4019, (((int)(($l24 > (0.0)))) | ($l7 | ((int)(($l23 > (0.0)))))) & 1);
__storeI64($l12 + 3992, $l18);
__storeF64($l12 + 4000, $l31);
__storeF64($l12 + 3936, $l8);
__storeF64($l12 + 3984, (__ltu64(1, $l18)) ? $l31 : $l8);
F938::run(($l12 + 248) & 0xFFFFFFFF, $l16, $l3, $l6);
$t201 = __loadI64($l12 + 264);
$l20 = $t201;
__storeI64($l12 + 3816, $l20);
$t202 = __loadI64($l12 + 256);
__storeI64($l12 + 3808, $t202);
$t203 = __loadI64($l12 + 248);
__storeI64($l12 + 3800, $t203);
do {
$t204 = ($l33 === 0);
if ($t204) { break 1; }
do {
$t205 = __loadI64($l10 + 16);
$t206 = ($t205 === 0);
if ($t206) { break 1; }
$t207 = __loadI6432U($l10);
F70::run($t207);
} while (false);
do {
$t208 = ($l14 === 0);
if ($t208) { break 1; }
$t209 = __loadI32($l2);
F1937::run($l0, $l3, ($l12 + 3824) & 0xFFFFFFFF, $l5, ($l12 + 3800) & 0xFFFFFFFF, ((($t209 + (__mul32($l15, 656))) & 0xFFFFFFFF) + 4294966904) & 0xFFFFFFFF);
$t210 = ($l20 < 1);
if ($t210) { break 10; }
F61::run(($l12 + 3800) & 0xFFFFFFFF);
break 10;
} while (false);
F1937::run($l0, $l3, ($l12 + 3824) & 0xFFFFFFFF, $l5, ($l12 + 3800) & 0xFFFFFFFF, $l11);
$t211 = ($l20 < 1);
if ($t211) { break 9; }
F61::run(($l12 + 3800) & 0xFFFFFFFF);
break 9;
} while (false);
$l9 = 0;
do {
$t212 = __loadI64($l0 + 1344);
$t213 = !__ltu64($l17, $t212);
if ($t213) { break 1; }
$t214 = __loadI32($l0 + 1336);
$t215 = __loadI32((($t214 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t215;
} while (false);
$t216 = __loadI64($l0 + 264);
$l18 = $l9;
$t217 = !__ltu64($l18, $t216);
if ($t217) { break 4; }
do {
do {
$t218 = __loadI32($l0 + 256);
$l13 = __mul32($l9, 2936);
$l7 = ($t218 + $l13) & 0xFFFFFFFF;
$t219 = __loadI328U($l7 + 2921);
$t220 = $t219;
if ($t220) { break 1; }
$l33 = 0;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 864) & 0xFFFFFFFF, $l7, 2936);
F167::run(($l12 + 864) & 0xFFFFFFFF);
$t221 = F1173::run($l0, $l3, ($l12 + 864) & 0xFFFFFFFF, $l8, $l38, ($l38) ? $l30 : (0.0));
$l33 = $t221;
F918::run(($l12 + 864) & 0xFFFFFFFF);
$t222 = __loadI64($l0 + 264);
$t223 = !__ltu64($l18, $t222);
if ($t223) { break 6; }
} while (false);
$t224 = __loadI32($l0 + 256);
$t225 = F1380::run($l0, ($t224 + $l13) & 0xFFFFFFFF, $l3);
$l38 = $t225;
$t226 = __loadI64($l0 + 264);
$t227 = !__ltu64($l18, $t226);
if ($t227) { break 6; }
$t228 = __loadI32($l0 + 3252);
$l39 = $t228;
$l6 = 0;
do {
$t229 = __loadI32($l0 + 256);
$l13 = ($t229 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t230 = __loadI32($l13 + 2824);
$l7 = $t230;
$t231 = ($l7 === 0);
if ($t231) { break 1; }
do {
$t232 = __loadI328U($l13 + 2925);
$t233 = $t232;
if ($t233) { break 1; }
$t234 = __loadI328U($l13 + 2926);
$t235 = ($t234 !== 1);
if ($t235) { break 2; }
$t236 = __loadI328U($l13 + 2927);
$t237 = ($t236 !== 1);
if ($t237) { break 2; }
} while (false);
__storeI32($l0 + 3252, $l7);
$l6 = 1;
} while (false);
$l7 = 1;
$t238 = (($l42 & ($l33 ^ 1)) !== 1);
if ($t238) { break 7; }
do {
do {
$t239 = ($l14 === 0);
if ($t239) { break 1; }
$t240 = __loadI32($l2);
$t241 = F1223::run($l0, $l1, $l3, $l4, ($l12 + 3824) & 0xFFFFFFFF, $l5, ($l12 + 3800) & 0xFFFFFFFF, ((($t240 + (__mul32($l15, 656))) & 0xFFFFFFFF) + 4294966904) & 0xFFFFFFFF);
$t242 = $t241 & 1;
if ($t242) { break 2; }
break 9;
} while (false);
$t243 = F1223::run($l0, $l1, $l3, $l4, ($l12 + 3824) & 0xFFFFFFFF, $l5, ($l12 + 3800) & 0xFFFFFFFF, $l11);
$t244 = (($t243 & 1) === 0);
if ($t244) { break 8; }
} while (false);
do {
$t245 = ($l20 < 1);
if ($t245) { break 1; }
F61::run(($l12 + 3800) & 0xFFFFFFFF);
} while (false);
do {
$t246 = __loadI64($l10 + 16);
$t247 = ($t246 === 0);
if ($t247) { break 1; }
$t248 = __loadI6432U($l10);
F70::run($t248);
} while (false);
F1214::run($l0, $l38);
break 8;
} while (false);
F38::run(112975615, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(112975615, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1231175189, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(112975615, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(112975615, 158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(112975615, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l12 + 856, 0);
__storeI64($l12 + 848, 0);
__storeI64($l12 + 840, 0);
__storeI64($l12 + 816, 0);
__storeI64($l12 + 824, 0);
__storeI64($l12 + 832, 0);
__storeF64($l12 + 808, $l27);
__storeI64($l12 + 720, 0);
__storeI64($l12 + 712, 2);
$l21 = 0;
__storeI32($l12 + 708, 0);
__storeI32($l12 + 704, 268215);
$t249 = __loadI32($l10);
$l11 = $t249;
$t250 = __loadI32($l10 + 4);
$l42 = $t250;
$t251 = __loadI64($l10 + 16);
$l34 = $t251;
$t252 = __loadI64($l0 + 2912);
$l22 = $t252;
$t253 = __loadI64($l0 + 2936);
$l41 = $t253;
$l36 = 14;
do {
do {
$t254 = F545::run($l16, $l3, ($l12 + 704) & 0xFFFFFFFF);
$t255 = $t254 & 1;
if ($t255) { break 1; }
$l29 = 1;
break 2;
} while (false);
__storeI64($l12 + 696, 0);
__storeI64($l12 + 688, 8);
__storeI32($l12 + 684, 0);
__storeI32($l12 + 680, 272081);
$t256 = F1385::run($l16, $l3, ($l12 + 680) & 0xFFFFFFFF);
$l13 = $t256;
__storeI64($l12 + 672, 0);
__storeI64($l12 + 664, 5);
__storeI32($l12 + 660, 0);
__storeI32($l12 + 656, 263733);
$l29 = $l13 & 1;
do {
do {
$t257 = F1407::run($l16, $l3, ($l12 + 656) & 0xFFFFFFFF);
$l20 = $t257;
$t258 = (($l20 & 255) !== 1);
if ($t258) { break 1; }
$l7 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 1;
$t259 = ($l29 === 0);
if ($t259) { break 1; }
$l13 = 4294967295;
do {
$t260 = __loadI64($l0 + 1512);
$l20 = $t260;
$t261 = !__ltu64($l17, $l20);
if ($t261) { break 1; }
$t262 = __loadI32($l0 + 1504);
$t263 = __loadI32((($t262 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4);
$l13 = $t263;
} while (false);
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t264 = ($l13 === 4294967295);
if ($t264) { break 3; }
do {
$t265 = !__ltu64($l13, $l20);
if ($t265) { break 1; }
do {
$t266 = __loadI32($l0 + 1504);
$l10 = ($t266 + (__mul32($l13, 28))) & 0xFFFFFFFF;
$t267 = __loadI328U($l10 + 26);
$t268 = ($t267 !== 1);
if ($t268) { break 1; }
__storeI64($l12 + 648, 0);
__storeI64($l12 + 640, 2);
__storeI32($l12 + 636, 0);
__storeI32($l12 + 632, 268751);
$t269 = F545::run($l16, $l13, ($l12 + 632) & 0xFFFFFFFF);
$t270 = (($t269 & 1) === 0);
if ($t270) { break 1; }
$l13 = ($l7 + 1) & 0xFFFFFFFF;
$t271 = (__s32($l13) < __s32($l7));
if ($t271) { break 4; }
$l7 = $l13;
} while (false);
$t272 = __loadI32($l10 + 8);
$l13 = $t272;
continue 2;
} while (false);
break;
}
F41::run(112975615, 327);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(112975615, 341);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l29 = ($l29) ? 4294967295 : 1;
__storeI64($l12 + 624, 0);
__storeI64($l12 + 616, 4);
__storeI32($l12 + 612, 0);
__storeI32($l12 + 608, 270504);
F157::run(($l12 + 752) & 0xFFFFFFFF, $l16, $l3, ($l12 + 608) & 0xFFFFFFFF);
$t273 = __loadI328U($l12 + 752);
$t274 = ($t273 === 0);
if ($t274) { break 1; }
$t275 = __loadI64($l12 + 776);
__storeI64($l12 + 800, $t275);
$t276 = __loadI64($l12 + 768);
__storeI64($l12 + 792, $t276);
$t277 = __loadI64($l12 + 760);
__storeI64($l12 + 784, $t277);
F59::run(($l12 + 224) & 0xFFFFFFFF, ($l12 + 784) & 0xFFFFFFFF);
$t278 = __loadI64($l12 + 240);
$l20 = $t278;
$t279 = __loadI64($l12 + 232);
$l44 = $t279;
$t280 = __loadI32($l12 + 228);
$l10 = $t280;
$t281 = __loadI32($l12 + 224);
$l13 = $t281;
do {
$t282 = __loadI64($l12 + 800);
$t283 = ($t282 < 1);
if ($t283) { break 1; }
F61::run(($l12 + 784) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 732, $l10);
__storeI32($l12 + 728, $l13);
__storeI64($l12 + 744, $l20);
__storeI64($l12 + 736, $l44);
do {
do {
do {
do {
do {
do {
$l10 = (int)(($l20 < -6917529027641081856));
$t284 = ((($l10) ? ((__shru64($l20, 56)) & 31) : $l44) !== 1);
if ($t284) { break 1; }
$t285 = __loadI328U((($l10) ? (($l12 + 728) & 0xFFFFFFFF) : $l13));
$l13 = $t285;
do {
$t286 = ($l20 < 1);
if ($t286) { break 1; }
F61::run(($l12 + 728) & 0xFFFFFFFF);
} while (false);
$l36 = 6;
$l13 = ($l13 + 4294967247) & 0xFFFFFFFF;
$t287 = ((($l13 << (5 & 31)) & 0xFFFFFFFF) | (($l13 & 248) >> (3 & 31))) & 255;
if ($t287 === 0) { break 6; } elseif ($t287 === 1) { break 2; } elseif ($t287 === 2) { break 3; } elseif ($t287 === 3) { break 5; } elseif ($t287 === 4) { break 2; } elseif ($t287 === 5) { break 2; } elseif ($t287 === 6) { break 7; } elseif ($t287 === 7) { break 4; } else { break 2; }
} while (false);
$t288 = ($l20 < 1);
if ($t288) { break 6; }
F61::run(($l12 + 728) & 0xFFFFFFFF);
} while (false);
$l36 = 14;
break 5;
} while (false);
$l36 = 7;
break 4;
} while (false);
$l36 = 8;
break 3;
} while (false);
$l36 = 9;
break 2;
} while (false);
$l36 = 4;
} while (false);
__storeI64($l12 + 600, 0);
__storeI64($l12 + 592, 7);
__storeI32($l12 + 588, 0);
__storeI32($l12 + 584, 265623);
do {
$t289 = F545::run($l16, $l3, ($l12 + 584) & 0xFFFFFFFF);
$t290 = (($t289 & 1) === 0);
if ($t290) { break 1; }
__storeI64($l12 + 576, 0);
__storeI64($l12 + 568, 4);
__storeI32($l12 + 564, 0);
__storeI32($l12 + 560, 267545);
$t291 = F1385::run($l16, $l3, ($l12 + 560) & 0xFFFFFFFF);
$l21 = $t291 ^ 1;
} while (false);
__storeI64($l12 + 552, 0);
__storeI64($l12 + 544, 8);
$l13 = 0;
__storeI32($l12 + 540, 0);
__storeI32($l12 + 536, 264914);
$t292 = F545::run($l16, $l3, ($l12 + 536) & 0xFFFFFFFF);
$l10 = $t292;
__storeI64($l12 + 528, 0);
__storeI64($l12 + 520, 7);
__storeI32($l12 + 516, 0);
__storeI32($l12 + 512, 263000);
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
do {
do {
do {
do {
do {
do {
do {
$t293 = F545::run($l16, $l3, ($l12 + 512) & 0xFFFFFFFF);
$t294 = (($t293 & 1) === 0);
if ($t294) { break 1; }
F544::run(($l12 + 208) & 0xFFFFFFFF, $l16, $l3);
do {
$t295 = __loadI64($l12 + 208);
$l20 = $t295;
$t296 = (($l20 & 255) !== 1);
if ($t296) { break 1; }
__storeI64($l12 + 504, 0);
__storeI64($l12 + 496, 4);
__storeI32($l12 + 492, 0);
__storeI32($l12 + 488, 267545);
$t297 = F1385::run($l16, ((__shru64($l20, 32)) & 0xFFFFFFFF), ($l12 + 488) & 0xFFFFFFFF);
$l13 = $t297;
} while (false);
$t298 = __loadI64($l0 + 264);
$t299 = !__ltu64($l18, $t298);
if ($t299) { break 2; }
$t300 = __loadI32($l0 + 256);
$l37 = ($t300 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t301 = __loadI32($l37 + 1848);
$t302 = __loadI64((($l37 + 1856) & 0xFFFFFFFF));
$t303 = __loadI3216U($l37 + 2828);
$t304 = __loadI328U($l37 + 2865);
$t305 = __loadF64($l37 + 2784);
$t306 = F158::run($l1, $t301, $t302, $t303, $t304, $t305);
$l45 = $t306;
$t307 = __loadF64($l37 + 2632);
$t308 = F235::run($l1, $l45, $t307);
$l25 = $t308;
$t309 = __loadI32($l37 + 2844);
$l40 = $t309;
$t310 = __loadF64($l37 + 2632);
$l23 = $t310;
F1719::run(($l12 + 9408) & 0xFFFFFFFF, $l1, $l45, $l37);
F68::run(($l12 + 192) & 0xFFFFFFFF, 0, 3, 0, 56, 2767248443);
$t311 = __loadI64($l12 + 200);
$l44 = $t311;
$t312 = __loadI32($l12 + 192);
$l37 = $t312;
__storeI328($l37, 0);
__storeI328((($l37 + 168) & 0xFFFFFFFF), 3);
$l8 = $l23 * (0.66);
$l8 = (($l8 < (5.2))) ? (5.2) : ((($l8 > (10.5))) ? (10.5) : $l8);
__storeF64((($l37 + 128) & 0xFFFFFFFF), $l8);
__storeI328((($l37 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l37 + 64) & 0xFFFFFFFF), $l8);
__storeI328((($l37 + 56) & 0xFFFFFFFF), 1);
$l26 = $l8 * (0.5);
$l24 = $l8 * (0.14);
$l13 = $l13 & 1;
__storeF64((($l37 + 120) & 0xFFFFFFFF), ($l13) ? $l26 : $l24);
__storeF64((($l37 + 72) & 0xFFFFFFFF), ($l13) ? $l24 : $l26);
__storeF64($l37 + 16, ($l13) ? $l24 : (0.0));
__storeF64($l37 + 8, ($l13) ? (0.0) : $l24);
F181::run(($l12 + 15360) & 0xFFFFFFFF);
__storeI32($l12 + 18204, $l40);
__storeI328($l12 + 18211, 3);
__storeF64($l12 + 17992, $l23);
$l24 = 3.0;
$t313 = F168::run($l0, ($l12 + 15360) & 0xFFFFFFFF);
$l13 = $t313;
do {
$l23 = $l23 * (0.4);
$t314 = ($l23 < (3.0));
if ($t314) { break 1; }
$l20 = \unpack('q', \pack('e', $l23))[1];
$t315 = __ltu64(9218868437227405312, ($l20 & 9223372036854775807));
if ($t315) { break 1; }
$l24 = (($l23 > (3.0))) ? $l23 : (\unpack('e', \pack('q', ($l20 & 4613937818241073152)))[1]);
} while (false);
__storeF64($l12 + 12432, $l24);
__storeI64($l12 + 12424, 0);
__fill($__bloodpdfEngineM, ($l12 + 12440) & 0xFFFFFFFF, 0, 80);
$t316 = F252::run(($l0 + 1880) & 0xFFFFFFFF, ($l12 + 12424) & 0xFFFFFFFF);
$l46 = $t316;
__storeI64($l12 + 4064, 0);
__storeI64($l12 + 4056, 0);
__storeI64($l12 + 4088, 0);
__storeI64($l12 + 4096, 0);
__storeI64($l12 + 4104, 0);
__storeI32($l12 + 4144, $l46);
__storeI32($l12 + 4140, $l13);
__storeI32($l12 + 4136, 0);
__storeI64($l12 + 4112, -4167731427214848790);
__storeI32($l12 + 4156, 851968);
__storeI64($l12 + 4148, 4294967295);
__storeF64($l12 + 4080, $l8);
__storeF64($l12 + 4072, $l8);
__storeI64($l12 + 4128, -4167731427214848790);
__storeI64($l12 + 4120, 0);
$l46 = ($l0 + 2808) & 0xFFFFFFFF;
$t317 = F254::run(($l12 + 4056) & 0xFFFFFFFF, $l46);
$l20 = $t317;
F68::run(($l12 + 176) & 0xFFFFFFFF, 0, 0, 0, 584, 2767248443);
$t318 = __loadI64($l12 + 184);
$l47 = $t318;
$t319 = __loadI32($l12 + 176);
$l13 = $t319;
__storeI64($l13 + 528, 0);
__storeI64($l13 + 520, 0);
__storeI64($l13 + 512, 0);
__storeI64($l13 + 573, 0);
__storeI328($l13 + 581, 0);
__storeI64($l13 + 504, $l44);
__storeI64($l13 + 496, 4);
__storeI32($l13 + 492, 0);
__storeI32($l13 + 488, $l37);
__storeI328($l13 + 408, 0);
__storeI328($l13 + 328, 0);
__storeI328($l13 + 168, 0);
__storeI328($l13 + 8, 0);
__storeI328($l13, 22);
__storeI64($l13 + 560, 4607182418800017408);
__storeI64($l13 + 552, 4607182418800017408);
__storeI64($l13 + 544, 0);
__storeI64($l13 + 536, 4607182418800017408);
__storeI32($l13 + 569, $l40);
__storeI328($l13 + 568, 1);
$t320 = __loadI64($l0 + 2816);
$l44 = $t320;
$t321 = !__ltu64($l20, $l44);
if ($t321) { break 3; }
$t322 = __loadI32($l0 + 2808);
$l37 = $t322;
do {
$t323 = __loadI64($l0 + 2824);
$t324 = ($t323 !== 0);
if ($t324) { break 1; }
__storeI64($l12 + 4488, 0);
__storeI64($l12 + 4504, 0);
__storeI64($l12 + 4496, $l44);
__storeI32($l12 + 4488, $l37);
F255::run(($l12 + 4488) & 0xFFFFFFFF, $l44, $l44, 2767248443);
$t325 = __loadI32($l12 + 4488);
$l37 = $t325;
__storeI32($l46, $l37);
$t326 = __loadI64($l12 + 4496);
__storeI64($l46 + 8, $t326);
$t327 = __loadI64($l12 + 4504);
__storeI64($l46 + 16, $t327);
} while (false);
$l40 = ($l20 & 0xFFFFFFFF);
$l37 = ($l37 + (__mul32($l40, 672))) & 0xFFFFFFFF;
$t328 = __loadI32($l37 + 240);
$t329 = __loadI64($l37 + 248);
$t330 = __loadI64($l37 + 256);
F420::run($t328, $t329, $t330);
__storeI64($l37 + 256, $l47);
__storeI64($l37 + 248, 1);
__storeI32($l37 + 244, 0);
__storeI32($l37 + 240, $l13);
do {
$t331 = __loadI64($l12 + 3816);
$l44 = $t331;
$t332 = __loadI64($l12 + 3808);
$t333 = (((($l44 < -6917529027641081856)) ? ((__shru64($l44, 56)) & 31) : $t332) === 0);
if ($t333) { break 1; }
$t334 = __loadI64($l12 + 3816);
$l44 = $t334;
__storeI64($l12 + 5088, $l44);
$t335 = __loadI64($l12 + 3808);
__storeI64($l12 + 5080, $t335);
$t336 = __loadI64($l12 + 3800);
__storeI64($l12 + 5072, $t336);
do {
do {
$t337 = ($l44 > 0);
if ($t337) { break 1; }
$t338 = ($l44 !== -5764607523034234880);
if ($t338) { break 2; }
} while (false);
F179::run(($l12 + 5072) & 0xFFFFFFFF);
} while (false);
$t339 = __loadI64($l0 + 2816);
$l44 = $t339;
$t340 = !__ltu64($l20, $l44);
if ($t340) { break 5; }
$t341 = __loadI32($l0 + 2808);
$l13 = $t341;
do {
$t342 = __loadI64($l0 + 2824);
$t343 = ($t342 !== 0);
if ($t343) { break 1; }
__storeI64($l12 + 8624, 0);
__storeI64($l12 + 8640, 0);
__storeI64($l12 + 8632, $l44);
__storeI32($l12 + 8624, $l13);
F255::run(($l12 + 8624) & 0xFFFFFFFF, $l44, $l44, 2767248443);
$t344 = __loadI32($l12 + 8624);
$l13 = $t344;
__storeI32($l46, $l13);
$t345 = __loadI64($l12 + 8632);
__storeI64($l46 + 8, $t345);
$t346 = __loadI64($l12 + 8640);
__storeI64($l46 + 16, $t346);
} while (false);
$l37 = ($l13 + (__mul32($l40, 672))) & 0xFFFFFFFF;
$l13 = ($l37 + 264) & 0xFFFFFFFF;
do {
$t347 = __loadI64($l37 + 280);
$t348 = ($t347 < 1);
if ($t348) { break 1; }
F61::run($l13);
} while (false);
$t349 = __loadI64($l12 + 5088);
__storeI64($l13 + 16, $t349);
$t350 = __loadI64($l12 + 5080);
__storeI64($l13 + 8, $t350);
$t351 = __loadI64($l12 + 5072);
__storeI64($l13, $t351);
} while (false);
$l23 = (($l25 * (0.72)) - $l8) * (0.5);
$t352 = F54::run($l25, $l8 + ((($l23 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l23))[1]) & 9223372036854775807))) ? (0.0) : $l23) : (0.0)));
$l23 = $t352;
$t353 = F1140::run(($l12 + 4056) & 0xFFFFFFFF);
$l13 = $t353;
__storeF64($l12 + 5392, $l23);
__storeI328($l12 + 5376, 8);
__storeI32($l12 + 5384, $l13);
$t354 = $l8 + $l24;
$l24 = $l8 - $l23;
F1141::run(($l12 + 816) & 0xFFFFFFFF, ($l12 + 5376) & 0xFFFFFFFF, ($l12 + 9408) & 0xFFFFFFFF, $l45, $t354, $l23, (($l24 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l24))[1]) & 9223372036854775807))) ? (0.0) : $l24) : (0.0), $l8, ($l12 + 3800) & 0xFFFFFFFF);
} while (false);
$t355 = __loadI64($l0 + 264);
$t356 = !__ltu64($l18, $t355);
if ($t356) { break 4; }
$t357 = __loadI32($l0 + 256);
$l13 = ($t357 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t358 = __loadI328U($l13 + 2851);
$t359 = ($t358 !== 18);
if ($t359) { break 17; }
$t360 = __loadI328U($l13 + 2885);
$t361 = ($t360 !== 1);
if ($t361) { break 17; }
do {
do {
$t362 = __loadI64($l2 + 8);
$t363 = ($t362 !== 0);
if ($t363) { break 1; }
__storeI64($l12 + 456, 0);
__storeI64($l12 + 448, 5);
__storeI32($l12 + 444, 0);
__storeI32($l12 + 440, 270031);
$t364 = F1407::run($l16, $l3, ($l12 + 440) & 0xFFFFFFFF);
$l18 = $t364;
$l40 = ((($l18 & 255) === 0)) ? 1 : (((__shru64($l18, 32)) & 0xFFFFFFFF));
$l9 = 14;
break 2;
} while (false);
$l18 = __add64($l14, -1);
$t365 = __ltu64($l14, $l18);
if ($t365) { break 6; }
__storeI64($l12 + 480, 0);
__storeI64($l12 + 472, 5);
__storeI32($l12 + 468, 0);
__storeI32($l12 + 464, 270031);
$t366 = __loadI32($l2);
$l13 = ($t366 + (__mul32((($l18 & 0xFFFFFFFF)), 656))) & 0xFFFFFFFF;
do {
do {
$t367 = F1407::run($l16, $l3, ($l12 + 464) & 0xFFFFFFFF);
$l18 = $t367;
$t368 = (($l18 & 255) !== 1);
if ($t368) { break 1; }
$l40 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$t369 = __loadI32($l13 + 620);
$l40 = $t369;
} while (false);
$t370 = __loadI328U($l13 + 642);
$l9 = $t370;
} while (false);
$l13 = 0;
do {
$t371 = __loadI64($l0 + 1344);
$t372 = !__ltu64($l17, $t371);
if ($t372) { break 1; }
$t373 = __loadI32($l0 + 1336);
$t374 = __loadI32((($t373 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t374;
} while (false);
$t375 = __loadI64($l0 + 264);
$l18 = $t375;
$t376 = !__ltu64($l13, $l18);
if ($t376) { break 6; }
$t377 = __loadI32($l0 + 256);
$l37 = $t377;
__copy($__bloodpdfEngineM, ($l12 + 5376) & 0xFFFFFFFF, ($l37 + (__mul32($l13, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l12 + 5376) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l12 + 15360) & 0xFFFFFFFF, ($l12 + 5376) & 0xFFFFFFFF, 2936);
$t378 = __loadI328U($l12 + 18244);
$l16 = $t378;
F582::run(($l12 + 160) & 0xFFFFFFFF, ($l0 + 568) & 0xFFFFFFFF, $l3);
$t379 = __loadI64($l12 + 160);
$l20 = $t379;
$l13 = ((($l20 & 255) === 0)) ? $l13 : (((__shru64($l20, 32)) & 0xFFFFFFFF));
$t380 = !__ltu64($l13, $l18);
if ($t380) { break 7; }
$l16 = ((($l9 & 255) !== 14)) ? ((($l16 === 4)) ? $l9 : $l16) : $l16;
__copy($__bloodpdfEngineM, ($l12 + 12424) & 0xFFFFFFFF, ($l37 + (__mul32($l13, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l12 + 12424) & 0xFFFFFFFF);
do {
$t381 = __loadI328U($l12 + 15324);
$l9 = $t381;
$t382 = $l9;
if ($t382) { break 1; }
$t383 = $l16 & 255;
if ($t383) { break 1; }
F918::run(($l12 + 12424) & 0xFFFFFFFF);
F918::run(($l12 + 15360) & 0xFFFFFFFF);
break 18;
} while (false);
$l37 = ($l12 + 4496) & 0xFFFFFFFF;
$t384 = __loadI328U($l12 + 18277);
$l46 = $t384;
$t385 = __loadI32($l12 + 14272);
$t386 = __loadI64($l12 + 14280);
$t387 = __loadI3216U($l12 + 15252);
$t388 = __loadI328U($l12 + 15289);
$t389 = F158::run($l1, $t385, $t386, $t387, $t388, 100.0);
$l13 = $t389;
$t390 = __loadI32($l12 + 15268);
$l45 = $t390;
$t391 = __loadF64($l12 + 15056);
$l8 = $t391;
$t392 = F235::run($l1, $l13, $l8);
$l24 = $t392;
$t393 = F236::run($l1, $l13, $l8);
$l25 = $t393;
$t394 = F159::run($l1, $l13, ($l12 + 12424) & 0xFFFFFFFF);
$l23 = $t394;
F1139::run(($l12 + 12392) & 0xFFFFFFFF, $l1, ($l12 + 15360) & 0xFFFFFFFF);
do {
do {
do {
$t395 = $l9;
if ($t395) { break 1; }
do {
$t396 = __loadI64($l12 + 17272);
$l18 = $t396;
$t397 = __loadI64($l12 + 17264);
$t398 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $t397) === 0);
if ($t398) { break 1; }
$l9 = $l46 & 255;
F1875::run(($l12 + 12344) & 0xFFFFFFFF, $l0, $l1, ($l12 + 17256) & 0xFFFFFFFF, $l8, $l45, (int)(($l9 !== 0)), 0.0, 0.0, 1);
$t399 = __loadI328U($l12 + 12344);
$t400 = ($t399 === 0);
if ($t400) { break 1; }
$t401 = __loadF64($l12 + 12384);
$l8 = $t401;
$t402 = __loadF64($l12 + 12376);
$l24 = $t402;
F918::run(($l12 + 15360) & 0xFFFFFFFF);
F181::run(($l12 + 9408) & 0xFFFFFFFF);
__storeI328($l12 + 12259, 3);
$t403 = F168::run($l0, ($l12 + 9408) & 0xFFFFFFFF);
$l16 = $t403;
__storeF64($l12 + 8480, ($l9) ? (5.25) : (0.0));
__storeI64($l12 + 8472, 0);
__storeF64($l12 + 8464, ($l9) ? (0.0) : (5.25));
__storeI64($l12 + 8456, 0);
__fill($__bloodpdfEngineM, ((($l12 + 8456) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF, 0, 64);
$t404 = F252::run(($l0 + 1880) & 0xFFFFFFFF, ($l12 + 8456) & 0xFFFFFFFF);
$l9 = $t404;
__storeI64($l12 + 9312, 0);
__storeI64($l12 + 9304, 0);
__storeI64($l12 + 9336, 0);
__storeI64($l12 + 9344, 0);
__storeI64($l12 + 9352, 0);
__storeI32($l12 + 9392, $l9);
__storeI32($l12 + 9388, $l16);
__storeI32($l12 + 9384, 0);
__storeI64($l12 + 9360, -4167731427214848790);
__storeI32($l12 + 9404, 851968);
__storeI64($l12 + 9396, 4294967295);
__storeF64($l12 + 9328, $l8);
__storeF64($l12 + 9320, $l24);
__storeI64($l12 + 9376, -4167731427214848790);
__storeI64($l12 + 9368, 0);
$l40 = ($l0 + 2808) & 0xFFFFFFFF;
$t405 = F254::run(($l12 + 9304) & 0xFFFFFFFF, $l40);
$l18 = $t405;
$t406 = __loadI64($l0 + 2816);
$l20 = $t406;
$t407 = !__ltu64($l18, $l20);
if ($t407) { break 12; }
$l9 = ((($l12 + 5072) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l37 = ($l12 + 12352) & 0xFFFFFFFF;
$t408 = __loadI32($l0 + 2808);
$l16 = $t408;
do {
$t409 = __loadI64($l0 + 2824);
$t410 = ($t409 !== 0);
if ($t410) { break 1; }
__storeI64($l12 + 4488, 0);
__storeI64($l12 + 4504, 0);
__storeI64($l12 + 4496, $l20);
__storeI32($l12 + 4488, $l16);
F255::run(($l12 + 4488) & 0xFFFFFFFF, $l20, $l20, 2988330775);
$t411 = __loadI32($l12 + 4488);
$l16 = $t411;
__storeI32($l40, $l16);
$t412 = __loadI64($l12 + 4496);
__storeI64($l40 + 8, $t412);
$t413 = __loadI64($l12 + 4504);
__storeI64($l40 + 16, $t413);
} while (false);
$l16 = ($l16 + (__mul32((($l18 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t414 = __loadI32($l16 + 240);
$t415 = __loadI64($l16 + 248);
$t416 = __loadI64($l16 + 256);
F420::run($t414, $t415, $t416);
$t417 = __loadI64($l37 + 16);
__storeI64($l16 + 256, $t417);
$t418 = __loadI64($l37 + 8);
__storeI64($l16 + 248, $t418);
$t419 = __loadI64($l37);
__storeI64($l16 + 240, $t419);
$t420 = F1140::run(($l12 + 9304) & 0xFFFFFFFF);
$l16 = $t420;
__storeF64($l12 + 5160, $l8);
__storeI328($l12 + 5144, 8);
__storeI32($l12 + 5152, $l16);
$t421 = __loadI32($l12 + 15268);
__storeI32($l12 + 5124, $t421);
$t422 = __loadI64($l12 + 14872);
__storeI64($l12 + 5072, $t422);
$t423 = __loadI64($l12 + 14880);
__storeI64($l12 + 5080, $t423);
$t424 = __loadI64($l12 + 14888);
__storeI64($l12 + 5088, $t424);
$t425 = __loadF64($l12 + 15056);
$l25 = $t425;
$t426 = __loadF64($l12 + 15072);
$l26 = $t426;
$t427 = __loadF64($l12 + 15080);
$l31 = $t427;
$t428 = __loadI328U($l12 + 15281);
$l16 = $t428;
$t429 = __loadI328U($l12 + 15340);
$l37 = $t429;
$t430 = __loadI328U($l12 + 15295);
$l40 = $t430;
$t431 = __loadI328U($l12 + 15298);
$l45 = $t431;
$t432 = __loadI328U($l12 + 15302);
$l46 = $t432;
$t433 = __loadI328U($l12 + 15306);
$l48 = $t433;
$t434 = __loadI328U($l12 + 15305);
$l49 = $t434;
$t435 = __loadI328U($l12 + 15294);
__storeI328($l12 + 5136, $t435);
__storeI328($l12 + 5135, 0);
__storeI328($l12 + 5134, $l49);
__storeI328($l12 + 5133, $l48);
__storeI328($l12 + 5132, $l46);
__storeI328($l12 + 5131, $l45);
__storeI328($l12 + 5130, $l40);
__storeI328($l12 + 5129, $l37);
__storeI328($l12 + 5128, $l16);
__storeI32($l12 + 5120, 0);
__storeF64($l12 + 5112, $l31);
__storeF64($l12 + 5104, $l26);
__storeF64($l12 + 5096, $l25);
F918::run(($l12 + 12424) & 0xFFFFFFFF);
$t436 = __loadI64($l12 + 3816);
__storeI64($l9 + 16, $t436);
$t437 = __loadI64($l12 + 3800);
__storeI64($l9, $t437);
$t438 = __loadI64($l12 + 3808);
__storeI64($l9 + 8, $t438);
$l24 = $l24 + (5.25);
$t439 = __loadF64($l12 + 12416);
$l25 = $t439;
$t440 = __loadF64($l12 + 12408);
$l26 = $t440;
$t441 = __loadF64($l12 + 12400);
$l31 = $t441;
$t442 = __loadF64($l12 + 12392);
$l32 = $t442;
do {
do {
$t443 = __loadI64($l12 + 5216);
$l18 = $t443;
$t444 = ($l18 > 0);
if ($t444) { break 1; }
$t445 = ($l18 !== -5764607523034234880);
if ($t445) { break 2; }
} while (false);
F179::run($l9);
} while (false);
__storeF64($l12 + 5264, $l32);
__storeI32($l12 + 5352, $l13);
__storeI64($l12 + 5344, -1);
__storeI328($l12 + 5372, 0);
__storeF64($l12 + 5256, $l23);
__storeF64($l12 + 5248, $l8);
__storeI64($l12 + 5240, 0);
__storeF64($l12 + 5232, $l8);
__storeF64($l12 + 5224, $l24);
__storeF64($l12 + 5272, $l31);
__storeF64($l12 + 5280, $l26);
__storeF64($l12 + 5288, $l25);
__fill($__bloodpdfEngineM, ($l12 + 5296) & 0xFFFFFFFF, 0, 48);
__storeI64($l12 + 5364, -1);
__storeI64($l12 + 5356, -4294967296);
$t446 = __loadI32($l12 + 816);
$l13 = $t446;
do {
$t447 = __loadI64($l12 + 824);
$l18 = $t447;
$t448 = __loadI64($l12 + 832);
$l20 = $t448;
$t449 = __ltu64($l18, $l20);
if ($t449) { break 1; }
F68::run(($l12 + 144) & 0xFFFFFFFF, $l13, $l18, $l20, 304, 2988330775);
__storeI64($l12 + 816, 0);
$t450 = __loadI32($l12 + 144);
$l13 = $t450;
__storeI32($l12 + 816, $l13);
$t451 = __loadI64($l12 + 152);
__storeI64($l12 + 832, $t451);
} while (false);
__copy($__bloodpdfEngineM, ($l13 + (__mul32((($l18 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l12 + 5072) & 0xFFFFFFFF, 304);
__storeI64($l12 + 824, __add64($l18, 1));
break 21;
} while (false);
$t452 = (((($l16 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t452) { break 2; }
F918::run(($l12 + 15360) & 0xFFFFFFFF);
$l25 = 0.75;
do {
$l31 = \floor((($l24 * (1.3333333333333333)) + (0.5)));
$l24 = \floor(((__fdiv($l31, (3.0))) + (0.5)));
$t453 = ($l24 < (1.0));
if ($t453) { break 1; }
$l18 = \unpack('q', \pack('e', $l24))[1];
$t454 = __ltu64(9218868437227405312, ($l18 & 9223372036854775807));
if ($t454) { break 1; }
$l25 = ((($l24 > (1.0))) ? $l24 : (\unpack('e', \pack('q', ($l18 & 4607182418800017408)))[1])) * (0.75);
} while (false);
$l9 = ((($l12 + 8360) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l24 = 3.5;
do {
$l26 = $l8 * (0.45);
$t455 = ($l26 < (3.5));
if ($t455) { break 1; }
$l18 = \unpack('q', \pack('e', $l26))[1];
$t456 = __ltu64(9218868437227405312, ($l18 & 9223372036854775807));
if ($t456) { break 1; }
$l24 = (($l26 > (3.5))) ? $l26 : (\unpack('e', \pack('q', ($l18 & 4615063718147915776)))[1]);
} while (false);
$l26 = $l25 * (0.5);
F181::run(($l12 + 9408) & 0xFFFFFFFF);
__storeI32($l12 + 12252, $l45);
__storeI328($l12 + 12259, 3);
__storeF64($l12 + 12040, $l8);
$t457 = F168::run($l0, ($l12 + 9408) & 0xFFFFFFFF);
$l40 = $t457;
$l46 = $l46 & 255;
__storeF64($l12 + 8384, ($l46) ? $l24 : (1.0));
__storeI64($l12 + 8376, 0);
__storeF64($l12 + 8368, ($l46) ? (1.0) : $l24);
__storeI64($l12 + 8360, 0);
__fill($__bloodpdfEngineM, $l9, 0, 64);
$t458 = F252::run(($l0 + 1880) & 0xFFFFFFFF, ($l12 + 8360) & 0xFFFFFFFF);
$l9 = $t458;
__storeI64($l12 + 9208, 0);
__storeI64($l12 + 9200, 0);
__storeI64($l12 + 9232, 0);
__storeI64($l12 + 9240, 0);
__storeI64($l12 + 9248, 0);
__storeI32($l12 + 9288, $l9);
__storeI32($l12 + 9284, $l40);
__storeI32($l12 + 9280, 0);
__storeI64($l12 + 9256, -4167731427214848790);
__storeI32($l12 + 9300, 851968);
__storeI64($l12 + 9292, 4294967295);
__storeF64($l12 + 9224, $l25);
__storeF64($l12 + 9216, $l25);
__storeI64($l12 + 9272, -4167731427214848790);
__storeI64($l12 + 9264, 0);
$l9 = ($l0 + 2808) & 0xFFFFFFFF;
$t459 = F254::run(($l12 + 9200) & 0xFFFFFFFF, $l9);
$l18 = $t459;
do {
do {
do {
$t460 = (($l16 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t460 === 0) { break 1; } elseif ($t460 === 1) { break 2; } else { break 3; }
} while (false);
__storeI328($l12 + 9024, 0);
__storeI328($l12 + 8624, 0);
__storeI328($l12 + 8944, 0);
__storeI328($l12 + 8784, 0);
$l16 = ($l12 + 9104) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l16, 0, 48);
__storeI64($l12 + 9176, 4607182418800017408);
__storeI64($l12 + 9168, 4607182418800017408);
__storeI64($l12 + 9160, 0);
__storeI64($l12 + 9152, 4607182418800017408);
__storeI64($l12 + 9189, 0);
__storeI64($l12 + 9184, 0);
__storeI328($l12 + 9197, 0);
F1877::run($l16, $l26, $l26, $l26);
__storeI32($l12 + 9185, $l45);
__storeI328($l12 + 9184, 1);
$t461 = __loadI64($l0 + 2816);
$l20 = $t461;
$t462 = !__ltu64($l18, $l20);
if ($t462) { break 14; }
__copy($__bloodpdfEngineM, $l37, ($l12 + 8624) & 0xFFFFFFFF, 576);
__storeI328($l12 + 4488, 22);
$l37 = ($l18 & 0xFFFFFFFF);
$t463 = __loadI32($l0 + 2808);
$l16 = $t463;
do {
$t464 = __loadI64($l0 + 2824);
$t465 = ($t464 !== 0);
if ($t465) { break 1; }
__storeI64($l12 + 18296, 0);
__storeI64($l12 + 18312, 0);
__storeI64($l12 + 18304, $l20);
__storeI32($l12 + 18296, $l16);
F255::run(($l12 + 18296) & 0xFFFFFFFF, $l20, $l20, 2988330775);
$t466 = __loadI32($l12 + 18296);
$l16 = $t466;
__storeI32($l9, $l16);
$t467 = __loadI64($l12 + 18304);
__storeI64($l9 + 8, $t467);
$t468 = __loadI64($l12 + 18312);
__storeI64($l9 + 16, $t468);
} while (false);
F1876::run(((($l16 + (__mul32($l37, 672))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l12 + 4488) & 0xFFFFFFFF);
break 21;
} while (false);
__storeI328($l12 + 9024, 0);
__storeI328($l12 + 8624, 0);
__storeI328($l12 + 8944, 0);
__storeI328($l12 + 8784, 0);
$l16 = ($l12 + 9104) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l16, 0, 48);
__storeI64($l12 + 9176, 4607182418800017408);
__storeI64($l12 + 9168, 4607182418800017408);
__storeI64($l12 + 9160, 0);
__storeI64($l12 + 9152, 4607182418800017408);
__storeI64($l12 + 9189, 0);
__storeI64($l12 + 9184, 0);
__storeI328($l12 + 9197, 0);
$l32 = 0.5;
do {
$l8 = $l26 + (-0.375);
$t469 = ($l8 < (0.5));
if ($t469) { break 1; }
$l20 = \unpack('q', \pack('e', $l8))[1];
$t470 = __ltu64(9218868437227405312, ($l20 & 9223372036854775807));
if ($t470) { break 1; }
$l32 = (($l8 > (0.5))) ? $l8 : (\unpack('e', \pack('q', ($l20 & 4602678819172646912)))[1]);
} while (false);
F1877::run($l16, $l26, $l26, $l32);
__storeI32($l12 + 9190, $l45);
__storeI328($l12 + 9189, 1);
__storeI64($l12 + 9152, 4604930618986332160);
$t471 = __loadI64($l0 + 2816);
$l20 = $t471;
$t472 = !__ltu64($l18, $l20);
if ($t472) { break 14; }
__copy($__bloodpdfEngineM, $l37, ($l12 + 8624) & 0xFFFFFFFF, 576);
__storeI328($l12 + 4488, 22);
$l37 = ($l18 & 0xFFFFFFFF);
$t473 = __loadI32($l0 + 2808);
$l16 = $t473;
do {
$t474 = __loadI64($l0 + 2824);
$t475 = ($t474 !== 0);
if ($t475) { break 1; }
__storeI64($l12 + 18296, 0);
__storeI64($l12 + 18312, 0);
__storeI64($l12 + 18304, $l20);
__storeI32($l12 + 18296, $l16);
F255::run(($l12 + 18296) & 0xFFFFFFFF, $l20, $l20, 2988330775);
$t476 = __loadI32($l12 + 18296);
$l16 = $t476;
__storeI32($l9, $l16);
$t477 = __loadI64($l12 + 18304);
__storeI64($l9 + 8, $t477);
$t478 = __loadI64($l12 + 18312);
__storeI64($l9 + 16, $t478);
} while (false);
F1876::run(((($l16 + (__mul32($l37, 672))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l12 + 4488) & 0xFFFFFFFF);
break 20;
} while (false);
$t479 = __loadI64($l0 + 2816);
$l20 = $t479;
$t480 = __ltu64($l18, $l20);
if ($t480) { break 18; }
F41::run(1494165387, 397);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F918::run(($l12 + 15360) & 0xFFFFFFFF);
$t481 = __loadI32($l12 + 14464);
$t482 = __loadI64($l12 + 14472);
$l18 = $t482;
F1113::run(($l12 + 80) & 0xFFFFFFFF, $l0, ($l12 + 12424) & 0xFFFFFFFF, (($l18 === 0)) ? 437376 : $t481, $l18, $l3);
$t483 = __loadI64($l12 + 96);
$l18 = $t483;
__storeI64($l12 + 8592, $l18);
$t484 = __loadI64($l12 + 88);
$l20 = $t484;
__storeI64($l12 + 8584, $l20);
$t485 = __loadI64($l12 + 80);
__storeI64($l12 + 8576, $t485);
break 2;
} while (false);
do {
$t486 = (($l16 & 255) !== 13);
if ($t486) { break 1; }
$t487 = __loadI64($l12 + 17248);
$l18 = $t487;
__storeI64($l12 + 8592, $l18);
$t488 = __loadI64($l12 + 17240);
__storeI64($l12 + 8584, $t488);
$t489 = __loadI64($l12 + 17232);
__storeI64($l12 + 8576, $t489);
do {
do {
$t490 = ($l18 > 0);
if ($t490) { break 1; }
$t491 = ($l18 !== -5764607523034234880);
if ($t491) { break 2; }
} while (false);
F179::run(($l12 + 8576) & 0xFFFFFFFF);
$t492 = __loadI64($l12 + 8592);
$l18 = $t492;
} while (false);
F918::run(($l12 + 15360) & 0xFFFFFFFF);
$t493 = __loadI64($l12 + 8584);
$l20 = $t493;
break 2;
} while (false);
F918::run(($l12 + 15360) & 0xFFFFFFFF);
F1878::run(($l12 + 120) & 0xFFFFFFFF, $l16, $l40);
$t494 = __loadI64($l12 + 136);
$l18 = $t494;
__storeI64($l12 + 8592, $l18);
$t495 = __loadI64($l12 + 128);
$l20 = $t495;
__storeI64($l12 + 8584, $l20);
$t496 = __loadI64($l12 + 120);
__storeI64($l12 + 8576, $t496);
} while (false);
$t497 = __loadI64($l12 + 8592);
__storeI64($l12 + 8640, $t497);
$t498 = __loadI64($l12 + 8584);
__storeI64($l12 + 8632, $t498);
$t499 = __loadI64($l12 + 8576);
__storeI64($l12 + 8624, $t499);
do {
$t500 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l20) !== 0);
if ($t500) { break 1; }
do {
$t501 = __loadI64($l12 + 8640);
$t502 = ($t501 < 1);
if ($t502) { break 1; }
F61::run(($l12 + 8576) & 0xFFFFFFFF);
} while (false);
F918::run(($l12 + 12424) & 0xFFFFFFFF);
break 18;
} while (false);
$t503 = __loadI32($l12 + 15268);
__storeI32($l12 + 9460, $t503);
$t504 = __loadI64($l12 + 14872);
__storeI64($l12 + 9408, $t504);
$t505 = __loadI64($l12 + 14880);
__storeI64($l12 + 9416, $t505);
$t506 = __loadI64($l12 + 14888);
__storeI64($l12 + 9424, $t506);
$t507 = __loadF64($l12 + 15056);
$l26 = $t507;
$t508 = __loadF64($l12 + 15072);
$l31 = $t508;
$t509 = __loadF64($l12 + 15080);
$l32 = $t509;
$t510 = __loadI328U($l12 + 15281);
$l16 = $t510;
$t511 = __loadI328U($l12 + 15340);
$l9 = $t511;
$t512 = __loadI328U($l12 + 15295);
$l40 = $t512;
$t513 = __loadI328U($l12 + 15302);
$l45 = $t513;
$t514 = __loadI328U($l12 + 15306);
$l46 = $t514;
$t515 = __loadI328U($l12 + 15305);
$l48 = $t515;
$t516 = __loadI328U($l12 + 15294);
__storeI328($l12 + 9472, $t516);
__storeI328($l12 + 9471, 0);
__storeI328($l12 + 9470, $l48);
__storeI328($l12 + 9469, $l46);
__storeI328($l12 + 9468, $l45);
__storeI328($l12 + 9466, $l40);
__storeI328($l12 + 9465, $l9);
__storeI328($l12 + 9464, $l16);
__storeI32($l12 + 9456, 0);
__storeF64($l12 + 9448, $l32);
__storeF64($l12 + 9440, $l31);
__storeF64($l12 + 9432, $l26);
__storeI328($l12 + 9467, 0);
__storeI64($l12 + 9408, 0);
__storeI64($l12 + 9416, 0);
__storeI328($l12 + 9424, 0);
__storeI32($l12 + 8336, 306681);
__storeI32($l12 + 8340, 0);
__storeI64($l12 + 8344, 1);
__storeI64($l12 + 8352, 0);
do {
$t517 = F76::run(($l12 + 8576) & 0xFFFFFFFF, ($l12 + 8336) & 0xFFFFFFFF);
$t518 = (($t517 & 1) === 0);
if ($t518) { break 1; }
$t519 = __loadI64($l12 + 8640);
$l18 = $t519;
$l20 = __shru64($l18, 56);
$t520 = __loadI64($l12 + 8632);
$l44 = $t520;
$l16 = (int)(($l18 < -6917529027641081856));
$t521 = !__ltu64(1, (($l16) ? ($l20 & 30) : $l44));
if ($t521) { break 1; }
__storeI32($l12 + 4164, 0);
__storeI64($l12 + 4176, (($l18 === 0)) ? 0 : -5764607523034234880);
$t522 = __loadI32($l12 + 8624);
__storeI32($l12 + 4160, ($l16) ? (($l12 + 8624) & 0xFFFFFFFF) : $t522);
$l18 = ($l16) ? ($l20 & 31) : $l44;
__storeI64($l12 + 4168, $l18);
F308::run(($l12 + 56) & 0xFFFFFFFF, ($l12 + 4160) & 0xFFFFFFFF, 0, __add64($l18, -1), 0, 2988330775);
$t523 = __loadI64($l12 + 56);
$l20 = $t523;
__storeI64($l12 + 18296, $l20);
$t524 = __loadI64($l12 + 72);
$l18 = $t524;
__storeI64($l12 + 18312, $l18);
$t525 = __loadI64($l12 + 64);
$l44 = $t525;
__storeI64($l12 + 18304, $l44);
__storeI64($l12 + 8568, $l18);
__storeI64($l12 + 8552, $l20);
__storeI64($l12 + 8560, $l44);
do {
do {
$t526 = ($l18 > 0);
if ($t526) { break 1; }
$t527 = ($l18 !== -5764607523034234880);
if ($t527) { break 2; }
} while (false);
F179::run(($l12 + 8552) & 0xFFFFFFFF);
} while (false);
do {
$t528 = ($l18 < 1);
if ($t528) { break 1; }
F61::run(($l12 + 18296) & 0xFFFFFFFF);
} while (false);
$l9 = 1;
$t529 = __loadI64($l12 + 8640);
$t530 = ($t529 >= 1);
if ($t530) { break 14; }
break 15;
} while (false);
$t531 = __loadI64($l12 + 8592);
$l18 = $t531;
__storeI64($l12 + 8568, $l18);
$t532 = __loadI64($l12 + 8584);
__storeI64($l12 + 8560, $t532);
$t533 = __loadI64($l12 + 8576);
__storeI64($l12 + 8552, $t533);
$t534 = ($l18 > 0);
if ($t534) { break 11; }
$t535 = ($l18 === -5764607523034234880);
if ($t535) { break 11; }
break 12;
} while (false);
F41::run(1383624221, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1383624221, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1383624221, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(112975615, 444);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(112975615, 468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1494165387, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1494165387, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1494165387, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1494165387, 349);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1494165387, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run(($l12 + 8552) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$t536 = __loadI64($l12 + 8640);
$t537 = ($t536 < 1);
if ($t537) { break 2; }
} while (false);
F61::run(($l12 + 8624) & 0xFFFFFFFF);
} while (false);
$l25 = -$l25;
$t538 = __loadI64($l12 + 8568);
__storeI64($l12 + 8616, $t538);
$t539 = __loadI64($l12 + 8560);
__storeI64($l12 + 8608, $t539);
$t540 = __loadI64($l12 + 8552);
__storeI64($l12 + 8600, $t540);
$t541 = __loadF64($l12 + 15072);
$t542 = __loadI328U($l12 + 15340);
$t543 = F1371::run($l1, $l13, ($l12 + 8600) & 0xFFFFFFFF, $l8, $t541, $t542);
$l26 = $t543;
do {
do {
$t544 = F1219::run($l1, $l13, ($l12 + 8552) & 0xFFFFFFFF);
$t545 = (($t544 & 1) === 0);
if ($t545) { break 1; }
$l16 = $l13;
break 2;
} while (false);
F238::run(($l12 + 4488) & 0xFFFFFFFF, ($l12 + 8600) & 0xFFFFFFFF, 0);
$l16 = $l13;
$t546 = __loadI32($l12 + 14272);
$t547 = __loadI64($l12 + 14280);
$t548 = __loadI3216U($l12 + 15252);
$t549 = __loadI328U($l12 + 15289);
$t550 = __loadI32($l12 + 4488);
$t551 = F1146::run($l1, $l13, $t546, $t547, $t548, $t549, $t550);
$l40 = $t551;
$t552 = ($l40 === $l13);
if ($t552) { break 1; }
$t553 = __loadF64($l12 + 15072);
$t554 = __loadI328U($l12 + 15340);
$t555 = F1371::run($l1, $l40, ($l12 + 8600) & 0xFFFFFFFF, $l8, $t553, $t554);
$l26 = $t555;
$l16 = $l40;
} while (false);
$t556 = __loadI64($l12 + 8616);
__storeI64($l37 + 16, $t556);
$t557 = __loadI64($l12 + 8608);
__storeI64($l37 + 8, $t557);
$t558 = __loadI64($l12 + 8600);
__storeI64($l37, $t558);
__storeI328($l12 + 4488, 0);
$t559 = __loadF64($l12 + 12392);
$l31 = $t559;
$t560 = __loadF64($l12 + 12400);
$l32 = $t560;
$t561 = __loadF64($l12 + 12408);
$l30 = $t561;
$t562 = __loadF64($l12 + 12416);
$l27 = $t562;
F1473::run(($l12 + 816) & 0xFFFFFFFF, ($l12 + 4488) & 0xFFFFFFFF, ($l12 + 9408) & 0xFFFFFFFF, 4294967295, 4294967295, $l16, $l26, $l24, $l25, $l23, $l31, $l32, $l30, $l27, ($l12 + 3800) & 0xFFFFFFFF, 0, 0.0, 0.0);
do {
$t563 = ($l9 === 0);
if ($t563) { break 1; }
$t564 = __loadI32($l12 + 14272);
$t565 = __loadI64($l12 + 14280);
$t566 = __loadI3216U($l12 + 15252);
$t567 = __loadI328U($l12 + 15289);
$t568 = F1146::run($l1, $l13, $t564, $t565, $t566, $t567, 32);
$l13 = $t568;
__storeI64($l12 + 8328, 0);
__storeI64($l12 + 8320, 1);
__storeI32($l12 + 8316, 0);
__storeI32($l12 + 8312, 306681);
$t569 = __loadF64($l12 + 15072);
$t570 = __loadI328U($l12 + 15340);
$t571 = F160::run($l1, $l13, ($l12 + 8312) & 0xFFFFFFFF, $l8, $t569, $t570);
$l8 = $t571;
$t572 = __loadF64($l12 + 15080);
$l26 = $t572;
F918::run(($l12 + 12424) & 0xFFFFFFFF);
__storeI328($l12 + 4520, 1);
__storeI64($l12 + 4512, 0);
__storeI64($l12 + 4504, 1);
__storeI32($l12 + 4500, 0);
__storeI32($l12 + 4496, 306681);
__storeI328($l12 + 4488, 1);
F1473::run(($l12 + 816) & 0xFFFFFFFF, ($l12 + 4488) & 0xFFFFFFFF, ($l12 + 9408) & 0xFFFFFFFF, 4294967295, 4294967295, $l13, $l8 + $l26, $l24, $l25, $l23, $l31, $l32, $l30, $l27, ($l12 + 3800) & 0xFFFFFFFF, 0, 0.0, 0.0);
break 4;
} while (false);
F918::run(($l12 + 12424) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI64($l37 + 8, 0);
__storeI64($l37, 0);
$l16 = ($l12 + 4528) & 0xFFFFFFFF;
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16 + 16, 0);
__storeI64($l16 + 24, 0);
__storeI64($l12 + 4568, -4647714812233515008);
__storeI64($l12 + 4560, -4647714812233515008);
__storeF64($l12 + 4520, $l25);
__storeF64($l12 + 4512, $l25);
__storeI64($l12 + 4576, 0);
__storeI64($l12 + 4584, 0);
__storeI32($l12 + 4592, $l45);
__storeI328($l12 + 4488, 15);
$t573 = __loadI32($l0 + 2808);
$l16 = $t573;
$l37 = ($l18 & 0xFFFFFFFF);
do {
$t574 = __loadI64($l0 + 2824);
$t575 = ($t574 !== 0);
if ($t575) { break 1; }
__storeI64($l12 + 8624, 0);
__storeI64($l12 + 8640, 0);
__storeI64($l12 + 8632, $l20);
__storeI32($l12 + 8624, $l16);
F255::run(($l12 + 8624) & 0xFFFFFFFF, $l20, $l20, 2988330775);
$t576 = __loadI32($l12 + 8624);
$l16 = $t576;
__storeI32($l9, $l16);
$t577 = __loadI64($l12 + 8632);
__storeI64($l9 + 8, $t577);
$t578 = __loadI64($l12 + 8640);
__storeI64($l9 + 16, $t578);
} while (false);
F1876::run(((($l16 + (__mul32($l37, 672))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, ($l12 + 4488) & 0xFFFFFFFF);
} while (false);
$t579 = F1140::run(($l12 + 9200) & 0xFFFFFFFF);
$l16 = $t579;
__storeI328($l12 + 4256, 8);
__storeI32($l12 + 4264, $l16);
$t580 = __loadI32($l12 + 15268);
__storeI32($l12 + 4236, $t580);
$t581 = __loadI64($l12 + 14872);
__storeI64($l12 + 4184, $t581);
$t582 = __loadI64($l12 + 14880);
__storeI64($l12 + 4192, $t582);
$t583 = __loadI64($l12 + 14888);
__storeI64($l12 + 4200, $t583);
$l8 = (\floor((($l31 * (0.45)) + (0.5)))) * (0.75);
__storeF64($l12 + 4272, $l8);
$t584 = __loadF64($l12 + 15056);
$l26 = $t584;
$t585 = __loadF64($l12 + 15072);
$l31 = $t585;
$t586 = __loadF64($l12 + 15080);
$l32 = $t586;
$t587 = __loadI328U($l12 + 15281);
$l16 = $t587;
$t588 = __loadI328U($l12 + 15340);
$l9 = $t588;
$t589 = __loadI328U($l12 + 15295);
$l37 = $t589;
$t590 = __loadI328U($l12 + 15298);
$l40 = $t590;
$t591 = __loadI328U($l12 + 15302);
$l45 = $t591;
$t592 = __loadI328U($l12 + 15306);
$l46 = $t592;
$t593 = __loadI328U($l12 + 15305);
$l48 = $t593;
$t594 = __loadI328U($l12 + 15294);
__storeI328($l12 + 4248, $t594);
__storeI328($l12 + 4247, 0);
__storeI328($l12 + 4246, $l48);
__storeI328($l12 + 4245, $l46);
__storeI328($l12 + 4244, $l45);
__storeI328($l12 + 4243, $l40);
__storeI328($l12 + 4242, $l37);
__storeI328($l12 + 4241, $l9);
__storeI328($l12 + 4240, $l16);
__storeI32($l12 + 4232, 0);
__storeF64($l12 + 4224, $l32);
__storeF64($l12 + 4216, $l31);
__storeF64($l12 + 4208, $l26);
F918::run(($l12 + 12424) & 0xFFFFFFFF);
$l16 = ((($l12 + 4184) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$t595 = __loadI64($l12 + 3816);
__storeI64($l16 + 16, $t595);
$t596 = __loadI64($l12 + 3800);
__storeI64($l16, $t596);
$t597 = __loadI64($l12 + 3808);
__storeI64($l16 + 8, $t597);
$l26 = $l25 - $l8;
$l26 = (($l26 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l26))[1]) & 9223372036854775807))) ? (0.0) : $l26) : (0.0);
$l24 = ($l25 + $l24) + (1.0);
$t598 = __loadF64($l12 + 12416);
$l31 = $t598;
$t599 = __loadF64($l12 + 12408);
$l32 = $t599;
$t600 = __loadF64($l12 + 12400);
$l30 = $t600;
$t601 = __loadF64($l12 + 12392);
$l27 = $t601;
do {
do {
$t602 = __loadI64($l12 + 4328);
$l18 = $t602;
$t603 = ($l18 > 0);
if ($t603) { break 1; }
$t604 = ($l18 !== -5764607523034234880);
if ($t604) { break 2; }
} while (false);
F179::run($l16);
} while (false);
__storeF64($l12 + 4376, $l27);
__storeI32($l12 + 4464, $l13);
__storeI64($l12 + 4456, -1);
__storeI328($l12 + 4484, 0);
__storeF64($l12 + 4368, $l23);
__storeF64($l12 + 4360, $l25);
__storeF64($l12 + 4352, $l26);
__storeF64($l12 + 4344, $l8);
__storeF64($l12 + 4336, $l24);
__storeF64($l12 + 4384, $l30);
__storeF64($l12 + 4392, $l32);
__storeF64($l12 + 4400, $l31);
__fill($__bloodpdfEngineM, ($l12 + 4408) & 0xFFFFFFFF, 0, 48);
__storeI64($l12 + 4476, -1);
__storeI64($l12 + 4468, -4294967296);
$t605 = __loadI32($l12 + 816);
$l13 = $t605;
do {
$t606 = __loadI64($l12 + 824);
$l18 = $t606;
$t607 = __loadI64($l12 + 832);
$l20 = $t607;
$t608 = __ltu64($l18, $l20);
if ($t608) { break 1; }
F68::run(($l12 + 104) & 0xFFFFFFFF, $l13, $l18, $l20, 304, 2988330775);
__storeI64($l12 + 816, 0);
$t609 = __loadI32($l12 + 104);
$l13 = $t609;
__storeI32($l12 + 816, $l13);
$t610 = __loadI64($l12 + 112);
__storeI64($l12 + 832, $t610);
} while (false);
__copy($__bloodpdfEngineM, ($l13 + (__mul32((($l18 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l12 + 4184) & 0xFFFFFFFF, 304);
__storeI64($l12 + 824, __add64($l18, 1));
} while (false);
do {
$t611 = __loadI328U($l12 + 4025);
$t612 = ($t611 !== 1);
if ($t612) { break 1; }
$t613 = __loadF64($l12 + 3952);
$t614 = __loadF64($l12 + 3984);
$t615 = __loadF64($l12 + 3976);
F1136::run($l0, $l1, $l3, 1, ($l12 + 3800) & 0xFFFFFFFF, $t613, $t614, $t615, ($l12 + 808) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, ($l12 + 840) & 0xFFFFFFFF, (($l19 === 0)) ? 437376 : $l11, $l19);
} while (false);
$l13 = 4294967295;
do {
$t616 = __loadI64($l0 + 1512);
$t617 = !__ltu64($l17, $t616);
if ($t617) { break 1; }
$t618 = __loadI32($l0 + 1504);
$t619 = __loadI32((($t618 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4);
$l13 = $t619;
} while (false);
$l16 = $l21 & 1;
$l10 = $l10 & 1;
$t620 = __loadF64($l12 + 3912);
$l8 = $t620;
$t621 = __loadF64($l12 + 3896);
$l23 = $t621;
$t622 = __loadF64($l12 + 3888);
$l24 = $t622;
F1427::run(($l12 + 40) & 0xFFFFFFFF, $l24);
$t623 = __loadF64($l12 + 48);
$l25 = $t623;
$t624 = __loadF64($l12 + 40);
$l26 = $t624;
$t625 = __loadF64($l12 + 3904);
$l31 = $t625;
F1427::run(($l12 + 24) & 0xFFFFFFFF, $l31);
$l9 = $l33 & 1;
$t626 = __loadI64($l12 + 848);
$l1 = (int)(($t626 !== 0));
$t627 = __loadI32($l2);
$l0 = $t627;
$t628 = __loadF64($l12 + 808);
$l32 = $t628;
$t629 = __loadF64($l12 + 32);
$l30 = $t629;
$t630 = __loadF64($l12 + 24);
$l27 = $t630;
do {
$t631 = __loadI64($l2 + 16);
$l18 = $t631;
$t632 = __ltu64($l14, $l18);
if ($t632) { break 1; }
F68::run(($l12 + 8) & 0xFFFFFFFF, $l0, $l14, $l18, 656, 225951231);
$t633 = __loadI32($l12 + 8);
$l0 = $t633;
$t634 = __loadI64($l12 + 16);
$l18 = $t634;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l18);
__storeI32($l2, $l0);
} while (false);
$l0 = ($l0 + (__mul32($l15, 656))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l0, ($l12 + 3824) & 0xFFFFFFFF, 208);
__storeF64($l0 + 232, $l8);
__storeF64($l0 + 224, $l31);
__storeF64($l0 + 216, $l23);
__storeF64($l0 + 208, $l24);
$t635 = __loadI64($l12 + 3800);
__storeI64($l0 + 240, $t635);
$t636 = __loadI64($l12 + 3808);
__storeI64($l0 + 248, $t636);
$t637 = __loadI64($l12 + 3816);
__storeI64($l0 + 256, $t637);
$t638 = __loadI64($l12 + 840);
__storeI64($l0 + 264, $t638);
$t639 = __loadI64($l12 + 848);
__storeI64($l0 + 272, $t639);
$t640 = __loadI64($l12 + 856);
__storeI64($l0 + 280, $t640);
$t641 = __loadI64($l12 + 816);
__storeI64($l0 + 288, $t641);
$t642 = __loadI64($l12 + 824);
__storeI64($l0 + 296, $t642);
$t643 = __loadI64($l12 + 832);
__storeI64($l0 + 304, $t643);
__storeI64($l0 + 328, $l34);
__storeI64($l0 + 320, $l19);
__storeI32($l0 + 316, $l42);
__storeI32($l0 + 312, $l11);
__fill($__bloodpdfEngineM, ($l0 + 336) & 0xFFFFFFFF, 0, 72);
__storeF64($l0 + 432, $l30);
__storeF64($l0 + 424, $l27);
__storeF64($l0 + 416, $l25);
__storeF64($l0 + 408, $l26);
__fill($__bloodpdfEngineM, ($l0 + 440) & 0xFFFFFFFF, 0, 48);
__storeI64($l0 + 528, 0);
__storeI64($l0 + 520, $l41);
__storeI64($l0 + 512, $l22);
__storeI64($l0 + 504, $l19);
__storeF64($l0 + 496, $l5);
__storeF64($l0 + 488, $l4);
__storeI64($l0 + 536, 0);
__storeI64($l0 + 544, 0);
__storeF64($l0 + 552, $l32);
__fill($__bloodpdfEngineM, ($l0 + 560) & 0xFFFFFFFF, 0, 48);
__storeI32($l0 + 637, 0);
__storeI328($l0 + 636, $l1);
__storeI32($l0 + 632, $l39);
__storeI32($l0 + 628, 0);
__storeI32($l0 + 624, $l13);
__storeI32($l0 + 620, $l7);
__storeI32($l0 + 616, $l29);
__storeI32($l0 + 612, $l38);
__storeI32($l0 + 608, $l3);
__storeI328($l0 + 641, 0);
__storeI3216($l0 + 652, 0);
__storeI328($l0 + 651, $l6);
__storeI328($l0 + 650, $l9);
__storeI328($l0 + 649, 1);
__storeI32($l0 + 645, 0);
__storeI328($l0 + 644, $l10);
__storeI328($l0 + 643, $l16);
__storeI328($l0 + 642, $l36);
__storeI64($l2 + 8, __add64($l14, 1));
} while (false);
$__bloodpdfEngineG0 = ($l12 + 18320) & 0xFFFFFFFF;
}
}
