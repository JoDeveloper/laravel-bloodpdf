<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1180 {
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
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l9 = ($__bloodpdfEngineG0 - 2656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
__fill($__bloodpdfEngineM, ($l9 + 808) & 0xFFFFFFFF, 0, 48);
__storeI64($l9 + 216, 0);
__storeI64($l9 + 208, 0);
__storeI64($l9 + 200, 0);
__storeI64($l9 + 192, 0);
do {
$t0 = __loadI64($l1 + 1424);
$l11 = $l3;
$t1 = !__ltu64($l11, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1416);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t3;
} while (false);
do {
do {
do {
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l10, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l12 = ($t6 + (__mul32($l10, 3128))) & 0xFFFFFFFF;
F142::run(($l9 + 2464) & 0xFFFFFFFF, $l12, $l4);
F143::run(($l9 + 2432) & 0xFFFFFFFF, $l12);
F510::run(($l9 + 2400) & 0xFFFFFFFF, $l12, $l4);
$l13 = 0;
$l14 = ($l1 + 1472) & 0xFFFFFFFF;
F1345::run(($l9 + 888) & 0xFFFFFFFF, $l14, $l3, 0);
$t7 = __loadF64($l12 + 2928);
$l15 = $t7;
F511::run(($l9 + 176) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
$t8 = __loadI64($l9 + 184);
$l16 = $t8;
F511::run(($l9 + 160) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l5);
$t9 = __loadF64($l9 + 2384);
$l17 = $t9;
$l18 = (int)(($l17 > (0.001)));
$t10 = __loadI64($l9 + 160);
$l19 = $t10;
$l20 = 0.0;
$t11 = __loadF64($l9 + 168);
$l21 = $t11;
$l22 = 0;
$l23 = 0.0;
do {
$t12 = __loadI64($l9 + 176);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$l22 = 1;
$t14 = __loadI328U((($l12 + 3037) & 0xFFFFFFFF));
$t15 = __loadF64($l9 + 2472);
$t16 = __loadF64($l9 + 2488);
$t17 = __loadF64($l9 + 2440);
$t18 = __loadF64($l9 + 2456);
$t19 = F512::run($t14, \unpack('e', \pack('q', $l16))[1], $t15, $t16, $t17, $t18);
$l23 = $t19;
} while (false);
$l17 = ($l18) ? $l17 : (2.0);
$l18 = (int)(($l15 > (0.001)));
do {
$t20 = ($l19 !== 1);
if ($t20) { break 1; }
$l13 = 1;
$t21 = __loadI328U((($l12 + 3037) & 0xFFFFFFFF));
$t22 = __loadF64($l9 + 2464);
$t23 = __loadF64($l9 + 2480);
$t24 = __loadF64($l9 + 2432);
$t25 = __loadF64($l9 + 2448);
$t26 = F1141::run($t21, $l21, $t22, $t23, $t24, $t25);
$l20 = $t26;
} while (false);
$l17 = ($l18) ? $l15 : $l17;
$l24 = ($l19 & 0xFFFFFFFF);
$t27 = __loadI328U($l9 + 2393);
$l18 = $t27;
do {
$t28 = __loadI328U($l9 + 2392);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$t30 = __loadF64($l9 + 2368);
$l15 = $t30;
$t31 = ($l15 > (0.0));
if ($t31) { break 4; }
} while (false);
$t32 = (($l18 & 1) === 0);
if ($t32) { break 2; }
$t33 = __loadF64($l9 + 2376);
$l15 = $t33;
$t34 = (((int)(($l15 > (0.0)))) === 0);
if ($t34) { break 2; }
$t35 = __loadI328U($l9 + 2394);
$l15 = ($t35) ? ($l17 * $l15) : (225.0);
break 4;
} while (false);
F48::run(1855824993, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 225.0;
$t36 = __loadI328U($l9 + 2394);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$t38 = (((int)(($l4 < (10000000.0)))) === 0);
if ($t38) { break 1; }
$t39 = (((int)(($l4 >= (0.0)))) === 0);
if ($t39) { break 1; }
$t40 = __loadF64($l9 + 2488);
$t41 = __loadF64($l9 + 2472);
$t42 = __loadF64($l9 + 2456);
$t43 = __loadF64($l9 + 2440);
$t44 = __loadF64($l9 + 2424);
$t45 = __loadF64($l9 + 2408);
$t46 = F152::run(0.0, ((((($l4 - $t40) - $t41) - $t42) - $t43) - $t44) - $t45);
$l15 = $t46;
$t47 = (($l18 & 1) === 0);
if ($t47) { break 3; }
break 2;
} while (false);
$t48 = (($l18 & 1) === 0);
if ($t48) { break 2; }
} while (false);
$t49 = __loadF64($l9 + 2376);
$l25 = $t49;
$t50 = (((int)(($l25 > (0.0)))) === 0);
if ($t50) { break 1; }
F1346::run(($l9 + 888) & 0xFFFFFFFF);
break 2;
} while (false);
$t51 = __loadI328U($l9 + 2394);
$l25 = ($t51) ? (__fdiv($l15, $l17)) : (112.5);
F1346::run(($l9 + 888) & 0xFFFFFFFF);
} while (false);
$l18 = ($l9 + 368) & 0xFFFFFFFF;
$l26 = ($l9 + 336) & 0xFFFFFFFF;
F1920::run(($l9 + 144) & 0xFFFFFFFF, $l12, $l7, $l8, $l22, $l23, $l13, $l20, $l24, $l21, $l15, $l25, $l17, $l4, $l5, ($l9 + 2464) & 0xFFFFFFFF, ($l9 + 2432) & 0xFFFFFFFF);
$t52 = __loadF64($l9 + 152);
$l15 = $t52;
$t53 = __loadF64($l9 + 144);
$l20 = $t53;
$t54 = F621::run($l20);
$l5 = $t54;
__storeI64($l9 + 864, 0);
__storeI64($l9 + 856, 0);
$t55 = F621::run($l15);
__storeF64($l9 + 880, $t55);
__storeF64($l9 + 872, $l5);
__fill($__bloodpdfEngineM, ($l9 + 2528) & 0xFFFFFFFF, 0, 128);
$t56 = __loadI32($l12 + 3028);
F1349::run(($l9 + 808) & 0xFFFFFFFF, $l14, $l3, ($l9 + 856) & 0xFFFFFFFF, $l2, $t56, $l1, ($l9 + 2528) & 0xFFFFFFFF, 0);
$l13 = ($l9 + 832) & 0xFFFFFFFF;
$l19 = 0;
do {
$t57 = __loadI64($l9 + 840);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
$t59 = __loadI64($l13);
$l19 = $t59;
__storeI64($l13, 0);
$t60 = __loadI64($l13 + 8);
$l16 = $t60;
__storeI64($l13 + 8, 0);
$t61 = __loadI64($l13 + 16);
$l27 = $t61;
__storeI64($l13 + 16, 0);
__storeI64($l9 + 2544, $l27);
__storeI64($l9 + 2536, $l16);
__storeI64($l9 + 2528, $l19);
F1350::run(($l9 + 680) & 0xFFFFFFFF, $l1, ($l9 + 2528) & 0xFFFFFFFF);
$t62 = __loadI32($l12 + 3028);
F1349::run(($l9 + 2528) & 0xFFFFFFFF, $l14, $l3, ($l9 + 856) & 0xFFFFFFFF, $l2, $t62, $l1, ($l9 + 680) & 0xFFFFFFFF, 0);
$t63 = __loadI32($l9 + 808);
$t64 = __loadI64($l9 + 816);
$t65 = __loadI64($l9 + 824);
F1351::run($t63, $t64, $t65, 0, 0, 0);
__copy($__bloodpdfEngineM, ($l9 + 808) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, 48);
$t66 = __loadI64($l9 + 840);
$l19 = $t66;
} while (false);
$t67 = __loadI32($l9 + 832);
$t68 = __loadI64($l9 + 848);
F1352::run($t67, $l19, $t68);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
$t69 = __loadI32($l9 + 808);
$l22 = $t69;
$t70 = __loadI32($l9 + 812);
$l24 = $t70;
__storeI64($l9 + 808, 0);
$t71 = __loadI64($l9 + 816);
$l28 = $t71;
__storeI64($l9 + 816, 0);
$t72 = __loadI64($l9 + 824);
$l29 = $t72;
__storeI64($l9 + 824, 0);
$t73 = __loadF64($l9 + 2448);
$l25 = $t73;
$t74 = __loadF64($l9 + 2432);
$l5 = $t74;
$t75 = __loadF64($l9 + 2480);
$l21 = $t75;
$t76 = __loadF64($l9 + 2464);
$l17 = $t76;
$t77 = __loadF64($l9 + 2488);
$l8 = $t77;
$t78 = __loadF64($l9 + 2472);
$t79 = __loadF64($l9 + 2456);
$l30 = $t79;
$t80 = __loadF64($l9 + 2440);
$l31 = ((($l20 + $l8) + $t78) + $l30) + $t80;
F1191::run($l12, $l4, $l31, $l7, ($l9 + 2400) & 0xFFFFFFFF);
$t81 = __loadI64($l9 + 2464);
__storeI64($l26, $t81);
$t82 = __loadI64($l9 + 2472);
__storeI64($l26 + 8, $t82);
$t83 = __loadI64($l9 + 2480);
__storeI64($l26 + 16, $t83);
$t84 = __loadI64($l9 + 2488);
__storeI64($l26 + 24, $t84);
$t85 = __loadI64($l9 + 2432);
__storeI64($l18, $t85);
$t86 = __loadI64($l9 + 2440);
__storeI64($l18 + 8, $t86);
$t87 = __loadI64($l9 + 2448);
__storeI64($l18 + 16, $t87);
$t88 = __loadI64($l9 + 2456);
__storeI64($l18 + 24, $t88);
$t89 = __loadI64($l9 + 2424);
__storeI64($l9 + 328, $t89);
$t90 = __loadI64($l9 + 2416);
__storeI64($l9 + 320, $t90);
$t91 = __loadI64($l9 + 2408);
__storeI64($l9 + 312, $t91);
$t92 = __loadI64($l9 + 2400);
__storeI64($l9 + 304, $t92);
$t93 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l9 + 304) & 0xFFFFFFFF);
$l7 = $t93;
__storeI64($l9 + 672, 0);
__storeI64($l9 + 664, 0);
__storeI64($l9 + 656, 0);
F1941::run(($l9 + 2528) & 0xFFFFFFFF, $l14, $l3);
$l4 = $l21 + ($l15 + $l17);
do {
do {
$t94 = __loadI328U($l9 + 2528);
$t95 = ($t94 === 1);
if ($t95) { break 1; }
$l32 = 0.0;
$l21 = 0.75;
$l23 = 0.75;
$l33 = 0.0;
break 2;
} while (false);
$t96 = __loadF64($l9 + 2544);
$l33 = $t96;
$t97 = __loadF64($l9 + 2536);
$l32 = $t97;
$t98 = __loadF64($l9 + 2560);
$l23 = __fdiv($l15, $t98);
$t99 = __loadF64($l9 + 2552);
$l21 = __fdiv($l20, $t99);
} while (false);
$l4 = $l4 + $l5;
$l12 = 4294967295;
do {
$t100 = __loadI64($l1 + 1624);
$l19 = $t100;
$t101 = !__ltu64($l11, $l19);
if ($t101) { break 1; }
$t102 = __loadI32($l1 + 1616);
$t103 = __loadI32((((($t102 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l12 = $t103;
} while (false);
$l25 = $l4 + $l25;
$l34 = $l5 + $l17;
$l8 = $l30 + $l8;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t104 = ($l12 === 4294967295);
if ($t104) { break 2; }
$l11 = $l12;
$t105 = !__ltu64($l11, $l19);
if ($t105) { break 3; }
do {
$t106 = __loadI32($l1 + 1616);
$l13 = __mul32($l12, 28);
$t107 = __loadI328U((((($t106 + $l13) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t108 = ($t107 !== 1);
if ($t108) { break 1; }
F814::run(($l9 + 120) & 0xFFFFFFFF, $l14, $l12);
$t109 = __loadI64($l9 + 136);
$l19 = $t109;
__storeI64($l9 + 296, $l19);
$t110 = __loadI64($l9 + 128);
__storeI64($l9 + 288, $t110);
$t111 = __loadI64($l9 + 120);
__storeI64($l9 + 280, $t111);
$t112 = F302::run(($l9 + 280) & 0xFFFFFFFF, 1248128);
$l18 = $t112;
do {
$t113 = ($l19 < 1);
if ($t113) { break 1; }
F64::run(($l9 + 280) & 0xFFFFFFFF);
} while (false);
$t114 = (($l18 & 1) === 0);
if ($t114) { break 1; }
F2184::run(($l9 + 104) & 0xFFFFFFFF, $l14, $l12, 1243640);
$t115 = __loadF64($l9 + 112);
$l15 = $t115;
$t116 = __loadI64($l9 + 104);
$l16 = $t116;
F2184::run(($l9 + 88) & 0xFFFFFFFF, $l14, $l12, 1243712);
$t117 = __loadF64($l9 + 96);
$l5 = $t117;
$t118 = __loadI64($l9 + 88);
$l27 = $t118;
F2184::run(($l9 + 72) & 0xFFFFFFFF, $l14, $l12, 1246712);
$t119 = __loadF64($l9 + 80);
$l4 = $t119;
$t120 = __loadI64($l9 + 72);
$l19 = $t120;
F2184::run(($l9 + 56) & 0xFFFFFFFF, $l14, $l12, 1240032);
$l17 = $l21 * ((($l19 === 0)) ? (0.0) : $l4);
$t121 = (((int)(($l17 > (0.0)))) === 0);
if ($t121) { break 1; }
$t122 = __loadF64($l9 + 64);
$t123 = __loadI64($l9 + 56);
$l20 = $l23 * ((($t123 === 0)) ? (0.0) : $t122);
$t124 = (((int)(($l20 > (0.0)))) === 0);
if ($t124) { break 1; }
$t125 = __loadI32($l1 + 3608);
$l26 = $t125;
$t126 = ($l26 > 255);
if ($t126) { break 1; }
$t127 = __loadI32($l1 + 3612);
$l18 = $t127;
$l12 = ($l18 + 10) & 0xFFFFFFFF;
$t128 = ($l12 < $l18);
if ($t128) { break 5; }
$t129 = ($l12 > 560);
if ($t129) { break 1; }
$l4 = $l21 * (((($l16 === 0)) ? (0.0) : $l15) - $l32);
$l15 = $l23 * (((($l27 === 0)) ? (0.0) : $l5) - $l33);
__storeI32($l1 + 3612, $l12);
__storeI32($l1 + 3608, ($l26 + 1) & 0xFFFFFFFF);
$l12 = 4294967295;
do {
$t130 = __loadI64($l1 + 1624);
$l19 = $t130;
$t131 = !__ltu64($l11, $l19);
if ($t131) { break 1; }
$t132 = __loadI32($l1 + 1616);
$t133 = __loadI32((((($t132 + $l13) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l12 = $t133;
} while (false);
$l15 = $l15 + $l34;
$l5 = $l4 + $l8;
$l4 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t134 = ($l12 === 4294967295);
if ($t134) { break 2; }
$l16 = $l12;
$t135 = !__ltu64($l16, $l19);
if ($t135) { break 8; }
do {
$t136 = __loadI32($l1 + 1616);
$l18 = __mul32($l12, 28);
$t137 = __loadI328U((((($t136 + $l18) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t138 = ($t137 !== 1);
if ($t138) { break 1; }
__storeI64($l9 + 648, 0);
__storeI64($l9 + 640, 0);
__storeI64($l9 + 632, 0);
F693::run($l1, $l2, $l12, $l17, $l20, $l6, 0, 0.0, ($l9 + 632) & 0xFFFFFFFF);
$t139 = __loadI64($l9 + 648);
$l27 = $t139;
$t140 = __loadI64($l9 + 640);
$l35 = $t140;
$l19 = $l35;
$t141 = __loadI32($l9 + 632);
$l26 = $t141;
$l12 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t142 = ($l19 === 0);
if ($t142) { break 2; }
__copy($__bloodpdfEngineM, ($l9 + 528) & 0xFFFFFFFF, $l12, 104);
$t143 = __loadF64($l9 + 528);
$t144 = __loadF64($l9 + 536);
F113::run($l1, ($l9 + 528) & 0xFFFFFFFF, $l5 - $t143, ($l4 + $l15) - $t144);
$l19 = __add64($l19, -1);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$t145 = __loadF64($l9 + 552);
$l4 = $l4 + $t145;
F114::run(($l9 + 656) & 0xFFFFFFFF, ($l9 + 528) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t146 = __loadI64(0 + 1298136);
$l19 = $t146;
$l36 = $l19 & 4294967295;
__storeI64(0 + 1298136, ((($l36 === 4294967295)) ? 4294967295 : (__add64($l36, 1))) | ($l19 & -4294967296));
F154::run($l26, ($l26) ? ((($l27 === 0)) ? $l35 : 0) : $l35, $l27);
__storeI6432(0 + 1298136, $l19);
$t147 = __loadI64($l1 + 1624);
$l19 = $t147;
} while (false);
$l12 = 4294967295;
$t148 = !__ltu64($l16, $l19);
if ($t148) { continue 1; }
$t149 = __loadI32($l1 + 1616);
$t150 = __loadI32((((($t149 + $l18) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l12 = $t150;
continue 1;
}
} while (false);
$t151 = __loadI32($l1 + 3612);
$l12 = $t151;
$l18 = ($l12 + 4294967286) & 0xFFFFFFFF;
$t152 = ($l18 > $l12);
if ($t152) { break 7; }
__storeI32($l1 + 3612, $l18);
$t153 = __loadI32($l1 + 3608);
$l12 = $t153;
$l18 = ($l12 + 4294967295) & 0xFFFFFFFF;
$t154 = ($l18 > $l12);
if ($t154) { break 8; }
__storeI32($l1 + 3608, $l18);
} while (false);
$l12 = 4294967295;
$t155 = __loadI64($l1 + 1624);
$l19 = $t155;
$t156 = !__ltu64($l11, $l19);
if ($t156) { continue 1; }
$t157 = __loadI32($l1 + 1616);
$t158 = __loadI32((((($t157 + $l13) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l12 = $t158;
continue 1;
}
} while (false);
__storeI64($l9 + 256, 0);
__storeI64($l9 + 248, 0);
__storeF64($l9 + 272, $l25);
__storeF64($l9 + 264, $l31);
F145::run(($l9 + 424) & 0xFFFFFFFF, 13, ($l9 + 248) & 0xFFFFFFFF, $l10, $l7, 0, 0, ($l9 + 656) & 0xFFFFFFFF);
do {
do {
$t159 = ($l28 === 0);
if ($t159) { break 1; }
$t160 = F147::run(($l9 + 424) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l19 = $t160;
$t161 = __loadI64($l1 + 3088);
$l11 = $t161;
$t162 = !__ltu64($l19, $l11);
if ($t162) { break 8; }
$t163 = __loadI32($l1 + 3080);
$l12 = $t163;
do {
$t164 = __loadI64($l1 + 3096);
$t165 = ($t164 !== 0);
if ($t165) { break 1; }
__storeI64($l9 + 2544, 0);
__storeI64($l9 + 2536, $l11);
__storeI32($l9 + 2532, 0);
__storeI32($l9 + 2528, $l12);
F148::run(($l9 + 2528) & 0xFFFFFFFF, $l11, $l11, 3711649987);
$t166 = __loadI32($l9 + 2528);
$l12 = $t166;
$t167 = __loadI64($l9 + 2536);
$l11 = $t167;
$t168 = __loadI64($l9 + 2544);
__storeI64($l1 + 3096, $t168);
__storeI64($l1 + 3088, $l11);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l12);
} while (false);
$l12 = ($l12 + (__mul32((($l19 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l13 = ($l12 + 240) & 0xFFFFFFFF;
$t169 = __loadI32($l13);
$l18 = ($l12 + 248) & 0xFFFFFFFF;
$t170 = __loadI64($l18);
$l26 = ($l12 + 256) & 0xFFFFFFFF;
$t171 = __loadI64($l26);
F352::run($t169, $t170, $t171);
__storeI64($l26, $l29);
__storeI64($l18, $l28);
__storeI32((($l12 + 244) & 0xFFFFFFFF), $l24);
__storeI32($l13, $l22);
break 2;
} while (false);
F352::run($l22, 0, $l29);
} while (false);
F813::run($l1, ($l9 + 424) & 0xFFFFFFFF, $l3, $l6);
do {
$t172 = __loadI32($l9 + 504);
$t173 = ($t172 === 0);
if ($t173) { break 1; }
$l12 = 0;
__fill($__bloodpdfEngineM, ($l9 + 2528) & 0xFFFFFFFF, 0, 128);
__storeI328($l9 + 2527, 0);
F2185::run(($l9 + 32) & 0xFFFFFFFF, $l14, $l3, ($l9 + 2528) & 0xFFFFFFFF, ($l9 + 2527) & 0xFFFFFFFF);
$t174 = __loadI64($l9 + 48);
$l19 = $t174;
__storeI64($l9 + 2512, $l19);
$t175 = __loadI64($l9 + 40);
__storeI64($l9 + 2504, $t175);
$t176 = __loadI64($l9 + 32);
__storeI64($l9 + 2496, $t176);
F319::run(($l9 + 2528) & 0xFFFFFFFF);
F2186::run(($l9 + 192) & 0xFFFFFFFF, $l14, $l3, 1, ($l9 + 2496) & 0xFFFFFFFF);
do {
$t177 = ($l19 < 1);
if ($t177) { break 1; }
F64::run(($l9 + 2496) & 0xFFFFFFFF);
} while (false);
do {
do {
$t178 = __loadI328U($l9 + 192);
$t179 = $t178;
if ($t179) { break 1; }
$l19 = 0;
$l1 = 1097374;
$l11 = 0;
break 2;
} while (false);
$t180 = __loadI64($l9 + 216);
$l11 = $t180;
$t181 = __loadI64($l9 + 208);
$l19 = $t181;
$t182 = __loadI32($l9 + 204);
$l12 = $t182;
$t183 = __loadI32($l9 + 200);
$l1 = $t183;
} while (false);
__storeI64($l9 + 408, $l19);
__storeI32($l9 + 404, $l12);
__storeI32($l9 + 400, $l1);
__storeI64($l9 + 416, $l11);
F65::run(($l9 + 8) & 0xFFFFFFFF, ($l9 + 400) & 0xFFFFFFFF);
$t184 = __loadI64($l9 + 24);
$l19 = $t184;
__storeI64($l9 + 240, $l19);
$t185 = __loadI64($l9 + 16);
$l16 = $t185;
__storeI64($l9 + 232, $l16);
$t186 = __loadI64($l9 + 8);
__storeI64($l9 + 224, $t186);
do {
$t187 = ($l11 < 1);
if ($t187) { break 1; }
F64::run(($l9 + 400) & 0xFFFFFFFF);
} while (false);
$l11 = (($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l16;
do {
$t188 = ($l19 < 1);
if ($t188) { break 1; }
F64::run(($l9 + 224) & 0xFFFFFFFF);
} while (false);
$t189 = ($l11 !== 0);
if ($t189) { break 1; }
$t190 = __loadI328U($l9 + 527);
__storeI328($l9 + 527, $t190 | 2);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l9 + 424) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l9 + 2656) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1855824993, 313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1855824993, 385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1855824993, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1855824993, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1855824993, 501);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1855824993, 539);
throw new \RuntimeException('wasm trap: unreachable');
}
}
