<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1307 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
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
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0.0;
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
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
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
$l96 = 0.0;
$l97 = 0;
$l98 = 0.0;
$l99 = 0;
$l100 = 0.0;
$l101 = 0.0;
$l102 = 0.0;
$l103 = 0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0.0;
$l113 = 0.0;
$l114 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 19008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
__fill($__bloodpdfEngineM, ($l11 + 18592) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l11 + 18488) & 0xFFFFFFFF, 0, 56);
__storeI64($l11 + 9264, 0);
__storeI64($l11 + 9256, 0);
__storeI64($l11 + 9248, 0);
__storeI64($l11 + 9240, 0);
do {
$t0 = __loadI64($l1 + 1344);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1336);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t3;
} while (false);
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$l13 = $l12;
$t5 = !__ltu64($l13, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l14 = ($t6 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
F148::run(($l11 + 18736) & 0xFFFFFFFF, $l14, $l4);
F149::run(($l11 + 18704) & 0xFFFFFFFF, $l14);
F150::run(($l11 + 18672) & 0xFFFFFFFF, $l14, $l4);
$t7 = __loadF64($l11 + 18720);
$l15 = $t7;
$t8 = __loadF64($l11 + 18704);
$l16 = $t8;
$t9 = __loadF64($l11 + 18752);
$l17 = $t9;
$t10 = __loadF64($l11 + 18736);
$l18 = $t10;
$l19 = ($l1 + 1360) & 0xFFFFFFFF;
F938::run(($l11 + 1488) & 0xFFFFFFFF, $l19, $l3, $l6);
$t11 = __loadI64($l11 + 1504);
__storeI64($l11 + 18664, $t11);
$t12 = __loadI64($l11 + 1496);
__storeI64($l11 + 18656, $t12);
$t13 = __loadI64($l11 + 1488);
__storeI64($l11 + 18648, $t13);
F1696::run(($l11 + 1472) & 0xFFFFFFFF, $l1, $l2, $l3, $l14, ($l11 + 18736) & 0xFFFFFFFF, ($l11 + 18704) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l11 + 18672) & 0xFFFFFFFF);
$l20 = $l15 + ($l16 + ($l18 + $l17));
$l21 = 1;
$t14 = __loadF64($l11 + 1480);
$l22 = $t14;
$t15 = __loadF64($l11 + 1472);
$l8 = $t15;
do {
do {
$t16 = (($l9 & 255) !== 1);
if ($t16) { break 1; }
$l23 = 0.0;
$l24 = 0;
$l4 = $l10 - $l20;
$t17 = ($l4 < (0.0));
if ($t17) { break 4; }
$t18 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807));
if ($t18) { break 4; }
$l23 = (($l4 > (0.0))) ? $l4 : (0.0);
$l21 = 1;
break 2;
} while (false);
F197::run(($l11 + 1456) & 0xFFFFFFFF, ($l14 + 1344) & 0xFFFFFFFF, $l5);
do {
$t19 = __loadI64($l11 + 1456);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$l21 = 1;
$l24 = 0;
$t21 = __loadI328U((($l14 + 2853) & 0xFFFFFFFF));
$t22 = __loadI64($l11 + 1464);
$t23 = F1056::run($t21, \unpack('e', \pack('q', $t22))[1], $l18, $l17, $l16, $l15);
$t24 = F1103::run($l14, $t23, $l5, $l18, $l17, $l16, $l15);
$l23 = $t24;
break 2;
} while (false);
$t25 = __loadF64($l11 + 18744);
$t26 = __loadF64($l11 + 18760);
$t27 = __loadF64($l11 + 18712);
$t28 = __loadF64($l11 + 18728);
F1212::run(($l11 + 1440) & 0xFFFFFFFF, $l14, $l8, $t25, $t26, $t27, $t28);
do {
$t29 = __loadI64($l11 + 1440);
$t30 = ($t29 === 1);
if ($t30) { break 1; }
$l18 = 0.0;
$l21 = 0;
$l24 = 1;
$l23 = -1.0;
break 5;
} while (false);
$l21 = 1;
$l24 = 0;
$t31 = __loadI328U((($l14 + 2853) & 0xFFFFFFFF));
$t32 = __loadI64($l11 + 1448);
$t33 = F1056::run($t31, \unpack('e', \pack('q', $t32))[1], $l18, $l17, $l16, $l15);
$t34 = F1103::run($l14, $t33, $l5, $l18, $l17, $l16, $l15);
$l23 = $t34;
} while (false);
$l18 = $l23;
break 3;
} while (false);
F41::run(865874381, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 0.0;
} while (false);
$t35 = __loadF64($l14 + 2704);
$t36 = __loadF64($l14 + 2720);
$l25 = $t35 + ($l8 * (__fdiv($t36, (100.0))));
do {
do {
$t37 = $l24;
if ($t37) { break 1; }
$t38 = __loadF64($l14 + 2696);
$t39 = __loadF64($l14 + 2712);
$l26 = $t38 + ($l18 * (__fdiv($t39, (100.0))));
break 2;
} while (false);
$t40 = __loadF64($l14 + 2696);
$l26 = $t40;
} while (false);
$t41 = __loadI328U($l14 + 2917);
$l27 = $t41;
$t42 = __loadI328U($l14 + 2907);
$l28 = $t42;
$t43 = __loadI328U($l14 + 2904);
$l29 = $t43;
$t44 = __loadI328U($l14 + 2889);
$l30 = $t44;
$t45 = __loadI328U($l14 + 2905);
$l31 = $t45;
$t46 = __loadI328U($l14 + 2888);
$l32 = $t46;
$t47 = F269::run($l14);
$l33 = $t47;
$t48 = __loadI32($l14 + 1944);
$t49 = __loadI64($l14 + 1952);
$l34 = $t49;
F935::run(($l11 + 18592) & 0xFFFFFFFF, (($l34 === 0)) ? 437376 : $t48, $l34, 1, $l8, $l25);
$t50 = __loadI64($l11 + 18608);
__storeI64($l11 + 18584, $t50);
$t51 = __loadI64($l11 + 18600);
__storeI64($l11 + 18576, $t51);
$t52 = __loadI64($l11 + 18592);
__storeI64($l11 + 18568, $t52);
__storeI64($l11 + 18592, 0);
__storeI64($l11 + 18600, 0);
__storeI64($l11 + 18608, 0);
$t53 = __loadI64($l11 + 18616);
$l34 = $t53;
__storeI64($l11 + 18616, 0);
__storeI64($l11 + 18544, $l34);
$t54 = __loadI64($l11 + 18624);
$l34 = $t54;
__storeI64($l11 + 18624, 0);
__storeI64($l11 + 18552, $l34);
$t55 = __loadI64($l11 + 18632);
$l34 = $t55;
__storeI64($l11 + 18632, 0);
__storeI64($l11 + 18560, $l34);
$t56 = __loadI328U($l11 + 18640);
$l35 = $t56;
$t57 = __loadI32($l14 + 1968);
$t58 = __loadI64($l14 + 1976);
$l34 = $t58;
F935::run(($l11 + 18488) & 0xFFFFFFFF, (($l34 === 0)) ? 437376 : $t57, $l34, $l21, $l18, $l26);
$t59 = __loadI32($l11 + 18488);
$l36 = $t59;
__storeI64($l11 + 18488, 0);
$t60 = __loadI64($l11 + 18496);
$l37 = $t60;
__storeI64($l11 + 18496, 0);
$t61 = __loadI64($l11 + 18504);
$l38 = $t61;
__storeI64($l11 + 18504, 0);
$t62 = __loadI32($l11 + 18512);
$l39 = $t62;
__storeI64($l11 + 18512, 0);
$t63 = __loadI64($l11 + 18520);
$l40 = $t63;
__storeI64($l11 + 18520, 0);
$t64 = __loadI64($l11 + 18528);
$l41 = $t64;
__storeI64($l11 + 18528, 0);
$t65 = __loadI64($l14 + 1992);
__storeI64($l11 + 18464, $t65);
$t66 = __loadI64($l14 + 2000);
__storeI64($l11 + 18472, $t66);
$t67 = __loadI64($l14 + 2008);
__storeI64($l11 + 18480, $t67);
$t68 = __loadI328U($l11 + 18536);
$l42 = $t68;
F1778::run(($l11 + 18464) & 0xFFFFFFFF);
$t69 = __loadI64($l14 + 2032);
__storeI64($l11 + 18456, $t69);
$t70 = __loadI64($l14 + 2024);
__storeI64($l11 + 18448, $t70);
$t71 = __loadI64($l14 + 2016);
__storeI64($l11 + 18440, $t71);
F1778::run(($l11 + 18440) & 0xFFFFFFFF);
$t72 = __loadI64($l14 + 2152);
__storeI64($l11 + 18432, $t72);
$t73 = __loadI64($l14 + 2144);
__storeI64($l11 + 18424, $t73);
$t74 = __loadI64($l14 + 2136);
__storeI64($l11 + 18416, $t74);
F1779::run(($l11 + 18416) & 0xFFFFFFFF);
$t75 = __loadI64($l14 + 2128);
__storeI64($l11 + 18408, $t75);
$t76 = __loadI64($l14 + 2120);
__storeI64($l11 + 18400, $t76);
$t77 = __loadI64($l14 + 2112);
__storeI64($l11 + 18392, $t77);
F1779::run(($l11 + 18392) & 0xFFFFFFFF);
$l43 = 0;
do {
$t78 = __loadI64($l11 + 18576);
$l44 = $t78;
$t79 = ($l44 !== 0);
if ($t79) { break 1; }
$l45 = 0;
do {
do {
$t80 = __loadI64((($l14 + 2072) & 0xFFFFFFFF));
$t81 = (((int)(($t80 === 0))) === 0);
if ($t81) { break 1; }
$l7 = 1;
break 2;
} while (false);
$l7 = 1;
$t82 = __loadI32($l14 + 2064);
$t83 = __loadI64((($t82 + 8) & 0xFFFFFFFF));
$l44 = $t83;
$l43 = (int)(($l44 === 0));
$t84 = $l43;
if ($t84) { break 1; }
$t85 = __loadI64($l11 + 18552);
$l46 = $t85;
$l9 = ($l46 & 0xFFFFFFFF);
$t86 = __loadI64($l11 + 18560);
$l47 = $t86;
$t87 = __loadI64($l11 + 18584);
$l48 = $t87;
$l7 = 0;
$l34 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l45 = __add64($l46, $l34);
$t88 = ($l44 === $l34);
if ($t88) { break 2; }
$t89 = __loadI32($l11 + 18568);
$l6 = $t89;
do {
$t90 = __ltu64($l34, $l48);
if ($t90) { break 1; }
F180::run(($l11 + 1424) & 0xFFFFFFFF, $l6, $l34, $l48, 64, 1731748763);
__storeI64($l11 + 18568, 0);
$t91 = __loadI32($l11 + 1424);
$l6 = $t91;
__storeI32($l11 + 18568, $l6);
$t92 = __loadI64($l11 + 1432);
$l48 = $t92;
} while (false);
__fill($__bloodpdfEngineM, ($l6 + $l7) & 0xFFFFFFFF, 0, 57);
$t93 = __loadI32($l11 + 18544);
$l6 = $t93;
do {
$t94 = __ltu64($l45, $l47);
if ($t94) { break 1; }
F68::run(($l11 + 1408) & 0xFFFFFFFF, $l6, $l45, $l47, 1, 1731748763);
__storeI64($l11 + 18544, 0);
$t95 = __loadI32($l11 + 1408);
$l6 = $t95;
__storeI32($l11 + 18544, $l6);
$t96 = __loadI64($l11 + 1416);
$l47 = $t96;
} while (false);
__storeI328((($l6 + $l9) & 0xFFFFFFFF), 0);
$l34 = __add64($l34, 1);
$l7 = ($l7 + 64) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l11 + 18584, $l48);
__storeI64($l11 + 18560, $l47);
__storeI64($l11 + 18552, $l45);
__storeI64($l11 + 18576, $l44);
$l7 = $l43;
$l45 = $l44;
$t97 = ($l44 !== 0);
if ($t97) { break 2; }
} while (false);
do {
do {
$t98 = __loadI64($l11 + 18424);
$t99 = (((int)(($t98 === 0))) === 0);
if ($t99) { break 1; }
$l6 = 0;
$l4 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l10 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l43 = 0;
$l55 = 0;
$l56 = 0;
break 2;
} while (false);
$t100 = __loadI32($l11 + 18416);
$l9 = $t100;
$t101 = __loadI32($l9 + 57);
__storeI32($l11 + 18384, $t101);
$t102 = __loadI32($l9 + 60);
__storeI32($l11 + 18387, $t102);
$t103 = __loadI328U($l9 + 55);
$l56 = $t103;
$t104 = __loadI328U($l9 + 54);
$l55 = $t104;
$t105 = __loadI328U($l9 + 53);
$l43 = $t105;
$t106 = __loadI328U($l9 + 52);
$l54 = $t106;
$t107 = __loadI328U($l9 + 51);
$l53 = $t107;
$t108 = __loadI328U($l9 + 50);
$l52 = $t108;
$t109 = __loadI328U($l9 + 49);
$l51 = $t109;
$t110 = __loadI328U($l9 + 48);
$l50 = $t110;
$t111 = __loadF64($l9 + 40);
$l49 = $t111;
$t112 = __loadF64($l9 + 32);
$l10 = $t112;
$t113 = __loadF64($l9 + 24);
$l17 = $t113;
$t114 = __loadF64($l9 + 16);
$l16 = $t114;
$t115 = __loadF64($l9 + 8);
$l15 = $t115;
$t116 = __loadF64($l9);
$l4 = $t116;
$t117 = __loadI328U($l9 + 56);
$l6 = $t117;
} while (false);
$t118 = __loadI32($l11 + 18568);
$l9 = $t118;
do {
$t119 = __loadI64($l11 + 18584);
$t120 = ($t119 !== 0);
if ($t120) { break 1; }
F180::run(($l11 + 1392) & 0xFFFFFFFF, $l9, 0, 0, 64, 1731748763);
__storeI64($l11 + 18568, 0);
$t121 = __loadI32($l11 + 1392);
$l9 = $t121;
__storeI32($l11 + 18568, $l9);
$t122 = __loadI64($l11 + 1400);
__storeI64($l11 + 18584, $t122);
} while (false);
__storeI328($l9 + 48, $l50);
__storeF64($l9, $l4);
__storeI328($l9 + 56, $l6);
$t123 = __loadI32($l11 + 18384);
__storeI32($l9 + 57, $t123);
$t124 = __loadI32($l11 + 18387);
__storeI32($l9 + 60, $t124);
__storeI328($l9 + 49, $l51);
__storeF64($l9 + 8, $l15);
__storeI328($l9 + 50, $l52);
__storeF64($l9 + 16, $l16);
__storeI328($l9 + 51, $l53);
__storeF64($l9 + 24, $l17);
__storeI328($l9 + 52, $l54);
__storeF64($l9 + 32, $l10);
__storeI328($l9 + 53, $l43);
__storeF64($l9 + 40, $l49);
__storeI328($l9 + 54, $l55);
__storeI328($l9 + 55, $l56);
__storeI64($l11 + 18576, 1);
$t125 = __loadI32($l11 + 18544);
$l9 = $t125;
do {
$t126 = __loadI64($l11 + 18552);
$l34 = $t126;
$t127 = __loadI64($l11 + 18560);
$l47 = $t127;
$t128 = __ltu64($l34, $l47);
if ($t128) { break 1; }
F68::run(($l11 + 1376) & 0xFFFFFFFF, $l9, $l34, $l47, 1, 1731748763);
__storeI64($l11 + 18544, 0);
$t129 = __loadI32($l11 + 1376);
$l9 = $t129;
__storeI32($l11 + 18544, $l9);
$t130 = __loadI64($l11 + 1384);
__storeI64($l11 + 18560, $t130);
} while (false);
__storeI328((($l9 + (($l34 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
__storeI64($l11 + 18552, __add64($l34, 1));
$l43 = $l7;
$l44 = $l45;
} while (false);
$l57 = ((($l11 + 1808) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l58 = ((($l11 + 1944) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l55 = ((($l11 + 2080) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l56 = ((($l11 + 2216) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l59 = ((($l11 + 2352) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l60 = ((($l11 + 2488) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$t131 = __loadI64($l14 + 2072);
$l61 = $t131;
$l62 = 0;
$l54 = 0;
$l53 = 0;
$l6 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t132 = ($l65 === $l61);
if ($t132) { break 1; }
$t133 = __loadI32($l14 + 2064);
$l52 = ($t133 + (__mul32((($l65 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t134 = __loadI64($l52 + 8);
$l48 = $t134;
$l45 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __mul32((($l45 & 0xFFFFFFFF)), 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t135 = ($l48 === $l45);
if ($t135) { break 4; }
$t136 = __loadI32($l52);
F59::run(($l11 + 1352) & 0xFFFFFFFF, ($t136 + $l9) & 0xFFFFFFFF);
$t137 = __loadI64($l11 + 1368);
$l34 = $t137;
__storeI64($l11 + 18376, $l34);
$t138 = __loadI64($l11 + 1360);
$l47 = $t138;
__storeI64($l11 + 18368, $l47);
$t139 = __loadI32($l11 + 1356);
__storeI32($l11 + 18364, $t139);
$t140 = __loadI32($l11 + 1352);
$l50 = $t140;
__storeI32($l11 + 18360, $l50);
$l51 = (int)(($l34 < -6917529027641081856));
$l47 = ($l51) ? ((__shru64($l34, 56)) & 31) : $l47;
$l7 = ($l47 & 0xFFFFFFFF);
do {
do {
do {
$t141 = __ltu64(1, $l47);
if ($t141) { break 1; }
do {
$t142 = $l7;
if ($t142 === 0) { break 3; } elseif ($t142 === 1) { break 1; } else { break 3; }
} while (false);
$t143 = __loadI328U((($l51) ? (($l11 + 18360) & 0xFFFFFFFF) : $l50));
$t144 = ($t143 === 46);
if ($t144) { break 2; }
} while (false);
__storeI64($l11 + 2728, 0);
__storeI64($l11 + 2720, 1);
__storeI32($l11 + 2716, 0);
__storeI32($l11 + 2712, 301522);
$t145 = F165::run(($l11 + 18360) & 0xFFFFFFFF, ($l11 + 2712) & 0xFFFFFFFF);
$t146 = (($t145 & 1) === 0);
if ($t146) { break 2; }
} while (false);
do {
$t147 = ($l34 < 1);
if ($t147) { break 1; }
F61::run(($l11 + 18360) & 0xFFFFFFFF);
} while (false);
$l45 = __add64($l45, 1);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l66 = __add64($l45, 1);
$l51 = ($l51) ? (($l11 + 18360) & 0xFFFFFFFF) : $l50;
$l9 = 0;
$l34 = $l64;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t148 = ($l34 === 0);
if ($t148) { break 2; }
do {
$t149 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l46 = $t149;
$t150 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l50 = (int)(($l46 < -6917529027641081856));
$t151 = ((($l50) ? ((__shru64($l46, 56)) & 31) : $t150) !== $l47);
if ($t151) { break 1; }
$t152 = __loadI32($l6);
$t153 = F20::run(($l50) ? $l6 : $t152, $l51, $l7);
$t154 = ($t153 === 0);
if ($t154) { break 4; }
} while (false);
$l34 = __add64($l34, -1);
$l6 = ($l6 + 56) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t155 = __ltu64($l64, $l63);
if ($t155) { break 1; }
F68::run(($l11 + 1336) & 0xFFFFFFFF, $l53, $l64, $l63, 56, 1731748763);
$t156 = __loadI64($l11 + 1344);
$l63 = $t156;
$t157 = __loadI32($l11 + 1336);
$l62 = $t157;
$l54 = $l62;
$l53 = $l62;
} while (false);
$t158 = __loadI64($l11 + 18360);
$l34 = $t158;
$t159 = __loadI64($l11 + 18368);
$l47 = $t159;
$l9 = ($l53 + (__mul32((($l64 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t160 = __loadI64($l11 + 18376);
__storeI64($l9 + 16, $t160);
__storeI64($l9 + 8, $l47);
__storeI64($l9, $l34);
__storeI64($l9 + 48, $l45);
__storeI64($l9 + 40, $l45);
__storeI64($l9 + 32, $l65);
__storeI64($l9 + 24, $l65);
$l64 = __add64($l64, 1);
$l6 = $l53;
$l45 = $l66;
continue 2;
} while (false);
$l9 = ($l54 + (__mul32($l9, 56))) & 0xFFFFFFFF;
$t161 = __loadI64($l9 + 24);
$l34 = $t161;
$t162 = __loadI64($l9 + 32);
$l47 = $t162;
$t163 = __loadI64($l9 + 40);
$l46 = $t163;
$t164 = __loadI64($l9 + 48);
$l67 = $t164;
F61::run($l9);
$t165 = __loadI64($l11 + 18360);
$l68 = $t165;
$t166 = __loadI64($l11 + 18368);
$l69 = $t166;
$t167 = __loadI64($l11 + 18376);
__storeI64($l9 + 16, $t167);
__storeI64($l9 + 8, $l69);
__storeI64($l9, $l68);
__storeI64($l9 + 48, (__ltu64($l67, $l45)) ? $l45 : $l67);
__storeI64($l9 + 40, (__ltu64($l45, $l46)) ? $l45 : $l46);
__storeI64($l9 + 32, (__ltu64($l47, $l65)) ? $l65 : $l47);
__storeI64($l9 + 24, (__ltu64($l65, $l34)) ? $l65 : $l34);
$l53 = $l54;
$l6 = $l54;
$l45 = $l66;
continue 1;
}
} while (false);
do {
do {
do {
$t168 = __loadI64($l1 + 264);
$t169 = !__ltu64($l13, $t168);
if ($t169) { break 1; }
$t170 = __loadI64($l14 + 2072);
$l34 = $t170;
$t171 = __loadI64($l1 + 2936);
$l70 = $t171;
$t172 = __loadI64($l1 + 2912);
$l71 = $t172;
$t173 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l11 + 15424) & 0xFFFFFFFF, ($t173 + (__mul32($l12, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l11 + 15424) & 0xFFFFFFFF);
$t174 = F1173::run($l1, $l3, ($l11 + 15424) & 0xFFFFFFFF, $l8, $l21, $l18);
$l72 = $t174;
$t175 = F1380::run($l1, ($l11 + 15424) & 0xFFFFFFFF, $l3);
$l73 = $t175;
F918::run(($l11 + 15424) & 0xFFFFFFFF);
__storeI64($l11 + 15404, 0);
__storeI32($l11 + 15400, 309776);
__storeI64($l11 + 15412, 0);
__storeI32($l11 + 15420, 0);
__storeI64($l11 + 15380, 0);
__storeI32($l11 + 15376, 309776);
__storeI64($l11 + 15388, 0);
__storeI32($l11 + 15396, 0);
F145::run(($l11 + 1320) & 0xFFFFFFFF, $l1, $l3);
$l53 = 0;
$l65 = 0;
$l74 = 0;
$t176 = __loadI64($l11 + 1320);
$l45 = $t176;
$t177 = (($l45 & 255) === 1);
if ($t177) { break 2; }
break 3;
} while (false);
F41::run(865874381, 370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$l45 = __shru64($l45, 32);
$t178 = __loadI64($l1 + 264);
$t179 = !__ltu64($l45, $t178);
if ($t179) { break 1; }
$t180 = __loadI32($l1 + 256);
$l9 = ($l45 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 12440) & 0xFFFFFFFF, ($t180 + (__mul32($l9, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l11 + 12440) & 0xFFFFFFFF);
do {
$t181 = __loadI328U($l11 + 15340);
$t182 = $t181;
if ($t182) { break 1; }
F918::run(($l11 + 12440) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
do {
$t183 = __loadI328U($l11 + 15291);
$t184 = ($t183 === 20);
if ($t184) { break 1; }
$t185 = __loadI32($l11 + 14480);
$t186 = __loadI64($l11 + 14488);
$l45 = $t186;
F1113::run(($l11 + 1296) & 0xFFFFFFFF, $l1, ($l11 + 12440) & 0xFFFFFFFF, (($l45 === 0)) ? 437376 : $t185, $l45, $l3);
$t187 = __loadI64($l11 + 1312);
$l45 = $t187;
$t188 = __loadI64($l11 + 1304);
$l47 = $t188;
$t189 = __loadI32($l11 + 1300);
$l7 = $t189;
$t190 = __loadI32($l11 + 1296);
$l6 = $t190;
$t191 = __loadI328U($l11 + 15292);
$t192 = ($t191 + 4294967294) & 0xFFFFFFFF;
if ($t192 === 0) { break 4; } elseif ($t192 === 1) { break 2; } else { break 3; }
} while (false);
F918::run(($l11 + 12440) & 0xFFFFFFFF);
break 5;
} while (false);
F918::run(($l11 + 12440) & 0xFFFFFFFF);
$t193 = __loadI64($l11 + 18664);
__storeI64($l60 + 16, $t193);
$t194 = __loadI64($l11 + 18648);
__storeI64($l60, $t194);
$t195 = __loadI64($l11 + 18656);
__storeI64($l60 + 8, $t195);
__storeI328($l11 + 2488, 0);
do {
do {
$t196 = __loadI64($l11 + 2544);
$l48 = $t196;
$t197 = ($l48 > 0);
if ($t197) { break 1; }
$t198 = ($l48 !== -5764607523034234880);
if ($t198) { break 2; }
} while (false);
F179::run($l60);
} while (false);
__storeI32($l11 + 2608, $l3);
__storeI32($l11 + 2612, $l9);
__storeI3216($l11 + 2620, 1);
__storeI64($l11 + 2568, $l45);
__storeI64($l11 + 2560, $l47);
__storeI32($l11 + 2556, $l7);
__storeI32($l11 + 2552, $l6);
$l53 = 0;
__storeI32($l11 + 2616, 0);
$l65 = 0;
__storeI64($l11 + 2576, 0);
__storeI64($l11 + 2584, 0);
__storeI64($l11 + 2592, 0);
__storeI64($l11 + 2600, 0);
$t199 = __loadI32($l1 + 2928);
$l9 = $t199;
do {
$t200 = __loadI64($l1 + 2936);
$l45 = $t200;
$t201 = __loadI64($l1 + 2944);
$l47 = $t201;
$t202 = __ltu64($l45, $l47);
if ($t202) { break 1; }
F68::run(($l11 + 1264) & 0xFFFFFFFF, $l9, $l45, $l47, 136, 1731748763);
$t203 = __loadI32($l11 + 1264);
$l9 = $t203;
$t204 = __loadI64($l11 + 1272);
$l47 = $t204;
__storeI64($l1 + 2928, 0);
__storeI64($l1 + 2944, $l47);
__storeI32($l1 + 2928, $l9);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32((($l45 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 2488) & 0xFFFFFFFF, 136);
__storeI64($l1 + 2936, __add64($l45, 1));
break 5;
} while (false);
$l65 = 1;
do {
$t205 = __loadI64($l11 + 15416);
$t206 = ($t205 < 1);
if ($t206) { break 1; }
F61::run(($l11 + 15400) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 15416, $l45);
__storeI64($l11 + 15408, $l47);
__storeI32($l11 + 15404, $l7);
__storeI32($l11 + 15400, $l6);
$t207 = __loadI32($l11 + 15248);
$l7 = $t207;
F918::run(($l11 + 12440) & 0xFFFFFFFF);
F68::run(($l11 + 1248) & 0xFFFFFFFF, 0, 0, 0, 16, 1731748763);
$t208 = __loadI64($l11 + 1256);
$l74 = $t208;
$t209 = __loadI32($l11 + 1248);
$l53 = $t209;
__storeI328($l53 + 14, 1);
__storeI3216($l53 + 12, 256);
__storeI32($l53 + 8, $l7);
__storeI32($l53 + 4, $l9);
__storeI32($l53, $l3);
break 5;
} while (false);
F918::run(($l11 + 12440) & 0xFFFFFFFF);
$t210 = __loadI64($l11 + 18664);
__storeI64($l59 + 16, $t210);
$t211 = __loadI64($l11 + 18648);
__storeI64($l59, $t211);
$t212 = __loadI64($l11 + 18656);
__storeI64($l59 + 8, $t212);
__storeI328($l11 + 2352, 0);
do {
do {
$t213 = __loadI64($l11 + 2408);
$l48 = $t213;
$t214 = ($l48 > 0);
if ($t214) { break 1; }
$t215 = ($l48 !== -5764607523034234880);
if ($t215) { break 2; }
} while (false);
F179::run($l59);
} while (false);
__storeI32($l11 + 2472, $l3);
__storeI32($l11 + 2476, $l9);
__storeI3216($l11 + 2484, 1);
__storeI64($l11 + 2432, $l45);
__storeI64($l11 + 2424, $l47);
__storeI32($l11 + 2420, $l7);
__storeI32($l11 + 2416, $l6);
$l53 = 0;
__storeI32($l11 + 2480, 0);
$l65 = 0;
__storeI64($l11 + 2440, 0);
__storeI64($l11 + 2448, 0);
__storeI64($l11 + 2456, 0);
__storeI64($l11 + 2464, 0);
$t216 = __loadI32($l1 + 2904);
$l9 = $t216;
do {
$t217 = __loadI64($l1 + 2912);
$l45 = $t217;
$t218 = __loadI64($l1 + 2920);
$l47 = $t218;
$t219 = __ltu64($l45, $l47);
if ($t219) { break 1; }
F68::run(($l11 + 1280) & 0xFFFFFFFF, $l9, $l45, $l47, 136, 1731748763);
$t220 = __loadI32($l11 + 1280);
$l9 = $t220;
$t221 = __loadI64($l11 + 1288);
$l47 = $t221;
__storeI64($l1 + 2904, 0);
__storeI64($l1 + 2920, $l47);
__storeI32($l1 + 2904, $l9);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32((($l45 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 2352) & 0xFFFFFFFF, 136);
__storeI64($l1 + 2912, __add64($l45, 1));
break 3;
} while (false);
F41::run(865874381, 402);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l53 = 0;
$l65 = 0;
} while (false);
$l74 = 0;
} while (false);
$l75 = (__ltu64($l37, $l34)) ? $l34 : $l37;
F203::run(($l11 + 12416) & 0xFFFFFFFF, $l1, $l3);
$l51 = ((($l11 + 2216) & 0xFFFFFFFF) + 68) & 0xFFFFFFFF;
$l52 = ((($l11 + 2080) & 0xFFFFFFFF) + 68) & 0xFFFFFFFF;
$t222 = __loadI64($l11 + 12424);
$l34 = $t222;
$l9 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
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
$t223 = ($l34 === 0);
if ($t223) { break 1; }
$t224 = __loadI64($l1 + 1512);
$t225 = __loadI32($l11 + 12416);
$t226 = __loadI32((($t225 + $l9) & 0xFFFFFFFF));
$l7 = $t226;
$l45 = $l7;
$t227 = __ltu64($l45, $t224);
if ($t227) { break 2; }
F41::run(865874381, 489);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t228 = __loadI64($l11 + 12432);
$t229 = ($t228 === 0);
if ($t229) { break 1; }
$t230 = __loadI6432U($l11 + 12416);
F70::run($t230);
} while (false);
F146::run(($l11 + 1088) & 0xFFFFFFFF, $l1, $l3);
$t231 = __loadI64($l11 + 1088);
$l34 = $t231;
$t232 = (($l34 & 255) !== 1);
if ($t232) { break 3; }
F1138::run($l1, $l3);
$l34 = __shru64($l34, 32);
$t233 = __loadI64($l1 + 264);
$t234 = __ltu64($l34, $t233);
if ($t234) { break 2; }
F41::run(865874381, 640);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t235 = __loadI32($l1 + 1504);
$t236 = __loadI328U((($t235 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 26);
$l6 = $t236;
$t237 = ($l6 + 4294967294) & 0xFFFFFFFF;
if ($t237 === 0) { break 1; } elseif ($t237 === 1) { break 12; } else { break 2; }
} while (false);
F1225::run(($l11 + 1224) & 0xFFFFFFFF, $l19, $l7);
$t238 = __loadI64($l11 + 1240);
$l45 = $t238;
__storeI64($l11 + 2704, $l45);
$t239 = __loadI64($l11 + 1232);
__storeI64($l11 + 2696, $t239);
$t240 = __loadI64($l11 + 1224);
__storeI64($l11 + 2688, $t240);
$t241 = F1440::run(($l11 + 2688) & 0xFFFFFFFF);
$l6 = $t241;
do {
$t242 = ($l45 < 1);
if ($t242) { break 1; }
F61::run(($l11 + 2688) & 0xFFFFFFFF);
} while (false);
$t243 = $l6 & 1;
if ($t243) { break 11; }
$t244 = F1698::run($l1, $l12);
$l50 = $t244;
do {
$t245 = __ltu64($l65, $l74);
if ($t245) { break 1; }
$t246 = ($l65 === -1);
if ($t246) { break 10; }
F68::run(($l11 + 1208) & 0xFFFFFFFF, $l53, $l65, $l74, 16, 1731748763);
$t247 = __loadI32($l11 + 1208);
$l53 = $t247;
$t248 = __loadI64($l11 + 1216);
$l74 = $t248;
} while (false);
$l6 = ($l53 + (((($l65 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l6 + 14, 1);
__storeI3216($l6 + 12, 1);
__storeI32($l6 + 8, 0);
__storeI32($l6 + 4, $l50);
__storeI32($l6, $l7);
break 10;
} while (false);
F189::run(($l11 + 1184) & 0xFFFFFFFF, $l19, $l7);
$t249 = __loadI64($l11 + 1200);
$l47 = $t249;
__storeI64($l11 + 12408, $l47);
$t250 = __loadI64($l11 + 1192);
__storeI64($l11 + 12400, $t250);
$t251 = __loadI64($l11 + 1184);
__storeI64($l11 + 12392, $t251);
do {
$t252 = ($l6 === 1);
if ($t252) { break 1; }
$t253 = ($l47 < 1);
if ($t253) { break 11; }
F61::run(($l11 + 12392) & 0xFFFFFFFF);
break 11;
} while (false);
$t254 = F980::run(($l11 + 12392) & 0xFFFFFFFF);
$l6 = $t254;
do {
$t255 = ($l47 < 1);
if ($t255) { break 1; }
F61::run(($l11 + 12392) & 0xFFFFFFFF);
} while (false);
$t256 = $l6 & 1;
if ($t256) { break 10; }
$l6 = 0;
do {
$t257 = __loadI64($l1 + 1344);
$t258 = !__ltu64($l45, $t257);
if ($t258) { break 1; }
$t259 = __loadI32($l1 + 1336);
$t260 = __loadI32((($t259 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t260;
} while (false);
$t261 = __loadI64($l1 + 264);
$t262 = !__ltu64($l6, $t261);
if ($t262) { break 7; }
$t263 = __loadI32($l1 + 256);
$l50 = ($t263 + (__mul32($l6, 2936))) & 0xFFFFFFFF;
$t264 = __loadI328U($l50 + 2851);
$t265 = ($t264 === 20);
if ($t265) { break 10; }
do {
do {
do {
$t266 = __loadI328U($l50 + 2852);
$t267 = ($t266 + 4294967294) & 0xFFFFFFFF;
if ($t267 === 0) { break 2; } elseif ($t267 === 1) { break 1; } else { break 3; }
} while (false);
$t268 = __loadI64($l11 + 18664);
__storeI64($l56 + 16, $t268);
$t269 = __loadI64($l11 + 18648);
__storeI64($l56, $t269);
$t270 = __loadI64($l11 + 18656);
__storeI64($l56 + 8, $t270);
__storeI328($l11 + 2216, 0);
$t271 = __loadI64($l1 + 2936);
$l47 = $t271;
do {
do {
$t272 = __loadI64($l11 + 2272);
$l48 = $t272;
$t273 = ($l48 > 0);
if ($t273) { break 1; }
$l45 = $l47;
$t274 = ($l48 !== -5764607523034234880);
if ($t274) { break 2; }
} while (false);
F179::run($l56);
$t275 = __loadI64($l1 + 2936);
$l45 = $t275;
} while (false);
__storeI32($l11 + 2336, $l7);
__storeI3216($l11 + 2348, 0);
__storeI32($l11 + 2280, 309776);
__storeI64($l11 + 2340, 0);
__fill($__bloodpdfEngineM, $l51, 0, 52);
$t276 = __loadI32($l1 + 2928);
$l6 = $t276;
do {
$t277 = __loadI64($l1 + 2944);
$l48 = $t277;
$t278 = __ltu64($l45, $l48);
if ($t278) { break 1; }
F68::run(($l11 + 1136) & 0xFFFFFFFF, $l6, $l45, $l48, 136, 1731748763);
$t279 = __loadI32($l11 + 1136);
$l6 = $t279;
$t280 = __loadI64($l11 + 1144);
$l48 = $t280;
__storeI64($l1 + 2928, 0);
__storeI64($l1 + 2944, $l48);
__storeI32($l1 + 2928, $l6);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + (__mul32((($l45 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 2216) & 0xFFFFFFFF, 136);
__storeI64($l1 + 2936, __add64($l45, 1));
do {
$t281 = __ltu64($l76, $l81);
if ($t281) { break 1; }
$t282 = ($l76 === -1);
if ($t282) { break 9; }
F68::run(($l11 + 1120) & 0xFFFFFFFF, $l77, $l76, $l81, 16, 1731748763);
$t283 = __loadI32($l11 + 1120);
$l77 = $t283;
$t284 = __loadI64($l11 + 1128);
$l81 = $t284;
} while (false);
$l6 = ($l77 + (((($l76 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l6 + 8, $l7);
__storeI64($l6, $l47);
$l76 = __add64($l76, 1);
break 12;
} while (false);
$t285 = __loadI64($l11 + 18664);
__storeI64($l55 + 16, $t285);
$t286 = __loadI64($l11 + 18648);
__storeI64($l55, $t286);
$t287 = __loadI64($l11 + 18656);
__storeI64($l55 + 8, $t287);
__storeI328($l11 + 2080, 0);
$t288 = __loadI64($l1 + 2912);
$l47 = $t288;
do {
do {
$t289 = __loadI64($l11 + 2136);
$l48 = $t289;
$t290 = ($l48 > 0);
if ($t290) { break 1; }
$l45 = $l47;
$t291 = ($l48 !== -5764607523034234880);
if ($t291) { break 2; }
} while (false);
F179::run($l55);
$t292 = __loadI64($l1 + 2912);
$l45 = $t292;
} while (false);
__storeI32($l11 + 2200, $l7);
__storeI3216($l11 + 2212, 0);
__storeI32($l11 + 2144, 309776);
__storeI64($l11 + 2204, 0);
__fill($__bloodpdfEngineM, $l52, 0, 52);
$t293 = __loadI32($l1 + 2904);
$l6 = $t293;
do {
$t294 = __loadI64($l1 + 2920);
$l48 = $t294;
$t295 = __ltu64($l45, $l48);
if ($t295) { break 1; }
F68::run(($l11 + 1168) & 0xFFFFFFFF, $l6, $l45, $l48, 136, 1731748763);
$t296 = __loadI32($l11 + 1168);
$l6 = $t296;
$t297 = __loadI64($l11 + 1176);
$l48 = $t297;
__storeI64($l1 + 2904, 0);
__storeI64($l1 + 2920, $l48);
__storeI32($l1 + 2904, $l6);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + (__mul32((($l45 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 2080) & 0xFFFFFFFF, 136);
__storeI64($l1 + 2912, __add64($l45, 1));
do {
$t298 = __ltu64($l78, $l80);
if ($t298) { break 1; }
$t299 = ($l78 === -1);
if ($t299) { break 7; }
F68::run(($l11 + 1152) & 0xFFFFFFFF, $l79, $l78, $l80, 16, 1731748763);
$t300 = __loadI32($l11 + 1152);
$l79 = $t300;
$t301 = __loadI64($l11 + 1160);
$l80 = $t301;
} while (false);
$l6 = ($l79 + (((($l78 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l6 + 8, $l7);
__storeI64($l6, $l47);
$l78 = __add64($l78, 1);
break 11;
} while (false);
$t302 = __loadI32($l50 + 2808);
$l14 = $t302;
do {
$t303 = __ltu64($l65, $l74);
if ($t303) { break 1; }
$t304 = ($l65 === -1);
if ($t304) { break 5; }
F68::run(($l11 + 1104) & 0xFFFFFFFF, $l53, $l65, $l74, 16, 1731748763);
$t305 = __loadI32($l11 + 1104);
$l53 = $t305;
$t306 = __loadI64($l11 + 1112);
$l74 = $t306;
} while (false);
$l50 = ($l53 + (((($l65 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l50 + 14, 1);
__storeI3216($l50 + 12, 0);
__storeI32($l50 + 8, $l14);
__storeI32($l50 + 4, $l6);
__storeI32($l50, $l7);
break 9;
} while (false);
$t307 = __loadI32($l1 + 256);
$l9 = ($l34 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 9456) & 0xFFFFFFFF, ($t307 + (__mul32($l9, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l11 + 9456) & 0xFFFFFFFF);
do {
$t308 = __loadI328U($l11 + 12356);
$t309 = $t308;
if ($t309) { break 1; }
F918::run(($l11 + 9456) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t310 = __loadI328U($l11 + 12307);
$t311 = ($t310 === 20);
if ($t311) { break 1; }
$t312 = __loadI32($l11 + 11496);
$t313 = __loadI64($l11 + 11504);
$l34 = $t313;
F1113::run(($l11 + 1064) & 0xFFFFFFFF, $l1, ($l11 + 9456) & 0xFFFFFFFF, (($l34 === 0)) ? 437376 : $t312, $l34, $l3);
$t314 = __loadI64($l11 + 1080);
$l34 = $t314;
$t315 = __loadI64($l11 + 1072);
$l45 = $t315;
$t316 = __loadI32($l11 + 1068);
$l7 = $t316;
$t317 = __loadI32($l11 + 1064);
$l6 = $t317;
do {
do {
do {
$t318 = __loadI328U($l11 + 12308);
$t319 = ($t318 + 4294967294) & 0xFFFFFFFF;
if ($t319 === 0) { break 3; } elseif ($t319 === 1) { break 1; } else { break 2; }
} while (false);
F918::run(($l11 + 9456) & 0xFFFFFFFF);
$t320 = __loadI64($l11 + 18664);
__storeI64($l58 + 16, $t320);
$t321 = __loadI64($l11 + 18648);
__storeI64($l58, $t321);
$t322 = __loadI64($l11 + 18656);
__storeI64($l58 + 8, $t322);
__storeI328($l11 + 1944, 0);
do {
do {
$t323 = __loadI64($l11 + 2000);
$l47 = $t323;
$t324 = ($l47 > 0);
if ($t324) { break 1; }
$t325 = ($l47 !== -5764607523034234880);
if ($t325) { break 2; }
} while (false);
F179::run($l58);
} while (false);
__storeI32($l11 + 2064, $l3);
__storeI32($l11 + 2068, $l9);
__storeI3216($l11 + 2076, 1);
__storeI64($l11 + 2024, $l34);
__storeI64($l11 + 2016, $l45);
__storeI32($l11 + 2012, $l7);
__storeI32($l11 + 2008, $l6);
__storeI32($l11 + 2072, 0);
__storeI64($l11 + 2032, 0);
__storeI64($l11 + 2040, 0);
__storeI64($l11 + 2048, 0);
__storeI64($l11 + 2056, 0);
$t326 = __loadI32($l1 + 2928);
$l9 = $t326;
do {
$t327 = __loadI64($l1 + 2936);
$l34 = $t327;
$t328 = __loadI64($l1 + 2944);
$l45 = $t328;
$t329 = __ltu64($l34, $l45);
if ($t329) { break 1; }
F68::run(($l11 + 1032) & 0xFFFFFFFF, $l9, $l34, $l45, 136, 1731748763);
$t330 = __loadI32($l11 + 1032);
$l9 = $t330;
$t331 = __loadI64($l11 + 1040);
$l45 = $t331;
__storeI64($l1 + 2928, 0);
__storeI64($l1 + 2944, $l45);
__storeI32($l1 + 2928, $l9);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32((($l34 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 1944) & 0xFFFFFFFF, 136);
__storeI64($l1 + 2936, __add64($l34, 1));
break 4;
} while (false);
do {
$t332 = __loadI64($l11 + 15392);
$t333 = ($t332 < 1);
if ($t333) { break 1; }
F61::run(($l11 + 15376) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 15392, $l34);
__storeI64($l11 + 15384, $l45);
__storeI32($l11 + 15380, $l7);
__storeI32($l11 + 15376, $l6);
$t334 = __loadI32($l11 + 12264);
$l6 = $t334;
F918::run(($l11 + 9456) & 0xFFFFFFFF);
do {
$t335 = __ltu64($l65, $l74);
if ($t335) { break 1; }
$t336 = ($l65 === -1);
if ($t336) { break 5; }
F68::run(($l11 + 1016) & 0xFFFFFFFF, $l53, $l65, $l74, 16, 1731748763);
$t337 = __loadI32($l11 + 1016);
$l53 = $t337;
$t338 = __loadI64($l11 + 1024);
$l74 = $t338;
} while (false);
$l7 = ($l53 + (((($l65 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l7 + 14, 0);
__storeI3216($l7 + 12, 256);
__storeI32($l7 + 8, $l6);
__storeI32($l7 + 4, $l9);
__storeI32($l7, $l3);
$l65 = __add64($l65, 1);
break 3;
} while (false);
F918::run(($l11 + 9456) & 0xFFFFFFFF);
$t339 = __loadI64($l11 + 18664);
__storeI64($l57 + 16, $t339);
$t340 = __loadI64($l11 + 18648);
__storeI64($l57, $t340);
$t341 = __loadI64($l11 + 18656);
__storeI64($l57 + 8, $t341);
__storeI328($l11 + 1808, 0);
do {
do {
$t342 = __loadI64($l11 + 1864);
$l47 = $t342;
$t343 = ($l47 > 0);
if ($t343) { break 1; }
$t344 = ($l47 !== -5764607523034234880);
if ($t344) { break 2; }
} while (false);
F179::run($l57);
} while (false);
__storeI32($l11 + 1928, $l3);
__storeI32($l11 + 1932, $l9);
__storeI3216($l11 + 1940, 1);
__storeI64($l11 + 1888, $l34);
__storeI64($l11 + 1880, $l45);
__storeI32($l11 + 1876, $l7);
__storeI32($l11 + 1872, $l6);
__storeI32($l11 + 1936, 0);
__storeI64($l11 + 1896, 0);
__storeI64($l11 + 1904, 0);
__storeI64($l11 + 1912, 0);
__storeI64($l11 + 1920, 0);
$t345 = __loadI32($l1 + 2904);
$l9 = $t345;
do {
$t346 = __loadI64($l1 + 2912);
$l34 = $t346;
$t347 = __loadI64($l1 + 2920);
$l45 = $t347;
$t348 = __ltu64($l34, $l45);
if ($t348) { break 1; }
F68::run(($l11 + 1048) & 0xFFFFFFFF, $l9, $l34, $l45, 136, 1731748763);
$t349 = __loadI32($l11 + 1048);
$l9 = $t349;
$t350 = __loadI64($l11 + 1056);
$l45 = $t350;
__storeI64($l1 + 2904, 0);
__storeI64($l1 + 2920, $l45);
__storeI32($l1 + 2904, $l9);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32((($l34 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l11 + 1808) & 0xFFFFFFFF, 136);
__storeI64($l1 + 2912, __add64($l34, 1));
break 2;
} while (false);
F918::run(($l11 + 9456) & 0xFFFFFFFF);
} while (false);
$l46 = (__ltu64(1, $l65)) ? $l65 : 1;
$l48 = -1;
$l6 = $l53;
$l47 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t351 = ($l47 === $l46);
if ($t351) { break 1; }
$l47 = __add64($l47, 1);
$l34 = $l48;
$l9 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t352 = ($l34 === 0);
if ($t352) { break 3; }
$t353 = __loadI32((($l9 + 8) & 0xFFFFFFFF));
$t354 = __loadI32((($l9 + 24) & 0xFFFFFFFF));
$t355 = (__s32($t353) <= __s32($t354));
if ($t355) { break 3; }
$l7 = ($l9 + 16) & 0xFFFFFFFF;
$t356 = __loadI64($l7 + 8);
__storeI64($l11 + 9448, $t356);
$t357 = __loadI64($l7);
__storeI64($l11 + 9440, $t357);
$t358 = __loadI64($l9);
__storeI64($l7, $t358);
$t359 = __loadI64($l9 + 8);
__storeI64($l7 + 8, $t359);
$t360 = __loadI64($l11 + 9440);
$l45 = $t360;
$t361 = __loadI64($l11 + 9448);
__storeI64($l9 + 8, $t361);
__storeI64($l9, $l45);
$l34 = __add64($l34, 1);
$l9 = ($l9 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t362 = __loadI64($l11 + 18576);
$l48 = $t362;
$l34 = ($l43) ? $l48 : $l44;
$l82 = (__ltu64(1, $l34)) ? $l34 : 1;
$t363 = __loadI32($l11 + 18440);
$t364 = __loadI64($l11 + 18448);
$l83 = $t364;
$l14 = (($l83 === 0)) ? 437376 : $t363;
$t365 = __loadI32($l11 + 18464);
$t366 = __loadI64($l11 + 18472);
$l84 = $t366;
$l52 = (($l84 === 0)) ? 437376 : $t365;
$l85 = (__ltu64(1, $l75)) ? $l75 : 1;
$l86 = __add64($l75, 1);
$l67 = __add64($l44, 1);
$l61 = 0;
$l68 = $l75;
$l87 = 0;
$l66 = $l48;
$l46 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l69 = (($l68 > $l86)) ? $l68 : $l86;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = $l61;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t367 = ($l34 === $l65);
if ($t367) { break 3; }
$l9 = ($l53 + (((($l34 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t368 = __loadI32($l9 + 4);
$l7 = $t368;
$l61 = __add64($l34, 1);
$l34 = $l61;
$t369 = __loadI328U($l9 + 12);
$t370 = $t369 & 1;
if ($t370) { continue 1; }
break;
}
$t371 = __loadI64($l1 + 264);
$t372 = !__ltu64($l7, $t371);
if ($t372) { break 6; }
do {
$t373 = __loadI32($l1 + 256);
$l9 = ($t373 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t374 = __loadI64((($l9 + 2104) & 0xFFFFFFFF));
$l34 = $t374;
$t375 = __loadI64((($l9 + 2096) & 0xFFFFFFFF));
$l50 = (int)(($l34 < -6917529027641081856));
$l47 = ($l50) ? ((__shru64($l34, 56)) & 31) : $t375;
$t376 = ($l47 === 0);
if ($t376) { break 1; }
$l6 = ($l9 + 2088) & 0xFFFFFFFF;
$l51 = ($l47 & 0xFFFFFFFF);
$l34 = $l64;
$l9 = $l62;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t377 = ($l34 === 0);
if ($t377) { break 2; }
do {
$t378 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l45 = $t378;
$t379 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l45 < -6917529027641081856));
$t380 = ((($l7) ? ((__shru64($l45, 56)) & 31) : $t379) !== $l47);
if ($t380) { break 1; }
$t381 = __loadI32($l9);
$t382 = __loadI32($l6);
$t383 = F20::run(($l7) ? $l9 : $t381, ($l50) ? $l6 : $t382, $l51);
$t384 = ($t383 === 0);
if ($t384) { continue 5; }
} while (false);
$l34 = __add64($l34, -1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l66 = (($l66 > $l67)) ? $l66 : $l67;
$l68 = $l69;
continue 2;
} while (false);
do {
$l7 = ($l9 + 760) & 0xFFFFFFFF;
$t385 = F1468::run($l7);
$t386 = (($t385 & 1) === 0);
if ($t386) { break 1; }
F1733::run(($l11 + 1000) & 0xFFFFFFFF, $l7, $l82, $l52, $l84);
$t387 = __loadI64($l11 + 1008);
$l45 = $t387;
$t388 = __loadI64($l11 + 1000);
$l34 = $t388;
$t389 = (int)(($l45 < 0));
$l45 = __add64($l34, $l45);
$t390 = ($t389 !== ((int)(($l45 < $l34))));
if ($t390) { break 6; }
$l66 = (($l45 > $l66)) ? $l45 : $l66;
$l46 = (($l34 < $l46)) ? $l34 : $l46;
} while (false);
$l9 = ($l9 + 824) & 0xFFFFFFFF;
$t391 = F1468::run($l9);
$t392 = (($t391 & 1) === 0);
if ($t392) { continue 1; }
break;
}
F1733::run(($l11 + 984) & 0xFFFFFFFF, $l9, $l85, $l14, $l83);
$t393 = __loadI64($l11 + 992);
$l45 = $t393;
$t394 = __loadI64($l11 + 984);
$l34 = $t394;
$t395 = (int)(($l45 < 0));
$l45 = __add64($l34, $l45);
$t396 = ($t395 !== ((int)(($l45 < $l34))));
if ($t396) { break 3; }
$l68 = (($l45 > $l68)) ? $l45 : $l68;
$l87 = (($l34 < $l87)) ? $l34 : $l87;
continue 2;
} while (false);
break;
}
do {
$t397 = ($l46 === (PHP_INT_MIN));
if ($t397) { break 1; }
do {
$t398 = ($l87 === (PHP_INT_MIN));
if ($t398) { break 1; }
$l69 = __sub64(0, $l46);
do {
do {
do {
$t399 = (((int)(($l46 === 0))) === 0);
if ($t399) { break 1; }
$l45 = $l48;
break 2;
} while (false);
$t400 = __loadI32($l11 + 18416);
$t401 = __loadI64($l11 + 18424);
$l67 = $t401;
$l51 = (($l67 === 0)) ? 437376 : $t400;
$l61 = 0;
$l9 = 0;
$l7 = 0;
$l34 = 0;
$l50 = 0;
$l47 = 0;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l45 = __add64($l46, $l34);
$t402 = ($l45 === 0);
if ($t402) { break 2; }
F1780::run(($l11 + 1744) & 0xFFFFFFFF, $l45, $l44, $l51, $l67);
do {
$t403 = __ltu64($l34, $l47);
if ($t403) { break 1; }
F180::run(($l11 + 968) & 0xFFFFFFFF, $l6, $l34, $l47, 64, 1731748763);
$t404 = __loadI32($l11 + 968);
$l6 = $t404;
$t405 = __loadI64($l11 + 976);
$l47 = $t405;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + $l9) & 0xFFFFFFFF, ($l11 + 1744) & 0xFFFFFFFF, 64);
do {
$t406 = __ltu64($l34, $l61);
if ($t406) { break 1; }
F68::run(($l11 + 952) & 0xFFFFFFFF, $l50, $l34, $l61, 1, 1731748763);
$t407 = __loadI32($l11 + 952);
$l50 = $t407;
$t408 = __loadI64($l11 + 960);
$l61 = $t408;
} while (false);
__storeI328((($l50 + $l7) & 0xFFFFFFFF), 0);
$l34 = __add64($l34, 1);
$l9 = ($l9 + 64) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
$l7 = ($l46 & 0xFFFFFFFF);
$l43 = (0 - $l7) & 0xFFFFFFFF;
$l54 = (0 - (($l7 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t409 = __loadI32($l11 + 18544);
$l14 = $t409;
$t410 = __loadI64($l11 + 18552);
$l34 = $t410;
$t411 = __loadI32($l11 + 18568);
$l52 = $t411;
$l7 = 0;
$l45 = $l69;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t412 = ($l48 === 0);
if ($t412) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 1680) & 0xFFFFFFFF, ($l52 + $l9) & 0xFFFFFFFF, 64);
do {
$t413 = __ltu64($l45, $l47);
if ($t413) { break 1; }
F180::run(($l11 + 936) & 0xFFFFFFFF, $l6, $l45, $l47, 64, 1731748763);
$t414 = __loadI32($l11 + 936);
$l6 = $t414;
$t415 = __loadI64($l11 + 944);
$l47 = $t415;
} while (false);
__copy($__bloodpdfEngineM, ((($l6 + $l54) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF, ($l11 + 1680) & 0xFFFFFFFF, 64);
$t416 = ($l34 === 0);
if ($t416) { break 4; }
$t417 = __loadI328U((($l14 + $l7) & 0xFFFFFFFF));
$l51 = $t417;
do {
$t418 = __ltu64($l45, $l61);
if ($t418) { break 1; }
F68::run(($l11 + 920) & 0xFFFFFFFF, $l50, $l45, $l61, 1, 1731748763);
$t419 = __loadI32($l11 + 920);
$l50 = $t419;
$t420 = __loadI64($l11 + 928);
$l61 = $t420;
} while (false);
__storeI328((((($l50 + $l43) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF), $l51);
$l45 = __add64($l45, 1);
$l48 = __add64($l48, -1);
$l9 = ($l9 + 64) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l34 = __add64($l34, -1);
continue 1;
}
} while (false);
do {
$t421 = __loadI64($l11 + 18584);
$t422 = ($t421 === 0);
if ($t422) { break 1; }
F70::run($l52);
} while (false);
__storeI64($l11 + 18584, $l47);
__storeI32($l11 + 18572, 0);
__storeI32($l11 + 18568, $l6);
do {
$t423 = __loadI64($l11 + 18560);
$t424 = ($t423 === 0);
if ($t424) { break 1; }
F70::run($l14);
} while (false);
__storeI64($l11 + 18560, $l61);
__storeI64($l11 + 18552, $l45);
__storeI32($l11 + 18548, 0);
__storeI32($l11 + 18544, $l50);
} while (false);
do {
$l34 = __add64($l66, $l69);
$t425 = (((int)(($l69 < 0))) !== ((int)(($l34 < $l66))));
if ($t425) { break 1; }
$l86 = __sub64(0, $l87);
$t426 = __loadI32($l11 + 18416);
$t427 = __loadI64($l11 + 18424);
$l66 = $t427;
$l50 = (($l66 === 0)) ? 437376 : $t426;
$l61 = (__ltu64($l34, $l45)) ? $l45 : $l34;
$l9 = ((($l45 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$t428 = __loadI64($l11 + 18552);
$l34 = $t428;
$l7 = ($l34 & 0xFFFFFFFF);
$t429 = __loadI64($l11 + 18560);
$l47 = $t429;
$t430 = __loadI64($l11 + 18584);
$l48 = $t430;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t431 = ($l61 === $l45);
if ($t431) { break 2; }
F1780::run(($l11 + 1616) & 0xFFFFFFFF, __add64($l46, $l45), $l44, $l50, $l66);
$t432 = __loadI32($l11 + 18568);
$l6 = $t432;
do {
$t433 = __ltu64($l45, $l48);
if ($t433) { break 1; }
F180::run(($l11 + 904) & 0xFFFFFFFF, $l6, $l45, $l48, 64, 1731748763);
__storeI64($l11 + 18568, 0);
$t434 = __loadI32($l11 + 904);
$l6 = $t434;
__storeI32($l11 + 18568, $l6);
$t435 = __loadI64($l11 + 912);
$l48 = $t435;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + $l9) & 0xFFFFFFFF, ($l11 + 1616) & 0xFFFFFFFF, 64);
$t436 = __loadI32($l11 + 18544);
$l6 = $t436;
do {
$t437 = __ltu64($l34, $l47);
if ($t437) { break 1; }
F68::run(($l11 + 888) & 0xFFFFFFFF, $l6, $l34, $l47, 1, 1731748763);
__storeI64($l11 + 18544, 0);
$t438 = __loadI32($l11 + 888);
$l6 = $t438;
__storeI32($l11 + 18544, $l6);
$t439 = __loadI64($l11 + 896);
$l47 = $t439;
} while (false);
__storeI328((($l6 + $l7) & 0xFFFFFFFF), 0);
$l45 = __add64($l45, 1);
$l9 = ($l9 + 64) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l34 = __add64($l34, 1);
continue 1;
}
} while (false);
__storeI64($l11 + 18584, $l48);
__storeI64($l11 + 18576, $l45);
__storeI64($l11 + 18560, $l47);
__storeI64($l11 + 18552, $l34);
do {
$l61 = __add64($l68, $l86);
$t440 = (((int)(($l86 < 0))) !== ((int)(($l61 < $l68))));
if ($t440) { break 1; }
__storeI64($l11 + 9432, 0);
__storeI64($l11 + 9424, 0);
__storeI64($l11 + 9416, 0);
$l59 = 1;
do {
do {
$l9 = $l28 & 255;
$t441 = ($l9 === 1);
if ($t441) { break 1; }
$l59 = (int)(($l9 === 3));
$l56 = 1;
$t442 = ($l9 === 2);
if ($t442) { break 2; }
} while (false);
$l56 = (int)(($l9 === 3));
} while (false);
$l68 = __sub64($l44, $l46);
$l88 = __add64($l68, 1);
$l89 = __add64($l75, $l86);
$l90 = (int)(__ltu64($l89, $l75));
$l91 = __add64($l89, 1);
$l92 = (int)(($l91 === 0));
$l67 = 0;
$l28 = 0;
$l93 = 0;
$l94 = 0;
$l60 = 0;
$l83 = 0;
$l95 = 0;
$l52 = 0;
$l66 = 0;
$l84 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$l34 = $l67;
$t443 = ($l34 === $l65);
if ($t443) { break 1; }
$l67 = __add64($l34, 1);
$l9 = ($l53 + (((($l34 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t444 = __loadI328U($l9 + 15);
$l7 = $t444;
$t445 = __loadI328U($l9 + 14);
$l54 = $t445;
$t446 = __loadI328U($l9 + 13);
$l43 = $t446;
$t447 = __loadI32($l9 + 8);
$l6 = $t447;
$t448 = __loadI32($l9 + 4);
$l14 = $t448;
$t449 = __loadI32($l9);
$l55 = $t449;
$t450 = __loadI328U($l9 + 12);
$l51 = $t450;
$t451 = (($l51 & 1) === 0);
if ($t451) { break 2; }
$t452 = __ltu64($l83, $l95);
if ($t452) { break 4; }
$t453 = ($l83 !== -1);
if ($t453) { break 3; }
F44::run(865874381, 1092);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t454 = ($l74 === 0);
if ($t454) { break 13; }
F70::run($l53);
break 13;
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
$t455 = __loadI64($l1 + 264);
$t456 = !__ltu64($l14, $t455);
if ($t456) { break 1; }
do {
do {
do {
do {
$t457 = __loadI32($l1 + 256);
$l9 = ($t457 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t458 = __loadI64((($l9 + 2104) & 0xFFFFFFFF));
$l34 = $t458;
$t459 = __loadI64((($l9 + 2096) & 0xFFFFFFFF));
$l50 = (int)(($l34 < -6917529027641081856));
$l48 = ($l50) ? ((__shru64($l34, 56)) & 31) : $t459;
$t460 = ($l48 === 0);
if ($t460) { break 1; }
$l6 = ($l9 + 2088) & 0xFFFFFFFF;
$l51 = ($l48 & 0xFFFFFFFF);
$l34 = $l64;
$l9 = $l62;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t461 = ($l34 === 0);
if ($t461) { break 2; }
do {
$t462 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l47 = $t462;
$t463 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l47 < -6917529027641081856));
$t464 = ((($l7) ? ((__shru64($l47, 56)) & 31) : $t463) !== $l48);
if ($t464) { break 1; }
$t465 = __loadI32($l9);
$t466 = __loadI32($l6);
$t467 = F20::run(($l7) ? $l9 : $t465, ($l50) ? $l6 : $t466, $l51);
$t468 = ($t467 === 0);
if ($t468) { break 4; }
} while (false);
$l34 = __add64($l34, -1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t469 = ($l90 === 0);
if ($t469) { break 2; }
F38::run(865874381, 1235);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t470 = __loadI64($l9 + 24);
$l46 = $t470;
$l47 = __add64($l46, $l86);
$t471 = __ltu64($l47, $l46);
if ($t471) { break 21; }
$t472 = __loadI64($l9 + 40);
$l48 = $t472;
$l34 = __add64($l48, $l69);
$t473 = __ltu64($l34, $l48);
if ($t473) { break 7; }
$t474 = __loadI64($l9 + 48);
$l75 = $t474;
$l48 = __sub64($l75, $l48);
$t475 = __ltu64($l75, $l48);
if ($t475) { break 8; }
$l48 = __add64($l48, 1);
$t476 = ($l48 === 0);
if ($t476) { break 9; }
$t477 = __loadI64($l9 + 32);
$l75 = $t477;
$l46 = __sub64($l75, $l46);
$t478 = __ltu64($l75, $l46);
if ($t478) { break 10; }
$l46 = __add64($l46, 1);
$t479 = ($l46 === 0);
if ($t479) { break 11; }
$l75 = __add64($l34, $l48);
$t480 = __ltu64($l75, $l34);
if ($t480) { break 12; }
do {
$t481 = !__ltu64($l45, $l75);
if ($t481) { break 1; }
$t482 = __loadI32($l11 + 18416);
$t483 = __loadI64($l11 + 18424);
$l45 = $t483;
$t484 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, (($l66 === 0)) ? 437376 : $l52, $l66, $l75, $l61, $l61, $l69, $l44, (($l45 === 0)) ? 437376 : $t482, $l45);
$l45 = $t484;
} while (false);
F1195::run(($l11 + 9416) & 0xFFFFFFFF, $l45, $l47, $l34, $l46, $l48);
$l75 = __add64($l47, $l46);
$t485 = __ltu64($l75, $l47);
if ($t485) { break 13; }
$l61 = (__ltu64($l61, $l75)) ? $l75 : $l61;
$l7 = $l54 & 1;
$l6 = $l43 & 1;
$t486 = __ltu64($l66, $l84);
if ($t486) { break 4; }
$t487 = ($l66 !== -1);
if ($t487) { break 3; }
F44::run(865874381, 1219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t488 = __ltu64($l68, $l45);
if ($t488) { break 1; }
$t489 = __loadI32($l11 + 18416);
$t490 = __loadI64($l11 + 18424);
$l34 = $t490;
$t491 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, (($l66 === 0)) ? 437376 : $l52, $l66, $l88, $l61, $l61, $l69, $l44, (($l34 === 0)) ? 437376 : $t489, $l34);
$l45 = $t491;
} while (false);
F1195::run(($l11 + 9416) & 0xFFFFFFFF, $l45, $l89, $l68, 1, 1);
$t492 = $l92;
if ($t492) { break 13; }
$l61 = (__ltu64($l61, $l91)) ? $l91 : $l61;
$l7 = $l54 & 1;
$l6 = $l43 & 1;
$l48 = 1;
do {
$t493 = !__ltu64($l66, $l84);
if ($t493) { break 1; }
$l34 = $l68;
$l47 = $l89;
$l46 = 1;
break 4;
} while (false);
$l48 = 1;
$l34 = $l68;
$l47 = $l89;
$l46 = 1;
$t494 = ($l66 !== -1);
if ($t494) { break 2; }
F44::run(865874381, 1286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l57 = ($l9 + 760) & 0xFFFFFFFF;
$t495 = F1468::run($l57);
$l50 = $t495;
$l58 = ($l9 + 824) & 0xFFFFFFFF;
$t496 = F1468::run($l58);
$l9 = $t496;
do {
do {
$t497 = (($l50 & 1) === 0);
if ($t497) { break 1; }
$t498 = $l9 & 1;
if ($t498) { break 2; }
} while (false);
$t499 = (($l59) ? $l50 : $l9) & 1;
if ($t499) { break 4; }
$t500 = __ltu64($l83, $l95);
if ($t500) { break 22; }
$t501 = ($l83 !== -1);
if ($t501) { break 21; }
F44::run(865874381, 1410);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t502 = __loadI32($l11 + 18464);
$t503 = __loadI64($l11 + 18472);
$l34 = $t503;
F1733::run(($l11 + 856) & 0xFFFFFFFF, $l57, $l82, (($l34 === 0)) ? 437376 : $t502, $l34);
$t504 = __loadI64($l11 + 864);
$l48 = $t504;
$t505 = __loadI64($l11 + 856);
$l47 = $t505;
$t506 = __loadI32($l11 + 18440);
$t507 = __loadI64($l11 + 18448);
$l34 = $t507;
F1733::run(($l11 + 840) & 0xFFFFFFFF, $l58, $l85, (($l34 === 0)) ? 437376 : $t506, $l34);
$l34 = __add64($l47, $l69);
$t508 = (((int)(($l69 < 0))) !== ((int)(($l34 < $l47))));
if ($t508) { break 13; }
$t509 = __loadI64($l11 + 840);
$l46 = $t509;
$l47 = __add64($l46, $l86);
$t510 = (((int)(($l86 < 0))) !== ((int)(($l47 < $l46))));
if ($t510) { break 14; }
$l75 = __add64($l34, $l48);
$t511 = __ltu64($l75, $l34);
if ($t511) { break 15; }
$t512 = __loadI64($l11 + 848);
$l46 = $t512;
do {
$t513 = !__ltu64($l45, $l75);
if ($t513) { break 1; }
$t514 = __loadI32($l11 + 18416);
$t515 = __loadI64($l11 + 18424);
$l45 = $t515;
$t516 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, (($l66 === 0)) ? 437376 : $l52, $l66, $l75, $l61, $l61, $l69, $l44, (($l45 === 0)) ? 437376 : $t514, $l45);
$l45 = $t516;
} while (false);
F1195::run(($l11 + 9416) & 0xFFFFFFFF, $l45, $l47, $l34, $l46, $l48);
$l75 = __add64($l47, $l46);
$t517 = __ltu64($l75, $l47);
if ($t517) { break 16; }
$l61 = (__ltu64($l61, $l75)) ? $l75 : $l61;
$l7 = $l54 & 1;
$l6 = $l43 & 1;
$t518 = __ltu64($l66, $l84);
if ($t518) { break 2; }
$t519 = ($l66 === -1);
if ($t519) { break 17; }
} while (false);
F68::run(($l11 + 824) & 0xFFFFFFFF, $l52, $l66, $l84, 48, 1731748763);
$t520 = __loadI32($l11 + 824);
$l52 = $t520;
$t521 = __loadI64($l11 + 832);
$l84 = $t521;
} while (false);
$l9 = ($l52 + (__mul32((($l66 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI328($l9 + 42, $l7);
__storeI328($l9 + 41, $l6);
__storeI328($l9 + 40, 0);
__storeI32($l9 + 36, $l14);
__storeI32($l9 + 32, $l55);
__storeI64($l9 + 24, $l46);
__storeI64($l9 + 16, $l47);
__storeI64($l9 + 8, $l48);
__storeI64($l9, $l34);
$l66 = __add64($l66, 1);
continue 20;
} while (false);
do {
$t522 = __ltu64($l93, $l94);
if ($t522) { break 1; }
$t523 = ($l93 === -1);
if ($t523) { break 16; }
F68::run(($l11 + 872) & 0xFFFFFFFF, $l28, $l93, $l94, 16, 1731748763);
$t524 = __loadI32($l11 + 872);
$l28 = $t524;
$t525 = __loadI64($l11 + 880);
$l94 = $t525;
} while (false);
$l9 = ($l28 + (((($l93 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l9 + 15, $l7);
__storeI328($l9 + 14, $l54);
__storeI328($l9 + 13, $l43);
__storeI328($l9 + 12, $l51);
__storeI32($l9 + 8, $l6);
__storeI32($l9 + 4, $l14);
__storeI32($l9, $l55);
$l93 = __add64($l93, 1);
continue 19;
} while (false);
F41::run(865874381, 1098);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1330);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1343);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1374);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 1384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 1407);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F68::run(($l11 + 808) & 0xFFFFFFFF, $l60, $l83, $l95, 16, 1731748763);
$t526 = __loadI32($l11 + 808);
$l60 = $t526;
$t527 = __loadI64($l11 + 816);
$l95 = $t527;
} while (false);
$l9 = ($l60 + (((($l83 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l9 + 15, $l7);
__storeI328($l9 + 14, $l54);
__storeI328($l9 + 13, $l43);
__storeI328($l9 + 12, $l51);
__storeI32($l9 + 8, $l6);
__storeI32($l9 + 4, $l14);
__storeI32($l9, $l55);
$l83 = __add64($l83, 1);
continue 1;
}
} while (false);
F38::run(865874381, 1044);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1007);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 993);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 949);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 945);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 930);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 895);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 806);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l68 = 0;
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
do {
do {
$t528 = ($l68 === $l93);
if ($t528) { break 1; }
$t529 = __loadI64($l1 + 264);
$l9 = ($l28 + (((($l68 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t530 = __loadI32($l9 + 4);
$l7 = $t530;
$t531 = __ltu64($l7, $t529);
if ($t531) { break 2; }
F41::run(865874381, 1428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t532 = ($l94 === 0);
if ($t532) { break 1; }
F70::run($l28);
} while (false);
$l67 = (__ltu64(1, $l61)) ? $l61 : 1;
$l53 = $l59 | $l56;
$l75 = 0;
$l34 = 0;
$l47 = 0;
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
do {
do {
do {
do {
$t533 = ($l75 === $l83);
if ($t533) { break 1; }
$l9 = ($l60 + (((($l75 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t534 = __loadI328U($l9 + 14);
$l6 = $t534;
$t535 = __loadI328U($l9 + 13);
$l50 = $t535;
$t536 = __loadI32($l9 + 4);
$l7 = $t536;
$t537 = __loadI32($l9);
$l51 = $t537;
$t538 = __loadI328U($l9 + 12);
$l14 = $t538 & 1;
$t539 = $l14;
if ($t539) { break 3; }
$t540 = __loadI64($l1 + 264);
$t541 = __ltu64($l7, $t540);
if ($t541) { break 2; }
F41::run(865874381, 1694);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t542 = ($l95 === 0);
if ($t542) { break 1; }
F70::run($l60);
} while (false);
do {
$t543 = __loadI64($l11 + 9432);
$t544 = ($t543 === 0);
if ($t544) { break 1; }
$t545 = __loadI6432U($l11 + 9416);
F70::run($t545);
} while (false);
do {
$t546 = __loadI64($l11 + 18432);
$t547 = ($t546 === 0);
if ($t547) { break 1; }
$t548 = __loadI6432U($l11 + 18416);
F70::run($t548);
} while (false);
$t549 = ($l45 !== 0);
if ($t549) { break 3; }
$l9 = 0;
$l6 = 0;
$t550 = $l35 & 1;
if ($t550) { break 4; }
break 30;
} while (false);
$t551 = __loadI32($l1 + 256);
$l9 = ($t551 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$l55 = ($l9 + 760) & 0xFFFFFFFF;
$t552 = F1468::run($l55);
$l54 = $t552;
$l28 = ($l9 + 824) & 0xFFFFFFFF;
$t553 = F1468::run($l28);
$l43 = $t553;
do {
do {
$l54 = $l54 & 1;
$t554 = $l54;
if ($t554) { break 1; }
$t555 = __loadI32($l9 + 812);
$l55 = $t555;
$l48 = ((($l55 > 1)) ? $l55 : 1);
$l65 = 0;
break 2;
} while (false);
$t556 = __loadI32($l11 + 18464);
$t557 = __loadI64($l11 + 18472);
$l48 = $t557;
F1733::run(($l11 + 744) & 0xFFFFFFFF, $l55, $l82, (($l48 === 0)) ? 437376 : $t556, $l48);
$t558 = __loadI64($l11 + 744);
$l48 = $t558;
$l65 = __add64($l48, $l69);
$t559 = ((int)(($l69 < 0))) ^ ((int)(($l65 < $l48)));
if ($t559) { break 29; }
$t560 = __loadI64($l11 + 752);
$l48 = $t560;
} while (false);
$t561 = (($l43 & 1) === 0);
if ($t561) { break 10; }
$t562 = __loadI32($l11 + 18440);
$t563 = __loadI64($l11 + 18448);
$l46 = $t563;
F1733::run(($l11 + 728) & 0xFFFFFFFF, $l28, $l85, (($l46 === 0)) ? 437376 : $t562, $l46);
$t564 = __loadI64($l11 + 728);
$l46 = $t564;
$l68 = __add64($l46, $l86);
$t565 = (((int)(($l86 < 0))) !== ((int)(($l68 < $l46))));
if ($t565) { break 9; }
$t566 = __loadI64($l11 + 736);
$l46 = $t566;
$l47 = ($l56) ? 0 : $l47;
$l34 = ($l56) ? 0 : $l34;
$t567 = ($l59 === 0);
if ($t567) { break 11; }
$l65 = __add64($l68, $l46);
$t568 = __ltu64($l65, $l68);
if ($t568) { break 8; }
do {
$t569 = $l56 | ((int)(!__ltu64($l68, $l47)));
if ($t569) { break 1; }
$l34 = __add64($l34, 1);
$t570 = ($l34 === 0);
if ($t570) { break 8; }
} while (false);
$l47 = __add64($l34, $l48);
$t571 = __ltu64($l47, $l34);
if ($t571) { break 6; }
$l67 = (__ltu64($l67, $l65)) ? $l65 : $l67;
$t572 = __loadI32($l11 + 18416);
$l9 = $t572;
$t573 = __loadI64($l11 + 18424);
$l93 = $t573;
do {
$t574 = !__ltu64($l45, $l47);
if ($t574) { break 1; }
$t575 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, (($l66 === 0)) ? 437376 : $l52, $l66, $l47, $l61, $l67, $l69, $l44, (($l93 === 0)) ? 437376 : $l9, $l93);
$l45 = $t575;
} while (false);
$l54 = (($l93 === 0)) ? 437376 : $l9;
$l43 = (($l66 === 0)) ? 437376 : $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t576 = __loadI32($l11 + 9416);
$t577 = __loadI64($l11 + 9424);
$l65 = $t577;
$l9 = (($l65 === 0)) ? 437376 : $t576;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t578 = F1025::run($l9, $l65, $l45, $l68, $l34, $l46, $l48);
$t579 = (($t578 & 1) === 0);
if ($t579) { break 1; }
$l47 = $l68;
break 25;
} while (false);
$l34 = __add64($l34, 1);
$t580 = ($l34 === 0);
if ($t580) { break 7; }
$l47 = __add64($l34, $l48);
$t581 = __ltu64($l47, $l34);
if ($t581) { break 6; }
$t582 = !__ltu64($l45, $l47);
if ($t582) { continue 1; }
break;
}
$t583 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, $l43, $l66, $l47, $l61, $l67, $l69, $l44, $l54, $l93);
$l45 = $t583;
continue 1;
}
} while (false);
$l47 = ($l56) ? 0 : $l47;
$l34 = ($l56) ? 0 : $l34;
$l48 = 1;
$l46 = 1;
$l65 = 1;
$t584 = $l59;
if ($t584) { break 11; }
break 20;
} while (false);
$t585 = F721::run($l45, 1, 1731748763);
$l9 = ($t585 & 0xFFFFFFFF);
$t586 = (($l35 & 1) === 0);
if ($t586) { break 27; }
$t587 = F721::run($l45, 1, 1731748763);
$l6 = ($t587 & 0xFFFFFFFF);
} while (false);
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t588 = ($l34 !== $l66);
if ($t588) { break 1; }
$l7 = 0;
$t589 = __loadI32($l11 + 18544);
$l50 = $t589;
$t590 = __loadI64($l11 + 18552);
$l47 = $t590;
$l34 = $l45;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t591 = ($l34 === 0);
if ($t591) { break 1; }
$t592 = (((int)(($l47 === 0))) === 0);
if ($t592) { break 2; }
F41::run(865874381, 2199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t593 = ($l45 === 0);
if ($t593) { break 1; }
F70::run($l6);
} while (false);
$t594 = __loadI64($l11 + 18560);
$t595 = (((int)(($t594 === 0))) === 0);
if ($t595) { break 31; }
break 32;
} while (false);
do {
$t596 = __loadI328U((($l50 + $l7) & 0xFFFFFFFF));
$t597 = ($t596 !== 1);
if ($t597) { break 1; }
$t598 = __loadI328U((($l6 + $l7) & 0xFFFFFFFF));
$t599 = $t598;
if ($t599) { break 1; }
__storeI328((($l9 + $l7) & 0xFFFFFFFF), 1);
} while (false);
$l34 = __add64($l34, -1);
$l47 = __add64($l47, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l65 = __add64($l34, 1);
$l7 = ($l52 + (__mul32((($l34 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t600 = __loadI64($l7 + 8);
$l46 = $t600;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t601 = ($l46 !== $l34);
if ($t601) { break 1; }
$l34 = $l65;
continue 3;
} while (false);
do {
$t602 = __loadI64($l7);
$l48 = $t602;
$l47 = __add64($l48, $l34);
$t603 = __ltu64($l47, $l48);
if ($t603) { break 1; }
do {
$t604 = !__ltu64($l47, $l45);
if ($t604) { break 1; }
__storeI328((($l6 + (($l47 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
} while (false);
$l34 = __add64($l34, 1);
continue 2;
} while (false);
break;
}
break;
}
F38::run(865874381, 2176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1853);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1848);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1812);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1803);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1746);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l47 = ($l56) ? 0 : $l47;
$l34 = ($l56) ? 0 : $l34;
$t605 = __loadI32($l9 + 876);
$l9 = $t605;
$l46 = ((($l9 > 1)) ? $l9 : 1);
$t606 = $l59;
if ($t606) { break 2; }
} while (false);
$t607 = $l54;
if ($t607) { break 2; }
$l65 = $l46;
break 10;
} while (false);
$l65 = __add64($l34, $l48);
$t608 = __ltu64($l65, $l34);
if ($t608) { break 15; }
$l67 = (__ltu64($l67, $l46)) ? $l46 : $l67;
$t609 = __loadI32($l11 + 18416);
$l9 = $t609;
$t610 = __loadI64($l11 + 18424);
$l93 = $t610;
do {
$t611 = !__ltu64($l45, $l65);
if ($t611) { break 1; }
$t612 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, (($l66 === 0)) ? 437376 : $l52, $l66, $l65, $l61, $l67, $l69, $l44, (($l93 === 0)) ? 437376 : $l9, $l93);
$l45 = $t612;
} while (false);
$l54 = (($l93 === 0)) ? 437376 : $l9;
$l43 = (($l66 === 0)) ? 437376 : $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t613 = __loadI32($l11 + 9416);
$t614 = __loadI64($l11 + 9424);
$l68 = $t614;
$l9 = (($l68 === 0)) ? 437376 : $t613;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t615 = F1025::run($l9, $l68, $l45, $l47, $l34, $l46, $l48);
$t616 = $t615 & 1;
if ($t616) { break 12; }
$l47 = __add64($l47, 1);
$t617 = ($l47 === 0);
if ($t617) { break 4; }
$l65 = __add64($l47, $l46);
$t618 = __ltu64($l65, $l47);
if ($t618) { break 5; }
$t619 = !__ltu64($l67, $l65);
if ($t619) { continue 1; }
$l34 = __add64($l34, 1);
$t620 = ($l34 === 0);
if ($t620) { break 6; }
$l65 = __add64($l34, $l48);
$t621 = __ltu64($l65, $l34);
if ($t621) { break 7; }
$l47 = 0;
$t622 = !__ltu64($l45, $l65);
if ($t622) { continue 1; }
break;
}
$l47 = 0;
$t623 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, $l43, $l66, $l65, $l61, $l67, $l69, $l44, $l54, $l93);
$l45 = $t623;
continue 1;
}
} while (false);
$l68 = __add64($l65, $l48);
$t624 = __ltu64($l68, $l65);
if ($t624) { break 5; }
do {
$t625 = !__ltu64($l45, $l68);
if ($t625) { break 1; }
$t626 = __loadI32($l11 + 18416);
$t627 = __loadI64($l11 + 18424);
$l45 = $t627;
$t628 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, (($l66 === 0)) ? 437376 : $l52, $l66, $l68, $l61, $l67, $l69, $l44, (($l45 === 0)) ? 437376 : $t626, $l45);
$l45 = $t628;
} while (false);
do {
$t629 = $l56 | ((int)(!__ltu64($l65, $l34)));
if ($t629) { break 1; }
$l47 = __add64($l47, 1);
$t630 = ($l47 === 0);
if ($t630) { break 7; }
} while (false);
$t631 = __loadI32($l11 + 9416);
$t632 = __loadI64($l11 + 9424);
$l34 = $t632;
$l9 = (($l34 === 0)) ? 437376 : $t631;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t633 = F1025::run($l9, $l34, $l45, $l47, $l65, $l46, $l48);
$t634 = (($t633 & 1) === 0);
if ($t634) { break 1; }
$l34 = $l65;
break 11;
} while (false);
$t635 = ($l47 === -1);
if ($t635) { break 8; }
$l47 = __add64($l47, 1);
continue 1;
}
} while (false);
F38::run(865874381, 1925);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1930);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1940);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1945);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1976);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 2007);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 2028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t636 = !__ltu64($l45, $l48);
if ($t636) { break 1; }
$t637 = __loadI32($l11 + 18416);
$t638 = __loadI64($l11 + 18424);
$l45 = $t638;
$t639 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, (($l66 === 0)) ? 437376 : $l52, $l66, $l48, $l61, $l67, $l69, $l44, (($l45 === 0)) ? 437376 : $t637, $l45);
$l45 = $t639;
} while (false);
$t640 = __loadI32($l11 + 9416);
$t641 = __loadI64($l11 + 9424);
$l68 = $t641;
$l9 = (($l68 === 0)) ? 437376 : $t640;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t642 = F1025::run($l9, $l68, $l45, $l47, $l34, $l65, $l48);
$t643 = (($t642 & 1) === 0);
if ($t643) { break 1; }
$l46 = $l65;
break 5;
} while (false);
do {
$l34 = __add64($l34, 1);
$t644 = ($l34 === 0);
if ($t644) { break 1; }
$l46 = __add64($l34, $l48);
$t645 = __ltu64($l46, $l34);
if ($t645) { break 3; }
$t646 = !__ltu64($l45, $l46);
if ($t646) { continue 2; }
$l47 = __add64($l47, 1);
$t647 = ($l47 === 0);
if ($t647) { break 4; }
$l34 = 0;
continue 2;
} while (false);
break;
}
F38::run(865874381, 2069);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 2074);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 2084);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1195::run(($l11 + 9416) & 0xFFFFFFFF, $l45, $l47, $l34, $l46, $l48);
do {
$l65 = __add64($l47, $l46);
$t648 = __ltu64($l65, $l47);
if ($t648) { break 1; }
do {
$t649 = __ltu64($l66, $l84);
if ($t649) { break 1; }
$t650 = ($l66 === -1);
if ($t650) { break 4; }
F68::run(($l11 + 712) & 0xFFFFFFFF, $l52, $l66, $l84, 48, 1731748763);
$t651 = __loadI32($l11 + 712);
$l52 = $t651;
$t652 = __loadI64($l11 + 720);
$l84 = $t652;
} while (false);
$l75 = __add64($l75, 1);
$l61 = (__ltu64($l61, $l65)) ? $l65 : $l61;
$l9 = ($l52 + (__mul32((($l66 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI328($l9 + 42, $l6 & 1);
__storeI328($l9 + 41, $l50 & 1);
__storeI328($l9 + 40, $l14);
__storeI32($l9 + 36, $l7);
__storeI32($l9 + 32, $l51);
__storeI64($l9 + 24, $l46);
__storeI64($l9 + 16, $l47);
__storeI64($l9 + 8, $l48);
__storeI64($l9, $l34);
$l66 = __add64($l66, 1);
$t653 = $l53;
if ($t653) { continue 2; }
$l48 = __add64($l34, $l48);
$t654 = __ltu64($l48, $l34);
if ($t654) { break 4; }
$l34 = $l48;
$t655 = __ltu64($l48, $l45);
if ($t655) { continue 2; }
$l47 = __add64($l47, 1);
$t656 = ($l47 === 0);
if ($t656) { break 5; }
$l34 = 0;
continue 2;
} while (false);
break;
}
F38::run(865874381, 2100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 2110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 2134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 2147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1889);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1721);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t657 = __loadI64($l11 + 18560);
$t658 = ($t657 === 0);
if ($t658) { break 2; }
$t659 = __loadI32($l11 + 18544);
$l50 = $t659;
} while (false);
F70::run($l50);
} while (false);
$l65 = 0;
$l34 = $l45;
$l7 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t660 = ($l34 === 0);
if ($t660) { break 2; }
$l34 = __add64($l34, -1);
$t661 = __loadI648U($l7);
$l65 = __add64($l65, ($t661 ^ 1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = (int)(__ltu64(1, $l65));
$l96 = __u64tof((__add64($l65, -1)));
$l4 = $l25 * $l96;
$l50 = 0;
$l34 = 0;
$l67 = 0;
$l53 = 0;
$l59 = 0;
$l56 = 0;
$l44 = 0;
$l43 = 0;
$l55 = 0;
$l60 = 0;
$l28 = 0;
$l75 = 0;
$l57 = 0;
$l58 = 0;
do {
$l97 = (int)(($l45 === 0));
$t662 = $l97;
if ($t662) { break 1; }
$t663 = F721::run($l45, 8, 1731748763);
$l47 = $t663;
$t664 = F721::run($l45, 8, 1731748763);
$l48 = $t664;
$t665 = F721::run($l45, 1, 1731748763);
$l46 = $t665;
F138::run(($l11 + 688) & 0xFFFFFFFF, 0, 0, 0, 1, $l45, 0, 1731748763);
$t666 = __loadI64($l11 + 704);
$l44 = $t666;
$t667 = __loadI32($l11 + 688);
$l43 = $t667;
F138::run(($l11 + 664) & 0xFFFFFFFF, 0, 0, 0, 1, $l45, 0, 1731748763);
$l53 = ($l47 & 0xFFFFFFFF);
$l55 = ($l48 & 0xFFFFFFFF);
$l60 = ($l46 & 0xFFFFFFFF);
$t668 = __loadI64($l11 + 680);
$l75 = $t668;
$t669 = __loadI32($l11 + 664);
$l28 = $t669;
$t670 = F721::run($l45, 1, 1731748763);
$l56 = ($t670 & 0xFFFFFFFF);
$t671 = F721::run($l45, 8, 1731748763);
$l57 = ($t671 & 0xFFFFFFFF);
$t672 = F721::run($l45, 1, 1731748763);
$l59 = ($t672 & 0xFFFFFFFF);
$t673 = F721::run($l45, 8, 1731748763);
$l58 = ($t673 & 0xFFFFFFFF);
$l67 = $l45;
} while (false);
$l10 = ($l7) ? $l4 : (0.0);
$t674 = __loadI64($l11 + 18576);
$l47 = $t674;
$t675 = __loadI32($l11 + 18568);
$l90 = $t675;
$l6 = $l90;
$l7 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t676 = ($l45 === $l34);
if ($t676) { break 1; }
$t677 = ($l47 !== $l34);
if ($t677) { break 2; }
F41::run(865874381, 2281);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t678 = __loadI64($l11 + 18584);
$t679 = ($t678 === 0);
if ($t679) { break 1; }
F70::run($l90);
} while (false);
$l7 = 0;
$l34 = $l45;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t680 = ($l34 === 0);
if ($t680) { break 2; }
do {
$t681 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t682 = $t681;
if ($t682) { break 1; }
$t683 = __loadI328U((($l43 + $l7) & 0xFFFFFFFF));
$t684 = (((($t683 + 4294967295) & 0xFFFFFFFF) & 255) > 3);
if ($t684) { break 6; }
$t685 = __loadI328U((($l60 + $l7) & 0xFFFFFFFF));
$t686 = $t685;
if ($t686) { break 6; }
} while (false);
$l34 = __add64($l34, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t687 = $l97;
if ($t687) { break 1; }
F70::run($l57);
} while (false);
$t688 = ($l44 === 0);
if ($t688) { break 4; }
F70::run($l43);
break 4;
} while (false);
F1717::run(($l11 + 1512) & 0xFFFFFFFF, $l6);
$t689 = __loadI328U($l11 + 1560);
$l54 = $t689;
$t690 = __loadF64($l11 + 1552);
$l17 = $t690;
$t691 = __loadF64($l11 + 1544);
$l4 = $t691;
$t692 = __loadI328U($l11 + 1536);
$l51 = $t692;
$t693 = __loadF64($l11 + 1528);
$l15 = $t693;
$t694 = __loadF64($l11 + 1520);
$l16 = $t694;
$t695 = __loadI328U($l11 + 1512);
$l14 = $t695;
do {
$t696 = __ltu64($l34, $l44);
if ($t696) { break 1; }
F68::run(($l11 + 648) & 0xFFFFFFFF, $l43, $l34, $l44, 1, 1731748763);
$t697 = __loadI32($l11 + 648);
$l43 = $t697;
$t698 = __loadI64($l11 + 656);
$l44 = $t698;
} while (false);
__storeI328((($l43 + $l7) & 0xFFFFFFFF), $l14);
do {
$t699 = __ltu64($l34, $l75);
if ($t699) { break 1; }
F68::run(($l11 + 632) & 0xFFFFFFFF, $l28, $l34, $l75, 1, 1731748763);
$t700 = __loadI32($l11 + 632);
$l28 = $t700;
$t701 = __loadI64($l11 + 640);
$l75 = $t701;
} while (false);
__storeI328((($l28 + $l7) & 0xFFFFFFFF), $l51);
__storeI328((($l56 + $l7) & 0xFFFFFFFF), $l54);
do {
do {
$t702 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t703 = $t702;
if ($t703) { break 1; }
F936::run(($l11 + 616) & 0xFFFFFFFF, $l14, $l16, $l15, 1, $l8);
$t704 = !__ltu64($l34, $l67);
if ($t704) { break 2; }
$t705 = __loadF64($l11 + 624);
$t706 = __loadI64($l11 + 616);
$l15 = (($t706 === 0)) ? (0.0) : $t705;
__storeF64((($l53 + $l50) & 0xFFFFFFFF), $l15);
F936::run(($l11 + 600) & 0xFFFFFFFF, $l51, $l4, $l17, 1, $l8);
$t707 = __loadI64($l11 + 608);
$l46 = $t707;
$t708 = __loadI64($l11 + 600);
$l48 = $t708;
do {
$t709 = (($l54 & 1) === 0);
if ($t709) { break 1; }
__storeF64((($l57 + $l50) & 0xFFFFFFFF), (($l48 === 0)) ? $l4 : (\unpack('e', \pack('q', $l46))[1]));
__storeI328((($l60 + $l7) & 0xFFFFFFFF), 1);
break 2;
} while (false);
do {
$t710 = ($l48 !== 1);
if ($t710) { break 1; }
$t711 = F55::run($l15, \unpack('e', \pack('q', $l46))[1]);
__storeF64((($l55 + $l50) & 0xFFFFFFFF), $t711);
break 2;
} while (false);
do {
$t712 = (($l51 & 255) !== 4);
if ($t712) { break 1; }
__storeI328((($l59 + $l7) & 0xFFFFFFFF), 1);
__storeF64((($l58 + $l50) & 0xFFFFFFFF), (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0));
__storeI328((($l60 + $l7) & 0xFFFFFFFF), 1);
break 2;
} while (false);
__storeI328((($l60 + $l7) & 0xFFFFFFFF), 1);
} while (false);
$l34 = __add64($l34, 1);
$l6 = ($l6 + 64) & 0xFFFFFFFF;
$l50 = ($l50 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(865874381, 2313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l47 = $l66;
$l7 = $l52;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = 0;
do {
$t713 = ($l47 !== 0);
if ($t713) { break 1; }
$l50 = 0;
$l7 = $l9;
$l6 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t714 = ($l45 !== $l34);
if ($t714) { break 1; }
$l68 = 0;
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
$t715 = ($l68 === $l66);
if ($t715) { break 10; }
__copy($__bloodpdfEngineM, ($l11 + 9320) & 0xFFFFFFFF, ($l52 + (__mul32((($l68 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, 48);
$l68 = __add64($l68, 1);
$t716 = __loadI64($l11 + 9328);
$l46 = $t716;
$t717 = __ltu64($l46, 2);
if ($t717) { continue 1; }
$l6 = 0;
$l50 = 1;
$l4 = 0.0;
$l93 = 0;
$t718 = __loadI64($l11 + 9320);
$l47 = $t718;
$l83 = 0;
$l89 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l34 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t719 = ($l46 === $l34);
if ($t719) { break 2; }
$l48 = __add64($l47, $l34);
$t720 = __ltu64($l48, $l47);
if ($t720) { break 3; }
$l34 = __add64($l34, 1);
$t721 = !__ltu64($l48, $l45);
if ($t721) { continue 1; }
$l7 = ($l48 & 0xFFFFFFFF);
$t722 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t723 = $t722;
if ($t723) { continue 1; }
$t724 = !__ltu64($l48, $l67);
if ($t724) { break 5; }
$l51 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
$t725 = __loadF64((($l53 + $l51) & 0xFFFFFFFF));
$l17 = $t725;
do {
do {
$t726 = __loadI328U((($l60 + $l7) & 0xFFFFFFFF));
$t727 = ($t726 !== 1);
if ($t727) { break 1; }
$l51 = ($l56 + $l7) & 0xFFFFFFFF;
$l50 = 0;
$l49 = $l17;
break 2;
} while (false);
$t728 = __loadF64((($l55 + $l51) & 0xFFFFFFFF));
$l49 = $t728;
do {
$l51 = ($l56 + $l7) & 0xFFFFFFFF;
$t729 = __loadI328U($l51);
$t730 = ($t729 === 0);
if ($t730) { break 1; }
$l50 = 0;
break 2;
} while (false);
$t731 = __loadI328U((($l28 + $l7) & 0xFFFFFFFF));
$l14 = (int)((((($t731 + 4294967295) & 0xFFFFFFFF) & 255) < 3));
$l16 = ($l14) ? ($l16 + $l49) : $l16;
$l50 = $l14 & $l50;
} while (false);
$l14 = ($l59 + $l7) & 0xFFFFFFFF;
$l91 = 1;
$l48 = 1;
do {
$t732 = __loadI328U((($l43 + $l7) & 0xFFFFFFFF));
$l54 = $t732;
$t733 = ($l54 === 0);
if ($t733) { break 1; }
$l48 = 1;
$t734 = ($l54 === 5);
if ($t734) { break 1; }
$l48 = ((int)(($l54 === 6)));
} while (false);
$t735 = __loadI328U($l14);
$l14 = $t735;
do {
$t736 = __loadI328U($l51);
$t737 = $t736;
if ($t737) { break 1; }
$t738 = __loadI328U((($l28 + $l7) & 0xFFFFFFFF));
$l7 = $t738;
$t739 = ($l7 === 0);
if ($t739) { break 1; }
$t740 = ($l7 === 5);
if ($t740) { break 1; }
$l91 = ((int)(($l7 === 6)));
} while (false);
$l89 = __add64($l89, 1);
$l6 = $l14 | $l6;
$l4 = $l4 + $l17;
$l15 = $l15 + $l49;
$l93 = __add64($l48, $l93);
$l83 = __add64($l83, $l91);
continue 1;
}
} while (false);
$t741 = (($l93 | $l83) === 0);
if ($t741) { continue 2; }
F1782::run(($l11 + 552) & 0xFFFFFFFF, $l1, $l2, ($l11 + 9320) & 0xFFFFFFFF, $l8, ($l11 + 15400) & 0xFFFFFFFF, ($l11 + 15376) & 0xFFFFFFFF);
$l17 = (__ltu64(1, $l89)) ? ($l25 * (__u64tof((__add64($l89, -1))))) : (0.0);
$t742 = __loadF64($l11 + 568);
$l49 = $t742;
$t743 = __loadF64($l11 + 560);
$l98 = $t743;
do {
$t744 = (($l50 & 1) === 0);
if ($t744) { break 1; }
do {
$t745 = __loadI328U($l11 + 9360);
$t746 = $t745;
if ($t746) { break 1; }
$t747 = __loadI64($l1 + 264);
$t748 = __loadI32($l11 + 9356);
$l7 = $t748;
$t749 = !__ltu64($l7, $t747);
if ($t749) { break 6; }
$t750 = __loadI32($l1 + 256);
$t751 = __loadI328U((((($t750 + (__mul32($l7, 2936))) & 0xFFFFFFFF) + 1384) & 0xFFFFFFFF));
$t752 = $t751;
if ($t752) { break 2; }
} while (false);
$t753 = F54::run($l49, $l16 + $l17);
$l49 = $t753;
} while (false);
do {
$l4 = $l49 - ($l4 + $l17);
$t754 = ($l4 < (0.0));
if ($t754) { break 1; }
$t755 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807));
if ($t755) { break 1; }
$t756 = ($l93 === 0);
if ($t756) { break 1; }
$l4 = (($l4 > (0.0))) ? $l4 : (0.0);
$t757 = (((int)(($l4 > (0.001)))) === 0);
if ($t757) { break 1; }
$l4 = __fdiv($l4, (__u64tof($l93)));
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t758 = ($l46 === $l34);
if ($t758) { break 2; }
$l48 = __add64($l47, $l34);
$t759 = __ltu64($l48, $l47);
if ($t759) { break 7; }
do {
$t760 = !__ltu64($l48, $l45);
if ($t760) { break 1; }
$l7 = ($l48 & 0xFFFFFFFF);
$t761 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t762 = $t761;
if ($t762) { break 1; }
$t763 = __loadI328U((($l43 + $l7) & 0xFFFFFFFF));
$t764 = (((($t763 + 4294967295) & 0xFFFFFFFF) & 255) < 4);
if ($t764) { break 1; }
$t765 = !__ltu64($l48, $l67);
if ($t765) { break 9; }
$l7 = ($l53 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t766 = __loadF64($l7);
__storeF64($l7, $l4 + $t766);
} while (false);
$l34 = __add64($l34, 1);
continue 1;
}
} while (false);
$t767 = ($l6 | ((int)(($l83 === 0)))) & 1;
if ($t767) { continue 2; }
$l4 = $l98 - ($l15 + $l17);
$t768 = (((int)(($l4 > (0.001)))) === 0);
if ($t768) { continue 2; }
$t769 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807));
if ($t769) { continue 2; }
$l15 = __fdiv($l4, (__u64tof($l83)));
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t770 = ($l46 === $l34);
if ($t770) { continue 3; }
$l48 = __add64($l47, $l34);
$t771 = __ltu64($l48, $l47);
if ($t771) { break 8; }
do {
$t772 = !__ltu64($l48, $l45);
if ($t772) { break 1; }
$l7 = ($l48 & 0xFFFFFFFF);
$t773 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t774 = $t773;
if ($t774) { break 1; }
$t775 = __loadI328U((($l56 + $l7) & 0xFFFFFFFF));
$l6 = $t775;
do {
$t776 = __loadI328U((($l28 + $l7) & 0xFFFFFFFF));
$t777 = (((($t776 + 4294967291) & 0xFFFFFFFF) & 255) < 252);
if ($t777) { break 1; }
$t778 = (($l6 & 1) === 0);
if ($t778) { break 2; }
} while (false);
$l50 = $l55;
do {
$l51 = ($l60 + $l7) & 0xFFFFFFFF;
$t779 = __loadI328U($l51);
$t780 = ($t779 !== 1);
if ($t780) { break 1; }
$l50 = $l53;
$t781 = !__ltu64($l48, $l67);
if ($t781) { break 11; }
} while (false);
$l7 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
$t782 = __loadF64((($l50 + $l7) & 0xFFFFFFFF));
$l4 = $t782;
do {
do {
$t783 = (($l6 & 1) === 0);
if ($t783) { break 1; }
$t784 = !__ltu64($l48, $l67);
if ($t784) { break 13; }
$t785 = __loadF64((($l53 + $l7) & 0xFFFFFFFF));
$t786 = __loadF64((($l57 + $l7) & 0xFFFFFFFF));
$t787 = F55::run($t785, $t786);
$t788 = F54::run($l15 + $l4, $t787);
$l4 = $t788;
break 2;
} while (false);
$l4 = $l15 + $l4;
} while (false);
$t789 = !__ltu64($l48, $l67);
if ($t789) { break 12; }
$t790 = __loadF64((($l53 + $l7) & 0xFFFFFFFF));
$t791 = F55::run($t790, $l4);
__storeF64((($l55 + $l7) & 0xFFFFFFFF), $t791);
__storeI328($l51, 0);
} while (false);
$l34 = __add64($l34, 1);
continue 1;
}
} while (false);
break;
}
F38::run(865874381, 2689);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 2721);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 2850);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 2893);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 2929);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 2964);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3004);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3020);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3035);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l57);
$t792 = ($l44 === 0);
if ($t792) { break 6; }
F70::run($l43);
break 6;
} while (false);
do {
do {
$t793 = __loadI328U($l7);
$t794 = $t793;
if ($t794) { break 1; }
$t795 = __loadI328U($l6);
$t796 = $t795;
if ($t796) { break 1; }
$t797 = !__ltu64($l34, $l67);
if ($t797) { break 2; }
$l51 = ($l55 + $l50) & 0xFFFFFFFF;
$t798 = __loadF64($l51);
$t799 = __loadF64((($l53 + $l50) & 0xFFFFFFFF));
$l4 = $t799;
$t800 = (((int)(($t798 < $l4))) === 0);
if ($t800) { break 1; }
__storeF64($l51, $l4);
} while (false);
$l34 = __add64($l34, 1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l50 = ($l50 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(865874381, 2640);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 9368) & 0xFFFFFFFF, $l7, 48);
do {
do {
$t801 = __loadI64($l11 + 9376);
$t802 = ($t801 !== 1);
if ($t802) { break 1; }
$t803 = __loadI64($l11 + 9368);
$l34 = $t803;
$t804 = !__ltu64($l34, $l45);
if ($t804) { break 1; }
$l6 = ($l34 & 0xFFFFFFFF);
$t805 = __loadI328U((($l9 + $l6) & 0xFFFFFFFF));
$t806 = $t805;
if ($t806) { break 1; }
$t807 = __loadI328U((($l43 + $l6) & 0xFFFFFFFF));
$l51 = $t807;
$t808 = __loadI328U((($l28 + $l6) & 0xFFFFFFFF));
$l50 = $t808;
$l14 = 1;
do {
$l54 = ($l56 + $l6) & 0xFFFFFFFF;
$t809 = __loadI328U($l54);
$t810 = $t809;
if ($t810) { break 1; }
$t811 = ($l50 === 0);
if ($t811) { break 1; }
$t812 = ($l50 === 5);
if ($t812) { break 1; }
$l14 = (int)(($l50 === 6));
$t813 = $l14;
if ($t813) { break 1; }
$t814 = (((97 >> ($l51 & 31)) & 1) === 0);
if ($t814) { break 2; }
} while (false);
F1782::run(($l11 + 576) & 0xFFFFFFFF, $l1, $l2, ($l11 + 9368) & 0xFFFFFFFF, $l8, ($l11 + 15400) & 0xFFFFFFFF, ($l11 + 15376) & 0xFFFFFFFF);
$t815 = __loadF64($l11 + 584);
$l15 = $t815;
$t816 = __loadF64($l11 + 576);
$l16 = $t816;
do {
do {
do {
do {
do {
$t817 = $l51;
if ($t817 === 0) { break 2; } elseif ($t817 === 1) { break 5; } elseif ($t817 === 2) { break 5; } elseif ($t817 === 3) { break 5; } elseif ($t817 === 4) { break 5; } elseif ($t817 === 5) { break 1; } elseif ($t817 === 6) { break 3; } else { break 5; }
} while (false);
$l4 = $l16;
$t818 = __ltu64($l34, $l67);
if ($t818) { break 3; }
F41::run(865874381, 2511);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t819 = __loadF64($l11 + 592);
$l4 = $t819;
do {
$t820 = __loadI328U($l54);
$t821 = $t820;
if ($t821) { break 1; }
$t822 = ((($l50 + 4294967292) & 0xFFFFFFFF) < 4294967293);
if ($t822) { break 1; }
$t823 = __loadI328U((($l60 + $l6) & 0xFFFFFFFF));
$t824 = $t823 & 1;
if ($t824) { break 1; }
do {
$t825 = __loadI328U($l11 + 9408);
$t826 = $t825;
if ($t826) { break 1; }
$t827 = __loadI64($l1 + 264);
$t828 = __loadI32($l11 + 9404);
$l51 = $t828;
$t829 = !__ltu64($l51, $t827);
if ($t829) { break 7; }
$t830 = __loadI32($l1 + 256);
$t831 = __loadI328U((((($t830 + (__mul32($l51, 2936))) & 0xFFFFFFFF) + 1384) & 0xFFFFFFFF));
$t832 = $t831;
if ($t832) { break 2; }
} while (false);
$t833 = __loadF64((($l55 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t834 = F54::run($l4, $t833);
$l4 = $t834;
} while (false);
$t835 = __ltu64($l34, $l67);
if ($t835) { break 2; }
F41::run(865874381, 2559);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l15;
$t836 = !__ltu64($l34, $l67);
if ($t836) { break 6; }
} while (false);
$l51 = ($l53 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t837 = __loadF64($l51);
$t838 = F55::run($t837, $l4);
__storeF64($l51, $t838);
} while (false);
$t839 = ($l14 === 0);
if ($t839) { break 1; }
do {
do {
$t840 = __loadI328U($l54);
$t841 = ($t840 !== 1);
if ($t841) { break 1; }
$t842 = __loadF64((($l57 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t843 = F55::run($l16, $t842);
$t844 = F54::run($l15, $t843);
$l4 = $t844;
break 2;
} while (false);
$l4 = (($l50 === 5)) ? $l16 : $l15;
} while (false);
$l50 = ($l55 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$l6 = ($l60 + $l6) & 0xFFFFFFFF;
$t845 = __loadI328U($l6);
$t846 = ($t845 !== 1);
if ($t846) { break 1; }
__storeF64($l50, $l4);
__storeI328($l6, 0);
break 2;
} while (false);
$t847 = __loadF64($l50);
$t848 = F55::run($t847, $l4);
__storeF64($l50, $t848);
} while (false);
$l47 = __add64($l47, -1);
$l7 = ($l7 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(865874381, 2538);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 2572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = 0;
$l7 = 0;
$l6 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t849 = ($l45 === $l34);
if ($t849) { break 2; }
do {
$t850 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t851 = $t850;
if ($t851) { break 1; }
$t852 = __loadI328U((($l59 + $l7) & 0xFFFFFFFF));
$t853 = $t852;
if ($t853) { break 1; }
do {
$l50 = ($l60 + $l7) & 0xFFFFFFFF;
$t854 = __loadI328U($l50);
$t855 = $t854;
if ($t855) { break 1; }
$t856 = !__ltu64($l34, $l67);
if ($t856) { break 5; }
$t857 = __loadF64((($l55 + $l6) & 0xFFFFFFFF));
$t858 = __loadF64((($l53 + $l6) & 0xFFFFFFFF));
$t859 = (((int)(($t857 < $t858))) === 0);
if ($t859) { break 2; }
} while (false);
$t860 = !__ltu64($l34, $l67);
if ($t860) { break 5; }
$t861 = __loadF64((($l53 + $l6) & 0xFFFFFFFF));
__storeF64((($l55 + $l6) & 0xFFFFFFFF), $t861);
__storeI328($l50, 0);
} while (false);
$l34 = __add64($l34, 1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t862 = ($l45 === 0);
if ($t862) { break 3; }
F70::run($l60);
break 3;
} while (false);
F41::run(865874381, 3070);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3078);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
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
do {
do {
$t863 = ($l14 === 32);
if ($t863) { break 1; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l34 = 0;
$l48 = 0;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l34 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l6;
$l47 = $l34;
$t864 = ($l45 === $l47);
if ($t864) { break 2; }
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l34 = __add64($l47, 1);
$t865 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t866 = $t865;
if ($t866) { continue 1; }
break;
}
$t867 = !__ltu64($l47, $l67);
if ($t867) { break 7; }
$l6 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
$t868 = __loadF64((($l53 + $l6) & 0xFFFFFFFF));
$l15 = $t868;
$l4 = $l4 + $l15;
$t869 = __loadI328U((($l59 + $l7) & 0xFFFFFFFF));
$t870 = ($t869 === 1);
if ($t870) { continue 2; }
$t871 = __loadF64((($l55 + $l6) & 0xFFFFFFFF));
$t872 = (((int)(($t871 > ($l15 + (0.001))))) === 0);
if ($t872) { continue 2; }
$l48 = __add64($l48, 1);
continue 2;
} while (false);
break;
}
$l4 = $l8 - $l4;
$t873 = ($l4 <= (0.001));
if ($t873) { break 1; }
$t874 = ($l48 !== 0);
if ($t874) { break 2; }
} while (false);
$t875 = $l97;
if ($t875) { break 3; }
break 6;
} while (false);
$l16 = __fdiv($l4, (__u64tof($l48)));
$l54 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l50 = ($l34 & 0xFFFFFFFF);
$l7 = ($l9 + $l50) & 0xFFFFFFFF;
$l6 = ($l59 + $l50) & 0xFFFFFFFF;
$l51 = ($l50 << (3 & 31)) & 0xFFFFFFFF;
$l50 = ($l53 + $l51) & 0xFFFFFFFF;
$l51 = ($l55 + $l51) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t876 = ($l45 === $l34);
if ($t876) { break 2; }
$l47 = __add64($l34, 1);
do {
do {
$t877 = __loadI328U($l7);
$t878 = $t877;
if ($t878) { break 1; }
$t879 = __loadI328U($l6);
$t880 = $t879;
if ($t880) { break 1; }
$t881 = !__ltu64($l34, $l67);
if ($t881) { break 9; }
$t882 = __loadF64($l51);
$l15 = $t882;
$t883 = __loadF64($l50);
$l4 = $t883;
$t884 = ($l15 > ($l4 + (0.001)));
if ($t884) { break 2; }
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l50 = ($l50 + 8) & 0xFFFFFFFF;
$l51 = ($l51 + 8) & 0xFFFFFFFF;
$l34 = $l47;
continue 2;
} while (false);
break;
}
$t885 = F54::run($l16, $l15 - $l4);
__storeF64($l50, $t885 + $l4);
$l54 = 1;
$l34 = $l47;
continue 2;
} while (false);
break;
}
$t886 = $l54 & 1;
if ($t886) { continue 1; }
break;
}
$t887 = ($l45 !== 0);
if ($t887) { break 4; }
} while (false);
F1732::run($l53, $l67, 437376, $l45, 437376, $l45, 437376, $l45, $l8, $l10);
$t888 = ($l32 >= 2);
if ($t888) { break 4; }
break 5;
} while (false);
F41::run(865874381, 3110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l55);
F1732::run($l53, $l67, $l59, $l45, $l58, $l45, $l9, $l45, $l8, $l10);
F70::run($l58);
F70::run($l59);
$t889 = ($l32 <= 1);
if ($t889) { break 2; }
F70::run($l56);
} while (false);
$t890 = ($l75 === 0);
if ($t890) { break 3; }
break 2;
} while (false);
$l34 = 0;
$l48 = 0;
$l4 = $l10;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l34 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l6;
$l47 = $l34;
$t891 = ($l45 === $l47);
if ($t891) { break 2; }
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l34 = __add64($l47, 1);
$t892 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t893 = $t892;
if ($t893) { continue 1; }
break;
}
$t894 = !__ltu64($l47, $l67);
if ($t894) { break 3; }
$t895 = __loadF64((($l53 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t895;
$t896 = __loadI328U((($l56 + $l7) & 0xFFFFFFFF));
$t897 = ($t896 === 1);
if ($t897) { continue 2; }
$t898 = __loadI328U((($l28 + $l7) & 0xFFFFFFFF));
$l48 = __add64($l48, (((int)(($t898 === 0)))));
continue 2;
} while (false);
break;
}
do {
do {
do {
$t899 = ($l48 === 0);
if ($t899) { break 1; }
$t900 = (((int)(($l8 > ($l4 + (0.001))))) === 0);
if ($t900) { break 2; }
$l4 = __fdiv(($l8 - $l4), (__u64tof($l48)));
$l34 = 0;
$l7 = $l9;
$l6 = $l56;
$l50 = $l28;
$l51 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t901 = ($l45 === $l34);
if ($t901) { break 4; }
do {
$t902 = __loadI328U($l7);
$t903 = $t902;
if ($t903) { break 1; }
$t904 = __loadI328U($l6);
$t905 = $t904;
if ($t905) { break 1; }
$t906 = __loadI328U($l50);
$t907 = $t906;
if ($t907) { break 1; }
$t908 = !__ltu64($l34, $l67);
if ($t908) { break 7; }
$t909 = __loadF64($l51);
__storeF64($l51, $l4 + $t909);
} while (false);
$l34 = __add64($l34, 1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l50 = ($l50 + 1) & 0xFFFFFFFF;
$l51 = ($l51 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t910 = $l97;
if ($t910) { break 1; }
F70::run($l56);
} while (false);
$t911 = (((int)(($l75 === 0))) === 0);
if ($t911) { break 5; }
break 6;
} while (false);
do {
$t912 = $l97;
if ($t912) { break 1; }
F70::run($l56);
} while (false);
$t913 = (((int)(($l75 === 0))) === 0);
if ($t913) { break 4; }
break 5;
} while (false);
do {
$t914 = $l97;
if ($t914) { break 1; }
F70::run($l56);
} while (false);
$t915 = (((int)(($l75 === 0))) === 0);
if ($t915) { break 3; }
break 4;
} while (false);
F41::run(865874381, 3248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l28);
} while (false);
$l34 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l34 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l6;
$l47 = $l34;
$t916 = ($l45 === $l47);
if ($t916) { break 2; }
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l34 = __add64($l47, 1);
$t917 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t918 = $t917;
if ($t918) { continue 1; }
break;
}
$t919 = !__ltu64($l47, $l67);
if ($t919) { break 3; }
$t920 = __loadF64((($l53 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $l10 + $t920;
continue 2;
} while (false);
break;
}
$l15 = 0.0;
$l4 = $l8 - $l10;
$l16 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
do {
do {
do {
do {
do {
$t921 = $l32;
if ($t921 === 0) { break 4; } elseif ($t921 === 1) { break 4; } elseif ($t921 === 2) { break 4; } elseif ($t921 === 3) { break 10; } elseif ($t921 === 4) { break 4; } elseif ($t921 === 5) { break 10; } elseif ($t921 === 6) { break 1; } elseif ($t921 === 7) { break 2; } elseif ($t921 === 8) { break 3; } elseif ($t921 === 9) { break 5; } else { break 4; }
} while (false);
$l4 = $l4 * (0.5);
break 9;
} while (false);
$l4 = 0.0;
$t922 = __ltu64(1, $l65);
if ($t922) { break 7; }
break 5;
} while (false);
$t923 = (((int)(($l65 === 0))) === 0);
if ($t923) { break 5; }
} while (false);
$l4 = 0.0;
break 3;
} while (false);
$l4 = __fdiv($l16, (__u64tof((__add64($l65, 1)))));
$l15 = $l4;
break 5;
} while (false);
F41::run(865874381, 3331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0.0;
break 3;
} while (false);
$l15 = __fdiv($l16, (__u64tof($l65)));
$l4 = $l15 * (0.5);
break 2;
} while (false);
$l15 = __fdiv($l16, $l96);
} while (false);
do {
do {
$t924 = ($l97 === 0);
if ($t924) { break 1; }
$l74 = 0;
$l56 = 0;
break 2;
} while (false);
F138::run(($l11 + 528) & 0xFFFFFFFF, 0, 0, 0, 8, $l45, 0, 1731748763);
$t925 = __loadI32($l11 + 528);
$l56 = $t925;
$t926 = __loadI64($l11 + 544);
$l74 = $t926;
} while (false);
$l16 = $l25 + $l15;
$t927 = __loadF64($l11 + 18728);
$t928 = __loadF64($l11 + 18760);
$l15 = $t927 + $t928;
do {
do {
$t929 = (($l27 & 255) === 0);
if ($t929) { break 1; }
$l4 = ($l8 + $l15) - $l4;
$l34 = 0;
$l48 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l34 & 0xFFFFFFFF);
$l6 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t930 = ($l45 === $l34);
if ($t930) { break 4; }
$l47 = __add64($l34, 1);
do {
$t931 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t932 = ($t931 !== 1);
if ($t932) { break 1; }
do {
$t933 = __ltu64($l34, $l74);
if ($t933) { break 1; }
F68::run(($l11 + 464) & 0xFFFFFFFF, $l56, $l34, $l74, 8, 1731748763);
$t934 = __loadI32($l11 + 464);
$l56 = $t934;
$t935 = __loadI64($l11 + 472);
$l74 = $t935;
} while (false);
__storeF64((($l56 + $l6) & 0xFFFFFFFF), $l4);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l34 = $l47;
continue 2;
} while (false);
break;
}
do {
$t936 = !__ltu64($l34, $l67);
if ($t936) { break 1; }
$l7 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
$t937 = __loadF64((($l53 + $l7) & 0xFFFFFFFF));
$l4 = ((($l48 === 0)) ? $l4 : ($l4 - $l16)) - $t937;
do {
$t938 = __ltu64($l34, $l74);
if ($t938) { break 1; }
F68::run(($l11 + 480) & 0xFFFFFFFF, $l56, $l34, $l74, 8, 1731748763);
$t939 = __loadI32($l11 + 480);
$l56 = $t939;
$t940 = __loadI64($l11 + 488);
$l74 = $t940;
} while (false);
__storeF64((($l56 + $l7) & 0xFFFFFFFF), $l4);
$l48 = __add64($l48, 1);
$l34 = $l47;
continue 2;
} while (false);
break;
}
F41::run(865874381, 3444);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l4 + $l15;
$l34 = 0;
$l48 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l34 & 0xFFFFFFFF);
$l6 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t941 = ($l45 === $l34);
if ($t941) { break 3; }
$l47 = __add64($l34, 1);
do {
$t942 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t943 = ($t942 !== 1);
if ($t943) { break 1; }
do {
$t944 = __ltu64($l34, $l74);
if ($t944) { break 1; }
F68::run(($l11 + 496) & 0xFFFFFFFF, $l56, $l34, $l74, 8, 1731748763);
$t945 = __loadI32($l11 + 496);
$l56 = $t945;
$t946 = __loadI64($l11 + 504);
$l74 = $t946;
} while (false);
__storeF64((($l56 + $l6) & 0xFFFFFFFF), $l4);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l34 = $l47;
continue 2;
} while (false);
break;
}
$l4 = (($l48 === 0)) ? $l4 : ($l16 + $l4);
do {
$t947 = __ltu64($l34, $l74);
if ($t947) { break 1; }
F68::run(($l11 + 512) & 0xFFFFFFFF, $l56, $l34, $l74, 8, 1731748763);
$t948 = __loadI32($l11 + 512);
$l56 = $t948;
$t949 = __loadI64($l11 + 520);
$l74 = $t949;
} while (false);
$l7 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
__storeF64((($l56 + $l7) & 0xFFFFFFFF), $l4);
do {
$t950 = !__ltu64($l34, $l67);
if ($t950) { break 1; }
$l48 = __add64($l48, 1);
$t951 = __loadF64((($l53 + $l7) & 0xFFFFFFFF));
$l4 = $l4 + $t951;
$l34 = $l47;
continue 2;
} while (false);
break;
}
F41::run(865874381, 3493);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l43 = 0;
$l91 = 0;
$l90 = 0;
$l88 = 0;
do {
$l99 = (int)(($l66 === 0));
$t952 = $l99;
if ($t952) { break 1; }
F138::run(($l11 + 440) & 0xFFFFFFFF, 0, 0, 0, 112, $l66, 0, 1731748763);
$t953 = __loadI64($l11 + 456);
$l91 = $t953;
$t954 = __loadI32($l11 + 440);
$l43 = $t954;
F138::run(($l11 + 416) & 0xFFFFFFFF, 0, 0, 0, 8, $l66, 0, 1731748763);
$t955 = __loadI32($l11 + 416);
$l90 = $t955;
$t956 = __loadI64($l11 + 432);
$l88 = $t956;
} while (false);
$l54 = ($l11 + 6072) & 0xFFFFFFFF;
$l44 = 0;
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
$t957 = ($l44 === $l66);
if ($t957) { break 1; }
$l75 = __add64($l44, 1);
$l51 = ($l44 & 0xFFFFFFFF);
$l7 = ($l52 + (__mul32($l51, 48))) & 0xFFFFFFFF;
$t958 = __loadI328U($l7 + 42);
$l59 = $t958;
$t959 = __loadI328U($l7 + 41);
$l55 = $t959;
$t960 = __loadI328U($l7 + 40);
$l14 = $t960;
$t961 = __loadI32($l7 + 36);
$l6 = $t961;
$t962 = __loadI32($l7 + 32);
$l50 = $t962;
$t963 = __loadI64($l7 + 8);
$l46 = $t963;
$t964 = __loadI64($l7);
$l47 = $t964;
$l4 = 0.0;
$l65 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t965 = ($l46 === $l34);
if ($t965) { break 3; }
$l48 = __add64($l47, $l34);
$t966 = __ltu64($l48, $l47);
if ($t966) { break 6; }
$l34 = __add64($l34, 1);
$t967 = !__ltu64($l48, $l45);
if ($t967) { continue 1; }
$l7 = ($l48 & 0xFFFFFFFF);
$t968 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t969 = $t968;
if ($t969) { continue 1; }
$t970 = !__ltu64($l48, $l67);
if ($t970) { break 7; }
$l65 = __add64($l65, 1);
$t971 = __loadF64((($l53 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t971;
continue 1;
}
} while (false);
do {
$t972 = __loadI64($l11 + 15392);
$t973 = ($t972 < 1);
if ($t973) { break 1; }
F61::run(($l11 + 15376) & 0xFFFFFFFF);
} while (false);
do {
$t974 = __loadI64($l11 + 15416);
$t975 = ($t974 < 1);
if ($t975) { break 1; }
F61::run(($l11 + 15400) & 0xFFFFFFFF);
} while (false);
$t976 = ($l61 !== 0);
if ($t976) { break 2; }
$l7 = 0;
$l50 = 0;
$t977 = $l42 & 1;
if ($t977) { break 3; }
break 18;
} while (false);
$l15 = (__ltu64(1, $l65)) ? ($l4 + ($l16 * (__u64tof((__add64($l65, -1)))))) : $l4;
do {
$t978 = __ltu64($l44, $l88);
if ($t978) { break 1; }
F68::run(($l11 + 400) & 0xFFFFFFFF, $l90, $l44, $l88, 8, 1731748763);
$t979 = __loadI32($l11 + 400);
$l90 = $t979;
$t980 = __loadI64($l11 + 408);
$l88 = $t980;
} while (false);
__storeF64((($l90 + (($l51 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
do {
$t981 = (($l14 & 1) === 0);
if ($t981) { break 1; }
$t982 = __loadI64($l1 + 264);
$t983 = !__ltu64($l6, $t982);
if ($t983) { break 6; }
__storeI64($l11 + 9296, 0);
__storeI64($l11 + 9304, 0);
__storeI64($l11 + 9312, 0);
$t984 = __loadI32($l1 + 256);
$l7 = $t984;
F1225::run(($l11 + 336) & 0xFFFFFFFF, $l19, $l50);
$t985 = __loadI64($l11 + 352);
__storeI64($l11 + 9288, $t985);
$t986 = __loadI64($l11 + 344);
__storeI64($l11 + 9280, $t986);
$t987 = __loadI64($l11 + 336);
__storeI64($l11 + 9272, $t987);
$t988 = __loadI64($l1 + 1512);
$t989 = !__ltu64($l50, $t988);
if ($t989) { break 7; }
$t990 = __loadI32($l1 + 1504);
$t991 = __loadI32((($t990 + (__mul32($l50, 28))) & 0xFFFFFFFF) + 20);
F1142::run(($l11 + 9296) & 0xFFFFFFFF, $l2, ($l11 + 9272) & 0xFFFFFFFF, ($l7 + (__mul32($l6, 2936))) & 0xFFFFFFFF, $l6, $t991, ($l11 + 18648) & 0xFFFFFFFF);
do {
$t992 = __loadI64($l11 + 9288);
$t993 = ($t992 < 1);
if ($t993) { break 1; }
F61::run(($l11 + 9272) & 0xFFFFFFFF);
} while (false);
$t994 = __loadI64($l11 + 9312);
__storeI64($l11 + 1528, $t994);
$t995 = __loadI64($l11 + 9304);
__storeI64($l11 + 1520, $t995);
$t996 = __loadI64($l11 + 9296);
__storeI64($l11 + 1512, $t996);
$l4 = 1.0;
do {
$t997 = ($l15 < (1.0));
if ($t997) { break 1; }
$l34 = \unpack('q', \pack('e', $l15))[1];
$t998 = __ltu64(9218868437227405312, ($l34 & 9223372036854775807));
if ($t998) { break 1; }
$l4 = (($l15 > (1.0))) ? $l15 : (\unpack('e', \pack('q', ($l34 & 4607182418800017408)))[1]);
} while (false);
F1523::run(($l11 + 9240) & 0xFFFFFFFF, $l1, $l2, ($l11 + 1512) & 0xFFFFFFFF, 0.0, 0.0, $l4, $l6);
$t999 = __loadI64($l11 + 9256);
__storeI64($l54 + 16, $t999);
$t1000 = __loadI64($l11 + 9248);
__storeI64($l54 + 8, $t1000);
$t1001 = __loadI64($l11 + 9240);
__storeI64($l54, $t1001);
__storeI64($l11 + 6040, 0);
__storeI64($l11 + 6048, 0);
__storeI64($l11 + 6136, 3940649673949184);
__storeI64($l11 + 6128, -4294967296);
__storeI32($l11 + 6124, $l6);
__storeI32($l11 + 6120, 0);
__storeI64($l11 + 6096, -4167731427214848790);
__storeF64($l11 + 6056, $l15);
__storeI64($l11 + 9240, 0);
__storeI64($l11 + 9248, 0);
__storeI64($l11 + 9256, 0);
$t1002 = __loadF64($l11 + 9264);
__storeF64($l11 + 6064, $t1002);
__storeI64($l11 + 6112, -4167731427214848790);
__storeI64($l11 + 6104, 0);
break 11;
} while (false);
$t1003 = __loadI64($l1 + 264);
$l48 = $t1003;
$l34 = $l6;
$t1004 = $l55 & 1;
if ($t1004) { break 8; }
$t1005 = __ltu64($l34, $l48);
if ($t1005) { break 9; }
F41::run(865874381, 3746);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1006 = F721::run($l61, 1, 1731748763);
$l7 = ($t1006 & 0xFFFFFFFF);
$t1007 = (($l42 & 1) === 0);
if ($t1007) { break 16; }
$t1008 = F721::run($l61, 1, 1731748763);
$l50 = ($t1008 & 0xFFFFFFFF);
} while (false);
$l34 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1009 = ($l34 !== $l66);
if ($t1009) { break 1; }
$l51 = ($l39 + (($l87 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l34 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1010 = ($l61 === $l34);
if ($t1010) { break 4; }
do {
$t1011 = __ltu64($l34, $l86);
if ($t1011) { break 1; }
$t1012 = !__ltu64((__add64($l87, $l34)), $l40);
if ($t1012) { break 1; }
$t1013 = __loadI328U((($l51 + $l6) & 0xFFFFFFFF));
$t1014 = ($t1013 !== 1);
if ($t1014) { break 1; }
$t1015 = __loadI328U((($l50 + $l6) & 0xFFFFFFFF));
$t1016 = $t1015;
if ($t1016) { break 1; }
__storeI328((($l7 + $l6) & 0xFFFFFFFF), 1);
} while (false);
$l34 = __add64($l34, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l65 = __add64($l34, 1);
$l6 = ($l52 + (__mul32((($l34 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t1017 = __loadI64($l6 + 24);
$l46 = $t1017;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1018 = ($l46 !== $l34);
if ($t1018) { break 1; }
$l34 = $l65;
continue 3;
} while (false);
$t1019 = __loadI64($l6 + 16);
$l48 = $t1019;
$l47 = __add64($l48, $l34);
$t1020 = __ltu64($l47, $l48);
if ($t1020) { break 8; }
do {
$t1021 = !__ltu64($l47, $l61);
if ($t1021) { break 1; }
__storeI328((($l50 + (($l47 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
} while (false);
$l34 = __add64($l34, 1);
continue 1;
}
break;
}
} while (false);
do {
$t1022 = ($l61 === 0);
if ($t1022) { break 1; }
F70::run($l50);
} while (false);
$t1023 = ($l41 === 0);
if ($t1023) { break 17; }
break 16;
} while (false);
F38::run(865874381, 3528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3546);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3578);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3602);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 4076);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1024 = !__ltu64($l34, $l48);
if ($t1024) { break 1; }
$t1025 = __loadI32($l1 + 256);
$l7 = ($t1025 + (__mul32($l6, 2936))) & 0xFFFFFFFF;
F150::run(($l11 + 9208) & 0xFFFFFFFF, $l7, $l15);
$l4 = 0.0;
$l14 = 0;
do {
$t1026 = __loadI328U((($l7 + 1336) & 0xFFFFFFFF));
$t1027 = $t1026;
if ($t1027) { break 1; }
$t1028 = __loadI328U((($l7 + 1552) & 0xFFFFFFFF));
$t1029 = (($t1028 & 255) === 0);
if ($t1029) { break 1; }
$t1030 = __loadI328U((($l7 + 1504) & 0xFFFFFFFF));
$t1031 = (($t1030 & 255) === 0);
if ($t1031) { break 1; }
$t1032 = __loadI328U($l7 + 2906);
$l55 = $t1032;
$t1033 = ((((((($l55 === 5)) ? $l31 : $l55) + 4294967294) & 0xFFFFFFFF) & 255) < 3);
if ($t1033) { break 1; }
F148::run(($l11 + 1512) & 0xFFFFFFFF, $l7, $l15);
$t1034 = __loadF64($l11 + 1536);
$l4 = $t1034;
$t1035 = __loadF64($l11 + 1520);
$l17 = $t1035;
F149::run(($l11 + 1512) & 0xFFFFFFFF, $l7);
$t1036 = __loadF64($l11 + 1536);
$l25 = $t1036;
$t1037 = __loadF64($l11 + 1520);
$l98 = $t1037;
$l10 = (($l4 + $l17) + $l25) + $l98;
$t1038 = __loadF64($l11 + 9232);
$t1039 = __loadF64($l11 + 9216);
$l49 = (($l15 - $t1038) - $t1039) - $l10;
$t1040 = F945::run($l7, (($l49 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l49))[1]) & 9223372036854775807))) ? (0.0) : $l49) : (0.0), $l15, $l17, $l4, $l98, $l25);
$l4 = $l10 + $t1040;
$l14 = 1;
} while (false);
do {
do {
do {
$t1041 = (($l59 & 1) === 0);
if ($t1041) { break 1; }
__storeI32($l11 + 2740, 0);
$t1042 = __loadI64($l11 + 15416);
$l34 = $t1042;
$l7 = (int)(($l34 === 0));
__storeI64($l11 + 2752, ($l7) ? 0 : -5764607523034234880);
$t1043 = __loadI32($l11 + 15400);
$l55 = (int)(($l34 < -6917529027641081856));
__storeI32($l11 + 2736, ($l55) ? (($l11 + 15400) & 0xFFFFFFFF) : $t1043);
$t1044 = __loadI64($l11 + 15408);
__storeI64($l11 + 2744, ($l55) ? ((__shru64($l34, 56)) & 31) : $t1044);
$t1045 = ($l7 === 0);
if ($t1045) { break 2; }
break 3;
} while (false);
__storeI32($l11 + 2740, 0);
$t1046 = __loadI64($l11 + 15392);
$l34 = $t1046;
$l7 = (int)(($l34 === 0));
__storeI64($l11 + 2752, ($l7) ? 0 : -5764607523034234880);
$t1047 = __loadI32($l11 + 15376);
$l55 = (int)(($l34 < -6917529027641081856));
__storeI32($l11 + 2736, ($l55) ? (($l11 + 15376) & 0xFFFFFFFF) : $t1047);
$t1048 = __loadI64($l11 + 15384);
__storeI64($l11 + 2744, ($l55) ? ((__shru64($l34, 56)) & 31) : $t1048);
$t1049 = $l7;
if ($t1049) { break 2; }
} while (false);
F179::run(($l11 + 2736) & 0xFFFFFFFF);
} while (false);
$t1050 = __loadI64($l11 + 2752);
__storeI64($l11 + 9200, $t1050);
$t1051 = __loadI64($l11 + 2744);
__storeI64($l11 + 9192, $t1051);
$t1052 = __loadI64($l11 + 2736);
__storeI64($l11 + 9184, $t1052);
F1518::run(($l11 + 6040) & 0xFFFFFFFF, $l1, $l2, $l6, $l50, ($l11 + 9184) & 0xFFFFFFFF, $l15, $l23, ($l11 + 18648) & 0xFFFFFFFF, $l14, $l4, 0, 0.0);
$t1053 = __loadI64($l11 + 9200);
$t1054 = ($t1053 < 1);
if ($t1054) { break 3; }
F61::run(($l11 + 9184) & 0xFFFFFFFF);
break 3;
} while (false);
F41::run(865874381, 3641);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1055 = __loadI32($l1 + 256);
$l7 = $t1055;
F189::run(($l11 + 376) & 0xFFFFFFFF, $l19, $l50);
do {
do {
do {
do {
$t1056 = __loadI64($l1 + 1512);
$l83 = $l50;
$t1057 = !__ltu64($l83, $t1056);
if ($t1057) { break 1; }
$l7 = ($l7 + (__mul32($l6, 2936))) & 0xFFFFFFFF;
$t1058 = __loadI64($l11 + 392);
$l34 = $t1058;
$t1059 = __loadI64($l11 + 384);
$l48 = $t1059;
$t1060 = __loadI32($l11 + 380);
$l14 = $t1060;
$t1061 = __loadI32($l11 + 376);
__storeI32($l11 + 2664, $t1061);
__storeI32($l11 + 2668, $l14);
__storeI64($l11 + 2672, $l48);
__storeI64($l11 + 2680, $l34);
$t1062 = __loadI32($l1 + 1504);
$t1063 = __loadI328U((($t1062 + (__mul32($l50, 28))) & 0xFFFFFFFF) + 27);
$t1064 = F981::run(($l11 + 2664) & 0xFFFFFFFF, $t1063);
$l14 = $t1064;
do {
$t1065 = ($l34 < 1);
if ($t1065) { break 1; }
F61::run(($l11 + 2664) & 0xFFFFFFFF);
} while (false);
F150::run(($l11 + 1512) & 0xFFFFFFFF, $l7, $l15);
$l17 = 0.0;
$l55 = 0;
$t1066 = __loadI328U((($l7 + 1336) & 0xFFFFFFFF));
$t1067 = $t1066;
if ($t1067) { break 4; }
$l28 = ($l7 + 1504) & 0xFFFFFFFF;
$l60 = ($l7 + 1552) & 0xFFFFFFFF;
$l59 = 1;
$l58 = $l14;
do {
do {
do {
$t1068 = __loadI328U($l7 + 2906);
$l57 = $t1068;
$l57 = ((($l57 === 5)) ? $l31 : $l57) & 255;
$t1069 = $l57;
if ($t1069 === 0) { break 2; } elseif ($t1069 === 1) { break 3; } else { break 1; }
} while (false);
$l58 = $l14 | ((int)(($l57 !== 5)));
} while (false);
$l59 = $l58 ^ 1;
} while (false);
$t1070 = __loadF64($l11 + 1536);
$l4 = $t1070;
$t1071 = __loadF64($l11 + 1520);
$l10 = $t1071;
$t1072 = __loadI328U($l28);
$l57 = $t1072;
$t1073 = __loadI328U($l60);
$l28 = $t1073;
F148::run(($l11 + 1512) & 0xFFFFFFFF, $l7, $l15);
$t1074 = __loadF64($l11 + 1536);
$l49 = $t1074;
$t1075 = __loadF64($l11 + 1520);
$l25 = $t1075;
F149::run(($l11 + 1512) & 0xFFFFFFFF, $l7);
$t1076 = __loadF64($l11 + 1536);
$l98 = $t1076;
$t1077 = __loadF64($l11 + 1520);
$l96 = $t1077;
do {
$t1078 = (($l59 & 1) === 0);
if ($t1078) { break 1; }
$t1079 = (($l28 & 255) === 0);
if ($t1079) { break 1; }
$t1080 = $l57 & 255;
if ($t1080) { break 3; }
} while (false);
$t1081 = $l14 & 1;
if ($t1081) { break 4; }
F153::run(($l11 + 1512) & 0xFFFFFFFF, $l1, $l2, $l50, 0);
$t1082 = __loadF64($l11 + 1512);
$l100 = ((($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0)) + ((($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
$l17 = $t1082 - $l100;
$l101 = (($l17 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807))) ? (0.0) : $l17) : (0.0);
$t1083 = __loadF64($l11 + 1520);
$l17 = $t1083 - $l100;
$t1084 = F55::run($l101, (($l17 < (0.0))) ? (0.5) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807))) ? (0.5) : (((($l17 > (0.0))) ? $l17 : (0.0)) + (0.5))));
$l102 = $t1084;
$l17 = $l15 - $l100;
$t1085 = F55::run($l101, (($l17 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807))) ? (0.0) : $l17) : (0.0));
$t1086 = F54::run($t1085, $l102);
$l100 = $t1086;
break 3;
} while (false);
F41::run(865874381, 3761);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l100 = ($l15 - $l4) - $l10;
} while (false);
$l17 = (($l49 + $l25) + $l98) + $l96;
$l100 = $l100 - $l17;
$t1087 = F199::run($l1, $l2, $l50, $l7, (($l100 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l100))[1]) & 9223372036854775807))) ? (0.0) : $l100) : (0.0), $l15, $l25, $l49, $l96, $l98, $l10, $l4);
$l17 = $l17 + $t1087;
$l55 = 1;
} while (false);
do {
do {
$t1088 = __loadI328U($l7 + 2851);
$t1089 = (($t1088 & 30) !== 6);
if ($t1089) { break 1; }
$t1090 = __loadI328U($l7 + 2891);
$t1091 = ($t1090 !== 1);
if ($t1091) { break 1; }
F365::run(($l11 + 6248) & 0xFFFFFFFF, $l1, $l6);
$l14 = 0;
$l34 = 0;
$l65 = 0;
$l68 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1092 = ($l46 === $l34);
if ($t1092) { break 2; }
$l48 = __add64($l47, $l34);
$t1093 = __ltu64($l48, $l47);
if ($t1093) { break 7; }
$l34 = __add64($l34, 1);
$t1094 = !__ltu64($l48, $l45);
if ($t1094) { continue 1; }
$l7 = ($l48 & 0xFFFFFFFF);
$t1095 = __loadI328U((($l9 + $l7) & 0xFFFFFFFF));
$t1096 = $t1095;
if ($t1096) { continue 1; }
$t1097 = !__ltu64($l48, $l67);
if ($t1097) { break 8; }
$t1098 = __loadF64((($l53 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t1098;
do {
$t1099 = __ltu64($l65, $l68);
if ($t1099) { break 1; }
$t1100 = ($l65 === -1);
if ($t1100) { break 10; }
F180::run(($l11 + 360) & 0xFFFFFFFF, $l14, $l65, $l68, 64, 1731748763);
$t1101 = __loadI32($l11 + 360);
$l14 = $t1101;
$t1102 = __loadI64($l11 + 368);
$l68 = $t1102;
} while (false);
$l7 = ($l14 + (((($l65 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l7 + 49, 0);
__storeF64($l7 + 16, $l4);
__storeF64($l7 + 8, $l4);
__storeF64($l7, $l4);
__storeI328($l7 + 48, 1);
__storeI328($l7 + 53, 0);
__storeI328($l7 + 56, 0);
__storeI3216($l7 + 54, 257);
__storeI64($l7 + 24, 0);
__storeI64($l7 + 32, 0);
__storeI64($l7 + 40, 0);
$l65 = __add64($l65, 1);
continue 1;
}
} while (false);
do {
$t1103 = __loadI64($l11 + 8208);
$t1104 = ($t1103 === 0);
if ($t1104) { break 1; }
$t1105 = __loadI6432U($l11 + 8192);
F70::run($t1105);
} while (false);
__storeI328($l11 + 9139, 0);
__storeI64($l11 + 8208, $l68);
__storeI64($l11 + 8200, $l65);
__storeI32($l11 + 8196, 0);
__storeI32($l11 + 8192, $l14);
do {
$t1106 = __loadF64($l11 + 8952);
$t1107 = ($t1106 != (0.0));
if ($t1107) { break 1; }
$t1108 = __loadF64($l11 + 8968);
$t1109 = ($t1108 != (0.0));
if ($t1109) { break 1; }
__storeI64($l11 + 8968, 0);
__storeF64($l11 + 8952, $l16);
} while (false);
$t1110 = F168::run($l1, ($l11 + 6248) & 0xFFFFFFFF);
$l14 = $t1110;
$t1111 = __loadI64($l1 + 1344);
$l34 = $t1111;
$t1112 = !__ltu64($l83, $l34);
if ($t1112) { break 8; }
$t1113 = __loadI32($l1 + 1336);
$l7 = $t1113;
do {
$t1114 = __loadI64($l1 + 1352);
$t1115 = ($t1114 !== 0);
if ($t1115) { break 1; }
__storeI64($l11 + 18984, 0);
__storeI64($l11 + 19000, 0);
__storeI64($l11 + 18992, $l34);
__storeI32($l11 + 18984, $l7);
F169::run(($l11 + 18984) & 0xFFFFFFFF, $l34, $l34, 1731748763);
$t1116 = __loadI32($l11 + 18984);
$l7 = $t1116;
__storeI32($l1 + 1336, $l7);
$t1117 = __loadI64($l11 + 18992);
__storeI64($l1 + 1344, $t1117);
$t1118 = __loadI64($l11 + 19000);
__storeI64($l1 + 1352, $t1118);
} while (false);
$l59 = ($l50 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l7 + $l59) & 0xFFFFFFFF), $l14);
F170::run(($l11 + 6144) & 0xFFFFFFFF, $l1, $l2, $l50, $l15, $l23, ($l11 + 18648) & 0xFFFFFFFF, $l55, $l17);
$t1119 = __loadI64($l1 + 1344);
$l34 = $t1119;
$t1120 = !__ltu64($l83, $l34);
if ($t1120) { break 9; }
$t1121 = __loadI32($l1 + 1336);
$l7 = $t1121;
do {
$t1122 = __loadI64($l1 + 1352);
$t1123 = ($t1122 !== 0);
if ($t1123) { break 1; }
__storeI64($l11 + 18960, 0);
__storeI64($l11 + 18976, 0);
__storeI64($l11 + 18968, $l34);
__storeI32($l11 + 18960, $l7);
F169::run(($l11 + 18960) & 0xFFFFFFFF, $l34, $l34, 1731748763);
$t1124 = __loadI32($l11 + 18960);
$l7 = $t1124;
__storeI32($l1 + 1336, $l7);
$t1125 = __loadI64($l11 + 18968);
__storeI64($l1 + 1344, $t1125);
$t1126 = __loadI64($l11 + 18976);
__storeI64($l1 + 1352, $t1126);
} while (false);
__storeI32((($l7 + $l59) & 0xFFFFFFFF), $l6);
break 2;
} while (false);
F170::run(($l11 + 6144) & 0xFFFFFFFF, $l1, $l2, $l50, $l15, $l23, ($l11 + 18648) & 0xFFFFFFFF, $l55, $l17);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 6040) & 0xFFFFFFFF, ($l11 + 6144) & 0xFFFFFFFF, 104);
} while (false);
do {
$t1127 = __ltu64($l44, $l91);
if ($t1127) { break 1; }
F68::run(($l11 + 320) & 0xFFFFFFFF, $l43, $l44, $l91, 112, 1731748763);
$t1128 = __loadI32($l11 + 320);
$l43 = $t1128;
$t1129 = __loadI64($l11 + 328);
$l91 = $t1129;
} while (false);
$l7 = ($l43 + (__mul32($l51, 112))) & 0xFFFFFFFF;
__storeI328($l7, 1);
__copy($__bloodpdfEngineM, ($l7 + 8) & 0xFFFFFFFF, ($l11 + 6040) & 0xFFFFFFFF, 104);
$l44 = $l75;
continue 1;
}
} while (false);
F38::run(865874381, 3954);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 3968);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 3971);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 4010);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 4037);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1130 = ($l41 === 0);
if ($t1130) { break 2; }
} while (false);
F70::run($l39);
} while (false);
$l65 = 0;
$l34 = $l61;
$l6 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1131 = ($l34 === 0);
if ($t1131) { break 2; }
$l34 = __add64($l34, -1);
$t1132 = __loadI648U($l6);
$l65 = __add64($l65, ($t1132 ^ 1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l34 = 0;
$l75 = 0;
$l54 = 0;
$l103 = 0;
$l104 = 0;
$l89 = 0;
$l58 = 0;
$l59 = 0;
$l32 = 0;
$l51 = 0;
$l93 = 0;
$l55 = 0;
$l35 = 0;
$l105 = 0;
do {
$l106 = (int)(($l61 === 0));
$t1133 = $l106;
if ($t1133) { break 1; }
$t1134 = F721::run($l61, 8, 1731748763);
$l47 = $t1134;
$t1135 = F721::run($l61, 8, 1731748763);
$l48 = $t1135;
$t1136 = F721::run($l61, 1, 1731748763);
$l46 = $t1136;
F138::run(($l11 + 296) & 0xFFFFFFFF, 0, 0, 0, 1, $l61, 0, 1731748763);
$t1137 = __loadI64($l11 + 312);
$l93 = $t1137;
$t1138 = __loadI32($l11 + 296);
$l51 = $t1138;
F138::run(($l11 + 272) & 0xFFFFFFFF, 0, 0, 0, 1, $l61, 0, 1731748763);
$l54 = ($l47 & 0xFFFFFFFF);
$l32 = ($l48 & 0xFFFFFFFF);
$l59 = ($l46 & 0xFFFFFFFF);
$t1139 = __loadI64($l11 + 288);
$l89 = $t1139;
$t1140 = __loadI32($l11 + 272);
$l58 = $t1140;
$t1141 = F721::run($l61, 1, 1731748763);
$l55 = ($t1141 & 0xFFFFFFFF);
$t1142 = F721::run($l61, 8, 1731748763);
$l104 = ($t1142 & 0xFFFFFFFF);
$t1143 = F721::run($l61, 1, 1731748763);
$l35 = ($t1143 & 0xFFFFFFFF);
$t1144 = F721::run($l61, 8, 1731748763);
$l103 = ($t1144 & 0xFFFFFFFF);
$t1145 = F721::run($l61, 1, 1731748763);
$l105 = ($t1145 & 0xFFFFFFFF);
$l75 = $l61;
} while (false);
$t1146 = __loadI32($l11 + 18392);
$l107 = $t1146;
$t1147 = __loadI64($l11 + 18400);
$l46 = $t1147;
$l39 = (int)(($l46 === 0));
$l42 = ($l39) ? 437376 : $l107;
$l14 = (((($l37 === 0)) ? 437376 : $l36) + (((($l87 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l68 = __sub64($l87, $l37);
$l92 = ((($l11 + 5968) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l50 = 0;
$l6 = 0;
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
$t1148 = ($l61 === $l34);
if ($t1148) { break 1; }
do {
do {
do {
$t1149 = !__ltu64($l34, $l86);
if ($t1149) { break 1; }
$t1150 = $l39;
if ($t1150) { break 9; }
F1780::run($l92, __add64($l87, $l34), $l37, $l42, $l46);
break 2;
} while (false);
do {
$t1151 = !__ltu64((__add64($l87, $l34)), $l37);
if ($t1151) { break 1; }
__storeI328($l11 + 5968, 1);
__copy($__bloodpdfEngineM, $l92, $l14, 64);
break 3;
} while (false);
$t1152 = $l39;
if ($t1152) { break 8; }
__copy($__bloodpdfEngineM, $l92, ($l42 + (((((__remu64((__add64($l68, $l34)), $l46)) & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
} while (false);
__storeI328($l11 + 5968, 1);
} while (false);
F1717::run(($l11 + 1512) & 0xFFFFFFFF, $l92);
$t1153 = __loadI328U($l11 + 1560);
$l57 = $t1153;
$t1154 = __loadF64($l11 + 1552);
$l10 = $t1154;
$t1155 = __loadF64($l11 + 1544);
$l4 = $t1155;
$t1156 = __loadI328U($l11 + 1536);
$l28 = $t1156;
$t1157 = __loadF64($l11 + 1528);
$l15 = $t1157;
$t1158 = __loadF64($l11 + 1520);
$l17 = $t1158;
$t1159 = __loadI328U($l11 + 1512);
$l60 = $t1159;
do {
$t1160 = __ltu64($l34, $l93);
if ($t1160) { break 1; }
F68::run(($l11 + 256) & 0xFFFFFFFF, $l51, $l34, $l93, 1, 1731748763);
$t1161 = __loadI32($l11 + 256);
$l51 = $t1161;
$t1162 = __loadI64($l11 + 264);
$l93 = $t1162;
} while (false);
__storeI328((($l51 + $l6) & 0xFFFFFFFF), $l60);
do {
$t1163 = __ltu64($l34, $l89);
if ($t1163) { break 1; }
$t1164 = ($l34 === -1);
if ($t1164) { break 4; }
F68::run(($l11 + 240) & 0xFFFFFFFF, $l58, $l34, $l89, 1, 1731748763);
$t1165 = __loadI32($l11 + 240);
$l58 = $t1165;
$t1166 = __loadI64($l11 + 248);
$l89 = $t1166;
} while (false);
__storeI328((($l58 + $l6) & 0xFFFFFFFF), $l28);
__storeI328((($l55 + $l6) & 0xFFFFFFFF), $l57);
$t1167 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1168 = $t1167;
if ($t1168) { break 7; }
F936::run(($l11 + 224) & 0xFFFFFFFF, $l60, $l17, $l15, $l21, $l18);
$t1169 = !__ltu64($l34, $l75);
if ($t1169) { break 2; }
$t1170 = __loadF64($l11 + 232);
$t1171 = __loadI64($l11 + 224);
$l15 = (($t1171 === 0)) ? (0.0) : $t1170;
__storeF64((($l54 + $l50) & 0xFFFFFFFF), $l15);
F936::run(($l11 + 208) & 0xFFFFFFFF, $l28, $l4, $l10, $l21, $l18);
$t1172 = __loadI64($l11 + 216);
$l48 = $t1172;
$t1173 = __loadI64($l11 + 208);
$l47 = $t1173;
$t1174 = (($l57 & 1) === 0);
if ($t1174) { break 5; }
__storeF64((($l104 + $l50) & 0xFFFFFFFF), (($l47 === 0)) ? $l4 : (\unpack('e', \pack('q', $l48))[1]));
__storeI328((($l59 + $l6) & 0xFFFFFFFF), 1);
break 7;
} while (false);
do {
$t1175 = __loadI64($l11 + 18408);
$t1176 = ($t1175 === 0);
if ($t1176) { break 1; }
F70::run($l107);
} while (false);
do {
$t1177 = ($l38 === 0);
if ($t1177) { break 1; }
F70::run($l36);
} while (false);
$l108 = 0;
$l107 = 0;
$l60 = 0;
do {
$t1178 = $l106;
if ($t1178) { break 1; }
$t1179 = F721::run($l61, 8, 1731748763);
$l107 = ($t1179 & 0xFFFFFFFF);
$t1180 = F721::run($l61, 8, 1731748763);
$l60 = ($t1180 & 0xFFFFFFFF);
} while (false);
do {
$t1181 = $l99;
if ($t1181) { break 1; }
$t1182 = F721::run($l66, 8, 1731748763);
$l108 = ($t1182 & 0xFFFFFFFF);
} while (false);
$l6 = ($l52 + 40) & 0xFFFFFFFF;
$l109 = ($l1 + 1632) & 0xFFFFFFFF;
$l39 = ($l1 + 1880) & 0xFFFFFFFF;
$l34 = 0;
$l110 = (int)((($l30 & 255) === 7));
$l50 = $l43;
$l14 = $l108;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t1183 = ($l66 === $l34);
if ($t1183) { break 1; }
$t1184 = __loadI64((($l6 + 4294967280) & 0xFFFFFFFF));
$t1185 = ($t1184 !== 1);
if ($t1185) { break 7; }
$t1186 = __loadI64((($l6 + 4294967272) & 0xFFFFFFFF));
$l47 = $t1186;
$t1187 = !__ltu64($l47, $l61);
if ($t1187) { break 7; }
$l28 = ($l47 & 0xFFFFFFFF);
$t1188 = __loadI328U((($l7 + $l28) & 0xFFFFFFFF));
$t1189 = $t1188;
if ($t1189) { break 7; }
$t1190 = !__ltu64($l34, $l44);
if ($t1190) { break 3; }
$t1191 = __loadI328U($l50);
$t1192 = ($t1191 === 0);
if ($t1192) { break 7; }
$t1193 = __loadI32((($l6 + 4294967292) & 0xFFFFFFFF));
$l57 = $t1193;
$t1194 = __loadI328U($l6);
$l92 = $t1194;
$t1195 = __loadI32((($l50 + 96) & 0xFFFFFFFF));
F233::run(($l11 + 1512) & 0xFFFFFFFF, $t1195, $l39);
$t1196 = __loadI64($l1 + 264);
$l48 = $t1196;
$t1197 = __ltu64($l57, $l48);
if ($t1197) { break 2; }
F41::run(865874381, 4396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = 0;
$t1198 = ($l61 === 0);
if ($t1198) { break 10; }
F70::run($l104);
break 10;
} while (false);
$t1199 = __loadF64((($l50 + 32) & 0xFFFFFFFF));
$t1200 = __loadF64($l11 + 1512);
$l15 = $t1200;
$t1201 = __loadF64($l11 + 1528);
$l17 = $t1201;
$l4 = ($t1199 + $l15) + $l17;
$t1202 = __loadI32($l1 + 256);
$l36 = $t1202;
$l42 = ($l36 + (__mul32($l57, 2936))) & 0xFFFFFFFF;
$l111 = $l92 & 1;
$t1203 = $l111;
if ($t1203) { break 2; }
$t1204 = __loadI328U($l42 + 2890);
$t1205 = F1026::run($l30, $t1204);
$t1206 = (($t1205 & 255) !== 7);
if ($t1206) { break 4; }
$t1207 = __loadI328U((($l42 + 1480) & 0xFFFFFFFF));
$t1208 = ($t1207 === 0);
if ($t1208) { break 4; }
$t1209 = __loadI328U((($l42 + 1528) & 0xFFFFFFFF));
$t1210 = ($t1209 === 0);
if ($t1210) { break 4; }
break 3;
} while (false);
F41::run(865874381, 4377);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1211 = ($l110 === 0);
if ($t1211) { break 2; }
} while (false);
$t1212 = F217::run(($l50 + 8) & 0xFFFFFFFF, $l17, $l109, $l36, $l48);
$l17 = $t1212;
__storeF64($l14, $l17);
$l92 = ($l28 << (3 & 31)) & 0xFFFFFFFF;
$l57 = ($l107 + $l92) & 0xFFFFFFFF;
$t1213 = __loadF64($l57);
$l15 = $l17 + $l15;
$t1214 = F55::run($t1213, $l15);
__storeF64($l57, $t1214);
$l57 = ($l60 + $l92) & 0xFFFFFFFF;
$t1215 = __loadF64($l57);
$t1216 = F55::run($t1215, $l4 - $l15);
__storeF64($l57, $t1216);
} while (false);
$t1217 = __loadI328U((($l58 + $l28) & 0xFFFFFFFF));
$l92 = $t1217;
do {
do {
do {
do {
$t1218 = __loadI328U((($l51 + $l28) & 0xFFFFFFFF));
$l57 = $t1218;
$t1219 = (((($l57 + 4294967295) & 0xFFFFFFFF) & 255) > 3);
if ($t1219) { break 1; }
$l15 = $l4;
$t1220 = $l24 & ((int)((($l57 & 6) === 2)));
if ($t1220) { break 2; }
break 3;
} while (false);
$l15 = $l4;
$t1221 = $l57 & 255;
if ($t1221) { break 1; }
$l15 = $l4;
$t1222 = __loadI328U((($l55 + $l28) & 0xFFFFFFFF));
$t1223 = $t1222;
if ($t1223) { break 1; }
$l15 = $l4;
$t1224 = __loadI328U((($l59 + $l28) & 0xFFFFFFFF));
$t1225 = $t1224;
if ($t1225) { break 1; }
do {
do {
$l57 = $l92 & 255;
$t1226 = ((int)(($l57 === 1))) | $l24;
if ($t1226) { break 1; }
$l15 = $l4;
$t1227 = (($l92 & 6) === 2);
if ($t1227) { break 2; }
break 3;
} while (false);
$l15 = $l4;
$t1228 = ($l57 !== 1);
if ($t1228) { break 2; }
} while (false);
do {
$t1229 = $l111;
if ($t1229) { break 1; }
$l15 = $l4;
$t1230 = __loadI328U((($l42 + 1432) & 0xFFFFFFFF));
$t1231 = $t1230;
if ($t1231) { break 2; }
} while (false);
$t1232 = __loadF64((($l32 + (($l28 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1233 = F54::run($l4, $t1232);
$l15 = $t1233;
} while (false);
$t1234 = !__ltu64($l47, $l75);
if ($t1234) { break 2; }
$l57 = ($l54 + (($l28 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1235 = __loadF64($l57);
$t1236 = F55::run($t1235, $l15);
__storeF64($l57, $t1236);
} while (false);
do {
do {
$t1237 = __loadI328U((($l55 + $l28) & 0xFFFFFFFF));
$t1238 = $t1237;
if ($t1238) { break 1; }
$t1239 = (((($l92 + 4294967295) & 0xFFFFFFFF) & 255) > 3);
if ($t1239) { break 2; }
$t1240 = $l24 & ((int)((($l92 & 6) === 2)));
if ($t1240) { break 2; }
break 4;
} while (false);
$t1241 = __loadF64((($l104 + (($l28 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1242 = F54::run($l4, $t1241);
$l4 = $t1242;
} while (false);
$l57 = ($l32 + (($l28 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$l28 = ($l59 + $l28) & 0xFFFFFFFF;
$t1243 = __loadI328U($l28);
$t1244 = ($t1243 !== 1);
if ($t1244) { break 1; }
__storeF64($l57, $l4);
__storeI328($l28, 0);
break 3;
} while (false);
$t1245 = __loadF64($l57);
$t1246 = F55::run($t1245, $l4);
__storeF64($l57, $t1246);
break 2;
} while (false);
F41::run(865874381, 4525);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = __add64($l34, 1);
$l6 = ($l6 + 48) & 0xFFFFFFFF;
$l50 = ($l50 + 112) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(865874381, 4232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 4209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
$l50 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t1247 = ($l61 === $l34);
if ($t1247) { break 1; }
$l14 = ($l7 + $l6) & 0xFFFFFFFF;
$t1248 = __loadI328U($l14);
$t1249 = $t1248;
if ($t1249) { break 6; }
$t1250 = __loadF64((($l60 + $l50) & 0xFFFFFFFF));
$l4 = $t1250;
do {
$t1251 = __loadF64((($l107 + $l50) & 0xFFFFFFFF));
$l15 = $t1251;
$t1252 = ($l15 > (0.0));
if ($t1252) { break 1; }
$t1253 = (((int)(($l4 > (0.0)))) === 0);
if ($t1253) { break 7; }
} while (false);
$l4 = $l15 + $l4;
do {
$t1254 = __loadI328U((($l51 + $l6) & 0xFFFFFFFF));
$l28 = $t1254;
$t1255 = (((($l28 + 4294967295) & 0xFFFFFFFF) & 255) > 3);
if ($t1255) { break 1; }
$t1256 = ($l24 ^ 1) | ((int)((($l28 & 6) !== 2)));
if ($t1256) { break 6; }
} while (false);
$l15 = $l4;
$t1257 = __loadI328U((($l55 + $l6) & 0xFFFFFFFF));
$t1258 = $t1257;
if ($t1258) { break 4; }
$l15 = $l4;
$t1259 = __loadI328U((($l59 + $l6) & 0xFFFFFFFF));
$t1260 = $t1259;
if ($t1260) { break 4; }
$t1261 = __loadI328U((($l58 + $l6) & 0xFFFFFFFF));
$l28 = $t1261;
$t1262 = ((int)(($l28 === 1))) | $l24;
if ($t1262) { break 2; }
$l15 = $l4;
$t1263 = (($l28 & 6) === 2);
if ($t1263) { break 3; }
break 4;
} while (false);
do {
$t1264 = $l106;
if ($t1264) { break 1; }
F70::run($l60);
} while (false);
$l68 = 0;
break 7;
} while (false);
$l15 = $l4;
$t1265 = ($l28 !== 1);
if ($t1265) { break 2; }
} while (false);
$t1266 = __loadF64((($l32 + $l50) & 0xFFFFFFFF));
$t1267 = F54::run($l4, $t1266);
$l15 = $t1267;
} while (false);
$t1268 = !__ltu64($l34, $l75);
if ($t1268) { break 6; }
$l28 = ($l54 + $l50) & 0xFFFFFFFF;
$t1269 = __loadF64($l28);
$t1270 = F55::run($t1269, $l15);
__storeF64($l28, $t1270);
} while (false);
do {
$t1271 = __loadI328U((($l55 + $l6) & 0xFFFFFFFF));
$t1272 = $t1271;
if ($t1272) { break 1; }
$t1273 = __loadI328U((($l58 + $l6) & 0xFFFFFFFF));
$l28 = $t1273;
$t1274 = (((($l28 + 4294967295) & 0xFFFFFFFF) & 255) > 3);
if ($t1274) { break 1; }
$t1275 = ($l24 ^ 1) | ((int)((($l28 & 6) !== 2)));
if ($t1275) { break 2; }
} while (false);
$l28 = ($l32 + $l50) & 0xFFFFFFFF;
do {
$l57 = ($l59 + $l6) & 0xFFFFFFFF;
$t1276 = __loadI328U($l57);
$t1277 = ($t1276 !== 1);
if ($t1277) { break 1; }
__storeF64($l28, $l4);
__storeI328($l57, 0);
break 2;
} while (false);
$t1278 = __loadF64($l28);
$t1279 = F55::run($t1278, $l4);
__storeF64($l28, $t1279);
} while (false);
do {
$t1280 = __loadI328U($l14);
$t1281 = $t1280;
if ($t1281) { break 1; }
$t1282 = __loadI328U((($l59 + $l6) & 0xFFFFFFFF));
$t1283 = $t1282;
if ($t1283) { break 1; }
$t1284 = !__ltu64($l34, $l75);
if ($t1284) { break 4; }
$l14 = ($l32 + $l50) & 0xFFFFFFFF;
$t1285 = __loadF64($l14);
$t1286 = __loadF64((($l54 + $l50) & 0xFFFFFFFF));
$l4 = $t1286;
$t1287 = (((int)(($t1285 < $l4))) === 0);
if ($t1287) { break 1; }
__storeF64($l14, $l4);
} while (false);
$l34 = __add64($l34, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l50 = ($l50 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$l34 = $l68;
$t1288 = ($l34 === $l66);
if ($t1288) { break 1; }
$l68 = __add64($l34, 1);
$l50 = ($l34 & 0xFFFFFFFF);
$l6 = ($l52 + (__mul32($l50, 48))) & 0xFFFFFFFF;
$t1289 = __loadI64($l6 + 16);
$l47 = $t1289;
$t1290 = __loadI64($l6 + 24);
$l46 = $t1290;
$t1291 = __ltu64($l46, 2);
if ($t1291) { continue 7; }
$t1292 = !__ltu64($l34, $l44);
if ($t1292) { break 5; }
$l6 = ($l43 + (__mul32($l50, 112))) & 0xFFFFFFFF;
$t1293 = __loadI328U($l6);
$t1294 = ($t1293 === 0);
if ($t1294) { continue 7; }
$t1295 = __loadI32((($l6 + 96) & 0xFFFFFFFF));
F233::run(($l11 + 1512) & 0xFFFFFFFF, $t1295, $l39);
$t1296 = __loadF64($l6 + 32);
$t1297 = __loadF64($l11 + 1512);
$t1298 = __loadF64($l11 + 1528);
$l15 = ($t1296 + $t1297) + $t1298;
$l4 = 0.0;
$l34 = 0;
$l37 = 0;
$l87 = 0;
$l83 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1299 = ($l46 === $l34);
if ($t1299) { break 3; }
$l48 = __add64($l47, $l34);
$t1300 = __ltu64($l48, $l47);
if ($t1300) { break 5; }
$l34 = __add64($l34, 1);
$t1301 = !__ltu64($l48, $l61);
if ($t1301) { continue 1; }
$l6 = ($l48 & 0xFFFFFFFF);
$t1302 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1303 = $t1302;
if ($t1303) { continue 1; }
$t1304 = !__ltu64($l48, $l75);
if ($t1304) { break 4; }
$t1305 = __loadI328U((($l51 + $l6) & 0xFFFFFFFF));
$l50 = $t1305;
$t1306 = (int)((($l50 & 6) === 2));
$l50 = (($l50 + 4294967295) & 0xFFFFFFFF) & 255;
$l14 = (int)(($l50 > 3));
$l40 = ((($l50 < 4)) ? (($l24) ? $t1306 : $l14) : $l14);
$t1307 = __loadF64((($l54 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t1307;
$l48 = 1;
do {
$t1308 = __loadI328U((($l35 + $l6) & 0xFFFFFFFF));
$t1309 = $t1308;
if ($t1309) { break 1; }
$t1310 = __loadI328U((($l55 + $l6) & 0xFFFFFFFF));
$t1311 = $t1310;
if ($t1311) { break 1; }
$t1312 = __loadI328U((($l58 + $l6) & 0xFFFFFFFF));
$l6 = $t1312;
$t1313 = (int)((($l6 & 6) === 2));
$l6 = (($l6 + 4294967295) & 0xFFFFFFFF) & 255;
$l50 = (int)(($l6 > 3));
$l48 = ((($l6 < 4)) ? (($l24) ? $t1313 : $l50) : $l50);
} while (false);
$l83 = __add64($l83, 1);
$l87 = __add64($l87, $l40);
$l4 = $l4 + $l17;
$l37 = __add64($l37, $l48);
continue 1;
}
} while (false);
do {
$t1314 = $l106;
if ($t1314) { break 1; }
F70::run($l55);
} while (false);
do {
$t1315 = ($l89 === 0);
if ($t1315) { break 1; }
F70::run($l58);
} while (false);
$l34 = 0;
$t1316 = ($l93 === 0);
if ($t1316) { break 9; }
F70::run($l51);
break 9;
} while (false);
$l4 = $l15 - ((__ltu64(1, $l83)) ? ($l4 + ($l26 * (__u64tof((__add64($l83, -1)))))) : $l4);
$t1317 = (((int)(($l4 > (0.001)))) === 0);
if ($t1317) { continue 5; }
do {
$t1318 = (((int)(($l87 === 0))) === 0);
if ($t1318) { break 1; }
$t1319 = (((int)(($l37 === 0))) === 0);
if ($t1319) { break 5; }
continue 6;
} while (false);
$l15 = __fdiv($l4, (__u64tof($l87)));
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1320 = ($l46 === $l34);
if ($t1320) { continue 6; }
do {
do {
do {
$l48 = __add64($l47, $l34);
$t1321 = __ltu64($l48, $l47);
if ($t1321) { break 1; }
$t1322 = !__ltu64($l48, $l61);
if ($t1322) { break 3; }
$l6 = ($l48 & 0xFFFFFFFF);
$t1323 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1324 = $t1323;
if ($t1324) { break 3; }
do {
$t1325 = __loadI328U((($l51 + $l6) & 0xFFFFFFFF));
$l50 = $t1325;
$t1326 = (((($l50 + 4294967295) & 0xFFFFFFFF) & 255) > 3);
if ($t1326) { break 1; }
$t1327 = (($l24 & ((int)((($l50 & 6) === 2)))) === 0);
if ($t1327) { break 4; }
} while (false);
$t1328 = !__ltu64($l48, $l75);
if ($t1328) { break 2; }
$l14 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$l50 = ($l54 + $l14) & 0xFFFFFFFF;
$t1329 = __loadF64($l50);
$l4 = $l15 + $t1329;
do {
$t1330 = __loadI328U((($l55 + $l6) & 0xFFFFFFFF));
$t1331 = $t1330;
if ($t1331) { break 1; }
$t1332 = __loadI328U((($l59 + $l6) & 0xFFFFFFFF));
$t1333 = $t1332;
if ($t1333) { break 1; }
do {
do {
$t1334 = __loadI328U((($l58 + $l6) & 0xFFFFFFFF));
$l6 = $t1334;
$t1335 = ((int)(($l6 === 1))) | $l24;
if ($t1335) { break 1; }
$t1336 = (($l6 & 6) === 2);
if ($t1336) { break 2; }
break 3;
} while (false);
$t1337 = ($l6 !== 1);
if ($t1337) { break 2; }
} while (false);
$t1338 = __loadF64((($l32 + $l14) & 0xFFFFFFFF));
$t1339 = F54::run($l4, $t1338);
$l4 = $t1339;
} while (false);
__storeF64($l50, $l4);
break 3;
} while (false);
F38::run(865874381, 4852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 4873);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = __add64($l34, 1);
continue 1;
}
} while (false);
F41::run(865874381, 4780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 4756);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 4724);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = __fdiv($l4, (__u64tof($l37)));
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1340 = ($l46 === $l34);
if ($t1340) { continue 2; }
do {
do {
do {
$l48 = __add64($l47, $l34);
$t1341 = __ltu64($l48, $l47);
if ($t1341) { break 1; }
$t1342 = !__ltu64($l48, $l61);
if ($t1342) { break 3; }
$l6 = ($l48 & 0xFFFFFFFF);
$t1343 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1344 = $t1343;
if ($t1344) { break 3; }
do {
$t1345 = __loadI328U((($l35 + $l6) & 0xFFFFFFFF));
$t1346 = $t1345;
if ($t1346) { break 1; }
$t1347 = __loadI328U((($l55 + $l6) & 0xFFFFFFFF));
$t1348 = $t1347;
if ($t1348) { break 1; }
$t1349 = __loadI328U((($l58 + $l6) & 0xFFFFFFFF));
$l50 = $t1349;
$t1350 = (((($l50 + 4294967295) & 0xFFFFFFFF) & 255) > 3);
if ($t1350) { break 1; }
$t1351 = (($l24 & ((int)((($l50 & 6) === 2)))) === 0);
if ($t1351) { break 4; }
} while (false);
$t1352 = !__ltu64($l48, $l75);
if ($t1352) { break 2; }
$l6 = ($l54 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1353 = __loadF64($l6);
__storeF64($l6, $l4 + $t1353);
break 3;
} while (false);
F38::run(865874381, 4918);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 4950);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = __add64($l34, 1);
continue 1;
}
break;
}
} while (false);
F41::run(865874381, 4695);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 4639);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
$l50 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1354 = ($l61 === $l34);
if ($t1354) { break 2; }
do {
$t1355 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1356 = $t1355;
if ($t1356) { break 1; }
$t1357 = __loadI328U((($l35 + $l6) & 0xFFFFFFFF));
$t1358 = $t1357;
if ($t1358) { break 1; }
do {
$l51 = ($l59 + $l6) & 0xFFFFFFFF;
$t1359 = __loadI328U($l51);
$t1360 = $t1359;
if ($t1360) { break 1; }
$t1361 = !__ltu64($l34, $l75);
if ($t1361) { break 5; }
$t1362 = __loadF64((($l32 + $l50) & 0xFFFFFFFF));
$t1363 = __loadF64((($l54 + $l50) & 0xFFFFFFFF));
$t1364 = (((int)(($t1362 < $t1363))) === 0);
if ($t1364) { break 2; }
} while (false);
$t1365 = !__ltu64($l34, $l75);
if ($t1365) { break 5; }
$t1366 = __loadF64((($l54 + $l50) & 0xFFFFFFFF));
__storeF64((($l32 + $l50) & 0xFFFFFFFF), $t1366);
__storeI328($l51, 0);
} while (false);
$l34 = __add64($l34, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l50 = ($l50 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l23 = __u64tof((__add64($l65, -1)));
$l17 = (__ltu64(1, $l65)) ? ($l26 * $l23) : (0.0);
do {
do {
do {
$t1367 = $l21;
if ($t1367) { break 1; }
$l34 = 0;
$l6 = $l7;
$l50 = $l35;
$l51 = $l59;
$l55 = $l32;
$l14 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1368 = ($l61 === $l34);
if ($t1368) { break 3; }
do {
$t1369 = __loadI328U($l6);
$t1370 = $t1369;
if ($t1370) { break 1; }
$t1371 = __loadI328U($l50);
$t1372 = $t1371;
if ($t1372) { break 1; }
$t1373 = __loadI328U($l51);
$t1374 = $t1373;
if ($t1374) { break 1; }
$t1375 = !__ltu64($l34, $l75);
if ($t1375) { break 10; }
$t1376 = __loadF64($l55);
$l4 = $t1376;
$t1377 = __loadF64($l14);
$t1378 = (((int)(($l4 > $t1377))) === 0);
if ($t1378) { break 1; }
__storeF64($l14, $l4);
} while (false);
$l34 = __add64($l34, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l50 = ($l50 + 1) & 0xFFFFFFFF;
$l51 = ($l51 + 1) & 0xFFFFFFFF;
$l55 = ($l55 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t1379 = $l106;
if ($t1379) { break 1; }
F70::run($l59);
} while (false);
$l55 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1380 = ($l55 === 32);
if ($t1380) { break 2; }
$l55 = ($l55 + 1) & 0xFFFFFFFF;
$l34 = 0;
$l48 = 0;
$l4 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l50 = ($l34 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l50;
$l47 = $l34;
$t1381 = ($l61 === $l47);
if ($t1381) { break 2; }
$l50 = ($l6 + 1) & 0xFFFFFFFF;
$l34 = __add64($l47, 1);
$t1382 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1383 = $t1382;
if ($t1383) { continue 1; }
break;
}
$t1384 = !__ltu64($l47, $l75);
if ($t1384) { break 9; }
$l50 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$t1385 = __loadF64((($l54 + $l50) & 0xFFFFFFFF));
$l15 = $t1385;
$l4 = $l4 + $l15;
$t1386 = __loadI328U((($l35 + $l6) & 0xFFFFFFFF));
$t1387 = ($t1386 === 1);
if ($t1387) { continue 2; }
$t1388 = __loadF64((($l32 + $l50) & 0xFFFFFFFF));
$t1389 = (((int)(($t1388 > ($l15 + (0.001))))) === 0);
if ($t1389) { continue 2; }
$l48 = __add64($l48, 1);
continue 2;
} while (false);
break;
}
$l4 = $l18 - $l4;
$t1390 = ($l4 <= (0.001));
if ($t1390) { break 2; }
$t1391 = ($l48 === 0);
if ($t1391) { break 2; }
$l10 = __fdiv($l4, (__u64tof($l48)));
$l59 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l51 = ($l34 & 0xFFFFFFFF);
$l6 = ($l7 + $l51) & 0xFFFFFFFF;
$l50 = ($l35 + $l51) & 0xFFFFFFFF;
$l14 = ($l51 << (3 & 31)) & 0xFFFFFFFF;
$l51 = ($l54 + $l14) & 0xFFFFFFFF;
$l14 = ($l32 + $l14) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1392 = ($l61 === $l34);
if ($t1392) { break 2; }
$l47 = __add64($l34, 1);
do {
do {
$t1393 = __loadI328U($l6);
$t1394 = $t1393;
if ($t1394) { break 1; }
$t1395 = __loadI328U($l50);
$t1396 = $t1395;
if ($t1396) { break 1; }
$t1397 = !__ltu64($l34, $l75);
if ($t1397) { break 13; }
$t1398 = __loadF64($l14);
$l15 = $t1398;
$t1399 = __loadF64($l51);
$l4 = $t1399;
$t1400 = ($l15 > ($l4 + (0.001)));
if ($t1400) { break 2; }
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l50 = ($l50 + 1) & 0xFFFFFFFF;
$l51 = ($l51 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l34 = $l47;
continue 2;
} while (false);
break;
}
$t1401 = F54::run($l10, $l15 - $l4);
__storeF64($l51, $t1401 + $l4);
$l59 = 1;
$l34 = $l47;
continue 2;
} while (false);
break;
}
$t1402 = $l59 & 1;
if ($t1402) { continue 1; }
break;
}
} while (false);
$t1403 = ($l106 === 0);
if ($t1403) { break 2; }
break 8;
} while (false);
$t1404 = $l106;
if ($t1404) { break 7; }
F70::run($l59);
} while (false);
F70::run($l32);
$t1405 = $l21;
if ($t1405) { break 7; }
F70::run($l105);
F70::run($l103);
$l105 = $l35;
break 8;
} while (false);
F41::run(865874381, 4980);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 4988);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5036);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1406 = ($l21 === 0);
if ($t1406) { break 3; }
} while (false);
F1732::run($l54, $l75, ($l106) ? 437376 : $l35, $l61, ($l106) ? 437376 : $l103, $l61, ($l106) ? 437376 : $l7, $l61, $l18, $l17);
do {
do {
$t1407 = ($l106 === 0);
if ($t1407) { break 1; }
$l46 = 0;
$t1408 = ($l29 > 1);
if ($t1408) { break 5; }
$t1409 = (((int)(($l65 === 0))) === 0);
if ($t1409) { break 2; }
break 5;
} while (false);
F70::run($l103);
F70::run($l35);
$t1410 = ($l29 > 1);
if ($t1410) { break 2; }
$t1411 = ($l65 === 0);
if ($t1411) { break 2; }
} while (false);
$l34 = 0;
$l48 = 0;
$l4 = $l17;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l50 = ($l34 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l50;
$l47 = $l34;
$t1412 = ($l61 === $l47);
if ($t1412) { break 2; }
$l50 = ($l6 + 1) & 0xFFFFFFFF;
$l34 = __add64($l47, 1);
$t1413 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1414 = $t1413;
if ($t1414) { continue 1; }
break;
}
$t1415 = !__ltu64($l47, $l75);
if ($t1415) { break 3; }
$t1416 = __loadI648U((($l105 + $l6) & 0xFFFFFFFF));
$l48 = __add64($l48, $t1416);
$t1417 = __loadF64((($l54 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t1417;
continue 2;
} while (false);
break;
}
$t1418 = ($l48 === 0);
if ($t1418) { break 3; }
$t1419 = (((int)(($l18 > ($l4 + (0.01))))) === 0);
if ($t1419) { break 3; }
$l4 = __fdiv(($l18 - $l4), (__u64tof($l48)));
$l34 = 0;
$l6 = 0;
$l50 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1420 = ($l61 === $l34);
if ($t1420) { break 4; }
do {
$t1421 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1422 = $t1421;
if ($t1422) { break 1; }
$t1423 = __loadI328U((($l105 + $l6) & 0xFFFFFFFF));
$t1424 = ($t1423 !== 1);
if ($t1424) { break 1; }
$t1425 = !__ltu64($l34, $l75);
if ($t1425) { break 4; }
$t1426 = __loadF64($l50);
__storeF64($l50, $l4 + $t1426);
} while (false);
$l34 = __add64($l34, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l50 = ($l50 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(865874381, 5216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5263);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1427 = $l106;
if ($t1427) { break 2; }
} while (false);
F70::run($l105);
$l46 = $l61;
break 2;
} while (false);
$l46 = 0;
} while (false);
$l34 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l50 = ($l34 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l50;
$l47 = $l34;
$t1428 = ($l46 === $l47);
if ($t1428) { break 2; }
$l50 = ($l6 + 1) & 0xFFFFFFFF;
$l34 = __add64($l47, 1);
$t1429 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1430 = $t1429;
if ($t1430) { continue 1; }
break;
}
$t1431 = !__ltu64($l47, $l75);
if ($t1431) { break 3; }
$t1432 = __loadF64((($l54 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $l17 + $t1432;
continue 2;
} while (false);
break;
}
$l15 = 0.0;
$l4 = ($l21) ? ($l18 - $l17) : (0.0);
$l10 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
do {
do {
do {
do {
do {
$t1433 = $l29;
if ($t1433 === 0) { break 4; } elseif ($t1433 === 1) { break 4; } elseif ($t1433 === 2) { break 4; } elseif ($t1433 === 3) { break 10; } elseif ($t1433 === 4) { break 4; } elseif ($t1433 === 5) { break 10; } elseif ($t1433 === 6) { break 1; } elseif ($t1433 === 7) { break 2; } elseif ($t1433 === 8) { break 3; } elseif ($t1433 === 9) { break 5; } else { break 4; }
} while (false);
$l4 = $l4 * (0.5);
break 9;
} while (false);
$l4 = 0.0;
$t1434 = __ltu64(1, $l65);
if ($t1434) { break 7; }
break 5;
} while (false);
$t1435 = (((int)(($l65 === 0))) === 0);
if ($t1435) { break 5; }
} while (false);
$l4 = 0.0;
break 3;
} while (false);
$l4 = __fdiv($l10, (__u64tof((__add64($l65, 1)))));
$l15 = $l4;
break 5;
} while (false);
F41::run(865874381, 5286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0.0;
break 3;
} while (false);
$l15 = __fdiv($l10, (__u64tof($l65)));
$l4 = $l15 * (0.5);
break 2;
} while (false);
$l15 = __fdiv($l10, $l23);
} while (false);
$l34 = 0;
$l59 = 0;
$l37 = 0;
do {
$t1436 = $l106;
if ($t1436) { break 1; }
F138::run(($l11 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, $l46, 0, 1731748763);
$t1437 = __loadI32($l11 + 152);
$l59 = $t1437;
$t1438 = __loadI64($l11 + 168);
$l37 = $t1438;
} while (false);
$l10 = $l26 + $l15;
$t1439 = __loadF64($l11 + 18704);
$t1440 = __loadF64($l11 + 18736);
$l4 = $l4 + ($t1439 + $t1440);
$l48 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l34 & 0xFFFFFFFF);
$l50 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1441 = ($l46 === $l34);
if ($t1441) { break 2; }
$l47 = __add64($l34, 1);
do {
$t1442 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1443 = ($t1442 !== 1);
if ($t1443) { break 1; }
do {
$t1444 = __ltu64($l34, $l37);
if ($t1444) { break 1; }
F68::run(($l11 + 120) & 0xFFFFFFFF, $l59, $l34, $l37, 8, 1731748763);
$t1445 = __loadI32($l11 + 120);
$l59 = $t1445;
$t1446 = __loadI64($l11 + 128);
$l37 = $t1446;
} while (false);
__storeF64((($l59 + $l50) & 0xFFFFFFFF), $l4);
$l50 = ($l50 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l34 = $l47;
continue 2;
} while (false);
break;
}
$l4 = (($l48 === 0)) ? $l4 : ($l10 + $l4);
do {
$t1447 = __ltu64($l34, $l37);
if ($t1447) { break 1; }
F68::run(($l11 + 136) & 0xFFFFFFFF, $l59, $l34, $l37, 8, 1731748763);
$t1448 = __loadI32($l11 + 136);
$l59 = $t1448;
$t1449 = __loadI64($l11 + 144);
$l37 = $t1449;
} while (false);
$l6 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
__storeF64((($l59 + $l6) & 0xFFFFFFFF), $l4);
$t1450 = !__ltu64($l34, $l75);
if ($t1450) { break 3; }
$l48 = __add64($l48, 1);
$t1451 = __loadF64((($l54 + $l6) & 0xFFFFFFFF));
$l4 = $l4 + $t1451;
$l34 = $l47;
continue 2;
} while (false);
break;
}
$l4 = (__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807))) ? (0.0) : $l17;
$l50 = (int)(($l17 > (0.0)));
$l34 = 0;
$l6 = 0;
do {
$t1452 = $l99;
if ($t1452) { break 1; }
F138::run(($l11 + 96) & 0xFFFFFFFF, 0, 0, 0, 104, $l66, 0, 1731748763);
$t1453 = __loadI32($l11 + 96);
$l6 = $t1453;
$t1454 = __loadI64($l11 + 112);
$l34 = $t1454;
} while (false);
$l101 = ($l50) ? $l4 : (0.0);
__storeI64($l11 + 5960, $l34);
__storeI64($l11 + 5952, 0);
__storeI32($l11 + 5948, 0);
__storeI32($l11 + 5944, $l6);
$l26 = ($l24) ? (-1.0) : $l18;
$l110 = ($l1 + 2808) & 0xFFFFFFFF;
$l103 = ((($l11 + 5833) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l89 = 0;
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
$t1455 = ($l89 === $l66);
if ($t1455) { break 1; }
$t1456 = __ltu64($l89, $l44);
if ($t1456) { break 2; }
F41::run(865874381, 5431);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1457 = $l99;
if ($t1457) { break 1; }
F70::run($l108);
} while (false);
do {
$t1458 = $l106;
if ($t1458) { break 1; }
F70::run($l107);
F70::run($l7);
} while (false);
do {
$t1459 = ($l88 === 0);
if ($t1459) { break 1; }
F70::run($l90);
} while (false);
F795::run($l43, $l44, $l91);
do {
$t1460 = $l97;
if ($t1460) { break 1; }
F70::run($l9);
} while (false);
do {
$t1461 = ($l84 === 0);
if ($t1461) { break 1; }
F70::run($l52);
} while (false);
$t1462 = (($l78 | $l76) === 0);
if ($t1462) { break 2; }
$t1463 = __loadI64($l1 + 264);
$t1464 = !__ltu64($l13, $t1463);
if ($t1464) { break 5; }
$t1465 = ($l21 === 0);
if ($t1465) { break 3; }
$t1466 = __loadF64($l11 + 18752);
$l4 = $t1466;
$t1467 = __loadF64($l11 + 18736);
$l15 = $t1467;
$t1468 = __loadF64($l11 + 18704);
$l102 = $t1468;
$l17 = $l18;
break 4;
} while (false);
$l14 = ($l89 & 0xFFFFFFFF);
$l6 = ($l52 + (__mul32($l14, 48))) & 0xFFFFFFFF;
$t1469 = __loadI328U($l6 + 41);
$l60 = $t1469;
$t1470 = __loadI328U($l6 + 40);
$l50 = $t1470;
$t1471 = __loadI32($l6 + 36);
$l51 = $t1471;
$t1472 = __loadI32($l6 + 32);
$l55 = $t1472;
$t1473 = __loadI64($l6 + 24);
$l65 = $t1473;
$t1474 = __loadI64($l6 + 16);
$l48 = $t1474;
$t1475 = __loadI64($l6 + 8);
$l93 = $t1475;
$t1476 = __loadI64($l6);
$l68 = $t1476;
do {
$t1477 = ($l91 !== 0);
if ($t1477) { break 1; }
__storeI64($l11 + 18936, 0);
__storeI64($l11 + 18952, 0);
__storeI64($l11 + 18944, $l44);
__storeI32($l11 + 18936, $l43);
F788::run(($l11 + 18936) & 0xFFFFFFFF, $l44, $l44, 1731748763);
$t1478 = __loadI64($l11 + 18952);
$l91 = $t1478;
$t1479 = __loadI64($l11 + 18944);
$l44 = $t1479;
$t1480 = __loadI32($l11 + 18936);
$l43 = $t1480;
} while (false);
$l89 = __add64($l89, 1);
$l6 = ($l43 + (__mul32($l14, 112))) & 0xFFFFFFFF;
$t1481 = __loadI328U($l6);
$l28 = $t1481;
__copy($__bloodpdfEngineM, ($l11 + 5833) & 0xFFFFFFFF, ($l6 + 1) & 0xFFFFFFFF, 111);
__storeI328($l6, 0);
$t1482 = ($l28 === 0);
if ($t1482) { continue 14; }
__copy($__bloodpdfEngineM, ($l11 + 5728) & 0xFFFFFFFF, $l103, 104);
$t1483 = __loadI32($l11 + 5816);
F233::run(($l11 + 5696) & 0xFFFFFFFF, $t1483, $l39);
do {
$t1484 = __loadI64($l1 + 264);
$t1485 = !__ltu64($l51, $t1484);
if ($t1485) { break 1; }
$t1486 = __loadI32($l1 + 256);
$l6 = $t1486;
$l92 = 0;
do {
$l28 = ($l50 | $l60) & 1;
$t1487 = $l28;
if ($t1487) { break 1; }
F189::run(($l11 + 72) & 0xFFFFFFFF, $l19, $l55);
$t1488 = __loadI64($l1 + 1512);
$t1489 = !__ltu64($l55, $t1488);
if ($t1489) { break 10; }
$t1490 = __loadI64($l11 + 88);
$l34 = $t1490;
$t1491 = __loadI64($l11 + 80);
$l47 = $t1491;
$t1492 = __loadI32($l11 + 76);
$l57 = $t1492;
$t1493 = __loadI32($l11 + 72);
__storeI32($l11 + 2640, $t1493);
__storeI32($l11 + 2644, $l57);
__storeI64($l11 + 2648, $l47);
__storeI64($l11 + 2656, $l34);
$t1494 = __loadI32($l1 + 1504);
$t1495 = __loadI328U((($t1494 + (__mul32($l55, 28))) & 0xFFFFFFFF) + 27);
$t1496 = F981::run(($l11 + 2640) & 0xFFFFFFFF, $t1495);
$l92 = $t1496;
$t1497 = ($l34 < 1);
if ($t1497) { break 1; }
F61::run(($l11 + 2640) & 0xFFFFFFFF);
} while (false);
$l42 = $l50 ^ 1;
$l50 = ($l6 + (__mul32($l51, 2936))) & 0xFFFFFFFF;
$l111 = ($l14 << (3 & 31)) & 0xFFFFFFFF;
$t1498 = __loadF64((($l90 + $l111) & 0xFFFFFFFF));
$l15 = $t1498;
$l4 = 0.0;
$l34 = 0;
$l83 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1499 = ($l65 === $l34);
if ($t1499) { break 2; }
$l47 = __add64($l48, $l34);
$t1500 = __ltu64($l47, $l48);
if ($t1500) { break 10; }
$l34 = __add64($l34, 1);
$t1501 = !__ltu64($l47, $l46);
if ($t1501) { continue 1; }
$l6 = ($l47 & 0xFFFFFFFF);
$t1502 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1503 = $t1502;
if ($t1503) { continue 1; }
$t1504 = !__ltu64($l47, $l75);
if ($t1504) { break 9; }
$l83 = __add64($l83, 1);
$t1505 = __loadF64((($l54 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t1505;
continue 1;
}
} while (false);
$l17 = $l10 * (__u64tof((__add64($l83, -1))));
$t1506 = __loadI328U($l50 + 2890);
$t1507 = F1026::run($l30, $t1506);
$l14 = $t1507 & 255;
$l57 = ($l50 + 1504) & 0xFFFFFFFF;
$l32 = ($l50 + 1552) & 0xFFFFFFFF;
$l35 = ($l50 + 1528) & 0xFFFFFFFF;
$l104 = ($l50 + 1480) & 0xFFFFFFFF;
$l105 = ($l50 + 1360) & 0xFFFFFFFF;
$l24 = 0;
$l6 = 0;
do {
$t1508 = $l28;
if ($t1508) { break 1; }
$l6 = 0;
$l24 = 0;
do {
$t1509 = __loadI328U($l50 + 2851);
$l28 = (int)((($t1509 & 30) !== 6));
$t1510 = $l28;
if ($t1510) { break 1; }
$t1511 = __loadI328U($l50 + 2891);
$l24 = $t1511;
} while (false);
$t1512 = $l28;
if ($t1512) { break 1; }
$t1513 = __loadI328U($l50 + 2892);
$l6 = $t1513;
} while (false);
$l17 = $l4 + $l17;
$t1514 = __loadI328U($l57);
$l58 = $t1514;
$t1515 = __loadI328U($l32);
$l28 = $t1515;
$t1516 = __loadI328U($l35);
$l36 = $t1516;
$t1517 = __loadI328U($l104);
$l32 = $t1517;
$t1518 = __loadI328U($l105);
$l104 = $t1518;
$t1519 = __loadI32($l50 + 2800);
$l35 = $t1519;
$t1520 = __loadI328U($l50 + 2852);
$l105 = $t1520;
$t1521 = __loadI328U($l50 + 2906);
$l29 = $t1521;
$l57 = 1;
do {
$t1522 = ($l14 === 1);
if ($t1522) { break 1; }
$l57 = ((int)(($l14 === 0))) & ($l92 ^ 1);
} while (false);
$l17 = (__ltu64(1, $l83)) ? $l17 : $l4;
$l32 = $l32 & 255;
$l92 = $l36 & 255;
$l57 = (((int)((($l104 & 255) === 0))) & ($l57 & (((int)(($l32 !== 0))) & ((int)(($l92 !== 0)))))) & $l42;
$t1523 = ((($l6 | $l57) & 1) === 0);
if ($t1523) { break 14; }
F148::run(($l11 + 1512) & 0xFFFFFFFF, $l50, $l15);
$t1524 = __loadF64($l11 + 1528);
$l4 = $t1524;
$t1525 = __loadF64($l11 + 1512);
$l23 = $t1525;
F149::run(($l11 + 1512) & 0xFFFFFFFF, $l50);
do {
do {
$t1526 = ($l57 === 0);
if ($t1526) { break 1; }
$t1527 = __loadF64($l11 + 1512);
$l96 = $t1527;
$t1528 = __loadF64($l11 + 1528);
$l100 = $t1528;
$l49 = (($l23 + $l4) + $l96) + $l100;
$t1529 = __loadF64($l11 + 5752);
$l25 = $t1529;
$t1530 = __loadF64($l11 + 5696);
$t1531 = __loadF64($l11 + 5712);
$l98 = (($l17 - $t1530) - $t1531) - $l49;
$t1532 = F1103::run($l50, (($l98 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l98))[1]) & 9223372036854775807))) ? (0.0) : $l98) : (0.0), $l17, $l23, $l4, $l96, $l100);
$t1533 = F55::run($l25, $l49 + $t1532);
$l23 = $t1533;
break 2;
} while (false);
$t1534 = __loadF64($l11 + 5752);
$l25 = $t1534;
$l23 = $l25;
} while (false);
$l50 = $l6 & 1;
$t1535 = $l50;
if ($t1535) { break 6; }
do {
do {
$l6 = (int)(($l23 > ($l25 + (0.01))));
$t1536 = ($l6 === 0);
if ($t1536) { break 1; }
$t1537 = $l60 & 1;
if ($t1537) { break 1; }
do {
$t1538 = __loadI328U($l11 + 5830);
$t1539 = (($t1538 & 14) === 4);
if ($t1539) { break 1; }
$t1540 = F1306::run($l1, $l55, 0);
$t1541 = (($t1540 & 1) === 0);
if ($t1541) { break 2; }
} while (false);
$t1542 = (($l24 & 1) === 0);
if ($t1542) { break 2; }
F365::run(($l11 + 2760) & 0xFFFFFFFF, $l1, $l51);
break 13;
} while (false);
$t1543 = ($l6 === 0);
if ($t1543) { break 15; }
F1704::run($l1, $l2, ($l11 + 5728) & 0xFFFFFFFF, $l23);
break 15;
} while (false);
__storeF64($l11 + 2632, $l23);
__storeI64($l11 + 2624, 1);
$t1544 = __loadF64($l11 + 5744);
F137::run(($l11 + 1512) & 0xFFFFFFFF, $l1, $l2, $l55, $l15, $l17, ($l11 + 18648) & 0xFFFFFFFF, 1, $t1544, ($l11 + 2624) & 0xFFFFFFFF);
$t1545 = __loadI32($l11 + 5760);
$t1546 = __loadI64($l11 + 5768);
$t1547 = __loadI64($l11 + 5776);
F141::run($t1545, $t1546, $t1547);
__copy($__bloodpdfEngineM, ($l11 + 5728) & 0xFFFFFFFF, ($l11 + 1512) & 0xFFFFFFFF, 104);
break 14;
} while (false);
F41::run(865874381, 5439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1548 = ($l37 === 0);
if ($t1548) { break 1; }
F70::run($l59);
} while (false);
do {
$t1549 = ($l75 === 0);
if ($t1549) { break 1; }
F70::run($l54);
} while (false);
do {
$t1550 = ($l74 === 0);
if ($t1550) { break 1; }
F70::run($l56);
} while (false);
do {
$t1551 = ($l67 === 0);
if ($t1551) { break 1; }
F70::run($l53);
} while (false);
do {
$t1552 = ($l81 === 0);
if ($t1552) { break 1; }
F70::run($l77);
} while (false);
do {
$t1553 = ($l80 === 0);
if ($t1553) { break 1; }
F70::run($l79);
} while (false);
F1783::run($l62, $l64, $l63);
$t1554 = __loadI32($l11 + 18440);
$t1555 = __loadI64($l11 + 18448);
$t1556 = __loadI64($l11 + 18456);
F1537::run($t1554, $t1555, $t1556);
$t1557 = __loadI32($l11 + 18464);
$t1558 = __loadI64($l11 + 18472);
$t1559 = __loadI64($l11 + 18480);
F1537::run($t1557, $t1558, $t1559);
break 8;
} while (false);
$t1560 = __loadI32($l1 + 256);
$l9 = ($t1560 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
F1467::run(($l11 + 8) & 0xFFFFFFFF, $l9, $l101, $l5, $l20);
do {
$t1561 = __loadI64($l11 + 8);
$t1562 = ($t1561 !== 1);
if ($t1562) { break 1; }
$t1563 = __loadI328U((($l9 + 2853) & 0xFFFFFFFF));
$t1564 = __loadI64($l11 + 16);
$t1565 = __loadF64($l11 + 18736);
$l15 = $t1565;
$t1566 = __loadF64($l11 + 18752);
$l4 = $t1566;
$t1567 = __loadF64($l11 + 18704);
$l102 = $t1567;
$t1568 = __loadF64($l11 + 18720);
$l16 = $t1568;
$t1569 = F1056::run($t1563, \unpack('e', \pack('q', $t1564))[1], $l15, $l4, $l102, $l16);
$t1570 = F1103::run($l9, $t1569, $l5, $l15, $l4, $l102, $l16);
$l17 = $t1570;
break 2;
} while (false);
$t1571 = __loadF64($l11 + 18736);
$l15 = $t1571;
$t1572 = __loadF64($l11 + 18752);
$l4 = $t1572;
$t1573 = __loadF64($l11 + 18704);
$l102 = $t1573;
$t1574 = __loadF64($l11 + 18720);
$t1575 = F1103::run($l9, $l101, $l5, $l15, $l4, $l102, $t1574);
$l17 = $t1575;
} while (false);
$t1576 = __loadI32($l11 + 18440);
$l55 = $t1576;
$t1577 = __loadI64($l11 + 18448);
$l93 = $t1577;
$l43 = (($l93 === 0)) ? 437376 : $l55;
$t1578 = __loadI32($l11 + 18464);
$l19 = $t1578;
$t1579 = __loadI64($l11 + 18472);
$l89 = $t1579;
$l28 = (($l89 === 0)) ? 437376 : $l19;
$l9 = $l27 & 255;
$l96 = ($l9) ? (1.0) : (0.0);
$l49 = ($l9) ? (0.0) : (1.0);
$t1580 = __loadF64($l11 + 18712);
$l112 = $l22 - $t1580;
$t1581 = __loadF64($l11 + 18728);
$l100 = $t1581;
$t1582 = __loadF64($l11 + 18760);
$l23 = $l100 + $t1582;
$l44 = __add64($l45, -1);
$l14 = (int)(__ltu64($l45, $l44));
$l84 = __sub64($l46, (((int)(($l46 !== 0)))));
$l10 = $l102 + $l15;
$l113 = $l17 + $l10;
$l114 = $l113 + $l4;
$l9 = ((($l44 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l58 = ($l53 + $l9) & 0xFFFFFFFF;
$l91 = __add64($l46, -1);
$l7 = ((($l91 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l60 = ($l54 + $l7) & 0xFFFFFFFF;
$l57 = ($l59 + $l7) & 0xFFFFFFFF;
$l90 = ($l56 + $l9) & 0xFFFFFFFF;
$l52 = $l33 & 1;
$l34 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t1583 = ($l34 === $l78);
if ($t1583) { break 1; }
$l9 = ($l34 & 0xFFFFFFFF);
$l66 = __add64($l34, 1);
$l34 = $l66;
$l7 = ($l79 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1584 = __loadI64($l7);
$l65 = $t1584;
$t1585 = __loadI64($l1 + 2912);
$l68 = $t1585;
$t1586 = !__ltu64($l65, $l68);
if ($t1586) { continue 7; }
$l9 = 0;
do {
$t1587 = __loadI64($l1 + 1344);
$t1588 = __loadI32($l7 + 8);
$l7 = $t1588;
$t1589 = !__ltu64($l7, $t1587);
if ($t1589) { break 1; }
$t1590 = __loadI32($l1 + 1336);
$t1591 = __loadI32((($t1590 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t1591;
} while (false);
$t1592 = __loadI64($l1 + 264);
$t1593 = !__ltu64($l9, $t1592);
if ($t1593) { break 2; }
$l4 = 0.5;
$t1594 = __loadI32($l1 + 256);
$l9 = ($t1594 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t1595 = __loadI328U($l9 + 2906);
$l7 = $t1595;
$t1596 = ((((($l7 === 5)) ? $l31 : $l7) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1596 === 0) { break 5; } elseif ($t1596 === 1) { break 6; } else { break 4; }
} while (false);
do {
$t1597 = ($l37 === 0);
if ($t1597) { break 1; }
F70::run($l59);
} while (false);
do {
$t1598 = ($l75 === 0);
if ($t1598) { break 1; }
F70::run($l54);
} while (false);
do {
$t1599 = ($l74 === 0);
if ($t1599) { break 1; }
F70::run($l56);
} while (false);
do {
$t1600 = ($l67 === 0);
if ($t1600) { break 1; }
F70::run($l53);
} while (false);
do {
$t1601 = ($l80 === 0);
if ($t1601) { break 1; }
F70::run($l79);
} while (false);
F1783::run($l62, $l64, $l63);
$t1602 = __loadI64($l11 + 18456);
F1537::run($l55, $l93, $t1602);
$t1603 = __loadI64($l11 + 18480);
F1537::run($l19, $l89, $t1603);
$l9 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t1604 = ($l76 === 0);
if ($t1604) { break 1; }
$t1605 = __loadI64($l9);
$l34 = $t1605;
$t1606 = __loadI64($l1 + 2936);
$l45 = $t1606;
$t1607 = !__ltu64($l34, $l45);
if ($t1607) { break 5; }
$l7 = 0;
do {
$t1608 = __loadI64($l1 + 1344);
$t1609 = __loadI32((($l9 + 8) & 0xFFFFFFFF));
$l6 = $t1609;
$t1610 = !__ltu64($l6, $t1608);
if ($t1610) { break 1; }
$t1611 = __loadI32($l1 + 1336);
$t1612 = __loadI32((($t1611 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t1612;
} while (false);
$t1613 = __loadI64($l1 + 264);
$t1614 = !__ltu64($l7, $t1613);
if ($t1614) { break 8; }
$l4 = 0.5;
$t1615 = __loadI32($l1 + 256);
$l7 = ($t1615 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t1616 = __loadI328U($l7 + 2906);
$l6 = $t1616;
$t1617 = ((((($l6 === 5)) ? $l31 : $l6) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1617 === 0) { break 2; } elseif ($t1617 === 1) { break 4; } else { break 3; }
} while (false);
$t1618 = ($l81 === 0);
if ($t1618) { break 21; }
F70::run($l77);
break 21;
} while (false);
$l4 = $l49;
break 2;
} while (false);
$l4 = $l96;
} while (false);
$l15 = 0.0;
do {
$t1619 = __loadI328U($l7 + 2890);
$t1620 = F1026::run($l30, $t1619);
$l7 = (($t1620 & 255) + 4294967293) & 0xFFFFFFFF;
$t1621 = ($l7 > 3);
if ($t1621) { break 1; }
$t1622 = __loadF64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 386864);
$l15 = $t1622;
} while (false);
$l16 = $l23 + ($l8 * $l4);
$t1623 = __loadI32($l1 + 2928);
$l6 = $t1623;
do {
$t1624 = __loadI64($l1 + 2944);
$t1625 = ($t1624 !== 0);
if ($t1625) { break 1; }
__storeI64($l11 + 18768, 0);
__storeI64($l11 + 18784, 0);
__storeI64($l11 + 18776, $l45);
__storeI32($l11 + 18768, $l6);
F283::run(($l11 + 18768) & 0xFFFFFFFF, $l45, $l45, 1731748763);
$t1626 = __loadI32($l11 + 18768);
$l6 = $t1626;
__storeI32($l1 + 2928, $l6);
$t1627 = __loadI64($l11 + 18776);
__storeI64($l1 + 2936, $t1627);
$t1628 = __loadI64($l11 + 18784);
__storeI64($l1 + 2944, $t1628);
} while (false);
$l7 = __mul32((($l34 & 0xFFFFFFFF)), 136);
__storeF64((($l6 + $l7) & 0xFFFFFFFF) + 88, $l16);
$t1629 = __loadI32($l1 + 2928);
__storeF64((($t1629 + $l7) & 0xFFFFFFFF) + 96, $l10 + ($l17 * $l15));
$t1630 = __loadI32($l1 + 2928);
__storeF64((($t1630 + $l7) & 0xFFFFFFFF) + 104, $l4);
$t1631 = __loadI32($l1 + 2928);
__storeF64((($t1631 + $l7) & 0xFFFFFFFF) + 112, $l15);
$t1632 = __loadI32($l1 + 2928);
__storeI328((($t1632 + $l7) & 0xFFFFFFFF) + 133, 1);
} while (false);
$l76 = __add64($l76, -1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(865874381, 6187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6773);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l96;
break 2;
} while (false);
$l4 = $l49;
} while (false);
$l15 = 0.0;
do {
$t1633 = __loadI328U($l9 + 2890);
$t1634 = F1026::run($l30, $t1633);
$l7 = (($t1634 & 255) + 4294967293) & 0xFFFFFFFF;
$t1635 = ($l7 > 3);
if ($t1635) { break 1; }
$t1636 = __loadF64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 386864);
$l15 = $t1636;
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
$t1637 = ($l52 === 0);
if ($t1637) { break 1; }
do {
$t1638 = __loadI64((($l9 + 2104) & 0xFFFFFFFF));
$l34 = $t1638;
$t1639 = __loadI64((($l9 + 2096) & 0xFFFFFFFF));
$l50 = (int)(($l34 < -6917529027641081856));
$l48 = ($l50) ? ((__shru64($l34, 56)) & 31) : $t1639;
$t1640 = ($l48 === 0);
if ($t1640) { break 1; }
$l6 = ($l9 + 2088) & 0xFFFFFFFF;
$l51 = ($l48 & 0xFFFFFFFF);
$l34 = $l64;
$l9 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1641 = ($l34 === 0);
if ($t1641) { break 3; }
do {
do {
$t1642 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l47 = $t1642;
$t1643 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l47 < -6917529027641081856));
$t1644 = ((($l7) ? ((__shru64($l47, 56)) & 31) : $t1643) !== $l48);
if ($t1644) { break 1; }
$t1645 = __loadI32($l9);
$t1646 = __loadI32($l6);
$t1647 = F20::run(($l7) ? $l9 : $t1645, ($l50) ? $l6 : $t1646, $l51);
$t1648 = ($t1647 === 0);
if ($t1648) { break 2; }
} while (false);
$l34 = __add64($l34, -1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t1649 = __loadI64($l9 + 40);
$l47 = $t1649;
$l34 = __add64($l47, $l69);
$t1650 = __ltu64($l34, $l47);
if ($t1650) { break 6; }
$t1651 = $l14;
if ($t1651) { break 7; }
$t1652 = __loadI64($l9 + 48);
$l48 = $t1652;
$l47 = __add64($l48, $l69);
$t1653 = !__ltu64($l47, $l48);
if ($t1653) { break 5; }
F38::run(865874381, 6277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l9 + 760) & 0xFFFFFFFF;
$t1654 = F1468::run($l6);
$l7 = $t1654;
$t1655 = $l7 & 1;
if ($t1655) { break 2; }
$l98 = $l112;
$l16 = $l100;
$t1656 = F1468::run(($l9 + 824) & 0xFFFFFFFF);
$t1657 = $t1656 & 1;
if ($t1657) { break 3; }
} while (false);
$l16 = $l23 + ($l8 * $l4);
$t1658 = __loadI32($l1 + 2904);
$l7 = $t1658;
do {
$t1659 = __loadI64($l1 + 2920);
$t1660 = (((int)(($t1659 === 0))) === 0);
if ($t1660) { break 1; }
__storeI64($l11 + 18840, 0);
__storeI64($l11 + 18856, 0);
__storeI64($l11 + 18848, $l68);
__storeI32($l11 + 18840, $l7);
F283::run(($l11 + 18840) & 0xFFFFFFFF, $l68, $l68, 1731748763);
$t1661 = __loadI32($l11 + 18840);
$l7 = $t1661;
__storeI32($l1 + 2904, $l7);
$t1662 = __loadI64($l11 + 18848);
__storeI64($l1 + 2912, $t1662);
$t1663 = __loadI64($l11 + 18856);
__storeI64($l1 + 2920, $t1663);
} while (false);
$l9 = ($l65 & 0xFFFFFFFF);
__storeF64((($l7 + (__mul32($l9, 136))) & 0xFFFFFFFF) + 88, $l16);
$l16 = $l10 + ($l17 * $l15);
break 24;
} while (false);
$l98 = $l112;
$l16 = $l100;
$t1664 = ($l97 | ($l7 ^ 4294967295)) & 1;
if ($t1664) { break 1; }
$l50 = 1;
$l7 = 1;
do {
$t1665 = __loadI32($l9 + 808);
$l51 = $t1665;
$t1666 = $l51;
if ($t1666) { break 1; }
$t1667 = __loadI64((($l9 + 776) & 0xFFFFFFFF));
$l34 = $t1667;
$t1668 = __loadI64((($l9 + 768) & 0xFFFFFFFF));
$l7 = (int)((((($l34 < -6917529027641081856)) ? ((__shru64($l34, 56)) & 31) : $t1668) !== 0));
} while (false);
do {
$t1669 = __loadI32($l9 + 816);
$t1670 = $t1669;
if ($t1670) { break 1; }
$t1671 = __loadI64((($l9 + 800) & 0xFFFFFFFF));
$l34 = $t1671;
$t1672 = __loadI64((($l9 + 792) & 0xFFFFFFFF));
$l50 = (int)((((($l34 < -6917529027641081856)) ? ((__shru64($l34, 56)) & 31) : $t1672) !== 0));
} while (false);
$l16 = $l100;
do {
$t1673 = ($l7 === 0);
if ($t1673) { break 1; }
$t1674 = F1654::run($l51, $l6, $l82, $l28, $l89);
$l47 = $t1674;
$l34 = __add64($l47, $l69);
$t1675 = (((int)(($l69 < 0))) !== ((int)(($l34 < $l47))));
if ($t1675) { break 6; }
do {
$t1676 = ($l34 > 0);
if ($t1676) { break 1; }
$t1677 = __loadF64($l56);
$l16 = $t1677;
break 2;
} while (false);
do {
$t1678 = __ltu64($l34, $l45);
if ($t1678) { break 1; }
$t1679 = !__ltu64($l44, $l67);
if ($t1679) { break 8; }
$t1680 = __loadF64($l90);
$t1681 = __loadF64($l58);
$l16 = $t1680 + $t1681;
break 2;
} while (false);
$t1682 = __loadF64((($l56 + (((($l34 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t1682;
} while (false);
do {
$t1683 = $l50;
if ($t1683) { break 1; }
$l98 = $l112;
break 2;
} while (false);
$t1684 = __loadI32($l9 + 816);
$t1685 = F1654::run($t1684, ($l9 + 784) & 0xFFFFFFFF, $l82, $l28, $l89);
$l47 = $t1685;
$l34 = __add64($l47, $l69);
$t1686 = (((int)(($l69 < 0))) !== ((int)(($l34 < $l47))));
if ($t1686) { break 7; }
do {
$t1687 = ($l34 > 0);
if ($t1687) { break 1; }
$t1688 = __loadF64($l56);
$l98 = $t1688;
break 2;
} while (false);
do {
$t1689 = !__ltu64($l45, $l34);
if ($t1689) { break 1; }
$t1690 = !__ltu64($l44, $l67);
if ($t1690) { break 9; }
$t1691 = __loadF64($l90);
$t1692 = __loadF64($l58);
$l98 = $t1691 + $t1692;
break 2;
} while (false);
$l34 = __add64($l34, -1);
$t1693 = !__ltu64($l34, $l67);
if ($t1693) { break 9; }
$l7 = ((($l34 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1694 = __loadF64((($l56 + $l7) & 0xFFFFFFFF));
$t1695 = __loadF64((($l53 + $l7) & 0xFFFFFFFF));
$l98 = $t1694 + $t1695;
} while (false);
$l6 = ($l9 + 824) & 0xFFFFFFFF;
$t1696 = F1468::run($l6);
$l7 = $t1696;
$t1697 = $l106;
if ($t1697) { break 19; }
$t1698 = (($l7 & 1) === 0);
if ($t1698) { break 19; }
$l50 = 1;
$l7 = 1;
do {
$t1699 = __loadI32($l9 + 872);
$l51 = $t1699;
$t1700 = $l51;
if ($t1700) { break 1; }
$t1701 = __loadI64((($l9 + 840) & 0xFFFFFFFF));
$l34 = $t1701;
$t1702 = __loadI64((($l9 + 832) & 0xFFFFFFFF));
$l7 = (int)((((($l34 < -6917529027641081856)) ? ((__shru64($l34, 56)) & 31) : $t1702) !== 0));
} while (false);
do {
$t1703 = __loadI32($l9 + 880);
$t1704 = $t1703;
if ($t1704) { break 1; }
$t1705 = __loadI64((($l9 + 864) & 0xFFFFFFFF));
$l34 = $t1705;
$t1706 = __loadI64((($l9 + 856) & 0xFFFFFFFF));
$l50 = (int)((((($l34 < -6917529027641081856)) ? ((__shru64($l34, 56)) & 31) : $t1706) !== 0));
} while (false);
$l26 = $l102;
do {
$t1707 = ($l7 === 0);
if ($t1707) { break 1; }
$t1708 = F1654::run($l51, $l6, $l85, $l43, $l93);
$l47 = $t1708;
$l34 = __add64($l47, $l86);
$t1709 = (((int)(($l86 < 0))) !== ((int)(($l34 < $l47))));
if ($t1709) { break 10; }
do {
$t1710 = ($l34 > 0);
if ($t1710) { break 1; }
$t1711 = __loadF64($l59);
$l26 = $t1711;
break 2;
} while (false);
do {
$t1712 = __ltu64($l34, $l46);
if ($t1712) { break 1; }
$t1713 = !__ltu64($l91, $l75);
if ($t1713) { break 12; }
$t1714 = __loadF64($l57);
$t1715 = __loadF64($l60);
$l26 = $t1714 + $t1715;
break 2;
} while (false);
$t1716 = __loadF64((($l59 + (((($l34 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t1716;
} while (false);
do {
$t1717 = $l50;
if ($t1717) { break 1; }
$l25 = $l114;
break 22;
} while (false);
$t1718 = __loadI32($l9 + 880);
$t1719 = F1654::run($t1718, ($l9 + 848) & 0xFFFFFFFF, $l85, $l43, $l93);
$l47 = $t1719;
$l34 = __add64($l47, $l86);
$t1720 = (((int)(($l86 < 0))) !== ((int)(($l34 < $l47))));
if ($t1720) { break 11; }
do {
$t1721 = ($l34 > 0);
if ($t1721) { break 1; }
$t1722 = __loadF64($l59);
$l25 = $t1722;
break 22;
} while (false);
do {
$t1723 = !__ltu64($l46, $l34);
if ($t1723) { break 1; }
$t1724 = !__ltu64($l91, $l75);
if ($t1724) { break 13; }
$t1725 = __loadF64($l57);
$t1726 = __loadF64($l60);
$l25 = $t1725 + $t1726;
break 22;
} while (false);
$l34 = __add64($l34, -1);
$t1727 = !__ltu64($l34, $l75);
if ($t1727) { break 13; }
$l9 = ((($l34 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1728 = __loadF64((($l59 + $l9) & 0xFFFFFFFF));
$t1729 = __loadF64((($l54 + $l9) & 0xFFFFFFFF));
$l25 = $t1728 + $t1729;
break 21;
} while (false);
$t1730 = __loadI64($l9 + 24);
$l68 = $t1730;
$l48 = __add64($l68, $l86);
$t1731 = __ltu64($l48, $l68);
if ($t1731) { break 13; }
$t1732 = __loadI64($l9 + 32);
$l83 = $t1732;
$l68 = __add64($l83, $l86);
$t1733 = __ltu64($l68, $l83);
if ($t1733) { break 14; }
$l83 = (__ltu64($l44, $l34)) ? $l44 : $l34;
$t1734 = !__ltu64($l83, $l45);
if ($t1734) { break 15; }
$l34 = (__ltu64($l44, $l47)) ? $l44 : $l47;
$t1735 = !__ltu64($l34, $l45);
if ($t1735) { break 16; }
$t1736 = !__ltu64($l34, $l67);
if ($t1736) { break 17; }
$t1737 = __loadF64((($l56 + (((($l83 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t1737;
$l9 = ((($l34 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1738 = __loadF64((($l56 + $l9) & 0xFFFFFFFF));
$t1739 = __loadF64((($l53 + $l9) & 0xFFFFFFFF));
$l98 = $t1738 + $t1739;
$t1740 = ($l61 !== 0);
if ($t1740) { break 19; }
$l25 = $l113;
$l26 = $l10;
break 20;
} while (false);
F38::run(865874381, 6269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 6272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 6410);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6451);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 6460);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6510);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6496);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 6553);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6594);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 6603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6653);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6639);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 6285);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 6298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6321);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l25 = $l114;
$l26 = $l102;
break 2;
} while (false);
$l47 = (__ltu64($l84, $l48)) ? $l84 : $l48;
$t1741 = !__ltu64($l47, $l46);
if ($t1741) { break 3; }
$l34 = (__ltu64($l84, $l68)) ? $l84 : $l68;
$t1742 = !__ltu64($l34, $l46);
if ($t1742) { break 5; }
$t1743 = !__ltu64($l34, $l75);
if ($t1743) { break 6; }
$t1744 = __loadF64((($l59 + (((($l47 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t1744;
$l9 = ((($l34 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1745 = __loadF64((($l59 + $l9) & 0xFFFFFFFF));
$t1746 = __loadF64((($l54 + $l9) & 0xFFFFFFFF));
$l25 = $t1745 + $t1746;
} while (false);
$t1747 = __loadI64($l1 + 2912);
$l34 = $t1747;
$t1748 = !__ltu64($l65, $l34);
if ($t1748) { break 6; }
$l25 = $l25 - $l26;
$l25 = (($l25 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l25))[1]) & 9223372036854775807))) ? (0.0) : $l25) : (0.0);
$l98 = $l98 - $l16;
$l98 = (($l98 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l98))[1]) & 9223372036854775807))) ? (0.0) : $l98) : (0.0);
$t1749 = __loadI32($l1 + 2904);
$l7 = $t1749;
do {
$t1750 = __loadI64($l1 + 2920);
$t1751 = ($t1750 !== 0);
if ($t1751) { break 1; }
__storeI64($l11 + 18816, 0);
__storeI64($l11 + 18832, 0);
__storeI64($l11 + 18824, $l34);
__storeI32($l11 + 18816, $l7);
F283::run(($l11 + 18816) & 0xFFFFFFFF, $l34, $l34, 1731748763);
$t1752 = __loadI32($l11 + 18816);
$l7 = $t1752;
__storeI32($l1 + 2904, $l7);
$t1753 = __loadI64($l11 + 18824);
__storeI64($l1 + 2912, $t1753);
$t1754 = __loadI64($l11 + 18832);
__storeI64($l1 + 2920, $t1754);
} while (false);
$l9 = ($l65 & 0xFFFFFFFF);
$l6 = __mul32($l9, 136);
$l7 = ($l7 + $l6) & 0xFFFFFFFF;
__storeF64($l7 + 32, $l25);
__storeF64($l7 + 24, $l98);
__storeF64($l7 + 16, $l26);
__storeF64($l7 + 8, $l16);
__storeI328($l7, 1);
$t1755 = __loadI32($l1 + 2904);
__storeF64((($t1755 + $l6) & 0xFFFFFFFF) + 88, $l16 + ($l4 * $l98));
$l16 = $l26 + ($l15 * $l25);
} while (false);
$t1756 = __loadI32($l1 + 2904);
__storeF64((($t1756 + (__mul32($l9, 136))) & 0xFFFFFFFF) + 96, $l16);
$t1757 = __loadI64($l1 + 2912);
$l34 = $t1757;
$t1758 = !__ltu64($l65, $l34);
if ($t1758) { break 6; }
$t1759 = __loadI32($l1 + 2904);
$l7 = $t1759;
do {
$t1760 = __loadI64($l1 + 2920);
$t1761 = ($t1760 !== 0);
if ($t1761) { break 1; }
__storeI64($l11 + 18792, 0);
__storeI64($l11 + 18808, 0);
__storeI64($l11 + 18800, $l34);
__storeI32($l11 + 18792, $l7);
F283::run(($l11 + 18792) & 0xFFFFFFFF, $l34, $l34, 1731748763);
$t1762 = __loadI32($l11 + 18792);
$l7 = $t1762;
__storeI32($l1 + 2904, $l7);
$t1763 = __loadI64($l11 + 18800);
__storeI64($l1 + 2912, $t1763);
$t1764 = __loadI64($l11 + 18808);
__storeI64($l1 + 2920, $t1764);
} while (false);
$l9 = __mul32((($l65 & 0xFFFFFFFF)), 136);
__storeF64((($l7 + $l9) & 0xFFFFFFFF) + 104, $l4);
$t1765 = __loadI32($l1 + 2904);
__storeF64((($t1765 + $l9) & 0xFFFFFFFF) + 112, $l15);
$t1766 = __loadI32($l1 + 2904);
__storeI328((($t1766 + $l9) & 0xFFFFFFFF) + 133, 1);
$l34 = $l66;
continue 2;
} while (false);
break;
}
F41::run(865874381, 6331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6679);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6736);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F365::run(($l11 + 2760) & 0xFFFFFFFF, $l1, $l51);
$t1767 = $l24 & 1;
if ($t1767) { break 5; }
break 6;
} while (false);
F41::run(865874381, 5502);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 5484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5462);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1466::run($l0, $l1, $l2, 5, $l3, $l12, ($l11 + 18736) & 0xFFFFFFFF, ($l11 + 18704) & 0xFFFFFFFF, ($l11 + 18672) & 0xFFFFFFFF, $l22, $l101, $l21, $l18, $l5, $l20, $l33, $l71, $l70, ($l11 + 18648) & 0xFFFFFFFF, ($l11 + 5944) & 0xFFFFFFFF);
do {
$t1768 = __loadI64($l11 + 18664);
$t1769 = ($t1768 < 1);
if ($t1769) { break 1; }
F61::run(($l11 + 18648) & 0xFFFFFFFF);
} while (false);
F1214::run($l1, $l73);
F1051::run($l1, $l72);
$__bloodpdfEngineG0 = ($l11 + 19008) & 0xFFFFFFFF;
return;
} while (false);
$l60 = 0;
$l34 = 0;
$l83 = 0;
$l87 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1770 = ($l93 === $l34);
if ($t1770) { break 2; }
$l47 = __add64($l68, $l34);
$t1771 = __ltu64($l47, $l68);
if ($t1771) { break 7; }
$l34 = __add64($l34, 1);
$t1772 = !__ltu64($l47, $l45);
if ($t1772) { continue 1; }
$l6 = ($l47 & 0xFFFFFFFF);
$t1773 = __loadI328U((($l9 + $l6) & 0xFFFFFFFF));
$t1774 = $t1773;
if ($t1774) { continue 1; }
$t1775 = !__ltu64($l47, $l67);
if ($t1775) { break 8; }
$t1776 = __loadF64((($l53 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t1776;
do {
$t1777 = __ltu64($l83, $l87);
if ($t1777) { break 1; }
$t1778 = ($l83 === -1);
if ($t1778) { break 10; }
F180::run(($l11 + 56) & 0xFFFFFFFF, $l60, $l83, $l87, 64, 1731748763);
$t1779 = __loadI32($l11 + 56);
$l60 = $t1779;
$t1780 = __loadI64($l11 + 64);
$l87 = $t1780;
} while (false);
$l6 = ($l60 + (((($l83 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l6 + 49, 0);
__storeF64($l6 + 16, $l4);
__storeF64($l6 + 8, $l4);
__storeF64($l6, $l4);
__storeI328($l6 + 48, 1);
__storeI328($l6 + 53, 0);
__storeI328($l6 + 56, 0);
__storeI3216($l6 + 54, 257);
__storeI64($l6 + 24, 0);
__storeI64($l6 + 32, 0);
__storeI64($l6 + 40, 0);
$l83 = __add64($l83, 1);
continue 1;
}
} while (false);
do {
$t1781 = __loadI64($l11 + 4720);
$t1782 = ($t1781 === 0);
if ($t1782) { break 1; }
$t1783 = __loadI6432U($l11 + 4704);
F70::run($t1783);
} while (false);
__storeI328($l11 + 5651, 0);
__storeI64($l11 + 4720, $l87);
__storeI64($l11 + 4712, $l83);
__storeI32($l11 + 4708, 0);
__storeI32($l11 + 4704, $l60);
do {
$t1784 = __loadF64($l11 + 5464);
$t1785 = ($t1784 != (0.0));
if ($t1785) { break 1; }
$t1786 = __loadF64($l11 + 5480);
$t1787 = ($t1786 != (0.0));
if ($t1787) { break 1; }
__storeI64($l11 + 5480, 0);
__storeF64($l11 + 5464, $l16);
} while (false);
$t1788 = ($l50 === 0);
if ($t1788) { break 2; }
} while (false);
$l50 = 0;
$l34 = 0;
$l83 = 0;
$l87 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1789 = ($l65 === $l34);
if ($t1789) { break 2; }
$l47 = __add64($l48, $l34);
$t1790 = __ltu64($l47, $l48);
if ($t1790) { break 9; }
$l34 = __add64($l34, 1);
$t1791 = !__ltu64($l47, $l46);
if ($t1791) { continue 1; }
$l6 = ($l47 & 0xFFFFFFFF);
$t1792 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1793 = $t1792;
if ($t1793) { continue 1; }
$t1794 = !__ltu64($l47, $l75);
if ($t1794) { break 10; }
$t1795 = __loadF64((($l54 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t1795;
do {
$t1796 = __ltu64($l83, $l87);
if ($t1796) { break 1; }
$t1797 = ($l83 === -1);
if ($t1797) { break 12; }
F180::run(($l11 + 40) & 0xFFFFFFFF, $l50, $l83, $l87, 64, 1731748763);
$t1798 = __loadI32($l11 + 40);
$l50 = $t1798;
$t1799 = __loadI64($l11 + 48);
$l87 = $t1799;
} while (false);
$l6 = ($l50 + (((($l83 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l6 + 49, 0);
__storeF64($l6 + 16, $l4);
__storeF64($l6 + 8, $l4);
__storeF64($l6, $l4);
__storeI328($l6 + 48, 1);
__storeI328($l6 + 53, 0);
__storeI328($l6 + 56, 0);
__storeI3216($l6 + 54, 257);
__storeI64($l6 + 24, 0);
__storeI64($l6 + 32, 0);
__storeI64($l6 + 40, 0);
$l83 = __add64($l83, 1);
continue 1;
}
} while (false);
do {
$t1800 = __loadI64($l11 + 4744);
$t1801 = ($t1800 === 0);
if ($t1801) { break 1; }
$t1802 = __loadI6432U($l11 + 4728);
F70::run($t1802);
} while (false);
__storeI328($l11 + 5652, 0);
__storeI64($l11 + 4744, $l87);
__storeI64($l11 + 4736, $l83);
__storeI32($l11 + 4732, 0);
__storeI32($l11 + 4728, $l50);
$t1803 = __loadF64($l11 + 5456);
$t1804 = ($t1803 != (0.0));
if ($t1804) { break 1; }
$t1805 = __loadF64($l11 + 5472);
$t1806 = ($t1805 != (0.0));
if ($t1806) { break 1; }
__storeI64($l11 + 5472, 0);
__storeF64($l11 + 5456, $l10);
} while (false);
$t1807 = F168::run($l1, ($l11 + 2760) & 0xFFFFFFFF);
$l50 = $t1807;
$t1808 = __loadI64($l1 + 1344);
$l47 = $t1808;
$l34 = $l55;
$t1809 = !__ltu64($l34, $l47);
if ($t1809) { break 9; }
$t1810 = __loadI32($l1 + 1336);
$l6 = $t1810;
do {
$t1811 = __loadI64($l1 + 1352);
$t1812 = ($t1811 !== 0);
if ($t1812) { break 1; }
__storeI64($l11 + 18912, 0);
__storeI64($l11 + 18928, 0);
__storeI64($l11 + 18920, $l47);
__storeI32($l11 + 18912, $l6);
F169::run(($l11 + 18912) & 0xFFFFFFFF, $l47, $l47, 1731748763);
$t1813 = __loadI32($l11 + 18912);
$l6 = $t1813;
__storeI32($l1 + 1336, $l6);
$t1814 = __loadI64($l11 + 18920);
__storeI64($l1 + 1344, $t1814);
$t1815 = __loadI64($l11 + 18928);
__storeI64($l1 + 1352, $t1815);
} while (false);
$l60 = ($l55 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l6 + $l60) & 0xFFFFFFFF), $l50);
__storeF64($l11 + 2632, $l23);
__storeI64($l11 + 2624, 1);
$t1816 = __loadF64($l11 + 5744);
F137::run(($l11 + 1512) & 0xFFFFFFFF, $l1, $l2, $l55, $l15, $l17, ($l11 + 18648) & 0xFFFFFFFF, 1, $t1816, ($l11 + 2624) & 0xFFFFFFFF);
$t1817 = __loadI32($l11 + 5760);
$t1818 = __loadI64($l11 + 5768);
$t1819 = __loadI64($l11 + 5776);
F141::run($t1817, $t1818, $t1819);
__copy($__bloodpdfEngineM, ($l11 + 5728) & 0xFFFFFFFF, ($l11 + 1512) & 0xFFFFFFFF, 104);
$t1820 = __loadI64($l1 + 1344);
$l47 = $t1820;
$t1821 = !__ltu64($l34, $l47);
if ($t1821) { break 10; }
$t1822 = __loadI32($l1 + 1336);
$l6 = $t1822;
do {
$t1823 = __loadI64($l1 + 1352);
$t1824 = ($t1823 !== 0);
if ($t1824) { break 1; }
__storeI64($l11 + 18888, 0);
__storeI64($l11 + 18904, 0);
__storeI64($l11 + 18896, $l47);
__storeI32($l11 + 18888, $l6);
F169::run(($l11 + 18888) & 0xFFFFFFFF, $l47, $l47, 1731748763);
$t1825 = __loadI32($l11 + 18888);
$l6 = $t1825;
__storeI32($l1 + 1336, $l6);
$t1826 = __loadI64($l11 + 18896);
__storeI64($l1 + 1344, $t1826);
$t1827 = __loadI64($l11 + 18904);
__storeI64($l1 + 1352, $t1827);
} while (false);
__storeI32((($l6 + $l60) & 0xFFFFFFFF), $l51);
} while (false);
do {
do {
do {
$t1828 = ($l65 !== 1);
if ($t1828) { break 1; }
$t1829 = ($l14 !== 7);
if ($t1829) { break 1; }
$t1830 = ($l92 === 0);
if ($t1830) { break 1; }
$t1831 = $l32;
if ($t1831) { break 2; }
} while (false);
$t1832 = __loadF64($l11 + 5752);
$t1833 = __loadF64($l11 + 5696);
$t1834 = __loadF64($l11 + 5712);
$t1835 = F1705::run((int)(($l32 === 0)), (int)(($l92 === 0)), $l14, $l17, $t1832, $t1833, $t1834, 0, 0);
$l17 = $t1835;
break 2;
} while (false);
$t1836 = !__ltu64($l48, $l46);
if ($t1836) { break 11; }
$t1837 = __loadF64($l11 + 5696);
$t1838 = __loadF64((($l107 + (((($l48 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1839 = __loadF64((($l108 + $l111) & 0xFFFFFFFF));
$t1840 = F55::run($t1837, $t1838 - $t1839);
$l17 = $t1840;
} while (false);
do {
do {
do {
$t1841 = ((($l28 | $l58) & 255) === 0);
if ($t1841) { break 1; }
$t1842 = $l28 & 255;
if ($t1842) { break 2; }
$l4 = 0.0;
$t1843 = __loadF64($l11 + 5744);
$t1844 = __loadF64($l11 + 5704);
$l15 = ($l15 - $t1843) - $t1844;
$t1845 = ($l15 < (0.0));
if ($t1845) { break 3; }
$t1846 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807));
if ($t1846) { break 3; }
$l4 = (($l15 > (0.0))) ? $l15 : (0.0);
break 3;
} while (false);
$l4 = 0.0;
$t1847 = __loadF64($l11 + 5744);
$l15 = ($l15 - $t1847) * (0.5);
$t1848 = ($l15 < (0.0));
if ($t1848) { break 2; }
$t1849 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807));
if ($t1849) { break 2; }
$l4 = (($l15 > (0.0))) ? $l15 : (0.0);
break 2;
} while (false);
do {
$t1850 = (($l58 & 255) === 0);
if ($t1850) { break 1; }
do {
do {
$t1851 = (((((($l29 & 255) === 5)) ? $l31 : $l29) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1851 === 0) { break 1; } elseif ($t1851 === 1) { break 2; } else { break 3; }
} while (false);
$t1852 = __loadF64($l11 + 5744);
$t1853 = __loadF64($l11 + 5704);
$l4 = ($l15 - $t1852) - $t1853;
break 3;
} while (false);
$t1854 = __loadF64($l11 + 5720);
$l4 = $t1854;
$t1855 = __loadF64($l11 + 5744);
$t1856 = __loadF64($l11 + 5704);
$l4 = $l4 + (((($l15 - $t1855) - $l4) - $t1856) * (0.5));
break 2;
} while (false);
$t1857 = __loadF64($l11 + 5720);
$l4 = $t1857;
} while (false);
do {
do {
$l6 = $l27 & 255;
$t1858 = ($l6 === 0);
if ($t1858) { break 1; }
$l34 = __add64($l68, $l93);
$t1859 = __ltu64($l34, $l68);
if ($t1859) { break 14; }
$l68 = __add64($l34, -1);
$t1860 = __ltu64($l34, $l68);
if ($t1860) { break 15; }
$t1861 = __ltu64($l68, $l45);
if ($t1861) { break 2; }
F41::run(865874381, 6026);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1862 = !__ltu64($l68, $l45);
if ($t1862) { break 12; }
} while (false);
$t1863 = !__ltu64($l48, $l46);
if ($t1863) { break 14; }
$t1864 = __loadF64((($l56 + (((($l68 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1865 = __loadF64($l11 + 5728);
$t1866 = __loadF64((($l59 + (((($l48 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1867 = __loadF64($l11 + 5736);
F171::run($l1, ($l11 + 5728) & 0xFFFFFFFF, ($l4 + $t1864) - $t1865, ($l17 + $t1866) - $t1867);
do {
$t1868 = $l105 & 255;
if ($t1868) { break 1; }
$t1869 = ($l35 === 2294967296);
if ($t1869) { break 1; }
$t1870 = F254::run(($l11 + 5728) & 0xFFFFFFFF, $l110);
$l34 = $t1870;
$t1871 = __loadI64($l1 + 2816);
$l47 = $t1871;
$t1872 = !__ltu64($l34, $l47);
if ($t1872) { break 16; }
$t1873 = __loadI32($l1 + 2808);
$l50 = $t1873;
do {
$t1874 = __loadI64($l1 + 2824);
$t1875 = ($t1874 !== 0);
if ($t1875) { break 1; }
__storeI64($l11 + 18864, 0);
__storeI64($l11 + 18880, 0);
__storeI64($l11 + 18872, $l47);
__storeI32($l11 + 18864, $l50);
F255::run(($l11 + 18864) & 0xFFFFFFFF, $l47, $l47, 1731748763);
$t1876 = __loadI32($l11 + 18864);
$l50 = $t1876;
__storeI32($l110, $l50);
$t1877 = __loadI64($l11 + 18872);
__storeI64($l110 + 8, $t1877);
$t1878 = __loadI64($l11 + 18880);
__storeI64($l110 + 16, $t1878);
} while (false);
__storeI32((($l50 + (__mul32((($l34 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF) + 640, $l35);
} while (false);
F932::run($l1, ($l11 + 5728) & 0xFFFFFFFF, $l8, $l26, (int)(($l6 !== 0)));
$t1879 = __loadI32($l11 + 5944);
$l6 = $t1879;
do {
$t1880 = __loadI64($l11 + 5952);
$l34 = $t1880;
$t1881 = __loadI64($l11 + 5960);
$l47 = $t1881;
$t1882 = __ltu64($l34, $l47);
if ($t1882) { break 1; }
F68::run(($l11 + 24) & 0xFFFFFFFF, $l6, $l34, $l47, 104, 1731748763);
__storeI64($l11 + 5944, 0);
$t1883 = __loadI32($l11 + 24);
$l6 = $t1883;
__storeI32($l11 + 5944, $l6);
$t1884 = __loadI64($l11 + 32);
__storeI64($l11 + 5960, $t1884);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + (__mul32((($l34 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l11 + 5728) & 0xFFFFFFFF, 104);
__storeI64($l11 + 5952, __add64($l34, 1));
continue 1;
}
} while (false);
F38::run(865874381, 5733);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5747);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 5750);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 5800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5814);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 5817);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5857);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5891);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5936);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6035);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 6029);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 6028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6042);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 6074);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 5402);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1885 = ($l47 !== 1);
if ($t1885) { break 1; }
$t1886 = F55::run($l15, \unpack('e', \pack('q', $l48))[1]);
__storeF64((($l32 + $l50) & 0xFFFFFFFF), $t1886);
break 3;
} while (false);
do {
$l28 = $l28 & 255;
$t1887 = ($l28 !== 4);
if ($t1887) { break 1; }
__storeI328((($l35 + $l6) & 0xFFFFFFFF), 1);
__storeF64((($l103 + $l50) & 0xFFFFFFFF), (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0));
__storeI328((($l59 + $l6) & 0xFFFFFFFF), 1);
break 3;
} while (false);
__storeI328((($l59 + $l6) & 0xFFFFFFFF), 1);
$t1888 = $l28;
if ($t1888) { break 2; }
__storeI328((($l105 + $l6) & 0xFFFFFFFF), 1);
break 2;
} while (false);
__storeI328($l11 + 5968, 0);
do {
$t1889 = __ltu64($l34, $l93);
if ($t1889) { break 1; }
F68::run(($l11 + 192) & 0xFFFFFFFF, $l51, $l34, $l93, 1, 1731748763);
$t1890 = __loadI32($l11 + 192);
$l51 = $t1890;
$t1891 = __loadI64($l11 + 200);
$l93 = $t1891;
} while (false);
__storeI328((($l51 + $l6) & 0xFFFFFFFF), 0);
do {
$t1892 = __ltu64($l34, $l89);
if ($t1892) { break 1; }
$t1893 = ($l34 === -1);
if ($t1893) { break 4; }
F68::run(($l11 + 176) & 0xFFFFFFFF, $l58, $l34, $l89, 1, 1731748763);
$t1894 = __loadI32($l11 + 176);
$l58 = $t1894;
$t1895 = __loadI64($l11 + 184);
$l89 = $t1895;
} while (false);
__storeI328((($l58 + $l6) & 0xFFFFFFFF), 0);
$t1896 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1897 = $t1896;
if ($t1897) { break 1; }
__storeI328((($l59 + $l6) & 0xFFFFFFFF), 1);
__storeI328((($l105 + $l6) & 0xFFFFFFFF), 1);
} while (false);
$l34 = __add64($l34, 1);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l50 = ($l50 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F44::run(865874381, 4312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1898 = __loadI328U($l9 + 14);
$l6 = $t1898;
$t1899 = __loadI328U($l9 + 13);
$l50 = $t1899;
$t1900 = __loadI32($l9);
$l51 = $t1900;
$t1901 = __loadI32($l1 + 256);
$l9 = ($t1901 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
do {
do {
do {
do {
$t1902 = ($l59 === 0);
if ($t1902) { break 1; }
$t1903 = __loadI32($l11 + 18464);
$t1904 = __loadI64($l11 + 18472);
$l34 = $t1904;
F1733::run(($l11 + 776) & 0xFFFFFFFF, ($l9 + 760) & 0xFFFFFFFF, $l82, (($l34 === 0)) ? 437376 : $t1903, $l34);
$t1905 = __loadI64($l11 + 776);
$l47 = $t1905;
$l34 = __add64($l47, $l69);
$t1906 = ((int)(($l69 < 0))) ^ ((int)(($l34 < $l47)));
if ($t1906) { break 4; }
$t1907 = __loadI64($l11 + 784);
$l48 = $t1907;
$l47 = __add64($l34, $l48);
$t1908 = __ltu64($l47, $l34);
if ($t1908) { break 12; }
$t1909 = __loadI32($l9 + 876);
$l9 = $t1909;
$l9 = (($l9 > 1)) ? $l9 : 1;
do {
$t1910 = !__ltu64($l45, $l47);
if ($t1910) { break 1; }
$t1911 = __loadI32($l11 + 18416);
$t1912 = __loadI64($l11 + 18424);
$l45 = $t1912;
$t1913 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, (($l66 === 0)) ? 437376 : $l52, $l66, $l47, $l61, $l61, $l69, $l44, (($l45 === 0)) ? 437376 : $t1911, $l45);
$l45 = $t1913;
} while (false);
$l46 = $l9;
$t1914 = __loadI32($l11 + 9416);
$t1915 = __loadI64($l11 + 9424);
$l65 = $t1915;
$l9 = (($l65 === 0)) ? 437376 : $t1914;
$l47 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1916 = F1025::run($l9, $l65, $l45, $l47, $l34, $l46, $l48);
$t1917 = $t1916 & 1;
if ($t1917) { break 2; }
$t1918 = ($l47 === -1);
if ($t1918) { break 8; }
$l47 = __add64($l47, 1);
continue 1;
}
} while (false);
F1195::run(($l11 + 9416) & 0xFFFFFFFF, $l45, $l47, $l34, $l46, $l48);
$l65 = __add64($l47, $l46);
$t1919 = __ltu64($l65, $l47);
if ($t1919) { break 7; }
$l61 = (__ltu64($l61, $l65)) ? $l65 : $l61;
$l6 = $l6 & 1;
$l50 = $l50 & 1;
$t1920 = __ltu64($l66, $l84);
if ($t1920) { break 3; }
$t1921 = ($l66 !== -1);
if ($t1921) { break 2; }
F44::run(865874381, 1524);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1922 = __loadI32($l11 + 18440);
$t1923 = __loadI64($l11 + 18448);
$l34 = $t1923;
F1733::run(($l11 + 792) & 0xFFFFFFFF, ($l9 + 824) & 0xFFFFFFFF, $l85, (($l34 === 0)) ? 437376 : $t1922, $l34);
$t1924 = __loadI64($l11 + 792);
$l34 = $t1924;
$l47 = __add64($l34, $l86);
$t1925 = ((int)(($l86 < 0))) ^ ((int)(($l47 < $l34)));
if ($t1925) { break 12; }
$t1926 = __loadI64($l11 + 800);
$l46 = $t1926;
$t1927 = __loadI32($l11 + 18416);
$l14 = $t1927;
$t1928 = __loadI64($l11 + 18424);
$l75 = $t1928;
do {
$t1929 = __loadI32($l9 + 812);
$l9 = $t1929;
$l48 = ((($l9 > 1)) ? $l9 : 1);
$t1930 = !__ltu64($l45, $l48);
if ($t1930) { break 1; }
$t1931 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, (($l66 === 0)) ? 437376 : $l52, $l66, $l48, $l61, $l61, $l69, $l44, (($l75 === 0)) ? 437376 : $l14, $l75);
$l45 = $t1931;
} while (false);
$l14 = (($l75 === 0)) ? 437376 : $l14;
$l53 = (($l66 === 0)) ? 437376 : $l52;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1932 = __loadI32($l11 + 9416);
$t1933 = __loadI64($l11 + 9424);
$l67 = $t1933;
$l9 = (($l67 === 0)) ? 437376 : $t1932;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1934 = F1025::run($l9, $l67, $l45, $l47, $l34, $l46, $l48);
$t1935 = $t1934 & 1;
if ($t1935) { break 2; }
$l34 = __add64($l34, 1);
$t1936 = ($l34 === 0);
if ($t1936) { break 10; }
$l65 = __add64($l34, $l48);
$t1937 = __ltu64($l65, $l34);
if ($t1937) { break 11; }
$t1938 = !__ltu64($l45, $l65);
if ($t1938) { continue 1; }
break;
}
$t1939 = F1781::run(($l11 + 18568) & 0xFFFFFFFF, ($l11 + 18544) & 0xFFFFFFFF, ($l11 + 9416) & 0xFFFFFFFF, $l53, $l66, $l65, $l61, $l61, $l69, $l44, $l14, $l75);
$l45 = $t1939;
continue 2;
} while (false);
break;
}
F1195::run(($l11 + 9416) & 0xFFFFFFFF, $l45, $l47, $l34, $l46, $l48);
$l65 = __add64($l47, $l46);
$t1940 = __ltu64($l65, $l47);
if ($t1940) { break 9; }
$l61 = (__ltu64($l61, $l65)) ? $l65 : $l61;
$l6 = $l6 & 1;
$l50 = $l50 & 1;
$t1941 = __ltu64($l66, $l84);
if ($t1941) { break 2; }
$t1942 = ($l66 === -1);
if ($t1942) { break 10; }
} while (false);
F68::run(($l11 + 760) & 0xFFFFFFFF, $l52, $l66, $l84, 48, 1731748763);
$t1943 = __loadI32($l11 + 760);
$l52 = $t1943;
$t1944 = __loadI64($l11 + 768);
$l84 = $t1944;
} while (false);
$l68 = __add64($l68, 1);
$l9 = ($l52 + (__mul32((($l66 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI328($l9 + 42, $l6);
__storeI328($l9 + 41, $l50);
__storeI328($l9 + 40, 0);
__storeI32($l9 + 36, $l7);
__storeI32($l9 + 32, $l51);
__storeI64($l9 + 24, $l46);
__storeI64($l9 + 16, $l47);
__storeI64($l9 + 8, $l48);
__storeI64($l9, $l34);
$l66 = __add64($l66, 1);
continue 2;
} while (false);
break;
}
F38::run(865874381, 1446);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1499);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1514);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1596);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1601);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 1645);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1460);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(865874381, 1547);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l48 = __add64($l48, -1);
$l6 = ($l6 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F44::run(865874381, 701);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 621);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 614);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 587);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(865874381, 552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(865874381, 520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l65 = __add64($l65, 1);
} while (false);
$l34 = __add64($l34, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l65 = __add64($l65, 1);
continue 1;
}
}
}
