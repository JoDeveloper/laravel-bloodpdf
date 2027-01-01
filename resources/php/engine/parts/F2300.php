<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2300 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2296::run(($l2 + 304) & 0xFFFFFFFF, $l1);
__storeI64($l2 + 688, 0);
__storeI64($l2 + 696, 0);
__storeI64($l2 + 704, 0);
$t0 = __loadI64($l2 + 320);
__storeI64($l2 + 728, $t0);
$t1 = __loadI64($l2 + 312);
__storeI64($l2 + 720, $t1);
$t2 = __loadI64($l2 + 304);
__storeI64($l2 + 712, $t2);
F944::run(($l2 + 664) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF, 59);
do {
$t3 = __loadI64($l2 + 728);
$t4 = ($t3 < 1);
if ($t4) { break 1; }
F64::run(($l2 + 712) & 0xFFFFFFFF);
} while (false);
$l3 = ((($l2 + 328) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t5 = __loadI64($l2 + 680);
$l4 = $t5;
$t6 = __loadI64($l2 + 672);
$l5 = $t6;
$l6 = $l5;
$t7 = __loadI32($l2 + 664);
$l7 = $t7;
$l1 = $l7;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l6 === 0);
if ($t8) { break 2; }
F65::run(($l2 + 280) & 0xFFFFFFFF, $l1);
$t9 = __loadI64($l2 + 296);
$l8 = $t9;
__storeI64($l2 + 656, $l8);
$t10 = __loadI64($l2 + 288);
$l9 = $t10;
__storeI64($l2 + 648, $l9);
$t11 = __loadI64($l2 + 280);
__storeI64($l2 + 640, $t11);
do {
do {
$t12 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) === 0))) === 0);
if ($t12) { break 1; }
$t13 = ($l8 < 1);
if ($t13) { break 2; }
F64::run(($l2 + 640) & 0xFFFFFFFF);
break 2;
} while (false);
F1003::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, 1240816);
do {
do {
do {
do {
do {
$t14 = __loadI64($l2 + 264);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
$t16 = __loadI64($l2 + 272);
$l10 = $t16;
F67::run(($l2 + 240) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, 0, $l10);
$t17 = __loadI64($l2 + 256);
__storeI64($l2 + 488, $t17);
$t18 = __loadI64($l2 + 248);
__storeI64($l2 + 480, $t18);
$t19 = __loadI64($l2 + 240);
__storeI64($l2 + 472, $t19);
F65::run(($l2 + 216) & 0xFFFFFFFF, ($l2 + 472) & 0xFFFFFFFF);
$t20 = __loadI64($l2 + 232);
$l8 = $t20;
$t21 = __loadI64($l2 + 224);
$l9 = $t21;
$t22 = __loadI32($l2 + 220);
$l11 = $t22;
$t23 = __loadI32($l2 + 216);
$l12 = $t23;
do {
$t24 = __loadI64($l2 + 488);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 472) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 632, $l8);
__storeI64($l2 + 624, $l9);
__storeI32($l2 + 620, $l11);
__storeI32($l2 + 616, $l12);
do {
$t26 = F66::run(($l2 + 616) & 0xFFFFFFFF, 1240624);
$t27 = $t26 & 1;
if ($t27) { break 1; }
F831::run(($l2 + 192) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF);
$t28 = __loadI64($l2 + 208);
$l9 = $t28;
$t29 = __loadI64($l2 + 200);
$l13 = $t29;
$t30 = __loadI32($l2 + 196);
$l11 = $t30;
$t31 = __loadI32($l2 + 192);
$l12 = $t31;
do {
$t32 = ($l8 < 1);
if ($t32) { break 1; }
F64::run(($l2 + 616) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 464, $l9);
__storeI64($l2 + 456, $l13);
__storeI32($l2 + 452, $l11);
__storeI32($l2 + 448, $l12);
F1942::run(($l2 + 168) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$t33 = __loadI64($l2 + 184);
$l8 = $t33;
$t34 = __loadI64($l2 + 176);
$l9 = $t34;
$t35 = __loadI32($l2 + 172);
$l11 = $t35;
$t36 = __loadI32($l2 + 168);
$l12 = $t36;
$t37 = __loadI64($l2 + 464);
$t38 = ($t37 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 608, $l8);
__storeI64($l2 + 600, $l9);
__storeI32($l2 + 596, $l11);
__storeI32($l2 + 592, $l12);
$l10 = __add64($l10, 1);
$t39 = ($l10 === 0);
if ($t39) { break 9; }
$t40 = __loadI64($l2 + 656);
$l13 = $t40;
$t41 = __loadI64($l2 + 648);
F67::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, $l10, (($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $t41);
$t42 = __loadI64($l2 + 160);
$l10 = $t42;
$t43 = __loadI64($l2 + 152);
$l13 = $t43;
$t44 = __loadI32($l2 + 148);
$l11 = $t44;
$t45 = __loadI32($l2 + 144);
$l12 = $t45;
do {
$t46 = __loadI64($l2 + 656);
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F64::run(($l2 + 640) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 440, $l10);
__storeI64($l2 + 432, $l13);
__storeI32($l2 + 428, $l11);
__storeI32($l2 + 424, $l12);
F65::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 424) & 0xFFFFFFFF);
$t48 = __loadI64($l2 + 136);
$l10 = $t48;
__storeI64($l2 + 584, $l10);
$t49 = __loadI64($l2 + 128);
$l13 = $t49;
__storeI64($l2 + 576, $l13);
$t50 = __loadI64($l2 + 120);
__storeI64($l2 + 568, $t50);
do {
$t51 = __loadI64($l2 + 440);
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run(($l2 + 424) & 0xFFFFFFFF);
} while (false);
$t53 = F66::run(($l2 + 592) & 0xFFFFFFFF, 1240624);
$l11 = $t53;
$t54 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) === 0);
if ($t54) { break 2; }
$t55 = ((int)((((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l13) === 0))) & ($l11 ^ 1);
if ($t55) { break 2; }
$t56 = __loadI64($l2 + 584);
__storeI64($l2 + 560, $t56);
$t57 = __loadI64($l2 + 576);
__storeI64($l2 + 552, $t57);
$t58 = __loadI64($l2 + 568);
__storeI64($l2 + 544, $t58);
F831::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 568) & 0xFFFFFFFF);
$t59 = __loadI64($l2 + 112);
$l9 = $t59;
__storeI64($l2 + 536, $l9);
$t60 = __loadI64($l2 + 104);
__storeI64($l2 + 528, $t60);
$t61 = __loadI64($l2 + 96);
__storeI64($l2 + 520, $t61);
$t62 = F832::run(($l2 + 520) & 0xFFFFFFFF, 1240936);
$l12 = $t62;
do {
$t63 = ($l9 < 1);
if ($t63) { break 1; }
F64::run(($l2 + 520) & 0xFFFFFFFF);
} while (false);
$t64 = (($l12 & 1) === 0);
if ($t64) { break 4; }
$t65 = __loadI64($l2 + 560);
$l9 = $t65;
$t66 = __loadI64($l2 + 552);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t66;
$l10 = __add64($l9, -9);
$t67 = __ltu64($l9, $l10);
if ($t67) { break 10; }
F67::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, $l10);
$t68 = __loadI64($l2 + 88);
__storeI64($l2 + 416, $t68);
$t69 = __loadI64($l2 + 80);
__storeI64($l2 + 408, $t69);
$t70 = __loadI64($l2 + 72);
__storeI64($l2 + 400, $t70);
F65::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
$t71 = __loadI64($l2 + 64);
$l9 = $t71;
$t72 = __loadI64($l2 + 56);
$l10 = $t72;
$t73 = __loadI32($l2 + 52);
$l12 = $t73;
$t74 = __loadI32($l2 + 48);
$l14 = $t74;
do {
$t75 = __loadI64($l2 + 416);
$t76 = ($t75 < 1);
if ($t76) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 512, $l9);
__storeI64($l2 + 504, $l10);
__storeI32($l2 + 500, $l12);
__storeI32($l2 + 496, $l14);
$t77 = F832::run(($l2 + 496) & 0xFFFFFFFF, 1240600);
$t78 = (($t77 & 1) === 0);
if ($t78) { break 3; }
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l10;
$l10 = __add64($l9, -1);
$t79 = __ltu64($l9, $l10);
if ($t79) { break 11; }
F67::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF, 0, $l10);
$t80 = __loadI64($l2 + 40);
$l9 = $t80;
$t81 = __loadI64($l2 + 32);
$l10 = $t81;
$t82 = __loadI32($l2 + 28);
$l12 = $t82;
$t83 = __loadI32($l2 + 24);
$l14 = $t83;
do {
$t84 = __loadI64($l2 + 512);
$t85 = ($t84 < 1);
if ($t85) { break 1; }
F64::run(($l2 + 496) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 392, $l9);
__storeI64($l2 + 384, $l10);
__storeI32($l2 + 380, $l12);
__storeI32($l2 + 376, $l14);
F65::run($l2, ($l2 + 376) & 0xFFFFFFFF);
$t86 = __loadI64($l2 + 16);
$l9 = $t86;
$t87 = __loadI64($l2 + 8);
$l10 = $t87;
$t88 = __loadI32($l2 + 4);
$l12 = $t88;
$t89 = __loadI32($l2);
$l14 = $t89;
do {
$t90 = __loadI64($l2 + 392);
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run(($l2 + 376) & 0xFFFFFFFF);
} while (false);
do {
$t92 = __loadI64($l2 + 560);
$t93 = ($t92 < 1);
if ($t93) { break 1; }
F64::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 560, $l9);
__storeI64($l2 + 552, $l10);
__storeI32($l2 + 548, $l12);
__storeI32($l2 + 544, $l14);
$l12 = 1;
break 5;
} while (false);
$t94 = __loadI64($l2 + 656);
$t95 = ($t94 < 1);
if ($t95) { break 5; }
F64::run(($l2 + 640) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t96 = ($l10 < 1);
if ($t96) { break 1; }
F64::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
$t97 = ($l8 < 1);
if ($t97) { break 4; }
F64::run(($l2 + 592) & 0xFFFFFFFF);
break 4;
} while (false);
$t98 = ($l9 < 1);
if ($t98) { break 1; }
F64::run(($l2 + 496) & 0xFFFFFFFF);
} while (false);
$l12 = 0;
$t99 = __loadI64($l2 + 560);
$l9 = $t99;
} while (false);
do {
$t100 = __loadI64($l2 + 552);
$t101 = ($l11 ^ 4294967295) & ((int)((((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t100) === 0)));
if ($t101) { break 1; }
$t102 = __loadI64($l2 + 544);
__storeI64($l3, $t102);
$t103 = __loadI64($l2 + 552);
__storeI64($l3 + 8, $t103);
$t104 = __loadI64($l2 + 560);
__storeI64($l3 + 16, $t104);
$t105 = __loadI64($l2 + 608);
__storeI64($l2 + 344, $t105);
$t106 = __loadI64($l2 + 600);
__storeI64($l2 + 336, $t106);
$t107 = __loadI64($l2 + 592);
__storeI64($l2 + 328, $t107);
$t108 = F74::run(($l2 + 688) & 0xFFFFFFFF, 56, 3852920507);
$l11 = $t108;
__copy($__bloodpdfEngineM, $l11, ($l2 + 328) & 0xFFFFFFFF, 48);
__storeI328($l11 + 48, $l12);
break 2;
} while (false);
do {
$t109 = ($l9 < 1);
if ($t109) { break 1; }
F64::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
$t110 = ($l8 < 1);
if ($t110) { break 1; }
F64::run(($l2 + 592) & 0xFFFFFFFF);
} while (false);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l7, $l5, $l4);
$t111 = __loadI64($l2 + 704);
__storeI64($l0 + 16, $t111);
$t112 = __loadI64($l2 + 696);
__storeI64($l0 + 8, $t112);
$t113 = __loadI64($l2 + 688);
__storeI64($l0, $t113);
$__bloodpdfEngineG0 = ($l2 + 736) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1926460253, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1926460253, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1926460253, 103);
throw new \RuntimeException('wasm trap: unreachable');
}
}
