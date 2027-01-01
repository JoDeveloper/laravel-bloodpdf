<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2127 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l4 = ($__bloodpdfEngineG0 - 1008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
__fill($__bloodpdfEngineM, ($l4 + 544) & 0xFFFFFFFF, 0, 48);
__storeI64($l4 + 824, 0);
__storeI64($l4 + 816, 0);
__storeI64($l4 + 808, 0);
F75::run(($l4 + 352) & 0xFFFFFFFF, 0, 0, 0, 24, 1994294689);
$t0 = __loadI64($l4 + 360);
$l6 = $t0;
$t1 = __loadI32($l4 + 352);
$l7 = $t1;
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
__storeI64($l4 + 792, 1);
__storeI32($l4 + 788, 0);
__storeI64($l4 + 800, $l6);
__storeI32($l4 + 784, $l7);
F65::run(($l4 + 328) & 0xFFFFFFFF, $l1);
$t2 = __loadI64($l4 + 344);
$l8 = $t2;
__storeI64($l4 + 776, $l8);
$t3 = __loadI64($l4 + 336);
__storeI64($l4 + 768, $t3);
$t4 = __loadI64($l4 + 328);
__storeI64($l4 + 760, $t4);
F831::run(($l4 + 304) & 0xFFFFFFFF, ($l4 + 760) & 0xFFFFFFFF);
$t5 = __loadI64($l4 + 320);
$l9 = $t5;
__storeI64($l4 + 752, $l9);
$t6 = __loadI64($l4 + 312);
$l10 = $t6;
__storeI64($l4 + 744, $l10);
$t7 = __loadI32($l4 + 308);
__storeI32($l4 + 740, $t7);
$t8 = __loadI32($l4 + 304);
$l1 = $t8;
__storeI32($l4 + 736, $l1);
do {
$l11 = (int)(($l9 < -6917529027641081856));
$t9 = ((($l11) ? ((__shru64($l9, 56)) & 31) : $l10) !== 4);
if ($t9) { break 1; }
$t10 = __loadI32((($l11) ? (($l4 + 736) & 0xFFFFFFFF) : $l1));
$l5 = (int)(($t10 === 1701736302));
} while (false);
do {
$t11 = ($l9 < 1);
if ($t11) { break 1; }
F64::run(($l4 + 736) & 0xFFFFFFFF);
$t12 = __loadI64($l4 + 776);
$l8 = $t12;
} while (false);
do {
do {
do {
$t13 = $l5;
if ($t13) { break 1; }
$l10 = 0;
$t14 = __loadI64($l4 + 768);
$l5 = (int)(($l8 < -6917529027641081856));
$l12 = ($l5) ? ((__shru64($l8, 56)) & 31) : $t14;
$t15 = ($l12 !== 0);
if ($t15) { break 2; }
} while (false);
do {
$t16 = ($l8 < 1);
if ($t16) { break 1; }
F64::run(($l4 + 760) & 0xFFFFFFFF);
} while (false);
F1000::run($l7, 1, $l6);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 2;
} while (false);
$l13 = ($l0 + 24) & 0xFFFFFFFF;
__storeI64($l4 + 920, 0);
__storeI64($l4 + 912, 0);
__storeI64($l4 + 904, 0);
$t17 = __loadI32($l4 + 760);
$l14 = ($l5) ? (($l4 + 760) & 0xFFFFFFFF) : $t17;
$l15 = ($l14 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t18 = !__ltu64($l10, $l12);
if ($t18) { break 1; }
$l6 = __add64($l10, 1);
$l7 = ($l10 & 0xFFFFFFFF);
$l1 = ($l15 + $l7) & 0xFFFFFFFF;
$l11 = ($l14 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l11;
$l9 = $l6;
$l5 = $l1;
$l8 = $l10;
$t19 = ($l12 === $l8);
if ($t19) { break 2; }
$l10 = __add64($l8, 1);
do {
$t20 = __loadI328U($l7);
$l16 = $t20;
$t21 = ($l16 > 32);
if ($t21) { break 1; }
$l1 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = __add64($l9, 1);
$l11 = ($l7 + 1) & 0xFFFFFFFF;
$t22 = (((__shru64(4294981120, $l16)) & 0xFFFFFFFF)) & 1;
if ($t22) { continue 2; }
} while (false);
break;
}
$t23 = ($l16 === 91);
if ($t23) { break 5; }
$l10 = (__ltu64($l8, $l12)) ? $l12 : $l8;
$l5 = 0;
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = !__ltu64($l9, $l12);
if ($t24) { break 5; }
do {
do {
$t25 = __loadI328U($l7);
$l1 = $t25;
$t26 = ($l1 !== 40);
if ($t26) { break 1; }
$l1 = ($l5 + 1) & 0xFFFFFFFF;
$t27 = (__s32($l1) < __s32($l5));
if ($t27) { break 5; }
$l5 = $l1;
break 2;
} while (false);
do {
do {
$t28 = ($l1 !== 41);
if ($t28) { break 1; }
$t29 = (__s32($l5) > __s32(0));
if ($t29) { break 2; }
} while (false);
$t30 = $l5;
if ($t30) { break 2; }
$t31 = ($l1 === 91);
if ($t31) { break 6; }
$l5 = 0;
$t32 = ((int)(($l1 < 33))) & (((__shru64(4294981120, $l1)) & 0xFFFFFFFF));
if ($t32) { break 6; }
break 2;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$t33 = __loadI64($l4 + 920);
$l17 = $t33;
$t34 = __loadI64($l4 + 912);
$l18 = $t34;
$t35 = __loadI32($l4 + 904);
$l16 = $t35;
do {
$t36 = __loadI64($l4 + 776);
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l4 + 760) & 0xFFFFFFFF);
} while (false);
$l19 = ((($l4 + 544) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l20 = $l3 & 1;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
$t38 = ($l9 === $l18);
if ($t38) { break 1; }
$t39 = __loadI64($l4 + 816);
$l6 = $t39;
$t40 = __ltu64(255, $l6);
if ($t40) { break 1; }
$l21 = __add64($l9, 1);
do {
$l7 = ($l16 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t41 = F66::run($l7, 1231736);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 1; }
$t43 = F832::run($l7, 1245576);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
$t45 = __loadI64($l7 + 16);
$l9 = $t45;
$t46 = __loadI64($l7 + 8);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t46;
$l10 = __add64($l9, -1);
$t47 = __ltu64($l9, $l10);
if ($t47) { break 3; }
F67::run(($l4 + 24) & 0xFFFFFFFF, $l7, 1, $l10);
$t48 = __loadI64($l4 + 40);
__storeI64($l4 + 728, $t48);
$t49 = __loadI64($l4 + 32);
__storeI64($l4 + 720, $t49);
$t50 = __loadI64($l4 + 24);
__storeI64($l4 + 712, $t50);
F880::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF);
do {
$t51 = __loadI64($l4 + 728);
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
$t53 = __loadI32($l4 + 784);
$l11 = ($t53 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t54 = __loadI64($l4 + 792);
$l12 = $t54;
$t55 = __loadI64($l4 + 704);
$l22 = $t55;
$t56 = __loadI64($l4 + 696);
$l23 = $t56;
$l10 = $l23;
$t57 = __loadI32($l4 + 688);
$l3 = $t57;
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l10 === 0);
if ($t58) { break 5; }
F65::run($l4, $l7);
$t59 = __loadI64($l4 + 16);
$l9 = $t59;
__storeI64($l4 + 680, $l9);
$t60 = __loadI64($l4 + 8);
$l8 = $t60;
__storeI64($l4 + 672, $l8);
$t61 = __loadI32($l4 + 4);
$l5 = $t61;
__storeI32($l4 + 668, $l5);
$t62 = __loadI32($l4);
$l1 = $t62;
__storeI32($l4 + 664, $l1);
do {
do {
$t63 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l8) === 0);
if ($t63) { break 1; }
$t64 = !__ltu64($l6, $l12);
if ($t64) { break 8; }
F2128::run($l11, $l1, $l5, $l8, $l9);
break 2;
} while (false);
$t65 = ($l9 < 1);
if ($t65) { break 1; }
F64::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
$l10 = __add64($l10, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F831::run(($l4 + 256) & 0xFFFFFFFF, $l7);
$t66 = __loadI64($l4 + 272);
$l9 = $t66;
__storeI64($l4 + 656, $l9);
$t67 = __loadI64($l4 + 264);
__storeI64($l4 + 648, $t67);
$t68 = __loadI64($l4 + 256);
__storeI64($l4 + 640, $t68);
$t69 = F66::run(($l4 + 640) & 0xFFFFFFFF, 1230424);
$t70 = $t69 & 1;
if ($t70) { break 6; }
$t71 = ($l9 < 1);
if ($t71) { break 7; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
break 7;
} while (false);
F347::run($l16, $l18, $l17);
$t72 = __loadI32($l4 + 784);
$l5 = $t72;
$l7 = ($l5 + 8) & 0xFFFFFFFF;
$l9 = -1;
$t73 = __loadI64($l4 + 792);
$l8 = $t73;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, 1);
$t74 = ($l8 === $l9);
if ($t74) { break 5; }
$t75 = __loadI64($l7);
$l10 = $t75;
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$t76 = ($l10 === 0);
if ($t76) { continue 1; }
break;
}
$t77 = __loadI64($l4 + 800);
__storeI64($l13 + 16, $t77);
$t78 = __loadI64($l4 + 792);
__storeI64($l13 + 8, $t78);
$t79 = __loadI64($l4 + 784);
__storeI64($l13, $t79);
$t80 = __loadI64($l4 + 808);
__storeI64($l0, $t80);
$t81 = __loadI64($l4 + 816);
__storeI64($l0 + 8, $t81);
$t82 = __loadI64($l4 + 824);
__storeI64($l0 + 16, $t82);
break 15;
} while (false);
F45::run(997147344, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run($l3, $l23, $l22);
break 5;
} while (false);
F48::run(997147344, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t83 = __loadI64($l4 + 800);
F1000::run($l5, $l8, $t83);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
$t84 = __loadI64($l4 + 808);
__storeI64($l0, $t84);
$t85 = __loadI64($l4 + 816);
__storeI64($l0 + 8, $t85);
$t86 = __loadI64($l4 + 824);
__storeI64($l0 + 16, $t86);
break 11;
} while (false);
$t87 = F832::run(($l4 + 640) & 0xFFFFFFFF, 1244304);
$l5 = $t87;
do {
$t88 = ($l9 < 1);
if ($t88) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
$t89 = (($l5 & 1) === 0);
if ($t89) { break 1; }
do {
$t90 = ($l20 === 0);
if ($t90) { break 1; }
F347::run($l16, $l18, $l17);
$t91 = __loadI32($l4 + 784);
$t92 = __loadI64($l4 + 792);
$t93 = __loadI64($l4 + 800);
F1000::run($t91, $t92, $t93);
do {
$t94 = __loadI64($l4 + 824);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
$t96 = __loadI6432U($l4 + 808);
F85::run($t96);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 11;
} while (false);
do {
do {
do {
$t97 = __loadI64($l7 + 16);
$l9 = $t97;
$t98 = __loadI64($l7 + 8);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t98;
$l10 = __add64($l9, -1);
$t99 = __ltu64($l9, $l10);
if ($t99) { break 1; }
F67::run(($l4 + 96) & 0xFFFFFFFF, $l7, 7, $l10);
$t100 = __loadI64($l4 + 112);
__storeI64($l4 + 632, $t100);
$t101 = __loadI64($l4 + 104);
__storeI64($l4 + 624, $t101);
$t102 = __loadI64($l4 + 96);
__storeI64($l4 + 616, $t102);
F944::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 616) & 0xFFFFFFFF, 44);
do {
$t103 = __loadI64($l4 + 632);
$t104 = ($t103 < 1);
if ($t104) { break 1; }
F64::run(($l4 + 616) & 0xFFFFFFFF);
} while (false);
$t105 = __loadI64($l4 + 496);
$l9 = $t105;
$t106 = __loadI32($l4 + 480);
$l7 = $t106;
$t107 = __loadI64($l4 + 488);
$l10 = $t107;
$t108 = __ltu64($l10, 2);
if ($t108) { break 2; }
F65::run(($l4 + 72) & 0xFFFFFFFF, $l7);
$t109 = __loadI64($l4 + 88);
$l8 = $t109;
__storeI64($l4 + 520, $l8);
$t110 = __loadI64($l4 + 80);
__storeI64($l4 + 512, $t110);
$t111 = __loadI64($l4 + 72);
__storeI64($l4 + 504, $t111);
F831::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF);
$t112 = __loadI64($l4 + 64);
$l12 = $t112;
$t113 = __loadI64($l4 + 56);
$l22 = $t113;
$t114 = __loadI32($l4 + 52);
$l5 = $t114;
$t115 = __loadI32($l4 + 48);
$l1 = $t115;
do {
$t116 = ($l8 < 1);
if ($t116) { break 1; }
F64::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 608, $l12);
__storeI64($l4 + 600, $l22);
__storeI32($l4 + 596, $l5);
__storeI32($l4 + 592, $l1);
F2127::run(($l4 + 544) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF, $l2, 1);
F347::run($l7, $l10, $l9);
$t117 = __loadI32($l4 + 568);
$l11 = $t117;
__storeI64($l19, 0);
$t118 = __loadI64($l4 + 576);
$l22 = $t118;
__storeI64($l19 + 8, 0);
$t119 = __loadI64($l4 + 584);
$l24 = $t119;
__storeI64($l19 + 16, 0);
$t120 = __loadI32($l4 + 544);
$l3 = $t120;
__storeI64($l4 + 544, 0);
$t121 = __loadI64($l4 + 552);
$l12 = $t121;
__storeI64($l4 + 552, 0);
$t122 = __loadI64($l4 + 560);
$l25 = $t122;
__storeI64($l4 + 560, 0);
do {
$t123 = (((int)(($l12 === 0))) === 0);
if ($t123) { break 1; }
F1000::run($l11, $l22, $l24);
do {
$t124 = ($l25 === 0);
if ($t124) { break 1; }
F85::run($l3);
} while (false);
$l9 = $l21;
$t125 = __loadI64($l4 + 608);
$t126 = ($t125 < 1);
if ($t126) { continue 7; }
F64::run(($l4 + 592) & 0xFFFFFFFF);
break 6;
} while (false);
$t127 = __loadI64($l4 + 608);
$l9 = $t127;
$t128 = __loadI64($l4 + 600);
$l7 = (int)(($l9 < -6917529027641081856));
$l9 = __add64((($l7) ? ((__shru64($l9, 56)) & 31) : $t128), -8);
$t129 = __ltu64(1, $l9);
if ($t129) { break 3; }
$t130 = __loadI32($l4 + 592);
$l7 = ($l7) ? (($l4 + 592) & 0xFFFFFFFF) : $t130;
do {
do {
do {
$t131 = ($l9 & 0xFFFFFFFF);
if ($t131 === 0) { break 1; } elseif ($t131 === 1) { break 2; } else { break 1; }
} while (false);
$t132 = __loadI64($l7);
$t133 = ($t132 === 8388348126283724129);
if ($t133) { break 2; }
break 5;
} while (false);
$t134 = F21::run($l7, 1055652, 9);
$t135 = $t134;
if ($t135) { break 4; }
} while (false);
F1000::run($l11, $l22, $l24);
$l26 = 0;
do {
$t136 = __loadI64($l4 + 608);
$l9 = $t136;
$t137 = __loadI64($l4 + 600);
$l7 = (int)(($l9 < -6917529027641081856));
$t138 = ((($l7) ? ((__shru64($l9, 56)) & 31) : $t137) !== 9);
if ($t138) { break 1; }
$t139 = __loadI32($l4 + 592);
$t140 = F21::run(($l7) ? (($l4 + 592) & 0xFFFFFFFF) : $t139, 1055652, 9);
$l26 = (int)(($t140 === 0));
} while (false);
do {
$t141 = ($l9 < 1);
if ($t141) { break 1; }
F64::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
$l27 = $l26 ^ 1;
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t142 = ($l12 === 0);
if ($t142) { break 1; }
$t143 = !__ltu64(255, $l6);
if ($t143) { break 2; }
$l9 = $l21;
$t144 = ($l25 === 0);
if ($t144) { continue 9; }
F85::run($l3);
break 8;
} while (false);
$l9 = $l21;
$t145 = ($l25 === 0);
if ($t145) { continue 8; }
F85::run($l3);
break 7;
} while (false);
$t146 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$l28 = $t146;
$t147 = __loadF64((($l7 + 32) & 0xFFFFFFFF));
$l29 = $t147;
$t148 = __loadF64((($l7 + 40) & 0xFFFFFFFF));
$l30 = $t148;
$t149 = __loadI328U((($l7 + 48) & 0xFFFFFFFF));
$l1 = $t149;
$t150 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$l31 = $t150;
$t151 = __loadF64((($l7 + 16) & 0xFFFFFFFF));
$l32 = $t151;
$t152 = __loadI328U((($l7 + 49) & 0xFFFFFFFF));
$l11 = $t152;
$t153 = __loadI328U((($l7 + 52) & 0xFFFFFFFF));
$l14 = $t153;
$t154 = __loadI328U((($l7 + 53) & 0xFFFFFFFF));
$l15 = $t154;
$t155 = __loadI3216U((($l7 + 54) & 0xFFFFFFFF));
$l33 = $t155;
$t156 = __loadI328U((($l7 + 56) & 0xFFFFFFFF));
$l34 = $t156;
$t157 = __loadF64($l7);
$l35 = $t157;
$t158 = F744::run(($l4 + 808) & 0xFFFFFFFF, 64, 1994294689);
$l5 = $t158;
__storeI328($l5 + 56, $l34 & 1);
__storeI3216($l5 + 54, $l33);
__storeI328($l5 + 53, $l15 & 1);
__storeI328($l5 + 52, $l14 & 1);
__storeI328($l5 + 51, $l27);
__storeI328($l5 + 50, $l26);
__storeI328($l5 + 49, $l11 & 1);
__storeF64($l5 + 16, $l32);
__storeF64($l5 + 8, $l31);
__storeF64($l5, $l35);
__storeI328($l5 + 48, $l1);
__storeF64($l5 + 40, $l30);
__storeF64($l5 + 32, $l29);
__storeF64($l5 + 24, $l28);
$t159 = __loadI64($l4 + 816);
$l6 = __add64($t159, 1);
__storeI64($l4 + 816, $l6);
$t160 = F74::run(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689);
$l5 = $t160;
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
$l12 = __add64($l12, -1);
$l7 = ($l7 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(997147344, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run($l7, $l10, $l9);
break 3;
} while (false);
$t161 = F949::run(($l4 + 592) & 0xFFFFFFFF);
$l9 = $t161;
$l7 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
do {
$t162 = __loadI64($l4 + 608);
$t163 = ($t162 < 1);
if ($t163) { break 1; }
F64::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
$l7 = ((__s32($l7) > __s32(1))) ? $l7 : 1;
$l36 = ((($l9 & 255) === 0)) ? 1 : ((((__s32($l7) < __s32(64))) ? $l7 : 64));
$l14 = ($l11 + 24) & 0xFFFFFFFF;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t164 = ($l23 === $l36);
if ($t164) { break 1; }
$t165 = __loadI64($l4 + 816);
$l8 = $t165;
$t166 = !__ltu64(255, $l8);
if ($t166) { break 2; }
F1000::run($l11, $l22, $l24);
$l9 = $l21;
$t167 = ($l25 === 0);
if ($t167) { continue 6; }
F85::run($l3);
break 5;
} while (false);
F1000::run($l11, $l22, $l24);
$l9 = $l21;
$t168 = ($l25 === 0);
if ($t168) { continue 5; }
F85::run($l3);
break 4;
} while (false);
do {
$t169 = ($l22 === 0);
if ($t169) { break 1; }
$t170 = __loadI32($l4 + 784);
$l1 = ($t170 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t171 = __loadI64($l11 + 8);
$l10 = $t171;
$l7 = 0;
$t172 = __loadI64($l4 + 792);
$l6 = $t172;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t173 = ($l10 === 0);
if ($t173) { break 2; }
do {
$t174 = !__ltu64($l8, $l6);
if ($t174) { break 1; }
$t175 = __loadI32($l11);
$l5 = ($t175 + $l7) & 0xFFFFFFFF;
$t176 = __loadI64($l5);
__storeI64($l4 + 456, $t176);
$t177 = __loadI64($l5 + 8);
__storeI64($l4 + 464, $t177);
$t178 = __loadI64($l5 + 16);
$l9 = $t178;
__storeI64($l4 + 472, $l9);
do {
do {
$t179 = ($l9 > 0);
if ($t179) { break 1; }
$t180 = ($l9 !== -5764607523034234880);
if ($t180) { break 2; }
} while (false);
F73::run(($l4 + 456) & 0xFFFFFFFF);
$t181 = __loadI64($l4 + 472);
$l9 = $t181;
} while (false);
$t182 = __loadI32($l4 + 456);
$t183 = __loadI32($l4 + 460);
$t184 = __loadI64($l4 + 464);
F2128::run($l1, $t182, $t183, $t184, $l9);
$l10 = __add64($l10, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(997147344, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = __add64($l23, 1);
$l9 = 0;
$l7 = $l14;
$l5 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t185 = ($l12 === $l9);
if ($t185) { continue 2; }
$l9 = __add64($l9, 1);
$t186 = __loadI64($l4 + 816);
$t187 = __ltu64(255, $t186);
if ($t187) { continue 2; }
__copy($__bloodpdfEngineM, ($l4 + 392) & 0xFFFFFFFF, $l5, 64);
$t188 = F68::run(($l4 + 808) & 0xFFFFFFFF, 64, 1994294689);
__copy($__bloodpdfEngineM, $t188, ($l4 + 392) & 0xFFFFFFFF, 64);
do {
do {
$t189 = !__ltu64($l9, $l22);
if ($t189) { break 1; }
$t190 = __loadI64($l7 + 16);
__storeI64($l4 + 384, $t190);
$t191 = __loadI64($l7 + 8);
__storeI64($l4 + 376, $t191);
$t192 = __loadI64($l7);
__storeI64($l4 + 368, $t192);
F1790::run(($l4 + 368) & 0xFFFFFFFF);
$t193 = F74::run(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689);
$l1 = $t193;
$t194 = __loadI64($l4 + 384);
__storeI64($l1 + 16, $t194);
$t195 = __loadI64($l4 + 376);
__storeI64($l1 + 8, $t195);
$t196 = __loadI64($l4 + 368);
__storeI64($l1, $t196);
break 2;
} while (false);
$t197 = F74::run(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689);
$l1 = $t197;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
} while (false);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 64) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F65::run(($l4 + 232) & 0xFFFFFFFF, $l7);
$t198 = __loadI64($l4 + 248);
__storeI64($l4 + 1000, $t198);
$t199 = __loadI64($l4 + 240);
__storeI64($l4 + 992, $t199);
$t200 = __loadI64($l4 + 232);
__storeI64($l4 + 984, $t200);
F831::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF);
$t201 = __loadI64($l4 + 224);
$l9 = $t201;
__storeI64($l4 + 976, $l9);
$t202 = __loadI64($l4 + 216);
$l10 = $t202;
__storeI64($l4 + 968, $l10);
$t203 = __loadI32($l4 + 212);
__storeI32($l4 + 964, $t203);
$t204 = __loadI32($l4 + 208);
$l7 = $t204;
__storeI32($l4 + 960, $l7);
$l5 = (int)(($l9 < -6917529027641081856));
$l7 = ($l5) ? (($l4 + 960) & 0xFFFFFFFF) : $l7;
do {
do {
do {
do {
do {
$l6 = (__shru64($l9, 56)) & 31;
$l8 = ($l5) ? $l6 : $l10;
$t205 = ($l8 === 11);
if ($t205) { break 1; }
$t206 = ($l8 !== 4);
if ($t206) { break 2; }
$t207 = __loadI32($l7);
$t208 = ($t207 !== 1869903201);
if ($t208) { break 2; }
do {
$t209 = ($l9 < 1);
if ($t209) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
do {
$t210 = __loadI64($l4 + 1000);
$t211 = ($t210 < 1);
if ($t211) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = 0;
$l29 = 0.0;
$l11 = 0;
$l5 = 0;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l33 = 0;
break 4;
} while (false);
do {
$t212 = F21::run($l7, 1051169, 11);
$t213 = $t212;
if ($t213) { break 1; }
do {
$t214 = ($l9 < 1);
if ($t214) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
do {
$t215 = __loadI64($l4 + 1000);
$t216 = ($t215 < 1);
if ($t216) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = 0;
$l29 = 0.0;
$l33 = 6;
$l1 = 5;
$l5 = 5;
break 3;
} while (false);
$t217 = F21::run($l7, 1051145, 11);
$t218 = $t217;
if ($t218) { break 1; }
do {
$t219 = ($l9 < 1);
if ($t219) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
do {
$t220 = __loadI64($l4 + 1000);
$t221 = ($t220 < 1);
if ($t221) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = 0;
$l29 = 0.0;
$l33 = 7;
$l1 = 6;
$l5 = 6;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t222 = F66::run(($l4 + 960) & 0xFFFFFFFF, 1230400);
$t223 = (($t222 & 1) === 0);
if ($t223) { break 1; }
$t224 = F832::run(($l4 + 960) & 0xFFFFFFFF, 1244304);
$t225 = (($t224 & 1) === 0);
if ($t225) { break 1; }
do {
$t226 = ($l9 < 1);
if ($t226) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t227 = __loadI64($l4 + 1000);
$l9 = $t227;
$t228 = __loadI64($l4 + 992);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t228;
$l10 = __add64($l9, -1);
$t229 = __ltu64($l9, $l10);
if ($t229) { break 2; }
F67::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, 12, $l10);
$t230 = __loadI64($l4 + 136);
$l9 = $t230;
__storeI64($l4 + 952, $l9);
$t231 = __loadI64($l4 + 128);
__storeI64($l4 + 944, $t231);
$t232 = __loadI64($l4 + 120);
__storeI64($l4 + 936, $t232);
do {
$t233 = __loadI64($l4 + 1000);
$t234 = ($t233 < 1);
if ($t234) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
$t235 = __loadF64($l2);
$t236 = __loadF64($l2 + 8);
$t237 = __loadF64($l2 + 16);
$t238 = __loadF64($l2 + 24);
$t239 = __loadF64($l2 + 40);
$t240 = __loadF64($l2 + 64);
$t241 = __loadF64($l2 + 72);
$t242 = __loadF64($l2 + 80);
$t243 = __loadF64($l2 + 88);
F1206::run(($l4 + 904) & 0xFFFFFFFF, ($l4 + 936) & 0xFFFFFFFF, $t235, $t236, $t237, $t238, $t239, $t240, $t241, $t242, $t243, 0.0, 0.0);
do {
$t244 = ($l9 < 1);
if ($t244) { break 1; }
F64::run(($l4 + 936) & 0xFFFFFFFF);
} while (false);
$t245 = __loadI328U($l4 + 904);
$t246 = ($t245 !== 1);
if ($t246) { break 12; }
$t247 = __loadF64($l4 + 920);
$l29 = $t247;
$t248 = __loadF64($l4 + 912);
$l28 = $t248;
do {
$t249 = __loadI328U($l4 + 928);
$l7 = $t249 & 255;
$t250 = ($l7 !== 1);
if ($t250) { break 1; }
$t251 = (((int)(($l28 >= (0.0)))) === 0);
if ($t251) { break 1; }
$l11 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = \unpack('q', \pack('e', $l28))[1];
$l29 = 0.0;
$l33 = 8;
$l1 = 1;
$l5 = 0;
break 6;
} while (false);
do {
$t252 = ($l7 !== 2);
if ($t252) { break 1; }
$t253 = (((int)(($l29 >= (0.0)))) === 0);
if ($t253) { break 1; }
$l5 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = \unpack('q', \pack('e', $l29))[1];
$l29 = 0.0;
$l33 = 8;
$l11 = 1;
$l1 = 2;
break 6;
} while (false);
$t254 = ($l7 !== 3);
if ($t254) { break 12; }
$l9 = \unpack('q', \pack('e', $l28))[1];
$l30 = 0.0;
$l33 = 8;
$l11 = 0;
$l1 = 3;
$l5 = 0;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l31 = $l29;
break 7;
} while (false);
do {
do {
$t255 = F66::run(($l4 + 960) & 0xFFFFFFFF, 1230472);
$t256 = (($t255 & 1) === 0);
if ($t256) { break 1; }
$t257 = F832::run(($l4 + 960) & 0xFFFFFFFF, 1244304);
$t258 = (($t257 & 1) === 0);
if ($t258) { break 1; }
do {
$t259 = ($l9 < 1);
if ($t259) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t260 = __loadI64($l4 + 1000);
$l9 = $t260;
$t261 = __loadI64($l4 + 992);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t261;
$l10 = __add64($l9, -1);
$t262 = __ltu64($l9, $l10);
if ($t262) { break 4; }
F67::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, 7, $l10);
$t263 = __loadI64($l4 + 160);
$l9 = $t263;
__storeI64($l4 + 896, $l9);
$t264 = __loadI64($l4 + 152);
__storeI64($l4 + 888, $t264);
$t265 = __loadI64($l4 + 144);
__storeI64($l4 + 880, $t265);
do {
$t266 = __loadI64($l4 + 1000);
$t267 = ($t266 < 1);
if ($t267) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
F944::run(($l4 + 832) & 0xFFFFFFFF, ($l4 + 880) & 0xFFFFFFFF, 44);
do {
$t268 = ($l9 < 1);
if ($t268) { break 1; }
F64::run(($l4 + 880) & 0xFFFFFFFF);
} while (false);
$t269 = __loadI64($l4 + 848);
$l9 = $t269;
$t270 = __loadI32($l4 + 832);
$l7 = $t270;
$t271 = __loadI64($l4 + 840);
$l10 = $t271;
$t272 = ($l10 !== 2);
if ($t272) { break 2; }
F2129::run(($l4 + 904) & 0xFFFFFFFF, $l7, $l2, 0);
$t273 = __loadI328U($l4 + 904);
$t274 = ($t273 !== 1);
if ($t274) { break 2; }
$t275 = __loadF64($l4 + 928);
$l30 = $t275;
$t276 = __loadF64($l4 + 920);
$l28 = $t276;
$t277 = __loadI328U($l4 + 912);
$l5 = $t277;
F2129::run(($l4 + 904) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF, $l2, 1);
F347::run($l7, 2, $l9);
$t278 = __loadI328U($l4 + 904);
$t279 = ($t278 !== 1);
if ($t279) { break 13; }
$t280 = __loadF64($l4 + 928);
$l31 = $t280;
$t281 = __loadI64($l4 + 920);
$l9 = $t281;
$t282 = __loadI328U($l4 + 912);
$l1 = $t282;
$l7 = $l1 & 255;
$l3 = (int)(($l7 === 2));
$l14 = (int)((($l5 & 255) === 2));
$l15 = (int)(($l7 === 4));
$l10 = 0;
$l29 = 0.0;
$l33 = 5;
$l11 = 0;
break 12;
} while (false);
do {
$t283 = F832::run(($l4 + 960) & 0xFFFFFFFF, 1230448);
$t284 = (($t283 & 1) === 0);
if ($t284) { break 1; }
do {
$t285 = __loadI64($l4 + 1000);
$t286 = ($t285 < 1);
if ($t286) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
$t287 = __loadI64($l4 + 976);
$l9 = $t287;
$l6 = (__shru64($l9, 56)) & 31;
$t288 = __loadI64($l4 + 968);
$l10 = $t288;
} while (false);
$l9 = (($l9 < -6917529027641081856)) ? $l6 : $l10;
$l10 = __add64($l9, -2);
$t289 = __ltu64($l9, $l10);
if ($t289) { break 5; }
F67::run(($l4 + 184) & 0xFFFFFFFF, ($l4 + 960) & 0xFFFFFFFF, 0, $l10);
$t290 = __loadI64($l4 + 200);
$l10 = $t290;
__storeI64($l4 + 872, $l10);
$t291 = __loadI64($l4 + 192);
__storeI64($l4 + 864, $t291);
$t292 = __loadI64($l4 + 184);
__storeI64($l4 + 856, $t292);
do {
$t293 = __loadI64($l4 + 976);
$t294 = ($t293 < 1);
if ($t294) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
F834::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 856) & 0xFFFFFFFF);
$t295 = __loadI64($l4 + 176);
$l9 = $t295;
$t296 = __loadI64($l4 + 168);
$l8 = $t296;
do {
$t297 = ($l10 < 1);
if ($t297) { break 1; }
F64::run(($l4 + 856) & 0xFFFFFFFF);
} while (false);
$t298 = ($l8 !== 1);
if ($t298) { break 13; }
$t299 = (((int)(((\unpack('e', \pack('q', $l9))[1]) >= (0.0)))) === 0);
if ($t299) { break 13; }
$l11 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l29 = 0.0;
$l15 = 1;
$l1 = 4;
$l5 = 0;
$l3 = 0;
$l14 = 0;
$l33 = 4;
break 7;
} while (false);
do {
$t300 = ($l9 < 1);
if ($t300) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t301 = __loadF64($l2);
$t302 = __loadF64($l2 + 8);
$t303 = __loadF64($l2 + 16);
$t304 = __loadF64($l2 + 24);
$t305 = __loadF64($l2 + 40);
$t306 = __loadF64($l2 + 64);
$t307 = __loadF64($l2 + 72);
$t308 = __loadF64($l2 + 80);
$t309 = __loadF64($l2 + 88);
F1206::run(($l4 + 904) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, $t301, $t302, $t303, $t304, $t305, $t306, $t307, $t308, $t309, 0.0, 0.0);
do {
$t310 = __loadI64($l4 + 1000);
$t311 = ($t310 < 1);
if ($t311) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
$t312 = __loadI328U($l4 + 904);
$t313 = ($t312 !== 1);
if ($t313) { break 12; }
$t314 = __loadF64($l4 + 920);
$l32 = $t314;
$t315 = __loadF64($l4 + 912);
$l28 = $t315;
do {
$t316 = __loadI328U($l4 + 928);
$l7 = $t316 & 255;
$t317 = ($l7 !== 1);
if ($t317) { break 1; }
$t318 = (((int)(($l28 >= (0.0)))) === 0);
if ($t318) { break 1; }
$l9 = \unpack('q', \pack('e', $l28))[1];
$l29 = 0.0;
$l11 = 0;
$l1 = 1;
$l5 = 1;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l33 = 1;
$l31 = 0.0;
$l30 = 0.0;
break 9;
} while (false);
do {
$t319 = ($l7 !== 2);
if ($t319) { break 1; }
$t320 = (((int)(($l32 >= (0.0)))) === 0);
if ($t320) { break 1; }
$l9 = \unpack('q', \pack('e', $l32))[1];
$l29 = 0.0;
$l15 = 0;
$l11 = 1;
$l1 = 2;
$l5 = 2;
$l3 = 1;
$l14 = 1;
$l33 = 2;
$l31 = 0.0;
$l30 = 0.0;
$l28 = $l32;
break 9;
} while (false);
$t321 = ($l7 !== 3);
if ($t321) { break 12; }
$l9 = \unpack('q', \pack('e', $l28))[1];
$l11 = 0;
$l1 = 3;
$l5 = 3;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l33 = 3;
$l29 = $l32;
$l31 = $l32;
$l30 = $l32;
break 8;
} while (false);
F347::run($l7, $l10, $l9);
break 11;
} while (false);
F45::run(1262399412, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1262399412, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1262399412, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
$l14 = 0;
$l15 = 0;
} while (false);
$l31 = 0.0;
$l30 = 0.0;
} while (false);
$l28 = 0.0;
} while (false);
$l10 = $l9;
break 3;
} while (false);
$l3 = 0;
$l14 = 0;
$l15 = 0;
} while (false);
$l31 = 0.0;
$l30 = 0.0;
$l28 = 0.0;
$l10 = 0;
} while (false);
$t322 = __loadI32($l4 + 528);
__storeI32($l4 + 536, $t322);
$t323 = __loadI32($l4 + 531);
__storeI32($l4 + 539, $t323);
$t324 = F68::run(($l4 + 808) & 0xFFFFFFFF, 64, 1994294689);
$l7 = $t324;
__storeI328($l7 + 56, $l11);
__storeI328($l7 + 55, $l1);
__storeI328($l7 + 54, $l5);
__storeI328($l7 + 53, $l3);
__storeI328($l7 + 52, $l14);
__storeI3216($l7 + 50, 0);
__storeI328($l7 + 49, $l15);
__storeI328($l7 + 48, $l33);
__storeF64($l7 + 40, $l29);
__storeF64($l7 + 32, $l31);
__storeF64($l7 + 24, $l30);
__storeI64($l7 + 16, $l9);
__storeF64($l7 + 8, $l28);
__storeI64($l7, $l10);
$t325 = __loadI32($l4 + 536);
__storeI32($l7 + 57, $t325);
$t326 = __loadI32($l4 + 539);
__storeI32($l7 + 60, $t326);
$t327 = F74::run(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689);
$l7 = $t327;
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
} while (false);
$l9 = $l21;
continue 1;
}
} while (false);
F45::run(1424731586, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l9;
} while (false);
$t328 = !__ltu64($l8, $l10);
if ($t328) { continue 3; }
break 2;
} while (false);
$l6 = (__ltu64($l10, $l12)) ? $l12 : $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l9;
$t329 = !__ltu64($l10, $l12);
if ($t329) { break 2; }
$l9 = __add64($l10, 1);
$t330 = __loadI328U($l5);
$l7 = $t330;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t331 = ($l7 !== 93);
if ($t331) { continue 1; }
break;
}
$l6 = __add64($l9, -1);
} while (false);
$l10 = (__ltu64($l10, $l12)) ? (__add64((__add64($l10, -1)), 2)) : $l6;
} while (false);
F67::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 760) & 0xFFFFFFFF, $l8, $l10);
$t332 = __loadI64($l4 + 280);
$l9 = $t332;
$t333 = __loadI64($l4 + 288);
$l8 = $t333;
$t334 = __loadI64($l4 + 296);
$l6 = $t334;
$t335 = F74::run(($l4 + 904) & 0xFFFFFFFF, 24, 2849463173);
$l7 = $t335;
__storeI64($l7 + 16, $l6);
__storeI64($l7 + 8, $l8);
__storeI64($l7, $l9);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 1008) & 0xFFFFFFFF;
}
}
