<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F152 {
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
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI328U($l3 + 2869);
$l5 = $t0;
$t1 = $l5;
if ($t1) { break 1; }
$t2 = __loadI328U($l3 + 2871);
$l6 = $t2;
$t3 = __loadF64($l3 + 2672);
F1227::run($l4, $l2, $l6, $t3);
$t4 = __loadI64($l4 + 16);
$l7 = $t4;
$t5 = __loadI64($l4 + 8);
$l8 = $t5;
$t6 = __loadI32($l4 + 4);
$l2 = $t6;
$t7 = __loadI32($l4);
$l5 = $t7;
break 2;
} while (false);
__storeI64($l4 + 460, 0);
__storeI32($l4 + 456, 309776);
__storeI64($l4 + 468, 0);
__storeI32($l4 + 476, 0);
F1476::run(($l4 + 48) & 0xFFFFFFFF, $l2, $l5, ($l4 + 456) & 0xFFFFFFFF);
$t8 = __loadI64($l4 + 64);
__storeI64($l4 + 400, $t8);
$t9 = __loadI64($l4 + 56);
__storeI64($l4 + 392, $t9);
$t10 = __loadI64($l4 + 48);
__storeI64($l4 + 384, $t10);
$t11 = __loadI328U($l3 + 2871);
$l6 = $t11;
$t12 = __loadF64($l3 + 2672);
F1227::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 384) & 0xFFFFFFFF, $l6, $t12);
$t13 = __loadI64($l4 + 40);
$l7 = $t13;
$t14 = __loadI64($l4 + 32);
$l8 = $t14;
$t15 = __loadI32($l4 + 28);
$l2 = $t15;
$t16 = __loadI32($l4 + 24);
$l5 = $t16;
$t17 = __loadI64($l4 + 400);
$t18 = ($t17 <= 0);
if ($t18) { break 1; }
F61::run(($l4 + 384) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 432, $l5);
__storeI32($l4 + 436, $l2);
__storeI64($l4 + 440, $l8);
__storeI64($l4 + 448, $l7);
do {
do {
$t19 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l8) !== 0);
if ($t19) { break 1; }
do {
$t20 = ($l7 < 1);
if ($t20) { break 1; }
F61::run(($l4 + 432) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 33);
break 2;
} while (false);
$t21 = __loadI32($l3 + 1848);
$t22 = __loadI64((($l3 + 1856) & 0xFFFFFFFF));
$t23 = __loadI3216U($l3 + 2828);
$t24 = __loadI328U($l3 + 2865);
$t25 = __loadF64($l3 + 2784);
$t26 = F158::run($l1, $t21, $t22, $t23, $t24, $t25);
$l9 = $t26;
do {
do {
do {
$t27 = (($l6 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t27 === 0) { break 1; } elseif ($t27 === 1) { break 2; } else { break 3; }
} while (false);
$t28 = F1709::run($l1, $l9, $l3, ($l4 + 432) & 0xFFFFFFFF);
$l10 = $t28;
do {
$t29 = __loadI64($l4 + 448);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F61::run(($l4 + 432) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l10);
__storeF64($l0, $l10);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
break 3;
} while (false);
F1016::run(($l4 + 408) & 0xFFFFFFFF, ($l4 + 432) & 0xFFFFFFFF, 10);
do {
$t31 = __loadI64($l4 + 448);
$t32 = ($t31 < 1);
if ($t32) { break 1; }
F61::run(($l4 + 432) & 0xFFFFFFFF);
} while (false);
$l10 = 0.0;
$t33 = __loadI64($l4 + 416);
$l8 = $t33;
$l7 = $l8;
$t34 = __loadI32($l4 + 408);
$l5 = $t34;
$l2 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l7 === 0);
if ($t35) { break 2; }
$l7 = __add64($l7, -1);
$t36 = F1709::run($l1, $l9, $l3, $l2);
$t37 = F55::run($l10, $t36);
$l10 = $t37;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t38 = __loadI64($l4 + 424);
F69::run($l5, $l8, $t38);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l10);
__storeF64($l0, $l10);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
break 2;
} while (false);
$l11 = -1.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l10 = 0.0;
$l16 = 0.0;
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
$t39 = __loadI64($l4 + 448);
$l7 = $t39;
$t40 = __loadI64($l4 + 440);
$l2 = (int)(($l7 < -6917529027641081856));
$l8 = ($l2) ? ((__shru64($l7, 56)) & 31) : $t40;
$t41 = __ltu64($l8, $l12);
if ($t41) { break 1; }
$t42 = F1854::run(($l4 + 432) & 0xFFFFFFFF, $l12, 10);
$l7 = $t42;
$t43 = __ltu64($l7, $l12);
if ($t43) { break 6; }
$t44 = __ltu64($l8, $l7);
if ($t44) { break 6; }
$t45 = __loadI32($l4 + 432);
$l2 = ($l2) ? (($l4 + 432) & 0xFFFFFFFF) : $t45;
do {
$t46 = ($l12 === $l8);
if ($t46) { break 1; }
$t47 = __loadI328S((($l2 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t48 = (__s32($t47) <= __s32(4294967231));
if ($t48) { break 6; }
} while (false);
do {
$l17 = (int)(($l7 === $l8));
$t49 = $l17;
if ($t49) { break 1; }
$t50 = __loadI328S((($l2 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t51 = (__s32($t50) <= __s32(4294967231));
if ($t51) { break 5; }
} while (false);
__storeI64($l4 + 352, -5764607523034234880);
__storeI32($l4 + 340, 0);
$l18 = __sub64($l7, $l12);
__storeI64($l4 + 344, $l18);
$l2 = ($l2 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI32($l4 + 336, $l2);
$t52 = F1219::run($l1, $l9, ($l4 + 336) & 0xFFFFFFFF);
$l19 = $t52 & 1;
$t53 = ($l19 === 0);
if ($t53) { break 2; }
__storeI64($l4 + 304, -5764607523034234880);
__storeI64($l4 + 296, $l18);
__storeI32($l4 + 292, 0);
__storeI32($l4 + 288, $l2);
$t54 = __loadF64($l3 + 2632);
$t55 = __loadF64($l3 + 2648);
$t56 = __loadI328U($l3 + 2916);
$t57 = F160::run($l1, $l9, ($l4 + 288) & 0xFFFFFFFF, $t54, $t55, $t56);
$l20 = $t57;
break 3;
} while (false);
do {
$t58 = ($l7 < 1);
if ($t58) { break 1; }
F61::run(($l4 + 432) & 0xFFFFFFFF);
} while (false);
__storeF64($l0 + 24, $l14);
__storeF64($l0 + 16, $l15);
__storeF64($l0 + 8, $l16);
__storeF64($l0, $l10);
__storeI328($l0 + 32, $l13 & 1);
break 9;
} while (false);
__storeI64($l4 + 328, -5764607523034234880);
__storeI64($l4 + 320, $l18);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l2);
$t59 = F1709::run($l1, $l9, $l3, ($l4 + 312) & 0xFFFFFFFF);
$l20 = $t59;
} while (false);
$l21 = __add64($l7, 1);
$l7 = 0;
$t60 = F55::run($l16, $l20);
$l16 = $t60;
$l5 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t61 = ($l18 !== $l7);
if ($t61) { break 1; }
$l22 = $l18;
break 3;
} while (false);
$l7 = __add64($l7, 1);
do {
$t62 = __loadI328S($l5);
$l6 = $t62;
$t63 = (__s32($l6) < __s32(0));
if ($t63) { break 1; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t64 = ($l6 !== 63);
if ($t64) { continue 2; }
} while (false);
break;
}
$l22 = __add64($l7, -1);
} while (false);
$t65 = __loadI328U($l3 + 2883);
$t66 = ($t65 === 1);
if ($t66) { break 4; }
$t67 = __loadI328U($l3 + 2878);
$t68 = $t67;
if ($t68) { break 4; }
$l23 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l23;
$t69 = __ltu64($l18, $l7);
if ($t69) { break 9; }
__storeI64($l4 + 232, -5764607523034234880);
__storeI64($l4 + 224, $l18);
__storeI32($l4 + 220, 0);
__storeI32($l4 + 216, $l2);
$t70 = F1854::run(($l4 + 216) & 0xFFFFFFFF, $l7, 32);
$l8 = $t70;
$t71 = __ltu64($l8, $l7);
if ($t71) { break 4; }
$t72 = __ltu64($l18, $l8);
if ($t72) { break 4; }
do {
$t73 = ($l7 === $l18);
if ($t73) { break 1; }
$t74 = __loadI328S((($l2 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t75 = (__s32($t74) <= __s32(4294967231));
if ($t75) { break 4; }
} while (false);
do {
$l5 = (int)(($l8 === $l18));
$t76 = $l5;
if ($t76) { break 1; }
$t77 = __loadI328S((($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t78 = (__s32($t77) <= __s32(4294967231));
if ($t78) { break 3; }
} while (false);
$l23 = __add64($l8, 1);
$t79 = ($l8 === $l7);
if ($t79) { continue 1; }
$l24 = $l7 | $l12;
$l8 = __sub64($l8, $l7);
$l6 = ($l2 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l25 = 0;
$l26 = ($l5 & $l17) ^ 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = !__ltu64($l25, $l8);
if ($t80) { continue 2; }
$l7 = (__ltu64($l22, $l18)) ? $l25 : $l8;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = !__ltu64($l7, $l8);
if ($t81) { break 2; }
__storeI64($l4 + 208, -5764607523034234880);
__storeI64($l4 + 200, $l8);
__storeI32($l4 + 196, 0);
__storeI32($l4 + 192, $l6);
F273::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF, $l7);
$t82 = __loadI64($l4 + 464);
$l27 = $t82;
do {
do {
do {
do {
do {
do {
$t83 = __loadI32($l4 + 456);
$l5 = $t83;
$t84 = ($l5 === 8212);
if ($t84) { break 1; }
$t85 = ($l5 !== 173);
if ($t85) { break 2; }
$t86 = __loadI328U($l3 + 2880);
$t87 = $t86;
if ($t87) { break 2; }
$t88 = !__ltu64($l25, $l7);
if ($t88) { break 10; }
$l5 = 1;
$t89 = ($l11 < (0.0));
if ($t89) { break 3; }
$l28 = $l11;
break 9;
} while (false);
__storeI64($l4 + 184, -5764607523034234880);
__storeI64($l4 + 176, $l8);
__storeI32($l4 + 172, 0);
__storeI32($l4 + 168, $l6);
$t90 = F1463::run(($l4 + 168) & 0xFFFFFFFF, $l7, $l25);
$t91 = $t90 & 1;
if ($t91) { break 7; }
} while (false);
do {
do {
$t92 = __loadI328U($l3 + 2879);
$t93 = $t92;
if ($t93) { break 1; }
$t94 = F274::run($l5);
$t95 = $t94 & 1;
if ($t95) { break 2; }
break 5;
} while (false);
$t96 = ((($l5 + 4294955007) & 0xFFFFFFFF) < 2);
if ($t96) { break 1; }
$t97 = ($l5 !== 65292);
if ($t97) { break 4; }
} while (false);
do {
$t98 = !__ltu64($l25, $l7);
if ($t98) { break 1; }
$t99 = F276::run($l5);
$t100 = (($t99 & 1) === 0);
if ($t100) { break 7; }
} while (false);
$l27 = __add64($l7, $l27);
$t101 = __ltu64($l27, $l7);
if ($t101) { break 9; }
$t102 = F275::run($l5);
$t103 = $t102 & 1;
if ($t103) { break 2; }
$t104 = !__ltu64($l27, $l8);
if ($t104) { break 2; }
__storeI64($l4 + 160, -5764607523034234880);
__storeI64($l4 + 152, $l8);
__storeI32($l4 + 148, 0);
__storeI32($l4 + 144, $l6);
F273::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF, $l27);
$t105 = __loadI32($l4 + 456);
$l29 = $t105;
$t106 = ($l29 === 8288);
if ($t106) { break 2; }
$l7 = $l27;
$t107 = F276::run($l29);
$t108 = (($t107 & 1) === 0);
if ($t108) { break 6; }
break 4;
} while (false);
__storeI64($l4 + 376, 0);
__storeI64($l4 + 368, 1);
__storeI32($l4 + 364, 0);
__storeI32($l4 + 360, 301597);
$t109 = __loadF64($l3 + 2632);
$t110 = __loadF64($l3 + 2648);
$t111 = __loadI328U($l3 + 2916);
$t112 = F160::run($l1, $l9, ($l4 + 360) & 0xFFFFFFFF, $t109, $t110, $t111);
$l28 = $t112;
$l11 = $l28;
break 6;
} while (false);
$l7 = $l27;
break 2;
} while (false);
$l27 = __add64($l7, $l27);
$t113 = __ltu64($l27, $l7);
if ($t113) { break 6; }
$l7 = $l27;
} while (false);
do {
$t114 = ((($l5 + 4294959085) & 0xFFFFFFFF) < 2);
if ($t114) { break 1; }
$t115 = ($l5 !== 63);
if ($t115) { continue 2; }
} while (false);
__storeI64($l4 + 136, -5764607523034234880);
__storeI64($l4 + 128, $l8);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, $l6);
$t116 = F1100::run(($l4 + 120) & 0xFFFFFFFF, $l7);
$t117 = (($t116 & 1) === 0);
if ($t117) { continue 1; }
break;
}
} while (false);
$t118 = !__ltu64($l25, $l7);
if ($t118) { break 10; }
$l28 = 0.0;
$l5 = 0;
} while (false);
$l30 = $l20;
do {
$l27 = __sub64($l7, $l25);
$t119 = ($l27 === $l18);
if ($t119) { break 1; }
$l29 = ((int)(__ltu64($l7, $l25))) | ((int)(__ltu64($l8, $l7)));
do {
$t120 = $l19;
if ($t120) { break 1; }
$t121 = $l29;
if ($t121) { break 10; }
$l29 = ($l6 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t122 = __loadI328S($l29);
$t123 = (__s32($t122) <= __s32(4294967231));
if ($t123) { break 5; }
do {
$t124 = ($l7 === $l8);
if ($t124) { break 1; }
$t125 = __loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t126 = (__s32($t125) <= __s32(4294967231));
if ($t126) { break 7; }
} while (false);
__storeI64($l4 + 112, -5764607523034234880);
__storeI64($l4 + 104, $l27);
__storeI32($l4 + 100, 0);
__storeI32($l4 + 96, $l29);
$t127 = F1709::run($l1, $l9, $l3, ($l4 + 96) & 0xFFFFFFFF);
$l30 = $t127;
break 2;
} while (false);
$t128 = $l29;
if ($t128) { break 6; }
$l29 = ($l6 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t129 = __loadI328S($l29);
$t130 = (__s32($t129) <= __s32(4294967231));
if ($t130) { break 7; }
do {
$t131 = ($l7 === $l8);
if ($t131) { break 1; }
$t132 = __loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t133 = (__s32($t132) <= __s32(4294967231));
if ($t133) { break 9; }
} while (false);
__storeI64($l4 + 88, -5764607523034234880);
__storeI64($l4 + 80, $l27);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, $l29);
$t134 = __loadF64($l3 + 2632);
$t135 = __loadF64($l3 + 2648);
$t136 = __loadI328U($l3 + 2916);
$t137 = F160::run($l1, $l9, ($l4 + 72) & 0xFFFFFFFF, $t134, $t135, $t136);
$l30 = $t137;
} while (false);
$l30 = $l28 + $l30;
$l15 = ((($l24 | $l25) === 0)) ? $l30 : $l15;
$t138 = F55::run($l10, $l30);
$l10 = $t138;
do {
$t139 = ((int)(($l7 !== $l8))) | $l26;
if ($t139) { break 1; }
$t140 = __loadI64($l4 + 448);
$l7 = $t140;
$t141 = __loadI64($l4 + 440);
$l13 = ((int)(($l25 === 0))) & ((int)(($l8 === ((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t141))));
do {
$t142 = ($l5 === 0);
if ($t142) { break 1; }
$l14 = $l30;
$l7 = $l8;
break 3;
} while (false);
$l27 = 0;
$l14 = $l30;
$l7 = $l8;
break 11;
} while (false);
$t143 = ($l5 === 0);
if ($t143) { break 9; }
} while (false);
$l27 = 2;
break 9;
} while (false);
F38::run(1440726910, 353);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1440726910, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1440726910, 461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = 0;
} while (false);
$l25 = __add64($l7, $l27);
$t144 = !__ltu64($l25, $l7);
if ($t144) { continue 1; }
break;
}
break;
}
F38::run(1440726910, 505);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1440726910, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1440726910, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t145 = !__ltu64($l7, $l18);
if ($t145) { break 5; }
__storeI64($l4 + 280, -5764607523034234880);
__storeI64($l4 + 272, $l18);
__storeI32($l4 + 268, 0);
__storeI32($l4 + 264, $l2);
F273::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF, $l7);
do {
$t146 = __loadI64($l4 + 464);
$l8 = __add64($l7, $t146);
$t147 = __ltu64($l8, $l7);
if ($t147) { break 1; }
$t148 = __ltu64($l18, $l8);
if ($t148) { break 3; }
$l5 = ($l2 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t149 = __loadI328S($l5);
$t150 = (__s32($t149) <= __s32(4294967231));
if ($t150) { break 4; }
do {
$t151 = ($l8 === $l18);
if ($t151) { break 1; }
$t152 = __loadI328S((($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t153 = (__s32($t152) <= __s32(4294967231));
if ($t153) { break 6; }
} while (false);
__storeI64($l4 + 256, -5764607523034234880);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, $l5);
__storeI64($l4 + 248, __sub64($l8, $l7));
$t154 = F1709::run($l1, $l9, $l3, ($l4 + 240) & 0xFFFFFFFF);
$t155 = F55::run($l10, $t154);
$l10 = $t155;
$l7 = $l8;
continue 2;
} while (false);
break;
}
F38::run(1440726910, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1440726910, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1440726910, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l21;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 480) & 0xFFFFFFFF;
}
}
