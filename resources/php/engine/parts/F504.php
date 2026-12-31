<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F504 {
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
$l4 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI328U($l2 + 72);
$l5 = $t0;
$t1 = (((200 >> ($l5 & 31)) & 1) === 0);
if ($t1) { break 1; }
do {
do {
$l5 = ($l5 + 4294967293) & 0xFFFFFFFF;
$t2 = ($l5 <= 4);
if ($t2) { break 1; }
$l6 = 6;
$l7 = 272143;
break 2;
} while (false);
$t3 = __loadI32((($l5 << (2 & 31)) & 0xFFFFFFFF) + 378388);
$l7 = $t3;
$t4 = __loadI648U($l5 + 378408);
$l6 = $t4;
} while (false);
__storeI64($l4 + 456, $l6);
__storeI32($l4 + 452, 0);
__storeI32($l4 + 448, $l7);
$t5 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l8 = $t6;
__storeI64($l4 + 464, 0);
do {
$t7 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l8) !== 0);
if ($t7) { break 1; }
__storeI64($l4 + 440, 0);
__storeI64($l4 + 432, 14);
__storeI32($l4 + 428, 0);
__storeI32($l4 + 424, 302729);
F300::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 424) & 0xFFFFFFFF);
$t8 = __loadI64($l4 + 432);
$l6 = $t8;
do {
do {
$t9 = __loadI64($l4 + 440);
$l8 = $t9;
$t10 = ($l8 < 1);
if ($t10) { break 1; }
$l9 = __add64($l6, 65);
$t11 = __ltu64($l8, $l9);
if ($t11) { break 1; }
$t12 = __loadI32($l4 + 424);
__copy($__bloodpdfEngineM, ($t12 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, 302163, 65);
__storeI64($l4 + 432, $l9);
break 2;
} while (false);
__storeI64($l4 + 680, $l8);
__storeI64($l4 + 672, $l6);
$t13 = __loadI64($l4 + 424);
__storeI64($l4 + 664, $t13);
F301::run(($l4 + 256) & 0xFFFFFFFF, (($l4 + 664) & 0xFFFFFFFF), 302163, 65, 3948039185);
$t14 = __loadI64($l4 + 272);
__storeI64($l4 + 440, $t14);
$t15 = __loadI64($l4 + 264);
__storeI64($l4 + 432, $t15);
$t16 = __loadI64($l4 + 256);
__storeI64($l4 + 424, $t16);
} while (false);
$t17 = __loadI32($l3);
$l1 = $t17;
do {
$t18 = __loadI64($l3 + 8);
$l6 = $t18;
$t19 = __loadI64($l3 + 16);
$l8 = $t19;
$t20 = __ltu64($l6, $l8);
if ($t20) { break 1; }
F68::run(($l4 + 240) & 0xFFFFFFFF, $l1, $l6, $l8, 24, 3948039185);
$t21 = __loadI32($l4 + 240);
$l1 = $t21;
$t22 = __loadI64($l4 + 248);
$l8 = $t22;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l8);
__storeI32($l3, $l1);
} while (false);
__storeI64($l3 + 8, __add64($l6, 1));
$l1 = ($l1 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t23 = __loadI64($l4 + 440);
__storeI64($l1 + 16, $t23);
$t24 = __loadI64($l4 + 432);
__storeI64($l1 + 8, $t24);
$t25 = __loadI64($l4 + 424);
__storeI64($l1, $t25);
} while (false);
do {
$t26 = __loadI64((($l2 + 64) & 0xFFFFFFFF));
$l6 = $t26;
$t27 = __loadI64((($l2 + 56) & 0xFFFFFFFF));
$t28 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t27) !== 0);
if ($t28) { break 1; }
$t29 = __loadI64($l0 + 40);
$l6 = $t29;
$t30 = __loadI64($l0 + 32);
$t31 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t30) !== 0);
if ($t31) { break 1; }
__storeI64($l4 + 416, 0);
__storeI64($l4 + 408, 14);
__storeI32($l4 + 404, 0);
__storeI32($l4 + 400, 302729);
F300::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF);
$t32 = __loadI64($l4 + 408);
$l6 = $t32;
do {
do {
$t33 = __loadI64($l4 + 416);
$l8 = $t33;
$t34 = ($l8 < 1);
if ($t34) { break 1; }
$l9 = __add64($l6, 58);
$t35 = __ltu64($l8, $l9);
if ($t35) { break 1; }
$t36 = __loadI32($l4 + 400);
__copy($__bloodpdfEngineM, ($t36 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, 301859, 58);
__storeI64($l4 + 408, $l9);
break 2;
} while (false);
__storeI64($l4 + 656, $l8);
__storeI64($l4 + 648, $l6);
$t37 = __loadI64($l4 + 400);
__storeI64($l4 + 640, $t37);
F301::run(($l4 + 216) & 0xFFFFFFFF, (($l4 + 640) & 0xFFFFFFFF), 301859, 58, 3948039185);
$t38 = __loadI64($l4 + 232);
__storeI64($l4 + 416, $t38);
$t39 = __loadI64($l4 + 224);
__storeI64($l4 + 408, $t39);
$t40 = __loadI64($l4 + 216);
__storeI64($l4 + 400, $t40);
} while (false);
$t41 = __loadI32($l3);
$l2 = $t41;
do {
$t42 = __loadI64($l3 + 8);
$l6 = $t42;
$t43 = __loadI64($l3 + 16);
$l8 = $t43;
$t44 = __ltu64($l6, $l8);
if ($t44) { break 1; }
F68::run(($l4 + 200) & 0xFFFFFFFF, $l2, $l6, $l8, 24, 3948039185);
$t45 = __loadI32($l4 + 200);
$l2 = $t45;
$t46 = __loadI64($l4 + 208);
$l8 = $t46;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l8);
__storeI32($l3, $l2);
} while (false);
__storeI64($l3 + 8, __add64($l6, 1));
$l2 = ($l2 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t47 = __loadI64($l4 + 416);
__storeI64($l2 + 16, $t47);
$t48 = __loadI64($l4 + 408);
__storeI64($l2 + 8, $t48);
$t49 = __loadI64($l4 + 400);
__storeI64($l2, $t49);
} while (false);
$t50 = __loadI64($l0 + 8);
$l6 = $t50;
$l9 = (__ltu64(1, $l6)) ? $l6 : 1;
$t51 = __loadI64($l3 + 16);
$l10 = $t51;
$t52 = __loadI64($l3 + 8);
$l8 = $t52;
$t53 = __loadI32($l0);
$l11 = $t53;
$l12 = (($l4 + 520) & 0xFFFFFFFF);
$l13 = (($l4 + 544) & 0xFFFFFFFF);
$l14 = (($l4 + 568) & 0xFFFFFFFF);
$l15 = (($l4 + 592) & 0xFFFFFFFF);
$l16 = (($l4 + 616) & 0xFFFFFFFF);
$l6 = 1;
$l1 = 0;
$l0 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = $l8;
$l2 = ($l11 + (__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l7 = $l0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l9 === $l6);
if ($t54) { break 2; }
do {
do {
$t55 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l8 = $t55;
$t56 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l5 = (int)(($l8 < -6917529027641081856));
$l8 = ($l5) ? ((__shru64($l8, 56)) & 31) : $t56;
$t57 = ($l8 !== 6);
if ($t57) { break 1; }
$l0 = 0;
$t58 = __loadI32($l2);
$t59 = F20::run(($l5) ? $l2 : $t58, 270346, 6);
$t60 = $t59;
if ($t60) { break 2; }
$t61 = __loadI64((($l2 + 40) & 0xFFFFFFFF));
$l8 = $t61;
$t62 = __loadI64((($l2 + 32) & 0xFFFFFFFF));
$l17 = __add64($l17, (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t62) === 0)))));
break 2;
} while (false);
$l0 = 0;
$t63 = ($l8 !== 2);
if ($t63) { break 1; }
$t64 = __loadI32($l2);
$t65 = __loadI6416U((($l5) ? $l2 : $t64));
$l8 = __rotl64((__add64($t65, -12616)), 56);
$t66 = __ltu64(5, $l8);
if ($t66) { break 1; }
$l0 = ((($l8 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
} while (false);
do {
do {
do {
$l5 = $l0 & 255;
$t67 = (((((int)(($l5 === 0))) | $l1) & 1) === 0);
if ($t67) { break 1; }
$l7 = ($l5) ? $l0 : $l7;
$l1 = ((int)(($l5 !== 0))) | $l1;
break 2;
} while (false);
$l1 = 0;
$t68 = ($l5 > ((($l7 + 1) & 0xFFFFFFFF) & 255));
if ($t68) { break 2; }
$l7 = $l0;
} while (false);
$l6 = __add64($l6, 1);
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t69 = (($l7 & 255) === 0);
if ($t69) { break 2; }
__storeI64($l4 + 360, 14);
__storeI32($l4 + 356, 0);
__storeI32($l4 + 352, 302729);
__storeI64($l4 + 368, 0);
F300::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
$t70 = __loadI64($l4 + 360);
$l8 = $t70;
$t71 = __loadI64($l4 + 368);
$l19 = $t71;
$t72 = ($l19 > 0);
if ($t72) { break 3; }
break 4;
} while (false);
do {
$t73 = ($l17 === 0);
if ($t73) { break 1; }
__storeI64($l4 + 344, 0);
__storeI64($l4 + 336, 14);
__storeI32($l4 + 332, 0);
__storeI32($l4 + 328, 302729);
F300::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 328) & 0xFFFFFFFF);
do {
$t74 = __loadI64($l4 + 464);
$t75 = ($t74 < 1);
if ($t75) { break 1; }
F61::run(($l4 + 448) & 0xFFFFFFFF);
} while (false);
$t76 = __loadI64($l4 + 336);
$l6 = $t76;
do {
do {
$t77 = __loadI64($l4 + 344);
$l8 = $t77;
$t78 = ($l8 < 1);
if ($t78) { break 1; }
$l9 = __add64($l6, 3);
$t79 = __ltu64($l8, $l9);
if ($t79) { break 1; }
$t80 = __loadI32($l4 + 328);
$l2 = ($t80 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t81 = __loadI3216U(0 + 306302);
__storeI3216($l2, $t81);
$t82 = __loadI328U(0 + 306304);
__storeI328($l2 + 2, $t82);
__storeI64($l4 + 336, $l9);
break 2;
} while (false);
__storeI64($l4 + 512, $l8);
__storeI64($l4 + 504, $l6);
$t83 = __loadI64($l4 + 328);
__storeI64($l4 + 496, $t83);
F301::run(($l4 + 40) & 0xFFFFFFFF, (($l4 + 496) & 0xFFFFFFFF), 306302, 3, 3948039185);
$t84 = __loadI64($l4 + 56);
__storeI64($l4 + 344, $t84);
$t85 = __loadI64($l4 + 48);
__storeI64($l4 + 336, $t85);
$t86 = __loadI64($l4 + 40);
__storeI64($l4 + 328, $t86);
} while (false);
F316::run(($l4 + 328) & 0xFFFFFFFF, $l17);
$t87 = __loadI64($l4 + 336);
$l6 = $t87;
do {
do {
$t88 = __loadI64($l4 + 344);
$l8 = $t88;
$t89 = ($l8 < 1);
if ($t89) { break 1; }
$l9 = __add64($l6, 99);
$t90 = __ltu64($l8, $l9);
if ($t90) { break 1; }
$t91 = __loadI32($l4 + 328);
__copy($__bloodpdfEngineM, ($t91 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, 301693, 99);
__storeI64($l4 + 336, $l9);
break 2;
} while (false);
__storeI64($l4 + 488, $l8);
__storeI64($l4 + 480, $l6);
$t92 = __loadI64($l4 + 328);
__storeI64($l4 + 472, $t92);
F301::run(($l4 + 16) & 0xFFFFFFFF, (($l4 + 472) & 0xFFFFFFFF), 301693, 99, 3948039185);
$t93 = __loadI64($l4 + 32);
__storeI64($l4 + 344, $t93);
$t94 = __loadI64($l4 + 24);
__storeI64($l4 + 336, $t94);
$t95 = __loadI64($l4 + 16);
__storeI64($l4 + 328, $t95);
} while (false);
$t96 = __loadI32($l3);
$l2 = $t96;
do {
$t97 = __ltu64($l18, $l10);
if ($t97) { break 1; }
F68::run($l4, $l2, $l18, $l10, 24, 3948039185);
$t98 = __loadI32($l4);
$l2 = $t98;
$t99 = __loadI64($l4 + 8);
$l6 = $t99;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l6);
__storeI32($l3, $l2);
} while (false);
__storeI64($l3 + 8, __add64($l18, 1));
$l2 = ($l2 + (__mul32((($l18 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t100 = __loadI64($l4 + 344);
__storeI64($l2 + 16, $t100);
$t101 = __loadI64($l4 + 336);
__storeI64($l2 + 8, $t101);
$t102 = __loadI64($l4 + 328);
__storeI64($l2, $t102);
break 9;
} while (false);
$t103 = __loadI64($l4 + 464);
$t104 = ($t103 < 1);
if ($t104) { break 8; }
F61::run(($l4 + 448) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l4 + 392, 0);
__storeI64($l4 + 384, 14);
__storeI32($l4 + 380, 0);
__storeI32($l4 + 376, 302729);
F300::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 376) & 0xFFFFFFFF);
$t105 = __loadI64($l4 + 384);
$l8 = $t105;
do {
do {
$t106 = __loadI64($l4 + 392);
$l19 = $t106;
$t107 = ($l19 < 1);
if ($t107) { break 1; }
$l20 = __add64($l8, 32);
$t108 = __ltu64($l19, $l20);
if ($t108) { break 1; }
$t109 = __loadI32($l4 + 376);
$l2 = ($t109 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t110 = __loadI64(0 + 273700);
__storeI64($l2, $t110);
$t111 = __loadI64(0 + 273708);
__storeI64($l2 + 8, $t111);
$t112 = __loadI64(0 + 273716);
__storeI64($l2 + 16, $t112);
$t113 = __loadI64(0 + 273724);
__storeI64($l2 + 24, $t113);
__storeI64($l4 + 384, $l20);
break 2;
} while (false);
__storeI64($l4 + 560, $l19);
__storeI64($l4 + 552, $l8);
$t114 = __loadI64($l4 + 376);
__storeI64($l4 + 544, $t114);
F301::run(($l4 + 104) & 0xFFFFFFFF, $l13, 273700, 32, 3948039185);
$t115 = __loadI64($l4 + 120);
__storeI64($l4 + 392, $t115);
$t116 = __loadI64($l4 + 112);
__storeI64($l4 + 384, $t116);
$t117 = __loadI64($l4 + 104);
__storeI64($l4 + 376, $t117);
} while (false);
F744::run($l0, ($l4 + 376) & 0xFFFFFFFF);
$t118 = __loadI64($l4 + 384);
$l8 = $t118;
do {
do {
$t119 = __loadI64($l4 + 392);
$l19 = $t119;
$t120 = ($l19 < 1);
if ($t120) { break 1; }
$l20 = __add64($l8, 14);
$t121 = __ltu64($l19, $l20);
if ($t121) { break 1; }
$t122 = __loadI32($l4 + 376);
$l2 = ($t122 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t123 = __loadI64(0 + 301224);
__storeI64($l2, $t123);
$t124 = __loadI64(0 + 301230);
__storeI64($l2 + 6, $t124);
__storeI64($l4 + 384, $l20);
break 2;
} while (false);
__storeI64($l4 + 536, $l19);
__storeI64($l4 + 528, $l8);
$t125 = __loadI64($l4 + 376);
__storeI64($l4 + 520, $t125);
F301::run(($l4 + 80) & 0xFFFFFFFF, $l12, 301224, 14, 3948039185);
$t126 = __loadI64($l4 + 96);
__storeI64($l4 + 392, $t126);
$t127 = __loadI64($l4 + 88);
__storeI64($l4 + 384, $t127);
$t128 = __loadI64($l4 + 80);
__storeI64($l4 + 376, $t128);
} while (false);
$t129 = __loadI64($l4 + 392);
__storeI64($l4 + 320, $t129);
$t130 = __loadI64($l4 + 384);
__storeI64($l4 + 312, $t130);
$t131 = __loadI64($l4 + 376);
__storeI64($l4 + 304, $t131);
$t132 = __loadI32($l3);
$l1 = $t132;
$l2 = ($l4 + 304) & 0xFFFFFFFF;
$t133 = !__ltu64($l18, $l10);
if ($t133) { break 4; }
break 5;
} while (false);
$l20 = __add64($l8, 35);
$t134 = __ltu64($l19, $l20);
if ($t134) { break 1; }
$t135 = __loadI32($l4 + 352);
__copy($__bloodpdfEngineM, ($t135 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF, 273664, 35);
__storeI64($l4 + 360, $l20);
break 2;
} while (false);
__storeI64($l4 + 632, $l19);
__storeI64($l4 + 624, $l8);
$t136 = __loadI64($l4 + 352);
__storeI64($l4 + 616, $t136);
F301::run(($l4 + 176) & 0xFFFFFFFF, $l16, 273664, 35, 3948039185);
$t137 = __loadI64($l4 + 192);
__storeI64($l4 + 368, $t137);
$t138 = __loadI64($l4 + 184);
__storeI64($l4 + 360, $t138);
$t139 = __loadI64($l4 + 176);
__storeI64($l4 + 352, $t139);
} while (false);
F744::run($l7, ($l4 + 352) & 0xFFFFFFFF);
$t140 = __loadI64($l4 + 360);
$l8 = $t140;
do {
do {
$t141 = __loadI64($l4 + 368);
$l19 = $t141;
$t142 = ($l19 < 1);
if ($t142) { break 1; }
$l20 = __add64($l8, 5);
$t143 = __ltu64($l19, $l20);
if ($t143) { break 1; }
$t144 = __loadI32($l4 + 352);
$l2 = ($t144 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t145 = __loadI32(0 + 273733);
__storeI32($l2, $t145);
$t146 = __loadI328U(0 + 273737);
__storeI328($l2 + 4, $t146);
__storeI64($l4 + 360, $l20);
break 2;
} while (false);
__storeI64($l4 + 608, $l19);
__storeI64($l4 + 600, $l8);
$t147 = __loadI64($l4 + 352);
__storeI64($l4 + 592, $t147);
F301::run(($l4 + 152) & 0xFFFFFFFF, $l15, 273733, 5, 3948039185);
$t148 = __loadI64($l4 + 168);
__storeI64($l4 + 368, $t148);
$t149 = __loadI64($l4 + 160);
__storeI64($l4 + 360, $t149);
$t150 = __loadI64($l4 + 152);
__storeI64($l4 + 352, $t150);
} while (false);
F744::run($l0, ($l4 + 352) & 0xFFFFFFFF);
$t151 = __loadI64($l4 + 360);
$l8 = $t151;
do {
do {
$t152 = __loadI64($l4 + 368);
$l19 = $t152;
$t153 = ($l19 < 1);
if ($t153) { break 1; }
$t154 = !__ltu64($l8, $l19);
if ($t154) { break 1; }
$t155 = __loadI32($l4 + 352);
__storeI328((($t155 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 41);
$l8 = __add64($l8, 1);
break 2;
} while (false);
__storeI64($l4 + 584, $l19);
__storeI64($l4 + 576, $l8);
$t156 = __loadI64($l4 + 352);
__storeI64($l4 + 568, $t156);
F301::run(($l4 + 128) & 0xFFFFFFFF, $l14, 302356, 1, 3948039185);
$t157 = __loadI64($l4 + 144);
__storeI64($l4 + 368, $t157);
$t158 = __loadI64($l4 + 128);
__storeI64($l4 + 352, $t158);
$t159 = __loadI64($l4 + 136);
$l8 = $t159;
} while (false);
__storeI64($l4 + 360, $l8);
$t160 = __loadI64($l4 + 352);
__storeI64($l4 + 280, $t160);
__storeI64($l4 + 288, $l8);
$t161 = __loadI64($l4 + 368);
__storeI64($l4 + 296, $t161);
$t162 = __loadI32($l3);
$l1 = $t162;
$l2 = ($l4 + 280) & 0xFFFFFFFF;
$t163 = __ltu64($l18, $l10);
if ($t163) { break 2; }
} while (false);
F68::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l18, $l10, 24, 3948039185);
$t164 = __loadI32($l4 + 64);
$l1 = $t164;
$t165 = __loadI64($l4 + 72);
$l10 = $t165;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l10);
__storeI32($l3, $l1);
} while (false);
$l6 = __add64($l6, 1);
$t166 = __loadI64($l2);
$l19 = $t166;
$t167 = __loadI64($l2 + 8);
$l20 = $t167;
$t168 = __loadI64($l2 + 16);
$l21 = $t168;
$l8 = __add64($l18, 1);
__storeI64($l3 + 8, $l8);
$l2 = ($l1 + (__mul32((($l18 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l2 + 16, $l21);
__storeI64($l2 + 8, $l20);
__storeI64($l2, $l19);
$l1 = 1;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 688) & 0xFFFFFFFF;
}
}
