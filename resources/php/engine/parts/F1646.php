<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1646 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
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
$l58 = 0.0;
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
$l70 = 0.0;
$l71 = 0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 3872) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
__fill($__bloodpdfEngineM, ($l17 + 952) & 0xFFFFFFFF, 0, 208);
__fill($__bloodpdfEngineM, ($l17 + 601) & 0xFFFFFFFF, 0, 111);
__fill($__bloodpdfEngineM, ($l17 + 490) & 0xFFFFFFFF, 0, 111);
do {
do {
$t0 = __loadI64($l1 + 8);
$l18 = $t0;
$t1 = (((int)(($l18 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l1);
$t3 = __loadI64($l1 + 8);
$t4 = __loadI64($l1 + 16);
F154::run($t2, $t3, $t4);
$l19 = 0.0;
break 2;
} while (false);
$t5 = __loadI32($l0 + 256);
$l20 = $t5;
$t6 = __loadI64($l0 + 264);
$l21 = $t6;
$l22 = (($l21 === 0)) ? 1298368 : $l20;
$l23 = ($l0 + 2000) & 0xFFFFFFFF;
$t7 = __loadI64($l0 + 2136);
$l24 = $t7;
$t8 = __loadI32($l0 + 2128);
$l25 = $t8;
$t9 = __loadI32($l1);
$l26 = $t9;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l19 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t10 = ($l27 === $l18);
if ($t10) { break 1; }
$l31 = ($l26 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t11 = __loadF64($l31 + 24);
$l32 = $t11;
$l33 = ($l31 + 88) & 0xFFFFFFFF;
$t12 = __loadI32($l33);
F111::run(($l17 + 1480) & 0xFFFFFFFF, $t12, $l23);
$t13 = __loadI32($l31 + 84);
$l34 = $t13;
$t14 = !__ltu64($l34, $l21);
if ($t14) { break 5; }
$l35 = __add64($l27, 1);
do {
$l34 = ($l20 + (__mul32($l34, 3128))) & 0xFFFFFFFF;
$t15 = __loadI328U((($l34 + 3087) & 0xFFFFFFFF));
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = __loadF64($l17 + 1480);
$t18 = F152::run(0.0, $t17);
$l36 = $t18;
$t19 = __loadF64($l17 + 1496);
$t20 = F152::run(0.0, $t19);
$l32 = ($l32 + $l36) + $t20;
$l30 = $l30 + $l32;
$t21 = F1647::run($l31, $l20, $l21);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 5; }
$t23 = F1648::run($l31, $l34, $l25, $l24);
$t24 = F152::run($l29, $l36 + $t23);
$l29 = $t24;
$t25 = __loadI64($l31 + 40);
$l27 = $t25;
$l34 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l27 === 0);
if ($t26) { break 9; }
$l27 = __add64($l27, -1);
$t27 = __loadI32($l31 + 32);
$t28 = __loadF64((($t27 + $l34) & 0xFFFFFFFF));
$t29 = F152::run($l29, $t28);
$l29 = $t29;
$l34 = ($l34 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t30 = F1649::run($l31, $l20, $l21);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
$t32 = __loadI32($l33);
$l34 = $t32;
$t33 = !__ltu64($l34, $l24);
if ($t33) { break 5; }
$t34 = __loadI64($l31 + 40);
$l37 = $t34;
$t35 = ($l37 === 0);
if ($t35) { break 4; }
$l34 = ($l25 + (__mul32($l34, 96))) & 0xFFFFFFFF;
$t36 = __loadF64($l34 + 64);
$t37 = __loadF64($l34 + 32);
$t38 = __loadI32($l31 + 32);
$l34 = ($t38 + 24) & 0xFFFFFFFF;
$t39 = __loadF64($l34);
$t40 = F152::run($l29, ($t36 + $t37) + $t39);
$l29 = $t40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l37 === 0);
if ($t41) { break 3; }
$l37 = __add64($l37, -1);
$t42 = __loadF64($l34);
$t43 = F152::run($l29, $t42);
$l29 = $t43;
$l34 = ($l34 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t44 = F152::run($l29, $l32);
$l29 = $t44;
} while (false);
$t45 = __loadF64($l17 + 1480);
$l36 = $t45;
do {
do {
$t46 = ($l27 !== 0);
if ($t46) { break 1; }
$t47 = F152::run(0.0, $l36);
$l36 = $t47;
break 2;
} while (false);
$t48 = F416::run($l28, $l36);
$l36 = $t48;
} while (false);
$l19 = $l32 + ($l19 + $l36);
$t49 = __loadF64($l17 + 1496);
$l28 = $t49;
break 7;
} while (false);
$t50 = F152::run($l19, $l30);
$l30 = $t50;
do {
$t51 = !__ltu64($l2, $l21);
if ($t51) { break 1; }
$l38 = ($l20 + (__mul32($l2, 3128))) & 0xFFFFFFFF;
$t52 = __loadI328U($l38 + 3104);
$l39 = $t52;
do {
do {
do {
$t53 = $l14 & 1;
if ($t53) { break 1; }
F511::run(($l17 + 48) & 0xFFFFFFFF, ($l38 + 1472) & 0xFFFFFFFF, $l7);
$t54 = __loadI64($l17 + 48);
$t55 = ($t54 === 1);
if ($t55) { break 2; }
} while (false);
$l40 = ($l38 + 3096) & 0xFFFFFFFF;
$l41 = 0;
$l7 = 0.0;
break 2;
} while (false);
$l40 = ($l38 + 3096) & 0xFFFFFFFF;
$l41 = 1;
$t56 = __loadI328U((($l38 + 3037) & 0xFFFFFFFF));
$t57 = __loadI64($l17 + 56);
$t58 = F1141::run($t56, \unpack('e', \pack('q', $t57))[1], $l3, $l4, $l5, $l6);
$l7 = $t58;
$l42 = $l7;
$l32 = $l7;
$t59 = __loadI328U($l38 + 3096);
$t60 = $t59;
if ($t60) { break 7; }
} while (false);
$l42 = $l7;
$t61 = F152::run($l29, (__fdiv($l30, (__u64tof($l10)))) + (0.01));
$l7 = $t61;
$t62 = __loadI32($l0 + 3080);
$t63 = __loadI64($l0 + 3088);
$l43 = $t63;
$l44 = (($l43 === 0)) ? 1298368 : $t62;
$l34 = ($l26 + 40) & 0xFFFFFFFF;
$l35 = $l18;
$l27 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t64 = ($l35 === 0);
if ($t64) { break 1; }
$t65 = __loadI64($l34);
$l37 = $t65;
$l37 = __add64($l27, ((__ltu64(1, $l37)) ? $l37 : 1));
$t66 = !__ltu64($l37, $l27);
if ($t66) { break 2; }
F45::run(236085858, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l35 = __add64($l27, 2);
$t67 = __ltu64($l35, $l27);
if ($t67) { break 1; }
$l45 = (__ltu64($l35, 512)) ? $l35 : 512;
$l46 = ($l26 + 84) & 0xFFFFFFFF;
$l2 = ($l21 & 0xFFFFFFFF);
$l47 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l47 === $l45);
if ($t68) { break 9; }
$l19 = $l7 + (0.5);
$l48 = 1;
$l47 = __add64($l47, 1);
$l33 = 0;
$l29 = 0.0;
$l30 = -1.0;
$l27 = 0;
$l14 = 0;
$l32 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = ($l46 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = $l31;
$t69 = ($l18 === $l27);
if ($t69) { break 2; }
$t70 = __loadI32($l34);
$l20 = $t70;
$t71 = ($l20 >= $l2);
if ($t71) { break 3; }
$l31 = ($l34 + 104) & 0xFFFFFFFF;
$l27 = __add64($l27, 1);
$t72 = __loadI328U((((($l22 + (__mul32($l20, 3128))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$t73 = $t72;
if ($t73) { continue 1; }
break;
}
$l31 = ($l34 + 4294967212) & 0xFFFFFFFF;
$t74 = __loadF64($l31 + 24);
$l36 = $t74;
$l34 = ($l31 + 88) & 0xFFFFFFFF;
$t75 = __loadI32($l34);
F111::run(($l17 + 1512) & 0xFFFFFFFF, $t75, $l23);
$t76 = F589::run($l31, $l22, $l21, 0);
$l49 = $t76;
do {
do {
$t77 = (($l33 & 1) === 0);
if ($t77) { break 1; }
do {
do {
$t78 = F588::run($l31, $l22, $l21, 0);
$t79 = (($t78 & 255) === 7);
if ($t79) { break 1; }
$t80 = (($l14 & 255) !== 7);
if ($t80) { break 2; }
} while (false);
$l48 = __add64($l48, 1);
$t81 = ($l48 === 0);
if ($t81) { break 6; }
$l29 = 0.0;
break 3;
} while (false);
$l33 = 1;
$t82 = __loadF64($l17 + 1512);
$t83 = F416::run($l32, $t82);
$l32 = $t83;
break 7;
} while (false);
$t84 = ($l48 !== 1);
if ($t84) { break 5; }
$l48 = 1;
} while (false);
$l33 = 0;
$t85 = __loadF64($l17 + 1512);
$t86 = F152::run(0.0, $t85);
$l32 = $t86;
break 5;
} while (false);
$t87 = !__ltu64($l10, $l48);
if ($t87) { break 14; }
$t88 = ($l30 <= (0.0));
if ($t88) { break 14; }
$l7 = $l7 + $l30;
continue 6;
} while (false);
F48::run(1407021002, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = 0.0;
$l33 = 0;
} while (false);
$l32 = $l29 + $l32;
$l29 = $l36 + $l32;
do {
do {
do {
$t89 = F1649::run($l31, $l22, $l21);
$t90 = (($t89 & 1) === 0);
if ($t90) { break 1; }
$t91 = (((int)(($l29 > $l19))) === 0);
if ($t91) { break 1; }
$t92 = __loadI32($l34);
$l34 = $t92;
$t93 = !__ltu64($l34, $l24);
if ($t93) { break 3; }
$l34 = ($l25 + (__mul32($l34, 96))) & 0xFFFFFFFF;
$t94 = __loadF64($l34 + 48);
$t95 = __loadF64($l34 + 80);
$l6 = $t94 + $t95;
$t96 = __loadF64($l34 + 32);
$t97 = __loadF64($l34 + 64);
$l29 = $t96 + $t97;
do {
$t98 = __loadI328U($l31 + 102);
$t99 = ($t98 !== 6);
if ($t99) { break 1; }
$t100 = __loadI64($l31 + 40);
$l50 = $t100;
$l28 = 0.0;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = ((__mul32((($l35 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t101 = ($l50 === $l35);
if ($t101) { break 2; }
$l35 = __add64($l35, 1);
$t102 = __loadI32($l31 + 32);
$l14 = $t102;
$l20 = ($l14 + $l34) & 0xFFFFFFFF;
$l51 = ($l34 + 104) & 0xFFFFFFFF;
$l34 = $l51;
$t103 = __loadI328U($l20);
$t104 = ($t103 !== 7);
if ($t104) { continue 1; }
break;
}
$t105 = __loadF64((((($l14 + $l51) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF) + 24);
$l28 = $l28 + $t105;
continue 2;
} while (false);
break;
}
$l29 = ($l32 + $l29) + $l28;
$l37 = 0;
$l52 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = ((__mul32((($l52 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = ($l50 === $l52);
if ($t106) { break 3; }
$t107 = __loadI32($l31 + 32);
$l20 = $t107;
$l14 = ($l20 + $l34) & 0xFFFFFFFF;
$l52 = __add64($l52, 1);
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l20 = ((($l20 + $l34) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF;
do {
$t108 = __loadI328U($l14);
$t109 = ($t108 + 4294967288) & 0xFFFFFFFF;
if ($t109 === 0) { break 1; } elseif ($t109 === 1) { continue 2; } elseif ($t109 === 2) { break 3; } else { continue 2; }
} while (false);
break;
}
$t110 = __loadI64($l20 + 40);
$l53 = $t110;
$l54 = __add64($l53, $l37);
$l35 = 0;
$l34 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = __add64($l37, $l35);
do {
$t111 = ($l53 !== $l35);
if ($t111) { break 1; }
$l37 = $l54;
continue 5;
} while (false);
$t112 = __loadI32($l20 + 32);
$t113 = __loadF64((($t112 + $l34) & 0xFFFFFFFF));
$l32 = $t113;
do {
$t114 = ((($l33 | ((int)(($l55 !== 0)))) & 1) === 0);
if ($t114) { break 1; }
$l36 = $l29 + $l32;
$t115 = (((int)(($l36 > $l19))) === 0);
if ($t115) { break 1; }
$l48 = __add64($l48, 1);
$t116 = ($l48 === 0);
if ($t116) { break 12; }
$l29 = $l36 - $l7;
$l30 = (($l30 < (0.0))) ? $l29 : ((($l29 < $l30)) ? $l29 : $l30);
$l29 = $l28;
} while (false);
$t117 = (($l35 ^ $l37) === -1);
if ($t117) { break 12; }
$l35 = __add64($l35, 1);
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l29 = $l32 + $l29;
$l33 = 1;
continue 1;
}
} while (false);
$t118 = __loadF64($l20 + 24);
$l32 = $t118;
do {
$t119 = ((($l33 | ((int)(($l37 !== 0)))) & 1) === 0);
if ($t119) { break 1; }
$l36 = $l29 + $l32;
$t120 = (((int)(($l36 > $l19))) === 0);
if ($t120) { break 1; }
$l48 = __add64($l48, 1);
$t121 = ($l48 === 0);
if ($t121) { break 12; }
$l29 = $l36 - $l7;
$l30 = (($l30 < (0.0))) ? $l29 : ((($l29 < $l30)) ? $l29 : $l30);
$l29 = $l28;
} while (false);
$l37 = __add64($l37, 1);
$t122 = ($l37 === 0);
if ($t122) { break 12; }
$l29 = $l32 + $l29;
$l33 = 1;
continue 2;
} while (false);
break;
}
$l29 = $l6 + $l29;
break 3;
} while (false);
F413::run(($l17 + 3544) & 0xFFFFFFFF, $l31, $l23, $l44, $l43);
$l29 = $l32 + $l29;
$t123 = __loadF64($l17 + 3552);
$l32 = $t123;
$l37 = 0;
$l34 = 24;
$t124 = __loadI64($l31 + 40);
$l52 = $t124;
$l35 = $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t125 = ($l35 === 0);
if ($t125) { break 3; }
$l55 = __add64($l37, 1);
$l28 = (($l55 === $l52)) ? $l6 : (0.0);
$t126 = __loadI32($l31 + 32);
$l20 = ($t126 + $l34) & 0xFFFFFFFF;
$t127 = __loadF64((($l20 + 4294967280) & 0xFFFFFFFF));
$l36 = $t127;
$t128 = F152::run(0.0, $l36 - $l32);
$t129 = __loadF64($l20);
$l32 = $t129;
$l29 = $l29 + ($l28 + ($t128 + $l32));
do {
$t130 = ((int)(($l37 === 0))) & ($l33 ^ 1);
if ($t130) { break 1; }
$t131 = (((int)(($l29 > $l19))) === 0);
if ($t131) { break 1; }
$l48 = __add64($l48, 1);
$t132 = ($l48 === 0);
if ($t132) { break 12; }
$l29 = $l29 - $l7;
$l30 = (($l30 < (0.0))) ? $l29 : ((($l29 < $l30)) ? $l29 : $l30);
$l29 = $l28 + $l32;
} while (false);
$l35 = __add64($l35, -1);
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l32 = $l32 + $l36;
$l33 = 1;
$l37 = $l55;
continue 1;
}
} while (false);
$l34 = $l33 & ((int)(($l29 > $l19)));
$l33 = 1;
$t133 = ($l34 !== 1);
if ($t133) { break 1; }
$l48 = __add64($l48, 1);
$t134 = ($l48 === 0);
if ($t134) { break 10; }
$l29 = $l29 - $l7;
$l30 = (($l30 < (0.0))) ? $l29 : ((($l29 < $l30)) ? $l29 : $l30);
$l29 = $l36;
} while (false);
$l14 = $l49 & 255;
$t135 = __loadF64($l17 + 1528);
$l32 = $t135;
continue 2;
} while (false);
break;
}
break;
}
F48::run(1407021002, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1407021002, 485);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(236085858, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t136 = $l41;
if ($t136) { break 1; }
$l32 = $l7;
break 9;
} while (false);
$t137 = F157::run($l7, $l42);
$l32 = $t137;
$l7 = $l42;
break 8;
} while (false);
$l35 = __add64($l35, -1);
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l27 = $l37;
continue 1;
}
} while (false);
F48::run(1515031057, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1515031057, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1515031057, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t138 = F152::run($l29, $l32);
$l29 = $t138;
break 3;
} while (false);
F48::run(1515031057, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = ($l26 + 102) & 0xFFFFFFFF;
$l27 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = __add64($l27, 1);
$t139 = ($l18 === $l27);
if ($t139) { break 2; }
$t140 = __loadI328U($l34);
$l31 = $t140;
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$t141 = ($l31 === 3);
if ($t141) { continue 1; }
break;
}
} while (false);
do {
do {
do {
do {
$t142 = ($l18 !== $l27);
if ($t142) { break 1; }
$t143 = ($l41 === 0);
if ($t143) { break 1; }
$t144 = __loadI32($l38 + 3000);
$l31 = $t144;
$t145 = __loadI32($l38 + 2996);
$l34 = $t145;
$t146 = __loadI328U($l40);
$l20 = $t146;
$l52 = 0;
__storeI64($l17 + 1472, 0);
__storeI64($l17 + 1464, 0);
__storeI64($l17 + 1456, 0);
do {
$t147 = $l20 & (((int)(($l34 > 1))) | ((int)(($l31 > 1))));
if ($t147) { break 1; }
$t148 = ($l34 > 2);
if ($t148) { break 1; }
$t149 = ($l31 <= 2);
if ($t149) { break 3; }
} while (false);
$l53 = ((($l31 > 1)) ? $l31 : 1);
$l48 = ((($l34 > 1)) ? $l34 : 1);
$l33 = ($l26 + 24) & 0xFFFFFFFF;
$l32 = $l7 + (0.5);
$l55 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t150 = __ltu64($l55, $l18);
if ($t150) { break 1; }
$l32 = $l7;
break 4;
} while (false);
$l35 = __sub64($l18, $l55);
$l34 = ($l33 + (__mul32((($l55 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l37 = __add64($l52, 1);
$l20 = (int)(($l37 === 0));
$l27 = 0;
$l29 = 0.0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = (int)(($l35 === $l27));
$t151 = $l31;
if ($t151) { break 2; }
$t152 = __loadF64($l34);
$l29 = $l29 + $t152;
do {
$t153 = ($l27 === 0);
if ($t153) { break 1; }
$t154 = ($l29 <= $l32);
if ($t154) { break 1; }
$t155 = $l20;
if ($t155) { break 9; }
$t156 = !__ltu64($l37, $l10);
if ($t156) { break 1; }
$l50 = __sub64($l18, (__add64($l55, $l27)));
$l35 = $l27;
break 4;
} while (false);
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l27 = __add64($l27, 1);
continue 1;
}
} while (false);
$l50 = 0;
$t157 = $l20;
if ($t157) { break 5; }
} while (false);
do {
$t158 = !__ltu64($l48, $l35);
if ($t158) { break 1; }
$t159 = $l31;
if ($t159) { break 1; }
$t160 = !__ltu64($l50, $l53);
if ($t160) { break 1; }
$l27 = __sub64($l53, $l50);
$l50 = __sub64($l35, $l27);
$l50 = (__ltu64($l48, $l50)) ? $l50 : $l48;
$l35 = (__ltu64($l27, $l35)) ? ((__ltu64($l50, $l35)) ? $l50 : $l35) : $l48;
} while (false);
$l52 = (__ltu64($l37, $l10)) ? $l37 : $l52;
F753::run(($l17 + 1456) & 0xFFFFFFFF, $l35);
$l55 = __add64($l35, $l55);
continue 1;
}
} while (false);
__storeI64($l17 + 1472, 0);
__storeI64($l17 + 1464, 0);
__storeI64($l17 + 1456, 0);
} while (false);
__storeI328($l17 + 1320, 0);
__storeI64($l17 + 1440, 0);
__storeF64($l17 + 1448, $l9);
__storeI64($l17 + 1432, 0);
__storeI64($l17 + 1296, 0);
__storeI64($l17 + 1304, 0);
__storeI64($l17 + 1312, 0);
$l56 = ($l0 + 1752) & 0xFFFFFFFF;
$l57 = ($l0 + 3080) & 0xFFFFFFFF;
$l58 = $l32 + (0.5);
$l36 = $l11 + $l12;
$l6 = (__u64tof($l10)) + (-1.0);
$t161 = __loadI328U($l40);
$l59 = $t161;
$l33 = $l41 & $l59;
$l60 = ((($l17 + 1320) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l49 = ((($l17 + 1512) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l31 = ((($l17 + 1512) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l25 = ((($l17 + 3648) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l34 = ((($l17 + 3648) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l61 = ((($l17 + 601) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l62 = ((($l17 + 490) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l20 = ($l17 + 96) & 0xFFFFFFFF;
$l63 = ((($l17 + 379) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l64 = ((($l17 + 1512) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l65 = (($l17 + 1320) & 0xFFFFFFFF) | 1;
$l66 = ((($l17 + 952) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$t162 = __loadI64($l1 + 16);
$l24 = $t162;
$l67 = $l13 & 1;
$l22 = 0;
$l2 = 1;
$l51 = 0;
$l52 = 0;
$l21 = 0;
$l68 = 0;
$l5 = 0.0;
$l14 = 0;
$l29 = $l9;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t163 = $l22 & 1;
if ($t163) { break 1; }
$t164 = !__ltu64($l52, $l18);
if ($t164) { break 2; }
} while (false);
do {
do {
$t165 = ($l51 === 4096);
if ($t165) { break 1; }
__storeI328($l17 + 1320, 0);
$t166 = $l2 & 1;
if ($t166) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 168) & 0xFFFFFFFF, $l60, 104);
break 7;
} while (false);
do {
$t167 = (($l22 & 1) === 0);
if ($t167) { break 1; }
F573::run(($l17 + 1320) & 0xFFFFFFFF);
} while (false);
F154::run($l26, $l18, $l24);
$t168 = __loadI64($l17 + 1472);
$t169 = (((int)(($t168 === 0))) === 0);
if ($t169) { break 3; }
break 4;
} while (false);
$t170 = __ltu64($l52, $l18);
if ($t170) { break 4; }
F48::run(1515031057, 549);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F154::run($l26, $l18, $l24);
$t171 = __loadI64($l17 + 1472);
$t172 = ($t171 === 0);
if ($t172) { break 2; }
} while (false);
$t173 = __loadI6432U($l17 + 1456);
F85::run($t173);
} while (false);
$l34 = 64;
$l31 = (int)((($l39 & 255) !== 0));
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t174 = __loadI64($l17 + 1304);
$l35 = $t174;
$t175 = ($l35 === 0);
if ($t175) { break 3; }
do {
do {
do {
$t176 = $l33;
if ($t176) { break 1; }
$l27 = __add64($l27, 1);
$t177 = ($l27 === 0);
if ($t177) { break 3; }
$t178 = !__ltu64($l27, $l10);
if ($t178) { break 6; }
$t179 = $l34;
if ($t179) { break 2; }
break 6;
} while (false);
$t180 = ($l34 === 0);
if ($t180) { break 5; }
$l27 = __add64($l27, 1);
$t181 = ($l27 === 0);
if ($t181) { break 4; }
} while (false);
__storeF64($l17 + 1448, $l9);
F1650::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l27, $l10, $l11, $l12, $l8, $l9, $l32, $l31, $l33, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l34 = ($l34 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F45::run(1515031057, 1447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 1462);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t182 = __loadI32($l17 + 1296);
$t183 = __loadI64($l17 + 1312);
F154::run($t182, $l35, $t183);
do {
$t184 = (($l14 & ((int)(($l5 > (0.0))))) !== 1);
if ($t184) { break 1; }
$l29 = $l5 + ($l29 - $l9);
do {
$t185 = __loadI64($l17 + 1432);
$t186 = ($t185 === 0);
if ($t186) { break 1; }
$t187 = (((int)(($l32 > (0.0)))) === 0);
if ($t187) { break 1; }
$t188 = F157::run($l32, $l29);
$l29 = $t188;
} while (false);
$t189 = __loadF64($l17 + 1440);
$t190 = F152::run($t189, $l29);
__storeF64($l17 + 1440, $t190);
} while (false);
$t191 = __loadF64($l17 + 1440);
$l19 = $t191;
$l29 = $l19;
do {
$t192 = ($l41 === 0);
if ($t192) { break 1; }
$l29 = $l19;
$t193 = (($l59 & 1) === 0);
if ($t193) { break 1; }
$t194 = F152::run($l19, $l42);
$l29 = $t194;
} while (false);
$t195 = __loadI64($l17 + 1432);
$l35 = $t195;
$t196 = ($l35 === 0);
if ($t196) { break 8; }
$t197 = (((int)(($l29 > (0.0)))) === 0);
if ($t197) { break 8; }
$l32 = $l12 * (0.5);
$l30 = $l9 + $l29;
$l27 = 0;
$l31 = $l39 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t198 = ($l35 === $l27);
if ($t198) { break 9; }
$l29 = __u64tof($l27);
do {
do {
$t199 = ($l31 === 0);
if ($t199) { break 1; }
$l29 = ($l8 + ($l36 * ($l6 - $l29))) - $l32;
break 2;
} while (false);
$l29 = $l32 + ($l11 + ($l8 + ($l36 * $l29)));
} while (false);
$t200 = F74::run($l16, 24, 3030062115);
$l34 = $t200;
__storeF64($l34 + 16, $l30);
__storeF64($l34 + 8, $l9);
__storeF64($l34, $l29);
$l27 = __add64($l27, 1);
continue 1;
}
} while (false);
F634::run(($l17 + 1512) & 0xFFFFFFFF, 0, 0);
do {
$t201 = ($l24 !== 0);
if ($t201) { break 1; }
__storeI64($l17 + 3560, 0);
__storeI64($l17 + 3552, $l18);
__storeI32($l17 + 3548, 0);
__storeI32($l17 + 3544, $l26);
F477::run(($l17 + 3544) & 0xFFFFFFFF, $l18, $l18, 3030062115);
$t202 = __loadI64($l17 + 3560);
$l24 = $t202;
$t203 = __loadI64($l17 + 3552);
$l18 = $t203;
$t204 = __loadI32($l17 + 3544);
$l26 = $t204;
} while (false);
$l22 = ($l26 + (__mul32((($l52 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l17 + 168) & 0xFFFFFFFF, $l22, 104);
__copy($__bloodpdfEngineM, $l22, ($l17 + 1512) & 0xFFFFFFFF, 104);
$l52 = __add64($l52, 1);
} while (false);
__copy($__bloodpdfEngineM, ($l17 + 1192) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, 104);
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
$t205 = __loadI64($l0 + 264);
$l35 = $t205;
$t206 = __loadI32($l17 + 1276);
$l2 = $t206;
$t207 = !__ltu64($l2, $l35);
if ($t207) { break 1; }
$l51 = ($l51 + 1) & 0xFFFFFFFF;
do {
$t208 = __loadI32($l0 + 256);
$l22 = $t208;
$l2 = ($l22 + (__mul32($l2, 3128))) & 0xFFFFFFFF;
$t209 = __loadI328U($l2 + 3087);
$t210 = ($t209 === 0);
if ($t210) { break 1; }
$t211 = __loadF64($l17 + 1216);
$l19 = $t211;
$t212 = __loadI32($l17 + 1280);
F111::run(($l17 + 1160) & 0xFFFFFFFF, $t212, $l23);
do {
do {
$t213 = (($l14 & 1) === 0);
if ($t213) { break 1; }
$t214 = F152::run(0.0, $l5);
$t215 = __loadF64($l17 + 1160);
$l4 = $t215;
$t216 = F152::run(0.0, $l4);
$l30 = $t214 + $t216;
break 2;
} while (false);
$t217 = __loadF64($l17 + 1160);
$l4 = $t217;
$t218 = F152::run(0.0, $l4);
$l30 = $t218;
} while (false);
$l46 = $l14;
do {
$t219 = $l33;
if ($t219) { break 1; }
$l37 = __add64($l27, 1);
$t220 = ($l37 === 0);
if ($t220) { break 4; }
$l46 = ((int)(__ltu64($l37, $l10))) & $l14;
} while (false);
$l7 = $l19;
do {
$t221 = F1647::run(($l17 + 168) & 0xFFFFFFFF, $l22, $l35);
$l22 = $t221;
$t222 = (($l22 & 1) === 0);
if ($t222) { break 1; }
$t223 = __loadI32($l0 + 2128);
$t224 = __loadI64($l0 + 2136);
$t225 = F1648::run(($l17 + 168) & 0xFFFFFFFF, $l2, $t223, $t224);
$l7 = $t225;
} while (false);
do {
$l28 = ($l32 - ($l29 - $l9)) - $l30;
$t226 = (($l46 & ((int)(($l7 > ($l28 + (0.5)))))) !== 1);
if ($t226) { break 1; }
$t227 = __loadF64($l17 + 1440);
$t228 = __loadF64($l17 + 1448);
$t229 = F152::run($l29, $t228);
$t230 = F152::run($t227, $t229 - $l9);
__storeF64($l17 + 1440, $t230);
$l27 = __add64($l27, 1);
$t231 = ($l27 === 0);
if ($t231) { break 5; }
__storeF64($l17 + 1448, $l9);
$l68 = 0;
$l5 = 0.0;
$t232 = F152::run(0.0, $l4);
$l30 = $t232;
F1650::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l27, $l10, $l11, $l12, $l8, $l9, $l32, (int)((($l39 & 255) !== 0)), $l33, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l28 = $l32 - $l30;
$l21 = 0;
$l14 = 0;
$l29 = $l9;
} while (false);
do {
$t233 = $l33;
if ($t233) { break 1; }
$l35 = __add64($l27, 1);
$t234 = ($l35 === 0);
if ($t234) { break 6; }
$l22 = $l22 & ((int)(__ltu64($l35, $l10)));
} while (false);
$l4 = __u64tof($l27);
$l4 = ($l39 & 255) ? ($l6 - $l4) : $l4;
$l30 = $l30 + $l29;
do {
$t235 = (($l22 & 1) === 0);
if ($t235) { break 1; }
$t236 = (((int)(($l28 > (0.5)))) === 0);
if ($t236) { break 1; }
$l3 = $l28 + (0.5);
$t237 = (((int)(($l19 > $l3))) === 0);
if ($t237) { break 1; }
$t238 = (((int)(($l3 >= $l7))) === 0);
if ($t238) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, 104);
F1651::run(($l17 + 952) & 0xFFFFFFFF, $l0, ($l17 + 1512) & 0xFFFFFFFF, $l28);
__copy($__bloodpdfEngineM, ($l17 + 848) & 0xFFFFFFFF, ($l17 + 952) & 0xFFFFFFFF, 104);
$l22 = 0;
__fill($__bloodpdfEngineM, ($l17 + 952) & 0xFFFFFFFF, 0, 104);
__copy($__bloodpdfEngineM, ($l17 + 744) & 0xFFFFFFFF, $l66, 104);
__fill($__bloodpdfEngineM, $l66, 0, 104);
$t239 = __loadF64($l17 + 848);
$l19 = $t239;
$t240 = __loadF64($l17 + 856);
F113::run($l0, ($l17 + 848) & 0xFFFFFFFF, (($l8 + ($l36 * $l4)) + ($l19 - $l8)) - $l19, $l30 - $t240);
$t241 = __loadF64($l17 + 1448);
$t242 = __loadF64($l17 + 872);
$t243 = F152::run($t241, $l30 + $t242);
$l30 = $t243;
__storeF64($l17 + 1448, $l30);
$t244 = __loadF64($l17 + 1440);
$t245 = F152::run($t244, $l30 - $l9);
__storeF64($l17 + 1440, $t245);
$t246 = __loadI64($l17 + 1432);
$l35 = $t246;
__storeI64($l17 + 1432, (__ltu64($l35, $l27)) ? $l27 : $l35);
F114::run($l15, ($l17 + 848) & 0xFFFFFFFF);
F114::run(($l17 + 1296) & 0xFFFFFFFF, ($l17 + 744) & 0xFFFFFFFF);
$l2 = 1;
continue 29;
} while (false);
$t247 = __loadF64($l17 + 1192);
$l28 = $t247;
$t248 = __loadF64($l17 + 1200);
F113::run($l0, ($l17 + 1192) & 0xFFFFFFFF, (($l8 + ($l36 * $l4)) + ($l28 - $l8)) - $l28, $l30 - $t248);
$t249 = __loadF64($l17 + 1448);
$t250 = __loadF64($l17 + 1176);
$t251 = F152::run(0.0, $t250);
$t252 = F152::run($t249, ($l19 + $l30) + $t251);
$l30 = $t252;
__storeF64($l17 + 1448, $l30);
$t253 = __loadF64($l17 + 1440);
$t254 = F152::run($t253, $l30 - $l9);
__storeF64($l17 + 1440, $t254);
$t255 = __loadI64($l17 + 1432);
$l35 = $t255;
__storeI64($l17 + 1432, (__ltu64($l35, $l27)) ? $l27 : $l35);
F114::run($l15, ($l17 + 1192) & 0xFFFFFFFF);
$l22 = 0;
$l2 = 1;
continue 28;
} while (false);
do {
$t256 = __loadI328U($l2 + 3088);
$t257 = ($t256 === 0);
if ($t257) { break 1; }
$t258 = __loadF64($l17 + 1448);
$l30 = $t258;
$t259 = (((int)(($l30 > $l29))) === 0);
if ($t259) { break 1; }
$l29 = $l30;
} while (false);
$t260 = F588::run(($l17 + 168) & 0xFFFFFFFF, $l22, $l35, 0);
$l2 = $t260;
$t261 = F589::run(($l17 + 168) & 0xFFFFFFFF, $l22, $l35, 0);
$l22 = $t261;
$t262 = __loadF64($l17 + 1216);
$l30 = $t262;
$t263 = __loadI32($l17 + 1280);
F111::run(($l17 + 712) & 0xFFFFFFFF, $t263, $l23);
$l69 = $l22 & 255;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t264 = $l14 & 1;
if ($t264) { break 1; }
$l14 = 0;
$l7 = 0.0;
$t265 = ($l67 === 0);
if ($t265) { break 2; }
$t266 = ($l27 !== 0);
if ($t266) { break 2; }
$l27 = 0;
$t267 = __loadF64($l17 + 712);
$t268 = F152::run(0.0, $t267);
$l7 = $t268;
break 2;
} while (false);
$t269 = __loadF64($l17 + 712);
$l19 = $t269;
$t270 = F416::run($l5, $l19);
$l7 = $t270;
do {
$t271 = $l33;
if ($t271) { break 1; }
$l35 = __add64($l27, 1);
$t272 = ($l35 === 0);
if ($t272) { break 14; }
$t273 = __ltu64($l35, $l10);
if ($t273) { break 1; }
$l22 = (int)(($l35 === 0));
$l70 = $l29 - $l9;
$l28 = ($l32 - $l70) - $l7;
$l14 = 1;
break 3;
} while (false);
do {
$t274 = (($l2 & 255) === 7);
if ($t274) { break 1; }
$l14 = 1;
$t275 = (($l68 & 255) !== 7);
if ($t275) { break 2; }
} while (false);
$t276 = __loadF64($l17 + 1440);
$t277 = F152::run(0.0, $l5);
$t278 = F152::run($t276, ($l29 - $l9) + $t277);
__storeF64($l17 + 1440, $t278);
$l27 = __add64($l27, 1);
$t279 = ($l27 === 0);
if ($t279) { break 14; }
__storeF64($l17 + 1448, $l9);
$l68 = 0;
$l5 = 0.0;
$t280 = F152::run(0.0, $l19);
$l7 = $t280;
F1650::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l27, $l10, $l11, $l12, $l8, $l9, $l32, (int)((($l39 & 255) !== 0)), $l33, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l21 = 0;
$l14 = 0;
$l29 = $l9;
} while (false);
$l70 = $l29 - $l9;
$l28 = ($l32 - $l70) - $l7;
$t281 = $l33;
if ($t281) { break 2; }
$l35 = __add64($l27, 1);
$l22 = (int)(($l35 === 0));
} while (false);
$t282 = $l22 & 1;
if ($t282) { break 13; }
do {
$t283 = !__ltu64($l35, $l10);
if ($t283) { break 1; }
$t284 = ($l30 > ($l28 + (0.5)));
if ($t284) { break 3; }
} while (false);
$t285 = __loadI64($l17 + 1464);
$l35 = $t285;
$t286 = ($l35 === 0);
if ($t286) { break 3; }
break 26;
} while (false);
$t287 = (((int)(($l30 > ($l28 + (0.5))))) === 0);
if ($t287) { break 3; }
} while (false);
do {
$t288 = __loadI32($l0 + 256);
$l71 = $t288;
$t289 = __loadI64($l0 + 264);
$l47 = $t289;
$t290 = F1649::run(($l17 + 168) & 0xFFFFFFFF, (($l47 === 0)) ? 1298368 : $l71, $l47);
$t291 = (($t290 & 1) === 0);
if ($t291) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, 104);
do {
$t292 = __loadI328U($l17 + 166);
$t293 = ($t292 !== 6);
if ($t293) { break 1; }
$t294 = __loadI32($l17 + 148);
$l72 = $t294;
$t295 = !__ltu64($l72, $l47);
if ($t295) { break 14; }
$l73 = 0.0;
$l19 = 0.0;
do {
$l22 = ($l71 + (__mul32($l72, 3128))) & 0xFFFFFFFF;
$t296 = __loadI328U((($l22 + 3079) & 0xFFFFFFFF));
$l74 = $t296;
$t297 = $l74;
if ($t297) { break 1; }
$t298 = __loadF64((($l22 + 2912) & 0xFFFFFFFF));
$l19 = $t298;
} while (false);
$t299 = __loadI32($l17 + 96);
$l75 = $t299;
$l35 = 0;
__storeI64($l20, 0);
$t300 = __loadI64($l17 + 104);
$l48 = $t300;
__storeI64($l20 + 8, 0);
$t301 = __loadI64($l17 + 112);
$l50 = $t301;
__storeI64($l20 + 16, 0);
__storeI64($l17 + 3848, 0);
__storeI64($l17 + 3856, 0);
__storeI64($l17 + 3864, 0);
__storeI64($l17 + 3824, 0);
__storeI64($l17 + 3832, 0);
__storeI64($l17 + 3840, 0);
__storeI64($l17 + 3800, 0);
__storeI64($l17 + 3808, 0);
__storeI64($l17 + 3816, 0);
__storeI64($l17 + 3792, 0);
__storeI64($l17 + 3784, 0);
__storeI64($l17 + 3776, 0);
__storeI64($l17 + 3768, 0);
__storeI64($l17 + 3760, 0);
__storeI64($l17 + 3752, 0);
$l76 = 4294967295;
$l3 = 0.0;
$t302 = __loadI32($l17 + 152);
$l77 = $t302;
$l78 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = ($l75 + (__mul32((($l35 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t303 = ($l48 === $l35);
if ($t303) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3648) & 0xFFFFFFFF, $l22, 104);
do {
$t304 = ($l50 !== 0);
if ($t304) { break 1; }
F332::run(($l17 + 3648) & 0xFFFFFFFF);
} while (false);
$l53 = __add64($l35, 1);
$t305 = __loadI328U($l17 + 3751);
$l38 = $t305;
$t306 = __loadI32($l17 + 3740);
$l1 = $t306;
$t307 = __loadI32($l17 + 3736);
$l44 = $t307;
$t308 = __loadI32($l17 + 3732);
$l2 = $t308;
$t309 = __loadI64($l17 + 3696);
$l37 = $t309;
$t310 = __loadI64($l17 + 3688);
$l55 = $t310;
$t311 = __loadI32($l17 + 3684);
$l13 = $t311;
$t312 = __loadI32($l17 + 3680);
$l46 = $t312;
$t313 = __loadF64($l17 + 3672);
$l30 = $t313;
do {
do {
do {
do {
do {
do {
do {
$t314 = __loadI328U($l17 + 3750);
$l40 = $t314;
$t315 = ($l40 + 4294967289) & 0xFFFFFFFF;
if ($t315 === 0) { break 1; } elseif ($t315 === 1) { break 3; } elseif ($t315 === 2) { break 2; } elseif ($t315 === 3) { break 4; } else { break 5; }
} while (false);
$t316 = __loadI64($l34);
__storeI64($l31, $t316);
$t317 = __loadI64($l34 + 8);
__storeI64($l31 + 8, $t317);
$t318 = __loadI64($l34 + 16);
__storeI64($l31 + 16, $t318);
$t319 = __loadI32($l34 + 24);
__storeI32($l31 + 24, $t319);
$t320 = __loadI64($l17 + 3664);
__storeI64($l17 + 1528, $t320);
$t321 = __loadI64($l17 + 3656);
__storeI64($l17 + 1520, $t321);
$t322 = __loadI64($l17 + 3648);
__storeI64($l17 + 1512, $t322);
__storeI64($l17 + 1560, $l37);
__storeI64($l17 + 1552, $l55);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l46);
__storeF64($l17 + 1536, $l30);
$t323 = __loadI32($l25);
__storeI32($l49, $t323);
$t324 = __loadI3216U($l25 + 4);
__storeI3216($l49 + 4, $t324);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l44);
__storeI32($l17 + 1596, $l2);
__storeI328($l17 + 1615, $l38);
__storeI328($l17 + 1614, 7);
$l3 = $l3 + ($l19 + $l30);
F114::run(($l17 + 3800) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
$l35 = $l53;
continue 9;
} while (false);
$t325 = __loadI64($l34);
__storeI64($l31, $t325);
$t326 = __loadI64($l34 + 8);
__storeI64($l31 + 8, $t326);
$t327 = __loadI64($l34 + 16);
__storeI64($l31 + 16, $t327);
$t328 = __loadI32($l34 + 24);
__storeI32($l31 + 24, $t328);
$t329 = __loadI64($l17 + 3664);
__storeI64($l17 + 1528, $t329);
$t330 = __loadI64($l17 + 3656);
__storeI64($l17 + 1520, $t330);
$t331 = __loadI64($l17 + 3648);
__storeI64($l17 + 1512, $t331);
__storeI64($l17 + 1560, $l37);
__storeI64($l17 + 1552, $l55);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l46);
__storeF64($l17 + 1536, $l30);
$t332 = __loadI32($l25);
__storeI32($l49, $t332);
$t333 = __loadI3216U($l25 + 4);
__storeI3216($l49 + 4, $t333);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l44);
__storeI32($l17 + 1596, $l2);
__storeI328($l17 + 1615, $l38);
__storeI328($l17 + 1614, 9);
F114::run(($l17 + 3776) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
break 4;
} while (false);
F476::run(0, 0, 0);
$l35 = $l55;
$l22 = $l46;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t334 = ($l35 === 0);
if ($t334) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3544) & 0xFFFFFFFF, $l22, 104);
do {
$t335 = ($l37 !== 0);
if ($t335) { break 1; }
F332::run(($l17 + 3544) & 0xFFFFFFFF);
} while (false);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
F114::run(($l17 + 3752) & 0xFFFFFFFF, ($l17 + 3544) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t336 = __loadI64(0 + 1298136);
$l35 = $t336;
$l45 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l45 === 4294967295)) ? 4294967295 : (__add64($l45, 1))) | ($l35 & -4294967296));
F154::run($l46, ($l46) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$l76 = (($l76 === 4294967295)) ? $l1 : $l76;
$l35 = $l53;
$l78 = $l44;
$l72 = $l2;
continue 7;
} while (false);
$t337 = __loadI64($l34);
__storeI64($l31, $t337);
$t338 = __loadI64($l34 + 8);
__storeI64($l31 + 8, $t338);
$t339 = __loadI64($l34 + 16);
__storeI64($l31 + 16, $t339);
$t340 = __loadI32($l34 + 24);
__storeI32($l31 + 24, $t340);
$t341 = __loadI64($l17 + 3664);
__storeI64($l17 + 1528, $t341);
$t342 = __loadI64($l17 + 3656);
__storeI64($l17 + 1520, $t342);
$t343 = __loadI64($l17 + 3648);
__storeI64($l17 + 1512, $t343);
__storeI64($l17 + 1560, $l37);
__storeI64($l17 + 1552, $l55);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l46);
__storeF64($l17 + 1536, $l30);
$t344 = __loadI32($l25);
__storeI32($l49, $t344);
$t345 = __loadI3216U($l25 + 4);
__storeI3216($l49 + 4, $t345);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l44);
__storeI32($l17 + 1596, $l2);
__storeI328($l17 + 1615, $l38);
__storeI328($l17 + 1614, 10);
F114::run(($l17 + 3752) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
break 2;
} while (false);
$t346 = !__ltu64($l2, $l47);
if ($t346) { break 20; }
$t347 = __loadI328U((((($l71 + (__mul32($l2, 3128))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF));
$t348 = ($t347 === 0);
if ($t348) { break 2; }
$t349 = __loadI64($l34);
__storeI64($l31, $t349);
$t350 = __loadI64($l34 + 8);
__storeI64($l31 + 8, $t350);
$t351 = __loadI64($l34 + 16);
__storeI64($l31 + 16, $t351);
$t352 = __loadI32($l34 + 24);
__storeI32($l31 + 24, $t352);
$t353 = __loadI64($l17 + 3664);
__storeI64($l17 + 1528, $t353);
$t354 = __loadI64($l17 + 3656);
__storeI64($l17 + 1520, $t354);
$t355 = __loadI64($l17 + 3648);
__storeI64($l17 + 1512, $t355);
__storeI64($l17 + 1560, $l37);
__storeI64($l17 + 1552, $l55);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l46);
__storeF64($l17 + 1536, $l30);
$t356 = __loadI32($l25);
__storeI32($l49, $t356);
$t357 = __loadI3216U($l25 + 4);
__storeI3216($l49 + 4, $t357);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l44);
__storeI32($l17 + 1596, $l2);
__storeI328($l17 + 1614, $l40);
__storeI328($l17 + 1615, $l38);
F114::run(($l17 + 3824) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
} while (false);
$l35 = __add64($l35, 1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t358 = __loadI64($l34);
__storeI64($l31, $t358);
$t359 = __loadI64($l34 + 8);
__storeI64($l31 + 8, $t359);
$t360 = __loadI64($l34 + 16);
__storeI64($l31 + 16, $t360);
$t361 = __loadI32($l34 + 24);
__storeI32($l31 + 24, $t361);
$t362 = __loadI64($l17 + 3664);
__storeI64($l17 + 1528, $t362);
$t363 = __loadI64($l17 + 3656);
__storeI64($l17 + 1520, $t363);
$t364 = __loadI64($l17 + 3648);
__storeI64($l17 + 1512, $t364);
__storeI64($l17 + 1560, $l37);
__storeI64($l17 + 1552, $l55);
__storeI32($l17 + 1548, $l13);
__storeI32($l17 + 1544, $l46);
__storeF64($l17 + 1536, $l30);
$t365 = __loadI32($l25);
__storeI32($l49, $t365);
$t366 = __loadI3216U($l25 + 4);
__storeI3216($l49 + 4, $t366);
__storeI32($l17 + 1604, $l1);
__storeI32($l17 + 1600, $l44);
__storeI32($l17 + 1596, $l2);
__storeI328($l17 + 1614, $l40);
__storeI328($l17 + 1615, $l38);
$l73 = $l73 + $l30;
F114::run(($l17 + 3848) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
$l35 = $l53;
continue 2;
} while (false);
break;
}
$t367 = __loadI64(0 + 1298136);
$l35 = $t367;
$l37 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l37 === 4294967295)) ? 4294967295 : (__add64($l37, 1))) | ($l35 & -4294967296));
F154::run($l75, ($l75) ? ((($l50 === 0)) ? $l48 : 0) : $l48, $l50);
__storeI6432(0 + 1298136, $l35);
do {
$t368 = __loadI64($l17 + 3760);
$l37 = $t368;
$t369 = __ltu64(1, $l37);
if ($t369) { break 1; }
$t370 = __loadI64($l17 + 3864);
$l37 = $t370;
$t371 = __loadI64($l17 + 3856);
$l55 = $t371;
$l35 = $l55;
$t372 = __loadI32($l17 + 3848);
$l2 = $t372;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t373 = ($l35 === 0);
if ($t373) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 1512) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t374 = __loadI64(0 + 1298136);
$l35 = $t374;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t375 = __loadI64($l17 + 3816);
$l37 = $t375;
$t376 = __loadI64($l17 + 3808);
$l55 = $t376;
$l35 = $l55;
$t377 = __loadI32($l17 + 3800);
$l2 = $t377;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t378 = ($l35 === 0);
if ($t378) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 3440) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t379 = __loadI64(0 + 1298136);
$l35 = $t379;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t380 = __loadF64($l17 + 88);
__storeF64($l17 + 2344, $t380);
$t381 = __loadF64($l17 + 80);
__storeF64($l17 + 2336, $t381);
$t382 = __loadF64($l17 + 72);
__storeF64($l17 + 2328, $t382);
$t383 = __loadF64($l17 + 64);
__storeF64($l17 + 2320, $t383);
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2320) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3752) & 0xFFFFFFFF);
__storeI32($l17 + 3428, $l76);
F114::run($l20, ($l17 + 3336) & 0xFFFFFFFF);
$t384 = __loadI64($l17 + 3792);
$l37 = $t384;
$t385 = __loadI64($l17 + 3784);
$l55 = $t385;
$l35 = $l55;
$t386 = __loadI32($l17 + 3776);
$l2 = $t386;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t387 = ($l35 === 0);
if ($t387) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3232) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 3232) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t388 = __loadI64(0 + 1298136);
$l35 = $t388;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t389 = __loadI64($l17 + 3840);
$l37 = $t389;
$t390 = __loadI64($l17 + 3832);
$l55 = $t390;
$l35 = $l55;
$t391 = __loadI32($l17 + 3824);
$l2 = $t391;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t392 = ($l35 === 0);
if ($t392) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3128) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 3128) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l22 = 0;
$t393 = __loadI64(0 + 1298136);
$l35 = $t393;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
__copy($__bloodpdfEngineM, $l61, ($l17 + 64) & 0xFFFFFFFF, 104);
$l46 = 1;
break 26;
} while (false);
$t394 = __loadI64($l0 + 2136);
$t395 = !__ltu64($l77, $t394);
if ($t395) { break 16; }
$t396 = __loadI32($l0 + 2128);
$l2 = ($t396 + (__mul32($l77, 96))) & 0xFFFFFFFF;
$t397 = __loadF64($l2 + 32);
$t398 = __loadF64($l2 + 64);
$l79 = $t397 + $t398;
$l30 = $l3 + ($l19 + ($l73 + $l79));
$t399 = __loadI32($l17 + 3752);
$l46 = $t399;
$l22 = ($l46 + 24) & 0xFFFFFFFF;
$l4 = $l28 + (0.5);
$t400 = __loadF64($l2 + 80);
$l80 = $t400;
$t401 = __loadF64($l2 + 48);
$l81 = $t401;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t402 = ($l37 !== $l35);
if ($t402) { break 1; }
$l35 = $l37;
break 25;
} while (false);
$t403 = __loadF64($l22);
$l28 = $t403;
$t404 = (((int)((($l30 + $l28) <= $l4))) === 0);
if ($t404) { break 24; }
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$l35 = __add64($l35, 1);
$l30 = $l30 + ($l19 + $l28);
continue 1;
}
} while (false);
$t405 = __loadI32($l17 + 148);
$l2 = $t405;
$t406 = !__ltu64($l2, $l47);
if ($t406) { break 16; }
$t407 = __loadI64($l0 + 2136);
$t408 = __loadI32($l17 + 152);
$l22 = $t408;
$t409 = !__ltu64($l22, $t407);
if ($t409) { break 17; }
$t410 = __loadI64($l17 + 104);
$l37 = $t410;
$t411 = __loadI32($l0 + 2128);
$l22 = ($t411 + (__mul32($l22, 96))) & 0xFFFFFFFF;
$t412 = __loadF64($l22 + 64);
$l30 = $t412;
$t413 = __loadF64($l22 + 32);
$l73 = $t413;
$t414 = __loadF64($l22 + 80);
$l19 = $t414;
$t415 = __loadF64($l22 + 48);
$l4 = $t415;
$t416 = __loadI32($l0 + 3080);
$t417 = __loadI64($l0 + 3088);
$l35 = $t417;
F413::run(($l17 + 3336) & 0xFFFFFFFF, ($l17 + 168) & 0xFFFFFFFF, $l23, (($l35 === 0)) ? 1298368 : $t416, $l35);
$l48 = 1;
$l50 = 1;
do {
$t418 = F1652::run(($l17 + 64) & 0xFFFFFFFF);
$t419 = (($t418 & 1) === 0);
if ($t419) { break 1; }
$l22 = ($l71 + (__mul32($l2, 3128))) & 0xFFFFFFFF;
$t420 = __loadI32($l22 + 3000);
$l2 = $t420;
$l50 = ((($l2 > 1)) ? $l2 : 1);
$t421 = __loadI32($l22 + 2996);
$l22 = $t421;
$l48 = ((($l22 > 1)) ? $l22 : 1);
} while (false);
$l4 = $l4 + $l19;
$t422 = __loadI32($l17 + 96);
$l2 = $t422;
$l22 = ($l2 + 24) & 0xFFFFFFFF;
$l55 = __add64($l37, -1);
$l3 = $l28 + (0.5);
$l35 = 0;
$t423 = __loadF64($l17 + 3344);
$l79 = $t423;
$l19 = $l79;
$l73 = $l73 + $l30;
$l30 = $l73;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t424 = ($l37 !== $l35);
if ($t424) { break 1; }
$l35 = $l37;
break 21;
} while (false);
do {
$t425 = __loadF64((($l22 + 4294967280) & 0xFFFFFFFF));
$l28 = $t425;
$t426 = F152::run(0.0, $l28 - $l19);
$t427 = __loadF64($l22);
$l19 = $t427;
$l30 = ($l30 + $t426) + $l19;
$t428 = (((int)(((((($l55 === $l35)) ? $l4 : (0.0)) + $l30) <= $l3))) === 0);
if ($t428) { break 1; }
$l35 = __add64($l35, 1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$l19 = $l19 + $l28;
continue 2;
} while (false);
break;
}
$t429 = ((int)(!__ltu64($l35, $l48))) | ($l14 ^ 1);
if ($t429) { break 19; }
__copy($__bloodpdfEngineM, $l62, ($l17 + 168) & 0xFFFFFFFF, 104);
break 20;
} while (false);
$t430 = __loadI64($l17 + 1464);
$l35 = $t430;
$t431 = (((int)(($l35 === 0))) === 0);
if ($t431) { break 24; }
$t432 = $l33;
if ($t432) { break 3; }
} while (false);
$l35 = __add64($l27, 1);
$t433 = ($l35 === 0);
if ($t433) { break 16; }
$t434 = $l14 & ((int)(__ltu64($l35, $l10)));
if ($t434) { break 3; }
break 25;
} while (false);
$t435 = __loadI64($l17 + 1464);
$l35 = $t435;
$t436 = ($l35 !== 0);
if ($t436) { break 22; }
} while (false);
$t437 = ($l14 === 0);
if ($t437) { break 23; }
} while (false);
$t438 = (((int)((($l30 + ($l70 + $l7)) > $l58))) === 0);
if ($t438) { break 22; }
break 21;
} while (false);
F48::run(1515031057, 562);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 656);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 725);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 938);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 966);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 1024);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 855);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 1259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t439 = ((int)(($l35 !== 0))) | ($l14 ^ 1);
if ($t439) { break 2; }
__copy($__bloodpdfEngineM, $l62, ($l17 + 168) & 0xFFFFFFFF, 104);
} while (false);
$l46 = 0;
$l22 = 1;
break 4;
} while (false);
do {
$l55 = (__ltu64(1, $l35)) ? $l35 : 1;
$t440 = __ltu64($l55, $l37);
if ($t440) { break 1; }
__copy($__bloodpdfEngineM, $l61, ($l17 + 168) & 0xFFFFFFFF, 104);
$l46 = 1;
$l22 = 0;
break 4;
} while (false);
do {
$t441 = !__ltu64($l48, $l35);
if ($t441) { break 1; }
$l35 = __sub64($l37, $l55);
$t442 = !__ltu64($l35, $l50);
if ($t442) { break 1; }
$l35 = __sub64($l50, $l35);
$l50 = __sub64($l55, $l35);
$l50 = (__ltu64($l48, $l50)) ? $l50 : $l48;
$l55 = (__ltu64($l35, $l55)) ? ((__ltu64($l50, $l55)) ? $l50 : $l55) : $l48;
} while (false);
$l35 = 0;
__storeI64($l20, 0);
__storeI64($l20 + 8, 0);
$t443 = __loadI64($l17 + 112);
$l48 = $t443;
__storeI64($l20 + 16, 0);
$l22 = 0;
F78::run(($l17 + 24) & 0xFFFFFFFF, 0, 0, 0, 104, $l55, 0, 2535395813);
__storeI64($l17 + 2304, 0);
__storeI32($l17 + 2300, 0);
$t444 = __loadI64($l17 + 40);
__storeI64($l17 + 2312, $t444);
$t445 = __loadI64($l17 + 24);
__storeI6432($l17 + 2296, $t445);
$l50 = 0;
do {
$t446 = ($l37 === $l55);
if ($t446) { break 1; }
F78::run($l17, 0, 0, 0, 104, __sub64($l37, $l55), 0, 2535395813);
$t447 = __loadI32($l17);
$l22 = $t447;
$t448 = __loadI64($l17 + 16);
$l50 = $t448;
} while (false);
__storeI64($l17 + 2288, $l50);
__storeI64($l17 + 2280, 0);
__storeI32($l17 + 2276, 0);
__storeI32($l17 + 2272, $l22);
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t449 = ($l37 === $l35);
if ($t449) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
do {
$t450 = ($l48 !== 0);
if ($t450) { break 1; }
F332::run(($l17 + 1512) & 0xFFFFFFFF);
} while (false);
F114::run((__ltu64($l35, $l55)) ? (($l17 + 2296) & 0xFFFFFFFF) : (($l17 + 2272) & 0xFFFFFFFF), ($l17 + 1512) & 0xFFFFFFFF);
$l35 = __add64($l35, 1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t451 = __loadI64(0 + 1298136);
$l35 = $t451;
$l55 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l55 === 4294967295)) ? 4294967295 : (__add64($l55, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l48 === 0)) ? $l37 : 0) : $l37, $l48);
__storeI6432(0 + 1298136, $l35);
do {
do {
$t452 = __loadI64($l17 + 2304);
$l35 = $t452;
$l37 = __add64($l35, -1);
$t453 = __ltu64($l35, $l37);
if ($t453) { break 1; }
$t454 = __loadI32($l17 + 2296);
$l22 = ($t454 + (__mul32((($l37 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t455 = __loadF64($l22 + 8);
$t456 = __loadF64($l22 + 24);
$t457 = F152::run(0.0, ($t455 + $t456) - $l79);
$l30 = $t457;
__storeF64($l17 + 3152, $l30);
__storeF64($l17 + 3136, $l79);
__storeF64($l17 + 3256, $l73 + $l30);
$t458 = __loadF64($l17 + 80);
$l28 = $t458;
__storeF64($l17 + 3248, $l28);
$t459 = __loadF64($l17 + 72);
$l19 = $t459;
__storeF64($l17 + 3240, $l19);
$t460 = __loadF64($l17 + 64);
$l3 = $t460;
__storeF64($l17 + 3232, $l3);
$t461 = __loadF64($l17 + 3352);
$l73 = $t461;
__storeF64($l17 + 3144, $l73);
$t462 = __loadF64($l17 + 3336);
$l79 = $t462;
__storeF64($l17 + 3128, $l79);
F1653::run(($l17 + 3544) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 3232) & 0xFFFFFFFF, ($l17 + 3128) & 0xFFFFFFFF, 1, 0, ($l17 + 2296) & 0xFFFFFFFF);
$t463 = __loadI64($l17 + 2280);
$l35 = $t463;
$t464 = ($l35 === 0);
if ($t464) { break 2; }
$t465 = __loadI32($l17 + 2272);
$l22 = $t465;
$t466 = __loadF64($l22 + 8);
$l80 = $t466;
$l30 = $l19 - $l80;
$l2 = ($l22 + (__mul32((($l35 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t467 = __loadF64((($l2 + 4294967216) & 0xFFFFFFFF));
$l81 = $t467;
$t468 = __loadF64((($l2 + 4294967200) & 0xFFFFFFFF));
$l82 = $t468;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t469 = ($l35 === 0);
if ($t469) { break 2; }
F113::run($l0, $l22, 0.0, $l30);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l17 + 2336, $l28);
__storeF64($l17 + 2328, $l19);
__storeF64($l17 + 2320, $l3);
$t470 = F152::run(0.0, ($l82 + $l81) - $l80);
$l30 = $t470;
__storeF64($l17 + 2816, $l30);
__storeF64($l17 + 2808, $l73);
__storeF64($l17 + 2800, $l19);
__storeF64($l17 + 2792, $l79);
__storeF64($l17 + 2344, $l4 + $l30);
$l22 = 0;
F1653::run(($l17 + 3440) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2320) & 0xFFFFFFFF, ($l17 + 2792) & 0xFFFFFFFF, 0, 1, ($l17 + 2272) & 0xFFFFFFFF);
F476::run(0, 0, 0);
__copy($__bloodpdfEngineM, $l61, ($l17 + 3544) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l62, ($l17 + 3440) & 0xFFFFFFFF, 104);
break 4;
} while (false);
F45::run(1267697906, 1117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1267697906, 1169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t471 = ((int)(($l35 !== 0))) | ($l14 ^ 1);
if ($t471) { break 1; }
$t472 = __loadI64($l17 + 3864);
$l37 = $t472;
$t473 = __loadI64($l17 + 3856);
$l55 = $t473;
$l35 = $l55;
$t474 = __loadI32($l17 + 3848);
$l2 = $t474;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t475 = ($l35 === 0);
if ($t475) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 1512) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t476 = __loadI64(0 + 1298136);
$l35 = $t476;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t477 = __loadI64($l17 + 3816);
$l37 = $t477;
$t478 = __loadI64($l17 + 3808);
$l55 = $t478;
$l35 = $l55;
$t479 = __loadI32($l17 + 3800);
$l2 = $t479;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t480 = ($l35 === 0);
if ($t480) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 3440) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t481 = __loadI64(0 + 1298136);
$l35 = $t481;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t482 = __loadF64($l17 + 72);
$l30 = $t482;
$t483 = __loadF64($l17 + 88);
$t484 = F152::run(0.0, (($t483 - $l73) - $l79) - $l3);
__storeF64($l17 + 2344, $t484);
__storeF64($l17 + 2328, $l3 + ($l79 + ($l73 + $l30)));
$t485 = __loadF64($l17 + 80);
__storeF64($l17 + 2336, $t485);
$t486 = __loadF64($l17 + 64);
__storeF64($l17 + 2320, $t486);
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2320) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3752) & 0xFFFFFFFF);
__storeI32($l17 + 3428, $l76);
F114::run($l20, ($l17 + 3336) & 0xFFFFFFFF);
$t487 = __loadI64($l17 + 3792);
$l37 = $t487;
$t488 = __loadI64($l17 + 3784);
$l55 = $t488;
$l35 = $l55;
$t489 = __loadI32($l17 + 3776);
$l2 = $t489;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t490 = ($l35 === 0);
if ($t490) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3232) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 3232) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t491 = __loadI64(0 + 1298136);
$l35 = $t491;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t492 = __loadI64($l17 + 3840);
$l37 = $t492;
$t493 = __loadI64($l17 + 3832);
$l55 = $t493;
$l35 = $l55;
$t494 = __loadI32($l17 + 3824);
$l2 = $t494;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t495 = ($l35 === 0);
if ($t495) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3128) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 3128) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l46 = 0;
$t496 = __loadI64(0 + 1298136);
$l35 = $t496;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
__copy($__bloodpdfEngineM, $l62, ($l17 + 64) & 0xFFFFFFFF, 104);
$l22 = 1;
break 3;
} while (false);
do {
$l55 = (__ltu64(1, $l35)) ? $l35 : 1;
$t497 = __ltu64($l55, $l37);
if ($t497) { break 1; }
$t498 = __loadI64($l17 + 3864);
$l37 = $t498;
$t499 = __loadI64($l17 + 3856);
$l55 = $t499;
$l35 = $l55;
$t500 = __loadI32($l17 + 3848);
$l2 = $t500;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t501 = ($l35 === 0);
if ($t501) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 1512) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t502 = __loadI64(0 + 1298136);
$l35 = $t502;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t503 = __loadI64($l17 + 3816);
$l37 = $t503;
$t504 = __loadI64($l17 + 3808);
$l55 = $t504;
$l35 = $l55;
$t505 = __loadI32($l17 + 3800);
$l2 = $t505;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t506 = ($l35 === 0);
if ($t506) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 3440) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t507 = __loadI64(0 + 1298136);
$l35 = $t507;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t508 = __loadF64($l17 + 72);
$l30 = $t508;
$t509 = __loadF64($l17 + 88);
$t510 = F152::run(0.0, (($t509 - $l73) - $l79) - $l3);
__storeF64($l17 + 2344, $t510);
__storeF64($l17 + 2328, $l3 + ($l79 + ($l73 + $l30)));
$t511 = __loadF64($l17 + 80);
__storeF64($l17 + 2336, $t511);
$t512 = __loadF64($l17 + 64);
__storeF64($l17 + 2320, $t512);
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2320) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3752) & 0xFFFFFFFF);
__storeI32($l17 + 3428, $l76);
F114::run($l20, ($l17 + 3336) & 0xFFFFFFFF);
$t513 = __loadI64($l17 + 3792);
$l37 = $t513;
$t514 = __loadI64($l17 + 3784);
$l55 = $t514;
$l35 = $l55;
$t515 = __loadI32($l17 + 3776);
$l2 = $t515;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t516 = ($l35 === 0);
if ($t516) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3232) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 3232) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t517 = __loadI64(0 + 1298136);
$l35 = $t517;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t518 = __loadI64($l17 + 3840);
$l37 = $t518;
$t519 = __loadI64($l17 + 3832);
$l55 = $t519;
$l35 = $l55;
$t520 = __loadI32($l17 + 3824);
$l2 = $t520;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t521 = ($l35 === 0);
if ($t521) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3128) & 0xFFFFFFFF, $l22, 104);
F114::run($l20, ($l17 + 3128) & 0xFFFFFFFF);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l22 = 0;
$t522 = __loadI64(0 + 1298136);
$l35 = $t522;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
__copy($__bloodpdfEngineM, $l61, ($l17 + 64) & 0xFFFFFFFF, 104);
$l46 = 1;
break 3;
} while (false);
$l35 = 0;
__storeI64($l17 + 3120, 0);
__storeI64($l17 + 3112, 0);
__storeI64($l17 + 3104, 0);
__storeI64($l17 + 3080, 0);
__storeI64($l17 + 3088, 0);
__storeI64($l17 + 3096, 0);
$t523 = __loadI64($l17 + 3768);
$l48 = $t523;
$l22 = $l46;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t524 = ($l37 === $l35);
if ($t524) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 3440) & 0xFFFFFFFF, $l22, 104);
F114::run((__ltu64($l35, $l55)) ? (($l17 + 3104) & 0xFFFFFFFF) : (($l17 + 3080) & 0xFFFFFFFF), ($l17 + 3440) & 0xFFFFFFFF);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
$t525 = __loadI64(0 + 1298136);
$l35 = $t525;
$l55 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l55 === 4294967295)) ? 4294967295 : (__add64($l55, 1))) | ($l35 & -4294967296));
F154::run($l46, ($l46) ? ((($l48 === 0)) ? $l37 : 0) : $l37, $l48);
__storeI6432(0 + 1298136, $l35);
__storeI64($l17 + 3056, 0);
__storeI64($l17 + 3064, 0);
__storeI64($l17 + 3072, 0);
$t526 = __loadI64($l17 + 3808);
$l37 = $t526;
$l35 = $l37;
$t527 = __loadI32($l17 + 3800);
$l2 = $t527;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t528 = ($l35 === 0);
if ($t528) { break 2; }
F110::run(($l17 + 1512) & 0xFFFFFFFF, $l22, $l56, $l57);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
F114::run(($l17 + 3056) & 0xFFFFFFFF, ($l17 + 1512) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI64($l17 + 3048, 0);
__storeI64($l17 + 3040, 0);
__storeI64($l17 + 3032, 0);
$t529 = __loadI64($l17 + 3864);
$l55 = $t529;
$t530 = __loadI64($l17 + 3856);
$l48 = $t530;
$l35 = $l48;
$t531 = __loadI32($l17 + 3848);
$l46 = $t531;
$l22 = $l46;
$t532 = __loadF64($l17 + 72);
$l4 = $t532;
$l30 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t533 = ($l35 === 0);
if ($t533) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2928) & 0xFFFFFFFF, $l22, 104);
$t534 = __loadF64($l17 + 2936);
F113::run($l0, ($l17 + 2928) & 0xFFFFFFFF, 0.0, $l30 - $t534);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t535 = __loadF64($l17 + 2952);
$l30 = $l30 + $t535;
F114::run(($l17 + 3032) & 0xFFFFFFFF, ($l17 + 2928) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t536 = __loadI64(0 + 1298136);
$l35 = $t536;
$l50 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l50 === 4294967295)) ? 4294967295 : (__add64($l50, 1))) | ($l35 & -4294967296));
F154::run($l46, ($l46) ? ((($l55 === 0)) ? $l48 : 0) : $l48, $l55);
__storeI6432(0 + 1298136, $l35);
$l30 = ($l19 + $l79) + $l30;
$t537 = __loadI64($l17 + 3816);
$l55 = $t537;
$l35 = $l37;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t538 = ($l35 === 0);
if ($t538) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2824) & 0xFFFFFFFF, $l22, 104);
$t539 = __loadF64($l17 + 2832);
F113::run($l0, ($l17 + 2824) & 0xFFFFFFFF, 0.0, $l30 - $t539);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t540 = __loadF64($l17 + 2848);
$l30 = $l30 + ($l19 + $t540);
F114::run(($l17 + 3032) & 0xFFFFFFFF, ($l17 + 2824) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t541 = __loadI64(0 + 1298136);
$l35 = $t541;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l55 === 0)) ? $l37 : 0) : $l37, $l55);
__storeI6432(0 + 1298136, $l35);
$t542 = __loadI32($l17 + 3104);
$l22 = $t542;
$t543 = __loadI64($l17 + 3112);
$l35 = $t543;
$l28 = $l30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t544 = ($l35 === 0);
if ($t544) { break 2; }
$t545 = __loadF64((($l22 + 8) & 0xFFFFFFFF));
F113::run($l0, $l22, 0.0, $l28 - $t545);
$l35 = __add64($l35, -1);
$t546 = __loadF64((($l22 + 24) & 0xFFFFFFFF));
$l28 = $l28 + ($l19 + $t546);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t547 = F152::run(0.0, ($l28 - $l30) - $l19);
__storeF64($l17 + 2264, $t547);
__storeF64($l17 + 2248, $l30);
$t548 = __loadF64($l17 + 80);
$l3 = $t548;
__storeF64($l17 + 2256, $l3);
$t549 = __loadF64($l17 + 64);
$l73 = $t549;
__storeF64($l17 + 2240, $l73);
F145::run(($l17 + 3336) & 0xFFFFFFFF, 8, ($l17 + 2240) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3104) & 0xFFFFFFFF);
__storeI32($l17 + 3428, $l76);
F114::run(($l17 + 3032) & 0xFFFFFFFF, ($l17 + 3336) & 0xFFFFFFFF);
__storeF64($l17 + 2808, $l3);
__storeF64($l17 + 2792, $l73);
__storeF64($l17 + 2800, $l4);
__storeF64($l17 + 2816, $l28 - $l4);
F1653::run(($l17 + 3232) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2792) & 0xFFFFFFFF, ($l17 + 2792) & 0xFFFFFFFF, 1, 0, ($l17 + 3032) & 0xFFFFFFFF);
__storeI64($l17 + 2784, 0);
__storeI64($l17 + 2776, 0);
__storeI64($l17 + 2768, 0);
$t550 = __loadI64($l17 + 3064);
$l37 = $t550;
$l46 = ((int)(($l37 !== 0))) | $l74;
$l28 = $l19 + ((($l46) ? $l79 : (0.0)) + $l4);
$t551 = __loadI64($l17 + 3072);
$l55 = $t551;
$l35 = $l37;
$t552 = __loadI32($l17 + 3056);
$l2 = $t552;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t553 = ($l35 === 0);
if ($t553) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2664) & 0xFFFFFFFF, $l22, 104);
$t554 = __loadF64($l17 + 2672);
F113::run($l0, ($l17 + 2664) & 0xFFFFFFFF, 0.0, $l28 - $t554);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t555 = __loadF64($l17 + 2688);
$l28 = $l28 + ($l19 + $t555);
F114::run(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 2664) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t556 = __loadI64(0 + 1298136);
$l35 = $t556;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l55 === 0)) ? $l37 : 0) : $l37, $l55);
__storeI6432(0 + 1298136, $l35);
$t557 = __loadI32($l17 + 3080);
$l22 = $t557;
$t558 = __loadI64($l17 + 3088);
$l35 = $t558;
$l30 = $l28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t559 = ($l35 === 0);
if ($t559) { break 2; }
$t560 = __loadF64((($l22 + 8) & 0xFFFFFFFF));
F113::run($l0, $l22, 0.0, $l30 - $t560);
$l35 = __add64($l35, -1);
$t561 = __loadF64((($l22 + 24) & 0xFFFFFFFF));
$l30 = $l30 + ($l19 + $t561);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t562 = F152::run(0.0, ($l30 - $l28) - $l19);
__storeF64($l17 + 2232, $t562);
__storeF64($l17 + 2224, $l3);
__storeF64($l17 + 2216, $l28);
__storeF64($l17 + 2208, $l73);
F145::run(($l17 + 3128) & 0xFFFFFFFF, 8, ($l17 + 2208) & 0xFFFFFFFF, $l72, $l78, 0, 0, ($l17 + 3080) & 0xFFFFFFFF);
do {
$t563 = ($l76 === 4294967295);
if ($t563) { break 1; }
$t564 = __loadI64($l0 + 3088);
$l35 = $t564;
$t565 = !__ltu64($l76, $l35);
if ($t565) { break 1; }
$t566 = __loadI32($l57);
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, ($t566 + (__mul32($l76, 696))) & 0xFFFFFFFF, 696);
F597::run(($l17 + 1512) & 0xFFFFFFFF);
$t567 = F74::run($l57, 696, 2535395813);
__copy($__bloodpdfEngineM, $t567, ($l17 + 1512) & 0xFFFFFFFF, 696);
__storeI6432($l17 + 3220, $l35);
} while (false);
F114::run(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 3128) & 0xFFFFFFFF);
$t568 = __loadI64($l17 + 3792);
$l37 = $t568;
$t569 = __loadI64($l17 + 3784);
$l55 = $t569;
$l35 = $l55;
$t570 = __loadI32($l17 + 3776);
$l2 = $t570;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t571 = ($l35 === 0);
if ($t571) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2560) & 0xFFFFFFFF, $l22, 104);
$t572 = __loadF64($l17 + 2568);
F113::run($l0, ($l17 + 2560) & 0xFFFFFFFF, 0.0, $l30 - $t572);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t573 = __loadF64($l17 + 2584);
$l30 = $l30 + ($l19 + $t573);
F114::run(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 2560) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t574 = __loadI64(0 + 1298136);
$l35 = $t574;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
$t575 = __loadI64($l17 + 3840);
$l37 = $t575;
$t576 = __loadI64($l17 + 3832);
$l55 = $t576;
$l35 = $l55;
$t577 = __loadI32($l17 + 3824);
$l2 = $t577;
$l22 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t578 = ($l35 === 0);
if ($t578) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 2456) & 0xFFFFFFFF, $l22, 104);
$t579 = __loadF64($l17 + 2464);
F113::run($l0, ($l17 + 2456) & 0xFFFFFFFF, 0.0, $l30 - $t579);
$l35 = __add64($l35, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t580 = __loadF64($l17 + 2480);
$l30 = $l30 + $t580;
F114::run(($l17 + 2768) & 0xFFFFFFFF, ($l17 + 2456) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l22 = 0;
$t581 = __loadI64(0 + 1298136);
$l35 = $t581;
$l48 = $l35 & 4294967295;
__storeI64(0 + 1298136, ((($l48 === 4294967295)) ? 4294967295 : (__add64($l48, 1))) | ($l35 & -4294967296));
F154::run($l2, ($l2) ? ((($l37 === 0)) ? $l55 : 0) : $l55, $l37);
__storeI6432(0 + 1298136, $l35);
__storeF64($l17 + 2440, $l3);
__storeF64($l17 + 2424, $l73);
__storeF64($l17 + 2432, $l4);
__storeF64($l17 + 2448, ($l81 + $l80) + ($l30 - $l4));
F1653::run(($l17 + 2320) & 0xFFFFFFFF, $l0, ($l17 + 64) & 0xFFFFFFFF, ($l17 + 2424) & 0xFFFFFFFF, ($l17 + 2424) & 0xFFFFFFFF, $l46, 1, ($l17 + 2768) & 0xFFFFFFFF);
F476::run(0, 0, 0);
__copy($__bloodpdfEngineM, $l61, ($l17 + 3232) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l62, ($l17 + 2320) & 0xFFFFFFFF, 104);
} while (false);
$l46 = 0;
} while (false);
__copy($__bloodpdfEngineM, ($l17 + 1512) & 0xFFFFFFFF, ($l17 + 601) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l17 + 601) & 0xFFFFFFFF, 0, 111);
__copy($__bloodpdfEngineM, ($l17 + 379) & 0xFFFFFFFF, ($l17 + 490) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l17 + 490) & 0xFFFFFFFF, 0, 111);
do {
do {
do {
$t582 = $l22;
if ($t582) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 272) & 0xFFFFFFFF, $l64, 104);
$t583 = __loadF64($l17 + 736);
$l30 = __u64tof($l27);
$l22 = $l39 & 255;
$t584 = __loadF64($l17 + 272);
$l29 = $l29 + $l7;
$t585 = __loadF64($l17 + 280);
F113::run($l0, ($l17 + 272) & 0xFFFFFFFF, ($t583 + ($l8 + ($l36 * (($l22) ? ($l6 - $l30) : $l30)))) - $t584, $l29 - $t585);
$t586 = __loadF64($l17 + 1440);
$t587 = __loadF64($l17 + 296);
$l29 = $l29 + $t587;
$t588 = F152::run($t586, $l29 - $l9);
__storeF64($l17 + 1440, $t588);
$t589 = __loadI64($l17 + 1432);
$l35 = $t589;
__storeI64($l17 + 1432, (__ltu64($l35, $l27)) ? $l27 : $l35);
F114::run($l15, ($l17 + 272) & 0xFFFFFFFF);
do {
$t590 = $l46;
if ($t590) { break 1; }
do {
$l27 = __add64($l27, 1);
$t591 = (((int)(($l27 === 0))) === 0);
if ($t591) { break 1; }
F45::run(1515031057, 1124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l17 + 1448, $l9);
$l2 = 0;
F1650::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l27, $l10, $l11, $l12, $l8, $l9, $l32, (int)(($l22 !== 0)), $l33, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
__copy($__bloodpdfEngineM, $l64, $l63, 104);
$l22 = 1;
__storeI328($l17 + 1320, 1);
__copy($__bloodpdfEngineM, $l65, ($l17 + 1512) & 0xFFFFFFFF, 111);
break 3;
} while (false);
$l21 = __add64($l21, 1);
$t592 = (((int)(($l21 === 0))) === 0);
if ($t592) { break 3; }
F45::run(1515031057, 1178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = 0;
$l2 = 1;
$t593 = $l46;
if ($t593) { continue 10; }
$t594 = __loadF64($l17 + 1440);
$t595 = F152::run($t594, $l70);
__storeF64($l17 + 1440, $t595);
do {
$l27 = __add64($l27, 1);
$t596 = (((int)(($l27 === 0))) === 0);
if ($t596) { break 1; }
F45::run(1515031057, 1195);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l17 + 1448, $l9);
$l2 = 0;
F1650::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l27, $l10, $l11, $l12, $l8, $l9, $l32, (int)((($l39 & 255) !== 0)), $l33, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
__copy($__bloodpdfEngineM, $l64, $l63, 104);
$l22 = 1;
__storeI328($l17 + 1320, 1);
__copy($__bloodpdfEngineM, $l65, ($l17 + 1512) & 0xFFFFFFFF, 111);
} while (false);
$l21 = 0;
$l68 = 0;
$l5 = 0.0;
$l14 = 0;
$l29 = $l9;
continue 9;
} while (false);
$l2 = 1;
$l22 = 0;
$t597 = __loadF64($l17 + 728);
$l5 = $t597;
break 7;
} while (false);
$t598 = !__ltu64($l27, $l35);
if ($t598) { break 2; }
$t599 = __loadI32($l17 + 1456);
$t600 = __loadI64((($t599 + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t601 = __ltu64($l21, $t600);
if ($t601) { break 2; }
} while (false);
$t602 = __loadF64($l17 + 1440);
$t603 = __loadF64($l17 + 1448);
$t604 = F152::run($l29, $t603);
$t605 = F152::run($t602, $t604 - $l9);
__storeF64($l17 + 1440, $t605);
$l27 = __add64($l27, 1);
$t606 = ($l27 === 0);
if ($t606) { break 2; }
__storeF64($l17 + 1448, $l9);
F1650::run($l0, ($l17 + 1296) & 0xFFFFFFFF, $l27, $l10, $l11, $l12, $l8, $l9, $l32, (int)((($l39 & 255) !== 0)), $l33, ($l17 + 1448) & 0xFFFFFFFF, ($l17 + 1440) & 0xFFFFFFFF, ($l17 + 1432) & 0xFFFFFFFF, $l15);
$l21 = 0;
$l7 = 0.0;
$l29 = $l9;
} while (false);
$l19 = __u64tof($l27);
$l28 = ($l39 & 255) ? ($l6 - $l19) : $l19;
$l29 = $l7 + $l29;
$t607 = __loadI328U($l17 + 1294);
$t608 = ($t607 !== 3);
if ($t608) { break 2; }
do {
$t609 = ($l27 === 0);
if ($t609) { break 1; }
$l19 = 0.0;
$t610 = __loadF64($l17 + 1448);
$t611 = (((int)(($t610 > ($l29 + (0.1))))) === 0);
if ($t611) { break 4; }
} while (false);
$t612 = __loadF64($l17 + 1192);
$l19 = $t612 - $l8;
break 3;
} while (false);
F45::run(1515031057, 1290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t613 = __loadF64($l17 + 736);
$l19 = $t613;
} while (false);
$t614 = __loadF64($l17 + 1192);
$t615 = __loadF64($l17 + 1200);
F113::run($l0, ($l17 + 1192) & 0xFFFFFFFF, (($l8 + ($l36 * $l28)) + $l19) - $t614, $l29 - $t615);
$t616 = __loadF64($l17 + 1440);
$l29 = $l30 + $l29;
$t617 = F152::run($t616, $l29 - $l9);
__storeF64($l17 + 1440, $t617);
$t618 = __loadI64($l17 + 1432);
$l35 = $t618;
__storeI64($l17 + 1432, (__ltu64($l35, $l27)) ? $l27 : $l35);
do {
$l21 = __add64($l21, 1);
$t619 = (((int)(($l21 === 0))) === 0);
if ($t619) { break 1; }
F45::run(1515031057, 1425);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t620 = __loadF64($l17 + 728);
$l5 = $t620;
F114::run($l15, ($l17 + 1192) & 0xFFFFFFFF);
$l2 = 1;
$l22 = 0;
} while (false);
$l68 = $l69;
$l14 = 1;
continue 1;
}
} while (false);
F45::run(1515031057, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1515031057, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = $l35;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l17 + 3872) & 0xFFFFFFFF;
return $l19;
}
}
