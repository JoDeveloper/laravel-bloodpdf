<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1004 {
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
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 512, 0);
__storeI64($l4 + 504, 404);
__storeI32($l4 + 500, 0);
__storeI32($l4 + 496, 289101);
do {
$t0 = F58::run(($l4 + 496) & 0xFFFFFFFF, $l1);
$l1 = $t0;
$t1 = (__s32($l1) <= __s32(4294967295));
if ($t1) { break 1; }
do {
$t2 = __loadI328U($l0 + 446);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = ($l1 > 22);
if ($t4) { break 1; }
$t5 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 6537216;
if ($t5) { break 2; }
} while (false);
F59::run(($l4 + 256) & 0xFFFFFFFF, $l2);
$t6 = __loadI64($l4 + 272);
__storeI64($l4 + 880, $t6);
$t7 = __loadI64($l4 + 264);
__storeI64($l4 + 872, $t7);
$t8 = __loadI64($l4 + 256);
__storeI64($l4 + 864, $t8);
F1006::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
__storeI32($l4 + 844, 0);
$t9 = __loadI64($l4 + 248);
$l5 = $t9;
__storeI64($l4 + 856, $l5);
$t10 = __loadI64($l4 + 240);
$l6 = $t10;
__storeI64($l4 + 848, $l6);
$t11 = __loadI32($l4 + 232);
$l7 = $t11;
__storeI32($l4 + 840, $l7);
$l8 = (int)(($l5 < -6917529027641081856));
$l2 = ($l8) ? (($l4 + 840) & 0xFFFFFFFF) : $l7;
do {
do {
do {
do {
$l9 = (__shru64($l5, 56)) & 31;
$l10 = ($l8) ? $l9 : $l6;
$t12 = ($l10 !== 7);
if ($t12) { break 1; }
do {
$t13 = F20::run($l2, 264307, 7);
$t14 = $t13;
if ($t14) { break 1; }
do {
$t15 = ($l5 < 1);
if ($t15) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t16 = __loadI64($l4 + 880);
$t17 = ($t16 < 1);
if ($t17) { break 6; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 6;
} while (false);
$t18 = F20::run($l2, 268444, 7);
$t19 = $t18;
if ($t19) { break 2; }
break 3;
} while (false);
$t20 = ($l10 !== 5);
if ($t20) { break 1; }
$t21 = F20::run($l2, 264785, 5);
$t22 = ($t21 === 0);
if ($t22) { break 2; }
} while (false);
$l8 = 0;
break 2;
} while (false);
$l8 = 1;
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
$t23 = $l1;
if ($t23 === 0) { break 20; } elseif ($t23 === 1) { break 21; } elseif ($t23 === 2) { break 1; } elseif ($t23 === 3) { break 2; } elseif ($t23 === 4) { break 3; } elseif ($t23 === 5) { break 4; } elseif ($t23 === 6) { break 22; } elseif ($t23 === 7) { break 23; } elseif ($t23 === 8) { break 24; } elseif ($t23 === 9) { break 5; } elseif ($t23 === 10) { break 6; } elseif ($t23 === 11) { break 25; } elseif ($t23 === 12) { break 7; } elseif ($t23 === 13) { break 8; } elseif ($t23 === 14) { break 26; } elseif ($t23 === 15) { break 27; } elseif ($t23 === 16) { break 9; } elseif ($t23 === 17) { break 28; } elseif ($t23 === 18) { break 29; } elseif ($t23 === 19) { break 10; } elseif ($t23 === 20) { break 30; } elseif ($t23 === 21) { break 11; } elseif ($t23 === 22) { break 12; } elseif ($t23 === 23) { break 31; } elseif ($t23 === 24) { break 32; } elseif ($t23 === 25) { break 33; } elseif ($t23 === 26) { break 13; } elseif ($t23 === 27) { break 14; } elseif ($t23 === 28) { break 34; } elseif ($t23 === 29) { break 15; } elseif ($t23 === 30) { break 16; } elseif ($t23 === 31) { break 17; } elseif ($t23 === 32) { break 18; } elseif ($t23 === 33) { break 19; } else { break 35; }
} while (false);
$l1 = 0;
do {
$t24 = ($l10 !== 7);
if ($t24) { break 1; }
$t25 = F20::run($l2, 268444, 7);
$l1 = (int)(($t25 === 0));
} while (false);
do {
$t26 = ($l5 < 1);
if ($t26) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t27 = ($l1 === 0);
if ($t27) { break 1; }
do {
$t28 = __loadI64($l4 + 880);
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 442, 4278190080);
break 107;
} while (false);
do {
$t30 = $l8;
if ($t30) { break 1; }
$t31 = __loadI32($l0 + 442);
$t32 = F1010::run(($l4 + 864) & 0xFFFFFFFF, $t31);
$l5 = $t32;
do {
$t33 = __loadI64($l4 + 880);
$t34 = ($t33 < 1);
if ($t34) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t35 = (($l5 & 255) !== 1);
if ($t35) { break 107; }
__storeI6432($l0 + 442, __shru64($l5, 8));
break 107;
} while (false);
$t36 = __loadI64($l4 + 880);
$t37 = ($t36 < 1);
if ($t37) { break 106; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 106;
} while (false);
$l1 = 0;
do {
$t38 = ($l10 !== 7);
if ($t38) { break 1; }
$t39 = F20::run($l2, 268444, 7);
$l1 = (int)(($t39 === 0));
} while (false);
do {
$t40 = ($l5 < 1);
if ($t40) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t41 = ($l1 === 0);
if ($t41) { break 1; }
do {
$t42 = __loadI64($l4 + 880);
$t43 = ($t42 < 1);
if ($t43) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
F61::run(($l0 + 48) & 0xFFFFFFFF);
__storeI64($l0 + 52, 0);
__storeI32($l0 + 48, 309776);
__storeI64($l0 + 60, 0);
__storeI3216($l0 + 76, 1);
__storeI64($l0 + 68, -72057594037927936);
break 106;
} while (false);
do {
$t44 = $l8;
if ($t44) { break 1; }
$t45 = __loadI32($l0 + 442);
F1011::run(($l4 + 800) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF, $t45);
do {
$t46 = __loadI64($l4 + 880);
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t48 = __loadI328U($l4 + 800);
$t49 = ($t48 === 0);
if ($t49) { break 106; }
F61::run(($l0 + 48) & 0xFFFFFFFF);
$t50 = __loadI64($l4 + 832);
__storeI64($l0 + 72, $t50);
$t51 = __loadI64($l4 + 824);
__storeI64($l0 + 64, $t51);
$t52 = __loadI64($l4 + 816);
__storeI64($l0 + 56, $t52);
$t53 = __loadI64($l4 + 808);
__storeI64($l0 + 48, $t53);
break 106;
} while (false);
$t54 = __loadI64($l4 + 880);
$t55 = ($t54 < 1);
if ($t55) { break 105; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 105;
} while (false);
$l1 = 0;
do {
$t56 = ($l10 !== 7);
if ($t56) { break 1; }
$t57 = F20::run($l2, 268444, 7);
$l1 = (int)(($t57 === 0));
} while (false);
do {
$t58 = ($l5 < 1);
if ($t58) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t59 = ($l1 === 0);
if ($t59) { break 1; }
do {
$t60 = __loadI64($l4 + 880);
$t61 = ($t60 < 1);
if ($t61) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
F61::run(($l0 + 80) & 0xFFFFFFFF);
__storeI64($l0 + 84, 0);
__storeI32($l0 + 80, 309776);
__storeI64($l0 + 92, 0);
__storeI64($l0 + 100, 0);
__storeI3216($l0 + 108, 0);
break 105;
} while (false);
do {
$t62 = $l8;
if ($t62) { break 1; }
$t63 = __loadI32($l0 + 442);
F1011::run(($l4 + 760) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF, $t63);
do {
$t64 = __loadI64($l4 + 880);
$t65 = ($t64 < 1);
if ($t65) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t66 = __loadI328U($l4 + 760);
$t67 = ($t66 === 0);
if ($t67) { break 105; }
F61::run(($l0 + 80) & 0xFFFFFFFF);
$t68 = __loadI64($l4 + 792);
__storeI64($l0 + 104, $t68);
$t69 = __loadI64($l4 + 784);
__storeI64($l0 + 96, $t69);
$t70 = __loadI64($l4 + 776);
__storeI64($l0 + 88, $t70);
$t71 = __loadI64($l4 + 768);
__storeI64($l0 + 80, $t71);
break 105;
} while (false);
$t72 = __loadI64($l4 + 880);
$t73 = ($t72 < 1);
if ($t73) { break 104; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 104;
} while (false);
$l1 = 0;
do {
$t74 = ($l10 !== 7);
if ($t74) { break 1; }
$t75 = F20::run($l2, 268444, 7);
$l1 = (int)(($t75 === 0));
} while (false);
do {
$t76 = ($l5 < 1);
if ($t76) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t77 = ($l1 === 0);
if ($t77) { break 1; }
do {
$t78 = __loadI64($l4 + 880);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 376, 4607182418800017408);
break 104;
} while (false);
do {
$t80 = $l8;
if ($t80) { break 1; }
$t81 = __loadF64($l0 + 416);
F1012::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF, $l3, $t81);
$t82 = __loadI64($l4 + 16);
$l5 = $t82;
$t83 = __loadI64($l4 + 8);
$l6 = $t83;
do {
$t84 = __loadI64($l4 + 880);
$t85 = ($t84 < 1);
if ($t85) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t86 = ($l6 !== 1);
if ($t86) { break 104; }
$l3 = \unpack('e', \pack('q', $l5))[1];
__storeF64($l0 + 376, (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ($l5 & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
break 104;
} while (false);
$t87 = __loadI64($l4 + 880);
$t88 = ($t87 < 1);
if ($t88) { break 103; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 103;
} while (false);
$t89 = ($l10 === 7);
if ($t89) { break 82; }
$t90 = ($l10 !== 4);
if ($t90) { break 83; }
$t91 = __loadI32($l2);
$l1 = (int)(($t91 === 1701736302));
break 85;
} while (false);
$l1 = 0;
do {
$t92 = ($l10 !== 7);
if ($t92) { break 1; }
$t93 = F20::run($l2, 268444, 7);
$l1 = (int)(($t93 === 0));
} while (false);
do {
$t94 = ($l5 < 1);
if ($t94) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t95 = ($l1 === 0);
if ($t95) { break 1; }
do {
$t96 = __loadI64($l4 + 880);
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 384, 0);
break 102;
} while (false);
do {
$t98 = $l8;
if ($t98) { break 1; }
$t99 = __loadF64($l0 + 416);
F1012::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF, $l3, $t99);
$t100 = __loadI64($l4 + 64);
$l5 = $t100;
$t101 = __loadI64($l4 + 56);
$l6 = $t101;
do {
$t102 = __loadI64($l4 + 880);
$t103 = ($t102 < 1);
if ($t103) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeF64($l0 + 384, (($l6 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l5))[1]));
break 102;
} while (false);
$t104 = __loadI64($l4 + 880);
$t105 = ($t104 < 1);
if ($t105) { break 101; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 101;
} while (false);
$l1 = 0;
do {
$t106 = ($l10 !== 7);
if ($t106) { break 1; }
$t107 = F20::run($l2, 268444, 7);
$l1 = (int)(($t107 === 0));
} while (false);
do {
$t108 = ($l5 < 1);
if ($t108) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t109 = ($l1 === 0);
if ($t109) { break 1; }
do {
$t110 = __loadI64($l4 + 880);
$t111 = ($t110 < 1);
if ($t111) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 400, 4607182418800017408);
break 101;
} while (false);
do {
$t112 = $l8;
if ($t112) { break 1; }
F1013::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
$t113 = __loadI64($l4 + 96);
$l6 = $t113;
$t114 = __loadI64($l4 + 88);
$l5 = $t114;
do {
$t115 = __loadI64($l4 + 880);
$t116 = ($t115 < 1);
if ($t116) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t117 = ($l5 !== 1);
if ($t117) { break 101; }
__storeI64($l0 + 400, $l6);
break 101;
} while (false);
$t118 = __loadI64($l4 + 880);
$t119 = ($t118 < 1);
if ($t119) { break 100; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 100;
} while (false);
$l1 = 0;
do {
$t120 = ($l10 !== 7);
if ($t120) { break 1; }
$t121 = F20::run($l2, 268444, 7);
$l1 = (int)(($t121 === 0));
} while (false);
do {
$t122 = ($l5 < 1);
if ($t122) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t123 = ($l1 === 0);
if ($t123) { break 1; }
do {
$t124 = __loadI64($l4 + 880);
$t125 = ($t124 < 1);
if ($t125) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 408, 4607182418800017408);
break 100;
} while (false);
do {
$t126 = $l8;
if ($t126) { break 1; }
F1013::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
$t127 = __loadI64($l4 + 112);
$l6 = $t127;
$t128 = __loadI64($l4 + 104);
$l5 = $t128;
do {
$t129 = __loadI64($l4 + 880);
$t130 = ($t129 < 1);
if ($t130) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t131 = ($l5 !== 1);
if ($t131) { break 100; }
__storeI64($l0 + 408, $l6);
break 100;
} while (false);
$t132 = __loadI64($l4 + 880);
$t133 = ($t132 < 1);
if ($t133) { break 99; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 99;
} while (false);
$t134 = ($l10 === 7);
if ($t134) { break 69; }
break 70;
} while (false);
$t135 = __loadI64($l4 + 880);
$t136 = ($t135 < 1);
if ($t136) { break 63; }
break 62;
} while (false);
$l1 = 0;
do {
$t137 = ($l10 !== 7);
if ($t137) { break 1; }
$t138 = F20::run($l2, 268444, 7);
$l1 = (int)(($t138 === 0));
} while (false);
do {
$t139 = ($l5 < 1);
if ($t139) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t140 = ($l1 === 0);
if ($t140) { break 1; }
do {
$t141 = __loadI64($l4 + 880);
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 424, 0);
break 97;
} while (false);
do {
$t143 = $l8;
if ($t143) { break 1; }
$t144 = __loadF64($l0 + 416);
$l3 = $t144;
F1012::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF, $l3, $l3);
$t145 = __loadI64($l4 + 184);
$l5 = $t145;
$t146 = __loadI64($l4 + 176);
$l6 = $t146;
do {
$t147 = __loadI64($l4 + 880);
$t148 = ($t147 < 1);
if ($t148) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeF64($l0 + 424, (($l6 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l5))[1]));
break 97;
} while (false);
$t149 = __loadI64($l4 + 880);
$t150 = ($t149 < 1);
if ($t150) { break 96; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 96;
} while (false);
$l1 = 0;
do {
$t151 = ($l10 !== 7);
if ($t151) { break 1; }
$t152 = F20::run($l2, 268444, 7);
$l1 = (int)(($t152 === 0));
} while (false);
do {
$t153 = ($l5 < 1);
if ($t153) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t154 = ($l1 === 0);
if ($t154) { break 1; }
do {
$t155 = __loadI64($l4 + 880);
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 432, 0);
break 96;
} while (false);
do {
$t157 = $l8;
if ($t157) { break 1; }
$t158 = __loadF64($l0 + 416);
$l3 = $t158;
F1012::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF, $l3, $l3);
$t159 = __loadI64($l4 + 200);
$l5 = $t159;
$t160 = __loadI64($l4 + 192);
$l6 = $t160;
do {
$t161 = __loadI64($l4 + 880);
$t162 = ($t161 < 1);
if ($t162) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeF64($l0 + 432, (($l6 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l5))[1]));
break 96;
} while (false);
$t163 = __loadI64($l4 + 880);
$t164 = ($t163 < 1);
if ($t164) { break 95; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 95;
} while (false);
$t165 = $l8;
if ($t165) { break 46; }
$l1 = 0;
do {
$t166 = ($l10 !== 4);
if ($t166) { break 1; }
$t167 = __loadI32($l2);
$l1 = (int)(($t167 === 1701736302));
} while (false);
do {
$t168 = ($l5 < 1);
if ($t168) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t169 = ($l1 === 0);
if ($t169) { break 48; }
break 47;
} while (false);
$t170 = $l8;
if ($t170) { break 41; }
$l1 = 0;
do {
$t171 = ($l10 !== 4);
if ($t171) { break 1; }
$t172 = __loadI32($l2);
$l1 = (int)(($t172 === 1701736302));
} while (false);
do {
$t173 = ($l5 < 1);
if ($t173) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t174 = $l1;
if ($t174) { break 42; }
$t175 = __loadI64($l4 + 880);
$l5 = $t175;
__storeI64($l4 + 368, $l5);
$t176 = __loadI64($l4 + 872);
__storeI64($l4 + 360, $t176);
$t177 = __loadI64($l4 + 864);
__storeI64($l4 + 352, $t177);
$t178 = ($l5 > 0);
if ($t178) { break 43; }
$t179 = ($l5 === -5764607523034234880);
if ($t179) { break 43; }
break 44;
} while (false);
$t180 = $l8;
if ($t180) { break 33; }
$l1 = 0;
do {
$t181 = ($l10 !== 4);
if ($t181) { break 1; }
$t182 = __loadI32($l2);
$l1 = (int)(($t182 === 1701736302));
} while (false);
do {
$t183 = ($l5 < 1);
if ($t183) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t184 = ($l1 === 0);
if ($t184) { break 35; }
break 34;
} while (false);
$t185 = $l8;
if ($t185) { break 29; }
$l1 = 0;
do {
$t186 = ($l10 !== 4);
if ($t186) { break 1; }
$t187 = __loadI32($l2);
$l1 = (int)(($t187 === 1701736302));
} while (false);
do {
$t188 = ($l5 < 1);
if ($t188) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t189 = ($l1 === 0);
if ($t189) { break 31; }
break 30;
} while (false);
$t190 = $l8;
if ($t190) { break 25; }
$l1 = 0;
do {
$t191 = ($l10 !== 4);
if ($t191) { break 1; }
$t192 = __loadI32($l2);
$l1 = (int)(($t192 === 1701736302));
} while (false);
do {
$t193 = ($l5 < 1);
if ($t193) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t194 = ($l1 === 0);
if ($t194) { break 27; }
break 26;
} while (false);
$t195 = $l8;
if ($t195) { break 21; }
$l1 = 0;
do {
$t196 = ($l10 !== 4);
if ($t196) { break 1; }
$t197 = __loadI32($l2);
$l1 = (int)(($t197 === 1701736302));
} while (false);
do {
$t198 = ($l5 < 1);
if ($t198) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t199 = ($l1 === 0);
if ($t199) { break 23; }
break 22;
} while (false);
$t200 = $l8;
if ($t200) { break 17; }
$l1 = 0;
do {
$t201 = ($l10 !== 4);
if ($t201) { break 1; }
$t202 = __loadI32($l2);
$l1 = (int)(($t202 === 1701736302));
} while (false);
do {
$t203 = ($l5 < 1);
if ($t203) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t204 = ($l1 === 0);
if ($t204) { break 19; }
break 18;
} while (false);
do {
$t205 = __loadI64($l4 + 880);
$t206 = ($t205 < 1);
if ($t206) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t207 = $l8;
if ($t207) { break 83; }
break 84;
} while (false);
do {
$t208 = __loadI64($l4 + 880);
$t209 = ($t208 < 1);
if ($t209) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
$t210 = __loadI64($l4 + 856);
$l5 = $t210;
$l9 = (__shru64($l5, 56)) & 31;
$t211 = __loadI64($l4 + 848);
$l6 = $t211;
} while (false);
$l1 = (int)(($l5 < -6917529027641081856));
$t212 = ((($l1) ? $l9 : $l6) === 7);
if ($t212) { break 80; }
break 81;
} while (false);
do {
$t213 = __loadI64($l4 + 880);
$t214 = ($t213 < 1);
if ($t214) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
$t215 = __loadI64($l4 + 856);
$l5 = $t215;
$l9 = (__shru64($l5, 56)) & 31;
$t216 = __loadI64($l4 + 848);
$l6 = $t216;
} while (false);
$l1 = (int)(($l5 < -6917529027641081856));
$t217 = ((($l1) ? $l9 : $l6) === 7);
if ($t217) { break 77; }
break 78;
} while (false);
do {
$t218 = __loadI64($l4 + 880);
$t219 = ($t218 < 1);
if ($t219) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
$t220 = __loadI64($l4 + 856);
$l5 = $t220;
$l9 = (__shru64($l5, 56)) & 31;
$t221 = __loadI64($l4 + 848);
$l6 = $t221;
} while (false);
$l1 = (int)(($l5 < -6917529027641081856));
$t222 = ((($l1) ? $l9 : $l6) === 7);
if ($t222) { break 74; }
break 75;
} while (false);
do {
$t223 = __loadI64($l4 + 880);
$t224 = ($t223 < 1);
if ($t224) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
$t225 = __loadI64($l4 + 856);
$l5 = $t225;
$l9 = (__shru64($l5, 56)) & 31;
$t226 = __loadI64($l4 + 848);
$l6 = $t226;
$t227 = __loadI32($l4 + 840);
$l7 = $t227;
} while (false);
$l1 = (int)(($l5 < -6917529027641081856));
$t228 = ((($l1) ? $l9 : $l6) === 7);
if ($t228) { break 69; }
$l1 = 0;
$t229 = ($l8 === 0);
if ($t229) { break 72; }
break 70;
} while (false);
do {
$t230 = ($l5 < 1);
if ($t230) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t231 = $l8;
if ($t231) { break 59; }
F1013::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
$t232 = __loadI64($l4 + 80);
$l6 = $t232;
$t233 = __loadI64($l4 + 72);
$l5 = $t233;
$t234 = __loadI64($l4 + 880);
$t235 = ($t234 >= 1);
if ($t235) { break 60; }
break 61;
} while (false);
do {
$t236 = ($l5 < 1);
if ($t236) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t237 = $l8;
if ($t237) { break 56; }
break 57;
} while (false);
do {
$t238 = ($l5 < 1);
if ($t238) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t239 = $l8;
if ($t239) { break 53; }
break 54;
} while (false);
do {
$t240 = __loadI64($l4 + 880);
$t241 = ($t240 < 1);
if ($t241) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
$t242 = __loadI64($l4 + 856);
$l5 = $t242;
$l9 = (__shru64($l5, 56)) & 31;
$t243 = __loadI64($l4 + 848);
$l6 = $t243;
} while (false);
$l1 = (int)(($l5 < -6917529027641081856));
$t244 = ((($l1) ? $l9 : $l6) === 7);
if ($t244) { break 48; }
break 49;
} while (false);
do {
$t245 = __loadI64($l4 + 880);
$t246 = ($t245 < 1);
if ($t246) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
$t247 = __loadI64($l4 + 856);
$l5 = $t247;
$l9 = (__shru64($l5, 56)) & 31;
$t248 = __loadI64($l4 + 848);
$l6 = $t248;
} while (false);
$l1 = (int)(($l5 < -6917529027641081856));
$t249 = ((($l1) ? $l9 : $l6) === 7);
if ($t249) { break 45; }
break 46;
} while (false);
$t250 = __loadI64($l4 + 880);
$t251 = ($t250 >= 1);
if ($t251) { break 42; }
break 43;
} while (false);
do {
$t252 = __loadI64($l4 + 880);
$t253 = ($t252 < 1);
if ($t253) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t254 = $l8;
if ($t254) { break 37; }
break 38;
} while (false);
do {
$t255 = __loadI64($l4 + 880);
$t256 = ($t255 < 1);
if ($t256) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t257 = $l8;
if ($t257) { break 32; }
break 33;
} while (false);
do {
$t258 = __loadI64($l4 + 880);
$t259 = ($t258 < 1);
if ($t259) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
$t260 = __loadI64($l4 + 856);
$l5 = $t260;
$l9 = (__shru64($l5, 56)) & 31;
$t261 = __loadI64($l4 + 848);
$l6 = $t261;
} while (false);
$l1 = (int)(($l5 < -6917529027641081856));
$t262 = ((($l1) ? $l9 : $l6) === 7);
if ($t262) { break 29; }
break 30;
} while (false);
do {
$t263 = ($l5 < 1);
if ($t263) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t264 = $l8;
if ($t264) { break 18; }
break 17;
} while (false);
do {
$t265 = ($l5 < 1);
if ($t265) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t266 = __loadI64($l4 + 880);
$t267 = ($t266 < 1);
if ($t267) { break 72; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 72;
} while (false);
$t268 = ($l5 < 1);
if ($t268) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t269 = __loadI64($l4 + 880);
$t270 = ($t269 < 1);
if ($t270) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t271 = __loadI64($l0 + 248);
$t272 = ($t271 < 1);
if ($t272) { break 1; }
F61::run(($l0 + 232) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 236, 0);
__storeI32($l0 + 232, 309776);
__storeI64($l0 + 244, 0);
__storeI32($l0 + 252, 0);
break 70;
} while (false);
F1014::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
do {
$t273 = __loadI64($l4 + 880);
$t274 = ($t273 < 1);
if ($t274) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t275 = __loadI328U($l4 + 520);
$t276 = ($t275 === 0);
if ($t276) { break 69; }
$l1 = ($l0 + 232) & 0xFFFFFFFF;
$l2 = ($l4 + 528) & 0xFFFFFFFF;
do {
$t277 = __loadI64($l0 + 248);
$t278 = ($t277 < 1);
if ($t278) { break 1; }
F61::run($l1);
} while (false);
$t279 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t279);
$t280 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t280);
$t281 = __loadI64($l2);
__storeI64($l1, $t281);
break 69;
} while (false);
$t282 = ($l5 < 1);
if ($t282) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t283 = __loadI64($l4 + 880);
$t284 = ($t283 < 1);
if ($t284) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t285 = __loadI64($l0 + 320);
$t286 = ($t285 < 1);
if ($t286) { break 1; }
F61::run(($l0 + 304) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 308, 0);
__storeI32($l0 + 304, 309776);
__storeI64($l0 + 316, 0);
__storeI32($l0 + 324, 0);
break 67;
} while (false);
F1014::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
do {
$t287 = __loadI64($l4 + 880);
$t288 = ($t287 < 1);
if ($t288) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t289 = __loadI328U($l4 + 552);
$t290 = ($t289 === 0);
if ($t290) { break 66; }
$l1 = ($l0 + 304) & 0xFFFFFFFF;
$l2 = ($l4 + 560) & 0xFFFFFFFF;
do {
$t291 = __loadI64($l0 + 320);
$t292 = ($t291 < 1);
if ($t292) { break 1; }
F61::run($l1);
} while (false);
$t293 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t293);
$t294 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t294);
$t295 = __loadI64($l2);
__storeI64($l1, $t295);
break 66;
} while (false);
$t296 = ($l5 < 1);
if ($t296) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t297 = __loadI64($l4 + 880);
$t298 = ($t297 < 1);
if ($t298) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t299 = __loadI64($l0 + 296);
$t300 = ($t299 < 1);
if ($t300) { break 1; }
F61::run(($l0 + 280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 284, 0);
__storeI32($l0 + 280, 309776);
__storeI64($l0 + 292, 0);
__storeI32($l0 + 300, 0);
break 64;
} while (false);
F1014::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
do {
$t301 = __loadI64($l4 + 880);
$t302 = ($t301 < 1);
if ($t302) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t303 = __loadI328U($l4 + 584);
$t304 = ($t303 === 0);
if ($t304) { break 63; }
$l1 = ($l0 + 280) & 0xFFFFFFFF;
$l2 = ($l4 + 592) & 0xFFFFFFFF;
do {
$t305 = __loadI64($l0 + 296);
$t306 = ($t305 < 1);
if ($t306) { break 1; }
F61::run($l1);
} while (false);
$t307 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t307);
$t308 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t308);
$t309 = __loadI64($l2);
__storeI64($l1, $t309);
break 63;
} while (false);
$t310 = ($l5 < 1);
if ($t310) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t311 = __loadI64($l4 + 880);
$t312 = ($t311 < 1);
if ($t312) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t313 = __loadI64($l0 + 272);
$t314 = ($t313 < 1);
if ($t314) { break 1; }
F61::run(($l0 + 256) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 260, 0);
__storeI32($l0 + 256, 309776);
__storeI64($l0 + 268, 0);
__storeI32($l0 + 276, 0);
break 61;
} while (false);
F1014::run(($l4 + 616) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
do {
$t315 = __loadI64($l4 + 880);
$t316 = ($t315 < 1);
if ($t316) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t317 = __loadI328U($l4 + 616);
$t318 = ($t317 === 0);
if ($t318) { break 60; }
$l1 = ($l0 + 256) & 0xFFFFFFFF;
$l2 = ($l4 + 624) & 0xFFFFFFFF;
do {
$t319 = __loadI64($l0 + 272);
$t320 = ($t319 < 1);
if ($t320) { break 1; }
F61::run($l1);
} while (false);
$t321 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t321);
$t322 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t322);
$t323 = __loadI64($l2);
__storeI64($l1, $t323);
break 60;
} while (false);
$t324 = ($l5 < 1);
if ($t324) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t325 = __loadI64($l4 + 880);
$t326 = ($t325 < 1);
if ($t326) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t327 = __loadI64($l0 + 272);
$t328 = ($t327 < 1);
if ($t328) { break 1; }
F61::run(($l0 + 256) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 260, 0);
__storeI32($l0 + 256, 309776);
__storeI64($l0 + 268, 0);
__storeI32($l0 + 276, 0);
do {
$t329 = __loadI64($l0 + 296);
$t330 = ($t329 < 1);
if ($t330) { break 1; }
F61::run(($l0 + 280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 284, 0);
__storeI32($l0 + 280, 309776);
__storeI64($l0 + 292, 0);
__storeI32($l0 + 300, 0);
do {
$t331 = __loadI64($l0 + 320);
$t332 = ($t331 < 1);
if ($t332) { break 1; }
F61::run(($l0 + 304) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 308, 0);
__storeI32($l0 + 304, 309776);
__storeI64($l0 + 316, 0);
__storeI32($l0 + 324, 0);
break 58;
} while (false);
F1014::run(($l4 + 648) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
do {
$t333 = __loadI64($l4 + 880);
$t334 = ($t333 < 1);
if ($t334) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t335 = __loadI328U($l4 + 648);
$t336 = ($t335 === 0);
if ($t336) { break 57; }
$t337 = __loadI64($l4 + 672);
$l5 = $t337;
__storeI64($l4 + 320, $l5);
$t338 = __loadI64($l4 + 664);
__storeI64($l4 + 312, $t338);
$t339 = __loadI64($l4 + 656);
__storeI64($l4 + 304, $t339);
do {
do {
$t340 = ($l5 > 0);
if ($t340) { break 1; }
$t341 = ($l5 !== -5764607523034234880);
if ($t341) { break 2; }
} while (false);
F179::run(($l4 + 304) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 656) & 0xFFFFFFFF;
$l2 = ($l0 + 256) & 0xFFFFFFFF;
do {
$t342 = __loadI64($l0 + 272);
$t343 = ($t342 < 1);
if ($t343) { break 1; }
F61::run($l2);
} while (false);
$t344 = __loadI64($l4 + 320);
__storeI64($l2 + 16, $t344);
$t345 = __loadI64($l4 + 312);
__storeI64($l2 + 8, $t345);
$t346 = __loadI64($l4 + 304);
__storeI64($l2, $t346);
$t347 = __loadI64($l1);
__storeI64($l4 + 280, $t347);
$t348 = __loadI64($l1 + 8);
__storeI64($l4 + 288, $t348);
$t349 = __loadI64($l1 + 16);
$l5 = $t349;
__storeI64($l4 + 296, $l5);
do {
do {
$t350 = ($l5 > 0);
if ($t350) { break 1; }
$t351 = ($l5 !== -5764607523034234880);
if ($t351) { break 2; }
} while (false);
F179::run(($l4 + 280) & 0xFFFFFFFF);
} while (false);
$l2 = ($l0 + 280) & 0xFFFFFFFF;
do {
$t352 = __loadI64($l0 + 296);
$t353 = ($t352 < 1);
if ($t353) { break 1; }
F61::run($l2);
} while (false);
$t354 = __loadI64($l4 + 296);
__storeI64($l2 + 16, $t354);
$t355 = __loadI64($l4 + 288);
__storeI64($l2 + 8, $t355);
$t356 = __loadI64($l4 + 280);
__storeI64($l2, $t356);
$l2 = ($l0 + 304) & 0xFFFFFFFF;
do {
$t357 = __loadI64($l0 + 320);
$t358 = ($t357 < 1);
if ($t358) { break 1; }
F61::run($l2);
} while (false);
$t359 = __loadI64($l1 + 16);
__storeI64($l2 + 16, $t359);
$t360 = __loadI64($l1 + 8);
__storeI64($l2 + 8, $t360);
$t361 = __loadI64($l1);
__storeI64($l2, $t361);
break 57;
} while (false);
$t362 = __loadI64($l4 + 880);
$l5 = $t362;
__storeI64($l4 + 344, $l5);
$t363 = __loadI64($l4 + 872);
__storeI64($l4 + 336, $t363);
$t364 = __loadI64($l4 + 864);
__storeI64($l4 + 328, $t364);
$t365 = ($l5 > 0);
if ($t365) { break 2; }
$t366 = ($l5 === -5764607523034234880);
if ($t366) { break 2; }
break 3;
} while (false);
do {
$t367 = __loadI64($l4 + 880);
$t368 = ($t367 < 1);
if ($t368) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t369 = __loadI64($l0 + 344);
$t370 = ($t369 < 1);
if ($t370) { break 1; }
F61::run(($l0 + 328) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 332, 0);
__storeI32($l0 + 328, 309776);
__storeI64($l0 + 340, 0);
__storeI32($l0 + 348, 0);
break 55;
} while (false);
F179::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
do {
$t371 = __loadI64($l4 + 880);
$t372 = ($t371 < 1);
if ($t372) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 328) & 0xFFFFFFFF;
do {
$t373 = __loadI64($l0 + 344);
$t374 = ($t373 < 1);
if ($t374) { break 1; }
F61::run($l1);
} while (false);
$t375 = __loadI64($l4 + 344);
__storeI64($l1 + 16, $t375);
$t376 = __loadI64($l4 + 336);
__storeI64($l1 + 8, $t376);
$t377 = __loadI64($l4 + 328);
__storeI64($l1, $t377);
break 53;
} while (false);
$t378 = ($l5 < 1);
if ($t378) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t379 = __loadI64($l4 + 880);
$t380 = ($t379 < 1);
if ($t380) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t381 = __loadI64($l0 + 368);
$t382 = ($t381 < 1);
if ($t382) { break 1; }
F61::run(($l0 + 352) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 356, 0);
__storeI32($l0 + 352, 309776);
__storeI64($l0 + 364, 0);
__storeI32($l0 + 372, 0);
break 51;
} while (false);
F179::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
do {
$t383 = __loadI64($l4 + 880);
$t384 = ($t383 < 1);
if ($t384) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 352) & 0xFFFFFFFF;
do {
$t385 = __loadI64($l0 + 368);
$t386 = ($t385 < 1);
if ($t386) { break 1; }
F61::run($l1);
} while (false);
$t387 = __loadI64($l4 + 368);
__storeI64($l1 + 16, $t387);
$t388 = __loadI64($l4 + 360);
__storeI64($l1 + 8, $t388);
$t389 = __loadI64($l4 + 352);
__storeI64($l1, $t389);
break 49;
} while (false);
$t390 = ($l5 < 1);
if ($t390) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t391 = __loadI64($l4 + 880);
$t392 = ($t391 < 1);
if ($t392) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t393 = __loadI64($l0 + 224);
$t394 = ($t393 < 1);
if ($t394) { break 1; }
F61::run(($l0 + 208) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 212, 0);
__storeI32($l0 + 208, 309776);
__storeI64($l0 + 220, 0);
__storeI32($l0 + 228, 0);
break 47;
} while (false);
F1014::run(($l4 + 680) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF);
do {
$t395 = __loadI64($l4 + 880);
$t396 = ($t395 < 1);
if ($t396) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t397 = __loadI328U($l4 + 680);
$t398 = ($t397 === 0);
if ($t398) { break 46; }
$l1 = ($l0 + 208) & 0xFFFFFFFF;
$l2 = ($l4 + 688) & 0xFFFFFFFF;
do {
$t399 = __loadI64($l0 + 224);
$t400 = ($t399 < 1);
if ($t400) { break 1; }
F61::run($l1);
} while (false);
$t401 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t401);
$t402 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t402);
$t403 = __loadI64($l2);
__storeI64($l1, $t403);
break 46;
} while (false);
$t404 = __loadI32($l4 + 840);
$t405 = F20::run(($l1) ? (($l4 + 840) & 0xFFFFFFFF) : $t404, 268444, 7);
$t406 = $t405;
if ($t406) { break 1; }
do {
$t407 = ($l5 < 1);
if ($t407) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 456, 0);
break 45;
} while (false);
do {
do {
$t408 = $l8;
if ($t408) { break 1; }
$l1 = (int)(($l5 < -6917529027641081856));
$l10 = ($l1) ? ((__shru64($l5, 56)) & 31) : $l6;
$t409 = __loadI32($l4 + 840);
$l7 = ($l1) ? (($l4 + 840) & 0xFFFFFFFF) : $t409;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = 0;
$t410 = !__ltu64($l11, $l10);
if ($t410) { break 3; }
$l1 = ($l7 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t411 = ($l10 === $l5);
if ($t411) { break 4; }
do {
do {
$t412 = __loadI648U($l1);
$l6 = $t412;
$t413 = __ltu64(32, $l6);
if ($t413) { break 1; }
$t414 = (((__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1;
if ($t414) { break 2; }
} while (false);
$l11 = (__ltu64($l5, $l10)) ? $l10 : $l5;
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t415 = !__ltu64($l6, $l10);
if ($t415) { break 1; }
$t416 = __loadI648U($l1);
$l9 = $t416;
$t417 = __ltu64(32, $l9);
if ($t417) { break 2; }
$t418 = (((((__shru64(4294981120, $l9)) & 0xFFFFFFFF)) & 1) === 0);
if ($t418) { break 2; }
$l11 = $l6;
} while (false);
F308::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 840) & 0xFFFFFFFF, $l5, $l11, 1, 3829674283);
$t419 = __loadI32($l4 + 212);
__storeI32($l4 + 892, $t419);
$t420 = __loadI32($l4 + 208);
$l8 = $t420;
__storeI32($l4 + 888, $l8);
$t421 = __loadI64($l4 + 224);
$l5 = $t421;
$t422 = __loadI64($l4 + 216);
$l12 = (int)(($l5 < -6917529027641081856));
$l5 = __add64((($l12) ? ((__shru64($l5, 56)) & 31) : $t422), -4);
$l1 = ($l5 & 0xFFFFFFFF);
$t423 = __ltu64(2, $l5);
if ($t423) { continue 5; }
do {
do {
do {
$t424 = $l1;
if ($t424 === 0) { break 2; } elseif ($t424 === 1) { continue 8; } elseif ($t424 === 2) { break 1; } else { break 2; }
} while (false);
$l1 = ($l12) ? (($l4 + 888) & 0xFFFFFFFF) : $l8;
$t425 = F20::run($l1, 271178, 6);
$t426 = $t425;
if ($t426) { break 2; }
$l2 = 1;
break 9;
} while (false);
$t427 = __loadI32((($l12) ? (($l4 + 888) & 0xFFFFFFFF) : $l8));
$t428 = ($t427 !== 1819044198);
if ($t428) { continue 6; }
break 8;
} while (false);
$t429 = F20::run($l1, 268421, 6);
$t430 = $t429;
if ($t430) { continue 5; }
break 7;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
break;
}
} while (false);
$t431 = ($l5 < 1);
if ($t431) { break 45; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
break 45;
} while (false);
do {
$t432 = __loadI64($l4 + 856);
$t433 = ($t432 < 1);
if ($t433) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 456, $l2);
break 44;
} while (false);
$l1 = 0;
$t434 = __loadI64($l4 + 856);
$t435 = ($t434 < 1);
if ($t435) { break 3; }
break 2;
} while (false);
$l1 = 0;
do {
$t436 = __loadI64($l4 + 856);
$l5 = $t436;
$t437 = __loadI64($l4 + 848);
$l2 = (int)(($l5 < -6917529027641081856));
$t438 = ((($l2) ? ((__shru64($l5, 56)) & 31) : $t437) !== 18);
if ($t438) { break 1; }
$t439 = __loadI32($l4 + 840);
$t440 = F20::run(($l2) ? (($l4 + 840) & 0xFFFFFFFF) : $t439, 271166, 18);
$l1 = (int)(($t440 === 0));
} while (false);
$t441 = ($l5 < 1);
if ($t441) { break 2; }
} while (false);
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 455, $l1);
break 40;
} while (false);
$l1 = 0;
$t442 = __loadI64($l4 + 856);
$t443 = ($t442 < 1);
if ($t443) { break 3; }
break 2;
} while (false);
$l1 = 0;
do {
$t444 = __loadI64($l4 + 856);
$l5 = $t444;
$t445 = __loadI64($l4 + 848);
$l2 = (int)(($l5 < -6917529027641081856));
$t446 = ((($l2) ? ((__shru64($l5, 56)) & 31) : $t445) !== 7);
if ($t446) { break 1; }
$t447 = __loadI32($l4 + 840);
$t448 = F20::run(($l2) ? (($l4 + 840) & 0xFFFFFFFF) : $t447, 270958, 7);
$l1 = (int)(($t448 === 0));
} while (false);
$t449 = ($l5 < 1);
if ($t449) { break 2; }
} while (false);
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 454, $l1);
break 36;
} while (false);
F61::run(($l4 + 864) & 0xFFFFFFFF);
$t450 = __loadI64($l4 + 856);
$l5 = $t450;
$l9 = (__shru64($l5, 56)) & 31;
$t451 = __loadI64($l4 + 848);
$l6 = $t451;
} while (false);
do {
$l1 = (int)(($l5 < -6917529027641081856));
$t452 = ((($l1) ? $l9 : $l6) !== 7);
if ($t452) { break 1; }
$t453 = __loadI32($l4 + 840);
$t454 = F20::run(($l1) ? (($l4 + 840) & 0xFFFFFFFF) : $t453, 268444, 7);
$t455 = $t454;
if ($t455) { break 1; }
do {
$t456 = ($l5 < 1);
if ($t456) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t457 = __loadI64($l0 + 200);
$t458 = ($t457 < 1);
if ($t458) { break 1; }
F61::run(($l0 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 200, 0);
__storeI64($l0 + 192, 4);
__storeI32($l0 + 188, 0);
__storeI32($l0 + 184, 267030);
break 35;
} while (false);
do {
$t459 = $l8;
if ($t459) { break 1; }
$l1 = ($l0 + 184) & 0xFFFFFFFF;
do {
$t460 = __loadI64($l0 + 200);
$t461 = ($t460 < 1);
if ($t461) { break 1; }
F61::run($l1);
} while (false);
$t462 = __loadI64($l4 + 856);
__storeI64($l1 + 16, $t462);
$t463 = __loadI64($l4 + 848);
__storeI64($l1 + 8, $t463);
$t464 = __loadI64($l4 + 840);
__storeI64($l1, $t464);
break 35;
} while (false);
$t465 = ($l5 < 1);
if ($t465) { break 34; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
break 34;
} while (false);
$t466 = __loadI32($l4 + 840);
$t467 = F20::run(($l1) ? (($l4 + 840) & 0xFFFFFFFF) : $t466, 268444, 7);
$t468 = $t467;
if ($t468) { break 1; }
do {
$t469 = ($l5 < 1);
if ($t469) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t470 = __loadI64($l0 + 176);
$t471 = ($t470 < 1);
if ($t471) { break 1; }
F61::run(($l0 + 160) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 176, 0);
__storeI64($l0 + 168, 5);
__storeI32($l0 + 164, 0);
__storeI32($l0 + 160, 263733);
break 33;
} while (false);
do {
$t472 = $l8;
if ($t472) { break 1; }
$l1 = ($l0 + 160) & 0xFFFFFFFF;
do {
$t473 = __loadI64($l0 + 176);
$t474 = ($t473 < 1);
if ($t474) { break 1; }
F61::run($l1);
} while (false);
$t475 = __loadI64($l4 + 856);
__storeI64($l1 + 16, $t475);
$t476 = __loadI64($l4 + 848);
__storeI64($l1 + 8, $t476);
$t477 = __loadI64($l4 + 840);
__storeI64($l1, $t477);
break 33;
} while (false);
$t478 = ($l5 < 1);
if ($t478) { break 32; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
break 32;
} while (false);
$t479 = __loadI32($l4 + 840);
$t480 = F20::run(($l1) ? (($l4 + 840) & 0xFFFFFFFF) : $t479, 268444, 7);
$t481 = $t480;
if ($t481) { break 1; }
do {
$t482 = ($l5 < 1);
if ($t482) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 450, 0);
break 31;
} while (false);
do {
$t483 = $l8;
if ($t483) { break 1; }
__storeI64($l4 + 392, 0);
__storeI64($l4 + 384, 16);
__storeI32($l4 + 380, 0);
__storeI32($l4 + 376, 290719);
$t484 = F58::run(($l4 + 376) & 0xFFFFFFFF, ($l4 + 840) & 0xFFFFFFFF);
$l1 = $t484;
do {
$t485 = __loadI64($l4 + 856);
$t486 = ($t485 < 1);
if ($t486) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 450, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
break 31;
} while (false);
$t487 = ($l5 < 1);
if ($t487) { break 30; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
break 30;
} while (false);
$t488 = F20::run($l2, 268444, 7);
$t489 = $t488;
if ($t489) { break 1; }
do {
$t490 = ($l5 < 1);
if ($t490) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
do {
$t491 = __loadI64($l4 + 880);
$t492 = ($t491 < 1);
if ($t492) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 440, 400);
break 29;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t493 = $l8;
if ($t493) { break 1; }
__storeI64($l4 + 416, 0);
__storeI64($l4 + 408, 28);
__storeI32($l4 + 404, 0);
__storeI32($l4 + 400, 284862);
$t494 = F58::run(($l4 + 400) & 0xFFFFFFFF, ($l4 + 840) & 0xFFFFFFFF);
$l1 = $t494;
do {
$t495 = __loadI64($l4 + 856);
$t496 = ($t495 < 1);
if ($t496) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t497 = $l1;
if ($t497 === 0) { break 3; } elseif ($t497 === 1) { break 4; } elseif ($t497 === 2) { break 5; } elseif ($t497 === 3) { break 6; } else { break 2; }
} while (false);
do {
$t498 = ($l5 < 1);
if ($t498) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t499 = __loadI64($l4 + 880);
$t500 = ($t499 < 1);
if ($t500) { break 34; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 34;
} while (false);
$t501 = F1015::run(($l4 + 864) & 0xFFFFFFFF, 400.0);
$l3 = $t501;
do {
$t502 = __loadI64($l4 + 880);
$t503 = ($t502 < 1);
if ($t503) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$l13 = (($l3 > (900.0))) ? (900.0) : $l3;
$l1 = (($l3 < (100.0))) ? 100 : ((($l13 != $l13)) ? 0 : (__sat_u32((__fmin((__fmax($l13, (0.0))), (65535.0))))));
break 5;
} while (false);
$l1 = 700;
$t504 = __loadI64($l4 + 880);
$t505 = ($t504 < 1);
if ($t505) { break 4; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 4;
} while (false);
$l1 = 700;
$t506 = __loadI64($l4 + 880);
$t507 = ($t506 < 1);
if ($t507) { break 3; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 3;
} while (false);
$l1 = 400;
$t508 = __loadI64($l4 + 880);
$t509 = ($t508 < 1);
if ($t509) { break 2; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = 300;
$t510 = __loadI64($l4 + 880);
$t511 = ($t510 < 1);
if ($t511) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 440, $l1);
break 28;
} while (false);
$t512 = __loadI64($l4 + 880);
$t513 = ($t512 < 1);
if ($t513) { break 27; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 27;
} while (false);
$t514 = __loadF64($l0 + 416);
$l3 = $t514;
F1012::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF, $l3, $l3);
$t515 = __loadI64($l4 + 168);
$l5 = $t515;
$t516 = __loadI64($l4 + 160);
$l6 = $t516;
do {
$t517 = __loadI64($l4 + 880);
$t518 = ($t517 < 1);
if ($t518) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t519 = ($l6 !== 1);
if ($t519) { break 26; }
$t520 = (((int)(((\unpack('e', \pack('q', $l5))[1]) > (0.0)))) === 0);
if ($t520) { break 26; }
__storeI64($l0 + 416, $l5);
break 26;
} while (false);
$t521 = __loadI64($l4 + 880);
$t522 = ($t521 < 1);
if ($t522) { break 25; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 25;
} while (false);
F1016::run(($l4 + 736) & 0xFFFFFFFF, ($l4 + 864) & 0xFFFFFFFF, 44);
do {
$t523 = __loadI64($l4 + 880);
$t524 = ($t523 < 1);
if ($t524) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$l14 = 0;
$l2 = 0;
$t525 = __loadI64($l4 + 744);
$l9 = $t525;
$l11 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t526 = __loadI32($l4 + 736);
$l7 = $t526;
$l1 = ($l7 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t527 = ($l9 === $l6);
if ($t527) { break 2; }
F59::run(($l4 + 136) & 0xFFFFFFFF, $l1);
$t528 = __loadI64($l4 + 152);
$l5 = $t528;
__storeI64($l4 + 728, $l5);
$t529 = __loadI64($l4 + 144);
$l10 = $t529;
__storeI64($l4 + 720, $l10);
$t530 = __loadI64($l4 + 136);
__storeI64($l4 + 712, $t530);
do {
$t531 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l10) === 0);
if ($t531) { break 1; }
do {
$t532 = __ltu64($l11, $l14);
if ($t532) { break 1; }
F68::run(($l4 + 120) & 0xFFFFFFFF, $l2, $l11, $l14, 24, 2743731083);
$t533 = __loadI32($l4 + 120);
$l2 = $t533;
$t534 = __loadI64($l4 + 128);
$l14 = $t534;
} while (false);
$l6 = __add64($l6, 1);
$t535 = __loadI64($l4 + 712);
$l5 = $t535;
$t536 = __loadI64($l4 + 720);
$l10 = $t536;
$l1 = ($l2 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t537 = __loadI64($l4 + 728);
__storeI64($l1 + 16, $t537);
__storeI64($l1 + 8, $l10);
__storeI64($l1, $l5);
$l11 = __add64($l11, 1);
continue 4;
} while (false);
do {
$t538 = ($l5 < 1);
if ($t538) { break 1; }
F61::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
$l6 = __add64($l6, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t539 = __loadI64($l4 + 744);
$t540 = __loadI64($l4 + 752);
F69::run($l7, $t539, $t540);
do {
$t541 = ($l11 === 0);
if ($t541) { break 1; }
$t542 = __loadI32($l0 + 136);
$t543 = __loadI64($l0 + 144);
$t544 = __loadI64($l0 + 152);
F69::run($t542, $t543, $t544);
__storeI64($l0 + 152, $l14);
__storeI64($l0 + 144, $l11);
__storeI32($l0 + 140, 0);
__storeI32($l0 + 136, $l2);
break 25;
} while (false);
F69::run($l2, 0, $l14);
break 24;
} while (false);
do {
$t545 = __loadI64($l4 + 880);
$t546 = ($t545 < 1);
if ($t546) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 392, 4607182418800017408);
break 23;
} while (false);
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t547 = ($l5 !== 1);
if ($t547) { break 21; }
__storeI64($l0 + 392, $l6);
break 21;
} while (false);
$t548 = F20::run($l2, 268444, 7);
$t549 = ($t548 === 0);
if ($t549) { break 2; }
} while (false);
$l1 = 0;
break 2;
} while (false);
$t550 = ($l5 < 1);
if ($t550) { break 2; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t551 = ($l5 < 1);
if ($t551) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
$t552 = ($l1 === 0);
if ($t552) { break 2; }
} while (false);
do {
$t553 = __loadI64($l4 + 880);
$t554 = ($t553 < 1);
if ($t554) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 112) & 0xFFFFFFFF;
do {
$t555 = __loadI64($l0 + 128);
$t556 = ($t555 === 0);
if ($t556) { break 1; }
$t557 = __loadI6432U($l1);
F70::run($t557);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
break 16;
} while (false);
do {
$t558 = $l8;
if ($t558) { break 1; }
$t559 = __loadF64($l0 + 416);
$l15 = $t559;
$l9 = 0;
$t560 = F1017::run(($l4 + 864) & 0xFFFFFFFF, 0);
$l10 = $t560;
$t561 = __loadI64($l4 + 880);
$l5 = $t561;
$t562 = __loadI64($l4 + 872);
$l1 = (int)(($l5 < -6917529027641081856));
$l6 = ($l1) ? ((__shru64($l5, 56)) & 31) : $t562;
$t563 = __loadI32($l4 + 864);
$l7 = ($l1) ? (($l4 + 864) & 0xFFFFFFFF) : $t563;
$l8 = 0;
$l11 = 0;
$l16 = 0;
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
$t564 = !__ltu64($l10, $l6);
if ($t564) { break 1; }
$l12 = ($l10 & 0xFFFFFFFF);
$l1 = ($l7 + $l12) & 0xFFFFFFFF;
$l5 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t565 = ($l6 !== $l5);
if ($t565) { break 1; }
$l5 = $l6;
break 4;
} while (false);
$t566 = __loadI328U($l1);
$l2 = $t566;
$t567 = ((int)(($l2 < 33))) & (((__shru64(4294981120, $l2)) & 0xFFFFFFFF));
if ($t567) { break 3; }
$t568 = ($l2 === 44);
if ($t568) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$t569 = $l8 & 1;
if ($t569) { break 5; }
$t570 = ($l11 === 0);
if ($t570) { break 4; }
break 3;
} while (false);
do {
do {
$t571 = __ltu64($l5, $l10);
if ($t571) { break 1; }
$t572 = !__ltu64($l6, $l5);
if ($t572) { break 2; }
} while (false);
F41::run(1340468264, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l7 + $l12) & 0xFFFFFFFF;
$t573 = __loadI328S($l1);
$t574 = (__s32($t573) <= __s32(4294967231));
if ($t574) { break 5; }
do {
$t575 = ($l5 === $l6);
if ($t575) { break 1; }
$t576 = __loadI328S((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t577 = (__s32($t576) <= __s32(4294967231));
if ($t577) { break 7; }
} while (false);
__storeI64($l4 + 904, -5764607523034234880);
__storeI32($l4 + 892, 0);
__storeI32($l4 + 888, $l1);
__storeI64($l4 + 896, __sub64($l5, $l10));
F1012::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 888) & 0xFFFFFFFF, $l3, $l15);
do {
$t578 = __loadI64($l4 + 40);
$t579 = ($t578 !== 1);
if ($t579) { break 1; }
do {
$t580 = __loadI64($l4 + 48);
$l10 = $t580;
$l13 = \unpack('e', \pack('q', $l10))[1];
$t581 = (((int)(($l13 < (0.0)))) === 0);
if ($t581) { break 1; }
$t582 = (((int)(($l11 === 0))) === 0);
if ($t582) { break 4; }
break 5;
} while (false);
do {
$t583 = __ltu64($l9, $l11);
if ($t583) { break 1; }
$t584 = ($l9 === -1);
if ($t584) { break 9; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l16, $l9, $l11, 8, 2680936529);
$t585 = __loadI32($l4 + 24);
$l16 = $t585;
$t586 = __loadI64($l4 + 32);
$l11 = $t586;
} while (false);
$l8 = ((int)(($l13 > (0.0)))) | $l8;
__storeI64((($l16 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l9 = __add64($l9, 1);
$t587 = F1017::run(($l4 + 864) & 0xFFFFFFFF, $l5);
$l10 = $t587;
continue 2;
} while (false);
break;
}
$t588 = ($l11 === 0);
if ($t588) { break 2; }
} while (false);
F70::run($l16);
} while (false);
$l9 = 0;
$l16 = 0;
$l11 = 0;
} while (false);
do {
$t589 = __loadI64($l4 + 880);
$t590 = ($t589 < 1);
if ($t590) { break 1; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
do {
$t591 = __loadI64($l0 + 128);
$t592 = ($t591 === 0);
if ($t592) { break 1; }
$t593 = __loadI6432U($l0 + 112);
F70::run($t593);
} while (false);
__storeI64($l0 + 128, $l11);
__storeI64($l0 + 120, $l9);
__storeI32($l0 + 116, 0);
__storeI32($l0 + 112, $l16);
break 19;
} while (false);
F46::run(1340468264, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1340468264, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1340468264, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t594 = __loadI64($l4 + 880);
$t595 = ($t594 < 1);
if ($t595) { break 15; }
F61::run(($l4 + 864) & 0xFFFFFFFF);
break 15;
} while (false);
do {
$l1 = ($l1) ? (($l4 + 840) & 0xFFFFFFFF) : $l7;
$t596 = F20::run($l1, 268444, 7);
$t597 = $t596;
if ($t597) { break 1; }
do {
$t598 = ($l5 < 1);
if ($t598) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 449, 0);
break 15;
} while (false);
$t599 = ($l8 === 0);
if ($t599) { break 2; }
} while (false);
$t600 = ($l5 < 1);
if ($t600) { break 13; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
break 13;
} while (false);
$t601 = F20::run($l1, 272172, 7);
$l1 = (int)(($t601 === 0));
} while (false);
do {
$t602 = ($l5 < 1);
if ($t602) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 449, $l1);
break 11;
} while (false);
$t603 = __loadI32($l4 + 840);
$t604 = F20::run(($l1) ? (($l4 + 840) & 0xFFFFFFFF) : $t603, 268444, 7);
$t605 = $t604;
if ($t605) { break 1; }
do {
$t606 = ($l5 < 1);
if ($t606) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 448, 0);
break 10;
} while (false);
do {
$t607 = $l8;
if ($t607) { break 1; }
__storeI64($l4 + 440, 0);
__storeI64($l4 + 432, 13);
__storeI32($l4 + 428, 0);
__storeI32($l4 + 424, 288926);
$t608 = F58::run(($l4 + 424) & 0xFFFFFFFF, ($l4 + 840) & 0xFFFFFFFF);
$l1 = $t608;
do {
$t609 = __loadI64($l4 + 856);
$t610 = ($t609 < 1);
if ($t610) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 448, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
break 10;
} while (false);
$t611 = ($l5 < 1);
if ($t611) { break 9; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
break 9;
} while (false);
$t612 = __loadI32($l4 + 840);
$t613 = F20::run(($l1) ? (($l4 + 840) & 0xFFFFFFFF) : $t612, 268444, 7);
$t614 = $t613;
if ($t614) { break 1; }
do {
$t615 = ($l5 < 1);
if ($t615) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 447, 0);
break 8;
} while (false);
do {
$t616 = $l8;
if ($t616) { break 1; }
__storeI64($l4 + 464, 0);
__storeI64($l4 + 456, 14);
__storeI32($l4 + 452, 0);
__storeI32($l4 + 448, 291021);
$t617 = F58::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 840) & 0xFFFFFFFF);
$l1 = $t617;
do {
$t618 = __loadI64($l4 + 856);
$t619 = ($t618 < 1);
if ($t619) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 447, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
break 8;
} while (false);
$t620 = ($l5 < 1);
if ($t620) { break 7; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
break 7;
} while (false);
$t621 = __loadI32($l4 + 840);
$t622 = F20::run(($l1) ? (($l4 + 840) & 0xFFFFFFFF) : $t621, 268444, 7);
$t623 = $t622;
if ($t623) { break 1; }
do {
$t624 = ($l5 < 1);
if ($t624) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 452, 1);
break 6;
} while (false);
do {
$t625 = $l8;
if ($t625) { break 1; }
__storeI64($l4 + 488, 0);
__storeI64($l4 + 480, 17);
__storeI32($l4 + 476, 0);
__storeI32($l4 + 472, 290981);
$t626 = F1018::run(($l4 + 472) & 0xFFFFFFFF, ($l4 + 840) & 0xFFFFFFFF);
$l1 = $t626;
do {
$t627 = __loadI64($l4 + 856);
$t628 = ($t627 < 1);
if ($t628) { break 1; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 452, ($l1 ^ 4294967295) & 1);
break 6;
} while (false);
$t629 = ($l5 < 1);
if ($t629) { break 5; }
F61::run(($l4 + 840) & 0xFFFFFFFF);
break 5;
} while (false);
$l1 = 0;
$t630 = __loadI64($l4 + 856);
$t631 = ($t630 < 1);
if ($t631) { break 3; }
break 2;
} while (false);
$l1 = 0;
do {
$t632 = __loadI64($l4 + 856);
$l5 = $t632;
$t633 = __loadI64($l4 + 848);
$l2 = (int)(($l5 < -6917529027641081856));
$t634 = ((($l2) ? ((__shru64($l5, 56)) & 31) : $t633) !== 4);
if ($t634) { break 1; }
$t635 = __loadI32($l4 + 840);
$t636 = __loadI32((($l2) ? (($l4 + 840) & 0xFFFFFFFF) : $t635));
$l1 = (int)(($t636 === 1701736302));
} while (false);
$t637 = ($l5 < 1);
if ($t637) { break 2; }
} while (false);
F61::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 453, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 912) & 0xFFFFFFFF;
}
}
