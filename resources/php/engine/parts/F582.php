<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F582 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0;
$l55 = 0;
$l8 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = __loadI328U($l1);
$l9 = $t0;
__storeI328($l1, 0);
do {
$t1 = ($l9 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 56) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
__storeI64($l8 + 88, 0);
__storeI64($l8 + 96, 0);
__storeI64($l8 + 104, 0);
do {
do {
$t2 = __loadI64($l0 + 4376);
$t3 = __loadI32($l8 + 140);
$l9 = $t3;
$t4 = !__ltu64($l9, $t2);
if ($t4) { break 1; }
do {
$t5 = __loadI64($l0 + 5088);
$t6 = __loadI32($l8 + 144);
$l10 = $t6;
$t7 = __ltu64($l10, $t5);
if ($t7) { break 1; }
F48::run(1174255896, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI64($l1 + 48);
$l11 = $t8;
$t9 = __loadI32($l1 + 40);
$l12 = $t9;
$t10 = __loadI32($l0 + 4368);
$l9 = ($t10 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t11 = __loadI32($l9 + 2996);
$l13 = $t11;
$l13 = (($l13 > 1)) ? $l13 : 1;
$t12 = __loadI32((($l9 + 3000) & 0xFFFFFFFF));
$l14 = $t12;
$l14 = (($l14 > 1)) ? $l14 : 1;
$t13 = __loadI328U($l9 + 3085);
$l15 = $t13;
$t14 = __loadI32($l0 + 5080);
$l9 = ($t14 + (__mul32($l10, 96))) & 0xFFFFFFFF;
$t15 = __loadF64($l9 + 64);
$l16 = $t15;
$t16 = __loadF64($l9 + 32);
$l17 = $t16;
$t17 = __loadF64($l9 + 80);
$l18 = $t17;
$t18 = __loadF64($l9 + 48);
$l19 = $t18;
$l20 = ($l0 + 4952) & 0xFFFFFFFF;
$t19 = __loadI32($l0 + 5424);
$t20 = __loadI64($l0 + 5432);
$l21 = $t20;
F413::run(($l8 + 672) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, $l20, (($l21 === 0)) ? 1298624 : $t19, $l21);
$l19 = $l19 + $l18;
$l22 = $l17 + $l16;
$l21 = 0;
$l9 = 0;
$l10 = 0;
$l23 = 0;
do {
$l24 = (int)(($l11 === 0));
$t21 = $l24;
if ($t21) { break 1; }
F78::run(($l8 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l11, 0, 2348511793);
$t22 = __loadI32($l8 + 32);
$l10 = $t22;
$t23 = __loadI64($l8 + 48);
$l23 = $t23;
} while (false);
$l25 = ($l0 + 4112) & 0xFFFFFFFF;
$l26 = ($l1 + 40) & 0xFFFFFFFF;
$l27 = $l13;
$l28 = $l14;
$l29 = ($l0 + 5424) & 0xFFFFFFFF;
__storeI64($l8 + 664, $l23);
__storeI64($l8 + 656, 0);
__storeI32($l8 + 652, 0);
__storeI32($l8 + 648, $l10);
$l1 = ($l12 + 24) & 0xFFFFFFFF;
$l16 = $l22 + $l19;
$t24 = __loadF64($l8 + 680);
$l17 = $t24;
break 2;
} while (false);
F48::run(1174255896, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l11 === $l21);
if ($t25) { break 2; }
$l10 = ($l1 + 4294967280) & 0xFFFFFFFF;
$t26 = __loadF64($l10);
$t27 = F152::run(0.0, $t26 - $l17);
$l17 = $t27;
$t28 = F74::run(($l8 + 648) & 0xFFFFFFFF, 8, 2348511793);
__storeF64($t28, $l17);
$t29 = __loadI64($l8 + 656);
$t30 = !__ltu64($l21, $t29);
if ($t30) { break 3; }
$l21 = __add64($l21, 1);
$t31 = __loadF64($l1);
$l18 = $t31;
$t32 = __loadF64($l10);
$l17 = $l18 + $t32;
$t33 = __loadI32($l8 + 648);
$t34 = __loadF64((($t33 + $l9) & 0xFFFFFFFF));
$l16 = ($l16 + $t34) + $l18;
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F584::run(($l8 + 160) & 0xFFFFFFFF, $l26);
$t35 = __loadF64($l8 + 80);
$l17 = $t35;
$l30 = (($l17 > ($l16 + (0.5)))) ? $l17 : (($l24) ? ((($l17 > (0.5))) ? $l17 : (0.0)) : (0.0));
$l31 = __add64($l11, -1);
$l32 = ($l0 + 4704) & 0xFFFFFFFF;
$l33 = ($l8 + 384) & 0xFFFFFFFF;
$t36 = __loadI32($l0 + 5992);
$l34 = $t36;
$t37 = __loadI64($l8 + 176);
$l35 = $t37;
$t38 = __loadI64($l8 + 168);
$l36 = $t38;
$t39 = __loadI32($l8 + 160);
$l37 = $t39;
$t40 = F152::run($l17, $l16);
$l38 = $t40;
$l39 = 0.0;
$l40 = 0;
$l41 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t41 = __ltu64($l40, $l11);
if ($t41) { break 1; }
$t42 = (((int)(($l30 > (0.02)))) === 0);
if ($t42) { break 4; }
} while (false);
$t43 = __loadI64($l8 + 656);
$l42 = $t43;
$l21 = __sub64($l42, $l40);
$l43 = (__ltu64($l42, $l21)) ? 0 : $l21;
$l21 = __sub64($l36, $l40);
$l44 = (__ltu64($l36, $l21)) ? 0 : $l21;
$l21 = __sub64($l11, $l40);
$l45 = (__ltu64($l11, $l21)) ? 0 : $l21;
$l46 = __sub64($l31, $l40);
$l1 = ($l40 & 0xFFFFFFFF);
$l26 = ($l37 + (__mul32($l1, 112))) & 0xFFFFFFFF;
$t44 = __loadI32($l8 + 648);
$l13 = ($t44 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l15 & 1;
$l47 = $l41 & 1;
$l48 = ($l47) ? $l22 : (($l12) ? $l22 : (0.0));
$l14 = $l24 & $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = F417::run($l0);
$l49 = $t45;
do {
do {
$t46 = ($l14 === 0);
if ($t46) { break 1; }
$t47 = (((int)(($l48 > ($l49 + (0.02))))) === 0);
if ($t47) { break 1; }
$t48 = __loadI328U($l0 + 6038);
$t49 = (($t48 & 1) === 0);
if ($t49) { break 2; }
} while (false);
do {
do {
$t50 = __loadI64($l0 + 5456);
$t51 = __loadI32($l0 + 5992);
$l1 = $t51;
$t52 = !__ltu64($l1, $t50);
if ($t52) { break 1; }
$l50 = $l49 + (0.02);
$t53 = __loadI32($l0 + 5448);
$l10 = ($t53 + (__mul32($l1, 920))) & 0xFFFFFFFF;
$t54 = __loadI64($l10 + 744);
$l23 = $t54;
$t55 = __loadF64($l10 + 896);
$l17 = $t55;
$l21 = 0;
$l1 = $l26;
$l9 = $l13;
$t56 = __loadF64($l10 + 888);
$l51 = $t56;
$l18 = $l51;
$l16 = $l48;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t57 = ($l45 !== $l21);
if ($t57) { break 1; }
$l1 = 1;
$l21 = $l45;
break 3;
} while (false);
$t58 = ($l44 === $l21);
if ($t58) { break 4; }
do {
do {
$t59 = __loadI328U($l1);
$t60 = $t59;
if ($t60) { break 1; }
$l52 = 0.0;
break 2;
} while (false);
$t61 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l52 = $t61;
} while (false);
$t62 = ($l43 === $l21);
if ($t62) { break 3; }
$t63 = __loadF64($l9);
$l53 = $t63;
F577::run(($l8 + 616) & 0xFFFFFFFF, $l0, $l1, $l18, $l17, $l23);
$t64 = __loadI64($l8 + 632);
$l23 = $t64;
$t65 = __loadF64($l8 + 624);
$l17 = $t65;
do {
$l18 = ($l12) ? $l19 : (0.0);
$l10 = (int)(($l46 !== $l21));
$l16 = $l16 + ($l52 + $l53);
$t66 = __loadF64($l8 + 616);
$t67 = (($l10) ? $l18 : ((($l30 <= $l50)) ? $l19 : $l18)) + $l16;
$l18 = $t66;
$t68 = F152::run(0.0, $l49 - ($l18 - $l51));
$l52 = $t68 + (0.02);
$t69 = (((int)(($t67 <= $l52))) === 0);
if ($t69) { break 1; }
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
continue 2;
} while (false);
break;
}
$l1 = (($l10 | $l15) | (((int)(($l19 > (0.0)))) ^ 1)) | (((int)(($l16 <= $l52))) ^ 1);
} while (false);
do {
$t70 = !__ltu64($l21, $l27);
if ($t70) { break 1; }
$t71 = !__ltu64((__add64($l21, $l40)), $l11);
if ($t71) { break 1; }
$t72 = __loadI328U($l0 + 6038);
$t73 = $t72 & 1;
if ($t73) { break 1; }
$t74 = ((($l1 | ((int)(($l21 === 0)))) & 1) === 0);
if ($t74) { break 1; }
$t75 = __ltu64($l40, $l42);
if ($t75) { break 5; }
F48::run(1174255896, 385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t76 = !__ltu64($l40, $l11);
if ($t76) { break 1; }
$t77 = ($l21 !== 0);
if ($t77) { break 1; }
$t78 = __loadI328U($l0 + 6038);
$t79 = ($t78 !== 1);
if ($t79) { break 2; }
$t80 = !__ltu64($l40, $l42);
if ($t80) { break 7; }
$t81 = __loadF64($l13);
$t82 = ($t81 > (0.0));
if ($t82) { break 11; }
$l21 = 1;
} while (false);
$l23 = __add64($l40, $l21);
$t83 = __ltu64($l23, $l40);
if ($t83) { break 5; }
$l23 = __sub64($l11, $l23);
$t84 = __ltu64($l11, $l23);
if ($t84) { break 4; }
do {
$t85 = ($l23 === 0);
if ($t85) { break 1; }
$t86 = !__ltu64($l23, $l28);
if ($t86) { break 1; }
$t87 = !__ltu64($l27, $l21);
if ($t87) { break 1; }
$l23 = __sub64($l28, $l23);
$l54 = __sub64($l21, $l23);
$l54 = (__ltu64($l27, $l54)) ? $l54 : $l27;
$l21 = (__ltu64($l23, $l21)) ? ((__ltu64($l54, $l21)) ? $l54 : $l21) : $l27;
} while (false);
$t88 = ($l47 === 0);
if ($t88) { break 2; }
$t89 = F629::run($l0);
$t90 = (($t89 & 1) === 0);
if ($t90) { break 2; }
$t91 = __loadI328U($l0 + 6038);
$t92 = $t91 & 1;
if ($t92) { break 2; }
$l23 = __add64($l21, $l40);
$t93 = !__ltu64($l23, $l11);
if ($t93) { break 2; }
$t94 = !__ltu64((__sub64($l11, $l23)), $l28);
if ($t94) { break 2; }
$t95 = !__ltu64($l40, $l42);
if ($t95) { break 3; }
__storeI64($l13, 0);
F420::run($l0);
$l41 = 1;
continue 13;
} while (false);
$t96 = __ltu64($l40, $l42);
if ($t96) { break 9; }
F48::run(1174255896, 414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
$l14 = 0;
do {
do {
$l45 = __add64($l21, $l40);
$l55 = (int)(__ltu64($l45, $l11));
$t97 = $l55;
if ($t97) { break 1; }
$l14 = 1;
$t98 = ($l30 <= $l50);
if ($t98) { break 1; }
$t99 = F406::run($l0);
$t100 = ($t99 < (1.0));
if ($t100) { break 1; }
$t101 = __loadI32($l0 + 5992);
$l9 = $t101;
$l10 = ($l9 - $l34) & 0xFFFFFFFF;
$t102 = ($l10 > $l9);
if ($t102) { break 2; }
$l14 = (int)(($l10 > 9999));
} while (false);
$t103 = __loadI32($l0 + 5992);
$l26 = $t103;
$t104 = F558::run($l0);
$l16 = $t104;
$t105 = F411::run($l0);
$t106 = __loadF64($l0 + 5928);
$l52 = $t105 + $t106;
$l23 = 0;
$l44 = 0;
do {
$t107 = ($l21 === 0);
if ($t107) { break 1; }
F78::run(($l8 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l21, 0, 2348511793);
$t108 = __loadI32($l8 + 8);
$l1 = $t108;
$t109 = __loadI64($l8 + 24);
$l44 = $t109;
} while (false);
$l53 = ($l14) ? $l19 : (($l12) ? $l19 : (0.0));
$l16 = $l2 + $l16;
__storeI64($l8 + 608, $l44);
__storeI64($l8 + 600, 0);
__storeI32($l8 + 596, 0);
__storeI32($l8 + 592, $l1);
$l17 = 0.0;
$l49 = $l48 + $l52;
$l18 = $l49;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ((__add64($l40, $l23)) & 0xFFFFFFFF);
$l1 = __mul32($l9, 112);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t110 = ($l21 === $l23);
if ($t110) { break 2; }
$t111 = !__ltu64((__add64($l40, $l23)), $l36);
if ($t111) { break 3; }
do {
$t112 = ($l35 !== 0);
if ($t112) { break 1; }
__storeI64($l8 + 632, 0);
__storeI64($l8 + 624, $l36);
__storeI32($l8 + 620, 0);
__storeI32($l8 + 616, $l37);
F586::run(($l8 + 616) & 0xFFFFFFFF, $l36, $l36, 2348511793);
$t113 = __loadI64($l8 + 632);
$l35 = $t113;
$t114 = __loadI64($l8 + 624);
$l36 = $t114;
$t115 = __loadI32($l8 + 616);
$l37 = $t115;
} while (false);
$l23 = __add64($l23, 1);
$l9 = ($l37 + $l1) & 0xFFFFFFFF;
$t116 = __loadI328U($l9);
$l13 = $t116;
__copy($__bloodpdfEngineM, ($l8 + 377) & 0xFFFFFFFF, ($l9 + 1) & 0xFFFFFFFF, 111);
__storeI328($l9, 0);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t117 = ($l13 === 0);
if ($t117) { continue 1; }
break;
}
__copy($__bloodpdfEngineM, ($l8 + 488) & 0xFFFFFFFF, $l33, 104);
$t118 = __loadI64($l8 + 656);
$t119 = __ltu64((__add64((__add64($l40, $l23)), -1)), $t118);
if ($t119) { break 3; }
F48::run(1174255896, 574);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = $l53 + ($l48 + $l17);
do {
$t120 = $l14;
if ($t120) { break 1; }
$t121 = F417::run($l0);
$l53 = $t121;
$t122 = __loadI64($l0 + 5456);
$t123 = !__ltu64($l26, $t122);
if ($t123) { break 4; }
$t124 = __loadI32($l0 + 5448);
$t125 = __loadF64((((($t124 + (__mul32($l26, 920))) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$t126 = F152::run($l18, $l53 + $t125);
$l18 = $t126;
} while (false);
do {
$t127 = (((int)(($l30 > (0.02)))) === 0);
if ($t127) { break 1; }
$t128 = F417::run($l0);
$t129 = F157::run($l30, $t128);
$t130 = F152::run($l18, $t129);
$l18 = $t130;
$l30 = ($l14) ? (0.0) : ($l30 - $l18);
} while (false);
__storeF64($l8 + 368, $l18);
$t131 = __loadF64($l8 + 72);
__storeF64($l8 + 360, $t131);
__storeF64($l8 + 352, $l52);
__storeF64($l8 + 336, $l17);
$t132 = __loadF64($l8 + 688);
__storeF64($l8 + 328, $t132);
__storeF64($l8 + 320, $l49);
$t133 = __loadF64($l8 + 56);
__storeF64($l8 + 344, $l16 + $t133);
$t134 = __loadF64($l8 + 672);
__storeF64($l8 + 312, $l16 + $t134);
do {
$t135 = ($l47 === 0);
if ($t135) { break 1; }
F412::run($l0, ($l8 + 56) & 0xFFFFFFFF, $l26, $l52);
} while (false);
F599::run(($l8 + 208) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, ($l8 + 344) & 0xFFFFFFFF, ($l8 + 312) & 0xFFFFFFFF, $l41, $l14, ($l8 + 592) & 0xFFFFFFFF, $l25, $l20, $l29);
do {
$t136 = $l12;
if ($t136) { break 1; }
$t137 = $l41 & $l14;
if ($t137) { break 1; }
$t138 = F147::run(($l8 + 208) & 0xFFFFFFFF, $l29);
$l21 = $t138;
$t139 = __loadI64($l0 + 5432);
$l23 = $t139;
$t140 = !__ltu64($l21, $l23);
if ($t140) { break 6; }
$l10 = (($l14) ? 0 : 2) | (($l41 ^ 4294967295) & 1);
$t141 = __loadI32($l0 + 5424);
$l9 = $t141;
do {
$t142 = __loadI64($l0 + 5440);
$t143 = ($t142 !== 0);
if ($t143) { break 1; }
__storeI64($l8 + 632, 0);
__storeI64($l8 + 624, $l23);
__storeI32($l8 + 620, 0);
__storeI32($l8 + 616, $l9);
F148::run(($l8 + 616) & 0xFFFFFFFF, $l23, $l23, 2348511793);
$t144 = __loadI32($l8 + 616);
$l9 = $t144;
$t145 = __loadI64($l8 + 624);
$l23 = $t145;
$t146 = __loadI64($l8 + 632);
__storeI64($l0 + 5440, $t146);
__storeI64($l0 + 5432, $l23);
__storeI32($l0 + 5428, 0);
__storeI32($l0 + 5424, $l9);
} while (false);
$l1 = __mul32((($l21 & 0xFFFFFFFF)), 696);
__storeF64((((($l9 + $l1) & 0xFFFFFFFF) + 576) & 0xFFFFFFFF), $l39);
$t147 = __loadI32($l29);
__storeF64((((($t147 + $l1) & 0xFFFFFFFF) + 584) & 0xFFFFFFFF), $l38);
$t148 = __loadI32($l29);
__storeI328((((($t148 + $l1) & 0xFFFFFFFF) + 691) & 0xFFFFFFFF), $l10);
} while (false);
do {
$t149 = ($l47 === 0);
if ($t149) { break 1; }
do {
$t150 = __loadI3216U($l8 + 156);
$l1 = $t150;
$t151 = ($l1 === 0);
if ($t151) { break 1; }
$l21 = $l1;
$t152 = __loadF64($l8 + 64);
$l17 = $l52 - $t152;
$t153 = __loadI32($l8 + 152);
$l9 = $t153;
$l23 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t154 = ($l21 === 0);
if ($t154) { break 2; }
F630::run($l32, $l23, $l16, $l17);
$l21 = __add64($l21, -1);
$l23 = __add64($l23, 1);
continue 1;
}
} while (false);
__storeI3216($l8 + 308, $l1);
__storeI32($l8 + 304, $l9);
} while (false);
$t155 = __loadI32($l8 + 148);
$l1 = $t155;
$t156 = ($l1 === 4294967295);
if ($t156) { break 1; }
$t157 = __loadI64($l0 + 5432);
$l21 = $t157;
$t158 = !__ltu64($l1, $l21);
if ($t158) { break 1; }
$t159 = __loadI32($l29);
$l9 = $t159;
$l1 = __mul32($l1, 696);
$t160 = __loadI64((((($l9 + $l1) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$t161 = ($t160 === 0);
if ($t161) { break 1; }
do {
$t162 = __loadI64($l0 + 5440);
$t163 = ($t162 !== 0);
if ($t163) { break 1; }
__storeI64($l8 + 632, 0);
__storeI64($l8 + 624, $l21);
__storeI32($l8 + 620, 0);
__storeI32($l8 + 616, $l9);
F148::run(($l8 + 616) & 0xFFFFFFFF, $l21, $l21, 2348511793);
$t164 = __loadI32($l8 + 616);
$l9 = $t164;
$t165 = __loadI64($l8 + 624);
$l21 = $t165;
$t166 = __loadI64($l8 + 632);
__storeI64($l0 + 5440, $t166);
__storeI64($l0 + 5432, $l21);
__storeI32($l0 + 5428, 0);
__storeI32($l0 + 5424, $l9);
} while (false);
$l1 = ($l9 + $l1) & 0xFFFFFFFF;
$l9 = ($l1 + 240) & 0xFFFFFFFF;
$t167 = __loadI64($l9);
$l21 = $t167;
__storeI64($l9, 0);
$l9 = ($l1 + 248) & 0xFFFFFFFF;
$t168 = __loadI64($l9);
$l23 = $t168;
__storeI64($l9, 0);
$l1 = ($l1 + 256) & 0xFFFFFFFF;
$t169 = __loadI64($l1);
$l44 = $t169;
__storeI64($l1, 0);
__storeI64($l8 + 200, $l44);
__storeI64($l8 + 192, $l23);
__storeI64($l8 + 184, $l21);
$t170 = F147::run(($l8 + 208) & 0xFFFFFFFF, $l29);
$l21 = $t170;
$t171 = __loadI64($l0 + 5432);
$l23 = $t171;
$t172 = !__ltu64($l21, $l23);
if ($t172) { break 7; }
$t173 = __loadI32($l0 + 5424);
$l1 = $t173;
do {
$t174 = __loadI64($l0 + 5440);
$t175 = ($t174 !== 0);
if ($t175) { break 1; }
__storeI64($l8 + 632, 0);
__storeI64($l8 + 624, $l23);
__storeI32($l8 + 620, 0);
__storeI32($l8 + 616, $l1);
F148::run(($l8 + 616) & 0xFFFFFFFF, $l23, $l23, 2348511793);
$t176 = __loadI32($l8 + 616);
$l1 = $t176;
$t177 = __loadI64($l8 + 624);
$l23 = $t177;
$t178 = __loadI64($l8 + 632);
__storeI64($l0 + 5440, $t178);
__storeI64($l0 + 5432, $l23);
__storeI32($l0 + 5428, 0);
__storeI32($l0 + 5424, $l1);
} while (false);
$l1 = ($l1 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l9 = ($l1 + 240) & 0xFFFFFFFF;
$t179 = __loadI32($l9);
$l10 = ($l1 + 248) & 0xFFFFFFFF;
$t180 = __loadI64($l10);
$l1 = ($l1 + 256) & 0xFFFFFFFF;
$t181 = __loadI64($l1);
F352::run($t179, $t180, $t181);
$t182 = __loadI64($l8 + 200);
__storeI64($l1, $t182);
$t183 = __loadI64($l8 + 192);
__storeI64($l10, $t183);
$t184 = __loadI64($l8 + 184);
__storeI64($l9, $t184);
} while (false);
$l39 = $l39 + $l18;
F561::run($l0, $l26, ($l8 + 208) & 0xFFFFFFFF);
$l41 = 0;
__storeI328($l0 + 6038, 0);
$t185 = __loadF64($l0 + 5928);
__storeF64($l0 + 5928, $l18 + $t185);
do {
$t186 = $l55;
if ($t186) { break 1; }
$l40 = $l45;
$t187 = (((int)(($l30 > (0.02)))) === 0);
if ($t187) { continue 21; }
} while (false);
do {
$t188 = !__ltu64($l45, $l11);
if ($t188) { break 1; }
$t189 = __loadI64($l8 + 656);
$t190 = !__ltu64($l45, $t189);
if ($t190) { break 8; }
$t191 = __loadI32($l8 + 648);
__storeI64((($t191 + (((($l45 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
} while (false);
F420::run($l0);
$t192 = __loadI6432U($l0 + 5992);
F423::run($l0, $l3, $l4, $l5, $l6, $l7, $t192);
$l40 = $l45;
continue 20;
} while (false);
F48::run(1174255896, 564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t193 = __loadI32($l8 + 648);
$t194 = __loadF64((($t193 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l50 = $t194;
$l18 = $l18 + $l50;
$t195 = __loadF64($l8 + 496);
F559::run(($l8 + 488) & 0xFFFFFFFF, $l16, $l18 - $t195, $l32, $l29);
F560::run($l0, ($l8 + 488) & 0xFFFFFFFF, $l26);
$t196 = __loadF64($l8 + 512);
$t197 = $l17 + $l50;
$l50 = $t196;
$l17 = $t197 + $l50;
$l18 = $l18 + $l50;
F409::run(($l8 + 592) & 0xFFFFFFFF, ($l8 + 488) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
F48::run(1174255896, 642);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 746);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 851);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 898);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1174255896, 522);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1174255896, 428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1174255896, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 409);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1174255896, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l13, 0);
} while (false);
F420::run($l0);
continue 1;
}
break;
}
break;
}
} while (false);
F48::run(1174255896, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F603::run($l37, $l36, $l35);
do {
$t198 = __loadI64($l8 + 664);
$t199 = ($t198 === 0);
if ($t199) { break 1; }
$t200 = __loadI6432U($l8 + 648);
F85::run($t200);
} while (false);
F476::run(0, 0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 704) & 0xFFFFFFFF;
}
}
