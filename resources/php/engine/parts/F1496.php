<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1496 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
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
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0;
$l13 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$t0 = F1224::run($l0, $l2, $l3);
$l14 = $t0;
__storeI64($l13 + 280, 0);
__storeI64($l13 + 272, 0);
__storeI64($l13 + 264, 0);
do {
$t1 = __loadI64($l4 + 168);
$l15 = $t1;
$t2 = __ltu64($l15, 2);
if ($t2) { break 1; }
$t3 = __loadI64($l11 + 8);
$l16 = $t3;
$t4 = ($l16 === 0);
if ($t4) { break 1; }
$t5 = __loadF64((($l4 + 48) & 0xFFFFFFFF));
$l17 = $t5;
$t6 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
$l18 = $t6;
$t7 = __loadF64($l4 + 32);
$l19 = $t7;
$t8 = __loadF64($l4);
$l20 = $t8;
$t9 = __loadF64($l4 + 184);
$l21 = $t9;
$t10 = __loadF64($l4 + 176);
$l22 = $t10;
$t11 = __loadF64($l4 + 136);
$l7 = $t11;
$t12 = __loadF64($l4 + 128);
$l3 = $t12;
$t13 = __loadI32($l11);
$l23 = $t13;
$l24 = ($l23 + 84) & 0xFFFFFFFF;
$t14 = __loadI32($l0 + 264);
$l25 = $t14;
$t15 = __loadI32($l0 + 256);
$l26 = $t15;
$l27 = -1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = __add64($l27, 1);
$t16 = ($l16 === $l27);
if ($t16) { break 4; }
$t17 = __loadI32($l24);
$l28 = $t17;
$t18 = ($l28 >= $l25);
if ($t18) { break 2; }
$l24 = ($l24 + 104) & 0xFFFFFFFF;
$t19 = __loadI328U((($l26 + (__mul32($l28, 2936))) & 0xFFFFFFFF) + 2909);
$t20 = ($t19 === 0);
if ($t20) { continue 1; }
break;
}
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
$t21 = __loadI64($l11 + 16);
$l29 = $t21;
__storeI64($l11 + 16, 0);
$l25 = 0;
F138::run(($l13 + 112) & 0xFFFFFFFF, 0, 0, 0, 104, $l16, 0, 680815549);
__storeI64($l13 + 656, 0);
__storeI32($l13 + 652, 0);
$t22 = __loadI64($l13 + 128);
__storeI64($l13 + 664, $t22);
$t23 = __loadI64($l13 + 112);
__storeI6432($l13 + 648, $t23);
$l30 = ($l0 + 1880) & 0xFFFFFFFF;
$l31 = 0;
$l32 = 1;
$l33 = 0.0;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = __sub64($l16, $l27);
$l35 = __add64($l27, 1);
$l26 = ($l23 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l24 = 0;
$l27 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l34 === $l27);
if ($t24) { break 3; }
__copy($__bloodpdfEngineM, ($l13 + 440) & 0xFFFFFFFF, ($l26 + $l24) & 0xFFFFFFFF, 104);
do {
$t25 = ($l29 !== 0);
if ($t25) { break 1; }
F140::run(($l13 + 440) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l13 + 544) & 0xFFFFFFFF, ($l13 + 440) & 0xFFFFFFFF, 104);
$t26 = __loadI64($l0 + 264);
$t27 = __loadI32($l13 + 628);
$l28 = $t27;
$t28 = !__ltu64($l28, $t26);
if ($t28) { break 6; }
do {
do {
$t29 = __loadI32($l0 + 256);
$t30 = __loadI328U((($t29 + (__mul32($l28, 2936))) & 0xFFFFFFFF) + 2909);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
$t32 = (((int)(($l27 === 0))) === 0);
if ($t32) { break 2; }
$l24 = $l32;
break 4;
} while (false);
do {
$t33 = __ltu64($l27, $l31);
if ($t33) { break 1; }
F68::run(($l13 + 96) & 0xFFFFFFFF, $l25, $l27, $l31, 104, 680815549);
$t34 = __loadI32($l13 + 96);
$l25 = $t34;
$t35 = __loadI64($l13 + 104);
$l31 = $t35;
} while (false);
__copy($__bloodpdfEngineM, ($l25 + $l24) & 0xFFFFFFFF, ($l13 + 440) & 0xFFFFFFFF, 104);
$l24 = ($l24 + 104) & 0xFFFFFFFF;
$l27 = __add64($l27, 1);
continue 2;
} while (false);
break;
}
__storeI64($l13 + 400, $l31);
__storeI64($l13 + 392, $l27);
$l24 = 0;
__storeI32($l13 + 388, 0);
__storeI32($l13 + 384, $l25);
$t36 = F1910::run($l0, ($l13 + 384) & 0xFFFFFFFF, $l14, $l20, $l18, $l19, $l17, $l6, $l3, $l7, $l15, $l22, $l21, $l32, 1, ($l13 + 648) & 0xFFFFFFFF, ($l13 + 264) & 0xFFFFFFFF);
$l7 = $l7 + $t36;
$l33 = 0.0;
$l31 = 0;
$l25 = 0;
} while (false);
$t37 = __loadI32($l13 + 632);
F233::run(($l13 + 408) & 0xFFFFFFFF, $t37, $l30);
$t38 = __loadF64($l13 + 408);
$l36 = $t38;
do {
do {
$t39 = (($l24 & 1) === 0);
if ($t39) { break 1; }
$l33 = 0.0;
$t40 = ($l36 < (0.0));
if ($t40) { break 2; }
$t41 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l36))[1]) & 9223372036854775807));
if ($t41) { break 2; }
$l33 = (($l36 > (0.0))) ? $l36 : (0.0);
break 2;
} while (false);
$t42 = F385::run($l33, $l36);
$l33 = $t42;
} while (false);
$t43 = __loadF64($l13 + 432);
$t44 = __loadF64($l13 + 544);
$l7 = $l7 + $l33;
$t45 = __loadF64($l13 + 552);
F171::run($l0, ($l13 + 544) & 0xFFFFFFFF, ($l3 + $t43) - $t44, $l7 - $t45);
$t46 = __loadF64($l13 + 568);
$l36 = $t46;
$t47 = __loadI32($l13 + 648);
$l24 = $t47;
$t48 = __loadF64($l13 + 424);
$l33 = $t48;
do {
$t49 = __loadI64($l13 + 656);
$l34 = $t49;
$t50 = __loadI64($l13 + 664);
$l37 = $t50;
$t51 = __ltu64($l34, $l37);
if ($t51) { break 1; }
F68::run(($l13 + 80) & 0xFFFFFFFF, $l24, $l34, $l37, 104, 680815549);
__storeI64($l13 + 648, 0);
$t52 = __loadI32($l13 + 80);
$l24 = $t52;
__storeI32($l13 + 648, $l24);
$t53 = __loadI64($l13 + 88);
__storeI64($l13 + 664, $t53);
} while (false);
$l27 = __add64($l35, $l27);
$l7 = $l7 + $l36;
__copy($__bloodpdfEngineM, ($l24 + (__mul32((($l34 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l13 + 544) & 0xFFFFFFFF, 104);
__storeI64($l13 + 656, __add64($l34, 1));
$l32 = 0;
continue 2;
} while (false);
break;
}
$t54 = __loadI64(0 + 437080);
$l34 = $t54;
$l35 = $l34 & 4294967295;
__storeI64(0 + 437080, ((($l35 === 4294967295)) ? 4294967295 : (__add64($l35, 1))) | ($l34 & -4294967296));
F142::run($l23, ($l23) ? ((($l29 === 0)) ? $l16 : 0) : $l16, $l29);
__storeI6432(0 + 437080, $l34);
do {
do {
$t55 = ($l27 === 0);
if ($t55) { break 1; }
__storeI64($l13 + 400, $l31);
__storeI64($l13 + 392, $l27);
__storeI32($l13 + 388, 0);
__storeI32($l13 + 384, $l25);
$t56 = F1910::run($l0, ($l13 + 384) & 0xFFFFFFFF, $l14, $l20, $l18, $l19, $l17, $l6, $l3, $l7, $l15, $l22, $l21, $l32, 1, ($l13 + 648) & 0xFFFFFFFF, ($l13 + 264) & 0xFFFFFFFF);
$l7 = $l7 + $t56;
break 2;
} while (false);
F142::run($l25, 0, $l31);
$l7 = (($l33 > (0.0))) ? ($l33 + $l7) : $l7;
} while (false);
$t57 = __loadI32($l11);
$t58 = __loadI64($l11 + 8);
$t59 = __loadI64($l11 + 16);
F142::run($t57, $t58, $t59);
$t60 = __loadI64($l13 + 664);
__storeI64($l11 + 16, $t60);
$t61 = __loadI64($l13 + 656);
__storeI64($l11 + 8, $t61);
$t62 = __loadI64($l13 + 648);
__storeI64($l11, $t62);
break 4;
} while (false);
F41::run(340407774, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(340407774, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = __loadI64($l11);
$l16 = $t63;
__storeI64($l11, 0);
$t64 = __loadI64($l11 + 8);
$l27 = $t64;
__storeI64($l11 + 8, 0);
$t65 = __loadI64($l11 + 16);
$l29 = $t65;
__storeI64($l11 + 16, 0);
__storeI64($l13 + 456, $l29);
__storeI64($l13 + 448, $l27);
__storeI64($l13 + 440, $l16);
$l16 = 0;
$l24 = 0;
do {
$t66 = ($l27 === 0);
if ($t66) { break 1; }
F138::run(($l13 + 56) & 0xFFFFFFFF, 0, 0, 0, 104, $l27, 0, 680815549);
$t67 = __loadI32($l13 + 56);
$l24 = $t67;
$t68 = __loadI64($l13 + 72);
$l16 = $t68;
} while (false);
__storeI64($l13 + 424, $l16);
__storeI64($l13 + 416, 0);
__storeI32($l13 + 412, 0);
__storeI32($l13 + 408, $l24);
$t69 = F1910::run($l0, ($l13 + 440) & 0xFFFFFFFF, $l14, $l20, $l18, $l19, $l17, $l6, $l3, $l7, $l15, $l22, $l21, 1, 0, ($l13 + 408) & 0xFFFFFFFF, ($l13 + 264) & 0xFFFFFFFF);
$l3 = $t69;
$t70 = __loadI32($l11);
$t71 = __loadI64($l11 + 8);
$t72 = __loadI64($l11 + 16);
F142::run($t70, $t71, $t72);
$t73 = __loadI64($l13 + 424);
__storeI64($l11 + 16, $t73);
$t74 = __loadI64($l13 + 416);
__storeI64($l11 + 8, $t74);
$t75 = __loadI64($l13 + 408);
__storeI64($l11, $t75);
$l7 = $l7 + $l3;
} while (false);
do {
do {
$t76 = __loadI64($l0 + 264);
$t77 = !__ltu64($l14, $t76);
if ($t77) { break 1; }
$t78 = __loadF64($l4 + 136);
$l7 = $l7 - $t78;
$l7 = (($l7 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l7))[1]) & 9223372036854775807))) ? (0.0) : $l7) : (0.0);
$l25 = ($l0 + 1360) & 0xFFFFFFFF;
$t79 = __loadI32($l0 + 256);
$l28 = ($t79 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t80 = __loadI328U((($l28 + 2851) & 0xFFFFFFFF));
$t81 = F1228::run($l25, $l2, $t80);
$l24 = $t81;
do {
do {
do {
do {
do {
do {
do {
$t82 = __loadI328U($l4 + 96);
$t83 = ($t82 !== 1);
if ($t83) { break 1; }
$l3 = 0.0;
$t84 = __loadF64($l4 + 104);
$t85 = __loadF64($l4 + 144);
$l6 = $t84 - $t85;
$t86 = ($l6 < (0.0));
if ($t86) { break 3; }
$t87 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l6))[1]) & 9223372036854775807));
if ($t87) { break 3; }
$l3 = (($l6 > (0.0))) ? $l6 : (0.0);
break 2;
} while (false);
$t88 = __loadF64($l4 + 112);
$t89 = F955::run($l24, $l28, $l7, $t88, $l6, $l4, ($l4 + 32) & 0xFFFFFFFF);
$l3 = $t89;
} while (false);
$t90 = $l24 & ((int)(($l3 > $l7)));
if ($t90) { break 2; }
} while (false);
__storeI64($l13 + 152, 0);
__storeI64($l13 + 144, 6);
__storeI32($l13 + 140, 0);
__storeI32($l13 + 136, 267139);
$t91 = F545::run($l25, $l2, ($l13 + 136) & 0xFFFFFFFF);
$l24 = $t91;
$t92 = (((int)(($l3 > ($l7 + (0.01))))) === 0);
if ($t92) { break 4; }
$t93 = (($l24 & 1) === 0);
if ($t93) { break 4; }
$l7 = $l3 - $l7;
$t94 = __loadI64($l11 + 8);
$l27 = $t94;
$t95 = (((int)(($l27 === 0))) === 0);
if ($t95) { break 2; }
$l24 = 437376;
break 3;
} while (false);
$t96 = __loadI328U($l28 + 2874);
$t97 = F1213::run($t96, $l3 - $l7);
$l7 = $t97;
$t98 = (((int)(($l7 > (0.0)))) === 0);
if ($t98) { break 3; }
do {
do {
$t99 = __loadI64($l11 + 8);
$l27 = $t99;
$t100 = (((int)(($l27 === 0))) === 0);
if ($t100) { break 1; }
$l24 = 437376;
break 2;
} while (false);
$t101 = __loadI32($l11);
$l24 = $t101;
$t102 = __loadI64($l11 + 16);
$t103 = ($t102 !== 0);
if ($t103) { break 1; }
__storeI64($l13 + 360, 0);
__storeI64($l13 + 376, 0);
__storeI64($l13 + 368, $l27);
__storeI32($l13 + 360, $l24);
F353::run(($l13 + 360) & 0xFFFFFFFF, $l27, $l27, 3353133041);
$t104 = __loadI32($l13 + 360);
$l24 = $t104;
__storeI32($l11, $l24);
$t105 = __loadI64($l13 + 368);
__storeI64($l11 + 8, $t105);
$t106 = __loadI64($l13 + 376);
__storeI64($l11 + 16, $t106);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t107 = ($l27 === 0);
if ($t107) { break 4; }
F171::run($l0, $l24, 0.0, $l7);
$l27 = __add64($l27, -1);
$l24 = ($l24 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t108 = __loadI32($l11);
$l24 = $t108;
$t109 = __loadI64($l11 + 16);
$t110 = ($t109 !== 0);
if ($t110) { break 1; }
__storeI64($l13 + 336, 0);
__storeI64($l13 + 352, 0);
__storeI64($l13 + 344, $l27);
__storeI32($l13 + 336, $l24);
F353::run(($l13 + 336) & 0xFFFFFFFF, $l27, $l27, 3353133041);
$t111 = __loadI32($l13 + 336);
$l24 = $t111;
__storeI32($l11, $l24);
$t112 = __loadI64($l13 + 344);
__storeI64($l11 + 8, $t112);
$t113 = __loadI64($l13 + 352);
__storeI64($l11 + 16, $t113);
} while (false);
$l7 = $l7 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t114 = ($l27 === 0);
if ($t114) { break 2; }
F171::run($l0, $l24, 0.0, $l7);
$l27 = __add64($l27, -1);
$l24 = ($l24 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t115 = __loadI328U($l4 + 193);
$l24 = $t115;
$t116 = __loadF64($l4 + 120);
$l7 = $t116;
$t117 = __loadF64($l4 + 144);
$l6 = $t117;
$t118 = __loadI64($l11 + 16);
__storeI64($l13 + 456, $t118);
$t119 = __loadI64($l11 + 8);
__storeI64($l13 + 448, $t119);
$t120 = __loadI64($l11);
__storeI64($l13 + 440, $t120);
F1464::run(($l13 + 160) & 0xFFFFFFFF, $l0, $l1, 0, $l2, $l14, $l4, ($l4 + 32) & 0xFFFFFFFF, $l5, $l7, $l3 + $l6, $l24, $l8, $l9, $l10, ($l13 + 440) & 0xFFFFFFFF);
do {
do {
do {
$t121 = __ltu64($l15, 2);
if ($t121) { break 1; }
$l11 = ($l0 + 2808) & 0xFFFFFFFF;
$t122 = F254::run(($l13 + 160) & 0xFFFFFFFF, $l11);
$l27 = $t122;
$t123 = __loadI64($l0 + 2816);
$l16 = $t123;
$t124 = !__ltu64($l27, $l16);
if ($t124) { break 5; }
$l25 = ($l15 & 0xFFFFFFFF);
$t125 = __loadI32($l0 + 2808);
$l28 = $t125;
$l15 = 0;
do {
$t126 = __loadI64($l0 + 2824);
$t127 = ($t126 !== 0);
if ($t127) { break 1; }
__storeI64($l13 + 312, 0);
__storeI64($l13 + 328, 0);
__storeI64($l13 + 320, $l16);
__storeI32($l13 + 312, $l28);
F255::run(($l13 + 312) & 0xFFFFFFFF, $l16, $l16, 3353133041);
$t128 = __loadI32($l13 + 312);
$l28 = $t128;
__storeI32($l11, $l28);
$t129 = __loadI64($l13 + 320);
__storeI64($l11 + 8, $t129);
$t130 = __loadI64($l13 + 328);
__storeI64($l11 + 16, $t130);
} while (false);
$l26 = ($l27 & 0xFFFFFFFF);
$l24 = __mul32($l26, 672);
__storeI32((($l28 + $l24) & 0xFFFFFFFF) + 644, $l25);
$t131 = __loadI32($l11);
$t132 = __loadF64($l4 + 176);
__storeF64((($t131 + $l24) & 0xFFFFFFFF) + 560, $t132);
$t133 = __loadI32($l11);
$t134 = __loadF64($l4 + 184);
__storeF64((($t133 + $l24) & 0xFFFFFFFF) + 568, $t134);
$l24 = 0;
$l4 = 0;
do {
$t135 = __loadI64($l13 + 272);
$l16 = $t135;
$t136 = ($l16 === 0);
if ($t136) { break 1; }
F138::run(($l13 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l16, 0, 3353133041);
$t137 = __loadI32($l13 + 32);
$l4 = $t137;
$t138 = __loadI64($l13 + 48);
$l15 = $t138;
} while (false);
$l27 = 0;
$t139 = __loadI32($l13 + 264);
$l28 = $t139;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t140 = ($l16 === $l27);
if ($t140) { break 3; }
$t141 = __loadF64($l28);
$l7 = $t141;
do {
$t142 = __ltu64($l27, $l15);
if ($t142) { break 1; }
F68::run(($l13 + 16) & 0xFFFFFFFF, $l4, $l27, $l15, 8, 3353133041);
$t143 = __loadI32($l13 + 16);
$l4 = $t143;
$t144 = __loadI64($l13 + 24);
$l15 = $t144;
} while (false);
__storeF64((($l4 + $l24) & 0xFFFFFFFF), $l7);
$l27 = __add64($l27, 1);
$l28 = ($l28 + 24) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t145 = __loadI64($l13 + 280);
$t146 = ($t145 === 0);
if ($t146) { break 2; }
$t147 = __loadI6432U($l13 + 264);
F70::run($t147);
break 2;
} while (false);
$t148 = __loadI32($l0 + 2808);
$l24 = $t148;
do {
$t149 = __loadI64($l0 + 2824);
$t150 = ($t149 !== 0);
if ($t150) { break 1; }
__storeI64($l13 + 288, 0);
__storeI64($l13 + 304, 0);
__storeI32($l13 + 288, $l24);
$t151 = __loadI64($l0 + 2816);
$l27 = $t151;
__storeI64($l13 + 296, $l27);
F255::run(($l13 + 288) & 0xFFFFFFFF, $l27, $l27, 3353133041);
$t152 = __loadI32($l13 + 288);
$l24 = $t152;
__storeI32($l0 + 2808, $l24);
$t153 = __loadI64($l13 + 296);
__storeI64($l0 + 2816, $t153);
$t154 = __loadI64($l13 + 304);
__storeI64($l0 + 2824, $t154);
} while (false);
do {
$l28 = __mul32($l26, 672);
$l24 = ($l24 + $l28) & 0xFFFFFFFF;
$t155 = __loadI64($l24 + 472);
$t156 = ($t155 === 0);
if ($t156) { break 1; }
$t157 = __loadI6432U($l24 + 456);
F70::run($t157);
} while (false);
__storeI64($l24 + 472, $l15);
__storeI64($l24 + 464, $l16);
__storeI32($l24 + 460, 0);
__storeI32($l24 + 456, $l4);
$t158 = __loadI32($l11);
$l28 = ($t158 + $l28) & 0xFFFFFFFF;
$l24 = ($l28 + 480) & 0xFFFFFFFF;
do {
$t159 = __loadI64($l28 + 496);
$t160 = ($t159 === 0);
if ($t160) { break 1; }
$t161 = __loadI6432U($l24);
F70::run($t161);
} while (false);
$t162 = __loadI64($l13 + 280);
__storeI64($l24 + 16, $t162);
$t163 = __loadI64($l13 + 272);
__storeI64($l24 + 8, $t163);
$t164 = __loadI64($l13 + 264);
__storeI64($l24, $t164);
} while (false);
$t165 = __loadI32($l12);
$l24 = $t165;
do {
$t166 = __loadI64($l12 + 8);
$l27 = $t166;
$t167 = __loadI64($l12 + 16);
$l16 = $t167;
$t168 = __ltu64($l27, $l16);
if ($t168) { break 1; }
F68::run($l13, $l24, $l27, $l16, 104, 3353133041);
$t169 = __loadI32($l13);
$l24 = $t169;
$t170 = __loadI64($l13 + 8);
$l16 = $t170;
__storeI64($l12, 0);
__storeI64($l12 + 16, $l16);
__storeI32($l12, $l24);
} while (false);
__copy($__bloodpdfEngineM, ($l24 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l13 + 160) & 0xFFFFFFFF, 104);
__storeI64($l12 + 8, __add64($l27, 1));
$__bloodpdfEngineG0 = ($l13 + 672) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1676566520, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1676566520, 175);
throw new \RuntimeException('wasm trap: unreachable');
}
}
