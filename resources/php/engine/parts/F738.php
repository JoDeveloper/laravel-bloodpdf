<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F738 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
$t0 = __loadI64($l0 + 5256);
$t1 = __loadI32($l1 + 84);
$l5 = $t1;
$l6 = $l5;
$t2 = !__ltu64($l6, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 5248);
$l7 = ($t3 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t4 = __loadI64((($l7 + 2368) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 4; }
$t6 = __loadI64($l0 + 6336);
$l8 = $t6;
$l9 = $l2;
$t7 = !__ltu64($l9, $l8);
if ($t7) { break 4; }
do {
do {
$t8 = __loadI32($l1 + 92);
$l10 = $t8;
$t9 = __loadI64($l0 + 6312);
$l11 = ((int)(($l10 !== 4294967295))) & ((int)(__ltu64($l10, $t9)));
$t10 = ($l11 !== 1);
if ($t10) { break 1; }
$t11 = __loadI32($l0 + 6304);
$l12 = $t11;
$l13 = ($l12 + (__mul32($l10, 696))) & 0xFFFFFFFF;
$l14 = ($l13 + 400) & 0xFFFFFFFF;
$t12 = __loadI64($l14);
$l15 = $t12;
$l16 = ($l13 + 392) & 0xFFFFFFFF;
$t13 = __loadI64($l16);
$t14 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t13) === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l14);
$l15 = $t15;
__storeI64($l4 + 304, $l15);
$t16 = __loadI64($l16);
__storeI64($l4 + 296, $t16);
$t17 = __loadI64((($l13 + 384) & 0xFFFFFFFF));
__storeI64($l4 + 288, $t17);
do {
do {
$t18 = ($l15 > 0);
if ($t18) { break 1; }
$t19 = ($l15 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F73::run(($l4 + 288) & 0xFFFFFFFF);
} while (false);
$t20 = __loadI64($l4 + 304);
__storeI64($l4 + 456, $t20);
$t21 = __loadI64($l4 + 296);
__storeI64($l4 + 448, $t21);
$t22 = __loadI64($l4 + 288);
__storeI64($l4 + 440, $t22);
break 2;
} while (false);
__storeI64($l4 + 468, 0);
__storeI32($l4 + 464, 1097374);
__storeI64($l4 + 476, 0);
__storeI32($l4 + 484, 0);
F2373::run($l1, ($l0 + 5584) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF, 0);
F65::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF);
$t23 = __loadI64($l4 + 112);
__storeI64($l4 + 304, $t23);
$t24 = __loadI64($l4 + 104);
__storeI64($l4 + 296, $t24);
$t25 = __loadI64($l4 + 96);
__storeI64($l4 + 288, $t25);
do {
$t26 = __loadI64($l4 + 480);
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F64::run(($l4 + 464) & 0xFFFFFFFF);
} while (false);
$t28 = __loadI64($l4 + 304);
__storeI64($l4 + 456, $t28);
$t29 = __loadI64($l4 + 296);
__storeI64($l4 + 448, $t29);
$t30 = __loadI64($l4 + 288);
__storeI64($l4 + 440, $t30);
$t31 = ($l11 === 0);
if ($t31) { break 3; }
$t32 = __loadI32($l0 + 6304);
$l12 = $t32;
} while (false);
$l10 = ($l12 + (__mul32($l10, 696))) & 0xFFFFFFFF;
$t33 = __loadI64((($l10 + 424) & 0xFFFFFFFF));
$l15 = $t33;
__storeI64($l4 + 280, $l15);
$t34 = __loadI64((($l10 + 416) & 0xFFFFFFFF));
__storeI64($l4 + 272, $t34);
$t35 = __loadI64((($l10 + 408) & 0xFFFFFFFF));
__storeI64($l4 + 264, $t35);
do {
do {
$t36 = ($l15 > 0);
if ($t36) { break 1; }
$t37 = ($l15 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run(($l4 + 264) & 0xFFFFFFFF);
} while (false);
$t38 = __loadI64($l4 + 280);
__storeI64($l4 + 432, $t38);
$t39 = __loadI64($l4 + 272);
__storeI64($l4 + 424, $t39);
$t40 = __loadI64($l4 + 264);
__storeI64($l4 + 416, $t40);
$t41 = __loadI64((($l10 + 432) & 0xFFFFFFFF));
__storeI64($l4 + 240, $t41);
$t42 = __loadI64((($l10 + 440) & 0xFFFFFFFF));
__storeI64($l4 + 248, $t42);
$t43 = __loadI64((($l10 + 448) & 0xFFFFFFFF));
$l15 = $t43;
__storeI64($l4 + 256, $l15);
do {
$t44 = ($l15 > 0);
if ($t44) { break 1; }
$t45 = ($l15 !== -5764607523034234880);
if ($t45) { break 4; }
} while (false);
F73::run(($l4 + 240) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(1468380421, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 268, 0);
__storeI32($l4 + 264, 1097374);
__storeI64($l4 + 276, 0);
__storeI32($l4 + 284, 0);
__storeI64($l4 + 244, 0);
__storeI32($l4 + 240, 1097374);
__storeI64($l4 + 252, 0);
__storeI32($l4 + 260, 0);
$t46 = __loadI64($l4 + 264);
__storeI64($l4 + 416, $t46);
$t47 = __loadI64($l4 + 272);
__storeI64($l4 + 424, $t47);
$t48 = __loadI64($l4 + 280);
__storeI64($l4 + 432, $t48);
} while (false);
$l17 = ($l4 + 144) & 0xFFFFFFFF;
$t49 = __loadI64($l4 + 256);
__storeI64($l4 + 408, $t49);
$t50 = __loadI64($l4 + 248);
__storeI64($l4 + 400, $t50);
$t51 = __loadI64($l4 + 240);
__storeI64($l4 + 392, $t51);
$l16 = ($l2 + 1) & 0xFFFFFFFF;
$l14 = (int)(($l16 === 0));
$t52 = __loadI64((($l7 + 2368) & 0xFFFFFFFF));
$l18 = $t52;
$l19 = ((($l4 + 312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t53 = __loadI32($l0 + 6328);
$l20 = $t53;
$l21 = __mul32($l5, 3128);
$l22 = __mul32($l2, 920);
$l15 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t54 = ($l15 === $l18);
if ($t54) { break 1; }
$t55 = __loadI64($l0 + 5256);
$t56 = __ltu64($l6, $t55);
if ($t56) { break 2; }
F48::run(1468380421, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t57 = __loadI64($l4 + 408);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l4 + 392) & 0xFFFFFFFF);
} while (false);
do {
$t59 = __loadI64($l4 + 432);
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
$t61 = __loadI64($l4 + 456);
$t62 = ($t61 < 1);
if ($t62) { break 7; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
break 7;
} while (false);
$t63 = __loadI32($l0 + 5248);
$l5 = ($t63 + $l21) & 0xFFFFFFFF;
$t64 = __loadI64((($l5 + 2368) & 0xFFFFFFFF));
$t65 = !__ltu64($l15, $t64);
if ($t65) { break 5; }
$l23 = __add64($l15, 1);
__storeI64($l4 + 368, 0);
__storeI64($l4 + 376, 0);
__storeI64($l4 + 384, 0);
$t66 = __loadI32((($l5 + 2360) & 0xFFFFFFFF));
$l7 = ($t66 + (__mul32((($l15 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l24 = ($l7 + 32) & 0xFFFFFFFF;
$t67 = __loadI64($l24);
$l15 = $t67;
$l2 = 0;
$l12 = ($l20 + $l22) & 0xFFFFFFFF;
$l25 = ($l12 + 648) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l15 === 0);
if ($t68) { break 2; }
$l10 = 32;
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
do {
do {
do {
do {
do {
$t69 = __loadI32($l7 + 24);
$l5 = ($t69 + $l2) & 0xFFFFFFFF;
$t70 = __loadI328U($l5);
$t71 = $t70;
if ($t71 === 0) { break 3; } elseif ($t71 === 1) { break 6; } elseif ($t71 === 2) { break 23; } elseif ($t71 === 3) { break 5; } elseif ($t71 === 4) { break 4; } elseif ($t71 === 5) { break 2; } elseif ($t71 === 6) { break 1; } else { break 23; }
} while (false);
$l10 = 56;
} while (false);
$t72 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l26 = $t72;
$t73 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l26 < -6917529027641081856));
$t74 = ((($l11) ? ((__shru64($l26, 56)) & 31) : $t73) !== 4);
if ($t74) { break 21; }
$l13 = ($l5 + 8) & 0xFFFFFFFF;
$t75 = __loadI32($l13);
$t76 = __loadI32((($l11) ? $l13 : $t75));
$t77 = ($t76 !== 1701273968);
if ($t77) { break 21; }
$t78 = $l14;
if ($t78) { break 5; }
$t79 = __loadI328U((($l5 + $l10) & 0xFFFFFFFF));
F746::run(($l4 + 72) & 0xFFFFFFFF, $t79, $l16);
$t80 = __loadI64($l4 + 88);
__storeI64($l4 + 184, $t80);
$t81 = __loadI64($l4 + 80);
__storeI64($l4 + 176, $t81);
$t82 = __loadI64($l4 + 72);
__storeI64($l4 + 168, $t82);
$t83 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$l5 = $t83;
$t84 = __loadI64($l4 + 184);
$t85 = ($t84 < 1);
if ($t85) { break 16; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
$t86 = $l5 & 1;
if ($t86) { break 23; }
break 21;
} while (false);
$l10 = ($l5 + 8) & 0xFFFFFFFF;
$t87 = __loadI32($l10);
$t88 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l26 = $t88;
$l11 = (int)(($l26 < -6917529027641081856));
$l13 = ($l11) ? $l10 : $t87;
do {
do {
$t89 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l26 = ($l11) ? ((__shru64($l26, 56)) & 31) : $t89;
$l27 = __add64($l26, -17);
$t90 = !__ltu64(1, $l27);
if ($t90) { break 1; }
$t91 = ($l26 !== 11);
if ($t91) { break 2; }
$t92 = F21::run($l13, 1060267, 11);
$t93 = $t92;
if ($t93) { break 21; }
$t94 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t95 = (($t94 & 1) === 0);
if ($t95) { break 22; }
break 24;
} while (false);
$t96 = ($l27 & 0xFFFFFFFF);
if ($t96 === 0) { break 19; } elseif ($t96 === 1) { break 18; } else { break 19; }
} while (false);
$t97 = ($l26 !== 24);
if ($t97) { break 19; }
$t98 = F21::run($l13, 1060279, 24);
$t99 = $t98;
if ($t99) { break 19; }
F819::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t100 = __loadI64($l4 + 40);
__storeI64($l4 + 232, $t100);
$t101 = __loadI64($l4 + 32);
__storeI64($l4 + 224, $t101);
$t102 = __loadI64($l4 + 24);
__storeI64($l4 + 216, $t102);
$t103 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
$l5 = $t103;
$t104 = __loadI64($l4 + 232);
$t105 = ($t104 < 1);
if ($t105) { break 15; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
$t106 = (($l5 & 1) === 0);
if ($t106) { break 20; }
break 22;
} while (false);
$l10 = ($l5 + 8) & 0xFFFFFFFF;
$t107 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l26 = $t107;
$t108 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l5 = (int)(($l26 < -6917529027641081856));
$l26 = __add64((($l5) ? ((__shru64($l26, 56)) & 31) : $t108), -4);
$t109 = __ltu64(5, $l26);
if ($t109) { break 11; }
$t110 = ($l26 & 0xFFFFFFFF);
if ($t110 === 0) { break 9; } elseif ($t110 === 1) { break 11; } elseif ($t110 === 2) { break 11; } elseif ($t110 === 3) { break 8; } elseif ($t110 === 4) { break 11; } elseif ($t110 === 5) { break 10; } else { break 9; }
} while (false);
$t111 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l26 = $t111;
$t112 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l26 < -6917529027641081856));
$l26 = __add64((($l10) ? ((__shru64($l26, 56)) & 31) : $t112), -4);
$t113 = __ltu64(3, $l26);
if ($t113) { break 18; }
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t114 = ($l26 & 0xFFFFFFFF);
if ($t114 === 0) { break 4; } elseif ($t114 === 1) { break 18; } elseif ($t114 === 2) { break 18; } elseif ($t114 === 3) { break 5; } else { break 4; }
} while (false);
$t115 = ($l14 === 0);
if ($t115) { break 2; }
F45::run(1468380421, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1468380421, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1555::run(($l4 + 48) & 0xFFFFFFFF, $l16);
$t116 = __loadI64($l4 + 64);
__storeI64($l4 + 208, $t116);
$t117 = __loadI64($l4 + 56);
__storeI64($l4 + 200, $t117);
$t118 = __loadI64($l4 + 48);
__storeI64($l4 + 192, $t118);
$t119 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
$l5 = $t119;
$t120 = __loadI64($l4 + 208);
$t121 = ($t120 < 1);
if ($t121) { break 10; }
F64::run(($l4 + 192) & 0xFFFFFFFF);
$t122 = (($l5 & 1) === 0);
if ($t122) { break 15; }
break 17;
} while (false);
$t123 = __loadI32($l5);
$t124 = __loadI32((($l10) ? $l5 : $t123));
$t125 = ($t124 !== 1954047348);
if ($t125) { break 14; }
break 2;
} while (false);
$t126 = __loadI32($l5);
$t127 = F21::run(($l10) ? $l5 : $t126, 1051173, 7);
$t128 = $t127;
if ($t128) { break 13; }
} while (false);
$t129 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t130 = (($t129 & 1) === 0);
if ($t130) { break 12; }
break 14;
} while (false);
$t131 = __loadI32($l10);
$t132 = F21::run(($l5) ? $l10 : $t131, 1051173, 7);
$t133 = $t132;
if ($t133) { break 3; }
break 4;
} while (false);
$t134 = __loadI32($l10);
$t135 = __loadI32((($l5) ? $l10 : $t134));
$t136 = ($t135 === 1954047348);
if ($t136) { break 3; }
break 2;
} while (false);
$t137 = __loadI32($l10);
$t138 = F21::run(($l5) ? $l10 : $t137, 1089575, 9);
$t139 = ($t138 === 0);
if ($t139) { break 2; }
} while (false);
$t140 = __ltu64($l9, $l8);
if ($t140) { break 2; }
F48::run(1468380421, 209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t141 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
$t142 = (($t141 & 1) === 0);
if ($t142) { break 7; }
break 9;
} while (false);
$t143 = __loadI32((($l12 + 640) & 0xFFFFFFFF));
$t144 = __loadI64($l25);
$l26 = $t144;
F1556::run(($l4 + 312) & 0xFFFFFFFF, (($l26 === 0)) ? 1298368 : $t143, $l26, $l10);
$t145 = __loadI328U($l4 + 312);
$t146 = ($t145 === 0);
if ($t146) { break 6; }
$t147 = __loadI64($l19 + 16);
__storeI64($l4 + 360, $t147);
$t148 = __loadI64($l19 + 8);
__storeI64($l4 + 352, $t148);
$t149 = __loadI64($l19);
__storeI64($l4 + 344, $t149);
$t150 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
$l5 = $t150;
$t151 = __loadI64($l4 + 360);
$t152 = ($t151 >= 1);
if ($t152) { break 2; }
} while (false);
$t153 = (($l5 & 1) === 0);
if ($t153) { break 5; }
break 7;
} while (false);
F64::run(($l4 + 344) & 0xFFFFFFFF);
$t154 = (($l5 & 1) === 0);
if ($t154) { break 4; }
break 6;
} while (false);
$t155 = F21::run($l13, 1060342, 18);
$t156 = $t155;
if ($t156) { break 2; }
$t157 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 416) & 0xFFFFFFFF);
$t158 = (($t157 & 1) === 0);
if ($t158) { break 3; }
break 5;
} while (false);
$t159 = F21::run($l13, 1060304, 17);
$t160 = $t159;
if ($t160) { break 1; }
$t161 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF);
$t162 = (($t161 & 1) === 0);
if ($t162) { break 2; }
break 4;
} while (false);
$t163 = F1554::run(($l4 + 368) & 0xFFFFFFFF, $l10);
$t164 = $t163 & 1;
if ($t164) { break 3; }
} while (false);
$l15 = __add64($l15, -1);
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t165 = __loadI64($l24);
$t166 = ($t165 !== 0);
if ($t166) { break 1; }
$t167 = F1554::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
} while (false);
$t168 = __loadI32($l4 + 368);
$l10 = $t168;
$t169 = __loadI64($l4 + 376);
$l15 = $t169;
F641::run($l4, (($l15 === 0)) ? 1298368 : $l10, $l15);
$t170 = __loadI64($l4 + 16);
$l15 = $t170;
$t171 = __loadI64($l4 + 8);
$l26 = $t171;
$t172 = __loadI32($l4 + 4);
$l5 = $t172;
$t173 = __loadI32($l4);
$l2 = $t173;
do {
$t174 = __loadI64($l4 + 384);
$t175 = ($t174 === 0);
if ($t175) { break 1; }
F85::run($l10);
} while (false);
do {
$t176 = __loadI64($l0 + 5968);
$t177 = __loadI32($l1 + 88);
$l11 = $t177;
$t178 = !__ltu64($l11, $t176);
if ($t178) { break 1; }
$t179 = !__ltu64($l9, $l8);
if ($t179) { break 3; }
$l10 = 0;
do {
$t180 = __loadI64((($l12 + 600) & 0xFFFFFFFF));
$t181 = ($t180 !== 0);
if ($t181) { break 1; }
$t182 = __loadI32($l0 + 5960);
$t183 = __loadF64((($t182 + (__mul32($l11, 96))) & 0xFFFFFFFF));
$t184 = F152::run(0.0, $t183);
$t185 = __loadF64((($l12 + 816) & 0xFFFFFFFF));
$t186 = (((int)((($l3 - $t184) <= ($t185 + (1.0))))) === 0);
if ($t186) { break 1; }
$l10 = 1;
} while (false);
do {
$t187 = __loadI32((($l12 + 616) & 0xFFFFFFFF));
$t188 = __loadI64((($l12 + 624) & 0xFFFFFFFF));
$l27 = $t188;
$t189 = F1557::run((($l27 === 0)) ? 1298368 : $t187, $l27, $l7);
$t190 = $t189 & 1;
if ($t190) { break 1; }
$t191 = __loadI64($l7 + 16);
$l27 = $t191;
__storeI64($l4 + 136, $l27);
$t192 = __loadI64($l7 + 8);
__storeI64($l4 + 128, $t192);
$t193 = __loadI64($l7);
__storeI64($l4 + 120, $t193);
do {
do {
$t194 = ($l27 > 0);
if ($t194) { break 1; }
$t195 = ($l27 !== -5764607523034234880);
if ($t195) { break 2; }
} while (false);
F73::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 152, $l26);
__storeI32($l4 + 148, $l5);
__storeI32($l4 + 144, $l2);
__storeI64($l4 + 160, $l15);
do {
do {
$t196 = ($l15 > 0);
if ($t196) { break 1; }
$t197 = ($l15 !== -5764607523034234880);
if ($t197) { break 2; }
} while (false);
F73::run($l17);
} while (false);
do {
$t198 = __loadI64($l0 + 6344);
$t199 = ($t198 !== 0);
if ($t199) { break 1; }
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, $l8);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 488, $l20);
F561::run(($l4 + 488) & 0xFFFFFFFF, $l8, $l8, 2936760843);
$t200 = __loadI32($l4 + 488);
$l20 = $t200;
$t201 = __loadI64($l4 + 496);
$l8 = $t201;
$t202 = __loadI64($l4 + 504);
__storeI64($l0 + 6344, $t202);
__storeI64($l0 + 6336, $l8);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l20);
} while (false);
F2374::run(((($l20 + $l22) & 0xFFFFFFFF) + 616) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
} while (false);
do {
$t203 = ($l10 === 0);
if ($t203) { break 1; }
$t204 = !__ltu64($l9, $l8);
if ($t204) { break 5; }
$l10 = ($l20 + $l22) & 0xFFFFFFFF;
$t205 = __loadI32((($l10 + 664) & 0xFFFFFFFF));
$t206 = __loadI64((($l10 + 672) & 0xFFFFFFFF));
$l27 = $t206;
$t207 = F1557::run((($l27 === 0)) ? 1298368 : $t205, $l27, $l7);
$t208 = $t207 & 1;
if ($t208) { break 1; }
$t209 = __loadI64($l7 + 16);
$l27 = $t209;
__storeI64($l4 + 136, $l27);
$t210 = __loadI64($l7 + 8);
__storeI64($l4 + 128, $t210);
$t211 = __loadI64($l7);
__storeI64($l4 + 120, $t211);
do {
do {
$t212 = ($l27 > 0);
if ($t212) { break 1; }
$t213 = ($l27 !== -5764607523034234880);
if ($t213) { break 2; }
} while (false);
F73::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 152, $l26);
__storeI32($l4 + 148, $l5);
__storeI32($l4 + 144, $l2);
__storeI64($l4 + 160, $l15);
do {
do {
$t214 = ($l15 > 0);
if ($t214) { break 1; }
$t215 = ($l15 !== -5764607523034234880);
if ($t215) { break 2; }
} while (false);
F73::run($l17);
} while (false);
do {
$t216 = __loadI64($l0 + 6344);
$t217 = ($t216 !== 0);
if ($t217) { break 1; }
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, $l8);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 488, $l20);
F561::run(($l4 + 488) & 0xFFFFFFFF, $l8, $l8, 2936760843);
$t218 = __loadI32($l4 + 488);
$l20 = $t218;
$t219 = __loadI64($l4 + 496);
$l8 = $t219;
$t220 = __loadI64($l4 + 504);
__storeI64($l0 + 6344, $t220);
__storeI64($l0 + 6336, $l8);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l20);
} while (false);
F2374::run(((($l20 + $l22) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
} while (false);
$t221 = !__ltu64($l9, $l8);
if ($t221) { break 5; }
do {
$t222 = __loadI64($l0 + 6344);
$t223 = ($t222 !== 0);
if ($t223) { break 1; }
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, $l8);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 488, $l20);
F561::run(($l4 + 488) & 0xFFFFFFFF, $l8, $l8, 2936760843);
$t224 = __loadI32($l4 + 488);
$l20 = $t224;
$t225 = __loadI64($l4 + 496);
$l8 = $t225;
$t226 = __loadI64($l4 + 504);
__storeI64($l0 + 6344, $t226);
__storeI64($l0 + 6336, $l8);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l20);
} while (false);
F1537::run(((($l20 + $l22) & 0xFFFFFFFF) + 640) & 0xFFFFFFFF, $l7, $l2, $l5, $l26, $l15);
$l15 = $l23;
continue 2;
} while (false);
break;
}
F48::run(1468380421, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1468380421, 288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1468380421, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1468380421, 363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1468380421, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 512) & 0xFFFFFFFF;
}
}
