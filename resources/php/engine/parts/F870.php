<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F870 {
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
$l27 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l0 + 3728);
$t1 = __loadI32($l1 + 84);
$l5 = $t1;
$t2 = !__ltu64($l5, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 3720);
$l6 = ($t3 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
$t4 = __loadI64((($l6 + 2264) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 2; }
$t6 = __loadI64($l0 + 4760);
$l7 = $l2;
$t7 = !__ltu64($l7, $t6);
if ($t7) { break 2; }
do {
do {
do {
do {
do {
$t8 = __loadI32($l1 + 92);
$l5 = $t8;
$t9 = __loadI64($l0 + 4736);
$l8 = (int)(__ltu64($l5, $t9));
$l9 = ((int)(($l5 !== 4294967295))) & $l8;
$t10 = ($l9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI32($l0 + 4728);
$l10 = $t11;
$l11 = ($l10 + (__mul32($l5, 672))) & 0xFFFFFFFF;
$t12 = __loadI64((($l11 + 400) & 0xFFFFFFFF));
$l12 = $t12;
$t13 = __loadI64((($l11 + 392) & 0xFFFFFFFF));
$t14 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t13) === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l11 + 400);
$l12 = $t15;
__storeI64($l4 + 328, $l12);
$t16 = __loadI64($l11 + 392);
__storeI64($l4 + 320, $t16);
$t17 = __loadI64($l11 + 384);
__storeI64($l4 + 312, $t17);
do {
do {
$t18 = ($l12 > 0);
if ($t18) { break 1; }
$t19 = ($l12 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F179::run(($l4 + 312) & 0xFFFFFFFF);
} while (false);
$t20 = __loadI64($l4 + 328);
__storeI64($l4 + 488, $t20);
$t21 = __loadI64($l4 + 320);
__storeI64($l4 + 480, $t21);
$t22 = __loadI64($l4 + 312);
__storeI64($l4 + 472, $t22);
break 2;
} while (false);
__storeI64($l4 + 500, 0);
__storeI32($l4 + 496, 309776);
__storeI64($l4 + 508, 0);
__storeI32($l4 + 516, 0);
F873::run($l1, ($l0 + 4056) & 0xFFFFFFFF, ($l4 + 496) & 0xFFFFFFFF, 0);
F59::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 496) & 0xFFFFFFFF);
$t23 = __loadI64($l4 + 136);
__storeI64($l4 + 328, $t23);
$t24 = __loadI64($l4 + 128);
__storeI64($l4 + 320, $t24);
$t25 = __loadI64($l4 + 120);
__storeI64($l4 + 312, $t25);
do {
$t26 = __loadI64($l4 + 512);
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F61::run(($l4 + 496) & 0xFFFFFFFF);
} while (false);
$t28 = __loadI64($l4 + 328);
__storeI64($l4 + 488, $t28);
$t29 = __loadI64($l4 + 320);
__storeI64($l4 + 480, $t29);
$t30 = __loadI64($l4 + 312);
__storeI64($l4 + 472, $t30);
$t31 = ($l9 === 0);
if ($t31) { break 2; }
$t32 = __loadI32($l0 + 4728);
$l10 = $t32;
} while (false);
$l5 = ($l10 + (__mul32($l5, 672))) & 0xFFFFFFFF;
$t33 = __loadI64($l5 + 424);
$l12 = $t33;
__storeI64($l4 + 304, $l12);
$t34 = __loadI64($l5 + 416);
__storeI64($l4 + 296, $t34);
$t35 = __loadI64($l5 + 408);
__storeI64($l4 + 288, $t35);
do {
do {
$t36 = ($l12 > 0);
if ($t36) { break 1; }
$t37 = ($l12 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F179::run(($l4 + 288) & 0xFFFFFFFF);
} while (false);
$t38 = __loadI64($l4 + 304);
__storeI64($l4 + 464, $t38);
$t39 = __loadI64($l4 + 296);
__storeI64($l4 + 456, $t39);
$t40 = __loadI64($l4 + 288);
__storeI64($l4 + 448, $t40);
$t41 = ($l8 === 0);
if ($t41) { break 2; }
$t42 = __loadI64($l5 + 448);
$l12 = $t42;
__storeI64($l4 + 280, $l12);
$t43 = __loadI64($l5 + 440);
__storeI64($l4 + 272, $t43);
$t44 = __loadI64($l5 + 432);
__storeI64($l4 + 264, $t44);
do {
$t45 = ($l12 > 0);
if ($t45) { break 1; }
$t46 = ($l12 !== -5764607523034234880);
if ($t46) { break 4; }
} while (false);
F179::run(($l4 + 264) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI64($l4 + 292, 0);
__storeI32($l4 + 288, 309776);
__storeI64($l4 + 300, 0);
__storeI32($l4 + 308, 0);
$t47 = __loadI64($l4 + 288);
__storeI64($l4 + 448, $t47);
$t48 = __loadI64($l4 + 296);
__storeI64($l4 + 456, $t48);
$t49 = __loadI64($l4 + 304);
__storeI64($l4 + 464, $t49);
} while (false);
__storeI64($l4 + 268, 0);
__storeI32($l4 + 264, 309776);
__storeI64($l4 + 276, 0);
__storeI32($l4 + 284, 0);
} while (false);
$l13 = ($l4 + 168) & 0xFFFFFFFF;
$t50 = __loadI64($l4 + 280);
__storeI64($l4 + 440, $t50);
$t51 = __loadI64($l4 + 272);
__storeI64($l4 + 432, $t51);
$t52 = __loadI64($l4 + 264);
__storeI64($l4 + 424, $t52);
$l14 = ($l2 + 1) & 0xFFFFFFFF;
$l15 = (int)(($l14 === 0));
$l16 = ($l6 + 2264) & 0xFFFFFFFF;
$t53 = __loadI64($l16);
$l17 = $t53;
$l18 = ((($l4 + 336) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l19 = __mul32($l2, 896);
$l12 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t54 = ($l12 !== $l17);
if ($t54) { break 1; }
do {
$t55 = __loadI64($l4 + 440);
$t56 = ($t55 < 1);
if ($t56) { break 1; }
F61::run(($l4 + 424) & 0xFFFFFFFF);
} while (false);
do {
$t57 = __loadI64($l4 + 464);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F61::run(($l4 + 448) & 0xFFFFFFFF);
} while (false);
$t59 = __loadI64($l4 + 488);
$t60 = ($t59 < 1);
if ($t60) { break 8; }
F61::run(($l4 + 472) & 0xFFFFFFFF);
break 8;
} while (false);
$t61 = __loadI64($l16);
$t62 = !__ltu64($l12, $t61);
if ($t62) { break 5; }
$l20 = __add64($l12, 1);
__storeI64($l4 + 392, 0);
__storeI64($l4 + 400, 0);
__storeI64($l4 + 408, 0);
__storeI64($l4 + 416, 0);
$t63 = __loadI32($l0 + 4752);
$l21 = $t63;
$l8 = ($l21 + $l19) & 0xFFFFFFFF;
$t64 = __loadI32($l6 + 2256);
$l11 = ($t64 + (__mul32((($l12 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l22 = ($l11 + 32) & 0xFFFFFFFF;
$t65 = __loadI64($l22);
$l12 = $t65;
$t66 = __loadI64($l0 + 4760);
$l23 = $t66;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l12 === 0);
if ($t67) { break 2; }
$l9 = 32;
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
$t68 = __loadI32($l11 + 24);
$l5 = ($t68 + $l2) & 0xFFFFFFFF;
$t69 = __loadI328U($l5);
$t70 = $t69;
if ($t70 === 0) { break 3; } elseif ($t70 === 1) { break 6; } elseif ($t70 === 2) { break 23; } elseif ($t70 === 3) { break 5; } elseif ($t70 === 4) { break 4; } elseif ($t70 === 5) { break 2; } elseif ($t70 === 6) { break 1; } elseif ($t70 === 7) { break 23; } elseif ($t70 === 8) { break 23; } elseif ($t70 === 9) { break 23; } elseif ($t70 === 10) { break 23; } elseif ($t70 === 11) { break 23; } elseif ($t70 === 12) { break 23; } elseif ($t70 === 13) { break 23; } elseif ($t70 === 14) { break 23; } elseif ($t70 === 15) { break 23; } else { break 3; }
} while (false);
$l9 = 56;
} while (false);
$t71 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l24 = $t71;
$t72 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l24 < -6917529027641081856));
$t73 = ((($l10) ? ((__shru64($l24, 56)) & 31) : $t72) !== 4);
if ($t73) { break 21; }
$l25 = ($l5 + 8) & 0xFFFFFFFF;
$t74 = __loadI32($l25);
$t75 = __loadI32((($l10) ? $l25 : $t74));
$t76 = ($t75 !== 1701273968);
if ($t76) { break 21; }
$t77 = $l15;
if ($t77) { break 5; }
$t78 = __loadI328U((($l5 + $l9) & 0xFFFFFFFF));
F764::run(($l4 + 96) & 0xFFFFFFFF, $t78, $l14);
$t79 = __loadI64($l4 + 112);
__storeI64($l4 + 208, $t79);
$t80 = __loadI64($l4 + 104);
__storeI64($l4 + 200, $t80);
$t81 = __loadI64($l4 + 96);
__storeI64($l4 + 192, $t81);
$t82 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
$l5 = $t82;
$t83 = __loadI64($l4 + 208);
$t84 = ($t83 < 1);
if ($t84) { break 16; }
F61::run(($l4 + 192) & 0xFFFFFFFF);
$t85 = $l5 & 1;
if ($t85) { break 23; }
break 21;
} while (false);
$l9 = ($l5 + 8) & 0xFFFFFFFF;
$t86 = __loadI32($l9);
$t87 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l24 = $t87;
$l10 = (int)(($l24 < -6917529027641081856));
$l25 = ($l10) ? $l9 : $t86;
do {
do {
$t88 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l24 = ($l10) ? ((__shru64($l24, 56)) & 31) : $t88;
$l26 = __add64($l24, -17);
$t89 = !__ltu64(1, $l26);
if ($t89) { break 1; }
$t90 = ($l24 !== 11);
if ($t90) { break 2; }
$t91 = F20::run($l25, 272580, 11);
$t92 = $t91;
if ($t92) { break 21; }
$t93 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF);
$t94 = (($t93 & 1) === 0);
if ($t94) { break 22; }
break 24;
} while (false);
$t95 = ($l26 & 0xFFFFFFFF);
if ($t95 === 0) { break 19; } elseif ($t95 === 1) { break 18; } else { break 19; }
} while (false);
$t96 = ($l24 !== 24);
if ($t96) { break 19; }
$t97 = F20::run($l25, 272592, 24);
$t98 = $t97;
if ($t98) { break 19; }
F875::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF);
$t99 = __loadI64($l4 + 64);
__storeI64($l4 + 256, $t99);
$t100 = __loadI64($l4 + 56);
__storeI64($l4 + 248, $t100);
$t101 = __loadI64($l4 + 48);
__storeI64($l4 + 240, $t101);
$t102 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
$l5 = $t102;
$t103 = __loadI64($l4 + 256);
$t104 = ($t103 < 1);
if ($t104) { break 15; }
F61::run(($l4 + 240) & 0xFFFFFFFF);
$t105 = (($l5 & 1) === 0);
if ($t105) { break 20; }
break 22;
} while (false);
$l9 = ($l5 + 8) & 0xFFFFFFFF;
$t106 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l24 = $t106;
$t107 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l5 = (int)(($l24 < -6917529027641081856));
$l24 = __add64((($l5) ? ((__shru64($l24, 56)) & 31) : $t107), -4);
$t108 = __ltu64(5, $l24);
if ($t108) { break 11; }
$t109 = ($l24 & 0xFFFFFFFF);
if ($t109 === 0) { break 9; } elseif ($t109 === 1) { break 11; } elseif ($t109 === 2) { break 11; } elseif ($t109 === 3) { break 8; } elseif ($t109 === 4) { break 11; } elseif ($t109 === 5) { break 10; } else { break 9; }
} while (false);
$t110 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l24 = $t110;
$t111 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l9 = (int)(($l24 < -6917529027641081856));
$l24 = __add64((($l9) ? ((__shru64($l24, 56)) & 31) : $t111), -4);
$t112 = __ltu64(3, $l24);
if ($t112) { break 18; }
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t113 = ($l24 & 0xFFFFFFFF);
if ($t113 === 0) { break 4; } elseif ($t113 === 1) { break 18; } elseif ($t113 === 2) { break 18; } elseif ($t113 === 3) { break 5; } else { break 4; }
} while (false);
$t114 = ($l15 === 0);
if ($t114) { break 2; }
F38::run(1468380421, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1468380421, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F876::run(($l4 + 72) & 0xFFFFFFFF, $l14);
$t115 = __loadI64($l4 + 88);
__storeI64($l4 + 232, $t115);
$t116 = __loadI64($l4 + 80);
__storeI64($l4 + 224, $t116);
$t117 = __loadI64($l4 + 72);
__storeI64($l4 + 216, $t117);
$t118 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
$l5 = $t118;
$t119 = __loadI64($l4 + 232);
$t120 = ($t119 < 1);
if ($t120) { break 10; }
F61::run(($l4 + 216) & 0xFFFFFFFF);
$t121 = (($l5 & 1) === 0);
if ($t121) { break 15; }
break 17;
} while (false);
$t122 = __loadI32($l5);
$t123 = __loadI32((($l9) ? $l5 : $t122));
$t124 = ($t123 !== 1954047348);
if ($t124) { break 14; }
break 2;
} while (false);
$t125 = __loadI32($l5);
$t126 = F20::run(($l9) ? $l5 : $t125, 264112, 7);
$t127 = $t126;
if ($t127) { break 13; }
} while (false);
$t128 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF);
$t129 = (($t128 & 1) === 0);
if ($t129) { break 12; }
break 14;
} while (false);
$t130 = __loadI32($l9);
$t131 = F20::run(($l5) ? $l9 : $t130, 264112, 7);
$t132 = $t131;
if ($t132) { break 3; }
break 4;
} while (false);
$t133 = __loadI32($l9);
$t134 = __loadI32((($l5) ? $l9 : $t133));
$t135 = ($t134 === 1954047348);
if ($t135) { break 3; }
break 2;
} while (false);
$t136 = __loadI32($l9);
$t137 = F20::run(($l5) ? $l9 : $t136, 302257, 9);
$t138 = ($t137 === 0);
if ($t138) { break 2; }
} while (false);
$t139 = __ltu64($l7, $l23);
if ($t139) { break 2; }
F41::run(1468380421, 209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t140 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF);
$t141 = (($t140 & 1) === 0);
if ($t141) { break 7; }
break 9;
} while (false);
$t142 = __loadI32($l8 + 640);
$t143 = __loadI64($l8 + 648);
$l24 = $t143;
F877::run(($l4 + 336) & 0xFFFFFFFF, (($l24 === 0)) ? 437376 : $t142, $l24, $l9);
$t144 = __loadI328U($l4 + 336);
$t145 = ($t144 === 0);
if ($t145) { break 6; }
$t146 = __loadI64($l18 + 16);
__storeI64($l4 + 384, $t146);
$t147 = __loadI64($l18 + 8);
__storeI64($l4 + 376, $t147);
$t148 = __loadI64($l18);
__storeI64($l4 + 368, $t148);
$t149 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 368) & 0xFFFFFFFF);
$l5 = $t149;
$t150 = __loadI64($l4 + 384);
$t151 = ($t150 >= 1);
if ($t151) { break 2; }
} while (false);
$t152 = (($l5 & 1) === 0);
if ($t152) { break 5; }
break 7;
} while (false);
F61::run(($l4 + 368) & 0xFFFFFFFF);
$t153 = (($l5 & 1) === 0);
if ($t153) { break 4; }
break 6;
} while (false);
$t154 = F20::run($l25, 272655, 18);
$t155 = $t154;
if ($t155) { break 2; }
$t156 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 448) & 0xFFFFFFFF);
$t157 = (($t156 & 1) === 0);
if ($t157) { break 3; }
break 5;
} while (false);
$t158 = F20::run($l25, 272617, 17);
$t159 = $t158;
if ($t159) { break 1; }
$t160 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 424) & 0xFFFFFFFF);
$t161 = (($t160 & 1) === 0);
if ($t161) { break 2; }
break 4;
} while (false);
$t162 = F874::run(($l4 + 392) & 0xFFFFFFFF, $l9);
$t163 = $t162 & 1;
if ($t163) { break 3; }
} while (false);
$l12 = __add64($l12, -1);
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t164 = __loadI64($l22);
$t165 = ($t164 !== 0);
if ($t165) { break 1; }
$t166 = F874::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF);
} while (false);
F120::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF);
$t167 = __loadI32($l4 + 32);
$t168 = __loadI64($l4 + 40);
F598::run(($l4 + 8) & 0xFFFFFFFF, $t167, $t168);
$t169 = __loadI64($l4 + 24);
$l12 = $t169;
$t170 = __loadI64($l4 + 16);
$l24 = $t170;
$t171 = __loadI32($l4 + 12);
$l2 = $t171;
$t172 = __loadI32($l4 + 8);
$l5 = $t172;
F118::run(($l4 + 392) & 0xFFFFFFFF);
do {
$t173 = __loadI64($l0 + 4440);
$t174 = __loadI32($l1 + 88);
$l10 = $t174;
$t175 = !__ltu64($l10, $t173);
if ($t175) { break 1; }
$t176 = !__ltu64($l7, $l23);
if ($t176) { break 3; }
$l9 = 0;
do {
$t177 = __loadI64((($l8 + 600) & 0xFFFFFFFF));
$t178 = ($t177 !== 0);
if ($t178) { break 1; }
$t179 = __loadI32($l0 + 4432);
$t180 = __loadF64((($t179 + (__mul32($l10, 96))) & 0xFFFFFFFF));
$l27 = $t180;
$t181 = __loadF64($l8 + 816);
$t182 = (((int)((($l3 - ((($l27 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l27))[1]) & 9223372036854775807))) ? (0.0) : $l27) : (0.0))) <= ($t181 + (1.0))))) === 0);
if ($t182) { break 1; }
$l9 = 1;
} while (false);
do {
$t183 = __loadI32($l8 + 616);
$t184 = __loadI64($l8 + 624);
$l26 = $t184;
$t185 = F878::run((($l26 === 0)) ? 437376 : $t183, $l26, $l11);
$t186 = $t185 & 1;
if ($t186) { break 1; }
$t187 = __loadI64($l11 + 16);
$l26 = $t187;
__storeI64($l4 + 160, $l26);
$t188 = __loadI64($l11 + 8);
__storeI64($l4 + 152, $t188);
$t189 = __loadI64($l11);
__storeI64($l4 + 144, $t189);
do {
do {
$t190 = ($l26 > 0);
if ($t190) { break 1; }
$t191 = ($l26 !== -5764607523034234880);
if ($t191) { break 2; }
} while (false);
F179::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 176, $l24);
__storeI32($l4 + 172, $l2);
__storeI32($l4 + 168, $l5);
__storeI64($l4 + 184, $l12);
do {
do {
$t192 = ($l12 > 0);
if ($t192) { break 1; }
$t193 = ($l12 !== -5764607523034234880);
if ($t193) { break 2; }
} while (false);
F179::run($l13);
} while (false);
do {
$t194 = __loadI64($l0 + 4768);
$t195 = ($t194 !== 0);
if ($t195) { break 1; }
__storeI64($l4 + 568, 0);
__storeI64($l4 + 584, 0);
__storeI64($l4 + 576, $l23);
__storeI32($l4 + 568, $l21);
F363::run(($l4 + 568) & 0xFFFFFFFF, $l23, $l23, 2936760843);
$t196 = __loadI32($l4 + 568);
$l21 = $t196;
__storeI32($l0 + 4752, $l21);
$t197 = __loadI64($l4 + 576);
$l23 = $t197;
__storeI64($l0 + 4760, $l23);
$t198 = __loadI64($l4 + 584);
__storeI64($l0 + 4768, $t198);
} while (false);
F879::run(((($l21 + $l19) & 0xFFFFFFFF) + 616) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t199 = ($l9 === 0);
if ($t199) { break 1; }
$t200 = !__ltu64($l7, $l23);
if ($t200) { break 5; }
$t201 = __loadI32($l0 + 4752);
$l8 = $t201;
$l9 = ($l8 + $l19) & 0xFFFFFFFF;
$t202 = __loadI32($l9 + 664);
$t203 = __loadI64($l9 + 672);
$l26 = $t203;
$t204 = F878::run((($l26 === 0)) ? 437376 : $t202, $l26, $l11);
$t205 = $t204 & 1;
if ($t205) { break 1; }
$t206 = __loadI64($l11 + 16);
$l26 = $t206;
__storeI64($l4 + 160, $l26);
$t207 = __loadI64($l11 + 8);
__storeI64($l4 + 152, $t207);
$t208 = __loadI64($l11);
__storeI64($l4 + 144, $t208);
do {
do {
$t209 = ($l26 > 0);
if ($t209) { break 1; }
$t210 = ($l26 !== -5764607523034234880);
if ($t210) { break 2; }
} while (false);
F179::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 176, $l24);
__storeI32($l4 + 172, $l2);
__storeI32($l4 + 168, $l5);
__storeI64($l4 + 184, $l12);
do {
do {
$t211 = ($l12 > 0);
if ($t211) { break 1; }
$t212 = ($l12 !== -5764607523034234880);
if ($t212) { break 2; }
} while (false);
F179::run($l13);
} while (false);
do {
$t213 = __loadI64($l0 + 4768);
$t214 = ($t213 !== 0);
if ($t214) { break 1; }
__storeI64($l4 + 544, 0);
__storeI64($l4 + 560, 0);
__storeI64($l4 + 552, $l23);
__storeI32($l4 + 544, $l8);
F363::run(($l4 + 544) & 0xFFFFFFFF, $l23, $l23, 2936760843);
$t215 = __loadI32($l4 + 544);
$l8 = $t215;
__storeI32($l0 + 4752, $l8);
$t216 = __loadI64($l4 + 552);
$l23 = $t216;
__storeI64($l0 + 4760, $l23);
$t217 = __loadI64($l4 + 560);
__storeI64($l0 + 4768, $t217);
} while (false);
F879::run(((($l8 + $l19) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
} while (false);
$t218 = !__ltu64($l7, $l23);
if ($t218) { break 5; }
$t219 = __loadI32($l0 + 4752);
$l9 = $t219;
do {
$t220 = __loadI64($l0 + 4768);
$t221 = ($t220 !== 0);
if ($t221) { break 1; }
__storeI64($l4 + 520, 0);
__storeI64($l4 + 536, 0);
__storeI64($l4 + 528, $l23);
__storeI32($l4 + 520, $l9);
F363::run(($l4 + 520) & 0xFFFFFFFF, $l23, $l23, 2936760843);
$t222 = __loadI32($l4 + 520);
$l9 = $t222;
__storeI32($l0 + 4752, $l9);
$t223 = __loadI64($l4 + 528);
__storeI64($l0 + 4760, $t223);
$t224 = __loadI64($l4 + 536);
__storeI64($l0 + 4768, $t224);
} while (false);
F457::run(((($l9 + $l19) & 0xFFFFFFFF) + 640) & 0xFFFFFFFF, $l11, $l5, $l2, $l24, $l12);
$l12 = $l20;
continue 2;
} while (false);
break;
}
F41::run(1468380421, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1468380421, 288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1468380421, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1468380421, 363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1468380421, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1468380421, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 592) & 0xFFFFFFFF;
}
}
