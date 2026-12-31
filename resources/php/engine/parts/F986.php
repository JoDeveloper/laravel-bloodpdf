<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F986 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0.0;
$l20 = 0;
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
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 2784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = __loadI64($l1 + 264);
$l8 = $l3;
$t1 = !__ltu64($l8, $t0);
if ($t1) { break 1; }
do {
do {
do {
$t2 = __loadI32($l1 + 256);
$l9 = ($t2 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
$t3 = __loadI64((($l9 + 2416) & 0xFFFFFFFF));
$l10 = $t3;
$t4 = __loadI64((($l9 + 2408) & 0xFFFFFFFF));
$t5 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t4) === 0);
if ($t5) { break 1; }
$t6 = __loadI64($l9 + 2432);
$l11 = $t6;
break 2;
} while (false);
$t7 = __loadI64($l9 + 2432);
$l11 = $t7;
$l12 = 424;
$l10 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = __add64($l10, 1);
$t8 = ($l11 === $l10);
if ($t8) { break 3; }
$t9 = __loadI32($l9 + 2424);
$l13 = ($t9 + $l12) & 0xFFFFFFFF;
$l12 = ($l12 + 440) & 0xFFFFFFFF;
$t10 = __loadI64($l13);
$l14 = $t10;
$t11 = __loadI64((($l13 + 4294967288) & 0xFFFFFFFF));
$t12 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t11) === 0);
if ($t12) { continue 1; }
break;
}
} while (false);
$l15 = ($l7 + 1528) & 0xFFFFFFFF;
$l16 = ($l7 + 504) & 0xFFFFFFFF;
$l17 = ($l7 + 448) & 0xFFFFFFFF;
$l18 = ($l7 + 552) & 0xFFFFFFFF;
__storeI328($l7 + 1520, 0);
$l19 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$l20 = ($l1 + 2056) & 0xFFFFFFFF;
$l21 = __add64($l11, 1);
$l22 = ((($l7 + 584) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ($l7 + 2764) & 0xFFFFFFFF;
$l24 = ($l7 + 2688) & 0xFFFFFFFF;
$l25 = ((($l7 + 2672) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l26 = ($l7 + 1384) & 0xFFFFFFFF;
$l27 = ((($l7 + 640) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$l28 = ((($l7 + 1080) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$l29 = 4294967292;
$l9 = 4294966856;
$l30 = __mul32($l3, 2936);
$l31 = ($l7 + 578) & 0xFFFFFFFF;
$l32 = ($l7 + 639) & 0xFFFFFFFF;
$l33 = ($l7 + 637) & 0xFFFFFFFF;
$l13 = 0;
$l10 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t13 = ($l21 === $l10);
if ($t13) { break 1; }
$t14 = __loadI64($l1 + 264);
$t15 = __ltu64($l8, $t14);
if ($t15) { break 2; }
F41::run(1285864188, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t16 = (($l13 & 255) !== 1);
if ($t16) { break 1; }
F1941::run(($l7 + 1520) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 40, $l34);
__storeI64($l0 + 32, $l21);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l35);
__storeI64($l0 + 16, $l37);
__storeI64($l0 + 8, $l36);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l38);
break 5;
} while (false);
$t17 = __loadI32($l1 + 256);
$l12 = ($t17 + $l30) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$l39 = (int)(($l10 === 0));
$t18 = $l39;
if ($t18) { break 1; }
$t19 = __loadI64($l12 + 2432);
$t20 = __ltu64((__add64($l10, -1)), $t19);
if ($t20) { break 2; }
F41::run(1285864188, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l7 + 124, 0);
$t21 = __loadI64($l12 + 2416);
$l11 = $t21;
$l3 = (int)(($l11 === 0));
$l14 = ($l3) ? 0 : -5764607523034234880;
__storeI64($l7 + 136, $l14);
$t22 = __loadI32($l12 + 2400);
$l40 = (int)(($l11 < -6917529027641081856));
__storeI32($l7 + 120, ($l40) ? (($l12 + 2400) & 0xFFFFFFFF) : $t22);
$t23 = __loadI64($l12 + 2408);
$l11 = ($l40) ? ((__shru64($l11, 56)) & 31) : $t23;
__storeI64($l7 + 128, $l11);
$t24 = $l3;
if ($t24) { break 2; }
break 3;
} while (false);
__storeI32($l7 + 124, 0);
$t25 = __loadI32($l12 + 2424);
$l3 = ($t25 + $l9) & 0xFFFFFFFF;
$t26 = __loadI64((($l3 + 424) & 0xFFFFFFFF));
$l11 = $t26;
$l40 = (int)(($l11 === 0));
$l14 = ($l40) ? 0 : -5764607523034234880;
__storeI64($l7 + 136, $l14);
$l41 = ($l3 + 408) & 0xFFFFFFFF;
$t27 = __loadI32($l41);
$t28 = $l41;
$l41 = (int)(($l11 < -6917529027641081856));
__storeI32($l7 + 120, ($l41) ? $t28 : $t27);
$t29 = __loadI64((($l3 + 416) & 0xFFFFFFFF));
$l11 = ($l41) ? ((__shru64($l11, 56)) & 31) : $t29;
__storeI64($l7 + 128, $l11);
$t30 = ($l40 === 0);
if ($t30) { break 2; }
} while (false);
$l3 = 1;
break 2;
} while (false);
F179::run(($l7 + 120) & 0xFFFFFFFF);
$t31 = __loadI64($l7 + 136);
$l14 = $t31;
$l3 = (int)(($l14 < 1));
$t32 = __loadI64($l7 + 128);
$l11 = $t32;
} while (false);
$l14 = (($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $l11;
do {
$t33 = $l3;
if ($t33) { break 1; }
F61::run(($l7 + 120) & 0xFFFFFFFF);
} while (false);
do {
do {
$t34 = ($l14 !== 0);
if ($t34) { break 1; }
do {
$t35 = __ltu64($l10, $l34);
if ($t35) { break 1; }
F68::run(($l7 + 8) & 0xFFFFFFFF, $l35, $l10, $l34, 4, 2571728377);
$t36 = __loadI32($l7 + 8);
$l35 = $t36;
$t37 = __loadI64($l7 + 16);
$l34 = $t37;
} while (false);
__storeI32((((($l35 + $l29) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), 4294967295);
$l12 = $l13 & 255;
$l13 = 0;
$t38 = ($l12 !== 1);
if ($t38) { break 2; }
F1941::run(($l7 + 1520) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t39 = $l39;
if ($t39) { break 1; }
$t40 = __loadI64($l12 + 2432);
$t41 = !__ltu64((__add64($l10, -1)), $t40);
if ($t41) { break 2; }
$t42 = __loadI32($l12 + 2424);
__copy($__bloodpdfEngineM, ($l7 + 144) & 0xFFFFFFFF, ($t42 + $l9) & 0xFFFFFFFF, 440);
F1942::run(($l7 + 144) & 0xFFFFFFFF);
break 5;
} while (false);
$t43 = __loadI64($l12 + 2416);
__storeI64($l18 + 16, $t43);
$t44 = __loadI64($l12 + 2400);
__storeI64($l18, $t44);
$t45 = __loadI64($l12 + 2408);
__storeI64($l18 + 8, $t45);
__storeI328($l7 + 384, 0);
__storeI328($l7 + 144, 0);
__storeI328($l7 + 304, 0);
$t46 = __loadI64($l7 + 568);
$l14 = $t46;
$t47 = ($l14 > 0);
if ($t47) { break 2; }
$t48 = ($l14 === -5764607523034234880);
if ($t48) { break 2; }
break 3;
} while (false);
F41::run(1285864188, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run($l18);
} while (false);
__copy($__bloodpdfEngineM, $l17, ($l12 + 952) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l16, ($l12 + 1104) & 0xFFFFFFFF, 48);
$t49 = __loadI328U((($l12 + 2850) & 0xFFFFFFFF));
__storeI328($l31, $t49);
$t50 = __loadI3216U($l12 + 2848);
__storeI3216($l7 + 576, $t50);
$t51 = __loadI328U($l12 + 2922);
__storeI328($l7 + 580, $t51);
$t52 = __loadI328U($l12 + 2923);
__storeI328($l7 + 579, $t52);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 1080) & 0xFFFFFFFF, ($l7 + 144) & 0xFFFFFFFF, 440);
do {
do {
$t53 = (($l13 & 255) === 0);
if ($t53) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 640) & 0xFFFFFFFF, $l15, 440);
do {
$t54 = __loadI64($l7 + 1504);
$l14 = $t54;
$t55 = __loadI64($l7 + 1496);
$l12 = (int)(($l14 < -6917529027641081856));
$l11 = ($l12) ? ((__shru64($l14, 56)) & 31) : $t55;
$t56 = __loadI64($l7 + 1064);
$l14 = $t56;
$t57 = __loadI64($l7 + 1056);
$l13 = (int)(($l14 < -6917529027641081856));
$t58 = ($l11 !== (($l13) ? ((__shru64($l14, 56)) & 31) : $t57));
if ($t58) { break 1; }
do {
$t59 = ($l11 === 0);
if ($t59) { break 1; }
$t60 = __loadI32($l7 + 1488);
$t61 = __loadI32($l7 + 1048);
$t62 = F20::run(($l12) ? $l28 : $t60, ($l13) ? $l27 : $t61, ($l11 & 0xFFFFFFFF));
$t63 = $t62;
if ($t63) { break 2; }
} while (false);
$t64 = __loadI328U($l7 + 1515);
$t65 = __loadI328U($l7 + 1075);
$t66 = ($t64 !== $t65);
if ($t66) { break 1; }
$t67 = __loadI328U($l7 + 1432);
$t68 = __loadI328U($l7 + 992);
$t69 = ($t67 !== $t68);
if ($t69) { break 1; }
$t70 = __loadI328U($l7 + 1400);
$t71 = __loadI328U($l7 + 960);
$t72 = ($t70 !== $t71);
if ($t72) { break 1; }
$t73 = __loadF64($l7 + 1384);
$t74 = __loadF64($l7 + 944);
$t75 = ($t73 != $t74);
if ($t75) { break 1; }
$t76 = __loadF64($l7 + 1392);
$t77 = __loadF64($l7 + 952);
$t78 = ($t76 != $t77);
if ($t78) { break 1; }
$t79 = __loadI328U($l7 + 1424);
$t80 = __loadI328U($l7 + 984);
$t81 = ($t79 !== $t80);
if ($t81) { break 1; }
$t82 = __loadF64($l7 + 1408);
$t83 = __loadF64($l7 + 968);
$t84 = ($t82 != $t83);
if ($t84) { break 1; }
$t85 = __loadF64($l7 + 1416);
$t86 = __loadF64($l7 + 976);
$t87 = ($t85 != $t86);
if ($t87) { break 1; }
F1790::run($l15);
do {
do {
$l14 = __add64($l10, -1);
$t88 = __ltu64($l10, $l14);
if ($t88) { break 1; }
$t89 = !__ltu64($l14, $l10);
if ($t89) { break 2; }
$t90 = __loadI32((($l35 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t91 = ($t90 === 4294967295);
if ($t91) { break 4; }
$t92 = __loadI32((($l35 + $l29) & 0xFFFFFFFF));
$l12 = $t92;
do {
$t93 = __ltu64($l10, $l34);
if ($t93) { break 1; }
F68::run(($l7 + 104) & 0xFFFFFFFF, $l35, $l10, $l34, 4, 2571728377);
$t94 = __loadI32($l7 + 104);
$l35 = $t94;
$t95 = __loadI64($l7 + 112);
$l34 = $t95;
} while (false);
__storeI32((((($l35 + $l29) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l12);
break 5;
} while (false);
F38::run(1285864188, 164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1285864188, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1790::run($l15);
} while (false);
$l42 = $l5;
$l43 = $l19;
do {
do {
do {
$t96 = __loadI328U($l7 + 1515);
$t97 = $t96;
if ($t97 === 0) { break 3; } elseif ($t97 === 1) { break 1; } elseif ($t97 === 2) { break 2; } else { break 3; }
} while (false);
$t98 = __loadF64($l6 + 88);
$t99 = __loadF64($l6 + 72);
$l42 = ($l4 - $t98) - $t99;
$l43 = (($l42 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l42))[1]) & 9223372036854775807))) ? (0.0) : $l42) : (0.0);
$t100 = __loadF64($l6 + 64);
$t101 = __loadF64($l6 + 80);
$l42 = ($l5 - $t100) - $t101;
break 2;
} while (false);
$t102 = __loadF64($l6 + 88);
$t103 = __loadF64($l6 + 72);
$t104 = __loadF64($l6 + 56);
$t105 = __loadF64($l6 + 40);
$l42 = ((($l4 - $t102) - $t103) - $t104) - $t105;
$l43 = (($l42 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l42))[1]) & 9223372036854775807))) ? (0.0) : $l42) : (0.0);
$t106 = __loadF64($l6 + 64);
$t107 = __loadF64($l6 + 80);
$t108 = __loadF64($l6 + 32);
$t109 = __loadF64($l6 + 48);
$l42 = ((($l5 - $t106) - $t107) - $t108) - $t109;
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 2368) & 0xFFFFFFFF, 0, 280);
$l42 = (($l42 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l42))[1]) & 9223372036854775807))) ? (0.0) : $l42) : (0.0);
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
$t110 = F492::run($l20, $l28);
$l14 = $t110;
$t111 = (($l14 & 0xFFFFFFFF)) & 255;
if ($t111 === 0) { break 2; } elseif ($t111 === 1) { break 1; } else { break 3; }
} while (false);
$l12 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
$t112 = __loadI32($l1 + 2856);
$l13 = $t112;
$t113 = __loadI64($l1 + 2864);
$l14 = $t113;
break 5;
} while (false);
F1321::run(($l7 + 2672) & 0xFFFFFFFF, $l1, $l28, 1);
$t114 = __loadI328U($l7 + 2672);
$t115 = ($t114 === 0);
if ($t115) { break 1; }
do {
do {
do {
$t116 = __loadI328U($l7 + 2680);
$t117 = $t116;
if ($t117 === 0) { break 2; } elseif ($t117 === 1) { break 3; } else { break 1; }
} while (false);
F714::run($l25);
break 3;
} while (false);
$t118 = __loadI32($l7 + 2760);
$l12 = $t118;
$t119 = __loadI64($l28 + 16);
$l14 = $t119;
__storeI64($l7 + 1984, $l14);
$t120 = __loadI64($l28 + 8);
__storeI64($l7 + 1976, $t120);
$t121 = __loadI64($l28);
__storeI64($l7 + 1968, $t121);
$t122 = ($l14 > 0);
if ($t122) { break 3; }
$t123 = ($l14 === -5764607523034234880);
if ($t123) { break 3; }
break 4;
} while (false);
$t124 = __loadI64($l24 + 16);
__storeI64($l7 + 2664, $t124);
$t125 = __loadI64($l24 + 8);
__storeI64($l7 + 2656, $t125);
$t126 = __loadI64($l24);
__storeI64($l7 + 2648, $t126);
F1197::run(($l7 + 2368) & 0xFFFFFFFF, ($l7 + 2648) & 0xFFFFFFFF);
do {
$t127 = __loadI64($l7 + 2664);
$t128 = ($t127 < 1);
if ($t128) { break 1; }
F61::run(($l7 + 2648) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 2096) & 0xFFFFFFFF, ($l7 + 2368) & 0xFFFFFFFF, 272);
do {
do {
$t129 = __loadI64($l7 + 2640);
$l14 = $t129;
$t130 = (($l14 & 255) !== 1);
if ($t130) { break 1; }
$l12 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
F1198::run(($l7 + 2064) & 0xFFFFFFFF, ($l7 + 2096) & 0xFFFFFFFF, $l12);
F1328::run(($l7 + 1992) & 0xFFFFFFFF, ($l7 + 2096) & 0xFFFFFFFF, $l12);
$t131 = __loadF64($l7 + 2064);
$l44 = $t131;
$t132 = __loadI328U($l7 + 2088);
$t133 = __loadI328U($l7 + 1992);
$l13 = $t133;
$t134 = __loadF64($l7 + 2072);
$t135 = ($l13) ? $l44 : (($t132) ? $l44 : $l43);
$l44 = $t134;
$t136 = __loadI328U($l7 + 2089);
F1849::run(($l7 + 88) & 0xFFFFFFFF, $l26, $l43, $l42, $t135, ($l13) ? $l44 : (($t136) ? $l44 : $l42));
do {
$t137 = __loadF64($l7 + 88);
$l42 = $t137;
$t138 = ($l42 <= (0.0));
if ($t138) { break 1; }
$t139 = __loadF64($l7 + 96);
$l43 = $t139;
$t140 = (((int)(($l43 <= (0.0)))) === 0);
if ($t140) { break 3; }
} while (false);
F450::run(($l7 + 2096) & 0xFFFFFFFF);
break 3;
} while (false);
F450::run(($l7 + 2096) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 2040, 0);
__storeI64($l7 + 2032, 0);
__storeF64($l7 + 2056, $l43);
__storeF64($l7 + 2048, $l42);
F1203::run($l22, ($l7 + 2096) & 0xFFFFFFFF, $l12, ($l7 + 2032) & 0xFFFFFFFF, $l2, 4278190080);
F450::run(($l7 + 2096) & 0xFFFFFFFF);
__storeI648($l32, 0);
__storeI6416($l33, 0);
__storeI6432($l7 + 633, 0);
__storeI328($l7 + 632, 0);
__storeF64($l7 + 624, $l43);
__storeF64($l7 + 616, $l42);
__storeI328($l7 + 584, 1);
break 5;
} while (false);
__storeI328($l7 + 584, 0);
break 5;
} while (false);
F179::run(($l7 + 1968) & 0xFFFFFFFF);
$t141 = __loadI64($l7 + 1984);
$l14 = $t141;
} while (false);
$t142 = __loadI32($l7 + 1968);
$t143 = __loadI32($l7 + 1972);
$t144 = __loadI64($l7 + 1976);
F403::run($l20, $t142, $t143, $t144, $l14, $l12);
$t145 = __loadI32($l1 + 2856);
$l13 = $t145;
do {
$t146 = __loadI64($l1 + 2864);
$l14 = $t146;
$t147 = __loadI64($l1 + 2872);
$l11 = $t147;
$t148 = __ltu64($l14, $l11);
if ($t148) { break 1; }
F180::run(($l7 + 72) & 0xFFFFFFFF, $l13, $l14, $l11, 96, 355850359);
$t149 = __loadI32($l7 + 72);
$l13 = $t149;
$t150 = __loadI64($l7 + 80);
$l11 = $t150;
__storeI64($l1 + 2856, 0);
__storeI64($l1 + 2872, $l11);
__storeI32($l1 + 2856, $l13);
} while (false);
$l3 = ($l13 + (__mul32((($l14 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l3, $l24, 72);
__storeI32($l3 + 72, $l12);
$l14 = __add64($l14, 1);
__storeI64($l1 + 2864, $l14);
$t151 = __loadI64($l23);
__storeI64($l3 + 76, $t151);
$t152 = __loadI64($l23 + 8);
__storeI64($l3 + 84, $t152);
$t153 = __loadI32($l23 + 16);
__storeI32($l3 + 92, $t153);
} while (false);
F1837::run(($l7 + 584) & 0xFFFFFFFF, $l12, $l26, $l43, $l42, (($l14 === 0)) ? 437376 : $l13, $l14);
$t154 = __loadI328U($l7 + 584);
$t155 = ($t154 === 0);
if ($t155) { break 2; }
} while (false);
$t156 = !__ltu64($l10, $l34);
if ($t156) { break 2; }
break 3;
} while (false);
$t157 = !__ltu64($l10, $l34);
if ($t157) { break 3; }
break 4;
} while (false);
F68::run(($l7 + 56) & 0xFFFFFFFF, $l35, $l10, $l34, 4, 2571728377);
$t158 = __loadI32($l7 + 56);
$l35 = $t158;
$t159 = __loadI64($l7 + 64);
$l34 = $t159;
} while (false);
$l12 = ($l36 & 0xFFFFFFFF);
__storeI32((((($l35 + $l29) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l12);
do {
do {
$t160 = __ltu64($l36, $l37);
if ($t160) { break 1; }
$t161 = ($l36 === -1);
if ($t161) { break 2; }
F68::run(($l7 + 40) & 0xFFFFFFFF, $l38, $l36, $l37, 48, 2571728377);
$t162 = __loadI32($l7 + 40);
$l38 = $t162;
$t163 = __loadI64($l7 + 48);
$l37 = $t163;
} while (false);
__copy($__bloodpdfEngineM, ($l38 + (__mul32($l12, 48))) & 0xFFFFFFFF, $l22, 48);
$l36 = __add64($l36, 1);
break 4;
} while (false);
F44::run(1285864188, 203);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F68::run(($l7 + 24) & 0xFFFFFFFF, $l35, $l10, $l34, 4, 2571728377);
$t164 = __loadI32($l7 + 24);
$l35 = $t164;
$t165 = __loadI64($l7 + 32);
$l34 = $t165;
} while (false);
__storeI32((((($l35 + $l29) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), 4294967295);
} while (false);
__copy($__bloodpdfEngineM, $l15, ($l7 + 1080) & 0xFFFFFFFF, 440);
$l13 = 1;
} while (false);
__storeI328($l7 + 1520, $l13);
$l10 = __add64($l10, 1);
$l9 = ($l9 + 440) & 0xFFFFFFFF;
$l29 = ($l29 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 2;
} while (false);
F41::run(1285864188, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 2784) & 0xFFFFFFFF;
}
}
