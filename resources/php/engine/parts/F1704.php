<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1704 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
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
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 1880) & 0xFFFFFFFF;
$t0 = __loadI32($l0 + 2808);
$t1 = __loadI64($l0 + 2816);
$l6 = $t1;
F175::run(($l4 + 72) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 437376 : $t0, $l6);
$t2 = __loadF64($l2 + 24);
$l7 = $t2;
__storeF64($l2 + 24, $l3);
$t3 = __loadF64($l4 + 88);
__storeF64($l4 + 56, $t3);
$t4 = __loadF64($l4 + 80);
__storeF64($l4 + 48, $t4);
$t5 = __loadF64($l4 + 72);
__storeF64($l4 + 40, $t5);
$l8 = $l3 - $l7;
$t6 = __loadF64($l4 + 96);
$l3 = $l8 + $t6;
__storeF64($l4 + 64, (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
F253::run($l2, ($l4 + 40) & 0xFFFFFFFF, $l5, ($l0 + 2808) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t7 = ($l8 == (0.0));
if ($t7) { break 1; }
$t8 = __loadI64($l0 + 264);
$t9 = __loadI32($l2 + 84);
$l9 = $t9;
$t10 = !__ltu64($l9, $t8);
if ($t10) { break 2; }
$t11 = __loadI32($l0 + 256);
$l9 = ($t11 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t12 = __loadI64((($l9 + 2416) & 0xFFFFFFFF));
$l6 = $t12;
$t13 = __loadI64((($l9 + 2408) & 0xFFFFFFFF));
$t14 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t13) === 0);
if ($t14) { break 1; }
F960::run($l0, $l1, $l2);
} while (false);
$t15 = ($l8 <= (0.01));
if ($t15) { break 8; }
$t16 = __loadI328U($l2 + 102);
$t17 = (($t16 & 255) !== 4);
if ($t17) { break 8; }
$t18 = __loadI64($l0 + 264);
$l10 = $t18;
$t19 = __loadI32($l2 + 84);
$l9 = $t19;
$t20 = !__ltu64($l9, $l10);
if ($t20) { break 8; }
$t21 = __loadI64($l2 + 40);
$l11 = $t21;
$t22 = ($l11 === 0);
if ($t22) { break 8; }
do {
$t23 = __loadI32($l0 + 256);
$l12 = $t23;
$l13 = ($l12 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t24 = __loadI328U($l13 + 2886);
$t25 = ($t24 <= 1);
if ($t25) { break 1; }
$t26 = __loadI32($l0 + 2808);
$t27 = __loadI64($l0 + 2816);
$l6 = $t27;
F175::run(($l4 + 72) & 0xFFFFFFFF, $l2, $l5, (($l6 === 0)) ? 437376 : $t26, $l6);
$t28 = __loadF64($l4 + 96);
$l14 = $t28;
$t29 = __loadI32($l0 + 2008);
$l15 = $t29;
$t30 = __loadI64($l0 + 2016);
$l16 = $t30;
$l17 = 0;
$l6 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = __loadI32($l2 + 32);
$l9 = ((($t31 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l9;
$t32 = ($l11 === $l6);
if ($t32) { break 10; }
$t33 = __loadI32($l5);
$l24 = $t33;
$t34 = !__ltu64($l24, $l10);
if ($t34) { break 5; }
$l6 = __add64($l6, 1);
$l9 = ($l5 + 104) & 0xFFFFFFFF;
$l24 = ($l12 + (__mul32($l24, 2936))) & 0xFFFFFFFF;
$t35 = __loadI328U($l24 + 2852);
$t36 = (($t35 & 6) === 2);
if ($t36) { continue 1; }
break;
}
do {
$t37 = __loadI328U((($l24 + 1480) & 0xFFFFFFFF));
$t38 = $t37;
if ($t38) { break 1; }
$l18 = __add64($l18, 1);
$t39 = ($l18 === 0);
if ($t39) { break 6; }
} while (false);
do {
$t40 = __loadI328U((($l24 + 1528) & 0xFFFFFFFF));
$t41 = $t40;
if ($t41) { break 1; }
$l18 = __add64($l18, 1);
$t42 = ($l18 === 0);
if ($t42) { break 7; }
} while (false);
$l3 = 0.0;
do {
$l5 = ($l5 + 4294967212) & 0xFFFFFFFF;
$t43 = __loadI328U($l5 + 102);
$t44 = ($t43 === 14);
if ($t44) { break 1; }
$t45 = __loadF64($l24 + 2680);
$l3 = $t45;
} while (false);
$t46 = __loadI32($l5 + 88);
$l9 = $t46;
$t47 = !__ltu64($l9, $l16);
if ($t47) { break 7; }
$t48 = __loadF64($l5 + 24);
$l9 = ($l15 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t49 = __loadF64($l9 + 32);
$l7 = $t49;
$t50 = __loadF64($l9 + 48);
$l25 = $t50;
$t51 = __loadF64($l9 + 64);
$l26 = $t51;
$t52 = __loadF64($l9 + 80);
$l27 = $t52;
$l28 = (($l7 + $l25) + $l26) + $l27;
$t53 = F1103::run($l24, ($l8 + $t48) - $l28, $l14, $l7, $l25, $l26, $l27);
$l7 = $t53;
do {
$t54 = __ltu64($l19, $l23);
if ($t54) { break 1; }
$t55 = ($l19 === -1);
if ($t55) { break 9; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l22, $l19, $l23, 8, 229264745);
$t56 = __loadI32($l4 + 24);
$l22 = $t56;
$t57 = __loadI64($l4 + 32);
$l23 = $t57;
} while (false);
$l9 = ((($l19 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
__storeF64((($l22 + $l9) & 0xFFFFFFFF), $l3);
$t58 = __loadF64($l5 + 24);
$l7 = ($l28 + $l7) - $t58;
$l7 = (($l7 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l7))[1]) & 9223372036854775807))) ? (0.0) : $l7) : (0.0);
do {
$t59 = __ltu64($l19, $l21);
if ($t59) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l17, $l19, $l21, 8, 229264745);
$t60 = __loadI32($l4 + 8);
$l17 = $t60;
$t61 = __loadI64($l4 + 16);
$l21 = $t61;
} while (false);
$l19 = __add64($l19, 1);
__storeF64((($l17 + $l9) & 0xFFFFFFFF), $l7);
$l20 = $l20 + $l3;
$t62 = __loadI32($l0 + 256);
$l12 = $t62;
$t63 = __loadI64($l0 + 264);
$l10 = $t63;
continue 1;
}
} while (false);
$t64 = __loadI32($l2 + 32);
$l5 = $t64;
do {
$t65 = __loadI64($l2 + 48);
$t66 = (((int)(($t65 === 0))) === 0);
if ($t66) { break 1; }
__storeI64($l4 + 72, 0);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, $l11);
__storeI32($l4 + 72, $l5);
F353::run(($l4 + 72) & 0xFFFFFFFF, $l11, $l11, 229264745);
$t67 = __loadI32($l4 + 72);
$l5 = $t67;
__storeI32($l2 + 32, $l5);
$t68 = __loadI64($l4 + 80);
__storeI64($l2 + 40, $t68);
$t69 = __loadI64($l4 + 88);
__storeI64($l2 + 48, $t69);
} while (false);
$l3 = $l8 * (0.5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l11 === 0);
if ($t70) { break 9; }
do {
$t71 = __loadI64($l0 + 264);
$t72 = __loadI32((($l5 + 84) & 0xFFFFFFFF));
$l9 = $t72;
$t73 = !__ltu64($l9, $t71);
if ($t73) { break 1; }
$t74 = __loadI32($l0 + 256);
$l9 = ($t74 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t75 = __loadI328U($l9 + 2852);
$t76 = (($t75 & 6) === 2);
if ($t76) { break 1; }
$t77 = __loadI328U((($l9 + 1480) & 0xFFFFFFFF));
$t78 = ($t77 === 0);
if ($t78) { break 1; }
$t79 = __loadI328U((($l9 + 1528) & 0xFFFFFFFF));
$t80 = ($t79 === 0);
if ($t80) { break 1; }
do {
do {
do {
$t81 = __loadI328U($l13 + 2889);
$t82 = __loadI328U($l9 + 2890);
$t83 = F1026::run($t81, $t82);
$t84 = $t83 & 255;
if ($t84 === 0) { break 1; } elseif ($t84 === 1) { break 1; } elseif ($t84 === 2) { break 4; } elseif ($t84 === 3) { break 3; } elseif ($t84 === 4) { break 4; } elseif ($t84 === 5) { break 3; } elseif ($t84 === 6) { break 2; } else { break 4; }
} while (false);
$t85 = __loadI328U((($l9 + 1360) & 0xFFFFFFFF));
$t86 = $t85;
if ($t86) { break 3; }
$t87 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
F1704::run($l0, $l1, $l5, $l8 + $t87);
break 3;
} while (false);
F171::run($l0, $l5, 0.0, $l3);
break 2;
} while (false);
F171::run($l0, $l5, 0.0, $l8);
} while (false);
$l11 = __add64($l11, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1642415027, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(114632372, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(114632372, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(114632372, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(114632372, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(114632372, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l25 = $l8;
do {
$t88 = ($l20 > (1.0));
if ($t88) { break 1; }
$l25 = $l8;
$l6 = \unpack('q', \pack('e', $l20))[1];
$t89 = __ltu64(9218868437227405312, ($l6 & 9223372036854775807));
if ($t89) { break 1; }
$l25 = $l8 * ((($l20 < (1.0))) ? $l20 : (\unpack('e', \pack('q', ($l6 | 4607182418800017408)))[1]));
} while (false);
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t90 = (((int)(($l20 > (0.0)))) === 0);
if ($t90) { break 2; }
$l7 = __fdiv($l25, $l20);
$l24 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l5 = ($l22 + $l9) & 0xFFFFFFFF;
$l9 = ($l17 + $l9) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t91 = ($l19 === $l6);
if ($t91) { break 2; }
$l10 = __add64($l6, 1);
do {
do {
$t92 = __loadF64($l5);
$l3 = $t92;
$t93 = (((int)(($l3 > (0.0)))) === 0);
if ($t93) { break 1; }
$t94 = !__ltu64($l6, $l19);
if ($t94) { break 8; }
$t95 = __loadF64($l9);
$l14 = $t95;
$t96 = (($l7 * $l3) > $l14);
if ($t96) { break 2; }
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l6 = $l10;
continue 2;
} while (false);
break;
}
__storeI64($l5, 0);
$l20 = $l20 - $l3;
$l25 = $l25 - $l14;
$l24 = 1;
$l6 = $l10;
continue 2;
} while (false);
break;
}
$t97 = $l24 & 1;
if ($t97) { continue 1; }
break;
}
} while (false);
$l6 = 0;
$t98 = __loadI32($l2 + 32);
$l5 = $t98;
do {
$t99 = __loadI64($l2 + 48);
$t100 = ($t99 !== 0);
if ($t100) { break 1; }
__storeI64($l4 + 72, 0);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, $l11);
__storeI32($l4 + 72, $l5);
F353::run(($l4 + 72) & 0xFFFFFFFF, $l11, $l11, 229264745);
$t101 = __loadI32($l4 + 72);
$l5 = $t101;
__storeI32($l2 + 32, $l5);
$t102 = __loadI64($l4 + 80);
__storeI64($l2 + 40, $t102);
$t103 = __loadI64($l4 + 88);
__storeI64($l2 + 48, $t103);
} while (false);
$l29 = ($l5 + 84) & 0xFFFFFFFF;
$l16 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l29 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t104 = __loadI32($l0 + 256);
$l12 = $t104;
$t105 = __loadI64($l0 + 264);
$l10 = $t105;
$l15 = ($l10 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l9;
do {
do {
$t106 = ($l11 === $l6);
if ($t106) { break 1; }
$t107 = __loadI32($l5);
$l24 = $t107;
$t108 = ($l24 < $l15);
if ($t108) { break 2; }
F41::run(114632372, 274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t109 = ($l21 === 0);
if ($t109) { break 1; }
F70::run($l17);
} while (false);
do {
$t110 = ($l23 === 0);
if ($t110) { break 1; }
F70::run($l22);
} while (false);
$l3 = $l8 - $l3;
$t111 = (((int)(($l3 <= (0.01)))) === 0);
if ($t111) { break 3; }
break 9;
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l5 + 104) & 0xFFFFFFFF;
$l24 = ($l12 + (__mul32($l24, 2936))) & 0xFFFFFFFF;
$t112 = __loadI328U($l24 + 2852);
$t113 = (($t112 & 6) === 2);
if ($t113) { continue 1; }
break;
}
$t114 = ($l16 === $l19);
if ($t114) { break 4; }
$l5 = ($l5 + 4294967212) & 0xFFFFFFFF;
do {
do {
$l9 = ((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t115 = __loadF64((($l22 + $l9) & 0xFFFFFFFF));
$l7 = $t115;
$t116 = (((int)(($l7 > (0.0)))) === 0);
if ($t116) { break 1; }
$l7 = __fdiv(($l25 * $l7), $l20);
break 2;
} while (false);
$l7 = 0.0;
$t117 = __loadF64($l24 + 2680);
$t118 = (((int)(($t117 > (0.0)))) === 0);
if ($t118) { break 1; }
$t119 = __loadI328U($l5 + 102);
$t120 = ($t119 === 14);
if ($t120) { break 1; }
$t121 = __loadF64((($l17 + $l9) & 0xFFFFFFFF));
$l7 = $t121;
} while (false);
$t122 = __loadF64($l5 + 24);
$l14 = $t122;
do {
$t123 = (((int)(($l3 > (0.0)))) === 0);
if ($t123) { break 1; }
F171::run($l0, $l5, 0.0, $l3);
} while (false);
do {
$t124 = (((int)(($l7 > (0.0)))) === 0);
if ($t124) { break 1; }
F1704::run($l0, $l1, $l5, $l7 + $l14);
} while (false);
$l16 = __add64($l16, 1);
$l3 = $l3 + $l7;
continue 2;
} while (false);
break;
}
do {
$t125 = ($l18 === 0);
if ($t125) { break 1; }
$l7 = __u64tof($l18);
do {
do {
$t126 = __loadI64($l2 + 40);
$l19 = $t126;
$t127 = (((int)(($l19 === 0))) === 0);
if ($t127) { break 1; }
$l5 = 437376;
break 2;
} while (false);
$t128 = __loadI32($l2 + 32);
$l5 = $t128;
$t129 = __loadI64($l2 + 48);
$t130 = ($t129 !== 0);
if ($t130) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, $l19);
__storeI32($l4 + 104, $l5);
F353::run(($l4 + 104) & 0xFFFFFFFF, $l19, $l19, 229264745);
$t131 = __loadI32($l4 + 104);
$l5 = $t131;
__storeI32($l2 + 32, $l5);
$t132 = __loadI64($l4 + 112);
__storeI64($l2 + 40, $t132);
$t133 = __loadI64($l4 + 120);
__storeI64($l2 + 48, $t133);
} while (false);
$l7 = __fdiv($l3, $l7);
$l24 = ($l5 + 84) & 0xFFFFFFFF;
$l6 = 0;
$l3 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l24 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l9;
$t134 = ($l19 === $l6);
if ($t134) { break 8; }
$t135 = __loadI32($l5);
$l2 = $t135;
$t136 = !__ltu64($l2, $l10);
if ($t136) { break 6; }
$l6 = __add64($l6, 1);
$l9 = ($l5 + 104) & 0xFFFFFFFF;
$l2 = ($l12 + (__mul32($l2, 2936))) & 0xFFFFFFFF;
$t137 = __loadI328U($l2 + 2852);
$t138 = (($t137 & 6) === 2);
if ($t138) { continue 1; }
break;
}
do {
$t139 = __loadI328U((($l2 + 1480) & 0xFFFFFFFF));
$l3 = ($t139) ? $l3 : ($l7 + $l3);
$t140 = (((int)(($l3 > (0.0)))) === 0);
if ($t140) { break 1; }
F171::run($l0, ($l5 + 4294967212) & 0xFFFFFFFF, 0.0, $l3);
$t141 = __loadI32($l0 + 256);
$l12 = $t141;
$t142 = __loadI64($l0 + 264);
$l10 = $t142;
} while (false);
$t143 = __loadI328U((($l2 + 1528) & 0xFFFFFFFF));
$l3 = ($t143) ? $l3 : ($l7 + $l3);
continue 1;
}
} while (false);
$l7 = __u64tof($l19);
$t144 = __loadI328U($l13 + 2886);
$l9 = $t144;
do {
do {
$t145 = __loadI64($l2 + 40);
$l11 = $t145;
$t146 = (((int)(($l11 === 0))) === 0);
if ($t146) { break 1; }
$l5 = 437376;
break 2;
} while (false);
$t147 = __loadI32($l2 + 32);
$l5 = $t147;
$t148 = __loadI64($l2 + 48);
$t149 = ($t148 !== 0);
if ($t149) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, $l11);
__storeI32($l4 + 104, $l5);
F353::run(($l4 + 104) & 0xFFFFFFFF, $l11, $l11, 229264745);
$t150 = __loadI32($l4 + 104);
$l5 = $t150;
__storeI32($l2 + 32, $l5);
$t151 = __loadI64($l4 + 112);
__storeI64($l2 + 40, $t151);
$t152 = __loadI64($l4 + 120);
__storeI64($l2 + 48, $t152);
} while (false);
$l24 = ($l5 + 84) & 0xFFFFFFFF;
$l20 = $l3 * (0.5);
$l26 = $l7 + (-1.0);
$l8 = __fdiv($l3, $l7);
$l25 = __fdiv($l3, ($l7 + (1.0)));
$l6 = 0;
$l15 = (int)((($l9 & 255) === 3));
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l24 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l9;
$t153 = ($l11 === $l6);
if ($t153) { break 7; }
$t154 = __loadI32($l5);
$l2 = $t154;
$t155 = !__ltu64($l2, $l10);
if ($t155) { break 6; }
$l6 = __add64($l6, 1);
$l9 = ($l5 + 104) & 0xFFFFFFFF;
$t156 = __loadI328U((($l12 + (__mul32($l2, 2936))) & 0xFFFFFFFF) + 2852);
$t157 = (($t156 & 6) === 2);
if ($t157) { continue 1; }
break;
}
$l14 = __u64tof($l16);
$l7 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
$t158 = __loadI328U($l13 + 2888);
$t159 = $t158;
if ($t159 === 0) { break 1; } elseif ($t159 === 1) { break 1; } elseif ($t159 === 2) { break 1; } elseif ($t159 === 3) { break 2; } elseif ($t159 === 4) { break 8; } elseif ($t159 === 5) { break 7; } elseif ($t159 === 6) { break 3; } elseif ($t159 === 7) { break 4; } elseif ($t159 === 8) { break 5; } elseif ($t159 === 9) { break 6; } else { break 1; }
} while (false);
$l7 = $l3;
$t160 = $l15;
if ($t160) { break 6; }
break 7;
} while (false);
$l7 = $l3;
$t161 = ($l15 === 0);
if ($t161) { break 5; }
break 6;
} while (false);
$l7 = $l20;
break 4;
} while (false);
$t162 = !__ltu64(1, $l19);
if ($t162) { break 4; }
$l7 = __fdiv(($l3 * $l14), $l26);
break 3;
} while (false);
$l7 = $l8 * ($l14 + (0.5));
break 2;
} while (false);
$l7 = $l25 * ($l14 + (1.0));
} while (false);
$t163 = (((int)(($l7 > (0.0)))) === 0);
if ($t163) { break 1; }
F171::run($l0, ($l5 + 4294967212) & 0xFFFFFFFF, 0.0, $l7);
$t164 = __loadI32($l0 + 256);
$l12 = $t164;
$t165 = __loadI64($l0 + 264);
$l10 = $t165;
} while (false);
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
F41::run(114632372, 229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(114632372, 298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(114632372, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(114632372, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
