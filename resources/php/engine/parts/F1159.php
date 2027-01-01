<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1159 {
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
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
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
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l7 = ($__bloodpdfEngineG0 - 16320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 1472) & 0xFFFFFFFF;
F816::run(($l7 + 496) & 0xFFFFFFFF, $l8, $l3);
$t0 = __loadI64($l7 + 512);
$l9 = $t0;
__storeI64($l7 + 16240, $l9);
$t1 = __loadI64($l7 + 504);
__storeI64($l7 + 16232, $t1);
$t2 = __loadI64($l7 + 496);
__storeI64($l7 + 16224, $t2);
$l10 = 0;
do {
$t3 = __loadI64($l1 + 1424);
$l11 = $l3;
$t4 = !__ltu64($l11, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 1416);
$t6 = __loadI32((($t5 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t6;
} while (false);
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
$t7 = __loadI64($l1 + 264);
$t8 = !__ltu64($l10, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l1 + 256);
$l12 = ($t9 + (__mul32($l10, 3128))) & 0xFFFFFFFF;
F142::run(($l7 + 16192) & 0xFFFFFFFF, $l12, $l4);
F143::run(($l7 + 16160) & 0xFFFFFFFF, $l12);
F510::run(($l7 + 16128) & 0xFFFFFFFF, $l12, $l4);
$t10 = __loadI32($l12 + 1952);
$t11 = __loadI64((($l12 + 1960) & 0xFFFFFFFF));
$t12 = __loadI3216U($l12 + 3012);
$t13 = __loadI328U($l12 + 3049);
$t14 = __loadF64($l12 + 2960);
$t15 = F1102::run($l2, $t10, $t11, $t12, $t13, $t14);
$l13 = $t15;
$t16 = __loadF64($l12 + 2808);
$l14 = $t16;
$l15 = (($l14 > (0.0))) ? $l14 : (10.0);
$t17 = F117::run($l2, $l13, $l15);
$l16 = $t17;
$t18 = F118::run($l2, $l13, $l15);
$l17 = $t18;
$t19 = __loadI328U($l12 + 3103);
$l18 = $t19;
$t20 = __loadI328U($l12 + 3102);
$l19 = $t20;
$l20 = 1;
do {
do {
do {
do {
do {
do {
$t21 = F1334::run($l8, $l3, 1238824);
$t22 = $t21 & 1;
if ($t22) { break 1; }
$t23 = __loadI64($l1 + 1624);
$l21 = $t23;
$t24 = !__ltu64($l11, $l21);
if ($t24) { break 8; }
$t25 = __loadI32($l1 + 1616);
$l22 = $t25;
$l23 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = $l23;
$t26 = __loadI32((($l22 + (__mul32($l24, 28))) & 0xFFFFFFFF));
$l23 = $t26;
$t27 = ($l23 === 4294967295);
if ($t27) { break 2; }
do {
$t28 = F486::run($l8, $l23, 1238632);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 1; }
$t30 = F1334::run($l8, $l23, 1238824);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
$l25 = 4294967295;
do {
$t32 = !__ltu64($l23, $l21);
if ($t32) { break 1; }
$l26 = 4;
$l27 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = 4294967295;
$t33 = __loadI32((((($l22 + (__mul32($l27, 28))) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF));
$l27 = $t33;
$t34 = ($l27 === 4294967295);
if ($t34) { break 2; }
$t35 = !__ltu64($l27, $l21);
if ($t35) { break 14; }
$l26 = 8;
$t36 = __loadI328U((((($l22 + (__mul32($l27, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t37 = ($t36 !== 1);
if ($t37) { continue 1; }
$l25 = $l27;
$t38 = F486::run($l8, $l27, 1245600);
$t39 = (($t38 & 1) === 0);
if ($t39) { continue 1; }
break;
}
} while (false);
$t40 = ($l24 !== $l25);
if ($t40) { break 4; }
} while (false);
$t41 = __ltu64($l23, $l21);
if ($t41) { continue 1; }
break;
}
F48::run(569605648, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = __loadI328U($l12 + 3014);
$t43 = $t42;
if ($t43) { break 2; }
$l23 = 4293616421;
break 3;
} while (false);
$l28 = 4278190080;
__storeI32($l7 + 1828, 4278190080);
$l25 = 1299609206;
$l23 = 4290290580;
$l27 = ($l12 + 3028) & 0xFFFFFFFF;
$t44 = F104::run($l27, ($l7 + 1828) & 0xFFFFFFFF);
$t45 = (($t44 & 1) === 0);
if ($t45) { break 3; }
$l29 = 84;
$l30 = 21504;
$l24 = 5505024;
break 5;
} while (false);
$t46 = __loadI32($l12 + 3015);
$l23 = $t46;
} while (false);
$t47 = __loadI32($l12 + 3028);
$l24 = $t47;
$l28 = $l24 & 4278190080;
$l25 = 4285953654;
$l20 = 0;
break 2;
} while (false);
$t48 = __loadI32($l27);
$l24 = $t48;
$l28 = $l24 & 4278190080;
} while (false);
$l30 = $l24;
$l29 = $l24;
} while (false);
$l26 = 255;
$l31 = (($l29 & 255) | (($l30 & 65280) | ($l24 & 16711680))) | $l28;
__storeI32($l7 + 16124, $l31);
do {
do {
$t49 = ($l20 === 0);
if ($t49) { break 1; }
$l32 = 1299609206;
$l27 = 4290290580;
break 2;
} while (false);
$l32 = 4285953654;
do {
$t50 = __loadI328U($l12 + 3014);
$t51 = $t50;
if ($t51) { break 1; }
$l27 = 4294931712;
break 2;
} while (false);
$l26 = 255;
$t52 = __loadI32($l12 + 3015);
$l27 = $t52;
$t53 = (((int)(((((((float)($l27 & 255)) * (0.2126)) + (((float)(($l27 >> (8 & 31)) & 255)) * (0.7152))) + (((float)(($l27 >> (16 & 31)) & 255)) * (0.0722))) > (180.0)))) === 0);
if ($t53) { break 1; }
$l26 = 0;
} while (false);
$t54 = F1314::run($l2, $l13, $l15);
$l33 = $t54;
$t55 = F63::run(1238440, ($l7 + 16224) & 0xFFFFFFFF);
$l22 = $t55;
do {
$t56 = ($l9 < 1);
if ($t56) { break 1; }
F64::run(($l7 + 16224) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t57 = $l22;
if ($t57 === 0) { break 1; } elseif ($t57 === 1) { break 2; } elseif ($t57 === 2) { break 3; } elseif ($t57 === 3) { break 4; } else { break 5; }
} while (false);
F673::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1246104);
$t58 = __loadI328U($l7 + 520);
$t59 = $t58;
if ($t59) { break 18; }
$l21 = 0;
$l9 = 4;
$l22 = 0;
$l34 = 1050532;
break 19;
} while (false);
$t60 = F1335::run($l8, $l3, 1238776, 20);
$l27 = $t60;
$t61 = F1335::run($l8, $l3, 1238896, 2);
$l22 = $t61;
$t62 = F1103::run($l2, $l13, $l12);
$l35 = $t62;
$t63 = __loadF64($l7 + 16208);
$l14 = $t63;
$t64 = __loadF64($l7 + 16192);
$l36 = $t64;
$t65 = __loadF64($l7 + 16200);
$l17 = $t65;
$t66 = __loadF64($l7 + 16216);
$l33 = $t66;
$t67 = __loadF64($l12 + 2824);
$t68 = __loadI328U($l12 + 3102);
$t69 = __loadI328U($l12 + 3103);
$t70 = F1113::run($l2, $l13, 1243896, $l15, $t67, $t68, $t69);
$l37 = $t70;
$t71 = __loadF64($l7 + 16168);
$t72 = __loadF64($l7 + 16184);
$l38 = (($l17 > (0.0))) ? $l17 : (1.5);
$l39 = (($l33 > (0.0))) ? $l33 : (1.5);
$l17 = $l37 * (1.3333333333333333);
$t73 = F157::run($t71 + ($t72 + ($l38 + ($l39 + ((((\floor((((($l17 > (1.0))) ? $l17 : (($l15 * (1.3333333333333333)) * (0.6))) + (0.5)))) * ((float)$l27)) + (15.0)) * (0.75))))), $l4);
$t74 = F2431::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 30.0, $t73);
$l33 = $t74;
$l40 = (($l36 > (0.0))) ? $l36 : (1.5);
$l41 = (($l14 > (0.0))) ? $l14 : (1.5);
$t75 = __loadF64($l7 + 16160);
$t76 = __loadF64($l7 + 16176);
$t77 = F2431::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 16.0, (((($l35 * ((float)$l22)) + $l40) + $l41) + $t75) + $t76);
$l37 = $t77;
$t78 = F2432::run($l12, $l20);
$l34 = $t78;
$t79 = (($l34 & 1) === 0);
if ($t79) { break 15; }
F2433::run(($l7 + 7816) & 0xFFFFFFFF, $l1, $l10, 1);
break 16;
} while (false);
$t80 = F1334::run($l8, $l3, 1243872);
$l42 = $t80;
$t81 = F1335::run($l8, $l3, 1244064, 0);
$l43 = $t81;
__storeI64($l7 + 4408, 0);
__storeI64($l7 + 4400, 0);
__storeI64($l7 + 4392, 0);
__storeI64($l7 + 4372, 0);
__storeI32($l7 + 4368, 1097345);
__storeI64($l7 + 4380, 0);
__storeI32($l7 + 4388, 0);
__storeI64($l7 + 4348, 0);
__storeI32($l7 + 4344, 1097345);
__storeI64($l7 + 4356, 0);
__storeI32($l7 + 4364, 0);
$l27 = 4294967295;
do {
$t82 = __loadI64($l1 + 1624);
$l21 = $t82;
$t83 = !__ltu64($l11, $l21);
if ($t83) { break 1; }
$t84 = __loadI32($l1 + 1616);
$t85 = __loadI32((((($t84 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l27 = $t85;
} while (false);
break 13;
} while (false);
$t86 = F2431::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 20.0, 120.0);
$l14 = $t86;
$t87 = F2431::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 4.5, 12.0);
$l15 = $t87;
F2185::run(($l7 + 480) & 0xFFFFFFFF, $l8, $l3, 1238920);
$t88 = __loadI64($l7 + 488);
$l9 = $t88;
$t89 = __loadI64($l7 + 480);
$l11 = $t89;
F2185::run(($l7 + 464) & 0xFFFFFFFF, $l8, $l3, 1238944);
$t90 = __loadI64($l7 + 472);
$l44 = $t90;
$t91 = __loadI64($l7 + 464);
$l21 = $t91;
$t92 = F157::run($l15, 4.5);
$l36 = $t92;
__storeF64($l7 + 2552, $l36);
__storeF64($l7 + 2544, $l14);
$t93 = F152::run(0.0, ($l15 - $l36) * (0.5));
$l35 = $t93;
__storeF64($l7 + 2536, $l35);
__storeI64($l7 + 2528, 0);
__storeI64($l7 + 2504, 0);
__storeI64($l7 + 2512, 0);
__storeI64($l7 + 2520, 0);
$l4 = $l36 * (0.5);
F1364::run(($l7 + 2504) & 0xFFFFFFFF, 0.0, $l35, $l14, $l36, $l4, 4293914607);
$t94 = ($l21 !== 1);
if ($t94) { break 10; }
$t95 = F152::run(0.001, (($l11 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l9))[1]));
$t96 = F375::run(__fdiv((\unpack('e', \pack('q', $l44))[1]), $t95), 0.0, 1.0);
F2381::run(($l7 + 2504) & 0xFFFFFFFF, ($l7 + 2528) & 0xFFFFFFFF, $l4, (\floor(((($l14 * (1.3333333333333333)) * $t96) + (1.0E-9)))) * (0.75), $l27);
break 11;
} while (false);
$t97 = F2431::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 20.0, 100.0);
$l36 = $t97;
$t98 = F2431::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 4.5, 12.0);
$l35 = $t98;
F2185::run(($l7 + 104) & 0xFFFFFFFF, $l8, $l3, 1238464);
$t99 = __loadF64($l7 + 112);
$l14 = $t99;
$t100 = __loadI64($l7 + 104);
$l21 = $t100;
F2185::run(($l7 + 88) & 0xFFFFFFFF, $l8, $l3, 1238920);
$t101 = __loadF64($l7 + 96);
$l15 = $t101;
$t102 = __loadI64($l7 + 88);
$l9 = $t102;
F2185::run(($l7 + 72) & 0xFFFFFFFF, $l8, $l3, 1238944);
$l17 = 0.0;
$l14 = (($l21 === 0)) ? (0.0) : $l14;
$t103 = __loadF64($l7 + 80);
$t104 = __loadI64($l7 + 72);
$l15 = (($l9 === 0)) ? (1.0) : $l15;
$t105 = F152::run($l14, $l15);
$t106 = F375::run((($t104 === 0)) ? $l14 : $t103, $l14, $t105);
$l5 = $t106;
do {
$t107 = (((int)(($l15 > $l14))) === 0);
if ($t107) { break 1; }
$t108 = F375::run(__fdiv(($l5 - $l14), ($l15 - $l14)), 0.0, 1.0);
$l17 = $t108;
} while (false);
F2185::run(($l7 + 56) & 0xFFFFFFFF, $l8, $l3, 1238872);
$t109 = __loadF64($l7 + 64);
$t110 = __loadI64($l7 + 56);
$t111 = F375::run((($t110 === 0)) ? $l14 : $t109, $l14, $l15);
$l4 = $t111;
F2185::run(($l7 + 40) & 0xFFFFFFFF, $l8, $l3, 1238584);
$t112 = __loadF64($l7 + 48);
$t113 = __loadI64($l7 + 40);
$t114 = F375::run((($t113 === 0)) ? $l15 : $t112, $l4, $l15);
$l16 = $t114;
F2185::run(($l7 + 24) & 0xFFFFFFFF, $l8, $l3, 1238560);
do {
$t115 = __loadF64($l7 + 32);
$t116 = __loadI64($l7 + 24);
$t117 = F375::run((($t116 === 0)) ? (($l14 + $l15) * (0.5)) : $t115, $l14, $l15);
$l14 = $t117;
$t118 = (((int)(($l14 < $l4))) === 0);
if ($t118) { break 1; }
$t119 = ($l5 <= $l4);
if ($t119) { break 8; }
$t120 = (((int)(($l5 <= $l16))) === 0);
if ($t120) { break 6; }
break 7;
} while (false);
$t121 = ($l14 > $l16);
if ($t121) { break 4; }
$l22 = (($l5 >= $l4)) ? ((($l5 <= $l16)) ? 4279270416 : 4278237695) : 4278237695;
break 8;
} while (false);
F48::run(569605648, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(569605648, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(569605648, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t122 = ($l5 >= $l16);
if ($t122) { break 3; }
$t123 = ($l5 >= $l4);
if ($t123) { break 2; }
} while (false);
$l22 = 4278270936;
break 3;
} while (false);
$l22 = 4278237695;
break 2;
} while (false);
$l22 = 4279270416;
} while (false);
$t124 = F157::run($l35, 4.5);
$l14 = $t124;
__storeF64($l7 + 2496, $l14);
__storeF64($l7 + 2488, $l36);
$t125 = F152::run(0.0, ($l35 - $l14) * (0.5));
$l15 = $t125;
__storeF64($l7 + 2480, $l15);
__storeI64($l7 + 2472, 0);
__storeI64($l7 + 2448, 0);
__storeI64($l7 + 2456, 0);
__storeI64($l7 + 2464, 0);
F2382::run(($l7 + 2448) & 0xFFFFFFFF);
F2383::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 2472) & 0xFFFFFFFF, 0.0);
F2383::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 2472) & 0xFFFFFFFF, $l14 * (0.5));
__storeI64($l7 + 528, 4607182418800017408);
__storeI328($l7 + 520, 5);
F867::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 520) & 0xFFFFFFFF);
F1364::run(($l7 + 2448) & 0xFFFFFFFF, 0.0, $l15, $l36, $l14, 0.0, 4293914607);
__storeI328($l7 + 2232, 0);
__storeI328($l7 + 1832, 0);
__storeI328($l7 + 2152, 0);
__storeI328($l7 + 2312, 0);
__storeI328($l7 + 1992, 0);
$l26 = ($l7 + 2352) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l26, 0, 48);
__storeI32($l7 + 2439, 0);
__storeI64($l7 + 2432, 0);
__storeI3216($l7 + 2443, 0);
__storeI64($l7 + 2400, 4607182418800017408);
__storeI328($l7 + 2445, 0);
__storeI64($l7 + 2424, 4607182418800017408);
__storeI64($l7 + 2416, 4607182418800017408);
__storeI64($l7 + 2408, 0);
__storeI328($l7 + 2442, 1);
__storeI32($l7 + 2433, 1299609206);
__storeI328($l7 + 2432, 1);
F75::run(($l7 + 8) & 0xFFFFFFFF, 0, 4, 0, 56, 1139211297);
$t126 = __loadI64($l7 + 16);
$l21 = $t126;
$t127 = __loadI32($l7 + 8);
$l27 = $t127;
__storeF64($l27 + 16, $l15);
__storeI64($l27 + 8, 0);
__storeI328($l27, 0);
__storeI328((($l27 + 224) & 0xFFFFFFFF), 3);
$l4 = $l14 + $l15;
__storeF64((($l27 + 184) & 0xFFFFFFFF), $l4);
__storeI64((($l27 + 176) & 0xFFFFFFFF), 0);
__storeI328((($l27 + 168) & 0xFFFFFFFF), 1);
__storeF64((($l27 + 128) & 0xFFFFFFFF), $l4);
__storeF64((($l27 + 120) & 0xFFFFFFFF), $l36);
__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l27 + 72) & 0xFFFFFFFF), $l15);
__storeF64((($l27 + 64) & 0xFFFFFFFF), $l36);
__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
__storeI64($l7 + 2360, 5);
__storeI32($l7 + 2356, 0);
__storeI64($l7 + 2368, $l21);
__storeI32($l7 + 2352, $l27);
$l15 = $l15 + (0.75);
$t128 = F152::run(0.0, $l36 + (-1.5));
$l4 = $t128;
$l14 = $l14 + (-1.5);
$t129 = F152::run(0.0, $l14);
F1733::run($l26, 0.75, $l15, $l4, $t129);
F1365::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 1832) & 0xFFFFFFFF);
__storeI328($l7 + 520, 6);
F867::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 520) & 0xFFFFFFFF);
F2384::run(($l7 + 2448) & 0xFFFFFFFF);
$t130 = F152::run(0.0, ($l36 * (1.3333333333333333)) + (-2.0));
$l5 = $t130;
$t131 = F152::run(1.0, $l14);
$l14 = $t131;
__storeF64($l7 + 1224, $l14);
__storeF64($l7 + 1216, $l4);
__storeF64($l7 + 1208, $l15);
__storeI64($l7 + 1200, 4604930618986332160);
F2381::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 1200) & 0xFFFFFFFF, $l14 * (0.5), (\floor((($l17 * $l5) + (0.25)))) * (0.75), $l22);
F1038::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l36, $l35, ($l7 + 2448) & 0xFFFFFFFF, $l6);
break 8;
} while (false);
$t132 = F152::run($l36, (\floor(((($l14 * (1.3333333333333333)) * (0.2)) + (0.5)))) * (0.75));
$t133 = F157::run($t132, $l14);
F1364::run(($l7 + 2504) & 0xFFFFFFFF, 0.0, $l35, $t133, $l36, $l4, $l27);
} while (false);
$t134 = F152::run(1.0, $l14 + (-0.75));
$t135 = F152::run(1.0, $l36 + (-0.75));
$t136 = F152::run(0.0, $l4 + (-0.375));
F2434::run(($l7 + 2504) & 0xFFFFFFFF, 0.375, $l35 + (0.375), $t134, $t135, $t136, 2155247222);
F1038::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l15, ($l7 + 2504) & 0xFFFFFFFF, $l6);
break 6;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t137 = ($l27 === 4294967295);
if ($t137) { break 1; }
$l9 = $l27;
$t138 = !__ltu64($l9, $l21);
if ($t138) { break 4; }
$t139 = __loadI32($l1 + 1616);
$l25 = __mul32($l27, 28);
$t140 = __loadI328U((((($t139 + $l25) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t141 = ($t140 !== 1);
if ($t141) { break 7; }
do {
$t142 = F486::run($l8, $l27, 1247736);
$t143 = $t142 & 1;
if ($t143) { break 1; }
$t144 = F486::run($l8, $l27, 1248408);
$t145 = (($t144 & 1) === 0);
if ($t145) { break 8; }
} while (false);
do {
$t146 = F486::run($l8, $l27, 1248408);
$l23 = $t146 & 1;
$t147 = $l23;
if ($t147) { break 1; }
$l26 = $l27;
break 3;
} while (false);
F673::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l27, 1246272);
do {
do {
$t148 = __loadI328U($l7 + 520);
$t149 = ($t148 === 1);
if ($t149) { break 1; }
$l21 = 0;
$l22 = 0;
$l26 = 1097345;
$l11 = 0;
break 2;
} while (false);
$t150 = __loadI64($l7 + 544);
$l11 = $t150;
$t151 = __loadI64($l7 + 536);
$l21 = $t151;
$t152 = __loadI32($l7 + 532);
$l22 = $t152;
$t153 = __loadI32($l7 + 528);
$l26 = $t153;
} while (false);
__storeI64($l7 + 1528, $l11);
__storeI64($l7 + 1520, $l21);
__storeI32($l7 + 1516, $l22);
__storeI32($l7 + 1512, $l26);
F65::run(($l7 + 440) & 0xFFFFFFFF, ($l7 + 1512) & 0xFFFFFFFF);
$t154 = __loadI64($l7 + 456);
$l21 = $t154;
__storeI64($l7 + 4336, $l21);
$t155 = __loadI64($l7 + 448);
$l11 = $t155;
__storeI64($l7 + 4328, $l11);
$t156 = __loadI64($l7 + 440);
__storeI64($l7 + 4320, $t156);
do {
$t157 = __loadI64($l7 + 1528);
$t158 = ($t157 < 1);
if ($t158) { break 1; }
F64::run(($l7 + 1512) & 0xFFFFFFFF);
} while (false);
do {
do {
$t159 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $l11) === 0);
if ($t159) { break 1; }
$t160 = F68::run(($l7 + 4392) & 0xFFFFFFFF, 32, 1139211297);
$l22 = $t160;
__storeI328($l22 + 26, 0);
__storeI3216($l22 + 24, 256);
$t161 = __loadI64($l7 + 4336);
__storeI64($l22 + 16, $t161);
$t162 = __loadI64($l7 + 4328);
__storeI64($l22 + 8, $t162);
$t163 = __loadI64($l7 + 4320);
__storeI64($l22, $t163);
break 2;
} while (false);
$t164 = ($l21 < 1);
if ($t164) { break 1; }
F64::run(($l7 + 4320) & 0xFFFFFFFF);
} while (false);
$l26 = 4294967295;
$t165 = __loadI64($l1 + 1624);
$t166 = !__ltu64($l9, $t165);
if ($t166) { break 2; }
$l34 = 4;
$l22 = 0;
break 3;
} while (false);
do {
$t167 = ($l42 ^ 4294967295) & ((int)(($l43 < 2)));
if ($t167) { break 1; }
do {
$t168 = __loadI64($l7 + 4360);
$t169 = ($t168 < 1);
if ($t169) { break 1; }
F64::run(($l7 + 4344) & 0xFFFFFFFF);
} while (false);
do {
$t170 = __loadI64($l7 + 4384);
$t171 = ($t170 < 1);
if ($t171) { break 1; }
F64::run(($l7 + 4368) & 0xFFFFFFFF);
} while (false);
$l14 = 24.0;
$t172 = __loadI32($l12 + 1952);
$t173 = __loadI64((($l12 + 1960) & 0xFFFFFFFF));
$t174 = __loadI328U($l12 + 3049);
$t175 = __loadF64($l12 + 2960);
$t176 = F1102::run($l2, $t172, $t173, 700, $t174, $t175);
$l34 = $t176;
$t177 = __loadI64($l7 + 4400);
$l44 = $t177;
$l21 = $l44;
$t178 = __loadI32($l7 + 4392);
$l26 = $t178;
$l27 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t179 = ($l21 === 0);
if ($t179) { break 2; }
$t180 = __loadI328U((($l27 + 26) & 0xFFFFFFFF));
$t181 = __loadI328U((($l27 + 25) & 0xFFFFFFFF));
$t182 = __loadF64($l12 + 2824);
$t183 = __loadI328U($l12 + 3102);
$t184 = __loadI328U($l12 + 3103);
$t185 = F1113::run($l2, ($t181) ? $l34 : $l13, $l27, $l15, $t182, $t183, $t184);
$l36 = ((($t180) ? (15.0) : (1.5)) + $t185) + (1.5);
$l14 = (($l36 > $l14)) ? $l36 : $l14;
$l21 = __add64($l21, -1);
$l27 = ($l27 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t186 = __loadI64($l12 + 1464);
__storeI64($l7 + 4288, $t186);
$t187 = __loadI64($l12 + 1456);
__storeI64($l7 + 4280, $t187);
$t188 = __loadI64($l12 + 1448);
__storeI64($l7 + 4272, $t188);
$t189 = __loadI64($l12 + 1472);
__storeI64($l7 + 4248, $t189);
$t190 = __loadI64($l12 + 1480);
__storeI64($l7 + 4256, $t190);
$t191 = __loadI64($l12 + 1488);
__storeI64($l7 + 4264, $t191);
do {
do {
$t192 = F2432::run($l12, $l20);
$l25 = $t192;
$t193 = (($l25 & 1) === 0);
if ($t193) { break 1; }
F2433::run(($l7 + 4232) & 0xFFFFFFFF, $l1, $l10, 0);
break 2;
} while (false);
F1903::run(($l7 + 4232) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4294967295, $l32, 1.5, 1);
} while (false);
$l23 = ($l43) ? $l43 : 4;
$t194 = __loadF64($l7 + 4240);
$l45 = $t194;
$t195 = __loadI32($l7 + 4232);
$l10 = $t195;
$t196 = __loadF64($l7 + 16176);
$l38 = $t196;
$t197 = __loadF64($l7 + 16160);
$l17 = $t197;
F511::run(($l7 + 304) & 0xFFFFFFFF, ($l7 + 4272) & 0xFFFFFFFF, $l4);
$t198 = __loadF64($l7 + 16184);
$l37 = $t198;
$t199 = __loadF64($l7 + 16168);
$l46 = $t199;
$l35 = $l37 + $l46;
do {
do {
$t200 = __loadI64($l7 + 304);
$t201 = ($t200 !== 1);
if ($t201) { break 1; }
$t202 = __loadI64($l7 + 312);
$t203 = F152::run(24.0, \unpack('e', \pack('q', $t202))[1]);
$l40 = $t203;
break 2;
} while (false);
$t204 = F152::run(46.5, $l14 + (11.25));
$t205 = F157::run($l35 + $t204, $l4);
$l40 = $t205;
} while (false);
$l14 = $l33 + (0.75);
$l21 = $l23;
$l36 = $l17 + $l38;
F511::run(($l7 + 288) & 0xFFFFFFFF, ($l7 + 4248) & 0xFFFFFFFF, $l5);
do {
do {
$t206 = __loadI64($l7 + 288);
$t207 = ($t206 !== 1);
if ($t207) { break 1; }
$t208 = __loadI64($l7 + 296);
$t209 = F152::run($l14, \unpack('e', \pack('q', $t208))[1]);
$l33 = $t209;
break 2;
} while (false);
$l33 = ($l14 * ((float)$l23)) + $l36;
} while (false);
$t210 = F152::run(0.0, $l40 - $l35);
$l41 = $t210;
$t211 = F152::run(0.0, $l33 - $l36);
$l39 = $t211;
__storeI64($l7 + 4208, 0);
__storeI64($l7 + 4216, 0);
__storeI64($l7 + 4224, 0);
$l36 = (\floor(((__fdiv($l41, (0.75))) + (1.0E-6)))) * (0.75);
$l27 = ((int)(__ltu64($l21, $l44))) & ((int)(($l36 > (19.25))));
$t212 = __loadI32($l1 + 1968);
$l43 = $t212;
do {
$l22 = $l25 & 1;
$t213 = ($l22 === 0);
if ($t213) { break 1; }
F2198::run(($l7 + 4208) & 0xFFFFFFFF, $l35 + $l36, $l33, 0.75, $l32);
} while (false);
$l35 = $l36 + (-11.25);
$l4 = ($l22) ? $l17 : (0.0);
$l5 = ($l22) ? $l37 : (0.0);
do {
$t214 = ($l27 === 0);
if ($t214) { break 1; }
$l47 = ($l5 + $l36) + (-11.25);
F2382::run(($l7 + 4208) & 0xFFFFFFFF);
do {
do {
$t215 = $l25 & 1;
if ($t215) { break 1; }
$l48 = $l39 + (0.375);
break 2;
} while (false);
__storeF64($l7 + 1464, $l17);
__storeF64($l7 + 1456, $l37);
$l48 = $l39 + (0.375);
__storeF64($l7 + 1480, $l48);
__storeF64($l7 + 1472, $l36 + (0.375));
F2383::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1456) & 0xFFFFFFFF, 1.125);
} while (false);
__storeF64($l7 + 1448, $l48);
__storeI64($l7 + 1440, 4622733911263281152);
__storeF64($l7 + 1432, $l4);
__storeF64($l7 + 1424, $l47);
F2383::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1424) & 0xFFFFFFFF, 0.0);
F2411::run(($l7 + 4208) & 0xFFFFFFFF, $l47, $l4, 11.625, $l48, 4294638330);
F2411::run(($l7 + 4208) & 0xFFFFFFFF, $l47, $l4, 0.75, $l39, 4293454056);
F1364::run(($l7 + 4208) & 0xFFFFFFFF, ($l47 + (11.25)) + (-0.75), $l4, 0.75, $l39, 0.0, 4293783021);
$t216 = F152::run(1.0, (__fdiv($l39, (0.75))) + (-8.0));
$t217 = F152::run(8.0, (\floor((($t216 * (__fdiv(((float)$l23), (__u64tof($l44))))) + (0.5)))) * (0.75));
F1364::run(($l7 + 4208) & 0xFFFFFFFF, $l47 + (3.0), $l4 + (2.25), 6.0, $t217, 3.0, 973078528);
F2384::run(($l7 + 4208) & 0xFFFFFFFF);
} while (false);
$l35 = ($l27) ? $l35 : $l36;
do {
$t218 = (($l25 & 1) === 0);
if ($t218) { break 1; }
F2382::run(($l7 + 4208) & 0xFFFFFFFF);
__storeF64($l7 + 1416, $l39);
__storeF64($l7 + 1408, $l36);
__storeF64($l7 + 1400, $l17);
__storeF64($l7 + 1392, $l37);
F2383::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1392) & 0xFFFFFFFF, 0.75);
__storeF64($l7 + 1384, $l39);
__storeF64($l7 + 1376, $l35);
__storeF64($l7 + 1368, $l17);
__storeF64($l7 + 1360, $l37);
F2383::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1360) & 0xFFFFFFFF, 0.0);
} while (false);
$l32 = ($l1 + 1752) & 0xFFFFFFFF;
F1364::run(($l7 + 4208) & 0xFFFFFFFF, $l5 + (-0.75), $l4 + (-0.75), $l35 + (0.75), $l39 + (1.5), 0.0, 4294967295);
$l11 = (__ltu64($l44, $l21)) ? $l44 : $l21;
$l21 = 0;
$l28 = (($l29 & 255) | (($l30 & 65280) | ($l24 & 16711680))) ? $l31 : ((($l28 !== 4278190080)) ? $l31 : 4279242768);
$l24 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t219 = ($l11 === $l21);
if ($t219) { break 3; }
$l36 = $l14 * (__u64tof($l21));
$l27 = ($l26 + $l22) & 0xFFFFFFFF;
$t220 = __loadI328U((($l27 + 26) & 0xFFFFFFFF));
$l23 = $t220;
do {
$t221 = __loadI328U((($l27 + 24) & 0xFFFFFFFF));
$t222 = __loadI328U((($l27 + 25) & 0xFFFFFFFF));
$l8 = $t222;
$l12 = ($t221 & ($l8 ^ 1)) & 1;
$t223 = ($l12 === 0);
if ($t223) { break 1; }
F1364::run(($l7 + 4208) & 0xFFFFFFFF, $l5, $l4 + $l36, $l35, $l14, 0.0, 4291743438);
} while (false);
$l21 = __add64($l21, 1);
$l22 = ($l22 + 32) & 0xFFFFFFFF;
$t224 = __loadI64((($l27 + 16) & 0xFFFFFFFF));
$l9 = $t224;
$t225 = __loadI64((($l27 + 8) & 0xFFFFFFFF));
$t226 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t225) === 0);
if ($t226) { continue 1; }
break;
}
__storeI32($l7 + 4204, ($l20) ? $l31 : (($l12) ? $l28 : $l31));
$t227 = F127::run($l2, $l32, ($l8 & 1) ? $l34 : $l13, ((($l26 + $l22) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF, $l15, ($l7 + 4204) & 0xFFFFFFFF, (($l23 & 1) ? (15.0) : (1.5)) + $l37, $l16 + ($l36 + $l17), $l45, 0.0, 1, $l19, $l18, 0);
$l24 = (($l24 & 65535) + 1) & 0xFFFFFFFF;
$t228 = (($l24 & 65535) === $l24);
if ($t228) { continue 1; }
break;
}
F45::run(569605648, 2748);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t229 = __loadI64($l7 + 4408);
F433::run($l26, $l44, $t229);
$t230 = $l25 & 1;
if ($t230) { break 5; }
__storeI64($l7 + 4192, 0);
__storeI64($l7 + 4184, 0);
__storeI64($l7 + 4176, 0);
__storeI64($l7 + 4168, 0);
$t231 = __loadI64($l7 + 16160);
__storeI64($l7 + 4136, $t231);
$t232 = __loadI64($l7 + 16168);
__storeI64($l7 + 4144, $t232);
$t233 = __loadI64($l7 + 16176);
__storeI64($l7 + 4152, $t233);
$t234 = __loadI64($l7 + 16184);
__storeI64($l7 + 4160, $t234);
break 6;
} while (false);
do {
do {
do {
$t235 = __loadI64($l7 + 4384);
$l21 = $t235;
$t236 = __loadI64($l7 + 4376);
$t237 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $t236) === 0);
if ($t237) { break 1; }
$l27 = ($l7 + 4368) & 0xFFFFFFFF;
$t238 = __loadI64($l7 + 4360);
$t239 = ($t238 < 1);
if ($t239) { break 3; }
$l22 = ($l7 + 4344) & 0xFFFFFFFF;
break 2;
} while (false);
$l27 = ($l7 + 4344) & 0xFFFFFFFF;
$t240 = ($l21 < 1);
if ($t240) { break 2; }
$l22 = ($l7 + 4368) & 0xFFFFFFFF;
} while (false);
F64::run($l22);
} while (false);
$t241 = __loadI64($l27);
$l21 = $t241;
$t242 = __loadI64($l27 + 8);
$l9 = $t242;
$t243 = __loadI64($l27 + 16);
__storeI64($l7 + 4024, $t243);
__storeI64($l7 + 4016, $l9);
__storeI64($l7 + 4008, $l21);
$t244 = __loadF64($l12 + 2824);
$t245 = __loadI328U($l12 + 3102);
$t246 = __loadI328U($l12 + 3103);
$t247 = F1113::run($l2, $l13, 1244208, $l15, $t244, $t245, $t246);
$l35 = $t247 * (4.0);
$l21 = 0;
$t248 = __loadF64($l12 + 2824);
$t249 = __loadI328U($l12 + 3102);
$t250 = __loadI328U($l12 + 3103);
$t251 = F1113::run($l2, $l13, ($l7 + 4008) & 0xFFFFFFFF, $l15, $t248, $t249, $t250);
$l14 = $t251;
$t252 = __loadI32($l7 + 4392);
$l26 = $t252;
$t253 = __loadI64($l7 + 4400);
$l9 = $t253;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t254 = ($l9 === $l21);
if ($t254) { break 2; }
do {
$l22 = ($l26 + $l27) & 0xFFFFFFFF;
$t255 = __loadI328U((($l22 + 25) & 0xFFFFFFFF));
$t256 = $t255;
if ($t256) { break 1; }
$t257 = __loadI328U((($l22 + 26) & 0xFFFFFFFF));
$t258 = __loadF64($l12 + 2824);
$t259 = __loadI328U($l12 + 3102);
$t260 = __loadI328U($l12 + 3103);
$t261 = F1113::run($l2, $l13, $l22, $l15, $t258, $t259, $t260);
$l36 = (($t257) ? $l35 : (0.0)) + $t261;
$t262 = ($l36 > $l14);
if ($t262) { break 4; }
} while (false);
$l21 = __add64($l21, 1);
$l27 = ($l27 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t263 = __loadI64($l7 + 4408);
F433::run($l26, $l9, $t263);
$t264 = __loadF64($l7 + 16192);
$l41 = $t264;
$t265 = __loadF64($l7 + 16200);
$t266 = F152::run($t265, 12.375);
$l40 = $t266;
$t267 = __loadF64($l7 + 16208);
$l45 = $t267;
$t268 = __loadF64($l7 + 16216);
$t269 = F152::run($t268, 3.0);
$l37 = $t269;
F511::run(($l7 + 376) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
do {
do {
$t270 = __loadI64($l7 + 376);
$t271 = ($t270 === 1);
if ($t271) { break 1; }
$t272 = __loadF64($l7 + 16184);
$t273 = $l40 + ($l14 + $l37);
$l14 = $t272;
$t274 = __loadF64($l7 + 16168);
$l36 = $t274;
$l35 = $l14 + $l36;
$t275 = F152::run(23.25, $t273 + ((($l14 == (0.0))) ? ((($l36 == (0.0))) ? (1.5) : $l35) : $l35));
$t276 = F157::run((\floor((($t275 * (1.3333333333333333)) + (0.5)))) * (0.75), $l4);
$l39 = $t276;
break 2;
} while (false);
$t277 = __loadI64($l7 + 384);
$t278 = F152::run(30.0, \unpack('e', \pack('q', $t277))[1]);
$l39 = $t278;
} while (false);
F511::run(($l7 + 360) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l5);
do {
do {
$t279 = __loadI64($l7 + 360);
$t280 = ($t279 !== 1);
if ($t280) { break 1; }
$t281 = __loadI64($l7 + 368);
$t282 = F152::run(12.0, \unpack('e', \pack('q', $t281))[1]);
$l5 = $t282;
break 2;
} while (false);
$t283 = F152::run(16.5, $l33 + (3.0));
$l5 = $t283;
} while (false);
do {
do {
$t284 = F2432::run($l12, $l20);
$l34 = $t284;
$t285 = (($l34 & 1) === 0);
if ($t285) { break 1; }
F2433::run(($l7 + 3992) & 0xFFFFFFFF, $l1, $l10, 1);
break 2;
} while (false);
F1903::run(($l7 + 3992) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4294967295, $l32, 1.5, 1);
} while (false);
$t286 = __loadI32($l7 + 3992);
$l8 = $t286;
$t287 = __loadF64($l7 + 16184);
$l33 = $t287;
$t288 = __loadF64($l7 + 16168);
$l48 = $t288;
$t289 = F152::run(0.0, ($l39 - $l33) - $l48);
$l46 = $t289;
$t290 = __loadF64($l7 + 16160);
$l38 = $t290;
$t291 = __loadF64($l7 + 16176);
$l49 = $t291;
$t292 = F152::run(0.0, ($l5 - $l38) - $l49);
$l47 = $t292;
do {
do {
do {
do {
$t293 = __loadI64($l7 + 4024);
$l21 = $t293;
$t294 = __loadI64($l7 + 4016);
$t295 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $t294) === 0);
if ($t295) { break 1; }
$t296 = __loadF64($l7 + 4000);
F1168::run(($l7 + 3680) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4008) & 0xFFFFFFFF, $l15, ($l7 + 16124) & 0xFFFFFFFF, $l37 + $l33, (($l17 + ($l16 + $l47)) * (0.5)) + $l38, $t296, 0.0, $l19, $l18);
do {
$t297 = __loadI64($l7 + 4024);
$t298 = ($t297 < 1);
if ($t298) { break 1; }
F64::run(($l7 + 4008) & 0xFFFFFFFF);
} while (false);
$t299 = __loadF64($l7 + 3936);
$l14 = $t299;
$t300 = F152::run(8.0, ($l46 - $l37) + (-11.0));
$l36 = $t300;
$t301 = ($l14 > ($l36 + (0.5)));
if ($t301) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 3368) & 0xFFFFFFFF, ($l7 + 3680) & 0xFFFFFFFF, 312);
break 3;
} while (false);
$l26 = 0;
$l23 = 0;
$t302 = ($l21 < 1);
if ($t302) { break 3; }
F64::run(($l7 + 4008) & 0xFFFFFFFF);
$l23 = 0;
$l26 = 0;
break 3;
} while (false);
do {
$t303 = (((int)(($l14 <= ($l36 + (0.01))))) === 0);
if ($t303) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 3368) & 0xFFFFFFFF, ($l7 + 3680) & 0xFFFFFFFF, 312);
break 2;
} while (false);
$t304 = __loadI32($l7 + 3960);
$l22 = $t304;
$t305 = F1261::run($l2, $l22);
$l27 = $t305;
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, 3);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
do {
do {
$t306 = __loadF64($l7 + 3912);
$l35 = $t306;
$t307 = __loadF64($l7 + 3920);
$l15 = $t307;
$t308 = F1113::run($l2, $l22, ($l7 + 520) & 0xFFFFFFFF, $l35, $l15, $l19, $l18);
$l4 = $t308;
$t309 = ($l4 >= $l36);
if ($t309) { break 1; }
$t310 = __loadI328U($l7 + 3978);
$t311 = $t310 & 1;
if ($t311) { break 1; }
F950::run(($l7 + 16296) & 0xFFFFFFFF, ($l7 + 3800) & 0xFFFFFFFF);
__storeI64($l7 + 16288, 0);
__storeI64($l7 + 16280, 0);
__storeI64($l7 + 16272, 0);
$l14 = 0.0;
$l26 = ((int)(($l15 == (0.0)))) & ((int)((($l19 & 255) !== 1)));
$t312 = __loadI64($l7 + 16304);
$l21 = $t312;
$t313 = __loadI32($l7 + 16296);
$l23 = $t313;
$l27 = $l23;
break 2;
} while (false);
$t314 = __loadF64($l7 + 3896);
$t315 = __loadF64($l7 + 3904);
F1168::run(($l7 + 3368) & 0xFFFFFFFF, $l2, $l22, ($l7 + 520) & 0xFFFFFFFF, $l35, ($l7 + 3973) & 0xFFFFFFFF, $t314, $t315, $l15, 0.0, $l19, $l18);
do {
$t316 = __loadI64($l7 + 536);
$t317 = ($t316 < 1);
if ($t317) { break 1; }
F64::run(($l7 + 520) & 0xFFFFFFFF);
} while (false);
F126::run(($l7 + 3680) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t318 = ($l21 === 0);
if ($t318) { break 2; }
do {
$t319 = __loadI32($l27);
$t320 = F1278::run($l2, $l22, $t319, $l35, $l26, $l18);
$l14 = $l14 + ($t320 + $l15);
$t321 = (($l4 + $l14) > $l36);
if ($t321) { break 1; }
$t322 = __loadI32($l27);
F133::run(($l7 + 16272) & 0xFFFFFFFF, $t322);
$l21 = __add64($l21, -1);
$l27 = ($l27 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t323 = __loadI64($l7 + 16312);
$t324 = (((int)(($t323 === 0))) === 0);
if ($t324) { break 2; }
break 3;
} while (false);
$t325 = __loadI64($l7 + 16312);
$t326 = ($t325 === 0);
if ($t326) { break 2; }
} while (false);
F85::run($l23);
} while (false);
$t327 = __loadI32($l7 + 16272);
$l27 = $t327;
$t328 = __loadI64($l7 + 16280);
F952::run(($l7 + 336) & 0xFFFFFFFF, $l27, $t328);
__storeI32($l7 + 16252, 0);
$t329 = __loadI64($l7 + 352);
__storeI64($l7 + 16264, $t329);
$t330 = __loadI64($l7 + 344);
__storeI64($l7 + 16256, $t330);
$t331 = __loadI32($l7 + 336);
__storeI32($l7 + 16248, $t331);
do {
$t332 = __loadI64($l7 + 16288);
$t333 = ($t332 === 0);
if ($t333) { break 1; }
F85::run($l27);
} while (false);
$t334 = __loadI32($l7 + 520);
$t335 = __loadI64($l7 + 536);
$l21 = $t335;
$l27 = (int)(($l21 < -6917529027641081856));
$t336 = __loadI64($l7 + 528);
F92::run(($l7 + 16248) & 0xFFFFFFFF, ($l27) ? (($l7 + 520) & 0xFFFFFFFF) : $t334, ($l27) ? ((__shru64($l21, 56)) & 31) : $t336, 2100440179);
do {
$t337 = __loadI64($l7 + 536);
$t338 = ($t337 < 1);
if ($t338) { break 1; }
F64::run(($l7 + 520) & 0xFFFFFFFF);
} while (false);
$t339 = __loadF64($l7 + 3896);
$t340 = __loadF64($l7 + 3904);
$t341 = __loadF64($l7 + 3928);
F1168::run(($l7 + 3368) & 0xFFFFFFFF, $l2, $l22, ($l7 + 16248) & 0xFFFFFFFF, $l35, ($l7 + 3973) & 0xFFFFFFFF, $t339, $t340, $l15, $t341, $l19, $l18);
do {
$t342 = __loadI64($l7 + 16264);
$t343 = ($t342 < 1);
if ($t343) { break 1; }
F64::run(($l7 + 16248) & 0xFFFFFFFF);
} while (false);
F126::run(($l7 + 3680) & 0xFFFFFFFF);
} while (false);
$t344 = F125::run(($l1 + 1752) & 0xFFFFFFFF, ($l7 + 3368) & 0xFFFFFFFF);
$l23 = $t344;
F126::run(($l7 + 3368) & 0xFFFFFFFF);
$l26 = 1;
} while (false);
$l27 = (int)(($l41 > (0.0)));
$l12 = (int)(($l45 > (0.0)));
__storeI64($l7 + 3360, 0);
__storeI64($l7 + 3352, 0);
__storeI64($l7 + 3344, 0);
$l22 = $l34 & 1;
$l14 = ($l22) ? $l38 : (0.0);
$l35 = ($l22) ? $l33 : (0.0);
do {
$t345 = ($l22 === 0);
if ($t345) { break 1; }
F2198::run(($l7 + 3344) & 0xFFFFFFFF, $l39, $l5, 0.001, 3212211830);
} while (false);
$l36 = ($l27) ? $l41 : (1.5);
$l15 = ($l12) ? $l45 : (1.5);
__storeI328($l7 + 3128, 0);
__storeI328($l7 + 2728, 0);
__storeI328($l7 + 3048, 0);
__storeI328($l7 + 3208, 0);
__storeI328($l7 + 2888, 0);
__fill($__bloodpdfEngineM, ($l7 + 3248) & 0xFFFFFFFF, 0, 48);
__storeI32($l7 + 3335, 0);
__storeI64($l7 + 3328, 0);
__storeI328($l7 + 3341, 0);
__storeI64($l7 + 3320, 4607182418800017408);
__storeI64($l7 + 3312, 4607182418800017408);
__storeI64($l7 + 3304, 0);
__storeI64($l7 + 3296, 4607182418800017408);
$t346 = F152::run(4.0, $l46 + (-6.0));
$l4 = $t346;
F75::run(($l7 + 320) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
$t347 = __loadI64($l7 + 328);
$l21 = $t347;
$t348 = __loadI32($l7 + 320);
$l27 = $t348;
$l17 = ($l47 * (0.5)) + $l14;
$l16 = $l17 + (-1.5);
__storeF64($l27 + 16, $l16);
$l14 = $l35 + $l4;
__storeF64($l27 + 8, $l14 + (-3.0));
__storeI328($l27, 0);
__storeF64((($l27 + 128) & 0xFFFFFFFF), $l16);
__storeF64((($l27 + 120) & 0xFFFFFFFF), $l14 + (3.0));
__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l27 + 72) & 0xFFFFFFFF), $l17 + (1.5));
__storeF64((($l27 + 64) & 0xFFFFFFFF), $l14);
__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
__storeI32($l7 + 3334, 4278190080);
__storeI328($l7 + 3333, 1);
__storeI64($l7 + 3256, 3);
__storeI32($l7 + 3252, 0);
__storeI3216($l7 + 3339, 0);
__storeI64($l7 + 3296, 4609434218613702656);
__storeI64($l7 + 3264, $l21);
__storeI32($l7 + 3248, $l27);
F1365::run(($l7 + 3344) & 0xFFFFFFFF, ($l7 + 2728) & 0xFFFFFFFF);
do {
do {
$t349 = ($l22 === 0);
if ($t349) { break 1; }
__storeI64($l7 + 2688, 0);
__storeI64($l7 + 2680, 0);
__storeI64($l7 + 2672, 0);
__storeI64($l7 + 2664, 0);
$l37 = $l37 + $l33;
$l15 = $l15 + $l49;
$l40 = $l40 + $l48;
$l36 = $l36 + $l38;
break 2;
} while (false);
$t350 = __loadI64($l7 + 16184);
__storeI64($l7 + 2688, $t350);
$t351 = __loadI64($l7 + 16176);
__storeI64($l7 + 2680, $t351);
$t352 = __loadI64($l7 + 16168);
__storeI64($l7 + 2672, $t352);
$t353 = __loadI64($l7 + 16160);
__storeI64($l7 + 2664, $t353);
} while (false);
__storeF64($l7 + 2720, $l37);
__storeF64($l7 + 2712, $l15);
__storeF64($l7 + 2704, $l40);
__storeF64($l7 + 2696, $l36);
F2435::run(($l7 + 2560) & 0xFFFFFFFF, $l1, $l3, $l8, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 2696) & 0xFFFFFFFF, ($l7 + 2664) & 0xFFFFFFFF, $l39, $l5, $l23, $l26, $l6);
do {
do {
$t354 = (($l34 & 1) === 0);
if ($t354) { break 1; }
__storeI64($l7 + 1272, 0);
__storeI64($l7 + 1264, 0);
__storeF64($l7 + 1280, $l39);
$l27 = ($l7 + 1264) & 0xFFFFFFFF;
break 2;
} while (false);
__storeF64($l7 + 1248, $l46);
__storeF64($l7 + 1240, $l38);
__storeF64($l7 + 1232, $l33);
$l27 = ($l7 + 1232) & 0xFFFFFFFF;
$l5 = $l47;
} while (false);
__storeF64($l27 + 24, $l5);
$l22 = ($l1 + 3080) & 0xFFFFFFFF;
F146::run(($l7 + 2560) & 0xFFFFFFFF, $l27, ($l1 + 2000) & 0xFFFFFFFF, $l22);
do {
$t355 = F147::run(($l7 + 2560) & 0xFFFFFFFF, $l22);
$l21 = $t355;
$t356 = __loadI64($l1 + 3088);
$l9 = $t356;
$t357 = !__ltu64($l21, $l9);
if ($t357) { break 1; }
$t358 = __loadI32($l1 + 3080);
$l27 = $t358;
do {
$t359 = __loadI64($l1 + 3096);
$t360 = ($t359 !== 0);
if ($t360) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$t361 = __loadI32($l7 + 520);
$l27 = $t361;
$t362 = __loadI64($l7 + 528);
$l9 = $t362;
$t363 = __loadI64($l7 + 536);
__storeI64($l1 + 3096, $t363);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t364 = __loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t365 = __loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t366 = __loadI64($l27);
F352::run($t364, $t365, $t366);
$t367 = __loadI64($l7 + 3360);
__storeI64($l27, $t367);
$t368 = __loadI64($l7 + 3352);
__storeI64($l1, $t368);
$t369 = __loadI64($l7 + 3344);
__storeI64($l22, $t369);
__copy($__bloodpdfEngineM, $l0, ($l7 + 2560) & 0xFFFFFFFF, 104);
break 15;
} while (false);
F48::run(569605648, 3281);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = __add64($l21, 1);
$l14 = $l36;
continue 1;
}
} while (false);
$l22 = 1;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t370 = $l22;
if ($t370 === 0) { break 1; } elseif ($t370 === 1) { break 2; } else { break 2; }
} while (false);
$t371 = __loadI32($l1 + 1616);
$t372 = __loadI32((((($t371 + (__mul32($l27, 28))) & 0xFFFFFFFF) + $l34) & 0xFFFFFFFF));
$l26 = $t372;
break 2;
} while (false);
$l27 = $l26;
$t373 = ($l27 === 4294967295);
if ($t373) { break 3; }
$t374 = __loadI64($l1 + 1624);
$l21 = $l27;
$t375 = !__ltu64($l21, $t374);
if ($t375) { break 4; }
do {
$t376 = __loadI32($l1 + 1616);
$t377 = __loadI328U((((($t376 + (__mul32($l27, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t378 = ($t377 !== 1);
if ($t378) { break 1; }
$t379 = F486::run($l8, $l27, 1247736);
$t380 = (($t379 & 1) === 0);
if ($t380) { break 1; }
F817::run(($l7 + 416) & 0xFFFFFFFF, $l8, $l27);
__storeI32($l7 + 1492, 0);
$t381 = __loadI64($l7 + 432);
__storeI64($l7 + 1504, $t381);
$t382 = __loadI64($l7 + 424);
__storeI64($l7 + 1496, $t382);
$t383 = __loadI32($l7 + 416);
__storeI32($l7 + 1488, $t383);
F65::run(($l7 + 392) & 0xFFFFFFFF, ($l7 + 1488) & 0xFFFFFFFF);
$t384 = __loadI64($l7 + 408);
$l44 = $t384;
__storeI64($l7 + 4312, $l44);
$t385 = __loadI64($l7 + 400);
__storeI64($l7 + 4304, $t385);
$t386 = __loadI64($l7 + 392);
__storeI64($l7 + 4296, $t386);
do {
$t387 = __loadI64($l7 + 1504);
$t388 = ($t387 < 1);
if ($t388) { break 1; }
F64::run(($l7 + 1488) & 0xFFFFFFFF);
} while (false);
$t389 = F1334::run($l8, $l27, 1238536);
$l22 = $t389;
$t390 = __loadI64($l7 + 4312);
$l11 = $t390;
__storeI64($l7 + 1184, $l11);
$t391 = __loadI64($l7 + 4304);
__storeI64($l7 + 1176, $t391);
$t392 = __loadI64($l7 + 4296);
__storeI64($l7 + 1168, $t392);
$l26 = $l22 & 1;
do {
do {
$t393 = ($l11 > 0);
if ($t393) { break 1; }
$t394 = ($l11 !== -5764607523034234880);
if ($t394) { break 2; }
} while (false);
F73::run(($l7 + 1168) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 1194, $l23);
__storeI328($l7 + 1193, 0);
__storeI328($l7 + 1192, $l26);
$t395 = F68::run(($l7 + 4392) & 0xFFFFFFFF, 32, 1139211297);
$l22 = $t395;
$t396 = __loadI64($l7 + 1192);
__storeI64($l22 + 24, $t396);
$t397 = __loadI64($l7 + 1184);
__storeI64($l22 + 16, $t397);
$t398 = __loadI64($l7 + 1176);
__storeI64($l22 + 8, $t398);
$t399 = __loadI64($l7 + 1168);
__storeI64($l22, $t399);
do {
$t400 = __loadI64($l7 + 4360);
$l11 = $t400;
$t401 = __loadI64($l7 + 4352);
$t402 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t401) !== 0);
if ($t402) { break 1; }
$t403 = __loadI64($l7 + 4312);
$l50 = $t403;
__storeI64($l7 + 1160, $l50);
$t404 = __loadI64($l7 + 4304);
__storeI64($l7 + 1152, $t404);
$t405 = __loadI64($l7 + 4296);
__storeI64($l7 + 1144, $t405);
do {
do {
$t406 = ($l50 > 0);
if ($t406) { break 1; }
$t407 = ($l50 !== -5764607523034234880);
if ($t407) { break 2; }
} while (false);
F73::run(($l7 + 1144) & 0xFFFFFFFF);
} while (false);
do {
$t408 = ($l11 < 1);
if ($t408) { break 1; }
F64::run(($l7 + 4344) & 0xFFFFFFFF);
} while (false);
$t409 = __loadI64($l7 + 1160);
__storeI64($l7 + 4360, $t409);
$t410 = __loadI64($l7 + 1152);
__storeI64($l7 + 4352, $t410);
$t411 = __loadI64($l7 + 1144);
__storeI64($l7 + 4344, $t411);
} while (false);
do {
$t412 = ($l26 === 0);
if ($t412) { break 1; }
do {
$t413 = __loadI64($l7 + 4384);
$t414 = ($t413 < 1);
if ($t414) { break 1; }
F64::run(($l7 + 4368) & 0xFFFFFFFF);
} while (false);
$t415 = __loadI64($l7 + 4312);
__storeI64($l7 + 4384, $t415);
$t416 = __loadI64($l7 + 4304);
__storeI64($l7 + 4376, $t416);
$t417 = __loadI64($l7 + 4296);
__storeI64($l7 + 4368, $t417);
break 2;
} while (false);
$t418 = ($l44 < 1);
if ($t418) { break 1; }
F64::run(($l7 + 4296) & 0xFFFFFFFF);
} while (false);
$l26 = 4294967295;
$t419 = ($l23 === 0);
if ($t419) { break 1; }
$t420 = __loadI64($l1 + 1624);
$t421 = __ltu64($l21, $t420);
if ($t421) { break 2; }
} while (false);
$l22 = 1;
continue 5;
} while (false);
$l34 = 8;
break 3;
} while (false);
$t422 = __loadI64($l1 + 1624);
$l21 = $t422;
break 7;
} while (false);
F48::run(569605648, 2186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = 0;
continue 1;
}
} while (false);
F48::run(569605648, 2113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2384::run(($l7 + 4208) & 0xFFFFFFFF);
__storeF64($l7 + 4192, $l37);
__storeF64($l7 + 4184, $l38);
__storeF64($l7 + 4176, $l46);
__storeF64($l7 + 4168, $l17);
__storeI64($l7 + 4136, 0);
__storeI64($l7 + 4144, 0);
__storeI64($l7 + 4152, 0);
__storeI64($l7 + 4160, 0);
} while (false);
F2435::run(($l7 + 4032) & 0xFFFFFFFF, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 4168) & 0xFFFFFFFF, ($l7 + 4136) & 0xFFFFFFFF, $l40, $l33, $l43, $l24, $l6);
do {
do {
$t423 = (($l25 & 1) === 0);
if ($t423) { break 1; }
__storeI64($l7 + 1336, 0);
__storeI64($l7 + 1328, 0);
__storeF64($l7 + 1344, $l40);
$l27 = ($l7 + 1328) & 0xFFFFFFFF;
break 2;
} while (false);
__storeF64($l7 + 1312, $l41);
__storeF64($l7 + 1304, $l17);
__storeF64($l7 + 1296, $l37);
$l27 = ($l7 + 1296) & 0xFFFFFFFF;
$l33 = $l39;
} while (false);
__storeF64($l27 + 24, $l33);
$l22 = ($l1 + 3080) & 0xFFFFFFFF;
F146::run(($l7 + 4032) & 0xFFFFFFFF, $l27, ($l1 + 2000) & 0xFFFFFFFF, $l22);
do {
do {
do {
$t424 = __loadI64($l7 + 4216);
$t425 = ($t424 === 0);
if ($t425) { break 1; }
$t426 = F147::run(($l7 + 4032) & 0xFFFFFFFF, $l22);
$l21 = $t426;
$t427 = __loadI64($l1 + 3088);
$l9 = $t427;
$t428 = !__ltu64($l21, $l9);
if ($t428) { break 3; }
$t429 = __loadI32($l1 + 3080);
$l27 = $t429;
do {
$t430 = __loadI64($l1 + 3096);
$t431 = ($t430 !== 0);
if ($t431) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$t432 = __loadI32($l7 + 520);
$l27 = $t432;
$t433 = __loadI64($l7 + 528);
$l9 = $t433;
$t434 = __loadI64($l7 + 536);
__storeI64($l1 + 3096, $t434);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t435 = __loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t436 = __loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t437 = __loadI64($l27);
F352::run($t435, $t436, $t437);
$t438 = __loadI64($l7 + 4224);
__storeI64($l27, $t438);
$t439 = __loadI64($l7 + 4216);
__storeI64($l1, $t439);
$t440 = __loadI64($l7 + 4208);
__storeI64($l22, $t440);
break 2;
} while (false);
$t441 = __loadI32($l7 + 4208);
$t442 = __loadI64($l7 + 4224);
F352::run($t441, 0, $t442);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l7 + 4032) & 0xFFFFFFFF, 104);
break 8;
} while (false);
F48::run(569605648, 2824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = 4294967295;
$t443 = !__ltu64($l9, $l21);
if ($t443) { continue 1; }
$t444 = __loadI32($l1 + 1616);
$t445 = __loadI32((((($t444 + $l25) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l27 = $t445;
continue 1;
}
} while (false);
F1903::run(($l7 + 7816) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l25, 1.5, 1);
} while (false);
$t446 = __loadF64($l7 + 7824);
$l4 = $t446;
$t447 = __loadI32($l7 + 7816);
$l12 = $t447;
F500::run(($l7 + 4688) & 0xFFFFFFFF, $l1, $l12);
__storeI328($l7 + 7743, 3);
F817::run(($l7 + 264) & 0xFFFFFFFF, $l8, $l3);
__storeI32($l7 + 4668, 0);
$t448 = __loadI64($l7 + 280);
__storeI64($l7 + 4680, $t448);
$t449 = __loadI64($l7 + 272);
__storeI64($l7 + 4672, $t449);
$t450 = __loadI32($l7 + 264);
__storeI32($l7 + 4664, $t450);
F673::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1238704);
do {
do {
$t451 = __loadI328U($l7 + 520);
$t452 = $t451;
if ($t452) { break 1; }
__storeI64($l7 + 4644, 0);
__storeI32($l7 + 4640, 1097345);
__storeI64($l7 + 4652, 0);
__storeI32($l7 + 4660, 0);
break 2;
} while (false);
$t453 = __loadI64($l7 + 544);
__storeI64($l7 + 4656, $t453);
$t454 = __loadI64($l7 + 536);
__storeI64($l7 + 4648, $t454);
$t455 = __loadI64($l7 + 528);
__storeI64($l7 + 4640, $t455);
} while (false);
F65::run(($l7 + 240) & 0xFFFFFFFF, ($l7 + 4664) & 0xFFFFFFFF);
$t456 = __loadI64($l7 + 256);
$l21 = $t456;
__storeI64($l7 + 1616, $l21);
$t457 = __loadI64($l7 + 248);
$l9 = $t457;
__storeI64($l7 + 1608, $l9);
$t458 = __loadI64($l7 + 240);
__storeI64($l7 + 1600, $t458);
$l9 = (($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $l9;
do {
$t459 = ($l21 < 1);
if ($t459) { break 1; }
F64::run(($l7 + 1600) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t460 = ($l9 === 0);
if ($t460) { break 1; }
$t461 = __loadI64($l7 + 4656);
$l21 = $t461;
break 2;
} while (false);
$t462 = __loadI64($l7 + 4656);
$l21 = $t462;
$t463 = __loadI64($l7 + 4648);
$t464 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $t463) === 0);
if ($t464) { break 1; }
$l27 = ($l7 + 4640) & 0xFFFFFFFF;
$l31 = 4285887861;
$t465 = __loadI64($l7 + 4680);
$t466 = ($t465 < 1);
if ($t466) { break 3; }
$l22 = ($l7 + 4664) & 0xFFFFFFFF;
break 2;
} while (false);
$l27 = ($l7 + 4664) & 0xFFFFFFFF;
$t467 = ($l21 < 1);
if ($t467) { break 2; }
$l22 = ($l7 + 4640) & 0xFFFFFFFF;
} while (false);
F64::run($l22);
} while (false);
__storeI32($l7 + 4612, $l31);
$t468 = __loadI64($l27 + 16);
$l21 = $t468;
__storeI64($l7 + 4632, $l21);
$t469 = __loadI64($l27 + 8);
$l9 = $t469;
__storeI64($l7 + 4624, $l9);
$t470 = __loadI64($l27);
__storeI64($l7 + 4616, $t470);
$t471 = __loadI32($l1 + 1968);
$l8 = $t471;
do {
do {
$t472 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $l9) === 0);
if ($t472) { break 1; }
$t473 = __loadF64($l7 + 16184);
$l14 = $t473;
$t474 = __loadF64($l7 + 16168);
$t475 = F152::run(10.0, ((($l33 - $l39) - $l38) - $l14) - $t474);
F1545::run(($l7 + 520) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4616) & 0xFFFFFFFF, $l15, $t475, ($l7 + 4688) & 0xFFFFFFFF);
do {
$t476 = ($l21 < 1);
if ($t476) { break 1; }
F64::run(($l7 + 4616) & 0xFFFFFFFF);
} while (false);
$l26 = ($l1 + 1752) & 0xFFFFFFFF;
$l17 = $l14 + $l39;
F807::run(($l7 + 4688) & 0xFFFFFFFF);
$t477 = __loadF64($l7 + 16160);
$l14 = $t477 + $l40;
$t478 = __loadF64($l7 + 16176);
$l5 = ($l37 - $t478) + (1.0);
$t479 = __loadI64($l7 + 536);
$l11 = $t479;
$t480 = __loadI64($l7 + 528);
$l9 = $t480;
$l23 = ($l9 & 0xFFFFFFFF);
$l21 = 0;
$t481 = __loadI32($l7 + 520);
$l25 = $t481;
$l27 = $l25;
$l22 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t482 = ($l9 === $l21);
if ($t482) { break 2; }
do {
$l36 = $l35 + $l14;
$t483 = (((int)(($l36 > $l5))) === 0);
if ($t483) { break 1; }
F1547::run($l25, $l9, $l11);
$l23 = $l22;
break 6;
} while (false);
$t484 = F127::run($l2, $l26, $l13, $l27, $l15, ($l7 + 4612) & 0xFFFFFFFF, $l17, $l16 + $l14, $l4, 0.0, 1, $l19, $l18, 0);
$t485 = ($l21 === 65535);
if ($t485) { break 3; }
$l21 = __add64($l21, 1);
$l27 = ($l27 + 48) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l14 = $l36;
continue 1;
}
} while (false);
F1547::run($l25, $l9, $l11);
break 3;
} while (false);
F45::run(569605648, 1890);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t486 = ($l21 < 1);
if ($t486) { break 1; }
F64::run(($l7 + 4616) & 0xFFFFFFFF);
} while (false);
F807::run(($l7 + 4688) & 0xFFFFFFFF);
$l23 = 0;
} while (false);
do {
do {
$t487 = (($l34 & 1) === 0);
if ($t487) { break 1; }
__storeI64($l7 + 4544, 0);
__storeI64($l7 + 4552, 0);
__storeI64($l7 + 4560, 0);
__storeI64($l7 + 4568, 0);
$t488 = __loadF64($l7 + 16184);
__storeF64($l7 + 4600, $l39 + $t488);
$t489 = __loadF64($l7 + 16176);
__storeF64($l7 + 4592, $l41 + $t489);
$t490 = __loadF64($l7 + 16168);
__storeF64($l7 + 4584, $l38 + $t490);
$t491 = __loadF64($l7 + 16160);
__storeF64($l7 + 4576, $l40 + $t491);
break 2;
} while (false);
__storeF64($l7 + 4600, $l39);
__storeF64($l7 + 4592, $l41);
__storeF64($l7 + 4584, $l38);
__storeF64($l7 + 4576, $l40);
$t492 = __loadI64($l7 + 16160);
__storeI64($l7 + 4544, $t492);
$t493 = __loadI64($l7 + 16168);
__storeI64($l7 + 4552, $t493);
$t494 = __loadI64($l7 + 16176);
__storeI64($l7 + 4560, $t494);
$t495 = __loadI64($l7 + 16184);
__storeI64($l7 + 4568, $t495);
} while (false);
F2435::run(($l7 + 4440) & 0xFFFFFFFF, $l1, $l3, $l12, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 4576) & 0xFFFFFFFF, ($l7 + 4544) & 0xFFFFFFFF, $l33, $l37, $l8, $l23, $l6);
$t496 = __loadF64($l7 + 16184);
$l15 = $t496;
$t497 = __loadF64($l7 + 16168);
$t498 = F152::run(0.0, ($l33 - $l15) - $t497);
$l14 = $t498;
$t499 = __loadF64($l7 + 16160);
$l35 = $t499;
$t500 = __loadF64($l7 + 16176);
$t501 = F152::run(0.0, ($l37 - $l35) - $t500);
$l36 = $t501;
__storeI64($l7 + 4432, 0);
__storeI64($l7 + 4424, 0);
__storeI64($l7 + 4416, 0);
do {
do {
$l27 = $l34 & 1;
$t502 = ($l27 === 0);
if ($t502) { break 1; }
__storeI64($l7 + 1576, 0);
__storeI64($l7 + 1568, 0);
__storeF64($l7 + 1592, $l37);
__storeF64($l7 + 1584, $l33);
F146::run(($l7 + 4440) & 0xFFFFFFFF, ($l7 + 1568) & 0xFFFFFFFF, ($l1 + 2000) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
F2198::run(($l7 + 4416) & 0xFFFFFFFF, $l33, $l37, 0.001, 3212211830);
break 2;
} while (false);
__storeF64($l7 + 1560, $l36);
__storeF64($l7 + 1552, $l14);
__storeF64($l7 + 1544, $l35);
__storeF64($l7 + 1536, $l15);
F146::run(($l7 + 4440) & 0xFFFFFFFF, ($l7 + 1536) & 0xFFFFFFFF, ($l1 + 2000) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
} while (false);
do {
$t503 = (((int)(($l14 >= (12.0)))) === 0);
if ($t503) { break 1; }
$t504 = (((int)(($l36 >= (12.0)))) === 0);
if ($t504) { break 1; }
$l14 = ($l14 + (($l27) ? $l15 : (0.0))) + (-1.5);
$l36 = ($l36 + (($l27) ? $l35 : (0.0))) + (-1.5);
F2436::run(($l7 + 4416) & 0xFFFFFFFF, $l14, $l36, 5.25, 2.25, 1929379840);
F2436::run(($l7 + 4416) & 0xFFFFFFFF, $l14, $l36, 4.5, 1.5, 1946157055);
} while (false);
do {
do {
do {
$t505 = __loadI64($l7 + 4424);
$t506 = ($t505 === 0);
if ($t506) { break 1; }
$t507 = F147::run(($l7 + 4440) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l21 = $t507;
$t508 = __loadI64($l1 + 3088);
$l9 = $t508;
$t509 = !__ltu64($l21, $l9);
if ($t509) { break 3; }
$t510 = __loadI32($l1 + 3080);
$l27 = $t510;
do {
$t511 = __loadI64($l1 + 3096);
$t512 = ($t511 !== 0);
if ($t512) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$t513 = __loadI32($l7 + 520);
$l27 = $t513;
$t514 = __loadI64($l7 + 528);
$l9 = $t514;
$t515 = __loadI64($l7 + 536);
__storeI64($l1 + 3096, $t515);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t516 = __loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t517 = __loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t518 = __loadI64($l27);
F352::run($t516, $t517, $t518);
$t519 = __loadI64($l7 + 4432);
__storeI64($l27, $t519);
$t520 = __loadI64($l7 + 4424);
__storeI64($l1, $t520);
$t521 = __loadI64($l7 + 4416);
__storeI64($l22, $t521);
break 2;
} while (false);
$t522 = __loadI32($l7 + 4416);
$t523 = __loadI64($l7 + 4432);
F352::run($t522, 0, $t523);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l7 + 4440) & 0xFFFFFFFF, 104);
break 4;
} while (false);
F48::run(569605648, 2071);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t524 = __loadI64($l7 + 544);
$l21 = $t524;
$t525 = __loadI64($l7 + 536);
$l9 = $t525;
$t526 = __loadI32($l7 + 532);
$l22 = $t526;
$t527 = __loadI32($l7 + 528);
$l34 = $t527;
} while (false);
__storeI64($l7 + 1808, $l9);
__storeI32($l7 + 1804, $l22);
__storeI32($l7 + 1800, $l34);
__storeI64($l7 + 1816, $l21);
F831::run(($l7 + 216) & 0xFFFFFFFF, ($l7 + 1800) & 0xFFFFFFFF);
$t528 = __loadI64($l7 + 232);
$l9 = $t528;
__storeI64($l7 + 16112, $l9);
$t529 = __loadI64($l7 + 224);
__storeI64($l7 + 16104, $t529);
$t530 = __loadI64($l7 + 216);
__storeI64($l7 + 16096, $t530);
do {
$t531 = ($l21 < 1);
if ($t531) { break 1; }
F64::run(($l7 + 1800) & 0xFFFFFFFF);
} while (false);
$t532 = F63::run(1238848, ($l7 + 16096) & 0xFFFFFFFF);
$l22 = $t532;
do {
$t533 = ($l9 < 1);
if ($t533) { break 1; }
F64::run(($l7 + 16096) & 0xFFFFFFFF);
} while (false);
do {
$t534 = $l22;
if ($t534) { break 1; }
F635::run(($l7 + 15992) & 0xFFFFFFFF, 2, $l10);
F815::run($l1, ($l7 + 15992) & 0xFFFFFFFF, $l3, $l6);
__copy($__bloodpdfEngineM, $l0, ($l7 + 15992) & 0xFFFFFFFF, 104);
break 2;
} while (false);
do {
$t535 = ($l22 > 2);
if ($t535) { break 1; }
F511::run(($l7 + 136) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
$l14 = 9.75;
do {
$t536 = __loadI64($l7 + 136);
$t537 = ($t536 !== 1);
if ($t537) { break 1; }
$t538 = __loadI64($l7 + 144);
$t539 = F152::run(6.0, \unpack('e', \pack('q', $t538))[1]);
$l14 = $t539;
} while (false);
do {
$t540 = __loadF64($l7 + 16128);
$t541 = ($t540 != (0.0));
if ($t541) { break 1; }
$t542 = __loadF64($l7 + 16136);
$t543 = ($t542 != (0.0));
if ($t543) { break 1; }
$t544 = __loadF64($l7 + 16144);
$t545 = ($t544 != (0.0));
if ($t545) { break 1; }
$t546 = __loadF64($l7 + 16152);
$t547 = ($t546 != (0.0));
if ($t547) { break 1; }
__storeI64($l7 + 16136, 4612248968380809216);
__storeI64($l7 + 16128, 4612248968380809216);
$l34 = (int)(($l22 === 1));
__storeF64($l7 + 16152, ($l34) ? (3.0) : (3.75));
__storeF64($l7 + 16144, ($l34) ? (2.25) : (0.0));
} while (false);
$t548 = F1334::run($l8, $l3, 1238608);
$l34 = $t548;
__storeI64($l7 + 15984, 0);
__storeI64($l7 + 15976, 0);
__storeI64($l7 + 15968, 0);
do {
do {
$t549 = ($l22 !== 1);
if ($t549) { break 1; }
do {
$t550 = (($l34 & 1) === 0);
if ($t550) { break 1; }
F1364::run(($l7 + 15968) & 0xFFFFFFFF, 0.0, 0.0, $l14, $l14, 1.5, $l27);
__storeI328($l7 + 15752, 0);
__storeI328($l7 + 15352, 0);
__storeI328($l7 + 15672, 0);
__storeI328($l7 + 15832, 0);
__storeI328($l7 + 15512, 0);
__fill($__bloodpdfEngineM, ($l7 + 15872) & 0xFFFFFFFF, 0, 48);
__storeI32($l7 + 15959, 0);
__storeI64($l7 + 15952, 0);
__storeI328($l7 + 15965, 0);
__storeI64($l7 + 15944, 4607182418800017408);
__storeI64($l7 + 15936, 4607182418800017408);
__storeI64($l7 + 15928, 0);
__storeI64($l7 + 15920, 4607182418800017408);
F75::run(($l7 + 120) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
$t551 = __loadI64($l7 + 128);
$l21 = $t551;
$t552 = __loadI32($l7 + 120);
$l27 = $t552;
__storeF64($l27 + 16, $l14 * (0.5));
$l36 = $l14 * (0.2);
__storeF64($l27 + 8, $l36);
__storeI328($l27, 0);
__storeF64((($l27 + 128) & 0xFFFFFFFF), $l36);
__storeF64((($l27 + 120) & 0xFFFFFFFF), $l14 * (0.8));
__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l27 + 72) & 0xFFFFFFFF), $l14 * (0.7));
__storeF64((($l27 + 64) & 0xFFFFFFFF), $l14 * (0.4));
__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
__storeI32($l7 + 15958, (((($l26 << (16 & 31)) & 0xFFFFFFFF) | (($l26 << (8 & 31)) & 0xFFFFFFFF)) | $l26) | 4278190080);
__storeI328($l7 + 15957, 1);
__storeI64($l7 + 15880, 3);
__storeI32($l7 + 15876, 0);
__storeI3216($l7 + 15963, 0);
__storeF64($l7 + 15920, $l14 * (0.16));
__storeI64($l7 + 15888, $l21);
__storeI32($l7 + 15872, $l27);
F1365::run(($l7 + 15968) & 0xFFFFFFFF, ($l7 + 15352) & 0xFFFFFFFF);
break 3;
} while (false);
$t553 = F152::run(1.0, $l14 + (-0.3));
$l36 = $t553;
F1364::run(($l7 + 15968) & 0xFFFFFFFF, 0.15, 0.15, $l36, $l36, 1.5, 4294967295);
$t554 = F152::run(1.0, $l14 + (-0.75));
$l36 = $t554;
F2434::run(($l7 + 15968) & 0xFFFFFFFF, 0.375, 0.375, $l36, $l36, 1.5, $l32);
break 2;
} while (false);
$l36 = $l14 * (0.4846153846153846);
$l15 = $l36 + $l36;
$l35 = ($l14 - $l15) * (0.5);
F1364::run(($l7 + 15968) & 0xFFFFFFFF, $l35, $l35, $l15, $l15, $l36, 4294967295);
$l36 = $l14 * (0.46153846153846156);
$l15 = $l36 + $l36;
$l35 = ($l14 - $l15) * (0.5);
$l22 = $l34 & 1;
F2434::run(($l7 + 15968) & 0xFFFFFFFF, $l35, $l35, $l15, $l15, $l36, ($l22) ? $l27 : $l32);
$t555 = ($l22 === 0);
if ($t555) { break 1; }
$l36 = $l14 * (0.3);
$l15 = $l36 + $l36;
$l35 = ($l14 - $l15) * (0.5);
F1364::run(($l7 + 15968) & 0xFFFFFFFF, $l35, $l35, $l15, $l15, $l36, $l27);
} while (false);
F1038::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l14, ($l7 + 15968) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t556 = ($l22 + 4294967293) & 0xFFFFFFFF;
if ($t556 === 0) { break 1; } elseif ($t556 === 1) { break 2; } else { break 3; }
} while (false);
$t557 = F2431::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 24.0, 96.75);
$l14 = $t557;
$t558 = F2431::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 10.0, 12.0);
$l15 = $t558;
do {
$t559 = __loadF64($l7 + 16128);
$t560 = ($t559 != (0.0));
if ($t560) { break 1; }
$t561 = __loadF64($l7 + 16136);
$t562 = ($t561 != (0.0));
if ($t562) { break 1; }
$t563 = __loadF64($l7 + 16144);
$t564 = ($t563 != (0.0));
if ($t564) { break 1; }
$t565 = __loadF64($l7 + 16152);
$t566 = ($t565 != (0.0));
if ($t566) { break 1; }
__storeI64($l7 + 16152, 4609434218613702656);
__storeI64($l7 + 16144, 4609434218613702656);
__storeI64($l7 + 16136, 4609434218613702656);
__storeI64($l7 + 16128, 4609434218613702656);
} while (false);
F2185::run(($l7 + 200) & 0xFFFFFFFF, $l8, $l3, 1238464);
$t567 = __loadF64($l7 + 208);
$l36 = $t567;
$t568 = __loadI64($l7 + 200);
$l21 = $t568;
F2185::run(($l7 + 184) & 0xFFFFFFFF, $l8, $l3, 1238920);
$t569 = __loadF64($l7 + 192);
$l35 = $t569;
$t570 = __loadI64($l7 + 184);
$l9 = $t570;
F2185::run(($l7 + 168) & 0xFFFFFFFF, $l8, $l3, 1238944);
$t571 = __loadF64($l7 + 176);
$l5 = $t571;
$t572 = __loadI64($l7 + 168);
$l11 = $t572;
F2185::run(($l7 + 152) & 0xFFFFFFFF, $l8, $l3, 1238728);
$l4 = 0.5;
$l36 = (($l21 === 0)) ? (0.0) : $l36;
$l35 = (($l9 === 0)) ? (100.0) : $l35;
$l5 = (($l11 === 0)) ? (($l36 + $l35) * (0.5)) : $l5;
do {
$t573 = __loadI64($l7 + 152);
$t574 = ($t573 !== 1);
if ($t574) { break 1; }
$t575 = __loadF64($l7 + 160);
$l17 = $t575;
$t576 = (((int)(($l17 > (0.0)))) === 0);
if ($t576) { break 1; }
$t577 = F375::run($l36 + ((\floor(((__fdiv(($l5 - $l36), $l17)) + (0.5)))) * $l17), $l36, $l35);
$l5 = $t577;
} while (false);
do {
$t578 = (((int)(($l35 > $l36))) === 0);
if ($t578) { break 1; }
$t579 = F375::run(__fdiv(($l5 - $l36), ($l35 - $l36)), 0.0, 1.0);
$l4 = $t579;
} while (false);
$t580 = F152::run(0.0, $l14 + (-11.25));
$l35 = $t580;
__storeI64($l7 + 15344, 0);
__storeI64($l7 + 15336, 0);
__storeI64($l7 + 15328, 0);
__storeI64($l7 + 15320, 4618441417868443648);
$t581 = F152::run(2.0, $l14 + (-1.5));
$l5 = $t581;
__storeF64($l7 + 15312, $l5);
$l36 = ($l15 + (-6.0)) * (0.5);
__storeF64($l7 + 15304, $l36);
__storeI64($l7 + 15296, 4604930618986332160);
F1364::run(($l7 + 15328) & 0xFFFFFFFF, 0.75, $l36, $l5, 6.0, 3.0, 4293914607);
$l35 = ($l4 * $l35) + (0.375);
$t582 = F152::run(0.0, ($l35 + (5.625)) + (-0.75));
F2381::run(($l7 + 15328) & 0xFFFFFFFF, ($l7 + 15296) & 0xFFFFFFFF, 3.0, $t582, $l23);
__storeI328($l7 + 15080, 0);
__storeI328($l7 + 14680, 0);
__storeI328($l7 + 15000, 0);
__storeI328($l7 + 15160, 0);
__storeI328($l7 + 14840, 0);
$l27 = ($l7 + 15200) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l27, 0, 48);
__storeI32($l7 + 15287, 0);
__storeI64($l7 + 15280, 0);
__storeI3216($l7 + 15291, 0);
__storeI64($l7 + 15248, 4607182418800017408);
__storeI328($l7 + 15293, 0);
__storeI64($l7 + 15272, 4607182418800017408);
__storeI64($l7 + 15264, 4607182418800017408);
__storeI64($l7 + 15256, 0);
$t583 = F152::run(2.0, $l14 + (-2.25));
$t584 = F152::run(1.0, 5.25);
F1733::run($l27, 1.125, $l36 + (0.375), $t583, $t584);
__storeI32($l7 + 15286, 2155247222);
__storeI328($l7 + 15285, 1);
__storeI64($l7 + 15248, 4604930618986332160);
F1365::run(($l7 + 15328) & 0xFFFFFFFF, ($l7 + 14680) & 0xFFFFFFFF);
F1364::run(($l7 + 15328) & 0xFFFFFFFF, $l35, ($l15 + (-11.25)) * (0.5), 11.25, 11.25, 5.625, $l23);
F1038::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l15, ($l7 + 15328) & 0xFFFFFFFF, $l6);
break 7;
} while (false);
$t585 = F2431::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 14.0, 37.5);
$l14 = $t585;
$t586 = F2431::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, 20.25);
$l36 = $t586;
F673::run(($l7 + 14624) & 0xFFFFFFFF, $l8, $l3, 1238944);
$l23 = 4278190080;
do {
$t587 = __loadI328U($l7 + 14624);
$t588 = ($t587 === 0);
if ($t588) { break 1; }
$t589 = __loadI64($l7 + 14648);
__storeI64($l7 + 14672, $t589);
$t590 = __loadI64($l7 + 14640);
__storeI64($l7 + 14664, $t590);
$t591 = __loadI64($l7 + 14632);
__storeI64($l7 + 14656, $t591);
$t592 = F2400::run(($l7 + 14656) & 0xFFFFFFFF);
$l21 = $t592;
do {
$t593 = __loadI64($l7 + 14672);
$t594 = ($t593 < 1);
if ($t594) { break 1; }
F64::run(($l7 + 14656) & 0xFFFFFFFF);
} while (false);
$t595 = (($l21 & 255) === 0);
if ($t595) { break 1; }
$l27 = (($l21 & 0xFFFFFFFF)) >> (8 & 31);
$l23 = ((((((__shru64($l21, 8)) & 0xFFFFFFFF)) & 4278190080) | ($l27 & 16711680)) | ($l27 & 65280)) | ($l27 & 255);
} while (false);
$l8 = ($l7 + 1736) & 0xFFFFFFFF;
$l27 = 239;
$l26 = 239;
$l34 = 239;
$l22 = 255;
do {
$t596 = __loadI328U((($l12 + 3027) & 0xFFFFFFFF));
$t597 = ($t596 === 0);
if ($t597) { break 1; }
$t598 = __loadI32($l12 + 3024);
$l27 = $t598;
$l22 = $l27 >> (24 & 31);
$l34 = $l27 >> (16 & 31);
$l26 = $l27 >> (8 & 31);
} while (false);
F500::run(($l7 + 11496) & 0xFFFFFFFF, $l1, $l10);
__storeI64($l7 + 12312, 0);
__storeI64($l7 + 12304, 0);
__storeI64($l7 + 14192, 0);
__storeI64($l7 + 14199, 0);
__storeI64($l7 + 14208, 0);
__storeI64($l7 + 14215, 0);
__storeI64($l7 + 14224, 0);
__storeI64($l7 + 14231, 0);
__storeI64($l7 + 14240, 0);
__storeI64($l7 + 14247, 0);
__storeI64($l7 + 12296, -4647714812233515008);
__storeI64($l7 + 12288, -4647714812233515008);
$l34 = $l34 & 255;
$l26 = $l26 & 255;
$l27 = $l27 & 255;
__storeI32($l7 + 14520, (((($l22 << (24 & 31)) & 0xFFFFFFFF) | (($l34 << (16 & 31)) & 0xFFFFFFFF)) | (($l26 << (8 & 31)) & 0xFFFFFFFF)) | $l27);
$l27 = ((((int)(($l27 === 239))) & ((int)(($l26 === 239)))) & ((int)(($l34 === 239)))) & ((int)((($l22 & 255) === 255)));
$l15 = ($l27) ? (1.5) : (0.0);
__storeF64($l7 + 12280, $l15);
__storeF64($l7 + 12272, $l15);
__storeF64($l7 + 12264, $l15);
__storeF64($l7 + 12256, $l15);
$t599 = F139::run($l1, ($l7 + 11496) & 0xFFFFFFFF);
$l22 = $t599;
__storeI64($l7 + 11488, 0);
__storeI64($l7 + 11480, 0);
__storeI64($l7 + 11472, 0);
F2434::run(($l7 + 11472) & 0xFFFFFFFF, 0.375, 0.375, $l14 + (-0.75), $l36 + (-0.75), $l15, ($l27) ? $l25 : 4278190080);
$t600 = F152::run(1.0, $l14 + (-7.5));
$t601 = F152::run(1.0, $l36 + (-9.0));
F1364::run(($l7 + 11472) & 0xFFFFFFFF, 3.75, 4.5, $t600, $t601, 0.0, $l23);
$t602 = F152::run(1.0, $l14 + (-8.25));
$t603 = F152::run(1.0, $l36 + (-9.75));
F2434::run(($l7 + 11472) & 0xFFFFFFFF, 4.125, 4.875, $t602, $t603, 0.0, 4286019447);
__fill($__bloodpdfEngineM, $l8, 0, 64);
$t604 = __loadI64($l7 + 16152);
__storeI64($l7 + 1728, $t604);
$t605 = __loadI64($l7 + 16144);
__storeI64($l7 + 1720, $t605);
$t606 = __loadI64($l7 + 16136);
__storeI64($l7 + 1712, $t606);
$t607 = __loadI64($l7 + 16128);
__storeI64($l7 + 1704, $t607);
$t608 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l7 + 1704) & 0xFFFFFFFF);
$l27 = $t608;
__storeI64($l7 + 1680, 0);
__storeI64($l7 + 1672, 0);
__storeF64($l7 + 1696, $l36);
__storeF64($l7 + 1688, $l14);
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, 0);
__storeI64($l7 + 520, 0);
F145::run(($l7 + 11368) & 0xFFFFFFFF, 13, ($l7 + 1672) & 0xFFFFFFFF, $l22, $l27, 0, 0, ($l7 + 520) & 0xFFFFFFFF);
$t609 = F147::run(($l7 + 11368) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l21 = $t609;
$t610 = __loadI64($l1 + 3088);
$l9 = $t610;
$t611 = !__ltu64($l21, $l9);
if ($t611) { break 2; }
$t612 = __loadI32($l1 + 3080);
$l27 = $t612;
do {
$t613 = __loadI64($l1 + 3096);
$t614 = ($t613 !== 0);
if ($t614) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$t615 = __loadI32($l7 + 520);
$l27 = $t615;
$t616 = __loadI64($l7 + 528);
$l9 = $t616;
$t617 = __loadI64($l7 + 536);
__storeI64($l1 + 3096, $t617);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t618 = __loadI32($l22);
$l26 = ($l27 + 248) & 0xFFFFFFFF;
$t619 = __loadI64($l26);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t620 = __loadI64($l27);
F352::run($t618, $t619, $t620);
$t621 = __loadI64($l7 + 11488);
__storeI64($l27, $t621);
$t622 = __loadI64($l7 + 11480);
__storeI64($l26, $t622);
$t623 = __loadI64($l7 + 11472);
__storeI64($l22, $t623);
F815::run($l1, ($l7 + 11368) & 0xFFFFFFFF, $l3, $l6);
__copy($__bloodpdfEngineM, $l0, ($l7 + 11368) & 0xFFFFFFFF, 104);
break 6;
} while (false);
do {
$t624 = ((($l22 + 4294967291) & 0xFFFFFFFF) > 2);
if ($t624) { break 1; }
F673::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1238944);
do {
do {
do {
do {
$t625 = __loadI328U($l7 + 520);
$t626 = $t625;
if ($t626) { break 1; }
$l21 = 0;
$l9 = 6;
$l26 = 0;
$l27 = 1051566;
$t627 = ($l22 + 4294967290) & 0xFFFFFFFF;
if ($t627 === 0) { break 4; } elseif ($t627 === 1) { break 2; } else { break 3; }
} while (false);
$t628 = __loadI64($l7 + 536);
$l9 = $t628;
$t629 = __loadI32($l7 + 532);
$l26 = $t629;
$t630 = __loadI32($l7 + 528);
$l27 = $t630;
$t631 = __loadI64($l7 + 544);
$l21 = $t631;
break 3;
} while (false);
$l9 = 5;
$l27 = 1051982;
break 2;
} while (false);
$l9 = 0;
$l27 = 1097345;
$l21 = 0;
} while (false);
__storeI32($l7 + 11348, $l26);
__storeI32($l7 + 11344, $l27);
__storeI64($l7 + 11360, $l21);
__storeI64($l7 + 11352, $l9);
$l14 = 0.0;
do {
$l27 = (int)((((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $l9) === 0));
$t632 = $l27;
if ($t632) { break 1; }
$t633 = __loadF64($l12 + 2824);
$t634 = __loadI328U($l12 + 3102);
$t635 = __loadI328U($l12 + 3103);
$t636 = F1113::run($l2, $l13, ($l7 + 11344) & 0xFFFFFFFF, $l15, $t633, $t634, $t635);
$l14 = $t636;
} while (false);
$t637 = __loadF64($l7 + 16216);
$l36 = $t637;
$l35 = (($l36 > (0.0))) ? $l36 : (4.5);
__storeF64($l7 + 11336, $l35);
$t638 = __loadF64($l7 + 16192);
$l36 = $t638;
$l17 = (($l36 > (0.0))) ? $l36 : (0.75);
__storeF64($l7 + 11312, $l17);
$t639 = __loadF64($l7 + 16208);
$l36 = $t639;
$l37 = (($l36 > (0.0))) ? $l36 : (0.75);
__storeF64($l7 + 11328, $l37);
$t640 = __loadF64($l7 + 16200);
$l36 = $t640;
$l36 = (($l36 > (0.0))) ? $l36 : (4.5);
__storeF64($l7 + 11320, $l36);
$t641 = __loadF64($l7 + 16184);
$t642 = __loadF64($l7 + 16168);
$t643 = F2431::run(($l12 + 1448) & 0xFFFFFFFF, $l4, ($l27) ? (12.0) : (16.0), (\ceil((((((($l14 + $l35) + $l36) + $t641) + $t642) * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$l36 = $t643;
$t644 = __loadF64($l7 + 16160);
$t645 = __loadF64($l7 + 16176);
$t646 = F2431::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, ((($l33 + $l17) + $l37) + $t644) + $t645);
$l4 = $t646;
__storeI32($l7 + 1668, 4293914607);
$t647 = F104::run(($l12 + 3024) & 0xFFFFFFFF, ($l7 + 1668) & 0xFFFFFFFF);
$t648 = (($t647 & 1) === 0);
if ($t648) { break 3; }
$t649 = __loadI328U($l12 + 2708);
$t650 = ($t649 !== 9);
if ($t650) { break 3; }
__storeI32($l7 + 1664, 4278190080);
$t651 = F104::run(($l12 + 2704) & 0xFFFFFFFF, ($l7 + 1664) & 0xFFFFFFFF);
$t652 = (($t651 & 1) === 0);
if ($t652) { break 3; }
F500::run(($l7 + 8184) & 0xFFFFFFFF, $l1, $l10);
__storeI328($l7 + 10942, 0);
__storeI3216($l7 + 10940, 2);
__storeI32($l7 + 10936, $l25);
__storeI64($l7 + 10928, 4604930618986332160);
__storeI328($l7 + 10926, 0);
__storeI3216($l7 + 10924, 2);
__storeI32($l7 + 10920, $l25);
__storeI64($l7 + 10912, 4604930618986332160);
__storeI328($l7 + 10910, 0);
__storeI3216($l7 + 10908, 2);
__storeI32($l7 + 10904, $l25);
__storeI64($l7 + 10896, 4604930618986332160);
__storeI328($l7 + 10894, 0);
__storeI3216($l7 + 10892, 2);
__storeI32($l7 + 10888, $l25);
__storeI64($l7 + 10880, 4604930618986332160);
do {
$t653 = F1387::run(($l7 + 8944) & 0xFFFFFFFF);
$t654 = (($t653 & 1) === 0);
if ($t654) { break 1; }
__storeI64($l7 + 9000, 0);
__storeI64($l7 + 8992, 0);
__storeI64($l7 + 8984, -4647714812233515008);
__storeI64($l7 + 8976, -4647714812233515008);
__storeI64($l7 + 8968, 4609434218613702656);
__storeI64($l7 + 8960, 4609434218613702656);
__storeI64($l7 + 8952, 4609434218613702656);
__storeI64($l7 + 8944, 4609434218613702656);
} while (false);
$t655 = __loadF64($l7 + 11008);
$l5 = $t655;
$t656 = F139::run($l1, ($l7 + 8184) & 0xFFFFFFFF);
$l22 = $t656;
break 5;
} while (false);
F673::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1238944);
do {
do {
$t657 = __loadI328U($l7 + 520);
$t658 = ($t657 === 1);
if ($t658) { break 1; }
$l9 = 0;
$l27 = 0;
$l26 = 1097345;
$l21 = 0;
break 2;
} while (false);
$t659 = __loadI64($l7 + 544);
$l21 = $t659;
$t660 = __loadI64($l7 + 536);
$l9 = $t660;
$t661 = __loadI32($l7 + 532);
$l27 = $t661;
$t662 = __loadI32($l7 + 528);
$l26 = $t662;
} while (false);
__storeI64($l7 + 8160, $l21);
__storeI64($l7 + 8152, $l9);
__storeI32($l7 + 8148, $l27);
__storeI32($l7 + 8144, $l26);
F673::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1238704);
do {
do {
$t663 = __loadI328U($l7 + 520);
$t664 = $t663;
if ($t664) { break 1; }
__storeI64($l7 + 8124, 0);
__storeI32($l7 + 8120, 1097345);
__storeI64($l7 + 8132, 0);
__storeI32($l7 + 8140, 0);
break 2;
} while (false);
$t665 = __loadI64($l7 + 544);
__storeI64($l7 + 8136, $t665);
$t666 = __loadI64($l7 + 536);
__storeI64($l7 + 8128, $t666);
$t667 = __loadI64($l7 + 528);
__storeI64($l7 + 8120, $t667);
} while (false);
do {
do {
do {
$t668 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $l9) !== 0);
if ($t668) { break 1; }
$t669 = __loadI64($l7 + 8136);
$l9 = $t669;
$t670 = __loadI64($l7 + 8128);
$l31 = ((((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t670) === 0)) ? $l31 : 4285887861;
$l27 = ($l7 + 8120) & 0xFFFFFFFF;
$t671 = ($l21 < 1);
if ($t671) { break 3; }
$l22 = ($l7 + 8144) & 0xFFFFFFFF;
break 2;
} while (false);
$t672 = __loadI64($l7 + 8136);
$l9 = $t672;
do {
$t673 = ($l22 !== 8);
if ($t673) { break 1; }
do {
$t674 = ($l9 < 1);
if ($t674) { break 1; }
F64::run(($l7 + 8120) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 8100, 0);
__storeI32($l7 + 8096, 1097345);
__storeI64($l7 + 8108, 0);
__storeI32($l7 + 8116, 0);
F950::run(($l7 + 8072) & 0xFFFFFFFF, ($l7 + 8144) & 0xFFFFFFFF);
do {
$t675 = ($l21 < 1);
if ($t675) { break 1; }
F64::run(($l7 + 8144) & 0xFFFFFFFF);
} while (false);
$t676 = __loadI64($l7 + 8080);
$l21 = $t676;
do {
$t677 = __loadI64($l7 + 8088);
$t678 = ($t677 === 0);
if ($t678) { break 1; }
$t679 = __loadI6432U($l7 + 8072);
F85::run($t679);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t680 = (((int)(($l21 === 0))) === 0);
if ($t680) { break 1; }
$l27 = ($l7 + 8096) & 0xFFFFFFFF;
break 5;
} while (false);
F188::run(($l7 + 8096) & 0xFFFFFFFF, 1048963, 3, 1139211297);
$l21 = __add64($l21, -1);
continue 1;
}
} while (false);
$l27 = ($l7 + 8144) & 0xFFFFFFFF;
$t681 = ($l9 < 1);
if ($t681) { break 2; }
$l22 = ($l7 + 8120) & 0xFFFFFFFF;
} while (false);
F64::run($l22);
} while (false);
$t682 = __loadI64($l27);
$l11 = $t682;
$t683 = __loadI64($l27 + 8);
$l9 = $t683;
$t684 = __loadI64($l27 + 16);
$l21 = $t684;
__storeI64($l7 + 8064, $l21);
__storeI64($l7 + 8056, $l9);
__storeI64($l7 + 8048, $l11);
$t685 = __loadF64($l7 + 16192);
$l14 = $t685;
$t686 = __loadF64($l7 + 16208);
$l36 = $t686;
$t687 = __loadF64($l7 + 16200);
$l35 = $t687;
$t688 = __loadF64($l7 + 16216);
$l17 = $t688;
$t689 = F1335::run($l8, $l3, 1244064, 20);
$l27 = $t689;
$t690 = __loadF64($l12 + 2824);
$t691 = __loadI328U($l12 + 3102);
$t692 = __loadI328U($l12 + 3103);
$t693 = F1113::run($l2, $l13, 1243896, $l15, $t690, $t691, $t692);
$l37 = $t693;
$t694 = __loadF64($l7 + 16168);
$t695 = __loadF64($l7 + 16184);
$l39 = (($l35 > (0.0))) ? $l35 : (1.5);
$l17 = (($l17 > (0.0))) ? $l17 : (1.5);
$l35 = $l37 * (1.3333333333333333);
$l37 = $l15 * (1.3333333333333333);
$l35 = \floor((((($l35 > (1.0))) ? $l35 : ($l37 * (0.525))) + (0.5)));
$t696 = F152::run(0.0, (\floor((($l37 * (1.05)) + (0.5)))) - $l35);
$t697 = F157::run($t694 + ($t695 + ($l39 + ($l17 + ((($l35 * ((float)$l27)) + $t696) * (0.75))))), $l4);
$t698 = F2431::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 16.0, $t697);
$l35 = $t698;
$l4 = (($l14 > (0.0))) ? $l14 : (0.75);
$l36 = (($l36 > (0.0))) ? $l36 : (0.75);
$t699 = __loadF64($l7 + 16160);
$t700 = __loadF64($l7 + 16176);
$t701 = F2431::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, ((($l33 + $l4) + $l36) + $t699) + $t700);
$l14 = $t701;
__storeI32($l7 + 1660, 4294967295);
do {
do {
$t702 = F104::run(($l12 + 3024) & 0xFFFFFFFF, ($l7 + 1660) & 0xFFFFFFFF);
$t703 = (($t702 & 1) === 0);
if ($t703) { break 1; }
$t704 = __loadI328U($l12 + 2708);
$t705 = ((int)(($t704 !== 8))) | $l20;
if ($t705) { break 1; }
$l27 = 1;
F2433::run(($l7 + 8032) & 0xFFFFFFFF, $l1, $l10, 1);
break 2;
} while (false);
F1903::run(($l7 + 8032) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l25, 0.0, 1);
$l27 = 0;
} while (false);
__storeI32($l7 + 8028, $l31);
$t706 = __loadI32($l7 + 8032);
$l22 = $t706;
do {
do {
do {
$t707 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $l9) === 0);
if ($t707) { break 1; }
$l26 = 1;
$t708 = __loadF64($l7 + 16184);
$t709 = __loadF64($l7 + 16160);
$t710 = __loadF64($l7 + 8040);
$t711 = F127::run($l2, ($l1 + 1752) & 0xFFFFFFFF, $l13, ($l7 + 8048) & 0xFFFFFFFF, $l15, ($l7 + 8028) & 0xFFFFFFFF, $l17 + $t708, $l16 + ($t709 + $l4), $t710, 0.0, 1, $l19, $l18, 0);
$l34 = $t711;
$t712 = ($l21 >= 1);
if ($t712) { break 2; }
break 3;
} while (false);
$l26 = 0;
$l34 = 0;
$t713 = ($l21 < 1);
if ($t713) { break 2; }
} while (false);
F64::run(($l7 + 8048) & 0xFFFFFFFF);
} while (false);
do {
do {
$t714 = ($l27 === 0);
if ($t714) { break 1; }
__storeI64($l7 + 7960, 0);
__storeI64($l7 + 7968, 0);
__storeI64($l7 + 7976, 0);
__storeI64($l7 + 7984, 0);
$t715 = __loadF64($l7 + 16184);
__storeF64($l7 + 8016, $l17 + $t715);
$t716 = __loadF64($l7 + 16176);
__storeF64($l7 + 8008, $l36 + $t716);
$t717 = __loadF64($l7 + 16168);
__storeF64($l7 + 8000, $l39 + $t717);
$t718 = __loadF64($l7 + 16160);
__storeF64($l7 + 7992, $l4 + $t718);
break 2;
} while (false);
__storeF64($l7 + 8016, $l17);
__storeF64($l7 + 8008, $l36);
__storeF64($l7 + 8000, $l39);
__storeF64($l7 + 7992, $l4);
$t719 = __loadI64($l7 + 16160);
__storeI64($l7 + 7960, $t719);
$t720 = __loadI64($l7 + 16168);
__storeI64($l7 + 7968, $t720);
$t721 = __loadI64($l7 + 16176);
__storeI64($l7 + 7976, $t721);
$t722 = __loadI64($l7 + 16184);
__storeI64($l7 + 7984, $t722);
} while (false);
F2435::run(($l7 + 7856) & 0xFFFFFFFF, $l1, $l3, $l22, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 7992) & 0xFFFFFFFF, ($l7 + 7960) & 0xFFFFFFFF, $l35, $l14, $l34, $l26, $l6);
do {
$t723 = ($l27 === 0);
if ($t723) { break 1; }
__storeI64($l7 + 1632, 0);
__storeI64($l7 + 1624, 0);
__storeF64($l7 + 1648, $l14);
__storeF64($l7 + 1640, $l35);
$l27 = ($l1 + 3080) & 0xFFFFFFFF;
F146::run(($l7 + 7856) & 0xFFFFFFFF, ($l7 + 1624) & 0xFFFFFFFF, ($l1 + 2000) & 0xFFFFFFFF, $l27);
__storeI64($l7 + 7848, 0);
__storeI64($l7 + 7840, 0);
__storeI64($l7 + 7832, 0);
F2198::run(($l7 + 7832) & 0xFFFFFFFF, $l35, $l14, 0.001, 3212211830);
$t724 = F147::run(($l7 + 7856) & 0xFFFFFFFF, $l27);
$l21 = $t724;
$t725 = __loadI64($l1 + 3088);
$l9 = $t725;
$t726 = !__ltu64($l21, $l9);
if ($t726) { break 4; }
$t727 = __loadI32($l1 + 3080);
$l27 = $t727;
do {
$t728 = __loadI64($l1 + 3096);
$t729 = ($t728 !== 0);
if ($t729) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
$t730 = __loadI32($l7 + 520);
$l27 = $t730;
$t731 = __loadI64($l7 + 528);
$l9 = $t731;
$t732 = __loadI64($l7 + 536);
__storeI64($l1 + 3096, $t732);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
$t733 = __loadI32($l22);
$l1 = ($l27 + 248) & 0xFFFFFFFF;
$t734 = __loadI64($l1);
$l27 = ($l27 + 256) & 0xFFFFFFFF;
$t735 = __loadI64($l27);
F352::run($t733, $t734, $t735);
$t736 = __loadI64($l7 + 7848);
__storeI64($l27, $t736);
$t737 = __loadI64($l7 + 7840);
__storeI64($l1, $t737);
$t738 = __loadI64($l7 + 7832);
__storeI64($l22, $t738);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l7 + 7856) & 0xFFFFFFFF, 104);
break 5;
} while (false);
F48::run(569605648, 997);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1903::run(($l7 + 8168) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4293914607, $l25, 0.0, 0);
$t739 = __loadF64($l7 + 8176);
$l5 = $t739;
$t740 = __loadI32($l7 + 8168);
$l22 = $t740;
break 2;
} while (false);
F48::run(569605648, 1604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t741 = $l27;
if ($t741) { break 1; }
do {
do {
$t742 = ($l13 < 14);
if ($t742) { break 1; }
$t743 = __loadI64($l2 + 32);
$t744 = !__ltu64(((($l13 + 4294967282) & 0xFFFFFFFF)), $t743);
if ($t744) { break 1; }
$t745 = F1260::run(0.0, $l36, $l14, 1);
$l14 = $t745;
break 2;
} while (false);
$l14 = (($l36 > $l14)) ? ((($l36 - $l14) * (0.5)) + (0.0)) : (0.0);
} while (false);
$l27 = 1;
$t746 = F152::run($l35, $l14);
$t747 = __loadF64($l7 + 16160);
$t748 = F127::run($l2, ($l1 + 1752) & 0xFFFFFFFF, $l13, ($l7 + 11344) & 0xFFFFFFFF, $l15, ($l7 + 16124) & 0xFFFFFFFF, $t746, $l16 + ($t747 + $l17), $l5, 0.0, 1, $l19, $l18, 0);
$l26 = $t748;
$t749 = ($l21 < 1);
if ($t749) { break 3; }
break 2;
} while (false);
$l27 = 0;
$l26 = 0;
$t750 = ($l21 < 1);
if ($t750) { break 2; }
} while (false);
F64::run(($l7 + 11344) & 0xFFFFFFFF);
} while (false);
F2435::run($l0, $l1, $l3, $l22, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 11312) & 0xFFFFFFFF, ($l7 + 16160) & 0xFFFFFFFF, $l36, $l4, $l26, $l27, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 16320) & 0xFFFFFFFF;
}
}
