<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F936 {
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
$l72 = 0.0;
$l73 = 0.0;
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
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0.0;
$l92 = 0.0;
$l93 = 0;
$l94 = 0.0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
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
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $l4;
$t1 = !(($l16 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = ($t2 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t3 = ($l3 === 4294967295);
if ($t3) { break 1; }
if (($addr = $l1 + 3667) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
if (($addr = $l17 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l15 = (int)(($t6 < 2));
} while (false);
$t7 = __loadI328U((($l17 + 1464) & 0xFFFFFFFF));
$l18 = $t7;
if (($addr = $l17 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t8;
__storeI328($l1 + 3667, 0);
F142::run(($l14 + 5520) & 0xFFFFFFFF, $l17, $l7);
F143::run(($l14 + 5488) & 0xFFFFFFFF, $l17);
F507::run(($l14 + 5456) & 0xFFFFFFFF, $l17, $l7);
do {
$t9 = ($l3 === 4294967295);
if ($t9) { break 1; }
F937::run(($l14 + 408) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3, $l9);
if (($addr = $l14 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1032, $t10);
if (($addr = $l14 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1024, $t11);
if (($addr = $l14 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1016, $t12);
break 4;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t13;
__storeI64($l14 + 1032, $l20);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1024, $t14);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l14 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 5448, $t18);
if (($addr = $l14 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 5440, $t19);
if (($addr = $l14 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l17 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t23;
$t24 = $l24;
if ($t24) { break 1; }
if (($addr = $l17 + 2912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t25;
if (($addr = $l17 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t26;
} while (false);
$l9 = ($l17 + 1632) & 0xFFFFFFFF;
$l25 = ($l17 + 1680) & 0xFFFFFFFF;
do {
do {
if (($addr = $l17 + 3080) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = $t27;
if ($t28) { break 1; }
$l26 = 0;
break 2;
} while (false);
$t29 = __loadI328U((($l17 + 1464) & 0xFFFFFFFF));
$l26 = (int)(($t29 !== 0));
} while (false);
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t30;
if (($addr = $l25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t31;
F523::run(($l14 + 5416) & 0xFFFFFFFF, ($l17 + 2696) & 0xFFFFFFFF);
F523::run(($l14 + 5400) & 0xFFFFFFFF, ($l17 + 2728) & 0xFFFFFFFF);
F523::run(($l14 + 5384) & 0xFFFFFFFF, ($l17 + 2744) & 0xFFFFFFFF);
F523::run(($l14 + 5368) & 0xFFFFFFFF, ($l17 + 2712) & 0xFFFFFFFF);
F938::run(($l14 + 392) & 0xFFFFFFFF, $l1, $l3, 1);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l14 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t32;
$t33 = (($l20 & 255) !== 1);
if ($t33) { break 1; }
$l20 = (($l20 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = !(($l20 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN));
if ($t35) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l14 + 2240) & 0xFFFFFFFF, ($t36 + (__mul32((($l20 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l14 + 2240) & 0xFFFFFFFF);
do {
do {
if (($addr = $l14 + 4632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t37;
if (($addr = $l14 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t38;
$t39 = (((int)((($l29 | $l20) === 0))) === 0);
if ($t39) { break 1; }
$l20 = 0;
if (($addr = $l14 + 4656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 === 0);
if ($t41) { break 2; }
} while (false);
if (($addr = $l14 + 4624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 4672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 4648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 4656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t45;
if (($addr = $l1 + 3596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F939::run($l1, (($l29 === 0)) ? 1298688 : $t42, $l29, (($l20 === 0)) ? 1298688 : $t43, $l20, (($l30 === 0)) ? 1298688 : $t44, $l30, $t46);
} while (false);
F865::run(($l14 + 2240) & 0xFFFFFFFF);
} while (false);
$l31 = ($l17 + 1448) & 0xFFFFFFFF;
F940::run(($l14 + 2008) & 0xFFFFFFFF, $l1, $l3, $l5, $l6);
if (($addr = $l14 + 2008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t47;
$l33 = 0;
__storeI64($l14 + 2008, 0);
if (($addr = $l14 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t48;
__storeI64($l14 + 2016, 0);
if (($addr = $l14 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t49;
__storeI64($l14 + 2024, 0);
if (($addr = $l14 + 2032) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t50;
__storeI64($l14 + 2032, 0);
if (($addr = $l14 + 2040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t51;
__storeI64($l14 + 2040, 0);
if (($addr = $l14 + 2048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t52;
__storeI64($l14 + 2048, 0);
if (($addr = $l14 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t53;
__storeI64($l14 + 2072, 0);
if (($addr = $l14 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t54;
__storeI64($l14 + 2064, 0);
if (($addr = $l14 + 2056) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t55;
__storeI64($l14 + 2056, 0);
if (($addr = $l14 + 2080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t56;
__storeI64($l14 + 2080, 0);
if (($addr = $l14 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t57;
if (($addr = $l14 + 2096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t58;
__storeI64($l14 + 2096, 0);
__storeI64($l14 + 2088, 0);
if (($addr = $l14 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t59;
if (($addr = $l14 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t60;
if (($addr = $l14 + 2104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t61;
__storeI64($l14 + 2120, 0);
__storeI64($l14 + 2112, 0);
__storeI64($l14 + 2104, 0);
if (($addr = $l14 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t62;
if (($addr = $l14 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t63;
if (($addr = $l14 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t64;
__storeI64($l14 + 2144, 0);
__storeI64($l14 + 2136, 0);
__storeI64($l14 + 2128, 0);
if (($addr = $l14 + 2168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t65;
if (($addr = $l14 + 2160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t66;
if (($addr = $l14 + 2152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t67;
__storeI64($l14 + 2168, 0);
__storeI64($l14 + 2160, 0);
__storeI64($l14 + 2152, 0);
if (($addr = $l14 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t68;
if (($addr = $l14 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t69;
if (($addr = $l14 + 2176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t70;
if (($addr = $l14 + 2232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t71;
__storeI64($l14 + 2192, 0);
__storeI64($l14 + 2184, 0);
__storeI64($l14 + 2176, 0);
if (($addr = $l14 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t72;
if (($addr = $l14 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t73;
if (($addr = $l14 + 2200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = $t74;
__storeI64($l14 + 2216, 0);
__storeI64($l14 + 2208, 0);
__storeI64($l14 + 2200, 0);
if (($addr = $l14 + 2224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = $t75;
$t76 = ($l61 !== 0);
if ($t76) { break 2; }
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
if (($addr = $l14 + 5416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5428) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$t87 = F941::run($t85, $t86);
$l62 = $t87 * (0.5);
if (($addr = $l14 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5380) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t89 = \ord($__bloodpdfEngineM[$addr]);
$t90 = F941::run($t88, $t89);
$l63 = $t90 * (0.5);
if (($addr = $l14 + 5400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5412) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$t93 = F941::run($t91, $t92);
$l64 = $t93 * (0.5);
if (($addr = $l14 + 5384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5396) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = F941::run($t94, $t95);
$l65 = $t96 * (0.5);
break 2;
} while (false);
if (($addr = $l14 + 5544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 2000, $t97);
if (($addr = $l14 + 5536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1992, $t98);
if (($addr = $l14 + 5528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1984, $t99);
if (($addr = $l14 + 5520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1976, $t100);
if (($addr = $l14 + 5512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l65 = $t101;
if (($addr = $l14 + 5504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l64 = $t102;
if (($addr = $l14 + 5496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t103;
if (($addr = $l14 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l62 = $t104;
} while (false);
$l66 = ($l14 + 904) & 0xFFFFFFFF;
$l36 = ((($l14 + 840) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
__storeF64($l14 + 1968, $l65);
__storeF64($l14 + 1960, $l64);
__storeF64($l14 + 1952, $l63);
__storeF64($l14 + 1944, $l62);
$l67 = 0.0;
$l6 = 0;
if (($addr = $l14 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l68 = $t105;
if (($addr = $l14 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l69 = $t106;
if (($addr = $l14 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l70 = $t107;
if (($addr = $l14 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t108;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l32 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l34 === $l6);
if ($t109) { break 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F942::run(($l14 + 480) & 0xFFFFFFFF, $l1, $l2, $t110, 0);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l14 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $t111;
$t112 = ($l67 > $l72);
if ($t112) { continue 1; }
$t113 = ($l72 != $l72);
if ($t113) { continue 1; }
break;
}
$l67 = (($l67 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1]) : $l72;
continue 2;
} while (false);
break;
}
$l73 = $l63 + ($l65 + ($l71 + $l70));
do {
do {
$t114 = (($l10 & 255) !== 1);
if ($t114) { break 1; }
$l72 = 0.0;
$l63 = $l11 - $l73;
$t115 = (((int)(($l63 >= (0.0)))) === 0);
if ($t115) { break 2; }
$l72 = $l63;
$t116 = ($l63 != (0.0));
if ($t116) { break 2; }
$l72 = 0.0;
break 2;
} while (false);
F508::run(($l14 + 32) & 0xFFFFFFFF, $l31, $l7);
do {
if (($addr = $l14 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = ($t117 !== 1);
if ($t118) { break 1; }
$t119 = __loadI328U((($l17 + 3037) & 0xFFFFFFFF));
if (($addr = $l14 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t121 = F509::run($t119, \unpack('e', \pack('q', $t120))[1], $l70, $l71, $l63, $l65);
$t122 = F510::run($l17, $t121, $l7, $l70, $l71, $l63, $l65);
$l72 = $t122;
break 2;
} while (false);
$t123 = F510::run($l17, 0.0, $l7, $l70, $l71, $l63, $l65);
$l72 = $t123;
} while (false);
$l63 = $l69 + $l68;
do {
$l72 = $l73 + $l72;
$t124 = ($l72 > $l67);
if ($t124) { break 1; }
$t125 = ($l67 != $l67);
if ($t125) { break 1; }
do {
$t126 = ($l72 == $l67);
if ($t126) { break 1; }
$l72 = $l67;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
} while (false);
$l67 = $l62 + $l63;
do {
$t127 = $l10 & 255;
if ($t127) { break 1; }
F511::run((int)((($l28 & 255) === 0)), (int)((($l27 & 255) === 0)), $l7, $l72, ($l14 + 5456) & 0xFFFFFFFF);
} while (false);
$l65 = $l64 + $l67;
$l41 = ($l56 + 37) & 0xFFFFFFFF;
$l20 = 0;
$l61 = 0;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l41 + (__mul32((($l20 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l5;
$t128 = ($l55 === $l20);
if ($t128) { break 5; }
$l5 = ($l9 + 40) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$t130 = $t129;
if ($t130) { continue 1; }
break;
}
$l25 = ($l9 + 4294967259) & 0xFFFFFFFF;
if (($addr = $l25 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t131;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l29;
$l9 = (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 28;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t132 = ($l29 === $l6);
if ($t132) { continue 7; }
$t133 = ($l30 === $l6);
if ($t133) { break 2; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t134;
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 32) & 0xFFFFFFFF;
$l9 = $l19;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t135 = \ord($__bloodpdfEngineM[$addr]);
$t136 = $t135;
if ($t136) { continue 1; }
break;
}
do {
$t137 = __loadI32((((($l18 + $l19) & 0xFFFFFFFF) + 4294967236) & 0xFFFFFFFF) + 24);
$l5 = $t137;
$t138 = ($l5 !== 4294967295);
if ($t138) { break 1; }
$l63 = 0.0;
break 5;
} while (false);
$l9 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = !(($l5 ^ \PHP_INT_MIN) < ($t139 ^ \PHP_INT_MIN));
if ($t140) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t142 = __loadI32((($t141 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t142;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t144 = !(($l9 ^ \PHP_INT_MIN) < ($t143 ^ \PHP_INT_MIN));
if ($t144) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t145 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F508::run(($l14 + 16) & 0xFFFFFFFF, ($l9 + 1472) & 0xFFFFFFFF, $l8);
$l11 = 0.0;
do {
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = ($t146 !== 1);
if ($t147) { break 1; }
do {
if (($addr = $l14 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = \unpack('e', \pack('q', $t148))[1];
$t149 = (((int)(($l11 >= (0.0)))) === 0);
if ($t149) { break 1; }
$t150 = ($l11 != (0.0));
if ($t150) { break 2; }
} while (false);
$l11 = 0.0;
} while (false);
F508::run($l14, ($l9 + 1544) & 0xFFFFFFFF, $l8);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 !== 1);
if ($t152) { break 3; }
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t153;
$l63 = \unpack('e', \pack('q', $l30))[1];
$t154 = ($l11 > $l63);
if ($t154) { break 3; }
$t155 = ($l63 != $l63);
if ($t155) { break 3; }
$t156 = ($l11 != $l63);
if ($t156) { break 4; }
$l63 = \unpack('e', \pack('q', ($l30 & (\unpack('q', \pack('e', $l11))[1]))))[1];
break 4;
} while (false);
F48::run(199775997, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 389);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l63 = $l11;
} while (false);
do {
$l61 = (\is_int($v64 = $l61 + 1) ? $v64 : __add64($l61, 1));
$t157 = ($l61 === 0);
if ($t157) { break 1; }
$l67 = $l67 + $l63;
continue 2;
} while (false);
break;
}
break;
}
F45::run(199775997, 433);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l74 = ((($l14 + 648) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l75 = ($l14 + 944) & 0xFFFFFFFF;
$l76 = (int)(($l19 === 2));
$l77 = (int)(($l18 === 2));
$l18 = 0;
$l30 = 0;
$l19 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l78 = $l33;
$l66 = $l18;
$t158 = ($l30 === $l55);
if ($t158) { break 2; }
$l25 = ($l56 + (__mul32((($l30 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l25 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t159;
$l33 = (\is_int($v64 = $l78 + $l20) ? $v64 : __add64($l78, $l20));
$t160 = (($l33 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN));
if ($t160) { break 3; }
if (($addr = $l25 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t161 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t161;
do {
do {
$t162 = __loadI328U((($l25 + 24) & 0xFFFFFFFF));
$t163 = ($t162 === 0);
if ($t163) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t165 = __loadI32((($l25 + 32) & 0xFFFFFFFF));
$l5 = $t165;
$t166 = !(($l5 ^ \PHP_INT_MIN) < ($t164 ^ \PHP_INT_MIN));
if ($t166) { break 6; }
$l18 = 1;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t167 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t168 = F943::run($l5);
$t169 = $t168 & 1;
if ($t169) { break 2; }
$t170 = __loadI328U((($l5 + 1488) & 0xFFFFFFFF));
$t171 = $t170;
if ($t171) { break 2; }
$t172 = F252::run(($l5 + 1544) & 0xFFFFFFFF, -1.0);
$t173 = ($t172 > (0.0));
if ($t173) { break 2; }
} while (false);
$l18 = $l66;
} while (false);
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$l19 = (((int)(($l9 === 8))) & ((int)(((127 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))))) | $l19;
$t174 = ((255 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t174) { continue 1; }
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l20;
$l5 = (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l5;
$t175 = ($l20 === $l6);
if ($t175) { continue 3; }
$t176 = ($l29 === $l6);
if ($t176) { break 7; }
$l5 = ($l9 + 32) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t177 = ($l24 === 0);
if ($t177) { continue 1; }
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t179 = __loadI32((($t178 + $l9) & 0xFFFFFFFF));
$l9 = $t179;
$t180 = ($l9 === 4294967295);
if ($t180) { continue 1; }
break;
}
$l5 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t182 = !(($l9 ^ \PHP_INT_MIN) < ($t181 ^ \PHP_INT_MIN));
if ($t182) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t184 = __loadI32((($t183 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t184;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t186 = !(($l5 ^ \PHP_INT_MIN) < ($t185 ^ \PHP_INT_MIN));
if ($t186) { break 7; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t188 = F943::run(($t187 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l18 = $t188 | $l18;
continue 1;
}
break;
}
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t190 = !(($l16 ^ \PHP_INT_MIN) < ($t189 ^ \PHP_INT_MIN));
if ($t190) { break 5; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t192 = __loadI328U((((($t191 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l79 = $t192;
do {
do {
do {
do {
$t193 = ($l24 === 0);
if ($t193) { break 1; }
$t194 = ($l78 === 0);
if ($t194) { break 1; }
$t195 = $l15 & $l19;
if ($t195) { break 1; }
F944::run($l75, $l1, (($l55 === 0)) ? 1298688 : $l56, $l55, (($l49 === 0)) ? 1298688 : $l50, $l49, (($l52 === 0)) ? 1298688 : $l53, $l52, $l17, $l61, $l78, (int)((($l79 & 255) !== 0)));
__storeI328($l14 + 936, 1);
__copy($__bloodpdfEngineM, ($l14 + 1728) & 0xFFFFFFFF, ($l14 + 936) & 0xFFFFFFFF, 80);
break 2;
} while (false);
__storeI328($l14 + 936, 0);
__copy($__bloodpdfEngineM, ($l14 + 1728) & 0xFFFFFFFF, ($l14 + 936) & 0xFFFFFFFF, 80);
$t196 = ($l24 === 0);
if ($t196) { break 2; }
} while (false);
do {
do {
if (($addr = $l14 + 1728) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t197 = \ord($__bloodpdfEngineM[$addr]);
$t198 = ($t197 === 0);
if ($t198) { break 1; }
$l6 = 0;
F20::run(($l14 + 368) & 0xFFFFFFFF, $l78, 0, $l61, 0);
if (($addr = $l14 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = (int)(($t199 !== 0));
$l73 = 0.0;
if (($addr = $l14 + 1736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t200;
if (($addr = $l14 + 1744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t201;
if (($addr = $l14 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t202;
$l65 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l19 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l9 = ($l19 + (__mul32(((((\is_int($v64 = $l29 + $l6) ? $v64 : __add64($l29, $l6))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t203 = ($l61 === $l6);
if ($t203) { break 2; }
$t204 = ($l20 === $l6);
if ($t204) { break 13; }
do {
$t205 = F945::run($l5);
$l72 = $t205;
$t206 = ($l65 > $l72);
if ($t206) { break 1; }
$t207 = ($l72 != $l72);
if ($t207) { break 1; }
do {
$t208 = ($l65 == $l72);
if ($t208) { break 1; }
$l65 = $l72;
break 2;
} while (false);
$l65 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l65))[1]))))[1];
} while (false);
$t209 = $l18;
if ($t209) { break 14; }
$t210 = !__ltu64(((\is_int($v64 = $l29 + $l6) ? $v64 : __add64($l29, $l6))), $l20);
if ($t210) { break 15; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t211 = F945::run($l9);
$l72 = $t211;
$l25 = ($l9 + 24) & 0xFFFFFFFF;
$l9 = $l25;
$t212 = ($l73 > $l72);
if ($t212) { continue 1; }
$l9 = $l25;
$t213 = ($l72 != $l72);
if ($t213) { continue 1; }
break;
}
$l73 = (($l73 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l72;
continue 2;
} while (false);
break;
}
$l30 = (\is_int($v64 = $l61 + 1) ? $v64 : __add64($l61, 1));
$t214 = ($l30 === 0);
if ($t214) { break 13; }
$l9 = $l79 & 255;
$l80 = ($l9) ? 0 : $l61;
$l81 = ($l9) ? $l61 : 0;
$l63 = 0.0;
if (($addr = $l14 + 1760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t215;
if (($addr = $l14 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t216;
$l6 = 0;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (\is_int($v64 = $l30 * $l6) ? $v64 : __mul64($l30, $l6));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t217 = ($l78 === $l6);
if ($t217) { break 4; }
F20::run(($l14 + 352) & 0xFFFFFFFF, $l6, 0, $l30, 0);
if (($addr = $l14 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t219 = (((int)(($t218 === 0))) === 0);
if ($t219) { break 16; }
if (($addr = $l14 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l82 = $t220;
$l29 = (\is_int($v64 = $l82 + $l81) ? $v64 : __add64($l82, $l81));
$t221 = (($l29 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN));
if ($t221) { break 17; }
$t222 = !(($l29 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t222) { break 18; }
do {
$t223 = F945::run(($l9 + (__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l72 = $t223;
$t224 = ($l67 > $l72);
if ($t224) { break 1; }
$t225 = ($l72 != $l72);
if ($t225) { break 1; }
do {
$t226 = ($l67 == $l72);
if ($t226) { break 1; }
$l67 = $l72;
break 2;
} while (false);
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
$l29 = (\is_int($v64 = $l20 + $l80) ? $v64 : __add64($l20, $l80));
$t227 = (($l29 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t227) { break 19; }
$t228 = !(($l29 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t228) { break 20; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l20 = (\is_int($v64 = $l20 + $l30) ? $v64 : __add64($l20, $l30));
$t229 = F945::run(($l9 + (__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l72 = $t229;
$t230 = ($l63 > $l72);
if ($t230) { continue 1; }
$t231 = ($l72 != $l72);
if ($t231) { continue 1; }
break;
}
$l63 = (($l63 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l63))[1]))))[1]) : $l72;
continue 1;
}
} while (false);
$l83 = ($l56 + 8) & 0xFFFFFFFF;
$l18 = 0;
$l30 = 0;
if (($addr = $l14 + 5416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5428) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t233 = \ord($__bloodpdfEngineM[$addr]);
$t234 = F941::run($t232, $t233);
$l65 = $t234;
if (($addr = $l14 + 5400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5412) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t236 = \ord($__bloodpdfEngineM[$addr]);
$t237 = F941::run($t235, $t236);
$l73 = $t237;
if (($addr = $l14 + 5384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5396) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t239 = \ord($__bloodpdfEngineM[$addr]);
$t240 = F941::run($t238, $t239);
$l67 = $t240;
if (($addr = $l14 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5380) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t242 = \ord($__bloodpdfEngineM[$addr]);
$t243 = F941::run($t241, $t242);
$l63 = $t243;
$l25 = 1;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l83 + (__mul32((($l30 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l5;
$l33 = $l30;
$t244 = ($l55 === $l33);
if ($t244) { break 2; }
$l5 = ($l9 + 40) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l33 + 1) ? $v64 : __add64($l33, 1));
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t245;
$t246 = ($l20 === 0);
if ($t246) { continue 1; }
break;
}
$l75 = ($l9 + 4294967288) & 0xFFFFFFFF;
do {
$t247 = $l18 & 1;
if ($t247) { break 1; }
if (($addr = $l75) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t248;
if (($addr = $l25 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t249;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l82 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l29;
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t250 = ($l29 === $l6);
if ($t250) { break 3; }
$t251 = ($l82 === $l6);
if ($t251) { break 23; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t252;
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l19;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t253 = \ord($__bloodpdfEngineM[$addr]);
$t254 = $t253;
if ($t254) { continue 1; }
break;
}
$l9 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t256 = __loadI32((((($l18 + $l19) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF));
$l5 = $t256;
$t257 = !(($l5 ^ \PHP_INT_MIN) < ($t255 ^ \PHP_INT_MIN));
if ($t257) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t259 = __loadI32((($t258 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t259;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t261 = !(($l9 ^ \PHP_INT_MIN) < ($t260 ^ \PHP_INT_MIN));
if ($t261) { break 23; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t262 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t263 = __loadF64((($l9 + 2696) & 0xFFFFFFFF));
$t264 = __loadI328U((($l9 + 2708) & 0xFFFFFFFF));
$t265 = F941::run($t263, $t264);
$l72 = $t265;
$t266 = ($l65 > $l72);
if ($t266) { continue 1; }
$t267 = ($l72 != $l72);
if ($t267) { continue 1; }
$l65 = (($l65 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l65))[1]))))[1]) : $l72;
continue 1;
}
} while (false);
$l78 = ((($l20 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN))) ? $l20 : 128;
if (($addr = $l75) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l75 = $t268;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t269 = ($l6 !== $l78);
if ($t269) { break 1; }
$l18 = 1;
$l25 = 0;
$l6 = $l33;
continue 4;
} while (false);
$l82 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l25 = ($l75 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t270 = __loadI64((($l25 + 8) & 0xFFFFFFFF));
$l20 = $t270;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l20;
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t271 = ($l20 !== $l6);
if ($t271) { break 1; }
$l6 = $l82;
continue 4;
} while (false);
$t272 = ($l29 === $l6);
if ($t272) { break 25; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t273;
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l19;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t274 = \ord($__bloodpdfEngineM[$addr]);
$t275 = $t274 & 1;
if ($t275) { continue 1; }
break;
}
$l9 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = ((($l18 + $l19) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t277;
$t278 = !(($l18 ^ \PHP_INT_MIN) < ($t276 ^ \PHP_INT_MIN));
if ($t278) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t280 = __loadI32((($t279 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t280;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t282 = !(($l9 ^ \PHP_INT_MIN) < ($t281 ^ \PHP_INT_MIN));
if ($t282) { break 25; }
$t283 = __loadI6416U($l5 + 20);
$l29 = $t283;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($t284 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
if (($addr = $l5 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t285;
$t286 = $l9;
if ($t286) { break 1; }
if (($addr = $l18 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t288 = __loadI328U((($l18 + 2756) & 0xFFFFFFFF));
$t289 = F941::run($t287, $t288);
$l72 = $t289;
$t290 = ($l67 > $l72);
if ($t290) { break 1; }
$t291 = ($l72 != $l72);
if ($t291) { break 1; }
do {
$t292 = ($l67 == $l72);
if ($t292) { break 1; }
$l67 = $l72;
break 2;
} while (false);
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
$t293 = __ltu64(((\is_int($v64 = $l29 + $l9) ? $v64 : __add64($l29, $l9))), $l61);
if ($t293) { continue 1; }
if (($addr = $l18 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t295 = __loadI328U((($l18 + 2724) & 0xFFFFFFFF));
$t296 = F941::run($t294, $t295);
$l72 = $t296;
$t297 = ($l63 > $l72);
if ($t297) { continue 1; }
$t298 = ($l72 != $l72);
if ($t298) { continue 1; }
$l63 = (($l63 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l63))[1]))))[1]) : $l72;
continue 1;
}
break;
}
} while (false);
break;
}
$t299 = $l25 & 1;
if ($t299) { break 1; }
$t300 = !(($l6 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t300) { break 23; }
$l9 = ($l56 + (__mul32((($l6 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t301;
$l20 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t302 = (($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t302) { break 22; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = ($t303 + (((($l20 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t304 = __loadI64((($l19 + 8) & 0xFFFFFFFF));
$l20 = $t304;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l20;
$l9 = ((__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t305 = ($l20 === $l6);
if ($t305) { break 3; }
$t306 = ($l29 === $l6);
if ($t306) { break 26; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t307;
$l5 = ($l25 + $l9) & 0xFFFFFFFF;
$l18 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l18;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t308 = \ord($__bloodpdfEngineM[$addr]);
$t309 = $t308;
if ($t309) { continue 1; }
break;
}
$l9 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t311 = __loadI32((((($l25 + $l18) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF));
$l5 = $t311;
$t312 = !(($l5 ^ \PHP_INT_MIN) < ($t310 ^ \PHP_INT_MIN));
if ($t312) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t314 = __loadI32((($t313 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t314;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t316 = !(($l9 ^ \PHP_INT_MIN) < ($t315 ^ \PHP_INT_MIN));
if ($t316) { break 26; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t317 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t318 = __loadF64((($l9 + 2728) & 0xFFFFFFFF));
$t319 = __loadI328U((($l9 + 2740) & 0xFFFFFFFF));
$t320 = F941::run($t318, $t319);
$l72 = $t320;
$t321 = ($l73 > $l72);
if ($t321) { continue 1; }
$t322 = ($l72 != $l72);
if ($t322) { continue 1; }
$l73 = (($l73 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l72;
continue 1;
}
} while (false);
$l64 = $l65 * (0.5);
$l70 = $l73 * (0.5);
$l73 = $l67 * (0.5);
$l62 = $l63 * (0.5);
$l63 = 0.0;
$l72 = 0.0;
$l65 = 0.0;
$l67 = 0.0;
break 2;
} while (false);
if (($addr = $l14 + 5544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t323;
if (($addr = $l14 + 5536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l65 = $t324;
if (($addr = $l14 + 5528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $t325;
if (($addr = $l14 + 5520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t326;
$l64 = 0.0;
$l70 = 0.0;
$l73 = 0.0;
$l62 = 0.0;
} while (false);
__storeF64($l14 + 1696, $l63);
__storeF64($l14 + 1704, $l72);
__storeF64($l14 + 1712, $l65);
__storeF64($l14 + 1720, $l67);
if (($addr = $l14 + 5504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t327;
if (($addr = $l14 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l68 = $t328;
if (($addr = $l14 + 5496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l84 = ($l24) ? $l62 : $t329;
if (($addr = $l14 + 5512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l85 = ($l24) ? $l73 : $t330;
$l86 = $l84 + ($l85 + ($l67 + $l72));
do {
$t331 = (($l10 & 255) === 1);
if ($t331) { break 1; }
F508::run(($l14 + 336) & 0xFFFFFFFF, $l31, $l7);
do {
if (($addr = $l14 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t333 = ($t332 !== 1);
if ($t333) { break 1; }
$t334 = __loadI328U((($l17 + 3037) & 0xFFFFFFFF));
if (($addr = $l14 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t336 = F509::run($t334, \unpack('e', \pack('q', $t335))[1], $l72, $l67, $l84, $l85);
$t337 = F510::run($l17, $t336, $l7, $l72, $l67, $l84, $l85);
$l11 = $l86 + $t337;
break 2;
} while (false);
$l11 = 0.0;
if (($addr = $l14 + 5480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l73 = ($l7 - (($l28 & 255) ? $t338 : (0.0))) - (($l27 & 255) ? $t339 : (0.0));
$t340 = (((int)(($l73 >= (0.0)))) === 0);
if ($t340) { break 1; }
$l11 = $l73;
$t341 = ($l73 != (0.0));
if ($t341) { break 1; }
$l11 = 0.0;
} while (false);
$l87 = 0.0;
$l83 = 0;
do {
$t342 = $l21;
if ($t342) { break 1; }
$l88 = 0.0;
$l89 = 0.0;
break 26;
} while (false);
F508::run(($l14 + 320) & 0xFFFFFFFF, ($l17 + 1496) & 0xFFFFFFFF, $l7);
$l88 = 0.0;
$l89 = 0.0;
if (($addr = $l14 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t344 = ($t343 === 1);
if ($t344) { break 23; }
break 24;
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
$l6 = (\is_int($v64 = $l61 + 1) ? $v64 : __add64($l61, 1));
$t345 = (((int)(($l6 === 0))) === 0);
if ($t345) { break 1; }
F45::run(199775997, 1237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l89 = 0.0;
$t346 = __loadI328U((($l17 + 3037) & 0xFFFFFFFF));
if (($addr = $l14 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t348 = F509::run($t346, \unpack('e', \pack('q', $t347))[1], $l72, $l67, $l84, $l85);
$l73 = $t348 - ($l22 * (__u64tof($l6)));
$t349 = (((int)(($l73 >= (0.0)))) === 0);
if ($t349) { break 1; }
$l89 = $l73;
$t350 = ($l73 != (0.0));
if ($t350) { break 1; }
$l89 = 0.0;
} while (false);
F508::run(($l14 + 304) & 0xFFFFFFFF, ($l17 + 1520) & 0xFFFFFFFF, $l7);
if (($addr = $l14 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t352 = ($t351 !== 1);
if ($t352) { break 1; }
$l6 = (\is_int($v64 = $l61 + 1) ? $v64 : __add64($l61, 1));
$t353 = ($l6 === 0);
if ($t353) { break 2; }
$l88 = 0.0;
do {
$t354 = __loadI328U((($l17 + 3037) & 0xFFFFFFFF));
if (($addr = $l14 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t356 = F509::run($t354, \unpack('e', \pack('q', $t355))[1], $l72, $l67, $l84, $l85);
$l72 = $t356 - ($l22 * (__u64tof($l6)));
$t357 = (((int)(($l72 >= (0.0)))) === 0);
if ($t357) { break 1; }
$l88 = $l72;
$t358 = ($l72 != (0.0));
if ($t358) { break 1; }
$l88 = 0.0;
} while (false);
$l83 = 1;
do {
$t359 = (((int)(($l89 > $l88))) === 0);
if ($t359) { break 1; }
$l88 = $l89;
break 2;
} while (false);
$t360 = ($l89 != $l88);
if ($t360) { break 1; }
$l88 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l89))[1]))))[1];
} while (false);
do {
$l72 = $l11 - $l86;
$t361 = (((int)(($l72 >= (0.0)))) === 0);
if ($t361) { break 1; }
$l87 = $l72;
$t362 = ($l72 != (0.0));
if ($t362) { break 1; }
$l87 = 0.0;
} while (false);
$l6 = (\is_int($v64 = $l61 + 1) ? $v64 : __add64($l61, 1));
$t363 = ($l6 === 0);
if ($t363) { break 2; }
$l90 = ($l24) ? $l64 : $l68;
$l63 = $l63 + $l65;
$l67 = 10.0;
do {
$l72 = $l87 - ($l22 * (__u64tof($l6)));
$t364 = ($l72 < (10.0));
if ($t364) { break 1; }
$t365 = ($l72 != $l72);
if ($t365) { break 1; }
$l67 = $l72;
$t366 = ($l72 != (10.0));
if ($t366) { break 1; }
$l67 = 10.0;
} while (false);
$l9 = $l57 | $l66;
$l91 = ($l24) ? $l70 : $l71;
$l72 = $l90 + $l63;
$t367 = ($l83 === 0);
if ($t367) { break 3; }
$t368 = ($l67 < $l88);
if ($t368) { break 3; }
$t369 = ($l88 != $l88);
if ($t369) { break 3; }
$l92 = $l88;
$t370 = ($l67 != $l88);
if ($t370) { break 4; }
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) | (\unpack('q', \pack('e', $l67))[1]))))[1];
break 4;
} while (false);
F45::run(199775997, 1263);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(199775997, 1286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l92 = $l67;
} while (false);
$l93 = $l24 & $l9;
$l94 = $l91 + $l72;
$l65 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l32 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t371 = ($l34 === $l6);
if ($t371) { break 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F942::run(($l14 + 480) & 0xFFFFFFFF, $l1, $l2, $t372, 0);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l14 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $t373;
$t374 = ($l65 > $l72);
if ($t374) { continue 1; }
$t375 = ($l72 != $l72);
if ($t375) { continue 1; }
break;
}
$l65 = (($l65 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l65))[1]))))[1]) : $l72;
continue 2;
} while (false);
break;
}
$l72 = 0.0;
do {
$l67 = ($l65 - $l86) - ($l22 * (__u64tof(((\is_int($v64 = $l61 + 1) ? $v64 : __add64($l61, 1))))));
$t376 = (((int)(($l67 >= (0.0)))) === 0);
if ($t376) { break 1; }
$l72 = $l67;
$t377 = ($l67 != (0.0));
if ($t377) { break 1; }
$l72 = 0.0;
} while (false);
do {
$t378 = ($l89 > $l72);
if ($t378) { break 1; }
do {
$t379 = ($l89 == $l72);
if ($t379) { break 1; }
$l89 = $l72;
break 2;
} while (false);
$l89 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l89))[1]))))[1];
} while (false);
$t380 = F292::run($l61, 16, 399551995);
$l19 = ($t380 & 0xFFFFFFFF);
$l25 = 0;
do {
$l9 = ((($l61 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l5 = (int)(($l9 === 0));
$t381 = $l5;
if ($t381) { break 1; }
__fill($__bloodpdfEngineM, $l19, 0, $l9);
} while (false);
__storeI64($l14 + 1688, $l61);
__storeI64($l14 + 1680, $l61);
__storeI32($l14 + 1676, 0);
__storeI32($l14 + 1672, $l19);
$t382 = F292::run($l61, 16, 399551995);
$l31 = ($t382 & 0xFFFFFFFF);
do {
$t383 = $l5;
if ($t383) { break 1; }
__fill($__bloodpdfEngineM, $l31, 0, $l9);
} while (false);
$t384 = F267::run($l61, 8, 399551995);
$l6 = $t384;
__storeI64($l14 + 1640, $l61);
__storeI64($l14 + 1632, $l61);
__storeI32($l14 + 1628, 0);
$l66 = ($l6 & 0xFFFFFFFF);
__storeI32($l14 + 1624, $l66);
$t385 = F267::run($l61, 8, 399551995);
$l6 = $t385;
__storeI64($l14 + 1616, $l61);
__storeI64($l14 + 1608, $l61);
__storeI32($l14 + 1604, 0);
$l17 = ($l6 & 0xFFFFFFFF);
__storeI32($l14 + 1600, $l17);
$t386 = F267::run($l61, 8, 399551995);
$l95 = $t386;
__storeI64($l14 + 1592, $l61);
__storeI64($l14 + 1584, $l61);
__storeI32($l14 + 1580, 0);
$l75 = ($l95 & 0xFFFFFFFF);
__storeI32($l14 + 1576, $l75);
$l20 = ((($l37 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l37 : $l61;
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
$t387 = ($l20 === $l6);
if ($t387) { break 1; }
$l18 = ($l36 + $l9) & 0xFFFFFFFF;
$t388 = __loadI328U((($l18 + 16) & 0xFFFFFFFF));
$t389 = ($t388 === 2);
if ($t389) { break 2; }
break 24;
} while (false);
__storeI64($l14 + 1664, $l61);
__storeI64($l14 + 1656, $l61);
__storeI32($l14 + 1648, $l31);
__storeI32($l14 + 1652, 0);
__storeI64($l14 + 1688, $l61);
__storeI64($l14 + 1680, $l61);
__storeI32($l14 + 1672, $l19);
__storeI32($l14 + 1676, 0);
do {
$t390 = ($l39 === 0);
if ($t390) { break 1; }
F85::run($l41);
} while (false);
do {
$t391 = ($l38 === 0);
if ($t391) { break 1; }
F85::run($l36);
} while (false);
$l96 = (int)(($l55 === 0));
$l97 = (($l59 === 0)) ? 1298688 : $l60;
if (($addr = $l14 + 5384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5396) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t393 = \ord($__bloodpdfEngineM[$addr]);
$t394 = F941::run($t392, $t393);
if (($addr = $l14 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 5380) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t396 = \ord($__bloodpdfEngineM[$addr]);
$t397 = F941::run($t395, $t396);
F946::run($l1, $l2, ($l96) ? 1298688 : $l56, $l55, $l97, $l59, $l92, $l22, $l24, $l26, $t394, $t397, ($l14 + 1728) & 0xFFFFFFFF, 0, ($l14 + 1672) & 0xFFFFFFFF, ($l14 + 1648) & 0xFFFFFFFF, ($l14 + 1624) & 0xFFFFFFFF, ($l14 + 1600) & 0xFFFFFFFF, ($l14 + 1576) & 0xFFFFFFFF);
if (($addr = $l14 + 1672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t398;
if (($addr = $l14 + 1680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t399;
$t400 = ($l26 === 0);
if ($t400) { break 4; }
$l5 = ($l25 + 4294967280) & 0xFFFFFFFF;
$l72 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t401 = ($l61 === $l6);
if ($t401) { break 4; }
$t402 = ($l29 === $l6);
if ($t402) { break 7; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t403 = \ord($__bloodpdfEngineM[$addr]);
$t404 = ($t403 !== 1);
if ($t404) { continue 1; }
break;
}
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $l72 + $t405;
continue 1;
}
} while (false);
$t406 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$l72 = $t406;
$t407 = (((int)(($l72 > (0.0)))) === 0);
if ($t407) { break 22; }
$t408 = !(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t408) { break 2; }
$l18 = ($l19 + $l25) & 0xFFFFFFFF;
__storeI64($l18, 1);
__storeF64((($l18 + 8) & 0xFFFFFFFF), $l72);
break 23;
} while (false);
$t409 = (((int)(($l72 > (100.0)))) === 0);
if ($t409) { break 6; }
if (($addr = $l14 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t410;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = ((($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l6;
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ((($l25 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t411 = ($l61 === $l6);
if ($t411) { break 8; }
$t412 = ($l20 === $l6);
if ($t412) { break 6; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t413 = \ord($__bloodpdfEngineM[$addr]);
$t414 = ($t413 !== 1);
if ($t414) { continue 1; }
break;
}
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = __fdiv(($t415 * (100.0)), $l72);
do {
$t416 = (((int)(($l30 === 0))) === 0);
if ($t416) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l29);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l25);
F947::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
__storeI32($l14 + 1676, 0);
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t417;
__storeI64($l14 + 1688, $l30);
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t418;
__storeI64($l14 + 1680, $l29);
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t419;
__storeI32($l14 + 1672, $l25);
} while (false);
$l9 = ($l25 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l9 + 8, $l67);
__storeI64($l9, 1);
continue 1;
}
} while (false);
F48::run(199775997, 1377);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l14 + 1676) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t420;
if (($addr = $l14 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t421;
$l6 = 0;
$l72 = 0.0;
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
$l20 = ((($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l6;
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = ((($l25 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t422 = ($l61 === $l6);
if ($t422) { break 2; }
$t423 = ($l20 === $l6);
if ($t423) { break 5; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t424 = \ord($__bloodpdfEngineM[$addr]);
$t425 = ($t424 !== 1);
if ($t425) { continue 1; }
break;
}
do {
do {
$l67 = (100.0) - $l72;
$t426 = (((int)(($l67 >= (0.0)))) === 0);
if ($t426) { break 1; }
$t427 = ($l67 != (0.0));
if ($t427) { break 2; }
} while (false);
$l67 = 0.0;
} while (false);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t429 = F372::run($t428, 0.0, $l67);
$l67 = $t429;
do {
$t430 = (((int)(($l30 === 0))) === 0);
if ($t430) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l29);
$l18 = 0;
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l25);
F947::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t431;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t432;
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t433;
} while (false);
$l9 = ($l25 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l9 + 8, $l67);
__storeI64($l9, 1);
$l72 = $l72 + $l67;
continue 2;
} while (false);
break;
}
__storeI64($l14 + 1688, $l30);
__storeI32($l14 + 1672, $l25);
__storeI64($l14 + 1680, $l29);
__storeI32($l14 + 1676, $l18);
} while (false);
$t434 = F267::run($l61, 8, 399551995);
$l98 = $t434;
$l41 = ($l98 & 0xFFFFFFFF);
do {
$t435 = ($l26 === 0);
if ($t435) { break 1; }
do {
if (($addr = $l14 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t437 = ($t436 === 0);
if ($t437) { break 1; }
$t438 = __loadI6432U($l14 + 1600);
F85::run($t438);
} while (false);
$l30 = 0;
if (($addr = $l14 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t440 = ($t439 === 0);
if ($t440) { break 13; }
$t441 = __loadI6432U($l14 + 1624);
F85::run($t441);
break 13;
} while (false);
do {
do {
$t442 = ($l21 === 0);
if ($t442) { break 1; }
$l80 = 0;
if (($addr = $l14 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t443;
if (($addr = $l14 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t444;
if (($addr = $l14 + 1600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t445;
if (($addr = $l14 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t446;
if (($addr = $l14 + 1624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t447;
if (($addr = $l14 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t448;
$l70 = 0.0;
$l64 = 0.0;
$l62 = 0.0;
$l73 = 0.0;
$l11 = 0.0;
break 2;
} while (false);
F85::run($l95 & 4294967295);
if (($addr = $l14 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t449;
if (($addr = $l14 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t450;
if (($addr = $l14 + 1600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t451;
if (($addr = $l14 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t452;
if (($addr = $l14 + 1624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t453;
if (($addr = $l14 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t454;
$l69 = $l92;
break 12;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l81 = ((($l29 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? $l80 : $l29;
$l78 = ((($l33 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? $l80 : $l33;
$l82 = ((($l20 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? $l80 : $l20;
$l19 = ($l80 & 0xFFFFFFFF);
$l9 = ($l19 << (3 & 31)) & 0xFFFFFFFF;
$l5 = ($l19 << (4 & 31)) & 0xFFFFFFFF;
$l6 = $l80;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t455 = ($l61 === $l6);
if ($t455) { break 2; }
$t456 = ($l82 === $l6);
if ($t456) { break 5; }
$t457 = ($l78 === $l6);
if ($t457) { break 6; }
$t458 = __loadF64((($l18 + $l9) & 0xFFFFFFFF));
$l67 = $t458;
$l72 = $l67;
do {
$l66 = ($l17 + $l9) & 0xFFFFFFFF;
if (($addr = $l66) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t459;
$t460 = ($l67 > $l63);
if ($t460) { break 1; }
$l72 = $l67;
$t461 = ($l63 != $l63);
if ($t461) { break 1; }
do {
$t462 = ($l67 == $l63);
if ($t462) { break 1; }
$l72 = $l63;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
__storeF64($l66, $l72);
$t463 = ($l81 === $l6);
if ($t463) { break 7; }
do {
do {
do {
do {
$l66 = ($l25 + $l5) & 0xFFFFFFFF;
if (($addr = $l66) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t464 = \ord($__bloodpdfEngineM[$addr]);
$t465 = $t464;
if ($t465) { break 1; }
$t466 = !(($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t466) { break 12; }
$l66 = ($l36 + $l5) & 0xFFFFFFFF;
if (($addr = $l66) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t467 = \ord($__bloodpdfEngineM[$addr]);
$t468 = ($t467 !== 1);
if ($t468) { break 3; }
$l72 = $l67;
$t469 = __loadF64((($l66 + 8) & 0xFFFFFFFF));
$l63 = $t469;
$t470 = ($l67 > $l63);
if ($t470) { break 3; }
$l72 = $l67;
$t471 = ($l63 != $l63);
if ($t471) { break 3; }
$t472 = ($l67 == $l63);
if ($t472) { break 2; }
$l72 = $l63;
break 3;
} while (false);
$l80 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l73 = $l73 + $l72;
$l11 = $l11 + $l67;
$t473 = __loadF64((($l66 + 8) & 0xFFFFFFFF));
$l67 = $t473;
$l64 = $l64 + $l67;
$t474 = (((int)(($l72 > (0.0)))) === 0);
if ($t474) { continue 6; }
$t475 = ($l67 > (0.001));
if ($t475) { break 3; }
continue 6;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l62 = $l62 + $l72;
$l73 = $l73 + $l72;
$l11 = $l11 + $l67;
continue 2;
} while (false);
break;
}
$t476 = !(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t476) { break 8; }
do {
do {
$t477 = __loadF64((($l75 + (($l19 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l72 - $t477;
$t478 = (((int)(($l72 >= (0.0)))) === 0);
if ($t478) { break 1; }
$t479 = ($l72 != (0.0));
if ($t479) { break 2; }
} while (false);
$l72 = 0.0;
} while (false);
$l72 = (__fdiv((100.0), $l67)) * $l72;
$t480 = ($l70 > $l72);
if ($t480) { continue 2; }
$t481 = ($l72 != $l72);
if ($t481) { continue 2; }
$l70 = (($l70 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1]) : $l72;
continue 2;
} while (false);
break;
}
F85::run($l95 & 4294967295);
$t482 = (((int)(($l64 > (0.001)))) === 0);
if ($t482) { break 10; }
do {
do {
do {
$t483 = ($l64 < (100.0));
if ($t483) { break 1; }
$t484 = ($l64 != (100.0));
if ($t484) { break 2; }
$t485 = (((int)(($l62 > (0.001)))) === 0);
if ($t485) { break 10; }
break 11;
} while (false);
$t486 = ($l62 > (0.001));
if ($t486) { break 2; }
break 9;
} while (false);
$t487 = ($l62 > (0.001));
if ($t487) { break 9; }
break 8;
} while (false);
$l72 = $l92;
$t488 = ($l64 >= (99.999));
if ($t488) { break 9; }
$l72 = $l62 * (__fdiv((100.0), ((100.0) - $l64)));
break 9;
} while (false);
F48::run(199775997, 1521);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1822);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1833);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1839);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1886);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l72 = 0.0;
break 2;
} while (false);
$l72 = $l92;
} while (false);
do {
$t489 = ($l72 > $l70);
if ($t489) { break 1; }
$t490 = ($l70 != $l70);
if ($t490) { break 1; }
do {
$t491 = ($l72 == $l70);
if ($t491) { break 1; }
$l72 = $l70;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
} while (false);
$t492 = ($l73 > $l72);
if ($t492) { break 1; }
$t493 = ($l72 != $l72);
if ($t493) { break 1; }
do {
$t494 = ($l73 == $l72);
if ($t494) { break 1; }
$l73 = $l72;
break 2;
} while (false);
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
} while (false);
$l72 = $l11;
do {
$t495 = ($l11 > $l73);
if ($t495) { break 1; }
$l72 = $l11;
$t496 = ($l73 != $l73);
if ($t496) { break 1; }
do {
$t497 = ($l11 == $l73);
if ($t497) { break 1; }
$l72 = $l73;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
do {
$t498 = F372::run($l92, $l11, $l72);
$l69 = $t498;
$t499 = ($l89 > $l69);
if ($t499) { break 1; }
$t500 = ($l69 != $l69);
if ($t500) { break 1; }
$t501 = ($l89 != $l69);
if ($t501) { break 2; }
$l69 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l69))[1]) & (\unpack('q', \pack('e', $l89))[1]))))[1];
break 2;
} while (false);
$l69 = $l89;
} while (false);
$t502 = F267::run($l61, 8, 399551995);
$l80 = $t502;
$l66 = ($l80 & 0xFFFFFFFF);
$t503 = F267::run($l61, 8, 399551995);
$l40 = $t503;
$l99 = ($l40 & 0xFFFFFFFF);
$l68 = 0.0;
$l81 = 0;
$l5 = 0;
$l9 = 0;
$l6 = 0;
$l78 = 0;
$l82 = 0;
$l100 = 0.0;
$l101 = 0.0;
$l102 = 0.0;
$l103 = 0.0;
$l71 = 0.0;
$l11 = 0.0;
$l64 = 0.0;
$l62 = 0.0;
$l73 = 0.0;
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
$t504 = ($l61 === $l6);
if ($t504) { break 1; }
$t505 = ($l20 === $l6);
if ($t505) { break 4; }
$t506 = ($l33 === $l6);
if ($t506) { break 3; }
$t507 = __loadF64((($l18 + $l9) & 0xFFFFFFFF));
$l67 = $t507;
$l72 = $l67;
do {
$l19 = ($l17 + $l9) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t508;
$t509 = ($l67 > $l63);
if ($t509) { break 1; }
$l72 = $l67;
$t510 = ($l63 != $l63);
if ($t510) { break 1; }
do {
$t511 = ($l67 == $l63);
if ($t511) { break 1; }
$l72 = $l63;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
__storeF64($l19, $l72);
$t512 = ($l29 === $l6);
if ($t512) { break 2; }
do {
$l19 = ($l25 + $l5) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t513 = \ord($__bloodpdfEngineM[$addr]);
$t514 = ($t513 !== 1);
if ($t514) { break 1; }
$l72 = $l67;
do {
$t515 = __loadF64((($l19 + 8) & 0xFFFFFFFF));
$l63 = $l69 * (__fdiv($t515, (100.0)));
$t516 = ($l67 > $l63);
if ($t516) { break 1; }
$l72 = $l67;
$t517 = ($l63 != $l63);
if ($t517) { break 1; }
do {
$t518 = ($l67 == $l63);
if ($t518) { break 1; }
$l72 = $l63;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
__storeF64((($l66 + $l9) & 0xFFFFFFFF), $l72);
$l68 = $l68 + $l72;
$l82 = (\is_int($v64 = $l82 + 1) ? $v64 : __add64($l82, 1));
$l71 = $l71 + ($l72 - $l67);
$l63 = $l72;
$l70 = $l72;
break 9;
} while (false);
do {
$t519 = (($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t519) { break 1; }
F48::run(199775997, 2060);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = ($l36 + $l5) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t520 = \ord($__bloodpdfEngineM[$addr]);
$t521 = ($t520 === 1);
if ($t521) { break 6; }
$l101 = $l101 + $l72;
$l81 = (\is_int($v64 = $l81 + 1) ? $v64 : __add64($l81, 1));
$l102 = $l102 + ($l72 - $l67);
$l63 = $l67;
break 7;
} while (false);
do {
do {
$t522 = $l21;
if ($t522) { break 1; }
$l72 = $l73;
do {
$t523 = ($l73 > $l89);
if ($t523) { break 1; }
$l72 = $l73;
$t524 = ($l89 != $l89);
if ($t524) { break 1; }
do {
$t525 = ($l73 == $l89);
if ($t525) { break 1; }
$l72 = $l89;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
} while (false);
$t526 = ($l92 > $l72);
if ($t526) { break 2; }
$t527 = ($l72 != $l72);
if ($t527) { break 2; }
do {
$t528 = ($l92 == $l72);
if ($t528) { break 1; }
$l92 = $l72;
break 3;
} while (false);
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
break 2;
} while (false);
$l72 = $l73;
do {
$t529 = ($l73 > $l11);
if ($t529) { break 1; }
$l72 = $l73;
$t530 = ($l11 != $l11);
if ($t530) { break 1; }
$l72 = $l11;
$t531 = ($l73 != $l11);
if ($t531) { break 1; }
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
} while (false);
$t532 = F372::run($l69, $l73, $l72);
$l72 = $t532;
do {
$t533 = ($l83 === 0);
if ($t533) { break 1; }
$l67 = $l73;
do {
$t534 = ($l73 > $l88);
if ($t534) { break 1; }
$l67 = $l73;
$t535 = ($l88 != $l88);
if ($t535) { break 1; }
do {
$t536 = ($l73 == $l88);
if ($t536) { break 1; }
$l67 = $l88;
break 2;
} while (false);
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
} while (false);
$t537 = ($l72 < $l67);
if ($t537) { break 1; }
$t538 = ($l67 != $l67);
if ($t538) { break 1; }
do {
$t539 = ($l72 == $l67);
if ($t539) { break 1; }
$l72 = $l67;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) | (\unpack('q', \pack('e', $l72))[1]))))[1];
} while (false);
$l92 = $l73;
do {
$t540 = ($l73 > $l89);
if ($t540) { break 1; }
$l92 = $l73;
$t541 = ($l89 != $l89);
if ($t541) { break 1; }
do {
$t542 = ($l73 == $l89);
if ($t542) { break 1; }
$l92 = $l89;
break 2;
} while (false);
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
} while (false);
$t543 = ($l92 > $l72);
if ($t543) { break 1; }
$t544 = ($l72 != $l72);
if ($t544) { break 1; }
do {
$t545 = ($l92 == $l72);
if ($t545) { break 1; }
$l92 = $l72;
break 2;
} while (false);
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
} while (false);
do {
$t546 = (((int)(($l92 <= ($l73 + (0.001))))) === 0);
if ($t546) { break 1; }
F85::run($l40 & 4294967295);
F85::run($l80 & 4294967295);
do {
if (($addr = $l14 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t548 = ($t547 === 0);
if ($t548) { break 1; }
F85::run($l17);
} while (false);
do {
if (($addr = $l14 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t550 = ($t549 === 0);
if ($t550) { break 1; }
F85::run($l36);
} while (false);
if (($addr = $l14 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t551 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t552 = ($t551 === 0);
if ($t552) { break 5; }
F85::run($l25);
break 5;
} while (false);
$l5 = 0;
do {
do {
$l75 = (int)(($l92 <= ($l62 + (0.001))));
$t553 = ($l75 === 0);
if ($t553) { break 1; }
$l104 = 1;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l9 = 0;
break 2;
} while (false);
do {
$t554 = (((int)(($l92 <= ($l64 + (0.001))))) === 0);
if ($t554) { break 1; }
$l106 = 1;
$l105 = 0;
$l71 = $l103;
$l107 = 0;
$l108 = 0;
$l104 = 1;
$l9 = 1;
$l73 = $l62;
$l82 = $l78;
break 2;
} while (false);
$l108 = 1;
do {
$t555 = (((int)(($l92 <= ($l11 + (0.001))))) === 0);
if ($t555) { break 1; }
$l9 = 2;
$l105 = 0;
$l71 = $l102;
$l106 = 0;
$l107 = 0;
$l104 = 1;
$l73 = $l64;
$l82 = $l81;
break 2;
} while (false);
$l106 = 0;
do {
$t556 = ($l81 === 0);
if ($t556) { break 1; }
$l9 = 3;
$l105 = 0;
$l71 = $l101;
$l107 = 0;
$l104 = 0;
$l73 = $l11;
$l82 = $l81;
break 2;
} while (false);
do {
$t557 = ($l78 === 0);
if ($t557) { break 1; }
$l9 = 4;
$l107 = 1;
$l105 = 0;
$l71 = $l100;
$l108 = 1;
$l104 = 0;
$l73 = $l11;
$l82 = $l78;
break 2;
} while (false);
$l9 = 5;
$l105 = 1;
$l71 = $l68;
$l107 = 0;
$l108 = 1;
$l104 = 0;
$l73 = $l11;
} while (false);
$l11 = $l92 - $l73;
$l73 = (($l82 === 0)) ? (0.0) : (__fdiv($l11, (__u64tof($l82))));
$l6 = 0;
$l109 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l110 = (int)((($l9 & 6) !== 2));
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t558 = ($l61 === $l6);
if ($t558) { break 1; }
$t559 = ($l29 !== $l6);
if ($t559) { break 2; }
F48::run(199775997, 2305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l40 & 4294967295);
F85::run($l80 & 4294967295);
do {
if (($addr = $l14 + 1616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t561 = ($t560 === 0);
if ($t561) { break 1; }
$t562 = __loadI6432U($l14 + 1600);
F85::run($t562);
} while (false);
do {
if (($addr = $l14 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t564 = ($t563 === 0);
if ($t564) { break 1; }
$t565 = __loadI6432U($l14 + 1624);
F85::run($t565);
} while (false);
do {
if (($addr = $l14 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t567 = ($t566 === 0);
if ($t567) { break 1; }
F85::run($l36);
} while (false);
if (($addr = $l14 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t569 = (((int)(($t568 === 0))) === 0);
if ($t569) { break 13; }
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
$t570 = __loadI328U((($l25 + $l5) & 0xFFFFFFFF));
$l19 = $t570;
$t571 = $l19;
if ($t571) { break 1; }
$t572 = (($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t572) { break 2; }
F48::run(199775997, 2313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t573 = $l75;
if ($t573) { break 3; }
$l83 = 0;
$l31 = 1;
break 2;
} while (false);
$t574 = __loadI328U((($l36 + $l5) & 0xFFFFFFFF));
$l31 = $t574;
$t575 = $l106 & $l31;
if ($t575) { break 9; }
do {
$t576 = ($l110 === 0);
if ($t576) { break 1; }
$l83 = $l31;
break 2;
} while (false);
$l83 = $l31;
$t577 = ($l31 === 0);
if ($t577) { break 3; }
} while (false);
$t578 = $l105 & $l19;
if ($t578) { break 3; }
$t579 = $l107 & $l83;
if ($t579) { break 3; }
do {
$t580 = $l75;
if ($t580) { break 1; }
$t581 = $l19;
if ($t581) { break 6; }
} while (false);
$t582 = (($l108 & $l83) === 0);
if ($t582) { break 6; }
$t583 = __loadF64((($l99 + $l9) & 0xFFFFFFFF));
$l72 = $t583;
break 15;
} while (false);
$t584 = $l104;
if ($t584) { break 7; }
$t585 = __loadF64((($l66 + $l9) & 0xFFFFFFFF));
$l67 = $t585;
break 10;
} while (false);
$t586 = ($l104 === 0);
if ($t586) { break 2; }
break 6;
} while (false);
$t587 = $l104;
if ($t587) { break 5; }
$t588 = ($l31 === 0);
if ($t588) { break 1; }
$l19 = ($l19) ? $l66 : $l99;
break 7;
} while (false);
$t589 = !(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t589) { break 3; }
$l19 = ($l14 + 1600) & 0xFFFFFFFF;
break 5;
} while (false);
$t590 = __loadF64((($l66 + $l9) & 0xFFFFFFFF));
$l72 = $t590;
break 10;
} while (false);
do {
$t591 = !(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t591) { break 1; }
$t592 = __loadF64((($l18 + $l9) & 0xFFFFFFFF));
$l72 = $t592;
break 10;
} while (false);
F48::run(199775997, 2471);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 2377);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t593 = !(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t593) { break 1; }
$l19 = ($l14 + 1624) & 0xFFFFFFFF;
break 2;
} while (false);
F48::run(199775997, 2364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t594;
} while (false);
$t595 = __loadF64((($l19 + $l9) & 0xFFFFFFFF));
$l67 = $t595;
$t596 = ($l75 === 0);
if ($t596) { break 2; }
} while (false);
$l19 = $l66;
$t597 = (($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t597) { break 2; }
F48::run(199775997, 2389);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l63 = $l67;
do {
do {
$t598 = $l109;
if ($t598 === 0) { break 1; } elseif ($t598 === 1) { break 2; } else { break 4; }
} while (false);
$l19 = $l99;
$t599 = (($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t599) { break 2; }
F48::run(199775997, 2400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t600 = !(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t600) { break 4; }
$l19 = $l17;
$t601 = !(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t601) { break 6; }
} while (false);
$t602 = __loadF64((($l19 + $l9) & 0xFFFFFFFF));
$t603 = __loadF64((($l18 + $l9) & 0xFFFFFFFF));
$l63 = $t602 - $t603;
} while (false);
$l72 = $l73;
do {
$t604 = (((int)(($l71 > (0.001)))) === 0);
if ($t604) { break 1; }
$l72 = $l11 * (__fdiv($l63, $l71));
} while (false);
$l72 = $l67 + $l72;
} while (false);
__storeF64((($l41 + $l9) & 0xFFFFFFFF), $l72);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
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
$t605 = ($l6 === 0);
if ($t605) { break 2; }
$t606 = ($l20 === 0);
if ($t606) { break 3; }
$t607 = __loadF64((($l18 + $l9) & 0xFFFFFFFF));
__storeF64((($l41 + $l9) & 0xFFFFFFFF), $t607);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l25 = $l18;
if (($addr = $l14 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t609 = ($t608 === 0);
if ($t609) { break 8; }
break 7;
} while (false);
F48::run(199775997, 2193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l72 = $l67;
do {
$t610 = __loadF64((($l19 + 8) & 0xFFFFFFFF));
$l63 = $t610;
$t611 = ($l67 > $l63);
if ($t611) { break 1; }
$l72 = $l67;
$t612 = ($l63 != $l63);
if ($t612) { break 1; }
do {
$t613 = ($l67 == $l63);
if ($t613) { break 1; }
$l72 = $l63;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
__storeF64((($l99 + $l9) & 0xFFFFFFFF), $l72);
$l100 = $l100 + $l72;
$l78 = (\is_int($v64 = $l78 + 1) ? $v64 : __add64($l78, 1));
$l103 = $l103 + ($l72 - $l67);
$l63 = $l72;
} while (false);
$l70 = $l67;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l11 = $l11 + $l72;
$l64 = $l64 + $l63;
$l62 = $l62 + $l70;
$l73 = $l73 + $l67;
continue 1;
}
} while (false);
$l39 = (\is_int($v64 = 0 - $l61) ? $v64 : __sub64(0, $l61));
$l72 = 0.0;
if (($addr = $l14 + 1648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t614;
if (($addr = $l14 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t615;
$l37 = 0;
$l38 = 0;
$l82 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = 0;
$l20 = (\is_int($v64 = $l29 - $l30) ? $v64 : __sub64($l29, $l30));
$l78 = ((($l29 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l20 = (\is_int($v64 = $l33 - $l30) ? $v64 : __sub64($l33, $l30));
$l81 = ((($l33 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l20 = (\is_int($v64 = $l39 + $l30) ? $v64 : __add64($l39, $l30));
$l9 = ((($l30 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t616 = (((\is_int($v64 = $l20 + $l6) ? $v64 : __add64($l20, $l6))) === 0);
if ($t616) { break 3; }
$t617 = ($l78 === $l6);
if ($t617) { break 7; }
$l80 = (\is_int($v64 = $l82 + $l6) ? $v64 : __add64($l82, $l6));
$l40 = __add64(((\is_int($v64 = $l30 + $l6) ? $v64 : __add64($l30, $l6))), 1);
do {
$t618 = __loadI328U((($l25 + $l9) & 0xFFFFFFFF));
$t619 = ($t618 === 0);
if ($t619) { break 1; }
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : __add64($l38, 1));
break 3;
} while (false);
$t620 = ($l81 === $l6);
if ($t620) { break 5; }
do {
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t621 = \ord($__bloodpdfEngineM[$addr]);
$t622 = ($t621 !== 1);
if ($t622) { break 1; }
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t623 = __loadF64((($l5 + 8) & 0xFFFFFFFF));
$l72 = $l72 + $t623;
continue 2;
} while (false);
break;
}
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : __add64($l37, 1));
} while (false);
$l30 = $l40;
$l82 = $l80;
continue 2;
} while (false);
break;
}
$l67 = $l72;
do {
$t624 = ($l72 > $l89);
if ($t624) { break 1; }
$l67 = $l72;
$t625 = ($l89 != $l89);
if ($t625) { break 1; }
do {
$t626 = ($l72 == $l89);
if ($t626) { break 1; }
$l67 = $l89;
break 2;
} while (false);
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
} while (false);
do {
$t627 = ($l92 > $l67);
if ($t627) { break 1; }
$t628 = ($l67 != $l67);
if ($t628) { break 1; }
do {
$t629 = ($l92 == $l67);
if ($t629) { break 1; }
$l92 = $l67;
break 2;
} while (false);
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
} while (false);
$l81 = (\is_int($v64 = $l61 + $l82) ? $v64 : __add64($l61, $l82));
$l6 = 0;
$l82 = (\is_int($v64 = 0 - $l61) ? $v64 : __sub64(0, $l61));
$l78 = (\is_int($v64 = 0 - $l29) ? $v64 : __sub64(0, $l29));
$l19 = ($l25 + 4294967280) & 0xFFFFFFFF;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l19 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l20;
$t630 = (((\is_int($v64 = $l82 + $l6) ? $v64 : __add64($l82, $l6))) === -1);
if ($t630) { break 2; }
$t631 = (((\is_int($v64 = $l78 + $l6) ? $v64 : __add64($l78, $l6))) === -1);
if ($t631) { break 6; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t632 = \ord($__bloodpdfEngineM[$addr]);
$t633 = ($t632 !== 1);
if ($t633) { continue 1; }
break;
}
$t634 = (($l20 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t634) { break 2; }
F48::run(199775997, 1623);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l67 = 0.0;
do {
do {
do {
$t635 = ($l81 === $l30);
if ($t635) { break 1; }
$l67 = 0.0;
do {
$l63 = $l92 - $l73;
$t636 = (((int)(($l63 >= (0.0)))) === 0);
if ($t636) { break 1; }
$l67 = $l63;
$t637 = ($l63 != (0.0));
if ($t637) { break 1; }
$l67 = 0.0;
} while (false);
do {
do {
$t638 = ($l72 > $l92);
if ($t638) { break 1; }
$l63 = 1.0;
$t639 = ((((int)(($l72 < $l67))) & ((int)(($l37 === 0)))) === 0);
if ($t639) { break 2; }
} while (false);
$l63 = (($l72 > (0.001))) ? (__fdiv($l67, $l72)) : (1.0);
} while (false);
$l67 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l29;
$l19 = ($l6 & 0xFFFFFFFF);
$l5 = ($l19 << (4 & 31)) & 0xFFFFFFFF;
$l9 = ($l25 + $l5) & 0xFFFFFFFF;
$l5 = ($l18 + $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t640 = ($l61 === $l6);
if ($t640) { break 3; }
$t641 = ($l30 === $l6);
if ($t641) { break 5; }
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
do {
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t642 = \ord($__bloodpdfEngineM[$addr]);
$t643 = $t642;
if ($t643) { break 1; }
$t644 = !(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t644) { break 6; }
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t645 = \ord($__bloodpdfEngineM[$addr]);
$t646 = ($t645 === 1);
if ($t646) { break 2; }
} while (false);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l6 = $l20;
continue 2;
} while (false);
break;
}
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $l63 * $t647;
__storeF64((($l41 + (($l19 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l72);
$l67 = $l67 + $l72;
$l6 = $l20;
continue 1;
}
} while (false);
$t648 = ($l38 === 0);
if ($t648) { break 8; }
$t649 = (((int)(($l67 < $l92))) === 0);
if ($t649) { break 8; }
$l72 = 0.0;
do {
$l63 = $l92 - $l67;
$t650 = (((int)(($l63 >= (0.0)))) === 0);
if ($t650) { break 1; }
$l72 = $l63;
$t651 = ($l63 != (0.0));
if ($t651) { break 1; }
$l72 = 0.0;
} while (false);
do {
do {
$t652 = ($l73 > $l72);
if ($t652) { break 1; }
$l63 = 1.0;
$t653 = ((((int)(($l73 < $l72))) & ((int)(($l37 === 0)))) === 0);
if ($t653) { break 2; }
} while (false);
$l63 = (($l73 > (0.001))) ? (__fdiv($l72, $l73)) : (1.0);
} while (false);
$l19 = ($l25 + 4294967280) & 0xFFFFFFFF;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = ((($l29 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l29;
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l19 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l20;
$t654 = ($l61 === $l6);
if ($t654) { break 12; }
$t655 = ($l30 === $l6);
if ($t655) { break 2; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t656 = \ord($__bloodpdfEngineM[$addr]);
$t657 = ($t656 !== 1);
if ($t657) { continue 1; }
break;
}
$t658 = (($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t658) { break 2; }
F48::run(199775997, 1745);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1734);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t660 = __loadF64((($l75 + $l9) & 0xFFFFFFFF));
$l72 = $l63 * (($l92 * (__fdiv($t659, (100.0)))) + $t660);
__storeF64((($l41 + $l9) & 0xFFFFFFFF), $l72);
$l67 = $l67 + $l72;
continue 1;
}
} while (false);
F48::run(199775997, 1672);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(199775997, 1666);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : __add64($l6, 2));
$t661 = __loadF64((($l75 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l73 = $t661 + ($l73 + ($l92 * (__fdiv($t662, (100.0)))));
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
F85::run($l95 & 4294967295);
do {
$t663 = ($l37 === 0);
if ($t663) { break 1; }
$l72 = 0.0;
do {
$l67 = __fdiv(($l92 - $l67), (__u64tof($l37)));
$t664 = (((int)(($l67 >= (0.0)))) === 0);
if ($t664) { break 1; }
$l72 = $l67;
$t665 = ($l67 != (0.0));
if ($t665) { break 1; }
$l72 = 0.0;
} while (false);
$l6 = 0;
$l9 = 0;
$l5 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t666 = ($l61 === $l6);
if ($t666) { break 1; }
$t667 = ($l29 !== $l6);
if ($t667) { break 2; }
F48::run(199775997, 1780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l14 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t669 = ($t668 === 0);
if ($t669) { break 1; }
F85::run($l18);
} while (false);
if (($addr = $l14 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t671 = (((int)(($t670 === 0))) === 0);
if ($t671) { break 4; }
break 5;
} while (false);
do {
do {
$t672 = __loadI328U((($l25 + $l9) & 0xFFFFFFFF));
$t673 = $t672;
if ($t673) { break 1; }
$t674 = !(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t674) { break 2; }
$t675 = __loadI328U((($l18 + $l9) & 0xFFFFFFFF));
$t676 = $t675;
if ($t676) { break 1; }
__storeF64($l5, $l72);
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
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
if (($addr = $l14 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t678 = ($t677 === 0);
if ($t678) { break 1; }
F85::run($l18);
} while (false);
if (($addr = $l14 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t680 = ($t679 === 0);
if ($t680) { break 2; }
} while (false);
F85::run($l25);
} while (false);
$l25 = 0;
F78::run(($l14 + 248) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 399551995);
__storeI64($l14 + 1560, 0);
__storeI32($l14 + 1556, 0);
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1568, $t681);
if (($addr = $l14 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t682 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l14 + 1552, $t682);
$l6 = 0;
$l29 = 0;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l42 + $l9) & 0xFFFFFFFF;
$l9 = ($l41 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t683 = ($l61 === $l6);
if ($t683) { break 2; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t684 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run(($l14 + 1552) & 0xFFFFFFFF, $t684);
$t685 = ($l20 === $l6);
if ($t685) { break 3; }
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t686 = \ord($__bloodpdfEngineM[$addr]);
$t687 = ($t686 !== 1);
if ($t687) { break 3; }
__storeI64($l9, 0);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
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
$t688 = (($l29 ^ \PHP_INT_MIN) < (65 ^ \PHP_INT_MIN));
if ($t688) { break 1; }
$l5 = ($l41 + 4294967288) & 0xFFFFFFFF;
$l6 = 0;
$l67 = 0.0;
$l63 = 0.0;
break 2;
} while (false);
$l6 = 0;
F78::run(($l14 + 224) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 399551995);
__storeI64($l14 + 1536, 0);
__storeI32($l14 + 1532, 0);
if (($addr = $l14 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1544, $t689);
if (($addr = $l14 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l14 + 1528, $t690);
$l5 = ($l41 + 4294967288) & 0xFFFFFFFF;
$l29 = $l61;
$l67 = 0.0;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l6;
$t691 = ($l61 === $l20);
if ($t691) { break 2; }
$l9 = ($l9 + 8) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run(($l14 + 1528) & 0xFFFFFFFF, $t692);
$l6 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $t693;
$t694 = (((int)(($l72 > (0.0)))) === 0);
if ($t694) { continue 1; }
break;
}
$l63 = (\floor((($l72 * (85.33333333333333)) + (1.0E-6)))) * (0.01171875);
__storeF64($l9, $l63);
$l73 = $l73 + $l72;
$l67 = $l67 + $l63;
$l29 = $l20;
continue 2;
} while (false);
break;
}
do {
do {
do {
do {
$t695 = !(($l29 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t695) { break 1; }
$t696 = (((int)(($l73 > ($l67 + (1.0E-6))))) === 0);
if ($t696) { break 2; }
$l11 = \floor(((($l73 - $l67) * (85.33333333333333)) + (0.5)));
$t697 = ($l26 === 0);
if ($t697) { break 4; }
$t698 = ($l11 > (0.0));
if ($t698) { break 3; }
if (($addr = $l14 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t699 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t700 = (((int)(($t699 === 0))) === 0);
if ($t700) { break 8; }
break 9;
} while (false);
if (($addr = $l14 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t702 = ($t701 === 0);
if ($t702) { break 9; }
$t703 = __loadI6432U($l14 + 1528);
F85::run($t703);
break 9;
} while (false);
if (($addr = $l14 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t704 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t705 = ($t704 === 0);
if ($t705) { break 8; }
$t706 = __loadI6432U($l14 + 1528);
F85::run($t706);
break 8;
} while (false);
do {
do {
$t707 = (((int)(($l73 > (0.001)))) === 0);
if ($t707) { break 1; }
$l20 = 0;
if (($addr = $l14 + 1528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t708;
if (($addr = $l14 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t709;
$l72 = $l11;
break 2;
} while (false);
if (($addr = $l14 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t711 = (((int)(($t710 === 0))) === 0);
if ($t711) { break 6; }
break 7;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l18 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l82 = \unpack('q', \pack('e', $l72))[1];
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l20;
$t712 = ($l61 === $l6);
if ($t712) { break 5; }
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
do {
do {
$t713 = ($l29 === $l6);
if ($t713) { break 1; }
$t714 = !(($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t714) { break 8; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t715;
$t716 = (((int)(($l67 > (0.0)))) === 0);
if ($t716) { break 1; }
$t717 = (((int)(($l72 > (0.0)))) === 0);
if ($t717) { break 1; }
do {
do {
$l63 = \floor((($l11 * (__fdiv($l67, $l73))) + (1.0E-9)));
$t718 = (((int)(($l63 < $l72))) === 0);
if ($t718) { break 1; }
$l67 = $l63;
break 2;
} while (false);
$l67 = $l72;
$t719 = ($l63 != $l72);
if ($t719) { break 1; }
$l67 = \unpack('e', \pack('q', ($l82 | (\unpack('q', \pack('e', $l63))[1]))))[1];
} while (false);
$t720 = ($l67 > (0.0));
if ($t720) { break 2; }
} while (false);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l9 = ($l41 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t721 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9, ($l67 * (0.01171875)) + $t721);
$l72 = $l72 - $l67;
continue 1;
}
} while (false);
if (($addr = $l14 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t722 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t723 = ($t722 === 0);
if ($t723) { break 5; }
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t724 = ($l61 === $l6);
if ($t724) { break 7; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t725 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $t725;
$t726 = (((int)(($l72 > (0.0)))) === 0);
if ($t726) { continue 1; }
break;
}
do {
do {
$l63 = $l63 + $l72;
$l72 = ((\floor((($l63 * (85.33333333333333)) + (0.5)))) * (0.01171875)) - $l67;
$t727 = (((int)(($l72 >= (0.0)))) === 0);
if ($t727) { break 1; }
$t728 = ($l72 != (0.0));
if ($t728) { break 2; }
} while (false);
$l72 = 0.0;
} while (false);
__storeF64($l9, $l72);
$l67 = $l67 + $l72;
continue 1;
}
} while (false);
$l11 = $l72;
if (($addr = $l14 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t729 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t730 = (((int)(($t729 === 0))) === 0);
if ($t730) { break 2; }
break 3;
} while (false);
F48::run(199775997, 2640);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t731 = __loadI6432U($l14 + 1528);
F85::run($t731);
} while (false);
$t732 = (((int)(($l11 > (0.0)))) === 0);
if ($t732) { break 1; }
$l9 = ($l41 + (((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t733 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9, ($l11 * (0.01171875)) + $t733);
} while (false);
$l18 = (int)(($l33 === 0));
$l72 = ($l18) ? (0.0) : ($l22 * (__u64tof(((\is_int($v64 = $l33 + 1) ? $v64 : __add64($l33, 1))))));
$l6 = $l61;
$l9 = $l41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t734 = ($l6 === 0);
if ($t734) { break 2; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $l72 + $t735;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t736 = ($l21 | $l25) & 1;
if ($t736) { break 1; }
do {
$t737 = ($l87 > $l72);
if ($t737) { break 1; }
$t738 = ($l72 != $l72);
if ($t738) { break 1; }
$t739 = ($l87 != $l72);
if ($t739) { break 2; }
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l87))[1]))))[1];
break 2;
} while (false);
$l72 = $l87;
} while (false);
$l67 = $l86 + $l72;
$l62 = $l67;
do {
$t740 = ($l67 > $l65);
if ($t740) { break 1; }
$l62 = $l67;
$t741 = ($l65 != $l65);
if ($t741) { break 1; }
do {
$t742 = ($l67 == $l65);
if ($t742) { break 1; }
$l62 = $l65;
break 2;
} while (false);
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l65))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
$l9 = (int)(($l62 > $l67));
$l67 = $l62 - $l86;
do {
$t743 = $l10 & 255;
if ($t743) { break 1; }
F511::run((int)((($l28 & 255) === 0)), (int)((($l27 & 255) === 0)), $l7, $l62, ($l14 + 5456) & 0xFFFFFFFF);
} while (false);
$l11 = ($l9) ? $l67 : $l72;
$l6 = 0;
F78::run(($l14 + 200) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 399551995);
__storeI64($l14 + 1512, 0);
__storeI32($l14 + 1508, 0);
if (($addr = $l14 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 1520, $t744);
if (($addr = $l14 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t745 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l14 + 1504, $t745);
if (($addr = $l14 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t746 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $l85 + $t746;
do {
do {
$t747 = $l79 & 255;
if ($t747) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l72 = $l22 + $l72;
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l29 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l9 = ($l6 & 0xFFFFFFFF);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t748 = ($l61 === $l6);
if ($t748) { break 6; }
$t749 = ($l20 === $l6);
if ($t749) { break 2; }
$t750 = __loadI328U((($l42 + $l9) & 0xFFFFFFFF));
$l5 = $t750;
F948::run(($l14 + 1504) & 0xFFFFFFFF, $l72);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t751 = $l5;
if ($t751) { continue 1; }
break;
}
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
F948::run(($l14 + 1504) & 0xFFFFFFFF, $l72);
$l9 = ($l20 & 0xFFFFFFFF);
$l6 = $l29;
} while (false);
$t752 = __loadF64((($l41 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l72 + $t752;
continue 1;
}
} while (false);
$l72 = $l11 + $l72;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l72 = $l72 - $l22;
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l29 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l6 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t753 = ($l61 === $l6);
if ($t753) { break 4; }
do {
$t754 = ($l20 !== $l6);
if ($t754) { break 1; }
$l6 = $l29;
$l9 = $l5;
break 3;
} while (false);
do {
$t755 = __loadI328U((($l42 + $l9) & 0xFFFFFFFF));
$t756 = ($t755 !== 1);
if ($t756) { break 1; }
F948::run(($l14 + 1504) & 0xFFFFFFFF, $l72);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
} while (false);
$t757 = __loadF64((($l41 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l72 - $t757;
F948::run(($l14 + 1504) & 0xFFFFFFFF, $l72);
continue 1;
}
} while (false);
do {
do {
$t758 = ($l18 === 0);
if ($t758) { break 1; }
$l73 = 0.0;
break 2;
} while (false);
$l63 = 1.0E+18;
$l65 = -1.0E+18;
$l6 = 0;
if (($addr = $l14 + 1504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t759;
if (($addr = $l14 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t760 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t760;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l72 = $l63;
$l9 = ($l42 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l29 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t761 = ($l61 === $l6);
if ($t761) { break 3; }
do {
$t762 = ($l20 !== $l6);
if ($t762) { break 1; }
$l6 = $l29;
break 3;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t763 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t763;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t764 = $l5;
if ($t764) { continue 1; }
break;
}
$l20 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
} while (false);
$t765 = !(($l20 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t765) { break 2; }
$l9 = ((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t766 = __loadF64((($l25 + $l9) & 0xFFFFFFFF));
$l67 = $t766;
$t767 = ($l72 < $l67);
if ($t767) { break 3; }
$t768 = ($l67 != $l67);
if ($t768) { break 3; }
$l63 = $l67;
$t769 = ($l72 != $l67);
if ($t769) { break 4; }
$l63 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) | (\unpack('q', \pack('e', $l72))[1]))))[1];
break 4;
} while (false);
$l73 = (($l65 > $l72)) ? ($l65 - $l72) : (0.0);
break 5;
} while (false);
F48::run(199775997, 2934);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l63 = $l72;
} while (false);
$t770 = __loadF64((($l41 + $l9) & 0xFFFFFFFF));
$l72 = $l67 + $t770;
$t771 = ($l65 > $l72);
if ($t771) { continue 1; }
$t772 = ($l72 != $l72);
if ($t772) { continue 1; }
$l65 = (($l65 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l65))[1]))))[1]) : $l72;
continue 1;
}
} while (false);
$l6 = 0;
$l9 = 0;
$l5 = 0;
$l20 = 0;
do {
$t773 = $l96;
if ($t773) { break 1; }
F78::run(($l14 + 176) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
if (($addr = $l14 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t774 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t774;
if (($addr = $l14 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t775 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t775;
} while (false);
__storeI64($l14 + 1496, $l20);
__storeI64($l14 + 1488, 0);
__storeI32($l14 + 1484, 0);
__storeI32($l14 + 1480, $l5);
do {
$t776 = $l96;
if ($t776) { break 1; }
F78::run(($l14 + 152) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
if (($addr = $l14 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t777 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t777;
if (($addr = $l14 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t778 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t778;
} while (false);
__storeI64($l14 + 1472, $l6);
__storeI64($l14 + 1464, 0);
__storeI32($l14 + 1460, 0);
__storeI32($l14 + 1456, $l9);
$l9 = 0;
$l6 = 0;
do {
$t779 = $l96;
if ($t779) { break 1; }
F78::run(($l14 + 128) & 0xFFFFFFFF, 0, 0, 0, 1, $l55, 0, 399551995);
if (($addr = $l14 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t780 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t780;
if (($addr = $l14 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t781 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t781;
} while (false);
__storeI64($l14 + 1448, $l6);
__storeI64($l14 + 1440, 0);
__storeI32($l14 + 1436, 0);
__storeI32($l14 + 1432, $l9);
if (($addr = $l14 + 1728) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t782 = \ord($__bloodpdfEngineM[$addr]);
$l108 = $t782;
$l75 = $l108 & 255;
$l81 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t783 = ($l81 !== $l55);
if ($t783) { break 1; }
$l9 = ($l53 + 16) & 0xFFFFFFFF;
$l6 = -1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t784 = ($l52 !== $l6);
if ($t784) { break 1; }
$l6 = (\is_int($v64 = $l49 + 1) ? $v64 : __add64($l49, 1));
$l9 = ($l50 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t785 = (((int)(($l6 === 0))) === 0);
if ($t785) { break 1; }
$l31 = 0;
break 5;
} while (false);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t786 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t787 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t787;
$t788 = !(($l5 ^ \PHP_INT_MIN) < ($t786 ^ \PHP_INT_MIN));
if ($t788) { break 1; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l31 = 1;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t789 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t790 = F949::run(($t789 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$t791 = (($t790 & 1) === 0);
if ($t791) { continue 2; }
break 5;
} while (false);
break;
}
F48::run(199775997, 3176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t792 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t793 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t793;
$t794 = !(($l5 ^ \PHP_INT_MIN) < ($t792 ^ \PHP_INT_MIN));
if ($t794) { break 3; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l31 = 1;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t795 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t796 = F949::run(($t795 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$t797 = (($t796 & 1) === 0);
if ($t797) { continue 1; }
break;
}
} while (false);
__storeI64($l14 + 1392, 0);
__storeI64($l14 + 1384, 0);
__storeI64($l14 + 1376, 0);
__storeI64($l14 + 1368, 0);
$l10 = (int)(($l34 === 0));
$l21 = ($l10) ? 1298688 : $l32;
F917::run($l1, $l2, $l21, $l34, 0, $l62, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1368) & 0xFFFFFFFF, ($l14 + 1376) & 0xFFFFFFFF);
if (($addr = $l14 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t798 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l68 = $t798;
if (($addr = $l14 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l70 = ($l90 + $l68) + $t799;
$l64 = $l23 + $l70;
__storeF64($l14 + 1368, $l64);
$l9 = 0;
$l6 = 0;
do {
$t800 = $l96;
if ($t800) { break 1; }
F78::run(($l14 + 104) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
if (($addr = $l14 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t801 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t801;
if (($addr = $l14 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t802 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t802;
} while (false);
__storeI64($l14 + 1360, $l6);
__storeI64($l14 + 1352, 0);
__storeI32($l14 + 1348, 0);
__storeI32($l14 + 1344, $l9);
$l81 = 0;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l80 = $l30;
$t803 = ($l81 === $l55);
if ($t803) { break 3; }
$l75 = ($l56 + (__mul32((($l81 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l75) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t804 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t804;
$l20 = 0;
$l9 = 0;
$l6 = 0;
do {
$t805 = __loadI64((($l75 + 8) & 0xFFFFFFFF));
$l82 = $t805;
$t806 = ($l82 === 0);
if ($t806) { break 1; }
F78::run(($l14 + 80) & 0xFFFFFFFF, 0, 0, 0, 24, $l82, 0, 4032622499);
if (($addr = $l14 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t807;
if (($addr = $l14 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t808;
} while (false);
$l81 = (\is_int($v64 = $l81 + 1) ? $v64 : __add64($l81, 1));
__storeI64($l14 + 496, $l6);
__storeI64($l14 + 488, 0);
__storeI32($l14 + 484, 0);
__storeI32($l14 + 480, $l9);
$l65 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t809 = ($l82 === $l20);
if ($t809) { break 1; }
$l6 = 0;
do {
$l18 = ($l36 + (((($l20 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l18 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t810 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t810;
$t811 = ($l5 !== 4294967295);
if ($t811) { break 1; }
$l19 = 0;
$l33 = 0;
$l66 = 0;
break 7;
} while (false);
$l9 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t812 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t813 = !(($l5 ^ \PHP_INT_MIN) < ($t812 ^ \PHP_INT_MIN));
if ($t813) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t814 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t815 = __loadI32((($t814 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t815;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t816 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t817 = !(($l9 ^ \PHP_INT_MIN) < ($t816 ^ \PHP_INT_MIN));
if ($t817) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t818 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t818 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t819 = __loadI328U((($l5 + 1488) & 0xFFFFFFFF));
$l9 = $t819;
$t820 = ($l9 !== 2);
if ($t820) { break 5; }
$t821 = __loadF64((($l5 + 1480) & 0xFFFFFFFF));
$l72 = $t821;
$t822 = (((int)(($l72 > (0.0)))) === 0);
if ($t822) { break 5; }
$l33 = \unpack('q', \pack('e', $l72))[1];
$l66 = 1;
$l19 = 0;
break 6;
} while (false);
if (($addr = $l14 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t823 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t823;
$l18 = ($l19 + 17) & 0xFFFFFFFF;
if (($addr = $l14 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t824 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t824;
if (($addr = $l14 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t825 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t825;
if (($addr = $l14 + 484) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t826 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l66 = $t826;
$l25 = 0;
$l6 = 0;
$l29 = 0;
$l30 = $l80;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l18 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l5;
$t827 = ($l20 === $l6);
if ($t827) { break 2; }
$l5 = ($l9 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t828 = \ord($__bloodpdfEngineM[$addr]);
$t829 = $t828 & 1;
if ($t829) { continue 1; }
break;
}
$t830 = (($l80 ^ $l29) === -1);
if ($t830) { break 4; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
$t831 = __loadI328U((($l9 + 4294967279) & 0xFFFFFFFF));
$l25 = ((int)(($t831 !== 0))) | $l25;
continue 2;
} while (false);
break;
}
do {
$t832 = ($l25 | ((int)(($l29 === 0)))) & 1;
if ($t832) { break 1; }
$t833 = __loadI328U((($l75 + 24) & 0xFFFFFFFF));
$t834 = ($t833 === 0);
if ($t834) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t835 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t836 = __loadI32((($l75 + 32) & 0xFFFFFFFF));
$l9 = $t836;
$t837 = !(($l9 ^ \PHP_INT_MIN) < ($t835 ^ \PHP_INT_MIN));
if ($t837) { break 4; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t838 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t838 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t839 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$t840 = ($t839 !== 2);
if ($t840) { break 1; }
$t841 = __loadF64((($l9 + 1480) & 0xFFFFFFFF));
$l72 = $t841;
$t842 = (((int)(($l72 > (0.0)))) === 0);
if ($t842) { break 1; }
$l72 = __fdiv($l72, (__u64tof($l29)));
$l6 = $l20;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t843 = ($l6 === 0);
if ($t843) { break 2; }
do {
$t844 = __loadI328U((($l9 + 17) & 0xFFFFFFFF));
$t845 = $t844;
if ($t845) { break 1; }
__storeI64($l9, 1);
__storeF64((($l9 + 8) & 0xFFFFFFFF), $l72);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t846 = F74::run(($l14 + 1344) & 0xFFFFFFFF, 24, 399551995);
$l9 = $t846;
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
$l78 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l20 = (\is_int($v64 = $l82 - $l20) ? $v64 : __sub64($l82, $l20));
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t847 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t847;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l63 = \unpack('e', \pack('q', $l33))[1];
$l17 = $l66 & 255;
$l67 = ($l17) ? $l63 : (0.0);
$l9 = __mul32((($l6 & 0xFFFFFFFF)), 28);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t848 = ($l30 === $l6);
if ($t848) { break 2; }
do {
do {
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t849 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t849 + $l9) & 0xFFFFFFFF;
$t850 = __loadI6416U((($l5 + 22) & 0xFFFFFFFF));
$l29 = $t850;
$t851 = ((((($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l20 : $l29) !== 1);
if ($t851) { break 1; }
$t852 = __loadI328U((($l5 + 25) & 0xFFFFFFFF));
$t853 = $t852 & 1;
if ($t853) { break 1; }
$l25 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t854 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t855 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t855;
$t856 = !(($l5 ^ \PHP_INT_MIN) < ($t854 ^ \PHP_INT_MIN));
if ($t856) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t857 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t858 = __loadI32((($t857 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t858;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t859 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t860 = !(($l25 ^ \PHP_INT_MIN) < ($t859 ^ \PHP_INT_MIN));
if ($t860) { break 5; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t861 + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t862 = __loadI328U((($l5 + 1488) & 0xFFFFFFFF));
$l25 = $t862;
$t863 = ($l25 !== 2);
if ($t863) { break 6; }
$t864 = __loadF64((($l5 + 1480) & 0xFFFFFFFF));
$l72 = $t864;
$t865 = (((int)(($l72 > (0.0)))) === 0);
if ($t865) { break 6; }
$t866 = ($l72 > $l67);
if ($t866) { break 2; }
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l33 = \unpack('q', \pack('e', $l72))[1];
$l66 = 1;
continue 4;
} while (false);
$l6 = 0;
do {
$t867 = ($l17 !== 1);
if ($t867) { break 1; }
do {
do {
$l72 = (100.0) - $l65;
$t868 = (((int)(($l72 >= (0.0)))) === 0);
if ($t868) { break 1; }
$t869 = ($l72 != (0.0));
if ($t869) { break 2; }
} while (false);
$l72 = 0.0;
} while (false);
$t870 = F372::run($l63, 0.0, $l72);
$l72 = $t870;
$l9 = (int)(($l72 > (0.0)));
$l33 = ($l9) ? (\unpack('q', \pack('e', $l72))[1]) : 0;
$l65 = $l65 + $l72;
$l6 = $l9;
} while (false);
if (($addr = $l18 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t871 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t871;
$t872 = F74::run(($l14 + 480) & 0xFFFFFFFF, 24, 4032622499);
$l9 = $t872;
__storeI328($l9 + 17, $l5);
__storeI328($l9 + 16, $l19 & 1);
__storeI64($l9 + 8, $l33);
__storeI64($l9, $l6);
$l20 = $l78;
continue 4;
} while (false);
F48::run(2016311249, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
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
$l104 = (($l43 === 0)) ? 1298688 : $l42;
$l105 = (($l46 === 0)) ? 1298688 : $l47;
if (($addr = $l1 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t873 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t873;
if (($addr = $l14 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t874 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l111 = $t874;
$t875 = F267::run($l61, 16, 399551995);
$l112 = $t875;
if (($addr = $l14 + 1504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t876 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t876;
if (($addr = $l14 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t877 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t877;
$l106 = (($l95 === 0)) ? 1298688 : $l26;
if (($addr = $l14 + 1552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t878 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l96 = $t878;
if (($addr = $l14 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t879 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l113 = $t879;
$l109 = (($l113 === 0)) ? 1298688 : $l96;
$l75 = ($l112 & 0xFFFFFFFF);
if (($addr = $l14 + 1432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t880 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l99 = $t880;
$l25 = ($l99 + 1) & 0xFFFFFFFF;
if (($addr = $l14 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t881 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t881;
if (($addr = $l14 + 1344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t882 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l83 = $t882;
if (($addr = $l14 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t883 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t883;
if (($addr = $l14 + 1480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t884 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l110 = $t884;
if (($addr = $l14 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t885 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l114 = $t885;
if (($addr = $l14 + 1456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t886 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l107 = $t886;
if (($addr = $l14 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t887 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l115 = $t887;
if (($addr = $l14 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t888 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t888;
$l72 = $l64;
$l19 = 0;
$l18 = 0;
$l30 = 0;
$l82 = 0;
$l78 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t889 = ($l30 === $l55);
if ($t889) { break 7; }
$l66 = ($l30 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l14 + 1304) & 0xFFFFFFFF, ($l56 + ((($l66 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF, 40);
do {
$t890 = ($l54 !== 0);
if ($t890) { break 1; }
F950::run(($l14 + 1304) & 0xFFFFFFFF);
} while (false);
$l37 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
if (($addr = $l14 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t891 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t891;
$l9 = $l25;
$l6 = $l30;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t892 = (($l6 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t892) { break 1; }
$l38 = 0;
break 3;
} while (false);
$t893 = !(($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t893) { break 3; }
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t894 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t894;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t895 = ($l5 !== 1);
if ($t895) { continue 1; }
break;
}
$l38 = $l6;
} while (false);
do {
do {
$t896 = $l18 & 255;
if ($t896) { break 1; }
$l39 = $l61;
$l5 = $l75;
break 2;
} while (false);
$t897 = !(($l78 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN));
if ($t897) { break 4; }
$l9 = ($l107 + (__mul32((($l78 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t898 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t899 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l39 = $t899;
$l5 = (($l39 === 0)) ? 1298688 : $t898;
} while (false);
$l81 = $l61;
$l9 = $l75;
do {
$l17 = (int)((($l6 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)));
$t900 = ($l17 === 0);
if ($t900) { break 1; }
$t901 = !(($l38 ^ \PHP_INT_MIN) < ($l114 ^ \PHP_INT_MIN));
if ($t901) { break 5; }
$l9 = ($l110 + (__mul32((($l38 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t902 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t903 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l81 = $t903;
$l9 = (($l81 === 0)) ? 1298688 : $t902;
} while (false);
$t904 = ($l30 === $l33);
if ($t904) { break 5; }
$l36 = ($l83 + ((($l66 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t905 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t906 = __loadI64((($l36 + 8) & 0xFFFFFFFF));
$l6 = $t906;
F951::run(($l14 + 480) & 0xFFFFFFFF, $l1, $l2, ($l14 + 1304) & 0xFFFFFFFF, $l106, $l95, $l41, $l61, $l109, $l113, $l104, $l43, $l105, $l46, $l97, $l59, (($l6 === 0)) ? 1298688 : $t905, $l6, $l4, $l22, $l23, $l24, (int)((($l79 & 255) !== 0)), $l15, (int)((($l19 & 255) !== 0)), $l17, $l5, $l39, $l9, $l81, ($l14 + 5416) & 0xFFFFFFFF, ($l14 + 5400) & 0xFFFFFFFF, ($l14 + 5384) & 0xFFFFFFFF, ($l14 + 5368) & 0xFFFFFFFF, $l73, -1.0, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1728) & 0xFFFFFFFF, $l82, $l57);
__copy($__bloodpdfEngineM, ($l14 + 1200) & 0xFFFFFFFF, ($l14 + 480) & 0xFFFFFFFF, 104);
$t907 = ($l30 === $l29);
if ($t907) { break 6; }
$t908 = __loadI328U((($l99 + $l66) & 0xFFFFFFFF));
$l9 = $t908;
if (($addr = $l14 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t909 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l1, ($l14 + 1200) & 0xFFFFFFFF, 0.0, $l72 - $t909);
if (($addr = $l14 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t910 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t910;
$l67 = ($l72 + $l67) + ((($l67 > (0.0))) ? $l23 : (0.0));
F113::run(($l14 + 1376) & 0xFFFFFFFF, ($l14 + 1200) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l82 + $l40) ? $v64 : __add64($l82, $l40));
$t911 = (($l6 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN));
if ($t911) { break 7; }
$l9 = $l9 & 1;
$l19 = ($l9) ? 1 : $l19;
$l18 = ($l9) ? 1 : $l18;
$l78 = ($l9) ? $l30 : $l78;
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$l72 = $l67;
$l30 = $l37;
$l82 = $l6;
continue 2;
} while (false);
break;
}
__storeF64($l14 + 1368, $l67);
F48::run(199775997, 3365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l67);
F48::run(199775997, 3386);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l67);
F48::run(199775997, 3396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l67);
F48::run(199775997, 3419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l67);
F48::run(199775997, 3445);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l67);
F45::run(199775997, 3483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l14 + 1368, $l67);
F85::run($l112 & 4294967295);
do {
if (($addr = $l14 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t912 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t913 = ($t912 === 0);
if ($t913) { break 1; }
F85::run($l99);
} while (false);
if (($addr = $l14 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t914 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F952::run($l107, $l115, $t914);
if (($addr = $l14 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t915 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F952::run($l110, $l114, $t915);
do {
if (($addr = $l14 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t916 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t917 = ($t916 === 0);
if ($t917) { break 1; }
F85::run($l96);
} while (false);
do {
$t918 = (($l108 & 255) !== 1);
if ($t918) { break 1; }
F953::run(($l14 + 1728) & 0xFFFFFFFF);
} while (false);
do {
$t919 = ($l58 === 0);
if ($t919) { break 1; }
F85::run($l60);
} while (false);
do {
$t920 = ($l45 === 0);
if ($t920) { break 1; }
F85::run($l47);
} while (false);
do {
$t921 = ($l44 === 0);
if ($t921) { break 1; }
F85::run($l42);
} while (false);
$t922 = __loadI64(0 + 1298456);
$l6 = $t922;
$l29 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1)))) | ($l6 & -4294967296));
F954::run($l56, ($l56) ? ((($l54 === 0)) ? $l55 : 0) : $l55, $l54);
__storeI6432(0 + 1298456, $l6);
$l65 = 0.0;
do {
$l67 = $l72 - $l70;
$t923 = (((int)(($l67 >= (0.0)))) === 0);
if ($t923) { break 1; }
$l65 = $l67;
$t924 = ($l67 != (0.0));
if ($t924) { break 1; }
$l65 = 0.0;
} while (false);
if (($addr = $l14 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t925 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l81 = $t925;
__storeF64($l14 + 1192, $l85);
__storeF64($l14 + 1184, $l91);
__storeF64($l14 + 1176, $l84);
__storeF64($l14 + 1168, $l90);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t926 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t927 = (($l16 ^ \PHP_INT_MIN) < ($t926 ^ \PHP_INT_MIN));
if ($t927) { break 1; }
F48::run(199775997, 3512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t928 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = ($t928 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t929 = F955::run(1, $l36, $l65, $l11, $l8, ($l14 + 1696) & 0xFFFFFFFF, ($l14 + 1168) & 0xFFFFFFFF);
$l63 = $t929;
do {
$t930 = (($l12 & 255) !== 1);
if ($t930) { break 1; }
$l73 = 0.0;
do {
$l71 = $l13 - $l94;
$t931 = (((int)(($l71 >= (0.0)))) === 0);
if ($t931) { break 1; }
$l73 = $l71;
$t932 = ($l71 != (0.0));
if ($t932) { break 1; }
$l73 = 0.0;
} while (false);
$t933 = ($l63 > $l73);
if ($t933) { break 1; }
do {
$t934 = ($l63 == $l73);
if ($t934) { break 1; }
$l63 = $l73;
break 2;
} while (false);
$l63 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l63))[1]))))[1];
} while (false);
do {
$l73 = $l63 - $l65;
$t935 = (((int)(($l73 > (0.01)))) === 0);
if ($t935) { break 1; }
$t936 = !(($l111 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t936) { break 1; }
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
$t937 = (((int)(($l80 === 0))) === 0);
if ($t937) { break 1; }
$l71 = 0.0;
break 2;
} while (false);
$l6 = (\is_int($v64 = $l80 + 1) ? $v64 : __add64($l80, 1));
$t938 = ($l6 === 0);
if ($t938) { break 2; }
$l71 = $l23 * (__u64tof($l6));
} while (false);
do {
do {
$t939 = $l12 & 255;
if ($t939) { break 1; }
F508::run(($l14 + 64) & 0xFFFFFFFF, ($l36 + 1472) & 0xFFFFFFFF, $l8);
if (($addr = $l14 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t940 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t941 = ($t940 !== 0);
if ($t941) { break 1; }
F508::run(($l14 + 48) & 0xFFFFFFFF, ($l36 + 1544) & 0xFFFFFFFF, $l8);
if (($addr = $l14 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t942 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t943 = (((int)(($t942 === 0))) === 0);
if ($t943) { break 1; }
$l56 = 0;
$l67 = 0.0;
break 2;
} while (false);
$l67 = 0.0;
$l56 = 1;
$l71 = $l63 - $l71;
$t944 = (((int)(($l71 >= (0.0)))) === 0);
if ($t944) { break 1; }
$l67 = 0.0;
$t945 = ($l71 == (0.0));
if ($t945) { break 1; }
$l67 = $l71;
} while (false);
$l75 = (($l33 === 0)) ? 1298688 : $l83;
$l29 = (\is_int($v64 = $l111 - $l81) ? $v64 : __sub64($l111, $l81));
$l55 = ((($l111 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN))) ? $l81 : $l111;
$l30 = (\is_int($v64 = $l111 - $l55) ? $v64 : __sub64($l111, $l55));
if (($addr = $l14 + 1376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t946 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t946;
$l9 = ((((__mul32((($l111 & 0xFFFFFFFF)), 104)) + $l24) & 0xFFFFFFFF) + 102) & 0xFFFFFFFF;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t947 = (((int)((((\is_int($v64 = $l29 + $l6) ? $v64 : __add64($l29, $l6))) === 0))) === 0);
if ($t947) { break 1; }
$l40 = $l81;
break 3;
} while (false);
$t948 = (((\is_int($v64 = $l30 + $l6) ? $v64 : __add64($l30, $l6))) === 0);
if ($t948) { break 4; }
do {
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t949 = \ord($__bloodpdfEngineM[$addr]);
$t950 = ($t949 !== 8);
if ($t950) { break 1; }
$t951 = __loadI328U((($l9 + 1) & 0xFFFFFFFF));
$t952 = ($t951 === 1);
if ($t952) { break 1; }
$t953 = __loadI64((($l9 + 4294967234) & 0xFFFFFFFF));
$t954 = ($t953 !== 0);
if ($t954) { break 2; }
} while (false);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 2;
} while (false);
break;
}
$l40 = (\is_int($v64 = $l111 + $l6) ? $v64 : __add64($l111, $l6));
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
$l80 = $l111;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l80;
$t955 = ($l6 === $l81);
if ($t955) { break 2; }
$t956 = ($l6 === $l55);
if ($t956) { break 5; }
$l80 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
do {
$l66 = ($l24 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l66 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t957 = \ord($__bloodpdfEngineM[$addr]);
$t958 = ($t957 === 1);
if ($t958) { break 1; }
do {
do {
$t959 = !(($l40 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t959) { break 1; }
if (($addr = $l66 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t960 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t960;
if (($addr = $l14 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t961 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F813::run(($l14 + 5584) & 0xFFFFFFFF, $t961);
$t962 = ($l9 !== 8);
if ($t962) { continue 4; }
break 2;
} while (false);
if (($addr = $l14 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t963 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F813::run(($l14 + 5584) & 0xFFFFFFFF, $t963);
} while (false);
$l5 = 24;
$l78 = (\is_int($v64 = $l6 - $l111) ? $v64 : __sub64($l6, $l111));
$l17 = ($l75 + (__mul32((($l78 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l66 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t964 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l82 = $t964;
$l6 = 0;
$l25 = 18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t965 = ($l82 === $l6);
if ($t965) { continue 3; }
if (($addr = $l66 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t966 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t967 = __loadF64((($t966 + $l5) & 0xFFFFFFFF));
F948::run(($l14 + 480) & 0xFFFFFFFF, $t967);
$l19 = 0;
$l30 = 0;
do {
do {
$t968 = (($l78 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t968) { break 1; }
$l29 = 0;
$l18 = 0;
break 2;
} while (false);
$l29 = 0;
$l18 = 0;
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t969 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t970 = !(($l6 ^ \PHP_INT_MIN) < ($t969 ^ \PHP_INT_MIN));
if ($t970) { break 1; }
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t971 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t971 + $l25) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t972 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l14 + 5576, $t972);
if (($addr = $l9 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t973 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l14 + 5580, $t973);
$t974 = __loadI328U((($l9 + 4294967295) & 0xFFFFFFFF));
$l18 = $t974;
$t975 = __loadI328U((($l9 + 4294967294) & 0xFFFFFFFF));
$l19 = $t975;
$t976 = __loadI64((($l9 + 4294967286) & 0xFFFFFFFF));
$l29 = $t976;
$t977 = __loadI64((($l9 + 4294967278) & 0xFFFFFFFF));
$l30 = $t977;
} while (false);
$t978 = F74::run(($l14 + 5608) & 0xFFFFFFFF, 24, 2737511259);
$l9 = $t978;
__storeI328($l9 + 17, $l18);
__storeI328($l9 + 16, $l19);
__storeI64($l9 + 8, $l29);
__storeI64($l9, $l30);
if (($addr = $l14 + 5576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t979 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 18, $t979);
if (($addr = $l14 + 5580) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t980 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l9 + 22, $t980);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l25 = ($l25 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l14 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t981 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F813::run(($l14 + 5584) & 0xFFFFFFFF, $t981);
continue 1;
}
} while (false);
do {
if (($addr = $l14 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t982 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t982;
$t983 = ($l6 !== 0);
if ($t983) { break 1; }
do {
if (($addr = $l14 + 5600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t984 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t985 = ($t984 === 0);
if ($t985) { break 1; }
$t986 = __loadI6432U($l14 + 5584);
F85::run($t986);
} while (false);
do {
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t987 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t988 = ($t987 === 0);
if ($t988) { break 1; }
$t989 = __loadI6432U($l14 + 5608);
F85::run($t989);
} while (false);
$l67 = 0.0;
if (($addr = $l14 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t990 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t991 = ($t990 === 0);
if ($t991) { break 9; }
if (($addr = $l14 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t992 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t992;
break 8;
} while (false);
if (($addr = $l14 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t993 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t993;
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t994 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t994;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t995 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t995;
F956::run(($l14 + 5552) & 0xFFFFFFFF, $l9, $l6, (($l29 === 0)) ? 1298688 : $l5, $l29, $l73, $l56, $l67);
do {
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t996 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t997 = ($t996 === 0);
if ($t997) { break 1; }
F85::run($l5);
} while (false);
do {
if (($addr = $l14 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t998 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t999 = ($t998 === 0);
if ($t999) { break 1; }
F85::run($l9);
} while (false);
if (($addr = $l14 + 5552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1000 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1000;
if (($addr = $l14 + 5560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1001 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t1001;
$l25 = (($l30 === 0)) ? 1298688 : $l18;
if (($addr = $l14 + 5584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1002 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1002;
if (($addr = $l14 + 5592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1003 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1003;
$l6 = $l111;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l24 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1004 = ($l81 === $l6);
if ($t1004) { break 2; }
do {
$t1005 = (((int)(($l67 > (0.0)))) === 0);
if ($t1005) { break 1; }
$t1006 = !(($l6 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1006) { break 9; }
F112::run($l1, $l9, 0.0, $l67);
} while (false);
$t1007 = ($l55 === $l6);
if ($t1007) { break 9; }
do {
$t1008 = __loadI328U((($l9 + 103) & 0xFFFFFFFF));
$t1009 = ($t1008 === 1);
if ($t1009) { break 1; }
$t1010 = !(($l40 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1010) { break 4; }
$t1011 = __loadI328U((($l9 + 102) & 0xFFFFFFFF));
$t1012 = ($t1011 === 8);
if ($t1012) { break 4; }
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l9 = ($l9 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l14 + 5568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1013 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1014 = ($t1013 === 0);
if ($t1014) { break 1; }
F85::run($l18);
} while (false);
if (($addr = $l14 + 5600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1015 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1016 = (((int)(($t1015 === 0))) === 0);
if ($t1016) { break 9; }
break 10;
} while (false);
$l82 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l6 = (\is_int($v64 = $l6 - $l111) ? $v64 : __sub64($l6, $l111));
$t1017 = !(($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t1017) { break 7; }
$t1018 = __loadI64((($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1019 = F957::run($l1, $l2, $l9, $l25, $l30, $t1018);
$l67 = $l67 + $t1019;
$l6 = $l82;
continue 1;
}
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
$l72 = $l67 + $l72;
__storeF64($l14 + 1368, $l72);
$l67 = $l72 - $l70;
} while (false);
$l73 = 0.0;
do {
$t1020 = (((int)(($l67 >= (0.0)))) === 0);
if ($t1020) { break 1; }
$l73 = $l67;
$t1021 = ($l67 != (0.0));
if ($t1021) { break 1; }
$l73 = 0.0;
} while (false);
$l6 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1022 = ($l6 === $l33);
if ($t1022) { break 2; }
$l29 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l9 = ($l83 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1023 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t1023 + 1) ? $v64 : __add64($t1023, 1));
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1024 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t1024 + 17) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l9 + 24) & 0xFFFFFFFF;
do {
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t1025 = (((int)(($l6 === 0))) === 0);
if ($t1025) { break 1; }
$l6 = $l29;
continue 3;
} while (false);
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1026 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t1026;
$l9 = $l5;
$t1027 = (($l25 & 1) === 0);
if ($t1027) { continue 1; }
break;
}
break;
}
if (($addr = $l14 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1028 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F958::run($l83, $l33, $t1028);
break 2;
} while (false);
if (($addr = $l14 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1029 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F958::run($l83, $l33, $t1029);
$t1030 = ($l73 > $l63);
if ($t1030) { break 1; }
$t1031 = ($l63 != $l63);
if ($t1031) { break 1; }
$l69 = $l63;
$t1032 = ($l73 != $l63);
if ($t1032) { break 2; }
$l69 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
break 2;
} while (false);
$l69 = $l73;
} while (false);
do {
do {
do {
$t1033 = ($l31 === 0);
if ($t1033) { break 1; }
do {
$t1034 = !(($l111 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN));
if ($t1034) { break 1; }
$l70 = 0.0;
do {
$l72 = ($l72 - $l64) - ((($l72 > $l64)) ? $l23 : (0.0));
$t1035 = (((int)(($l72 >= (0.0)))) === 0);
if ($t1035) { break 1; }
$l70 = $l72;
$t1036 = ($l72 != (0.0));
if ($t1036) { break 1; }
$l70 = 0.0;
} while (false);
$l82 = 0;
__storeI64($l14 + 1160, 0);
__storeI64($l14 + 1152, 0);
__storeI64($l14 + 1144, 0);
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l53 + (__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1037 = ($l52 !== $l29);
if ($t1037) { break 1; }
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
$t1038 = ($l49 === $l6);
if ($t1038) { break 1; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1039 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1039;
$t1040 = !(($l29 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1040) { break 3; }
$t1041 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l30 = (\is_int($v64 = $l29 + $t1041) ? $v64 : __add64($l29, $t1041));
$t1042 = (($l30 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t1042) { break 5; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1043 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1044 = __loadI32((($l9 + 16) & 0xFFFFFFFF));
$l25 = $t1044;
$t1045 = (($l25 ^ \PHP_INT_MIN) < ($t1043 ^ \PHP_INT_MIN));
if ($t1045) { break 2; }
F48::run(199775997, 3797);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l14 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1046 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1047 = ($t1046 === 0);
if ($t1047) { break 1; }
F85::run($l26);
} while (false);
F85::run($l98 & 4294967295);
$t1048 = ($l82 === 0);
if ($t1048) { break 7; }
$l61 = ((($l81 ^ \PHP_INT_MIN) < ($l111 ^ \PHP_INT_MIN))) ? $l111 : $l81;
$l17 = ($l1 + 3080) & 0xFFFFFFFF;
if (($addr = $l14 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1049 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1049;
if (($addr = $l14 + 1376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1050 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l66 = $t1050;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1051 = ($l111 === $l81);
if ($t1051) { break 1; }
$t1052 = ($l111 !== $l61);
if ($t1052) { break 2; }
F48::run(199775997, 3841);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l14 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1053 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1054 = ($t1053 === 0);
if ($t1054) { break 19; }
$l6 = $l19;
break 18;
} while (false);
do {
$l18 = ($l66 + (__mul32((($l111 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l18 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1055 = \ord($__bloodpdfEngineM[$addr]);
$t1056 = ($t1055 !== 1);
if ($t1056) { break 1; }
if (($addr = $l1 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1057 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1058 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1058;
$l29 = $l9;
$t1059 = !(($l29 ^ \PHP_INT_MIN) < ($t1057 ^ \PHP_INT_MIN));
if ($t1059) { break 1; }
$l25 = (($l9 * 584) & 0xFFFFFFFF);
$l6 = $l82;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1060 = ($l6 === 0);
if ($t1060) { break 2; }
if (($addr = $l1 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1061 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t1061;
$t1062 = !(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t1062) { break 8; }
__copy($__bloodpdfEngineM, ($l14 + 480) & 0xFFFFFFFF, $l9, 80);
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1063 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1063;
do {
if (($addr = $l1 + 3408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1064 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1065 = ($t1064 !== 0);
if ($t1065) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l30);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l5);
F959::run(($l14 + 5608) & 0xFFFFFFFF, $l30, $l30, 399551995);
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1066 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1066;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1067 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t1067;
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1068 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3408, $t1068);
__storeI64($l1 + 3400, $l30);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l5);
} while (false);
F816::run(((($l5 + $l25) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF, ($l14 + 480) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l111 = (\is_int($v64 = $l111 + 1) ? $v64 : __add64($l111, 1));
$t1069 = F147::run($l18, $l17);
$l29 = $t1069;
$l25 = __mul32((($l29 & 0xFFFFFFFF)), 696);
$l6 = $l82;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1070 = ($l6 === 0);
if ($t1070) { continue 2; }
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1071 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t1071;
$t1072 = !(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t1072) { break 8; }
__copy($__bloodpdfEngineM, ($l14 + 480) & 0xFFFFFFFF, $l9, 80);
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1073 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1073;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1074 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1075 = ($t1074 !== 0);
if ($t1075) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l30);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l5);
F148::run(($l14 + 5608) & 0xFFFFFFFF, $l30, $l30, 399551995);
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1076 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1076;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1077 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t1077;
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1078 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t1078);
__storeI64($l1 + 3088, $l30);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l5);
} while (false);
F816::run(((($l5 + $l25) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF, ($l14 + 480) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1079 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1080 = F949::run(($t1079 + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$t1081 = $t1080 & 1;
if ($t1081) { break 7; }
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
if (($addr = $l14 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1082 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1083 = ($t1082 === 0);
if ($t1083) { break 10; }
$t1084 = __loadI6432U($l14 + 1144);
$l6 = $t1084;
break 9;
} while (false);
$l33 = (\is_int($v64 = $l95 - $l29) ? $v64 : __sub64($l95, $l29));
$l33 = ((($l95 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN))) ? 0 : $l33;
$l30 = ((($l30 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l30 : $l61;
$l78 = (\is_int($v64 = $l30 - $l29) ? $v64 : __sub64($l30, $l29));
$l30 = ((($l30 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN))) ? 0 : $l78;
$l18 = ($l29 & 0xFFFFFFFF);
$l5 = ($l18 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1085 = ($l30 === 0);
if ($t1085) { continue 2; }
do {
$t1086 = ($l33 === 0);
if ($t1086) { break 1; }
$t1087 = __loadF64((($l26 + $l5) & 0xFFFFFFFF));
$l72 = $t1087;
$t1088 = __loadF64((($l41 + $l5) & 0xFFFFFFFF));
$l67 = $t1088;
$t1089 = F280::run(($l14 + 1144) & 0xFFFFFFFF, 80, 399551995);
$l9 = $t1089;
__storeI32($l9 + 64, $l25);
__storeF64($l9 + 24, $l70);
__storeF64($l9 + 16, $l67);
__storeF64($l9 + 8, $l64);
__storeF64($l9, $l72);
__storeI32($l9 + 76, 4294967295);
$l19 = ($l18 + 1) & 0xFFFFFFFF;
__storeI32($l9 + 72, $l19);
__storeI32($l9 + 68, $l18);
__storeF64($l9 + 56, $l70);
__storeF64($l9 + 48, $l67);
__storeF64($l9 + 40, $l64);
__storeF64($l9 + 32, $l72);
if (($addr = $l14 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1090 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l82 = (\is_int($v64 = $t1090 + 1) ? $v64 : __add64($t1090, 1));
__storeI64($l14 + 1152, $l82);
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : __add64($l30, -1));
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : __add64($l33, -1));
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
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
do {
do {
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1091 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1091;
$t1092 = !(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1092) { break 1; }
$t1093 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l30 = (\is_int($v64 = $l6 + $t1093) ? $v64 : __add64($l6, $t1093));
$t1094 = (($l30 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t1094) { break 2; }
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1095 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1096 = __loadI32((($l9 + 16) & 0xFFFFFFFF));
$l5 = $t1096;
$t1097 = (($l5 ^ \PHP_INT_MIN) < ($t1095 ^ \PHP_INT_MIN));
if ($t1097) { break 1; }
F48::run(199775997, 3709);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1098 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1099 = F949::run(($t1098 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$t1100 = $t1099 & 1;
if ($t1100) { break 4; }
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
$t1101 = !(($l6 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN));
if ($t1101) { break 1; }
$l33 = ((($l30 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l30 : $l61;
$l18 = ($l6 & 0xFFFFFFFF);
$l9 = ($l18 << (3 & 31)) & 0xFFFFFFFF;
$t1102 = __loadF64((($l26 + $l9) & 0xFFFFFFFF));
$l73 = $t1102;
$t1103 = __loadF64((($l41 + $l9) & 0xFFFFFFFF));
$l71 = $l73 + $t1103;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l25 = ((((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l67 = $l73;
$l9 = $l25;
do {
do {
do {
do {
$l6 = $l30;
$t1104 = !(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t1104) { break 1; }
$t1105 = ($l95 === $l6);
if ($t1105) { break 2; }
$t1106 = __loadF64((($l26 + $l9) & 0xFFFFFFFF));
$l72 = $t1106;
$t1107 = ($l67 < $l72);
if ($t1107) { break 3; }
$t1108 = ($l72 != $l72);
if ($t1108) { break 3; }
$l73 = $l72;
$t1109 = ($l67 != $l72);
if ($t1109) { break 4; }
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) | (\unpack('q', \pack('e', $l67))[1]))))[1];
break 4;
} while (false);
do {
do {
$l72 = $l71 - $l67;
$t1110 = (((int)(($l72 >= (0.0)))) === 0);
if ($t1110) { break 1; }
$t1111 = ($l72 != (0.0));
if ($t1111) { break 2; }
} while (false);
$l72 = 0.0;
} while (false);
$t1112 = F280::run(($l14 + 1144) & 0xFFFFFFFF, 80, 399551995);
$l9 = $t1112;
__storeI32($l9 + 64, $l5);
__storeF64($l9 + 24, $l70);
__storeF64($l9 + 16, $l72);
__storeF64($l9 + 8, $l64);
__storeF64($l9, $l67);
__storeI32($l9 + 76, 4294967295);
__storeI6432($l9 + 72, $l33);
__storeI32($l9 + 68, $l18);
__storeF64($l9 + 56, $l70);
__storeF64($l9 + 48, $l72);
__storeF64($l9 + 40, $l64);
__storeF64($l9 + 32, $l67);
if (($addr = $l14 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l82 = (\is_int($v64 = $t1113 + 1) ? $v64 : __add64($t1113, 1));
__storeI64($l14 + 1152, $l82);
continue 7;
} while (false);
F48::run(199775997, 3740);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l73 = $l67;
} while (false);
$l25 = ($l9 + 8) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t1114 = __loadF64((($l41 + $l9) & 0xFFFFFFFF));
$l72 = $l72 + $t1114;
$t1115 = ($l71 > $l72);
if ($t1115) { continue 1; }
$t1116 = ($l72 != $l72);
if ($t1116) { continue 1; }
break;
}
$l71 = (($l71 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1]) : $l72;
continue 1;
}
} while (false);
break;
}
F48::run(199775997, 3718);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l14 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1118 = ($t1117 === 0);
if ($t1118) { break 1; }
F85::run($l26);
} while (false);
$l6 = $l98 & 4294967295;
break 2;
} while (false);
do {
if (($addr = $l14 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1120 = ($t1119 === 0);
if ($t1120) { break 1; }
F85::run($l26);
} while (false);
$l6 = $l98 & 4294967295;
} while (false);
F85::run($l6);
} while (false);
do {
do {
do {
if (($addr = $l1 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = $t1121;
$t1122 = !(($l20 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1122) { break 1; }
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1123 = ($l20 === $l61);
if ($t1123) { break 1; }
if (($addr = $l1 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1124;
$t1125 = (($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t1125) { break 2; }
F48::run(199775997, 3909);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1126 = ($l51 === 0);
if ($t1126) { break 1; }
F85::run($l53);
} while (false);
$t1127 = (((int)(($l48 === 0))) === 0);
if ($t1127) { break 7; }
break 8;
} while (false);
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1128;
do {
if (($addr = $l1 + 3408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1130 = ($t1129 !== 0);
if ($t1130) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l6);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l9);
F959::run(($l14 + 5608) & 0xFFFFFFFF, $l6, $l6, 399551995);
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1131;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1132;
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3408, $t1133);
__storeI64($l1 + 3400, $l6);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l9);
} while (false);
$l5 = __mul32((($l20 & 0xFFFFFFFF)), 584);
__storeI328((((($l9 + $l5) & 0xFFFFFFFF) + 572) & 0xFFFFFFFF), $l57);
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t1134 + $l5) & 0xFFFFFFFF) + 573) & 0xFFFFFFFF), $l93);
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t1135 + $l5) & 0xFFFFFFFF) + 496) & 0xFFFFFFFF), $l7);
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t1136 + $l5) & 0xFFFFFFFF) + 574) & 0xFFFFFFFF), $l77);
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeF64((((($t1137 + $l5) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF), $l63);
$t1138 = F955::run(1, $l36, 0.0, $l11, $l8, ($l14 + 1696) & 0xFFFFFFFF, ($l14 + 1168) & 0xFFFFFFFF);
$l72 = $t1138;
if (($addr = $l1 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1140 = !(($l20 ^ \PHP_INT_MIN) < ($t1139 ^ \PHP_INT_MIN));
if ($t1140) { break 4; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1143 = __loadI32((((($t1142 + $l5) & 0xFFFFFFFF) + 564) & 0xFFFFFFFF));
$l9 = $t1143;
$t1144 = !(($l9 ^ \PHP_INT_MIN) < ($t1141 ^ \PHP_INT_MIN));
if ($t1144) { break 3; }
__storeI64($l14 + 776, 0);
__storeI64($l14 + 784, 0);
__storeI64($l14 + 792, 0);
__storeI64($l14 + 800, 0);
__storeI64($l14 + 744, 0);
__storeI64($l14 + 752, 0);
__storeI64($l14 + 760, 0);
__storeI64($l14 + 768, 0);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1146 = F955::run(1, ($t1145 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 0.0, $l11, -1.0, ($l14 + 776) & 0xFFFFFFFF, ($l14 + 744) & 0xFFFFFFFF);
$l67 = $t1146;
if (($addr = $l1 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1147;
$t1148 = !(($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t1148) { break 2; }
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1149;
do {
$t1150 = (((int)(($l67 > (0.0)))) === 0);
if ($t1150) { break 1; }
$t1151 = __loadI64((((($l9 + $l5) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
$l67 = $l67 + ($l65 - (__u64tof(((\is_int($v64 = $t1151 * 20) ? $v64 : __mul64($t1151, 20))))));
$t1152 = ($l72 > $l67);
if ($t1152) { break 1; }
$t1153 = ($l67 != $l67);
if ($t1153) { break 1; }
do {
$t1154 = ($l72 == $l67);
if ($t1154) { break 1; }
$l72 = $l67;
break 2;
} while (false);
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
} while (false);
do {
if (($addr = $l1 + 3408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1156 = ($t1155 !== 0);
if ($t1156) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l6);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l9);
F959::run(($l14 + 5608) & 0xFFFFFFFF, $l6, $l6, 399551995);
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1157;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1158;
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3408, $t1159);
__storeI64($l1 + 3400, $l6);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l9);
} while (false);
$l30 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
__storeF64((((($l9 + $l5) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF), $l72);
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t1160 + $l5) & 0xFFFFFFFF) + 575) & 0xFFFFFFFF), $l76);
$l6 = $l49;
$l9 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1161 = ($l6 !== 0);
if ($t1161) { break 1; }
$l6 = $l52;
$l9 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1162 = (((int)(($l6 === 0))) === 0);
if ($t1162) { break 1; }
$l20 = $l30;
continue 5;
} while (false);
do {
if (($addr = $l1 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1163;
$t1164 = !(($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t1164) { break 1; }
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 448, $t1165);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 440, $t1166);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 432, $t1167);
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1168;
do {
if (($addr = $l1 + 3408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1170 = ($t1169 !== 0);
if ($t1170) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l29);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l25);
F959::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1171;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1172;
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3408, $t1173);
__storeI64($l1 + 3400, $l29);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l25);
} while (false);
F960::run(((($l25 + $l5) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF, ($l14 + 432) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(199775997, 4032);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l1 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1174;
$t1175 = !(($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t1175) { break 1; }
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 472, $t1176);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 464, $t1177);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 456, $t1178);
if (($addr = $l1 + 3392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1179;
do {
if (($addr = $l1 + 3408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1181 = ($t1180 !== 0);
if ($t1181) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l29);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l25);
F959::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1182;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1183;
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3408, $t1184);
__storeI64($l1 + 3400, $l29);
__storeI32($l1 + 3396, 0);
__storeI32($l1 + 3392, $l25);
} while (false);
F960::run(((($l25 + $l5) & 0xFFFFFFFF) + 272) & 0xFFFFFFFF, ($l14 + 456) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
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
$t1185 = ($l51 === 0);
if ($t1185) { break 1; }
F85::run($l53);
} while (false);
$t1186 = ($l48 === 0);
if ($t1186) { break 2; }
} while (false);
F85::run($l50);
} while (false);
$l67 = $l94 + $l69;
__storeF64($l14 + 1368, $l68 + $l67);
F917::run($l1, $l2, $l21, $l34, 1, $l62, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1368) & 0xFFFFFFFF, ($l14 + 1376) & 0xFFFFFFFF);
if (($addr = $l14 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l74, $t1187);
if (($addr = $l14 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l74 + 8, $t1188);
if (($addr = $l14 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l74 + 16, $t1189);
if (($addr = $l14 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l74 + 24, $t1190);
__storeF64($l14 + 736, $l85);
__storeF64($l14 + 728, $l91);
__storeF64($l14 + 720, $l84);
__storeF64($l14 + 712, $l90);
if (($addr = $l14 + 5456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 648, $t1191);
if (($addr = $l14 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 656, $t1192);
if (($addr = $l14 + 5472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 664, $t1193);
if (($addr = $l14 + 5480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 672, $t1194);
if (($addr = $l14 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1195 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l72 = $t1195;
$t1196 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l14 + 648) & 0xFFFFFFFF);
$l9 = $t1196;
__storeI64($l14 + 624, 0);
__storeI64($l14 + 616, 0);
__storeF64($l14 + 640, $l72);
__storeF64($l14 + 632, $l62);
F145::run(($l14 + 1040) & 0xFFFFFFFF, 6, ($l14 + 616) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l14 + 1376) & 0xFFFFFFFF);
do {
$t1197 = ($l35 === 0);
if ($t1197) { break 1; }
F85::run($l32);
} while (false);
do {
do {
$t1198 = $l10;
if ($t1198) { break 1; }
$t1199 = F147::run(($l14 + 1040) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l6 = $t1199;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1200;
$t1201 = !(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t1201) { break 2; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1202;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1204 = ($t1203 !== 0);
if ($t1204) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l20);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l9);
F148::run(($l14 + 5608) & 0xFFFFFFFF, $l20, $l20, 399551995);
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1205 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1205;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1206;
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t1207);
__storeI64($l1 + 3088, $l20);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeF64((($l9 + 184) & 0xFFFFFFFF), $l67);
__storeF64((($l9 + 176) & 0xFFFFFFFF), $l62);
__storeF64((($l9 + 168) & 0xFFFFFFFF), $l68);
__storeI64((($l9 + 160) & 0xFFFFFFFF), 0);
__storeI328((($l9 + 152) & 0xFFFFFFFF), 1);
} while (false);
do {
$t1208 = ($l3 === 4294967295);
if ($t1208) { break 1; }
F872::run($l1, ($l14 + 1040) & 0xFFFFFFFF, $l3, ($l14 + 5432) & 0xFFFFFFFF);
do {
if (($addr = $l14 + 5448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1210 = ($t1209 < 1);
if ($t1210) { break 1; }
F64::run(($l14 + 5432) & 0xFFFFFFFF);
} while (false);
F961::run($l1, $l2, ($l14 + 1040) & 0xFFFFFFFF);
$l9 = ($l14 + 1040) & 0xFFFFFFFF;
break 18;
} while (false);
$l9 = ($l14 + 1040) & 0xFFFFFFFF;
if (($addr = $l14 + 5448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1212 = ($t1211 < 1);
if ($t1212) { break 17; }
F64::run(($l14 + 5432) & 0xFFFFFFFF);
break 17;
} while (false);
F48::run(199775997, 4088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1213 = F267::run($l61, 16, 399551995);
$l36 = ($t1213 & 0xFFFFFFFF);
$t1214 = F267::run($l61, 16, 399551995);
$l17 = ($t1214 & 0xFFFFFFFF);
do {
do {
do {
$l18 = ($l56 + (__mul32((($l81 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l66 = ($l18 + 8) & 0xFFFFFFFF;
if (($addr = $l66) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1216 = ($t1215 === 0);
if ($t1216) { break 1; }
F962::run(($l14 + 1432) & 0xFFFFFFFF, 1);
$t1217 = $l75;
if ($t1217) { break 2; }
if (($addr = $l66) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1219 = ($t1218 === 0);
if ($t1219) { break 3; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1220 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $t1220 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t1221;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1222 = ($l6 === $l30);
if ($t1222) { break 2; }
if (($addr = $l66) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1224 = ($t1223 === 0);
if ($t1224) { break 7; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1225;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1227 = !(($l6 ^ \PHP_INT_MIN) < ($t1226 ^ \PHP_INT_MIN));
if ($t1227) { break 8; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t1228 + (__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t1229 = __loadI6416U($l9 + 20);
$l20 = $t1229;
if (($addr = $l9 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1230 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1230;
$l29 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l6 = $l29;
if (($addr = $l9 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1231 = \ord($__bloodpdfEngineM[$addr]);
$t1232 = $t1231 & 1;
if ($t1232) { continue 1; }
$l25 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1234;
$t1235 = !(($l9 ^ \PHP_INT_MIN) < ($t1233 ^ \PHP_INT_MIN));
if ($t1235) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1236 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1237 = __loadI32((($t1236 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t1237;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1239 = !(($l25 ^ \PHP_INT_MIN) < ($t1238 ^ \PHP_INT_MIN));
if ($t1239) { break 9; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1240 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F523::run(($l14 + 1416) & 0xFFFFFFFF, ((($t1240 + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2696) & 0xFFFFFFFF);
$l6 = $l5;
$l20 = (\is_int($v64 = $l20 + $l6) ? $v64 : __add64($l20, $l6));
$l20 = ((($l20 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l20 : $l61;
$l6 = (\is_int($v64 = $l20 - $l6) ? $v64 : __sub64($l20, $l6));
$l6 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6;
$l9 = ($l36 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1241 = (((int)(($l6 === 0))) === 0);
if ($t1241) { break 1; }
$l6 = $l29;
continue 3;
} while (false);
F524::run(($l14 + 600) & 0xFFFFFFFF, $l9, ($l14 + 1416) & 0xFFFFFFFF);
if (($addr = $l14 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t1242);
if (($addr = $l14 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t1243);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
if (($addr = $l66) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l78 = $t1244;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1245 = ($l33 === $l78);
if ($t1245) { break 3; }
$l82 = (\is_int($v64 = $l33 + 1) ? $v64 : __add64($l33, 1));
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1246 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = ((($l33 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$t1247 = __loadI64((((($t1246 + $l19) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l30 = $t1247;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1248 = ($l6 !== $l30);
if ($t1248) { break 1; }
$l33 = $l82;
continue 3;
} while (false);
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1249 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t1249 + $l19) & 0xFFFFFFFF;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1251 = !(($l6 ^ \PHP_INT_MIN) < ($t1250 ^ \PHP_INT_MIN));
if ($t1251) { break 10; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1252 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t1252 + (__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t1253 = __loadI6416U($l9 + 20);
$l29 = $t1253;
if (($addr = $l9 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1254;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1255;
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l6 = $l20;
if (($addr = $l9 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1256 = \ord($__bloodpdfEngineM[$addr]);
$t1257 = $t1256 & 1;
if ($t1257) { continue 1; }
$l6 = $l20;
$t1258 = __loadI6416U($l9 + 22);
if (($addr = $l66) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1260 = __ltu64(((\is_int($v64 = $l33 + $t1258) ? $v64 : __add64($l33, $t1258))), $t1259);
if ($t1260) { continue 1; }
$l9 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1262 = !(($l25 ^ \PHP_INT_MIN) < ($t1261 ^ \PHP_INT_MIN));
if ($t1262) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1263 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1264 = __loadI32((($t1263 + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t1264;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1266 = !(($l9 ^ \PHP_INT_MIN) < ($t1265 ^ \PHP_INT_MIN));
if ($t1266) { break 11; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F523::run(($l14 + 1400) & 0xFFFFFFFF, ((($t1267 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2728) & 0xFFFFFFFF);
$l6 = $l5;
$l29 = (\is_int($v64 = $l29 + $l6) ? $v64 : __add64($l29, $l6));
$l29 = ((($l29 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l29 : $l61;
$l6 = (\is_int($v64 = $l29 - $l6) ? $v64 : __sub64($l29, $l6));
$l6 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6;
$l9 = ($l17 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1268 = (((int)(($l6 === 0))) === 0);
if ($t1268) { break 1; }
$l6 = $l20;
continue 3;
} while (false);
F524::run(($l14 + 584) & 0xFFFFFFFF, $l9, ($l14 + 1400) & 0xFFFFFFFF);
if (($addr = $l14 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t1269);
if (($addr = $l14 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t1270);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
} while (false);
F962::run(($l14 + 1432) & 0xFFFFFFFF, 0);
} while (false);
$l81 = (\is_int($v64 = $l81 + 1) ? $v64 : __add64($l81, 1));
$t1271 = F74::run(($l14 + 1480) & 0xFFFFFFFF, 24, 399551995);
$l9 = $t1271;
__storeI64($l9 + 16, $l61);
__storeI64($l9 + 8, $l61);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l36);
$t1272 = F74::run(($l14 + 1456) & 0xFFFFFFFF, 24, 399551995);
$l9 = $t1272;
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
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : __add64($l33, 1));
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1273 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1274 = (((int)(($t1273 > (0.0)))) === 0);
if ($t1274) { continue 1; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
continue 1;
}
} while (false);
F508::run(($l14 + 288) & 0xFFFFFFFF, $l18, $l92);
if (($addr = $l14 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1276 = ($t1275 !== 1);
if ($t1276) { break 1; }
do {
if (($addr = $l14 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1277;
$l72 = \unpack('e', \pack('q', $l29))[1];
$t1278 = ($l72 > (0.0));
if ($t1278) { break 1; }
$t1279 = (($l26 & ((int)(($l72 >= (0.0))))) === 0);
if ($t1279) { break 2; }
} while (false);
$t1280 = !(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1280) { break 3; }
$l18 = ($l31 + $l25) & 0xFFFFFFFF;
__storeI64($l18, 1);
__storeI64((($l18 + 8) & 0xFFFFFFFF), $l29);
} while (false);
do {
$t1281 = !(($l6 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t1281) { break 1; }
F508::run(($l14 + 272) & 0xFFFFFFFF, ($l41 + $l9) & 0xFFFFFFFF, $l92);
if (($addr = $l14 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1283 = ($t1282 !== 1);
if ($t1283) { break 1; }
if (($addr = $l14 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1284;
$l72 = \unpack('e', \pack('q', $l29))[1];
$t1285 = (((int)(($l72 > (0.0)))) === 0);
if ($t1285) { break 1; }
$t1286 = !(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t1286) { break 4; }
do {
do {
$l18 = ($l66 + $l5) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1287 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t1287;
$t1288 = (((int)(($l67 > $l72))) === 0);
if ($t1288) { break 1; }
$l63 = $l67;
break 2;
} while (false);
$l63 = $l72;
$t1289 = ($l67 != $l72);
if ($t1289) { break 1; }
$l63 = \unpack('e', \pack('q', ($l29 & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
__storeF64($l18, $l63);
do {
do {
$l18 = ($l17 + $l5) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1290 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t1290;
$t1291 = (((int)(($l67 > $l72))) === 0);
if ($t1291) { break 1; }
$l72 = $l67;
break 2;
} while (false);
$t1292 = ($l67 != $l72);
if ($t1292) { break 1; }
$l72 = \unpack('e', \pack('q', ($l29 & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
__storeF64($l18, $l72);
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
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
F954::run($l56, $l55, $l54);
do {
$t1293 = $l24;
if ($t1293) { break 1; }
$t1294 = ($l61 === 0);
if ($t1294) { break 1; }
$l6 = (\is_int($v64 = $l61 + 1) ? $v64 : __add64($l61, 1));
$t1295 = ($l6 === 0);
if ($t1295) { break 3; }
$l67 = $l67 + ($l23 * (__u64tof($l6)));
} while (false);
$l63 = 0.0;
do {
$l73 = $l72 - $l73;
$t1296 = (((int)(($l73 >= (0.0)))) === 0);
if ($t1296) { break 1; }
$l63 = $l73;
$t1297 = ($l73 != (0.0));
if ($t1297) { break 1; }
$l63 = 0.0;
} while (false);
$t1298 = F955::run(1, $l17, $l67, $l63, $l8, ($l14 + 1976) & 0xFFFFFFFF, ($l14 + 1944) & 0xFFFFFFFF);
$l67 = $t1298;
do {
$t1299 = (($l12 & 255) !== 1);
if ($t1299) { break 1; }
$l63 = 0.0;
do {
$l73 = $l13 - $l65;
$t1300 = (((int)(($l73 >= (0.0)))) === 0);
if ($t1300) { break 1; }
$l63 = $l73;
$t1301 = ($l73 != (0.0));
if ($t1301) { break 1; }
$l63 = 0.0;
} while (false);
$t1302 = ($l67 > $l63);
if ($t1302) { break 1; }
do {
$t1303 = ($l67 == $l63);
if ($t1303) { break 1; }
$l67 = $l63;
break 2;
} while (false);
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
} while (false);
__storeI64($l14 + 1936, 0);
__storeI64($l14 + 1928, 0);
__storeI64($l14 + 1920, 0);
__storeI64($l14 + 1912, 0);
do {
do {
$t1304 = ($l34 !== 0);
if ($t1304) { break 1; }
$l63 = 0.0;
$l65 = $l65 + $l67;
$l67 = $l65 + (0.0);
__storeF64($l14 + 1912, $l67);
break 2;
} while (false);
F917::run($l1, $l2, $l32, $l34, 0, $l72, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1912) & 0xFFFFFFFF, ($l14 + 1920) & 0xFFFFFFFF);
$l65 = $l65 + $l67;
if (($addr = $l14 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1305 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l63 = $t1305;
__storeF64($l14 + 1912, $l65 + $l63);
F917::run($l1, $l2, $l32, $l34, 1, $l72, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1912) & 0xFFFFFFFF, ($l14 + 1920) & 0xFFFFFFFF);
if (($addr = $l14 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1306 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l67 = $t1306;
} while (false);
if (($addr = $l14 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 24, $t1307);
if (($addr = $l14 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 16, $t1308);
if (($addr = $l14 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 8, $t1309);
if (($addr = $l14 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36, $t1310);
if (($addr = $l14 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l66, $t1311);
if (($addr = $l14 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l66 + 8, $t1312);
if (($addr = $l14 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l66 + 16, $t1313);
if (($addr = $l14 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l66 + 24, $t1314);
if (($addr = $l14 + 5456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 840, $t1315);
if (($addr = $l14 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 848, $t1316);
if (($addr = $l14 + 5472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 856, $t1317);
if (($addr = $l14 + 5480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 864, $t1318);
$t1319 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l14 + 840) & 0xFFFFFFFF);
$l9 = $t1319;
__storeI64($l14 + 816, 0);
__storeI64($l14 + 808, 0);
__storeF64($l14 + 832, $l67);
__storeF64($l14 + 824, $l72);
F145::run(($l14 + 1808) & 0xFFFFFFFF, 6, ($l14 + 808) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l14 + 1920) & 0xFFFFFFFF);
do {
$t1320 = ($l35 === 0);
if ($t1320) { break 1; }
F85::run($l32);
} while (false);
do {
$t1321 = ($l34 === 0);
if ($t1321) { break 1; }
$t1322 = F147::run(($l14 + 1808) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l6 = $t1322;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1323;
$t1324 = !(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t1324) { break 4; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1325 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1325;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1327 = ($t1326 !== 0);
if ($t1327) { break 1; }
__storeI64($l14 + 5624, 0);
__storeI64($l14 + 5616, $l20);
__storeI32($l14 + 5612, 0);
__storeI32($l14 + 5608, $l9);
F148::run(($l14 + 5608) & 0xFFFFFFFF, $l20, $l20, 399551995);
if (($addr = $l14 + 5608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1328 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1328;
if (($addr = $l14 + 5616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1329;
if (($addr = $l14 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t1330);
__storeI64($l1 + 3088, $l20);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeF64((($l9 + 184) & 0xFFFFFFFF), $l65);
__storeF64((($l9 + 176) & 0xFFFFFFFF), $l72);
__storeF64((($l9 + 168) & 0xFFFFFFFF), $l63);
__storeI64((($l9 + 160) & 0xFFFFFFFF), 0);
__storeI328((($l9 + 152) & 0xFFFFFFFF), 1);
} while (false);
do {
$t1331 = ($l3 === 4294967295);
if ($t1331) { break 1; }
F872::run($l1, ($l14 + 1808) & 0xFFFFFFFF, $l3, ($l14 + 5432) & 0xFFFFFFFF);
do {
if (($addr = $l14 + 5448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1333 = ($t1332 < 1);
if ($t1333) { break 1; }
F64::run(($l14 + 5432) & 0xFFFFFFFF);
} while (false);
F961::run($l1, $l2, ($l14 + 1808) & 0xFFFFFFFF);
$l9 = ($l14 + 1808) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = ($l14 + 1808) & 0xFFFFFFFF;
if (($addr = $l14 + 5448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1335 = ($t1334 < 1);
if ($t1335) { break 1; }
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
