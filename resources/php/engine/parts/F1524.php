<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1524 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = ($l4 <= (0.0));
if ($t0) { break 1; }
do {
$t1 = __loadI64($l0 + 264);
$t2 = __loadI32($l2 + 84);
$l6 = $t2;
$t3 = !__ltu64($l6, $t1);
if ($t3) { break 1; }
$l7 = 0.0;
do {
$t4 = __loadI32($l0 + 256);
$t5 = __loadI328U((($t4 + (__mul32($l6, 2936))) & 0xFFFFFFFF) + 2851);
$t6 = (($t5 & 28) === 4);
if ($t6) { break 1; }
$t7 = F1213::run($l3, $l4);
$l7 = $t7;
} while (false);
do {
$t8 = __loadI64($l0 + 2016);
$t9 = __loadI32($l2 + 88);
$l3 = $t9;
$t10 = !__ltu64($l3, $t8);
if ($t10) { break 1; }
$t11 = __loadF64($l2 + 24);
$l8 = $l4 + $t11;
$t12 = __loadI32($l0 + 2008);
$l3 = ($t12 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t13 = __loadF64($l3 + 64);
$l9 = $t13;
$t14 = __loadF64($l3 + 80);
$l10 = ($l8 - $l9) - $t14;
$l11 = (__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10;
$l6 = (int)(($l10 > (0.0)));
$t15 = __loadF64($l2 + 8);
$l12 = $t15;
do {
do {
$t16 = __loadI64($l2 + 40);
$l13 = $t16;
$t17 = (((int)(($l13 === 0))) === 0);
if ($t17) { break 1; }
$l3 = 437376;
break 2;
} while (false);
$t18 = __loadI32($l2 + 32);
$l3 = $t18;
$t19 = __loadI64($l2 + 48);
$t20 = ($t19 !== 0);
if ($t20) { break 1; }
__storeI64($l5 + 40, 0);
__storeI64($l5 + 56, 0);
__storeI64($l5 + 48, $l13);
__storeI32($l5 + 40, $l3);
F353::run(($l5 + 40) & 0xFFFFFFFF, $l13, $l13, 3825989153);
$t21 = __loadI32($l5 + 40);
$l3 = $t21;
__storeI32($l2 + 32, $l3);
$t22 = __loadI64($l5 + 48);
__storeI64($l2 + 40, $t22);
$t23 = __loadI64($l5 + 56);
__storeI64($l2 + 48, $t23);
} while (false);
$l10 = ($l6) ? $l11 : (0.0);
$l14 = $l9 + $l12;
$l15 = $l4 * (0.5);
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
do {
do {
do {
do {
do {
do {
do {
$t24 = ($l13 === 0);
if ($t24) { break 1; }
do {
$t25 = __loadI64($l0 + 264);
$t26 = __loadI32((($l3 + 84) & 0xFFFFFFFF));
$l6 = $t26;
$t27 = !__ltu64($l6, $t25);
if ($t27) { break 1; }
$t28 = __loadI32($l0 + 256);
$l6 = ($t28 + (__mul32($l6, 2936))) & 0xFFFFFFFF;
$t29 = __loadI328U($l6 + 2852);
$t30 = (($t29 & 6) !== 2);
if ($t30) { break 1; }
$t31 = __loadI328U((($l6 + 1240) & 0xFFFFFFFF));
$l16 = $t31;
$t32 = ($l16 === 2);
if ($t32) { break 9; }
do {
$t33 = ($l16 !== 3);
if ($t33) { break 1; }
$t34 = __loadF64((($l6 + 1232) & 0xFFFFFFFF));
$t35 = ($t34 != (0.0));
if ($t35) { break 10; }
} while (false);
$l17 = 1;
do {
$l18 = ($l6 + 1288) & 0xFFFFFFFF;
$t36 = __loadI328U($l18);
$l19 = $t36;
$t37 = ($l19 === 2);
if ($t37) { break 1; }
do {
$t38 = ($l19 !== 3);
if ($t38) { break 1; }
$t39 = __loadF64((($l6 + 1280) & 0xFFFFFFFF));
$t40 = ($t39 != (0.0));
if ($t40) { break 2; }
} while (false);
$t41 = __loadI328U((($l6 + 1360) & 0xFFFFFFFF));
$l19 = $t41;
$t42 = ($l19 === 2);
if ($t42) { break 1; }
do {
$t43 = ($l19 !== 3);
if ($t43) { break 1; }
$t44 = __loadF64((($l6 + 1352) & 0xFFFFFFFF));
$t45 = ($t44 != (0.0));
if ($t45) { break 2; }
} while (false);
$t46 = __loadI328U((($l6 + 1432) & 0xFFFFFFFF));
$l19 = $t46;
$t47 = ($l19 === 2);
if ($t47) { break 1; }
do {
$t48 = ($l19 !== 3);
if ($t48) { break 1; }
$t49 = __loadF64((($l6 + 1424) & 0xFFFFFFFF));
$t50 = ($t49 != (0.0));
if ($t50) { break 2; }
} while (false);
$t51 = __loadI328U((($l6 + 1456) & 0xFFFFFFFF));
$l19 = $t51;
$t52 = ($l19 === 2);
if ($t52) { break 1; }
$t53 = __loadF64((($l6 + 1448) & 0xFFFFFFFF));
$l17 = ((int)(($l19 === 3))) & ((int)(($t53 != (0.0))));
} while (false);
$t54 = $l16;
if ($t54) { break 8; }
$t55 = __loadI328U($l18);
$t56 = $t55;
if ($t56) { break 8; }
$t57 = ($l17 === 0);
if ($t57) { break 6; }
$t58 = __loadI64($l0 + 2016);
$t59 = __loadI32((($l3 + 88) & 0xFFFFFFFF));
$l16 = $t59;
$t60 = !__ltu64($l16, $t58);
if ($t60) { break 3; }
$t61 = __loadI32($l0 + 2008);
$l16 = ($t61 + (__mul32($l16, 96))) & 0xFFFFFFFF;
$t62 = __loadF64($l16 + 32);
$l11 = $t62;
$t63 = __loadF64($l16 + 48);
$l12 = $t63;
$t64 = __loadF64($l16 + 64);
$l20 = $t64;
$t65 = __loadF64($l16 + 80);
$l21 = $t65;
$l9 = (($l11 + $l12) + $l20) + $l21;
$t66 = __loadI328U((($l6 + 1360) & 0xFFFFFFFF));
$t67 = ($t66 === 0);
if ($t67) { break 4; }
F197::run(($l5 + 24) & 0xFFFFFFFF, ($l6 + 1344) & 0xFFFFFFFF, $l10);
do {
$t68 = __loadI64($l5 + 24);
$t69 = ($t68 !== 1);
if ($t69) { break 1; }
$t70 = __loadI328U((($l6 + 2853) & 0xFFFFFFFF));
$t71 = __loadI64($l5 + 32);
$t72 = F1056::run($t70, \unpack('e', \pack('q', $t71))[1], $l11, $l12, $l20, $l21);
$t73 = F1103::run($l6, $t72, $l10, $l11, $l12, $l20, $l21);
$l9 = $l9 + $t73;
$t74 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l22 = $t74;
break 6;
} while (false);
$t75 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l22 = $t75;
$l9 = $l22;
break 5;
} while (false);
$t76 = ($l7 > (0.0));
if ($t76) { break 6; }
break 15;
} while (false);
do {
$t77 = (((int)(($l7 > (0.0)))) === 0);
if ($t77) { break 1; }
$l3 = ($l0 + 1632) & 0xFFFFFFFF;
$t78 = __loadI6416U($l2 + 100);
$l13 = $t78;
$t79 = __loadI6432U($l2 + 96);
$l23 = $t79;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = ($l13 === 0);
if ($t80) { break 2; }
F362::run($l3, $l23, 0.0, $l7);
$l13 = __add64($l13, -1);
$l23 = __add64($l23, 1);
continue 1;
}
} while (false);
__storeF64($l2 + 24, $l8);
F960::run($l0, $l1, $l2);
break 18;
} while (false);
F41::run(1912994576, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t81 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l22 = $t81;
$l24 = $l22 - $l9;
$t82 = F1103::run($l6, (($l24 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l24))[1]) & 9223372036854775807))) ? (0.0) : $l24) : (0.0), $l10, $l11, $l12, $l20, $l21);
$l9 = $l9 + $t82;
} while (false);
$t83 = (((int)(((\abs(($l9 - $l22))) > (0.01)))) === 0);
if ($t83) { break 1; }
F1704::run($l0, $l1, $l3, $l9);
} while (false);
$t84 = (((int)(($l7 > (0.0)))) === 0);
if ($t84) { break 10; }
} while (false);
F171::run($l0, $l3, 0.0, $l7);
break 9;
} while (false);
$t85 = ($l17 === 0);
if ($t85) { break 2; }
} while (false);
$l25 = (int)(($l16 === 0));
$t86 = __loadI64($l0 + 2016);
$t87 = __loadI32((($l3 + 88) & 0xFFFFFFFF));
$l16 = $t87;
$t88 = !__ltu64($l16, $t86);
if ($t88) { break 2; }
$l17 = ($l6 + 1224) & 0xFFFFFFFF;
$t89 = __loadI32($l0 + 2008);
$l16 = ($t89 + (__mul32($l16, 96))) & 0xFFFFFFFF;
$t90 = __loadF64($l16 + 16);
$t91 = __loadI328U((($l6 + 1528) & 0xFFFFFFFF));
$l18 = $t91;
$l12 = ($l18) ? $t90 : (0.0);
$t92 = __loadF64($l16);
$t93 = __loadI328U((($l6 + 1480) & 0xFFFFFFFF));
$l19 = $t93;
$l20 = ($l19) ? $t92 : (0.0);
$t94 = __loadF64($l16 + 32);
$l11 = $t94;
$t95 = __loadF64($l16 + 48);
$l21 = $t95;
$t96 = __loadF64($l16 + 64);
$l22 = $t96;
$t97 = __loadF64($l16 + 80);
$l24 = $t97;
$l9 = (($l11 + $l21) + $l22) + $l24;
do {
$t98 = __loadI328U((($l6 + 1360) & 0xFFFFFFFF));
$t99 = ($t98 === 0);
if ($t99) { break 1; }
F197::run(($l5 + 8) & 0xFFFFFFFF, ($l6 + 1344) & 0xFFFFFFFF, $l10);
do {
$t100 = __loadI64($l5 + 8);
$t101 = ($t100 !== 1);
if ($t101) { break 1; }
$t102 = __loadI328U((($l6 + 2853) & 0xFFFFFFFF));
$t103 = __loadI64($l5 + 16);
$t104 = F1056::run($t102, \unpack('e', \pack('q', $t103))[1], $l11, $l21, $l22, $l24);
$t105 = F1103::run($l6, $t104, $l10, $l11, $l21, $l22, $l24);
$l9 = $l9 + $t105;
break 8;
} while (false);
$t106 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l9 = $t106;
break 7;
} while (false);
$t107 = $l25;
if ($t107) { break 5; }
$t108 = __loadI328U((($l6 + 1288) & 0xFFFFFFFF));
$t109 = ($t108 === 0);
if ($t109) { break 5; }
$t110 = F934::run($l17, $l10);
$t111 = F934::run(($l6 + 1272) & 0xFFFFFFFF, $l10);
$l26 = (((($l10 - $t110) - $t111) - $l20) - $l12) - $l9;
$t112 = F1103::run($l6, (($l26 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l26))[1]) & 9223372036854775807))) ? (0.0) : $l26) : (0.0), $l10, $l11, $l21, $l22, $l24);
$l9 = $l9 + $t112;
break 6;
} while (false);
$t113 = __loadI328U($l18);
$l17 = $t113;
$t114 = ($l16 === 0);
if ($t114) { break 2; }
$t115 = (($l17 & 255) === 0);
if ($t115) { break 6; }
do {
$t116 = __loadI328U((($l6 + 1360) & 0xFFFFFFFF));
$t117 = $t116;
if ($t117) { break 1; }
$t118 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
F1704::run($l0, $l1, $l3, $l4 + $t118);
break 7;
} while (false);
$t119 = __loadI328U((($l6 + 1480) & 0xFFFFFFFF));
$t120 = $t119;
if ($t120) { break 6; }
$t121 = __loadI328U((($l6 + 1528) & 0xFFFFFFFF));
$t122 = $t121;
if ($t122) { break 3; }
F171::run($l0, $l3, 0.0, $l15);
break 6;
} while (false);
F41::run(1912994576, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t123 = (($l17 & 255) === 0);
if ($t123) { break 4; }
} while (false);
F171::run($l0, $l3, 0.0, $l4);
break 3;
} while (false);
do {
do {
$t124 = __loadI328U((($l6 + 1432) & 0xFFFFFFFF));
$l16 = $t124;
$t125 = ($l16 === 2);
if ($t125) { break 1; }
do {
$t126 = ($l16 !== 3);
if ($t126) { break 1; }
$t127 = __loadF64((($l6 + 1424) & 0xFFFFFFFF));
$t128 = ($t127 != (0.0));
if ($t128) { break 2; }
} while (false);
$t129 = __loadI328U((($l6 + 1456) & 0xFFFFFFFF));
$l16 = $t129;
$t130 = ($l16 === 2);
if ($t130) { break 1; }
$t131 = ($l16 !== 3);
if ($t131) { break 2; }
$t132 = __loadF64((($l6 + 1448) & 0xFFFFFFFF));
$t133 = ($t132 == (0.0));
if ($t133) { break 2; }
} while (false);
$t134 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l26 = $t134 - $l9;
$t135 = F1103::run($l6, (($l26 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l26))[1]) & 9223372036854775807))) ? (0.0) : $l26) : (0.0), $l10, $l11, $l21, $l22, $l24);
$l9 = $l9 + $t135;
break 2;
} while (false);
$t136 = __loadF64((($l3 + 24) & 0xFFFFFFFF));
$l9 = $t136;
} while (false);
do {
$l16 = ($l3 + 24) & 0xFFFFFFFF;
$t137 = __loadF64($l16);
$l11 = $t137;
$t138 = (((int)(((\abs(($l9 - $l11))) > (0.01)))) === 0);
if ($t138) { break 1; }
F1704::run($l0, $l1, $l3, $l9);
$t139 = __loadF64($l16);
$l11 = $t139;
} while (false);
$t140 = F1797::run($l17, ($l6 + 1272) & 0xFFFFFFFF, (int)(($l19 === 0)), (int)(($l18 === 0)), $l20, $l12, $l14, $l10, $l11, 0, 0.0, 0.0);
$t141 = __loadF64((($l3 + 8) & 0xFFFFFFFF));
$l9 = $t140 - $t141;
$t142 = (((int)(((\abs($l9)) > (0.001)))) === 0);
if ($t142) { break 1; }
F171::run($l0, $l3, 0.0, $l9);
} while (false);
$l13 = __add64($l13, -1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1912994576, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1912994576, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
