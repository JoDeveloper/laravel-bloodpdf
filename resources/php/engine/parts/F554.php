<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F554 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l20 = 0.0;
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
$l5 = ($__bloodpdfEngineG0 - 1104) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__fill($__bloodpdfEngineM, ($l5 + 432) & 0xFFFFFFFF, 0, 224);
do {
$t0 = __loadI64($l0 + 6672);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 6336);
$l6 = $l3;
$t4 = !__ltu64($l6, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 6328);
$l7 = __mul32($l3, 920);
$l3 = ($t5 + $l7) & 0xFFFFFFFF;
$t6 = __loadF64($l3 + 824);
$t7 = __loadF64($l3 + 856);
F743::run(($l5 + 928) & 0xFFFFFFFF, $l3, $t6, $t7);
$l8 = ($l0 + 6688) & 0xFFFFFFFF;
$l9 = ($l0 + 5832) & 0xFFFFFFFF;
$l10 = ((($l5 + 432) & 0xFFFFFFFF) + 176) & 0xFFFFFFFF;
$l11 = ((($l5 + 432) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF;
$l12 = ((($l5 + 432) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l13 = ((($l5 + 432) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l14 = ($l5 + 160) & 0xFFFFFFFF;
$l15 = ((($l5 + 48) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l5 + 704) & 0xFFFFFFFF) + 176) & 0xFFFFFFFF;
$l17 = ((($l5 + 704) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF;
$l18 = ((($l5 + 704) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l19 = ((($l5 + 704) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$t8 = F744::run(($l5 + 928) & 0xFFFFFFFF);
$l20 = $t8;
$l21 = $l4 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l2 === 0);
if ($t9) { break 3; }
do {
do {
$t10 = __loadI64($l0 + 6672);
$l22 = $t10;
$t11 = __loadI32($l1);
$l3 = $t11;
$l23 = $l3;
$t12 = !__ltu64($l23, $l22);
if ($t12) { break 1; }
$t13 = __loadI32($l0 + 6664);
$l24 = $t13;
$l4 = __mul32($l3, 232);
$l25 = ($l24 + $l4) & 0xFFFFFFFF;
$t14 = __loadI328U($l25);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
$t16 = $l21;
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 6880);
$l26 = ($t17 + 1) & 0xFFFFFFFF;
$t18 = ($l26 === 0);
if ($t18) { break 2; }
__storeI32($l0 + 6880, $l26);
do {
do {
$t19 = __loadI64($l0 + 6680);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$l27 = 0;
__storeI328($l25, 0);
break 2;
} while (false);
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l22);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l24);
F745::run(($l5 + 1080) & 0xFFFFFFFF, $l22, $l22);
$t21 = __loadI32($l5 + 1080);
$l24 = $t21;
$t22 = __loadI64($l5 + 1088);
$l22 = $t22;
$t23 = __loadI64($l5 + 1096);
$l28 = $t23;
__storeI64($l0 + 6680, $l28);
__storeI64($l0 + 6672, $l22);
__storeI32($l0 + 6668, 0);
__storeI32($l0 + 6664, $l24);
$l25 = ($l24 + $l4) & 0xFFFFFFFF;
$t24 = __loadI328U($l25);
$l27 = $t24;
__storeI328($l25, 0);
$t25 = ($l27 === 0);
if ($t25) { break 2; }
$l27 = (int)(($l28 === 0));
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 704) & 0xFFFFFFFF, ((($l24 + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 224);
do {
$t26 = __loadI32($l5 + 908);
$t27 = ($l26 === $t26);
if ($t27) { break 1; }
do {
$t28 = __loadI328U($l5 + 924);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$t30 = __loadI32($l5 + 912);
$t31 = ($t30 === 4294967295);
if ($t31) { break 1; }
$t32 = __loadI64($l19 + 16);
$l28 = $t32;
__storeI64($l5 + 696, $l28);
$t33 = __loadI64($l19 + 8);
__storeI64($l5 + 688, $t33);
$t34 = __loadI64($l19);
__storeI64($l5 + 680, $t34);
do {
do {
$t35 = ($l28 > 0);
if ($t35) { break 1; }
$t36 = ($l28 !== -5764607523034234880);
if ($t36) { break 2; }
} while (false);
F73::run(($l5 + 680) & 0xFFFFFFFF);
$t37 = __loadI64($l5 + 696);
$l28 = $t37;
} while (false);
$t38 = __loadI328U($l5 + 922);
F746::run(($l5 + 24) & 0xFFFFFFFF, $t38, $l26);
$t39 = __loadI64($l5 + 40);
$l29 = $t39;
__storeI64($l5 + 424, $l29);
$t40 = __loadI64($l5 + 32);
$l30 = $t40;
__storeI64($l5 + 416, $l30);
$t41 = __loadI32($l5 + 28);
$l31 = $t41;
__storeI32($l5 + 412, $l31);
$t42 = __loadI32($l5 + 24);
$l25 = $t42;
__storeI32($l5 + 408, $l25);
do {
do {
$t43 = __loadI64($l5 + 688);
$t44 = ((int)(($l28 !== (PHP_INT_MIN)))) & ((int)((($l28 | $t43) !== 0)));
if ($t44) { break 1; }
$t45 = __ltu64(-6917529027641081857, $l29);
if ($t45) { break 1; }
__storeI64($l5 + 696, $l29);
__storeI64($l5 + 688, $l30);
__storeI32($l5 + 684, $l31);
__storeI32($l5 + 680, $l25);
break 2;
} while (false);
$l31 = (int)(($l29 < -6917529027641081856));
F92::run(($l5 + 680) & 0xFFFFFFFF, ($l31) ? (($l5 + 408) & 0xFFFFFFFF) : $l25, ($l31) ? ((__shru64($l29, 56)) & 31) : $l30, 1530653211);
$t46 = ($l29 < 1);
if ($t46) { break 1; }
$t47 = __loadI64($l5 + 424);
$t48 = ($t47 < 1);
if ($t48) { break 1; }
F64::run(($l5 + 408) & 0xFFFFFFFF);
} while (false);
$t49 = __loadI32($l5 + 832);
$t50 = __loadI64($l5 + 848);
$l28 = $t50;
$l25 = (int)(($l28 < -6917529027641081856));
$t51 = __loadI64($l5 + 840);
F92::run(($l5 + 680) & 0xFFFFFFFF, ($l25) ? $l18 : $t49, ($l25) ? ((__shru64($l28, 56)) & 31) : $t51, 1530653211);
$t52 = __loadI64($l0 + 6336);
$l28 = $t52;
$t53 = !__ltu64($l6, $l28);
if ($t53) { break 5; }
$t54 = __loadI32($l5 + 912);
$l25 = $t54;
$t55 = __loadI64($l5 + 680);
__storeI64($l15, $t55);
$t56 = __loadI64($l5 + 688);
__storeI64($l15 + 8, $t56);
$t57 = __loadI64($l5 + 696);
__storeI64($l15 + 16, $t57);
__storeI32($l5 + 48, $l25);
$t58 = __loadI32($l0 + 6328);
$l25 = $t58;
do {
$t59 = __loadI64($l0 + 6344);
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l28);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l25);
F561::run(($l5 + 1080) & 0xFFFFFFFF, $l28, $l28, 1530653211);
$t61 = __loadI32($l5 + 1080);
$l25 = $t61;
$t62 = __loadI64($l5 + 1088);
$l28 = $t62;
$t63 = __loadI64($l5 + 1096);
__storeI64($l0 + 6344, $t63);
__storeI64($l0 + 6336, $l28);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l25);
} while (false);
F747::run(((($l25 + $l7) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t64 = __loadI328U($l5 + 925);
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
$t66 = __loadI32($l5 + 916);
$t67 = ($t66 === 4294967295);
if ($t67) { break 1; }
$t68 = __loadI64($l17 + 16);
$l28 = $t68;
__storeI64($l5 + 672, $l28);
$t69 = __loadI64($l17 + 8);
__storeI64($l5 + 664, $t69);
$t70 = __loadI64($l17);
__storeI64($l5 + 656, $t70);
do {
do {
$t71 = ($l28 > 0);
if ($t71) { break 1; }
$t72 = ($l28 !== -5764607523034234880);
if ($t72) { break 2; }
} while (false);
F73::run(($l5 + 656) & 0xFFFFFFFF);
$t73 = __loadI64($l5 + 672);
$l28 = $t73;
} while (false);
$t74 = __loadI328U($l5 + 923);
F746::run($l5, $t74, $l26);
$t75 = __loadI64($l5 + 16);
$l29 = $t75;
__storeI64($l5 + 400, $l29);
$t76 = __loadI64($l5 + 8);
$l30 = $t76;
__storeI64($l5 + 392, $l30);
$t77 = __loadI32($l5 + 4);
$l31 = $t77;
__storeI32($l5 + 388, $l31);
$t78 = __loadI32($l5);
$l25 = $t78;
__storeI32($l5 + 384, $l25);
do {
do {
$t79 = __loadI64($l5 + 664);
$t80 = ((int)(($l28 !== (PHP_INT_MIN)))) & ((int)((($l28 | $t79) !== 0)));
if ($t80) { break 1; }
$t81 = __ltu64(-6917529027641081857, $l29);
if ($t81) { break 1; }
__storeI64($l5 + 672, $l29);
__storeI64($l5 + 664, $l30);
__storeI32($l5 + 660, $l31);
__storeI32($l5 + 656, $l25);
break 2;
} while (false);
$l31 = (int)(($l29 < -6917529027641081856));
F92::run(($l5 + 656) & 0xFFFFFFFF, ($l31) ? (($l5 + 384) & 0xFFFFFFFF) : $l25, ($l31) ? ((__shru64($l29, 56)) & 31) : $l30, 1530653211);
$t82 = ($l29 < 1);
if ($t82) { break 1; }
$t83 = __loadI64($l5 + 400);
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F64::run(($l5 + 384) & 0xFFFFFFFF);
} while (false);
$t85 = __loadI32($l5 + 880);
$t86 = __loadI64($l5 + 896);
$l28 = $t86;
$l25 = (int)(($l28 < -6917529027641081856));
$t87 = __loadI64($l5 + 888);
F92::run(($l5 + 656) & 0xFFFFFFFF, ($l25) ? $l16 : $t85, ($l25) ? ((__shru64($l28, 56)) & 31) : $t87, 1530653211);
$t88 = __loadI64($l0 + 6336);
$l28 = $t88;
$t89 = !__ltu64($l6, $l28);
if ($t89) { break 6; }
$t90 = __loadI32($l5 + 916);
$l25 = $t90;
$t91 = __loadI64($l5 + 656);
__storeI64($l15, $t91);
$t92 = __loadI64($l5 + 664);
__storeI64($l15 + 8, $t92);
$t93 = __loadI64($l5 + 672);
__storeI64($l15 + 16, $t93);
__storeI32($l5 + 48, $l25);
$t94 = __loadI32($l0 + 6328);
$l25 = $t94;
do {
$t95 = __loadI64($l0 + 6344);
$t96 = ($t95 !== 0);
if ($t96) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l28);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l25);
F561::run(($l5 + 1080) & 0xFFFFFFFF, $l28, $l28, 1530653211);
$t97 = __loadI32($l5 + 1080);
$l25 = $t97;
$t98 = __loadI64($l5 + 1088);
$l28 = $t98;
$t99 = __loadI64($l5 + 1096);
__storeI64($l0 + 6344, $t99);
__storeI64($l0 + 6336, $l28);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l25);
} while (false);
F747::run(((($l25 + $l7) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 908, $l26);
} while (false);
__copy($__bloodpdfEngineM, $l14, ($l5 + 704) & 0xFFFFFFFF, 224);
$t100 = !__ltu64($l23, $l22);
if ($t100) { break 5; }
do {
$t101 = ($l27 === 0);
if ($t101) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l22);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l24);
F745::run(($l5 + 1080) & 0xFFFFFFFF, $l22, $l22);
$t102 = __loadI32($l5 + 1080);
$l24 = $t102;
$t103 = __loadI64($l5 + 1088);
$l22 = $t103;
$t104 = __loadI64($l5 + 1096);
__storeI64($l0 + 6680, $t104);
__storeI64($l0 + 6672, $l22);
__storeI32($l0 + 6668, 0);
__storeI32($l0 + 6664, $l24);
} while (false);
do {
$l24 = ($l24 + $l4) & 0xFFFFFFFF;
$t105 = __loadI328U($l24);
$t106 = ($t105 !== 1);
if ($t106) { break 1; }
F748::run($l24);
} while (false);
__storeI328($l24, 1);
__copy($__bloodpdfEngineM, ($l24 + 1) & 0xFFFFFFFF, ($l5 + 153) & 0xFFFFFFFF, 231);
$t107 = __loadI64($l0 + 6672);
$l22 = $t107;
} while (false);
$t108 = !__ltu64($l23, $l22);
if ($t108) { break 5; }
do {
do {
$t109 = __loadI32($l0 + 6664);
$l26 = $t109;
$l24 = ($l26 + $l4) & 0xFFFFFFFF;
$t110 = __loadI328U($l24);
$t111 = $t110;
if ($t111) { break 1; }
$l32 = 0.0;
break 2;
} while (false);
$t112 = F749::run(($l24 + 8) & 0xFFFFFFFF, $l9);
$l32 = $t112;
} while (false);
$t113 = __loadI64($l0 + 6336);
$l23 = $t113;
$t114 = !__ltu64($l6, $l23);
if ($t114) { break 6; }
$t115 = __loadI32($l0 + 6328);
$l25 = $t115;
$l24 = ($l25 + $l7) & 0xFFFFFFFF;
$t116 = __loadF64((($l24 + 896) & 0xFFFFFFFF));
$l32 = $l32 + $t116;
do {
$t117 = __loadI328U($l5 + 992);
$t118 = ($t117 !== 1);
if ($t118) { break 1; }
$t119 = __loadI64((($l24 + 744) & 0xFFFFFFFF));
$t120 = ($t119 === 0);
if ($t120) { break 1; }
$t121 = __loadF64($l5 + 1000);
$t122 = (((int)(($l32 > ($t121 + (0.5))))) === 0);
if ($t122) { break 1; }
$t123 = F74::run($l8, 4, 1530653211);
__storeI32($t123, $l3);
break 9;
} while (false);
do {
$t124 = __loadI64($l0 + 6680);
$t125 = ($t124 !== 0);
if ($t125) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l22);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l26);
F745::run(($l5 + 1080) & 0xFFFFFFFF, $l22, $l22);
$t126 = __loadI32($l5 + 1080);
$l26 = $t126;
$t127 = __loadI64($l5 + 1088);
$l22 = $t127;
$t128 = __loadI64($l5 + 1096);
__storeI64($l0 + 6680, $t128);
__storeI64($l0 + 6672, $l22);
__storeI32($l0 + 6668, 0);
__storeI32($l0 + 6664, $l26);
} while (false);
$l3 = ($l26 + $l4) & 0xFFFFFFFF;
$t129 = __loadI328U($l3);
$l4 = $t129;
__storeI328($l3, 0);
$t130 = ($l4 === 0);
if ($t130) { break 8; }
__copy($__bloodpdfEngineM, ($l5 + 432) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 224);
do {
$t131 = __loadI64($l5 + 552);
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F64::run($l13);
} while (false);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
do {
$t133 = __loadI64($l5 + 576);
$t134 = ($t133 < 1);
if ($t134) { break 1; }
F64::run($l12);
} while (false);
__storeI64($l12 + 16, 0);
__storeI64($l12 + 8, 0);
__storeI64($l12, 0);
do {
$t135 = __loadI64($l5 + 600);
$t136 = ($t135 < 1);
if ($t136) { break 1; }
F64::run($l11);
} while (false);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
$t137 = __loadI64($l5 + 624);
$t138 = ($t137 < 1);
if ($t138) { break 7; }
F64::run($l10);
break 7;
} while (false);
F45::run(765326605, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
$t139 = __loadI32((($l24 + 912) & 0xFFFFFFFF));
$l4 = ($t139 + 1) & 0xFFFFFFFF;
$t140 = ($l4 === 0);
if ($t140) { break 2; }
$l24 = 0;
do {
$t141 = __loadI64($l0 + 6344);
$t142 = ($t141 !== 0);
if ($t142) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l23);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l25);
F561::run(($l5 + 1080) & 0xFFFFFFFF, $l23, $l23, 1530653211);
$t143 = __loadI32($l5 + 1080);
$l25 = $t143;
$t144 = __loadI64($l5 + 1088);
$l23 = $t144;
$t145 = __loadI64($l5 + 1096);
$l22 = $t145;
__storeI64($l0 + 6344, $l22);
__storeI64($l0 + 6336, $l23);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l25);
$l24 = (int)(($l22 === 0));
} while (false);
$l3 = ($l25 + $l7) & 0xFFFFFFFF;
__storeF64((($l3 + 896) & 0xFFFFFFFF), $l32);
__storeI32((($l3 + 912) & 0xFFFFFFFF), $l4);
__storeF64((($l3 + 888) & 0xFFFFFFFF), $l20 + $l32);
$t146 = __loadI328U($l5 + 648);
$l4 = $t146;
$t147 = F74::run(($l3 + 760) & 0xFFFFFFFF, 1, 2263002861);
__storeI328($t147, $l4);
$t148 = !__ltu64($l6, $l23);
if ($t148) { break 4; }
__copy($__bloodpdfEngineM, ($l5 + 48) & 0xFFFFFFFF, ($l5 + 432) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l5 + 432) & 0xFFFFFFFF, 0, 104);
do {
$t149 = ($l24 === 0);
if ($t149) { break 1; }
__storeI64($l5 + 1096, 0);
__storeI64($l5 + 1088, $l23);
__storeI32($l5 + 1084, 0);
__storeI32($l5 + 1080, $l25);
F561::run(($l5 + 1080) & 0xFFFFFFFF, $l23, $l23, 1530653211);
$t150 = __loadI32($l5 + 1080);
$l25 = $t150;
$t151 = __loadI64($l5 + 1088);
$l22 = $t151;
$t152 = __loadI64($l5 + 1096);
__storeI64($l0 + 6344, $t152);
__storeI64($l0 + 6336, $l22);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l25);
} while (false);
$t153 = F74::run(((($l25 + $l7) & 0xFFFFFFFF) + 736) & 0xFFFFFFFF, 104, 2263002861);
__copy($__bloodpdfEngineM, $t153, ($l5 + 48) & 0xFFFFFFFF, 104);
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F45::run(765326605, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(765326605, 287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1104) & 0xFFFFFFFF;
}
}
