<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1788 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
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
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l4 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 136) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 152);
__storeI64($l4 + 568, $t0);
$t1 = __loadI64($l4 + 144);
__storeI64($l4 + 560, $t1);
$t2 = __loadI64($l4 + 136);
__storeI64($l4 + 552, $t2);
F60::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF);
__storeI64($l4 + 304, 0);
__storeI64($l4 + 296, 26);
__storeI32($l4 + 292, 0);
__storeI32($l4 + 288, 302440);
$t3 = __loadI64($l4 + 128);
$l5 = $t3;
__storeI64($l4 + 544, $l5);
$t4 = __loadI64($l4 + 120);
__storeI64($l4 + 536, $t4);
$t5 = __loadI64($l4 + 112);
__storeI64($l4 + 528, $t5);
$t6 = F210::run(($l4 + 528) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF);
$l1 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F61::run(($l4 + 528) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l6 = $l1 & 1;
$t8 = $l6;
if ($t8) { break 1; }
__storeI64($l4 + 256, 0);
__storeI64($l4 + 248, 16);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, 302450);
F1791::run(($l4 + 496) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
$t9 = __loadI64($l4 + 568);
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 280, 0);
__storeI64($l4 + 272, 26);
__storeI32($l4 + 268, 0);
__storeI32($l4 + 264, 302440);
F1791::run(($l4 + 496) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF);
$t11 = __loadI64($l4 + 568);
$t12 = ($t11 < 1);
if ($t12) { break 2; }
} while (false);
F61::run(($l4 + 552) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
do {
$t13 = __loadI328U($l4 + 496);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l4 + 520);
__storeI64($l4 + 488, $t15);
$t16 = __loadI64($l4 + 512);
__storeI64($l4 + 480, $t16);
$t17 = __loadI64($l4 + 504);
__storeI64($l4 + 472, $t17);
F687::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF, 44);
do {
$t18 = __loadI64($l4 + 488);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F61::run(($l4 + 472) & 0xFFFFFFFF);
} while (false);
$t20 = __loadI32($l4 + 448);
$l1 = $t20;
do {
$t21 = __loadI64($l4 + 456);
$l5 = $t21;
$t22 = __ltu64(1, $l5);
if ($t22) { break 1; }
$t23 = __loadI64($l4 + 464);
F69::run($l1, $l5, $t23);
break 2;
} while (false);
F64::run(($l4 + 424) & 0xFFFFFFFF, $l1);
$t24 = __loadI32($l4 + 424);
$l1 = $t24;
do {
do {
do {
do {
do {
$t25 = __loadI64($l4 + 432);
$l8 = $t25;
$t26 = ($l8 === 0);
if ($t26) { break 1; }
$t27 = F67::run($l1, $l2);
$t28 = (($t27 & 255) !== 1);
if ($t28) { break 2; }
$t29 = __loadI64($l4 + 440);
F69::run($l1, $l8, $t29);
$l9 = 0.5;
$l10 = 1;
$l11 = 0;
$l12 = 3;
$l13 = 0;
break 3;
} while (false);
$l13 = 0;
$t30 = __loadI64($l4 + 440);
F69::run($l1, 0, $t30);
$l9 = 0.5;
$l10 = 1;
$l11 = 0;
$l12 = 3;
break 2;
} while (false);
$l14 = ($l4 + 199) & 0xFFFFFFFF;
$l15 = ($l4 + 385) & 0xFFFFFFFF;
$l16 = (($l4 + 360) & 0xFFFFFFFF) | 1;
$l12 = 3;
$l1 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l22;
$l23 = $l18;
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
$l24 = (int)(($l8 === $l17));
$t31 = ($l24 === 0);
if ($t31) { break 1; }
$l13 = 1;
break 2;
} while (false);
$t32 = __loadI32($l4 + 424);
$l10 = ($t32 + $l1) & 0xFFFFFFFF;
F60::run(($l4 + 88) & 0xFFFFFFFF, $l10);
$t33 = __loadI64($l4 + 104);
$l5 = $t33;
__storeI64($l4 + 416, $l5);
$t34 = __loadI64($l4 + 96);
$l13 = $t34;
__storeI64($l4 + 408, $l13);
$t35 = __loadI32($l4 + 92);
__storeI32($l4 + 404, $t35);
$t36 = __loadI32($l4 + 88);
$l18 = $t36;
__storeI32($l4 + 400, $l18);
$l22 = (int)(($l5 < -6917529027641081856));
$t37 = ((($l22) ? ((__shru64($l5, 56)) & 31) : $l13) !== 2);
if ($t37) { break 2; }
$t38 = __loadI3216U((($l22) ? (($l4 + 400) & 0xFFFFFFFF) : $l18));
$t39 = ($t38 !== 29793);
if ($t39) { break 2; }
$l13 = __add64($l17, 1);
$t40 = ($l5 < 1);
if ($t40) { break 1; }
F61::run(($l4 + 400) & 0xFFFFFFFF);
} while (false);
$t41 = __ltu64(1, $l20);
if ($t41) { break 3; }
$t42 = ($l20 & 0xFFFFFFFF);
if ($t42 === 0) { break 4; } elseif ($t42 === 1) { break 2; } else { break 4; }
} while (false);
__storeI64($l4 + 232, 0);
__storeI64($l4 + 224, 74);
__storeI32($l4 + 220, 0);
__storeI32($l4 + 216, 284990);
$t43 = F58::run(($l4 + 216) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF);
$l24 = $t43;
do {
$t44 = ($l5 < 1);
if ($t44) { break 1; }
F61::run(($l4 + 400) & 0xFFFFFFFF);
} while (false);
$l18 = 1;
$l22 = 1;
do {
do {
do {
do {
do {
do {
$t45 = $l24;
if ($t45 === 0) { break 13; } elseif ($t45 === 1) { break 1; } elseif ($t45 === 2) { break 2; } elseif ($t45 === 3) { break 3; } elseif ($t45 === 4) { break 4; } elseif ($t45 === 5) { break 5; } else { break 6; }
} while (false);
$l22 = 0;
$l18 = 1;
break 12;
} while (false);
$l12 = 0;
break 10;
} while (false);
$l12 = 1;
break 9;
} while (false);
$l12 = 2;
break 8;
} while (false);
$l12 = 3;
break 7;
} while (false);
F82::run(($l4 + 360) & 0xFFFFFFFF, $l10, $l3);
$t46 = __loadI64($l16);
__storeI64($l4 + 192, $t46);
$t47 = __loadI64($l16 + 8);
__storeI64($l4 + 200, $t47);
$t48 = __loadI64($l16 + 15);
__storeI64($l4 + 207, $t48);
$t49 = __loadI32($l15);
__storeI32($l4 + 184, $t49);
$t50 = __loadI32($l15 + 3);
__storeI32($l4 + 187, $t50);
$t51 = __loadI328U($l4 + 360);
$t52 = ($t51 === 1);
if ($t52) { break 5; }
break 6;
} while (false);
$t53 = __loadI328U($l19 + 16);
$l1 = $t53;
$t54 = __loadF64($l19 + 8);
$l25 = $t54;
$t55 = __loadF64($l19);
$l26 = $t55;
do {
$t56 = ($l21 === 0);
if ($t56) { break 1; }
F70::run($l19);
} while (false);
$l11 = ($l23 & 1) ? $l11 : 1;
$l12 = 4;
$l10 = (int)((($l1 & 255) !== 1));
$l16 = $l10;
$l9 = ($l10) ? (__fdiv($l25, (100.0))) : $l26;
$l27 = $l9;
break 3;
} while (false);
$t57 = __loadI328U((($l19 + 40) & 0xFFFFFFFF));
$l1 = $t57;
$t58 = __loadF64((($l19 + 32) & 0xFFFFFFFF));
$l25 = $t58;
$t59 = __loadF64((($l19 + 24) & 0xFFFFFFFF));
$l26 = $t59;
$t60 = __loadI328U($l19 + 16);
$l18 = $t60;
$t61 = __loadF64($l19 + 8);
$l27 = $t61;
$t62 = __loadF64($l19);
$l28 = $t62;
do {
$t63 = ($l21 === 0);
if ($t63) { break 1; }
F70::run($l19);
} while (false);
$l10 = (int)((($l1 & 255) !== 1));
$l9 = ($l10) ? (__fdiv($l25, (100.0))) : $l26;
$l16 = (int)((($l18 & 255) !== 1));
$l27 = ($l16) ? (__fdiv($l27, (100.0))) : $l28;
$l11 = ($l23 & 1) ? $l11 : 0;
$l12 = 4;
break 2;
} while (false);
$l9 = 0.5;
$l10 = 1;
do {
$t64 = ($l21 === 0);
if ($t64) { break 1; }
F70::run($l19);
} while (false);
$l16 = 1;
$l27 = 0.5;
} while (false);
do {
do {
$t65 = $l24;
if ($t65) { break 1; }
$l17 = 0;
__storeI64($l4 + 340, 0);
$l22 = 309776;
__storeI32($l4 + 336, 309776);
__storeI64($l4 + 348, 0);
$l15 = 0;
__storeI32($l4 + 356, 0);
$t66 = __loadI64($l4 + 432);
$l5 = $t66;
$l8 = __sub64($l5, $l13);
$l8 = (__ltu64($l5, $l8)) ? 0 : $l8;
$t67 = __loadI32($l4 + 424);
$l1 = ($t67 + (__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l29 = (($l4 + 576) & 0xFFFFFFFF);
$l21 = (($l4 + 600) & 0xFFFFFFFF);
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l8 === 0);
if ($t68) { break 2; }
F60::run(($l4 + 48) & 0xFFFFFFFF, $l1);
$t69 = __loadI64($l4 + 64);
$l13 = $t69;
__storeI64($l4 + 176, $l13);
$t70 = __loadI64($l4 + 56);
$l20 = $t70;
__storeI64($l4 + 168, $l20);
$t71 = __loadI32($l4 + 52);
__storeI32($l4 + 164, $t71);
$t72 = __loadI32($l4 + 48);
$l24 = $t72;
__storeI32($l4 + 160, $l24);
$l18 = 0;
do {
$l23 = (int)(($l13 < -6917529027641081856));
$t73 = ((($l23) ? ((__shru64($l13, 56)) & 31) : $l20) !== 2);
if ($t73) { break 1; }
$t74 = __loadI3216U((($l23) ? (($l4 + 160) & 0xFFFFFFFF) : $l24));
$l18 = (int)(($t74 === 28265));
} while (false);
do {
$t75 = ($l13 < 1);
if ($t75) { break 1; }
F61::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
$t76 = $l18;
if ($t76) { break 2; }
do {
$t77 = (((($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l5) === 0);
if ($t77) { break 1; }
do {
$t78 = ($l17 < 1);
if ($t78) { break 1; }
$t79 = !__ltu64($l5, $l17);
if ($t79) { break 1; }
__storeI328((($l22 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l5 = __add64($l5, 1);
__storeI64($l4 + 344, $l5);
break 2;
} while (false);
__storeI64($l4 + 616, $l17);
__storeI64($l4 + 608, $l5);
__storeI32($l4 + 604, $l15);
__storeI32($l4 + 600, $l22);
F301::run(($l4 + 24) & 0xFFFFFFFF, $l21, 306681, 1, 1984780607);
$t80 = __loadI64($l4 + 40);
$l17 = $t80;
__storeI64($l4 + 352, $l17);
$t81 = __loadI64($l4 + 32);
$l5 = $t81;
__storeI64($l4 + 344, $l5);
$t82 = __loadI32($l4 + 28);
$l15 = $t82;
__storeI32($l4 + 340, $l15);
$t83 = __loadI32($l4 + 24);
$l22 = $t83;
__storeI32($l4 + 336, $l22);
} while (false);
do {
$t84 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l13 = $t84;
$t85 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l13 < -6917529027641081856));
$l13 = ($l18) ? ((__shru64($l13, 56)) & 31) : $t85;
$t86 = ($l13 === 0);
if ($t86) { break 1; }
$t87 = __loadI32($l1);
$l18 = ($l18) ? $l1 : $t87;
do {
$t88 = ($l22 === 0);
if ($t88) { break 1; }
$t89 = ($l17 < 1);
if ($t89) { break 1; }
$t90 = __ltu64($l17, $l5);
if ($t90) { break 1; }
$t91 = __ltu64((__sub64($l17, $l5)), $l13);
if ($t91) { break 1; }
do {
$l24 = ($l13 & 0xFFFFFFFF);
$t92 = ($l24 === 0);
if ($t92) { break 1; }
__copy($__bloodpdfEngineM, ($l22 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l18, $l24);
} while (false);
$l5 = __add64($l5, $l13);
__storeI64($l4 + 344, $l5);
break 2;
} while (false);
__storeI64($l4 + 592, $l17);
__storeI64($l4 + 584, $l5);
__storeI32($l4 + 580, $l15);
__storeI32($l4 + 576, $l22);
F265::run($l4, $l29, $l18, $l13, 1984780607);
$t93 = __loadI64($l4 + 16);
$l17 = $t93;
__storeI64($l4 + 352, $l17);
$t94 = __loadI64($l4 + 8);
$l5 = $t94;
__storeI64($l4 + 344, $l5);
$t95 = __loadI32($l4 + 4);
$l15 = $t95;
__storeI32($l4 + 340, $l15);
$t96 = __loadI32($l4);
$l22 = $t96;
__storeI32($l4 + 336, $l22);
} while (false);
$l8 = __add64($l8, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t97 = __loadI32($l4 + 424);
$t98 = __loadI64($l4 + 432);
$t99 = __loadI64($l4 + 440);
F69::run($t97, $t98, $t99);
do {
$t100 = (((($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l5) === 0);
if ($t100) { break 1; }
F1793::run(($l4 + 360) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, $l3);
$l13 = 1;
do {
$t101 = ($l17 < 1);
if ($t101) { break 1; }
F61::run(($l4 + 336) & 0xFFFFFFFF);
} while (false);
$t102 = __loadI328U($l4 + 384);
$l18 = $t102;
$t103 = __loadF64($l4 + 376);
$l25 = $t103;
$t104 = __loadI328U($l4 + 368);
$l22 = $t104;
$t105 = __loadF64($l4 + 360);
$l26 = $t105;
break 11;
} while (false);
$l13 = 1;
$l25 = 0.5;
$l18 = 1;
$t106 = ($l17 < 1);
if ($t106) { break 2; }
F61::run(($l4 + 336) & 0xFFFFFFFF);
break 2;
} while (false);
$t107 = __loadI32($l4 + 424);
$t108 = __loadI64($l4 + 432);
$t109 = __loadI64($l4 + 440);
F69::run($t107, $t108, $t109);
$l25 = 0.5;
$l18 = 1;
$l13 = 1;
} while (false);
$l22 = 1;
break 7;
} while (false);
$t110 = __loadI328U($l4 + 384);
$l18 = $t110;
$t111 = __loadI32($l4 + 187);
__storeI32($l4 + 395, $t111);
$t112 = __loadI32($l4 + 184);
__storeI32($l4 + 392, $t112);
$t113 = (((($l18 + 4294967295) & 0xFFFFFFFF) & 255) > 1);
if ($t113) { break 1; }
do {
$t114 = __ltu64($l20, $l21);
if ($t114) { break 1; }
$t115 = ($l20 === -1);
if ($t115) { break 5; }
F68::run(($l4 + 72) & 0xFFFFFFFF, $l19, $l20, $l21, 24, 1984780607);
$t116 = __loadI32($l4 + 72);
$l19 = $t116;
$t117 = __loadI64($l4 + 80);
$l21 = $t117;
} while (false);
$t118 = __loadI64($l14);
$l5 = $t118;
$t119 = __loadI64($l14 + 8);
$l13 = $t119;
$l22 = ($l19 + (__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI328($l22 + 16, $l18);
__storeI64($l22 + 8, $l13);
__storeI64($l22, $l5);
$t120 = __loadI32($l4 + 392);
__storeI32($l22 + 17, $t120);
$t121 = __loadI32($l4 + 395);
__storeI32($l22 + 20, $t121);
$l20 = __add64($l20, 1);
} while (false);
$l18 = $l23;
$l22 = $l11;
} while (false);
$l17 = __add64($l17, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F44::run(992390303, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 1;
$l27 = 0.5;
$l18 = 1;
$l22 = 1;
$l25 = 0.5;
} while (false);
$l26 = 0.5;
} while (false);
$t122 = __loadI32($l4 + 448);
$l1 = $t122;
$t123 = __loadI64($l4 + 456);
$l5 = $t123;
F1792::run(($l4 + 312) & 0xFFFFFFFF, (($l5 === 0)) ? 437376 : $l1, $l5, $l13, $l2, $l3);
$t124 = __loadI64($l4 + 464);
F69::run($l1, $l5, $t124);
do {
$t125 = __loadI64($l4 + 320);
$t126 = __ltu64(1, $t125);
if ($t126) { break 1; }
$t127 = __loadI64($l4 + 328);
$t128 = ($t127 === 0);
if ($t128) { break 2; }
$t129 = __loadI6432U($l4 + 312);
F70::run($t129);
break 2;
} while (false);
__storeI328($l0 + 147, $l16);
$l7 = 1;
__storeI328($l0 + 152, 1);
__storeI328($l0 + 151, $l6);
__storeI328($l0 + 150, $l12);
__storeI328($l0 + 149, $l11);
__storeI328($l0 + 148, $l10);
__storeI64($l0 + 136, 0);
__storeF64($l0 + 128, $l25);
__storeF64($l0 + 120, $l26);
__storeF64($l0 + 112, $l9);
__storeF64($l0 + 104, $l27);
__storeF64($l0 + 96, $l25);
__storeF64($l0 + 88, $l26);
__storeI328($l0 + 8, 0);
$t130 = __loadI64($l4 + 312);
__storeI64($l0 + 64, $t130);
$t131 = __loadI64($l4 + 320);
__storeI64($l0 + 72, $t131);
$t132 = __loadI64($l4 + 328);
__storeI64($l0 + 80, $t132);
__storeI328($l0 + 146, $l18 & 1);
__storeI328($l0 + 145, $l22 & 1);
__storeI328($l0 + 144, $l10 & $l16);
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 624) & 0xFFFFFFFF;
}
}
