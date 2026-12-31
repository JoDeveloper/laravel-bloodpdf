<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F579 {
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
$l4 = ($__bloodpdfEngineG0 - 1664) & 0xFFFFFFFF;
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
$t8 = __loadI328U($l1 + 660);
$t9 = $t8;
if ($t9) { break 1; }
do {
$t10 = $l3 & 1;
if ($t10) { break 1; }
$t11 = __ltu64($l6, 3);
if ($t11) { break 2; }
} while (false);
__storeI328($l1 + 660, 1);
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
__storeI64($l1 + 632, 3);
} while (false);
$l10 = ($l0 + 24) & 0xFFFFFFFF;
$t20 = __loadI64($l2 + 16);
$l11 = $t20;
$t21 = __loadI64($l2 + 8);
$l7 = (int)(($l11 < -6917529027641081856));
$l12 = ($l7) ? ((__shru64($l11, 56)) & 31) : $t21;
$l13 = __add64($l12, -2);
$l14 = ($l1 + 72) & 0xFFFFFFFF;
$l15 = ($l1 + 24) & 0xFFFFFFFF;
$l16 = ($l1 + 48) & 0xFFFFFFFF;
$l17 = __add64($l6, -32);
$l18 = ($l1 + 272) & 0xFFFFFFFF;
$l19 = ($l1 + 538) & 0xFFFFFFFF;
$l20 = ($l1 + 542) & 0xFFFFFFFF;
$t22 = __loadI32($l2);
$l9 = $t22;
$l21 = (($l5 < -6917529027641081856)) ? $l2 : $l9;
$l22 = ($l21 + 2) & 0xFFFFFFFF;
$l23 = ($l21 + 11) & 0xFFFFFFFF;
$l24 = ($l7) ? $l2 : $l9;
$l25 = ($l24 + 2) & 0xFFFFFFFF;
$l26 = ($l24 + 1) & 0xFFFFFFFF;
$l27 = ((((($l6 & 0xFFFFFFFF)) + $l21) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l28 = (($l4 + 1608) & 0xFFFFFFFF) | 4;
$l29 = (($l4 + 1632) & 0xFFFFFFFF) | 4;
$l30 = (($l4 + 1392) & 0xFFFFFFFF) | 4;
$t23 = __loadI64($l1 + 632);
$l11 = $t23;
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
$t24 = __ltu64($l11, $l6);
if ($t24) { break 1; }
$l6 = $l11;
break 2;
} while (false);
$l31 = ($l11 & 0xFFFFFFFF);
$l7 = ($l21 + $l31) & 0xFFFFFFFF;
$l32 = 0;
$l5 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t25 = ($l6 !== $l5);
if ($t25) { break 1; }
$l5 = $l6;
break 3;
} while (false);
do {
do {
$t26 = __loadI328U($l7);
$l9 = $t26;
$t27 = ($l9 === 38);
if ($t27) { break 1; }
$t28 = ($l9 === 60);
if ($t28) { break 4; }
break 2;
} while (false);
$l32 = 1;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
do {
$t29 = !__ltu64($l11, $l5);
if ($t29) { break 1; }
do {
do {
do {
$l33 = $l3 & 1;
$t30 = $l33;
if ($t30) { break 1; }
$t31 = ($l5 === $l6);
if ($t31) { break 2; }
} while (false);
$t32 = __loadI328U($l1 + 550);
$l7 = $t32;
$l34 = $l5;
break 2;
} while (false);
$l34 = $l6;
do {
$t33 = (($l32 & 1) === 0);
if ($t33) { break 1; }
$l35 = (__ltu64((__add64($l11, 32)), $l6)) ? $l17 : $l11;
$l7 = $l27;
$l34 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = !__ltu64($l35, $l34);
if ($t34) { break 2; }
$l34 = __add64($l34, -1);
do {
$t35 = __loadI328U($l7);
$l36 = $t35;
$l9 = ($l36 + 4294967287) & 0xFFFFFFFF;
$t36 = ($l9 > 29);
if ($t36) { break 1; }
$t37 = ((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t37) { break 3; }
$t38 = ($l9 === 29);
if ($t38) { break 4; }
} while (false);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t39 = ($l36 !== 59);
if ($t39) { continue 1; }
break;
}
} while (false);
$l34 = $l6;
} while (false);
$t40 = __loadI328U($l1 + 550);
$l7 = $t40;
$t41 = !__ltu64($l11, $l34);
if ($t41) { break 1; }
$t42 = (($l7 & 1) === 0);
if ($t42) { break 1; }
$l35 = __add64($l34, -1);
$t43 = __loadI328U((($l21 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l34 = (($t43 === 13)) ? $l35 : $l34;
$l7 = 1;
} while (false);
do {
$t44 = !__ltu64($l11, $l34);
if ($t44) { break 1; }
$t45 = (($l7 & 1) === 0);
if ($t45) { break 1; }
__storeI328($l1 + 550, 0);
do {
do {
$t46 = __loadI328U((($l21 + $l31) & 0xFFFFFFFF));
$l7 = $t46;
$t47 = ($l7 !== 13);
if ($t47) { break 1; }
$l35 = __add64($l11, 1);
$t48 = __ltu64($l35, $l34);
if ($t48) { break 2; }
$l11 = $l35;
break 3;
} while (false);
$l11 = __add64($l11, (((int)(($l7 === 10)))));
break 2;
} while (false);
$t49 = __loadI328U((($l21 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = (($t49 === 10)) ? (__add64($l11, 2)) : $l35;
} while (false);
do {
$t50 = !__ltu64($l11, $l34);
if ($t50) { break 1; }
F1991::run($l1, $l2, $l11, $l34, $l32);
} while (false);
$t51 = $l33;
if ($t51) { break 1; }
$t52 = !__ltu64($l34, $l5);
if ($t52) { break 1; }
__storeI328($l0, 0);
__storeI64($l1 + 632, $l34);
break 19;
} while (false);
do {
$t53 = __ltu64($l5, $l6);
if ($t53) { break 1; }
$l6 = $l5;
break 2;
} while (false);
__storeI328($l1 + 550, 0);
$l34 = __add64($l5, 1);
do {
$t54 = $l3 & 1;
if ($t54) { break 1; }
$l7 = 0;
do {
$t55 = !__ltu64($l34, $l6);
if ($t55) { break 1; }
$t56 = __loadI328U((($l21 + (($l34 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t56;
$t57 = !__ltu64($l5, $l8);
if ($t57) { break 1; }
$t58 = (($l7 & 255) === 47);
if ($t58) { break 2; }
} while (false);
do {
$l11 = __add64($l5, 3);
$t59 = !__ltu64($l11, $l6);
if ($t59) { break 1; }
$t60 = __loadI328U((($l21 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t61 = ($t60 !== 62);
if ($t61) { break 1; }
$l7 = $l7 & 255;
$t62 = ((int)(($l7 !== 63))) & ((int)(($l7 !== 33)));
if ($t62) { break 2; }
} while (false);
do {
do {
do {
$l37 = __add64($l5, 1);
$t63 = ($l37 === 0);
if ($t63) { break 1; }
$t64 = !__ltu64($l37, $l12);
if ($t64) { break 3; }
do {
do {
$l38 = ($l24 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t65 = __loadI328S($l38);
$l33 = $t65;
$t66 = ($l33 !== 33);
if ($t66) { break 1; }
do {
$l7 = (int)(!__ltu64($l11, $l12));
$t67 = $l7;
if ($t67) { break 1; }
$t68 = __loadI328U((((($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF));
$t69 = ($t68 !== 45);
if ($t69) { break 1; }
$t70 = __loadI328U((($l24 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t71 = ($t70 !== 45);
if ($t71) { break 1; }
__storeI64($l4 + 1624, 0);
__storeI32($l4 + 1612, 0);
__storeI32($l4 + 1608, 278602);
__storeI64($l4 + 1616, 3);
F1711::run(($l4 + 600) & 0xFFFFFFFF, $l2, ($l4 + 1608) & 0xFFFFFFFF, __add64($l5, 4));
$t72 = __loadI64($l4 + 608);
$t73 = __loadI64($l4 + 600);
$l11 = (($t73 === 0)) ? $t72 : $l12;
$l35 = __add64($l11, 3);
$t74 = !__ltu64($l35, $l11);
if ($t74) { break 5; }
F38::run(1773422815, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t75 = !__ltu64((__add64($l5, 8)), $l12);
if ($t75) { break 1; }
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 9);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 272779);
$t76 = F1993::run($l2, $l5, ($l4 + 1584) & 0xFFFFFFFF);
$t77 = (($t76 & 1) === 0);
if ($t77) { break 1; }
__storeI64($l4 + 1576, 0);
__storeI32($l4 + 1564, 0);
__storeI32($l4 + 1560, 278210);
__storeI64($l4 + 1568, 3);
F1711::run(($l4 + 616) & 0xFFFFFFFF, $l2, ($l4 + 1560) & 0xFFFFFFFF, __add64($l5, 9));
$t78 = __loadI64($l4 + 624);
$t79 = __loadI64($l4 + 616);
$l11 = (($t79 === 0)) ? $t78 : $l12;
$l35 = __add64($l11, 3);
$t80 = __ltu64($l35, $l11);
if ($t80) { break 3; }
$t81 = !__ltu64($l12, $l35);
if ($t81) { break 7; }
break 6;
} while (false);
$t82 = $l7;
if ($t82) { break 5; }
do {
$l7 = ($l5 & 0xFFFFFFFF);
$t83 = __loadI328U((((($l24 + $l7) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF));
$t84 = ($t83 !== 91);
if ($t84) { break 1; }
$t85 = !__ltu64((__add64($l5, 9)), $l12);
if ($t85) { break 6; }
} while (false);
$l11 = __add64($l5, 2);
$l7 = ($l25 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t86 = !__ltu64($l11, $l12);
if ($t86) { break 6; }
$l11 = __add64($l11, 1);
$t87 = __loadI328U($l7);
$l9 = $t87;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t88 = ($l9 !== 62);
if ($t88) { continue 1; }
break 7;
}
} while (false);
do {
$t89 = (($l33 & 4294967279) !== 47);
if ($t89) { break 1; }
$l11 = __sub64($l13, $l5);
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t90 = ($l11 === 0);
if ($t90) { break 6; }
$l11 = __add64($l11, -1);
$t91 = __loadI328U($l7);
$l9 = $t91;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t92 = ($l9 !== 62);
if ($t92) { continue 1; }
break 7;
}
} while (false);
$t93 = ((((($l33 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t93) { break 5; }
$l7 = ($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = $l37;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = !__ltu64($l11, $l12);
if ($t94) { break 5; }
do {
$t95 = __loadI328S($l7);
$l36 = $t95;
$t96 = F1994::run($l36);
$t97 = $t96 & 1;
if ($t97) { break 1; }
$l9 = 0;
$l35 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t98 = !__ltu64($l35, $l12);
if ($t98) { break 7; }
$t99 = __loadI328U($l7);
$l32 = $t99;
do {
do {
$l31 = $l9 & 255;
$t100 = ($l31 === 0);
if ($t100) { break 1; }
$l9 = (($l32 === $l31)) ? 0 : $l9;
break 2;
} while (false);
do {
$t101 = ($l32 === 34);
if ($t101) { break 1; }
$t102 = ($l32 === 39);
if ($t102) { break 1; }
do {
$t103 = ($l32 === 62);
if ($t103) { break 1; }
$l9 = 0;
break 3;
} while (false);
$l11 = __sub64($l11, $l37);
$t104 = __ltu64(8, $l11);
if ($t104) { break 10; }
$t105 = (((1 << ($l11 & 63)) & 352) === 0);
if ($t105) { break 10; }
do {
do {
$t106 = (__s32($l33) <= __s32(4294967231));
if ($t106) { break 1; }
$t107 = (__s32($l36) <= __s32(4294967231));
if ($t107) { break 2; }
F1986::run(($l4 + 672) & 0xFFFFFFFF, $l38, $l11, 3546845631);
$t108 = __loadI64($l4 + 688);
$l37 = $t108;
__storeI64($l4 + 1552, $l37);
$t109 = __loadI64($l4 + 680);
__storeI64($l4 + 1544, $t109);
$t110 = __loadI64($l4 + 672);
__storeI64($l4 + 1536, $t110);
F60::run(($l4 + 648) & 0xFFFFFFFF, ($l4 + 1536) & 0xFFFFFFFF);
$t111 = __loadI64($l4 + 664);
$l11 = $t111;
__storeI64($l4 + 1648, $l11);
$t112 = __loadI64($l4 + 656);
$l39 = $t112;
__storeI64($l4 + 1640, $l39);
$t113 = __loadI32($l4 + 652);
__storeI32($l4 + 1636, $t113);
$t114 = __loadI32($l4 + 648);
$l7 = $t114;
__storeI32($l4 + 1632, $l7);
do {
$t115 = ($l37 < 1);
if ($t115) { break 1; }
F61::run(($l4 + 1536) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l9 = (int)(($l11 < -6917529027641081856));
$l37 = __add64((($l9) ? ((__shru64($l11, 56)) & 31) : $l39), -5);
$t116 = __ltu64(1, $l37);
if ($t116) { break 1; }
do {
do {
$t117 = ($l37 & 0xFFFFFFFF);
if ($t117 === 0) { break 1; } elseif ($t117 === 1) { break 2; } else { break 1; }
} while (false);
$t118 = F20::run(($l9) ? (($l4 + 1632) & 0xFFFFFFFF) : $l7, 270787, 5);
$t119 = $t118;
if ($t119) { break 2; }
break 3;
} while (false);
$t120 = F20::run(($l9) ? (($l4 + 1632) & 0xFFFFFFFF) : $l7, 263743, 6);
$t121 = ($t120 === 0);
if ($t121) { break 2; }
} while (false);
$t122 = F1995::run(($l4 + 1632) & 0xFFFFFFFF);
$t123 = (($t122 & 1) === 0);
if ($t123) { break 2; }
} while (false);
$l37 = __add64($l35, 1);
F1996::run(($l4 + 632) & 0xFFFFFFFF, $l2, $l37, ($l4 + 1632) & 0xFFFFFFFF);
$t124 = __loadI64($l4 + 640);
$l35 = $t124;
$t125 = __loadI64($l4 + 632);
$l39 = $t125;
do {
$t126 = ($l11 < 1);
if ($t126) { break 1; }
F61::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
$t127 = !__ltu64($l37, $l35);
if ($t127) { break 12; }
$t128 = __ltu64($l12, $l35);
if ($t128) { break 12; }
$t129 = !__ltu64($l39, $l12);
if ($t129) { break 12; }
break 13;
} while (false);
$t130 = ($l11 < 1);
if ($t130) { break 12; }
F61::run(($l4 + 1632) & 0xFFFFFFFF);
break 12;
} while (false);
F46::run(1773422815, 305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1773422815, 305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l32;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
F38::run(1773422815, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1773422815, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t131 = !__ltu64($l12, $l35);
if ($t131) { break 2; }
} while (false);
__storeI328($l0, 0);
__storeI64($l1 + 632, $l5);
break 19;
} while (false);
$t132 = __ltu64($l34, $l6);
if ($t132) { break 2; }
__storeI64($l4 + 1336, 0);
__storeI64($l4 + 1328, 1);
__storeI32($l4 + 1324, 0);
__storeI32($l4 + 1320, 278859);
F1992::run($l1, ($l4 + 1320) & 0xFFFFFFFF);
} while (false);
__storeI64($l1 + 632, $l6);
$t133 = (($l3 & 1) === 0);
if ($t133) { break 2; }
__storeI328($l0, 2);
break 17;
} while (false);
$l36 = ($l21 + (($l34 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t134 = __loadI328U($l36);
$l7 = $t134;
do {
$l11 = __add64($l5, 3);
$l9 = (int)(!__ltu64($l11, $l6));
$t135 = $l9;
if ($t135) { break 1; }
$t136 = ($l7 !== 33);
if ($t136) { break 1; }
$t137 = __loadI328U((((($l21 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF));
$t138 = ($t137 !== 45);
if ($t138) { break 1; }
$t139 = __loadI328U((($l21 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t140 = ($t139 !== 45);
if ($t140) { break 1; }
$l34 = 0;
__storeI64($l4 + 1312, 0);
__storeI64($l4 + 1304, 3);
$l7 = 0;
__storeI32($l4 + 1300, 0);
__storeI32($l4 + 1296, 278602);
$l11 = __add64($l5, 4);
F1711::run($l4, $l2, ($l4 + 1296) & 0xFFFFFFFF, $l11);
$t141 = __loadI64($l1 + 296);
$l35 = $t141;
do {
$t142 = __loadI64($l4 + 8);
$t143 = __loadI64($l4);
$l5 = (($t143 === 0)) ? $t142 : $l6;
$t144 = !__ltu64($l11, $l5);
if ($t144) { break 1; }
$t145 = __ltu64($l12, $l5);
if ($t145) { break 4; }
$l7 = ($l24 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t146 = __loadI328S($l7);
$t147 = (__s32($t146) <= __s32(4294967231));
if ($t147) { break 5; }
do {
$t148 = ($l5 === $l12);
if ($t148) { break 1; }
$t149 = __loadI328S((($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t150 = (__s32($t149) <= __s32(4294967231));
if ($t150) { break 7; }
} while (false);
__storeI64($l4 + 1648, -5764607523034234880);
__storeI32($l4 + 1636, 0);
__storeI32($l4 + 1632, $l7);
__storeI64($l4 + 1640, __sub64($l5, $l11));
F89::run($l18, ($l4 + 1632) & 0xFFFFFFFF);
$t151 = __loadI64($l1 + 296);
$l11 = $t151;
$l34 = __sub64($l11, $l35);
$l7 = (int)(__ltu64($l11, $l34));
} while (false);
$t152 = $l7 & 1;
if ($t152) { break 6; }
$t153 = __loadI32($l1 + 520);
$t154 = F1975::run($l1, 3, 0, (int)(($t153 !== 0)), ($l35 & 0xFFFFFFFF), ($l34 & 0xFFFFFFFF));
$l11 = __add64($l5, 3);
$t155 = __ltu64($l11, $l5);
if ($t155) { break 7; }
$l11 = (__ltu64($l6, $l11)) ? $l6 : $l11;
continue 16;
} while (false);
do {
do {
do {
do {
$t156 = !__ltu64((__add64($l5, 8)), $l6);
if ($t156) { break 1; }
$t157 = ($l7 !== 33);
if ($t157) { break 1; }
__storeI64($l4 + 1288, 0);
__storeI64($l4 + 1280, 9);
__storeI32($l4 + 1276, 0);
__storeI32($l4 + 1272, 272779);
$t158 = F1993::run($l2, $l5, ($l4 + 1272) & 0xFFFFFFFF);
$t159 = (($t158 & 1) === 0);
if ($t159) { break 2; }
__storeI64($l4 + 1264, 0);
__storeI32($l4 + 1252, 0);
__storeI32($l4 + 1248, 278210);
__storeI64($l4 + 1256, 3);
$l11 = __add64($l5, 9);
F1711::run(($l4 + 16) & 0xFFFFFFFF, $l2, ($l4 + 1248) & 0xFFFFFFFF, $l11);
$t160 = __loadI64($l4 + 24);
$t161 = __loadI64($l4 + 16);
$l5 = (($t161 === 0)) ? $t160 : $l6;
F1991::run($l1, $l2, $l11, $l5, 0);
$l11 = __add64($l5, 3);
$t162 = __ltu64($l11, $l5);
if ($t162) { break 11; }
$l11 = (__ltu64($l6, $l11)) ? $l6 : $l11;
continue 19;
} while (false);
$t163 = ($l7 === 63);
if ($t163) { break 1; }
$t164 = ($l7 === 47);
if ($t164) { break 2; }
$t165 = ($l7 !== 33);
if ($t165) { break 3; }
} while (false);
$l11 = __add64($l5, 2);
$l7 = ($l22 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t166 = __ltu64($l11, $l6);
if ($t166) { break 1; }
$l11 = $l6;
continue 19;
} while (false);
$l11 = __add64($l11, 1);
$t167 = __loadI328U($l7);
$l9 = $t167;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t168 = ($l9 === 62);
if ($t168) { continue 18; }
continue 1;
}
} while (false);
do {
$l34 = __add64($l5, 4);
$t169 = !__ltu64($l34, $l6);
if ($t169) { break 1; }
$t170 = __loadI328U((((($l21 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF));
$t171 = ($t170 !== 116);
if ($t171) { break 1; }
$t172 = __loadI328U((($l21 + (($l34 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t173 = ($t172 !== 62);
if ($t173) { break 1; }
$t174 = __loadI64($l1 + 480);
$t175 = ($t174 !== 0);
if ($t175) { break 1; }
$t176 = __loadI64($l1 + 456);
$l34 = $t176;
$t177 = __ltu64($l34, 2);
if ($t177) { break 1; }
$l7 = $l19;
do {
$t178 = __loadI328U((($l21 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t178;
$t179 = ($l9 === 100);
if ($t179) { break 1; }
$t180 = ($l9 !== 114);
if ($t180) { break 2; }
$l7 = $l20;
} while (false);
$t181 = __loadI64($l1 + 312);
$t182 = __loadI32($l1 + 448);
$l11 = __add64($l34, -1);
$t183 = __loadI32((($t182 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l32 = $t183;
$t184 = !__ltu64($l32, $t181);
if ($t184) { break 10; }
$t185 = __loadI32($l1 + 304);
$l32 = ($t185 + (__mul32($l32, 28))) & 0xFFFFFFFF;
$t186 = __loadI3216U($l32 + 24);
$t187 = __loadI3216U($l7);
$t188 = ($t186 !== $t187);
if ($t188) { break 1; }
$t189 = __loadI328U($l32 + 27);
$t190 = $t189;
if ($t190) { break 1; }
do {
$t191 = __loadI32($l1 + 448);
$t192 = ($t191 === 0);
if ($t192) { break 1; }
$t193 = __loadI64($l1 + 456);
$t194 = !__ltu64($l11, $t193);
if ($t194) { break 1; }
__storeI64($l1 + 456, $l11);
} while (false);
$l11 = __add64($l5, 5);
$t195 = ($l9 !== 114);
if ($t195) { continue 17; }
$t196 = __loadI32($l1 + 640);
$l7 = $t196;
$t197 = ($l7 === 4294967295);
if ($t197) { continue 17; }
$t198 = __loadI32($l1 + 652);
$t199 = $t198;
if ($t199) { continue 17; }
$t200 = __loadI32($l1 + 448);
$t201 = __loadI64($l1 + 456);
$t202 = F1976::run($t200, $t201);
$t203 = ($t202 !== $l7);
if ($t203) { continue 17; }
$t204 = __loadI32($l1 + 644);
$l9 = ($t204 + 1) & 0xFFFFFFFF;
$t205 = ($l9 === 0);
if ($t205) { break 11; }
__storeI32($l1 + 644, $l9);
$t206 = __loadI328U($l1 + 662);
$l31 = $t206;
$t207 = __loadI328U($l1 + 661);
$l32 = $t207;
$t208 = __loadI32($l1 + 656);
$t209 = ($l9 < $t208);
if ($t209) { continue 17; }
$t210 = $l32 & 1;
if ($t210) { continue 17; }
$t211 = $l31 & 1;
if ($t211) { continue 17; }
__storeI64($l1 + 632, $l11);
__storeI328($l0 + 20, 1);
__storeI32($l0 + 8, $l7);
__storeI328($l0, 1);
$t212 = __loadI64($l1 + 552);
$l5 = $t212;
__storeI64($l10, $l5);
$t213 = __loadI64($l1 + 560);
__storeI64($l10 + 8, $t213);
$t214 = __loadI64($l1 + 568);
__storeI64($l10 + 16, $t214);
$t215 = __loadI64($l1 + 576);
__storeI64($l10 + 24, $t215);
$t216 = __loadI32($l1 + 648);
__storeI32($l0 + 16, $t216);
__storeI6432($l0 + 12, $l5);
break 18;
} while (false);
$l34 = __add64($l5, 2);
$l11 = (__ltu64($l34, $l6)) ? $l6 : $l34;
$l7 = ($l22 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t217 = __ltu64($l34, $l6);
if ($t217) { break 1; }
$l34 = $l11;
break 17;
} while (false);
$t218 = __loadI328U($l7);
$l9 = ($t218 + 4294967287) & 0xFFFFFFFF;
$t219 = ($l9 > 23);
if ($t219) { break 16; }
$t220 = ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t220) { break 16; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l34 = __add64($l34, 1);
continue 1;
}
} while (false);
$t221 = (((($l7 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t221) { break 13; }
do {
$t222 = (((($l7 + 4294967199) & 0xFFFFFFFF) & 255) > 25);
if ($t222) { break 1; }
$t223 = $l9;
if ($t223) { break 14; }
$t224 = ($l7 !== 116);
if ($t224) { break 14; }
$t225 = __loadI32($l1 + 520);
$t226 = $t225;
if ($t226) { break 14; }
$t227 = __loadI64($l1 + 480);
$t228 = (((int)(($t227 === 0))) === 0);
if ($t228) { break 14; }
$t229 = __loadI328U((($l21 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t229;
do {
do {
do {
$l32 = ($l5 & 0xFFFFFFFF);
$t230 = __loadI328U((((($l21 + $l32) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF));
$l9 = $t230;
$t231 = ($l9 !== 114);
if ($t231) { break 1; }
$t232 = ($l7 === 62);
if ($t232) { break 2; }
} while (false);
$t233 = ($l9 !== 100);
if ($t233) { break 16; }
do {
$t234 = ($l7 === 62);
if ($t234) { break 1; }
$t235 = ($l7 !== 32);
if ($t235) { break 17; }
} while (false);
$t236 = __loadI64($l1 + 312);
$t237 = __loadI32($l1 + 448);
$t238 = __loadI64($l1 + 456);
$t239 = F1976::run($t237, $t238);
$l9 = $t239;
$t240 = !__ltu64($l9, $t236);
if ($t240) { break 14; }
$t241 = __loadI32($l1 + 304);
$t242 = __loadI3216U((($t241 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 24);
$t243 = __loadI3216U($l1 + 542);
$t244 = ($t242 !== $t243);
if ($t244) { break 16; }
$t245 = ($l7 !== 62);
if ($t245) { break 2; }
$t246 = __loadI3216U($l1 + 538);
$t247 = __loadI32($l1 + 384);
$t248 = F1975::run($l1, 1, $t246, 0, $t247, 0);
$t249 = __loadI3216U($l1 + 538);
$t250 = F1979::run($l1, $t248, $t249, 0);
$l11 = __add64($l5, 4);
continue 18;
} while (false);
$t251 = __loadI64($l1 + 312);
$t252 = __loadI32($l1 + 448);
$t253 = __loadI64($l1 + 456);
$t254 = F1976::run($t252, $t253);
$l7 = $t254;
$t255 = !__ltu64($l7, $t251);
if ($t255) { break 12; }
$t256 = __loadI32($l1 + 304);
$t257 = __loadI3216U((($t256 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 24);
$t258 = __loadI3216U($l1 + 536);
$t259 = ($t257 !== $t258);
if ($t259) { break 15; }
F1997::run($l1);
$t260 = __loadI3216U($l1 + 542);
$t261 = __loadI32($l1 + 384);
$t262 = F1975::run($l1, 1, $t260, 0, $t261, 0);
$t263 = __loadI3216U($l1 + 542);
$t264 = F1979::run($l1, $t262, $t263, 0);
$l11 = __add64($l5, 4);
continue 17;
} while (false);
$t265 = !__ltu64((__add64($l5, 12)), $l6);
if ($t265) { break 14; }
__storeI64($l4 + 1144, 0);
__storeI64($l4 + 1136, 7);
__storeI32($l4 + 1132, 0);
__storeI32($l4 + 1128, 303233);
$t266 = F1993::run($l2, __add64($l5, 4), ($l4 + 1128) & 0xFFFFFFFF);
$t267 = (($t266 & 1) === 0);
if ($t267) { break 14; }
$l35 = __add64($l5, 11);
$l37 = (__ltu64($l35, $l6)) ? $l6 : $l35;
$l7 = ($l23 + $l32) & 0xFFFFFFFF;
$l11 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t268 = __ltu64($l11, $l6);
if ($t268) { break 1; }
$l11 = $l37;
break 15;
} while (false);
do {
$t269 = __loadI328U($l7);
$t270 = ($t269 + 4294967262) & 0xFFFFFFFF;
if ($t270 === 0) { break 15; } elseif ($t270 === 1) { break 1; } elseif ($t270 === 2) { break 1; } elseif ($t270 === 3) { break 1; } elseif ($t270 === 4) { break 16; } else { break 1; }
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
__storeI64($l4 + 976, 0);
__storeI32($l4 + 964, 0);
__storeI32($l4 + 960, 278859);
__storeI64($l4 + 968, 1);
F1992::run($l1, ($l4 + 960) & 0xFFFFFFFF);
$l11 = $l34;
$t271 = __loadI64($l4 + 976);
$t272 = ($t271 < 1);
if ($t272) { continue 15; }
F61::run(($l4 + 960) & 0xFFFFFFFF);
$l11 = $l34;
continue 15;
} while (false);
__storeI328($l0, 0);
break 15;
} while (false);
F41::run(304055153, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(304055153, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(304055153, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(304055153, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(874170571, 461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(874170571, 510);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 645);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(874170571, 697);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 981);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 1046);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l37 = __add64($l11, 1);
$t273 = !__ltu64($l37, $l6);
if ($t273) { break 1; }
$t274 = __loadI328U((($l21 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t275 = ($t274 !== 34);
if ($t275) { break 1; }
$t276 = __loadI328U((($l21 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t277 = ($t276 !== 62);
if ($t277) { break 1; }
$t278 = __loadI32($l1 + 296);
$l32 = $t278;
do {
do {
$l5 = __sub64($l11, $l35);
$l31 = ($l5 & 0xFFFFFFFF);
$t279 = ($l31 === 0);
if ($t279) { break 1; }
$l7 = ($l21 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t280 = __loadI328S($l7);
$t281 = (__s32($t280) <= __s32(4294967231));
if ($t281) { break 2; }
__storeI64($l4 + 832, -5764607523034234880);
__storeI64($l4 + 824, $l5);
__storeI32($l4 + 820, 0);
__storeI32($l4 + 816, $l7);
F89::run($l18, ($l4 + 816) & 0xFFFFFFFF);
} while (false);
$t282 = __loadI32($l1 + 376);
$l9 = $t282;
$t283 = __loadI3216U($l1 + 544);
$l36 = $t283;
$t284 = __loadI64($l1 + 384);
$l5 = $t284;
$l7 = ($l5 & 0xFFFFFFFF);
do {
$t285 = __loadI64($l1 + 392);
$l34 = $t285;
$t286 = __ltu64($l5, $l34);
if ($t286) { break 1; }
F68::run(($l4 + 584) & 0xFFFFFFFF, $l9, $l5, $l34, 12, 1748341143);
$t287 = __loadI32($l4 + 584);
$l9 = $t287;
$t288 = __loadI64($l4 + 592);
$l34 = $t288;
__storeI64($l1 + 376, 0);
__storeI64($l1 + 392, $l34);
__storeI32($l1 + 376, $l9);
} while (false);
$l9 = ($l9 + (__mul32($l7, 12))) & 0xFFFFFFFF;
__storeI32($l9 + 8, $l31);
__storeI32($l9 + 4, $l32);
__storeI32($l9, $l36);
__storeI64($l1 + 384, __add64($l5, 1));
$t289 = __loadI3216U($l1 + 538);
$t290 = F1975::run($l1, 1, $t289, 0, $l7, 1);
$t291 = __loadI3216U($l1 + 538);
$t292 = F1979::run($l1, $t290, $t291, 0);
$l11 = __add64($l11, 2);
continue 4;
} while (false);
F46::run(874170571, 1198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l37 = (__ltu64($l34, $l6)) ? $l6 : $l34;
$l7 = $l36;
$l11 = $l34;
do {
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
$t293 = !__ltu64($l11, $l6);
if ($t293) { break 1; }
$t294 = __loadI328U($l7);
$t295 = F1994::run($t294);
$t296 = $t295 & 1;
if ($t296) { break 2; }
$l37 = $l11;
} while (false);
$t297 = F1987::run($l2, $l34, $l37);
$l38 = $t297 & 1;
$t298 = $l38;
if ($t298) { break 4; }
do {
$t299 = !__ltu64($l5, $l37);
if ($t299) { break 1; }
$t300 = !__ltu64($l6, $l37);
if ($t300) { break 4; }
} while (false);
F41::run(874170571, 1298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
$t301 = __loadI328S($l36);
$t302 = (__s32($t301) <= __s32(4294967231));
if ($t302) { break 3; }
do {
$t303 = ($l37 === $l6);
if ($t303) { break 1; }
$t304 = __loadI328S((($l21 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t305 = (__s32($t304) <= __s32(4294967231));
if ($t305) { break 5; }
} while (false);
F1986::run(($l4 + 560) & 0xFFFFFFFF, $l36, __sub64($l37, $l34), 1748341143);
$t306 = __loadI64($l4 + 576);
$l35 = $t306;
__storeI64($l4 + 1120, $l35);
$t307 = __loadI64($l4 + 568);
__storeI64($l4 + 1112, $t307);
$t308 = __loadI64($l4 + 560);
__storeI64($l4 + 1104, $t308);
F60::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF);
$t309 = __loadI64($l4 + 552);
$l5 = $t309;
$t310 = __loadI64($l4 + 544);
$l11 = $t310;
$t311 = __loadI32($l4 + 540);
$l9 = $t311;
$t312 = __loadI32($l4 + 536);
$l7 = $t312;
do {
$t313 = ($l35 < 1);
if ($t313) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 1396, $l9);
__storeI64($l4 + 1408, $l5);
__storeI64($l4 + 1400, $l11);
__storeI32($l4 + 1392, $l7);
$l9 = (int)(($l5 < -6917529027641081856));
$l36 = ($l9) ? (($l4 + 1392) & 0xFFFFFFFF) : $l7;
$l40 = ($l9) ? ((__shru64($l5, 56)) & 31) : $l11;
$t314 = ($l40 === 0);
if ($t314) { break 8; }
$t315 = __loadI328S($l36);
$t316 = (__s32($t315) > __s32(4294967231));
if ($t316) { break 2; }
F46::run(874170571, 1312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l30, 0);
__storeI64($l30 + 8, 0);
__storeI32($l30 + 16, 0);
__storeI32($l4 + 1392, 309776);
$t317 = !__ltu64($l5, $l37);
if ($t317) { break 4; }
$t318 = __ltu64($l6, $l37);
if ($t318) { break 4; }
$t319 = __loadI328S($l36);
$t320 = (__s32($t319) <= __s32(4294967231));
if ($t320) { break 5; }
do {
$t321 = ($l37 === $l6);
if ($t321) { break 1; }
$t322 = __loadI328S((($l21 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t323 = (__s32($t322) <= __s32(4294967231));
if ($t323) { break 7; }
} while (false);
$l40 = __sub64($l37, $l34);
} while (false);
do {
$t324 = ($l40 === 3);
if ($t324) { break 1; }
$l41 = 0;
$l42 = 1;
break 8;
} while (false);
$t325 = F20::run($l36, 269322, 3);
$l41 = (int)(($t325 === 0));
$l40 = 3;
$l42 = 0;
break 7;
} while (false);
F46::run(874170571, 1298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 1298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 1308);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 1308);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 1308);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l41 = 0;
$l40 = 0;
$l42 = 1;
} while (false);
$t326 = __loadI32($l1 + 520);
$l33 = ((int)(($t326 !== 0))) | $l41;
$t327 = __loadI64($l1 + 296);
$l43 = $t327;
$t328 = __loadI64($l1 + 384);
$l44 = $t328;
$l35 = $l44 & 4294967295;
$l45 = __sub64(1, $l35);
$l46 = ($l44 & 0xFFFFFFFF);
$l31 = __mul32($l46, 12);
$l11 = $l37;
$l47 = $l44;
$l39 = $l37;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l48 = 1;
$t329 = !__ltu64($l39, $l12);
if ($t329) { break 3; }
$l7 = ($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t330 = ($l12 === $l5);
if ($t330) { break 4; }
do {
$t331 = __loadI328U($l7);
$l32 = $t331;
$l9 = ($l32 + 4294967287) & 0xFFFFFFFF;
$t332 = ($l9 > 23);
if ($t332) { break 1; }
$t333 = ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t333) { break 1; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = __add64($l5, 1);
$l5 = $l11;
continue 2;
} while (false);
break;
}
do {
$t334 = ($l32 === 47);
if ($t334) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t335 = ($l32 === 62);
if ($t335) { break 1; }
$l49 = (__ltu64($l5, $l12)) ? $l12 : $l5;
$l9 = $l7;
$l39 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t336 = !__ltu64($l39, $l12);
if ($t336) { break 1; }
$t337 = __loadI648U($l9);
$l50 = $t337;
$t338 = __ltu64(62, $l50);
if ($t338) { break 2; }
$t339 = (((((__shru64(6917669769424418304, $l50)) & 0xFFFFFFFF)) & 1) === 0);
if ($t339) { break 2; }
$l49 = $l39;
} while (false);
$t340 = ($l49 !== $l5);
if ($t340) { break 3; }
$l11 = __add64($l5, 1);
$l39 = $l11;
continue 12;
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l11 = __add64($l39, 1);
$l39 = $l11;
continue 1;
}
} while (false);
do {
do {
$t341 = $l33 & 1;
if ($t341) { break 1; }
$t342 = F1987::run($l2, $l5, $l49);
$t343 = (($t342 & 1) === 0);
if ($t343) { break 2; }
} while (false);
$t344 = F1985::run($l1, $l2, $l5, $l49);
$l7 = $t344;
break 4;
} while (false);
$t345 = __loadI328S($l7);
$t346 = (__s32($t345) >= __s32(4294967232));
if ($t346) { break 2; }
F46::run(776167931, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l48 = 1;
$l11 = 1;
break 9;
} while (false);
do {
$t347 = ($l49 === $l12);
if ($t347) { break 1; }
$t348 = __loadI328S((($l24 + (($l49 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t349 = (__s32($t348) <= __s32(4294967231));
if ($t349) { break 3; }
} while (false);
F1986::run(($l4 + 512) & 0xFFFFFFFF, $l7, __sub64($l49, $l5), 1552335863);
$t350 = __loadI64($l4 + 528);
$l39 = $t350;
__storeI64($l4 + 1624, $l39);
$t351 = __loadI64($l4 + 520);
__storeI64($l4 + 1616, $t351);
$t352 = __loadI64($l4 + 512);
__storeI64($l4 + 1608, $t352);
F60::run(($l4 + 488) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF);
$t353 = __loadI64($l4 + 504);
$l5 = $t353;
$t354 = __loadI64($l4 + 496);
$l50 = $t354;
$t355 = __loadI32($l4 + 492);
$l7 = $t355;
$t356 = __loadI32($l4 + 488);
$l9 = $t356;
do {
$t357 = ($l39 < 1);
if ($t357) { break 1; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1640, $l50);
__storeI32($l4 + 1636, $l7);
__storeI32($l4 + 1632, $l9);
__storeI64($l4 + 1648, $l5);
$t358 = F1984::run($l1, ($l4 + 1632) & 0xFFFFFFFF);
$l7 = $t358;
$t359 = ($l5 < 1);
if ($t359) { break 1; }
F61::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
$l39 = (__ltu64($l49, $l12)) ? $l12 : $l49;
$l51 = $l7 & 65535;
$l7 = ($l49 & 0xFFFFFFFF);
$l32 = ($l25 + $l7) & 0xFFFFFFFF;
$l9 = ($l26 + $l7) & 0xFFFFFFFF;
$l7 = ($l24 + $l7) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t360 = ($l39 === $l49);
if ($t360) { break 2; }
$l5 = __add64($l49, 1);
$t361 = __loadI328U($l7);
$l52 = $t361;
$l53 = ($l52 + 4294967287) & 0xFFFFFFFF;
$t362 = ($l53 > 23);
if ($t362) { break 3; }
$t363 = ((((1 << ($l53 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t363) { break 3; }
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l49 = $l5;
$l11 = $l5;
continue 1;
}
} while (false);
$t364 = __loadI64($l1 + 296);
$l47 = $t364;
$l53 = 0;
break 5;
} while (false);
$t365 = __loadI64($l1 + 296);
$l47 = $t365;
$l53 = 0;
do {
$t366 = ($l52 === 61);
if ($t366) { break 1; }
$l39 = $l49;
break 5;
} while (false);
$l11 = (__ltu64($l5, $l12)) ? $l12 : $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l49, 1);
$t367 = !__ltu64($l5, $l12);
if ($t367) { break 6; }
do {
do {
$t368 = __loadI328U($l9);
$l7 = $t368;
$t369 = ((($l7 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t369) { break 1; }
$t370 = ((($l7 + 4294967284) & 0xFFFFFFFF) < 2);
if ($t370) { break 1; }
$t371 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t371 === 0) { break 1; } elseif ($t371 === 1) { break 2; } elseif ($t371 === 2) { break 7; } else { break 4; }
} while (false);
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l49 = __add64($l49, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l11 = $l5;
break 2;
} while (false);
$l11 = $l5;
$t372 = ($l7 === 39);
if ($t372) { break 3; }
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t373 = !__ltu64($l11, $l12);
if ($t373) { break 2; }
do {
$t374 = __loadI328U($l9);
$l7 = $t374;
$l32 = ($l7 + 4294967287) & 0xFFFFFFFF;
$t375 = ($l32 > 23);
if ($t375) { break 1; }
$t376 = ((1 << ($l32 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t376) { break 3; }
} while (false);
$t377 = ($l7 === 62);
if ($t377) { break 2; }
$l39 = __add64($l11, 1);
do {
$t378 = ($l7 !== 47);
if ($t378) { break 1; }
$t379 = !__ltu64($l39, $l12);
if ($t379) { break 1; }
$t380 = __loadI328U((($l9 + 1) & 0xFFFFFFFF));
$t381 = ($t380 === 62);
if ($t381) { break 3; }
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l11 = $l39;
continue 1;
}
} while (false);
F1988::run($l2, $l5, $l11, 1, $l18);
do {
$t382 = __loadI64($l1 + 296);
$l5 = $t382;
$l39 = __sub64($l5, $l47);
$t383 = __ltu64($l5, $l39);
if ($t383) { break 1; }
$l53 = ($l39 & 0xFFFFFFFF);
break 4;
} while (false);
F38::run(776167931, 411);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(776167931, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
$l5 = __add64($l49, 2);
$l11 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l52 = (int)(!__ltu64($l11, $l12));
$t384 = $l52;
if ($t384) { break 2; }
$t385 = __loadI328U($l32);
$l53 = $t385;
$t386 = ($l53 === $l7);
if ($t386) { break 2; }
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
$l9 = ((int)(($l53 === 38))) | $l9;
continue 1;
}
} while (false);
do {
do {
do {
do {
$t387 = $l9 & 1;
if ($t387) { break 1; }
$l53 = 0;
$t388 = !__ltu64($l5, $l11);
if ($t388) { break 4; }
$t389 = ($l5 === $l12);
if ($t389) { break 2; }
$t390 = __loadI328S((($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t391 = (__s32($t390) > __s32(4294967231));
if ($t391) { break 2; }
F46::run(776167931, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1988::run($l2, $l5, $l11, 1, $l18);
$t392 = __loadI64($l1 + 296);
$l5 = $t392;
$l39 = __sub64($l5, $l47);
$t393 = !__ltu64($l5, $l39);
if ($t393) { break 2; }
F38::run(776167931, 323);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t394 = ($l11 === $l12);
if ($t394) { break 1; }
$t395 = __loadI328S((($l24 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t396 = (__s32($t395) <= __s32(4294967231));
if ($t396) { break 2; }
} while (false);
__storeI64($l4 + 1600, -5764607523034234880);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, ($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l5 = __sub64($l11, $l5);
__storeI64($l4 + 1592, $l5);
F89::run($l18, ($l4 + 1584) & 0xFFFFFFFF);
$l53 = ($l5 & 0xFFFFFFFF);
break 3;
} while (false);
F46::run(776167931, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l53 = ($l39 & 0xFFFFFFFF);
} while (false);
$t397 = $l52;
if ($t397) { break 1; }
$t398 = __loadI328U((($l24 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = (($t398 === $l7)) ? (__add64($l11, 1)) : $l11;
} while (false);
$l39 = $l11;
} while (false);
$t399 = __loadI32($l1 + 376);
$l32 = $t399;
$l7 = ($l32 + $l31) & 0xFFFFFFFF;
$t400 = __loadI64($l1 + 384);
$l50 = $t400;
$l5 = __add64($l45, ((__ltu64($l35, $l50)) ? $l50 : $l35));
$l52 = ($l47 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t401 = ($l5 === 0);
if ($t401) { break 2; }
$t402 = __loadI32($l7);
$l9 = $t402;
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$t403 = ($l9 !== $l51);
if ($t403) { continue 1; }
break;
}
$l47 = $l50;
continue 3;
} while (false);
do {
$t404 = __loadI64($l1 + 392);
$l5 = $t404;
$t405 = __ltu64($l50, $l5);
if ($t405) { break 1; }
F68::run(($l4 + 472) & 0xFFFFFFFF, $l32, $l50, $l5, 12, 1552335863);
$t406 = __loadI32($l4 + 472);
$l32 = $t406;
$t407 = __loadI64($l4 + 480);
$l5 = $t407;
__storeI64($l1 + 376, 0);
__storeI64($l1 + 392, $l5);
__storeI32($l1 + 376, $l32);
} while (false);
$l47 = __add64($l50, 1);
__storeI64($l1 + 384, $l47);
$l7 = ($l32 + (__mul32((($l50 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
__storeI32($l7 + 8, $l53);
__storeI32($l7 + 4, $l52);
__storeI32($l7, $l51);
continue 2;
} while (false);
$l11 = __add64($l5, 1);
$l39 = $l11;
$t408 = !__ltu64($l11, $l12);
if ($t408) { continue 1; }
$l39 = $l11;
$t409 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t410 = ($t409 !== 62);
if ($t410) { continue 1; }
break;
}
$l48 = 0;
$l11 = 2;
} while (false);
$l11 = __add64($l5, $l11);
} while (false);
do {
do {
do {
do {
do {
do {
$l45 = __sub64($l47, $l35);
$t411 = __ltu64($l47, $l45);
if ($t411) { break 1; }
do {
$l7 = (int)(($l40 !== 4));
$t412 = ($l7 | $l33) & 1;
if ($t412) { break 1; }
do {
do {
do {
$t413 = __loadI32($l36);
$t414 = ($t413 === 1819112552);
if ($t414) { break 1; }
$t415 = __loadI32($l36);
$t416 = ($t415 === 1684104552);
if ($t416) { break 1; }
$t417 = __loadI32($l36);
$t418 = ($t417 !== 2036625250);
if ($t418) { break 2; }
} while (false);
$t419 = F1982::run($l1);
$t420 = ($t419 !== 0);
if ($t420) { break 2; }
} while (false);
$t421 = __loadI32($l36);
$t422 = ($t421 !== 1819112552);
if ($t422) { break 2; }
$t423 = __loadI64($l1 + 456);
$t424 = __ltu64($t423, 2);
if ($t424) { break 2; }
$t425 = __loadI64($l1 + 312);
$t426 = __loadI32($l1 + 448);
$t427 = __loadI32((($t426 + 4) & 0xFFFFFFFF));
$l9 = $t427;
$t428 = !__ltu64($l9, $t425);
if ($t428) { break 4; }
$t429 = __loadI64($l1 + 408);
$t430 = __loadI32($l1 + 304);
$t431 = __loadI3216U((($t430 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 24);
$l9 = $t431;
$t432 = !__ltu64($l9, $t429);
if ($t432) { break 5; }
$t433 = __loadI32($l1 + 400);
$l9 = ($t433 + (__mul32($l9, 24))) & 0xFFFFFFFF;
$t434 = __loadI64($l9 + 16);
$l5 = $t434;
$t435 = __loadI64($l9 + 8);
$l32 = (int)(($l5 < -6917529027641081856));
$t436 = ((($l32) ? ((__shru64($l5, 56)) & 31) : $t435) !== 4);
if ($t436) { break 2; }
$t437 = __loadI32($l9);
$t438 = __loadI32((($l32) ? $l9 : $t437));
$t439 = ($t438 !== 1819112552);
if ($t439) { break 2; }
} while (false);
do {
$t440 = __loadI64($l4 + 1408);
$t441 = ($t440 < 1);
if ($t441) { break 1; }
F61::run(($l4 + 1392) & 0xFFFFFFFF);
} while (false);
do {
$t442 = __loadI32($l1 + 376);
$t443 = ($t442 === 0);
if ($t443) { break 1; }
$t444 = __loadI64($l1 + 384);
$t445 = !__ltu64($l35, $t444);
if ($t445) { break 1; }
__storeI64($l1 + 384, $l35);
} while (false);
$t446 = __loadI64($l1 + 296);
$l5 = $t446;
__storeI64($l1 + 296, (__ltu64($l43, $l5)) ? $l43 : $l5);
continue 9;
} while (false);
do {
$l54 = $l33 & 1;
$t447 = ($l54 === 0);
if ($t447) { break 1; }
do {
$t448 = ($l41 === 0);
if ($t448) { break 1; }
__storeI64($l4 + 1096, 0);
__storeI64($l4 + 1088, 3);
__storeI32($l4 + 1084, 0);
__storeI32($l4 + 1080, 269322);
$t449 = F1984::run($l1, ($l4 + 1080) & 0xFFFFFFFF);
$l52 = $t449;
break 8;
} while (false);
$t450 = F1985::run($l1, $l2, $l34, $l37);
$l52 = $t450;
break 7;
} while (false);
$t451 = $l38;
if ($t451) { break 4; }
$t452 = F1984::run($l1, ($l4 + 1392) & 0xFFFFFFFF);
$l52 = $t452;
break 5;
} while (false);
F38::run(776167931, 473);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 1385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 1380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t453 = F1985::run($l1, $l2, $l34, $l37);
$l52 = $t453;
} while (false);
__storeI64($l4 + 808, -5764607523034234880);
__storeI64($l4 + 800, $l40);
__storeI32($l4 + 796, 0);
__storeI32($l4 + 792, $l36);
do {
$t454 = __loadI32($l1 + 520);
$t455 = $t454;
if ($t455) { break 1; }
$t456 = __loadI64($l1 + 480);
$t457 = ($t456 !== 0);
if ($t457) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t458 = __loadI64($l1 + 432);
$l5 = $t458;
$t459 = !__ltu64(($l52 & 65535), $l5);
if ($t459) { break 1; }
$t460 = __loadI32($l1 + 424);
$l38 = $t460;
$l9 = $l52 & 65535;
$t461 = __loadI32((($l38 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l32 = $t461;
$t462 = (($l32 & 74) === 0);
if ($t462) { break 13; }
do {
do {
$t463 = __loadI3216U($l1 + 538);
$t464 = ($l9 === $t463);
if ($t464) { break 1; }
$t465 = __loadI3216U($l1 + 540);
$t466 = ($l9 !== ($t465 & 65535));
if ($t466) { break 2; }
} while (false);
$t467 = __loadI64($l1 + 312);
$l34 = $t467;
$t468 = __loadI32($l1 + 448);
$l32 = $t468;
$t469 = __loadI64($l1 + 456);
$l37 = $t469;
$t470 = F1976::run($l32, $l37);
$l9 = $t470;
$t471 = !__ltu64($l9, $l34);
if ($t471) { break 3; }
$t472 = __loadI32($l1 + 304);
$t473 = __loadI3216U((($t472 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 24);
$l9 = $t473;
$t474 = __loadI3216U($l1 + 542);
$t475 = ($l9 === $t474);
if ($t475) { break 14; }
$t476 = !__ltu64($l9, $l5);
if ($t476) { break 4; }
do {
$t477 = __loadI328U((($l38 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t478 = $t477 & 48;
if ($t478) { break 1; }
__storeI64($l4 + 1648, 0);
__storeI64($l4 + 1640, 2);
__storeI32($l4 + 1636, 0);
__storeI32($l4 + 1632, 271557);
F1977::run($l1, ($l4 + 1632) & 0xFFFFFFFF, 8192);
__storeI64($l4 + 1624, 0);
__storeI64($l4 + 1616, 2);
__storeI32($l4 + 1612, 0);
__storeI32($l4 + 1608, 269155);
F1977::run($l1, ($l4 + 1608) & 0xFFFFFFFF, 8192);
$t479 = __loadI64($l1 + 312);
$l34 = $t479;
$t480 = __loadI64($l1 + 456);
$l37 = $t480;
$t481 = __loadI32($l1 + 448);
$l32 = $t481;
} while (false);
$t482 = F1976::run($l32, $l37);
$l9 = $t482;
$t483 = !__ltu64($l9, $l34);
if ($t483) { break 5; }
$t484 = __loadI32($l1 + 304);
$l9 = ($t484 + (__mul32($l9, 28))) & 0xFFFFFFFF;
$t485 = __loadI328U($l9 + 26);
$t486 = ($t485 !== 1);
if ($t486) { break 14; }
$t487 = __loadI64($l1 + 408);
$t488 = __loadI3216U($l9 + 24);
$l9 = $t488;
$t489 = !__ltu64($l9, $t487);
if ($t489) { break 6; }
$t490 = __loadI32($l1 + 400);
$l9 = ($t490 + (__mul32($l9, 24))) & 0xFFFFFFFF;
$t491 = __loadI64($l9 + 16);
$l5 = $t491;
$t492 = __loadI64($l9 + 8);
$l32 = (int)(($l5 < -6917529027641081856));
$l5 = ($l32) ? ((__shru64($l5, 56)) & 31) : $t492;
$t493 = ($l5 === 0);
if ($t493) { break 14; }
$t494 = __loadI32($l9);
$l9 = ($l32) ? $l9 : $t494;
$t495 = __loadI328S($l9);
$t496 = (__s32($t495) <= __s32(4294967231));
if ($t496) { break 7; }
$t497 = ($l5 !== 5);
if ($t497) { break 14; }
do {
$t498 = __loadI6432U((($l9 + 1) & 0xFFFFFFFF));
$t499 = __loadI6432U($l9);
$l5 = ($t498 << (32 & 63)) | $t499;
$t500 = ($l5 === 7233173975518767220);
if ($t500) { break 1; }
$t501 = ($l5 === 8747238844642845300);
if ($t501) { break 1; }
$t502 = ($l5 === 8390047116561442420);
if ($t502) { break 1; }
$t503 = ($l5 !== 7308324465885208948);
if ($t503) { break 15; }
$t504 = __loadI3216U($l1 + 536);
$t505 = F1975::run($l1, 1, $t504, 0, 0, 0);
$t506 = __loadI3216U($l1 + 536);
$t507 = F1979::run($l1, $t505, $t506, 0);
$t508 = __loadI3216U($l1 + 542);
$t509 = F1975::run($l1, 1, $t508, 0, 0, 0);
$t510 = __loadI3216U($l1 + 542);
$t511 = F1979::run($l1, $t509, $t510, 0);
break 15;
} while (false);
$t512 = __loadI3216U($l1 + 542);
$t513 = F1975::run($l1, 1, $t512, 0, 0, 0);
$t514 = __loadI3216U($l1 + 542);
$t515 = F1979::run($l1, $t513, $t514, 0);
break 14;
} while (false);
do {
$t516 = (($l32 & 2) === 0);
if ($t516) { break 1; }
__storeI64($l4 + 1648, 0);
__storeI64($l4 + 1640, 1);
__storeI32($l4 + 1636, 0);
__storeI32($l4 + 1632, 267010);
F1977::run($l1, ($l4 + 1632) & 0xFFFFFFFF, 256);
} while (false);
do {
$t517 = __loadI3216U($l20);
$t518 = ($l9 !== $t517);
if ($t518) { break 1; }
$t519 = __loadI64($l1 + 312);
$t520 = __loadI32($l1 + 448);
$t521 = __loadI64($l1 + 456);
$t522 = F1976::run($t520, $t521);
$l9 = $t522;
$t523 = !__ltu64($l9, $t519);
if ($t523) { break 8; }
$t524 = __loadI32($l1 + 304);
$t525 = __loadI3216U((($t524 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 24);
$t526 = __loadI3216U($l1 + 536);
$t527 = ($t525 === $t526);
if ($t527) { break 14; }
__storeI64($l4 + 1624, 0);
__storeI64($l4 + 1616, 2);
__storeI32($l4 + 1612, 0);
__storeI32($l4 + 1608, 271557);
F1977::run($l1, ($l4 + 1608) & 0xFFFFFFFF, 16384);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 2);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 269155);
F1977::run($l1, ($l4 + 1584) & 0xFFFFFFFF, 16384);
__storeI64($l4 + 1576, 0);
__storeI64($l4 + 1568, 2);
__storeI32($l4 + 1564, 0);
__storeI32($l4 + 1560, 266018);
F1977::run($l1, ($l4 + 1560) & 0xFFFFFFFF, 16384);
__storeI64($l4 + 1552, 0);
__storeI64($l4 + 1544, 8);
__storeI32($l4 + 1540, 0);
__storeI32($l4 + 1536, 266803);
F1977::run($l1, ($l4 + 1536) & 0xFFFFFFFF, 32768);
__storeI64($l4 + 1528, 0);
__storeI64($l4 + 1520, 7);
__storeI32($l4 + 1516, 0);
__storeI32($l4 + 1512, 267189);
F1977::run($l1, ($l4 + 1512) & 0xFFFFFFFF, 32768);
$t528 = __loadI64($l1 + 312);
$t529 = __loadI32($l1 + 448);
$t530 = __loadI64($l1 + 456);
$t531 = F1976::run($t529, $t530);
$l9 = $t531;
$t532 = !__ltu64($l9, $t528);
if ($t532) { break 9; }
$t533 = __loadI32($l1 + 304);
$l9 = ($t533 + (__mul32($l9, 28))) & 0xFFFFFFFF;
$t534 = __loadI328U($l9 + 26);
$t535 = ($t534 !== 1);
if ($t535) { break 14; }
$t536 = __loadI64($l1 + 408);
$t537 = __loadI3216U($l9 + 24);
$l9 = $t537;
$t538 = !__ltu64($l9, $t536);
if ($t538) { break 10; }
$t539 = __loadI32($l1 + 400);
$l9 = ($t539 + (__mul32($l9, 24))) & 0xFFFFFFFF;
$t540 = __loadI64($l9 + 16);
$l5 = $t540;
$t541 = __loadI64($l9 + 8);
$l32 = (int)(($l5 < -6917529027641081856));
$t542 = ((($l32) ? ((__shru64($l5, 56)) & 31) : $t541) !== 5);
if ($t542) { break 14; }
$t543 = __loadI32($l9);
$t544 = F20::run(($l32) ? $l9 : $t543, 271143, 5);
$t545 = $t544;
if ($t545) { break 14; }
$t546 = __loadI3216U($l1 + 536);
$t547 = F1975::run($l1, 1, $t546, 0, 0, 0);
$t548 = __loadI3216U($l1 + 536);
$t549 = F1979::run($l1, $t547, $t548, 0);
break 14;
} while (false);
$t550 = (($l32 & 8) === 0);
if ($t550) { break 12; }
$t551 = __loadI64($l1 + 312);
$t552 = __loadI32($l1 + 448);
$t553 = __loadI64($l1 + 456);
$t554 = F1976::run($t552, $t553);
$l9 = $t554;
$t555 = !__ltu64($l9, $t551);
if ($t555) { break 10; }
$t556 = __loadI64($l1 + 432);
$t557 = __loadI32($l1 + 304);
$t558 = __loadI3216U((($t557 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 24);
$l9 = $t558;
$t559 = !__ltu64($l9, $t556);
if ($t559) { break 11; }
$t560 = __loadI32($l1 + 424);
$t561 = __loadI328U((($t560 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t562 = (($t561 & 8) === 0);
if ($t562) { break 13; }
F1978::run($l1);
break 13;
} while (false);
F41::run(1771844996, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1771844996, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1771844996, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1771844996, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1771844996, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1771844996, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1771844996, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1771844996, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1771844996, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1771844996, 285);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1771844996, 294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 1624, 0);
__storeI64($l4 + 1616, 68);
__storeI32($l4 + 1612, 0);
__storeI32($l4 + 1608, 279457);
do {
do {
do {
do {
do {
do {
do {
do {
$t563 = F58::run(($l4 + 1608) & 0xFFFFFFFF, ($l4 + 792) & 0xFFFFFFFF);
$t564 = $t563;
if ($t564 === 0) { break 4; } elseif ($t564 === 1) { break 3; } elseif ($t564 === 2) { break 8; } elseif ($t564 === 3) { break 8; } elseif ($t564 === 4) { break 2; } elseif ($t564 === 5) { break 7; } elseif ($t564 === 6) { break 6; } elseif ($t564 === 7) { break 6; } elseif ($t564 === 8) { break 6; } elseif ($t564 === 9) { break 6; } elseif ($t564 === 10) { break 5; } elseif ($t564 === 11) { break 1; } else { break 9; }
} while (false);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 4);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 272205);
F1977::run($l1, ($l4 + 1584) & 0xFFFFFFFF, 65536);
break 8;
} while (false);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 6);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 267153);
F1977::run($l1, ($l4 + 1584) & 0xFFFFFFFF, 2048);
break 7;
} while (false);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 2);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 268751);
F1977::run($l1, ($l4 + 1584) & 0xFFFFFFFF, 512);
break 6;
} while (false);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 1);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 272543);
F1977::run($l1, ($l4 + 1584) & 0xFFFFFFFF, 131072);
break 5;
} while (false);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 8);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 266803);
F1977::run($l1, ($l4 + 1584) & 0xFFFFFFFF, 32768);
__storeI64($l4 + 1576, 0);
__storeI64($l4 + 1568, 7);
__storeI32($l4 + 1564, 0);
__storeI32($l4 + 1560, 267189);
F1977::run($l1, ($l4 + 1560) & 0xFFFFFFFF, 32768);
break 4;
} while (false);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 2);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 271557);
F1977::run($l1, ($l4 + 1584) & 0xFFFFFFFF, 32768);
__storeI64($l4 + 1576, 0);
__storeI64($l4 + 1568, 2);
__storeI32($l4 + 1564, 0);
__storeI32($l4 + 1560, 269155);
F1977::run($l1, ($l4 + 1560) & 0xFFFFFFFF, 32768);
__storeI64($l4 + 1552, 0);
__storeI64($l4 + 1544, 2);
__storeI32($l4 + 1540, 0);
__storeI32($l4 + 1536, 266018);
F1977::run($l1, ($l4 + 1536) & 0xFFFFFFFF, 32768);
__storeI64($l4 + 1528, 0);
__storeI64($l4 + 1520, 5);
__storeI32($l4 + 1516, 0);
__storeI32($l4 + 1512, 272204);
F1977::run($l1, ($l4 + 1512) & 0xFFFFFFFF, 32768);
__storeI64($l4 + 1504, 0);
__storeI64($l4 + 1496, 5);
__storeI32($l4 + 1492, 0);
__storeI32($l4 + 1488, 263055);
F1977::run($l1, ($l4 + 1488) & 0xFFFFFFFF, 32768);
__storeI64($l4 + 1480, 0);
__storeI64($l4 + 1472, 5);
__storeI32($l4 + 1468, 0);
__storeI32($l4 + 1464, 263840);
F1977::run($l1, ($l4 + 1464) & 0xFFFFFFFF, 32768);
__storeI64($l4 + 1456, 0);
__storeI64($l4 + 1448, 8);
__storeI32($l4 + 1444, 0);
__storeI32($l4 + 1440, 266803);
F1977::run($l1, ($l4 + 1440) & 0xFFFFFFFF, 32768);
__storeI64($l4 + 1432, 0);
__storeI64($l4 + 1424, 7);
__storeI32($l4 + 1420, 0);
__storeI32($l4 + 1416, 267189);
F1977::run($l1, ($l4 + 1416) & 0xFFFFFFFF, 32768);
break 3;
} while (false);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 6);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 267153);
F1977::run($l1, ($l4 + 1584) & 0xFFFFFFFF, 4096);
__storeI64($l4 + 1576, 0);
__storeI64($l4 + 1568, 8);
__storeI32($l4 + 1564, 0);
__storeI32($l4 + 1560, 266794);
F1977::run($l1, ($l4 + 1560) & 0xFFFFFFFF, 4096);
break 2;
} while (false);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 2);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 264960);
F1977::run($l1, ($l4 + 1584) & 0xFFFFFFFF, 1024);
__storeI64($l4 + 1576, 0);
__storeI64($l4 + 1568, 2);
__storeI32($l4 + 1564, 0);
__storeI32($l4 + 1560, 272185);
F1977::run($l1, ($l4 + 1560) & 0xFFFFFFFF, 1024);
} while (false);
$t565 = __loadI3216U($l20);
$t566 = (($l52 & 65535) !== $t565);
if ($t566) { break 1; }
F1997::run($l1);
} while (false);
$l55 = ($l45 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
$t567 = $l7;
if ($t567) { break 1; }
$t568 = __loadI32($l36);
$t569 = ($l33 | ((int)(($t568 !== 1635018093)))) & 1;
if ($t569) { break 1; }
$t570 = __loadI32($l1 + 528);
$t571 = $t570;
if ($t571) { break 1; }
$t572 = ($l55 === 0);
if ($t572) { break 1; }
$l39 = 0;
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI32($l29 + 16, 0);
__storeI64($l28, 0);
__storeI64($l28 + 8, 0);
__storeI32($l28 + 16, 0);
$l51 = 309776;
__storeI32($l4 + 1632, 309776);
__storeI32($l4 + 1608, 309776);
$l5 = $l45 & 4294967295;
$l43 = 0;
$l47 = 0;
$l50 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t573 = ($l5 === 0);
if ($t573) { break 2; }
$t574 = __loadI64($l1 + 384);
$t575 = !__ltu64($l35, $t574);
if ($t575) { break 8; }
$t576 = __loadI64($l1 + 408);
$t577 = __loadI32($l1 + 376);
$l7 = ($t577 + $l31) & 0xFFFFFFFF;
$t578 = __loadI32($l7);
$l9 = $t578;
$t579 = !__ltu64($l9, $t576);
if ($t579) { break 7; }
$t580 = __loadI32((($l7 + 8) & 0xFFFFFFFF));
$l53 = $t580;
$t581 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$l32 = $t581;
$t582 = __loadI32($l1 + 400);
$l7 = ($t582 + (__mul32($l9, 24))) & 0xFFFFFFFF;
$t583 = __loadI32($l7);
$t584 = __loadI64($l7 + 16);
$l34 = $t584;
$l38 = (int)(($l34 < -6917529027641081856));
$l9 = ($l38) ? $l7 : $t583;
do {
$t585 = __loadI64($l7 + 8);
$l34 = ($l38) ? ((__shru64($l34, 56)) & 31) : $t585;
$t586 = ($l34 === 0);
if ($t586) { break 1; }
$t587 = __loadI328S($l9);
$t588 = (__s32($t587) <= __s32(4294967231));
if ($t588) { break 7; }
} while (false);
__storeI64($l4 + 1576, 0);
__storeI64($l4 + 1568, 4);
__storeI32($l4 + 1564, 0);
__storeI32($l4 + 1560, 270674);
__storeI64($l4 + 1504, -5764607523034234880);
__storeI64($l4 + 1496, $l34);
__storeI32($l4 + 1492, 0);
__storeI32($l4 + 1488, $l9);
do {
do {
$t589 = F674::run(($l4 + 1488) & 0xFFFFFFFF, ($l4 + 1560) & 0xFFFFFFFF);
$t590 = (($t589 & 1) === 0);
if ($t590) { break 1; }
F120::run(($l4 + 416) & 0xFFFFFFFF, $l18);
$l34 = $l53;
$t591 = __loadI64($l4 + 424);
$t592 = __ltu64($t591, (__add64($l34, $l32)));
if ($t592) { break 7; }
$t593 = __loadI32($l4 + 416);
F598::run(($l4 + 392) & 0xFFFFFFFF, ($t593 + $l32) & 0xFFFFFFFF, $l34);
$t594 = __loadI64($l4 + 408);
__storeI64($l4 + 1600, $t594);
$t595 = __loadI64($l4 + 400);
__storeI64($l4 + 1592, $t595);
$t596 = __loadI64($l4 + 392);
__storeI64($l4 + 1584, $t596);
F59::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 1584) & 0xFFFFFFFF);
$t597 = __loadI64($l4 + 384);
$l34 = $t597;
$t598 = __loadI64($l4 + 376);
$l37 = $t598;
$t599 = __loadI32($l4 + 372);
$l7 = $t599;
$t600 = __loadI32($l4 + 368);
$l9 = $t600;
do {
$t601 = __loadI64($l4 + 1600);
$t602 = ($t601 < 1);
if ($t602) { break 1; }
F61::run(($l4 + 1584) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1544, $l37);
__storeI32($l4 + 1540, $l7);
__storeI32($l4 + 1536, $l9);
__storeI64($l4 + 1552, $l34);
F60::run(($l4 + 344) & 0xFFFFFFFF, ($l4 + 1536) & 0xFFFFFFFF);
$t603 = __loadI64($l4 + 360);
$l37 = $t603;
$t604 = __loadI64($l4 + 352);
$l50 = $t604;
$t605 = __loadI32($l4 + 348);
$l7 = $t605;
$t606 = __loadI32($l4 + 344);
$l51 = $t606;
do {
$t607 = ($l34 < 1);
if ($t607) { break 1; }
F61::run(($l4 + 1536) & 0xFFFFFFFF);
} while (false);
do {
$t608 = ($l39 < 1);
if ($t608) { break 1; }
F61::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1648, $l37);
__storeI64($l4 + 1640, $l50);
__storeI32($l4 + 1636, $l7);
__storeI32($l4 + 1632, $l51);
$l39 = $l37;
break 2;
} while (false);
__storeI64($l4 + 1528, 0);
__storeI64($l4 + 1520, 7);
__storeI32($l4 + 1516, 0);
__storeI32($l4 + 1512, 264112);
__storeI64($l4 + 1480, -5764607523034234880);
__storeI64($l4 + 1472, $l34);
__storeI32($l4 + 1468, 0);
__storeI32($l4 + 1464, $l9);
$t609 = F674::run(($l4 + 1464) & 0xFFFFFFFF, ($l4 + 1512) & 0xFFFFFFFF);
$t610 = (($t609 & 1) === 0);
if ($t610) { break 1; }
F120::run(($l4 + 456) & 0xFFFFFFFF, $l18);
$l34 = $l53;
$t611 = __loadI64($l4 + 464);
$t612 = __ltu64($t611, (__add64($l34, $l32)));
if ($t612) { break 5; }
$t613 = __loadI32($l4 + 456);
F598::run(($l4 + 432) & 0xFFFFFFFF, ($t613 + $l32) & 0xFFFFFFFF, $l34);
$l7 = (int)(($l47 < 1));
$t614 = __loadI64($l4 + 448);
$l47 = $t614;
$t615 = __loadI64($l4 + 440);
$l43 = $t615;
$t616 = __loadI32($l4 + 436);
$l9 = $t616;
$t617 = __loadI32($l4 + 432);
$l32 = $t617;
do {
$t618 = $l7;
if ($t618) { break 1; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1624, $l47);
__storeI64($l4 + 1616, $l43);
__storeI32($l4 + 1612, $l9);
__storeI32($l4 + 1608, $l32);
} while (false);
$l5 = __add64($l5, -1);
$l31 = ($l31 + 12) & 0xFFFFFFFF;
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
do {
$t619 = (((($l47 < -6917529027641081856)) ? ((__shru64($l47, 56)) & 31) : $l43) !== 0);
if ($t619) { break 1; }
do {
$t620 = ($l47 < 1);
if ($t620) { break 1; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
$t621 = ($l39 < 1);
if ($t621) { break 2; }
F61::run(($l4 + 1632) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
$l9 = (int)(($l39 < -6917529027641081856));
$l5 = __add64((($l9) ? ((__shru64($l39, 56)) & 31) : $l50), -6);
$t622 = __ltu64(5, $l5);
if ($t622) { break 1; }
do {
do {
do {
do {
$t623 = ($l5 & 0xFFFFFFFF);
if ($t623 === 0) { break 1; } elseif ($t623 === 1) { break 3; } elseif ($t623 === 2) { break 4; } elseif ($t623 === 3) { break 5; } elseif ($t623 === 4) { break 5; } elseif ($t623 === 5) { break 2; } else { break 1; }
} while (false);
$t624 = F20::run(($l9) ? (($l4 + 1632) & 0xFFFFFFFF) : $l51, 266183, 6);
$t625 = $t624;
if ($t625) { break 4; }
$t626 = __loadI64($l1 + 40);
$l5 = $t626;
$t627 = __loadI64($l1 + 32);
$t628 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t627) !== 0);
if ($t628) { break 4; }
do {
$t629 = ($l39 < 1);
if ($t629) { break 1; }
F61::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
do {
$t630 = ($l5 < 1);
if ($t630) { break 1; }
F61::run($l15);
} while (false);
$t631 = __loadI64($l4 + 1624);
__storeI64($l15 + 16, $t631);
$t632 = __loadI64($l4 + 1616);
__storeI64($l15 + 8, $t632);
$t633 = __loadI64($l4 + 1608);
__storeI64($l15, $t633);
break 5;
} while (false);
$t634 = F20::run(($l9) ? (($l4 + 1632) & 0xFFFFFFFF) : $l51, 267160, 11);
$t635 = $t634;
if ($t635) { break 3; }
$t636 = __loadI64($l1 + 64);
$l5 = $t636;
$t637 = __loadI64($l1 + 56);
$t638 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t637) !== 0);
if ($t638) { break 3; }
do {
$t639 = ($l39 < 1);
if ($t639) { break 1; }
F61::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
do {
$t640 = ($l5 < 1);
if ($t640) { break 1; }
F61::run($l16);
} while (false);
$t641 = __loadI64($l4 + 1624);
__storeI64($l16 + 16, $t641);
$t642 = __loadI64($l4 + 1616);
__storeI64($l16 + 8, $t642);
$t643 = __loadI64($l4 + 1608);
__storeI64($l16, $t643);
break 4;
} while (false);
$t644 = F20::run(($l9) ? (($l4 + 1632) & 0xFFFFFFFF) : $l51, 264980, 7);
$t645 = $t644;
if ($t645) { break 2; }
do {
$t646 = ($l39 < 1);
if ($t646) { break 1; }
F61::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
do {
$t647 = __loadI64($l1 + 64);
$t648 = ($t647 < 1);
if ($t648) { break 1; }
F61::run($l16);
} while (false);
$t649 = __loadI64($l4 + 1624);
__storeI64($l16 + 16, $t649);
$t650 = __loadI64($l4 + 1616);
__storeI64($l16 + 8, $t650);
$t651 = __loadI64($l4 + 1608);
__storeI64($l16, $t651);
break 3;
} while (false);
$t652 = __loadI64((($l9) ? (($l4 + 1632) & 0xFFFFFFFF) : $l51));
$l7 = (int)(($t652 === 8314896635104159083));
} while (false);
do {
$t653 = ($l39 < 1);
if ($t653) { break 1; }
F61::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
do {
do {
$t654 = ($l7 === 0);
if ($t654) { break 1; }
$t655 = __loadI64($l1 + 88);
$l5 = $t655;
$t656 = __loadI64($l1 + 80);
$t657 = (((int)((((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t656) === 0))) === 0);
if ($t657) { break 2; }
do {
$t658 = ($l5 < 1);
if ($t658) { break 1; }
F61::run($l14);
} while (false);
$t659 = __loadI64($l4 + 1624);
__storeI64($l14 + 16, $t659);
$t660 = __loadI64($l4 + 1616);
__storeI64($l14 + 8, $t660);
$t661 = __loadI64($l4 + 1608);
__storeI64($l14, $t661);
break 3;
} while (false);
$t662 = ($l47 < 1);
if ($t662) { break 2; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
break 2;
} while (false);
$t663 = ($l47 < 1);
if ($t663) { break 1; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
do {
$t664 = __loadI64($l1 + 432);
$t665 = !__ltu64(($l52 & 65535), $t664);
if ($t665) { break 1; }
do {
do {
$t666 = __loadI32($l1 + 424);
$l53 = $l52 & 65535;
$t667 = __loadI32((($t666 + (($l53 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l51 = $t667;
$l7 = ($l33 ^ 1) & $l51;
$t668 = ($l7 | $l48) & 1;
if ($t668) { break 1; }
$l38 = 0;
$t669 = $l54;
if ($t669) { break 9; }
$l38 = 0;
$t670 = __loadI3216U($l1 + 546);
$t671 = ($l53 === $t670);
if ($t671) { break 2; }
$t672 = __loadI32($l1 + 524);
$l38 = (int)(($t672 === 0));
break 2;
} while (false);
$l38 = $l7 ^ 1;
$t673 = $l54;
if ($t673) { break 8; }
} while (false);
$t674 = __loadI32($l1 + 528);
$t675 = $t674 | ($l51 & 128);
if ($t675) { break 7; }
$t676 = __loadI32($l1 + 520);
$t677 = $t676;
if ($t677) { break 7; }
$t678 = __loadI64($l1 + 456);
$l35 = $t678;
$t679 = __ltu64($l35, 2);
if ($t679) { break 7; }
do {
$t680 = __loadI64($l1 + 312);
$l37 = $t680;
$t681 = __loadI32($l1 + 448);
$t682 = F1976::run($t681, $l35);
$l7 = $t682;
$t683 = !__ltu64($l7, $l37);
if ($t683) { break 1; }
$t684 = __loadI32($l1 + 304);
$l48 = $t684;
$l7 = ($l48 + (__mul32($l7, 28))) & 0xFFFFFFFF;
$t685 = __loadI328U($l7 + 26);
$t686 = ($t685 !== 1);
if ($t686) { break 8; }
do {
$t687 = __loadI64($l1 + 408);
$l39 = $t687;
$t688 = __loadI3216U($l7 + 24);
$l7 = $t688;
$t689 = !__ltu64($l7, $l39);
if ($t689) { break 1; }
$t690 = __loadI32($l1 + 400);
$l56 = $t690;
$l7 = ($l56 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t691 = __loadI32($l7);
$t692 = __loadI64($l7 + 16);
$l5 = $t692;
$l32 = (int)(($l5 < -6917529027641081856));
$l9 = ($l32) ? $l7 : $t691;
do {
do {
$t693 = __loadI64($l7 + 8);
$l5 = ($l32) ? ((__shru64($l5, 56)) & 31) : $t693;
$t694 = ($l5 === 0);
if ($t694) { break 1; }
$t695 = __loadI328S($l9);
$t696 = (__s32($t695) <= __s32(4294967231));
if ($t696) { break 2; }
} while (false);
__storeI64($l4 + 1648, 0);
__storeI64($l4 + 1640, 28);
__storeI32($l4 + 1636, 0);
__storeI32($l4 + 1632, 283952);
__storeI64($l4 + 1624, -5764607523034234880);
__storeI64($l4 + 1616, $l5);
__storeI32($l4 + 1612, 0);
__storeI32($l4 + 1608, $l9);
$t697 = F1018::run(($l4 + 1632) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF);
$t698 = (($t697 & 1) === 0);
if ($t698) { break 10; }
$t699 = __loadI32($l1 + 448);
$l9 = ((($t699 + (((($l35 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l5 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t700 = ($l5 < 2);
if ($t700) { break 11; }
do {
do {
do {
do {
do {
do {
do {
do {
$l5 = __add64($l5, -1);
$t701 = !__ltu64($l5, $l35);
if ($t701) { break 1; }
$t702 = __loadI32($l9);
$l32 = $t702;
$l50 = $l32;
$t703 = !__ltu64($l50, $l37);
if ($t703) { break 2; }
$l57 = __mul32($l32, 28);
$t704 = __loadI3216U((($l48 + $l57) & 0xFFFFFFFF) + 24);
$l7 = $t704;
$t705 = !__ltu64($l7, $l39);
if ($t705) { break 3; }
$l7 = ($l56 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t706 = __loadI64($l7 + 16);
$l34 = $t706;
$t707 = __loadI64($l7 + 8);
$l31 = (int)(($l34 < -6917529027641081856));
$l34 = ($l31) ? ((__shru64($l34, 56)) & 31) : $t707;
$t708 = ($l34 === 0);
if ($t708) { break 8; }
$t709 = __loadI32($l7);
$l7 = ($l31) ? $l7 : $t709;
$t710 = __loadI328S($l7);
$t711 = (__s32($t710) <= __s32(4294967231));
if ($t711) { break 4; }
$l34 = __add64($l34, -3);
$t712 = __ltu64(5, $l34);
if ($t712) { break 8; }
do {
do {
do {
do {
$t713 = ($l34 & 0xFFFFFFFF);
if ($t713 === 0) { break 1; } elseif ($t713 === 1) { break 2; } elseif ($t713 === 2) { break 4; } elseif ($t713 === 3) { break 12; } elseif ($t713 === 4) { break 12; } elseif ($t713 === 5) { break 3; } else { break 1; }
} while (false);
$t714 = F20::run($l7, 269322, 3);
$t715 = $t714;
if ($t715) { break 11; }
break 22;
} while (false);
$t716 = __loadI32($l7);
$t717 = ($t716 === 1752457581);
if ($t717) { break 21; }
break 10;
} while (false);
$t718 = __loadI64($l7);
$t719 = ($t718 === 7310575213499737460);
if ($t719) { break 20; }
break 9;
} while (false);
$t720 = F20::run($l7, 271143, 5);
$t721 = $t720;
if ($t721) { break 8; }
$t722 = __loadI64($l1 + 312);
$l5 = $t722;
$t723 = !__ltu64($l50, $l5);
if ($t723) { break 5; }
do {
$t724 = __loadI32($l1 + 304);
$l9 = $t724;
$t725 = __loadI32((($l9 + $l57) & 0xFFFFFFFF));
$l31 = $t725;
$t726 = ($l31 !== 4294967295);
if ($t726) { break 1; }
$t727 = F1975::run($l1, 1, $l52, $l41, $l46, $l55);
$l48 = $t727;
break 21;
} while (false);
$l48 = ($l5 & 0xFFFFFFFF);
$l56 = 0;
do {
$t728 = __loadI64($l1 + 320);
$l34 = $t728;
$t729 = __ltu64($l5, $l34);
if ($t729) { break 1; }
F68::run(($l4 + 328) & 0xFFFFFFFF, $l9, $l5, $l34, 28, 2683657749);
$t730 = __loadI32($l4 + 328);
$l9 = $t730;
$t731 = __loadI64($l4 + 336);
$l34 = $t731;
__storeI64($l1 + 304, 0);
__storeI64($l1 + 320, $l34);
__storeI32($l1 + 304, $l9);
$l56 = (int)(($l34 === 0));
} while (false);
$l35 = __add64($l5, 1);
__storeI64($l1 + 312, $l35);
$l7 = ($l9 + (__mul32($l48, 28))) & 0xFFFFFFFF;
__storeI328($l7 + 27, $l41);
__storeI328($l7 + 26, 1);
__storeI3216($l7 + 24, $l52);
__storeI32($l7 + 20, 0);
__storeI32($l7 + 16, $l55);
__storeI32($l7 + 12, $l46);
__storeI32($l7 + 8, $l32);
__storeI32($l7 + 4, 4294967295);
__storeI32($l7, $l31);
$t732 = __loadI32($l1 + 328);
$l7 = $t732;
do {
$t733 = __loadI64($l1 + 336);
$l34 = $t733;
$t734 = __loadI64($l1 + 344);
$l37 = $t734;
$t735 = __ltu64($l34, $l37);
if ($t735) { break 1; }
F68::run(($l4 + 312) & 0xFFFFFFFF, $l7, $l34, $l37, 4, 2683657749);
$t736 = __loadI32($l4 + 312);
$l7 = $t736;
$t737 = __loadI64($l4 + 320);
$l37 = $t737;
__storeI64($l1 + 328, 0);
__storeI64($l1 + 344, $l37);
__storeI32($l1 + 328, $l7);
} while (false);
__storeI64($l1 + 336, __add64($l34, 1));
__storeI32((($l7 + (((($l34 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 4294967295);
$t738 = __loadI64($l1 + 360);
$l34 = $t738;
$t739 = !__ltu64($l50, $l34);
if ($t739) { break 6; }
$t740 = __loadI32($l1 + 352);
$l41 = $t740;
$l32 = ($l32 << (2 & 31)) & 0xFFFFFFFF;
$t741 = __loadI32((($l41 + $l32) & 0xFFFFFFFF));
$l7 = $t741;
do {
$t742 = __loadI64($l1 + 368);
$l37 = $t742;
$t743 = __ltu64($l34, $l37);
if ($t743) { break 1; }
F68::run(($l4 + 296) & 0xFFFFFFFF, $l41, $l34, $l37, 4, 2683657749);
$t744 = __loadI32($l4 + 296);
$l41 = $t744;
$t745 = __loadI64($l4 + 304);
$l37 = $t745;
__storeI64($l1 + 352, 0);
__storeI64($l1 + 368, $l37);
__storeI32($l1 + 352, $l41);
} while (false);
__storeI32((($l41 + (((($l34 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
__storeI64($l1 + 360, __add64($l34, 1));
__storeI32((($l41 + $l32) & 0xFFFFFFFF), $l48);
do {
do {
$t746 = ($l7 === 4294967295);
if ($t746) { break 1; }
$t747 = __ltu64($l5, $l7);
if ($t747) { break 2; }
do {
$t748 = ($l56 === 0);
if ($t748) { break 1; }
__storeI64($l4 + 1632, 0);
__storeI64($l4 + 1648, 0);
__storeI64($l4 + 1640, $l35);
__storeI32($l4 + 1632, $l9);
F583::run(($l4 + 1632) & 0xFFFFFFFF, $l35, $l35, 2683657749);
$t749 = __loadI32($l4 + 1632);
$l9 = $t749;
__storeI32($l1 + 304, $l9);
$t750 = __loadI64($l4 + 1640);
__storeI64($l1 + 312, $t750);
$t751 = __loadI64($l4 + 1648);
__storeI64($l1 + 320, $t751);
} while (false);
__storeI32((($l9 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 8, $l48);
break 22;
} while (false);
$t752 = __ltu64($l5, $l31);
if ($t752) { break 8; }
do {
$t753 = ($l56 === 0);
if ($t753) { break 1; }
__storeI64($l4 + 1608, 0);
__storeI64($l4 + 1624, 0);
__storeI64($l4 + 1616, $l35);
__storeI32($l4 + 1608, $l9);
F583::run(($l4 + 1608) & 0xFFFFFFFF, $l35, $l35, 2683657749);
$t754 = __loadI32($l4 + 1608);
$l9 = $t754;
__storeI32($l1 + 304, $l9);
$t755 = __loadI64($l4 + 1616);
__storeI64($l1 + 312, $t755);
$t756 = __loadI64($l4 + 1624);
__storeI64($l1 + 320, $t756);
} while (false);
__storeI32((($l9 + (__mul32($l31, 28))) & 0xFFFFFFFF) + 4, $l48);
break 21;
} while (false);
F41::run(1341828874, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1661093569, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1661093569, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1661093569, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1661093569, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1341828874, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1341828874, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1341828874, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F46::run(1661093569, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1661093569, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1661093569, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 1485);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2033683269, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2033683269, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(2033683269, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2033683269, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2033683269, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t757 = F1975::run($l1, 1, $l52, $l33, $l46, $l55);
$l48 = $t757;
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
$t758 = __loadI32($l1 + 640);
$t759 = ($l33 | ((int)(($t758 === 4294967295)))) & 1;
if ($t759) { break 1; }
do {
do {
$t760 = ($l40 !== 5);
if ($t760) { break 1; }
$t761 = F20::run($l36, 271143, 5);
$t762 = ($t761 === 0);
if ($t762) { break 2; }
} while (false);
$t763 = __loadI3216U($l1 + 538);
$t764 = __loadI3216U($l1 + 540);
$t765 = ((((int)(($l53 === $t763))) | ((int)(($l53 === $t764)))) !== 1);
if ($t765) { break 2; }
$t766 = ($l55 === 0);
if ($t766) { break 2; }
$l37 = $l44 & 4294967295;
$l39 = __add64(($l45 & 4294967295), $l37);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t767 = ($l37 === $l39);
if ($t767) { break 3; }
$t768 = __loadI64($l1 + 384);
$t769 = !__ltu64($l37, $t768);
if ($t769) { break 3; }
do {
$t770 = __loadI32($l1 + 376);
$l7 = ($t770 + (__mul32((($l37 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$t771 = __loadI32($l7);
$t772 = __loadI32($l1 + 532);
$t773 = ($t771 !== $t772);
if ($t773) { break 1; }
$t774 = __loadI32($l7 + 8);
$l9 = $t774;
$t775 = ($l9 === 0);
if ($t775) { break 1; }
$l34 = $l9;
$t776 = __loadI32($l7 + 4);
$l7 = $t776;
$l5 = $l7;
$l32 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t777 = ($l34 === 0);
if ($t777) { break 1; }
$t778 = __loadI64($l1 + 296);
$t779 = __ltu64($l5, $t778);
if ($t779) { break 2; }
} while (false);
$t780 = ($l32 !== 1);
if ($t780) { break 3; }
break 7;
} while (false);
F120::run(($l4 + 280) & 0xFFFFFFFF, $l18);
$t781 = __loadI64($l4 + 288);
$t782 = !__ltu64($l5, $t781);
if ($t782) { break 3; }
do {
$t783 = __loadI32($l4 + 280);
$t784 = __loadI328U((($t783 + $l7) & 0xFFFFFFFF));
$l9 = (($t784 + 4294967248) & 0xFFFFFFFF) & 255;
$t785 = ($l9 > 9);
if ($t785) { break 1; }
$l35 = __mul64($l32, 10);
$t786 = ((__shru64($l35, 32)) & 0xFFFFFFFF);
if ($t786) { break 5; }
$l31 = ($l35 & 0xFFFFFFFF);
$l32 = ($l31 + $l9) & 0xFFFFFFFF;
$t787 = ($l32 < $l31);
if ($t787) { break 6; }
} while (false);
$l34 = __add64($l34, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
__storeI328($l1 + 661, 1);
break 7;
} while (false);
F41::run(1669541245, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1669541245, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1669541245, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l37 = __add64($l37, 1);
continue 1;
}
} while (false);
$t788 = __loadI32($l1 + 652);
$l7 = ($t788 + 1) & 0xFFFFFFFF;
$t789 = ($l7 === 0);
if ($t789) { break 2; }
__storeI328($l1 + 662, 1);
__storeI32($l1 + 652, $l7);
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t790 = (($l38 & 1) === 0);
if ($t790) { break 1; }
$t791 = F1979::run($l1, $l48, $l52, $l33);
$l7 = $t791;
$t792 = $l54;
if ($t792) { break 5; }
do {
$t793 = __loadI3216U($l1 + 536);
$t794 = ($l53 !== $t793);
if ($t794) { break 1; }
F1997::run($l1);
} while (false);
do {
$t795 = $l42;
if ($t795) { break 1; }
$t796 = F20::run($l36, 270353, 3);
$t797 = $t796;
if ($t797) { break 1; }
__storeI328($l1 + 550, 1);
} while (false);
$t798 = (($l51 & 4) === 0);
if ($t798) { break 6; }
__storeI64($l4 + 784, -5764607523034234880);
__storeI32($l4 + 772, 0);
__storeI32($l4 + 768, $l36);
__storeI64($l4 + 776, $l40);
F1996::run(($l4 + 264) & 0xFFFFFFFF, $l2, $l11, ($l4 + 768) & 0xFFFFFFFF);
$t799 = __loadI64($l4 + 272);
$l34 = $t799;
$t800 = __loadI64($l4 + 264);
$l5 = $t800;
$t801 = ($l40 !== 8);
if ($t801) { break 4; }
$t802 = __loadI64($l36);
$t803 = ($t802 !== 7018141357218227572);
if ($t803) { break 4; }
$t804 = !__ltu64($l11, $l5);
if ($t804) { break 4; }
$t805 = !__ltu64($l11, $l6);
if ($t805) { break 9; }
$t806 = __loadI328U((($l21 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t806;
$t807 = ($l9 !== 13);
if ($t807) { break 2; }
$l35 = __add64($l11, 1);
$t808 = __ltu64($l35, $l5);
if ($t808) { break 3; }
$l11 = $l35;
break 4;
} while (false);
$t809 = __loadI64($l4 + 1408);
$t810 = ($t809 < 1);
if ($t810) { continue 23; }
F61::run(($l4 + 1392) & 0xFFFFFFFF);
continue 23;
} while (false);
$l11 = __add64($l11, (((int)(($l9 === 10)))));
break 2;
} while (false);
$t811 = !__ltu64($l35, $l6);
if ($t811) { break 7; }
$t812 = __loadI328U((($l21 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = (($t812 === 10)) ? (__add64($l11, 2)) : $l35;
} while (false);
__storeI64($l4 + 760, -5764607523034234880);
__storeI64($l4 + 752, $l40);
__storeI32($l4 + 748, 0);
__storeI32($l4 + 744, $l36);
do {
$l32 = (int)(!__ltu64($l11, $l5));
$t813 = (($l7 ^ 4294967295) | $l32) & 1;
if ($t813) { break 1; }
$t814 = F1995::run(($l4 + 744) & 0xFFFFFFFF);
F1991::run($l1, $l2, $l11, $l5, $t814);
} while (false);
$l9 = 0;
$t815 = ($l40 !== 5);
if ($t815) { break 14; }
$t816 = F20::run($l36, 270787, 5);
$t817 = $t816;
if ($t817) { break 13; }
$t818 = $l32;
if ($t818) { break 13; }
$t819 = __loadI32($l1 + 528);
$t820 = $t819;
if ($t820) { break 13; }
do {
$t821 = __loadI64($l4 + 1408);
$t822 = ($t821 < 1);
if ($t822) { break 1; }
F61::run(($l4 + 1392) & 0xFFFFFFFF);
} while (false);
$t823 = __ltu64($l6, $l5);
if ($t823) { break 7; }
$l9 = ($l21 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t824 = __loadI328S($l9);
$t825 = (__s32($t824) <= __s32(4294967231));
if ($t825) { break 8; }
do {
$t826 = ($l5 === $l6);
if ($t826) { break 1; }
$t827 = __loadI328S((($l21 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t828 = (__s32($t827) <= __s32(4294967231));
if ($t828) { break 10; }
} while (false);
__storeI64($l4 + 736, -5764607523034234880);
__storeI32($l4 + 724, 0);
__storeI32($l4 + 720, $l9);
$l35 = __sub64($l5, $l11);
__storeI64($l4 + 728, $l35);
F59::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF);
$t829 = __loadI64($l4 + 168);
$l5 = $t829;
__storeI64($l4 + 1072, $l5);
$t830 = __loadI64($l4 + 160);
$l11 = $t830;
__storeI64($l4 + 1064, $l11);
$t831 = __loadI64($l4 + 152);
__storeI64($l4 + 1056, $t831);
$l11 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l11;
do {
$t832 = ($l5 < 1);
if ($t832) { break 1; }
F61::run(($l4 + 1056) & 0xFFFFFFFF);
} while (false);
$t833 = ($l11 === 0);
if ($t833) { break 15; }
F1986::run(($l4 + 128) & 0xFFFFFFFF, $l9, $l35, 1748341143);
$t834 = __loadI32($l1 + 496);
$l9 = $t834;
$t835 = __loadI64($l4 + 144);
$l11 = $t835;
$t836 = __loadI64($l4 + 136);
$l35 = $t836;
$t837 = __loadI32($l4 + 132);
$l32 = $t837;
$t838 = __loadI32($l4 + 128);
$l31 = $t838;
do {
$t839 = __loadI64($l1 + 504);
$l5 = $t839;
$t840 = __loadI64($l1 + 512);
$l37 = $t840;
$t841 = __ltu64($l5, $l37);
if ($t841) { break 1; }
F68::run(($l4 + 112) & 0xFFFFFFFF, $l9, $l5, $l37, 24, 1748341143);
$t842 = __loadI32($l4 + 112);
$l9 = $t842;
$t843 = __loadI64($l4 + 120);
$l37 = $t843;
__storeI64($l1 + 496, 0);
__storeI64($l1 + 512, $l37);
__storeI32($l1 + 496, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l9 + 16, $l11);
__storeI64($l9 + 8, $l35);
__storeI32($l9 + 4, $l32);
__storeI32($l9, $l31);
__storeI64($l1 + 504, __add64($l5, 1));
break 15;
} while (false);
$l9 = 0;
do {
$t844 = ($l40 !== 5);
if ($t844) { break 1; }
$t845 = F20::run($l36, 270787, 5);
$l9 = (int)(($t845 === 0));
} while (false);
do {
$t846 = __loadI64($l4 + 1408);
$t847 = ($t846 < 1);
if ($t847) { break 1; }
F61::run(($l4 + 1392) & 0xFFFFFFFF);
} while (false);
$t848 = ($l9 === 0);
if ($t848) { continue 19; }
__storeI64($l4 + 1024, 0);
__storeI64($l4 + 1016, 5);
__storeI32($l4 + 1012, 0);
__storeI32($l4 + 1008, 270787);
F1996::run(($l4 + 96) & 0xFFFFFFFF, $l2, $l11, ($l4 + 1008) & 0xFFFFFFFF);
$t849 = __loadI64($l4 + 104);
$l5 = $t849;
do {
$t850 = __loadI64($l4 + 96);
$l34 = $t850;
$t851 = !__ltu64($l11, $l34);
if ($t851) { break 1; }
do {
$t852 = (($l7 & 1) === 0);
if ($t852) { break 1; }
F1991::run($l1, $l2, $l11, $l34, 0);
} while (false);
$t853 = __loadI32($l1 + 528);
$t854 = $t853;
if ($t854) { break 1; }
$t855 = __ltu64($l6, $l34);
if ($t855) { break 10; }
$l9 = ($l21 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t856 = __loadI328S($l9);
$t857 = (__s32($t856) <= __s32(4294967231));
if ($t857) { break 11; }
do {
$t858 = ($l34 === $l6);
if ($t858) { break 1; }
$t859 = __loadI328S((($l21 + (($l34 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t860 = (__s32($t859) <= __s32(4294967231));
if ($t860) { break 13; }
} while (false);
__storeI64($l4 + 712, -5764607523034234880);
__storeI32($l4 + 700, 0);
__storeI32($l4 + 696, $l9);
$l35 = __sub64($l34, $l11);
__storeI64($l4 + 704, $l35);
F59::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 696) & 0xFFFFFFFF);
$t861 = __loadI64($l4 + 88);
$l11 = $t861;
__storeI64($l4 + 1000, $l11);
$t862 = __loadI64($l4 + 80);
$l34 = $t862;
__storeI64($l4 + 992, $l34);
$t863 = __loadI64($l4 + 72);
__storeI64($l4 + 984, $t863);
$l34 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l34;
do {
$t864 = ($l11 < 1);
if ($t864) { break 1; }
F61::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
$t865 = ($l34 === 0);
if ($t865) { break 1; }
F1986::run(($l4 + 48) & 0xFFFFFFFF, $l9, $l35, 1748341143);
$t866 = __loadI32($l1 + 496);
$l9 = $t866;
$t867 = __loadI64($l4 + 64);
$l34 = $t867;
$t868 = __loadI64($l4 + 56);
$l35 = $t868;
$t869 = __loadI32($l4 + 52);
$l32 = $t869;
$t870 = __loadI32($l4 + 48);
$l31 = $t870;
do {
$t871 = __loadI64($l1 + 504);
$l11 = $t871;
$t872 = __loadI64($l1 + 512);
$l37 = $t872;
$t873 = __ltu64($l11, $l37);
if ($t873) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l9, $l11, $l37, 24, 1748341143);
$t874 = __loadI32($l4 + 32);
$l9 = $t874;
$t875 = __loadI64($l4 + 40);
$l37 = $t875;
__storeI64($l1 + 496, 0);
__storeI64($l1 + 512, $l37);
__storeI32($l1 + 496, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l9 + 16, $l34);
__storeI64($l9 + 8, $l35);
__storeI32($l9 + 4, $l32);
__storeI32($l9, $l31);
__storeI64($l1 + 504, __add64($l11, 1));
} while (false);
$t876 = (($l7 & 1) === 0);
if ($t876) { break 2; }
F1978::run($l1);
$l11 = $l5;
continue 19;
} while (false);
$t877 = __loadI64($l4 + 1408);
$t878 = ($t877 < 1);
if ($t878) { continue 18; }
F61::run(($l4 + 1392) & 0xFFFFFFFF);
continue 18;
} while (false);
F1981::run($l1);
$l11 = $l5;
continue 17;
} while (false);
F38::run(874170571, 1575);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 1675);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 1691);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 1747);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 1747);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 1747);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(874170571, 1852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 1852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 1852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t879 = F20::run($l36, 270866, 5);
$l9 = (int)(($t879 === 0));
} while (false);
do {
$t880 = __loadI64($l4 + 1408);
$t881 = ($t880 < 1);
if ($t881) { break 1; }
F61::run(($l4 + 1392) & 0xFFFFFFFF);
} while (false);
$t882 = __loadI32($l1 + 528);
$t883 = (($l9 & ((int)(($t882 === 0)))) === 0);
if ($t883) { break 1; }
$t884 = $l32;
if ($t884) { break 1; }
$t885 = __loadI64($l1 + 16);
$l35 = $t885;
$t886 = __loadI64($l1 + 8);
$t887 = (((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $t886) !== 0);
if ($t887) { break 1; }
$t888 = __ltu64($l6, $l5);
if ($t888) { break 2; }
$l9 = ($l21 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t889 = __loadI328S($l9);
$t890 = (__s32($t889) <= __s32(4294967231));
if ($t890) { break 3; }
do {
$t891 = ($l5 === $l6);
if ($t891) { break 1; }
$t892 = __loadI328S((($l21 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t893 = (__s32($t892) <= __s32(4294967231));
if ($t893) { break 5; }
} while (false);
F1986::run(($l4 + 240) & 0xFFFFFFFF, $l9, __sub64($l5, $l11), 1748341143);
$t894 = __loadI64($l4 + 256);
$l5 = $t894;
__storeI64($l4 + 1048, $l5);
$t895 = __loadI64($l4 + 248);
$l11 = $t895;
__storeI64($l4 + 1040, $l11);
$t896 = __loadI64($l4 + 240);
__storeI64($l4 + 1032, $t896);
__storeI64($l4 + 1624, 0);
__storeI64($l4 + 1616, 1);
__storeI32($l4 + 1612, 0);
__storeI32($l4 + 1608, 302832);
do {
do {
$t897 = F210::run(($l4 + 1032) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF);
$t898 = $t897 & 1;
if ($t898) { break 1; }
$t899 = __loadI64($l4 + 1048);
$l5 = $t899;
__storeI64($l4 + 1648, $l5);
$t900 = __loadI64($l4 + 1040);
__storeI64($l4 + 1640, $t900);
$t901 = __loadI64($l4 + 1032);
__storeI64($l4 + 1632, $t901);
do {
do {
$t902 = ($l5 > 0);
if ($t902) { break 1; }
$t903 = ($l5 !== -5764607523034234880);
if ($t903) { break 2; }
} while (false);
F179::run(($l4 + 1632) & 0xFFFFFFFF);
$t904 = __loadI64($l4 + 1648);
$l5 = $t904;
} while (false);
$t905 = __loadI64($l4 + 1640);
$l11 = $t905;
$t906 = __loadI32($l4 + 1636);
$l9 = $t906;
$t907 = __loadI32($l4 + 1632);
$l32 = $t907;
break 2;
} while (false);
$l5 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l11;
F520::run(($l4 + 1632) & 0xFFFFFFFF, $l5);
F1988::run(($l4 + 1032) & 0xFFFFFFFF, 0, $l5, 0, ($l4 + 1632) & 0xFFFFFFFF);
F120::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 1632) & 0xFFFFFFFF);
$t908 = __loadI32($l4 + 224);
$t909 = __loadI64($l4 + 232);
F598::run(($l4 + 200) & 0xFFFFFFFF, $t908, $t909);
$t910 = __loadI64($l4 + 216);
$l5 = $t910;
$t911 = __loadI64($l4 + 208);
$l11 = $t911;
$t912 = __loadI32($l4 + 204);
$l9 = $t912;
$t913 = __loadI32($l4 + 200);
$l32 = $t913;
F118::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
do {
$t914 = __loadI64($l4 + 1048);
$t915 = ($t914 < 1);
if ($t915) { break 1; }
F61::run(($l4 + 1032) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1384, $l5);
__storeI64($l4 + 1376, $l11);
__storeI32($l4 + 1372, $l9);
__storeI32($l4 + 1368, $l32);
F59::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 1368) & 0xFFFFFFFF);
$t916 = __loadI64($l4 + 192);
$l5 = $t916;
__storeI64($l4 + 1360, $l5);
$t917 = __loadI64($l4 + 184);
$l11 = $t917;
__storeI64($l4 + 1352, $l11);
$t918 = __loadI64($l4 + 176);
__storeI64($l4 + 1344, $t918);
do {
$t919 = __loadI64($l4 + 1384);
$t920 = ($t919 < 1);
if ($t920) { break 1; }
F61::run(($l4 + 1368) & 0xFFFFFFFF);
} while (false);
do {
$t921 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l11) === 0);
if ($t921) { break 1; }
do {
$t922 = __loadI64($l1 + 16);
$t923 = ($t922 < 1);
if ($t923) { break 1; }
F61::run($l1);
} while (false);
$t924 = __loadI64($l4 + 1360);
__storeI64($l1 + 16, $t924);
$t925 = __loadI64($l4 + 1352);
__storeI64($l1 + 8, $t925);
$t926 = __loadI64($l4 + 1344);
__storeI64($l1, $t926);
break 2;
} while (false);
$t927 = ($l5 < 1);
if ($t927) { break 1; }
F61::run(($l4 + 1344) & 0xFFFFFFFF);
} while (false);
do {
$t928 = (($l7 & 1) === 0);
if ($t928) { break 1; }
F1978::run($l1);
$l11 = $l34;
continue 6;
} while (false);
F1981::run($l1);
$l11 = $l34;
continue 5;
} while (false);
F41::run(874170571, 1784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 1784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 1784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = (__ltu64($l34, $l6)) ? $l6 : $l34;
$l32 = ($l34 & 0xFFFFFFFF);
$l7 = ($l21 + $l32) & 0xFFFFFFFF;
$l5 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t929 = ($l35 === $l5);
if ($t929) { break 1; }
$t930 = __loadI328U($l7);
$t931 = F1994::run($t930);
$t932 = $t931 & 1;
if ($t932) { break 2; }
$l35 = $l5;
} while (false);
$l5 = (__ltu64($l35, $l6)) ? $l6 : $l35;
$l31 = ($l35 & 0xFFFFFFFF);
$l7 = ($l21 + $l31) & 0xFFFFFFFF;
$l11 = $l35;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t933 = ($l5 !== $l11);
if ($t933) { break 1; }
$l11 = $l6;
break 3;
} while (false);
$l11 = __add64($l11, 1);
$t934 = __loadI328U($l7);
$l9 = $t934;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t935 = ($l9 !== 62);
if ($t935) { continue 1; }
break;
}
} while (false);
$t936 = !__ltu64($l34, $l35);
if ($t936) { continue 3; }
do {
do {
do {
do {
do {
$t937 = ($l34 === $l6);
if ($t937) { break 1; }
$t938 = __loadI328S((($l21 + $l32) & 0xFFFFFFFF));
$t939 = (__s32($t938) <= __s32(4294967231));
if ($t939) { break 2; }
} while (false);
do {
$t940 = ($l35 === $l6);
if ($t940) { break 1; }
$t941 = __loadI328S((($l21 + $l31) & 0xFFFFFFFF));
$t942 = (__s32($t941) <= __s32(4294967231));
if ($t942) { break 3; }
} while (false);
$l5 = __sub64($l35, $l34);
$l7 = ($l21 + $l32) & 0xFFFFFFFF;
do {
$t943 = __loadI32($l1 + 640);
$t944 = ($t943 === 4294967295);
if ($t944) { break 1; }
__storeI64($l4 + 1240, 0);
__storeI64($l4 + 1232, 2);
__storeI32($l4 + 1228, 0);
__storeI32($l4 + 1224, 266018);
__storeI64($l4 + 952, -5764607523034234880);
__storeI64($l4 + 944, $l5);
__storeI32($l4 + 940, 0);
__storeI32($l4 + 936, $l7);
$t945 = F674::run(($l4 + 936) & 0xFFFFFFFF, ($l4 + 1224) & 0xFFFFFFFF);
$l9 = $t945;
__storeI64($l4 + 1216, 0);
__storeI64($l4 + 1208, 5);
__storeI32($l4 + 1204, 0);
__storeI32($l4 + 1200, 263055);
__storeI64($l4 + 928, -5764607523034234880);
__storeI64($l4 + 920, $l5);
__storeI32($l4 + 916, 0);
__storeI32($l4 + 912, $l7);
do {
do {
$t946 = F674::run(($l4 + 912) & 0xFFFFFFFF, ($l4 + 1200) & 0xFFFFFFFF);
$t947 = $t946 & 1;
if ($t947) { break 1; }
__storeI64($l4 + 1192, 0);
__storeI64($l4 + 1184, 5);
__storeI32($l4 + 1180, 0);
__storeI32($l4 + 1176, 271143);
__storeI64($l4 + 904, -5764607523034234880);
__storeI64($l4 + 896, $l5);
__storeI32($l4 + 892, 0);
__storeI32($l4 + 888, $l7);
$t948 = F674::run(($l4 + 888) & 0xFFFFFFFF, ($l4 + 1176) & 0xFFFFFFFF);
$l32 = $t948;
__storeI64($l4 + 880, -5764607523034234880);
__storeI64($l4 + 872, $l5);
__storeI32($l4 + 868, 0);
__storeI32($l4 + 864, $l7);
F1983::run($l1, ($l4 + 864) & 0xFFFFFFFF);
$t949 = $l32 & 1;
if ($t949) { break 2; }
$t950 = __loadI32($l1 + 652);
$t951 = (($l9 & ((int)(($t950 === 0)))) === 0);
if ($t951) { continue 10; }
$t952 = __loadI32($l1 + 448);
$t953 = __loadI64($l1 + 456);
$t954 = F1976::run($t952, $t953);
$l9 = $t954;
$t955 = __loadI32($l1 + 640);
$t956 = ($l9 !== $t955);
if ($t956) { continue 10; }
$t957 = __loadI32($l1 + 644);
$l7 = ($t957 + 1) & 0xFFFFFFFF;
$t958 = ($l7 === 0);
if ($t958) { break 6; }
__storeI32($l1 + 644, $l7);
$t959 = __loadI328U($l1 + 662);
$l31 = $t959;
$t960 = __loadI328U($l1 + 661);
$l32 = $t960;
$t961 = __loadI32($l1 + 656);
$t962 = ($l7 < $t961);
if ($t962) { continue 10; }
$t963 = $l32 & 1;
if ($t963) { continue 10; }
$t964 = $l31 & 1;
if ($t964) { continue 10; }
__storeI64($l1 + 632, $l11);
__storeI328($l0 + 20, 1);
__storeI32($l0 + 8, $l9);
__storeI328($l0, 1);
$t965 = __loadI64($l1 + 552);
$l5 = $t965;
__storeI64($l10, $l5);
$t966 = __loadI64($l1 + 560);
__storeI64($l10 + 8, $t966);
$t967 = __loadI64($l1 + 568);
__storeI64($l10 + 16, $t967);
$t968 = __loadI64($l1 + 576);
__storeI64($l10 + 24, $t968);
$t969 = __loadI32($l1 + 648);
__storeI32($l0 + 16, $t969);
__storeI6432($l0 + 12, $l5);
break 11;
} while (false);
__storeI64($l4 + 880, -5764607523034234880);
__storeI64($l4 + 872, $l5);
__storeI32($l4 + 868, 0);
__storeI32($l4 + 864, $l7);
F1983::run($l1, ($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t970 = __loadI32($l1 + 652);
$l9 = $t970;
$t971 = ($l9 === 0);
if ($t971) { break 5; }
__storeI64($l4 + 1168, 0);
__storeI64($l4 + 1160, 5);
__storeI32($l4 + 1156, 0);
__storeI32($l4 + 1152, 271143);
__storeI64($l4 + 856, -5764607523034234880);
__storeI64($l4 + 848, $l5);
__storeI32($l4 + 844, 0);
__storeI32($l4 + 840, $l7);
$t972 = F674::run(($l4 + 840) & 0xFFFFFFFF, ($l4 + 1152) & 0xFFFFFFFF);
$t973 = (($t972 & 1) === 0);
if ($t973) { break 5; }
__storeI32($l1 + 652, ($l9 + 4294967295) & 0xFFFFFFFF);
continue 8;
} while (false);
__storeI64($l4 + 880, -5764607523034234880);
__storeI64($l4 + 872, $l5);
__storeI32($l4 + 868, 0);
__storeI32($l4 + 864, $l7);
F1983::run($l1, ($l4 + 864) & 0xFFFFFFFF);
continue 7;
} while (false);
F46::run(874170571, 823);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(874170571, 823);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(874170571, 894);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l1 + 640, 4294967295);
continue 3;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 1664) & 0xFFFFFFFF;
}
}
