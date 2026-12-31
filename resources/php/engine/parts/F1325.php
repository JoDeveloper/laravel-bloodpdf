<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1325 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 768) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
__storeI64($l5 + 440, 0);
__storeI64($l5 + 432, 15);
$l7 = 0;
__storeI32($l5 + 428, 0);
__storeI32($l5 + 424, 263076);
F157::run(($l5 + 736) & 0xFFFFFFFF, $l1, $l2, ($l5 + 424) & 0xFFFFFFFF);
$l8 = 309776;
do {
do {
$t0 = __loadI328U($l5 + 736);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l5 + 760);
__storeI64($l5 + 728, $t2);
$t3 = __loadI64($l5 + 752);
__storeI64($l5 + 720, $t3);
$t4 = __loadI64($l5 + 744);
__storeI64($l5 + 712, $t4);
F59::run(($l5 + 144) & 0xFFFFFFFF, ($l5 + 712) & 0xFFFFFFFF);
$t5 = __loadI64($l5 + 160);
$l9 = $t5;
__storeI64($l5 + 704, $l9);
$t6 = __loadI64($l5 + 152);
$l10 = $t6;
__storeI64($l5 + 696, $l10);
$t7 = __loadI64($l5 + 144);
__storeI64($l5 + 688, $t7);
do {
$t8 = __loadI64($l5 + 728);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F61::run(($l5 + 712) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
do {
$t10 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l10) !== 0);
if ($t10) { break 1; }
$t11 = ($l9 < 1);
if ($t11) { break 2; }
F61::run(($l5 + 688) & 0xFFFFFFFF);
$l6 = 0;
break 2;
} while (false);
do {
$t12 = __loadI328U($l4);
$t13 = $t12;
if ($t13) { break 1; }
$l11 = ($l5 + 640) & 0xFFFFFFFF;
$t14 = __loadI64($l1 + 152);
$l10 = $t14;
$l7 = 26;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l10 === 0);
if ($t15) { break 2; }
do {
$t16 = __loadI32($l1 + 144);
$t17 = __loadI328U((($t16 + $l7) & 0xFFFFFFFF));
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
__storeI64($l5 + 416, 0);
__storeI64($l5 + 408, 2);
__storeI32($l5 + 404, 0);
__storeI32($l5 + 400, 271830);
F157::run(($l5 + 632) & 0xFFFFFFFF, $l1, $l8, ($l5 + 400) & 0xFFFFFFFF);
$t19 = __loadI328U($l5 + 632);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = __loadI64($l11 + 16);
__storeI64($l5 + 680, $t21);
$t22 = __loadI64($l11 + 8);
__storeI64($l5 + 672, $t22);
$t23 = __loadI64($l11);
__storeI64($l5 + 664, $t23);
F59::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 664) & 0xFFFFFFFF);
$t24 = __loadI64($l5 + 136);
$l6 = $t24;
$t25 = __loadI64($l5 + 128);
$l12 = $t25;
$t26 = __loadI32($l5 + 124);
$l13 = $t26;
$t27 = __loadI32($l5 + 120);
$l14 = $t27;
do {
$t28 = __loadI64($l5 + 680);
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F61::run(($l5 + 664) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 612, $l13);
__storeI32($l5 + 608, $l14);
__storeI64($l5 + 624, $l6);
__storeI64($l5 + 616, $l12);
do {
do {
$t30 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l12) === 0);
if ($t30) { break 1; }
$t31 = F492::run($l3, ($l5 + 608) & 0xFFFFFFFF);
$t32 = (((int)((($t31 & 255) === 0))) === 0);
if ($t32) { break 2; }
F403::run($l3, $l14, $l13, $l12, $l6, $l8);
break 3;
} while (false);
$t33 = ($l6 < 1);
if ($t33) { break 2; }
F61::run(($l5 + 608) & 0xFFFFFFFF);
break 2;
} while (false);
$t34 = ($l6 < 1);
if ($t34) { break 1; }
F61::run(($l5 + 608) & 0xFFFFFFFF);
} while (false);
$l10 = __add64($l10, -1);
$l7 = ($l7 + 28) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l4, 1);
} while (false);
__storeI64($l5 + 600, 0);
__storeI64($l5 + 592, 0);
__storeI64($l5 + 584, 0);
__storeI64($l5 + 576, 0);
F648::run(($l5 + 552) & 0xFFFFFFFF, ($l5 + 688) & 0xFFFFFFFF);
do {
$t35 = ($l9 < 1);
if ($t35) { break 1; }
F61::run(($l5 + 688) & 0xFFFFFFFF);
} while (false);
$l14 = ($l5 + 480) & 0xFFFFFFFF;
$t36 = __loadI32($l5 + 552);
$l11 = $t36;
$t37 = __loadI64($l5 + 560);
$l6 = $t37;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = !__ltu64($l10, $l6);
if ($t38) { break 2; }
$l7 = ($l11 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t39 = ($l6 !== $l10);
if ($t39) { break 1; }
$l9 = $l6;
$l10 = $l9;
break 2;
} while (false);
$t40 = __loadI328U($l7);
$l8 = $t40;
$t41 = ($l8 === 32);
if ($t41) { break 2; }
$t42 = ($l8 === 9);
if ($t42) { break 2; }
$t43 = ($l8 === 10);
if ($t43) { break 2; }
$t44 = ($l8 === 13);
if ($t44) { break 2; }
$l9 = $l10;
} while (false);
$l12 = (__ltu64($l6, $l9)) ? $l9 : $l6;
$l13 = ($l9 & 0xFFFFFFFF);
$l8 = ($l11 + $l13) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t45 = ($l12 !== $l10);
if ($t45) { break 1; }
$l10 = $l6;
break 5;
} while (false);
$t46 = __loadI328U($l8);
$l7 = $t46;
$t47 = ($l7 === 32);
if ($t47) { break 4; }
$t48 = ($l7 === 9);
if ($t48) { break 4; }
$t49 = ($l7 === 10);
if ($t49) { break 4; }
$t50 = ($l7 === 13);
if ($t50) { break 4; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
$t51 = !__ltu64($l9, $l10);
if ($t51) { continue 1; }
do {
do {
$t52 = (((int)(($l6 === 0))) === 0);
if ($t52) { break 1; }
$l7 = 437376;
break 2;
} while (false);
$l7 = ($l11 + $l13) & 0xFFFFFFFF;
} while (false);
F1829::run(($l5 + 296) & 0xFFFFFFFF, $l7, __sub64($l10, $l9));
do {
do {
$t53 = __loadI328U($l5 + 296);
$t54 = ($t53 === 0);
if ($t54) { break 1; }
$l9 = 0;
$l7 = 0;
$l8 = 309776;
$l12 = 0;
break 2;
} while (false);
$t55 = __loadI64($l5 + 320);
$l12 = $t55;
$t56 = __loadI64($l5 + 312);
$l9 = $t56;
$t57 = __loadI32($l5 + 308);
$l7 = $t57;
$t58 = __loadI32($l5 + 304);
$l8 = $t58;
} while (false);
__storeI64($l5 + 536, $l9);
__storeI32($l5 + 532, $l7);
__storeI32($l5 + 528, $l8);
__storeI64($l5 + 544, $l12);
$t59 = F492::run($l3, ($l5 + 528) & 0xFFFFFFFF);
$l9 = $t59;
do {
$t60 = ($l12 < 1);
if ($t60) { break 1; }
F61::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t61 = (($l9 & 255) !== 1);
if ($t61) { continue 1; }
__storeI64($l5 + 392, 0);
__storeI64($l5 + 384, 10);
__storeI32($l5 + 380, 0);
__storeI32($l5 + 376, 268364);
$l7 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
F157::run(($l5 + 472) & 0xFFFFFFFF, $l1, $l7, ($l5 + 376) & 0xFFFFFFFF);
do {
do {
do {
$t62 = __loadI328U($l5 + 472);
$t63 = ($t62 === 0);
if ($t63) { break 1; }
$t64 = __loadI64($l14 + 16);
__storeI64($l5 + 520, $t64);
$t65 = __loadI64($l14 + 8);
__storeI64($l5 + 512, $t65);
$t66 = __loadI64($l14);
__storeI64($l5 + 504, $t66);
F59::run(($l5 + 96) & 0xFFFFFFFF, ($l5 + 504) & 0xFFFFFFFF);
$t67 = __loadI64($l5 + 112);
$l12 = $t67;
__storeI64($l5 + 368, $l12);
$t68 = __loadI64($l5 + 104);
$l9 = $t68;
__storeI64($l5 + 360, $l9);
$t69 = __loadI64($l5 + 96);
__storeI64($l5 + 352, $t69);
$l9 = (($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l9;
do {
$t70 = ($l12 < 1);
if ($t70) { break 1; }
F61::run(($l5 + 352) & 0xFFFFFFFF);
} while (false);
do {
$t71 = ($l9 === 0);
if ($t71) { break 1; }
F59::run(($l5 + 72) & 0xFFFFFFFF, ($l5 + 504) & 0xFFFFFFFF);
$t72 = __loadI64($l5 + 88);
$l12 = $t72;
$t73 = __loadI64($l5 + 80);
$l9 = $t73;
$t74 = __loadI32($l5 + 76);
$l7 = $t74;
$t75 = __loadI32($l5 + 72);
$l8 = $t75;
$t76 = __loadI64($l5 + 520);
$t77 = ($t76 < 1);
if ($t77) { break 4; }
$l13 = ($l5 + 504) & 0xFFFFFFFF;
break 3;
} while (false);
$t78 = __loadI64($l5 + 520);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F61::run(($l5 + 504) & 0xFFFFFFFF);
} while (false);
F1190::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l7);
__storeI32($l5 + 332, 0);
$t80 = __loadI64($l5 + 64);
__storeI64($l5 + 344, $t80);
$t81 = __loadI64($l5 + 56);
__storeI64($l5 + 336, $t81);
$t82 = __loadI32($l5 + 48);
__storeI32($l5 + 328, $t82);
F59::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 328) & 0xFFFFFFFF);
$t83 = __loadI64($l5 + 40);
$l12 = $t83;
$t84 = __loadI64($l5 + 32);
$l9 = $t84;
$t85 = __loadI32($l5 + 28);
$l7 = $t85;
$t86 = __loadI32($l5 + 24);
$l8 = $t86;
$t87 = __loadI64($l5 + 344);
$t88 = ($t87 < 1);
if ($t88) { break 2; }
$l13 = ($l5 + 328) & 0xFFFFFFFF;
} while (false);
F61::run($l13);
} while (false);
__storeI32($l5 + 448, $l8);
__storeI32($l5 + 452, $l7);
__storeI64($l5 + 456, $l9);
__storeI64($l5 + 464, $l12);
do {
do {
$t89 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l9) === 0);
if ($t89) { break 1; }
do {
$t90 = __loadI64($l5 + 600);
$t91 = ($t90 === 0);
if ($t91) { break 1; }
F88::run(($l5 + 576) & 0xFFFFFFFF, 32);
} while (false);
F89::run(($l5 + 576) & 0xFFFFFFFF, ($l5 + 448) & 0xFFFFFFFF);
$t92 = ($l12 < 1);
if ($t92) { continue 3; }
break 2;
} while (false);
$t93 = ($l12 < 1);
if ($t93) { continue 2; }
} while (false);
F61::run(($l5 + 448) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
$t94 = __loadI64($l5 + 568);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
F70::run($l11);
} while (false);
F309::run(($l5 + 296) & 0xFFFFFFFF, ($l5 + 576) & 0xFFFFFFFF);
do {
do {
$t96 = __loadI328U($l5 + 296);
$t97 = ($t96 === 0);
if ($t97) { break 1; }
$l6 = 0;
$l7 = 0;
$l8 = 309776;
$l10 = 0;
break 2;
} while (false);
$t98 = __loadI64($l5 + 320);
$l10 = $t98;
$t99 = __loadI64($l5 + 312);
$l6 = $t99;
$t100 = __loadI32($l5 + 308);
$l7 = $t100;
$t101 = __loadI32($l5 + 304);
$l8 = $t101;
} while (false);
F118::run(($l5 + 576) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = 0;
} while (false);
__storeI32($l5 + 272, $l8);
__storeI32($l5 + 276, $l7);
__storeI64($l5 + 280, $l6);
__storeI64($l5 + 288, $l10);
do {
$t102 = (((int)((((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l6) === 0))) === 0);
if ($t102) { break 1; }
do {
$t103 = ($l10 < 1);
if ($t103) { break 1; }
F61::run(($l5 + 272) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
__storeI64($l5 + 184, 0);
__storeI64($l5 + 176, 10);
$l7 = 0;
__storeI32($l5 + 172, 0);
__storeI32($l5 + 168, 268364);
F157::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l2, ($l5 + 168) & 0xFFFFFFFF);
$l8 = 309776;
do {
$t104 = __loadI328U($l5 + 216);
$t105 = ($t104 === 0);
if ($t105) { break 1; }
$t106 = __loadI64($l5 + 240);
__storeI64($l5 + 264, $t106);
$t107 = __loadI64($l5 + 232);
__storeI64($l5 + 256, $t107);
$t108 = __loadI64($l5 + 224);
__storeI64($l5 + 248, $t108);
F59::run($l5, ($l5 + 248) & 0xFFFFFFFF);
$t109 = __loadI64($l5 + 16);
$l10 = $t109;
__storeI64($l5 + 208, $l10);
$t110 = __loadI64($l5 + 8);
$l6 = $t110;
__storeI64($l5 + 200, $l6);
$t111 = __loadI32($l5 + 4);
$l11 = $t111;
__storeI32($l5 + 196, $l11);
$t112 = __loadI32($l5);
$l13 = $t112;
__storeI32($l5 + 192, $l13);
do {
$t113 = __loadI64($l5 + 264);
$t114 = ($t113 < 1);
if ($t114) { break 1; }
F61::run(($l5 + 248) & 0xFFFFFFFF);
} while (false);
do {
$t115 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l6) === 0);
if ($t115) { break 1; }
$l8 = $l13;
$l7 = $l11;
break 3;
} while (false);
do {
$t116 = ($l10 < 1);
if ($t116) { break 1; }
F61::run(($l5 + 192) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
} while (false);
$l10 = 0;
} while (false);
__storeI32($l0, $l8);
__storeI32($l0 + 4, $l7);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l10);
$__bloodpdfEngineG0 = ($l5 + 768) & 0xFFFFFFFF;
}
}
