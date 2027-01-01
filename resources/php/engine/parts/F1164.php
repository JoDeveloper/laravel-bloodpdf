<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1164 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l59 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 5776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__fill($__bloodpdfEngineM, ($l11 + 1328) & 0xFFFFFFFF, 0, 704);
__fill($__bloodpdfEngineM, ($l11 + 1256) & 0xFFFFFFFF, 0, 72);
do {
$t0 = __loadI32($l0 + 3612);
$l12 = $t0;
$l13 = ($l12 + 10) & 0xFFFFFFFF;
$t1 = ($l13 < $l12);
if ($t1) { break 1; }
__storeI32($l0 + 3612, $l13);
__storeI64($l11 + 2032, 0);
__storeI64($l11 + 2040, 0);
__storeI64($l11 + 2048, 0);
$t2 = __loadI64($l0 + 3328);
$l14 = $t2;
F2079::run($l0, $l1, ($l11 + 2032) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
$l15 = ($l0 + 3056) & 0xFFFFFFFF;
$l16 = ($l0 + 1472) & 0xFFFFFFFF;
$l17 = ($l0 + 3080) & 0xFFFFFFFF;
$l18 = ($l11 + 1232) & 0xFFFFFFFF;
$l19 = ((($l11 + 2344) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l20 = ($l11 + 4600) & 0xFFFFFFFF;
$l21 = ((($l11 + 2192) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l22 = ($l11 + 2028) & 0xFFFFFFFF;
$l23 = ((($l11 + 1176) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l24 = ((($l11 + 1176) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l11 + 1328) & 0xFFFFFFFF) + 336) & 0xFFFFFFFF;
$l26 = ($l11 + 1736) & 0xFFFFFFFF;
$l27 = ($l11 + 1712) & 0xFFFFFFFF;
$l28 = ($l11 + 1536) & 0xFFFFFFFF;
$l29 = ($l11 + 1776) & 0xFFFFFFFF;
$l30 = ((($l11 + 1328) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l31 = ($l11 + 1760) & 0xFFFFFFFF;
$l2 = ($l11 + 1616) & 0xFFFFFFFF;
$l5 = ($l11 + 1568) & 0xFFFFFFFF;
$l32 = ($l11 + 2008) & 0xFFFFFFFF;
$l33 = ($l11 + 1904) & 0xFFFFFFFF;
$l34 = ($l11 + 1792) & 0xFFFFFFFF;
$l35 = ($l11 + 2009) & 0xFFFFFFFF;
$l36 = ((($l11 + 1256) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l37 = ((($l11 + 1256) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l6 = ($l11 + 1640) & 0xFFFFFFFF;
$l9 = ((($l11 + 1328) & 0xFFFFFFFF) + 264) & 0xFFFFFFFF;
$l38 = ($l11 + 1688) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t3 = __loadI64($l11 + 2040);
$l39 = $t3;
$t4 = ($l39 === 0);
if ($t4) { break 1; }
$l40 = __add64($l39, -1);
__storeI64($l11 + 2040, $l40);
$t5 = __loadI32($l11 + 2032);
__copy($__bloodpdfEngineM, ($l11 + 1328) & 0xFFFFFFFF, ($t5 + (__mul32((($l40 & 0xFFFFFFFF)), 704))) & 0xFFFFFFFF, 704);
$t6 = __loadI328U($l11 + 2019);
$t7 = ($t6 === 0);
if ($t7) { break 5; }
__storeI328($l11 + 2019, 0);
$t8 = __loadI32($l11 + 1988);
$t9 = __loadI328U($l11 + 2020);
$t10 = __loadI328U($l11 + 2021);
$t11 = __loadF64($l11 + 1944);
$t12 = __loadF64($l11 + 1952);
$t13 = __loadF64($l11 + 1960);
F2080::run($l0, $l1, ($l11 + 1328) & 0xFFFFFFFF, $t8, $t9, $t10, $t11, $t12, $t13);
$t14 = __loadI64($l11 + 1696);
$l40 = $t14;
$t15 = ($l40 === 0);
if ($t15) { break 5; }
$t16 = __loadI32($l11 + 1688);
$l8 = $t16;
__storeI64($l38, 0);
__storeI64($l38 + 8, 0);
$t17 = __loadI64($l11 + 1704);
$l41 = $t17;
__storeI64($l38 + 16, 0);
$t18 = __loadI64($l11 + 1600);
$l42 = $t18;
$t19 = ($l42 === 0);
if ($t19) { break 2; }
$t20 = __loadI32($l11 + 1592);
$l12 = ($t20 + (__mul32((($l42 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t21 = __loadF64((($l12 + 4294967200) & 0xFFFFFFFF));
$l7 = $t21;
$t22 = __loadF64((($l12 + 4294967192) & 0xFFFFFFFF));
$l4 = $t22;
$l12 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l40 === 0);
if ($t23) { break 2; }
$t24 = __loadI328U((($l12 + 32) & 0xFFFFFFFF));
__storeI328($l11 + 1064, $t24);
$t25 = __loadF64((($l12 + 24) & 0xFFFFFFFF));
__storeF64($l11 + 1056, $t25);
$t26 = __loadF64((($l12 + 16) & 0xFFFFFFFF));
__storeF64($l11 + 1048, $t26);
$t27 = __loadF64($l12);
__storeF64($l11 + 1032, $l4 + $t27);
$t28 = __loadF64((($l12 + 8) & 0xFFFFFFFF));
__storeF64($l11 + 1040, $l7 + $t28);
F913::run($l6, ($l11 + 1032) & 0xFFFFFFFF);
$l40 = __add64($l40, -1);
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t29 = ($l41 === 0);
if ($t29) { break 5; }
break 4;
} while (false);
$t30 = __loadI32($l11 + 2032);
$t31 = __loadI64($l11 + 2048);
F2081::run($t30, 0, $t31);
F2082::run($l0, $l14);
$t32 = __loadI32($l0 + 3612);
$l12 = $t32;
$l9 = ($l12 + 4294967286) & 0xFFFFFFFF;
$t33 = ($l9 > $l12);
if ($t33) { break 2; }
__storeI32($l0 + 3612, $l9);
$__bloodpdfEngineG0 = ($l11 + 5776) & 0xFFFFFFFF;
return;
} while (false);
$t34 = (((int)(($l41 === 0))) === 0);
if ($t34) { break 2; }
break 3;
} while (false);
F45::run(812440962, 719);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l8);
} while (false);
$l43 = 0;
do {
$t35 = __loadI64($l0 + 1424);
$t36 = __loadI32($l11 + 1968);
$l12 = $t36;
$t37 = !__ltu64($l12, $t35);
if ($t37) { break 1; }
$t38 = __loadI32($l0 + 1416);
$t39 = __loadI32((($t38 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l43 = $t39;
} while (false);
$l44 = ($l39 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l11 + 2192) & 0xFFFFFFFF, 0, 48);
$l39 = $l43;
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
$t40 = __loadI32($l11 + 1984);
$l12 = $t40;
$l8 = (int)(($l12 !== 4294967295));
$t41 = $l8;
if ($t41) { break 1; }
$t42 = __loadI64($l11 + 1720);
$t43 = ($t42 === 0);
if ($t43) { break 2; }
} while (false);
$t44 = __loadI32($l0 + 3604);
$t45 = $t44;
if ($t45) { break 2; }
do {
$t46 = ($l12 === 4294967295);
if ($t46) { break 1; }
$t47 = __loadI64($l11 + 1600);
$l40 = $t47;
$t48 = ($l40 === 0);
if ($t48) { break 1; }
$l8 = ($l40 & 0xFFFFFFFF);
$t49 = __loadI32($l11 + 1592);
$l12 = $t49;
do {
$t50 = __loadI64($l11 + 1608);
$t51 = ($t50 !== 0);
if ($t51) { break 1; }
__storeI64($l11 + 2664, 0);
__storeI64($l11 + 2656, $l40);
__storeI32($l11 + 2652, 0);
__storeI32($l11 + 2648, $l12);
F477::run(($l11 + 2648) & 0xFFFFFFFF, $l40, $l40, 140877403);
__storeI32($l11 + 1596, 0);
$t52 = __loadI64($l11 + 2664);
__storeI64($l11 + 1608, $t52);
$t53 = __loadI64($l11 + 2656);
__storeI64($l11 + 1600, $t53);
$t54 = __loadI32($l11 + 2648);
$l12 = $t54;
__storeI32($l11 + 1592, $l12);
} while (false);
$t55 = F1147::run($l0, $l1, ((($l12 + (__mul32($l8, 104))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, 0);
} while (false);
__storeI32($l11 + 1984, 4294967295);
do {
$t56 = __loadI64($l11 + 1720);
$t57 = ($t56 === 0);
if ($t57) { break 1; }
__storeI64($l11 + 1720, 0);
} while (false);
$t58 = __loadI64($l11 + 1744);
$t59 = ($t58 === 0);
if ($t59) { break 1; }
__storeI64($l11 + 1744, 0);
} while (false);
__storeI328($l11 + 1176, 0);
$t60 = __loadI328U($l11 + 1530);
$t61 = ($t60 !== 1);
if ($t61) { break 4; }
$t62 = __loadI32($l11 + 1968);
F825::run(($l11 + 24) & 0xFFFFFFFF, $l0, $t62);
$t63 = __loadI64($l11 + 24);
$l40 = $t63;
$t64 = (($l40 & 255) !== 1);
if ($t64) { break 3; }
$l40 = __shru64($l40, 32);
$t65 = __loadI64($l0 + 264);
$t66 = __ltu64($l40, $t65);
if ($t66) { break 2; }
F48::run(1892763002, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t67 = $l8;
if ($t67) { break 1; }
do {
do {
$t68 = __loadI64($l11 + 1744);
$l40 = $t68;
$t69 = (((int)(($l40 === 0))) === 0);
if ($t69) { break 1; }
$l40 = 1;
break 2;
} while (false);
$l40 = __add64($l40, -1);
__storeI64($l11 + 1744, $l40);
$t70 = __loadI32($l11 + 1736);
$t71 = __loadI6432U((($t70 + (((($l40 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l40 = $t71 << (32 & 63);
} while (false);
do {
$l40 = ((($l40 & 1) === 0)) ? ($l40 | 1) : 0;
$t72 = (($l40 & 1) === 0);
if ($t72) { break 1; }
$l12 = ((__shru64($l40, 32)) & 0xFFFFFFFF);
F825::run(($l11 + 40) & 0xFFFFFFFF, $l0, $l12);
$t73 = __loadI648U($l11 + 40);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
$t75 = __loadF64($l11 + 1456);
$t76 = __loadF64($l11 + 1488);
$t77 = __loadF64($l11 + 1480);
$t78 = __loadI328U($l11 + 1523);
$t79 = __loadI328U($l11 + 2014);
F1123::run($l0, $l1, $l12, 0, $l5, $t75, $t76, $t77, $l33, $l2, $l9, $l6, $l31, $l34, $l35, $l32, $t78 | $t79);
} while (false);
do {
do {
$t80 = __loadI64($l11 + 1720);
$l40 = $t80;
$t81 = (((int)(($l40 === 0))) === 0);
if ($t81) { break 1; }
$l40 = 1;
break 2;
} while (false);
$l40 = __add64($l40, -1);
__storeI64($l11 + 1720, $l40);
$t82 = __loadI32($l11 + 1712);
$t83 = __loadI6432U((($t82 + (((($l40 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l40 = $t83 << (32 & 63);
} while (false);
$l40 = ((($l40 & 1) === 0)) ? ($l40 | 1) : 0;
__storeI32($l11 + 1984, ((($l40 & 1) === 0)) ? 4294967295 : (((__shru64($l40, 32)) & 0xFFFFFFFF)));
continue 14;
} while (false);
do {
do {
$t84 = __loadI64($l0 + 1624);
$l40 = $l12;
$t85 = !__ltu64($l40, $t84);
if ($t85) { break 1; }
$t86 = __loadI32($l0 + 1616);
$l8 = __mul32($l12, 28);
$t87 = __loadI32((((($t86 + $l8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
__storeI32($l11 + 1984, $t87);
$t88 = __loadI32($l11 + 2004);
$t89 = ($l12 === $t88);
if ($t89) { continue 15; }
$t90 = __loadI32($l0 + 1616);
$t91 = __loadI328U((((($t90 + $l8) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$l13 = $t91;
$t92 = ($l13 === 3);
if ($t92) { continue 15; }
$t93 = __loadI328U($l11 + 2016);
$t94 = ($t93 !== 1);
if ($t94) { break 2; }
$t95 = ($l13 !== 1);
if ($t95) { continue 15; }
$t96 = __loadI328U($l11 + 2018);
$l45 = $t96;
$t97 = F486::run($l16, $l12, 1228680);
$t98 = (($t97 & 1) === 0);
if ($t98) { continue 15; }
$t99 = $l45 & 1;
if ($t99) { continue 15; }
__storeI328($l11 + 2018, 1);
break 14;
} while (false);
__storeI32($l11 + 1984, 4294967295);
$t100 = __loadI32($l11 + 2004);
$t101 = ($l12 === $t100);
if ($t101) { continue 14; }
F48::run(70438701, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t102 = ($l13 !== 2);
if ($t102) { break 12; }
F474::run(($l11 + 240) & 0xFFFFFFFF, $l16, $l12);
$t103 = __loadI64($l11 + 256);
$l41 = $t103;
__storeI64($l11 + 2536, $l41);
$t104 = __loadI64($l11 + 248);
__storeI64($l11 + 2528, $t104);
$t105 = __loadI64($l11 + 240);
__storeI64($l11 + 2520, $t105);
do {
$t106 = __loadI64($l11 + 1624);
$t107 = ($t106 !== 0);
if ($t107) { break 1; }
$t108 = F1177::run(($l11 + 2520) & 0xFFFFFFFF);
$t109 = (($t108 & 1) === 0);
if ($t109) { break 1; }
$t110 = __loadI328U($l11 + 1525);
$t111 = (($t110 & 1) === 0);
if ($t111) { break 1; }
$t112 = ($l41 < 1);
if ($t112) { continue 14; }
F64::run(($l11 + 2520) & 0xFFFFFFFF);
continue 14;
} while (false);
$t113 = __loadI64($l5 + 16);
$l41 = $t113;
__storeI64($l11 + 2120, $l41);
$t114 = __loadI64($l5 + 8);
__storeI64($l11 + 2112, $t114);
$t115 = __loadI64($l5);
__storeI64($l11 + 2104, $t115);
do {
do {
$t116 = ($l41 > 0);
if ($t116) { break 1; }
$t117 = ($l41 !== -5764607523034234880);
if ($t117) { break 2; }
} while (false);
F73::run(($l11 + 2104) & 0xFFFFFFFF);
$t118 = __loadI64($l11 + 2120);
$l41 = $t118;
} while (false);
$l13 = 0;
do {
$t119 = __loadI64($l0 + 1424);
$t120 = !__ltu64($l40, $t119);
if ($t120) { break 1; }
$t121 = __loadI32($l0 + 1416);
$t122 = __loadI32((($t121 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t122;
} while (false);
$t123 = __loadI64($l0 + 264);
$l42 = $t123;
$l12 = (($l13 === 4294967295)) ? $l43 : ((!__ltu64($l13, $l42)) ? $l43 : $l13);
$t124 = !__ltu64($l12, $l42);
if ($t124) { break 4; }
$t125 = __loadI32($l0 + 256);
$l13 = ($t125 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
F1114::run(($l11 + 2488) & 0xFFFFFFFF, $l1, $l13);
$t126 = __loadI64($l0 + 1624);
$t127 = !__ltu64($l40, $t126);
if ($t127) { break 5; }
$t128 = __loadI32($l0 + 1616);
$t129 = __loadI32((((($t128 + $l8) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1115::run($l2, $l1, ($l11 + 2520) & 0xFFFFFFFF, $l13, $l12, $t129, ($l11 + 2104) & 0xFFFFFFFF, 0, 1, ($l11 + 2488) & 0xFFFFFFFF, $l22);
do {
$t130 = ($l41 < 1);
if ($t130) { break 1; }
F64::run(($l11 + 2104) & 0xFFFFFFFF);
} while (false);
$t131 = __loadI64($l11 + 2536);
$t132 = ($t131 < 1);
if ($t132) { continue 13; }
F64::run(($l11 + 2520) & 0xFFFFFFFF);
continue 13;
} while (false);
$t133 = __loadI32($l0 + 256);
$l12 = ($t133 + (__mul32((($l40 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t134 = __loadF64($l11 + 1440);
$t135 = F255::run(($l12 + 1592) & 0xFFFFFFFF, $t134);
$l7 = $t135;
do {
do {
do {
do {
$t136 = __loadI328U($l12 + 3035);
$l8 = $t136;
$t137 = ($l8 > 8);
if ($t137) { break 1; }
$t138 = ((1 << ($l8 & 31)) & 0xFFFFFFFF) & 336;
if ($t138) { break 2; }
} while (false);
$l13 = 0;
$t139 = (((int)(((\abs($l7)) < (0.001)))) === 0);
if ($t139) { break 3; }
$t140 = ($l8 === 1);
if ($t140) { break 2; }
break 3;
} while (false);
$l13 = 0;
$t141 = (((int)(((\abs($l7)) < (0.001)))) === 0);
if ($t141) { break 2; }
} while (false);
$l13 = 1;
} while (false);
$t142 = __loadI328U($l12 + 3086);
$t143 = ($t142 !== 1);
if ($t143) { break 1; }
$t144 = ($l8 === 20);
if ($t144) { break 1; }
$t145 = __loadI328U($l12 + 3088);
$l44 = $t145;
$t146 = ((((int)(($l44 !== 0))) | $l13) === 0);
if ($t146) { break 1; }
$t147 = F1132::run($l8);
$t148 = $t147 & 1;
if ($t148) { break 1; }
$t149 = __loadI328U($l12 + 3087);
$t150 = $t149;
if ($t150) { break 1; }
$t151 = __loadI328U($l12 + 3036);
$t152 = (($t151 & 6) === 2);
if ($t152) { break 1; }
F1099::run($l0, $l1, ($l11 + 1328) & 0xFFFFFFFF, $l43);
$t153 = __loadI32($l11 + 1640);
$t154 = __loadI64($l11 + 1648);
$l40 = $t154;
$t155 = F911::run((($l40 === 0)) ? 1298624 : $t153, $l40, $l44, -1.0E+18);
$l7 = $t155;
$t156 = __loadF64($l11 + 1792);
$t157 = __loadF64($l11 + 1800);
$t158 = __loadI328U($l11 + 2009);
$l12 = $t158;
$l3 = ($l12) ? ($t156 + $t157) : (0.0);
$t159 = __loadF64($l11 + 1904);
$l4 = $l3 + $t159;
do {
$t160 = (((int)(($l7 > (-1.0E+18)))) === 0);
if ($t160) { break 1; }
$t161 = ($l12 === 0);
if ($t161) { break 1; }
$t162 = __loadF64($l11 + 1464);
$t163 = (((int)(($l7 >= (($l3 + $t162) + (-0.01))))) === 0);
if ($t163) { break 1; }
$l13 = 1;
} while (false);
do {
$t164 = ($l7 > ($l4 + (0.0001)));
if ($t164) { break 1; }
$t165 = (($l13 & $l12) === 0);
if ($t165) { break 2; }
} while (false);
__storeI64($l34, 0);
__storeI64($l34 + 8, 0);
__storeI328($l11 + 2009, 0);
$t166 = F152::run($l7, $l4);
__storeF64($l11 + 1904, $t166);
} while (false);
$t167 = __loadI32($l11 + 1968);
$t168 = __loadF64($l11 + 1456);
$t169 = __loadF64($l11 + 1488);
$t170 = __loadF64($l11 + 1480);
$t171 = __loadI328U($l11 + 1523);
$t172 = __loadI328U($l11 + 2014);
F1123::run($l0, $l1, $t167, 0, $l5, $t168, $t169, $t170, $l33, $l2, $l9, $l6, $l31, $l34, $l35, $l32, $t171 | $t172);
} while (false);
do {
do {
$t173 = __loadI32($l11 + 1616);
$t174 = __loadI64($l11 + 1624);
$l40 = $t174;
$t175 = F1100::run((($l40 === 0)) ? 1298624 : $t173, $l40);
$t176 = (($t175 & 1) === 0);
if ($t176) { break 1; }
F1099::run($l0, $l1, ($l11 + 1328) & 0xFFFFFFFF, $l43);
break 2;
} while (false);
F1101::run($l2);
$t177 = __loadI328U($l11 + 2009);
$t178 = ($t177 !== 1);
if ($t178) { break 1; }
do {
do {
$t179 = __loadI328U($l11 + 1524);
$t180 = $t179;
if ($t180) { break 1; }
$t181 = __loadI328U($l11 + 2014);
$t182 = (($t181 & 1) === 0);
if ($t182) { break 2; }
} while (false);
$t183 = __loadF64($l11 + 1792);
$t184 = __loadF64($l11 + 1800);
$t185 = __loadF64($l11 + 1904);
__storeF64($l11 + 1904, ($t183 + $t184) + $t185);
break 2;
} while (false);
$t186 = __loadI328U($l11 + 1526);
$t187 = $t186;
if ($t187) { break 1; }
$t188 = __loadI328U($l11 + 1520);
$t189 = $t188 & 1;
if ($t189) { break 1; }
$t190 = __loadF64($l11 + 1904);
$t191 = __loadF64($l11 + 1464);
$t192 = F152::run(0.0, $t190 - $t191);
$l7 = $t192;
$t193 = __loadI64($l0 + 264);
$t194 = !__ltu64($l39, $t193);
if ($t194) { break 4; }
do {
do {
$t195 = __loadI328U($l11 + 1424);
$t196 = ($t195 !== 1);
if ($t196) { break 1; }
$t197 = __loadF64($l11 + 1432);
$t198 = __loadF64($l11 + 1472);
$t199 = F152::run(0.0, $t197 - $t198);
$l4 = $t199;
break 2;
} while (false);
$t200 = __loadI32($l0 + 256);
$l12 = ($t200 + (__mul32($l43, 3128))) & 0xFFFFFFFF;
$t201 = __loadI328U((($l12 + 3035) & 0xFFFFFFFF));
$t202 = __loadF64($l11 + 1440);
$t203 = __loadF64($l11 + 1848);
$t204 = F902::run((int)(($t201 === 14)), $l12, $l7, $t202, $t203, ($l11 + 1328) & 0xFFFFFFFF, $l30);
$l4 = $t204;
} while (false);
$t205 = (((int)(((\abs(($l4 - $l7))) <= (0.001)))) === 0);
if ($t205) { break 1; }
$t206 = __loadF64($l11 + 1776);
$t207 = __loadF64($l11 + 1784);
$t208 = __loadF64($l11 + 1792);
$t209 = __loadF64($l11 + 1800);
F1141::run(($l11 + 8) & 0xFFFFFFFF, $t206, $t207, $t208, $t209);
$t210 = __loadF64($l11 + 16);
__storeF64($l11 + 1784, $t210);
$t211 = __loadF64($l11 + 8);
__storeF64($l11 + 1776, $t211);
} while (false);
$t212 = __loadF64($l11 + 1760);
$t213 = __loadF64($l11 + 1768);
__storeF64($l11 + 1536, $t212 + $t213);
$t214 = __loadF64($l11 + 1776);
$t215 = __loadF64($l11 + 1784);
__storeF64($l11 + 1552, $t214 + $t215);
do {
do {
do {
do {
do {
$t216 = __loadI328U($l11 + 1522);
$t217 = ($t216 !== 1);
if ($t217) { break 1; }
$t218 = __loadI64($l11 + 1648);
$l40 = $t218;
$t219 = __loadI64($l11 + 1856);
$l39 = $t219;
$t220 = !__ltu64($l39, $l40);
if ($t220) { break 2; }
$l40 = __sub64($l40, $l39);
$t221 = __loadI32($l11 + 1640);
$l12 = ((($t221 + (__mul32((($l39 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t222 = __loadF64($l11 + 1904);
$l7 = $t222;
break 3;
} while (false);
$t223 = __loadI32($l11 + 1616);
$t224 = __loadI64($l11 + 1624);
$t225 = __loadI64($l11 + 1632);
F1107::run($t223, $t224, $t225);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
$t226 = __loadI64($l11 + 1704);
$t227 = ($t226 === 0);
if ($t227) { break 1; }
$t228 = __loadI6432U($l11 + 1688);
F85::run($t228);
} while (false);
__storeI64($l38 + 16, 0);
__storeI64($l38 + 8, 0);
__storeI64($l38, 0);
do {
$t229 = __loadI64($l11 + 1728);
$t230 = ($t229 === 0);
if ($t230) { break 1; }
$t231 = __loadI6432U($l11 + 1712);
F85::run($t231);
} while (false);
__storeI64($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
$t232 = __loadI64($l11 + 1752);
$t233 = (((int)(($t232 === 0))) === 0);
if ($t233) { break 3; }
break 4;
} while (false);
$t234 = __loadI32($l11 + 1616);
$t235 = __loadI64($l11 + 1624);
$t236 = __loadI64($l11 + 1632);
F1107::run($t234, $t235, $t236);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
$t237 = __loadI64($l11 + 1704);
$t238 = ($t237 === 0);
if ($t238) { break 1; }
$t239 = __loadI6432U($l11 + 1688);
F85::run($t239);
} while (false);
__storeI64($l38 + 16, 0);
__storeI64($l38 + 8, 0);
__storeI64($l38, 0);
do {
$t240 = __loadI64($l11 + 1728);
$t241 = ($t240 === 0);
if ($t241) { break 1; }
$t242 = __loadI6432U($l11 + 1712);
F85::run($t242);
} while (false);
__storeI64($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
$t243 = __loadI64($l11 + 1752);
$t244 = (((int)(($t243 === 0))) === 0);
if ($t244) { break 2; }
break 3;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t245 = ($l40 === 0);
if ($t245) { break 2; }
$t246 = __loadF64((($l12 + 4294967280) & 0xFFFFFFFF));
$t247 = __loadF64($l12);
$t248 = F152::run($l7, $t246 + $t247);
$l7 = $t248;
__storeF64($l11 + 1904, $l7);
$l40 = __add64($l40, -1);
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t249 = __loadI32($l11 + 1616);
$t250 = __loadI64($l11 + 1624);
$t251 = __loadI64($l11 + 1632);
F1107::run($t249, $t250, $t251);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
$t252 = __loadI64($l11 + 1704);
$t253 = ($t252 === 0);
if ($t253) { break 1; }
$t254 = __loadI6432U($l11 + 1688);
F85::run($t254);
} while (false);
__storeI64($l38 + 16, 0);
__storeI64($l38 + 8, 0);
__storeI64($l38, 0);
do {
$t255 = __loadI64($l11 + 1728);
$t256 = ($t255 === 0);
if ($t256) { break 1; }
$t257 = __loadI6432U($l11 + 1712);
F85::run($t257);
} while (false);
__storeI64($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
$t258 = __loadI64($l11 + 1752);
$t259 = ($t258 === 0);
if ($t259) { break 2; }
} while (false);
$t260 = __loadI6432U($l11 + 1736);
F85::run($t260);
} while (false);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
do {
$t261 = __loadI328U($l11 + 1522);
$t262 = $t261;
if ($t262) { break 1; }
$t263 = __loadI64($l11 + 2040);
$l41 = $t263;
$t264 = ($l41 === 0);
if ($t264) { break 5; }
$t265 = __loadI64($l11 + 1856);
$l40 = $t265;
$t266 = __loadI64($l11 + 1648);
$l39 = $t266;
$l39 = (__ltu64($l39, $l40)) ? $l40 : $l39;
$l12 = __mul32((($l40 & 0xFFFFFFFF)), 40);
$t267 = __loadI32($l11 + 2032);
$l8 = ((($t267 + (__mul32((($l41 & 0xFFFFFFFF)), 704))) & 0xFFFFFFFF) + 4294966952) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t268 = ($l39 === $l40);
if ($t268) { break 7; }
$t269 = __loadI64($l11 + 1648);
$t270 = !__ltu64($l40, $t269);
if ($t270) { break 8; }
$t271 = __loadI32($l11 + 1640);
F913::run($l8, ($t271 + $l12) & 0xFFFFFFFF);
$l12 = ($l12 + 40) & 0xFFFFFFFF;
$l40 = __add64($l40, 1);
continue 1;
}
} while (false);
$t272 = __loadI64($l11 + 1656);
$t273 = ($t272 === 0);
if ($t273) { break 8; }
break 7;
} while (false);
F48::run(70438701, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 265);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(812440962, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t274 = __loadI64($l11 + 1656);
$t275 = (((int)(($t274 === 0))) === 0);
if ($t275) { break 3; }
break 4;
} while (false);
$t276 = __loadI64($l11 + 1656);
$t277 = (((int)(($t276 === 0))) === 0);
if ($t277) { break 2; }
break 3;
} while (false);
F48::run(812440962, 429);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t278 = __loadI6432U($l11 + 1640);
F85::run($t278);
} while (false);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
$t279 = __loadI64($l11 + 1672);
$l41 = $t279;
$t280 = __loadI32($l11 + 1664);
$l8 = $t280;
__storeI64($l25 + 8, 0);
$t281 = __loadI64($l11 + 1680);
$l39 = $t281;
__storeI64($l25 + 16, 0);
__storeI64($l25, 0);
$l40 = $l41;
$l12 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t282 = ($l40 === 0);
if ($t282) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 1072) & 0xFFFFFFFF, $l12, 104);
do {
$t283 = ($l39 !== 0);
if ($t283) { break 1; }
F332::run(($l11 + 1072) & 0xFFFFFFFF);
} while (false);
F114::run($l9, ($l11 + 1072) & 0xFFFFFFFF);
$l40 = __add64($l40, -1);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t284 = __loadI64(0 + 1298392);
$l40 = $t284;
$l42 = $l40 & 4294967295;
__storeI64(0 + 1298392, ((($l42 === 4294967295)) ? 4294967295 : (__add64($l42, 1))) | ($l40 & -4294967296));
F154::run($l8, ($l8) ? ((($l39 === 0)) ? $l41 : 0) : $l41, $l39);
__storeI6432(0 + 1298392, $l40);
do {
do {
do {
$t285 = __loadI32($l0 + 3608);
$l8 = $t285;
$t286 = __loadI64($l11 + 2040);
$l40 = $t286;
$l12 = ($l8 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t287 = ($l12 < $l8);
if ($t287) { break 1; }
__storeI32($l0 + 3608, $l12);
do {
do {
do {
do {
do {
do {
$t288 = ($l40 === 0);
if ($t288) { break 1; }
$l40 = __add64($l40, -1);
do {
$t289 = __loadI328U($l11 + 2027);
$t290 = ($t289 !== 1);
if ($t290) { break 1; }
$t291 = __loadI32($l11 + 1996);
$t292 = ($t291 === 4294967295);
if ($t292) { break 1; }
$t293 = __loadI32($l11 + 2032);
__storeI328((((($t293 + (__mul32((($l40 & 0xFFFFFFFF)), 704))) & 0xFFFFFFFF) + 699) & 0xFFFFFFFF), 1);
} while (false);
do {
$t294 = __loadI328U($l11 + 2026);
$t295 = ($t294 !== 1);
if ($t295) { break 1; }
$t296 = __loadI32($l11 + 2000);
$t297 = ($t296 !== 4294967295);
if ($t297) { break 3; }
} while (false);
$l12 = ($l40 & 0xFFFFFFFF);
$t298 = __loadI32($l11 + 2032);
$l13 = $t298;
break 3;
} while (false);
$t299 = __loadI64($l9);
$l40 = $t299;
__storeI64($l9, 0);
$t300 = __loadI64($l9 + 8);
$l39 = $t300;
__storeI64($l9 + 8, 0);
$t301 = __loadI64($l9 + 16);
$l41 = $t301;
__storeI64($l9 + 16, 0);
__storeI64($l11 + 264, $l40);
__storeI64($l11 + 272, $l39);
__storeI64($l11 + 280, $l41);
$t302 = __loadI32($l11 + 1968);
$t303 = __loadF64($l11 + 1848);
$t304 = __loadF64($l11 + 1904);
$t305 = __loadI64($l11 + 1864);
$t306 = __loadI64($l11 + 1872);
F2083::run($l0, $l1, $t302, ($l11 + 1328) & 0xFFFFFFFF, $l28, $t303, $t304, $t305, $t306, $l5, ($l11 + 264) & 0xFFFFFFFF, $l10);
do {
$t307 = __loadI64($l11 + 1584);
$t308 = ($t307 < 1);
if ($t308) { break 1; }
F64::run($l5);
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
$t309 = __loadF64($l11 + 1936);
$t310 = __loadF64($l11 + 1928);
$t311 = (((int)(($t309 > $t310))) === 0);
if ($t311) { break 5; }
$t312 = __loadI64($l10 + 8);
$l40 = $t312;
$t313 = ($l40 === 0);
if ($t313) { break 5; }
$l13 = ($l40 & 0xFFFFFFFF);
$t314 = __loadI32($l10);
$l12 = $t314;
do {
$t315 = __loadI64($l10 + 16);
$t316 = ($t315 !== 0);
if ($t316) { break 1; }
__storeI64($l11 + 2664, 0);
__storeI64($l11 + 2656, $l40);
__storeI32($l11 + 2652, 0);
__storeI32($l11 + 2648, $l12);
F477::run(($l11 + 2648) & 0xFFFFFFFF, $l40, $l40, 1624881925);
$t317 = __loadI32($l11 + 2648);
$l12 = $t317;
$t318 = __loadI64($l11 + 2656);
$l40 = $t318;
$t319 = __loadI64($l11 + 2664);
__storeI64($l10 + 16, $t319);
__storeI64($l10 + 8, $l40);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l12);
} while (false);
$t320 = F147::run(((($l12 + (__mul32($l13, 104))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, $l17);
$l40 = $t320;
$t321 = __loadI64($l0 + 3088);
$l39 = $t321;
$t322 = !__ltu64($l40, $l39);
if ($t322) { break 8; }
$t323 = __loadI32($l0 + 3080);
$l13 = $t323;
$t324 = __loadF64($l11 + 1920);
$l7 = $t324;
$t325 = __loadI64($l0 + 3096);
$t326 = ($t325 !== 0);
if ($t326) { break 4; }
__storeI64($l11 + 2664, 0);
__storeI64($l11 + 2656, $l39);
__storeI32($l11 + 2652, 0);
__storeI32($l11 + 2648, $l13);
F148::run(($l11 + 2648) & 0xFFFFFFFF, $l39, $l39, 1624881925);
break 3;
} while (false);
$t327 = __loadI32($l11 + 2032);
$l13 = $t327;
$l12 = ($l40 & 0xFFFFFFFF);
__storeI328((((($l13 + (__mul32($l12, 704))) & 0xFFFFFFFF) + 698) & 0xFFFFFFFF), 1);
} while (false);
$t328 = __loadI64($l31);
$l40 = $t328;
$l12 = ($l13 + (__mul32($l12, 704))) & 0xFFFFFFFF;
$t329 = __loadI64($l31 + 8);
__storeI64((($l12 + 488) & 0xFFFFFFFF), $t329);
__storeI64((($l12 + 480) & 0xFFFFFFFF), $l40);
$t330 = __loadI64($l29);
$l40 = $t330;
$t331 = __loadI64($l29 + 8);
__storeI64((($l12 + 504) & 0xFFFFFFFF), $t331);
__storeI64((($l12 + 496) & 0xFFFFFFFF), $l40);
__storeI328((($l12 + 682) & 0xFFFFFFFF), 1);
$t332 = __loadI328U($l11 + 2011);
$l13 = $t332;
__storeI328((($l12 + 684) & 0xFFFFFFFF), 1);
__storeI328((($l12 + 685) & 0xFFFFFFFF), $l13 ^ 1);
$t333 = __loadI64($l9);
$l40 = $t333;
__storeI64($l9, 0);
$t334 = __loadI64($l9 + 8);
$l39 = $t334;
__storeI64($l9 + 8, 0);
$t335 = __loadI64($l9 + 16);
$l41 = $t335;
__storeI64($l9 + 16, 0);
$t336 = __loadI64($l11 + 1872);
$l42 = $t336;
$t337 = __loadI64($l11 + 1864);
$l46 = $t337;
$t338 = __loadF64($l11 + 1904);
$l7 = $t338;
$t339 = __loadF64($l11 + 1848);
$l4 = $t339;
$t340 = __loadI32($l11 + 1968);
$l13 = $t340;
__storeI64($l11 + 304, $l41);
__storeI64($l11 + 296, $l39);
__storeI64($l11 + 288, $l40);
$l43 = ($l12 + 264) & 0xFFFFFFFF;
F2083::run($l0, $l1, $l13, ($l11 + 1328) & 0xFFFFFFFF, $l28, $l4, $l7, $l46, $l42, $l5, ($l11 + 288) & 0xFFFFFFFF, $l43);
do {
$t341 = __loadI64($l11 + 1584);
$t342 = ($t341 < 1);
if ($t342) { break 1; }
F64::run($l5);
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
$t343 = __loadF64($l11 + 1936);
$t344 = __loadF64($l11 + 1928);
$t345 = (((int)(($t343 > $t344))) === 0);
if ($t345) { break 3; }
$l45 = ($l12 + 272) & 0xFFFFFFFF;
$t346 = __loadI64($l45);
$l40 = $t346;
$t347 = ($l40 === 0);
if ($t347) { break 3; }
$t348 = __loadI32($l43);
$l13 = $t348;
$l44 = ($l40 & 0xFFFFFFFF);
do {
$l47 = ($l12 + 280) & 0xFFFFFFFF;
$t349 = __loadI64($l47);
$t350 = ($t349 !== 0);
if ($t350) { break 1; }
__storeI64($l11 + 2664, 0);
__storeI64($l11 + 2656, $l40);
__storeI32($l11 + 2652, 0);
__storeI32($l11 + 2648, $l13);
F477::run(($l11 + 2648) & 0xFFFFFFFF, $l40, $l40, 1624881925);
$t351 = __loadI32($l11 + 2648);
$l13 = $t351;
$t352 = __loadI64($l11 + 2656);
$l40 = $t352;
$t353 = __loadI64($l11 + 2664);
__storeI64($l47, $t353);
__storeI64($l45, $l40);
__storeI32((($l12 + 268) & 0xFFFFFFFF), 0);
__storeI32($l43, $l13);
} while (false);
$t354 = F147::run(((($l13 + (__mul32($l44, 104))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, $l17);
$l40 = $t354;
$t355 = __loadI64($l0 + 3088);
$l39 = $t355;
$t356 = !__ltu64($l40, $l39);
if ($t356) { break 5; }
$t357 = __loadI32($l0 + 3080);
$l13 = $t357;
$t358 = __loadF64($l11 + 1920);
$l7 = $t358;
$t359 = __loadI64($l0 + 3096);
$t360 = ($t359 !== 0);
if ($t360) { break 2; }
__storeI64($l11 + 2664, 0);
__storeI64($l11 + 2656, $l39);
__storeI32($l11 + 2652, 0);
__storeI32($l11 + 2648, $l13);
F148::run(($l11 + 2648) & 0xFFFFFFFF, $l39, $l39, 1624881925);
} while (false);
$t361 = __loadI32($l11 + 2648);
$l13 = $t361;
$t362 = __loadI64($l11 + 2656);
$l39 = $t362;
$t363 = __loadI64($l11 + 2664);
__storeI64($l0 + 3096, $t363);
__storeI64($l0 + 3088, $l39);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l13);
} while (false);
$l12 = __mul32((($l40 & 0xFFFFFFFF)), 696);
__storeF64((((($l13 + $l12) & 0xFFFFFFFF) + 608) & 0xFFFFFFFF), $l7);
$t364 = __loadI32($l17);
$t365 = __loadF64($l11 + 1928);
__storeF64((((($t364 + $l12) & 0xFFFFFFFF) + 616) & 0xFFFFFFFF), $t365);
$t366 = __loadI32($l17);
$t367 = __loadF64($l11 + 1936);
__storeF64((((($t366 + $l12) & 0xFFFFFFFF) + 624) & 0xFFFFFFFF), $t367);
} while (false);
__storeI32($l0 + 3608, $l8);
do {
$t368 = __loadI328U($l11 + 2025);
$t369 = ($t368 !== 1);
if ($t369) { break 1; }
$t370 = __loadI32($l11 + 1992);
__storeI32($l0 + 3604, $t370);
} while (false);
$t371 = __loadI32($l11 + 1972);
F1191::run($l0, $t371);
$t372 = __loadI328U($l11 + 2022);
F1192::run($l0, $t372);
continue 6;
} while (false);
F45::run(812440962, 453);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(812440962, 591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(812440962, 664);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F816::run(($l11 + 216) & 0xFFFFFFFF, $l16, $l12);
$t373 = __loadI64($l11 + 232);
$l41 = $t373;
__storeI64($l11 + 2480, $l41);
$t374 = __loadI64($l11 + 224);
$l42 = $t374;
__storeI64($l11 + 2472, $l42);
$t375 = __loadI32($l11 + 220);
__storeI32($l11 + 2468, $t375);
$t376 = __loadI32($l11 + 216);
$l45 = $t376;
__storeI32($l11 + 2464, $l45);
do {
do {
$t377 = ($l13 !== 1);
if ($t377) { break 1; }
$t378 = F1183::run(($l11 + 2464) & 0xFFFFFFFF);
$t379 = (($t378 & 1) === 0);
if ($t379) { break 2; }
} while (false);
$t380 = ($l41 < 1);
if ($t380) { continue 2; }
F64::run(($l11 + 2464) & 0xFFFFFFFF);
continue 2;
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
$t381 = __loadI328U($l11 + 1520);
$t382 = $t381;
if ($t382) { break 1; }
$l13 = 0;
do {
$t383 = __loadI64($l0 + 1424);
$l46 = $t383;
$t384 = __loadI32($l11 + 1968);
$l47 = $t384;
$l48 = $l47;
$t385 = !__ltu64($l48, $l46);
if ($t385) { break 1; }
$t386 = __loadI32($l0 + 1416);
$t387 = __loadI32((($t386 + (($l47 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t387;
} while (false);
$t388 = __loadI64($l0 + 264);
$l49 = $t388;
$t389 = !__ltu64($l13, $l49);
if ($t389) { break 7; }
$t390 = __loadI32($l0 + 256);
$l50 = $t390;
$l13 = ($l50 + (__mul32($l13, 3128))) & 0xFFFFFFFF;
$t391 = __loadF64($l13 + 2928);
$t392 = ($t391 > (0.001));
if ($t392) { break 1; }
$t393 = __loadI328U($l13 + 3035);
$t394 = ($t393 === 14);
if ($t394) { break 1; }
$t395 = __loadI64($l0 + 1624);
$l51 = $t395;
$t396 = !__ltu64($l48, $l51);
if ($t396) { break 6; }
do {
$t397 = __loadI32($l0 + 1616);
$l52 = $t397;
$t398 = __loadI32((($l52 + (__mul32($l47, 28))) & 0xFFFFFFFF));
$l53 = $t398;
$t399 = ($l53 === 4294967295);
if ($t399) { break 1; }
$l47 = 0;
do {
$t400 = !__ltu64($l53, $l46);
if ($t400) { break 1; }
$t401 = __loadI32($l0 + 1416);
$t402 = __loadI32((($t401 + (($l53 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t402;
} while (false);
$t403 = !__ltu64($l47, $l49);
if ($t403) { break 6; }
do {
$t404 = __loadI328U((((($l50 + (__mul32($l47, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t405 = ($t404 + 4294967292) & 0xFFFFFFFF;
if ($t405 === 0) { break 3; } elseif ($t405 === 1) { break 3; } elseif ($t405 === 2) { break 3; } elseif ($t405 === 3) { break 3; } elseif ($t405 === 4) { break 2; } elseif ($t405 === 5) { break 2; } elseif ($t405 === 6) { break 2; } elseif ($t405 === 7) { break 2; } elseif ($t405 === 8) { break 2; } elseif ($t405 === 9) { break 2; } elseif ($t405 === 10) { break 1; } else { break 2; }
} while (false);
$t406 = __loadI328U((($l13 + 1488) & 0xFFFFFFFF));
$l47 = $t406;
$t407 = ($l47 === 2);
if ($t407) { break 2; }
$t408 = ($l47 !== 3);
if ($t408) { break 1; }
$t409 = __loadF64((($l13 + 1480) & 0xFFFFFFFF));
$t410 = ($t409 != (0.0));
if ($t410) { break 2; }
} while (false);
$l13 = 0;
do {
$t411 = !__ltu64($l40, $l46);
if ($t411) { break 1; }
$t412 = __loadI32($l0 + 1416);
$t413 = __loadI32((($t412 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t413;
} while (false);
$t414 = !__ltu64($l13, $l49);
if ($t414) { break 4; }
$l47 = ($l50 + (__mul32($l13, 3128))) & 0xFFFFFFFF;
$t415 = __loadI328U($l47 + 3036);
$t416 = (($t415 & 6) === 2);
if ($t416) { break 1; }
do {
$t417 = __loadI328U((($l47 + 1488) & 0xFFFFFFFF));
$l50 = $t417;
$t418 = ($l50 === 2);
if ($t418) { break 1; }
do {
$t419 = ($l50 !== 3);
if ($t419) { break 1; }
$t420 = __loadF64((($l47 + 1480) & 0xFFFFFFFF));
$t421 = ($t420 != (0.0));
if ($t421) { break 2; }
} while (false);
$t422 = __loadI328U((($l47 + 1560) & 0xFFFFFFFF));
$l50 = $t422;
$t423 = ($l50 === 2);
if ($t423) { break 1; }
do {
$t424 = ($l50 !== 3);
if ($t424) { break 1; }
$t425 = __loadF64((($l47 + 1552) & 0xFFFFFFFF));
$t426 = ($t425 != (0.0));
if ($t426) { break 2; }
} while (false);
$t427 = __loadI328U((($l47 + 1584) & 0xFFFFFFFF));
$l50 = $t427;
$t428 = ($l50 === 2);
if ($t428) { break 1; }
$t429 = ($l50 !== 3);
if ($t429) { break 2; }
$t430 = __loadF64((($l47 + 1576) & 0xFFFFFFFF));
$t431 = ($t430 == (0.0));
if ($t431) { break 2; }
} while (false);
$t432 = !__ltu64($l40, $l51);
if ($t432) { break 3; }
$t433 = __loadI328U((((($l52 + $l8) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l47 = $t433;
F816::run(($l11 + 192) & 0xFFFFFFFF, $l16, $l12);
$t434 = __loadI64($l11 + 208);
$l46 = $t434;
__storeI64($l11 + 2560, $l46);
$t435 = __loadI64($l11 + 200);
__storeI64($l11 + 2552, $t435);
$t436 = __loadI64($l11 + 192);
__storeI64($l11 + 2544, $t436);
$t437 = F1095::run(($l11 + 2544) & 0xFFFFFFFF, $l47);
$l47 = $t437;
do {
$t438 = ($l46 < 1);
if ($t438) { break 1; }
F64::run(($l11 + 2544) & 0xFFFFFFFF);
} while (false);
$t439 = $l47 & 1;
if ($t439) { break 1; }
do {
$t440 = __loadI32($l0 + 3572);
$t441 = ($t440 === 0);
if ($t441) { break 1; }
$t442 = F74::run($l15, 8, 339561363);
$l47 = $t442;
__storeI32($l47 + 4, $l13);
__storeI32($l47, $l12);
} while (false);
$t443 = F1489::run($l0, $l13, 0);
$l47 = $t443;
$t444 = __loadI64($l0 + 1424);
$l46 = $t444;
$t445 = !__ltu64($l40, $l46);
if ($t445) { break 2; }
$t446 = __loadI32($l0 + 1416);
$l13 = $t446;
do {
$t447 = __loadI64($l0 + 1432);
$t448 = ($t447 !== 0);
if ($t448) { break 1; }
__storeI64($l11 + 2664, 0);
__storeI64($l11 + 2656, $l46);
__storeI32($l11 + 2652, 0);
__storeI32($l11 + 2648, $l13);
F530::run(($l11 + 2648) & 0xFFFFFFFF, $l46, $l46, 339561363);
$t449 = __loadI32($l11 + 2648);
$l13 = $t449;
$t450 = __loadI64($l11 + 2656);
$l46 = $t450;
$t451 = __loadI64($l11 + 2664);
__storeI64($l0 + 1432, $t451);
__storeI64($l0 + 1424, $l46);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l13);
} while (false);
__storeI32((($l13 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l47);
} while (false);
F2084::run($l0, $l12, 1);
$l13 = 0;
do {
$t452 = __loadI64($l0 + 1424);
$t453 = !__ltu64($l40, $t452);
if ($t453) { break 1; }
$t454 = __loadI32($l0 + 1416);
$t455 = __loadI32((($t454 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t455;
} while (false);
do {
$t456 = __loadI64($l0 + 264);
$t457 = !__ltu64($l13, $t456);
if ($t457) { break 1; }
do {
do {
do {
$t458 = __loadI32($l0 + 256);
$l13 = ($t458 + (__mul32($l13, 3128))) & 0xFFFFFFFF;
$t459 = __loadI328U($l13 + 3035);
$l47 = $t459;
$t460 = ($l47 + 4294967277) & 0xFFFFFFFF;
if ($t460 === 0) { break 2; } elseif ($t460 === 1) { break 1; } else { break 3; }
} while (false);
$t461 = ($l41 < 1);
if ($t461) { continue 14; }
F64::run(($l11 + 2464) & 0xFFFFFFFF);
continue 14;
} while (false);
do {
$t462 = ($l41 < 1);
if ($t462) { break 1; }
F64::run(($l11 + 2464) & 0xFFFFFFFF);
} while (false);
F824::run(($l11 + 176) & 0xFFFFFFFF, $l0, $l12);
do {
$t463 = __loadI648U($l11 + 176);
$t464 = ($t463 === 0);
if ($t464) { break 1; }
$t465 = __loadF64($l11 + 1456);
$t466 = __loadF64($l11 + 1488);
$t467 = __loadF64($l11 + 1480);
$t468 = __loadI328U($l11 + 1523);
$t469 = __loadI328U($l11 + 2014);
F1123::run($l0, $l1, $l12, 1, $l5, $t465, $t466, $t467, $l33, $l2, $l9, $l6, $l31, $l34, $l35, $l32, $t468 | $t469);
} while (false);
do {
$t470 = __loadI64($l0 + 1624);
$t471 = !__ltu64($l40, $t470);
if ($t471) { break 1; }
$t472 = __loadI32($l0 + 1616);
$t473 = __loadI32((((($t472 + $l8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l8 = $t473;
$t474 = ($l8 === 4294967295);
if ($t474) { break 1; }
$t475 = __loadI32($l11 + 1984);
F133::run($l27, $t475);
F133::run($l26, $l12);
__storeI32($l11 + 1984, $l8);
continue 14;
} while (false);
F825::run(($l11 + 160) & 0xFFFFFFFF, $l0, $l12);
$t476 = __loadI648U($l11 + 160);
$t477 = ($t476 === 0);
if ($t477) { continue 13; }
$t478 = __loadF64($l11 + 1456);
$t479 = __loadF64($l11 + 1488);
$t480 = __loadF64($l11 + 1480);
$t481 = __loadI328U($l11 + 1523);
$t482 = __loadI328U($l11 + 2014);
F1123::run($l0, $l1, $l12, 0, $l5, $t478, $t479, $t480, $l33, $l2, $l9, $l6, $l31, $l34, $l35, $l32, $t481 | $t482);
continue 13;
} while (false);
$t483 = __loadI328U($l13 + 3088);
$l53 = $t483;
$t484 = __loadI328U($l13 + 3087);
$l52 = $t484;
$t485 = __loadI328U($l13 + 3036);
$l50 = $t485;
do {
do {
do {
do {
$t486 = __loadI32($l0 + 3612);
$t487 = ($t486 > 559);
if ($t487) { break 1; }
$t488 = __loadI328U($l11 + 2017);
$t489 = (($t488 & 1) === 0);
if ($t489) { break 1; }
$l13 = (int)(($l41 < -6917529027641081856));
$t490 = ((($l13) ? ((__shru64($l41, 56)) & 31) : $l42) !== 6);
if ($t490) { break 1; }
$t491 = F21::run(($l13) ? (($l11 + 2464) & 0xFFFFFFFF) : $l45, 1059315, 6);
$t492 = __loadI64($l11 + 1672);
$t493 = ((int)(($t491 !== 0))) | ((int)(($t492 !== 0)));
if ($t493) { break 1; }
$t494 = (($l50 & 6) === 2);
if ($t494) { break 1; }
do {
$t495 = ($l41 < 1);
if ($t495) { break 1; }
F64::run(($l11 + 2464) & 0xFFFFFFFF);
} while (false);
$t496 = __loadI32($l0 + 3608);
$l13 = $t496;
$l8 = ($l13 + $l44) & 0xFFFFFFFF;
$t497 = ($l8 < $l13);
if ($t497) { break 4; }
__storeI32($l0 + 3608, $l8);
$t498 = __loadI64($l0 + 264);
$t499 = !__ltu64($l39, $t498);
if ($t499) { break 3; }
$t500 = __loadI32($l0 + 256);
$t501 = __loadI328U((((($t500 + (__mul32($l43, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l47 = $t501;
$t502 = __loadF64($l11 + 1328);
$l54 = $t502;
$t503 = __loadF64($l11 + 1360);
$l7 = $t503;
$t504 = __loadF64($l11 + 1456);
$l55 = $t504;
$t505 = __loadF64($l11 + 1488);
$l3 = $t505;
$t506 = __loadF64($l11 + 1480);
F1329::run(($l11 + 2648) & 0xFFFFFFFF, $l0, $l1, $l12, $l3, $t506, $l5);
$l8 = 0;
do {
$t507 = __loadI64($l0 + 1424);
$t508 = !__ltu64($l40, $t507);
if ($t508) { break 1; }
$t509 = __loadI32($l0 + 1416);
$t510 = __loadI32((($t509 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t510;
} while (false);
$t511 = __loadI64($l0 + 264);
$t512 = !__ltu64($l8, $t511);
if ($t512) { break 2; }
$t513 = __loadI32($l0 + 256);
$l12 = ($t513 + (__mul32($l8, 3128))) & 0xFFFFFFFF;
$t514 = __loadI328U((($l12 + 1632) & 0xFFFFFFFF));
$l8 = $t514;
do {
do {
$t515 = __loadI328U((($l12 + 1680) & 0xFFFFFFFF));
$l45 = $t515;
$t516 = $l45;
if ($t516) { break 1; }
$l56 = 0.0;
$t517 = (($l8 & 255) === 0);
if ($t517) { break 2; }
break 16;
} while (false);
$t518 = F255::run(($l12 + 1664) & 0xFFFFFFFF, $l3);
$l56 = $t518;
$t519 = $l8 & 255;
if ($t519) { break 15; }
$t520 = __loadF64($l11 + 2672);
$l4 = $t520;
$t521 = __loadF64($l11 + 2664);
$l57 = $t521;
break 16;
} while (false);
$t522 = __loadF64($l11 + 2672);
$l4 = $t522;
$t523 = __loadF64($l11 + 2664);
$l57 = $t523;
$t524 = F152::run(0.0, ($l3 - $l57) * (0.5));
$l56 = $t524;
break 15;
} while (false);
do {
$t525 = __loadI32($l0 + 3608);
$l13 = $t525;
$l58 = ($l13 + $l44) & 0xFFFFFFFF;
$t526 = ($l58 < $l13);
if ($t526) { break 1; }
__storeI32($l0 + 3608, $l58);
$t527 = __loadI64($l5);
__storeI64($l11 + 2080, $t527);
$t528 = __loadI64($l5 + 8);
__storeI64($l11 + 2088, $t528);
$t529 = __loadI64($l5 + 16);
$l46 = $t529;
__storeI64($l11 + 2096, $l46);
do {
do {
$t530 = ($l46 > 0);
if ($t530) { break 1; }
$t531 = ($l46 !== -5764607523034234880);
if ($t531) { break 2; }
} while (false);
F73::run(($l11 + 2080) & 0xFFFFFFFF);
} while (false);
$t532 = __loadI64($l11 + 2096);
__storeI64($l11 + 2456, $t532);
$t533 = __loadI64($l11 + 2088);
__storeI64($l11 + 2448, $t533);
$t534 = __loadI64($l11 + 2080);
__storeI64($l11 + 2440, $t534);
$t535 = F2085::run($l0, $l1, ($l11 + 1328) & 0xFFFFFFFF, $l12, $l50, $l52, $l53, $l43, ($l11 + 2440) & 0xFFFFFFFF);
$l50 = $t535;
do {
$t536 = __loadI64($l11 + 2456);
$t537 = ($t536 < 1);
if ($t537) { break 1; }
F64::run(($l11 + 2440) & 0xFFFFFFFF);
} while (false);
do {
$t538 = (($l50 & 1) === 0);
if ($t538) { break 1; }
$t539 = ($l41 < 1);
if ($t539) { break 14; }
F64::run(($l11 + 2464) & 0xFFFFFFFF);
break 14;
} while (false);
$t540 = ((($l47 + 4294967286) & 0xFFFFFFFF) > 7);
if ($t540) { break 12; }
do {
$t541 = ($l41 < 1);
if ($t541) { break 1; }
F64::run(($l11 + 2464) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 3608, $l13);
F1099::run($l0, $l1, ($l11 + 1328) & 0xFFFFFFFF, $l43);
F75::run(($l11 + 120) & 0xFFFFFFFF, 0, 0, 0, 4, 140877403);
$t542 = __loadI64($l11 + 128);
$l40 = $t542;
$t543 = __loadI32($l11 + 120);
$l8 = $t543;
__storeI32($l8, $l12);
__storeI64($l11 + 2424, 1);
__storeI32($l11 + 2420, 0);
__storeI64($l11 + 2432, $l40);
__storeI32($l11 + 2416, $l8);
$t544 = __loadI32($l11 + 1984);
$l8 = $t544;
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
$t545 = ($l8 !== 4294967295);
if ($t545) { break 1; }
$t546 = __loadI64($l11 + 1720);
$l40 = $t546;
$t547 = ($l40 === 0);
if ($t547) { break 2; }
$l40 = __add64($l40, -1);
__storeI64($l11 + 1720, $l40);
$t548 = __loadI32($l11 + 1712);
$t549 = __loadI32((($t548 + (((($l40 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t549;
break 14;
} while (false);
$t550 = __loadI64($l0 + 1624);
$l40 = $l8;
$t551 = !__ltu64($l40, $t550);
if ($t551) { break 2; }
do {
do {
do {
$t552 = __loadI32($l0 + 1616);
$l45 = __mul32($l8, 28);
$l13 = ($t552 + $l45) & 0xFFFFFFFF;
$t553 = __loadI328U((($l13 + 26) & 0xFFFFFFFF));
$t554 = $t553;
if ($t554 === 0) { break 4; } elseif ($t554 === 1) { break 3; } elseif ($t554 === 2) { break 2; } elseif ($t554 === 3) { break 1; } else { break 4; }
} while (false);
$t555 = __loadI32((($l13 + 8) & 0xFFFFFFFF));
$l8 = $t555;
break 15;
} while (false);
F474::run(($l11 + 72) & 0xFFFFFFFF, $l16, $l8);
$t556 = __loadI64($l11 + 88);
$l41 = $t556;
__storeI64($l11 + 2160, $l41);
$t557 = __loadI64($l11 + 80);
__storeI64($l11 + 2152, $t557);
$t558 = __loadI64($l11 + 72);
__storeI64($l11 + 2144, $t558);
$t559 = F1177::run(($l11 + 2144) & 0xFFFFFFFF);
$l8 = $t559;
do {
$t560 = ($l41 < 1);
if ($t560) { break 1; }
F64::run(($l11 + 2144) & 0xFFFFFFFF);
} while (false);
$t561 = (($l8 & 1) === 0);
if ($t561) { break 2; }
$t562 = __loadI64($l0 + 1624);
$t563 = !__ltu64($l40, $t562);
if ($t563) { break 13; }
$t564 = __loadI32($l0 + 1616);
$t565 = __loadI32((((($t564 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t565;
break 14;
} while (false);
F816::run(($l11 + 96) & 0xFFFFFFFF, $l16, $l8);
$t566 = __loadI64($l11 + 112);
$l41 = $t566;
__storeI64($l11 + 2408, $l41);
$t567 = __loadI64($l11 + 104);
__storeI64($l11 + 2400, $t567);
$t568 = __loadI64($l11 + 96);
__storeI64($l11 + 2392, $t568);
$t569 = F1183::run(($l11 + 2392) & 0xFFFFFFFF);
$l13 = $t569;
do {
$t570 = ($l41 < 1);
if ($t570) { break 1; }
F64::run(($l11 + 2392) & 0xFFFFFFFF);
} while (false);
do {
$t571 = (($l13 & 1) === 0);
if ($t571) { break 1; }
$t572 = __loadI64($l0 + 1624);
$t573 = !__ltu64($l40, $t572);
if ($t573) { break 13; }
$t574 = __loadI32($l0 + 1616);
$t575 = __loadI32((((($t574 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t575;
break 14;
} while (false);
$l13 = 0;
do {
$t576 = __loadI64($l0 + 1424);
$t577 = !__ltu64($l40, $t576);
if ($t577) { break 1; }
$t578 = __loadI32($l0 + 1416);
$t579 = __loadI32((($t578 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t579;
} while (false);
$t580 = __loadI64($l0 + 264);
$t581 = !__ltu64($l13, $t580);
if ($t581) { break 3; }
do {
do {
do {
$t582 = __loadI32($l0 + 256);
$l13 = ($t582 + (__mul32($l13, 3128))) & 0xFFFFFFFF;
$t583 = __loadI328U($l13 + 3035);
$l47 = $t583;
$t584 = ($l47 + 4294967277) & 0xFFFFFFFF;
if ($t584 === 0) { break 2; } elseif ($t584 === 1) { break 1; } else { break 3; }
} while (false);
$t585 = __loadI64($l0 + 1624);
$t586 = !__ltu64($l40, $t585);
if ($t586) { break 14; }
$t587 = __loadI32($l0 + 1616);
$t588 = __loadI32((((($t587 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t588;
break 15;
} while (false);
$t589 = __loadI64($l0 + 1624);
$t590 = !__ltu64($l40, $t589);
if ($t590) { break 13; }
$t591 = __loadI32($l0 + 1616);
$l8 = ($t591 + $l45) & 0xFFFFFFFF;
$t592 = __loadI32((($l8 + 8) & 0xFFFFFFFF));
$l13 = $t592;
do {
$t593 = __loadI32((($l8 + 4) & 0xFFFFFFFF));
$l8 = $t593;
$t594 = ($l8 !== 4294967295);
if ($t594) { break 1; }
$l8 = $l13;
break 15;
} while (false);
F133::run($l27, $l13);
break 14;
} while (false);
$t595 = __loadI328U($l13 + 3036);
$t596 = (($t595 & 6) === 2);
if ($t596) { break 1; }
$t597 = __loadI328U($l13 + 3087);
$t598 = $t597;
if ($t598) { break 1; }
$t599 = ((($l47 + 4294967286) & 0xFFFFFFFF) > 7);
if ($t599) { break 1; }
F133::run(($l11 + 2416) & 0xFFFFFFFF, $l8);
$t600 = __loadI64($l0 + 1624);
$t601 = !__ltu64($l40, $t600);
if ($t601) { break 12; }
$t602 = __loadI32($l0 + 1616);
$t603 = __loadI32((((($t602 + $l45) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l8 = $t603;
break 13;
} while (false);
$t604 = __loadI328U($l11 + 2008);
$t605 = __loadI328U($l11 + 1523);
$l13 = $t604 | $t605;
$t606 = __loadF64($l11 + 1904);
$l7 = $t606;
$t607 = __loadF64($l11 + 1488);
$l4 = $t607;
do {
do {
$t608 = __loadI64($l11 + 1648);
$l40 = $t608;
$t609 = (((int)(($l40 === 0))) === 0);
if ($t609) { break 1; }
$l57 = 0.0;
break 2;
} while (false);
$t610 = __loadI64($l0 + 264);
$t611 = !__ltu64($l39, $t610);
if ($t611) { break 4; }
$t612 = __loadF64($l11 + 1456);
$t613 = __loadI328U($l11 + 2009);
$t614 = __loadF64($l11 + 1792);
$t615 = __loadF64($l11 + 1800);
$t616 = __loadI32($l0 + 256);
$t617 = __loadI328U((((($t616 + (__mul32($l43, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t618 = __loadI32($l11 + 1640);
F1151::run(($l11 + 2344) & 0xFFFFFFFF, $l0, $l12, 8, $t612, $l4, $l7, $t613, $t614, $t615, $l13, $t617, $t618, $l40);
$t619 = __loadF64($l11 + 2360);
$l7 = $t619;
$t620 = __loadF64($l11 + 2352);
$l57 = $t620;
$t621 = __loadF64($l11 + 2344);
$l4 = $t621;
F2086::run($l19);
} while (false);
$t622 = __loadI64($l0 + 3184);
__storeI64($l11 + 1880, $t622);
$t623 = __loadI64($l0 + 3208);
__storeI64($l11 + 1888, $t623);
$t624 = __loadI32($l0 + 3608);
$l8 = $t624;
$l12 = ($l8 + $l44) & 0xFFFFFFFF;
$t625 = ($l12 < $l8);
if ($t625) { break 4; }
__storeI32($l0 + 3608, $l12);
do {
$t626 = ($l12 <= 255);
if ($t626) { break 1; }
do {
$t627 = __loadI64($l11 + 2432);
$t628 = ($t627 === 0);
if ($t628) { break 1; }
$t629 = __loadI6432U($l11 + 2416);
F85::run($t629);
} while (false);
F1152::run($l9);
break 8;
} while (false);
$t630 = __loadI64($l0 + 264);
$t631 = !__ltu64($l39, $t630);
if ($t631) { break 5; }
$t632 = __loadI32($l0 + 256);
$l12 = $t632;
F784::run(($l11 + 2648) & 0xFFFFFFFF);
__storeI328($l11 + 5683, 8);
$l12 = ($l12 + (__mul32($l43, 3128))) & 0xFFFFFFFF;
$t633 = __loadI32($l12 + 3028);
__storeI32($l11 + 5676, $t633);
$t634 = __loadI64($l12 + 1952);
__storeI64($l11 + 2544, $t634);
$t635 = __loadI64($l12 + 1960);
__storeI64($l11 + 2552, $t635);
$t636 = __loadI64($l12 + 1968);
__storeI64($l11 + 2560, $t636);
F1790::run(($l11 + 2544) & 0xFFFFFFFF);
$t637 = __loadI32($l11 + 4600);
$t638 = __loadI64($l11 + 4608);
$t639 = __loadI64($l11 + 4616);
F347::run($t637, $t638, $t639);
$t640 = __loadI64($l11 + 2560);
__storeI64($l20 + 16, $t640);
$t641 = __loadI64($l11 + 2552);
__storeI64($l20 + 8, $t641);
$t642 = __loadI64($l11 + 2544);
__storeI64($l20, $t642);
$t643 = __loadF64($l12 + 2808);
__storeF64($l11 + 5456, $t643);
$t644 = __loadI3216U($l12 + 3012);
__storeI3216($l11 + 5660, $t644);
$t645 = __loadI328U($l12 + 3049);
__storeI328($l11 + 5697, $t645);
$t646 = __loadF64($l12 + 2816);
__storeF64($l11 + 5464, $t646);
$t647 = __loadI328U($l12 + 3052);
__storeI328($l11 + 5700, $t647);
$t648 = __loadI328U($l12 + 3104);
__storeI328($l11 + 5752, $t648);
$t649 = __loadI328U($l12 + 3055);
__storeI328($l11 + 5703, $t649);
$t650 = __loadI328U($l12 + 3041);
__storeI328($l11 + 5689, $t650);
$t651 = __loadI328U($l12 + 3079);
__storeI328($l11 + 5727, $t651);
$t652 = __loadF64($l12 + 2904);
__storeF64($l11 + 5552, $t652);
$t653 = __loadF64($l12 + 2912);
__storeF64($l11 + 5560, $t653);
$t654 = __loadI328U($l12 + 3081);
__storeI328($l11 + 5729, $t654);
$t655 = __loadI328U($l12 + 3094);
__storeI328($l11 + 5742, $t655);
$t656 = F139::run($l0, ($l11 + 2648) & 0xFFFFFFFF);
$l45 = $t656;
$t657 = __loadI32($l0 + 3612);
$l12 = $t657;
$l47 = ($l12 + 17) & 0xFFFFFFFF;
$t658 = ($l47 >= $l12);
if ($t658) { break 6; }
F45::run(70438701, 914);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 638);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 711);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 835);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70438701, 895);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(43617594, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0 + 3612, $l47);
$t659 = __loadI32($l11 + 2416);
$l12 = $t659;
$t660 = __loadI64($l11 + 2424);
$l40 = $t660;
$t661 = __loadF64($l11 + 1480);
F883::run(($l11 + 2240) & 0xFFFFFFFF, $l0, $l1, 4294967295, $l45, (($l40 === 0)) ? 1298624 : $l12, $l40, $l4, $t661, $l5, 0, 0.0, 0, 0.0);
do {
$t662 = __loadI64($l11 + 2432);
$t663 = ($t662 === 0);
if ($t663) { break 1; }
F85::run($l12);
} while (false);
$t664 = __loadI32($l0 + 3612);
$l12 = $t664;
$l45 = ($l12 + 4294967279) & 0xFFFFFFFF;
$t665 = ($l45 > $l12);
if ($t665) { break 2; }
__storeI32($l0 + 3612, $l45);
F114::run($l9, ($l11 + 2240) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 3608, $l8);
$t666 = __loadF64($l11 + 1904);
$l56 = $t666;
$l3 = $l56;
do {
$l12 = (int)(($l7 > ($l56 + (0.0001))));
$t667 = ($l12 === 0);
if ($t667) { break 1; }
__storeF64($l11 + 1904, $l7);
$l3 = $l7;
} while (false);
$t668 = __loadI64($l11 + 1600);
$l41 = $t668;
$t669 = ($l41 === 0);
if ($t669) { continue 22; }
__storeI328($l11 + 2012, 0);
__storeI328($l11 + 2010, 0);
do {
do {
$t670 = __loadI328U($l11 + 2009);
$t671 = ($t670 !== 1);
if ($t671) { break 1; }
$t672 = __loadF64($l11 + 1792);
$t673 = __loadF64($l11 + 1800);
F1141::run(($l11 + 56) & 0xFFFFFFFF, $t672, $t673, 0.0, 0.0);
$t674 = __loadF64($l11 + 56);
$t675 = __loadF64($l11 + 64);
$l7 = $t674 + $t675;
break 2;
} while (false);
$l7 = 0.0;
$t676 = ($l13 | ($l12 ^ 4294967295)) & 1;
if ($t676) { break 1; }
$t677 = F152::run($l3, $l56);
$l3 = $t677;
} while (false);
$l7 = $l3 + $l7;
__storeF64($l11 + 1904, $l7);
$l12 = 0;
do {
$t678 = __loadI64($l0 + 1424);
$t679 = __loadI32($l11 + 1968);
$l8 = $t679;
$t680 = !__ltu64($l8, $t678);
if ($t680) { break 1; }
$t681 = __loadI32($l0 + 1416);
$t682 = __loadI32((($t681 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t682;
} while (false);
$t683 = __loadI64($l0 + 264);
$t684 = !__ltu64($l12, $t683);
if ($t684) { break 2; }
$l40 = __add64($l41, -1);
do {
do {
$t685 = __loadI32($l0 + 256);
$t686 = __loadI328U((((($t685 + (__mul32($l12, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t687 = ($t686 === 0);
if ($t687) { break 1; }
$t688 = __loadF64($l11 + 1488);
$t689 = __loadF64($l11 + 1456);
$t690 = __loadI32($l11 + 1592);
$l12 = $t690;
$t691 = __loadF64((((($l12 + (__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l4 = (((($l4 > (0.0))) ? $l4 : $t688) + ($l57 + $t689)) - $t691;
break 2;
} while (false);
$t692 = __loadF64($l11 + 1456);
$l4 = $l57 + $t692;
$t693 = __loadI32($l11 + 1592);
$l12 = $t693;
} while (false);
$l8 = __mul32((($l40 & 0xFFFFFFFF)), 104);
$l13 = ($l12 + $l8) & 0xFFFFFFFF;
$t694 = __loadF64($l13 + 8);
$l7 = $l7 - $t694;
$t695 = __loadF64($l13);
$l4 = $l4 - $t695;
do {
$t696 = __loadI64($l11 + 1608);
$t697 = ($t696 !== 0);
if ($t697) { break 1; }
__storeI64($l11 + 2664, 0);
__storeI64($l11 + 2656, $l41);
__storeI32($l11 + 2652, 0);
__storeI32($l11 + 2648, $l12);
F477::run(($l11 + 2648) & 0xFFFFFFFF, $l41, $l41, 2005120881);
__storeI32($l11 + 1596, 0);
$t698 = __loadI64($l11 + 2664);
__storeI64($l11 + 1608, $t698);
$t699 = __loadI64($l11 + 2656);
__storeI64($l11 + 1600, $t699);
$t700 = __loadI32($l11 + 2648);
$l12 = $t700;
__storeI32($l11 + 1592, $l12);
} while (false);
F113::run($l0, ($l12 + $l8) & 0xFFFFFFFF, $l4, $l7);
$t701 = __loadI64($l11 + 1880);
$t702 = __loadI64($l11 + 1888);
F2087::run($l0, $t701, $t702, $l4, $l7);
$t703 = __loadI64($l11 + 1600);
$t704 = !__ltu64($l40, $t703);
if ($t704) { break 3; }
$t705 = __loadI32($l11 + 1592);
$t706 = __loadF64((((($t705 + $l8) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t706;
__storeI64($l34, 0);
__storeI64($l34 + 8, 0);
__storeI328($l11 + 2011, 1);
__storeI328($l11 + 2014, 0);
__storeI3216($l11 + 2008, 257);
$t707 = __loadF64($l11 + 1904);
__storeF64($l11 + 1904, $l7 + $t707);
continue 22;
} while (false);
F45::run(70438701, 937);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1002560440, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1002560440, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 4294967295;
} while (false);
__storeI32($l11 + 1984, $l8);
continue 1;
}
} while (false);
F45::run(70438701, 556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(883426625, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70438701, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(169780681, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(169780681, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(169780681, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1918732979, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1918732979, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1918732979, 8);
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t708 = F1132::run($l47);
$t709 = $t708 & 1;
if ($t709) { break 1; }
$l50 = (int)(($l41 < -6917529027641081856));
$l46 = __add64((($l50) ? ((__shru64($l41, 56)) & 31) : $l42), -2);
$t710 = __ltu64(1, $l46);
if ($t710) { break 2; }
$l50 = ($l50) ? (($l11 + 2464) & 0xFFFFFFFF) : $l45;
do {
do {
$t711 = ($l46 & 0xFFFFFFFF);
if ($t711 === 0) { break 2; } elseif ($t711 === 1) { break 1; } else { break 2; }
} while (false);
$t712 = F21::run($l50, 1053963, 3);
$t713 = ($t712 === 0);
if ($t713) { break 2; }
break 3;
} while (false);
$t714 = __loadI3216U($l50);
$t715 = ($t714 !== 29282);
if ($t715) { break 2; }
} while (false);
$t716 = $l47;
if ($t716 === 0) { break 3; } elseif ($t716 === 1) { break 4; } elseif ($t716 === 2) { break 2; } else { break 4; }
} while (false);
$t717 = F1158::run(($l11 + 2464) & 0xFFFFFFFF);
$l50 = $t717;
$t718 = ($l47 === 0);
if ($t718) { break 2; }
$t719 = (($l50 & 1) === 0);
if ($t719) { break 2; }
$t720 = ($l47 !== 2);
if ($t720) { break 3; }
} while (false);
$l47 = (int)(($l41 < -6917529027641081856));
$l42 = __add64((($l47) ? ((__shru64($l41, 56)) & 31) : $l42), -2);
$t721 = __ltu64(1, $l42);
if ($t721) { break 12; }
$l45 = ($l47) ? (($l11 + 2464) & 0xFFFFFFFF) : $l45;
$t722 = ($l42 & 0xFFFFFFFF);
if ($t722 === 0) { break 3; } elseif ($t722 === 1) { break 4; } else { break 3; }
} while (false);
do {
$t723 = ($l41 < 1);
if ($t723) { break 1; }
F64::run(($l11 + 2464) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 3608, $l13);
F1099::run($l0, $l1, ($l11 + 1328) & 0xFFFFFFFF, $l43);
$t724 = __loadI328U($l11 + 1523);
$l13 = $t724;
$t725 = __loadI328U($l11 + 2008);
$l45 = $t725;
do {
do {
$t726 = __loadF64($l11 + 1912);
$l7 = $t726;
$t727 = (((int)(($l7 > (0.0)))) === 0);
if ($t727) { break 1; }
$l50 = 0;
do {
$t728 = __loadI64($l0 + 1424);
$t729 = !__ltu64($l40, $t728);
if ($t729) { break 1; }
$t730 = __loadI32($l0 + 1416);
$t731 = __loadI32((($t730 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l50 = $t731;
} while (false);
$t732 = __loadI64($l0 + 264);
$t733 = !__ltu64($l50, $t732);
if ($t733) { break 8; }
$t734 = __loadI32($l0 + 256);
$t735 = __loadI328U((((($t734 + (__mul32($l50, 3128))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t736 = $t735;
if ($t736) { break 2; }
} while (false);
$t737 = __loadF64($l11 + 1488);
$l7 = $t737;
} while (false);
$l45 = $l45 | $l13;
$t738 = __loadF64($l11 + 1904);
$l4 = $t738;
$t739 = __loadI64($l11 + 1648);
$l41 = $t739;
$t740 = (((int)(($l41 === 0))) === 0);
if ($t740) { break 4; }
$l54 = 0.0;
$l46 = 0;
$l50 = 0;
$l53 = 0;
$l42 = 0;
break 5;
} while (false);
$t741 = ($l41 < 1);
if ($t741) { break 13; }
break 12;
} while (false);
$t742 = __loadI3216U($l45);
$t743 = ($t742 === 29282);
if ($t743) { break 10; }
break 9;
} while (false);
$t744 = F21::run($l45, 1053963, 3);
$t745 = $t744;
if ($t745) { break 8; }
$t746 = ($l41 >= 1);
if ($t746) { break 10; }
break 11;
} while (false);
$t747 = __loadI64($l0 + 264);
$t748 = !__ltu64($l39, $t747);
if ($t748) { break 3; }
$t749 = __loadF64($l11 + 1456);
$t750 = __loadF64($l11 + 1488);
$t751 = __loadI328U($l11 + 2009);
$t752 = __loadF64($l11 + 1792);
$t753 = __loadF64($l11 + 1800);
$t754 = __loadI32($l0 + 256);
$t755 = __loadI328U((((($t754 + (__mul32($l43, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t756 = __loadI32($l11 + 1640);
F1151::run(($l11 + 2192) & 0xFFFFFFFF, $l0, $l12, $l47, $t749, $t750, $l4, $t751, $t752, $t753, $l45, $t755, $t756, $l41);
$t757 = __loadI32($l11 + 2220);
$l53 = $t757;
$t758 = __loadI32($l11 + 2216);
$l50 = $t758;
__storeI64($l21, 0);
$t759 = __loadI64($l11 + 2224);
$l46 = $t759;
__storeI64($l21 + 8, 0);
$t760 = __loadI64($l11 + 2232);
$l42 = $t760;
__storeI64($l21 + 16, 0);
$t761 = __loadF64($l11 + 2208);
$l4 = $t761;
$t762 = __loadF64($l11 + 2200);
$l54 = $t762;
$t763 = __loadF64($l11 + 2192);
$l7 = $t763;
} while (false);
$t764 = __loadF64($l11 + 1480);
$l3 = $t764;
F1096::run(($l11 + 2168) & 0xFFFFFFFF, $l0, $l12);
$t765 = __loadF64($l11 + 2184);
$l56 = $t765;
$t766 = __loadF64($l11 + 2176);
$l57 = $t766;
$t767 = __loadI328U($l11 + 2168);
$l13 = $t767;
F816::run(($l11 + 136) & 0xFFFFFFFF, $l16, $l12);
$t768 = __loadI64($l11 + 152);
$l41 = $t768;
__storeI64($l11 + 2664, $l41);
$t769 = __loadI64($l11 + 144);
__storeI64($l11 + 2656, $t769);
$t770 = __loadI64($l11 + 136);
__storeI64($l11 + 2648, $t770);
$t771 = __loadI64($l0 + 1624);
$t772 = !__ltu64($l40, $t771);
if ($t772) { break 3; }
$l13 = (int)(($l13 === 1));
$t773 = __loadI32($l0 + 1616);
$t774 = __loadI328U((((($t773 + $l8) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t775 = F1095::run(($l11 + 2648) & 0xFFFFFFFF, $t774);
$l8 = $t775;
do {
$t776 = ($l41 < 1);
if ($t776) { break 1; }
F64::run(($l11 + 2648) & 0xFFFFFFFF);
} while (false);
$l7 = ($l13) ? $l57 : $l7;
$l3 = ($l13) ? $l56 : $l3;
do {
$t777 = $l8 & 1;
if ($t777) { break 1; }
$l8 = 0;
do {
$t778 = __loadI64($l0 + 1424);
$t779 = !__ltu64($l40, $t778);
if ($t779) { break 1; }
$t780 = __loadI32($l0 + 1416);
$t781 = __loadI32((($t780 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t781;
} while (false);
$t782 = __loadI64($l0 + 264);
$t783 = !__ltu64($l8, $t782);
if ($t783) { break 5; }
$t784 = __loadI32($l0 + 256);
$t785 = __loadI328U((((($t784 + (__mul32($l8, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$l8 = $t785;
$t786 = (((($l8 + 4294967292) & 0xFFFFFFFF) & 255) <= 4);
if ($t786) { break 1; }
$t787 = (($l8 & 255) === 9);
if ($t787) { break 1; }
$t788 = __loadI328U($l0 + 3664);
$l8 = $t788;
__storeI328($l0 + 3664, 0);
$t789 = __loadI64($l5);
__storeI64($l23, $t789);
$t790 = __loadI64($l5 + 8);
__storeI64($l23 + 8, $t790);
$t791 = __loadI64($l5 + 16);
__storeI64($l23 + 16, $t791);
__storeI328($l11 + 2020, $l47);
__storeI32($l11 + 1988, $l12);
__storeF64($l11 + 1960, $l7);
__storeF64($l11 + 1952, $l4);
__storeF64($l11 + 1944, $l54);
$t792 = __loadI64($l0 + 3184);
__storeI64($l11 + 1880, $t792);
$t793 = __loadI64($l0 + 3208);
__storeI64($l11 + 1888, $t793);
__storeI328($l11 + 2024, $l8);
__storeI328($l11 + 2019, 1);
__storeI328($l11 + 2021, $l45 & 1);
do {
do {
$t794 = __loadI64($l11 + 1224);
$l40 = $t794;
$t795 = ($l40 > 0);
if ($t795) { break 1; }
$t796 = ($l40 !== -5764607523034234880);
if ($t796) { break 2; }
} while (false);
F73::run($l23);
} while (false);
__storeI64($l11 + 1248, $l42);
__storeI64($l11 + 1240, $l46);
__storeI32($l11 + 1236, $l53);
__storeI32($l11 + 1232, $l50);
__storeF64($l11 + 1200, $l3);
__storeF64($l11 + 1192, $l7);
__storeI32($l11 + 1184, $l12);
__storeI328($l11 + 1176, 1);
__copy($__bloodpdfEngineM, ($l11 + 1256) & 0xFFFFFFFF, $l24, 72);
__copy($__bloodpdfEngineM, ($l11 + 312) & 0xFFFFFFFF, ($l11 + 1328) & 0xFFFFFFFF, 704);
__fill($__bloodpdfEngineM, ($l11 + 1328) & 0xFFFFFFFF, 0, 704);
$t797 = F68::run(($l11 + 2032) & 0xFFFFFFFF, 704, 1624881925);
__copy($__bloodpdfEngineM, $t797, ($l11 + 312) & 0xFFFFFFFF, 704);
__storeI64($l37, 0);
__storeI64($l37 + 8, 0);
__storeI64($l37 + 16, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
$t798 = __loadI32($l11 + 1256);
$t799 = __loadF64($l11 + 1264);
$t800 = __loadF64($l11 + 1272);
F2079::run($l0, $l1, ($l11 + 2032) & 0xFFFFFFFF, $t798, $t799, $t800, $l36, 0, 0.0, ($l11 + 1016) & 0xFFFFFFFF, $l18, $l10);
do {
$t801 = __loadI64($l11 + 1296);
$t802 = ($t801 < 1);
if ($t802) { break 1; }
F64::run($l36);
} while (false);
__storeI64($l36 + 16, 0);
__storeI64($l36 + 8, 0);
__storeI64($l36, 0);
continue 15;
} while (false);
do {
$t803 = ($l42 === 0);
if ($t803) { break 1; }
F85::run($l50);
} while (false);
$t804 = __loadI328U($l0 + 3664);
$l8 = $t804;
__storeI328($l0 + 3664, 0);
$t805 = __loadI64($l0 + 3184);
__storeI64($l11 + 1880, $t805);
$t806 = __loadI64($l0 + 3208);
__storeI64($l11 + 1888, $t806);
__storeI328($l11 + 2024, $l8);
$t807 = __loadI32($l0 + 3608);
$l8 = $t807;
$l13 = ($l8 + $l44) & 0xFFFFFFFF;
$t808 = ($l13 < $l8);
if ($t808) { break 5; }
__storeI32($l0 + 3608, $l13);
do {
do {
$t809 = ($l13 < 256);
if ($t809) { break 1; }
F1152::run($l9);
break 2;
} while (false);
$t810 = __loadI328U($l0 + 3667);
$l13 = $t810;
$t811 = __loadI328U($l11 + 2023);
$t812 = __loadI64($l11 + 1648);
__storeI328($l0 + 3667, $t811 & ((int)(($t812 === 0))));
__storeI64($l11 + 2128, 0);
__storeI64($l11 + 2136, 0);
F1153::run($l0, $l1, $l12, $l7, $l3, $l5, 0, 0.0, ($l11 + 2128) & 0xFFFFFFFF, $l9);
__storeI328($l0 + 3667, $l13);
} while (false);
__storeI32($l0 + 3608, $l8);
F2080::run($l0, $l1, ($l11 + 1328) & 0xFFFFFFFF, $l12, $l47, $l45, $l54, $l4, $l7);
continue 13;
} while (false);
F48::run(70438701, 1087);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(70438701, 1122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1200480702, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1200480702, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70438701, 1283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t813 = __loadI64($l0 + 1624);
$t814 = !__ltu64($l40, $t813);
if ($t814) { break 1; }
$t815 = __loadI32($l0 + 1616);
$t816 = __loadI328U((((($t815 + $l8) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t817 = F1095::run(($l11 + 2464) & 0xFFFFFFFF, $t816);
$l8 = $t817;
do {
$t818 = ($l41 < 1);
if ($t818) { break 1; }
F64::run(($l11 + 2464) & 0xFFFFFFFF);
} while (false);
$t819 = $l8 & 1;
if ($t819) { break 4; }
$t820 = F2088::run($l0, $l12, 0);
$t821 = (($t820 & 1) === 0);
if ($t821) { break 4; }
$t822 = __loadI64($l5 + 16);
$l40 = $t822;
__storeI64($l11 + 2072, $l40);
$t823 = __loadI64($l5 + 8);
__storeI64($l11 + 2064, $t823);
$t824 = __loadI64($l5);
__storeI64($l11 + 2056, $t824);
do {
do {
$t825 = ($l40 > 0);
if ($t825) { break 1; }
$t826 = ($l40 !== -5764607523034234880);
if ($t826) { break 2; }
} while (false);
F73::run(($l11 + 2056) & 0xFFFFFFFF);
$t827 = __loadI64($l11 + 2072);
$l40 = $t827;
} while (false);
F2089::run($l0, $l1, ($l11 + 1328) & 0xFFFFFFFF, $l12, $l43, ($l11 + 2056) & 0xFFFFFFFF);
$t828 = ($l40 < 1);
if ($t828) { break 5; }
F64::run(($l11 + 2056) & 0xFFFFFFFF);
break 5;
} while (false);
F48::run(70438701, 997);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t829 = ($l41 < 1);
if ($t829) { break 2; }
} while (false);
F64::run(($l11 + 2464) & 0xFFFFFFFF);
} while (false);
do {
$t830 = __loadI64($l0 + 264);
$t831 = __ltu64($l39, $t830);
if ($t831) { break 1; }
F48::run(70438701, 1031);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t832 = __loadF64($l11 + 1488);
$t833 = __loadF64($l11 + 1480);
$l7 = $t833;
$t834 = __loadI328U($l11 + 1520);
$t835 = __loadI32($l0 + 256);
$t836 = __loadI328U((((($t835 + (__mul32($l43, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1324::run($l0, $l1, $l2, $l12, $l43, $t832, $l7, ($t834) ? $l7 : (-1.0), $t836, $l5, $l22);
} while (false);
__storeI32($l0 + 3608, $l13);
continue 3;
} while (false);
$t837 = F255::run(($l12 + 1616) & 0xFFFFFFFF, $l3);
$l59 = $t837;
$t838 = __loadF64($l11 + 2672);
$l4 = $t838;
$t839 = __loadF64($l11 + 2664);
$l57 = $t839;
do {
$t840 = ($l45 === 0);
if ($t840) { break 1; }
$t841 = (($l47 & 255) === 0);
if ($t841) { break 2; }
$t842 = (($l8 & 255) === 0);
if ($t842) { break 2; }
$t843 = F152::run(0.0, ($l3 - $l57) - $l59);
$l56 = $t843;
break 2;
} while (false);
$t844 = F152::run(0.0, ($l3 - $l57) - $l59);
$l56 = $t844;
} while (false);
$t845 = F152::run(0.0, ($l4 - $l7) * (0.5));
$l59 = $t845;
$l3 = $l55 + $l56;
$t846 = __loadF64($l11 + 2648);
$t847 = F152::run(0.0, ($l7 - $l4) * (0.5));
$t848 = __loadF64($l11 + 2656);
F113::run($l0, ($l11 + 2648) & 0xFFFFFFFF, $l3 - $t846, $t847 - $t848);
__storeF64($l11 + 1936, $l57 + $l3);
__storeF64($l11 + 1928, $l3);
__storeF64($l11 + 1920, (\floor((($l59 * (1.3333333333333333)) + (0.5)))) * (0.75));
do {
$t849 = F152::run($l7, $l4);
$l7 = $l54 + $t849;
$t850 = __loadF64($l11 + 1904);
$t851 = (((int)(($l7 > $t850))) === 0);
if ($t851) { break 1; }
__storeF64($l11 + 1904, $l7);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 2544) & 0xFFFFFFFF, ($l11 + 2648) & 0xFFFFFFFF, 104);
F114::run($l25, ($l11 + 2544) & 0xFFFFFFFF);
__storeI32($l0 + 3608, $l13);
continue 1;
}
break;
}
} while (false);
F45::run(812440962, 4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
