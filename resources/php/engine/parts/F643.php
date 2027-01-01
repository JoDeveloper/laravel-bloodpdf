<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F643 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = __loadI64($l2 + 16);
$l4 = $t0;
$t1 = __loadI64($l2 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$t2 = ($l6 !== 0);
if ($t2) { break 1; }
F78::run($l3, 0, 0, 0, 24, 1, 0, 2426699135);
__storeI64($l3 + 344, 0);
__storeI32($l3 + 340, 0);
$t3 = __loadI64($l3 + 16);
__storeI64($l3 + 352, $t3);
$t4 = __loadI64($l3);
__storeI6432($l3 + 336, $t4);
$t5 = __loadI64($l1 + 16);
$l4 = $t5;
__storeI64($l3 + 280, $l4);
$t6 = __loadI64($l1);
__storeI64($l3 + 264, $t6);
$t7 = __loadI64($l1 + 8);
__storeI64($l3 + 272, $t7);
do {
do {
$t8 = ($l4 > 0);
if ($t8) { break 1; }
$t9 = ($l4 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l3 + 264) & 0xFFFFFFFF);
} while (false);
$t10 = F74::run(($l3 + 336) & 0xFFFFFFFF, 24, 2426699135);
$l2 = $t10;
$t11 = __loadI64($l3 + 280);
__storeI64($l2 + 16, $t11);
$t12 = __loadI64($l3 + 272);
__storeI64($l2 + 8, $t12);
$t13 = __loadI64($l3 + 264);
__storeI64($l2, $t13);
$t14 = __loadI64($l3 + 336);
__storeI64($l0, $t14);
$t15 = __loadI64($l3 + 344);
__storeI64($l0 + 8, $t15);
$t16 = __loadI64($l3 + 352);
__storeI64($l0 + 16, $t16);
break 2;
} while (false);
do {
$t17 = __loadI64($l1 + 16);
$l7 = $t17;
$t18 = __loadI64($l1 + 8);
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t18;
$t19 = __loadI32($l2);
$t20 = __loadI328S((($l5) ? $l2 : $t19));
$l9 = $t20;
$t21 = F2665::run($l1, 0, $l8, $l2, (int)(($l6 === 1)), $l9);
$l4 = $t21;
$t22 = ($l4 !== $l8);
if ($t22) { break 1; }
F78::run(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, 1, 0, 2426699135);
__storeI64($l3 + 320, 0);
__storeI32($l3 + 316, 0);
$t23 = __loadI64($l3 + 40);
__storeI64($l3 + 328, $t23);
$t24 = __loadI64($l3 + 24);
__storeI6432($l3 + 312, $t24);
$t25 = __loadI64($l1 + 16);
$l4 = $t25;
__storeI64($l3 + 256, $l4);
$t26 = __loadI64($l1);
__storeI64($l3 + 240, $t26);
$t27 = __loadI64($l1 + 8);
__storeI64($l3 + 248, $t27);
do {
do {
$t28 = ($l4 > 0);
if ($t28) { break 1; }
$t29 = ($l4 !== -5764607523034234880);
if ($t29) { break 2; }
} while (false);
F73::run(($l3 + 240) & 0xFFFFFFFF);
} while (false);
$t30 = F74::run(($l3 + 312) & 0xFFFFFFFF, 24, 2426699135);
$l2 = $t30;
$t31 = __loadI64($l3 + 256);
__storeI64($l2 + 16, $t31);
$t32 = __loadI64($l3 + 248);
__storeI64($l2 + 8, $t32);
$t33 = __loadI64($l3 + 240);
__storeI64($l2, $t33);
$t34 = __loadI64($l3 + 312);
__storeI64($l0, $t34);
$t35 = __loadI64($l3 + 320);
__storeI64($l0 + 8, $t35);
$t36 = __loadI64($l3 + 328);
__storeI64($l0 + 16, $t36);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t37 = ($l6 !== 1);
if ($t37) { break 1; }
do {
$t38 = (__s32($l9) < __s32(0));
if ($t38) { break 1; }
$t39 = __loadI32($l1);
$l10 = (($l7 < -6917529027641081856)) ? $l1 : $t39;
do {
do {
do {
$l11 = __add64($l4, 1);
$l7 = __sub64($l8, $l11);
$t40 = __ltu64($l7, 256);
if ($t40) { break 1; }
$t41 = __ltu64($l8, $l11);
if ($t41) { break 10; }
$t42 = F2367::run(($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l9);
$l7 = __add64($t42, 2);
$t43 = (((int)(($l7 === 0))) === 0);
if ($t43) { break 2; }
$l7 = 0;
$l2 = 0;
break 3;
} while (false);
$l7 = (__ltu64(31, $l8)) ? 8 : 4;
} while (false);
F78::run(($l3 + 144) & 0xFFFFFFFF, 0, 0, 0, 24, $l7, 0, 1562390989);
$t44 = __loadI32($l3 + 144);
$l2 = $t44;
$t45 = __loadI64($l3 + 160);
$l7 = $t45;
} while (false);
__storeI64($l3 + 376, $l7);
__storeI64($l3 + 368, 0);
__storeI32($l3 + 364, 0);
__storeI32($l3 + 360, $l2);
$t46 = __ltu64($l8, $l4);
if ($t46) { break 3; }
F644::run(($l3 + 120) & 0xFFFFFFFF, $l10, $l4, 1562390989);
$t47 = __loadI64($l3 + 120);
$l4 = $t47;
$t48 = __loadI64($l3 + 128);
$l7 = $t48;
$t49 = __loadI64($l3 + 136);
$l6 = $t49;
$t50 = F74::run(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989);
$l2 = $t50;
__storeI64($l2 + 16, $l6);
__storeI64($l2 + 8, $l7);
__storeI64($l2, $l4);
do {
$t51 = __ltu64(63, $l8);
if ($t51) { break 1; }
$l7 = $l11;
break 9;
} while (false);
$l12 = __add64($l8, -64);
$l5 = $l9 & 255;
$l7 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = __ltu64($l12, $l11);
if ($t52) { break 9; }
$l2 = ($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t53 = __loadI328U((($l2 + 48) & 0xFFFFFFFF));
$t54 = __loadI328U((($l2 + 49) & 0xFFFFFFFF));
$t55 = __loadI328U((($l2 + 51) & 0xFFFFFFFF));
$t56 = __loadI328U((($l2 + 50) & 0xFFFFFFFF));
$t57 = __loadI328U((($l2 + 52) & 0xFFFFFFFF));
$t58 = __loadI328U((($l2 + 53) & 0xFFFFFFFF));
$t59 = __loadI328U((($l2 + 55) & 0xFFFFFFFF));
$t60 = __loadI328U((($l2 + 54) & 0xFFFFFFFF));
$t61 = __loadI328U((($l2 + 60) & 0xFFFFFFFF));
$t62 = __loadI328U((($l2 + 61) & 0xFFFFFFFF));
$t63 = __loadI328U((($l2 + 63) & 0xFFFFFFFF));
$t64 = __loadI328U((($l2 + 62) & 0xFFFFFFFF));
$t65 = __loadI328U((($l2 + 56) & 0xFFFFFFFF));
$t66 = __loadI328U((($l2 + 57) & 0xFFFFFFFF));
$t67 = __loadI328U((($l2 + 59) & 0xFFFFFFFF));
$t68 = __loadI328U((($l2 + 58) & 0xFFFFFFFF));
$t69 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$t70 = __loadI328U((($l2 + 33) & 0xFFFFFFFF));
$t71 = __loadI328U((($l2 + 35) & 0xFFFFFFFF));
$t72 = __loadI328U((($l2 + 34) & 0xFFFFFFFF));
$t73 = __loadI328U((($l2 + 36) & 0xFFFFFFFF));
$t74 = __loadI328U((($l2 + 37) & 0xFFFFFFFF));
$t75 = __loadI328U((($l2 + 38) & 0xFFFFFFFF));
$t76 = __loadI328U((($l2 + 39) & 0xFFFFFFFF));
$t77 = __loadI328U((($l2 + 44) & 0xFFFFFFFF));
$t78 = __loadI328U((($l2 + 45) & 0xFFFFFFFF));
$t79 = __loadI328U((($l2 + 46) & 0xFFFFFFFF));
$t80 = __loadI328U((($l2 + 47) & 0xFFFFFFFF));
$t81 = __loadI328U((($l2 + 40) & 0xFFFFFFFF));
$t82 = __loadI328U((($l2 + 41) & 0xFFFFFFFF));
$t83 = __loadI328U((($l2 + 43) & 0xFFFFFFFF));
$t84 = __loadI328U((($l2 + 42) & 0xFFFFFFFF));
$t85 = __loadI328U($l2 + 16);
$t86 = __loadI328U($l2 + 17);
$t87 = __loadI328U($l2 + 19);
$t88 = __loadI328U($l2 + 18);
$t89 = __loadI328U($l2 + 20);
$t90 = __loadI328U($l2 + 21);
$t91 = __loadI328U($l2 + 23);
$t92 = __loadI328U($l2 + 22);
$t93 = __loadI328U($l2 + 28);
$t94 = __loadI328U($l2 + 29);
$t95 = __loadI328U($l2 + 31);
$t96 = __loadI328U($l2 + 30);
$t97 = __loadI328U($l2 + 24);
$t98 = __loadI328U($l2 + 25);
$t99 = __loadI328U($l2 + 27);
$t100 = __loadI328U($l2 + 26);
$t101 = __loadI328U($l2);
$t102 = __loadI328U($l2 + 1);
$t103 = __loadI328U($l2 + 3);
$t104 = __loadI328U($l2 + 2);
$t105 = __loadI328U($l2 + 4);
$t106 = __loadI328U($l2 + 5);
$t107 = __loadI328U($l2 + 6);
$t108 = __loadI328U($l2 + 7);
$t109 = __loadI328U($l2 + 12);
$t110 = __loadI328U($l2 + 13);
$t111 = __loadI328U($l2 + 14);
$t112 = __loadI328U($l2 + 15);
$t113 = __loadI328U($l2 + 8);
$t114 = __loadI328U($l2 + 9);
$t115 = __loadI328U($l2 + 11);
$t116 = __loadI328U($l2 + 10);
$l4 = (((((((((int)(($t53 === $l5))) | ((((int)(($t54 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t55 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t56 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t57 === $l5))) | ((((int)(($t58 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t59 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t60 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t61 === $l5))) | ((((int)(($t62 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t63 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t64 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t65 === $l5))) | ((((int)(($t66 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t67 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t68 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) << (48 & 63)) | ((((((((((int)(($t69 === $l5))) | ((((int)(($t70 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t71 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t72 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t73 === $l5))) | ((((int)(($t74 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t75 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t76 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t77 === $l5))) | ((((int)(($t78 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t79 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t80 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t81 === $l5))) | ((((int)(($t82 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t83 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t84 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (32 & 63))) | ((((((((((int)(($t85 === $l5))) | ((((int)(($t86 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t87 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t88 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t89 === $l5))) | ((((int)(($t90 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t91 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t92 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t93 === $l5))) | ((((int)(($t94 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t95 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t96 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t97 === $l5))) | ((((int)(($t98 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t99 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t100 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63)) | (((((((((int)(($t101 === $l5))) | ((((int)(($t102 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t103 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t104 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t105 === $l5))) | ((((int)(($t106 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t107 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t108 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t109 === $l5))) | ((((int)(($t110 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t111 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t112 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t113 === $l5))) | ((((int)(($t114 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t115 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t116 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t117 = ($l4 === 0);
if ($t117) { break 2; }
$l6 = __add64((__ctz64($l4)), $l11);
$t118 = __ltu64($l6, $l7);
if ($t118) { break 7; }
$t119 = __ltu64($l8, $l6);
if ($t119) { break 7; }
F644::run(($l3 + 96) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l6, $l7), 1562390989);
$t120 = __loadI64($l3 + 96);
$l7 = $t120;
$t121 = __loadI64($l3 + 104);
$l13 = $t121;
$t122 = __loadI64($l3 + 112);
$l14 = $t122;
$t123 = F74::run(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989);
$l2 = $t123;
__storeI64($l2 + 16, $l14);
__storeI64($l2 + 8, $l13);
__storeI64($l2, $l7);
$l7 = __add64($l6, 1);
$l4 = (__add64($l4, -1)) & $l4;
continue 1;
}
} while (false);
$l11 = __add64($l11, 64);
continue 1;
}
} while (false);
F49::run(781195494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t124 = __loadI32($l1);
$l5 = $t124;
F78::run(($l3 + 216) & 0xFFFFFFFF, 0, 0, 0, 24, (__ltu64(31, $l8)) ? 8 : 4, 0, 2426699135);
__storeI64($l3 + 296, 0);
__storeI32($l3 + 292, 0);
$t125 = __loadI64($l3 + 232);
__storeI64($l3 + 304, $t125);
$t126 = __loadI64($l3 + 216);
__storeI6432($l3 + 288, $t126);
$t127 = __ltu64($l8, $l4);
if ($t127) { break 3; }
$l10 = (($l7 < -6917529027641081856)) ? $l1 : $l5;
F644::run(($l3 + 192) & 0xFFFFFFFF, $l10, $l4, 2426699135);
$t128 = __loadI64($l3 + 192);
$l7 = $t128;
$t129 = __loadI64($l3 + 200);
$l13 = $t129;
$t130 = __loadI64($l3 + 208);
$l14 = $t130;
$t131 = F74::run(($l3 + 288) & 0xFFFFFFFF, 24, 2426699135);
$l5 = $t131;
__storeI64($l5 + 16, $l14);
__storeI64($l5 + 8, $l13);
__storeI64($l5, $l7);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __add64($l4, $l6);
$t132 = F2665::run($l1, $l7, $l8, $l2, 0, $l9);
$l4 = $t132;
$t133 = __ltu64($l4, $l7);
if ($t133) { break 5; }
$t134 = __ltu64($l8, $l4);
if ($t134) { break 5; }
F644::run(($l3 + 168) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l4, $l7), 2426699135);
$t135 = __loadI64($l3 + 168);
$l7 = $t135;
$t136 = __loadI64($l3 + 176);
$l13 = $t136;
$t137 = __loadI64($l3 + 184);
$l14 = $t137;
$t138 = F74::run(($l3 + 288) & 0xFFFFFFFF, 24, 2426699135);
$l5 = $t138;
__storeI64($l5 + 16, $l14);
__storeI64($l5 + 8, $l13);
__storeI64($l5, $l7);
$t139 = ($l4 !== $l8);
if ($t139) { continue 1; }
break;
}
$t140 = __loadI64($l3 + 304);
__storeI64($l0 + 16, $t140);
$t141 = __loadI64($l3 + 296);
__storeI64($l0 + 8, $t141);
$t142 = __loadI64($l3 + 288);
__storeI64($l0, $t142);
break 7;
} while (false);
F48::run(781195494, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(781195494, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1213349567, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1213349567, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(781195494, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t143 = !__ltu64($l11, $l8);
if ($t143) { break 2; }
$t144 = F2666::run($l1, $l11, $l8, $l9);
$l4 = $t144;
$t145 = !__ltu64($l4, $l8);
if ($t145) { break 2; }
$t146 = __ltu64($l4, $l7);
if ($t146) { break 4; }
F644::run(($l3 + 48) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l4, $l7), 1562390989);
$t147 = __loadI64($l3 + 48);
$l7 = $t147;
$t148 = __loadI64($l3 + 56);
$l6 = $t148;
$t149 = __loadI64($l3 + 64);
$l13 = $t149;
$t150 = F74::run(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989);
$l2 = $t150;
__storeI64($l2 + 16, $l13);
__storeI64($l2 + 8, $l6);
__storeI64($l2, $l7);
$l11 = __add64($l4, 1);
$l7 = $l11;
continue 1;
}
} while (false);
do {
$t151 = !__ltu64($l8, $l7);
if ($t151) { break 1; }
F48::run(781195494, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F644::run(($l3 + 72) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l7), 1562390989);
$t152 = __loadI64($l3 + 72);
$l4 = $t152;
$t153 = __loadI64($l3 + 80);
$l7 = $t153;
$t154 = __loadI64($l3 + 88);
$l6 = $t154;
$t155 = F74::run(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989);
$l2 = $t155;
__storeI64($l2 + 16, $l6);
__storeI64($l2 + 8, $l7);
__storeI64($l2, $l4);
$t156 = __loadI64($l3 + 360);
__storeI64($l0, $t156);
$t157 = __loadI64($l3 + 368);
__storeI64($l0 + 8, $t157);
$t158 = __loadI64($l3 + 376);
__storeI64($l0 + 16, $t158);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 384) & 0xFFFFFFFF;
return;
} while (false);
F48::run(781195494, 153);
throw new \RuntimeException('wasm trap: unreachable');
}
}
