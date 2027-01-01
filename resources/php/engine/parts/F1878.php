<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1878 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l9 = ($__bloodpdfEngineG0 - 608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
$t0 = ($l8 > 12);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 152);
$l10 = $t1;
$t2 = !__ltu64($l2, $l10);
if ($t2) { break 1; }
$t3 = __loadI32($l7 + 344);
$l11 = $t3;
$t4 = ($l11 <= 16383);
if ($t4) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l12 = ($l7 + 344) & 0xFFFFFFFF;
__storeI32($l12, ($l11 + 1) & 0xFFFFFFFF);
do {
$t5 = F386::run(1231232, $l3);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
F1860::run(($l9 + 584) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$t7 = __loadI32($l9 + 584);
$l3 = $t7;
$t8 = __loadI64($l9 + 592);
$l10 = $t8;
F1879::run($l0, (($l10 === 0)) ? 1298368 : $l3, $l10);
$t9 = __loadI64($l9 + 600);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
F85::run($l3);
break 2;
} while (false);
$t11 = __loadI32($l3);
$t12 = __loadI64($l3 + 16);
$l13 = $t12;
$l14 = (int)(($l13 < -6917529027641081856));
$l11 = ($l14) ? $l3 : $t11;
$l15 = 0;
do {
$t13 = __loadI64($l3 + 8);
$l16 = ($l14) ? ((__shru64($l13, 56)) & 31) : $t13;
$l13 = __add64($l16, -3);
$t14 = __ltu64(2, $l13);
if ($t14) { break 1; }
do {
do {
$t15 = ($l13 & 0xFFFFFFFF);
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 3; } elseif ($t15 === 2) { break 1; } else { break 2; }
} while (false);
$t16 = F21::run($l11, 1058916, 5);
$t17 = $t16;
if ($t17) { break 2; }
$t18 = F1854::run($l1, $l2, 1243640, $l4, $l6);
$l17 = $t18;
$t19 = F1854::run($l1, $l2, 1243712, $l5, $l6);
$l18 = $t19;
$t20 = F1854::run($l1, $l2, 1246712, $l4, $l6);
$l4 = $t20;
$t21 = F1854::run($l1, $l2, 1240032, $l5, $l6);
__storeF64($l0 + 24, $t21);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l18);
__storeF64($l0, $l17);
break 3;
} while (false);
$l15 = 1;
$t22 = F21::run($l11, 1056717, 3);
$t23 = $t22;
if ($t23) { break 1; }
$t24 = F1854::run($l1, $l2, 1243640, $l4, $l6);
$l17 = $t24;
$t25 = F1854::run($l1, $l2, 1243712, $l5, $l6);
$l18 = $t25;
F1855::run(($l9 + 144) & 0xFFFFFFFF, $l1, $l2, 1246712, $l4, $l6);
$t26 = __loadF64($l9 + 152);
$l19 = $t26;
$t27 = __loadI64($l9 + 144);
$l10 = $t27;
F1855::run(($l9 + 128) & 0xFFFFFFFF, $l1, $l2, 1240032, $l5, $l6);
$t28 = __loadF64($l9 + 136);
$l6 = $t28;
$t29 = __loadI64($l9 + 128);
$l13 = $t29;
__storeF64($l0 + 16, (($l10 === 0)) ? $l4 : $l19);
__storeF64($l0 + 8, $l18);
__storeF64($l0, $l17);
__storeF64($l0 + 24, (($l13 === 0)) ? $l5 : $l6);
break 2;
} while (false);
do {
do {
$t30 = F386::run(1225176, $l3);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
__storeI64($l9 + 576, 0);
__storeI64($l9 + 568, 0);
__storeI64($l9 + 560, 0);
__storeI64($l9 + 552, 0);
do {
do {
$t32 = ($l16 !== 6);
if ($t32) { break 1; }
$t33 = F21::run($l11, 1056569, 6);
$t34 = $t33;
if ($t34) { break 1; }
$l11 = 1;
$t35 = F1880::run($l1, $l2, $l12);
$l3 = $t35;
break 2;
} while (false);
$t36 = __loadI32($l1 + 144);
$t37 = __loadI32((((($t36 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l3 = $t37;
$l11 = 0;
} while (false);
$l12 = ($l8 + 1) & 0xFFFFFFFF;
$l15 = ((($l9 + 440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l20 = 0;
$l21 = 0;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l3 === 4294967295);
if ($t38) { break 2; }
$t39 = !__ltu64($l3, $l10);
if ($t39) { break 4; }
do {
$t40 = __loadI32($l1 + 144);
$l2 = ($t40 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t41 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t42 = ($t41 !== 1);
if ($t42) { break 1; }
$t43 = F1859::run($l1, $l3);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
F814::run(($l9 + 24) & 0xFFFFFFFF, $l1, $l3);
$t45 = __loadI64($l9 + 40);
$l16 = $t45;
__storeI64($l9 + 272, $l16);
$t46 = __loadI64($l9 + 32);
__storeI64($l9 + 264, $t46);
$t47 = __loadI64($l9 + 24);
__storeI64($l9 + 256, $t47);
F1701::run($l9, ($l9 + 256) & 0xFFFFFFFF);
$t48 = __loadI64($l9 + 16);
$l13 = $t48;
$t49 = __loadI64($l9 + 8);
$l22 = $t49;
$t50 = __loadI32($l9);
$l8 = $t50;
do {
$t51 = ($l16 < 1);
if ($t51) { break 1; }
F64::run(($l9 + 256) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 536, $l22);
__storeI32($l9 + 532, 0);
__storeI32($l9 + 528, $l8);
__storeI64($l9 + 544, $l13);
F1878::run(($l9 + 496) & 0xFFFFFFFF, $l1, $l3, ($l9 + 528) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l12);
do {
$t52 = ($l13 < 1);
if ($t52) { break 1; }
F64::run(($l9 + 528) & 0xFFFFFFFF);
} while (false);
$t53 = __loadF64($l9 + 520);
$l17 = $t53;
do {
$t54 = __loadF64($l9 + 512);
$l18 = $t54;
$t55 = ($l18 > (0.0));
if ($t55) { break 1; }
$t56 = (((int)(($l17 > (0.0)))) === 0);
if ($t56) { break 2; }
} while (false);
F1857::run(($l9 + 440) & 0xFFFFFFFF, $l1, $l3, 1225152);
do {
do {
$t57 = __loadI328U($l9 + 440);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
$t59 = __loadI64($l15 + 16);
__storeI64($l9 + 488, $t59);
$t60 = __loadI64($l15 + 8);
__storeI64($l9 + 480, $t60);
$t61 = __loadI64($l15);
__storeI64($l9 + 472, $t61);
F1852::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 472) & 0xFFFFFFFF);
do {
$t62 = __loadI64($l9 + 488);
$t63 = ($t62 < 1);
if ($t63) { break 1; }
F64::run(($l9 + 472) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 392) & 0xFFFFFFFF, ($l9 + 184) & 0xFFFFFFFF, 48);
$t64 = __loadF64($l9 + 496);
$t65 = __loadF64($l9 + 504);
F1523::run(($l9 + 368) & 0xFFFFFFFF, $t64, $t65, $l18, $l17, 0.0, 0.0);
$t66 = __loadI32($l9 + 368);
$l3 = $t66;
$t67 = __loadI64($l9 + 376);
$l13 = $t67;
F1527::run(($l9 + 160) & 0xFFFFFFFF, (($l13 === 0)) ? 1298368 : $l3, $l13, ($l9 + 392) & 0xFFFFFFFF);
do {
$t68 = __loadI64($l9 + 384);
$t69 = ($t68 === 0);
if ($t69) { break 1; }
F85::run($l3);
} while (false);
do {
$t70 = ($l20 === 0);
if ($t70) { break 1; }
F85::run($l21);
} while (false);
$t71 = __loadI64($l9 + 176);
$l20 = $t71;
$t72 = __loadI32($l9 + 160);
$l21 = $t72;
$t73 = __loadI64($l9 + 168);
$l13 = $t73;
F1879::run(($l9 + 336) & 0xFFFFFFFF, (($l13 === 0)) ? 1298368 : $l21, $l13);
break 2;
} while (false);
$t74 = __loadI64($l9 + 520);
__storeI64($l9 + 360, $t74);
$t75 = __loadI64($l9 + 512);
__storeI64($l9 + 352, $t75);
$t76 = __loadI64($l9 + 504);
__storeI64($l9 + 344, $t76);
$t77 = __loadI64($l9 + 496);
__storeI64($l9 + 336, $t77);
} while (false);
F1519::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 552) & 0xFFFFFFFF, ($l9 + 336) & 0xFFFFFFFF, $l14);
$t78 = __loadI64($l9 + 208);
__storeI64($l9 + 576, $t78);
$t79 = __loadI64($l9 + 200);
__storeI64($l9 + 568, $t79);
$t80 = __loadI64($l9 + 192);
__storeI64($l9 + 560, $t80);
$t81 = __loadI64($l9 + 184);
__storeI64($l9 + 552, $t81);
$l14 = 1;
} while (false);
$t82 = $l11;
if ($t82) { break 2; }
$t83 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
$l3 = $t83;
continue 1;
}
} while (false);
$t84 = __loadI64($l9 + 576);
__storeI64($l0 + 24, $t84);
$t85 = __loadI64($l9 + 568);
__storeI64($l0 + 16, $t85);
$t86 = __loadI64($l9 + 560);
__storeI64($l0 + 8, $t86);
$t87 = __loadI64($l9 + 552);
__storeI64($l0, $t87);
$t88 = ($l20 === 0);
if ($t88) { break 3; }
F85::run($l21);
break 3;
} while (false);
do {
$t89 = ($l15 === 0);
if ($t89) { break 1; }
$t90 = F21::run($l11, 1057758, 3);
$t91 = $t90;
if ($t91) { break 1; }
F1881::run(($l9 + 304) & 0xFFFFFFFF, $l1, $l2);
$t92 = __loadI328U($l9 + 304);
$t93 = ($t92 === 0);
if ($t93) { break 1; }
$t94 = __loadI64($l9 + 328);
$l13 = $t94;
$l3 = ($l9 + 312) & 0xFFFFFFFF;
$t95 = F1524::run($l1, $l7, 0, $l3);
$l10 = $t95;
do {
$t96 = ($l13 < 1);
if ($t96) { break 1; }
F64::run($l3);
} while (false);
$t97 = (($l10 & 255) !== 1);
if ($t97) { break 1; }
do {
$l3 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$t98 = F1859::run($l1, $l3);
$t99 = $t98 & 1;
if ($t99) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
$t100 = F1854::run($l1, $l2, 1243640, $l4, $l6);
$l17 = $t100;
$t101 = F1854::run($l1, $l2, 1243712, $l5, $l6);
$l18 = $t101;
F814::run(($l9 + 104) & 0xFFFFFFFF, $l1, $l3);
$t102 = __loadI64($l9 + 120);
$l16 = $t102;
__storeI64($l9 + 248, $l16);
$t103 = __loadI64($l9 + 112);
__storeI64($l9 + 240, $t103);
$t104 = __loadI64($l9 + 104);
__storeI64($l9 + 232, $t104);
F1701::run(($l9 + 80) & 0xFFFFFFFF, ($l9 + 232) & 0xFFFFFFFF);
$t105 = __loadI64($l9 + 96);
$l10 = $t105;
$t106 = __loadI64($l9 + 88);
$l13 = $t106;
$t107 = __loadI32($l9 + 80);
$l11 = $t107;
do {
$t108 = ($l16 < 1);
if ($t108) { break 1; }
F64::run(($l9 + 232) & 0xFFFFFFFF);
} while (false);
__storeI32($l9 + 284, 0);
__storeI32($l9 + 280, $l11);
__storeI64($l9 + 296, $l10);
__storeI64($l9 + 288, $l13);
do {
$l12 = (int)(($l10 < -6917529027641081856));
$t109 = ((($l12) ? ((__shru64($l10, 56)) & 31) : $l13) !== 6);
if ($t109) { break 1; }
$t110 = F21::run(($l12) ? (($l9 + 280) & 0xFFFFFFFF) : $l11, 1055564, 6);
$t111 = $t110;
if ($t111) { break 1; }
do {
$t112 = ($l10 < 1);
if ($t112) { break 1; }
F64::run(($l9 + 280) & 0xFFFFFFFF);
} while (false);
F1855::run(($l9 + 64) & 0xFFFFFFFF, $l1, $l2, 1246712, $l4, $l6);
$t113 = __loadF64($l9 + 72);
$l19 = $t113;
$t114 = __loadI64($l9 + 64);
$l10 = $t114;
F1855::run(($l9 + 48) & 0xFFFFFFFF, $l1, $l2, 1240032, $l5, $l6);
$t115 = __loadF64($l9 + 56);
$l6 = $t115;
$t116 = __loadI64($l9 + 48);
$l13 = $t116;
__storeF64($l0 + 16, (($l10 === 0)) ? $l4 : $l19);
__storeF64($l0 + 8, $l18);
__storeF64($l0, $l17);
__storeF64($l0 + 24, (($l13 === 0)) ? $l5 : $l6);
break 4;
} while (false);
F1878::run(($l9 + 184) & 0xFFFFFFFF, $l1, $l3, ($l9 + 280) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l8 + 1) & 0xFFFFFFFF);
do {
$t117 = ($l10 < 1);
if ($t117) { break 1; }
F64::run(($l9 + 280) & 0xFFFFFFFF);
} while (false);
$t118 = __loadF64($l9 + 184);
$l6 = $t118;
$t119 = __loadF64($l9 + 192);
$l5 = $t119;
$t120 = __loadF64($l9 + 200);
$l4 = $t120;
$t121 = __loadF64($l9 + 208);
__storeF64($l0 + 24, $t121);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l18 + $l5);
__storeF64($l0, $l17 + $l6);
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F48::run(1306029916, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 608) & 0xFFFFFFFF;
}
}
