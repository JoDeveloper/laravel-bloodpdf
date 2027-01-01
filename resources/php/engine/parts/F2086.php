<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2086 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1120) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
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
do {
$t0 = (($l4 & 6) !== 2);
if ($t0) { break 1; }
$l10 = 0;
do {
$t1 = __loadI64($l0 + 1424);
$t2 = __loadI32($l2 + 640);
$l11 = $t2;
$t3 = !__ltu64($l11, $t1);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 1416);
$t5 = __loadI32((($t4 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t5;
} while (false);
$t6 = __loadI64($l0 + 264);
$t7 = !__ltu64($l10, $t6);
if ($t7) { break 2; }
$t8 = __loadF64($l2 + 464);
$t9 = __loadF64($l2 + 472);
$t10 = __loadI328U($l2 + 681);
$t11 = __loadF64($l2 + 576);
$l12 = (($t10) ? ($t8 + $t9) : (0.0)) + $t11;
$t12 = __loadF64($l2 + 112);
$l13 = $t12;
$t13 = __loadF64($l2 + 128);
$l14 = $t13;
$t14 = __loadI32($l0 + 256);
$t15 = __loadI328U((((($t14 + (__mul32($l10, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l6 = $t15;
$t16 = __loadI32($l2 + 288);
$t17 = __loadI64($l2 + 296);
$l15 = $t17;
$t18 = F1124::run((($l15 === 0)) ? 1298368 : $t16, $l15);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 9; }
$l10 = 0;
do {
$t20 = __loadI64($l0 + 1424);
$t21 = !__ltu64($l3, $t20);
if ($t21) { break 1; }
$t22 = __loadI32($l0 + 1416);
$t23 = __loadI32((($t22 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t23;
} while (false);
$t24 = __loadI64($l0 + 264);
$t25 = !__ltu64($l10, $t24);
if ($t25) { break 3; }
$t26 = __loadI32($l0 + 256);
$t27 = __loadI328U((((($t26 + (__mul32($l10, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t28 = F1156::run($t27);
$t29 = $t28 & 1;
if ($t29) { break 9; }
F1497::run(($l9 + 776) & 0xFFFFFFFF, $l0);
$t30 = __loadI64($l0 + 1904);
__storeI64($l9 + 768, $t30);
$t31 = __loadI64($l0 + 1880);
__storeI64($l9 + 760, $t31);
$t32 = __loadI64($l0 + 1856);
__storeI64($l9 + 752, $t32);
$t33 = __loadI64($l0 + 1832);
__storeI64($l9 + 744, $t33);
$t34 = __loadI64($l0 + 1984);
__storeI64($l9 + 736, $t34);
$t35 = __loadI64($l0 + 1976);
__storeI64($l9 + 728, $t35);
$t36 = __loadI64($l0 + 1968);
__storeI64($l9 + 720, $t36);
$t37 = __loadI64($l0 + 3088);
$l16 = $t37;
$l15 = 0;
$l10 = 0;
$l17 = 0;
do {
$t38 = __loadI64($l0 + 3448);
$l18 = $t38;
$t39 = ($l18 === 0);
if ($t39) { break 1; }
F78::run(($l9 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l18, 0, 2890712165);
$t40 = __loadI64($l0 + 3448);
$l15 = $t40;
$t41 = __loadI32($l9 + 24);
$l10 = $t41;
$t42 = __loadI64($l9 + 40);
$l17 = $t42;
} while (false);
$l19 = ($l2 + 288) & 0xFFFFFFFF;
$l5 = ($l0 + 3440) & 0xFFFFFFFF;
$l20 = ($l0 + 3080) & 0xFFFFFFFF;
$l21 = ($l0 + 1752) & 0xFFFFFFFF;
__storeI64($l9 + 712, $l17);
__storeI64($l9 + 704, 0);
__storeI32($l9 + 700, 0);
__storeI32($l9 + 696, $l10);
$l10 = 208;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = ($l15 === 0);
if ($t43) { break 2; }
$t44 = __loadI32($l5);
$t45 = __loadI32((($t44 + $l10) & 0xFFFFFFFF));
$l11 = $t45;
$t46 = F74::run(($l9 + 696) & 0xFFFFFFFF, 4, 2890712165);
__storeI32($t46, $l11);
$l15 = __add64($l15, -1);
$l10 = ($l10 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t47 = __loadI64($l19 + 16);
__storeI64($l9 + 688, $t47);
$t48 = __loadI64($l19 + 8);
__storeI64($l9 + 680, $t48);
$t49 = __loadI64($l19);
__storeI64($l9 + 672, $t49);
F2334::run(($l9 + 672) & 0xFFFFFFFF);
$t50 = __loadI64($l2 + 328);
$l17 = $t50;
__storeI64($l9 + 664, $l17);
$t51 = __loadI64($l2 + 320);
$l15 = $t51;
__storeI64($l9 + 656, $l15);
$t52 = __loadI64($l2 + 312);
$l18 = $t52;
__storeI64($l9 + 648, $l18);
do {
$t53 = ($l17 === 0);
if ($t53) { break 1; }
do {
$t54 = ($l15 !== 0);
if ($t54) { break 1; }
__storeI64($l9 + 664, 0);
__storeI64($l9 + 656, 0);
__storeI64($l9 + 648, 0);
break 2;
} while (false);
F2335::run($l9, (($l18 & 0xFFFFFFFF)), $l15, $l15, 40, 8, 1);
__storeI32($l9 + 652, 0);
$t55 = __loadI64($l9 + 16);
__storeI64($l9 + 664, $t55);
$t56 = __loadI64($l9 + 8);
__storeI64($l9 + 656, $t56);
$t57 = __loadI64($l9);
__storeI6432($l9 + 648, $t57);
} while (false);
__storeI64($l9 + 640, 0);
__storeI64($l9 + 632, 0);
__storeI64($l9 + 624, 0);
$t58 = __loadF64($l2 + 160);
$t59 = __loadF64($l2 + 152);
$l22 = $t59;
$t60 = __loadI328U($l2 + 192);
F1145::run(($l9 + 592) & 0xFFFFFFFF, $l0, $l1, ($l9 + 672) & 0xFFFFFFFF, $l14, $l12, $t58, $l22, ($t60) ? $l22 : (-1.0), $l6, $l7, 0, 0, ($l9 + 648) & 0xFFFFFFFF, ($l9 + 624) & 0xFFFFFFFF);
$t61 = __loadI32($l9 + 624);
$t62 = __loadI64($l9 + 632);
$t63 = __loadI64($l9 + 640);
F154::run($t61, $t62, $t63);
do {
$t64 = __loadI64($l9 + 664);
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$t66 = __loadI6432U($l9 + 648);
F85::run($t66);
} while (false);
$t67 = __loadF64($l9 + 616);
$l22 = $t67;
$t68 = __loadI32($l9 + 592);
$t69 = __loadI64($l9 + 600);
$t70 = __loadI64($l9 + 608);
F2336::run($t68, $t69, $t70);
F956::run($l0, ($l9 + 776) & 0xFFFFFFFF);
$t71 = __loadI64($l9 + 800);
F172::run(($l0 + 3176) & 0xFFFFFFFF, $t71);
$t72 = __loadI64($l9 + 808);
F172::run(($l0 + 3200) & 0xFFFFFFFF, $t72);
$t73 = __loadI64($l9 + 816);
F475::run(($l0 + 3152) & 0xFFFFFFFF, $t73);
$t74 = __loadI64($l9 + 824);
F470::run($l5, $t74);
$t75 = __loadI64($l9 + 832);
$l15 = $t75;
$t76 = __loadI32($l9 + 776);
$t77 = __loadI64($l9 + 784);
$t78 = __loadI64($l9 + 792);
F1498::run($t76, $t77, $t78);
F1090::run(($l0 + 3464) & 0xFFFFFFFF, $l15);
$l10 = 208;
$t79 = __loadI64($l9 + 704);
$l17 = $t79;
$t80 = __loadI32($l9 + 696);
$l1 = $t80;
$l2 = $l1;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t81 = ($l17 === $l15);
if ($t81) { break 1; }
$t82 = __loadI64($l0 + 3448);
$l18 = $t82;
$t83 = __ltu64($l15, $l18);
if ($t83) { break 2; }
F48::run(1445356082, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t84 = __loadI64($l9 + 712);
$t85 = ($t84 === 0);
if ($t85) { break 1; }
F85::run($l1);
} while (false);
F461::run($l20, $l16);
F460::run($l21, ($l9 + 720) & 0xFFFFFFFF);
$l12 = $l12 + $l22;
break 11;
} while (false);
$t86 = __loadI32($l0 + 3440);
$l11 = $t86;
$t87 = __loadI32($l2);
$l5 = $t87;
do {
$t88 = __loadI64($l0 + 3456);
$t89 = ($t88 !== 0);
if ($t89) { break 1; }
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, $l18);
__storeI32($l9 + 868, 0);
__storeI32($l9 + 864, $l11);
F130::run(($l9 + 864) & 0xFFFFFFFF, $l18, $l18, 2890712165);
$t90 = __loadI32($l9 + 864);
$l11 = $t90;
$t91 = __loadI64($l9 + 872);
$l18 = $t91;
$t92 = __loadI64($l9 + 880);
__storeI64($l0 + 3456, $t92);
__storeI64($l0 + 3448, $l18);
__storeI32($l0 + 3444, 0);
__storeI32($l0 + 3440, $l11);
} while (false);
__storeI32((($l11 + $l10) & 0xFFFFFFFF), $l5);
$l15 = __add64($l15, 1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = 0;
do {
$t93 = __loadI64($l0 + 1424);
$t94 = !__ltu64($l3, $t93);
if ($t94) { break 1; }
$t95 = __loadI32($l0 + 1416);
$t96 = __loadI32((($t95 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t96;
} while (false);
$t97 = __loadI64($l0 + 264);
$t98 = !__ltu64($l10, $t97);
if ($t98) { break 3; }
do {
$t99 = __loadI32($l0 + 256);
$l11 = ($t99 + (__mul32($l10, 3128))) & 0xFFFFFFFF;
$t100 = __loadI64((($l11 + 2592) & 0xFFFFFFFF));
$l15 = $t100;
$t101 = __loadI64((($l11 + 2584) & 0xFFFFFFFF));
$t102 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t101) === 0);
if ($t102) { break 1; }
$t103 = __loadI328U($l0 + 3669);
$t104 = $t103 & 1;
if ($t104) { break 1; }
$t105 = F1317::run($l0, $l1, $l3, $l10, $l8);
$l11 = $t105;
__storeI64($l9 + 232, 0);
__storeI64($l9 + 240, 0);
__storeI64($l9 + 88, 0);
__storeI64($l9 + 96, 0);
__storeI64($l9 + 104, 0);
$t106 = __loadF64($l2 + 128);
__storeF64($l9 + 216, $t106);
$t107 = __loadF64($l2 + 464);
$t108 = __loadF64($l2 + 472);
$t109 = __loadI328U($l2 + 681);
$t110 = __loadF64($l2 + 576);
__storeF64($l9 + 224, (($t109) ? ($t107 + $t108) : (0.0)) + $t110);
$t111 = __loadI32($l0 + 304);
F145::run(($l9 + 352) & 0xFFFFFFFF, 0, ($l9 + 216) & 0xFFFFFFFF, $t111, 0, 0, 0, ($l9 + 88) & 0xFFFFFFFF);
$t112 = F147::run(($l9 + 352) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l15 = $t112;
$t113 = __loadI64($l0 + 3088);
$l17 = $t113;
$t114 = !__ltu64($l15, $l17);
if ($t114) { break 5; }
$t115 = __loadI32($l0 + 3080);
$l10 = $t115;
do {
$t116 = __loadI64($l0 + 3096);
$t117 = ($t116 !== 0);
if ($t117) { break 1; }
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, $l17);
__storeI32($l9 + 868, 0);
__storeI32($l9 + 864, $l10);
F148::run(($l9 + 864) & 0xFFFFFFFF, $l17, $l17, 2890712165);
$t118 = __loadI32($l9 + 864);
$l10 = $t118;
$t119 = __loadI64($l9 + 872);
$l17 = $t119;
$t120 = __loadI64($l9 + 880);
__storeI64($l0 + 3096, $t120);
__storeI64($l0 + 3088, $l17);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l10);
} while (false);
__storeI32((((($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF), $l11);
F114::run(($l2 + 264) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t121 = __loadI328U((($l11 + 3115) & 0xFFFFFFFF));
$t122 = ($t121 !== 1);
if ($t122) { break 1; }
$t123 = __loadI328U($l0 + 3668);
$t124 = $t123 & 1;
if ($t124) { break 1; }
$l11 = 1;
do {
$t125 = __loadI32($l2 + 288);
$t126 = __loadI64($l2 + 296);
$l15 = $t126;
$t127 = F1124::run((($l15 === 0)) ? 1298368 : $t125, $l15);
$t128 = (($t127 & 1) === 0);
if ($t128) { break 1; }
$t129 = __loadF64($l2 + 160);
F1316::run($l0, $l1, ($l2 + 288) & 0xFFFFFFFF, $l3, $l10, $l7, $t129, $l8, ($l2 + 700) & 0xFFFFFFFF);
break 12;
} while (false);
$t130 = F1900::run($l0, $l1, $l3, $l10, $l7, $l8);
$l10 = $t130;
__storeI64($l9 + 200, 0);
__storeI64($l9 + 208, 0);
__storeI64($l9 + 64, 0);
__storeI64($l9 + 72, 0);
__storeI64($l9 + 80, 0);
$t131 = __loadF64($l2 + 128);
__storeF64($l9 + 184, $t131);
$t132 = __loadF64($l2 + 464);
$t133 = __loadF64($l2 + 472);
$t134 = __loadI328U($l2 + 681);
$t135 = __loadF64($l2 + 576);
__storeF64($l9 + 192, (($t134) ? ($t132 + $t133) : (0.0)) + $t135);
$t136 = __loadI32($l0 + 304);
F145::run(($l9 + 248) & 0xFFFFFFFF, 0, ($l9 + 184) & 0xFFFFFFFF, $t136, 0, 0, 0, ($l9 + 64) & 0xFFFFFFFF);
$t137 = F147::run(($l9 + 248) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l15 = $t137;
F75::run(($l9 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, 2890712165);
$t138 = __loadI64($l9 + 56);
$l17 = $t138;
$t139 = __loadI32($l9 + 48);
$l11 = $t139;
__storeI32($l11, $l10);
$t140 = __loadI64($l0 + 3088);
$l18 = $t140;
$t141 = !__ltu64($l15, $l18);
if ($t141) { break 6; }
$t142 = __loadI32($l0 + 3080);
$l10 = $t142;
do {
$t143 = __loadI64($l0 + 3096);
$t144 = ($t143 !== 0);
if ($t144) { break 1; }
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, $l18);
__storeI32($l9 + 868, 0);
__storeI32($l9 + 864, $l10);
F148::run(($l9 + 864) & 0xFFFFFFFF, $l18, $l18, 2890712165);
$t145 = __loadI32($l9 + 864);
$l10 = $t145;
$t146 = __loadI64($l9 + 872);
$l18 = $t146;
$t147 = __loadI64($l9 + 880);
__storeI64($l0 + 3096, $t147);
__storeI64($l0 + 3088, $l18);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l10);
} while (false);
do {
$l0 = ($l10 + (__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l10 = ($l0 + 544) & 0xFFFFFFFF;
$t148 = __loadI64($l10);
$t149 = ($t148 === 0);
if ($t149) { break 1; }
$t150 = __loadI6432U((($l0 + 528) & 0xFFFFFFFF));
F85::run($t150);
} while (false);
__storeI64($l10, $l17);
__storeI64((($l0 + 536) & 0xFFFFFFFF), 1);
__storeI32((($l0 + 532) & 0xFFFFFFFF), 0);
__storeI32((($l0 + 528) & 0xFFFFFFFF), $l11);
F114::run(($l2 + 264) & 0xFFFFFFFF, ($l9 + 248) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t151 = $l5 & 255;
if ($t151) { break 1; }
$l11 = 0;
break 11;
} while (false);
$l10 = ($l2 + 288) & 0xFFFFFFFF;
do {
$t152 = __loadI32($l2 + 288);
$t153 = __loadI64($l2 + 296);
$l15 = $t153;
$t154 = F1124::run((($l15 === 0)) ? 1298368 : $t152, $l15);
$t155 = (($t154 & 1) === 0);
if ($t155) { break 1; }
$t156 = __loadI64($l0 + 264);
$t157 = !__ltu64($l7, $t156);
if ($t157) { break 7; }
$t158 = __loadI32($l0 + 256);
$l0 = ($t158 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t159 = __loadI32($l0 + 1952);
$t160 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t161 = __loadI3216U($l0 + 3012);
$t162 = __loadI328U($l0 + 3049);
$t163 = F1126::run($l1, $t159, $t160, $t161, $t162, 100.0);
$l11 = $t163;
$l2 = ($l9 + 880) & 0xFFFFFFFF;
$t164 = __loadI64($l8 + 16);
__storeI64($l2 + 16, $t164);
$t165 = __loadI64($l8 + 8);
__storeI64($l2 + 8, $t165);
$t166 = __loadI64($l8);
__storeI64($l2, $t166);
do {
do {
$t167 = __loadI64($l9 + 896);
$l15 = $t167;
$t168 = ($l15 > 0);
if ($t168) { break 1; }
$t169 = ($l15 !== -5764607523034234880);
if ($t169) { break 2; }
} while (false);
F73::run($l2);
} while (false);
__storeI64($l9 + 916, 0);
__storeI32($l9 + 912, 1097374);
__storeI32($l9 + 904, 4294967295);
__storeI328($l9 + 877, $l6);
__storeI328($l9 + 876, $l5);
__storeI32($l9 + 872, $l3);
__storeI328($l9 + 864, 9);
__storeI64($l9 + 924, 0);
__storeI32($l9 + 932, 0);
F1159::run(($l9 + 112) & 0xFFFFFFFF, $l0);
F1144::run($l10, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF, $l11, 0.0, 0.0, 0.0, 0.0, $l8);
break 10;
} while (false);
F1125::run($l10);
$t170 = __loadI64($l0 + 264);
$t171 = !__ltu64($l7, $t170);
if ($t171) { break 7; }
$t172 = __loadI32($l0 + 256);
$t173 = __loadI328U((((($t172 + (__mul32($l7, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l10 = $t173;
$t174 = __loadF64($l2 + 128);
$l13 = $t174;
$t175 = __loadF64($l2 + 576);
$l22 = $t175;
$t176 = __loadI328U($l2 + 681);
$l11 = $t176;
$t177 = __loadF64($l2 + 472);
$l23 = $t177;
$t178 = __loadF64($l2 + 464);
$l24 = $t178;
$t179 = __loadI328U($l2 + 192);
$l4 = $t179;
$t180 = __loadF64($l2 + 160);
$l14 = $t180;
$t181 = __loadF64($l2 + 152);
$l12 = $t181;
__fill($__bloodpdfEngineM, ($l9 + 968) & 0xFFFFFFFF, 0, 152);
F1254::run(($l9 + 968) & 0xFFFFFFFF, $l0, $l1, $l3, $l14, $l12, $l8);
__copy($__bloodpdfEngineM, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 968) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l9 + 968) & 0xFFFFFFFF, 0, 104);
F909::run($l0, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 1072) & 0xFFFFFFFF, $l5, $l6, $l13, $l14, ($l4) ? $l12 : (-1.0), $l10, $l22 + (($l11) ? ($l24 + $l23) : (0.0)), ($l2 + 312) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
break 9;
} while (false);
F48::run(1445356082, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1445356082, 482);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ($l6) ? ($l14 + $l13) : $l14;
$l10 = ($l9 + 496) & 0xFFFFFFFF;
$t182 = __loadI64($l8 + 16);
__storeI64($l10 + 16, $t182);
$t183 = __loadI64($l8);
__storeI64($l10, $t183);
$t184 = __loadI64($l8 + 8);
__storeI64($l10 + 8, $t184);
__storeI328($l9 + 456, 0);
$l13 = ($l6) ? (1.0) : (0.0);
do {
do {
$t185 = __loadI64($l9 + 512);
$l15 = $t185;
$t186 = ($l15 > 0);
if ($t186) { break 1; }
$t187 = ($l15 !== -5764607523034234880);
if ($t187) { break 2; }
} while (false);
F73::run($l10);
} while (false);
__storeI32($l9 + 576, $l3);
__storeI64($l9 + 524, 0);
__storeI32($l9 + 520, 1097374);
__storeI64($l9 + 532, 0);
__storeI32($l9 + 540, 0);
__storeI3216($l9 + 588, 256);
__storeF64($l9 + 552, $l12);
__storeF64($l9 + 544, $l14);
__storeI64($l9 + 580, 0);
__storeI64($l9 + 568, 0);
__storeF64($l9 + 560, $l13);
do {
$t188 = (($l4 & 255) !== 3);
if ($t188) { break 1; }
F488::run(($l0 + 3200) & 0xFFFFFFFF, ($l9 + 456) & 0xFFFFFFFF);
break 2;
} while (false);
F488::run(($l0 + 3176) & 0xFFFFFFFF, ($l9 + 456) & 0xFFFFFFFF);
} while (false);
$l11 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l9 + 1120) & 0xFFFFFFFF;
return $l11;
}
}
