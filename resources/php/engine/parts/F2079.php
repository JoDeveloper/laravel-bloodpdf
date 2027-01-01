<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2079 {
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
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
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
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0.0;
$l51 = 0;
$l52 = 0;
$l12 = ($__bloodpdfEngineG0 - 14272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l0 + 3608);
$l13 = $t0;
$t1 = __loadI64($l2 + 8);
$l14 = $t1;
$l15 = ($l14 & 0xFFFFFFFF);
$l16 = ($l13 + $l15) & 0xFFFFFFFF;
$t2 = ($l16 < $l13);
if ($t2) { break 1; }
do {
$t3 = ($l16 < 256);
if ($t3) { break 1; }
do {
$t4 = __loadI64($l10 + 16);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = __loadI6432U($l10);
F85::run($t6);
} while (false);
do {
$t7 = ($l14 === 0);
if ($t7) { break 1; }
$t8 = __loadI32($l2);
F1152::run(((($t8 + (__mul32($l15, 704))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
break 10;
} while (false);
F1152::run($l11);
break 9;
} while (false);
$l13 = 0;
do {
$t9 = __loadI64($l0 + 1424);
$l17 = $l3;
$t10 = !__ltu64($l17, $t9);
if ($t10) { break 1; }
$t11 = __loadI32($l0 + 1416);
$t12 = __loadI32((($t11 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t12;
} while (false);
do {
$t13 = F1160::run($l0, $l13, $l4, $l5);
$l16 = $t13;
$t14 = ($l16 === $l13);
if ($t14) { break 1; }
$t15 = __loadI64($l0 + 1424);
$l18 = $t15;
$t16 = !__ltu64($l17, $l18);
if ($t16) { break 3; }
$t17 = __loadI32($l0 + 1416);
$l13 = $t17;
do {
$t18 = __loadI64($l0 + 1432);
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l12 + 11160, 0);
__storeI64($l12 + 11152, $l18);
__storeI32($l12 + 11148, 0);
__storeI32($l12 + 11144, $l13);
F530::run(($l12 + 11144) & 0xFFFFFFFF, $l18, $l18, 225951231);
$t20 = __loadI32($l12 + 11144);
$l13 = $t20;
$t21 = __loadI64($l12 + 11152);
$l18 = $t21;
$t22 = __loadI64($l12 + 11160);
__storeI64($l0 + 1432, $t22);
__storeI64($l0 + 1424, $l18);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l13);
} while (false);
__storeI32((($l13 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
} while (false);
$t23 = __loadI64($l10 + 8);
$l19 = $t23;
$l16 = ($l0 + 1472) & 0xFFFFFFFF;
F816::run(($l12 + 392) & 0xFFFFFFFF, $l16, $l3);
$t24 = __loadI64($l12 + 408);
$l18 = $t24;
__storeI64($l12 + 4408, $l18);
$t25 = __loadI64($l12 + 400);
$l20 = $t25;
__storeI64($l12 + 4400, $l20);
$t26 = __loadI32($l12 + 396);
__storeI32($l12 + 4396, $t26);
$t27 = __loadI32($l12 + 392);
$l21 = $t27;
__storeI32($l12 + 4392, $l21);
$l13 = 0;
do {
$t28 = __loadI64($l0 + 1424);
$t29 = !__ltu64($l17, $t28);
if ($t29) { break 1; }
$t30 = __loadI32($l0 + 1416);
$t31 = __loadI32((($t30 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t31;
} while (false);
$t32 = __loadI64($l0 + 264);
$t33 = !__ltu64($l13, $t32);
if ($t33) { break 3; }
$t34 = __loadI32($l0 + 256);
$l13 = ($t34 + (__mul32($l13, 3128))) & 0xFFFFFFFF;
F142::run(($l12 + 11144) & 0xFFFFFFFF, $l13, $l4);
F143::run(($l12 + 8016) & 0xFFFFFFFF, $l13);
F510::run(($l12 + 4808) & 0xFFFFFFFF, $l13, $l4);
$t35 = __loadF64($l12 + 8032);
$l22 = $t35;
$t36 = __loadF64($l12 + 8016);
$l23 = $t36;
$t37 = __loadF64($l12 + 11160);
$l24 = $t37;
$t38 = __loadF64($l12 + 11144);
$l25 = $t38;
F1171::run(($l12 + 376) & 0xFFFFFFFF, $l0, $l1, $l3, $l13, ($l12 + 11144) & 0xFFFFFFFF, ($l12 + 8016) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l12 + 4808) & 0xFFFFFFFF);
$l26 = $l22 + ($l23 + ($l25 + $l24));
$t39 = __loadI328U((($l13 + 3035) & 0xFFFFFFFF));
$l27 = $t39;
$t40 = __loadF64($l12 + 384);
$l28 = $t40;
$t41 = __loadF64($l12 + 376);
$l8 = $t41;
do {
do {
$t42 = __loadI328U($l9);
$l29 = $t42;
$t43 = ($l29 !== 1);
if ($t43) { break 1; }
$t44 = __loadF64($l9 + 8);
$t45 = F152::run(0.0, $t44 - $l26);
$l30 = $t45;
break 2;
} while (false);
$l30 = -1.0;
$t46 = (($l27 & 255) === 14);
if ($t46) { break 1; }
F511::run(($l12 + 360) & 0xFFFFFFFF, ($l13 + 1472) & 0xFFFFFFFF, $l5);
do {
$t47 = __loadI64($l12 + 360);
$t48 = ($t47 !== 1);
if ($t48) { break 1; }
$t49 = __loadI328U((($l13 + 3037) & 0xFFFFFFFF));
$t50 = __loadI64($l12 + 368);
$t51 = F1117::run($t49, \unpack('e', \pack('q', $t50))[1], $l25, $l24, $l23, $l22);
$t52 = F1042::run($l13, $t51, $l5, $l25, $l24, $l23, $l22);
$l30 = $t52;
break 2;
} while (false);
$t53 = __loadF64($l12 + 11152);
$t54 = __loadF64($l12 + 11168);
$t55 = __loadF64($l12 + 8024);
$t56 = __loadF64($l12 + 8040);
F1172::run(($l12 + 344) & 0xFFFFFFFF, $l13, $l8, $t53, $t54, $t55, $t56);
$t57 = __loadI64($l12 + 344);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
$t59 = F1495::run($l13, $l8, ($l12 + 11144) & 0xFFFFFFFF, ($l12 + 8016) & 0xFFFFFFFF);
$t60 = F1042::run($l13, $t59, $l5, $l25, $l24, $l23, $l22);
$l30 = $t60;
} while (false);
do {
do {
$t61 = __loadI328U($l13 + 3076);
$t62 = ($t61 !== 1);
if ($t62) { break 1; }
$t63 = __loadF64($l13 + 2880);
$t64 = __loadF64($l13 + 2896);
$l31 = $t63 + ($l8 * (__fdiv($t64, (100.0))));
break 2;
} while (false);
$t65 = __loadF64($l13 + 2808);
$l31 = $t65;
} while (false);
do {
$t66 = __loadI32($l13 + 3004);
$l32 = $t66;
$t67 = ($l32 > 1);
if ($t67) { break 1; }
F511::run(($l12 + 328) & 0xFFFFFFFF, ($l13 + 2264) & 0xFFFFFFFF, $l8);
$t68 = __loadI64($l12 + 328);
$t69 = ($t68 === 0);
if ($t69) { break 7; }
} while (false);
F511::run(($l12 + 312) & 0xFFFFFFFF, ($l13 + 2264) & 0xFFFFFFFF, $l8);
$l33 = 1;
do {
do {
do {
$t70 = __loadI64($l12 + 312);
$t71 = ($t70 !== 1);
if ($t71) { break 1; }
$l34 = 1;
do {
$t72 = __loadF64($l12 + 320);
$l35 = $t72;
$t73 = (((int)(($l35 > (1.0)))) === 0);
if ($t73) { break 1; }
$l33 = __sat_u64((__fdiv(($l8 + $l31), ($l31 + $l35))));
$l34 = (__ltu64(1, $l33)) ? $l33 : 1;
} while (false);
do {
$t74 = ($l34 === 0);
if ($t74) { break 1; }
$t75 = ($l32 > 1);
if ($t75) { break 4; }
} while (false);
$t76 = ($l32 > 1);
if ($t76) { break 2; }
$l33 = 1;
$l36 = $l34;
$l35 = $l8;
$t77 = __ltu64(1, $l34);
if ($t77) { break 8; }
break 10;
} while (false);
$l35 = $l8;
$t78 = ($l32 <= 1);
if ($t78) { break 9; }
} while (false);
$l36 = $l32;
break 6;
} while (false);
$l36 = $l32;
$t79 = __ltu64($l34, $l36);
if ($t79) { break 4; }
break 5;
} while (false);
F45::run(112975615, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1231175189, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l36 = $l34;
$t80 = __ltu64($l34, 2);
if ($t80) { break 2; }
} while (false);
$t81 = F152::run(20.0, __fdiv(($l8 - ($l31 * (__u64tof((__add64($l36, -1)))))), (__u64tof($l36))));
$l35 = $t81;
$l33 = $l36;
break 2;
} while (false);
$l33 = 1;
$l35 = $l8;
} while (false);
F824::run(($l12 + 296) & 0xFFFFFFFF, $l0, $l3);
$l32 = 1;
do {
$t82 = __loadI648U($l12 + 296);
$t83 = ($t82 !== 0);
if ($t83) { break 1; }
$t84 = __loadI32($l0 + 3632);
$l32 = (int)(($t84 === $l3));
} while (false);
F825::run(($l12 + 280) & 0xFFFFFFFF, $l0, $l3);
$t85 = __loadI648U($l12 + 280);
$l34 = $t85;
do {
do {
do {
do {
do {
$l37 = (int)(($l18 < -6917529027641081856));
$l36 = ($l37) ? ((__shru64($l18, 56)) & 31) : $l20;
$t86 = ($l36 !== 4);
if ($t86) { break 1; }
$l38 = 1;
$t87 = (($l27 & 255) === 14);
if ($t87) { break 3; }
$t88 = __loadI32((($l37) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21));
$t89 = ($t88 !== 2036625250);
if ($t89) { break 2; }
break 3;
} while (false);
$l38 = 1;
$t90 = (($l27 & 255) === 14);
if ($t90) { break 3; }
} while (false);
$l38 = 0;
} while (false);
$l39 = 1;
$t91 = (($l27 & 255) === 1);
if ($t91) { break 2; }
} while (false);
$l39 = 1;
$t92 = F868::run($l13);
$t93 = $t92 & 1;
if ($t93) { break 1; }
$t94 = __loadI328U($l13 + 3048);
$t95 = $t94;
if ($t95) { break 1; }
$t96 = __loadI328U($l13 + 3047);
$t97 = $t96;
if ($t97) { break 1; }
$t98 = (($l27 & 255) === 17);
if ($t98) { break 1; }
$t99 = __loadI328U($l13 + 3095);
$t100 = $t99 & 1;
if ($t100) { break 1; }
do {
$t101 = ($l36 !== 8);
if ($t101) { break 1; }
$t102 = __loadI64(((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21));
$t103 = ($t102 !== 8387236756199926118);
if ($t103) { break 1; }
$l39 = 1;
break 2;
} while (false);
$l39 = 1;
$t104 = __loadI328U($l13 + 3087);
$t105 = $t104;
if ($t105) { break 1; }
$t106 = __loadI328U($l13 + 3036);
$t107 = (($t106 & 6) === 2);
if ($t107) { break 1; }
$t108 = $l7 & 255;
if ($t108) { break 1; }
$t109 = __loadI32($l0 + 3636);
$l39 = ((int)(__ltu64(1, $l33))) | (((int)((($l27 & 255) === 14))) | ((int)(($t109 === $l3))));
} while (false);
$l7 = 0;
$l40 = 1;
do {
$t110 = __loadI64($l0 + 1624);
$l20 = $t110;
$t111 = !__ltu64($l17, $l20);
if ($t111) { break 1; }
$t112 = __loadI32($l0 + 1616);
$l41 = $t112;
$t113 = __loadI32((((($l41 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l37 = $t113;
$t114 = ($l37 === 4294967295);
if ($t114) { break 1; }
do {
do {
$t115 = !__ltu64($l37, $l20);
if ($t115) { break 1; }
$l40 = 0;
$l7 = ($l41 + (__mul32($l37, 28))) & 0xFFFFFFFF;
$t116 = __loadI32((($l7 + 8) & 0xFFFFFFFF));
$t117 = ($t116 === 4294967295);
if ($t117) { break 2; }
$l7 = 0;
break 3;
} while (false);
F48::run(1231175189, 322);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t118 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$l7 = (int)(($t118 === 2));
} while (false);
do {
do {
do {
$t119 = ($l19 !== 0);
if ($t119) { break 1; }
$t120 = ($l33 !== 1);
if ($t120) { break 1; }
$t121 = (($l7 & ((int)(($l29 === 0)))) === 0);
if ($t121) { break 1; }
$t122 = $l32 | ((int)(($l34 !== 0)));
if ($t122) { break 1; }
$l41 = 0;
$t123 = __loadI328U($l13 + 3055);
$t124 = ($t123 > 1);
if ($t124) { break 2; }
$t125 = __loadF64($l13 + 2840);
$t126 = ($t125 != (0.0));
if ($t126) { break 2; }
$t127 = __loadF64($l13 + 2968);
$t128 = ($t127 != (0.0));
if ($t128) { break 2; }
$t129 = __loadF64($l13 + 2832);
$t130 = ($t129 != (0.0));
if ($t130) { break 2; }
$t131 = __loadI328U($l13 + 3101);
$t132 = $t131;
if ($t132) { break 2; }
$t133 = __loadI64((($l13 + 2680) & 0xFFFFFFFF));
$t134 = ($t133 !== 0);
if ($t134) { break 2; }
$t135 = __loadI328U($l13 + 3097);
$t136 = $t135;
if ($t136) { break 2; }
$t137 = __loadI328U($l13 + 3104);
$t138 = $t137;
if ($t138) { break 2; }
$t139 = __loadI328U($l13 + 3105);
$t140 = $t139;
if ($t140) { break 2; }
$t141 = __loadI328U($l13 + 3106);
$t142 = $t141;
if ($t142) { break 2; }
$t143 = __loadI328U($l13 + 3098);
$t144 = ($t143 === 6);
if ($t144) { break 2; }
do {
$t145 = (($l27 & 255) !== 18);
if ($t145) { break 1; }
$t146 = __loadI328U($l13 + 3069);
$t147 = $t146;
if ($t147) { break 3; }
} while (false);
$t148 = __loadI328U($l13 + 3062);
$t149 = $t148;
if ($t149) { break 2; }
$t150 = __loadI328U($l13 + 3065);
$t151 = $t150;
if ($t151) { break 2; }
$t152 = __loadI32($l13 + 3008);
$t153 = $t152;
if ($t153) { break 2; }
$t154 = __loadI32($l0 + 3604);
$t155 = (__s32($t154) > __s32(4294967295));
if ($t155) { break 2; }
F548::run(($l12 + 264) & 0xFFFFFFFF, ($l0 + 872) & 0xFFFFFFFF, $l3);
$t156 = __loadI648U($l12 + 264);
$t157 = ($t156 !== 0);
if ($t157) { break 2; }
F548::run(($l12 + 248) & 0xFFFFFFFF, ($l0 + 1000) & 0xFFFFFFFF, $l3);
$t158 = __loadI648U($l12 + 248);
$t159 = ($t158 !== 0);
if ($t159) { break 2; }
F548::run(($l12 + 232) & 0xFFFFFFFF, ($l0 + 744) & 0xFFFFFFFF, $l3);
$t160 = __loadI648U($l12 + 232);
$t161 = ($t160 !== 0);
if ($t161) { break 2; }
do {
$l20 = __add64($l36, -6);
$t162 = __ltu64(2, $l20);
if ($t162) { break 1; }
$l27 = (($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21;
do {
do {
do {
$t163 = ($l20 & 0xFFFFFFFF);
if ($t163 === 0) { break 3; } elseif ($t163 === 1) { break 1; } elseif ($t163 === 2) { break 2; } else { break 3; }
} while (false);
$t164 = __loadI6432U(((((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21) + 3) & 0xFFFFFFFF));
$t165 = __loadI6432U($l27);
$l20 = ($t164 << (32 & 63)) | $t165;
$l41 = ((int)(($l20 !== 8317138478814225764))) & ((int)(($l20 !== 8751164148549514611)));
break 5;
} while (false);
$t166 = __loadI64($l27);
$t167 = ($t166 !== 8387236756199926118);
if ($t167) { break 2; }
break 4;
} while (false);
$t168 = __loadI6432U(((((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21) + 2) & 0xFFFFFFFF));
$t169 = __loadI6432U($l27);
$t170 = ((($t168 << (32 & 63)) | $t169) === 7957707110105773410);
if ($t170) { break 3; }
} while (false);
$l41 = 1;
break 2;
} while (false);
$l37 = 1;
$l41 = 0;
$t171 = $l29;
if ($t171) { break 2; }
} while (false);
F511::run(($l12 + 216) & 0xFFFFFFFF, ($l13 + 1472) & 0xFFFFFFFF, $l5);
$t172 = __loadI64($l12 + 216);
$l37 = (int)(($t172 !== 0));
} while (false);
$l27 = 1;
do {
$t173 = $l39;
if ($t173) { break 1; }
do {
$t174 = ($l36 !== 4);
if ($t174) { break 1; }
$t175 = __loadI32(((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21));
$t176 = ($t175 === 1819112552);
if ($t176) { break 2; }
} while (false);
$l27 = 0;
} while (false);
$l39 = (int)(($l24 > (0.0)));
$l29 = $l27 | ((int)(($l22 > (0.0))));
$l42 = (int)(($l25 > (0.0)));
$l43 = $l27 | ((int)(($l23 > (0.0))));
$t177 = __loadF64($l12 + 11168);
$l22 = $t177;
$t178 = __loadF64($l12 + 8040);
$l24 = $t178;
$t179 = F155::run($l13);
$l44 = $t179;
$l7 = 0;
do {
$t180 = ($l36 !== 2);
if ($t180) { break 1; }
$t181 = __loadI3216U(((($l18 < -6917529027641081856)) ? (($l12 + 4392) & 0xFFFFFFFF) : $l21));
$l7 = $l40 & ((int)(($t181 === 29288)));
} while (false);
$l21 = $l39 | $l29;
$l39 = $l42 | $l43;
$t182 = __loadI328U($l13 + 3055);
$l13 = $t182;
do {
$t183 = ($l18 < 1);
if ($t183) { break 1; }
F64::run(($l12 + 4392) & 0xFFFFFFFF);
} while (false);
$t184 = __loadI64($l12 + 11168);
__storeI64($l12 + 3984, $t184);
$t185 = __loadI64($l12 + 11160);
__storeI64($l12 + 3976, $t185);
$t186 = __loadI64($l12 + 11152);
__storeI64($l12 + 3968, $t186);
$t187 = __loadI64($l12 + 11144);
__storeI64($l12 + 3960, $t187);
$t188 = __loadI64($l12 + 8016);
__storeI64($l12 + 3992, $t188);
$t189 = __loadI64($l12 + 8024);
__storeI64($l12 + 4000, $t189);
$t190 = __loadI64($l12 + 8032);
__storeI64($l12 + 4008, $t190);
$t191 = __loadI64($l12 + 8040);
__storeI64($l12 + 4016, $t191);
$t192 = __loadI64($l12 + 4808);
__storeI64($l12 + 4024, $t192);
$t193 = __loadI64($l12 + 4816);
__storeI64($l12 + 4032, $t193);
$t194 = __loadI64($l12 + 4824);
__storeI64($l12 + 4040, $t194);
$t195 = __loadI64($l12 + 4832);
__storeI64($l12 + 4048, $t195);
__storeF64($l12 + 4112, $l30);
__storeF64($l12 + 4104, $l26);
$l23 = $l23 + $l25;
__storeF64($l12 + 4096, $l23);
$l25 = $l24 + $l22;
__storeF64($l12 + 4088, $l25);
__storeF64($l12 + 4080, $l28);
__storeI328($l12 + 4152, $l37);
__storeI328($l12 + 4162, (int)(($l34 !== 0)));
__storeI328($l12 + 4160, $l41);
__storeI328($l12 + 4159, $l7);
__storeI328($l12 + 4158, $l38);
__storeI328($l12 + 4156, $l21 & 1);
__storeI328($l12 + 4155, $l39 & 1);
__storeI328($l12 + 4154, $l27);
__storeI328($l12 + 4153, $l44 & 1);
__storeF64($l12 + 4144, $l31);
__storeI328($l12 + 4161, $l32);
$t196 = __loadI64($l9 + 8);
__storeI64($l12 + 4064, $t196);
$t197 = __loadI64($l9);
__storeI64($l12 + 4056, $t197);
__storeI328($l12 + 4157, (int)((($l13 & 255) === 0)));
__storeI64($l12 + 4128, $l33);
__storeF64($l12 + 4136, $l35);
__storeF64($l12 + 4072, $l8);
$l22 = (__ltu64(1, $l33)) ? $l35 : $l8;
__storeF64($l12 + 4120, $l22);
F884::run(($l12 + 192) & 0xFFFFFFFF, $l16, $l3, $l6);
$t198 = __loadI64($l12 + 208);
$l18 = $t198;
__storeI64($l12 + 3952, $l18);
$t199 = __loadI64($l12 + 200);
__storeI64($l12 + 3944, $t199);
$t200 = __loadI64($l12 + 192);
__storeI64($l12 + 3936, $t200);
do {
$t201 = ($l7 === 0);
if ($t201) { break 1; }
do {
$t202 = __loadI64($l10 + 16);
$t203 = ($t202 === 0);
if ($t203) { break 1; }
$t204 = __loadI6432U($l10);
F85::run($t204);
} while (false);
do {
$t205 = ($l14 === 0);
if ($t205) { break 1; }
$t206 = __loadI32($l2);
F2090::run($l0, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, ((($t206 + (__mul32($l15, 704))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
$t207 = ($l18 < 1);
if ($t207) { break 3; }
F64::run(($l12 + 3936) & 0xFFFFFFFF);
break 3;
} while (false);
F2090::run($l0, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, $l11);
$t208 = ($l18 < 1);
if ($t208) { break 2; }
F64::run(($l12 + 3936) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
$t209 = __loadI64($l0 + 1424);
$t210 = !__ltu64($l17, $t209);
if ($t210) { break 1; }
$t211 = __loadI32($l0 + 1416);
$t212 = __loadI32((($t211 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t212;
} while (false);
$t213 = __loadI64($l0 + 264);
$l34 = $t213;
$l36 = $l7;
$l38 = 4294967295;
do {
do {
do {
do {
do {
do {
do {
$l21 = (int)(($l14 === 0));
$t214 = ($l21 === 0);
if ($t214) { break 1; }
$l29 = 4294967295;
break 2;
} while (false);
$t215 = !__ltu64($l36, $l34);
if ($t215) { break 2; }
$l29 = 4294967295;
$t216 = __loadI32($l0 + 256);
$l13 = ($t216 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t217 = __loadI328U((($l13 + 3087) & 0xFFFFFFFF));
$t218 = $t217;
if ($t218) { break 1; }
$l29 = 4294967295;
$l38 = 4294967295;
do {
$l13 = ($l13 + 3036) & 0xFFFFFFFF;
$t219 = __loadI328U($l13);
$t220 = (($t219 & 6) === 2);
if ($t220) { break 1; }
$l38 = 4294967295;
$t221 = __loadI32($l2);
$l9 = ($t221 + (__mul32($l15, 704))) & 0xFFFFFFFF;
$t222 = __loadI328U((($l9 + 4294967291) & 0xFFFFFFFF));
$t223 = $t222;
if ($t223) { break 1; }
$t224 = __loadI32((($l9 + 4294967232) & 0xFFFFFFFF));
F548::run(($l12 + 176) & 0xFFFFFFFF, ($l0 + 872) & 0xFFFFFFFF, $t224);
do {
$t225 = __loadI64($l12 + 176);
$l14 = $t225;
$t226 = (($l14 & 255) !== 1);
if ($t226) { break 1; }
$l38 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$t227 = __loadI32((($l9 + 4294967260) & 0xFFFFFFFF));
$l38 = $t227;
} while (false);
$t228 = __loadI328U($l13);
$t229 = (($t228 & 6) === 2);
if ($t229) { break 1; }
$t230 = __loadI32($l2);
$l13 = ($t230 + (__mul32($l15, 704))) & 0xFFFFFFFF;
$t231 = __loadI328U((($l13 + 4294967290) & 0xFFFFFFFF));
$t232 = $t231;
if ($t232) { break 1; }
$t233 = __loadI32((($l13 + 4294967232) & 0xFFFFFFFF));
F548::run(($l12 + 160) & 0xFFFFFFFF, ($l0 + 1000) & 0xFFFFFFFF, $t233);
do {
$t234 = __loadI64($l12 + 160);
$l14 = $t234;
$t235 = (($l14 & 255) !== 1);
if ($t235) { break 1; }
$l29 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$t236 = __loadI32((($l13 + 4294967264) & 0xFFFFFFFF));
$l29 = $t236;
} while (false);
$t237 = !__ltu64($l36, $l34);
if ($t237) { break 2; }
do {
do {
$t238 = __loadI32($l0 + 256);
$l13 = __mul32($l7, 3128);
$l9 = ($t238 + $l13) & 0xFFFFFFFF;
$t239 = __loadI328U((($l9 + 3108) & 0xFFFFFFFF));
$t240 = $t239;
if ($t240) { break 1; }
$l37 = 0;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 808) & 0xFFFFFFFF, $l9, 3128);
F135::run(($l12 + 808) & 0xFFFFFFFF);
$t241 = F1173::run($l0, $l3, ($l12 + 808) & 0xFFFFFFFF, $l8, $l37, ($l37) ? $l30 : (0.0));
$l37 = $t241;
F807::run(($l12 + 808) & 0xFFFFFFFF);
$t242 = __loadI64($l0 + 264);
$t243 = !__ltu64($l36, $t242);
if ($t243) { break 4; }
} while (false);
$t244 = __loadI32($l0 + 256);
$t245 = F1174::run($l0, ($t244 + $l13) & 0xFFFFFFFF, $l3);
$l43 = $t245;
$t246 = __loadI64($l0 + 264);
$t247 = !__ltu64($l36, $t246);
if ($t247) { break 4; }
$t248 = __loadI32($l0 + 3604);
$l44 = $t248;
$l42 = 0;
do {
$t249 = __loadI32($l0 + 256);
$l13 = ($t249 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t250 = __loadI32($l13 + 3008);
$l9 = $t250;
$t251 = ($l9 === 0);
if ($t251) { break 1; }
do {
$t252 = __loadI328U($l13 + 3112);
$t253 = $t252;
if ($t253) { break 1; }
$t254 = __loadI328U($l13 + 3113);
$t255 = ($t254 !== 1);
if ($t255) { break 2; }
$t256 = __loadI328U($l13 + 3114);
$t257 = ($t256 !== 1);
if ($t257) { break 2; }
} while (false);
__storeI32($l0 + 3604, $l9);
$l42 = 1;
} while (false);
$l6 = 1;
$t258 = (($l41 & ($l37 ^ 1)) !== 1);
if ($t258) { break 5; }
$t259 = ($l38 !== 4294967295);
if ($t259) { break 5; }
$t260 = ($l29 !== 4294967295);
if ($t260) { break 5; }
do {
do {
$t261 = $l21;
if ($t261) { break 1; }
$t262 = __loadI32($l2);
$t263 = F2091::run($l0, $l1, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, ((($t262 + (__mul32($l15, 704))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
$t264 = $t263 & 1;
if ($t264) { break 2; }
break 7;
} while (false);
$t265 = F2091::run($l0, $l1, $l3, ($l12 + 3960) & 0xFFFFFFFF, $l5, ($l12 + 3936) & 0xFFFFFFFF, $l11);
$t266 = (($t265 & 1) === 0);
if ($t266) { break 6; }
} while (false);
do {
$t267 = ($l18 < 1);
if ($t267) { break 1; }
F64::run(($l12 + 3936) & 0xFFFFFFFF);
} while (false);
do {
$t268 = __loadI64($l10 + 16);
$t269 = ($t268 === 0);
if ($t269) { break 1; }
$t270 = __loadI6432U($l10);
F85::run($t270);
} while (false);
F1191::run($l0, $l43);
F1192::run($l0, 0);
break 6;
} while (false);
F48::run(112975615, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l12 + 800, 0);
__storeI64($l12 + 792, 0);
__storeI64($l12 + 784, 0);
__storeI64($l12 + 760, 0);
__storeI64($l12 + 768, 0);
__storeI64($l12 + 776, 0);
__storeF64($l12 + 728, $l23);
$t271 = __loadI64($l10);
__storeI64($l12 + 736, $t271);
$t272 = __loadI64($l10 + 8);
__storeI64($l12 + 744, $t272);
$t273 = __loadI64($l10 + 16);
__storeI64($l12 + 752, $t273);
$t274 = __loadI64($l0 + 3184);
$l14 = $t274;
$t275 = __loadI64($l0 + 3208);
$l34 = $t275;
$l41 = 21;
do {
do {
$t276 = F486::run($l16, $l3, 1228824);
$t277 = $t276 & 1;
if ($t277) { break 1; }
$l40 = 1;
break 2;
} while (false);
$t278 = F1334::run($l16, $l3, 1228704);
$l9 = $t278 & 1;
do {
do {
$t279 = F1989::run($l16, $l3, 1228776);
$l18 = $t279;
$t280 = (($l18 & 255) !== 1);
if ($t280) { break 1; }
$l6 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$l6 = 1;
$t281 = ($l9 === 0);
if ($t281) { break 1; }
$l13 = 4294967295;
do {
$t282 = __loadI64($l0 + 1624);
$l18 = $t282;
$t283 = !__ltu64($l17, $l18);
if ($t283) { break 1; }
$t284 = __loadI32($l0 + 1616);
$t285 = __loadI32((((($t284 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l13 = $t285;
} while (false);
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t286 = ($l13 === 4294967295);
if ($t286) { break 3; }
do {
$t287 = !__ltu64($l13, $l18);
if ($t287) { break 1; }
do {
$t288 = __loadI32($l0 + 1616);
$l10 = ($t288 + (__mul32($l13, 28))) & 0xFFFFFFFF;
$t289 = __loadI328U((($l10 + 26) & 0xFFFFFFFF));
$t290 = ($t289 !== 1);
if ($t290) { break 1; }
$t291 = F486::run($l16, $l13, 1247760);
$t292 = (($t291 & 1) === 0);
if ($t292) { break 1; }
$l13 = ($l6 + 1) & 0xFFFFFFFF;
$t293 = (__s32($l13) < __s32($l6));
if ($t293) { break 4; }
$l6 = $l13;
} while (false);
$t294 = __loadI32((($l10 + 8) & 0xFFFFFFFF));
$l13 = $t294;
continue 2;
} while (false);
break;
}
F48::run(112975615, 463);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(112975615, 477);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l40 = ($l9) ? 4294967295 : 1;
F673::run(($l12 + 672) & 0xFFFFFFFF, $l16, $l3, 1246104);
$t295 = __loadI328U($l12 + 672);
$t296 = ($t295 === 0);
if ($t296) { break 1; }
$t297 = __loadI64($l12 + 696);
__storeI64($l12 + 720, $t297);
$t298 = __loadI64($l12 + 688);
__storeI64($l12 + 712, $t298);
$t299 = __loadI64($l12 + 680);
__storeI64($l12 + 704, $t299);
F65::run(($l12 + 136) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF);
$t300 = __loadI64($l12 + 152);
$l18 = $t300;
$t301 = __loadI64($l12 + 144);
$l20 = $t301;
$t302 = __loadI32($l12 + 140);
$l10 = $t302;
$t303 = __loadI32($l12 + 136);
$l13 = $t303;
do {
$t304 = __loadI64($l12 + 720);
$t305 = ($t304 < 1);
if ($t305) { break 1; }
F64::run(($l12 + 704) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 652, $l10);
__storeI32($l12 + 648, $l13);
__storeI64($l12 + 664, $l18);
__storeI64($l12 + 656, $l20);
do {
do {
do {
do {
do {
do {
$l10 = (int)(($l18 < -6917529027641081856));
$t306 = ((($l10) ? ((__shru64($l18, 56)) & 31) : $l20) !== 1);
if ($t306) { break 1; }
$t307 = __loadI328U((($l10) ? (($l12 + 648) & 0xFFFFFFFF) : $l13));
$l13 = $t307;
do {
$t308 = ($l18 < 1);
if ($t308) { break 1; }
F64::run(($l12 + 648) & 0xFFFFFFFF);
} while (false);
$l41 = 6;
$l13 = ($l13 + 4294967247) & 0xFFFFFFFF;
$t309 = ((($l13 << (5 & 31)) & 0xFFFFFFFF) | (($l13 & 248) >> (3 & 31))) & 255;
if ($t309 === 0) { break 6; } elseif ($t309 === 1) { break 2; } elseif ($t309 === 2) { break 3; } elseif ($t309 === 3) { break 5; } elseif ($t309 === 4) { break 2; } elseif ($t309 === 5) { break 2; } elseif ($t309 === 6) { break 7; } elseif ($t309 === 7) { break 4; } else { break 2; }
} while (false);
$t310 = ($l18 < 1);
if ($t310) { break 6; }
F64::run(($l12 + 648) & 0xFFFFFFFF);
} while (false);
$l41 = 21;
break 5;
} while (false);
$l41 = 7;
break 4;
} while (false);
$l41 = 8;
break 3;
} while (false);
$l41 = 9;
break 2;
} while (false);
$l41 = 4;
} while (false);
$l11 = 0;
do {
$t311 = F486::run($l16, $l3, 1228656);
$l13 = $t311 & 1;
$t312 = ($l13 === 0);
if ($t312) { break 1; }
$t313 = F1334::run($l16, $l3, 1228800);
$l11 = $t313 ^ 1;
} while (false);
$t314 = F486::run($l16, $l3, 1238632);
$l45 = $t314;
do {
do {
$t315 = ($l13 === 0);
if ($t315) { break 1; }
$l13 = 4294967295;
do {
$t316 = __loadI64($l0 + 1624);
$l18 = $t316;
$t317 = !__ltu64($l17, $l18);
if ($t317) { break 1; }
$t318 = __loadI32($l0 + 1616);
$t319 = __loadI32((((($t318 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l13 = $t319;
} while (false);
$l9 = 4294967295;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t320 = ($l13 === 4294967295);
if ($t320) { break 2; }
$t321 = !__ltu64($l13, $l18);
if ($t321) { break 4; }
do {
$t322 = __loadI32($l0 + 1616);
$l10 = ($t322 + (__mul32($l13, 28))) & 0xFFFFFFFF;
$t323 = __loadI328U((($l10 + 26) & 0xFFFFFFFF));
$t324 = ($t323 !== 1);
if ($t324) { break 1; }
$l9 = (($l9 === 4294967295)) ? $l13 : $l9;
$t325 = F486::run($l16, $l13, 1228680);
$t326 = $t325 & 1;
if ($t326) { break 4; }
} while (false);
$t327 = __loadI32((($l10 + 8) & 0xFFFFFFFF));
$l13 = $t327;
continue 1;
}
} while (false);
F2092::run($l0, ($l12 + 760) & 0xFFFFFFFF, $l1, $l7, $l11 ^ 1, ($l12 + 3936) & 0xFFFFFFFF);
$t328 = __loadI64($l0 + 264);
$t329 = !__ltu64($l36, $t328);
if ($t329) { break 3; }
$t330 = __loadI32($l0 + 256);
$l13 = ($t330 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
F1114::run(($l12 + 616) & 0xFFFFFFFF, $l1, $l13);
__storeI328($l12 + 615, 0);
F1115::run(($l12 + 760) & 0xFFFFFFFF, $l1, 1228728, $l13, $l7, 0, ($l12 + 3936) & 0xFFFFFFFF, 0, 1, ($l12 + 616) & 0xFFFFFFFF, ($l12 + 615) & 0xFFFFFFFF);
break 4;
} while (false);
$t331 = ($l11 | ((int)(($l13 === $l9)))) & 1;
if ($t331) { break 3; }
__storeI64($l12 + 600, 0);
__storeI64($l12 + 592, 0);
__storeI64($l12 + 584, 0);
F694::run($l0, $l1, $l13, $l22, $l30, ($l12 + 3936) & 0xFFFFFFFF, 0, 0.0, ($l12 + 584) & 0xFFFFFFFF);
$t332 = __loadI64($l12 + 600);
$l20 = $t332;
$t333 = __loadI64($l12 + 592);
$l46 = $t333;
$l18 = $l46;
$t334 = __loadI32($l12 + 584);
$l9 = $t334;
$l10 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t335 = ($l18 === 0);
if ($t335) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 480) & 0xFFFFFFFF, $l10, 104);
$t336 = __loadF64($l12 + 480);
$t337 = __loadF64($l12 + 488);
F113::run($l0, ($l12 + 480) & 0xFFFFFFFF, $l25 - $t336, $l23 - $t337);
$l18 = __add64($l18, -1);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
$t338 = __loadF64($l12 + 504);
$l23 = $l23 + $t338;
F114::run(($l12 + 784) & 0xFFFFFFFF, ($l12 + 480) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t339 = __loadI64(0 + 1298392);
$l18 = $t339;
$l47 = $l18 & 4294967295;
__storeI64(0 + 1298392, ((($l47 === 4294967295)) ? 4294967295 : (__add64($l47, 1))) | ($l18 & -4294967296));
__storeF64($l12 + 728, $l23);
F154::run($l9, ($l9) ? ((($l20 === 0)) ? $l46 : 0) : $l46, $l20);
__storeI6432(0 + 1298392, $l18);
break 4;
} while (false);
F48::run(112975615, 574);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(112975615, 627);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = 4294967295;
} while (false);
do {
$t340 = F486::run($l16, $l3, 1228680);
$t341 = (($t340 & 1) === 0);
if ($t341) { break 1; }
F485::run(($l12 + 120) & 0xFFFFFFFF, $l16, $l3);
$t342 = __loadI64($l12 + 120);
$l18 = $t342;
$t343 = (($l18 & 255) !== 1);
if ($t343) { break 1; }
$l9 = 0;
do {
$l10 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
$t344 = F486::run($l16, $l10, 1228656);
$t345 = (($t344 & 1) === 0);
if ($t345) { break 1; }
$t346 = F1334::run($l16, $l10, 1228800);
$l9 = $t346;
} while (false);
$t347 = F486::run($l16, $l10, 1228656);
$t348 = (($t347 & 1) === 0);
if ($t348) { break 1; }
F2092::run($l0, ($l12 + 760) & 0xFFFFFFFF, $l1, $l7, $l9, ($l12 + 3936) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t349 = __loadI64($l0 + 264);
$t350 = !__ltu64($l36, $t349);
if ($t350) { break 1; }
$t351 = __loadI32($l0 + 256);
$l10 = ($t351 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t352 = __loadI328U((($l10 + 3035) & 0xFFFFFFFF));
$t353 = ($t352 !== 18);
if ($t353) { break 4; }
$t354 = __loadI328U((($l10 + 3069) & 0xFFFFFFFF));
$t355 = ($t354 !== 1);
if ($t355) { break 4; }
$t356 = $l21;
if ($t356) { break 2; }
$t357 = __loadI32($l2);
$l10 = ($t357 + (__mul32($l15, 704))) & 0xFFFFFFFF;
do {
do {
$t358 = F1989::run($l16, $l3, 1238944);
$l18 = $t358;
$t359 = (($l18 & 255) !== 1);
if ($t359) { break 1; }
$l48 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$t360 = __loadI32((($l10 + 4294967244) & 0xFFFFFFFF));
$l48 = $t360;
} while (false);
$t361 = __loadI328U((($l10 + 4294967279) & 0xFFFFFFFF));
$l9 = $t361;
break 3;
} while (false);
F48::run(112975615, 759);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t362 = F1989::run($l16, $l3, 1238944);
$l18 = $t362;
$l48 = ((($l18 & 255) === 0)) ? 1 : (((__shru64($l18, 32)) & 0xFFFFFFFF));
$l9 = 21;
} while (false);
$l10 = 0;
do {
$t363 = __loadI64($l0 + 1424);
$t364 = !__ltu64($l17, $t363);
if ($t364) { break 1; }
$t365 = __loadI32($l0 + 1416);
$t366 = __loadI32((($t365 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t366;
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
$t367 = __loadI64($l0 + 264);
$l18 = $t367;
$t368 = !__ltu64($l10, $l18);
if ($t368) { break 1; }
$t369 = __loadI32($l0 + 256);
$l7 = $t369;
__copy($__bloodpdfEngineM, ($l12 + 8016) & 0xFFFFFFFF, ($l7 + (__mul32($l10, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l12 + 8016) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l12 + 11144) & 0xFFFFFFFF, ($l12 + 8016) & 0xFFFFFFFF, 3128);
$t370 = __loadI328U($l12 + 14212);
$l16 = $t370;
F548::run(($l12 + 104) & 0xFFFFFFFF, ($l0 + 744) & 0xFFFFFFFF, $l3);
$t371 = __loadI64($l12 + 104);
$l36 = $t371;
$l10 = ((($l36 & 255) === 0)) ? $l10 : (((__shru64($l36, 32)) & 0xFFFFFFFF));
$t372 = !__ltu64($l10, $l18);
if ($t372) { break 2; }
$l16 = ((($l9 & 255) !== 21)) ? ((($l16 === 4)) ? $l9 : $l16) : $l16;
__copy($__bloodpdfEngineM, ($l12 + 8016) & 0xFFFFFFFF, ($l7 + (__mul32($l10, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l12 + 8016) & 0xFFFFFFFF);
do {
$t373 = __loadI328U($l12 + 11102);
$l9 = $t373;
$t374 = $l9;
if ($t374) { break 1; }
$t375 = $l16 & 255;
if ($t375) { break 1; }
F807::run(($l12 + 8016) & 0xFFFFFFFF);
F807::run(($l12 + 11144) & 0xFFFFFFFF);
break 11;
} while (false);
$t376 = __loadI328U($l12 + 14248);
$l49 = $t376;
$t377 = __loadI32($l12 + 9968);
$t378 = __loadI64($l12 + 9976);
$t379 = __loadI3216U($l12 + 11028);
$t380 = __loadI328U($l12 + 11065);
$t381 = F1102::run($l1, $t377, $t378, $t379, $t380, 100.0);
$l10 = $t381;
$t382 = __loadI32($l12 + 11044);
$l7 = $t382;
$t383 = __loadF64($l12 + 10824);
$l23 = $t383;
$t384 = F117::run($l1, $l10, $l23);
$l35 = $t384;
$t385 = F118::run($l1, $l10, $l23);
$l31 = $t385;
$t386 = F1103::run($l1, $l10, ($l12 + 8016) & 0xFFFFFFFF);
$l24 = $t386;
F1114::run(($l12 + 7984) & 0xFFFFFFFF, $l1, ($l12 + 11144) & 0xFFFFFFFF);
do {
do {
do {
$t387 = $l9;
if ($t387) { break 1; }
do {
$t388 = __loadI64($l12 + 13160);
$l18 = $t388;
$t389 = __loadI64($l12 + 13152);
$t390 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $t389) === 0);
if ($t390) { break 1; }
$l9 = $l49 & 255;
F1350::run(($l12 + 7936) & 0xFFFFFFFF, $l0, $l1, ((($l12 + 11144) & 0xFFFFFFFF) + 2000) & 0xFFFFFFFF, $l23, $l7, (int)(($l9 !== 0)), 0.0, 0.0, 1);
$t391 = __loadI328U($l12 + 7936);
$t392 = ($t391 === 0);
if ($t392) { break 1; }
$t393 = __loadF64($l12 + 7976);
$l23 = $t393;
$t394 = __loadF64($l12 + 7968);
$l35 = $t394;
F807::run(($l12 + 11144) & 0xFFFFFFFF);
F784::run(($l12 + 4808) & 0xFFFFFFFF);
__storeI328($l12 + 7843, 3);
$t395 = F139::run($l0, ($l12 + 4808) & 0xFFFFFFFF);
$l16 = $t395;
__storeF64($l12 + 4416, ($l9) ? (5.25) : (0.0));
__storeI64($l12 + 4408, 0);
__storeF64($l12 + 4400, ($l9) ? (0.0) : (5.25));
__storeI64($l12 + 4392, 0);
__fill($__bloodpdfEngineM, ((($l12 + 4392) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF, 0, 64);
$t396 = F144::run(($l0 + 2000) & 0xFFFFFFFF, ($l12 + 4392) & 0xFFFFFFFF);
$l9 = $t396;
__storeI64($l12 + 4368, 0);
__storeI64($l12 + 4360, 0);
__storeF64($l12 + 4384, $l23);
__storeF64($l12 + 4376, $l35);
__storeI64($l12 + 4576, 0);
__storeI64($l12 + 4584, 0);
__storeI64($l12 + 4592, 0);
F145::run(($l12 + 4704) & 0xFFFFFFFF, 13, ($l12 + 4360) & 0xFFFFFFFF, $l16, $l9, 0, 0, ($l12 + 4576) & 0xFFFFFFFF);
$t397 = F147::run(($l12 + 4704) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l18 = $t397;
$t398 = __loadI64($l0 + 3088);
$l36 = $t398;
$t399 = !__ltu64($l18, $l36);
if ($t399) { break 7; }
$l16 = ($l12 + 7944) & 0xFFFFFFFF;
$t400 = __loadI32($l0 + 3080);
$l9 = $t400;
do {
$t401 = __loadI64($l0 + 3096);
$t402 = ($t401 !== 0);
if ($t402) { break 1; }
__storeI64($l12 + 4304, 0);
__storeI64($l12 + 4296, $l36);
__storeI32($l12 + 4292, 0);
__storeI32($l12 + 4288, $l9);
F148::run(($l12 + 4288) & 0xFFFFFFFF, $l36, $l36, 2988330775);
$t403 = __loadI32($l12 + 4288);
$l9 = $t403;
$t404 = __loadI64($l12 + 4296);
$l36 = $t404;
$t405 = __loadI64($l12 + 4304);
__storeI64($l0 + 3096, $t405);
__storeI64($l0 + 3088, $l36);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l18 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l7 = ($l9 + 240) & 0xFFFFFFFF;
$t406 = __loadI32($l7);
$l48 = ($l9 + 248) & 0xFFFFFFFF;
$t407 = __loadI64($l48);
$l9 = ($l9 + 256) & 0xFFFFFFFF;
$t408 = __loadI64($l9);
F352::run($t406, $t407, $t408);
$t409 = __loadI64($l16 + 16);
__storeI64($l9, $t409);
$t410 = __loadI64($l16 + 8);
__storeI64($l48, $t410);
$t411 = __loadI64($l16);
__storeI64($l7, $t411);
$t412 = __loadI32($l12 + 11044);
__storeI32($l12 + 4340, $t412);
$t413 = __loadI64($l12 + 10568);
__storeI64($l12 + 4288, $t413);
$t414 = __loadI64($l12 + 10576);
__storeI64($l12 + 4296, $t414);
$t415 = __loadI64($l12 + 10584);
__storeI64($l12 + 4304, $t415);
$t416 = __loadI328U($l12 + 11078);
$l16 = $t416;
$t417 = __loadI328U($l12 + 11082);
$l9 = $t417;
$t418 = __loadF64($l12 + 10824);
$l31 = $t418;
$t419 = __loadF64($l12 + 10840);
$l26 = $t419;
$t420 = __loadF64($l12 + 10848);
$l28 = $t420;
$t421 = __loadI3216U($l12 + 11118);
$l7 = $t421;
$t422 = __loadI328U($l12 + 11057);
$l48 = $t422;
$t423 = __loadI328U($l12 + 11071);
$l49 = $t423;
$t424 = __loadI328U($l12 + 11074);
__storeI328($l12 + 4348, $t424);
__storeI328($l12 + 4347, $l49);
__storeI328($l12 + 4344, $l48);
__storeI32($l12 + 4336, 0);
__storeI3216($l12 + 4345, $l7);
__storeF64($l12 + 4328, $l28);
__storeF64($l12 + 4320, $l26);
__storeF64($l12 + 4312, $l31);
__storeI328($l12 + 4350, 0);
__storeI328($l12 + 4352, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
$t425 = __loadI328U($l12 + 11070);
__storeI328($l12 + 4351, $t425);
$t426 = __loadI328U($l12 + 11081);
__storeI328($l12 + 4349, $t426);
F807::run(($l12 + 8016) & 0xFFFFFFFF);
F1338::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4704) & 0xFFFFFFFF, $l23, ($l12 + 4288) & 0xFFFFFFFF, $l10, $l35 + (5.25), $l23, $l24, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF);
break 14;
} while (false);
do {
$l9 = $l16 & 255;
$t427 = ((($l9 + 4294967295) & 0xFFFFFFFF) < 3);
if ($t427) { break 1; }
$t428 = ($l9 !== 20);
if ($t428) { break 3; }
$t429 = __loadI64($l12 + 13136);
$l18 = $t429;
__storeI64($l12 + 4528, $l18);
$t430 = __loadI64($l12 + 13128);
__storeI64($l12 + 4520, $t430);
$t431 = __loadI64($l12 + 13120);
__storeI64($l12 + 4512, $t431);
do {
do {
$t432 = ($l18 > 0);
if ($t432) { break 1; }
$t433 = ($l18 !== -5764607523034234880);
if ($t433) { break 2; }
} while (false);
F73::run(($l12 + 4512) & 0xFFFFFFFF);
$t434 = __loadI64($l12 + 4528);
$l18 = $t434;
} while (false);
F807::run(($l12 + 11144) & 0xFFFFFFFF);
$t435 = __loadI64($l12 + 4520);
$l36 = $t435;
break 4;
} while (false);
F807::run(($l12 + 11144) & 0xFFFFFFFF);
$l26 = \floor((($l35 * (1.3333333333333333)) + (0.5)));
$t436 = F152::run(1.0, \floor(((__fdiv($l26, (3.0))) + (0.5))));
$l35 = $t436;
F784::run(($l12 + 4808) & 0xFFFFFFFF);
__storeI32($l12 + 7836, $l7);
__storeI328($l12 + 7843, 3);
__storeF64($l12 + 7616, $l23);
$t437 = F139::run($l0, ($l12 + 4808) & 0xFFFFFFFF);
$l9 = $t437;
__storeI64($l12 + 4208, 0);
__storeI64($l12 + 4192, 0);
$l31 = $l23 + (0.75);
$l48 = $l49 & 255;
__storeF64($l12 + 4216, ($l48) ? $l31 : (0.0));
__storeF64($l12 + 4200, ($l48) ? (0.0) : $l31);
__fill($__bloodpdfEngineM, ((($l12 + 4192) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF, 0, 64);
$t438 = F144::run(($l0 + 2000) & 0xFFFFFFFF, ($l12 + 4192) & 0xFFFFFFFF);
$l48 = $t438;
__storeI64($l12 + 4368, 0);
__storeI64($l12 + 4360, 0);
$l23 = $l35 * (0.75);
__storeF64($l12 + 4384, $l23);
__storeF64($l12 + 4376, $l23);
__storeI64($l12 + 4576, 0);
__storeI64($l12 + 4584, 0);
__storeI64($l12 + 4592, 0);
F145::run(($l12 + 4600) & 0xFFFFFFFF, 13, ($l12 + 4360) & 0xFFFFFFFF, $l9, $l48, 0, 0, ($l12 + 4576) & 0xFFFFFFFF);
$t439 = F147::run(($l12 + 4600) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l18 = $t439;
$t440 = __loadI64($l0 + 3088);
$l36 = $t440;
$t441 = !__ltu64($l18, $l36);
if ($t441) { break 7; }
$l35 = $l23 * (0.5);
$t442 = __loadI32($l0 + 3080);
$l9 = $t442;
$l48 = ($l18 & 0xFFFFFFFF);
do {
$t443 = __loadI64($l0 + 3096);
$t444 = ($t443 !== 0);
if ($t444) { break 1; }
__storeI64($l12 + 4304, 0);
__storeI64($l12 + 4296, $l36);
__storeI32($l12 + 4292, 0);
__storeI32($l12 + 4288, $l9);
F148::run(($l12 + 4288) & 0xFFFFFFFF, $l36, $l36, 2988330775);
$t445 = __loadI32($l12 + 4288);
$l9 = $t445;
$t446 = __loadI64($l12 + 4296);
$l18 = $t446;
$t447 = __loadI64($l12 + 4304);
__storeI64($l0 + 3096, $t447);
__storeI64($l0 + 3088, $l18);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l9);
} while (false);
F1362::run(((($l9 + (__mul32($l48, 696))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, $l16, $l35, $l35, $l35, $l23, $l7);
$t448 = __loadI32($l12 + 11044);
__storeI32($l12 + 4340, $t448);
$t449 = __loadI64($l12 + 10568);
__storeI64($l12 + 4288, $t449);
$t450 = __loadI64($l12 + 10576);
__storeI64($l12 + 4296, $t450);
$t451 = __loadI64($l12 + 10584);
__storeI64($l12 + 4304, $t451);
$t452 = __loadI328U($l12 + 11078);
$l16 = $t452;
$t453 = __loadI328U($l12 + 11082);
$l9 = $t453;
$t454 = __loadI328U($l12 + 11081);
$l7 = $t454;
$t455 = __loadI328U($l12 + 11070);
$l48 = $t455;
$t456 = __loadF64($l12 + 10824);
$l35 = $t456;
$t457 = __loadF64($l12 + 10840);
$l28 = $t457;
$t458 = __loadF64($l12 + 10848);
$l50 = $t458;
$t459 = __loadI328U($l12 + 11057);
$l49 = $t459;
$t460 = __loadI3216U($l12 + 11118);
$l51 = $t460;
$t461 = __loadI328U($l12 + 11071);
$l52 = $t461;
$t462 = __loadI328U($l12 + 11074);
__storeI328($l12 + 4348, $t462);
__storeI328($l12 + 4347, $l52);
__storeI3216($l12 + 4345, $l51);
__storeI328($l12 + 4344, $l49);
__storeI32($l12 + 4336, 0);
__storeF64($l12 + 4328, $l50);
__storeF64($l12 + 4320, $l28);
__storeF64($l12 + 4312, $l35);
__storeI328($l12 + 4351, $l48);
__storeI328($l12 + 4350, 0);
__storeI328($l12 + 4349, $l7);
__storeI328($l12 + 4352, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
F807::run(($l12 + 8016) & 0xFFFFFFFF);
F1338::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4600) & 0xFFFFFFFF, (\floor((($l26 * (0.45)) + (0.5)))) * (0.75), ($l12 + 4288) & 0xFFFFFFFF, $l10, $l31 + $l23, $l23, $l24, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF);
break 13;
} while (false);
F807::run(($l12 + 11144) & 0xFFFFFFFF);
$t463 = __loadI32($l0 + 3596);
$l16 = ($t463 + 1) & 0xFFFFFFFF;
$t464 = ($l16 === 0);
if ($t464) { break 7; }
$t465 = __loadI64($l0 + 3280);
$l20 = $t465;
__storeI32($l12 + 4836, $l16);
__storeI32($l12 + 4832, $l48);
__storeI64($l12 + 4824, 0);
__storeI64($l12 + 4816, 9);
__storeI32($l12 + 4812, 0);
__storeI32($l12 + 4808, 1055183);
$l16 = ($l0 + 3272) & 0xFFFFFFFF;
F1688::run($l16, ($l12 + 4808) & 0xFFFFFFFF);
$t466 = __loadI32($l12 + 10160);
$t467 = __loadI64($l12 + 10168);
$l18 = $t467;
F1124::run(($l12 + 56) & 0xFFFFFFFF, $l0, ($l12 + 8016) & 0xFFFFFFFF, (($l18 === 0)) ? 1298624 : $t466, $l18, $l3);
$t468 = __loadI64($l12 + 72);
$l18 = $t468;
__storeI64($l12 + 4528, $l18);
$t469 = __loadI64($l12 + 64);
$l36 = $t469;
__storeI64($l12 + 4520, $l36);
$t470 = __loadI64($l12 + 56);
__storeI64($l12 + 4512, $t470);
F1367::run($l16, $l20);
break 2;
} while (false);
F807::run(($l12 + 11144) & 0xFFFFFFFF);
F1648::run(($l12 + 80) & 0xFFFFFFFF, $l16, $l48);
$t471 = __loadI64($l12 + 96);
$l18 = $t471;
__storeI64($l12 + 4528, $l18);
$t472 = __loadI64($l12 + 88);
$l36 = $t472;
__storeI64($l12 + 4520, $l36);
$t473 = __loadI64($l12 + 80);
__storeI64($l12 + 4512, $t473);
} while (false);
$t474 = __loadI64($l12 + 4528);
__storeI64($l12 + 4376, $t474);
$t475 = __loadI64($l12 + 4520);
__storeI64($l12 + 4368, $t475);
$t476 = __loadI64($l12 + 4512);
__storeI64($l12 + 4360, $t476);
do {
$t477 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $l36) !== 0);
if ($t477) { break 1; }
do {
$t478 = __loadI64($l12 + 4376);
$t479 = ($t478 < 1);
if ($t479) { break 1; }
F64::run(($l12 + 4360) & 0xFFFFFFFF);
} while (false);
F807::run(($l12 + 8016) & 0xFFFFFFFF);
break 11;
} while (false);
$t480 = __loadI32($l12 + 11044);
__storeI32($l12 + 4860, $t480);
$t481 = __loadI64($l12 + 10568);
__storeI64($l12 + 4808, $t481);
$t482 = __loadI64($l12 + 10576);
__storeI64($l12 + 4816, $t482);
$t483 = __loadI64($l12 + 10584);
__storeI64($l12 + 4824, $t483);
$t484 = __loadI328U($l12 + 11078);
$l16 = $t484;
$t485 = __loadI328U($l12 + 11082);
$l9 = $t485;
$t486 = __loadI328U($l12 + 11081);
$l7 = $t486;
$t487 = __loadI328U($l12 + 11070);
$l48 = $t487;
$t488 = __loadF64($l12 + 10824);
$l26 = $t488;
$t489 = __loadF64($l12 + 10840);
$l28 = $t489;
$t490 = __loadF64($l12 + 10848);
$l50 = $t490;
$t491 = __loadI328U($l12 + 11057);
$l49 = $t491;
$t492 = __loadI3216U($l12 + 11118);
$l51 = $t492;
$t493 = __loadI328U($l12 + 11071);
__storeI328($l12 + 4867, $t493);
__storeI3216($l12 + 4865, $l51);
__storeI328($l12 + 4864, $l49);
__storeI32($l12 + 4856, 0);
__storeF64($l12 + 4848, $l50);
__storeF64($l12 + 4840, $l28);
__storeF64($l12 + 4832, $l26);
__storeI328($l12 + 4871, $l48);
__storeI328($l12 + 4870, 0);
__storeI328($l12 + 4869, $l7);
__storeI328($l12 + 4868, 0);
__storeI64($l12 + 4808, 0);
__storeI64($l12 + 4816, 0);
__storeI328($l12 + 4824, 0);
__storeI328($l12 + 4872, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
do {
$t494 = F832::run(($l12 + 4512) & 0xFFFFFFFF, 1244208);
$t495 = (($t494 & 1) === 0);
if ($t495) { break 1; }
$t496 = __loadI64($l12 + 4376);
$l18 = $t496;
$l36 = __shru64($l18, 56);
$t497 = __loadI64($l12 + 4368);
$l20 = $t497;
$l16 = (int)(($l18 < -6917529027641081856));
$t498 = !__ltu64(1, (($l16) ? ($l36 & 30) : $l20));
if ($t498) { break 1; }
__storeI32($l12 + 4172, 0);
__storeI64($l12 + 4184, (($l18 === 0)) ? 0 : -5764607523034234880);
$t499 = __loadI32($l12 + 4360);
__storeI32($l12 + 4168, ($l16) ? (($l12 + 4360) & 0xFFFFFFFF) : $t499);
$l18 = ($l16) ? ($l36 & 31) : $l20;
__storeI64($l12 + 4176, $l18);
F524::run(($l12 + 32) & 0xFFFFFFFF, ($l12 + 4168) & 0xFFFFFFFF, 0, __add64($l18, -1), 0, 2988330775);
$t500 = __loadI64($l12 + 32);
$l36 = $t500;
__storeI64($l12 + 4576, $l36);
$t501 = __loadI64($l12 + 48);
$l18 = $t501;
__storeI64($l12 + 4592, $l18);
$t502 = __loadI64($l12 + 40);
$l20 = $t502;
__storeI64($l12 + 4584, $l20);
__storeI64($l12 + 4504, $l18);
__storeI64($l12 + 4488, $l36);
__storeI64($l12 + 4496, $l20);
do {
do {
$t503 = ($l18 > 0);
if ($t503) { break 1; }
$t504 = ($l18 !== -5764607523034234880);
if ($t504) { break 2; }
} while (false);
F73::run(($l12 + 4488) & 0xFFFFFFFF);
} while (false);
do {
$t505 = ($l18 < 1);
if ($t505) { break 1; }
F64::run(($l12 + 4576) & 0xFFFFFFFF);
} while (false);
$l7 = 1;
$t506 = __loadI64($l12 + 4376);
$t507 = ($t506 >= 1);
if ($t507) { break 9; }
break 10;
} while (false);
$t508 = __loadI64($l12 + 4528);
$l18 = $t508;
__storeI64($l12 + 4504, $l18);
$t509 = __loadI64($l12 + 4520);
__storeI64($l12 + 4496, $t509);
$t510 = __loadI64($l12 + 4512);
__storeI64($l12 + 4488, $t510);
$t511 = ($l18 > 0);
if ($t511) { break 6; }
$t512 = ($l18 === -5764607523034234880);
if ($t512) { break 6; }
break 7;
} while (false);
F48::run(1494165387, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1494165387, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1494165387, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1494165387, 307);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1494165387, 356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l12 + 4488) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
$t513 = __loadI64($l12 + 4376);
$t514 = ($t513 < 1);
if ($t514) { break 2; }
} while (false);
F64::run(($l12 + 4360) & 0xFFFFFFFF);
} while (false);
$l16 = ($l12 + 4296) & 0xFFFFFFFF;
$l31 = -$l31;
$t515 = __loadI64($l12 + 4504);
__storeI64($l12 + 4568, $t515);
$t516 = __loadI64($l12 + 4496);
__storeI64($l12 + 4560, $t516);
$t517 = __loadI64($l12 + 4488);
__storeI64($l12 + 4552, $t517);
$t518 = __loadF64($l12 + 10840);
$t519 = __loadI328U($l12 + 11118);
$t520 = __loadI328U($l12 + 11119);
$t521 = F1309::run($l1, $l10, ($l12 + 4552) & 0xFFFFFFFF, $l23, $t518, $t519, $t520);
$l26 = $t521;
do {
do {
$t522 = F1340::run($l1, $l10, ($l12 + 4552) & 0xFFFFFFFF);
$t523 = (($t522 & 1) === 0);
if ($t523) { break 1; }
$l9 = $l10;
break 2;
} while (false);
F120::run(($l12 + 4536) & 0xFFFFFFFF, ($l12 + 4552) & 0xFFFFFFFF, 0);
$l9 = $l10;
$t524 = __loadI32($l12 + 9968);
$t525 = __loadI64($l12 + 9976);
$t526 = __loadI3216U($l12 + 11028);
$t527 = __loadI328U($l12 + 11065);
$t528 = __loadI32($l12 + 4536);
$t529 = F1149::run($l1, $l10, $t524, $t525, $t526, $t527, $t528);
$l48 = $t529;
$t530 = ($l48 === $l10);
if ($t530) { break 1; }
$t531 = __loadF64($l12 + 10840);
$t532 = __loadI328U($l12 + 11118);
$t533 = __loadI328U($l12 + 11119);
$t534 = F1309::run($l1, $l48, ($l12 + 4552) & 0xFFFFFFFF, $l23, $t531, $t532, $t533);
$l26 = $t534;
$l9 = $l48;
} while (false);
$t535 = __loadI64($l12 + 4568);
__storeI64($l16 + 16, $t535);
$t536 = __loadI64($l12 + 4560);
__storeI64($l16 + 8, $t536);
$t537 = __loadI64($l12 + 4552);
__storeI64($l16, $t537);
__storeI328($l12 + 4288, 0);
F1331::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4288) & 0xFFFFFFFF, ($l12 + 4808) & 0xFFFFFFFF, 4294967295, 4294967295, $l9, $l26, $l35, $l31, $l24, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF, 0, 0.0, 0.0);
do {
$t538 = ($l7 === 0);
if ($t538) { break 1; }
$t539 = __loadI32($l12 + 9968);
$t540 = __loadI64($l12 + 9976);
$t541 = __loadI3216U($l12 + 11028);
$t542 = __loadI328U($l12 + 11065);
$t543 = F1149::run($l1, $l10, $t539, $t540, $t541, $t542, 32);
$l10 = $t543;
$t544 = __loadF64($l12 + 10840);
$t545 = __loadI328U($l12 + 11118);
$t546 = __loadI328U($l12 + 11119);
$t547 = F1113::run($l1, $l10, 1244208, $l23, $t544, $t545, $t546);
$l23 = $t547;
$t548 = __loadF64($l12 + 10848);
$l26 = $t548;
F807::run(($l12 + 8016) & 0xFFFFFFFF);
__storeI328($l12 + 4320, 1);
__storeI64($l12 + 4312, 0);
__storeI64($l12 + 4304, 1);
__storeI32($l12 + 4300, 0);
__storeI32($l12 + 4296, 1093900);
__storeI328($l12 + 4288, 1);
F1331::run(($l12 + 760) & 0xFFFFFFFF, ($l12 + 4288) & 0xFFFFFFFF, ($l12 + 4808) & 0xFFFFFFFF, 4294967295, 4294967295, $l10, $l23 + $l26, $l35, $l31, $l24, ($l12 + 7984) & 0xFFFFFFFF, ($l12 + 3936) & 0xFFFFFFFF, 0, 0.0, 0.0);
break 2;
} while (false);
F807::run(($l12 + 8016) & 0xFFFFFFFF);
} while (false);
$t549 = __loadF64($l12 + 4048);
$l24 = $t549;
$t550 = __loadF64($l12 + 4040);
$l23 = $t550;
$t551 = __loadF64($l12 + 4032);
$l35 = $t551;
$t552 = __loadF64($l12 + 4024);
$l31 = $t552;
F1140::run(($l12 + 16) & 0xFFFFFFFF, $l31);
__storeI64($l12 + 448, 0);
__storeI64($l12 + 456, 0);
__storeI328($l12 + 447, 0);
$t553 = __loadF64($l12 + 24);
__storeF64($l12 + 472, $t553);
$t554 = __loadF64($l12 + 16);
__storeF64($l12 + 464, $t554);
$t555 = __loadI64($l12 + 792);
__storeI328($l12 + 446, (int)(($t555 !== 0)));
do {
$t556 = ($l32 === 0);
if ($t556) { break 1; }
F1123::run($l0, $l1, $l3, 1, ($l12 + 3936) & 0xFFFFFFFF, $l25, $l22, $l30, ($l12 + 728) & 0xFFFFFFFF, ($l12 + 760) & 0xFFFFFFFF, ($l12 + 784) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF, ($l12 + 464) & 0xFFFFFFFF, ($l12 + 448) & 0xFFFFFFFF, ($l12 + 447) & 0xFFFFFFFF, ($l12 + 446) & 0xFFFFFFFF, $l39);
} while (false);
$l10 = 4294967295;
do {
$t557 = __loadI64($l0 + 1624);
$t558 = !__ltu64($l17, $t557);
if ($t558) { break 1; }
$t559 = __loadI32($l0 + 1616);
$t560 = __loadI32((((($t559 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l10 = $t560;
} while (false);
do {
do {
do {
do {
$t561 = ($l21 === 0);
if ($t561) { break 1; }
$t562 = __loadI328U($l0 + 3666);
$t563 = __loadI32($l0 + 3608);
$l16 = ($t562 & ((int)(($t563 === 0)))) & ((int)(($l33 === 1)));
break 2;
} while (false);
$l9 = 0;
do {
$t564 = __loadI64($l0 + 1424);
$t565 = !__ltu64($l17, $t564);
if ($t565) { break 1; }
$t566 = __loadI32($l0 + 1416);
$t567 = __loadI32((($t566 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t567;
} while (false);
do {
$t568 = __loadI64($l0 + 264);
$t569 = __ltu64($l9, $t568);
if ($t569) { break 1; }
F48::run(112975615, 893);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 0;
$t570 = __loadI32($l2);
$l1 = ($t570 + (__mul32($l15, 704))) & 0xFFFFFFFF;
$t571 = __loadI328U((($l1 + 4294967287) & 0xFFFFFFFF));
$t572 = ($t571 === 0);
if ($t572) { break 1; }
$t573 = __loadI64((($l1 + 4294966912) & 0xFFFFFFFF));
$t574 = ($t573 !== 0);
if ($t574) { break 1; }
$t575 = ($l33 !== 1);
if ($t575) { break 1; }
$l16 = 0;
$t576 = __loadI32($l0 + 256);
$l0 = ($t576 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t577 = __loadI328U($l0 + 3036);
$t578 = $t577;
if ($t578) { break 2; }
$t579 = __loadI328U((($l0 + 1488) & 0xFFFFFFFF));
$t580 = $t579;
if ($t580) { break 2; }
$t581 = F255::run(($l0 + 1544) & 0xFFFFFFFF, -1.0);
$t582 = (((int)(($t581 <= (0.0)))) === 0);
if ($t582) { break 2; }
$t583 = __loadI328U($l0 + 3084);
$t584 = ($t583 === 2);
if ($t584) { break 2; }
$t585 = __loadI328U($l0 + 3038);
$t586 = $t585;
if ($t586) { break 2; }
$t587 = F170::run($l0);
$t588 = $t587 & 1;
if ($t588) { break 2; }
$t589 = __loadF64($l0 + 2792);
$t590 = (((int)(($t589 >= (0.999)))) === 0);
if ($t590) { break 2; }
$t591 = __loadI64((($l0 + 1936) & 0xFFFFFFFF));
$t592 = ($t591 !== 0);
if ($t592) { break 2; }
$t593 = __loadI328U($l0 + 3044);
$l16 = (int)(($t593 === 0));
break 2;
} while (false);
$t594 = __ltu64(1, $l33);
if ($t594) { break 2; }
} while (false);
$l8 = 0.0;
$t595 = $l21 | $l27;
if ($t595) { break 1; }
$t596 = __loadI32($l2);
$t597 = __loadF64((((($t596 + (__mul32($l15, 704))) & 0xFFFFFFFF) + 4294967176) & 0xFFFFFFFF));
$l8 = $t597;
} while (false);
F1140::run($l12, $l23);
$t598 = __loadI64($l12 + 3936);
__storeI64($l12 + 416, $t598);
$t599 = __loadI64($l12 + 3944);
__storeI64($l12 + 424, $t599);
$t600 = __loadI64($l12 + 3952);
__storeI64($l12 + 432, $t600);
$t601 = __loadI328U($l12 + 446);
$l9 = $t601;
$t602 = __loadI328U($l12 + 447);
$l27 = $t602;
$t603 = __loadF64($l12 + 728);
$l25 = $t603;
$t604 = __loadF64($l12);
$l22 = $t604;
$t605 = __loadF64($l12 + 8);
$l30 = $t605;
$t606 = F68::run($l2, 704, 225951231);
$l0 = $t606;
__copy($__bloodpdfEngineM, $l0, ($l12 + 3960) & 0xFFFFFFFF, 208);
__storeF64($l0 + 232, $l24);
__storeF64($l0 + 224, $l23);
__storeF64($l0 + 216, $l35);
__storeF64($l0 + 208, $l31);
$t607 = __loadI64($l12 + 416);
__storeI64($l0 + 240, $t607);
$t608 = __loadI64($l12 + 424);
__storeI64($l0 + 248, $t608);
$t609 = __loadI64($l12 + 432);
__storeI64($l0 + 256, $t609);
$t610 = __loadI64($l12 + 784);
__storeI64($l0 + 264, $t610);
$t611 = __loadI64($l12 + 792);
__storeI64($l0 + 272, $t611);
$t612 = __loadI64($l12 + 800);
__storeI64($l0 + 280, $t612);
$t613 = __loadI64($l12 + 760);
__storeI64($l0 + 288, $t613);
$t614 = __loadI64($l12 + 768);
__storeI64($l0 + 296, $t614);
$t615 = __loadI64($l12 + 776);
__storeI64($l0 + 304, $t615);
$t616 = __loadI64($l12 + 752);
__storeI64($l0 + 328, $t616);
$t617 = __loadI64($l12 + 744);
__storeI64($l0 + 320, $t617);
$t618 = __loadI64($l12 + 736);
__storeI64($l0 + 312, $t618);
__fill($__bloodpdfEngineM, ($l0 + 336) & 0xFFFFFFFF, 0, 96);
__storeF64($l0 + 456, $l30);
__storeF64($l0 + 448, $l22);
__storeI64($l0 + 480, 0);
__storeI64($l0 + 488, 0);
__storeI64($l0 + 496, 0);
__storeI64($l0 + 504, 0);
__storeI64($l0 + 544, $l34);
__storeI64($l0 + 536, $l14);
__storeI64($l0 + 528, $l19);
__storeF64($l0 + 520, $l5);
__storeF64($l0 + 512, $l4);
$t619 = __loadI64($l12 + 472);
__storeI64($l0 + 440, $t619);
$t620 = __loadI64($l12 + 464);
__storeI64($l0 + 432, $t620);
$t621 = __loadI64($l12 + 448);
__storeI64($l0 + 464, $t621);
$t622 = __loadI64($l12 + 456);
__storeI64($l0 + 472, $t622);
__storeI64($l0 + 568, 0);
__storeI64($l0 + 560, 0);
__storeI64($l0 + 552, 0);
__storeF64($l0 + 584, $l8);
__storeF64($l0 + 576, $l25);
__fill($__bloodpdfEngineM, ($l0 + 592) & 0xFFFFFFFF, 0, 48);
__storeI32($l0 + 682, 0);
__storeI328($l0 + 681, $l27);
__storeI328($l0 + 680, $l9);
__storeI32($l0 + 676, $l13);
__storeI32($l0 + 672, $l29);
__storeI32($l0 + 668, $l38);
__storeI32($l0 + 664, $l44);
__storeI32($l0 + 660, 0);
__storeI32($l0 + 656, $l10);
__storeI32($l0 + 652, $l6);
__storeI32($l0 + 648, $l40);
__storeI32($l0 + 644, $l43);
__storeI32($l0 + 640, $l3);
__storeI328($l0 + 686, 0);
__storeI328($l0 + 700, 0);
__storeI3216($l0 + 698, 0);
__storeI328($l0 + 697, $l42);
__storeI328($l0 + 696, 0);
__storeI328($l0 + 695, $l16);
__storeI328($l0 + 694, $l37 & 1);
__storeI32($l0 + 690, 0);
__storeI328($l0 + 689, $l45 & 1);
__storeI328($l0 + 688, $l11 & 1);
__storeI328($l0 + 687, $l41);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 14272) & 0xFFFFFFFF;
}
}
