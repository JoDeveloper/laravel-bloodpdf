<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1688 {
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
$l7 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = __add64($l5, 1);
$l9 = ($l7 + 504) & 0xFFFFFFFF;
$l10 = $l2;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l12 = $l11;
$t0 = ($l12 !== $l4);
if ($t0) { break 1; }
$l12 = $l4;
break 3;
} while (false);
$l11 = __add64($l12, 1);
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
$l13 = ($l3 + (__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t1 = __loadI328U($l13);
$t2 = $t1;
if ($t2 === 0) { break 12; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 13; } elseif ($t2 === 3) { break 14; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 15; } elseif ($t2 === 6) { break 3; } elseif ($t2 === 7) { break 4; } elseif ($t2 === 8) { break 5; } elseif ($t2 === 9) { break 6; } elseif ($t2 === 10) { break 16; } elseif ($t2 === 11) { break 17; } elseif ($t2 === 12) { break 7; } elseif ($t2 === 13) { break 8; } elseif ($t2 === 14) { break 18; } elseif ($t2 === 15) { break 19; } elseif ($t2 === 16) { break 20; } elseif ($t2 === 17) { break 21; } elseif ($t2 === 18) { break 23; } elseif ($t2 === 19) { break 22; } elseif ($t2 === 20) { break 24; } elseif ($t2 === 21) { break 9; } elseif ($t2 === 22) { break 25; } elseif ($t2 === 23) { break 10; } elseif ($t2 === 24) { break 10; } elseif ($t2 === 25) { break 11; } elseif ($t2 === 26) { break 42; } elseif ($t2 === 27) { break 42; } else { break 12; }
} while (false);
$t3 = __loadI64($l1 + 8);
$t4 = !__ltu64($l10, $t3);
if ($t4) { break 41; }
$t5 = __loadI32($l1);
$t6 = __loadI32((($t5 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t6;
$t7 = ($l14 === 0);
if ($t7) { break 41; }
$t8 = __loadI64($l1 + 32);
$t9 = !__ltu64($l10, $t8);
if ($t9) { break 25; }
$t10 = __loadI32($l1 + 24);
$t11 = __loadI32((($t10 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t12 = ($l14 === $t11);
if ($t12) { continue 40; }
break 41;
} while (false);
$t13 = __loadI64($l1 + 80);
$t14 = !__ltu64($l10, $t13);
if ($t14) { break 40; }
$t15 = __loadI32($l1 + 72);
$t16 = __loadI32((($t15 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t16;
$t17 = ($l14 === 0);
if ($t17) { break 40; }
$t18 = __loadI64($l1 + 104);
$t19 = !__ltu64($l10, $t18);
if ($t19) { break 25; }
$t20 = __loadI32($l1 + 96);
$t21 = __loadI32((($t20 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t22 = ($l14 === $t21);
if ($t22) { continue 39; }
break 40;
} while (false);
$t23 = __loadI32($l13 + 12);
$l15 = $t23;
$t24 = __loadI32($l13 + 8);
$l16 = $t24;
$t25 = __loadI64($l13 + 24);
$l17 = $t25;
$t26 = ($l17 === 0);
if ($t26) { break 37; }
$t27 = __loadI32($l13 + 16);
$l18 = $t27;
$t28 = F1689::run($l0, $l1, $l2, $l18, $l17, $l5, $l6);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 39; }
do {
do {
$t30 = __loadI64($l0 + 152);
$l19 = $t30;
$t31 = !__ltu64($l10, $l19);
if ($t31) { break 1; }
$t32 = __loadI32($l0 + 144);
$l20 = $t32;
$t33 = __loadI32((($l20 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l14 = $t33;
$t34 = ($l14 === 4294967295);
if ($t34) { break 41; }
$t35 = __ltu64($l14, $l19);
if ($t35) { break 2; }
F41::run(512215226, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(512215226, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ((($l20 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l21 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = __loadI32($l14);
$l14 = $t36;
$t37 = ($l14 === 4294967295);
if ($t37) { break 2; }
$t38 = __loadI32($l6);
$t39 = ($t38 === 0);
if ($t39) { break 2; }
$t40 = !__ltu64($l14, $l19);
if ($t40) { break 28; }
do {
$l13 = ($l20 + (__mul32($l14, 28))) & 0xFFFFFFFF;
$t41 = __loadI328U($l13 + 26);
$t42 = ($t41 !== 1);
if ($t42) { break 1; }
do {
$t43 = ($l14 !== $l2);
if ($t43) { break 1; }
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$t44 = $l21;
if ($t44) { break 5; }
F38::run(512215226, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = F1689::run($l0, $l1, $l14, $l18, $l17, $l5, $l6);
$t46 = (($t45 & 1) === 0);
if ($t46) { break 1; }
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$t47 = ($l21 === 0);
if ($t47) { break 30; }
} while (false);
$l14 = ($l13 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t48 = ($l21 === 0);
if ($t48) { break 40; }
} while (false);
$t49 = F1690::run($l21, $l16, $l15);
$t50 = $t49 & 1;
if ($t50) { continue 38; }
break 39;
} while (false);
$t51 = __loadI32($l13 + 12);
$l18 = $t51;
$t52 = __loadI32($l13 + 8);
$l21 = $t52;
$t53 = __loadI64($l13 + 24);
$l17 = $t53;
$t54 = ($l17 === 0);
if ($t54) { break 35; }
$t55 = __loadI32($l13 + 16);
$l20 = $t55;
$t56 = F1689::run($l0, $l1, $l2, $l20, $l17, $l5, $l6);
$t57 = (($t56 & 1) === 0);
if ($t57) { break 38; }
do {
$t58 = __loadI64($l0 + 152);
$l19 = $t58;
$t59 = __ltu64($l10, $l19);
if ($t59) { break 1; }
F41::run(512215226, 275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t60 = __loadI32($l0 + 144);
$l13 = $t60;
$l16 = 1;
$l14 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = __loadI32((($l13 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 8);
$l14 = $t61;
$t62 = ($l14 === 4294967295);
if ($t62) { break 2; }
$t63 = __loadI32($l6);
$t64 = ($t63 === 0);
if ($t64) { break 2; }
$t65 = !__ltu64($l14, $l19);
if ($t65) { break 28; }
$t66 = __loadI328U((($l13 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 26);
$t67 = ($t66 !== 1);
if ($t67) { continue 1; }
$t68 = F1689::run($l0, $l1, $l14, $l20, $l17, $l5, $l6);
$t69 = (($t68 & 1) === 0);
if ($t69) { continue 1; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$t70 = $l16;
if ($t70) { continue 1; }
break;
}
F38::run(512215226, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t71 = F1690::run($l16, $l21, $l18);
$t72 = $t71 & 1;
if ($t72) { continue 37; }
break 38;
} while (false);
$t73 = __loadI64($l1 + 80);
$t74 = !__ltu64($l10, $t73);
if ($t74) { break 37; }
$t75 = __loadI32($l1 + 72);
$t76 = __loadI32((($t75 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t76;
$t77 = ($l14 === 0);
if ($t77) { break 37; }
$t78 = __loadI32($l13 + 8);
$t79 = __loadI32($l13 + 12);
$t80 = F1690::run($l14, $t78, $t79);
$t81 = $t80 & 1;
if ($t81) { continue 36; }
break 37;
} while (false);
$t82 = __loadI64($l1 + 80);
$t83 = !__ltu64($l10, $t82);
if ($t83) { break 36; }
$t84 = __loadI32($l1 + 72);
$t85 = __loadI32((($t84 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t85;
$t86 = ($l14 === 0);
if ($t86) { break 36; }
$t87 = __loadI64($l1 + 104);
$t88 = __ltu64($l10, $t87);
if ($t88) { break 32; }
F41::run(512215226, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l7 + 464, 0);
__storeI64($l7 + 456, 1);
__storeI32($l7 + 452, 0);
__storeI32($l7 + 448, 272543);
do {
$t89 = F1682::run($l0, $l2, ($l7 + 448) & 0xFFFFFFFF);
$t90 = $t89 & 1;
if ($t90) { break 1; }
__storeI64($l7 + 440, 0);
__storeI64($l7 + 432, 4);
__storeI32($l7 + 428, 0);
__storeI32($l7 + 424, 272468);
$t91 = F1682::run($l0, $l2, ($l7 + 424) & 0xFFFFFFFF);
$t92 = (($t91 & 1) === 0);
if ($t92) { break 36; }
} while (false);
__storeI64($l7 + 416, 0);
__storeI64($l7 + 408, 4);
__storeI32($l7 + 404, 0);
__storeI32($l7 + 400, 269604);
$t93 = F1385::run($l0, $l2, ($l7 + 400) & 0xFFFFFFFF);
$t94 = $t93 & 1;
if ($t94) { continue 34; }
break 35;
} while (false);
__storeI64($l7 + 392, 0);
__storeI64($l7 + 384, 5);
__storeI32($l7 + 380, 0);
__storeI32($l7 + 376, 263538);
do {
$t95 = F1682::run($l0, $l2, ($l7 + 376) & 0xFFFFFFFF);
$t96 = $t95 & 1;
if ($t96) { break 1; }
__storeI64($l7 + 272, 0);
__storeI64($l7 + 264, 6);
__storeI32($l7 + 260, 0);
__storeI32($l7 + 256, 267153);
$t97 = F1682::run($l0, $l2, ($l7 + 256) & 0xFFFFFFFF);
$t98 = (($t97 & 1) === 0);
if ($t98) { break 35; }
__storeI64($l7 + 248, 0);
__storeI64($l7 + 240, 8);
__storeI32($l7 + 236, 0);
__storeI32($l7 + 232, 272010);
$t99 = F1385::run($l0, $l2, ($l7 + 232) & 0xFFFFFFFF);
$t100 = $t99 & 1;
if ($t100) { continue 34; }
break 35;
} while (false);
__storeI64($l7 + 368, 0);
__storeI64($l7 + 360, 7);
__storeI32($l7 + 356, 0);
__storeI32($l7 + 352, 272116);
$t101 = F1385::run($l0, $l2, ($l7 + 352) & 0xFFFFFFFF);
$t102 = (($t101 & 1) === 0);
if ($t102) { break 34; }
$l19 = 0;
__storeI64($l7 + 344, 0);
$l17 = 4;
__storeI64($l7 + 336, 4);
$l14 = 0;
__storeI32($l7 + 332, 0);
__storeI32($l7 + 328, 270504);
F157::run(($l7 + 104) & 0xFFFFFFFF, $l0, $l2, ($l7 + 328) & 0xFFFFFFFF);
$l13 = 263469;
do {
$t103 = __loadI328U($l7 + 104);
$t104 = ($t103 !== 1);
if ($t104) { break 1; }
$t105 = __loadI64($l7 + 128);
$l19 = $t105;
$t106 = __loadI64($l7 + 120);
$l17 = $t106;
$t107 = __loadI32($l7 + 116);
$l14 = $t107;
$t108 = __loadI32($l7 + 112);
$l13 = $t108;
} while (false);
__storeI64($l7 + 320, $l19);
__storeI64($l7 + 312, $l17);
__storeI32($l7 + 308, $l14);
__storeI32($l7 + 304, $l13);
F59::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 304) & 0xFFFFFFFF);
$t109 = __loadI64($l7 + 48);
$l17 = $t109;
$t110 = __loadI64($l7 + 40);
$l19 = $t110;
$t111 = __loadI32($l7 + 36);
$l14 = $t111;
$t112 = __loadI32($l7 + 32);
$l13 = $t112;
do {
$t113 = __loadI64($l7 + 320);
$t114 = ($t113 < 1);
if ($t114) { break 1; }
F61::run(($l7 + 304) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 288, $l19);
__storeI32($l7 + 284, $l14);
__storeI32($l7 + 280, $l13);
__storeI64($l7 + 296, $l17);
F60::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 280) & 0xFFFFFFFF);
$t115 = __loadI64($l7 + 24);
$l19 = $t115;
$t116 = __loadI64($l7 + 16);
$l22 = $t116;
$t117 = __loadI32($l7 + 12);
$l13 = $t117;
$t118 = __loadI32($l7 + 8);
$l14 = $t118;
do {
$t119 = ($l17 < 1);
if ($t119) { break 1; }
F61::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 556, $l13);
__storeI32($l7 + 552, $l14);
__storeI64($l7 + 568, $l19);
__storeI64($l7 + 560, $l22);
$l13 = 0;
do {
$l17 = __add64(((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l22), -5);
$t120 = __ltu64(3, $l17);
if ($t120) { break 1; }
do {
do {
$t121 = ($l17 & 0xFFFFFFFF);
if ($t121 === 0) { break 2; } elseif ($t121 === 1) { break 3; } elseif ($t121 === 2) { break 3; } elseif ($t121 === 3) { break 1; } else { break 2; }
} while (false);
$t122 = __loadI64(((($l19 < -6917529027641081856)) ? (($l7 + 552) & 0xFFFFFFFF) : $l14));
$t123 = ($t122 !== 8678263220334848099);
if ($t123) { break 2; }
$l14 = ($l7 + 552) & 0xFFFFFFFF;
$t124 = ($l19 < 1);
if ($t124) { continue 35; }
break 29;
} while (false);
$t125 = F20::run((($l19 < -6917529027641081856)) ? (($l7 + 552) & 0xFFFFFFFF) : $l14, 267086, 5);
$l13 = (int)(($t125 === 0));
} while (false);
do {
$t126 = ($l19 < 1);
if ($t126) { break 1; }
F61::run(($l7 + 552) & 0xFFFFFFFF);
} while (false);
$t127 = $l13;
if ($t127) { continue 33; }
break 34;
} while (false);
$l20 = ($l13 + 8) & 0xFFFFFFFF;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t128 = ($l14 === 4294967295);
if ($t128) { break 34; }
__storeI64($l7 + 176, 0);
__storeI64($l7 + 168, 4);
__storeI32($l7 + 164, 0);
__storeI32($l7 + 160, 269538);
F157::run(($l7 + 496) & 0xFFFFFFFF, $l0, $l14, ($l7 + 160) & 0xFFFFFFFF);
do {
$t129 = __loadI328U($l7 + 496);
$t130 = ($t129 === 0);
if ($t130) { break 1; }
$t131 = __loadI64($l9 + 16);
__storeI64($l7 + 544, $t131);
$t132 = __loadI64($l9 + 8);
__storeI64($l7 + 536, $t132);
$t133 = __loadI64($l9);
__storeI64($l7 + 528, $t133);
F59::run(($l7 + 80) & 0xFFFFFFFF, ($l7 + 528) & 0xFFFFFFFF);
$t134 = __loadI64($l7 + 96);
$l17 = $t134;
$t135 = __loadI64($l7 + 88);
$l19 = $t135;
$t136 = __loadI32($l7 + 84);
$l14 = $t136;
$t137 = __loadI32($l7 + 80);
$l21 = $t137;
do {
$t138 = __loadI64($l7 + 544);
$t139 = ($t138 < 1);
if ($t139) { break 1; }
F61::run(($l7 + 528) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 144, $l19);
__storeI32($l7 + 140, $l14);
__storeI32($l7 + 136, $l21);
__storeI64($l7 + 152, $l17);
F60::run(($l7 + 56) & 0xFFFFFFFF, ($l7 + 136) & 0xFFFFFFFF);
$t140 = __loadI64($l7 + 72);
$l19 = $t140;
$t141 = __loadI64($l7 + 64);
$l22 = $t141;
$t142 = __loadI32($l7 + 60);
$l21 = $t142;
$t143 = __loadI32($l7 + 56);
$l14 = $t143;
do {
$t144 = ($l17 < 1);
if ($t144) { break 1; }
F61::run(($l7 + 136) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 476, $l21);
$t145 = __loadI64($l13 + 24);
$l17 = $t145;
$t146 = __loadI64($l13 + 16);
$l23 = $t146;
__storeI64($l7 + 488, $l19);
__storeI64($l7 + 480, $l22);
$t147 = __loadI32($l13 + 8);
$l21 = $t147;
__storeI32($l7 + 472, $l14);
$l13 = (int)(($l19 < -6917529027641081856));
$l14 = ($l13) ? (($l7 + 472) & 0xFFFFFFFF) : $l14;
do {
$l22 = ($l13) ? ((__shru64($l19, 56)) & 31) : $l22;
$l13 = (int)(($l17 < -6917529027641081856));
$l17 = ($l13) ? ((__shru64($l17, 56)) & 31) : $l23;
$t148 = ($l22 !== $l17);
if ($t148) { break 1; }
do {
$t149 = ($l22 === 0);
if ($t149) { break 1; }
$t150 = F20::run($l14, ($l13) ? $l20 : $l21, ($l22 & 0xFFFFFFFF));
$t151 = $t150;
if ($t151) { break 2; }
} while (false);
$l14 = ($l7 + 472) & 0xFFFFFFFF;
$t152 = ($l19 < 1);
if ($t152) { continue 35; }
break 29;
} while (false);
do {
do {
$t153 = F165::run(($l7 + 472) & 0xFFFFFFFF, $l20);
$t154 = (($t153 & 1) === 0);
if ($t154) { break 1; }
$t155 = !__ltu64($l17, $l22);
if ($t155) { break 2; }
$t156 = __loadI328U((($l14 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t156;
do {
$t157 = ($l19 < 1);
if ($t157) { break 1; }
F61::run(($l7 + 472) & 0xFFFFFFFF);
} while (false);
$t158 = (($l14 & 255) === 45);
if ($t158) { continue 36; }
break 37;
} while (false);
$t159 = ($l19 < 1);
if ($t159) { break 36; }
break 28;
} while (false);
$t160 = ($l19 >= 1);
if ($t160) { break 27; }
break 35;
} while (false);
$t161 = __loadI64($l0 + 152);
$t162 = !__ltu64($l14, $t161);
if ($t162) { break 23; }
$t163 = __loadI32($l0 + 144);
$t164 = __loadI32((($t163 + (__mul32($l14, 28))) & 0xFFFFFFFF));
$l14 = $t164;
continue 1;
}
} while (false);
$t165 = __loadI32($l13 + 8);
$t166 = __loadI64($l13 + 16);
$l19 = $t166;
$t167 = F1689::run($l0, $l1, $l2, (($l19 === 0)) ? 437376 : $t165, $l19, $l5, $l6);
$t168 = $t167 & 1;
if ($t168) { continue 31; }
break 32;
} while (false);
$t169 = __loadI64($l13 + 16);
$l19 = $t169;
$l14 = 80;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t170 = ($l19 === 0);
if ($t170) { break 32; }
$t171 = __loadI32($l6);
$t172 = ($t171 === 0);
if ($t172) { break 32; }
$t173 = __loadI32($l13 + 8);
$l20 = $t173;
$l21 = ($l20 + $l14) & 0xFFFFFFFF;
$l19 = __add64($l19, -1);
$l18 = ($l14 + 88) & 0xFFFFFFFF;
$l14 = $l18;
$t174 = __loadI328U($l21);
$t175 = F1687::run($l0, $l1, $l2, $t174, ((($l20 + $l18) & 0xFFFFFFFF) + 4294967128) & 0xFFFFFFFF, 0, $l8, $l6);
$t176 = $t175 & 1;
if ($t176) { continue 31; }
continue 1;
}
} while (false);
$t177 = __loadI64($l1 + 8);
$t178 = !__ltu64($l10, $t177);
if ($t178) { break 30; }
$t179 = __loadI32($l1);
$t180 = __loadI32((($t179 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t181 = ($t180 === 1);
if ($t181) { continue 29; }
break 30;
} while (false);
$t182 = __loadI64($l1 + 32);
$t183 = !__ltu64($l10, $t182);
if ($t183) { break 29; }
$t184 = __loadI32($l1 + 24);
$t185 = __loadI32((($t184 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t186 = ($t185 === 1);
if ($t186) { continue 28; }
break 29;
} while (false);
$t187 = __loadI64($l1 + 80);
$t188 = !__ltu64($l10, $t187);
if ($t188) { break 28; }
$t189 = __loadI32($l1 + 72);
$t190 = __loadI32((($t189 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t191 = ($t190 === 1);
if ($t191) { continue 27; }
break 28;
} while (false);
$t192 = __loadI64($l1 + 104);
$t193 = !__ltu64($l10, $t192);
if ($t193) { break 27; }
$t194 = __loadI32($l1 + 96);
$t195 = __loadI32((($t194 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t196 = ($t195 === 1);
if ($t196) { continue 26; }
break 27;
} while (false);
$t197 = __loadI64($l0 + 152);
$l19 = $t197;
$t198 = __ltu64($l10, $l19);
if ($t198) { break 21; }
F41::run(512215226, 382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t199 = __loadI64($l0 + 152);
$l19 = $t199;
$t200 = !__ltu64($l10, $l19);
if ($t200) { break 15; }
$t201 = __loadI32($l0 + 144);
$l21 = $t201;
$l13 = ((($l21 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t202 = __loadI32($l13);
$l14 = $t202;
$t203 = ($l14 === 4294967295);
if ($t203) { continue 25; }
$t204 = !__ltu64($l14, $l19);
if ($t204) { break 17; }
$l14 = ($l21 + (__mul32($l14, 28))) & 0xFFFFFFFF;
$t205 = __loadI328U($l14 + 26);
$l20 = $t205;
$t206 = ($l20 === 1);
if ($t206) { break 26; }
$l13 = ($l14 + 8) & 0xFFFFFFFF;
$t207 = ($l20 !== 2);
if ($t207) { continue 1; }
$t208 = __loadI32($l14 + 16);
$t209 = ($t208 === 0);
if ($t209) { continue 1; }
break 26;
}
} while (false);
$t210 = F1683::run($l0, $l2);
$t211 = $t210 & 1;
if ($t211) { continue 23; }
break 24;
} while (false);
$t212 = F1681::run($l0, $l2);
$t213 = (($t212 & 1) === 0);
if ($t213) { break 23; }
$t214 = F1683::run($l0, $l2);
$t215 = (($t214 & 1) === 0);
if ($t215) { continue 22; }
break 23;
} while (false);
$t216 = F1685::run($l0, $l2);
$t217 = (($t216 & 1) === 0);
if ($t217) { break 22; }
__storeI64($l7 + 224, 0);
__storeI64($l7 + 216, 8);
__storeI32($l7 + 212, 0);
__storeI32($l7 + 208, 272090);
$t218 = F1385::run($l0, $l2, ($l7 + 208) & 0xFFFFFFFF);
$t219 = $t218 & 1;
if ($t219) { continue 21; }
break 22;
} while (false);
$t220 = F1685::run($l0, $l2);
$t221 = (($t220 & 1) === 0);
if ($t221) { break 21; }
__storeI64($l7 + 200, 0);
__storeI64($l7 + 192, 8);
__storeI32($l7 + 188, 0);
__storeI32($l7 + 184, 272090);
$t222 = F1385::run($l0, $l2, ($l7 + 184) & 0xFFFFFFFF);
$t223 = (($t222 & 1) === 0);
if ($t223) { continue 20; }
break 21;
} while (false);
$t224 = F1684::run($l0, $l2);
$t225 = $t224 & 1;
if ($t225) { continue 19; }
break 20;
} while (false);
$t226 = F1684::run($l0, $l2);
$t227 = (($t226 & 1) === 0);
if ($t227) { continue 18; }
break 19;
} while (false);
$t228 = __loadI64($l0 + 152);
$l19 = $t228;
$t229 = __ltu64($l10, $l19);
if ($t229) { break 12; }
F41::run(512215226, 489);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t230 = __loadI32($l13 + 8);
$t231 = __loadI64($l13 + 16);
$l19 = $t231;
$t232 = F1689::run($l0, $l1, $l2, (($l19 === 0)) ? 437376 : $t230, $l19, $l5, $l6);
$t233 = (($t232 & 1) === 0);
if ($t233) { continue 16; }
break 17;
} while (false);
F41::run(512215226, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(512215226, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(512215226, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(512215226, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(512215226, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(512215226, 558);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(213691075, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(213691075, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l7 + 472) & 0xFFFFFFFF);
break 8;
} while (false);
F61::run($l14);
continue 6;
} while (false);
$t234 = __loadI32($l0 + 144);
$l13 = $t234;
$t235 = __loadI32((($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l14 = $t235;
$t236 = ($l14 === 4294967295);
if ($t236) { continue 5; }
do {
$t237 = !__ltu64($l14, $l19);
if ($t237) { break 1; }
$t238 = __loadI328U((($l13 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 26);
$t239 = ($t238 === 0);
if ($t239) { continue 6; }
break 7;
} while (false);
F41::run(512215226, 499);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t240 = __loadI32($l0 + 144);
$l13 = $t240;
$t241 = __loadI32((($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l14 = $t241;
$t242 = ($l14 === 4294967295);
if ($t242) { continue 4; }
do {
$t243 = !__ltu64($l14, $l19);
if ($t243) { break 1; }
$t244 = __loadI328U((($l13 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 26);
$t245 = ($t244 === 0);
if ($t245) { continue 5; }
break 6;
} while (false);
F41::run(512215226, 392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t246 = __loadI32($l1 + 96);
$t247 = __loadI32((($t246 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t247;
$l14 = ($l20 - $l14) & 0xFFFFFFFF;
$t248 = ($l14 > $l20);
if ($t248) { break 1; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t249 = ($l14 === 0);
if ($t249) { break 2; }
$t250 = __loadI32($l13 + 8);
$t251 = __loadI32($l13 + 12);
$t252 = F1690::run($l14, $t250, $t251);
$t253 = $t252 & 1;
if ($t253) { continue 5; }
break 6;
} while (false);
F38::run(512215226, 367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(512215226, 366);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t254 = __loadI64($l1 + 8);
$t255 = !__ltu64($l10, $t254);
if ($t255) { break 3; }
$t256 = __loadI32($l1);
$t257 = __loadI32((($t256 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t257;
$t258 = ($l14 === 0);
if ($t258) { break 3; }
do {
$t259 = __loadI64($l1 + 32);
$t260 = __ltu64($l10, $t259);
if ($t260) { break 1; }
F41::run(512215226, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t261 = __loadI32($l1 + 24);
$t262 = __loadI32((($t261 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t262;
$l14 = ($l13 - $l14) & 0xFFFFFFFF;
$t263 = ($l14 > $l13);
if ($t263) { break 1; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t264 = ($l14 === 0);
if ($t264) { break 2; }
$t265 = F1690::run($l14, $l21, $l18);
$t266 = $t265 & 1;
if ($t266) { continue 4; }
break 5;
} while (false);
F38::run(512215226, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(512215226, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t267 = __loadI64($l1 + 8);
$t268 = !__ltu64($l10, $t267);
if ($t268) { break 2; }
$t269 = __loadI32($l1);
$t270 = __loadI32((($t269 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t270;
$t271 = ($l14 === 0);
if ($t271) { break 2; }
$t272 = F1690::run($l14, $l16, $l15);
$t273 = $t272 & 1;
if ($t273) { continue 1; }
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l7 + 576) & 0xFFFFFFFF;
return (int)(!__ltu64($l12, $l4));
}
}
