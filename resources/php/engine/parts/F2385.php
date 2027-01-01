<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2385 {
public static function run($l0, $l1, $l2, $l3) {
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
$l4 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l1 + 16);
$l5 = $t0;
$l6 = __shru64($l5, 56);
$t1 = __loadI64($l1 + 8);
$l7 = $t1;
$t2 = __ltu64(9, ((($l5 < -6917529027641081856)) ? ($l6 & 30) : $l7));
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 16);
$l8 = $t3;
__storeI64($l4 + 232, $l8);
$t4 = __loadI64($l1 + 8);
__storeI64($l4 + 224, $t4);
$t5 = __loadI64($l1);
__storeI64($l4 + 216, $t5);
do {
do {
$t6 = ($l8 > 0);
if ($t6) { break 1; }
$t7 = ($l8 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l4 + 216) & 0xFFFFFFFF);
$t8 = __loadI64($l4 + 232);
$l8 = $t8;
} while (false);
$t9 = __loadI64($l4 + 224);
$l9 = $t9;
$t10 = __loadI32($l4 + 220);
$l10 = $t10;
$t11 = __loadI32($l4 + 216);
$l11 = $t11;
break 2;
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
$t12 = (($l3 & 255) === 0);
if ($t12) { break 1; }
$l8 = 0;
$l9 = 6;
$l10 = 0;
$l11 = 1051721;
do {
do {
do {
do {
do {
$t13 = F63::run(1240552, $l1);
$t14 = $t13;
if ($t14 === 0) { break 17; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 2; } elseif ($t14 === 3) { break 3; } elseif ($t14 === 4) { break 4; } elseif ($t14 === 5) { break 5; } else { break 6; }
} while (false);
$l9 = 5;
break 15;
} while (false);
$l9 = 10;
break 9;
} while (false);
$l9 = 10;
break 10;
} while (false);
$l9 = 9;
break 3;
} while (false);
$l9 = 9;
break 4;
} while (false);
do {
$l6 = (($l5 < -6917529027641081856)) ? ($l6 & 31) : $l7;
$t15 = __ltu64($l6, 21);
if ($t15) { break 1; }
$t16 = F66::run($l1, 1240864);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
do {
do {
do {
do {
$t18 = F63::run(1241080, $l1);
$t19 = $t18;
if ($t19 === 0) { break 1; } elseif ($t19 === 1) { break 2; } elseif ($t19 === 2) { break 3; } elseif ($t19 === 3) { break 4; } else { break 5; }
} while (false);
$l1 = $l2 & 1;
$l9 = ($l1) ? 23 : 22;
$l11 = ($l1) ? 1052233 : 1052284;
break 13;
} while (false);
$l1 = $l2 & 1;
$l9 = ($l1) ? 22 : 23;
$l11 = ($l1) ? 1052284 : 1052233;
break 12;
} while (false);
$l1 = $l2 & 1;
$l9 = ($l1) ? 26 : 25;
$l11 = ($l1) ? 1052257 : 1052307;
break 11;
} while (false);
$l1 = $l2 & 1;
$l9 = ($l1) ? 25 : 26;
$l11 = ($l1) ? 1052307 : 1052257;
break 10;
} while (false);
do {
$t20 = F344::run($l1, 1240792);
$t21 = $t20 & 1;
if ($t21) { break 1; }
$t22 = F344::run($l1, 1240888);
$t23 = $t22 & 1;
if ($t23) { break 1; }
$t24 = __loadI64($l1 + 16);
$l8 = $t24;
__storeI64($l4 + 208, $l8);
$t25 = __loadI64($l1 + 8);
__storeI64($l4 + 200, $t25);
$t26 = __loadI64($l1);
__storeI64($l4 + 192, $t26);
do {
do {
$t27 = ($l8 > 0);
if ($t27) { break 1; }
$t28 = ($l8 !== -5764607523034234880);
if ($t28) { break 2; }
} while (false);
F73::run(($l4 + 192) & 0xFFFFFFFF);
$t29 = __loadI64($l4 + 208);
$l8 = $t29;
} while (false);
$t30 = __loadI64($l4 + 200);
$l9 = $t30;
$t31 = __loadI32($l4 + 196);
$l10 = $t31;
$t32 = __loadI32($l4 + 192);
$l11 = $t32;
break 12;
} while (false);
$l8 = __add64($l6, -10);
$t33 = __ltu64(5, $l8);
if ($t33) { break 8; }
$t34 = __loadI32($l1);
$l11 = (($l5 < -6917529027641081856)) ? $l1 : $t34;
do {
do {
do {
$t35 = ($l8 & 0xFFFFFFFF);
if ($t35 === 0) { break 2; } elseif ($t35 === 1) { break 1; } elseif ($t35 === 2) { break 11; } elseif ($t35 === 3) { break 11; } elseif ($t35 === 4) { break 7; } elseif ($t35 === 5) { break 3; } else { break 2; }
} while (false);
$t36 = F21::run($l11, 1057147, 11);
$t37 = $t36;
if ($t37) { break 10; }
$l8 = 0;
$l9 = 5;
$l10 = 0;
break 12;
} while (false);
$t38 = F21::run($l11, 1057116, 10);
$t39 = $t38;
if ($t39) { break 9; }
$l8 = 0;
$l9 = 6;
$l10 = 0;
$l11 = 1051721;
break 12;
} while (false);
$l8 = 0;
$l9 = 9;
$l10 = 0;
$t40 = F21::run($l11, 1057143, 15);
$t41 = $t40;
if ($t41) { break 2; }
} while (false);
$l11 = 1056445;
break 10;
} while (false);
$t42 = F21::run($l11, 1057127, 15);
$t43 = $t42;
if ($t43) { break 6; }
} while (false);
$l11 = 1056368;
break 8;
} while (false);
$l8 = 0;
$l9 = 10;
$l10 = 0;
$t44 = F21::run($l11, 1057112, 14);
$t45 = $t44;
if ($t45) { break 2; }
} while (false);
$l11 = 1051705;
break 6;
} while (false);
$t46 = F21::run($l11, 1057097, 14);
$t47 = $t46;
if ($t47) { break 2; }
} while (false);
$l11 = 1051694;
break 4;
} while (false);
$l8 = 7;
do {
do {
do {
$t48 = F66::run($l1, 1241008);
$t49 = (($t48 & 1) === 0);
if ($t49) { break 1; }
$l11 = 1088648;
break 2;
} while (false);
$l12 = 0;
do {
$t50 = F66::run($l1, 1240912);
$t51 = (($t50 & 1) === 0);
if ($t51) { break 1; }
$l11 = 1088669;
$l8 = 8;
$l5 = 8;
break 3;
} while (false);
do {
$t52 = F66::run($l1, 1240864);
$t53 = (($t52 & 1) === 0);
if ($t53) { break 1; }
$l11 = 1088640;
break 2;
} while (false);
do {
$t54 = F66::run($l1, 1240744);
$t55 = (($t54 & 1) === 0);
if ($t55) { break 1; }
$l11 = 1097345;
$l5 = 0;
$l8 = 6;
break 3;
} while (false);
$t56 = __loadI64($l1 + 16);
$l8 = $t56;
__storeI64($l4 + 184, $l8);
$t57 = __loadI64($l1 + 8);
__storeI64($l4 + 176, $t57);
$t58 = __loadI64($l1);
__storeI64($l4 + 168, $t58);
do {
do {
$t59 = ($l8 > 0);
if ($t59) { break 1; }
$t60 = ($l8 !== -5764607523034234880);
if ($t60) { break 2; }
} while (false);
F73::run(($l4 + 168) & 0xFFFFFFFF);
$t61 = __loadI64($l4 + 184);
$l8 = $t61;
} while (false);
$t62 = __loadI64($l4 + 176);
$l9 = $t62;
$t63 = __loadI32($l4 + 172);
$l10 = $t63;
$t64 = __loadI32($l4 + 168);
$l11 = $t64;
break 5;
} while (false);
$l12 = 1;
$l5 = 7;
} while (false);
F67::run(($l4 + 96) & 0xFFFFFFFF, $l1, $l8, $l6);
__storeI64($l4 + 376, 0);
__storeI64($l4 + 368, $l5);
__storeI32($l4 + 364, 0);
__storeI32($l4 + 360, $l11);
$t65 = __loadI64($l4 + 112);
$l8 = $t65;
__storeI64($l4 + 352, $l8);
$t66 = __loadI64($l4 + 104);
$l5 = $t66;
__storeI64($l4 + 344, $l5);
$t67 = __loadI64($l4 + 96);
__storeI64($l4 + 336, $t67);
do {
do {
do {
do {
do {
$t68 = F66::run(($l4 + 336) & 0xFFFFFFFF, 1240648);
$t69 = (($t68 & 1) === 0);
if ($t69) { break 1; }
F67::run($l4, ($l4 + 336) & 0xFFFFFFFF, 12, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5);
$l10 = $l2 & 1;
$l9 = ($l10) ? 5 : 4;
$l10 = ($l10) ? 1051657 : 1051826;
$t70 = __loadI64($l4 + 16);
$l8 = $t70;
$t71 = __loadI64($l4 + 8);
$l5 = $t71;
$t72 = __loadI32($l4 + 4);
$l2 = $t72;
$t73 = __loadI32($l4);
$l13 = $t73;
$t74 = __loadI64($l4 + 352);
$t75 = ($t74 >= 1);
if ($t75) { break 2; }
break 3;
} while (false);
do {
$t76 = F66::run(($l4 + 336) & 0xFFFFFFFF, 1240960);
$t77 = (($t76 & 1) === 0);
if ($t77) { break 1; }
F67::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 10, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5);
$l10 = $l2 & 1;
$l9 = ($l10) ? 4 : 5;
$l10 = ($l10) ? 1051826 : 1051657;
$t78 = __loadI64($l4 + 40);
$l8 = $t78;
$t79 = __loadI64($l4 + 32);
$l5 = $t79;
$t80 = __loadI32($l4 + 28);
$l2 = $t80;
$t81 = __loadI32($l4 + 24);
$l13 = $t81;
$t82 = __loadI64($l4 + 352);
$t83 = ($t82 >= 1);
if ($t83) { break 2; }
break 3;
} while (false);
do {
$t84 = F66::run(($l4 + 336) & 0xFFFFFFFF, 1241104);
$t85 = (($t84 & 1) === 0);
if ($t85) { break 1; }
F67::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 11, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5);
$l10 = 1054172;
$l9 = 3;
$t86 = __loadI64($l4 + 64);
$l8 = $t86;
$t87 = __loadI64($l4 + 56);
$l5 = $t87;
$t88 = __loadI32($l4 + 52);
$l2 = $t88;
$t89 = __loadI32($l4 + 48);
$l13 = $t89;
$t90 = __loadI64($l4 + 352);
$t91 = ($t90 >= 1);
if ($t91) { break 2; }
break 3;
} while (false);
do {
$t92 = F66::run(($l4 + 336) & 0xFFFFFFFF, 1240984);
$t93 = $t92 & 1;
if ($t93) { break 1; }
do {
$t94 = ($l8 < 1);
if ($t94) { break 1; }
F64::run(($l4 + 336) & 0xFFFFFFFF);
} while (false);
$t95 = __loadI64($l1 + 16);
$l8 = $t95;
__storeI64($l4 + 160, $l8);
$t96 = __loadI64($l1 + 8);
__storeI64($l4 + 152, $t96);
$t97 = __loadI64($l1);
__storeI64($l4 + 144, $t97);
$t98 = ($l8 > 0);
if ($t98) { break 4; }
$t99 = ($l8 === -5764607523034234880);
if ($t99) { break 4; }
break 5;
} while (false);
F67::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 9, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5);
$l10 = 1055137;
$l9 = 6;
$t100 = __loadI64($l4 + 88);
$l8 = $t100;
$t101 = __loadI64($l4 + 80);
$l5 = $t101;
$t102 = __loadI32($l4 + 76);
$l2 = $t102;
$t103 = __loadI32($l4 + 72);
$l13 = $t103;
$t104 = __loadI64($l4 + 352);
$t105 = ($t104 < 1);
if ($t105) { break 2; }
} while (false);
F64::run(($l4 + 336) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l9);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l10);
__storeI32($l4 + 288, $l13);
__storeI32($l4 + 292, $l2);
__storeI64($l4 + 296, $l5);
__storeI64($l4 + 304, $l8);
do {
$t106 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5) === 0);
if ($t106) { break 1; }
do {
$t107 = ($l12 === 0);
if ($t107) { break 1; }
$t108 = F21::run($l11, 1088640, 7);
$t109 = ($t108 === 0);
if ($t109) { break 2; }
} while (false);
do {
$t110 = ($l8 < 1);
if ($t110) { break 1; }
F64::run(($l4 + 288) & 0xFFFFFFFF);
} while (false);
$t111 = __loadI64($l1 + 16);
$l8 = $t111;
__storeI64($l4 + 136, $l8);
$t112 = __loadI64($l1 + 8);
__storeI64($l4 + 128, $t112);
$t113 = __loadI64($l1);
__storeI64($l4 + 120, $t113);
do {
do {
$t114 = ($l8 > 0);
if ($t114) { break 1; }
$t115 = ($l8 !== -5764607523034234880);
if ($t115) { break 2; }
} while (false);
F73::run(($l4 + 120) & 0xFFFFFFFF);
$t116 = __loadI64($l4 + 136);
$l8 = $t116;
} while (false);
$t117 = __loadI64($l4 + 128);
$l9 = $t117;
$t118 = __loadI32($l4 + 124);
$l10 = $t118;
$t119 = __loadI32($l4 + 120);
$l11 = $t119;
break 6;
} while (false);
do {
$t120 = (($l3 & 255) === 0);
if ($t120) { break 1; }
$t121 = __loadI64($l4 + 328);
$l5 = $t121;
__storeI64($l4 + 280, $l5);
$t122 = __loadI64($l4 + 320);
$l9 = $t122;
__storeI64($l4 + 272, $l9);
$t123 = __loadI64($l4 + 312);
__storeI64($l4 + 264, $t123);
$l1 = 0;
do {
do {
$l9 = __add64(((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l9), -3);
$t124 = __ltu64(2, $l9);
if ($t124) { break 1; }
do {
do {
do {
$t125 = ($l9 & 0xFFFFFFFF);
if ($t125 === 0) { break 3; } elseif ($t125 === 1) { break 1; } elseif ($t125 === 2) { break 2; } else { break 3; }
} while (false);
$t126 = __loadI32($l4 + 264);
$t127 = __loadI32(((($l5 < -6917529027641081856)) ? (($l4 + 264) & 0xFFFFFFFF) : $t126));
$t128 = ($t127 !== 1952867692);
if ($t128) { break 3; }
$l9 = 3;
$l1 = 1054172;
$t129 = ($l5 < 1);
if ($t129) { break 4; }
F64::run(($l4 + 312) & 0xFFFFFFFF);
break 4;
} while (false);
$t130 = __loadI32($l4 + 264);
$t131 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 264) & 0xFFFFFFFF) : $t130, 1051657, 5);
$t132 = $t131;
if ($t132) { break 2; }
$l9 = 6;
$l1 = 1055137;
$t133 = ($l5 < 1);
if ($t133) { break 3; }
F64::run(($l4 + 312) & 0xFFFFFFFF);
break 3;
} while (false);
$t134 = __loadI32($l4 + 264);
$t135 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 264) & 0xFFFFFFFF) : $t134, 1054172, 3);
$l1 = (int)(($t135 === 0));
} while (false);
do {
$t136 = ($l5 < 1);
if ($t136) { break 1; }
F64::run(($l4 + 312) & 0xFFFFFFFF);
} while (false);
do {
$t137 = ($l1 === 0);
if ($t137) { break 1; }
$l1 = (int)((($l3 & 255) === 1));
$l9 = ($l1) ? 5 : 4;
$l1 = ($l1) ? 1051657 : 1051826;
break 2;
} while (false);
$l1 = (int)((($l3 & 255) === 1));
$l9 = ($l1) ? 4 : 5;
$l1 = ($l1) ? 1051826 : 1051657;
} while (false);
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l9);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l1);
} while (false);
__storeI64($l4 + 244, 0);
__storeI32($l4 + 240, 1097345);
__storeI64($l4 + 252, 0);
__storeI32($l4 + 260, 0);
F193::run(($l4 + 360) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
F193::run(($l4 + 312) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
F193::run(($l4 + 288) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
do {
$t138 = ($l8 < 1);
if ($t138) { break 1; }
F64::run(($l4 + 288) & 0xFFFFFFFF);
} while (false);
$t139 = __loadI64($l4 + 256);
$l8 = $t139;
$t140 = __loadI64($l4 + 248);
$l9 = $t140;
$t141 = __loadI32($l4 + 244);
$l10 = $t141;
$t142 = __loadI32($l4 + 240);
$l11 = $t142;
break 5;
} while (false);
F73::run(($l4 + 144) & 0xFFFFFFFF);
$t143 = __loadI64($l4 + 160);
$l8 = $t143;
} while (false);
$t144 = __loadI64($l4 + 152);
$l9 = $t144;
$t145 = __loadI32($l4 + 148);
$l10 = $t145;
$t146 = __loadI32($l4 + 144);
$l11 = $t146;
break 3;
} while (false);
$l8 = 0;
$l10 = 0;
break 2;
} while (false);
$l11 = 1056482;
} while (false);
__storeI32($l0, $l11);
__storeI32($l0 + 4, $l10);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l4 + 384) & 0xFFFFFFFF;
}
}
