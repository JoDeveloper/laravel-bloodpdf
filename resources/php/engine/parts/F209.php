<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F209 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l2 = ($__bloodpdfEngineG0 - 1360) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI32($l1 + 248);
$t1 = ($t0 <= 64);
if ($t1) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
F205::run($l1);
do {
$t2 = __loadI64($l1 + 168);
$l3 = $t2;
$t3 = __loadI64($l1 + 128);
$l4 = $t3;
$t4 = __loadI64($l1 + 120);
$l5 = (int)(($l4 < -6917529027641081856));
$t5 = __ltu64($l3, (($l5) ? ((__shru64($l4, 56)) & 31) : $t4));
if ($t5) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l7 = ($l1 + 112) & 0xFFFFFFFF;
$t6 = __loadI32($l7);
$t7 = __loadI328U((((($l5) ? $l7 : $t6) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t7;
$t8 = ($l5 !== 40);
if ($t8) { break 1; }
__storeI64($l1 + 168, __add64($l3, 1));
$t9 = __loadI32($l1 + 248);
$l5 = ($t9 + 1) & 0xFFFFFFFF;
$t10 = ($l5 === 0);
if ($t10) { break 2; }
__storeI32($l1 + 248, $l5);
F207::run(($l2 + 1224) & 0xFFFFFFFF, $l1);
$t11 = __loadI32($l1 + 248);
$l5 = $t11;
$l8 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t12 = ($l8 > $l5);
if ($t12) { break 3; }
__storeI32($l1 + 248, $l8);
do {
$t13 = __loadI328U($l2 + 1224);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
F205::run($l1);
do {
$t15 = __loadI64($l1 + 168);
$l4 = $t15;
$t16 = __loadI64($l1 + 128);
$l3 = $t16;
$t17 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t18 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t17));
if ($t18) { break 1; }
$t19 = __loadI32($l7);
$t20 = __loadI328U((((($l5) ? $l7 : $t19) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t21 = ($t20 !== 41);
if ($t21) { break 1; }
__storeI64($l1 + 168, __add64($l4, 1));
} while (false);
__storeI328($l0, 1);
$t22 = __loadI64($l2 + 1232);
__storeI64($l6, $t22);
$t23 = __loadI64($l2 + 1240);
__storeI64($l6 + 8, $t23);
$t24 = __loadI64($l2 + 1248);
__storeI64($l6 + 16, $t24);
break 64;
} while (false);
__storeI328($l0, 0);
break 63;
} while (false);
F78::run(($l2 + 288) & 0xFFFFFFFF, $l7, $l3, __add64($l3, 7));
$t25 = __loadI64($l2 + 304);
$l3 = $t25;
__storeI64($l2 + 920, $l3);
$t26 = __loadI64($l2 + 296);
__storeI64($l2 + 912, $t26);
$t27 = __loadI64($l2 + 288);
__storeI64($l2 + 904, $t27);
F60::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 904) & 0xFFFFFFFF);
$t28 = __loadI64($l2 + 280);
$l4 = $t28;
__storeI64($l2 + 1216, $l4);
$t29 = __loadI64($l2 + 272);
__storeI64($l2 + 1208, $t29);
$t30 = __loadI64($l2 + 264);
__storeI64($l2 + 1200, $t30);
do {
$t31 = ($l3 < 1);
if ($t31) { break 1; }
F61::run(($l2 + 904) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 896, 0);
__storeI64($l2 + 888, 7);
__storeI32($l2 + 884, 0);
__storeI32($l2 + 880, 302541);
do {
$t32 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 880) & 0xFFFFFFFF);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 1; }
do {
$t34 = ($l4 < 1);
if ($t34) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t35 = __loadI64($l1 + 168);
$l3 = $t35;
$l9 = __add64($l3, 7);
$t36 = __ltu64($l9, $l3);
if ($t36) { break 4; }
$t37 = __loadI64($l1 + 128);
$l4 = $t37;
$t38 = __loadI64($l1 + 120);
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t38;
$t39 = __loadI32($l1 + 112);
$l5 = ((((($l3 & 0xFFFFFFFF)) + (($l5) ? $l7 : $t39)) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l3 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l1 + 168, $l3);
$t40 = !__ltu64($l3, $l4);
if ($t40) { break 2; }
do {
$t41 = __loadI328U($l5);
$t42 = ($t41 + 4294967255) & 0xFFFFFFFF;
if ($t42 === 0) { break 3; } elseif ($t42 === 1) { break 1; } elseif ($t42 === 2) { break 1; } elseif ($t42 === 3) { break 3; } else { break 1; }
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
F78::run(($l2 + 48) & 0xFFFFFFFF, $l7, $l9, $l3);
$t43 = __loadI64($l2 + 64);
$l3 = $t43;
__storeI64($l2 + 1272, $l3);
$t44 = __loadI64($l2 + 56);
__storeI64($l2 + 1264, $t44);
$t45 = __loadI64($l2 + 48);
__storeI64($l2 + 1256, $t45);
F64::run(($l2 + 1336) & 0xFFFFFFFF, ($l2 + 1256) & 0xFFFFFFFF);
do {
$t46 = ($l3 < 1);
if ($t46) { break 1; }
F61::run(($l2 + 1256) & 0xFFFFFFFF);
} while (false);
$t47 = __loadI64($l2 + 1352);
$l10 = $t47;
$t48 = __loadI32($l2 + 1336);
$l11 = $t48;
do {
$t49 = __loadI64($l2 + 1344);
$l3 = $t49;
$t50 = ($l3 === 2);
if ($t50) { break 1; }
F69::run($l11, $l3, $l10);
__storeI328($l0, 0);
break 64;
} while (false);
do {
$t51 = __loadI328U($l1);
$t52 = $t51;
if ($t52) { break 1; }
$l6 = 0;
break 63;
} while (false);
$l5 = ($l11 + 24) & 0xFFFFFFFF;
$l12 = 0;
do {
do {
$t53 = __loadI64($l1 + 56);
$l3 = $t53;
$t54 = __loadI64($l1 + 48);
$l4 = __add64(((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t54), -4);
$t55 = __ltu64(2, $l4);
if ($t55) { break 1; }
$l6 = ($l1 + 40) & 0xFFFFFFFF;
do {
do {
do {
$t56 = ($l4 & 0xFFFFFFFF);
if ($t56 === 0) { break 1; } elseif ($t56 === 1) { break 2; } elseif ($t56 === 2) { break 3; } else { break 1; }
} while (false);
$t57 = __loadI32($l6);
$t58 = __loadI32(((($l3 < -6917529027641081856)) ? $l6 : $t57));
$t59 = ($t58 !== 1952867692);
if ($t59) { break 3; }
$l13 = 1;
break 4;
} while (false);
$t60 = __loadI32($l6);
$t61 = F20::run((($l3 < -6917529027641081856)) ? $l6 : $t60, 264594, 5);
$t62 = $t61;
if ($t62) { break 2; }
$l13 = 1;
$l12 = 1;
break 3;
} while (false);
$t63 = __loadI32($l6);
$t64 = F20::run((($l3 < -6917529027641081856)) ? $l6 : $t63, 267791, 6);
$l12 = (int)(($t64 === 0));
} while (false);
$l13 = 0;
} while (false);
$t65 = __loadI32($l5);
$t66 = __loadI64((($l11 + 40) & 0xFFFFFFFF));
$l3 = $t66;
$l8 = (int)(($l3 < -6917529027641081856));
$l6 = ($l8) ? $l5 : $t65;
do {
$t67 = __loadI64((($l11 + 32) & 0xFFFFFFFF));
$l3 = ($l8) ? ((__shru64($l3, 56)) & 31) : $t67;
$l4 = __add64($l3, -5);
$t68 = __ltu64(1, $l4);
if ($t68) { break 1; }
do {
do {
$t69 = ($l4 & 0xFFFFFFFF);
if ($t69 === 0) { break 2; } elseif ($t69 === 1) { break 1; } else { break 2; }
} while (false);
$t70 = F20::run($l6, 266334, 6);
$t71 = $t70;
if ($t71) { break 2; }
$l14 = 0.5;
break 63;
} while (false);
$t72 = F20::run($l6, 263733, 5);
$t73 = ($t72 === 0);
if ($t73) { break 61; }
} while (false);
do {
$t74 = ($l3 !== (($l13) ? 4 : 3));
if ($t74) { break 1; }
$t75 = F20::run($l6, ($l13) ? 264762 : 266919, ($l3 & 0xFFFFFFFF));
$t76 = ($t75 === 0);
if ($t76) { break 61; }
} while (false);
$t77 = ($l3 === 3);
if ($t77) { break 57; }
break 58;
} while (false);
__storeI64($l2 + 872, 0);
__storeI64($l2 + 864, 4);
__storeI32($l2 + 860, 0);
__storeI32($l2 + 856, 302513);
do {
$t78 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 856) & 0xFFFFFFFF);
$t79 = (($t78 & 1) === 0);
if ($t79) { break 1; }
do {
$t80 = ($l4 < 1);
if ($t80) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t81 = __loadI64($l1 + 168);
$l3 = $t81;
$l4 = __add64($l3, 4);
$t82 = __ltu64($l4, $l3);
if ($t82) { break 5; }
__storeI64($l1 + 168, $l4);
$t83 = __loadI32($l1 + 248);
$l5 = ($t83 + 1) & 0xFFFFFFFF;
$t84 = ($l5 === 0);
if ($t84) { break 6; }
__storeI32($l1 + 248, $l5);
F207::run(($l2 + 1168) & 0xFFFFFFFF, $l1);
$t85 = __loadI32($l1 + 248);
$l5 = $t85;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t86 = ($l6 > $l5);
if ($t86) { break 7; }
__storeI32($l1 + 248, $l6);
do {
$t87 = __loadI328U($l2 + 1168);
$t88 = ($t87 !== 1);
if ($t88) { break 1; }
$t89 = __loadI328U($l2 + 1192);
$l6 = $t89;
$t90 = __loadF64($l2 + 1184);
$l14 = $t90;
$t91 = __loadF64($l2 + 1176);
$l15 = $t91;
F205::run($l1);
do {
do {
$t92 = __loadI64($l1 + 168);
$l4 = $t92;
$t93 = __loadI64($l1 + 128);
$l3 = $t93;
$t94 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t95 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t94));
if ($t95) { break 1; }
$t96 = __loadI32($l7);
$t97 = __loadI328U((((($l5) ? $l7 : $t96) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t98 = ($t97 === 41);
if ($t98) { break 2; }
} while (false);
__storeI328($l0, 0);
break 65;
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
do {
$t99 = ($l14 == (0.0));
if ($t99) { break 1; }
__storeI328($l0, 0);
break 65;
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeI328($l0 + 24, $l6 & 1);
__storeF64($l0 + 8, \abs($l15));
break 64;
} while (false);
__storeI328($l0, 0);
break 63;
} while (false);
__storeI64($l2 + 848, 0);
__storeI64($l2 + 840, 4);
__storeI32($l2 + 836, 0);
__storeI32($l2 + 832, 269859);
do {
$t100 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 832) & 0xFFFFFFFF);
$t101 = (($t100 & 1) === 0);
if ($t101) { break 1; }
do {
$t102 = ($l4 < 1);
if ($t102) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
do {
$t103 = __loadI328U($l1 + 252);
$t104 = $t103;
if ($t104) { break 1; }
$t105 = __loadI328U($l1 + 152);
$t106 = $t105;
if ($t106) { break 1; }
__storeI328($l0, 0);
break 64;
} while (false);
$t107 = __loadI64($l1 + 168);
$l3 = $t107;
$l4 = __add64($l3, 4);
$t108 = __ltu64($l4, $l3);
if ($t108) { break 8; }
__storeI64($l1 + 168, $l4);
do {
do {
$t109 = __loadI328U($l1 + 152);
$t110 = $t109;
if ($t110) { break 1; }
$l14 = 0.0;
break 2;
} while (false);
$t111 = __loadF64($l1 + 160);
$l14 = $t111;
} while (false);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l14);
__storeI328($l0, 1);
break 63;
} while (false);
__storeI64($l2 + 824, 0);
__storeI64($l2 + 816, 6);
__storeI32($l2 + 812, 0);
__storeI32($l2 + 808, 302684);
do {
$t112 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 808) & 0xFFFFFFFF);
$t113 = (($t112 & 1) === 0);
if ($t113) { break 1; }
do {
$t114 = ($l4 < 1);
if ($t114) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t115 = __loadI64($l1 + 168);
$l3 = $t115;
$l4 = __add64($l3, 6);
$t116 = __ltu64($l4, $l3);
if ($t116) { break 9; }
$l11 = ($l2 + 1137) & 0xFFFFFFFF;
__storeI64($l1 + 168, $l4);
F205::run($l1);
$t117 = __loadI64($l1 + 128);
$l3 = $t117;
$t118 = __loadI64($l1 + 120);
$l8 = (int)(($l3 < -6917529027641081856));
$l4 = ($l8) ? ((__shru64($l3, 56)) & 31) : $t118;
$t119 = __loadI64($l1 + 168);
$l9 = $t119;
$l5 = ($l9 & 0xFFFFFFFF);
$l3 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t120 = !__ltu64($l3, $l4);
if ($t120) { break 2; }
do {
$t121 = __loadI32($l7);
$t122 = __loadI328U((((($l8) ? $l7 : $t121) + $l5) & 0xFFFFFFFF));
$l6 = $t122;
$t123 = ((((($l6 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t123) { break 1; }
$t124 = ($l6 !== 45);
if ($t124) { break 3; }
} while (false);
$l3 = __add64($l3, 1);
$t125 = ($l3 === 0);
if ($t125) { break 12; }
__storeI64($l1 + 168, $l3);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F78::run(($l2 + 120) & 0xFFFFFFFF, $l7, $l9, $l3);
$t126 = __loadI64($l2 + 136);
$l3 = $t126;
__storeI64($l2 + 800, $l3);
$t127 = __loadI64($l2 + 128);
__storeI64($l2 + 792, $t127);
$t128 = __loadI64($l2 + 120);
__storeI64($l2 + 784, $t128);
F60::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 784) & 0xFFFFFFFF);
$t129 = __loadI64($l2 + 112);
$l4 = $t129;
__storeI64($l2 + 1160, $l4);
$t130 = __loadI64($l2 + 104);
__storeI64($l2 + 1152, $t130);
$t131 = __loadI64($l2 + 96);
__storeI64($l2 + 1144, $t131);
do {
$t132 = ($l3 < 1);
if ($t132) { break 1; }
F61::run(($l2 + 784) & 0xFFFFFFFF);
} while (false);
F205::run($l1);
__storeI64($l2 + 776, 0);
__storeI64($l2 + 768, 25);
$l6 = 0;
__storeI32($l2 + 764, 0);
__storeI32($l2 + 760, 286169);
$t133 = F58::run(($l2 + 760) & 0xFFFFFFFF, ($l2 + 1144) & 0xFFFFFFFF);
$l5 = $t133;
do {
$t134 = ($l4 < 1);
if ($t134) { break 1; }
F61::run(($l2 + 1144) & 0xFFFFFFFF);
} while (false);
do {
$t135 = (__s32($l5) < __s32(0));
if ($t135) { break 1; }
$t136 = __loadI64($l1 + 168);
$l3 = $t136;
$t137 = __loadI64($l1 + 128);
$l4 = $t137;
$t138 = __loadI64($l1 + 120);
$l8 = (int)(($l4 < -6917529027641081856));
$t139 = !__ltu64($l3, (($l8) ? ((__shru64($l4, 56)) & 31) : $t138));
if ($t139) { break 1; }
$t140 = __loadI32($l7);
$t141 = __loadI328U((((($l8) ? $l7 : $t140) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = (int)(($t141 === 44));
$l9 = ($l6) ? (__add64($l3, 1)) : $l9;
$l6 = ($l6) ? $l5 : 0;
} while (false);
__storeI64($l1 + 168, $l9);
$t142 = __loadI32($l1 + 248);
$l5 = ($t142 + 1) & 0xFFFFFFFF;
$t143 = ($l5 === 0);
if ($t143) { break 11; }
__storeI32($l1 + 248, $l5);
F207::run(($l2 + 1112) & 0xFFFFFFFF, $l1);
do {
$t144 = __loadI328U($l2 + 1112);
$t145 = ($t144 !== 1);
if ($t145) { break 1; }
$t146 = __loadI328U($l2 + 1136);
$l16 = $t146;
$t147 = __loadF64($l2 + 1128);
$l17 = $t147;
$t148 = __loadF64($l2 + 1120);
$l18 = $t148;
F205::run($l1);
$l13 = 1;
$l14 = 0.0;
$l15 = 1.0;
$l19 = 0;
do {
do {
do {
$t149 = __loadI64($l1 + 168);
$l3 = $t149;
$t150 = __loadI64($l1 + 128);
$l4 = $t150;
$t151 = __loadI64($l1 + 120);
$l5 = (int)(($l4 < -6917529027641081856));
$t152 = !__ltu64($l3, (($l5) ? ((__shru64($l4, 56)) & 31) : $t151));
if ($t152) { break 1; }
$t153 = __loadI32($l7);
$t154 = __loadI328U((((($l5) ? $l7 : $t153) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t155 = ($t154 !== 44);
if ($t155) { break 1; }
$l3 = __add64($l3, 1);
__storeI64($l1 + 168, $l3);
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
$l19 = 1;
$t156 = __loadI328U($l2 + 1280);
$t157 = ($t156 !== 1);
if ($t157) { break 2; }
$t158 = __loadI328U($l2 + 1304);
$l13 = $t158;
$t159 = __loadF64($l2 + 1296);
$l14 = $t159;
$t160 = __loadF64($l2 + 1288);
$l15 = $t160;
} while (false);
$t161 = __loadI32($l1 + 248);
$l5 = $t161;
$l8 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t162 = ($l8 > $l5);
if ($t162) { break 16; }
__storeI32($l1 + 248, $l8);
F205::run($l1);
do {
$t163 = __loadI64($l1 + 168);
$l9 = $t163;
$t164 = __loadI64($l1 + 128);
$l4 = $t164;
$t165 = __loadI64($l1 + 120);
$l5 = (int)(($l4 < -6917529027641081856));
$t166 = !__ltu64($l9, (($l5) ? ((__shru64($l4, 56)) & 31) : $t165));
if ($t166) { break 1; }
$t167 = __loadI32($l7);
$t168 = __loadI328U((((($l5) ? $l7 : $t167) + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t169 = ($t168 === 41);
if ($t169) { break 3; }
} while (false);
__storeI328($l0, 0);
break 66;
} while (false);
$t170 = __loadI32($l1 + 248);
$l5 = $t170;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t171 = ($l7 <= $l5);
if ($t171) { break 14; }
F38::run(1971883119, 398);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l1 + 168, __add64($l9, 1));
do {
$t172 = ($l19 | $l16) & 1;
if ($t172) { break 1; }
__storeI328($l0, 0);
break 65;
} while (false);
do {
$t173 = (($l13 & 1) === ($l16 & 1));
if ($t173) { break 1; }
__storeI328($l0, 0);
break 65;
} while (false);
do {
$t174 = __loadI328U($l1 + 252);
$t175 = ($t174 !== 1);
if ($t175) { break 1; }
F78::run(($l2 + 72) & 0xFFFFFFFF, $l7, $l3, $l9);
__storeI64($l2 + 752, 0);
__storeI64($l2 + 744, 4);
__storeI32($l2 + 740, 0);
__storeI32($l2 + 736, 269859);
$t176 = __loadI64($l2 + 88);
$l3 = $t176;
__storeI64($l2 + 1104, $l3);
$t177 = __loadI64($l2 + 80);
__storeI64($l2 + 1096, $t177);
$t178 = __loadI64($l2 + 72);
__storeI64($l2 + 1088, $t178);
do {
do {
$t179 = F210::run(($l2 + 1088) & 0xFFFFFFFF, ($l2 + 736) & 0xFFFFFFFF);
$t180 = (($t179 & 1) === 0);
if ($t180) { break 1; }
$t181 = ($l3 < 1);
if ($t181) { break 2; }
F61::run(($l2 + 1088) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 728, 0);
__storeI32($l2 + 716, 0);
__storeI32($l2 + 712, 302843);
__storeI64($l2 + 720, 1);
$t182 = F210::run(($l2 + 1088) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
$l1 = $t182;
do {
$t183 = ($l3 < 1);
if ($t183) { break 1; }
F61::run(($l2 + 1088) & 0xFFFFFFFF);
} while (false);
$t184 = (($l1 & 1) === 0);
if ($t184) { break 2; }
} while (false);
__storeI328($l0 + 24, $l16);
__storeF64($l0 + 16, $l17);
__storeF64($l0 + 8, $l18);
__storeI328($l0, 1);
$t185 = __loadI32($l11);
__storeI32($l0 + 25, $t185);
$t186 = __loadI32($l11 + 3);
__storeI32($l0 + 28, $t186);
break 65;
} while (false);
do {
$t187 = ($l14 == (0.0));
if ($t187) { break 1; }
$t188 = ($l15 != (0.0));
if ($t188) { break 1; }
$t189 = ($l18 != (0.0));
if ($t189) { break 1; }
__storeI328($l0 + 24, 0);
$t190 = F206::run($l6, $l17, $l14);
__storeF64($l0 + 16, $t190);
__storeI64($l0 + 8, 0);
__storeI328($l0, 1);
break 65;
} while (false);
do {
$t191 = ($l15 == (0.0));
if ($t191) { break 1; }
$t192 = ($l17 != (0.0));
if ($t192) { break 1; }
$t193 = ($l14 != (0.0));
if ($t193) { break 1; }
__storeI328($l0 + 24, $l16 & 1);
__storeI64($l0 + 16, 0);
$t194 = F206::run($l6, $l18, $l15);
__storeF64($l0 + 8, $t194);
__storeI328($l0, 1);
break 65;
} while (false);
__storeI328($l0, 0);
break 64;
} while (false);
$t195 = __loadI32($l1 + 248);
$l5 = $t195;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t196 = ($l7 <= $l5);
if ($t196) { break 41; }
F38::run(1971883119, 344);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l2 + 704, 0);
__storeI64($l2 + 696, 4);
__storeI32($l2 + 692, 0);
__storeI32($l2 + 688, 302679);
do {
do {
$t197 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 688) & 0xFFFFFFFF);
$t198 = $t197 & 1;
if ($t198) { break 1; }
__storeI64($l2 + 680, 0);
__storeI64($l2 + 672, 4);
__storeI32($l2 + 668, 0);
__storeI32($l2 + 664, 302581);
$t199 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 664) & 0xFFFFFFFF);
$t200 = (($t199 & 1) === 0);
if ($t200) { break 2; }
} while (false);
__storeI64($l2 + 656, 0);
__storeI64($l2 + 648, 4);
__storeI32($l2 + 644, 0);
__storeI32($l2 + 640, 302679);
$t201 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF);
$l6 = $t201;
do {
$t202 = ($l4 < 1);
if ($t202) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t203 = __loadI64($l1 + 168);
$l3 = $t203;
$l4 = __add64($l3, 4);
$t204 = __ltu64($l4, $l3);
if ($t204) { break 14; }
__storeI64($l1 + 168, $l4);
$t205 = __loadI32($l1 + 248);
$l5 = ($t205 + 1) & 0xFFFFFFFF;
$t206 = ($l5 === 0);
if ($t206) { break 15; }
__storeI32($l1 + 248, $l5);
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
do {
$t207 = __loadI328U($l2 + 1280);
$t208 = ($t207 !== 1);
if ($t208) { break 1; }
$t209 = __loadI328U($l2 + 1304);
$l8 = $t209;
$t210 = __loadF64($l2 + 1296);
$l14 = $t210;
$t211 = __loadF64($l2 + 1288);
$l15 = $t211;
F205::run($l1);
do {
do {
$t212 = __loadI64($l1 + 168);
$l4 = $t212;
$t213 = __loadI64($l1 + 128);
$l3 = $t213;
$t214 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t215 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t214));
if ($t215) { break 1; }
$t216 = __loadI32($l7);
$t217 = __loadI328U((((($l5) ? $l7 : $t216) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t218 = ($t217 === 44);
if ($t218) { break 2; }
} while (false);
$t219 = __loadI32($l1 + 248);
$l5 = $t219;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t220 = ($l7 > $l5);
if ($t220) { break 18; }
__storeI328($l0, 0);
__storeI32($l1 + 248, $l7);
break 65;
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
$t221 = __loadI32($l1 + 248);
$l5 = $t221;
$l11 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = (int)(($l11 > $l5));
$t222 = __loadI328U($l2 + 1280);
$t223 = ($t222 === 1);
if ($t223) { break 56; }
$t224 = ($l5 === 0);
if ($t224) { break 57; }
F38::run(1971883119, 631);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t225 = __loadI32($l1 + 248);
$l5 = $t225;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t226 = ($l7 <= $l5);
if ($t226) { break 42; }
F38::run(1971883119, 582);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l2 + 632, 0);
__storeI64($l2 + 624, 4);
__storeI32($l2 + 620, 0);
__storeI32($l2 + 616, 302377);
do {
$t227 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF);
$t228 = (($t227 & 1) === 0);
if ($t228) { break 1; }
do {
$t229 = ($l4 < 1);
if ($t229) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t230 = __loadI64($l1 + 168);
$l3 = $t230;
$l4 = __add64($l3, 4);
$t231 = __ltu64($l4, $l3);
if ($t231) { break 17; }
__storeI64($l1 + 168, $l4);
$t232 = __loadI32($l1 + 248);
$l5 = ($t232 + 1) & 0xFFFFFFFF;
$t233 = ($l5 === 0);
if ($t233) { break 18; }
__storeI32($l1 + 248, $l5);
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
do {
$t234 = __loadI328U($l2 + 1280);
$t235 = ($t234 !== 1);
if ($t235) { break 1; }
$t236 = __loadI328U($l2 + 1304);
$l6 = $t236;
$t237 = __loadF64($l2 + 1288);
$l14 = $t237;
F205::run($l1);
do {
do {
$t238 = __loadI64($l1 + 168);
$l4 = $t238;
$t239 = __loadI64($l1 + 128);
$l3 = $t239;
$t240 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t241 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t240));
if ($t241) { break 1; }
$t242 = __loadI32($l7);
$t243 = __loadI328U((((($l5) ? $l7 : $t242) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t244 = ($t243 === 44);
if ($t244) { break 2; }
} while (false);
$t245 = __loadI32($l1 + 248);
$l5 = $t245;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t246 = ($l7 > $l5);
if ($t246) { break 21; }
__storeI328($l0, 0);
__storeI32($l1 + 248, $l7);
break 65;
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
$t247 = __loadI32($l1 + 248);
$l5 = $t247;
$l8 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = (int)(($l8 > $l5));
$t248 = __loadI328U($l2 + 1280);
$t249 = ($t248 === 1);
if ($t249) { break 54; }
$t250 = ($l5 === 0);
if ($t250) { break 55; }
F38::run(1971883119, 846);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t251 = __loadI32($l1 + 248);
$l5 = $t251;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t252 = ($l7 <= $l5);
if ($t252) { break 43; }
F38::run(1971883119, 797);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l2 + 608, 0);
__storeI64($l2 + 600, 5);
__storeI32($l2 + 596, 0);
__storeI32($l2 + 592, 302382);
do {
$t253 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 592) & 0xFFFFFFFF);
$t254 = (($t253 & 1) === 0);
if ($t254) { break 1; }
do {
$t255 = ($l4 < 1);
if ($t255) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t256 = __loadI64($l1 + 168);
$l3 = $t256;
$l4 = __add64($l3, 5);
$t257 = __ltu64($l4, $l3);
if ($t257) { break 20; }
__storeI64($l1 + 168, $l4);
$t258 = __loadI32($l1 + 248);
$l5 = ($t258 + 1) & 0xFFFFFFFF;
$t259 = ($l5 === 0);
if ($t259) { break 21; }
__storeI32($l1 + 248, $l5);
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
$t260 = __loadI32($l1 + 248);
$l5 = $t260;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = (int)(($l6 > $l5));
do {
$t261 = __loadI328U($l2 + 1280);
$t262 = ($t261 !== 1);
if ($t262) { break 1; }
do {
$t263 = ($l5 === 0);
if ($t263) { break 1; }
F38::run(1971883119, 957);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t264 = __loadI328U($l2 + 1304);
$l8 = $t264;
$t265 = __loadF64($l2 + 1288);
$l14 = $t265;
__storeI32($l1 + 248, $l6);
F205::run($l1);
do {
do {
$t266 = __loadI64($l1 + 168);
$l4 = $t266;
$t267 = __loadI64($l1 + 128);
$l3 = $t267;
$t268 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t269 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t268));
if ($t269) { break 1; }
$t270 = __loadI32($l7);
$t271 = __loadI328U((((($l5) ? $l7 : $t270) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t272 = ($t271 === 41);
if ($t272) { break 2; }
} while (false);
__storeI328($l0, 0);
break 65;
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
do {
do {
$t273 = (($l8 & 1) === 0);
if ($t273) { break 1; }
$t274 = (((int)(($l14 < (0.0)))) === 0);
if ($t274) { break 2; }
} while (false);
__storeI328($l0, 0);
break 65;
} while (false);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, sqrt($l14));
break 64;
} while (false);
$t275 = ($l5 === 0);
if ($t275) { break 52; }
F38::run(1971883119, 947);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l2 + 584, 0);
__storeI64($l2 + 576, 5);
__storeI32($l2 + 572, 0);
__storeI32($l2 + 568, 302575);
do {
$t276 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 568) & 0xFFFFFFFF);
$t277 = (($t276 & 1) === 0);
if ($t277) { break 1; }
do {
$t278 = ($l4 < 1);
if ($t278) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t279 = __loadI64($l1 + 168);
$l3 = $t279;
$l4 = __add64($l3, 5);
$t280 = __ltu64($l4, $l3);
if ($t280) { break 22; }
__storeI64($l1 + 168, $l4);
$t281 = __loadI32($l1 + 248);
$l5 = ($t281 + 1) & 0xFFFFFFFF;
$t282 = ($l5 === 0);
if ($t282) { break 23; }
__storeI32($l1 + 248, $l5);
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
$t283 = __loadI32($l1 + 248);
$l5 = $t283;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = (int)(($l6 > $l5));
do {
$t284 = __loadI328U($l2 + 1280);
$t285 = ($t284 !== 1);
if ($t285) { break 1; }
do {
$t286 = ($l5 === 0);
if ($t286) { break 1; }
F38::run(1971883119, 1045);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t287 = __loadF64($l2 + 1296);
$l14 = $t287;
$t288 = __loadF64($l2 + 1288);
$l15 = $t288;
__storeI32($l1 + 248, $l6);
F205::run($l1);
do {
do {
$t289 = __loadI64($l1 + 168);
$l4 = $t289;
$t290 = __loadI64($l1 + 128);
$l3 = $t290;
$t291 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t292 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t291));
if ($t292) { break 1; }
$t293 = __loadI32($l7);
$t294 = __loadI328U((((($l5) ? $l7 : $t293) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t295 = ($t294 === 41);
if ($t295) { break 2; }
} while (false);
__storeI328($l0, 0);
break 65;
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
do {
$t296 = ($l14 == (0.0));
if ($t296) { break 1; }
__storeI328($l0, 0);
break 65;
} while (false);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, (($l15 > (0.0))) ? (1.0) : ((($l15 < (0.0))) ? (-1.0) : (0.0)));
break 64;
} while (false);
$t297 = ($l5 === 0);
if ($t297) { break 51; }
F38::run(1971883119, 1035);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l2 + 560, 0);
__storeI64($l2 + 552, 6);
__storeI32($l2 + 548, 0);
__storeI32($l2 + 544, 302388);
do {
$t298 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF);
$t299 = (($t298 & 1) === 0);
if ($t299) { break 1; }
do {
$t300 = ($l4 < 1);
if ($t300) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t301 = __loadI64($l1 + 168);
$l3 = $t301;
$l4 = __add64($l3, 6);
$t302 = __ltu64($l4, $l3);
if ($t302) { break 24; }
__storeI64($l1 + 168, $l4);
$t303 = __loadI32($l1 + 248);
$l5 = ($t303 + 1) & 0xFFFFFFFF;
$t304 = ($l5 === 0);
if ($t304) { break 25; }
__storeI32($l1 + 248, $l5);
$l6 = ($l2 + 351) & 0xFFFFFFFF;
$l5 = (($l2 + 1280) & 0xFFFFFFFF) | 1;
$l10 = 0;
$l19 = 0;
$l11 = 0;
$l3 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
$t305 = __loadI64($l5);
__storeI64($l2 + 344, $t305);
$t306 = __loadI64($l5 + 8);
__storeI64($l2 + 352, $t306);
$t307 = __loadI64($l5 + 16);
__storeI64($l2 + 360, $t307);
$t308 = __loadI64($l5 + 23);
__storeI64($l2 + 367, $t308);
$t309 = __loadI328U($l2 + 1280);
$t310 = ($t309 !== 1);
if ($t310) { break 5; }
$t311 = __loadI64($l6 + 16);
__storeI64($l2 + 1080, $t311);
$t312 = __loadI64($l6 + 8);
__storeI64($l2 + 1072, $t312);
$t313 = __loadI64($l6);
__storeI64($l2 + 1064, $t313);
do {
$t314 = __ltu64($l3, $l10);
if ($t314) { break 1; }
$t315 = ($l3 === -1);
if ($t315) { break 33; }
F68::run(($l2 + 144) & 0xFFFFFFFF, $l19, $l3, $l10, 24, 3943766239);
$t316 = __loadI32($l2 + 144);
$l19 = $t316;
$t317 = __loadI64($l2 + 152);
$l10 = $t317;
} while (false);
$t318 = __loadI64($l2 + 1064);
$l4 = $t318;
$t319 = __loadI64($l2 + 1072);
$l9 = $t319;
$l8 = ($l19 + $l11) & 0xFFFFFFFF;
$t320 = __loadI64($l2 + 1080);
__storeI64($l8 + 16, $t320);
__storeI64($l8 + 8, $l9);
__storeI64($l8, $l4);
F205::run($l1);
do {
$t321 = __loadI64($l1 + 168);
$l4 = $t321;
$t322 = __loadI64($l1 + 128);
$l9 = $t322;
$t323 = __loadI64($l1 + 120);
$l8 = (int)(($l9 < -6917529027641081856));
$t324 = !__ltu64($l4, (($l8) ? ((__shru64($l9, 56)) & 31) : $t323));
if ($t324) { break 1; }
do {
$t325 = __loadI32($l7);
$t326 = __loadI328U((((($l8) ? $l7 : $t325) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t327 = ($t326 + 4294967255) & 0xFFFFFFFF;
if ($t327 === 0) { break 8; } elseif ($t327 === 1) { break 4; } elseif ($t327 === 2) { break 4; } elseif ($t327 === 3) { break 1; } else { break 4; }
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
$l3 = __add64($l3, 1);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t328 = (((int)(($l10 === 0))) === 0);
if ($t328) { break 2; }
break 3;
} while (false);
$t329 = ($l10 === 0);
if ($t329) { break 2; }
} while (false);
F70::run($l19);
} while (false);
$t330 = __loadI32($l1 + 248);
$l5 = $t330;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t331 = ($l7 > $l5);
if ($t331) { break 29; }
__storeI328($l0, 0);
__storeI32($l1 + 248, $l7);
break 65;
} while (false);
do {
$t332 = ($l10 === 0);
if ($t332) { break 1; }
F70::run($l19);
} while (false);
$t333 = __loadI32($l1 + 248);
$l5 = $t333;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t334 = ($l7 <= $l5);
if ($t334) { break 45; }
F38::run(1971883119, 1135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
$t335 = __loadI32($l1 + 248);
$l5 = $t335;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t336 = ($l7 > $l5);
if ($t336) { break 50; }
__storeI32($l1 + 248, $l7);
$l4 = 0;
$t337 = __loadI328U($l19 + 16);
$l7 = $t337;
$l5 = $l7 & 255;
$l1 = $l19;
$l14 = 0.0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t338 = __ltu64($l3, $l4);
if ($t338) { break 2; }
$t339 = __loadI328U((($l1 + 16) & 0xFFFFFFFF));
$t340 = ($t339 !== $l5);
if ($t340) { break 3; }
$t341 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t342 = ($t341 != (0.0));
if ($t342) { break 3; }
$l4 = __add64($l4, 1);
$t343 = __loadF64($l1);
$l15 = $t343;
$l14 = $l14 + ($l15 * $l15);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t344 = ($l10 === 0);
if ($t344) { break 1; }
F70::run($l19);
} while (false);
__storeI328($l0 + 24, $l7);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, sqrt($l14));
break 64;
} while (false);
do {
$t345 = ($l10 === 0);
if ($t345) { break 1; }
F70::run($l19);
} while (false);
__storeI328($l0, 0);
break 63;
} while (false);
__storeI64($l2 + 536, 0);
__storeI64($l2 + 528, 5);
__storeI32($l2 + 524, 0);
__storeI32($l2 + 520, 302691);
do {
$t346 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 520) & 0xFFFFFFFF);
$t347 = (($t346 & 1) === 0);
if ($t347) { break 1; }
do {
$t348 = ($l4 < 1);
if ($t348) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t349 = __loadI64($l1 + 168);
$l3 = $t349;
$l4 = __add64($l3, 5);
$t350 = __ltu64($l4, $l3);
if ($t350) { break 28; }
__storeI64($l1 + 168, $l4);
$t351 = __loadI32($l1 + 248);
$l5 = ($t351 + 1) & 0xFFFFFFFF;
$t352 = ($l5 === 0);
if ($t352) { break 29; }
__storeI32($l1 + 248, $l5);
F207::run(($l2 + 1032) & 0xFFFFFFFF, $l1);
$t353 = __loadI32($l1 + 248);
$l5 = $t353;
$l8 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t354 = ($l8 > $l5);
if ($t354) { break 30; }
__storeI32($l1 + 248, $l8);
do {
$t355 = __loadI328U($l2 + 1032);
$t356 = ($t355 !== 1);
if ($t356) { break 1; }
F205::run($l1);
do {
$t357 = __loadI64($l1 + 168);
$l4 = $t357;
$t358 = __loadI64($l1 + 128);
$l3 = $t358;
$t359 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t360 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t359));
if ($t360) { break 1; }
$t361 = __loadI32($l7);
$t362 = __loadI328U((((($l5) ? $l7 : $t361) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t363 = ($t362 !== 41);
if ($t363) { break 1; }
__storeI64($l1 + 168, __add64($l4, 1));
} while (false);
__storeI328($l0, 1);
$t364 = __loadI64($l2 + 1040);
__storeI64($l6, $t364);
$t365 = __loadI64($l2 + 1048);
__storeI64($l6 + 8, $t365);
$t366 = __loadI64($l2 + 1056);
__storeI64($l6 + 16, $t366);
break 64;
} while (false);
__storeI328($l0, 0);
break 63;
} while (false);
__storeI64($l2 + 512, 0);
__storeI64($l2 + 504, 4);
__storeI32($l2 + 500, 0);
__storeI32($l2 + 496, 302570);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t367 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF);
$t368 = $t367 & 1;
if ($t368) { break 1; }
__storeI64($l2 + 488, 0);
__storeI64($l2 + 480, 4);
__storeI32($l2 + 476, 0);
__storeI32($l2 + 472, 302372);
$t369 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 472) & 0xFFFFFFFF);
$t370 = $t369 & 1;
if ($t370) { break 1; }
__storeI64($l2 + 464, 0);
__storeI64($l2 + 456, 6);
__storeI32($l2 + 452, 0);
__storeI32($l2 + 448, 302554);
$t371 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$t372 = (($t371 & 1) === 0);
if ($t372) { break 2; }
} while (false);
__storeI64($l2 + 440, 0);
__storeI64($l2 + 432, 4);
__storeI32($l2 + 428, 0);
__storeI32($l2 + 424, 302570);
$t373 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 424) & 0xFFFFFFFF);
$l16 = $t373;
$t374 = $l16 & 1;
if ($t374) { break 2; }
__storeI64($l2 + 416, 0);
__storeI64($l2 + 408, 4);
__storeI32($l2 + 404, 0);
__storeI32($l2 + 400, 302372);
$t375 = F165::run(($l2 + 1200) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
$l5 = $t375;
do {
$t376 = ($l4 < 1);
if ($t376) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$l12 = 1;
$t377 = __loadI64($l1 + 168);
$l4 = $t377;
$t378 = (($l5 & 1) === 0);
if ($t378) { break 4; }
$l3 = __add64($l4, 4);
$t379 = __ltu64($l3, $l4);
if ($t379) { break 3; }
$l13 = 1;
$l12 = 0;
break 6;
} while (false);
do {
$t380 = ($l4 < 1);
if ($t380) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$t381 = __loadI64($l1 + 168);
$l9 = $t381;
$t382 = ($l5 + 4294967253) & 0xFFFFFFFF;
if ($t382 === 0) { break 6; } elseif ($t382 === 1) { break 8; } elseif ($t382 === 2) { break 7; } else { break 8; }
} while (false);
do {
$t383 = ($l4 < 1);
if ($t383) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
do {
$t384 = __loadI64($l1 + 168);
$l4 = $t384;
$l3 = __add64($l4, 4);
$t385 = __ltu64($l3, $l4);
if ($t385) { break 1; }
$l12 = 0;
break 4;
} while (false);
F38::run(1971883119, 1356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1369);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = __add64($l4, 6);
$t386 = __ltu64($l3, $l4);
if ($t386) { break 53; }
} while (false);
$l13 = 0;
} while (false);
__storeI64($l1 + 168, $l3);
$t387 = __loadI32($l1 + 248);
$l5 = ($t387 + 1) & 0xFFFFFFFF;
$t388 = ($l5 === 0);
if ($t388) { break 33; }
__storeI32($l1 + 248, $l5);
$l6 = ($l2 + 319) & 0xFFFFFFFF;
$l5 = (($l2 + 1280) & 0xFFFFFFFF) | 1;
$l19 = 0;
$l11 = 0;
$l3 = 1;
$l10 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
$t389 = __loadI64($l5);
__storeI64($l2 + 312, $t389);
$t390 = __loadI64($l5 + 8);
__storeI64($l2 + 320, $t390);
$t391 = __loadI64($l5 + 16);
__storeI64($l2 + 328, $t391);
$t392 = __loadI64($l5 + 23);
__storeI64($l2 + 335, $t392);
$t393 = __loadI328U($l2 + 1280);
$t394 = ($t393 !== 1);
if ($t394) { break 4; }
$t395 = __loadI64($l6 + 16);
__storeI64($l2 + 1024, $t395);
$t396 = __loadI64($l6 + 8);
__storeI64($l2 + 1016, $t396);
$t397 = __loadI64($l6);
__storeI64($l2 + 1008, $t397);
do {
$l20 = __add64($l3, -1);
$t398 = __ltu64($l20, $l10);
if ($t398) { break 1; }
$t399 = ($l3 === 0);
if ($t399) { break 40; }
F68::run(($l2 + 160) & 0xFFFFFFFF, $l19, $l20, $l10, 24, 3943766239);
$t400 = __loadI32($l2 + 160);
$l19 = $t400;
$t401 = __loadI64($l2 + 168);
$l10 = $t401;
} while (false);
$t402 = __loadI64($l2 + 1008);
$l4 = $t402;
$t403 = __loadI64($l2 + 1016);
$l9 = $t403;
$l8 = ($l19 + $l11) & 0xFFFFFFFF;
$t404 = __loadI64($l2 + 1024);
__storeI64($l8 + 16, $t404);
__storeI64($l8 + 8, $l9);
__storeI64($l8, $l4);
F205::run($l1);
$t405 = __loadI64($l1 + 168);
$l4 = $t405;
$t406 = __loadI64($l1 + 128);
$l9 = $t406;
$t407 = __loadI64($l1 + 120);
$l8 = (int)(($l9 < -6917529027641081856));
$t408 = !__ltu64($l4, (($l8) ? ((__shru64($l9, 56)) & 31) : $t407));
if ($t408) { break 2; }
do {
do {
$t409 = __loadI32($l7);
$t410 = __loadI328U((((($l8) ? $l7 : $t409) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t411 = ($t410 + 4294967255) & 0xFFFFFFFF;
if ($t411 === 0) { break 2; } elseif ($t411 === 1) { break 4; } elseif ($t411 === 2) { break 4; } elseif ($t411 === 3) { break 1; } else { break 4; }
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
$l11 = ($l11 + 24) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 2;
} while (false);
break;
}
__storeI64($l1 + 168, __add64($l4, 1));
break 2;
} while (false);
$l20 = __add64($l3, -1);
} while (false);
$t412 = __loadI32($l1 + 248);
$l5 = $t412;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t413 = ($l7 <= $l5);
if ($t413) { break 2; }
F38::run(1971883119, 1466);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t414 = ($l10 === 0);
if ($t414) { break 1; }
F70::run($l19);
} while (false);
$t415 = __loadI32($l1 + 248);
$l5 = $t415;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t416 = ($l7 <= $l5);
if ($t416) { break 48; }
F38::run(1971883119, 1401);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l1 + 248, $l7);
do {
$t417 = ($l12 === 0);
if ($t417) { break 1; }
do {
$t418 = __ltu64(1, $l20);
if ($t418) { break 1; }
do {
$t419 = ($l10 === 0);
if ($t419) { break 1; }
F70::run($l19);
} while (false);
__storeI328($l0, 0);
break 67;
} while (false);
$t420 = __loadI64((($l19 + 64) & 0xFFFFFFFF));
$l4 = $t420;
$t421 = __loadF64((($l19 + 56) & 0xFFFFFFFF));
$l17 = $t421;
$t422 = __loadF64((($l19 + 48) & 0xFFFFFFFF));
$l21 = $t422;
$t423 = __loadI64((($l19 + 40) & 0xFFFFFFFF));
$l9 = $t423;
$t424 = __loadF64((($l19 + 32) & 0xFFFFFFFF));
$l22 = $t424;
$t425 = __loadF64((($l19 + 24) & 0xFFFFFFFF));
$l23 = $t425;
$t426 = __loadI64($l19 + 16);
$l3 = $t426;
$t427 = __loadF64($l19 + 8);
$l15 = $t427;
$t428 = __loadF64($l19);
$l18 = $t428;
do {
$t429 = ($l10 === 0);
if ($t429) { break 1; }
F70::run($l19);
} while (false);
__storeI328($l0, 1);
$t430 = __loadF64($l1 + 192);
$l14 = $t430;
$l24 = $l18 + ((__fdiv($l15, (100.0))) * $l14);
do {
$l25 = $l23 + ((__fdiv($l22, (100.0))) * $l14);
$l14 = $l21 + ((__fdiv($l17, (100.0))) * $l14);
$t431 = (((int)(($l25 > $l14))) === 0);
if ($t431) { break 1; }
$t432 = ($l24 > $l14);
if ($t432) { break 52; }
__storeI64($l0 + 24, $l4);
__storeF64($l0 + 16, $l17);
__storeF64($l0 + 8, $l21);
break 67;
} while (false);
$t433 = ($l25 < $l24);
if ($t433) { break 51; }
__storeI64($l0 + 24, $l9);
__storeF64($l0 + 16, $l22);
__storeF64($l0 + 8, $l23);
break 66;
} while (false);
$l4 = __add64($l3, 1);
$l6 = ($l19 + 4294967272) & 0xFFFFFFFF;
$t434 = __loadF64($l19);
$l18 = $t434;
$t435 = __loadF64($l19 + 8);
$l17 = $t435;
$t436 = __loadF64($l1 + 192);
$l21 = $t436;
$l14 = $l18 + ((__fdiv($l17, (100.0))) * $l21);
$l3 = 1;
$l5 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l5;
$l22 = $l17;
$l23 = $l18;
$l15 = $l14;
$l1 = ($l6 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = __add64($l3, 1);
$t437 = ($l4 === $l3);
if ($t437) { break 2; }
$l5 = ($l1 + 24) & 0xFFFFFFFF;
$t438 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l18 = $t438;
$t439 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l17 = $t439;
$l14 = $l18 + ($l21 * (__fdiv($l17, (100.0))));
$l7 = $l13 & ((int)(($l14 > $l15)));
$t440 = $l16 & ((int)(($l14 < $l15)));
if ($t440) { continue 3; }
$l1 = $l5;
$t441 = $l7;
if ($t441) { continue 3; }
continue 1;
}
} while (false);
break;
}
$t442 = __loadI64($l8 + 16);
$l3 = $t442;
do {
$t443 = ($l10 === 0);
if ($t443) { break 1; }
F70::run($l19);
} while (false);
__storeI64($l0 + 24, $l3);
__storeF64($l0 + 16, $l22);
__storeF64($l0 + 8, $l23);
__storeI328($l0, 1);
break 65;
} while (false);
$l3 = __add64($l9, 1);
$t444 = ($l3 === 0);
if ($t444) { break 34; }
__storeI64($l1 + 168, $l3);
$t445 = __loadI32($l1 + 248);
$l5 = ($t445 + 1) & 0xFFFFFFFF;
$t446 = ($l5 === 0);
if ($t446) { break 35; }
__storeI32($l1 + 248, $l5);
F209::run($l0, $l1);
$t447 = __loadI32($l1 + 248);
$l0 = $t447;
$l5 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t448 = ($l5 > $l0);
if ($t448) { break 36; }
__storeI32($l1 + 248, $l5);
break 64;
} while (false);
$l3 = __add64($l9, 1);
$t449 = ($l3 === 0);
if ($t449) { break 36; }
__storeI64($l1 + 168, $l3);
$t450 = __loadI32($l1 + 248);
$l5 = ($t450 + 1) & 0xFFFFFFFF;
$t451 = ($l5 === 0);
if ($t451) { break 37; }
__storeI32($l1 + 248, $l5);
F209::run(($l2 + 976) & 0xFFFFFFFF, $l1);
$t452 = __loadI32($l1 + 248);
$l5 = $t452;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t453 = ($l7 > $l5);
if ($t453) { break 38; }
__storeI32($l1 + 248, $l7);
do {
$t454 = __loadI328U($l2 + 976);
$t455 = ($t454 !== 1);
if ($t455) { break 1; }
__storeI328($l0, 1);
$t456 = __loadF64($l2 + 992);
__storeF64($l0 + 16, -$t456);
$t457 = __loadF64($l2 + 984);
__storeF64($l0 + 8, -$t457);
$t458 = __loadI328U($l2 + 1000);
__storeI328($l0 + 24, $t458 & 1);
break 64;
} while (false);
__storeI328($l0, 0);
break 63;
} while (false);
$t459 = __loadI64($l1 + 128);
$l3 = $t459;
$t460 = __loadI64($l1 + 120);
$l6 = (int)(($l3 < -6917529027641081856));
$l4 = ($l6) ? ((__shru64($l3, 56)) & 31) : $t460;
$l8 = 0;
$l3 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t461 = !__ltu64($l3, $l4);
if ($t461) { break 2; }
do {
do {
$t462 = __loadI32($l7);
$t463 = __loadI328U((((($l6) ? $l7 : $t462) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t463;
$t464 = (((($l5 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t464) { break 1; }
$l3 = __add64($l3, 1);
$t465 = ($l3 !== 0);
if ($t465) { break 2; }
F38::run(1971883119, 1733);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t466 = (((int)((($l5 & 255) !== 46))) | $l8) & 1;
if ($t466) { break 3; }
$l8 = 1;
$l3 = __add64($l3, 1);
$t467 = ($l3 === 0);
if ($t467) { break 41; }
} while (false);
__storeI64($l1 + 168, $l3);
continue 1;
}
} while (false);
do {
$t468 = ($l3 !== $l9);
if ($t468) { break 1; }
__storeI328($l0, 0);
break 63;
} while (false);
F78::run(($l2 + 240) & 0xFFFFFFFF, $l7, $l9, $l3);
$t469 = __loadI64($l2 + 256);
$l3 = $t469;
__storeI64($l2 + 968, $l3);
$t470 = __loadI64($l2 + 248);
__storeI64($l2 + 960, $t470);
$t471 = __loadI64($l2 + 240);
__storeI64($l2 + 952, $t471);
F77::run(($l2 + 224) & 0xFFFFFFFF, ($l2 + 952) & 0xFFFFFFFF);
$t472 = __loadI64($l2 + 232);
$l9 = $t472;
$t473 = __loadI64($l2 + 224);
$l4 = $t473;
do {
$t474 = ($l3 < 1);
if ($t474) { break 1; }
F61::run(($l2 + 952) & 0xFFFFFFFF);
} while (false);
do {
$t475 = ($l4 !== 1);
if ($t475) { break 1; }
$l14 = \unpack('e', \pack('q', $l9))[1];
do {
$t476 = __loadI64($l1 + 168);
$l9 = $t476;
$t477 = __loadI64($l1 + 128);
$l3 = $t477;
$t478 = __loadI64($l1 + 120);
$l6 = (int)(($l3 < -6917529027641081856));
$l4 = ($l6) ? ((__shru64($l3, 56)) & 31) : $t478;
$t479 = !__ltu64($l9, $l4);
if ($t479) { break 1; }
$t480 = __loadI32($l7);
$t481 = __loadI328U((((($l6) ? $l7 : $t480) + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t482 = ($t481 === 37);
if ($t482) { break 47; }
} while (false);
$l5 = ($l9 & 0xFFFFFFFF);
$l3 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t483 = !__ltu64($l3, $l4);
if ($t483) { break 48; }
$t484 = __loadI32($l7);
$t485 = __loadI328U((((($l6) ? $l7 : $t484) + $l5) & 0xFFFFFFFF));
$t486 = ((((($t485 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t486) { break 48; }
$l3 = __add64($l3, 1);
$t487 = ($l3 === 0);
if ($t487) { break 41; }
__storeI64($l1 + 168, $l3);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l0, 0);
break 62;
} while (false);
F38::run(1971883119, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1109764972, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 233);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 273);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l7);
break 51;
} while (false);
F38::run(1971883119, 415);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 571);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 610);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 779);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 786);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 825);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 929);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 936);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1017);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1024);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1971883119, 1142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1279);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1389);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1971883119, 1408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1642);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1653);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1668);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1675);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1686);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1751);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1841);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l7);
break 22;
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l7);
break 21;
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l7);
break 20;
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l7);
break 19;
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l7);
break 18;
} while (false);
$l3 = __add64($l9, 1);
__storeI64($l1 + 168, $l3);
$t488 = __loadI328U($l1 + 136);
$t489 = ($t488 !== 1);
if ($t489) { break 1; }
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
$t490 = __loadF64($l1 + 144);
__storeF64($l0 + 8, __fdiv(($t490 * $l14), (100.0)));
break 17;
} while (false);
F78::run(($l2 + 200) & 0xFFFFFFFF, $l7, $l9, $l3);
$t491 = __loadI64($l2 + 216);
$l9 = $t491;
__storeI64($l2 + 392, $l9);
$t492 = __loadI64($l2 + 208);
__storeI64($l2 + 384, $t492);
$t493 = __loadI64($l2 + 200);
__storeI64($l2 + 376, $t493);
F60::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t494 = __loadI64($l2 + 192);
$l3 = $t494;
$t495 = __loadI64($l2 + 184);
$l4 = $t495;
$t496 = __loadI32($l2 + 180);
$l7 = $t496;
$t497 = __loadI32($l2 + 176);
$l5 = $t497;
do {
$t498 = ($l9 < 1);
if ($t498) { break 1; }
F61::run(($l2 + 376) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 932, $l7);
__storeI32($l2 + 928, $l5);
__storeI64($l2 + 944, $l3);
__storeI64($l2 + 936, $l4);
do {
$l7 = (int)(($l3 < -6917529027641081856));
$t499 = ((($l7) ? ((__shru64($l3, 56)) & 31) : $l4) !== 1);
if ($t499) { break 1; }
$t500 = __loadI328U((($l7) ? (($l2 + 928) & 0xFFFFFFFF) : $l5));
$t501 = ($t500 !== 37);
if ($t501) { break 1; }
$t502 = __loadI328U($l1 + 136);
$t503 = ($t502 !== 1);
if ($t503) { break 1; }
$t504 = __loadF64($l1 + 144);
$l15 = $t504;
do {
$t505 = ($l3 < 1);
if ($t505) { break 1; }
F61::run(($l2 + 928) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, __fdiv(($l15 * $l14), (100.0)));
break 17;
} while (false);
$t506 = __loadF64($l1 + 176);
$t507 = __loadF64($l1 + 184);
$t508 = __loadF64($l1 + 192);
$t509 = __loadF64($l1 + 200);
$t510 = __loadF64($l1 + 208);
$t511 = __loadF64($l1 + 216);
$t512 = __loadF64($l1 + 224);
$t513 = __loadF64($l1 + 232);
$t514 = __loadF64($l1 + 240);
F211::run($l0, $l14, ($l2 + 928) & 0xFFFFFFFF, $t506, $t507, $t508, $t509, $t510, $t511, $t512, $t513, $t514);
$t515 = ($l3 < 1);
if ($t515) { break 16; }
F61::run(($l2 + 928) & 0xFFFFFFFF);
break 16;
} while (false);
__storeI64($l0 + 24, $l3);
__storeF64($l0 + 16, $l15);
__storeF64($l0 + 8, $l18);
break 15;
} while (false);
F38::run(1971883119, 1378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1971883119, 1210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l6);
break 12;
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l6);
break 11;
} while (false);
do {
$t516 = ($l5 === 0);
if ($t516) { break 1; }
F38::run(1971883119, 856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t517 = __loadI328U($l2 + 1304);
$l11 = $t517;
$t518 = __loadF64($l2 + 1288);
$l15 = $t518;
__storeI32($l1 + 248, $l8);
F205::run($l1);
do {
do {
$t519 = __loadI64($l1 + 168);
$l4 = $t519;
$t520 = __loadI64($l1 + 128);
$l3 = $t520;
$t521 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t522 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t521));
if ($t522) { break 1; }
$t523 = __loadI32($l7);
$t524 = __loadI328U((((($l5) ? $l7 : $t523) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t525 = ($t524 === 41);
if ($t525) { break 2; }
} while (false);
__storeI328($l0, 0);
break 11;
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
do {
do {
$t526 = (($l6 & 1) === 0);
if ($t526) { break 1; }
$t527 = $l11 & 1;
if ($t527) { break 2; }
} while (false);
__storeI328($l0, 0);
break 11;
} while (false);
do {
do {
$t528 = F212::run($l14, $l15);
$l15 = $t528;
$l14 = \abs($l15);
$t529 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l14))[1]));
if ($t529) { break 1; }
$t530 = ($l14 != (INF));
if ($t530) { break 2; }
} while (false);
__storeI328($l0, 0);
break 11;
} while (false);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l15);
__storeI328($l0, 1);
break 10;
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l8);
break 9;
} while (false);
do {
$t531 = ($l5 === 0);
if ($t531) { break 1; }
F38::run(1971883119, 641);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t532 = __loadI328U($l2 + 1304);
$l19 = $t532;
$t533 = __loadF64($l2 + 1296);
$l18 = $t533;
$t534 = __loadF64($l2 + 1288);
$l17 = $t534;
__storeI32($l1 + 248, $l11);
F205::run($l1);
do {
do {
$t535 = __loadI64($l1 + 168);
$l4 = $t535;
$t536 = __loadI64($l1 + 128);
$l3 = $t536;
$t537 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t538 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t537));
if ($t538) { break 1; }
$t539 = __loadI32($l7);
$t540 = __loadI328U((((($l5) ? $l7 : $t539) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t541 = ($t540 === 41);
if ($t541) { break 2; }
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
do {
$t542 = ((($l19 ^ $l8) & 1) === 0);
if ($t542) { break 1; }
__storeI328($l0, 0);
break 9;
} while (false);
do {
$t543 = ($l18 == (0.0));
if ($t543) { break 1; }
$t544 = ($l17 != (0.0));
if ($t544) { break 1; }
$t545 = ($l15 != (0.0));
if ($t545) { break 1; }
__storeI328($l0 + 24, 0);
__storeI64($l0 + 8, 0);
__storeI328($l0, 1);
$l15 = __fdiv($l14, $l18);
__storeF64($l0 + 16, $l14 - ($l18 * (($l6 & 1) ? (\floor($l15)) : (__ftrunc($l15)))));
break 9;
} while (false);
do {
$t546 = ($l17 == (0.0));
if ($t546) { break 1; }
$t547 = ($l14 != (0.0));
if ($t547) { break 1; }
$t548 = ($l18 != (0.0));
if ($t548) { break 1; }
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeI328($l0 + 24, $l8 & 1);
$l14 = __fdiv($l15, $l17);
__storeF64($l0 + 8, $l15 - ($l17 * (($l6 & 1) ? (\floor($l14)) : (__ftrunc($l14)))));
break 9;
} while (false);
__storeI328($l0, 0);
break 8;
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 248, $l11);
break 7;
} while (false);
$t549 = F20::run($l6, 271677, 3);
$t550 = ($t549 === 0);
if ($t550) { break 2; }
} while (false);
do {
$t551 = ($l3 !== (($l13) ? 5 : 6));
if ($t551) { break 1; }
$t552 = F20::run($l6, ($l13) ? 264594 : 267791, ($l3 & 0xFFFFFFFF));
$t553 = ($t552 === 0);
if ($t553) { break 2; }
} while (false);
__storeI64($l2 + 1352, 0);
__storeI64($l2 + 1344, 1);
$l6 = 0;
__storeI32($l2 + 1340, 0);
__storeI32($l2 + 1336, 302843);
do {
$t554 = F76::run($l5, ($l2 + 1336) & 0xFFFFFFFF);
$t555 = (($t554 & 1) === 0);
if ($t555) { break 1; }
do {
$l4 = __add64($l3, -1);
$t556 = __ltu64($l3, $l4);
if ($t556) { break 1; }
F78::run(($l2 + 24) & 0xFFFFFFFF, $l5, 0, $l4);
$t557 = __loadI64($l2 + 40);
$l3 = $t557;
__storeI64($l2 + 1328, $l3);
$t558 = __loadI64($l2 + 32);
__storeI64($l2 + 1320, $t558);
$t559 = __loadI64($l2 + 24);
__storeI64($l2 + 1312, $t559);
F77::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 1312) & 0xFFFFFFFF);
$t560 = __loadI64($l2 + 16);
$l9 = $t560;
$t561 = __loadI64($l2 + 8);
$l4 = $t561;
do {
$t562 = ($l3 < 1);
if ($t562) { break 1; }
F61::run(($l2 + 1312) & 0xFFFFFFFF);
} while (false);
$t563 = ($l4 !== 1);
if ($t563) { break 2; }
$l14 = __fdiv((\unpack('e', \pack('q', $l9))[1]), (100.0));
break 5;
} while (false);
F38::run(1092094820, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break 4;
} while (false);
$l14 = 1.0;
break 2;
} while (false);
$l14 = 0.0;
} while (false);
$l26 = ($l1 + 8) & 0xFFFFFFFF;
$t564 = __loadI64($l11 + 16);
$l3 = $t564;
$t565 = __loadI64($l11 + 8);
$l5 = (int)(($l3 < -6917529027641081856));
$l9 = ($l5) ? ((__shru64($l3, 56)) & 31) : $t565;
$l19 = ($l9 & 0xFFFFFFFF);
$t566 = __loadI32($l11);
$l16 = ($l5) ? $l11 : $t566;
$t567 = __loadI64($l1 + 72);
$l3 = $t567;
$l6 = ((((($l3 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF) + 4294967232) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t568 = (((int)(($l3 === 0))) === 0);
if ($t568) { break 1; }
$l6 = 0;
break 3;
} while (false);
do {
do {
$t569 = __loadI32($l1 + 64);
$l5 = ($t569 + $l6) & 0xFFFFFFFF;
$t570 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l4 = $t570;
$t571 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l4 < -6917529027641081856));
$t572 = ((($l8) ? ((__shru64($l4, 56)) & 31) : $t571) !== $l9);
if ($t572) { break 1; }
$t573 = ($l9 === 0);
if ($t573) { break 2; }
$t574 = __loadI32($l5);
$t575 = F20::run(($l8) ? $l5 : $t574, $l16, $l19);
$t576 = ($t575 === 0);
if ($t576) { break 2; }
} while (false);
$l3 = __add64($l3, -1);
$l6 = ($l6 + 4294967232) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$t577 = ($l13 === 0);
if ($t577) { break 1; }
$t578 = __loadF64($l5 + 24);
$t579 = __loadF64($l5 + 40);
$t580 = __loadF64($l26);
$l14 = ($t578 + ($l14 * $t579)) - $t580;
break 2;
} while (false);
$t581 = __loadF64($l5 + 32);
$t582 = __loadF64($l5 + 48);
$t583 = __loadF64($l1 + 16);
$l14 = ($t581 + ($l14 * $t582)) - $t583;
} while (false);
do {
$t584 = ($l12 === 0);
if ($t584) { break 1; }
$t585 = __loadF64((($l26 + (($l13) ? 16 : 24)) & 0xFFFFFFFF));
$l14 = $t585 - $l14;
} while (false);
$t586 = __loadF64($l5 + 32);
$l15 = $t586;
$t587 = __loadI32($l5 + 56);
$l8 = $t587;
$l6 = 1;
} while (false);
F69::run($l11, 2, $l10);
__storeI328($l2 + 1280, 0);
do {
do {
do {
$t588 = __loadI64($l1 + 168);
$l4 = $t588;
$t589 = __loadI64($l1 + 128);
$l3 = $t589;
$t590 = __loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$t591 = !__ltu64($l4, (($l5) ? ((__shru64($l3, 56)) & 31) : $t590));
if ($t591) { break 1; }
$t592 = __loadI32($l7);
$t593 = __loadI328U((((($l5) ? $l7 : $t592) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t594 = ($t593 !== 44);
if ($t594) { break 1; }
__storeI64($l1 + 168, __add64($l4, 1));
$t595 = __loadI32($l1 + 248);
$l5 = ($t595 + 1) & 0xFFFFFFFF;
$t596 = ($l5 === 0);
if ($t596) { break 2; }
__storeI32($l1 + 248, $l5);
F207::run(($l2 + 1280) & 0xFFFFFFFF, $l1);
$t597 = __loadI32($l1 + 248);
$l5 = $t597;
$l11 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t598 = ($l11 > $l5);
if ($t598) { break 3; }
__storeI32($l1 + 248, $l11);
} while (false);
F205::run($l1);
do {
do {
$t599 = __loadI64($l1 + 168);
$l4 = $t599;
$t600 = __loadI64($l1 + 128);
$l3 = $t600;
$t601 = __loadI64($l1 + 120);
$t602 = !__ltu64($l4, ((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t601));
if ($t602) { break 1; }
$t603 = __loadI32($l7);
$t604 = __loadI328U(((((($l3 < -6917529027641081856)) ? $l7 : $t603) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t605 = ($t604 === 41);
if ($t605) { break 2; }
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
__storeI64($l1 + 168, __add64($l4, 1));
do {
$t606 = ($l6 === 0);
if ($t606) { break 1; }
__storeF64($l1 + 104, $l15);
__storeI32($l1 + 96, $l8);
__storeI328($l1 + 88, 1);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l14);
__storeI328($l0, 1);
break 4;
} while (false);
$t607 = __loadI64($l2 + 1304);
__storeI64($l0 + 24, $t607);
$t608 = __loadI64($l2 + 1296);
__storeI64($l0 + 16, $t608);
$t609 = __loadI64($l2 + 1288);
__storeI64($l0 + 8, $t609);
$t610 = __loadI64($l2 + 1280);
__storeI64($l0, $t610);
break 3;
} while (false);
F38::run(1109764972, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1109764972, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1360) & 0xFFFFFFFF;
}
}
