<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1569 {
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
$l24 = 0;
$l7 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
__storeI64($l7 + 232, 0);
__storeI64($l7 + 224, 0);
__storeI64($l7 + 216, 0);
__storeI64($l7 + 208, 0);
__storeI64($l7 + 176, 0);
__storeI64($l7 + 184, 0);
__storeI64($l7 + 192, 0);
__storeI64($l7 + 200, 0);
$l9 = __add64($l5, 1);
$l10 = ($l7 + 392) & 0xFFFFFFFF;
$l11 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l12 = $l8;
$t0 = ($l12 !== $l4);
if ($t0) { break 1; }
$l12 = $l4;
break 3;
} while (false);
$l8 = __add64($l12, 1);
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
do {
$l13 = ($l3 + (__mul32((($l12 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t1 = __loadI328U($l13);
$t2 = $t1;
if ($t2 === 0) { break 13; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 14; } elseif ($t2 === 3) { break 15; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 16; } elseif ($t2 === 6) { break 3; } elseif ($t2 === 7) { break 4; } elseif ($t2 === 8) { break 5; } elseif ($t2 === 9) { break 6; } elseif ($t2 === 10) { break 17; } elseif ($t2 === 11) { break 18; } elseif ($t2 === 12) { break 7; } elseif ($t2 === 13) { break 8; } elseif ($t2 === 14) { break 19; } elseif ($t2 === 15) { break 20; } elseif ($t2 === 16) { break 21; } elseif ($t2 === 17) { break 9; } elseif ($t2 === 18) { break 23; } elseif ($t2 === 19) { break 22; } elseif ($t2 === 20) { break 24; } elseif ($t2 === 21) { break 10; } elseif ($t2 === 22) { break 25; } elseif ($t2 === 23) { break 11; } elseif ($t2 === 24) { break 11; } elseif ($t2 === 25) { break 12; } elseif ($t2 === 26) { break 43; } elseif ($t2 === 27) { break 43; } else { break 13; }
} while (false);
$t3 = __loadI64($l1 + 8);
$t4 = !__ltu64($l11, $t3);
if ($t4) { break 42; }
$t5 = __loadI32($l1);
$t6 = __loadI32((($t5 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t6;
$t7 = ($l14 === 0);
if ($t7) { break 42; }
$t8 = __loadI64($l1 + 32);
$t9 = !__ltu64($l11, $t8);
if ($t9) { break 25; }
$t10 = __loadI32($l1 + 24);
$t11 = __loadI32((($t10 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t12 = ($l14 === $t11);
if ($t12) { continue 41; }
break 42;
} while (false);
$t13 = __loadI64($l1 + 80);
$t14 = !__ltu64($l11, $t13);
if ($t14) { break 41; }
$t15 = __loadI32($l1 + 72);
$t16 = __loadI32((($t15 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t16;
$t17 = ($l14 === 0);
if ($t17) { break 41; }
$t18 = __loadI64($l1 + 104);
$t19 = !__ltu64($l11, $t18);
if ($t19) { break 25; }
$t20 = __loadI32($l1 + 96);
$t21 = __loadI32((($t20 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t22 = ($l14 === $t21);
if ($t22) { continue 40; }
break 41;
} while (false);
$t23 = __loadI32($l13 + 12);
$l15 = $t23;
$t24 = __loadI32($l13 + 8);
$l16 = $t24;
$t25 = __loadI64($l13 + 24);
$l17 = $t25;
$t26 = ($l17 === 0);
if ($t26) { break 38; }
$t27 = __loadI32($l13 + 16);
$l18 = $t27;
$t28 = F1571::run($l0, $l1, $l2, $l18, $l17, $l5, $l6);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 40; }
do {
do {
$t30 = __loadI64($l0 + 152);
$l19 = $t30;
$t31 = !__ltu64($l11, $l19);
if ($t31) { break 1; }
$t32 = __loadI32($l0 + 144);
$l20 = $t32;
$t33 = __loadI32((($l20 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l14 = $t33;
$t34 = ($l14 === 4294967295);
if ($t34) { break 42; }
$t35 = __ltu64($l14, $l19);
if ($t35) { break 2; }
F48::run(512215226, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ((($l20 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t36 = __loadI32($l6);
$l21 = $t36;
$l22 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = __loadI32($l14);
$l14 = $t37;
$t38 = ($l14 === 4294967295);
if ($t38) { break 2; }
$t39 = ($l21 === 0);
if ($t39) { break 2; }
$t40 = !__ltu64($l14, $l19);
if ($t40) { break 28; }
do {
$l13 = ($l20 + (__mul32($l14, 28))) & 0xFFFFFFFF;
$t41 = __loadI328U((($l13 + 26) & 0xFFFFFFFF));
$t42 = ($t41 !== 1);
if ($t42) { break 1; }
do {
$t43 = ($l14 !== $l2);
if ($t43) { break 1; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$t44 = $l22;
if ($t44) { break 5; }
F45::run(512215226, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = F1571::run($l0, $l1, $l14, $l18, $l17, $l5, $l6);
$l14 = $t45;
$t46 = __loadI32($l6);
$l21 = $t46;
$t47 = (($l14 & 1) === 0);
if ($t47) { break 1; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$t48 = ($l22 === 0);
if ($t48) { break 30; }
} while (false);
$l14 = ($l13 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t49 = ($l22 === 0);
if ($t49) { break 41; }
} while (false);
$t50 = F1572::run($l22, $l16, $l15);
$t51 = $t50 & 1;
if ($t51) { continue 39; }
break 40;
} while (false);
$t52 = __loadI32($l13 + 12);
$l22 = $t52;
$t53 = __loadI32($l13 + 8);
$l20 = $t53;
$t54 = __loadI64($l13 + 24);
$l17 = $t54;
$t55 = ($l17 === 0);
if ($t55) { break 36; }
$t56 = __loadI32($l13 + 16);
$l16 = $t56;
$t57 = F1571::run($l0, $l1, $l2, $l16, $l17, $l5, $l6);
$t58 = (($t57 & 1) === 0);
if ($t58) { break 39; }
do {
$t59 = __loadI64($l0 + 152);
$l19 = $t59;
$t60 = __ltu64($l11, $l19);
if ($t60) { break 1; }
F48::run(512215226, 275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t61 = __loadI32($l6);
$l21 = $t61;
$t62 = __loadI32($l0 + 144);
$l13 = $t62;
$l18 = 1;
$l14 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t63 = __loadI32((((($l13 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l14 = $t63;
$t64 = ($l14 === 4294967295);
if ($t64) { break 2; }
$t65 = ($l21 === 0);
if ($t65) { break 2; }
$t66 = !__ltu64($l14, $l19);
if ($t66) { break 28; }
$t67 = __loadI328U((((($l13 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t68 = ($t67 !== 1);
if ($t68) { continue 1; }
$t69 = F1571::run($l0, $l1, $l14, $l16, $l17, $l5, $l6);
$l15 = $t69;
$t70 = __loadI32($l6);
$l21 = $t70;
$t71 = (($l15 & 1) === 0);
if ($t71) { continue 1; }
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t72 = $l18;
if ($t72) { continue 1; }
break;
}
F45::run(512215226, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t73 = F1572::run($l18, $l20, $l22);
$t74 = $t73 & 1;
if ($t74) { continue 38; }
break 39;
} while (false);
$t75 = __loadI64($l1 + 80);
$t76 = !__ltu64($l11, $t75);
if ($t76) { break 38; }
$t77 = __loadI32($l1 + 72);
$t78 = __loadI32((($t77 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t78;
$t79 = ($l14 === 0);
if ($t79) { break 38; }
$t80 = __loadI32($l13 + 8);
$t81 = __loadI32($l13 + 12);
$t82 = F1572::run($l14, $t80, $t81);
$t83 = $t82 & 1;
if ($t83) { continue 37; }
break 38;
} while (false);
$t84 = __loadI64($l1 + 80);
$t85 = !__ltu64($l11, $t84);
if ($t85) { break 37; }
$t86 = __loadI32($l1 + 72);
$t87 = __loadI32((($t86 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t87;
$t88 = ($l14 === 0);
if ($t88) { break 37; }
$t89 = __loadI64($l1 + 104);
$t90 = __ltu64($l11, $t89);
if ($t90) { break 33; }
F48::run(512215226, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t91 = F1567::run($l0, $l2, 1247640);
$t92 = $t91 & 1;
if ($t92) { break 1; }
$t93 = F1567::run($l0, $l2, 1220840);
$t94 = (($t93 & 1) === 0);
if ($t94) { break 37; }
} while (false);
$t95 = F1334::run($l0, $l2, 1232744);
$t96 = $t95 & 1;
if ($t96) { continue 35; }
break 36;
} while (false);
$t97 = F1567::run($l0, $l2, 1243944);
$t98 = $t97 & 1;
if ($t98) { break 28; }
$t99 = F1567::run($l0, $l2, 1247736);
$t100 = (($t99 & 1) === 0);
if ($t100) { break 35; }
$t101 = F1334::run($l0, $l2, 1238536);
$t102 = $t101 & 1;
if ($t102) { continue 34; }
break 35;
} while (false);
do {
$t103 = F1573::run($l0, $l2);
$t104 = $t103 & 1;
if ($t104) { break 1; }
$t105 = F1567::run($l0, $l2, 1243944);
$t106 = (($t105 & 1) === 0);
if ($t106) { break 35; }
F673::run(($l7 + 176) & 0xFFFFFFFF, $l0, $l2, 1246104);
do {
do {
$t107 = __loadI328U($l7 + 176);
$t108 = $t107;
if ($t108) { break 1; }
$l19 = 4;
$l14 = 0;
$l13 = 1050532;
$l17 = 0;
break 2;
} while (false);
$t109 = __loadI64($l7 + 200);
$l17 = $t109;
$t110 = __loadI64($l7 + 192);
$l19 = $t110;
$t111 = __loadI32($l7 + 188);
$l14 = $t111;
$t112 = __loadI32($l7 + 184);
$l13 = $t112;
} while (false);
__storeI64($l7 + 200, 0);
__storeI64($l7 + 192, 0);
__storeI64($l7 + 184, 0);
__storeI64($l7 + 176, 0);
__storeI64($l7 + 304, $l17);
__storeI64($l7 + 296, $l19);
__storeI32($l7 + 292, $l14);
__storeI32($l7 + 288, $l13);
F65::run(($l7 + 80) & 0xFFFFFFFF, ($l7 + 288) & 0xFFFFFFFF);
$t113 = __loadI64($l7 + 96);
$l17 = $t113;
$t114 = __loadI64($l7 + 88);
$l19 = $t114;
$t115 = __loadI32($l7 + 84);
$l14 = $t115;
$t116 = __loadI32($l7 + 80);
$l13 = $t116;
do {
$t117 = __loadI64($l7 + 304);
$t118 = ($t117 < 1);
if ($t118) { break 1; }
F64::run(($l7 + 288) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 272, $l19);
__storeI32($l7 + 268, $l14);
__storeI32($l7 + 264, $l13);
__storeI64($l7 + 280, $l17);
F831::run(($l7 + 56) & 0xFFFFFFFF, ($l7 + 264) & 0xFFFFFFFF);
$t119 = __loadI64($l7 + 72);
$l19 = $t119;
__storeI64($l7 + 168, $l19);
$t120 = __loadI64($l7 + 64);
$l23 = $t120;
__storeI64($l7 + 160, $l23);
$t121 = __loadI32($l7 + 60);
__storeI32($l7 + 156, $t121);
$t122 = __loadI32($l7 + 56);
$l14 = $t122;
__storeI32($l7 + 152, $l14);
do {
$t123 = ($l17 < 1);
if ($t123) { break 1; }
F64::run(($l7 + 264) & 0xFFFFFFFF);
} while (false);
do {
$l13 = (int)(($l19 < -6917529027641081856));
$t124 = ((($l13) ? ((__shru64($l19, 56)) & 31) : $l23) !== 6);
if ($t124) { break 1; }
$t125 = F21::run(($l13) ? (($l7 + 152) & 0xFFFFFFFF) : $l14, 1054891, 6);
$l14 = $t125;
do {
$t126 = ($l19 < 1);
if ($t126) { break 1; }
F64::run(($l7 + 152) & 0xFFFFFFFF);
} while (false);
$t127 = $l14;
if ($t127) { break 2; }
break 36;
} while (false);
$t128 = ($l19 < 1);
if ($t128) { break 1; }
F64::run(($l7 + 152) & 0xFFFFFFFF);
} while (false);
$t129 = F1334::run($l0, $l2, 1220648);
$t130 = (($t129 & 1) === 0);
if ($t130) { continue 33; }
break 34;
} while (false);
$l21 = ($l13 + 8) & 0xFFFFFFFF;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t131 = ($l14 === 4294967295);
if ($t131) { break 34; }
F673::run(($l7 + 384) & 0xFFFFFFFF, $l0, $l14, 1232648);
do {
$t132 = __loadI328U($l7 + 384);
$t133 = ($t132 === 0);
if ($t133) { break 1; }
$t134 = __loadI64($l10 + 16);
__storeI64($l7 + 432, $t134);
$t135 = __loadI64($l10 + 8);
__storeI64($l7 + 424, $t135);
$t136 = __loadI64($l10);
__storeI64($l7 + 416, $t136);
F65::run(($l7 + 128) & 0xFFFFFFFF, ($l7 + 416) & 0xFFFFFFFF);
$t137 = __loadI64($l7 + 144);
$l17 = $t137;
$t138 = __loadI64($l7 + 136);
$l19 = $t138;
$t139 = __loadI32($l7 + 132);
$l14 = $t139;
$t140 = __loadI32($l7 + 128);
$l20 = $t140;
do {
$t141 = __loadI64($l7 + 432);
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F64::run(($l7 + 416) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 248, $l19);
__storeI32($l7 + 244, $l14);
__storeI32($l7 + 240, $l20);
__storeI64($l7 + 256, $l17);
F831::run(($l7 + 104) & 0xFFFFFFFF, ($l7 + 240) & 0xFFFFFFFF);
$t143 = __loadI64($l7 + 120);
$l19 = $t143;
$t144 = __loadI64($l7 + 112);
$l23 = $t144;
$t145 = __loadI32($l7 + 108);
$l20 = $t145;
$t146 = __loadI32($l7 + 104);
$l14 = $t146;
do {
$t147 = ($l17 < 1);
if ($t147) { break 1; }
F64::run(($l7 + 240) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 364, $l20);
$t148 = __loadI64($l13 + 24);
$l17 = $t148;
$t149 = __loadI64($l13 + 16);
$l24 = $t149;
__storeI64($l7 + 376, $l19);
__storeI64($l7 + 368, $l23);
$t150 = __loadI32($l13 + 8);
$l20 = $t150;
__storeI32($l7 + 360, $l14);
$l13 = (int)(($l19 < -6917529027641081856));
$l14 = ($l13) ? (($l7 + 360) & 0xFFFFFFFF) : $l14;
do {
$l23 = ($l13) ? ((__shru64($l19, 56)) & 31) : $l23;
$l13 = (int)(($l17 < -6917529027641081856));
$l17 = ($l13) ? ((__shru64($l17, 56)) & 31) : $l24;
$t151 = ($l23 !== $l17);
if ($t151) { break 1; }
do {
$t152 = ($l23 === 0);
if ($t152) { break 1; }
$t153 = F21::run($l14, ($l13) ? $l21 : $l20, ($l23 & 0xFFFFFFFF));
$t154 = $t153;
if ($t154) { break 2; }
} while (false);
$l14 = ($l7 + 360) & 0xFFFFFFFF;
$t155 = ($l19 < 1);
if ($t155) { continue 35; }
break 30;
} while (false);
do {
do {
$t156 = F66::run(($l7 + 360) & 0xFFFFFFFF, $l21);
$t157 = (($t156 & 1) === 0);
if ($t157) { break 1; }
$t158 = !__ltu64($l17, $l23);
if ($t158) { break 2; }
$t159 = __loadI328U((($l14 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t159;
do {
$t160 = ($l19 < 1);
if ($t160) { break 1; }
F64::run(($l7 + 360) & 0xFFFFFFFF);
} while (false);
$t161 = (($l14 & 255) === 45);
if ($t161) { continue 36; }
break 37;
} while (false);
$t162 = ($l19 < 1);
if ($t162) { break 36; }
break 27;
} while (false);
$t163 = ($l19 >= 1);
if ($t163) { break 26; }
break 35;
} while (false);
$t164 = __loadI64($l0 + 152);
$t165 = !__ltu64($l14, $t164);
if ($t165) { break 22; }
$t166 = __loadI32($l0 + 144);
$t167 = __loadI32((($t166 + (__mul32($l14, 28))) & 0xFFFFFFFF));
$l14 = $t167;
continue 1;
}
} while (false);
$t168 = __loadI32($l13 + 8);
$t169 = __loadI64($l13 + 16);
$l19 = $t169;
$t170 = F1571::run($l0, $l1, $l2, (($l19 === 0)) ? 1298624 : $t168, $l19, $l5, $l6);
$t171 = $t170 & 1;
if ($t171) { continue 31; }
break 32;
} while (false);
$t172 = __loadI64($l13 + 16);
$l19 = $t172;
$l14 = 80;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t173 = ($l19 === 0);
if ($t173) { break 32; }
$t174 = __loadI32($l6);
$t175 = ($t174 === 0);
if ($t175) { break 32; }
$t176 = __loadI32($l13 + 8);
$l21 = $t176;
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
$l19 = __add64($l19, -1);
$l22 = ($l14 + 88) & 0xFFFFFFFF;
$l14 = $l22;
$t177 = __loadI328U($l20);
$t178 = F1574::run($l0, $l1, $l2, $t177, ((($l21 + $l22) & 0xFFFFFFFF) + 4294967128) & 0xFFFFFFFF, 0, $l9, $l6);
$t179 = $t178 & 1;
if ($t179) { continue 31; }
continue 1;
}
} while (false);
$t180 = __loadI64($l1 + 8);
$t181 = !__ltu64($l11, $t180);
if ($t181) { break 30; }
$t182 = __loadI32($l1);
$t183 = __loadI32((($t182 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t184 = ($t183 === 1);
if ($t184) { continue 29; }
break 30;
} while (false);
$t185 = __loadI64($l1 + 32);
$t186 = !__ltu64($l11, $t185);
if ($t186) { break 29; }
$t187 = __loadI32($l1 + 24);
$t188 = __loadI32((($t187 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t189 = ($t188 === 1);
if ($t189) { continue 28; }
break 29;
} while (false);
$t190 = __loadI64($l1 + 80);
$t191 = !__ltu64($l11, $t190);
if ($t191) { break 28; }
$t192 = __loadI32($l1 + 72);
$t193 = __loadI32((($t192 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t194 = ($t193 === 1);
if ($t194) { continue 27; }
break 28;
} while (false);
$t195 = __loadI64($l1 + 104);
$t196 = !__ltu64($l11, $t195);
if ($t196) { break 27; }
$t197 = __loadI32($l1 + 96);
$t198 = __loadI32((($t197 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t199 = ($t198 === 1);
if ($t199) { continue 26; }
break 27;
} while (false);
$t200 = __loadI64($l0 + 152);
$l19 = $t200;
$t201 = __ltu64($l11, $l19);
if ($t201) { break 21; }
F48::run(512215226, 382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t202 = __loadI64($l0 + 152);
$l19 = $t202;
$t203 = !__ltu64($l11, $l19);
if ($t203) { break 14; }
$t204 = __loadI32($l0 + 144);
$l20 = $t204;
$l13 = ((($l20 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t205 = __loadI32($l13);
$l14 = $t205;
$t206 = ($l14 === 4294967295);
if ($t206) { continue 25; }
$t207 = !__ltu64($l14, $l19);
if ($t207) { break 16; }
$l14 = ($l20 + (__mul32($l14, 28))) & 0xFFFFFFFF;
$t208 = __loadI328U($l14 + 26);
$l21 = $t208;
$t209 = ($l21 === 1);
if ($t209) { break 26; }
$l13 = ($l14 + 8) & 0xFFFFFFFF;
$t210 = ($l21 !== 2);
if ($t210) { continue 1; }
$t211 = __loadI32($l14 + 16);
$t212 = ($t211 === 0);
if ($t212) { continue 1; }
break 26;
}
} while (false);
$t213 = F1575::run($l0, $l2);
$t214 = $t213 & 1;
if ($t214) { continue 23; }
break 24;
} while (false);
$t215 = F1576::run($l0, $l2);
$t216 = (($t215 & 1) === 0);
if ($t216) { break 23; }
$t217 = F1575::run($l0, $l2);
$t218 = (($t217 & 1) === 0);
if ($t218) { continue 22; }
break 23;
} while (false);
$t219 = F1573::run($l0, $l2);
$t220 = (($t219 & 1) === 0);
if ($t220) { break 22; }
$t221 = F1334::run($l0, $l2, 1220648);
$t222 = $t221 & 1;
if ($t222) { continue 21; }
break 22;
} while (false);
$t223 = F1577::run($l0, $l2);
$t224 = $t223 & 1;
if ($t224) { continue 20; }
break 21;
} while (false);
$t225 = F1577::run($l0, $l2);
$t226 = (($t225 & 1) === 0);
if ($t226) { continue 19; }
break 20;
} while (false);
$t227 = __loadI64($l0 + 152);
$l19 = $t227;
$t228 = __ltu64($l11, $l19);
if ($t228) { break 11; }
F48::run(512215226, 505);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t229 = __loadI32($l13 + 8);
$t230 = __loadI64($l13 + 16);
$l19 = $t230;
$t231 = F1571::run($l0, $l1, $l2, (($l19 === 0)) ? 1298624 : $t229, $l19, $l5, $l6);
$t232 = (($t231 & 1) === 0);
if ($t232) { continue 17; }
break 18;
} while (false);
F48::run(512215226, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(512215226, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(512215226, 574);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(213691075, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(213691075, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l7 + 360) & 0xFFFFFFFF);
break 9;
} while (false);
$t233 = __loadI32($l0 + 144);
$l13 = $t233;
$t234 = __loadI32((($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l14 = $t234;
$t235 = ($l14 === 4294967295);
if ($t235) { continue 7; }
do {
$t236 = !__ltu64($l14, $l19);
if ($t236) { break 1; }
$t237 = __loadI328U((((($l13 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t238 = ($t237 === 0);
if ($t238) { continue 8; }
break 9;
} while (false);
F48::run(512215226, 515);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t239 = F1334::run($l0, $l2, 1238608);
$t240 = (($t239 & 1) === 0);
if ($t240) { break 7; }
F673::run(($l7 + 208) & 0xFFFFFFFF, $l0, $l2, 1246104);
do {
do {
$t241 = __loadI328U($l7 + 208);
$t242 = $t241;
if ($t242) { break 1; }
$l19 = 4;
$l14 = 0;
$l13 = 1050532;
$l17 = 0;
break 2;
} while (false);
$t243 = __loadI64($l7 + 232);
$l17 = $t243;
$t244 = __loadI64($l7 + 224);
$l19 = $t244;
$t245 = __loadI32($l7 + 220);
$l14 = $t245;
$t246 = __loadI32($l7 + 216);
$l13 = $t246;
} while (false);
__storeI64($l7 + 232, 0);
__storeI64($l7 + 224, 0);
__storeI64($l7 + 216, 0);
__storeI64($l7 + 208, 0);
__storeI64($l7 + 352, $l17);
__storeI64($l7 + 344, $l19);
__storeI32($l7 + 340, $l14);
__storeI32($l7 + 336, $l13);
F65::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF);
$t247 = __loadI64($l7 + 48);
$l17 = $t247;
$t248 = __loadI64($l7 + 40);
$l19 = $t248;
$t249 = __loadI32($l7 + 36);
$l14 = $t249;
$t250 = __loadI32($l7 + 32);
$l13 = $t250;
do {
$t251 = __loadI64($l7 + 352);
$t252 = ($t251 < 1);
if ($t252) { break 1; }
F64::run(($l7 + 336) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 320, $l19);
__storeI32($l7 + 316, $l14);
__storeI32($l7 + 312, $l13);
__storeI64($l7 + 328, $l17);
F831::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF);
$t253 = __loadI64($l7 + 24);
$l19 = $t253;
$t254 = __loadI64($l7 + 16);
$l23 = $t254;
$t255 = __loadI32($l7 + 12);
$l13 = $t255;
$t256 = __loadI32($l7 + 8);
$l14 = $t256;
do {
$t257 = ($l17 < 1);
if ($t257) { break 1; }
F64::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 444, $l13);
__storeI32($l7 + 440, $l14);
__storeI64($l7 + 456, $l19);
__storeI64($l7 + 448, $l23);
$l13 = 0;
do {
$l17 = __add64(((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l23), -5);
$t258 = __ltu64(3, $l17);
if ($t258) { break 1; }
do {
do {
$t259 = ($l17 & 0xFFFFFFFF);
if ($t259 === 0) { break 2; } elseif ($t259 === 1) { break 3; } elseif ($t259 === 2) { break 3; } elseif ($t259 === 3) { break 1; } else { break 2; }
} while (false);
$t260 = __loadI64(((($l19 < -6917529027641081856)) ? (($l7 + 440) & 0xFFFFFFFF) : $l14));
$t261 = ($t260 !== 8678263220334848099);
if ($t261) { break 2; }
$l14 = ($l7 + 440) & 0xFFFFFFFF;
$t262 = ($l19 < 1);
if ($t262) { continue 8; }
break 3;
} while (false);
$t263 = F21::run((($l19 < -6917529027641081856)) ? (($l7 + 440) & 0xFFFFFFFF) : $l14, 1054359, 5);
$l13 = (int)(($t263 === 0));
} while (false);
do {
$t264 = ($l19 < 1);
if ($t264) { break 1; }
F64::run(($l7 + 440) & 0xFFFFFFFF);
} while (false);
$t265 = $l13;
if ($t265) { continue 6; }
break 7;
} while (false);
F64::run($l14);
continue 5;
} while (false);
$t266 = __loadI32($l0 + 144);
$l13 = $t266;
$t267 = __loadI32((($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l14 = $t267;
$t268 = ($l14 === 4294967295);
if ($t268) { continue 4; }
do {
$t269 = !__ltu64($l14, $l19);
if ($t269) { break 1; }
$t270 = __loadI328U((((($l13 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t271 = ($t270 === 0);
if ($t271) { continue 5; }
break 6;
} while (false);
F48::run(512215226, 392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t272 = __loadI32($l1 + 96);
$t273 = __loadI32((($t272 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t273;
$l14 = ($l21 - $l14) & 0xFFFFFFFF;
$t274 = ($l14 > $l21);
if ($t274) { break 1; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t275 = ($l14 === 0);
if ($t275) { break 2; }
$t276 = __loadI32($l13 + 8);
$t277 = __loadI32($l13 + 12);
$t278 = F1572::run($l14, $t276, $t277);
$t279 = $t278 & 1;
if ($t279) { continue 5; }
break 6;
} while (false);
F45::run(512215226, 367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(512215226, 366);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t280 = __loadI64($l1 + 8);
$t281 = !__ltu64($l11, $t280);
if ($t281) { break 3; }
$t282 = __loadI32($l1);
$t283 = __loadI32((($t282 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t283;
$t284 = ($l14 === 0);
if ($t284) { break 3; }
do {
$t285 = __loadI64($l1 + 32);
$t286 = __ltu64($l11, $t285);
if ($t286) { break 1; }
F48::run(512215226, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t287 = __loadI32($l1 + 24);
$t288 = __loadI32((($t287 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t288;
$l14 = ($l13 - $l14) & 0xFFFFFFFF;
$t289 = ($l14 > $l13);
if ($t289) { break 1; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t290 = ($l14 === 0);
if ($t290) { break 2; }
$t291 = F1572::run($l14, $l20, $l22);
$t292 = $t291 & 1;
if ($t292) { continue 4; }
break 5;
} while (false);
F45::run(512215226, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(512215226, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t293 = __loadI64($l1 + 8);
$t294 = !__ltu64($l11, $t293);
if ($t294) { break 2; }
$t295 = __loadI32($l1);
$t296 = __loadI32((($t295 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t296;
$t297 = ($l14 === 0);
if ($t297) { break 2; }
$t298 = F1572::run($l14, $l16, $l15);
$t299 = $t298 & 1;
if ($t299) { continue 1; }
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l7 + 464) & 0xFFFFFFFF;
return (int)(!__ltu64($l12, $l4));
}
}
