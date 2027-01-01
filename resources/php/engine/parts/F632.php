<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F632 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 12416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
__fill($__bloodpdfEngineM, ($l11 + 3976) & 0xFFFFFFFF, 0, 280);
do {
$t0 = __loadI64($l2 + 264);
$t1 = __loadI32($l1 + 84);
$l13 = $t1;
$t2 = !__ltu64($l13, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l2 + 256);
$t4 = __loadI328U((((($t3 + (__mul32($l13, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l12 = $t4;
} while (false);
$t5 = __loadI32($l1 + 92);
F401::run(($l11 + 5512) & 0xFFFFFFFF, $l7, $l8, $l2, $l3, $l4, $l5, $l12, $t5);
$t6 = __loadI328U($l8 + 277);
$l5 = $t6;
__storeI328($l11 + 12412, $l5);
__storeI328($l11 + 12411, 1);
__copy($__bloodpdfEngineM, ($l11 + 911) & 0xFFFFFFFF, $l6, 2800);
do {
$t7 = __loadI328U($l11 + 5512);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
F430::run(($l11 + 5512) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 5512, 1);
__copy($__bloodpdfEngineM, (($l11 + 5512) & 0xFFFFFFFF) | 1, ($l11 + 904) & 0xFFFFFFFF, 2807);
do {
do {
$t9 = __loadI64($l9 + 8);
$l14 = $t9;
$t10 = ($l14 === 0);
if ($t10) { break 1; }
do {
$t11 = __loadI64($l11 + 12184);
$l15 = $t11;
$l16 = __add64($l15, $l14);
$t12 = __loadI64($l11 + 12192);
$l17 = $t12;
$t13 = !__ltu64($l17, $l16);
if ($t13) { break 1; }
$t14 = __loadI6432U($l11 + 12176);
$l18 = $l17 << (1 & 63);
F78::run($l11, $t14, $l15, $l17, 232, (__ltu64($l18, $l16)) ? $l16 : $l18, 0, 1164100693);
__storeI32($l11 + 12180, 0);
$t15 = __loadI64($l11 + 16);
__storeI64($l11 + 12192, $t15);
$t16 = __loadI64($l11);
__storeI6432($l11 + 12176, $t16);
} while (false);
$l12 = ($l11 + 12176) & 0xFFFFFFFF;
$t17 = __loadI64($l9 + 16);
$l17 = $t17;
$l16 = $l14;
$t18 = __loadI32($l9);
$l6 = $t18;
$l9 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l16 === 0);
if ($t19) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 5288) & 0xFFFFFFFF, $l9, 224);
do {
$t20 = ($l17 !== 0);
if ($t20) { break 1; }
F403::run(($l11 + 5288) & 0xFFFFFFFF);
} while (false);
$t21 = F283::run($l12, 232, 997549367);
$l2 = $t21;
__storeI328($l2, 1);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, 224);
$t22 = __loadI64($l11 + 12184);
__storeI64($l11 + 12184, __add64($t22, 1));
$l16 = __add64($l16, -1);
$l9 = ($l9 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t23 = __loadI64(0 + 1298136);
$l16 = $t23;
$l15 = $l16 & 4294967295;
__storeI64(0 + 1298136, ((($l15 === 4294967295)) ? 4294967295 : (__add64($l15, 1))) | ($l16 & -4294967296));
F328::run($l6, ($l6) ? ((($l17 === 0)) ? $l14 : 0) : $l14, $l17);
__storeI6432(0 + 1298136, $l16);
break 2;
} while (false);
$t24 = __loadI32($l9);
$t25 = __loadI64($l9 + 8);
$t26 = __loadI64($l9 + 16);
F328::run($t24, $t25, $t26);
} while (false);
$t27 = __loadI32($l11 + 12224);
$t28 = __loadI64($l11 + 12232);
$t29 = __loadI64($l11 + 12240);
F329::run($t27, $t28, $t29);
$t30 = __loadI64($l10 + 16);
__storeI64($l11 + 12240, $t30);
$t31 = __loadI64($l10 + 8);
__storeI64($l11 + 12232, $t31);
$t32 = __loadI64($l10);
__storeI64($l11 + 12224, $t32);
F96::run(($l11 + 4416) & 0xFFFFFFFF, $l5);
do {
$t33 = __loadI328U($l8 + 273);
$l9 = $t33;
$t34 = ($l9 === 0);
if ($t34) { break 1; }
__storeI64($l11 + 4352, 0);
__storeI64($l11 + 4344, 0);
__storeI64($l11 + 4336, 0);
__storeI64($l11 + 4364, 0);
__storeI32($l11 + 4360, 1097374);
__storeI64($l11 + 4372, 0);
__storeI32($l11 + 4380, 0);
__storeI64($l11 + 4388, 0);
__storeI32($l11 + 4384, 1097374);
__storeI64($l11 + 4396, 0);
__storeI32($l11 + 4404, 0);
__storeI328($l11 + 4408, $l9);
F101::run(($l11 + 4416) & 0xFFFFFFFF, ($l11 + 4336) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 32) & 0xFFFFFFFF, ($l11 + 4416) & 0xFFFFFFFF, 872);
do {
$t35 = __loadI328U($l11 + 8320);
$t36 = ($t35 !== 1);
if ($t36) { break 1; }
F431::run(($l11 + 8320) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 8320, 1);
__copy($__bloodpdfEngineM, ($l11 + 8321) & 0xFFFFFFFF, ($l11 + 25) & 0xFFFFFFFF, 879);
$l19 = ($l11 + 10504) & 0xFFFFFFFF;
$l20 = ($l11 + 11344) & 0xFFFFFFFF;
$t37 = __loadI32($l11 + 11816);
$t38 = __loadI64($l11 + 11824);
$l16 = $t38;
$t39 = F408::run($l1, $l19, $l20, (($l16 === 0)) ? 1298368 : $t37, $l16);
$l21 = $t39;
$l10 = ($l11 + 1192) & 0xFFFFFFFF;
$l8 = ($l11 + 1160) & 0xFFFFFFFF;
$l6 = ($l11 + 1128) & 0xFFFFFFFF;
$l5 = ($l11 + 1096) & 0xFFFFFFFF;
$l4 = ($l11 + 1064) & 0xFFFFFFFF;
$l3 = ($l11 + 1032) & 0xFFFFFFFF;
$l13 = ($l11 + 1000) & 0xFFFFFFFF;
$l22 = ($l11 + 968) & 0xFFFFFFFF;
$l23 = ((($l11 + 904) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t40 = __loadI64($l7 + 32);
$l14 = $t40;
$l17 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l17 === $l14);
if ($t41) { break 2; }
$l9 = ($l17 & 0xFFFFFFFF);
$l17 = __add64($l17, 1);
do {
$t42 = __loadI32($l7 + 24);
$l2 = ($t42 + (__mul32($l9, 920))) & 0xFFFFFFFF;
$t43 = __loadI64((($l2 + 680) & 0xFFFFFFFF));
$l16 = $t43;
$t44 = __loadI64((($l2 + 672) & 0xFFFFFFFF));
$t45 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t44) !== 0);
if ($t45) { break 1; }
$t46 = __loadI328U($l2 + 901);
$t47 = $t46;
if ($t47) { break 1; }
$t48 = __loadI328U($l2 + 912);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = __loadI328U($l2 + 911);
$t51 = ($t50 !== 1);
if ($t51) { continue 2; }
} while (false);
$t52 = __loadI64($l2 + 352);
__storeI64($l23, $t52);
$t53 = __loadI64($l2 + 360);
__storeI64($l23 + 8, $t53);
$t54 = __loadI64($l2 + 368);
__storeI64($l23 + 16, $t54);
$t55 = __loadI64($l2 + 376);
__storeI64($l23 + 24, $t55);
$t56 = __loadI64($l2 + 384);
__storeI64($l22, $t56);
$t57 = __loadI64($l2 + 392);
__storeI64($l22 + 8, $t57);
$t58 = __loadI64($l2 + 400);
__storeI64($l22 + 16, $t58);
$t59 = __loadI64($l2 + 408);
__storeI64($l22 + 24, $t59);
$t60 = __loadI64($l2 + 344);
__storeI64($l11 + 928, $t60);
$t61 = __loadI64($l2 + 336);
__storeI64($l11 + 920, $t61);
$t62 = __loadI64($l2 + 328);
__storeI64($l11 + 912, $t62);
$t63 = __loadI64($l2 + 320);
__storeI64($l11 + 904, $t63);
$t64 = __loadI64($l2 + 440);
__storeI64($l13 + 24, $t64);
$t65 = __loadI64($l2 + 432);
__storeI64($l13 + 16, $t65);
$t66 = __loadI64($l2 + 424);
__storeI64($l13 + 8, $t66);
$t67 = __loadI64($l2 + 416);
__storeI64($l13, $t67);
$t68 = __loadI64($l2 + 472);
__storeI64($l3 + 24, $t68);
$t69 = __loadI64($l2 + 464);
__storeI64($l3 + 16, $t69);
$t70 = __loadI64($l2 + 456);
__storeI64($l3 + 8, $t70);
$t71 = __loadI64($l2 + 448);
__storeI64($l3, $t71);
$t72 = __loadI64($l2 + 504);
__storeI64($l4 + 24, $t72);
$t73 = __loadI64($l2 + 496);
__storeI64($l4 + 16, $t73);
$t74 = __loadI64($l2 + 488);
__storeI64($l4 + 8, $t74);
$t75 = __loadI64($l2 + 480);
__storeI64($l4, $t75);
$t76 = __loadI64($l2 + 536);
__storeI64($l5 + 24, $t76);
$t77 = __loadI64($l2 + 528);
__storeI64($l5 + 16, $t77);
$t78 = __loadI64($l2 + 520);
__storeI64($l5 + 8, $t78);
$t79 = __loadI64($l2 + 512);
__storeI64($l5, $t79);
$t80 = __loadI64($l2 + 568);
__storeI64($l6 + 24, $t80);
$t81 = __loadI64($l2 + 560);
__storeI64($l6 + 16, $t81);
$t82 = __loadI64($l2 + 552);
__storeI64($l6 + 8, $t82);
$t83 = __loadI64($l2 + 544);
__storeI64($l6, $t83);
$t84 = __loadI64($l2 + 600);
__storeI64($l8 + 24, $t84);
$t85 = __loadI64($l2 + 592);
__storeI64($l8 + 16, $t85);
$t86 = __loadI64($l2 + 584);
__storeI64($l8 + 8, $t86);
$t87 = __loadI64($l2 + 576);
__storeI64($l8, $t87);
$t88 = __loadI64($l2 + 632);
__storeI64($l10 + 24, $t88);
$t89 = __loadI64($l2 + 624);
__storeI64($l10 + 16, $t89);
$t90 = __loadI64($l2 + 616);
__storeI64($l10 + 8, $t90);
$t91 = __loadI64($l2 + 608);
__storeI64($l10, $t91);
$l9 = ($l11 + 904) & 0xFFFFFFFF;
$l16 = 11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __add64($l16, -1);
$t92 = ($l16 === 0);
if ($t92) { break 2; }
$t93 = __loadI328U($l9);
$l12 = $t93;
$l9 = ($l9 + 32) & 0xFFFFFFFF;
$t94 = ($l12 === 0);
if ($t94) { continue 1; }
break 3;
}
} while (false);
$t95 = __loadI328U($l2 + 784);
$t96 = $t95;
if ($t96) { break 1; }
$t97 = __loadI328U($l2 + 800);
$t98 = $t97;
if ($t98) { break 1; }
$t99 = __loadI328U($l2 + 902);
$t100 = ($t99 !== 2);
if ($t100) { break 1; }
$t101 = __loadI328U($l2 + 903);
$t102 = $t101;
if ($t102) { break 1; }
$t103 = __loadI328U($l2 + 905);
$t104 = ($t103 !== 2);
if ($t104) { break 1; }
$t105 = __loadI328U($l2 + 906);
$t106 = $t105;
if ($t106) { break 1; }
$t107 = __loadI328U($l2 + 907);
$t108 = $t107;
if ($t108) { break 1; }
$t109 = __loadI328U($l2 + 908);
$t110 = $t109;
if ($t110) { break 1; }
$t111 = __loadI328U($l2 + 909);
$t112 = ($t111 !== 1);
if ($t112) { continue 2; }
} while (false);
break;
}
__storeI328($l11 + 12404, 0);
break 2;
} while (false);
__storeI328($l11 + 12404, 1);
F405::run(($l11 + 5512) & 0xFFFFFFFF, $l1);
} while (false);
do {
do {
$t113 = __loadI64($l11 + 11480);
$t114 = __loadI32($l1 + 88);
$l9 = $t114;
$t115 = !__ltu64($l9, $t113);
if ($t115) { break 1; }
$t116 = __loadI32($l11 + 11472);
$l9 = ($t116 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t117 = __loadF64($l9 + 64);
$l24 = $t117;
$t118 = __loadF64($l9 + 32);
$l25 = $t118;
$t119 = __loadF64($l9 + 24);
$l26 = $t119;
$t120 = __loadF64($l9);
$l27 = $t120;
$t121 = F406::run(($l11 + 5512) & 0xFFFFFFFF);
$l28 = $t121;
$t122 = F411::run(($l11 + 5512) & 0xFFFFFFFF);
$l27 = (($l27 < ($l28 * (0.5)))) ? $l27 : (0.0);
F412::run(($l11 + 5512) & 0xFFFFFFFF, $l1, 0, $t122 + $l27);
$t123 = __loadI32($l11 + 11816);
$t124 = __loadI64($l11 + 11824);
$l16 = $t124;
F413::run(($l11 + 4304) & 0xFFFFFFFF, $l1, $l20, (($l16 === 0)) ? 1298368 : $t123, $l16);
$t125 = __loadF64($l1);
$l28 = $t125;
$t126 = __loadF64($l11 + 4320);
$l29 = $t126;
$t127 = __loadF64($l11 + 4304);
$l30 = $t127;
$l2 = 1;
do {
$t128 = __loadI32($l11 + 11816);
$t129 = __loadI64($l11 + 11824);
$l16 = $t129;
$t130 = F408::run($l1, $l19, $l20, (($l16 === 0)) ? 1298368 : $t128, $l16);
$t131 = $t130 & 1;
if ($t131) { break 1; }
$t132 = __loadI64($l11 + 10768);
$t133 = __loadI32($l1 + 84);
$l9 = $t133;
$t134 = !__ltu64($l9, $t132);
if ($t134) { break 3; }
$t135 = __loadI32($l11 + 10760);
$t136 = __loadI328U((((($t135 + (__mul32($l9, 3128))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$l2 = $t136;
} while (false);
do {
$t137 = (($l2 & 1) === 0);
if ($t137) { break 1; }
$t138 = (((int)(($l27 > (0.0)))) === 0);
if ($t138) { break 1; }
$t139 = F417::run(($l11 + 5512) & 0xFFFFFFFF);
$t140 = (((int)(($l27 <= $t139))) === 0);
if ($t140) { break 1; }
$t141 = __loadF64($l11 + 12296);
__storeF64($l11 + 12296, $l27 + $t141);
} while (false);
$t142 = __loadI64($l1 + 32);
$l16 = $t142;
__storeI64($l1 + 32, 0);
$t143 = __loadI64($l1 + 40);
$l17 = $t143;
__storeI64($l1 + 40, 0);
$t144 = __loadI64($l1 + 48);
$l14 = $t144;
__storeI64($l1 + 48, 0);
__storeI64($l11 + 4296, 0);
__storeI64($l11 + 4288, 0);
__storeI64($l11 + 4280, 0);
__storeI64($l11 + 4256, $l16);
__storeI64($l11 + 4264, $l17);
__storeI64($l11 + 4272, $l14);
F1082::run(($l11 + 3976) & 0xFFFFFFFF, ($l11 + 5512) & 0xFFFFFFFF, $l1, $l26, 1);
$t145 = __loadI32($l1 + 32);
$t146 = __loadI64($l1 + 40);
$t147 = __loadI64($l1 + 48);
F476::run($t145, $t146, $t147);
__copy($__bloodpdfEngineM, ($l11 + 3712) & 0xFFFFFFFF, ($l11 + 3976) & 0xFFFFFFFF, 260);
$t148 = __loadI328U($l11 + 12404);
$l1 = $t148;
$t149 = __loadI328U($l11 + 4236);
$l12 = $t149;
$t150 = __loadI3216U($l11 + 4237);
$l10 = $t150;
$t151 = __loadI328U($l11 + 4239);
$l8 = $t151;
$t152 = F74::run(($l11 + 4280) & 0xFFFFFFFF, 264, 997549367);
$l9 = $t152;
__copy($__bloodpdfEngineM, $l9, ($l11 + 3712) & 0xFFFFFFFF, 260);
__storeI328($l9 + 263, $l8);
__storeI3216($l9 + 261, $l10);
__storeI328($l9 + 260, $l12);
__copy($__bloodpdfEngineM, $l0, ($l11 + 5512) & 0xFFFFFFFF, 6904);
__storeI328($l0 + 7009, $l21 & 1);
$l9 = $l2 & 1;
__storeI328($l0 + 7008, $l9);
$l24 = $l25 + $l24;
__storeF64($l0 + 6968, $l24);
__storeF64($l0 + 6960, $l27);
__storeF64($l0 + 6952, $l26);
$t153 = __loadI64($l11 + 4280);
__storeI64($l0 + 6904, $t153);
$t154 = __loadI64($l11 + 4288);
__storeI64($l0 + 6912, $t154);
$t155 = __loadI64($l11 + 4296);
__storeI64($l0 + 6920, $t155);
$t156 = __loadI64($l11 + 4256);
__storeI64($l0 + 6928, $t156);
$t157 = __loadI64($l11 + 4264);
__storeI64($l0 + 6936, $t157);
$t158 = __loadI64($l11 + 4272);
__storeI64($l0 + 6944, $t158);
$t159 = __loadF64($l11 + 4312);
__storeF64($l0 + 7000, $t159);
__storeF64($l0 + 6992, $l29);
__storeF64($l0 + 6984, $l30 - $l28);
__storeF64($l0 + 6976, ($l9) ? (($l1 & 1) ? (($l12 & 1) ? (0.0) : $l24) : (0.0)) : (0.0));
$__bloodpdfEngineG0 = ($l11 + 12416) & 0xFFFFFFFF;
return;
} while (false);
F48::run(498774683, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(498774683, 188);
throw new \RuntimeException('wasm trap: unreachable');
}
}
