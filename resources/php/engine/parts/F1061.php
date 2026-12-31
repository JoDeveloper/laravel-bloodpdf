<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1061 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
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
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l5 = ($__bloodpdfEngineG0 - 18032) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__fill($__bloodpdfEngineM, ($l5 + 10936) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l5 + 10840) & 0xFFFFFFFF, 0, 48);
__storeI64($l5 + 10432, 0);
__storeI64($l5 + 10424, 0);
__storeI64($l5 + 10416, 0);
__storeI64($l5 + 10408, 0);
__storeI64($l5 + 10152, 0);
__storeI64($l5 + 10160, 0);
__storeI64($l5 + 10168, 0);
__storeI64($l5 + 10176, 0);
__storeI64($l5 + 9800, 0);
__storeI64($l5 + 9808, 0);
__storeI64($l5 + 9816, 0);
__storeI64($l5 + 9824, 0);
$t0 = __loadI328U($l0 + 2917);
$l6 = $t0;
$t1 = __loadI328U($l0 + 2870);
F1050::run(($l5 + 4080) & 0xFFFFFFFF, $l2, $l6, $t1);
$t2 = __loadI64($l5 + 4096);
__storeI64($l5 + 12840, $t2);
$t3 = __loadI64($l5 + 4088);
__storeI64($l5 + 12832, $t3);
$t4 = __loadI64($l5 + 4080);
__storeI64($l5 + 12824, $t4);
F59::run(($l5 + 4056) & 0xFFFFFFFF, $l3);
$t5 = __loadI64($l5 + 4072);
$l7 = $t5;
__storeI64($l5 + 9664, $l7);
$t6 = __loadI64($l5 + 4064);
__storeI64($l5 + 9656, $t6);
$t7 = __loadI64($l5 + 4056);
__storeI64($l5 + 9648, $t7);
F60::run(($l5 + 4032) & 0xFFFFFFFF, ($l5 + 9648) & 0xFFFFFFFF);
$t8 = __loadI64($l5 + 4048);
$l8 = $t8;
$t9 = __loadI64($l5 + 4040);
$l9 = $t9;
$t10 = __loadI32($l5 + 4036);
$l10 = $t10;
$t11 = __loadI32($l5 + 4032);
$l2 = $t11;
do {
$t12 = ($l7 < 1);
if ($t12) { break 1; }
F61::run(($l5 + 9648) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 12804, $l10);
__storeI32($l5 + 12800, $l2);
__storeI64($l5 + 12816, $l8);
__storeI64($l5 + 12808, $l9);
do {
do {
$l11 = (__shru64($l8, 56)) & 31;
$t13 = (((($l8 < -6917529027641081856)) ? $l11 : $l9) !== 0);
if ($t13) { break 1; }
do {
$t14 = ($l8 < 1);
if ($t14) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t15 = __loadI64($l5 + 12840);
$t16 = ($t15 < 1);
if ($t16) { break 2; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = __loadI32($l5 + 12824);
$t18 = __loadI64($l5 + 12840);
$l7 = $t18;
$l10 = (int)(($l7 < -6917529027641081856));
$l12 = ($l10) ? (($l5 + 12824) & 0xFFFFFFFF) : $t17;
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
$t19 = __loadI64($l5 + 12832);
$l13 = ($l10) ? ((__shru64($l7, 56)) & 31) : $t19;
$l14 = __add64($l13, -20);
$t20 = !__ltu64(1, $l14);
if ($t20) { break 1; }
do {
$t21 = ($l13 === 28);
if ($t21) { break 1; }
$t22 = ($l13 !== 3);
if ($t22) { break 3; }
$t23 = F20::run($l12, 268339, 3);
$t24 = $t23;
if ($t24) { break 3; }
do {
$t25 = ($l7 < 1);
if ($t25) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
$t26 = __loadI64($l5 + 12816);
$l8 = $t26;
$l11 = (__shru64($l8, 56)) & 31;
$t27 = __loadI64($l5 + 12808);
$l9 = $t27;
$t28 = __loadI32($l5 + 12800);
$l2 = $t28;
} while (false);
do {
do {
do {
$l3 = (int)(($l8 < -6917529027641081856));
$l9 = __add64((($l3) ? $l11 : $l9), -5);
$t29 = __ltu64(2, $l9);
if ($t29) { break 1; }
$l3 = ($l3) ? (($l5 + 12800) & 0xFFFFFFFF) : $l2;
do {
do {
$t30 = ($l9 & 0xFFFFFFFF);
if ($t30 === 0) { break 2; } elseif ($t30 === 1) { break 3; } elseif ($t30 === 2) { break 1; } else { break 2; }
} while (false);
do {
$t31 = F20::run($l3, 268444, 7);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
$t33 = F20::run($l3, 264307, 7);
$t34 = $t33;
if ($t34) { break 3; }
} while (false);
$t35 = __loadI328U($l0 + 2919);
$l2 = $t35;
$t36 = __loadI328U($l0 + 2918);
$l10 = $t36;
$t37 = __loadI328U($l0 + 2917);
$l12 = $t37;
$t38 = F20::run($l3, 268444, 7);
$t39 = ($t38 === 0);
if ($t39) { break 3; }
$t40 = F20::run($l3, 264307, 7);
$l3 = (int)(($t40 === 0));
break 14;
} while (false);
$t41 = F20::run($l3, 264785, 5);
$t42 = ($t41 === 0);
if ($t42) { break 3; }
} while (false);
$l2 = 0;
$t43 = ($l8 < 1);
if ($t43) { break 17; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
break 17;
} while (false);
do {
$t44 = ($l8 < 1);
if ($t44) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
F181::run(($l5 + 12896) & 0xFFFFFFFF);
F918::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l5 + 12896) & 0xFFFFFFFF, 2936);
break 12;
} while (false);
$t45 = __loadI328U($l0 + 2919);
$l2 = $t45;
$t46 = __loadI328U($l0 + 2918);
$l10 = $t46;
$t47 = __loadI328U($l0 + 2917);
$l12 = $t47;
$l3 = 0;
break 10;
} while (false);
$t48 = F20::run($l12, 268712, 28);
$t49 = $t48;
if ($t49) { break 2; }
break 3;
} while (false);
do {
do {
$t50 = ($l14 & 0xFFFFFFFF);
if ($t50 === 0) { break 1; } elseif ($t50 === 1) { break 2; } else { break 1; }
} while (false);
$t51 = F20::run($l12, 268720, 20);
$t52 = ($t51 === 0);
if ($t52) { break 3; }
break 2;
} while (false);
$t53 = F20::run($l12, 264797, 21);
$t54 = $t53;
if ($t54) { break 1; }
do {
$t55 = ($l7 < 1);
if ($t55) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
$t56 = __loadI64($l5 + 12816);
$l8 = $t56;
$l11 = (__shru64($l8, 56)) & 31;
$t57 = __loadI64($l5 + 12808);
$l9 = $t57;
$t58 = __loadI32($l5 + 12800);
$l2 = $t58;
} while (false);
$l10 = 0;
do {
do {
do {
$l12 = (int)(($l8 < -6917529027641081856));
$l9 = __add64((($l12) ? $l11 : $l9), -4);
$t59 = __ltu64(3, $l9);
if ($t59) { break 1; }
$l2 = ($l12) ? (($l5 + 12800) & 0xFFFFFFFF) : $l2;
do {
do {
do {
do {
do {
$t60 = ($l9 & 0xFFFFFFFF);
if ($t60 === 0) { break 1; } elseif ($t60 === 1) { break 5; } elseif ($t60 === 2) { break 6; } elseif ($t60 === 3) { break 2; } else { break 1; }
} while (false);
$t61 = __loadI32($l2);
$t62 = ($t61 === 1869903201);
if ($t62) { break 2; }
break 5;
} while (false);
$t63 = F20::run($l2, 268444, 7);
$t64 = $t63;
if ($t64) { break 2; }
} while (false);
do {
$t65 = ($l8 < 1);
if ($t65) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2200, 0);
__storeI64($l0 + 2192, 0);
__storeI64($l0 + 2184, 0);
$l2 = 1;
break 18;
} while (false);
$t66 = F20::run($l2, 264307, 7);
$t67 = $t66;
if ($t67) { break 2; }
$t68 = ($l8 < 1);
if ($t68) { break 3; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
break 3;
} while (false);
$t69 = F20::run($l2, 264785, 5);
$l10 = (int)(($t69 === 0));
} while (false);
do {
$t70 = ($l8 < 1);
if ($t70) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t71 = ($l10 === 0);
if ($t71) { break 2; }
} while (false);
$t72 = __loadI64($l1 + 2200);
__storeI64($l0 + 2200, $t72);
$t73 = __loadI64($l1 + 2192);
__storeI64($l0 + 2192, $t73);
$t74 = __loadI64($l1 + 2184);
__storeI64($l0 + 2184, $t74);
$l2 = 1;
break 14;
} while (false);
F82::run(($l5 + 12744) & 0xFFFFFFFF, $l3, $l4);
$l2 = 0;
$t75 = __loadI328U($l5 + 12744);
$t76 = ($t75 !== 1);
if ($t76) { break 13; }
$t77 = __loadI328U($l5 + 12768);
$l3 = $t77;
$t78 = (((($l3 + 4294967295) & 0xFFFFFFFF) & 255) > 1);
if ($t78) { break 13; }
$t79 = __loadI64($l5 + 12760);
__storeI64($l0 + 2192, $t79);
$t80 = __loadI64($l5 + 12752);
__storeI64($l0 + 2184, $t80);
__storeI328($l0 + 2200, $l3);
$l3 = ((($l5 + 12744) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$t81 = __loadI32($l3);
__storeI32($l0 + 2201, $t81);
$t82 = __loadI32($l3 + 3);
__storeI32($l0 + 2204, $t82);
$l2 = 1;
break 13;
} while (false);
__storeI64($l5 + 9640, 0);
__storeI64($l5 + 9632, 1);
__storeI32($l5 + 9628, 0);
__storeI32($l5 + 9624, 302742);
do {
do {
do {
$t83 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9624) & 0xFFFFFFFF);
$l15 = $t83;
$t84 = (($l15 & 1) === 0);
if ($t84) { break 1; }
__storeI64($l5 + 9616, 0);
__storeI64($l5 + 9608, 10);
__storeI32($l5 + 9604, 0);
__storeI32($l5 + 9600, 302629);
do {
$t85 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9600) & 0xFFFFFFFF);
$t86 = (($t85 & 1) === 0);
if ($t86) { break 1; }
do {
$t87 = __loadI64($l5 + 12840);
$l8 = $t87;
$t88 = __loadI64($l5 + 12832);
$l2 = (int)(($l8 < -6917529027641081856));
$t89 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t88) !== 6);
if ($t89) { break 1; }
$t90 = __loadI32($l5 + 12824);
$t91 = F20::run(($l2) ? (($l5 + 12824) & 0xFFFFFFFF) : $t90, 264658, 6);
$t92 = $t91;
if ($t92) { break 1; }
__storeI64($l5 + 9592, 0);
__storeI64($l5 + 9584, 10);
__storeI32($l5 + 9580, 0);
__storeI32($l5 + 9576, 302629);
$t93 = F165::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9576) & 0xFFFFFFFF);
$t94 = (($t93 & 1) === 0);
if ($t94) { break 1; }
__storeI64($l5 + 9568, 0);
__storeI64($l5 + 9560, 1);
__storeI32($l5 + 9556, 0);
__storeI32($l5 + 9552, 302356);
$t95 = F76::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9552) & 0xFFFFFFFF);
$t96 = $t95 & 1;
if ($t96) { break 4; }
} while (false);
do {
$t97 = __loadI64($l0 + 1168);
$t98 = ($t97 < 1);
if ($t98) { break 1; }
F61::run(($l0 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1168, 0);
__storeI64($l0 + 1160, 11);
__storeI32($l0 + 1156, 0);
__storeI32($l0 + 1152, 302276);
break 3;
} while (false);
__storeI64($l5 + 9544, 0);
__storeI64($l5 + 9536, 6);
__storeI32($l5 + 9532, 0);
__storeI32($l5 + 9528, 302684);
$t99 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9528) & 0xFFFFFFFF);
$t100 = (($t99 & 1) === 0);
if ($t100) { break 2; }
F82::run(($l5 + 12712) & 0xFFFFFFFF, $l3, $l4);
$t101 = __loadI328U($l5 + 12712);
$t102 = $t101;
if ($t102) { break 2; }
F1048::run(($l5 + 12688) & 0xFFFFFFFF, $l3);
$t103 = __loadI328U($l5 + 12688);
$t104 = $t103;
if ($t104) { break 2; }
do {
$t105 = __loadI64($l0 + 1168);
$t106 = ($t105 < 1);
if ($t106) { break 1; }
F61::run(($l0 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1168, 0);
__storeI64($l0 + 1160, 7);
__storeI32($l0 + 1156, 0);
__storeI32($l0 + 1152, 302288);
break 2;
} while (false);
$t107 = __loadI64($l0 + 1208);
$t108 = ($t107 !== 0);
if ($t108) { break 1; }
$t109 = __loadI64((($l1 + 1208) & 0xFFFFFFFF));
$t110 = ($t109 === 0);
if ($t110) { break 2; }
} while (false);
__storeI64($l5 + 9520, 0);
__storeI64($l5 + 9512, 193);
__storeI32($l5 + 9508, 0);
__storeI32($l5 + 9504, 283070);
do {
do {
do {
do {
do {
do {
do {
$t111 = F1018::run(($l5 + 9504) & 0xFFFFFFFF, ($l5 + 12824) & 0xFFFFFFFF);
$t112 = (($t111 & 1) === 0);
if ($t112) { break 1; }
$l10 = ($l0 + 1200) & 0xFFFFFFFF;
F1544::run($l10, ($l5 + 12824) & 0xFFFFFFFF);
$t113 = __loadI64($l5 + 12816);
$l8 = $t113;
$t114 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l2) ? ((__shru64($l8, 56)) & 31) : $t114), -5);
$t115 = __ltu64(2, $l8);
if ($t115) { break 4; }
$t116 = __loadI32($l5 + 12800);
$l2 = ($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t116;
$t117 = ($l8 & 0xFFFFFFFF);
if ($t117 === 0) { break 3; } elseif ($t117 === 1) { break 4; } elseif ($t117 === 2) { break 2; } else { break 3; }
} while (false);
$t118 = __loadI64($l5 + 12840);
$l8 = $t118;
$t119 = __loadI64($l5 + 12832);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l2) ? ((__shru64($l8, 56)) & 31) : $t119), -5);
$t120 = __ltu64(2, $l8);
if ($t120) { break 7; }
$t121 = __loadI32($l5 + 12824);
$l2 = ($l2) ? (($l5 + 12824) & 0xFFFFFFFF) : $t121;
$t122 = ($l8 & 0xFFFFFFFF);
if ($t122 === 0) { break 4; } elseif ($t122 === 1) { break 6; } elseif ($t122 === 2) { break 5; } else { break 4; }
} while (false);
do {
$t123 = F20::run($l2, 264307, 7);
$t124 = ($t123 === 0);
if ($t124) { break 1; }
$t125 = F20::run($l2, 268444, 7);
$t126 = $t125;
if ($t126) { break 3; }
break 7;
} while (false);
$t127 = __loadI64($l1 + 1208);
$l8 = $t127;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t128 = ($l8 === 0);
if ($t128) { break 7; }
do {
$t129 = __loadI32($l1 + 1200);
$l10 = ($t129 + $l2) & 0xFFFFFFFF;
$t130 = __loadI64((($l10 + 16) & 0xFFFFFFFF));
$l9 = $t130;
$t131 = __loadI64((($l10 + 8) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
$t132 = __loadI64($l5 + 12840);
$t133 = ($l12) ? ((__shru64($l9, 56)) & 31) : $t131;
$l9 = $t132;
$t134 = __loadI64($l5 + 12832);
$l16 = (int)(($l9 < -6917529027641081856));
$l9 = ($l16) ? ((__shru64($l9, 56)) & 31) : $t134;
$t135 = ($t133 !== $l9);
if ($t135) { break 1; }
do {
$t136 = ($l9 === 0);
if ($t136) { break 1; }
$t137 = __loadI32($l10);
$t138 = __loadI32($l5 + 12824);
$t139 = F20::run(($l12) ? $l10 : $t137, ($l16) ? (($l5 + 12824) & 0xFFFFFFFF) : $t138, ($l9 & 0xFFFFFFFF));
$t140 = $t139;
if ($t140) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 4400) & 0xFFFFFFFF, $l10, 80);
F998::run(($l5 + 4400) & 0xFFFFFFFF);
$t141 = __loadI32($l0 + 1200);
$l10 = $t141;
do {
$t142 = __loadI64($l0 + 1208);
$l9 = $t142;
$t143 = __loadI64($l0 + 1216);
$l7 = $t143;
$t144 = __ltu64($l9, $l7);
if ($t144) { break 1; }
F68::run(($l5 + 4016) & 0xFFFFFFFF, $l10, $l9, $l7, 80, 81219597);
$t145 = __loadI32($l5 + 4016);
$l10 = $t145;
$t146 = __loadI64($l5 + 4024);
$l7 = $t146;
__storeI64($l0 + 1200, 0);
__storeI64($l0 + 1216, $l7);
__storeI32($l0 + 1200, $l10);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, ($l5 + 4400) & 0xFFFFFFFF, 80);
__storeI64($l0 + 1208, __add64($l9, 1));
} while (false);
$l8 = __add64($l8, -1);
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t147 = F20::run($l2, 264785, 5);
$t148 = ($t147 === 0);
if ($t148) { break 5; }
} while (false);
F1563::run($l10, ($l5 + 12824) & 0xFFFFFFFF, $l3, $l4);
break 4;
} while (false);
$t149 = F20::run($l2, 264791, 5);
$t150 = $t149;
if ($t150) { break 3; }
__storeI64($l5 + 9484, 0);
__storeI32($l5 + 9480, 309776);
__storeI64($l5 + 9492, 0);
__storeI32($l5 + 9500, 0);
F1564::run(($l0 + 1200) & 0xFFFFFFFF, ($l5 + 9480) & 0xFFFFFFFF, $l3, $l4);
$t151 = __loadI64($l5 + 9496);
$t152 = ($t151 < 1);
if ($t152) { break 3; }
F61::run(($l5 + 9480) & 0xFFFFFFFF);
break 3;
} while (false);
$t153 = F20::run($l2, 269503, 7);
$t154 = $t153;
if ($t154) { break 2; }
__storeI64($l5 + 9472, 0);
__storeI64($l5 + 9464, 8);
__storeI32($l5 + 9460, 0);
__storeI32($l5 + 9456, 301563);
F1564::run(($l0 + 1200) & 0xFFFFFFFF, ($l5 + 9456) & 0xFFFFFFFF, $l3, $l4);
$t155 = __loadI64($l5 + 9472);
$t156 = ($t155 < 1);
if ($t156) { break 2; }
F61::run(($l5 + 9456) & 0xFFFFFFFF);
break 2;
} while (false);
$t157 = F20::run($l2, 267382, 6);
$t158 = $t157;
if ($t158) { break 1; }
__storeI64($l5 + 9448, 0);
__storeI64($l5 + 9440, 7);
__storeI32($l5 + 9436, 0);
__storeI32($l5 + 9432, 301546);
F1564::run(($l0 + 1200) & 0xFFFFFFFF, ($l5 + 9432) & 0xFFFFFFFF, $l3, $l4);
$t159 = __loadI64($l5 + 9448);
$t160 = ($t159 < 1);
if ($t160) { break 1; }
F61::run(($l5 + 9432) & 0xFFFFFFFF);
} while (false);
do {
$t161 = __loadI64($l5 + 12816);
$l8 = $t161;
$t162 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l2) ? ((__shru64($l8, 56)) & 31) : $t162), -5);
$t163 = __ltu64(2, $l8);
if ($t163) { break 1; }
$t164 = __loadI32($l5 + 12800);
$l2 = ($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t164;
do {
do {
do {
do {
do {
do {
$t165 = ($l8 & 0xFFFFFFFF);
if ($t165 === 0) { break 2; } elseif ($t165 === 1) { break 7; } elseif ($t165 === 2) { break 1; } else { break 2; }
} while (false);
$t166 = F20::run($l2, 264307, 7);
$t167 = $t166;
if ($t167) { break 2; }
break 4;
} while (false);
$t168 = F20::run($l2, 264785, 5);
$t169 = $t168;
if ($t169) { break 5; }
do {
$t170 = __loadI64($l5 + 12840);
$l8 = $t170;
$t171 = __loadI64($l5 + 12832);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l2) ? ((__shru64($l8, 56)) & 31) : $t171), -9);
$t172 = __ltu64(6, $l8);
if ($t172) { break 1; }
$t173 = __loadI32($l5 + 12824);
$l2 = ($l2) ? (($l5 + 12824) & 0xFFFFFFFF) : $t173;
do {
do {
do {
do {
$t174 = ($l8 & 0xFFFFFFFF);
if ($t174 === 0) { break 2; } elseif ($t174 === 1) { break 5; } elseif ($t174 === 2) { break 1; } elseif ($t174 === 3) { break 4; } elseif ($t174 === 4) { break 5; } elseif ($t174 === 5) { break 5; } elseif ($t174 === 6) { break 3; } else { break 2; }
} while (false);
$t175 = F20::run($l2, 263335, 11);
$t176 = ($t175 === 0);
if ($t176) { break 7; }
break 4;
} while (false);
$t177 = F20::run($l2, 266978, 9);
$t178 = ($t177 === 0);
if ($t178) { break 6; }
break 3;
} while (false);
$t179 = F20::run($l2, 270757, 15);
$t180 = ($t179 === 0);
if ($t180) { break 5; }
break 2;
} while (false);
$t181 = F20::run($l2, 271287, 12);
$t182 = ($t181 === 0);
if ($t182) { break 4; }
} while (false);
__storeI64($l5 + 12912, 0);
__storeI64($l5 + 12904, 485);
__storeI32($l5 + 12900, 0);
__storeI32($l5 + 12896, 283264);
$l2 = 1;
$t183 = F1018::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 12824) & 0xFFFFFFFF);
$t184 = $t183 & 1;
if ($t184) { break 4; }
break 2;
} while (false);
$t185 = F20::run($l2, 268444, 7);
$t186 = $t185;
if ($t186) { break 4; }
} while (false);
$l2 = 0;
$t187 = __loadI64($l5 + 12840);
$l8 = $t187;
$t188 = __loadI64($l5 + 12832);
$l10 = (int)(($l8 < -6917529027641081856));
$t189 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t188) !== 4);
if ($t189) { break 2; }
$t190 = __loadI32($l5 + 12824);
$t191 = __loadI32((($l10) ? (($l5 + 12824) & 0xFFFFFFFF) : $t190));
$t192 = ($t191 !== 2019912806);
if ($t192) { break 2; }
$t193 = __loadI64($l5 + 12816);
$l8 = $t193;
$t194 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t195 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t194) !== 5);
if ($t195) { break 3; }
$t196 = __loadI32($l5 + 12800);
$t197 = F20::run(($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t196, 264785, 5);
$t198 = $t197;
if ($t198) { break 3; }
break 2;
} while (false);
$l2 = 1;
} while (false);
__storeI64($l5 + 15848, 0);
__storeI64($l5 + 15840, 2898);
__storeI32($l5 + 15832, 294762);
__storeI32($l5 + 15836, 0);
$t199 = F58::run(($l5 + 15832) & 0xFFFFFFFF, ($l5 + 12824) & 0xFFFFFFFF);
$l10 = $t199;
$t200 = (__s32($l10) < __s32(0));
if ($t200) { break 1; }
do {
do {
$t201 = ($l2 === 0);
if ($t201) { break 1; }
F1064::run($l0, $l1, $l10);
break 2;
} while (false);
F181::run(($l5 + 12896) & 0xFFFFFFFF);
F1064::run($l0, ($l5 + 12896) & 0xFFFFFFFF, $l10);
F918::run(($l5 + 12896) & 0xFFFFFFFF);
} while (false);
do {
$t202 = __loadI64($l5 + 12816);
$t203 = ($t202 < 1);
if ($t203) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
$t204 = __loadI64($l5 + 12840);
$t205 = ($t204 < 1);
if ($t205) { break 13; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 13;
} while (false);
__storeI64($l5 + 9424, 0);
__storeI64($l5 + 9416, 6);
__storeI32($l5 + 9412, 0);
__storeI32($l5 + 9408, 266528);
do {
$t206 = F165::run(($l5 + 12824) & 0xFFFFFFFF, ($l5 + 9408) & 0xFFFFFFFF);
$t207 = (($t206 & 1) === 0);
if ($t207) { break 1; }
$t208 = __loadI32($l0 + 2844);
$t209 = F57::run(($l0 + 2520) & 0xFFFFFFFF, ($l0 + 2536) & 0xFFFFFFFF, ($l0 + 2552) & 0xFFFFFFFF, ($l0 + 2568) & 0xFFFFFFFF, ($l5 + 12824) & 0xFFFFFFFF, $l3, $t208, $l4);
$t210 = (($t209 & 1) === 0);
if ($t210) { break 1; }
do {
$t211 = __loadI64($l5 + 12816);
$t212 = ($t211 < 1);
if ($t212) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
$t213 = __loadI64($l5 + 12840);
$t214 = ($t213 < 1);
if ($t214) { break 13; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 13;
} while (false);
do {
do {
$t215 = __loadI64($l5 + 12840);
$l8 = $t215;
$t216 = __loadI64($l5 + 12832);
$l2 = (int)(($l8 < -6917529027641081856));
$t217 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t216) !== 11);
if ($t217) { break 1; }
$t218 = __loadI32($l5 + 12824);
$t219 = F20::run(($l2) ? (($l5 + 12824) & 0xFFFFFFFF) : $t218, 270667, 11);
$t220 = $t219;
if ($t220) { break 1; }
do {
$t221 = ($l8 < 1);
if ($t221) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 9400, 0);
__storeI64($l5 + 9392, 2);
__storeI32($l5 + 9388, 0);
__storeI32($l5 + 9384, 301596);
do {
$t222 = F165::run($l3, ($l5 + 9384) & 0xFFFFFFFF);
$t223 = $t222 & 1;
if ($t223) { break 1; }
$t224 = __loadI64($l5 + 12816);
$l8 = $t224;
break 3;
} while (false);
__storeI64($l5 + 9376, 0);
__storeI64($l5 + 9368, 1);
__storeI32($l5 + 9364, 0);
__storeI32($l5 + 9360, 301644);
$t225 = F210::run($l3, ($l5 + 9360) & 0xFFFFFFFF);
$l2 = $t225;
$t226 = __loadI64($l5 + 12816);
$l8 = $t226;
$t227 = $l2 & 1;
if ($t227) { break 2; }
do {
$t228 = ($l8 < 1);
if ($t228) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t229 = __loadI64($l3 + 16);
$l8 = $t229;
__storeI64($l5 + 4392, $l8);
$t230 = __loadI64($l3 + 8);
__storeI64($l5 + 4384, $t230);
$t231 = __loadI64($l3);
__storeI64($l5 + 4376, $t231);
do {
do {
$t232 = ($l8 > 0);
if ($t232) { break 1; }
$t233 = ($l8 !== -5764607523034234880);
if ($t233) { break 2; }
} while (false);
F179::run(($l5 + 4376) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 1176) & 0xFFFFFFFF;
do {
$t234 = __loadI64($l0 + 1192);
$t235 = ($t234 < 1);
if ($t235) { break 1; }
F61::run($l3);
} while (false);
$t236 = __loadI64($l5 + 4392);
__storeI64($l3 + 16, $t236);
$t237 = __loadI64($l5 + 4384);
__storeI64($l3 + 8, $t237);
$t238 = __loadI64($l5 + 4376);
__storeI64($l3, $t238);
$l2 = 1;
break 14;
} while (false);
do {
$t239 = (($l15 & 1) === 0);
if ($t239) { break 1; }
__storeI64($l5 + 9352, 0);
__storeI64($l5 + 9344, 7);
__storeI32($l5 + 9340, 0);
__storeI32($l5 + 9336, 302541);
$t240 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9336) & 0xFFFFFFFF);
$t241 = (($t240 & 1) === 0);
if ($t241) { break 1; }
__storeI64($l5 + 9328, 0);
__storeI64($l5 + 9320, 23);
__storeI32($l5 + 9316, 0);
__storeI32($l5 + 9312, 288167);
$t242 = F1018::run(($l5 + 9312) & 0xFFFFFFFF, ($l5 + 12824) & 0xFFFFFFFF);
$t243 = $t242 & 1;
if ($t243) { break 1; }
do {
$t244 = __loadI64($l0 + 1168);
$t245 = ($t244 < 1);
if ($t245) { break 1; }
F61::run(($l0 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1168, 0);
__storeI64($l0 + 1160, 8);
__storeI32($l0 + 1156, 0);
__storeI32($l0 + 1152, 302267);
} while (false);
$t246 = __loadI32($l5 + 12824);
$t247 = __loadI64($l5 + 12840);
$l8 = $t247;
$l2 = (int)(($l8 < -6917529027641081856));
$l10 = ($l2) ? (($l5 + 12824) & 0xFFFFFFFF) : $t246;
do {
do {
do {
do {
$t248 = __loadI64($l5 + 12832);
$l9 = ($l2) ? ((__shru64($l8, 56)) & 31) : $t248;
$t249 = ($l9 === 23);
if ($t249) { break 1; }
$t250 = ($l9 === 15);
if ($t250) { break 2; }
$t251 = ($l9 !== 5);
if ($t251) { break 4; }
$t252 = F20::run($l10, 264791, 5);
$t253 = $t252;
if ($t253) { break 4; }
do {
$t254 = __loadI64($l5 + 12816);
$t255 = ($t254 < 1);
if ($t255) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
$t256 = __loadI64($l5 + 12840);
$l8 = $t256;
} while (false);
do {
$t257 = ($l8 < 1);
if ($t257) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1805::run(($l5 + 12584) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t258 = __loadI328U($l5 + 12584);
$t259 = ($t258 !== 1);
if ($t259) { break 7; }
$t260 = __loadI64($l5 + 12608);
__storeI64($l0 + 1240, $t260);
$t261 = __loadI64($l5 + 12600);
__storeI64($l0 + 1232, $t261);
$t262 = __loadI64($l5 + 12592);
__storeI64($l0 + 1224, $t262);
$l3 = ((($l5 + 12584) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t263 = __loadI64($l3);
__storeI64($l0 + 1248, $t263);
$t264 = __loadI64($l3 + 8);
__storeI64($l0 + 1256, $t264);
$t265 = __loadI64($l3 + 16);
__storeI64($l0 + 1264, $t265);
$l3 = ((($l5 + 12584) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$t266 = __loadI64($l3);
__storeI64($l0 + 1272, $t266);
$t267 = __loadI64($l3 + 8);
__storeI64($l0 + 1280, $t267);
$t268 = __loadI64($l3 + 16);
__storeI64($l0 + 1288, $t268);
$l3 = ((($l5 + 12584) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF;
$t269 = __loadI64($l3 + 16);
__storeI64($l0 + 1312, $t269);
$t270 = __loadI64($l3 + 8);
__storeI64($l0 + 1304, $t270);
$t271 = __loadI64($l3);
__storeI64($l0 + 1296, $t271);
break 17;
} while (false);
$t272 = F20::run($l10, 266938, 23);
$t273 = ($t272 === 0);
if ($t273) { break 2; }
break 3;
} while (false);
$t274 = F20::run($l10, 266946, 15);
$t275 = $t274;
if ($t275) { break 2; }
} while (false);
do {
$t276 = ($l8 < 1);
if ($t276) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F687::run(($l5 + 12560) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF, 44);
do {
$t277 = __loadI64($l5 + 12816);
$t278 = ($t277 < 1);
if ($t278) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t279 = __loadI32($l5 + 12560);
$l12 = $t279;
do {
$t280 = __loadI64($l5 + 12568);
$l7 = $t280;
$t281 = ($l7 !== 0);
if ($t281) { break 1; }
$t282 = __loadI64($l5 + 12576);
F69::run($l12, 0, $t282);
break 13;
} while (false);
$l10 = 0;
$t283 = __loadI64($l5 + 12576);
$l13 = $t283;
$l8 = $l7;
$l2 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t284 = ($l8 === 0);
if ($t284) { break 2; }
F59::run(($l5 + 3992) & 0xFFFFFFFF, $l2);
$t285 = __loadI64($l5 + 4008);
$l9 = $t285;
__storeI64($l5 + 9304, $l9);
$t286 = __loadI64($l5 + 4000);
__storeI64($l5 + 9296, $t286);
$t287 = __loadI64($l5 + 3992);
__storeI64($l5 + 9288, $t287);
$t288 = F1806::run(($l5 + 9288) & 0xFFFFFFFF);
$l1 = $t288 & 255;
do {
$t289 = ($l9 < 1);
if ($t289) { break 1; }
F61::run(($l5 + 9288) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l8, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l10 = ((int)(($l1 !== 4))) | $l10;
continue 1;
}
} while (false);
F69::run($l12, $l7, $l13);
$l2 = 1;
$t290 = (($l10 & 1) === 0);
if ($t290) { break 4; }
F1807::run($l0, 4294967294, $l3, $l4);
break 14;
} while (false);
do {
$t291 = (($l15 & 1) === 0);
if ($t291) { break 1; }
__storeI64($l5 + 9280, 0);
__storeI64($l5 + 9272, 10);
__storeI32($l5 + 9268, 0);
__storeI32($l5 + 9264, 302358);
$t292 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9264) & 0xFFFFFFFF);
$t293 = (($t292 & 1) === 0);
if ($t293) { break 1; }
__storeI64($l5 + 9256, 0);
__storeI64($l5 + 9248, 10);
__storeI32($l5 + 9244, 0);
__storeI32($l5 + 9240, 302358);
F1791::run(($l5 + 12504) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9240) & 0xFFFFFFFF);
do {
$t294 = __loadI328U($l5 + 12504);
$t295 = ($t294 === 0);
if ($t295) { break 1; }
$t296 = __loadI64($l5 + 12528);
__storeI64($l5 + 12552, $t296);
$t297 = __loadI64($l5 + 12520);
__storeI64($l5 + 12544, $t297);
$t298 = __loadI64($l5 + 12512);
__storeI64($l5 + 12536, $t298);
__storeI328($l5 + 9235, 1);
$t299 = __loadI32($l0 + 2844);
__storeI32($l5 + 9236, $t299);
$t300 = F1558::run(($l5 + 12536) & 0xFFFFFFFF, ($l5 + 9235) & 0xFFFFFFFF, 1);
$l8 = $t300;
do {
$t301 = __loadI64($l5 + 12552);
$t302 = ($t301 < 1);
if ($t302) { break 1; }
F61::run(($l5 + 12536) & 0xFFFFFFFF);
} while (false);
$t303 = (((int)((($l8 & 255) === 0))) === 0);
if ($t303) { break 2; }
do {
$t304 = __loadI64($l0 + 1168);
$t305 = ($t304 < 1);
if ($t305) { break 1; }
F61::run(($l0 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1168, 0);
__storeI64($l0 + 1160, 11);
__storeI32($l0 + 1156, 0);
__storeI32($l0 + 1152, 302245);
break 2;
} while (false);
do {
$t306 = __loadI64($l0 + 1168);
$t307 = ($t306 < 1);
if ($t307) { break 1; }
F61::run(($l0 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1168, 0);
__storeI64($l0 + 1160, 11);
__storeI32($l0 + 1156, 0);
__storeI32($l0 + 1152, 302245);
} while (false);
do {
$t308 = F1771::run(($l5 + 12824) & 0xFFFFFFFF);
$l10 = $t308;
$t309 = (__s32($l10) > __s32(4294967295));
if ($t309) { break 1; }
do {
$t310 = __loadI64($l5 + 12816);
$t311 = ($t310 < 1);
if ($t311) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t312 = __loadI64($l5 + 12840);
$t313 = ($t312 < 1);
if ($t313) { break 14; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 14;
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
$t314 = $l10;
if ($t314 === 0) { break 8; } elseif ($t314 === 1) { break 9; } elseif ($t314 === 2) { break 10; } elseif ($t314 === 3) { break 11; } elseif ($t314 === 4) { break 12; } elseif ($t314 === 5) { break 13; } elseif ($t314 === 6) { break 14; } elseif ($t314 === 7) { break 15; } elseif ($t314 === 8) { break 16; } elseif ($t314 === 9) { break 17; } elseif ($t314 === 10) { break 18; } elseif ($t314 === 11) { break 19; } elseif ($t314 === 12) { break 20; } elseif ($t314 === 13) { break 21; } elseif ($t314 === 14) { break 22; } elseif ($t314 === 15) { break 23; } elseif ($t314 === 16) { break 24; } elseif ($t314 === 17) { break 25; } elseif ($t314 === 18) { break 26; } elseif ($t314 === 19) { break 27; } elseif ($t314 === 20) { break 28; } elseif ($t314 === 21) { break 29; } elseif ($t314 === 22) { break 30; } elseif ($t314 === 23) { break 31; } elseif ($t314 === 24) { break 32; } elseif ($t314 === 25) { break 33; } elseif ($t314 === 26) { break 34; } elseif ($t314 === 27) { break 35; } elseif ($t314 === 28) { break 36; } elseif ($t314 === 29) { break 37; } elseif ($t314 === 30) { break 38; } elseif ($t314 === 31) { break 39; } elseif ($t314 === 32) { break 40; } elseif ($t314 === 33) { break 41; } elseif ($t314 === 34) { break 42; } elseif ($t314 === 35) { break 43; } elseif ($t314 === 36) { break 45; } elseif ($t314 === 37) { break 46; } elseif ($t314 === 38) { break 47; } elseif ($t314 === 39) { break 44; } elseif ($t314 === 40) { break 48; } elseif ($t314 === 41) { break 49; } elseif ($t314 === 42) { break 199; } elseif ($t314 === 43) { break 198; } elseif ($t314 === 44) { break 197; } elseif ($t314 === 45) { break 196; } elseif ($t314 === 46) { break 195; } elseif ($t314 === 47) { break 194; } elseif ($t314 === 48) { break 193; } elseif ($t314 === 49) { break 192; } elseif ($t314 === 50) { break 191; } elseif ($t314 === 51) { break 190; } elseif ($t314 === 52) { break 189; } elseif ($t314 === 53) { break 188; } elseif ($t314 === 54) { break 187; } elseif ($t314 === 55) { break 186; } elseif ($t314 === 56) { break 185; } elseif ($t314 === 57) { break 184; } elseif ($t314 === 58) { break 183; } elseif ($t314 === 59) { break 182; } elseif ($t314 === 60) { break 181; } elseif ($t314 === 61) { break 180; } elseif ($t314 === 62) { break 179; } elseif ($t314 === 63) { break 178; } elseif ($t314 === 64) { break 177; } elseif ($t314 === 65) { break 1; } elseif ($t314 === 66) { break 176; } elseif ($t314 === 67) { break 175; } elseif ($t314 === 68) { break 174; } elseif ($t314 === 69) { break 173; } elseif ($t314 === 70) { break 172; } elseif ($t314 === 71) { break 2; } elseif ($t314 === 72) { break 171; } elseif ($t314 === 73) { break 170; } elseif ($t314 === 74) { break 169; } elseif ($t314 === 75) { break 168; } elseif ($t314 === 76) { break 167; } elseif ($t314 === 77) { break 166; } elseif ($t314 === 78) { break 165; } elseif ($t314 === 79) { break 164; } elseif ($t314 === 80) { break 163; } elseif ($t314 === 81) { break 162; } elseif ($t314 === 82) { break 161; } elseif ($t314 === 83) { break 160; } elseif ($t314 === 84) { break 159; } elseif ($t314 === 85) { break 158; } elseif ($t314 === 86) { break 157; } elseif ($t314 === 87) { break 156; } elseif ($t314 === 88) { break 155; } elseif ($t314 === 89) { break 154; } elseif ($t314 === 90) { break 153; } elseif ($t314 === 91) { break 152; } elseif ($t314 === 92) { break 151; } elseif ($t314 === 93) { break 150; } elseif ($t314 === 94) { break 149; } elseif ($t314 === 95) { break 148; } elseif ($t314 === 96) { break 147; } elseif ($t314 === 97) { break 146; } elseif ($t314 === 98) { break 145; } elseif ($t314 === 99) { break 144; } elseif ($t314 === 100) { break 143; } elseif ($t314 === 101) { break 142; } elseif ($t314 === 102) { break 141; } elseif ($t314 === 103) { break 140; } elseif ($t314 === 104) { break 139; } elseif ($t314 === 105) { break 138; } elseif ($t314 === 106) { break 137; } elseif ($t314 === 107) { break 136; } elseif ($t314 === 108) { break 135; } elseif ($t314 === 109) { break 134; } elseif ($t314 === 110) { break 133; } elseif ($t314 === 111) { break 132; } elseif ($t314 === 112) { break 131; } elseif ($t314 === 113) { break 130; } elseif ($t314 === 114) { break 129; } elseif ($t314 === 115) { break 128; } elseif ($t314 === 116) { break 127; } elseif ($t314 === 117) { break 126; } elseif ($t314 === 118) { break 125; } elseif ($t314 === 119) { break 124; } elseif ($t314 === 120) { break 123; } elseif ($t314 === 121) { break 122; } elseif ($t314 === 122) { break 121; } elseif ($t314 === 123) { break 120; } elseif ($t314 === 124) { break 119; } elseif ($t314 === 125) { break 118; } elseif ($t314 === 126) { break 117; } elseif ($t314 === 127) { break 116; } elseif ($t314 === 128) { break 115; } elseif ($t314 === 129) { break 114; } elseif ($t314 === 130) { break 113; } elseif ($t314 === 131) { break 112; } elseif ($t314 === 132) { break 111; } elseif ($t314 === 133) { break 110; } elseif ($t314 === 134) { break 109; } elseif ($t314 === 135) { break 108; } elseif ($t314 === 136) { break 107; } elseif ($t314 === 137) { break 106; } elseif ($t314 === 138) { break 105; } elseif ($t314 === 139) { break 104; } elseif ($t314 === 140) { break 103; } elseif ($t314 === 141) { break 102; } elseif ($t314 === 142) { break 101; } elseif ($t314 === 143) { break 100; } elseif ($t314 === 144) { break 99; } elseif ($t314 === 145) { break 98; } elseif ($t314 === 146) { break 97; } elseif ($t314 === 147) { break 96; } elseif ($t314 === 148) { break 95; } elseif ($t314 === 149) { break 94; } elseif ($t314 === 150) { break 93; } elseif ($t314 === 151) { break 92; } elseif ($t314 === 152) { break 91; } elseif ($t314 === 153) { break 90; } elseif ($t314 === 154) { break 89; } elseif ($t314 === 155) { break 88; } elseif ($t314 === 156) { break 87; } elseif ($t314 === 157) { break 86; } elseif ($t314 === 158) { break 85; } elseif ($t314 === 159) { break 84; } elseif ($t314 === 160) { break 83; } elseif ($t314 === 161) { break 82; } elseif ($t314 === 162) { break 81; } elseif ($t314 === 163) { break 80; } elseif ($t314 === 164) { break 79; } elseif ($t314 === 165) { break 78; } elseif ($t314 === 166) { break 77; } elseif ($t314 === 167) { break 76; } elseif ($t314 === 168) { break 3; } elseif ($t314 === 169) { break 75; } elseif ($t314 === 170) { break 74; } elseif ($t314 === 171) { break 73; } elseif ($t314 === 172) { break 72; } elseif ($t314 === 173) { break 71; } elseif ($t314 === 174) { break 70; } elseif ($t314 === 175) { break 69; } elseif ($t314 === 176) { break 68; } elseif ($t314 === 177) { break 67; } elseif ($t314 === 178) { break 66; } elseif ($t314 === 179) { break 65; } elseif ($t314 === 180) { break 64; } elseif ($t314 === 181) { break 63; } elseif ($t314 === 182) { break 62; } elseif ($t314 === 183) { break 61; } elseif ($t314 === 184) { break 60; } elseif ($t314 === 185) { break 59; } elseif ($t314 === 186) { break 58; } elseif ($t314 === 187) { break 57; } elseif ($t314 === 188) { break 56; } elseif ($t314 === 189) { break 55; } elseif ($t314 === 190) { break 54; } elseif ($t314 === 191) { break 4; } elseif ($t314 === 192) { break 4; } elseif ($t314 === 193) { break 4; } elseif ($t314 === 194) { break 5; } elseif ($t314 === 195) { break 53; } elseif ($t314 === 196) { break 6; } elseif ($t314 === 197) { break 52; } elseif ($t314 === 198) { break 51; } elseif ($t314 === 199) { break 7; } elseif ($t314 === 200) { break 7; } else { break 50; }
} while (false);
$t315 = __loadI64($l5 + 12840);
$t316 = ($t315 < 1);
if ($t316) { break 393; }
break 392;
} while (false);
$t317 = __loadI64($l5 + 12840);
$t318 = ($t317 < 1);
if ($t318) { break 380; }
break 379;
} while (false);
$t319 = __loadI64($l5 + 12840);
$t320 = ($t319 < 1);
if ($t320) { break 243; }
break 242;
} while (false);
do {
do {
do {
do {
$t321 = __loadI64($l5 + 12816);
$l8 = $t321;
$l9 = (__shru64($l8, 56)) & 31;
$t322 = __loadI64($l5 + 12808);
$l7 = $t322;
$l2 = (int)(($l8 < -6917529027641081856));
$t323 = ((($l2) ? $l9 : $l7) !== 4);
if ($t323) { break 1; }
$t324 = __loadI32($l5 + 12800);
$t325 = __loadI32((($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t324));
$t326 = ($t325 === 1701736302);
if ($t326) { break 2; }
} while (false);
__storeI64($l5 + 7504, 0);
__storeI64($l5 + 7496, 9);
__storeI32($l5 + 7492, 0);
__storeI32($l5 + 7488, 302483);
$t327 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 7488) & 0xFFFFFFFF);
$t328 = (($t327 & 1) === 0);
if ($t328) { break 2; }
$t329 = __loadI64($l5 + 12816);
$l8 = $t329;
$l9 = (__shru64($l8, 56)) & 31;
$t330 = __loadI64($l5 + 12808);
$l7 = $t330;
} while (false);
$l2 = (int)(($l8 < -6917529027641081856));
$t331 = ((($l2) ? $l9 : $l7) !== 4);
if ($t331) { break 2; }
$t332 = __loadI32($l5 + 12800);
$t333 = __loadI32((($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t332));
$t334 = ($t333 !== 1701736302);
if ($t334) { break 2; }
__storeI64($l5 + 9700, 0);
__storeI32($l5 + 9696, 309776);
__storeI64($l5 + 9708, 0);
__storeI32($l5 + 9716, 0);
break 214;
} while (false);
do {
$t335 = __loadI64($l5 + 12816);
$t336 = ($t335 < 1);
if ($t336) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t337 = __loadI64($l5 + 12840);
$t338 = ($t337 < 1);
if ($t338) { break 463; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 462;
} while (false);
$t339 = __loadI64($l3 + 16);
$l8 = $t339;
__storeI64($l5 + 9712, $l8);
$t340 = __loadI64($l3 + 8);
__storeI64($l5 + 9704, $t340);
$t341 = __loadI64($l3);
__storeI64($l5 + 9696, $t341);
$t342 = ($l8 > 0);
if ($t342) { break 211; }
$t343 = ($l8 === -5764607523034234880);
if ($t343) { break 211; }
break 212;
} while (false);
$t344 = __loadI64($l5 + 12840);
$t345 = ($t344 < 1);
if ($t345) { break 209; }
break 208;
} while (false);
$t346 = __loadI64($l5 + 12840);
$t347 = ($t346 < 1);
if ($t347) { break 206; }
break 205;
} while (false);
$t348 = __loadI32($l5 + 12800);
$t349 = __loadI64($l5 + 12816);
$l8 = $t349;
$l3 = (int)(($l8 < -6917529027641081856));
$l2 = ($l3) ? (($l5 + 12800) & 0xFFFFFFFF) : $t348;
do {
do {
$t350 = __loadI64($l5 + 12808);
$l7 = ($l3) ? ((__shru64($l8, 56)) & 31) : $t350;
$t351 = ($l7 !== 4);
if ($t351) { break 1; }
$t352 = __loadI32($l2);
$t353 = ($t352 !== 1869903201);
if ($t353) { break 2; }
break 197;
} while (false);
$t354 = ($l7 !== 7);
if ($t354) { break 1; }
$t355 = F20::run($l2, 271447, 7);
$t356 = $t355;
if ($t356) { break 1; }
$l3 = 1;
break 197;
} while (false);
do {
$t357 = __loadI64($l5 + 12840);
$l9 = $t357;
$t358 = __loadI64($l5 + 12832);
$l3 = (int)(($l9 < -6917529027641081856));
$t359 = ((($l3) ? ((__shru64($l9, 56)) & 31) : $t358) !== 9);
if ($t359) { break 1; }
$t360 = __loadI32($l5 + 12824);
$t361 = F20::run(($l3) ? (($l5 + 12824) & 0xFFFFFFFF) : $t360, 266978, 9);
$t362 = $t361;
if ($t362) { break 1; }
do {
$t363 = ($l7 !== 4);
if ($t363) { break 1; }
$t364 = __loadI32($l2);
$t365 = ($t364 === 1885434487);
if ($t365) { break 197; }
break 2;
} while (false);
$t366 = ($l7 !== 6);
if ($t366) { break 1; }
$t367 = F20::run($l2, 266971, 6);
$t368 = ($t367 === 0);
if ($t368) { break 196; }
} while (false);
do {
$t369 = ($l8 < 1);
if ($t369) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
$t370 = __loadI64($l5 + 12840);
$l9 = $t370;
} while (false);
$t371 = ($l9 < 1);
if ($t371) { break 459; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 458;
} while (false);
do {
$t372 = __loadI64($l5 + 12840);
$t373 = ($t372 < 1);
if ($t373) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 9224, 0);
__storeI64($l5 + 9216, 266);
$l2 = 0;
__storeI32($l5 + 9212, 0);
__storeI32($l5 + 9208, 279665);
$t374 = F58::run(($l5 + 9208) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t374;
$t375 = __loadI64($l5 + 12816);
$t376 = ($t375 >= 1);
if ($t376) { break 445; }
break 446;
} while (false);
$t377 = __loadI64($l5 + 12840);
$t378 = ($t377 < 1);
if ($t378) { break 443; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 443;
} while (false);
do {
$t379 = __loadI64($l5 + 12840);
$t380 = ($t379 < 1);
if ($t380) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 9080, 0);
__storeI64($l5 + 9072, 24);
$l2 = 0;
__storeI32($l5 + 9068, 0);
__storeI32($l5 + 9064, 279603);
$t381 = F58::run(($l5 + 9064) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t381;
$t382 = __loadI64($l5 + 12816);
$t383 = ($t382 >= 1);
if ($t383) { break 440; }
break 441;
} while (false);
do {
$t384 = __loadI64($l5 + 12840);
$t385 = ($t384 < 1);
if ($t385) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 12456) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t386 = __loadI64($l5 + 12816);
$t387 = ($t386 >= 1);
if ($t387) { break 437; }
break 438;
} while (false);
do {
$t388 = __loadI64($l5 + 12840);
$t389 = ($t388 < 1);
if ($t389) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 9008, 0);
__storeI64($l5 + 9000, 33);
$l2 = 0;
__storeI32($l5 + 8996, 0);
__storeI32($l5 + 8992, 286088);
$t390 = F58::run(($l5 + 8992) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t390;
$t391 = __loadI64($l5 + 12816);
$t392 = ($t391 >= 1);
if ($t392) { break 434; }
break 435;
} while (false);
do {
$t393 = __loadI64($l5 + 12840);
$t394 = ($t393 < 1);
if ($t394) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8984, 0);
__storeI64($l5 + 8976, 33);
$l2 = 0;
__storeI32($l5 + 8972, 0);
__storeI32($l5 + 8968, 286088);
$t395 = F58::run(($l5 + 8968) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t395;
$t396 = __loadI64($l5 + 12816);
$t397 = ($t396 >= 1);
if ($t397) { break 431; }
break 432;
} while (false);
do {
$t398 = __loadI64($l5 + 12840);
$t399 = ($t398 < 1);
if ($t399) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8960, 0);
__storeI64($l5 + 8952, 33);
$l2 = 0;
__storeI32($l5 + 8948, 0);
__storeI32($l5 + 8944, 282278);
$t400 = F58::run(($l5 + 8944) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t400;
$t401 = __loadI64($l5 + 12816);
$t402 = ($t401 >= 1);
if ($t402) { break 428; }
break 429;
} while (false);
do {
$t403 = __loadI64($l5 + 12840);
$t404 = ($t403 < 1);
if ($t404) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t405 = __loadI64($l5 + 12816);
$l8 = $t405;
$t406 = __loadI64($l5 + 12808);
$l3 = (int)(($l8 < -6917529027641081856));
$t407 = ((($l3) ? ((__shru64($l8, 56)) & 31) : $t406) !== 4);
if ($t407) { break 426; }
$t408 = __loadI32($l5 + 12800);
$t409 = __loadI32((($l3) ? (($l5 + 12800) & 0xFFFFFFFF) : $t408));
$t410 = ($t409 !== 1869903201);
if ($t410) { break 426; }
do {
$t411 = ($l8 < 1);
if ($t411) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 2800, 2294967296);
$l2 = 1;
break 452;
} while (false);
do {
$t412 = __loadI64($l5 + 12840);
$t413 = ($t412 < 1);
if ($t413) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8936, 0);
__storeI64($l5 + 8928, 1);
__storeI32($l5 + 8924, 0);
__storeI32($l5 + 8920, 302843);
$t414 = F76::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 8920) & 0xFFFFFFFF);
$t415 = $t414 & 1;
if ($t415) { break 422; }
F77::run(($l5 + 144) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t416 = __loadI64($l5 + 152);
$l9 = $t416;
$t417 = __loadI64($l5 + 144);
$l8 = $t417;
$t418 = __loadI64($l5 + 12816);
$t419 = ($t418 >= 1);
if ($t419) { break 423; }
break 424;
} while (false);
do {
$t420 = __loadI64($l5 + 12816);
$t421 = ($t420 < 1);
if ($t421) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t422 = __loadI64($l5 + 12840);
$t423 = ($t422 < 1);
if ($t423) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 12424) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t424 = __loadI328U($l5 + 12424);
$t425 = ($t424 !== 1);
if ($t425) { break 440; }
$t426 = __loadI64($l5 + 12448);
__storeI64($l0 + 1240, $t426);
$t427 = __loadI64($l5 + 12440);
__storeI64($l0 + 1232, $t427);
$t428 = __loadI64($l5 + 12432);
__storeI64($l0 + 1224, $t428);
break 450;
} while (false);
do {
$t429 = __loadI64($l5 + 12816);
$t430 = ($t429 < 1);
if ($t430) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t431 = __loadI64($l5 + 12840);
$t432 = ($t431 < 1);
if ($t432) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 12392) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t433 = __loadI328U($l5 + 12392);
$t434 = ($t433 !== 1);
if ($t434) { break 439; }
$t435 = __loadI64($l5 + 12416);
__storeI64($l0 + 1264, $t435);
$t436 = __loadI64($l5 + 12408);
__storeI64($l0 + 1256, $t436);
$t437 = __loadI64($l5 + 12400);
__storeI64($l0 + 1248, $t437);
break 449;
} while (false);
do {
$t438 = __loadI64($l5 + 12816);
$t439 = ($t438 < 1);
if ($t439) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t440 = __loadI64($l5 + 12840);
$t441 = ($t440 < 1);
if ($t441) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 12360) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t442 = __loadI328U($l5 + 12360);
$t443 = ($t442 !== 1);
if ($t443) { break 438; }
$t444 = __loadI64($l5 + 12384);
__storeI64($l0 + 1288, $t444);
$t445 = __loadI64($l5 + 12376);
__storeI64($l0 + 1280, $t445);
$t446 = __loadI64($l5 + 12368);
__storeI64($l0 + 1272, $t446);
break 448;
} while (false);
do {
$t447 = __loadI64($l5 + 12816);
$t448 = ($t447 < 1);
if ($t448) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t449 = __loadI64($l5 + 12840);
$t450 = ($t449 < 1);
if ($t450) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 12328) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t451 = __loadI328U($l5 + 12328);
$t452 = ($t451 !== 1);
if ($t452) { break 437; }
$t453 = __loadI64($l5 + 12352);
__storeI64($l0 + 1312, $t453);
$t454 = __loadI64($l5 + 12344);
__storeI64($l0 + 1304, $t454);
$t455 = __loadI64($l5 + 12336);
__storeI64($l0 + 1296, $t455);
break 447;
} while (false);
do {
$t456 = __loadI64($l5 + 12816);
$t457 = ($t456 < 1);
if ($t457) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t458 = __loadI64($l5 + 12840);
$t459 = ($t458 < 1);
if ($t459) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
F164::run(($l5 + 12296) & 0xFFFFFFFF, $l3, $l4, 0);
$t460 = __loadI328U($l5 + 12296);
$t461 = ($t460 !== 1);
if ($t461) { break 446; }
$t462 = __loadI64($l5 + 12320);
__storeI64($l0 + 1336, $t462);
$t463 = __loadI64($l5 + 12312);
__storeI64($l0 + 1328, $t463);
$t464 = __loadI64($l5 + 12304);
__storeI64($l0 + 1320, $t464);
$l2 = 1;
break 446;
} while (false);
do {
$t465 = __loadI64($l5 + 12840);
$t466 = ($t465 < 1);
if ($t466) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8888, 0);
__storeI64($l5 + 8880, 10);
__storeI32($l5 + 8876, 0);
__storeI32($l5 + 8872, 302629);
$t467 = F165::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 8872) & 0xFFFFFFFF);
$t468 = (($t467 & 1) === 0);
if ($t468) { break 413; }
__storeI64($l5 + 8864, 0);
__storeI64($l5 + 8856, 1);
__storeI32($l5 + 8852, 0);
__storeI32($l5 + 8848, 302356);
$t469 = F76::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 8848) & 0xFFFFFFFF);
$t470 = $t469 & 1;
if ($t470) { break 412; }
$t471 = __loadI64($l5 + 12816);
$t472 = ($t471 >= 1);
if ($t472) { break 414; }
break 415;
} while (false);
do {
$t473 = __loadI64($l5 + 12816);
$t474 = ($t473 < 1);
if ($t474) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t475 = __loadI64($l5 + 12840);
$t476 = ($t475 < 1);
if ($t476) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
F164::run(($l5 + 12152) & 0xFFFFFFFF, $l3, $l4, 0);
$t477 = __loadI328U($l5 + 12152);
$t478 = ($t477 !== 1);
if ($t478) { break 444; }
$t479 = __loadI64($l5 + 12176);
__storeI64($l0 + 1384, $t479);
$t480 = __loadI64($l5 + 12168);
__storeI64($l0 + 1376, $t480);
$t481 = __loadI64($l5 + 12160);
__storeI64($l0 + 1368, $t481);
$l2 = 1;
break 444;
} while (false);
do {
$t482 = __loadI64($l5 + 12816);
$t483 = ($t482 < 1);
if ($t483) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t484 = __loadI64($l5 + 12840);
$t485 = ($t484 < 1);
if ($t485) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
F164::run(($l5 + 12120) & 0xFFFFFFFF, $l3, $l4, 0);
$t486 = __loadI328U($l5 + 12120);
$t487 = ($t486 !== 1);
if ($t487) { break 443; }
$t488 = __loadI64($l5 + 12144);
__storeI64($l0 + 1408, $t488);
$t489 = __loadI64($l5 + 12136);
__storeI64($l0 + 1400, $t489);
$t490 = __loadI64($l5 + 12128);
__storeI64($l0 + 1392, $t490);
$l2 = 1;
break 443;
} while (false);
do {
$t491 = __loadI64($l5 + 12816);
$t492 = ($t491 < 1);
if ($t492) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t493 = __loadI64($l5 + 12840);
$t494 = ($t493 < 1);
if ($t494) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
F164::run(($l5 + 12088) & 0xFFFFFFFF, $l3, $l4, 0);
$t495 = __loadI328U($l5 + 12088);
$t496 = ($t495 !== 1);
if ($t496) { break 442; }
$t497 = __loadI64($l5 + 12112);
__storeI64($l0 + 1432, $t497);
$t498 = __loadI64($l5 + 12104);
__storeI64($l0 + 1424, $t498);
$t499 = __loadI64($l5 + 12096);
__storeI64($l0 + 1416, $t499);
$l2 = 1;
break 442;
} while (false);
do {
$t500 = __loadI64($l5 + 12816);
$t501 = ($t500 < 1);
if ($t501) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t502 = __loadI64($l5 + 12840);
$t503 = ($t502 < 1);
if ($t503) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
F164::run(($l5 + 12056) & 0xFFFFFFFF, $l3, $l4, 0);
$t504 = __loadI328U($l5 + 12056);
$t505 = ($t504 !== 1);
if ($t505) { break 441; }
$t506 = __loadI64($l5 + 12080);
__storeI64($l0 + 1456, $t506);
$t507 = __loadI64($l5 + 12072);
__storeI64($l0 + 1448, $t507);
$t508 = __loadI64($l5 + 12064);
__storeI64($l0 + 1440, $t508);
$l2 = 1;
break 441;
} while (false);
do {
$t509 = __loadI64($l5 + 12816);
$t510 = ($t509 < 1);
if ($t510) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t511 = __loadI64($l5 + 12840);
$t512 = ($t511 < 1);
if ($t512) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1805::run(($l5 + 11952) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t513 = __loadI328U($l5 + 11952);
$t514 = ($t513 !== 1);
if ($t514) { break 430; }
$t515 = __loadI64($l5 + 11976);
__storeI64($l0 + 1480, $t515);
$t516 = __loadI64($l5 + 11968);
__storeI64($l0 + 1472, $t516);
$t517 = __loadI64($l5 + 11960);
__storeI64($l0 + 1464, $t517);
$l3 = ((($l5 + 11952) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t518 = __loadI64($l3);
__storeI64($l0 + 1488, $t518);
$t519 = __loadI64($l3 + 8);
__storeI64($l0 + 1496, $t519);
$t520 = __loadI64($l3 + 16);
__storeI64($l0 + 1504, $t520);
$l3 = ((($l5 + 11952) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$t521 = __loadI64($l3);
__storeI64($l0 + 1512, $t521);
$t522 = __loadI64($l3 + 8);
__storeI64($l0 + 1520, $t522);
$t523 = __loadI64($l3 + 16);
__storeI64($l0 + 1528, $t523);
$l3 = ((($l5 + 11952) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF;
$t524 = __loadI64($l3 + 16);
__storeI64($l0 + 1552, $t524);
$t525 = __loadI64($l3 + 8);
__storeI64($l0 + 1544, $t525);
$t526 = __loadI64($l3);
__storeI64($l0 + 1536, $t526);
break 440;
} while (false);
do {
$t527 = __loadI64($l5 + 12816);
$t528 = ($t527 < 1);
if ($t528) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t529 = __loadI64($l5 + 12840);
$t530 = ($t529 < 1);
if ($t530) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 11920) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t531 = __loadI328U($l5 + 11920);
$t532 = ($t531 !== 1);
if ($t532) { break 429; }
$t533 = __loadI64($l5 + 11944);
__storeI64($l0 + 1480, $t533);
$t534 = __loadI64($l5 + 11936);
__storeI64($l0 + 1472, $t534);
$t535 = __loadI64($l5 + 11928);
__storeI64($l0 + 1464, $t535);
break 439;
} while (false);
do {
$t536 = __loadI64($l5 + 12816);
$t537 = ($t536 < 1);
if ($t537) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t538 = __loadI64($l5 + 12840);
$t539 = ($t538 < 1);
if ($t539) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 11888) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t540 = __loadI328U($l5 + 11888);
$t541 = ($t540 !== 1);
if ($t541) { break 428; }
$t542 = __loadI64($l5 + 11912);
__storeI64($l0 + 1504, $t542);
$t543 = __loadI64($l5 + 11904);
__storeI64($l0 + 1496, $t543);
$t544 = __loadI64($l5 + 11896);
__storeI64($l0 + 1488, $t544);
break 438;
} while (false);
do {
$t545 = __loadI64($l5 + 12816);
$t546 = ($t545 < 1);
if ($t546) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t547 = __loadI64($l5 + 12840);
$t548 = ($t547 < 1);
if ($t548) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 11856) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t549 = __loadI328U($l5 + 11856);
$t550 = ($t549 !== 1);
if ($t550) { break 427; }
$t551 = __loadI64($l5 + 11880);
__storeI64($l0 + 1528, $t551);
$t552 = __loadI64($l5 + 11872);
__storeI64($l0 + 1520, $t552);
$t553 = __loadI64($l5 + 11864);
__storeI64($l0 + 1512, $t553);
break 437;
} while (false);
do {
$t554 = __loadI64($l5 + 12816);
$t555 = ($t554 < 1);
if ($t555) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t556 = __loadI64($l5 + 12840);
$t557 = ($t556 < 1);
if ($t557) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 11824) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t558 = __loadI328U($l5 + 11824);
$t559 = ($t558 !== 1);
if ($t559) { break 426; }
$t560 = __loadI64($l5 + 11848);
__storeI64($l0 + 1552, $t560);
$t561 = __loadI64($l5 + 11840);
__storeI64($l0 + 1544, $t561);
$t562 = __loadI64($l5 + 11832);
__storeI64($l0 + 1536, $t562);
break 436;
} while (false);
do {
$t563 = __loadI64($l5 + 12816);
$t564 = ($t563 < 1);
if ($t564) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t565 = __loadI64($l5 + 12840);
$t566 = ($t565 < 1);
if ($t566) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1805::run(($l5 + 11720) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t567 = __loadI328U($l5 + 11720);
$t568 = ($t567 !== 1);
if ($t568) { break 425; }
$t569 = __loadI64($l5 + 11744);
__storeI64($l0 + 1576, $t569);
$t570 = __loadI64($l5 + 11736);
__storeI64($l0 + 1568, $t570);
$t571 = __loadI64($l5 + 11728);
__storeI64($l0 + 1560, $t571);
$l3 = ((($l5 + 11720) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t572 = __loadI64($l3);
__storeI64($l0 + 1584, $t572);
$t573 = __loadI64($l3 + 8);
__storeI64($l0 + 1592, $t573);
$t574 = __loadI64($l3 + 16);
__storeI64($l0 + 1600, $t574);
$l3 = ((($l5 + 11720) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$t575 = __loadI64($l3);
__storeI64($l0 + 1608, $t575);
$t576 = __loadI64($l3 + 8);
__storeI64($l0 + 1616, $t576);
$t577 = __loadI64($l3 + 16);
__storeI64($l0 + 1624, $t577);
$l3 = ((($l5 + 11720) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF;
$t578 = __loadI64($l3 + 16);
__storeI64($l0 + 1648, $t578);
$t579 = __loadI64($l3 + 8);
__storeI64($l0 + 1640, $t579);
$t580 = __loadI64($l3);
__storeI64($l0 + 1632, $t580);
break 435;
} while (false);
do {
$t581 = __loadI64($l5 + 12816);
$t582 = ($t581 < 1);
if ($t582) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t583 = __loadI64($l5 + 12840);
$t584 = ($t583 < 1);
if ($t584) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 11688) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t585 = __loadI328U($l5 + 11688);
$t586 = ($t585 !== 1);
if ($t586) { break 424; }
$t587 = __loadI64($l5 + 11712);
__storeI64($l0 + 1576, $t587);
$t588 = __loadI64($l5 + 11704);
__storeI64($l0 + 1568, $t588);
$t589 = __loadI64($l5 + 11696);
__storeI64($l0 + 1560, $t589);
break 434;
} while (false);
do {
$t590 = __loadI64($l5 + 12816);
$t591 = ($t590 < 1);
if ($t591) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t592 = __loadI64($l5 + 12840);
$t593 = ($t592 < 1);
if ($t593) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 11656) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t594 = __loadI328U($l5 + 11656);
$t595 = ($t594 !== 1);
if ($t595) { break 423; }
$t596 = __loadI64($l5 + 11680);
__storeI64($l0 + 1600, $t596);
$t597 = __loadI64($l5 + 11672);
__storeI64($l0 + 1592, $t597);
$t598 = __loadI64($l5 + 11664);
__storeI64($l0 + 1584, $t598);
break 433;
} while (false);
do {
$t599 = __loadI64($l5 + 12816);
$t600 = ($t599 < 1);
if ($t600) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t601 = __loadI64($l5 + 12840);
$t602 = ($t601 < 1);
if ($t602) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 11624) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t603 = __loadI328U($l5 + 11624);
$t604 = ($t603 !== 1);
if ($t604) { break 422; }
$t605 = __loadI64($l5 + 11648);
__storeI64($l0 + 1624, $t605);
$t606 = __loadI64($l5 + 11640);
__storeI64($l0 + 1616, $t606);
$t607 = __loadI64($l5 + 11632);
__storeI64($l0 + 1608, $t607);
break 432;
} while (false);
do {
$t608 = __loadI64($l5 + 12816);
$t609 = ($t608 < 1);
if ($t609) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t610 = __loadI64($l5 + 12840);
$t611 = ($t610 < 1);
if ($t611) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 11592) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t612 = __loadI328U($l5 + 11592);
$t613 = ($t612 !== 1);
if ($t613) { break 421; }
$t614 = __loadI64($l5 + 11616);
__storeI64($l0 + 1648, $t614);
$t615 = __loadI64($l5 + 11608);
__storeI64($l0 + 1640, $t615);
$t616 = __loadI64($l5 + 11600);
__storeI64($l0 + 1632, $t616);
break 431;
} while (false);
do {
$t617 = __loadI64($l5 + 12816);
$t618 = ($t617 < 1);
if ($t618) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t619 = __loadI64($l5 + 12840);
$t620 = ($t619 < 1);
if ($t620) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1111::run(($l5 + 11520) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
$t621 = __loadI328U($l5 + 11520);
$t622 = ($t621 !== 1);
if ($t622) { break 420; }
__copy($__bloodpdfEngineM, ($l0 + 504) & 0xFFFFFFFF, ($l5 + 11528) & 0xFFFFFFFF, 64);
break 430;
} while (false);
do {
$t623 = __loadI64($l5 + 12816);
$t624 = ($t623 < 1);
if ($t624) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t625 = __loadI64($l5 + 12840);
$t626 = ($t625 < 1);
if ($t626) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t627 = F1023::run(($l0 + 504) & 0xFFFFFFFF, $l3, $l4, 0);
$l2 = $t627;
break 429;
} while (false);
do {
$t628 = __loadI64($l5 + 12816);
$t629 = ($t628 < 1);
if ($t629) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t630 = __loadI64($l5 + 12840);
$t631 = ($t630 < 1);
if ($t631) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t632 = F1023::run(($l0 + 504) & 0xFFFFFFFF, $l3, $l4, 1);
$l2 = $t632;
break 428;
} while (false);
do {
$t633 = __loadI64($l5 + 12816);
$t634 = ($t633 < 1);
if ($t634) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t635 = __loadI64($l5 + 12840);
$t636 = ($t635 < 1);
if ($t636) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t637 = F1023::run(($l0 + 504) & 0xFFFFFFFF, $l3, $l4, 2);
$l2 = $t637;
break 427;
} while (false);
do {
$t638 = __loadI64($l5 + 12816);
$t639 = ($t638 < 1);
if ($t639) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t640 = __loadI64($l5 + 12840);
$t641 = ($t640 < 1);
if ($t641) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t642 = F1023::run(($l0 + 504) & 0xFFFFFFFF, $l3, $l4, 3);
$l2 = $t642;
break 426;
} while (false);
do {
$t643 = __loadI64($l5 + 12816);
$t644 = ($t643 < 1);
if ($t644) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t645 = __loadI64($l5 + 12840);
$t646 = ($t645 < 1);
if ($t646) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t647 = __loadI32($l0 + 2844);
$t648 = F67::run($l3, $t647);
$l8 = $t648;
$t649 = (($l8 & 255) !== 1);
if ($t649) { break 415; }
__storeI6432($l0 + 2840, __shru64($l8, 8));
$l2 = 1;
break 425;
} while (false);
do {
$t650 = __loadI64($l5 + 12816);
$t651 = ($t650 < 1);
if ($t651) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t652 = __loadI64($l5 + 12840);
$t653 = ($t652 >= 1);
if ($t653) { break 389; }
break 390;
} while (false);
do {
$t654 = __loadI64($l5 + 12816);
$t655 = ($t654 < 1);
if ($t655) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t656 = __loadI64($l5 + 12840);
$t657 = ($t656 >= 1);
if ($t657) { break 388; }
break 389;
} while (false);
do {
$t658 = __loadI64($l5 + 12816);
$t659 = ($t658 < 1);
if ($t659) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t660 = __loadI64($l5 + 12840);
$t661 = ($t660 >= 1);
if ($t661) { break 385; }
break 386;
} while (false);
do {
$t662 = __loadI64($l5 + 12816);
$t663 = ($t662 < 1);
if ($t663) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t664 = __loadI64($l5 + 12840);
$t665 = ($t664 >= 1);
if ($t665) { break 384; }
break 385;
} while (false);
do {
$t666 = __loadI64($l5 + 12816);
$t667 = ($t666 < 1);
if ($t667) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t668 = __loadI64($l5 + 12840);
$t669 = ($t668 >= 1);
if ($t669) { break 383; }
break 384;
} while (false);
do {
$t670 = __loadI64($l5 + 12816);
$t671 = ($t670 < 1);
if ($t671) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t672 = __loadI64($l5 + 12840);
$t673 = ($t672 < 1);
if ($t673) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t674 = __loadI32($l0 + 2844);
F1088::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $t674, $l4, 0);
$l3 = ($l0 + 1656) & 0xFFFFFFFF;
$t675 = __loadI64($l0 + 1672);
$t676 = (((int)(($t675 === 0))) === 0);
if ($t676) { break 380; }
break 381;
} while (false);
do {
$t677 = __loadI64($l5 + 12816);
$t678 = ($t677 < 1);
if ($t678) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t679 = __loadI64($l5 + 12840);
$t680 = ($t679 < 1);
if ($t680) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 1384) & 0xFFFFFFFF, $l3);
$t681 = __loadI64($l5 + 1400);
__storeI64($l5 + 15848, $t681);
$t682 = __loadI64($l5 + 1392);
__storeI64($l5 + 15840, $t682);
$t683 = __loadI64($l5 + 1384);
__storeI64($l5 + 15832, $t683);
F60::run(($l5 + 1360) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF);
$t684 = __loadI64($l5 + 1376);
$l8 = $t684;
__storeI64($l5 + 17240, $l8);
$t685 = __loadI64($l5 + 1368);
$l9 = $t685;
__storeI64($l5 + 17232, $l9);
$t686 = __loadI32($l5 + 1364);
__storeI32($l5 + 17228, $t686);
$t687 = __loadI32($l5 + 1360);
$l2 = $t687;
__storeI32($l5 + 17224, $l2);
$l3 = 0;
do {
$l10 = (int)(($l8 < -6917529027641081856));
$t688 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $l9) !== 4);
if ($t688) { break 1; }
$t689 = __loadI32((($l10) ? (($l5 + 17224) & 0xFFFFFFFF) : $l2));
$l3 = (int)(($t689 === 1701736302));
} while (false);
do {
$t690 = ($l8 < 1);
if ($t690) { break 1; }
F61::run(($l5 + 17224) & 0xFFFFFFFF);
} while (false);
$t691 = __loadI64($l5 + 15848);
$l8 = $t691;
do {
do {
$t692 = $l3;
if ($t692) { break 1; }
$t693 = __loadI64($l5 + 15840);
$l7 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t693;
$t694 = ($l7 !== 0);
if ($t694) { break 2; }
} while (false);
$l17 = 0;
$l1 = 0;
$l18 = 0;
$l9 = 0;
$t695 = ($l8 >= 1);
if ($t695) { break 152; }
break 153;
} while (false);
$l8 = 0;
$l17 = 0;
$l18 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t696 = !__ltu64($l8, $l7);
if ($t696) { break 1; }
$t697 = __loadI32($l5 + 15832);
$t698 = __loadI64($l5 + 15848);
$l2 = (($t698 < -6917529027641081856)) ? (($l5 + 15832) & 0xFFFFFFFF) : $t697;
$l3 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t699 = ($l7 !== $l8);
if ($t699) { break 1; }
$l8 = $l7;
break 4;
} while (false);
$t700 = __loadI648U($l3);
$l9 = $t700;
$t701 = __ltu64(32, $l9);
if ($t701) { break 3; }
$t702 = (((((__shru64(4294981120, $l9)) & 0xFFFFFFFF)) & 1) === 0);
if ($t702) { break 3; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$l9 = $l18;
$t703 = __loadI64($l5 + 15848);
$t704 = ($t703 < 1);
if ($t704) { break 154; }
break 153;
} while (false);
$l13 = (__ltu64($l8, $l7)) ? $l7 : $l8;
$l3 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = (int)(($l13 === $l9));
$t705 = $l10;
if ($t705) { break 2; }
do {
$t706 = __loadI328U($l3);
$l2 = $t706;
$t707 = ($l2 === 40);
if ($t707) { break 1; }
do {
$t708 = ($l2 > 32);
if ($t708) { break 1; }
$t709 = (((__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1;
if ($t709) { break 2; }
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 2;
} while (false);
break;
}
$l13 = $l9;
} while (false);
F78::run(($l5 + 1336) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF, $l8, $l13);
$t710 = __loadI64($l5 + 1352);
$l8 = $t710;
__storeI64($l5 + 16512, $l8);
$t711 = __loadI64($l5 + 1344);
__storeI64($l5 + 16504, $t711);
$t712 = __loadI64($l5 + 1336);
__storeI64($l5 + 16496, $t712);
F60::run(($l5 + 1312) & 0xFFFFFFFF, ($l5 + 16496) & 0xFFFFFFFF);
$t713 = __loadI64($l5 + 1328);
$l14 = $t713;
__storeI64($l5 + 16352, $l14);
$t714 = __loadI64($l5 + 1320);
__storeI64($l5 + 16344, $t714);
$t715 = __loadI64($l5 + 1312);
__storeI64($l5 + 16336, $t715);
do {
$t716 = ($l8 < 1);
if ($t716) { break 1; }
F61::run(($l5 + 16496) & 0xFFFFFFFF);
} while (false);
do {
do {
$t717 = $l10;
if ($t717) { break 1; }
$t718 = __loadI32($l5 + 15832);
$t719 = __loadI64($l5 + 15848);
$l3 = (((($t719 < -6917529027641081856)) ? (($l5 + 15832) & 0xFFFFFFFF) : $t718) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t720 = __loadI328U($l3);
$t721 = ($t720 === 40);
if ($t721) { break 2; }
} while (false);
do {
$t722 = ($l14 < 1);
if ($t722) { break 1; }
F61::run(($l5 + 16336) & 0xFFFFFFFF);
} while (false);
$l9 = $l18;
$t723 = __loadI64($l5 + 15848);
$t724 = ($t723 >= 1);
if ($t724) { break 153; }
break 154;
} while (false);
$l13 = __add64($l13, 1);
$l9 = (__ltu64($l13, $l7)) ? $l7 : $l13;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l8 = $l13;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t725 = ($l9 !== $l8);
if ($t725) { break 1; }
$l11 = $l9;
break 2;
} while (false);
$t726 = __loadI328U($l3);
$t727 = ($t726 !== 41);
if ($t727) { break 2; }
$l11 = $l8;
} while (false);
F78::run(($l5 + 1288) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF, $l13, $l11);
$t728 = __loadI64($l5 + 1304);
__storeI64($l5 + 16776, $t728);
$t729 = __loadI64($l5 + 1296);
__storeI64($l5 + 16768, $t729);
$t730 = __loadI64($l5 + 1288);
__storeI64($l5 + 16760, $t730);
F687::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 16760) & 0xFFFFFFFF, 44);
$l3 = (int)(($l9 !== $l8));
do {
$t731 = __loadI64($l5 + 16776);
$t732 = ($t731 < 1);
if ($t732) { break 1; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
} while (false);
$l8 = $l3;
__storeI64($l5 + 16696, 0);
__storeI64($l5 + 16688, 176);
__storeI32($l5 + 16684, 0);
__storeI32($l5 + 16680, 298358);
$t733 = __loadI64($l5 + 12912);
$l13 = $t733;
$t734 = __loadI64($l5 + 12904);
$l9 = $t734;
$t735 = __loadI32($l5 + 12896);
$l3 = $t735;
$t736 = F58::run(($l5 + 16680) & 0xFFFFFFFF, ($l5 + 16336) & 0xFFFFFFFF);
$l2 = $t736;
do {
$t737 = ($l14 < 1);
if ($t737) { break 1; }
F61::run(($l5 + 16336) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l11, $l8);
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
$t738 = $l2;
if ($t738 === 0) { break 4; } elseif ($t738 === 1) { break 5; } elseif ($t738 === 2) { break 6; } elseif ($t738 === 3) { break 7; } elseif ($t738 === 4) { break 8; } elseif ($t738 === 5) { break 9; } elseif ($t738 === 6) { break 10; } elseif ($t738 === 7) { break 11; } elseif ($t738 === 8) { break 12; } elseif ($t738 === 9) { break 13; } elseif ($t738 === 10) { break 1; } elseif ($t738 === 11) { break 14; } elseif ($t738 === 12) { break 15; } elseif ($t738 === 13) { break 16; } elseif ($t738 === 14) { break 2; } elseif ($t738 === 15) { break 17; } elseif ($t738 === 16) { break 3; } elseif ($t738 === 17) { break 21; } elseif ($t738 === 18) { break 18; } elseif ($t738 === 19) { break 19; } elseif ($t738 === 20) { break 20; } else { break 21; }
} while (false);
$t739 = !__ltu64(5, $l9);
if ($t739) { break 20; }
F77::run(($l5 + 808) & 0xFFFFFFFF, $l3);
$t740 = __loadF64($l5 + 816);
$l19 = $t740;
$t741 = __loadI64($l5 + 808);
$l11 = $t741;
F77::run(($l5 + 792) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t742 = __loadF64($l5 + 800);
$l20 = $t742;
$t743 = __loadI64($l5 + 792);
$l14 = $t743;
F77::run(($l5 + 776) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t744 = __loadF64($l5 + 784);
$l21 = $t744;
$t745 = __loadI64($l5 + 776);
$l22 = $t745;
F77::run(($l5 + 760) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$t746 = __loadF64($l5 + 768);
$l23 = $t746;
$t747 = __loadI64($l5 + 760);
$l24 = $t747;
F77::run(($l5 + 744) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF);
$t748 = __loadI64($l5 + 744);
$l25 = $t748;
$t749 = __loadF64($l5 + 752);
$l26 = $t749;
F77::run(($l5 + 728) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF);
$t750 = __loadI64($l5 + 728);
$l27 = $t750;
$t751 = __loadF64($l5 + 736);
$l28 = $t751;
F69::run($l3, $l9, $l13);
do {
$t752 = __ltu64($l17, $l18);
if ($t752) { break 1; }
$t753 = ($l17 === -1);
if ($t753) { break 24; }
F68::run(($l5 + 712) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t754 = __loadI32($l5 + 712);
$l1 = $t754;
$t755 = __loadI64($l5 + 720);
$l18 = $t755;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 48, (($l27 === 0)) ? (0.0) : ($l28 * (0.75)));
__storeF64($l3 + 40, (($l25 === 0)) ? (0.0) : ($l26 * (0.75)));
__storeF64($l3 + 32, (($l24 === 0)) ? (1.0) : $l23);
__storeF64($l3 + 24, (($l22 === 0)) ? (0.0) : $l21);
__storeF64($l3 + 16, (($l14 === 0)) ? (0.0) : $l20);
__storeF64($l3 + 8, (($l11 === 0)) ? (1.0) : $l19);
__storeI328($l3, 6);
break 79;
} while (false);
$t756 = !__ltu64(2, $l9);
if ($t756) { break 19; }
F77::run(($l5 + 936) & 0xFFFFFFFF, $l3);
$t757 = __loadF64($l5 + 944);
$l19 = $t757;
$t758 = __loadI64($l5 + 936);
$l11 = $t758;
F77::run(($l5 + 920) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t759 = __loadF64($l5 + 928);
$l20 = $t759;
$t760 = __loadI64($l5 + 920);
$l14 = $t760;
F69::run($l3, $l9, $l13);
do {
$t761 = __ltu64($l17, $l18);
if ($t761) { break 1; }
$t762 = ($l17 === -1);
if ($t762) { break 24; }
F68::run(($l5 + 904) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t763 = __loadI32($l5 + 904);
$l1 = $t763;
$t764 = __loadI64($l5 + 912);
$l18 = $t764;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 16, (($l14 === 0)) ? (1.0) : $l20);
__storeF64($l3 + 8, (($l11 === 0)) ? (1.0) : $l19);
__storeI328($l3, 1);
break 78;
} while (false);
$t765 = !__ltu64(15, $l9);
if ($t765) { break 18; }
F77::run(($l5 + 1080) & 0xFFFFFFFF, $l3);
$t766 = __loadF64($l5 + 1088);
$l19 = $t766;
$t767 = __loadI64($l5 + 1080);
$l11 = $t767;
F77::run(($l5 + 1064) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t768 = __loadF64($l5 + 1072);
$l20 = $t768;
$t769 = __loadI64($l5 + 1064);
$l14 = $t769;
F77::run(($l5 + 1048) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF);
$t770 = __loadF64($l5 + 1056);
$l21 = $t770;
$t771 = __loadI64($l5 + 1048);
$l22 = $t771;
F77::run(($l5 + 1032) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF);
$t772 = __loadF64($l5 + 1040);
$l23 = $t772;
$t773 = __loadI64($l5 + 1032);
$l24 = $t773;
F77::run(($l5 + 1016) & 0xFFFFFFFF, ($l3 + 288) & 0xFFFFFFFF);
$t774 = __loadI64($l5 + 1016);
$l25 = $t774;
$t775 = __loadF64($l5 + 1024);
$l26 = $t775;
F77::run(($l5 + 1000) & 0xFFFFFFFF, ($l3 + 312) & 0xFFFFFFFF);
$t776 = __loadI64($l5 + 1000);
$l27 = $t776;
$t777 = __loadF64($l5 + 1008);
$l28 = $t777;
F69::run($l3, $l9, $l13);
do {
$t778 = __ltu64($l17, $l18);
if ($t778) { break 1; }
$t779 = ($l17 === -1);
if ($t779) { break 24; }
F68::run(($l5 + 984) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t780 = __loadI32($l5 + 984);
$l1 = $t780;
$t781 = __loadI64($l5 + 992);
$l18 = $t781;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 48, (($l27 === 0)) ? (0.0) : ($l28 * (0.75)));
__storeF64($l3 + 40, (($l25 === 0)) ? (0.0) : ($l26 * (0.75)));
__storeF64($l3 + 32, (($l24 === 0)) ? (1.0) : $l23);
__storeF64($l3 + 24, (($l22 === 0)) ? (0.0) : $l21);
__storeF64($l3 + 16, (($l14 === 0)) ? (0.0) : $l20);
__storeF64($l3 + 8, (($l11 === 0)) ? (1.0) : $l19);
__storeI328($l3, 6);
break 77;
} while (false);
$t782 = (((int)(($l9 === 0))) === 0);
if ($t782) { break 75; }
break 23;
} while (false);
$t783 = ($l9 === 0);
if ($t783) { break 22; }
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
F69::run($l3, $l9, $l13);
$t784 = __loadI328U($l5 + 12896);
$t785 = ($t784 !== 1);
if ($t785) { continue 77; }
$t786 = __loadF64($l5 + 12912);
$l20 = $t786;
$t787 = __loadF64($l5 + 12904);
$l19 = $t787;
$t788 = __loadI328U($l5 + 12920);
$t789 = ($t788 + 4294967295) & 0xFFFFFFFF;
if ($t789 === 0) { break 73; } elseif ($t789 === 1) { break 72; } elseif ($t789 === 2) { break 71; } else { continue 77; }
} while (false);
$t790 = ($l9 === 0);
if ($t790) { break 21; }
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
F69::run($l3, $l9, $l13);
$t791 = __loadI328U($l5 + 12896);
$t792 = ($t791 !== 1);
if ($t792) { continue 76; }
$t793 = __loadF64($l5 + 12912);
$l20 = $t793;
$t794 = __loadF64($l5 + 12904);
$l19 = $t794;
$t795 = __loadI328U($l5 + 12920);
$t796 = ($t795 + 4294967295) & 0xFFFFFFFF;
if ($t796 === 0) { break 69; } elseif ($t796 === 1) { break 68; } elseif ($t796 === 2) { break 67; } else { continue 76; }
} while (false);
$t797 = ($l9 === 0);
if ($t797) { break 20; }
F77::run(($l5 + 456) & 0xFFFFFFFF, $l3);
$t798 = __loadI64($l5 + 456);
$t799 = ($t798 !== 1);
if ($t799) { break 14; }
$t800 = __loadI64($l5 + 464);
$l11 = $t800;
$l19 = \unpack('e', \pack('q', $l11))[1];
$t801 = ($l9 === 1);
if ($t801) { break 64; }
F77::run(($l5 + 440) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t802 = __loadF64($l5 + 448);
$l20 = $t802;
$t803 = __loadI64($l5 + 440);
$l14 = $t803;
F69::run($l3, $l9, $l13);
$l19 = (($l14 === 0)) ? $l19 : $l20;
break 65;
} while (false);
$t804 = ($l9 === 0);
if ($t804) { break 19; }
F77::run(($l5 + 488) & 0xFFFFFFFF, $l3);
$t805 = __loadI64($l5 + 496);
$l14 = $t805;
$t806 = __loadI64($l5 + 488);
$l11 = $t806;
F69::run($l3, $l9, $l13);
$t807 = ($l11 !== 1);
if ($t807) { continue 74; }
$t808 = !__ltu64($l17, $l18);
if ($t808) { break 60; }
break 61;
} while (false);
$t809 = ($l9 === 0);
if ($t809) { break 18; }
F77::run(($l5 + 520) & 0xFFFFFFFF, $l3);
$t810 = __loadI64($l5 + 528);
$l14 = $t810;
$t811 = __loadI64($l5 + 520);
$l11 = $t811;
F69::run($l3, $l9, $l13);
$t812 = ($l11 !== 1);
if ($t812) { continue 73; }
$t813 = !__ltu64($l17, $l18);
if ($t813) { break 56; }
break 57;
} while (false);
$t814 = ($l9 === 0);
if ($t814) { break 17; }
F81::run(($l5 + 552) & 0xFFFFFFFF, $l3);
$t815 = __loadI64($l5 + 560);
$l14 = $t815;
$t816 = __loadI64($l5 + 552);
$l11 = $t816;
F69::run($l3, $l9, $l13);
$t817 = ($l11 !== 1);
if ($t817) { continue 72; }
$t818 = !__ltu64($l17, $l18);
if ($t818) { break 52; }
break 53;
} while (false);
$t819 = ($l9 === 0);
if ($t819) { break 16; }
F81::run(($l5 + 632) & 0xFFFFFFFF, $l3);
$t820 = __loadI64($l5 + 632);
$t821 = ($t820 !== 1);
if ($t821) { break 10; }
$t822 = __loadI64($l5 + 640);
$l11 = $t822;
$t823 = ($l9 === 1);
if ($t823) { break 50; }
F81::run(($l5 + 616) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t824 = __loadI64($l5 + 624);
$l22 = $t824;
$t825 = __loadI64($l5 + 616);
$l14 = $t825;
F69::run($l3, $l9, $l13);
$t826 = ($l14 !== 1);
if ($t826) { break 49; }
$t827 = !__ltu64($l17, $l18);
if ($t827) { break 46; }
break 47;
} while (false);
$t828 = ($l9 === 0);
if ($t828) { break 15; }
F81::run(($l5 + 664) & 0xFFFFFFFF, $l3);
$t829 = __loadI64($l5 + 672);
$l14 = $t829;
$t830 = __loadI64($l5 + 664);
$l11 = $t830;
F69::run($l3, $l9, $l13);
$t831 = ($l11 !== 1);
if ($t831) { continue 70; }
$t832 = !__ltu64($l17, $l18);
if ($t832) { break 42; }
break 43;
} while (false);
$t833 = ($l9 === 0);
if ($t833) { break 14; }
F81::run(($l5 + 696) & 0xFFFFFFFF, $l3);
$t834 = __loadI64($l5 + 704);
$l14 = $t834;
$t835 = __loadI64($l5 + 696);
$l11 = $t835;
F69::run($l3, $l9, $l13);
$t836 = ($l11 !== 1);
if ($t836) { continue 69; }
$t837 = !__ltu64($l17, $l18);
if ($t837) { break 38; }
break 39;
} while (false);
$t838 = ($l9 === 0);
if ($t838) { break 13; }
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$t839 = __loadI328U($l5 + 12896);
$t840 = ($t839 === 0);
if ($t840) { break 35; }
F69::run($l3, $l9, $l13);
break 36;
} while (false);
$t841 = !__ltu64(2, $l9);
if ($t841) { break 6; }
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$l20 = 0.0;
$l21 = 0.0;
$l19 = 0.0;
$t842 = __loadI328U($l5 + 12896);
$t843 = ($t842 !== 1);
if ($t843) { break 33; }
$t844 = __loadF64($l5 + 12912);
$l23 = $t844;
$t845 = __loadF64($l5 + 12904);
$l19 = $t845;
$l21 = 0.0;
$t846 = __loadI328U($l5 + 12920);
$l2 = $t846;
$t847 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t847 === 0) { break 33; } elseif ($t847 === 1) { break 31; } else { break 32; }
} while (false);
$t848 = ($l9 === 0);
if ($t848) { break 11; }
F77::run(($l5 + 888) & 0xFFFFFFFF, $l3);
$t849 = __loadI64($l5 + 888);
$l11 = $t849;
F69::run($l3, $l9, $l13);
$t850 = ($l11 === 0);
if ($t850) { continue 66; }
$t851 = !__ltu64($l17, $l18);
if ($t851) { break 27; }
break 28;
} while (false);
$t852 = ($l9 === 0);
if ($t852) { break 10; }
F81::run(($l5 + 968) & 0xFFFFFFFF, $l3);
$t853 = __loadI64($l5 + 976);
$l14 = $t853;
$t854 = __loadI64($l5 + 968);
$l11 = $t854;
F69::run($l3, $l9, $l13);
$t855 = ($l11 !== 1);
if ($t855) { continue 65; }
$t856 = !__ltu64($l17, $l18);
if ($t856) { break 23; }
break 24;
} while (false);
$t857 = ($l9 === 0);
if ($t857) { break 9; }
F81::run(($l5 + 1112) & 0xFFFFFFFF, $l3);
$t858 = __loadI64($l5 + 1120);
$l14 = $t858;
$t859 = __loadI64($l5 + 1112);
$l11 = $t859;
F69::run($l3, $l9, $l13);
$t860 = ($l11 !== 1);
if ($t860) { continue 64; }
$t861 = F323::run((\unpack('e', \pack('q', $l14))[1]) * (0.017453292519943295));
$l19 = $t861;
$t862 = !__ltu64($l17, $l18);
if ($t862) { break 19; }
break 20;
} while (false);
$t863 = ($l9 === 0);
if ($t863) { break 8; }
F81::run(($l5 + 1144) & 0xFFFFFFFF, $l3);
$t864 = __loadI64($l5 + 1152);
$l14 = $t864;
$t865 = __loadI64($l5 + 1144);
$l11 = $t865;
F69::run($l3, $l9, $l13);
$t866 = ($l11 !== 1);
if ($t866) { continue 63; }
$t867 = F323::run((\unpack('e', \pack('q', $l14))[1]) * (0.017453292519943295));
$l19 = $t867;
$t868 = !__ltu64($l17, $l18);
if ($t868) { break 15; }
break 16;
} while (false);
$t869 = !__ltu64(3, $l9);
if ($t869) { break 1; }
F77::run(($l5 + 1272) & 0xFFFFFFFF, $l3);
$t870 = __loadF64($l5 + 1280);
$l21 = $t870;
$t871 = __loadI64($l5 + 1272);
$l14 = $t871;
F77::run(($l5 + 1256) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t872 = __loadF64($l5 + 1264);
$l20 = $t872;
$t873 = __loadI64($l5 + 1256);
$l22 = $t873;
F77::run(($l5 + 1240) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t874 = __loadF64($l5 + 1248);
$l23 = $t874;
$t875 = __loadI64($l5 + 1240);
$l24 = $t875;
F81::run(($l5 + 1224) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$t876 = __loadF64($l5 + 1232);
$l19 = $t876;
$t877 = __loadI64($l5 + 1224);
$l11 = $t877;
F69::run($l3, $l9, $l13);
$t878 = ($l11 !== 1);
if ($t878) { continue 62; }
$l26 = (($l22 === 0)) ? (0.0) : $l20;
$l20 = (($l24 === 0)) ? (0.0) : $l23;
do {
$l21 = (($l14 === 0)) ? (0.0) : $l21;
$l3 = (int)(($l21 != (0.0)));
$t879 = $l3;
if ($t879) { break 1; }
$t880 = ($l26 != (0.0));
if ($t880) { break 1; }
$t881 = ($l20 != (0.0));
if ($t881) { break 14; }
} while (false);
do {
$t882 = ($l21 == (0.0));
if ($t882) { break 1; }
$t883 = ($l26 != (0.0));
if ($t883) { break 1; }
$t884 = ($l20 == (0.0));
if ($t884) { break 13; }
} while (false);
do {
$t885 = $l3;
if ($t885) { break 1; }
$t886 = ($l26 == (0.0));
if ($t886) { break 1; }
$t887 = ($l20 == (0.0));
if ($t887) { break 12; }
} while (false);
do {
$t888 = $l3;
if ($t888) { break 1; }
$t889 = ($l26 != (0.0));
if ($t889) { break 1; }
$t890 = ($l20 == (0.0));
if ($t890) { continue 63; }
} while (false);
$t891 = F1169::run($l21, $l26);
$t892 = F1169::run($t891, $l20);
$l23 = $t892;
$l28 = $l19 * (0.017453292519943295);
$t893 = F323::run($l28);
$l19 = $t893;
$t894 = F332::run($l28);
$l29 = $t894;
$t895 = !__ltu64($l17, $l18);
if ($t895) { break 8; }
break 9;
} while (false);
F69::run($l3, $l9, $l13);
continue 61;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
F44::run(9434904, 563);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(9434904, 739);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(9434904, 812);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l3, 0, $l13);
continue 55;
} while (false);
$t896 = ($l17 === -1);
if ($t896) { break 2; }
F68::run(($l5 + 1208) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t897 = __loadI32($l5 + 1208);
$l1 = $t897;
$t898 = __loadI64($l5 + 1216);
$l18 = $t898;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 40, 0);
$l26 = __fdiv($l26, $l23);
$l28 = (1.0) - $l19;
__storeF64($l3 + 32, $l19 + (($l26 * $l26) * $l28));
$l21 = __fdiv($l21, $l23);
$l26 = ($l21 * $l26) * $l28;
$l20 = (__fdiv($l20, $l23)) * $l29;
__storeF64($l3 + 24, $l26 - $l20);
__storeF64($l3 + 16, $l26 + $l20);
__storeF64($l3 + 8, $l19 + (($l21 * $l21) * $l28));
__storeI328($l3, 6);
__storeI64($l3 + 48, 0);
break 51;
} while (false);
F44::run(9434904, 1056);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t899 = F323::run($l19 * (0.017453292519943295));
$l19 = $t899;
do {
do {
$t900 = __ltu64($l17, $l18);
if ($t900) { break 1; }
$t901 = ($l17 === -1);
if ($t901) { break 2; }
F68::run(($l5 + 1192) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t902 = __loadI32($l5 + 1192);
$l1 = $t902;
$t903 = __loadI64($l5 + 1200);
$l18 = $t903;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 16, 4607182418800017408);
__storeF64($l3 + 8, $l19);
__storeI328($l3, 1);
break 50;
} while (false);
F44::run(9434904, 969);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t904 = F323::run($l19 * (0.017453292519943295));
$l19 = $t904;
do {
do {
$t905 = __ltu64($l17, $l18);
if ($t905) { break 1; }
$t906 = ($l17 === -1);
if ($t906) { break 2; }
F68::run(($l5 + 1176) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t907 = __loadI32($l5 + 1176);
$l1 = $t907;
$t908 = __loadI64($l5 + 1184);
$l18 = $t908;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 16, $l19);
__storeI64($l3 + 8, 4607182418800017408);
__storeI328($l3, 1);
break 49;
} while (false);
F44::run(9434904, 945);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t909 = __ltu64($l17, $l18);
if ($t909) { break 1; }
$t910 = ($l17 === -1);
if ($t910) { break 2; }
F68::run(($l5 + 1160) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t911 = __loadI32($l5 + 1160);
$l1 = $t911;
$t912 = __loadI64($l5 + 1168);
$l18 = $t912;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 8, (($l20 < (0.0))) ? (-$l19) : $l19);
__storeI328($l3, 2);
break 48;
} while (false);
F44::run(9434904, 916);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t913 = ($l17 === -1);
if ($t913) { break 2; }
F68::run(($l5 + 1128) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t914 = __loadI32($l5 + 1128);
$l1 = $t914;
$t915 = __loadI64($l5 + 1136);
$l18 = $t915;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 16, 4607182418800017408);
__storeF64($l3 + 8, $l19);
__storeI328($l3, 1);
break 45;
} while (false);
F44::run(9434904, 865);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t916 = ($l17 === -1);
if ($t916) { break 2; }
F68::run(($l5 + 1096) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t917 = __loadI32($l5 + 1096);
$l1 = $t917;
$t918 = __loadI64($l5 + 1104);
$l18 = $t918;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 16, $l19);
__storeI64($l3 + 8, 4607182418800017408);
__storeI328($l3, 1);
break 42;
} while (false);
F44::run(9434904, 841);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t919 = ($l17 === -1);
if ($t919) { break 2; }
F68::run(($l5 + 952) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t920 = __loadI32($l5 + 952);
$l1 = $t920;
$t921 = __loadI64($l5 + 960);
$l18 = $t921;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 8, $l14);
__storeI328($l3, 2);
break 39;
} while (false);
F44::run(9434904, 755);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t922 = ($l17 === -1);
if ($t922) { break 2; }
F68::run(($l5 + 872) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t923 = __loadI32($l5 + 872);
$l1 = $t923;
$t924 = __loadI64($l5 + 880);
$l18 = $t924;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 16, 4607182418800017408);
__storeI64($l3 + 8, 4607182418800017408);
__storeI328($l3, 1);
break 36;
} while (false);
F44::run(9434904, 713);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = $l23;
$l19 = 0.0;
break 2;
} while (false);
$l2 = (int)(($l2 === 3));
$l19 = ($l2) ? $l19 : (0.0);
$l21 = ($l2) ? $l23 : (0.0);
} while (false);
F82::run(($l5 + 12896) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, $l4);
F69::run($l3, $l9, $l13);
do {
do {
$t925 = __loadI328U($l5 + 12896);
$t926 = ($t925 !== 1);
if ($t926) { break 1; }
$t927 = __loadF64($l5 + 12912);
$l26 = $t927;
$t928 = __loadF64($l5 + 12904);
$l23 = $t928;
$l20 = 0.0;
do {
do {
$t929 = __loadI328U($l5 + 12920);
$l3 = $t929;
$t930 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t930 === 0) { break 4; } elseif ($t930 === 1) { break 2; } else { break 1; }
} while (false);
$l3 = (int)(($l3 === 3));
$l23 = ($l3) ? $l23 : (0.0);
$l20 = ($l3) ? $l26 : (0.0);
break 3;
} while (false);
$l20 = $l26;
} while (false);
$l23 = 0.0;
} while (false);
do {
do {
$t931 = __ltu64($l17, $l18);
if ($t931) { break 1; }
$t932 = ($l17 === -1);
if ($t932) { break 2; }
F68::run(($l5 + 856) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t933 = __loadI32($l5 + 856);
$l1 = $t933;
$t934 = __loadI64($l5 + 864);
$l18 = $t934;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 32, $l20);
__storeF64($l3 + 24, $l21);
__storeF64($l3 + 16, $l23);
__storeF64($l3 + 8, $l19);
__storeI328($l3, 0);
break 33;
} while (false);
F44::run(9434904, 695);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F77::run(($l5 + 840) & 0xFFFFFFFF, $l3);
$t935 = __loadI64($l5 + 840);
$l11 = $t935;
F69::run($l3, $l9, $l13);
$t936 = ($l11 === 0);
if ($t936) { continue 33; }
} while (false);
do {
do {
$t937 = __ltu64($l17, $l18);
if ($t937) { break 1; }
$t938 = ($l17 === -1);
if ($t938) { break 2; }
F68::run(($l5 + 824) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t939 = __loadI32($l5 + 824);
$l1 = $t939;
$t940 = __loadI64($l5 + 832);
$l18 = $t940;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 8, 0);
__storeI328($l3, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 24, 0);
__storeI64($l3 + 32, 0);
break 31;
} while (false);
F44::run(9434904, 591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t941 = ($l17 === -1);
if ($t941) { break 2; }
F68::run(($l5 + 680) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t942 = __loadI32($l5 + 680);
$l1 = $t942;
$t943 = __loadI64($l5 + 688);
$l18 = $t943;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 8, $l14);
__storeI328($l3, 5);
break 28;
} while (false);
F44::run(9434904, 506);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t944 = ($l17 === -1);
if ($t944) { break 2; }
F68::run(($l5 + 648) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t945 = __loadI32($l5 + 648);
$l1 = $t945;
$t946 = __loadI64($l5 + 656);
$l18 = $t946;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 8, $l14);
__storeI328($l3, 4);
break 25;
} while (false);
F44::run(9434904, 490);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t947 = ($l17 === -1);
if ($t947) { break 2; }
F68::run(($l5 + 584) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t948 = __loadI32($l5 + 584);
$l1 = $t948;
$t949 = __loadI64($l5 + 592);
$l18 = $t949;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 16, $l22);
__storeI64($l3 + 8, $l11);
__storeI328($l3, 3);
break 22;
} while (false);
F44::run(9434904, 465);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t950 = __ltu64($l17, $l18);
if ($t950) { break 1; }
$t951 = ($l17 === -1);
if ($t951) { break 2; }
F68::run(($l5 + 600) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t952 = __loadI32($l5 + 600);
$l1 = $t952;
$t953 = __loadI64($l5 + 608);
$l18 = $t953;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 8, $l11);
__storeI328($l3, 4);
break 21;
} while (false);
F44::run(9434904, 470);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l3, 1, $l13);
do {
do {
$t954 = __ltu64($l17, $l18);
if ($t954) { break 1; }
$t955 = ($l17 === -1);
if ($t955) { break 2; }
F68::run(($l5 + 568) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t956 = __loadI32($l5 + 568);
$l1 = $t956;
$t957 = __loadI64($l5 + 576);
$l18 = $t957;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 8, $l11);
__storeI328($l3, 4);
break 20;
} while (false);
F44::run(9434904, 474);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t958 = ($l17 === -1);
if ($t958) { break 2; }
F68::run(($l5 + 536) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t959 = __loadI32($l5 + 536);
$l1 = $t959;
$t960 = __loadI64($l5 + 544);
$l18 = $t960;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 8, $l14);
__storeI328($l3, 2);
break 17;
} while (false);
F44::run(9434904, 438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t961 = ($l17 === -1);
if ($t961) { break 2; }
F68::run(($l5 + 504) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t962 = __loadI32($l5 + 504);
$l1 = $t962;
$t963 = __loadI64($l5 + 512);
$l18 = $t963;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 16, $l14);
__storeI64($l3 + 8, 4607182418800017408);
__storeI328($l3, 1);
break 14;
} while (false);
F44::run(9434904, 421);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t964 = ($l17 === -1);
if ($t964) { break 2; }
F68::run(($l5 + 472) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t965 = __loadI32($l5 + 472);
$l1 = $t965;
$t966 = __loadI64($l5 + 480);
$l18 = $t966;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 16, 4607182418800017408);
__storeI64($l3 + 8, $l14);
__storeI328($l3, 1);
break 11;
} while (false);
F44::run(9434904, 404);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l3, 1, $l13);
} while (false);
do {
do {
$t967 = __ltu64($l17, $l18);
if ($t967) { break 1; }
$t968 = ($l17 === -1);
if ($t968) { break 2; }
F68::run(($l5 + 424) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t969 = __loadI32($l5 + 424);
$l1 = $t969;
$t970 = __loadI64($l5 + 432);
$l18 = $t970;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 16, $l19);
__storeI64($l3 + 8, $l11);
__storeI328($l3, 1);
break 9;
} while (false);
F44::run(9434904, 387);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t971 = __ltu64($l17, $l18);
if ($t971) { break 1; }
$t972 = ($l17 === -1);
if ($t972) { break 2; }
F68::run(($l5 + 408) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t973 = __loadI32($l5 + 408);
$l1 = $t973;
$t974 = __loadI64($l5 + 416);
$l18 = $t974;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 32, $l20);
__storeI64($l3 + 24, 0);
__storeF64($l3 + 16, $l19);
__storeI64($l3 + 8, 0);
__storeI328($l3, 0);
break 8;
} while (false);
F44::run(9434904, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t975 = __ltu64($l17, $l18);
if ($t975) { break 1; }
$t976 = ($l17 === -1);
if ($t976) { break 2; }
F68::run(($l5 + 392) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t977 = __loadI32($l5 + 392);
$l1 = $t977;
$t978 = __loadI64($l5 + 400);
$l18 = $t978;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 8, 0);
__storeI328($l3, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 24, 0);
__storeF64($l3 + 32, $l20);
break 7;
} while (false);
F44::run(9434904, 339);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t979 = __ltu64($l17, $l18);
if ($t979) { break 1; }
$t980 = ($l17 === -1);
if ($t980) { break 2; }
F68::run(($l5 + 376) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t981 = __loadI32($l5 + 376);
$l1 = $t981;
$t982 = __loadI64($l5 + 384);
$l18 = $t982;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 24, 0);
__storeF64($l3 + 16, $l19);
__storeI64($l3 + 8, 0);
__storeI328($l3, 0);
__storeI64($l3 + 32, 0);
break 6;
} while (false);
F44::run(9434904, 328);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t983 = __ltu64($l17, $l18);
if ($t983) { break 1; }
$t984 = ($l17 === -1);
if ($t984) { break 2; }
F68::run(($l5 + 360) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t985 = __loadI32($l5 + 360);
$l1 = $t985;
$t986 = __loadI64($l5 + 368);
$l18 = $t986;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 32, 0);
__storeF64($l3 + 24, $l20);
__storeI64($l3 + 16, 0);
__storeF64($l3 + 8, $l19);
__storeI328($l3, 0);
break 5;
} while (false);
F44::run(9434904, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t987 = __ltu64($l17, $l18);
if ($t987) { break 1; }
$t988 = ($l17 === -1);
if ($t988) { break 2; }
F68::run(($l5 + 344) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t989 = __loadI32($l5 + 344);
$l1 = $t989;
$t990 = __loadI64($l5 + 352);
$l18 = $t990;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 8, 0);
__storeI328($l3, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 32, 0);
__storeF64($l3 + 24, $l20);
break 4;
} while (false);
F44::run(9434904, 287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t991 = __ltu64($l17, $l18);
if ($t991) { break 1; }
$t992 = ($l17 === -1);
if ($t992) { break 2; }
F68::run(($l5 + 328) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t993 = __loadI32($l5 + 328);
$l1 = $t993;
$t994 = __loadI64($l5 + 336);
$l18 = $t994;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeF64($l3 + 8, $l19);
__storeI328($l3, 0);
__storeI64($l3 + 24, 0);
__storeI64($l3 + 32, 0);
break 3;
} while (false);
F44::run(9434904, 276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$l19 = 0.0;
do {
do {
$t995 = __loadI328U($l5 + 12896);
$t996 = ($t995 !== 1);
if ($t996) { break 1; }
$t997 = __loadF64($l5 + 12912);
$l21 = $t997;
$t998 = __loadF64($l5 + 12904);
$l20 = $t998;
$l19 = 0.0;
do {
do {
$t999 = __loadI328U($l5 + 12920);
$l2 = $t999;
$t1000 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t1000 === 0) { break 4; } elseif ($t1000 === 1) { break 2; } else { break 1; }
} while (false);
$l2 = (int)(($l2 === 3));
$l20 = ($l2) ? $l20 : (0.0);
$l19 = ($l2) ? $l21 : (0.0);
break 3;
} while (false);
$l19 = $l21;
} while (false);
$l20 = 0.0;
} while (false);
do {
do {
do {
$t1001 = ($l9 === 1);
if ($t1001) { break 1; }
F82::run(($l5 + 12896) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, $l4);
F69::run($l3, $l9, $l13);
$l21 = 0.0;
$t1002 = __loadI328U($l5 + 12896);
$t1003 = ($t1002 !== 1);
if ($t1003) { break 2; }
$t1004 = __loadF64($l5 + 12912);
$l26 = $t1004;
$t1005 = __loadF64($l5 + 12904);
$l23 = $t1005;
$l21 = 0.0;
do {
do {
$t1006 = __loadI328U($l5 + 12920);
$l3 = $t1006;
$t1007 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t1007 === 0) { break 5; } elseif ($t1007 === 1) { break 2; } else { break 1; }
} while (false);
$l3 = (int)(($l3 === 3));
$l23 = ($l3) ? $l23 : (0.0);
$l21 = ($l3) ? $l26 : (0.0);
break 4;
} while (false);
$l21 = $l26;
break 2;
} while (false);
F69::run($l3, 1, $l13);
$l21 = 0.0;
} while (false);
$l23 = 0.0;
} while (false);
do {
$t1008 = __ltu64($l17, $l18);
if ($t1008) { break 1; }
$t1009 = ($l17 === -1);
if ($t1009) { break 3; }
F68::run(($l5 + 312) & 0xFFFFFFFF, $l1, $l17, $l18, 56, 18869809);
$t1010 = __loadI32($l5 + 312);
$l1 = $t1010;
$t1011 = __loadI64($l5 + 320);
$l18 = $t1011;
} while (false);
$l3 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l3 + 32, $l21);
__storeF64($l3 + 24, $l19);
__storeF64($l3 + 16, $l23);
__storeF64($l3 + 8, $l20);
__storeI328($l3, 0);
} while (false);
$l17 = __add64($l17, 1);
continue 2;
} while (false);
break;
}
F44::run(9434904, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1012 = __loadI64($l5 + 12816);
$t1013 = ($t1012 < 1);
if ($t1013) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t1014 = __loadI64($l5 + 12840);
$t1015 = ($t1014 < 1);
if ($t1015) { break 416; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 407;
} while (false);
do {
$t1016 = __loadI64($l5 + 12840);
$t1017 = ($t1016 < 1);
if ($t1017) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1018 = __loadI64($l5 + 12816);
$l8 = $t1018;
__storeI64($l5 + 9736, $l8);
$t1019 = __loadI64($l5 + 12808);
$l9 = $t1019;
__storeI64($l5 + 9728, $l9);
$t1020 = __loadI64($l5 + 12800);
$l7 = $t1020;
__storeI64($l5 + 9720, $l7);
$l3 = 0;
$l2 = (int)(($l8 < -6917529027641081856));
$l9 = __add64((($l2) ? ((__shru64($l8, 56)) & 31) : $l9), -11);
$t1021 = __ltu64(2, $l9);
if ($t1021) { break 155; }
$l10 = ($l7 & 0xFFFFFFFF);
$l2 = ($l2) ? (($l5 + 9720) & 0xFFFFFFFF) : $l10;
$t1022 = ($l9 & 0xFFFFFFFF);
if ($t1022 === 0) { break 154; } elseif ($t1022 === 1) { break 155; } elseif ($t1022 === 2) { break 153; } else { break 154; }
} while (false);
$t1023 = __loadI64($l5 + 12840);
$t1024 = ($t1023 >= 1);
if ($t1024) { break 159; }
break 160;
} while (false);
$t1025 = __loadI64($l5 + 12840);
$t1026 = ($t1025 >= 1);
if ($t1026) { break 160; }
break 161;
} while (false);
do {
$t1027 = __loadI64($l5 + 12840);
$t1028 = ($t1027 < 1);
if ($t1028) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F687::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF, 44);
$t1029 = __loadI64($l5 + 12816);
$t1030 = ($t1029 >= 1);
if ($t1030) { break 163; }
break 164;
} while (false);
do {
$t1031 = __loadI64($l5 + 12816);
$t1032 = ($t1031 < 1);
if ($t1032) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t1033 = __loadI64($l5 + 12840);
$t1034 = ($t1033 >= 1);
if ($t1034) { break 164; }
break 165;
} while (false);
do {
$t1035 = __loadI64($l5 + 12816);
$t1036 = ($t1035 < 1);
if ($t1036) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t1037 = __loadI64($l5 + 12840);
$t1038 = ($t1037 >= 1);
if ($t1038) { break 163; }
break 164;
} while (false);
do {
$t1039 = __loadI64($l5 + 12840);
$t1040 = ($t1039 < 1);
if ($t1040) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
$t1041 = __loadI32($l0 + 2844);
F1088::run(($l5 + 9776) & 0xFFFFFFFF, $l3, $t1041, $l4, 1);
$t1042 = __loadI64($l5 + 12816);
$l8 = $t1042;
$t1043 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t1044 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t1043) === 4);
if ($t1044) { break 164; }
break 165;
} while (false);
do {
$t1045 = __loadI64($l5 + 12840);
$t1046 = ($t1045 < 1);
if ($t1046) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7576, 0);
__storeI64($l5 + 7568, 13);
$l2 = 0;
__storeI32($l5 + 7564, 0);
__storeI32($l5 + 7560, 297940);
$t1047 = F58::run(($l5 + 7560) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1047;
$t1048 = __loadI64($l5 + 12816);
$t1049 = ($t1048 >= 1);
if ($t1049) { break 165; }
break 166;
} while (false);
do {
$t1050 = __loadI64($l5 + 12840);
$t1051 = ($t1050 < 1);
if ($t1051) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1516::run(($l5 + 9800) & 0xFFFFFFFF, $l3);
$t1052 = __loadI64($l5 + 9816);
$l9 = $t1052;
$t1053 = __loadI64($l5 + 9808);
$l8 = $t1053;
$t1054 = __loadI32($l5 + 9800);
$l3 = $t1054;
$t1055 = __loadI328U($l5 + 9824);
$t1056 = $t1055;
if ($t1056) { break 167; }
break 166;
} while (false);
do {
$t1057 = __loadI64($l5 + 12840);
$t1058 = ($t1057 < 1);
if ($t1058) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1059 = __loadI64($l5 + 12816);
$l8 = $t1059;
$t1060 = __loadI64($l5 + 12808);
$l3 = (int)(($l8 < -6917529027641081856));
$t1061 = ((($l3) ? ((__shru64($l8, 56)) & 31) : $t1060) !== 4);
if ($t1061) { break 167; }
$t1062 = __loadI32($l5 + 12800);
$t1063 = __loadI32((($l3) ? (($l5 + 12800) & 0xFFFFFFFF) : $t1062));
$t1064 = ($t1063 !== 1701736302);
if ($t1064) { break 167; }
do {
$t1065 = ($l8 < 1);
if ($t1065) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2933, 0);
$l2 = 1;
break 407;
} while (false);
do {
$t1066 = __loadI64($l5 + 12840);
$t1067 = ($t1066 < 1);
if ($t1067) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7600, 0);
__storeI64($l5 + 7592, 17);
$l2 = 0;
__storeI32($l5 + 7588, 0);
__storeI32($l5 + 7584, 290042);
$t1068 = F58::run(($l5 + 7584) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1068;
$t1069 = __loadI64($l5 + 12816);
$t1070 = ($t1069 >= 1);
if ($t1070) { break 167; }
break 168;
} while (false);
do {
$t1071 = __loadI64($l5 + 12840);
$t1072 = ($t1071 < 1);
if ($t1072) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7624, 0);
__storeI64($l5 + 7616, 22);
$l2 = 0;
__storeI32($l5 + 7612, 0);
__storeI32($l5 + 7608, 282602);
$t1073 = F58::run(($l5 + 7608) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1073;
$t1074 = __loadI64($l5 + 12816);
$t1075 = ($t1074 >= 1);
if ($t1075) { break 168; }
break 169;
} while (false);
do {
$t1076 = __loadI64($l5 + 12840);
$t1077 = ($t1076 < 1);
if ($t1077) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t1078 = __loadI64($l5 + 12816);
$t1079 = ($t1078 >= 1);
if ($t1079) { break 169; }
break 170;
} while (false);
do {
$t1080 = __loadI64($l5 + 12840);
$t1081 = ($t1080 < 1);
if ($t1081) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1082 = __loadI64($l5 + 12816);
$l8 = $t1082;
$t1083 = __loadI64($l5 + 12808);
$l3 = (int)(($l8 < -6917529027641081856));
$t1084 = ((($l3) ? ((__shru64($l8, 56)) & 31) : $t1083) !== 4);
if ($t1084) { break 170; }
$t1085 = __loadI32($l5 + 12800);
$t1086 = __loadI32((($l3) ? (($l5 + 12800) & 0xFFFFFFFF) : $t1085));
$t1087 = ($t1086 !== 1869903201);
if ($t1087) { break 170; }
do {
$t1088 = ($l8 < 1);
if ($t1088) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 2861, 0);
$l2 = 1;
break 403;
} while (false);
do {
$t1089 = __loadI64($l5 + 12840);
$t1090 = ($t1089 < 1);
if ($t1090) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1091 = F1808::run(($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1091 & 255;
$t1092 = __loadI64($l5 + 12816);
$t1093 = ($t1092 >= 1);
if ($t1093) { break 170; }
break 171;
} while (false);
do {
$t1094 = __loadI64($l5 + 12816);
$t1095 = ($t1094 < 1);
if ($t1095) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1096 = __loadI64($l5 + 12840);
$t1097 = ($t1096 < 1);
if ($t1097) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1098 = __loadI32($l0 + 2844);
F79::run(($l5 + 9880) & 0xFFFFFFFF, $l3, $t1098, $l4);
$t1099 = __loadI328U($l5 + 9880);
$t1100 = $t1099;
if ($t1100) { break 171; }
break 400;
} while (false);
do {
$t1101 = __loadI64($l5 + 12816);
$t1102 = ($t1101 < 1);
if ($t1102) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1103 = __loadI64($l5 + 12840);
$t1104 = ($t1103 < 1);
if ($t1104) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 9936) & 0xFFFFFFFF, $l3);
$t1105 = __loadI32($l5 + 9936);
$l16 = $t1105;
$t1106 = __loadI64($l5 + 9944);
$l7 = $t1106;
$t1107 = !__ltu64((__add64($l7, -3)), -2);
if ($t1107) { break 171; }
$t1108 = __loadI64($l5 + 9952);
F69::run($l16, $l7, $t1108);
break 398;
} while (false);
do {
$t1109 = __loadI64($l5 + 12816);
$t1110 = ($t1109 < 1);
if ($t1110) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1111 = __loadI64($l5 + 12840);
$t1112 = ($t1111 < 1);
if ($t1112) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 3864) & 0xFFFFFFFF, $l3);
$t1113 = __loadI64($l5 + 3880);
$l7 = $t1113;
__storeI64($l5 + 12912, $l7);
$t1114 = __loadI64($l5 + 3872);
__storeI64($l5 + 12904, $t1114);
$t1115 = __loadI64($l5 + 3864);
__storeI64($l5 + 12896, $t1115);
F60::run(($l5 + 3840) & 0xFFFFFFFF, ($l5 + 12896) & 0xFFFFFFFF);
$t1116 = __loadI64($l5 + 3856);
$l8 = $t1116;
$t1117 = __loadI64($l5 + 3848);
$l9 = $t1117;
$t1118 = __loadI32($l5 + 3844);
$l2 = $t1118;
$t1119 = __loadI32($l5 + 3840);
$l3 = $t1119;
do {
$t1120 = ($l7 < 1);
if ($t1120) { break 1; }
F61::run(($l5 + 12896) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 15836, $l2);
__storeI32($l5 + 15832, $l3);
__storeI64($l5 + 15848, $l8);
__storeI64($l5 + 15840, $l9);
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t1121 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $l9) !== 4);
if ($t1121) { break 1; }
$t1122 = __loadI32((($l2) ? (($l5 + 15832) & 0xFFFFFFFF) : $l3));
$t1123 = ($t1122 !== 1701736302);
if ($t1123) { break 1; }
$l3 = 0;
do {
$t1124 = ($l8 >= 1);
if ($t1124) { break 1; }
break 3;
} while (false);
F61::run(($l5 + 15832) & 0xFFFFFFFF);
break 2;
} while (false);
F64::run(($l5 + 16336) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF);
do {
$t1125 = ($l8 < 1);
if ($t1125) { break 1; }
F61::run(($l5 + 15832) & 0xFFFFFFFF);
} while (false);
$t1126 = __loadI32($l5 + 16336);
$l3 = $t1126;
$t1127 = __loadI64($l5 + 16344);
$l8 = $t1127;
$t1128 = __ltu64((__add64($l8, -4)), -3);
if ($t1128) { break 2; }
F1776::run(($l5 + 3824) & 0xFFFFFFFF, $l3);
$t1129 = __loadI64($l5 + 3824);
$t1130 = ($t1129 !== 1);
if ($t1130) { break 2; }
$t1131 = __loadI64($l5 + 3832);
$l7 = $t1131;
$l9 = $l7;
do {
$t1132 = !__ltu64(1, $l8);
if ($t1132) { break 1; }
F1776::run(($l5 + 3808) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t1133 = __loadI64($l5 + 3808);
$t1134 = ($t1133 !== 1);
if ($t1134) { break 3; }
$t1135 = __loadI64($l5 + 3816);
$l9 = $t1135;
$t1136 = ($l8 !== 3);
if ($t1136) { break 1; }
F1776::run(($l5 + 3792) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t1137 = __loadI64($l5 + 3792);
$l8 = $t1137;
$t1138 = __loadI64($l5 + 16352);
F69::run($l3, 3, $t1138);
$l3 = 1;
$t1139 = ($l8 !== 1);
if ($t1139) { break 400; }
break 2;
} while (false);
$t1140 = __loadI64($l5 + 16352);
F69::run($l3, $l8, $t1140);
$l3 = 1;
} while (false);
__storeI64($l0 + 720, $l9);
__storeI64($l0 + 712, $l7);
$l2 = 1;
__storeI328($l0 + 704, 1);
__storeI328($l0 + 696, $l3);
break 400;
} while (false);
$t1141 = __loadI64($l5 + 16352);
F69::run($l3, $l8, $t1141);
break 397;
} while (false);
do {
$t1142 = __loadI64($l5 + 12816);
$t1143 = ($t1142 < 1);
if ($t1143) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1144 = __loadI64($l5 + 12840);
$t1145 = ($t1144 < 1);
if ($t1145) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l5 + 12896) & 0xFFFFFFFF, 0, 48);
F59::run(($l5 + 3768) & 0xFFFFFFFF, $l3);
$t1146 = __loadI64($l5 + 3784);
$l7 = $t1146;
__storeI64($l5 + 15848, $l7);
$t1147 = __loadI64($l5 + 3776);
__storeI64($l5 + 15840, $t1147);
$t1148 = __loadI64($l5 + 3768);
__storeI64($l5 + 15832, $t1148);
F60::run(($l5 + 3744) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF);
$t1149 = __loadI64($l5 + 3760);
$l8 = $t1149;
$t1150 = __loadI64($l5 + 3752);
$l9 = $t1150;
$t1151 = __loadI32($l5 + 3748);
$l2 = $t1151;
$t1152 = __loadI32($l5 + 3744);
$l3 = $t1152;
do {
$t1153 = ($l7 < 1);
if ($t1153) { break 1; }
F61::run(($l5 + 15832) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 16340, $l2);
__storeI32($l5 + 16336, $l3);
__storeI64($l5 + 16352, $l8);
__storeI64($l5 + 16344, $l9);
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t1154 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $l9) !== 4);
if ($t1154) { break 1; }
$t1155 = __loadI32((($l2) ? (($l5 + 16336) & 0xFFFFFFFF) : $l3));
$t1156 = ($t1155 !== 1701736302);
if ($t1156) { break 1; }
$l3 = 0;
do {
$t1157 = ($l8 >= 1);
if ($t1157) { break 1; }
break 3;
} while (false);
F61::run(($l5 + 16336) & 0xFFFFFFFF);
break 2;
} while (false);
F64::run(($l5 + 16760) & 0xFFFFFFFF, ($l5 + 16336) & 0xFFFFFFFF);
do {
$t1158 = __loadI64($l5 + 16352);
$t1159 = ($t1158 < 1);
if ($t1159) { break 1; }
F61::run(($l5 + 16336) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t1160 = __loadI64($l5 + 16768);
$l9 = $t1160;
$l8 = __add64($l9, -1);
$t1161 = __ltu64(3, $l8);
if ($t1161) { break 1; }
do {
do {
$t1162 = ($l8 & 0xFFFFFFFF);
if ($t1162 === 0) { break 1; } elseif ($t1162 === 1) { break 2; } elseif ($t1162 === 2) { break 3; } elseif ($t1162 === 3) { break 4; } else { break 1; }
} while (false);
$t1163 = __loadI32($l5 + 16760);
$l3 = $t1163;
F81::run(($l5 + 3648) & 0xFFFFFFFF, $l3);
$t1164 = __loadI64($l5 + 3656);
$l8 = $t1164;
$t1165 = __loadI64($l5 + 3648);
$l9 = $t1165;
$t1166 = __loadI64($l5 + 16776);
F69::run($l3, 1, $t1166);
$t1167 = ($l9 !== 1);
if ($t1167) { break 403; }
$l3 = 1;
$l2 = 2;
break 7;
} while (false);
$l2 = ($l5 + 12920) & 0xFFFFFFFF;
__storeI64($l5 + 16696, 0);
__storeI64($l5 + 16688, 7);
__storeI32($l5 + 16684, 0);
__storeI32($l5 + 16680, 278861);
do {
do {
do {
$t1168 = __loadI32($l5 + 16760);
$l3 = $t1168;
$t1169 = F1018::run(($l5 + 16680) & 0xFFFFFFFF, $l3);
$t1170 = $t1169 & 1;
if ($t1170) { break 1; }
__storeI64($l5 + 17240, 0);
__storeI64($l5 + 17232, 7);
__storeI32($l5 + 17228, 0);
__storeI32($l5 + 17224, 278861);
$l10 = ($l3 + 24) & 0xFFFFFFFF;
$t1171 = F1018::run(($l5 + 17224) & 0xFFFFFFFF, $l10);
$t1172 = (($t1171 & 1) === 0);
if ($t1172) { break 6; }
$t1173 = __loadI64($l10 + 16);
$l8 = $t1173;
__storeI64($l5 + 12912, $l8);
$t1174 = __loadI64($l10 + 8);
__storeI64($l5 + 12904, $t1174);
$t1175 = __loadI64($l10);
__storeI64($l5 + 12896, $t1175);
do {
do {
$t1176 = ($l8 > 0);
if ($t1176) { break 1; }
$t1177 = ($l8 !== -5764607523034234880);
if ($t1177) { break 2; }
} while (false);
F179::run(($l5 + 12896) & 0xFFFFFFFF);
} while (false);
$t1178 = __loadI64($l3 + 16);
__storeI64($l2 + 16, $t1178);
$t1179 = __loadI64($l3 + 8);
__storeI64($l2 + 8, $t1179);
$t1180 = __loadI64($l3);
__storeI64($l2, $t1180);
$t1181 = __loadI64($l5 + 12936);
$l8 = $t1181;
$t1182 = ($l8 > 0);
if ($t1182) { break 2; }
$t1183 = ($l8 === -5764607523034234880);
if ($t1183) { break 2; }
break 3;
} while (false);
$t1184 = __loadI64($l3 + 16);
$l8 = $t1184;
__storeI64($l5 + 12912, $l8);
$t1185 = __loadI64($l3 + 8);
__storeI64($l5 + 12904, $t1185);
$t1186 = __loadI64($l3);
__storeI64($l5 + 12896, $t1186);
do {
do {
$t1187 = ($l8 > 0);
if ($t1187) { break 1; }
$t1188 = ($l8 !== -5764607523034234880);
if ($t1188) { break 2; }
} while (false);
F179::run(($l5 + 12896) & 0xFFFFFFFF);
} while (false);
$t1189 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
__storeI64($l2 + 16, $t1189);
$t1190 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l2 + 8, $t1190);
$t1191 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l2, $t1191);
$t1192 = __loadI64($l5 + 12936);
$l8 = $t1192;
$t1193 = ($l8 > 0);
if ($t1193) { break 1; }
$t1194 = ($l8 !== -5764607523034234880);
if ($t1194) { break 2; }
} while (false);
F179::run($l2);
} while (false);
$t1195 = __loadI64($l5 + 16776);
F69::run($l3, 2, $t1195);
$t1196 = __loadI32($l5 + 12896);
__storeI32($l5 + 16272, $t1196);
$t1197 = __loadI64($l2);
__storeI64($l5 + 16496, $t1197);
$t1198 = __loadI64($l2 + 8);
__storeI64($l5 + 16504, $t1198);
$t1199 = __loadI64($l2 + 16);
__storeI64($l5 + 16512, $t1199);
$t1200 = __loadI64($l5 + 12904);
$l13 = $t1200;
$t1201 = __loadI64($l5 + 12912);
$l9 = $t1201;
F81::run(($l5 + 3664) & 0xFFFFFFFF, ($l5 + 16496) & 0xFFFFFFFF);
$t1202 = __loadI64($l5 + 3672);
$l8 = $t1202;
$t1203 = __loadI64($l5 + 3664);
$l7 = $t1203;
do {
$t1204 = __loadI64($l5 + 16512);
$t1205 = ($t1204 < 1);
if ($t1205) { break 1; }
F61::run(($l5 + 16496) & 0xFFFFFFFF);
} while (false);
do {
$t1206 = ($l7 !== 1);
if ($t1206) { break 1; }
do {
$l3 = (int)(($l9 < -6917529027641081856));
$l7 = ($l3) ? ((__shru64($l9, 56)) & 31) : $l13;
$t1207 = ($l7 !== 1);
if ($t1207) { break 1; }
$t1208 = __loadI32($l5 + 16272);
$t1209 = __loadI328U((($l3) ? (($l5 + 16272) & 0xFFFFFFFF) : $t1208));
$t1210 = ($t1209 !== 122);
if ($t1210) { break 1; }
$l3 = 1;
$l2 = 2;
$t1211 = ($l9 < 1);
if ($t1211) { break 7; }
F61::run(($l5 + 12896) & 0xFFFFFFFF);
break 8;
} while (false);
$l3 = 0;
$t1212 = F323::run((\unpack('e', \pack('q', $l8))[1]) * (0.017453292519943295));
$l20 = $t1212;
do {
$t1213 = ($l7 !== 1);
if ($t1213) { break 1; }
$t1214 = __loadI32($l5 + 16272);
$t1215 = __loadI328U(((($l9 < -6917529027641081856)) ? (($l5 + 16272) & 0xFFFFFFFF) : $t1214));
$l3 = (int)(($t1215 === 120));
} while (false);
do {
$t1216 = ($l9 < 1);
if ($t1216) { break 1; }
F61::run(($l5 + 12896) & 0xFFFFFFFF);
} while (false);
$l19 = ($l3) ? $l20 : (1.0);
$l8 = ($l3) ? 4607182418800017408 : (\unpack('q', \pack('e', $l20))[1]);
$l2 = 1;
$l3 = 1;
break 7;
} while (false);
$t1217 = ($l9 < 1);
if ($t1217) { break 402; }
F61::run(($l5 + 12896) & 0xFFFFFFFF);
break 402;
} while (false);
$t1218 = __loadI32($l5 + 16760);
$t1219 = __loadI64($l5 + 16776);
F69::run($t1218, $l9, $t1219);
break 401;
} while (false);
$t1220 = __loadI32($l5 + 16760);
$l3 = $t1220;
F77::run(($l5 + 3728) & 0xFFFFFFFF, $l3);
$t1221 = __loadI64($l5 + 3728);
$t1222 = ($t1221 === 1);
if ($t1222) { break 2; }
$t1223 = __loadI64($l5 + 16776);
F69::run($l3, 4, $t1223);
break 400;
} while (false);
$t1224 = __loadI64($l5 + 16776);
F69::run($l3, 2, $t1224);
break 399;
} while (false);
$t1225 = __loadI64($l5 + 3736);
$l9 = $t1225;
F77::run(($l5 + 3712) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
do {
$t1226 = __loadI64($l5 + 3712);
$t1227 = ($t1226 === 1);
if ($t1227) { break 1; }
$t1228 = __loadI64($l5 + 16776);
F69::run($l3, 4, $t1228);
break 399;
} while (false);
$t1229 = __loadI64($l5 + 3720);
$l7 = $t1229;
F77::run(($l5 + 3696) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
do {
do {
$t1230 = __loadI64($l5 + 3696);
$t1231 = ($t1230 !== 1);
if ($t1231) { break 1; }
$t1232 = __loadF64($l5 + 3704);
$l19 = $t1232;
F81::run(($l5 + 3680) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$t1233 = __loadF64($l5 + 3688);
$l20 = $t1233;
$t1234 = __loadI64($l5 + 3680);
$l8 = $t1234;
$t1235 = __loadI64($l5 + 16776);
F69::run($l3, 4, $t1235);
$t1236 = ($l8 === 1);
if ($t1236) { break 2; }
break 400;
} while (false);
$t1237 = __loadI64($l5 + 16776);
F69::run($l3, 4, $t1237);
break 399;
} while (false);
$l8 = 0;
$l3 = 1;
$l2 = 2;
$t1238 = (($l9 & 9223372036854775807) !== 0);
if ($t1238) { break 1; }
$t1239 = (($l7 & 9223372036854775807) !== 0);
if ($t1239) { break 1; }
$t1240 = ($l19 == (0.0));
if ($t1240) { break 1; }
$l8 = \unpack('q', \pack('e', ((($l19 < (0.0))) ? (-$l20) : $l20)))[1];
break 2;
} while (false);
} while (false);
__storeF64($l0 + 656, $l19);
__storeI64($l0 + 648, $l8);
__storeI328($l0 + 640, $l2);
__storeI328($l0 + 632, $l3);
$l2 = 1;
break 398;
} while (false);
do {
$t1241 = __loadI64($l5 + 12816);
$t1242 = ($t1241 < 1);
if ($t1242) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1243 = __loadI64($l5 + 12840);
$t1244 = ($t1243 < 1);
if ($t1244) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 3624) & 0xFFFFFFFF, $l3);
$t1245 = __loadI64($l5 + 3640);
$l9 = $t1245;
__storeI64($l5 + 15848, $l9);
$t1246 = __loadI64($l5 + 3632);
__storeI64($l5 + 15840, $t1246);
$t1247 = __loadI64($l5 + 3624);
__storeI64($l5 + 15832, $t1247);
F60::run(($l5 + 3600) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF);
$t1248 = __loadI64($l5 + 3616);
$l8 = $t1248;
__storeI64($l5 + 16352, $l8);
$t1249 = __loadI64($l5 + 3608);
$l7 = $t1249;
__storeI64($l5 + 16344, $l7);
$t1250 = __loadI32($l5 + 3604);
__storeI32($l5 + 16340, $t1250);
$t1251 = __loadI32($l5 + 3600);
$l2 = $t1251;
__storeI32($l5 + 16336, $l2);
$l3 = 0;
do {
$l10 = (int)(($l8 < -6917529027641081856));
$t1252 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $l7) !== 4);
if ($t1252) { break 1; }
$t1253 = __loadI32((($l10) ? (($l5 + 16336) & 0xFFFFFFFF) : $l2));
$l3 = (int)(($t1253 === 1701736302));
} while (false);
do {
$t1254 = ($l8 < 1);
if ($t1254) { break 1; }
F61::run(($l5 + 16336) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t1255 = ($l3 === 0);
if ($t1255) { break 1; }
$l2 = 0;
do {
$t1256 = ($l9 >= 1);
if ($t1256) { break 1; }
break 3;
} while (false);
F61::run(($l5 + 15832) & 0xFFFFFFFF);
break 2;
} while (false);
F64::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF);
do {
$t1257 = ($l9 < 1);
if ($t1257) { break 1; }
F61::run(($l5 + 15832) & 0xFFFFFFFF);
} while (false);
$t1258 = __loadI64($l5 + 12912);
$l9 = $t1258;
$t1259 = __loadI32($l5 + 12896);
$l3 = $t1259;
$t1260 = __loadI64($l5 + 12904);
$l8 = $t1260;
$t1261 = __ltu64((__add64($l8, -4)), -3);
if ($t1261) { break 2; }
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$t1262 = __loadI328U($l5 + 12896);
$t1263 = ($t1262 !== 1);
if ($t1263) { break 2; }
$t1264 = __loadI328U($l5 + 12920);
$l2 = $t1264;
$t1265 = (((($l2 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t1265) { break 2; }
$l20 = 0.0;
$t1266 = __loadF64($l5 + 12912);
$l2 = $l2 & 255;
$l21 = (($l2 === 1)) ? (0.0) : $t1266;
$t1267 = __loadF64($l5 + 12904);
$l23 = (($l2 === 2)) ? (0.0) : $t1267;
$l19 = 0.0;
do {
$t1268 = __ltu64($l8, 2);
if ($t1268) { break 1; }
F82::run(($l5 + 12896) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, $l4);
$t1269 = __loadI328U($l5 + 12896);
$t1270 = ($t1269 !== 1);
if ($t1270) { break 3; }
$t1271 = __loadI328U($l5 + 12920);
$l10 = $t1271;
$t1272 = (((($l10 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t1272) { break 3; }
$l2 = 1;
$t1273 = __loadF64($l5 + 12912);
$l10 = $l10 & 255;
$l19 = (($l10 === 1)) ? (0.0) : $t1273;
$t1274 = __loadF64($l5 + 12904);
$l20 = (($l10 === 2)) ? (0.0) : $t1274;
$t1275 = ($l8 !== 3);
if ($t1275) { break 1; }
F82::run(($l5 + 12896) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, $l4);
F69::run($l3, 3, $l9);
$t1276 = __loadI328U($l5 + 12896);
$t1277 = ($t1276 !== 1);
if ($t1277) { break 398; }
$t1278 = __loadI328U($l5 + 12920);
$t1279 = (($t1278 & 255) !== 1);
if ($t1279) { break 398; }
break 2;
} while (false);
F69::run($l3, $l8, $l9);
$l2 = 1;
} while (false);
__storeF64($l0 + 608, $l19);
__storeF64($l0 + 600, $l21);
__storeF64($l0 + 592, $l20);
__storeF64($l0 + 584, $l23);
__storeI328($l0 + 576, 0);
__storeI328($l0 + 568, $l2);
$l2 = 1;
break 398;
} while (false);
F69::run($l3, $l8, $l9);
break 395;
} while (false);
do {
$t1280 = __loadI64($l5 + 12816);
$t1281 = ($t1280 < 1);
if ($t1281) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1282 = __loadI64($l5 + 12840);
$t1283 = ($t1282 < 1);
if ($t1283) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F702::run(($l5 + 3584) & 0xFFFFFFFF, $l3);
$t1284 = __loadI64($l5 + 3584);
$t1285 = ($t1284 !== 1);
if ($t1285) { break 386; }
$t1286 = __loadI64($l5 + 3592);
__storeI64($l0 + 2784, $t1286);
$l2 = 1;
break 396;
} while (false);
do {
$t1287 = __loadI64($l5 + 12840);
$t1288 = ($t1287 < 1);
if ($t1288) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t1289 = __loadI64($l5 + 12816);
$l8 = $t1289;
$t1290 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t1291 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t1290) === 4);
if ($t1291) { break 167; }
break 168;
} while (false);
do {
$t1292 = __loadI64($l5 + 12840);
$t1293 = ($t1292 < 1);
if ($t1293) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t1294 = __loadI64($l5 + 12816);
$l8 = $t1294;
$t1295 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t1296 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t1295) === 4);
if ($t1296) { break 168; }
break 169;
} while (false);
do {
$t1297 = __loadI64($l5 + 12840);
$t1298 = ($t1297 < 1);
if ($t1298) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7720, 0);
__storeI64($l5 + 7712, 44);
$l2 = 0;
__storeI32($l5 + 7708, 0);
__storeI32($l5 + 7704, 282831);
$t1299 = F58::run(($l5 + 7704) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1299;
$t1300 = __loadI64($l5 + 12816);
$t1301 = ($t1300 >= 1);
if ($t1301) { break 169; }
break 170;
} while (false);
$t1302 = __loadI64($l5 + 12840);
$t1303 = ($t1302 >= 1);
if ($t1303) { break 170; }
break 171;
} while (false);
do {
$t1304 = __loadI64($l5 + 12840);
$t1305 = ($t1304 < 1);
if ($t1305) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 9984) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t1306 = __loadI64($l5 + 12816);
$t1307 = ($t1306 >= 1);
if ($t1307) { break 171; }
break 172;
} while (false);
do {
$t1308 = __loadI64($l5 + 12816);
$t1309 = ($t1308 < 1);
if ($t1309) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1310 = __loadI64($l5 + 12840);
$t1311 = ($t1310 < 1);
if ($t1311) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F687::run(($l5 + 10104) & 0xFFFFFFFF, $l3, 47);
$t1312 = __loadI32($l5 + 10104);
$l3 = $t1312;
$t1313 = __loadI64($l5 + 10112);
$l8 = $t1313;
$t1314 = !__ltu64((__add64($l8, -3)), -2);
if ($t1314) { break 172; }
$t1315 = __loadI64($l5 + 10120);
F69::run($l3, $l8, $t1315);
break 388;
} while (false);
do {
$t1316 = __loadI64($l5 + 12840);
$t1317 = ($t1316 < 1);
if ($t1317) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t1318 = __loadI64($l5 + 12816);
$l8 = $t1318;
$t1319 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t1320 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t1319) === 4);
if ($t1320) { break 172; }
break 173;
} while (false);
do {
$t1321 = __loadI64($l5 + 12840);
$t1322 = ($t1321 < 1);
if ($t1322) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7816, 0);
__storeI64($l5 + 7808, 25);
$l2 = 0;
__storeI32($l5 + 7804, 0);
__storeI32($l5 + 7800, 290431);
$t1323 = F58::run(($l5 + 7800) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1323;
$t1324 = __loadI64($l5 + 12816);
$t1325 = ($t1324 >= 1);
if ($t1325) { break 173; }
break 174;
} while (false);
do {
$t1326 = __loadI64($l5 + 12840);
$t1327 = ($t1326 < 1);
if ($t1327) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t1328 = __loadI64($l5 + 12816);
$l8 = $t1328;
$t1329 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t1330 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t1329) === 4);
if ($t1330) { break 174; }
break 175;
} while (false);
do {
$t1331 = __loadI64($l5 + 12816);
$t1332 = ($t1331 < 1);
if ($t1332) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1333 = __loadI64($l5 + 12840);
$t1334 = ($t1333 < 1);
if ($t1334) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1713::run(($l5 + 12896) & 0xFFFFFFFF, $l3, 0);
$t1335 = __loadI32($l0 + 2304);
$t1336 = __loadI64($l0 + 2312);
$t1337 = __loadI64($l0 + 2320);
F1514::run($t1335, $t1336, $t1337);
$t1338 = __loadI64($l5 + 12912);
__storeI64($l0 + 2320, $t1338);
$t1339 = __loadI64($l5 + 12904);
__storeI64($l0 + 2312, $t1339);
$t1340 = __loadI64($l5 + 12896);
__storeI64($l0 + 2304, $t1340);
$l2 = 1;
break 386;
} while (false);
do {
$t1341 = __loadI64($l5 + 12840);
$t1342 = ($t1341 < 1);
if ($t1342) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7840, 0);
__storeI64($l5 + 7832, 14);
$l2 = 0;
__storeI32($l5 + 7828, 0);
__storeI32($l5 + 7824, 286141);
$t1343 = F58::run(($l5 + 7824) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1343;
$t1344 = __loadI64($l5 + 12816);
$t1345 = ($t1344 >= 1);
if ($t1345) { break 176; }
break 177;
} while (false);
do {
$t1346 = __loadI64($l5 + 12840);
$t1347 = ($t1346 < 1);
if ($t1347) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7864, 0);
__storeI64($l5 + 7856, 10);
$l2 = 0;
__storeI32($l5 + 7852, 0);
__storeI32($l5 + 7848, 288700);
$t1348 = F58::run(($l5 + 7848) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1348;
$t1349 = __loadI64($l5 + 12816);
$t1350 = ($t1349 >= 1);
if ($t1350) { break 177; }
break 178;
} while (false);
do {
$t1351 = __loadI64($l5 + 12840);
$t1352 = ($t1351 < 1);
if ($t1352) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7888, 0);
__storeI64($l5 + 7880, 14);
$l2 = 0;
__storeI32($l5 + 7876, 0);
__storeI32($l5 + 7872, 290861);
$t1353 = F58::run(($l5 + 7872) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1353;
$t1354 = __loadI64($l5 + 12816);
$t1355 = ($t1354 >= 1);
if ($t1355) { break 178; }
break 179;
} while (false);
do {
$t1356 = __loadI64($l5 + 12840);
$t1357 = ($t1356 < 1);
if ($t1357) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F687::run(($l5 + 10184) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF, 44);
$t1358 = __loadI64($l5 + 12816);
$t1359 = ($t1358 >= 1);
if ($t1359) { break 179; }
break 180;
} while (false);
do {
$t1360 = __loadI64($l5 + 12840);
$t1361 = ($t1360 < 1);
if ($t1361) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7936, 0);
__storeI64($l5 + 7928, 11);
$l2 = 0;
__storeI32($l5 + 7924, 0);
__storeI32($l5 + 7920, 297733);
$t1362 = F58::run(($l5 + 7920) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1362;
$t1363 = __loadI64($l5 + 12816);
$t1364 = ($t1363 >= 1);
if ($t1364) { break 180; }
break 181;
} while (false);
do {
$t1365 = __loadI64($l5 + 12840);
$t1366 = ($t1365 < 1);
if ($t1366) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 10232) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t1367 = __loadI64($l5 + 12816);
$t1368 = ($t1367 >= 1);
if ($t1368) { break 181; }
break 182;
} while (false);
do {
$t1369 = __loadI64($l5 + 12816);
$t1370 = ($t1369 < 1);
if ($t1370) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1371 = __loadI64($l5 + 12840);
$t1372 = ($t1371 < 1);
if ($t1372) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 3360) & 0xFFFFFFFF, $l3);
$t1373 = __loadI64($l5 + 3376);
__storeI64($l5 + 15848, $t1373);
$t1374 = __loadI64($l5 + 3368);
__storeI64($l5 + 15840, $t1374);
$t1375 = __loadI64($l5 + 3360);
__storeI64($l5 + 15832, $t1375);
F60::run(($l5 + 3336) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF);
__storeI64($l5 + 17304, 0);
__storeI64($l5 + 17296, 9);
__storeI32($l5 + 17292, 0);
__storeI32($l5 + 17288, 263314);
$t1376 = __loadI64($l5 + 3352);
$l8 = $t1376;
__storeI64($l5 + 16352, $l8);
$t1377 = __loadI64($l5 + 3344);
__storeI64($l5 + 16344, $t1377);
$t1378 = __loadI64($l5 + 3336);
__storeI64($l5 + 16336, $t1378);
$t1379 = F210::run(($l5 + 16336) & 0xFFFFFFFF, ($l5 + 17288) & 0xFFFFFFFF);
$l2 = $t1379;
do {
$t1380 = ($l8 < 1);
if ($t1380) { break 1; }
F61::run(($l5 + 16336) & 0xFFFFFFFF);
} while (false);
do {
do {
$t1381 = (($l2 & 1) === 0);
if ($t1381) { break 1; }
F687::run(($l5 + 16760) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF, 47);
do {
$t1382 = __loadI64($l5 + 15848);
$t1383 = ($t1382 < 1);
if ($t1383) { break 1; }
F61::run(($l5 + 15832) & 0xFFFFFFFF);
} while (false);
$t1384 = __loadI32($l5 + 16760);
$l3 = $t1384;
$t1385 = __loadI64($l5 + 16768);
$l8 = $t1385;
$t1386 = ($l8 === 2);
if ($t1386) { break 2; }
$t1387 = __loadI64($l5 + 16776);
F69::run($l3, $l8, $t1387);
break 380;
} while (false);
do {
$t1388 = __loadI64($l5 + 15848);
$t1389 = ($t1388 < 1);
if ($t1389) { break 1; }
F61::run(($l5 + 15832) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t1390 = F1536::run($l0, $l3, $l4);
$t1391 = (($t1390 & 1) === 0);
if ($t1391) { break 380; }
__storeI328($l0 + 2907, 0);
$l3 = ($l0 + 2112) & 0xFFFFFFFF;
do {
$t1392 = __loadI64($l0 + 2128);
$t1393 = ($t1392 === 0);
if ($t1393) { break 1; }
$t1394 = __loadI6432U($l3);
F70::run($t1394);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l0 + 2136) & 0xFFFFFFFF;
do {
$t1395 = __loadI64($l0 + 2152);
$t1396 = ($t1395 === 0);
if ($t1396) { break 1; }
$t1397 = __loadI6432U($l3);
F70::run($t1397);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 271;
} while (false);
F59::run(($l5 + 3312) & 0xFFFFFFFF, $l3);
$t1398 = __loadI64($l5 + 3328);
__storeI64($l5 + 16512, $t1398);
$t1399 = __loadI64($l5 + 3320);
__storeI64($l5 + 16504, $t1399);
$t1400 = __loadI64($l5 + 3312);
__storeI64($l5 + 16496, $t1400);
F59::run(($l5 + 3288) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t1401 = __loadI64($l5 + 3304);
__storeI64($l5 + 16696, $t1401);
$t1402 = __loadI64($l5 + 3296);
__storeI64($l5 + 16688, $t1402);
$t1403 = __loadI64($l5 + 3288);
__storeI64($l5 + 16680, $t1403);
$t1404 = __loadI64($l5 + 16776);
F69::run($l3, 2, $t1404);
F60::run(($l5 + 3264) & 0xFFFFFFFF, ($l5 + 16496) & 0xFFFFFFFF);
$t1405 = __loadI64($l5 + 3280);
$l8 = $t1405;
__storeI64($l5 + 17240, $l8);
$t1406 = __loadI64($l5 + 3272);
__storeI64($l5 + 17232, $t1406);
$t1407 = __loadI64($l5 + 3264);
__storeI64($l5 + 17224, $t1407);
F60::run(($l5 + 3240) & 0xFFFFFFFF, ($l5 + 16680) & 0xFFFFFFFF);
$t1408 = __loadI64($l5 + 3256);
$l9 = $t1408;
__storeI64($l5 + 16288, $l9);
$t1409 = __loadI64($l5 + 3248);
__storeI64($l5 + 16280, $t1409);
$t1410 = __loadI64($l5 + 3240);
__storeI64($l5 + 16272, $t1410);
$t1411 = __loadI32($l0 + 2064);
$t1412 = __loadI64($l0 + 2072);
$t1413 = __loadI64($l0 + 2080);
F1537::run($t1411, $t1412, $t1413);
__storeI64($l0 + 2080, 0);
__storeI64($l0 + 2072, 0);
__storeI64($l0 + 2064, 0);
__storeI64($l5 + 16648, 0);
__storeI64($l5 + 16640, 9);
__storeI32($l5 + 16636, 0);
__storeI32($l5 + 16632, 263314);
do {
$t1414 = F210::run(($l5 + 17224) & 0xFFFFFFFF, ($l5 + 16632) & 0xFFFFFFFF);
$t1415 = (($t1414 & 1) === 0);
if ($t1415) { break 1; }
do {
$t1416 = ($l9 < 1);
if ($t1416) { break 1; }
F61::run(($l5 + 16272) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 18024, 0);
__storeI64($l5 + 18016, 5);
__storeI32($l5 + 18012, 0);
__storeI32($l5 + 18008, 270290);
$t1417 = F210::run(($l5 + 17224) & 0xFFFFFFFF, ($l5 + 18008) & 0xFFFFFFFF);
$l3 = $t1417;
do {
$t1418 = ($l8 < 1);
if ($t1418) { break 1; }
F61::run(($l5 + 17224) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2907, ($l3 & 1) ? 2 : 0);
__storeI64($l5 + 12896, 0);
__storeI64($l5 + 12904, 0);
__storeI64($l5 + 12912, 0);
__storeI64($l5 + 12920, 0);
F64::run(($l5 + 16920) & 0xFFFFFFFF, ($l5 + 16496) & 0xFFFFFFFF);
do {
$t1419 = __loadI64($l5 + 16512);
$t1420 = ($t1419 < 1);
if ($t1420) { break 1; }
F61::run(($l5 + 16496) & 0xFFFFFFFF);
} while (false);
$t1421 = __loadI64($l5 + 16936);
$l13 = $t1421;
$t1422 = __loadI64($l5 + 16928);
$l11 = $t1422;
$l9 = $l11;
$t1423 = __loadI32($l5 + 16920);
$l12 = $t1423;
$l3 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t1424 = ($l9 === 0);
if ($t1424) { break 1; }
F60::run(($l5 + 3152) & 0xFFFFFFFF, $l3);
$t1425 = __loadI64($l5 + 3168);
$l8 = $t1425;
__storeI64($l5 + 16936, $l8);
$t1426 = __loadI64($l5 + 3160);
$l7 = $t1426;
__storeI64($l5 + 16928, $l7);
$t1427 = __loadI32($l5 + 3156);
__storeI32($l5 + 16924, $t1427);
$t1428 = __loadI32($l5 + 3152);
$l10 = $t1428;
__storeI32($l5 + 16920, $l10);
$l2 = 1;
$l1 = (int)(($l8 < -6917529027641081856));
$l7 = __add64((($l1) ? ((__shru64($l8, 56)) & 31) : $l7), -5);
$t1429 = __ltu64(4, $l7);
if ($t1429) { break 2; }
do {
do {
$t1430 = ($l7 & 0xFFFFFFFF);
if ($t1430 === 0) { break 1; } elseif ($t1430 === 1) { break 4; } elseif ($t1430 === 2) { break 4; } elseif ($t1430 === 3) { break 4; } elseif ($t1430 === 4) { break 2; } else { break 1; }
} while (false);
$t1431 = F20::run(($l1) ? (($l5 + 16920) & 0xFFFFFFFF) : $l10, 270290, 5);
$l2 = (int)(($t1431 !== 0));
break 3;
} while (false);
$t1432 = F20::run(($l1) ? (($l5 + 16920) & 0xFFFFFFFF) : $l10, 263314, 9);
$t1433 = $t1432;
if ($t1433) { break 2; }
$t1434 = ($l8 < 1);
if ($t1434) { break 3; }
F61::run(($l5 + 16920) & 0xFFFFFFFF);
break 3;
} while (false);
F69::run($l12, $l11, $l13);
F120::run(($l5 + 3136) & 0xFFFFFFFF, ($l5 + 12896) & 0xFFFFFFFF);
$t1435 = __loadI32($l5 + 3136);
$t1436 = __loadI64($l5 + 3144);
F598::run(($l5 + 3112) & 0xFFFFFFFF, $t1435, $t1436);
$t1437 = __loadI64($l5 + 3128);
$l8 = $t1437;
__storeI64($l5 + 17352, $l8);
$t1438 = __loadI64($l5 + 3120);
$l9 = $t1438;
__storeI64($l5 + 17344, $l9);
$t1439 = __loadI64($l5 + 3112);
__storeI64($l5 + 17336, $t1439);
F118::run(($l5 + 12896) & 0xFFFFFFFF);
do {
do {
do {
$t1440 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) === 0);
if ($t1440) { break 1; }
F1540::run(($l5 + 16576) & 0xFFFFFFFF, ($l5 + 17336) & 0xFFFFFFFF, $l4);
$t1441 = ($l8 > 0);
if ($t1441) { break 2; }
break 3;
} while (false);
do {
$t1442 = ($l8 < 1);
if ($t1442) { break 1; }
F61::run(($l5 + 17336) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 16592, 0);
__storeI64($l5 + 16584, 0);
__storeI64($l5 + 16576, 0);
break 2;
} while (false);
F61::run(($l5 + 17336) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 2112) & 0xFFFFFFFF;
do {
$t1443 = __loadI64($l0 + 2128);
$t1444 = ($t1443 === 0);
if ($t1444) { break 1; }
$t1445 = __loadI6432U($l3);
F70::run($t1445);
} while (false);
$t1446 = __loadI64($l5 + 16592);
__storeI64($l3 + 16, $t1446);
$t1447 = __loadI64($l5 + 16584);
__storeI64($l3 + 8, $t1447);
$t1448 = __loadI64($l5 + 16576);
__storeI64($l3, $t1448);
$l3 = ($l0 + 2136) & 0xFFFFFFFF;
do {
$t1449 = __loadI64($l0 + 2152);
$t1450 = ($t1449 === 0);
if ($t1450) { break 1; }
$t1451 = __loadI6432U($l3);
F70::run($t1451);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l0 + 1968) & 0xFFFFFFFF;
do {
$t1452 = __loadI64($l0 + 1984);
$t1453 = ($t1452 === 0);
if ($t1453) { break 1; }
$t1454 = __loadI6432U($l3);
F70::run($t1454);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
F1540::run(($l5 + 17984) & 0xFFFFFFFF, ($l5 + 16680) & 0xFFFFFFFF, $l4);
do {
$t1455 = __loadI64($l5 + 16696);
$t1456 = ($t1455 < 1);
if ($t1456) { break 1; }
F61::run(($l5 + 16680) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 1944) & 0xFFFFFFFF;
do {
$t1457 = __loadI64($l0 + 1960);
$t1458 = ($t1457 === 0);
if ($t1458) { break 1; }
$t1459 = __loadI6432U($l3);
F70::run($t1459);
} while (false);
$t1460 = __loadI64($l5 + 18000);
__storeI64($l3 + 16, $t1460);
$t1461 = __loadI64($l5 + 17992);
__storeI64($l3 + 8, $t1461);
$t1462 = __loadI64($l5 + 17984);
__storeI64($l3, $t1462);
break 274;
} while (false);
do {
$t1463 = ($l8 < 1);
if ($t1463) { break 1; }
F61::run(($l5 + 16920) & 0xFFFFFFFF);
} while (false);
$t1464 = ($l2 === 0);
if ($t1464) { break 1; }
do {
$t1465 = __loadI64($l5 + 12920);
$t1466 = ($t1465 === 0);
if ($t1466) { break 1; }
F88::run(($l5 + 12896) & 0xFFFFFFFF, 32);
} while (false);
F89::run(($l5 + 12896) & 0xFFFFFFFF, $l3);
} while (false);
$l9 = __add64($l9, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t1467 = ($l8 < 1);
if ($t1467) { break 1; }
F61::run(($l5 + 17224) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 18024, 0);
__storeI64($l5 + 18016, 9);
__storeI32($l5 + 18012, 0);
__storeI32($l5 + 18008, 263314);
do {
$t1468 = F210::run(($l5 + 16272) & 0xFFFFFFFF, ($l5 + 18008) & 0xFFFFFFFF);
$t1469 = (($t1468 & 1) === 0);
if ($t1469) { break 1; }
__storeI64($l5 + 18000, 0);
__storeI64($l5 + 17992, 5);
__storeI32($l5 + 17988, 0);
__storeI32($l5 + 17984, 270290);
$t1470 = F210::run(($l5 + 16272) & 0xFFFFFFFF, ($l5 + 17984) & 0xFFFFFFFF);
$l3 = $t1470;
do {
$t1471 = ($l9 < 1);
if ($t1471) { break 1; }
F61::run(($l5 + 16272) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2907, ($l3 & 1) ? 3 : 1);
__storeI64($l5 + 12896, 0);
__storeI64($l5 + 12904, 0);
__storeI64($l5 + 12912, 0);
__storeI64($l5 + 12920, 0);
F64::run(($l5 + 16920) & 0xFFFFFFFF, ($l5 + 16680) & 0xFFFFFFFF);
do {
$t1472 = __loadI64($l5 + 16696);
$t1473 = ($t1472 < 1);
if ($t1473) { break 1; }
F61::run(($l5 + 16680) & 0xFFFFFFFF);
} while (false);
$t1474 = __loadI64($l5 + 16936);
$l13 = $t1474;
$t1475 = __loadI64($l5 + 16928);
$l11 = $t1475;
$l9 = $l11;
$t1476 = __loadI32($l5 + 16920);
$l12 = $t1476;
$l3 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t1477 = ($l9 === 0);
if ($t1477) { break 1; }
F60::run(($l5 + 3216) & 0xFFFFFFFF, $l3);
$t1478 = __loadI64($l5 + 3232);
$l8 = $t1478;
__storeI64($l5 + 16936, $l8);
$t1479 = __loadI64($l5 + 3224);
$l7 = $t1479;
__storeI64($l5 + 16928, $l7);
$t1480 = __loadI32($l5 + 3220);
__storeI32($l5 + 16924, $t1480);
$t1481 = __loadI32($l5 + 3216);
$l10 = $t1481;
__storeI32($l5 + 16920, $l10);
$l2 = 1;
$l1 = (int)(($l8 < -6917529027641081856));
$l7 = __add64((($l1) ? ((__shru64($l8, 56)) & 31) : $l7), -5);
$t1482 = __ltu64(4, $l7);
if ($t1482) { break 2; }
do {
do {
$t1483 = ($l7 & 0xFFFFFFFF);
if ($t1483 === 0) { break 1; } elseif ($t1483 === 1) { break 4; } elseif ($t1483 === 2) { break 4; } elseif ($t1483 === 3) { break 4; } elseif ($t1483 === 4) { break 2; } else { break 1; }
} while (false);
$t1484 = F20::run(($l1) ? (($l5 + 16920) & 0xFFFFFFFF) : $l10, 270290, 5);
$l2 = (int)(($t1484 !== 0));
break 3;
} while (false);
$t1485 = F20::run(($l1) ? (($l5 + 16920) & 0xFFFFFFFF) : $l10, 263314, 9);
$t1486 = $t1485;
if ($t1486) { break 2; }
$t1487 = ($l8 < 1);
if ($t1487) { break 3; }
F61::run(($l5 + 16920) & 0xFFFFFFFF);
break 3;
} while (false);
F69::run($l12, $l11, $l13);
F120::run(($l5 + 3200) & 0xFFFFFFFF, ($l5 + 12896) & 0xFFFFFFFF);
$t1488 = __loadI32($l5 + 3200);
$t1489 = __loadI64($l5 + 3208);
F598::run(($l5 + 3176) & 0xFFFFFFFF, $t1488, $t1489);
$t1490 = __loadI64($l5 + 3192);
$l8 = $t1490;
__storeI64($l5 + 17352, $l8);
$t1491 = __loadI64($l5 + 3184);
$l9 = $t1491;
__storeI64($l5 + 17344, $l9);
$t1492 = __loadI64($l5 + 3176);
__storeI64($l5 + 17336, $t1492);
F118::run(($l5 + 12896) & 0xFFFFFFFF);
do {
do {
do {
$t1493 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) === 0);
if ($t1493) { break 1; }
F1540::run(($l5 + 16576) & 0xFFFFFFFF, ($l5 + 17336) & 0xFFFFFFFF, $l4);
$t1494 = ($l8 > 0);
if ($t1494) { break 2; }
break 3;
} while (false);
do {
$t1495 = ($l8 < 1);
if ($t1495) { break 1; }
F61::run(($l5 + 17336) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 16592, 0);
__storeI64($l5 + 16584, 0);
__storeI64($l5 + 16576, 0);
break 2;
} while (false);
F61::run(($l5 + 17336) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 2136) & 0xFFFFFFFF;
do {
$t1496 = __loadI64($l0 + 2152);
$t1497 = ($t1496 === 0);
if ($t1497) { break 1; }
$t1498 = __loadI6432U($l3);
F70::run($t1498);
} while (false);
$t1499 = __loadI64($l5 + 16592);
__storeI64($l3 + 16, $t1499);
$t1500 = __loadI64($l5 + 16584);
__storeI64($l3 + 8, $t1500);
$t1501 = __loadI64($l5 + 16576);
__storeI64($l3, $t1501);
$l3 = ($l0 + 2112) & 0xFFFFFFFF;
do {
$t1502 = __loadI64($l0 + 2128);
$t1503 = ($t1502 === 0);
if ($t1503) { break 1; }
$t1504 = __loadI6432U($l3);
F70::run($t1504);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
F1540::run(($l5 + 17960) & 0xFFFFFFFF, ($l5 + 16496) & 0xFFFFFFFF, $l4);
do {
$t1505 = __loadI64($l5 + 16512);
$t1506 = ($t1505 < 1);
if ($t1506) { break 1; }
F61::run(($l5 + 16496) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 1968) & 0xFFFFFFFF;
do {
$t1507 = __loadI64($l0 + 1984);
$t1508 = ($t1507 === 0);
if ($t1508) { break 1; }
$t1509 = __loadI6432U($l3);
F70::run($t1509);
} while (false);
$t1510 = __loadI64($l5 + 17976);
__storeI64($l3 + 16, $t1510);
$t1511 = __loadI64($l5 + 17968);
__storeI64($l3 + 8, $t1511);
$t1512 = __loadI64($l5 + 17960);
__storeI64($l3, $t1512);
$l3 = ($l0 + 1944) & 0xFFFFFFFF;
do {
$t1513 = __loadI64($l0 + 1960);
$t1514 = ($t1513 === 0);
if ($t1514) { break 1; }
$t1515 = __loadI6432U($l3);
F70::run($t1515);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 274;
} while (false);
do {
$t1516 = ($l8 < 1);
if ($t1516) { break 1; }
F61::run(($l5 + 16920) & 0xFFFFFFFF);
} while (false);
$t1517 = ($l2 === 0);
if ($t1517) { break 1; }
do {
$t1518 = __loadI64($l5 + 12920);
$t1519 = ($t1518 === 0);
if ($t1519) { break 1; }
F88::run(($l5 + 12896) & 0xFFFFFFFF, 32);
} while (false);
F89::run(($l5 + 12896) & 0xFFFFFFFF, $l3);
} while (false);
$l9 = __add64($l9, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t1520 = ($l9 < 1);
if ($t1520) { break 1; }
F61::run(($l5 + 16272) & 0xFFFFFFFF);
} while (false);
do {
$t1521 = __loadI64($l5 + 16696);
$t1522 = ($t1521 < 1);
if ($t1522) { break 1; }
F61::run(($l5 + 16680) & 0xFFFFFFFF);
} while (false);
$t1523 = __loadI64($l5 + 16512);
$t1524 = ($t1523 < 1);
if ($t1524) { break 378; }
F61::run(($l5 + 16496) & 0xFFFFFFFF);
break 378;
} while (false);
do {
$t1525 = __loadI64($l5 + 12816);
$t1526 = ($t1525 < 1);
if ($t1526) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1527 = __loadI64($l5 + 12840);
$t1528 = ($t1527 < 1);
if ($t1528) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1529 = F1536::run($l0, $l3, $l4);
$l2 = $t1529;
break 378;
} while (false);
do {
$t1530 = __loadI64($l5 + 12840);
$t1531 = ($t1530 < 1);
if ($t1531) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1532 = __loadI64($l5 + 12816);
$l8 = $t1532;
__storeI64($l5 + 10272, $l8);
$t1533 = __loadI64($l5 + 12808);
$l9 = $t1533;
__storeI64($l5 + 10264, $l9);
$t1534 = __loadI64($l5 + 12800);
__storeI64($l5 + 10256, $t1534);
$l3 = 0;
do {
$l9 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9;
$l7 = __add64($l9, -4);
$t1535 = !__ltu64(2, $l7);
if ($t1535) { break 1; }
$l9 = __add64($l9, -16);
$t1536 = __ltu64(3, $l9);
if ($t1536) { break 185; }
$t1537 = ($l9 & 0xFFFFFFFF);
if ($t1537 === 0) { break 181; } elseif ($t1537 === 1) { break 185; } elseif ($t1537 === 2) { break 185; } elseif ($t1537 === 3) { break 183; } else { break 181; }
} while (false);
$t1538 = ($l7 & 0xFFFFFFFF);
if ($t1538 === 0) { break 183; } elseif ($t1538 === 1) { break 184; } elseif ($t1538 === 2) { break 181; } else { break 183; }
} while (false);
do {
$t1539 = __loadI64($l5 + 12816);
$t1540 = ($t1539 < 1);
if ($t1540) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1541 = __loadI64($l5 + 12840);
$t1542 = ($t1541 < 1);
if ($t1542) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1809::run(($l0 + 1224) & 0xFFFFFFFF, ($l0 + 1272) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
break 376;
} while (false);
do {
$t1543 = __loadI64($l5 + 12816);
$t1544 = ($t1543 < 1);
if ($t1544) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1545 = __loadI64($l5 + 12840);
$t1546 = ($t1545 < 1);
if ($t1546) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1547 = ($l6 === 0);
if ($t1547) { break 186; }
F1809::run(($l0 + 1248) & 0xFFFFFFFF, ($l0 + 1296) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
break 375;
} while (false);
do {
$t1548 = __loadI64($l5 + 12816);
$t1549 = ($t1548 < 1);
if ($t1549) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1550 = __loadI64($l5 + 12840);
$t1551 = ($t1550 < 1);
if ($t1551) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1805::run(($l5 + 10280) & 0xFFFFFFFF, $l3, $l4);
$t1552 = __loadI328U($l5 + 10280);
$t1553 = ($t1552 !== 1);
if ($t1553) { break 364; }
$t1554 = __loadI64($l5 + 10304);
__storeI64($l0 + 1240, $t1554);
$t1555 = __loadI64($l5 + 10296);
__storeI64($l0 + 1232, $t1555);
$t1556 = __loadI64($l5 + 10288);
__storeI64($l0 + 1224, $t1556);
$l3 = ((($l5 + 10280) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t1557 = __loadI64($l3);
__storeI64($l0 + 1248, $t1557);
$t1558 = __loadI64($l3 + 8);
__storeI64($l0 + 1256, $t1558);
$t1559 = __loadI64($l3 + 16);
__storeI64($l0 + 1264, $t1559);
$l3 = ((($l5 + 10280) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$t1560 = __loadI64($l3);
__storeI64($l0 + 1272, $t1560);
$t1561 = __loadI64($l3 + 8);
__storeI64($l0 + 1280, $t1561);
$t1562 = __loadI64($l3 + 16);
__storeI64($l0 + 1288, $t1562);
$l3 = ((($l5 + 10280) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF;
$t1563 = __loadI64($l3 + 16);
__storeI64($l0 + 1312, $t1563);
$t1564 = __loadI64($l3 + 8);
__storeI64($l0 + 1304, $t1564);
$t1565 = __loadI64($l3);
__storeI64($l0 + 1296, $t1565);
$l2 = 1;
break 374;
} while (false);
do {
$t1566 = __loadI64($l5 + 12816);
$t1567 = ($t1566 < 1);
if ($t1567) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1568 = __loadI64($l5 + 12840);
$t1569 = ($t1568 < 1);
if ($t1569) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1809::run(($l0 + 1560) & 0xFFFFFFFF, ($l0 + 1608) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
break 373;
} while (false);
do {
$t1570 = __loadI64($l5 + 12816);
$t1571 = ($t1570 < 1);
if ($t1571) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1572 = __loadI64($l5 + 12840);
$t1573 = ($t1572 < 1);
if ($t1573) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1574 = ($l6 === 0);
if ($t1574) { break 184; }
F1809::run(($l0 + 1584) & 0xFFFFFFFF, ($l0 + 1632) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
break 372;
} while (false);
do {
$t1575 = __loadI64($l5 + 12816);
$t1576 = ($t1575 < 1);
if ($t1576) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1577 = __loadI64($l5 + 12840);
$t1578 = ($t1577 < 1);
if ($t1578) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1809::run(($l0 + 1464) & 0xFFFFFFFF, ($l0 + 1512) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
break 371;
} while (false);
do {
$t1579 = __loadI64($l5 + 12816);
$t1580 = ($t1579 < 1);
if ($t1580) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1581 = __loadI64($l5 + 12840);
$t1582 = ($t1581 < 1);
if ($t1582) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1583 = ($l6 === 0);
if ($t1583) { break 183; }
F1809::run(($l0 + 1488) & 0xFFFFFFFF, ($l0 + 1536) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
break 370;
} while (false);
do {
$t1584 = __loadI64($l5 + 12816);
$t1585 = ($t1584 < 1);
if ($t1585) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1586 = __loadI64($l5 + 12840);
$t1587 = ($t1586 < 1);
if ($t1587) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1516::run(($l5 + 10408) & 0xFFFFFFFF, $l3);
$t1588 = __loadI64($l5 + 10424);
__storeI64($l5 + 10400, $t1588);
$t1589 = __loadI64($l5 + 10416);
__storeI64($l5 + 10392, $t1589);
$t1590 = __loadI64($l5 + 10408);
__storeI64($l5 + 10384, $t1590);
$t1591 = __loadI328U($l5 + 10432);
$l3 = $t1591;
$t1592 = __loadI32($l0 + 2040);
$t1593 = __loadI64($l0 + 2048);
$t1594 = __loadI64($l0 + 2056);
F1134::run($t1592, $t1593, $t1594);
__storeI328($l0 + 2900, $l3);
$t1595 = __loadI64($l5 + 10400);
__storeI64($l0 + 2056, $t1595);
$t1596 = __loadI64($l5 + 10392);
__storeI64($l0 + 2048, $t1596);
$t1597 = __loadI64($l5 + 10384);
__storeI64($l0 + 2040, $t1597);
$l2 = 1;
break 369;
} while (false);
do {
$t1598 = __loadI64($l5 + 12840);
$t1599 = ($t1598 < 1);
if ($t1599) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1600 = F1085::run(($l5 + 12800) & 0xFFFFFFFF);
$l8 = $t1600;
$t1601 = __loadI64($l5 + 12816);
$t1602 = ($t1601 >= 1);
if ($t1602) { break 182; }
break 183;
} while (false);
do {
$t1603 = __loadI64($l5 + 12840);
$t1604 = ($t1603 < 1);
if ($t1604) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1605 = F1085::run(($l5 + 12800) & 0xFFFFFFFF);
$l8 = $t1605;
$t1606 = __loadI64($l5 + 12816);
$t1607 = ($t1606 >= 1);
if ($t1607) { break 183; }
break 184;
} while (false);
do {
$t1608 = __loadI64($l5 + 12816);
$t1609 = ($t1608 < 1);
if ($t1609) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t1610 = __loadI64($l5 + 12840);
$t1611 = ($t1610 >= 1);
if ($t1611) { break 184; }
break 185;
} while (false);
do {
$t1612 = __loadI64($l5 + 12816);
$t1613 = ($t1612 < 1);
if ($t1613) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t1614 = __loadI64($l5 + 12840);
$t1615 = ($t1614 >= 1);
if ($t1615) { break 183; }
break 184;
} while (false);
do {
$t1616 = __loadI64($l5 + 12816);
$t1617 = ($t1616 < 1);
if ($t1617) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t1618 = __loadI64($l5 + 12840);
$t1619 = ($t1618 >= 1);
if ($t1619) { break 184; }
break 185;
} while (false);
do {
$t1620 = __loadI64($l5 + 12816);
$t1621 = ($t1620 < 1);
if ($t1621) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t1622 = __loadI64($l5 + 12840);
$t1623 = ($t1622 >= 1);
if ($t1623) { break 183; }
break 184;
} while (false);
do {
$t1624 = __loadI64($l5 + 12816);
$t1625 = ($t1624 < 1);
if ($t1625) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t1626 = __loadI64($l5 + 12840);
$t1627 = ($t1626 >= 1);
if ($t1627) { break 184; }
break 185;
} while (false);
do {
$t1628 = __loadI64($l5 + 12816);
$t1629 = ($t1628 < 1);
if ($t1629) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t1630 = __loadI64($l5 + 12840);
$t1631 = ($t1630 >= 1);
if ($t1631) { break 183; }
break 184;
} while (false);
do {
$t1632 = __loadI64($l5 + 12840);
$t1633 = ($t1632 < 1);
if ($t1633) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7960, 0);
__storeI64($l5 + 7952, 12);
$l2 = 0;
__storeI32($l5 + 7948, 0);
__storeI32($l5 + 7944, 286156);
$t1634 = F58::run(($l5 + 7944) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1634;
$t1635 = __loadI64($l5 + 12816);
$t1636 = ($t1635 >= 1);
if ($t1636) { break 184; }
break 185;
} while (false);
do {
$t1637 = __loadI64($l5 + 12816);
$t1638 = ($t1637 < 1);
if ($t1638) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1639 = __loadI64($l5 + 12840);
$t1640 = ($t1639 < 1);
if ($t1640) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 12896) & 0xFFFFFFFF, $l3);
$l10 = 0;
$l8 = 0;
$t1641 = __loadI32($l5 + 12896);
$l2 = $t1641;
$t1642 = __loadI64($l5 + 12904);
$l9 = $t1642;
$l7 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l2 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1643 = ($l9 === $l8);
if ($t1643) { break 2; }
F80::run(($l5 + 3096) & 0xFFFFFFFF, $l3, $l4);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
$t1644 = __loadI64($l5 + 3096);
$t1645 = ($t1644 !== 1);
if ($t1645) { continue 1; }
break;
}
$t1646 = __loadI64($l5 + 3104);
$l11 = $t1646;
do {
$t1647 = __ltu64($l7, $l13);
if ($t1647) { break 1; }
$t1648 = ($l7 === -1);
if ($t1648) { break 4; }
F68::run(($l5 + 3080) & 0xFFFFFFFF, $l10, $l7, $l13, 8, 1499350083);
$t1649 = __loadI32($l5 + 3080);
$l10 = $t1649;
$t1650 = __loadI64($l5 + 3088);
$l13 = $t1650;
} while (false);
__storeI64((($l10 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
$l7 = __add64($l7, 1);
continue 2;
} while (false);
break;
}
$t1651 = __loadI64($l5 + 12912);
F69::run($l2, $l9, $t1651);
$t1652 = __ltu64(1, $l7);
if ($t1652) { break 186; }
$t1653 = ($l7 & 0xFFFFFFFF);
if ($t1653 === 0) { break 357; } elseif ($t1653 === 1) { break 187; } else { break 357; }
} while (false);
F44::run(749675041, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1654 = __loadI64($l5 + 12840);
$t1655 = ($t1654 < 1);
if ($t1655) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7984, 0);
__storeI64($l5 + 7976, 19);
$l2 = 0;
__storeI32($l5 + 7972, 0);
__storeI32($l5 + 7968, 290841);
$t1656 = F58::run(($l5 + 7968) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1656;
$t1657 = __loadI64($l5 + 12816);
$t1658 = ($t1657 >= 1);
if ($t1658) { break 186; }
break 187;
} while (false);
do {
$t1659 = __loadI64($l5 + 12816);
$t1660 = ($t1659 < 1);
if ($t1660) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1661 = __loadI64($l5 + 12840);
$t1662 = ($t1661 < 1);
if ($t1662) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
F1713::run(($l5 + 12896) & 0xFFFFFFFF, $l3, 1);
$t1663 = __loadI32($l0 + 2328);
$t1664 = __loadI64($l0 + 2336);
$t1665 = __loadI64($l0 + 2344);
F1514::run($t1663, $t1664, $t1665);
$t1666 = __loadI64($l5 + 12912);
__storeI64($l0 + 2344, $t1666);
$t1667 = __loadI64($l5 + 12904);
__storeI64($l0 + 2336, $t1667);
$t1668 = __loadI64($l5 + 12896);
__storeI64($l0 + 2328, $t1668);
break 357;
} while (false);
do {
$t1669 = __loadI64($l5 + 12816);
$t1670 = ($t1669 < 1);
if ($t1670) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1671 = __loadI64($l5 + 12840);
$t1672 = ($t1671 < 1);
if ($t1672) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1713::run(($l5 + 12896) & 0xFFFFFFFF, $l3, 0);
$t1673 = __loadI32($l0 + 2280);
$t1674 = __loadI64($l0 + 2288);
$t1675 = __loadI64($l0 + 2296);
F1514::run($t1673, $t1674, $t1675);
$t1676 = __loadI64($l5 + 12912);
__storeI64($l0 + 2296, $t1676);
$t1677 = __loadI64($l5 + 12904);
__storeI64($l0 + 2288, $t1677);
$t1678 = __loadI64($l5 + 12896);
__storeI64($l0 + 2280, $t1678);
$l2 = 1;
break 356;
} while (false);
do {
$t1679 = __loadI64($l5 + 12816);
$t1680 = ($t1679 < 1);
if ($t1680) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1681 = __loadI64($l5 + 12840);
$t1682 = ($t1681 < 1);
if ($t1682) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 12896, 0);
__storeI64($l5 + 12904, 0);
__storeI64($l5 + 12912, 0);
__storeI64($l5 + 12920, 0);
F59::run(($l5 + 3056) & 0xFFFFFFFF, $l3);
$t1683 = __loadI64($l5 + 3072);
__storeI64($l5 + 15848, $t1683);
$t1684 = __loadI64($l5 + 3064);
__storeI64($l5 + 15840, $t1684);
$t1685 = __loadI64($l5 + 3056);
__storeI64($l5 + 15832, $t1685);
F60::run(($l5 + 3032) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF);
$t1686 = __loadI64($l5 + 3048);
$l8 = $t1686;
__storeI64($l5 + 16936, $l8);
$t1687 = __loadI64($l5 + 3040);
$l9 = $t1687;
__storeI64($l5 + 16928, $l9);
$t1688 = __loadI32($l5 + 3036);
__storeI32($l5 + 16924, $t1688);
$t1689 = __loadI32($l5 + 3032);
$l2 = $t1689;
__storeI32($l5 + 16920, $l2);
$l3 = 0;
do {
$l10 = (int)(($l8 < -6917529027641081856));
$t1690 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $l9) !== 4);
if ($t1690) { break 1; }
$t1691 = __loadI32((($l10) ? (($l5 + 16920) & 0xFFFFFFFF) : $l2));
$l3 = (int)(($t1691 === 1701736302));
} while (false);
do {
$t1692 = ($l8 < 1);
if ($t1692) { break 1; }
F61::run(($l5 + 16920) & 0xFFFFFFFF);
} while (false);
$t1693 = __loadI64($l5 + 15848);
$l8 = $t1693;
do {
do {
do {
do {
$t1694 = $l3;
if ($t1694) { break 1; }
$t1695 = __loadI64($l5 + 15840);
$t1696 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1695) !== 0);
if ($t1696) { break 2; }
} while (false);
$l14 = 0;
$l12 = 0;
$t1697 = ($l8 < 1);
if ($t1697) { break 2; }
F61::run(($l5 + 15832) & 0xFFFFFFFF);
break 2;
} while (false);
F687::run(($l5 + 16336) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF, 44);
do {
$t1698 = __loadI64($l5 + 15848);
$t1699 = ($t1698 < 1);
if ($t1699) { break 1; }
F61::run(($l5 + 15832) & 0xFFFFFFFF);
} while (false);
$t1700 = __loadI64($l5 + 16352);
$l18 = $t1700;
$t1701 = __loadI64($l5 + 16344);
$l22 = $t1701;
$l9 = $l22;
$t1702 = __loadI32($l5 + 16336);
$l16 = $t1702;
$l3 = $l16;
$l14 = 0;
$l17 = 0;
$l12 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1703 = ($l9 === 0);
if ($t1703) { break 2; }
F59::run(($l5 + 3008) & 0xFFFFFFFF, $l3);
$t1704 = __loadI64($l5 + 3024);
$l8 = $t1704;
__storeI64($l5 + 16776, $l8);
$t1705 = __loadI64($l5 + 3016);
$l7 = $t1705;
__storeI64($l5 + 16768, $l7);
$t1706 = __loadI64($l5 + 3008);
__storeI64($l5 + 16760, $t1706);
do {
do {
$t1707 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l7) === 0))) === 0);
if ($t1707) { break 1; }
$t1708 = ($l8 < 1);
if ($t1708) { break 2; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l5 + 16688, 1);
__storeI32($l5 + 16684, 0);
__storeI32($l5 + 16680, 306681);
__storeI64($l5 + 16696, 0);
F1507::run(($l5 + 2992) & 0xFFFFFFFF, ($l5 + 16760) & 0xFFFFFFFF, ($l5 + 16680) & 0xFFFFFFFF);
do {
do {
do {
$t1709 = __loadI64($l5 + 2992);
$t1710 = ($t1709 !== 0);
if ($t1710) { break 1; }
$t1711 = __loadI64($l5 + 3000);
$l7 = $t1711;
F78::run(($l5 + 2968) & 0xFFFFFFFF, ($l5 + 16760) & 0xFFFFFFFF, 0, $l7);
$t1712 = __loadI64($l5 + 2984);
__storeI64($l5 + 17240, $t1712);
$t1713 = __loadI64($l5 + 2976);
__storeI64($l5 + 17232, $t1713);
$t1714 = __loadI64($l5 + 2968);
__storeI64($l5 + 17224, $t1714);
F59::run(($l5 + 2944) & 0xFFFFFFFF, ($l5 + 17224) & 0xFFFFFFFF);
$t1715 = __loadI64($l5 + 2960);
$l8 = $t1715;
__storeI64($l5 + 17952, $l8);
$t1716 = __loadI64($l5 + 2952);
$l13 = $t1716;
__storeI64($l5 + 17944, $l13);
$t1717 = __loadI64($l5 + 2944);
__storeI64($l5 + 17936, $t1717);
do {
$t1718 = __loadI64($l5 + 17240);
$t1719 = ($t1718 < 1);
if ($t1719) { break 1; }
F61::run(($l5 + 17224) & 0xFFFFFFFF);
} while (false);
$l7 = __add64($l7, 1);
$t1720 = ($l7 === 0);
if ($t1720) { break 7; }
$t1721 = __loadI64($l5 + 16776);
$l11 = $t1721;
$t1722 = __loadI64($l5 + 16768);
F78::run(($l5 + 2920) & 0xFFFFFFFF, ($l5 + 16760) & 0xFFFFFFFF, $l7, (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t1722);
$t1723 = __loadI64($l5 + 2936);
$l7 = $t1723;
$t1724 = __loadI64($l5 + 2928);
$l11 = $t1724;
$t1725 = __loadI32($l5 + 2924);
$l2 = $t1725;
$t1726 = __loadI32($l5 + 2920);
$l10 = $t1726;
do {
$t1727 = __loadI64($l5 + 16776);
$t1728 = ($t1727 < 1);
if ($t1728) { break 1; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 16288, $l7);
__storeI64($l5 + 16280, $l11);
__storeI32($l5 + 16276, $l2);
__storeI32($l5 + 16272, $l10);
F59::run(($l5 + 2896) & 0xFFFFFFFF, ($l5 + 16272) & 0xFFFFFFFF);
$t1729 = __loadI64($l5 + 2912);
$l7 = $t1729;
$t1730 = __loadI64($l5 + 2904);
$l11 = $t1730;
$t1731 = __loadI32($l5 + 2900);
$l2 = $t1731;
$t1732 = __loadI32($l5 + 2896);
$l10 = $t1732;
do {
$t1733 = __loadI64($l5 + 16288);
$t1734 = ($t1733 < 1);
if ($t1734) { break 1; }
F61::run(($l5 + 16272) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 16512, $l7);
__storeI64($l5 + 16504, $l11);
__storeI32($l5 + 16500, $l2);
__storeI32($l5 + 16496, $l10);
F1516::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 16496) & 0xFFFFFFFF);
do {
$t1735 = __loadI64($l5 + 16512);
$t1736 = ($t1735 < 1);
if ($t1736) { break 1; }
F61::run(($l5 + 16496) & 0xFFFFFFFF);
} while (false);
$t1737 = __loadI32($l5 + 12900);
$l1 = $t1737;
$t1738 = __loadI32($l5 + 12896);
$l10 = $t1738;
__storeI64($l5 + 12896, 0);
$t1739 = __loadI64($l5 + 12904);
$l7 = $t1739;
__storeI64($l5 + 12904, 0);
$t1740 = __loadI64($l5 + 12912);
$l11 = $t1740;
__storeI64($l5 + 12912, 0);
$t1741 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l13) === 0);
if ($t1741) { break 2; }
$t1742 = __loadI328U($l5 + 12920);
$t1743 = ($t1742 === 0);
if ($t1743) { break 3; }
do {
$t1744 = __ltu64($l14, $l17);
if ($t1744) { break 1; }
$t1745 = ($l14 === -1);
if ($t1745) { break 9; }
F68::run(($l5 + 2880) & 0xFFFFFFFF, $l12, $l14, $l17, 48, 4168146017);
$t1746 = __loadI32($l5 + 2880);
$l12 = $t1746;
$t1747 = __loadI64($l5 + 2888);
$l17 = $t1747;
} while (false);
$l2 = ($l12 + (__mul32((($l14 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t1748 = __loadI64($l5 + 17952);
__storeI64($l2 + 16, $t1748);
$t1749 = __loadI64($l5 + 17944);
__storeI64($l2 + 8, $t1749);
$t1750 = __loadI64($l5 + 17936);
__storeI64($l2, $t1750);
__storeI64($l2 + 40, $l11);
__storeI64($l2 + 32, $l7);
__storeI32($l2 + 28, $l1);
__storeI32($l2 + 24, $l10);
$l14 = __add64($l14, 1);
break 4;
} while (false);
$t1751 = __loadI64($l5 + 16776);
$t1752 = ($t1751 < 1);
if ($t1752) { break 3; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
break 3;
} while (false);
F1134::run($l10, $l7, $l11);
$t1753 = ($l8 < 1);
if ($t1753) { break 2; }
F61::run(($l5 + 17936) & 0xFFFFFFFF);
break 2;
} while (false);
F1134::run($l10, $l7, $l11);
$t1754 = ($l8 < 1);
if ($t1754) { break 1; }
F61::run(($l5 + 17936) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l9, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F69::run($l16, $l22, $l18);
break 4;
} while (false);
F38::run(2084073008, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(2084073008, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = 0;
} while (false);
$t1755 = __loadI32($l0 + 2256);
$t1756 = __loadI64($l0 + 2264);
$t1757 = __loadI64($l0 + 2272);
F1626::run($t1755, $t1756, $t1757);
__storeI64($l0 + 2272, $l17);
__storeI64($l0 + 2264, $l14);
__storeI32($l0 + 2260, 0);
__storeI32($l0 + 2256, $l12);
$l2 = 1;
break 355;
} while (false);
do {
$t1758 = __loadI64($l5 + 12840);
$t1759 = ($t1758 < 1);
if ($t1759) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t1760 = __loadI64($l5 + 12816);
$l8 = $t1760;
$t1761 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t1762 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t1761) === 4);
if ($t1762) { break 184; }
break 185;
} while (false);
do {
$t1763 = __loadI64($l5 + 12816);
$t1764 = ($t1763 < 1);
if ($t1764) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1765 = __loadI64($l5 + 12840);
$t1766 = ($t1765 < 1);
if ($t1766) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1767 = __loadI32($l0 + 2844);
$t1768 = F67::run($l3, $t1767);
$l8 = $t1768;
$t1769 = (($l8 & 255) !== 1);
if ($t1769) { break 343; }
__storeI328($l0 + 2614, 1);
__storeI6432($l0 + 2608, __shru64($l8, 8));
$l2 = 1;
break 353;
} while (false);
do {
$t1770 = __loadI64($l5 + 12840);
$t1771 = ($t1770 < 1);
if ($t1771) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1772 = F71::run(($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1772 & 255;
$t1773 = __loadI64($l5 + 12816);
$t1774 = ($t1773 >= 1);
if ($t1774) { break 184; }
break 185;
} while (false);
do {
$t1775 = __loadI64($l5 + 12816);
$t1776 = ($t1775 < 1);
if ($t1776) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1777 = __loadI64($l5 + 12840);
$t1778 = ($t1777 < 1);
if ($t1778) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F72::run(($l5 + 2840) & 0xFFFFFFFF, $l3, $l4);
$t1779 = __loadI64($l5 + 2840);
$t1780 = ($t1779 !== 1);
if ($t1780) { break 341; }
$t1781 = __loadI64($l5 + 2848);
$l8 = $t1781;
__storeI328($l0 + 2613, 1);
__storeI64($l0 + 2600, $l8);
$l2 = 1;
break 351;
} while (false);
do {
$t1782 = __loadI64($l5 + 12816);
$t1783 = ($t1782 < 1);
if ($t1783) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1784 = __loadI64($l5 + 12840);
$t1785 = ($t1784 < 1);
if ($t1785) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1786 = __loadI32($l0 + 2844);
F63::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $t1786, $l4);
$t1787 = __loadI64($l5 + 12904);
__storeI64($l0 + 2608, $t1787);
$t1788 = __loadI64($l5 + 12896);
__storeI64($l0 + 2600, $t1788);
$l2 = 1;
break 350;
} while (false);
do {
$t1789 = __loadI64($l5 + 12816);
$t1790 = ($t1789 < 1);
if ($t1790) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1791 = __loadI64($l5 + 12840);
$t1792 = ($t1791 < 1);
if ($t1792) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 10472) & 0xFFFFFFFF, $l3);
$l15 = ($l0 + 2177) & 0xFFFFFFFF;
$l6 = ($l0 + 2160) & 0xFFFFFFFF;
$l16 = ($l5 + 4135) & 0xFFFFFFFF;
$l10 = ($l5 + 12921) & 0xFFFFFFFF;
$l2 = (($l5 + 12896) & 0xFFFFFFFF) | 1;
$t1793 = __loadI64($l5 + 10480);
$l13 = $t1793;
$l9 = $l13;
$t1794 = __loadI32($l5 + 10472);
$l30 = $t1794;
$l3 = $l30;
break 183;
} while (false);
do {
$t1795 = __loadI64($l5 + 12816);
$t1796 = ($t1795 < 1);
if ($t1796) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1797 = __loadI64($l5 + 12840);
$t1798 = ($t1797 < 1);
if ($t1798) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 10496) & 0xFFFFFFFF, $l3, $l4);
$t1799 = __loadI328U($l5 + 10496);
$t1800 = ($t1799 !== 1);
if ($t1800) { break 338; }
$t1801 = __loadI64($l5 + 10520);
__storeI64($l0 + 2176, $t1801);
$t1802 = __loadI64($l5 + 10512);
__storeI64($l0 + 2168, $t1802);
$t1803 = __loadI64($l5 + 10504);
__storeI64($l0 + 2160, $t1803);
$l2 = 1;
break 348;
} while (false);
do {
$t1804 = __loadI64($l5 + 12840);
$t1805 = ($t1804 < 1);
if ($t1805) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t1806 = __loadI64($l5 + 12816);
$l8 = $t1806;
$t1807 = __loadI64($l5 + 12808);
$l3 = (int)(($l8 < -6917529027641081856));
$t1808 = ((($l3) ? ((__shru64($l8, 56)) & 31) : $t1807) !== 4);
if ($t1808) { break 182; }
$t1809 = __loadI32($l5 + 12800);
$t1810 = __loadI32((($l3) ? (($l5 + 12800) & 0xFFFFFFFF) : $t1809));
$t1811 = ($t1810 !== 1869903201);
if ($t1811) { break 182; }
do {
$t1812 = ($l8 < 1);
if ($t1812) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 2820, 0);
$l2 = 1;
break 347;
} while (false);
do {
$t1813 = __loadI64($l5 + 12840);
$t1814 = ($t1813 < 1);
if ($t1814) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8008, 0);
__storeI64($l5 + 8000, 12);
$l2 = 0;
__storeI32($l5 + 7996, 0);
__storeI32($l5 + 7992, 285850);
$t1815 = F58::run(($l5 + 7992) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t1815;
$t1816 = __loadI64($l5 + 12816);
$t1817 = ($t1816 >= 1);
if ($t1817) { break 182; }
break 183;
} while (false);
do {
$t1818 = __loadI64($l5 + 12816);
$t1819 = ($t1818 < 1);
if ($t1819) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t1820 = __loadI64($l5 + 12840);
$t1821 = ($t1820 < 1);
if ($t1821) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 2792) & 0xFFFFFFFF, $l3);
$t1822 = __loadI64($l5 + 2808);
__storeI64($l5 + 16288, $t1822);
$t1823 = __loadI64($l5 + 2800);
__storeI64($l5 + 16280, $t1823);
$t1824 = __loadI64($l5 + 2792);
__storeI64($l5 + 16272, $t1824);
F60::run(($l5 + 2768) & 0xFFFFFFFF, ($l5 + 16272) & 0xFFFFFFFF);
$t1825 = __loadI64($l5 + 2784);
$l8 = $t1825;
__storeI64($l5 + 16936, $l8);
$t1826 = __loadI64($l5 + 2776);
$l9 = $t1826;
__storeI64($l5 + 16928, $l9);
$t1827 = __loadI32($l5 + 2772);
__storeI32($l5 + 16924, $t1827);
$t1828 = __loadI32($l5 + 2768);
$l3 = $t1828;
__storeI32($l5 + 16920, $l3);
do {
do {
do {
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$l9 = ($l2) ? ((__shru64($l8, 56)) & 31) : $l9;
$t1829 = ($l9 !== 4);
if ($t1829) { break 1; }
$t1830 = __loadI32((($l2) ? (($l5 + 16920) & 0xFFFFFFFF) : $l3));
$t1831 = ($t1830 !== 1701736302);
if ($t1831) { break 1; }
$t1832 = ($l8 < 1);
if ($t1832) { break 2; }
F61::run(($l5 + 16920) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t1833 = ($l8 < 1);
if ($t1833) { break 1; }
F61::run(($l5 + 16920) & 0xFFFFFFFF);
} while (false);
$t1834 = ($l9 !== 0);
if ($t1834) { break 2; }
} while (false);
$l31 = 0;
$t1835 = __loadI64($l5 + 16288);
$t1836 = ($t1835 < 1);
if ($t1836) { break 2; }
F61::run(($l5 + 16272) & 0xFFFFFFFF);
break 2;
} while (false);
F64::run(($l5 + 17336) & 0xFFFFFFFF, ($l5 + 16272) & 0xFFFFFFFF);
do {
$t1837 = __loadI64($l5 + 16288);
$t1838 = ($t1837 < 1);
if ($t1838) { break 1; }
F61::run(($l5 + 16272) & 0xFFFFFFFF);
} while (false);
$l31 = ($l5 + 17921) & 0xFFFFFFFF;
$l32 = ((($l5 + 17832) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l33 = ($l5 + 17873) & 0xFFFFFFFF;
$l34 = ($l5 + 17866) & 0xFFFFFFFF;
$l16 = ($l5 + 15856) & 0xFFFFFFFF;
__storeI64($l5 + 16580, 0);
__storeI32($l5 + 16576, 309776);
__storeI64($l5 + 16588, 0);
__storeI32($l5 + 16596, 0);
$t1839 = __loadI64($l5 + 17352);
$l11 = $t1839;
$t1840 = __loadI64($l5 + 17344);
$l7 = $t1840;
$t1841 = __loadI32($l5 + 17336);
$l1 = $t1841;
$l8 = 0;
$l12 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1842 = ($l7 === $l8);
if ($t1842) { break 2; }
F60::run(($l5 + 2744) & 0xFFFFFFFF, $l3);
$t1843 = __loadI64($l5 + 2760);
$l9 = $t1843;
__storeI64($l5 + 17304, $l9);
$t1844 = __loadI64($l5 + 2752);
__storeI64($l5 + 17296, $t1844);
$t1845 = __loadI64($l5 + 2744);
__storeI64($l5 + 17288, $t1845);
__storeI64($l5 + 12912, 0);
__storeI64($l5 + 12904, 76);
__storeI32($l5 + 12900, 0);
__storeI32($l5 + 12896, 279526);
$t1846 = F58::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 17288) & 0xFFFFFFFF);
$l2 = $t1846;
do {
$t1847 = ($l9 < 1);
if ($t1847) { break 1; }
F61::run(($l5 + 17288) & 0xFFFFFFFF);
} while (false);
$t1848 = ($l2 < 7);
if ($t1848) { break 3; }
do {
$t1849 = __loadI64($l5 + 16592);
$l9 = $t1849;
$t1850 = __loadI64($l5 + 16584);
$t1851 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t1850) !== 0);
if ($t1851) { break 1; }
$t1852 = __loadI64($l3 + 16);
$l13 = $t1852;
__storeI64($l5 + 17504, $l13);
$t1853 = __loadI64($l3 + 8);
__storeI64($l5 + 17496, $t1853);
$t1854 = __loadI64($l3);
__storeI64($l5 + 17488, $t1854);
do {
do {
$t1855 = ($l13 > 0);
if ($t1855) { break 1; }
$t1856 = ($l13 !== -5764607523034234880);
if ($t1856) { break 2; }
} while (false);
F179::run(($l5 + 17488) & 0xFFFFFFFF);
$t1857 = __loadI64($l5 + 16592);
$l9 = $t1857;
} while (false);
do {
$t1858 = ($l9 < 1);
if ($t1858) { break 1; }
F61::run(($l5 + 16576) & 0xFFFFFFFF);
} while (false);
$t1859 = __loadI64($l5 + 17504);
__storeI64($l5 + 16592, $t1859);
$t1860 = __loadI64($l5 + 17496);
__storeI64($l5 + 16584, $t1860);
$t1861 = __loadI64($l5 + 17488);
__storeI64($l5 + 16576, $t1861);
} while (false);
$l8 = __add64($l8, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F69::run($l1, $l7, $l11);
do {
$t1862 = __loadI64($l5 + 16592);
$l8 = $t1862;
$t1863 = __loadI64($l5 + 16584);
$t1864 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1863) === 0);
if ($t1864) { break 1; }
F59::run(($l5 + 2720) & 0xFFFFFFFF, ($l5 + 16576) & 0xFFFFFFFF);
$t1865 = __loadI64($l5 + 2736);
$l8 = $t1865;
$t1866 = __loadI64($l5 + 2728);
$l9 = $t1866;
$t1867 = __loadI32($l5 + 2724);
$l3 = $t1867;
$t1868 = __loadI32($l5 + 2720);
$l2 = $t1868;
do {
$t1869 = __loadI64($l5 + 16592);
$t1870 = ($t1869 < 1);
if ($t1870) { break 1; }
F61::run(($l5 + 16576) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 16648, $l8);
__storeI64($l5 + 16640, $l9);
__storeI32($l5 + 16636, $l3);
__storeI32($l5 + 16632, $l2);
F60::run(($l5 + 2696) & 0xFFFFFFFF, ($l5 + 16632) & 0xFFFFFFFF);
__storeI64($l5 + 17792, 0);
__storeI64($l5 + 17784, 6);
__storeI32($l5 + 17780, 0);
__storeI32($l5 + 17776, 302493);
$t1871 = __loadI64($l5 + 2712);
$l8 = $t1871;
__storeI64($l5 + 18024, $l8);
$t1872 = __loadI64($l5 + 2704);
__storeI64($l5 + 18016, $t1872);
$t1873 = __loadI64($l5 + 2696);
__storeI64($l5 + 18008, $t1873);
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
$t1874 = F165::run(($l5 + 18008) & 0xFFFFFFFF, ($l5 + 17776) & 0xFFFFFFFF);
$t1875 = (($t1874 & 1) === 0);
if ($t1875) { break 1; }
__storeI64($l5 + 17768, 0);
__storeI64($l5 + 17760, 1);
__storeI32($l5 + 17756, 0);
__storeI32($l5 + 17752, 302356);
$t1876 = F76::run(($l5 + 18008) & 0xFFFFFFFF, ($l5 + 17752) & 0xFFFFFFFF);
$t1877 = (($t1876 & 1) === 0);
if ($t1877) { break 1; }
do {
$t1878 = ($l8 < 1);
if ($t1878) { break 1; }
F61::run(($l5 + 18008) & 0xFFFFFFFF);
} while (false);
$t1879 = __loadI64($l5 + 16648);
$l8 = $t1879;
$t1880 = __loadI64($l5 + 16640);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1880;
$l9 = __add64($l8, -1);
$t1881 = __ltu64($l8, $l9);
if ($t1881) { break 2; }
F78::run(($l5 + 2240) & 0xFFFFFFFF, ($l5 + 16632) & 0xFFFFFFFF, 6, $l9);
$t1882 = __loadI64($l5 + 2256);
$l7 = $t1882;
__storeI64($l5 + 18000, $l7);
$t1883 = __loadI64($l5 + 2248);
__storeI64($l5 + 17992, $t1883);
$t1884 = __loadI64($l5 + 2240);
__storeI64($l5 + 17984, $t1884);
do {
$t1885 = __loadI64($l5 + 16648);
$t1886 = ($t1885 < 1);
if ($t1886) { break 1; }
F61::run(($l5 + 16632) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 2216) & 0xFFFFFFFF, ($l5 + 17984) & 0xFFFFFFFF);
$t1887 = __loadI64($l5 + 2232);
$l8 = $t1887;
$t1888 = __loadI64($l5 + 2224);
$l9 = $t1888;
$t1889 = __loadI32($l5 + 2220);
$l3 = $t1889;
$t1890 = __loadI32($l5 + 2216);
$l2 = $t1890;
do {
$t1891 = ($l7 < 1);
if ($t1891) { break 1; }
F61::run(($l5 + 17984) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 16352, $l8);
__storeI64($l5 + 16344, $l9);
__storeI32($l5 + 16340, $l3);
__storeI32($l5 + 16336, $l2);
F60::run(($l5 + 2192) & 0xFFFFFFFF, ($l5 + 16336) & 0xFFFFFFFF);
__storeI64($l5 + 17968, 7);
__storeI32($l5 + 17964, 0);
__storeI32($l5 + 17960, 305667);
$t1892 = __loadI64($l5 + 2208);
$l7 = $t1892;
__storeI64($l5 + 16776, $l7);
$t1893 = __loadI64($l5 + 2200);
__storeI64($l5 + 16768, $t1893);
$t1894 = __loadI64($l5 + 2192);
__storeI64($l5 + 16760, $t1894);
__storeI64($l5 + 17976, 0);
F1507::run(($l5 + 2176) & 0xFFFFFFFF, ($l5 + 16760) & 0xFFFFFFFF, ($l5 + 17960) & 0xFFFFFFFF);
do {
do {
$t1895 = __loadI64($l5 + 2176);
$t1896 = ($t1895 !== 0);
if ($t1896) { break 1; }
$t1897 = __loadI64($l5 + 2184);
$l8 = $t1897;
$t1898 = ($l7 < 1);
if ($t1898) { break 2; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t1899 = ($l7 < 1);
if ($t1899) { break 1; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
} while (false);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9;
} while (false);
F78::run(($l5 + 2152) & 0xFFFFFFFF, ($l5 + 16336) & 0xFFFFFFFF, 0, $l8);
$t1900 = __loadI64($l5 + 2168);
$l9 = $t1900;
__storeI64($l5 + 17816, $l9);
$t1901 = __loadI64($l5 + 2160);
__storeI64($l5 + 17808, $t1901);
$t1902 = __loadI64($l5 + 2152);
__storeI64($l5 + 17800, $t1902);
F59::run(($l5 + 2128) & 0xFFFFFFFF, ($l5 + 17800) & 0xFFFFFFFF);
$t1903 = __loadI64($l5 + 2144);
$l7 = $t1903;
__storeI64($l5 + 16696, $l7);
$t1904 = __loadI64($l5 + 2136);
__storeI64($l5 + 16688, $t1904);
$t1905 = __loadI64($l5 + 2128);
__storeI64($l5 + 16680, $t1905);
do {
$t1906 = ($l9 < 1);
if ($t1906) { break 1; }
F61::run(($l5 + 17800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t1907 = __loadI64($l5 + 16352);
$l9 = $t1907;
$t1908 = __loadI64($l5 + 16344);
$l13 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t1908;
$t1909 = !__ltu64($l8, $l13);
if ($t1909) { break 1; }
F78::run(($l5 + 2104) & 0xFFFFFFFF, ($l5 + 16336) & 0xFFFFFFFF, __add64($l8, 7), $l13);
$t1910 = __loadI64($l5 + 2120);
$l8 = $t1910;
__storeI64($l5 + 17744, $l8);
$t1911 = __loadI64($l5 + 2112);
__storeI64($l5 + 17736, $t1911);
$t1912 = __loadI64($l5 + 2104);
__storeI64($l5 + 17728, $t1912);
do {
$t1913 = __loadI64($l5 + 16352);
$t1914 = ($t1913 < 1);
if ($t1914) { break 1; }
F61::run(($l5 + 16336) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 2080) & 0xFFFFFFFF, ($l5 + 17728) & 0xFFFFFFFF);
$t1915 = __loadI64($l5 + 2096);
$l9 = $t1915;
__storeI64($l5 + 17240, $l9);
$t1916 = __loadI64($l5 + 2088);
__storeI64($l5 + 17232, $t1916);
$t1917 = __loadI64($l5 + 2080);
__storeI64($l5 + 17224, $t1917);
do {
$t1918 = ($l8 < 1);
if ($t1918) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
F1111::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 17224) & 0xFFFFFFFF, $l4);
do {
$t1919 = ($l9 < 1);
if ($t1919) { break 1; }
F61::run(($l5 + 17224) & 0xFFFFFFFF);
} while (false);
$t1920 = __loadI328U($l5 + 12896);
$t1921 = $t1920;
if ($t1921) { break 3; }
__storeI64($l5 + 17711, 0);
__storeI64($l5 + 17704, 0);
break 2;
} while (false);
do {
$t1922 = ($l9 < 1);
if ($t1922) { break 1; }
F61::run(($l5 + 16336) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 17711, 0);
__storeI64($l5 + 17704, 0);
} while (false);
$l35 = -1.0;
$l19 = 0.0;
$l2 = 0;
$l1 = 0;
$l16 = 0;
$l6 = 0;
$l15 = 0;
$l30 = 0;
$l36 = 0;
$l37 = 0;
$l20 = 0.0;
$l38 = -1.0;
$l39 = -1.0;
$l40 = -1.0;
$l41 = 0;
break 2;
} while (false);
$t1923 = __loadI64($l5 + 12921);
__storeI64($l5 + 17704, $t1923);
$t1924 = __loadI64($l5 + 12928);
__storeI64($l5 + 17711, $t1924);
$t1925 = __loadI3216U($l5 + 12966);
$l37 = $t1925;
$t1926 = __loadI3216U($l5 + 12964);
$l36 = $t1926;
$t1927 = __loadI3216U($l5 + 12962);
$l30 = $t1927;
$t1928 = __loadI3216U($l5 + 12960);
$l15 = $t1928;
$t1929 = __loadI3216U($l5 + 12958);
$l6 = $t1929;
$t1930 = __loadI3216U($l5 + 12956);
$l16 = $t1930;
$t1931 = __loadI3216U($l5 + 12954);
$l1 = $t1931;
$t1932 = __loadI3216U($l5 + 12952);
$l2 = $t1932;
$t1933 = __loadF32($l5 + 12948);
$l40 = $t1933;
$t1934 = __loadF32($l5 + 12944);
$l39 = $t1934;
$t1935 = __loadF32($l5 + 12940);
$l38 = $t1935;
$t1936 = __loadF32($l5 + 12936);
$l35 = $t1936;
$t1937 = __loadF64($l5 + 12912);
$l20 = $t1937;
$t1938 = __loadF64($l5 + 12904);
$l19 = $t1938;
$t1939 = __loadI328U($l5 + 12920);
$l41 = $t1939;
} while (false);
F1805::run(($l5 + 17832) & 0xFFFFFFFF, ($l5 + 16680) & 0xFFFFFFFF, $l4);
do {
$t1940 = ($l7 < 1);
if ($t1940) { break 1; }
F61::run(($l5 + 16680) & 0xFFFFFFFF);
} while (false);
do {
$t1941 = __loadI328U($l5 + 17832);
$t1942 = ($t1941 === 1);
if ($t1942) { break 1; }
$l31 = 0;
break 15;
} while (false);
$t1943 = __loadI32($l34);
__storeI32($l5 + 17824, $t1943);
$t1944 = __loadI3216U($l34 + 4);
__storeI3216($l5 + 17828, $t1944);
$t1945 = __loadI64($l33);
__storeI64($l5 + 16496, $t1945);
$t1946 = __loadI64($l33 + 7);
__storeI64($l5 + 16503, $t1946);
$t1947 = __loadI32($l5 + 17844);
$l42 = $t1947;
$t1948 = __loadI64($l5 + 17848);
$l9 = $t1948;
$t1949 = __loadI64($l5 + 17856);
$l13 = $t1949;
$t1950 = __loadI328U($l5 + 17864);
$l33 = $t1950;
$t1951 = __loadI328U($l5 + 17865);
$l34 = $t1951;
$t1952 = __loadI328U($l5 + 17872);
$l3 = $t1952;
$t1953 = __loadI64($l5 + 17912);
$l8 = $t1953;
$t1954 = __loadI328U($l5 + 17920);
$l43 = $t1954;
$t1955 = __loadI32($l5 + 17840);
$l12 = $t1955;
$t1956 = __loadI64($l32 + 16);
__storeI64($l5 + 16527, $t1956);
$t1957 = __loadI64($l32 + 8);
__storeI64($l5 + 16519, $t1957);
$t1958 = __loadI64($l32);
__storeI64($l5 + 16511, $t1958);
$t1959 = __loadI64($l31 + 7);
__storeI64($l5 + 4159, $t1959);
$t1960 = __loadI64($l31);
__storeI64($l5 + 4152, $t1960);
$t1961 = __loadI64($l5 + 17711);
__storeI64($l5 + 17687, $t1961);
$t1962 = __loadI64($l5 + 17704);
__storeI64($l5 + 17680, $t1962);
$l32 = $l12 >> (8 & 31);
$l31 = 2;
$l4 = $l10;
$l10 = $l43;
break 16;
} while (false);
__storeI64($l5 + 17744, 0);
__storeI64($l5 + 17736, 7);
__storeI32($l5 + 17732, 0);
__storeI32($l5 + 17728, 302671);
do {
$t1963 = F165::run(($l5 + 18008) & 0xFFFFFFFF, ($l5 + 17728) & 0xFFFFFFFF);
$t1964 = (($t1963 & 1) === 0);
if ($t1964) { break 1; }
__storeI64($l5 + 17720, 0);
__storeI64($l5 + 17712, 1);
__storeI32($l5 + 17708, 0);
__storeI32($l5 + 17704, 302356);
$t1965 = F76::run(($l5 + 18008) & 0xFFFFFFFF, ($l5 + 17704) & 0xFFFFFFFF);
$t1966 = (($t1965 & 1) === 0);
if ($t1966) { break 1; }
do {
$t1967 = ($l8 < 1);
if ($t1967) { break 1; }
F61::run(($l5 + 18008) & 0xFFFFFFFF);
} while (false);
$t1968 = __loadI64($l5 + 16648);
$l8 = $t1968;
$t1969 = __loadI64($l5 + 16640);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1969;
$l9 = __add64($l8, -1);
$t1970 = __ltu64($l8, $l9);
if ($t1970) { break 3; }
F78::run(($l5 + 2400) & 0xFFFFFFFF, ($l5 + 16632) & 0xFFFFFFFF, 7, $l9);
$t1971 = __loadI64($l5 + 2416);
__storeI64($l5 + 17240, $t1971);
$t1972 = __loadI64($l5 + 2408);
__storeI64($l5 + 17232, $t1972);
$t1973 = __loadI64($l5 + 2400);
__storeI64($l5 + 17224, $t1973);
do {
$t1974 = __loadI64($l5 + 16648);
$t1975 = ($t1974 < 1);
if ($t1975) { break 1; }
F61::run(($l5 + 16632) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 2376) & 0xFFFFFFFF, ($l5 + 17224) & 0xFFFFFFFF);
$t1976 = __loadI64($l5 + 2392);
$l9 = $t1976;
$t1977 = __loadI64($l5 + 2384);
$l7 = $t1977;
$t1978 = __loadI32($l5 + 2380);
$l3 = $t1978;
$t1979 = __loadI32($l5 + 2376);
$l2 = $t1979;
do {
$t1980 = __loadI64($l5 + 17240);
$t1981 = ($t1980 < 1);
if ($t1981) { break 1; }
F61::run(($l5 + 17224) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 16352, $l9);
__storeI64($l5 + 16344, $l7);
__storeI32($l5 + 16340, $l3);
__storeI32($l5 + 16336, $l2);
F60::run(($l5 + 2352) & 0xFFFFFFFF, ($l5 + 16336) & 0xFFFFFFFF);
__storeI64($l5 + 18000, 0);
__storeI64($l5 + 17992, 3);
__storeI32($l5 + 17988, 0);
__storeI32($l5 + 17984, 304462);
$t1982 = __loadI64($l5 + 2368);
$l11 = $t1982;
__storeI64($l5 + 16776, $l11);
$t1983 = __loadI64($l5 + 2360);
__storeI64($l5 + 16768, $t1983);
$t1984 = __loadI64($l5 + 2352);
__storeI64($l5 + 16760, $t1984);
$l8 = 0;
do {
$t1985 = F165::run(($l5 + 16760) & 0xFFFFFFFF, ($l5 + 17984) & 0xFFFFFFFF);
$t1986 = $t1985 & 1;
if ($t1986) { break 1; }
__storeI64($l5 + 17976, 0);
__storeI64($l5 + 17968, 4);
__storeI32($l5 + 17964, 0);
__storeI32($l5 + 17960, 304461);
F1507::run(($l5 + 2336) & 0xFFFFFFFF, ($l5 + 16760) & 0xFFFFFFFF, ($l5 + 17960) & 0xFFFFFFFF);
do {
$t1987 = __loadI64($l5 + 2336);
$t1988 = (((int)(($t1987 === 0))) === 0);
if ($t1988) { break 1; }
$t1989 = __loadI64($l5 + 2344);
$l8 = $t1989;
break 2;
} while (false);
$l8 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l7;
} while (false);
F78::run(($l5 + 2312) & 0xFFFFFFFF, ($l5 + 16336) & 0xFFFFFFFF, 0, $l8);
$t1990 = __loadI64($l5 + 2328);
$l9 = $t1990;
__storeI64($l5 + 17816, $l9);
$t1991 = __loadI64($l5 + 2320);
__storeI64($l5 + 17808, $t1991);
$t1992 = __loadI64($l5 + 2312);
__storeI64($l5 + 17800, $t1992);
F59::run(($l5 + 2288) & 0xFFFFFFFF, ($l5 + 17800) & 0xFFFFFFFF);
$t1993 = __loadI64($l5 + 2304);
$l7 = $t1993;
__storeI64($l5 + 16696, $l7);
$t1994 = __loadI64($l5 + 2296);
__storeI64($l5 + 16688, $t1994);
$t1995 = __loadI64($l5 + 2288);
__storeI64($l5 + 16680, $t1995);
do {
$t1996 = ($l9 < 1);
if ($t1996) { break 1; }
F61::run(($l5 + 17800) & 0xFFFFFFFF);
} while (false);
F1087::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 16680) & 0xFFFFFFFF, $l4);
do {
$t1997 = ($l7 < 1);
if ($t1997) { break 1; }
F61::run(($l5 + 16680) & 0xFFFFFFFF);
} while (false);
$l12 = 1;
do {
do {
$t1998 = __loadI328U($l5 + 12896);
$t1999 = ($t1998 === 1);
if ($t1999) { break 1; }
break 2;
} while (false);
$t2000 = __loadI32($l5 + 12930);
__storeI32($l5 + 17824, $t2000);
$t2001 = __loadI3216U($l5 + 12934);
__storeI3216($l5 + 17828, $t2001);
$t2002 = __loadI3216U($l5 + 12905);
$t2003 = __loadI328U((($l5 + 12907) & 0xFFFFFFFF));
$l32 = $t2002 | (($t2003 << (16 & 31)) & 0xFFFFFFFF);
$t2004 = __loadI328U($l5 + 12929);
$l34 = $t2004;
$t2005 = __loadI328U($l5 + 12928);
$l33 = $t2005;
$t2006 = __loadI64($l5 + 12920);
$l13 = $t2006;
$t2007 = __loadI64($l5 + 12912);
$l9 = $t2007;
$t2008 = __loadI32($l5 + 12908);
$l42 = $t2008;
$t2009 = __loadI328U($l5 + 12904);
$l12 = $t2009;
} while (false);
do {
do {
do {
do {
do {
$t2010 = __loadI64($l5 + 16352);
$l7 = $t2010;
$t2011 = __loadI64($l5 + 16344);
$t2012 = !__ltu64($l8, ((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t2011));
if ($t2012) { break 1; }
$t2013 = (((int)(($l8 === 0))) === 0);
if ($t2013) { break 2; }
__storeI64($l5 + 17696, 0);
$l7 = 3;
__storeI64($l5 + 17688, 3);
__storeI32($l5 + 17684, 0);
__storeI32($l5 + 17680, 304462);
$t2014 = F165::run(($l5 + 16760) & 0xFFFFFFFF, ($l5 + 17680) & 0xFFFFFFFF);
$l3 = $t2014;
do {
$t2015 = ($l11 < 1);
if ($t2015) { break 1; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
} while (false);
$t2016 = (($l3 & 1) === 0);
if ($t2016) { break 3; }
break 4;
} while (false);
do {
$t2017 = ($l11 < 1);
if ($t2017) { break 1; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
$t2018 = __loadI64($l5 + 16352);
$l7 = $t2018;
} while (false);
do {
$t2019 = ($l7 < 1);
if ($t2019) { break 1; }
F61::run(($l5 + 16336) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 15872, 2);
__storeI64($l5 + 15840, 4632233691727265792);
__storeI64($l5 + 15832, 0);
__storeI328($l5 + 15848, 2);
__storeI64($l5 + 15864, 4632233691727265792);
__storeI64($l5 + 15856, 0);
break 4;
} while (false);
$t2020 = ($l11 < 1);
if ($t2020) { break 1; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
} while (false);
$l7 = __add64($l8, 4);
} while (false);
$t2021 = __loadI64($l5 + 16352);
$l8 = $t2021;
$t2022 = __loadI64($l5 + 16344);
F78::run(($l5 + 2264) & 0xFFFFFFFF, ($l5 + 16336) & 0xFFFFFFFF, $l7, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t2022);
$t2023 = __loadI64($l5 + 2280);
$l8 = $t2023;
__storeI64($l5 + 17672, $l8);
$t2024 = __loadI64($l5 + 2272);
__storeI64($l5 + 17664, $t2024);
$t2025 = __loadI64($l5 + 2264);
__storeI64($l5 + 17656, $t2025);
do {
$t2026 = __loadI64($l5 + 16352);
$t2027 = ($t2026 < 1);
if ($t2027) { break 1; }
F61::run(($l5 + 16336) & 0xFFFFFFFF);
} while (false);
F1623::run(($l5 + 15832) & 0xFFFFFFFF, ($l5 + 17656) & 0xFFFFFFFF, $l4, 50.0);
$t2028 = ($l8 < 1);
if ($t2028) { break 1; }
F61::run(($l5 + 17656) & 0xFFFFFFFF);
} while (false);
$t2029 = __loadI64($l5 + 15833);
__storeI64($l5 + 16496, $t2029);
$t2030 = __loadI64($l5 + 15841);
__storeI64($l5 + 16504, $t2030);
$t2031 = __loadI64($l5 + 15848);
__storeI64($l5 + 16511, $t2031);
$t2032 = __loadI64($l16);
__storeI64($l5 + 16519, $t2032);
$t2033 = __loadI64($l16 + 8);
__storeI64($l5 + 16527, $t2033);
$l31 = 3;
$t2034 = __loadI64($l5 + 15872);
$l8 = $t2034;
$t2035 = __loadI328U($l5 + 15832);
$l3 = $t2035;
break 16;
} while (false);
__storeI64($l5 + 17696, 0);
__storeI64($l5 + 17688, 8);
__storeI32($l5 + 17684, 0);
__storeI32($l5 + 17680, 302662);
do {
$t2036 = F165::run(($l5 + 18008) & 0xFFFFFFFF, ($l5 + 17680) & 0xFFFFFFFF);
$t2037 = (($t2036 & 1) === 0);
if ($t2037) { break 1; }
__storeI64($l5 + 17672, 0);
__storeI64($l5 + 17664, 1);
__storeI32($l5 + 17660, 0);
__storeI32($l5 + 17656, 302356);
$t2038 = F76::run(($l5 + 18008) & 0xFFFFFFFF, ($l5 + 17656) & 0xFFFFFFFF);
$t2039 = (($t2038 & 1) === 0);
if ($t2039) { break 1; }
do {
$t2040 = ($l8 < 1);
if ($t2040) { break 1; }
F61::run(($l5 + 18008) & 0xFFFFFFFF);
} while (false);
$t2041 = __loadI64($l5 + 16648);
$l8 = $t2041;
$t2042 = __loadI64($l5 + 16640);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t2042;
$l9 = __add64($l8, -1);
$t2043 = __ltu64($l8, $l9);
if ($t2043) { break 4; }
F78::run(($l5 + 2560) & 0xFFFFFFFF, ($l5 + 16632) & 0xFFFFFFFF, 8, $l9);
$t2044 = __loadI64($l5 + 2576);
__storeI64($l5 + 17648, $t2044);
$t2045 = __loadI64($l5 + 2568);
__storeI64($l5 + 17640, $t2045);
$t2046 = __loadI64($l5 + 2560);
__storeI64($l5 + 17632, $t2046);
do {
$t2047 = __loadI64($l5 + 16648);
$t2048 = ($t2047 < 1);
if ($t2048) { break 1; }
F61::run(($l5 + 16632) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 2536) & 0xFFFFFFFF, ($l5 + 17632) & 0xFFFFFFFF);
$t2049 = __loadI64($l5 + 2552);
$l8 = $t2049;
$t2050 = __loadI64($l5 + 2544);
$l9 = $t2050;
$t2051 = __loadI32($l5 + 2540);
$l3 = $t2051;
$t2052 = __loadI32($l5 + 2536);
$l2 = $t2052;
do {
$t2053 = __loadI64($l5 + 17648);
$t2054 = ($t2053 < 1);
if ($t2054) { break 1; }
F61::run(($l5 + 17632) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 18000, $l8);
__storeI64($l5 + 17992, $l9);
__storeI32($l5 + 17988, $l3);
__storeI32($l5 + 17984, $l2);
F60::run(($l5 + 2512) & 0xFFFFFFFF, ($l5 + 17984) & 0xFFFFFFFF);
__storeI64($l5 + 17624, 0);
__storeI64($l5 + 17616, 3);
__storeI32($l5 + 17612, 0);
__storeI32($l5 + 17608, 304462);
$t2055 = __loadI64($l5 + 2528);
$l7 = $t2055;
__storeI64($l5 + 17976, $l7);
$t2056 = __loadI64($l5 + 2520);
__storeI64($l5 + 17968, $t2056);
$t2057 = __loadI64($l5 + 2512);
__storeI64($l5 + 17960, $t2057);
$l8 = 0;
do {
$t2058 = F165::run(($l5 + 17960) & 0xFFFFFFFF, ($l5 + 17608) & 0xFFFFFFFF);
$t2059 = $t2058 & 1;
if ($t2059) { break 1; }
__storeI64($l5 + 17600, 0);
__storeI64($l5 + 17592, 4);
__storeI32($l5 + 17588, 0);
__storeI32($l5 + 17584, 304461);
F1507::run(($l5 + 2496) & 0xFFFFFFFF, ($l5 + 17960) & 0xFFFFFFFF, ($l5 + 17584) & 0xFFFFFFFF);
do {
$t2060 = __loadI64($l5 + 2496);
$t2061 = (((int)(($t2060 === 0))) === 0);
if ($t2061) { break 1; }
$t2062 = __loadI64($l5 + 2504);
$l8 = $t2062;
break 2;
} while (false);
$t2063 = __loadI64($l5 + 18000);
$l8 = $t2063;
$t2064 = __loadI64($l5 + 17992);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t2064;
} while (false);
F78::run(($l5 + 2472) & 0xFFFFFFFF, ($l5 + 17984) & 0xFFFFFFFF, 0, $l8);
$t2065 = __loadI64($l5 + 2488);
__storeI64($l5 + 17576, $t2065);
$t2066 = __loadI64($l5 + 2480);
__storeI64($l5 + 17568, $t2066);
$t2067 = __loadI64($l5 + 2472);
__storeI64($l5 + 17560, $t2067);
F59::run(($l5 + 2448) & 0xFFFFFFFF, ($l5 + 17560) & 0xFFFFFFFF);
$t2068 = __loadI64($l5 + 2464);
$l9 = $t2068;
__storeI64($l5 + 17816, $l9);
$t2069 = __loadI64($l5 + 2456);
__storeI64($l5 + 17808, $t2069);
$t2070 = __loadI64($l5 + 2448);
__storeI64($l5 + 17800, $t2070);
do {
$t2071 = __loadI64($l5 + 17576);
$t2072 = ($t2071 < 1);
if ($t2072) { break 1; }
F61::run(($l5 + 17560) & 0xFFFFFFFF);
$t2073 = __loadI64($l5 + 17816);
$l9 = $t2073;
} while (false);
F64::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 17800) & 0xFFFFFFFF);
do {
$t2074 = ($l9 < 1);
if ($t2074) { break 1; }
F61::run(($l5 + 17800) & 0xFFFFFFFF);
} while (false);
$t2075 = __loadI64($l5 + 12912);
$l13 = $t2075;
$t2076 = __loadI32($l5 + 12896);
$l2 = $t2076;
$l3 = 1;
$l12 = 1;
$t2077 = __loadI64($l5 + 12904);
$l9 = $t2077;
$l1 = (int)(($l9 === 0));
$t2078 = $l1;
if ($t2078) { break 5; }
F1087::run(($l5 + 16336) & 0xFFFFFFFF, $l2, $l4);
$l12 = 1;
do {
$t2079 = __loadI328U($l5 + 16336);
$t2080 = ($t2079 !== 1);
if ($t2080) { break 1; }
$t2081 = __loadI64($l5 + 16345);
__storeI64($l5 + 16680, $t2081);
$t2082 = __loadI64($l5 + 16353);
__storeI64($l5 + 16688, $t2082);
$t2083 = __loadI64($l5 + 16361);
__storeI64($l5 + 16696, $t2083);
$t2084 = __loadI64($l5 + 16368);
__storeI64($l5 + 16703, $t2084);
$t2085 = __loadI328U($l5 + 16344);
$l12 = $t2085;
} while (false);
$t2086 = ($l9 === 1);
if ($t2086) { break 5; }
F1087::run(($l5 + 16760) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l4);
F69::run($l2, $l9, $l13);
$l3 = 1;
$t2087 = __loadI328U($l5 + 16760);
$t2088 = ($t2087 === 0);
if ($t2088) { break 10; }
$l2 = ($l5 + 16769) & 0xFFFFFFFF;
$t2089 = __loadI328U($l5 + 16768);
$l16 = $t2089;
break 9;
} while (false);
__storeI64($l5 + 17816, 0);
__storeI64($l5 + 17808, 8);
__storeI32($l5 + 17804, 0);
__storeI32($l5 + 17800, 302561);
do {
do {
$t2090 = F165::run(($l5 + 18008) & 0xFFFFFFFF, ($l5 + 17800) & 0xFFFFFFFF);
$t2091 = (($t2090 & 1) === 0);
if ($t2091) { break 1; }
__storeI64($l5 + 17648, 0);
__storeI32($l5 + 17636, 0);
__storeI32($l5 + 17632, 302356);
__storeI64($l5 + 17640, 1);
$t2092 = F76::run(($l5 + 18008) & 0xFFFFFFFF, ($l5 + 17632) & 0xFFFFFFFF);
$l3 = $t2092;
do {
$t2093 = ($l8 < 1);
if ($t2093) { break 1; }
F61::run(($l5 + 18008) & 0xFFFFFFFF);
} while (false);
$t2094 = $l3 & 1;
if ($t2094) { break 2; }
$l31 = 0;
$t2095 = __loadI64($l5 + 16648);
$t2096 = ($t2095 < 1);
if ($t2096) { break 15; }
F61::run(($l5 + 16632) & 0xFFFFFFFF);
break 15;
} while (false);
do {
$t2097 = ($l8 < 1);
if ($t2097) { break 1; }
F61::run(($l5 + 18008) & 0xFFFFFFFF);
} while (false);
$l31 = 0;
$t2098 = __loadI64($l5 + 16648);
$t2099 = ($t2098 < 1);
if ($t2099) { break 14; }
F61::run(($l5 + 16632) & 0xFFFFFFFF);
break 14;
} while (false);
$t2100 = __loadI64($l5 + 16648);
$l8 = $t2100;
$t2101 = __loadI64($l5 + 16640);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t2101;
$l9 = __add64($l8, -1);
$t2102 = __ltu64($l8, $l9);
if ($t2102) { break 5; }
F78::run(($l5 + 2672) & 0xFFFFFFFF, ($l5 + 16632) & 0xFFFFFFFF, 8, $l9);
$t2103 = __loadI64($l5 + 2688);
__storeI64($l5 + 17624, $t2103);
$t2104 = __loadI64($l5 + 2680);
__storeI64($l5 + 17616, $t2104);
$t2105 = __loadI64($l5 + 2672);
__storeI64($l5 + 17608, $t2105);
do {
$t2106 = __loadI64($l5 + 16648);
$t2107 = ($t2106 < 1);
if ($t2107) { break 1; }
F61::run(($l5 + 16632) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 2648) & 0xFFFFFFFF, ($l5 + 17608) & 0xFFFFFFFF);
$t2108 = __loadI64($l5 + 2664);
__storeI64($l5 + 16696, $t2108);
$t2109 = __loadI64($l5 + 2656);
__storeI64($l5 + 16688, $t2109);
$t2110 = __loadI64($l5 + 2648);
__storeI64($l5 + 16680, $t2110);
do {
$t2111 = __loadI64($l5 + 17624);
$t2112 = ($t2111 < 1);
if ($t2112) { break 1; }
F61::run(($l5 + 17608) & 0xFFFFFFFF);
} while (false);
F687::run(($l5 + 17224) & 0xFFFFFFFF, ($l5 + 16680) & 0xFFFFFFFF, 44);
do {
$t2113 = __loadI64($l5 + 16696);
$t2114 = ($t2113 < 1);
if ($t2114) { break 1; }
F61::run(($l5 + 16680) & 0xFFFFFFFF);
} while (false);
$l12 = 0;
$l9 = 0;
$t2115 = __loadI32($l5 + 17224);
$l16 = $t2115;
$l8 = 0;
$l33 = 0;
do {
$t2116 = __loadI64($l5 + 17232);
$l14 = $t2116;
$t2117 = ($l14 === 0);
if ($t2117) { break 1; }
F59::run(($l5 + 2624) & 0xFFFFFFFF, $l16);
$t2118 = __loadI64($l5 + 2640);
$l8 = $t2118;
__storeI64($l5 + 17600, $l8);
$t2119 = __loadI64($l5 + 2632);
__storeI64($l5 + 17592, $t2119);
$t2120 = __loadI64($l5 + 2624);
__storeI64($l5 + 17584, $t2120);
F60::run(($l5 + 2600) & 0xFFFFFFFF, ($l5 + 17584) & 0xFFFFFFFF);
$t2121 = __loadI64($l5 + 2616);
$l7 = $t2121;
$t2122 = __loadI64($l5 + 2608);
$l13 = $t2122;
$t2123 = __loadI32($l5 + 2604);
$l2 = $t2123;
$t2124 = __loadI32($l5 + 2600);
$l3 = $t2124;
do {
$t2125 = ($l8 < 1);
if ($t2125) { break 1; }
F61::run(($l5 + 17584) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 17988, $l2);
__storeI32($l5 + 17984, $l3);
__storeI64($l5 + 18000, $l7);
__storeI64($l5 + 17992, $l13);
$l8 = 0;
do {
do {
do {
$l2 = (int)(($l7 < -6917529027641081856));
$t2126 = ((($l2) ? ((__shru64($l7, 56)) & 31) : $l13) !== 7);
if ($t2126) { break 1; }
$l3 = ($l2) ? (($l5 + 17984) & 0xFFFFFFFF) : $l3;
$t2127 = F20::run($l3, 272172, 7);
$t2128 = ($t2127 === 0);
if ($t2128) { break 2; }
$t2129 = F20::run($l3, 267035, 7);
$l8 = ((int)(($t2129 === 0)));
} while (false);
$l33 = 0;
$t2130 = ($l7 >= 1);
if ($t2130) { break 2; }
break 3;
} while (false);
$l8 = 1;
$l33 = 1;
$t2131 = ($l7 < 1);
if ($t2131) { break 2; }
} while (false);
F61::run(($l5 + 17984) & 0xFFFFFFFF);
} while (false);
$l11 = (__ltu64($l14, $l8)) ? $l8 : $l14;
$l6 = ((($l5 + 12896) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l15 = ((($l5 + 16496) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l3 = (($l5 + 16336) & 0xFFFFFFFF) | 1;
$l30 = ((($l5 + 16760) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l16 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2132 = ($l11 === $l8);
if ($t2132) { break 2; }
F64::run(($l5 + 17960) & 0xFFFFFFFF, $l2);
$l8 = __add64($l8, 1);
do {
do {
do {
$t2133 = __loadI64($l5 + 17968);
$l7 = $t2133;
$t2134 = !__ltu64(1, $l7);
if ($t2134) { break 1; }
$t2135 = __loadI32($l5 + 17960);
$l1 = $t2135;
$t2136 = __loadF64($l4);
$l19 = $t2136;
$t2137 = __loadF64($l4 + 8);
$l20 = $t2137;
$t2138 = __loadF64($l4 + 16);
$l21 = $t2138;
$t2139 = __loadF64($l4 + 24);
$l23 = $t2139;
F74::run(($l5 + 16336) & 0xFFFFFFFF, $l1, $l19, $l20, $l21, $l23);
$t2140 = __loadI64($l3);
__storeI64($l5 + 16760, $t2140);
$t2141 = __loadI64($l3 + 8);
__storeI64($l5 + 16768, $t2141);
$t2142 = __loadI64($l3 + 16);
__storeI64($l5 + 16776, $t2142);
$t2143 = __loadI64($l3 + 23);
__storeI64($l5 + 16783, $t2143);
$t2144 = __loadI328U($l5 + 16336);
$t2145 = ($t2144 !== 1);
if ($t2145) { break 2; }
F74::run(($l5 + 16336) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l19, $l20, $l21, $l23);
$t2146 = __loadI64($l5 + 17976);
F69::run($l1, $l7, $t2146);
$t2147 = __loadI64($l3);
__storeI64($l5 + 16496, $t2147);
$t2148 = __loadI64($l3 + 8);
__storeI64($l5 + 16504, $t2148);
$t2149 = __loadI64($l3 + 16);
__storeI64($l5 + 16512, $t2149);
$t2150 = __loadI64($l3 + 23);
__storeI64($l5 + 16519, $t2150);
$t2151 = __loadI328U($l5 + 16336);
$t2152 = ($t2151 !== 1);
if ($t2152) { break 3; }
$t2153 = __loadI64($l15 + 16);
__storeI64($l6 + 16, $t2153);
$t2154 = __loadI64($l15 + 8);
__storeI64($l6 + 8, $t2154);
$t2155 = __loadI64($l15);
__storeI64($l6, $t2155);
$t2156 = __loadI64($l30);
__storeI64($l5 + 12896, $t2156);
$t2157 = __loadI64($l30 + 8);
__storeI64($l5 + 12904, $t2157);
$t2158 = __loadI64($l30 + 16);
__storeI64($l5 + 12912, $t2158);
do {
$t2159 = __ltu64($l9, $l13);
if ($t2159) { break 1; }
$t2160 = ($l9 === -1);
if ($t2160) { break 13; }
F68::run(($l5 + 2584) & 0xFFFFFFFF, $l12, $l9, $l13, 48, 3310737105);
$t2161 = __loadI32($l5 + 2584);
$l12 = $t2161;
$t2162 = __loadI64($l5 + 2592);
$l13 = $t2162;
} while (false);
__copy($__bloodpdfEngineM, ($l12 + (__mul32((($l9 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, ($l5 + 12896) & 0xFFFFFFFF, 48);
$l9 = __add64($l9, 1);
continue 6;
} while (false);
$t2163 = __loadI32($l5 + 17960);
$l1 = $t2163;
} while (false);
$t2164 = __loadI64($l5 + 17976);
F69::run($l1, $l7, $t2164);
} while (false);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t2165 = __loadI64($l5 + 17240);
F69::run($l16, $l14, $t2165);
$t2166 = __ltu64(2, $l9);
if ($t2166) { break 7; }
$l31 = 0;
$t2167 = ($l13 === 0);
if ($t2167) { break 13; }
F70::run($l12);
break 13;
} while (false);
F38::run(1655368552, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1655368552, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1655368552, 238);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l2, $l9, $l13);
$l2 = ($l5 + 16680) & 0xFFFFFFFF;
$l16 = $l12;
$t2168 = ($l1 === 0);
if ($t2168) { break 4; }
break 5;
} while (false);
F38::run(1655368552, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1655368552, 444);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = $l12 >> (8 & 31);
$l31 = 5;
$l42 = 0;
$l34 = $l10;
break 8;
} while (false);
$t2169 = __loadI64($l2 + 23);
__storeI64($l5 + 17247, $t2169);
$t2170 = __loadI64($l2 + 16);
__storeI64($l5 + 17240, $t2170);
$t2171 = __loadI64($l2 + 8);
__storeI64($l5 + 17232, $t2171);
$t2172 = __loadI64($l2);
__storeI64($l5 + 17224, $t2172);
$l3 = $l16;
} while (false);
do {
do {
do {
do {
do {
$t2173 = __loadI64($l5 + 18000);
$l9 = $t2173;
$t2174 = __loadI64($l5 + 17992);
$t2175 = !__ltu64($l8, ((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t2174));
if ($t2175) { break 1; }
$t2176 = (((int)(($l8 === 0))) === 0);
if ($t2176) { break 2; }
__storeI64($l5 + 17552, 0);
$l9 = 3;
__storeI64($l5 + 17544, 3);
__storeI32($l5 + 17540, 0);
__storeI32($l5 + 17536, 304462);
$t2177 = F165::run(($l5 + 17960) & 0xFFFFFFFF, ($l5 + 17536) & 0xFFFFFFFF);
$l2 = $t2177;
do {
$t2178 = ($l7 < 1);
if ($t2178) { break 1; }
F61::run(($l5 + 17960) & 0xFFFFFFFF);
} while (false);
$t2179 = (($l2 & 1) === 0);
if ($t2179) { break 3; }
break 4;
} while (false);
do {
$t2180 = ($l7 < 1);
if ($t2180) { break 1; }
F61::run(($l5 + 17960) & 0xFFFFFFFF);
$t2181 = __loadI64($l5 + 18000);
$l9 = $t2181;
} while (false);
do {
$t2182 = ($l9 < 1);
if ($t2182) { break 1; }
F61::run(($l5 + 17984) & 0xFFFFFFFF);
} while (false);
__storeI328($l5 + 12936, 2);
__storeI64($l5 + 12904, 4632233691727265792);
__storeI64($l5 + 12896, 0);
__storeI328($l5 + 12912, 2);
__storeI64($l5 + 12928, 4632233691727265792);
__storeI64($l5 + 12920, 0);
break 4;
} while (false);
$t2183 = ($l7 < 1);
if ($t2183) { break 1; }
F61::run(($l5 + 17960) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l8, 4);
} while (false);
$t2184 = __loadI64($l5 + 18000);
$l8 = $t2184;
$t2185 = __loadI64($l5 + 17992);
F78::run(($l5 + 2424) & 0xFFFFFFFF, ($l5 + 17984) & 0xFFFFFFFF, $l9, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t2185);
$t2186 = __loadI64($l5 + 2440);
$l8 = $t2186;
__storeI64($l5 + 17528, $l8);
$t2187 = __loadI64($l5 + 2432);
__storeI64($l5 + 17520, $t2187);
$t2188 = __loadI64($l5 + 2424);
__storeI64($l5 + 17512, $t2188);
do {
$t2189 = __loadI64($l5 + 18000);
$t2190 = ($t2189 < 1);
if ($t2190) { break 1; }
F61::run(($l5 + 17984) & 0xFFFFFFFF);
} while (false);
F1623::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 17512) & 0xFFFFFFFF, $l4, 50.0);
$t2191 = ($l8 < 1);
if ($t2191) { break 1; }
F61::run(($l5 + 17512) & 0xFFFFFFFF);
} while (false);
$t2192 = __loadI32($l5 + 16705);
__storeI32($l5 + 17824, $t2192);
$t2193 = __loadI3216U($l5 + 16709);
__storeI3216($l5 + 17828, $t2193);
$t2194 = __loadI64($l5 + 17224);
__storeI64($l5 + 16496, $t2194);
$t2195 = __loadI64($l5 + 17232);
__storeI64($l5 + 16504, $t2195);
$t2196 = __loadI64($l5 + 17240);
__storeI64($l5 + 16512, $t2196);
$t2197 = __loadI64($l5 + 17247);
__storeI64($l5 + 16519, $t2197);
$t2198 = __loadI328U($l5 + 16704);
$l34 = $t2198;
$t2199 = __loadI328U($l5 + 16703);
$l33 = $t2199;
$t2200 = __loadI64($l5 + 16695);
$l13 = $t2200;
$t2201 = __loadI64($l5 + 16687);
$l9 = $t2201;
$t2202 = __loadI32($l5 + 16683);
$l42 = $t2202;
$t2203 = __loadI3216U($l5 + 16680);
$l2 = $t2203;
$t2204 = __loadI328U($l5 + 16682);
$l1 = $t2204;
$t2205 = __loadI64($l5 + 12896);
__storeI64($l5 + 16527, $t2205);
$t2206 = __loadI32($l5 + 12913);
__storeI32($l5 + 4152, $t2206);
$t2207 = __loadI32($l5 + 12916);
__storeI32($l5 + 4155, $t2207);
$t2208 = __loadI64($l5 + 12920);
__storeI64($l5 + 4159, $t2208);
$l32 = $l2 | (($l1 << (16 & 31)) & 0xFFFFFFFF);
$l31 = 4;
$t2209 = __loadF64($l5 + 12936);
$l20 = $t2209;
$t2210 = __loadF64($l5 + 12928);
$l19 = $t2210;
$t2211 = __loadI64($l5 + 12904);
$l8 = $t2211;
$l41 = $l10;
$t2212 = __loadI328U($l5 + 12912);
$l10 = $t2212;
break 6;
} while (false);
do {
$t2213 = ($l8 < 1);
if ($t2213) { break 1; }
F61::run(($l5 + 16576) & 0xFFFFFFFF);
} while (false);
$l31 = $l12 & 1;
$l12 = $l10;
break 4;
} while (false);
$l8 = __add64($l8, 1);
$l10 = ((__shru64(50462976, ((($l2 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
}
} while (false);
} while (false);
} while (false);
$t2214 = __loadI328U($l0);
$t2215 = ($t2214 === 5);
if ($t2215) { break 183; }
break 184;
} while (false);
do {
$t2216 = __loadI64($l5 + 12816);
$t2217 = ($t2216 < 1);
if ($t2217) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2218 = __loadI64($l5 + 12840);
$t2219 = ($t2218 < 1);
if ($t2219) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1623::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4, 50.0);
$t2220 = __loadI64($l5 + 12912);
__storeI64($l5 + 4184, $t2220);
$t2221 = __loadI64($l5 + 12904);
__storeI64($l5 + 4176, $t2221);
$t2222 = __loadI64($l5 + 12896);
__storeI64($l5 + 4168, $t2222);
$t2223 = __loadI64($l5 + 12920);
__storeI64($l5 + 4192, $t2223);
$t2224 = __loadI64($l5 + 12928);
__storeI64($l5 + 4200, $t2224);
$t2225 = __loadI64($l5 + 12936);
__storeI64($l5 + 4208, $t2225);
__copy($__bloodpdfEngineM, ($l0 + 1008) & 0xFFFFFFFF, ($l5 + 4168) & 0xFFFFFFFF, 48);
$l2 = 1;
break 344;
} while (false);
do {
$t2226 = __loadI64($l5 + 12840);
$t2227 = ($t2226 < 1);
if ($t2227) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8032, 0);
__storeI64($l5 + 8024, 36);
$l2 = 0;
__storeI32($l5 + 8020, 0);
__storeI32($l5 + 8016, 286195);
$t2228 = F58::run(($l5 + 8016) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2228;
$t2229 = __loadI64($l5 + 12816);
$t2230 = ($t2229 >= 1);
if ($t2230) { break 183; }
break 184;
} while (false);
do {
$t2231 = __loadI64($l5 + 12840);
$t2232 = ($t2231 < 1);
if ($t2232) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2233 = __loadI64($l5 + 12816);
$l8 = $t2233;
$t2234 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$t2235 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t2234) === 4);
if ($t2235) { break 184; }
break 185;
} while (false);
do {
$t2236 = __loadI64($l5 + 12816);
$t2237 = ($t2236 < 1);
if ($t2237) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2238 = __loadI64($l5 + 12840);
$t2239 = ($t2238 < 1);
if ($t2239) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F80::run(($l5 + 2016) & 0xFFFFFFFF, $l3, $l4);
$t2240 = __loadI64($l5 + 2016);
$t2241 = ($t2240 !== 1);
if ($t2241) { break 331; }
$t2242 = __loadI64($l5 + 2024);
__storeI64($l0 + 2744, $t2242);
$l2 = 1;
break 341;
} while (false);
do {
$t2243 = __loadI64($l5 + 12816);
$t2244 = ($t2243 < 1);
if ($t2244) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2245 = __loadI64($l5 + 12840);
$t2246 = ($t2245 < 1);
if ($t2246) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2247 = __loadI32($l0 + 2844);
$t2248 = F67::run($l3, $t2247);
$l8 = $t2248;
$t2249 = (($l8 & 255) !== 1);
if ($t2249) { break 330; }
__storeI328($l0 + 2598, 1);
__storeI6432($l0 + 2592, __shru64($l8, 8));
$l2 = 1;
break 340;
} while (false);
do {
$t2250 = __loadI64($l5 + 12840);
$t2251 = ($t2250 < 1);
if ($t2251) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2252 = F71::run(($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2252 & 255;
$t2253 = __loadI64($l5 + 12816);
$t2254 = ($t2253 >= 1);
if ($t2254) { break 187; }
break 188;
} while (false);
do {
$t2255 = __loadI64($l5 + 12816);
$t2256 = ($t2255 < 1);
if ($t2256) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2257 = __loadI64($l5 + 12840);
$t2258 = ($t2257 < 1);
if ($t2258) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F72::run(($l5 + 2000) & 0xFFFFFFFF, $l3, $l4);
$t2259 = __loadI64($l5 + 2000);
$t2260 = ($t2259 !== 1);
if ($t2260) { break 328; }
$t2261 = __loadI64($l5 + 2008);
$l8 = $t2261;
__storeI328($l0 + 2597, 1);
__storeI64($l0 + 2584, $l8);
$l2 = 1;
break 338;
} while (false);
do {
$t2262 = __loadI64($l5 + 12816);
$t2263 = ($t2262 < 1);
if ($t2263) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2264 = __loadI64($l5 + 12840);
$t2265 = ($t2264 < 1);
if ($t2265) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2266 = __loadI32($l0 + 2844);
F63::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $t2266, $l4);
$t2267 = __loadF64($l5 + 12896);
$l19 = $t2267;
$t2268 = __loadI32($l5 + 12904);
$l3 = $t2268;
$t2269 = __loadI3216U($l5 + 12908);
$l2 = $t2269;
$t2270 = __loadI328U($l5 + 12910);
__storeI328($l0 + 2598, $t2270);
__storeI3216($l0 + 2596, $l2);
__storeI32($l0 + 2592, $l3);
__storeF64($l0 + 2584, $l19);
$l2 = 1;
break 337;
} while (false);
do {
$t2271 = __loadI64($l5 + 12840);
$t2272 = ($t2271 < 1);
if ($t2272) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8080, 0);
__storeI64($l5 + 8072, 46);
$l2 = 0;
__storeI32($l5 + 8068, 0);
__storeI32($l5 + 8064, 297893);
$t2273 = F58::run(($l5 + 8064) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2273;
$t2274 = __loadI64($l5 + 12816);
$t2275 = ($t2274 >= 1);
if ($t2275) { break 186; }
break 187;
} while (false);
do {
$t2276 = __loadI64($l5 + 12840);
$t2277 = ($t2276 < 1);
if ($t2277) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8104, 0);
__storeI64($l5 + 8096, 50);
$l2 = 0;
__storeI32($l5 + 8092, 0);
__storeI32($l5 + 8088, 290790);
$t2278 = F58::run(($l5 + 8088) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2278;
$t2279 = __loadI64($l5 + 12816);
$t2280 = ($t2279 >= 1);
if ($t2280) { break 187; }
break 188;
} while (false);
do {
$t2281 = __loadI64($l5 + 12840);
$t2282 = ($t2281 < 1);
if ($t2282) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t2283 = __loadI64($l5 + 12816);
$t2284 = ($t2283 >= 1);
if ($t2284) { break 188; }
break 189;
} while (false);
do {
$t2285 = __loadI64($l5 + 12840);
$t2286 = ($t2285 < 1);
if ($t2286) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t2287 = __loadI64($l5 + 12816);
$t2288 = ($t2287 >= 1);
if ($t2288) { break 189; }
break 190;
} while (false);
do {
$t2289 = __loadI64($l5 + 12840);
$t2290 = ($t2289 < 1);
if ($t2290) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2291 = F1643::run(($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2291 & 255;
$t2292 = __loadI64($l5 + 12816);
$t2293 = ($t2292 >= 1);
if ($t2293) { break 190; }
break 191;
} while (false);
do {
$t2294 = __loadI64($l5 + 12840);
$t2295 = ($t2294 < 1);
if ($t2295) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2296 = F1643::run(($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2296 & 255;
$t2297 = __loadI64($l5 + 12816);
$t2298 = ($t2297 >= 1);
if ($t2298) { break 191; }
break 192;
} while (false);
do {
$t2299 = __loadI64($l5 + 12840);
$t2300 = ($t2299 < 1);
if ($t2300) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2301 = F1810::run(($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2301 & 255;
$t2302 = __loadI64($l5 + 12816);
$t2303 = ($t2302 >= 1);
if ($t2303) { break 192; }
break 193;
} while (false);
do {
$t2304 = __loadI64($l5 + 12816);
$t2305 = ($t2304 < 1);
if ($t2305) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2306 = __loadI64($l5 + 12840);
$t2307 = ($t2306 < 1);
if ($t2307) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1540::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$l3 = ($l0 + 2136) & 0xFFFFFFFF;
$t2308 = __loadI64($l0 + 2152);
$t2309 = (((int)(($t2308 === 0))) === 0);
if ($t2309) { break 193; }
break 194;
} while (false);
do {
$t2310 = __loadI64($l5 + 12816);
$t2311 = ($t2310 < 1);
if ($t2311) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2312 = __loadI64($l5 + 12840);
$t2313 = ($t2312 < 1);
if ($t2313) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1540::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$l3 = ($l0 + 2112) & 0xFFFFFFFF;
$t2314 = __loadI64($l0 + 2128);
$t2315 = (((int)(($t2314 === 0))) === 0);
if ($t2315) { break 194; }
break 195;
} while (false);
$t2316 = __loadI64($l5 + 12840);
$t2317 = ($t2316 < 1);
if ($t2317) { break 195; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 195;
} while (false);
do {
$t2318 = __loadI64($l5 + 12816);
$t2319 = ($t2318 < 1);
if ($t2319) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2320 = __loadI64($l5 + 12840);
$t2321 = ($t2320 < 1);
if ($t2321) { break 195; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 195;
} while (false);
do {
$t2322 = __loadI64($l5 + 12816);
$t2323 = ($t2322 < 1);
if ($t2323) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2324 = __loadI64($l5 + 12840);
$t2325 = ($t2324 < 1);
if ($t2325) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 1784) & 0xFFFFFFFF, $l3);
$t2326 = __loadI64($l5 + 1800);
$l13 = $t2326;
__storeI64($l5 + 12912, $l13);
$t2327 = __loadI64($l5 + 1792);
$l7 = $t2327;
__storeI64($l5 + 12904, $l7);
$t2328 = __loadI32($l5 + 1788);
__storeI32($l5 + 12900, $t2328);
$t2329 = __loadI32($l5 + 1784);
$l2 = $t2329;
__storeI32($l5 + 12896, $l2);
F60::run(($l5 + 1760) & 0xFFFFFFFF, ($l5 + 12896) & 0xFFFFFFFF);
$t2330 = __loadI64($l5 + 1776);
$l8 = $t2330;
__storeI64($l5 + 16776, $l8);
$t2331 = __loadI64($l5 + 1768);
$l9 = $t2331;
__storeI64($l5 + 16768, $l9);
$t2332 = __loadI32($l5 + 1764);
__storeI32($l5 + 16764, $t2332);
$t2333 = __loadI32($l5 + 1760);
$l10 = $t2333;
__storeI32($l5 + 16760, $l10);
$l3 = 0;
do {
$l1 = (int)(($l8 < -6917529027641081856));
$t2334 = ((($l1) ? ((__shru64($l8, 56)) & 31) : $l9) !== 4);
if ($t2334) { break 1; }
$t2335 = __loadI32((($l1) ? (($l5 + 16760) & 0xFFFFFFFF) : $l10));
$l3 = (int)(($t2335 === 1701736302));
} while (false);
do {
$t2336 = ($l8 < 1);
if ($t2336) { break 1; }
F61::run(($l5 + 16760) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t2337 = ($l3 === 0);
if ($t2337) { break 1; }
$l1 = 0;
$l14 = 0;
$t2338 = ($l13 < 1);
if ($t2338) { break 2; }
F61::run(($l5 + 12896) & 0xFFFFFFFF);
break 2;
} while (false);
$l14 = 0;
do {
do {
do {
$l9 = (($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l7;
$t2339 = ($l9 !== 0);
if ($t2339) { break 1; }
$l1 = 0;
$t2340 = ($l13 < 1);
if ($t2340) { break 2; }
F61::run(($l5 + 12896) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = 0;
$l11 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (__ltu64($l8, $l9)) ? $l9 : $l8;
$l10 = (((($l13 < -6917529027641081856)) ? (($l5 + 12896) & 0xFFFFFFFF) : $l2) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = ($l10 + 1) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2341 = ($l7 === $l8);
if ($t2341) { break 2; }
$t2342 = __loadI328U($l10);
$l3 = $t2342;
$t2343 = ($l3 === 34);
if ($t2343) { break 3; }
$t2344 = ($l3 === 39);
if ($t2344) { break 3; }
$t2345 = ($l3 > 32);
if ($t2345) { break 4; }
$t2346 = (((((__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1) === 0);
if ($t2346) { break 4; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
do {
$t2347 = ($l13 < 1);
if ($t2347) { break 1; }
F61::run(($l5 + 12896) & 0xFFFFFFFF);
} while (false);
$t2348 = ($l11 === 0);
if ($t2348) { break 5; }
$t2349 = F1538::run($l1, $l11);
$t2350 = $t2349 & 1;
if ($t2350) { break 7; }
break 5;
} while (false);
$l13 = __add64($l8, 1);
$l8 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t2351 = __ltu64($l8, $l9);
if ($t2351) { break 1; }
$l7 = $l9;
break 2;
} while (false);
$t2352 = __loadI328U($l2);
$t2353 = ($t2352 !== $l3);
if ($t2353) { break 2; }
$l7 = $l8;
} while (false);
F78::run(($l5 + 1736) & 0xFFFFFFFF, ($l5 + 12896) & 0xFFFFFFFF, $l13, $l7);
$t2354 = __loadI64($l5 + 1752);
__storeI64($l5 + 15848, $t2354);
$t2355 = __loadI64($l5 + 1744);
__storeI64($l5 + 15840, $t2355);
$t2356 = __loadI64($l5 + 1736);
__storeI64($l5 + 15832, $t2356);
F64::run(($l5 + 16336) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF);
do {
$t2357 = __loadI64($l5 + 15848);
$t2358 = ($t2357 < 1);
if ($t2358) { break 1; }
F61::run(($l5 + 15832) & 0xFFFFFFFF);
} while (false);
do {
$t2359 = __loadI64($l5 + 16344);
$t2360 = ($t2359 === 0);
if ($t2360) { break 1; }
$l8 = ((int)(__ltu64($l8, $l9)));
do {
$t2361 = __ltu64($l11, $l14);
if ($t2361) { break 1; }
F68::run(($l5 + 1720) & 0xFFFFFFFF, $l1, $l11, $l14, 24, 4018314813);
$t2362 = __loadI32($l5 + 1720);
$l1 = $t2362;
$t2363 = __loadI64($l5 + 1728);
$l14 = $t2363;
} while (false);
$l8 = __add64($l7, $l8);
$t2364 = __loadI64($l5 + 16336);
$l7 = $t2364;
$t2365 = __loadI64($l5 + 16344);
$l13 = $t2365;
$l3 = ($l1 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t2366 = __loadI64($l5 + 16352);
__storeI64($l3 + 16, $t2366);
__storeI64($l3 + 8, $l13);
__storeI64($l3, $l7);
$l11 = __add64($l11, 1);
$t2367 = __loadI64($l5 + 12912);
$l13 = $t2367;
$t2368 = __loadI32($l5 + 12896);
$l2 = $t2368;
continue 5;
} while (false);
$t2369 = __loadI32($l5 + 16336);
$t2370 = __loadI64($l5 + 16352);
F69::run($t2369, 0, $t2370);
$t2371 = __loadI64($l5 + 12912);
$t2372 = ($t2371 < 1);
if ($t2372) { break 6; }
F61::run(($l5 + 12896) & 0xFFFFFFFF);
break 6;
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
break;
}
$t2373 = ($l13 < 1);
if ($t2373) { break 2; }
F61::run(($l5 + 12896) & 0xFFFFFFFF);
break 2;
} while (false);
$l11 = 0;
$l14 = 0;
} while (false);
F1537::run($l1, $l11, $l14);
$l2 = 0;
break 327;
} while (false);
$l11 = 0;
} while (false);
$t2374 = __loadI32($l0 + 2064);
$t2375 = __loadI64($l0 + 2072);
$t2376 = __loadI64($l0 + 2080);
F1537::run($t2374, $t2375, $t2376);
__storeI64($l0 + 2080, $l14);
__storeI64($l0 + 2072, $l11);
__storeI32($l0 + 2068, 0);
__storeI32($l0 + 2064, $l1);
$l2 = 1;
break 325;
} while (false);
do {
$t2377 = __loadI64($l5 + 12816);
$t2378 = ($t2377 < 1);
if ($t2378) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2379 = __loadI64($l5 + 12840);
$t2380 = ($t2379 < 1);
if ($t2380) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F972::run(($l0 + 824) & 0xFFFFFFFF, $l3);
$l2 = 1;
break 324;
} while (false);
do {
$t2381 = __loadI64($l5 + 12816);
$t2382 = ($t2381 < 1);
if ($t2382) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2383 = __loadI64($l5 + 12840);
$t2384 = ($t2383 < 1);
if ($t2384) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1811::run(($l0 + 824) & 0xFFFFFFFF, $l3);
$l2 = 1;
break 323;
} while (false);
do {
$t2385 = __loadI64($l5 + 12816);
$t2386 = ($t2385 < 1);
if ($t2386) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2387 = __loadI64($l5 + 12840);
$t2388 = ($t2387 < 1);
if ($t2388) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F972::run(($l0 + 760) & 0xFFFFFFFF, $l3);
$l2 = 1;
break 322;
} while (false);
do {
$t2389 = __loadI64($l5 + 12816);
$t2390 = ($t2389 < 1);
if ($t2390) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2391 = __loadI64($l5 + 12840);
$t2392 = ($t2391 < 1);
if ($t2392) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1811::run(($l0 + 760) & 0xFFFFFFFF, $l3);
$l2 = 1;
break 321;
} while (false);
do {
$t2393 = __loadI64($l5 + 12816);
$t2394 = ($t2393 < 1);
if ($t2394) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2395 = __loadI64($l5 + 12840);
$t2396 = ($t2395 < 1);
if ($t2396) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1812::run(($l5 + 12896) & 0xFFFFFFFF, $l3);
$l3 = ($l0 + 824) & 0xFFFFFFFF;
F1813::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l5 + 12896) & 0xFFFFFFFF, 64);
$l2 = 1;
break 320;
} while (false);
do {
$t2397 = __loadI64($l5 + 12816);
$t2398 = ($t2397 < 1);
if ($t2398) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2399 = __loadI64($l5 + 12840);
$t2400 = ($t2399 < 1);
if ($t2400) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1812::run(($l5 + 12896) & 0xFFFFFFFF, $l3);
$l3 = ($l0 + 760) & 0xFFFFFFFF;
F1813::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l5 + 12896) & 0xFFFFFFFF, 64);
$l2 = 1;
break 319;
} while (false);
do {
$t2401 = __loadI64($l5 + 12840);
$t2402 = ($t2401 < 1);
if ($t2402) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2403 = __loadI64($l5 + 12816);
$l8 = $t2403;
$t2404 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$t2405 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t2404) === 7);
if ($t2405) { break 188; }
break 189;
} while (false);
do {
$t2406 = __loadI64($l5 + 12840);
$t2407 = ($t2406 < 1);
if ($t2407) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2408 = __loadI64($l5 + 12816);
$l8 = $t2408;
$t2409 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$t2410 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t2409) === 7);
if ($t2410) { break 193; }
break 194;
} while (false);
do {
$t2411 = __loadI64($l5 + 12816);
$t2412 = ($t2411 < 1);
if ($t2412) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2413 = __loadI64($l5 + 12840);
$t2414 = ($t2413 >= 1);
if ($t2414) { break 198; }
break 199;
} while (false);
do {
$t2415 = __loadI64($l5 + 12816);
$t2416 = ($t2415 < 1);
if ($t2416) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2417 = __loadI64($l5 + 12840);
$t2418 = ($t2417 >= 1);
if ($t2418) { break 197; }
break 198;
} while (false);
do {
$t2419 = __loadI64($l5 + 12816);
$t2420 = ($t2419 < 1);
if ($t2420) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2421 = __loadI64($l5 + 12840);
$t2422 = ($t2421 >= 1);
if ($t2422) { break 198; }
break 199;
} while (false);
do {
$t2423 = __loadI64($l5 + 12816);
$t2424 = ($t2423 < 1);
if ($t2424) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2425 = __loadI64($l5 + 12840);
$t2426 = ($t2425 >= 1);
if ($t2426) { break 197; }
break 198;
} while (false);
do {
$t2427 = __loadI64($l5 + 12816);
$t2428 = ($t2427 < 1);
if ($t2428) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2429 = __loadI64($l5 + 12840);
$t2430 = ($t2429 >= 1);
if ($t2430) { break 198; }
break 199;
} while (false);
do {
$t2431 = __loadI64($l5 + 12816);
$t2432 = ($t2431 < 1);
if ($t2432) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2433 = __loadI64($l5 + 12840);
$t2434 = ($t2433 >= 1);
if ($t2434) { break 197; }
break 198;
} while (false);
do {
$t2435 = __loadI64($l5 + 12840);
$t2436 = ($t2435 < 1);
if ($t2436) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2437 = F1085::run(($l5 + 12800) & 0xFFFFFFFF);
$l8 = $t2437;
$t2438 = __loadI64($l5 + 12816);
$t2439 = ($t2438 >= 1);
if ($t2439) { break 198; }
break 199;
} while (false);
$t2440 = __loadI64($l5 + 12840);
$t2441 = ($t2440 < 1);
if ($t2441) { break 199; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
break 199;
} while (false);
do {
$t2442 = __loadI64($l5 + 12816);
$t2443 = ($t2442 < 1);
if ($t2443) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2444 = __loadI64($l5 + 12840);
$t2445 = ($t2444 < 1);
if ($t2445) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F164::run(($l5 + 11128) & 0xFFFFFFFF, $l3, $l4, 1);
$t2446 = __loadI328U($l5 + 11128);
$t2447 = ($t2446 !== 1);
if ($t2447) { break 298; }
$t2448 = __loadI64($l5 + 11152);
__storeI64($l0 + 1936, $t2448);
$t2449 = __loadI64($l5 + 11144);
__storeI64($l0 + 1928, $t2449);
$t2450 = __loadI64($l5 + 11136);
__storeI64($l0 + 1920, $t2450);
$l2 = 1;
break 308;
} while (false);
do {
$t2451 = __loadI64($l5 + 12840);
$t2452 = ($t2451 < 1);
if ($t2452) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F77::run(($l5 + 1648) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t2453 = __loadI64($l5 + 1656);
$l9 = $t2453;
$t2454 = __loadI64($l5 + 1648);
$l8 = $t2454;
$t2455 = __loadI64($l5 + 12816);
$t2456 = ($t2455 >= 1);
if ($t2456) { break 199; }
break 200;
} while (false);
do {
$t2457 = __loadI64($l5 + 12840);
$t2458 = ($t2457 < 1);
if ($t2458) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F77::run(($l5 + 1632) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t2459 = __loadI64($l5 + 1640);
$l9 = $t2459;
$t2460 = __loadI64($l5 + 1632);
$l8 = $t2460;
$t2461 = __loadI64($l5 + 12816);
$t2462 = ($t2461 >= 1);
if ($t2462) { break 200; }
break 201;
} while (false);
do {
$t2463 = __loadI64($l5 + 12840);
$t2464 = ($t2463 < 1);
if ($t2464) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2465 = __loadI328U($l0 + 2890);
$t2466 = F1802::run(($l5 + 12800) & 0xFFFFFFFF, $t2465);
$l3 = $t2466;
$t2467 = __loadI64($l5 + 12816);
$t2468 = ($t2467 >= 1);
if ($t2468) { break 201; }
break 202;
} while (false);
do {
$t2469 = __loadI64($l5 + 12840);
$t2470 = ($t2469 < 1);
if ($t2470) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2471 = __loadI328U($l0 + 2889);
$t2472 = F1156::run(($l5 + 12800) & 0xFFFFFFFF, $t2471);
$l3 = $t2472;
$t2473 = __loadI64($l5 + 12816);
$t2474 = ($t2473 >= 1);
if ($t2474) { break 202; }
break 203;
} while (false);
do {
$t2475 = __loadI64($l5 + 12840);
$t2476 = ($t2475 < 1);
if ($t2476) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2477 = F83::run(($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2477 & 255;
$t2478 = __loadI64($l5 + 12816);
$t2479 = ($t2478 >= 1);
if ($t2479) { break 203; }
break 204;
} while (false);
do {
$t2480 = __loadI64($l5 + 12840);
$t2481 = ($t2480 < 1);
if ($t2481) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 11160) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t2482 = __loadI64($l5 + 12816);
$t2483 = ($t2482 >= 1);
if ($t2483) { break 204; }
break 205;
} while (false);
do {
$t2484 = __loadI64($l5 + 12840);
$t2485 = ($t2484 < 1);
if ($t2485) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8440, 0);
__storeI64($l5 + 8432, 26);
$l2 = 0;
__storeI32($l5 + 8428, 0);
__storeI32($l5 + 8424, 290914);
$t2486 = F58::run(($l5 + 8424) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2486;
$t2487 = __loadI64($l5 + 12816);
$t2488 = ($t2487 >= 1);
if ($t2488) { break 205; }
break 206;
} while (false);
do {
$t2489 = __loadI64($l5 + 12840);
$t2490 = ($t2489 < 1);
if ($t2490) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8464, 0);
__storeI64($l5 + 8456, 39);
$l2 = 0;
__storeI32($l5 + 8452, 0);
__storeI32($l5 + 8448, 290941);
$t2491 = F58::run(($l5 + 8448) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2491;
$t2492 = __loadI64($l5 + 12816);
$t2493 = ($t2492 >= 1);
if ($t2493) { break 206; }
break 207;
} while (false);
do {
$t2494 = __loadI64($l5 + 12816);
$t2495 = ($t2494 < 1);
if ($t2495) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2496 = __loadI64($l5 + 12840);
$t2497 = ($t2496 < 1);
if ($t2497) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 11312) & 0xFFFFFFFF, $l3);
$t2498 = __loadI64($l5 + 11320);
$l13 = $t2498;
$t2499 = (((int)(($l13 === 0))) === 0);
if ($t2499) { break 207; }
$t2500 = __loadI32($l5 + 11312);
$t2501 = __loadI64($l5 + 11328);
F69::run($t2500, 0, $t2501);
$l2 = 0;
break 299;
} while (false);
do {
$t2502 = __loadI64($l5 + 12840);
$t2503 = ($t2502 < 1);
if ($t2503) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8512, 0);
__storeI64($l5 + 8504, 16);
$l2 = 0;
__storeI32($l5 + 8500, 0);
__storeI32($l5 + 8496, 297716);
$t2504 = F58::run(($l5 + 8496) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2504;
$t2505 = __loadI64($l5 + 12816);
$t2506 = ($t2505 >= 1);
if ($t2506) { break 207; }
break 208;
} while (false);
do {
$t2507 = __loadI64($l5 + 12816);
$t2508 = ($t2507 < 1);
if ($t2508) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2509 = __loadI64($l5 + 12840);
$t2510 = ($t2509 < 1);
if ($t2510) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1515::run(($l5 + 11336) & 0xFFFFFFFF, $l3);
$t2511 = __loadI328U($l5 + 11336);
$t2512 = ($t2511 === 0);
if ($t2512) { break 208; }
__storeI328($l0 + 2884, 13);
$l3 = ($l0 + 1872) & 0xFFFFFFFF;
$t2513 = __loadI64($l0 + 1888);
$t2514 = ($t2513 >= 1);
if ($t2514) { break 209; }
break 210;
} while (false);
$t2515 = __loadI64($l5 + 12840);
$t2516 = ($t2515 >= 1);
if ($t2516) { break 210; }
break 211;
} while (false);
do {
$t2517 = __loadI64($l5 + 12840);
$t2518 = ($t2517 < 1);
if ($t2518) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8560, 0);
__storeI64($l5 + 8552, 18);
$l2 = 0;
__storeI32($l5 + 8548, 0);
__storeI32($l5 + 8544, 286122);
$t2519 = F58::run(($l5 + 8544) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2519;
$t2520 = __loadI64($l5 + 12816);
$t2521 = ($t2520 >= 1);
if ($t2521) { break 211; }
break 212;
} while (false);
do {
$t2522 = __loadI64($l5 + 12840);
$t2523 = ($t2522 < 1);
if ($t2523) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2524 = __loadI32($l5 + 12800);
$t2525 = __loadI64($l5 + 12816);
$l8 = $t2525;
$l3 = (int)(($l8 < -6917529027641081856));
$l2 = ($l3) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2524;
$t2526 = __loadI64($l5 + 12808);
$l9 = ($l3) ? ((__shru64($l8, 56)) & 31) : $t2526;
$t2527 = ($l9 !== 9);
if ($t2527) { break 212; }
$t2528 = F20::run($l2, 268333, 9);
__storeI328($l0 + 2878, (int)(($t2528 === 0)));
$l3 = 0;
break 213;
} while (false);
do {
$t2529 = __loadI64($l5 + 12840);
$t2530 = ($t2529 < 1);
if ($t2530) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8584, 0);
__storeI64($l5 + 8576, 63);
$l2 = 0;
__storeI32($l5 + 8572, 0);
__storeI32($l5 + 8568, 280110);
$t2531 = F58::run(($l5 + 8568) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2531;
$t2532 = __loadI64($l5 + 12816);
$t2533 = ($t2532 >= 1);
if ($t2533) { break 215; }
break 216;
} while (false);
do {
$t2534 = __loadI64($l5 + 12840);
$t2535 = ($t2534 < 1);
if ($t2535) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8608, 0);
__storeI64($l5 + 8600, 9);
$l2 = 0;
__storeI32($l5 + 8596, 0);
__storeI32($l5 + 8592, 283942);
$t2536 = F58::run(($l5 + 8592) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2536;
$t2537 = __loadI64($l5 + 12816);
$t2538 = ($t2537 >= 1);
if ($t2538) { break 216; }
break 217;
} while (false);
$t2539 = __loadI64($l5 + 12840);
$t2540 = ($t2539 >= 1);
if ($t2540) { break 217; }
break 218;
} while (false);
do {
$t2541 = __loadI64($l5 + 12840);
$t2542 = ($t2541 < 1);
if ($t2542) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8656, 0);
__storeI64($l5 + 8648, 42);
$l2 = 0;
__storeI32($l5 + 8644, 0);
__storeI32($l5 + 8640, 279334);
$t2543 = F58::run(($l5 + 8640) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2543;
$t2544 = __loadI64($l5 + 12816);
$t2545 = ($t2544 >= 1);
if ($t2545) { break 218; }
break 219;
} while (false);
do {
$t2546 = __loadI64($l5 + 12840);
$t2547 = ($t2546 < 1);
if ($t2547) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8680, 0);
__storeI64($l5 + 8672, 15);
$l2 = 0;
__storeI32($l5 + 8668, 0);
__storeI32($l5 + 8664, 285981);
$t2548 = F58::run(($l5 + 8664) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2548;
$t2549 = __loadI64($l5 + 12816);
$t2550 = ($t2549 >= 1);
if ($t2550) { break 219; }
break 220;
} while (false);
do {
$t2551 = __loadI64($l5 + 12840);
$t2552 = ($t2551 < 1);
if ($t2552) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2553 = __loadI32($l5 + 12800);
$t2554 = __loadI64($l5 + 12816);
$l8 = $t2554;
$l10 = (int)(($l8 < -6917529027641081856));
$l1 = ($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2553;
$l2 = 0;
$t2555 = __loadI64($l5 + 12808);
$l9 = ($l10) ? ((__shru64($l8, 56)) & 31) : $t2555;
$t2556 = ($l9 === 4);
if ($t2556) { break 220; }
$t2557 = ($l9 === 9);
if ($t2557) { break 221; }
break 222;
} while (false);
do {
$t2558 = __loadI64($l5 + 12840);
$t2559 = ($t2558 < 1);
if ($t2559) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2560 = F1814::run(($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2560 & 255;
$t2561 = __loadI64($l5 + 12816);
$t2562 = ($t2561 >= 1);
if ($t2562) { break 222; }
break 223;
} while (false);
do {
$t2563 = __loadI64($l5 + 12816);
$t2564 = ($t2563 < 1);
if ($t2564) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2565 = __loadI64($l5 + 12840);
$t2566 = ($t2565 < 1);
if ($t2566) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2567 = __loadI32($l0 + 2844);
$t2568 = F67::run($l3, $t2567);
$l8 = $t2568;
$t2569 = (($l8 & 255) !== 1);
if ($t2569) { break 276; }
$l2 = 1;
__storeI328($l0 + 2835, 1);
__storeI6432($l0 + 2836, __shru64($l8, 8));
break 286;
} while (false);
do {
$t2570 = __loadI64($l5 + 12840);
$t2571 = ($t2570 < 1);
if ($t2571) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t2572 = __loadI64($l5 + 12816);
$l8 = $t2572;
$t2573 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t2574 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t2573) === 4);
if ($t2574) { break 222; }
break 223;
} while (false);
do {
$t2575 = __loadI64($l5 + 12816);
$t2576 = ($t2575 < 1);
if ($t2576) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2577 = __loadI64($l5 + 12840);
$t2578 = ($t2577 < 1);
if ($t2578) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 11440) & 0xFFFFFFFF, $l3);
$t2579 = __loadI32($l5 + 11440);
$l30 = $t2579;
$t2580 = __loadI64($l5 + 11448);
$l11 = $t2580;
$t2581 = (((int)(($l11 === 0))) === 0);
if ($t2581) { break 223; }
$t2582 = __loadI64($l5 + 11456);
F69::run($l30, 0, $t2582);
$l2 = 0;
break 284;
} while (false);
do {
$t2583 = __loadI64($l5 + 12840);
$t2584 = ($t2583 < 1);
if ($t2584) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8728, 0);
__storeI64($l5 + 8720, 59);
__storeI32($l5 + 8716, 0);
__storeI32($l5 + 8712, 284930);
$t2585 = F58::run(($l5 + 8712) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l2 = $t2585;
$t2586 = __loadI64($l5 + 12816);
$t2587 = ($t2586 >= 1);
if ($t2587) { break 223; }
break 224;
} while (false);
do {
$t2588 = __loadI64($l5 + 12840);
$t2589 = ($t2588 < 1);
if ($t2589) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F77::run(($l5 + 1520) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t2590 = __loadI64($l5 + 1528);
$l9 = $t2590;
$t2591 = __loadI64($l5 + 1520);
$l8 = $t2591;
$t2592 = __loadI64($l5 + 12816);
$t2593 = ($t2592 >= 1);
if ($t2593) { break 224; }
break 225;
} while (false);
do {
$t2594 = __loadI64($l5 + 12840);
$t2595 = ($t2594 < 1);
if ($t2595) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8752, 0);
__storeI64($l5 + 8744, 58);
$l2 = 0;
__storeI32($l5 + 8740, 0);
__storeI32($l5 + 8736, 282173);
$t2596 = F58::run(($l5 + 8736) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2596;
$t2597 = __loadI64($l5 + 12816);
$t2598 = ($t2597 >= 1);
if ($t2598) { break 225; }
break 226;
} while (false);
do {
$t2599 = __loadI64($l5 + 12816);
$t2600 = ($t2599 < 1);
if ($t2600) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2601 = __loadI64($l5 + 12840);
$t2602 = ($t2601 < 1);
if ($t2602) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$l2 = 0;
$t2603 = __loadI328U($l5 + 12896);
$t2604 = ($t2603 !== 1);
if ($t2604) { break 280; }
$t2605 = __loadI328U($l5 + 12920);
$t2606 = ($t2605 + 4294967295) & 0xFFFFFFFF;
if ($t2606 === 0) { break 227; } elseif ($t2606 === 1) { break 226; } else { break 280; }
} while (false);
do {
$t2607 = __loadI64($l5 + 12840);
$t2608 = ($t2607 < 1);
if ($t2608) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8776, 0);
__storeI64($l5 + 8768, 45);
$l2 = 0;
__storeI32($l5 + 8764, 0);
__storeI32($l5 + 8760, 282232);
$t2609 = F58::run(($l5 + 8760) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2609;
$t2610 = __loadI64($l5 + 12816);
$t2611 = ($t2610 >= 1);
if ($t2611) { break 227; }
break 228;
} while (false);
do {
$t2612 = __loadI64($l5 + 12840);
$t2613 = ($t2612 < 1);
if ($t2613) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8800, 0);
__storeI64($l5 + 8792, 60);
$l2 = 0;
__storeI32($l5 + 8788, 0);
__storeI32($l5 + 8784, 284772);
$t2614 = F58::run(($l5 + 8784) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t2614;
$t2615 = __loadI64($l5 + 12816);
$t2616 = ($t2615 >= 1);
if ($t2616) { break 228; }
break 229;
} while (false);
do {
$t2617 = __loadI64($l5 + 12840);
$t2618 = ($t2617 < 1);
if ($t2618) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t2619 = __loadI64($l5 + 12816);
$l8 = $t2619;
$t2620 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t2621 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t2620) === 6);
if ($t2621) { break 229; }
break 230;
} while (false);
do {
$t2622 = __loadI64($l5 + 12840);
$t2623 = ($t2622 < 1);
if ($t2623) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t2624 = __loadI64($l5 + 12816);
$l8 = $t2624;
$t2625 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t2626 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t2625) === 6);
if ($t2626) { break 230; }
break 231;
} while (false);
do {
$t2627 = __loadI64($l5 + 12816);
$t2628 = ($t2627 < 1);
if ($t2628) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2629 = __loadI64($l5 + 12840);
$t2630 = ($t2629 < 1);
if ($t2630) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2631 = __loadF64($l4);
$t2632 = F1815::run($l0, $l3, $t2631, $l4);
$l2 = $t2632;
break 275;
} while (false);
do {
$t2633 = __loadI64($l5 + 12816);
$t2634 = ($t2633 < 1);
if ($t2634) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2635 = __loadI64($l5 + 12840);
$t2636 = ($t2635 < 1);
if ($t2636) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F701::run(($l5 + 12896) & 0xFFFFFFFF, $l3);
$l2 = 1;
$t2637 = __loadI328U($l5 + 12896);
$t2638 = ($t2637 !== 1);
if ($t2638) { break 264; }
$t2639 = __loadI328U($l5 + 12904);
$l3 = $t2639;
$t2640 = __loadF64($l5 + 12912);
__storeF64($l0 + 2776, $t2640);
__storeI328($l0 + 2865, $l3);
break 274;
} while (false);
do {
$t2641 = __loadI64($l5 + 12816);
$t2642 = ($t2641 < 1);
if ($t2642) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2643 = __loadI64($l5 + 12840);
$t2644 = ($t2643 < 1);
if ($t2644) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2645 = __loadI3216U($l1 + 2828);
$t2646 = F700::run($l3, $t2645);
__storeI3216($l0 + 2828, $t2646);
$l2 = 1;
break 273;
} while (false);
do {
$t2647 = __loadI64($l5 + 12816);
$t2648 = ($t2647 < 1);
if ($t2648) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2649 = __loadI64($l5 + 12840);
$t2650 = ($t2649 < 1);
if ($t2650) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F213::run(($l5 + 1456) & 0xFFFFFFFF, $l3, $l4);
$t2651 = __loadI64($l5 + 1456);
$t2652 = ($t2651 !== 1);
if ($t2652) { break 262; }
$t2653 = __loadI64($l5 + 1464);
__storeI64($l0 + 2632, $t2653);
$l2 = 1;
break 272;
} while (false);
do {
$t2654 = __loadI64($l5 + 12816);
$t2655 = ($t2654 < 1);
if ($t2655) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2656 = __loadI64($l5 + 12840);
$t2657 = ($t2656 < 1);
if ($t2657) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1816::run(($l5 + 11496) & 0xFFFFFFFF, $l3);
$t2658 = __loadI64($l5 + 11504);
$t2659 = ($t2658 === 0);
if ($t2659) { break 227; }
$t2660 = __loadI32($l0 + 1848);
$t2661 = __loadI64($l0 + 1856);
$t2662 = __loadI64($l0 + 1864);
F69::run($t2660, $t2661, $t2662);
$t2663 = __loadI64($l5 + 11512);
__storeI64($l0 + 1864, $t2663);
$t2664 = __loadI64($l5 + 11504);
__storeI64($l0 + 1856, $t2664);
$t2665 = __loadI64($l5 + 11496);
__storeI64($l0 + 1848, $t2665);
$l2 = 1;
break 271;
} while (false);
do {
$t2666 = __loadI64($l5 + 12816);
$t2667 = ($t2666 < 1);
if ($t2667) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2668 = __loadI64($l5 + 12840);
$t2669 = ($t2668 < 1);
if ($t2669) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2670 = __loadI3216U($l1 + 2828);
$t2671 = F1817::run($l0, $l3, $l4, $t2670);
$l2 = $t2671;
break 270;
} while (false);
do {
$t2672 = __loadI64($l5 + 12840);
$t2673 = ($t2672 < 1);
if ($t2673) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t2674 = __loadI64($l5 + 12816);
$l8 = $t2674;
$t2675 = __loadI64($l5 + 12808);
$l10 = (int)(($l8 < -6917529027641081856));
$t2676 = ((($l10) ? ((__shru64($l8, 56)) & 31) : $t2675) === 12);
if ($t2676) { break 226; }
break 227;
} while (false);
do {
$t2677 = __loadI64($l5 + 12816);
$t2678 = ($t2677 < 1);
if ($t2678) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2679 = __loadI64($l5 + 12840);
$t2680 = ($t2679 < 1);
if ($t2680) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 16760) & 0xFFFFFFFF, $l3);
$t2681 = __loadI32($l5 + 16760);
$l2 = $t2681;
do {
do {
$t2682 = __loadI64($l5 + 16768);
$l7 = $t2682;
$t2683 = __ltu64($l7, 3);
if ($t2683) { break 1; }
$t2684 = __loadI64($l2 + 16);
$l8 = $t2684;
__storeI64($l5 + 16512, $l8);
$t2685 = __loadI64($l2 + 8);
__storeI64($l5 + 16504, $t2685);
$t2686 = __loadI64($l2);
__storeI64($l5 + 16496, $t2686);
do {
do {
$t2687 = ($l8 > 0);
if ($t2687) { break 1; }
$t2688 = ($l8 !== -5764607523034234880);
if ($t2688) { break 2; }
} while (false);
F179::run(($l5 + 16496) & 0xFFFFFFFF);
$t2689 = __loadI64($l5 + 16512);
$l8 = $t2689;
} while (false);
$t2690 = __loadI64($l5 + 16504);
$l9 = $t2690;
do {
do {
$t2691 = ($l8 < 1);
if ($t2691) { break 1; }
$t2692 = !__ltu64($l9, $l8);
if ($t2692) { break 1; }
$t2693 = __loadI32($l5 + 16496);
$l3 = $t2693;
__storeI328((($l3 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l9 = __add64($l9, 1);
break 2;
} while (false);
__storeI64($l5 + 15848, $l8);
__storeI64($l5 + 15840, $l9);
$t2694 = __loadI64($l5 + 16496);
__storeI64($l5 + 15832, $t2694);
F301::run(($l5 + 1432) & 0xFFFFFFFF, (($l5 + 15832) & 0xFFFFFFFF), 306681, 1, 3247544739);
$t2695 = __loadI64($l5 + 1448);
$l8 = $t2695;
__storeI64($l5 + 16512, $l8);
$t2696 = __loadI32($l5 + 1436);
__storeI32($l5 + 16500, $t2696);
$t2697 = __loadI32($l5 + 1432);
$l3 = $t2697;
__storeI32($l5 + 16496, $l3);
$t2698 = __loadI64($l5 + 1440);
$l9 = $t2698;
} while (false);
__storeI64($l5 + 16504, $l9);
do {
$t2699 = __loadI64((($l2 + 40) & 0xFFFFFFFF));
$l13 = $t2699;
$t2700 = __loadI64((($l2 + 32) & 0xFFFFFFFF));
$l10 = (int)(($l13 < -6917529027641081856));
$l13 = ($l10) ? ((__shru64($l13, 56)) & 31) : $t2700;
$t2701 = ($l13 === 0);
if ($t2701) { break 1; }
$l1 = ($l2 + 24) & 0xFFFFFFFF;
$t2702 = __loadI32($l1);
$l10 = ($l10) ? $l1 : $t2702;
do {
$t2703 = ($l3 === 0);
if ($t2703) { break 1; }
$t2704 = ($l8 < 1);
if ($t2704) { break 1; }
$t2705 = __ltu64($l8, $l9);
if ($t2705) { break 1; }
$t2706 = __ltu64((__sub64($l8, $l9)), $l13);
if ($t2706) { break 1; }
do {
$l1 = ($l13 & 0xFFFFFFFF);
$t2707 = ($l1 === 0);
if ($t2707) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l1);
} while (false);
__storeI64($l5 + 16504, __add64($l9, $l13));
break 2;
} while (false);
__storeI64($l5 + 16352, $l8);
__storeI64($l5 + 16344, $l9);
$t2708 = __loadI32($l5 + 16500);
__storeI32($l5 + 16340, $t2708);
__storeI32($l5 + 16336, $l3);
F265::run(($l5 + 1408) & 0xFFFFFFFF, (($l5 + 16336) & 0xFFFFFFFF), $l10, $l13, 3247544739);
$t2709 = __loadI64($l5 + 1424);
$l8 = $t2709;
__storeI64($l5 + 16512, $l8);
$t2710 = __loadI64($l5 + 1416);
__storeI64($l5 + 16504, $t2710);
$t2711 = __loadI64($l5 + 1408);
__storeI64($l5 + 16496, $t2711);
} while (false);
$l10 = ((($l5 + 17440) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t2712 = __loadI64($l5 + 16776);
F69::run($l2, $l7, $t2712);
F1623::run(($l5 + 17440) & 0xFFFFFFFF, ($l5 + 16496) & 0xFFFFFFFF, $l4, 50.0);
$l3 = ($l5 + 17440) & 0xFFFFFFFF;
$t2713 = ($l8 < 1);
if ($t2713) { break 2; }
F61::run(($l5 + 16496) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = ((($l5 + 17392) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t2714 = __loadI64($l5 + 16776);
F69::run($l2, $l7, $t2714);
F1623::run(($l5 + 17392) & 0xFFFFFFFF, $l3, $l4, 50.0);
$l3 = ($l5 + 17392) & 0xFFFFFFFF;
} while (false);
$t2715 = __loadI64($l3 + 16);
__storeI64($l5 + 12912, $t2715);
$t2716 = __loadI64($l3 + 8);
__storeI64($l5 + 12904, $t2716);
$t2717 = __loadI64($l3);
__storeI64($l5 + 12896, $t2717);
$t2718 = __loadI64($l10);
__storeI64($l5 + 12920, $t2718);
$t2719 = __loadI64($l10 + 8);
__storeI64($l5 + 12928, $t2719);
$t2720 = __loadI64($l10 + 16);
__storeI64($l5 + 12936, $t2720);
__copy($__bloodpdfEngineM, ($l0 + 1056) & 0xFFFFFFFF, ($l5 + 12896) & 0xFFFFFFFF, 48);
$l2 = 1;
break 268;
} while (false);
F61::run(($l5 + 15832) & 0xFFFFFFFF);
$l9 = $l18;
} while (false);
$t2721 = __loadI64($l0 + 1816);
$t2722 = (((int)(($t2721 === 0))) === 0);
if ($t2722) { break 225; }
break 226;
} while (false);
$l3 = 0;
} while (false);
__storeI328($l0 + 2872, $l3);
$l3 = 0;
do {
$t2723 = __loadI64($l5 + 12840);
$l8 = $t2723;
$t2724 = __loadI64($l5 + 12832);
$l2 = (int)(($l8 < -6917529027641081856));
$t2725 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t2724) !== 9);
if ($t2725) { break 1; }
$t2726 = __loadI32($l5 + 12824);
$t2727 = F20::run(($l2) ? (($l5 + 12824) & 0xFFFFFFFF) : $t2726, 266978, 9);
$l3 = (int)(($t2727 === 0));
} while (false);
do {
$t2728 = ($l8 < 1);
if ($t2728) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
do {
do {
$t2729 = ($l3 === 0);
if ($t2729) { break 1; }
$l3 = 0;
do {
$t2730 = __loadI64($l5 + 12816);
$l8 = $t2730;
$t2731 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$t2732 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t2731) !== 6);
if ($t2732) { break 1; }
$t2733 = __loadI32($l5 + 12800);
$t2734 = F20::run(($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2733, 266971, 6);
$l3 = (int)(($t2734 === 0));
} while (false);
do {
$t2735 = ($l8 < 1);
if ($t2735) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2736 = __loadI328U($l0 + 2871);
$l10 = $t2736;
$t2737 = ($l3 === 0);
if ($t2737) { break 2; }
__storeI328($l0 + 2871, ((($l10 & 6) === 2)) ? 2 : 1);
$l2 = 1;
break 266;
} while (false);
$t2738 = __loadI64($l5 + 12816);
$t2739 = ($t2738 < 1);
if ($t2739) { break 156; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
$l2 = 1;
break 265;
} while (false);
$l2 = 1;
do {
do {
$t2740 = ($l10 + 4294967295) & 0xFFFFFFFF;
if ($t2740 === 0) { break 1; } elseif ($t2740 === 1) { break 2; } else { break 266; }
} while (false);
__storeI328($l0 + 2871, 0);
break 265;
} while (false);
__storeI328($l0 + 2871, 3);
break 264;
} while (false);
$t2741 = F20::run($l2, 272307, 13);
$t2742 = $t2741;
if ($t2742) { break 2; }
do {
$t2743 = ($l8 < 1);
if ($t2743) { break 1; }
F61::run(($l5 + 9720) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2870, 0);
$l2 = 1;
break 263;
} while (false);
do {
do {
do {
do {
$t2744 = __loadI328U($l2);
$t2745 = ($t2744 + 4294967181) & 0xFFFFFFFF;
if ($t2745 === 0) { break 2; } elseif ($t2745 === 1) { break 4; } elseif ($t2745 === 2) { break 4; } elseif ($t2745 === 3) { break 1; } else { break 4; }
} while (false);
$t2746 = __loadI328U(((((($l8 < -6917529027641081856)) ? (($l5 + 9720) & 0xFFFFFFFF) : $l10) + 9) & 0xFFFFFFFF));
$l3 = $t2746;
$t2747 = ($l3 === 108);
if ($t2747) { break 2; }
$t2748 = ($l3 !== 114);
if ($t2748) { break 3; }
$t2749 = F20::run($l2, 268051, 11);
$t2750 = $t2749;
if ($t2750) { break 3; }
$t2751 = ($l8 < 1);
if ($t2751) { break 8; }
break 7;
} while (false);
$t2752 = F20::run($l2, 268039, 11);
$t2753 = $t2752;
if ($t2753) { break 2; }
$t2754 = ($l8 >= 1);
if ($t2754) { break 6; }
break 7;
} while (false);
$t2755 = F20::run($l2, 266209, 11);
$t2756 = ($t2755 === 0);
if ($t2756) { break 3; }
} while (false);
$t2757 = F20::run($l2, 266197, 11);
$l3 = (int)(($t2757 === 0));
} while (false);
do {
$t2758 = ($l8 < 1);
if ($t2758) { break 1; }
F61::run(($l5 + 9720) & 0xFFFFFFFF);
} while (false);
$t2759 = ($l3 === 0);
if ($t2759) { break 251; }
break 2;
} while (false);
$t2760 = ($l8 < 1);
if ($t2760) { break 1; }
F61::run(($l5 + 9720) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2870, 2);
$l2 = 1;
break 259;
} while (false);
F61::run(($l5 + 9720) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
__storeI328($l0 + 2870, 1);
break 257;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t2761 = __loadI64($l5 + 12816);
$l8 = $t2761;
$l9 = (__shru64($l8, 56)) & 31;
$t2762 = __loadI64($l5 + 12808);
$l7 = $t2762;
$l2 = (int)(($l8 < -6917529027641081856));
$t2763 = ((($l2) ? $l9 : $l7) !== 4);
if ($t2763) { break 1; }
$t2764 = __loadI32($l5 + 12800);
$t2765 = __loadI32((($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2764));
$t2766 = ($t2765 === 1701736302);
if ($t2766) { break 2; }
} while (false);
__storeI64($l5 + 7432, 0);
__storeI64($l5 + 7424, 9);
__storeI32($l5 + 7420, 0);
__storeI32($l5 + 7416, 302483);
$t2767 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 7416) & 0xFFFFFFFF);
$t2768 = (($t2767 & 1) === 0);
if ($t2768) { break 2; }
$t2769 = __loadI64($l5 + 12816);
$l8 = $t2769;
$l9 = (__shru64($l8, 56)) & 31;
$t2770 = __loadI64($l5 + 12808);
$l7 = $t2770;
} while (false);
$l2 = 0;
do {
$l10 = (int)(($l8 < -6917529027641081856));
$t2771 = ((($l10) ? $l9 : $l7) !== 4);
if ($t2771) { break 1; }
$t2772 = __loadI32($l5 + 12800);
$t2773 = __loadI32((($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2772));
$l2 = (int)(($t2773 === 1701736302));
} while (false);
do {
$t2774 = ($l8 < 1);
if ($t2774) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2775 = ($l2 === 0);
if ($t2775) { break 2; }
__storeI64($l5 + 9676, 0);
__storeI32($l5 + 9672, 309776);
__storeI64($l5 + 9684, 0);
__storeI32($l5 + 9692, 0);
break 3;
} while (false);
$t2776 = __loadI64($l5 + 12816);
$t2777 = ($t2776 < 1);
if ($t2777) { break 256; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
break 255;
} while (false);
$t2778 = __loadI64($l3 + 16);
$l8 = $t2778;
__storeI64($l5 + 9688, $l8);
$t2779 = __loadI64($l3 + 8);
__storeI64($l5 + 9680, $t2779);
$t2780 = __loadI64($l3);
__storeI64($l5 + 9672, $t2780);
do {
$t2781 = ($l8 > 0);
if ($t2781) { break 1; }
$t2782 = ($l8 !== -5764607523034234880);
if ($t2782) { break 2; }
} while (false);
F179::run(($l5 + 9672) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 1776) & 0xFFFFFFFF;
do {
$t2783 = __loadI64($l0 + 1792);
$t2784 = ($t2783 < 1);
if ($t2784) { break 1; }
F61::run($l3);
} while (false);
$t2785 = __loadI64($l5 + 9688);
__storeI64($l3 + 16, $t2785);
$t2786 = __loadI64($l5 + 9680);
__storeI64($l3 + 8, $t2786);
$t2787 = __loadI64($l5 + 9672);
__storeI64($l3, $t2787);
$l2 = 1;
break 255;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7456, 0);
__storeI64($l5 + 7448, 37);
__storeI32($l5 + 7444, 0);
__storeI32($l5 + 7440, 284686);
do {
$t2788 = F1018::run(($l5 + 7440) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t2789 = $t2788 & 1;
if ($t2789) { break 1; }
$t2790 = __loadI64($l5 + 12816);
$t2791 = ($t2790 < 1);
if ($t2791) { break 253; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
break 252;
} while (false);
$l3 = 0;
do {
do {
do {
$t2792 = __loadI64($l5 + 12816);
$l8 = $t2792;
$t2793 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$t2794 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t2793) !== 9);
if ($t2794) { break 1; }
do {
$t2795 = __loadI32($l5 + 12800);
$l3 = ($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2795;
$t2796 = F20::run($l3, 264963, 9);
$t2797 = $t2796;
if ($t2797) { break 1; }
$l3 = 1;
$t2798 = ($l8 >= 1);
if ($t2798) { break 3; }
break 4;
} while (false);
$t2799 = F20::run($l3, 267489, 9);
$l3 = (int)(($t2799 === 0));
} while (false);
$t2800 = ($l8 < 1);
if ($t2800) { break 2; }
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2858, $l3);
$l2 = 1;
break 253;
} while (false);
F179::run(($l5 + 9696) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 1752) & 0xFFFFFFFF;
do {
$t2801 = __loadI64($l0 + 1768);
$t2802 = ($t2801 < 1);
if ($t2802) { break 1; }
F61::run($l3);
} while (false);
$t2803 = __loadI64($l5 + 9712);
__storeI64($l3 + 16, $t2803);
$t2804 = __loadI64($l5 + 9704);
__storeI64($l3 + 8, $t2804);
$t2805 = __loadI64($l5 + 9696);
__storeI64($l3, $t2805);
$l3 = 0;
do {
$t2806 = __loadI64($l5 + 12840);
$l8 = $t2806;
$t2807 = __loadI64($l5 + 12832);
$l2 = (int)(($l8 < -6917529027641081856));
$t2808 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t2807) !== 4);
if ($t2808) { break 1; }
$t2809 = __loadI32($l5 + 12824);
$t2810 = __loadI32((($l2) ? (($l5 + 12824) & 0xFFFFFFFF) : $t2809));
$l3 = (int)(($t2810 === 1802723693));
} while (false);
do {
$t2811 = ($l8 < 1);
if ($t2811) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
do {
$t2812 = ($l3 === 0);
if ($t2812) { break 1; }
__storeI64($l5 + 7480, 0);
__storeI64($l5 + 7472, 9);
__storeI32($l5 + 7468, 0);
__storeI32($l5 + 7464, 264963);
$t2813 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 7464) & 0xFFFFFFFF);
$l3 = $t2813;
do {
$t2814 = __loadI64($l5 + 12816);
$t2815 = ($t2814 < 1);
if ($t2815) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
__storeI328($l0 + 2858, $l3 & 1);
break 252;
} while (false);
$t2816 = __loadI64($l5 + 12816);
$t2817 = ($t2816 < 1);
if ($t2817) { break 142; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
$l2 = 1;
break 251;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2818 = __loadI64($l5 + 12912);
$l11 = $t2818;
$t2819 = __loadI64($l5 + 12904);
$l7 = $t2819;
$l13 = 0;
$l2 = 0;
$t2820 = __loadI32($l5 + 12896);
$l12 = $t2820;
$l3 = $l12;
$l1 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2821 = ($l7 === $l8);
if ($t2821) { break 2; }
F59::run(($l5 + 3968) & 0xFFFFFFFF, $l3);
$t2822 = __loadI64($l5 + 3984);
$l9 = $t2822;
__storeI64($l5 + 7528, $l9);
$t2823 = __loadI64($l5 + 3976);
__storeI64($l5 + 7520, $t2823);
$t2824 = __loadI64($l5 + 3968);
__storeI64($l5 + 7512, $t2824);
$t2825 = F1808::run(($l5 + 7512) & 0xFFFFFFFF);
$l10 = $t2825 & 255;
do {
$t2826 = ($l9 < 1);
if ($t2826) { break 1; }
F61::run(($l5 + 7512) & 0xFFFFFFFF);
} while (false);
do {
$t2827 = ($l10 === 16);
if ($t2827) { break 1; }
do {
$t2828 = __ltu64($l8, $l13);
if ($t2828) { break 1; }
F68::run(($l5 + 3952) & 0xFFFFFFFF, $l1, $l8, $l13, 1, 81219597);
$t2829 = __loadI32($l5 + 3952);
$l1 = $t2829;
$t2830 = __loadI64($l5 + 3960);
$l13 = $t2830;
} while (false);
__storeI328((($l1 + $l2) & 0xFFFFFFFF), $l10);
$l8 = __add64($l8, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F69::run($l12, $l7, $l11);
$t2831 = ($l13 === 0);
if ($t2831) { break 249; }
F70::run($l1);
break 248;
} while (false);
F69::run($l12, $l7, $l11);
do {
$t2832 = ($l7 === 0);
if ($t2832) { break 1; }
do {
$t2833 = __loadI64($l0 + 1744);
$t2834 = ($t2833 === 0);
if ($t2834) { break 1; }
$t2835 = __loadI6432U($l0 + 1728);
F70::run($t2835);
} while (false);
__storeI64($l0 + 1744, $l13);
__storeI64($l0 + 1736, $l7);
__storeI32($l0 + 1732, 0);
__storeI32($l0 + 1728, $l1);
$l2 = 1;
break 250;
} while (false);
$t2836 = ($l13 === 0);
if ($t2836) { break 248; }
F70::run($l1);
break 247;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t2837 = __loadI32($l0 + 2844);
F79::run(($l5 + 9744) & 0xFFFFFFFF, $l3, $t2837, $l4);
$t2838 = __loadI328U($l5 + 9744);
$t2839 = ($t2838 === 0);
if ($t2839) { break 237; }
$l3 = ($l0 + 1704) & 0xFFFFFFFF;
$l2 = ($l5 + 9752) & 0xFFFFFFFF;
do {
$t2840 = __loadI64($l0 + 1720);
$t2841 = ($t2840 === 0);
if ($t2841) { break 1; }
$t2842 = __loadI6432U($l3);
F70::run($t2842);
} while (false);
$t2843 = __loadI64($l2 + 16);
__storeI64($l3 + 16, $t2843);
$t2844 = __loadI64($l2 + 8);
__storeI64($l3 + 8, $t2844);
$t2845 = __loadI64($l2);
__storeI64($l3, $t2845);
$l2 = 1;
break 247;
} while (false);
$t2846 = __loadI32($l5 + 12800);
$t2847 = __loadI32((($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2846));
$l2 = (int)(($t2847 !== 1701736302));
} while (false);
do {
$t2848 = ($l8 < 1);
if ($t2848) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2849 = __loadI64($l5 + 9784);
$l8 = $t2849;
do {
$t2850 = ($l2 === 0);
if ($t2850) { break 1; }
F687::run(($l5 + 7536) & 0xFFFFFFFF, $l3, 44);
$t2851 = __loadI32($l5 + 7536);
$t2852 = __loadI64($l5 + 7544);
$l9 = $t2852;
$t2853 = __loadI64($l5 + 7552);
F69::run($t2851, $l9, $t2853);
$t2854 = ($l8 === $l9);
if ($t2854) { break 1; }
$t2855 = __loadI64($l5 + 9792);
$t2856 = ($t2855 === 0);
if ($t2856) { break 245; }
$t2857 = __loadI6432U($l5 + 9776);
F70::run($t2857);
break 244;
} while (false);
$l8 = __add64($l8, 1);
$t2858 = __loadI32($l5 + 9776);
$l10 = $t2858;
$l3 = ($l10 + 24) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l8, -1);
$t2859 = ($l8 === 0);
if ($t2859) { break 2; }
do {
$t2860 = __loadI328U((($l3 + 12) & 0xFFFFFFFF));
$t2861 = $t2860 & 1;
if ($t2861) { break 1; }
$t2862 = __loadF64($l3);
$t2863 = ($t2862 != (0.0));
if ($t2863) { break 1; }
$l2 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 40) & 0xFFFFFFFF;
$t2864 = __loadF64($l2);
$t2865 = (((int)(($t2864 < (0.0)))) === 0);
if ($t2865) { continue 2; }
} while (false);
break;
}
$t2866 = __loadI64($l5 + 9792);
$t2867 = ($t2866 === 0);
if ($t2867) { break 245; }
F70::run($l10);
break 244;
} while (false);
$l3 = ($l0 + 1680) & 0xFFFFFFFF;
do {
$t2868 = __loadI64($l0 + 1696);
$t2869 = ($t2868 === 0);
if ($t2869) { break 1; }
$t2870 = __loadI6432U($l3);
F70::run($t2870);
} while (false);
$t2871 = __loadI64($l5 + 9792);
__storeI64($l3 + 16, $t2871);
$t2872 = __loadI64($l5 + 9784);
__storeI64($l3 + 8, $t2872);
$t2873 = __loadI64($l5 + 9776);
__storeI64($l3, $t2873);
$l2 = 1;
break 245;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t2874 = $l3;
if ($t2874 === 0) { break 1; } elseif ($t2874 === 1) { break 2; } else { break 245; }
} while (false);
__storeI328($l0 + 2931, 0);
$l2 = 1;
break 244;
} while (false);
__storeI328($l0 + 2931, 1);
$l2 = 1;
break 243;
} while (false);
F1134::run($l3, $l8, $l9);
$l3 = 0;
do {
do {
$t2875 = __loadI64($l5 + 12816);
$l8 = $t2875;
$t2876 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$l9 = __add64((($l2) ? ((__shru64($l8, 56)) & 31) : $t2876), -4);
$t2877 = __ltu64(2, $l9);
if ($t2877) { break 1; }
$t2878 = __loadI32($l5 + 12800);
$l2 = ($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2878;
do {
do {
$t2879 = ($l9 & 0xFFFFFFFF);
if ($t2879 === 0) { break 1; } elseif ($t2879 === 1) { break 3; } elseif ($t2879 === 2) { break 2; } else { break 1; }
} while (false);
$t2880 = __loadI32($l2);
$t2881 = ($t2880 !== 1701736302);
if ($t2881) { break 2; }
$t2882 = ($l8 < 1);
if ($t2882) { break 3; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
break 3;
} while (false);
$t2883 = F20::run($l2, 268421, 6);
$l3 = (int)(($t2883 === 0));
} while (false);
do {
$t2884 = ($l8 < 1);
if ($t2884) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2885 = ($l3 === 0);
if ($t2885) { break 233; }
} while (false);
$t2886 = __loadI32($l0 + 2496);
$t2887 = __loadI64($l0 + 2504);
$t2888 = __loadI64($l0 + 2512);
F1134::run($t2886, $t2887, $t2888);
__storeI64($l0 + 2512, 0);
__storeI64($l0 + 2504, 0);
__storeI64($l0 + 2496, 0);
$l2 = 1;
break 242;
} while (false);
$t2889 = __loadI32($l5 + 9804);
$l2 = $t2889;
do {
$t2890 = __loadI64($l5 + 12816);
$t2891 = ($t2890 < 1);
if ($t2891) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2892 = __loadI32($l0 + 2496);
$t2893 = __loadI64($l0 + 2504);
$t2894 = __loadI64($l0 + 2512);
F1134::run($t2892, $t2893, $t2894);
__storeI64($l0 + 2512, $l9);
__storeI64($l0 + 2504, $l8);
__storeI32($l0 + 2500, $l2);
__storeI32($l0 + 2496, $l3);
$l2 = 1;
break 241;
} while (false);
$t2895 = F1085::run(($l5 + 12800) & 0xFFFFFFFF);
$l8 = $t2895;
do {
$t2896 = __loadI64($l5 + 12816);
$t2897 = ($t2896 < 1);
if ($t2897) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t2898 = (($l8 & 255) !== 1);
if ($t2898) { break 240; }
$l8 = __shru64($l8, 32);
$t2899 = ((((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) >= 64);
if ($t2899) { break 240; }
__storeI648($l0 + 2933, $l8);
$l2 = 1;
break 240;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t2900 = $l3;
if ($t2900 === 0) { break 1; } elseif ($t2900 === 1) { break 2; } elseif ($t2900 === 2) { break 3; } else { break 241; }
} while (false);
__storeI328($l0 + 2930, 0);
$l2 = 1;
break 240;
} while (false);
__storeI328($l0 + 2930, 1);
$l2 = 1;
break 239;
} while (false);
__storeI328($l0 + 2930, 2);
$l2 = 1;
break 238;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t2901 = $l3;
if ($t2901 === 0) { break 1; } elseif ($t2901 === 1) { break 2; } elseif ($t2901 === 2) { break 3; } else { break 239; }
} while (false);
__storeI328($l0 + 2929, 0);
$l2 = 1;
break 238;
} while (false);
__storeI328($l0 + 2929, 1);
$l2 = 1;
break 237;
} while (false);
__storeI328($l0 + 2929, 2);
$l2 = 1;
break 236;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2902 = __loadI64($l5 + 12912);
$l7 = $t2902;
$t2903 = __loadI32($l5 + 12896);
$l2 = $t2903;
do {
$t2904 = __loadI64($l5 + 12904);
$l9 = $t2904;
$t2905 = __ltu64(1, $l9);
if ($t2905) { break 1; }
do {
do {
$t2906 = ($l9 & 0xFFFFFFFF);
if ($t2906 === 0) { break 1; } elseif ($t2906 === 1) { break 2; } else { break 1; }
} while (false);
F69::run($l2, 0, $l7);
break 234;
} while (false);
$t2907 = __loadI64($l2 + 16);
$l8 = $t2907;
$t2908 = __loadI64($l2 + 8);
$l3 = (int)(($l8 < -6917529027641081856));
$t2909 = ((($l3) ? ((__shru64($l8, 56)) & 31) : $t2908) !== 4);
if ($t2909) { break 1; }
$t2910 = __loadI32($l2);
$t2911 = __loadI32((($l3) ? $l2 : $t2910));
$t2912 = ($t2911 !== 1701736302);
if ($t2912) { break 1; }
F69::run($l2, 1, $l7);
__storeI3216($l0 + 2863, 0);
$l2 = 1;
break 235;
} while (false);
$l10 = 0;
$l8 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l2 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2913 = ($l9 === $l8);
if ($t2913) { break 2; }
__storeI64($l5 + 7648, 0);
__storeI64($l5 + 7640, 52);
__storeI32($l5 + 7636, 0);
__storeI32($l5 + 7632, 292018);
do {
$t2914 = F58::run(($l5 + 7632) & 0xFFFFFFFF, $l3);
$t2915 = $t2914;
if ($t2915 === 0) { break 4; } elseif ($t2915 === 1) { break 4; } elseif ($t2915 === 2) { break 7; } elseif ($t2915 === 3) { break 5; } elseif ($t2915 === 4) { break 1; } elseif ($t2915 === 5) { break 1; } elseif ($t2915 === 6) { break 1; } else { break 6; }
} while (false);
$l8 = __add64($l8, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F69::run($l2, $l9, $l7);
__storeI328($l0 + 2864, $l10 & 1);
__storeI328($l0 + 2863, $l1 & 1);
$l2 = 1;
break 240;
} while (false);
$l8 = __add64($l8, 1);
$l10 = 1;
break 4;
} while (false);
$l8 = __add64($l8, 1);
$l10 = 1;
continue 4;
} while (false);
F69::run($l2, $l9, $l7);
break 235;
} while (false);
$l8 = __add64($l8, 1);
} while (false);
$l1 = 1;
continue 1;
}
} while (false);
F687::run(($l5 + 9856) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF, 44);
do {
$t2916 = __loadI64($l5 + 12816);
$t2917 = ($t2916 < 1);
if ($t2917) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2918 = __loadI32($l5 + 9856);
$l1 = $t2918;
do {
$t2919 = __loadI64($l5 + 9864);
$l13 = $t2919;
$t2920 = (((int)(($l13 === 0))) === 0);
if ($t2920) { break 1; }
$t2921 = __loadI64($l5 + 9872);
F69::run($l1, 0, $t2921);
break 232;
} while (false);
$t2922 = __loadI64($l5 + 9872);
$l11 = $t2922;
$l9 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l2 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2923 = ($l13 === $l9);
if ($t2923) { break 2; }
F59::run(($l5 + 3928) & 0xFFFFFFFF, $l3);
$t2924 = __loadI64($l5 + 3944);
$l8 = $t2924;
__storeI64($l5 + 9848, $l8);
$t2925 = __loadI64($l5 + 3936);
$l7 = $t2925;
__storeI64($l5 + 9840, $l7);
$t2926 = __loadI64($l5 + 3928);
__storeI64($l5 + 9832, $t2926);
do {
$t2927 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l7) === 0))) === 0);
if ($t2927) { break 1; }
do {
$t2928 = ($l8 < 1);
if ($t2928) { break 1; }
F61::run(($l5 + 9832) & 0xFFFFFFFF);
} while (false);
F69::run($l1, $l13, $l11);
break 235;
} while (false);
__storeI64($l5 + 7696, 0);
__storeI64($l5 + 7688, 81);
__storeI32($l5 + 7684, 0);
__storeI32($l5 + 7680, 290060);
do {
$t2929 = F1018::run(($l5 + 7680) & 0xFFFFFFFF, ($l5 + 9832) & 0xFFFFFFFF);
$t2930 = $t2929 & 1;
if ($t2930) { break 1; }
__storeI64($l5 + 7672, 0);
__storeI64($l5 + 7664, 85);
__storeI32($l5 + 7660, 0);
__storeI32($l5 + 7656, 286331);
$t2931 = F1018::run(($l5 + 7656) & 0xFFFFFFFF, ($l5 + 9832) & 0xFFFFFFFF);
$l10 = $t2931;
do {
$t2932 = ($l8 < 1);
if ($t2932) { break 1; }
F61::run(($l5 + 9832) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l9, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l2 = $l10 | $l2;
continue 2;
} while (false);
break;
}
$l9 = __add64($l9, 1);
$l12 = 1;
$t2933 = ($l8 < 1);
if ($t2933) { continue 2; }
F61::run(($l5 + 9832) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
F69::run($l1, $l13, $l11);
__storeI328($l0 + 2862, $l12 & 1);
__storeI328($l0 + 2861, $l2 & 1);
$l2 = 1;
break 233;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2934 = ($l3 === 16);
if ($t2934) { break 221; }
__storeI328($l0 + 2860, $l3);
$l2 = 1;
break 231;
} while (false);
$l3 = ($l0 + 1824) & 0xFFFFFFFF;
do {
$t2935 = __loadI64($l0 + 1840);
$t2936 = ($t2935 === 0);
if ($t2936) { break 1; }
$t2937 = __loadI6432U($l3);
F70::run($t2937);
} while (false);
$t2938 = __loadI64($l5 + 9904);
__storeI64($l3 + 16, $t2938);
$t2939 = __loadI64($l5 + 9896);
__storeI64($l3 + 8, $t2939);
$t2940 = __loadI64($l5 + 9888);
__storeI64($l3, $t2940);
$l2 = 1;
break 230;
} while (false);
$l12 = 1;
$l6 = 0;
$l8 = 0;
$t2941 = __loadI64($l5 + 9952);
$l13 = $t2941;
$l10 = 0;
$l19 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l16 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2942 = ($l7 === $l8);
if ($t2942) { break 2; }
F60::run(($l5 + 3904) & 0xFFFFFFFF, $l3);
$t2943 = __loadI64($l5 + 3920);
$l9 = $t2943;
__storeI64($l5 + 9928, $l9);
$t2944 = __loadI64($l5 + 3912);
__storeI64($l5 + 9920, $t2944);
$t2945 = __loadI64($l5 + 3904);
__storeI64($l5 + 9912, $t2945);
$t2946 = F1245::run(($l5 + 9912) & 0xFFFFFFFF);
$l2 = $t2946 & 255;
do {
$t2947 = ($l9 < 1);
if ($t2947) { break 1; }
F61::run(($l5 + 9912) & 0xFFFFFFFF);
} while (false);
$t2948 = ($l2 === 3);
if ($t2948) { break 3; }
$l8 = __add64($l8, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l1 = $l10 & 1;
$l10 = 1;
$l12 = $l2;
$t2949 = ($l1 === 0);
if ($t2949) { continue 1; }
break 4;
}
} while (false);
F69::run($l16, $l7, $l13);
$t2950 = ((($l10 | $l6) & 1) === 0);
if ($t2950) { break 222; }
__storeI328($l0 + 2859, $l12);
__storeF64($l0 + 2624, $l19);
$l2 = 1;
break 232;
} while (false);
F80::run(($l5 + 3888) & 0xFFFFFFFF, $l3, $l4);
$t2951 = __loadI64($l5 + 3888);
$t2952 = ($t2951 !== 1);
if ($t2952) { break 1; }
$l8 = __add64($l8, 1);
$t2953 = __loadI64($l5 + 3896);
$l19 = \unpack('e', \pack('q', $t2953))[1];
$l3 = $l6 | ((int)(($l19 < (0.0))));
$l6 = 1;
$t2954 = (($l3 & 1) === 0);
if ($t2954) { continue 2; }
} while (false);
break;
}
F69::run($l16, $l7, $l13);
break 227;
} while (false);
$t2955 = __loadI32($l5 + 12800);
$t2956 = __loadI32((($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2955));
$l2 = (int)(($t2956 === 1869903201));
} while (false);
do {
$t2957 = ($l8 < 1);
if ($t2957) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2958 = ($l2 === 0);
if ($t2958) { break 1; }
__storeI32($l0 + 2831, 0);
__storeI328($l0 + 2830, 0);
$l2 = 1;
break 228;
} while (false);
$t2959 = __loadI32($l0 + 2844);
$t2960 = F67::run($l3, $t2959);
$l8 = $t2960;
$t2961 = (($l8 & 255) !== 1);
if ($t2961) { break 217; }
__storeI328($l0 + 2830, 1);
__storeI6432($l0 + 2831, __shru64($l8, 8));
$l2 = 1;
break 227;
} while (false);
$t2962 = __loadI32($l5 + 12800);
$t2963 = __loadI32((($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2962));
$l2 = (int)(($t2963 === 1701736302));
} while (false);
do {
$t2964 = ($l8 < 1);
if ($t2964) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t2965 = ($l2 === 0);
if ($t2965) { break 1; }
do {
$t2966 = __loadI64($l0 + 1912);
$t2967 = ($t2966 < 1);
if ($t2967) { break 1; }
F61::run(($l0 + 1896) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1900, 0);
__storeI32($l0 + 1896, 309776);
__storeI64($l0 + 1908, 0);
__storeI32($l0 + 1916, 0);
$l2 = 1;
break 226;
} while (false);
F703::run(($l5 + 3560) & 0xFFFFFFFF, $l3, 0);
$t2968 = __loadI64($l5 + 3576);
$l8 = $t2968;
__storeI64($l5 + 9976, $l8);
$t2969 = __loadI64($l5 + 3568);
$l9 = $t2969;
__storeI64($l5 + 9968, $l9);
$t2970 = __loadI64($l5 + 3560);
__storeI64($l5 + 9960, $t2970);
do {
$t2971 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) === 0);
if ($t2971) { break 1; }
$l3 = ($l0 + 1896) & 0xFFFFFFFF;
do {
$t2972 = __loadI64($l0 + 1912);
$t2973 = ($t2972 < 1);
if ($t2973) { break 1; }
F61::run($l3);
} while (false);
$t2974 = __loadI64($l5 + 9976);
__storeI64($l3 + 16, $t2974);
$t2975 = __loadI64($l5 + 9968);
__storeI64($l3 + 8, $t2975);
$t2976 = __loadI64($l5 + 9960);
__storeI64($l3, $t2976);
$l2 = 1;
break 226;
} while (false);
$t2977 = ($l8 < 1);
if ($t2977) { break 224; }
F61::run(($l5 + 9960) & 0xFFFFFFFF);
break 223;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t2978 = $l3;
if ($t2978 === 0) { break 1; } elseif ($t2978 === 1) { break 1; } elseif ($t2978 === 2) { break 2; } elseif ($t2978 === 3) { break 2; } else { break 225; }
} while (false);
__storeI328($l0 + 2927, 1);
$l2 = 1;
break 224;
} while (false);
__storeI328($l0 + 2927, 0);
$l2 = 1;
break 223;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
do {
$t2979 = __loadI64($l5 + 12816);
$l8 = $t2979;
$t2980 = __loadI64($l5 + 12808);
$l3 = (int)(($l8 < -6917529027641081856));
$t2981 = ((($l3) ? ((__shru64($l8, 56)) & 31) : $t2980) !== 4);
if ($t2981) { break 1; }
$t2982 = __loadI32($l5 + 12800);
$t2983 = __loadI32((($l3) ? (($l5 + 12800) & 0xFFFFFFFF) : $t2982));
$t2984 = ($t2983 !== 1701736302);
if ($t2984) { break 1; }
do {
$t2985 = ($l8 < 1);
if ($t2985) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2925, 0);
__storeI32($l0 + 2824, 0);
$l2 = 1;
break 222;
} while (false);
F77::run(($l5 + 3544) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t2986 = __loadI64($l5 + 3552);
$l9 = $t2986;
$t2987 = __loadI64($l5 + 3544);
$l8 = $t2987;
do {
$t2988 = __loadI64($l5 + 12816);
$t2989 = ($t2988 < 1);
if ($t2989) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t2990 = ($l8 !== 1);
if ($t2990) { break 221; }
$l19 = \unpack('e', \pack('q', $l9))[1];
$t2991 = (((int)(($l19 >= (1.0)))) === 0);
if ($t2991) { break 221; }
$t2992 = ((__ftrunc($l19)) != $l19);
if ($t2992) { break 221; }
__storeI328($l0 + 2925, (int)(($l10 === 169)));
__storeI32($l0 + 2824, __sat_u32($l19));
$l2 = 1;
break 221;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t2993 = __loadI32($l5 + 9984);
$l2 = $t2993;
do {
$t2994 = __loadI64($l5 + 9992);
$l9 = $t2994;
$t2995 = ($l9 !== 0);
if ($t2995) { break 1; }
$t2996 = __loadI64($l5 + 10000);
F69::run($l2, 0, $t2996);
break 218;
} while (false);
__storeI64($l5 + 7744, 0);
__storeI64($l5 + 7736, 24);
__storeI32($l5 + 7732, 0);
__storeI32($l5 + 7728, 279049);
$l3 = ($l2 + 4294967272) & 0xFFFFFFFF;
$l8 = -1;
$t2997 = __loadI64($l5 + 10000);
$l7 = $t2997;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l8 = __add64($l8, 1);
$t2998 = ($l9 !== $l8);
if ($t2998) { break 1; }
F69::run($l2, $l9, $l7);
$l2 = 1;
break 221;
} while (false);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t2999 = F1018::run(($l5 + 7728) & 0xFFFFFFFF, $l3);
$t3000 = $t2999 & 1;
if ($t3000) { continue 1; }
break;
}
F69::run($l2, $l9, $l7);
break 217;
} while (false);
F59::run(($l5 + 3520) & 0xFFFFFFFF, $l3);
$t3001 = __loadI64($l5 + 3536);
$l13 = $t3001;
__storeI64($l5 + 10096, $l13);
$t3002 = __loadI64($l5 + 3528);
__storeI64($l5 + 10088, $t3002);
$t3003 = __loadI64($l5 + 3520);
__storeI64($l5 + 10080, $t3003);
F60::run(($l5 + 3496) & 0xFFFFFFFF, ($l5 + 10080) & 0xFFFFFFFF);
$t3004 = __loadI64($l5 + 3512);
$l9 = $t3004;
__storeI64($l5 + 10072, $l9);
$t3005 = __loadI64($l5 + 3504);
$l7 = $t3005;
__storeI64($l5 + 10064, $l7);
$t3006 = __loadI32($l5 + 3500);
__storeI32($l5 + 10060, $t3006);
$t3007 = __loadI32($l5 + 3496);
$l10 = $t3007;
__storeI32($l5 + 10056, $l10);
$l2 = 0;
do {
$l1 = (int)(($l9 < -6917529027641081856));
$t3008 = ((($l1) ? ((__shru64($l9, 56)) & 31) : $l7) !== 4);
if ($t3008) { break 1; }
$t3009 = __loadI32((($l1) ? (($l5 + 10056) & 0xFFFFFFFF) : $l10));
$l2 = (int)(($t3009 === 1701736302));
} while (false);
do {
$t3010 = ($l9 < 1);
if ($t3010) { break 1; }
F61::run(($l5 + 10056) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3011 = ($l2 === 0);
if ($t3011) { break 1; }
do {
$t3012 = ($l13 < 1);
if ($t3012) { break 1; }
F61::run(($l5 + 10080) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 10036, 0);
__storeI32($l5 + 10032, 309776);
__storeI64($l5 + 10044, 0);
__storeI32($l5 + 10052, 0);
break 2;
} while (false);
$t3013 = __loadI64($l5 + 10096);
__storeI64($l5 + 10048, $t3013);
$t3014 = __loadI64($l5 + 10088);
__storeI64($l5 + 10040, $t3014);
$t3015 = __loadI64($l5 + 10080);
__storeI64($l5 + 10032, $t3015);
} while (false);
do {
do {
$t3016 = ($l8 !== 2);
if ($t3016) { break 1; }
F59::run(($l5 + 3472) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t3017 = __loadI64($l5 + 3488);
$l8 = $t3017;
__storeI64($l5 + 7792, $l8);
$t3018 = __loadI64($l5 + 3480);
__storeI64($l5 + 7784, $t3018);
$t3019 = __loadI64($l5 + 3472);
__storeI64($l5 + 7776, $t3019);
$t3020 = __loadI64($l5 + 10120);
F69::run($l3, 2, $t3020);
F60::run(($l5 + 3448) & 0xFFFFFFFF, ($l5 + 7776) & 0xFFFFFFFF);
$t3021 = __loadI64($l5 + 3464);
$l9 = $t3021;
__storeI64($l5 + 10024, $l9);
$t3022 = __loadI64($l5 + 3456);
__storeI64($l5 + 10016, $t3022);
$t3023 = __loadI64($l5 + 3448);
__storeI64($l5 + 10008, $t3023);
do {
$t3024 = ($l8 < 1);
if ($t3024) { break 1; }
F61::run(($l5 + 7776) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 7768, 0);
__storeI64($l5 + 7760, 25);
__storeI32($l5 + 7756, 0);
__storeI32($l5 + 7752, 290431);
$t3025 = F58::run(($l5 + 7752) & 0xFFFFFFFF, ($l5 + 10008) & 0xFFFFFFFF);
$l2 = $t3025;
do {
$t3026 = ($l9 < 1);
if ($t3026) { break 1; }
F61::run(($l5 + 10008) & 0xFFFFFFFF);
} while (false);
$t3027 = ($l2 < 3);
if ($t3027) { break 2; }
$t3028 = __loadI64($l5 + 10048);
$t3029 = ($t3028 < 1);
if ($t3029) { break 219; }
F61::run(($l5 + 10032) & 0xFFFFFFFF);
break 218;
} while (false);
$t3030 = __loadI64($l5 + 10120);
F69::run($l3, 1, $t3030);
$l2 = 0;
} while (false);
$l3 = ($l0 + 2376) & 0xFFFFFFFF;
do {
$t3031 = __loadI64($l0 + 2392);
$t3032 = ($t3031 < 1);
if ($t3032) { break 1; }
F61::run($l3);
} while (false);
$t3033 = __loadI64($l5 + 10048);
__storeI64($l3 + 16, $t3033);
$t3034 = __loadI64($l5 + 10040);
__storeI64($l3 + 8, $t3034);
$t3035 = __loadI64($l5 + 10032);
__storeI64($l3, $t3035);
__storeI328($l0 + 2921, $l2);
$l2 = 1;
break 218;
} while (false);
$t3036 = __loadI32($l5 + 12800);
$t3037 = __loadI32((($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3036));
$l2 = (int)(($t3037 === 1701736302));
} while (false);
do {
$t3038 = ($l8 < 1);
if ($t3038) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t3039 = ($l2 === 0);
if ($t3039) { break 1; }
do {
$t3040 = __loadI64($l0 + 2392);
$t3041 = ($t3040 < 1);
if ($t3041) { break 1; }
F61::run(($l0 + 2376) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2380, 0);
__storeI32($l0 + 2376, 309776);
__storeI64($l0 + 2388, 0);
__storeI32($l0 + 2396, 0);
$l2 = 1;
break 217;
} while (false);
F59::run(($l5 + 3424) & 0xFFFFFFFF, $l3);
$t3042 = __loadI64($l5 + 3440);
$l8 = $t3042;
__storeI64($l5 + 10144, $l8);
$t3043 = __loadI64($l5 + 3432);
$l9 = $t3043;
__storeI64($l5 + 10136, $l9);
$t3044 = __loadI64($l5 + 3424);
__storeI64($l5 + 10128, $t3044);
do {
do {
do {
$t3045 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) === 0);
if ($t3045) { break 1; }
$l3 = ($l0 + 2376) & 0xFFFFFFFF;
$t3046 = __loadI64($l0 + 2392);
$t3047 = ($t3046 >= 1);
if ($t3047) { break 2; }
break 3;
} while (false);
$t3048 = ($l8 < 1);
if ($t3048) { break 217; }
F61::run(($l5 + 10128) & 0xFFFFFFFF);
break 216;
} while (false);
F61::run($l3);
} while (false);
$t3049 = __loadI64($l5 + 10144);
__storeI64($l3 + 16, $t3049);
$t3050 = __loadI64($l5 + 10136);
__storeI64($l3 + 8, $t3050);
$t3051 = __loadI64($l5 + 10128);
__storeI64($l3, $t3051);
$l2 = 1;
break 216;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t3052 = $l3;
if ($t3052 === 0) { break 1; } elseif ($t3052 === 1) { break 2; } elseif ($t3052 === 2) { break 3; } else { break 217; }
} while (false);
__storeI328($l0 + 2921, 0);
$l2 = 1;
break 216;
} while (false);
__storeI328($l0 + 2921, 1);
$l2 = 1;
break 215;
} while (false);
__storeI328($l0 + 2921, 2);
$l2 = 1;
break 214;
} while (false);
$t3053 = __loadI32($l5 + 12800);
$l2 = ($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3053;
$t3054 = __loadI32($l2);
$t3055 = ($t3054 === 1701736302);
if ($t3055) { break 2; }
$t3056 = __loadI32($l2);
$l2 = (int)(($t3056 === 1869903201));
} while (false);
do {
$t3057 = ($l8 < 1);
if ($t3057) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3058 = ($l2 === 0);
if ($t3058) { break 2; }
__storeI328($l0 + 2920, 0);
$t3059 = __loadI32($l0 + 2352);
$t3060 = __loadI64($l0 + 2360);
$t3061 = __loadI64($l0 + 2368);
F69::run($t3059, $t3060, $t3061);
__storeI64($l0 + 2368, 0);
__storeI64($l0 + 2360, 0);
__storeI64($l0 + 2352, 0);
$l2 = 1;
break 212;
} while (false);
do {
$t3062 = ($l8 < 1);
if ($t3062) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
__storeI328($l0 + 2920, 1);
$t3063 = __loadI32($l0 + 2352);
$t3064 = __loadI64($l0 + 2360);
$t3065 = __loadI64($l0 + 2368);
F69::run($t3063, $t3064, $t3065);
__storeI64($l0 + 2368, 0);
__storeI64($l0 + 2360, 0);
__storeI64($l0 + 2352, 0);
break 211;
} while (false);
F1516::run(($l5 + 10152) & 0xFFFFFFFF, $l3);
$t3066 = __loadI64($l5 + 10168);
$l11 = $t3066;
$t3067 = __loadI64($l5 + 10160);
$l7 = $t3067;
$t3068 = __loadI32($l5 + 10152);
$l12 = $t3068;
do {
$t3069 = __loadI328U($l5 + 10176);
$t3070 = $t3069;
if ($t3070) { break 1; }
F1134::run($l12, $l7, $l11);
break 209;
} while (false);
$l2 = 0;
$l3 = $l12;
$l1 = 0;
$l13 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t3071 = ($l7 === $l8);
if ($t3071) { break 1; }
do {
$t3072 = __loadI328U($l3);
$t3073 = $t3072;
if ($t3073) { break 1; }
$t3074 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
$l9 = $t3074;
__storeI64($l5 + 4120, $l9);
$t3075 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
__storeI64($l5 + 4112, $t3075);
$t3076 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
__storeI64($l5 + 4104, $t3076);
$t3077 = ($l9 > 0);
if ($t3077) { break 3; }
$t3078 = ($l9 === -5764607523034234880);
if ($t3078) { break 3; }
break 4;
} while (false);
F1134::run($l12, $l7, $l11);
F69::run($l1, $l8, $l13);
break 212;
} while (false);
F1134::run($l12, $l7, $l11);
do {
$t3079 = !__ltu64(1, $l7);
if ($t3079) { break 1; }
$t3080 = (((int)((($l7 & 1) === 0))) === 0);
if ($t3080) { break 1; }
__storeI328($l0 + 2920, 0);
$t3081 = __loadI32($l0 + 2352);
$t3082 = __loadI64($l0 + 2360);
$t3083 = __loadI64($l0 + 2368);
F69::run($t3081, $t3082, $t3083);
__storeI64($l0 + 2368, $l13);
__storeI64($l0 + 2360, $l7);
__storeI32($l0 + 2356, 0);
__storeI32($l0 + 2352, $l1);
$l2 = 1;
break 214;
} while (false);
F69::run($l1, $l7, $l13);
break 211;
} while (false);
F179::run(($l5 + 4104) & 0xFFFFFFFF);
} while (false);
do {
$t3084 = __ltu64($l8, $l13);
if ($t3084) { break 1; }
F68::run(($l5 + 3408) & 0xFFFFFFFF, $l1, $l8, $l13, 24, 81219597);
$t3085 = __loadI32($l5 + 3408);
$l1 = $t3085;
$t3086 = __loadI64($l5 + 3416);
$l13 = $t3086;
} while (false);
$l10 = ($l1 + $l2) & 0xFFFFFFFF;
$t3087 = __loadI64($l5 + 4120);
__storeI64($l10 + 16, $t3087);
$t3088 = __loadI64($l5 + 4112);
__storeI64($l10 + 8, $t3088);
$t3089 = __loadI64($l5 + 4104);
__storeI64($l10, $t3089);
$l8 = __add64($l8, 1);
$l3 = ($l3 + 112) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3090 = $l3;
if ($t3090 === 0) { break 1; } elseif ($t3090 === 1) { break 2; } else { break 210; }
} while (false);
__storeI328($l0 + 2910, 0);
$l2 = 1;
break 209;
} while (false);
__storeI328($l0 + 2910, 1);
$l2 = 1;
break 208;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3091 = $l3;
if ($t3091 === 0) { break 1; } elseif ($t3091 === 1) { break 2; } else { break 208; }
} while (false);
__storeI328($l0 + 2909, 0);
$l2 = 1;
break 207;
} while (false);
__storeI328($l0 + 2909, 1);
$l2 = 1;
break 206;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3092 = $l3;
if ($t3092 === 0) { break 1; } elseif ($t3092 === 1) { break 2; } else { break 206; }
} while (false);
__storeI328($l0 + 2924, 0);
$l2 = 1;
break 205;
} while (false);
__storeI328($l0 + 2924, 1);
$l2 = 1;
break 204;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3093 = __loadI32($l5 + 10184);
$l12 = $t3093;
do {
$t3094 = __loadI64($l5 + 10192);
$l7 = $t3094;
$t3095 = ($l7 !== 0);
if ($t3095) { break 1; }
$t3096 = __loadI64($l5 + 10200);
F69::run($l12, 0, $t3096);
break 201;
} while (false);
$l10 = 0;
$t3097 = __loadI64($l5 + 10200);
$l13 = $t3097;
$l8 = $l7;
$l2 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3098 = ($l8 === 0);
if ($t3098) { break 2; }
F59::run(($l5 + 3384) & 0xFFFFFFFF, $l2);
$t3099 = __loadI64($l5 + 3400);
$l9 = $t3099;
__storeI64($l5 + 7912, $l9);
$t3100 = __loadI64($l5 + 3392);
__storeI64($l5 + 7904, $t3100);
$t3101 = __loadI64($l5 + 3384);
__storeI64($l5 + 7896, $t3101);
$t3102 = F1245::run(($l5 + 7896) & 0xFFFFFFFF);
$l1 = $t3102 & 255;
do {
$t3103 = ($l9 < 1);
if ($t3103) { break 1; }
F61::run(($l5 + 7896) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l8, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l10 = ((int)(($l1 !== 3))) | $l10;
continue 1;
}
} while (false);
F69::run($l12, $l7, $l13);
$t3104 = (($l10 & 1) === 0);
if ($t3104) { break 192; }
F1807::run($l0, 158, $l3, $l4);
$l2 = 1;
break 202;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3105 = $l3;
if ($t3105 === 0) { break 1; } elseif ($t3105 === 1) { break 2; } else { break 202; }
} while (false);
__storeI328($l0 + 2895, 0);
$l2 = 1;
break 201;
} while (false);
__storeI328($l0 + 2895, 1);
$l2 = 1;
break 200;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3106 = __loadI32($l5 + 10232);
$l3 = $t3106;
do {
$t3107 = __loadI64($l5 + 10240);
$l8 = $t3107;
$t3108 = __ltu64(-3, (__add64($l8, -3)));
if ($t3108) { break 1; }
$t3109 = __loadI64($l5 + 10248);
F69::run($l3, $l8, $t3109);
break 197;
} while (false);
do {
do {
do {
do {
do {
$t3110 = F1810::run($l3);
$l2 = $t3110 & 255;
$t3111 = ($l2 === 10);
if ($t3111) { break 1; }
$t3112 = __ltu64(1, $l8);
if ($t3112) { break 3; }
break 2;
} while (false);
$t3113 = __loadI64($l5 + 10248);
F69::run($l3, $l8, $t3113);
break 200;
} while (false);
$t3114 = __loadI64($l3 + 16);
$l9 = $t3114;
__storeI64($l5 + 10224, $l9);
$t3115 = __loadI64($l3 + 8);
__storeI64($l5 + 10216, $t3115);
$t3116 = __loadI64($l3);
__storeI64($l5 + 10208, $t3116);
$t3117 = ($l9 > 0);
if ($t3117) { break 2; }
$t3118 = ($l9 !== -5764607523034234880);
if ($t3118) { break 3; }
break 2;
} while (false);
$t3119 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l9 = $t3119;
__storeI64($l5 + 10224, $l9);
$t3120 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l5 + 10216, $t3120);
$t3121 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l5 + 10208, $t3121);
$t3122 = ($l9 > 0);
if ($t3122) { break 1; }
$t3123 = ($l9 !== -5764607523034234880);
if ($t3123) { break 2; }
} while (false);
F179::run(($l5 + 10208) & 0xFFFFFFFF);
} while (false);
$t3124 = F83::run(($l5 + 10208) & 0xFFFFFFFF);
$l10 = $t3124 & 255;
do {
$t3125 = __loadI64($l5 + 10224);
$t3126 = ($t3125 < 1);
if ($t3126) { break 1; }
F61::run(($l5 + 10208) & 0xFFFFFFFF);
} while (false);
$t3127 = __loadI64($l5 + 10248);
F69::run($l3, $l8, $t3127);
$t3128 = ($l10 === 10);
if ($t3128) { break 188; }
__storeI328($l0 + 2888, $l10);
__storeI328($l0 + 2904, $l2);
$l2 = 1;
break 198;
} while (false);
$t3129 = __loadI32($l5 + 10256);
$t3130 = F20::run((($l8 < -6917529027641081856)) ? (($l5 + 10256) & 0xFFFFFFFF) : $t3129, 265737, 16);
$l3 = (int)(($t3130 === 0));
break 4;
} while (false);
$t3131 = __loadI32($l5 + 10256);
$t3132 = F20::run((($l8 < -6917529027641081856)) ? (($l5 + 10256) & 0xFFFFFFFF) : $t3131, 268421, 6);
$t3133 = $t3132;
if ($t3133) { break 3; }
$t3134 = ($l8 < 1);
if ($t3134) { break 4; }
F61::run(($l5 + 10256) & 0xFFFFFFFF);
break 4;
} while (false);
$t3135 = __loadI32($l5 + 10256);
$t3136 = F20::run((($l8 < -6917529027641081856)) ? (($l5 + 10256) & 0xFFFFFFFF) : $t3135, 265734, 19);
$t3137 = $t3136;
if ($t3137) { break 2; }
$t3138 = ($l8 >= 1);
if ($t3138) { break 4; }
break 5;
} while (false);
$t3139 = __loadI32($l5 + 10256);
$t3140 = __loadI32(((($l8 < -6917529027641081856)) ? (($l5 + 10256) & 0xFFFFFFFF) : $t3139));
$t3141 = ($t3140 !== 1701736302);
if ($t3141) { break 1; }
$t3142 = ($l8 >= 1);
if ($t3142) { break 3; }
break 4;
} while (false);
do {
$t3143 = ($l8 < 1);
if ($t3143) { break 1; }
F61::run(($l5 + 10256) & 0xFFFFFFFF);
} while (false);
$t3144 = $l3;
if ($t3144) { break 1; }
__storeI328($l0 + 2916, 2);
$l2 = 1;
break 193;
} while (false);
__storeI328($l0 + 2916, 0);
$l2 = 1;
break 192;
} while (false);
F61::run(($l5 + 10256) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
__storeI328($l0 + 2916, 1);
break 190;
} while (false);
F1809::run(($l0 + 1296) & 0xFFFFFFFF, ($l0 + 1248) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
break 189;
} while (false);
F1809::run(($l0 + 1632) & 0xFFFFFFFF, ($l0 + 1584) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
break 188;
} while (false);
F1809::run(($l0 + 1536) & 0xFFFFFFFF, ($l0 + 1488) & 0xFFFFFFFF, $l3, $l4);
$l2 = 1;
break 187;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t3145 = (($l8 & 255) !== 1);
if ($t3145) { break 185; }
$l3 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
$t3146 = (__s32($l3) < __s32(1));
if ($t3146) { break 185; }
__storeI32($l0 + 2816, $l3);
$l2 = 1;
break 185;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t3147 = (($l8 & 255) !== 1);
if ($t3147) { break 183; }
$l3 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
$t3148 = (__s32($l3) < __s32(1));
if ($t3148) { break 183; }
__storeI32($l0 + 2812, $l3);
$l2 = 1;
break 183;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t3149 = F1086::run($l3);
$l3 = $t3149 & 255;
$t3150 = ($l3 === 9);
if ($t3150) { break 171; }
__storeI328($l0 + 2898, $l3);
$l2 = 1;
break 181;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t3151 = F1086::run($l3);
$l3 = $t3151 & 255;
$t3152 = ($l3 === 9);
if ($t3152) { break 169; }
__storeI328($l0 + 2897, $l3);
$l2 = 1;
break 179;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t3153 = F1086::run($l3);
$l3 = $t3153 & 255;
$t3154 = ($l3 === 9);
if ($t3154) { break 167; }
__storeI328($l0 + 2896, $l3);
$l2 = 1;
break 177;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3155 = $l3;
if ($t3155 === 0) { break 1; } elseif ($t3155 === 1) { break 2; } else { break 177; }
} while (false);
__storeI328($l0 + 2894, 1);
$l2 = 1;
break 176;
} while (false);
__storeI328($l0 + 2894, 0);
$l2 = 1;
break 175;
} while (false);
$t3156 = __loadF64($l10);
__storeF64($l0 + 2728, $t3156);
$t3157 = __loadF64((($l10 + 8) & 0xFFFFFFFF));
$l19 = $t3157;
do {
$t3158 = ($l13 === 0);
if ($t3158) { break 1; }
F70::run($l10);
} while (false);
__storeF64($l0 + 2736, $l19);
$l2 = 1;
break 174;
} while (false);
$t3159 = __loadF64($l10);
$l19 = $t3159;
__storeF64($l0 + 2728, $l19);
do {
$t3160 = ($l13 === 0);
if ($t3160) { break 1; }
F70::run($l10);
} while (false);
__storeF64($l0 + 2736, $l19);
$l2 = 1;
break 173;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3161 = $l3;
if ($t3161 === 0) { break 1; } elseif ($t3161 === 1) { break 2; } else { break 173; }
} while (false);
__storeI328($l0 + 2893, 1);
$l2 = 1;
break 172;
} while (false);
__storeI328($l0 + 2893, 0);
$l2 = 1;
break 171;
} while (false);
$t3162 = __loadI32($l5 + 12800);
$t3163 = __loadI32((($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3162));
$l2 = (int)(($t3163 === 1869903201));
} while (false);
do {
$t3164 = ($l8 < 1);
if ($t3164) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3165 = ($l2 === 0);
if ($t3165) { break 1; }
$l8 = 0;
$l3 = 0;
$l2 = 309776;
$l9 = 0;
break 2;
} while (false);
F59::run(($l5 + 2856) & 0xFFFFFFFF, $l3);
$t3166 = __loadI64($l5 + 2872);
$l9 = $t3166;
$t3167 = __loadI64($l5 + 2864);
$l8 = $t3167;
$t3168 = __loadI32($l5 + 2860);
$l3 = $t3168;
$t3169 = __loadI32($l5 + 2856);
$l2 = $t3169;
} while (false);
do {
$t3170 = __loadI64($l0 + 2248);
$t3171 = ($t3170 < 1);
if ($t3171) { break 1; }
F61::run(($l0 + 2232) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2248, $l9);
__storeI64($l0 + 2240, $l8);
__storeI32($l0 + 2236, $l3);
__storeI32($l0 + 2232, $l2);
$l2 = 1;
break 169;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3172 = ($l3 === 10);
if ($t3172) { break 157; }
__storeI328($l0 + 2612, $l3);
$l2 = 1;
break 167;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t3173 = ($l9 === 0);
if ($t3173) { break 1; }
F60::run(($l5 + 2816) & 0xFFFFFFFF, $l3);
$t3174 = __loadI64($l5 + 2832);
$l8 = $t3174;
__storeI64($l5 + 10464, $l8);
$t3175 = __loadI64($l5 + 2824);
$l7 = $t3175;
__storeI64($l5 + 10456, $l7);
$t3176 = __loadI32($l5 + 2820);
__storeI32($l5 + 10452, $t3176);
$t3177 = __loadI32($l5 + 2816);
$l1 = $t3177;
__storeI32($l5 + 10448, $l1);
do {
$l12 = (int)(($l8 < -6917529027641081856));
$t3178 = ((($l12) ? ((__shru64($l8, 56)) & 31) : $l7) !== 4);
if ($t3178) { break 1; }
$t3179 = __loadI32((($l12) ? (($l5 + 10448) & 0xFFFFFFFF) : $l1));
$t3180 = ($t3179 !== 1869903201);
if ($t3180) { break 1; }
$t3181 = ($l8 < 1);
if ($t3181) { break 6; }
F61::run(($l5 + 10448) & 0xFFFFFFFF);
break 6;
} while (false);
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$t3182 = __loadI64($l2);
__storeI64($l5 + 4128, $t3182);
$t3183 = __loadI64($l2 + 8);
__storeI64($l5 + 4136, $t3183);
$t3184 = __loadI64($l2 + 15);
__storeI64($l5 + 4143, $t3184);
$t3185 = __loadI32($l10);
__storeI32($l5 + 10440, $t3185);
$t3186 = __loadI32($l10 + 3);
__storeI32($l5 + 10443, $t3186);
$t3187 = __loadI328U($l5 + 12896);
$t3188 = ($t3187 === 1);
if ($t3188) { break 2; }
$t3189 = F1085::run(($l5 + 10448) & 0xFFFFFFFF);
$l8 = $t3189;
$t3190 = __loadI64($l5 + 10464);
$t3191 = ($t3190 >= 1);
if ($t3191) { break 3; }
break 4;
} while (false);
$t3192 = __loadI64($l5 + 10488);
F69::run($l30, $l13, $t3192);
$l2 = 1;
break 171;
} while (false);
$t3193 = __loadI328U($l5 + 12920);
$l1 = $t3193;
do {
$t3194 = __loadI64($l5 + 10464);
$t3195 = ($t3194 < 1);
if ($t3195) { break 1; }
F61::run(($l5 + 10448) & 0xFFFFFFFF);
} while (false);
$t3196 = (($l1 & 255) !== 1);
if ($t3196) { break 3; }
__storeI328($l0 + 2176, 1);
$t3197 = __loadI32($l5 + 10440);
__storeI32($l15, $t3197);
$t3198 = __loadI32($l5 + 10443);
__storeI32($l15 + 3, $t3198);
$t3199 = __loadI64($l16 + 8);
__storeI64($l6 + 8, $t3199);
$t3200 = __loadI64($l16);
__storeI64($l6, $t3200);
break 3;
} while (false);
F61::run(($l5 + 10448) & 0xFFFFFFFF);
} while (false);
$t3201 = (($l8 & 255) !== 1);
if ($t3201) { break 1; }
$l1 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
$t3202 = (__s32($l1) <= __s32(0));
if ($t3202) { break 1; }
__storeI32($l0 + 2820, $l1);
} while (false);
$l9 = __add64($l9, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t3203 = F1085::run(($l5 + 12800) & 0xFFFFFFFF);
$l8 = $t3203;
do {
$t3204 = __loadI64($l5 + 12816);
$t3205 = ($t3204 < 1);
if ($t3205) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t3206 = (($l8 & 255) !== 1);
if ($t3206) { break 165; }
$l3 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
$t3207 = (__s32($l3) <= __s32(0));
if ($t3207) { break 165; }
__storeI32($l0 + 2820, $l3);
$l2 = 1;
break 165;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3208 = $l3;
if ($t3208 === 0) { break 1; } elseif ($t3208 === 1) { break 2; } else { break 165; }
} while (false);
__storeI328($l0 + 2908, 1);
$l2 = 1;
break 164;
} while (false);
__storeI328($l0 + 2908, 0);
$l2 = 1;
break 163;
} while (false);
F1625::run($l0);
} while (false);
__storeI328($l0 + 33, $l34);
__storeI328($l0 + 32, $l33);
__storeI64($l0 + 24, $l13);
__storeI64($l0 + 16, $l9);
__storeI32($l0 + 12, $l42);
__storeI328($l0, $l31);
$t3209 = __loadI32($l5 + 17824);
__storeI32($l0 + 34, $t3209);
$t3210 = __loadI3216U($l5 + 17828);
__storeI3216($l0 + 38, $t3210);
__storeI328($l0 + 40, $l3);
__storeI32($l0 + 8, (($l32 << (8 & 31)) & 0xFFFFFFFF) | ($l12 & 255));
__copy($__bloodpdfEngineM, ($l0 + 41) & 0xFFFFFFFF, ($l5 + 16496) & 0xFFFFFFFF, 39);
__storeF64($l0 + 112, $l20);
__storeF64($l0 + 104, $l19);
__storeI3216($l0 + 160, $l15);
__storeI3216($l0 + 158, $l6);
__storeI3216($l0 + 156, $l16);
__storeI3216($l0 + 154, $l1);
__storeI3216($l0 + 152, $l2);
__storeF32($l0 + 148, $l40);
__storeF32($l0 + 144, $l39);
__storeF32($l0 + 140, $l38);
__storeF32($l0 + 136, $l35);
__storeI328($l0 + 88, $l10);
__storeI64($l0 + 80, $l8);
__storeI328($l0 + 120, $l41);
__storeI328($l0 + 168, $l4);
__storeI3216($l0 + 162, $l30);
$t3211 = __loadI64($l5 + 4152);
__storeI64($l0 + 89, $t3211);
$t3212 = __loadI64($l5 + 4159);
__storeI64($l0 + 96, $t3212);
$t3213 = __loadI64($l5 + 17680);
__storeI64($l0 + 121, $t3213);
$t3214 = __loadI64($l5 + 17687);
__storeI64($l0 + 128, $t3214);
__storeI3216($l0 + 164, $l36);
__storeI3216($l0 + 166, $l37);
$l2 = 1;
break 161;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3215 = (__s32($l3) < __s32(0));
if ($t3215) { break 159; }
__storeI328($l0 + 2903, (($l3 < 4)) ? $l3 : 4);
$l2 = 1;
break 159;
} while (false);
$t3216 = __loadI32($l5 + 12800);
$t3217 = __loadI32((($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3216));
$t3218 = ($t3217 === 1869903201);
if ($t3218) { break 2; }
} while (false);
__storeI64($l5 + 8056, 0);
__storeI64($l5 + 8048, 1);
__storeI32($l5 + 8044, 0);
__storeI32($l5 + 8040, 301518);
$t3219 = F210::run($l3, ($l5 + 8040) & 0xFFFFFFFF);
$t3220 = (($t3219 & 1) === 0);
if ($t3220) { break 2; }
do {
$t3221 = __loadI64($l5 + 12816);
$t3222 = ($t3221 < 1);
if ($t3222) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
F687::run(($l5 + 10528) & 0xFFFFFFFF, $l3, 47);
$t3223 = __loadI32($l5 + 10528);
$l3 = $t3223;
$t3224 = __loadI64($l5 + 10536);
$l8 = $t3224;
$t3225 = !__ltu64(1, $l8);
if ($t3225) { break 3; }
F77::run(($l5 + 2048) & 0xFFFFFFFF, $l3);
$t3226 = __loadI64($l5 + 2048);
$t3227 = ($t3226 !== 1);
if ($t3227) { break 4; }
$t3228 = __loadF64($l5 + 2056);
$l19 = $t3228;
F77::run(($l5 + 2032) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t3229 = __loadF64($l5 + 2040);
$l20 = $t3229;
$t3230 = __loadI64($l5 + 2032);
$l9 = $t3230;
$t3231 = __loadI64($l5 + 10544);
F69::run($l3, $l8, $t3231);
$l2 = 0;
$t3232 = ($l9 !== 1);
if ($t3232) { break 157; }
$t3233 = (((int)(($l19 > (0.0)))) === 0);
if ($t3233) { break 157; }
$t3234 = (((int)(($l20 > (0.0)))) === 0);
if ($t3234) { break 157; }
__storeF64($l0 + 2752, __fdiv($l19, $l20));
$l2 = 1;
break 157;
} while (false);
do {
$t3235 = ($l8 < 1);
if ($t3235) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2752, 0);
$l2 = 1;
break 156;
} while (false);
F77::run(($l5 + 2064) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$t3236 = __loadI64($l5 + 2072);
$l8 = $t3236;
$t3237 = __loadI64($l5 + 2064);
$l9 = $t3237;
do {
$t3238 = __loadI64($l5 + 12816);
$t3239 = ($t3238 < 1);
if ($t3239) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t3240 = ($l9 !== 1);
if ($t3240) { break 155; }
$t3241 = (((int)(((\unpack('e', \pack('q', $l8))[1]) > (0.0)))) === 0);
if ($t3241) { break 155; }
__storeI64($l0 + 2752, $l8);
$l2 = 1;
break 155;
} while (false);
$t3242 = __loadI64($l5 + 10544);
F69::run($l3, $l8, $t3242);
$l2 = 0;
break 154;
} while (false);
$t3243 = __loadI64($l5 + 10544);
F69::run($l3, $l8, $t3243);
$l2 = 0;
break 153;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3244 = ($l3 === 10);
if ($t3244) { break 141; }
__storeI328($l0 + 2596, $l3);
$l2 = 1;
break 151;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
$t3245 = $l3;
if ($t3245 === 0) { break 1; } elseif ($t3245 === 1) { break 2; } elseif ($t3245 === 2) { break 3; } elseif ($t3245 === 3) { break 4; } elseif ($t3245 === 4) { break 5; } elseif ($t3245 === 5) { break 6; } else { break 155; }
} while (false);
__storeI328($l0 + 2902, 1);
$l2 = 1;
break 154;
} while (false);
__storeI328($l0 + 2902, 2);
$l2 = 1;
break 153;
} while (false);
__storeI328($l0 + 2902, 3);
$l2 = 1;
break 152;
} while (false);
__storeI328($l0 + 2902, 0);
$l2 = 1;
break 151;
} while (false);
__storeI328($l0 + 2902, ($l6) ? 2 : 1);
$l2 = 1;
break 150;
} while (false);
__storeI328($l0 + 2902, ($l6) ? 1 : 2);
$l2 = 1;
break 149;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
$t3246 = $l3;
if ($t3246 === 0) { break 1; } elseif ($t3246 === 1) { break 2; } elseif ($t3246 === 2) { break 3; } elseif ($t3246 === 3) { break 4; } elseif ($t3246 === 4) { break 5; } elseif ($t3246 === 5) { break 6; } else { break 153; }
} while (false);
__storeI328($l0 + 2928, 0);
__storeI328($l0 + 2901, 1);
$l2 = 1;
break 152;
} while (false);
__storeI328($l0 + 2928, 0);
__storeI328($l0 + 2901, 2);
$l2 = 1;
break 151;
} while (false);
__storeI328($l0 + 2928, 0);
__storeI328($l0 + 2901, 0);
$l2 = 1;
break 150;
} while (false);
__storeI328($l0 + 2928, 0);
__storeI328($l0 + 2901, ($l6) ? 2 : 1);
$l2 = 1;
break 149;
} while (false);
__storeI328($l0 + 2928, 0);
__storeI328($l0 + 2901, ($l6) ? 1 : 2);
$l2 = 1;
break 148;
} while (false);
__storeI328($l0 + 2928, 1);
__storeI328($l0 + 2901, 0);
$l2 = 1;
break 147;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3247 = __loadI64($l5 + 12912);
$l9 = $t3247;
$t3248 = __loadI32($l5 + 12896);
$l3 = $t3248;
do {
$t3249 = __loadI64($l5 + 12904);
$l8 = $t3249;
$t3250 = ($l8 === 0);
if ($t3250) { break 1; }
$t3251 = __loadI328U($l0 + 2890);
$t3252 = F1802::run($l3, $t3251);
__storeI328($l0 + 2890, $t3252);
do {
do {
do {
$t3253 = ($l8 === 1);
if ($t3253) { break 1; }
$t3254 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l7 = $t3254;
__storeI64($l5 + 10568, $l7);
$t3255 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l5 + 10560, $t3255);
$t3256 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l5 + 10552, $t3256);
$t3257 = ($l7 > 0);
if ($t3257) { break 2; }
$t3258 = ($l7 === -5764607523034234880);
if ($t3258) { break 2; }
break 3;
} while (false);
$t3259 = __loadI64($l3 + 16);
$l7 = $t3259;
__storeI64($l5 + 10568, $l7);
$t3260 = __loadI64($l3 + 8);
__storeI64($l5 + 10560, $t3260);
$t3261 = __loadI64($l3);
__storeI64($l5 + 10552, $t3261);
$t3262 = ($l7 > 0);
if ($t3262) { break 1; }
$t3263 = ($l7 !== -5764607523034234880);
if ($t3263) { break 2; }
} while (false);
F179::run(($l5 + 10552) & 0xFFFFFFFF);
} while (false);
$t3264 = F1643::run(($l5 + 10552) & 0xFFFFFFFF);
$l2 = $t3264 & 255;
do {
$t3265 = __loadI64($l5 + 10568);
$t3266 = ($t3265 < 1);
if ($t3266) { break 1; }
F61::run(($l5 + 10552) & 0xFFFFFFFF);
} while (false);
F69::run($l3, $l8, $l9);
$t3267 = ($l2 === 6);
if ($t3267) { break 37; }
__storeI328($l0 + 2906, $l2);
$l2 = 1;
break 146;
} while (false);
F69::run($l3, 0, $l9);
$l2 = 0;
break 145;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3268 = __loadI64($l5 + 12912);
$l9 = $t3268;
$t3269 = __loadI32($l5 + 12896);
$l3 = $t3269;
do {
$t3270 = __loadI64($l5 + 12904);
$l8 = $t3270;
$t3271 = ($l8 === 0);
if ($t3271) { break 1; }
$t3272 = __loadI328U($l0 + 2889);
$t3273 = F1156::run($l3, $t3272);
__storeI328($l0 + 2889, $t3273);
do {
do {
do {
$t3274 = ($l8 === 1);
if ($t3274) { break 1; }
$t3275 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l7 = $t3275;
__storeI64($l5 + 10592, $l7);
$t3276 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l5 + 10584, $t3276);
$t3277 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l5 + 10576, $t3277);
$t3278 = ($l7 > 0);
if ($t3278) { break 2; }
$t3279 = ($l7 === -5764607523034234880);
if ($t3279) { break 2; }
break 3;
} while (false);
$t3280 = __loadI64($l3 + 16);
$l7 = $t3280;
__storeI64($l5 + 10592, $l7);
$t3281 = __loadI64($l3 + 8);
__storeI64($l5 + 10584, $t3281);
$t3282 = __loadI64($l3);
__storeI64($l5 + 10576, $t3282);
$t3283 = ($l7 > 0);
if ($t3283) { break 1; }
$t3284 = ($l7 !== -5764607523034234880);
if ($t3284) { break 2; }
} while (false);
F179::run(($l5 + 10576) & 0xFFFFFFFF);
} while (false);
$t3285 = F1643::run(($l5 + 10576) & 0xFFFFFFFF);
$l2 = $t3285 & 255;
do {
$t3286 = __loadI64($l5 + 10592);
$t3287 = ($t3286 < 1);
if ($t3287) { break 1; }
F61::run(($l5 + 10576) & 0xFFFFFFFF);
} while (false);
F69::run($l3, $l8, $l9);
$t3288 = ($l2 === 6);
if ($t3288) { break 35; }
__storeI328($l0 + 2905, $l2);
$l2 = 1;
break 144;
} while (false);
F69::run($l3, 0, $l9);
$l2 = 0;
break 143;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3289 = ($l3 === 6);
if ($t3289) { break 131; }
__storeI328($l0 + 2906, $l3);
$l2 = 1;
break 141;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3290 = ($l3 === 6);
if ($t3290) { break 129; }
__storeI328($l0 + 2905, $l3);
$l2 = 1;
break 139;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3291 = ($l3 === 10);
if ($t3291) { break 127; }
__storeI328($l0 + 2904, $l3);
$l2 = 1;
break 137;
} while (false);
$t3292 = __loadI6432U($l3);
F70::run($t3292);
} while (false);
$t3293 = __loadI64($l5 + 12912);
__storeI64($l3 + 16, $t3293);
$t3294 = __loadI64($l5 + 12904);
__storeI64($l3 + 8, $t3294);
$t3295 = __loadI64($l5 + 12896);
__storeI64($l3, $t3295);
$l2 = 1;
break 135;
} while (false);
$t3296 = __loadI6432U($l3);
F70::run($t3296);
} while (false);
$t3297 = __loadI64($l5 + 12912);
__storeI64($l3 + 16, $t3297);
$t3298 = __loadI64($l5 + 12904);
__storeI64($l3 + 8, $t3298);
$t3299 = __loadI64($l5 + 12896);
__storeI64($l3, $t3299);
$l2 = 1;
break 133;
} while (false);
__storeI64($l5 + 8152, 0);
__storeI64($l5 + 8144, 6);
__storeI32($l5 + 8140, 0);
__storeI32($l5 + 8136, 267353);
$t3300 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 8136) & 0xFFFFFFFF);
$l3 = $t3300;
__storeI64($l5 + 8128, 0);
__storeI64($l5 + 8120, 5);
__storeI32($l5 + 8116, 0);
__storeI32($l5 + 8112, 270290);
$t3301 = F210::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 8112) & 0xFFFFFFFF);
$l10 = $t3301;
do {
$t3302 = __loadI64($l5 + 12816);
$t3303 = ($t3302 < 1);
if ($t3303) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
$l10 = $l10 & 1;
__storeI328($l0 + 2907, ($l3 & 1) ? (($l10) ? 3 : 1) : (($l10) ? 2 : 0));
break 132;
} while (false);
$l8 = 0;
__storeI64($l5 + 8224, 0);
__storeI64($l5 + 8216, 1);
$l2 = 0;
__storeI32($l5 + 8212, 0);
__storeI32($l5 + 8208, 301518);
do {
$t3304 = F210::run($l3, ($l5 + 8208) & 0xFFFFFFFF);
$t3305 = (($t3304 & 1) === 0);
if ($t3305) { break 1; }
F687::run(($l5 + 10768) & 0xFFFFFFFF, $l3, 47);
$l11 = 4;
$l10 = 267030;
$t3306 = __loadI32($l5 + 10768);
$l3 = $t3306;
do {
do {
$t3307 = __loadI64($l5 + 10776);
$l9 = $t3307;
$t3308 = (((int)(($l9 === 0))) === 0);
if ($t3308) { break 1; }
$l1 = 267030;
$l12 = 0;
$l7 = 4;
break 2;
} while (false);
F59::run(($l5 + 1928) & 0xFFFFFFFF, $l3);
$l2 = (int)(($l9 !== 1));
$t3309 = __loadI64($l5 + 1944);
$l8 = $t3309;
$t3310 = __loadI64($l5 + 1936);
$l7 = $t3310;
$t3311 = __loadI32($l5 + 1932);
$l12 = $t3311;
$t3312 = __loadI32($l5 + 1928);
$l1 = $t3312;
} while (false);
__storeI64($l5 + 10760, $l8);
__storeI64($l5 + 10752, $l7);
__storeI32($l5 + 10748, $l12);
__storeI32($l5 + 10744, $l1);
$l7 = 0;
$l1 = 0;
$l12 = 0;
$l16 = 0;
$l13 = 0;
do {
$t3313 = ($l2 === 0);
if ($t3313) { break 1; }
F59::run(($l5 + 1904) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$l12 = (int)(__ltu64(2, $l9));
$t3314 = __loadI64($l5 + 1920);
$l13 = $t3314;
$t3315 = __loadI64($l5 + 1912);
$l11 = $t3315;
$t3316 = __loadI32($l5 + 1908);
$l16 = $t3316;
$t3317 = __loadI32($l5 + 1904);
$l10 = $t3317;
} while (false);
__storeI64($l5 + 10736, $l13);
__storeI64($l5 + 10728, $l11);
__storeI32($l5 + 10724, $l16);
__storeI32($l5 + 10720, $l10);
$l14 = 4;
$l2 = 267030;
$l10 = 267030;
$l16 = 0;
$l11 = 4;
do {
$t3318 = ($l12 === 0);
if ($t3318) { break 1; }
F59::run(($l5 + 1880) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$l1 = (int)(__ltu64(3, $l9));
$t3319 = __loadI64($l5 + 1896);
$l7 = $t3319;
$t3320 = __loadI64($l5 + 1888);
$l11 = $t3320;
$t3321 = __loadI32($l5 + 1884);
$l16 = $t3321;
$t3322 = __loadI32($l5 + 1880);
$l10 = $t3322;
} while (false);
__storeI64($l5 + 10712, $l7);
__storeI64($l5 + 10704, $l11);
__storeI32($l5 + 10700, $l16);
__storeI32($l5 + 10696, $l10);
$l10 = 0;
$l11 = 0;
do {
$t3323 = ($l1 === 0);
if ($t3323) { break 1; }
F59::run(($l5 + 1856) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$t3324 = __loadI64($l5 + 1872);
$l11 = $t3324;
$t3325 = __loadI64($l5 + 1864);
$l14 = $t3325;
$t3326 = __loadI32($l5 + 1860);
$l10 = $t3326;
$t3327 = __loadI32($l5 + 1856);
$l2 = $t3327;
} while (false);
$t3328 = __loadI64($l5 + 10784);
F69::run($l3, $l9, $t3328);
__storeI64($l5 + 10688, $l11);
__storeI64($l5 + 10680, $l14);
__storeI32($l5 + 10676, $l10);
__storeI32($l5 + 10672, $l2);
__storeI64($l5 + 10652, 0);
__storeI32($l5 + 10648, 309776);
__storeI64($l5 + 10660, 0);
__storeI32($l5 + 10668, 0);
F300::run(($l5 + 10744) & 0xFFFFFFFF, ($l5 + 10648) & 0xFFFFFFFF);
do {
$t3329 = ($l8 < 1);
if ($t3329) { break 1; }
F61::run(($l5 + 10744) & 0xFFFFFFFF);
} while (false);
$t3330 = __loadI64($l5 + 10656);
$l8 = $t3330;
do {
do {
$t3331 = __loadI64($l5 + 10664);
$l9 = $t3331;
$t3332 = ($l9 < 1);
if ($t3332) { break 1; }
$l14 = __add64($l8, 3);
$t3333 = __ltu64($l9, $l14);
if ($t3333) { break 1; }
$t3334 = __loadI32($l5 + 10648);
$l3 = ($t3334 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3335 = __loadI328U(0 + 306672);
__storeI328($l3 + 2, $t3335);
$t3336 = __loadI3216U(0 + 306670);
__storeI3216($l3, $t3336);
__storeI64($l5 + 10656, $l14);
break 2;
} while (false);
__storeI64($l5 + 12888, $l9);
__storeI64($l5 + 12880, $l8);
$t3337 = __loadI64($l5 + 10648);
__storeI64($l5 + 12872, $t3337);
F301::run(($l5 + 1832) & 0xFFFFFFFF, (($l5 + 12872) & 0xFFFFFFFF), 306670, 3, 81219597);
$t3338 = __loadI64($l5 + 1848);
__storeI64($l5 + 10664, $t3338);
$t3339 = __loadI64($l5 + 1840);
__storeI64($l5 + 10656, $t3339);
$t3340 = __loadI64($l5 + 1832);
__storeI64($l5 + 10648, $t3340);
} while (false);
F300::run(($l5 + 10696) & 0xFFFFFFFF, ($l5 + 10648) & 0xFFFFFFFF);
do {
$t3341 = ($l7 < 1);
if ($t3341) { break 1; }
F61::run(($l5 + 10696) & 0xFFFFFFFF);
} while (false);
F1812::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 10648) & 0xFFFFFFFF);
do {
$t3342 = __loadI64($l5 + 10664);
$t3343 = ($t3342 < 1);
if ($t3343) { break 1; }
F61::run(($l5 + 10648) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 824) & 0xFFFFFFFF;
F1813::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l5 + 12896) & 0xFFFFFFFF, 64);
__storeI64($l5 + 10628, 0);
__storeI32($l5 + 10624, 309776);
__storeI64($l5 + 10636, 0);
__storeI32($l5 + 10644, 0);
F300::run(($l5 + 10720) & 0xFFFFFFFF, ($l5 + 10624) & 0xFFFFFFFF);
do {
$t3344 = ($l13 < 1);
if ($t3344) { break 1; }
F61::run(($l5 + 10720) & 0xFFFFFFFF);
} while (false);
$t3345 = __loadI64($l5 + 10632);
$l8 = $t3345;
do {
do {
$t3346 = __loadI64($l5 + 10640);
$l9 = $t3346;
$t3347 = ($l9 < 1);
if ($t3347) { break 1; }
$l7 = __add64($l8, 3);
$t3348 = __ltu64($l9, $l7);
if ($t3348) { break 1; }
$t3349 = __loadI32($l5 + 10624);
$l3 = ($t3349 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3350 = __loadI328U(0 + 306672);
__storeI328($l3 + 2, $t3350);
$t3351 = __loadI3216U(0 + 306670);
__storeI3216($l3, $t3351);
__storeI64($l5 + 10632, $l7);
break 2;
} while (false);
__storeI64($l5 + 12864, $l9);
__storeI64($l5 + 12856, $l8);
$t3352 = __loadI64($l5 + 10624);
__storeI64($l5 + 12848, $t3352);
F301::run(($l5 + 1808) & 0xFFFFFFFF, (($l5 + 12848) & 0xFFFFFFFF), 306670, 3, 81219597);
$t3353 = __loadI64($l5 + 1824);
__storeI64($l5 + 10640, $t3353);
$t3354 = __loadI64($l5 + 1816);
__storeI64($l5 + 10632, $t3354);
$t3355 = __loadI64($l5 + 1808);
__storeI64($l5 + 10624, $t3355);
} while (false);
F300::run(($l5 + 10672) & 0xFFFFFFFF, ($l5 + 10624) & 0xFFFFFFFF);
do {
$t3356 = ($l11 < 1);
if ($t3356) { break 1; }
F61::run(($l5 + 10672) & 0xFFFFFFFF);
} while (false);
F1812::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 10624) & 0xFFFFFFFF);
do {
$t3357 = __loadI64($l5 + 10640);
$t3358 = ($t3357 < 1);
if ($t3358) { break 1; }
F61::run(($l5 + 10624) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 760) & 0xFFFFFFFF;
F1813::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l5 + 12896) & 0xFFFFFFFF, 64);
do {
$t3359 = __loadI64($l0 + 2104);
$t3360 = ($t3359 < 1);
if ($t3360) { break 1; }
F61::run(($l0 + 2088) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2092, 0);
__storeI32($l0 + 2088, 309776);
__storeI64($l0 + 2100, 0);
__storeI32($l0 + 2108, 0);
$l2 = 1;
break 132;
} while (false);
F59::run(($l5 + 1976) & 0xFFFFFFFF, $l3);
$t3361 = __loadI64($l5 + 1992);
__storeI64($l5 + 10616, $t3361);
$t3362 = __loadI64($l5 + 1984);
__storeI64($l5 + 10608, $t3362);
$t3363 = __loadI64($l5 + 1976);
__storeI64($l5 + 10600, $t3363);
do {
do {
$t3364 = F1085::run(($l5 + 10600) & 0xFFFFFFFF);
$t3365 = (((int)((($t3364 & 255) === 0))) === 0);
if ($t3365) { break 1; }
F60::run(($l5 + 1952) & 0xFFFFFFFF, ($l5 + 10600) & 0xFFFFFFFF);
__storeI64($l5 + 8176, 0);
__storeI64($l5 + 8168, 5);
__storeI32($l5 + 8164, 0);
__storeI32($l5 + 8160, 304952);
$t3366 = __loadI64($l5 + 1968);
$l8 = $t3366;
__storeI64($l5 + 8200, $l8);
$t3367 = __loadI64($l5 + 1960);
__storeI64($l5 + 8192, $t3367);
$t3368 = __loadI64($l5 + 1952);
__storeI64($l5 + 8184, $t3368);
$t3369 = F165::run(($l5 + 8184) & 0xFFFFFFFF, ($l5 + 8160) & 0xFFFFFFFF);
$l3 = $t3369;
do {
$t3370 = ($l8 < 1);
if ($t3370) { break 1; }
F61::run(($l5 + 8184) & 0xFFFFFFFF);
} while (false);
$t3371 = (($l3 & 1) === 0);
if ($t3371) { break 2; }
} while (false);
F1812::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 10600) & 0xFFFFFFFF);
do {
$t3372 = __loadI64($l5 + 10616);
$t3373 = ($t3372 < 1);
if ($t3373) { break 1; }
F61::run(($l5 + 10600) & 0xFFFFFFFF);
} while (false);
$l3 = ($l0 + 824) & 0xFFFFFFFF;
F1813::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l5 + 12896) & 0xFFFFFFFF, 64);
F1813::run(($l0 + 760) & 0xFFFFFFFF);
__storeI64($l0 + 764, 0);
__storeI32($l0 + 760, 309776);
__storeI64($l0 + 772, 0);
__storeI32($l0 + 780, 0);
__storeI64($l0 + 788, 0);
__storeI32($l0 + 784, 309776);
__storeI64($l0 + 796, 0);
__storeI64($l0 + 804, 0);
__storeI64($l0 + 812, 1);
do {
$t3374 = __loadI64($l0 + 2104);
$t3375 = ($t3374 < 1);
if ($t3375) { break 1; }
F61::run(($l0 + 2088) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2092, 0);
__storeI32($l0 + 2088, 309776);
__storeI64($l0 + 2100, 0);
__storeI32($l0 + 2108, 0);
$l2 = 1;
break 132;
} while (false);
$t3376 = __loadI64($l5 + 10616);
__storeI64($l5 + 4232, $t3376);
$t3377 = __loadI64($l5 + 10608);
__storeI64($l5 + 4224, $t3377);
$t3378 = __loadI64($l5 + 10600);
__storeI64($l5 + 4216, $t3378);
$l3 = ($l0 + 2088) & 0xFFFFFFFF;
do {
$t3379 = __loadI64($l0 + 2104);
$t3380 = ($t3379 < 1);
if ($t3380) { break 1; }
F61::run($l3);
} while (false);
$t3381 = __loadI64($l5 + 4232);
__storeI64($l3 + 16, $t3381);
$t3382 = __loadI64($l5 + 4224);
__storeI64($l3 + 8, $t3382);
$t3383 = __loadI64($l5 + 4216);
__storeI64($l3, $t3383);
F1813::run(($l0 + 824) & 0xFFFFFFFF);
__storeI64($l0 + 828, 0);
__storeI32($l0 + 824, 309776);
__storeI64($l0 + 836, 0);
__storeI32($l0 + 844, 0);
__storeI64($l0 + 852, 0);
__storeI32($l0 + 848, 309776);
__storeI64($l0 + 860, 0);
__storeI64($l0 + 868, 0);
__storeI64($l0 + 876, 1);
F1813::run(($l0 + 760) & 0xFFFFFFFF);
__storeI64($l0 + 764, 0);
__storeI32($l0 + 760, 309776);
__storeI64($l0 + 772, 0);
__storeI32($l0 + 780, 0);
__storeI64($l0 + 788, 0);
__storeI32($l0 + 784, 309776);
__storeI64($l0 + 796, 0);
__storeI64($l0 + 804, 0);
__storeI64($l0 + 812, 1);
$l2 = 1;
break 131;
} while (false);
$t3384 = __loadI32($l5 + 12800);
$t3385 = F20::run(($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3384, 271780, 7);
$t3386 = $t3385;
if ($t3386) { break 1; }
$t3387 = ($l8 >= 1);
if ($t3387) { break 2; }
break 4;
} while (false);
__storeI64($l5 + 8272, 0);
__storeI64($l5 + 8264, 8);
__storeI32($l5 + 8260, 0);
__storeI32($l5 + 8256, 305675);
$t3388 = F165::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 8256) & 0xFFFFFFFF);
$t3389 = (($t3388 & 1) === 0);
if ($t3389) { break 2; }
$t3390 = ($l8 < 1);
if ($t3390) { break 3; }
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l5 + 8248, 0);
__storeI64($l5 + 8240, 8);
__storeI32($l5 + 8236, 0);
__storeI32($l5 + 8232, 272770);
$t3391 = F165::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 8232) & 0xFFFFFFFF);
$l2 = $t3391;
do {
$t3392 = ($l8 < 1);
if ($t3392) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3393 = (($l2 & 1) === 0);
if ($t3393) { break 2; }
} while (false);
$l2 = 1;
__storeI328($l0 + 2892, 1);
$l3 = ($l0 + 1968) & 0xFFFFFFFF;
do {
$t3394 = __loadI64($l0 + 1984);
$t3395 = ($t3394 === 0);
if ($t3395) { break 1; }
$t3396 = __loadI6432U($l3);
F70::run($t3396);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t3397 = __loadI32($l0 + 2016);
$t3398 = __loadI64($l0 + 2024);
$t3399 = __loadI64($l0 + 2032);
F1537::run($t3397, $t3398, $t3399);
__storeI64($l0 + 2032, 0);
__storeI64($l0 + 2024, 0);
__storeI64($l0 + 2016, 0);
break 126;
} while (false);
F1539::run(($l5 + 10840) & 0xFFFFFFFF, $l3, $l4);
__storeI328($l0 + 2892, 0);
$t3400 = __loadI64($l5 + 10856);
__storeI64($l5 + 10832, $t3400);
$t3401 = __loadI64($l5 + 10848);
__storeI64($l5 + 10824, $t3401);
$t3402 = __loadI64($l5 + 10840);
__storeI64($l5 + 10816, $t3402);
$t3403 = __loadI64($l5 + 10864);
__storeI64($l5 + 10792, $t3403);
$t3404 = __loadI64($l5 + 10872);
__storeI64($l5 + 10800, $t3404);
$t3405 = __loadI64($l5 + 10880);
__storeI64($l5 + 10808, $t3405);
$l3 = ($l0 + 1968) & 0xFFFFFFFF;
do {
$t3406 = __loadI64($l0 + 1984);
$t3407 = ($t3406 === 0);
if ($t3407) { break 1; }
$t3408 = __loadI6432U($l3);
F70::run($t3408);
} while (false);
$t3409 = __loadI64($l5 + 10832);
__storeI64($l3 + 16, $t3409);
$t3410 = __loadI64($l5 + 10824);
__storeI64($l3 + 8, $t3410);
$t3411 = __loadI64($l5 + 10816);
__storeI64($l3, $t3411);
$t3412 = __loadI32($l0 + 2016);
$t3413 = __loadI64($l0 + 2024);
$t3414 = __loadI64($l0 + 2032);
F1537::run($t3412, $t3413, $t3414);
$t3415 = __loadI64($l5 + 10808);
__storeI64($l0 + 2032, $t3415);
$t3416 = __loadI64($l5 + 10800);
__storeI64($l0 + 2024, $t3416);
$t3417 = __loadI64($l5 + 10792);
__storeI64($l0 + 2016, $t3417);
$l2 = 1;
break 125;
} while (false);
$t3418 = __loadI32($l5 + 12800);
$t3419 = F20::run(($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3418, 271780, 7);
$t3420 = $t3419;
if ($t3420) { break 1; }
$t3421 = ($l8 >= 1);
if ($t3421) { break 2; }
break 4;
} while (false);
__storeI64($l5 + 8320, 0);
__storeI64($l5 + 8312, 8);
__storeI32($l5 + 8308, 0);
__storeI32($l5 + 8304, 305675);
$t3422 = F165::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 8304) & 0xFFFFFFFF);
$t3423 = (($t3422 & 1) === 0);
if ($t3423) { break 2; }
$t3424 = ($l8 < 1);
if ($t3424) { break 3; }
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l5 + 8296, 0);
__storeI64($l5 + 8288, 8);
__storeI32($l5 + 8284, 0);
__storeI32($l5 + 8280, 272770);
$t3425 = F165::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 8280) & 0xFFFFFFFF);
$l2 = $t3425;
do {
$t3426 = ($l8 < 1);
if ($t3426) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3427 = (($l2 & 1) === 0);
if ($t3427) { break 2; }
} while (false);
$l2 = 1;
__storeI328($l0 + 2891, 1);
$l3 = ($l0 + 1944) & 0xFFFFFFFF;
do {
$t3428 = __loadI64($l0 + 1960);
$t3429 = ($t3428 === 0);
if ($t3429) { break 1; }
$t3430 = __loadI6432U($l3);
F70::run($t3430);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t3431 = __loadI32($l0 + 1992);
$t3432 = __loadI64($l0 + 2000);
$t3433 = __loadI64($l0 + 2008);
F1537::run($t3431, $t3432, $t3433);
__storeI64($l0 + 2008, 0);
__storeI64($l0 + 2000, 0);
__storeI64($l0 + 1992, 0);
break 120;
} while (false);
F1539::run(($l5 + 10936) & 0xFFFFFFFF, $l3, $l4);
__storeI328($l0 + 2891, 0);
$t3434 = __loadI64($l5 + 10952);
__storeI64($l5 + 10928, $t3434);
$t3435 = __loadI64($l5 + 10944);
__storeI64($l5 + 10920, $t3435);
$t3436 = __loadI64($l5 + 10936);
__storeI64($l5 + 10912, $t3436);
$t3437 = __loadI64($l5 + 10960);
__storeI64($l5 + 10888, $t3437);
$t3438 = __loadI64($l5 + 10968);
__storeI64($l5 + 10896, $t3438);
$t3439 = __loadI64($l5 + 10976);
__storeI64($l5 + 10904, $t3439);
$l3 = ($l0 + 1944) & 0xFFFFFFFF;
do {
$t3440 = __loadI64($l0 + 1960);
$t3441 = ($t3440 === 0);
if ($t3441) { break 1; }
$t3442 = __loadI6432U($l3);
F70::run($t3442);
} while (false);
$t3443 = __loadI64($l5 + 10928);
__storeI64($l3 + 16, $t3443);
$t3444 = __loadI64($l5 + 10920);
__storeI64($l3 + 8, $t3444);
$t3445 = __loadI64($l5 + 10912);
__storeI64($l3, $t3445);
$t3446 = __loadI32($l0 + 1992);
$t3447 = __loadI64($l0 + 2000);
$t3448 = __loadI64($l0 + 2008);
F1537::run($t3446, $t3447, $t3448);
$t3449 = __loadI64($l5 + 10904);
__storeI64($l0 + 2008, $t3449);
$t3450 = __loadI64($l5 + 10896);
__storeI64($l0 + 2000, $t3450);
$t3451 = __loadI64($l5 + 10888);
__storeI64($l0 + 1992, $t3451);
$l2 = 1;
break 119;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1642::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$t3452 = __loadI328U($l5 + 12896);
$t3453 = ($t3452 !== 1);
if ($t3453) { break 107; }
$t3454 = __loadF64($l5 + 12904);
$l19 = $t3454;
$t3455 = __loadF64($l5 + 12912);
__storeF64($l0 + 2720, $t3455);
__storeF64($l0 + 2704, $l19);
$l2 = 1;
break 117;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1642::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$t3456 = __loadI328U($l5 + 12896);
$t3457 = ($t3456 !== 1);
if ($t3457) { break 105; }
$t3458 = __loadF64($l5 + 12904);
$l19 = $t3458;
$t3459 = __loadF64($l5 + 12912);
__storeF64($l0 + 2712, $t3459);
__storeF64($l0 + 2696, $l19);
$l2 = 1;
break 115;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F64::run(($l5 + 10984) & 0xFFFFFFFF, $l3);
do {
$t3460 = __loadI64($l5 + 10992);
$l8 = $t3460;
$t3461 = __ltu64(-3, (__add64($l8, -3)));
if ($t3461) { break 1; }
$t3462 = __loadI32($l5 + 10984);
$t3463 = __loadI64($l5 + 11000);
F69::run($t3462, $l8, $t3463);
$l2 = 0;
break 114;
} while (false);
$t3464 = __loadI32($l5 + 10984);
$l3 = $t3464;
F1642::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
do {
$t3465 = __loadI328U($l5 + 12896);
$t3466 = ($t3465 === 1);
if ($t3466) { break 1; }
$t3467 = __loadI64($l5 + 11000);
F69::run($l3, $l8, $t3467);
$l2 = 0;
break 114;
} while (false);
$t3468 = __loadF64($l5 + 12912);
$l20 = $t3468;
$t3469 = __loadF64($l5 + 12904);
$l19 = $t3469;
do {
do {
$t3470 = ($l8 === 2);
if ($t3470) { break 1; }
$t3471 = __loadI64($l5 + 11000);
F69::run($l3, $l8, $t3471);
$l23 = $l19;
$l21 = $l20;
break 2;
} while (false);
F1642::run(($l5 + 12896) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, $l4);
$t3472 = __loadI64($l5 + 11000);
F69::run($l3, 2, $t3472);
$t3473 = __loadI328U($l5 + 12896);
$t3474 = ($t3473 !== 1);
if ($t3474) { break 104; }
$t3475 = __loadF64($l5 + 12912);
$l21 = $t3475;
$t3476 = __loadF64($l5 + 12904);
$l23 = $t3476;
} while (false);
__storeF64($l0 + 2712, $l20);
__storeF64($l0 + 2696, $l19);
__storeF64($l0 + 2720, $l21);
__storeF64($l0 + 2704, $l23);
$l2 = 1;
break 113;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3477 = (($l8 & 255) !== 1);
if ($t3477) { break 101; }
__storeI6432($l0 + 2808, __shru64($l8, 32));
$l2 = 1;
break 111;
} while (false);
__storeI64($l5 + 8392, 0);
__storeI64($l5 + 8384, 10);
__storeI32($l5 + 8380, 0);
__storeI32($l5 + 8376, 265678);
$l15 = ($l0 + 1200) & 0xFFFFFFFF;
F1544::run($l15, ($l5 + 8376) & 0xFFFFFFFF);
__storeI64($l5 + 8368, 0);
__storeI64($l5 + 8360, 19);
__storeI32($l5 + 8356, 0);
__storeI32($l5 + 8352, 288975);
$t3478 = F58::run(($l5 + 8352) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l2 = $t3478;
do {
$t3479 = __loadI64($l5 + 12816);
$t3480 = ($t3479 < 1);
if ($t3480) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t3481 = $l2;
if ($t3481 === 0) { break 1; } elseif ($t3481 === 1) { break 2; } elseif ($t3481 === 2) { break 3; } else { break 4; }
} while (false);
__storeI64($l0 + 2688, 0);
__storeI64($l0 + 2680, 0);
__storeI64($l0 + 1920, 0);
__storeI64($l0 + 1928, 0);
__storeI328($l0 + 1936, 0);
$l2 = 1;
break 113;
} while (false);
__storeI64($l0 + 2688, 4607182418800017408);
__storeI64($l0 + 2680, 4607182418800017408);
__storeI64($l0 + 1920, 0);
__storeI64($l0 + 1928, 0);
__storeI328($l0 + 1936, 0);
$l2 = 1;
break 112;
} while (false);
__storeI64($l0 + 2688, 4607182418800017408);
__storeI64($l0 + 2680, 0);
__storeI64($l0 + 1920, 0);
__storeI64($l0 + 1928, 0);
__storeI328($l0 + 1936, 0);
$l2 = 1;
break 111;
} while (false);
F64::run(($l5 + 11104) & 0xFFFFFFFF, $l3);
do {
$t3482 = __loadI64($l5 + 11112);
$l13 = $t3482;
$t3483 = !__ltu64((__add64($l13, -4)), -3);
if ($t3483) { break 1; }
$t3484 = __loadI32($l5 + 11104);
$t3485 = __loadI64($l5 + 11120);
F69::run($t3484, $l13, $t3485);
$l2 = 0;
break 111;
} while (false);
__storeI64($l5 + 11076, 0);
__storeI32($l5 + 11072, 309776);
__storeI64($l5 + 11084, 0);
__storeI32($l5 + 11092, 0);
$l16 = ($l5 + 11041) & 0xFFFFFFFF;
$t3486 = __loadI64($l5 + 11120);
$l22 = $t3486;
$t3487 = __loadI32($l5 + 11104);
$l30 = $t3487;
$l2 = 0;
$l11 = 0;
$l36 = 0;
$l9 = 0;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = 0;
$l17 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l30 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t3488 = ($l13 === $l9);
if ($t3488) { break 1; }
F60::run(($l5 + 1696) & 0xFFFFFFFF, $l3);
$t3489 = __loadI64($l5 + 1712);
$l8 = $t3489;
__storeI64($l5 + 11064, $l8);
$t3490 = __loadI64($l5 + 1704);
$l7 = $t3490;
__storeI64($l5 + 11056, $l7);
$t3491 = __loadI32($l5 + 1700);
__storeI32($l5 + 11052, $t3491);
$t3492 = __loadI32($l5 + 1696);
$l1 = $t3492;
__storeI32($l5 + 11048, $l1);
$l12 = (int)(($l8 < -6917529027641081856));
$l14 = ($l12) ? ((__shru64($l8, 56)) & 31) : $l7;
$l7 = __add64($l14, -4);
$t3493 = __ltu64(3, $l7);
if ($t3493) { break 4; }
$l1 = ($l12) ? (($l5 + 11048) & 0xFFFFFFFF) : $l1;
do {
do {
do {
do {
do {
$t3494 = ($l7 & 0xFFFFFFFF);
if ($t3494 === 0) { break 1; } elseif ($t3494 === 1) { break 9; } elseif ($t3494 === 2) { break 9; } elseif ($t3494 === 3) { break 2; } else { break 1; }
} while (false);
$t3495 = __loadI32($l1);
$t3496 = ($t3495 === 1869903201);
if ($t3496) { break 2; }
break 8;
} while (false);
$t3497 = F20::run($l1, 264112, 7);
$t3498 = $t3497;
if ($t3498) { break 7; }
$t3499 = (($l2 & 255) === 0);
if ($t3499) { break 2; }
break 6;
} while (false);
$t3500 = $l2 & 255;
if ($t3500) { break 5; }
$l10 = ((int)(($l11 !== 0))) | $l10;
$l6 = 0;
break 2;
} while (false);
$l10 = ((int)(($l11 !== 0))) | $l10;
$l6 = 0;
$t3501 = ($l14 !== 7);
if ($t3501) { break 1; }
$t3502 = F20::run($l1, 264112, 7);
$l6 = ($t3502) ? 0 : 9;
} while (false);
$l19 = 0.0;
$t3503 = ($l8 < 1);
if ($t3503) { break 2; }
F61::run(($l5 + 11048) & 0xFFFFFFFF);
break 2;
} while (false);
F69::run($l30, $l13, $l22);
do {
do {
$t3504 = ($l11 === 0);
if ($t3504) { break 1; }
do {
$t3505 = ($l17 === 0);
if ($t3505) { break 1; }
$t3506 = __loadF64($l36);
$l21 = $t3506;
break 3;
} while (false);
F41::run(40609798, 2906);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = 1.0;
$t3507 = $l2 & 255;
if ($t3507) { break 1; }
do {
$t3508 = __loadI64($l5 + 11088);
$t3509 = ($t3508 < 1);
if ($t3509) { break 1; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
} while (false);
$t3510 = ($l18 === 0);
if ($t3510) { break 117; }
F70::run($l36);
$l2 = 0;
break 118;
} while (false);
do {
do {
do {
$t3511 = __ltu64($l17, 2);
if ($t3511) { break 1; }
$t3512 = __loadF64((($l36 + 8) & 0xFFFFFFFF));
$l23 = $t3512;
$t3513 = (((int)(($l18 === 0))) === 0);
if ($t3513) { break 2; }
break 3;
} while (false);
$l23 = 1.0;
$t3514 = ($l18 === 0);
if ($t3514) { break 2; }
} while (false);
F70::run($l36);
} while (false);
do {
do {
$t3515 = $l2 & 255;
if ($t3515) { break 1; }
$l6 = 1;
$l19 = 0.0;
$l20 = 0.0;
break 2;
} while (false);
$t3516 = __loadI32($l5 + 11099);
__storeI32($l5 + 11011, $t3516);
$t3517 = __loadI32($l5 + 11096);
__storeI32($l5 + 11008, $t3517);
} while (false);
__storeF64($l0 + 2688, $l23);
__storeF64($l0 + 2680, $l21);
__storeI328($l0 + 1936, $l6);
__storeF64($l0 + 1928, $l20);
__storeF64($l0 + 1920, $l19);
$t3518 = __loadI32($l5 + 11008);
__storeI32($l0 + 1937, $t3518);
$t3519 = __loadI32($l5 + 11011);
__storeI32($l0 + 1940, $t3519);
do {
$t3520 = __loadI64($l5 + 11088);
$l8 = $t3520;
$t3521 = __loadI64($l5 + 11080);
$t3522 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t3521) === 0);
if ($t3522) { break 1; }
__storeI64($l5 + 8344, 0);
__storeI64($l5 + 8336, 10);
__storeI32($l5 + 8332, 0);
__storeI32($l5 + 8328, 265678);
F1563::run($l15, ($l5 + 8328) & 0xFFFFFFFF, ($l5 + 11072) & 0xFFFFFFFF, $l4);
$t3523 = ($l8 < 1);
if ($t3523) { break 9; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
$l2 = 1;
break 118;
} while (false);
$t3524 = ($l8 < 1);
if ($t3524) { break 8; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
$l2 = 1;
break 117;
} while (false);
$l20 = 0.0;
break 3;
} while (false);
do {
$t3525 = ($l8 < 1);
if ($t3525) { break 1; }
F61::run(($l5 + 11048) & 0xFFFFFFFF);
} while (false);
F69::run($l30, $l13, $l22);
do {
$t3526 = __loadI64($l5 + 11088);
$t3527 = ($t3526 < 1);
if ($t3527) { break 1; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
} while (false);
$t3528 = ($l18 === 0);
if ($t3528) { break 114; }
F70::run($l36);
$l2 = 0;
break 115;
} while (false);
F77::run(($l5 + 1680) & 0xFFFFFFFF, ($l5 + 11048) & 0xFFFFFFFF);
$t3529 = __loadI64($l5 + 1688);
$l7 = $t3529;
$t3530 = __loadI64($l5 + 1680);
$l8 = $t3530;
do {
$t3531 = __loadI64($l5 + 11064);
$t3532 = ($t3531 < 1);
if ($t3532) { break 1; }
F61::run(($l5 + 11048) & 0xFFFFFFFF);
} while (false);
do {
$t3533 = ($l8 !== 1);
if ($t3533) { break 1; }
do {
$l21 = \unpack('e', \pack('q', $l7))[1];
$t3534 = (((int)(($l21 < (0.0)))) === 0);
if ($t3534) { break 1; }
F69::run($l30, $l13, $l22);
do {
$t3535 = __loadI64($l5 + 11088);
$t3536 = ($t3535 < 1);
if ($t3536) { break 1; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
} while (false);
$t3537 = ($l18 === 0);
if ($t3537) { break 115; }
F70::run($l36);
$l2 = 0;
break 116;
} while (false);
do {
$t3538 = (($l10 & 1) === 0);
if ($t3538) { break 1; }
F69::run($l30, $l13, $l22);
do {
$t3539 = __loadI64($l5 + 11088);
$t3540 = ($t3539 < 1);
if ($t3540) { break 1; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
} while (false);
$t3541 = ($l18 === 0);
if ($t3541) { break 115; }
F70::run($l36);
$l2 = 0;
break 116;
} while (false);
$l9 = __add64($l9, 1);
do {
$t3542 = __ltu64(1, $l17);
if ($t3542) { break 1; }
do {
$t3543 = __ltu64($l17, $l18);
if ($t3543) { break 1; }
F68::run(($l5 + 1664) & 0xFFFFFFFF, $l36, $l17, $l18, 8, 81219597);
$t3544 = __loadI32($l5 + 1664);
$l36 = $t3544;
$t3545 = __loadI64($l5 + 1672);
$l18 = $t3545;
} while (false);
__storeI64((($l36 + (((($l17 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l11 = __add64($l17, 1);
continue 6;
} while (false);
do {
$t3546 = $l2 & 255;
if ($t3546) { break 1; }
$l19 = 0.0;
$l17 = 2;
$l2 = 1;
$l20 = 0.0;
$l6 = 1;
$l10 = 1;
$t3547 = ($l21 == (0.0));
if ($t3547) { continue 5; }
F69::run($l30, $l13, $l22);
do {
$t3548 = __loadI64($l5 + 11088);
$t3549 = ($t3548 < 1);
if ($t3549) { break 1; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
} while (false);
$t3550 = ($l18 === 0);
if ($t3550) { break 115; }
F70::run($l36);
$l2 = 0;
break 116;
} while (false);
F69::run($l30, $l13, $l22);
do {
$t3551 = __loadI64($l5 + 11088);
$t3552 = ($t3551 < 1);
if ($t3552) { break 1; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
} while (false);
$t3553 = ($l18 === 0);
if ($t3553) { break 114; }
F70::run($l36);
$l2 = 0;
break 115;
} while (false);
F164::run(($l5 + 11016) & 0xFFFFFFFF, $l3, $l4, 1);
do {
$t3554 = __loadI328U($l5 + 11016);
$t3555 = ($t3554 === 1);
if ($t3555) { break 1; }
F69::run($l30, $l13, $l22);
do {
$t3556 = __loadI64($l5 + 11088);
$t3557 = ($t3556 < 1);
if ($t3557) { break 1; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
} while (false);
$t3558 = ($l18 === 0);
if ($t3558) { break 114; }
F70::run($l36);
$l2 = 0;
break 115;
} while (false);
do {
$t3559 = (($l2 & 255) === 0);
if ($t3559) { break 1; }
F69::run($l30, $l13, $l22);
do {
$t3560 = __loadI64($l5 + 11088);
$t3561 = ($t3560 < 1);
if ($t3561) { break 1; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
} while (false);
$t3562 = ($l18 === 0);
if ($t3562) { break 114; }
F70::run($l36);
$l2 = 0;
break 115;
} while (false);
$t3563 = __loadI328U($l5 + 11040);
$l6 = $t3563;
$t3564 = __loadF64($l5 + 11032);
$l20 = $t3564;
$t3565 = __loadF64($l5 + 11024);
$l19 = $t3565;
$t3566 = __loadI32($l16 + 3);
__storeI32($l5 + 11099, $t3566);
$t3567 = __loadI32($l16);
__storeI32($l5 + 11096, $t3567);
$t3568 = __loadI64($l3);
__storeI64($l5 + 4240, $t3568);
$t3569 = __loadI64($l3 + 8);
__storeI64($l5 + 4248, $t3569);
$t3570 = __loadI64($l3 + 16);
$l8 = $t3570;
__storeI64($l5 + 4256, $l8);
do {
do {
$t3571 = ($l8 > 0);
if ($t3571) { break 1; }
$t3572 = ($l8 !== -5764607523034234880);
if ($t3572) { break 2; }
} while (false);
F179::run(($l5 + 4240) & 0xFFFFFFFF);
} while (false);
do {
$t3573 = __loadI64($l5 + 11088);
$t3574 = ($t3573 < 1);
if ($t3574) { break 1; }
F61::run(($l5 + 11072) & 0xFFFFFFFF);
} while (false);
$l10 = ((int)(($l11 !== 0))) | $l10;
$t3575 = __loadI64($l5 + 4256);
__storeI64($l5 + 11088, $t3575);
$t3576 = __loadI64($l5 + 4248);
__storeI64($l5 + 11080, $t3576);
$t3577 = __loadI64($l5 + 4240);
__storeI64($l5 + 11072, $t3577);
} while (false);
$l9 = __add64($l9, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l2 = 1;
continue 1;
}
break;
}
break;
}
} while (false);
$l2 = 1;
break 109;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3578 = ($l8 !== 1);
if ($t3578) { break 97; }
$l19 = \unpack('e', \pack('q', $l9))[1];
__storeF64($l0 + 2688, (($l19 < (0.0))) ? (0.0) : $l19);
$l2 = 1;
break 107;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3579 = ($l8 !== 1);
if ($t3579) { break 95; }
$l19 = \unpack('e', \pack('q', $l9))[1];
__storeF64($l0 + 2680, (($l19 < (0.0))) ? (0.0) : $l19);
$l2 = 1;
break 105;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2890, $l3);
$l2 = 1;
break 103;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2889, $l3);
$l2 = 1;
break 101;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3580 = ($l3 === 10);
if ($t3580) { break 89; }
__storeI328($l0 + 2888, $l3);
$l2 = 1;
break 99;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3581 = __loadI32($l5 + 11160);
$l1 = $t3581;
do {
$t3582 = __loadI64($l5 + 11168);
$l9 = $t3582;
$t3583 = __ltu64(-3, (__add64($l9, -3)));
if ($t3583) { break 1; }
$t3584 = __loadI64($l5 + 11176);
F69::run($l1, $l9, $t3584);
$l2 = 0;
break 98;
} while (false);
$t3585 = __loadI64($l5 + 11176);
$l13 = $t3585;
$l8 = 0;
$l16 = 0;
$l2 = 0;
$l12 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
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
$t3586 = ($l9 === $l8);
if ($t3586) { break 1; }
__storeI64($l5 + 8416, 0);
__storeI64($l5 + 8408, 64);
__storeI32($l5 + 8404, 0);
__storeI32($l5 + 8400, 290876);
$l7 = __add64($l8, 1);
$t3587 = F58::run(($l5 + 8400) & 0xFFFFFFFF, $l3);
$t3588 = $t3587;
if ($t3588 === 0) { break 2; } elseif ($t3588 === 1) { break 3; } elseif ($t3588 === 2) { break 4; } elseif ($t3588 === 3) { break 5; } elseif ($t3588 === 4) { break 8; } elseif ($t3588 === 5) { break 9; } elseif ($t3588 === 6) { break 10; } else { break 11; }
} while (false);
F69::run($l1, $l9, $l13);
__storeI328($l0 + 2887, $l12);
__storeI328($l0 + 2886, $l10);
$l2 = 1;
break 108;
} while (false);
$t3589 = $l2 & 1;
if ($t3589) { break 9; }
$l10 = 0;
break 4;
} while (false);
$l10 = 1;
$t3590 = (($l2 & 1) === 0);
if ($t3590) { break 3; }
break 8;
} while (false);
$t3591 = $l2 & 1;
if ($t3591) { break 7; }
$l10 = 2;
break 2;
} while (false);
$t3592 = $l2 & 1;
if ($t3592) { break 6; }
$l10 = 3;
} while (false);
$l8 = __add64($l8, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l2 = 1;
continue 1;
}
} while (false);
$l3 = $l16 & 1;
$l8 = $l7;
$l16 = 1;
$l12 = 0;
$t3593 = ($l3 === 0);
if ($t3593) { continue 4; }
break 3;
} while (false);
$l12 = 1;
$l3 = $l16 & 1;
$l8 = $l7;
$l16 = 1;
$t3594 = ($l3 === 0);
if ($t3594) { continue 3; }
break 2;
} while (false);
$l3 = $l16 & 1;
$l12 = 2;
$l8 = $l7;
$l16 = 1;
$t3595 = ($l3 === 0);
if ($t3595) { continue 2; }
} while (false);
break;
}
F69::run($l1, $l9, $l13);
$l2 = 0;
break 97;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t3596 = $l3;
if ($t3596 === 0) { break 1; } elseif ($t3596 === 1) { break 2; } elseif ($t3596 === 2) { break 3; } else { break 98; }
} while (false);
__storeI328($l0 + 2887, 0);
$l2 = 1;
break 97;
} while (false);
__storeI328($l0 + 2887, 1);
$l2 = 1;
break 96;
} while (false);
__storeI328($l0 + 2887, 2);
$l2 = 1;
break 95;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t3597 = $l3;
if ($t3597 === 0) { break 1; } elseif ($t3597 === 1) { break 2; } elseif ($t3597 === 2) { break 3; } elseif ($t3597 === 3) { break 4; } else { break 97; }
} while (false);
__storeI328($l0 + 2886, 0);
$l2 = 1;
break 96;
} while (false);
__storeI328($l0 + 2886, 1);
$l2 = 1;
break 95;
} while (false);
__storeI328($l0 + 2886, 2);
$l2 = 1;
break 94;
} while (false);
__storeI328($l0 + 2886, 3);
$l2 = 1;
break 93;
} while (false);
__storeI64($l5 + 11292, 0);
__storeI32($l5 + 11288, 309776);
__storeI64($l5 + 11300, 0);
__storeI32($l5 + 11308, 0);
__storeI64($l5 + 11268, 0);
__storeI32($l5 + 11264, 309776);
__storeI64($l5 + 11276, 0);
__storeI32($l5 + 11284, 0);
$l16 = ($l5 + 11192) & 0xFFFFFFFF;
$l15 = (($l5 + 11288) & 0xFFFFFFFF) | 4;
$t3598 = __loadI64($l5 + 11328);
$l14 = $t3598;
$t3599 = __loadI32($l5 + 11312);
$l1 = $t3599;
$l8 = 0;
$l6 = 0;
$l12 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3600 = ($l13 === $l8);
if ($t3600) { break 1; }
F60::run(($l5 + 1608) & 0xFFFFFFFF, $l3);
$t3601 = __loadI64($l5 + 1624);
$l9 = $t3601;
__storeI64($l5 + 11256, $l9);
$t3602 = __loadI64($l5 + 1616);
$l7 = $t3602;
__storeI64($l5 + 11248, $l7);
$t3603 = __loadI32($l5 + 1612);
__storeI32($l5 + 11244, $t3603);
$t3604 = __loadI32($l5 + 1608);
$l2 = $t3604;
__storeI32($l5 + 11240, $l2);
$l11 = __add64($l8, 1);
$l10 = (int)(($l9 < -6917529027641081856));
$l7 = __add64((($l10) ? ((__shru64($l9, 56)) & 31) : $l7), -6);
$t3605 = __ltu64(1, $l7);
if ($t3605) { break 2; }
$l2 = ($l10) ? (($l5 + 11240) & 0xFFFFFFFF) : $l2;
do {
do {
$t3606 = ($l7 & 0xFFFFFFFF);
if ($t3606 === 0) { break 1; } elseif ($t3606 === 1) { break 2; } else { break 1; }
} while (false);
$t3607 = F20::run($l2, 271341, 6);
$t3608 = ($t3607 === 0);
if ($t3608) { break 6; }
break 3;
} while (false);
$t3609 = F20::run($l2, 271327, 7);
$t3610 = $t3609;
if ($t3610) { break 2; }
$l6 = 0;
$l8 = $l11;
$t3611 = ($l9 < 1);
if ($t3611) { continue 7; }
break 6;
} while (false);
F69::run($l1, $l13, $l14);
__storeI328($l0 + 2884, $l12);
$l3 = ($l0 + 1872) & 0xFFFFFFFF;
do {
$t3612 = __loadI64($l0 + 1888);
$t3613 = ($t3612 < 1);
if ($t3613) { break 1; }
F61::run($l3);
} while (false);
$t3614 = __loadI64($l5 + 11304);
__storeI64($l3 + 16, $t3614);
$t3615 = __loadI64($l5 + 11296);
__storeI64($l3 + 8, $t3615);
$t3616 = __loadI64($l5 + 11288);
__storeI64($l3, $t3616);
$l2 = 1;
__storeI328($l0 + 2885, $l6 & 1);
$l3 = ($l0 + 1896) & 0xFFFFFFFF;
do {
$t3617 = __loadI64($l0 + 1912);
$t3618 = ($t3617 < 1);
if ($t3618) { break 1; }
F61::run($l3);
} while (false);
$t3619 = __loadI64($l5 + 11280);
__storeI64($l3 + 16, $t3619);
$t3620 = __loadI64($l5 + 11272);
__storeI64($l3 + 8, $t3620);
$t3621 = __loadI64($l5 + 11264);
__storeI64($l3, $t3621);
break 98;
} while (false);
__storeI64($l5 + 8488, 0);
__storeI64($l5 + 8480, 4);
__storeI32($l5 + 8476, 0);
__storeI32($l5 + 8472, 302591);
$t3622 = F165::run(($l5 + 11240) & 0xFFFFFFFF, ($l5 + 8472) & 0xFFFFFFFF);
$t3623 = (($t3622 & 1) === 0);
if ($t3623) { break 2; }
do {
$t3624 = ($l9 < 1);
if ($t3624) { break 1; }
F61::run(($l5 + 11240) & 0xFFFFFFFF);
} while (false);
F703::run(($l5 + 1584) & 0xFFFFFFFF, $l3, 0);
$t3625 = __loadI64($l5 + 1600);
$l9 = $t3625;
__storeI64($l5 + 11232, $l9);
$t3626 = __loadI64($l5 + 1592);
$l7 = $t3626;
__storeI64($l5 + 11224, $l7);
$t3627 = __loadI64($l5 + 1584);
__storeI64($l5 + 11216, $t3627);
do {
$t3628 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l7) === 0);
if ($t3628) { break 1; }
do {
$t3629 = __loadI64($l5 + 11280);
$t3630 = ($t3629 < 1);
if ($t3630) { break 1; }
F61::run(($l5 + 11264) & 0xFFFFFFFF);
} while (false);
$t3631 = __loadI64($l5 + 11232);
__storeI64($l5 + 11280, $t3631);
$t3632 = __loadI64($l5 + 11224);
__storeI64($l5 + 11272, $t3632);
$t3633 = __loadI64($l5 + 11216);
__storeI64($l5 + 11264, $t3633);
$l8 = __add64($l8, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t3634 = ($l9 < 1);
if ($t3634) { break 1; }
F61::run(($l5 + 11216) & 0xFFFFFFFF);
} while (false);
F69::run($l1, $l13, $l14);
do {
$t3635 = __loadI64($l5 + 11280);
$t3636 = ($t3635 < 1);
if ($t3636) { break 1; }
F61::run(($l5 + 11264) & 0xFFFFFFFF);
} while (false);
$t3637 = __loadI64($l5 + 11304);
$t3638 = ($t3637 < 1);
if ($t3638) { break 95; }
F61::run(($l5 + 11288) & 0xFFFFFFFF);
$l2 = 0;
break 96;
} while (false);
F1515::run(($l5 + 11184) & 0xFFFFFFFF, $l3);
do {
$t3639 = __loadI328U($l5 + 11184);
$t3640 = ($t3639 === 0);
if ($t3640) { break 1; }
do {
$t3641 = __loadI64($l5 + 11256);
$t3642 = ($t3641 < 1);
if ($t3642) { break 1; }
F61::run(($l5 + 11240) & 0xFFFFFFFF);
} while (false);
do {
$t3643 = __loadI64($l5 + 11304);
$t3644 = ($t3643 < 1);
if ($t3644) { break 1; }
F61::run(($l5 + 11288) & 0xFFFFFFFF);
} while (false);
$t3645 = __loadI64($l16 + 16);
__storeI64($l5 + 11304, $t3645);
$t3646 = __loadI64($l16 + 8);
__storeI64($l5 + 11296, $t3646);
$t3647 = __loadI64($l16);
__storeI64($l5 + 11288, $t3647);
$l12 = 13;
$l8 = $l11;
continue 4;
} while (false);
$t3648 = F1652::run(($l5 + 11240) & 0xFFFFFFFF);
$l12 = $t3648 & 255;
do {
$t3649 = __loadI64($l5 + 11256);
$t3650 = ($t3649 < 1);
if ($t3650) { break 1; }
F61::run(($l5 + 11240) & 0xFFFFFFFF);
} while (false);
do {
$t3651 = ($l12 === 14);
if ($t3651) { break 1; }
do {
$t3652 = __loadI64($l5 + 11304);
$t3653 = ($t3652 < 1);
if ($t3653) { break 1; }
F61::run(($l5 + 11288) & 0xFFFFFFFF);
} while (false);
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
__storeI32($l15 + 16, 0);
__storeI32($l5 + 11288, 309776);
$l8 = $l11;
continue 4;
} while (false);
F69::run($l1, $l13, $l14);
do {
$t3654 = __loadI64($l5 + 11280);
$t3655 = ($t3654 < 1);
if ($t3655) { break 1; }
F61::run(($l5 + 11264) & 0xFFFFFFFF);
} while (false);
$t3656 = __loadI64($l5 + 11304);
$t3657 = ($t3656 < 1);
if ($t3657) { break 94; }
F61::run(($l5 + 11288) & 0xFFFFFFFF);
$l2 = 0;
break 95;
} while (false);
$l6 = 1;
$l8 = $l11;
$t3658 = ($l9 < 1);
if ($t3658) { continue 2; }
} while (false);
F61::run(($l5 + 11240) & 0xFFFFFFFF);
$l8 = $l11;
continue 1;
}
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3659 = $l3;
if ($t3659 === 0) { break 1; } elseif ($t3659 === 1) { break 2; } else { break 92; }
} while (false);
__storeI328($l0 + 2885, 1);
$l2 = 1;
break 91;
} while (false);
__storeI328($l0 + 2885, 0);
$l2 = 1;
break 90;
} while (false);
$t3660 = F1652::run($l3);
$l3 = $t3660 & 255;
$t3661 = ($l3 === 14);
if ($t3661) { break 79; }
__storeI328($l0 + 2884, $l3);
do {
$t3662 = __loadI64($l0 + 1888);
$t3663 = ($t3662 < 1);
if ($t3663) { break 1; }
F61::run(($l0 + 1872) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1876, 0);
__storeI32($l0 + 1872, 309776);
__storeI64($l0 + 1884, 0);
__storeI32($l0 + 1892, 0);
$l2 = 1;
break 89;
} while (false);
F61::run($l3);
} while (false);
$t3664 = __loadI64($l5 + 11360);
__storeI64($l3 + 16, $t3664);
$t3665 = __loadI64($l5 + 11352);
__storeI64($l3 + 8, $t3665);
$t3666 = __loadI64($l5 + 11344);
__storeI64($l3, $t3666);
$l2 = 1;
break 87;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8536, 0);
__storeI64($l5 + 8528, 21);
$l3 = 0;
__storeI32($l5 + 8524, 0);
__storeI32($l5 + 8520, 290999);
$t3667 = F1018::run(($l5 + 8520) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
__storeI328($l0 + 2882, $t3667 & 1);
do {
$t3668 = __loadI64($l5 + 12816);
$l8 = $t3668;
$t3669 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$t3670 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t3669) !== 8);
if ($t3670) { break 1; }
$t3671 = __loadI32($l5 + 12800);
$t3672 = __loadI64((($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3671));
$l3 = (int)(($t3672 === 7310016644531187297));
} while (false);
do {
$t3673 = ($l8 < 1);
if ($t3673) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2883, $l3);
$l2 = 1;
break 85;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t3674 = $l3;
if ($t3674 === 0) { break 1; } elseif ($t3674 === 1) { break 2; } elseif ($t3674 === 2) { break 3; } else { break 86; }
} while (false);
$l2 = 1;
__storeI3216($l0 + 2880, 1);
break 85;
} while (false);
__storeI3216($l0 + 2880, 0);
$l2 = 1;
break 84;
} while (false);
__storeI3216($l0 + 2880, 256);
$l2 = 1;
break 83;
} while (false);
$l3 = 0;
__storeI328($l0 + 2878, 0);
$t3675 = ($l9 !== 8);
if ($t3675) { break 2; }
$t3676 = __loadI64($l2);
$l3 = (int)(($t3676 === 7812726301368083819));
} while (false);
__storeI328($l0 + 2879, $l3);
$l3 = 0;
break 2;
} while (false);
__storeI328($l0 + 2879, 0);
$t3677 = ($l9 !== 10);
if ($t3677) { break 1; }
$t3678 = F20::run($l2, 271569, 10);
$l3 = (int)(($t3678 === 0));
} while (false);
do {
$t3679 = ($l8 < 1);
if ($t3679) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
$t3680 = ($l3 === 0);
if ($t3680) { break 79; }
__storeI328($l0 + 2882, 1);
break 79;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3681 = (__s32($l3) < __s32(0));
if ($t3681) { break 77; }
__storeI328($l0 + 2919, (($l3 < 5)) ? $l3 : 5);
$l2 = 1;
break 77;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3682 = $l3;
if ($t3682 === 0) { break 1; } elseif ($t3682 === 1) { break 2; } else { break 77; }
} while (false);
$l2 = 1;
__storeI3216($l0 + 2917, 1);
break 76;
} while (false);
__storeI3216($l0 + 2917, 0);
$l2 = 1;
break 75;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 8632, 0);
__storeI64($l5 + 8624, 34);
$l2 = 0;
__storeI32($l5 + 8620, 0);
__storeI32($l5 + 8616, 288940);
$t3683 = F58::run(($l5 + 8616) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t3683;
do {
$t3684 = __loadI64($l5 + 12816);
$t3685 = ($t3684 < 1);
if ($t3685) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3686 = (__s32($l3) < __s32(0));
if ($t3686) { break 73; }
$l2 = 1;
__storeI328($l0 + 2915, ($l3) ? ((($l3 === 1)) ? 2 : 0) : 1);
$t3687 = ($l10 !== 65);
if ($t3687) { break 73; }
__storeI328($l0 + 2916, 0);
break 73;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3688 = (__s32($l3) < __s32(0));
if ($t3688) { break 71; }
__storeI328($l0 + 2912, (($l3 < 6)) ? $l3 : 6);
$l2 = 1;
break 71;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t3689 = $l3;
if ($t3689 === 0) { break 1; } elseif ($t3689 === 1) { break 2; } else { break 71; }
} while (false);
$l2 = 1;
__storeI328($l0 + 2911, 1);
break 70;
} while (false);
__storeI328($l0 + 2911, 0);
$l2 = 1;
break 69;
} while (false);
$t3690 = __loadI32($l1);
$t3691 = ($t3690 !== 1869903201);
if ($t3691) { break 2; }
do {
$t3692 = ($l8 < 1);
if ($t3692) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2760, 0);
__storeI328($l0 + 2914, 0);
__storeI64($l0 + 2768, 0);
$l2 = 1;
break 68;
} while (false);
$t3693 = F20::run($l1, 263965, 9);
$l2 = (int)(($t3693 === 0));
} while (false);
do {
$t3694 = ($l8 < 1);
if ($t3694) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t3695 = ($l2 === 0);
if ($t3695) { break 1; }
$l2 = 1;
__storeI328($l0 + 2914, 1);
__storeI64($l0 + 2760, 0);
__storeI64($l0 + 2768, 0);
break 67;
} while (false);
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
$l2 = 0;
$t3696 = __loadI328U($l5 + 12896);
$t3697 = ($t3696 !== 1);
if ($t3697) { break 66; }
do {
do {
$t3698 = __loadI328U($l5 + 12920);
$t3699 = ($t3698 + 4294967295) & 0xFFFFFFFF;
if ($t3699 === 0) { break 2; } elseif ($t3699 === 1) { break 1; } else { break 68; }
} while (false);
$t3700 = __loadF64($l5 + 12912);
$l19 = $t3700;
__storeI328($l0 + 2914, 0);
__storeI64($l0 + 2760, 0);
__storeF64($l0 + 2768, $l19);
$l2 = 1;
break 67;
} while (false);
$t3701 = __loadF64($l5 + 12904);
$l19 = $t3701;
__storeI328($l0 + 2914, 0);
__storeF64($l0 + 2760, $l19);
__storeI64($l0 + 2768, 0);
$l2 = 1;
break 66;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3702 = ($l3 === 5);
if ($t3702) { break 54; }
__storeI328($l0 + 2913, $l3);
$l2 = 1;
break 64;
} while (false);
$t3703 = __loadI32($l5 + 12800);
$t3704 = __loadI32((($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3703));
$l2 = (int)(($t3704 === 1701736302));
} while (false);
do {
$t3705 = ($l8 < 1);
if ($t3705) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t3706 = ($l2 === 0);
if ($t3706) { break 1; }
__storeI328($l0 + 2877, 0);
__storeI3216($l0 + 2875, 0);
$l2 = 1;
break 63;
} while (false);
F64::run(($l5 + 11392) & 0xFFFFFFFF, $l3);
$t3707 = __loadI32($l5 + 11392);
$l12 = $t3707;
do {
$t3708 = __loadI64($l5 + 11400);
$l13 = $t3708;
$t3709 = ($l13 !== 0);
if ($t3709) { break 1; }
$t3710 = __loadI64($l5 + 11408);
F69::run($l12, 0, $t3710);
$l2 = 0;
break 63;
} while (false);
$l7 = __add64($l13, 1);
$t3711 = __loadI64($l5 + 11408);
$l11 = $t3711;
$l16 = 0;
$l8 = 0;
$l6 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l12 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l2;
$l8 = __add64($l8, 1);
$t3712 = ($l7 === $l8);
if ($t3712) { break 2; }
F60::run(($l5 + 1560) & 0xFFFFFFFF, $l3);
__storeI64($l5 + 8704, 0);
__storeI64($l5 + 8696, 33);
__storeI32($l5 + 8692, 0);
__storeI32($l5 + 8688, 291887);
$t3713 = __loadI64($l5 + 1576);
$l9 = $t3713;
__storeI64($l5 + 11384, $l9);
$t3714 = __loadI64($l5 + 1568);
__storeI64($l5 + 11376, $t3714);
$t3715 = __loadI64($l5 + 1560);
__storeI64($l5 + 11368, $t3715);
$t3716 = F58::run(($l5 + 8688) & 0xFFFFFFFF, ($l5 + 11368) & 0xFFFFFFFF);
$l10 = $t3716;
do {
$t3717 = ($l9 < 1);
if ($t3717) { break 1; }
F61::run(($l5 + 11368) & 0xFFFFFFFF);
} while (false);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l2 = 1;
do {
$t3718 = $l10;
if ($t3718 === 0) { continue 2; } elseif ($t3718 === 1) { break 4; } elseif ($t3718 === 2) { break 5; } else { break 1; }
} while (false);
break;
}
F69::run($l12, $l13, $l11);
$l2 = 0;
break 67;
} while (false);
F69::run($l12, $l13, $l11);
$l2 = 1;
__storeI328($l0 + 2877, $l16 & 1);
__storeI328($l0 + 2876, $l6 & 1);
__storeI328($l0 + 2875, $l1 & 1);
break 66;
} while (false);
$l6 = 1;
break 2;
} while (false);
$l16 = 1;
} while (false);
$l2 = $l1;
continue 1;
}
} while (false);
$l1 = 0;
$l20 = 0.0;
$t3719 = __loadI64($l5 + 11456);
$l14 = $t3719;
$l9 = $l11;
$l3 = $l30;
$l12 = 0;
$l19 = 0.0;
$l36 = 0;
$l37 = 0;
$l16 = 0;
$l6 = 0;
$l15 = 0;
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
$t3720 = ($l9 === 0);
if ($t3720) { break 1; }
F60::run(($l5 + 1536) & 0xFFFFFFFF, $l3);
$t3721 = __loadI64($l5 + 1552);
$l8 = $t3721;
__storeI64($l5 + 11432, $l8);
$t3722 = __loadI64($l5 + 1544);
$l7 = $t3722;
__storeI64($l5 + 11424, $l7);
$t3723 = __loadI32($l5 + 1540);
__storeI32($l5 + 11420, $t3723);
$t3724 = __loadI32($l5 + 1536);
$l2 = $t3724;
__storeI32($l5 + 11416, $l2);
$l10 = (int)(($l8 < -6917529027641081856));
$l2 = ($l10) ? (($l5 + 11416) & 0xFFFFFFFF) : $l2;
$l13 = ($l10) ? ((__shru64($l8, 56)) & 31) : $l7;
$l7 = __add64($l13, -4);
$t3725 = __ltu64(8, $l7);
if ($t3725) { break 6; }
$t3726 = ($l7 & 0xFFFFFFFF);
if ($t3726 === 0) { break 5; } elseif ($t3726 === 1) { break 6; } elseif ($t3726 === 2) { break 6; } elseif ($t3726 === 3) { break 6; } elseif ($t3726 === 4) { break 4; } elseif ($t3726 === 5) { break 2; } elseif ($t3726 === 6) { break 6; } elseif ($t3726 === 7) { break 6; } elseif ($t3726 === 8) { break 3; } else { break 5; }
} while (false);
F69::run($l30, $l11, $l14);
__storeI328($l0 + 2913, $l1);
$l2 = 1;
__storeI328($l0 + 2877, $l16 & 1);
__storeI328($l0 + 2876, $l6 & 1);
__storeI328($l0 + 2875, $l15 & 1);
__storeI32($l0 + 2836, $l37);
__storeI328($l0 + 2835, $l36);
__storeI328($l0 + 2914, $l12 & 1);
__storeF64($l0 + 2760, $l19);
__storeF64($l0 + 2768, $l20);
break 69;
} while (false);
$t3727 = F20::run($l2, 270554, 9);
$t3728 = $t3727;
if ($t3728) { break 4; }
$l15 = 1;
$t3729 = ($l8 < 1);
if ($t3729) { break 6; }
F61::run(($l5 + 11416) & 0xFFFFFFFF);
break 6;
} while (false);
$t3730 = F20::run($l2, 269163, 12);
$t3731 = $t3730;
if ($t3731) { break 3; }
$l6 = 1;
$t3732 = ($l8 < 1);
if ($t3732) { break 5; }
F61::run(($l5 + 11416) & 0xFFFFFFFF);
break 5;
} while (false);
$t3733 = __loadI64($l2);
$t3734 = ($t3733 !== 7308895159765530223);
if ($t3734) { break 2; }
$l16 = 1;
$t3735 = ($l8 < 1);
if ($t3735) { break 4; }
F61::run(($l5 + 11416) & 0xFFFFFFFF);
break 4;
} while (false);
$t3736 = __loadI32($l2);
$t3737 = ($t3736 === 1701736302);
if ($t3737) { break 2; }
} while (false);
do {
do {
$t3738 = F1814::run(($l5 + 11416) & 0xFFFFFFFF);
$l10 = $t3738 & 255;
$t3739 = ($l10 === 5);
if ($t3739) { break 1; }
$t3740 = ($l8 < 1);
if ($t3740) { break 2; }
F61::run(($l5 + 11416) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = 0;
do {
do {
do {
do {
$t3741 = ($l13 === 4);
if ($t3741) { break 1; }
$t3742 = ($l13 !== 9);
if ($t3742) { break 2; }
$t3743 = F20::run($l2, 263965, 9);
$l10 = (int)(($t3743 === 0));
break 2;
} while (false);
$t3744 = __loadI32($l2);
$t3745 = ($t3744 !== 1869903201);
if ($t3745) { break 1; }
$l12 = 0;
$l20 = 0.0;
$t3746 = ($l8 < 1);
if ($t3746) { break 2; }
F61::run(($l5 + 11416) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t3747 = ($l8 < 1);
if ($t3747) { break 1; }
F61::run(($l5 + 11416) & 0xFFFFFFFF);
} while (false);
$t3748 = ($l10 === 0);
if ($t3748) { break 2; }
$l20 = 0.0;
$l12 = 1;
} while (false);
$l19 = 0.0;
break 4;
} while (false);
do {
$t3749 = __loadI32($l0 + 2844);
$t3750 = F67::run($l3, $t3749);
$l8 = $t3750;
$t3751 = (($l8 & 255) !== 1);
if ($t3751) { break 1; }
$l37 = ((__shru64($l8, 8)) & 0xFFFFFFFF);
$l36 = 1;
break 4;
} while (false);
F82::run(($l5 + 12896) & 0xFFFFFFFF, $l3, $l4);
do {
$t3752 = __loadI328U($l5 + 12896);
$t3753 = ($t3752 !== 1);
if ($t3753) { break 1; }
$t3754 = __loadF64($l5 + 12912);
$l20 = $t3754;
$l12 = 0;
$l19 = 0.0;
do {
$t3755 = __loadI328U($l5 + 12920);
$t3756 = ($t3755 + 4294967295) & 0xFFFFFFFF;
if ($t3756 === 0) { break 1; } elseif ($t3756 === 1) { break 5; } else { break 2; }
} while (false);
$t3757 = __loadF64($l5 + 12904);
$l19 = $t3757;
$l20 = 0.0;
break 4;
} while (false);
F69::run($l30, $l11, $l14);
$l2 = 0;
break 65;
} while (false);
$l1 = $l10;
break 2;
} while (false);
$l16 = 0;
do {
$t3758 = ($l8 < 1);
if ($t3758) { break 1; }
F61::run(($l5 + 11416) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
$l15 = 0;
} while (false);
$l9 = __add64($l9, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t3759 = (__s32($l2) < __s32(0));
if ($t3759) { break 1; }
__storeI328($l0 + 2464, 0);
__storeI64($l0 + 2456, 0);
__storeI64($l0 + 2448, 0);
__storeI328($l0 + 2874, (($l2 < 7)) ? $l2 : 7);
$l2 = 1;
break 60;
} while (false);
F82::run(($l5 + 11464) & 0xFFFFFFFF, $l3, $l4);
$l2 = 0;
$t3760 = __loadI328U($l5 + 11464);
$t3761 = ($t3760 !== 1);
if ($t3761) { break 59; }
$t3762 = __loadI328U($l5 + 11488);
$l3 = $t3762;
$t3763 = (((($l3 + 4294967295) & 0xFFFFFFFF) & 255) > 1);
if ($t3763) { break 59; }
__storeI328($l0 + 2874, 0);
$t3764 = __loadI64($l5 + 11472);
__storeI64($l0 + 2448, $t3764);
$t3765 = __loadI64($l5 + 11480);
__storeI64($l0 + 2456, $t3765);
__storeI328($l0 + 2464, $l3);
$l3 = ((($l5 + 11464) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$t3766 = __loadI32($l3);
__storeI32($l0 + 2465, $t3766);
$t3767 = __loadI32($l3 + 3);
__storeI32($l0 + 2468, $t3767);
$l2 = 1;
break 59;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t3768 = ($l8 !== 1);
if ($t3768) { break 1; }
$t3769 = (((int)(((\unpack('e', \pack('q', $l9))[1]) >= (0.0)))) === 0);
if ($t3769) { break 48; }
__storeI328($l0 + 2873, 0);
__storeI64($l0 + 2672, $l9);
$l2 = 1;
break 58;
} while (false);
F80::run(($l5 + 1504) & 0xFFFFFFFF, $l3, $l4);
$l2 = 0;
$t3770 = __loadI64($l5 + 1504);
$t3771 = ($t3770 !== 1);
if ($t3771) { break 57; }
$t3772 = __loadI64($l5 + 1512);
$l8 = $t3772;
$t3773 = (((int)(((\unpack('e', \pack('q', $l8))[1]) >= (0.0)))) === 0);
if ($t3773) { break 57; }
$l2 = 1;
__storeI328($l0 + 2873, 1);
__storeI64($l0 + 2672, $l8);
break 57;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3774 = (__s32($l3) < __s32(0));
if ($t3774) { break 55; }
do {
$t3775 = ($l3 < 6);
if ($t3775) { break 1; }
$t3776 = __loadI328U($l1 + 2871);
$l3 = $t3776;
} while (false);
__storeI328($l0 + 2871, $l3);
$l2 = 1;
break 55;
} while (false);
$t3777 = __loadF64($l5 + 12912);
__storeF64($l0 + 2792, $t3777);
__storeI64($l0 + 2664, 0);
$l2 = 1;
break 54;
} while (false);
$t3778 = __loadF64($l5 + 12904);
$l19 = $t3778;
__storeI64($l0 + 2792, 0);
__storeF64($l0 + 2664, $l19);
$l2 = 1;
break 53;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3779 = (__s32($l3) < __s32(0));
if ($t3779) { break 51; }
do {
$t3780 = ($l3 < 4);
if ($t3780) { break 1; }
$t3781 = __loadI328U($l1 + 2869);
$l3 = $t3781;
} while (false);
__storeI328($l0 + 2869, $l3);
$l2 = 1;
break 51;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t3782 = (__s32($l3) < __s32(0));
if ($t3782) { break 49; }
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t3783 = $l3;
if ($t3783 === 0) { break 8; } elseif ($t3783 === 1) { break 1; } elseif ($t3783 === 2) { break 2; } elseif ($t3783 === 3) { break 3; } elseif ($t3783 === 4) { break 4; } elseif ($t3783 === 5) { break 5; } elseif ($t3783 === 6) { break 6; } else { break 7; }
} while (false);
$l2 = 4;
break 7;
} while (false);
$l2 = 1;
break 6;
} while (false);
$l2 = 2;
break 5;
} while (false);
$l2 = 5;
break 4;
} while (false);
$l2 = 3;
break 3;
} while (false);
$t3784 = __loadI328U($l1 + 2868);
$l2 = $t3784;
break 2;
} while (false);
$l2 = 6;
} while (false);
__storeI328($l0 + 2868, $l2);
$l2 = 1;
break 49;
} while (false);
$t3785 = __loadI32($l5 + 12800);
$t3786 = F20::run(($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3785, 268421, 6);
$l2 = (int)(($t3786 === 0));
} while (false);
do {
$t3787 = ($l8 < 1);
if ($t3787) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t3788 = ($l2 === 0);
if ($t3788) { break 1; }
__storeI64($l0 + 2656, 0);
$l2 = 1;
break 48;
} while (false);
F80::run(($l5 + 1488) & 0xFFFFFFFF, $l3, $l4);
$t3789 = __loadI64($l5 + 1488);
$t3790 = ($t3789 !== 1);
if ($t3790) { break 37; }
$t3791 = __loadI64($l5 + 1496);
__storeI64($l0 + 2656, $t3791);
$l2 = 1;
break 47;
} while (false);
$t3792 = __loadI32($l5 + 12800);
$t3793 = F20::run(($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3792, 268421, 6);
$l2 = (int)(($t3793 === 0));
} while (false);
do {
$t3794 = ($l8 < 1);
if ($t3794) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t3795 = ($l2 === 0);
if ($t3795) { break 1; }
__storeI64($l0 + 2648, 0);
$l2 = 1;
break 46;
} while (false);
F80::run(($l5 + 1472) & 0xFFFFFFFF, $l3, $l4);
$t3796 = __loadI64($l5 + 1472);
$t3797 = ($t3796 !== 1);
if ($t3797) { break 35; }
$t3798 = __loadI64($l5 + 1480);
__storeI64($l0 + 2648, $t3798);
$l2 = 1;
break 45;
} while (false);
$t3799 = __loadI32($l5 + 11496);
$t3800 = __loadI64($l5 + 11512);
F69::run($t3799, 0, $t3800);
break 34;
} while (false);
$t3801 = __loadI32($l5 + 12800);
$t3802 = F20::run(($l10) ? (($l5 + 12800) & 0xFFFFFFFF) : $t3801, 266094, 12);
$l2 = (int)(($t3802 === 0));
} while (false);
do {
$t3803 = ($l8 < 1);
if ($t3803) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t3804 = ($l2 === 0);
if ($t3804) { break 1; }
$t3805 = __loadI32($l1 + 2844);
__storeI32($l0 + 2844, $t3805);
$l2 = 1;
break 43;
} while (false);
$t3806 = __loadI32($l1 + 2844);
$t3807 = F67::run($l3, $t3806);
$l8 = $t3807;
$t3808 = (($l8 & 255) !== 1);
if ($t3808) { break 32; }
__storeI6432($l0 + 2844, __shru64($l8, 8));
$l2 = 1;
break 42;
} while (false);
$t3809 = __loadI6432U($l0 + 1800);
F70::run($t3809);
} while (false);
__storeI64($l0 + 1816, $l9);
__storeI64($l0 + 1808, $l17);
__storeI32($l0 + 1804, 0);
__storeI32($l0 + 1800, $l1);
$l2 = 1;
break 40;
} while (false);
$t3810 = __loadI6432U($l3);
F70::run($t3810);
} while (false);
$t3811 = __loadI64($l5 + 12912);
__storeI64($l3 + 16, $t3811);
$t3812 = __loadI64($l5 + 12904);
__storeI64($l3 + 8, $t3812);
$t3813 = __loadI64($l5 + 12896);
__storeI64($l3, $t3813);
$l2 = 1;
break 38;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
F1807::run($l0, $l10, $l3, $l4);
$l2 = 1;
break 36;
} while (false);
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l5 + 12896) & 0xFFFFFFFF, 0, 440);
$t3814 = __loadI32($l0 + 2424);
$l44 = $t3814;
__storeI64($l0 + 2424, 0);
$t3815 = __loadI64($l0 + 2432);
$l45 = $t3815;
__storeI64($l0 + 2432, 0);
$t3816 = __loadI64($l0 + 2440);
$l46 = $t3816;
__storeI64($l0 + 2440, 0);
$l47 = ($l0 + 952) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l5 + 17336) & 0xFFFFFFFF, $l47, 56);
$l48 = ($l0 + 1104) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l5 + 17288) & 0xFFFFFFFF, $l48, 48);
$l49 = ($l0 + 424) & 0xFFFFFFFF;
$t3817 = __loadI328U((($l0 + 2850) & 0xFFFFFFFF));
$l2 = $t3817;
$t3818 = __loadI3216U($l0 + 2848);
$l1 = $t3818;
$t3819 = __loadI328U($l0 + 2922);
$l50 = $t3819;
$t3820 = __loadI328U($l0 + 2923);
$l51 = $t3820;
do {
$t3821 = __loadI328U($l0 + 424);
$t3822 = ($t3821 !== 1);
if ($t3822) { break 1; }
F249::run($l49);
} while (false);
__storeI328($l0 + 424, 0);
$l52 = ($l0 + 176) & 0xFFFFFFFF;
do {
$t3823 = __loadI328U($l0 + 176);
$t3824 = ($t3823 !== 1);
if ($t3824) { break 1; }
F250::run($l52);
} while (false);
__storeI328($l0 + 176, 0);
$l53 = ($l0 + 888) & 0xFFFFFFFF;
do {
$t3825 = __loadI328U($l0 + 888);
$t3826 = ($t3825 !== 1);
if ($t3826) { break 1; }
F987::run($l53);
} while (false);
__storeI328($l0 + 888, 0);
$l54 = ($l0 + 2400) & 0xFFFFFFFF;
do {
$t3827 = __loadI64($l0 + 2416);
$t3828 = ($t3827 < 1);
if ($t3828) { break 1; }
F61::run($l54);
} while (false);
$l2 = ($l2 << (16 & 31)) & 0xFFFFFFFF;
__storeI64($l0 + 2404, 0);
__storeI32($l0 + 2400, 309776);
__storeI64($l0 + 2412, 0);
__storeI32($l0 + 2420, 0);
do {
$l55 = (int)(($l10 !== 39));
$t3829 = $l55;
if ($t3829) { break 1; }
__storeI32($l0 + 2840, 0);
__storeI328($l5 + 15848, 0);
__storeI64($l5 + 15840, 0);
__storeI64($l5 + 15832, 0);
__storeI64($l5 + 15856, 0);
__storeI64($l5 + 15864, 0);
__storeI328($l5 + 15872, 0);
__copy($__bloodpdfEngineM, $l47, ($l5 + 15832) & 0xFFFFFFFF, 48);
__storeI328($l0 + 1000, 0);
__storeI64($l48 + 8, 0);
__storeI64($l48, 0);
__storeI64($l0 + 1128, 0);
__storeI328($l0 + 1120, 2);
__storeI64($l0 + 1136, 0);
__storeI3216($l0 + 2849, 0);
__storeI328($l0 + 2848, 0);
__storeI328($l0 + 1144, 2);
__storeI3216($l0 + 2922, 256);
} while (false);
$l56 = $l1 | $l2;
F687::run(($l5 + 17960) & 0xFFFFFFFF, $l3, 44);
$l57 = __add64($l45, 1);
$l58 = ((($l5 + 16984) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l59 = ((($l5 + 17064) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l60 = ($l5 + 13280) & 0xFFFFFFFF;
$l61 = ($l5 + 13224) & 0xFFFFFFFF;
$l41 = ((($l5 + 17224) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l31 = ((($l5 + 16632) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l43 = ((($l5 + 16576) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l62 = ($l5 + 13308) & 0xFFFFFFFF;
$l6 = ($l5 + 13304) & 0xFFFFFFFF;
$l33 = ($l5 + 13137) & 0xFFFFFFFF;
$l42 = ($l5 + 13136) & 0xFFFFFFFF;
$l32 = ((($l5 + 16920) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l63 = ($l5 + 13057) & 0xFFFFFFFF;
$l64 = ((($l5 + 12896) & 0xFFFFFFFF) + 160) & 0xFFFFFFFF;
$l65 = ((($l5 + 16680) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l66 = (($l5 + 12896) & 0xFFFFFFFF) | 1;
$l67 = ((($l5 + 16760) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l37 = (($l5 + 17776) & 0xFFFFFFFF) | 4;
$l68 = ($l5 + 13256) & 0xFFFFFFFF;
$l69 = ($l5 + 13200) & 0xFFFFFFFF;
$l70 = (($l5 + 17984) & 0xFFFFFFFF);
$l71 = (($l5 + 18008) & 0xFFFFFFFF);
$t3830 = __loadI64($l5 + 17968);
$l25 = $t3830;
$l72 = (int)(($l10 === 39));
$l73 = ($l0 + 2850) & 0xFFFFFFFF;
$l15 = ($l5 + 13330) & 0xFFFFFFFF;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3831 = ($l22 === $l25);
if ($t3831) { break 1; }
__storeI64($l69, 0);
__storeI64($l69 + 8, 0);
$l30 = 0;
__storeI328($l69 + 16, 0);
__storeI64($l61, 0);
__storeI64($l61 + 8, 0);
__storeI328($l61 + 16, 0);
__storeI64($l68, 0);
__storeI64($l68 + 8, 0);
__storeI64($l60, 0);
__storeI64($l60 + 8, 0);
__storeI328($l5 + 13272, 2);
__storeI328($l5 + 13248, 0);
__storeI328($l5 + 13296, 2);
__storeI328($l5 + 13056, 0);
__storeI328($l5 + 13136, 0);
__storeI328($l5 + 12896, 0);
__storeI32($l5 + 13304, 309776);
$t3832 = __loadI32($l5 + 17960);
$l3 = $t3832;
__storeI64($l62 + 15, 0);
__storeI64($l62 + 8, 0);
__storeI64($l62, 0);
$l74 = 1;
__storeI3216($l5 + 13331, 1);
$l3 = ($l3 + (__mul32((($l22 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l75 = 0;
$l12 = 0;
do {
$t3833 = $l72;
if ($t3833) { break 1; }
do {
do {
$l8 = __remu64($l22, $l57);
$t3834 = ($l8 !== 0);
if ($t3834) { break 1; }
__copy($__bloodpdfEngineM, $l69, ($l5 + 17336) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l68, ($l5 + 17288) & 0xFFFFFFFF, 48);
$l12 = $l56;
$l74 = $l51;
$l75 = $l50;
break 2;
} while (false);
$l2 = ($l44 + (__mul32((($l8 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l69, ($l2 + 4294967160) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l68, ($l2 + 4294967216) & 0xFFFFFFFF, 48);
$l10 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t3835 = __loadI3216U($l10);
$t3836 = __loadI328U((($l10 + 2) & 0xFFFFFFFF));
$l12 = $t3835 | (($t3836 << (16 & 31)) & 0xFFFFFFFF);
$t3837 = __loadI328U((($l2 + 4294967292) & 0xFFFFFFFF));
$l75 = $t3837;
$t3838 = __loadI328U((($l2 + 4294967291) & 0xFFFFFFFF));
$l74 = $t3838;
} while (false);
__storeI3216($l5 + 13328, $l12);
__storeI328($l15, $l12 >> (16 & 31));
__storeI328($l5 + 13332, $l75);
__storeI328($l5 + 13331, $l74);
} while (false);
$l24 = __add64($l22, 1);
F687::run(($l5 + 17800) & 0xFFFFFFFF, $l3, 47);
$l11 = 0;
$t3839 = __loadI64($l5 + 17808);
$l18 = $t3839;
$l13 = 0;
$l9 = 0;
$l36 = 0;
$l76 = 0;
$l34 = 0;
$l16 = 0;
$l77 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3840 = ($l11 === $l18);
if ($t3840) { break 3; }
__storeI64($l37, 0);
__storeI64($l37 + 8, 0);
$l3 = 0;
__storeI32($l37 + 16, 0);
__storeI32($l5 + 17776, 309776);
$t3841 = __loadI32($l5 + 17800);
F64::run(($l5 + 17752) & 0xFFFFFFFF, ($t3841 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l14 = __add64($l11, 1);
$t3842 = __loadI64($l5 + 17760);
$l17 = $t3842;
$l8 = $l17;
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
$t3843 = ($l8 === 0);
if ($t3843) { break 1; }
$t3844 = __loadI32($l5 + 17752);
$l2 = ($t3844 + $l3) & 0xFFFFFFFF;
F60::run(($l5 + 288) & 0xFFFFFFFF, $l2);
__storeI64($l5 + 17720, 0);
__storeI64($l5 + 17712, 4);
__storeI32($l5 + 17708, 0);
__storeI32($l5 + 17704, 302591);
$t3845 = __loadI64($l5 + 304);
$l7 = $t3845;
__storeI64($l5 + 17744, $l7);
$t3846 = __loadI64($l5 + 296);
__storeI64($l5 + 17736, $t3846);
$t3847 = __loadI64($l5 + 288);
__storeI64($l5 + 17728, $t3847);
do {
$t3848 = F165::run(($l5 + 17728) & 0xFFFFFFFF, ($l5 + 17704) & 0xFFFFFFFF);
$t3849 = (($t3848 & 1) === 0);
if ($t3849) { break 1; }
do {
$t3850 = ($l7 < 1);
if ($t3850) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
F703::run(($l5 + 216) & 0xFFFFFFFF, $l2, 0);
$l2 = (int)(($l9 < 1));
$t3851 = __loadI64($l5 + 232);
$l9 = $t3851;
$t3852 = __loadI64($l5 + 224);
$l13 = $t3852;
$t3853 = __loadI32($l5 + 220);
$l10 = $t3853;
$t3854 = __loadI32($l5 + 216);
$l1 = $t3854;
do {
$t3855 = $l2;
if ($t3855) { break 1; }
F61::run($l6);
} while (false);
__storeI64($l5 + 13320, $l9);
__storeI64($l5 + 13312, $l13);
__storeI32($l5 + 13308, $l10);
__storeI32($l5 + 13304, $l1);
break 9;
} while (false);
do {
$t3856 = F1410::run(($l5 + 17728) & 0xFFFFFFFF);
$l10 = $t3856 & 255;
$t3857 = ($l10 === 4);
if ($t3857) { break 1; }
do {
$t3858 = __loadI64($l5 + 17744);
$t3859 = ($t3858 < 1);
if ($t3859) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
$l2 = $l16 & 255;
$l16 = 2;
do {
do {
$t3860 = $l2;
if ($t3860 === 0) { break 1; } elseif ($t3860 === 1) { break 2; } else { break 11; }
} while (false);
$t3861 = F1405::run($l10, $l10);
$l12 = ($t3861 & 0xFFFFFFFF);
__storeI328($l15, $l12 >> (16 & 31));
__storeI3216($l5 + 13328, $l12);
$l16 = 1;
$l30 = $l10;
break 10;
} while (false);
$t3862 = F1405::run($l30, $l10);
$l12 = ($t3862 & 0xFFFFFFFF);
__storeI328($l15, $l12 >> (16 & 31));
__storeI3216($l5 + 13328, $l12);
break 9;
} while (false);
$t3863 = F1621::run(($l5 + 17728) & 0xFFFFFFFF);
$l7 = $t3863;
$t3864 = (($l7 & 255) === 1);
if ($t3864) { break 7; }
__storeI64($l5 + 17696, 0);
__storeI64($l5 + 17688, 15);
__storeI32($l5 + 17684, 0);
__storeI32($l5 + 17680, 302477);
do {
do {
$t3865 = F165::run(($l5 + 17728) & 0xFFFFFFFF, ($l5 + 17680) & 0xFFFFFFFF);
$t3866 = $t3865 & 1;
if ($t3866) { break 1; }
__storeI64($l5 + 17672, 0);
__storeI64($l5 + 17664, 25);
__storeI32($l5 + 17660, 0);
__storeI32($l5 + 17656, 302467);
$t3867 = F165::run(($l5 + 17728) & 0xFFFFFFFF, ($l5 + 17656) & 0xFFFFFFFF);
$t3868 = (($t3867 & 1) === 0);
if ($t3868) { break 2; }
} while (false);
do {
$t3869 = __loadI64($l5 + 17744);
$t3870 = ($t3869 < 1);
if ($t3870) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
$t3871 = __loadI32($l0 + 2844);
F1789::run(($l5 + 17224) & 0xFFFFFFFF, $l2, $t3871, $l4);
$t3872 = __loadI328U($l5 + 17224);
$t3873 = ($t3872 === 0);
if ($t3873) { break 9; }
__copy($__bloodpdfEngineM, $l32, $l41, 56);
do {
$t3874 = (($l36 & 255) !== 1);
if ($t3874) { break 1; }
F987::run($l42);
} while (false);
$l36 = 1;
__storeI328($l5 + 13136, 1);
__copy($__bloodpdfEngineM, $l33, ($l5 + 16920) & 0xFFFFFFFF, 63);
break 9;
} while (false);
$t3875 = __loadI32($l0 + 2844);
$l10 = $t3875;
F1788::run(($l5 + 17064) & 0xFFFFFFFF, $l2, $l10, $l4);
do {
$t3876 = __loadI328U($l5 + 17064);
$t3877 = ($t3876 === 0);
if ($t3877) { break 1; }
do {
$t3878 = __loadI64($l5 + 17744);
$t3879 = ($t3878 < 1);
if ($t3879) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l67, $l59, 152);
$t3880 = (($l34 & 255) === 1);
if ($t3880) { break 6; }
break 7;
} while (false);
F1787::run(($l5 + 16984) & 0xFFFFFFFF, $l2, $l10, $l4);
do {
$t3881 = __loadI328U($l5 + 16984);
$t3882 = ($t3881 === 0);
if ($t3882) { break 1; }
do {
$t3883 = __loadI64($l5 + 17744);
$t3884 = ($t3883 < 1);
if ($t3884) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l65, $l58, 72);
$t3885 = (($l76 & 255) === 1);
if ($t3885) { break 4; }
break 5;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t3886 = $l55;
if ($t3886) { break 1; }
do {
$t3887 = F1245::run(($l5 + 17728) & 0xFFFFFFFF);
$l1 = $t3887 & 255;
$t3888 = ($l1 === 3);
if ($t3888) { break 1; }
do {
$t3889 = __loadI64($l5 + 17744);
$t3890 = ($t3889 < 1);
if ($t3890) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
do {
$l2 = $l77 & 255;
$t3891 = $l2;
if ($t3891) { break 1; }
__storeI328($l5 + 13331, $l1);
$l74 = $l1;
} while (false);
__storeI328($l5 + 13332, $l1);
$l77 = ($l2 + 1) & 0xFFFFFFFF;
$t3892 = (($l77 & 255) !== $l77);
if ($t3892) { break 11; }
$l75 = $l1;
break 17;
} while (false);
do {
$t3893 = F67::run($l2, $l10);
$l7 = $t3893;
$t3894 = (($l7 & 255) !== 1);
if ($t3894) { break 1; }
$l2 = ((__shru64($l7, 8)) & 0xFFFFFFFF);
do {
$t3895 = __loadI64($l5 + 17744);
$t3896 = ($t3895 < 1);
if ($t3896) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 2840, $l2);
break 17;
} while (false);
$l10 = 1;
$t3897 = __loadI64($l5 + 17744);
$l7 = $t3897;
$t3898 = __loadI64($l5 + 17736);
$l1 = (int)(($l7 < -6917529027641081856));
$l27 = __add64((($l1) ? ((__shru64($l7, 56)) & 31) : $t3898), -4);
$t3899 = __ltu64(2, $l27);
if ($t3899) { break 5; }
$t3900 = __loadI32($l5 + 17728);
$l1 = ($l1) ? (($l5 + 17728) & 0xFFFFFFFF) : $t3900;
$t3901 = ($l27 & 0xFFFFFFFF);
if ($t3901 === 0) { break 2; } elseif ($t3901 === 1) { break 4; } elseif ($t3901 === 2) { break 3; } else { break 2; }
} while (false);
$t3902 = __loadI64($l5 + 17744);
$t3903 = ($t3902 < 1);
if ($t3903) { break 15; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
break 15;
} while (false);
$t3904 = __loadI32($l1);
$t3905 = ($t3904 !== 1701736302);
if ($t3905) { break 3; }
$t3906 = ($l7 < 1);
if ($t3906) { break 14; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
break 14;
} while (false);
$t3907 = F20::run($l1, 268285, 6);
$t3908 = $t3907;
if ($t3908) { break 2; }
$t3909 = ($l7 < 1);
if ($t3909) { break 13; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
break 13;
} while (false);
$t3910 = F20::run($l1, 271833, 5);
$t3911 = ($t3910 === 0);
if ($t3911) { break 2; }
$t3912 = F20::run($l1, 268459, 5);
$l10 = (int)(($t3912 !== 0));
} while (false);
do {
$t3913 = ($l7 < 1);
if ($t3913) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
$t3914 = ($l10 === 0);
if ($t3914) { break 11; }
$t3915 = __loadI64($l5 + 17792);
$l27 = $t3915;
$t3916 = __loadI64($l5 + 17784);
$l7 = $t3916;
$t3917 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l78 = $t3917;
$t3918 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l78 < -6917529027641081856));
$l78 = ($l10) ? ((__shru64($l78, 56)) & 31) : $t3918;
$t3919 = ($l78 === 0);
if ($t3919) { break 3; }
$t3920 = __loadI32($l2);
$l2 = ($l10) ? $l2 : $t3920;
$t3921 = __loadI32($l5 + 17776);
$l10 = $t3921;
$t3922 = ($l10 === 0);
if ($t3922) { break 2; }
$t3923 = ($l27 < 1);
if ($t3923) { break 2; }
$t3924 = __ltu64($l27, $l7);
if ($t3924) { break 2; }
$t3925 = __ltu64((__sub64($l27, $l7)), $l78);
if ($t3925) { break 2; }
do {
$l1 = ($l78 & 0xFFFFFFFF);
$t3926 = ($l1 === 0);
if ($t3926) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l2, $l1);
} while (false);
$l7 = __add64($l7, $l78);
__storeI64($l5 + 17784, $l7);
break 3;
} while (false);
$t3927 = ($l7 < 1);
if ($t3927) { break 10; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
break 10;
} while (false);
__storeI64($l5 + 18024, $l27);
__storeI64($l5 + 18016, $l7);
$t3928 = __loadI32($l5 + 17780);
__storeI32($l5 + 18012, $t3928);
__storeI32($l5 + 18008, $l10);
F265::run(($l5 + 264) & 0xFFFFFFFF, $l71, $l2, $l78, 3932425071);
$t3929 = __loadI64($l5 + 280);
$l27 = $t3929;
__storeI64($l5 + 17792, $l27);
$t3930 = __loadI64($l5 + 272);
$l7 = $t3930;
__storeI64($l5 + 17784, $l7);
$t3931 = __loadI64($l5 + 264);
__storeI64($l5 + 17776, $t3931);
} while (false);
do {
$t3932 = ($l27 < 1);
if ($t3932) { break 1; }
$t3933 = !__ltu64($l7, $l27);
if ($t3933) { break 1; }
$t3934 = __loadI32($l5 + 17776);
__storeI328((($t3934 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
__storeI64($l5 + 17784, __add64($l7, 1));
break 9;
} while (false);
__storeI64($l5 + 18000, $l27);
__storeI64($l5 + 17992, $l7);
$t3935 = __loadI64($l5 + 17776);
__storeI64($l5 + 17984, $t3935);
F301::run(($l5 + 240) & 0xFFFFFFFF, $l70, 306681, 1, 3932425071);
$t3936 = __loadI64($l5 + 256);
__storeI64($l5 + 17792, $t3936);
$t3937 = __loadI64($l5 + 248);
__storeI64($l5 + 17784, $t3937);
$t3938 = __loadI64($l5 + 240);
__storeI64($l5 + 17776, $t3938);
break 8;
} while (false);
$t3939 = __loadI32($l5 + 17752);
$t3940 = __loadI64($l5 + 17768);
F69::run($t3939, $l17, $t3940);
do {
do {
$t3941 = __loadI64($l5 + 17792);
$l8 = $t3941;
$t3942 = __loadI64($l5 + 17784);
$t3943 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t3942) === 0);
if ($t3943) { break 1; }
$t3944 = (((int)(($l11 === 0))) === 0);
if ($t3944) { break 2; }
F1623::run(($l5 + 16576) & 0xFFFFFFFF, ($l5 + 17776) & 0xFFFFFFFF, $l4, 0.0);
do {
$t3945 = __loadI64($l5 + 17792);
$t3946 = ($t3945 < 1);
if ($t3946) { break 1; }
F61::run(($l5 + 17776) & 0xFFFFFFFF);
} while (false);
$t3947 = __loadI64($l43);
__storeI64($l31, $t3947);
$t3948 = __loadI64($l43 + 8);
__storeI64($l31 + 8, $t3948);
$t3949 = __loadI64($l43 + 16);
__storeI64($l31 + 16, $t3949);
$t3950 = __loadI64($l5 + 16592);
__storeI64($l5 + 16648, $t3950);
$t3951 = __loadI64($l5 + 16584);
__storeI64($l5 + 16640, $t3951);
$t3952 = __loadI64($l5 + 16576);
__storeI64($l5 + 16632, $t3952);
__copy($__bloodpdfEngineM, $l68, ($l5 + 16632) & 0xFFFFFFFF, 48);
$l11 = $l14;
continue 11;
} while (false);
$l11 = $l14;
$t3953 = ($l8 < 1);
if ($t3953) { continue 10; }
F61::run(($l5 + 17776) & 0xFFFFFFFF);
$l11 = $l14;
continue 10;
} while (false);
F1620::run(($l5 + 16576) & 0xFFFFFFFF, ($l5 + 17776) & 0xFFFFFFFF, $l4);
do {
$t3954 = __loadI64($l5 + 17792);
$t3955 = ($t3954 < 1);
if ($t3955) { break 1; }
F61::run(($l5 + 17776) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l69, ($l5 + 16576) & 0xFFFFFFFF, 56);
$l11 = $l14;
continue 9;
} while (false);
F38::run(1966212535, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F249::run($l64);
} while (false);
$l76 = 1;
__storeI328($l5 + 13056, 1);
__copy($__bloodpdfEngineM, $l63, ($l5 + 16680) & 0xFFFFFFFF, 79);
break 4;
} while (false);
F250::run(($l5 + 12896) & 0xFFFFFFFF);
} while (false);
$l34 = 1;
__storeI328($l5 + 12896, 1);
__copy($__bloodpdfEngineM, $l66, ($l5 + 16760) & 0xFFFFFFFF, 159);
break 2;
} while (false);
$l12 = (($l7 & 0xFFFFFFFF)) >> (8 & 31);
do {
$t3956 = __loadI64($l5 + 17744);
$t3957 = ($t3956 < 1);
if ($t3957) { break 1; }
F61::run(($l5 + 17728) & 0xFFFFFFFF);
} while (false);
__storeI328($l15, $l12 >> (16 & 31));
__storeI3216($l5 + 13328, $l12);
$l16 = 2;
} while (false);
$l8 = __add64($l8, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$t3958 = __loadI32($l5 + 17960);
$t3959 = __loadI64($l5 + 17976);
F69::run($t3958, $l25, $t3959);
F251::run($l44, $l45, $l46);
$l2 = 1;
break 36;
} while (false);
$t3960 = __loadI32($l5 + 17800);
$t3961 = __loadI64($l5 + 17816);
F69::run($t3960, $l18, $t3961);
$l3 = ((((int)((((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l13) !== 0))) | ((int)((($l76 & 255) !== 0)))) | ((int)((($l34 & 255) !== 0)))) | ((int)((($l36 & 255) !== 0)));
do {
do {
do {
$t3962 = ($l22 === 0);
if ($t3962) { break 1; }
$t3963 = ($l3 === 0);
if ($t3963) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 15832) & 0xFFFFFFFF, ($l5 + 12896) & 0xFFFFFFFF, 440);
__fill($__bloodpdfEngineM, ($l5 + 12896) & 0xFFFFFFFF, 0, 440);
$t3964 = __loadI32($l0 + 2424);
$l3 = $t3964;
do {
$t3965 = __loadI64($l0 + 2432);
$l8 = $t3965;
$t3966 = __loadI64($l0 + 2440);
$l9 = $t3966;
$t3967 = __ltu64($l8, $l9);
if ($t3967) { break 1; }
F68::run(($l5 + 200) & 0xFFFFFFFF, $l3, $l8, $l9, 440, 3932425071);
$t3968 = __loadI32($l5 + 200);
$l3 = $t3968;
$t3969 = __loadI64($l5 + 208);
$l9 = $t3969;
__storeI64($l0 + 2424, 0);
__storeI64($l0 + 2440, $l9);
__storeI32($l0 + 2424, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32((($l8 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF, ($l5 + 15832) & 0xFFFFFFFF, 440);
__storeI64($l0 + 2432, __add64($l8, 1));
$l22 = $l24;
continue 4;
} while (false);
$t3970 = $l72 | $l3;
if ($t3970) { break 2; }
F1790::run(($l5 + 12896) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l5 + 12896) & 0xFFFFFFFF, 0, 440);
$l22 = $l24;
continue 3;
} while (false);
F1790::run(($l5 + 12896) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l5 + 12896) & 0xFFFFFFFF, 0, 440);
$l22 = $l24;
continue 2;
} while (false);
$t3971 = __loadI64($l6);
$l8 = $t3971;
__storeI64($l6, 0);
$t3972 = __loadI64($l6 + 8);
$l9 = $t3972;
__storeI64($l6 + 8, 0);
$t3973 = __loadI64($l6 + 16);
$l7 = $t3973;
__storeI64($l6 + 16, 0);
__storeI64($l5 + 17648, $l7);
__storeI64($l5 + 17640, $l9);
__storeI64($l5 + 17632, $l8);
do {
$t3974 = __loadI64($l0 + 2416);
$t3975 = ($t3974 < 1);
if ($t3975) { break 1; }
F61::run($l54);
} while (false);
$t3976 = __loadI64($l5 + 17648);
__storeI64($l54 + 16, $t3976);
$t3977 = __loadI64($l5 + 17640);
__storeI64($l54 + 8, $t3977);
$t3978 = __loadI64($l5 + 17632);
__storeI64($l54, $t3978);
__copy($__bloodpdfEngineM, ($l5 + 16496) & 0xFFFFFFFF, $l64, 80);
__fill($__bloodpdfEngineM, $l64, 0, 80);
do {
$t3979 = __loadI328U($l49);
$t3980 = ($t3979 !== 1);
if ($t3980) { break 1; }
F249::run($l49);
} while (false);
__copy($__bloodpdfEngineM, $l49, ($l5 + 16496) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ($l5 + 16336) & 0xFFFFFFFF, ($l5 + 12896) & 0xFFFFFFFF, 160);
__fill($__bloodpdfEngineM, ($l5 + 12896) & 0xFFFFFFFF, 0, 160);
do {
$t3981 = __loadI328U($l52);
$t3982 = ($t3981 !== 1);
if ($t3982) { break 1; }
F250::run($l52);
} while (false);
__copy($__bloodpdfEngineM, $l52, ($l5 + 16336) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l5 + 16272) & 0xFFFFFFFF, $l42, 64);
__fill($__bloodpdfEngineM, $l42, 0, 64);
do {
$t3983 = __loadI328U($l53);
$t3984 = ($t3983 !== 1);
if ($t3984) { break 1; }
F987::run($l53);
} while (false);
__copy($__bloodpdfEngineM, $l53, ($l5 + 16272) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, $l48, $l68, 48);
__copy($__bloodpdfEngineM, $l47, $l69, 56);
__storeI328($l73, $l12 >> (16 & 31));
__storeI3216($l0 + 2848, $l12);
__storeI328($l0 + 2923, $l74);
__storeI328($l0 + 2922, $l75);
$l22 = $l24;
continue 1;
}
} while (false);
do {
do {
do {
do {
$t3985 = __loadI64($l5 + 12816);
$l8 = $t3985;
$t3986 = __loadI64($l5 + 12808);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t3986;
$l9 = __add64($l8, -1);
$t3987 = __ltu64($l8, $l9);
if ($t3987) { break 1; }
F78::run(($l5 + 176) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF, 10, $l9);
$t3988 = __loadI64($l5 + 192);
$l8 = $t3988;
__storeI64($l5 + 8840, $l8);
$t3989 = __loadI64($l5 + 184);
__storeI64($l5 + 8832, $t3989);
$t3990 = __loadI64($l5 + 176);
__storeI64($l5 + 8824, $t3990);
do {
$t3991 = __loadI64($l5 + 12816);
$t3992 = ($t3991 < 1);
if ($t3992) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
F687::run(($l5 + 12896) & 0xFFFFFFFF, ($l5 + 8824) & 0xFFFFFFFF, 44);
do {
$t3993 = ($l8 < 1);
if ($t3993) { break 1; }
F61::run(($l5 + 8824) & 0xFFFFFFFF);
} while (false);
$t3994 = __loadI64($l5 + 12912);
$l8 = $t3994;
$t3995 = __loadI32($l5 + 12896);
$l3 = $t3995;
$t3996 = __loadI64($l5 + 12904);
$l9 = $t3996;
$t3997 = ($l9 !== 2);
if ($t3997) { break 2; }
$t3998 = __loadI64($l3 + 16);
$l9 = $t3998;
$t3999 = __loadI64($l3 + 8);
$l2 = (int)(($l9 < -6917529027641081856));
$t4000 = ((($l2) ? ((__shru64($l9, 56)) & 31) : $t3999) !== 4);
if ($t4000) { break 3; }
$t4001 = __loadI32($l3);
$t4002 = __loadI32((($l2) ? $l3 : $t4001));
$t4003 = ($t4002 !== 1869903201);
if ($t4003) { break 3; }
$t4004 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l9 = $t4004;
__storeI64($l5 + 12232, $l9);
$t4005 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l5 + 12224, $t4005);
$t4006 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l5 + 12216, $t4006);
do {
do {
$t4007 = ($l9 > 0);
if ($t4007) { break 1; }
$t4008 = ($l9 !== -5764607523034234880);
if ($t4008) { break 2; }
} while (false);
F179::run(($l5 + 12216) & 0xFFFFFFFF);
} while (false);
F69::run($l3, 2, $l8);
__storeI64($l5 + 8808, 0);
__storeI64($l5 + 8816, 0);
$t4009 = __loadF64($l4 + 24);
$l19 = $t4009;
__storeF64($l5 + 12264, $l19);
$t4010 = __loadF64($l4 + 16);
__storeF64($l5 + 12256, $t4010);
$t4011 = __loadF64($l4 + 8);
__storeF64($l5 + 12248, $t4011);
$t4012 = __loadF64($l4);
__storeF64($l5 + 12240, $t4012);
$t4013 = __loadF64($l4 + 56);
__storeF64($l5 + 12288, $t4013);
$t4014 = __loadF64($l4 + 48);
__storeF64($l5 + 12280, $t4014);
$t4015 = __loadF64($l4 + 40);
__storeF64($l5 + 12272, $t4015);
F1804::run(($l5 + 160) & 0xFFFFFFFF, ($l5 + 12216) & 0xFFFFFFFF, ($l5 + 8808) & 0xFFFFFFFF, $l19);
do {
$t4016 = __loadI64($l5 + 160);
$t4017 = ($t4016 === 0);
if ($t4017) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 4272) & 0xFFFFFFFF, ($l5 + 12216) & 0xFFFFFFFF, 80);
$l2 = 1;
do {
$t4018 = __loadI328U($l0 + 336);
$t4019 = ($t4018 !== 1);
if ($t4019) { break 1; }
F1472::run(($l0 + 336) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 336, 1);
__copy($__bloodpdfEngineM, ($l0 + 337) & 0xFFFFFFFF, ($l5 + 4265) & 0xFFFFFFFF, 87);
__storeI328($l0 + 1360, 0);
__storeI64($l0 + 1352, 0);
__storeI64($l0 + 1344, 0);
break 38;
} while (false);
F61::run(($l5 + 12216) & 0xFFFFFFFF);
break 4;
} while (false);
F38::run(40609798, 1042);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l3, $l9, $l8);
break 2;
} while (false);
F69::run($l3, 2, $l8);
} while (false);
do {
$t4020 = __loadI64($l0 + 1168);
$t4021 = ($t4020 < 1);
if ($t4021) { break 1; }
F61::run(($l0 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1168, 0);
__storeI64($l0 + 1160, 11);
$l2 = 0;
__storeI32($l0 + 1156, 0);
__storeI32($l0 + 1152, 302276);
break 33;
} while (false);
$t4022 = __loadI64($l5 + 12816);
$t4023 = ($t4022 < 1);
if ($t4023) { break 2; }
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
F164::run(($l5 + 12184) & 0xFFFFFFFF, $l3, $l4, 0);
$t4024 = __loadI328U($l5 + 12184);
$t4025 = ($t4024 !== 1);
if ($t4025) { break 30; }
$t4026 = __loadI64($l5 + 12208);
__storeI64($l0 + 1360, $t4026);
$t4027 = __loadI64($l5 + 12200);
__storeI64($l0 + 1352, $t4027);
$t4028 = __loadI64($l5 + 12192);
__storeI64($l0 + 1344, $t4028);
$l3 = ($l0 + 336) & 0xFFFFFFFF;
do {
$t4029 = __loadI328U($l0 + 336);
$t4030 = ($t4029 !== 1);
if ($t4030) { break 1; }
F1472::run($l3);
} while (false);
__storeI328($l3, 0);
$l2 = 1;
break 30;
} while (false);
do {
$t4031 = __loadI64($l5 + 12816);
$l8 = $t4031;
$t4032 = __loadI64($l5 + 12808);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t4032;
$l9 = __add64($l8, -1);
$t4033 = __ltu64($l8, $l9);
if ($t4033) { break 1; }
F78::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF, 0, $l9);
$t4034 = __loadI64($l5 + 136);
$l8 = $t4034;
__storeI64($l5 + 8912, $l8);
$t4035 = __loadI64($l5 + 128);
__storeI64($l5 + 8904, $t4035);
$t4036 = __loadI64($l5 + 120);
__storeI64($l5 + 8896, $t4036);
do {
$t4037 = __loadI64($l5 + 12816);
$t4038 = ($t4037 < 1);
if ($t4038) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
F77::run(($l5 + 104) & 0xFFFFFFFF, ($l5 + 8896) & 0xFFFFFFFF);
$t4039 = __loadI64($l5 + 112);
$l7 = $t4039;
$t4040 = __loadI64($l5 + 104);
$l9 = $t4040;
do {
$t4041 = ($l8 < 1);
if ($t4041) { break 1; }
F61::run(($l5 + 8896) & 0xFFFFFFFF);
} while (false);
$t4042 = ($l9 !== 1);
if ($t4042) { break 20; }
$l19 = __fdiv((\unpack('e', \pack('q', $l7))[1]), (100.0));
__storeF64($l0 + 2616, (($l19 < (0.0))) ? (0.0) : ((($l19 > (1.0))) ? (1.0) : $l19));
$l2 = 1;
break 30;
} while (false);
F38::run(40609798, 938);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t4043 = ($l8 !== 1);
if ($t4043) { break 17; }
$l19 = \unpack('e', \pack('q', $l9))[1];
__storeF64($l0 + 2616, (($l19 < (0.0))) ? (0.0) : ((($l19 > (1.0))) ? (1.0) : $l19));
$l2 = 1;
break 27;
} while (false);
$t4044 = F1085::run(($l5 + 12800) & 0xFFFFFFFF);
$l8 = $t4044;
do {
$t4045 = __loadI64($l5 + 12816);
$t4046 = ($t4045 < 1);
if ($t4046) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t4047 = (($l8 & 255) !== 1);
if ($t4047) { break 16; }
__storeI6432($l0 + 2800, __shru64($l8, 32));
$l2 = 1;
break 26;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t4048 = (__s32($l3) < __s32(0));
if ($t4048) { break 24; }
do {
$t4049 = ($l3 < 3);
if ($t4049) { break 1; }
$t4050 = __loadI328U($l1 + 2857);
$l3 = $t4050;
} while (false);
__storeI328($l0 + 2857, $l3);
$l2 = 1;
break 24;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t4051 = (__s32($l3) < __s32(0));
if ($t4051) { break 22; }
$l3 = (($l3 < 4)) ? (33816832 >> ((($l3 << (3 & 31)) & 0xFFFFFFFF) & 31)) : 3;
__storeI328($l0 + 2856, $l3);
do {
$t4052 = $l3 & 7;
if ($t4052) { break 1; }
$t4053 = __loadI328U($l0 + 2855);
$l3 = $t4053;
} while (false);
__storeI328($l0 + 2854, $l3);
$l2 = 1;
break 22;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t4054 = (__s32($l3) < __s32(0));
if ($t4054) { break 20; }
$l3 = (($l3 < 4)) ? (33816832 >> ((($l3 << (3 & 31)) & 0xFFFFFFFF) & 31)) : 3;
__storeI328($l0 + 2855, $l3);
do {
$t4055 = $l3 & 7;
if ($t4055) { break 1; }
$t4056 = __loadI328U($l0 + 2856);
$l3 = $t4056;
} while (false);
__storeI328($l0 + 2854, $l3);
$l2 = 1;
break 20;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t4057 = __loadI64($l5 + 12464);
$l8 = $t4057;
$t4058 = __ltu64(-3, (__add64($l8, -3)));
if ($t4058) { break 1; }
$t4059 = __loadI32($l5 + 12456);
$t4060 = __loadI64($l5 + 12472);
F69::run($t4059, $l8, $t4060);
break 9;
} while (false);
__storeI64($l5 + 9056, 0);
__storeI64($l5 + 9048, 33);
$l2 = 0;
__storeI32($l5 + 9044, 0);
__storeI32($l5 + 9040, 286088);
do {
$t4061 = __loadI32($l5 + 12456);
$l10 = $t4061;
$t4062 = F58::run(($l5 + 9040) & 0xFFFFFFFF, $l10);
$l3 = $t4062;
$t4063 = (__s32($l3) > __s32(4294967295));
if ($t4063) { break 1; }
$t4064 = __loadI64($l5 + 12472);
F69::run($l10, $l8, $t4064);
break 19;
} while (false);
$l3 = (($l3 < 4)) ? (33816832 >> ((($l3 << (3 & 31)) & 0xFFFFFFFF) & 31)) : 3;
do {
do {
$t4065 = ($l8 !== 2);
if ($t4065) { break 1; }
__storeI64($l5 + 9032, 0);
__storeI64($l5 + 9024, 33);
$l2 = 0;
__storeI32($l5 + 9020, 0);
__storeI32($l5 + 9016, 286088);
$t4066 = F58::run(($l5 + 9016) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF);
$l1 = $t4066;
$t4067 = __loadI64($l5 + 12472);
F69::run($l10, 2, $t4067);
$t4068 = (__s32($l1) < __s32(0));
if ($t4068) { break 20; }
$l2 = 3;
$t4069 = ($l1 > 3);
if ($t4069) { break 2; }
$l2 = 33816832 >> ((($l1 << (3 & 31)) & 0xFFFFFFFF) & 31);
break 2;
} while (false);
$t4070 = __loadI64($l5 + 12472);
F69::run($l10, $l8, $t4070);
$l2 = $l3;
} while (false);
__storeI328($l0 + 2856, $l2);
__storeI328($l0 + 2855, $l3);
__storeI328($l0 + 2854, ($l3 & 255) ? $l3 : $l2);
$l2 = 1;
break 18;
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t4071 = $l3;
if ($t4071 === 0) { break 1; } elseif ($t4071 === 1) { break 2; } else { break 18; }
} while (false);
$l2 = 1;
__storeI328($l0 + 2853, 1);
break 17;
} while (false);
__storeI328($l0 + 2853, 0);
$l2 = 1;
break 16;
} while (false);
__storeI64($l5 + 9200, 0);
__storeI64($l5 + 9192, 8);
__storeI32($l5 + 9188, 0);
__storeI32($l5 + 9184, 302620);
do {
do {
$t4072 = F165::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9184) & 0xFFFFFFFF);
$t4073 = (($t4072 & 1) === 0);
if ($t4073) { break 1; }
__storeI64($l5 + 9176, 0);
__storeI64($l5 + 9168, 1);
__storeI32($l5 + 9164, 0);
__storeI32($l5 + 9160, 302356);
$t4074 = F76::run(($l5 + 12800) & 0xFFFFFFFF, ($l5 + 9160) & 0xFFFFFFFF);
$t4075 = (($t4074 & 1) === 0);
if ($t4075) { break 1; }
do {
$t4076 = __loadI64($l5 + 12816);
$t4077 = ($t4076 < 1);
if ($t4077) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 80) & 0xFFFFFFFF, $l3);
$t4078 = __loadI64($l5 + 96);
$l7 = $t4078;
__storeI64($l5 + 9152, $l7);
$t4079 = __loadI64($l5 + 88);
__storeI64($l5 + 9144, $t4079);
$t4080 = __loadI64($l5 + 80);
__storeI64($l5 + 9136, $t4080);
F59::run(($l5 + 56) & 0xFFFFFFFF, $l3);
$t4081 = __loadI64($l5 + 72);
$l8 = $t4081;
__storeI64($l5 + 4368, $l8);
$t4082 = __loadI64($l5 + 64);
$l9 = $t4082;
__storeI64($l5 + 4360, $l9);
$t4083 = __loadI64($l5 + 56);
__storeI64($l5 + 4352, $t4083);
$l9 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9;
do {
$t4084 = ($l8 < 1);
if ($t4084) { break 1; }
F61::run(($l5 + 4352) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l9, -1);
$t4085 = __ltu64($l9, $l8);
if ($t4085) { break 2; }
F78::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 9136) & 0xFFFFFFFF, 8, $l8);
$t4086 = __loadI64($l5 + 48);
$l13 = $t4086;
__storeI64($l5 + 9128, $l13);
$t4087 = __loadI64($l5 + 40);
__storeI64($l5 + 9120, $t4087);
$t4088 = __loadI64($l5 + 32);
__storeI64($l5 + 9112, $t4088);
do {
$t4089 = ($l7 < 1);
if ($t4089) { break 1; }
F61::run(($l5 + 9136) & 0xFFFFFFFF);
} while (false);
F59::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 9112) & 0xFFFFFFFF);
$t4090 = __loadI64($l5 + 24);
$l9 = $t4090;
$t4091 = __loadI64($l5 + 16);
$l8 = $t4091;
$t4092 = __loadI32($l5 + 12);
$l2 = $t4092;
$t4093 = __loadI32($l5 + 8);
$l3 = $t4093;
do {
$t4094 = ($l13 < 1);
if ($t4094) { break 1; }
F61::run(($l5 + 9112) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 12484, $l2);
__storeI32($l5 + 12480, $l3);
__storeI64($l5 + 12496, $l9);
__storeI64($l5 + 12488, $l8);
do {
do {
$l2 = (int)(($l9 < -6917529027641081856));
$l8 = ($l2) ? ((__shru64($l9, 56)) & 31) : $l8;
$t4095 = ($l8 === 0);
if ($t4095) { break 1; }
$l3 = ($l2) ? (($l5 + 12480) & 0xFFFFFFFF) : $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4096 = ($l8 === 0);
if ($t4096) { break 3; }
$t4097 = __loadI328U($l3);
$l2 = $t4097;
$t4098 = ((int)(($l2 < 33))) & (((__shru64(4294981120, $l2)) & 0xFFFFFFFF));
if ($t4098) { break 2; }
$l8 = __add64($l8, -1);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t4099 = (($l2 & 254) !== 40);
if ($t4099) { continue 1; }
break;
}
} while (false);
$l2 = 0;
$t4100 = ($l9 < 1);
if ($t4100) { break 18; }
F61::run(($l5 + 12480) & 0xFFFFFFFF);
break 18;
} while (false);
__storeI328($l0 + 2852, 0);
$l3 = ($l0 + 2472) & 0xFFFFFFFF;
do {
$t4101 = __loadI64($l0 + 2488);
$t4102 = ($t4101 < 1);
if ($t4102) { break 1; }
F61::run($l3);
} while (false);
$t4103 = __loadI64($l5 + 12496);
__storeI64($l3 + 16, $t4103);
$t4104 = __loadI64($l5 + 12488);
__storeI64($l3 + 8, $t4104);
$t4105 = __loadI64($l5 + 12480);
__storeI64($l3, $t4105);
$l2 = 1;
break 17;
} while (false);
__storeI64($l5 + 9104, 0);
__storeI64($l5 + 9096, 39);
__storeI32($l5 + 9092, 0);
__storeI32($l5 + 9088, 279273);
$t4106 = F58::run(($l5 + 9088) & 0xFFFFFFFF, ($l5 + 12800) & 0xFFFFFFFF);
$l3 = $t4106;
do {
$t4107 = __loadI64($l5 + 12816);
$t4108 = ($t4107 < 1);
if ($t4108) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t4109 = (__s32($l3) < __s32(0));
if ($t4109) { break 16; }
do {
$t4110 = __loadI64($l0 + 2488);
$t4111 = ($t4110 < 1);
if ($t4111) { break 1; }
F61::run(($l0 + 2472) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2476, 0);
__storeI32($l0 + 2472, 309776);
__storeI64($l0 + 2484, 0);
__storeI32($l0 + 2492, 0);
__storeI328($l0 + 2852, (($l3 < 4)) ? $l3 : 4);
$l2 = 1;
break 16;
} while (false);
F38::run(40609798, 633);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
$t4112 = (__s32($l3) < __s32(0));
if ($t4112) { break 13; }
__storeI328($l0 + 2926, (int)(((($l3 + 4294967275) & 0xFFFFFFFF) < 2)));
$l2 = 3;
do {
$t4113 = ($l3 > 21);
if ($t4113) { break 1; }
$t4114 = __loadI328U($l3 + 387319);
$l2 = $t4114;
} while (false);
__storeI328($l0 + 2851, $l2);
$l2 = 1;
break 13;
} while (false);
$l3 = 0;
do {
$t4115 = __loadI64($l5 + 12808);
$l2 = (int)(($l8 < -6917529027641081856));
$t4116 = ((($l2) ? ((__shru64($l8, 56)) & 31) : $t4115) !== 4);
if ($t4116) { break 1; }
$t4117 = __loadI32($l5 + 12800);
$t4118 = __loadI32((($l2) ? (($l5 + 12800) & 0xFFFFFFFF) : $t4117));
$l3 = (int)(($t4118 === 1701736302));
} while (false);
do {
$t4119 = ($l8 < 1);
if ($t4119) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t4120 = ($l3 === 0);
if ($t4120) { break 1; }
do {
$t4121 = __loadI64($l0 + 1192);
$t4122 = ($t4121 < 1);
if ($t4122) { break 1; }
F61::run(($l0 + 1176) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1180, 0);
__storeI32($l0 + 1176, 309776);
__storeI64($l0 + 1188, 0);
__storeI32($l0 + 1196, 0);
$l2 = 1;
break 13;
} while (false);
do {
$t4123 = __loadI64($l0 + 1168);
$t4124 = ($t4123 < 1);
if ($t4124) { break 1; }
F61::run(($l0 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1168, 0);
__storeI64($l0 + 1160, 11);
$l2 = 0;
__storeI32($l0 + 1156, 0);
__storeI32($l0 + 1152, 270667);
break 12;
} while (false);
do {
$t4125 = ($l7 < 1);
if ($t4125) { break 1; }
F61::run(($l5 + 12824) & 0xFFFFFFFF);
} while (false);
$t4126 = __loadI64($l5 + 12816);
$l8 = $t4126;
__storeI64($l5 + 12792, $l8);
$t4127 = __loadI64($l5 + 12808);
$l9 = $t4127;
__storeI64($l5 + 12784, $l9);
$t4128 = __loadI64($l5 + 12800);
$l7 = $t4128;
__storeI64($l5 + 12776, $l7);
$l2 = 0;
do {
$l3 = (int)(($l8 < -6917529027641081856));
$l9 = __add64((($l3) ? ((__shru64($l8, 56)) & 31) : $l9), -5);
$t4129 = __ltu64(2, $l9);
if ($t4129) { break 1; }
$l10 = ($l7 & 0xFFFFFFFF);
$l3 = ($l3) ? (($l5 + 12776) & 0xFFFFFFFF) : $l10;
do {
do {
$t4130 = ($l9 & 0xFFFFFFFF);
if ($t4130 === 0) { break 1; } elseif ($t4130 === 1) { break 3; } elseif ($t4130 === 2) { break 2; } else { break 1; }
} while (false);
do {
do {
$t4131 = __loadI6432U(((((($l8 < -6917529027641081856)) ? (($l5 + 12776) & 0xFFFFFFFF) : $l10) + 1) & 0xFFFFFFFF));
$t4132 = __loadI6432U($l3);
$l9 = ($t4131 << (32 & 63)) | $t4132;
$t4133 = ($l9 === 7305798934770314355);
if ($t4133) { break 1; }
$t4134 = ($l9 === 7308901756768840803);
if ($t4134) { break 2; }
$t4135 = ($l9 !== 8387236799033077365);
if ($t4135) { break 4; }
$t4136 = ($l8 >= 1);
if ($t4136) { break 8; }
break 9;
} while (false);
$t4137 = ($l8 < 1);
if ($t4137) { break 8; }
break 7;
} while (false);
do {
$t4138 = ($l8 < 1);
if ($t4138) { break 1; }
F61::run(($l5 + 12776) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
__storeI328($l0 + 2899, 1);
break 13;
} while (false);
$t4139 = __loadI6432U(((((($l8 < -6917529027641081856)) ? (($l5 + 12776) & 0xFFFFFFFF) : $l10) + 3) & 0xFFFFFFFF));
$t4140 = __loadI6432U($l3);
$t4141 = ((($t4139 << (32 & 63)) | $t4140) === 7809639177727340137);
if ($t4141) { break 4; }
$t4142 = F20::run($l3, 264307, 7);
$l2 = (int)(($t4142 === 0));
} while (false);
do {
$t4143 = ($l8 < 1);
if ($t4143) { break 1; }
F61::run(($l5 + 12776) & 0xFFFFFFFF);
} while (false);
$t4144 = $l2;
if ($t4144) { break 2; }
} while (false);
$l2 = 0;
break 10;
} while (false);
$t4145 = __loadI328U($l1 + 2899);
__storeI328($l0 + 2899, $t4145);
$l2 = 1;
break 9;
} while (false);
$t4146 = ($l8 < 1);
if ($t4146) { break 2; }
} while (false);
F61::run(($l5 + 12776) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2899, 0);
$l2 = 1;
break 6;
} while (false);
do {
$t4147 = ($l8 < 1);
if ($t4147) { break 1; }
F61::run(($l5 + 12800) & 0xFFFFFFFF);
} while (false);
do {
$t4148 = ($l3 === 0);
if ($t4148) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 4480) & 0xFFFFFFFF, $l1, 2936);
F167::run(($l5 + 4480) & 0xFFFFFFFF);
F918::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l5 + 4480) & 0xFFFFFFFF, 2936);
break 2;
} while (false);
F1063::run(($l5 + 12896) & 0xFFFFFFFF, $l1);
F918::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l5 + 12896) & 0xFFFFFFFF, 2936);
} while (false);
__storeI328($l0 + 2919, $l2);
__storeI328($l0 + 2918, $l10);
__storeI328($l0 + 2917, $l12);
$l2 = 1;
break 4;
} while (false);
$t4149 = ($l13 === 0);
if ($t4149) { break 2; }
F70::run($l10);
} while (false);
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l5 + 18032) & 0xFFFFFFFF;
return $l2;
}
}
