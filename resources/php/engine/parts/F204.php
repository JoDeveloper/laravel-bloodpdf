<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F204 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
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
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0;
$l70 = 0;
$l71 = 0.0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0;
$l75 = 0.0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0;
$l92 = 0;
$l93 = 0;
$l94 = 0.0;
$l95 = 0.0;
$l96 = 0.0;
$l97 = 0.0;
$l98 = 0.0;
$l99 = 0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l12 = ($__bloodpdfEngineG0 - 2400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
__fill($__bloodpdfEngineM, ($l12 + 1808) & 0xFFFFFFFF, 0, 232);
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$l14 = $l4;
$t1 = !__ltu64($l14, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l15 = ($t2 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
do {
$t3 = ($l3 === 4294967295);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 3293);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$t6 = __loadI328U((($l15 + 1360) & 0xFFFFFFFF));
$t7 = $t6;
if ($t7) { break 1; }
$t8 = F934::run(($l15 + 1416) & 0xFFFFFFFF, $l8);
$t9 = (((int)(($t8 <= (0.0)))) === 0);
if ($t9) { break 1; }
$t10 = __loadI328U($l15 + 2898);
$t11 = ($t10 === 2);
if ($t11) { break 1; }
$t12 = __loadI328U($l15 + 2852);
$l13 = (int)(($t12 === 0));
} while (false);
__storeI328($l1 + 3293, 0);
F148::run(($l12 + 2192) & 0xFFFFFFFF, $l15, $l7);
F149::run(($l12 + 2160) & 0xFFFFFFFF, $l15);
F150::run(($l12 + 2128) & 0xFFFFFFFF, $l15, $l7);
do {
$t13 = ($l3 === 4294967295);
if ($t13) { break 1; }
F938::run(($l12 + 600) & 0xFFFFFFFF, ($l1 + 1360) & 0xFFFFFFFF, $l3, $l9);
$t14 = __loadI64($l12 + 616);
__storeI64($l12 + 1024, $t14);
$t15 = __loadI64($l12 + 608);
__storeI64($l12 + 1016, $t15);
$t16 = __loadI64($l12 + 600);
__storeI64($l12 + 1008, $t16);
break 4;
} while (false);
$t17 = __loadI64($l9 + 16);
$l16 = $t17;
__storeI64($l12 + 1024, $l16);
$t18 = __loadI64($l9 + 8);
__storeI64($l12 + 1016, $t18);
$t19 = __loadI64($l9);
__storeI64($l12 + 1008, $t19);
$t20 = ($l16 > 0);
if ($t20) { break 2; }
$t21 = ($l16 === -5764607523034234880);
if ($t21) { break 2; }
break 3;
} while (false);
F41::run(199775997, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run(($l12 + 1008) & 0xFFFFFFFF);
} while (false);
$t22 = __loadI64($l12 + 1024);
__storeI64($l12 + 2120, $t22);
$t23 = __loadI64($l12 + 1016);
__storeI64($l12 + 2112, $t23);
$t24 = __loadI64($l12 + 1008);
__storeI64($l12 + 2104, $t24);
$l17 = 1;
do {
$t25 = $l10 & 255;
if ($t25) { break 1; }
$t26 = __loadI328U((($l15 + 1336) & 0xFFFFFFFF));
$l17 = (int)(($t26 !== 0));
} while (false);
$l9 = ($l15 + 1504) & 0xFFFFFFFF;
$l18 = ($l15 + 1552) & 0xFFFFFFFF;
$l19 = 0.0;
$l20 = 0.0;
do {
$t27 = __loadI328U($l15 + 2893);
$l21 = $t27;
$t28 = $l21;
if ($t28) { break 1; }
$t29 = __loadF64($l15 + 2736);
$l20 = $t29;
$t30 = __loadF64($l15 + 2728);
$l19 = $t30;
} while (false);
$t31 = __loadI328U($l9);
$l22 = $t31;
$t32 = __loadI328U($l18);
$l23 = $t32;
$t33 = __loadI328U($l15 + 2894);
$l9 = $t33;
F939::run(($l12 + 2088) & 0xFFFFFFFF, ($l15 + 2520) & 0xFFFFFFFF);
F939::run(($l12 + 2072) & 0xFFFFFFFF, ($l15 + 2552) & 0xFFFFFFFF);
F939::run(($l12 + 2056) & 0xFFFFFFFF, ($l15 + 2568) & 0xFFFFFFFF);
F939::run(($l12 + 2040) & 0xFFFFFFFF, ($l15 + 2536) & 0xFFFFFFFF);
F940::run(($l12 + 1808) & 0xFFFFFFFF, $l1, $l5, $l6);
$t34 = __loadI32($l12 + 1808);
$l24 = $t34;
$l6 = 0;
__storeI64($l12 + 1808, 0);
$t35 = __loadI64($l12 + 1816);
$l25 = $t35;
__storeI64($l12 + 1816, 0);
$t36 = __loadI64($l12 + 1824);
$l26 = $t36;
__storeI64($l12 + 1824, 0);
$t37 = __loadI32($l12 + 1832);
$l27 = $t37;
__storeI64($l12 + 1832, 0);
$t38 = __loadI64($l12 + 1840);
$l28 = $t38;
__storeI64($l12 + 1840, 0);
$t39 = __loadI64($l12 + 1848);
$l29 = $t39;
__storeI64($l12 + 1848, 0);
$t40 = __loadI64($l12 + 1872);
$l30 = $t40;
__storeI64($l12 + 1872, 0);
$t41 = __loadI64($l12 + 1864);
$l31 = $t41;
__storeI64($l12 + 1864, 0);
$t42 = __loadI32($l12 + 1856);
$l32 = $t42;
__storeI64($l12 + 1856, 0);
$t43 = __loadI32($l12 + 1880);
$l33 = $t43;
__storeI64($l12 + 1880, 0);
$t44 = __loadI64($l12 + 1888);
$l34 = $t44;
$t45 = __loadI64($l12 + 1896);
$l35 = $t45;
__storeI64($l12 + 1896, 0);
__storeI64($l12 + 1888, 0);
$t46 = __loadI64($l12 + 1920);
$l36 = $t46;
$t47 = __loadI64($l12 + 1912);
$l37 = $t47;
$t48 = __loadI32($l12 + 1904);
$l38 = $t48;
__storeI64($l12 + 1920, 0);
__storeI64($l12 + 1912, 0);
__storeI64($l12 + 1904, 0);
$t49 = __loadI64($l12 + 1944);
$l39 = $t49;
$t50 = __loadI64($l12 + 1936);
$l40 = $t50;
$t51 = __loadI32($l12 + 1928);
$l41 = $t51;
__storeI64($l12 + 1944, 0);
__storeI64($l12 + 1936, 0);
__storeI64($l12 + 1928, 0);
$t52 = __loadI64($l12 + 1968);
$l42 = $t52;
$t53 = __loadI64($l12 + 1960);
$l43 = $t53;
$t54 = __loadI32($l12 + 1952);
$l44 = $t54;
__storeI64($l12 + 1968, 0);
__storeI64($l12 + 1960, 0);
__storeI64($l12 + 1952, 0);
$t55 = __loadI64($l12 + 1992);
$l45 = $t55;
$t56 = __loadI64($l12 + 1984);
$l46 = $t56;
$t57 = __loadI32($l12 + 1976);
$l47 = $t57;
$t58 = __loadI328U($l12 + 2032);
$l48 = $t58;
__storeI64($l12 + 1992, 0);
__storeI64($l12 + 1984, 0);
__storeI64($l12 + 1976, 0);
$t59 = __loadI64($l12 + 2016);
$l49 = $t59;
$t60 = __loadI64($l12 + 2008);
$l50 = $t60;
$t61 = __loadI32($l12 + 2000);
$l51 = $t61;
__storeI64($l12 + 2016, 0);
__storeI64($l12 + 2008, 0);
__storeI64($l12 + 2000, 0);
do {
do {
do {
$t62 = __loadI64($l12 + 2024);
$l52 = $t62;
$t63 = ($l52 === 0);
if ($t63) { break 1; }
$l53 = ((($l12 + 736) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l54 = ($l12 + 936) & 0xFFFFFFFF;
$l55 = $l17 & $l9;
$l9 = $l33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t64 = ($l34 !== $l6);
if ($t64) { break 1; }
$l6 = $l34;
break 3;
} while (false);
$l6 = __add64($l6, 1);
$t65 = __loadI328U($l9);
$l5 = $t65;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t66 = ($l5 !== 1);
if ($t66) { continue 1; }
break;
}
$l6 = __add64($l6, -1);
} while (false);
$l5 = (int)(__ltu64($l6, $l34));
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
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
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = $l57;
$l61 = $l56;
$t67 = ($l58 === $l46);
if ($t67) { break 2; }
$l62 = ($l47 + (__mul32((($l58 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t68 = __loadI64($l62 + 8);
$l16 = $t68;
$l57 = __add64($l60, $l16);
$t69 = __ltu64($l57, $l60);
if ($t69) { break 3; }
$t70 = __loadI328U($l62 + 36);
$l9 = $t70;
$t71 = __loadI328U($l62 + 37);
$l18 = $t71;
do {
do {
$t72 = __loadI328U($l62 + 24);
$t73 = ($t72 === 0);
if ($t73) { break 1; }
$t74 = __loadI64($l1 + 264);
$t75 = __loadI32($l62 + 32);
$l63 = $t75;
$t76 = !__ltu64($l63, $t74);
if ($t76) { break 6; }
$l56 = 1;
$t77 = __loadI32($l1 + 256);
$l63 = ($t77 + (__mul32($l63, 2936))) & 0xFFFFFFFF;
$t78 = F941::run($l63);
$t79 = $t78 & 1;
if ($t79) { break 2; }
$t80 = __loadI328U((($l63 + 1360) & 0xFFFFFFFF));
$t81 = $t80;
if ($t81) { break 2; }
$t82 = F934::run(($l63 + 1416) & 0xFFFFFFFF, -1.0);
$t83 = ($t82 > (0.0));
if ($t83) { break 2; }
} while (false);
$l56 = $l61;
} while (false);
$l58 = __add64($l58, 1);
$l59 = (((int)(($l9 === 8))) & ((int)(__ltu64(127, $l16)))) | $l59;
$l5 = $l18 | $l5;
$t84 = __ltu64(255, $l16);
if ($t84) { continue 1; }
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = (__ltu64($l16, $l6)) ? $l6 : $l16;
$l9 = (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t85 = ($l16 === $l6);
if ($t85) { continue 3; }
$t86 = ($l60 === $l6);
if ($t86) { break 7; }
$l6 = __add64($l6, 1);
$t87 = __loadI32($l62);
$l18 = ($t87 + $l9) & 0xFFFFFFFF;
$t88 = __loadI328U((($l18 + 4) & 0xFFFFFFFF));
$l5 = $t88 | $l5;
$l61 = ($l9 + 32) & 0xFFFFFFFF;
$l9 = $l61;
$t89 = ($l21 === 0);
if ($t89) { continue 1; }
$l9 = $l61;
$t90 = __loadI32($l18);
$l18 = $t90;
$t91 = ($l18 === 4294967295);
if ($t91) { continue 1; }
break;
}
$l9 = 0;
do {
$t92 = __loadI64($l1 + 1344);
$t93 = !__ltu64($l18, $t92);
if ($t93) { break 1; }
$t94 = __loadI32($l1 + 1336);
$t95 = __loadI32((($t94 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t95;
} while (false);
$t96 = __loadI64($l1 + 264);
$t97 = !__ltu64($l9, $t96);
if ($t97) { break 7; }
$t98 = __loadI32($l1 + 256);
$t99 = F941::run(($t98 + (__mul32($l9, 2936))) & 0xFFFFFFFF);
$l56 = $t99 | $l56;
continue 1;
}
break;
}
} while (false);
$t100 = __loadI64($l1 + 264);
$t101 = !__ltu64($l14, $t100);
if ($t101) { break 5; }
$l64 = (int)(($l50 === 0));
$l65 = (((($l48 | $l61) | $l5) ^ 4294967295) & $l64) & $l13;
$t102 = __loadI32($l1 + 256);
$t103 = __loadI328U((($t102 + (__mul32($l4, 2936))) & 0xFFFFFFFF) + 2917);
$l66 = $t103;
do {
do {
do {
do {
$t104 = ($l21 === 0);
if ($t104) { break 1; }
$t105 = ($l60 === 0);
if ($t105) { break 1; }
$t106 = $l65 & $l59;
if ($t106) { break 1; }
F942::run($l54, $l1, (($l46 === 0)) ? 437376 : $l47, $l46, (($l40 === 0)) ? 437376 : $l41, $l40, (($l43 === 0)) ? 437376 : $l44, $l43, $l15, $l52, $l60, (int)((($l66 & 255) !== 0)));
__storeI328($l12 + 928, 1);
__copy($__bloodpdfEngineM, ($l12 + 1528) & 0xFFFFFFFF, ($l12 + 928) & 0xFFFFFFFF, 80);
break 2;
} while (false);
__storeI328($l12 + 928, 0);
__copy($__bloodpdfEngineM, ($l12 + 1528) & 0xFFFFFFFF, ($l12 + 928) & 0xFFFFFFFF, 80);
$t107 = ($l21 === 0);
if ($t107) { break 2; }
} while (false);
do {
do {
$t108 = __loadI328U($l12 + 1528);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
$l6 = 0;
F19::run(($l12 + 576) & 0xFFFFFFFF, $l60, 0, $l52, 0);
$t110 = __loadI64($l12 + 584);
$l5 = (int)(($t110 !== 0));
$t111 = __loadI64($l12 + 576);
$l58 = $t111;
$l18 = __mul32((($l58 & 0xFFFFFFFF)), 24);
$l67 = 0.0;
$t112 = __loadI32($l12 + 1536);
$l9 = $t112;
$t113 = __loadI64($l12 + 1544);
$l16 = $t113;
$l68 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t114 = ($l52 === $l6);
if ($t114) { break 2; }
$t115 = ($l16 === $l6);
if ($t115) { break 12; }
$t116 = F943::run($l9);
$t117 = F55::run($l68, $t116);
$l68 = $t117;
$t118 = $l5;
if ($t118) { break 13; }
$t119 = !__ltu64((__add64($l58, $l6)), $l16);
if ($t119) { break 14; }
$l6 = __add64($l6, 1);
$t120 = F943::run(($l9 + $l18) & 0xFFFFFFFF);
$t121 = F55::run($l67, $t120);
$l67 = $t121;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l57 = __add64($l52, 1);
$t122 = ($l57 === 0);
if ($t122) { break 13; }
$l9 = $l66 & 255;
$l69 = ($l9) ? 0 : $l52;
$l70 = ($l9) ? $l52 : 0;
$l71 = 0.0;
$t123 = __loadI32($l12 + 1560);
$l9 = $t123;
$t124 = __loadI64($l12 + 1568);
$l72 = $t124;
$l16 = 0;
$l6 = 0;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t125 = ($l60 === $l6);
if ($t125) { break 3; }
F19::run(($l12 + 560) & 0xFFFFFFFF, $l6, 0, $l57, 0);
$t126 = __loadI64($l12 + 568);
$t127 = (((int)(($t126 === 0))) === 0);
if ($t127) { break 15; }
$t128 = __loadI64($l12 + 560);
$l74 = $t128;
$l58 = __add64($l74, $l70);
$t129 = __ltu64($l58, $l74);
if ($t129) { break 16; }
$t130 = !__ltu64($l58, $l72);
if ($t130) { break 17; }
$t131 = F943::run(($l9 + (__mul32((($l58 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t132 = F55::run($l73, $t131);
$l73 = $t132;
$l58 = __add64($l16, $l69);
$t133 = __ltu64($l58, $l16);
if ($t133) { break 18; }
$t134 = !__ltu64($l58, $l72);
if ($t134) { break 19; }
$l6 = __add64($l6, 1);
$l16 = __add64($l16, $l57);
$t135 = F943::run(($l9 + (__mul32((($l58 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t136 = F55::run($l71, $t135);
$l71 = $t136;
continue 1;
}
} while (false);
$l59 = ($l47 + 8) & 0xFFFFFFFF;
$l61 = 0;
$l58 = 0;
$t137 = __loadF64($l12 + 2088);
$t138 = __loadI328U($l12 + 2100);
$t139 = F944::run($t137, $t138);
$l68 = $t139;
$t140 = __loadF64($l12 + 2072);
$t141 = __loadI328U($l12 + 2084);
$t142 = F944::run($t140, $t141);
$l67 = $t142;
$t143 = __loadF64($l12 + 2056);
$t144 = __loadI328U($l12 + 2068);
$t145 = F944::run($t143, $t144);
$l73 = $t145;
$t146 = __loadF64($l12 + 2040);
$t147 = __loadI328U($l12 + 2052);
$t148 = F944::run($t146, $t147);
$l71 = $t148;
$l18 = 1;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l59 + (__mul32((($l58 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l5;
$l57 = $l58;
$t149 = ($l46 === $l57);
if ($t149) { break 2; }
$l5 = ($l9 + 40) & 0xFFFFFFFF;
$l58 = __add64($l57, 1);
$t150 = __loadI64($l9);
$l16 = $t150;
$t151 = ($l16 === 0);
if ($t151) { continue 1; }
break;
}
$l56 = ($l9 + 4294967288) & 0xFFFFFFFF;
do {
$t152 = $l61 & 1;
if ($t152) { break 1; }
$t153 = __loadI32($l56);
$l18 = $t153;
$t154 = __loadI64($l18 + 8);
$l60 = $t154;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l72 = (__ltu64($l60, $l6)) ? $l6 : $l60;
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t155 = ($l60 === $l6);
if ($t155) { break 3; }
$t156 = ($l72 === $l6);
if ($t156) { break 23; }
$l6 = __add64($l6, 1);
$t157 = __loadI32($l18);
$l61 = $t157;
$l5 = ($l61 + $l9) & 0xFFFFFFFF;
$l62 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l62;
$t158 = __loadI328U($l5);
$t159 = $t158;
if ($t159) { continue 1; }
break;
}
$l9 = 0;
do {
$t160 = __loadI64($l1 + 1344);
$t161 = __loadI32((((($l61 + $l62) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF));
$l5 = $t161;
$t162 = !__ltu64($l5, $t160);
if ($t162) { break 1; }
$t163 = __loadI32($l1 + 1336);
$t164 = __loadI32((($t163 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t164;
} while (false);
$t165 = __loadI64($l1 + 264);
$t166 = !__ltu64($l9, $t165);
if ($t166) { break 23; }
$t167 = __loadI32($l1 + 256);
$l9 = ($t167 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t168 = __loadF64($l9 + 2520);
$t169 = __loadI328U((($l9 + 2532) & 0xFFFFFFFF));
$t170 = F944::run($t168, $t169);
$t171 = F55::run($l68, $t170);
$l68 = $t171;
continue 1;
}
} while (false);
$l74 = (__ltu64($l16, 128)) ? $l16 : 128;
$t172 = __loadI32($l56);
$l56 = $t172;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t173 = ($l6 !== $l74);
if ($t173) { break 1; }
$l61 = 1;
$l18 = 0;
$l6 = $l57;
continue 4;
} while (false);
$l72 = __add64($l6, 1);
$l18 = ($l56 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t174 = __loadI64($l18 + 8);
$l16 = $t174;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = (__ltu64($l16, $l6)) ? $l6 : $l16;
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t175 = ($l16 !== $l6);
if ($t175) { break 1; }
$l6 = $l72;
continue 4;
} while (false);
$t176 = ($l60 === $l6);
if ($t176) { break 25; }
$l6 = __add64($l6, 1);
$t177 = __loadI32($l18);
$l61 = $t177;
$l5 = ($l61 + $l9) & 0xFFFFFFFF;
$l62 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l62;
$t178 = __loadI328U($l5);
$t179 = $t178 & 1;
if ($t179) { continue 1; }
break;
}
$l9 = 0;
do {
$t180 = __loadI64($l1 + 1344);
$l5 = ((($l61 + $l62) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF;
$t181 = __loadI32($l5);
$l61 = $t181;
$t182 = !__ltu64($l61, $t180);
if ($t182) { break 1; }
$t183 = __loadI32($l1 + 1336);
$t184 = __loadI32((($t183 + (($l61 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t184;
} while (false);
$t185 = __loadI64($l1 + 264);
$t186 = !__ltu64($l9, $t185);
if ($t186) { break 25; }
$t187 = __loadI6416U($l5 + 20);
$l60 = $t187;
$t188 = __loadI32($l1 + 256);
$l61 = ($t188 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
do {
$t189 = __loadI32($l5 + 4);
$l9 = $t189;
$t190 = $l9;
if ($t190) { break 1; }
$t191 = __loadF64($l61 + 2568);
$t192 = __loadI328U((($l61 + 2580) & 0xFFFFFFFF));
$t193 = F944::run($t191, $t192);
$t194 = F55::run($l73, $t193);
$l73 = $t194;
} while (false);
$t195 = __ltu64((__add64($l60, $l9)), $l52);
if ($t195) { continue 1; }
$t196 = __loadF64($l61 + 2536);
$t197 = __loadI328U((($l61 + 2548) & 0xFFFFFFFF));
$t198 = F944::run($t196, $t197);
$t199 = F55::run($l71, $t198);
$l71 = $t199;
continue 1;
}
break;
}
} while (false);
break;
}
$t200 = $l18 & 1;
if ($t200) { break 1; }
$t201 = !__ltu64($l6, $l46);
if ($t201) { break 23; }
$l9 = ($l47 + (__mul32((($l6 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t202 = __loadI64($l9 + 8);
$l6 = $t202;
$l16 = __add64($l6, -1);
$t203 = __ltu64($l6, $l16);
if ($t203) { break 22; }
$t204 = __loadI32($l9);
$l62 = ($t204 + (((($l16 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t205 = __loadI64($l62 + 8);
$l16 = $t205;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = (__ltu64($l16, $l6)) ? $l6 : $l16;
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t206 = ($l16 === $l6);
if ($t206) { break 3; }
$t207 = ($l60 === $l6);
if ($t207) { break 26; }
$l6 = __add64($l6, 1);
$t208 = __loadI32($l62);
$l18 = $t208;
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l61 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l61;
$t209 = __loadI328U($l5);
$t210 = $t209;
if ($t210) { continue 1; }
break;
}
$l9 = 0;
do {
$t211 = __loadI64($l1 + 1344);
$t212 = __loadI32((((($l18 + $l61) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF));
$l5 = $t212;
$t213 = !__ltu64($l5, $t211);
if ($t213) { break 1; }
$t214 = __loadI32($l1 + 1336);
$t215 = __loadI32((($t214 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t215;
} while (false);
$t216 = __loadI64($l1 + 264);
$t217 = !__ltu64($l9, $t216);
if ($t217) { break 26; }
$t218 = __loadI32($l1 + 256);
$l9 = ($t218 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t219 = __loadF64($l9 + 2552);
$t220 = __loadI328U((($l9 + 2564) & 0xFFFFFFFF));
$t221 = F944::run($t219, $t220);
$t222 = F55::run($l67, $t221);
$l67 = $t222;
continue 1;
}
} while (false);
$l75 = $l68 * (0.5);
$l76 = $l67 * (0.5);
$l77 = $l73 * (0.5);
$l78 = $l71 * (0.5);
$l68 = 0.0;
$l67 = 0.0;
$l71 = 0.0;
$l73 = 0.0;
break 2;
} while (false);
$t223 = __loadF64($l12 + 2216);
$l73 = $t223;
$t224 = __loadF64($l12 + 2208);
$l71 = $t224;
$t225 = __loadF64($l12 + 2200);
$l67 = $t225;
$t226 = __loadF64($l12 + 2192);
$l68 = $t226;
$l75 = 0.0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
} while (false);
__storeF64($l12 + 1496, $l68);
__storeF64($l12 + 1504, $l67);
__storeF64($l12 + 1512, $l71);
__storeF64($l12 + 1520, $l73);
$t227 = __loadF64($l12 + 2176);
$l79 = $t227;
$t228 = __loadF64($l12 + 2160);
$l80 = $t228;
$t229 = __loadF64($l12 + 2168);
$l81 = ($l21) ? $l78 : $t229;
$t230 = __loadF64($l12 + 2184);
$l82 = ($l21) ? $l77 : $t230;
$l83 = $l81 + ($l82 + ($l73 + $l67));
do {
$t231 = (($l10 & 255) === 1);
if ($t231) { break 1; }
F197::run(($l12 + 544) & 0xFFFFFFFF, ($l15 + 1320) & 0xFFFFFFFF, $l7);
do {
$t232 = __loadI64($l12 + 544);
$t233 = ($t232 !== 1);
if ($t233) { break 1; }
$t234 = __loadI328U((($l15 + 2853) & 0xFFFFFFFF));
$t235 = __loadI64($l12 + 552);
$t236 = F151::run($t234, \unpack('e', \pack('q', $t235))[1], $l67, $l73, $l81, $l82);
$t237 = F945::run($l15, $t236, $l7, $l67, $l73, $l81, $l82);
$l11 = $l83 + $t237;
break 2;
} while (false);
$l11 = 0.0;
$t238 = __loadF64($l12 + 2152);
$t239 = __loadF64($l12 + 2136);
$l77 = ($l7 - (($l23 & 255) ? $t238 : (0.0))) - (($l22 & 255) ? $t239 : (0.0));
$t240 = ($l77 < (0.0));
if ($t240) { break 1; }
$t241 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l77))[1]) & 9223372036854775807));
if ($t241) { break 1; }
$l11 = (($l77 > (0.0))) ? $l77 : (0.0);
} while (false);
$l54 = 0;
do {
$t242 = ($l17 === 0);
if ($t242) { break 1; }
$l84 = 0.0;
$l77 = 0.0;
break 26;
} while (false);
F197::run(($l12 + 528) & 0xFFFFFFFF, ($l15 + 1368) & 0xFFFFFFFF, $l7);
$l84 = 0.0;
$l77 = 0.0;
$t243 = __loadI64($l12 + 528);
$t244 = ($t243 === 1);
if ($t244) { break 23; }
break 24;
} while (false);
F38::run(199775997, 450);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 523);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 554);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 585);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 666);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 661);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 671);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 698);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 697);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 693);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 710);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 787);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 811);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 842);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 861);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 909);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 904);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 922);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 946);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l6 = __add64($l52, 1);
$t245 = (((int)(($l6 === 0))) === 0);
if ($t245) { break 1; }
F38::run(199775997, 1104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l77 = 0.0;
$t246 = __loadI328U((($l15 + 2853) & 0xFFFFFFFF));
$t247 = __loadI64($l12 + 536);
$t248 = F151::run($t246, \unpack('e', \pack('q', $t247))[1], $l67, $l73, $l81, $l82);
$l78 = $t248 - ($l19 * (__u64tof($l6)));
$t249 = ($l78 < (0.0));
if ($t249) { break 1; }
$t250 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l78))[1]) & 9223372036854775807));
if ($t250) { break 1; }
$l77 = (($l78 > (0.0))) ? $l78 : (0.0);
} while (false);
F197::run(($l12 + 512) & 0xFFFFFFFF, ($l15 + 1392) & 0xFFFFFFFF, $l7);
$t251 = __loadI64($l12 + 512);
$t252 = ($t251 !== 1);
if ($t252) { break 1; }
$l6 = __add64($l52, 1);
$t253 = ($l6 === 0);
if ($t253) { break 2; }
$l54 = 1;
$t254 = __loadI328U((($l15 + 2853) & 0xFFFFFFFF));
$t255 = __loadI64($l12 + 520);
$t256 = F151::run($t254, \unpack('e', \pack('q', $t255))[1], $l67, $l73, $l81, $l82);
$l67 = $t256 - ($l19 * (__u64tof($l6)));
$t257 = F55::run($l77, (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0));
$l84 = $t257;
} while (false);
do {
$l6 = __add64($l52, 1);
$t258 = ($l6 === 0);
if ($t258) { break 1; }
$l85 = ($l21) ? $l75 : $l80;
$l73 = $l68 + $l71;
$l86 = 10.0;
do {
$l67 = $l11 - $l83;
$l87 = (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0);
$l68 = $l19 * (__u64tof($l6));
$l67 = $l87 - $l68;
$t259 = ($l67 < (10.0));
if ($t259) { break 1; }
$l6 = \unpack('q', \pack('e', $l67))[1];
$t260 = __ltu64(9218868437227405312, ($l6 & 9223372036854775807));
if ($t260) { break 1; }
$l86 = (($l67 > (10.0))) ? $l67 : (\unpack('e', \pack('q', ($l6 & 4621819117588971520)))[1]);
} while (false);
$l88 = ($l21) ? $l76 : $l79;
$l67 = $l85 + $l73;
do {
$t261 = ($l54 === 0);
if ($t261) { break 1; }
$t262 = F54::run($l86, $l84);
$l86 = $t262;
} while (false);
$l89 = $l88 + $l67;
$l73 = 0.0;
$l6 = $l25;
$l9 = $l24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t263 = ($l6 === 0);
if ($t263) { break 2; }
$t264 = __loadI32($l9);
F153::run(($l12 + 624) & 0xFFFFFFFF, $l1, $l2, $t264, 0);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t265 = __loadF64($l12 + 624);
$t266 = F55::run($l73, $t265);
$l73 = $t266;
continue 1;
}
} while (false);
$l67 = ($l73 - $l83) - $l68;
$t267 = F55::run($l77, (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0));
$l90 = $t267;
$t268 = F720::run($l52, 16, 399551995);
$l9 = ($t268 & 0xFFFFFFFF);
$l61 = 0;
do {
$l5 = ((($l52 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l18 = (int)(($l5 === 0));
$t269 = $l18;
if ($t269) { break 1; }
__fill($__bloodpdfEngineM, $l9, 0, $l5);
} while (false);
__storeI64($l12 + 1472, 0);
__storeI64($l12 + 1488, $l52);
__storeI64($l12 + 1480, $l52);
__storeI32($l12 + 1472, $l9);
$t270 = F720::run($l52, 16, 399551995);
$l56 = ($t270 & 0xFFFFFFFF);
do {
$t271 = $l18;
if ($t271) { break 1; }
__fill($__bloodpdfEngineM, $l56, 0, $l5);
} while (false);
__storeI64($l12 + 1448, 0);
__storeI32($l12 + 1448, $l56);
$t272 = F721::run($l52, 8, 399551995);
$l6 = $t272;
__storeI64($l12 + 1424, 0);
__storeI64($l12 + 1440, $l52);
__storeI64($l12 + 1432, $l52);
$l59 = ($l6 & 0xFFFFFFFF);
__storeI32($l12 + 1424, $l59);
$t273 = F721::run($l52, 8, 399551995);
$l6 = $t273;
__storeI64($l12 + 1400, 0);
__storeI64($l12 + 1416, $l52);
__storeI64($l12 + 1408, $l52);
$l63 = ($l6 & 0xFFFFFFFF);
__storeI32($l12 + 1400, $l63);
$t274 = F721::run($l52, 8, 399551995);
$l6 = $t274;
__storeI64($l12 + 1376, 0);
__storeI64($l12 + 1392, $l52);
__storeI64($l12 + 1384, $l52);
__storeI6432($l12 + 1376, $l6);
$l16 = (__ltu64($l28, $l52)) ? $l28 : $l52;
$l9 = $l27;
$l5 = 8;
$l18 = $l32;
$l74 = $l52;
$l72 = $l52;
$l57 = $l52;
$l58 = $l52;
$l6 = 0;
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
$t275 = ($l16 === $l6);
if ($t275) { break 1; }
$t276 = __loadI328U((($l9 + 16) & 0xFFFFFFFF));
$t277 = ($t276 === 2);
if ($t277) { break 2; }
break 22;
} while (false);
__storeI64($l12 + 1464, $l57);
__storeI64($l12 + 1456, $l58);
__storeI64($l12 + 1488, $l74);
__storeI64($l12 + 1480, $l72);
do {
$t278 = ($l30 === 0);
if ($t278) { break 1; }
F70::run($l32);
} while (false);
do {
$t279 = ($l29 === 0);
if ($t279) { break 1; }
F70::run($l27);
} while (false);
$l91 = (int)(($l46 === 0));
$l92 = ($l64) ? 437376 : $l51;
$t280 = __loadF64($l12 + 2056);
$t281 = __loadI328U($l12 + 2068);
$t282 = F944::run($t280, $t281);
$t283 = __loadF64($l12 + 2040);
$t284 = __loadI328U($l12 + 2052);
$t285 = F944::run($t283, $t284);
F946::run($l1, $l2, ($l91) ? 437376 : $l47, $l46, $l92, $l50, $l86, $l19, $l21, $l55, $t282, $t285, ($l12 + 1528) & 0xFFFFFFFF, 0, ($l12 + 1472) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, ($l12 + 1424) & 0xFFFFFFFF, ($l12 + 1400) & 0xFFFFFFFF, ($l12 + 1376) & 0xFFFFFFFF);
$t286 = $l55;
if ($t286) { break 2; }
$t287 = __loadI32($l12 + 1472);
$l61 = $t287;
$t288 = __loadI64($l12 + 1488);
$l58 = $t288;
$t289 = __loadI64($l12 + 1480);
$l60 = $t289;
$l6 = 0;
$l67 = 0.0;
break 3;
} while (false);
$t290 = __loadF64((($l9 + 8) & 0xFFFFFFFF));
$l67 = $t290;
$t291 = (((int)(($l67 > (0.0)))) === 0);
if ($t291) { break 20; }
$t292 = !__ltu64($l6, $l72);
if ($t292) { break 4; }
$t293 = __loadI32($l12 + 1472);
$l62 = $t293;
do {
$t294 = ($l74 !== 0);
if ($t294) { break 1; }
__storeI64($l12 + 2344, 0);
__storeI64($l12 + 2360, 0);
__storeI64($l12 + 2352, $l72);
__storeI32($l12 + 2344, $l62);
F947::run(($l12 + 2344) & 0xFFFFFFFF, $l72, $l72, 399551995);
__storeI64($l12 + 1472, 0);
$t295 = __loadI32($l12 + 2344);
$l62 = $t295;
__storeI32($l12 + 1472, $l62);
$t296 = __loadI64($l12 + 2360);
$l74 = $t296;
$t297 = __loadI64($l12 + 2352);
$l72 = $t297;
} while (false);
$l62 = ($l62 + $l5) & 0xFFFFFFFF;
__storeF64($l62, $l67);
__storeI64((($l62 + 4294967288) & 0xFFFFFFFF), 1);
break 21;
} while (false);
$t298 = __loadI32($l12 + 1472);
$l61 = $t298;
$l5 = ($l61 + 4294967280) & 0xFFFFFFFF;
$l67 = 0.0;
$l6 = 0;
$t299 = __loadI64($l12 + 1480);
$l60 = $t299;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t300 = ($l52 === $l6);
if ($t300) { break 2; }
$t301 = ($l60 === $l6);
if ($t301) { break 7; }
$l6 = __add64($l6, 1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$t302 = __loadI328U($l9);
$t303 = ($t302 !== 1);
if ($t303) { continue 1; }
break;
}
$t304 = __loadF64($l9 + 8);
$l67 = $l67 + $t304;
continue 2;
} while (false);
break;
}
$t305 = (((int)(($l67 > (100.0)))) === 0);
if ($t305) { break 2; }
$t306 = __loadI64($l12 + 1488);
$l58 = $t306;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = (__ltu64($l6, $l60)) ? $l60 : $l6;
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ((($l61 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t307 = ($l52 === $l6);
if ($t307) { break 4; }
$t308 = ($l16 === $l6);
if ($t308) { break 7; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$t309 = __loadI328U($l5);
$t310 = ($t309 !== 1);
if ($t310) { continue 1; }
break;
}
$t311 = __loadF64($l5 + 8);
$l68 = __fdiv(($t311 * (100.0)), $l67);
do {
$t312 = (((int)(($l58 === 0))) === 0);
if ($t312) { break 1; }
__storeI64($l12 + 2296, 0);
__storeI64($l12 + 2312, 0);
__storeI64($l12 + 2304, $l60);
__storeI32($l12 + 2296, $l61);
F947::run(($l12 + 2296) & 0xFFFFFFFF, $l60, $l60, 399551995);
__storeI64($l12 + 1472, 0);
$t313 = __loadI32($l12 + 2296);
$l61 = $t313;
__storeI32($l12 + 1472, $l61);
$t314 = __loadI64($l12 + 2312);
$l58 = $t314;
__storeI64($l12 + 1488, $l58);
$t315 = __loadI64($l12 + 2304);
$l60 = $t315;
__storeI64($l12 + 1480, $l60);
} while (false);
$l9 = ($l61 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l9 + 8, $l68);
__storeI64($l9, 1);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = (__ltu64($l6, $l60)) ? $l60 : $l6;
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = ((($l61 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t316 = ($l52 === $l6);
if ($t316) { break 2; }
$t317 = ($l16 === $l6);
if ($t317) { break 8; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$t318 = __loadI328U($l9);
$t319 = ($t318 !== 1);
if ($t319) { continue 1; }
break;
}
$t320 = __loadF64($l9 + 8);
$l68 = (100.0) - $l67;
$t321 = F620::run($t320, 0.0, (($l68 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l68))[1]) & 9223372036854775807))) ? (0.0) : $l68) : (0.0));
$l68 = $t321;
do {
$t322 = (((int)(($l58 === 0))) === 0);
if ($t322) { break 1; }
__storeI64($l12 + 2272, 0);
__storeI64($l12 + 2288, 0);
__storeI64($l12 + 2280, $l60);
__storeI32($l12 + 2272, $l61);
F947::run(($l12 + 2272) & 0xFFFFFFFF, $l60, $l60, 399551995);
__storeI64($l12 + 1472, 0);
$t323 = __loadI32($l12 + 2272);
$l61 = $t323;
__storeI32($l12 + 1472, $l61);
$t324 = __loadI64($l12 + 2288);
$l58 = $t324;
$t325 = __loadI64($l12 + 2280);
$l60 = $t325;
} while (false);
$l9 = ($l61 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l9 + 8, $l68);
__storeI64($l9, 1);
$l67 = $l67 + $l68;
continue 2;
} while (false);
break;
}
__storeI64($l12 + 1488, $l58);
__storeI64($l12 + 1480, $l60);
} while (false);
$t326 = F721::run($l52, 8, 399551995);
$l93 = $t326;
$l15 = ($l93 & 0xFFFFFFFF);
do {
$t327 = ($l55 === 0);
if ($t327) { break 1; }
$t328 = __loadI6432U($l12 + 1376);
F70::run($t328);
do {
$t329 = __loadI64($l12 + 1416);
$t330 = ($t329 === 0);
if ($t330) { break 1; }
$t331 = __loadI6432U($l12 + 1400);
F70::run($t331);
} while (false);
$l16 = 0;
$t332 = __loadI64($l12 + 1440);
$t333 = ($t332 === 0);
if ($t333) { break 15; }
$t334 = __loadI6432U($l12 + 1424);
F70::run($t334);
break 15;
} while (false);
do {
do {
$t335 = $l17;
if ($t335) { break 1; }
$l70 = 0;
$t336 = __loadI32($l12 + 1376);
$l55 = $t336;
$t337 = __loadI32($l12 + 1448);
$l63 = $t337;
$t338 = __loadI64($l12 + 1456);
$l58 = $t338;
$t339 = __loadI32($l12 + 1400);
$l59 = $t339;
$t340 = __loadI64($l12 + 1408);
$l57 = $t340;
$t341 = __loadI32($l12 + 1424);
$l62 = $t341;
$t342 = __loadI64($l12 + 1432);
$l16 = $t342;
$l75 = 0.0;
$l78 = 0.0;
$l77 = 0.0;
$l71 = 0.0;
$l11 = 0.0;
break 2;
} while (false);
$t343 = __loadI6432U($l12 + 1376);
F70::run($t343);
$t344 = __loadI32($l12 + 1448);
$l63 = $t344;
$t345 = __loadI64($l12 + 1456);
$l58 = $t345;
$t346 = __loadI32($l12 + 1400);
$l59 = $t346;
$t347 = __loadI64($l12 + 1408);
$l57 = $t347;
$t348 = __loadI32($l12 + 1424);
$l62 = $t348;
$t349 = __loadI64($l12 + 1432);
$l16 = $t349;
$l94 = $l86;
break 14;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = (__ltu64($l60, $l70)) ? $l70 : $l60;
$l74 = (__ltu64($l57, $l70)) ? $l70 : $l57;
$l72 = (__ltu64($l16, $l70)) ? $l70 : $l16;
$l56 = ($l70 & 0xFFFFFFFF);
$l9 = ($l56 << (3 & 31)) & 0xFFFFFFFF;
$l5 = ($l56 << (4 & 31)) & 0xFFFFFFFF;
$l6 = $l70;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t350 = ($l52 === $l6);
if ($t350) { break 2; }
$t351 = ($l72 === $l6);
if ($t351) { break 8; }
$t352 = ($l74 === $l6);
if ($t352) { break 9; }
$l18 = ($l59 + $l9) & 0xFFFFFFFF;
$t353 = __loadF64((($l62 + $l9) & 0xFFFFFFFF));
$l68 = $t353;
$t354 = __loadF64($l18);
$t355 = F55::run($l68, $t354);
$l67 = $t355;
__storeF64($l18, $l67);
$t356 = ($l31 === $l6);
if ($t356) { break 10; }
do {
$l18 = ($l61 + $l5) & 0xFFFFFFFF;
$t357 = __loadI328U($l18);
$t358 = $t357;
if ($t358) { break 1; }
$t359 = !__ltu64($l6, $l58);
if ($t359) { break 12; }
do {
$l18 = ($l63 + $l5) & 0xFFFFFFFF;
$t360 = __loadI328U($l18);
$t361 = ($t360 !== 1);
if ($t361) { break 1; }
$t362 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$t363 = F55::run($l68, $t362);
$l67 = $t363;
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l56 = ($l56 + 1) & 0xFFFFFFFF;
$l77 = $l77 + $l67;
$l71 = $l71 + $l67;
$l11 = $l11 + $l68;
continue 2;
} while (false);
break;
}
$l70 = __add64($l6, 1);
$l71 = $l71 + $l67;
$l11 = $l11 + $l68;
$t364 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$l68 = $t364;
$l78 = $l78 + $l68;
$t365 = (((int)(($l67 > (0.0)))) === 0);
if ($t365) { continue 2; }
$t366 = (((int)(($l68 > (0.001)))) === 0);
if ($t366) { continue 2; }
$t367 = !__ltu64($l6, $l52);
if ($t367) { break 11; }
$t368 = __loadF64((($l55 + (($l56 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l67 = $l67 - $t368;
$t369 = F55::run($l75, (__fdiv((100.0), $l68)) * ((($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0)));
$l75 = $t369;
continue 2;
} while (false);
break;
}
F70::run($l55);
$t370 = (((int)(($l78 > (0.001)))) === 0);
if ($t370) { break 12; }
do {
do {
$l6 = \unpack('q', \pack('e', $l78))[1];
$t371 = __ltu64(9218868437227405312, $l6);
if ($t371) { break 1; }
$t372 = ($l77 > (0.001));
if ($t372) { break 2; }
break 12;
} while (false);
$t373 = (((int)(($l77 > (0.001)))) === 0);
if ($t373) { break 11; }
$l67 = $l86;
break 12;
} while (false);
$l67 = $l86;
$l68 = (($l78 < (100.0))) ? $l78 : ((($l78 > (100.0))) ? (100.0) : (\unpack('e', \pack('q', ($l6 | 4636737291354636288)))[1]));
$t374 = ($l68 >= (99.999));
if ($t374) { break 11; }
$l67 = $l77 * (__fdiv((100.0), ((100.0) - $l68)));
break 11;
} while (false);
F41::run(199775997, 1244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1669);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1675);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1686);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1692);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1739);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l67 = 0.0;
} while (false);
$t375 = F55::run($l67, $l75);
$t376 = F55::run($l71, $t375);
$l71 = $t376;
} while (false);
$t377 = F55::run($l11, $l71);
$t378 = F620::run($l86, $l11, $t377);
$t379 = F55::run($l90, $t378);
$l94 = $t379;
} while (false);
$t380 = F721::run($l52, 8, 399551995);
$l70 = $t380;
$l56 = ($l70 & 0xFFFFFFFF);
$t381 = F721::run($l52, 8, 399551995);
$l69 = $t381;
$l13 = ($l69 & 0xFFFFFFFF);
$l80 = 0.0;
$l31 = 0;
$l5 = 0;
$l9 = 0;
$l6 = 0;
$l74 = 0;
$l72 = 0;
$l95 = 0.0;
$l96 = 0.0;
$l97 = 0.0;
$l98 = 0.0;
$l79 = 0.0;
$l11 = 0.0;
$l78 = 0.0;
$l77 = 0.0;
$l71 = 0.0;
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
$t382 = ($l52 === $l6);
if ($t382) { break 1; }
$t383 = ($l16 === $l6);
if ($t383) { break 4; }
$t384 = ($l57 === $l6);
if ($t384) { break 3; }
$l18 = ($l59 + $l9) & 0xFFFFFFFF;
$t385 = __loadF64((($l62 + $l9) & 0xFFFFFFFF));
$l68 = $t385;
$t386 = __loadF64($l18);
$t387 = F55::run($l68, $t386);
$l67 = $t387;
__storeF64($l18, $l67);
$t388 = ($l60 === $l6);
if ($t388) { break 2; }
do {
$l18 = ($l61 + $l5) & 0xFFFFFFFF;
$t389 = __loadI328U($l18);
$t390 = ($t389 !== 1);
if ($t390) { break 1; }
$t391 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$t392 = F55::run($l68, $l94 * (__fdiv($t391, (100.0))));
$l67 = $t392;
__storeF64((($l56 + $l9) & 0xFFFFFFFF), $l67);
$l72 = __add64($l72, 1);
$l80 = $l80 + $l67;
$l79 = $l79 + ($l67 - $l68);
$l75 = $l67;
$l76 = $l67;
break 9;
} while (false);
do {
$t393 = __ltu64($l6, $l58);
if ($t393) { break 1; }
F41::run(199775997, 1913);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = ($l63 + $l5) & 0xFFFFFFFF;
$t394 = __loadI328U($l18);
$t395 = ($t394 === 1);
if ($t395) { break 6; }
$l96 = $l96 + $l67;
$l31 = __add64($l31, 1);
$l97 = $l97 + ($l67 - $l68);
$l75 = $l68;
break 7;
} while (false);
do {
do {
$t396 = ($l17 === 0);
if ($t396) { break 1; }
$t397 = F55::run($l71, $l90);
$t398 = F55::run($l86, $t397);
$l67 = $t398;
break 2;
} while (false);
$t399 = F55::run($l71, $l11);
$t400 = F620::run($l94, $l71, $t399);
$l67 = $t400;
do {
$t401 = ($l54 === 0);
if ($t401) { break 1; }
$t402 = F55::run($l71, $l84);
$t403 = F54::run($l67, $t402);
$l67 = $t403;
} while (false);
$t404 = F55::run($l71, $l90);
$t405 = F55::run($t404, $l67);
$l67 = $t405;
} while (false);
do {
$t406 = (((int)(($l67 <= ($l71 + (0.001))))) === 0);
if ($t406) { break 1; }
F70::run($l69 & 4294967295);
F70::run($l70 & 4294967295);
do {
$t407 = __loadI64($l12 + 1416);
$t408 = ($t407 === 0);
if ($t408) { break 1; }
F70::run($l59);
} while (false);
do {
$t409 = __loadI64($l12 + 1464);
$t410 = ($t409 === 0);
if ($t410) { break 1; }
F70::run($l63);
} while (false);
$t411 = __loadI64($l12 + 1488);
$t412 = ($t411 === 0);
if ($t412) { break 5; }
F70::run($l61);
break 5;
} while (false);
$l5 = 0;
do {
do {
$l55 = (int)(($l67 <= ($l77 + (0.001))));
$t413 = ($l55 === 0);
if ($t413) { break 1; }
$l54 = 1;
$l64 = 0;
$l99 = 0;
$l100 = 0;
$l101 = 0;
$l9 = 0;
break 2;
} while (false);
do {
$t414 = (((int)(($l67 <= ($l78 + (0.001))))) === 0);
if ($t414) { break 1; }
$l99 = 1;
$l64 = 0;
$l79 = $l98;
$l100 = 0;
$l101 = 0;
$l54 = 1;
$l9 = 1;
$l71 = $l77;
$l72 = $l74;
break 2;
} while (false);
$l101 = 1;
do {
$t415 = (((int)(($l67 <= ($l11 + (0.001))))) === 0);
if ($t415) { break 1; }
$l9 = 2;
$l64 = 0;
$l79 = $l97;
$l99 = 0;
$l100 = 0;
$l54 = 1;
$l71 = $l78;
$l72 = $l31;
break 2;
} while (false);
$l99 = 0;
do {
$t416 = ($l31 === 0);
if ($t416) { break 1; }
$l9 = 3;
$l64 = 0;
$l79 = $l96;
$l100 = 0;
$l54 = 0;
$l71 = $l11;
$l72 = $l31;
break 2;
} while (false);
do {
$t417 = ($l74 === 0);
if ($t417) { break 1; }
$l9 = 4;
$l100 = 1;
$l64 = 0;
$l79 = $l95;
$l101 = 1;
$l54 = 0;
$l71 = $l11;
$l72 = $l74;
break 2;
} while (false);
$l9 = 5;
$l64 = 1;
$l79 = $l80;
$l100 = 0;
$l101 = 1;
$l54 = 0;
$l71 = $l11;
} while (false);
$l77 = $l67 - $l71;
$l11 = (($l72 === 0)) ? (0.0) : (__fdiv($l77, (__u64tof($l72))));
$l6 = 0;
$l102 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l103 = (int)((($l9 & 6) !== 2));
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t418 = ($l52 === $l6);
if ($t418) { break 1; }
$t419 = ($l60 !== $l6);
if ($t419) { break 2; }
F41::run(199775997, 2158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l69 & 4294967295);
F70::run($l70 & 4294967295);
do {
$t420 = __loadI64($l12 + 1416);
$t421 = ($t420 === 0);
if ($t421) { break 1; }
$t422 = __loadI6432U($l12 + 1400);
F70::run($t422);
} while (false);
do {
$t423 = __loadI64($l12 + 1440);
$t424 = ($t423 === 0);
if ($t424) { break 1; }
$t425 = __loadI6432U($l12 + 1424);
F70::run($t425);
} while (false);
do {
$t426 = __loadI64($l12 + 1464);
$t427 = ($t426 === 0);
if ($t427) { break 1; }
F70::run($l63);
} while (false);
$t428 = __loadI64($l12 + 1488);
$t429 = (((int)(($t428 === 0))) === 0);
if ($t429) { break 13; }
break 14;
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
$t430 = __loadI328U((($l61 + $l5) & 0xFFFFFFFF));
$l18 = $t430;
$t431 = $l18;
if ($t431) { break 1; }
$t432 = __ltu64($l6, $l58);
if ($t432) { break 2; }
F41::run(199775997, 2166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t433 = $l55;
if ($t433) { break 3; }
$l32 = 0;
$l27 = 1;
break 2;
} while (false);
$t434 = __loadI328U((($l63 + $l5) & 0xFFFFFFFF));
$l27 = $t434;
$t435 = $l99 & $l27;
if ($t435) { break 9; }
do {
$t436 = ($l103 === 0);
if ($t436) { break 1; }
$l32 = $l27;
break 2;
} while (false);
$l32 = $l27;
$t437 = ($l27 === 0);
if ($t437) { break 3; }
} while (false);
$t438 = $l64 & $l18;
if ($t438) { break 3; }
$t439 = $l100 & $l32;
if ($t439) { break 3; }
do {
$t440 = $l55;
if ($t440) { break 1; }
$t441 = $l18;
if ($t441) { break 6; }
} while (false);
$t442 = (($l101 & $l32) === 0);
if ($t442) { break 6; }
$t443 = __loadF64((($l13 + $l9) & 0xFFFFFFFF));
$l67 = $t443;
break 15;
} while (false);
$t444 = $l54;
if ($t444) { break 7; }
$t445 = __loadF64((($l56 + $l9) & 0xFFFFFFFF));
$l68 = $t445;
break 10;
} while (false);
$t446 = ($l54 === 0);
if ($t446) { break 2; }
break 6;
} while (false);
$t447 = $l54;
if ($t447) { break 5; }
$t448 = ($l27 === 0);
if ($t448) { break 1; }
$l18 = ($l18) ? $l56 : $l13;
break 7;
} while (false);
$t449 = !__ltu64($l6, $l57);
if ($t449) { break 3; }
$l18 = ($l12 + 1400) & 0xFFFFFFFF;
break 5;
} while (false);
$t450 = __loadF64((($l56 + $l9) & 0xFFFFFFFF));
$l67 = $t450;
break 10;
} while (false);
do {
$t451 = !__ltu64($l6, $l16);
if ($t451) { break 1; }
$t452 = __loadF64((($l62 + $l9) & 0xFFFFFFFF));
$l67 = $t452;
break 10;
} while (false);
F41::run(199775997, 2324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 2230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t453 = !__ltu64($l6, $l16);
if ($t453) { break 1; }
$l18 = ($l12 + 1424) & 0xFFFFFFFF;
break 2;
} while (false);
F41::run(199775997, 2217);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t454 = __loadI32($l18);
$l18 = $t454;
} while (false);
$t455 = __loadF64((($l18 + $l9) & 0xFFFFFFFF));
$l68 = $t455;
$t456 = ($l55 === 0);
if ($t456) { break 2; }
} while (false);
$l18 = $l56;
$t457 = __ltu64($l6, $l16);
if ($t457) { break 2; }
F41::run(199775997, 2242);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l71 = $l68;
do {
do {
$t458 = $l102;
if ($t458 === 0) { break 1; } elseif ($t458 === 1) { break 2; } else { break 4; }
} while (false);
$l18 = $l13;
$t459 = __ltu64($l6, $l16);
if ($t459) { break 2; }
F41::run(199775997, 2253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t460 = !__ltu64($l6, $l57);
if ($t460) { break 4; }
$l18 = $l59;
$t461 = !__ltu64($l6, $l16);
if ($t461) { break 6; }
} while (false);
$t462 = __loadF64((($l18 + $l9) & 0xFFFFFFFF));
$t463 = __loadF64((($l62 + $l9) & 0xFFFFFFFF));
$l71 = $t462 - $t463;
} while (false);
$l67 = $l11;
do {
$t464 = (((int)(($l79 > (0.001)))) === 0);
if ($t464) { break 1; }
$l67 = $l77 * (__fdiv($l71, $l79));
} while (false);
$l67 = $l68 + $l67;
} while (false);
__storeF64((($l15 + $l9) & 0xFFFFFFFF), $l67);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(199775997, 2261);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 2264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1857);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1846);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1840);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
$l6 = $l52;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t465 = ($l6 === 0);
if ($t465) { break 2; }
$t466 = ($l16 === 0);
if ($t466) { break 3; }
$t467 = __loadF64((($l62 + $l9) & 0xFFFFFFFF));
__storeF64((($l15 + $l9) & 0xFFFFFFFF), $t467);
$l6 = __add64($l6, -1);
$l16 = __add64($l16, -1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = $l62;
$t468 = __loadI64($l12 + 1440);
$t469 = ($t468 === 0);
if ($t469) { break 8; }
break 7;
} while (false);
F41::run(199775997, 2046);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t470 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$t471 = F55::run($l68, $t470);
$l67 = $t471;
__storeF64((($l13 + $l9) & 0xFFFFFFFF), $l67);
$l74 = __add64($l74, 1);
$l95 = $l95 + $l67;
$l98 = $l98 + ($l67 - $l68);
$l75 = $l67;
} while (false);
$l76 = $l68;
} while (false);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l11 = $l11 + $l67;
$l78 = $l78 + $l75;
$l77 = $l77 + $l76;
$l71 = $l71 + $l68;
continue 1;
}
} while (false);
$l30 = __sub64(0, $l52);
$l67 = 0.0;
$t472 = __loadI32($l12 + 1448);
$l18 = $t472;
$t473 = __loadI64($l12 + 1456);
$l58 = $t473;
$l28 = 0;
$l29 = 0;
$l72 = 0;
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
$l6 = 0;
$l57 = __sub64($l60, $l16);
$l74 = (__ltu64($l60, $l57)) ? 0 : $l57;
$l57 = __sub64($l58, $l16);
$l31 = (__ltu64($l58, $l57)) ? 0 : $l57;
$l57 = __add64($l30, $l16);
$l9 = ((($l16 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t474 = ((__add64($l57, $l6)) === 0);
if ($t474) { break 3; }
$t475 = ($l74 === $l6);
if ($t475) { break 5; }
$l70 = __add64($l72, $l6);
$l69 = __add64((__add64($l16, $l6)), 1);
do {
$t476 = __loadI328U((($l61 + $l9) & 0xFFFFFFFF));
$t477 = ($t476 === 0);
if ($t477) { break 1; }
$l29 = __add64($l29, 1);
break 3;
} while (false);
$t478 = ($l31 === $l6);
if ($t478) { break 11; }
do {
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$t479 = __loadI328U($l5);
$t480 = ($t479 !== 1);
if ($t480) { break 1; }
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t481 = __loadF64((($l5 + 8) & 0xFFFFFFFF));
$l67 = $l67 + $t481;
continue 2;
} while (false);
break;
}
$l28 = __add64($l28, 1);
} while (false);
$l16 = $l69;
$l72 = $l70;
continue 2;
} while (false);
break;
}
$l5 = ($l61 + 4294967280) & 0xFFFFFFFF;
$l57 = __add64($l52, $l72);
$l77 = 0.0;
$l6 = 0;
$t482 = F55::run($l67, $l90);
$t483 = F55::run($l86, $t482);
$l71 = $t483;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t484 = ($l52 === $l6);
if ($t484) { break 2; }
$t485 = ($l60 === $l6);
if ($t485) { break 5; }
$l6 = __add64($l6, 1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$t486 = __loadI328U($l9);
$t487 = ($t486 !== 1);
if ($t487) { continue 1; }
break;
}
$t488 = __loadF64($l9 + 8);
$l77 = $l77 + ($l71 * (__fdiv($t488, (100.0))));
continue 2;
} while (false);
break;
}
$l68 = 0.0;
do {
$t489 = ($l57 === $l16);
if ($t489) { break 1; }
$l68 = $l71 - $l77;
$l68 = (($l68 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l68))[1]) & 9223372036854775807))) ? (0.0) : $l68) : (0.0);
do {
do {
$t490 = ($l67 > $l71);
if ($t490) { break 1; }
$l11 = 1.0;
$t491 = ((((int)(($l67 < $l68))) & ((int)(($l28 === 0)))) === 0);
if ($t491) { break 2; }
} while (false);
$l11 = (($l67 > (0.001))) ? (__fdiv($l68, $l67)) : (1.0);
} while (false);
$l68 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l57 = (__ltu64($l60, $l6)) ? $l6 : $l60;
$l62 = ($l6 & 0xFFFFFFFF);
$l5 = ($l62 << (4 & 31)) & 0xFFFFFFFF;
$l9 = ($l61 + $l5) & 0xFFFFFFFF;
$l5 = ($l18 + $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t492 = ($l52 === $l6);
if ($t492) { break 3; }
$t493 = ($l57 === $l6);
if ($t493) { break 6; }
$l16 = __add64($l6, 1);
do {
do {
$t494 = __loadI328U($l9);
$t495 = $t494;
if ($t495) { break 1; }
$t496 = !__ltu64($l6, $l58);
if ($t496) { break 9; }
$t497 = __loadI328U($l5);
$t498 = ($t497 === 1);
if ($t498) { break 2; }
} while (false);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l62 = ($l62 + 1) & 0xFFFFFFFF;
$l6 = $l16;
continue 2;
} while (false);
break;
}
$t499 = __loadF64($l5 + 8);
$l67 = $l11 * $t499;
__storeF64((($l15 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l67);
$l68 = $l68 + $l67;
$l6 = $l16;
continue 1;
}
} while (false);
do {
$t500 = ($l29 === 0);
if ($t500) { break 1; }
$t501 = (((int)(($l68 < $l71))) === 0);
if ($t501) { break 1; }
do {
do {
$l67 = $l71 - $l68;
$l67 = (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0);
$t502 = ($l77 > $l67);
if ($t502) { break 1; }
$l11 = 1.0;
$t503 = ((((int)(($l77 < $l67))) & ((int)(($l28 === 0)))) === 0);
if ($t503) { break 2; }
} while (false);
$l11 = (($l77 > (0.001))) ? (__fdiv($l67, $l77)) : (1.0);
} while (false);
$l62 = ($l61 + 4294967280) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = (__ltu64($l60, $l6)) ? $l6 : $l60;
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l62 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t504 = ($l52 === $l6);
if ($t504) { break 3; }
$t505 = ($l16 === $l6);
if ($t505) { break 8; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$t506 = __loadI328U($l5);
$t507 = ($t506 !== 1);
if ($t507) { continue 1; }
break;
}
$t508 = __loadF64($l5 + 8);
$l67 = $l11 * ($l71 * (__fdiv($t508, (100.0))));
__storeF64((($l15 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l67);
$l68 = $l68 + $l67;
continue 1;
}
} while (false);
$t509 = ($l28 === 0);
if ($t509) { break 8; }
$l67 = __fdiv(($l71 - $l68), (__u64tof($l28)));
$l67 = (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0);
$l6 = 0;
$l9 = 0;
$l5 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t510 = ($l52 === $l6);
if ($t510) { break 1; }
$t511 = ($l60 !== $l6);
if ($t511) { break 2; }
F41::run(199775997, 1633);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t512 = __loadI64($l12 + 1464);
$t513 = ($t512 === 0);
if ($t513) { break 1; }
F70::run($l18);
} while (false);
$t514 = __loadI64($l12 + 1488);
$t515 = (((int)(($t514 === 0))) === 0);
if ($t515) { break 11; }
break 12;
} while (false);
do {
$t516 = __loadI328U((($l61 + $l9) & 0xFFFFFFFF));
$t517 = $t516;
if ($t517) { break 1; }
$t518 = !__ltu64($l6, $l58);
if ($t518) { break 8; }
$t519 = __loadI328U((($l18 + $l9) & 0xFFFFFFFF));
$t520 = $t519;
if ($t520) { break 1; }
__storeF64($l5, $l67);
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(199775997, 1427);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1471);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1523);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1529);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1637);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t521 = __loadI64($l12 + 1464);
$t522 = ($t521 === 0);
if ($t522) { break 1; }
F70::run($l18);
} while (false);
$t523 = __loadI64($l12 + 1488);
$t524 = ($t523 === 0);
if ($t524) { break 2; }
} while (false);
F70::run($l61);
} while (false);
$l61 = 0;
F138::run(($l12 + 456) & 0xFFFFFFFF, 0, 0, 0, 8, $l52, 0, 399551995);
$t525 = __loadI32($l12 + 456);
$l55 = $t525;
$t526 = __loadI64($l12 + 472);
$l70 = $t526;
$l6 = 0;
$l60 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = (__ltu64($l34, $l6)) ? $l6 : $l34;
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$l5 = ($l33 + $l5) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t527 = ($l52 === $l6);
if ($t527) { break 2; }
$l18 = ($l15 + $l9) & 0xFFFFFFFF;
$t528 = __loadF64($l18);
$l67 = $t528;
do {
$t529 = __ltu64($l6, $l70);
if ($t529) { break 1; }
F68::run(($l12 + 440) & 0xFFFFFFFF, $l55, $l6, $l70, 8, 399551995);
$t530 = __loadI32($l12 + 440);
$l55 = $t530;
$t531 = __loadI64($l12 + 448);
$l70 = $t531;
} while (false);
__storeF64((($l55 + $l9) & 0xFFFFFFFF), $l67);
$t532 = ($l16 === $l6);
if ($t532) { break 3; }
$t533 = __loadI328U($l5);
$t534 = ($t533 !== 1);
if ($t534) { break 3; }
__storeI64($l18, 0);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l61 = 1;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l62 = (int)(($l60 === 0));
$l67 = ($l62) ? (0.0) : ($l19 * (__u64tof((__add64($l60, 1)))));
$l6 = $l52;
$l9 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t535 = ($l6 === 0);
if ($t535) { break 2; }
$l6 = __add64($l6, -1);
$t536 = __loadF64($l9);
$l67 = $l67 + $t536;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t537 = ($l61 | ($l17 ^ 4294967295)) & 1;
if ($t537) { break 1; }
$t538 = F55::run($l87, $l67);
$l67 = $t538;
} while (false);
$l68 = $l83 + $l67;
$t539 = F55::run($l68, $l73);
$l71 = $t539;
$l9 = (int)(($l71 > $l68));
$l73 = $l71 - $l83;
do {
$t540 = $l10 & 255;
if ($t540) { break 1; }
F948::run((int)((($l23 & 255) === 0)), (int)((($l22 & 255) === 0)), $l7, $l71, ($l12 + 2128) & 0xFFFFFFFF);
} while (false);
$l11 = ($l9) ? $l73 : $l67;
$l6 = 0;
F138::run(($l12 + 416) & 0xFFFFFFFF, 0, 0, 0, 8, $l52, 0, 399551995);
$t541 = __loadF64($l12 + 1520);
$l67 = $l82 + $t541;
$t542 = __loadI32($l12 + 416);
$l13 = $t542;
$t543 = __loadI64($l12 + 432);
$l29 = $t543;
do {
do {
do {
do {
do {
$t544 = $l66 & 255;
if ($t544) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l67 = $l19 + $l67;
$l61 = ($l6 & 0xFFFFFFFF);
$l9 = ($l61 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l61;
$t545 = ($l52 === $l6);
if ($t545) { break 6; }
$l18 = 1;
do {
$t546 = !__ltu64($l6, $l34);
if ($t546) { break 1; }
$t547 = __loadI328U((($l33 + $l5) & 0xFFFFFFFF));
$l18 = $t547 ^ 1;
} while (false);
do {
$t548 = __ltu64($l6, $l29);
if ($t548) { break 1; }
$t549 = ($l6 === -1);
if ($t549) { break 5; }
F68::run(($l12 + 400) & 0xFFFFFFFF, $l13, $l6, $l29, 8, 399551995);
$t550 = __loadI32($l12 + 400);
$l13 = $t550;
$t551 = __loadI64($l12 + 408);
$l29 = $t551;
} while (false);
__storeF64((($l13 + $l9) & 0xFFFFFFFF), $l67);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l61 = ($l5 + 1) & 0xFFFFFFFF;
$t552 = (($l18 & 1) === 0);
if ($t552) { continue 1; }
break;
}
$t553 = __loadF64((($l15 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l67 = $l67 + $t553;
continue 1;
}
} while (false);
$l67 = $l11 + $l67;
$l60 = 0;
break 2;
} while (false);
F44::run(199775997, 2497);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = (__ltu64($l34, $l60)) ? $l60 : $l34;
$l67 = $l67 - $l19;
$l9 = ($l60 & 0xFFFFFFFF);
$l5 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l6 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t554 = ($l52 === $l6);
if ($t554) { break 3; }
do {
$t555 = ($l16 === $l6);
if ($t555) { break 1; }
$t556 = __loadI328U((($l33 + $l9) & 0xFFFFFFFF));
$t557 = ($t556 === 0);
if ($t557) { break 1; }
do {
$t558 = __ltu64($l6, $l29);
if ($t558) { break 1; }
F68::run(($l12 + 384) & 0xFFFFFFFF, $l13, $l6, $l29, 8, 399551995);
$t559 = __loadI32($l12 + 384);
$l13 = $t559;
$t560 = __loadI64($l12 + 392);
$l29 = $t560;
} while (false);
__storeF64((($l13 + $l5) & 0xFFFFFFFF), $l67);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l60 = __add64($l6, 1);
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t561 = __loadF64((($l15 + $l9) & 0xFFFFFFFF));
$l73 = $t561;
do {
$t562 = __ltu64($l6, $l29);
if ($t562) { break 1; }
$t563 = ($l6 === -1);
if ($t563) { break 4; }
F68::run(($l12 + 368) & 0xFFFFFFFF, $l13, $l6, $l29, 8, 399551995);
$t564 = __loadI32($l12 + 368);
$l13 = $t564;
$t565 = __loadI64($l12 + 376);
$l29 = $t565;
} while (false);
$l67 = $l67 - $l73;
__storeF64((($l13 + $l9) & 0xFFFFFFFF), $l67);
continue 1;
}
} while (false);
do {
do {
do {
$t566 = ($l62 === 0);
if ($t566) { break 1; }
$l68 = 0.0;
break 2;
} while (false);
$l67 = 1.0E+18;
$l73 = -1.0E+18;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l33 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (__ltu64($l34, $l6)) ? $l6 : $l34;
$l60 = __add64($l16, 1);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t567 = ($l52 === $l6);
if ($t567) { break 3; }
do {
$t568 = ($l16 !== $l6);
if ($t568) { break 1; }
$l6 = $l60;
break 3;
} while (false);
$l6 = __add64($l6, 1);
$t569 = __loadI328U($l9);
$l5 = $t569;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t570 = $l5;
if ($t570) { continue 1; }
break;
}
$l16 = __add64($l6, -1);
} while (false);
$t571 = !__ltu64($l16, $l52);
if ($t571) { break 4; }
$l9 = ((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t572 = __loadF64((($l13 + $l9) & 0xFFFFFFFF));
$l68 = $t572;
$t573 = F54::run($l67, $l68);
$l67 = $t573;
$t574 = __loadF64((($l15 + $l9) & 0xFFFFFFFF));
$t575 = F55::run($l73, $l68 + $t574);
$l73 = $t575;
continue 2;
} while (false);
break;
}
$l68 = (($l73 > $l67)) ? ($l73 - $l67) : (0.0);
} while (false);
$l100 = 0;
$l102 = 0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l54 = 0;
do {
$t576 = $l91;
if ($t576) { break 1; }
F138::run(($l12 + 344) & 0xFFFFFFFF, 0, 0, 0, 24, $l46, 0, 399551995);
$t577 = __loadI64($l12 + 360);
$l105 = $t577;
$t578 = __loadI32($l12 + 344);
$l100 = $t578;
F138::run(($l12 + 320) & 0xFFFFFFFF, 0, 0, 0, 24, $l46, 0, 399551995);
$t579 = __loadI64($l12 + 336);
$l104 = $t579;
$t580 = __loadI32($l12 + 320);
$l102 = $t580;
F138::run(($l12 + 296) & 0xFFFFFFFF, 0, 0, 0, 1, $l46, 0, 399551995);
$t581 = __loadI32($l12 + 296);
$l54 = $t581;
$t582 = __loadI64($l12 + 312);
$l106 = $t582;
} while (false);
$l74 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t583 = ($l74 !== $l46);
if ($t583) { break 1; }
$l9 = ($l44 + 16) & 0xFFFFFFFF;
$l6 = -1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, 1);
$t584 = ($l43 !== $l6);
if ($t584) { break 1; }
$l6 = __add64($l40, 1);
$l9 = ($l41 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, -1);
$t585 = (((int)(($l6 === 0))) === 0);
if ($t585) { break 1; }
$l103 = 0;
break 5;
} while (false);
do {
$t586 = __loadI64($l1 + 264);
$t587 = __loadI32($l9);
$l5 = $t587;
$t588 = !__ltu64($l5, $t586);
if ($t588) { break 1; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l103 = 1;
$t589 = __loadI32($l1 + 256);
$t590 = F949::run(($t589 + (__mul32($l5, 2936))) & 0xFFFFFFFF);
$t591 = (($t590 & 1) === 0);
if ($t591) { continue 2; }
break 5;
} while (false);
break;
}
F41::run(199775997, 2784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t592 = __loadI64($l1 + 264);
$t593 = __loadI32($l9);
$l5 = $t593;
$t594 = !__ltu64($l5, $t592);
if ($t594) { break 3; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l103 = 1;
$t595 = __loadI32($l1 + 256);
$t596 = F949::run(($t595 + (__mul32($l5, 2936))) & 0xFFFFFFFF);
$t597 = (($t596 & 1) === 0);
if ($t597) { continue 1; }
break;
}
} while (false);
__storeI64($l12 + 1336, 0);
__storeI64($l12 + 1328, 0);
__storeI64($l12 + 1320, 0);
__storeI64($l12 + 1312, 0);
$l101 = (int)(($l25 === 0));
$l10 = ($l101) ? 437376 : $l24;
F950::run($l1, $l2, $l10, $l25, 0, $l71, $l8, ($l12 + 2104) & 0xFFFFFFFF, ($l12 + 1312) & 0xFFFFFFFF, ($l12 + 1320) & 0xFFFFFFFF);
$t598 = __loadF64($l12 + 1312);
$l78 = $t598;
$l77 = $l85 + $l78;
$t599 = __loadF64($l12 + 1496);
__storeF64($l12 + 1312, $l20 + ($l77 + $t599));
$l64 = 0;
$l107 = 0;
do {
$t600 = $l91;
if ($t600) { break 1; }
F138::run(($l12 + 208) & 0xFFFFFFFF, 0, 0, 0, 24, $l46, 0, 399551995);
$t601 = __loadI32($l12 + 208);
$l64 = $t601;
$t602 = __loadI64($l12 + 224);
$l107 = $t602;
} while (false);
$l28 = 0;
$l108 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t603 = ($l28 === $l46);
if ($t603) { break 3; }
$l99 = ($l28 & 0xFFFFFFFF);
$l9 = ($l47 + (__mul32($l99, 40))) & 0xFFFFFFFF;
$t604 = __loadI32($l9);
$l32 = $t604;
$l27 = 0;
$l57 = 0;
$l69 = 0;
do {
$t605 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l74 = $t605;
$t606 = ($l74 === 0);
if ($t606) { break 1; }
F138::run(($l12 + 184) & 0xFFFFFFFF, 0, 0, 0, 24, $l74, 0, 4032622499);
$t607 = __loadI32($l12 + 184);
$l27 = $t607;
$t608 = __loadI64($l12 + 200);
$l69 = $t608;
} while (false);
$l30 = __add64($l28, 1);
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t609 = ($l74 === $l57);
if ($t609) { break 1; }
$l6 = 0;
do {
$l63 = ($l57 & 0xFFFFFFFF);
$l61 = ($l32 + (($l63 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t610 = __loadI32($l61 + 24);
$l5 = $t610;
$t611 = ($l5 !== 4294967295);
if ($t611) { break 1; }
$l59 = 0;
$l72 = 0;
$l56 = 0;
break 5;
} while (false);
$l9 = 0;
do {
$t612 = __loadI64($l1 + 1344);
$t613 = !__ltu64($l5, $t612);
if ($t613) { break 1; }
$t614 = __loadI32($l1 + 1336);
$t615 = __loadI32((($t614 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t615;
} while (false);
$t616 = __loadI64($l1 + 264);
$t617 = !__ltu64($l9, $t616);
if ($t617) { break 2; }
$t618 = __loadI32($l1 + 256);
$l5 = ($t618 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t619 = __loadI328U($l5 + 1360);
$l9 = $t619;
$t620 = ($l9 !== 2);
if ($t620) { break 3; }
$t621 = __loadF64($l5 + 1352);
$l67 = $t621;
$t622 = (((int)(($l67 > (0.0)))) === 0);
if ($t622) { break 3; }
$l72 = \unpack('q', \pack('e', $l67))[1];
$l56 = 1;
$l59 = 0;
break 4;
} while (false);
$l18 = ($l27 + 17) & 0xFFFFFFFF;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l18 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t623 = ($l74 === $l6);
if ($t623) { break 3; }
$l6 = __add64($l6, 1);
$t624 = __loadI328U($l9);
$l5 = $t624;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$t625 = $l5 & 1;
if ($t625) { continue 1; }
break;
}
$l108 = __add64($l108, 1);
$t626 = ($l108 !== 0);
if ($t626) { continue 1; }
break;
}
F38::run(199775997, 2852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t627 = __ltu64($l28, $l107);
if ($t627) { break 1; }
F68::run(($l12 + 152) & 0xFFFFFFFF, $l64, $l28, $l107, 24, 399551995);
$t628 = __loadI32($l12 + 152);
$l64 = $t628;
$t629 = __loadI64($l12 + 160);
$l107 = $t629;
} while (false);
$l9 = ($l64 + (__mul32($l99, 24))) & 0xFFFFFFFF;
__storeI64($l9 + 16, $l69);
__storeI64($l9 + 8, $l74);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l27);
$l28 = $l30;
continue 5;
} while (false);
F41::run(2016311249, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l59 = (int)(($l9 === 1));
$l56 = 0;
$l72 = 0;
} while (false);
$l31 = __add64($l57, 1);
$l16 = __sub64($l74, $l57);
$t630 = __loadI64($l61 + 8);
$l58 = $t630;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t631 = ($l58 === $l6);
if ($t631) { break 2; }
$t632 = __loadI32($l61);
$l18 = $t632;
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l62 = ((($l18 + $l9) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF;
$t633 = __loadI328U($l5);
$l18 = $t633;
$t634 = __loadI6416U((($l5 + 4294967293) & 0xFFFFFFFF));
$l60 = $t634;
$t635 = (((__ltu64($l16, $l60)) ? $l16 : $l60) !== 1);
if ($t635) { continue 1; }
$t636 = $l18 & 1;
if ($t636) { continue 1; }
break;
}
$l9 = 0;
do {
$t637 = __loadI64($l1 + 1344);
$t638 = __loadI32($l62);
$l5 = $t638;
$t639 = !__ltu64($l5, $t637);
if ($t639) { break 1; }
$t640 = __loadI32($l1 + 1336);
$t641 = __loadI32((($t640 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t641;
} while (false);
$t642 = __loadI64($l1 + 264);
$t643 = !__ltu64($l9, $t642);
if ($t643) { break 2; }
$t644 = __loadI32($l1 + 256);
$l9 = ($t644 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t645 = __loadI328U($l9 + 1360);
$l5 = $t645;
$t646 = ($l5 !== 2);
if ($t646) { break 3; }
$t647 = __loadF64($l9 + 1352);
$l67 = $t647;
$t648 = (((int)(($l67 > (0.0)))) === 0);
if ($t648) { break 3; }
$l9 = (int)(($l67 > (($l56 & 255) ? (\unpack('e', \pack('q', $l72))[1]) : (0.0))));
$l56 = ($l9) ? 1 : $l56;
$l72 = ($l9) ? (\unpack('q', \pack('e', $l67))[1]) : $l72;
continue 4;
} while (false);
$l6 = 0;
do {
$t649 = (($l56 & 255) !== 1);
if ($t649) { break 1; }
$l67 = (100.0) - $l73;
$t650 = F620::run(\unpack('e', \pack('q', $l72))[1], 0.0, (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0));
$l67 = $t650;
$l9 = (int)(($l67 > (0.0)));
$l72 = ($l9) ? (\unpack('q', \pack('e', $l67))[1]) : 0;
$l73 = $l73 + $l67;
$l6 = $l9;
} while (false);
$t651 = __loadI328U($l61 + 28);
$l5 = $t651;
do {
$t652 = __ltu64($l57, $l69);
if ($t652) { break 1; }
F68::run(($l12 + 168) & 0xFFFFFFFF, $l27, $l57, $l69, 24, 4032622499);
$t653 = __loadI32($l12 + 168);
$l27 = $t653;
$t654 = __loadI64($l12 + 176);
$l69 = $t654;
} while (false);
$l9 = ($l27 + (__mul32($l63, 24))) & 0xFFFFFFFF;
__storeI328($l9 + 17, $l5);
__storeI328($l9 + 16, $l59 & 1);
__storeI64($l9 + 8, $l72);
__storeI64($l9, $l6);
$l57 = $l31;
continue 4;
} while (false);
F41::run(2016311249, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l59 = ((int)(($l5 === 1))) | $l59;
continue 1;
}
break;
}
break;
}
} while (false);
F41::run(199775997, 2758);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = (($l34 === 0)) ? 437376 : $l33;
$l99 = (($l37 === 0)) ? 437376 : $l38;
$t655 = __loadI64($l12 + 1328);
$l109 = $t655;
$t656 = F721::run($l52, 16, 399551995);
$l110 = $t656;
$l27 = ($l110 & 0xFFFFFFFF);
$l18 = ($l54 + 1) & 0xFFFFFFFF;
$t657 = __loadI64($l12 + 1336);
$l30 = $t657;
$t658 = __loadF64($l12 + 1312);
$l67 = $t658;
$l60 = $l109;
$l62 = 0;
$l61 = 0;
$l16 = 0;
$l58 = 0;
$l57 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t659 = ($l16 === $l46);
if ($t659) { break 4; }
$l56 = ($l16 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l12 + 1272) & 0xFFFFFFFF, ($l47 + (__mul32($l56, 40))) & 0xFFFFFFFF, 40);
do {
$t660 = ($l45 !== 0);
if ($t660) { break 1; }
F951::run(($l12 + 1272) & 0xFFFFFFFF);
} while (false);
$l28 = __add64($l16, 1);
$t661 = __loadI64($l12 + 1280);
$l74 = $t661;
$l9 = $l18;
$l6 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, 1);
$t662 = __ltu64($l6, $l46);
if ($t662) { break 1; }
$l31 = 0;
break 3;
} while (false);
$t663 = __loadI328U($l9);
$l5 = $t663;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t664 = ($l5 !== 1);
if ($t664) { continue 1; }
break;
}
$l31 = $l6;
} while (false);
do {
do {
do {
$t665 = $l61 & 255;
if ($t665) { break 1; }
$l69 = $l52;
$l5 = $l27;
break 2;
} while (false);
$t666 = !__ltu64($l57, $l46);
if ($t666) { break 2; }
$l9 = ($l102 + (__mul32((($l57 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t667 = __loadI32($l9);
$t668 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l69 = $t668;
$l5 = (($l69 === 0)) ? 437376 : $t667;
} while (false);
$l72 = $l52;
$l9 = $l27;
do {
$l59 = (int)(__ltu64($l6, $l46));
$t669 = ($l59 === 0);
if ($t669) { break 1; }
$t670 = !__ltu64($l31, $l46);
if ($t670) { break 4; }
$l9 = ($l100 + (__mul32((($l31 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t671 = __loadI32($l9);
$t672 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l72 = $t672;
$l9 = (($l72 === 0)) ? 437376 : $t671;
} while (false);
$l63 = ($l64 + (__mul32($l56, 24))) & 0xFFFFFFFF;
$t673 = __loadI32($l63);
$t674 = __loadI64((($l63 + 8) & 0xFFFFFFFF));
$l6 = $t674;
F547::run(($l12 + 1168) & 0xFFFFFFFF, $l1, $l2, ($l12 + 1272) & 0xFFFFFFFF, $l13, $l52, $l15, $l52, $l55, $l52, $l32, $l34, $l99, $l37, $l92, $l50, (($l6 === 0)) ? 437376 : $t673, $l6, $l4, $l19, $l20, $l21, (int)((($l66 & 255) !== 0)), $l65, (int)((($l62 & 255) !== 0)), $l59, $l5, $l69, $l9, $l72, ($l12 + 2088) & 0xFFFFFFFF, ($l12 + 2072) & 0xFFFFFFFF, ($l12 + 2056) & 0xFFFFFFFF, ($l12 + 2040) & 0xFFFFFFFF, $l68, -1.0, ($l12 + 2104) & 0xFFFFFFFF, ($l12 + 1528) & 0xFFFFFFFF, $l58, $l48);
$t675 = __loadI328U((($l54 + $l56) & 0xFFFFFFFF));
$l9 = $t675;
$t676 = __loadF64($l12 + 1176);
F171::run($l1, ($l12 + 1168) & 0xFFFFFFFF, 0.0, $l67 - $t676);
$t677 = __loadF64($l12 + 1192);
$l73 = $t677;
$l67 = ($l67 + $l73) + ((($l73 > (0.0))) ? $l20 : (0.0));
__storeF64($l12 + 1312, $l67);
$t678 = __loadI32($l12 + 1320);
$l5 = $t678;
do {
$t679 = __ltu64($l60, $l30);
if ($t679) { break 1; }
F68::run(($l12 + 136) & 0xFFFFFFFF, $l5, $l60, $l30, 104, 399551995);
__storeI64($l12 + 1320, 0);
$t680 = __loadI32($l12 + 136);
$l5 = $t680;
__storeI32($l12 + 1320, $l5);
$t681 = __loadI64($l12 + 144);
$l30 = $t681;
__storeI64($l12 + 1336, $l30);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l60 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l12 + 1168) & 0xFFFFFFFF, 104);
$l60 = __add64($l60, 1);
__storeI64($l12 + 1328, $l60);
$l6 = __add64($l58, $l74);
$t682 = __ltu64($l6, $l58);
if ($t682) { break 4; }
$l57 = ($l9) ? $l16 : $l57;
$l61 = ($l9) ? 1 : $l61;
$l62 = ($l9) ? 1 : $l62;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l16 = $l28;
$l58 = $l6;
continue 2;
} while (false);
break;
}
F41::run(199775997, 2909);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 2919);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 3006);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l110 & 4294967295);
do {
$t683 = ($l106 === 0);
if ($t683) { break 1; }
F70::run($l54);
} while (false);
F952::run($l102, $l46, $l104);
F952::run($l100, $l46, $l105);
do {
$t684 = ($l70 === 0);
if ($t684) { break 1; }
F70::run($l55);
} while (false);
do {
$t685 = __loadI328U($l12 + 1528);
$t686 = ($t685 !== 1);
if ($t686) { break 1; }
F953::run(($l12 + 1528) & 0xFFFFFFFF);
} while (false);
do {
$t687 = ($l49 === 0);
if ($t687) { break 1; }
F70::run($l51);
} while (false);
do {
$t688 = ($l36 === 0);
if ($t688) { break 1; }
F70::run($l38);
} while (false);
do {
$t689 = ($l35 === 0);
if ($t689) { break 1; }
F70::run($l33);
} while (false);
$t690 = __loadI64(0 + 437080);
$l6 = $t690;
$l58 = $l6 & 4294967295;
__storeI64(0 + 437080, ((($l58 === 4294967295)) ? 4294967295 : (__add64($l58, 1))) | ($l6 & -4294967296));
F954::run($l47, ($l47) ? ((($l45 === 0)) ? $l46 : 0) : $l46, $l45);
__storeI6432(0 + 437080, $l6);
__storeF64($l12 + 1160, $l82);
__storeF64($l12 + 1152, $l88);
__storeF64($l12 + 1144, $l81);
__storeF64($l12 + 1136, $l85);
do {
do {
do {
$t691 = __loadI64($l1 + 264);
$t692 = !__ltu64($l14, $t691);
if ($t692) { break 1; }
$t693 = __loadI32($l1 + 256);
$l9 = ($t693 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t694 = __loadF64($l12 + 1496);
$l76 = $l77 + $t694;
$l73 = $l67 - $l76;
$l6 = (\unpack('q', \pack('e', $l73))[1]) & 9223372036854775807;
$l75 = (($l73 > (0.0))) ? ((__ltu64(9218868437227405312, $l6)) ? (0.0) : $l73) : (0.0);
$t695 = F955::run(1, $l9, $l75, $l11, $l8, ($l12 + 1496) & 0xFFFFFFFF, ($l12 + 1136) & 0xFFFFFFFF);
$l68 = $t695;
$l11 = $l68 - $l75;
$t696 = (((int)(($l11 > (0.01)))) === 0);
if ($t696) { break 2; }
$t697 = !__ltu64($l109, $l60);
if ($t697) { break 2; }
do {
do {
do {
$t698 = (((int)(($l108 === 0))) === 0);
if ($t698) { break 1; }
$l67 = 0.0;
break 2;
} while (false);
$l6 = __add64($l108, 1);
$t699 = ($l6 === 0);
if ($t699) { break 2; }
$l67 = $l20 * (__u64tof($l6));
} while (false);
F197::run(($l12 + 120) & 0xFFFFFFFF, ($l9 + 1344) & 0xFFFFFFFF, $l8);
do {
do {
$t700 = __loadI64($l12 + 120);
$t701 = ($t700 !== 0);
if ($t701) { break 1; }
F197::run(($l12 + 104) & 0xFFFFFFFF, ($l9 + 1416) & 0xFFFFFFFF, $l8);
$t702 = __loadI64($l12 + 104);
$t703 = (((int)(($t702 === 0))) === 0);
if ($t703) { break 1; }
$l99 = 0;
$l73 = 0.0;
break 2;
} while (false);
$l73 = 0.0;
$l99 = 1;
$l67 = $l68 - $l67;
$t704 = ($l67 < (0.0));
if ($t704) { break 1; }
$t705 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807));
if ($t705) { break 1; }
$l73 = (($l67 > (0.0))) ? $l67 : (0.0);
} while (false);
$l54 = ($l91) ? 437376 : $l64;
$l104 = (__ltu64($l60, $l109)) ? $l109 : $l60;
$l58 = __sub64($l109, $l104);
$t706 = __loadI32($l12 + 1320);
$l47 = $t706;
$l9 = ((((__mul32((($l109 & 0xFFFFFFFF)), 104)) + $l47) & 0xFFFFFFFF) + 102) & 0xFFFFFFFF;
$l6 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t707 = ($l16 !== $l6);
if ($t707) { break 1; }
$l70 = $l60;
break 3;
} while (false);
$t708 = ((__add64($l58, $l6)) === 0);
if ($t708) { break 3; }
do {
do {
$t709 = __loadI328U($l9);
$t710 = ($t709 !== 8);
if ($t710) { break 1; }
$t711 = __loadI328U((($l9 + 1) & 0xFFFFFFFF));
$t712 = ($t711 === 1);
if ($t712) { break 1; }
$t713 = __loadI64((($l9 + 4294967234) & 0xFFFFFFFF));
$t714 = ($t713 !== 0);
if ($t714) { break 2; }
} while (false);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
$l70 = __add64($l109, $l6);
} while (false);
$l33 = ($l47 + 103) & 0xFFFFFFFF;
$l14 = __sub64($l60, $l109);
$l37 = __sub64($l109, ((__ltu64($l60, $l109)) ? $l109 : $l60));
$l63 = 0;
$l50 = 0;
$l105 = $l109;
$l59 = 0;
$l69 = 0;
$l28 = 0;
$l21 = 0;
$l34 = 0;
$l108 = 0;
$l30 = 0;
$l72 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = __sub64($l16, $l69);
$l57 = __add64($l37, $l69);
$l5 = ((($l69 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l61 = ($l33 + (__mul32((($l105 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l6 = 0;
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
$l9 = $l61;
$t715 = ($l58 === $l6);
if ($t715) { break 2; }
$t716 = ((__add64($l57, $l6)) === 0);
if ($t716) { break 3; }
$t717 = __loadI328U($l9);
$l61 = $t717;
$l18 = (int)(($l61 !== 1));
do {
$t718 = !__ltu64($l70, $l60);
if ($t718) { break 1; }
$t719 = ($l61 === 1);
if ($t719) { break 1; }
$t720 = __loadI328U((($l9 + 4294967295) & 0xFFFFFFFF));
$l18 = (int)(($t720 === 8));
} while (false);
do {
$l74 = __add64($l69, $l6);
$t721 = __ltu64($l74, $l28);
if ($t721) { break 1; }
F68::run(($l12 + 88) & 0xFFFFFFFF, $l59, $l74, $l28, 8, 2737511259);
$t722 = __loadI32($l12 + 88);
$l59 = $t722;
$t723 = __loadI64($l12 + 96);
$l28 = $t723;
} while (false);
__storeI64((($l59 + $l5) & 0xFFFFFFFF), $l72);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l61 = ($l9 + 104) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t724 = ($l18 === 0);
if ($t724) { continue 1; }
break;
}
$l69 = __add64($l69, $l6);
$l61 = ((($l72 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l18 = 24;
$l27 = __mul32((($l34 & 0xFFFFFFFF)), 24);
$l105 = __add64($l105, $l6);
$l106 = __sub64((__add64($l105, -1)), $l109);
$l32 = ($l54 + (__mul32((($l106 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l55 = ($l9 + 4294967193) & 0xFFFFFFFF;
$t725 = __loadI64($l55 + 40);
$l45 = $t725;
$l6 = 0;
$l5 = 0;
$l31 = $l72;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = __add64($l72, $l6);
$l74 = __add64($l34, $l6);
$t726 = ($l45 === $l6);
if ($t726) { break 11; }
$t727 = __loadI32($l55 + 32);
$t728 = __loadF64((($t727 + $l18) & 0xFFFFFFFF));
$l67 = $t728;
do {
$t729 = __ltu64($l58, $l30);
if ($t729) { break 1; }
$t730 = ((__add64($l58, 1)) === 0);
if ($t730) { break 5; }
F68::run(($l12 + 72) & 0xFFFFFFFF, $l63, $l58, $l30, 8, 2737511259);
$t731 = __loadI32($l12 + 72);
$l63 = $t731;
$t732 = __loadI64($l12 + 80);
$l30 = $t732;
} while (false);
__storeF64((($l63 + $l61) & 0xFFFFFFFF), $l67);
$l62 = 0;
$l58 = 0;
do {
do {
$t733 = __ltu64($l106, $l46);
if ($t733) { break 1; }
$l57 = 0;
$l56 = 0;
break 2;
} while (false);
$l57 = 0;
$l56 = 0;
$t734 = __loadI64($l32 + 8);
$t735 = !__ltu64($l6, $t734);
if ($t735) { break 1; }
$t736 = __loadI32($l32);
$l9 = ($t736 + $l5) & 0xFFFFFFFF;
$t737 = __loadI32((($l9 + 18) & 0xFFFFFFFF));
__storeI32($l12 + 2392, $t737);
$t738 = __loadI3216U((($l9 + 22) & 0xFFFFFFFF));
__storeI3216($l12 + 2396, $t738);
$t739 = __loadI64($l9);
$l58 = $t739;
$t740 = __loadI328U((($l9 + 17) & 0xFFFFFFFF));
$l56 = $t740;
$t741 = __loadI328U((($l9 + 16) & 0xFFFFFFFF));
$l62 = $t741;
$t742 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l57 = $t742;
} while (false);
do {
$t743 = __ltu64($l74, $l108);
if ($t743) { break 1; }
$t744 = ((__add64($l74, 1)) === 0);
if ($t744) { break 6; }
F68::run(($l12 + 56) & 0xFFFFFFFF, $l21, $l74, $l108, 24, 2737511259);
$t745 = __loadI32($l12 + 56);
$l21 = $t745;
$t746 = __loadI64($l12 + 64);
$l108 = $t746;
} while (false);
$l9 = ((($l21 + $l27) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF;
__storeI328((($l9 + 17) & 0xFFFFFFFF), $l56);
__storeI328((($l9 + 16) & 0xFFFFFFFF), $l62);
__storeI64($l9, $l58);
__storeI64((($l9 + 8) & 0xFFFFFFFF), $l57);
$t747 = __loadI32($l12 + 2392);
__storeI32((($l9 + 18) & 0xFFFFFFFF), $t747);
$t748 = __loadI3216U($l12 + 2396);
__storeI3216((($l9 + 22) & 0xFFFFFFFF), $t748);
$l6 = __add64($l6, 1);
$l61 = ($l61 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 104) & 0xFFFFFFFF;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l50 = __add64($l31, 1);
$l31 = $l50;
continue 1;
}
} while (false);
do {
$t749 = ($l50 !== 0);
if ($t749) { break 1; }
do {
$t750 = ($l28 === 0);
if ($t750) { break 1; }
F70::run($l59);
} while (false);
do {
$t751 = ($l108 === 0);
if ($t751) { break 1; }
F70::run($l21);
} while (false);
$l67 = 0.0;
$t752 = (((int)(($l30 === 0))) === 0);
if ($t752) { break 8; }
break 9;
} while (false);
F956::run(($l12 + 624) & 0xFFFFFFFF, (($l72 === 0)) ? 437376 : $l63, $l72, (($l34 === 0)) ? 437376 : $l21, $l34, $l11, $l99, $l73);
do {
$t753 = ($l108 === 0);
if ($t753) { break 1; }
F70::run($l21);
} while (false);
do {
$t754 = ($l30 === 0);
if ($t754) { break 1; }
F70::run($l63);
} while (false);
$t755 = __loadI32($l12 + 624);
$l18 = $t755;
$t756 = __loadI64($l12 + 632);
$l16 = $t756;
$l5 = (($l16 === 0)) ? 437376 : $l18;
$l6 = $l109;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l47 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t757 = ($l60 === $l6);
if ($t757) { break 2; }
do {
$t758 = (((int)(($l67 > (0.0)))) === 0);
if ($t758) { break 1; }
$t759 = !__ltu64($l6, $l60);
if ($t759) { break 9; }
F171::run($l1, $l9, 0.0, $l67);
} while (false);
$t760 = ($l104 === $l6);
if ($t760) { break 9; }
do {
$t761 = __loadI328U((($l9 + 103) & 0xFFFFFFFF));
$t762 = ($t761 === 1);
if ($t762) { break 1; }
$t763 = !__ltu64($l70, $l60);
if ($t763) { break 4; }
$t764 = __loadI328U((($l9 + 102) & 0xFFFFFFFF));
$t765 = ($t764 === 8);
if ($t765) { break 4; }
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t766 = __loadI64($l12 + 640);
$t767 = ($t766 === 0);
if ($t767) { break 1; }
F70::run($l18);
} while (false);
$l63 = $l59;
$t768 = ($l28 === 0);
if ($t768) { break 10; }
break 9;
} while (false);
$l58 = __add64($l6, 1);
$l6 = __sub64($l6, $l109);
$t769 = !__ltu64($l6, $l14);
if ($t769) { break 7; }
$t770 = __loadI64((($l59 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t771 = F957::run($l1, $l2, $l9, $l5, $l16, $t770);
$l67 = $l67 + $t771;
$l6 = $l58;
continue 1;
}
} while (false);
F41::run(1368755629, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1368755629, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1368755629, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1368755629, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1368755629, 141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1368755629, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l63);
} while (false);
F958::run($l64, $l46, $l107);
$t772 = __loadF64($l12 + 1312);
$l67 = $l67 + $t772;
__storeF64($l12 + 1312, $l67);
$t773 = __loadF64($l12 + 1496);
$l76 = $l77 + $t773;
$l73 = $l67 - $l76;
$l6 = (\unpack('q', \pack('e', $l73))[1]) & 9223372036854775807;
break 7;
} while (false);
$l34 = $l74;
$l72 = $l58;
continue 1;
}
} while (false);
F41::run(1368755629, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 3073);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 3035);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F958::run($l64, $l46, $l107);
} while (false);
$t774 = F55::run((($l73 > (0.0))) ? ((__ltu64(9218868437227405312, $l6)) ? (0.0) : $l73) : (0.0), $l68);
$l75 = $t774;
do {
do {
do {
$t775 = ($l103 === 0);
if ($t775) { break 1; }
do {
$t776 = !__ltu64($l109, $l60);
if ($t776) { break 1; }
$l68 = $l20 + $l76;
$l67 = ($l67 - $l68) - ((($l67 > $l68)) ? $l20 : (0.0));
$l11 = (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0);
$l61 = ($l13 + 8) & 0xFFFFFFFF;
$l62 = ($l15 + 8) & 0xFFFFFFFF;
$l57 = 0;
$l59 = 0;
$l6 = 0;
$l74 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l44 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t777 = ($l43 === $l6);
if ($t777) { break 1; }
$l6 = __add64($l6, 1);
$t778 = __loadI64($l9);
$l16 = $t778;
$t779 = !__ltu64($l16, $l52);
if ($t779) { break 3; }
$t780 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l58 = __add64($l16, $t780);
$t781 = __ltu64($l58, $l16);
if ($t781) { break 5; }
$t782 = __loadI64($l1 + 264);
$t783 = __loadI32((($l9 + 16) & 0xFFFFFFFF));
$l18 = $t783;
$t784 = __ltu64($l18, $t782);
if ($t784) { break 2; }
F41::run(199775997, 3189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t785 = ($l42 === 0);
if ($t785) { break 7; }
F70::run($l44);
break 7;
} while (false);
$t786 = __loadI32($l1 + 256);
$t787 = F949::run(($t786 + (__mul32($l18, 2936))) & 0xFFFFFFFF);
$t788 = $t787 & 1;
if ($t788) { break 4; }
} while (false);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F38::run(199775997, 3185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l56 = ($l16 & 0xFFFFFFFF);
$l5 = ($l56 << (3 & 31)) & 0xFFFFFFFF;
$t789 = __loadF64((($l13 + $l5) & 0xFFFFFFFF));
$l67 = $t789;
$t790 = __loadF64((($l15 + $l5) & 0xFFFFFFFF));
$l73 = $l67 + $t790;
$l58 = (__ltu64($l58, $l52)) ? $l58 : $l52;
$l16 = __add64($l16, 1);
$l9 = ($l61 + $l5) & 0xFFFFFFFF;
$l5 = ($l62 + $l5) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t791 = !__ltu64($l16, $l58);
if ($t791) { break 2; }
$l16 = __add64($l16, 1);
$t792 = __loadF64($l9);
$l77 = $t792;
$t793 = F54::run($l67, $l77);
$l67 = $t793;
$t794 = __loadF64($l5);
$t795 = F55::run($l73, $l77 + $t794);
$l73 = $t795;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t796 = __ltu64($l57, $l74);
if ($t796) { break 1; }
$t797 = ($l57 === -1);
if ($t797) { break 2; }
F68::run(($l12 + 40) & 0xFFFFFFFF, $l59, $l57, $l74, 80, 399551995);
$t798 = __loadI32($l12 + 40);
$l59 = $t798;
$t799 = __loadI64($l12 + 48);
$l74 = $t799;
} while (false);
$l9 = ($l59 + (__mul32((($l57 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
__storeI32($l9 + 64, $l18);
__storeF64($l9 + 24, $l11);
$l73 = $l73 - $l67;
$l73 = (($l73 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l73))[1]) & 9223372036854775807))) ? (0.0) : $l73) : (0.0);
__storeF64($l9 + 16, $l73);
__storeF64($l9 + 8, $l68);
__storeF64($l9, $l67);
__storeI32($l9 + 76, 4294967295);
__storeI32($l9 + 72, ($l58 & 0xFFFFFFFF));
__storeI32($l9 + 68, $l56);
__storeF64($l9 + 56, $l11);
__storeF64($l9 + 48, $l73);
__storeF64($l9 + 40, $l68);
__storeF64($l9 + 32, $l67);
$l57 = __add64($l57, 1);
continue 2;
} while (false);
break;
}
F44::run(199775997, 3244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l41 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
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
$t800 = ($l40 === $l6);
if ($t800) { break 1; }
$l6 = __add64($l6, 1);
$t801 = __loadI64($l9);
$l16 = $t801;
$t802 = !__ltu64($l16, $l52);
if ($t802) { break 3; }
$t803 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l58 = __add64($l16, $t803);
$t804 = __ltu64($l58, $l16);
if ($t804) { break 5; }
$t805 = __loadI64($l1 + 264);
$t806 = __loadI32((($l9 + 16) & 0xFFFFFFFF));
$l5 = $t806;
$t807 = __ltu64($l5, $t805);
if ($t807) { break 2; }
F41::run(199775997, 3277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t808 = ($l29 === 0);
if ($t808) { break 1; }
F70::run($l13);
} while (false);
F70::run($l93 & 4294967295);
do {
$t809 = ($l39 === 0);
if ($t809) { break 1; }
F70::run($l41);
} while (false);
do {
$t810 = ($l57 === 0);
if ($t810) { break 1; }
$t811 = __loadI64($l12 + 1328);
$l6 = $t811;
$l72 = (__ltu64($l6, $l109)) ? $l109 : $l6;
$l61 = ($l1 + 2808) & 0xFFFFFFFF;
$t812 = __loadI32($l12 + 1320);
$l62 = $t812;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t813 = ($l109 === $l60);
if ($t813) { break 7; }
$t814 = ($l109 === $l72);
if ($t814) { break 8; }
$l52 = __add64($l109, 1);
$t815 = F254::run(($l62 + (__mul32((($l109 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, $l61);
$l16 = $t815;
$l18 = __mul32((($l16 & 0xFFFFFFFF)), 672);
$l6 = $l57;
$l9 = $l59;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t816 = (((int)(($l6 === 0))) === 0);
if ($t816) { break 1; }
$l109 = $l52;
continue 3;
} while (false);
$t817 = __loadI64($l1 + 2816);
$l58 = $t817;
$t818 = !__ltu64($l16, $l58);
if ($t818) { break 10; }
__copy($__bloodpdfEngineM, ($l12 + 624) & 0xFFFFFFFF, $l9, 80);
$t819 = __loadI32($l1 + 2808);
$l5 = $t819;
do {
$t820 = __loadI64($l1 + 2824);
$t821 = ($t820 !== 0);
if ($t821) { break 1; }
__storeI64($l12 + 2248, 0);
__storeI64($l12 + 2264, 0);
__storeI64($l12 + 2256, $l58);
__storeI32($l12 + 2248, $l5);
F255::run(($l12 + 2248) & 0xFFFFFFFF, $l58, $l58, 399551995);
$t822 = __loadI32($l12 + 2248);
$l5 = $t822;
__storeI32($l61, $l5);
$t823 = __loadI64($l12 + 2256);
__storeI64($l61 + 8, $t823);
$t824 = __loadI64($l12 + 2264);
__storeI64($l61 + 16, $t824);
} while (false);
F890::run(((($l5 + $l18) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF, ($l12 + 624) & 0xFFFFFFFF);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l41 = $l59;
$t825 = ($l74 === 0);
if ($t825) { break 13; }
break 12;
} while (false);
$t826 = __loadI32($l1 + 256);
$t827 = F949::run(($t826 + (__mul32($l5, 2936))) & 0xFFFFFFFF);
$t828 = $t827 & 1;
if ($t828) { break 7; }
} while (false);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F38::run(199775997, 3273);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l41 = $l59;
$t829 = (((int)(($l74 === 0))) === 0);
if ($t829) { break 7; }
break 8;
} while (false);
F41::run(199775997, 3322);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 3334);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l58 = (__ltu64($l58, $l52)) ? $l58 : $l52;
$l72 = __sub64($l58, $l16);
$l58 = (__ltu64($l58, $l72)) ? 0 : $l72;
$l18 = __mul32((($l57 & 0xFFFFFFFF)), 80);
$l61 = ($l16 & 0xFFFFFFFF);
$l9 = ($l61 << (3 & 31)) & 0xFFFFFFFF;
$l62 = ($l13 + $l9) & 0xFFFFFFFF;
$l56 = ($l15 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t830 = ($l58 === 0);
if ($t830) { continue 2; }
$t831 = __loadF64($l56);
$l67 = $t831;
$t832 = __loadF64($l62);
$l73 = $t832;
do {
do {
$t833 = __ltu64($l57, $l74);
if ($t833) { break 1; }
$t834 = ($l57 === -1);
if ($t834) { break 2; }
F68::run(($l12 + 24) & 0xFFFFFFFF, $l59, $l57, $l74, 80, 399551995);
$t835 = __loadI32($l12 + 24);
$l59 = $t835;
$t836 = __loadI64($l12 + 32);
$l74 = $t836;
} while (false);
$l9 = ($l59 + $l18) & 0xFFFFFFFF;
__storeF64($l9, $l73);
__storeI32((($l9 + 64) & 0xFFFFFFFF), $l5);
__storeF64((($l9 + 24) & 0xFFFFFFFF), $l11);
__storeF64((($l9 + 16) & 0xFFFFFFFF), $l67);
__storeF64((($l9 + 8) & 0xFFFFFFFF), $l68);
__storeI32((($l9 + 76) & 0xFFFFFFFF), 4294967295);
$l63 = ($l61 + 1) & 0xFFFFFFFF;
__storeI32((($l9 + 72) & 0xFFFFFFFF), $l63);
__storeI32((($l9 + 68) & 0xFFFFFFFF), $l61);
__storeF64((($l9 + 56) & 0xFFFFFFFF), $l11);
__storeF64((($l9 + 48) & 0xFFFFFFFF), $l67);
__storeF64((($l9 + 40) & 0xFFFFFFFF), $l68);
__storeF64((($l9 + 32) & 0xFFFFFFFF), $l73);
$l18 = ($l18 + 80) & 0xFFFFFFFF;
$l58 = __add64($l58, -1);
$l62 = ($l62 + 8) & 0xFFFFFFFF;
$l56 = ($l56 + 8) & 0xFFFFFFFF;
$l57 = __add64($l57, 1);
$l61 = $l63;
continue 2;
} while (false);
break;
}
break;
}
F44::run(199775997, 3298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t837 = ($l29 === 0);
if ($t837) { break 1; }
F70::run($l13);
} while (false);
F70::run($l93 & 4294967295);
do {
$t838 = ($l42 === 0);
if ($t838) { break 1; }
F70::run($l44);
} while (false);
$t839 = (((int)(($l39 === 0))) === 0);
if ($t839) { break 2; }
break 3;
} while (false);
do {
$t840 = ($l29 === 0);
if ($t840) { break 1; }
F70::run($l13);
} while (false);
F70::run($l93 & 4294967295);
do {
$t841 = ($l42 === 0);
if ($t841) { break 1; }
F70::run($l44);
} while (false);
$t842 = ($l39 === 0);
if ($t842) { break 2; }
} while (false);
F70::run($l41);
} while (false);
$l73 = $l89 + $l75;
__storeF64($l12 + 1312, $l78 + $l73);
F950::run($l1, $l2, $l10, $l25, 1, $l71, $l8, ($l12 + 2104) & 0xFFFFFFFF, ($l12 + 1312) & 0xFFFFFFFF, ($l12 + 1320) & 0xFFFFFFFF);
$t843 = __loadI64($l12 + 1496);
__storeI64($l53, $t843);
$t844 = __loadI64($l12 + 1504);
__storeI64($l53 + 8, $t844);
$t845 = __loadI64($l12 + 1512);
__storeI64($l53 + 16, $t845);
$t846 = __loadI64($l12 + 1520);
__storeI64($l53 + 24, $t846);
__storeF64($l12 + 824, $l82);
__storeF64($l12 + 816, $l88);
__storeF64($l12 + 808, $l81);
__storeF64($l12 + 800, $l85);
$t847 = __loadI64($l12 + 2128);
__storeI64($l12 + 736, $t847);
$t848 = __loadI64($l12 + 2136);
__storeI64($l12 + 744, $t848);
$t849 = __loadI64($l12 + 2144);
__storeI64($l12 + 752, $t849);
$t850 = __loadI64($l12 + 2152);
__storeI64($l12 + 760, $t850);
$t851 = __loadF64($l12 + 1312);
$l67 = $t851;
$t852 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF);
$l9 = $t852;
__storeI64($l12 + 1040, 0);
__storeI64($l12 + 1032, 0);
__storeI32($l12 + 1120, $l9);
__storeI32($l12 + 1116, $l4);
__storeI32($l12 + 1112, 0);
__storeI64($l12 + 1088, -4167731427214848790);
__storeI32($l12 + 1132, 393216);
__storeI64($l12 + 1124, 4294967295);
__storeF64($l12 + 1056, $l67);
__storeF64($l12 + 1048, $l71);
__storeI64($l12 + 1096, 0);
__storeI64($l12 + 1104, -4167731427214848790);
$t853 = __loadI64($l12 + 1320);
__storeI64($l12 + 1064, $t853);
$t854 = __loadI64($l12 + 1328);
__storeI64($l12 + 1072, $t854);
$t855 = __loadI64($l12 + 1336);
__storeI64($l12 + 1080, $t855);
do {
$t856 = ($l26 === 0);
if ($t856) { break 1; }
F70::run($l24);
} while (false);
do {
do {
$t857 = $l101;
if ($t857) { break 1; }
$l5 = ($l1 + 2808) & 0xFFFFFFFF;
$t858 = F254::run(($l12 + 1032) & 0xFFFFFFFF, $l5);
$l6 = $t858;
$t859 = __loadI64($l1 + 2816);
$l16 = $t859;
$t860 = !__ltu64($l6, $l16);
if ($t860) { break 2; }
$t861 = __loadI32($l1 + 2808);
$l9 = $t861;
do {
$t862 = __loadI64($l1 + 2824);
$t863 = ($t862 !== 0);
if ($t863) { break 1; }
__storeI64($l12 + 2224, 0);
__storeI64($l12 + 2240, 0);
__storeI64($l12 + 2232, $l16);
__storeI32($l12 + 2224, $l9);
F255::run(($l12 + 2224) & 0xFFFFFFFF, $l16, $l16, 399551995);
$t864 = __loadI32($l12 + 2224);
$l9 = $t864;
__storeI32($l5, $l9);
$t865 = __loadI64($l12 + 2232);
__storeI64($l5 + 8, $t865);
$t866 = __loadI64($l12 + 2240);
__storeI64($l5 + 16, $t866);
} while (false);
$l9 = ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
__storeF64($l9 + 184, $l73);
__storeF64($l9 + 176, $l71);
__storeF64($l9 + 168, $l78);
__storeI64($l9 + 160, 0);
__storeI328($l9 + 152, 1);
} while (false);
do {
$t867 = ($l3 === 4294967295);
if ($t867) { break 1; }
F959::run($l1, ($l12 + 1032) & 0xFFFFFFFF, $l3, ($l12 + 2104) & 0xFFFFFFFF);
do {
$t868 = __loadI64($l12 + 2120);
$t869 = ($t868 < 1);
if ($t869) { break 1; }
F61::run(($l12 + 2104) & 0xFFFFFFFF);
} while (false);
F960::run($l1, $l2, ($l12 + 1032) & 0xFFFFFFFF);
$l9 = ($l12 + 1032) & 0xFFFFFFFF;
break 17;
} while (false);
$l9 = ($l12 + 1032) & 0xFFFFFFFF;
$t870 = __loadI64($l12 + 2120);
$t871 = ($t870 < 1);
if ($t871) { break 16; }
F61::run(($l12 + 2104) & 0xFFFFFFFF);
break 16;
} while (false);
F41::run(199775997, 3392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t872 = F721::run($l52, 16, 399551995);
$l63 = ($t872 & 0xFFFFFFFF);
$t873 = F721::run($l52, 16, 399551995);
$l59 = ($t873 & 0xFFFFFFFF);
do {
do {
$l27 = ($l74 & 0xFFFFFFFF);
$l61 = ($l47 + (__mul32($l27, 40))) & 0xFFFFFFFF;
$l56 = ($l61 + 8) & 0xFFFFFFFF;
$t874 = __loadI64($l56);
$t875 = ($t874 === 0);
if ($t875) { break 1; }
do {
$t876 = __ltu64($l74, $l106);
if ($t876) { break 1; }
F68::run(($l12 + 280) & 0xFFFFFFFF, $l54, $l74, $l106, 1, 399551995);
$t877 = __loadI32($l12 + 280);
$l54 = $t877;
$t878 = __loadI64($l12 + 288);
$l106 = $t878;
} while (false);
__storeI328((($l54 + $l27) & 0xFFFFFFFF), 1);
$t879 = __loadI328U($l12 + 1528);
$t880 = $t879;
if ($t880) { break 2; }
do {
do {
do {
do {
do {
do {
$t881 = __loadI64($l56);
$t882 = ($t881 === 0);
if ($t882) { break 1; }
$t883 = __loadI32($l61);
$t884 = __loadI64($t883 + 8);
$l58 = $t884;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t885 = ($l6 === $l58);
if ($t885) { break 2; }
$t886 = __loadI64($l56);
$t887 = ($t886 === 0);
if ($t887) { break 4; }
$t888 = __loadI32($l61);
$l9 = $t888;
$t889 = __loadI64($l9 + 8);
$t890 = !__ltu64($l6, $t889);
if ($t890) { break 5; }
$t891 = __loadI32($l9);
$l9 = ($t891 + (__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t892 = __loadI6416U($l9 + 20);
$l16 = $t892;
$t893 = __loadI32($l9 + 4);
$l5 = $t893;
$l60 = __add64($l6, 1);
$l6 = $l60;
$t894 = __loadI328U($l9 + 25);
$t895 = $t894 & 1;
if ($t895) { continue 1; }
$l18 = 0;
do {
$t896 = __loadI64($l1 + 1344);
$t897 = __loadI32($l9);
$l9 = $t897;
$t898 = !__ltu64($l9, $t896);
if ($t898) { break 1; }
$t899 = __loadI32($l1 + 1336);
$t900 = __loadI32((($t899 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t900;
} while (false);
$t901 = __loadI64($l1 + 264);
$t902 = !__ltu64($l18, $t901);
if ($t902) { break 6; }
$t903 = __loadI32($l1 + 256);
F939::run(($l12 + 1360) & 0xFFFFFFFF, ((($t903 + (__mul32($l18, 2936))) & 0xFFFFFFFF) + 2520) & 0xFFFFFFFF);
$l6 = $l5;
$l16 = __add64($l16, $l6);
$l16 = (__ltu64($l16, $l52)) ? $l16 : $l52;
$l6 = __sub64($l16, $l6);
$l6 = (__ltu64($l16, $l6)) ? 0 : $l6;
$l9 = ($l63 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t904 = (((int)(($l6 === 0))) === 0);
if ($t904) { break 1; }
$l6 = $l60;
continue 3;
} while (false);
F961::run(($l12 + 720) & 0xFFFFFFFF, $l9, ($l12 + 1360) & 0xFFFFFFFF);
$t905 = __loadI64($l12 + 728);
__storeI64($l9 + 8, $t905);
$t906 = __loadI64($l12 + 720);
__storeI64($l9, $t906);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$t907 = __loadI64($l56);
$l31 = $t907;
$l57 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t908 = ($l57 === $l31);
if ($t908) { break 9; }
$l72 = __add64($l57, 1);
$t909 = __loadI32($l61);
$l62 = ((($l57 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$t910 = __loadI64((($t909 + $l62) & 0xFFFFFFFF) + 8);
$l58 = $t910;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t911 = ($l6 !== $l58);
if ($t911) { break 1; }
$l57 = $l72;
continue 3;
} while (false);
$t912 = __loadI32($l61);
$l9 = ($t912 + $l62) & 0xFFFFFFFF;
$t913 = __loadI64($l9 + 8);
$t914 = !__ltu64($l6, $t913);
if ($t914) { break 7; }
$t915 = __loadI32($l9);
$l9 = ($t915 + (__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t916 = __loadI6416U($l9 + 20);
$l60 = $t916;
$t917 = __loadI32($l9 + 4);
$l5 = $t917;
$t918 = __loadI32($l9);
$l18 = $t918;
$l16 = __add64($l6, 1);
$l6 = $l16;
$t919 = __loadI328U($l9 + 25);
$t920 = $t919 & 1;
if ($t920) { continue 1; }
$l6 = $l16;
$t921 = __loadI6416U($l9 + 22);
$t922 = __loadI64($l56);
$t923 = __ltu64((__add64($l57, $t921)), $t922);
if ($t923) { continue 1; }
$l9 = 0;
do {
$t924 = __loadI64($l1 + 1344);
$t925 = !__ltu64($l18, $t924);
if ($t925) { break 1; }
$t926 = __loadI32($l1 + 1336);
$t927 = __loadI32((($t926 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t927;
} while (false);
$t928 = __loadI64($l1 + 264);
$t929 = !__ltu64($l9, $t928);
if ($t929) { break 8; }
$t930 = __loadI32($l1 + 256);
F939::run(($l12 + 1344) & 0xFFFFFFFF, ((($t930 + (__mul32($l9, 2936))) & 0xFFFFFFFF) + 2552) & 0xFFFFFFFF);
$l6 = $l5;
$l60 = __add64($l60, $l6);
$l60 = (__ltu64($l60, $l52)) ? $l60 : $l52;
$l6 = __sub64($l60, $l6);
$l6 = (__ltu64($l60, $l6)) ? 0 : $l6;
$l9 = ($l59 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t931 = (((int)(($l6 === 0))) === 0);
if ($t931) { break 1; }
$l6 = $l16;
continue 3;
} while (false);
F961::run(($l12 + 704) & 0xFFFFFFFF, $l9, ($l12 + 1344) & 0xFFFFFFFF);
$t932 = __loadI64($l12 + 712);
__storeI64($l9 + 8, $t932);
$t933 = __loadI64($l12 + 704);
__storeI64($l9, $t933);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
} while (false);
F41::run(199775997, 2609);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 2615);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 2615);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 2634);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 2679);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 2707);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t934 = __ltu64($l74, $l106);
if ($t934) { break 1; }
F68::run(($l12 + 264) & 0xFFFFFFFF, $l54, $l74, $l106, 1, 399551995);
$t935 = __loadI32($l12 + 264);
$l54 = $t935;
$t936 = __loadI64($l12 + 272);
$l106 = $t936;
} while (false);
__storeI328((($l54 + $l27) & 0xFFFFFFFF), 0);
} while (false);
do {
$t937 = __ltu64($l74, $l105);
if ($t937) { break 1; }
F68::run(($l12 + 248) & 0xFFFFFFFF, $l100, $l74, $l105, 24, 399551995);
$t938 = __loadI32($l12 + 248);
$l100 = $t938;
$t939 = __loadI64($l12 + 256);
$l105 = $t939;
} while (false);
$l5 = __mul32($l27, 24);
$l9 = ($l100 + $l5) & 0xFFFFFFFF;
__storeI64($l9 + 16, $l52);
__storeI64($l9 + 8, $l52);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l63);
do {
$t940 = __ltu64($l74, $l104);
if ($t940) { break 1; }
F68::run(($l12 + 232) & 0xFFFFFFFF, $l102, $l74, $l104, 24, 399551995);
$t941 = __loadI32($l12 + 232);
$l102 = $t941;
$t942 = __loadI64($l12 + 240);
$l104 = $t942;
} while (false);
$l74 = __add64($l74, 1);
$l9 = ($l102 + $l5) & 0xFFFFFFFF;
__storeI64($l9 + 16, $l52);
__storeI64($l9 + 8, $l52);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l59);
continue 1;
}
} while (false);
F41::run(199775997, 2542);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(199775997, 2469);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$l60 = __add64($l60, 1);
continue 1;
}
} while (false);
F197::run(($l12 + 496) & 0xFFFFFFFF, $l9, $l86);
$t943 = __loadI64($l12 + 496);
$t944 = ($t943 !== 1);
if ($t944) { break 1; }
$t945 = __loadI64($l12 + 504);
$l60 = $t945;
$t946 = (((int)(((\unpack('e', \pack('q', $l60))[1]) > (0.0)))) === 0);
if ($t946) { break 1; }
$t947 = !__ltu64($l6, $l58);
if ($t947) { break 3; }
do {
$t948 = ($l57 !== 0);
if ($t948) { break 1; }
__storeI64($l12 + 2320, 0);
__storeI64($l12 + 2336, 0);
__storeI64($l12 + 2328, $l58);
__storeI32($l12 + 2320, $l56);
F947::run(($l12 + 2320) & 0xFFFFFFFF, $l58, $l58, 399551995);
__storeI64($l12 + 1448, 0);
$t949 = __loadI32($l12 + 2320);
$l56 = $t949;
__storeI32($l12 + 1448, $l56);
$t950 = __loadI64($l12 + 2336);
$l57 = $t950;
$t951 = __loadI64($l12 + 2328);
$l58 = $t951;
} while (false);
$l62 = ($l56 + $l5) & 0xFFFFFFFF;
__storeI64($l62, $l60);
__storeI64((($l62 + 4294967288) & 0xFFFFFFFF), 1);
} while (false);
do {
$t952 = !__ltu64($l6, $l31);
if ($t952) { break 1; }
F197::run(($l12 + 480) & 0xFFFFFFFF, $l18, $l86);
$t953 = __loadI64($l12 + 480);
$t954 = ($t953 !== 1);
if ($t954) { break 1; }
$t955 = __loadF64($l12 + 488);
$l67 = $t955;
$t956 = (((int)(($l67 > (0.0)))) === 0);
if ($t956) { break 1; }
$t957 = !__ltu64($l6, $l52);
if ($t957) { break 4; }
$l62 = ($l59 + $l61) & 0xFFFFFFFF;
$t958 = __loadF64($l62);
$t959 = F55::run($t958, $l67);
__storeF64($l62, $t959);
$l62 = ($l63 + $l61) & 0xFFFFFFFF;
$t960 = __loadF64($l62);
$t961 = F55::run($t960, $l67);
__storeF64($l62, $t961);
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 24) & 0xFFFFFFFF;
$l61 = ($l61 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(199775997, 1264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(199775997, 1294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 1153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(199775997, 1130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t962 = ($l49 === 0);
if ($t962) { break 1; }
F70::run($l51);
} while (false);
F954::run($l47, $l46, $l45);
do {
$t963 = ($l42 === 0);
if ($t963) { break 1; }
F70::run($l44);
} while (false);
do {
$t964 = ($l39 === 0);
if ($t964) { break 1; }
F70::run($l41);
} while (false);
do {
$t965 = ($l36 === 0);
if ($t965) { break 1; }
F70::run($l38);
} while (false);
do {
$t966 = ($l35 === 0);
if ($t966) { break 1; }
F70::run($l33);
} while (false);
do {
$t967 = ($l30 === 0);
if ($t967) { break 1; }
F70::run($l32);
} while (false);
do {
$t968 = ($l29 === 0);
if ($t968) { break 1; }
F70::run($l27);
} while (false);
do {
do {
$t969 = ($l21 === 0);
if ($t969) { break 1; }
__storeI64($l12 + 1800, 0);
__storeI64($l12 + 1792, 0);
__storeI64($l12 + 1784, 0);
__storeI64($l12 + 1776, 0);
$t970 = __loadF64($l12 + 2088);
$t971 = __loadI328U($l12 + 2100);
$t972 = F944::run($t970, $t971);
$l77 = $t972 * (0.5);
$t973 = __loadF64($l12 + 2040);
$t974 = __loadI328U($l12 + 2052);
$t975 = F944::run($t973, $t974);
$l73 = $t975 * (0.5);
$t976 = __loadF64($l12 + 2072);
$t977 = __loadI328U($l12 + 2084);
$t978 = F944::run($t976, $t977);
$l78 = $t978 * (0.5);
$t979 = __loadF64($l12 + 2056);
$t980 = __loadI328U($l12 + 2068);
$t981 = F944::run($t979, $t980);
$l68 = $t981 * (0.5);
break 2;
} while (false);
$t982 = __loadI64($l12 + 2216);
__storeI64($l12 + 1800, $t982);
$t983 = __loadI64($l12 + 2208);
__storeI64($l12 + 1792, $t983);
$t984 = __loadI64($l12 + 2200);
__storeI64($l12 + 1784, $t984);
$t985 = __loadI64($l12 + 2192);
__storeI64($l12 + 1776, $t985);
$t986 = __loadF64($l12 + 2184);
$l68 = $t986;
$t987 = __loadF64($l12 + 2176);
$l78 = $t987;
$t988 = __loadF64($l12 + 2168);
$l73 = $t988;
$t989 = __loadF64($l12 + 2160);
$l77 = $t989;
} while (false);
$l5 = ($l12 + 896) & 0xFFFFFFFF;
$l18 = ((($l12 + 832) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
__storeF64($l12 + 1768, $l68);
__storeF64($l12 + 1760, $l78);
__storeF64($l12 + 1752, $l73);
__storeF64($l12 + 1744, $l77);
$l67 = 0.0;
$t990 = __loadF64($l12 + 1792);
$l71 = $t990;
$t991 = __loadF64($l12 + 1776);
$l79 = $t991;
$t992 = __loadF64($l12 + 1784);
$l75 = $t992;
$t993 = __loadF64($l12 + 1800);
$l76 = $t993;
$l6 = $l25;
$l9 = $l24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t994 = ($l6 === 0);
if ($t994) { break 2; }
$t995 = __loadI32($l9);
F153::run(($l12 + 624) & 0xFFFFFFFF, $l1, $l2, $t995, 0);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t996 = __loadF64($l12 + 624);
$t997 = F55::run($l67, $t996);
$l67 = $t997;
continue 1;
}
} while (false);
$l79 = $l79 + $l71;
$l71 = $l73 + ($l68 + ($l76 + $l75));
do {
do {
$t998 = (($l10 & 255) !== 1);
if ($t998) { break 1; }
$l73 = 0.0;
$l68 = $l11 - $l71;
$t999 = ($l68 < (0.0));
if ($t999) { break 2; }
$t1000 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l68))[1]) & 9223372036854775807));
if ($t1000) { break 2; }
$l73 = (($l68 > (0.0))) ? $l68 : (0.0);
break 2;
} while (false);
F197::run(($l12 + 8) & 0xFFFFFFFF, ($l15 + 1320) & 0xFFFFFFFF, $l7);
do {
$t1001 = __loadI64($l12 + 8);
$t1002 = ($t1001 !== 1);
if ($t1002) { break 1; }
$t1003 = __loadI328U((($l15 + 2853) & 0xFFFFFFFF));
$t1004 = __loadI64($l12 + 16);
$t1005 = F151::run($t1003, \unpack('e', \pack('q', $t1004))[1], $l75, $l76, $l73, $l68);
$t1006 = F945::run($l15, $t1005, $l7, $l75, $l76, $l73, $l68);
$l73 = $t1006;
break 2;
} while (false);
$t1007 = F945::run($l15, 0.0, $l7, $l75, $l76, $l73, $l68);
$l73 = $t1007;
} while (false);
$l68 = $l77 + $l79;
$t1008 = F55::run($l71 + $l73, $l67);
$l67 = $t1008;
do {
$t1009 = $l10 & 255;
if ($t1009) { break 1; }
F948::run((int)((($l23 & 255) === 0)), (int)((($l22 & 255) === 0)), $l7, $l67, ($l12 + 2128) & 0xFFFFFFFF);
} while (false);
$l11 = $l78 + $l68;
$l68 = 0.0;
$l73 = $l67 - $l71;
$t1010 = F955::run(1, $l15, 0.0, (($l73 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l73))[1]) & 9223372036854775807))) ? (0.0) : $l73) : (0.0), $l8, ($l12 + 1776) & 0xFFFFFFFF, ($l12 + 1744) & 0xFFFFFFFF);
$l73 = $t1010;
__storeI64($l12 + 1736, 0);
__storeI64($l12 + 1728, 0);
__storeI64($l12 + 1720, 0);
__storeI64($l12 + 1712, 0);
do {
do {
$t1011 = ($l25 !== 0);
if ($t1011) { break 1; }
$l71 = $l11 + $l73;
$l73 = $l71 + (0.0);
__storeF64($l12 + 1712, $l73);
break 2;
} while (false);
F950::run($l1, $l2, $l24, $l25, 0, $l67, $l8, ($l12 + 2104) & 0xFFFFFFFF, ($l12 + 1712) & 0xFFFFFFFF, ($l12 + 1720) & 0xFFFFFFFF);
$l71 = $l11 + $l73;
$t1012 = __loadF64($l12 + 1712);
$l68 = $t1012;
__storeF64($l12 + 1712, $l71 + $l68);
F950::run($l1, $l2, $l24, $l25, 1, $l67, $l8, ($l12 + 2104) & 0xFFFFFFFF, ($l12 + 1712) & 0xFFFFFFFF, ($l12 + 1720) & 0xFFFFFFFF);
$t1013 = __loadF64($l12 + 1712);
$l73 = $t1013;
} while (false);
$t1014 = __loadI64($l12 + 1800);
__storeI64($l18 + 24, $t1014);
$t1015 = __loadI64($l12 + 1792);
__storeI64($l18 + 16, $t1015);
$t1016 = __loadI64($l12 + 1784);
__storeI64($l18 + 8, $t1016);
$t1017 = __loadI64($l12 + 1776);
__storeI64($l18, $t1017);
$t1018 = __loadI64($l12 + 1744);
__storeI64($l5, $t1018);
$t1019 = __loadI64($l12 + 1752);
__storeI64($l5 + 8, $t1019);
$t1020 = __loadI64($l12 + 1760);
__storeI64($l5 + 16, $t1020);
$t1021 = __loadI64($l12 + 1768);
__storeI64($l5 + 24, $t1021);
$t1022 = __loadI64($l12 + 2128);
__storeI64($l12 + 832, $t1022);
$t1023 = __loadI64($l12 + 2136);
__storeI64($l12 + 840, $t1023);
$t1024 = __loadI64($l12 + 2144);
__storeI64($l12 + 848, $t1024);
$t1025 = __loadI64($l12 + 2152);
__storeI64($l12 + 856, $t1025);
$t1026 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l12 + 832) & 0xFFFFFFFF);
$l9 = $t1026;
__storeI64($l12 + 1616, 0);
__storeI64($l12 + 1608, 0);
__storeI32($l12 + 1696, $l9);
__storeI32($l12 + 1692, $l4);
__storeI32($l12 + 1688, 0);
__storeI64($l12 + 1664, -4167731427214848790);
__storeI32($l12 + 1708, 393216);
__storeI64($l12 + 1700, 4294967295);
__storeF64($l12 + 1632, $l73);
__storeF64($l12 + 1624, $l67);
__storeI64($l12 + 1680, -4167731427214848790);
__storeI64($l12 + 1672, 0);
$t1027 = __loadI64($l12 + 1720);
__storeI64($l12 + 1640, $t1027);
$t1028 = __loadI64($l12 + 1728);
__storeI64($l12 + 1648, $t1028);
$t1029 = __loadI64($l12 + 1736);
__storeI64($l12 + 1656, $t1029);
do {
$t1030 = ($l26 === 0);
if ($t1030) { break 1; }
F70::run($l24);
} while (false);
do {
$t1031 = ($l25 === 0);
if ($t1031) { break 1; }
$l5 = ($l1 + 2808) & 0xFFFFFFFF;
$t1032 = F254::run(($l12 + 1608) & 0xFFFFFFFF, $l5);
$l6 = $t1032;
$t1033 = __loadI64($l1 + 2816);
$l16 = $t1033;
$t1034 = !__ltu64($l6, $l16);
if ($t1034) { break 3; }
$t1035 = __loadI32($l1 + 2808);
$l9 = $t1035;
do {
$t1036 = __loadI64($l1 + 2824);
$t1037 = ($t1036 !== 0);
if ($t1037) { break 1; }
__storeI64($l12 + 2368, 0);
__storeI64($l12 + 2384, 0);
__storeI64($l12 + 2376, $l16);
__storeI32($l12 + 2368, $l9);
F255::run(($l12 + 2368) & 0xFFFFFFFF, $l16, $l16, 399551995);
$t1038 = __loadI32($l12 + 2368);
$l9 = $t1038;
__storeI32($l5, $l9);
$t1039 = __loadI64($l12 + 2376);
__storeI64($l5 + 8, $t1039);
$t1040 = __loadI64($l12 + 2384);
__storeI64($l5 + 16, $t1040);
} while (false);
$l9 = ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
__storeF64($l9 + 184, $l71);
__storeF64($l9 + 176, $l67);
__storeF64($l9 + 168, $l68);
__storeI64($l9 + 160, 0);
__storeI328($l9 + 152, 1);
} while (false);
do {
$t1041 = ($l3 === 4294967295);
if ($t1041) { break 1; }
F959::run($l1, ($l12 + 1608) & 0xFFFFFFFF, $l3, ($l12 + 2104) & 0xFFFFFFFF);
do {
$t1042 = __loadI64($l12 + 2120);
$t1043 = ($t1042 < 1);
if ($t1043) { break 1; }
F61::run(($l12 + 2104) & 0xFFFFFFFF);
} while (false);
F960::run($l1, $l2, ($l12 + 1608) & 0xFFFFFFFF);
$l9 = ($l12 + 1608) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = ($l12 + 1608) & 0xFFFFFFFF;
$t1044 = __loadI64($l12 + 2120);
$t1045 = ($t1044 < 1);
if ($t1045) { break 1; }
F61::run(($l12 + 2104) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, $l9, 104);
$__bloodpdfEngineG0 = ($l12 + 2400) & 0xFFFFFFFF;
return;
} while (false);
F41::run(199775997, 386);
throw new \RuntimeException('wasm trap: unreachable');
}
}
