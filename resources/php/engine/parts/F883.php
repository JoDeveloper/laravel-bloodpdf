<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F883 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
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
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0.0;
$l71 = 0.0;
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
$l92 = 0.0;
$l93 = 0.0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0.0;
$l99 = 0;
$l100 = 0.0;
$l101 = 0.0;
$l102 = 0.0;
$l103 = 0.0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0;
$l113 = 0;
$l114 = 0;
$l115 = 0;
$l14 = ($__bloodpdfEngineG0 - 5632) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
__fill($__bloodpdfEngineM, ($l14 + 2008) & 0xFFFFFFFF, 0, 232);
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$l16 = $l4;
$t1 = !__ltu64($l16, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l17 = ($t2 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
do {
$t3 = ($l3 === 4294967295);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 3667);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$t6 = __loadI328U($l17 + 3036);
$l15 = (int)(($t6 < 2));
} while (false);
$t7 = __loadI328U((($l17 + 1464) & 0xFFFFFFFF));
$l18 = $t7;
$t8 = __loadI328U($l17 + 3084);
$l19 = $t8;
__storeI328($l1 + 3667, 0);
F142::run(($l14 + 5520) & 0xFFFFFFFF, $l17, $l7);
F143::run(($l14 + 5488) & 0xFFFFFFFF, $l17);
F510::run(($l14 + 5456) & 0xFFFFFFFF, $l17, $l7);
do {
$t9 = ($l3 === 4294967295);
if ($t9) { break 1; }
F884::run(($l14 + 408) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3, $l9);
$t10 = __loadI64($l14 + 424);
__storeI64($l14 + 1032, $t10);
$t11 = __loadI64($l14 + 416);
__storeI64($l14 + 1024, $t11);
$t12 = __loadI64($l14 + 408);
__storeI64($l14 + 1016, $t12);
break 4;
} while (false);
$t13 = __loadI64($l9 + 16);
$l20 = $t13;
__storeI64($l14 + 1032, $l20);
$t14 = __loadI64($l9 + 8);
__storeI64($l14 + 1024, $t14);
$t15 = __loadI64($l9);
__storeI64($l14 + 1016, $t15);
$t16 = ($l20 > 0);
if ($t16) { break 2; }
$t17 = ($l20 === -5764607523034234880);
if ($t17) { break 2; }
break 3;
} while (false);
F48::run(199775997, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l14 + 1016) & 0xFFFFFFFF);
} while (false);
$t18 = __loadI64($l14 + 1032);
__storeI64($l14 + 5448, $t18);
$t19 = __loadI64($l14 + 1024);
__storeI64($l14 + 5440, $t19);
$t20 = __loadI64($l14 + 1016);
__storeI64($l14 + 5432, $t20);
$l21 = 0;
do {
$t21 = $l10 & 255;
if ($t21) { break 1; }
$t22 = __loadI328U((($l17 + 1464) & 0xFFFFFFFF));
$l21 = (int)(($t22 === 0));
} while (false);
$l22 = 0.0;
$l23 = 0.0;
do {
$t23 = __loadI328U($l17 + 3079);
$l24 = $t23;
$t24 = $l24;
if ($t24) { break 1; }
$t25 = __loadF64($l17 + 2912);
$l23 = $t25;
$t26 = __loadF64($l17 + 2904);
$l22 = $t26;
} while (false);
$l9 = ($l17 + 1632) & 0xFFFFFFFF;
$l25 = ($l17 + 1680) & 0xFFFFFFFF;
do {
do {
$t27 = __loadI328U($l17 + 3080);
$t28 = $t27;
if ($t28) { break 1; }
$l26 = 0;
break 2;
} while (false);
$t29 = __loadI328U((($l17 + 1464) & 0xFFFFFFFF));
$l26 = (int)(($t29 !== 0));
} while (false);
$t30 = __loadI328U($l9);
$l27 = $t30;
$t31 = __loadI328U($l25);
$l28 = $t31;
F526::run(($l14 + 5416) & 0xFFFFFFFF, ($l17 + 2696) & 0xFFFFFFFF);
F526::run(($l14 + 5400) & 0xFFFFFFFF, ($l17 + 2728) & 0xFFFFFFFF);
F526::run(($l14 + 5384) & 0xFFFFFFFF, ($l17 + 2744) & 0xFFFFFFFF);
F526::run(($l14 + 5368) & 0xFFFFFFFF, ($l17 + 2712) & 0xFFFFFFFF);
F885::run(($l14 + 392) & 0xFFFFFFFF, $l1, $l3, 1);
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
do {
do {
do {
do {
do {
do {
do {
do {
$t32 = __loadI64($l14 + 392);
$l20 = $t32;
$t33 = (($l20 & 255) !== 1);
if ($t33) { break 1; }
$l20 = __shru64($l20, 32);
$t34 = __loadI64($l1 + 264);
$t35 = !__ltu64($l20, $t34);
if ($t35) { break 2; }
$t36 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l14 + 2240) & 0xFFFFFFFF, ($t36 + (__mul32((($l20 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l14 + 2240) & 0xFFFFFFFF);
do {
do {
$t37 = __loadI64($l14 + 4632);
$l29 = $t37;
$t38 = __loadI64($l14 + 4680);
$l20 = $t38;
$t39 = (((int)((($l29 | $l20) === 0))) === 0);
if ($t39) { break 1; }
$l20 = 0;
$t40 = __loadI64($l14 + 4656);
$t41 = ($t40 === 0);
if ($t41) { break 2; }
} while (false);
$t42 = __loadI32($l14 + 4624);
$t43 = __loadI32($l14 + 4672);
$t44 = __loadI32($l14 + 4648);
$t45 = __loadI64($l14 + 4656);
$l30 = $t45;
$t46 = __loadI32($l1 + 3596);
F886::run($l1, (($l29 === 0)) ? 1298624 : $t42, $l29, (($l20 === 0)) ? 1298624 : $t43, $l20, (($l30 === 0)) ? 1298624 : $t44, $l30, $t46);
} while (false);
F807::run(($l14 + 2240) & 0xFFFFFFFF);
} while (false);
$l31 = ($l17 + 1448) & 0xFFFFFFFF;
F887::run(($l14 + 2008) & 0xFFFFFFFF, $l1, $l3, $l5, $l6);
$t47 = __loadI32($l14 + 2008);
$l32 = $t47;
$l33 = 0;
__storeI64($l14 + 2008, 0);
$t48 = __loadI64($l14 + 2016);
$l34 = $t48;
__storeI64($l14 + 2016, 0);
$t49 = __loadI64($l14 + 2024);
$l35 = $t49;
__storeI64($l14 + 2024, 0);
$t50 = __loadI32($l14 + 2032);
$l36 = $t50;
__storeI64($l14 + 2032, 0);
$t51 = __loadI64($l14 + 2040);
$l37 = $t51;
__storeI64($l14 + 2040, 0);
$t52 = __loadI64($l14 + 2048);
$l38 = $t52;
__storeI64($l14 + 2048, 0);
$t53 = __loadI64($l14 + 2072);
$l39 = $t53;
__storeI64($l14 + 2072, 0);
$t54 = __loadI64($l14 + 2064);
$l40 = $t54;
__storeI64($l14 + 2064, 0);
$t55 = __loadI32($l14 + 2056);
$l41 = $t55;
__storeI64($l14 + 2056, 0);
$t56 = __loadI32($l14 + 2080);
$l42 = $t56;
__storeI64($l14 + 2080, 0);
$t57 = __loadI64($l14 + 2088);
$l43 = $t57;
$t58 = __loadI64($l14 + 2096);
$l44 = $t58;
__storeI64($l14 + 2096, 0);
__storeI64($l14 + 2088, 0);
$t59 = __loadI64($l14 + 2120);
$l45 = $t59;
$t60 = __loadI64($l14 + 2112);
$l46 = $t60;
$t61 = __loadI32($l14 + 2104);
$l47 = $t61;
__storeI64($l14 + 2120, 0);
__storeI64($l14 + 2112, 0);
__storeI64($l14 + 2104, 0);
$t62 = __loadI64($l14 + 2144);
$l48 = $t62;
$t63 = __loadI64($l14 + 2136);
$l49 = $t63;
$t64 = __loadI32($l14 + 2128);
$l50 = $t64;
__storeI64($l14 + 2144, 0);
__storeI64($l14 + 2136, 0);
__storeI64($l14 + 2128, 0);
$t65 = __loadI64($l14 + 2168);
$l51 = $t65;
$t66 = __loadI64($l14 + 2160);
$l52 = $t66;
$t67 = __loadI32($l14 + 2152);
$l53 = $t67;
__storeI64($l14 + 2168, 0);
__storeI64($l14 + 2160, 0);
__storeI64($l14 + 2152, 0);
$t68 = __loadI64($l14 + 2192);
$l54 = $t68;
$t69 = __loadI64($l14 + 2184);
$l55 = $t69;
$t70 = __loadI32($l14 + 2176);
$l56 = $t70;
$t71 = __loadI328U($l14 + 2232);
$l57 = $t71;
__storeI64($l14 + 2192, 0);
__storeI64($l14 + 2184, 0);
__storeI64($l14 + 2176, 0);
$t72 = __loadI64($l14 + 2216);
$l58 = $t72;
$t73 = __loadI64($l14 + 2208);
$l59 = $t73;
$t74 = __loadI32($l14 + 2200);
$l60 = $t74;
__storeI64($l14 + 2216, 0);
__storeI64($l14 + 2208, 0);
__storeI64($l14 + 2200, 0);
do {
$t75 = __loadI64($l14 + 2224);
$l61 = $t75;
$t76 = ($l61 !== 0);
if ($t76) { break 1; }
do {
$t77 = ($l58 === 0);
if ($t77) { break 1; }
F85::run($l60);
} while (false);
do {
$t78 = ($l51 === 0);
if ($t78) { break 1; }
F85::run($l53);
} while (false);
do {
$t79 = ($l48 === 0);
if ($t79) { break 1; }
F85::run($l50);
} while (false);
do {
$t80 = ($l45 === 0);
if ($t80) { break 1; }
F85::run($l47);
} while (false);
do {
$t81 = ($l44 === 0);
if ($t81) { break 1; }
F85::run($l42);
} while (false);
do {
$t82 = ($l39 === 0);
if ($t82) { break 1; }
F85::run($l41);
} while (false);
do {
$t83 = ($l38 === 0);
if ($t83) { break 1; }
F85::run($l36);
} while (false);
do {
do {
$t84 = ($l24 === 0);
if ($t84) { break 1; }
__storeI64($l14 + 2000, 0);
__storeI64($l14 + 1992, 0);
__storeI64($l14 + 1984, 0);
__storeI64($l14 + 1976, 0);
$t85 = __loadF64($l14 + 5416);
$t86 = __loadI328U($l14 + 5428);
$t87 = F888::run($t85, $t86);
$l62 = $t87 * (0.5);
$t88 = __loadF64($l14 + 5368);
$t89 = __loadI328U($l14 + 5380);
$t90 = F888::run($t88, $t89);
$l63 = $t90 * (0.5);
$t91 = __loadF64($l14 + 5400);
$t92 = __loadI328U($l14 + 5412);
$t93 = F888::run($t91, $t92);
$l64 = $t93 * (0.5);
$t94 = __loadF64($l14 + 5384);
$t95 = __loadI328U($l14 + 5396);
$t96 = F888::run($t94, $t95);
$l65 = $t96 * (0.5);
break 2;
} while (false);
$t97 = __loadI64($l14 + 5544);
__storeI64($l14 + 2000, $t97);
$t98 = __loadI64($l14 + 5536);
__storeI64($l14 + 1992, $t98);
$t99 = __loadI64($l14 + 5528);
__storeI64($l14 + 1984, $t99);
$t100 = __loadI64($l14 + 5520);
__storeI64($l14 + 1976, $t100);
$t101 = __loadF64($l14 + 5512);
$l65 = $t101;
$t102 = __loadF64($l14 + 5504);
$l64 = $t102;
$t103 = __loadF64($l14 + 5496);
$l63 = $t103;
$t104 = __loadF64($l14 + 5488);
$l62 = $t104;
} while (false);
$l66 = ($l14 + 904) & 0xFFFFFFFF;
$l36 = ((($l14 + 840) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
__storeF64($l14 + 1968, $l65);
__storeF64($l14 + 1960, $l64);
__storeF64($l14 + 1952, $l63);
__storeF64($l14 + 1944, $l62);
$l67 = 0.0;
$t105 = __loadF64($l14 + 1992);
$l68 = $t105;
$t106 = __loadF64($l14 + 1976);
$l69 = $t106;
$t107 = __loadF64($l14 + 1984);
$l70 = $t107;
$t108 = __loadF64($l14 + 2000);
$l71 = $t108;
$l6 = $l34;
$l9 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l6 === 0);
if ($t109) { break 2; }
$t110 = __loadI32($l9);
F889::run(($l14 + 480) & 0xFFFFFFFF, $l1, $l2, $t110, 0);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t111 = __loadF64($l14 + 480);
$t112 = F152::run($l67, $t111);
$l67 = $t112;
continue 1;
}
} while (false);
$l69 = $l69 + $l68;
$l68 = $l63 + ($l65 + ($l71 + $l70));
do {
do {
$t113 = (($l10 & 255) !== 1);
if ($t113) { break 1; }
$t114 = F152::run(0.0, $l11 - $l68);
$l63 = $t114;
break 2;
} while (false);
F511::run(($l14 + 32) & 0xFFFFFFFF, $l31, $l7);
do {
$t115 = __loadI64($l14 + 32);
$t116 = ($t115 !== 1);
if ($t116) { break 1; }
$t117 = __loadI328U((($l17 + 3037) & 0xFFFFFFFF));
$t118 = __loadI64($l14 + 40);
$t119 = F512::run($t117, \unpack('e', \pack('q', $t118))[1], $l70, $l71, $l63, $l65);
$t120 = F513::run($l17, $t119, $l7, $l70, $l71, $l63, $l65);
$l63 = $t120;
break 2;
} while (false);
$t121 = F513::run($l17, 0.0, $l7, $l70, $l71, $l63, $l65);
$l63 = $t121;
} while (false);
$l65 = $l62 + $l69;
$t122 = F152::run($l68 + $l63, $l67);
$l67 = $t122;
do {
$t123 = $l10 & 255;
if ($t123) { break 1; }
F514::run((int)((($l28 & 255) === 0)), (int)((($l27 & 255) === 0)), $l7, $l67, ($l14 + 5456) & 0xFFFFFFFF);
} while (false);
$l11 = $l64 + $l65;
$l72 = ($l56 + 37) & 0xFFFFFFFF;
$l20 = 0;
$l61 = 0;
$l63 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l72 + (__mul32((($l20 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l5;
$t124 = ($l55 === $l20);
if ($t124) { break 34; }
$l5 = ($l9 + 40) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
$t125 = __loadI328U($l9);
$t126 = $t125;
if ($t126) { continue 1; }
break;
}
$l25 = ($l9 + 4294967259) & 0xFFFFFFFF;
$t127 = __loadI64($l25 + 8);
$l29 = $t127;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = (__ltu64($l29, $l6)) ? $l6 : $l29;
$l9 = (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t128 = ($l29 === $l6);
if ($t128) { continue 3; }
$t129 = ($l30 === $l6);
if ($t129) { break 6; }
$l6 = __add64($l6, 1);
$t130 = __loadI32($l25);
$l18 = $t130;
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 32) & 0xFFFFFFFF;
$l9 = $l19;
$t131 = __loadI328U($l5);
$t132 = $t131;
if ($t132) { continue 1; }
break;
}
do {
do {
$t133 = __loadI32((((($l18 + $l19) & 0xFFFFFFFF) + 4294967236) & 0xFFFFFFFF) + 24);
$l5 = $t133;
$t134 = ($l5 !== 4294967295);
if ($t134) { break 1; }
$l65 = 0.0;
break 2;
} while (false);
$l9 = 0;
do {
$t135 = __loadI64($l1 + 1424);
$t136 = !__ltu64($l5, $t135);
if ($t136) { break 1; }
$t137 = __loadI32($l1 + 1416);
$t138 = __loadI32((($t137 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t138;
} while (false);
$t139 = __loadI64($l1 + 264);
$t140 = !__ltu64($l9, $t139);
if ($t140) { break 7; }
$t141 = __loadI32($l1 + 256);
$l9 = ($t141 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
F511::run(($l14 + 16) & 0xFFFFFFFF, ($l9 + 1472) & 0xFFFFFFFF, $l8);
$l65 = 0.0;
do {
$t142 = __loadI64($l14 + 16);
$t143 = ($t142 !== 1);
if ($t143) { break 1; }
$t144 = __loadI64($l14 + 24);
$t145 = F152::run(0.0, \unpack('e', \pack('q', $t144))[1]);
$l65 = $t145;
} while (false);
F511::run($l14, ($l9 + 1544) & 0xFFFFFFFF, $l8);
$t146 = __loadI64($l14);
$t147 = ($t146 !== 1);
if ($t147) { break 1; }
$t148 = __loadI64($l14 + 8);
$t149 = F152::run($l65, \unpack('e', \pack('q', $t148))[1]);
$l65 = $t149;
} while (false);
$l61 = __add64($l61, 1);
$t150 = ($l61 === 0);
if ($t150) { break 7; }
$l63 = $l63 + $l65;
continue 1;
}
break;
}
} while (false);
$l73 = ((($l14 + 648) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l72 = ($l14 + 944) & 0xFFFFFFFF;
$l74 = (int)(($l19 === 2));
$l75 = (int)(($l18 === 2));
$l18 = 0;
$l30 = 0;
$l19 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = $l33;
$l66 = $l18;
$t151 = ($l30 === $l55);
if ($t151) { break 2; }
$l25 = ($l56 + (__mul32((($l30 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t152 = __loadI64($l25 + 8);
$l20 = $t152;
$l33 = __add64($l29, $l20);
$t153 = __ltu64($l33, $l29);
if ($t153) { break 7; }
$t154 = __loadI328U($l25 + 36);
$l9 = $t154;
do {
do {
$t155 = __loadI328U((($l25 + 24) & 0xFFFFFFFF));
$t156 = ($t155 === 0);
if ($t156) { break 1; }
$t157 = __loadI64($l1 + 264);
$t158 = __loadI32((($l25 + 32) & 0xFFFFFFFF));
$l5 = $t158;
$t159 = !__ltu64($l5, $t157);
if ($t159) { break 10; }
$l18 = 1;
$t160 = __loadI32($l1 + 256);
$l5 = ($t160 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t161 = F890::run($l5);
$t162 = $t161 & 1;
if ($t162) { break 2; }
$t163 = __loadI328U((($l5 + 1488) & 0xFFFFFFFF));
$t164 = $t163;
if ($t164) { break 2; }
$t165 = F255::run(($l5 + 1544) & 0xFFFFFFFF, -1.0);
$t166 = ($t165 > (0.0));
if ($t166) { break 2; }
} while (false);
$l18 = $l66;
} while (false);
$l30 = __add64($l30, 1);
$l19 = (((int)(($l9 === 8))) & ((int)(__ltu64(127, $l20)))) | $l19;
$t167 = __ltu64(255, $l20);
if ($t167) { continue 1; }
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = (__ltu64($l20, $l6)) ? $l6 : $l20;
$l5 = (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l5;
$t168 = ($l20 === $l6);
if ($t168) { continue 3; }
$t169 = ($l29 === $l6);
if ($t169) { break 11; }
$l5 = ($l9 + 32) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t170 = ($l24 === 0);
if ($t170) { continue 1; }
$t171 = __loadI32($l25);
$t172 = __loadI32((($t171 + $l9) & 0xFFFFFFFF));
$l9 = $t172;
$t173 = ($l9 === 4294967295);
if ($t173) { continue 1; }
break;
}
$l5 = 0;
do {
$t174 = __loadI64($l1 + 1424);
$t175 = !__ltu64($l9, $t174);
if ($t175) { break 1; }
$t176 = __loadI32($l1 + 1416);
$t177 = __loadI32((($t176 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t177;
} while (false);
$t178 = __loadI64($l1 + 264);
$t179 = !__ltu64($l5, $t178);
if ($t179) { break 11; }
$t180 = __loadI32($l1 + 256);
$t181 = F890::run(($t180 + (__mul32($l5, 3128))) & 0xFFFFFFFF);
$l18 = $t181 | $l18;
continue 1;
}
break;
}
} while (false);
$t182 = __loadI64($l1 + 264);
$t183 = !__ltu64($l16, $t182);
if ($t183) { break 9; }
$t184 = __loadI32($l1 + 256);
$t185 = __loadI328U((((($t184 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l76 = $t185;
do {
do {
do {
do {
$t186 = ($l24 === 0);
if ($t186) { break 1; }
$t187 = ($l29 === 0);
if ($t187) { break 1; }
$t188 = $l15 & $l19;
if ($t188) { break 1; }
F891::run($l72, $l1, (($l55 === 0)) ? 1298624 : $l56, $l55, (($l49 === 0)) ? 1298624 : $l50, $l49, (($l52 === 0)) ? 1298624 : $l53, $l52, $l17, $l61, $l29, (int)((($l76 & 255) !== 0)));
__storeI328($l14 + 936, 1);
__copy($__bloodpdfEngineM, ($l14 + 1728) & 0xFFFFFFFF, ($l14 + 936) & 0xFFFFFFFF, 80);
break 2;
} while (false);
__storeI328($l14 + 936, 0);
__copy($__bloodpdfEngineM, ($l14 + 1728) & 0xFFFFFFFF, ($l14 + 936) & 0xFFFFFFFF, 80);
$t189 = ($l24 === 0);
if ($t189) { break 2; }
} while (false);
do {
do {
$t190 = __loadI328U($l14 + 1728);
$t191 = ($t190 === 0);
if ($t191) { break 1; }
$l6 = 0;
F20::run(($l14 + 368) & 0xFFFFFFFF, $l29, 0, $l61, 0);
$t192 = __loadI64($l14 + 376);
$l5 = (int)(($t192 !== 0));
$t193 = __loadI64($l14 + 368);
$l30 = $t193;
$l25 = __mul32((($l30 & 0xFFFFFFFF)), 24);
$l67 = 0.0;
$t194 = __loadI32($l14 + 1736);
$l9 = $t194;
$t195 = __loadI64($l14 + 1744);
$l20 = $t195;
$l65 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t196 = ($l61 === $l6);
if ($t196) { break 2; }
$t197 = ($l20 === $l6);
if ($t197) { break 16; }
$t198 = F892::run($l9);
$t199 = F152::run($l65, $t198);
$l65 = $t199;
$t200 = $l5;
if ($t200) { break 17; }
$t201 = !__ltu64((__add64($l30, $l6)), $l20);
if ($t201) { break 18; }
$l6 = __add64($l6, 1);
$t202 = F892::run(($l9 + $l25) & 0xFFFFFFFF);
$t203 = F152::run($l67, $t202);
$l67 = $t203;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l33 = __add64($l61, 1);
$t204 = ($l33 === 0);
if ($t204) { break 17; }
$l9 = $l76 & 255;
$l77 = ($l9) ? 0 : $l61;
$l78 = ($l9) ? $l61 : 0;
$l68 = 0.0;
$t205 = __loadI32($l14 + 1760);
$l9 = $t205;
$t206 = __loadI64($l14 + 1768);
$l79 = $t206;
$l20 = 0;
$l6 = 0;
$l63 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t207 = ($l29 === $l6);
if ($t207) { break 3; }
F20::run(($l14 + 352) & 0xFFFFFFFF, $l6, 0, $l33, 0);
$t208 = __loadI64($l14 + 360);
$t209 = (((int)(($t208 === 0))) === 0);
if ($t209) { break 19; }
$t210 = __loadI64($l14 + 352);
$l80 = $t210;
$l30 = __add64($l80, $l78);
$t211 = __ltu64($l30, $l80);
if ($t211) { break 20; }
$t212 = !__ltu64($l30, $l79);
if ($t212) { break 21; }
$t213 = F892::run(($l9 + (__mul32((($l30 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t214 = F152::run($l63, $t213);
$l63 = $t214;
$l30 = __add64($l20, $l77);
$t215 = __ltu64($l30, $l20);
if ($t215) { break 22; }
$t216 = !__ltu64($l30, $l79);
if ($t216) { break 23; }
$l6 = __add64($l6, 1);
$l20 = __add64($l20, $l33);
$t217 = F892::run(($l9 + (__mul32((($l30 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t218 = F152::run($l68, $t217);
$l68 = $t218;
continue 1;
}
} while (false);
$l81 = ($l56 + 8) & 0xFFFFFFFF;
$l18 = 0;
$l30 = 0;
$t219 = __loadF64($l14 + 5416);
$t220 = __loadI328U($l14 + 5428);
$t221 = F888::run($t219, $t220);
$l65 = $t221;
$t222 = __loadF64($l14 + 5400);
$t223 = __loadI328U($l14 + 5412);
$t224 = F888::run($t222, $t223);
$l67 = $t224;
$t225 = __loadF64($l14 + 5384);
$t226 = __loadI328U($l14 + 5396);
$t227 = F888::run($t225, $t226);
$l63 = $t227;
$t228 = __loadF64($l14 + 5368);
$t229 = __loadI328U($l14 + 5380);
$t230 = F888::run($t228, $t229);
$l68 = $t230;
$l25 = 1;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l81 + (__mul32((($l30 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l5;
$l33 = $l30;
$t231 = ($l55 === $l33);
if ($t231) { break 2; }
$l5 = ($l9 + 40) & 0xFFFFFFFF;
$l30 = __add64($l33, 1);
$t232 = __loadI64($l9);
$l20 = $t232;
$t233 = ($l20 === 0);
if ($t233) { continue 1; }
break;
}
$l72 = ($l9 + 4294967288) & 0xFFFFFFFF;
do {
$t234 = $l18 & 1;
if ($t234) { break 1; }
$t235 = __loadI32($l72);
$l25 = $t235;
$t236 = __loadI64($l25 + 8);
$l29 = $t236;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l79 = (__ltu64($l29, $l6)) ? $l6 : $l29;
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t237 = ($l29 === $l6);
if ($t237) { break 3; }
$t238 = ($l79 === $l6);
if ($t238) { break 27; }
$l6 = __add64($l6, 1);
$t239 = __loadI32($l25);
$l18 = $t239;
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l19;
$t240 = __loadI328U($l5);
$t241 = $t240;
if ($t241) { continue 1; }
break;
}
$l9 = 0;
do {
$t242 = __loadI64($l1 + 1424);
$t243 = __loadI32((((($l18 + $l19) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF));
$l5 = $t243;
$t244 = !__ltu64($l5, $t242);
if ($t244) { break 1; }
$t245 = __loadI32($l1 + 1416);
$t246 = __loadI32((($t245 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t246;
} while (false);
$t247 = __loadI64($l1 + 264);
$t248 = !__ltu64($l9, $t247);
if ($t248) { break 27; }
$t249 = __loadI32($l1 + 256);
$l9 = ($t249 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t250 = __loadF64((($l9 + 2696) & 0xFFFFFFFF));
$t251 = __loadI328U((($l9 + 2708) & 0xFFFFFFFF));
$t252 = F888::run($t250, $t251);
$t253 = F152::run($l65, $t252);
$l65 = $t253;
continue 1;
}
} while (false);
$l80 = (__ltu64($l20, 128)) ? $l20 : 128;
$t254 = __loadI32($l72);
$l72 = $t254;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t255 = ($l6 !== $l80);
if ($t255) { break 1; }
$l18 = 1;
$l25 = 0;
$l6 = $l33;
continue 4;
} while (false);
$l79 = __add64($l6, 1);
$l25 = ($l72 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t256 = __loadI64((($l25 + 8) & 0xFFFFFFFF));
$l20 = $t256;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = (__ltu64($l20, $l6)) ? $l6 : $l20;
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t257 = ($l20 !== $l6);
if ($t257) { break 1; }
$l6 = $l79;
continue 4;
} while (false);
$t258 = ($l29 === $l6);
if ($t258) { break 29; }
$l6 = __add64($l6, 1);
$t259 = __loadI32($l25);
$l18 = $t259;
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l19;
$t260 = __loadI328U($l5);
$t261 = $t260 & 1;
if ($t261) { continue 1; }
break;
}
$l9 = 0;
do {
$t262 = __loadI64($l1 + 1424);
$l5 = ((($l18 + $l19) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF;
$t263 = __loadI32($l5);
$l18 = $t263;
$t264 = !__ltu64($l18, $t262);
if ($t264) { break 1; }
$t265 = __loadI32($l1 + 1416);
$t266 = __loadI32((($t265 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t266;
} while (false);
$t267 = __loadI64($l1 + 264);
$t268 = !__ltu64($l9, $t267);
if ($t268) { break 29; }
$t269 = __loadI6416U($l5 + 20);
$l29 = $t269;
$t270 = __loadI32($l1 + 256);
$l18 = ($t270 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
do {
$t271 = __loadI32($l5 + 4);
$l9 = $t271;
$t272 = $l9;
if ($t272) { break 1; }
$t273 = __loadF64($l18 + 2744);
$t274 = __loadI328U((($l18 + 2756) & 0xFFFFFFFF));
$t275 = F888::run($t273, $t274);
$t276 = F152::run($l63, $t275);
$l63 = $t276;
} while (false);
$t277 = __ltu64((__add64($l29, $l9)), $l61);
if ($t277) { continue 1; }
$t278 = __loadF64($l18 + 2712);
$t279 = __loadI328U((($l18 + 2724) & 0xFFFFFFFF));
$t280 = F888::run($t278, $t279);
$t281 = F152::run($l68, $t280);
$l68 = $t281;
continue 1;
}
break;
}
} while (false);
break;
}
$t282 = $l25 & 1;
if ($t282) { break 1; }
$t283 = !__ltu64($l6, $l55);
if ($t283) { break 27; }
$l9 = ($l56 + (__mul32((($l6 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t284 = __loadI64($l9 + 8);
$l6 = $t284;
$l20 = __add64($l6, -1);
$t285 = __ltu64($l6, $l20);
if ($t285) { break 26; }
$t286 = __loadI32($l9);
$l19 = ($t286 + (((($l20 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t287 = __loadI64((($l19 + 8) & 0xFFFFFFFF));
$l20 = $t287;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = (__ltu64($l20, $l6)) ? $l6 : $l20;
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t288 = ($l20 === $l6);
if ($t288) { break 3; }
$t289 = ($l29 === $l6);
if ($t289) { break 30; }
$l6 = __add64($l6, 1);
$t290 = __loadI32($l19);
$l25 = $t290;
$l5 = ($l25 + $l9) & 0xFFFFFFFF;
$l18 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l18;
$t291 = __loadI328U($l5);
$t292 = $t291;
if ($t292) { continue 1; }
break;
}
$l9 = 0;
do {
$t293 = __loadI64($l1 + 1424);
$t294 = __loadI32((((($l25 + $l18) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF));
$l5 = $t294;
$t295 = !__ltu64($l5, $t293);
if ($t295) { break 1; }
$t296 = __loadI32($l1 + 1416);
$t297 = __loadI32((($t296 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t297;
} while (false);
$t298 = __loadI64($l1 + 264);
$t299 = !__ltu64($l9, $t298);
if ($t299) { break 30; }
$t300 = __loadI32($l1 + 256);
$l9 = ($t300 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t301 = __loadF64((($l9 + 2728) & 0xFFFFFFFF));
$t302 = __loadI328U((($l9 + 2740) & 0xFFFFFFFF));
$t303 = F888::run($t301, $t302);
$t304 = F152::run($l67, $t303);
$l67 = $t304;
continue 1;
}
} while (false);
$l70 = $l65 * (0.5);
$l71 = $l67 * (0.5);
$l62 = $l63 * (0.5);
$l64 = $l68 * (0.5);
$l65 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l63 = 0.0;
break 2;
} while (false);
$t305 = __loadF64($l14 + 5544);
$l63 = $t305;
$t306 = __loadF64($l14 + 5536);
$l68 = $t306;
$t307 = __loadF64($l14 + 5528);
$l67 = $t307;
$t308 = __loadF64($l14 + 5520);
$l65 = $t308;
$l70 = 0.0;
$l71 = 0.0;
$l62 = 0.0;
$l64 = 0.0;
} while (false);
__storeF64($l14 + 1696, $l65);
__storeF64($l14 + 1704, $l67);
__storeF64($l14 + 1712, $l68);
__storeF64($l14 + 1720, $l63);
$t309 = __loadF64($l14 + 5504);
$l69 = $t309;
$t310 = __loadF64($l14 + 5488);
$l82 = $t310;
$t311 = __loadF64($l14 + 5496);
$l83 = ($l24) ? $l64 : $t311;
$t312 = __loadF64($l14 + 5512);
$l84 = ($l24) ? $l62 : $t312;
$l85 = $l83 + ($l84 + ($l63 + $l67));
do {
$t313 = (($l10 & 255) === 1);
if ($t313) { break 1; }
F511::run(($l14 + 336) & 0xFFFFFFFF, $l31, $l7);
do {
$t314 = __loadI64($l14 + 336);
$t315 = ($t314 !== 1);
if ($t315) { break 1; }
$t316 = __loadI328U((($l17 + 3037) & 0xFFFFFFFF));
$t317 = __loadI64($l14 + 344);
$t318 = F512::run($t316, \unpack('e', \pack('q', $t317))[1], $l67, $l63, $l83, $l84);
$t319 = F513::run($l17, $t318, $l7, $l67, $l63, $l83, $l84);
$l11 = $l85 + $t319;
break 2;
} while (false);
$t320 = __loadF64($l14 + 5480);
$t321 = __loadF64($l14 + 5464);
$t322 = F152::run(0.0, ($l7 - (($l28 & 255) ? $t320 : (0.0))) - (($l27 & 255) ? $t321 : (0.0)));
$l11 = $t322;
} while (false);
$l31 = 0;
do {
$t323 = $l21;
if ($t323) { break 1; }
$l86 = 0.0;
$l62 = 0.0;
break 30;
} while (false);
F511::run(($l14 + 320) & 0xFFFFFFFF, ($l17 + 1496) & 0xFFFFFFFF, $l7);
$l86 = 0.0;
$l62 = 0.0;
$t324 = __loadI64($l14 + 320);
$t325 = ($t324 === 1);
if ($t325) { break 27; }
break 28;
} while (false);
F48::run(199775997, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 389);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 433);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 613);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 638);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 676);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 695);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 718);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 785);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 799);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 794);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 804);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 831);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 830);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 826);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 843);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 839);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 920);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 944);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 975);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 994);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 1042);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1037);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1055);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1079);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l6 = __add64($l61, 1);
$t326 = (((int)(($l6 === 0))) === 0);
if ($t326) { break 1; }
F45::run(199775997, 1237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t327 = __loadI328U((($l17 + 3037) & 0xFFFFFFFF));
$t328 = __loadI64($l14 + 328);
$t329 = F512::run($t327, \unpack('e', \pack('q', $t328))[1], $l67, $l63, $l83, $l84);
$t330 = F152::run(0.0, $t329 - ($l22 * (__u64tof($l6))));
$l62 = $t330;
} while (false);
F511::run(($l14 + 304) & 0xFFFFFFFF, ($l17 + 1520) & 0xFFFFFFFF, $l7);
$t331 = __loadI64($l14 + 304);
$t332 = ($t331 !== 1);
if ($t332) { break 1; }
$l6 = __add64($l61, 1);
$t333 = ($l6 === 0);
if ($t333) { break 2; }
$l31 = 1;
$t334 = __loadI328U((($l17 + 3037) & 0xFFFFFFFF));
$t335 = __loadI64($l14 + 312);
$t336 = F512::run($t334, \unpack('e', \pack('q', $t335))[1], $l67, $l63, $l83, $l84);
$t337 = F152::run(0.0, $t336 - ($l22 * (__u64tof($l6))));
$t338 = F152::run($l62, $t337);
$l86 = $t338;
} while (false);
$t339 = F152::run(0.0, $l11 - $l85);
$l87 = $t339;
do {
$l6 = __add64($l61, 1);
$t340 = ($l6 === 0);
if ($t340) { break 1; }
$l9 = $l57 | $l66;
$l88 = ($l24) ? $l71 : $l69;
$l89 = ($l24) ? $l70 : $l82;
$l67 = $l89 + ($l65 + $l68);
$t341 = F152::run(10.0, $l87 - ($l22 * (__u64tof($l6))));
$l90 = $t341;
do {
$t342 = ($l31 === 0);
if ($t342) { break 1; }
$t343 = F157::run($l90, $l86);
$l90 = $t343;
} while (false);
$l91 = $l24 & $l9;
$l92 = $l88 + $l67;
$l63 = 0.0;
$l6 = $l34;
$l9 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t344 = ($l6 === 0);
if ($t344) { break 2; }
$t345 = __loadI32($l9);
F889::run(($l14 + 480) & 0xFFFFFFFF, $l1, $l2, $t345, 0);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t346 = __loadF64($l14 + 480);
$t347 = F152::run($l63, $t346);
$l63 = $t347;
continue 1;
}
} while (false);
$t348 = F152::run(0.0, ($l63 - $l85) - ($l22 * (__u64tof((__add64($l61, 1))))));
$t349 = F152::run($l62, $t348);
$l93 = $t349;
$t350 = F295::run($l61, 16, 399551995);
$l19 = ($t350 & 0xFFFFFFFF);
$l25 = 0;
do {
$l9 = ((($l61 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l5 = (int)(($l9 === 0));
$t351 = $l5;
if ($t351) { break 1; }
__fill($__bloodpdfEngineM, $l19, 0, $l9);
} while (false);
__storeI64($l14 + 1688, $l61);
__storeI64($l14 + 1680, $l61);
__storeI32($l14 + 1676, 0);
__storeI32($l14 + 1672, $l19);
$t352 = F295::run($l61, 16, 399551995);
$l72 = ($t352 & 0xFFFFFFFF);
do {
$t353 = $l5;
if ($t353) { break 1; }
__fill($__bloodpdfEngineM, $l72, 0, $l9);
} while (false);
$t354 = F270::run($l61, 8, 399551995);
$l6 = $t354;
__storeI64($l14 + 1640, $l61);
__storeI64($l14 + 1632, $l61);
__storeI32($l14 + 1628, 0);
$l66 = ($l6 & 0xFFFFFFFF);
__storeI32($l14 + 1624, $l66);
$t355 = F270::run($l61, 8, 399551995);
$l6 = $t355;
__storeI64($l14 + 1616, $l61);
__storeI64($l14 + 1608, $l61);
__storeI32($l14 + 1604, 0);
$l17 = ($l6 & 0xFFFFFFFF);
__storeI32($l14 + 1600, $l17);
$t356 = F270::run($l61, 8, 399551995);
$l94 = $t356;
__storeI64($l14 + 1592, $l61);
__storeI64($l14 + 1584, $l61);
__storeI32($l14 + 1580, 0);
$l81 = ($l94 & 0xFFFFFFFF);
__storeI32($l14 + 1576, $l81);
$l20 = (__ltu64($l37, $l61)) ? $l37 : $l61;
$l6 = 0;
$l9 = 0;
$l5 = 0;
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
$t357 = ($l20 === $l6);
if ($t357) { break 1; }
$l18 = ($l36 + $l9) & 0xFFFFFFFF;
$t358 = __loadI328U((($l18 + 16) & 0xFFFFFFFF));
$t359 = ($t358 === 2);
if ($t359) { break 2; }
break 14;
} while (false);
__storeI64($l14 + 1664, $l61);
__storeI64($l14 + 1656, $l61);
__storeI32($l14 + 1648, $l72);
__storeI32($l14 + 1652, 0);
__storeI64($l14 + 1688, $l61);
__storeI64($l14 + 1680, $l61);
__storeI32($l14 + 1672, $l19);
__storeI32($l14 + 1676, 0);
do {
$t360 = ($l39 === 0);
if ($t360) { break 1; }
F85::run($l41);
} while (false);
do {
$t361 = ($l38 === 0);
if ($t361) { break 1; }
F85::run($l36);
} while (false);
$l95 = (int)(($l55 === 0));
$l96 = (($l59 === 0)) ? 1298624 : $l60;
$t362 = __loadF64($l14 + 5384);
$t363 = __loadI328U($l14 + 5396);
$t364 = F888::run($t362, $t363);
$t365 = __loadF64($l14 + 5368);
$t366 = __loadI328U($l14 + 5380);
$t367 = F888::run($t365, $t366);
F893::run($l1, $l2, ($l95) ? 1298624 : $l56, $l55, $l96, $l59, $l90, $l22, $l24, $l26, $t364, $t367, ($l14 + 1728) & 0xFFFFFFFF, 0, ($l14 + 1672) & 0xFFFFFFFF, ($l14 + 1648) & 0xFFFFFFFF, ($l14 + 1624) & 0xFFFFFFFF, ($l14 + 1600) & 0xFFFFFFFF, ($l14 + 1576) & 0xFFFFFFFF);
$t368 = __loadI32($l14 + 1672);
$l18 = $t368;
$t369 = __loadI64($l14 + 1680);
$l29 = $t369;
$t370 = ($l26 === 0);
if ($t370) { break 4; }
$l5 = ($l18 + 4294967280) & 0xFFFFFFFF;
$l67 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t371 = ($l61 === $l6);
if ($t371) { break 4; }
$t372 = ($l29 === $l6);
if ($t372) { break 7; }
$l6 = __add64($l6, 1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$t373 = __loadI328U($l9);
$t374 = ($t373 !== 1);
if ($t374) { continue 1; }
break;
}
$t375 = __loadF64($l9 + 8);
$l67 = $l67 + $t375;
continue 1;
}
} while (false);
$t376 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$l67 = $t376;
$t377 = (((int)(($l67 > (0.0)))) === 0);
if ($t377) { break 12; }
$t378 = !__ltu64($l6, $l61);
if ($t378) { break 2; }
$l18 = ($l19 + $l25) & 0xFFFFFFFF;
__storeI64($l18, 1);
__storeF64((($l18 + 8) & 0xFFFFFFFF), $l67);
break 13;
} while (false);
$t379 = (((int)(($l67 > (100.0)))) === 0);
if ($t379) { break 6; }
$t380 = __loadI64($l14 + 1688);
$l30 = $t380;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (__ltu64($l6, $l29)) ? $l29 : $l6;
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ((($l18 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t381 = ($l61 === $l6);
if ($t381) { break 8; }
$t382 = ($l20 === $l6);
if ($t382) { break 6; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$t383 = __loadI328U($l5);
$t384 = ($t383 !== 1);
if ($t384) { continue 1; }
break;
}
$t385 = __loadF64($l5 + 8);
$l65 = __fdiv(($t385 * (100.0)), $l67);
do {
$t386 = (((int)(($l30 === 0))) === 0);
if ($t386) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l29);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l18);
F894::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
__storeI32($l14 + 1676, 0);
$t387 = __loadI64($l14 + 5624);
$l30 = $t387;
__storeI64($l14 + 1688, $l30);
$t388 = __loadI64($l14 + 5616);
$l29 = $t388;
__storeI64($l14 + 1680, $l29);
$t389 = __loadI32($l14 + 5608);
$l18 = $t389;
__storeI32($l14 + 1672, $l18);
} while (false);
$l9 = ($l18 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l9 + 8, $l65);
__storeI64($l9, 1);
continue 1;
}
} while (false);
F48::run(199775997, 1377);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t390 = __loadI32($l14 + 1676);
$l25 = $t390;
$t391 = __loadI64($l14 + 1688);
$l30 = $t391;
$l6 = 0;
$l67 = 0.0;
break 3;
} while (false);
F48::run(199775997, 1481);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1499);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (__ltu64($l6, $l29)) ? $l29 : $l6;
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = ((($l18 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t392 = ($l61 === $l6);
if ($t392) { break 2; }
$t393 = ($l20 === $l6);
if ($t393) { break 5; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$t394 = __loadI328U($l9);
$t395 = ($t394 !== 1);
if ($t395) { continue 1; }
break;
}
$t396 = __loadF64($l9 + 8);
$t397 = F152::run(0.0, (100.0) - $l67);
$t398 = F375::run($t396, 0.0, $t397);
$l65 = $t398;
do {
$t399 = (((int)(($l30 === 0))) === 0);
if ($t399) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l29);
$l25 = 0;
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l18);
F894::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
$t400 = __loadI64($l14 + 5624);
$l30 = $t400;
$t401 = __loadI64($l14 + 5616);
$l29 = $t401;
$t402 = __loadI32($l14 + 5608);
$l18 = $t402;
} while (false);
$l9 = ($l18 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l9 + 8, $l65);
__storeI64($l9, 1);
$l67 = $l67 + $l65;
continue 2;
} while (false);
break;
}
__storeI64($l14 + 1688, $l30);
__storeI32($l14 + 1672, $l18);
__storeI64($l14 + 1680, $l29);
__storeI32($l14 + 1676, $l25);
} while (false);
$t403 = F270::run($l61, 8, 399551995);
$l97 = $t403;
$l72 = ($l97 & 0xFFFFFFFF);
do {
$t404 = ($l26 === 0);
if ($t404) { break 1; }
do {
$t405 = __loadI64($l14 + 1616);
$t406 = ($t405 === 0);
if ($t406) { break 1; }
$t407 = __loadI6432U($l14 + 1600);
F85::run($t407);
} while (false);
$l30 = 0;
$t408 = __loadI64($l14 + 1640);
$t409 = ($t408 === 0);
if ($t409) { break 3; }
$t410 = __loadI6432U($l14 + 1624);
F85::run($t410);
break 3;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t411 = ($l21 === 0);
if ($t411) { break 1; }
$l78 = 0;
$t412 = __loadI32($l14 + 1648);
$l36 = $t412;
$t413 = __loadI64($l14 + 1656);
$l30 = $t413;
$t414 = __loadI32($l14 + 1600);
$l17 = $t414;
$t415 = __loadI64($l14 + 1608);
$l33 = $t415;
$t416 = __loadI32($l14 + 1624);
$l19 = $t416;
$t417 = __loadI64($l14 + 1632);
$l20 = $t417;
$l70 = 0.0;
$l64 = 0.0;
$l62 = 0.0;
$l68 = 0.0;
$l11 = 0.0;
break 2;
} while (false);
F85::run($l94 & 4294967295);
$t418 = __loadI32($l14 + 1648);
$l36 = $t418;
$t419 = __loadI64($l14 + 1656);
$l30 = $t419;
$t420 = __loadI32($l14 + 1600);
$l17 = $t420;
$t421 = __loadI64($l14 + 1608);
$l33 = $t421;
$t422 = __loadI32($l14 + 1624);
$l19 = $t422;
$t423 = __loadI64($l14 + 1632);
$l20 = $t423;
$l98 = $l90;
break 2;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = (__ltu64($l29, $l78)) ? $l78 : $l29;
$l80 = (__ltu64($l33, $l78)) ? $l78 : $l33;
$l79 = (__ltu64($l20, $l78)) ? $l78 : $l20;
$l66 = ($l78 & 0xFFFFFFFF);
$l9 = ($l66 << (3 & 31)) & 0xFFFFFFFF;
$l5 = ($l66 << (4 & 31)) & 0xFFFFFFFF;
$l6 = $l78;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t424 = ($l61 === $l6);
if ($t424) { break 2; }
$t425 = ($l79 === $l6);
if ($t425) { break 9; }
$t426 = ($l80 === $l6);
if ($t426) { break 8; }
$l25 = ($l17 + $l9) & 0xFFFFFFFF;
$t427 = __loadF64((($l19 + $l9) & 0xFFFFFFFF));
$l65 = $t427;
$t428 = __loadF64($l25);
$t429 = F152::run($l65, $t428);
$l67 = $t429;
__storeF64($l25, $l67);
$t430 = ($l40 === $l6);
if ($t430) { break 7; }
do {
$l25 = ($l18 + $l5) & 0xFFFFFFFF;
$t431 = __loadI328U($l25);
$t432 = $t431;
if ($t432) { break 1; }
$t433 = !__ltu64($l6, $l30);
if ($t433) { break 7; }
do {
$l25 = ($l36 + $l5) & 0xFFFFFFFF;
$t434 = __loadI328U($l25);
$t435 = ($t434 !== 1);
if ($t435) { break 1; }
$t436 = __loadF64((($l25 + 8) & 0xFFFFFFFF));
$t437 = F152::run($l65, $t436);
$l67 = $t437;
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l66 = ($l66 + 1) & 0xFFFFFFFF;
$l62 = $l62 + $l67;
$l68 = $l68 + $l67;
$l11 = $l11 + $l65;
continue 2;
} while (false);
break;
}
$l78 = __add64($l6, 1);
$l68 = $l68 + $l67;
$l11 = $l11 + $l65;
$t438 = __loadF64((($l25 + 8) & 0xFFFFFFFF));
$l65 = $t438;
$l64 = $l64 + $l65;
$t439 = (((int)(($l67 > (0.0)))) === 0);
if ($t439) { continue 2; }
$t440 = (((int)(($l65 > (0.001)))) === 0);
if ($t440) { continue 2; }
$t441 = !__ltu64($l6, $l61);
if ($t441) { break 4; }
$t442 = __loadF64((($l81 + (($l66 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t443 = F152::run(0.0, $l67 - $t442);
$t444 = F152::run($l70, (__fdiv((100.0), $l65)) * $t443);
$l70 = $t444;
continue 2;
} while (false);
break;
}
F85::run($l94 & 4294967295);
do {
$t445 = (((int)(($l64 > (0.001)))) === 0);
if ($t445) { break 1; }
$l67 = 0.0;
$t446 = F157::run($l64, 100.0);
$l65 = $t446;
do {
$t447 = (((int)(($l62 > (0.001)))) === 0);
if ($t447) { break 1; }
$l67 = $l90;
$t448 = ($l65 >= (99.999));
if ($t448) { break 1; }
$l67 = $l62 * (__fdiv((100.0), ((100.0) - $l65)));
} while (false);
$t449 = F152::run($l67, $l70);
$t450 = F152::run($l68, $t449);
$l68 = $t450;
} while (false);
$t451 = F152::run($l11, $l68);
$t452 = F375::run($l90, $l11, $t451);
$t453 = F152::run($l93, $t452);
$l98 = $t453;
} while (false);
$t454 = F270::run($l61, 8, 399551995);
$l78 = $t454;
$l66 = ($l78 & 0xFFFFFFFF);
$t455 = F270::run($l61, 8, 399551995);
$l77 = $t455;
$l99 = ($l77 & 0xFFFFFFFF);
$l82 = 0.0;
$l40 = 0;
$l5 = 0;
$l9 = 0;
$l6 = 0;
$l80 = 0;
$l79 = 0;
$l100 = 0.0;
$l101 = 0.0;
$l102 = 0.0;
$l103 = 0.0;
$l69 = 0.0;
$l11 = 0.0;
$l64 = 0.0;
$l62 = 0.0;
$l68 = 0.0;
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
$t456 = ($l61 === $l6);
if ($t456) { break 1; }
$t457 = ($l20 === $l6);
if ($t457) { break 4; }
$t458 = ($l33 === $l6);
if ($t458) { break 3; }
$l25 = ($l17 + $l9) & 0xFFFFFFFF;
$t459 = __loadF64((($l19 + $l9) & 0xFFFFFFFF));
$l65 = $t459;
$t460 = __loadF64($l25);
$t461 = F152::run($l65, $t460);
$l67 = $t461;
__storeF64($l25, $l67);
$t462 = ($l29 === $l6);
if ($t462) { break 2; }
do {
$l25 = ($l18 + $l5) & 0xFFFFFFFF;
$t463 = __loadI328U($l25);
$t464 = ($t463 !== 1);
if ($t464) { break 1; }
$t465 = __loadF64((($l25 + 8) & 0xFFFFFFFF));
$t466 = F152::run($l65, $l98 * (__fdiv($t465, (100.0))));
$l67 = $t466;
__storeF64((($l66 + $l9) & 0xFFFFFFFF), $l67);
$l79 = __add64($l79, 1);
$l82 = $l82 + $l67;
$l69 = $l69 + ($l67 - $l65);
$l70 = $l67;
$l71 = $l67;
break 9;
} while (false);
do {
$t467 = __ltu64($l6, $l30);
if ($t467) { break 1; }
F48::run(199775997, 2060);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l25 = ($l36 + $l5) & 0xFFFFFFFF;
$t468 = __loadI328U($l25);
$t469 = ($t468 === 1);
if ($t469) { break 6; }
$l101 = $l101 + $l67;
$l40 = __add64($l40, 1);
$l102 = $l102 + ($l67 - $l65);
$l70 = $l65;
break 7;
} while (false);
do {
do {
$t470 = $l21;
if ($t470) { break 1; }
$t471 = F152::run($l68, $l93);
$t472 = F152::run($l90, $t471);
$l67 = $t472;
break 2;
} while (false);
$t473 = F152::run($l68, $l11);
$t474 = F375::run($l98, $l68, $t473);
$l67 = $t474;
do {
$t475 = ($l31 === 0);
if ($t475) { break 1; }
$t476 = F152::run($l68, $l86);
$t477 = F157::run($l67, $t476);
$l67 = $t477;
} while (false);
$t478 = F152::run($l68, $l93);
$t479 = F152::run($t478, $l67);
$l67 = $t479;
} while (false);
do {
$t480 = (((int)(($l67 <= ($l68 + (0.001))))) === 0);
if ($t480) { break 1; }
F85::run($l77 & 4294967295);
F85::run($l78 & 4294967295);
do {
$t481 = __loadI64($l14 + 1616);
$t482 = ($t481 === 0);
if ($t482) { break 1; }
F85::run($l17);
} while (false);
do {
$t483 = __loadI64($l14 + 1664);
$t484 = ($t483 === 0);
if ($t484) { break 1; }
F85::run($l36);
} while (false);
$t485 = __loadI64($l14 + 1688);
$t486 = ($t485 === 0);
if ($t486) { break 5; }
F85::run($l18);
break 5;
} while (false);
$l5 = 0;
do {
do {
$l41 = (int)(($l67 <= ($l62 + (0.001))));
$t487 = ($l41 === 0);
if ($t487) { break 1; }
$l104 = 1;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l9 = 0;
break 2;
} while (false);
do {
$t488 = (((int)(($l67 <= ($l64 + (0.001))))) === 0);
if ($t488) { break 1; }
$l106 = 1;
$l105 = 0;
$l69 = $l103;
$l107 = 0;
$l108 = 0;
$l104 = 1;
$l9 = 1;
$l68 = $l62;
$l79 = $l80;
break 2;
} while (false);
$l108 = 1;
do {
$t489 = (((int)(($l67 <= ($l11 + (0.001))))) === 0);
if ($t489) { break 1; }
$l9 = 2;
$l105 = 0;
$l69 = $l102;
$l106 = 0;
$l107 = 0;
$l104 = 1;
$l68 = $l64;
$l79 = $l40;
break 2;
} while (false);
$l106 = 0;
do {
$t490 = ($l40 === 0);
if ($t490) { break 1; }
$l9 = 3;
$l105 = 0;
$l69 = $l101;
$l107 = 0;
$l104 = 0;
$l68 = $l11;
$l79 = $l40;
break 2;
} while (false);
do {
$t491 = ($l80 === 0);
if ($t491) { break 1; }
$l9 = 4;
$l107 = 1;
$l105 = 0;
$l69 = $l100;
$l108 = 1;
$l104 = 0;
$l68 = $l11;
$l79 = $l80;
break 2;
} while (false);
$l9 = 5;
$l105 = 1;
$l69 = $l82;
$l107 = 0;
$l108 = 1;
$l104 = 0;
$l68 = $l11;
} while (false);
$l62 = $l67 - $l68;
$l11 = (($l79 === 0)) ? (0.0) : (__fdiv($l62, (__u64tof($l79))));
$l6 = 0;
$l109 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l110 = (int)((($l9 & 6) !== 2));
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t492 = ($l61 === $l6);
if ($t492) { break 1; }
$t493 = ($l29 !== $l6);
if ($t493) { break 2; }
F48::run(199775997, 2305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l77 & 4294967295);
F85::run($l78 & 4294967295);
do {
$t494 = __loadI64($l14 + 1616);
$t495 = ($t494 === 0);
if ($t495) { break 1; }
$t496 = __loadI6432U($l14 + 1600);
F85::run($t496);
} while (false);
do {
$t497 = __loadI64($l14 + 1640);
$t498 = ($t497 === 0);
if ($t498) { break 1; }
$t499 = __loadI6432U($l14 + 1624);
F85::run($t499);
} while (false);
do {
$t500 = __loadI64($l14 + 1664);
$t501 = ($t500 === 0);
if ($t501) { break 1; }
F85::run($l36);
} while (false);
$t502 = __loadI64($l14 + 1688);
$t503 = (((int)(($t502 === 0))) === 0);
if ($t503) { break 19; }
break 20;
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
$t504 = __loadI328U((($l18 + $l5) & 0xFFFFFFFF));
$l25 = $t504;
$t505 = $l25;
if ($t505) { break 1; }
$t506 = __ltu64($l6, $l30);
if ($t506) { break 2; }
F48::run(199775997, 2313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t507 = $l41;
if ($t507) { break 3; }
$l31 = 0;
$l81 = 1;
break 2;
} while (false);
$t508 = __loadI328U((($l36 + $l5) & 0xFFFFFFFF));
$l81 = $t508;
$t509 = $l106 & $l81;
if ($t509) { break 9; }
do {
$t510 = ($l110 === 0);
if ($t510) { break 1; }
$l31 = $l81;
break 2;
} while (false);
$l31 = $l81;
$t511 = ($l81 === 0);
if ($t511) { break 3; }
} while (false);
$t512 = $l105 & $l25;
if ($t512) { break 3; }
$t513 = $l107 & $l31;
if ($t513) { break 3; }
do {
$t514 = $l41;
if ($t514) { break 1; }
$t515 = $l25;
if ($t515) { break 6; }
} while (false);
$t516 = (($l108 & $l31) === 0);
if ($t516) { break 6; }
$t517 = __loadF64((($l99 + $l9) & 0xFFFFFFFF));
$l67 = $t517;
break 15;
} while (false);
$t518 = $l104;
if ($t518) { break 7; }
$t519 = __loadF64((($l66 + $l9) & 0xFFFFFFFF));
$l65 = $t519;
break 10;
} while (false);
$t520 = ($l104 === 0);
if ($t520) { break 2; }
break 6;
} while (false);
$t521 = $l104;
if ($t521) { break 5; }
$t522 = ($l81 === 0);
if ($t522) { break 1; }
$l25 = ($l25) ? $l66 : $l99;
break 7;
} while (false);
$t523 = !__ltu64($l6, $l33);
if ($t523) { break 3; }
$l25 = ($l14 + 1600) & 0xFFFFFFFF;
break 5;
} while (false);
$t524 = __loadF64((($l66 + $l9) & 0xFFFFFFFF));
$l67 = $t524;
break 10;
} while (false);
do {
$t525 = !__ltu64($l6, $l20);
if ($t525) { break 1; }
$t526 = __loadF64((($l19 + $l9) & 0xFFFFFFFF));
$l67 = $t526;
break 10;
} while (false);
F48::run(199775997, 2471);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 2377);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t527 = !__ltu64($l6, $l20);
if ($t527) { break 1; }
$l25 = ($l14 + 1624) & 0xFFFFFFFF;
break 2;
} while (false);
F48::run(199775997, 2364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t528 = __loadI32($l25);
$l25 = $t528;
} while (false);
$t529 = __loadF64((($l25 + $l9) & 0xFFFFFFFF));
$l65 = $t529;
$t530 = ($l41 === 0);
if ($t530) { break 2; }
} while (false);
$l25 = $l66;
$t531 = __ltu64($l6, $l20);
if ($t531) { break 2; }
F48::run(199775997, 2389);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l68 = $l65;
do {
do {
$t532 = $l109;
if ($t532 === 0) { break 1; } elseif ($t532 === 1) { break 2; } else { break 4; }
} while (false);
$l25 = $l99;
$t533 = __ltu64($l6, $l20);
if ($t533) { break 2; }
F48::run(199775997, 2400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t534 = !__ltu64($l6, $l33);
if ($t534) { break 4; }
$l25 = $l17;
$t535 = !__ltu64($l6, $l20);
if ($t535) { break 6; }
} while (false);
$t536 = __loadF64((($l25 + $l9) & 0xFFFFFFFF));
$t537 = __loadF64((($l19 + $l9) & 0xFFFFFFFF));
$l68 = $t536 - $t537;
} while (false);
$l67 = $l11;
do {
$t538 = (((int)(($l69 > (0.001)))) === 0);
if ($t538) { break 1; }
$l67 = $l62 * (__fdiv($l68, $l69));
} while (false);
$l67 = $l65 + $l67;
} while (false);
__storeF64((($l72 + $l9) & 0xFFFFFFFF), $l67);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(199775997, 2408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 2411);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 2004);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1993);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1987);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
$l6 = $l61;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t539 = ($l6 === 0);
if ($t539) { break 2; }
$t540 = ($l20 === 0);
if ($t540) { break 3; }
$t541 = __loadF64((($l19 + $l9) & 0xFFFFFFFF));
__storeF64((($l72 + $l9) & 0xFFFFFFFF), $t541);
$l6 = __add64($l6, -1);
$l20 = __add64($l20, -1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l18 = $l19;
$t542 = __loadI64($l14 + 1640);
$t543 = ($t542 === 0);
if ($t543) { break 14; }
break 13;
} while (false);
F48::run(199775997, 2193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t544 = __loadF64((($l25 + 8) & 0xFFFFFFFF));
$t545 = F152::run($l65, $t544);
$l67 = $t545;
__storeF64((($l99 + $l9) & 0xFFFFFFFF), $l67);
$l80 = __add64($l80, 1);
$l100 = $l100 + $l67;
$l103 = $l103 + ($l67 - $l65);
$l70 = $l67;
} while (false);
$l71 = $l65;
} while (false);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l11 = $l11 + $l67;
$l64 = $l64 + $l70;
$l62 = $l62 + $l71;
$l68 = $l68 + $l65;
continue 1;
}
} while (false);
F48::run(199775997, 1886);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1839);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1833);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1822);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1521);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = __sub64(0, $l61);
$l67 = 0.0;
$t546 = __loadI32($l14 + 1648);
$l25 = $t546;
$t547 = __loadI64($l14 + 1656);
$l33 = $t547;
$l37 = 0;
$l38 = 0;
$l79 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = 0;
$l20 = __sub64($l29, $l30);
$l80 = (__ltu64($l29, $l20)) ? 0 : $l20;
$l20 = __sub64($l33, $l30);
$l40 = (__ltu64($l33, $l20)) ? 0 : $l20;
$l20 = __add64($l39, $l30);
$l9 = ((($l30 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t548 = ((__add64($l20, $l6)) === 0);
if ($t548) { break 3; }
$t549 = ($l80 === $l6);
if ($t549) { break 7; }
$l78 = __add64($l79, $l6);
$l77 = __add64((__add64($l30, $l6)), 1);
do {
$t550 = __loadI328U((($l18 + $l9) & 0xFFFFFFFF));
$t551 = ($t550 === 0);
if ($t551) { break 1; }
$l38 = __add64($l38, 1);
break 3;
} while (false);
$t552 = ($l40 === $l6);
if ($t552) { break 5; }
do {
$l5 = ($l25 + $l9) & 0xFFFFFFFF;
$t553 = __loadI328U($l5);
$t554 = ($t553 !== 1);
if ($t554) { break 1; }
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t555 = __loadF64((($l5 + 8) & 0xFFFFFFFF));
$l67 = $l67 + $t555;
continue 2;
} while (false);
break;
}
$l37 = __add64($l37, 1);
} while (false);
$l30 = $l77;
$l79 = $l78;
continue 2;
} while (false);
break;
}
$l6 = 0;
$l80 = __sub64(0, $l61);
$l40 = __sub64(0, $l29);
$l19 = ($l18 + 4294967280) & 0xFFFFFFFF;
$l79 = __add64($l61, $l79);
$l62 = 0.0;
$t556 = F152::run($l67, $l93);
$t557 = F152::run($l90, $t556);
$l68 = $t557;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = __add64($l6, -1);
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l19 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l20;
$t558 = ((__add64($l80, $l6)) === -1);
if ($t558) { break 2; }
$t559 = ((__add64($l40, $l6)) === -1);
if ($t559) { break 6; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l20 = __add64($l6, 1);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$t560 = __loadI328U($l5);
$t561 = ($t560 !== 1);
if ($t561) { continue 1; }
break;
}
$t562 = __ltu64($l20, $l61);
if ($t562) { break 2; }
F48::run(199775997, 1623);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l65 = 0.0;
do {
do {
do {
$t563 = ($l79 === $l30);
if ($t563) { break 1; }
$t564 = F152::run(0.0, $l68 - $l62);
$l65 = $t564;
do {
do {
$t565 = ($l67 > $l68);
if ($t565) { break 1; }
$l11 = 1.0;
$t566 = ((((int)(($l67 < $l65))) & ((int)(($l37 === 0)))) === 0);
if ($t566) { break 2; }
} while (false);
$l11 = (($l67 > (0.001))) ? (__fdiv($l65, $l67)) : (1.0);
} while (false);
$l65 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = (__ltu64($l29, $l6)) ? $l6 : $l29;
$l19 = ($l6 & 0xFFFFFFFF);
$l5 = ($l19 << (4 & 31)) & 0xFFFFFFFF;
$l9 = ($l18 + $l5) & 0xFFFFFFFF;
$l5 = ($l25 + $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t567 = ($l61 === $l6);
if ($t567) { break 3; }
$t568 = ($l30 === $l6);
if ($t568) { break 5; }
$l20 = __add64($l6, 1);
do {
do {
$t569 = __loadI328U($l9);
$t570 = $t569;
if ($t570) { break 1; }
$t571 = !__ltu64($l6, $l33);
if ($t571) { break 6; }
$t572 = __loadI328U($l5);
$t573 = ($t572 === 1);
if ($t573) { break 2; }
} while (false);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l6 = $l20;
continue 2;
} while (false);
break;
}
$t574 = __loadF64($l5 + 8);
$l67 = $l11 * $t574;
__storeF64((($l72 + (($l19 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l67);
$l65 = $l65 + $l67;
$l6 = $l20;
continue 1;
}
} while (false);
$t575 = ($l38 === 0);
if ($t575) { break 8; }
$t576 = (((int)(($l65 < $l68))) === 0);
if ($t576) { break 8; }
do {
do {
$t577 = F152::run(0.0, $l68 - $l65);
$l67 = $t577;
$t578 = ($l62 > $l67);
if ($t578) { break 1; }
$l11 = 1.0;
$t579 = ((((int)(($l62 < $l67))) & ((int)(($l37 === 0)))) === 0);
if ($t579) { break 2; }
} while (false);
$l11 = (($l62 > (0.001))) ? (__fdiv($l67, $l62)) : (1.0);
} while (false);
$l19 = ($l18 + 4294967280) & 0xFFFFFFFF;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = (__ltu64($l29, $l20)) ? $l20 : $l29;
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l19 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l20;
$t580 = ($l61 === $l6);
if ($t580) { break 12; }
$t581 = ($l30 === $l6);
if ($t581) { break 2; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l20 = __add64($l6, 1);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$t582 = __loadI328U($l5);
$t583 = ($t582 !== 1);
if ($t583) { continue 1; }
break;
}
$t584 = __ltu64($l6, $l61);
if ($t584) { break 2; }
F48::run(199775997, 1745);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1734);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t585 = __loadF64($l5 + 8);
$t586 = __loadF64((($l81 + $l9) & 0xFFFFFFFF));
$l67 = $l11 * (($l68 * (__fdiv($t585, (100.0)))) + $t586);
__storeF64((($l72 + $l9) & 0xFFFFFFFF), $l67);
$l65 = $l65 + $l67;
continue 1;
}
} while (false);
F48::run(199775997, 1672);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1666);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 2);
$t587 = __loadF64((($l81 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t588 = __loadF64($l5 + 8);
$l62 = $t587 + ($l62 + ($l68 * (__fdiv($t588, (100.0)))));
continue 1;
}
} while (false);
F48::run(199775997, 1577);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1610);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1566);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l94 & 4294967295);
do {
$t589 = ($l37 === 0);
if ($t589) { break 1; }
$l6 = 0;
$l9 = 0;
$t590 = F152::run(0.0, __fdiv(($l68 - $l65), (__u64tof($l37))));
$l67 = $t590;
$l5 = $l72;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t591 = ($l61 === $l6);
if ($t591) { break 1; }
$t592 = ($l29 !== $l6);
if ($t592) { break 2; }
F48::run(199775997, 1780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t593 = __loadI64($l14 + 1664);
$t594 = ($t593 === 0);
if ($t594) { break 1; }
F85::run($l25);
} while (false);
$t595 = __loadI64($l14 + 1688);
$t596 = (((int)(($t595 === 0))) === 0);
if ($t596) { break 4; }
break 5;
} while (false);
do {
do {
$t597 = __loadI328U((($l18 + $l9) & 0xFFFFFFFF));
$t598 = $t597;
if ($t598) { break 1; }
$t599 = !__ltu64($l6, $l33);
if ($t599) { break 2; }
$t600 = __loadI328U((($l25 + $l9) & 0xFFFFFFFF));
$t601 = $t600;
if ($t601) { break 1; }
__storeF64($l5, $l67);
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(199775997, 1784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t602 = __loadI64($l14 + 1664);
$t603 = ($t602 === 0);
if ($t603) { break 1; }
F85::run($l25);
} while (false);
$t604 = __loadI64($l14 + 1688);
$t605 = ($t604 === 0);
if ($t605) { break 2; }
} while (false);
F85::run($l18);
} while (false);
$l25 = 0;
F78::run(($l14 + 248) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 399551995);
__storeI64($l14 + 1560, 0);
__storeI32($l14 + 1556, 0);
$t606 = __loadI64($l14 + 264);
__storeI64($l14 + 1568, $t606);
$t607 = __loadI64($l14 + 248);
__storeI6432($l14 + 1552, $t607);
$l6 = 0;
$l29 = 0;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (__ltu64($l43, $l6)) ? $l6 : $l43;
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l42 + $l9) & 0xFFFFFFFF;
$l9 = ($l72 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t608 = ($l61 === $l6);
if ($t608) { break 2; }
$t609 = __loadF64($l9);
F895::run(($l14 + 1552) & 0xFFFFFFFF, $t609);
$t610 = ($l20 === $l6);
if ($t610) { break 3; }
$t611 = __loadI328U($l5);
$t612 = ($t611 !== 1);
if ($t612) { break 3; }
__storeI64($l9, 0);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l25 = 1;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t613 = __ltu64($l29, 65);
if ($t613) { break 1; }
$l5 = ($l72 + 4294967288) & 0xFFFFFFFF;
$l6 = 0;
$l65 = 0.0;
$l68 = 0.0;
break 2;
} while (false);
$l6 = 0;
F78::run(($l14 + 224) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 399551995);
__storeI64($l14 + 1536, 0);
__storeI32($l14 + 1532, 0);
$t614 = __loadI64($l14 + 240);
__storeI64($l14 + 1544, $t614);
$t615 = __loadI64($l14 + 224);
__storeI6432($l14 + 1528, $t615);
$l5 = ($l72 + 4294967288) & 0xFFFFFFFF;
$l29 = $l61;
$l65 = 0.0;
$l68 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l6;
$t616 = ($l61 === $l20);
if ($t616) { break 2; }
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t617 = __loadF64($l9);
F895::run(($l14 + 1528) & 0xFFFFFFFF, $t617);
$l6 = __add64($l20, 1);
$t618 = __loadF64($l9);
$l67 = $t618;
$t619 = (((int)(($l67 > (0.0)))) === 0);
if ($t619) { continue 1; }
break;
}
$l11 = (\floor((($l67 * (85.33333333333333)) + (1.0E-6)))) * (0.01171875);
__storeF64($l9, $l11);
$l68 = $l68 + $l67;
$l65 = $l65 + $l11;
$l29 = $l20;
continue 2;
} while (false);
break;
}
do {
do {
do {
do {
$t620 = !__ltu64($l29, $l61);
if ($t620) { break 1; }
$t621 = (((int)(($l68 > ($l65 + (1.0E-6))))) === 0);
if ($t621) { break 2; }
$l11 = \floor(((($l68 - $l65) * (85.33333333333333)) + (0.5)));
$t622 = ($l26 === 0);
if ($t622) { break 4; }
$t623 = ($l11 > (0.0));
if ($t623) { break 3; }
$t624 = __loadI64($l14 + 1544);
$t625 = (((int)(($t624 === 0))) === 0);
if ($t625) { break 8; }
break 9;
} while (false);
$t626 = __loadI64($l14 + 1544);
$t627 = ($t626 === 0);
if ($t627) { break 9; }
$t628 = __loadI6432U($l14 + 1528);
F85::run($t628);
break 9;
} while (false);
$t629 = __loadI64($l14 + 1544);
$t630 = ($t629 === 0);
if ($t630) { break 8; }
$t631 = __loadI6432U($l14 + 1528);
F85::run($t631);
break 8;
} while (false);
do {
do {
$t632 = (((int)(($l68 > (0.001)))) === 0);
if ($t632) { break 1; }
$l20 = 0;
$t633 = __loadI32($l14 + 1528);
$l18 = $t633;
$t634 = __loadI64($l14 + 1536);
$l30 = $t634;
$l65 = $l11;
break 2;
} while (false);
$t635 = __loadI64($l14 + 1544);
$t636 = (((int)(($t635 === 0))) === 0);
if ($t636) { break 6; }
break 7;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l18 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l20;
$t637 = ($l61 === $l6);
if ($t637) { break 5; }
$l20 = __add64($l6, 1);
do {
do {
$t638 = ($l29 === $l6);
if ($t638) { break 1; }
$t639 = !__ltu64($l6, $l30);
if ($t639) { break 8; }
$t640 = __loadF64($l9);
$l67 = $t640;
$t641 = (((int)(($l67 > (0.0)))) === 0);
if ($t641) { break 1; }
$t642 = (((int)(($l65 > (0.0)))) === 0);
if ($t642) { break 1; }
$t643 = F157::run(\floor((($l11 * (__fdiv($l67, $l68))) + (1.0E-9))), $l65);
$l67 = $t643;
$t644 = ($l67 > (0.0));
if ($t644) { break 2; }
} while (false);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l9 = ($l72 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t645 = __loadF64($l9);
__storeF64($l9, ($l67 * (0.01171875)) + $t645);
$l65 = $l65 - $l67;
continue 1;
}
} while (false);
$t646 = __loadI64($l14 + 1544);
$t647 = ($t646 === 0);
if ($t647) { break 5; }
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t648 = ($l61 === $l6);
if ($t648) { break 7; }
$l6 = __add64($l6, 1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t649 = __loadF64($l9);
$l67 = $t649;
$t650 = (((int)(($l67 > (0.0)))) === 0);
if ($t650) { continue 1; }
break;
}
$l68 = $l68 + $l67;
$t651 = F152::run(0.0, ((\floor((($l68 * (85.33333333333333)) + (0.5)))) * (0.01171875)) - $l65);
$l67 = $t651;
__storeF64($l9, $l67);
$l65 = $l65 + $l67;
continue 1;
}
} while (false);
$l11 = $l65;
$t652 = __loadI64($l14 + 1544);
$t653 = (((int)(($t652 === 0))) === 0);
if ($t653) { break 2; }
break 3;
} while (false);
F48::run(199775997, 2640);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t654 = __loadI6432U($l14 + 1528);
F85::run($t654);
} while (false);
$t655 = (((int)(($l11 > (0.0)))) === 0);
if ($t655) { break 1; }
$l9 = ($l72 + (((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t656 = __loadF64($l9);
__storeF64($l9, ($l11 * (0.01171875)) + $t656);
} while (false);
$l18 = (int)(($l33 === 0));
$l67 = ($l18) ? (0.0) : ($l22 * (__u64tof((__add64($l33, 1)))));
$l6 = $l61;
$l9 = $l72;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t657 = ($l6 === 0);
if ($t657) { break 2; }
$l6 = __add64($l6, -1);
$t658 = __loadF64($l9);
$l67 = $l67 + $t658;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t659 = ($l21 | $l25) & 1;
if ($t659) { break 1; }
$t660 = F152::run($l87, $l67);
$l67 = $t660;
} while (false);
$l65 = $l85 + $l67;
$t661 = F152::run($l65, $l63);
$l64 = $t661;
$l9 = (int)(($l64 > $l65));
$l63 = $l64 - $l85;
do {
$t662 = $l10 & 255;
if ($t662) { break 1; }
F514::run((int)((($l28 & 255) === 0)), (int)((($l27 & 255) === 0)), $l7, $l64, ($l14 + 5456) & 0xFFFFFFFF);
} while (false);
$l62 = ($l9) ? $l63 : $l67;
$l6 = 0;
F78::run(($l14 + 200) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 399551995);
__storeI64($l14 + 1512, 0);
__storeI32($l14 + 1508, 0);
$t663 = __loadI64($l14 + 216);
__storeI64($l14 + 1520, $t663);
$t664 = __loadI64($l14 + 200);
__storeI6432($l14 + 1504, $t664);
$t665 = __loadF64($l14 + 1720);
$l67 = $l84 + $t665;
do {
do {
$t666 = $l76 & 255;
if ($t666) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l67 = $l22 + $l67;
$l20 = (__ltu64($l43, $l6)) ? $l6 : $l43;
$l29 = __add64($l20, 1);
$l9 = ($l6 & 0xFFFFFFFF);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t667 = ($l61 === $l6);
if ($t667) { break 6; }
$t668 = ($l20 === $l6);
if ($t668) { break 2; }
$t669 = __loadI328U((($l42 + $l9) & 0xFFFFFFFF));
$l5 = $t669;
F895::run(($l14 + 1504) & 0xFFFFFFFF, $l67);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t670 = $l5;
if ($t670) { continue 1; }
break;
}
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
F895::run(($l14 + 1504) & 0xFFFFFFFF, $l67);
$l9 = ($l20 & 0xFFFFFFFF);
$l6 = $l29;
} while (false);
$t671 = __loadF64((($l72 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l67 = $l67 + $t671;
continue 1;
}
} while (false);
$l67 = $l62 + $l67;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l67 = $l67 - $l22;
$l20 = (__ltu64($l43, $l6)) ? $l6 : $l43;
$l29 = __add64($l20, 1);
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l6 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t672 = ($l61 === $l6);
if ($t672) { break 4; }
do {
$t673 = ($l20 !== $l6);
if ($t673) { break 1; }
$l6 = $l29;
$l9 = $l5;
break 3;
} while (false);
do {
$t674 = __loadI328U((($l42 + $l9) & 0xFFFFFFFF));
$t675 = ($t674 !== 1);
if ($t675) { break 1; }
F895::run(($l14 + 1504) & 0xFFFFFFFF, $l67);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l6 = __add64($l6, 1);
} while (false);
$t676 = __loadF64((($l72 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l67 = $l67 - $t676;
F895::run(($l14 + 1504) & 0xFFFFFFFF, $l67);
continue 1;
}
} while (false);
do {
do {
do {
$t677 = ($l18 === 0);
if ($t677) { break 1; }
$l11 = 0.0;
break 2;
} while (false);
$l67 = 1.0E+18;
$l63 = -1.0E+18;
$l6 = 0;
$t678 = __loadI32($l14 + 1504);
$l25 = $t678;
$t679 = __loadI64($l14 + 1512);
$l30 = $t679;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l42 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = (__ltu64($l43, $l6)) ? $l6 : $l43;
$l29 = __add64($l20, 1);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t680 = ($l61 === $l6);
if ($t680) { break 3; }
do {
$t681 = ($l20 !== $l6);
if ($t681) { break 1; }
$l6 = $l29;
break 3;
} while (false);
$l6 = __add64($l6, 1);
$t682 = __loadI328U($l9);
$l5 = $t682;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t683 = $l5;
if ($t683) { continue 1; }
break;
}
$l20 = __add64($l6, -1);
} while (false);
$t684 = !__ltu64($l20, $l30);
if ($t684) { break 4; }
$l9 = ((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t685 = __loadF64((($l25 + $l9) & 0xFFFFFFFF));
$l65 = $t685;
$t686 = F157::run($l67, $l65);
$l67 = $t686;
$t687 = __loadF64((($l72 + $l9) & 0xFFFFFFFF));
$t688 = F152::run($l63, $l65 + $t687);
$l63 = $t688;
continue 2;
} while (false);
break;
}
$l11 = (($l63 > $l67)) ? ($l63 - $l67) : (0.0);
} while (false);
$l6 = 0;
$l9 = 0;
$l5 = 0;
$l20 = 0;
do {
$t689 = $l95;
if ($t689) { break 1; }
F78::run(($l14 + 176) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
$t690 = __loadI32($l14 + 176);
$l5 = $t690;
$t691 = __loadI64($l14 + 192);
$l20 = $t691;
} while (false);
__storeI64($l14 + 1496, $l20);
__storeI64($l14 + 1488, 0);
__storeI32($l14 + 1484, 0);
__storeI32($l14 + 1480, $l5);
do {
$t692 = $l95;
if ($t692) { break 1; }
F78::run(($l14 + 152) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
$t693 = __loadI32($l14 + 152);
$l9 = $t693;
$t694 = __loadI64($l14 + 168);
$l6 = $t694;
} while (false);
__storeI64($l14 + 1472, $l6);
__storeI64($l14 + 1464, 0);
__storeI32($l14 + 1460, 0);
__storeI32($l14 + 1456, $l9);
$l9 = 0;
$l6 = 0;
do {
$t695 = $l95;
if ($t695) { break 1; }
F78::run(($l14 + 128) & 0xFFFFFFFF, 0, 0, 0, 1, $l55, 0, 399551995);
$t696 = __loadI32($l14 + 128);
$l9 = $t696;
$t697 = __loadI64($l14 + 144);
$l6 = $t697;
} while (false);
__storeI64($l14 + 1448, $l6);
__storeI64($l14 + 1440, 0);
__storeI32($l14 + 1436, 0);
__storeI32($l14 + 1432, $l9);
$t698 = __loadI328U($l14 + 1728);
$l108 = $t698;
$l41 = $l108 & 255;
$l40 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t699 = ($l40 !== $l55);
if ($t699) { break 1; }
$l9 = ($l53 + 16) & 0xFFFFFFFF;
$l6 = -1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, 1);
$t700 = ($l52 !== $l6);
if ($t700) { break 1; }
$l6 = __add64($l49, 1);
$l9 = ($l50 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, -1);
$t701 = (((int)(($l6 === 0))) === 0);
if ($t701) { break 1; }
$l81 = 0;
break 5;
} while (false);
do {
$t702 = __loadI64($l1 + 264);
$t703 = __loadI32($l9);
$l5 = $t703;
$t704 = !__ltu64($l5, $t702);
if ($t704) { break 1; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l81 = 1;
$t705 = __loadI32($l1 + 256);
$t706 = F896::run(($t705 + (__mul32($l5, 3128))) & 0xFFFFFFFF);
$t707 = (($t706 & 1) === 0);
if ($t707) { continue 2; }
break 5;
} while (false);
break;
}
F48::run(199775997, 3176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t708 = __loadI64($l1 + 264);
$t709 = __loadI32($l9);
$l5 = $t709;
$t710 = !__ltu64($l5, $t708);
if ($t710) { break 3; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l81 = 1;
$t711 = __loadI32($l1 + 256);
$t712 = F896::run(($t711 + (__mul32($l5, 3128))) & 0xFFFFFFFF);
$t713 = (($t712 & 1) === 0);
if ($t713) { continue 1; }
break;
}
} while (false);
__storeI64($l14 + 1392, 0);
__storeI64($l14 + 1384, 0);
__storeI64($l14 + 1376, 0);
__storeI64($l14 + 1368, 0);
$l10 = (int)(($l34 === 0));
$l21 = ($l10) ? 1298624 : $l32;
F862::run($l1, $l2, $l21, $l34, 0, $l64, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1368) & 0xFFFFFFFF, ($l14 + 1376) & 0xFFFFFFFF);
$t714 = __loadF64($l14 + 1368);
$l69 = $t714;
$t715 = __loadF64($l14 + 1696);
$l71 = ($l89 + $l69) + $t715;
$l70 = $l23 + $l71;
__storeF64($l14 + 1368, $l70);
$l9 = 0;
$l6 = 0;
do {
$t716 = $l95;
if ($t716) { break 1; }
F78::run(($l14 + 104) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
$t717 = __loadI32($l14 + 104);
$l9 = $t717;
$t718 = __loadI64($l14 + 120);
$l6 = $t718;
} while (false);
__storeI64($l14 + 1360, $l6);
__storeI64($l14 + 1352, 0);
__storeI32($l14 + 1348, 0);
__storeI32($l14 + 1344, $l9);
$l40 = 0;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l78 = $l30;
$t719 = ($l40 === $l55);
if ($t719) { break 3; }
$l41 = ($l56 + (__mul32((($l40 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t720 = __loadI32($l41);
$l36 = $t720;
$l20 = 0;
$l9 = 0;
$l6 = 0;
do {
$t721 = __loadI64((($l41 + 8) & 0xFFFFFFFF));
$l79 = $t721;
$t722 = ($l79 === 0);
if ($t722) { break 1; }
F78::run(($l14 + 80) & 0xFFFFFFFF, 0, 0, 0, 24, $l79, 0, 4032622499);
$t723 = __loadI32($l14 + 80);
$l9 = $t723;
$t724 = __loadI64($l14 + 96);
$l6 = $t724;
} while (false);
$l40 = __add64($l40, 1);
__storeI64($l14 + 496, $l6);
__storeI64($l14 + 488, 0);
__storeI32($l14 + 484, 0);
__storeI32($l14 + 480, $l9);
$l68 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t725 = ($l79 === $l20);
if ($t725) { break 1; }
$l6 = 0;
do {
$l18 = ($l36 + (((($l20 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t726 = __loadI32($l18 + 24);
$l5 = $t726;
$t727 = ($l5 !== 4294967295);
if ($t727) { break 1; }
$l19 = 0;
$l33 = 0;
$l66 = 0;
break 7;
} while (false);
$l9 = 0;
do {
$t728 = __loadI64($l1 + 1424);
$t729 = !__ltu64($l5, $t728);
if ($t729) { break 1; }
$t730 = __loadI32($l1 + 1416);
$t731 = __loadI32((($t730 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t731;
} while (false);
$t732 = __loadI64($l1 + 264);
$t733 = !__ltu64($l9, $t732);
if ($t733) { break 2; }
$t734 = __loadI32($l1 + 256);
$l5 = ($t734 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t735 = __loadI328U((($l5 + 1488) & 0xFFFFFFFF));
$l9 = $t735;
$t736 = ($l9 !== 2);
if ($t736) { break 5; }
$t737 = __loadF64((($l5 + 1480) & 0xFFFFFFFF));
$l67 = $t737;
$t738 = (((int)(($l67 > (0.0)))) === 0);
if ($t738) { break 5; }
$l33 = \unpack('q', \pack('e', $l67))[1];
$l66 = 1;
$l19 = 0;
break 6;
} while (false);
$t739 = __loadI32($l14 + 480);
$l19 = $t739;
$l18 = ($l19 + 17) & 0xFFFFFFFF;
$t740 = __loadI64($l14 + 496);
$l33 = $t740;
$t741 = __loadI64($l14 + 488);
$l20 = $t741;
$t742 = __loadI32($l14 + 484);
$l66 = $t742;
$l25 = 0;
$l6 = 0;
$l29 = 0;
$l30 = $l78;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l18 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l5;
$t743 = ($l20 === $l6);
if ($t743) { break 2; }
$l5 = ($l9 + 24) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t744 = __loadI328U($l9);
$t745 = $t744 & 1;
if ($t745) { continue 1; }
break;
}
$t746 = (($l78 ^ $l29) === -1);
if ($t746) { break 4; }
$l29 = __add64($l29, 1);
$l30 = __add64($l30, 1);
$t747 = __loadI328U((($l9 + 4294967279) & 0xFFFFFFFF));
$l25 = ((int)(($t747 !== 0))) | $l25;
continue 2;
} while (false);
break;
}
do {
$t748 = ($l25 | ((int)(($l29 === 0)))) & 1;
if ($t748) { break 1; }
$t749 = __loadI328U((($l41 + 24) & 0xFFFFFFFF));
$t750 = ($t749 === 0);
if ($t750) { break 1; }
$t751 = __loadI64($l1 + 264);
$t752 = __loadI32((($l41 + 32) & 0xFFFFFFFF));
$l9 = $t752;
$t753 = !__ltu64($l9, $t751);
if ($t753) { break 4; }
$t754 = __loadI32($l1 + 256);
$l9 = ($t754 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t755 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$t756 = ($t755 !== 2);
if ($t756) { break 1; }
$t757 = __loadF64((($l9 + 1480) & 0xFFFFFFFF));
$l67 = $t757;
$t758 = (((int)(($l67 > (0.0)))) === 0);
if ($t758) { break 1; }
$l67 = __fdiv($l67, (__u64tof($l29)));
$l6 = $l20;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t759 = ($l6 === 0);
if ($t759) { break 2; }
do {
$t760 = __loadI328U((($l9 + 17) & 0xFFFFFFFF));
$t761 = $t760;
if ($t761) { break 1; }
__storeI64($l9, 1);
__storeF64((($l9 + 8) & 0xFFFFFFFF), $l67);
} while (false);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t762 = F74::run(($l14 + 1344) & 0xFFFFFFFF, 24, 399551995);
$l9 = $t762;
__storeI64($l9 + 16, $l33);
__storeI64($l9 + 8, $l20);
__storeI32($l9 + 4, $l66);
__storeI32($l9, $l19);
continue 7;
} while (false);
F48::run(2016311249, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 3249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = (int)(($l9 === 1));
$l66 = 0;
$l33 = 0;
} while (false);
$l80 = __add64($l20, 1);
$l20 = __sub64($l79, $l20);
$t763 = __loadI64($l18 + 8);
$l30 = $t763;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l65 = \unpack('e', \pack('q', $l33))[1];
$l17 = $l66 & 255;
$l63 = ($l17) ? $l65 : (0.0);
$l9 = __mul32((($l6 & 0xFFFFFFFF)), 28);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t764 = ($l30 === $l6);
if ($t764) { break 2; }
do {
do {
$t765 = __loadI32($l18);
$l5 = ($t765 + $l9) & 0xFFFFFFFF;
$t766 = __loadI6416U((($l5 + 22) & 0xFFFFFFFF));
$l29 = $t766;
$t767 = (((__ltu64($l20, $l29)) ? $l20 : $l29) !== 1);
if ($t767) { break 1; }
$t768 = __loadI328U((($l5 + 25) & 0xFFFFFFFF));
$t769 = $t768 & 1;
if ($t769) { break 1; }
$l25 = 0;
do {
$t770 = __loadI64($l1 + 1424);
$t771 = __loadI32($l5);
$l5 = $t771;
$t772 = !__ltu64($l5, $t770);
if ($t772) { break 1; }
$t773 = __loadI32($l1 + 1416);
$t774 = __loadI32((($t773 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t774;
} while (false);
$t775 = __loadI64($l1 + 264);
$t776 = !__ltu64($l25, $t775);
if ($t776) { break 5; }
$t777 = __loadI32($l1 + 256);
$l5 = ($t777 + (__mul32($l25, 3128))) & 0xFFFFFFFF;
$t778 = __loadI328U((($l5 + 1488) & 0xFFFFFFFF));
$l25 = $t778;
$t779 = ($l25 !== 2);
if ($t779) { break 6; }
$t780 = __loadF64((($l5 + 1480) & 0xFFFFFFFF));
$l67 = $t780;
$t781 = (((int)(($l67 > (0.0)))) === 0);
if ($t781) { break 6; }
$t782 = ($l67 > $l63);
if ($t782) { break 2; }
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l6 = __add64($l6, 1);
$l33 = \unpack('q', \pack('e', $l67))[1];
$l66 = 1;
continue 4;
} while (false);
$l6 = 0;
do {
$t783 = ($l17 !== 1);
if ($t783) { break 1; }
$t784 = F152::run(0.0, (100.0) - $l68);
$t785 = F375::run($l65, 0.0, $t784);
$l67 = $t785;
$l9 = (int)(($l67 > (0.0)));
$l33 = ($l9) ? (\unpack('q', \pack('e', $l67))[1]) : 0;
$l68 = $l68 + $l67;
$l6 = $l9;
} while (false);
$t786 = __loadI328U($l18 + 28);
$l5 = $t786;
$t787 = F74::run(($l14 + 480) & 0xFFFFFFFF, 24, 4032622499);
$l9 = $t787;
__storeI328($l9 + 17, $l5);
__storeI328($l9 + 16, $l19 & 1);
__storeI64($l9 + 8, $l33);
__storeI64($l9, $l6);
$l20 = $l80;
continue 4;
} while (false);
F48::run(2016311249, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$l19 = ((int)(($l25 === 1))) | $l19;
continue 1;
}
break;
}
break;
}
} while (false);
F48::run(199775997, 3150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l104 = (($l43 === 0)) ? 1298624 : $l42;
$l105 = (($l46 === 0)) ? 1298624 : $l47;
$t788 = __loadI64($l1 + 3400);
$l20 = $t788;
$t789 = __loadI64($l14 + 1384);
$l111 = $t789;
$t790 = F270::run($l61, 16, 399551995);
$l112 = $t790;
$t791 = __loadI32($l14 + 1504);
$l26 = $t791;
$t792 = __loadI64($l14 + 1512);
$l94 = $t792;
$l106 = (($l94 === 0)) ? 1298624 : $l26;
$t793 = __loadI32($l14 + 1552);
$l95 = $t793;
$t794 = __loadI64($l14 + 1560);
$l113 = $t794;
$l109 = (($l113 === 0)) ? 1298624 : $l95;
$l41 = ($l112 & 0xFFFFFFFF);
$t795 = __loadI32($l14 + 1432);
$l99 = $t795;
$l25 = ($l99 + 1) & 0xFFFFFFFF;
$t796 = __loadF64($l14 + 1368);
$l63 = $t796;
$t797 = __loadI32($l14 + 1344);
$l31 = $t797;
$t798 = __loadI64($l14 + 1352);
$l33 = $t798;
$t799 = __loadI32($l14 + 1480);
$l110 = $t799;
$t800 = __loadI64($l14 + 1488);
$l114 = $t800;
$t801 = __loadI32($l14 + 1456);
$l107 = $t801;
$t802 = __loadI64($l14 + 1464);
$l115 = $t802;
$t803 = __loadI64($l14 + 1440);
$l29 = $t803;
$l67 = $l70;
$l19 = 0;
$l18 = 0;
$l30 = 0;
$l79 = 0;
$l80 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t804 = ($l30 === $l55);
if ($t804) { break 7; }
$l66 = ($l30 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l14 + 1304) & 0xFFFFFFFF, ($l56 + (__mul32($l66, 40))) & 0xFFFFFFFF, 40);
do {
$t805 = ($l54 !== 0);
if ($t805) { break 1; }
F897::run(($l14 + 1304) & 0xFFFFFFFF);
} while (false);
$l37 = __add64($l30, 1);
$t806 = __loadI64($l14 + 1312);
$l77 = $t806;
$l9 = $l25;
$l6 = $l30;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, 1);
$t807 = __ltu64($l6, $l55);
if ($t807) { break 1; }
$l38 = 0;
break 3;
} while (false);
$t808 = !__ltu64($l6, $l29);
if ($t808) { break 3; }
$t809 = __loadI328U($l9);
$l5 = $t809;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t810 = ($l5 !== 1);
if ($t810) { continue 1; }
break;
}
$l38 = $l6;
} while (false);
do {
do {
$t811 = $l18 & 255;
if ($t811) { break 1; }
$l39 = $l61;
$l5 = $l41;
break 2;
} while (false);
$t812 = !__ltu64($l80, $l115);
if ($t812) { break 4; }
$l9 = ($l107 + (__mul32((($l80 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t813 = __loadI32($l9);
$t814 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l39 = $t814;
$l5 = (($l39 === 0)) ? 1298624 : $t813;
} while (false);
$l40 = $l61;
$l9 = $l41;
do {
$l17 = (int)(__ltu64($l6, $l55));
$t815 = ($l17 === 0);
if ($t815) { break 1; }
$t816 = !__ltu64($l38, $l114);
if ($t816) { break 5; }
$l9 = ($l110 + (__mul32((($l38 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t817 = __loadI32($l9);
$t818 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l40 = $t818;
$l9 = (($l40 === 0)) ? 1298624 : $t817;
} while (false);
$t819 = ($l30 === $l33);
if ($t819) { break 5; }
$l36 = ($l31 + (__mul32($l66, 24))) & 0xFFFFFFFF;
$t820 = __loadI32($l36);
$t821 = __loadI64((($l36 + 8) & 0xFFFFFFFF));
$l6 = $t821;
F898::run(($l14 + 480) & 0xFFFFFFFF, $l1, $l2, ($l14 + 1304) & 0xFFFFFFFF, $l106, $l94, $l72, $l61, $l109, $l113, $l104, $l43, $l105, $l46, $l96, $l59, (($l6 === 0)) ? 1298624 : $t820, $l6, $l4, $l22, $l23, $l24, (int)((($l76 & 255) !== 0)), $l15, (int)((($l19 & 255) !== 0)), $l17, $l5, $l39, $l9, $l40, ($l14 + 5416) & 0xFFFFFFFF, ($l14 + 5400) & 0xFFFFFFFF, ($l14 + 5384) & 0xFFFFFFFF, ($l14 + 5368) & 0xFFFFFFFF, $l11, -1.0, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1728) & 0xFFFFFFFF, $l79, $l57);
__copy($__bloodpdfEngineM, ($l14 + 1200) & 0xFFFFFFFF, ($l14 + 480) & 0xFFFFFFFF, 104);
$t822 = ($l30 === $l29);
if ($t822) { break 6; }
$t823 = __loadI328U((($l99 + $l66) & 0xFFFFFFFF));
$l9 = $t823;
$t824 = __loadF64($l14 + 1208);
F113::run($l1, ($l14 + 1200) & 0xFFFFFFFF, 0.0, $l67 - $t824);
$t825 = __loadF64($l14 + 1224);
$l63 = $t825;
$l63 = ($l67 + $l63) + ((($l63 > (0.0))) ? $l23 : (0.0));
F114::run(($l14 + 1376) & 0xFFFFFFFF, ($l14 + 1200) & 0xFFFFFFFF);
$l6 = __add64($l79, $l77);
$t826 = __ltu64($l6, $l79);
if ($t826) { break 7; }
$l9 = $l9 & 1;
$l19 = ($l9) ? 1 : $l19;
$l18 = ($l9) ? 1 : $l18;
$l80 = ($l9) ? $l30 : $l80;
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$l67 = $l63;
$l30 = $l37;
$l79 = $l6;
continue 2;
} while (false);
break;
}
__storeF64($l14 + 1368, $l63);
F48::run(199775997, 3365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l63);
F48::run(199775997, 3386);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l63);
F48::run(199775997, 3396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l63);
F48::run(199775997, 3419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l63);
F48::run(199775997, 3445);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l63);
F45::run(199775997, 3483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l63);
F85::run($l112 & 4294967295);
do {
$t827 = __loadI64($l14 + 1448);
$t828 = ($t827 === 0);
if ($t828) { break 1; }
F85::run($l99);
} while (false);
$t829 = __loadI64($l14 + 1472);
F899::run($l107, $l115, $t829);
$t830 = __loadI64($l14 + 1496);
F899::run($l110, $l114, $t830);
do {
$t831 = __loadI64($l14 + 1568);
$t832 = ($t831 === 0);
if ($t832) { break 1; }
F85::run($l95);
} while (false);
do {
$t833 = (($l108 & 255) !== 1);
if ($t833) { break 1; }
F900::run(($l14 + 1728) & 0xFFFFFFFF);
} while (false);
do {
$t834 = ($l58 === 0);
if ($t834) { break 1; }
F85::run($l60);
} while (false);
do {
$t835 = ($l45 === 0);
if ($t835) { break 1; }
F85::run($l47);
} while (false);
do {
$t836 = ($l44 === 0);
if ($t836) { break 1; }
F85::run($l42);
} while (false);
$t837 = __loadI64(0 + 1298392);
$l6 = $t837;
$l29 = $l6 & 4294967295;
__storeI64(0 + 1298392, ((($l29 === 4294967295)) ? 4294967295 : (__add64($l29, 1))) | ($l6 & -4294967296));
F901::run($l56, ($l56) ? ((($l54 === 0)) ? $l55 : 0) : $l55, $l54);
__storeI6432(0 + 1298392, $l6);
$t838 = __loadI64($l14 + 1384);
$l55 = $t838;
$t839 = F152::run(0.0, $l67 - $l71);
$l68 = $t839;
__storeF64($l14 + 1192, $l84);
__storeF64($l14 + 1184, $l88);
__storeF64($l14 + 1176, $l83);
__storeF64($l14 + 1168, $l89);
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
$t840 = __loadI64($l1 + 264);
$t841 = !__ltu64($l16, $t840);
if ($t841) { break 1; }
$t842 = __loadI32($l1 + 256);
$l36 = ($t842 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t843 = F902::run(1, $l36, $l68, $l62, $l8, ($l14 + 1696) & 0xFFFFFFFF, ($l14 + 1168) & 0xFFFFFFFF);
$l65 = $t843;
do {
$t844 = (($l12 & 255) !== 1);
if ($t844) { break 1; }
$t845 = F152::run(0.0, $l13 - $l92);
$t846 = F152::run($l65, $t845);
$l65 = $t846;
} while (false);
$l63 = $l65 - $l68;
$t847 = (((int)(($l63 > (0.01)))) === 0);
if ($t847) { break 10; }
$t848 = !__ltu64($l111, $l55);
if ($t848) { break 10; }
do {
do {
$t849 = (((int)(($l78 === 0))) === 0);
if ($t849) { break 1; }
$l11 = 0.0;
break 2;
} while (false);
$l6 = __add64($l78, 1);
$t850 = ($l6 === 0);
if ($t850) { break 3; }
$l11 = $l23 * (__u64tof($l6));
} while (false);
do {
do {
$t851 = $l12 & 255;
if ($t851) { break 1; }
F511::run(($l14 + 64) & 0xFFFFFFFF, ($l36 + 1472) & 0xFFFFFFFF, $l8);
$t852 = __loadI64($l14 + 64);
$t853 = ($t852 !== 0);
if ($t853) { break 1; }
F511::run(($l14 + 48) & 0xFFFFFFFF, ($l36 + 1544) & 0xFFFFFFFF, $l8);
$t854 = __loadI64($l14 + 48);
$t855 = (((int)(($t854 === 0))) === 0);
if ($t855) { break 1; }
$l56 = 0;
$l11 = 0.0;
break 2;
} while (false);
$l56 = 1;
$t856 = F152::run(0.0, $l65 - $l11);
$l11 = $t856;
} while (false);
$l41 = (($l33 === 0)) ? 1298624 : $l31;
$l29 = __sub64($l111, $l55);
$l78 = (__ltu64($l111, $l55)) ? $l55 : $l111;
$l30 = __sub64($l111, $l78);
$t857 = __loadI32($l14 + 1376);
$l24 = $t857;
$l9 = ((((__mul32((($l111 & 0xFFFFFFFF)), 104)) + $l24) & 0xFFFFFFFF) + 102) & 0xFFFFFFFF;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t858 = (((int)(((__add64($l29, $l6)) === 0))) === 0);
if ($t858) { break 1; }
$l77 = $l55;
break 3;
} while (false);
$t859 = ((__add64($l30, $l6)) === 0);
if ($t859) { break 5; }
do {
do {
$t860 = __loadI328U($l9);
$t861 = ($t860 !== 8);
if ($t861) { break 1; }
$t862 = __loadI328U((($l9 + 1) & 0xFFFFFFFF));
$t863 = ($t862 === 1);
if ($t863) { break 1; }
$t864 = __loadI64((($l9 + 4294967234) & 0xFFFFFFFF));
$t865 = ($t864 !== 0);
if ($t865) { break 2; }
} while (false);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
$l77 = __add64($l111, $l6);
} while (false);
__storeI64($l14 + 496, 0);
__storeI64($l14 + 488, 0);
__storeI64($l14 + 480, 0);
__storeI64($l14 + 5608, 0);
__storeI64($l14 + 5616, 0);
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5584, 0);
__storeI64($l14 + 5592, 0);
__storeI64($l14 + 5600, 0);
$l40 = $l111;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l40;
$t866 = ($l6 === $l55);
if ($t866) { break 2; }
$t867 = ($l6 === $l78);
if ($t867) { break 6; }
$l40 = __add64($l6, 1);
do {
$l66 = ($l24 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t868 = __loadI328U($l66 + 103);
$t869 = ($t868 === 1);
if ($t869) { break 1; }
do {
do {
$t870 = !__ltu64($l77, $l55);
if ($t870) { break 1; }
$t871 = __loadI328U($l66 + 102);
$l9 = $t871;
$t872 = __loadI64($l14 + 488);
F755::run(($l14 + 5584) & 0xFFFFFFFF, $t872);
$t873 = ($l9 !== 8);
if ($t873) { continue 4; }
break 2;
} while (false);
$t874 = __loadI64($l14 + 488);
F755::run(($l14 + 5584) & 0xFFFFFFFF, $t874);
} while (false);
$l5 = 24;
$l80 = __sub64($l6, $l111);
$l17 = ($l41 + (__mul32((($l80 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t875 = __loadI64($l66 + 40);
$l79 = $t875;
$l6 = 0;
$l25 = 18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t876 = ($l79 === $l6);
if ($t876) { continue 3; }
$t877 = __loadI32($l66 + 32);
$t878 = __loadF64((($t877 + $l5) & 0xFFFFFFFF));
F895::run(($l14 + 480) & 0xFFFFFFFF, $t878);
$l18 = 0;
$l29 = 0;
do {
do {
$t879 = __ltu64($l80, $l33);
if ($t879) { break 1; }
$l30 = 0;
$l19 = 0;
break 2;
} while (false);
$l30 = 0;
$l19 = 0;
$t880 = __loadI64($l17 + 8);
$t881 = !__ltu64($l6, $t880);
if ($t881) { break 1; }
$t882 = __loadI32($l17);
$l9 = ($t882 + $l25) & 0xFFFFFFFF;
$t883 = __loadI32($l9);
__storeI32($l14 + 5576, $t883);
$t884 = __loadI3216U($l9 + 4);
__storeI3216($l14 + 5580, $t884);
$t885 = __loadI328U((($l9 + 4294967295) & 0xFFFFFFFF));
$l19 = $t885;
$t886 = __loadI328U((($l9 + 4294967294) & 0xFFFFFFFF));
$l18 = $t886;
$t887 = __loadI64((($l9 + 4294967286) & 0xFFFFFFFF));
$l30 = $t887;
$t888 = __loadI64((($l9 + 4294967278) & 0xFFFFFFFF));
$l29 = $t888;
} while (false);
$t889 = F74::run(($l14 + 5608) & 0xFFFFFFFF, 24, 2737511259);
$l9 = $t889;
__storeI328($l9 + 17, $l19);
__storeI328($l9 + 16, $l18);
__storeI64($l9 + 8, $l30);
__storeI64($l9, $l29);
$t890 = __loadI32($l14 + 5576);
__storeI32($l9 + 18, $t890);
$t891 = __loadI3216U($l14 + 5580);
__storeI3216($l9 + 22, $t891);
$l6 = __add64($l6, 1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l25 = ($l25 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t892 = __loadI64($l14 + 488);
F755::run(($l14 + 5584) & 0xFFFFFFFF, $t892);
continue 1;
}
} while (false);
do {
$t893 = __loadI64($l14 + 488);
$l6 = $t893;
$t894 = ($l6 !== 0);
if ($t894) { break 1; }
do {
$t895 = __loadI64($l14 + 5600);
$t896 = ($t895 === 0);
if ($t896) { break 1; }
$t897 = __loadI6432U($l14 + 5584);
F85::run($t897);
} while (false);
do {
$t898 = __loadI64($l14 + 5624);
$t899 = ($t898 === 0);
if ($t899) { break 1; }
$t900 = __loadI6432U($l14 + 5608);
F85::run($t900);
} while (false);
$l63 = 0.0;
$t901 = __loadI64($l14 + 496);
$t902 = ($t901 === 0);
if ($t902) { break 10; }
$t903 = __loadI32($l14 + 480);
$l5 = $t903;
break 9;
} while (false);
$t904 = __loadI32($l14 + 480);
$l9 = $t904;
$t905 = __loadI32($l14 + 5608);
$l5 = $t905;
$t906 = __loadI64($l14 + 5616);
$l29 = $t906;
F903::run(($l14 + 5552) & 0xFFFFFFFF, $l9, $l6, (($l29 === 0)) ? 1298624 : $l5, $l29, $l63, $l56, $l11);
do {
$t907 = __loadI64($l14 + 5624);
$t908 = ($t907 === 0);
if ($t908) { break 1; }
F85::run($l5);
} while (false);
do {
$t909 = __loadI64($l14 + 496);
$t910 = ($t909 === 0);
if ($t910) { break 1; }
F85::run($l9);
} while (false);
$t911 = __loadI32($l14 + 5552);
$l18 = $t911;
$t912 = __loadI64($l14 + 5560);
$l30 = $t912;
$l25 = (($l30 === 0)) ? 1298624 : $l18;
$t913 = __loadI32($l14 + 5584);
$l5 = $t913;
$t914 = __loadI64($l14 + 5592);
$l29 = $t914;
$l6 = $l111;
$l63 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l24 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t915 = ($l55 === $l6);
if ($t915) { break 2; }
do {
$t916 = (((int)(($l63 > (0.0)))) === 0);
if ($t916) { break 1; }
$t917 = !__ltu64($l6, $l55);
if ($t917) { break 10; }
F113::run($l1, $l9, 0.0, $l63);
} while (false);
$t918 = ($l78 === $l6);
if ($t918) { break 10; }
do {
$t919 = __loadI328U((($l9 + 103) & 0xFFFFFFFF));
$t920 = ($t919 === 1);
if ($t920) { break 1; }
$t921 = !__ltu64($l77, $l55);
if ($t921) { break 4; }
$t922 = __loadI328U((($l9 + 102) & 0xFFFFFFFF));
$t923 = ($t922 === 8);
if ($t923) { break 4; }
} while (false);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t924 = __loadI64($l14 + 5568);
$t925 = ($t924 === 0);
if ($t925) { break 1; }
F85::run($l18);
} while (false);
$t926 = __loadI64($l14 + 5600);
$t927 = (((int)(($t926 === 0))) === 0);
if ($t927) { break 10; }
break 11;
} while (false);
$l79 = __add64($l6, 1);
$l6 = __sub64($l6, $l111);
$t928 = !__ltu64($l6, $l29);
if ($t928) { break 8; }
$t929 = __loadI64((($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t930 = F904::run($l1, $l2, $l9, $l25, $l30, $t929);
$l63 = $l63 + $t930;
$l6 = $l79;
continue 1;
}
} while (false);
F48::run(199775997, 3512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 3564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1368755629, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1368755629, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1368755629, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1368755629, 141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1368755629, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l5);
} while (false);
$l67 = $l63 + $l67;
__storeF64($l14 + 1368, $l67);
$t931 = F152::run(0.0, $l67 - $l71);
$l82 = $t931;
break 2;
} while (false);
$l82 = $l68;
} while (false);
$l6 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t932 = ($l6 === $l33);
if ($t932) { break 2; }
$l29 = __add64($l6, 1);
$l9 = ($l31 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t933 = __loadI64($l9 + 8);
$l6 = __add64($t933, 1);
$t934 = __loadI32($l9);
$l9 = ($t934 + 17) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l9 + 24) & 0xFFFFFFFF;
do {
$l6 = __add64($l6, -1);
$t935 = (((int)(($l6 === 0))) === 0);
if ($t935) { break 1; }
$l6 = $l29;
continue 3;
} while (false);
$t936 = __loadI328U($l9);
$l25 = $t936;
$l9 = $l5;
$t937 = (($l25 & 1) === 0);
if ($t937) { continue 1; }
break;
}
break;
}
$t938 = __loadI64($l14 + 1360);
F905::run($l31, $l33, $t938);
break 2;
} while (false);
$t939 = __loadI64($l14 + 1360);
F905::run($l31, $l33, $t939);
$t940 = F152::run($l82, $l65);
$l82 = $t940;
} while (false);
do {
do {
do {
$t941 = ($l81 === 0);
if ($t941) { break 1; }
do {
$t942 = !__ltu64($l111, $l55);
if ($t942) { break 1; }
$l79 = 0;
$t943 = F152::run(0.0, ($l67 - $l70) - ((($l67 > $l70)) ? $l23 : (0.0)));
$l11 = $t943;
__storeI64($l14 + 1160, 0);
__storeI64($l14 + 1152, 0);
__storeI64($l14 + 1144, 0);
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l53 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t944 = ($l52 !== $l6);
if ($t944) { break 1; }
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l50 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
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
$t945 = ($l49 === $l6);
if ($t945) { break 1; }
$l6 = __add64($l6, 1);
$t946 = __loadI64($l9);
$l29 = $t946;
$t947 = !__ltu64($l29, $l61);
if ($t947) { break 3; }
$t948 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l30 = __add64($l29, $t948);
$t949 = __ltu64($l30, $l29);
if ($t949) { break 5; }
$t950 = __loadI64($l1 + 264);
$t951 = __loadI32((($l9 + 16) & 0xFFFFFFFF));
$l25 = $t951;
$t952 = __ltu64($l25, $t950);
if ($t952) { break 2; }
F48::run(199775997, 3797);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t953 = __loadI64($l14 + 1520);
$t954 = ($t953 === 0);
if ($t954) { break 1; }
F85::run($l26);
} while (false);
F85::run($l97 & 4294967295);
$t955 = ($l79 === 0);
if ($t955) { break 7; }
$l61 = (__ltu64($l55, $l111)) ? $l111 : $l55;
$l17 = ($l1 + 3080) & 0xFFFFFFFF;
$t956 = __loadI32($l14 + 1144);
$l19 = $t956;
$t957 = __loadI32($l14 + 1376);
$l66 = $t957;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t958 = ($l111 === $l55);
if ($t958) { break 1; }
$t959 = ($l111 !== $l61);
if ($t959) { break 2; }
F48::run(199775997, 3841);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t960 = __loadI64($l14 + 1160);
$t961 = ($t960 === 0);
if ($t961) { break 20; }
$l6 = $l19;
break 19;
} while (false);
do {
$l18 = ($l66 + (__mul32((($l111 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t962 = __loadI328U($l18 + 103);
$t963 = ($t962 !== 1);
if ($t963) { break 1; }
$t964 = __loadI64($l1 + 3400);
$t965 = __loadI32($l18 + 96);
$l9 = $t965;
$l29 = $l9;
$t966 = !__ltu64($l29, $t964);
if ($t966) { break 1; }
$l25 = __mul32($l9, 584);
$l6 = $l79;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t967 = ($l6 === 0);
if ($t967) { break 2; }
$t968 = __loadI64($l1 + 3400);
$l30 = $t968;
$t969 = !__ltu64($l29, $l30);
if ($t969) { break 8; }
__copy($__bloodpdfEngineM, ($l14 + 480) & 0xFFFFFFFF, $l9, 80);
$t970 = __loadI32($l1 + 3392);
$l5 = $t970;
do {
$t971 = __loadI64($l1 + 3408);
$t972 = ($t971 !== 0);
if ($t972) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l30);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l5);
F906::run(($l14 + 5608) & 0xFFFFFFFF, $l30, $l30, 399551995);
$t973 = __loadI32($l14 + 5608);
$l5 = $t973;
$t974 = __loadI64($l14 + 5616);
$l30 = $t974;
$t975 = __loadI64($l14 + 5624);
__storeI64($l1 + 3408, $t975);
__storeI64($l1 + 3400, $l30);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l5);
} while (false);
F758::run(((($l5 + $l25) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF, ($l14 + 480) & 0xFFFFFFFF);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l111 = __add64($l111, 1);
$t976 = F147::run($l18, $l17);
$l29 = $t976;
$l25 = __mul32((($l29 & 0xFFFFFFFF)), 696);
$l6 = $l79;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t977 = ($l6 === 0);
if ($t977) { continue 2; }
$t978 = __loadI64($l1 + 3088);
$l30 = $t978;
$t979 = !__ltu64($l29, $l30);
if ($t979) { break 8; }
__copy($__bloodpdfEngineM, ($l14 + 480) & 0xFFFFFFFF, $l9, 80);
$t980 = __loadI32($l1 + 3080);
$l5 = $t980;
do {
$t981 = __loadI64($l1 + 3096);
$t982 = ($t981 !== 0);
if ($t982) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l30);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l5);
F148::run(($l14 + 5608) & 0xFFFFFFFF, $l30, $l30, 399551995);
$t983 = __loadI32($l14 + 5608);
$l5 = $t983;
$t984 = __loadI64($l14 + 5616);
$l30 = $t984;
$t985 = __loadI64($l14 + 5624);
__storeI64($l1 + 3096, $t985);
__storeI64($l1 + 3088, $l30);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l5);
} while (false);
F758::run(((($l5 + $l25) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF, ($l14 + 480) & 0xFFFFFFFF);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$t986 = __loadI32($l1 + 256);
$t987 = F896::run(($t986 + (__mul32($l25, 3128))) & 0xFFFFFFFF);
$t988 = $t987 & 1;
if ($t988) { break 7; }
} while (false);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(199775997, 3793);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3867);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3890);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t989 = __loadI64($l14 + 1160);
$t990 = ($t989 === 0);
if ($t990) { break 11; }
$t991 = __loadI6432U($l14 + 1144);
$l6 = $t991;
break 10;
} while (false);
$l33 = __sub64($l94, $l29);
$l33 = (__ltu64($l94, $l33)) ? 0 : $l33;
$l30 = (__ltu64($l30, $l61)) ? $l30 : $l61;
$l80 = __sub64($l30, $l29);
$l30 = (__ltu64($l30, $l80)) ? 0 : $l80;
$l18 = ($l29 & 0xFFFFFFFF);
$l5 = ($l18 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t992 = ($l30 === 0);
if ($t992) { continue 2; }
do {
$t993 = ($l33 === 0);
if ($t993) { break 1; }
$t994 = __loadF64((($l26 + $l5) & 0xFFFFFFFF));
$l67 = $t994;
$t995 = __loadF64((($l72 + $l5) & 0xFFFFFFFF));
$l63 = $t995;
$t996 = F283::run(($l14 + 1144) & 0xFFFFFFFF, 80, 399551995);
$l9 = $t996;
__storeI32($l9 + 64, $l25);
__storeF64($l9 + 24, $l11);
__storeF64($l9 + 16, $l63);
__storeF64($l9 + 8, $l70);
__storeF64($l9, $l67);
__storeI32($l9 + 76, 4294967295);
$l19 = ($l18 + 1) & 0xFFFFFFFF;
__storeI32($l9 + 72, $l19);
__storeI32($l9 + 68, $l18);
__storeF64($l9 + 56, $l11);
__storeF64($l9 + 48, $l63);
__storeF64($l9 + 40, $l70);
__storeF64($l9 + 32, $l67);
$t997 = __loadI64($l14 + 1152);
$l79 = __add64($t997, 1);
__storeI64($l14 + 1152, $l79);
$l30 = __add64($l30, -1);
$l33 = __add64($l33, -1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l18 = $l19;
continue 2;
} while (false);
break;
}
break;
}
F48::run(199775997, 3814);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
do {
do {
$t998 = __loadI64($l9);
$l29 = $t998;
$t999 = !__ltu64($l29, $l61);
if ($t999) { break 1; }
$t1000 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l30 = __add64($l29, $t1000);
$t1001 = __ltu64($l30, $l29);
if ($t1001) { break 2; }
do {
$t1002 = __loadI64($l1 + 264);
$t1003 = __loadI32((($l9 + 16) & 0xFFFFFFFF));
$l5 = $t1003;
$t1004 = __ltu64($l5, $t1002);
if ($t1004) { break 1; }
F48::run(199775997, 3709);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1005 = __loadI32($l1 + 256);
$t1006 = F896::run(($t1005 + (__mul32($l5, 3128))) & 0xFFFFFFFF);
$t1007 = $t1006 & 1;
if ($t1007) { break 4; }
} while (false);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F45::run(199775997, 3705);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1008 = !__ltu64($l29, $l94);
if ($t1008) { break 1; }
$l30 = (__ltu64($l30, $l61)) ? $l30 : $l61;
$l18 = ($l29 & 0xFFFFFFFF);
$l9 = ($l18 << (3 & 31)) & 0xFFFFFFFF;
$t1009 = __loadF64((($l26 + $l9) & 0xFFFFFFFF));
$l67 = $t1009;
$t1010 = __loadF64((($l72 + $l9) & 0xFFFFFFFF));
$l63 = $l67 + $t1010;
$l29 = __add64($l29, 1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1011 = !__ltu64($l29, $l30);
if ($t1011) { break 2; }
$t1012 = ($l94 === $l29);
if ($t1012) { break 5; }
$l25 = ($l72 + $l9) & 0xFFFFFFFF;
$t1013 = __loadF64((($l26 + $l9) & 0xFFFFFFFF));
$l71 = $t1013;
$t1014 = F157::run($l67, $l71);
$l67 = $t1014;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l29 = __add64($l29, 1);
$t1015 = __loadF64($l25);
$t1016 = F152::run($l63, $l71 + $t1015);
$l63 = $t1016;
continue 1;
}
} while (false);
$t1017 = F152::run(0.0, $l63 - $l67);
$l63 = $t1017;
$t1018 = F283::run(($l14 + 1144) & 0xFFFFFFFF, 80, 399551995);
$l9 = $t1018;
__storeI32($l9 + 64, $l5);
__storeF64($l9 + 24, $l11);
__storeF64($l9 + 16, $l63);
__storeF64($l9 + 8, $l70);
__storeF64($l9, $l67);
__storeI32($l9 + 76, 4294967295);
__storeI6432($l9 + 72, $l30);
__storeI32($l9 + 68, $l18);
__storeF64($l9 + 56, $l11);
__storeF64($l9 + 48, $l63);
__storeF64($l9 + 40, $l70);
__storeF64($l9 + 32, $l67);
$t1019 = __loadI64($l14 + 1152);
$l79 = __add64($t1019, 1);
__storeI64($l14 + 1152, $l79);
continue 2;
} while (false);
break;
}
F48::run(199775997, 3718);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3740);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1020 = __loadI64($l14 + 1520);
$t1021 = ($t1020 === 0);
if ($t1021) { break 1; }
F85::run($l26);
} while (false);
$l6 = $l97 & 4294967295;
break 2;
} while (false);
do {
$t1022 = __loadI64($l14 + 1520);
$t1023 = ($t1022 === 0);
if ($t1023) { break 1; }
F85::run($l26);
} while (false);
$l6 = $l97 & 4294967295;
} while (false);
F85::run($l6);
} while (false);
do {
do {
do {
$t1024 = __loadI64($l1 + 3400);
$l61 = $t1024;
$t1025 = !__ltu64($l20, $l61);
if ($t1025) { break 1; }
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1026 = ($l20 === $l61);
if ($t1026) { break 1; }
$t1027 = __loadI64($l1 + 3400);
$l6 = $t1027;
$t1028 = __ltu64($l20, $l6);
if ($t1028) { break 2; }
F48::run(199775997, 3909);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1029 = ($l51 === 0);
if ($t1029) { break 1; }
F85::run($l53);
} while (false);
$t1030 = (((int)(($l48 === 0))) === 0);
if ($t1030) { break 7; }
break 8;
} while (false);
$t1031 = __loadI32($l1 + 3392);
$l9 = $t1031;
do {
$t1032 = __loadI64($l1 + 3408);
$t1033 = ($t1032 !== 0);
if ($t1033) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l6);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l9);
F906::run(($l14 + 5608) & 0xFFFFFFFF, $l6, $l6, 399551995);
$t1034 = __loadI32($l14 + 5608);
$l9 = $t1034;
$t1035 = __loadI64($l14 + 5616);
$l6 = $t1035;
$t1036 = __loadI64($l14 + 5624);
__storeI64($l1 + 3408, $t1036);
__storeI64($l1 + 3400, $l6);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l9);
} while (false);
$l5 = __mul32((($l20 & 0xFFFFFFFF)), 584);
__storeI328((((($l9 + $l5) & 0xFFFFFFFF) + 572) & 0xFFFFFFFF), $l57);
$t1037 = __loadI32($l1 + 3392);
__storeI328((((($t1037 + $l5) & 0xFFFFFFFF) + 573) & 0xFFFFFFFF), $l91);
$t1038 = __loadI32($l1 + 3392);
__storeF64((((($t1038 + $l5) & 0xFFFFFFFF) + 496) & 0xFFFFFFFF), $l7);
$t1039 = __loadI32($l1 + 3392);
__storeI328((((($t1039 + $l5) & 0xFFFFFFFF) + 574) & 0xFFFFFFFF), $l75);
$t1040 = __loadI32($l1 + 3392);
__storeF64((((($t1040 + $l5) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF), $l65);
$t1041 = F902::run(1, $l36, 0.0, $l62, $l8, ($l14 + 1696) & 0xFFFFFFFF, ($l14 + 1168) & 0xFFFFFFFF);
$l67 = $t1041;
$t1042 = __loadI64($l1 + 3400);
$t1043 = !__ltu64($l20, $t1042);
if ($t1043) { break 4; }
$t1044 = __loadI64($l1 + 264);
$t1045 = __loadI32($l1 + 3392);
$t1046 = __loadI32((((($t1045 + $l5) & 0xFFFFFFFF) + 564) & 0xFFFFFFFF));
$l9 = $t1046;
$t1047 = !__ltu64($l9, $t1044);
if ($t1047) { break 3; }
__storeI64($l14 + 776, 0);
__storeI64($l14 + 784, 0);
__storeI64($l14 + 792, 0);
__storeI64($l14 + 800, 0);
__storeI64($l14 + 744, 0);
__storeI64($l14 + 752, 0);
__storeI64($l14 + 760, 0);
__storeI64($l14 + 768, 0);
$t1048 = __loadI32($l1 + 256);
$t1049 = F902::run(1, ($t1048 + (__mul32($l9, 3128))) & 0xFFFFFFFF, 0.0, $l62, -1.0, ($l14 + 776) & 0xFFFFFFFF, ($l14 + 744) & 0xFFFFFFFF);
$l63 = $t1049;
$t1050 = __loadI64($l1 + 3400);
$l6 = $t1050;
$t1051 = !__ltu64($l20, $l6);
if ($t1051) { break 2; }
$t1052 = __loadI32($l1 + 3392);
$l9 = $t1052;
do {
$t1053 = (((int)(($l63 > (0.0)))) === 0);
if ($t1053) { break 1; }
$t1054 = __loadI64((((($l9 + $l5) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
$t1055 = F152::run($l67, $l63 + ($l68 - (__u64tof((__mul64($t1054, 20))))));
$l67 = $t1055;
} while (false);
do {
$t1056 = __loadI64($l1 + 3408);
$t1057 = ($t1056 !== 0);
if ($t1057) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l6);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l9);
F906::run(($l14 + 5608) & 0xFFFFFFFF, $l6, $l6, 399551995);
$t1058 = __loadI32($l14 + 5608);
$l9 = $t1058;
$t1059 = __loadI64($l14 + 5616);
$l6 = $t1059;
$t1060 = __loadI64($l14 + 5624);
__storeI64($l1 + 3408, $t1060);
__storeI64($l1 + 3400, $l6);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l9);
} while (false);
$l30 = __add64($l20, 1);
__storeF64((((($l9 + $l5) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF), $l67);
$t1061 = __loadI32($l1 + 3392);
__storeI328((((($t1061 + $l5) & 0xFFFFFFFF) + 575) & 0xFFFFFFFF), $l74);
$l6 = $l49;
$l9 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1062 = ($l6 !== 0);
if ($t1062) { break 1; }
$l6 = $l52;
$l9 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1063 = (((int)(($l6 === 0))) === 0);
if ($t1063) { break 1; }
$l20 = $l30;
continue 5;
} while (false);
do {
$t1064 = __loadI64($l1 + 3400);
$l29 = $t1064;
$t1065 = !__ltu64($l20, $l29);
if ($t1065) { break 1; }
$t1066 = __loadI64($l9 + 16);
__storeI64($l14 + 448, $t1066);
$t1067 = __loadI64($l9 + 8);
__storeI64($l14 + 440, $t1067);
$t1068 = __loadI64($l9);
__storeI64($l14 + 432, $t1068);
$t1069 = __loadI32($l1 + 3392);
$l25 = $t1069;
do {
$t1070 = __loadI64($l1 + 3408);
$t1071 = ($t1070 !== 0);
if ($t1071) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l29);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l25);
F906::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
$t1072 = __loadI32($l14 + 5608);
$l25 = $t1072;
$t1073 = __loadI64($l14 + 5616);
$l29 = $t1073;
$t1074 = __loadI64($l14 + 5624);
__storeI64($l1 + 3408, $t1074);
__storeI64($l1 + 3400, $l29);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l25);
} while (false);
F907::run(((($l25 + $l5) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF, ($l14 + 432) & 0xFFFFFFFF);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(199775997, 4032);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1075 = __loadI64($l1 + 3400);
$l29 = $t1075;
$t1076 = !__ltu64($l20, $l29);
if ($t1076) { break 1; }
$t1077 = __loadI64($l9 + 16);
__storeI64($l14 + 472, $t1077);
$t1078 = __loadI64($l9 + 8);
__storeI64($l14 + 464, $t1078);
$t1079 = __loadI64($l9);
__storeI64($l14 + 456, $t1079);
$t1080 = __loadI32($l1 + 3392);
$l25 = $t1080;
do {
$t1081 = __loadI64($l1 + 3408);
$t1082 = ($t1081 !== 0);
if ($t1082) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l29);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l25);
F906::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
$t1083 = __loadI32($l14 + 5608);
$l25 = $t1083;
$t1084 = __loadI64($l14 + 5616);
$l29 = $t1084;
$t1085 = __loadI64($l14 + 5624);
__storeI64($l1 + 3408, $t1085);
__storeI64($l1 + 3400, $l29);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l25);
} while (false);
F907::run(((($l25 + $l5) & 0xFFFFFFFF) + 272) & 0xFFFFFFFF, ($l14 + 456) & 0xFFFFFFFF);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
F48::run(199775997, 4019);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3980);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3955);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3961);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1086 = ($l51 === 0);
if ($t1086) { break 1; }
F85::run($l53);
} while (false);
$t1087 = ($l48 === 0);
if ($t1087) { break 2; }
} while (false);
F85::run($l50);
} while (false);
$l63 = $l92 + $l82;
__storeF64($l14 + 1368, $l69 + $l63);
F862::run($l1, $l2, $l21, $l34, 1, $l64, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1368) & 0xFFFFFFFF, ($l14 + 1376) & 0xFFFFFFFF);
$t1088 = __loadI64($l14 + 1696);
__storeI64($l73, $t1088);
$t1089 = __loadI64($l14 + 1704);
__storeI64($l73 + 8, $t1089);
$t1090 = __loadI64($l14 + 1712);
__storeI64($l73 + 16, $t1090);
$t1091 = __loadI64($l14 + 1720);
__storeI64($l73 + 24, $t1091);
__storeF64($l14 + 736, $l84);
__storeF64($l14 + 728, $l88);
__storeF64($l14 + 720, $l83);
__storeF64($l14 + 712, $l89);
$t1092 = __loadI64($l14 + 5456);
__storeI64($l14 + 648, $t1092);
$t1093 = __loadI64($l14 + 5464);
__storeI64($l14 + 656, $t1093);
$t1094 = __loadI64($l14 + 5472);
__storeI64($l14 + 664, $t1094);
$t1095 = __loadI64($l14 + 5480);
__storeI64($l14 + 672, $t1095);
$t1096 = __loadF64($l14 + 1368);
$l67 = $t1096;
$t1097 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l14 + 648) & 0xFFFFFFFF);
$l9 = $t1097;
__storeI64($l14 + 624, 0);
__storeI64($l14 + 616, 0);
__storeF64($l14 + 640, $l67);
__storeF64($l14 + 632, $l64);
F145::run(($l14 + 1040) & 0xFFFFFFFF, 6, ($l14 + 616) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l14 + 1376) & 0xFFFFFFFF);
do {
$t1098 = ($l35 === 0);
if ($t1098) { break 1; }
F85::run($l32);
} while (false);
do {
do {
$t1099 = $l10;
if ($t1099) { break 1; }
$t1100 = F147::run(($l14 + 1040) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l6 = $t1100;
$t1101 = __loadI64($l1 + 3088);
$l20 = $t1101;
$t1102 = !__ltu64($l6, $l20);
if ($t1102) { break 2; }
$t1103 = __loadI32($l1 + 3080);
$l9 = $t1103;
do {
$t1104 = __loadI64($l1 + 3096);
$t1105 = ($t1104 !== 0);
if ($t1105) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l20);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l9);
F148::run(($l14 + 5608) & 0xFFFFFFFF, $l20, $l20, 399551995);
$t1106 = __loadI32($l14 + 5608);
$l9 = $t1106;
$t1107 = __loadI64($l14 + 5616);
$l20 = $t1107;
$t1108 = __loadI64($l14 + 5624);
__storeI64($l1 + 3096, $t1108);
__storeI64($l1 + 3088, $l20);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeF64((($l9 + 184) & 0xFFFFFFFF), $l63);
__storeF64((($l9 + 176) & 0xFFFFFFFF), $l64);
__storeF64((($l9 + 168) & 0xFFFFFFFF), $l69);
__storeI64((($l9 + 160) & 0xFFFFFFFF), 0);
__storeI328((($l9 + 152) & 0xFFFFFFFF), 1);
} while (false);
do {
$t1109 = ($l3 === 4294967295);
if ($t1109) { break 1; }
F815::run($l1, ($l14 + 1040) & 0xFFFFFFFF, $l3, ($l14 + 5432) & 0xFFFFFFFF);
do {
$t1110 = __loadI64($l14 + 5448);
$t1111 = ($t1110 < 1);
if ($t1111) { break 1; }
F64::run(($l14 + 5432) & 0xFFFFFFFF);
} while (false);
F908::run($l1, $l2, ($l14 + 1040) & 0xFFFFFFFF);
$l9 = ($l14 + 1040) & 0xFFFFFFFF;
break 21;
} while (false);
$l9 = ($l14 + 1040) & 0xFFFFFFFF;
$t1112 = __loadI64($l14 + 5448);
$t1113 = ($t1112 < 1);
if ($t1113) { break 20; }
F64::run(($l14 + 5432) & 0xFFFFFFFF);
break 20;
} while (false);
F48::run(199775997, 4088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1114 = F270::run($l61, 16, 399551995);
$l36 = ($t1114 & 0xFFFFFFFF);
$t1115 = F270::run($l61, 16, 399551995);
$l17 = ($t1115 & 0xFFFFFFFF);
do {
do {
do {
$l18 = ($l56 + (__mul32((($l40 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l66 = ($l18 + 8) & 0xFFFFFFFF;
$t1116 = __loadI64($l66);
$t1117 = ($t1116 === 0);
if ($t1117) { break 1; }
F909::run(($l14 + 1432) & 0xFFFFFFFF, 1);
$t1118 = $l41;
if ($t1118) { break 2; }
$t1119 = __loadI64($l66);
$t1120 = ($t1119 === 0);
if ($t1120) { break 3; }
$t1121 = __loadI32($l18);
$t1122 = __loadI64($t1121 + 8);
$l30 = $t1122;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1123 = ($l6 === $l30);
if ($t1123) { break 2; }
$t1124 = __loadI64($l66);
$t1125 = ($t1124 === 0);
if ($t1125) { break 7; }
$t1126 = __loadI32($l18);
$l9 = $t1126;
$t1127 = __loadI64($l9 + 8);
$t1128 = !__ltu64($l6, $t1127);
if ($t1128) { break 8; }
$t1129 = __loadI32($l9);
$l9 = ($t1129 + (__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t1130 = __loadI6416U($l9 + 20);
$l20 = $t1130;
$t1131 = __loadI32($l9 + 4);
$l5 = $t1131;
$l29 = __add64($l6, 1);
$l6 = $l29;
$t1132 = __loadI328U($l9 + 25);
$t1133 = $t1132 & 1;
if ($t1133) { continue 1; }
$l25 = 0;
do {
$t1134 = __loadI64($l1 + 1424);
$t1135 = __loadI32($l9);
$l9 = $t1135;
$t1136 = !__ltu64($l9, $t1134);
if ($t1136) { break 1; }
$t1137 = __loadI32($l1 + 1416);
$t1138 = __loadI32((($t1137 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t1138;
} while (false);
$t1139 = __loadI64($l1 + 264);
$t1140 = !__ltu64($l25, $t1139);
if ($t1140) { break 9; }
$t1141 = __loadI32($l1 + 256);
F526::run(($l14 + 1416) & 0xFFFFFFFF, ((($t1141 + (__mul32($l25, 3128))) & 0xFFFFFFFF) + 2696) & 0xFFFFFFFF);
$l6 = $l5;
$l20 = __add64($l20, $l6);
$l20 = (__ltu64($l20, $l61)) ? $l20 : $l61;
$l6 = __sub64($l20, $l6);
$l6 = (__ltu64($l20, $l6)) ? 0 : $l6;
$l9 = ($l36 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1142 = (((int)(($l6 === 0))) === 0);
if ($t1142) { break 1; }
$l6 = $l29;
continue 3;
} while (false);
F527::run(($l14 + 600) & 0xFFFFFFFF, $l9, ($l14 + 1416) & 0xFFFFFFFF);
$t1143 = __loadI64($l14 + 608);
__storeI64($l9 + 8, $t1143);
$t1144 = __loadI64($l14 + 600);
__storeI64($l9, $t1144);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$t1145 = __loadI64($l66);
$l80 = $t1145;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1146 = ($l33 === $l80);
if ($t1146) { break 3; }
$l79 = __add64($l33, 1);
$t1147 = __loadI32($l18);
$l19 = ((($l33 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$t1148 = __loadI64((((($t1147 + $l19) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l30 = $t1148;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1149 = ($l6 !== $l30);
if ($t1149) { break 1; }
$l33 = $l79;
continue 3;
} while (false);
$t1150 = __loadI32($l18);
$l9 = ($t1150 + $l19) & 0xFFFFFFFF;
$t1151 = __loadI64($l9 + 8);
$t1152 = !__ltu64($l6, $t1151);
if ($t1152) { break 10; }
$t1153 = __loadI32($l9);
$l9 = ($t1153 + (__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t1154 = __loadI6416U($l9 + 20);
$l29 = $t1154;
$t1155 = __loadI32($l9 + 4);
$l5 = $t1155;
$t1156 = __loadI32($l9);
$l25 = $t1156;
$l20 = __add64($l6, 1);
$l6 = $l20;
$t1157 = __loadI328U($l9 + 25);
$t1158 = $t1157 & 1;
if ($t1158) { continue 1; }
$l6 = $l20;
$t1159 = __loadI6416U($l9 + 22);
$t1160 = __loadI64($l66);
$t1161 = __ltu64((__add64($l33, $t1159)), $t1160);
if ($t1161) { continue 1; }
$l9 = 0;
do {
$t1162 = __loadI64($l1 + 1424);
$t1163 = !__ltu64($l25, $t1162);
if ($t1163) { break 1; }
$t1164 = __loadI32($l1 + 1416);
$t1165 = __loadI32((($t1164 + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t1165;
} while (false);
$t1166 = __loadI64($l1 + 264);
$t1167 = !__ltu64($l9, $t1166);
if ($t1167) { break 11; }
$t1168 = __loadI32($l1 + 256);
F526::run(($l14 + 1400) & 0xFFFFFFFF, ((($t1168 + (__mul32($l9, 3128))) & 0xFFFFFFFF) + 2728) & 0xFFFFFFFF);
$l6 = $l5;
$l29 = __add64($l29, $l6);
$l29 = (__ltu64($l29, $l61)) ? $l29 : $l61;
$l6 = __sub64($l29, $l6);
$l6 = (__ltu64($l29, $l6)) ? 0 : $l6;
$l9 = ($l17 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1169 = (((int)(($l6 === 0))) === 0);
if ($t1169) { break 1; }
$l6 = $l20;
continue 3;
} while (false);
F527::run(($l14 + 584) & 0xFFFFFFFF, $l9, ($l14 + 1400) & 0xFFFFFFFF);
$t1170 = __loadI64($l14 + 592);
__storeI64($l9 + 8, $t1170);
$t1171 = __loadI64($l14 + 584);
__storeI64($l9, $t1171);
$l6 = __add64($l6, -1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
} while (false);
F909::run(($l14 + 1432) & 0xFFFFFFFF, 0);
} while (false);
$l40 = __add64($l40, 1);
$t1172 = F74::run(($l14 + 1480) & 0xFFFFFFFF, 24, 399551995);
$l9 = $t1172;
__storeI64($l9 + 16, $l61);
__storeI64($l9 + 8, $l61);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l36);
$t1173 = F74::run(($l14 + 1456) & 0xFFFFFFFF, 24, 399551995);
$l9 = $t1173;
__storeI64($l9 + 16, $l61);
__storeI64($l9 + 8, $l61);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l17);
continue 2;
} while (false);
break;
}
F48::run(199775997, 3001);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3007);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3007);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3026);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3071);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 3099);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 2934);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$l33 = __add64($l33, 1);
$t1174 = __loadF64($l9);
$t1175 = (((int)(($t1174 > (0.0)))) === 0);
if ($t1175) { continue 1; }
$l29 = __add64($l29, 1);
continue 1;
}
} while (false);
F511::run(($l14 + 288) & 0xFFFFFFFF, $l18, $l90);
$t1176 = __loadI64($l14 + 288);
$t1177 = ($t1176 !== 1);
if ($t1177) { break 1; }
do {
$t1178 = __loadI64($l14 + 296);
$l29 = $t1178;
$l67 = \unpack('e', \pack('q', $l29))[1];
$t1179 = ($l67 > (0.0));
if ($t1179) { break 1; }
$t1180 = (($l26 & ((int)(($l67 >= (0.0))))) === 0);
if ($t1180) { break 2; }
} while (false);
$t1181 = !__ltu64($l6, $l61);
if ($t1181) { break 3; }
$l18 = ($l72 + $l25) & 0xFFFFFFFF;
__storeI64($l18, 1);
__storeI64((($l18 + 8) & 0xFFFFFFFF), $l29);
} while (false);
do {
$t1182 = !__ltu64($l6, $l40);
if ($t1182) { break 1; }
F511::run(($l14 + 272) & 0xFFFFFFFF, ($l41 + $l9) & 0xFFFFFFFF, $l90);
$t1183 = __loadI64($l14 + 272);
$t1184 = ($t1183 !== 1);
if ($t1184) { break 1; }
$t1185 = __loadF64($l14 + 280);
$l67 = $t1185;
$t1186 = (((int)(($l67 > (0.0)))) === 0);
if ($t1186) { break 1; }
$t1187 = !__ltu64($l6, $l61);
if ($t1187) { break 4; }
$l18 = ($l66 + $l5) & 0xFFFFFFFF;
$t1188 = __loadF64($l18);
$t1189 = F152::run($t1188, $l67);
__storeF64($l18, $t1189);
$l18 = ($l17 + $l5) & 0xFFFFFFFF;
$t1190 = __loadF64($l18);
$t1191 = F152::run($t1190, $l67);
__storeF64($l18, $t1191);
} while (false);
$l6 = __add64($l6, 1);
$l25 = ($l25 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(199775997, 1403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1433);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 1286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 1263);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F901::run($l56, $l55, $l54);
do {
$t1192 = $l24;
if ($t1192) { break 1; }
$t1193 = ($l61 === 0);
if ($t1193) { break 1; }
$l6 = __add64($l61, 1);
$t1194 = ($l6 === 0);
if ($t1194) { break 3; }
$l63 = $l63 + ($l23 * (__u64tof($l6)));
} while (false);
$t1195 = F152::run(0.0, $l67 - $l68);
$t1196 = F902::run(1, $l17, $l63, $t1195, $l8, ($l14 + 1976) & 0xFFFFFFFF, ($l14 + 1944) & 0xFFFFFFFF);
$l63 = $t1196;
do {
$t1197 = (($l12 & 255) !== 1);
if ($t1197) { break 1; }
$t1198 = F152::run(0.0, $l13 - $l11);
$t1199 = F152::run($l63, $t1198);
$l63 = $t1199;
} while (false);
__storeI64($l14 + 1936, 0);
__storeI64($l14 + 1928, 0);
__storeI64($l14 + 1920, 0);
__storeI64($l14 + 1912, 0);
do {
do {
$t1200 = ($l34 !== 0);
if ($t1200) { break 1; }
$l65 = 0.0;
$l68 = $l11 + $l63;
$l63 = $l68 + (0.0);
__storeF64($l14 + 1912, $l63);
break 2;
} while (false);
F862::run($l1, $l2, $l32, $l34, 0, $l67, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1912) & 0xFFFFFFFF, ($l14 + 1920) & 0xFFFFFFFF);
$l68 = $l11 + $l63;
$t1201 = __loadF64($l14 + 1912);
$l65 = $t1201;
__storeF64($l14 + 1912, $l68 + $l65);
F862::run($l1, $l2, $l32, $l34, 1, $l67, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1912) & 0xFFFFFFFF, ($l14 + 1920) & 0xFFFFFFFF);
$t1202 = __loadF64($l14 + 1912);
$l63 = $t1202;
} while (false);
$t1203 = __loadI64($l14 + 2000);
__storeI64($l36 + 24, $t1203);
$t1204 = __loadI64($l14 + 1992);
__storeI64($l36 + 16, $t1204);
$t1205 = __loadI64($l14 + 1984);
__storeI64($l36 + 8, $t1205);
$t1206 = __loadI64($l14 + 1976);
__storeI64($l36, $t1206);
$t1207 = __loadI64($l14 + 1944);
__storeI64($l66, $t1207);
$t1208 = __loadI64($l14 + 1952);
__storeI64($l66 + 8, $t1208);
$t1209 = __loadI64($l14 + 1960);
__storeI64($l66 + 16, $t1209);
$t1210 = __loadI64($l14 + 1968);
__storeI64($l66 + 24, $t1210);
$t1211 = __loadI64($l14 + 5456);
__storeI64($l14 + 840, $t1211);
$t1212 = __loadI64($l14 + 5464);
__storeI64($l14 + 848, $t1212);
$t1213 = __loadI64($l14 + 5472);
__storeI64($l14 + 856, $t1213);
$t1214 = __loadI64($l14 + 5480);
__storeI64($l14 + 864, $t1214);
$t1215 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l14 + 840) & 0xFFFFFFFF);
$l9 = $t1215;
__storeI64($l14 + 816, 0);
__storeI64($l14 + 808, 0);
__storeF64($l14 + 832, $l63);
__storeF64($l14 + 824, $l67);
F145::run(($l14 + 1808) & 0xFFFFFFFF, 6, ($l14 + 808) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l14 + 1920) & 0xFFFFFFFF);
do {
$t1216 = ($l35 === 0);
if ($t1216) { break 1; }
F85::run($l32);
} while (false);
do {
$t1217 = ($l34 === 0);
if ($t1217) { break 1; }
$t1218 = F147::run(($l14 + 1808) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l6 = $t1218;
$t1219 = __loadI64($l1 + 3088);
$l20 = $t1219;
$t1220 = !__ltu64($l6, $l20);
if ($t1220) { break 4; }
$t1221 = __loadI32($l1 + 3080);
$l9 = $t1221;
do {
$t1222 = __loadI64($l1 + 3096);
$t1223 = ($t1222 !== 0);
if ($t1223) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l20);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l9);
F148::run(($l14 + 5608) & 0xFFFFFFFF, $l20, $l20, 399551995);
$t1224 = __loadI32($l14 + 5608);
$l9 = $t1224;
$t1225 = __loadI64($l14 + 5616);
$l20 = $t1225;
$t1226 = __loadI64($l14 + 5624);
__storeI64($l1 + 3096, $t1226);
__storeI64($l1 + 3088, $l20);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeF64((($l9 + 184) & 0xFFFFFFFF), $l68);
__storeF64((($l9 + 176) & 0xFFFFFFFF), $l67);
__storeF64((($l9 + 168) & 0xFFFFFFFF), $l65);
__storeI64((($l9 + 160) & 0xFFFFFFFF), 0);
__storeI328((($l9 + 152) & 0xFFFFFFFF), 1);
} while (false);
do {
$t1227 = ($l3 === 4294967295);
if ($t1227) { break 1; }
F815::run($l1, ($l14 + 1808) & 0xFFFFFFFF, $l3, ($l14 + 5432) & 0xFFFFFFFF);
do {
$t1228 = __loadI64($l14 + 5448);
$t1229 = ($t1228 < 1);
if ($t1229) { break 1; }
F64::run(($l14 + 5432) & 0xFFFFFFFF);
} while (false);
F908::run($l1, $l2, ($l14 + 1808) & 0xFFFFFFFF);
$l9 = ($l14 + 1808) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = ($l14 + 1808) & 0xFFFFFFFF;
$t1230 = __loadI64($l14 + 5448);
$t1231 = ($t1230 < 1);
if ($t1231) { break 1; }
F64::run(($l14 + 5432) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, $l9, 104);
$__bloodpdfEngineG0 = ($l14 + 5632) & 0xFFFFFFFF;
return;
} while (false);
F45::run(199775997, 450);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 562);
throw new \RuntimeException('wasm trap: unreachable');
}
}
