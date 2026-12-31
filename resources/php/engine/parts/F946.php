<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F946 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0;
$l70 = 0.0;
$l71 = 0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0.0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0.0;
$l19 = ($__bloodpdfEngineG0 - 1152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
$l21 = 0;
do {
$l22 = $l9 & 1;
$t0 = $l22;
if ($t0) { break 1; }
$l20 = 0;
$l21 = 0;
$t1 = __loadI64($l0 + 264);
$l23 = $t1;
$t2 = ($l23 === 0);
if ($t2) { break 1; }
$l20 = (__ltu64($l23, 2048)) ? $l23 : 2048;
$t3 = F720::run($l20, 4, 1856675299);
$l21 = ($t3 & 0xFFFFFFFF);
$l24 = ((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t4 = ($l24 === 0);
if ($t4) { break 1; }
__fill($__bloodpdfEngineM, $l21, 255, $l24);
} while (false);
$l25 = ($l2 + 8) & 0xFFFFFFFF;
$l26 = ($l0 + 1360) & 0xFFFFFFFF;
$l27 = ($l13 + 1) & 0xFFFFFFFF;
$l28 = (int)(($l27 === 0));
$l29 = ((($l19 + 664) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l30 = ((($l19 + 592) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$t5 = __loadI32($l17);
$l31 = $t5;
$t6 = __loadI64($l17 + 8);
$l32 = $t6;
$t7 = __loadI32($l16);
$l33 = $t7;
$t8 = __loadI32($l18);
$l34 = $t8;
$t9 = __loadI64($l18 + 8);
$l35 = $t9;
$t10 = __loadI64($l16 + 8);
$l36 = $t10;
$l37 = (int)(($l13 > 48));
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = ($l25 + (__mul32((($l40 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = $l17;
$t11 = ($l3 === $l40);
if ($t11) { break 2; }
$l17 = ($l18 + 40) & 0xFFFFFFFF;
$l40 = __add64($l40, 1);
$t12 = __loadI64($l18);
$l45 = $t12;
$t13 = ($l45 === 0);
if ($t13) { continue 1; }
break;
}
do {
$t14 = ((($l9 & $l42) & 1) === 0);
if ($t14) { break 1; }
$t15 = (((int)(($l20 === 0))) === 0);
if ($t15) { break 4; }
break 5;
} while (false);
$l46 = ($l22) ? 1 : ((__ltu64($l45, 128)) ? $l45 : 128);
$l42 = $l9 | $l42;
$t16 = __loadI32((($l18 + 4294967288) & 0xFFFFFFFF));
$l47 = $t16;
$l23 = 0;
$l48 = $l45;
$l49 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t17 = ($l23 === $l46);
if ($t17) { break 1; }
do {
$t18 = ($l45 === $l23);
if ($t18) { break 1; }
do {
$l50 = __add64($l41, $l23);
$t19 = __ltu64($l50, $l41);
if ($t19) { break 1; }
$l51 = __add64($l23, 1);
$l52 = __sub64($l45, $l23);
$l2 = ($l47 + (((($l23 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t20 = __loadI64($l2 + 8);
$l53 = $t20;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l54;
$t21 = ($l23 === $l53);
if ($t21) { break 5; }
$l54 = __add64($l23, 1);
$t22 = __loadI32($l2);
$l18 = ($t22 + (__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t23 = __loadI32($l18 + 4);
$l16 = $t23;
$l55 = $l16;
$t24 = !__ltu64($l55, $l36);
if ($t24) { continue 1; }
$t25 = __loadI32($l18 + 12);
$l56 = $t25;
$t26 = __loadI32($l18);
$l17 = $t26;
$t27 = __loadI328U($l18 + 25);
$l24 = $t27;
$t28 = __loadI32($l18 + 16);
$l57 = $t28;
$t29 = __loadI3216U($l18 + 22);
$l58 = $t29;
$l23 = $l58 & 65535;
$l59 = (__ltu64($l52, $l23)) ? $l52 : $l23;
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
$t30 = __loadI3216U($l18 + 20);
$l60 = $t30;
$t31 = (($l60 & 65535) === 1);
if ($t31) { break 1; }
$t32 = __loadI32($l18 + 8);
$l61 = $t32;
$t33 = __loadI3216U($l18 + 26);
$l62 = $t33;
$t34 = __loadI328U($l18 + 24);
$l63 = $t34;
do {
$t35 = __ltu64($l44, $l43);
if ($t35) { break 1; }
$t36 = ($l44 === -1);
if ($t36) { break 3; }
F68::run(($l19 + 344) & 0xFFFFFFFF, $l38, $l44, $l43, 48, 1856675299);
$t37 = __loadI32($l19 + 344);
$l38 = $t37;
$t38 = __loadI64($l19 + 352);
$l43 = $t38;
} while (false);
$l18 = ($l38 + (__mul32((($l44 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI32($l18 + 12, $l56);
__storeI32($l18 + 8, $l61);
__storeI32($l18 + 4, $l16);
__storeI32($l18, $l17);
__storeI64($l18 + 40, $l59);
__storeI64($l18 + 32, $l50);
__storeI3216($l18 + 26, $l62);
__storeI328($l18 + 25, $l24);
__storeI328($l18 + 24, $l63);
__storeI3216($l18 + 22, $l58);
__storeI3216($l18 + 20, $l60);
__storeI32($l18 + 16, $l57);
$l39 = __add64($l44, 1);
$l44 = $l39;
continue 33;
} while (false);
do {
$t39 = (($l24 & 1) === 0);
if ($t39) { break 1; }
$t40 = $l22;
if ($t40) { continue 33; }
do {
$t41 = ($l57 === 0);
if ($t41) { break 1; }
$l23 = $l56;
$t42 = !__ltu64($l23, $l5);
if ($t42) { break 4; }
$l59 = __add64($l57, $l23);
$l64 = (__ltu64($l59, $l5)) ? $l59 : $l5;
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l4 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = ($l64 === $l23);
if ($t43) { break 4; }
$t44 = __loadI64($l0 + 1512);
$t45 = __loadI32($l18);
$l17 = $t45;
$l59 = $l17;
$t46 = !__ltu64($l59, $t44);
if ($t46) { break 10; }
$l23 = __add64($l23, 1);
$l18 = ($l18 + 4) & 0xFFFFFFFF;
do {
$t47 = __loadI32($l0 + 1504);
$t48 = __loadI328U((($t47 + (__mul32($l17, 28))) & 0xFFFFFFFF) + 26);
$t49 = ($t48 + 4294967295) & 0xFFFFFFFF;
if ($t49 === 0) { break 3; } elseif ($t49 === 1) { break 1; } else { continue 2; }
} while (false);
break;
}
F1434::run(($l19 + 960) & 0xFFFFFFFF, $l0, $l1, $l17);
$t50 = __loadF64($l19 + 960);
$t51 = F55::run($l67, $t50);
$l67 = $t51;
$t52 = __loadF64($l19 + 968);
$l68 = $l65 + $t52;
$l65 = $l68;
break 2;
} while (false);
$l18 = 0;
do {
$t53 = __loadI64($l0 + 1344);
$t54 = !__ltu64($l59, $t53);
if ($t54) { break 1; }
$t55 = __loadI32($l0 + 1336);
$t56 = __loadI32((($t55 + (($l17 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t56;
} while (false);
$t57 = __loadI64($l0 + 264);
$t58 = !__ltu64($l18, $t57);
if ($t58) { break 9; }
$t59 = __loadI32($l0 + 256);
$l24 = $t59;
F189::run(($l19 + 152) & 0xFFFFFFFF, $l26, $l17);
$t60 = __loadI64($l19 + 168);
$l59 = $t60;
__storeI64($l19 + 1088, $l59);
$t61 = __loadI64($l19 + 160);
$l69 = $t61;
__storeI64($l19 + 1080, $l69);
$t62 = __loadI32($l19 + 156);
__storeI32($l19 + 1076, $t62);
$t63 = __loadI32($l19 + 152);
$l57 = $t63;
__storeI32($l19 + 1072, $l57);
do {
do {
do {
do {
do {
$l24 = ($l24 + (__mul32($l18, 2936))) & 0xFFFFFFFF;
$t64 = __loadI328U($l24 + 2851);
$t65 = F982::run($t64);
$t66 = (($t65 & 1) === 0);
if ($t66) { break 1; }
$t67 = ($l59 >= 1);
if ($t67) { break 2; }
break 4;
} while (false);
$l18 = (int)(($l59 < -6917529027641081856));
$l69 = __add64((($l18) ? ((__shru64($l59, 56)) & 31) : $l69), -2);
$t68 = __ltu64(1, $l69);
if ($t68) { break 2; }
do {
do {
$t69 = ($l69 & 0xFFFFFFFF);
if ($t69 === 0) { break 1; } elseif ($t69 === 1) { break 2; } else { break 1; }
} while (false);
$t70 = __loadI3216U((($l18) ? (($l19 + 1072) & 0xFFFFFFFF) : $l57));
$t71 = ($t70 !== 29282);
if ($t71) { break 3; }
$t72 = ($l59 >= 1);
if ($t72) { break 2; }
break 4;
} while (false);
$t73 = F20::run(($l18) ? (($l19 + 1072) & 0xFFFFFFFF) : $l57, 266728, 3);
$t74 = $t73;
if ($t74) { break 2; }
$t75 = ($l59 < 1);
if ($t75) { break 3; }
} while (false);
F61::run(($l19 + 1072) & 0xFFFFFFFF);
break 2;
} while (false);
$t76 = F193::run(($l19 + 1072) & 0xFFFFFFFF);
$l57 = $t76;
do {
$t77 = ($l59 < 1);
if ($t77) { break 1; }
F61::run(($l19 + 1072) & 0xFFFFFFFF);
} while (false);
$l18 = 0;
$t78 = (($l57 & 1) === 0);
if ($t78) { break 2; }
} while (false);
$t79 = __loadI328U($l24 + 2851);
$l18 = (int)(($t79 !== 0));
} while (false);
$t80 = $l28;
if ($t80) { break 10; }
F153::run(($l19 + 920) & 0xFFFFFFFF, $l0, $l1, $l17, $l27);
$t81 = __loadF64($l19 + 920);
$t82 = F55::run($l67, $t81);
$l67 = $t82;
$t83 = __loadF64($l19 + 928);
$l68 = $t83;
$l70 = $l65 + $l68;
$l65 = ($l18) ? $l70 : (0.0);
$l68 = ($l18) ? $l70 : $l68;
} while (false);
$t84 = F55::run($l66, $l68);
$l66 = $t84;
continue 2;
} while (false);
break;
}
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI328($l29 + 16, 0);
$t85 = F55::run($l67, $l66);
__storeF64($l19 + 672, $t85);
__storeF64($l19 + 664, $l67);
break 33;
} while (false);
F153::run(($l19 + 664) & 0xFFFFFFFF, $l0, $l1, $l17, $l13);
$t86 = __loadF64($l19 + 664);
$l67 = $t86;
break 32;
} while (false);
$l24 = 0;
do {
$t87 = __loadI64($l0 + 1344);
$l71 = $l17;
$t88 = !__ltu64($l71, $t87);
if ($t88) { break 1; }
$t89 = __loadI32($l0 + 1336);
$t90 = __loadI32((($t89 + (($l17 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t90;
} while (false);
$t91 = __loadI64($l0 + 264);
$l72 = $l24;
$t92 = !__ltu64($l72, $t91);
if ($t92) { break 6; }
$t93 = __loadI32($l0 + 256);
$l18 = ($t93 + (__mul32($l24, 2936))) & 0xFFFFFFFF;
F148::run(($l19 + 632) & 0xFFFFFFFF, $l18, $l6);
$t94 = __loadF64($l18 + 2568);
$t95 = __loadI328U((($l18 + 2580) & 0xFFFFFFFF));
$t96 = F944::run($t94, $t95);
$l73 = $t96;
$t97 = __loadF64($l18 + 2536);
$t98 = __loadI328U((($l18 + 2548) & 0xFFFFFFFF));
$t99 = F944::run($t97, $t98);
$l74 = $t99;
$l66 = $l73 + $l74;
$l70 = $l66 * (0.5);
$l56 = 0;
$l67 = $l66;
$l57 = 0;
do {
$l60 = $l8 & 1;
$t100 = ($l60 === 0);
if ($t100) { break 1; }
$l67 = $l70;
$l57 = 0;
$t101 = __loadI328U($l12);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
do {
$t103 = !__ltu64((__add64($l50, $l59)), $l50);
if ($t103) { break 1; }
F38::run(928337649, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t104 = __loadI64($l12 + 64);
$l59 = $t104;
$l75 = __add64($l59, 1);
$t105 = ($l75 === 0);
if ($t105) { break 19; }
$t106 = __loadI64($l12 + 56);
$l64 = $t106;
$l23 = __add64($l49, ((__ltu64($l48, $l23)) ? $l48 : $l23));
$l76 = (__ltu64($l64, $l23)) ? $l64 : $l23;
$l65 = 0.0;
$l67 = 0.0;
$l77 = $l50;
$l23 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l69 = (__ltu64($l76, $l77)) ? $l77 : $l76;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t107 = ($l69 === $l23);
if ($t107) { break 2; }
do {
$t108 = __ltu64($l59, $l55);
if ($t108) { break 1; }
F19::run(($l19 + 320) & 0xFFFFFFFF, $l23, 0, $l75, 0);
$t109 = __loadI64($l19 + 328);
$t110 = (((int)(($t109 === 0))) === 0);
if ($t110) { break 12; }
$t111 = __loadI64($l19 + 320);
$l78 = $t111;
$l64 = __add64($l78, $l55);
$t112 = __ltu64($l64, $l78);
if ($t112) { break 13; }
$t113 = __loadI64($l12 + 40);
$t114 = !__ltu64($l64, $t113);
if ($t114) { break 14; }
$t115 = __loadI32($l12 + 32);
$t116 = F943::run(($t115 + (__mul32((($l64 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t117 = F55::run($l67, $t116);
$l67 = $t117;
} while (false);
$l23 = __add64($l23, 1);
$t118 = !__ltu64($l55, $l59);
if ($t118) { continue 1; }
break;
}
F19::run(($l19 + 304) & 0xFFFFFFFF, $l77, 0, $l75, 0);
$t119 = __loadI64($l19 + 312);
$t120 = (((int)(($t119 === 0))) === 0);
if ($t120) { break 13; }
$t121 = __loadI64($l19 + 304);
$l64 = $t121;
$l69 = __add64($l64, $l55);
$t122 = __ltu64($l69, $l64);
if ($t122) { break 14; }
$l64 = __add64($l69, 1);
$t123 = ($l64 === 0);
if ($t123) { break 15; }
$t124 = __loadI64($l12 + 40);
$t125 = !__ltu64($l64, $t124);
if ($t125) { break 16; }
$t126 = __loadI32($l12 + 32);
$t127 = F943::run(($t126 + (__mul32((($l64 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t128 = F55::run($l65, $t127);
$l65 = $t128;
$l77 = $l23;
continue 2;
} while (false);
break;
}
$l67 = ($l65 + $l67) * (0.5);
$l57 = 1;
} while (false);
$t129 = __loadF64($l19 + 656);
$t130 = __loadF64($l19 + 640);
$l65 = $l67 + ($t129 + $t130);
$l79 = 0.0;
do {
do {
$t131 = __loadI328U($l18 + 1384);
$t132 = ($t131 !== 2);
if ($t132) { break 1; }
$l68 = 0.0;
break 2;
} while (false);
F197::run(($l19 + 288) & 0xFFFFFFFF, ($l18 + 1368) & 0xFFFFFFFF, $l6);
$l68 = 0.0;
$t133 = __loadI64($l19 + 288);
$t134 = ($t133 !== 1);
if ($t134) { break 1; }
$t135 = __loadI64($l19 + 296);
$l68 = \unpack('e', \pack('q', $t135))[1];
$t136 = __loadI328U($l18 + 2853);
$l68 = ($t136) ? $l68 : ($l65 + $l68);
$l56 = 1;
} while (false);
$l58 = 0;
do {
$t137 = __loadI328U($l18 + 1408);
$t138 = ($t137 === 2);
if ($t138) { break 1; }
F197::run(($l19 + 272) & 0xFFFFFFFF, ($l18 + 1392) & 0xFFFFFFFF, $l6);
$t139 = __loadI64($l19 + 272);
$t140 = ($t139 !== 1);
if ($t140) { break 1; }
$t141 = __loadI64($l19 + 280);
$l79 = \unpack('e', \pack('q', $t141))[1];
$t142 = __loadI328U($l18 + 2853);
$l79 = ($t142) ? $l79 : ($l65 + $l79);
$l58 = 1;
} while (false);
do {
$t143 = ($l22 === 0);
if ($t143) { break 1; }
$t144 = __loadI64($l14 + 8);
$t145 = !__ltu64($l55, $t144);
if ($t145) { break 15; }
$t146 = __loadI32($l14);
$l61 = ($l16 << (4 & 31)) & 0xFFFFFFFF;
$t147 = __loadI328U((($t146 + $l61) & 0xFFFFFFFF));
$t148 = $t147;
if ($t148) { continue 33; }
$t149 = __loadI64($l15 + 8);
$t150 = !__ltu64($l55, $t149);
if ($t150) { break 16; }
$t151 = __loadI32($l15);
$t152 = __loadI328U((($t151 + $l61) & 0xFFFFFFFF));
$t153 = $t152;
if ($t153) { continue 33; }
} while (false);
$t154 = __loadI328U($l18 + 1336);
$t155 = ($t154 !== 2);
if ($t155) { break 19; }
$t156 = __loadF64($l18 + 1328);
$l80 = $t156;
$t157 = (((int)(($l80 > (0.0)))) === 0);
if ($t157) { break 19; }
$t158 = __loadI64($l14 + 8);
$l23 = $t158;
$t159 = !__ltu64($l55, $l23);
if ($t159) { break 16; }
$t160 = __loadI32($l14);
$l61 = $t160;
$l62 = ($l16 << (4 & 31)) & 0xFFFFFFFF;
$t161 = __loadI328U((($l61 + $l62) & 0xFFFFFFFF));
$t162 = $t161;
if ($t162) { break 20; }
do {
$t163 = __loadI64($l14 + 16);
$t164 = (((int)(($t163 === 0))) === 0);
if ($t164) { break 1; }
__storeI64($l19 + 896, 0);
__storeI64($l19 + 912, 0);
__storeI64($l19 + 904, $l23);
__storeI32($l19 + 896, $l61);
F947::run(($l19 + 896) & 0xFFFFFFFF, $l23, $l23, 1856675299);
$t165 = __loadI32($l19 + 896);
$l61 = $t165;
__storeI32($l14, $l61);
$t166 = __loadI64($l19 + 904);
__storeI64($l14 + 8, $t166);
$t167 = __loadI64($l19 + 912);
__storeI64($l14 + 16, $t167);
} while (false);
$l61 = ($l61 + $l62) & 0xFFFFFFFF;
__storeF64($l61 + 8, $l80);
__storeI64($l61, 1);
$t168 = __loadI328U($l18 + 2853);
$t169 = $t168;
if ($t169) { break 20; }
$t170 = !__ltu64($l55, $l35);
if ($t170) { break 17; }
$l61 = ($l34 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t171 = __loadF64($l61);
$t172 = F55::run($t171, $l65);
__storeF64($l61, $t172);
break 20;
} while (false);
F44::run(928337649, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__fill($__bloodpdfEngineM, ($l19 + 664) & 0xFFFFFFFF, 0, 33);
$l67 = 0.0;
break 29;
} while (false);
F41::run(49552460, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(49552460, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(49552460, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 273);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 381);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F197::run(($l19 + 256) & 0xFFFFFFFF, ($l18 + 1320) & 0xFFFFFFFF, $l6);
do {
do {
do {
do {
do {
do {
do {
do {
$t173 = __loadI64($l19 + 256);
$t174 = ($t173 === 1);
if ($t174) { break 1; }
__storeI64($l19 + 520, 0);
__storeI64($l19 + 512, 5);
__storeI32($l19 + 508, 0);
__storeI32($l19 + 504, 269094);
F1708::run(($l19 + 240) & 0xFFFFFFFF, $l26, $l17, ($l19 + 504) & 0xFFFFFFFF);
$t175 = __loadI64($l19 + 240);
$t176 = ($t175 === 1);
if ($t176) { break 2; }
__storeI64($l19 + 496, 0);
__storeI64($l19 + 488, 5);
__storeI32($l19 + 484, 0);
__storeI32($l19 + 480, 269094);
F1199::run(($l19 + 224) & 0xFFFFFFFF, $l26, $l17, ($l19 + 480) & 0xFFFFFFFF);
$t177 = __loadI64($l19 + 224);
$t178 = ($t177 !== 1);
if ($t178) { break 9; }
$t179 = __loadI64($l19 + 232);
$l80 = \unpack('e', \pack('q', $t179))[1];
$t180 = __loadI328U($l18 + 2853);
$l65 = ($t180) ? $l80 : ($l65 + $l80);
do {
$t181 = ($l58 === 0);
if ($t181) { break 1; }
$t182 = F54::run($l65, $l79);
$l65 = $t182;
} while (false);
do {
$t183 = ($l56 === 0);
if ($t183) { break 1; }
$t184 = F55::run($l65, $l68);
$l65 = $t184;
} while (false);
do {
$t185 = ($l22 === 0);
if ($t185) { break 1; }
$t186 = (((int)(($l65 > (0.0)))) === 0);
if ($t186) { break 10; }
} while (false);
$t187 = __loadI64($l15 + 8);
$l23 = $t187;
$t188 = !__ltu64($l55, $l23);
if ($t188) { break 6; }
$t189 = __loadI32($l15);
$l61 = $t189;
$l62 = ($l16 << (4 & 31)) & 0xFFFFFFFF;
$l63 = ($l61 + $l62) & 0xFFFFFFFF;
$t190 = __loadI328U($l63);
$t191 = $t190;
if ($t191) { break 3; }
$l80 = 0.0;
break 4;
} while (false);
$t192 = __loadI64($l19 + 264);
$l80 = \unpack('e', \pack('q', $t192))[1];
$t193 = __loadI328U($l18 + 2853);
$l65 = ($t193) ? $l80 : ($l65 + $l80);
do {
$t194 = ($l58 === 0);
if ($t194) { break 1; }
$t195 = F54::run($l65, $l79);
$l65 = $t195;
} while (false);
do {
$t196 = ($l56 === 0);
if ($t196) { break 1; }
$t197 = F55::run($l65, $l68);
$l65 = $t197;
} while (false);
do {
$t198 = ($l22 === 0);
if ($t198) { break 1; }
$t199 = (((int)(($l65 > (0.0)))) === 0);
if ($t199) { break 9; }
} while (false);
$t200 = __loadI64($l15 + 8);
$l23 = $t200;
$t201 = !__ltu64($l55, $l23);
if ($t201) { break 4; }
do {
do {
$t202 = __loadI32($l15);
$l61 = $t202;
$l62 = ($l16 << (4 & 31)) & 0xFFFFFFFF;
$l63 = ($l61 + $l62) & 0xFFFFFFFF;
$t203 = __loadI328U($l63);
$t204 = $t203;
if ($t204) { break 1; }
$l80 = 0.0;
break 2;
} while (false);
$t205 = __loadF64($l63 + 8);
$l80 = $t205;
} while (false);
$t206 = F55::run($l80, $l65);
$l65 = $t206;
do {
$t207 = __loadI64($l15 + 16);
$t208 = ($t207 !== 0);
if ($t208) { break 1; }
__storeI64($l19 + 872, 0);
__storeI64($l19 + 888, 0);
__storeI64($l19 + 880, $l23);
__storeI32($l19 + 872, $l61);
F947::run(($l19 + 872) & 0xFFFFFFFF, $l23, $l23, 1856675299);
$t209 = __loadI32($l19 + 872);
$l61 = $t209;
__storeI32($l15, $l61);
$t210 = __loadI64($l19 + 880);
__storeI64($l15 + 8, $t210);
$t211 = __loadI64($l19 + 888);
__storeI64($l15 + 16, $t211);
} while (false);
$l61 = ($l61 + $l62) & 0xFFFFFFFF;
__storeF64($l61 + 8, $l65);
__storeI64($l61, 1);
break 8;
} while (false);
do {
$t212 = __loadI64($l14 + 8);
$l23 = $t212;
$t213 = __ltu64($l55, $l23);
if ($t213) { break 1; }
F41::run(928337649, 476);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t214 = __loadI32($l14);
$l61 = $t214;
$l62 = ($l16 << (4 & 31)) & 0xFFFFFFFF;
$t215 = __loadI328U((($l61 + $l62) & 0xFFFFFFFF));
$t216 = $t215;
if ($t216) { break 7; }
$t217 = __loadI64($l19 + 248);
$l59 = $t217;
$t218 = __loadI64($l14 + 16);
$t219 = ($t218 === 0);
if ($t219) { break 5; }
break 6;
} while (false);
$t220 = __loadF64($l63 + 8);
$l80 = $t220;
} while (false);
$t221 = F55::run($l80, $l65);
$l65 = $t221;
do {
$t222 = __loadI64($l15 + 16);
$t223 = ($t222 !== 0);
if ($t223) { break 1; }
__storeI64($l19 + 824, 0);
__storeI64($l19 + 840, 0);
__storeI64($l19 + 832, $l23);
__storeI32($l19 + 824, $l61);
F947::run(($l19 + 824) & 0xFFFFFFFF, $l23, $l23, 1856675299);
$t224 = __loadI32($l19 + 824);
$l61 = $t224;
__storeI32($l15, $l61);
$t225 = __loadI64($l19 + 832);
__storeI64($l15 + 8, $t225);
$t226 = __loadI64($l19 + 840);
__storeI64($l15 + 16, $t226);
} while (false);
$l61 = ($l61 + $l62) & 0xFFFFFFFF;
__storeF64($l61 + 8, $l65);
__storeI64($l61, 1);
break 5;
} while (false);
F41::run(928337649, 453);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l19 + 848, 0);
__storeI64($l19 + 864, 0);
__storeI64($l19 + 856, $l23);
__storeI32($l19 + 848, $l61);
F947::run(($l19 + 848) & 0xFFFFFFFF, $l23, $l23, 1856675299);
$t227 = __loadI32($l19 + 848);
$l61 = $t227;
__storeI32($l14, $l61);
$t228 = __loadI64($l19 + 856);
__storeI64($l14 + 8, $t228);
$t229 = __loadI64($l19 + 864);
__storeI64($l14 + 16, $t229);
} while (false);
$l61 = ($l61 + $l62) & 0xFFFFFFFF;
__storeI64($l61 + 8, $l59);
__storeI64($l61, 1);
$t230 = __loadI328U($l18 + 2853);
$t231 = $t230;
if ($t231) { break 1; }
$t232 = !__ltu64($l55, $l35);
if ($t232) { break 2; }
$l61 = ($l34 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t233 = __loadF64($l61);
$t234 = F55::run($t233, $l65);
__storeF64($l61, $t234);
} while (false);
$t235 = $l22;
if ($t235) { continue 12; }
$t236 = $l37;
if ($t236) { break 9; }
$t237 = !__ltu64($l72, $l20);
if ($t237) { break 9; }
$t238 = __loadI328U($l18 + 2851);
$t239 = ($t238 !== 14);
if ($t239) { break 9; }
$t240 = __loadI328U($l18 + 2852);
$t241 = $t240;
if ($t241) { break 9; }
$t242 = __loadI328U($l18 + 2871);
$t243 = $t242;
if ($t243) { break 9; }
$t244 = __loadI328U($l18 + 2869);
$t245 = $t244;
if ($t245) { break 9; }
$t246 = __loadI328U($l18 + 2883);
$t247 = $t246;
if ($t247) { break 9; }
$t248 = __loadI328U($l18 + 2878);
$t249 = $t248;
if ($t249) { break 9; }
$t250 = __loadI64($l0 + 320);
$t251 = ($t250 !== 0);
if ($t251) { break 9; }
$t252 = __loadI64($l0 + 448);
$t253 = ($t252 !== 0);
if ($t253) { break 9; }
$t254 = __loadI64($l0 + 1512);
$l23 = $t254;
$t255 = !__ltu64($l71, $l23);
if ($t255) { break 9; }
$t256 = __loadI32($l0 + 1504);
$l62 = $t256;
$t257 = __loadI32((($l62 + (__mul32($l17, 28))) & 0xFFFFFFFF) + 4);
$l61 = $t257;
$t258 = ($l61 === 4294967295);
if ($t258) { break 9; }
$t259 = !__ltu64($l61, $l23);
if ($t259) { break 2; }
$l62 = ($l62 + (__mul32($l61, 28))) & 0xFFFFFFFF;
$t260 = __loadI32($l62 + 8);
$t261 = ($t260 !== 4294967295);
if ($t261) { break 9; }
$t262 = __loadI328U($l62 + 26);
$t263 = ($t262 !== 2);
if ($t263) { break 9; }
F189::run(($l19 + 200) & 0xFFFFFFFF, $l26, $l17);
$t264 = __loadI64($l19 + 216);
$l23 = $t264;
__storeI64($l19 + 1144, $l23);
$t265 = __loadI64($l19 + 208);
$l59 = $t265;
__storeI64($l19 + 1136, $l59);
$t266 = __loadI32($l19 + 204);
__storeI32($l19 + 1132, $t266);
$t267 = __loadI32($l19 + 200);
$l63 = $t267;
__storeI32($l19 + 1128, $l63);
$l62 = 1;
do {
do {
do {
$l81 = (int)(($l23 < -6917529027641081856));
$t268 = ((($l81) ? ((__shru64($l23, 56)) & 31) : $l59) !== 2);
if ($t268) { break 1; }
$l62 = ($l81) ? (($l19 + 1128) & 0xFFFFFFFF) : $l63;
$t269 = __loadI3216U($l62);
$t270 = ($t269 === 25716);
if ($t270) { break 2; }
$t271 = __loadI3216U($l62);
$l62 = (int)(($t271 !== 26740));
} while (false);
do {
$t272 = ($l23 < 1);
if ($t272) { break 1; }
F61::run(($l19 + 1128) & 0xFFFFFFFF);
} while (false);
$t273 = ($l62 === 0);
if ($t273) { break 2; }
break 11;
} while (false);
$t274 = ($l23 < 1);
if ($t274) { break 1; }
F61::run(($l19 + 1128) & 0xFFFFFFFF);
} while (false);
F1225::run(($l19 + 176) & 0xFFFFFFFF, $l26, $l61);
$t275 = __loadI64($l19 + 192);
$l23 = $t275;
__storeI64($l19 + 1120, $l23);
$t276 = __loadI64($l19 + 184);
__storeI64($l19 + 1112, $t276);
$t277 = __loadI64($l19 + 176);
__storeI64($l19 + 1104, $t277);
do {
do {
$t278 = F1221::run(($l19 + 1104) & 0xFFFFFFFF);
$t279 = (($t278 & 1) === 0);
if ($t279) { break 1; }
__storeI64($l19 + 1064, 0);
__storeI64($l19 + 1056, 1);
__storeI32($l19 + 1052, 0);
__storeI32($l19 + 1048, 277786);
$t280 = F210::run(($l19 + 1104) & 0xFFFFFFFF, ($l19 + 1048) & 0xFFFFFFFF);
$t281 = (($t280 & 1) === 0);
if ($t281) { break 2; }
$t282 = __loadI64($l19 + 1120);
$l23 = $t282;
} while (false);
$t283 = ($l23 < 1);
if ($t283) { break 10; }
F61::run(($l19 + 1104) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$l17 = ($l21 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t284 = __loadI32($l17);
$l63 = $t284;
$t285 = ($l63 !== 4294967295);
if ($t285) { break 1; }
$t286 = __loadI32($l18 + 1848);
$t287 = __loadI64((($l18 + 1856) & 0xFFFFFFFF));
$t288 = __loadI3216U($l18 + 2828);
$t289 = __loadI328U($l18 + 2865);
$t290 = __loadF64($l18 + 2784);
$t291 = F158::run($l1, $t286, $t287, $t288, $t289, $t290);
$l63 = $t291;
__storeI32($l17, $l63);
} while (false);
$t292 = F1709::run($l1, $l63, $l18, ($l19 + 1104) & 0xFFFFFFFF);
$l65 = $t292;
$t293 = __loadI64($l19 + 1120);
$l78 = $t293;
$t294 = __loadI64($l19 + 1112);
$l64 = (($l78 < -6917529027641081856)) ? ((__shru64($l78, 56)) & 31) : $t294;
$l80 = 0.0;
$l69 = 0;
$l59 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t295 = __loadI32($l19 + 1104);
$l81 = (int)(($l78 < -6917529027641081856));
$l61 = ($l81) ? (($l19 + 1104) & 0xFFFFFFFF) : $t295;
$l62 = ($l69 & 0xFFFFFFFF);
$l17 = ($l61 + $l62) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l59;
$t296 = ($l64 === $l23);
if ($t296) { break 2; }
$l59 = __add64($l23, 1);
$t297 = __loadI328U($l17);
$l24 = $t297;
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$t298 = ($l24 !== 32);
if ($t298) { continue 1; }
break;
}
$t299 = __ltu64($l23, $l69);
if ($t299) { break 5; }
$t300 = __loadI64($l19 + 1112);
$l78 = ($l81) ? ((__shru64($l78, 56)) & 31) : $t300;
$t301 = __ltu64($l78, $l23);
if ($t301) { break 5; }
do {
$t302 = ($l69 === $l78);
if ($t302) { break 1; }
$t303 = __loadI328S((($l61 + $l62) & 0xFFFFFFFF));
$t304 = (__s32($t303) <= __s32(4294967231));
if ($t304) { break 7; }
} while (false);
__storeI64($l19 + 1040, -5764607523034234880);
__storeI32($l19 + 1028, 0);
__storeI64($l19 + 1032, __sub64($l23, $l69));
__storeI32($l19 + 1024, ($l61 + $l62) & 0xFFFFFFFF);
$t305 = F1709::run($l1, $l63, $l18, ($l19 + 1024) & 0xFFFFFFFF);
$t306 = F55::run($l80, $t305);
$l80 = $t306;
$t307 = __loadI64($l19 + 1120);
$l78 = $t307;
$l69 = $l59;
continue 2;
} while (false);
break;
}
$t308 = ($l69 === 0);
if ($t308) { break 5; }
$t309 = __loadI64($l19 + 1112);
$l23 = ($l81) ? ((__shru64($l78, 56)) & 31) : $t309;
$t310 = !__ltu64($l23, $l69);
if ($t310) { break 6; }
F41::run(1278931429, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 496);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1278931429, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1278931429, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1278931429, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t311 = ($l78 < 1);
if ($t311) { break 1; }
F61::run(($l19 + 1104) & 0xFFFFFFFF);
} while (false);
$l82 = 0.0;
$t312 = ($l65 < (0.0));
if ($t312) { break 2; }
$t313 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l65))[1]) & 9223372036854775807));
if ($t313) { break 2; }
$l82 = (($l65 > (0.0))) ? $l65 : (0.0);
break 2;
} while (false);
do {
$t314 = ($l23 === $l69);
if ($t314) { break 1; }
$t315 = __loadI328S((($l61 + $l62) & 0xFFFFFFFF));
$t316 = (__s32($t315) <= __s32(4294967231));
if ($t316) { break 3; }
} while (false);
__storeI64($l19 + 1016, -5764607523034234880);
__storeI32($l19 + 1004, 0);
__storeI64($l19 + 1008, __sub64($l23, $l69));
__storeI32($l19 + 1000, ($l61 + $l62) & 0xFFFFFFFF);
$t317 = F1709::run($l1, $l63, $l18, ($l19 + 1000) & 0xFFFFFFFF);
$l83 = $t317;
do {
$t318 = __loadI64($l19 + 1120);
$t319 = ($t318 < 1);
if ($t319) { break 1; }
F61::run(($l19 + 1104) & 0xFFFFFFFF);
} while (false);
$t320 = F55::run($l80, $l83);
$l82 = $t320;
} while (false);
F148::run(($l19 + 960) & 0xFFFFFFFF, $l18, 0.0);
F149::run(($l19 + 920) & 0xFFFFFFFF, $l18);
F150::run(($l19 + 1072) & 0xFFFFFFFF, $l18, 0.0);
$t321 = __loadF64($l19 + 968);
$l84 = $t321;
$t322 = __loadF64($l19 + 984);
$l85 = $t322;
$t323 = __loadF64($l19 + 928);
$l86 = $t323;
$t324 = __loadF64($l19 + 944);
$l87 = $t324;
$t325 = __loadF64($l19 + 1096);
$l80 = $t325;
$t326 = __loadF64($l19 + 1080);
$l83 = $t326;
__storeI328($l30 + 16, 0);
__storeI64($l30 + 8, 0);
__storeI64($l30, 0);
$l80 = ((($l80 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l80))[1]) & 9223372036854775807))) ? (0.0) : $l80) : (0.0)) + ((($l83 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l83))[1]) & 9223372036854775807))) ? (0.0) : $l83) : (0.0));
$l83 = $l86 + ($l87 + ($l85 + $l84));
__storeF64($l19 + 600, $l80 + ($l83 + ((($l65 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l65))[1]) & 9223372036854775807))) ? (0.0) : $l65) : (0.0))));
__storeF64($l19 + 592, ($l82 + $l83) + $l80);
break 3;
} while (false);
F46::run(1278931429, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F154::run(($l19 + 592) & 0xFFFFFFFF, $l0, $l1, $l17, $l13, 1);
} while (false);
do {
do {
$t327 = $l57;
if ($t327) { break 1; }
$l65 = 0.0;
$l80 = 0.0;
do {
$l18 = $l8 & ((int)(($l16 === 0)));
$t328 = ($l18 !== 1);
if ($t328) { break 1; }
$l80 = 0.0;
$l67 = ($l10 - $l73) * (0.5);
$t329 = ($l67 < (0.0));
if ($t329) { break 1; }
$t330 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807));
if ($t330) { break 1; }
$l80 = (($l67 > (0.0))) ? $l67 : (0.0);
} while (false);
$l67 = ($l60) ? $l70 : (0.0);
do {
$l17 = $l8 & ((int)(!__ltu64((__add64($l55, 1)), $l36)));
$t331 = ($l17 !== 1);
if ($t331) { break 1; }
$l65 = 0.0;
$l66 = ($l11 - $l74) * (0.5);
$t332 = ($l66 < (0.0));
if ($t332) { break 1; }
$t333 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l66))[1]) & 9223372036854775807));
if ($t333) { break 1; }
$l65 = (($l66 > (0.0))) ? $l66 : (0.0);
} while (false);
$l70 = 0.0;
$t334 = __loadF64($l19 + 592);
$l66 = $t334 - $l67;
$l80 = $l80 + ((($l66 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l66))[1]) & 9223372036854775807))) ? (0.0) : $l66) : (0.0));
$l66 = 0.0;
do {
$t335 = ($l18 === 0);
if ($t335) { break 1; }
$l66 = 0.0;
$l73 = ($l10 - $l73) * (0.5);
$t336 = ($l73 < (0.0));
if ($t336) { break 1; }
$t337 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l73))[1]) & 9223372036854775807));
if ($t337) { break 1; }
$l66 = (($l73 > (0.0))) ? $l73 : (0.0);
} while (false);
$l65 = $l65 + $l80;
do {
$t338 = ($l17 === 0);
if ($t338) { break 1; }
$l70 = 0.0;
$l73 = ($l11 - $l74) * (0.5);
$t339 = ($l73 < (0.0));
if ($t339) { break 1; }
$t340 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l73))[1]) & 9223372036854775807));
if ($t340) { break 1; }
$l70 = (($l73 > (0.0))) ? $l73 : (0.0);
} while (false);
$t341 = __loadF64($l19 + 600);
$t342 = F55::run($l65, $l70 + ($l66 + ($t341 - $l67)));
$l67 = $t342;
break 2;
} while (false);
$t343 = __loadF64($l19 + 592);
$l65 = $l67 + ($t343 - $l66);
$l65 = (($l65 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l65))[1]) & 9223372036854775807))) ? (0.0) : $l65) : (0.0);
$t344 = __loadF64($l19 + 600);
$t345 = F55::run($l65, $l67 + ($t344 - $l66));
$l67 = $t345;
} while (false);
do {
$t346 = ($l56 === 0);
if ($t346) { break 1; }
$t347 = F55::run($l65, $l68);
$l65 = $t347;
$t348 = F55::run($l67, $l68);
$l67 = $t348;
} while (false);
do {
$t349 = ($l58 === 0);
if ($t349) { break 1; }
$t350 = F55::run($l65, $l79);
$t351 = F54::run($l67, $t350);
$l67 = $t351;
} while (false);
$l17 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l18 = ($l33 + $l17) & 0xFFFFFFFF;
$t352 = __loadF64($l18);
$t353 = F55::run($t352, $l65);
__storeF64($l18, $t353);
do {
$t354 = !__ltu64($l55, $l32);
if ($t354) { break 1; }
$l18 = ($l31 + $l17) & 0xFFFFFFFF;
$t355 = __loadF64($l18);
$t356 = F55::run($t355, $l67);
__storeF64($l18, $t356);
continue 3;
} while (false);
F41::run(928337649, 754);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l18 = ($l33 + $l17) & 0xFFFFFFFF;
$t357 = __loadF64($l18);
$t358 = F55::run($t357, $l67);
__storeF64($l18, $t358);
do {
$t359 = !__ltu64($l55, $l32);
if ($t359) { break 1; }
$l18 = ($l31 + $l17) & 0xFFFFFFFF;
$t360 = __loadF64($l18);
$t361 = __loadF64($l19 + 672);
$t362 = F55::run($l67, $t361);
$t363 = F55::run($t360, $t362);
__storeF64($l18, $t363);
continue 2;
} while (false);
break;
}
F41::run(928337649, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l23 = __add64($l41, $l45);
$t364 = __ltu64($l23, $l41);
if ($t364) { break 1; }
$l41 = $l23;
continue 5;
} while (false);
F38::run(928337649, 761);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l48 = __add64($l48, -1);
$l49 = __add64($l49, 1);
$l23 = $l51;
continue 1;
}
} while (false);
break;
}
$t365 = ($l20 === 0);
if ($t365) { break 2; }
} while (false);
F70::run($l21);
} while (false);
do {
do {
do {
$t366 = ($l39 === 0);
if ($t366) { break 1; }
$l64 = (__ltu64(1, $l44)) ? $l44 : 1;
$l16 = $l38;
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t367 = ($l23 !== $l64);
if ($t367) { break 1; }
$t368 = __loadI32($l15);
$l2 = $t368;
$t369 = __loadI64($l15 + 8);
$l69 = $t369;
$l57 = $l9 & 1;
$l64 = 0;
break 2;
} while (false);
$l18 = ($l38 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t370 = __loadI3216U($l18 + 20);
$l2 = $t370;
$t371 = __loadI32($l18 + 16);
$l24 = $t371;
$t372 = __loadI64($l18);
$l55 = $t372;
$t373 = __loadI64($l18 + 8);
$l59 = $t373;
$t374 = __loadI64($l18 + 30);
__storeI64($l19 + 568, $t374);
$t375 = __loadI64($l18 + 38);
__storeI64($l19 + 576, $t375);
$t376 = __loadI3216U($l18 + 46);
__storeI3216($l19 + 584, $t376);
$t377 = __loadI64($l18 + 22);
__storeI64($l19 + 560, $t377);
$l54 = __add64($l23, 1);
$l57 = ($l59 & 0xFFFFFFFF);
$l56 = ($l55 & 0xFFFFFFFF);
$l58 = ((__shru64($l59, 32)) & 0xFFFFFFFF);
$l60 = ((__shru64($l55, 32)) & 0xFFFFFFFF);
$l17 = $l2 & 65535;
$l18 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t378 = (((int)(($l23 === 0))) === 0);
if ($t378) { break 1; }
$l23 = 0;
break 4;
} while (false);
$t379 = __loadI3216U((($l18 + 20) & 0xFFFFFFFF));
$t380 = ($t379 <= $l17);
if ($t380) { break 3; }
__copy($__bloodpdfEngineM, ($l18 + 48) & 0xFFFFFFFF, $l18, 48);
$l23 = __add64($l23, -1);
$l18 = ($l18 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
} while (false);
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
$t381 = ($l64 !== $l44);
if ($t381) { break 1; }
$t382 = __loadI32($l14);
$l61 = $t382;
$t383 = __loadI64($l14 + 8);
$l50 = $t383;
$l63 = $l8 & 1;
$l75 = 0;
break 2;
} while (false);
$l18 = 0;
do {
$t384 = __loadI64($l0 + 1344);
$l17 = ($l38 + (__mul32((($l64 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t385 = __loadI32($l17);
$l16 = $t385;
$t386 = !__ltu64($l16, $t384);
if ($t386) { break 1; }
$t387 = __loadI32($l0 + 1336);
$t388 = __loadI32((($t387 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t388;
} while (false);
$t389 = __loadI64($l0 + 264);
$t390 = __ltu64($l18, $t389);
if ($t390) { break 2; }
F41::run(928337649, 850);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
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
$t391 = ($l75 === $l44);
if ($t391) { break 1; }
$l17 = 0;
do {
$t392 = __loadI64($l0 + 1344);
$l18 = ($l38 + (__mul32((($l75 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t393 = __loadI32($l18);
$l62 = $t393;
$t394 = !__ltu64($l62, $t392);
if ($t394) { break 1; }
$t395 = __loadI32($l0 + 1336);
$t396 = __loadI32((($t395 + (($l62 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t396;
} while (false);
$t397 = __loadI64($l0 + 264);
$t398 = __ltu64($l17, $t397);
if ($t398) { break 2; }
F41::run(928337649, 1043);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t399 = (((int)(($l43 === 0))) === 0);
if ($t399) { break 21; }
break 22;
} while (false);
$t400 = __loadI6416U($l18 + 20);
$t401 = __loadI32($l18 + 4);
$l2 = $t401;
$l55 = $l2;
$l23 = __add64($t400, $l55);
$l69 = (__ltu64($l23, $l36)) ? $l23 : $l36;
$t402 = __loadI64($l18 + 40);
$l23 = $t402;
$t403 = __loadI64($l18 + 32);
$l52 = $t403;
$t404 = __loadI32($l0 + 256);
$l60 = ($t404 + (__mul32($l17, 2936))) & 0xFFFFFFFF;
F148::run(($l19 + 528) & 0xFFFFFFFF, $l60, $l6);
$t405 = __loadF64($l60 + 2568);
$t406 = __loadI328U((($l60 + 2580) & 0xFFFFFFFF));
$t407 = F944::run($t405, $t406);
$t408 = __loadF64($l60 + 2536);
$t409 = __loadI328U((($l60 + 2548) & 0xFFFFFFFF));
$t410 = F944::run($t408, $t409);
$l66 = $t407 + $t410;
$l18 = 0;
$l73 = 0.0;
do {
do {
$t411 = $l63;
if ($t411) { break 1; }
$l79 = 0.0;
$l67 = $l66;
break 2;
} while (false);
$l79 = $l66 * (0.5);
do {
$t412 = __loadI328U($l12);
$t413 = $t412;
if ($t413) { break 1; }
$l67 = $l79;
break 2;
} while (false);
do {
$l23 = __add64($l52, $l23);
$t414 = !__ltu64($l23, $l52);
if ($t414) { break 1; }
F38::run(928337649, 1085);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t415 = __loadI64($l12 + 64);
$l59 = $t415;
$l53 = __add64($l59, 1);
$t416 = ($l53 === 0);
if ($t416) { break 1; }
$t417 = __loadI64($l12 + 56);
$l54 = $t417;
$l23 = (__ltu64($l23, $l54)) ? $l23 : $l54;
$l64 = (__ltu64($l23, $l52)) ? $l52 : $l23;
$l65 = 0.0;
$l23 = $l52;
$l67 = 0.0;
break 2;
} while (false);
F38::run(928337649, 1092);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t418 = ($l64 === $l23);
if ($t418) { break 2; }
do {
$t419 = __ltu64($l59, $l55);
if ($t419) { break 1; }
F19::run(($l19 + 112) & 0xFFFFFFFF, $l23, 0, $l53, 0);
$t420 = __loadI64($l19 + 120);
$t421 = (((int)(($t420 === 0))) === 0);
if ($t421) { break 13; }
$t422 = __loadI64($l19 + 112);
$l78 = $t422;
$l54 = __add64($l78, $l55);
$t423 = __ltu64($l54, $l78);
if ($t423) { break 12; }
$t424 = __loadI64($l12 + 40);
$t425 = !__ltu64($l54, $t424);
if ($t425) { break 11; }
$t426 = __loadI32($l12 + 32);
$t427 = F943::run(($t426 + (__mul32((($l54 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t428 = F55::run($l67, $t427);
$l67 = $t428;
} while (false);
$l23 = __add64($l23, 1);
$t429 = __ltu64($l59, $l69);
if ($t429) { continue 1; }
F19::run(($l19 + 96) & 0xFFFFFFFF, $l52, 0, $l53, 0);
$t430 = __loadI64($l19 + 104);
$t431 = (((int)(($t430 === 0))) === 0);
if ($t431) { break 9; }
$t432 = __loadI64($l19 + 96);
$l78 = $t432;
$l54 = __add64($l78, $l69);
$t433 = __ltu64($l54, $l78);
if ($t433) { break 8; }
$t434 = __loadI64($l12 + 40);
$t435 = !__ltu64($l54, $t434);
if ($t435) { break 7; }
$t436 = __loadI32($l12 + 32);
$t437 = F943::run(($t436 + (__mul32((($l54 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t438 = F55::run($l65, $t437);
$l65 = $t438;
$l52 = $l23;
continue 1;
}
} while (false);
$l67 = ($l65 + $l67) * (0.5);
$l18 = 1;
} while (false);
$t439 = __loadF64($l19 + 536);
$l65 = $t439;
$t440 = __loadF64($l19 + 552);
$l68 = $t440;
do {
$t441 = !__ltu64((__add64($l55, 1)), $l69);
if ($t441) { break 1; }
$l23 = __sub64($l69, $l55);
$l59 = __add64($l23, -1);
$t442 = __ltu64($l23, $l59);
if ($t442) { break 4; }
$l73 = $l7 * (__u64tof($l59));
} while (false);
$l75 = __add64($l75, 1);
$l74 = $l67 + ($l68 + $l65);
do {
do {
$t443 = (($l9 & 1) === 0);
if ($t443) { break 1; }
$t444 = __loadI328U($l60 + 1336);
$t445 = ($t444 === 2);
if ($t445) { continue 3; }
F197::run(($l19 + 32) & 0xFFFFFFFF, ($l60 + 1320) & 0xFFFFFFFF, $l6);
do {
do {
$t446 = __loadI64($l19 + 32);
$t447 = ($t446 !== 1);
if ($t447) { break 1; }
$t448 = __loadI64($l19 + 40);
$l23 = $t448;
break 2;
} while (false);
__storeI64($l19 + 440, 5);
__storeI32($l19 + 436, 0);
__storeI32($l19 + 432, 269094);
__storeI64($l19 + 448, 0);
F1708::run(($l19 + 16) & 0xFFFFFFFF, $l26, $l62, ($l19 + 432) & 0xFFFFFFFF);
$t449 = __loadI64($l19 + 16);
$t450 = ($t449 !== 0);
if ($t450) { continue 4; }
__storeI64($l19 + 424, 0);
__storeI64($l19 + 416, 5);
__storeI32($l19 + 412, 0);
__storeI32($l19 + 408, 269094);
F1199::run($l19, $l26, $l62, ($l19 + 408) & 0xFFFFFFFF);
$t451 = __loadI64($l19);
$t452 = ($t451 !== 1);
if ($t452) { continue 4; }
$t453 = __loadI64($l19 + 8);
$l23 = $t453;
} while (false);
do {
do {
$l54 = __sub64($l69, $l55);
$t454 = __ltu64($l69, $l54);
if ($t454) { break 1; }
$l67 = \unpack('e', \pack('q', $l23))[1];
$t455 = __loadI328U($l60 + 2853);
$l67 = (($t455) ? $l67 : ($l74 + $l67)) - $l73;
$l67 = (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0);
$t456 = (((int)(($l54 === 0))) === 0);
if ($t456) { break 2; }
continue 5;
} while (false);
F38::run(928337649, 1258);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l59 = (__ltu64($l55, $l50)) ? $l50 : $l55;
$l23 = (__ltu64($l55, $l69)) ? $l69 : $l55;
$l18 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l67 = __fdiv($l67, (__u64tof($l54)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t457 = ($l23 === $l55);
if ($t457) { continue 4; }
$t458 = ($l59 === $l55);
if ($t458) { break 5; }
do {
$t459 = __loadI328U((($l61 + $l18) & 0xFFFFFFFF));
$t460 = $t459;
if ($t460) { break 1; }
$t461 = __loadI64($l15 + 8);
$l54 = $t461;
$t462 = !__ltu64($l55, $l54);
if ($t462) { break 4; }
$t463 = __loadI32($l15);
$l17 = $t463;
$t464 = __loadI328U((($l17 + $l18) & 0xFFFFFFFF));
$t465 = $t464;
if ($t465) { break 1; }
do {
$t466 = __loadI64($l15 + 16);
$t467 = ($t466 !== 0);
if ($t467) { break 1; }
__storeI64($l19 + 752, 0);
__storeI64($l19 + 768, 0);
__storeI64($l19 + 760, $l54);
__storeI32($l19 + 752, $l17);
F947::run(($l19 + 752) & 0xFFFFFFFF, $l54, $l54, 1856675299);
$t468 = __loadI32($l19 + 752);
$l17 = $t468;
__storeI32($l15, $l17);
$t469 = __loadI64($l19 + 760);
__storeI64($l15 + 8, $t469);
$t470 = __loadI64($l19 + 768);
__storeI64($l15 + 16, $t470);
} while (false);
$l17 = ($l17 + $l18) & 0xFFFFFFFF;
__storeI64($l17, 1);
__storeF64((($l17 + 8) & 0xFFFFFFFF), $l67);
} while (false);
$l55 = __add64($l55, 1);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F154::run(($l19 + 960) & 0xFFFFFFFF, $l0, $l1, $l62, $l13, 1);
$l70 = 0.0;
$l54 = (__ltu64($l55, $l50)) ? $l50 : $l55;
$l64 = (__ltu64($l55, $l32)) ? $l32 : $l55;
$l22 = (int)(__ltu64($l55, $l69));
$l59 = ($l22) ? $l69 : $l55;
$t471 = __loadF64($l19 + 960);
$l66 = ($l18) ? ($l66 - $l67) : $l79;
$l67 = ($t471 - $l66) - $l73;
$l80 = (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0);
$t472 = __loadF64($l19 + 968);
$t473 = F55::run($l80, ($t472 - $l66) - $l73);
$l11 = $t473;
$t474 = __loadI64($l15 + 8);
$l78 = $t474;
$l52 = 0;
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l56 = ($l33 + $l18) & 0xFFFFFFFF;
$l17 = $l56;
$l14 = ($l31 + $l18) & 0xFFFFFFFF;
$l16 = $l14;
$l58 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l24 = ($l61 + $l58) & 0xFFFFFFFF;
$l18 = $l24;
$t475 = __loadI32($l15);
$l57 = ($t475 + $l58) & 0xFFFFFFFF;
$l2 = $l57;
$l23 = $l55;
$l53 = 0;
$l68 = 0.0;
$l65 = 0.0;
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
$t476 = ($l59 === $l23);
if ($t476) { break 1; }
$t477 = ($l64 === $l23);
if ($t477) { break 2; }
$t478 = ($l54 === $l23);
if ($t478) { break 3; }
$t479 = __loadF64($l17);
$l67 = $t479;
$t480 = __loadF64($l16);
$l66 = $t480;
do {
$t481 = __loadI328U($l18);
$t482 = ($t481 !== 1);
if ($t482) { break 1; }
$t483 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$t484 = F55::run($l67, $l6 * (__fdiv($t483, (100.0))));
$l79 = $t484;
break 13;
} while (false);
do {
$t485 = __ltu64($l23, $l78);
if ($t485) { break 1; }
F41::run(928337649, 1369);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t486 = __loadI328U($l2);
$t487 = ($t486 === 1);
if ($t487) { break 11; }
$l53 = __add64($l53, 1);
$l79 = $l66;
break 12;
} while (false);
$t488 = (((int)(($l80 > $l65))) === 0);
if ($t488) { break 8; }
do {
$t489 = ($l53 === 0);
if ($t489) { break 1; }
$l67 = __fdiv(($l80 - $l65), (__u64tof($l53)));
$l18 = $l24;
$l17 = $l57;
$l23 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t490 = ($l59 === $l23);
if ($t490) { break 10; }
$t491 = ($l54 === $l23);
if ($t491) { break 5; }
do {
$t492 = __loadI328U($l18);
$t493 = $t492;
if ($t493) { break 1; }
$t494 = !__ltu64($l23, $l78);
if ($t494) { break 7; }
$t495 = __loadI328U($l17);
$t496 = $t495;
if ($t496) { break 1; }
$t497 = __loadF64($l56);
__storeF64($l56, $l67 + $t497);
} while (false);
$l23 = __add64($l23, 1);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l17 = ($l17 + 16) & 0xFFFFFFFF;
$l56 = ($l56 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t498 = ($l52 === 0);
if ($t498) { break 7; }
$l67 = __fdiv(($l80 - $l65), (__u64tof($l52)));
$l18 = $l24;
$l17 = $l57;
$l23 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t499 = ($l59 === $l23);
if ($t499) { break 9; }
$t500 = ($l54 === $l23);
if ($t500) { break 6; }
do {
$t501 = __loadI328U($l18);
$t502 = $t501;
if ($t502) { break 1; }
$t503 = !__ltu64($l23, $l78);
if ($t503) { break 8; }
$t504 = __loadI328U($l17);
$t505 = ($t504 === 0);
if ($t505) { break 1; }
$t506 = __loadF64($l56);
__storeF64($l56, $l67 + $t506);
} while (false);
$l23 = __add64($l23, 1);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l17 = ($l17 + 16) & 0xFFFFFFFF;
$l56 = ($l56 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(928337649, 1346);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1351);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1421);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1425);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1455);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1458);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t507 = $l22;
if ($t507) { break 1; }
$l18 = 0;
break 3;
} while (false);
$l23 = __sub64($l69, $l55);
$l67 = __fdiv(($l80 - $l65), (__u64tof($l23)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t508 = ($l23 === 0);
if ($t508) { break 2; }
$t509 = __loadF64($l56);
__storeF64($l56, $l67 + $t509);
$l23 = __add64($l23, -1);
$l56 = ($l56 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l18 = (int)(($l53 !== 0));
$t510 = ($l53 === 0);
if ($t510) { break 1; }
$t511 = (((int)(($l11 > $l68))) === 0);
if ($t511) { break 1; }
$l67 = __fdiv(($l11 - $l68), (__u64tof($l53)));
$l18 = $l14;
$l23 = $l55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t512 = ($l59 !== $l23);
if ($t512) { break 1; }
$l18 = 1;
break 3;
} while (false);
do {
do {
do {
$t513 = ($l54 === $l23);
if ($t513) { break 1; }
$t514 = __loadI328U($l24);
$t515 = $t514;
if ($t515) { break 3; }
do {
$t516 = __ltu64($l23, $l78);
if ($t516) { break 1; }
F41::run(928337649, 1524);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t517 = __loadI328U($l57);
$t518 = $t517;
if ($t518) { break 3; }
$t519 = __ltu64($l23, $l32);
if ($t519) { break 2; }
F41::run(928337649, 1532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t520 = __loadF64($l18);
__storeF64($l18, $l67 + $t520);
} while (false);
$l23 = __add64($l23, 1);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l57 = ($l57 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t521 = __loadI328U($l60 + 1336);
$t522 = ($t521 === 2);
if ($t522) { continue 5; }
F197::run(($l19 + 80) & 0xFFFFFFFF, ($l60 + 1320) & 0xFFFFFFFF, $l6);
do {
do {
$t523 = __loadI64($l19 + 80);
$t524 = ($t523 !== 1);
if ($t524) { break 1; }
$t525 = __loadI64($l19 + 88);
$l23 = $t525;
break 2;
} while (false);
__storeI64($l19 + 392, 5);
__storeI32($l19 + 388, 0);
__storeI32($l19 + 384, 269094);
__storeI64($l19 + 400, 0);
F1708::run(($l19 + 64) & 0xFFFFFFFF, $l26, $l62, ($l19 + 384) & 0xFFFFFFFF);
$t526 = __loadI64($l19 + 64);
$t527 = ($t526 !== 0);
if ($t527) { continue 6; }
__storeI64($l19 + 376, 0);
__storeI64($l19 + 368, 5);
__storeI32($l19 + 364, 0);
__storeI32($l19 + 360, 269094);
F1199::run(($l19 + 48) & 0xFFFFFFFF, $l26, $l62, ($l19 + 360) & 0xFFFFFFFF);
$t528 = __loadI64($l19 + 48);
$t529 = ($t528 !== 1);
if ($t529) { continue 6; }
$t530 = __loadI64($l19 + 56);
$l23 = $t530;
} while (false);
$l67 = \unpack('e', \pack('q', $l23))[1];
$t531 = __loadI328U($l60 + 2853);
$l67 = (($t531) ? $l67 : ($l74 + $l67)) - $l73;
$l67 = (($l67 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l67))[1]) & 9223372036854775807))) ? (0.0) : $l67) : (0.0);
$t532 = (((int)(($l67 > ($l70 + (0.001))))) === 0);
if ($t532) { continue 5; }
do {
$t533 = ($l18 === 0);
if ($t533) { break 1; }
$l66 = __fdiv(($l67 - $l70), (__u64tof($l53)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t534 = ($l59 === $l55);
if ($t534) { continue 7; }
do {
do {
do {
$t535 = ($l54 === $l55);
if ($t535) { break 1; }
$t536 = __loadI328U((($l61 + $l58) & 0xFFFFFFFF));
$t537 = $t536;
if ($t537) { break 3; }
do {
$t538 = __loadI64($l15 + 8);
$l23 = $t538;
$t539 = __ltu64($l55, $l23);
if ($t539) { break 1; }
F41::run(928337649, 1626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t540 = __loadI32($l15);
$l18 = $t540;
$t541 = __loadI328U((($l18 + $l58) & 0xFFFFFFFF));
$t542 = $t541;
if ($t542) { break 3; }
$t543 = __ltu64($l55, $l32);
if ($t543) { break 2; }
F41::run(928337649, 1635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1622);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t544 = __loadF64($l14);
$l67 = $l66 + $t544;
do {
$t545 = __loadI64($l15 + 16);
$t546 = ($t545 !== 0);
if ($t546) { break 1; }
__storeI64($l19 + 728, 0);
__storeI64($l19 + 744, 0);
__storeI64($l19 + 736, $l23);
__storeI32($l19 + 728, $l18);
F947::run(($l19 + 728) & 0xFFFFFFFF, $l23, $l23, 1856675299);
$t547 = __loadI32($l19 + 728);
$l18 = $t547;
__storeI32($l15, $l18);
$t548 = __loadI64($l19 + 736);
__storeI64($l15 + 8, $t548);
$t549 = __loadI64($l19 + 744);
__storeI64($l15 + 16, $t549);
} while (false);
$l18 = ($l18 + $l58) & 0xFFFFFFFF;
__storeI64($l18, 1);
__storeF64((($l18 + 8) & 0xFFFFFFFF), $l67);
} while (false);
$l55 = __add64($l55, 1);
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l58 = ($l58 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t550 = ($l52 === 0);
if ($t550) { continue 5; }
$l66 = __fdiv(($l67 - $l70), (__u64tof($l52)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t551 = ($l59 === $l55);
if ($t551) { continue 6; }
do {
do {
do {
do {
$t552 = ($l54 === $l55);
if ($t552) { break 1; }
$t553 = __loadI328U((($l61 + $l58) & 0xFFFFFFFF));
$t554 = $t553;
if ($t554) { break 4; }
do {
$t555 = __loadI64($l15 + 8);
$l23 = $t555;
$t556 = __ltu64($l55, $l23);
if ($t556) { break 1; }
F41::run(928337649, 1661);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t557 = __loadI32($l15);
$l18 = $t557;
$l17 = ($l18 + $l58) & 0xFFFFFFFF;
$t558 = __loadI328U($l17);
$t559 = ($t558 !== 1);
if ($t559) { break 4; }
$t560 = __loadF64((($l17 + 8) & 0xFFFFFFFF));
$l67 = $l66 + $t560;
$t561 = __loadI64($l15 + 16);
$t562 = ($t561 === 0);
if ($t562) { break 2; }
break 3;
} while (false);
F41::run(928337649, 1656);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l19 + 704, 0);
__storeI64($l19 + 720, 0);
__storeI64($l19 + 712, $l23);
__storeI32($l19 + 704, $l18);
F947::run(($l19 + 704) & 0xFFFFFFFF, $l23, $l23, 1856675299);
$t563 = __loadI32($l19 + 704);
$l18 = $t563;
__storeI32($l15, $l18);
$t564 = __loadI64($l19 + 712);
__storeI64($l15 + 8, $t564);
$t565 = __loadI64($l19 + 720);
__storeI64($l15 + 16, $t565);
} while (false);
$l18 = ($l18 + $l58) & 0xFFFFFFFF;
__storeI64($l18, 1);
__storeF64((($l18 + 8) & 0xFFFFFFFF), $l67);
} while (false);
$l55 = __add64($l55, 1);
$l58 = ($l58 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l52 = __add64($l52, 1);
$t566 = __loadF64((($l2 + 8) & 0xFFFFFFFF));
$t567 = F55::run($l67, $t566);
$l79 = $t567;
} while (false);
$l65 = $l65 + $l67;
$l68 = $l68 + $l66;
$l23 = __add64($l23, 1);
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l70 = $l70 + $l79;
continue 1;
}
} while (false);
break;
}
F41::run(928337649, 1279);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 1186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 1134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 1135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 1112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 1116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(928337649, 1117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t568 = __loadI6416U($l17 + 20);
$t569 = __loadI32($l17 + 4);
$l24 = $t569;
$l23 = $l24;
$l55 = __add64($t568, $l23);
$l55 = (__ltu64($l55, $l36)) ? $l55 : $l36;
$l64 = __add64($l64, 1);
do {
do {
do {
$t570 = __loadI32($l0 + 256);
$l18 = ($t570 + (__mul32($l18, 2936))) & 0xFFFFFFFF;
$t571 = __loadI328U((($l18 + 1336) & 0xFFFFFFFF));
$t572 = $t571;
if ($t572 === 0) { break 2; } elseif ($t572 === 1) { continue 4; } elseif ($t572 === 2) { break 1; } else { continue 4; }
} while (false);
$t573 = __loadF64($l18 + 1328);
$l65 = $t573;
$t574 = ($l65 > (0.0));
if ($t574) { break 2; }
continue 3;
} while (false);
__storeI64($l19 + 472, 0);
__storeI64($l19 + 464, 5);
__storeI32($l19 + 460, 0);
__storeI32($l19 + 456, 269094);
F1708::run(($l19 + 136) & 0xFFFFFFFF, $l26, $l16, ($l19 + 456) & 0xFFFFFFFF);
$t575 = __loadI64($l19 + 136);
$t576 = ($t575 !== 1);
if ($t576) { continue 2; }
$t577 = __loadF64($l19 + 144);
$l65 = $t577;
} while (false);
do {
do {
do {
$t578 = $l57;
if ($t578) { break 1; }
$l59 = (__ltu64($l23, $l55)) ? $l55 : $l23;
$t579 = __loadI64($l14 + 8);
$l55 = $t579;
$l54 = (__ltu64($l23, $l55)) ? $l55 : $l23;
$t580 = __loadI32($l14);
$l16 = $t580;
$l78 = 0;
$l66 = 0.0;
$l55 = $l23;
$l67 = 0.0;
break 2;
} while (false);
$l59 = __sub64($l55, $l23);
$t581 = __ltu64($l55, $l59);
if ($t581) { break 2; }
$t582 = ($l59 === 0);
if ($t582) { continue 3; }
$l55 = (__ltu64($l23, $l55)) ? $l55 : $l23;
$l18 = ($l24 << (4 & 31)) & 0xFFFFFFFF;
$l67 = __fdiv($l65, (__u64tof($l59)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t583 = ($l55 === $l23);
if ($t583) { continue 4; }
$t584 = __loadI64($l14 + 8);
$l59 = $t584;
$t585 = !__ltu64($l23, $l59);
if ($t585) { break 5; }
do {
$t586 = __loadI32($l14);
$l17 = $t586;
$t587 = __loadI328U((($l17 + $l18) & 0xFFFFFFFF));
$t588 = $t587;
if ($t588) { break 1; }
$t589 = !__ltu64($l23, $l69);
if ($t589) { break 7; }
$t590 = __loadI328U((($l2 + $l18) & 0xFFFFFFFF));
$t591 = $t590;
if ($t591) { break 1; }
do {
$t592 = __loadI64($l14 + 16);
$t593 = ($t592 !== 0);
if ($t593) { break 1; }
__storeI64($l19 + 800, 0);
__storeI64($l19 + 816, 0);
__storeI64($l19 + 808, $l59);
__storeI32($l19 + 800, $l17);
F947::run(($l19 + 800) & 0xFFFFFFFF, $l59, $l59, 1856675299);
$t594 = __loadI32($l19 + 800);
$l17 = $t594;
__storeI32($l14, $l17);
$t595 = __loadI64($l19 + 808);
__storeI64($l14 + 8, $t595);
$t596 = __loadI64($l19 + 816);
__storeI64($l14 + 16, $t596);
} while (false);
$l17 = ($l17 + $l18) & 0xFFFFFFFF;
__storeI64($l17, 1);
__storeF64((($l17 + 8) & 0xFFFFFFFF), $l67);
} while (false);
$l23 = __add64($l23, 1);
$l18 = ($l18 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = ($l55 & 0xFFFFFFFF);
$l18 = ($l16 + (($l17 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t597 = ($l59 === $l55);
if ($t597) { break 3; }
$t598 = ($l54 === $l55);
if ($t598) { break 8; }
do {
$t599 = __loadI328U($l18);
$t600 = ($t599 !== 1);
if ($t600) { break 1; }
$l55 = __add64($l55, 1);
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$t601 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$l67 = $l67 + $t601;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t602 = !__ltu64($l55, $l32);
if ($t602) { break 1; }
$l55 = __add64($l55, 1);
$l78 = __add64($l78, 1);
$t603 = __loadF64((($l31 + (($l17 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l66 = $l66 + $t603;
continue 2;
} while (false);
break;
}
F41::run(928337649, 954);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t604 = (((int)(($l65 > ($l67 + (0.001))))) === 0);
if ($t604) { continue 2; }
$t605 = ($l78 === 0);
if ($t605) { continue 2; }
$l18 = ($l24 << (4 & 31)) & 0xFFFFFFFF;
$l17 = ($l31 + (($l24 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l68 = $l65 - $l67;
$l65 = __fdiv($l68, (__u64tof($l78)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t606 = ($l59 === $l23);
if ($t606) { continue 3; }
$t607 = __loadI64($l14 + 8);
$l55 = $t607;
$t608 = !__ltu64($l23, $l55);
if ($t608) { break 7; }
do {
$t609 = __loadI32($l14);
$l16 = $t609;
$t610 = __loadI328U((($l16 + $l18) & 0xFFFFFFFF));
$t611 = $t610;
if ($t611) { break 1; }
$l67 = $l65;
do {
$t612 = (((int)(($l66 > (0.001)))) === 0);
if ($t612) { break 1; }
$t613 = !__ltu64($l23, $l32);
if ($t613) { break 10; }
$t614 = __loadF64($l17);
$l67 = $l68 * (__fdiv($t614, $l66));
} while (false);
do {
$t615 = __loadI64($l14 + 16);
$t616 = ($t615 !== 0);
if ($t616) { break 1; }
__storeI64($l19 + 776, 0);
__storeI64($l19 + 792, 0);
__storeI64($l19 + 784, $l55);
__storeI32($l19 + 776, $l16);
F947::run(($l19 + 776) & 0xFFFFFFFF, $l55, $l55, 1856675299);
$t617 = __loadI32($l19 + 776);
$l16 = $t617;
__storeI32($l14, $l16);
$t618 = __loadI64($l19 + 784);
__storeI64($l14 + 8, $t618);
$t619 = __loadI64($l19 + 792);
__storeI64($l14 + 16, $t619);
} while (false);
$l16 = ($l16 + $l18) & 0xFFFFFFFF;
__storeI64($l16, 1);
__storeF64((($l16 + 8) & 0xFFFFFFFF), $l67);
} while (false);
$l23 = __add64($l23, 1);
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F38::run(928337649, 891);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 912);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 936);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 976);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(928337649, 987);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = ($l38 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI3216($l18 + 20, $l2);
__storeI32($l18 + 16, $l24);
__storeI64($l18, $l56 | ($l60 << (32 & 63)));
__storeI64($l18 + 8, $l57 | ($l58 << (32 & 63)));
$t620 = __loadI64($l19 + 560);
__storeI64($l18 + 22, $t620);
$t621 = __loadI64($l19 + 568);
__storeI64($l18 + 30, $t621);
$t622 = __loadI64($l19 + 576);
__storeI64($l18 + 38, $t622);
$t623 = __loadI3216U($l19 + 584);
__storeI3216($l18 + 46, $t623);
$l16 = ($l16 + 48) & 0xFFFFFFFF;
$l23 = $l54;
continue 1;
}
} while (false);
$t624 = ($l43 === 0);
if ($t624) { break 2; }
} while (false);
F70::run($l38);
} while (false);
$__bloodpdfEngineG0 = ($l19 + 1152) & 0xFFFFFFFF;
}
}
