<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F633 {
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
$l11 = ($__bloodpdfEngineG0 - 10688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
__fill($__bloodpdfEngineM, ($l11 + 3104) & 0xFFFFFFFF, 0, 280);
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
F401::run(($l11 + 4640) & 0xFFFFFFFF, $l7, $l8, $l2, $l3, $l4, $l5, $l12, $t5);
$t6 = __loadI328U($l8 + 277);
$l5 = $t6;
__storeI328($l11 + 10684, $l5);
__storeI328($l11 + 10683, 1);
__copy($__bloodpdfEngineM, ($l11 + 39) & 0xFFFFFFFF, $l6, 2800);
do {
$t7 = __loadI328U($l11 + 4640);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
F430::run(($l11 + 4640) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 4640, 1);
__copy($__bloodpdfEngineM, (($l11 + 4640) & 0xFFFFFFFF) | 1, ($l11 + 32) & 0xFFFFFFFF, 2807);
do {
do {
$t9 = __loadI64($l9 + 8);
$l14 = $t9;
$t10 = ($l14 === 0);
if ($t10) { break 1; }
do {
$t11 = __loadI64($l11 + 10456);
$l15 = $t11;
$l16 = __add64($l15, $l14);
$t12 = __loadI64($l11 + 10464);
$l17 = $t12;
$t13 = !__ltu64($l17, $l16);
if ($t13) { break 1; }
$t14 = __loadI6432U($l11 + 10448);
$l18 = $l17 << (1 & 63);
F78::run(($l11 + 8) & 0xFFFFFFFF, $t14, $l15, $l17, 232, (__ltu64($l18, $l16)) ? $l16 : $l18, 0, 1164100693);
__storeI32($l11 + 10452, 0);
$t15 = __loadI64($l11 + 24);
__storeI64($l11 + 10464, $t15);
$t16 = __loadI64($l11 + 8);
__storeI6432($l11 + 10448, $t16);
} while (false);
$l12 = ($l11 + 10448) & 0xFFFFFFFF;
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
__copy($__bloodpdfEngineM, ($l11 + 4416) & 0xFFFFFFFF, $l9, 224);
do {
$t20 = ($l17 !== 0);
if ($t20) { break 1; }
F403::run(($l11 + 4416) & 0xFFFFFFFF);
} while (false);
$t21 = F283::run($l12, 232, 997549367);
$l2 = $t21;
__storeI328($l2, 1);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l11 + 4416) & 0xFFFFFFFF, 224);
$t22 = __loadI64($l11 + 10456);
__storeI64($l11 + 10456, __add64($t22, 1));
$l16 = __add64($l16, -1);
$l9 = ($l9 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t23 = __loadI64(0 + 1298392);
$l16 = $t23;
$l15 = $l16 & 4294967295;
__storeI64(0 + 1298392, ((($l15 === 4294967295)) ? 4294967295 : (__add64($l15, 1))) | ($l16 & -4294967296));
F328::run($l6, ($l6) ? ((($l17 === 0)) ? $l14 : 0) : $l14, $l17);
__storeI6432(0 + 1298392, $l16);
break 2;
} while (false);
$t24 = __loadI32($l9);
$t25 = __loadI64($l9 + 8);
$t26 = __loadI64($l9 + 16);
F328::run($t24, $t25, $t26);
} while (false);
$t27 = __loadI32($l11 + 10496);
$t28 = __loadI64($l11 + 10504);
$t29 = __loadI64($l11 + 10512);
F329::run($t27, $t28, $t29);
$t30 = __loadI64($l10 + 16);
__storeI64($l11 + 10512, $t30);
$t31 = __loadI64($l10 + 8);
__storeI64($l11 + 10504, $t31);
$t32 = __loadI64($l10);
__storeI64($l11 + 10496, $t32);
F96::run(($l11 + 3544) & 0xFFFFFFFF, $l5);
do {
$t33 = __loadI328U($l8 + 273);
$l9 = $t33;
$t34 = ($l9 === 0);
if ($t34) { break 1; }
__storeI64($l11 + 3480, 0);
__storeI64($l11 + 3472, 0);
__storeI64($l11 + 3464, 0);
__storeI64($l11 + 3492, 0);
__storeI32($l11 + 3488, 1097345);
__storeI64($l11 + 3500, 0);
__storeI32($l11 + 3508, 0);
__storeI64($l11 + 3516, 0);
__storeI32($l11 + 3512, 1097345);
__storeI64($l11 + 3524, 0);
__storeI32($l11 + 3532, 0);
__storeI328($l11 + 3536, $l9);
F101::run(($l11 + 3544) & 0xFFFFFFFF, ($l11 + 3464) & 0xFFFFFFFF);
} while (false);
$t35 = F74::run(($l11 + 10304) & 0xFFFFFFFF, 872, 997549367);
__copy($__bloodpdfEngineM, $t35, ($l11 + 3544) & 0xFFFFFFFF, 872);
$l19 = ($l11 + 8752) & 0xFFFFFFFF;
$l20 = ($l11 + 9592) & 0xFFFFFFFF;
$t36 = __loadI32($l11 + 10064);
$t37 = __loadI64($l11 + 10072);
$l16 = $t37;
$t38 = F408::run($l1, $l19, $l20, (($l16 === 0)) ? 1298624 : $t36, $l16);
$l21 = $t38;
$l10 = ($l11 + 320) & 0xFFFFFFFF;
$l8 = ($l11 + 288) & 0xFFFFFFFF;
$l6 = ($l11 + 256) & 0xFFFFFFFF;
$l5 = ($l11 + 224) & 0xFFFFFFFF;
$l4 = ($l11 + 192) & 0xFFFFFFFF;
$l3 = ($l11 + 160) & 0xFFFFFFFF;
$l13 = ($l11 + 128) & 0xFFFFFFFF;
$l22 = ($l11 + 96) & 0xFFFFFFFF;
$l23 = ((($l11 + 32) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t39 = __loadI64($l7 + 32);
$l14 = $t39;
$l17 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l17 === $l14);
if ($t40) { break 2; }
$l9 = ($l17 & 0xFFFFFFFF);
$l17 = __add64($l17, 1);
do {
$t41 = __loadI32($l7 + 24);
$l2 = ($t41 + (__mul32($l9, 920))) & 0xFFFFFFFF;
$t42 = __loadI64((($l2 + 680) & 0xFFFFFFFF));
$l16 = $t42;
$t43 = __loadI64((($l2 + 672) & 0xFFFFFFFF));
$t44 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t43) !== 0);
if ($t44) { break 1; }
$t45 = __loadI328U($l2 + 901);
$t46 = $t45;
if ($t46) { break 1; }
$t47 = __loadI328U($l2 + 912);
$t48 = $t47;
if ($t48) { break 1; }
$t49 = __loadI328U($l2 + 911);
$t50 = ($t49 !== 1);
if ($t50) { continue 2; }
} while (false);
$t51 = __loadI64($l2 + 352);
__storeI64($l23, $t51);
$t52 = __loadI64($l2 + 360);
__storeI64($l23 + 8, $t52);
$t53 = __loadI64($l2 + 368);
__storeI64($l23 + 16, $t53);
$t54 = __loadI64($l2 + 376);
__storeI64($l23 + 24, $t54);
$t55 = __loadI64($l2 + 384);
__storeI64($l22, $t55);
$t56 = __loadI64($l2 + 392);
__storeI64($l22 + 8, $t56);
$t57 = __loadI64($l2 + 400);
__storeI64($l22 + 16, $t57);
$t58 = __loadI64($l2 + 408);
__storeI64($l22 + 24, $t58);
$t59 = __loadI64($l2 + 344);
__storeI64($l11 + 56, $t59);
$t60 = __loadI64($l2 + 336);
__storeI64($l11 + 48, $t60);
$t61 = __loadI64($l2 + 328);
__storeI64($l11 + 40, $t61);
$t62 = __loadI64($l2 + 320);
__storeI64($l11 + 32, $t62);
$t63 = __loadI64($l2 + 440);
__storeI64($l13 + 24, $t63);
$t64 = __loadI64($l2 + 432);
__storeI64($l13 + 16, $t64);
$t65 = __loadI64($l2 + 424);
__storeI64($l13 + 8, $t65);
$t66 = __loadI64($l2 + 416);
__storeI64($l13, $t66);
$t67 = __loadI64($l2 + 472);
__storeI64($l3 + 24, $t67);
$t68 = __loadI64($l2 + 464);
__storeI64($l3 + 16, $t68);
$t69 = __loadI64($l2 + 456);
__storeI64($l3 + 8, $t69);
$t70 = __loadI64($l2 + 448);
__storeI64($l3, $t70);
$t71 = __loadI64($l2 + 504);
__storeI64($l4 + 24, $t71);
$t72 = __loadI64($l2 + 496);
__storeI64($l4 + 16, $t72);
$t73 = __loadI64($l2 + 488);
__storeI64($l4 + 8, $t73);
$t74 = __loadI64($l2 + 480);
__storeI64($l4, $t74);
$t75 = __loadI64($l2 + 536);
__storeI64($l5 + 24, $t75);
$t76 = __loadI64($l2 + 528);
__storeI64($l5 + 16, $t76);
$t77 = __loadI64($l2 + 520);
__storeI64($l5 + 8, $t77);
$t78 = __loadI64($l2 + 512);
__storeI64($l5, $t78);
$t79 = __loadI64($l2 + 568);
__storeI64($l6 + 24, $t79);
$t80 = __loadI64($l2 + 560);
__storeI64($l6 + 16, $t80);
$t81 = __loadI64($l2 + 552);
__storeI64($l6 + 8, $t81);
$t82 = __loadI64($l2 + 544);
__storeI64($l6, $t82);
$t83 = __loadI64($l2 + 600);
__storeI64($l8 + 24, $t83);
$t84 = __loadI64($l2 + 592);
__storeI64($l8 + 16, $t84);
$t85 = __loadI64($l2 + 584);
__storeI64($l8 + 8, $t85);
$t86 = __loadI64($l2 + 576);
__storeI64($l8, $t86);
$t87 = __loadI64($l2 + 632);
__storeI64($l10 + 24, $t87);
$t88 = __loadI64($l2 + 624);
__storeI64($l10 + 16, $t88);
$t89 = __loadI64($l2 + 616);
__storeI64($l10 + 8, $t89);
$t90 = __loadI64($l2 + 608);
__storeI64($l10, $t90);
$l9 = ($l11 + 32) & 0xFFFFFFFF;
$l16 = 11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __add64($l16, -1);
$t91 = ($l16 === 0);
if ($t91) { break 2; }
$t92 = __loadI328U($l9);
$l12 = $t92;
$l9 = ($l9 + 32) & 0xFFFFFFFF;
$t93 = ($l12 === 0);
if ($t93) { continue 1; }
break 3;
}
} while (false);
$t94 = __loadI328U($l2 + 784);
$t95 = $t94;
if ($t95) { break 1; }
$t96 = __loadI328U($l2 + 800);
$t97 = $t96;
if ($t97) { break 1; }
$t98 = __loadI328U($l2 + 902);
$t99 = ($t98 !== 2);
if ($t99) { break 1; }
$t100 = __loadI328U($l2 + 903);
$t101 = $t100;
if ($t101) { break 1; }
$t102 = __loadI328U($l2 + 905);
$t103 = ($t102 !== 2);
if ($t103) { break 1; }
$t104 = __loadI328U($l2 + 906);
$t105 = $t104;
if ($t105) { break 1; }
$t106 = __loadI328U($l2 + 907);
$t107 = $t106;
if ($t107) { break 1; }
$t108 = __loadI328U($l2 + 908);
$t109 = $t108;
if ($t109) { break 1; }
$t110 = __loadI328U($l2 + 909);
$t111 = ($t110 !== 1);
if ($t111) { continue 2; }
} while (false);
break;
}
__storeI328($l11 + 10676, 0);
break 2;
} while (false);
__storeI328($l11 + 10676, 1);
F405::run(($l11 + 4640) & 0xFFFFFFFF, $l1);
} while (false);
do {
do {
$t112 = __loadI64($l11 + 9728);
$t113 = __loadI32($l1 + 88);
$l9 = $t113;
$t114 = !__ltu64($l9, $t112);
if ($t114) { break 1; }
$t115 = __loadI32($l11 + 9720);
$l9 = ($t115 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t116 = __loadF64($l9 + 64);
$l24 = $t116;
$t117 = __loadF64($l9 + 32);
$l25 = $t117;
$t118 = __loadF64($l9 + 24);
$l26 = $t118;
$t119 = __loadF64($l9);
$l27 = $t119;
$t120 = F406::run(($l11 + 4640) & 0xFFFFFFFF);
$l28 = $t120;
$t121 = F411::run(($l11 + 4640) & 0xFFFFFFFF);
$l27 = (($l27 < ($l28 * (0.5)))) ? $l27 : (0.0);
F412::run(($l11 + 4640) & 0xFFFFFFFF, $l1, 0, $t121 + $l27);
$t122 = __loadI32($l11 + 10064);
$t123 = __loadI64($l11 + 10072);
$l16 = $t123;
$l9 = (($l16 === 0)) ? 1298624 : $t122;
F413::run(($l11 + 3432) & 0xFFFFFFFF, $l1, $l20, $l9, $l16);
$t124 = __loadF64($l1);
$l28 = $t124;
$t125 = __loadF64($l11 + 3448);
$l29 = $t125;
$t126 = __loadF64($l11 + 3432);
$l30 = $t126;
$l2 = 1;
do {
$t127 = F408::run($l1, $l19, $l20, $l9, $l16);
$t128 = $t127 & 1;
if ($t128) { break 1; }
$t129 = __loadI64($l11 + 9016);
$t130 = __loadI32($l1 + 84);
$l9 = $t130;
$t131 = !__ltu64($l9, $t129);
if ($t131) { break 3; }
$t132 = __loadI32($l11 + 9008);
$t133 = __loadI328U((((($t132 + (__mul32($l9, 3128))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$l2 = $t133;
} while (false);
do {
$t134 = (($l2 & 1) === 0);
if ($t134) { break 1; }
$t135 = (((int)(($l27 > (0.0)))) === 0);
if ($t135) { break 1; }
$t136 = F417::run(($l11 + 4640) & 0xFFFFFFFF);
$t137 = (((int)(($l27 <= $t136))) === 0);
if ($t137) { break 1; }
$t138 = __loadF64($l11 + 10568);
__storeF64($l11 + 10568, $l27 + $t138);
} while (false);
$t139 = __loadI64($l1 + 32);
$l16 = $t139;
__storeI64($l1 + 32, 0);
$t140 = __loadI64($l1 + 40);
$l17 = $t140;
__storeI64($l1 + 40, 0);
$t141 = __loadI64($l1 + 48);
$l14 = $t141;
__storeI64($l1 + 48, 0);
__storeI64($l11 + 3424, 0);
__storeI64($l11 + 3416, 0);
__storeI64($l11 + 3408, 0);
__storeI64($l11 + 3384, $l16);
__storeI64($l11 + 3392, $l17);
__storeI64($l11 + 3400, $l14);
F1058::run(($l11 + 3104) & 0xFFFFFFFF, ($l11 + 4640) & 0xFFFFFFFF, $l1, $l26, 1);
$t142 = __loadI32($l1 + 32);
$t143 = __loadI64($l1 + 40);
$t144 = __loadI64($l1 + 48);
F476::run($t142, $t143, $t144);
__copy($__bloodpdfEngineM, ($l11 + 2840) & 0xFFFFFFFF, ($l11 + 3104) & 0xFFFFFFFF, 260);
$t145 = __loadI328U($l11 + 10676);
$l1 = $t145;
$t146 = __loadI328U($l11 + 3364);
$l12 = $t146;
$t147 = __loadI3216U($l11 + 3365);
$l10 = $t147;
$t148 = __loadI328U($l11 + 3367);
$l8 = $t148;
$t149 = F74::run(($l11 + 3408) & 0xFFFFFFFF, 264, 997549367);
$l9 = $t149;
__copy($__bloodpdfEngineM, $l9, ($l11 + 2840) & 0xFFFFFFFF, 260);
__storeI328($l9 + 263, $l8);
__storeI3216($l9 + 261, $l10);
__storeI328($l9 + 260, $l12);
__copy($__bloodpdfEngineM, $l0, ($l11 + 4640) & 0xFFFFFFFF, 6048);
__storeI328($l0 + 6153, $l21 & 1);
$l9 = $l2 & 1;
__storeI328($l0 + 6152, $l9);
$l24 = $l25 + $l24;
__storeF64($l0 + 6112, $l24);
__storeF64($l0 + 6104, $l27);
__storeF64($l0 + 6096, $l26);
$t150 = __loadI64($l11 + 3408);
__storeI64($l0 + 6048, $t150);
$t151 = __loadI64($l11 + 3416);
__storeI64($l0 + 6056, $t151);
$t152 = __loadI64($l11 + 3424);
__storeI64($l0 + 6064, $t152);
$t153 = __loadI64($l11 + 3384);
__storeI64($l0 + 6072, $t153);
$t154 = __loadI64($l11 + 3392);
__storeI64($l0 + 6080, $t154);
$t155 = __loadI64($l11 + 3400);
__storeI64($l0 + 6088, $t155);
$t156 = __loadF64($l11 + 3440);
__storeF64($l0 + 6144, $t156);
__storeF64($l0 + 6136, $l29);
__storeF64($l0 + 6128, $l30 - $l28);
__storeF64($l0 + 6120, ($l9) ? (($l1 & 1) ? (($l12 & 1) ? (0.0) : $l24) : (0.0)) : (0.0));
$__bloodpdfEngineG0 = ($l11 + 10688) & 0xFFFFFFFF;
return;
} while (false);
F48::run(498774683, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(498774683, 187);
throw new \RuntimeException('wasm trap: unreachable');
}
}
