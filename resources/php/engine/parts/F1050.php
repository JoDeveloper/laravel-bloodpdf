<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1050 {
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
$l4 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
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
__storeI64($l4 + 240, $l8);
$t4 = __loadI64($l1 + 8);
__storeI64($l4 + 232, $t4);
$t5 = __loadI64($l1);
__storeI64($l4 + 224, $t5);
do {
do {
$t6 = ($l8 > 0);
if ($t6) { break 1; }
$t7 = ($l8 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F179::run(($l4 + 224) & 0xFFFFFFFF);
$t8 = __loadI64($l4 + 240);
$l8 = $t8;
} while (false);
$t9 = __loadI64($l4 + 232);
$l9 = $t9;
$t10 = __loadI32($l4 + 228);
$l10 = $t10;
$t11 = __loadI32($l4 + 224);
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
__storeI64($l4 + 552, 0);
__storeI64($l4 + 544, 86);
$l10 = 0;
__storeI32($l4 + 540, 0);
__storeI32($l4 + 536, 290632);
$l9 = 6;
$l11 = 264658;
do {
do {
do {
do {
do {
$t13 = F58::run(($l4 + 536) & 0xFFFFFFFF, $l1);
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
__storeI64($l4 + 528, 0);
__storeI64($l4 + 520, 7);
__storeI32($l4 + 516, 0);
__storeI32($l4 + 512, 301538);
$t16 = F165::run($l1, ($l4 + 512) & 0xFFFFFFFF);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, 97);
__storeI32($l4 + 492, 0);
__storeI32($l4 + 488, 282693);
do {
do {
do {
do {
$t18 = F58::run(($l4 + 488) & 0xFFFFFFFF, $l1);
$t19 = $t18;
if ($t19 === 0) { break 1; } elseif ($t19 === 1) { break 2; } elseif ($t19 === 2) { break 3; } elseif ($t19 === 3) { break 4; } else { break 5; }
} while (false);
$l1 = $l2 & 1;
$l9 = ($l1) ? 23 : 22;
$l11 = ($l1) ? 265137 : 265188;
break 13;
} while (false);
$l1 = $l2 & 1;
$l9 = ($l1) ? 22 : 23;
$l11 = ($l1) ? 265188 : 265137;
break 12;
} while (false);
$l1 = $l2 & 1;
$l9 = ($l1) ? 26 : 25;
$l11 = ($l1) ? 265161 : 265211;
break 11;
} while (false);
$l1 = $l2 & 1;
$l9 = ($l1) ? 25 : 26;
$l11 = ($l1) ? 265211 : 265161;
break 10;
} while (false);
__storeI64($l4 + 480, 0);
__storeI64($l4 + 472, 6);
__storeI32($l4 + 468, 0);
__storeI32($l4 + 464, 270572);
do {
$t20 = F210::run($l1, ($l4 + 464) & 0xFFFFFFFF);
$t21 = $t20 & 1;
if ($t21) { break 1; }
__storeI64($l4 + 456, 0);
__storeI64($l4 + 448, 5);
__storeI32($l4 + 444, 0);
__storeI32($l4 + 440, 268679);
$t22 = F210::run($l1, ($l4 + 440) & 0xFFFFFFFF);
$t23 = $t22 & 1;
if ($t23) { break 1; }
$t24 = __loadI64($l1 + 16);
$l8 = $t24;
__storeI64($l4 + 216, $l8);
$t25 = __loadI64($l1 + 8);
__storeI64($l4 + 208, $t25);
$t26 = __loadI64($l1);
__storeI64($l4 + 200, $t26);
do {
do {
$t27 = ($l8 > 0);
if ($t27) { break 1; }
$t28 = ($l8 !== -5764607523034234880);
if ($t28) { break 2; }
} while (false);
F179::run(($l4 + 200) & 0xFFFFFFFF);
$t29 = __loadI64($l4 + 216);
$l8 = $t29;
} while (false);
$t30 = __loadI64($l4 + 208);
$l9 = $t30;
$t31 = __loadI32($l4 + 204);
$l10 = $t31;
$t32 = __loadI32($l4 + 200);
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
$t36 = F20::run($l11, 269695, 11);
$t37 = $t36;
if ($t37) { break 10; }
$l8 = 0;
$l9 = 5;
$l10 = 0;
break 12;
} while (false);
$t38 = F20::run($l11, 269664, 10);
$t39 = $t38;
if ($t39) { break 9; }
$l8 = 0;
$l9 = 6;
$l10 = 0;
$l11 = 264658;
break 12;
} while (false);
$l8 = 0;
$l9 = 9;
$l10 = 0;
$t40 = F20::run($l11, 269691, 15);
$t41 = $t40;
if ($t41) { break 2; }
} while (false);
$l11 = 269070;
break 10;
} while (false);
$t42 = F20::run($l11, 269675, 15);
$t43 = $t42;
if ($t43) { break 6; }
} while (false);
$l11 = 268993;
break 8;
} while (false);
$l8 = 0;
$l9 = 10;
$l10 = 0;
$t44 = F20::run($l11, 269660, 14);
$t45 = $t44;
if ($t45) { break 2; }
} while (false);
$l11 = 264642;
break 6;
} while (false);
$t46 = F20::run($l11, 269645, 14);
$t47 = $t46;
if ($t47) { break 2; }
} while (false);
$l11 = 264631;
break 4;
} while (false);
__storeI64($l4 + 432, 0);
$l8 = 7;
__storeI64($l4 + 424, 7);
__storeI32($l4 + 420, 0);
$l11 = 301546;
__storeI32($l4 + 416, 301546);
$l10 = 1;
$l5 = 7;
do {
do {
do {
$t48 = F165::run($l1, ($l4 + 416) & 0xFFFFFFFF);
$t49 = $t48 & 1;
if ($t49) { break 1; }
__storeI64($l4 + 408, 0);
$l8 = 8;
__storeI64($l4 + 400, 8);
__storeI32($l4 + 396, 0);
$l11 = 301563;
__storeI32($l4 + 392, 301563);
$l10 = 0;
$l5 = 8;
$t50 = F165::run($l1, ($l4 + 392) & 0xFFFFFFFF);
$t51 = $t50 & 1;
if ($t51) { break 1; }
__storeI64($l4 + 384, 0);
$l8 = 7;
__storeI64($l4 + 376, 7);
__storeI32($l4 + 372, 0);
$l11 = 301538;
__storeI32($l4 + 368, 301538);
$l10 = 1;
$l5 = 7;
$t52 = F165::run($l1, ($l4 + 368) & 0xFFFFFFFF);
$t53 = $t52 & 1;
if ($t53) { break 1; }
__storeI64($l4 + 360, 0);
$l8 = 6;
__storeI64($l4 + 352, 6);
__storeI32($l4 + 348, 0);
__storeI32($l4 + 344, 301531);
$l11 = 309776;
$l10 = 0;
$l5 = 0;
$t54 = F165::run($l1, ($l4 + 344) & 0xFFFFFFFF);
$t55 = $t54 & 1;
if ($t55) { break 1; }
$t56 = __loadI64($l1 + 16);
$l8 = $t56;
__storeI64($l4 + 192, $l8);
$t57 = __loadI64($l1 + 8);
__storeI64($l4 + 184, $t57);
$t58 = __loadI64($l1);
__storeI64($l4 + 176, $t58);
$t59 = ($l8 > 0);
if ($t59) { break 2; }
$t60 = ($l8 === -5764607523034234880);
if ($t60) { break 2; }
break 3;
} while (false);
F78::run(($l4 + 104) & 0xFFFFFFFF, $l1, $l8, $l6);
__storeI64($l4 + 696, 0);
__storeI64($l4 + 688, $l5);
__storeI32($l4 + 684, 0);
__storeI32($l4 + 680, $l11);
__storeI64($l4 + 336, 0);
__storeI64($l4 + 328, 12);
__storeI32($l4 + 324, 0);
__storeI32($l4 + 320, 263726);
$t61 = __loadI64($l4 + 120);
$l8 = $t61;
__storeI64($l4 + 672, $l8);
$t62 = __loadI64($l4 + 112);
$l5 = $t62;
__storeI64($l4 + 664, $l5);
$t63 = __loadI64($l4 + 104);
__storeI64($l4 + 656, $t63);
do {
do {
do {
do {
do {
do {
$t64 = F165::run(($l4 + 656) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
$t65 = $t64 & 1;
if ($t65) { break 1; }
__storeI64($l4 + 312, 0);
__storeI64($l4 + 304, 10);
__storeI32($l4 + 300, 0);
__storeI32($l4 + 296, 271670);
$t66 = F165::run(($l4 + 656) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF);
$t67 = $t66 & 1;
if ($t67) { break 2; }
__storeI64($l4 + 288, 0);
__storeI64($l4 + 280, 11);
__storeI32($l4 + 276, 0);
__storeI32($l4 + 272, 263686);
do {
do {
$t68 = F165::run(($l4 + 656) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
$t69 = $t68 & 1;
if ($t69) { break 1; }
__storeI64($l4 + 264, 0);
__storeI64($l4 + 256, 9);
__storeI32($l4 + 252, 0);
__storeI32($l4 + 248, 271660);
$t70 = F165::run(($l4 + 656) & 0xFFFFFFFF, ($l4 + 248) & 0xFFFFFFFF);
$t71 = (($t70 & 1) === 0);
if ($t71) { break 2; }
F78::run(($l4 + 80) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF, 9, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5);
$l2 = 267791;
$l9 = 6;
$t72 = __loadI64($l4 + 96);
$l8 = $t72;
$t73 = __loadI64($l4 + 88);
$l5 = $t73;
$t74 = __loadI32($l4 + 84);
$l12 = $t74;
$t75 = __loadI32($l4 + 80);
$l13 = $t75;
$t76 = __loadI64($l4 + 672);
$t77 = ($t76 >= 1);
if ($t77) { break 5; }
break 6;
} while (false);
F78::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF, 11, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5);
$l2 = 266919;
$l9 = 3;
$t78 = __loadI64($l4 + 72);
$l8 = $t78;
$t79 = __loadI64($l4 + 64);
$l5 = $t79;
$t80 = __loadI32($l4 + 60);
$l12 = $t80;
$t81 = __loadI32($l4 + 56);
$l13 = $t81;
$t82 = __loadI64($l4 + 672);
$t83 = ($t82 >= 1);
if ($t83) { break 4; }
break 5;
} while (false);
do {
$t84 = ($l8 < 1);
if ($t84) { break 1; }
F61::run(($l4 + 656) & 0xFFFFFFFF);
} while (false);
$t85 = __loadI64($l1 + 16);
$l8 = $t85;
__storeI64($l4 + 168, $l8);
$t86 = __loadI64($l1 + 8);
__storeI64($l4 + 160, $t86);
$t87 = __loadI64($l1);
__storeI64($l4 + 152, $t87);
$t88 = ($l8 > 0);
if ($t88) { break 5; }
$t89 = ($l8 === -5764607523034234880);
if ($t89) { break 5; }
break 6;
} while (false);
F78::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF, 12, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5);
$l2 = $l2 & 1;
$l9 = ($l2) ? 5 : 4;
$l2 = ($l2) ? 264594 : 264762;
$t90 = __loadI64($l4 + 24);
$l8 = $t90;
$t91 = __loadI64($l4 + 16);
$l5 = $t91;
$t92 = __loadI32($l4 + 12);
$l12 = $t92;
$t93 = __loadI32($l4 + 8);
$l13 = $t93;
$t94 = __loadI64($l4 + 672);
$t95 = ($t94 < 1);
if ($t95) { break 3; }
break 2;
} while (false);
F78::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF, 10, (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5);
$l2 = $l2 & 1;
$l9 = ($l2) ? 4 : 5;
$l2 = ($l2) ? 264762 : 264594;
$t96 = __loadI64($l4 + 48);
$l8 = $t96;
$t97 = __loadI64($l4 + 40);
$l5 = $t97;
$t98 = __loadI32($l4 + 36);
$l12 = $t98;
$t99 = __loadI32($l4 + 32);
$l13 = $t99;
$t100 = __loadI64($l4 + 672);
$t101 = ($t100 < 1);
if ($t101) { break 2; }
} while (false);
F61::run(($l4 + 656) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 648, 0);
__storeI64($l4 + 640, $l9);
__storeI32($l4 + 636, 0);
__storeI32($l4 + 632, $l2);
__storeI32($l4 + 608, $l13);
__storeI32($l4 + 612, $l12);
__storeI64($l4 + 616, $l5);
__storeI64($l4 + 624, $l8);
do {
$t102 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l5) === 0);
if ($t102) { break 1; }
do {
$t103 = ($l10 === 0);
if ($t103) { break 1; }
$t104 = F20::run($l11, 301538, 7);
$t105 = ($t104 === 0);
if ($t105) { break 2; }
} while (false);
do {
$t106 = ($l8 < 1);
if ($t106) { break 1; }
F61::run(($l4 + 608) & 0xFFFFFFFF);
} while (false);
$t107 = __loadI64($l1 + 16);
$l8 = $t107;
__storeI64($l4 + 144, $l8);
$t108 = __loadI64($l1 + 8);
__storeI64($l4 + 136, $t108);
$t109 = __loadI64($l1);
__storeI64($l4 + 128, $t109);
do {
do {
$t110 = ($l8 > 0);
if ($t110) { break 1; }
$t111 = ($l8 !== -5764607523034234880);
if ($t111) { break 2; }
} while (false);
F179::run(($l4 + 128) & 0xFFFFFFFF);
$t112 = __loadI64($l4 + 144);
$l8 = $t112;
} while (false);
$t113 = __loadI64($l4 + 136);
$l9 = $t113;
$t114 = __loadI32($l4 + 132);
$l10 = $t114;
$t115 = __loadI32($l4 + 128);
$l11 = $t115;
break 8;
} while (false);
do {
$t116 = (($l3 & 255) === 0);
if ($t116) { break 1; }
$t117 = __loadI64($l4 + 648);
$l5 = $t117;
__storeI64($l4 + 600, $l5);
$t118 = __loadI64($l4 + 640);
$l9 = $t118;
__storeI64($l4 + 592, $l9);
$t119 = __loadI64($l4 + 632);
__storeI64($l4 + 584, $t119);
$l1 = 0;
do {
do {
$l9 = __add64(((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l9), -3);
$t120 = __ltu64(2, $l9);
if ($t120) { break 1; }
do {
do {
do {
$t121 = ($l9 & 0xFFFFFFFF);
if ($t121 === 0) { break 3; } elseif ($t121 === 1) { break 1; } elseif ($t121 === 2) { break 2; } else { break 3; }
} while (false);
$t122 = __loadI32($l4 + 584);
$t123 = __loadI32(((($l5 < -6917529027641081856)) ? (($l4 + 584) & 0xFFFFFFFF) : $t122));
$t124 = ($t123 !== 1952867692);
if ($t124) { break 3; }
$l9 = 3;
$l1 = 266919;
$t125 = ($l5 < 1);
if ($t125) { break 4; }
F61::run(($l4 + 632) & 0xFFFFFFFF);
break 4;
} while (false);
$t126 = __loadI32($l4 + 584);
$t127 = F20::run((($l5 < -6917529027641081856)) ? (($l4 + 584) & 0xFFFFFFFF) : $t126, 264594, 5);
$t128 = $t127;
if ($t128) { break 2; }
$l9 = 6;
$l1 = 267791;
$t129 = ($l5 < 1);
if ($t129) { break 3; }
F61::run(($l4 + 632) & 0xFFFFFFFF);
break 3;
} while (false);
$t130 = __loadI32($l4 + 584);
$t131 = F20::run((($l5 < -6917529027641081856)) ? (($l4 + 584) & 0xFFFFFFFF) : $t130, 266919, 3);
$l1 = (int)(($t131 === 0));
} while (false);
do {
$t132 = ($l5 < 1);
if ($t132) { break 1; }
F61::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
do {
$t133 = ($l1 === 0);
if ($t133) { break 1; }
$l1 = (int)((($l3 & 255) === 1));
$l9 = ($l1) ? 5 : 4;
$l1 = ($l1) ? 264594 : 264762;
break 2;
} while (false);
$l1 = (int)((($l3 & 255) === 1));
$l9 = ($l1) ? 4 : 5;
$l1 = ($l1) ? 264762 : 264594;
} while (false);
__storeI64($l4 + 648, 0);
__storeI64($l4 + 640, $l9);
__storeI32($l4 + 636, 0);
__storeI32($l4 + 632, $l1);
} while (false);
__storeI64($l4 + 564, 0);
__storeI32($l4 + 560, 309776);
__storeI64($l4 + 572, 0);
__storeI32($l4 + 580, 0);
F300::run(($l4 + 680) & 0xFFFFFFFF, ($l4 + 560) & 0xFFFFFFFF);
F300::run(($l4 + 632) & 0xFFFFFFFF, ($l4 + 560) & 0xFFFFFFFF);
F300::run(($l4 + 608) & 0xFFFFFFFF, ($l4 + 560) & 0xFFFFFFFF);
do {
$t134 = ($l8 < 1);
if ($t134) { break 1; }
F61::run(($l4 + 608) & 0xFFFFFFFF);
} while (false);
$t135 = __loadI64($l4 + 576);
$l8 = $t135;
$t136 = __loadI64($l4 + 568);
$l9 = $t136;
$t137 = __loadI32($l4 + 564);
$l10 = $t137;
$t138 = __loadI32($l4 + 560);
$l11 = $t138;
break 7;
} while (false);
F179::run(($l4 + 152) & 0xFFFFFFFF);
$t139 = __loadI64($l4 + 168);
$l8 = $t139;
} while (false);
$t140 = __loadI64($l4 + 160);
$l9 = $t140;
$t141 = __loadI32($l4 + 156);
$l10 = $t141;
$t142 = __loadI32($l4 + 152);
$l11 = $t142;
break 5;
} while (false);
F179::run(($l4 + 176) & 0xFFFFFFFF);
$t143 = __loadI64($l4 + 192);
$l8 = $t143;
} while (false);
$t144 = __loadI64($l4 + 184);
$l9 = $t144;
$t145 = __loadI32($l4 + 180);
$l10 = $t145;
$t146 = __loadI32($l4 + 176);
$l11 = $t146;
break 3;
} while (false);
$l8 = 0;
$l10 = 0;
break 2;
} while (false);
$l11 = 269094;
} while (false);
__storeI32($l0, $l11);
__storeI32($l0 + 4, $l10);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l4 + 704) & 0xFFFFFFFF;
}
}
