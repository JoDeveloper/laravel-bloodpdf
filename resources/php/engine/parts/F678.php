<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F678 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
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
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l4 = ($__bloodpdfEngineG0 - 1200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
do {
do {
$t2 = $l3 & 1;
if ($t2) { break 1; }
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = __loadI32($l2);
$l7 = ((((($l6 & 0xFFFFFFFF)) + ((($l5 < -6917529027641081856)) ? $l2 : $t4)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === 0);
if ($t5) { break 2; }
$l8 = __add64($l8, -1);
$t6 = __loadI328U($l7);
$l9 = $t6;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t7 = ($l9 !== 62);
if ($t7) { continue 1; }
break 3;
}
} while (false);
$l8 = 0;
} while (false);
do {
$t8 = __loadI328U($l1 + 796);
$t9 = $t8;
if ($t9) { break 1; }
do {
$t10 = $l3 & 1;
if ($t10) { break 1; }
$t11 = __ltu64($l6, 3);
if ($t11) { break 2; }
} while (false);
__storeI328($l1 + 796, 1);
$t12 = __ltu64($l6, 3);
if ($t12) { break 1; }
$t13 = __loadI32($l2);
$l7 = (($l5 < -6917529027641081856)) ? $l2 : $t13;
$t14 = __loadI328U($l7);
$t15 = ($t14 !== 239);
if ($t15) { break 1; }
$t16 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t17 = ($t16 !== 187);
if ($t17) { break 1; }
$t18 = __loadI328U((($l7 + 2) & 0xFFFFFFFF));
$t19 = ($t18 !== 191);
if ($t19) { break 1; }
__storeI64($l1 + 752, 3);
} while (false);
$l10 = ($l0 + 24) & 0xFFFFFFFF;
$l11 = __add64($l6, -2);
$l12 = __add64($l6, -32);
$l13 = ($l1 + 512) & 0xFFFFFFFF;
$l14 = ($l1 + 624) & 0xFFFFFFFF;
$l15 = ($l1 + 488) & 0xFFFFFFFF;
$l16 = ($l1 + 72) & 0xFFFFFFFF;
$l17 = ($l1 + 24) & 0xFFFFFFFF;
$l18 = ($l1 + 48) & 0xFFFFFFFF;
$l19 = ($l1 + 344) & 0xFFFFFFFF;
$l20 = ($l1 + 368) & 0xFFFFFFFF;
$l21 = ($l1 + 728) & 0xFFFFFFFF;
$l22 = ($l1 + 572) & 0xFFFFFFFF;
$l23 = ($l1 + 576) & 0xFFFFFFFF;
$t20 = __loadI32($l2);
$l24 = (($l5 < -6917529027641081856)) ? $l2 : $t20;
$l25 = ($l24 + 2) & 0xFFFFFFFF;
$l26 = ($l24 + 1) & 0xFFFFFFFF;
$l27 = ($l24 + 11) & 0xFFFFFFFF;
$l28 = ((((($l6 & 0xFFFFFFFF)) + $l24) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l29 = (($l4 + 1152) & 0xFFFFFFFF) | 4;
$l30 = (($l4 + 1176) & 0xFFFFFFFF) | 4;
$t21 = __loadI64($l1 + 752);
$l31 = $t21;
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
$t22 = __ltu64($l31, $l6);
if ($t22) { break 1; }
$l6 = $l31;
break 2;
} while (false);
$l32 = ($l31 & 0xFFFFFFFF);
$l7 = ($l24 + $l32) & 0xFFFFFFFF;
$l33 = 0;
$l5 = $l31;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t23 = ($l6 !== $l5);
if ($t23) { break 1; }
$l5 = $l6;
break 3;
} while (false);
do {
do {
$t24 = __loadI328U($l7);
$l9 = $t24;
$t25 = ($l9 === 38);
if ($t25) { break 1; }
$t26 = ($l9 === 60);
if ($t26) { break 4; }
break 2;
} while (false);
$l33 = 1;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
do {
$t27 = !__ltu64($l31, $l5);
if ($t27) { break 1; }
do {
do {
do {
$l34 = $l3 & 1;
$t28 = $l34;
if ($t28) { break 1; }
$t29 = ($l5 === $l6);
if ($t29) { break 2; }
} while (false);
$t30 = __loadI328U($l1 + 584);
$l7 = $t30;
$l35 = $l5;
break 2;
} while (false);
$l35 = $l6;
do {
$t31 = (($l33 & 1) === 0);
if ($t31) { break 1; }
$l36 = (__ltu64((__add64($l31, 32)), $l6)) ? $l12 : $l31;
$l7 = $l28;
$l35 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = !__ltu64($l36, $l35);
if ($t32) { break 2; }
$l35 = __add64($l35, -1);
do {
$t33 = __loadI328U($l7);
$l37 = $t33;
$l9 = ($l37 + 4294967287) & 0xFFFFFFFF;
$t34 = ($l9 > 29);
if ($t34) { break 1; }
$t35 = ((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t35) { break 3; }
$t36 = ($l9 === 29);
if ($t36) { break 4; }
} while (false);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t37 = ($l37 !== 59);
if ($t37) { continue 1; }
break;
}
} while (false);
$l35 = $l6;
} while (false);
$t38 = __loadI328U($l1 + 584);
$l7 = $t38;
$t39 = !__ltu64($l31, $l35);
if ($t39) { break 1; }
$t40 = (($l7 & 1) === 0);
if ($t40) { break 1; }
$l36 = __add64($l35, -1);
$t41 = __loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l35 = (($t41 === 13)) ? $l36 : $l35;
$l7 = 1;
} while (false);
do {
$t42 = !__ltu64($l31, $l35);
if ($t42) { break 1; }
$t43 = (($l7 & 1) === 0);
if ($t43) { break 1; }
__storeI328($l1 + 584, 0);
do {
do {
$t44 = __loadI328U((($l24 + $l32) & 0xFFFFFFFF));
$l7 = $t44;
$t45 = ($l7 !== 13);
if ($t45) { break 1; }
$l36 = __add64($l31, 1);
$t46 = __ltu64($l36, $l35);
if ($t46) { break 2; }
$l31 = $l36;
break 3;
} while (false);
$l31 = __add64($l31, (((int)(($l7 === 10)))));
break 2;
} while (false);
$t47 = __loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = (($t47 === 10)) ? (__add64($l31, 2)) : $l36;
} while (false);
do {
$t48 = !__ltu64($l31, $l35);
if ($t48) { break 1; }
F2527::run($l1, $l2, $l31, $l35, $l33);
} while (false);
$t49 = $l34;
if ($t49) { break 1; }
$t50 = !__ltu64($l35, $l5);
if ($t50) { break 1; }
__storeI328($l0, 0);
__storeI64($l1 + 752, $l35);
break 18;
} while (false);
do {
$t51 = __ltu64($l5, $l6);
if ($t51) { break 1; }
$l6 = $l5;
break 2;
} while (false);
__storeI328($l1 + 584, 0);
$l35 = __add64($l5, 1);
do {
$t52 = $l3 & 1;
if ($t52) { break 1; }
$l7 = 0;
do {
$l9 = (int)(!__ltu64($l35, $l6));
$t53 = $l9;
if ($t53) { break 1; }
$t54 = __loadI328U((($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t54;
$t55 = !__ltu64($l5, $l8);
if ($t55) { break 1; }
$t56 = (($l7 & 255) === 47);
if ($t56) { break 2; }
} while (false);
do {
$l31 = __add64($l5, 3);
$l33 = (int)(!__ltu64($l31, $l6));
$t57 = $l33;
if ($t57) { break 1; }
$t58 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t59 = ($t58 !== 62);
if ($t59) { break 1; }
$l7 = $l7 & 255;
$t60 = ((int)(($l7 !== 63))) & ((int)(($l7 !== 33)));
if ($t60) { break 2; }
} while (false);
$t61 = $l9;
if ($t61) { break 17; }
do {
do {
do {
$l38 = ($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t62 = __loadI328S($l38);
$l34 = $t62;
$t63 = ($l34 !== 33);
if ($t63) { break 1; }
do {
$t64 = $l33;
if ($t64) { break 1; }
$t65 = __loadI328U((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t66 = ($t65 !== 45);
if ($t66) { break 1; }
$t67 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t68 = ($t67 !== 45);
if ($t68) { break 1; }
F1901::run(($l4 + 432) & 0xFFFFFFFF, $l2, 1248096, __add64($l5, 4));
$t69 = __loadI64($l4 + 440);
$t70 = __loadI64($l4 + 432);
$l31 = (($t70 === 0)) ? $t69 : $l6;
$l36 = __add64($l31, 3);
$t71 = __ltu64($l36, $l31);
if ($t71) { break 4; }
$t72 = __ltu64($l6, $l36);
if ($t72) { break 21; }
break 5;
} while (false);
do {
$t73 = !__ltu64((__add64($l5, 8)), $l6);
if ($t73) { break 1; }
$t74 = F2528::run($l2, $l5, 1248168);
$t75 = (($t74 & 1) === 0);
if ($t75) { break 1; }
F1901::run(($l4 + 448) & 0xFFFFFFFF, $l2, 1247784, __add64($l5, 9));
$t76 = __loadI64($l4 + 456);
$t77 = __loadI64($l4 + 448);
$l31 = (($t77 === 0)) ? $t76 : $l6;
$l36 = __add64($l31, 3);
$t78 = __ltu64($l36, $l31);
if ($t78) { break 3; }
$t79 = __ltu64($l6, $l36);
if ($t79) { break 21; }
break 5;
} while (false);
$t80 = $l33;
if ($t80) { break 20; }
do {
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t81 = __loadI328U($l7);
$t82 = ($t81 !== 91);
if ($t82) { break 1; }
$t83 = !__ltu64((__add64($l5, 9)), $l6);
if ($t83) { break 21; }
} while (false);
$l31 = __add64($l5, 2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = !__ltu64($l31, $l6);
if ($t84) { break 21; }
$l31 = __add64($l31, 1);
$t85 = __loadI328U($l7);
$l9 = $t85;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t86 = ($l9 !== 62);
if ($t86) { continue 1; }
break 5;
}
} while (false);
do {
$t87 = (($l34 & 4294967279) !== 47);
if ($t87) { break 1; }
$l31 = __sub64($l11, $l5);
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t88 = ($l31 === 0);
if ($t88) { break 21; }
$l31 = __add64($l31, -1);
$t89 = __loadI328U($l7);
$l9 = $t89;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t90 = ($l9 !== 62);
if ($t90) { continue 1; }
break 5;
}
} while (false);
$t91 = ((((($l34 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t91) { break 3; }
$l7 = $l38;
$l31 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t92 = !__ltu64($l31, $l6);
if ($t92) { break 20; }
do {
$t93 = __loadI328S($l7);
$l37 = $t93;
$t94 = F2258::run($l37);
$t95 = $t94 & 1;
if ($t95) { break 1; }
$l9 = 0;
$l36 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = !__ltu64($l36, $l6);
if ($t96) { break 22; }
$t97 = __loadI328U($l7);
$l33 = $t97;
do {
do {
$l32 = $l9 & 255;
$t98 = ($l32 === 0);
if ($t98) { break 1; }
$l9 = (($l33 === $l32)) ? 0 : $l9;
break 2;
} while (false);
do {
$t99 = ($l33 === 34);
if ($t99) { break 1; }
$t100 = ($l33 === 39);
if ($t100) { break 1; }
do {
$t101 = ($l33 === 62);
if ($t101) { break 1; }
$l9 = 0;
break 3;
} while (false);
$l31 = __sub64($l31, $l35);
$t102 = __ltu64(8, $l31);
if ($t102) { break 8; }
$t103 = (((1 << ($l31 & 63)) & 352) === 0);
if ($t103) { break 8; }
do {
do {
$t104 = (__s32($l34) <= __s32(4294967231));
if ($t104) { break 1; }
$t105 = (__s32($l37) <= __s32(4294967231));
if ($t105) { break 2; }
F645::run(($l4 + 504) & 0xFFFFFFFF, $l38, $l31, 3546845631);
$t106 = __loadI64($l4 + 520);
$l39 = $t106;
__storeI64($l4 + 1168, $l39);
$t107 = __loadI64($l4 + 512);
__storeI64($l4 + 1160, $t107);
$t108 = __loadI64($l4 + 504);
__storeI64($l4 + 1152, $t108);
F831::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 1152) & 0xFFFFFFFF);
$t109 = __loadI64($l4 + 496);
$l31 = $t109;
__storeI64($l4 + 1192, $l31);
$t110 = __loadI64($l4 + 488);
$l40 = $t110;
__storeI64($l4 + 1184, $l40);
$t111 = __loadI32($l4 + 484);
__storeI32($l4 + 1180, $t111);
$t112 = __loadI32($l4 + 480);
$l7 = $t112;
__storeI32($l4 + 1176, $l7);
do {
$t113 = ($l39 < 1);
if ($t113) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l9 = (int)(($l31 < -6917529027641081856));
$l39 = __add64((($l9) ? ((__shru64($l31, 56)) & 31) : $l40), -5);
$t114 = __ltu64(1, $l39);
if ($t114) { break 1; }
do {
do {
$t115 = ($l39 & 0xFFFFFFFF);
if ($t115 === 0) { break 1; } elseif ($t115 === 1) { break 2; } else { break 1; }
} while (false);
$t116 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1058343, 5);
$t117 = $t116;
if ($t117) { break 2; }
break 3;
} while (false);
$t118 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1050824, 6);
$t119 = ($t118 === 0);
if ($t119) { break 2; }
} while (false);
$t120 = F2529::run(($l4 + 1176) & 0xFFFFFFFF);
$t121 = (($t120 & 1) === 0);
if ($t121) { break 2; }
} while (false);
$l39 = __add64($l36, 1);
F2530::run(($l4 + 464) & 0xFFFFFFFF, $l2, $l39, ($l4 + 1176) & 0xFFFFFFFF);
$t122 = __loadI64($l4 + 472);
$l36 = $t122;
$t123 = __loadI64($l4 + 464);
$l40 = $t123;
do {
$t124 = ($l31 < 1);
if ($t124) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
$t125 = !__ltu64($l39, $l36);
if ($t125) { break 27; }
$t126 = __ltu64($l6, $l36);
if ($t126) { break 27; }
$t127 = __ltu64($l40, $l6);
if ($t127) { break 11; }
break 27;
} while (false);
$t128 = ($l31 < 1);
if ($t128) { break 10; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
break 10;
} while (false);
F52::run(1773422815, 305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1773422815, 305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l33;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l36 = __add64($l36, 1);
continue 1;
}
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = __add64($l31, 1);
continue 1;
}
} while (false);
F45::run(1773422815, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1773422815, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t129 = __ltu64($l35, $l6);
if ($t129) { break 2; }
F2531::run($l1);
} while (false);
__storeI64($l1 + 752, $l6);
$t130 = (($l3 & 1) === 0);
if ($t130) { break 2; }
__storeI328($l0, 2);
break 16;
} while (false);
$l32 = ($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t131 = __loadI328U($l32);
$l7 = $t131;
do {
$l31 = __add64($l5, 3);
$l9 = (int)(!__ltu64($l31, $l6));
$t132 = $l9;
if ($t132) { break 1; }
$t133 = ($l7 !== 33);
if ($t133) { break 1; }
$t134 = __loadI328U((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t135 = ($t134 !== 45);
if ($t135) { break 1; }
$t136 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t137 = ($t136 !== 45);
if ($t137) { break 1; }
$l31 = __add64($l5, 4);
F1901::run(($l4 + 8) & 0xFFFFFFFF, $l2, 1248096, $l31);
$t138 = __loadI64($l4 + 16);
$t139 = __loadI64($l4 + 8);
$l5 = (($t139 === 0)) ? $t138 : $l6;
F2532::run($l1, $l2, $l31, $l5);
$l31 = __add64($l5, 3);
$t140 = __ltu64($l31, $l5);
if ($t140) { break 3; }
$l31 = (__ltu64($l6, $l31)) ? $l6 : $l31;
continue 14;
} while (false);
do {
do {
do {
do {
$t141 = !__ltu64((__add64($l5, 8)), $l6);
if ($t141) { break 1; }
$t142 = ($l7 !== 33);
if ($t142) { break 1; }
$t143 = F2528::run($l2, $l5, 1248168);
$t144 = (($t143 & 1) === 0);
if ($t144) { break 2; }
$l31 = __add64($l5, 9);
F1901::run(($l4 + 24) & 0xFFFFFFFF, $l2, 1247784, $l31);
$t145 = __loadI64($l4 + 32);
$t146 = __loadI64($l4 + 24);
$l5 = (($t146 === 0)) ? $t145 : $l6;
do {
do {
do {
$t147 = __loadI32($l1 + 544);
$t148 = __loadI32($l1 + 548);
$t149 = ((int)(($t147 !== 0))) & ((int)(($t148 === 0)));
if ($t149) { break 1; }
$t150 = __loadI32($l1 + 552);
$t151 = ($t150 === 0);
if ($t151) { break 2; }
} while (false);
F2527::run($l1, $l2, $l31, $l5, 0);
break 2;
} while (false);
F2532::run($l1, $l2, $l31, $l5);
} while (false);
$l31 = __add64($l5, 3);
$t152 = __ltu64($l31, $l5);
if ($t152) { break 7; }
$l31 = (__ltu64($l6, $l31)) ? $l6 : $l31;
continue 17;
} while (false);
$t153 = ($l7 === 63);
if ($t153) { break 1; }
$t154 = ($l7 === 47);
if ($t154) { break 2; }
$t155 = ($l7 !== 33);
if ($t155) { break 3; }
} while (false);
$l31 = __add64($l5, 2);
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t156 = __ltu64($l31, $l6);
if ($t156) { break 1; }
$l31 = $l6;
continue 17;
} while (false);
$l31 = __add64($l31, 1);
$t157 = __loadI328U($l7);
$l9 = $t157;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t158 = ($l9 === 62);
if ($t158) { continue 16; }
continue 1;
}
} while (false);
do {
$l35 = __add64($l5, 4);
$t159 = !__ltu64($l35, $l6);
if ($t159) { break 1; }
$t160 = __loadI328U((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t161 = ($t160 !== 116);
if ($t161) { break 1; }
$t162 = __loadI328U((($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t163 = ($t162 !== 62);
if ($t163) { break 1; }
$t164 = __loadI64($l1 + 472);
$t165 = ($t164 !== 0);
if ($t165) { break 1; }
$t166 = __loadI64($l1 + 448);
$l35 = $t166;
$t167 = __ltu64($l35, 2);
if ($t167) { break 1; }
$l7 = $l22;
do {
$t168 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t168;
$t169 = ($l9 === 100);
if ($t169) { break 1; }
$t170 = ($l9 !== 114);
if ($t170) { break 2; }
$l7 = $l23;
} while (false);
$t171 = __loadI64($l1 + 280);
$t172 = __loadI32($l1 + 440);
$l31 = __add64($l35, -1);
$t173 = __loadI32((($t172 + (((($l31 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t173;
$t174 = !__ltu64($l33, $t171);
if ($t174) { break 6; }
$t175 = __loadI32($l1 + 272);
$l33 = ($t175 + (__mul32($l33, 28))) & 0xFFFFFFFF;
$t176 = __loadI3216U($l33 + 24);
$t177 = __loadI3216U($l7);
$t178 = ($t176 !== $t177);
if ($t178) { break 1; }
$t179 = __loadI328U($l33 + 27);
$t180 = $t179;
if ($t180) { break 1; }
__storeI64($l1 + 448, $l31);
$l31 = __add64($l5, 5);
$t181 = ($l9 !== 114);
if ($t181) { continue 15; }
$t182 = __loadI32($l1 + 760);
$t183 = ($t182 === 4294967295);
if ($t183) { continue 15; }
$t184 = __loadI32($l1 + 776);
$t185 = $t184;
if ($t185) { continue 15; }
$t186 = F2533::run($l1);
$t187 = __loadI32($l1 + 760);
$t188 = ($t186 !== $t187);
if ($t188) { continue 15; }
$t189 = F2534::run($l1);
$t190 = (($t189 & 1) === 0);
if ($t190) { continue 15; }
__storeI64($l1 + 752, $l31);
__storeI328($l0 + 20, 1);
__storeI328($l0, 1);
$t191 = __loadI64($l1 + 592);
$l5 = $t191;
__storeI64($l10, $l5);
$t192 = __loadI64($l1 + 600);
__storeI64($l10 + 8, $t192);
$t193 = __loadI64($l1 + 608);
__storeI64($l10 + 16, $t193);
$t194 = __loadI64($l1 + 616);
__storeI64($l10 + 24, $t194);
$t195 = __loadI32($l1 + 768);
__storeI32($l0 + 16, $t195);
__storeI6432($l0 + 12, $l5);
$t196 = __loadI32($l1 + 760);
__storeI32($l0 + 8, $t196);
break 17;
} while (false);
$l35 = __add64($l5, 2);
$l31 = (__ltu64($l35, $l6)) ? $l6 : $l35;
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t197 = __ltu64($l35, $l6);
if ($t197) { break 1; }
$l35 = $l31;
break 15;
} while (false);
$t198 = __loadI328U($l7);
$l9 = ($t198 + 4294967287) & 0xFFFFFFFF;
$t199 = ($l9 > 23);
if ($t199) { break 14; }
$t200 = ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t200) { break 14; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
do {
$t201 = ((((($l7 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t201) { break 1; }
$t202 = ($l7 !== 116);
if ($t202) { break 12; }
$t203 = $l9;
if ($t203) { break 12; }
$t204 = __loadI32($l1 + 544);
$t205 = $t204;
if ($t205) { break 12; }
$t206 = __loadI64($l1 + 472);
$t207 = ($t206 !== 0);
if ($t207) { break 12; }
$t208 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t208;
do {
$l33 = ($l5 & 0xFFFFFFFF);
$t209 = __loadI328U((($l25 + $l33) & 0xFFFFFFFF));
$l9 = $t209;
$t210 = ($l9 !== 114);
if ($t210) { break 1; }
$t211 = ($l7 === 62);
if ($t211) { break 11; }
} while (false);
$t212 = ($l9 !== 100);
if ($t212) { break 12; }
do {
$t213 = ($l7 === 62);
if ($t213) { break 1; }
$t214 = ($l7 !== 32);
if ($t214) { break 13; }
} while (false);
$t215 = F2533::run($l1);
$l9 = $t215;
$t216 = __loadI64($l1 + 280);
$t217 = !__ltu64($l9, $t216);
if ($t217) { break 6; }
$t218 = __loadI32($l1 + 272);
$t219 = __loadI3216U((((($t218 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t220 = __loadI3216U($l1 + 576);
$t221 = ($t219 !== $t220);
if ($t221) { break 12; }
do {
$t222 = ($l7 !== 62);
if ($t222) { break 1; }
$t223 = __loadI32($l1 + 760);
$t224 = ($t223 === 4294967295);
if ($t224) { break 12; }
$t225 = __loadI32($l1 + 776);
$t226 = $t225;
if ($t226) { break 12; }
$t227 = __loadI32($l1 + 728);
$t228 = __loadI32($l1 + 772);
$l7 = $t228;
$l9 = ($t227 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t229 = __loadI64($l1 + 736);
$l35 = $t229;
$l31 = $l7;
$l35 = (__ltu64($l31, $l35)) ? $l35 : $l31;
$l31 = __sub64($l35, $l31);
$l33 = ($l35 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t230 = ($l31 === 0);
if ($t230) { break 1; }
$t231 = __loadI32($l9);
$t232 = $t231;
if ($t232) { break 2; }
$l33 = $l7;
} while (false);
$l7 = ($l33 + 1) & 0xFFFFFFFF;
$t233 = ($l7 === 0);
if ($t233) { break 11; }
__storeI32($l1 + 772, $l7);
break 14;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t234 = ($l7 === 0);
if ($t234) { break 9; }
__storeI32($l1 + 772, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l31 = __add64($l31, -1);
continue 1;
}
} while (false);
$t235 = !__ltu64((__add64($l5, 12)), $l6);
if ($t235) { break 12; }
$t236 = F2528::run($l2, __add64($l5, 4), 1248312);
$t237 = (($t236 & 1) === 0);
if ($t237) { break 12; }
$l36 = __add64($l5, 11);
$l39 = (__ltu64($l36, $l6)) ? $l6 : $l36;
$l7 = ($l27 + $l33) & 0xFFFFFFFF;
$l31 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t238 = __ltu64($l31, $l6);
if ($t238) { break 1; }
$l31 = $l39;
break 11;
} while (false);
do {
$t239 = __loadI328U($l7);
$t240 = ($t239 + 4294967262) & 0xFFFFFFFF;
if ($t240 === 0) { break 11; } elseif ($t240 === 1) { break 1; } elseif ($t240 === 2) { break 1; } elseif ($t240 === 3) { break 1; } elseif ($t240 === 4) { break 14; } else { break 1; }
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = __add64($l31, 1);
continue 1;
}
} while (false);
F2531::run($l1);
$l31 = $l35;
continue 13;
} while (false);
__storeI328($l0, 0);
break 14;
} while (false);
F45::run(874170571, 461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 534);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 669);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 1222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 1232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = __add64($l31, 1);
$t241 = !__ltu64($l39, $l6);
if ($t241) { break 3; }
$l33 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t242 = __loadI328U($l33);
$t243 = ($t242 !== 34);
if ($t243) { break 3; }
$t244 = __loadI328U((($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t245 = ($t244 !== 62);
if ($t245) { break 3; }
do {
$t246 = __loadI32($l1 + 760);
$t247 = ($t246 === 4294967295);
if ($t247) { break 1; }
$t248 = __loadI32($l1 + 776);
$t249 = $t248;
if ($t249) { break 1; }
$t250 = __loadI32($l1 + 728);
$t251 = __loadI32($l1 + 772);
$l7 = $t251;
$l9 = ($t250 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t252 = __loadI64($l1 + 736);
$l35 = $t252;
$l5 = $l7;
$l35 = (__ltu64($l5, $l35)) ? $l35 : $l5;
$l5 = __sub64($l35, $l5);
$l32 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t253 = ($l5 === 0);
if ($t253) { break 1; }
$t254 = __loadI32($l9);
$t255 = $t254;
if ($t255) { break 2; }
$l32 = $l7;
} while (false);
$l7 = ($l32 + 1) & 0xFFFFFFFF;
$t256 = ($l7 === 0);
if ($t256) { break 3; }
__storeI32($l1 + 772, $l7);
break 4;
} while (false);
do {
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t257 = ($l7 === 0);
if ($t257) { break 1; }
__storeI32($l1 + 772, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l5 = __add64($l5, -1);
continue 2;
} while (false);
break;
}
F45::run(874170571, 1384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 1394);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t258 = __loadI32($l1 + 376);
$l9 = $t258;
do {
do {
do {
$l5 = __sub64($l31, $l36);
$l32 = ($l5 & 0xFFFFFFFF);
$t259 = ($l32 === 0);
if ($t259) { break 1; }
$l7 = ($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t260 = __loadI328S($l7);
$t261 = (__s32($t260) <= __s32(4294967231));
if ($t261) { break 2; }
$t262 = __loadI328S($l33);
$t263 = (__s32($t262) <= __s32(4294967231));
if ($t263) { break 3; }
F98::run($l20, $l7, $l5);
} while (false);
$t264 = __loadI32($l1 + 352);
$l33 = $t264;
$t265 = __loadI3216U($l1 + 578);
$l37 = $t265;
$t266 = F74::run($l19, 12, 1748341143);
$l7 = $t266;
__storeI32($l7 + 8, $l32);
__storeI32($l7 + 4, $l9);
__storeI32($l7, $l37);
$t267 = __loadI3216U($l1 + 572);
$t268 = F2535::run($l1, 1, $t267, 0, $l33, 1);
$t269 = __loadI3216U($l1 + 572);
$t270 = F2536::run($l1, $t268, $t269, 0);
$l31 = __add64($l31, 2);
continue 7;
} while (false);
F52::run(874170571, 1418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 1418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t271 = F2533::run($l1);
$l7 = $t271;
do {
$t272 = __loadI64($l1 + 280);
$t273 = !__ltu64($l7, $t272);
if ($t273) { break 1; }
$t274 = __loadI32($l1 + 272);
$t275 = __loadI3216U((((($t274 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t276 = __loadI3216U($l1 + 568);
$t277 = ($t275 !== $t276);
if ($t277) { break 3; }
F2537::run($l1);
do {
$t278 = __loadI32($l1 + 760);
$t279 = ($t278 === 4294967295);
if ($t279) { break 1; }
$t280 = __loadI32($l1 + 776);
$t281 = $t280;
if ($t281) { break 1; }
__storeI32($l1 + 772, 0);
} while (false);
$t282 = __loadI3216U($l1 + 576);
$t283 = __loadI32($l1 + 352);
$t284 = F2535::run($l1, 1, $t282, 0, $t283, 0);
$t285 = __loadI3216U($l1 + 576);
$t286 = F2536::run($l1, $t284, $t285, 0);
$l31 = __add64($l5, 4);
continue 5;
} while (false);
F48::run(874170571, 1088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t287 = __loadI3216U($l1 + 572);
$t288 = __loadI32($l1 + 352);
$t289 = F2535::run($l1, 1, $t287, 0, $t288, 0);
$t290 = __loadI3216U($l1 + 572);
$t291 = F2536::run($l1, $t289, $t290, 0);
$l31 = __add64($l5, 4);
continue 3;
} while (false);
$l39 = (__ltu64($l35, $l6)) ? $l6 : $l35;
$l7 = $l32;
$l31 = $l35;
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
$t292 = !__ltu64($l31, $l6);
if ($t292) { break 1; }
$t293 = __loadI328U($l7);
$t294 = F2258::run($t293);
$t295 = $t294 & 1;
if ($t295) { break 2; }
$l39 = $l31;
} while (false);
$t296 = F2538::run($l2, $l35, $l39);
$l41 = $t296 & 1;
$t297 = $l41;
if ($t297) { break 4; }
do {
$t298 = !__ltu64($l5, $l39);
if ($t298) { break 1; }
$t299 = !__ltu64($l6, $l39);
if ($t299) { break 4; }
} while (false);
F48::run(874170571, 1518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = __add64($l31, 1);
continue 1;
}
} while (false);
$t300 = __loadI328S($l32);
$t301 = (__s32($t300) <= __s32(4294967231));
if ($t301) { break 7; }
do {
$t302 = ($l39 === $l6);
if ($t302) { break 1; }
$t303 = __loadI328S((($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t304 = (__s32($t303) <= __s32(4294967231));
if ($t304) { break 7; }
} while (false);
F645::run(($l4 + 408) & 0xFFFFFFFF, $l32, __sub64($l39, $l35), 1748341143);
$t305 = __loadI64($l4 + 424);
$l36 = $t305;
__storeI64($l4 + 904, $l36);
$t306 = __loadI64($l4 + 416);
__storeI64($l4 + 896, $t306);
$t307 = __loadI64($l4 + 408);
__storeI64($l4 + 888, $t307);
F831::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 888) & 0xFFFFFFFF);
$t308 = __loadI64($l4 + 400);
$l5 = $t308;
$t309 = __loadI64($l4 + 392);
$l31 = $t309;
$t310 = __loadI32($l4 + 388);
$l9 = $t310;
$t311 = __loadI32($l4 + 384);
$l7 = $t311;
do {
$t312 = ($l36 < 1);
if ($t312) { break 1; }
F64::run(($l4 + 888) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 964, $l9);
__storeI64($l4 + 976, $l5);
__storeI64($l4 + 968, $l31);
$l9 = (int)(($l5 < -6917529027641081856));
$l42 = ($l9) ? ((__shru64($l5, 56)) & 31) : $l31;
__storeI32($l4 + 960, $l7);
$l32 = ($l9) ? (($l4 + 960) & 0xFFFFFFFF) : $l7;
break 2;
} while (false);
__storeI64($l4 + 976, 0);
__storeI64($l4 + 968, 0);
__storeI32($l4 + 964, 0);
__storeI32($l4 + 960, 1097345);
$t313 = !__ltu64($l5, $l39);
if ($t313) { break 4; }
$t314 = __ltu64($l6, $l39);
if ($t314) { break 4; }
$t315 = __loadI328S($l32);
$t316 = (__s32($t315) <= __s32(4294967231));
if ($t316) { break 3; }
do {
$t317 = ($l39 === $l6);
if ($t317) { break 1; }
$t318 = __loadI328S((($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t319 = (__s32($t318) <= __s32(4294967231));
if ($t319) { break 3; }
} while (false);
$l42 = __sub64($l39, $l35);
} while (false);
$l38 = 0;
do {
$l43 = (int)(($l42 !== 3));
$t320 = $l43;
if ($t320) { break 1; }
$t321 = F21::run($l32, 1056717, 3);
$l38 = (int)(($t321 === 0));
} while (false);
$t322 = __loadI32($l1 + 544);
$t323 = __loadI32($l1 + 548);
$l44 = (((int)(($t322 !== 0))) & ((int)(($t323 === 0)))) | $l38;
$t324 = __loadI64($l1 + 376);
$l45 = $t324;
$t325 = __loadI64($l1 + 352);
$l5 = $t325;
$l40 = $l5 & 4294967295;
$l46 = __sub64(1, $l40);
$l37 = __mul32((($l5 & 0xFFFFFFFF)), 12);
$l31 = $l39;
$l36 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l47 = 0;
do {
do {
do {
do {
do {
do {
$t326 = !__ltu64($l36, $l6);
if ($t326) { break 1; }
$l7 = ($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t327 = ($l6 === $l5);
if ($t327) { break 2; }
do {
$t328 = __loadI328U($l7);
$l33 = $t328;
$l9 = ($l33 + 4294967287) & 0xFFFFFFFF;
$t329 = ($l9 > 23);
if ($t329) { break 1; }
$t330 = ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t330) { break 1; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = __add64($l5, 1);
$l5 = $l31;
continue 2;
} while (false);
break;
}
do {
$t331 = ($l33 === 47);
if ($t331) { break 1; }
$l9 = $l7;
$l48 = $l5;
$t332 = ($l33 !== 62);
if ($t332) { break 3; }
$l31 = __add64($l5, 1);
break 2;
} while (false);
$l31 = __add64($l5, 1);
$l36 = $l31;
$t333 = !__ltu64($l31, $l6);
if ($t333) { continue 7; }
$l36 = $l31;
$t334 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t335 = ($t334 !== 62);
if ($t335) { continue 7; }
$l31 = __add64($l5, 2);
$l47 = 1;
} while (false);
$t336 = __loadI64($l1 + 352);
$l5 = $t336;
$l49 = __sub64($l5, $l40);
$t337 = __ltu64($l5, $l49);
if ($t337) { break 3; }
$t338 = __loadI32($l1 + 556);
$t339 = ($t338 === 0);
if ($t339) { break 4; }
do {
$t340 = !__ltu64($l40, $l5);
if ($t340) { break 1; }
__storeI64($l1 + 352, $l40);
} while (false);
do {
$t341 = __loadI64($l1 + 376);
$t342 = !__ltu64($l45, $t341);
if ($t342) { break 1; }
__storeI64($l1 + 376, $l45);
} while (false);
$l7 = 1;
do {
$t343 = ($l42 !== 8);
if ($t343) { break 1; }
$t344 = __loadI64($l32);
$l7 = $l47 | ((int)(($t344 !== 7310575213499737460)));
} while (false);
do {
$t345 = __loadI64($l4 + 976);
$t346 = ($t345 < 1);
if ($t346) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t347 = $l7;
if ($t347) { continue 13; }
$t348 = __loadI32($l1 + 556);
$l7 = ($t348 + 1) & 0xFFFFFFFF;
$t349 = ($l7 === 0);
if ($t349) { break 2; }
__storeI32($l1 + 556, $l7);
continue 13;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t350 = __ltu64($l48, $l6);
if ($t350) { break 1; }
$l36 = $l6;
break 6;
} while (false);
do {
do {
$t351 = __loadI328U($l9);
$l33 = $t351;
$l34 = ($l33 + 4294967287) & 0xFFFFFFFF;
$t352 = ($l34 > 23);
if ($t352) { break 1; }
$t353 = ((1 << ($l34 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t353) { break 2; }
} while (false);
do {
$l33 = ($l33 + 4294967249) & 0xFFFFFFFF;
$t354 = ($l33 > 15);
if ($t354) { break 1; }
$t355 = ((1 << ($l33 & 31)) & 0xFFFFFFFF) & 49153;
if ($t355) { break 2; }
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l31 = __add64($l48, 1);
$l48 = $l31;
continue 2;
} while (false);
break;
}
$l36 = $l48;
$t356 = ($l48 !== $l5);
if ($t356) { break 4; }
$l31 = __add64($l5, 1);
$l36 = $l31;
continue 5;
} while (false);
F45::run(874170571, 1596);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(776167931, 478);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
$l34 = (int)(($l42 !== 4));
$t357 = ($l34 | $l44) & 1;
if ($t357) { break 1; }
do {
do {
do {
$t358 = __loadI32($l32);
$t359 = ($t358 === 1819112552);
if ($t359) { break 1; }
$t360 = __loadI32($l32);
$t361 = ($t360 === 1684104552);
if ($t361) { break 1; }
$t362 = __loadI32($l32);
$t363 = ($t362 !== 2036625250);
if ($t363) { break 2; }
} while (false);
$t364 = F2539::run($l1);
$t365 = ($t364 !== 0);
if ($t365) { break 2; }
} while (false);
$t366 = __loadI32($l32);
$t367 = ($t366 !== 1819112552);
if ($t367) { break 2; }
$t368 = __loadI64($l1 + 448);
$t369 = __ltu64($t368, 2);
if ($t369) { break 2; }
$t370 = __loadI64($l1 + 280);
$t371 = __loadI32($l1 + 440);
$t372 = __loadI32((($t371 + 4) & 0xFFFFFFFF));
$l7 = $t372;
$t373 = !__ltu64($l7, $t370);
if ($t373) { break 3; }
$t374 = __loadI64($l1 + 400);
$t375 = __loadI32($l1 + 272);
$t376 = __loadI3216U((((($t375 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t376;
$t377 = !__ltu64($l7, $t374);
if ($t377) { break 4; }
$t378 = __loadI32($l1 + 392);
$l7 = ($t378 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t379 = __loadI64($l7 + 16);
$l5 = $t379;
$t380 = __loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
$t381 = ((($l9) ? ((__shru64($l5, 56)) & 31) : $t380) !== 4);
if ($t381) { break 2; }
$t382 = __loadI32($l7);
$t383 = __loadI32((($l9) ? $l7 : $t382));
$t384 = ($t383 !== 1819112552);
if ($t384) { break 2; }
} while (false);
do {
$t385 = __loadI64($l4 + 976);
$t386 = ($t385 < 1);
if ($t386) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
do {
$t387 = __loadI64($l1 + 352);
$t388 = !__ltu64($l40, $t387);
if ($t388) { break 1; }
__storeI64($l1 + 352, $l40);
} while (false);
$t389 = __loadI64($l1 + 376);
$t390 = !__ltu64($l45, $t389);
if ($t390) { continue 15; }
__storeI64($l1 + 376, $l45);
continue 15;
} while (false);
do {
$l50 = $l44 & 1;
$t391 = ($l50 === 0);
if ($t391) { break 1; }
do {
$t392 = ($l38 === 0);
if ($t392) { break 1; }
$t393 = F2540::run($l1, 1248264);
$l41 = $t393;
break 7;
} while (false);
$t394 = F2541::run($l1, $l2, $l35, $l39);
$l41 = $t394;
break 6;
} while (false);
$t395 = $l41;
if ($t395) { break 3; }
$t396 = F2540::run($l1, ($l4 + 960) & 0xFFFFFFFF);
$l41 = $t396;
break 4;
} while (false);
F48::run(874170571, 1648);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1643);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t397 = F2541::run($l1, $l2, $l35, $l39);
$l41 = $t397;
} while (false);
__storeI64($l4 + 664, -5764607523034234880);
__storeI64($l4 + 656, $l42);
__storeI32($l4 + 652, 0);
__storeI32($l4 + 648, $l32);
do {
$t398 = __loadI32($l1 + 544);
$t399 = $t398;
if ($t399) { break 1; }
$t400 = __loadI64($l1 + 472);
$t401 = ($t400 !== 0);
if ($t401) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t402 = __loadI64($l1 + 424);
$l5 = $t402;
$t403 = !__ltu64(($l41 & 65535), $l5);
if ($t403) { break 1; }
$t404 = __loadI32($l1 + 416);
$l33 = $t404;
$l7 = $l41 & 65535;
$t405 = __loadI32((($l33 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t405;
$t406 = (($l9 & 74) === 0);
if ($t406) { break 12; }
do {
do {
$t407 = __loadI3216U($l1 + 572);
$t408 = ($l7 === $t407);
if ($t408) { break 1; }
$t409 = __loadI3216U($l1 + 574);
$t410 = ($l7 === ($t409 & 65535));
if ($t410) { break 1; }
do {
$t411 = (($l9 & 2) === 0);
if ($t411) { break 1; }
F2542::run($l1, 1248456, 256);
} while (false);
$t412 = __loadI3216U($l23);
$t413 = ($l7 !== $t412);
if ($t413) { break 2; }
$t414 = F2533::run($l1);
$l7 = $t414;
$t415 = __loadI64($l1 + 280);
$t416 = !__ltu64($l7, $t415);
if ($t416) { break 8; }
$t417 = __loadI32($l1 + 272);
$t418 = __loadI3216U((((($t417 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t419 = __loadI3216U($l1 + 568);
$t420 = ($t418 === $t419);
if ($t420) { break 14; }
F2542::run($l1, 1248432, 16384);
F2542::run($l1, 1247952, 16384);
F2542::run($l1, 1248192, 16384);
F2542::run($l1, 1247664, 32768);
F2542::run($l1, 1247688, 32768);
$t421 = F2533::run($l1);
$l7 = $t421;
$t422 = __loadI64($l1 + 280);
$t423 = !__ltu64($l7, $t422);
if ($t423) { break 9; }
$t424 = __loadI32($l1 + 272);
$l7 = ($t424 + (__mul32($l7, 28))) & 0xFFFFFFFF;
$t425 = __loadI328U($l7 + 26);
$t426 = ($t425 !== 1);
if ($t426) { break 14; }
$t427 = __loadI64($l1 + 400);
$t428 = __loadI3216U($l7 + 24);
$l7 = $t428;
$t429 = !__ltu64($l7, $t427);
if ($t429) { break 10; }
$t430 = __loadI32($l1 + 392);
$l7 = ($t430 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t431 = __loadI64($l7 + 16);
$l5 = $t431;
$t432 = __loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
$t433 = ((($l9) ? ((__shru64($l5, 56)) & 31) : $t432) !== 5);
if ($t433) { break 14; }
$t434 = __loadI32($l7);
$t435 = F21::run(($l9) ? $l7 : $t434, 1058726, 5);
$t436 = $t435;
if ($t436) { break 14; }
$t437 = __loadI3216U($l1 + 568);
$t438 = F2535::run($l1, 1, $t437, 0, 0, 0);
$t439 = __loadI3216U($l1 + 568);
$t440 = F2536::run($l1, $t438, $t439, 0);
break 14;
} while (false);
$t441 = F2533::run($l1);
$l7 = $t441;
$t442 = __loadI64($l1 + 280);
$l35 = $t442;
$t443 = !__ltu64($l7, $l35);
if ($t443) { break 3; }
$t444 = __loadI32($l1 + 272);
$t445 = __loadI3216U((((($t444 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t445;
$t446 = __loadI3216U($l1 + 576);
$t447 = ($l7 === $t446);
if ($t447) { break 13; }
$t448 = !__ltu64($l7, $l5);
if ($t448) { break 4; }
do {
$t449 = __loadI328U((($l33 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t450 = $t449 & 48;
if ($t450) { break 1; }
F2542::run($l1, 1248432, 8192);
F2542::run($l1, 1247952, 8192);
$t451 = __loadI64($l1 + 280);
$l35 = $t451;
} while (false);
$t452 = F2533::run($l1);
$l7 = $t452;
$t453 = !__ltu64($l7, $l35);
if ($t453) { break 5; }
$t454 = __loadI32($l1 + 272);
$l7 = ($t454 + (__mul32($l7, 28))) & 0xFFFFFFFF;
$t455 = __loadI328U($l7 + 26);
$t456 = ($t455 !== 1);
if ($t456) { break 13; }
$t457 = __loadI64($l1 + 400);
$t458 = __loadI3216U($l7 + 24);
$l7 = $t458;
$t459 = !__ltu64($l7, $t457);
if ($t459) { break 6; }
$t460 = __loadI32($l1 + 392);
$l7 = ($t460 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t461 = __loadI64($l7 + 16);
$l5 = $t461;
$t462 = __loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
$t463 = ((($l9) ? ((__shru64($l5, 56)) & 31) : $t462) !== 5);
if ($t463) { break 13; }
do {
$t464 = __loadI32($l7);
$l7 = ($l9) ? $l7 : $t464;
$t465 = __loadI6432U((($l7 + 1) & 0xFFFFFFFF));
$t466 = __loadI6432U($l7);
$l5 = ($t465 << (32 & 63)) | $t466;
$t467 = ($l5 === 7233173975518767220);
if ($t467) { break 1; }
$t468 = ($l5 === 8747238844642845300);
if ($t468) { break 1; }
$t469 = ($l5 === 8390047116561442420);
if ($t469) { break 1; }
$t470 = ($l5 !== 7308324465885208948);
if ($t470) { break 14; }
$t471 = __loadI3216U($l1 + 568);
$t472 = F2535::run($l1, 1, $t471, 0, 0, 0);
$t473 = __loadI3216U($l1 + 568);
$t474 = F2536::run($l1, $t472, $t473, 0);
$t475 = __loadI3216U($l1 + 576);
$t476 = F2535::run($l1, 1, $t475, 0, 0, 0);
$t477 = __loadI3216U($l1 + 576);
$t478 = F2536::run($l1, $t476, $t477, 0);
break 14;
} while (false);
$t479 = __loadI3216U($l1 + 576);
$t480 = F2535::run($l1, 1, $t479, 0, 0, 0);
$t481 = __loadI3216U($l1 + 576);
$t482 = F2536::run($l1, $t480, $t481, 0);
break 13;
} while (false);
$t483 = (($l9 & 8) === 0);
if ($t483) { break 11; }
$t484 = F2533::run($l1);
$l7 = $t484;
$t485 = __loadI64($l1 + 280);
$t486 = !__ltu64($l7, $t485);
if ($t486) { break 9; }
$t487 = __loadI64($l1 + 424);
$t488 = __loadI32($l1 + 272);
$t489 = __loadI3216U((((($t488 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t489;
$t490 = !__ltu64($l7, $t487);
if ($t490) { break 10; }
$t491 = __loadI32($l1 + 416);
$t492 = __loadI328U((($t491 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t493 = (($t492 & 8) === 0);
if ($t493) { break 12; }
F2543::run($l1);
break 12;
} while (false);
F48::run(1771844996, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 285);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 294);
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
$t494 = F63::run(1248120, ($l4 + 648) & 0xFFFFFFFF);
$t495 = $t494;
if ($t495 === 0) { break 7; } elseif ($t495 === 1) { break 6; } elseif ($t495 === 2) { break 8; } elseif ($t495 === 3) { break 8; } elseif ($t495 === 4) { break 5; } elseif ($t495 === 5) { break 4; } elseif ($t495 === 6) { break 2; } elseif ($t495 === 7) { break 2; } elseif ($t495 === 8) { break 2; } elseif ($t495 === 9) { break 2; } elseif ($t495 === 10) { break 3; } elseif ($t495 === 11) { break 1; } else { break 9; }
} while (false);
F2542::run($l1, 1248072, 65536);
break 8;
} while (false);
F2542::run($l1, 1248432, 32768);
F2542::run($l1, 1247952, 32768);
F2542::run($l1, 1248192, 32768);
F2542::run($l1, 1248048, 32768);
F2542::run($l1, 1247928, 32768);
F2542::run($l1, 1247856, 32768);
} while (false);
F2542::run($l1, 1247664, 32768);
F2542::run($l1, 1247688, 32768);
break 6;
} while (false);
F2542::run($l1, 1247736, 4096);
F2542::run($l1, 1248408, 4096);
break 5;
} while (false);
F2542::run($l1, 1247736, 2048);
break 4;
} while (false);
F2542::run($l1, 1247760, 512);
break 3;
} while (false);
F2542::run($l1, 1247640, 131072);
break 2;
} while (false);
F2542::run($l1, 1247904, 1024);
F2542::run($l1, 1248384, 1024);
} while (false);
do {
$t496 = __loadI32($l1 + 760);
$l33 = $t496;
$t497 = ($l33 === 4294967295);
if ($t497) { break 1; }
$t498 = __loadI32($l1 + 776);
$t499 = $t498;
if ($t499) { break 1; }
do {
$t500 = __loadI3216U($l1 + 568);
$t501 = (($l41 & 65535) === $t500);
if ($t501) { break 1; }
$t502 = ($l42 !== 5);
if ($t502) { break 2; }
$t503 = F21::run($l32, 1059871, 5);
$t504 = ($t503 === 0);
if ($t504) { break 1; }
$t505 = F21::run($l32, 1050892, 5);
$t506 = $t505;
if ($t506) { break 2; }
} while (false);
$t507 = __loadI64($l1 + 448);
$l5 = __add64($t507, 1);
$t508 = __loadI32($l1 + 440);
$l7 = $t508;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t509 = ($l5 === 0);
if ($t509) { break 2; }
$t510 = __loadI32($l7);
$l9 = $t510;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t511 = ($l9 !== $l33);
if ($t511) { continue 1; }
break 3;
}
} while (false);
__storeI64($l1 + 536, 0);
__storeI32($l1 + 760, 4294967295);
} while (false);
$t512 = __loadI3216U($l23);
$t513 = (($l41 & 65535) !== $t512);
if ($t513) { break 1; }
F2537::run($l1);
} while (false);
$l51 = ($l49 & 0xFFFFFFFF);
$l52 = $l44 ^ 1;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t514 = $l34;
if ($t514) { break 1; }
$t515 = ($l51 === 0);
if ($t515) { break 1; }
$t516 = __loadI32($l32);
$t517 = ((((int)(($t516 === 1635018093))) & $l52) === 0);
if ($t517) { break 1; }
$t518 = __loadI32($l1 + 556);
$t519 = $t518;
if ($t519) { break 1; }
$l48 = 0;
__storeI64($l30, 0);
__storeI64($l30 + 8, 0);
__storeI32($l30 + 16, 0);
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI32($l29 + 16, 0);
$l53 = 1097345;
__storeI32($l4 + 1176, 1097345);
__storeI32($l4 + 1152, 1097345);
$l5 = $l49 & 4294967295;
$l54 = 0;
$l46 = 0;
$l45 = 0;
$l35 = $l40;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t520 = ($l5 === 0);
if ($t520) { break 2; }
$t521 = __loadI64($l1 + 352);
$t522 = !__ltu64($l35, $t521);
if ($t522) { break 4; }
$t523 = __loadI64($l1 + 400);
$t524 = __loadI32($l1 + 344);
$l7 = ($t524 + $l37) & 0xFFFFFFFF;
$t525 = __loadI32($l7);
$l33 = $t525;
$t526 = !__ltu64($l33, $t523);
if ($t526) { break 5; }
$t527 = __loadI32((($l7 + 8) & 0xFFFFFFFF));
$l34 = $t527;
$t528 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$l9 = $t528;
__storeI64($l4 + 1096, -5764607523034234880);
__storeI32($l4 + 1084, 0);
$t529 = __loadI32($l1 + 392);
$l7 = ($t529 + (__mul32($l33, 24))) & 0xFFFFFFFF;
$t530 = __loadI32($l7);
$t531 = __loadI64($l7 + 16);
$l36 = $t531;
$l33 = (int)(($l36 < -6917529027641081856));
$l38 = ($l33) ? $l7 : $t530;
__storeI32($l4 + 1080, $l38);
$t532 = __loadI64($l7 + 8);
$l36 = ($l33) ? ((__shru64($l36, 56)) & 31) : $t532;
__storeI64($l4 + 1088, $l36);
do {
do {
$t533 = F302::run(($l4 + 1080) & 0xFFFFFFFF, 1248144);
$t534 = (($t533 & 1) === 0);
if ($t534) { break 1; }
$l36 = $l34;
$t535 = __loadI64($l1 + 376);
$l39 = $t535;
$t536 = __ltu64($l39, (__add64($l36, $l9)));
if ($t536) { break 8; }
$t537 = __loadI32($l20);
F642::run(($l4 + 288) & 0xFFFFFFFF, (((($l39 === 0)) ? 1298624 : $t537) + $l9) & 0xFFFFFFFF, $l36);
$t538 = __loadI64($l4 + 304);
__storeI64($l4 + 1144, $t538);
$t539 = __loadI64($l4 + 296);
__storeI64($l4 + 1136, $t539);
$t540 = __loadI64($l4 + 288);
__storeI64($l4 + 1128, $t540);
F65::run(($l4 + 264) & 0xFFFFFFFF, ($l4 + 1128) & 0xFFFFFFFF);
$t541 = __loadI64($l4 + 280);
$l36 = $t541;
$t542 = __loadI64($l4 + 272);
$l39 = $t542;
$t543 = __loadI32($l4 + 268);
$l7 = $t543;
$t544 = __loadI32($l4 + 264);
$l9 = $t544;
do {
$t545 = __loadI64($l4 + 1144);
$t546 = ($t545 < 1);
if ($t546) { break 1; }
F64::run(($l4 + 1128) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1112, $l39);
__storeI32($l4 + 1108, $l7);
__storeI32($l4 + 1104, $l9);
__storeI64($l4 + 1120, $l36);
F831::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF);
$t547 = __loadI64($l4 + 256);
$l39 = $t547;
$t548 = __loadI64($l4 + 248);
$l45 = $t548;
$t549 = __loadI32($l4 + 244);
$l7 = $t549;
$t550 = __loadI32($l4 + 240);
$l53 = $t550;
do {
$t551 = ($l36 < 1);
if ($t551) { break 1; }
F64::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
do {
$t552 = ($l48 < 1);
if ($t552) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1192, $l39);
__storeI64($l4 + 1184, $l45);
__storeI32($l4 + 1180, $l7);
__storeI32($l4 + 1176, $l53);
$l48 = $l39;
break 2;
} while (false);
__storeI64($l4 + 1072, -5764607523034234880);
__storeI64($l4 + 1064, $l36);
__storeI32($l4 + 1060, 0);
__storeI32($l4 + 1056, $l38);
$t553 = F302::run(($l4 + 1056) & 0xFFFFFFFF, 1247832);
$t554 = (($t553 & 1) === 0);
if ($t554) { break 1; }
$l36 = $l34;
$t555 = __loadI64($l1 + 376);
$l39 = $t555;
$t556 = __ltu64($l39, (__add64($l36, $l9)));
if ($t556) { break 8; }
$t557 = __loadI32($l20);
F642::run(($l4 + 312) & 0xFFFFFFFF, (((($l39 === 0)) ? 1298624 : $t557) + $l9) & 0xFFFFFFFF, $l36);
$l7 = (int)(($l46 < 1));
$t558 = __loadI64($l4 + 328);
$l46 = $t558;
$t559 = __loadI64($l4 + 320);
$l54 = $t559;
$t560 = __loadI32($l4 + 316);
$l9 = $t560;
$t561 = __loadI32($l4 + 312);
$l33 = $t561;
do {
$t562 = $l7;
if ($t562) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1168, $l46);
__storeI64($l4 + 1160, $l54);
__storeI32($l4 + 1156, $l9);
__storeI32($l4 + 1152, $l33);
} while (false);
$l5 = __add64($l5, -1);
$l37 = ($l37 + 12) & 0xFFFFFFFF;
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
do {
$t563 = (((($l46 < -6917529027641081856)) ? ((__shru64($l46, 56)) & 31) : $l54) !== 0);
if ($t563) { break 1; }
do {
$t564 = ($l46 < 1);
if ($t564) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
$t565 = ($l48 < 1);
if ($t565) { break 2; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
$l9 = (int)(($l48 < -6917529027641081856));
$l5 = __add64((($l9) ? ((__shru64($l48, 56)) & 31) : $l45), -6);
$t566 = __ltu64(5, $l5);
if ($t566) { break 1; }
do {
do {
do {
do {
$t567 = ($l5 & 0xFFFFFFFF);
if ($t567 === 0) { break 1; } elseif ($t567 === 1) { break 3; } elseif ($t567 === 2) { break 4; } elseif ($t567 === 3) { break 5; } elseif ($t567 === 4) { break 5; } elseif ($t567 === 5) { break 2; } else { break 1; }
} while (false);
$t568 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53, 1053413, 6);
$t569 = $t568;
if ($t569) { break 4; }
$t570 = __loadI64($l1 + 40);
$l5 = $t570;
$t571 = __loadI64($l1 + 32);
$t572 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t571) !== 0);
if ($t572) { break 4; }
do {
$t573 = ($l48 < 1);
if ($t573) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
$t574 = __loadI64($l1 + 40);
$l5 = $t574;
} while (false);
do {
$t575 = ($l5 < 1);
if ($t575) { break 1; }
F64::run($l17);
} while (false);
$t576 = __loadI64($l4 + 1168);
__storeI64($l17 + 16, $t576);
$t577 = __loadI64($l4 + 1160);
__storeI64($l17 + 8, $t577);
$t578 = __loadI64($l4 + 1152);
__storeI64($l17, $t578);
break 5;
} while (false);
$t579 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53, 1054444, 11);
$t580 = $t579;
if ($t580) { break 3; }
$t581 = __loadI64($l1 + 64);
$l5 = $t581;
$t582 = __loadI64($l1 + 56);
$t583 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t582) !== 0);
if ($t583) { break 3; }
do {
$t584 = ($l48 < 1);
if ($t584) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
$t585 = __loadI64($l1 + 64);
$l5 = $t585;
} while (false);
do {
$t586 = ($l5 < 1);
if ($t586) { break 1; }
F64::run($l18);
} while (false);
$t587 = __loadI64($l4 + 1168);
__storeI64($l18 + 16, $t587);
$t588 = __loadI64($l4 + 1160);
__storeI64($l18 + 8, $t588);
$t589 = __loadI64($l4 + 1152);
__storeI64($l18, $t589);
break 4;
} while (false);
$t590 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53, 1052062, 7);
$t591 = $t590;
if ($t591) { break 2; }
do {
$t592 = ($l48 < 1);
if ($t592) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
do {
$t593 = __loadI64($l1 + 64);
$t594 = ($t593 < 1);
if ($t594) { break 1; }
F64::run($l18);
} while (false);
$t595 = __loadI64($l4 + 1168);
__storeI64($l18 + 16, $t595);
$t596 = __loadI64($l4 + 1160);
__storeI64($l18 + 8, $t596);
$t597 = __loadI64($l4 + 1152);
__storeI64($l18, $t597);
break 3;
} while (false);
$t598 = __loadI64((($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53));
$l7 = (int)(($t598 === 8314896635104159083));
} while (false);
do {
$t599 = ($l48 < 1);
if ($t599) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
do {
do {
$t600 = ($l7 === 0);
if ($t600) { break 1; }
$t601 = __loadI64($l1 + 88);
$l5 = $t601;
$t602 = __loadI64($l1 + 80);
$t603 = (((int)((((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t602) === 0))) === 0);
if ($t603) { break 2; }
do {
$t604 = ($l5 < 1);
if ($t604) { break 1; }
F64::run($l16);
} while (false);
$t605 = __loadI64($l4 + 1168);
__storeI64($l16 + 16, $t605);
$t606 = __loadI64($l4 + 1160);
__storeI64($l16 + 8, $t606);
$t607 = __loadI64($l4 + 1152);
__storeI64($l16, $t607);
break 3;
} while (false);
$t608 = ($l46 < 1);
if ($t608) { break 2; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
break 2;
} while (false);
$t609 = ($l46 < 1);
if ($t609) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
$t610 = __loadI64($l1 + 424);
$t611 = !__ltu64(($l41 & 65535), $t610);
if ($t611) { break 5; }
do {
$t612 = __loadI32($l1 + 416);
$l55 = $l41 & 65535;
$t613 = __loadI32((($t612 + (($l55 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l53 = $t613;
$l38 = $l44 | ((int)((($l53 & 1) === 0)));
$t614 = (($l47 & $l38) !== 1);
if ($t614) { break 1; }
do {
$t615 = $l50;
if ($t615) { break 1; }
$l38 = 1;
$t616 = __loadI3216U($l1 + 580);
$t617 = __loadI32($l1 + 552);
$t618 = ((((int)(($l55 === $t616))) | ((int)(($t617 !== 0)))) !== 1);
if ($t618) { break 2; }
} while (false);
$l38 = 0;
} while (false);
$l9 = ($l40 & 0xFFFFFFFF);
$l7 = $l53 & 128;
do {
do {
$t619 = __loadI32($l1 + 556);
$t620 = (($l52 & ((int)(($t619 === 0)))) !== 1);
if ($t620) { break 1; }
$t621 = $l7;
if ($t621) { break 1; }
$t622 = F2544::run($l1);
$l5 = $t622;
$t623 = (($l5 & 255) !== 1);
if ($t623) { break 1; }
$t624 = F2545::run($l1, ((__shru64($l5, 32)) & 0xFFFFFFFF), 1, $l41, 0, $l9, $l51);
$l56 = $t624;
break 2;
} while (false);
$t625 = F2535::run($l1, 1, $l41, $l44, $l9, $l51);
$l56 = $t625;
} while (false);
do {
$t626 = ((($l38 & $l52) & 1) === 0);
if ($t626) { break 1; }
$t627 = __loadI32($l1 + 556);
$t628 = $t627;
if ($t628) { break 1; }
$t629 = $l7;
if ($t629) { break 1; }
__storeI64($l4 + 640, -5764607523034234880);
__storeI64($l4 + 632, $l42);
__storeI32($l4 + 628, 0);
__storeI32($l4 + 624, $l32);
$t630 = F386::run(1247880, ($l4 + 624) & 0xFFFFFFFF);
$l7 = $t630;
$t631 = __loadI64($l1 + 496);
$l5 = $t631;
do {
do {
$t632 = (($l7 & 1) === 0);
if ($t632) { break 1; }
$t633 = __ltu64($l5, 8);
if ($t633) { break 2; }
} while (false);
$t634 = ($l42 !== 1);
if ($t634) { break 2; }
$t635 = __loadI328U($l32);
$t636 = ($t635 !== 112);
if ($t636) { break 2; }
$t637 = ($l5 === 0);
if ($t637) { break 2; }
do {
$t638 = __loadI64($l4 + 976);
$t639 = ($t638 < 1);
if ($t639) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t640 = F2536::run($l1, $l56, $l41, 0);
$t641 = __loadI64($l1 + 496);
$l35 = $t641;
$l5 = 0;
$l7 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t642 = ($l35 === $l5);
if ($t642) { continue 32; }
$t643 = __loadI64($l1 + 496);
$t644 = !__ltu64($l5, $t643);
if ($t644) { break 9; }
$t645 = __loadI32($l1 + 488);
$l9 = ($t645 + $l7) & 0xFFFFFFFF;
$t646 = __loadI3216U((($l9 + 4294967288) & 0xFFFFFFFF));
$l33 = $t646;
$t647 = __loadI32((($l9 + 4294967292) & 0xFFFFFFFF));
$t648 = __loadI32($l9);
$t649 = F2535::run($l1, 1, $l33, 0, $t647, $t648);
$t650 = F2536::run($l1, $t649, $l33, 0);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$t651 = F74::run($l15, 12, 1748341143);
$l7 = $t651;
__storeI32($l7 + 8, $l51);
__storeI32($l7 + 4, $l9);
__storeI3216($l7, $l41);
} while (false);
do {
$t652 = __loadI32($l1 + 760);
$t653 = ($l44 | ((int)(($t652 === 4294967295)))) & 1;
if ($t653) { break 1; }
do {
$t654 = ($l42 !== 5);
if ($t654) { break 1; }
$t655 = F21::run($l32, 1058726, 5);
$t656 = $t655;
if ($t656) { break 1; }
$t657 = __loadI32($l1 + 776);
$l7 = ($t657 + 1) & 0xFFFFFFFF;
$t658 = ($l7 === 0);
if ($t658) { break 9; }
__storeI32($l1 + 776, $l7);
break 2;
} while (false);
$t659 = __loadI32($l1 + 776);
$t660 = $t659;
if ($t660) { break 1; }
do {
$t661 = __loadI3216U($l23);
$t662 = ($l55 !== $t661);
if ($t662) { break 1; }
__storeI32($l1 + 772, 0);
break 2;
} while (false);
do {
$t663 = __loadI3216U($l1 + 572);
$t664 = ($l55 === $t663);
if ($t664) { break 1; }
$t665 = __loadI3216U($l1 + 574);
$t666 = ($l55 !== ($t665 & 65535));
if ($t666) { break 2; }
} while (false);
$t667 = __loadI32($l1 + 728);
$t668 = __loadI32($l1 + 772);
$l7 = $t668;
$l9 = ($t667 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t669 = __loadI64($l1 + 736);
$l45 = $t669;
$l5 = $l7;
$l35 = (__ltu64($l5, $l45)) ? $l45 : $l5;
$l5 = __sub64($l35, $l5);
$l57 = ($l35 & 0xFFFFFFFF);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t670 = ($l5 === 0);
if ($t670) { break 1; }
$t671 = __loadI32($l9);
$t672 = $t671;
if ($t672) { break 2; }
$l57 = $l7;
} while (false);
$t673 = $l51;
if ($t673) { break 3; }
$l58 = 1;
break 4;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t674 = ($l7 === 0);
if ($t674) { break 12; }
__storeI32($l1 + 772, $l7);
$l5 = __add64($l5, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l36 = __add64(($l49 & 4294967295), $l40);
$t675 = __loadI32($l1 + 368);
$l59 = $t675;
$t676 = __loadI64($l1 + 376);
$l48 = $t676;
$t677 = __loadI32($l1 + 564);
$l52 = $t677;
$t678 = __loadI32($l1 + 560);
$l51 = $t678;
$t679 = __loadI32($l1 + 344);
$l60 = $t679;
$t680 = __loadI64($l1 + 352);
$l39 = $t680;
$l58 = 1;
$l61 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t681 = ($l40 === $l36);
if ($t681) { break 2; }
$t682 = !__ltu64($l40, $l39);
if ($t682) { break 2; }
do {
$l7 = ($l60 + (__mul32((($l40 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$t683 = __loadI32($l7);
$l47 = $t683;
$t684 = ((((int)(($l47 === $l51))) | ((int)(($l47 === $l52)))) !== 1);
if ($t684) { break 1; }
$t685 = __loadI32($l7 + 8);
$l9 = $t685;
$t686 = ($l9 === 0);
if ($t686) { break 1; }
$t687 = __loadI32($l7 + 4);
$l7 = $t687;
$l5 = __sub64($l48, $l7);
$l35 = (__ltu64($l48, $l5)) ? 0 : $l5;
$l7 = ($l59 + $l7) & 0xFFFFFFFF;
$l5 = $l9;
$l33 = 0;
$l34 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t688 = ($l5 === 0);
if ($t688) { break 2; }
$t689 = ($l35 === 0);
if ($t689) { break 2; }
do {
do {
$t690 = __loadI328U($l7);
$l37 = (($t690 + 4294967248) & 0xFFFFFFFF) & 255;
$l9 = (int)(($l37 < 10));
$t691 = $l9;
if ($t691) { break 1; }
$t692 = (($l33 & 1) === 0);
if ($t692) { break 2; }
break 5;
} while (false);
$t693 = ($l34 > 99999);
if ($t693) { break 1; }
$l34 = ((__mul32($l34, 10)) + $l37) & 0xFFFFFFFF;
} while (false);
$l5 = __add64($l5, -1);
$l35 = __add64($l35, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l33 = $l9;
continue 1;
}
} while (false);
$t694 = (($l33 & 1) === 0);
if ($t694) { break 2; }
} while (false);
do {
$t695 = ($l47 !== $l52);
if ($t695) { break 1; }
$l58 = ($l34) ? ((($l34 < 1000)) ? $l34 : 1000) : $l58;
break 2;
} while (false);
$l61 = (($l34 < 65534)) ? $l34 : 65534;
} while (false);
$l40 = __add64($l40, 1);
continue 1;
}
} while (false);
do {
$t696 = $l61;
if ($t696) { break 1; }
__storeI328($l1 + 797, 1);
break 2;
} while (false);
$t697 = ($l61 === 1);
if ($t697) { break 1; }
$t698 = ($l57 > 999);
if ($t698) { break 1; }
do {
$l7 = ($l57 + $l58) & 0xFFFFFFFF;
$l35 = ((($l7 < 1000)) ? $l7 : 1000);
$t699 = !__ltu64($l45, $l35);
if ($t699) { break 1; }
F1604::run($l21, __sub64($l35, $l45));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t700 = __loadI64($l1 + 736);
$t701 = !__ltu64($t700, $l35);
if ($t701) { break 2; }
$t702 = F74::run($l21, 4, 1748341143);
__storeI32($t702, 0);
continue 1;
}
} while (false);
$t703 = __loadI32($l1 + 772);
$l57 = $t703;
} while (false);
$l5 = $l57;
$l35 = (__ltu64($l5, $l35)) ? $l35 : $l5;
$l7 = ($l57 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t704 = ($l35 === $l5);
if ($t704) { break 2; }
$t705 = __loadI64($l1 + 736);
$l36 = $t705;
$t706 = !__ltu64($l5, $l36);
if ($t706) { break 13; }
do {
$t707 = __loadI32($l1 + 728);
$l9 = $t707;
$t708 = __loadI32((($l9 + $l7) & 0xFFFFFFFF));
$t709 = ($l61 <= $t708);
if ($t709) { break 1; }
do {
$t710 = __loadI64($l1 + 744);
$t711 = ($t710 !== 0);
if ($t711) { break 1; }
__storeI64($l4 + 1192, 0);
__storeI64($l4 + 1184, $l36);
__storeI32($l4 + 1180, 0);
__storeI32($l4 + 1176, $l9);
F530::run(($l4 + 1176) & 0xFFFFFFFF, $l36, $l36, 1748341143);
$t712 = __loadI32($l4 + 1176);
$l9 = $t712;
$t713 = __loadI64($l4 + 1184);
$l36 = $t713;
$t714 = __loadI64($l4 + 1192);
__storeI64($l1 + 744, $t714);
__storeI64($l1 + 736, $l36);
__storeI32($l1 + 732, 0);
__storeI32($l1 + 728, $l9);
} while (false);
__storeI32((($l9 + $l7) & 0xFFFFFFFF), $l61);
} while (false);
$l5 = __add64($l5, 1);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t715 = __loadI32($l1 + 772);
$l57 = $t715;
} while (false);
$t716 = ($l57 > 99999);
if ($t716) { break 1; }
__storeI32($l1 + 772, ($l57 + $l58) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t717 = (($l38 & 1) === 0);
if ($t717) { break 1; }
$t718 = F2536::run($l1, $l56, $l41, $l44);
$l7 = $t718;
$t719 = ($l50 === 0);
if ($t719) { break 2; }
$l9 = 0;
do {
$t720 = ($l42 !== 5);
if ($t720) { break 1; }
$t721 = F21::run($l32, 1058343, 5);
$l9 = (int)(($t721 === 0));
} while (false);
do {
$t722 = __loadI64($l4 + 976);
$t723 = ($t722 < 1);
if ($t723) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t724 = ($l9 === 0);
if ($t724) { continue 32; }
F2530::run(($l4 + 88) & 0xFFFFFFFF, $l2, $l31, 1247568);
$t725 = __loadI64($l4 + 96);
$l5 = $t725;
do {
$t726 = __loadI64($l4 + 88);
$l35 = $t726;
$t727 = !__ltu64($l31, $l35);
if ($t727) { break 1; }
do {
$t728 = (($l7 & 1) === 0);
if ($t728) { break 1; }
F2527::run($l1, $l2, $l31, $l35, 0);
} while (false);
$t729 = __loadI32($l1 + 556);
$t730 = $t729;
if ($t730) { break 1; }
$t731 = __ltu64($l6, $l35);
if ($t731) { break 22; }
$l9 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t732 = __loadI328S($l9);
$t733 = (__s32($t732) <= __s32(4294967231));
if ($t733) { break 23; }
do {
$t734 = ($l35 === $l6);
if ($t734) { break 1; }
$t735 = __loadI328S((($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t736 = (__s32($t735) <= __s32(4294967231));
if ($t736) { break 25; }
} while (false);
__storeI64($l4 + 544, -5764607523034234880);
__storeI32($l4 + 532, 0);
__storeI32($l4 + 528, $l9);
$l36 = __sub64($l35, $l31);
__storeI64($l4 + 536, $l36);
F65::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
$t737 = __loadI64($l4 + 80);
$l31 = $t737;
__storeI64($l4 + 832, $l31);
$t738 = __loadI64($l4 + 72);
$l35 = $t738;
__storeI64($l4 + 824, $l35);
$t739 = __loadI64($l4 + 64);
__storeI64($l4 + 816, $t739);
$l35 = (($l31 < -6917529027641081856)) ? ((__shru64($l31, 56)) & 31) : $l35;
do {
$t740 = ($l31 < 1);
if ($t740) { break 1; }
F64::run(($l4 + 816) & 0xFFFFFFFF);
} while (false);
$t741 = ($l35 === 0);
if ($t741) { break 1; }
F645::run(($l4 + 40) & 0xFFFFFFFF, $l9, $l36, 1748341143);
$t742 = __loadI64($l4 + 40);
$l31 = $t742;
$t743 = __loadI64($l4 + 48);
$l35 = $t743;
$t744 = __loadI64($l4 + 56);
$l36 = $t744;
$t745 = F74::run($l13, 24, 1748341143);
$l9 = $t745;
__storeI64($l9 + 16, $l36);
__storeI64($l9 + 8, $l35);
__storeI64($l9, $l31);
} while (false);
$t746 = (($l7 & 1) === 0);
if ($t746) { break 3; }
F2543::run($l1);
$l31 = $l5;
continue 32;
} while (false);
$t747 = __loadI64($l4 + 976);
$t748 = ($t747 < 1);
if ($t748) { continue 31; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
continue 31;
} while (false);
do {
do {
$t749 = __loadI3216U($l1 + 568);
$t750 = ($l55 !== $t749);
if ($t750) { break 1; }
F2537::run($l1);
break 2;
} while (false);
$t751 = __loadI3216U($l1 + 570);
$t752 = ($l55 !== $t751);
if ($t752) { break 1; }
$t753 = __loadI32($l1 + 780);
$t754 = ($t753 !== 4294967295);
if ($t754) { break 1; }
$t755 = __loadI328U($l1 + 799);
$t756 = $t755 & 1;
if ($t756) { break 1; }
$t757 = __loadI32($l1 + 544);
$t758 = $t757;
if ($t758) { break 1; }
__storeI32($l1 + 780, $l56);
__storeI64($l1 + 784, 0);
__storeI32($l1 + 648, $l56);
$t759 = __loadI64($l1 + 376);
__storeI64($l1 + 640, $t759);
$t760 = __loadI64($l1 + 352);
__storeI64($l1 + 632, $t760);
$t761 = __loadI64($l1 + 280);
__storeI64($l1 + 624, $t761);
} while (false);
do {
$t762 = $l43;
if ($t762) { break 1; }
$t763 = F21::run($l32, 1057868, 3);
$t764 = $t763;
if ($t764) { break 1; }
__storeI328($l1 + 584, 1);
} while (false);
do {
$t765 = (($l53 & 4) === 0);
if ($t765) { break 1; }
__storeI64($l4 + 616, -5764607523034234880);
__storeI32($l4 + 604, 0);
__storeI32($l4 + 600, $l32);
__storeI64($l4 + 608, $l42);
F2530::run(($l4 + 224) & 0xFFFFFFFF, $l2, $l31, ($l4 + 600) & 0xFFFFFFFF);
$t766 = __loadI64($l4 + 232);
$l35 = $t766;
$t767 = __loadI64($l4 + 224);
$l5 = $t767;
do {
$t768 = ($l42 !== 8);
if ($t768) { break 1; }
$t769 = __loadI64($l32);
$t770 = ($t769 !== 7018141357218227572);
if ($t770) { break 1; }
$t771 = !__ltu64($l31, $l5);
if ($t771) { break 1; }
$t772 = !__ltu64($l31, $l6);
if ($t772) { break 13; }
do {
do {
$t773 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t773;
$t774 = ($l9 !== 13);
if ($t774) { break 1; }
$l36 = __add64($l31, 1);
$t775 = __ltu64($l36, $l5);
if ($t775) { break 2; }
$l31 = $l36;
break 3;
} while (false);
$l31 = __add64($l31, (((int)(($l9 === 10)))));
break 2;
} while (false);
$t776 = !__ltu64($l36, $l6);
if ($t776) { break 14; }
$t777 = __loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = (($t777 === 10)) ? (__add64($l31, 2)) : $l36;
} while (false);
__storeI64($l4 + 592, -5764607523034234880);
__storeI64($l4 + 584, $l42);
__storeI32($l4 + 580, 0);
__storeI32($l4 + 576, $l32);
do {
$l33 = (int)(!__ltu64($l31, $l5));
$t778 = (($l7 ^ 4294967295) | $l33) & 1;
if ($t778) { break 1; }
$t779 = F2529::run(($l4 + 576) & 0xFFFFFFFF);
F2527::run($l1, $l2, $l31, $l5, $t779);
} while (false);
$l9 = 0;
do {
do {
do {
do {
do {
$t780 = ($l42 !== 5);
if ($t780) { break 1; }
$t781 = F21::run($l32, 1058343, 5);
$l9 = $t781;
do {
$t782 = $l33;
if ($t782) { break 1; }
$t783 = $l9;
if ($t783) { break 1; }
$t784 = __loadI32($l1 + 556);
$t785 = ($t784 === 0);
if ($t785) { break 3; }
} while (false);
$t786 = F21::run($l32, 1058432, 5);
$l9 = (int)(($t786 === 0));
} while (false);
do {
$t787 = __loadI64($l4 + 976);
$t788 = ($t787 < 1);
if ($t788) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t789 = __loadI32($l1 + 556);
$t790 = (($l9 & ((int)(($t789 === 0)))) === 0);
if ($t790) { break 4; }
$t791 = $l33;
if ($t791) { break 4; }
$t792 = __loadI64($l1 + 16);
$l36 = $t792;
$t793 = __loadI64($l1 + 8);
$t794 = (((($l36 < -6917529027641081856)) ? ((__shru64($l36, 56)) & 31) : $t793) !== 0);
if ($t794) { break 4; }
$t795 = __ltu64($l6, $l5);
if ($t795) { break 21; }
$l9 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t796 = __loadI328S($l9);
$t797 = (__s32($t796) <= __s32(4294967231));
if ($t797) { break 22; }
do {
$t798 = ($l5 === $l6);
if ($t798) { break 1; }
$t799 = __loadI328S((($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t800 = (__s32($t799) <= __s32(4294967231));
if ($t800) { break 24; }
} while (false);
F645::run(($l4 + 200) & 0xFFFFFFFF, $l9, __sub64($l5, $l31), 1748341143);
$t801 = __loadI64($l4 + 216);
$l5 = $t801;
__storeI64($l4 + 856, $l5);
$t802 = __loadI64($l4 + 208);
$l31 = $t802;
__storeI64($l4 + 848, $l31);
$t803 = __loadI64($l4 + 200);
__storeI64($l4 + 840, $t803);
$t804 = F344::run(($l4 + 840) & 0xFFFFFFFF, 1247808);
$t805 = $t804 & 1;
if ($t805) { break 2; }
$t806 = __loadI64($l4 + 856);
$l5 = $t806;
__storeI64($l4 + 1192, $l5);
$t807 = __loadI64($l4 + 848);
__storeI64($l4 + 1184, $t807);
$t808 = __loadI64($l4 + 840);
__storeI64($l4 + 1176, $t808);
do {
do {
$t809 = ($l5 > 0);
if ($t809) { break 1; }
$t810 = ($l5 !== -5764607523034234880);
if ($t810) { break 2; }
} while (false);
F73::run(($l4 + 1176) & 0xFFFFFFFF);
$t811 = __loadI64($l4 + 1192);
$l5 = $t811;
} while (false);
$t812 = __loadI64($l4 + 1184);
$l31 = $t812;
$t813 = __loadI32($l4 + 1180);
$l9 = $t813;
$t814 = __loadI32($l4 + 1176);
$l33 = $t814;
break 3;
} while (false);
do {
$t815 = __loadI64($l4 + 976);
$t816 = ($t815 < 1);
if ($t816) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t817 = __ltu64($l6, $l5);
if ($t817) { break 17; }
$l9 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t818 = __loadI328S($l9);
$t819 = (__s32($t818) <= __s32(4294967231));
if ($t819) { break 18; }
do {
$t820 = ($l5 === $l6);
if ($t820) { break 1; }
$t821 = __loadI328S((($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t822 = (__s32($t821) <= __s32(4294967231));
if ($t822) { break 20; }
} while (false);
__storeI64($l4 + 568, -5764607523034234880);
__storeI32($l4 + 556, 0);
__storeI32($l4 + 552, $l9);
$l36 = __sub64($l5, $l31);
__storeI64($l4 + 560, $l36);
F65::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF);
$t823 = __loadI64($l4 + 144);
$l5 = $t823;
__storeI64($l4 + 880, $l5);
$t824 = __loadI64($l4 + 136);
$l31 = $t824;
__storeI64($l4 + 872, $l31);
$t825 = __loadI64($l4 + 128);
__storeI64($l4 + 864, $t825);
$l31 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l31;
do {
$t826 = ($l5 < 1);
if ($t826) { break 1; }
F64::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t827 = ($l31 === 0);
if ($t827) { break 3; }
F645::run(($l4 + 104) & 0xFFFFFFFF, $l9, $l36, 1748341143);
$t828 = __loadI64($l4 + 104);
$l5 = $t828;
$t829 = __loadI64($l4 + 112);
$l31 = $t829;
$t830 = __loadI64($l4 + 120);
$l36 = $t830;
$t831 = F74::run($l13, 24, 1748341143);
$l9 = $t831;
__storeI64($l9 + 16, $l36);
__storeI64($l9 + 8, $l31);
__storeI64($l9, $l5);
break 3;
} while (false);
$l5 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l31;
F97::run(($l4 + 1176) & 0xFFFFFFFF, $l5);
F2546::run(($l4 + 840) & 0xFFFFFFFF, 0, $l5, 0, ($l4 + 1176) & 0xFFFFFFFF);
$t832 = __loadI32($l4 + 1176);
$l32 = $t832;
$t833 = __loadI64($l4 + 1184);
$l5 = $t833;
F642::run(($l4 + 176) & 0xFFFFFFFF, (($l5 === 0)) ? 1298624 : $l32, $l5);
$t834 = __loadI64($l4 + 192);
$l5 = $t834;
$t835 = __loadI64($l4 + 184);
$l31 = $t835;
$t836 = __loadI32($l4 + 180);
$l9 = $t836;
$t837 = __loadI32($l4 + 176);
$l33 = $t837;
$t838 = __loadI64($l4 + 1192);
$t839 = ($t838 === 0);
if ($t839) { break 1; }
F85::run($l32);
} while (false);
do {
$t840 = __loadI64($l4 + 856);
$t841 = ($t840 < 1);
if ($t841) { break 1; }
F64::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 952, $l5);
__storeI64($l4 + 944, $l31);
__storeI32($l4 + 940, $l9);
__storeI32($l4 + 936, $l33);
F65::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 936) & 0xFFFFFFFF);
$t842 = __loadI64($l4 + 168);
$l5 = $t842;
__storeI64($l4 + 928, $l5);
$t843 = __loadI64($l4 + 160);
$l31 = $t843;
__storeI64($l4 + 920, $l31);
$t844 = __loadI64($l4 + 152);
__storeI64($l4 + 912, $t844);
do {
$t845 = __loadI64($l4 + 952);
$t846 = ($t845 < 1);
if ($t846) { break 1; }
F64::run(($l4 + 936) & 0xFFFFFFFF);
} while (false);
do {
$t847 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l31) === 0);
if ($t847) { break 1; }
do {
$t848 = __loadI64($l1 + 16);
$t849 = ($t848 < 1);
if ($t849) { break 1; }
F64::run($l1);
} while (false);
$t850 = __loadI64($l4 + 928);
__storeI64($l1 + 16, $t850);
$t851 = __loadI64($l4 + 920);
__storeI64($l1 + 8, $t851);
$t852 = __loadI64($l4 + 912);
__storeI64($l1, $t852);
break 2;
} while (false);
$t853 = ($l5 < 1);
if ($t853) { break 1; }
F64::run(($l4 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t854 = (($l7 & 1) === 0);
if ($t854) { break 1; }
F2543::run($l1);
$l31 = $l35;
continue 32;
} while (false);
F2547::run($l1);
$l31 = $l35;
continue 31;
} while (false);
$t855 = __loadI64($l4 + 976);
$t856 = ($t855 < 1);
if ($t856) { continue 30; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
continue 30;
} while (false);
F2547::run($l1);
$l31 = $l5;
continue 29;
} while (false);
F48::run(2033683269, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2033683269, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2033683269, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2033683269, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1807);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1943);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 1983);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 2037);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2242);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t857 = $l44 & 1;
if ($t857) { break 1; }
$t858 = F2538::run($l2, $l5, $l36);
$t859 = (($t858 & 1) === 0);
if ($t859) { break 2; }
} while (false);
$t860 = F2541::run($l1, $l2, $l5, $l36);
$l7 = $t860;
break 2;
} while (false);
do {
$t861 = __loadI328S($l7);
$t862 = (__s32($t861) >= __s32(4294967232));
if ($t862) { break 1; }
F52::run(776167931, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t863 = ($l36 === $l6);
if ($t863) { break 1; }
$t864 = __loadI328S((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t865 = (__s32($t864) <= __s32(4294967231));
if ($t865) { break 3; }
} while (false);
F645::run(($l4 + 360) & 0xFFFFFFFF, $l7, __sub64($l36, $l5), 1552335863);
$t866 = __loadI64($l4 + 376);
$l49 = $t866;
__storeI64($l4 + 1168, $l49);
$t867 = __loadI64($l4 + 368);
__storeI64($l4 + 1160, $t867);
$t868 = __loadI64($l4 + 360);
__storeI64($l4 + 1152, $t868);
F831::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 1152) & 0xFFFFFFFF);
$t869 = __loadI64($l4 + 352);
$l5 = $t869;
$t870 = __loadI64($l4 + 344);
$l54 = $t870;
$t871 = __loadI32($l4 + 340);
$l7 = $t871;
$t872 = __loadI32($l4 + 336);
$l9 = $t872;
do {
$t873 = ($l49 < 1);
if ($t873) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1184, $l54);
__storeI32($l4 + 1180, $l7);
__storeI32($l4 + 1176, $l9);
__storeI64($l4 + 1192, $l5);
$t874 = F2540::run($l1, ($l4 + 1176) & 0xFFFFFFFF);
$l7 = $t874;
$t875 = ($l5 < 1);
if ($t875) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
$l53 = $l7 & 65535;
$l7 = (((__ltu64($l6, $l48)) ? $l6 : $l48) & 0xFFFFFFFF);
$l33 = ($l25 + $l7) & 0xFFFFFFFF;
$l9 = ($l26 + $l7) & 0xFFFFFFFF;
$l7 = ($l24 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t876 = ($l6 !== $l36);
if ($t876) { break 1; }
$t877 = __loadI32($l1 + 376);
$l47 = $t877;
$l34 = 0;
$l36 = $l6;
break 4;
} while (false);
do {
$t878 = __loadI328U($l7);
$l34 = ($t878 + 4294967287) & 0xFFFFFFFF;
$t879 = ($l34 > 23);
if ($t879) { break 1; }
$t880 = ((((1 << ($l34 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t880) { break 1; }
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = __add64($l36, 1);
$l36 = $l31;
continue 2;
} while (false);
break;
}
$t881 = __loadI64($l1 + 376);
$l48 = $t881;
$l47 = ($l48 & 0xFFFFFFFF);
$l34 = 0;
$t882 = !__ltu64($l36, $l6);
if ($t882) { break 2; }
$t883 = __loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t884 = ($t883 !== 61);
if ($t884) { break 2; }
$l5 = __add64($l36, 1);
$l31 = (__ltu64($l5, $l6)) ? $l6 : $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t885 = ($l6 === $l5);
if ($t885) { break 1; }
$l36 = __add64($l5, 1);
$t886 = __loadI328U($l9);
$l7 = $t886;
$t887 = ((($l7 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t887) { break 2; }
$t888 = ((($l7 + 4294967284) & 0xFFFFFFFF) < 2);
if ($t888) { break 2; }
do {
do {
do {
$t889 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t889 === 0) { break 5; } elseif ($t889 === 1) { break 2; } elseif ($t889 === 2) { break 3; } else { break 1; }
} while (false);
$t890 = ($l7 === 39);
if ($t890) { break 2; }
} while (false);
$l49 = (__ltu64($l5, $l6)) ? $l6 : $l5;
$l31 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t891 = __ltu64($l31, $l6);
if ($t891) { break 1; }
$l31 = $l49;
break 3;
} while (false);
do {
$t892 = __loadI328U($l9);
$l7 = $t892;
$l33 = ($l7 + 4294967287) & 0xFFFFFFFF;
$t893 = ($l33 > 23);
if ($t893) { break 1; }
$t894 = ((1 << ($l33 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t894) { break 3; }
} while (false);
$t895 = ($l7 === 62);
if ($t895) { break 2; }
$l36 = __add64($l31, 1);
do {
$t896 = ($l7 !== 47);
if ($t896) { break 1; }
$t897 = !__ltu64($l36, $l6);
if ($t897) { break 1; }
$t898 = __loadI328U((($l9 + 1) & 0xFFFFFFFF));
$t899 = ($t898 === 62);
if ($t899) { break 3; }
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l31 = $l36;
continue 1;
}
} while (false);
F2546::run($l2, $l5, $l31, 1, $l20);
do {
$t900 = __loadI64($l1 + 376);
$l5 = $t900;
$l36 = __sub64($l5, $l48);
$t901 = __ltu64($l5, $l36);
if ($t901) { break 1; }
$l34 = ($l36 & 0xFFFFFFFF);
break 3;
} while (false);
F45::run(776167931, 416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l31 = (__ltu64($l36, $l6)) ? $l6 : $l36;
$l9 = 0;
$l36 = __add64((__add64($l5, -1)), 2);
$l5 = $l36;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l52 = (int)(!__ltu64($l5, $l6));
$t902 = $l52;
if ($t902) { break 1; }
$t903 = __loadI328U($l33);
$l34 = $t903;
$t904 = ($l34 !== $l7);
if ($t904) { break 2; }
$l31 = $l5;
} while (false);
$l5 = __sub64($l31, $l36);
F2548::run($l1, $l5);
do {
do {
$t905 = $l9 & 1;
if ($t905) { break 1; }
$l34 = 0;
$t906 = !__ltu64($l36, $l31);
if ($t906) { break 7; }
$t907 = ($l36 === $l6);
if ($t907) { break 2; }
$t908 = __loadI328S((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t909 = (__s32($t908) > __s32(4294967231));
if ($t909) { break 2; }
F52::run(776167931, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t910 = __loadI64($l1 + 376);
$l5 = $t910;
F2546::run($l2, $l36, $l31, 1, $l20);
$t911 = __loadI64($l1 + 376);
$l36 = $t911;
$l5 = __sub64($l36, $l5);
$t912 = !__ltu64($l36, $l5);
if ($t912) { break 4; }
F45::run(776167931, 328);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t913 = ($l31 === $l6);
if ($t913) { break 1; }
$t914 = __loadI328S((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t915 = (__s32($t914) <= __s32(4294967231));
if ($t915) { break 5; }
} while (false);
F98::run($l20, ($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5);
$l34 = ($l5 & 0xFFFFFFFF);
break 5;
} while (false);
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
$l9 = ((int)(($l34 === 38))) | $l9;
continue 1;
}
} while (false);
$l34 = ($l5 & 0xFFFFFFFF);
break 2;
} while (false);
F52::run(776167931, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t916 = $l52;
if ($t916) { break 1; }
$t917 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = __add64($l31, (((int)(($t917 === $l7)))));
} while (false);
$l36 = $l31;
break 4;
} while (false);
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l5 = $l36;
continue 1;
}
} while (false);
F52::run(776167931, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t918 = __loadI32($l1 + 344);
$l7 = ($t918 + $l37) & 0xFFFFFFFF;
$t919 = __loadI64($l1 + 352);
$l5 = $t919;
$l5 = __add64($l46, ((__ltu64($l40, $l5)) ? $l5 : $l40));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t920 = ($l5 === 0);
if ($t920) { break 2; }
$t921 = __loadI32($l7);
$l9 = $t921;
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$t922 = ($l9 === $l53);
if ($t922) { continue 3; }
continue 1;
}
} while (false);
$t923 = F74::run($l19, 12, 1552335863);
$l7 = $t923;
__storeI32($l7 + 8, $l34);
__storeI32($l7 + 4, $l47);
__storeI32($l7, $l53);
continue 1;
}
} while (false);
F52::run(874170571, 1528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 1528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 1518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 1518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l36 = (__ltu64($l35, $l6)) ? $l6 : $l35;
$l33 = ($l35 & 0xFFFFFFFF);
$l7 = ($l24 + $l33) & 0xFFFFFFFF;
$l5 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t924 = ($l36 === $l5);
if ($t924) { break 1; }
$t925 = __loadI328U($l7);
$t926 = F2258::run($t925);
$t927 = $t926 & 1;
if ($t927) { break 2; }
$l36 = $l5;
} while (false);
$l5 = (__ltu64($l36, $l6)) ? $l6 : $l36;
$l32 = ($l36 & 0xFFFFFFFF);
$l7 = ($l24 + $l32) & 0xFFFFFFFF;
$l31 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t928 = ($l5 !== $l31);
if ($t928) { break 1; }
$l31 = $l6;
break 3;
} while (false);
$l31 = __add64($l31, 1);
$t929 = __loadI328U($l7);
$l9 = $t929;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t930 = ($l9 !== 62);
if ($t930) { continue 1; }
break;
}
} while (false);
$t931 = !__ltu64($l35, $l36);
if ($t931) { continue 3; }
do {
do {
do {
do {
do {
do {
do {
do {
$t932 = ($l35 === $l6);
if ($t932) { break 1; }
$t933 = __loadI328S((($l24 + $l33) & 0xFFFFFFFF));
$t934 = (__s32($t933) <= __s32(4294967231));
if ($t934) { break 2; }
} while (false);
do {
$t935 = ($l36 === $l6);
if ($t935) { break 1; }
$t936 = __loadI328S((($l24 + $l32) & 0xFFFFFFFF));
$t937 = (__s32($t936) <= __s32(4294967231));
if ($t937) { break 3; }
} while (false);
$l5 = __sub64($l36, $l35);
$l7 = ($l24 + $l33) & 0xFFFFFFFF;
do {
$t938 = __loadI32($l1 + 556);
$t939 = ($t938 === 0);
if ($t939) { break 1; }
__storeI64($l4 + 808, -5764607523034234880);
__storeI64($l4 + 800, $l5);
__storeI32($l4 + 796, 0);
__storeI32($l4 + 792, $l7);
$t940 = F302::run(($l4 + 792) & 0xFFFFFFFF, 1247976);
$t941 = (($t940 & 1) === 0);
if ($t941) { continue 11; }
$t942 = __loadI32($l1 + 556);
$l9 = $t942;
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t943 = ($l7 > $l9);
if ($t943) { break 4; }
__storeI32($l1 + 556, $l7);
$t944 = $l7;
if ($t944) { continue 11; }
F2549::run($l1, 1247976);
continue 11;
} while (false);
do {
$t945 = __loadI32($l1 + 760);
$t946 = ($t945 !== 4294967295);
if ($t946) { break 1; }
$l9 = 0;
break 7;
} while (false);
__storeI64($l4 + 784, -5764607523034234880);
__storeI64($l4 + 776, $l5);
__storeI32($l4 + 772, 0);
__storeI32($l4 + 768, $l7);
$t947 = F302::run(($l4 + 768) & 0xFFFFFFFF, 1248192);
$l9 = $t947;
$t948 = __loadI32($l1 + 760);
$t949 = ($t948 === 4294967295);
if ($t949) { break 6; }
__storeI64($l4 + 760, -5764607523034234880);
__storeI64($l4 + 752, $l5);
__storeI32($l4 + 748, 0);
__storeI32($l4 + 744, $l7);
do {
do {
$t950 = F302::run(($l4 + 744) & 0xFFFFFFFF, 1247928);
$t951 = $t950 & 1;
if ($t951) { break 1; }
__storeI64($l4 + 736, -5764607523034234880);
__storeI64($l4 + 728, $l5);
__storeI32($l4 + 724, 0);
__storeI32($l4 + 720, $l7);
$t952 = F302::run(($l4 + 720) & 0xFFFFFFFF, 1248024);
$l33 = $t952;
__storeI64($l4 + 712, -5764607523034234880);
__storeI64($l4 + 704, $l5);
__storeI32($l4 + 700, 0);
__storeI32($l4 + 696, $l7);
F2549::run($l1, ($l4 + 696) & 0xFFFFFFFF);
$t953 = $l33 & 1;
if ($t953) { break 2; }
break 9;
} while (false);
__storeI64($l4 + 712, -5764607523034234880);
__storeI64($l4 + 704, $l5);
__storeI32($l4 + 700, 0);
__storeI32($l4 + 696, $l7);
F2549::run($l1, ($l4 + 696) & 0xFFFFFFFF);
} while (false);
$t954 = __loadI32($l1 + 776);
$t955 = ($t954 === 0);
if ($t955) { break 4; }
__storeI64($l4 + 688, -5764607523034234880);
__storeI64($l4 + 680, $l5);
__storeI32($l4 + 676, 0);
__storeI32($l4 + 672, $l7);
$t956 = F302::run(($l4 + 672) & 0xFFFFFFFF, 1248024);
$t957 = (($t956 & 1) === 0);
if ($t957) { continue 10; }
$t958 = __loadI32($l1 + 776);
$l7 = $t958;
$l9 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t959 = ($l9 > $l7);
if ($t959) { break 5; }
__storeI32($l1 + 776, $l9);
continue 10;
} while (false);
F52::run(874170571, 828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 849);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l1 + 536, 0);
__storeI32($l1 + 760, 4294967295);
continue 6;
} while (false);
F45::run(874170571, 909);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 712, -5764607523034234880);
__storeI64($l4 + 704, $l5);
__storeI32($l4 + 700, 0);
__storeI32($l4 + 696, $l7);
F2549::run($l1, ($l4 + 696) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t960 = (($l9 & 1) === 0);
if ($t960) { break 1; }
$t961 = __loadI32($l1 + 776);
$t962 = ($t961 === 0);
if ($t962) { break 2; }
} while (false);
$t963 = __loadI32($l1 + 760);
$l9 = $t963;
break 2;
} while (false);
$t964 = F2533::run($l1);
$t965 = __loadI32($l1 + 760);
$l9 = $t965;
$t966 = ($t964 !== $l9);
if ($t966) { break 1; }
$t967 = F2534::run($l1);
$t968 = (($t967 & 1) === 0);
if ($t968) { continue 4; }
__storeI64($l1 + 752, $l31);
__storeI328($l0 + 20, 1);
__storeI328($l0, 1);
$t969 = __loadI64($l1 + 592);
$l5 = $t969;
__storeI64($l10, $l5);
$t970 = __loadI64($l1 + 600);
__storeI64($l10 + 8, $t970);
$t971 = __loadI64($l1 + 608);
__storeI64($l10 + 16, $t971);
$t972 = __loadI64($l1 + 616);
__storeI64($l10 + 24, $t972);
$t973 = __loadI32($l1 + 768);
__storeI32($l0 + 16, $t973);
__storeI6432($l0 + 12, $l5);
$t974 = __loadI32($l1 + 760);
__storeI32($l0 + 8, $t974);
break 6;
} while (false);
$t975 = ($l9 !== 4294967295);
if ($t975) { continue 3; }
$t976 = __loadI32($l1 + 768);
$t977 = $t976;
if ($t977) { continue 3; }
$t978 = __loadI32($l1 + 780);
$t979 = ($t978 === 4294967295);
if ($t979) { continue 3; }
$t980 = __loadI328U($l1 + 799);
$t981 = $t980 & 1;
if ($t981) { continue 3; }
$t982 = __loadI32($l1 + 544);
$t983 = $t982;
if ($t983) { continue 3; }
$t984 = __loadI64($l1 + 472);
$t985 = (((int)(($t984 === 0))) === 0);
if ($t985) { continue 3; }
$t986 = F2533::run($l1);
$t987 = __loadI32($l1 + 780);
$t988 = ($t986 !== $t987);
if ($t988) { continue 3; }
__storeI64($l4 + 1192, -5764607523034234880);
__storeI64($l4 + 1184, $l5);
__storeI32($l4 + 1180, 0);
__storeI32($l4 + 1176, $l7);
$t989 = F302::run(($l4 + 1176) & 0xFFFFFFFF, 1247568);
$t990 = $t989 & 1;
if ($t990) { continue 3; }
__storeI64($l4 + 1168, -5764607523034234880);
__storeI64($l4 + 1160, $l5);
__storeI32($l4 + 1156, 0);
__storeI32($l4 + 1152, $l7);
$t991 = F302::run(($l4 + 1152) & 0xFFFFFFFF, 1247712);
$t992 = $t991 & 1;
if ($t992) { continue 3; }
__storeI64($l4 + 1144, -5764607523034234880);
__storeI64($l4 + 1136, $l5);
__storeI32($l4 + 1132, 0);
__storeI32($l4 + 1128, $l7);
$t993 = F302::run(($l4 + 1128) & 0xFFFFFFFF, 1247616);
$t994 = $t993 & 1;
if ($t994) { continue 3; }
__storeI64($l4 + 1120, -5764607523034234880);
__storeI64($l4 + 1112, $l5);
__storeI32($l4 + 1108, 0);
__storeI32($l4 + 1104, $l7);
$t995 = F302::run(($l4 + 1104) & 0xFFFFFFFF, 1248240);
$t996 = $t995 & 1;
if ($t996) { continue 3; }
__storeI64($l4 + 1096, -5764607523034234880);
__storeI64($l4 + 1088, $l5);
__storeI32($l4 + 1084, 0);
__storeI32($l4 + 1080, $l7);
$t997 = F302::run(($l4 + 1080) & 0xFFFFFFFF, 1247592);
$t998 = $t997 & 1;
if ($t998) { continue 3; }
__storeI64($l4 + 1072, -5764607523034234880);
__storeI64($l4 + 1064, $l5);
__storeI32($l4 + 1060, 0);
__storeI32($l4 + 1056, $l7);
$t999 = F302::run(($l4 + 1056) & 0xFFFFFFFF, 1247976);
$t1000 = $t999 & 1;
if ($t1000) { continue 3; }
__storeI64($l4 + 1048, -5764607523034234880);
__storeI64($l4 + 1040, $l5);
__storeI32($l4 + 1036, 0);
__storeI32($l4 + 1032, $l7);
$t1001 = F302::run(($l4 + 1032) & 0xFFFFFFFF, 1248072);
$t1002 = $t1001 & 1;
if ($t1002) { continue 3; }
__storeI64($l4 + 1024, -5764607523034234880);
__storeI64($l4 + 1016, $l5);
__storeI32($l4 + 1012, 0);
__storeI32($l4 + 1008, $l7);
$t1003 = F302::run(($l4 + 1008) & 0xFFFFFFFF, 1248216);
$t1004 = $t1003 & 1;
if ($t1004) { continue 3; }
__storeI64($l4 + 1000, -5764607523034234880);
__storeI64($l4 + 992, $l5);
__storeI32($l4 + 988, 0);
__storeI32($l4 + 984, $l7);
$t1005 = F302::run(($l4 + 984) & 0xFFFFFFFF, 1248000);
$t1006 = $t1005 & 1;
if ($t1006) { continue 3; }
do {
$t1007 = __loadI32($l1 + 784);
$l7 = ($t1007 + 1) & 0xFFFFFFFF;
$t1008 = ($l7 === 0);
if ($t1008) { break 1; }
__storeI32($l1 + 784, $l7);
$t1009 = __loadI32($l1 + 792);
$t1010 = ($l7 < $t1009);
if ($t1010) { continue 4; }
__storeI64($l1 + 752, $l31);
__storeI328($l1 + 798, 1);
__storeI328($l0 + 20, 0);
__storeI328($l0, 1);
$t1011 = __loadI64($l14);
__storeI64($l10, $t1011);
$t1012 = __loadI64($l14 + 8);
__storeI64($l10 + 8, $t1012);
$t1013 = __loadI64($l14 + 16);
__storeI64($l10 + 16, $t1013);
$t1014 = __loadI64($l14 + 24);
__storeI64($l10 + 24, $t1014);
$t1015 = __loadI32($l1 + 788);
__storeI32($l0 + 16, $t1015);
$t1016 = __loadI64($l1 + 624);
__storeI6432($l0 + 12, $t1016);
$t1017 = __loadI32($l1 + 780);
__storeI32($l0 + 8, $t1017);
break 6;
} while (false);
F45::run(874170571, 1005);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
break;
}
} while (false);
__storeI328($l0, 0);
__storeI64($l1 + 752, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 1200) & 0xFFFFFFFF;
}
}
