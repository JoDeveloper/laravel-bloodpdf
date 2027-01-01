<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2083 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l12 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
do {
$t0 = __loadI64($l0 + 1424);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 1416);
$t3 = __loadI32((($t2 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t3;
} while (false);
__storeI64($l12 + 248, 0);
__storeI64($l12 + 240, 0);
__storeI64($l12 + 232, 0);
do {
$t4 = __loadI64($l3 + 168);
$l14 = $t4;
$t5 = __ltu64($l14, 2);
if ($t5) { break 1; }
$t6 = __loadI64($l10 + 8);
$l15 = $t6;
$t7 = ($l15 === 0);
if ($t7) { break 1; }
$t8 = __loadF64((($l3 + 48) & 0xFFFFFFFF));
$l16 = $t8;
$t9 = __loadF64((($l3 + 16) & 0xFFFFFFFF));
$l17 = $t9;
$t10 = __loadF64($l3 + 32);
$l18 = $t10;
$t11 = __loadF64($l3);
$l19 = $t11;
$t12 = __loadF64($l3 + 184);
$l20 = $t12;
$t13 = __loadF64($l3 + 176);
$l21 = $t13;
$t14 = __loadF64($l3 + 136);
$l6 = $t14;
$t15 = __loadF64($l3 + 128);
$l22 = $t15;
$t16 = __loadI64($l0 + 264);
$l23 = $t16;
$t17 = __loadI32($l0 + 256);
$l24 = $t17;
$l25 = $l15;
$t18 = __loadI32($l10);
$l26 = $t18;
$l27 = $l26;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l25 === 0);
if ($t19) { break 2; }
$t20 = __loadI32((($l27 + 84) & 0xFFFFFFFF));
$l28 = $t20;
$t21 = !__ltu64($l28, $l23);
if ($t21) { break 4; }
do {
do {
$t22 = __loadI328U((((($l24 + (__mul32($l28, 3128))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t23 = $t22;
if ($t23) { break 1; }
$t24 = F2093::run($l27, $l24, $l23, 0);
$t25 = $t24 & 1;
if ($t25) { break 2; }
} while (false);
$l25 = __add64($l25, -1);
$l27 = ($l27 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeI64($l12 + 616, 0);
__storeI64($l12 + 608, 0);
__storeI64($l12 + 600, 0);
$t26 = __loadI64($l10);
$l25 = $t26;
__storeI64($l10, 0);
$t27 = __loadI64($l10 + 8);
$l15 = $t27;
__storeI64($l10 + 8, 0);
$t28 = __loadI64($l10 + 16);
$l29 = $t28;
__storeI64($l10 + 16, 0);
__storeI64($l12 + 304, $l29);
__storeI64($l12 + 296, $l15);
__storeI64($l12 + 288, $l25);
F2094::run($l24, $l23, ($l12 + 288) & 0xFFFFFFFF, ($l12 + 600) & 0xFFFFFFFF, 0);
$t29 = __loadI32($l10);
$t30 = __loadI64($l10 + 8);
$t31 = __loadI64($l10 + 16);
F154::run($t29, $t30, $t31);
$t32 = __loadI64($l12 + 616);
__storeI64($l10 + 16, $t32);
$t33 = __loadI64($l12 + 608);
$l15 = $t33;
__storeI64($l10 + 8, $l15);
$t34 = __loadI64($l12 + 600);
$l25 = $t34;
__storeI64($l10, $l25);
$l26 = ($l25 & 0xFFFFFFFF);
break 2;
} while (false);
$t35 = __loadI32($l0 + 256);
$l24 = $t35;
$t36 = __loadI64($l0 + 264);
$l23 = $t36;
} while (false);
$l27 = ($l26 + 84) & 0xFFFFFFFF;
$l30 = ($l23 & 0xFFFFFFFF);
$l25 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = __add64($l25, 1);
$t37 = ($l15 === $l25);
if ($t37) { break 5; }
$t38 = __loadI32($l27);
$l28 = $t38;
$t39 = ($l28 >= $l30);
if ($t39) { break 3; }
$l27 = ($l27 + 104) & 0xFFFFFFFF;
$t40 = __loadI328U((((($l24 + (__mul32($l28, 3128))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t41 = ($t40 === 0);
if ($t41) { continue 1; }
break;
}
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
$t42 = __loadI64($l10 + 16);
$l23 = $t42;
__storeI64($l10 + 16, 0);
$l29 = 0;
$l27 = 0;
$l25 = 0;
do {
$t43 = ($l15 === 0);
if ($t43) { break 1; }
F78::run(($l12 + 56) & 0xFFFFFFFF, 0, 0, 0, 104, $l15, 0, 680815549);
$t44 = __loadI32($l12 + 56);
$l27 = $t44;
$t45 = __loadI64($l12 + 72);
$l25 = $t45;
$l29 = $l15;
} while (false);
__storeI64($l12 + 568, $l25);
__storeI64($l12 + 560, 0);
__storeI32($l12 + 556, 0);
__storeI32($l12 + 552, $l27);
__storeI64($l12 + 528, 0);
__storeI64($l12 + 536, 0);
__storeI64($l12 + 544, 0);
$l30 = ($l0 + 2000) & 0xFFFFFFFF;
$l25 = 0;
$l28 = 1;
$l31 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = ($l26 + (__mul32((($l25 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l15 === $l25);
if ($t46) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 320) & 0xFFFFFFFF, $l27, 104);
do {
$t47 = ($l23 !== 0);
if ($t47) { break 1; }
F332::run(($l12 + 320) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 424) & 0xFFFFFFFF, ($l12 + 320) & 0xFFFFFFFF, 104);
$t48 = __loadI64($l0 + 264);
$t49 = __loadI32($l12 + 508);
$l24 = $t49;
$t50 = !__ltu64($l24, $t48);
if ($t50) { break 6; }
$l25 = __add64($l25, 1);
do {
$t51 = __loadI32($l0 + 256);
$t52 = __loadI328U((((($t51 + (__mul32($l24, 3128))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t53 = ($t52 === 1);
if ($t53) { break 1; }
$l27 = ($l27 + 104) & 0xFFFFFFFF;
F114::run(($l12 + 528) & 0xFFFFFFFF, ($l12 + 320) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
do {
do {
$t54 = __loadI64($l12 + 536);
$l32 = $t54;
$t55 = (((int)(($l32 === 0))) === 0);
if ($t55) { break 1; }
$l33 = $l31;
break 2;
} while (false);
$t56 = __loadI32($l12 + 528);
$t57 = __loadI32((((($t56 + (__mul32((($l32 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF));
F111::run(($l12 + 256) & 0xFFFFFFFF, $t57, $l30);
$t58 = __loadI64($l12 + 528);
$l32 = $t58;
__storeI64($l12 + 528, 0);
$t59 = __loadI64($l12 + 536);
$l34 = $t59;
__storeI64($l12 + 536, 0);
$t60 = __loadI64($l12 + 544);
$l35 = $t60;
__storeI64($l12 + 544, 0);
$t61 = __loadF64($l12 + 272);
$l33 = $t61;
__storeI64($l12 + 272, $l35);
__storeI64($l12 + 264, $l34);
__storeI64($l12 + 256, $l32);
$l6 = ($l28 & 1) ? $l6 : ((($l31 > (0.0))) ? ($l31 + $l6) : $l6);
$t62 = F1649::run($l0, ($l12 + 256) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l6, $l14, $l21, $l20, $l28, 1, ($l12 + 552) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$t63 = F152::run(0.0, $l33);
$t64 = F152::run(0.0, $t62 - $t63);
$l6 = $l6 + $t64;
$l28 = 0;
} while (false);
$t65 = __loadI32($l12 + 512);
F111::run(($l12 + 288) & 0xFFFFFFFF, $t65, $l30);
$t66 = __loadF64($l12 + 288);
$l31 = $t66;
do {
do {
$t67 = (($l28 & 1) === 0);
if ($t67) { break 1; }
$t68 = F152::run(0.0, $l31);
$l31 = $t68;
break 2;
} while (false);
$t69 = F416::run($l33, $l31);
$l31 = $t69;
} while (false);
$t70 = __loadF64($l12 + 312);
$t71 = __loadF64($l12 + 424);
$l6 = $l6 + $l31;
$t72 = __loadF64($l12 + 432);
F113::run($l0, ($l12 + 424) & 0xFFFFFFFF, ($l22 + $t70) - $t71, $l6 - $t72);
$t73 = __loadF64($l12 + 448);
$l6 = $l6 + $t73;
$t74 = __loadF64($l12 + 304);
$l31 = $t74;
F114::run(($l12 + 552) & 0xFFFFFFFF, ($l12 + 424) & 0xFFFFFFFF);
$l28 = 0;
continue 2;
} while (false);
break;
}
$t75 = __loadI64(0 + 1298392);
$l25 = $t75;
$l15 = $l25 & 4294967295;
__storeI64(0 + 1298392, ((($l15 === 4294967295)) ? 4294967295 : (__add64($l15, 1))) | ($l25 & -4294967296));
F154::run($l26, ($l26) ? ((($l23 === 0)) ? $l29 : 0) : $l29, $l23);
__storeI6432(0 + 1298392, $l25);
do {
do {
$t76 = __loadI64($l12 + 536);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
$l6 = ($l28 & 1) ? $l6 : ((($l31 > (0.0))) ? ($l31 + $l6) : $l6);
$t78 = F1649::run($l0, ($l12 + 528) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l6, $l14, $l21, $l20, $l28, 1, ($l12 + 552) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$l6 = $l6 + $t78;
break 2;
} while (false);
$t79 = __loadI32($l12 + 528);
$t80 = __loadI64($l12 + 544);
F154::run($t79, 0, $t80);
$t81 = (((int)(($l31 > (0.0)))) === 0);
if ($t81) { break 1; }
$l6 = $l31 + $l6;
} while (false);
$t82 = __loadI32($l10);
$t83 = __loadI64($l10 + 8);
$t84 = __loadI64($l10 + 16);
F154::run($t82, $t83, $t84);
$t85 = __loadI64($l12 + 568);
__storeI64($l10 + 16, $t85);
$t86 = __loadI64($l12 + 560);
__storeI64($l10 + 8, $t86);
$t87 = __loadI64($l12 + 552);
__storeI64($l10, $t87);
break 5;
} while (false);
F48::run(340407774, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(340407774, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(340407774, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t88 = __loadI64($l10);
$l15 = $t88;
__storeI64($l10, 0);
$t89 = __loadI64($l10 + 8);
$l25 = $t89;
__storeI64($l10 + 8, 0);
$t90 = __loadI64($l10 + 16);
$l23 = $t90;
__storeI64($l10 + 16, 0);
__storeI64($l12 + 304, $l23);
__storeI64($l12 + 296, $l25);
__storeI64($l12 + 288, $l15);
$l27 = 0;
$l15 = 0;
do {
$t91 = ($l25 === 0);
if ($t91) { break 1; }
F78::run(($l12 + 32) & 0xFFFFFFFF, 0, 0, 0, 104, $l25, 0, 680815549);
$t92 = __loadI32($l12 + 32);
$l27 = $t92;
$t93 = __loadI64($l12 + 48);
$l15 = $t93;
} while (false);
__storeI64($l12 + 592, $l15);
__storeI64($l12 + 584, 0);
__storeI32($l12 + 580, 0);
__storeI32($l12 + 576, $l27);
$t94 = F1649::run($l0, ($l12 + 288) & 0xFFFFFFFF, $l13, $l19, $l17, $l18, $l16, $l5, $l22, $l6, $l14, $l21, $l20, 1, 0, ($l12 + 576) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$l31 = $t94;
$t95 = __loadI32($l10);
$t96 = __loadI64($l10 + 8);
$t97 = __loadI64($l10 + 16);
F154::run($t95, $t96, $t97);
$t98 = __loadI64($l12 + 592);
__storeI64($l10 + 16, $t98);
$t99 = __loadI64($l12 + 584);
__storeI64($l10 + 8, $t99);
$t100 = __loadI64($l12 + 576);
__storeI64($l10, $t100);
$l6 = $l6 + $l31;
} while (false);
$t101 = __loadF64($l3 + 136);
$t102 = F152::run(0.0, $l6 - $t101);
$l6 = $t102;
do {
do {
do {
$t103 = __loadI64($l0 + 264);
$t104 = !__ltu64($l13, $t103);
if ($t104) { break 1; }
$t105 = __loadI32($l0 + 256);
$l24 = ($t105 + (__mul32($l13, 3128))) & 0xFFFFFFFF;
$t106 = __loadI328U((($l24 + 3035) & 0xFFFFFFFF));
$l27 = $t106;
do {
do {
$t107 = __loadI328U($l3 + 96);
$t108 = ($t107 !== 1);
if ($t108) { break 1; }
$t109 = __loadF64($l3 + 104);
$t110 = __loadF64($l3 + 144);
$t111 = F152::run(0.0, $t109 - $t110);
$l5 = $t111;
break 2;
} while (false);
$t112 = __loadF64($l3 + 112);
$t113 = F902::run((int)((($l27 & 255) === 14)), $l24, $l6, $t112, $l5, $l3, ($l3 + 32) & 0xFFFFFFFF);
$l5 = $t113;
} while (false);
do {
do {
do {
do {
do {
$t114 = (($l27 & 255) !== 14);
if ($t114) { break 1; }
$t115 = ($l5 > $l6);
if ($t115) { break 2; }
} while (false);
$t116 = F486::run(($l0 + 1472) & 0xFFFFFFFF, $l2, 1228752);
$l27 = $t116;
$t117 = (((int)(($l5 > ($l6 + (0.01))))) === 0);
if ($t117) { break 4; }
$t118 = (($l27 & 1) === 0);
if ($t118) { break 4; }
$l6 = $l5 - $l6;
$t119 = __loadI64($l10 + 8);
$l25 = $t119;
$t120 = (((int)(($l25 === 0))) === 0);
if ($t120) { break 2; }
$l27 = 1298624;
break 3;
} while (false);
$l6 = $l5 - $l6;
do {
do {
$t121 = __loadI328U($l24 + 3058);
$t122 = ($t121 + 4294967293) & 0xFFFFFFFF;
if ($t122 === 0) { break 1; } elseif ($t122 === 1) { break 2; } else { break 5; }
} while (false);
$l6 = $l6 * (0.5);
} while (false);
$t123 = (((int)(($l6 > (0.0)))) === 0);
if ($t123) { break 3; }
do {
do {
$t124 = __loadI64($l10 + 8);
$l25 = $t124;
$t125 = (((int)(($l25 === 0))) === 0);
if ($t125) { break 1; }
$l27 = 1298624;
break 2;
} while (false);
$t126 = __loadI32($l10);
$l27 = $t126;
$t127 = __loadI64($l10 + 16);
$t128 = ($t127 !== 0);
if ($t128) { break 1; }
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, $l25);
__storeI32($l12 + 292, 0);
__storeI32($l12 + 288, $l27);
F477::run(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$t129 = __loadI32($l12 + 288);
$l27 = $t129;
$t130 = __loadI64($l12 + 296);
$l15 = $t130;
$t131 = __loadI64($l12 + 304);
__storeI64($l10 + 16, $t131);
__storeI64($l10 + 8, $l15);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l27);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t132 = ($l25 === 0);
if ($t132) { break 4; }
F113::run($l0, $l27, 0.0, $l6);
$l25 = __add64($l25, -1);
$l27 = ($l27 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t133 = __loadI32($l10);
$l27 = $t133;
$t134 = __loadI64($l10 + 16);
$t135 = ($t134 !== 0);
if ($t135) { break 1; }
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, $l25);
__storeI32($l12 + 292, 0);
__storeI32($l12 + 288, $l27);
F477::run(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$t136 = __loadI32($l12 + 288);
$l27 = $t136;
$t137 = __loadI64($l12 + 296);
$l15 = $t137;
$t138 = __loadI64($l12 + 304);
__storeI64($l10 + 16, $t138);
__storeI64($l10 + 8, $l15);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l27);
} while (false);
$l6 = $l6 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t139 = ($l25 === 0);
if ($t139) { break 2; }
F113::run($l0, $l27, 0.0, $l6);
$l25 = __add64($l25, -1);
$l27 = ($l27 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t140 = __loadI64($l10);
__storeI64($l12 + 80, $t140);
$t141 = __loadI64($l10 + 8);
__storeI64($l12 + 88, $t141);
$t142 = __loadI64($l10 + 16);
__storeI64($l12 + 96, $t142);
$t143 = __loadF64($l3 + 120);
$t144 = __loadF64($l3 + 144);
$t145 = __loadI328U($l3 + 193);
F1737::run(($l12 + 128) & 0xFFFFFFFF, $l0, $l1, 0, $l2, $l13, $l3, ($l3 + 32) & 0xFFFFFFFF, $l4, $t143, $l5 + $t144, $t145, $l7, $l8, $l9, ($l12 + 80) & 0xFFFFFFFF);
do {
do {
do {
$t146 = __ltu64($l14, 2);
if ($t146) { break 1; }
$l24 = ($l0 + 3080) & 0xFFFFFFFF;
$t147 = F147::run(($l12 + 128) & 0xFFFFFFFF, $l24);
$l15 = $t147;
$t148 = __loadI64($l0 + 3088);
$l25 = $t148;
$t149 = !__ltu64($l15, $l25);
if ($t149) { break 5; }
$l10 = ($l14 & 0xFFFFFFFF);
$t150 = __loadI32($l0 + 3080);
$l28 = $t150;
$l23 = 0;
do {
$t151 = __loadI64($l0 + 3096);
$t152 = ($t151 !== 0);
if ($t152) { break 1; }
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, $l25);
__storeI32($l12 + 292, 0);
__storeI32($l12 + 288, $l28);
F148::run(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$t153 = __loadI32($l12 + 288);
$l28 = $t153;
$t154 = __loadI64($l12 + 296);
$l25 = $t154;
$t155 = __loadI64($l12 + 304);
__storeI64($l0 + 3096, $t155);
__storeI64($l0 + 3088, $l25);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l28);
} while (false);
$l30 = ($l15 & 0xFFFFFFFF);
$l27 = __mul32($l30, 696);
__storeI32((((($l28 + $l27) & 0xFFFFFFFF) + 660) & 0xFFFFFFFF), $l10);
$t156 = __loadI32($l24);
$t157 = __loadF64($l3 + 176);
__storeF64((((($t156 + $l27) & 0xFFFFFFFF) + 560) & 0xFFFFFFFF), $t157);
$t158 = __loadI32($l24);
$t159 = __loadF64($l3 + 184);
__storeF64((((($t158 + $l27) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF), $t159);
$l27 = 0;
do {
$t160 = __loadI64($l12 + 240);
$l25 = $t160;
$t161 = ($l25 === 0);
if ($t161) { break 1; }
F78::run(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l25, 0, 3353133041);
$t162 = __loadI32($l12 + 8);
$l27 = $t162;
$t163 = __loadI64($l12 + 24);
$l23 = $t163;
} while (false);
__storeI64($l12 + 120, $l23);
__storeI64($l12 + 112, 0);
__storeI32($l12 + 108, 0);
__storeI32($l12 + 104, $l27);
$t164 = __loadI32($l12 + 232);
$l27 = $t164;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t165 = ($l25 === 0);
if ($t165) { break 3; }
$t166 = __loadF64($l27);
F895::run(($l12 + 104) & 0xFFFFFFFF, $t166);
$l25 = __add64($l25, -1);
$l27 = ($l27 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t167 = __loadI64($l12 + 248);
$t168 = ($t167 === 0);
if ($t168) { break 2; }
$t169 = __loadI6432U($l12 + 232);
F85::run($t169);
break 2;
} while (false);
$t170 = __loadI64($l0 + 3088);
$l25 = $t170;
$t171 = !__ltu64($l15, $l25);
if ($t171) { break 4; }
$t172 = __loadI32($l0 + 3080);
$l27 = $t172;
do {
$t173 = __loadI64($l0 + 3096);
$t174 = ($t173 !== 0);
if ($t174) { break 1; }
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, $l25);
__storeI32($l12 + 292, 0);
__storeI32($l12 + 288, $l27);
F148::run(($l12 + 288) & 0xFFFFFFFF, $l25, $l25, 3353133041);
$t175 = __loadI32($l12 + 288);
$l27 = $t175;
$t176 = __loadI64($l12 + 296);
$l25 = $t176;
$t177 = __loadI64($l12 + 304);
__storeI64($l0 + 3096, $t177);
__storeI64($l0 + 3088, $l25);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l27);
} while (false);
$l0 = __mul32($l30, 696);
$l3 = ($l27 + $l0) & 0xFFFFFFFF;
$l27 = ($l3 + 456) & 0xFFFFFFFF;
do {
$t178 = __loadI64((($l3 + 472) & 0xFFFFFFFF));
$t179 = ($t178 === 0);
if ($t179) { break 1; }
$t180 = __loadI6432U($l27);
F85::run($t180);
} while (false);
$t181 = __loadI64($l12 + 120);
__storeI64($l27 + 16, $t181);
$t182 = __loadI64($l12 + 112);
__storeI64($l27 + 8, $t182);
$t183 = __loadI64($l12 + 104);
__storeI64($l27, $t183);
$t184 = __loadI32($l24);
$l0 = ($t184 + $l0) & 0xFFFFFFFF;
$l27 = ($l0 + 480) & 0xFFFFFFFF;
do {
$t185 = __loadI64((($l0 + 496) & 0xFFFFFFFF));
$t186 = ($t185 === 0);
if ($t186) { break 1; }
$t187 = __loadI6432U($l27);
F85::run($t187);
} while (false);
$t188 = __loadI64($l12 + 248);
__storeI64($l27 + 16, $t188);
$t189 = __loadI64($l12 + 240);
__storeI64($l27 + 8, $t189);
$t190 = __loadI64($l12 + 232);
__storeI64($l27, $t190);
} while (false);
F114::run($l11, ($l12 + 128) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l12 + 624) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1676566520, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1676566520, 175);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1676566520, 211);
throw new \RuntimeException('wasm trap: unreachable');
}
}
