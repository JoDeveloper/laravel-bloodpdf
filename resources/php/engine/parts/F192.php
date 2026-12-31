<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F192 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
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
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 2752) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
__fill($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, 0, 280);
__fill($__bloodpdfEngineM, ($l9 + 1592) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l9 + 1032) & 0xFFFFFFFF, 0, 288);
do {
$t0 = __loadI64($l1 + 1344);
$l11 = $l3;
$t1 = !__ltu64($l11, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1336);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t3;
} while (false);
do {
do {
do {
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l10, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l12 = ($t6 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
F148::run(($l9 + 2696) & 0xFFFFFFFF, $l12, $l4);
F149::run(($l9 + 2664) & 0xFFFFFFFF, $l12);
F150::run(($l9 + 2632) & 0xFFFFFFFF, $l12, $l4);
$l13 = 0;
__storeI64($l9 + 656, 0);
__storeI64($l9 + 648, 3);
$l14 = 0;
__storeI32($l9 + 644, 0);
__storeI32($l9 + 640, 272241);
$l15 = ($l1 + 1360) & 0xFFFFFFFF;
F157::run(($l9 + 400) & 0xFFFFFFFF, $l15, $l3, ($l9 + 640) & 0xFFFFFFFF);
$l16 = 309776;
$l17 = 0;
do {
$t7 = __loadI328U($l9 + 400);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI64($l9 + 424);
$l17 = $t9;
$t10 = __loadI64($l9 + 416);
$l13 = $t10;
$t11 = __loadI32($l9 + 412);
$l14 = $t11;
$t12 = __loadI32($l9 + 408);
$l16 = $t12;
} while (false);
__storeI64($l9 + 2624, $l17);
__storeI64($l9 + 2616, $l13);
__storeI32($l9 + 2612, $l14);
__storeI32($l9 + 2608, $l16);
F1196::run(($l9 + 2288) & 0xFFFFFFFF, $l1, ($l9 + 2608) & 0xFFFFFFFF);
do {
$t13 = __loadI64($l9 + 2624);
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F61::run(($l9 + 2608) & 0xFFFFFFFF);
} while (false);
$l18 = 0;
$l16 = 1;
do {
$t15 = __loadI328U($l9 + 2288);
$t16 = $t15;
if ($t16) { break 1; }
$l19 = 0;
break 6;
} while (false);
$t17 = __loadI32($l9 + 2320);
$l14 = $t17;
$t18 = __loadF64($l9 + 2312);
$l20 = $t18;
$t19 = __loadF64($l9 + 2304);
$l21 = $t19;
$t20 = __loadI328U($l9 + 2296);
$t21 = ($t20 === 0);
if ($t21) { break 2; }
$t22 = __loadI32($l9 + 2324);
__storeI32($l9 + 2284, $t22);
__storeI32($l9 + 2280, $l14);
__storeF64($l9 + 2272, $l20);
__storeF64($l9 + 2264, $l21);
F1197::run(($l9 + 1984) & 0xFFFFFFFF, ($l9 + 2264) & 0xFFFFFFFF);
$t23 = __loadI64($l9 + 2280);
$t24 = ($t23 >= 1);
if ($t24) { break 3; }
break 4;
} while (false);
F41::run(1783214370, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = $l20 * (0.75);
$l23 = $l21 * (0.75);
$l18 = ($l14 << (32 & 63)) | 1;
$l14 = 1;
$l24 = 0;
$l16 = 0;
$l19 = 0;
$l21 = 0.0;
break 4;
} while (false);
F61::run(($l9 + 2264) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 1712) & 0xFFFFFFFF, ($l9 + 1984) & 0xFFFFFFFF, 272);
$l19 = 0;
__fill($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, 0, 272);
do {
$t25 = __loadI64($l9 + 2256);
$l13 = $t25;
$t26 = (($l13 & 255) === 1);
if ($t26) { break 1; }
F450::run(($l9 + 1712) & 0xFFFFFFFF);
break 2;
} while (false);
$l25 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
F1198::run(($l9 + 1680) & 0xFFFFFFFF, ($l9 + 1712) & 0xFFFFFFFF, $l25);
$t27 = __loadF64($l9 + 1680);
$l20 = $t27;
$t28 = __loadF64($l9 + 1688);
$l22 = $t28;
$t29 = __loadF64($l9 + 1696);
$l21 = $t29;
__copy($__bloodpdfEngineM, ($l9 + 2336) & 0xFFFFFFFF, ($l9 + 1712) & 0xFFFFFFFF, 272);
$l24 = (int)(($l21 > (0.001)));
$l21 = ($l24) ? $l21 : (0.0);
$l22 = (($l22 > (0.0))) ? $l22 : (100.0);
$l23 = (($l20 > (0.0))) ? $l20 : (100.0);
$l16 = 1;
$l19 = 1;
$l14 = 1;
break 2;
} while (false);
$l14 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l21 = 0.0;
} while (false);
do {
$t30 = (((int)(($l5 < (0.0)))) === 0);
if ($t30) { break 1; }
$t31 = __loadF64($l1 + 3200);
$l5 = $t31;
} while (false);
F197::run(($l9 + 72) & 0xFFFFFFFF, ($l12 + 1320) & 0xFFFFFFFF, $l4);
$t32 = __loadI64($l9 + 80);
$l26 = $t32;
$t33 = __loadI64($l9 + 72);
$l27 = $t33;
F197::run(($l9 + 56) & 0xFFFFFFFF, ($l12 + 1344) & 0xFFFFFFFF, $l5);
__storeI64($l9 + 632, 0);
__storeI64($l9 + 624, 5);
__storeI32($l9 + 620, 0);
__storeI32($l9 + 616, 269094);
$t34 = __loadI64($l9 + 64);
$l28 = $t34;
$t35 = __loadI64($l9 + 56);
$l13 = $t35;
F1199::run(($l9 + 40) & 0xFFFFFFFF, $l15, $l3, ($l9 + 616) & 0xFFFFFFFF);
__storeI64($l9 + 608, 0);
__storeI64($l9 + 600, 6);
__storeI32($l9 + 596, 0);
__storeI32($l9 + 592, 264658);
$t36 = __loadI64($l9 + 48);
$l29 = $t36;
$t37 = __loadI64($l9 + 40);
$l17 = $t37;
F1199::run(($l9 + 24) & 0xFFFFFFFF, $l15, $l3, ($l9 + 592) & 0xFFFFFFFF);
$t38 = __loadI64($l9 + 32);
$l30 = $t38;
$t39 = __loadI64($l9 + 24);
$l31 = $t39;
do {
$t40 = ($l27 !== 1);
if ($t40) { break 1; }
$t41 = __loadI328U((($l12 + 2853) & 0xFFFFFFFF));
$t42 = __loadF64($l9 + 2704);
$t43 = __loadF64($l9 + 2720);
$t44 = __loadF64($l9 + 2672);
$t45 = __loadF64($l9 + 2688);
$t46 = F151::run($t41, \unpack('e', \pack('q', $l26))[1], $t42, $t43, $t44, $t45);
$l29 = \unpack('q', \pack('e', $t46))[1];
$l17 = 1;
} while (false);
do {
$t47 = ($l13 !== 1);
if ($t47) { break 1; }
$t48 = __loadI328U((($l12 + 2853) & 0xFFFFFFFF));
$t49 = __loadF64($l9 + 2696);
$t50 = __loadF64($l9 + 2712);
$t51 = __loadF64($l9 + 2664);
$t52 = __loadF64($l9 + 2680);
$t53 = F1056::run($t48, \unpack('e', \pack('q', $l28))[1], $t49, $t50, $t51, $t52);
$l30 = \unpack('q', \pack('e', $t53))[1];
$l31 = 1;
} while (false);
$l32 = ($l17 & 0xFFFFFFFF);
__storeI328($l9 + 1648, 0);
$l15 = ($l31 & 0xFFFFFFFF);
do {
do {
$t54 = ($l14 === 0);
if ($t54) { break 1; }
$l33 = ($l13 & 0xFFFFFFFF);
do {
do {
$t55 = __loadF64($l12 + 2752);
$l20 = $t55;
$l34 = (int)(($l20 > (0.001)));
$t56 = ((($l34 | $l24) & 1) === 0);
if ($t56) { break 1; }
$l21 = ($l34) ? $l20 : $l21;
break 2;
} while (false);
$l21 = (($l22 > (0.001))) ? (__fdiv($l23, $l22)) : (1.0);
} while (false);
F1200::run(($l9 + 8) & 0xFFFFFFFF, $l12, $l7, $l8, $l32, \unpack('e', \pack('q', $l29))[1], $l15, \unpack('e', \pack('q', $l30))[1], $l33, \unpack('e', \pack('q', $l28))[1], $l23, $l22, $l21, $l4, $l5, ($l9 + 2696) & 0xFFFFFFFF, ($l9 + 2664) & 0xFFFFFFFF);
$l34 = 0;
$l35 = 0.0;
$t57 = __loadF64($l9 + 2696);
$l36 = $t57;
$t58 = __loadF64($l9 + 2664);
$l37 = $t58;
$t59 = __loadF64($l9 + 2720);
$l21 = $t59;
$t60 = __loadF64($l9 + 2688);
$l20 = $t60;
$t61 = __loadF64($l9 + 16);
$l5 = $t61;
$t62 = __loadF64($l9 + 8);
$l8 = $t62;
break 2;
} while (false);
F156::run(($l9 + 1592) & 0xFFFFFFFF, $l1, $l2, $l3, $l12);
$t63 = __loadI64($l9 + 1608);
__storeI64($l9 + 1648, $t63);
$t64 = __loadI64($l9 + 1616);
__storeI64($l9 + 1656, $t64);
$t65 = __loadI64($l9 + 1624);
__storeI64($l9 + 1664, $t65);
$t66 = __loadI64($l9 + 1632);
__storeI64($l9 + 1672, $t66);
$t67 = __loadF64($l9 + 2704);
$l36 = $t67;
do {
do {
$t68 = (($l7 & 255) !== 1);
if ($t68) { break 1; }
$l37 = 0.0;
$t69 = __loadF64($l9 + 2720);
$l21 = $t69;
$t70 = __loadF64($l9 + 2688);
$l20 = $t70;
$t71 = __loadF64($l9 + 2672);
$t72 = (($l8 - $l21) - $l36) - $l20;
$l8 = $t71;
$l38 = $t72 - $l8;
$t73 = ($l38 < (0.0));
if ($t73) { break 2; }
$t74 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l38))[1]) & 9223372036854775807));
if ($t74) { break 2; }
$l37 = (($l38 > (0.0))) ? $l38 : (0.0);
break 2;
} while (false);
$t75 = __loadF64($l9 + 1592);
$l37 = ((($l32 & 255) === 1)) ? (\unpack('e', \pack('q', $l29))[1]) : $t75;
$t76 = __loadF64($l9 + 2688);
$l20 = $t76;
$t77 = __loadF64($l9 + 2672);
$l8 = $t77;
$t78 = __loadF64($l9 + 2720);
$l21 = $t78;
} while (false);
$t79 = __loadI32($l9 + 1640);
$l34 = $t79;
$t80 = __loadF64($l9 + 1600);
$l35 = $t80;
$t81 = F945::run($l12, $l37, $l4, $l36, $l21, $l8, $l20);
$l8 = $t81;
do {
$t82 = (($l15 & 255) !== 1);
if ($t82) { break 1; }
$t83 = __loadF64($l9 + 2696);
$l36 = $t83;
$t84 = __loadF64($l9 + 2712);
$t85 = __loadF64($l9 + 2664);
$l37 = $t85;
$t86 = __loadF64($l9 + 2680);
$t87 = F1103::run($l12, \unpack('e', \pack('q', $l30))[1], $l5, $l36, $t84, $l37, $t86);
$l5 = $t87;
break 2;
} while (false);
$t88 = __loadF64($l9 + 2696);
$l36 = $t88;
$t89 = __loadF64($l9 + 2712);
$t90 = __loadF64($l9 + 2664);
$l37 = $t90;
$t91 = __loadF64($l9 + 2680);
$t92 = F1103::run($l12, $l35, $l5, $l36, $t89, $l37, $t91);
$l5 = $t92;
} while (false);
$l39 = $l37 + $l36;
$l38 = $l20 + $l21;
do {
do {
$t93 = (((int)(($l8 > (0.0)))) === 0);
if ($t93) { break 1; }
$t94 = (((int)(($l5 > (0.0)))) === 0);
if ($t94) { break 1; }
$l21 = $l5;
$l20 = $l8;
do {
$t95 = __loadI328U($l12 + 2903);
$l15 = $t95;
$t96 = ($l15 === 0);
if ($t96) { break 1; }
$l40 = (($l22 > (0.001))) ? (__fdiv($l23, $l22)) : (1.0);
$l41 = __fdiv($l8, $l5);
$l21 = $l22;
$l20 = $l23;
do {
do {
do {
do {
do {
$t97 = ($l15 + 4294967295) & 0xFFFFFFFF;
if ($t97 === 0) { break 1; } elseif ($t97 === 1) { break 2; } elseif ($t97 === 2) { break 6; } elseif ($t97 === 3) { break 4; } else { break 1; }
} while (false);
$t98 = (((int)(($l40 > $l41))) === 0);
if ($t98) { break 2; }
break 4;
} while (false);
$t99 = (((int)(($l40 > $l41))) === 0);
if ($t99) { break 3; }
} while (false);
$l20 = $l40 * $l5;
$l21 = $l5;
break 3;
} while (false);
$l15 = (int)(($l40 > $l41));
$l21 = ($l15) ? $l8 : ($l40 * $l5);
$t100 = $l21;
$t101 = ((int)(($l23 <= $l21))) ^ 1;
$l21 = ($l15) ? (__fdiv($l8, $l40)) : $l5;
$l15 = $t101 | (((int)(($l22 <= $l21))) ^ 1);
$l20 = ($l15) ? $t100 : $l23;
$l21 = ($l15) ? $l21 : $l22;
break 2;
} while (false);
$l21 = __fdiv($l8, $l40);
$l20 = $l8;
} while (false);
$t102 = F1201::run(($l12 + 1008) & 0xFFFFFFFF, $l8 - $l20);
$l38 = $l38 + $t102;
$t103 = F1201::run(($l12 + 1032) & 0xFFFFFFFF, $l5 - $l21);
$l22 = $l39 + $t103;
break 2;
} while (false);
$l21 = $l5;
$l20 = $l8;
$l22 = $l39;
} while (false);
__storeI328($l9 + 1032, $l19);
__copy($__bloodpdfEngineM, (($l9 + 1032) & 0xFFFFFFFF) | 1, ($l9 + 2329) & 0xFFFFFFFF, 279);
__storeI32($l9 + 1312, $l25);
__copy($__bloodpdfEngineM, ($l9 + 112) & 0xFFFFFFFF, ($l9 + 1032) & 0xFFFFFFFF, 288);
F1202::run(($l9 + 112) & 0xFFFFFFFF, ($l9 + 1032) & 0xFFFFFFFF);
do {
do {
$t104 = __loadI328U($l9 + 112);
$l25 = $t104;
$t105 = $l25;
if ($t105) { break 1; }
$l32 = 12;
$l13 = 0;
$l24 = 0;
$l33 = 0;
$l17 = 0;
break 2;
} while (false);
$l15 = ($l9 + 1040) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l9 + 1320) & 0xFFFFFFFF, $l15, 272);
__fill($__bloodpdfEngineM, $l15, 0, 272);
__storeI64($l9 + 560, 0);
__storeI64($l9 + 568, 0);
__storeF64($l9 + 584, $l21);
__storeF64($l9 + 576, $l20);
$t106 = __loadI32($l9 + 1312);
$t107 = __loadI32($l12 + 2844);
F1203::run(($l9 + 88) & 0xFFFFFFFF, ($l9 + 1320) & 0xFFFFFFFF, $t106, ($l9 + 560) & 0xFFFFFFFF, $l2, $t107);
F450::run(($l9 + 1320) & 0xFFFFFFFF);
F420::run(0, 0, 0);
$t108 = __loadI64($l9 + 104);
$l17 = $t108;
$t109 = __loadI64($l9 + 96);
$l13 = $t109;
$t110 = __loadI32($l9 + 92);
$l33 = $t110;
$t111 = __loadI32($l9 + 88);
$l24 = $t111;
$l32 = 13;
} while (false);
$t112 = __loadF64($l9 + 2680);
$l23 = $t112;
$t113 = __loadF64($l9 + 2712);
$l40 = $t113;
$t114 = __loadF64($l9 + 2720);
$l42 = $t114;
$t115 = __loadF64($l9 + 2704);
$t116 = __loadF64($l9 + 2688);
$l43 = $t116;
$t117 = __loadF64($l9 + 2672);
$l41 = ((($l8 + $l42) + $t115) + $l43) + $t117;
F1204::run($l12, $l4, $l41, $l7, ($l9 + 2632) & 0xFFFFFFFF);
$t118 = __loadI328U($l9 + 1648);
$l19 = $t118;
do {
do {
do {
do {
do {
do {
$t119 = $l14;
if ($t119) { break 1; }
$t120 = (((int)(($l8 > (0.0)))) === 0);
if ($t120) { break 2; }
$t121 = (((int)(($l5 > (0.0)))) === 0);
if ($t121) { break 3; }
$l15 = 0;
$l7 = 0;
$t122 = (($l19 & 255) === 0);
if ($t122) { break 6; }
$t123 = __loadI64($l9 + 1672);
__storeI64($l9 + 1024, $t123);
$t124 = __loadI64($l9 + 1664);
__storeI64($l9 + 1016, $t124);
$t125 = __loadI64($l9 + 1656);
__storeI64($l9 + 1008, $t125);
$t126 = __loadF64($l12 + 2632);
$t127 = F235::run($l2, $l34, $t126);
$l4 = $t127;
$t128 = __loadF64($l12 + 2632);
$t129 = F236::run($l2, $l34, $t128);
$l8 = $t129;
$t130 = __loadF64($l12 + 2632);
$t131 = __loadF64($l12 + 2648);
$t132 = __loadI328U($l12 + 2916);
F1205::run(($l9 + 768) & 0xFFFFFFFF, $l2, $l34, ($l9 + 1008) & 0xFFFFFFFF, $t130, ($l12 + 2844) & 0xFFFFFFFF, $l43 + $l42, ((($l4 + ((($l35 > (0.0))) ? $l35 : $l5)) - $l8) * (0.5)) + $l39, $t131, 0.0, $t132);
do {
$t133 = __loadI64($l9 + 1024);
$t134 = ($t133 < 1);
if ($t134) { break 1; }
F61::run(($l9 + 1008) & 0xFFFFFFFF);
} while (false);
$l12 = ($l1 + 1632) & 0xFFFFFFFF;
$t135 = F242::run($l12, ($l9 + 768) & 0xFFFFFFFF);
$l7 = $t135;
F98::run(($l9 + 768) & 0xFFFFFFFF);
$t136 = __loadI64($l1 + 1512);
$t137 = !__ltu64($l11, $t136);
if ($t137) { break 4; }
$l15 = 1;
$t138 = __loadI32($l1 + 1504);
$t139 = __loadI32((($t138 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 20);
$l14 = $t139;
$t140 = ($l14 === 0);
if ($t140) { break 6; }
F225::run($l12, $l7, $l14);
break 6;
} while (false);
$l15 = 0;
$l7 = 0;
$t141 = (($l19 & 255) !== 1);
if ($t141) { break 5; }
F1066::run(($l9 + 1648) & 0xFFFFFFFF);
break 4;
} while (false);
$l15 = 0;
$l7 = 0;
$t142 = (($l19 & 255) !== 1);
if ($t142) { break 4; }
F1066::run(($l9 + 1648) & 0xFFFFFFFF);
break 3;
} while (false);
$l15 = 0;
$l7 = 0;
$t143 = (($l19 & 255) !== 1);
if ($t143) { break 3; }
F1066::run(($l9 + 1648) & 0xFFFFFFFF);
break 2;
} while (false);
F41::run(1783214370, 607);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0;
$l7 = 0;
} while (false);
$l12 = ($l9 + 496) & 0xFFFFFFFF;
$t144 = __loadI64($l9 + 2696);
__storeI64($l12, $t144);
$t145 = __loadI64($l9 + 2704);
__storeI64($l12 + 8, $t145);
$t146 = __loadI64($l9 + 2712);
__storeI64($l12 + 16, $t146);
$t147 = __loadI64($l9 + 2720);
__storeI64($l12 + 24, $t147);
$l12 = ($l9 + 528) & 0xFFFFFFFF;
$t148 = __loadI64($l9 + 2664);
__storeI64($l12, $t148);
$t149 = __loadI64($l9 + 2672);
__storeI64($l12 + 8, $t149);
$t150 = __loadI64($l9 + 2680);
__storeI64($l12 + 16, $t150);
$t151 = __loadI64($l9 + 2688);
__storeI64($l12 + 24, $t151);
$t152 = __loadI64($l9 + 2656);
__storeI64($l9 + 488, $t152);
$t153 = __loadI64($l9 + 2648);
__storeI64($l9 + 480, $t153);
$t154 = __loadI64($l9 + 2640);
__storeI64($l9 + 472, $t154);
$t155 = __loadI64($l9 + 2632);
__storeI64($l9 + 464, $t155);
$l14 = ($l1 + 1880) & 0xFFFFFFFF;
$t156 = F252::run($l14, ($l9 + 464) & 0xFFFFFFFF);
$l12 = $t156;
__storeF64($l9 + 688, ((($l5 + $l36) + $l40) + $l37) + $l23);
__storeF64($l9 + 680, $l41);
__storeI64($l9 + 672, 0);
__storeI64($l9 + 664, 0);
__storeI64($l9 + 696, 0);
__storeI64($l9 + 704, 0);
__storeI64($l9 + 712, 0);
__storeI328($l9 + 767, 0);
__storeI328($l9 + 766, $l32);
__storeI32($l9 + 756, 4294967295);
__storeI32($l9 + 752, $l12);
__storeI32($l9 + 748, $l10);
__storeI32($l9 + 744, 0);
__storeI64($l9 + 720, -4167731427214848790);
__storeI3216($l9 + 764, $l15);
__storeI32($l9 + 760, $l7);
__storeI64($l9 + 736, -4167731427214848790);
__storeI64($l9 + 728, 0);
do {
$t157 = ($l25 === 0);
if ($t157) { break 1; }
__storeI328($l9 + 767, 8);
} while (false);
__storeF64($l9 + 456, $l21);
__storeF64($l9 + 448, $l20);
__storeF64($l9 + 440, $l22);
__storeF64($l9 + 432, $l38);
$l12 = ($l1 + 2808) & 0xFFFFFFFF;
F253::run(($l9 + 664) & 0xFFFFFFFF, ($l9 + 432) & 0xFFFFFFFF, $l14, $l12);
do {
do {
do {
$t158 = $l16 & ((int)(($l13 === 0)));
if ($t158) { break 1; }
$t159 = F254::run(($l9 + 664) & 0xFFFFFFFF, $l12);
$l31 = $t159;
$t160 = __loadI64($l1 + 2816);
$l29 = $t160;
$t161 = !__ltu64($l31, $l29);
if ($t161) { break 3; }
$t162 = __loadI32($l1 + 2808);
$l10 = $t162;
do {
$t163 = __loadI64($l1 + 2824);
$t164 = ($t163 !== 0);
if ($t164) { break 1; }
__storeI64($l9 + 2728, 0);
__storeI64($l9 + 2744, 0);
__storeI64($l9 + 2736, $l29);
__storeI32($l9 + 2728, $l10);
F255::run(($l9 + 2728) & 0xFFFFFFFF, $l29, $l29, 3566428741);
$t165 = __loadI32($l9 + 2728);
$l10 = $t165;
__storeI32($l12, $l10);
$t166 = __loadI64($l9 + 2736);
__storeI64($l12 + 8, $t166);
$t167 = __loadI64($l9 + 2744);
__storeI64($l12 + 16, $t167);
} while (false);
$l7 = __mul32((($l31 & 0xFFFFFFFF)), 672);
__storeI64((($l10 + $l7) & 0xFFFFFFFF) + 632, $l18);
$t168 = __loadI32($l12);
$l12 = ($t168 + $l7) & 0xFFFFFFFF;
$t169 = __loadI32($l12 + 240);
$t170 = __loadI64($l12 + 248);
$t171 = __loadI64($l12 + 256);
F420::run($t169, $t170, $t171);
__storeI64($l12 + 256, $l17);
__storeI64($l12 + 248, $l13);
__storeI32($l12 + 244, $l33);
__storeI32($l12 + 240, $l24);
break 2;
} while (false);
F420::run($l24, 0, $l17);
} while (false);
F959::run($l1, ($l9 + 664) & 0xFFFFFFFF, $l3, $l6);
F960::run($l1, $l2, ($l9 + 664) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l9 + 664) & 0xFFFFFFFF, 104);
do {
$t172 = __loadI328U($l9 + 1032);
$t173 = ($t172 !== 1);
if ($t173) { break 1; }
F1206::run(($l9 + 1032) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 2752) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1783214370, 688);
throw new \RuntimeException('wasm trap: unreachable');
}
}
