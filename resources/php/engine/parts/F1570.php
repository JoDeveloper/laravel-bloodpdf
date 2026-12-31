<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1570 {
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
$l7 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 1360) & 0xFFFFFFFF;
$l9 = $l4 & 1;
$l10 = 0;
$l11 = $l3;
$l12 = $l2;
$l13 = 0;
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
$t0 = ($l11 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 1512);
$t2 = __loadI32($l12);
$l14 = $t2;
$l15 = $l14;
$t3 = !__ltu64($l15, $t1);
if ($t3) { break 2; }
do {
do {
$t4 = __loadI32($l1 + 1504);
$t5 = __loadI328U((($t4 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 26);
$t6 = ($t5 + 4294967295) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 1; } else { break 11; }
} while (false);
F1225::run(($l7 + 184) & 0xFFFFFFFF, $l8, $l14);
$t7 = __loadI64($l7 + 200);
$l15 = $t7;
__storeI64($l7 + 224, $l15);
$t8 = __loadI64($l7 + 192);
__storeI64($l7 + 216, $t8);
$t9 = __loadI64($l7 + 184);
__storeI64($l7 + 208, $t9);
$t10 = F1440::run(($l7 + 208) & 0xFFFFFFFF);
$l14 = $t10;
do {
$t11 = ($l15 < 1);
if ($t11) { break 1; }
F61::run(($l7 + 208) & 0xFFFFFFFF);
} while (false);
$l10 = ($l14 ^ 1) | $l10;
break 10;
} while (false);
F189::run(($l7 + 160) & 0xFFFFFFFF, $l8, $l14);
$t12 = __loadI64($l7 + 176);
$l16 = $t12;
__storeI64($l7 + 392, $l16);
$t13 = __loadI64($l7 + 168);
$l17 = $t13;
__storeI64($l7 + 384, $l17);
$t14 = __loadI32($l7 + 164);
__storeI32($l7 + 380, $t14);
$t15 = __loadI32($l7 + 160);
$l18 = $t15;
__storeI32($l7 + 376, $l18);
do {
$t16 = F980::run(($l7 + 376) & 0xFFFFFFFF);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
$t18 = ($l16 < 1);
if ($t18) { break 10; }
F61::run(($l7 + 376) & 0xFFFFFFFF);
break 10;
} while (false);
$l19 = 0;
do {
$t19 = __loadI64($l1 + 1344);
$t20 = !__ltu64($l15, $t19);
if ($t20) { break 1; }
$t21 = __loadI32($l1 + 1336);
$t22 = __loadI32((($t21 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t22;
} while (false);
$t23 = __loadI64($l1 + 264);
$t24 = !__ltu64($l19, $t23);
if ($t24) { break 3; }
do {
do {
$t25 = __loadI32($l1 + 256);
$l14 = ($t25 + (__mul32($l19, 2936))) & 0xFFFFFFFF;
$t26 = __loadI328U($l14 + 2851);
$t27 = ($t26 === 20);
if ($t27) { break 1; }
$t28 = __loadI328U($l14 + 2852);
$t29 = (($t28 & 6) !== 2);
if ($t29) { break 2; }
} while (false);
$t30 = ($l16 < 1);
if ($t30) { break 10; }
F61::run(($l7 + 376) & 0xFFFFFFFF);
break 10;
} while (false);
$l19 = 0;
do {
$l20 = (int)(($l16 < -6917529027641081856));
$t31 = ((($l20) ? ((__shru64($l16, 56)) & 31) : $l17) !== 2);
if ($t31) { break 1; }
$t32 = __loadI3216U((($l20) ? (($l7 + 376) & 0xFFFFFFFF) : $l18));
$l19 = (int)(($t32 === 29300));
} while (false);
do {
$t33 = ($l16 < 1);
if ($t33) { break 1; }
F61::run(($l7 + 376) & 0xFFFFFFFF);
} while (false);
do {
$t34 = $l19;
if ($t34) { break 1; }
$t35 = __loadI328U($l14 + 2851);
$t36 = ($t35 === 13);
if ($t36) { break 1; }
$l10 = 1;
break 10;
} while (false);
do {
$t37 = (($l10 & 1) === 0);
if ($t37) { break 1; }
$l13 = __add64($l13, 1);
$t38 = ($l13 === 0);
if ($t38) { break 5; }
} while (false);
$l13 = __add64($l13, 1);
$t39 = ($l13 === 0);
if ($t39) { break 5; }
$l10 = 0;
break 9;
} while (false);
do {
$t40 = (($l10 & 1) === 0);
if ($t40) { break 1; }
$l13 = __add64($l13, 1);
$t41 = ($l13 === 0);
if ($t41) { break 6; }
break 7;
} while (false);
$t42 = (((int)(($l13 === 0))) === 0);
if ($t42) { break 6; }
$l20 = 0;
$l13 = 0;
$l21 = 0;
break 7;
} while (false);
F41::run(1315547396, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1315547396, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1315547396, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1315547396, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1315547396, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F414::run(($l7 + 144) & 0xFFFFFFFF, 32, $l13, 2631094793);
$t43 = __loadI32($l7 + 144);
$l20 = $t43;
$t44 = __loadI64($l7 + 152);
$l21 = $t44;
} while (false);
__storeI64($l7 + 368, 0);
__storeI64($l7 + 360, 0);
__storeI64($l7 + 352, 0);
$l10 = 0;
$l11 = 0;
$l17 = 0;
$l22 = 0;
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
$t45 = ($l3 === 0);
if ($t45) { break 1; }
$t46 = __loadI64($l1 + 1512);
$t47 = __loadI32($l2);
$l12 = $t47;
$l15 = $l12;
$t48 = !__ltu64($l15, $t46);
if ($t48) { break 2; }
do {
do {
$t49 = __loadI32($l1 + 1504);
$t50 = __loadI328U((($t49 + (__mul32($l12, 28))) & 0xFFFFFFFF) + 26);
$t51 = ($t50 + 4294967295) & 0xFFFFFFFF;
if ($t51 === 0) { break 2; } elseif ($t51 === 1) { break 1; } else { break 11; }
} while (false);
do {
$t52 = __ltu64($l11, $l17);
if ($t52) { break 1; }
F68::run(($l7 + 128) & 0xFFFFFFFF, $l10, $l11, $l17, 4, 2631094793);
$t53 = __loadI32($l7 + 128);
$l10 = $t53;
$t54 = __loadI64($l7 + 136);
$l17 = $t54;
} while (false);
__storeI32((($l10 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
break 9;
} while (false);
F189::run(($l7 + 104) & 0xFFFFFFFF, $l8, $l12);
$t55 = __loadI64($l7 + 120);
$l16 = $t55;
__storeI64($l7 + 344, $l16);
$t56 = __loadI64($l7 + 112);
$l23 = $t56;
__storeI64($l7 + 336, $l23);
$t57 = __loadI32($l7 + 108);
__storeI32($l7 + 332, $t57);
$t58 = __loadI32($l7 + 104);
$l19 = $t58;
__storeI32($l7 + 328, $l19);
do {
$t59 = F980::run(($l7 + 328) & 0xFFFFFFFF);
$t60 = (($t59 & 1) === 0);
if ($t60) { break 1; }
$t61 = ($l16 < 1);
if ($t61) { break 10; }
F61::run(($l7 + 328) & 0xFFFFFFFF);
break 10;
} while (false);
$l14 = 0;
do {
$t62 = __loadI64($l1 + 1344);
$t63 = !__ltu64($l15, $t62);
if ($t63) { break 1; }
$t64 = __loadI32($l1 + 1336);
$t65 = __loadI32((($t64 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t65;
} while (false);
$t66 = __loadI64($l1 + 264);
$t67 = !__ltu64($l14, $t66);
if ($t67) { break 3; }
do {
do {
$t68 = __loadI32($l1 + 256);
$l14 = ($t68 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t69 = __loadI328U($l14 + 2851);
$t70 = ($t69 === 20);
if ($t70) { break 1; }
$t71 = __loadI328U($l14 + 2852);
$t72 = (($t71 & 6) !== 2);
if ($t72) { break 2; }
} while (false);
$t73 = ($l16 < 1);
if ($t73) { break 10; }
F61::run(($l7 + 328) & 0xFFFFFFFF);
break 10;
} while (false);
$l18 = 0;
do {
$l24 = (int)(($l16 < -6917529027641081856));
$t74 = ((($l24) ? ((__shru64($l16, 56)) & 31) : $l23) !== 2);
if ($t74) { break 1; }
$t75 = __loadI3216U((($l24) ? (($l7 + 328) & 0xFFFFFFFF) : $l19));
$l18 = (int)(($t75 === 29300));
} while (false);
do {
$t76 = ($l16 < 1);
if ($t76) { break 1; }
F61::run(($l7 + 328) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t77 = $l18;
if ($t77) { break 1; }
$t78 = __loadI328U($l14 + 2851);
$t79 = ($t78 !== 13);
if ($t79) { break 2; }
} while (false);
$t80 = (((int)(($l11 === 0))) === 0);
if ($t80) { break 2; }
$l11 = 0;
break 3;
} while (false);
do {
$t81 = __ltu64($l11, $l17);
if ($t81) { break 1; }
F68::run(($l7 + 88) & 0xFFFFFFFF, $l10, $l11, $l17, 4, 2631094793);
$t82 = __loadI32($l7 + 88);
$l10 = $t82;
$t83 = __loadI64($l7 + 96);
$l17 = $t83;
} while (false);
__storeI32((($l10 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
break 10;
} while (false);
F1408::run(($l7 + 72) & 0xFFFFFFFF, $l1, $l10, $l11);
do {
$t84 = __loadI64($l7 + 80);
$l15 = $t84;
$t85 = __loadI64($l7 + 72);
$l16 = $t85;
$t86 = !__ltu64($l16, $l15);
if ($t86) { break 1; }
$t87 = __ltu64($l11, $l15);
if ($t87) { break 6; }
F548::run(($l7 + 304) & 0xFFFFFFFF, $l1, ($l10 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, __sub64($l15, $l16), $l22, (__ltu64($l22, $l13)) ? (__sub64($l13, $l22)) : 1, ($l7 + 352) & 0xFFFFFFFF, $l5, $l6);
do {
$t88 = __loadI64($l7 + 312);
$t89 = ($t88 === 0);
if ($t89) { break 1; }
do {
$t90 = __ltu64($l22, $l21);
if ($t90) { break 1; }
$t91 = ($l22 === -1);
if ($t91) { break 9; }
F180::run(($l7 + 56) & 0xFFFFFFFF, $l20, $l22, $l21, 32, 2631094793);
$t92 = __loadI32($l7 + 56);
$l20 = $t92;
$t93 = __loadI64($l7 + 64);
$l21 = $t93;
} while (false);
$l19 = ($l20 + (((($l22 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t94 = __loadI64($l7 + 320);
__storeI64($l19 + 16, $t94);
$t95 = __loadI64($l7 + 312);
__storeI64($l19 + 8, $t95);
$t96 = __loadI64($l7 + 304);
__storeI64($l19, $t96);
__storeI328($l19 + 28, $l9);
__storeI32($l19 + 24, 4294967295);
$l22 = __add64($l22, 1);
break 2;
} while (false);
$t97 = __loadI64($l7 + 320);
$t98 = ($t97 === 0);
if ($t98) { break 1; }
$t99 = __loadI6432U($l7 + 304);
F70::run($t99);
} while (false);
$l11 = ($l10) ? 0 : $l11;
} while (false);
F203::run(($l7 + 280) & 0xFFFFFFFF, $l1, $l12);
$t100 = __loadI32($l7 + 280);
$l19 = $t100;
$t101 = __loadI64($l7 + 288);
$l15 = $t101;
F548::run(($l7 + 256) & 0xFFFFFFFF, $l1, (($l15 === 0)) ? 437376 : $l19, $l15, $l22, (__ltu64($l22, $l13)) ? (__sub64($l13, $l22)) : 1, ($l7 + 352) & 0xFFFFFFFF, $l5, $l6);
do {
$t102 = __loadI64($l7 + 296);
$t103 = ($t102 === 0);
if ($t103) { break 1; }
F70::run($l19);
} while (false);
$l19 = 1;
do {
$t104 = $l4 & 1;
if ($t104) { break 1; }
$t105 = __loadI328U($l14 + 2857);
$l19 = (int)(($t105 === 2));
} while (false);
do {
$t106 = __ltu64($l22, $l21);
if ($t106) { break 1; }
$t107 = ($l22 === -1);
if ($t107) { break 7; }
F180::run(($l7 + 40) & 0xFFFFFFFF, $l20, $l22, $l21, 32, 2631094793);
$t108 = __loadI32($l7 + 40);
$l20 = $t108;
$t109 = __loadI64($l7 + 48);
$l21 = $t109;
} while (false);
$l14 = ($l20 + (((($l22 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t110 = __loadI64($l7 + 272);
__storeI64($l14 + 16, $t110);
$t111 = __loadI64($l7 + 264);
__storeI64($l14 + 8, $t111);
$t112 = __loadI64($l7 + 256);
__storeI64($l14, $t112);
__storeI328($l14 + 28, $l19);
__storeI32($l14 + 24, $l12);
$l22 = __add64($l22, 1);
break 9;
} while (false);
do {
do {
do {
do {
$t113 = ($l11 === 0);
if ($t113) { break 1; }
F1408::run(($l7 + 24) & 0xFFFFFFFF, $l1, $l10, $l11);
$t114 = __loadI64($l7 + 32);
$l3 = $t114;
$t115 = __loadI64($l7 + 24);
$l15 = $t115;
$t116 = !__ltu64($l15, $l3);
if ($t116) { break 2; }
$t117 = !__ltu64($l11, $l3);
if ($t117) { break 3; }
F41::run(1315547396, 358);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t118 = ($l17 === 0);
if ($t118) { break 1; }
F70::run($l10);
} while (false);
$t119 = __loadI64($l7 + 368);
$t120 = ($t119 === 0);
if ($t120) { break 3; }
$t121 = __loadI6432U($l7 + 352);
F70::run($t121);
break 3;
} while (false);
do {
$t122 = ($l17 === 0);
if ($t122) { break 1; }
F70::run($l10);
} while (false);
$t123 = __loadI64($l7 + 368);
$t124 = ($t123 === 0);
if ($t124) { break 2; }
$t125 = __loadI6432U($l7 + 352);
F70::run($t125);
break 2;
} while (false);
F548::run(($l7 + 232) & 0xFFFFFFFF, $l1, ($l10 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, __sub64($l3, $l15), $l22, (__ltu64($l22, $l13)) ? (__sub64($l13, $l22)) : 1, ($l7 + 352) & 0xFFFFFFFF, $l5, $l6);
do {
$t126 = ($l17 === 0);
if ($t126) { break 1; }
F70::run($l10);
} while (false);
do {
$t127 = __loadI64($l7 + 368);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
$t129 = __loadI6432U($l7 + 352);
F70::run($t129);
} while (false);
do {
$t130 = __loadI64($l7 + 240);
$t131 = ($t130 === 0);
if ($t131) { break 1; }
do {
$t132 = __ltu64($l22, $l21);
if ($t132) { break 1; }
$t133 = ($l22 === -1);
if ($t133) { break 9; }
F180::run(($l7 + 8) & 0xFFFFFFFF, $l20, $l22, $l21, 32, 2631094793);
$t134 = __loadI32($l7 + 8);
$l20 = $t134;
$t135 = __loadI64($l7 + 16);
$l21 = $t135;
} while (false);
$l1 = ($l20 + (((($l22 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t136 = __loadI64($l7 + 248);
__storeI64($l1 + 16, $t136);
$t137 = __loadI64($l7 + 240);
__storeI64($l1 + 8, $t137);
$t138 = __loadI64($l7 + 232);
__storeI64($l1, $t138);
__storeI328($l1 + 28, $l9);
__storeI32($l1 + 24, 4294967295);
$l22 = __add64($l22, 1);
break 2;
} while (false);
$t139 = __loadI64($l7 + 248);
$t140 = ($t139 === 0);
if ($t140) { break 1; }
$t141 = __loadI6432U($l7 + 232);
F70::run($t141);
} while (false);
__storeI64($l0 + 16, $l21);
__storeI64($l0 + 8, $l22);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l20);
$__bloodpdfEngineG0 = ($l7 + 400) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1315547396, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1315547396, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1315547396, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1315547396, 276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1315547396, 315);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1315547396, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = __add64($l11, 1);
} while (false);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = __add64($l11, -1);
$l12 = ($l12 + 4) & 0xFFFFFFFF;
continue 1;
}
}
}
