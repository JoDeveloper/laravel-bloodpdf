<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1602 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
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
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l5 = ($__bloodpdfEngineG0 - 12608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 256) & 0xFFFFFFFF;
$l7 = ($l0 + 2776) & 0xFFFFFFFF;
$l8 = ($l0 + 2240) & 0xFFFFFFFF;
$l9 = ($l0 + 2752) & 0xFFFFFFFF;
$l10 = ($l0 + 2728) & 0xFFFFFFFF;
$l11 = ($l0 + 2704) & 0xFFFFFFFF;
$l12 = ($l0 + 2680) & 0xFFFFFFFF;
$l13 = ($l0 + 2656) & 0xFFFFFFFF;
$l14 = ($l0 + 2632) & 0xFFFFFFFF;
$l15 = ($l0 + 2608) & 0xFFFFFFFF;
$l16 = ($l0 + 2584) & 0xFFFFFFFF;
$l17 = ($l0 + 2560) & 0xFFFFFFFF;
$l18 = ($l0 + 2536) & 0xFFFFFFFF;
$l19 = ($l0 + 2512) & 0xFFFFFFFF;
$l20 = ($l0 + 2488) & 0xFFFFFFFF;
$l21 = ($l0 + 2464) & 0xFFFFFFFF;
$l22 = ($l0 + 2440) & 0xFFFFFFFF;
$l23 = ($l0 + 2416) & 0xFFFFFFFF;
$l24 = ($l0 + 2392) & 0xFFFFFFFF;
$l25 = ($l0 + 2368) & 0xFFFFFFFF;
$l26 = ($l0 + 2344) & 0xFFFFFFFF;
$l27 = ($l0 + 2320) & 0xFFFFFFFF;
$l28 = ($l0 + 2112) & 0xFFFFFFFF;
$l29 = ($l0 + 776) & 0xFFFFFFFF;
$l30 = ($l0 + 1984) & 0xFFFFFFFF;
$l31 = ($l0 + 1856) & 0xFFFFFFFF;
$l32 = ($l0 + 1728) & 0xFFFFFFFF;
$l33 = ($l0 + 1600) & 0xFFFFFFFF;
$l34 = ($l0 + 1472) & 0xFFFFFFFF;
$l35 = ($l0 + 1344) & 0xFFFFFFFF;
$l36 = ($l0 + 1216) & 0xFFFFFFFF;
$l37 = ($l0 + 2808) & 0xFFFFFFFF;
$l38 = ($l0 + 2800) & 0xFFFFFFFF;
$l39 = ($l0 + 2296) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 152);
$l40 = $t0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t1 = __loadI64($l4 + 8);
$l41 = $t1;
$t2 = ($l41 === 0);
if ($t2) { break 1; }
$l41 = __add64($l41, -1);
__storeI64($l4 + 8, $l41);
$t3 = __loadI32($l4);
$l42 = ($t3 + (((($l41 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = __loadI32($l42);
$l43 = $t4;
$l44 = $l43;
$t5 = !__ltu64($l44, $l40);
if ($t5) { continue 4; }
$t6 = __loadI32($l42 + 12);
$l45 = $t6;
$t7 = __loadI32($l42 + 8);
$l46 = $t7;
$t8 = __loadI32($l42 + 4);
$l42 = $t8;
do {
$t9 = __loadI32($l1 + 144);
$l47 = $t9;
$l48 = ($l47 + (__mul32($l43, 28))) & 0xFFFFFFFF;
$t10 = __loadI328U((($l48 + 26) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 3; } else { break 4; }
} while (false);
$l49 = ($l47 + 24) & 0xFFFFFFFF;
$l50 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l42 = ($l49 + (__mul32((($l41 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t12 = ($l40 !== $l41);
if ($t12) { break 1; }
$l41 = $l40;
break 3;
} while (false);
do {
do {
$t13 = __loadI328U((($l42 + 2) & 0xFFFFFFFF));
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
$t15 = __loadI64($l1 + 224);
$t16 = __loadI3216U($l42);
$l51 = $t16;
$t17 = !__ltu64($l51, $t15);
if ($t17) { break 2; }
$t18 = __loadI32($l1 + 216);
$l51 = ($t18 + (__mul32($l51, 24))) & 0xFFFFFFFF;
$t19 = __loadI64($l51 + 16);
$l52 = $t19;
$t20 = __loadI64($l51 + 8);
$l53 = (int)(($l52 < -6917529027641081856));
$t21 = ((($l53) ? ((__shru64($l52, 56)) & 31) : $t20) !== 4);
if ($t21) { break 1; }
$t22 = __loadI32($l51);
$l51 = ($l53) ? $l51 : $t22;
$t23 = __loadI32($l51);
$t24 = ($t23 === 1819112552);
if ($t24) { break 5; }
$t25 = __loadI32($l51);
$t26 = ($t25 === 1280136264);
if ($t26) { break 5; }
$t27 = __loadI32($l51);
$t28 = ($t27 === 2036625250);
if ($t28) { break 4; }
$t29 = __loadI32($l51);
$t30 = ($t29 === 1497648962);
if ($t30) { break 4; }
} while (false);
$l41 = __add64($l41, 1);
$l42 = ($l42 + 28) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(203952207, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F784::run($l5);
__copy($__bloodpdfEngineM, ($l5 + 9480) & 0xFFFFFFFF, $l5, 3128);
__storeI328($l5 + 12515, 0);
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
$t31 = $l50 & 1;
if ($t31) { break 1; }
__storeI64($l5 + 9472, 0);
__storeI64($l5 + 9464, 0);
__storeI64($l5 + 9456, 0);
do {
$t32 = F381::run($l6, 1248000);
$l52 = $t32;
$t33 = (($l52 & 255) !== 1);
if ($t33) { break 1; }
do {
$l52 = __shru64($l52, 32);
$t34 = __loadI64($l0 + 416);
$t35 = __ltu64($l52, $t34);
if ($t35) { break 1; }
F48::run(203952207, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = __loadI32($l0 + 408);
$l51 = ($t36 + (__mul32((($l52 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t37 = __loadI32($l51);
$l42 = $t37;
$t38 = __loadI64($l51 + 8);
$l52 = $t38;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l52 === 0);
if ($t39) { break 2; }
$t40 = __loadI64($l0 + 392);
$t41 = __loadI32($l42);
$l51 = $t41;
$t42 = !__ltu64($l51, $t40);
if ($t42) { break 6; }
do {
$t43 = __loadI32($l0 + 384);
$l51 = ($t43 + (__mul32($l51, 144))) & 0xFFFFFFFF;
$t44 = __loadI328U($l51 + 136);
$t45 = $t44;
if ($t45) { break 1; }
$t46 = __loadI64($l51 + 8);
$t47 = ($t46 !== 1);
if ($t47) { break 1; }
$t48 = __loadI32($l51);
$t49 = F1662::run($t48);
$t50 = (($t49 & 1) === 0);
if ($t50) { break 1; }
F1663::run(($l5 + 9456) & 0xFFFFFFFF, $l51);
} while (false);
$l52 = __add64($l52, -1);
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t51 = __loadI32($l0 + 432);
$l42 = $t51;
$t52 = __loadI64($l0 + 440);
$l52 = $t52;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l52 === 0);
if ($t53) { break 2; }
$t54 = __loadI64($l0 + 392);
$t55 = __loadI32($l42);
$l51 = $t55;
$t56 = !__ltu64($l51, $t54);
if ($t56) { break 7; }
do {
$t57 = __loadI32($l0 + 384);
$l51 = ($t57 + (__mul32($l51, 144))) & 0xFFFFFFFF;
$t58 = __loadI328U($l51 + 136);
$t59 = $t58;
if ($t59) { break 1; }
$t60 = __loadI64($l51 + 8);
$t61 = ($t60 !== 1);
if ($t61) { break 1; }
$t62 = __loadI32($l51);
$l53 = $t62;
$t63 = __loadI64($l53 + 104);
$t64 = ($t63 !== 1);
if ($t64) { break 1; }
$t65 = __loadI32($l53 + 96);
$t66 = __loadI328U($t65);
$t67 = ($t66 !== 10);
if ($t67) { break 1; }
$t68 = __loadI64((($l53 + 32) & 0xFFFFFFFF));
$t69 = ($t68 !== 0);
if ($t69) { break 1; }
$t70 = __loadI64((($l53 + 56) & 0xFFFFFFFF));
$t71 = ($t70 !== 0);
if ($t71) { break 1; }
F1663::run(($l5 + 9456) & 0xFFFFFFFF, $l51);
} while (false);
$l52 = __add64($l52, -1);
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t72 = __loadI64($l5 + 9464);
$t73 = ($t72 !== 0);
if ($t73) { break 2; }
$t74 = __loadI32($l5 + 9456);
$t75 = __loadI64($l5 + 9472);
F1664::run($t74, 0, $t75);
} while (false);
$t76 = !__ltu64($l41, $l40);
if ($t76) { break 2; }
break 10;
} while (false);
__storeI64($l5 + 9448, 0);
__storeI64($l5 + 9440, 0);
__storeI64($l5 + 9432, 0);
F784::run($l5);
$t77 = __loadF64($l0 + 2824);
$l54 = $t77;
$t78 = __loadF64($l0 + 2816);
$l55 = $t78;
$t79 = __loadF64($l0 + 2808);
$l56 = $t79;
$t80 = __loadF64($l0 + 2800);
$l57 = $t80;
__copy($__bloodpdfEngineM, ($l5 + 3128) & 0xFFFFFFFF, $l5, 3128);
$l50 = 0;
$t81 = F1665::run(($l5 + 9480) & 0xFFFFFFFF, ($l5 + 3128) & 0xFFFFFFFF, ($l5 + 9456) & 0xFFFFFFFF, $l1, $l43, $l29, $l57, $l56, $l55, $l54, $l55, $l54, ($l5 + 9432) & 0xFFFFFFFF, 0, $l8);
$l42 = $t81;
F807::run(($l5 + 3128) & 0xFFFFFFFF);
$t82 = __loadI32($l5 + 9432);
$t83 = __loadI64($l5 + 9440);
$t84 = __loadI64($l5 + 9448);
F326::run($t82, $t83, $t84);
$t85 = __loadI32($l5 + 9456);
$t86 = __loadI64($l5 + 9464);
$t87 = __loadI64($l5 + 9472);
F1664::run($t85, $t86, $t87);
$t88 = __loadF64($l5 + 12288);
$l54 = $t88;
__storeF64($l0 + 2800, $l54);
$t89 = __loadF64($l5 + 12296);
$l55 = $t89;
$t90 = __loadI328U($l5 + 12530);
__storeF64($l0 + 2808, ($t90) ? ($l54 * $l55) : $l55);
$l45 = ($l42 & 1) ? $l43 : $l45;
$t91 = __ltu64($l41, $l40);
if ($t91) { break 8; }
} while (false);
$l41 = 0;
__storeI64($l5 + 9424, 0);
__storeI64($l5 + 9416, 0);
__storeI64($l5 + 9408, 0);
$l42 = 0;
$l52 = 0;
do {
$t92 = F381::run($l6, 1248216);
$l58 = $t92;
$t93 = (($l58 & 255) !== 1);
if ($t93) { break 1; }
$l41 = __shru64($l58, 32);
$t94 = __loadI64($l0 + 416);
$t95 = !__ltu64($l41, $t94);
if ($t95) { break 4; }
$t96 = __loadI32($l0 + 408);
$l42 = ($t96 + (__mul32((($l41 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t97 = __loadI32($l42);
$l59 = $t97;
$t98 = __loadI64($l42 + 8);
$l60 = $t98;
$l61 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l42 = ($l59 + (((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t99 = ($l60 === $l41);
if ($t99) { break 2; }
$t100 = __loadI64($l0 + 392);
$t101 = __loadI32($l42);
$l51 = $t101;
$t102 = !__ltu64($l51, $t100);
if ($t102) { break 8; }
$t103 = __loadI32($l0 + 384);
$l51 = ($t103 + (__mul32($l51, 144))) & 0xFFFFFFFF;
$t104 = __loadI64($l51 + 8);
$l58 = $t104;
$l52 = __add64($l58, -1);
$t105 = __ltu64($l58, $l52);
if ($t105) { break 9; }
do {
do {
$t106 = __loadI32($l51);
$l53 = $t106;
$l49 = ($l52 & 0xFFFFFFFF);
$t107 = F1662::run(($l53 + (($l49 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t108 = (($t107 & 1) === 0);
if ($t108) { break 1; }
$t109 = __ltu64(1, $l52);
if ($t109) { break 1; }
do {
$t110 = $l49;
if ($t110 === 0) { break 3; } elseif ($t110 === 1) { break 1; } else { break 3; }
} while (false);
$t111 = __loadI64($l53 + 16);
$l52 = $t111;
$t112 = __loadI64($l53 + 8);
$l49 = (int)(($l52 < -6917529027641081856));
$t113 = ((($l49) ? ((__shru64($l52, 56)) & 31) : $t112) !== 4);
if ($t113) { break 1; }
$t114 = __loadI32($l53);
$t115 = __loadI32((($l49) ? $l53 : $t114));
$t116 = ($t115 !== 1819112552);
if ($t116) { break 1; }
$t117 = F1662::run($l53);
$t118 = $t117 & 1;
if ($t118) { break 2; }
} while (false);
$l41 = __add64($l41, 1);
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l41 = __add64($l41, 1);
$t119 = __loadI328U($l51 + 136);
$l42 = $t119;
F1663::run(($l5 + 9408) & 0xFFFFFFFF, $l51);
$l61 = ($l42 ^ 1) | $l61;
continue 2;
} while (false);
break;
}
$t120 = $l61 & 1;
if ($t120) { break 7; }
$t121 = __loadI64($l5 + 9424);
$l41 = $t121;
$t122 = __loadI64($l5 + 9416);
$l52 = $t122;
$t123 = __loadI32($l5 + 9408);
$l42 = $t123;
} while (false);
F1664::run($l42, $l52, $l41);
$t124 = $l50 & 1;
if ($t124) { break 8; }
break 7;
} while (false);
F48::run(203952207, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(203952207, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, $l5, ($l5 + 9480) & 0xFFFFFFFF, 3128);
F135::run($l5);
__copy($__bloodpdfEngineM, ($l5 + 6280) & 0xFFFFFFFF, $l5, 3128);
__storeI64($l5 + 6256, 0);
__storeI64($l5 + 6264, 0);
__storeI64($l5 + 6272, 0);
$t125 = __loadF64($l0 + 2800);
$t126 = __loadF64($l0 + 2808);
$t127 = __loadF64($l0 + 2816);
$l54 = $t127;
$t128 = __loadF64($l0 + 2824);
$l55 = $t128;
$t129 = F1665::run(($l5 + 9480) & 0xFFFFFFFF, ($l5 + 6280) & 0xFFFFFFFF, ($l5 + 9408) & 0xFFFFFFFF, $l1, $l43, $l29, $t125, $t126, $l54, $l55, $l54, $l55, ($l5 + 6256) & 0xFFFFFFFF, 0, $l8);
$l42 = $t129;
$t130 = __loadI32($l5 + 6256);
$t131 = __loadI64($l5 + 6264);
$t132 = __loadI64($l5 + 6272);
F326::run($t130, $t131, $t132);
F807::run(($l5 + 6280) & 0xFFFFFFFF);
$t133 = __loadI32($l5 + 9408);
$t134 = __loadI64($l5 + 9416);
$t135 = __loadI64($l5 + 9424);
F1664::run($t133, $t134, $t135);
$l45 = ($l42 & 1) ? $l43 : $l45;
} while (false);
__copy($__bloodpdfEngineM, $l5, ($l5 + 9480) & 0xFFFFFFFF, 3128);
$t136 = F139::run($l3, $l5);
$l51 = $t136;
do {
$t137 = __loadI64($l0 + 2304);
$l41 = $t137;
$t138 = !__ltu64($l44, $l41);
if ($t138) { break 1; }
$t139 = __loadI32($l0 + 2296);
$l42 = $t139;
do {
$t140 = __loadI64($l0 + 2312);
$t141 = ($t140 !== 0);
if ($t141) { break 1; }
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l41);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l42);
F530::run($l5, $l41, $l41, 407904415);
$t142 = __loadI32($l5);
$l42 = $t142;
$t143 = __loadI64($l5 + 8);
$l41 = $t143;
$t144 = __loadI64($l5 + 16);
__storeI64($l0 + 2312, $t144);
__storeI64($l0 + 2304, $l41);
__storeI32($l0 + 2300, 0);
__storeI32($l0 + 2296, $l42);
} while (false);
__storeI32((($l42 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l51);
break 3;
} while (false);
F48::run(203952207, 402);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F807::run(($l5 + 9480) & 0xFFFFFFFF);
} while (false);
$t145 = ($l46 > 127);
if ($t145) { continue 6; }
do {
$t146 = __loadI64($l0 + 2784);
$t147 = ($t146 === 0);
if ($t147) { break 1; }
__storeI64($l0 + 2784, 0);
} while (false);
$l42 = ($l48 + 4) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t148 = __loadI32($l42);
$l42 = $t148;
$t149 = ($l42 === 4294967295);
if ($t149) { break 2; }
$t150 = F74::run($l7, 4, 407904415);
__storeI32($t150, $l42);
$t151 = !__ltu64($l42, $l40);
if ($t151) { break 3; }
$l42 = ((($l47 + (__mul32($l42, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l53 = ($l46 + 1) & 0xFFFFFFFF;
$t152 = __loadI64($l0 + 2784);
$l41 = $t152;
$l51 = ((((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t153 = ($l41 === 0);
if ($t153) { continue 8; }
$t154 = __loadI32($l7);
$t155 = __loadI32((($t154 + $l51) & 0xFFFFFFFF));
$l47 = $t155;
$t156 = F74::run($l4, 16, 407904415);
$l42 = $t156;
__storeI32($l42 + 12, $l45);
__storeI32($l42 + 8, $l53);
__storeI32($l42 + 4, $l43);
__storeI32($l42, $l47);
$l51 = ($l51 + 4294967292) & 0xFFFFFFFF;
$l41 = __add64($l41, -1);
continue 1;
}
} while (false);
F48::run(203952207, 440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l41 = __add64($l41, 1);
$l50 = 1;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 12608) & 0xFFFFFFFF;
return;
} while (false);
$t157 = __loadF64($l0 + 2816);
$t158 = __loadF64($l0 + 2824);
$t159 = F1666::run($l1, $l2, $l0, $l43, $l42, $l45, 1298624, 0, $l38, $l37, $t157, $t158, $l3, $l39, $l36, $l35, $l34, $l33, $l32, $l31, $l30, $l29, $l28, $l27, $l26, $l25, $l24, $l23, $l22, $l21, $l20, $l19, $l18, $l17, $l16, $l15, $l14, $l13, $l12, $l11, $l10, $l9, $l8);
$l42 = $t159;
F325::run(0, 0, 0);
$t160 = ($l46 > 127);
if ($t160) { continue 2; }
$l45 = ($l42 & 1) ? $l43 : $l45;
$t161 = __loadI32((($l48 + 4) & 0xFFFFFFFF));
$l42 = $t161;
$t162 = ($l42 === 4294967295);
if ($t162) { continue 2; }
do {
$t163 = __loadI64($l0 + 2304);
$t164 = !__ltu64($l44, $t163);
if ($t164) { break 1; }
$t165 = __loadI32($l0 + 2296);
$t166 = __loadI32((($t165 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l49 = $t166;
do {
$t167 = __loadI64($l0 + 2784);
$t168 = ($t167 === 0);
if ($t168) { break 1; }
__storeI64($l0 + 2784, 0);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t169 = ($l42 === 4294967295);
if ($t169) { break 1; }
$l41 = $l42;
$t170 = !__ltu64($l41, $l40);
if ($t170) { break 2; }
do {
$l51 = ($l47 + (__mul32($l42, 28))) & 0xFFFFFFFF;
$t171 = __loadI328U((($l51 + 26) & 0xFFFFFFFF));
$t172 = ($t171 !== 1);
if ($t172) { break 1; }
$t173 = F74::run($l7, 4, 407904415);
__storeI32($t173, $l42);
break 5;
} while (false);
$t174 = __loadI64($l0 + 2304);
$l52 = $t174;
$t175 = __ltu64($l41, $l52);
if ($t175) { break 3; }
F48::run(203952207, 644);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l53 = ($l46 + 1) & 0xFFFFFFFF;
$t176 = __loadI64($l0 + 2784);
$l41 = $t176;
$l51 = ((((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t177 = ($l41 === 0);
if ($t177) { continue 8; }
$t178 = __loadI32($l7);
$t179 = __loadI32((($t178 + $l51) & 0xFFFFFFFF));
$l47 = $t179;
$t180 = F74::run($l4, 16, 407904415);
$l42 = $t180;
__storeI32($l42 + 12, $l45);
__storeI32($l42 + 8, $l53);
__storeI32($l42 + 4, $l43);
__storeI32($l42, $l47);
$l51 = ($l51 + 4294967292) & 0xFFFFFFFF;
$l41 = __add64($l41, -1);
continue 1;
}
} while (false);
F48::run(203952207, 638);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t181 = __loadI32($l0 + 2296);
$l53 = $t181;
do {
$t182 = __loadI64($l0 + 2312);
$t183 = ($t182 !== 0);
if ($t183) { break 1; }
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l52);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l53);
F530::run($l5, $l52, $l52, 407904415);
$t184 = __loadI32($l5);
$l53 = $t184;
$t185 = __loadI64($l5 + 8);
$l41 = $t185;
$t186 = __loadI64($l5 + 16);
__storeI64($l0 + 2312, $t186);
__storeI64($l0 + 2304, $l41);
__storeI32($l0 + 2300, 0);
__storeI32($l0 + 2296, $l53);
} while (false);
__storeI32((($l53 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l49);
} while (false);
$t187 = __loadI32((($l51 + 8) & 0xFFFFFFFF));
$l42 = $t187;
continue 1;
}
} while (false);
F48::run(203952207, 611);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t188 = __loadI64($l0 + 2304);
$l41 = $t188;
$t189 = !__ltu64($l42, $l41);
if ($t189) { break 1; }
$t190 = !__ltu64($l44, $l41);
if ($t190) { break 3; }
$t191 = __loadI32($l0 + 2296);
$l51 = $t191;
$t192 = __loadI32((($l51 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l42 = $t192;
do {
$t193 = __loadI64($l0 + 2312);
$t194 = ($t193 !== 0);
if ($t194) { break 1; }
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l41);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l51);
F530::run($l5, $l41, $l41, 407904415);
$t195 = __loadI32($l5);
$l51 = $t195;
$t196 = __loadI64($l5 + 8);
$l41 = $t196;
$t197 = __loadI64($l5 + 16);
__storeI64($l0 + 2312, $t197);
__storeI64($l0 + 2304, $l41);
__storeI32($l0 + 2300, 0);
__storeI32($l0 + 2296, $l51);
} while (false);
__storeI32((($l51 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
continue 2;
} while (false);
break;
}
F48::run(203952207, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 489);
throw new \RuntimeException('wasm trap: unreachable');
}
}
