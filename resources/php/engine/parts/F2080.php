<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2080 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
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
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
$t0 = __loadF64($l2 + 576);
$l10 = $t0;
$l11 = (int)(($l7 > ($l10 + (0.0001))));
$t1 = ($l11 === 0);
if ($t1) { break 1; }
__storeF64($l2 + 576, $l7);
} while (false);
do {
$t2 = __loadI64($l2 + 272);
$l12 = $t2;
$t3 = ($l12 === 0);
if ($t3) { break 1; }
$l13 = __add64($l12, -1);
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
do {
do {
do {
$t4 = __loadI328U($l0 + 3660);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$l14 = ($l13 & 0xFFFFFFFF);
$t6 = __loadI32($l2 + 264);
$l15 = $t6;
do {
$t7 = __loadI64($l2 + 280);
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t9 = __loadI32($l9 + 800);
$l15 = $t9;
$t10 = __loadI64($l9 + 808);
$l12 = $t10;
$t11 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t11);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$t12 = F147::run(($l15 + (__mul32($l14, 104))) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l12 = $t12;
$t13 = __loadI64($l0 + 3088);
$l16 = $t13;
$t14 = !__ltu64($l12, $l16);
if ($t14) { break 5; }
$t15 = __loadI32($l0 + 3080);
$l15 = $t15;
do {
$t16 = __loadI64($l0 + 3096);
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l16);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F148::run(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$t18 = __loadI32($l9 + 800);
$l15 = $t18;
$t19 = __loadI64($l9 + 808);
$l16 = $t19;
$t20 = __loadI64($l9 + 816);
__storeI64($l0 + 3096, $t20);
__storeI64($l0 + 3088, $l16);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
$l14 = ($l12 & 0xFFFFFFFF);
$l15 = ($l15 + (__mul32($l14, 696))) & 0xFFFFFFFF;
__storeI328((($l15 + 643) & 0xFFFFFFFF), 0);
__storeI3216((($l15 + 641) & 0xFFFFFFFF), 0);
__storeI32((($l15 + 644) & 0xFFFFFFFF), $l3);
__storeI328((($l15 + 640) & 0xFFFFFFFF), 1);
F1097::run(($l9 + 632) & 0xFFFFFFFF, $l0, $l3);
$t21 = __loadI328U($l9 + 632);
$t22 = ($t21 !== 1);
if ($t22) { break 4; }
$t23 = __loadI64($l0 + 3088);
$l16 = $t23;
$t24 = __ltu64($l12, $l16);
if ($t24) { break 2; }
F48::run(1976400506, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t25 = __loadI328U($l0 + 3663);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
$t27 = __loadI328U($l0 + 3664);
$t28 = (($t27 & 1) === 0);
if ($t28) { break 1; }
$l14 = ($l13 & 0xFFFFFFFF);
$t29 = __loadI32($l2 + 264);
$l15 = $t29;
do {
$t30 = __loadI64($l2 + 280);
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t32 = __loadI32($l9 + 800);
$l15 = $t32;
$t33 = __loadI64($l9 + 808);
$l12 = $t33;
$t34 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t34);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$t35 = F147::run(($l15 + (__mul32($l14, 104))) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l12 = $t35;
$t36 = __loadI64($l0 + 3088);
$l16 = $t36;
$t37 = !__ltu64($l12, $l16);
if ($t37) { break 6; }
$t38 = __loadI32($l0 + 3080);
$l15 = $t38;
do {
$t39 = __loadI64($l0 + 3096);
$t40 = ($t39 !== 0);
if ($t40) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l16);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F148::run(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$t41 = __loadI32($l9 + 800);
$l15 = $t41;
$t42 = __loadI64($l9 + 808);
$l16 = $t42;
$t43 = __loadI64($l9 + 816);
__storeI64($l0 + 3096, $t43);
__storeI64($l0 + 3088, $l16);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
$l15 = ($l15 + (__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeI328((($l15 + 643) & 0xFFFFFFFF), 0);
__storeI3216((($l15 + 641) & 0xFFFFFFFF), 0);
__storeI32((($l15 + 644) & 0xFFFFFFFF), $l3);
__storeI328((($l15 + 640) & 0xFFFFFFFF), 1);
} while (false);
F1097::run(($l9 + 608) & 0xFFFFFFFF, $l0, $l3);
$t44 = __loadI328U($l9 + 608);
$t45 = ($t44 !== 1);
if ($t45) { break 3; }
$t46 = __loadI64($l2 + 272);
$l12 = $t46;
$t47 = !__ltu64($l13, $l12);
if ($t47) { break 7; }
$t48 = __loadF64($l9 + 616);
$l7 = $t48;
$t49 = __loadI32($l2 + 264);
$l15 = $t49;
$l14 = ($l13 & 0xFFFFFFFF);
do {
$t50 = __loadI64($l2 + 280);
$t51 = ($t50 !== 0);
if ($t51) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t52 = __loadI32($l9 + 800);
$l15 = $t52;
$t53 = __loadI64($l9 + 808);
$l12 = $t53;
$t54 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t54);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$t55 = F147::run(($l15 + (__mul32($l14, 104))) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$l12 = $t55;
$t56 = __loadI64($l0 + 3088);
$l16 = $t56;
$t57 = !__ltu64($l12, $l16);
if ($t57) { break 6; }
$t58 = __loadI32($l0 + 3080);
$l15 = $t58;
do {
$t59 = __loadI64($l0 + 3096);
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l16);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F148::run(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$t61 = __loadI32($l9 + 800);
$l15 = $t61;
$t62 = __loadI64($l9 + 808);
$l16 = $t62;
$t63 = __loadI64($l9 + 816);
__storeI64($l0 + 3096, $t63);
__storeI64($l0 + 3088, $l16);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
$l15 = ($l15 + (__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
break 2;
} while (false);
$t64 = __loadF64($l9 + 640);
$l7 = $t64;
$t65 = __loadI32($l0 + 3080);
$l15 = $t65;
do {
$t66 = __loadI64($l0 + 3096);
$t67 = ($t66 !== 0);
if ($t67) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l16);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F148::run(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$t68 = __loadI32($l9 + 800);
$l15 = $t68;
$t69 = __loadI64($l9 + 808);
$l12 = $t69;
$t70 = __loadI64($l9 + 816);
__storeI64($l0 + 3096, $t70);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
$l15 = ($l15 + (__mul32($l14, 696))) & 0xFFFFFFFF;
} while (false);
__storeF64((($l15 + 632) & 0xFFFFFFFF), $l7);
} while (false);
$t71 = __loadI328U($l2 + 696);
$t72 = __loadI328U($l0 + 3664);
__storeI328($l0 + 3664, ($t71 | $t72) & 1);
do {
$t73 = (($l4 & 255) === 18);
if ($t73) { break 1; }
$l17 = $l3;
break 35;
} while (false);
$t74 = __loadI64($l2 + 272);
$l12 = $t74;
$t75 = !__ltu64($l13, $l12);
if ($t75) { break 5; }
$t76 = __loadI32($l2 + 264);
$l18 = $t76;
$t77 = __loadI32($l2 + 648);
$l15 = $t77;
do {
$t78 = __loadI64($l2 + 280);
$t79 = ($t78 !== 0);
if ($t79) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l18);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t80 = __loadI32($l9 + 800);
$l18 = $t80;
$t81 = __loadI64($l9 + 808);
$l12 = $t81;
$t82 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t82);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l18);
} while (false);
$t83 = __loadI328U($l2 + 687);
$l19 = $t83;
__storeI64($l9 + 728, 0);
__storeI64($l9 + 736, 0);
__storeI64($l9 + 744, 0);
__storeI64($l9 + 751, 0);
$l14 = 0;
do {
$t84 = __loadI64($l0 + 1424);
$l17 = $l3;
$t85 = !__ltu64($l17, $t84);
if ($t85) { break 1; }
$t86 = __loadI32($l0 + 1416);
$t87 = __loadI32((($t86 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t87;
} while (false);
$t88 = __loadI64($l0 + 264);
$t89 = !__ltu64($l14, $t88);
if ($t89) { break 6; }
$t90 = __loadI32($l0 + 256);
$l20 = $t90;
do {
$t91 = F1989::run(($l0 + 1472) & 0xFFFFFFFF, $l3, 1238944);
$l12 = $t91;
$t92 = (($l12 & 255) !== 1);
if ($t92) { break 1; }
__storeI6432($l2 + 652, __shru64($l12, 32));
} while (false);
$t93 = __loadI32($l2 + 652);
$l21 = $t93;
$l22 = ($l21 + $l15) & 0xFFFFFFFF;
$t94 = (((int)((__s32($l15) < __s32(0)))) !== ((int)((__s32($l22) < __s32($l21)))));
if ($t94) { break 7; }
$l15 = ($l20 + (__mul32($l14, 3128))) & 0xFFFFFFFF;
$t95 = __loadI328U($l15 + 3068);
$l20 = $t95;
__storeI32($l2 + 652, $l22);
$t96 = __loadI328U($l15 + 3069);
$t97 = $t96;
if ($t97) { break 34; }
F548::run(($l9 + 488) & 0xFFFFFFFF, ($l0 + 744) & 0xFFFFFFFF, $l3);
$t98 = __loadI64($l0 + 264);
$t99 = __loadI64($l9 + 488);
$l12 = $t99;
$l14 = ((($l12 & 255) === 0)) ? $l14 : (((__shru64($l12, 32)) & 0xFFFFFFFF));
$t100 = !__ltu64($l14, $t98);
if ($t100) { break 8; }
$l23 = (int)(($l20 !== 4));
$l24 = $l19 & 255;
$t101 = __loadI32($l0 + 256);
$l25 = ($t101 + (__mul32($l14, 3128))) & 0xFFFFFFFF;
$t102 = __loadI328U($l25 + 3086);
$l26 = $t102;
$t103 = __loadI32($l25 + 1952);
$t104 = __loadI64((($l25 + 1960) & 0xFFFFFFFF));
$t105 = __loadI3216U($l25 + 3012);
$t106 = __loadI328U($l25 + 3049);
$t107 = F1102::run($l1, $t103, $t104, $t105, $t106, 100.0);
$l27 = $t107;
$t108 = __loadI32($l25 + 3028);
$l28 = $t108;
__storeI32($l9 + 1532, $l28);
$t109 = __loadI328U($l25 + 3103);
$l22 = $t109;
$t110 = __loadI328U($l25 + 3102);
$l29 = $t110;
$t111 = __loadF64($l25 + 2808);
$l7 = $t111;
$t112 = __loadI328U($l15 + 3104);
$l30 = $t112;
$l31 = ($l18 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t113 = __loadI32($l0 + 3080);
$t114 = __loadI64($l0 + 3088);
$l12 = $t114;
F413::run(($l9 + 1496) & 0xFFFFFFFF, $l31, ($l0 + 2000) & 0xFFFFFFFF, (($l12 === 0)) ? 1298624 : $t113, $l12);
$t115 = F117::run($l1, $l27, $l7);
$l32 = $t115;
$t116 = F118::run($l1, $l27, $l7);
$l33 = -$t116;
$t117 = F1103::run($l1, $l27, $l25);
$l34 = $t117;
$l14 = 0;
do {
$t118 = ($l27 < 14);
if ($t118) { break 1; }
$t119 = __loadI64($l1 + 32);
$l14 = (int)(__ltu64(((($l27 + 4294967282) & 0xFFFFFFFF)), $t119));
} while (false);
$l18 = ($l23) ? $l20 : $l19;
$l23 = (int)(($l24 === 21));
F140::run(($l9 + 472) & 0xFFFFFFFF, $l14, $l34, $l32, $l33);
$t120 = __loadF64($l9 + 472);
$l33 = $t120;
$l19 = ($l0 + 1752) & 0xFFFFFFFF;
$t121 = __loadI64($l0 + 3088);
$t122 = __loadI32($l0 + 256);
$t123 = __loadI64($l0 + 264);
$l12 = $t123;
F1336::run(($l9 + 456) & 0xFFFFFFFF, $l31, $l19, $t121, (($l12 === 0)) ? 1298624 : $t122, $l12, 0);
$t124 = __loadI64($l15 + 2016);
$l12 = $t124;
__storeI64($l9 + 1488, $l12);
$t125 = __loadI64($l15 + 2000);
__storeI64($l9 + 1472, $t125);
$t126 = __loadI64($l15 + 2008);
__storeI64($l9 + 1480, $t126);
$t127 = __loadF64($l9 + 1504);
$l35 = $t127;
$l33 = $l32 + ($l33 + $l35);
$t128 = __loadI64($l9 + 456);
$l16 = $t128;
$l24 = (int)(($l16 === 0));
$t129 = __loadF64($l9 + 464);
$l34 = $t129;
do {
do {
$t130 = ($l12 > 0);
if ($t130) { break 1; }
$t131 = ($l12 !== -5764607523034234880);
if ($t131) { break 2; }
} while (false);
F73::run(($l9 + 1472) & 0xFFFFFFFF);
} while (false);
$l14 = ($l23) ? $l20 : $l18;
$l34 = ($l24) ? $l33 : $l34;
do {
do {
do {
do {
do {
$t132 = $l26 & 1;
if ($t132) { break 1; }
$t133 = __loadI64($l9 + 1488);
$l12 = $t133;
$l36 = (__shru64($l12, 56)) & 31;
$t134 = __loadI64($l9 + 1480);
$l37 = $t134;
$t135 = (((($l12 < -6917529027641081856)) ? $l36 : $l37) !== 0);
if ($t135) { break 1; }
$t136 = (($l14 & 255) === 0);
if ($t136) { break 2; }
} while (false);
do {
$t137 = ($l16 !== 0);
if ($t137) { break 1; }
$t138 = __loadI328U((($l15 + 1488) & 0xFFFFFFFF));
$t139 = $t138;
if ($t139) { break 1; }
$t140 = __loadI32($l15 + 1952);
$t141 = __loadI64((($l15 + 1960) & 0xFFFFFFFF));
$t142 = __loadI3216U($l15 + 3012);
$t143 = __loadI328U($l15 + 3049);
$t144 = F1102::run($l1, $t140, $t141, $t142, $t143, 100.0);
$t145 = F1103::run($l1, $t144, $l15);
$l33 = $t145;
$t146 = __loadF64($l9 + 1520);
$l38 = $t146;
$t147 = (((int)(($l38 < $l33))) === 0);
if ($t147) { break 1; }
$t148 = __loadF64($l31 + 24);
__storeF64($l31 + 24, ($l33 - $l38) + $t148);
} while (false);
$t149 = $l26 & 1;
if ($t149) { break 2; }
$t150 = __loadI64($l9 + 1488);
$l12 = $t150;
$l36 = (__shru64($l12, 56)) & 31;
$t151 = __loadI64($l9 + 1480);
$l37 = $t151;
} while (false);
$l20 = ($l0 + 3080) & 0xFFFFFFFF;
$t152 = (((($l12 < -6917529027641081856)) ? $l36 : $l37) === 0);
if ($t152) { break 2; }
$t153 = __loadF64($l9 + 1512);
F1350::run(($l9 + 1424) & 0xFFFFFFFF, $l0, $l1, ($l9 + 1472) & 0xFFFFFFFF, $l7, $l28, (int)((($l30 & 255) !== 0)), $t153, $l34 - $l35, 0);
do {
$t154 = __loadI64($l9 + 1488);
$t155 = ($t154 < 1);
if ($t155) { break 1; }
F64::run(($l9 + 1472) & 0xFFFFFFFF);
} while (false);
$t156 = __loadI328U($l9 + 1424);
$t157 = ($t156 === 0);
if ($t157) { break 3; }
$t158 = __loadI64($l9 + 1448);
$l16 = $t158;
$t159 = __loadI64($l9 + 1440);
$l39 = $t159;
$t160 = __loadI32($l9 + 1432);
$l19 = $t160;
$t161 = F147::run($l31, $l20);
$l36 = $t161;
$l20 = __mul32((($l36 & 0xFFFFFFFF)), 696);
$l12 = $l39;
$l15 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t162 = ($l12 === 0);
if ($t162) { break 21; }
__copy($__bloodpdfEngineM, ($l9 + 800) & 0xFFFFFFFF, $l15, 624);
do {
$t163 = ($l16 !== 0);
if ($t163) { break 1; }
F1830::run(($l9 + 800) & 0xFFFFFFFF);
} while (false);
$t164 = __loadI64($l0 + 3088);
$l37 = $t164;
$t165 = !__ltu64($l36, $l37);
if ($t165) { break 13; }
$t166 = __loadI32($l0 + 3080);
$l14 = $t166;
do {
$t167 = __loadI64($l0 + 3096);
$t168 = ($t167 !== 0);
if ($t168) { break 1; }
__storeI64($l9 + 1768, 0);
__storeI64($l9 + 1760, $l37);
__storeI32($l9 + 1756, 0);
__storeI32($l9 + 1752, $l14);
F148::run(($l9 + 1752) & 0xFFFFFFFF, $l37, $l37, 2057787771);
$t169 = __loadI32($l9 + 1752);
$l14 = $t169;
$t170 = __loadI64($l9 + 1760);
$l37 = $t170;
$t171 = __loadI64($l9 + 1768);
__storeI64($l0 + 3096, $t171);
__storeI64($l0 + 3088, $l37);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l14);
} while (false);
$t172 = F74::run(((($l14 + $l20) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, 624, 2263002861);
__copy($__bloodpdfEngineM, $t172, ($l9 + 800) & 0xFFFFFFFF, 624);
$l12 = __add64($l12, -1);
$l15 = ($l15 + 624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t173 = __loadI64($l9 + 1488);
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F64::run(($l9 + 1472) & 0xFFFFFFFF);
} while (false);
$t175 = __loadI32($l0 + 3596);
$l15 = ($t175 + 1) & 0xFFFFFFFF;
$t176 = ($l15 === 0);
if ($t176) { break 13; }
$t177 = __loadI64($l0 + 3280);
$l12 = $t177;
__storeI32($l9 + 828, $l15);
__storeI32($l9 + 824, $l21);
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, 9);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, 1055183);
$l15 = ($l0 + 3272) & 0xFFFFFFFF;
F1688::run($l15, ($l9 + 800) & 0xFFFFFFFF);
$t178 = __loadI32($l25 + 2144);
$t179 = __loadI64($l25 + 2152);
$l16 = $t179;
F1124::run(($l9 + 312) & 0xFFFFFFFF, $l0, $l25, (($l16 === 0)) ? 1298624 : $t178, $l16, $l3);
$t180 = __loadI64($l9 + 328);
__storeI64($l9 + 776, $t180);
$t181 = __loadI64($l9 + 320);
__storeI64($l9 + 768, $t181);
$t182 = __loadI64($l9 + 312);
__storeI64($l9 + 760, $t182);
F1367::run($l15, $l12);
break 25;
} while (false);
$t183 = ($l12 < 1);
if ($t183) { break 1; }
F64::run(($l9 + 1472) & 0xFFFFFFFF);
} while (false);
do {
$t184 = (((($l14 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t184) { break 1; }
$l33 = \floor((($l32 * (1.3333333333333333)) + (0.5)));
$t185 = F152::run(1.0, \floor(((__fdiv($l33, (3.0))) + (0.5))));
$l32 = $t185;
$t186 = __loadF64($l9 + 1512);
$l38 = $t186;
$t187 = F147::run($l31, $l20);
$l12 = $t187;
$t188 = __loadI64($l0 + 3088);
$l16 = $t188;
$t189 = !__ltu64($l12, $l16);
if ($t189) { break 11; }
$l40 = (\floor((((($l7 * (1.3333333333333333)) * (0.625)) + (7.0)) + (0.5)))) * (0.75);
$t190 = $l40 + $l38;
$l38 = $l32 * (0.75);
$l7 = $l38 * (0.5);
$l40 = ($l30 & 255) ? ($t190 - $l7) : ($l7 - $l40);
$l32 = $l7 + (($l34 - $l35) - (((\floor((__fdiv($l33, (6.0))))) + $l32) * (0.75)));
$t191 = __loadI32($l0 + 3080);
$l15 = $t191;
$l20 = ($l12 & 0xFFFFFFFF);
do {
$t192 = __loadI64($l0 + 3096);
$t193 = ($t192 !== 0);
if ($t193) { break 1; }
__storeI64($l9 + 1768, 0);
__storeI64($l9 + 1760, $l16);
__storeI32($l9 + 1756, 0);
__storeI32($l9 + 1752, $l15);
F148::run(($l9 + 1752) & 0xFFFFFFFF, $l16, $l16, 2057787771);
$t194 = __loadI32($l9 + 1752);
$l15 = $t194;
$t195 = __loadI64($l9 + 1760);
$l12 = $t195;
$t196 = __loadI64($l9 + 1768);
__storeI64($l0 + 3096, $t196);
__storeI64($l0 + 3088, $l12);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l15);
} while (false);
F1362::run(((($l15 + (__mul32($l20, 696))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, $l14, $l40, $l32, $l7, $l38, $l28);
break 35;
} while (false);
do {
$t197 = __loadI64((($l15 + 2640) & 0xFFFFFFFF));
$l12 = $t197;
$t198 = __loadI64((($l15 + 2632) & 0xFFFFFFFF));
$l20 = (int)(($l12 < -6917529027641081856));
$l36 = ($l20) ? ((__shru64($l12, 56)) & 31) : $t198;
$t199 = ($l36 === 0);
if ($t199) { break 1; }
$t200 = __loadI32($l15 + 2624);
$l20 = ($l20) ? (($l15 + 2624) & 0xFFFFFFFF) : $t200;
$t201 = __loadI64($l0 + 1448);
$l12 = $t201;
$t202 = __loadI32($l0 + 1440);
$l15 = ((((__mul32((($l12 & 0xFFFFFFFF)), 120)) + ((($l12 === 0)) ? 1298624 : $t202)) & 0xFFFFFFFF) + 4294967176) & 0xFFFFFFFF;
$l18 = ($l36 & 0xFFFFFFFF);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t203 = ($l12 === 0);
if ($t203) { break 2; }
do {
do {
$t204 = __loadI64((($l15 + 16) & 0xFFFFFFFF));
$l16 = $t204;
$t205 = __loadI64((($l15 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l16 < -6917529027641081856));
$t206 = ((($l14) ? ((__shru64($l16, 56)) & 31) : $t205) !== $l36);
if ($t206) { break 1; }
$t207 = __loadI32($l15);
$t208 = F21::run(($l14) ? $l15 : $t207, $l20, $l18);
$t209 = ($t208 === 0);
if ($t209) { break 2; }
} while (false);
$l12 = __add64($l12, -1);
$l15 = ($l15 + 4294967176) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t210 = __loadI64((($l15 + 56) & 0xFFFFFFFF));
$l12 = $t210;
$t211 = ($l12 === 0);
if ($t211) { break 1; }
$l14 = ($l12 & 0xFFFFFFFF);
$t212 = __loadI64($l15 + 40);
$l16 = $t212;
$t213 = __loadI64($l15 + 32);
$l20 = (int)(($l16 < -6917529027641081856));
$l16 = __add64((($l20) ? ((__shru64($l16, 56)) & 31) : $t213), -5);
$t214 = __ltu64(5, $l16);
if ($t214) { break 3; }
$t215 = __loadI32($l15 + 24);
$l20 = ($l20) ? (($l15 + 24) & 0xFFFFFFFF) : $t215;
do {
do {
do {
do {
$t216 = ($l16 & 0xFFFFFFFF);
if ($t216 === 0) { break 1; } elseif ($t216 === 1) { break 6; } elseif ($t216 === 2) { break 4; } elseif ($t216 === 3) { break 2; } elseif ($t216 === 4) { break 7; } elseif ($t216 === 5) { break 3; } else { break 1; }
} while (false);
$t217 = __loadI6432U((($l20 + 1) & 0xFFFFFFFF));
$t218 = __loadI6432U($l20);
$t219 = ((($t217 << (32 & 63)) | $t218) !== 7234320770509859174);
if ($t219) { break 6; }
$t220 = (__s32($l21) < __s32(1));
if ($t220) { break 4; }
$t221 = (__s32($l21) > __s32($l14));
if ($t221) { break 4; }
$l14 = ($l21 + 4294967295) & 0xFFFFFFFF;
$t222 = !__ltu64($l14, $l12);
if ($t222) { break 20; }
$t223 = __loadI32($l15 + 48);
$l14 = ($t223 + (__mul32($l14, 24))) & 0xFFFFFFFF;
$t224 = __loadI64($l14);
__storeI64($l9 + 1584, $t224);
$t225 = __loadI64($l14 + 8);
__storeI64($l9 + 1592, $t225);
$t226 = __loadI64($l14 + 16);
$l12 = $t226;
__storeI64($l9 + 1600, $l12);
do {
$t227 = ($l12 > 0);
if ($t227) { break 1; }
$t228 = ($l12 !== -5764607523034234880);
if ($t228) { break 31; }
} while (false);
F73::run(($l9 + 1584) & 0xFFFFFFFF);
break 30;
} while (false);
$t229 = __loadI64($l20);
$t230 = ($t229 !== 7163375907957995891);
if ($t230) { break 5; }
$t231 = (__s32($l21) < __s32(1));
if ($t231) { break 3; }
$t232 = ($l14 === 0);
if ($t232) { break 20; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, 0);
__storeI64($l9 + 800, 0);
$l18 = ($l21 + 4294967295) & 0xFFFFFFFF;
$l21 = __divs32($l18, $l14);
$l20 = (($l21 | ((__s32($l21) >> (31 & 31)) & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
$l14 = ($l18 - (__mul32($l21, $l14))) & 0xFFFFFFFF;
$l36 = $l14;
$l18 = __mul32($l14, 24);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t233 = ($l20 === 0);
if ($t233) { break 2; }
$t234 = !__ltu64($l36, $l12);
if ($t234) { break 23; }
$t235 = __loadI32($l15 + 48);
$l14 = ($t235 + $l18) & 0xFFFFFFFF;
$t236 = __loadI32($l14);
$t237 = __loadI64($l14 + 16);
$l16 = $t237;
$l21 = (int)(($l16 < -6917529027641081856));
$t238 = __loadI64($l14 + 8);
F98::run(($l9 + 800) & 0xFFFFFFFF, ($l21) ? $l14 : $t236, ($l21) ? ((__shru64($l16, 56)) & 31) : $t238);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t239 = __loadI32($l9 + 800);
$l14 = $t239;
$t240 = __loadI64($l9 + 808);
$l12 = $t240;
F642::run(($l9 + 408) & 0xFFFFFFFF, (($l12 === 0)) ? 1298624 : $l14, $l12);
$t241 = __loadI64($l9 + 424);
__storeI64($l9 + 1600, $t241);
$t242 = __loadI64($l9 + 416);
__storeI64($l9 + 1592, $t242);
$t243 = __loadI64($l9 + 408);
__storeI64($l9 + 1584, $t243);
$t244 = __loadI64($l9 + 816);
$t245 = ($t244 === 0);
if ($t245) { break 29; }
F85::run($l14);
break 29;
} while (false);
$t246 = F21::run($l20, 1059909, 10);
$t247 = $t246;
if ($t247) { break 4; }
$t248 = (__s32($l21) < __s32(1));
if ($t248) { break 2; }
$t249 = (__s32($l14) < __s32(2));
if ($t249) { break 2; }
__storeI64($l9 + 1768, 0);
__storeI64($l9 + 1760, 0);
__storeI64($l9 + 1752, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t250 = (__s32($l21) < __s32(1));
if ($t250) { break 2; }
$l20 = ($l21 + 4294967295) & 0xFFFFFFFF;
$l21 = __divu($l20, $l14);
$l20 = ($l20 - (__mul32($l21, $l14))) & 0xFFFFFFFF;
$t251 = !__ltu64($l20, $l12);
if ($t251) { break 23; }
$t252 = __loadI32($l15 + 48);
$l20 = ($t252 + (__mul32($l20, 24))) & 0xFFFFFFFF;
$t253 = __loadI64($l20);
__storeI64($l9 + 1560, $t253);
$t254 = __loadI64($l20 + 8);
__storeI64($l9 + 1568, $t254);
$t255 = __loadI64($l20 + 16);
$l16 = $t255;
__storeI64($l9 + 1576, $l16);
do {
do {
$t256 = ($l16 > 0);
if ($t256) { break 1; }
$t257 = ($l16 !== -5764607523034234880);
if ($t257) { break 2; }
} while (false);
F73::run(($l9 + 1560) & 0xFFFFFFFF);
$t258 = __loadI64($l9 + 1576);
$l16 = $t258;
} while (false);
$t259 = __loadI32($l9 + 1560);
$t260 = __loadI32($l9 + 1564);
$t261 = __loadI64($l9 + 1568);
F346::run(($l9 + 1752) & 0xFFFFFFFF, $t259, $t260, $t261, $l16);
continue 1;
}
} while (false);
__storeI64($l9 + 1720, 0);
__storeI64($l9 + 1712, 0);
__storeI64($l9 + 1704, 0);
$t262 = __loadI64($l9 + 1760);
$l36 = $t262;
$t263 = __loadI32($l9 + 1752);
$l21 = $t263;
$l14 = ((((__mul32((($l36 & 0xFFFFFFFF)), 24)) + $l21) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$l12 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t264 = ($l12 === 0);
if ($t264) { break 2; }
$t265 = __loadI32($l14);
$t266 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l16 = $t266;
$l20 = (int)(($l16 < -6917529027641081856));
$t267 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
F98::run(($l9 + 1704) & 0xFFFFFFFF, ($l20) ? $l14 : $t265, ($l20) ? ((__shru64($l16, 56)) & 31) : $t267);
$l14 = ($l14 + 4294967272) & 0xFFFFFFFF;
$l12 = __add64($l12, -1);
continue 1;
}
} while (false);
$t268 = __loadI64($l9 + 1768);
F347::run($l21, $l36, $t268);
$t269 = __loadI32($l9 + 1704);
$l14 = $t269;
$t270 = __loadI64($l9 + 1712);
$l12 = $t270;
F642::run(($l9 + 432) & 0xFFFFFFFF, (($l12 === 0)) ? 1298624 : $l14, $l12);
$t271 = __loadI64($l9 + 448);
__storeI64($l9 + 1600, $t271);
$t272 = __loadI64($l9 + 440);
__storeI64($l9 + 1592, $t272);
$t273 = __loadI64($l9 + 432);
__storeI64($l9 + 1584, $t273);
$t274 = __loadI64($l9 + 1720);
$t275 = ($t274 === 0);
if ($t275) { break 28; }
F85::run($l14);
break 28;
} while (false);
$t276 = __loadI6432U((($l20 + 3) & 0xFFFFFFFF));
$t277 = __loadI6432U($l20);
$t278 = ((($t276 << (32 & 63)) | $t277) !== 7163382462128420206);
if ($t278) { break 3; }
$t279 = (__s32($l14) >= __s32(2));
if ($t279) { break 4; }
} while (false);
__storeI64($l9 + 728, 0);
__storeI64($l9 + 736, 0);
__storeI64($l9 + 744, 0);
__storeI64($l9 + 751, 0);
F1648::run(($l9 + 360) & 0xFFFFFFFF, 4, $l21);
$t280 = __loadI64($l9 + 376);
__storeI64($l9 + 776, $t280);
$t281 = __loadI64($l9 + 368);
__storeI64($l9 + 768, $t281);
$t282 = __loadI64($l9 + 360);
__storeI64($l9 + 760, $t282);
break 27;
} while (false);
$t283 = __loadI6432U((($l20 + 2) & 0xFFFFFFFF));
$t284 = __loadI6432U($l20);
$t285 = ((($t283 << (32 & 63)) | $t284) === 7163375856585505123);
if ($t285) { break 24; }
} while (false);
$l20 = ($l21 + 4294967295) & 0xFFFFFFFF;
$t286 = (__s32($l20) < __s32($l21));
if ($t286) { break 22; }
F45::run(1377990126, 303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t287 = (__s32($l21) > __s32(4294967295));
if ($t287) { break 1; }
$t288 = ($l21 === 2147483648);
if ($t288) { break 18; }
$l20 = (0 - $l21) & 0xFFFFFFFF;
break 21;
} while (false);
$l20 = $l21;
$t289 = $l21;
if ($t289) { break 20; }
$t290 = __loadI32($l15 + 48);
$l14 = $t290;
$t291 = __loadI64($l14);
__storeI64($l9 + 1584, $t291);
$t292 = __loadI64($l14 + 8);
__storeI64($l9 + 1592, $t292);
$t293 = __loadI64($l14 + 16);
$l12 = $t293;
__storeI64($l9 + 1600, $l12);
do {
$t294 = ($l12 > 0);
if ($t294) { break 1; }
$t295 = ($l12 !== -5764607523034234880);
if ($t295) { break 24; }
} while (false);
F73::run(($l9 + 1584) & 0xFFFFFFFF);
break 23;
} while (false);
$t296 = (($l14 & 255) === 20);
if ($t296) { break 18; }
F1648::run(($l9 + 336) & 0xFFFFFFFF, $l14, $l21);
$t297 = __loadI64($l9 + 352);
__storeI64($l9 + 776, $t297);
$t298 = __loadI64($l9 + 344);
__storeI64($l9 + 768, $t298);
$t299 = __loadI64($l9 + 336);
__storeI64($l9 + 760, $t299);
break 23;
} while (false);
F48::run(1976400506, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1028893885, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1028893885, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1377990126, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1377990126, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1377990126, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1377990126, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t300 = __loadI64(0 + 1298392);
$l12 = $t300;
$l36 = $l12 & 4294967295;
__storeI64(0 + 1298392, ((($l36 === 4294967295)) ? 4294967295 : (__add64($l36, 1))) | ($l12 & -4294967296));
F352::run($l19, ($l19) ? ((($l16 === 0)) ? $l39 : 0) : $l39, $l16);
__storeI6432(0 + 1298392, $l12);
break 17;
} while (false);
$t301 = __loadI64($l15 + 1992);
$l12 = $t301;
__storeI64($l9 + 776, $l12);
$t302 = __loadI64($l15 + 1984);
__storeI64($l9 + 768, $t302);
$t303 = __loadI64($l15 + 1976);
__storeI64($l9 + 760, $t303);
do {
$t304 = ($l12 > 0);
if ($t304) { break 1; }
$t305 = ($l12 !== -5764607523034234880);
if ($t305) { break 6; }
} while (false);
F73::run(($l9 + 760) & 0xFFFFFFFF);
break 5;
} while (false);
__storeI64($l9 + 1696, 0);
__storeI64($l9 + 1688, 0);
__storeI64($l9 + 1680, 0);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t306 = (__s32($l20) < __s32(1));
if ($t306) { break 2; }
$l18 = __divu($l20, $l14);
$l20 = ($l20 - (__mul32($l18, $l14))) & 0xFFFFFFFF;
$t307 = !__ltu64($l20, $l12);
if ($t307) { break 3; }
$t308 = __loadI32($l15 + 48);
$l20 = ($t308 + (__mul32($l20, 24))) & 0xFFFFFFFF;
$t309 = __loadI64($l20);
__storeI64($l9 + 1536, $t309);
$t310 = __loadI64($l20 + 8);
__storeI64($l9 + 1544, $t310);
$t311 = __loadI64($l20 + 16);
$l16 = $t311;
__storeI64($l9 + 1552, $l16);
do {
do {
$t312 = ($l16 > 0);
if ($t312) { break 1; }
$t313 = ($l16 !== -5764607523034234880);
if ($t313) { break 2; }
} while (false);
F73::run(($l9 + 1536) & 0xFFFFFFFF);
$t314 = __loadI64($l9 + 1552);
$l16 = $t314;
} while (false);
$t315 = __loadI32($l9 + 1536);
$t316 = __loadI32($l9 + 1540);
$t317 = __loadI64($l9 + 1544);
F346::run(($l9 + 1680) & 0xFFFFFFFF, $t315, $t316, $t317, $l16);
$l20 = $l18;
continue 1;
}
} while (false);
__storeI64($l9 + 1672, 0);
__storeI64($l9 + 1664, 0);
__storeI64($l9 + 1656, 0);
do {
$t318 = (__s32($l21) > __s32(4294967295));
if ($t318) { break 1; }
F99::run(($l9 + 1656) & 0xFFFFFFFF, 45);
} while (false);
$t319 = __loadI64($l9 + 1688);
$l36 = $t319;
$t320 = __loadI32($l9 + 1680);
$l21 = $t320;
$l14 = ((((__mul32((($l36 & 0xFFFFFFFF)), 24)) + $l21) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$l12 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t321 = ($l12 === 0);
if ($t321) { break 2; }
$t322 = __loadI32($l14);
$t323 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l16 = $t323;
$l20 = (int)(($l16 < -6917529027641081856));
$t324 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
F98::run(($l9 + 1656) & 0xFFFFFFFF, ($l20) ? $l14 : $t322, ($l20) ? ((__shru64($l16, 56)) & 31) : $t324);
$l14 = ($l14 + 4294967272) & 0xFFFFFFFF;
$l12 = __add64($l12, -1);
continue 1;
}
} while (false);
$t325 = __loadI64($l9 + 1696);
F347::run($l21, $l36, $t325);
$t326 = __loadI32($l9 + 1656);
$l14 = $t326;
$t327 = __loadI64($l9 + 1664);
$l12 = $t327;
F642::run(($l9 + 384) & 0xFFFFFFFF, (($l12 === 0)) ? 1298624 : $l14, $l12);
$t328 = __loadI64($l9 + 400);
__storeI64($l9 + 1600, $t328);
$t329 = __loadI64($l9 + 392);
__storeI64($l9 + 1592, $t329);
$t330 = __loadI64($l9 + 384);
__storeI64($l9 + 1584, $t330);
$t331 = __loadI64($l9 + 1672);
$t332 = ($t331 === 0);
if ($t332) { break 4; }
F85::run($l14);
break 4;
} while (false);
F48::run(1377990126, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t333 = ($l14 === 0);
if ($t333) { break 1; }
do {
$t334 = ($l20 !== 2147483648);
if ($t334) { break 1; }
$t335 = ($l14 === 4294967295);
if ($t335) { break 3; }
} while (false);
$l21 = __rems32($l20, $l14);
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
$t336 = (((int)((__s32($l14) < __s32(0)))) !== ((int)((__s32($l20) < __s32($l21)))));
if ($t336) { break 3; }
do {
$t337 = ($l14 !== 4294967295);
if ($t337) { break 1; }
$t338 = ($l20 === 2147483648);
if ($t338) { break 5; }
} while (false);
$l14 = __rems32($l20, $l14);
$t339 = !__ltu64((__s32($l14)), $l12);
if ($t339) { break 5; }
$t340 = __loadI32($l15 + 48);
$l14 = ($t340 + (__mul32($l14, 24))) & 0xFFFFFFFF;
$t341 = __loadI64($l14);
__storeI64($l9 + 1584, $t341);
$t342 = __loadI64($l14 + 8);
__storeI64($l9 + 1592, $t342);
$t343 = __loadI64($l14 + 16);
$l12 = $t343;
__storeI64($l9 + 1600, $l12);
do {
$t344 = ($l12 > 0);
if ($t344) { break 1; }
$t345 = ($l12 !== -5764607523034234880);
if ($t345) { break 8; }
} while (false);
F73::run(($l9 + 1584) & 0xFFFFFFFF);
break 7;
} while (false);
F46::run(1377990126, 302);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 302);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1377990126, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l20 = ($l21 + 4294967295) & 0xFFFFFFFF;
$t346 = (__s32($l20) >= __s32($l21));
if ($t346) { break 8; }
$t347 = ($l14 === 0);
if ($t347) { break 7; }
do {
$t348 = ($l20 !== 2147483648);
if ($t348) { break 1; }
$t349 = ($l14 === 4294967295);
if ($t349) { break 7; }
} while (false);
$l21 = __rems32($l20, $l14);
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
$t350 = (((int)((__s32($l14) < __s32(0)))) !== ((int)((__s32($l20) < __s32($l21)))));
if ($t350) { break 5; }
do {
$t351 = ($l14 !== 4294967295);
if ($t351) { break 1; }
$t352 = ($l20 === 2147483648);
if ($t352) { break 5; }
} while (false);
$l14 = __rems32($l20, $l14);
$t353 = !__ltu64((__s32($l14)), $l12);
if ($t353) { break 3; }
$t354 = __loadI32($l15 + 48);
$l14 = ($t354 + (__mul32($l14, 24))) & 0xFFFFFFFF;
$t355 = __loadI64($l14);
__storeI64($l9 + 1584, $t355);
$t356 = __loadI64($l14 + 8);
__storeI64($l9 + 1592, $t356);
$t357 = __loadI64($l14 + 16);
$l12 = $t357;
__storeI64($l9 + 1600, $l12);
do {
$t358 = ($l12 > 0);
if ($t358) { break 1; }
$t359 = ($l12 !== -5764607523034234880);
if ($t359) { break 2; }
} while (false);
F73::run(($l9 + 1584) & 0xFFFFFFFF);
} while (false);
$t360 = __loadI64($l9 + 1600);
__storeI64($l9 + 1648, $t360);
$t361 = __loadI64($l9 + 1592);
__storeI64($l9 + 1640, $t361);
$t362 = __loadI64($l9 + 1584);
__storeI64($l9 + 1632, $t362);
__storeI64($l9 + 1612, 0);
__storeI32($l9 + 1608, 1097345);
__storeI64($l9 + 1620, 0);
__storeI32($l9 + 1628, 0);
F193::run(($l15 + 72) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
F193::run(($l9 + 1632) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
do {
$t363 = __loadI64($l9 + 1648);
$t364 = ($t363 < 1);
if ($t364) { break 1; }
F64::run(($l9 + 1632) & 0xFFFFFFFF);
} while (false);
F193::run(($l15 + 96) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
$t365 = __loadI64($l9 + 1616);
$l12 = $t365;
__storeI64($l9 + 743, $l12);
$t366 = __loadI64($l9 + 1624);
$l16 = $t366;
__storeI64($l9 + 751, $l16);
$t367 = __loadI64($l9 + 1608);
$l36 = $t367;
__storeI64($l9 + 735, $l36);
__storeI64($l9 + 760, $l36);
__storeI64($l9 + 768, $l12);
__storeI64($l9 + 776, $l16);
__storeI64($l9 + 744, 0);
__storeI64($l9 + 728, 0);
__storeI64($l9 + 736, 0);
__storeI64($l9 + 751, 0);
} while (false);
$t368 = __loadI64($l9 + 776);
$l12 = $t368;
__storeI64($l9 + 1672, $l12);
$t369 = __loadI64($l9 + 768);
$l16 = $t369;
__storeI64($l9 + 1664, $l16);
$t370 = __loadI64($l9 + 760);
__storeI64($l9 + 1656, $t370);
do {
do {
$t371 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l16) === 0);
if ($t371) { break 1; }
$t372 = (($l30 & 255) === 0);
if ($t372) { break 9; }
$t373 = F832::run(($l9 + 760) & 0xFFFFFFFF, 1244208);
$l24 = $t373 & $l26;
$t374 = $l26 & 1;
if ($t374) { break 2; }
$t375 = F832::run(($l9 + 760) & 0xFFFFFFFF, 1222984);
$t376 = (($t375 & 1) === 0);
if ($t376) { break 2; }
$t377 = __loadI64($l9 + 1672);
$l12 = $t377;
$l16 = __shru64($l12, 56);
$t378 = __loadI64($l9 + 1664);
$l36 = $t378;
$l15 = (int)(($l12 < -6917529027641081856));
$t379 = __ltu64((($l15) ? ($l16 & 30) : $l36), 2);
if ($t379) { break 2; }
__storeI32($l9 + 1564, 0);
__storeI64($l9 + 1576, (($l12 === 0)) ? 0 : -5764607523034234880);
$t380 = __loadI32($l9 + 1656);
__storeI32($l9 + 1560, ($l15) ? (($l9 + 1656) & 0xFFFFFFFF) : $t380);
$l12 = ($l15) ? ($l16 & 31) : $l36;
__storeI64($l9 + 1568, $l12);
F524::run(($l9 + 288) & 0xFFFFFFFF, ($l9 + 1560) & 0xFFFFFFFF, 0, __add64($l12, -2), 1, 2057787771);
__storeI64($l9 + 1768, 0);
__storeI32($l9 + 1756, 0);
__storeI32($l9 + 1752, 1088615);
$t381 = __loadI64($l9 + 304);
__storeI64($l9 + 816, $t381);
$t382 = __loadI64($l9 + 296);
__storeI64($l9 + 808, $t382);
$t383 = __loadI64($l9 + 288);
__storeI64($l9 + 800, $t383);
__storeI64($l9 + 1760, 1);
F193::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 1752) & 0xFFFFFFFF);
do {
$t384 = __loadI64($l9 + 1672);
$t385 = ($t384 < 1);
if ($t385) { break 1; }
F64::run(($l9 + 1656) & 0xFFFFFFFF);
} while (false);
$t386 = __loadI64($l9 + 1768);
$l12 = $t386;
$t387 = __loadI64($l9 + 1760);
$l16 = $t387;
$t388 = __loadI32($l9 + 1756);
$l15 = $t388;
$t389 = __loadI32($l9 + 1752);
$l14 = $t389;
break 12;
} while (false);
$t390 = __loadI64($l9 + 1672);
$t391 = ($t390 < 1);
if ($t391) { break 12; }
F64::run(($l9 + 1656) & 0xFFFFFFFF);
break 12;
} while (false);
F950::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 760) & 0xFFFFFFFF);
do {
$t392 = __loadI64($l9 + 808);
$l16 = $t392;
$t393 = ($l16 !== 0);
if ($t393) { break 1; }
$l14 = 1097345;
$t394 = __loadI64($l9 + 816);
$t395 = ($t394 === 0);
if ($t395) { break 9; }
$t396 = __loadI6432U($l9 + 800);
F85::run($t396);
break 9;
} while (false);
$t397 = __loadI32($l9 + 800);
$l18 = $t397;
F1778::run(($l9 + 1752) & 0xFFFFFFFF, $l18, $l16, 1);
$t398 = __loadI64($l9 + 1672);
$l12 = $t398;
$t399 = __loadI64($l9 + 1664);
F97::run(($l9 + 1728) & 0xFFFFFFFF, (($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t399);
$l20 = ($l18 + 4) & 0xFFFFFFFF;
$t400 = __loadI32($l9 + 1752);
$l23 = $t400;
$t401 = __loadI64($l9 + 1760);
$l41 = $t401;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t402 = ($l12 === $l41);
if ($t402) { break 1; }
$l42 = __add64($l12, 1);
$l15 = ($l23 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t403 = __loadI64($l15 + 8);
$l36 = $t403;
$t404 = __loadI64($l15);
$l37 = $t404;
do {
do {
do {
do {
do {
do {
$t405 = __loadI328U($l15 + 16);
$t406 = $t405 & 1;
if ($t406) { break 1; }
$l12 = __sub64($l36, $l37);
$l12 = (__ltu64($l36, $l12)) ? 0 : $l12;
$l36 = __sub64($l16, $l37);
$l36 = (__ltu64($l16, $l36)) ? 0 : $l36;
$l15 = ($l18 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t407 = ($l12 === 0);
if ($t407) { break 9; }
$t408 = ($l36 === 0);
if ($t408) { break 3; }
$t409 = __loadI32($l15);
F953::run(($l9 + 1728) & 0xFFFFFFFF, $t409);
$l12 = __add64($l12, -1);
$l36 = __add64($l36, -1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l9 + 1720, 0);
__storeI64($l9 + 1712, 0);
__storeI64($l9 + 1704, 0);
__storeI64($l9 + 1680, 0);
__storeI64($l9 + 1688, 0);
__storeI64($l9 + 1696, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t410 = !__ltu64($l37, $l36);
if ($t410) { break 2; }
$l12 = __add64($l37, 1);
$l15 = ($l20 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t411 = ($l36 !== $l12);
if ($t411) { break 1; }
$l12 = $l36;
break 3;
} while (false);
$t412 = !__ltu64($l12, $l16);
if ($t412) { break 6; }
$l12 = __add64($l12, 1);
$t413 = __loadI32($l15);
$l14 = $t413;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$t414 = F80::run($l14);
$t415 = $t414 & 1;
if ($t415) { continue 1; }
break;
}
$l12 = __add64($l12, -1);
} while (false);
F755::run(($l9 + 1704) & 0xFFFFFFFF, $l37);
F755::run(($l9 + 1680) & 0xFFFFFFFF, $l12);
$l37 = $l12;
continue 1;
}
} while (false);
$t416 = __loadI64($l9 + 1712);
$l37 = $t416;
$l43 = __add64($l37, -1);
$t417 = __loadI32($l9 + 1680);
$l26 = $t417;
$t418 = __loadI64($l9 + 1688);
$l44 = $t418;
$t419 = __loadI32($l9 + 1704);
$l21 = $t419;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t420 = ($l37 === 0);
if ($t420) { break 2; }
$t421 = !__ltu64($l43, $l44);
if ($t421) { break 5; }
$l37 = __add64($l37, -1);
$l15 = ((($l37 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t422 = __loadI64((($l21 + $l15) & 0xFFFFFFFF));
$l39 = $t422;
$t423 = !__ltu64($l39, $l16);
if ($t423) { break 6; }
$t424 = __loadI64((($l26 + $l15) & 0xFFFFFFFF));
$l36 = $t424;
$l12 = __add64($l39, 1);
$l14 = ((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l15 = ($l20 + $l14) & 0xFFFFFFFF;
$t425 = __loadI32((($l18 + $l14) & 0xFFFFFFFF));
$t426 = F1258::run($t425);
$l14 = $t426;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F953::run(($l9 + 1728) & 0xFFFFFFFF, $l14);
$t427 = !__ltu64($l12, $l36);
if ($t427) { continue 2; }
$t428 = ($l16 === $l12);
if ($t428) { break 8; }
$l12 = __add64($l12, 1);
$t429 = __loadI32($l15);
$l14 = $t429;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
do {
$t430 = __loadI64($l9 + 1696);
$t431 = ($t430 === 0);
if ($t431) { break 1; }
F85::run($l26);
} while (false);
$l12 = $l42;
$t432 = __loadI64($l9 + 1720);
$t433 = ($t432 === 0);
if ($t433) { continue 8; }
F85::run($l21);
break 7;
} while (false);
F48::run(747718083, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(747718083, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(747718083, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(747718083, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(747718083, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t434 = __loadI64($l9 + 1768);
$t435 = ($t434 === 0);
if ($t435) { break 1; }
F85::run($l23);
} while (false);
do {
$t436 = __loadI64($l9 + 816);
$t437 = ($t436 === 0);
if ($t437) { break 1; }
F85::run($l18);
} while (false);
F267::run(($l9 + 264) & 0xFFFFFFFF, ($l9 + 1728) & 0xFFFFFFFF);
$t438 = __loadI64($l9 + 280);
$l12 = $t438;
$t439 = __loadI64($l9 + 272);
$l16 = $t439;
$t440 = __loadI32($l9 + 264);
$l14 = $t440;
break 11;
} while (false);
$l12 = $l42;
continue 1;
}
} while (false);
F48::run(1377990126, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1377990126, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1377990126, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = 0;
$t441 = __loadI64($l9 + 1672);
$l12 = $t441;
$t442 = __loadI64($l9 + 1664);
$l16 = $t442;
$t443 = __loadI32($l9 + 1660);
$l15 = $t443;
$t444 = __loadI32($l9 + 1656);
$l14 = $t444;
break 3;
} while (false);
$l16 = 0;
$l12 = 0;
} while (false);
$l15 = 0;
$t445 = __loadI64($l9 + 1672);
$t446 = ($t445 < 1);
if ($t446) { break 1; }
F64::run(($l9 + 1656) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 1720, $l12);
__storeI64($l9 + 1712, $l16);
__storeI32($l9 + 1708, $l15);
__storeI32($l9 + 1704, $l14);
__storeI64($l9 + 1680, 0);
__storeI64($l9 + 1688, 0);
__storeI64($l9 + 1696, 0);
__storeI64($l9 + 1632, 0);
__storeI64($l9 + 1640, 0);
__storeI64($l9 + 1648, 0);
$t447 = __loadF64($l25 + 2824);
$l32 = $t447;
do {
do {
do {
do {
do {
do {
$t448 = F1340::run($l1, $l27, ($l9 + 1704) & 0xFFFFFFFF);
$t449 = (($t448 & 1) === 0);
if ($t449) { break 1; }
F133::run(($l9 + 1680) & 0xFFFFFFFF, $l27);
$t450 = __loadI64($l9 + 1720);
__storeI64($l9 + 1624, $t450);
$t451 = __loadI64($l9 + 1712);
__storeI64($l9 + 1616, $t451);
$t452 = __loadI64($l9 + 1704);
__storeI64($l9 + 1608, $t452);
$t453 = F74::run(($l9 + 1632) & 0xFFFFFFFF, 24, 2057787771);
$l15 = $t453;
$t454 = __loadI64($l9 + 1624);
__storeI64($l15 + 16, $t454);
$t455 = __loadI64($l9 + 1616);
__storeI64($l15 + 8, $t455);
$t456 = __loadI64($l9 + 1608);
__storeI64($l15, $t456);
break 2;
} while (false);
$t457 = __loadI64($l9 + 1720);
$l12 = $t457;
$t458 = __loadI64($l9 + 1712);
$l37 = (($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t458;
$l20 = ($l25 + 1960) & 0xFFFFFFFF;
$l36 = 0;
$l15 = 4294967295;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t459 = !__ltu64($l12, $l37);
if ($t459) { break 2; }
F120::run(($l9 + 784) & 0xFFFFFFFF, ($l9 + 1704) & 0xFFFFFFFF, $l12);
$t460 = __loadI64($l9 + 792);
$l16 = $t460;
$t461 = __loadI32($l25 + 1952);
$t462 = __loadI64($l20);
$t463 = __loadI3216U($l25 + 3012);
$t464 = __loadI328U($l25 + 3049);
$t465 = __loadI32($l9 + 784);
$t466 = F1149::run($l1, $l27, $t461, $t462, $t463, $t464, $t465);
$l14 = $t466;
do {
do {
$t467 = ($l15 === 4294967295);
if ($t467) { break 1; }
do {
$t468 = ($l14 !== $l15);
if ($t468) { break 1; }
$l14 = $l15;
break 3;
} while (false);
F133::run(($l9 + 1680) & 0xFFFFFFFF, $l15);
__storeI32($l9 + 1540, 0);
$t469 = __loadI64($l9 + 1720);
$l39 = $t469;
__storeI64($l9 + 1552, (($l39 === 0)) ? 0 : -5764607523034234880);
$t470 = __loadI32($l9 + 1704);
$l15 = (int)(($l39 < -6917529027641081856));
__storeI32($l9 + 1536, ($l15) ? (($l9 + 1704) & 0xFFFFFFFF) : $t470);
$t471 = __loadI64($l9 + 1712);
__storeI64($l9 + 1544, ($l15) ? ((__shru64($l39, 56)) & 31) : $t471);
F524::run(($l9 + 216) & 0xFFFFFFFF, ($l9 + 1536) & 0xFFFFFFFF, $l36, $l12, 0, 2057787771);
$t472 = __loadI64($l9 + 216);
$l39 = $t472;
__storeI64($l9 + 1608, $l39);
$t473 = __loadI64($l9 + 232);
$l36 = $t473;
__storeI64($l9 + 1624, $l36);
$t474 = __loadI64($l9 + 224);
$l43 = $t474;
__storeI64($l9 + 1616, $l43);
__storeI64($l9 + 720, $l36);
__storeI64($l9 + 704, $l39);
__storeI64($l9 + 712, $l43);
do {
do {
$t475 = ($l36 > 0);
if ($t475) { break 1; }
$t476 = ($l36 !== -5764607523034234880);
if ($t476) { break 2; }
} while (false);
F73::run(($l9 + 704) & 0xFFFFFFFF);
} while (false);
do {
$t477 = ($l36 < 1);
if ($t477) { break 1; }
F64::run(($l9 + 1608) & 0xFFFFFFFF);
} while (false);
$t478 = __loadI32($l9 + 704);
$t479 = __loadI32($l9 + 708);
$t480 = __loadI64($l9 + 712);
$t481 = __loadI64($l9 + 720);
F346::run(($l9 + 1632) & 0xFFFFFFFF, $t478, $t479, $t480, $t481);
} while (false);
$l36 = $l12;
} while (false);
$l16 = __add64($l12, $l16);
$t482 = __ltu64($l16, $l12);
if ($t482) { break 4; }
$l15 = $l14;
$l12 = $l16;
continue 1;
}
} while (false);
do {
do {
$t483 = ($l15 === 4294967295);
if ($t483) { break 1; }
$t484 = !__ltu64($l36, $l37);
if ($t484) { break 2; }
F133::run(($l9 + 1680) & 0xFFFFFFFF, $l15);
__storeI32($l9 + 684, 0);
$t485 = __loadI64($l9 + 1720);
$l12 = $t485;
__storeI64($l9 + 696, (($l12 === 0)) ? 0 : -5764607523034234880);
$t486 = __loadI32($l9 + 1704);
$l15 = (int)(($l12 < -6917529027641081856));
__storeI32($l9 + 680, ($l15) ? (($l9 + 1704) & 0xFFFFFFFF) : $t486);
$t487 = __loadI64($l9 + 1712);
__storeI64($l9 + 688, ($l15) ? ((__shru64($l12, 56)) & 31) : $t487);
F524::run(($l9 + 240) & 0xFFFFFFFF, ($l9 + 680) & 0xFFFFFFFF, $l36, $l37, 0, 2057787771);
$t488 = __loadI64($l9 + 240);
$l16 = $t488;
__storeI64($l9 + 1584, $l16);
$t489 = __loadI64($l9 + 256);
$l12 = $t489;
__storeI64($l9 + 1600, $l12);
$t490 = __loadI64($l9 + 248);
$l36 = $t490;
__storeI64($l9 + 1592, $l36);
__storeI64($l9 + 672, $l12);
__storeI64($l9 + 656, $l16);
__storeI64($l9 + 664, $l36);
do {
do {
$t491 = ($l12 > 0);
if ($t491) { break 1; }
$t492 = ($l12 !== -5764607523034234880);
if ($t492) { break 2; }
} while (false);
F73::run(($l9 + 656) & 0xFFFFFFFF);
} while (false);
do {
$t493 = ($l12 < 1);
if ($t493) { break 1; }
F64::run(($l9 + 1584) & 0xFFFFFFFF);
} while (false);
do {
$t494 = __loadI64($l9 + 1720);
$t495 = ($t494 < 1);
if ($t495) { break 1; }
F64::run(($l9 + 1704) & 0xFFFFFFFF);
} while (false);
$t496 = __loadI32($l9 + 656);
$t497 = __loadI32($l9 + 660);
$t498 = __loadI64($l9 + 664);
$t499 = __loadI64($l9 + 672);
F346::run(($l9 + 1632) & 0xFFFFFFFF, $t496, $t497, $t498, $t499);
break 3;
} while (false);
$t500 = __loadI64($l9 + 1720);
$t501 = ($t500 < 1);
if ($t501) { break 2; }
F64::run(($l9 + 1704) & 0xFFFFFFFF);
break 2;
} while (false);
$t502 = __loadI64($l9 + 1720);
$t503 = ($t502 < 1);
if ($t503) { break 1; }
F64::run(($l9 + 1704) & 0xFFFFFFFF);
} while (false);
$l33 = 0.0;
$l12 = 0;
$t504 = __loadI64($l9 + 1688);
$l37 = $t504;
$t505 = __loadI64($l9 + 1640);
$l36 = $t505;
$t506 = __loadI32($l9 + 1680);
$l26 = $t506;
$l15 = $l26;
$t507 = __loadI32($l9 + 1632);
$l21 = $t507;
$l14 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t508 = ($l36 === $l12);
if ($t508) { break 2; }
$t509 = ($l37 === $l12);
if ($t509) { break 4; }
$t510 = __loadI32($l15);
$t511 = F1113::run($l1, $t510, $l14, $l7, $l32, $l29, $l22);
$l33 = $l33 + $t511;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = ($l14 + 24) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$t512 = (($l30 & 255) === 0);
if ($t512) { break 3; }
do {
$t513 = $l24 & 1;
if ($t513) { break 1; }
$t514 = F1113::run($l1, $l27, 1244208, $l7, $l32, 0, 0);
$t515 = __loadF64($l9 + 1496);
$t516 = __loadF64($l9 + 1512);
$l33 = $t514 + ($t515 + $t516);
break 5;
} while (false);
$t517 = __loadF64($l9 + 1496);
$t518 = __loadF64($l9 + 1512);
$l33 = $t517 + $t518;
break 4;
} while (false);
F45::run(1028893885, 565);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1028893885, 604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t519 = __loadF64($l9 + 1496);
$l33 = $t519 - $l33;
} while (false);
$t520 = __loadI3216U($l31 + 100);
$l18 = $t520;
$l12 = $l18 & 65535;
$t521 = __loadI6432U($l31 + 96);
$l16 = $t521;
$t522 = __loadI64($l0 + 1968);
$l39 = $t522;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t523 = ($l12 === 0);
if ($t523) { break 2; }
$t524 = F1086::run($l19, $l16);
$l12 = __add64($l12, -1);
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
$l27 = ($l39 & 0xFFFFFFFF);
$l12 = 0;
$l25 = __mul32($l3, 28);
$l15 = $l26;
$l14 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t525 = ($l36 === $l12);
if ($t525) { break 1; }
$t526 = ($l37 !== $l12);
if ($t526) { break 2; }
F48::run(1028893885, 679);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t527 = __loadI64($l9 + 1696);
$t528 = ($t527 === 0);
if ($t528) { break 1; }
F85::run($l26);
} while (false);
__storeI32($l31 + 96, $l27);
$t529 = __loadI64($l9 + 1648);
F347::run($l21, $l36, $t529);
$l15 = (($l18 & 65535) + ((($l36 & 0xFFFFFFFF)) & 65535)) & 0xFFFFFFFF;
$t530 = (($l15 & 65535) !== $l15);
if ($t530) { break 3; }
__storeI3216($l31 + 100, $l15);
break 4;
} while (false);
$t531 = __loadI32($l15);
$t532 = F127::run($l1, $l19, $t531, $l14, $l7, ($l9 + 1532) & 0xFFFFFFFF, $l33, $l34, $l32, 0.0, 1, $l29, $l22, 0);
$l20 = $t532;
do {
$t533 = __loadI64($l0 + 1624);
$t534 = !__ltu64($l17, $t533);
if ($t534) { break 1; }
$t535 = __loadI32($l0 + 1616);
$t536 = __loadI32((((($t535 + $l25) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F106::run($l19, $l20, $t536);
$t537 = __loadI32($l15);
$t538 = F1113::run($l1, $t537, $l14, $l7, $l32, $l29, $l22);
$l33 = $l33 + $t538;
$l12 = __add64($l12, 1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = ($l14 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1028893885, 699);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1028893885, 729);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l29 = 0;
do {
$t539 = __loadI64($l0 + 1424);
$l37 = $t539;
$t540 = !__ltu64($l17, $l37);
if ($t540) { break 1; }
$t541 = __loadI32($l0 + 1416);
$t542 = __loadI32((($t541 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l29 = $t542;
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
$t543 = __loadI64($l0 + 264);
$l36 = $t543;
$t544 = !__ltu64($l29, $l36);
if ($t544) { break 1; }
$t545 = __loadI64($l2 + 272);
$l39 = $t545;
$t546 = !__ltu64($l13, $l39);
if ($t546) { break 2; }
$t547 = __loadI64($l0 + 2136);
$t548 = __loadI32($l2 + 264);
$l21 = $t548;
$l25 = ($l13 & 0xFFFFFFFF);
$l20 = ($l21 + (__mul32($l25, 104))) & 0xFFFFFFFF;
$t549 = __loadI32((($l20 + 88) & 0xFFFFFFFF));
$l15 = $t549;
$t550 = !__ltu64($l15, $t547);
if ($t550) { break 3; }
$t551 = __loadI32($l0 + 256);
$l19 = $t551;
$t552 = __loadI32($l0 + 2128);
$l15 = ($t552 + (__mul32($l15, 96))) & 0xFFFFFFFF;
$t553 = __loadF64($l15 + 80);
$l33 = $t553;
$t554 = __loadF64($l15 + 64);
$l34 = $t554;
$t555 = __loadF64($l15 + 48);
$l38 = $t555;
$t556 = __loadF64($l15 + 32);
$l40 = $t556;
$t557 = __loadF64($l15 + 24);
$l45 = $t557;
$t558 = __loadF64($l15 + 16);
$l46 = $t558;
$t559 = __loadF64($l15 + 8);
$l35 = $t559;
$t560 = __loadF64($l15);
$l47 = $t560;
do {
do {
$t561 = __loadI328U($l2 + 682);
$t562 = ($t561 !== 1);
if ($t562) { break 1; }
$t563 = __loadF64($l2 + 504);
$l48 = $t563;
$t564 = __loadF64($l2 + 496);
$l49 = $t564;
$t565 = __loadF64($l2 + 488);
$l7 = $t565;
$t566 = __loadF64($l2 + 480);
$l32 = $t566;
break 2;
} while (false);
F1140::run(($l9 + 200) & 0xFFFFFFFF, $l47);
$t567 = __loadF64($l9 + 208);
$l7 = $t567;
$t568 = __loadF64($l9 + 200);
$l32 = $t568;
F1140::run(($l9 + 184) & 0xFFFFFFFF, $l46);
$t569 = __loadF64($l9 + 192);
$l48 = $t569;
$t570 = __loadF64($l9 + 184);
$l49 = $t570;
} while (false);
__storeI328($l2 + 682, 0);
do {
do {
$t571 = __loadI328U($l2 + 684);
$t572 = ($t571 === 0);
if ($t572) { break 1; }
$t573 = __loadI328U($l2 + 685);
$l14 = $t573;
break 2;
} while (false);
$l22 = ($l36 & 0xFFFFFFFF);
$t574 = __loadI64($l20 + 40);
$l16 = $t574;
$l12 = 0;
$l15 = 84;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t575 = ($l16 !== $l12);
if ($t575) { break 1; }
$l12 = $l16;
break 3;
} while (false);
$t576 = __loadI32($l20 + 32);
$t577 = __loadI32((($t576 + $l15) & 0xFFFFFFFF));
$l14 = $t577;
$t578 = ($l14 >= $l22);
if ($t578) { break 7; }
$l15 = ($l15 + 104) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
$t579 = __loadI328U((((($l19 + (__mul32($l14, 3128))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$t580 = $t579;
if ($t580) { continue 1; }
break;
}
$l12 = __add64($l12, -1);
} while (false);
$l14 = (int)(!__ltu64($l12, $l16));
} while (false);
$l22 = 0;
__storeI328($l2 + 684, 0);
$l26 = 0;
do {
$l15 = ($l19 + (__mul32($l29, 3128))) & 0xFFFFFFFF;
$t581 = __loadI328U((($l15 + 1488) & 0xFFFFFFFF));
$t582 = ($t581 === 0);
if ($t582) { break 1; }
$t583 = __loadF64($l2 + 152);
F511::run(($l9 + 168) & 0xFFFFFFFF, ($l15 + 1472) & 0xFFFFFFFF, $t583);
$t584 = __loadI64($l9 + 168);
$t585 = __loadF64($l9 + 176);
$l26 = ((int)(($t584 === 1))) & (((int)(($t585 <= (0.0001)))) ^ 1);
} while (false);
do {
$t586 = __loadF64($l20 + 24);
$t587 = ((((((((int)(($l40 == (0.0)))) & ((int)(($l38 == (0.0))))) & ((int)(($t586 <= (0.0001))))) & ((int)(($l34 == (0.0))))) & ((int)(($l33 == (0.0))))) & $l14) !== 1);
if ($t587) { break 1; }
$t588 = __loadI3216U($l20 + 100);
$t589 = $t588;
if ($t589) { break 1; }
$t590 = $l4 & 255;
if ($t590) { break 1; }
$t591 = F868::run($l15);
$t592 = $t591 & 1;
if ($t592) { break 1; }
$t593 = __loadI328U($l15 + 3048);
$t594 = $t593;
if ($t594) { break 1; }
$t595 = __loadI328U($l15 + 3047);
$t596 = $t595;
if ($t596) { break 1; }
$t597 = __loadI328U($l15 + 3095);
$t598 = $t597;
if ($t598) { break 1; }
$t599 = F486::run(($l0 + 1472) & 0xFFFFFFFF, $l3, 1238632);
$t600 = ($l26 | $t599) & 1;
if ($t600) { break 1; }
$t601 = __loadF64($l2 + 152);
$t602 = F255::run(($l15 + 1544) & 0xFFFFFFFF, $t601);
$t603 = (((int)(($t602 <= (0.0)))) === 0);
if ($t603) { break 1; }
$l22 = 1;
} while (false);
$l38 = -1.0E+18;
do {
$t604 = __loadI328U($l15 + 3088);
$l14 = $t604;
$t605 = ($l14 === 0);
if ($t605) { break 1; }
$t606 = __loadI64($l2 + 320);
$l12 = $t606;
$t607 = ($l12 === 0);
if ($t607) { break 1; }
do {
do {
do {
$t608 = __loadI328U($l2 + 681);
$t609 = ($t608 !== 1);
if ($t609) { break 1; }
$t610 = __loadF64($l2 + 464);
$t611 = __loadF64($l2 + 472);
F1141::run(($l9 + 152) & 0xFFFFFFFF, $t610, $t611, $l32, $l7);
$t612 = __loadF64($l9 + 160);
$l34 = $t612;
$t613 = __loadF64($l9 + 152);
$l38 = $t613;
break 2;
} while (false);
$l33 = 0.0;
$l34 = $l7;
$l38 = $l32;
$t614 = (($l5 & 1) === 0);
if ($t614) { break 2; }
} while (false);
$l33 = $l38 + $l34;
} while (false);
$l11 = 1;
$t615 = __loadI32($l2 + 312);
$l33 = $l10 + $l33;
$t616 = F911::run($t615, $l12, $l14, $l33);
$l38 = $t616;
$t617 = ($l38 > ($l33 + (0.0001)));
if ($t617) { break 1; }
__storeF64($l2 + 576, $l10);
$l11 = 0;
$l38 = -1.0E+18;
} while (false);
$l14 = 0;
do {
$t618 = __loadI32($l2 + 640);
$l29 = $t618;
$t619 = !__ltu64($l29, $l37);
if ($t619) { break 1; }
$t620 = __loadI32($l0 + 1416);
$t621 = __loadI32((($t620 + (($l29 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t621;
} while (false);
$t622 = !__ltu64($l14, $l36);
if ($t622) { break 5; }
$t623 = __loadF64($l2 + 160);
$l34 = $t623;
$l19 = ($l19 + (__mul32($l14, 3128))) & 0xFFFFFFFF;
$t624 = __loadI328U($l19 + 3104);
$l14 = $t624;
do {
$t625 = __loadI328U($l19 + 3054);
$l29 = $t625;
$t626 = ($l29 === 0);
if ($t626) { break 1; }
$t627 = __loadI64($l2 + 320);
$t628 = ($t627 !== 0);
if ($t628) { break 1; }
$t629 = __loadF64($l2 + 568);
$l7 = $t629;
$t630 = __loadF64($l20 + 16);
$l33 = $t630;
$t631 = __loadF64($l2 + 128);
$t632 = __loadF64($l20);
$l7 = (((($l29 === 1)) ? ((($l34 - $l7) - $l35) - $l33) : ($l45 + $l7)) + $t631) - $t632;
$t633 = __loadF64($l2 + 136);
$t634 = __loadF64($l2 + 152);
$t635 = __loadF64($l20 + 24);
$l8 = $t635;
$t636 = __loadI328U($l2 + 192);
$l10 = ($l14 & 255) ? (($t636 & 1) ? (($t634 - $l46) - $l8) : $l47) : $l47;
$t637 = __loadF64($l20 + 8);
$l32 = ($t633 + $l10) - $t637;
do {
$t638 = __loadI64($l2 + 280);
$t639 = ($t638 !== 0);
if ($t639) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l39);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l21);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$t640 = __loadI32($l9 + 800);
$l21 = $t640;
$t641 = __loadI64($l9 + 808);
$l12 = $t641;
$t642 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t642);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l21);
} while (false);
F113::run($l0, ($l21 + (__mul32($l25, 104))) & 0xFFFFFFFF, $l7, $l32);
$t643 = __loadI64($l2 + 552);
$t644 = __loadI64($l2 + 560);
F2087::run($l0, $t643, $t644, $l7, $l32);
$t645 = __loadI64($l2 + 272);
$l12 = $t645;
$t646 = !__ltu64($l13, $l12);
if ($t646) { break 7; }
$t647 = __loadF64($l2 + 152);
$t648 = __loadI328U($l2 + 192);
$l7 = ($t648) ? $t647 : (-1.0);
$t649 = __loadI32($l2 + 264);
$l15 = $t649;
$t650 = __loadF64($l2 + 160);
$l32 = $t650;
do {
$t651 = __loadI64($l2 + 280);
$t652 = ($t651 !== 0);
if ($t652) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t653 = __loadI32($l9 + 800);
$l15 = $t653;
$t654 = __loadI64($l9 + 808);
$l12 = $t654;
$t655 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t655);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
F872::run($l0, ($l15 + (__mul32($l25, 104))) & 0xFFFFFFFF, $l32, $l7, (int)((($l14 & 255) !== 0)));
$t656 = __loadF64($l2 + 568);
__storeF64($l2 + 568, ($l35 + ($l45 + $l33)) + $t656);
do {
$t657 = __loadF64($l2 + 576);
$l32 = $t657;
$t658 = __loadF64($l2 + 136);
$l7 = $l46 + ($l8 + ($l10 + $t658));
$t659 = ($l32 > $l7);
if ($t659) { break 1; }
$t660 = ($l7 != $l7);
if ($t660) { break 1; }
do {
$t661 = ($l32 == $l7);
if ($t661) { break 1; }
$l32 = $l7;
break 2;
} while (false);
$l32 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1];
} while (false);
__storeI328($l2 + 683, 1);
__storeF64($l2 + 576, $l32);
__storeI3216($l2 + 680, 257);
__storeI64($l2 + 464, 0);
__storeI64($l2 + 472, 0);
break 13;
} while (false);
$l29 = $l11 ^ 1;
$l33 = -1.0E+18;
do {
$t662 = ($l22 === 0);
if ($t662) { break 1; }
$t663 = __loadI328U($l15 + 3088);
$l26 = $t663;
$t664 = ($l26 === 0);
if ($t664) { break 1; }
$t665 = __loadI32($l2 + 312);
$t666 = __loadI64($l2 + 320);
$l12 = $t666;
$t667 = F911::run((($l12 === 0)) ? 1298624 : $t665, $l12, $l26, -1.0E+18);
$l33 = $t667;
} while (false);
$l18 = (int)(($l8 > (0.0)));
$l29 = $l22 & $l29;
do {
do {
do {
$t668 = __loadI328U($l2 + 681);
$l26 = $t668;
$t669 = ($l26 !== 1);
if ($t669) { break 1; }
$t670 = __loadF64($l2 + 464);
$t671 = __loadF64($l2 + 472);
F1141::run(($l9 + 136) & 0xFFFFFFFF, $t670, $t671, $l32, $l7);
$t672 = __loadF64($l9 + 144);
$l47 = $t672;
$t673 = __loadF64($l9 + 136);
$l46 = $t673;
break 2;
} while (false);
$l40 = 0.0;
$l47 = $l7;
$l46 = $l32;
$t674 = (($l5 & 1) === 0);
if ($t674) { break 2; }
} while (false);
$l40 = $l46 + $l47;
} while (false);
$l8 = ($l18) ? $l8 : $l34;
do {
do {
$t675 = (((((int)(($l33 > (-1.0E+18)))) & ($l5 | $l26)) & $l29) !== 1);
if ($t675) { break 1; }
$t676 = __loadF64($l2 + 136);
$t677 = (((int)(($l33 >= (($l40 + $t676) + (-0.01))))) === 0);
if ($t677) { break 2; }
break 13;
} while (false);
$t678 = $l22 & $l11;
if ($t678) { break 12; }
} while (false);
do {
$t679 = ($l29 === 0);
if ($t679) { break 1; }
F1141::run(($l9 + 56) & 0xFFFFFFFF, $l32, $l7, $l49, $l48);
$t680 = __loadF64($l2 + 128);
$l7 = $l6 + $t680;
do {
do {
$t681 = (($l14 & 255) === 0);
if ($t681) { break 1; }
$t682 = __loadF64((($l20 + 16) & 0xFFFFFFFF));
$l7 = (($l8 + $l7) - $l35) - $t682;
break 2;
} while (false);
$l7 = $l45 + $l7;
} while (false);
$t683 = __loadF64($l9 + 64);
$l33 = $t683;
$t684 = __loadF64($l9 + 56);
$l8 = $t684;
$t685 = __loadF64($l20);
$l10 = $t685;
$l32 = 0.0;
do {
$t686 = __loadI64((($l20 + 40) & 0xFFFFFFFF));
$t687 = ($t686 === 0);
if ($t687) { break 1; }
do {
do {
$t688 = ($l26 === 0);
if ($t688) { break 1; }
$t689 = __loadF64($l2 + 464);
$t690 = __loadF64($l2 + 472);
F1141::run(($l9 + 40) & 0xFFFFFFFF, $t689, $t690, $l8, $l33);
$t691 = __loadF64($l9 + 48);
$l34 = $t691;
$t692 = __loadF64($l9 + 40);
$l6 = $t692;
break 2;
} while (false);
$l34 = $l33;
$l6 = $l8;
$t693 = (($l5 & 1) === 0);
if ($t693) { break 2; }
} while (false);
$l32 = $l6 + $l34;
} while (false);
$l7 = $l7 - $l10;
$t694 = __loadF64($l2 + 576);
$t695 = __loadF64((($l20 + 8) & 0xFFFFFFFF));
$l32 = ($l32 + $t694) - $t695;
do {
$t696 = __loadI64($l2 + 280);
$t697 = ($t696 !== 0);
if ($t697) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l39);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l21);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$t698 = __loadI32($l9 + 800);
$l21 = $t698;
$t699 = __loadI64($l9 + 808);
$l12 = $t699;
$t700 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t700);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l21);
} while (false);
F113::run($l0, ($l21 + (__mul32($l25, 104))) & 0xFFFFFFFF, $l7, $l32);
$t701 = __loadI64($l2 + 552);
$t702 = __loadI64($l2 + 560);
F2087::run($l0, $t701, $t702, $l7, $l32);
$t703 = __loadI64($l2 + 272);
$l12 = $t703;
$t704 = !__ltu64($l13, $l12);
if ($t704) { break 8; }
$t705 = __loadF64($l2 + 152);
$t706 = __loadI328U($l2 + 192);
$l7 = ($t706) ? $t705 : (-1.0);
$t707 = __loadI32($l2 + 264);
$l15 = $t707;
$t708 = __loadF64($l2 + 160);
$l32 = $t708;
do {
$t709 = __loadI64($l2 + 280);
$t710 = ($t709 !== 0);
if ($t710) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t711 = __loadI32($l9 + 800);
$l15 = $t711;
$t712 = __loadI64($l9 + 808);
$l12 = $t712;
$t713 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t713);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
F872::run($l0, ($l15 + (__mul32($l25, 104))) & 0xFFFFFFFF, $l32, $l7, (int)((($l14 & 255) !== 0)));
do {
$t714 = __loadI328U($l2 + 681);
$t715 = ($t714 !== 1);
if ($t715) { break 1; }
$t716 = __loadF64($l2 + 464);
$t717 = __loadF64($l2 + 472);
F1141::run(($l9 + 8) & 0xFFFFFFFF, $t716, $t717, $l8, $l33);
$t718 = __loadF64($l9 + 8);
$l7 = $t718;
$t719 = __loadF64($l9 + 16);
__storeF64($l2 + 472, $t719);
__storeF64($l2 + 464, $l7);
break 14;
} while (false);
do {
$t720 = $l5 & 1;
if ($t720) { break 1; }
$t721 = __loadF64($l2 + 432);
$t722 = __loadF64($l2 + 440);
F1141::run(($l9 + 24) & 0xFFFFFFFF, $t721, $t722, $l8, $l33);
$t723 = __loadF64($l9 + 24);
$l7 = $t723;
$t724 = __loadF64($l9 + 32);
__storeF64($l2 + 440, $t724);
__storeF64($l2 + 432, $l7);
break 14;
} while (false);
__storeI328($l2 + 681, 1);
__storeF64($l2 + 472, $l33);
__storeF64($l2 + 464, $l8);
break 13;
} while (false);
$t725 = ($l38 > (-1.0E+17));
if ($t725) { break 8; }
do {
$t726 = ($l26 === 0);
if ($t726) { break 1; }
$t727 = __loadF64($l2 + 464);
$t728 = __loadF64($l2 + 472);
F1141::run(($l9 + 88) & 0xFFFFFFFF, $t727, $t728, $l32, $l7);
$t729 = __loadF64($l9 + 88);
$t730 = __loadF64($l9 + 96);
$l7 = $t729 + $t730;
break 11;
} while (false);
do {
$t731 = (($l5 & 1) === 0);
if ($t731) { break 1; }
$l7 = $l32 + $l7;
break 11;
} while (false);
do {
$t732 = ($l11 === 0);
if ($t732) { break 1; }
$t733 = __loadF64($l2 + 576);
$t734 = F152::run($t733, $l10 + ($l32 + $l7));
__storeF64($l2 + 576, $t734);
break 10;
} while (false);
$t735 = __loadF64($l2 + 432);
$t736 = __loadF64($l2 + 440);
F1141::run(($l9 + 104) & 0xFFFFFFFF, $t735, $t736, $l32, $l7);
$t737 = __loadF64($l9 + 104);
$l7 = $t737;
$t738 = __loadF64($l9 + 112);
__storeF64($l2 + 440, $t738);
__storeF64($l2 + 432, $l7);
break 9;
} while (false);
F48::run(1976400506, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(361187192, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 508);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l2 + 576, $l38);
} while (false);
$l7 = 0.0;
} while (false);
$t739 = __loadF64($l2 + 576);
__storeF64($l2 + 576, $l7 + $t739);
$l40 = 0.0;
do {
$t740 = __loadI328U($l19 + 3052);
$t741 = ($t740 !== 6);
if ($t741) { break 1; }
$l40 = 0.0;
$t742 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t743 = ($t742 === 0);
if ($t743) { break 1; }
$l40 = 0.0;
$t744 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$t745 = ($t744 === 0);
if ($t745) { break 1; }
$t746 = __loadF64((($l20 + 16) & 0xFFFFFFFF));
$l7 = $l35 + ($l45 + $t746);
$l40 = (($l34 > ($l7 + (0.001)))) ? (($l34 - $l7) * (0.5)) : (0.0);
} while (false);
$t747 = __loadF64($l2 + 128);
$l7 = $l6 + $t747;
do {
do {
$l29 = ((int)((($l14 & 255) !== 0))) & ((int)(($l40 == (0.0))));
$t748 = $l29;
if ($t748) { break 1; }
$l50 = $l40 + ($l45 + $l7);
break 2;
} while (false);
$t749 = __loadF64((($l20 + 16) & 0xFFFFFFFF));
$l50 = (($l8 + $l7) - $l35) - $t749;
} while (false);
do {
$t750 = __loadI64($l2 + 320);
$t751 = ($t750 === 0);
if ($t751) { break 1; }
do {
$t752 = F1094::run($l0, $l3, $l4);
$t753 = $t752 & 1;
if ($t753) { break 1; }
$t754 = __loadI64($l2 + 272);
$l39 = $t754;
$t755 = __loadI32($l2 + 264);
$l21 = $t755;
break 2;
} while (false);
do {
do {
$t756 = __loadI64($l2 + 272);
$l39 = $t756;
$t757 = !__ltu64($l13, $l39);
if ($t757) { break 1; }
$t758 = __loadI32($l2 + 264);
$l21 = $t758;
$l20 = ($l21 + (__mul32($l25, 104))) & 0xFFFFFFFF;
$t759 = __loadF64($l20 + 24);
$l47 = $t759;
$t760 = __loadF64($l20 + 16);
$t761 = F152::run(0.0, $l45);
$t762 = F152::run(0.0, $l35);
$l51 = ($t760 + $t761) + $t762;
$t763 = __loadF64($l2 + 128);
$l34 = $t763;
$l46 = $l34 + (0.001);
$l32 = $l6 + $l34;
$l6 = $l8 + $l32;
$l22 = 0;
$l20 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t764 = ($l20 === 0);
if ($t764) { break 3; }
$t765 = __loadI32($l2 + 312);
$t766 = __loadI64($l2 + 320);
$l12 = $t766;
$l19 = (($l12 === 0)) ? 1298624 : $t765;
$t767 = __loadF64($l2 + 160);
$l38 = $t767;
$t768 = __loadF64($l2 + 576);
$l7 = $t768;
$t769 = F152::run(0.01, $l47);
$l10 = $l7 + $t769;
F912::run(($l9 + 72) & 0xFFFFFFFF, $l19, $l12, $l34, $l38, $l7, $l10);
$t770 = __loadF64($l9 + 80);
$l6 = $t770;
$t771 = __loadF64($l9 + 72);
$l32 = $t771;
$l33 = $l6 - $l32;
do {
do {
$t772 = (((int)(($l32 <= $l46))) === 0);
if ($t772) { break 1; }
$t773 = ($l6 >= (($l34 + $l38) + (-0.001)));
if ($t773) { break 5; }
$t774 = (((int)((($l33 + (0.5)) >= $l51))) === 0);
if ($t774) { break 2; }
break 5;
} while (false);
$t775 = (($l33 + (0.5)) >= $l51);
if ($t775) { break 4; }
} while (false);
$t776 = F1265::run($l19, $l12, $l7, $l10);
$l33 = $t776;
$t777 = ($l33 <= ($l7 + (0.001)));
if ($t777) { break 3; }
__storeF64($l2 + 576, $l33);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l22 = 1;
continue 1;
}
} while (false);
F48::run(1976400506, 1031);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t778 = (($l22 & 1) === 0);
if ($t778) { break 1; }
do {
do {
do {
do {
do {
$t779 = __loadI328U((($l15 + 1464) & 0xFFFFFFFF));
$t780 = ($t779 === 0);
if ($t780) { break 1; }
$t781 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t782 = ($t781 === 0);
if ($t782) { break 1; }
$t783 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$t784 = $t783;
if ($t784) { break 2; }
} while (false);
$l7 = $l6 - $l32;
$t785 = (((int)(((\abs(($l7 - $l8))) > (0.5)))) === 0);
if ($t785) { break 1; }
$t786 = __loadF64($l2 + 152);
F320::run(($l9 + 504) & 0xFFFFFFFF, $l0, $l1, $l3, $l7, $t786, ($l2 + 240) & 0xFFFFFFFF, 0, 0.0);
$t787 = __loadI64($l0 + 2136);
$t788 = __loadI32($l9 + 592);
$l15 = $t788;
$t789 = !__ltu64($l15, $t787);
if ($t789) { break 2; }
$t790 = __loadI64($l2 + 272);
$l12 = $t790;
$t791 = !__ltu64($l13, $l12);
if ($t791) { break 3; }
$t792 = __loadI32($l0 + 2128);
$l15 = ($t792 + (__mul32($l15, 96))) & 0xFFFFFFFF;
$t793 = __loadF64($l15 + 24);
$l45 = $t793;
$t794 = __loadF64($l15 + 8);
$l35 = $t794;
$t795 = __loadI32($l2 + 264);
$l15 = $t795;
do {
$t796 = __loadI64($l2 + 280);
$t797 = ($t796 !== 0);
if ($t797) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t798 = __loadI32($l9 + 800);
$l15 = $t798;
$t799 = __loadI64($l9 + 808);
$l12 = $t799;
$t800 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t800);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$l15 = ($l15 + (__mul32($l25, 104))) & 0xFFFFFFFF;
$t801 = __loadI32((($l15 + 32) & 0xFFFFFFFF));
$t802 = __loadI64((($l15 + 40) & 0xFFFFFFFF));
$t803 = __loadI64((($l15 + 48) & 0xFFFFFFFF));
F476::run($t801, $t802, $t803);
__copy($__bloodpdfEngineM, $l15, ($l9 + 504) & 0xFFFFFFFF, 104);
$t804 = __loadI64($l2 + 272);
$l39 = $t804;
} while (false);
$t805 = !__ltu64($l13, $l39);
if ($t805) { break 3; }
$t806 = __loadI32($l2 + 264);
$l21 = $t806;
$t807 = __loadF64((((($l21 + (__mul32($l25, 104))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l50 = ($l29) ? (($l6 - $l35) - $t807) : ($l40 + ($l32 + $l45));
break 4;
} while (false);
F48::run(1976400506, 1211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 1229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 1238);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t808 = !__ltu64($l13, $l39);
if ($t808) { break 1; }
$t809 = __loadF64($l2 + 576);
$l15 = __mul32($l25, 104);
$l20 = ($l21 + $l15) & 0xFFFFFFFF;
$t810 = __loadF64($l20 + 8);
$l7 = $t809 - $t810;
$t811 = __loadF64($l20);
$l32 = $l50 - $t811;
do {
$t812 = __loadI64($l2 + 280);
$t813 = ($t812 !== 0);
if ($t813) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l39);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l21);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$t814 = __loadI32($l9 + 800);
$l21 = $t814;
$t815 = __loadI64($l9 + 808);
$l12 = $t815;
$t816 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t816);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l21);
} while (false);
F113::run($l0, ($l21 + $l15) & 0xFFFFFFFF, $l32, $l7);
$t817 = __loadI64($l2 + 552);
$t818 = __loadI64($l2 + 560);
F2087::run($l0, $t817, $t818, $l32, $l7);
$t819 = __loadI64($l2 + 272);
$l12 = $t819;
$t820 = !__ltu64($l13, $l12);
if ($t820) { break 2; }
$t821 = __loadF64($l2 + 152);
$t822 = __loadI328U($l2 + 192);
$l7 = ($t822) ? $t821 : (-1.0);
$t823 = __loadI32($l2 + 264);
$l15 = $t823;
$t824 = __loadF64($l2 + 160);
$l32 = $t824;
do {
$t825 = __loadI64($l2 + 280);
$t826 = ($t825 !== 0);
if ($t826) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t827 = __loadI32($l9 + 800);
$l15 = $t827;
$t828 = __loadI64($l9 + 808);
$l12 = $t828;
$t829 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t829);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
$l20 = __mul32($l25, 104);
F872::run($l0, ($l15 + $l20) & 0xFFFFFFFF, $l32, $l7, (int)((($l14 & 255) !== 0)));
$t830 = __loadI64($l2 + 272);
$t831 = !__ltu64($l13, $t830);
if ($t831) { break 3; }
$t832 = __loadI32($l2 + 264);
$t833 = __loadF64((((($t832 + $l20) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t833;
__storeI328($l2 + 683, 1);
__storeI3216($l2 + 680, 257);
__storeI328($l2 + 686, 0);
__storeF64($l2 + 472, $l48);
__storeF64($l2 + 464, $l49);
$t834 = __loadF64($l2 + 576);
__storeF64($l2 + 576, $l7 + $t834);
break 5;
} while (false);
F48::run(1976400506, 1267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 1315);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976400506, 1327);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t835 = F152::run($l33, $l10 + $l40);
$l10 = $t835;
$t836 = __loadF64($l2 + 128);
$l33 = $l6 + $t836;
do {
do {
$t837 = (($l14 & 255) === 0);
if ($t837) { break 1; }
$t838 = __loadF64((($l20 + 16) & 0xFFFFFFFF));
$l8 = (($l8 + $l33) - $l35) - $t838;
break 2;
} while (false);
$l8 = $l45 + $l33;
} while (false);
$t839 = __loadF64($l20 + 8);
$l33 = $l10 - $t839;
$t840 = __loadF64($l20);
$l8 = $l8 - $t840;
do {
$t841 = __loadI64($l2 + 280);
$t842 = ($t841 !== 0);
if ($t842) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l39);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l21);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$t843 = __loadI32($l9 + 800);
$l21 = $t843;
$t844 = __loadI64($l9 + 808);
$l12 = $t844;
$t845 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t845);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l21);
} while (false);
F113::run($l0, ($l21 + (__mul32($l25, 104))) & 0xFFFFFFFF, $l8, $l33);
$t846 = __loadI64($l2 + 552);
$t847 = __loadI64($l2 + 560);
F2087::run($l0, $t846, $t847, $l8, $l33);
do {
$t848 = __loadI64($l2 + 272);
$l12 = $t848;
$t849 = !__ltu64($l13, $l12);
if ($t849) { break 1; }
$t850 = __loadF64($l2 + 152);
$t851 = __loadI328U($l2 + 192);
$l33 = ($t851) ? $t850 : (-1.0);
$t852 = __loadI32($l2 + 264);
$l15 = $t852;
$t853 = __loadF64($l2 + 160);
$l8 = $t853;
do {
$t854 = __loadI64($l2 + 280);
$t855 = ($t854 !== 0);
if ($t855) { break 1; }
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, $l12);
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, $l15);
F477::run(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$t856 = __loadI32($l9 + 800);
$l15 = $t856;
$t857 = __loadI64($l9 + 808);
$l12 = $t857;
$t858 = __loadI64($l9 + 816);
__storeI64($l2 + 280, $t858);
__storeI64($l2 + 272, $l12);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, $l15);
} while (false);
F872::run($l0, ($l15 + (__mul32($l25, 104))) & 0xFFFFFFFF, $l8, $l33, (int)((($l14 & 255) !== 0)));
__storeF64($l2 + 576, $l10 - ($l32 + $l7));
F1141::run(($l9 + 120) & 0xFFFFFFFF, $l32, $l7, $l49, $l48);
$t859 = __loadF64($l9 + 120);
$l7 = $t859;
$t860 = __loadF64($l9 + 128);
$l32 = $t860;
__storeI328($l2 + 686, 1);
__storeI328($l2 + 681, 1);
__storeF64($l2 + 472, $l32);
__storeF64($l2 + 464, $l7);
$t861 = ($l11 === 0);
if ($t861) { break 2; }
__storeI328($l2 + 683, 1);
__storeI328($l2 + 680, 1);
break 2;
} while (false);
F48::run(1976400506, 703);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 1776) & 0xFFFFFFFF;
}
}
