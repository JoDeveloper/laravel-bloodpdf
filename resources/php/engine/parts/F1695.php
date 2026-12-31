<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1695 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0.0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0.0;
$l75 = 0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0;
$l87 = 0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0;
$l92 = 0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0;
$l104 = 0;
$l105 = 0.0;
$l106 = 0.0;
$l107 = 0.0;
$l108 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 5840) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__storeI64($l11 + 1968, 0);
__storeI64($l11 + 1960, 0);
__storeI64($l11 + 1952, 0);
__storeI64($l11 + 1944, 0);
$l12 = 0;
do {
$t0 = __loadI64($l1 + 1344);
$l13 = $l3;
$t1 = !__ltu64($l13, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1336);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t3;
} while (false);
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$l14 = $l12;
$t5 = !__ltu64($l14, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l15 = ($t6 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
F148::run(($l11 + 5664) & 0xFFFFFFFF, $l15, $l4);
F149::run(($l11 + 5632) & 0xFFFFFFFF, $l15);
F150::run(($l11 + 5600) & 0xFFFFFFFF, $l15, $l4);
$t7 = __loadF64($l11 + 5648);
$l16 = $t7;
$t8 = __loadF64($l11 + 5632);
$l17 = $t8;
$t9 = __loadF64($l11 + 5680);
$l18 = $t9;
$t10 = __loadF64($l11 + 5664);
$l19 = $t10;
$l20 = ($l1 + 1360) & 0xFFFFFFFF;
F938::run(($l11 + 808) & 0xFFFFFFFF, $l20, $l3, $l6);
$t11 = __loadI64($l11 + 824);
__storeI64($l11 + 5592, $t11);
$t12 = __loadI64($l11 + 816);
__storeI64($l11 + 5584, $t12);
$t13 = __loadI64($l11 + 808);
__storeI64($l11 + 5576, $t13);
F1696::run(($l11 + 792) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, ($l11 + 5664) & 0xFFFFFFFF, ($l11 + 5632) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l11 + 5600) & 0xFFFFFFFF);
$l21 = $l16 + ($l17 + ($l19 + $l18));
$l22 = 1;
$t14 = __loadF64($l11 + 800);
$l23 = $t14;
$t15 = __loadF64($l11 + 792);
$l8 = $t15;
do {
do {
$t16 = (($l9 & 255) !== 1);
if ($t16) { break 1; }
$l24 = 0.0;
$l25 = 0;
$l4 = $l10 - $l21;
$t17 = ($l4 < (0.0));
if ($t17) { break 4; }
$t18 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807));
if ($t18) { break 4; }
$l24 = (($l4 > (0.0))) ? $l4 : (0.0);
$l22 = 1;
break 2;
} while (false);
F197::run(($l11 + 776) & 0xFFFFFFFF, ($l15 + 1344) & 0xFFFFFFFF, $l5);
do {
$t19 = __loadI64($l11 + 776);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$l22 = 1;
$l25 = 0;
$t21 = __loadI328U((($l15 + 2853) & 0xFFFFFFFF));
$t22 = __loadI64($l11 + 784);
$t23 = F1056::run($t21, \unpack('e', \pack('q', $t22))[1], $l19, $l18, $l17, $l16);
$t24 = F1103::run($l15, $t23, $l5, $l19, $l18, $l17, $l16);
$l24 = $t24;
break 2;
} while (false);
$t25 = __loadF64($l11 + 5672);
$t26 = __loadF64($l11 + 5688);
$t27 = __loadF64($l11 + 5640);
$t28 = __loadF64($l11 + 5656);
F1212::run(($l11 + 760) & 0xFFFFFFFF, $l15, $l8, $t25, $t26, $t27, $t28);
do {
$t29 = __loadI64($l11 + 760);
$t30 = ($t29 === 1);
if ($t30) { break 1; }
$l26 = 0.0;
$l22 = 0;
$l25 = 1;
$l24 = -1.0;
break 5;
} while (false);
$l22 = 1;
$l25 = 0;
$t31 = __loadI328U((($l15 + 2853) & 0xFFFFFFFF));
$t32 = __loadI64($l11 + 768);
$t33 = F1056::run($t31, \unpack('e', \pack('q', $t32))[1], $l19, $l18, $l17, $l16);
$t34 = F1103::run($l15, $t33, $l5, $l19, $l18, $l17, $l16);
$l24 = $t34;
} while (false);
$l26 = $l24;
break 3;
} while (false);
F41::run(269434734, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = 0.0;
} while (false);
do {
do {
do {
do {
$t35 = __loadI328U($l15 + 2886);
$l9 = $t35;
$t36 = $l9;
if ($t36) { break 1; }
$t37 = __loadI328U($l15 + 2917);
$l27 = $t37;
break 2;
} while (false);
$t38 = __loadI328U($l15 + 2917);
$l27 = $t38;
$t39 = ($l9 !== 1);
if ($t39) { break 2; }
} while (false);
$l28 = $l27 ^ ((int)(($l9 !== 0)));
$l6 = 1;
break 2;
} while (false);
$l28 = (int)(($l9 === 3));
$l6 = 0;
} while (false);
$t40 = __loadF64($l15 + 2704);
$t41 = __loadF64($l15 + 2720);
$l4 = $t40 + ($l8 * (__fdiv($t41, (100.0))));
do {
do {
$t42 = ($l22 === 0);
if ($t42) { break 1; }
$t43 = __loadF64($l15 + 2696);
$t44 = __loadF64($l15 + 2712);
$l16 = $t43 + ($l26 * (__fdiv($t44, (100.0))));
break 2;
} while (false);
$t45 = __loadF64($l15 + 2696);
$l16 = $t45;
} while (false);
$l29 = 0;
$t46 = F811::run(($l6) ? $l4 : $l16);
$l30 = $t46;
$t47 = F811::run(($l6) ? $l16 : $l4);
$l31 = $t47;
do {
do {
$t48 = ($l25 === 0);
if ($t48) { break 1; }
$t49 = __loadI328U($l15 + 336);
$t50 = $t49;
if ($t50) { break 1; }
F197::run(($l11 + 744) & 0xFFFFFFFF, ($l15 + 1440) & 0xFFFFFFFF, $l5);
$t51 = __loadI64($l11 + 744);
$l32 = (int)(($t51 !== 0));
$t52 = $l6 | $l32;
if ($t52) { break 2; }
F197::run(($l11 + 728) & 0xFFFFFFFF, ($l15 + 1416) & 0xFFFFFFFF, $l5);
$t53 = __loadI64($l11 + 728);
$l29 = (int)(($t53 === 0));
$l32 = 0;
break 2;
} while (false);
$l32 = 1;
} while (false);
$t54 = __loadI328U($l15 + 2888);
$l33 = $t54;
$t55 = __loadI328U($l15 + 2904);
$l34 = $t55;
$t56 = __loadI328U($l15 + 2889);
$l35 = $t56;
$t57 = __loadI328U($l15 + 2887);
$l36 = $t57;
$t58 = F269::run($l15);
$l37 = $t58;
__storeI64($l11 + 5568, 0);
__storeI64($l11 + 5560, 0);
__storeI64($l11 + 5552, 0);
__storeI64($l11 + 5544, 0);
do {
$t59 = __loadI64($l1 + 264);
$t60 = !__ltu64($l14, $t59);
if ($t60) { break 1; }
$l38 = ((($l11 + 1120) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l39 = ((($l11 + 1256) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l40 = ($l6) ? $l8 : $l26;
$l41 = $l6 ^ 1;
$t61 = __loadI64($l1 + 2936);
$l42 = $t61;
$t62 = __loadI64($l1 + 2912);
$l43 = $t62;
$t63 = __loadI32($l1 + 256);
$l44 = __mul32($l12, 2936);
__copy($__bloodpdfEngineM, ($l11 + 2608) & 0xFFFFFFFF, ($t63 + $l44) & 0xFFFFFFFF, 2936);
F167::run(($l11 + 2608) & 0xFFFFFFFF);
$t64 = F1173::run($l1, $l3, ($l11 + 2608) & 0xFFFFFFFF, $l8, $l22, $l26);
$l45 = $t64;
$t65 = F1380::run($l1, ($l11 + 2608) & 0xFFFFFFFF, $l3);
$l46 = $t65;
F918::run(($l11 + 2608) & 0xFFFFFFFF);
F1517::run($l1, $l2, $l3, 1, $l6, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, ($l11 + 5544) & 0xFFFFFFFF, ($l11 + 5552) & 0xFFFFFFFF);
F203::run(($l11 + 2584) & 0xFFFFFFFF, $l1, $l3);
$l47 = ($l6) ? 1504 : 1528;
$l48 = ($l6) ? 1552 : 1480;
$l49 = \unpack('q', \pack('e', $l8))[1];
$l17 = (($l8 < (1.0))) ? (1.0) : ((__ltu64(9218868437227405312, ($l49 & 9223372036854775807))) ? (1.0) : ((($l8 > (1.0))) ? $l8 : (\unpack('e', \pack('q', ($l49 & 4607182418800017408)))[1])));
$l50 = ($l1 + 1632) & 0xFFFFFFFF;
$l51 = ($l1 + 2808) & 0xFFFFFFFF;
$l52 = ((int)((($l36 & 255) === 0))) & $l22;
$l53 = ((($l11 + 1256) & 0xFFFFFFFF) + 68) & 0xFFFFFFFF;
$l54 = ((($l11 + 1120) & 0xFFFFFFFF) + 68) & 0xFFFFFFFF;
$l55 = ($l11 + 2200) & 0xFFFFFFFF;
$l56 = (($l11 + 1520) & 0xFFFFFFFF) | 4;
$l57 = (($l11 + 1496) & 0xFFFFFFFF) | 4;
$t66 = __loadI64($l11 + 2592);
$l49 = $t66;
$l9 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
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
do {
do {
do {
$t67 = ($l49 === 0);
if ($t67) { break 1; }
$t68 = __loadI64($l1 + 1512);
$t69 = __loadI32($l11 + 2584);
$t70 = __loadI32((($t69 + $l9) & 0xFFFFFFFF));
$l7 = $t70;
$l64 = $l7;
$t71 = __ltu64($l64, $t68);
if ($t71) { break 2; }
F41::run(269434734, 280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t72 = __loadI64($l11 + 2600);
$t73 = ($t72 === 0);
if ($t73) { break 1; }
$t74 = __loadI6432U($l11 + 2584);
F70::run($t74);
} while (false);
$l65 = 0;
F1517::run($l1, $l2, $l3, 0, $l6, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, ($l11 + 5544) & 0xFFFFFFFF, ($l11 + 5552) & 0xFFFFFFFF);
$t75 = __loadI32($l11 + 5552);
$l66 = $t75;
$t76 = __loadI64($l11 + 5560);
$l67 = $t76;
$t77 = ($l29 === 0);
if ($t77) { break 3; }
$l4 = (__ltu64(1, $l67)) ? ($l30 * (__u64tof((__add64($l67, -1))))) : (0.0);
$l15 = ($l66 + 104) & 0xFFFFFFFF;
$l49 = $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t78 = ($l49 === 0);
if ($t78) { break 3; }
$t79 = __loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t80 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t81 = __loadF64($l15);
$l4 = $l4 + (($t79 + $t80) + $t81);
$l49 = __add64($l49, -1);
$l15 = ($l15 + 152) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t82 = __loadI32($l1 + 1504);
$l15 = ($t82 + (__mul32($l7, 28))) & 0xFFFFFFFF;
$t83 = __loadI328U($l15 + 26);
$l66 = $t83;
$t84 = ($l66 + 4294967294) & 0xFFFFFFFF;
if ($t84 === 0) { break 1; } elseif ($t84 === 1) { break 18; } else { break 2; }
} while (false);
F1225::run(($l11 + 704) & 0xFFFFFFFF, $l20, $l7);
$t85 = __loadI64($l11 + 720);
$l64 = $t85;
__storeI64($l11 + 2576, $l64);
$t86 = __loadI64($l11 + 712);
__storeI64($l11 + 2568, $t86);
$t87 = __loadI64($l11 + 704);
__storeI64($l11 + 2560, $t87);
do {
$t88 = F1440::run(($l11 + 2560) & 0xFFFFFFFF);
$t89 = (($t88 & 1) === 0);
if ($t89) { break 1; }
$t90 = ($l64 < 1);
if ($t90) { break 18; }
F61::run(($l11 + 2560) & 0xFFFFFFFF);
break 18;
} while (false);
$t91 = __loadI64($l1 + 264);
$t92 = !__ltu64($l14, $t91);
if ($t92) { break 10; }
$t93 = __loadI32($l1 + 256);
$l15 = ($t93 + $l44) & 0xFFFFFFFF;
do {
do {
$t94 = ($l6 === 0);
if ($t94) { break 1; }
F152::run(($l11 + 832) & 0xFFFFFFFF, $l2, ($l11 + 2560) & 0xFFFFFFFF, $l15);
$t95 = __loadF64($l11 + 840);
$l4 = $t95;
break 2;
} while (false);
__storeI64($l11 + 2552, 0);
__storeI64($l11 + 2544, 0);
__storeI64($l11 + 2536, 0);
F1142::run(($l11 + 2536) & 0xFFFFFFFF, $l2, ($l11 + 2560) & 0xFFFFFFFF, $l15, $l12, 0, ($l11 + 5576) & 0xFFFFFFFF);
$t96 = __loadI64($l1 + 1784);
__storeI64($l11 + 2528, $t96);
$t97 = __loadI64($l1 + 1760);
__storeI64($l11 + 2520, $t97);
$t98 = __loadI64($l1 + 1736);
__storeI64($l11 + 2512, $t98);
$t99 = __loadI64($l1 + 1712);
__storeI64($l11 + 2504, $t99);
$t100 = __loadI64($l1 + 1864);
__storeI64($l11 + 2496, $t100);
$t101 = __loadI64($l1 + 1856);
__storeI64($l11 + 2488, $t101);
$t102 = __loadI64($l1 + 1848);
__storeI64($l11 + 2480, $t102);
$t103 = __loadI64($l1 + 2816);
$l64 = $t103;
$t104 = __loadI64($l11 + 2552);
__storeI64($l11 + 848, $t104);
$t105 = __loadI64($l11 + 2544);
__storeI64($l11 + 840, $t105);
$t106 = __loadI64($l11 + 2536);
__storeI64($l11 + 832, $t106);
F1523::run(($l11 + 2448) & 0xFFFFFFFF, $l1, $l2, ($l11 + 832) & 0xFFFFFFFF, 0.0, 0.0, $l17, $l12);
$t107 = __loadF64($l11 + 2472);
$l4 = $t107;
$t108 = __loadI32($l11 + 2448);
$t109 = __loadI64($l11 + 2456);
$t110 = __loadI64($l11 + 2464);
F1697::run($t108, $t109, $t110);
F351::run($l50, ($l11 + 2480) & 0xFFFFFFFF);
F352::run($l51, $l64);
} while (false);
$t111 = F1698::run($l1, $l12);
$l66 = $t111;
$t112 = __loadI64($l11 + 2576);
__storeI64($l11 + 1408, $t112);
$t113 = __loadI64($l11 + 2568);
__storeI64($l11 + 1400, $t113);
$t114 = __loadI64($l11 + 2560);
__storeI64($l11 + 1392, $t114);
$l16 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$t115 = __loadI32($l11 + 5552);
$l15 = $t115;
$t116 = __loadI64($l11 + 5544);
$l68 = $t116;
do {
$t117 = __loadI64($l11 + 5560);
$l64 = $t117;
$t118 = __loadI64($l11 + 5568);
$l69 = $t118;
$t119 = __ltu64($l64, $l69);
if ($t119) { break 1; }
F68::run(($l11 + 688) & 0xFFFFFFFF, $l15, $l64, $l69, 152, 538869469);
__storeI64($l11 + 5552, 0);
$t120 = __loadI32($l11 + 688);
$l15 = $t120;
__storeI32($l11 + 5552, $l15);
$t121 = __loadI64($l11 + 696);
__storeI64($l11 + 5568, $t121);
} while (false);
$l15 = ($l15 + (__mul32((($l64 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF;
$t122 = __loadI64($l11 + 1408);
__storeI64($l15 + 16, $t122);
$t123 = __loadI64($l11 + 1400);
__storeI64($l15 + 8, $t123);
$t124 = __loadI64($l11 + 1392);
__storeI64($l15, $t124);
__storeI64($l15 + 28, 0);
__storeI32($l15 + 24, 309776);
__storeI64($l15 + 36, 0);
__storeI32($l15 + 44, 0);
__storeI64($l15 + 96, 0);
__storeI64($l15 + 88, 4741671816366391296);
__storeI64($l15 + 80, 0);
__storeF64($l15 + 72, $l4);
__storeF64($l15 + 64, $l16);
__storeF64($l15 + 56, $l4);
__storeI64($l15 + 48, $l68);
__storeI64($l15 + 104, 0);
__storeI64($l15 + 112, 0);
__storeI328($l15 + 140, 1);
__storeI32($l15 + 136, 0);
__storeI32($l15 + 132, $l66);
__storeI32($l15 + 128, $l7);
__storeI64($l15 + 120, 4607182418800017408);
__storeI32($l15 + 141, 0);
__storeI328($l15 + 145, 0);
__storeI64($l11 + 5560, __add64($l64, 1));
$l64 = __add64($l68, 1);
$t125 = ($l64 === 0);
if ($t125) { break 9; }
__storeI64($l11 + 5544, $l64);
break 17;
} while (false);
$t126 = __loadI328U($l15 + 27);
$l65 = $t126;
F189::run(($l11 + 664) & 0xFFFFFFFF, $l20, $l7);
$t127 = __loadI64($l11 + 680);
$l68 = $t127;
__storeI64($l11 + 2440, $l68);
$t128 = __loadI64($l11 + 672);
__storeI64($l11 + 2432, $t128);
$t129 = __loadI64($l11 + 664);
__storeI64($l11 + 2424, $t129);
do {
do {
$t130 = ($l66 !== 1);
if ($t130) { break 1; }
$t131 = F980::run(($l11 + 2424) & 0xFFFFFFFF);
$t132 = (($t131 & 1) === 0);
if ($t132) { break 2; }
} while (false);
$t133 = ($l68 < 1);
if ($t133) { break 17; }
F61::run(($l11 + 2424) & 0xFFFFFFFF);
break 17;
} while (false);
$l15 = 0;
do {
$t134 = __loadI64($l1 + 1344);
$t135 = !__ltu64($l64, $t134);
if ($t135) { break 1; }
$t136 = __loadI32($l1 + 1336);
$t137 = __loadI32((($t136 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t137;
} while (false);
do {
$t138 = F997::run($l1, $l15, $l8, $l24, $l41);
$l66 = $t138;
$t139 = ($l66 === $l15);
if ($t139) { break 1; }
$t140 = __loadI64($l1 + 1344);
$l69 = $t140;
$t141 = !__ltu64($l64, $l69);
if ($t141) { break 8; }
$t142 = __loadI32($l1 + 1336);
$l15 = $t142;
do {
$t143 = __loadI64($l1 + 1352);
$t144 = ($t143 !== 0);
if ($t144) { break 1; }
__storeI64($l11 + 5816, 0);
__storeI64($l11 + 5832, 0);
__storeI64($l11 + 5824, $l69);
__storeI32($l11 + 5816, $l15);
F169::run(($l11 + 5816) & 0xFFFFFFFF, $l69, $l69, 538869469);
$t145 = __loadI32($l11 + 5816);
$l15 = $t145;
__storeI32($l1 + 1336, $l15);
$t146 = __loadI64($l11 + 5824);
__storeI64($l1 + 1344, $t146);
$t147 = __loadI64($l11 + 5832);
__storeI64($l1 + 1352, $t147);
} while (false);
__storeI32((($l15 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l66);
$l15 = $l66;
} while (false);
$t148 = __loadI64($l1 + 264);
$l64 = $l15;
$t149 = !__ltu64($l64, $t148);
if ($t149) { break 6; }
do {
$t150 = __loadI32($l1 + 256);
$l70 = __mul32($l15, 2936);
$l66 = ($t150 + $l70) & 0xFFFFFFFF;
$t151 = __loadI328U($l66 + 2851);
$t152 = ($t151 !== 20);
if ($t152) { break 1; }
$t153 = ($l68 < 1);
if ($t153) { break 17; }
F61::run(($l11 + 2424) & 0xFFFFFFFF);
break 17;
} while (false);
do {
do {
do {
$t154 = __loadI328U($l66 + 2852);
$t155 = ($t154 + 4294967294) & 0xFFFFFFFF;
if ($t155 === 0) { break 2; } elseif ($t155 === 1) { break 1; } else { break 3; }
} while (false);
do {
$t156 = ($l68 < 1);
if ($t156) { break 1; }
F61::run(($l11 + 2424) & 0xFFFFFFFF);
} while (false);
$t157 = __loadI64($l11 + 5592);
__storeI64($l39 + 16, $t157);
$t158 = __loadI64($l11 + 5576);
__storeI64($l39, $t158);
$t159 = __loadI64($l11 + 5584);
__storeI64($l39 + 8, $t159);
__storeI328($l11 + 1256, 0);
$t160 = __loadI64($l1 + 2936);
$l68 = $t160;
do {
do {
$t161 = __loadI64($l11 + 1312);
$l69 = $t161;
$t162 = ($l69 > 0);
if ($t162) { break 1; }
$l64 = $l68;
$t163 = ($l69 !== -5764607523034234880);
if ($t163) { break 2; }
} while (false);
F179::run($l39);
$t164 = __loadI64($l1 + 2936);
$l64 = $t164;
} while (false);
__storeI32($l11 + 1376, $l7);
__storeI3216($l11 + 1388, 0);
__storeI32($l11 + 1320, 309776);
__storeI64($l11 + 1380, 0);
__fill($__bloodpdfEngineM, $l53, 0, 52);
$t165 = __loadI32($l1 + 2928);
$l15 = $t165;
do {
$t166 = __loadI64($l1 + 2944);
$l69 = $t166;
$t167 = __ltu64($l64, $l69);
if ($t167) { break 1; }
F68::run(($l11 + 616) & 0xFFFFFFFF, $l15, $l64, $l69, 136, 538869469);
$t168 = __loadI32($l11 + 616);
$l15 = $t168;
$t169 = __loadI64($l11 + 624);
$l69 = $t169;
__storeI64($l1 + 2928, 0);
__storeI64($l1 + 2944, $l69);
__storeI32($l1 + 2928, $l15);
} while (false);
__copy($__bloodpdfEngineM, ($l15 + (__mul32((($l64 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 1256) & 0xFFFFFFFF, 136);
__storeI64($l1 + 2936, __add64($l64, 1));
do {
$t170 = __ltu64($l58, $l63);
if ($t170) { break 1; }
$t171 = ($l58 === -1);
if ($t171) { break 8; }
F68::run(($l11 + 600) & 0xFFFFFFFF, $l59, $l58, $l63, 16, 538869469);
$t172 = __loadI32($l11 + 600);
$l59 = $t172;
$t173 = __loadI64($l11 + 608);
$l63 = $t173;
} while (false);
$l15 = ($l59 + (((($l58 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l15 + 8, $l7);
__storeI64($l15, $l68);
$l58 = __add64($l58, 1);
break 18;
} while (false);
do {
$t174 = ($l68 < 1);
if ($t174) { break 1; }
F61::run(($l11 + 2424) & 0xFFFFFFFF);
} while (false);
$t175 = __loadI64($l11 + 5592);
__storeI64($l38 + 16, $t175);
$t176 = __loadI64($l11 + 5576);
__storeI64($l38, $t176);
$t177 = __loadI64($l11 + 5584);
__storeI64($l38 + 8, $t177);
__storeI328($l11 + 1120, 0);
$t178 = __loadI64($l1 + 2912);
$l68 = $t178;
do {
do {
$t179 = __loadI64($l11 + 1176);
$l69 = $t179;
$t180 = ($l69 > 0);
if ($t180) { break 1; }
$l64 = $l68;
$t181 = ($l69 !== -5764607523034234880);
if ($t181) { break 2; }
} while (false);
F179::run($l38);
$t182 = __loadI64($l1 + 2912);
$l64 = $t182;
} while (false);
__storeI32($l11 + 1240, $l7);
__storeI3216($l11 + 1252, 0);
__storeI32($l11 + 1184, 309776);
__storeI64($l11 + 1244, 0);
__fill($__bloodpdfEngineM, $l54, 0, 52);
$t183 = __loadI32($l1 + 2904);
$l15 = $t183;
do {
$t184 = __loadI64($l1 + 2920);
$l69 = $t184;
$t185 = __ltu64($l64, $l69);
if ($t185) { break 1; }
F68::run(($l11 + 648) & 0xFFFFFFFF, $l15, $l64, $l69, 136, 538869469);
$t186 = __loadI32($l11 + 648);
$l15 = $t186;
$t187 = __loadI64($l11 + 656);
$l69 = $t187;
__storeI64($l1 + 2904, 0);
__storeI64($l1 + 2920, $l69);
__storeI32($l1 + 2904, $l15);
} while (false);
__copy($__bloodpdfEngineM, ($l15 + (__mul32((($l64 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 1120) & 0xFFFFFFFF, 136);
__storeI64($l1 + 2912, __add64($l64, 1));
do {
$t188 = __ltu64($l60, $l62);
if ($t188) { break 1; }
$t189 = ($l60 === -1);
if ($t189) { break 6; }
F68::run(($l11 + 632) & 0xFFFFFFFF, $l61, $l60, $l62, 16, 538869469);
$t190 = __loadI32($l11 + 632);
$l61 = $t190;
$t191 = __loadI64($l11 + 640);
$l62 = $t191;
} while (false);
$l15 = ($l61 + (((($l60 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l15 + 8, $l7);
__storeI64($l15, $l68);
$l60 = __add64($l60, 1);
break 17;
} while (false);
F148::run(($l11 + 2392) & 0xFFFFFFFF, $l66, $l8);
F149::run(($l11 + 2360) & 0xFFFFFFFF, $l66);
F150::run(($l11 + 2328) & 0xFFFFFFFF, $l66, $l8);
$t192 = __loadF64($l11 + 2344);
$l71 = $t192;
$t193 = __loadF64($l11 + 2336);
$l10 = $t193;
$t194 = __loadI328U((($l66 + $l47) & 0xFFFFFFFF));
$l72 = $t194;
$t195 = __loadF64($l11 + 2328);
$l73 = $t195;
$t196 = __loadF64($l11 + 2352);
$l74 = $t196;
$t197 = __loadI328U((($l66 + $l48) & 0xFFFFFFFF));
$l75 = $t197;
$t198 = __loadF64($l11 + 2392);
$l4 = $t198;
$t199 = __loadF64($l11 + 2408);
$l76 = $t199;
$t200 = __loadF64($l11 + 2360);
$l77 = $t200;
$t201 = __loadF64($l11 + 2376);
$l78 = $t201;
$l19 = (($l4 + $l76) + $l77) + $l78;
$t202 = __loadF64($l66 + 2688);
$l79 = $t202;
$t203 = __loadF64($l66 + 2680);
$l80 = $t203;
$t204 = __loadI32($l66 + 2808);
$l81 = $t204;
do {
do {
do {
do {
do {
$t205 = ($l6 === 0);
if ($t205) { break 1; }
$t206 = __loadF64($l11 + 2416);
$l82 = $t206;
$t207 = __loadF64($l11 + 2400);
$l83 = $t207;
$t208 = __loadF64($l11 + 2384);
$l84 = $t208;
$t209 = __loadF64($l11 + 2368);
$l85 = $t209;
$l18 = (($l82 + $l83) + $l84) + $l85;
__storeI64($l11 + 1584, 0);
__storeI64($l11 + 1576, 3);
__storeI32($l11 + 1572, 0);
__storeI32($l11 + 1568, 269543);
$t210 = F545::run($l20, $l7, ($l11 + 1568) & 0xFFFFFFFF);
$t211 = $t210 & 1;
if ($t211) { break 2; }
$t212 = F190::run(($l11 + 2424) & 0xFFFFFFFF, $l65);
$t213 = $t212 & 1;
if ($t213) { break 2; }
break 18;
} while (false);
do {
$t214 = ($l68 < 1);
if ($t214) { break 1; }
F61::run(($l11 + 2424) & 0xFFFFFFFF);
} while (false);
$t215 = __loadI328U($l66 + 2853);
$l86 = $t215;
F197::run(($l11 + 584) & 0xFFFFFFFF, ($l66 + 1920) & 0xFFFFFFFF, $l24);
$t216 = __loadI328U($l66 + 1936);
$l65 = $t216;
$t217 = __loadF64($l11 + 592);
$l83 = $t217;
$t218 = __loadI64($l11 + 584);
$l67 = $t218;
F197::run(($l11 + 568) & 0xFFFFFFFF, ($l66 + 1344) & 0xFFFFFFFF, $l24);
$t219 = __loadI64($l11 + 576);
$l87 = $t219;
$t220 = __loadI64($l11 + 568);
$l68 = $t220;
F197::run(($l11 + 552) & 0xFFFFFFFF, ($l66 + 1416) & 0xFFFFFFFF, $l24);
$t221 = __loadI64($l11 + 560);
$l88 = $t221;
$t222 = __loadI64($l11 + 552);
$l69 = $t222;
F197::run(($l11 + 536) & 0xFFFFFFFF, ($l66 + 1440) & 0xFFFFFFFF, $l24);
$l89 = 0;
$t223 = __loadI64($l11 + 544);
$l90 = $t223;
$t224 = __loadI64($l11 + 536);
$l91 = $t224;
do {
$t225 = __loadI328U((($l66 + 1432) & 0xFFFFFFFF));
$t226 = $t225;
if ($t226) { break 1; }
$t227 = __loadI328U($l66 + 2854);
$t228 = $t227;
if ($t228) { break 1; }
$l89 = ((int)(($l67 !== 0))) | ($l32 & ((int)(($l79 > (0.0)))));
} while (false);
$l92 = (int)((($l65 & 255) === 9));
$t229 = $l92;
if ($t229) { break 3; }
$t230 = $l89;
if ($t230) { break 3; }
$l65 = 0;
$t231 = ($l67 === 0);
if ($t231) { break 2; }
$l18 = $l19;
break 4;
} while (false);
$t232 = __loadI328U((($l66 + 1336) & 0xFFFFFFFF));
$t233 = $t232;
if ($t233) { break 16; }
__storeI64($l11 + 1560, 0);
__storeI64($l11 + 1552, 3);
__storeI32($l11 + 1548, 0);
__storeI32($l11 + 1544, 269543);
$t234 = __loadI64($l1 + 2816);
$l64 = $t234;
do {
do {
$t235 = F545::run($l20, $l7, ($l11 + 1544) & 0xFFFFFFFF);
$t236 = (($t235 & 1) === 0);
if ($t236) { break 1; }
__storeI64($l56, 0);
__storeI64($l56 + 8, 0);
__storeI32($l56 + 16, 0);
__storeI32($l11 + 1520, 309776);
F192::run(($l11 + 2224) & 0xFFFFFFFF, $l1, $l2, $l7, $l8, $l24, ($l11 + 1520) & 0xFFFFFFFF, 0, 0.0);
break 2;
} while (false);
__storeI64($l57, 0);
__storeI64($l57 + 8, 0);
__storeI32($l57 + 16, 0);
__storeI32($l11 + 1496, 309776);
F191::run(($l11 + 2224) & 0xFFFFFFFF, $l1, $l2, $l7, $l8, $l24, ($l11 + 1496) & 0xFFFFFFFF, 0, 0.0);
} while (false);
F352::run($l51, $l64);
$t237 = __loadF64($l11 + 2240);
$l16 = $t237;
$t238 = __loadI32($l11 + 2256);
$t239 = __loadI64($l11 + 2264);
$t240 = __loadI64($l11 + 2272);
F141::run($t238, $t239, $t240);
__storeI64($l55, 0);
__storeI64($l55 + 8, 0);
__storeI328($l55 + 16, 0);
$l16 = ($l16 + ((($l74 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l74))[1]) & 9223372036854775807))) ? (0.0) : $l74) : (0.0))) + ((($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
__storeF64($l11 + 2192, $l16);
__storeF64($l11 + 2184, $l16);
break 17;
} while (false);
do {
$l93 = (int)(($l68 !== 0));
$t241 = ($l29 ^ 1) | $l93;
if ($t241) { break 1; }
$t242 = ($l69 !== 0);
if ($t242) { break 1; }
$t243 = ($l91 !== 0);
if ($t243) { break 1; }
$t244 = __loadI328U($l66 + 336);
$t245 = $t244;
if ($t245) { break 2; }
$l65 = 1;
$l18 = $l19;
$t246 = __loadF64($l66 + 2752);
$t247 = (((int)(($t246 <= (0.001)))) === 0);
if ($t247) { break 2; }
break 3;
} while (false);
$l18 = $l19;
$t248 = $l93;
if ($t248) { break 2; }
} while (false);
$l65 = 0;
$t249 = F1644::run($l1, $l2, $l7, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF);
$l18 = $t249;
} while (false);
$t250 = __loadI64($l1 + 264);
$t251 = !__ltu64($l64, $t250);
if ($t251) { break 3; }
$t252 = __loadI32($l1 + 256);
$l66 = ($t252 + $l70) & 0xFFFFFFFF;
do {
do {
$t253 = ($l68 === 1);
if ($t253) { break 1; }
F1467::run(($l11 + 520) & 0xFFFFFFFF, $l66, $l18 - $l19, $l24, $l19);
$l82 = $l18;
$t254 = __loadI64($l11 + 520);
$t255 = ($t254 !== 1);
if ($t255) { break 2; }
$t256 = __loadI64($l11 + 528);
$l87 = $t256;
} while (false);
$t257 = __loadI328U((($l66 + 2853) & 0xFFFFFFFF));
$t258 = F1056::run($t257, \unpack('e', \pack('q', $l87))[1], $l4, $l76, $l77, $l78);
$l82 = $l19 + $t258;
} while (false);
$l16 = $l18;
do {
$t259 = $l92;
if ($t259) { break 1; }
$l16 = $l82;
$t260 = ($l67 !== 1);
if ($t260) { break 1; }
$t261 = __loadI328U((($l66 + 2853) & 0xFFFFFFFF));
$t262 = F1056::run($t261, $l83, $l4, $l76, $l77, $l78);
$l16 = $l19 + $t262;
} while (false);
$l4 = $l19;
do {
$t263 = ($l89 === 0);
if ($t263) { break 1; }
$t264 = F54::run($l18, $l82);
$l4 = $t264;
} while (false);
do {
do {
do {
do {
$t265 = ($l69 !== 1);
if ($t265) { break 1; }
$l4 = \unpack('e', \pack('q', $l88))[1];
$l18 = \unpack('e', \pack('q', $l90))[1];
$t266 = (($l86 & 255) === 0);
if ($t266) { break 2; }
$t267 = F55::run($l4, $l19);
$l4 = $t267;
$t268 = ($l91 !== 1);
if ($t268) { break 15; }
break 4;
} while (false);
$t269 = ($l91 === 1);
if ($t269) { break 2; }
break 14;
} while (false);
$l4 = $l19 + $l4;
$t270 = ($l91 !== 1);
if ($t270) { break 13; }
break 12;
} while (false);
$l18 = \unpack('e', \pack('q', $l90))[1];
$t271 = (($l86 & 255) === 0);
if ($t271) { break 11; }
} while (false);
$t272 = F55::run($l18, $l19);
$l82 = $t272;
break 12;
} while (false);
$t273 = (((int)(($l4 < (0.0)))) === 0);
if ($t273) { break 1; }
$l15 = ($l66 + 72) & 0xFFFFFFFF;
$l49 = $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t274 = ($l49 === 0);
if ($t274) { break 2; }
do {
$t275 = __loadI328U((($l15 + 73) & 0xFFFFFFFF));
$t276 = ($t275 !== 1);
if ($t276) { break 1; }
$l9 = ($l15 + 4294967280) & 0xFFFFFFFF;
$t277 = __loadF64($l9);
$l4 = $t277;
$t278 = __loadI32((($l15 + 56) & 0xFFFFFFFF));
$t279 = F1644::run($l1, $l2, $t278, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF);
$l16 = $t279;
__storeF64($l9, $l16);
$l17 = $l16 - $l4;
__storeF64((($l15 + 4294967288) & 0xFFFFFFFF), (($l17 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807))) ? (0.0) : $l17) : (0.0));
$t280 = F55::run($l4, $l16);
__storeF64($l15, $t280);
} while (false);
$l49 = __add64($l49, -1);
$l15 = ($l15 + 152) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l69 = (__ltu64(1, $l67)) ? $l67 : 1;
$l68 = -1;
$l64 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t281 = ($l64 === $l69);
if ($t281) { break 1; }
$l64 = __add64($l64, 1);
$l49 = $l68;
$l9 = $l65;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t282 = ($l49 === 0);
if ($t282) { break 3; }
$l15 = ($l66 + $l9) & 0xFFFFFFFF;
$t283 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t284 = __loadI32((($l15 + 288) & 0xFFFFFFFF));
$t285 = (__s32($t283) <= __s32($t284));
if ($t285) { break 3; }
$l7 = ($l15 + 152) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l11 + 2000) & 0xFFFFFFFF, $l7, 152);
F1699::run(($l11 + 2000) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 968) & 0xFFFFFFFF, $l15, 152);
F1699::run(($l11 + 968) & 0xFFFFFFFF);
F1700::run($l7);
__copy($__bloodpdfEngineM, $l7, ($l11 + 968) & 0xFFFFFFFF, 152);
F1700::run($l15);
__copy($__bloodpdfEngineM, $l15, ($l11 + 2000) & 0xFFFFFFFF, 152);
$l49 = __add64($l49, 1);
$l9 = ($l9 + 4294967144) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
$t286 = ($l6 === 0);
if ($t286) { break 1; }
$l40 = $l8;
break 2;
} while (false);
$l22 = 1;
do {
$t287 = $l25;
if ($t287) { break 1; }
$l40 = $l26;
break 2;
} while (false);
$l4 = (__ltu64(1, $l67)) ? ($l30 * (__u64tof((__add64($l67, -1))))) : (0.0);
$l15 = ($l66 + 104) & 0xFFFFFFFF;
$l49 = $l67;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t288 = ($l49 === 0);
if ($t288) { break 2; }
$t289 = __loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t290 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t291 = __loadF64($l15);
$l4 = $l4 + (($t289 + $t290) + $t291);
$l49 = __add64($l49, -1);
$l15 = ($l15 + 152) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t292 = __loadI64($l1 + 264);
$t293 = !__ltu64($l14, $t292);
if ($t293) { break 2; }
$t294 = __loadI32($l1 + 256);
$l15 = ($t294 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
F1467::run(($l11 + 392) & 0xFFFFFFFF, $l15, $l4, $l5, $l21);
$t295 = __loadF64($l11 + 5648);
$l16 = $t295;
$t296 = __loadF64($l11 + 5632);
$l17 = $t296;
$t297 = __loadF64($l11 + 5680);
$l18 = $t297;
$t298 = __loadF64($l11 + 5664);
$l19 = $t298;
$l10 = $l4;
do {
$t299 = __loadI64($l11 + 392);
$l49 = $t299;
$t300 = ($l49 !== 1);
if ($t300) { break 1; }
$t301 = __loadI328U((($l15 + 2853) & 0xFFFFFFFF));
$t302 = __loadI64($l11 + 400);
$t303 = F1056::run($t301, \unpack('e', \pack('q', $t302))[1], $l19, $l18, $l17, $l16);
$l10 = $t303;
} while (false);
$t304 = F1103::run($l15, $l10, $l5, $l19, $l18, $l17, $l16);
$l16 = $t304;
do {
$t305 = ($l49 !== 0);
if ($t305) { break 1; }
$l22 = 0;
$t306 = ($l16 == $l4);
if ($t306) { break 2; }
} while (false);
$l22 = 1;
$l26 = $l16;
$l40 = $l16;
$l24 = $l16;
} while (false);
do {
$t307 = (((int)(($l67 === 0))) === 0);
if ($t307) { break 1; }
$l94 = 0;
$l65 = 0;
$l91 = 0;
break 4;
} while (false);
do {
$t308 = (($l36 & 255) === 0);
if ($t308) { break 1; }
$t309 = (($l22 | $l6) === 0);
if ($t309) { break 1; }
$l17 = $l40 + (0.5);
$l65 = 0;
$l64 = 0;
$l69 = $l67;
$l4 = 0.0;
$l68 = 0;
$l94 = 0;
$l91 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l69 = (__ltu64($l69, $l64)) ? $l64 : $l69;
$l15 = ((($l66 + (__mul32((($l64 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$l49 = $l64;
$t310 = ($l67 === $l49);
if ($t310) { break 1; }
$t311 = ($l69 === $l49);
if ($t311) { break 2; }
$l64 = __add64($l49, 1);
$t312 = __loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t313 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t314 = __loadF64($l15);
$l16 = ($t312 + $t313) + $t314;
$l9 = (int)(__ltu64($l68, $l49));
$t315 = ($l9 === 0);
if ($t315) { break 5; }
$t316 = (((int)(((($l30 + $l4) + $l16) > $l17))) === 0);
if ($t316) { break 5; }
do {
$t317 = __ltu64($l94, $l91);
if ($t317) { break 1; }
$t318 = ($l94 === -1);
if ($t318) { break 4; }
F68::run(($l11 + 360) & 0xFFFFFFFF, $l65, $l94, $l91, 16, 538869469);
$t319 = __loadI32($l11 + 360);
$l65 = $t319;
$t320 = __loadI64($l11 + 368);
$l91 = $t320;
} while (false);
$l15 = ($l65 + (((($l94 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI64($l15 + 8, $l49);
__storeI64($l15, $l68);
$l94 = __add64($l94, 1);
$t321 = __loadI32($l11 + 5552);
$l66 = $t321;
$t322 = __loadI64($l11 + 5560);
$l69 = $t322;
$l4 = $l16;
$l68 = $l49;
continue 7;
} while (false);
$t323 = !__ltu64($l68, $l67);
if ($t323) { break 10; }
do {
$t324 = __ltu64($l94, $l91);
if ($t324) { break 1; }
$t325 = ($l94 === -1);
if ($t325) { break 4; }
F68::run(($l11 + 344) & 0xFFFFFFFF, $l65, $l94, $l91, 16, 538869469);
$t326 = __loadI32($l11 + 344);
$l65 = $t326;
$t327 = __loadI64($l11 + 352);
$l91 = $t327;
} while (false);
$l15 = ($l65 + (((($l94 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI64($l15, $l68);
$l94 = __add64($l94, 1);
break 9;
} while (false);
F41::run(269434734, 1536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(269434734, 1570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(269434734, 1592);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ($l15 + 152) & 0xFFFFFFFF;
$l4 = ($l4 + (($l9) ? $l30 : (0.0))) + $l16;
continue 1;
}
break;
}
} while (false);
F68::run(($l11 + 376) & 0xFFFFFFFF, 0, 0, 0, 16, 538869469);
$t328 = __loadI64($l11 + 384);
$l91 = $t328;
$t329 = __loadI32($l11 + 376);
$l15 = $t329;
__storeI64($l15, 0);
$l94 = 1;
$l65 = $l15;
break 2;
} while (false);
F41::run(269434734, 1451);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l15 + 8, $l67);
} while (false);
do {
do {
$l95 = $l27 & $l41;
$l93 = $l95 ^ ((int)((($l36 & 255) === 2)));
$t330 = ($l93 !== 1);
if ($t330) { break 1; }
$t331 = __ltu64($l94, 2);
if ($t331) { break 1; }
$l9 = 0;
$l49 = 0;
F138::run(($l11 + 320) & 0xFFFFFFFF, 0, 0, 0, 16, $l94, 0, 538869469);
$l15 = ((((((($l94 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF) + $l65) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t332 = __loadI32($l11 + 320);
$l52 = $t332;
$t333 = __loadI64($l11 + 336);
$l96 = $t333;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t334 = ($l94 === $l49);
if ($t334) { break 2; }
$t335 = __loadI64($l15 + 8);
$l64 = $t335;
$t336 = __loadI64($l15);
$l68 = $t336;
do {
$t337 = __ltu64($l49, $l96);
if ($t337) { break 1; }
F68::run(($l11 + 304) & 0xFFFFFFFF, $l52, $l49, $l96, 16, 538869469);
$t338 = __loadI32($l11 + 304);
$l52 = $t338;
$t339 = __loadI64($l11 + 312);
$l96 = $t339;
} while (false);
$l7 = ($l52 + $l9) & 0xFFFFFFFF;
__storeI64($l7 + 8, $l64);
__storeI64($l7, $l68);
$l49 = __add64($l49, 1);
$l15 = ($l15 + 4294967280) & 0xFFFFFFFF;
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t340 = ($l91 === 0);
if ($t340) { break 2; }
F70::run($l65);
break 2;
} while (false);
$l52 = $l65;
$l96 = $l91;
} while (false);
$t341 = __loadF64($l11 + 5664);
$l4 = $t341;
$t342 = __loadF64($l11 + 5632);
$l16 = $t342;
$t343 = __loadF64($l11 + 5688);
$l17 = $t343;
$t344 = __loadF64($l11 + 5656);
$l18 = $t344;
do {
do {
do {
$t345 = ($l94 !== 1);
if ($t345) { break 1; }
$l29 = ((int)((($l36 & 255) === 0))) | ((int)(($l34 < 2)));
break 2;
} while (false);
$l29 = 0;
$t346 = (((int)(($l94 === 0))) === 0);
if ($t346) { break 1; }
$l88 = 0;
$l66 = 0;
$l97 = 0;
$l81 = 0;
$l98 = 0;
$l72 = 0;
$l92 = 0;
$l99 = 0;
$l89 = 0;
$l100 = 0;
break 2;
} while (false);
F138::run(($l11 + 280) & 0xFFFFFFFF, 0, 0, 0, 24, $l94, 0, 538869469);
$t347 = __loadI64($l11 + 296);
$l88 = $t347;
$t348 = __loadI32($l11 + 280);
$l66 = $t348;
F138::run(($l11 + 256) & 0xFFFFFFFF, 0, 0, 0, 8, $l94, 0, 538869469);
$t349 = __loadI64($l11 + 272);
$l98 = $t349;
$t350 = __loadI32($l11 + 256);
$l72 = $t350;
F138::run(($l11 + 232) & 0xFFFFFFFF, 0, 0, 0, 8, $l94, 0, 538869469);
$t351 = __loadI64($l11 + 248);
$l99 = $t351;
$t352 = __loadI32($l11 + 232);
$l92 = $t352;
F138::run(($l11 + 208) & 0xFFFFFFFF, 0, 0, 0, 8, $l94, 0, 538869469);
$t353 = __loadI64($l11 + 224);
$l97 = $t353;
$t354 = __loadI32($l11 + 208);
$l81 = $t354;
F138::run(($l11 + 184) & 0xFFFFFFFF, 0, 0, 0, 8, $l94, 0, 538869469);
$t355 = __loadI32($l11 + 184);
$l89 = $t355;
$t356 = __loadI64($l11 + 200);
$l100 = $t356;
} while (false);
$l83 = $l16 + $l4;
$l84 = $l18 + $l17;
$l32 = $l22 & $l29;
$l75 = $l6 | $l22;
$l41 = ($l1 + 1880) & 0xFFFFFFFF;
$l53 = $l35 & 255;
$l55 = $l29 & ((int)(($l53 === 0)));
$l65 = ($l11 + 1624) & 0xFFFFFFFF;
$l38 = __mul32($l12, 2936);
$l101 = 0;
do {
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
do {
do {
do {
do {
do {
$t357 = ($l101 === $l94);
if ($t357) { break 1; }
$l57 = ($l101 & 0xFFFFFFFF);
$l15 = ($l52 + (($l57 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t358 = __loadI64($l15 + 8);
$l49 = $t358;
$t359 = __loadI64($l15);
$l91 = $t359;
$l102 = __sub64($l49, $l91);
$t360 = __ltu64($l49, $l102);
if ($t360) { break 2; }
$l103 = __add64($l101, 1);
$l64 = (__ltu64($l49, $l91)) ? $l91 : $l49;
$l49 = $l64;
$t361 = __loadI64($l11 + 5560);
$l87 = $t361;
$l68 = (__ltu64($l87, $l91)) ? $l91 : $l87;
$l69 = $l68;
$t362 = __loadI32($l11 + 5552);
$l44 = $t362;
$l7 = ($l91 & 0xFFFFFFFF);
$l9 = ($l44 + (__mul32($l7, 152))) & 0xFFFFFFFF;
$l15 = $l9;
$l17 = (__ltu64(1, $l102)) ? ($l30 * (__u64tof((__add64($l102, -1))))) : (0.0);
$l4 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t363 = ($l91 === $l49);
if ($t363) { break 2; }
$t364 = ($l91 === $l69);
if ($t364) { break 5; }
__storeI328((($l15 + 144) & 0xFFFFFFFF), 0);
$t365 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$t366 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$t367 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l4 = (($l4 + $t365) + $t366) + $t367;
$l49 = __add64($l49, -1);
$l69 = __add64($l69, -1);
$l15 = ($l15 + 152) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l18 = $l40 - $l4;
$l15 = $l9;
$l49 = $l91;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t368 = ($l64 === $l49);
if ($t368) { break 2; }
do {
do {
do {
$t369 = (((int)(($l18 > (0.01)))) === 0);
if ($t369) { break 1; }
$t370 = !__ltu64($l49, $l87);
if ($t370) { break 9; }
$t371 = __loadF64((($l15 + 112) & 0xFFFFFFFF));
$t372 = ($t371 <= (0.0));
if ($t372) { break 2; }
$t373 = __loadF64((($l15 + 56) & 0xFFFFFFFF));
$t374 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$t375 = ($t373 > $t374);
if ($t375) { break 2; }
break 3;
} while (false);
$t376 = !__ltu64($l49, $l87);
if ($t376) { break 9; }
$t377 = __loadF64((($l15 + 120) & 0xFFFFFFFF));
$t378 = ($t377 <= (0.0));
if ($t378) { break 1; }
$t379 = __loadF64((($l15 + 56) & 0xFFFFFFFF));
$t380 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$t381 = (((int)(($t379 < $t380))) === 0);
if ($t381) { break 2; }
} while (false);
__storeI328((($l15 + 144) & 0xFFFFFFFF), 1);
} while (false);
$l49 = __add64($l49, 1);
$l15 = ($l15 + 152) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t382 = ($l75 === 0);
if ($t382) { break 15; }
$l19 = 0.0;
$l49 = $l91;
$l4 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l44 + (__mul32((($l49 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t383 = ($l64 === $l49);
if ($t383) { break 2; }
$t384 = ($l68 === $l49);
if ($t384) { break 9; }
$l49 = __add64($l49, 1);
$t385 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$t386 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t385 + $t386;
do {
$t387 = __loadI328U((($l15 + 144) & 0xFFFFFFFF));
$t388 = ($t387 !== 1);
if ($t388) { break 1; }
$t389 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t389);
$l15 = ($l15 + 152) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t390 = __loadF64($l15 + 56);
$l19 = $l16 + ($l19 + $t390);
continue 2;
} while (false);
break;
}
$l4 = ($l40 - $l4) - $l19;
$l71 = (($l4 > (0.0))) ? $l4 : (0.0);
$l15 = (int)(($l4 < (0.0)));
$l25 = (int)(__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807)));
$l73 = ($l25) ? (0.0) : (($l15) ? (-$l4) : (0.0));
$l86 = $l15 | $l25;
$l47 = ($l44 + 144) & 0xFFFFFFFF;
$l67 = __sub64(0, $l64);
$l39 = 0;
$l56 = (0 - (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t391 = ($l39 === 16);
if ($t391) { break 16; }
$l39 = ($l39 + 1) & 0xFFFFFFFF;
$l69 = 0;
$l74 = 0.0;
$l49 = $l91;
$l82 = 0.0;
$l19 = 0.0;
$l10 = 0.0;
$l4 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l44 + (__mul32((($l49 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t392 = ($l64 === $l49);
if ($t392) { break 2; }
$t393 = ($l68 === $l49);
if ($t393) { break 11; }
$l49 = __add64($l49, 1);
$t394 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$t395 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t394 + $t395;
do {
$t396 = __loadI328U((($l15 + 144) & 0xFFFFFFFF));
$t397 = ($t396 !== 1);
if ($t397) { break 1; }
$t398 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t398);
$l15 = ($l15 + 152) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l69 = __add64($l69, 1);
$t399 = __loadF64($l15 + 120);
$l79 = $t399;
$l82 = $l82 + $l79;
$t400 = __loadF64($l15 + 112);
$l19 = $l19 + $t400;
$t401 = __loadF64($l15 + 64);
$l74 = $l74 + ($l79 * $t401);
$t402 = __loadF64($l15 + 56);
$l10 = $l16 + ($l10 + $t402);
continue 2;
} while (false);
break;
}
$t403 = ($l69 === 0);
if ($t403) { break 16; }
do {
do {
$l48 = (int)(($l102 === 0));
$t404 = ($l48 === 0);
if ($t404) { break 1; }
$l25 = 0;
break 2;
} while (false);
$t405 = F721::run($l102, 8, 538869469);
$l25 = ($t405 & 0xFFFFFFFF);
} while (false);
$l16 = ($l40 - $l4) - $l10;
do {
do {
$t406 = (((int)(($l18 > (0.01)))) === 0);
if ($t406) { break 1; }
do {
$t407 = (((int)(($l16 > (0.01)))) === 0);
if ($t407) { break 1; }
$t408 = (((int)(($l19 > (0.0)))) === 0);
if ($t408) { break 1; }
do {
$t409 = (((int)(($l19 < (1.0)))) === 0);
if ($t409) { break 1; }
$t410 = F54::run($l16, ($l86) ? (0.0) : ($l19 * $l71));
$l16 = $t410;
} while (false);
$l4 = 0.0;
$l49 = $l91;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l69 = __add64($l49, -1);
$l90 = __sub64(0, ((__ltu64($l87, $l49)) ? $l49 : $l87));
$l7 = ($l47 + (__mul32((($l49 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l7;
$l49 = $l69;
$t411 = ((__add64($l67, $l49)) === -1);
if ($t411) { break 5; }
$t412 = ((__add64($l90, $l49)) === -1);
if ($t412) { break 14; }
$l7 = ($l15 + 152) & 0xFFFFFFFF;
$l69 = __add64($l49, 1);
$t413 = __loadI328U($l15);
$t414 = $t413;
if ($t414) { continue 1; }
break;
}
$l49 = __add64($l49, 2);
$l15 = ($l15 + 4294967152) & 0xFFFFFFFF;
$t415 = __loadF64($l15 + 80);
$l10 = $t415;
$t416 = __loadF64($l15 + 56);
$t417 = __loadF64($l15 + 112);
$l74 = $t416 + ($l16 * (__fdiv($t417, $l19)));
$t418 = __loadF64($l15 + 88);
$t419 = F55::run($l10, $t418);
$t420 = F620::run($l74, $l10, $t419);
$l10 = $t420;
__storeF64($l15 + 72, $l10);
$l10 = $l10 - $l74;
__storeF64((($l25 + (((((__sub64($l69, $l91)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l4 = $l4 + $l10;
continue 1;
}
} while (false);
$t421 = ($l48 === 0);
if ($t421) { break 20; }
break 22;
} while (false);
$t422 = (((int)(($l16 < (-0.01)))) === 0);
if ($t422) { break 18; }
$t423 = (((int)(($l74 > (0.0)))) === 0);
if ($t423) { break 18; }
$l16 = -$l16;
do {
$t424 = (((int)(($l82 < (1.0)))) === 0);
if ($t424) { break 1; }
$t425 = F54::run($l16, $l82 * $l73);
$l16 = $t425;
} while (false);
$l4 = 0.0;
$l49 = $l91;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l69 = __add64($l49, -1);
$l90 = __sub64(0, ((__ltu64($l87, $l49)) ? $l49 : $l87));
$l7 = ($l47 + (__mul32((($l49 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l7;
$l49 = $l69;
$t426 = ((__add64($l67, $l49)) === -1);
if ($t426) { break 3; }
$t427 = ((__add64($l90, $l49)) === -1);
if ($t427) { break 13; }
$l7 = ($l15 + 152) & 0xFFFFFFFF;
$l69 = __add64($l49, 1);
$t428 = __loadI328U($l15);
$t429 = $t428;
if ($t429) { continue 1; }
break;
}
$l49 = __add64($l49, 2);
$l15 = ($l15 + 4294967152) & 0xFFFFFFFF;
$t430 = __loadF64($l15 + 80);
$l19 = $t430;
$t431 = __loadF64($l15 + 56);
$t432 = __loadF64($l15 + 120);
$t433 = __loadF64($l15 + 64);
$l10 = $t431 - ($l16 * (__fdiv(($t432 * $t433), $l74)));
$t434 = __loadF64($l15 + 88);
$t435 = F55::run($l19, $t434);
$t436 = F620::run($l10, $l19, $t435);
$l19 = $t436;
__storeF64($l15 + 72, $l19);
$l19 = $l19 - $l10;
__storeF64((($l25 + (((((__sub64($l69, $l91)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
$l4 = $l4 + $l19;
continue 1;
}
} while (false);
$t437 = ((\abs($l4)) < (0.01));
if ($t437) { break 17; }
$l70 = ($l25 + $l56) & 0xFFFFFFFF;
$l54 = 0;
$l49 = $l91;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l69 = (__ltu64($l87, $l49)) ? $l49 : $l87;
$l7 = ($l49 & 0xFFFFFFFF);
$l15 = ($l44 + (__mul32($l7, 152))) & 0xFFFFFFFF;
$l7 = ($l70 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t438 = ($l64 === $l49);
if ($t438) { break 1; }
$t439 = ($l69 !== $l49);
if ($t439) { break 2; }
F41::run(269434734, 2167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t440 = $l48;
if ($t440) { break 1; }
F70::run($l25);
} while (false);
$t441 = $l54 & 1;
if ($t441) { continue 4; }
break 19;
} while (false);
$l49 = __add64($l49, 1);
do {
do {
$t442 = __loadI328U((($l15 + 144) & 0xFFFFFFFF));
$t443 = $t442;
if ($t443) { break 1; }
$t444 = __loadF64($l7);
$l16 = $t444;
$t445 = ((int)(($l4 > (0.0)))) & ((int)(($l16 > (0.01))));
if ($t445) { break 2; }
$t446 = ((int)(($l4 < (0.0)))) & ((int)(($l16 < (-0.01))));
if ($t446) { break 2; }
} while (false);
$l15 = ($l15 + 152) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l54 = 1;
__storeI328($l15 + 144, 1);
continue 1;
}
break;
}
} while (false);
$l19 = __u64tof((__add64($l94, -1)));
$l4 = (__ltu64(1, $l94)) ? ($l31 * $l19) : (0.0);
$l49 = $l94;
$l15 = $l72;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t447 = ($l49 === 0);
if ($t447) { break 2; }
$l49 = __add64($l49, -1);
$t448 = __loadF64($l15);
$l4 = $l4 + $t448;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t449 = ($l6 === 0);
if ($t449) { break 1; }
do {
$t450 = $l22;
if ($t450) { break 1; }
do {
do {
$t451 = __loadI64($l1 + 264);
$t452 = !__ltu64($l14, $t451);
if ($t452) { break 1; }
$t453 = __loadI32($l1 + 256);
$l15 = ($t453 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
F197::run(($l11 + 32) & 0xFFFFFFFF, ($l15 + 1416) & 0xFFFFFFFF, $l5);
$t454 = __loadI64($l11 + 32);
$t455 = ($t454 === 1);
if ($t455) { break 2; }
break 16;
} while (false);
F41::run(269434734, 3046);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = 0.0;
$t456 = __loadI328U((($l15 + 2853) & 0xFFFFFFFF));
$t457 = __loadI64($l11 + 40);
$t458 = __loadF64($l11 + 5664);
$t459 = __loadF64($l11 + 5680);
$t460 = __loadF64($l11 + 5632);
$t461 = __loadF64($l11 + 5648);
$t462 = F1056::run($t456, \unpack('e', \pack('q', $t457))[1], $t458, $t459, $t460, $t461);
$l10 = $t462;
$l15 = (int)(($l10 > $l4));
$l18 = ($l15) ? $l10 : (0.0);
$t463 = ($l94 !== 1);
if ($t463) { break 13; }
$l15 = $l22;
$l16 = 0.0;
$t464 = ($l10 > $l4);
if ($t464) { break 3; }
break 16;
} while (false);
$l15 = 1;
$l18 = $l26;
$t465 = ($l94 !== 1);
if ($t465) { break 12; }
$l18 = $l26;
$l15 = $l22;
break 2;
} while (false);
$l15 = 1;
$l18 = $l8;
$t466 = ($l94 !== 1);
if ($t466) { break 11; }
} while (false);
do {
$t467 = ($l15 === 0);
if ($t467) { break 1; }
$t468 = (($l36 & 255) === 0);
if ($t468) { break 10; }
} while (false);
$t469 = __loadF64($l72);
$l4 = $t469;
do {
do {
do {
do {
do {
do {
do {
do {
$t470 = (($l36 & 255) === 0);
if ($t470) { break 1; }
$t471 = ($l34 < 2);
if ($t471) { break 1; }
$l4 = $l18 - $l4;
$t472 = ($l34 + 4294967294) & 0xFFFFFFFF;
if ($t472 === 0) { break 3; } elseif ($t472 === 1) { break 4; } elseif ($t472 === 2) { break 5; } elseif ($t472 === 3) { break 6; } elseif ($t472 === 4) { break 7; } elseif ($t472 === 5) { break 8; } elseif ($t472 === 6) { break 2; } elseif ($t472 === 7) { break 2; } else { break 3; }
} while (false);
$t473 = F55::run($l4, $l18);
__storeF64($l72, $t473);
break 18;
} while (false);
$l17 = 0.0;
$l16 = (($l4 > (0.0))) ? ($l4 * (0.5)) : (($l93) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0));
break 19;
} while (false);
$l17 = 0.0;
$l16 = ($l93) ? $l4 : (0.0);
break 18;
} while (false);
$l17 = 0.0;
$l16 = ($l93) ? (0.0) : $l4;
break 17;
} while (false);
$l17 = 0.0;
$l16 = ($l95) ? $l4 : (0.0);
break 16;
} while (false);
$l17 = 0.0;
$l16 = ($l95) ? (0.0) : $l4;
break 15;
} while (false);
$l16 = $l4 * (0.5);
$l17 = 0.0;
break 14;
} while (false);
$l17 = 0.0;
$l16 = ($l93) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
break 13;
} while (false);
F38::run(269434734, 1699);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 1721);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 1761);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 1780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 1816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 1876);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 1992);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 2083);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l72, $l18);
break 2;
} while (false);
$l17 = 0.0;
$t474 = __ltu64($l94, 2);
if ($t474) { break 2; }
$l16 = 0.0;
$t475 = ($l15 === 0);
if ($t475) { break 3; }
$l17 = 0.0;
$l4 = $l18 - $l4;
$l15 = (int)(($l4 > (0.0)));
$l16 = ($l15) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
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
$t476 = $l34;
if ($t476 === 0) { break 1; } elseif ($t476 === 1) { break 1; } elseif ($t476 === 2) { break 9; } elseif ($t476 === 3) { break 2; } elseif ($t476 === 4) { break 3; } elseif ($t476 === 5) { break 4; } elseif ($t476 === 6) { break 5; } elseif ($t476 === 7) { break 6; } elseif ($t476 === 8) { break 7; } elseif ($t476 === 9) { break 8; } else { break 1; }
} while (false);
$l17 = 0.0;
$t477 = (((int)(($l16 > (0.0)))) === 0);
if ($t477) { break 9; }
$l4 = __fdiv($l16, (__u64tof($l94)));
$l49 = $l94;
$l15 = $l72;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t478 = ($l49 === 0);
if ($t478) { break 11; }
$t479 = __loadF64($l15);
__storeF64($l15, $l4 + $t479);
$l49 = __add64($l49, -1);
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l17 = 0.0;
$l16 = ($l93) ? (0.0) : $l4;
break 11;
} while (false);
$l17 = 0.0;
$l16 = ($l95) ? $l4 : (0.0);
break 10;
} while (false);
$l17 = 0.0;
$l16 = ($l95) ? (0.0) : $l4;
break 9;
} while (false);
$l16 = $l4 * (0.5);
break 8;
} while (false);
$t480 = ($l15 === 0);
if ($t480) { break 3; }
$l17 = __fdiv($l16, $l19);
break 6;
} while (false);
$t481 = ($l15 === 0);
if ($t481) { break 2; }
$l17 = __fdiv($l16, (__u64tof($l94)));
$l16 = $l17 * (0.5);
break 6;
} while (false);
$t482 = ($l15 === 0);
if ($t482) { break 1; }
$l17 = __fdiv($l16, (__u64tof((__add64($l94, 1)))));
$l16 = $l17;
break 5;
} while (false);
$l17 = 0.0;
} while (false);
$l16 = ($l93) ? $l4 : $l17;
break 3;
} while (false);
$l17 = 0.0;
} while (false);
$l16 = 0.0;
} while (false);
$l77 = ($l22) ? $l26 : (-1.0);
$l76 = $l31 + $l17;
$l53 = $l6 & $l27;
$l54 = __mul32($l3, 28);
$l90 = $l94;
$l67 = 0;
$l101 = 0;
$l104 = 0;
$l29 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t483 = ($l67 === $l94);
if ($t483) { break 1; }
$l9 = ($l67 & 0xFFFFFFFF);
$l15 = ($l52 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t484 = __loadI64($l15 + 8);
$l49 = $t484;
$t485 = __loadI64($l15);
$l91 = $t485;
$l68 = __sub64($l49, $l91);
$t486 = !__ltu64($l49, $l68);
if ($t486) { break 2; }
F38::run(269434734, 3349);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t487 = ($l100 === 0);
if ($t487) { break 1; }
F70::run($l89);
} while (false);
do {
$t488 = ($l97 === 0);
if ($t488) { break 1; }
F70::run($l81);
} while (false);
do {
$t489 = ($l99 === 0);
if ($t489) { break 1; }
F70::run($l92);
} while (false);
do {
$t490 = ($l98 === 0);
if ($t490) { break 1; }
F70::run($l72);
} while (false);
F1701::run($l66, $l90, $l88);
do {
$t491 = ($l96 === 0);
if ($t491) { break 1; }
F70::run($l52);
} while (false);
$t492 = __loadI32($l11 + 5552);
$t493 = __loadI64($l11 + 5560);
$t494 = __loadI64($l11 + 5568);
F1702::run($t492, $t493, $t494);
$t495 = $l6;
if ($t495) { break 3; }
$l15 = ($l29 + 88) & 0xFFFFFFFF;
$l49 = $l101;
$l4 = $l83;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t496 = ($l49 === 0);
if ($t496) { break 3; }
$t497 = __loadI32($l15);
F233::run(($l11 + 832) & 0xFFFFFFFF, $t497, $l41);
$l9 = ($l15 + 4294967232) & 0xFFFFFFFF;
$l7 = ($l15 + 4294967216) & 0xFFFFFFFF;
$l49 = __add64($l49, -1);
$l15 = ($l15 + 104) & 0xFFFFFFFF;
$t498 = __loadF64($l7);
$t499 = __loadF64($l9);
$t500 = __loadF64($l11 + 848);
$t501 = F55::run($l4, ($t498 + $t499) + $t500);
$l4 = $t501;
continue 1;
}
} while (false);
$l17 = 0.0;
$l15 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t502 = __loadF64((($l81 + $l15) & 0xFFFFFFFF));
$l18 = ($l75) ? ($l40 - $t502) : (0.0);
$l7 = ($l72 + $l15) & 0xFFFFFFFF;
do {
do {
$t503 = __loadI64((($l89 + $l15) & 0xFFFFFFFF));
$l64 = $t503;
$t504 = (((int)(($l64 === 0))) === 0);
if ($t504) { break 1; }
$l4 = $l18;
break 2;
} while (false);
$l4 = 0.0;
$l17 = __fdiv(((($l18 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l18))[1]) & 9223372036854775807))) ? (0.0) : $l18) : (0.0)), (__u64tof($l64)));
} while (false);
$t505 = __loadF64($l7);
$l18 = $t505;
$l19 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t506 = $l33;
if ($t506 === 0) { break 6; } elseif ($t506 === 1) { break 6; } elseif ($t506 === 2) { break 6; } elseif ($t506 === 3) { break 1; } elseif ($t506 === 4) { break 2; } elseif ($t506 === 5) { break 3; } elseif ($t506 === 6) { break 4; } elseif ($t506 === 7) { break 5; } elseif ($t506 === 8) { break 7; } elseif ($t506 === 9) { break 8; } else { break 6; }
} while (false);
$l10 = 0.0;
$l4 = ($l28) ? (0.0) : $l4;
break 13;
} while (false);
$l10 = 0.0;
$l4 = ($l53) ? $l4 : (0.0);
break 12;
} while (false);
$l10 = 0.0;
$l4 = ($l53) ? (0.0) : $l4;
break 11;
} while (false);
$l4 = $l4 * (0.5);
$l10 = 0.0;
break 10;
} while (false);
$t507 = __ltu64($l68, 2);
if ($t507) { break 1; }
$t508 = ($l19 > (0.0));
if ($t508) { break 4; }
} while (false);
$l10 = 0.0;
$l4 = ($l28) ? $l4 : (0.0);
break 8;
} while (false);
do {
$t509 = ($l68 === 0);
if ($t509) { break 1; }
$t510 = ($l19 > (0.0));
if ($t510) { break 7; }
} while (false);
$l10 = 0.0;
$l4 = ($l28) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
break 7;
} while (false);
$t511 = ($l19 > (0.0));
if ($t511) { break 4; }
$l10 = 0.0;
$l4 = ($l28) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
break 6;
} while (false);
$l10 = __fdiv($l19, (__u64tof((__add64($l68, -1)))));
$l4 = 0.0;
break 5;
} while (false);
$l16 = 0.0;
$l4 = $l4 - $l83;
$t512 = ($l4 < (0.0));
if ($t512) { break 1; }
$t513 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807));
if ($t513) { break 1; }
$l16 = (($l4 > (0.0))) ? $l4 : (0.0);
} while (false);
do {
do {
do {
do {
do {
do {
$t514 = (($l60 | $l58) === 0);
if ($t514) { break 1; }
$t515 = __loadI64($l1 + 264);
$t516 = !__ltu64($l14, $t515);
if ($t516) { break 4; }
$l19 = $l26;
$t517 = $l22;
if ($t517) { break 3; }
$t518 = __loadI32($l1 + 256);
$l15 = ($t518 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
F1467::run($l11, $l15, $l16, $l5, $l21);
$t519 = __loadI64($l11);
$t520 = ($t519 !== 1);
if ($t520) { break 2; }
$t521 = __loadI328U((($l15 + 2853) & 0xFFFFFFFF));
$t522 = __loadI64($l11 + 8);
$t523 = __loadF64($l11 + 5664);
$l4 = $t523;
$t524 = __loadF64($l11 + 5680);
$l17 = $t524;
$t525 = __loadF64($l11 + 5632);
$l18 = $t525;
$t526 = __loadF64($l11 + 5648);
$l19 = $t526;
$t527 = F1056::run($t521, \unpack('e', \pack('q', $t522))[1], $l4, $l17, $l18, $l19);
$t528 = F1103::run($l15, $t527, $l5, $l4, $l17, $l18, $l19);
$l19 = $t528;
break 3;
} while (false);
do {
$t529 = ($l63 === 0);
if ($t529) { break 1; }
F70::run($l59);
} while (false);
$t530 = (((int)(($l62 === 0))) === 0);
if ($t530) { break 4; }
break 5;
} while (false);
$t531 = __loadF64($l11 + 5664);
$t532 = __loadF64($l11 + 5680);
$t533 = __loadF64($l11 + 5632);
$t534 = __loadF64($l11 + 5648);
$t535 = F1103::run($l15, $l16, $l5, $t531, $t532, $t533, $t534);
$l19 = $t535;
} while (false);
$l4 = 0.5;
do {
do {
do {
do {
do {
$t536 = ($l33 + 4294967293) & 0xFFFFFFFF;
if ($t536 === 0) { break 1; } elseif ($t536 === 1) { break 3; } elseif ($t536 === 2) { break 2; } elseif ($t536 === 3) { break 5; } elseif ($t536 === 4) { break 4; } elseif ($t536 === 5) { break 5; } elseif ($t536 === 6) { break 5; } else { break 4; }
} while (false);
$l4 = ($l28) ? (0.0) : (1.0);
break 4;
} while (false);
$l4 = ($l53) ? (0.0) : (1.0);
break 3;
} while (false);
$l4 = ($l53) ? (1.0) : (0.0);
break 2;
} while (false);
$l4 = ($l28) ? (1.0) : (0.0);
} while (false);
$l79 = ($l93) ? (1.0) : (0.0);
$l74 = ($l93) ? (0.0) : (1.0);
$l24 = ($l95) ? (1.0) : (0.0);
$l82 = ($l95) ? (0.0) : (1.0);
$l15 = $l61;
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
$t537 = ($l60 === 0);
if ($t537) { break 1; }
$t538 = __loadI64($l15);
$l49 = $t538;
$t539 = __loadI64($l1 + 2912);
$l64 = $t539;
$t540 = !__ltu64($l49, $l64);
if ($t540) { break 9; }
$l9 = 0;
do {
$t541 = __loadI64($l1 + 1344);
$t542 = __loadI32((($l15 + 8) & 0xFFFFFFFF));
$l7 = $t542;
$t543 = !__ltu64($l7, $t541);
if ($t543) { break 1; }
$t544 = __loadI32($l1 + 1336);
$t545 = __loadI32((($t544 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t545;
} while (false);
$t546 = __loadI64($l1 + 264);
$t547 = !__ltu64($l9, $t546);
if ($t547) { break 2; }
$l17 = 0.5;
$t548 = __loadI32($l1 + 256);
$t549 = __loadI328U((($t548 + (__mul32($l9, 2936))) & 0xFFFFFFFF) + 2890);
$t550 = F1026::run($l35, $t549);
$t551 = (($t550 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t551 === 0) { break 7; } elseif ($t551 === 1) { break 6; } elseif ($t551 === 2) { break 5; } elseif ($t551 === 3) { break 8; } else { break 4; }
} while (false);
do {
$t552 = ($l62 === 0);
if ($t552) { break 1; }
F70::run($l61);
} while (false);
$l15 = $l59;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t553 = ($l58 === 0);
if ($t553) { break 2; }
do {
$t554 = __loadI64($l15);
$l49 = $t554;
$t555 = __loadI64($l1 + 2936);
$l64 = $t555;
$t556 = !__ltu64($l49, $l64);
if ($t556) { break 1; }
$l9 = 0;
do {
$t557 = __loadI64($l1 + 1344);
$t558 = __loadI32((($l15 + 8) & 0xFFFFFFFF));
$l7 = $t558;
$t559 = !__ltu64($l7, $t557);
if ($t559) { break 1; }
$t560 = __loadI32($l1 + 1336);
$t561 = __loadI32((($t560 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t561;
} while (false);
$t562 = __loadI64($l1 + 264);
$t563 = !__ltu64($l9, $t562);
if ($t563) { break 5; }
$l17 = 0.5;
do {
do {
do {
do {
do {
$t564 = __loadI32($l1 + 256);
$t565 = __loadI328U((($t564 + (__mul32($l9, 2936))) & 0xFFFFFFFF) + 2890);
$t566 = F1026::run($l35, $t565);
$t567 = (($t566 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t567 === 0) { break 1; } elseif ($t567 === 1) { break 2; } elseif ($t567 === 2) { break 3; } elseif ($t567 === 3) { break 5; } else { break 4; }
} while (false);
$l17 = $l74;
break 4;
} while (false);
$l17 = $l24;
break 3;
} while (false);
$l17 = $l82;
break 2;
} while (false);
$l17 = $l79;
} while (false);
$l18 = ($l6) ? $l17 : $l4;
$l17 = ($l6) ? $l4 : $l17;
$l10 = $l84 + ($l8 * $l17);
$t568 = __loadI32($l1 + 2928);
$l7 = $t568;
do {
$t569 = __loadI64($l1 + 2944);
$t570 = ($t569 !== 0);
if ($t570) { break 1; }
__storeI64($l11 + 5696, 0);
__storeI64($l11 + 5712, 0);
__storeI64($l11 + 5704, $l64);
__storeI32($l11 + 5696, $l7);
F283::run(($l11 + 5696) & 0xFFFFFFFF, $l64, $l64, 538869469);
$t571 = __loadI32($l11 + 5696);
$l7 = $t571;
__storeI32($l1 + 2928, $l7);
$t572 = __loadI64($l11 + 5704);
__storeI64($l1 + 2936, $t572);
$t573 = __loadI64($l11 + 5712);
__storeI64($l1 + 2944, $t573);
} while (false);
$l9 = __mul32((($l49 & 0xFFFFFFFF)), 136);
__storeF64((($l7 + $l9) & 0xFFFFFFFF) + 88, $l10);
$t574 = __loadI32($l1 + 2928);
__storeF64((($t574 + $l9) & 0xFFFFFFFF) + 96, $l83 + ($l19 * $l18));
$t575 = __loadI32($l1 + 2928);
__storeF64((($t575 + $l9) & 0xFFFFFFFF) + 104, $l17);
$t576 = __loadI32($l1 + 2928);
__storeF64((($t576 + $l9) & 0xFFFFFFFF) + 112, $l18);
$t577 = __loadI32($l1 + 2928);
__storeI328((($t577 + $l9) & 0xFFFFFFFF) + 133, 1);
} while (false);
$l58 = __add64($l58, -1);
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = $l59;
$t578 = ($l63 === 0);
if ($t578) { break 12; }
break 11;
} while (false);
F41::run(269434734, 4182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 4287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = $l79;
break 4;
} while (false);
$l17 = $l82;
break 3;
} while (false);
$l17 = $l24;
break 2;
} while (false);
$l17 = $l74;
} while (false);
$l18 = ($l6) ? $l17 : $l4;
$l17 = ($l6) ? $l4 : $l17;
$l10 = $l84 + ($l8 * $l17);
$t579 = __loadI32($l1 + 2904);
$l7 = $t579;
do {
$t580 = __loadI64($l1 + 2920);
$t581 = ($t580 !== 0);
if ($t581) { break 1; }
__storeI64($l11 + 5720, 0);
__storeI64($l11 + 5736, 0);
__storeI64($l11 + 5728, $l64);
__storeI32($l11 + 5720, $l7);
F283::run(($l11 + 5720) & 0xFFFFFFFF, $l64, $l64, 538869469);
$t582 = __loadI32($l11 + 5720);
$l7 = $t582;
__storeI32($l1 + 2904, $l7);
$t583 = __loadI64($l11 + 5728);
__storeI64($l1 + 2912, $t583);
$t584 = __loadI64($l11 + 5736);
__storeI64($l1 + 2920, $t584);
} while (false);
$l9 = __mul32((($l49 & 0xFFFFFFFF)), 136);
__storeF64((($l7 + $l9) & 0xFFFFFFFF) + 88, $l10);
$t585 = __loadI32($l1 + 2904);
__storeF64((($t585 + $l9) & 0xFFFFFFFF) + 96, $l83 + ($l19 * $l18));
$t586 = __loadI32($l1 + 2904);
__storeF64((($t586 + $l9) & 0xFFFFFFFF) + 104, $l17);
$t587 = __loadI32($l1 + 2904);
__storeF64((($t587 + $l9) & 0xFFFFFFFF) + 112, $l18);
$t588 = __loadI32($l1 + 2904);
__storeI328((($t588 + $l9) & 0xFFFFFFFF) + 133, 1);
} while (false);
$l60 = __add64($l60, -1);
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(269434734, 4105);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l61);
} while (false);
__storeI64($l11 + 848, $l104);
__storeI64($l11 + 840, $l101);
__storeI32($l11 + 836, 0);
__storeI32($l11 + 832, $l29);
F1466::run($l0, $l1, $l2, 4, $l3, $l12, ($l11 + 5664) & 0xFFFFFFFF, ($l11 + 5632) & 0xFFFFFFFF, ($l11 + 5600) & 0xFFFFFFFF, $l23, $l16, $l22, $l26, $l5, $l21, $l37, $l43, $l42, ($l11 + 5576) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF);
do {
$t589 = __loadI64($l11 + 5592);
$t590 = ($t589 < 1);
if ($t590) { break 1; }
F61::run(($l11 + 5576) & 0xFFFFFFFF);
} while (false);
F1214::run($l1, $l46);
F1051::run($l1, $l45);
$__bloodpdfEngineG0 = ($l11 + 5840) & 0xFFFFFFFF;
return;
} while (false);
do {
$l64 = __add64($l68, 1);
$t591 = ($l64 === 0);
if ($t591) { break 1; }
$l10 = __fdiv($l19, (__u64tof($l64)));
$l4 = $l10;
break 3;
} while (false);
F38::run(269434734, 3502);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = __fdiv($l19, (__u64tof($l68)));
$l4 = $l10 * (0.5);
} while (false);
$l102 = __add64($l67, 1);
$l80 = $l83 + $l16;
$l85 = $l84 + $l16;
$l103 = __add64(($l91 ^ -1), $l49);
$t592 = __loadF64((($l92 + $l15) & 0xFFFFFFFF));
$l31 = $t592;
$l68 = 0;
$l15 = __mul32($l9, 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l49 = __sub64($l103, $l68);
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t593 = ($l49 === -1);
if ($t593) { break 2; }
$l64 = ($l28) ? $l49 : $l68;
$l87 = __add64($l64, $l91);
$t594 = __loadI64($l11 + 5560);
$t595 = !__ltu64($l87, $t594);
if ($t595) { break 3; }
$t596 = !__ltu64($l67, $l90);
if ($t596) { break 4; }
$t597 = __loadI64((($l66 + $l15) & 0xFFFFFFFF) + 8);
$l69 = $t597;
$t598 = !__ltu64($l64, $l69);
if ($t598) { break 5; }
$t599 = __loadI32($l11 + 5552);
$l44 = $t599;
do {
$t600 = ($l88 !== 0);
if ($t600) { break 1; }
__storeI64($l11 + 5792, 0);
__storeI64($l11 + 5808, 0);
__storeI64($l11 + 5800, $l90);
__storeI32($l11 + 5792, $l66);
F1703::run(($l11 + 5792) & 0xFFFFFFFF, $l90, $l90);
$t601 = __loadI32($l11 + 5792);
$l66 = $t601;
$t602 = __loadI64((($l66 + $l15) & 0xFFFFFFFF) + 8);
$l69 = $t602;
$t603 = __loadI64($l11 + 5808);
$l88 = $t603;
$t604 = __loadI64($l11 + 5800);
$l90 = $t604;
} while (false);
$t605 = !__ltu64($l64, $l69);
if ($t605) { break 6; }
$l65 = ($l64 & 0xFFFFFFFF);
$l9 = ($l66 + $l15) & 0xFFFFFFFF;
$t606 = __loadI32($l9);
$l7 = $t606;
do {
$t607 = __loadI64($l9 + 16);
$t608 = ($t607 !== 0);
if ($t608) { break 1; }
__storeI64($l11 + 5768, 0);
__storeI64($l11 + 5784, 0);
__storeI64($l11 + 5776, $l69);
__storeI32($l11 + 5768, $l7);
F788::run(($l11 + 5768) & 0xFFFFFFFF, $l69, $l69, 538869469);
$t609 = __loadI32($l11 + 5768);
$l7 = $t609;
$t610 = __loadI64($l11 + 5776);
$l64 = $t610;
$t611 = __loadI64($l11 + 5784);
__storeI64($l9 + 16, $t611);
__storeI64($l9 + 8, $l64);
__storeI32($l9, $l7);
} while (false);
$l9 = ($l7 + (__mul32($l65, 112))) & 0xFFFFFFFF;
$t612 = __loadI328U($l9);
$l7 = $t612;
__storeI328($l9, 0);
$l68 = __add64($l68, 1);
$l49 = __add64($l49, -1);
$t613 = ($l7 === 0);
if ($t613) { continue 1; }
break;
}
__copy($__bloodpdfEngineM, ($l11 + 1696) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 104);
$t614 = __loadI32($l11 + 1784);
F233::run(($l11 + 832) & 0xFFFFFFFF, $t614, $l41);
do {
$t615 = __loadI64($l1 + 264);
$l7 = ($l44 + (__mul32((($l87 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF;
$t616 = __loadI32($l7 + 132);
$l9 = $t616;
$t617 = !__ltu64($l9, $t615);
if ($t617) { break 1; }
$t618 = __loadF64($l11 + 856);
$l71 = $t618;
$t619 = __loadF64($l11 + 848);
$l74 = $t619;
$t620 = __loadF64($l11 + 840);
$l73 = $t620;
$t621 = __loadF64($l11 + 832);
$l82 = $t621;
$t622 = __loadI328U($l7 + 143);
$l38 = $t622;
$t623 = __loadF64($l7 + 104);
$l79 = $t623;
$t624 = __loadF64($l7 + 96);
$t625 = __loadI328U($l7 + 142);
$l19 = $t624 + (($t625) ? $l17 : (0.0));
$t626 = __loadI32($l1 + 256);
$l9 = ($t626 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t627 = __loadI32($l9 + 2800);
$l44 = $t627;
$t628 = __loadI328U($l9 + 2852);
$l25 = $t628;
$t629 = __loadI328U($l9 + 2890);
$t630 = F1026::run($l35, $t629);
$l65 = $t630 & 255;
do {
do {
do {
do {
do {
do {
$t631 = ($l6 === 0);
if ($t631) { break 1; }
$t632 = __loadI328U((($l9 + 1528) & 0xFFFFFFFF));
$l39 = $t632;
$t633 = __loadI328U((($l9 + 1480) & 0xFFFFFFFF));
$l70 = $t633;
$t634 = ($l70 === 0);
if ($t634) { break 14; }
$t635 = (($l39 & 255) === 0);
if ($t635) { break 14; }
$t636 = __loadI328U((($l9 + 1360) & 0xFFFFFFFF));
$t637 = $t636 | ((($l65 === 1)) ? 0 : $l65);
if ($t637) { break 3; }
F148::run(($l11 + 832) & 0xFFFFFFFF, $l9, $l8);
$t638 = __loadF64($l11 + 848);
$l71 = $t638;
$t639 = __loadF64($l11 + 832);
$l73 = $t639;
F149::run(($l11 + 832) & 0xFFFFFFFF, $l9);
$t640 = __loadF64($l11 + 832);
$l105 = $t640;
$t641 = __loadF64($l11 + 848);
$l106 = $t641;
$l78 = (($l73 + $l71) + $l105) + $l106;
$t642 = __loadF64($l11 + 1720);
$l107 = $t642;
$l108 = (($l18 - $l82) - $l74) - $l78;
$t643 = F1103::run($l9, (($l108 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l108))[1]) & 9223372036854775807))) ? (0.0) : $l108) : (0.0), $l24, $l73, $l71, $l105, $l106);
$t644 = F55::run($l107, $l78 + $t643);
$l71 = $t644;
$t645 = (((int)(($l71 > ($l107 + (0.01))))) === 0);
if ($t645) { break 3; }
$t646 = __loadI328U($l7 + 140);
$t647 = $t646;
if ($t647) { break 2; }
$t648 = __loadI328U($l7 + 141);
$t649 = $t648;
if ($t649) { break 2; }
do {
$t650 = __loadI328U($l11 + 1798);
$t651 = (($t650 & 14) === 4);
if ($t651) { break 1; }
$t652 = __loadI32($l7 + 128);
$t653 = F1306::run($l1, $t652, 0);
$t654 = (($t653 & 1) === 0);
if ($t654) { break 3; }
} while (false);
__storeF64($l11 + 1440, $l71);
__storeI64($l11 + 1432, 1);
$t655 = __loadI32($l7 + 128);
$t656 = __loadF64($l7 + 72);
F137::run(($l11 + 832) & 0xFFFFFFFF, $l1, $l2, $t655, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, 1, $t656, ($l11 + 1432) & 0xFFFFFFFF);
$t657 = __loadI32($l11 + 1728);
$t658 = __loadI64($l11 + 1736);
$t659 = __loadI64($l11 + 1744);
F141::run($t657, $t658, $t659);
__copy($__bloodpdfEngineM, ($l11 + 1696) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF, 104);
break 3;
} while (false);
$t660 = __loadI328U((($l9 + 1552) & 0xFFFFFFFF));
$l39 = $t660;
$t661 = __loadI328U((($l9 + 1504) & 0xFFFFFFFF));
$l70 = $t661;
$t662 = ($l70 === 0);
if ($t662) { break 5; }
$t663 = ($l65 > 1);
if ($t663) { break 5; }
$t664 = (($l39 & 255) === 0);
if ($t664) { break 5; }
$t665 = __loadI328U((($l9 + 1336) & 0xFFFFFFFF));
$t666 = $t665;
if ($t666) { break 5; }
$t667 = __loadI328U($l7 + 140);
$t668 = $t667;
if ($t668) { break 5; }
F148::run(($l11 + 832) & 0xFFFFFFFF, $l9, $l8);
$t669 = __loadF64($l11 + 856);
$l74 = $t669;
$t670 = __loadF64($l11 + 840);
$l82 = $t670;
F149::run(($l11 + 832) & 0xFFFFFFFF, $l9);
$t671 = __loadF64($l11 + 856);
$l108 = $t671;
$t672 = __loadF64($l11 + 840);
$l105 = $t672;
$l106 = (($l74 + $l82) + $l108) + $l105;
$l78 = (($l18 - $l71) - $l73) - $l106;
$l78 = (($l78 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l78))[1]) & 9223372036854775807))) ? (0.0) : $l78) : (0.0);
$t673 = __loadI328U($l7 + 141);
$t674 = ($t673 !== 1);
if ($t674) { break 3; }
$t675 = F945::run($l9, $l78, $l8, $l82, $l74, $l105, $l108);
$l74 = $t675;
break 4;
} while (false);
F1704::run($l1, $l2, ($l11 + 1696) & 0xFFFFFFFF, $l71);
} while (false);
$t676 = ($l65 !== 7);
if ($t676) { break 11; }
$t677 = __loadI32($l1 + 256);
$t678 = __loadI64($l1 + 264);
$l49 = $t678;
$t679 = F217::run(($l11 + 1696) & 0xFFFFFFFF, $l74, $l50, (($l49 === 0)) ? 437376 : $t677, $l49);
$t680 = F55::run($l82, $l31 - $t679);
$l74 = $t680;
break 12;
} while (false);
$t681 = __loadI32($l7 + 128);
$t682 = F199::run($l1, $l2, $t681, $l9, $l78, $l8, $l82, $l74, $l105, $l108, $l73, $l71);
$l74 = $t682;
} while (false);
$l74 = $l106 + $l74;
$t683 = __loadF64($l11 + 1712);
$t684 = (((int)(((\abs(($l74 - $t683))) > (0.01)))) === 0);
if ($t684) { break 1; }
$t685 = __loadF64($l11 + 1720);
$l82 = $t685;
do {
$t686 = __loadI328U($l7 + 141);
$t687 = ($t686 !== 1);
if ($t687) { break 1; }
$t688 = __loadI64($l1 + 1512);
$t689 = !__ltu64($l13, $t688);
if ($t689) { break 9; }
$t690 = __loadI32($l7 + 132);
$t691 = __loadI32($l1 + 1504);
$t692 = __loadI32((($t691 + $l54) & 0xFFFFFFFF) + 20);
F1481::run(($l11 + 832) & 0xFFFFFFFF, $l1, $l2, $t690, $t692, $l7, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, 1, $l74, 1, $l82);
$t693 = __loadI32($l11 + 1728);
$t694 = __loadI64($l11 + 1736);
$t695 = __loadI64($l11 + 1744);
F141::run($t693, $t694, $t695);
__copy($__bloodpdfEngineM, ($l11 + 1696) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF, 104);
break 2;
} while (false);
__storeF64($l11 + 1424, $l82);
__storeI64($l11 + 1416, 1);
$t696 = __loadI32($l7 + 128);
F137::run(($l11 + 832) & 0xFFFFFFFF, $l1, $l2, $t696, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, 1, $l74, ($l11 + 1416) & 0xFFFFFFFF);
$t697 = __loadI32($l11 + 1728);
$t698 = __loadI64($l11 + 1736);
$t699 = __loadI64($l11 + 1744);
F141::run($t697, $t698, $t699);
__copy($__bloodpdfEngineM, ($l11 + 1696) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF, 104);
} while (false);
$l74 = ($l83 + $l4) + $l19;
$t700 = __loadF64($l11 + 1712);
$t701 = F1705::run((int)((($l39 & 255) === 0)), (int)(($l70 === 0)), $l65, $l18, $t700, $l71, $l73, $l93, $l95);
$l82 = $l85 + $t701;
$t702 = __loadF64($l11 + 1720);
$l71 = ($l4 + $l19) + $t702;
break 10;
} while (false);
F41::run(269434734, 3563);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = ((__ltu64($l102, $l94)) ? $l76 : (0.0)) + ($l16 + $l18);
$l67 = $l102;
continue 10;
} while (false);
F41::run(269434734, 3546);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 3555);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 3555);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 3550);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 3908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t703 = __loadF64($l11 + 1720);
$t704 = F1705::run((int)(($l70 === 0)), (int)((($l39 & 255) === 0)), $l65, $l18, $t703, $l82, $l74, $l93, $l95);
$l74 = $t704;
} while (false);
$l74 = $l80 + $l74;
$t705 = __loadF64($l11 + 1712);
$l71 = ($l4 + $l19) + $t705;
$l82 = ($l84 + $l4) + $l19;
} while (false);
$t706 = __loadF64($l11 + 1696);
$t707 = __loadF64($l11 + 1704);
F171::run($l1, ($l11 + 1696) & 0xFFFFFFFF, $l82 - $t706, $l74 - $t707);
do {
do {
$t708 = $l25 & 255;
if ($t708) { break 1; }
$t709 = ($l44 === 2294967296);
if ($t709) { break 1; }
$t710 = F254::run(($l11 + 1696) & 0xFFFFFFFF, $l51);
$l49 = $t710;
$t711 = __loadI64($l1 + 2816);
$l64 = $t711;
$t712 = !__ltu64($l49, $l64);
if ($t712) { break 2; }
$t713 = __loadI32($l1 + 2808);
$l9 = $t713;
do {
$t714 = __loadI64($l1 + 2824);
$t715 = ($t714 !== 0);
if ($t715) { break 1; }
__storeI64($l11 + 5744, 0);
__storeI64($l11 + 5760, 0);
__storeI64($l11 + 5752, $l64);
__storeI32($l11 + 5744, $l9);
F255::run(($l11 + 5744) & 0xFFFFFFFF, $l64, $l64, 538869469);
$t716 = __loadI32($l11 + 5744);
$l9 = $t716;
__storeI32($l51, $l9);
$t717 = __loadI64($l11 + 5752);
__storeI64($l51 + 8, $t717);
$t718 = __loadI64($l11 + 5760);
__storeI64($l51 + 16, $t718);
} while (false);
__storeI32((($l9 + (__mul32((($l49 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF) + 640, $l44);
} while (false);
F932::run($l1, ($l11 + 1696) & 0xFFFFFFFF, $l8, $l77, $l27);
do {
$t719 = __ltu64($l101, $l104);
if ($t719) { break 1; }
$t720 = ($l101 === -1);
if ($t720) { break 5; }
F68::run(($l11 + 16) & 0xFFFFFFFF, $l29, $l101, $l104, 104, 538869469);
$t721 = __loadI32($l11 + 16);
$l29 = $t721;
$t722 = __loadI64($l11 + 24);
$l104 = $t722;
} while (false);
$l4 = $l10 + ($l30 + (($l79 + (($l38) ? $l17 : (0.0))) + $l71));
__copy($__bloodpdfEngineM, ($l29 + (__mul32((($l101 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l11 + 1696) & 0xFFFFFFFF, 104);
$l101 = __add64($l101, 1);
continue 2;
} while (false);
break;
}
break;
}
F41::run(269434734, 4019);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(269434734, 4035);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t723 = ($l102 === 0);
if ($t723) { break 4; }
break 3;
} while (false);
$t724 = $l48;
if ($t724) { break 3; }
} while (false);
F70::run($l25);
} while (false);
F138::run(($l11 + 160) & 0xFFFFFFFF, 0, 0, 0, 112, $l102, 0, 538869469);
$t725 = __loadI32($l11 + 160);
$l44 = $t725;
$t726 = __loadI64($l11 + 176);
$l69 = $t726;
break 2;
} while (false);
$l69 = 0;
$l44 = 0;
} while (false);
$l68 = 0;
$l49 = __sub64($l87, $l91);
$l67 = (__ltu64($l87, $l49)) ? 0 : $l49;
$l64 = __sub64($l64, $l91);
$l18 = 0.0;
$l15 = 0;
$l79 = 0.0;
$l82 = 0.0;
$l49 = 0;
do {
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
$t727 = ($l64 === $l49);
if ($t727) { break 1; }
$t728 = ($l67 === $l49);
if ($t728) { break 2; }
do {
$t729 = __loadI328U((($l9 + 142) & 0xFFFFFFFF));
$t730 = ($t729 !== 1);
if ($t730) { break 1; }
$l68 = __add64($l68, 1);
$t731 = ($l68 === 0);
if ($t731) { break 4; }
} while (false);
do {
$t732 = __loadI328U((($l9 + 143) & 0xFFFFFFFF));
$t733 = ($t732 !== 1);
if ($t733) { break 1; }
$l68 = __add64($l68, 1);
$t734 = ($l68 === 0);
if ($t734) { break 5; }
} while (false);
do {
$t735 = __loadI328U((($l9 + 140) & 0xFFFFFFFF));
$t736 = ($t735 !== 1);
if ($t736) { break 1; }
__storeI64($l11 + 1992, 0);
__storeI64($l11 + 1984, 0);
__storeI64($l11 + 1976, 0);
$t737 = __loadI64($l1 + 264);
$t738 = !__ltu64($l14, $t737);
if ($t738) { break 6; }
$t739 = __loadI64($l1 + 1512);
$t740 = __loadI32((($l9 + 128) & 0xFFFFFFFF));
$l7 = $t740;
$t741 = !__ltu64($l7, $t739);
if ($t741) { break 7; }
$t742 = __loadI32($l1 + 256);
$t743 = __loadI32($l1 + 1504);
$t744 = __loadI32((($t743 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 20);
F1142::run(($l11 + 1976) & 0xFFFFFFFF, $l2, $l9, ($t742 + $l38) & 0xFFFFFFFF, $l12, $t744, ($l11 + 5576) & 0xFFFFFFFF);
do {
do {
$t745 = ($l6 === 0);
if ($t745) { break 1; }
$t746 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
$l4 = $t746;
break 2;
} while (false);
do {
do {
$t747 = ($l53 === 1);
if ($t747) { break 1; }
$l4 = $l8;
$t748 = ($l55 === 0);
if ($t748) { break 2; }
break 3;
} while (false);
$l4 = $l8;
$t749 = $l29;
if ($t749) { break 2; }
} while (false);
$t750 = __loadI64($l1 + 264);
$t751 = !__ltu64($l14, $t750);
if ($t751) { break 9; }
$t752 = __loadI32($l1 + 256);
F152::run(($l11 + 832) & 0xFFFFFFFF, $l2, $l9, ($t752 + $l38) & 0xFFFFFFFF);
$t753 = __loadF64($l11 + 832);
$t754 = __loadF64($l11 + 840);
$t755 = F54::run($l8, $t754);
$t756 = F55::run($t753, $t755);
$l4 = $t756;
} while (false);
$t757 = __loadI64($l11 + 1992);
__storeI64($l11 + 848, $t757);
$t758 = __loadI64($l11 + 1984);
__storeI64($l11 + 840, $t758);
$t759 = __loadI64($l11 + 1976);
__storeI64($l11 + 832, $t759);
$l16 = 1.0;
do {
$t760 = ($l4 < (1.0));
if ($t760) { break 1; }
$l91 = \unpack('q', \pack('e', $l4))[1];
$t761 = __ltu64(9218868437227405312, ($l91 & 9223372036854775807));
if ($t761) { break 1; }
$l16 = (($l4 > (1.0))) ? $l4 : (\unpack('e', \pack('q', ($l91 & 4607182418800017408)))[1]);
} while (false);
F1523::run(($l11 + 1944) & 0xFFFFFFFF, $l1, $l2, ($l11 + 832) & 0xFFFFFFFF, 0.0, 0.0, $l16, $l12);
$t762 = __loadI64($l11 + 1960);
__storeI64($l65 + 16, $t762);
$t763 = __loadI64($l11 + 1952);
__storeI64($l65 + 8, $t763);
$t764 = __loadI64($l11 + 1944);
__storeI64($l65, $t764);
__storeI64($l11 + 1592, 0);
__storeI64($l11 + 1600, 0);
__storeI3216($l11 + 1694, 14);
__storeI32($l11 + 1672, 0);
__storeI64($l11 + 1680, -4294967296);
__storeI64($l11 + 1648, -4167731427214848790);
__storeI64($l11 + 1944, 0);
__storeI64($l11 + 1952, 0);
__storeI64($l11 + 1960, 0);
$t765 = __loadI32((($l9 + 132) & 0xFFFFFFFF));
__storeI32($l11 + 1676, $t765);
$t766 = __loadF64($l11 + 1968);
$l16 = $t766;
__storeI3216($l11 + 1692, 0);
__storeI32($l11 + 1688, 0);
__storeF64($l11 + 1616, $l16);
__storeF64($l11 + 1608, $l4);
__storeI64($l11 + 1664, -4167731427214848790);
__storeI64($l11 + 1656, 0);
break 16;
} while (false);
$t767 = __loadI32((($l9 + 132) & 0xFFFFFFFF));
$l7 = $t767;
$l91 = $l7;
$t768 = __loadI64($l1 + 264);
$l87 = $t768;
$t769 = __loadI328U((($l9 + 141) & 0xFFFFFFFF));
$t770 = $t769;
if ($t770) { break 14; }
do {
do {
$t771 = $l6;
if ($t771) { break 1; }
$t772 = __ltu64($l91, $l87);
if ($t772) { break 2; }
F41::run(269434734, 2587);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t773 = !__ltu64($l91, $l87);
if ($t773) { break 9; }
$l4 = 0.0;
$l91 = 0;
do {
$t774 = __loadI32($l1 + 256);
$l7 = ($t774 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t775 = __loadI328U($l7 + 2890);
$t776 = F1026::run($l35, $t775);
$t777 = ((((int)((($t776 & 255) < 2))) & $l32) === 0);
if ($t777) { break 1; }
$t778 = __loadI328U((($l7 + 1360) & 0xFFFFFFFF));
$t779 = $t778;
if ($t779) { break 1; }
$t780 = __loadI328U((($l7 + 1480) & 0xFFFFFFFF));
$t781 = ($t780 === 0);
if ($t781) { break 1; }
$t782 = __loadI328U((($l7 + 1528) & 0xFFFFFFFF));
$t783 = ($t782 === 0);
if ($t783) { break 1; }
F150::run(($l11 + 832) & 0xFFFFFFFF, $l7, $l8);
F148::run(($l11 + 936) & 0xFFFFFFFF, $l7, $l8);
$t784 = __loadF64($l11 + 952);
$l4 = $t784;
$t785 = __loadF64($l11 + 936);
$l16 = $t785;
F149::run(($l11 + 936) & 0xFFFFFFFF, $l7);
$t786 = __loadF64($l11 + 936);
$l74 = $t786;
$t787 = __loadF64($l11 + 952);
$l71 = $t787;
$l19 = (($l16 + $l4) + $l74) + $l71;
$t788 = __loadF64($l11 + 832);
$t789 = __loadF64($l11 + 848);
$l10 = (($l26 - $t788) - $t789) - $l19;
$t790 = F1103::run($l7, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0), $l26, $l16, $l4, $l74, $l71);
$l4 = $l19 + $t790;
$l91 = 1;
} while (false);
__storeF64($l11 + 1936, $l4);
__storeI64($l11 + 1928, $l91);
$t791 = __loadI32((($l9 + 128) & 0xFFFFFFFF));
$t792 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
F137::run(($l11 + 1592) & 0xFFFFFFFF, $l1, $l2, $t791, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, 1, $t792, ($l11 + 1928) & 0xFFFFFFFF);
break 16;
} while (false);
$l16 = 0.0;
$l25 = 0;
$t793 = __loadI32($l1 + 256);
$l7 = ($t793 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t794 = __loadI328U((($l7 + 1336) & 0xFFFFFFFF));
$t795 = $t794;
if ($t795) { break 13; }
$t796 = __loadI328U($l7 + 2890);
$t797 = F1026::run($l35, $t796);
$l25 = $t797;
F150::run(($l11 + 832) & 0xFFFFFFFF, $l7, $l8);
$t798 = __loadF64($l11 + 856);
$l4 = $t798;
$t799 = __loadF64($l11 + 840);
$l19 = $t799;
F148::run(($l11 + 1896) & 0xFFFFFFFF, $l7, $l8);
F149::run(($l11 + 1864) & 0xFFFFFFFF, $l7);
$t800 = __loadF64($l11 + 1920);
$l74 = $t800;
$t801 = __loadF64($l11 + 1904);
$l71 = $t801;
$t802 = __loadF64($l11 + 1888);
$l73 = $t802;
$t803 = __loadF64($l11 + 1872);
$l80 = $t803;
$l10 = (($l74 + $l71) + $l73) + $l80;
do {
$l25 = $l25 & 255;
$t804 = ($l25 === 1);
if ($t804) { break 1; }
$t805 = (($l29 & ((int)(($l25 === 0)))) === 0);
if ($t805) { break 12; }
break 11;
} while (false);
$t806 = $l29;
if ($t806) { break 10; }
break 11;
} while (false);
do {
$t807 = ($l6 === 0);
if ($t807) { break 1; }
do {
$t808 = ($l82 > (0.0));
if ($t808) { break 1; }
$t809 = (((int)(($l79 > (0.0)))) === 0);
if ($t809) { break 2; }
} while (false);
$t810 = F55::run($l18, $l79 + $l82);
$l18 = $t810;
} while (false);
do {
$t811 = __ltu64($l101, $l88);
if ($t811) { break 1; }
F68::run(($l11 + 112) & 0xFFFFFFFF, $l66, $l101, $l88, 24, 538869469);
$t812 = __loadI32($l11 + 112);
$l66 = $t812;
$t813 = __loadI64($l11 + 120);
$l88 = $t813;
} while (false);
$l15 = ($l66 + (__mul32($l57, 24))) & 0xFFFFFFFF;
__storeI64($l15 + 16, $l69);
__storeI64($l15 + 8, $l64);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l44);
do {
$t814 = __ltu64($l101, $l98);
if ($t814) { break 1; }
$t815 = ($l101 === -1);
if ($t815) { break 9; }
F68::run(($l11 + 96) & 0xFFFFFFFF, $l72, $l101, $l98, 8, 538869469);
$t816 = __loadI32($l11 + 96);
$l72 = $t816;
$t817 = __loadI64($l11 + 104);
$l98 = $t817;
} while (false);
$l15 = ($l57 << (3 & 31)) & 0xFFFFFFFF;
__storeF64((($l72 + $l15) & 0xFFFFFFFF), $l18);
do {
$t818 = __ltu64($l101, $l99);
if ($t818) { break 1; }
F68::run(($l11 + 80) & 0xFFFFFFFF, $l92, $l101, $l99, 8, 538869469);
$t819 = __loadI32($l11 + 80);
$l92 = $t819;
$t820 = __loadI64($l11 + 88);
$l99 = $t820;
} while (false);
__storeF64((($l92 + $l15) & 0xFFFFFFFF), $l82);
do {
$t821 = __ltu64($l101, $l97);
if ($t821) { break 1; }
F68::run(($l11 + 64) & 0xFFFFFFFF, $l81, $l101, $l97, 8, 538869469);
$t822 = __loadI32($l11 + 64);
$l81 = $t822;
$t823 = __loadI64($l11 + 72);
$l97 = $t823;
} while (false);
__storeF64((($l81 + $l15) & 0xFFFFFFFF), $l17);
do {
$t824 = __ltu64($l101, $l100);
if ($t824) { break 1; }
F68::run(($l11 + 48) & 0xFFFFFFFF, $l89, $l101, $l100, 8, 538869469);
$t825 = __loadI32($l11 + 48);
$l89 = $t825;
$t826 = __loadI64($l11 + 56);
$l100 = $t826;
} while (false);
__storeI64((($l89 + $l15) & 0xFFFFFFFF), $l68);
$l101 = $l103;
continue 17;
} while (false);
F41::run(269434734, 2230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(269434734, 2239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(269434734, 2248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 2264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 2272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 2294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 2493);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(269434734, 2998);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t827 = __loadI328U((($l7 + 1552) & 0xFFFFFFFF));
$t828 = ($t827 === 0);
if ($t828) { break 1; }
$t829 = __loadI328U((($l7 + 1504) & 0xFFFFFFFF));
$t830 = ($t829 === 0);
if ($t830) { break 1; }
$t831 = __loadI32((($l9 + 128) & 0xFFFFFFFF));
$l16 = (($l8 - $l4) - $l19) - $l10;
$t832 = F199::run($l1, $l2, $t831, $l7, (($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0), $l8, $l71, $l74, $l80, $l73, $l19, $l4);
$l16 = $l10 + $t832;
break 2;
} while (false);
__storeI64($l11 + 1488, 0);
__storeI64($l11 + 1480, 3);
$l25 = 0;
__storeI32($l11 + 1476, 0);
__storeI32($l11 + 1472, 269543);
$l70 = ($l9 + 128) & 0xFFFFFFFF;
$t833 = __loadI32($l70);
$l39 = $t833;
$t834 = F545::run($l20, $l39, ($l11 + 1472) & 0xFFFFFFFF);
$t835 = $t834 & 1;
if ($t835) { break 2; }
do {
do {
$t836 = __loadF64($l7 + 2752);
$t837 = (((int)(($t836 > (0.001)))) === 0);
if ($t837) { break 1; }
$t838 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
$l16 = $t838;
do {
$t839 = __loadI328U($l7 + 2853);
$t840 = $t839;
if ($t840) { break 1; }
$t841 = __loadF64($l11 + 1896);
$l85 = $l16 - $t841;
$l16 = 0.0;
$t842 = __loadF64($l11 + 1912);
$t843 = __loadF64($l11 + 1864);
$t844 = __loadF64($l11 + 1880);
$l85 = (($l85 - $t842) - $t843) - $t844;
$t845 = ($l85 < (0.0));
if ($t845) { break 1; }
$t846 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l85))[1]) & 9223372036854775807));
if ($t846) { break 1; }
$l16 = (($l85 > (0.0))) ? $l85 : (0.0);
} while (false);
$t847 = F198::run($l7, $l16, ($l11 + 1896) & 0xFFFFFFFF, ($l11 + 1864) & 0xFFFFFFFF);
$t848 = F199::run($l1, $l2, $l39, $l7, $t847, $l8, $l71, $l74, $l80, $l73, $l19, $l4);
$l4 = $t848;
break 2;
} while (false);
F153::run(($l11 + 832) & 0xFFFFFFFF, $l1, $l2, $l39, 0);
$t849 = __loadI32($l70);
$t850 = __loadF64($l11 + 840);
$l85 = ((($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0)) + ((($l19 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l19))[1]) & 9223372036854775807))) ? (0.0) : $l19) : (0.0));
$l16 = $t850 - $l85;
$t851 = (($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0);
$l16 = $l8 - $l85;
$t852 = F54::run($t851, (($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0));
$l16 = $t852 - $l10;
$t853 = F199::run($l1, $l2, $t849, $l7, (($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0), $l8, $l71, $l74, $l80, $l73, $l19, $l4);
$l4 = $t853;
} while (false);
$l16 = $l10 + $l4;
} while (false);
$l25 = 1;
} while (false);
F197::run(($l11 + 144) & 0xFFFFFFFF, ($l7 + 1920) & 0xFFFFFFFF, $l24);
$t854 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
$l4 = $t854;
do {
do {
$t855 = __loadI64($l11 + 144);
$t856 = ($t855 !== 0);
if ($t856) { break 1; }
$t857 = __loadF64((($l9 + 56) & 0xFFFFFFFF));
$t858 = ((\abs(($l4 - $t857))) > (0.001));
if ($t858) { break 1; }
do {
$t859 = __loadF64((($l9 + 112) & 0xFFFFFFFF));
$t860 = ($t859 > (0.0));
if ($t860) { break 1; }
$t861 = __loadF64((($l9 + 120) & 0xFFFFFFFF));
$t862 = (((int)(($t861 > (0.0)))) === 0);
if ($t862) { break 3; }
} while (false);
$t863 = ($l22 === 0);
if ($t863) { break 2; }
} while (false);
F148::run(($l11 + 1832) & 0xFFFFFFFF, $l7, $l8);
F149::run(($l11 + 1800) & 0xFFFFFFFF, $l7);
do {
$t864 = __loadI328U($l7 + 2853);
$t865 = $t864;
if ($t865) { break 1; }
$t866 = __loadF64($l11 + 1832);
$t867 = __loadF64($l11 + 1848);
$t868 = __loadF64($l11 + 1800);
$t869 = __loadF64($l11 + 1816);
$l4 = ((($l4 - $t866) - $t867) - $t868) - $t869;
} while (false);
__storeI328($l11 + 1464, 1);
__storeI64($l11 + 1456, 0);
__storeF64($l11 + 1448, (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0));
$t870 = __loadI32((($l9 + 128) & 0xFFFFFFFF));
F1471::run(($l11 + 1592) & 0xFFFFFFFF, $l1, $l2, $t870, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, $l25, $l16, ($l11 + 1448) & 0xFFFFFFFF);
break 3;
} while (false);
$t871 = __loadI32((($l9 + 128) & 0xFFFFFFFF));
F170::run(($l11 + 1592) & 0xFFFFFFFF, $l1, $l2, $t871, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, $l25, $l16);
break 2;
} while (false);
$t872 = !__ltu64($l91, $l87);
if ($t872) { break 3; }
$t873 = __loadI32($l1 + 256);
$l25 = ($t873 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t874 = __loadI328U($l25 + 2890);
$t875 = F1026::run($l35, $t874);
$l39 = $t875 & 255;
do {
$t876 = ($l6 === 0);
if ($t876) { break 1; }
$l4 = 0.0;
$l70 = 0;
do {
$t877 = ((((int)(($l39 < 2))) & $l32) === 0);
if ($t877) { break 1; }
$t878 = __loadI328U((($l25 + 1360) & 0xFFFFFFFF));
$t879 = $t878;
if ($t879) { break 1; }
$t880 = __loadI328U((($l25 + 1480) & 0xFFFFFFFF));
$t881 = ($t880 === 0);
if ($t881) { break 1; }
$t882 = __loadI328U((($l25 + 1528) & 0xFFFFFFFF));
$t883 = ($t882 === 0);
if ($t883) { break 1; }
F150::run(($l11 + 832) & 0xFFFFFFFF, $l25, $l8);
F148::run(($l11 + 936) & 0xFFFFFFFF, $l25, $l8);
$t884 = __loadF64($l11 + 952);
$l4 = $t884;
$t885 = __loadF64($l11 + 936);
$l16 = $t885;
F149::run(($l11 + 936) & 0xFFFFFFFF, $l25);
$t886 = __loadF64($l11 + 936);
$l74 = $t886;
$t887 = __loadF64($l11 + 952);
$l71 = $t887;
$l19 = (($l16 + $l4) + $l74) + $l71;
$t888 = __loadF64($l11 + 832);
$t889 = __loadF64($l11 + 848);
$l10 = (($l26 - $t888) - $t889) - $l19;
$t890 = F1103::run($l25, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0), $l26, $l16, $l4, $l74, $l71);
$l4 = $l19 + $t890;
$l70 = 1;
} while (false);
$t891 = __loadI32((($l9 + 128) & 0xFFFFFFFF));
$t892 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
F1518::run(($l11 + 1592) & 0xFFFFFFFF, $l1, $l2, $l7, $t891, ($l9 + 24) & 0xFFFFFFFF, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, 1, $t892, $l70, $l4);
break 2;
} while (false);
$l4 = 0.0;
$l70 = 0;
do {
$t893 = __loadI328U((($l25 + 1336) & 0xFFFFFFFF));
$t894 = $t893;
if ($t894) { break 1; }
do {
do {
$t895 = ($l39 === 1);
if ($t895) { break 1; }
$t896 = $l29 & ((int)(($l39 === 0)));
if ($t896) { break 2; }
break 3;
} while (false);
$t897 = ($l29 === 0);
if ($t897) { break 2; }
} while (false);
$t898 = __loadI328U((($l25 + 1552) & 0xFFFFFFFF));
$t899 = ($t898 === 0);
if ($t899) { break 1; }
$t900 = __loadI328U((($l25 + 1504) & 0xFFFFFFFF));
$t901 = ($t900 === 0);
if ($t901) { break 1; }
F150::run(($l11 + 832) & 0xFFFFFFFF, $l25, $l8);
$l4 = 0.0;
$l70 = 1;
$t902 = __loadF64($l11 + 856);
$t903 = __loadF64($l11 + 840);
$l16 = ($l8 - $t902) - $t903;
$t904 = ($l16 < (0.0));
if ($t904) { break 1; }
$t905 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807));
if ($t905) { break 1; }
$l4 = (($l16 > (0.0))) ? $l16 : (0.0);
} while (false);
$t906 = __loadI32((($l9 + 128) & 0xFFFFFFFF));
$t907 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
F1518::run(($l11 + 1592) & 0xFFFFFFFF, $l1, $l2, $l7, $t906, ($l9 + 24) & 0xFFFFFFFF, $l8, $l24, ($l11 + 5576) & 0xFFFFFFFF, $l70, $l4, 1, $t907);
} while (false);
$t908 = __loadF64($l11 + 1616);
$l16 = $t908;
$t909 = __loadF64($l11 + 1608);
$l4 = $t909;
$t910 = __loadI32($l11 + 1680);
F233::run(($l11 + 832) & 0xFFFFFFFF, $t910, $l41);
$t911 = __loadF64($l11 + 832);
$l19 = $t911;
$t912 = __loadF64($l11 + 848);
$l10 = $t912;
$t913 = __loadF64($l11 + 856);
$t914 = __loadF64($l11 + 840);
$l74 = ($l6) ? (($l16 + $l19) + $l10) : (($l4 + $t913) + $t914);
$t915 = F55::run($l18, $l74);
$l18 = $t915;
do {
do {
$t916 = $l6;
if ($t916) { break 1; }
$l4 = $l16;
break 2;
} while (false);
$t917 = __loadI64($l1 + 264);
$l91 = $t917;
$t918 = __loadI32((($l9 + 132) & 0xFFFFFFFF));
$l7 = $t918;
$t919 = !__ltu64($l7, $l91);
if ($t919) { break 5; }
$t920 = __loadI32($l1 + 256);
$l25 = $t920;
$l7 = ($l25 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t921 = __loadI328U($l7 + 2890);
$t922 = F1026::run($l35, $t921);
$t923 = (($t922 & 255) !== 7);
if ($t923) { break 1; }
$t924 = F217::run(($l11 + 1592) & 0xFFFFFFFF, $l10, $l50, $l25, $l91);
$l16 = $t924 + $l19;
$t925 = F55::run($l82, $l16);
$l82 = $t925;
$t926 = __loadI328U((($l7 + 1480) & 0xFFFFFFFF));
$t927 = ($t926 === 0);
if ($t927) { break 1; }
$t928 = __loadI328U((($l7 + 1528) & 0xFFFFFFFF));
$t929 = ($t928 === 0);
if ($t929) { break 1; }
$t930 = F55::run($l79, $l74 - $l16);
$l79 = $t930;
} while (false);
$t931 = __loadF64((($l9 + 96) & 0xFFFFFFFF));
$l4 = $t931 + ($l17 + $l4);
$t932 = __loadF64((($l9 + 104) & 0xFFFFFFFF));
$l16 = $t932;
do {
$t933 = __ltu64($l49, $l69);
if ($t933) { break 1; }
F68::run(($l11 + 128) & 0xFFFFFFFF, $l44, $l49, $l69, 112, 538869469);
$t934 = __loadI32($l11 + 128);
$l44 = $t934;
$t935 = __loadI64($l11 + 136);
$l69 = $t935;
} while (false);
$l17 = $l16 + $l4;
$l7 = ($l44 + $l15) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 8) & 0xFFFFFFFF, ($l11 + 1592) & 0xFFFFFFFF, 104);
__storeI328($l7, 1);
$l15 = ($l15 + 112) & 0xFFFFFFFF;
$l9 = ($l9 + 152) & 0xFFFFFFFF;
$l49 = __add64($l49, 1);
continue 1;
}
} while (false);
break;
}
F41::run(269434734, 2340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 2897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l68 = __add64($l68, -1);
$l65 = ($l65 + 152) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(269434734, 1109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(269434734, 510);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(269434734, 483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 435);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(269434734, 395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(269434734, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l82 = $l19 + $l18;
break 2;
} while (false);
$l82 = 1000000000.0;
} while (false);
do {
$t936 = __loadI328U((($l66 + 1432) & 0xFFFFFFFF));
$t937 = $t936;
if ($t937) { break 1; }
$t938 = F54::run($l4, $l82);
$l4 = $t938;
} while (false);
$l18 = $l19;
break 3;
} while (false);
F154::run(($l11 + 2184) & 0xFFFFFFFF, $l1, $l2, $l7, 0, 1);
} while (false);
$l108 = 0.0;
F150::run(($l11 + 832) & 0xFFFFFFFF, $l66, 0.0);
$t939 = __loadF64($l11 + 2184);
$t940 = __loadF64($l11 + 856);
$l16 = $t940;
$t941 = __loadF64($l11 + 840);
$t942 = (($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0);
$l16 = $t941;
$l16 = $t942 + ((($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0));
$t943 = F55::run($l18, $t939 - $l16);
$l105 = $t943;
$t944 = __loadF64($l11 + 2192);
$t945 = F55::run($l105, $t944 - $l16);
$l16 = $t945;
$l89 = 0;
do {
$t946 = __loadF64($l66 + 2752);
$t947 = (((int)(($t946 > (0.001)))) === 0);
if ($t947) { break 1; }
F197::run(($l11 + 504) & 0xFFFFFFFF, ($l66 + 1344) & 0xFFFFFFFF, $l24);
do {
do {
$t948 = __loadI64($l11 + 504);
$t949 = ($t948 !== 1);
if ($t949) { break 1; }
$t950 = __loadI328U((($l66 + 2853) & 0xFFFFFFFF));
$l70 = $t950;
$t951 = __loadI64($l11 + 512);
$t952 = F1056::run($l70, \unpack('e', \pack('q', $t951))[1], $l4, $l76, $l77, $l78);
$t953 = F1103::run($l66, $t952, $l24, $l4, $l76, $l77, $l78);
$l4 = $t953;
break 2;
} while (false);
$t954 = ($l52 === 0);
if ($t954) { break 2; }
$t955 = __loadI328U($l66 + 2890);
$t956 = F1026::run($l35, $t955);
$t957 = (($t956 & 255) > 1);
if ($t957) { break 2; }
$t958 = __loadI328U((($l66 + 1480) & 0xFFFFFFFF));
$t959 = ($t958 === 0);
if ($t959) { break 2; }
$t960 = __loadI328U((($l66 + 1528) & 0xFFFFFFFF));
$t961 = ($t960 === 0);
if ($t961) { break 2; }
$l16 = (($l26 - $l73) - $l71) - $l19;
$t962 = F1103::run($l66, (($l16 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (0.0) : $l16) : (0.0), $l26, $l4, $l76, $l77, $l78);
$l4 = $t962;
$t963 = __loadI328U($l66 + 2853);
$l70 = $t963;
} while (false);
$l89 = 1;
$t964 = F198::run($l66, ($l70 & 255) ? ($l19 + $l4) : $l4, ($l11 + 2392) & 0xFFFFFFFF, ($l11 + 2360) & 0xFFFFFFFF);
$l16 = $l18 + $t964;
$l108 = $l16;
} while (false);
do {
$t965 = __loadI328U($l66 + 1936);
$t966 = ($t965 === 9);
if ($t966) { break 1; }
F196::run(($l11 + 488) & 0xFFFFFFFF, $l1, $l2, $l7, $l66, ($l66 + 1920) & 0xFFFFFFFF, $l8, $l83, $l82, $l85, $l84, $l10, $l74);
do {
$t967 = __loadI64($l11 + 488);
$t968 = ($t967 !== 1);
if ($t968) { break 1; }
$t969 = __loadI64($l11 + 496);
$l16 = $l18 + (\unpack('e', \pack('q', $t969))[1]);
break 2;
} while (false);
F196::run(($l11 + 472) & 0xFFFFFFFF, $l1, $l2, $l7, $l66, ($l66 + 1320) & 0xFFFFFFFF, $l8, $l83, $l82, $l85, $l84, $l10, $l74);
$t970 = __loadF64($l11 + 480);
$t971 = __loadI64($l11 + 472);
$l16 = (($t971 === 1)) ? ($l18 + $t970) : $l16;
} while (false);
F196::run(($l11 + 456) & 0xFFFFFFFF, $l1, $l2, $l7, $l66, ($l66 + 1392) & 0xFFFFFFFF, $l8, $l83, $l82, $l85, $l84, $l10, $l74);
$t972 = __loadF64($l11 + 464);
$l4 = $t972;
$t973 = __loadI64($l11 + 456);
$l64 = $t973;
F196::run(($l11 + 440) & 0xFFFFFFFF, $l1, $l2, $l7, $l66, ($l66 + 1368) & 0xFFFFFFFF, $l8, $l83, $l82, $l85, $l84, $l10, $l74);
$l70 = (int)(($l64 === 1));
$l19 = $l18 + $l4;
do {
do {
$t974 = __loadI64($l11 + 440);
$t975 = ($t974 !== 1);
if ($t975) { break 1; }
$t976 = __loadF64($l11 + 448);
$l4 = $t976;
do {
$t977 = ($l68 < 1);
if ($t977) { break 1; }
F61::run(($l11 + 2424) & 0xFFFFFFFF);
} while (false);
$l4 = $l18 + $l4;
break 2;
} while (false);
do {
$t978 = __loadI328U($l66 + 2854);
$t979 = ($t978 === 0);
if ($t979) { break 1; }
$l4 = $l18;
$t980 = ($l68 < 1);
if ($t980) { break 2; }
F61::run(($l11 + 2424) & 0xFFFFFFFF);
$l4 = $l18;
break 2;
} while (false);
$t981 = F190::run(($l11 + 2424) & 0xFFFFFFFF, $l65);
$l65 = $t981;
do {
$t982 = ($l68 < 1);
if ($t982) { break 1; }
F61::run(($l11 + 2424) & 0xFFFFFFFF);
} while (false);
$l4 = $l18;
$t983 = $l65 & 1;
if ($t983) { break 1; }
F196::run(($l11 + 424) & 0xFFFFFFFF, $l1, $l2, $l7, $l66, ($l66 + 1320) & 0xFFFFFFFF, $l8, $l83, $l82, $l85, $l84, $l10, $l74);
do {
$t984 = __loadI64($l11 + 424);
$t985 = ($t984 !== 1);
if ($t985) { break 1; }
$t986 = __loadI64($l11 + 432);
$t987 = F54::run($l105, $l18 + (\unpack('e', \pack('q', $t986))[1]));
$l4 = $t987;
break 2;
} while (false);
do {
$t988 = $l89;
if ($t988) { break 1; }
$l4 = $l105;
break 2;
} while (false);
$t989 = F54::run($l105, $l108);
$l4 = $t989;
} while (false);
$l82 = ($l70) ? $l19 : (1000000000.0);
do {
$t990 = __loadF64($l66 + 2752);
$t991 = (((int)(($t990 > (0.001)))) === 0);
if ($t991) { break 1; }
$t992 = __loadI328U((($l66 + 1336) & 0xFFFFFFFF));
$t993 = $t992;
if ($t993) { break 1; }
$t994 = __loadI328U((($l66 + 1360) & 0xFFFFFFFF));
$t995 = $t994;
if ($t995) { break 1; }
F1706::run(($l11 + 2152) & 0xFFFFFFFF, $l66, $l8, $l24, ($l11 + 2392) & 0xFFFFFFFF, ($l11 + 2360) & 0xFFFFFFFF);
$t996 = __loadF64($l11 + 2160);
$l19 = $t996;
$t997 = __loadI328U($l11 + 2152);
$l65 = $t997;
do {
$t998 = __loadI328U($l11 + 2168);
$t999 = ($t998 !== 1);
if ($t999) { break 1; }
$t1000 = __loadF64($l11 + 2176);
$t1001 = F54::run($l82, $l18 + $t1000);
$l82 = $t1001;
} while (false);
$t1002 = (($l65 & 255) !== 1);
if ($t1002) { break 1; }
$t1003 = F55::run($l4, $l18 + $l19);
$l4 = $t1003;
} while (false);
$l65 = 0;
$t1004 = __loadI328U((($l66 + 1384) & 0xFFFFFFFF));
$t1005 = $t1004;
if ($t1005) { break 1; }
$t1006 = F54::run($l4, $l82);
$l4 = $t1006;
} while (false);
$l19 = ($l72) ? (($l6) ? $l10 : $l71) : (0.0);
$l10 = ($l75) ? (($l6) ? $l74 : $l73) : (0.0);
$l70 = (int)(($l72 === 0));
$l72 = (int)(($l75 === 0));
$l18 = $l16 - $l18;
$l18 = (($l18 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l18))[1]) & 9223372036854775807))) ? (0.0) : $l18) : (0.0);
$t1007 = F55::run($l4, $l82);
$t1008 = F620::run($l16, $l4, $t1007);
$l74 = $t1008;
$t1009 = __loadI32($l11 + 5552);
$l66 = $t1009;
$t1010 = __loadI64($l11 + 5544);
$l68 = $t1010;
do {
$t1011 = __loadI64($l11 + 5560);
$l64 = $t1011;
$t1012 = __loadI64($l11 + 5568);
$l69 = $t1012;
$t1013 = __ltu64($l64, $l69);
if ($t1013) { break 1; }
F68::run(($l11 + 408) & 0xFFFFFFFF, $l66, $l64, $l69, 152, 538869469);
__storeI64($l11 + 5552, 0);
$t1014 = __loadI32($l11 + 408);
$l66 = $t1014;
__storeI32($l11 + 5552, $l66);
$t1015 = __loadI64($l11 + 416);
__storeI64($l11 + 5568, $t1015);
} while (false);
$l66 = ($l66 + (__mul32((($l64 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF;
__storeI64($l66 + 4, 0);
__storeI32($l66, 309776);
__storeI64($l66 + 12, 0);
__storeI32($l66 + 20, 0);
__storeI64($l66 + 28, 0);
__storeI32($l66 + 24, 309776);
__storeI64($l66 + 36, 0);
__storeI32($l66 + 44, 0);
__storeI328($l66 + 145, $l65);
__storeI328($l66 + 144, 0);
__storeI328($l66 + 143, $l70);
__storeI328($l66 + 142, $l72);
__storeI3216($l66 + 140, 0);
__storeI32($l66 + 136, $l81);
__storeI32($l66 + 132, $l15);
__storeI32($l66 + 128, $l7);
__storeF64($l66 + 120, $l79);
__storeF64($l66 + 112, $l80);
__storeF64($l66 + 104, $l19);
__storeF64($l66 + 96, $l10);
__storeF64($l66 + 88, $l82);
__storeF64($l66 + 80, $l4);
__storeF64($l66 + 72, $l74);
__storeF64($l66 + 64, $l18);
__storeF64($l66 + 56, $l16);
__storeI64($l66 + 48, $l68);
__storeI64($l11 + 5560, __add64($l64, 1));
do {
$l64 = __add64($l68, 1);
$t1016 = ($l64 === 0);
if ($t1016) { break 1; }
__storeI64($l11 + 5544, $l64);
break 2;
} while (false);
F38::run(269434734, 1254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l49 = __add64($l49, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(269434734, 234);
throw new \RuntimeException('wasm trap: unreachable');
}
}
