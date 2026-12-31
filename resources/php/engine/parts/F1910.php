<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1910 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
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
$l51 = 0.0;
$l52 = 0;
$l53 = 0.0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0.0;
$l70 = 0.0;
$l71 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 1968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
__fill($__bloodpdfEngineM, ($l17 + 1033) & 0xFFFFFFFF, 0, 111);
__fill($__bloodpdfEngineM, ($l17 + 922) & 0xFFFFFFFF, 0, 111);
do {
do {
$t0 = __loadI64($l1 + 8);
$l18 = $t0;
$t1 = (((int)(($l18 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l1);
$t3 = __loadI64($l1 + 8);
$t4 = __loadI64($l1 + 16);
F142::run($t2, $t3, $t4);
$l3 = 0.0;
break 2;
} while (false);
$t5 = __loadI32($l0 + 256);
$l19 = $t5;
$t6 = __loadI64($l0 + 264);
$l20 = $t6;
$l21 = (($l20 === 0)) ? 437376 : $l19;
$l22 = ($l0 + 1880) & 0xFFFFFFFF;
$t7 = __loadI32($l0 + 2008);
$l23 = $t7;
$t8 = __loadI64($l0 + 2016);
$l24 = $t8;
$t9 = __loadI32($l1);
$l25 = $t9;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l26 === $l18);
if ($t10) { break 2; }
$l30 = ($l25 + (__mul32((($l26 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t11 = __loadF64($l30 + 24);
$l31 = $t11;
$l32 = ($l30 + 88) & 0xFFFFFFFF;
$t12 = __loadI32($l32);
F233::run(($l17 + 1392) & 0xFFFFFFFF, $t12, $l22);
do {
do {
$t13 = F1911::run($l30, $l21, $l20);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 1; }
$t15 = __loadI32($l32);
$l32 = $t15;
$t16 = !__ltu64($l32, $l24);
if ($t16) { break 6; }
$t17 = __loadI64($l30 + 40);
$l33 = $t17;
$t18 = ($l33 === 0);
if ($t18) { break 5; }
$l32 = ($l23 + (__mul32($l32, 96))) & 0xFFFFFFFF;
$t19 = __loadF64($l32 + 64);
$t20 = __loadF64($l32 + 32);
$t21 = __loadI32($l30 + 32);
$l30 = ($t21 + 24) & 0xFFFFFFFF;
$t22 = __loadF64($l30);
$t23 = F55::run($l28, ($t19 + $t20) + $t22);
$l28 = $t23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l33 === 0);
if ($t24) { break 3; }
$l33 = __add64($l33, -1);
$t25 = __loadF64($l30);
$t26 = F55::run($l28, $t25);
$l28 = $t26;
$l30 = ($l30 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t27 = F55::run($l28, $l31);
$l28 = $t27;
} while (false);
$t28 = __loadF64($l17 + 1392);
$l34 = $t28;
do {
do {
$t29 = ($l26 !== 0);
if ($t29) { break 1; }
$l27 = 0.0;
$t30 = ($l34 < (0.0));
if ($t30) { break 2; }
$t31 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l34))[1]) & 9223372036854775807));
if ($t31) { break 2; }
$l27 = (($l34 > (0.0))) ? $l34 : (0.0);
break 2;
} while (false);
$t32 = F385::run($l27, $l34);
$l27 = $t32;
} while (false);
$l26 = __add64($l26, 1);
$l29 = $l31 + ($l29 + $l27);
$t33 = __loadF64($l17 + 1408);
$l27 = $t33;
continue 1;
}
} while (false);
do {
$t34 = !__ltu64($l2, $l20);
if ($t34) { break 1; }
$l35 = ($l19 + (__mul32($l2, 2936))) & 0xFFFFFFFF;
$t35 = __loadI328U($l35 + 2917);
$l36 = $t35;
do {
do {
do {
$t36 = $l14 & 1;
if ($t36) { break 1; }
F197::run(($l17 + 144) & 0xFFFFFFFF, ($l35 + 1344) & 0xFFFFFFFF, $l7);
$t37 = __loadI64($l17 + 144);
$t38 = ($t37 === 1);
if ($t38) { break 2; }
} while (false);
$l37 = ($l35 + 2910) & 0xFFFFFFFF;
$l38 = 0;
$l4 = 0.0;
break 2;
} while (false);
$l37 = ($l35 + 2910) & 0xFFFFFFFF;
$l38 = 1;
$t39 = __loadI328U((($l35 + 2853) & 0xFFFFFFFF));
$t40 = __loadI64($l17 + 152);
$t41 = F1056::run($t39, \unpack('e', \pack('q', $t40))[1], $l3, $l4, $l5, $l6);
$l4 = $t41;
$l5 = $l4;
$t42 = __loadI328U($l35 + 2910);
$t43 = $t42;
if ($t43) { break 5; }
} while (false);
$t44 = F55::run($l28, (__fdiv($l29, (__u64tof($l10)))) + (0.01));
$l5 = $t44;
$t45 = __loadI32($l0 + 2808);
$t46 = __loadI64($l0 + 2816);
$l39 = $t46;
$l40 = (($l39 === 0)) ? 437376 : $t45;
$l30 = ($l25 + 40) & 0xFFFFFFFF;
$l26 = $l18;
$l33 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t47 = ($l26 === 0);
if ($t47) { break 1; }
$t48 = __loadI64($l30);
$l41 = $t48;
$l41 = __add64($l33, ((__ltu64(1, $l41)) ? $l41 : 1));
$t49 = !__ltu64($l41, $l33);
if ($t49) { break 2; }
F38::run(236085858, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l26 = __add64($l33, 2);
$t50 = __ltu64($l26, $l33);
if ($t50) { break 1; }
$l42 = (__ltu64($l26, 512)) ? $l26 : 512;
$l43 = ($l20 & 0xFFFFFFFF);
$l44 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l44 === $l42);
if ($t51) { break 5; }
$l6 = $l5 + (0.5);
$l45 = 1;
$l32 = 0;
$l28 = 0.0;
$l31 = -1.0;
$l46 = 0;
$l47 = 0;
$l34 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t52 = ($l46 === $l18);
if ($t52) { break 1; }
$l14 = ($l25 + (__mul32((($l46 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t53 = __loadI32($l14 + 84);
$l30 = $t53;
$t54 = ($l30 >= $l43);
if ($t54) { break 2; }
$t55 = __loadF64($l14 + 24);
$l27 = $t55;
$l2 = ($l14 + 88) & 0xFFFFFFFF;
$t56 = __loadI32($l2);
F233::run(($l17 + 1784) & 0xFFFFFFFF, $t56, $l22);
$l19 = ($l21 + (__mul32($l30, 2936))) & 0xFFFFFFFF;
do {
$t57 = (($l32 & 1) === 0);
if ($t57) { break 1; }
do {
$t58 = __loadI328U($l19 + 2896);
$t59 = ($t58 === 7);
if ($t59) { break 1; }
$t60 = (($l47 & 255) !== 7);
if ($t60) { break 6; }
} while (false);
$l45 = __add64($l45, 1);
$t61 = ($l45 === 0);
if ($t61) { break 4; }
$l28 = 0.0;
} while (false);
$l34 = 0.0;
$l32 = 0;
$t62 = ($l45 !== 1);
if ($t62) { break 5; }
$l34 = 0.0;
$l45 = 1;
$t63 = __loadF64($l17 + 1784);
$l29 = $t63;
$t64 = ($l29 < (0.0));
if ($t64) { break 5; }
$t65 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l29))[1]) & 9223372036854775807));
if ($t65) { break 5; }
$l34 = (($l29 > (0.0))) ? $l29 : (0.0);
break 5;
} while (false);
$t66 = !__ltu64($l10, $l45);
if ($t66) { break 10; }
$t67 = ($l31 <= (0.0));
if ($t67) { break 10; }
$l5 = $l5 + $l31;
$l44 = __add64($l44, 1);
continue 6;
} while (false);
F41::run(1407021002, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1407021002, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = 1;
$t68 = __loadF64($l17 + 1784);
$t69 = F385::run($l34, $t68);
$l34 = $t69;
} while (false);
$l34 = $l28 + $l34;
$l28 = $l27 + $l34;
do {
do {
do {
$t70 = F1911::run($l14, $l21, $l20);
$t71 = (($t70 & 1) === 0);
if ($t71) { break 1; }
$t72 = (((int)(($l28 > $l6))) === 0);
if ($t72) { break 1; }
$t73 = __loadI32($l2);
$l30 = $t73;
$t74 = !__ltu64($l30, $l24);
if ($t74) { break 3; }
$l30 = ($l23 + (__mul32($l30, 96))) & 0xFFFFFFFF;
$t75 = __loadF64($l30 + 64);
$l28 = $t75;
$t76 = __loadF64($l30 + 32);
$l27 = $t76;
$t77 = __loadF64($l30 + 80);
$l29 = $t77;
$t78 = __loadF64($l30 + 48);
$l7 = $t78;
F175::run(($l17 + 1616) & 0xFFFFFFFF, $l14, $l22, $l40, $l39);
$l7 = $l7 + $l29;
$l28 = $l34 + ($l27 + $l28);
$t79 = __loadF64($l17 + 1624);
$l34 = $t79;
$l26 = 0;
$l30 = 24;
$t80 = __loadI64($l14 + 40);
$l48 = $t80;
$l33 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = ($l33 === 0);
if ($t81) { break 3; }
$l41 = __add64($l26, 1);
$l29 = (($l41 === $l48)) ? $l7 : (0.0);
$t82 = __loadI32($l14 + 32);
$l2 = ($t82 + $l30) & 0xFFFFFFFF;
$t83 = __loadF64((($l2 + 4294967280) & 0xFFFFFFFF));
$l27 = $t83;
$l34 = $l27 - $l34;
$t84 = __loadF64($l2);
$t85 = (($l34 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l34))[1]) & 9223372036854775807))) ? (0.0) : $l34) : (0.0);
$l34 = $t84;
$l28 = $l28 + ($l29 + ($t85 + $l34));
do {
$t86 = ((int)(($l26 === 0))) & ($l32 ^ 1);
if ($t86) { break 1; }
$t87 = (((int)(($l28 > $l6))) === 0);
if ($t87) { break 1; }
$l45 = __add64($l45, 1);
$t88 = ($l45 === 0);
if ($t88) { break 8; }
$l28 = $l28 - $l5;
$l31 = (($l31 < (0.0))) ? $l28 : ((($l28 < $l31)) ? $l28 : $l31);
$l28 = $l29 + $l34;
} while (false);
$l33 = __add64($l33, -1);
$l30 = ($l30 + 104) & 0xFFFFFFFF;
$l34 = $l34 + $l27;
$l32 = 1;
$l26 = $l41;
continue 1;
}
} while (false);
$l30 = $l32 & ((int)(($l28 > $l6)));
$l32 = 1;
$t89 = ($l30 !== 1);
if ($t89) { break 1; }
$l45 = __add64($l45, 1);
$t90 = ($l45 === 0);
if ($t90) { break 6; }
$l28 = $l28 - $l5;
$l31 = (($l31 < (0.0))) ? $l28 : ((($l28 < $l31)) ? $l28 : $l31);
$l28 = $l27;
} while (false);
$l46 = __add64($l46, 1);
$t91 = __loadI328U($l19 + 2897);
$l47 = $t91;
$t92 = __loadF64($l17 + 1800);
$l34 = $t92;
continue 2;
} while (false);
break;
}
break;
}
F41::run(1407021002, 95);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1407021002, 207);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1407021002, 279);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(236085858, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t93 = $l38;
if ($t93) { break 1; }
$l4 = $l5;
break 7;
} while (false);
$t94 = F54::run($l5, $l4);
$l5 = $t94;
break 6;
} while (false);
$l26 = __add64($l26, -1);
$l30 = ($l30 + 104) & 0xFFFFFFFF;
$l33 = $l41;
continue 1;
}
} while (false);
F41::run(1515031057, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1515031057, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1515031057, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l30 = ($l25 + 102) & 0xFFFFFFFF;
$l33 = -1;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = __add64($l33, 1);
$t95 = ($l18 === $l33);
if ($t95) { break 2; }
$t96 = __loadI328U($l30);
$l32 = $t96;
$l30 = ($l30 + 104) & 0xFFFFFFFF;
$t97 = ($l32 === 3);
if ($t97) { continue 1; }
break;
}
$l49 = 1;
$l20 = 0;
$l50 = 0;
break 2;
} while (false);
$l20 = 0;
$l50 = 0;
do {
$t98 = $l38;
if ($t98) { break 1; }
$l49 = 1;
break 2;
} while (false);
$l49 = 1;
do {
$t99 = __loadI328U($l37);
$t100 = __loadI32($l35 + 2812);
$l30 = $t100;
$t101 = __loadI32($l35 + 2816);
$l32 = $t101;
$t102 = $t99 & (((int)(($l30 > 1))) | ((int)(($l32 > 1))));
if ($t102) { break 1; }
$t103 = ($l30 > 2);
if ($t103) { break 1; }
$t104 = ($l32 < 3);
if ($t104) { break 2; }
} while (false);
$l39 = ((($l32 > 1)) ? $l32 : 1);
$l46 = ((($l30 > 1)) ? $l30 : 1);
$l14 = ($l25 + 24) & 0xFFFFFFFF;
$l34 = $l4 + (0.5);
$l20 = 0;
$l50 = 0;
$l48 = 0;
$l45 = 0;
$l44 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t105 = !__ltu64($l45, $l18);
if ($t105) { break 2; }
$l26 = __sub64($l18, $l45);
$l30 = ($l14 + (__mul32((($l45 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l41 = __add64($l48, 1);
$l2 = (int)(($l41 === 0));
$l33 = 0;
$l28 = 0.0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = (int)(($l26 === $l33));
$t106 = $l32;
if ($t106) { break 2; }
$t107 = __loadF64($l30);
$l28 = $l28 + $t107;
do {
$t108 = ($l33 === 0);
if ($t108) { break 1; }
$t109 = ($l28 <= $l34);
if ($t109) { break 1; }
$t110 = $l2;
if ($t110) { break 10; }
$t111 = !__ltu64($l41, $l10);
if ($t111) { break 1; }
$l24 = __sub64($l18, (__add64($l45, $l33)));
$l26 = $l33;
break 4;
} while (false);
$l30 = ($l30 + 104) & 0xFFFFFFFF;
$l33 = __add64($l33, 1);
continue 1;
}
} while (false);
$l24 = 0;
$t112 = $l2;
if ($t112) { break 6; }
} while (false);
do {
$t113 = !__ltu64($l46, $l26);
if ($t113) { break 1; }
$t114 = $l32;
if ($t114) { break 1; }
$t115 = !__ltu64($l24, $l39);
if ($t115) { break 1; }
$l33 = __sub64($l39, $l24);
$l24 = __sub64($l26, $l33);
$l24 = (__ltu64($l46, $l24)) ? $l24 : $l46;
$l26 = (__ltu64($l33, $l26)) ? ((__ltu64($l24, $l26)) ? $l24 : $l26) : $l46;
} while (false);
do {
$t116 = __ltu64($l20, $l44);
if ($t116) { break 1; }
$t117 = ($l20 === -1);
if ($t117) { break 5; }
F68::run(($l17 + 128) & 0xFFFFFFFF, $l50, $l20, $l44, 8, 3030062115);
$t118 = __loadI32($l17 + 128);
$l50 = $t118;
$t119 = __loadI64($l17 + 136);
$l44 = $t119;
} while (false);
__storeI64((($l50 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l26);
$l48 = (__ltu64($l41, $l10)) ? $l41 : $l48;
$l45 = __add64($l26, $l45);
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
$l49 = (int)(($l44 === 0));
$l5 = $l4;
} while (false);
__storeI328($l17 + 1280, 0);
$l51 = $l11 + $l12;
$l52 = __add64($l10, -1);
$l53 = $l5 + (0.5);
$l47 = ((($l17 + 1784) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l35 = ($l17 + 1288) & 0xFFFFFFFF;
$l54 = ((($l17 + 1033) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l38 = ((($l17 + 922) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l55 = ((($l17 + 496) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l37 = ((($l17 + 811) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$t120 = __loadI64($l15 + 16);
$l56 = $t120;
$t121 = __loadI64($l15 + 8);
$l57 = $t121;
$l58 = ((($l17 + 274) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l59 = ((($l17 + 385) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l60 = (($l17 + 1280) & 0xFFFFFFFF) | 1;
$l61 = ((($l17 + 163) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$t122 = __loadI64($l1 + 16);
$l62 = $t122;
$l13 = $l13 & 1;
$l30 = 0;
$l14 = 0;
$l48 = 0;
$l46 = 0;
$l3 = 0.0;
$l39 = 0;
$l1 = 0;
$l63 = 0.0;
$l2 = 0;
$l4 = $l9;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l43 = (($l14 > 4096)) ? $l14 : 4096;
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
$l32 = $l30 & 255;
$t123 = $l32;
if ($t123) { break 1; }
$t124 = !__ltu64($l48, $l18);
if ($t124) { break 2; }
} while (false);
do {
$t125 = ($l14 === $l43);
if ($t125) { break 1; }
__storeI328($l17 + 1280, 0);
$t126 = ($l32 === 0);
if ($t126) { break 3; }
__copy($__bloodpdfEngineM, ($l17 + 600) & 0xFFFFFFFF, $l35, 104);
break 8;
} while (false);
$t127 = (($l30 & 255) !== 1);
if ($t127) { break 1; }
F364::run(($l17 + 1280) & 0xFFFFFFFF);
} while (false);
F142::run($l25, $l18, $l62);
do {
$t128 = $l49;
if ($t128) { break 1; }
F70::run($l50);
} while (false);
do {
$t129 = (($l2 & ((int)(($l63 > (0.0))))) !== 1);
if ($t129) { break 1; }
$t130 = F55::run($l3, $l63 + ($l4 - $l9));
$l3 = $t130;
} while (false);
$t131 = ($l46 === 0);
if ($t131) { break 14; }
$t132 = (((int)(($l3 > (0.0)))) === 0);
if ($t132) { break 14; }
$t133 = $l36 & 255;
if ($t133) { break 2; }
$l33 = 0;
break 3;
} while (false);
$t134 = __ltu64($l48, $l18);
if ($t134) { break 4; }
F41::run(1515031057, 459);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l33 = __sub64($l52, $l46);
$t135 = __ltu64($l52, $l33);
if ($t135) { break 2; }
$l46 = (__ltu64($l52, $l33)) ? $l33 : $l52;
} while (false);
$l34 = $l9 + $l3;
$l31 = $l12 * (0.5);
$t136 = __loadI64($l16 + 8);
$l26 = $t136;
$l30 = __mul32((($l26 & 0xFFFFFFFF)), 24);
$t137 = __loadI64($l16 + 16);
$l41 = $t137;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t138 = ($l46 === $l33);
if ($t138) { break 12; }
$l28 = $l31 + ($l11 + ($l8 + ($l51 * (__u64tof($l33)))));
$t139 = __loadI32($l16);
$l32 = $t139;
do {
$t140 = __ltu64($l26, $l41);
if ($t140) { break 1; }
F68::run($l17, $l32, $l26, $l41, 24, 3030062115);
$t141 = __loadI32($l17);
$l32 = $t141;
$t142 = __loadI64($l17 + 8);
$l41 = $t142;
__storeI64($l16, 0);
__storeI64($l16 + 16, $l41);
__storeI32($l16, $l32);
} while (false);
$l32 = ($l32 + $l30) & 0xFFFFFFFF;
__storeF64($l32, $l28);
$l26 = __add64($l26, 1);
__storeI64($l16 + 8, $l26);
__storeF64((($l32 + 16) & 0xFFFFFFFF), $l34);
__storeF64((($l32 + 8) & 0xFFFFFFFF), $l9);
$l33 = __add64($l33, 1);
$l30 = ($l30 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F38::run(1515031057, 925);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l47, 0);
__storeI64($l47 + 8, 0);
__storeI64($l47 + 16, 0);
__storeI64($l17 + 1808, 0);
__storeI64($l17 + 1800, 0);
__storeI64($l17 + 1792, 0);
__storeI64($l17 + 1784, 0);
do {
$t143 = ($l62 !== 0);
if ($t143) { break 1; }
__storeI64($l17 + 1424, 0);
__storeI64($l17 + 1440, 0);
__storeI64($l17 + 1432, $l18);
__storeI32($l17 + 1424, $l25);
F353::run(($l17 + 1424) & 0xFFFFFFFF, $l18, $l18, 3030062115);
$t144 = __loadI32($l17 + 1424);
$l25 = $t144;
$t145 = __loadI64($l17 + 1440);
$l62 = $t145;
$t146 = __loadI64($l17 + 1432);
$l18 = $t146;
} while (false);
$l30 = ($l25 + (__mul32((($l48 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l17 + 600) & 0xFFFFFFFF, $l30, 104);
__copy($__bloodpdfEngineM, $l30, ($l17 + 1784) & 0xFFFFFFFF, 56);
__storeI64($l30 + 96, 0);
__storeI64($l30 + 88, -4294967296);
__storeI64($l30 + 80, 0);
__storeI64($l30 + 72, -4167731427214848790);
__storeI64($l30 + 64, 0);
__storeI64($l30 + 56, -4167731427214848790);
$l48 = __add64($l48, 1);
} while (false);
__copy($__bloodpdfEngineM, ($l17 + 1176) & 0xFFFFFFFF, ($l17 + 600) & 0xFFFFFFFF, 104);
do {
do {
do {
do {
$t147 = __loadI64($l0 + 264);
$l26 = $t147;
$t148 = __loadI32($l17 + 1260);
$l30 = $t148;
$t149 = !__ltu64($l30, $l26);
if ($t149) { break 1; }
$t150 = __loadI32($l0 + 256);
$l32 = $t150;
$l30 = ($l32 + (__mul32($l30, 2936))) & 0xFFFFFFFF;
$t151 = __loadI328U($l30 + 2897);
$l23 = $t151;
$t152 = __loadI328U($l30 + 2896);
$l30 = $t152;
$t153 = __loadF64($l17 + 1200);
$l28 = $t153;
$t154 = __loadI32($l17 + 1264);
F233::run(($l17 + 1144) & 0xFFFFFFFF, $t154, $l22);
do {
$t155 = $l2 & 1;
if ($t155) { break 1; }
$l2 = 0;
$l7 = 0.0;
$t156 = ($l13 === 0);
if ($t156) { break 4; }
$t157 = ($l33 !== 0);
if ($t157) { break 4; }
$l7 = 0.0;
$l45 = 0;
$t158 = __loadF64($l17 + 1144);
$l34 = $t158;
$t159 = ($l34 < (0.0));
if ($t159) { break 5; }
$t160 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l34))[1]) & 9223372036854775807));
if ($t160) { break 5; }
$l7 = (($l34 > (0.0))) ? $l34 : (0.0);
break 5;
} while (false);
$t161 = __loadF64($l17 + 1144);
$t162 = F385::run($l63, $t161);
$l7 = $t162;
$l45 = __add64($l33, 1);
$t163 = ($l45 === 0);
if ($t163) { break 2; }
$l2 = 1;
$t164 = !__ltu64($l45, $l10);
if ($t164) { break 3; }
do {
$t165 = (($l30 & 255) === 7);
if ($t165) { break 1; }
$t166 = (($l1 & 255) !== 7);
if ($t166) { break 4; }
} while (false);
$l1 = 0;
$l39 = 0;
$l7 = 0.0;
$t167 = F55::run($l3, $l4 - $l9);
$l3 = $t167;
$l63 = 0.0;
$l2 = 0;
$l4 = $l9;
break 4;
} while (false);
F41::run(1515031057, 472);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1515031057, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l45 = $l33;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$l33 = __add64($l45, 1);
$t168 = ($l33 === 0);
if ($t168) { break 1; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l6 = $l4 - $l9;
do {
$t169 = !__ltu64($l33, $l10);
if ($t169) { break 1; }
$l27 = (($l5 - $l6) - $l7) + (0.5);
$t170 = (((int)(($l28 > $l27))) === 0);
if ($t170) { break 1; }
$t171 = F1911::run(($l17 + 600) & 0xFFFFFFFF, $l32, $l26);
$t172 = (($t171 & 1) === 0);
if ($t172) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 496) & 0xFFFFFFFF, ($l17 + 600) & 0xFFFFFFFF, 104);
$t173 = __loadI32($l17 + 580);
$l21 = $t173;
$t174 = !__ltu64($l21, $l26);
if ($t174) { break 3; }
$t175 = __loadI64($l0 + 2016);
$t176 = __loadI32($l17 + 584);
$l30 = $t176;
$t177 = !__ltu64($l30, $t175);
if ($t177) { break 4; }
$t178 = __loadI64($l17 + 536);
$l26 = $t178;
$t179 = __loadI32($l0 + 2008);
$l30 = ($t179 + (__mul32($l30, 96))) & 0xFFFFFFFF;
$t180 = __loadF64($l30 + 64);
$l34 = $t180;
$t181 = __loadF64($l30 + 32);
$l31 = $t181;
$t182 = __loadF64($l30 + 80);
$l28 = $t182;
$t183 = __loadF64($l30 + 48);
$l29 = $t183;
$t184 = __loadI32($l0 + 2808);
$t185 = __loadI64($l0 + 2816);
$l33 = $t185;
F175::run(($l17 + 1936) & 0xFFFFFFFF, ($l17 + 600) & 0xFFFFFFFF, $l22, (($l33 === 0)) ? 437376 : $t184, $l33);
$t186 = __loadI32($l17 + 528);
$l19 = $t186;
$t187 = ($l26 === 0);
if ($t187) { break 7; }
$l21 = ($l32 + (__mul32($l21, 2936))) & 0xFFFFFFFF;
$l33 = __add64($l26, 1);
$l30 = ($l19 + 102) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = __add64($l33, -1);
$t188 = ($l33 === 0);
if ($t188) { break 2; }
$t189 = __loadI328U($l30);
$l32 = $t189;
$l30 = ($l30 + 104) & 0xFFFFFFFF;
$t190 = ($l32 !== 3);
if ($t190) { break 9; }
continue 1;
}
} while (false);
$t191 = __loadI32($l21 + 2816);
$l30 = $t191;
$l40 = (($l30 > 1)) ? $l30 : 1;
$t192 = __loadI32($l21 + 2812);
$l30 = $t192;
$l32 = (($l30 > 1)) ? $l30 : 1;
break 8;
} while (false);
do {
do {
do {
$t193 = ($l20 === 0);
if ($t193) { break 1; }
$t194 = __ltu64($l45, $l20);
if ($t194) { break 2; }
break 7;
} while (false);
$l33 = __add64($l45, 1);
$t195 = (($l2 & ((int)(__ltu64($l33, $l10)))) === 0);
if ($t195) { break 6; }
$t196 = (((int)((($l28 + ($l7 + $l6)) > $l53))) === 0);
if ($t196) { break 6; }
break 2;
} while (false);
$t197 = __loadI64((($l50 + (((($l45 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t198 = __ltu64($l39, $t197);
if ($t198) { break 5; }
} while (false);
$l39 = 0;
$l7 = 0.0;
$t199 = F55::run($l3, $l6);
$l3 = $t199;
$l4 = $l9;
break 5;
} while (false);
F38::run(1515031057, 576);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1267697906, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1267697906, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l33 = $l45;
} while (false);
$l26 = $l33;
do {
do {
$t200 = (($l36 & 255) === 0);
if ($t200) { break 1; }
$l26 = __sub64($l52, $l33);
$t201 = __ltu64($l52, $l26);
if ($t201) { break 2; }
} while (false);
$t202 = __loadF64($l17 + 1168);
$t203 = __loadF64($l17 + 1176);
$l34 = $l7 + $l4;
$t204 = __loadF64($l17 + 1184);
F171::run($l0, ($l17 + 1176) & 0xFFFFFFFF, ($t202 + ($l8 + ($l51 * (__u64tof($l26))))) - $t203, $l34 - $t204);
$l4 = $l28 + $l34;
$t205 = F55::run($l3, $l4 - $l9);
$l3 = $t205;
do {
$l39 = __add64($l39, 1);
$t206 = (((int)(($l39 === 0))) === 0);
if ($t206) { break 1; }
F38::run(1515031057, 889);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = (int)(__ltu64($l46, $l33));
$t207 = __loadF64($l17 + 1160);
$l63 = $t207;
$t208 = __loadI32($l15);
$l30 = $t208;
do {
$t209 = __ltu64($l57, $l56);
if ($t209) { break 1; }
F68::run(($l17 + 112) & 0xFFFFFFFF, $l30, $l57, $l56, 104, 3030062115);
$t210 = __loadI32($l17 + 112);
$l30 = $t210;
$t211 = __loadI64($l17 + 120);
$l56 = $t211;
__storeI64($l15, 0);
__storeI64($l15 + 16, $l56);
__storeI32($l15, $l30);
} while (false);
$l46 = ($l32) ? $l33 : $l46;
__copy($__bloodpdfEngineM, ($l30 + (__mul32((($l57 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l17 + 1176) & 0xFFFFFFFF, 104);
$l57 = __add64($l57, 1);
__storeI64($l15 + 8, $l57);
$l2 = 1;
$l30 = 0;
$l1 = $l23;
continue 7;
} while (false);
F38::run(1515031057, 828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = 1;
$l40 = 1;
} while (false);
$l29 = $l29 + $l28;
$l30 = ($l19 + 24) & 0xFFFFFFFF;
$l41 = __add64($l26, -1);
$l33 = 0;
$t212 = __loadF64($l17 + 1944);
$l64 = $t212;
$l28 = $l64;
$l65 = $l31 + $l34;
$l34 = $l65;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t213 = ($l26 !== $l33);
if ($t213) { break 1; }
$l33 = $l26;
break 3;
} while (false);
do {
$t214 = __loadF64((($l30 + 4294967280) & 0xFFFFFFFF));
$l31 = $t214;
$l28 = $l31 - $l28;
$t215 = __loadF64($l30);
$t216 = $l34 + ((($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0));
$l28 = $t215;
$l34 = $t216 + $l28;
$t217 = (((int)(((((($l41 === $l33)) ? $l29 : (0.0)) + $l34) <= $l27))) === 0);
if ($t217) { break 1; }
$l33 = __add64($l33, 1);
$l30 = ($l30 + 104) & 0xFFFFFFFF;
$l28 = $l28 + $l31;
continue 2;
} while (false);
break;
}
$t218 = ((int)(!__ltu64($l33, $l32))) | ($l2 ^ 1);
if ($t218) { break 1; }
__copy($__bloodpdfEngineM, $l38, ($l17 + 600) & 0xFFFFFFFF, 104);
break 2;
} while (false);
$t219 = ((int)(($l33 !== 0))) | ($l2 ^ 1);
if ($t219) { break 2; }
__copy($__bloodpdfEngineM, $l38, ($l17 + 600) & 0xFFFFFFFF, 104);
} while (false);
$l30 = 1;
$l32 = 0;
break 2;
} while (false);
do {
$l24 = (__ltu64(1, $l33)) ? $l33 : 1;
$t220 = __ltu64($l24, $l26);
if ($t220) { break 1; }
__copy($__bloodpdfEngineM, $l54, ($l17 + 600) & 0xFFFFFFFF, 104);
$l30 = 0;
$l32 = 1;
break 2;
} while (false);
do {
$l41 = $l32;
$t221 = !__ltu64($l41, $l33);
if ($t221) { break 1; }
$l33 = $l40;
$l44 = __sub64($l26, $l24);
$t222 = !__ltu64($l44, $l33);
if ($t222) { break 1; }
$l33 = __sub64($l33, $l44);
$l44 = __sub64($l24, $l33);
$l44 = (__ltu64($l41, $l44)) ? $l44 : $l41;
$l24 = (__ltu64($l33, $l24)) ? ((__ltu64($l44, $l24)) ? $l44 : $l24) : $l41;
} while (false);
$l33 = 0;
__storeI64($l55, 0);
__storeI64($l55 + 8, 0);
$t223 = __loadI64($l17 + 544);
$l42 = $t223;
__storeI64($l55 + 16, 0);
$l30 = 0;
F138::run(($l17 + 88) & 0xFFFFFFFF, 0, 0, 0, 104, $l24, 0, 2535395813);
__storeI32($l17 + 1916, 0);
$t224 = __loadI32($l17 + 88);
$l40 = $t224;
__storeI32($l17 + 1912, $l40);
$t225 = __loadI64($l17 + 104);
$l66 = $t225;
$l67 = 0;
do {
$t226 = ($l26 === $l24);
if ($t226) { break 1; }
F138::run(($l17 + 64) & 0xFFFFFFFF, 0, 0, 0, 104, __sub64($l26, $l24), 0, 2535395813);
$t227 = __loadI32($l17 + 64);
$l30 = $t227;
$t228 = __loadI64($l17 + 80);
$l67 = $t228;
} while (false);
__storeI32($l17 + 1892, 0);
__storeI32($l17 + 1888, $l30);
$l68 = 0;
$l44 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = __mul32((($l33 & 0xFFFFFFFF)), 104);
$l32 = ($l19 + (__mul32((($l44 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l41 = $l44;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t229 = ($l26 === $l41);
if ($t229) { break 2; }
__copy($__bloodpdfEngineM, ($l17 + 1784) & 0xFFFFFFFF, $l32, 104);
do {
$t230 = ($l42 !== 0);
if ($t230) { break 1; }
F140::run(($l17 + 1784) & 0xFFFFFFFF);
} while (false);
do {
$t231 = !__ltu64($l44, $l24);
if ($t231) { break 1; }
do {
$t232 = __ltu64($l68, $l66);
if ($t232) { break 1; }
F68::run(($l17 + 32) & 0xFFFFFFFF, $l40, $l68, $l66, 104, 2535395813);
__storeI64($l17 + 1912, 0);
$t233 = __loadI32($l17 + 32);
$l40 = $t233;
__storeI32($l17 + 1912, $l40);
$t234 = __loadI64($l17 + 40);
$l66 = $t234;
} while (false);
$l44 = __add64($l41, 1);
__copy($__bloodpdfEngineM, ($l40 + (__mul32((($l68 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l17 + 1784) & 0xFFFFFFFF, 104);
$l68 = __add64($l68, 1);
continue 4;
} while (false);
do {
$t235 = __ltu64($l33, $l67);
if ($t235) { break 1; }
F68::run(($l17 + 48) & 0xFFFFFFFF, $l30, $l33, $l67, 104, 2535395813);
__storeI64($l17 + 1888, 0);
$t236 = __loadI32($l17 + 48);
$l30 = $t236;
__storeI32($l17 + 1888, $l30);
$t237 = __loadI64($l17 + 56);
$l67 = $t237;
} while (false);
__copy($__bloodpdfEngineM, ($l30 + $l21) & 0xFFFFFFFF, ($l17 + 1784) & 0xFFFFFFFF, 104);
$l41 = __add64($l41, 1);
$l32 = ($l32 + 104) & 0xFFFFFFFF;
$l21 = ($l21 + 104) & 0xFFFFFFFF;
$l33 = __add64($l33, 1);
continue 1;
}
} while (false);
break;
}
$t238 = __loadI64(0 + 437080);
$l41 = $t238;
$l24 = $l41 & 4294967295;
__storeI64(0 + 437080, ((($l24 === 4294967295)) ? 4294967295 : (__add64($l24, 1))) | ($l41 & -4294967296));
__storeI64($l17 + 1928, $l66);
__storeI64($l17 + 1904, $l67);
__storeI64($l17 + 1896, $l33);
__storeI64($l17 + 1920, $l68);
F142::run($l19, ($l19) ? ((($l42 === 0)) ? $l26 : 0) : $l26, $l42);
__storeI6432(0 + 437080, $l41);
$l26 = __add64($l68, -1);
$t239 = __ltu64($l68, $l26);
if ($t239) { break 2; }
$l32 = ($l40 + (__mul32((($l26 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t240 = __loadF64($l32 + 24);
$l28 = $t240;
$t241 = __loadF64($l32 + 8);
$l31 = $t241;
$t242 = __loadF64($l17 + 512);
$l27 = $t242;
__storeF64($l17 + 1768, $l27);
$t243 = __loadF64($l17 + 504);
$l34 = $t243;
__storeF64($l17 + 1760, $l34);
$t244 = __loadF64($l17 + 496);
$l69 = $t244;
__storeF64($l17 + 1752, $l69);
$t245 = __loadF64($l17 + 1952);
$l70 = $t245;
__storeF64($l17 + 1736, $l70);
$t246 = __loadF64($l17 + 1936);
$l71 = $t246;
__storeF64($l17 + 1720, $l71);
__storeF64($l17 + 1728, $l64);
$l28 = ($l31 + $l28) - $l64;
$l28 = (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0);
__storeF64($l17 + 1744, $l28);
__storeF64($l17 + 1776, $l65 + $l28);
F1912::run(($l17 + 1616) & 0xFFFFFFFF, $l0, ($l17 + 496) & 0xFFFFFFFF, ($l17 + 1752) & 0xFFFFFFFF, ($l17 + 1720) & 0xFFFFFFFF, 1, 0, ($l17 + 1912) & 0xFFFFFFFF);
$t247 = ($l33 === 0);
if ($t247) { break 4; }
$l32 = ($l30 + (__mul32((($l33 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t248 = __loadF64((($l32 + 4294967200) & 0xFFFFFFFF));
$t249 = __loadF64((($l32 + 4294967216) & 0xFFFFFFFF));
$t250 = __loadF64($l30 + 8);
$l64 = $t250;
$l28 = ($t248 + $t249) - $l64;
$l31 = (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0);
$l28 = $l34 - $l64;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t251 = ($l33 === 0);
if ($t251) { break 2; }
F171::run($l0, $l30, 0.0, $l28);
$l33 = __add64($l33, -1);
$l30 = ($l30 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l17 + 1600, $l27);
__storeF64($l17 + 1592, $l34);
__storeF64($l17 + 1584, $l69);
__storeF64($l17 + 1568, $l70);
__storeF64($l17 + 1560, $l34);
__storeF64($l17 + 1552, $l71);
__storeF64($l17 + 1576, $l31);
__storeF64($l17 + 1608, $l29 + $l31);
$l32 = 0;
F1912::run(($l17 + 1448) & 0xFFFFFFFF, $l0, ($l17 + 496) & 0xFFFFFFFF, ($l17 + 1584) & 0xFFFFFFFF, ($l17 + 1552) & 0xFFFFFFFF, 0, 1, ($l17 + 1888) & 0xFFFFFFFF);
$t252 = __loadI32($l17 + 528);
$t253 = __loadI64($l17 + 536);
$t254 = __loadI64($l17 + 544);
F141::run($t252, $t253, $t254);
__copy($__bloodpdfEngineM, $l54, ($l17 + 1616) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l38, ($l17 + 1448) & 0xFFFFFFFF, 104);
$l30 = 0;
} while (false);
__copy($__bloodpdfEngineM, ($l17 + 385) & 0xFFFFFFFF, ($l17 + 1033) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l17 + 1033) & 0xFFFFFFFF, 0, 111);
__copy($__bloodpdfEngineM, ($l17 + 811) & 0xFFFFFFFF, ($l17 + 922) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l17 + 922) & 0xFFFFFFFF, 0, 111);
do {
$t255 = $l30;
if ($t255) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 704) & 0xFFFFFFFF, $l59, 104);
$t256 = __loadF64($l17 + 1168);
$t257 = __loadF64($l17 + 704);
$l28 = $l7 + $l4;
$t258 = __loadF64($l17 + 712);
F171::run($l0, ($l17 + 704) & 0xFFFFFFFF, (($l8 + ($l51 * (__u64tof((($l36 & 255) ? (__add64($l10, ($l45 ^ -1))) : $l45))))) + $t256) - $t257, $l28 - $t258);
$t259 = __loadF64($l17 + 728);
$l4 = $l28 + $t259;
$t260 = F55::run($l3, $l4 - $l9);
$l3 = $t260;
$t261 = __loadI32($l15);
$l30 = $t261;
do {
$t262 = __ltu64($l57, $l56);
if ($t262) { break 1; }
F68::run(($l17 + 16) & 0xFFFFFFFF, $l30, $l57, $l56, 104, 3030062115);
$t263 = __loadI32($l17 + 16);
$l30 = $t263;
$t264 = __loadI64($l17 + 24);
$l56 = $t264;
__storeI64($l15, 0);
__storeI64($l15 + 16, $l56);
__storeI32($l15, $l30);
} while (false);
$l46 = (__ltu64($l46, $l45)) ? $l45 : $l46;
__copy($__bloodpdfEngineM, ($l30 + (__mul32((($l57 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l17 + 704) & 0xFFFFFFFF, 104);
$l57 = __add64($l57, 1);
__storeI64($l15 + 8, $l57);
do {
$t265 = $l32;
if ($t265) { break 1; }
__copy($__bloodpdfEngineM, $l58, $l37, 104);
$l30 = 1;
__storeI328($l17 + 1280, 1);
__copy($__bloodpdfEngineM, $l60, ($l17 + 274) & 0xFFFFFFFF, 111);
$l33 = __add64($l45, 1);
$l1 = 0;
$l39 = 0;
$l63 = 0.0;
$l2 = 0;
$l4 = $l9;
continue 7;
} while (false);
$l39 = __add64($l39, 1);
$t266 = (((int)(($l39 === 0))) === 0);
if ($t266) { break 5; }
F38::run(1515031057, 709);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l30 = 0;
$l33 = $l45;
$t267 = $l32;
if ($t267) { continue 2; }
$t268 = F55::run($l3, $l6);
$l3 = $t268;
__copy($__bloodpdfEngineM, $l61, $l37, 104);
$l30 = 1;
__storeI328($l17 + 1280, 1);
__copy($__bloodpdfEngineM, $l60, ($l17 + 163) & 0xFFFFFFFF, 111);
$l33 = __add64($l45, 1);
$l1 = 0;
$l63 = 0.0;
$l39 = 0;
$l2 = 0;
$l4 = $l9;
continue 2;
} while (false);
break;
}
F38::run(1267697906, 267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1267697906, 319);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
$l30 = 0;
$t269 = __loadF64($l17 + 1160);
$l63 = $t269;
$l1 = $l23;
$l33 = $l45;
continue 1;
}
} while (false);
F44::run(1515031057, 379);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1515031057, 342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1515031057, 310);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l17 + 1968) & 0xFFFFFFFF;
return $l3;
}
}
