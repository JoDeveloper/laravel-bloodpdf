<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1494 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 5376) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI328($l2 + 649, 1);
__storeI64($l4 + 392, 0);
__storeI64($l4 + 384, 0);
__storeI64($l4 + 376, 0);
__storeI64($l4 + 368, 0);
do {
$t0 = __loadI64($l2 + 296);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
do {
$l6 = ($l2 + 288) & 0xFFFFFFFF;
$t2 = __loadI32($l6);
$l7 = $t2;
$t3 = F1431::run($l7, $l5);
$t4 = $t3 & 1;
if ($t4) { break 1; }
F1432::run($l6);
break 2;
} while (false);
do {
$t5 = __loadI328U($l2 + 637);
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
__storeI328($l2 + 637, 0);
$t7 = __loadF64($l2 + 440);
$l8 = $t7;
__storeI64($l2 + 440, 0);
$t8 = __loadF64($l2 + 448);
$l9 = $t8;
__storeI64($l2 + 448, 0);
$t9 = __loadF64($l2 + 552);
__storeF64($l2 + 552, ($l8 + $l9) + $t9);
} while (false);
$t10 = __loadI32($l2 + 292);
$l10 = $t10;
__storeI64($l6, 0);
__storeI64($l6 + 8, 0);
$t11 = __loadI64($l2 + 304);
$l11 = $t11;
__storeI64($l6 + 16, 0);
do {
do {
$t12 = __loadI64($l0 + 264);
$l12 = $t12;
$t13 = !__ltu64($l3, $l12);
if ($t13) { break 1; }
$t14 = __loadF64($l2 + 152);
$t15 = __loadI328U($l2 + 192);
$l8 = ($t15) ? $t14 : (-1.0);
$t16 = __loadI32($l0 + 256);
$l13 = $t16;
$t17 = __loadI328U((($l13 + (__mul32($l3, 2936))) & 0xFFFFFFFF) + 2917);
$l14 = $t17;
$t18 = __loadI328U($l2 + 652);
$t19 = $t18;
if ($t19) { break 2; }
__storeI328($l2 + 652, 1);
$t20 = __loadI32($l2 + 608);
F582::run(($l4 + 248) & 0xFFFFFFFF, ($l0 + 824) & 0xFFFFFFFF, $t20);
$t21 = __loadI64($l4 + 248);
$l15 = $t21;
$t22 = (($l15 & 255) !== 1);
if ($t22) { break 2; }
__storeI64($l4 + 2200, 0);
__storeI64($l4 + 2208, 0);
__storeI64($l4 + 2216, 0);
__storeI64($l4 + 2224, 0);
$l16 = __shru64($l15, 32);
$l17 = ($l16 & 0xFFFFFFFF);
$l18 = ((($l4 + 1912) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l19 = ($l4 + 1576) & 0xFFFFFFFF;
$l20 = ($l4 + 1544) & 0xFFFFFFFF;
$l21 = ((($l4 + 1008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = 0;
$l6 = 0;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l5 === $l15);
if ($t23) { break 3; }
do {
do {
do {
$l23 = ($l7 + $l6) & 0xFFFFFFFF;
$t24 = __loadI328U((($l23 + 72) & 0xFFFFFFFF));
$l24 = $t24;
$t25 = $l24;
if ($t25 === 0) { break 2; } elseif ($t25 === 1) { break 3; } elseif ($t25 === 2) { break 3; } elseif ($t25 === 3) { break 6; } else { break 1; }
} while (false);
$t26 = ($l24 !== 8);
if ($t26) { break 2; }
break 5;
} while (false);
$t27 = __loadI64((($l23 + 96) & 0xFFFFFFFF));
$l25 = $t27;
$t28 = __loadI64((($l23 + 88) & 0xFFFFFFFF));
$t29 = (((($l25 < -6917529027641081856)) ? ((__shru64($l25, 56)) & 31) : $t28) === 0);
if ($t29) { break 1; }
$l26 = ($l23 + 80) & 0xFFFFFFFF;
$t30 = F1532::run($l26);
$t31 = $t30 & 1;
if ($t31) { break 1; }
$t32 = __loadI328U($l23 + 72);
$t33 = $t32;
if ($t33) { break 4; }
$t34 = __loadI64((($l23 + 96) & 0xFFFFFFFF));
$l25 = $t34;
$t35 = __loadI64((($l23 + 88) & 0xFFFFFFFF));
$l27 = (($l25 < -6917529027641081856)) ? ((__shru64($l25, 56)) & 31) : $t35;
$l25 = 0;
$l28 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = !__ltu64($l25, $l27);
if ($t36) { break 2; }
F273::run(($l4 + 2296) & 0xFFFFFFFF, $l26, $l25);
$t37 = __loadI64($l4 + 2304);
$l29 = $t37;
$t38 = __loadI32($l4 + 2296);
$l24 = $t38;
do {
do {
do {
$t39 = $l28 & 1;
if ($t39) { break 1; }
do {
$l29 = __add64($l25, $l29);
$t40 = __ltu64($l29, $l25);
if ($t40) { break 1; }
$l28 = ((int)(($l24 !== 8249))) & (((int)((($l24 & 4294967291) !== 8216))) & (((int)(($l24 !== 191))) & (((int)(($l24 !== 171))) & (((int)(($l24 !== 161))) & ((((int)(($l24 !== 34))) & ((int)((($l24 & 4294967263) !== 91)))) & ((int)(((($l24 + 4294967257) & 0xFFFFFFFF) > 1))))))));
break 3;
} while (false);
F38::run(625997235, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t41 = ((($l24 + 4294966528) & 0xFFFFFFFF) < 112);
if ($t41) { break 1; }
$t42 = ((($l24 + 4294965685) & 0xFFFFFFFF) > 20);
if ($t42) { break 5; }
} while (false);
$l28 = 1;
$l29 = __add64($l25, $l29);
$t43 = __ltu64($l29, $l25);
if ($t43) { break 2; }
} while (false);
$l25 = $l29;
continue 2;
} while (false);
break;
}
F38::run(625997235, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = ($l25 === 0);
if ($t44) { break 4; }
do {
do {
do {
do {
do {
$t45 = __loadI64((($l23 + 96) & 0xFFFFFFFF));
$l29 = $t45;
$t46 = __loadI64((($l23 + 88) & 0xFFFFFFFF));
$t47 = __ltu64(((($l29 < -6917529027641081856)) ? ((__shru64($l29, 56)) & 31) : $t46), $l25);
if ($t47) { break 1; }
F308::run(($l4 + 224) & 0xFFFFFFFF, $l26, 0, $l25, 0, 789259259);
$t48 = __loadI64($l4 + 224);
$l27 = $t48;
__storeI64($l4 + 5328, $l27);
$t49 = __loadI64($l4 + 240);
$l29 = $t49;
__storeI64($l4 + 5344, $l29);
$t50 = __loadI64($l4 + 232);
$l30 = $t50;
__storeI64($l4 + 5336, $l30);
__storeI64($l4 + 5320, $l29);
__storeI64($l4 + 5304, $l27);
__storeI64($l4 + 5312, $l30);
do {
do {
$t51 = ($l29 > 0);
if ($t51) { break 1; }
$t52 = ($l29 !== -5764607523034234880);
if ($t52) { break 2; }
} while (false);
F179::run(($l4 + 5304) & 0xFFFFFFFF);
} while (false);
do {
$t53 = ($l29 < 1);
if ($t53) { break 1; }
F61::run(($l4 + 5328) & 0xFFFFFFFF);
} while (false);
$t54 = __loadI64((($l23 + 96) & 0xFFFFFFFF));
$l29 = $t54;
$t55 = __loadI64((($l23 + 88) & 0xFFFFFFFF));
F308::run(($l4 + 200) & 0xFFFFFFFF, $l26, $l25, (($l29 < -6917529027641081856)) ? ((__shru64($l29, 56)) & 31) : $t55, 0, 789259259);
$t56 = __loadI64($l4 + 200);
$l29 = $t56;
__storeI64($l4 + 5280, $l29);
$t57 = __loadI64($l4 + 216);
$l25 = $t57;
__storeI64($l4 + 5296, $l25);
$t58 = __loadI64($l4 + 208);
$l27 = $t58;
__storeI64($l4 + 5288, $l27);
__storeI64($l4 + 5272, $l25);
__storeI64($l4 + 5256, $l29);
__storeI64($l4 + 5264, $l27);
do {
do {
$t59 = ($l25 > 0);
if ($t59) { break 1; }
$t60 = ($l25 !== -5764607523034234880);
if ($t60) { break 2; }
} while (false);
F179::run(($l4 + 5256) & 0xFFFFFFFF);
} while (false);
do {
$t61 = ($l25 < 1);
if ($t61) { break 1; }
F61::run(($l4 + 5280) & 0xFFFFFFFF);
} while (false);
$t62 = __loadI64($l23 + 144);
$l25 = $t62;
__storeI64($l4 + 5248, $l25);
$t63 = __loadI64($l23 + 136);
__storeI64($l4 + 5240, $t63);
$t64 = __loadI64($l23 + 128);
__storeI64($l4 + 5232, $t64);
do {
do {
$t65 = ($l25 > 0);
if ($t65) { break 1; }
$t66 = ($l25 !== -5764607523034234880);
if ($t66) { break 2; }
} while (false);
F179::run(($l4 + 5232) & 0xFFFFFFFF);
} while (false);
$t67 = __loadI32($l23 + 284);
$l24 = $t67;
do {
do {
$t68 = __loadI64($l4 + 5272);
$l25 = $t68;
$t69 = __loadI64($l4 + 5264);
$t70 = (((int)((((($l25 < -6917529027641081856)) ? ((__shru64($l25, 56)) & 31) : $t69) === 0))) === 0);
if ($t70) { break 1; }
do {
$t71 = ($l25 < 1);
if ($t71) { break 1; }
F61::run(($l4 + 5256) & 0xFFFFFFFF);
} while (false);
$l30 = 0;
F138::run(($l4 + 176) & 0xFFFFFFFF, 0, 0, 0, 304, $l5, 0, 789259259);
$l27 = __add64($l15, 1);
$t72 = __loadI32($l4 + 176);
$l23 = $t72;
$t73 = __loadI64($l4 + 192);
$l31 = $t73;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = $l25;
$t74 = ($l5 === $l29);
if ($t74) { break 3; }
$l25 = __add64($l29, 1);
$t75 = ($l27 === $l25);
if ($t75) { continue 1; }
__copy($__bloodpdfEngineM, ($l4 + 1064) & 0xFFFFFFFF, ($l7 + (__mul32((($l29 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, 304);
F1533::run(($l4 + 1064) & 0xFFFFFFFF);
do {
$t76 = __ltu64($l30, $l31);
if ($t76) { break 1; }
$t77 = ($l30 === -1);
if ($t77) { break 6; }
F68::run(($l4 + 160) & 0xFFFFFFFF, $l23, $l30, $l31, 304, 789259259);
$t78 = __loadI32($l4 + 160);
$l23 = $t78;
$t79 = __loadI64($l4 + 168);
$l31 = $t79;
} while (false);
__copy($__bloodpdfEngineM, ($l23 + (__mul32((($l30 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l4 + 1064) & 0xFFFFFFFF, 304);
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
$t80 = __loadI64($l4 + 5272);
__storeI64($l21 + 16, $t80);
$t81 = __loadI64($l4 + 5256);
__storeI64($l21, $t81);
$t82 = __loadI64($l4 + 5264);
__storeI64($l21 + 8, $t82);
$t83 = __loadI328U($l23 + 57);
$l28 = $t83;
$t84 = __loadF64($l23 + 32);
$l32 = $t84;
$t85 = __loadF64($l23 + 24);
$l9 = $t85;
$t86 = __loadI32($l23 + 280);
$l26 = $t86;
$t87 = __loadI64($l4 + 1032);
$l29 = $t87;
$t88 = ($l29 > 0);
if ($t88) { break 4; }
$t89 = ($l29 === -5764607523034234880);
if ($t89) { break 4; }
break 5;
} while (false);
F1495::run($l7, $l5, $l11);
$l10 = 0;
$l11 = $l31;
$l5 = $l30;
$l7 = $l23;
break 5;
} while (false);
F41::run(394629629, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(394629629, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run($l21);
} while (false);
__storeI328($l4 + 1008, 0);
do {
$t90 = ($l11 !== 0);
if ($t90) { break 1; }
__storeI64($l4 + 1064, 0);
__storeI64($l4 + 1080, 0);
__storeI64($l4 + 1072, $l5);
__storeI32($l4 + 1064, $l7);
F1137::run(($l4 + 1064) & 0xFFFFFFFF, $l5, $l5, 789259259);
$t91 = __loadI64($l4 + 1080);
$l11 = $t91;
$t92 = __loadI64($l4 + 1072);
$l5 = $t92;
$t93 = __loadI32($l4 + 1064);
$l7 = $t93;
} while (false);
$l21 = ($l7 + (__mul32($l22, 304))) & 0xFFFFFFFF;
$l23 = ($l21 + 72) & 0xFFFFFFFF;
do {
do {
$t94 = __loadI328U($l21 + 72);
$l21 = $t94;
$t95 = ($l21 > 7);
if ($t95) { break 1; }
$t96 = ((1 << ($l21 & 31)) & 0xFFFFFFFF) & 180;
if ($t96) { break 2; }
} while (false);
F1534::run($l23);
} while (false);
__copy($__bloodpdfEngineM, $l23, ($l4 + 1008) & 0xFFFFFFFF, 56);
$t97 = F160::run($l1, $l26, ($l4 + 5256) & 0xFFFFFFFF, $l9, $l32, $l28);
$l9 = $t97;
do {
$t98 = ($l25 < 1);
if ($t98) { break 1; }
F61::run(($l4 + 5256) & 0xFFFFFFFF);
} while (false);
do {
$t99 = ($l11 !== 0);
if ($t99) { break 1; }
__storeI64($l4 + 5352, 0);
__storeI64($l4 + 5368, 0);
__storeI64($l4 + 5360, $l5);
__storeI32($l4 + 5352, $l7);
F1137::run(($l4 + 5352) & 0xFFFFFFFF, $l5, $l5, 789259259);
$t100 = __loadI64($l4 + 5368);
$l11 = $t100;
$t101 = __loadI64($l4 + 5360);
$l5 = $t101;
$t102 = __loadI32($l4 + 5352);
$l7 = $t102;
} while (false);
__storeF64((($l7 + (__mul32($l22, 304))) & 0xFFFFFFFF) + 152, $l9);
} while (false);
do {
do {
do {
$t103 = !__ltu64($l16, $l12);
if ($t103) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 2296) & 0xFFFFFFFF, ($l13 + (__mul32($l17, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l4 + 2296) & 0xFFFFFFFF);
__storeI64($l4 + 2288, 0);
__storeI64($l4 + 2280, 0);
__storeI64($l4 + 2272, 0);
F1139::run(($l4 + 2240) & 0xFFFFFFFF, $l1, ($l4 + 2296) & 0xFFFFFFFF);
__storeI328($l4 + 2239, 1);
$t104 = __loadF64($l4 + 2240);
$l9 = $t104;
$t105 = __loadF64($l4 + 2248);
$l32 = $t105;
$t106 = __loadF64($l4 + 2256);
$l33 = $t106;
$t107 = __loadF64($l4 + 2264);
$l34 = $t107;
F1133::run(($l4 + 2272) & 0xFFFFFFFF, $l1, ($l4 + 5304) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF, $l17, $l24, ($l4 + 5232) & 0xFFFFFFFF, 0, 0, $l9, $l32, $l33, $l34, ($l4 + 2239) & 0xFFFFFFFF);
do {
$t108 = __loadI64($l4 + 5320);
$t109 = ($t108 < 1);
if ($t109) { break 1; }
F61::run(($l4 + 5304) & 0xFFFFFFFF);
} while (false);
do {
$t110 = __loadI64($l4 + 2280);
$l25 = $t110;
$t111 = ($l25 !== 0);
if ($t111) { break 1; }
$t112 = __loadI32($l4 + 2272);
$t113 = __loadI64($l4 + 2288);
F1495::run($t112, 0, $t113);
F918::run(($l4 + 2296) & 0xFFFFFFFF);
$t114 = __loadI64($l4 + 5248);
$t115 = ($t114 < 1);
if ($t115) { break 8; }
F61::run(($l4 + 5232) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t116 = __loadI328U($l4 + 5197);
$t117 = ($t116 === 0);
if ($t117) { break 1; }
do {
$t118 = __loadI64($l4 + 5248);
$t119 = ($t118 < 1);
if ($t119) { break 1; }
F61::run(($l4 + 5232) & 0xFFFFFFFF);
} while (false);
$t120 = __loadF64($l2 + 160);
$l32 = $t120;
F148::run(($l4 + 704) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF, $l32);
F149::run(($l4 + 400) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF);
F150::run(($l4 + 1440) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF, $l32);
$t121 = __loadI32($l4 + 2272);
$l6 = ($t121 + 152) & 0xFFFFFFFF;
$l9 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t122 = ($l25 === 0);
if ($t122) { break 2; }
$l25 = __add64($l25, -1);
$t123 = __loadF64($l6);
$l9 = $l9 + $t123;
$l6 = ($l6 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t124 = __loadF64($l4 + 408);
$l33 = $t124;
$t125 = __loadF64($l4 + 416);
$l35 = $t125;
F197::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 3616) & 0xFFFFFFFF, $l32);
$t126 = __loadF64($l4 + 704);
$l36 = $t126;
$t127 = __loadF64($l4 + 720);
$l37 = $t127;
$t128 = __loadF64($l4 + 400);
$l38 = $t128;
$l39 = ($l36 + $l37) + $l38;
$t129 = __loadF64($l4 + 728);
$l34 = $t129;
$t130 = __loadF64($l4 + 712);
$l40 = $t130;
$t131 = __loadF64($l4 + 424);
$l41 = $t131;
$l42 = ($l34 + $l40) + $l41;
do {
$t132 = __loadI64($l4 + 144);
$t133 = ($t132 !== 1);
if ($t133) { break 1; }
$t134 = __loadI328U($l4 + 5149);
$t135 = __loadI64($l4 + 152);
$t136 = F151::run($t134, \unpack('e', \pack('q', $t135))[1], $l40, $l34, $l33, $l41);
$t137 = F945::run(($l4 + 2296) & 0xFFFFFFFF, $t136, $l32, $l40, $l34, $l33, $l41);
$l9 = $t137;
} while (false);
$l39 = $l39 + $l35;
$l40 = $l42 + $l33;
$t138 = __loadI64($l4 + 2288);
__storeI64($l4 + 1624, $t138);
$t139 = __loadI64($l4 + 2280);
__storeI64($l4 + 1616, $t139);
$t140 = __loadI64($l4 + 2272);
__storeI64($l4 + 1608, $t140);
F1523::run(($l4 + 2200) & 0xFFFFFFFF, $l0, $l1, ($l4 + 1608) & 0xFFFFFFFF, $l41 + $l34, $l38 + $l36, $l9 + (2.0), $l17);
$t141 = __loadI64($l4 + 2200);
__storeI64($l4 + 1368, $t141);
$t142 = __loadI64($l4 + 2208);
__storeI64($l4 + 1376, $t142);
$t143 = __loadI64($l4 + 2216);
__storeI64($l4 + 1384, $t143);
$t144 = __loadF64($l4 + 2224);
$l33 = $t144;
$t145 = __loadF64($l2 + 152);
F197::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 3640) & 0xFFFFFFFF, $t145);
do {
$t146 = __loadI64($l4 + 128);
$t147 = ($t146 !== 1);
if ($t147) { break 1; }
$t148 = __loadI328U($l4 + 5149);
$t149 = __loadI64($l4 + 136);
$t150 = F1056::run($t148, \unpack('e', \pack('q', $t149))[1], $l36, $l37, $l38, $l35);
$l33 = $t150;
} while (false);
$t151 = __loadI64($l4 + 704);
__storeI64($l20, $t151);
$t152 = __loadI64($l4 + 712);
__storeI64($l20 + 8, $t152);
$t153 = __loadI64($l4 + 720);
__storeI64($l20 + 16, $t153);
$t154 = __loadI64($l4 + 728);
__storeI64($l20 + 24, $t154);
$t155 = __loadI64($l4 + 400);
__storeI64($l19, $t155);
$t156 = __loadI64($l4 + 408);
__storeI64($l19 + 8, $t156);
$t157 = __loadI64($l4 + 416);
__storeI64($l19 + 16, $t157);
$t158 = __loadI64($l4 + 424);
__storeI64($l19 + 24, $t158);
$t159 = __loadI64($l4 + 1464);
__storeI64($l4 + 1536, $t159);
$t160 = __loadI64($l4 + 1456);
__storeI64($l4 + 1528, $t160);
$t161 = __loadI64($l4 + 1448);
__storeI64($l4 + 1520, $t161);
$t162 = __loadI64($l4 + 1440);
__storeI64($l4 + 1512, $t162);
$t163 = F1229::run($l0, ($l4 + 1512) & 0xFFFFFFFF);
$l6 = $t163;
__storeI64($l4 + 1616, 0);
__storeI64($l4 + 1608, 0);
__storeI32($l4 + 1696, $l6);
__storeI32($l4 + 1692, $l17);
__storeI32($l4 + 1688, 0);
__storeI64($l4 + 1664, -4167731427214848790);
__storeI32($l4 + 1708, 0);
__storeI64($l4 + 1700, 4294967295);
__storeF64($l4 + 1632, $l39 + $l33);
__storeF64($l4 + 1624, $l40 + $l9);
__storeI64($l4 + 1680, -4167731427214848790);
__storeI64($l4 + 1672, 0);
$t164 = __loadI64($l4 + 1368);
__storeI64($l4 + 1640, $t164);
$t165 = __loadI64($l4 + 1376);
__storeI64($l4 + 1648, $t165);
$t166 = __loadI64($l4 + 1384);
__storeI64($l4 + 1656, $t166);
$t167 = __loadI328U($l4 + 5197);
$t168 = __loadI328U($l4 + 5198);
$t169 = __loadF64($l2 + 128);
$t170 = __loadF64($l2 + 552);
F964::run($l0, ($l4 + 1608) & 0xFFFFFFFF, ($l4 + 1440) & 0xFFFFFFFF, $t167, $t168, $t169, $l32, $l8, (int)((($l14 & 255) !== 0)), $t170, ($l2 + 312) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
F918::run(($l4 + 2296) & 0xFFFFFFFF);
__storeI328($l2 + 639, 1);
__storeI328($l2 + 636, 1);
break 8;
} while (false);
$l23 = 0;
F138::run(($l4 + 104) & 0xFFFFFFFF, 0, 0, 0, 304, __add64((__add64($l5, $l25)), 2), 0, 789259259);
__storeI32($l4 + 2180, 0);
$t171 = __loadI32($l4 + 104);
$l22 = $t171;
__storeI32($l4 + 2176, $l22);
$t172 = __loadI64($l4 + 120);
$l27 = $t172;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t173 = ($l15 === $l12);
if ($t173) { break 2; }
$t174 = ($l5 === $l12);
if ($t174) { break 4; }
__copy($__bloodpdfEngineM, ($l4 + 704) & 0xFFFFFFFF, ($l7 + $l23) & 0xFFFFFFFF, 304);
F1533::run(($l4 + 704) & 0xFFFFFFFF);
do {
$t175 = __ltu64($l12, $l27);
if ($t175) { break 1; }
F68::run(($l4 + 88) & 0xFFFFFFFF, $l22, $l12, $l27, 304, 789259259);
__storeI64($l4 + 2176, 0);
$t176 = __loadI32($l4 + 88);
$l22 = $t176;
__storeI32($l4 + 2176, $l22);
$t177 = __loadI64($l4 + 96);
$l27 = $t177;
} while (false);
__copy($__bloodpdfEngineM, ($l22 + $l23) & 0xFFFFFFFF, ($l4 + 704) & 0xFFFFFFFF, 304);
$l12 = __add64($l12, 1);
$l23 = ($l23 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l4 + 2184, $l12);
__storeI64($l4 + 2192, $l27);
do {
do {
do {
do {
$t178 = __loadF64($l2 + 160);
$l41 = $t178;
$t179 = F248::run(($l4 + 2296) & 0xFFFFFFFF, $l41);
$t180 = (($t179 & 1) === 0);
if ($t180) { break 1; }
F148::run(($l4 + 1608) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF, $l41);
F149::run(($l4 + 400) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF);
F150::run(($l4 + 1440) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF, $l41);
$t181 = __loadI32($l0 + 3240);
$l28 = $t181;
$l23 = ($l28 + 1) & 0xFFFFFFFF;
$t182 = ($l23 === 0);
if ($t182) { break 7; }
__storeI32($l0 + 3240, $l23);
$t183 = __loadI32($l4 + 4144);
$t184 = __loadI64($l4 + 4152);
$t185 = __loadI3216U($l4 + 5124);
$t186 = __loadI328U($l4 + 5161);
$t187 = F158::run($l1, $t183, $t184, $t185, $t186, 100.0);
$l13 = $t187;
$t188 = __loadF64($l4 + 4928);
$t189 = F235::run($l1, $l13, $t188);
$l38 = $t189;
$t190 = __loadF64($l4 + 4928);
$t191 = F236::run($l1, $l13, $t190);
$l35 = $t191;
$t192 = F159::run($l1, $l13, ($l4 + 2296) & 0xFFFFFFFF);
$l41 = $t192;
$t193 = __loadI64($l4 + 4744);
__storeI64($l4 + 2152, $t193);
$t194 = __loadI64($l4 + 4752);
__storeI64($l4 + 2160, $t194);
$t195 = __loadI64($l4 + 4760);
__storeI64($l4 + 2168, $t195);
$t196 = __loadI328U($l4 + 5170);
$l22 = $t196;
$t197 = __loadI328U($l4 + 5167);
$l24 = $t197;
$t198 = __loadF64($l4 + 4952);
$l39 = $t198;
$t199 = __loadF64($l4 + 4944);
$l40 = $t199;
$t200 = __loadI328U($l4 + 5212);
$l10 = $t200;
$t201 = __loadI32($l4 + 5140);
$l19 = $t201;
$t202 = __loadF64($l4 + 4928);
$l42 = $t202;
$t203 = __loadI328U($l4 + 5153);
$l20 = $t203;
$t204 = __loadI328U($l4 + 5174);
$l43 = $t204;
$t205 = __loadI328U($l4 + 5178);
$l44 = $t205;
$t206 = __loadI328U($l4 + 5177);
$l45 = $t206;
$t207 = __loadI328U($l4 + 5166);
$l23 = $t207;
$t208 = __loadF64($l4 + 1624);
$l37 = $t208;
$t209 = __loadF64($l4 + 1632);
$l36 = $t209;
$t210 = __loadF64($l4 + 424);
$l46 = $t210;
$t211 = __loadF64($l4 + 1616);
$l47 = $t211;
$t212 = __loadF64($l4 + 408);
$l48 = $t212;
$t213 = __loadF64($l4 + 1608);
$l49 = $t213;
$t214 = __loadF64($l4 + 400);
$l50 = $t214;
$t215 = __loadF64($l4 + 416);
$l51 = $t215;
$t216 = __loadI64($l4 + 5248);
__storeI64($l18 + 16, $t216);
$t217 = __loadI64($l4 + 5232);
__storeI64($l18, $t217);
$t218 = __loadI64($l4 + 5240);
__storeI64($l18 + 8, $t218);
$l52 = -$l35;
$l49 = $l49 + $l50;
$l35 = $l47 + $l48;
$l36 = $l36 + $l46;
$l37 = $l37 + $l51;
$l26 = ($l4 + 4744) & 0xFFFFFFFF;
$t219 = __loadI328U($l4 + 5213);
$l21 = $t219;
do {
do {
$t220 = __loadI64($l4 + 2000);
$l25 = $t220;
$t221 = ($l25 > 0);
if ($t221) { break 1; }
$t222 = ($l25 !== -5764607523034234880);
if ($t222) { break 2; }
} while (false);
F179::run($l18);
} while (false);
__storeI32($l4 + 2140, $l17);
__storeI32($l4 + 2136, $l28);
__storeF64($l4 + 2080, $l41);
__storeF64($l4 + 2072, $l41);
__storeF64($l4 + 2064, $l52);
__storeF64($l4 + 2056, $l38);
__storeF64($l4 + 2048, $l37);
__storeF64($l4 + 2040, $l49);
$t223 = __loadF64($l4 + 1448);
$l41 = $t223;
__storeF64($l4 + 2032, $l41);
__storeF64($l4 + 2024, $l35);
$t224 = __loadF64($l4 + 1464);
$l38 = $t224;
__storeF64($l4 + 2016, $l38);
__storeF64($l4 + 2008, $l36);
$t225 = __loadI64($l4 + 2152);
__storeI64($l4 + 1912, $t225);
$t226 = __loadI64($l4 + 2160);
__storeI64($l4 + 1920, $t226);
$t227 = __loadI64($l4 + 2168);
__storeI64($l4 + 1928, $t227);
$t228 = __loadI328U($l4 + 5195);
$l17 = $t228;
__storeF64($l4 + 2096, $l32);
__storeF64($l4 + 2088, $l9);
__storeI32($l4 + 2144, $l13);
__storeI328($l4 + 1976, $l23);
$l23 = 0;
__storeI328($l4 + 1975, 0);
__storeI328($l4 + 1974, $l45);
__storeI328($l4 + 1973, $l44);
__storeI328($l4 + 1972, $l43);
__storeI328($l4 + 1971, $l22);
__storeI328($l4 + 1970, $l24);
__storeI328($l4 + 1969, $l10);
__storeI328($l4 + 1968, $l20);
__storeI32($l4 + 1964, $l19);
__storeI32($l4 + 1960, 0);
__storeF64($l4 + 1952, $l39);
__storeF64($l4 + 1944, $l40);
__storeF64($l4 + 1936, $l42);
__storeI328($l4 + 2149, $l21);
__storeI328($l4 + 2148, $l17);
__storeF64($l4 + 2104, $l33);
__storeF64($l4 + 2112, $l34);
__storeI64($l4 + 2128, 0);
__storeI64($l4 + 2120, 0);
__copy($__bloodpdfEngineM, ($l4 + 1608) & 0xFFFFFFFF, ($l4 + 1912) & 0xFFFFFFFF, 240);
F179::run(($l4 + 1680) & 0xFFFFFFFF);
$t229 = F1535::run(($l4 + 1608) & 0xFFFFFFFF);
__storeI32($l4 + 408, $t229);
__storeI328($l4 + 400, 6);
$t230 = __loadI32($l4 + 5140);
__storeI32($l4 + 1492, $t230);
$t231 = __loadI64($l26);
__storeI64($l4 + 1440, $t231);
$t232 = __loadI64($l26 + 8);
__storeI64($l4 + 1448, $t232);
$t233 = __loadI64($l26 + 16);
__storeI64($l4 + 1456, $t233);
$t234 = __loadF64($l4 + 4928);
$l9 = $t234;
$t235 = __loadF64($l4 + 4944);
$l32 = $t235;
$t236 = __loadF64($l4 + 4952);
$l33 = $t236;
$t237 = __loadI328U($l4 + 5153);
$l22 = $t237;
$t238 = __loadI328U($l4 + 5212);
$l24 = $t238;
$t239 = __loadI328U($l4 + 5167);
$l10 = $t239;
$t240 = __loadI328U($l4 + 5170);
$l19 = $t240;
$t241 = __loadI328U($l4 + 5174);
$l20 = $t241;
$t242 = __loadI328U($l4 + 5178);
$l43 = $t242;
$t243 = __loadI328U($l4 + 5177);
$l44 = $t243;
$t244 = __loadI328U($l4 + 5166);
__storeI328($l4 + 1504, $t244);
__storeI328($l4 + 1503, 0);
__storeI328($l4 + 1502, $l44);
__storeI328($l4 + 1501, $l43);
__storeI328($l4 + 1500, $l20);
__storeI328($l4 + 1499, $l19);
__storeI328($l4 + 1498, $l10);
__storeI328($l4 + 1497, $l24);
__storeI328($l4 + 1496, $l22);
__storeI32($l4 + 1488, 0);
__storeF64($l4 + 1480, $l33);
__storeF64($l4 + 1472, $l32);
__storeF64($l4 + 1464, $l9);
F1141::run(($l4 + 2176) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF, ($l4 + 1440) & 0xFFFFFFFF, $l13, 0.0, 0.0, 0.0, 0.0, ($l4 + 5232) & 0xFFFFFFFF);
$t245 = __loadI64($l4 + 2184);
$l30 = $t245;
$l10 = __mul32((($l30 & 0xFFFFFFFF)), 304);
$t246 = __loadI64($l4 + 2192);
$l16 = $t246;
$t247 = __loadI64($l4 + 2288);
$l27 = $t247;
$t248 = __loadI64($l4 + 2280);
$l29 = $t248;
$t249 = __loadI32($l4 + 2272);
$l24 = $t249;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l30, $l25);
$t250 = ($l29 === $l25);
if ($t250) { break 3; }
__copy($__bloodpdfEngineM, ($l4 + 1608) & 0xFFFFFFFF, ($l24 + $l23) & 0xFFFFFFFF, 304);
do {
$t251 = ($l27 !== 0);
if ($t251) { break 1; }
F1533::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
$t252 = __loadI32($l4 + 2176);
$l22 = $t252;
do {
$t253 = __ltu64($l12, $l16);
if ($t253) { break 1; }
F68::run(($l4 + 56) & 0xFFFFFFFF, $l22, $l12, $l16, 304, 789259259);
__storeI64($l4 + 2176, 0);
$t254 = __loadI32($l4 + 56);
$l22 = $t254;
__storeI32($l4 + 2176, $l22);
$t255 = __loadI64($l4 + 64);
$l16 = $t255;
} while (false);
__copy($__bloodpdfEngineM, ((($l22 + $l10) & 0xFFFFFFFF) + $l23) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF, 304);
$l25 = __add64($l25, 1);
$l23 = ($l23 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F918::run(($l4 + 2296) & 0xFFFFFFFF);
do {
$t256 = __loadI64($l4 + 5248);
$t257 = ($t256 < 1);
if ($t257) { break 1; }
F61::run(($l4 + 5232) & 0xFFFFFFFF);
} while (false);
$t258 = __loadI64($l4 + 2288);
$l30 = $t258;
$t259 = __loadI32($l4 + 2272);
$l10 = $t259;
$l24 = $l10;
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __add64($l12, $l29);
$t260 = ($l25 === $l29);
if ($t260) { break 3; }
__copy($__bloodpdfEngineM, ($l4 + 1608) & 0xFFFFFFFF, $l24, 304);
do {
$t261 = ($l30 !== 0);
if ($t261) { break 1; }
F1533::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
do {
$t262 = __ltu64($l16, $l27);
if ($t262) { break 1; }
F68::run(($l4 + 72) & 0xFFFFFFFF, $l22, $l16, $l27, 304, 789259259);
__storeI64($l4 + 2176, 0);
$t263 = __loadI32($l4 + 72);
$l22 = $t263;
__storeI32($l4 + 2176, $l22);
$t264 = __loadI64($l4 + 80);
$l27 = $t264;
} while (false);
__copy($__bloodpdfEngineM, ($l22 + $l23) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF, 304);
$l29 = __add64($l29, 1);
$l24 = ($l24 + 304) & 0xFFFFFFFF;
$l23 = ($l23 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t265 = __loadI64(0 + 437080);
$l25 = $t265;
$l30 = $l25 & 4294967295;
__storeI64(0 + 437080, ((($l30 === 4294967295)) ? 4294967295 : (__add64($l30, 1))) | ($l25 & -4294967296));
__storeI64($l4 + 2192, $l16);
__storeI64($l4 + 2184, $l12);
F1495::run($l24, ($l24) ? ((($l27 === 0)) ? $l29 : 0) : $l29, $l27);
__storeI6432(0 + 437080, $l25);
F61::run($l18);
__storeI328($l4 + 449, $l21);
__storeI328($l4 + 448, $l17);
__storeF64($l4 + 440, $l38);
__storeF64($l4 + 432, $l36);
__storeF64($l4 + 424, $l41);
__storeF64($l4 + 416, $l35);
__storeI32($l4 + 408, $l28);
__storeI328($l4 + 400, 7);
$t266 = __loadI32($l4 + 5140);
__storeI32($l4 + 1420, $t266);
$t267 = __loadI64($l26 + 16);
__storeI64($l4 + 1384, $t267);
$t268 = __loadI64($l26 + 8);
__storeI64($l4 + 1376, $t268);
$t269 = __loadI64($l26);
__storeI64($l4 + 1368, $t269);
$t270 = __loadI328U($l4 + 5153);
$l23 = $t270;
$t271 = __loadI328U($l4 + 5212);
$l22 = $t271;
$t272 = __loadI328U($l4 + 5167);
$l24 = $t272;
$t273 = __loadI328U($l4 + 5170);
$l10 = $t273;
$t274 = __loadF64($l4 + 4952);
$l9 = $t274;
$t275 = __loadF64($l4 + 4944);
$l32 = $t275;
$t276 = __loadF64($l4 + 4928);
__storeF64($l4 + 1392, $t276);
__storeF64($l4 + 1400, $l32);
__storeF64($l4 + 1408, $l9);
__storeI32($l4 + 1416, 0);
__storeI328($l4 + 1431, 0);
__storeI328($l4 + 1427, $l10);
__storeI328($l4 + 1426, $l24);
__storeI328($l4 + 1425, $l22);
__storeI328($l4 + 1424, $l23);
$t277 = __loadI328U($l4 + 5166);
__storeI328($l4 + 1432, $t277);
$t278 = __loadI328U($l4 + 5177);
__storeI328($l4 + 1430, $t278);
$t279 = __loadI328U($l4 + 5178);
__storeI328($l4 + 1429, $t279);
$t280 = __loadI328U($l4 + 5174);
__storeI328($l4 + 1428, $t280);
F918::run(($l4 + 2296) & 0xFFFFFFFF);
F1141::run(($l4 + 2176) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF, ($l4 + 1368) & 0xFFFFFFFF, $l13, 0.0, 0.0, 0.0, 0.0, ($l4 + 5232) & 0xFFFFFFFF);
$t281 = __loadI64($l4 + 5248);
$t282 = ($t281 < 1);
if ($t282) { break 2; }
F61::run(($l4 + 5232) & 0xFFFFFFFF);
break 2;
} while (false);
$t283 = __loadI64(0 + 437080);
$l12 = $t283;
$l29 = $l12 & 4294967295;
__storeI64(0 + 437080, ((($l29 === 4294967295)) ? 4294967295 : (__add64($l29, 1))) | ($l12 & -4294967296));
__storeI64($l4 + 2184, $l16);
__storeI64($l4 + 2192, $l27);
F1495::run($l10, ($l10) ? ((($l30 === 0)) ? $l25 : 0) : $l25, $l30);
__storeI6432(0 + 437080, $l12);
} while (false);
$l6 = ($l7 + $l6) & 0xFFFFFFFF;
$t284 = __loadI64($l4 + 2184);
$l27 = $t284;
$l23 = __mul32((($l27 & 0xFFFFFFFF)), 304);
$t285 = __loadI64($l4 + 2192);
$l29 = $t285;
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l27, $l25);
$t286 = !__ltu64((__add64($l15, $l25)), $l5);
if ($t286) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 400) & 0xFFFFFFFF, $l6, 304);
F1533::run(($l4 + 400) & 0xFFFFFFFF);
$t287 = __loadI32($l4 + 2176);
$l22 = $t287;
do {
$t288 = __ltu64($l12, $l29);
if ($t288) { break 1; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l22, $l12, $l29, 304, 789259259);
__storeI64($l4 + 2176, 0);
$t289 = __loadI32($l4 + 40);
$l22 = $t289;
__storeI32($l4 + 2176, $l22);
$t290 = __loadI64($l4 + 48);
$l29 = $t290;
} while (false);
__copy($__bloodpdfEngineM, ($l22 + $l23) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF, 304);
$l6 = ($l6 + 304) & 0xFFFFFFFF;
$l23 = ($l23 + 304) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
continue 1;
}
} while (false);
$t291 = __loadI32($l4 + 2180);
$l10 = $t291;
$t292 = __loadI32($l4 + 2176);
$l6 = $t292;
F1495::run($l7, $l5, $l11);
$l11 = $l29;
$l5 = $l12;
$l7 = $l6;
break 7;
} while (false);
F41::run(394629629, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(394629629, 362);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(394629629, 397);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = __add64($l15, 1);
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1123697117, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0;
do {
$t293 = __loadI328U($l2 + 653);
$t294 = $t293;
if ($t294) { break 1; }
__storeI328($l2 + 653, 1);
$t295 = __loadI32($l2 + 608);
F582::run(($l4 + 24) & 0xFFFFFFFF, ($l0 + 696) & 0xFFFFFFFF, $t295);
$t296 = __loadI64($l4 + 24);
$l15 = $t296;
} while (false);
__storeI64($l4 + 2312, $l11);
__storeI64($l4 + 2304, $l5);
__storeI32($l4 + 2300, $l10);
__storeI32($l4 + 2296, $l7);
$t297 = __loadF64($l2 + 128);
$t298 = __loadF64($l2 + 552);
$t299 = __loadF64($l2 + 160);
$t300 = __loadF64($l2 + 152);
$l7 = ($l2 + 264) & 0xFFFFFFFF;
F1127::run(($l4 + 368) & 0xFFFFFFFF, $l0, $l1, ($l4 + 2296) & 0xFFFFFFFF, $t297, $t298, $t299, $t300, $l8, (int)((($l14 & 255) !== 0)), $l3, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), ($l2 + 312) & 0xFFFFFFFF, $l7);
$t301 = __loadF64($l4 + 392);
$l8 = $t301;
do {
do {
$t302 = __loadI64($l4 + 376);
$l25 = $t302;
$t303 = ($l25 !== 0);
if ($t303) { break 1; }
$t304 = (((int)(($l8 > (0.0)))) === 0);
if ($t304) { break 2; }
} while (false);
__storeI328($l2 + 639, 1);
__storeI328($l2 + 636, 1);
} while (false);
$t305 = __loadI64($l4 + 384);
$l11 = $t305;
$t306 = __loadI32($l4 + 368);
$l22 = $t306;
$t307 = __loadI64($l2 + 272);
$l29 = $t307;
$l0 = __mul32((($l29 & 0xFFFFFFFF)), 104);
$t308 = __loadI64($l2 + 280);
$l12 = $t308;
$l6 = 0;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t309 = ($l25 === $l15);
if ($t309) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 264) & 0xFFFFFFFF, ($l22 + $l6) & 0xFFFFFFFF, 104);
do {
$t310 = ($l11 !== 0);
if ($t310) { break 1; }
F140::run(($l4 + 264) & 0xFFFFFFFF);
} while (false);
$t311 = __loadI32($l7);
$l23 = $t311;
do {
$l5 = __add64($l29, $l15);
$t312 = __ltu64($l5, $l12);
if ($t312) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l23, $l5, $l12, 104, 2247394235);
$t313 = __loadI32($l4 + 8);
$l23 = $t313;
$t314 = __loadI64($l4 + 16);
$l12 = $t314;
__storeI64($l2 + 264, 0);
__storeI64($l2 + 280, $l12);
__storeI32($l2 + 264, $l23);
} while (false);
__copy($__bloodpdfEngineM, ((($l23 + $l0) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF, 104);
__storeI64($l2 + 272, __add64($l5, 1));
$l15 = __add64($l15, 1);
$l6 = ($l6 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t315 = __loadI64(0 + 437080);
$l15 = $t315;
$l5 = $l15 & 4294967295;
__storeI64(0 + 437080, ((($l5 === 4294967295)) ? 4294967295 : (__add64($l5, 1))) | ($l15 & -4294967296));
F142::run($l22, ($l22) ? ((($l11 === 0)) ? $l25 : 0) : $l25, $l11);
__storeI6432(0 + 437080, $l15);
$t316 = __loadF64($l2 + 552);
__storeF64($l2 + 552, $l8 + $t316);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 5376) & 0xFFFFFFFF;
}
}
