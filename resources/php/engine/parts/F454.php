<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F454 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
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
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0.0;
$l71 = 0.0;
$l72 = 0.0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l30 = ($__bloodpdfEngineG0 - 14064) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l30;
__fill($__bloodpdfEngineM, ($l30 + 9600) & 0xFFFFFFFF, 0, 40);
$l31 = \unpack('q', \pack('e', $l3))[1];
$l32 = (($l3 < (1.0))) ? (1.0) : ((__ltu64(9218868437227405312, ($l31 & 9223372036854775807))) ? (1.0) : ((($l3 > (1.0))) ? $l3 : (\unpack('e', \pack('q', ($l31 & 4607182418800017408)))[1])));
$l31 = \unpack('q', \pack('e', $l2))[1];
$l33 = (($l2 < (1.0))) ? (1.0) : ((__ltu64(9218868437227405312, ($l31 & 9223372036854775807))) ? (1.0) : ((($l2 > (1.0))) ? $l2 : (\unpack('e', \pack('q', ($l31 & 4607182418800017408)))[1])));
$l34 = ($l19 & 0xFFFFFFFF);
$l35 = ((($l30 + 9600) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ((($l30 + 13912) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l37 = ((($l30 + 13184) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l38 = ((($l30 + 13992) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = ((($l30 + 10072) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l40 = ((($l30 + 9872) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l41 = ((($l30 + 13152) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l42 = (($l30 + 9832) & 0xFFFFFFFF) | 1;
$l43 = ($l30 + 9844) & 0xFFFFFFFF;
$l44 = ((($l30 + 9832) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 328);
$l45 = $t0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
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
$l50 = $l49;
$t1 = ($l50 === $l45);
if ($t1) { break 1; }
$l49 = __add64($l50, 1);
$t2 = __loadI32($l1 + 320);
$l51 = ($t2 + (__mul32((($l50 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$t3 = __loadI64($l51 + 232);
$l31 = $t3;
$t4 = ($l31 === 0);
if ($t4) { continue 11; }
$t5 = __loadI32($l51 + 224);
F434::run(($l30 + 10152) & 0xFFFFFFFF, $t5, $l31);
do {
$t6 = __loadI328U($l30 + 9600);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
F424::run(($l30 + 9600) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l30 + 9600) & 0xFFFFFFFF, ($l30 + 10152) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l30 + 304) & 0xFFFFFFFF, ($l30 + 9600) & 0xFFFFFFFF, 40);
F435::run(($l30 + 304) & 0xFFFFFFFF, ($l30 + 9600) & 0xFFFFFFFF);
do {
do {
$t8 = __loadI328U($l30 + 304);
$l52 = $t8;
$t9 = ($l52 === 0);
if ($t9) { break 1; }
$t10 = __loadI64($l35);
$l31 = $t10;
__storeI64($l35, 0);
$t11 = __loadI64($l35 + 8);
$l53 = $t11;
__storeI64($l35 + 8, 0);
$t12 = __loadI64($l35 + 16);
$l54 = $t12;
__storeI64($l35 + 16, 0);
__storeI64($l30 + 9656, $l54);
__storeI64($l30 + 9648, $l53);
__storeI64($l30 + 9640, $l31);
$t13 = __loadI328U($l30 + 9632);
$t14 = F436::run(($l30 + 9640) & 0xFFFFFFFF, $t13, $l20, $l21, $l22, $l23, $l24, $l25);
$l31 = $t14;
do {
$t15 = __loadI64($l30 + 9656);
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F61::run(($l30 + 9640) & 0xFFFFFFFF);
} while (false);
$l53 = __shru64($l31, 32);
$l55 = ((($l31 & 255) === 1)) ? ((__ltu64($l53, $l19)) ? (($l53 & 0xFFFFFFFF)) : 4294967295) : 4294967295;
$l53 = 0;
$l56 = 0;
$l57 = 309776;
$l31 = 0;
break 2;
} while (false);
$t17 = __loadI32($l51 + 224);
$l55 = $t17;
$t18 = __loadI64($l51 + 232);
$l31 = $t18;
__storeI64($l30 + 10152, 0);
__storeI64($l30 + 10160, 0);
__storeI64($l30 + 10168, 0);
__storeI64($l30 + 10176, 0);
$l55 = (($l31 === 0)) ? 437376 : $l55;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l31 === 0);
if ($t19) { break 2; }
$l56 = 32;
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
$t20 = __loadI328U($l55);
$t21 = $t20;
if ($t21 === 0) { break 4; } elseif ($t21 === 1) { break 9; } elseif ($t21 === 2) { break 5; } elseif ($t21 === 3) { break 1; } elseif ($t21 === 4) { break 6; } elseif ($t21 === 5) { break 3; } elseif ($t21 === 6) { break 2; } elseif ($t21 === 7) { break 7; } elseif ($t21 === 8) { break 8; } elseif ($t21 === 9) { break 23; } elseif ($t21 === 10) { break 23; } elseif ($t21 === 11) { break 23; } elseif ($t21 === 12) { break 23; } elseif ($t21 === 13) { break 23; } elseif ($t21 === 14) { break 23; } elseif ($t21 === 15) { break 23; } else { break 4; }
} while (false);
$t22 = __loadI64((($l55 + 24) & 0xFFFFFFFF));
$l53 = $t22;
$t23 = __loadI64((($l55 + 16) & 0xFFFFFFFF));
$l56 = (int)(($l53 < -6917529027641081856));
$t24 = ((($l56) ? ((__shru64($l53, 56)) & 31) : $t23) !== 5);
if ($t24) { break 22; }
$l57 = ($l55 + 8) & 0xFFFFFFFF;
$t25 = __loadI32($l57);
$t26 = F20::run(($l56) ? $l57 : $t25, 270866, 5);
$t27 = $t26;
if ($t27) { break 22; }
$t28 = F874::run(($l30 + 10152) & 0xFFFFFFFF, $l8);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 22; }
break 24;
} while (false);
$l56 = 56;
} while (false);
$t30 = __loadI64((($l55 + 24) & 0xFFFFFFFF));
$l53 = $t30;
$t31 = __loadI64((($l55 + 16) & 0xFFFFFFFF));
$l58 = (int)(($l53 < -6917529027641081856));
$l53 = __add64((($l58) ? ((__shru64($l53, 56)) & 31) : $t31), -4);
$t32 = __ltu64(1, $l53);
if ($t32) { break 20; }
$l57 = ($l55 + 8) & 0xFFFFFFFF;
$t33 = __loadI328U((($l55 + $l56) & 0xFFFFFFFF));
$l56 = $t33;
do {
do {
$t34 = ($l53 & 0xFFFFFFFF);
if ($t34 === 0) { break 1; } elseif ($t34 === 1) { break 2; } else { break 1; }
} while (false);
$t35 = __loadI32($l57);
$t36 = __loadI32((($l58) ? $l57 : $t35));
$t37 = ($t36 !== 1701273968);
if ($t37) { break 21; }
F764::run(($l30 + 232) & 0xFFFFFFFF, $l56, $l6);
$t38 = __loadI64($l30 + 248);
__storeI64($l30 + 9752, $t38);
$t39 = __loadI64($l30 + 240);
__storeI64($l30 + 9744, $t39);
$t40 = __loadI64($l30 + 232);
__storeI64($l30 + 9736, $t40);
$t41 = F874::run(($l30 + 10152) & 0xFFFFFFFF, ($l30 + 9736) & 0xFFFFFFFF);
$l56 = $t41;
$t42 = __loadI64($l30 + 9752);
$t43 = ($t42 < 1);
if ($t43) { break 18; }
F61::run(($l30 + 9736) & 0xFFFFFFFF);
$t44 = (($l56 & 1) === 0);
if ($t44) { break 21; }
break 23;
} while (false);
$t45 = __loadI32($l57);
$t46 = F20::run(($l58) ? $l57 : $t45, 265859, 5);
$t47 = $t46;
if ($t47) { break 20; }
F764::run(($l30 + 256) & 0xFFFFFFFF, $l56, $l7);
$t48 = __loadI64($l30 + 272);
__storeI64($l30 + 9728, $t48);
$t49 = __loadI64($l30 + 264);
__storeI64($l30 + 9720, $t49);
$t50 = __loadI64($l30 + 256);
__storeI64($l30 + 9712, $t50);
$t51 = F874::run(($l30 + 10152) & 0xFFFFFFFF, ($l30 + 9712) & 0xFFFFFFFF);
$l56 = $t51;
$t52 = __loadI64($l30 + 9728);
$t53 = ($t52 < 1);
if ($t53) { break 17; }
F61::run(($l30 + 9712) & 0xFFFFFFFF);
$t54 = (($l56 & 1) === 0);
if ($t54) { break 20; }
break 22;
} while (false);
$t55 = F874::run(($l30 + 10152) & 0xFFFFFFFF, ($l55 + 8) & 0xFFFFFFFF);
$t56 = (($t55 & 1) === 0);
if ($t56) { break 19; }
break 21;
} while (false);
F876::run(($l30 + 208) & 0xFFFFFFFF, $l7);
$t57 = __loadI64($l30 + 224);
__storeI64($l30 + 9776, $t57);
$t58 = __loadI64($l30 + 216);
__storeI64($l30 + 9768, $t58);
$t59 = __loadI64($l30 + 208);
__storeI64($l30 + 9760, $t59);
$t60 = F874::run(($l30 + 10152) & 0xFFFFFFFF, ($l30 + 9760) & 0xFFFFFFFF);
$l56 = $t60;
$t61 = __loadI64($l30 + 9776);
$t62 = ($t61 < 1);
if ($t62) { break 15; }
F61::run(($l30 + 9760) & 0xFFFFFFFF);
$t63 = (($l56 & 1) === 0);
if ($t63) { break 18; }
break 20;
} while (false);
$l56 = ($l55 + 8) & 0xFFFFFFFF;
$t64 = __loadI328U((($l55 + 32) & 0xFFFFFFFF));
$t65 = $t64;
if ($t65 === 0) { break 8; } elseif ($t65 === 1) { break 5; } elseif ($t65 === 2) { break 7; } elseif ($t65 === 3) { break 6; } else { break 8; }
} while (false);
__storeI64($l30 + 9704, 0);
__storeI64($l30 + 9696, 3);
__storeI32($l30 + 9692, 0);
__storeI32($l30 + 9688, 262250);
$t66 = F874::run(($l30 + 10152) & 0xFFFFFFFF, ($l30 + 9688) & 0xFFFFFFFF);
$l56 = $t66;
$t67 = __loadI64($l30 + 9704);
$t68 = ($t67 < 1);
if ($t68) { break 13; }
F61::run(($l30 + 9688) & 0xFFFFFFFF);
$t69 = (($l56 & 1) === 0);
if ($t69) { break 16; }
break 18;
} while (false);
__storeI64($l30 + 9672, 3);
__storeI32($l30 + 9668, 0);
__storeI32($l30 + 9664, 262246);
__storeI64($l30 + 9680, 0);
$t70 = F874::run(($l30 + 10152) & 0xFFFFFFFF, ($l30 + 9664) & 0xFFFFFFFF);
$l56 = $t70;
$t71 = __loadI64($l30 + 9680);
$t72 = ($t71 > 0);
if ($t72) { break 2; }
break 12;
} while (false);
F876::run(($l30 + 184) & 0xFFFFFFFF, $l6);
$t73 = __loadI64($l30 + 200);
__storeI64($l30 + 9800, $t73);
$t74 = __loadI64($l30 + 192);
__storeI64($l30 + 9792, $t74);
$t75 = __loadI64($l30 + 184);
__storeI64($l30 + 9784, $t75);
$t76 = F874::run(($l30 + 10152) & 0xFFFFFFFF, ($l30 + 9784) & 0xFFFFFFFF);
$l56 = $t76;
$t77 = __loadI64($l30 + 9800);
$t78 = ($t77 < 1);
if ($t78) { break 11; }
F61::run(($l30 + 9784) & 0xFFFFFFFF);
$t79 = (($l56 & 1) === 0);
if ($t79) { break 14; }
break 16;
} while (false);
F61::run(($l30 + 9664) & 0xFFFFFFFF);
$t80 = (($l56 & 1) === 0);
if ($t80) { break 13; }
break 15;
} while (false);
F877::run(($l30 + 9832) & 0xFFFFFFFF, $l9, $l10, $l56);
$t81 = __loadI64($l42);
__storeI64($l30 + 13152, $t81);
$t82 = __loadI64($l42 + 8);
__storeI64($l30 + 13160, $t82);
$t83 = __loadI64($l42 + 16);
__storeI64($l30 + 13168, $t83);
$t84 = __loadI64($l42 + 23);
__storeI64($l30 + 13175, $t84);
$t85 = __loadI328U($l30 + 9832);
$t86 = $t85;
if ($t86) { break 6; }
break 8;
} while (false);
do {
$t87 = F878::run($l11, $l12, $l56);
$t88 = (($t87 & 1) === 0);
if ($t88) { break 1; }
__storeI64($l43, 0);
__storeI64($l43 + 8, 0);
__storeI32($l43 + 16, 0);
__storeI32($l30 + 9840, 309776);
break 5;
} while (false);
F877::run(($l30 + 9872) & 0xFFFFFFFF, $l9, $l10, $l56);
$l57 = $l40;
$t89 = __loadI328U($l30 + 9872);
$t90 = $t89;
if ($t90) { break 3; }
break 6;
} while (false);
F877::run(($l30 + 10072) & 0xFFFFFFFF, $l13, $l14, $l56);
$l57 = $l39;
$t91 = __loadI328U($l30 + 10072);
$t92 = $t91;
if ($t92) { break 2; }
F877::run(($l30 + 13992) & 0xFFFFFFFF, $l9, $l10, $l56);
$l57 = $l38;
$t93 = __loadI328U($l30 + 13992);
$t94 = ($t93 === 0);
if ($t94) { break 5; }
break 2;
} while (false);
F877::run(($l30 + 13184) & 0xFFFFFFFF, $l11, $l12, $l56);
$l57 = $l37;
$t95 = __loadI328U($l30 + 13184);
$t96 = $t95;
if ($t96) { break 1; }
F877::run(($l30 + 13912) & 0xFFFFFFFF, $l9, $l10, $l56);
$l57 = $l36;
$t97 = __loadI328U($l30 + 13912);
$t98 = ($t97 === 0);
if ($t98) { break 4; }
} while (false);
$t99 = __loadI64($l57 + 16);
__storeI64($l44 + 16, $t99);
$t100 = __loadI64($l57 + 8);
__storeI64($l44 + 8, $t100);
$t101 = __loadI64($l57);
__storeI64($l44, $t101);
} while (false);
__storeI328($l30 + 9832, 1);
$t102 = __loadI64($l42 + 23);
__storeI64($l30 + 13175, $t102);
$t103 = __loadI64($l42 + 16);
__storeI64($l30 + 13168, $t103);
$t104 = __loadI64($l42 + 8);
__storeI64($l30 + 13160, $t104);
$t105 = __loadI64($l42);
__storeI64($l30 + 13152, $t105);
} while (false);
$t106 = __loadI64($l41 + 16);
__storeI64($l30 + 9824, $t106);
$t107 = __loadI64($l41 + 8);
__storeI64($l30 + 9816, $t107);
$t108 = __loadI64($l41);
__storeI64($l30 + 9808, $t108);
$t109 = F874::run(($l30 + 10152) & 0xFFFFFFFF, ($l30 + 9808) & 0xFFFFFFFF);
$l56 = $t109;
$t110 = __loadI64($l30 + 9824);
$t111 = ($t110 < 1);
if ($t111) { break 3; }
F61::run(($l30 + 9808) & 0xFFFFFFFF);
$t112 = (($l56 & 1) === 0);
if ($t112) { break 6; }
break 8;
} while (false);
__storeI328($l30 + 9832, 0);
$t113 = __loadI64($l42);
__storeI64($l30 + 13152, $t113);
$t114 = __loadI64($l42 + 8);
__storeI64($l30 + 13160, $t114);
$t115 = __loadI64($l42 + 16);
__storeI64($l30 + 13168, $t115);
$t116 = __loadI64($l42 + 23);
__storeI64($l30 + 13175, $t116);
} while (false);
$t117 = __loadI64((($l55 + 24) & 0xFFFFFFFF));
$l53 = $t117;
$t118 = __loadI64((($l55 + 16) & 0xFFFFFFFF));
$l57 = (int)(($l53 < -6917529027641081856));
$l53 = __add64((($l57) ? ((__shru64($l53, 56)) & 31) : $t118), -5);
$t119 = __ltu64(3, $l53);
if ($t119) { break 4; }
do {
do {
$t120 = ($l53 & 0xFFFFFFFF);
if ($t120 === 0) { break 4; } elseif ($t120 === 1) { break 6; } elseif ($t120 === 2) { break 2; } elseif ($t120 === 3) { break 1; } else { break 4; }
} while (false);
$t121 = __loadI32($l56);
$t122 = __loadI64((($l57) ? $l56 : $t121));
$t123 = ($t122 === 7308344291588534116);
if ($t123) { break 4; }
break 5;
} while (false);
$t124 = __loadI32($l56);
$t125 = F20::run(($l57) ? $l56 : $t124, 269511, 7);
$t126 = $t125;
if ($t126) { break 4; }
break 3;
} while (false);
$t127 = $l56 & 1;
if ($t127) { break 5; }
break 3;
} while (false);
$t128 = __loadI32($l56);
$t129 = F20::run(($l57) ? $l56 : $t128, 270866, 5);
$t130 = $t129;
if ($t130) { break 2; }
} while (false);
$t131 = F874::run(($l30 + 10152) & 0xFFFFFFFF, $l8);
$t132 = $t131 & 1;
if ($t132) { break 3; }
} while (false);
$l31 = __add64($l31, -1);
$l55 = ($l55 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F120::run(($l30 + 168) & 0xFFFFFFFF, ($l30 + 10152) & 0xFFFFFFFF);
$t133 = __loadI32($l30 + 168);
$t134 = __loadI64($l30 + 176);
F598::run(($l30 + 144) & 0xFFFFFFFF, $t133, $t134);
$t135 = __loadI64($l30 + 160);
$l31 = $t135;
$t136 = __loadI64($l30 + 152);
$l53 = $t136;
$t137 = __loadI32($l30 + 148);
$l56 = $t137;
$t138 = __loadI32($l30 + 144);
$l57 = $t138;
F118::run(($l30 + 10152) & 0xFFFFFFFF);
$l55 = 4294967295;
} while (false);
__storeI64($l30 + 9592, $l31);
__storeI64($l30 + 9584, $l53);
__storeI32($l30 + 9580, $l56);
__storeI32($l30 + 9576, $l57);
do {
$t139 = ($l52 === 0);
if ($t139) { break 1; }
$t140 = ($l55 !== 4294967295);
if ($t140) { break 1; }
$t141 = ($l31 < 1);
if ($t141) { continue 12; }
F61::run(($l30 + 9576) & 0xFFFFFFFF);
continue 12;
} while (false);
$t142 = __loadF64($l1 + 496);
$l59 = $t142;
$t143 = __loadF64($l1 + 488);
$l60 = $t143;
$l53 = 0;
$l56 = 0;
$l61 = 0.0;
$t144 = __loadF64($l1 + 504);
$l3 = $t144;
$t145 = F54::run($l4, $l3);
$l62 = $t145;
$t146 = F55::run($l3 + $l33, $l5);
$l63 = $t146;
$l64 = 0.0;
$t147 = __loadF64($l1 + 480);
$l65 = $t147;
$l2 = $l65;
$l57 = 4;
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
$t148 = __loadI328U($l51 + 594);
$l52 = $t148;
$t149 = $l52;
if ($t149 === 0) { break 21; } elseif ($t149 === 1) { break 4; } elseif ($t149 === 2) { break 6; } elseif ($t149 === 3) { break 8; } elseif ($t149 === 4) { break 1; } elseif ($t149 === 5) { break 2; } elseif ($t149 === 6) { break 5; } elseif ($t149 === 7) { break 7; } elseif ($t149 === 8) { break 9; } elseif ($t149 === 9) { break 3; } elseif ($t149 === 10) { break 11; } elseif ($t149 === 11) { break 11; } elseif ($t149 === 12) { break 11; } elseif ($t149 === 13) { break 10; } elseif ($t149 === 14) { break 10; } elseif ($t149 === 15) { break 10; } else { break 21; }
} while (false);
$l2 = $l65;
break 18;
} while (false);
$t150 = __loadF64($l1 + 472);
$l61 = $t150 - $l59;
$l2 = $l59;
$l64 = 0.0;
break 18;
} while (false);
$t151 = __loadF64($l1 + 472);
$l61 = $t151 - $l59;
$l2 = $l59;
break 16;
} while (false);
$l3 = 1.0;
$l57 = 0;
$l56 = 1;
$l2 = $l63 - $l62;
$t152 = ($l2 < (1.0));
if ($t152) { break 12; }
$l31 = \unpack('q', \pack('e', $l2))[1];
$t153 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t153) { break 12; }
$l3 = (($l2 > (1.0))) ? $l2 : (\unpack('e', \pack('q', ($l31 & 4607182418800017408)))[1]);
break 12;
} while (false);
$t154 = __loadF64($l1 + 472);
$l61 = $t154 - $l59;
$l3 = 1.0;
$l56 = 1;
$l2 = $l63 - $l62;
$t155 = ($l2 < (1.0));
if ($t155) { break 13; }
$l31 = \unpack('q', \pack('e', $l2))[1];
$t156 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t156) { break 13; }
$l3 = (($l2 > (1.0))) ? $l2 : (\unpack('e', \pack('q', ($l31 & 4607182418800017408)))[1]);
break 12;
} while (false);
$l3 = 1.0;
$l53 = 1;
$l57 = 0;
$l56 = 1;
$l2 = $l63 - $l62;
$t157 = ($l2 < (1.0));
if ($t157) { break 10; }
$l31 = \unpack('q', \pack('e', $l2))[1];
$t158 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t158) { break 10; }
$l3 = (($l2 > (1.0))) ? $l2 : (\unpack('e', \pack('q', ($l31 & 4607182418800017408)))[1]);
break 10;
} while (false);
$t159 = __loadF64($l1 + 472);
$l61 = $t159 - $l59;
$l3 = 1.0;
$l53 = 1;
$l56 = 1;
$l2 = $l63 - $l62;
$t160 = ($l2 < (1.0));
if ($t160) { break 11; }
$l31 = \unpack('q', \pack('e', $l2))[1];
$t161 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t161) { break 11; }
$l3 = (($l2 > (1.0))) ? $l2 : (\unpack('e', \pack('q', ($l31 & 4607182418800017408)))[1]);
break 10;
} while (false);
$l3 = 1.0;
$l53 = 2;
$l57 = 0;
$l56 = 1;
$l2 = $l63 - $l62;
$t162 = ($l2 < (1.0));
if ($t162) { break 8; }
$l31 = \unpack('q', \pack('e', $l2))[1];
$t163 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t163) { break 8; }
$l3 = (($l2 > (1.0))) ? $l2 : (\unpack('e', \pack('q', ($l31 & 4607182418800017408)))[1]);
break 8;
} while (false);
$t164 = __loadF64($l1 + 472);
$l61 = $t164 - $l59;
$l3 = 1.0;
$l53 = 2;
$l56 = 1;
$l2 = $l63 - $l62;
$t165 = ($l2 < (1.0));
if ($t165) { break 9; }
$l31 = \unpack('q', \pack('e', $l2))[1];
$t166 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t166) { break 9; }
$l3 = (($l2 > (1.0))) ? $l2 : (\unpack('e', \pack('q', ($l31 & 4607182418800017408)))[1]);
break 8;
} while (false);
$l3 = $l60;
$l64 = $l63;
} while (false);
$l57 = 0;
$l56 = 1;
$l2 = $l32;
$l61 = $l65;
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
$t167 = ($l52 + 4294967295) & 0xFFFFFFFF;
if ($t167 === 0) { break 21; } elseif ($t167 === 1) { break 1; } elseif ($t167 === 2) { break 2; } elseif ($t167 === 3) { break 11; } elseif ($t167 === 4) { break 11; } elseif ($t167 === 5) { break 5; } elseif ($t167 === 6) { break 3; } elseif ($t167 === 7) { break 4; } elseif ($t167 === 8) { break 11; } elseif ($t167 === 9) { break 13; } elseif ($t167 === 10) { break 6; } elseif ($t167 === 11) { break 7; } elseif ($t167 === 12) { break 10; } elseif ($t167 === 13) { break 8; } elseif ($t167 === 14) { break 9; } else { break 11; }
} while (false);
$l53 = 1;
break 14;
} while (false);
$l53 = 2;
break 13;
} while (false);
$l53 = 1;
break 2;
} while (false);
$l53 = 2;
} while (false);
$l56 = 1;
$l2 = $l32;
$l61 = $l65;
$l57 = 1;
break 16;
} while (false);
$l53 = 1;
break 7;
} while (false);
$l53 = 2;
break 6;
} while (false);
$l53 = 1;
break 2;
} while (false);
$l53 = 2;
} while (false);
$l57 = 3;
break 4;
} while (false);
$l56 = 0;
$l2 = $l32;
$l61 = $l65;
break 9;
} while (false);
$l37 = (((($l47 === 0)) ? 437376 : $l48) + 153) & 0xFFFFFFFF;
$l7 = ((($l30 + 13856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = ((($l30 + 9912) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l58 = ($l30 + 11256) & 0xFFFFFFFF;
$l35 = ($l30 + 11104) & 0xFFFFFFFF;
$l6 = ((($l30 + 9832) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l24 = ((($l30 + 13184) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l57 = ((($l30 + 9872) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l44 = ((($l30 + 10072) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l20 = ((($l30 + 13184) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l52 = ((($l30 + 13912) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l41 = ($l30 + 13002) & 0xFFFFFFFF;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t168 = ($l25 === $l47);
if ($t168) { break 1; }
do {
$l51 = ($l48 + (__mul32((($l25 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
$t169 = __loadI64($l51 + 120);
$l50 = $t169;
$t170 = !__ltu64($l50, $l45);
if ($t170) { break 1; }
$t171 = __loadI32($l1 + 320);
$l9 = $t171;
$t172 = __loadI328U($l51 + 153);
$l42 = $t172;
$l22 = (int)(($l42 < 2));
do {
do {
do {
do {
$t173 = __loadI328U($l51 + 152);
$t174 = $t173;
if ($t174) { break 1; }
$t175 = __loadF64($l51 + 136);
$l2 = $t175;
break 2;
} while (false);
$t176 = __loadF64((($l51 + (($l22) ? 16 : 24)) & 0xFFFFFFFF));
$l2 = $t176;
$t177 = ($l42 === 4);
if ($t177) { break 1; }
$l31 = 0;
__storeI64($l30 + 10168, 0);
__storeI64($l30 + 10160, 0);
__storeI64($l30 + 10152, 0);
$l43 = 0;
__storeI328($l30 + 13186, 0);
__storeI3216($l30 + 13184, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l56 = ($l37 + (__mul32((($l31 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = $l56;
$t178 = ($l47 === $l31);
if ($t178) { break 2; }
$l56 = ($l55 + 160) & 0xFFFFFFFF;
$l31 = __add64($l31, 1);
$t179 = __loadI328U($l55);
$t180 = ($t179 !== $l42);
if ($t180) { continue 1; }
break;
}
$l55 = ($l55 + 4294967143) & 0xFFFFFFFF;
$t181 = __loadI64($l55 + 128);
$l49 = $t181;
$t182 = !__ltu64($l49, 3);
if ($t182) { break 5; }
$l56 = ($l49 & 0xFFFFFFFF);
$t183 = __loadI328U($l55 + 152);
__storeI328((((($l30 + 13184) & 0xFFFFFFFF) + $l56) & 0xFFFFFFFF), $t183);
$t184 = __loadF64($l55 + 136);
__storeF64((((($l30 + 10152) & 0xFFFFFFFF) + (($l56 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t184);
$l43 = ((int)(($l49 === 1))) | $l43;
continue 2;
} while (false);
break;
}
do {
$t185 = (($l43 & 1) === 0);
if ($t185) { break 1; }
$t186 = __loadF64($l30 + 10160);
$l3 = $t186;
do {
$t187 = __loadI328U($l30 + 13185);
$t188 = ($t187 !== 1);
if ($t188) { break 1; }
$t189 = __loadF64($l30 + 10152);
$l64 = $t189;
$t190 = __loadI328U($l30 + 13184);
$l55 = $t190;
$t191 = __loadF64($l30 + 10168);
$l5 = $t191;
$t192 = __loadI328U($l30 + 13186);
$l56 = $t192;
$t193 = F55::run(($l55) ? (0.0) : $l64, ($l56) ? (0.0) : $l5);
$l65 = $t193;
$l61 = $l2;
do {
$t194 = F55::run(($l55) ? $l64 : (0.0), ($l56) ? $l5 : (0.0));
$l64 = $t194;
$l64 = $l3 + ($l64 + $l64);
$t195 = (((int)(($l64 > (0.0)))) === 0);
if ($t195) { break 1; }
$l61 = __fdiv(($l2 * $l3), $l64);
} while (false);
$l3 = 0.0;
$t196 = F54::run($l61, $l2 - ($l65 + $l65));
$l65 = $t196;
$t197 = ($l65 < (0.0));
if ($t197) { break 1; }
$t198 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l65))[1]) & 9223372036854775807));
if ($t198) { break 1; }
$l3 = (($l65 > (0.0))) ? $l65 : (0.0);
} while (false);
do {
$t199 = __loadI64($l51 + 128);
$t200 = ($t199 !== 1);
if ($t200) { break 1; }
$l2 = $l3;
break 3;
} while (false);
$l3 = $l2 - $l3;
$l2 = 0.0;
$l3 = $l3 * (0.5);
$t201 = ($l3 < (0.0));
if ($t201) { break 2; }
$t202 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807));
if ($t202) { break 2; }
$l2 = (($l3 > (0.0))) ? $l3 : (0.0);
break 2;
} while (false);
$t203 = __loadI64($l51 + 128);
$l31 = __sub64(2, $t203);
$t204 = !__ltu64($l31, 3);
if ($t204) { break 2; }
do {
$l55 = ($l31 & 0xFFFFFFFF);
$t205 = __loadI328U((((($l30 + 13184) & 0xFFFFFFFF) + $l55) & 0xFFFFFFFF));
$t206 = $t205;
if ($t206) { break 1; }
$t207 = __loadF64((((($l30 + 10152) & 0xFFFFFFFF) + (($l55 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $l2 - $t207;
$l2 = 0.0;
$t208 = ($l3 < (0.0));
if ($t208) { break 2; }
$t209 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807));
if ($t209) { break 2; }
$l2 = (($l3 > (0.0))) ? $l3 : (0.0);
break 2;
} while (false);
do {
$t210 = __loadF64($l30 + 10152);
$t211 = __loadF64($l30 + 10168);
$l3 = $t210 + $t211;
$t212 = (((int)(($l3 > (0.0)))) === 0);
if ($t212) { break 1; }
$t213 = __loadF64($l51 + 136);
$l2 = __fdiv(($l2 * $t213), $l3);
break 2;
} while (false);
$l2 = $l2 * (0.5);
} while (false);
$l56 = ($l9 + (__mul32((($l50 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$t214 = __loadF64($l51 + 16);
$l64 = $t214;
$t215 = __loadF64($l51 + 88);
$l65 = $t215;
$t216 = __loadF64($l51 + 72);
$l4 = $t216;
$t217 = __loadF64($l51 + 56);
$t218 = __loadF64($l51 + 40);
$t219 = __loadI328U($l56 + 598);
$l55 = $t219;
$t220 = F1836::run(($l56 + 320) & 0xFFFFFFFF, ($l56 + 368) & 0xFFFFFFFF, ($l56 + 392) & 0xFFFFFFFF, $l64, ((($l22) ? $l2 : $l64) - $l65) - $l4, $t217 + $t218, $l55);
$l3 = $t220;
$t221 = __loadF64($l51 + 24);
$l5 = $t221;
$l9 = $l42 & 254;
$t222 = __loadF64($l51 + 64);
$l61 = $t222;
$t223 = __loadF64($l51 + 80);
$l33 = $t223;
$t224 = __loadF64($l51 + 32);
$t225 = __loadF64($l51 + 48);
$t226 = F1836::run(($l56 + 344) & 0xFFFFFFFF, ($l56 + 416) & 0xFFFFFFFF, ($l56 + 440) & 0xFFFFFFFF, $l5, (((($l9 === 2)) ? $l2 : $l5) - $l61) - $l33, $t224 + $t225, $l55);
$l2 = $t226;
$t227 = __loadI328U($l56 + 594);
$l22 = $t227;
$l55 = 1;
do {
do {
do {
do {
do {
do {
$t228 = $l42;
if ($t228 === 0) { break 4; } elseif ($t228 === 1) { break 1; } elseif ($t228 === 2) { break 2; } else { break 1; }
} while (false);
$l55 = (int)((($l22 & 11) === 0));
$t229 = ($l42 <= 1);
if ($t229) { break 3; }
$l42 = $l22 & 255;
$l22 = ((int)(($l42 === 0))) | ((int)(($l42 === 5)));
break 2;
} while (false);
$l55 = (int)((($l22 & 11) === 0));
$l22 = 1;
} while (false);
$l64 = $l64 - $l3;
$t230 = __loadI328U((($l56 + 40) & 0xFFFFFFFF));
$l42 = $t230;
do {
do {
do {
$t231 = __loadI328U((($l56 + 88) & 0xFFFFFFFF));
$t232 = $t231;
if ($t232) { break 1; }
$t233 = $l42 & 255;
if ($t233) { break 2; }
$l65 = $l64 * (0.5);
break 3;
} while (false);
$t234 = ($l22 ^ 1) | ((int)((($l42 & 255) === 0)));
if ($t234) { break 2; }
} while (false);
$l65 = $l64 - $l4;
} while (false);
$t235 = ($l9 !== 2);
if ($t235) { break 2; }
$t236 = __loadI64($l51 + 128);
$l61 = $l61 + ((((($l5 - $l2) - $l61) - $l33) * (__u64tof($t236))) * (0.5));
break 3;
} while (false);
$t237 = __loadI64($l51 + 128);
$l65 = $l65 + ((((($l64 - $l3) - $l65) - $l4) * (__u64tof($t237))) * (0.5));
} while (false);
$l64 = $l5 - $l2;
$t238 = __loadI328U((($l56 + 64) & 0xFFFFFFFF));
$l42 = $t238;
do {
do {
$t239 = __loadI328U((($l56 + 16) & 0xFFFFFFFF));
$t240 = $t239;
if ($t240) { break 1; }
$t241 = $l42 & 255;
if ($t241) { break 2; }
$l61 = $l64 * (0.5);
break 3;
} while (false);
$t242 = ($l55 ^ 1) | ((int)((($l42 & 255) === 0)));
if ($t242) { break 2; }
} while (false);
$l61 = $l64 - $l33;
} while (false);
$t243 = __loadF64($l51);
$l64 = $t243;
$t244 = __loadF64($l51 + 8);
$l5 = $t244;
__storeF64($l30 + 9544, $l2);
$l33 = $l61 + $l5;
__storeF64($l30 + 9528, $l33);
$l4 = $l65 + $l64;
__storeF64($l30 + 9520, $l4);
__storeF64($l30 + 9536, $l3);
$t245 = (((int)(($l3 > (0.0)))) === 0);
if ($t245) { break 5; }
$t246 = (((int)(($l2 > (0.0)))) === 0);
if ($t246) { break 5; }
F1240::run(($l30 + 13152) & 0xFFFFFFFF, ($l30 + 9520) & 0xFFFFFFFF);
$t247 = __loadF64($l30 + 13168);
$l61 = $t247;
$t248 = __loadF64($l30 + 13176);
$l64 = $t248;
F970::run(($l30 + 13088) & 0xFFFFFFFF, ($l56 + 96) & 0xFFFFFFFF, $l61, $l64);
do {
$t249 = __loadI328U($l56 + 593);
$t250 = ($t249 === 0);
if ($t250) { break 1; }
$t251 = __loadI32($l0);
$l55 = $t251;
do {
$t252 = __loadI64($l0 + 8);
$l31 = $t252;
$t253 = __loadI64($l0 + 16);
$l50 = $t253;
$t254 = __ltu64($l31, $l50);
if ($t254) { break 1; }
F68::run(($l30 + 96) & 0xFFFFFFFF, $l55, $l31, $l50, 584, 1566993621);
$t255 = __loadI32($l30 + 96);
$l55 = $t255;
$t256 = __loadI64($l30 + 104);
$l50 = $t256;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l50);
__storeI32($l0, $l55);
} while (false);
$l55 = ($l55 + (__mul32((($l31 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t257 = __loadI64($l30 + 13176);
__storeI64($l55 + 32, $t257);
$t258 = __loadI64($l30 + 13168);
__storeI64($l55 + 24, $t258);
$t259 = __loadI64($l30 + 13160);
__storeI64($l55 + 16, $t259);
$t260 = __loadI64($l30 + 13152);
__storeI64($l55 + 8, $t260);
__copy($__bloodpdfEngineM, ($l55 + 40) & 0xFFFFFFFF, ($l30 + 13088) & 0xFFFFFFFF, 64);
__storeI64($l0 + 8, __add64($l31, 1));
$t261 = __loadI32($l56 + 590);
$l42 = $t261;
__storeI328($l55, 15);
__storeI32($l55 + 104, $l42);
} while (false);
$l22 = ((int)(($l61 > (0.0)))) & ((int)(($l64 > (0.0))));
$l5 = ($l61 + $l61) * $l64;
$t262 = __loadI64($l56 + 304);
$l53 = $t262;
$l50 = __add64($l53, -1);
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t263 = ($l53 === $l31);
if ($t263) { break 1; }
$l49 = __sub64($l50, $l31);
$t264 = __ltu64($l50, $l49);
if ($t264) { break 2; }
do {
$t265 = __loadI32($l56 + 296);
$l55 = ($t265 + (__mul32((($l49 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
$t266 = __loadI64($l55 + 464);
$l49 = $t266;
$t267 = (($l49 & 255) !== 1);
if ($t267) { break 1; }
F181::run(($l30 + 10152) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l35, ($l55 + 304) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l58, ($l55 + 360) & 0xFFFFFFFF, 48);
$t268 = __loadI3216U($l55 + 432);
$l42 = $t268;
$t269 = __loadI328U((($l55 + 434) & 0xFFFFFFFF));
__storeI328($l41, $t269);
__storeI3216($l30 + 13000, $l42);
F1837::run(($l30 + 13856) & 0xFFFFFFFF, ((__shru64($l49, 32)) & 0xFFFFFFFF), $l35, $l3, $l2, $l16, $l17);
do {
$t270 = __loadI328U($l30 + 13856);
$t271 = ($t270 === 0);
if ($t271) { break 1; }
F968::run(($l30 + 13184) & 0xFFFFFFFF);
$t272 = __loadI32($l30 + 13376);
$l55 = $t272;
do {
$t273 = __loadI64($l30 + 13384);
$l49 = $t273;
$t274 = __loadI64($l30 + 13392);
$l54 = $t274;
$t275 = __ltu64($l49, $l54);
if ($t275) { break 1; }
F68::run(($l30 + 48) & 0xFFFFFFFF, $l55, $l49, $l54, 48, 3105222937);
__storeI64($l30 + 13376, 0);
$t276 = __loadI32($l30 + 48);
$l55 = $t276;
__storeI32($l30 + 13376, $l55);
$t277 = __loadI64($l30 + 56);
__storeI64($l30 + 13392, $t277);
} while (false);
__copy($__bloodpdfEngineM, ($l55 + (__mul32((($l49 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, $l7, 48);
__storeI64($l30 + 13384, __add64($l49, 1));
$t278 = __loadI32($l30 + 13400);
$l55 = $t278;
do {
$t279 = __loadI64($l30 + 13408);
$l49 = $t279;
$t280 = __loadI64($l30 + 13416);
$l54 = $t280;
$t281 = __ltu64($l49, $l54);
if ($t281) { break 1; }
F68::run(($l30 + 32) & 0xFFFFFFFF, $l55, $l49, $l54, 4, 3105222937);
__storeI64($l30 + 13400, 0);
$t282 = __loadI32($l30 + 32);
$l55 = $t282;
__storeI32($l30 + 13400, $l55);
$t283 = __loadI64($l30 + 40);
__storeI64($l30 + 13416, $t283);
} while (false);
__storeI32((($l55 + (((($l49 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
__storeI64($l30 + 13408, __add64($l49, 1));
F1838::run($l0, ($l30 + 13184) & 0xFFFFFFFF, ($l30 + 9520) & 0xFFFFFFFF, ($l30 + 9520) & 0xFFFFFFFF, ($l30 + 13088) & 0xFFFFFFFF, ($l30 + 10152) & 0xFFFFFFFF);
F1839::run(($l30 + 13184) & 0xFFFFFFFF);
} while (false);
F918::run(($l30 + 10152) & 0xFFFFFFFF);
break 8;
} while (false);
$t284 = __loadI64($l55 + 456);
$l49 = $t284;
$t285 = __loadI64($l55 + 448);
$t286 = (((($l49 < -6917529027641081856)) ? ((__shru64($l49, 56)) & 31) : $t285) === 0);
if ($t286) { break 7; }
__storeI64($l52, 0);
__storeI64($l52 + 8, 0);
__storeI64($l30 + 13968, 4624971637328130867);
__storeI64($l30 + 13960, 4624971637328130867);
__storeI64($l30 + 13952, 4618441417868443648);
__storeI64($l30 + 13944, 4622945017495814144);
__storeI64($l30 + 13936, 4650616558573448069);
__storeI64($l30 + 13928, 4648447354073241354);
__storeI64($l30 + 13920, 4622945017495814144);
__storeI64($l30 + 13912, 4622945017495814144);
$l55 = ($l55 + 440) & 0xFFFFFFFF;
$t287 = __loadI32($l56 + 586);
F1787::run(($l30 + 13184) & 0xFFFFFFFF, $l55, $t287, ($l30 + 13912) & 0xFFFFFFFF);
do {
$t288 = __loadI328U($l30 + 13184);
$t289 = ($t288 === 0);
if ($t289) { break 1; }
__copy($__bloodpdfEngineM, ($l30 + 13992) & 0xFFFFFFFF, $l20, 72);
do {
do {
$t290 = __loadI328U($l30 + 14058);
$t291 = ((int)(($t290 !== 0))) & $l22;
if ($t291) { break 1; }
$t292 = __loadF64($l30 + 14016);
$l65 = __fdiv(($t292 * (3.141592653589793)), (180.0));
$t293 = F332::run($l65);
$t294 = F323::run($l65);
$l65 = ($l61 * (\abs($t293))) + ($l64 * (\abs($t294)));
break 2;
} while (false);
$t295 = F1169::run($l61, $l64);
$l65 = __fdiv($l5, $t295);
} while (false);
F1750::run(($l30 + 13992) & 0xFFFFFFFF, $l65);
__copy($__bloodpdfEngineM, $l44, ($l30 + 13992) & 0xFFFFFFFF, 72);
$t296 = __loadI64($l30 + 13176);
__storeI64($l57 + 24, $t296);
$t297 = __loadI64($l30 + 13168);
__storeI64($l57 + 16, $t297);
$t298 = __loadI64($l30 + 13160);
__storeI64($l57 + 8, $t298);
$t299 = __loadI64($l30 + 13152);
__storeI64($l57, $t299);
$t300 = __loadI32($l0);
$l55 = $t300;
$t301 = __loadI64($l0 + 8);
$l49 = $t301;
$t302 = __loadI64($l0 + 16);
$l54 = $t302;
$t303 = !__ltu64($l49, $l54);
if ($t303) { break 6; }
break 7;
} while (false);
__storeI64($l24, 0);
__storeI64($l24 + 8, 0);
__storeI64($l30 + 13240, 4624971637328130867);
__storeI64($l30 + 13232, 4624971637328130867);
__storeI64($l30 + 13224, 4618441417868443648);
__storeI64($l30 + 13216, 4622945017495814144);
__storeI64($l30 + 13208, 4650616558573448069);
__storeI64($l30 + 13200, 4648447354073241354);
__storeI64($l30 + 13192, 4622945017495814144);
__storeI64($l30 + 13184, 4622945017495814144);
F1788::run(($l30 + 9912) & 0xFFFFFFFF, $l55, 4278190080, ($l30 + 13184) & 0xFFFFFFFF);
$t304 = __loadI328U($l30 + 9912);
$t305 = ($t304 === 0);
if ($t305) { break 7; }
$t306 = __loadI64($l30 + 13176);
__storeI64($l6 + 24, $t306);
$t307 = __loadI64($l30 + 13168);
__storeI64($l6 + 16, $t307);
$t308 = __loadI64($l30 + 13160);
__storeI64($l6 + 8, $t308);
$t309 = __loadI64($l30 + 13152);
__storeI64($l6, $t309);
$t310 = __loadI32($l0);
$l55 = $t310;
$t311 = __loadI64($l0 + 8);
$l49 = $t311;
$t312 = __loadI64($l0 + 16);
$l54 = $t312;
$t313 = !__ltu64($l49, $l54);
if ($t313) { break 3; }
break 4;
} while (false);
F1480::run($l0, ($l30 + 13152) & 0xFFFFFFFF, ($l30 + 13088) & 0xFFFFFFFF, ($l56 + 488) & 0xFFFFFFFF, ($l56 + 536) & 0xFFFFFFFF, ($l56 + 504) & 0xFFFFFFFF, ($l56 + 520) & 0xFFFFFFFF);
break 12;
} while (false);
F38::run(783496810, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F68::run(($l30 + 64) & 0xFFFFFFFF, $l55, $l49, $l54, 584, 1566993621);
$t314 = __loadI32($l30 + 64);
$l55 = $t314;
$t315 = __loadI64($l30 + 72);
$l54 = $t315;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l54);
__storeI32($l0, $l55);
} while (false);
$l55 = ($l55 + (__mul32((($l49 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l55, 18);
__copy($__bloodpdfEngineM, ($l55 + 1) & 0xFFFFFFFF, ($l30 + 9832) & 0xFFFFFFFF, 39);
__copy($__bloodpdfEngineM, ($l55 + 40) & 0xFFFFFFFF, ($l30 + 13088) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, ($l55 + 104) & 0xFFFFFFFF, $l11, 152);
__storeI64($l0 + 8, __add64($l49, 1));
break 3;
} while (false);
F68::run(($l30 + 80) & 0xFFFFFFFF, $l55, $l49, $l54, 584, 1566993621);
$t316 = __loadI32($l30 + 80);
$l55 = $t316;
$t317 = __loadI64($l30 + 88);
$l54 = $t317;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l54);
__storeI32($l0, $l55);
} while (false);
$l55 = ($l55 + (__mul32((($l49 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l55, 17);
__copy($__bloodpdfEngineM, ($l55 + 1) & 0xFFFFFFFF, ($l30 + 9872) & 0xFFFFFFFF, 39);
__copy($__bloodpdfEngineM, ($l55 + 40) & 0xFFFFFFFF, ($l30 + 13088) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, ($l55 + 104) & 0xFFFFFFFF, $l44, 72);
__storeI64($l0 + 8, __add64($l49, 1));
} while (false);
$l31 = __add64($l31, 1);
continue 1;
}
} while (false);
F38::run(1130382839, 158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1130382839, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1378629295, 410);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1840::run($l48, $l47, $l46);
do {
$t318 = __loadI328U($l30 + 9600);
$t319 = ($t318 !== 1);
if ($t319) { break 1; }
F424::run(($l30 + 9600) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l30 + 14064) & 0xFFFFFFFF;
return;
} while (false);
$l25 = __add64($l25, 1);
do {
$t320 = __loadI32($l51 + 148);
$l55 = $t320;
$t321 = ($l55 === 4294967295);
if ($t321) { break 1; }
$t322 = !__ltu64($l55, $l19);
if ($t322) { break 1; }
$t323 = __loadI64($l29 + 8);
$l31 = $t323;
$t324 = __loadI64($l28 + 216);
$l50 = $t324;
$t325 = __loadF64($l51 + 40);
$l2 = $t325;
$t326 = __loadF64($l51 + 56);
$l65 = $t326;
$t327 = __loadF64($l51 + 48);
$l3 = $t327;
$t328 = __loadF64($l51 + 32);
$l61 = $t328;
$t329 = __loadF64($l30 + 9536);
$l64 = $t329;
$t330 = __loadF64($l30 + 9544);
$l5 = $t330;
F232::run(($l30 + 9416) & 0xFFFFFFFF, ($l18 + (__mul32($l55, 136))) & 0xFFFFFFFF, $l28, $l29);
$l3 = ($l5 - $l61) - $l3;
$l61 = (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0);
$l3 = ($l64 - $l65) - $l2;
$l2 = (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0);
$t331 = __loadF64($l51 + 56);
$l3 = $l4 + $t331;
$t332 = __loadF64($l30 + 9432);
$l65 = $t332;
do {
$t333 = __loadI328U($l56 + 596);
$l55 = (1 << ($t333 & 31)) & 0xFFFFFFFF;
$t334 = $l55 & 25;
if ($t334) { break 1; }
do {
$t335 = $l55 & 36;
if ($t335) { break 1; }
$l3 = (($l2 > $l65)) ? ($l3 + (($l2 - $l65) * (0.5))) : $l3;
break 2;
} while (false);
$l3 = (($l2 > $l65)) ? ($l3 + ($l2 - $l65)) : $l3;
} while (false);
$t336 = __loadF64($l30 + 9440);
$l61 = $l61 - $t336;
$t337 = __loadF64($l51 + 32);
$l65 = $l33 + $t337;
$l2 = 0.0;
do {
do {
do {
$t338 = __loadI328U($l56 + 597);
$t339 = ($t338 + 4294967295) & 0xFFFFFFFF;
if ($t339 === 0) { break 3; } elseif ($t339 === 1) { break 2; } elseif ($t339 === 2) { break 2; } elseif ($t339 === 3) { break 1; } else { break 2; }
} while (false);
$l2 = $l61;
break 2;
} while (false);
$l2 = $l61 * (0.5);
} while (false);
$t340 = __loadF64($l30 + 9416);
$t341 = __loadF64($l30 + 9424);
F360::run(($l30 + 9416) & 0xFFFFFFFF, $l3 - $t340, ($l65 + $l2) - $t341, $l28, $l29);
F992::run($l0, ($l30 + 9416) & 0xFFFFFFFF, $l26, $l27, $l28, $l29, $l15);
F1841::run($l28, $l50);
F352::run($l29, $l31);
continue 2;
} while (false);
$l55 = ($l51 + 96) & 0xFFFFFFFF;
$t342 = __loadI64($l51 + 112);
$l31 = $t342;
$t343 = __loadI64($l51 + 104);
$t344 = (((($l31 < -6917529027641081856)) ? ((__shru64($l31, 56)) & 31) : $t343) === 0);
if ($t344) { continue 1; }
$t345 = __loadF64($l56 + 552);
$t346 = ($t345 <= (0.0));
if ($t346) { continue 1; }
$t347 = __loadI32($l51 + 144);
$l42 = $t347;
F1842::run(($l30 + 10152) & 0xFFFFFFFF, $l56);
__copy($__bloodpdfEngineM, ($l30 + 6480) & 0xFFFFFFFF, ($l30 + 10152) & 0xFFFFFFFF, 2936);
$t348 = __loadF64($l51 + 48);
$l2 = $t348;
$t349 = __loadF64($l51 + 32);
$l65 = $t349;
$t350 = __loadF64($l30 + 9544);
$l61 = $t350;
$t351 = __loadF64($l56 + 552);
$t352 = __loadF64($l30 + 9536);
$t353 = __loadF64($l51 + 56);
$t354 = __loadF64($l51 + 40);
$l3 = ($t352 - $t353) - $t354;
$l64 = (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0);
F1665::run(($l30 + 6456) & 0xFFFFFFFF, $l15, $l42, $l55, $t351, $l64, ($l30 + 6480) & 0xFFFFFFFF);
$l3 = ($l61 - $l65) - $l2;
$l2 = (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0);
$t355 = F159::run($l15, $l42, ($l30 + 6480) & 0xFFFFFFFF);
$l65 = $t355;
F918::run(($l30 + 6480) & 0xFFFFFFFF);
$t356 = __loadF64($l56 + 552);
$t357 = F235::run($l15, $l42, $t356);
$l3 = $t357;
$t358 = __loadF64($l56 + 552);
$t359 = F236::run($l15, $l42, $t358);
$l61 = -$t359;
$l22 = 0;
do {
$t360 = ($l42 < 14);
if ($t360) { break 1; }
$t361 = __loadI64($l15 + 32);
$l22 = (int)(__ltu64(((($l42 + 4294967282) & 0xFFFFFFFF)), $t361));
} while (false);
F229::run(($l30 + 16) & 0xFFFFFFFF, $l22, $l65, $l3, $l61);
$t362 = __loadI64($l30 + 6464);
$l49 = $t362;
$l5 = $l2 - ($l65 * (__u64tof($l49)));
$l2 = 0.0;
$t363 = __loadF64($l30 + 16);
$l61 = $t363;
do {
do {
do {
$t364 = __loadI328U($l56 + 597);
$t365 = ($t364 + 4294967295) & 0xFFFFFFFF;
if ($t365 === 0) { break 3; } elseif ($t365 === 1) { break 2; } elseif ($t365 === 2) { break 2; } elseif ($t365 === 3) { break 1; } else { break 2; }
} while (false);
$l2 = $l5;
break 2;
} while (false);
$l2 = $l5 * (0.5);
} while (false);
$l43 = ($l56 + 586) & 0xFFFFFFFF;
$t366 = __loadF64($l51 + 32);
$l3 = $l61 + ($l3 + ($l2 + ($l33 + $t366)));
$t367 = __loadI64($l30 + 6472);
$l53 = $t367;
$l31 = $l49;
$t368 = __loadI32($l30 + 6456);
$l13 = $t368;
$l55 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t369 = ($l31 === 0);
if ($t369) { break 2; }
$t370 = __loadF64($l51 + 56);
$l2 = $l4 + $t370;
$t371 = __loadF64((($l55 + 24) & 0xFFFFFFFF));
$l61 = $t371;
do {
$t372 = __loadI328U($l56 + 596);
$l9 = (1 << ($t372 & 31)) & 0xFFFFFFFF;
$t373 = $l9 & 25;
if ($t373) { break 1; }
do {
$t374 = $l9 & 36;
if ($t374) { break 1; }
$l2 = (($l64 > $l61)) ? ($l2 + (($l64 - $l61) * (0.5))) : $l2;
break 2;
} while (false);
$l2 = (($l64 > $l61)) ? ($l2 + ($l64 - $l61)) : $l2;
} while (false);
$t375 = __loadF64($l56 + 552);
$t376 = __loadF64($l56 + 568);
$t377 = __loadF64((($l55 + 32) & 0xFFFFFFFF));
$t378 = __loadI328U($l56 + 599);
F1205::run(($l30 + 6216) & 0xFFFFFFFF, $l15, $l42, $l55, $t375, $l43, $l2, ($l22) ? ((\floor((($l3 * (1.3333333333333333)) + (0.5)))) * (0.75)) : $l3, $t376, $t377, $t378);
F1194::run($l15, ($l30 + 6216) & 0xFFFFFFFF);
$t379 = __loadI32($l0);
$l9 = $t379;
do {
$t380 = __loadI64($l0 + 8);
$l50 = $t380;
$t381 = __loadI64($l0 + 16);
$l54 = $t381;
$t382 = __ltu64($l50, $l54);
if ($t382) { break 1; }
F68::run($l30, $l9, $l50, $l54, 584, 2757258591);
$t383 = __loadI32($l30);
$l9 = $t383;
$t384 = __loadI64($l30 + 8);
$l54 = $t384;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l54);
__storeI32($l0, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l50 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l9 + 8) & 0xFFFFFFFF, ($l30 + 6216) & 0xFFFFFFFF, 240);
__storeI328($l9, 23);
__storeI64($l0 + 8, __add64($l50, 1));
$l31 = __add64($l31, -1);
$l55 = ($l55 + 48) & 0xFFFFFFFF;
$l3 = $l65 + $l3;
continue 1;
}
} while (false);
F1666::run($l13, $l49, $l53);
continue 1;
}
} while (false);
$l57 = 2;
} while (false);
$l56 = 0;
} while (false);
$l2 = $l32;
$l61 = $l65;
break 6;
} while (false);
$l2 = $l65;
$l64 = $l62;
break 5;
} while (false);
$l56 = 1;
} while (false);
$l2 = $l59;
$l64 = $l62;
$l57 = 1;
break 3;
} while (false);
$l64 = $l63;
$l3 = $l60;
} while (false);
$l57 = 4;
} while (false);
$t385 = F934::run($l51, $l2);
$l62 = $t385;
$t386 = F934::run(($l51 + 24) & 0xFFFFFFFF, $l3);
$l63 = $t386;
$t387 = F934::run(($l51 + 48) & 0xFFFFFFFF, $l2);
$l59 = $t387;
$t388 = F934::run(($l51 + 72) & 0xFFFFFFFF, $l3);
$l60 = $t388;
$t389 = __loadF64($l51 + 160);
$t390 = __loadF64($l51 + 192);
$l65 = $t389 + (($l2 * $t390) * (0.01));
$t391 = __loadF64($l51 + 488);
$t392 = __loadI328U((($l51 + 500) & 0xFFFFFFFF));
$t393 = F773::run($t391, $t392);
$l66 = $t393;
$t394 = __loadF64($l51 + 168);
$t395 = __loadF64($l51 + 200);
$l67 = $t394 + (($l3 * $t395) * (0.01));
$t396 = __loadF64($l51 + 536);
$t397 = __loadI328U((($l51 + 548) & 0xFFFFFFFF));
$t398 = F773::run($t396, $t397);
$l68 = $t398;
$t399 = __loadF64($l51 + 176);
$t400 = __loadF64($l51 + 208);
$l69 = $t399 + (($l2 * $t400) * (0.01));
$t401 = __loadF64($l51 + 504);
$t402 = __loadI328U((($l51 + 516) & 0xFFFFFFFF));
$t403 = F773::run($t401, $t402);
$l70 = $t403;
$t404 = __loadF64($l51 + 184);
$t405 = __loadF64($l51 + 216);
$l71 = $t404 + (($l3 * $t405) * (0.01));
$t406 = __loadF64($l51 + 520);
$t407 = __loadI328U((($l51 + 532) & 0xFFFFFFFF));
$t408 = F773::run($t406, $t407);
$l72 = $t408;
do {
do {
$t409 = __loadI64((($l51 + 472) & 0xFFFFFFFF));
$l31 = $t409;
$t410 = ($l31 !== 0);
if ($t410) { break 1; }
$t411 = __loadI64($l51 + 288);
$l31 = $t411;
__storeI64($l30 + 296, $l31);
$t412 = __loadI64($l51 + 280);
__storeI64($l30 + 288, $t412);
$t413 = __loadI64($l51 + 272);
__storeI64($l30 + 280, $t413);
do {
do {
$t414 = ($l31 > 0);
if ($t414) { break 1; }
$t415 = ($l31 !== -5764607523034234880);
if ($t415) { break 2; }
} while (false);
F179::run(($l30 + 280) & 0xFFFFFFFF);
} while (false);
F68::run(($l30 + 128) & 0xFFFFFFFF, 0, 0, 0, 24, 2757258591);
$t416 = __loadI64($l30 + 136);
$l31 = $t416;
$t417 = __loadI32($l30 + 128);
$l58 = $t417;
$t418 = __loadI64($l30 + 296);
__storeI64($l58 + 16, $t418);
$t419 = __loadI64($l30 + 288);
__storeI64($l58 + 8, $t419);
$t420 = __loadI64($l30 + 280);
__storeI64($l58, $t420);
$t421 = __loadI3216U($l51 + 584);
$t422 = __loadI328U($l51 + 595);
$t423 = F158::run($l15, $l58, 1, $t421, $t422, 100.0);
$l52 = $t423;
F69::run($l58, 1, $l31);
break 2;
} while (false);
$t424 = __loadI32($l51 + 464);
$t425 = __loadI3216U($l51 + 584);
$t426 = __loadI328U($l51 + 595);
$t427 = F158::run($l15, $t424, $l31, $t425, $t426, 100.0);
$l52 = $t427;
} while (false);
$l66 = $l66 + $l65;
$l67 = $l68 + $l67;
$l68 = $l70 + $l69;
$l69 = $l72 + $l71;
$t428 = __loadI328U($l51 + 598);
$l58 = $t428;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t429 = ($l56 === 0);
if ($t429) { break 1; }
$l73 = ($l51 + 320) & 0xFFFFFFFF;
$t430 = __loadI328U((($l51 + 336) & 0xFFFFFFFF));
$l56 = $t430;
$l74 = (int)(($l56 === 0));
$t431 = ($l55 === 4294967295);
if ($t431) { break 2; }
$t432 = ($l55 >= $l34);
if ($t432) { break 9; }
$l65 = $l67 + $l69;
$t433 = __loadF64((($l18 + (__mul32($l55, 136))) & 0xFFFFFFFF) + 16);
$t434 = F1836::run($l73, ($l51 + 368) & 0xFFFFFFFF, ($l51 + 392) & 0xFFFFFFFF, $l3, $l65 + $t433, $l65, (int)((($l58 & 255) !== 0)));
$l65 = $l63 + ($l60 + $t434);
break 8;
} while (false);
$l56 = ($l51 + 344) & 0xFFFFFFFF;
$t435 = __loadI328U((($l51 + 360) & 0xFFFFFFFF));
$l74 = (int)(($t435 === 0));
$t436 = ($l55 === 4294967295);
if ($t436) { break 2; }
$t437 = ($l55 >= $l34);
if ($t437) { break 8; }
$l65 = $l66 + $l68;
$t438 = __loadF64((($l18 + (__mul32($l55, 136))) & 0xFFFFFFFF) + 24);
$t439 = F1836::run($l56, ($l51 + 416) & 0xFFFFFFFF, ($l51 + 440) & 0xFFFFFFFF, $l2, $l65 + $t438, $l65, (int)((($l58 & 255) !== 0)));
$l65 = $l59 + ($l62 + $t439);
break 7;
} while (false);
$l65 = 0.0;
$t440 = $l56;
if ($t440) { break 3; }
$t441 = __loadI64($l30 + 9592);
$l31 = $t441;
$t442 = __loadI64($l30 + 9584);
$t443 = (((($l31 < -6917529027641081856)) ? ((__shru64($l31, 56)) & 31) : $t442) === 0);
if ($t443) { break 3; }
$t444 = __loadF64($l51 + 552);
$l65 = $t444;
F1842::run(($l30 + 10152) & 0xFFFFFFFF, $l51);
__copy($__bloodpdfEngineM, ($l30 + 3280) & 0xFFFFFFFF, ($l30 + 10152) & 0xFFFFFFFF, 2936);
F1665::run(($l30 + 9552) & 0xFFFFFFFF, $l15, $l52, ($l30 + 9576) & 0xFFFFFFFF, $l65, 1000000000000.0, ($l30 + 3280) & 0xFFFFFFFF);
F918::run(($l30 + 3280) & 0xFFFFFFFF);
$t445 = __loadI32($l30 + 9552);
$l75 = $t445;
$l56 = ($l75 + 24) & 0xFFFFFFFF;
$l65 = 0.0;
$t446 = __loadI64($l30 + 9560);
$l54 = $t446;
$l31 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t447 = ($l31 === 0);
if ($t447) { break 3; }
$l31 = __add64($l31, -1);
$t448 = __loadF64($l56);
$t449 = F55::run($l65, $t448);
$l65 = $t449;
$l56 = ($l56 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l65 = $l66 + $l68;
$t450 = __loadI64($l30 + 9592);
$l31 = $t450;
$t451 = __loadI64($l30 + 9584);
$t452 = (((int)((((($l31 < -6917529027641081856)) ? ((__shru64($l31, 56)) & 31) : $t451) === 0))) === 0);
if ($t452) { break 3; }
$l70 = 0.0;
break 4;
} while (false);
$t453 = __loadI64($l30 + 9568);
F1666::run($l75, $l54, $t453);
} while (false);
$l70 = $l67 + $l69;
$t454 = F1836::run($l73, ($l51 + 368) & 0xFFFFFFFF, ($l51 + 392) & 0xFFFFFFFF, $l3, $l70 + $l65, $l70, (int)((($l58 & 255) !== 0)));
$l65 = $l63 + ($l60 + $t454);
break 3;
} while (false);
F1842::run(($l30 + 344) & 0xFFFFFFFF, $l51);
$t455 = F159::run($l15, $l52, ($l30 + 344) & 0xFFFFFFFF);
$l70 = $t455;
F918::run(($l30 + 344) & 0xFFFFFFFF);
} while (false);
$t456 = F1836::run($l56, ($l51 + 416) & 0xFFFFFFFF, ($l51 + 440) & 0xFFFFFFFF, $l2, $l65 + $l70, $l65, (int)((($l58 & 255) !== 0)));
$l65 = $l59 + ($l62 + $t456);
} while (false);
do {
$t457 = __ltu64($l47, $l46);
if ($t457) { break 1; }
F180::run(($l30 + 112) & 0xFFFFFFFF, $l48, $l47, $l46, 160, 2757258591);
$t458 = __loadI32($l30 + 112);
$l48 = $t458;
$t459 = __loadI64($l30 + 120);
$l46 = $t459;
} while (false);
$l56 = ($l48 + (__mul32((($l47 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
$t460 = __loadI64($l30 + 9592);
__storeI64($l56 + 112, $t460);
$t461 = __loadI64($l30 + 9584);
__storeI64($l56 + 104, $t461);
$t462 = __loadI64($l30 + 9576);
__storeI64($l56 + 96, $t462);
__storeI328($l56 + 153, $l57);
__storeI64($l56 + 120, $l50);
__storeI64($l56 + 128, $l53);
__storeI32($l56 + 144, $l52);
__storeF64($l56 + 88, $l60);
__storeF64($l56 + 80, $l59);
__storeF64($l56 + 72, $l63);
__storeF64($l56 + 64, $l62);
__storeF64($l56 + 56, $l69);
__storeF64($l56 + 48, $l68);
__storeF64($l56 + 40, $l67);
__storeF64($l56 + 32, $l66);
__storeF64($l56 + 24, $l2);
__storeF64($l56 + 16, $l3);
__storeF64($l56 + 8, $l61);
__storeF64($l56, $l64);
__storeI328($l56 + 152, $l74);
__storeF64($l56 + 136, $l65);
__storeI32($l56 + 148, $l55);
$l47 = __add64($l47, 1);
continue 2;
} while (false);
break;
}
F41::run(1378629295, 234);
throw new \RuntimeException('wasm trap: unreachable');
}
}
