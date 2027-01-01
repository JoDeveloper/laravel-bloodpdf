<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2459 {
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
$l5 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 312, 0);
__storeI3216($l5 + 494, 0);
__storeI64($l5 + 320, 0);
__storeI64($l5 + 328, 0);
__storeI64($l5 + 336, 0);
__storeI64($l5 + 408, 0);
__storeI64($l5 + 400, 411);
__storeI32($l5 + 396, 0);
__storeI32($l5 + 392, 1073938);
do {
$t0 = F63::run(($l5 + 392) & 0xFFFFFFFF, $l1);
$l6 = $t0;
$t1 = (__s32($l6) <= __s32(4294967295));
if ($t1) { break 1; }
do {
$t2 = __loadI328U($l0 + 491);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = F386::run(1239976, $l1);
$t5 = $t4 & 1;
if ($t5) { break 2; }
} while (false);
do {
$t6 = __loadI328U($l0 + 478);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = ($l6 > 22);
if ($t8) { break 1; }
$t9 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 6537216;
if ($t9) { break 2; }
} while (false);
F65::run(($l5 + 240) & 0xFFFFFFFF, $l2);
$t10 = __loadI64($l5 + 256);
__storeI64($l5 + 568, $t10);
$t11 = __loadI64($l5 + 248);
__storeI64($l5 + 560, $t11);
$t12 = __loadI64($l5 + 240);
__storeI64($l5 + 552, $t12);
F1706::run(($l5 + 216) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$l2 = 0;
__storeI32($l5 + 532, 0);
$t13 = __loadI64($l5 + 232);
$l7 = $t13;
__storeI64($l5 + 544, $l7);
$t14 = __loadI64($l5 + 224);
$l8 = $t14;
__storeI64($l5 + 536, $l8);
$t15 = __loadI32($l5 + 216);
$l1 = $t15;
__storeI32($l5 + 528, $l1);
do {
do {
do {
$l9 = (int)(($l7 < -6917529027641081856));
$l8 = __add64((($l9) ? ((__shru64($l7, 56)) & 31) : $l8), -4);
$t16 = __ltu64(3, $l8);
if ($t16) { break 1; }
$l9 = ($l9) ? (($l5 + 528) & 0xFFFFFFFF) : $l1;
$l1 = 0;
$l10 = 0;
do {
do {
do {
$t17 = ($l8 & 0xFFFFFFFF);
if ($t17 === 0) { break 3; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 6; } elseif ($t17 === 3) { break 1; } else { break 3; }
} while (false);
do {
$t18 = F21::run($l9, 1051369, 7);
$t19 = $t18;
if ($t19) { break 1; }
do {
$t20 = ($l7 < 1);
if ($t20) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t21 = __loadI64($l5 + 568);
$t22 = ($t21 < 1);
if ($t22) { break 7; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 7;
} while (false);
$t23 = F21::run($l9, 1055786, 7);
$l1 = (int)(($t23 === 0));
$l10 = $l1;
break 5;
} while (false);
$t24 = F21::run($l9, 1051849, 5);
$l1 = (int)(($t24 === 0));
break 3;
} while (false);
$t25 = __loadI32($l9);
$l2 = (int)(($t25 === 1701736302));
} while (false);
$l1 = 0;
} while (false);
$l10 = 0;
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
$l9 = ($l6 + 4294967270) & 0xFFFFFFFF;
$t26 = ($l9 > 8);
if ($t26) { break 1; }
$t27 = ((1 << ($l9 & 31)) & 0xFFFFFFFF) & 505;
if ($t27) { break 2; }
} while (false);
$t28 = ((($l6 + 4294967285) & 0xFFFFFFFF) >= 3);
if ($t28) { break 5; }
do {
$t29 = ($l7 < 1);
if ($t29) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t30 = ($l6 !== 11);
if ($t30) { break 3; }
$t31 = ($l1 === 0);
if ($t31) { break 2; }
$l7 = 4607182418800017408;
$t32 = __loadI64($l5 + 568);
$t33 = ($t32 < 1);
if ($t33) { break 56; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 56;
} while (false);
do {
$t34 = ($l7 < 1);
if ($t34) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
$t35 = ((($l1 | $l2) & 1) === 0);
if ($t35) { break 1; }
do {
$t36 = __loadI64($l5 + 568);
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 508, 0);
__storeI32($l5 + 504, 1097345);
__storeI64($l5 + 516, 0);
__storeI32($l5 + 524, 0);
break 59;
} while (false);
F2465::run(($l5 + 496) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$t38 = __loadI64($l5 + 568);
$t39 = ($t38 > 0);
if ($t39) { break 5; }
break 57;
} while (false);
F2023::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$t40 = __loadI64($l5 + 16);
$l7 = $t40;
$t41 = __loadI64($l5 + 8);
$l8 = $t41;
$t42 = __loadI64($l5 + 568);
$t43 = ($t42 < 1);
if ($t43) { break 2; }
break 52;
} while (false);
$t44 = $l10;
if ($t44) { break 50; }
do {
$t45 = $l1;
if ($t45) { break 1; }
F2023::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$t46 = __loadI64($l5 + 32);
$l7 = $t46;
$t47 = __loadI64($l5 + 24);
$l8 = $t47;
$t48 = __loadI64($l5 + 568);
$t49 = ($t48 >= 1);
if ($t49) { break 52; }
$t50 = ($l8 === 1);
if ($t50) { break 53; }
break 58;
} while (false);
$t51 = __loadI64($l5 + 568);
$t52 = ($t51 < 1);
if ($t52) { break 57; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 57;
} while (false);
$t53 = ($l8 !== 1);
if ($t53) { break 56; }
break 52;
} while (false);
$t54 = ((($l6 + 4294967293) & 0xFFFFFFFF) < 2);
if ($t54) { break 47; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t55 = ((($l6 + 4294967275) & 0xFFFFFFFF) >= 2);
if ($t55) { break 1; }
do {
$t56 = ($l7 < 1);
if ($t56) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t57 = ($l10 === 0);
if ($t57) { break 2; }
$l4 = 0.0;
$t58 = __loadI64($l5 + 568);
$t59 = ($t58 < 1);
if ($t59) { break 3; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 3;
} while (false);
$t60 = $l6;
if ($t60 === 0) { break 5; } elseif ($t60 === 1) { break 6; } elseif ($t60 === 2) { break 7; } elseif ($t60 === 3) { break 24; } elseif ($t60 === 4) { break 24; } elseif ($t60 === 5) { break 8; } elseif ($t60 === 6) { break 9; } elseif ($t60 === 7) { break 10; } elseif ($t60 === 8) { break 11; } elseif ($t60 === 9) { break 12; } elseif ($t60 === 10) { break 13; } elseif ($t60 === 11) { break 24; } elseif ($t60 === 12) { break 24; } elseif ($t60 === 13) { break 24; } elseif ($t60 === 14) { break 14; } elseif ($t60 === 15) { break 15; } elseif ($t60 === 16) { break 3; } elseif ($t60 === 17) { break 16; } elseif ($t60 === 18) { break 17; } elseif ($t60 === 19) { break 4; } elseif ($t60 === 20) { break 18; } elseif ($t60 === 21) { break 24; } elseif ($t60 === 22) { break 24; } elseif ($t60 === 23) { break 19; } elseif ($t60 === 24) { break 20; } elseif ($t60 === 25) { break 21; } elseif ($t60 === 26) { break 24; } elseif ($t60 === 27) { break 22; } elseif ($t60 === 28) { break 23; } else { break 24; }
} while (false);
do {
$t61 = ($l1 === 0);
if ($t61) { break 1; }
$t62 = __loadI64($l5 + 568);
$t63 = ($t62 < 1);
if ($t63) { break 79; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 79;
} while (false);
$t64 = __loadF64($l0 + 440);
$l3 = $t64;
F1949::run(($l5 + 104) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $l3, $l4);
$t65 = __loadI64($l5 + 112);
$l7 = $t65;
$t66 = __loadI64($l5 + 104);
$l8 = $t66;
do {
$t67 = __loadI64($l5 + 568);
$t68 = ($t67 < 1);
if ($t68) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l4 = (($l8 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l7))[1]);
} while (false);
do {
$t69 = ($l6 !== 21);
if ($t69) { break 1; }
__storeF64($l0 + 448, $l4);
break 78;
} while (false);
__storeF64($l0 + 456, $l4);
break 77;
} while (false);
$t70 = $l10;
if ($t70) { break 45; }
do {
do {
do {
do {
do {
do {
do {
$t71 = $l1;
if ($t71) { break 1; }
$t72 = F63::run(1239808, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t72;
do {
$t73 = __loadI64($l5 + 544);
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t75 = $l1;
if ($t75 === 0) { break 3; } elseif ($t75 === 1) { break 4; } elseif ($t75 === 2) { break 5; } elseif ($t75 === 3) { break 6; } else { break 2; }
} while (false);
do {
$t76 = ($l7 < 1);
if ($t76) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t77 = __loadI64($l5 + 568);
$t78 = ($t77 < 1);
if ($t78) { break 82; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 82;
} while (false);
$t79 = F2010::run(($l5 + 552) & 0xFFFFFFFF, 400.0);
$l4 = $t79;
do {
$t80 = __loadI64($l5 + 568);
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t82 = F375::run($l4, 100.0, 900.0);
$l4 = $t82;
$l1 = (($l4 != $l4)) ? 0 : (__sat_u32((__fmin((__fmax($l4, (0.0))), (65535.0)))));
break 5;
} while (false);
$l1 = 700;
$t83 = __loadI64($l5 + 568);
$t84 = ($t83 < 1);
if ($t84) { break 4; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 4;
} while (false);
$l1 = 700;
$t85 = __loadI64($l5 + 568);
$t86 = ($t85 < 1);
if ($t86) { break 3; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 3;
} while (false);
$l1 = 400;
$t87 = __loadI64($l5 + 568);
$t88 = ($t87 < 1);
if ($t88) { break 2; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = 300;
$t89 = __loadI64($l5 + 568);
$t90 = ($t89 < 1);
if ($t90) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 472, $l1);
break 76;
} while (false);
$t91 = __loadI64($l5 + 568);
$t92 = ($t91 < 1);
if ($t92) { break 39; }
break 38;
} while (false);
do {
$t93 = ($l7 < 1);
if ($t93) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
$t94 = __loadI64($l5 + 568);
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 486, ($l1 ^ 1) & $l2);
break 74;
} while (false);
do {
$t96 = __loadI64($l5 + 568);
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t98 = $l10;
if ($t98) { break 64; }
break 63;
} while (false);
do {
$t99 = ($l7 < 1);
if ($t99) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t100 = $l10;
if ($t100) { break 61; }
break 60;
} while (false);
do {
$t101 = ($l7 < 1);
if ($t101) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t102 = $l10;
if ($t102) { break 58; }
break 57;
} while (false);
do {
$t103 = __loadI64($l5 + 568);
$t104 = ($t103 < 1);
if ($t104) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t105 = $l10;
if ($t105) { break 55; }
break 54;
} while (false);
do {
$t106 = __loadI64($l5 + 568);
$t107 = ($t106 < 1);
if ($t107) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t108 = $l10;
if ($t108) { break 52; }
break 51;
} while (false);
do {
$t109 = __loadI64($l5 + 568);
$t110 = ($t109 < 1);
if ($t110) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t111 = $l10;
if ($t111) { break 49; }
break 48;
} while (false);
do {
$t112 = ($l7 < 1);
if ($t112) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t113 = ($l10 | $l2) & 1;
if ($t113) { break 46; }
$t114 = $l1;
if ($t114) { break 45; }
$t115 = __loadF64($l0 + 440);
F2463::run(($l5 + 312) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $t115, $l4);
do {
$t116 = __loadI64($l5 + 568);
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t118 = __loadI328U($l5 + 312);
$t119 = $t118;
if ($t119) { break 43; }
$l8 = 0;
$l6 = 0;
$l1 = 0;
$l7 = 0;
break 44;
} while (false);
do {
$t120 = ($l7 < 1);
if ($t120) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t121 = $l10;
if ($t121) { break 41; }
break 40;
} while (false);
do {
$t122 = ($l7 < 1);
if ($t122) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t123 = $l1;
if ($t123) { break 37; }
break 38;
} while (false);
do {
$t124 = ($l7 < 1);
if ($t124) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t125 = $l1;
if ($t125) { break 34; }
break 35;
} while (false);
do {
$t126 = __loadI64($l5 + 568);
$t127 = ($t126 < 1);
if ($t127) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t128 = $l10;
if ($t128) { break 31; }
break 30;
} while (false);
do {
$t129 = __loadI64($l5 + 568);
$t130 = ($t129 < 1);
if ($t130) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t131 = $l10;
if ($t131) { break 28; }
break 27;
} while (false);
$t132 = __loadI64($l5 + 568);
$t133 = ($t132 >= 1);
if ($t133) { break 24; }
break 25;
} while (false);
do {
$t134 = __loadI64($l5 + 568);
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t136 = $l1;
if ($t136) { break 19; }
break 20;
} while (false);
do {
$t137 = __loadI64($l5 + 568);
$t138 = ($t137 < 1);
if ($t138) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t139 = $l1;
if ($t139) { break 14; }
break 15;
} while (false);
do {
$t140 = __loadI64($l5 + 568);
$t141 = ($t140 < 1);
if ($t141) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t142 = $l10;
if ($t142) { break 12; }
break 11;
} while (false);
do {
$t143 = ($l7 < 1);
if ($t143) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t144 = ($l1 | $l2) & 1;
if ($t144) { break 8; }
break 9;
} while (false);
do {
$t145 = ($l7 < 1);
if ($t145) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t146 = $l1;
if ($t146) { break 4; }
break 3;
} while (false);
do {
$t147 = ($l7 < 1);
if ($t147) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t148 = __loadI64($l5 + 568);
$t149 = ($t148 < 1);
if ($t149) { break 55; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 55;
} while (false);
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 52;
} while (false);
$t150 = __loadI64($l5 + 568);
$l7 = $t150;
__storeI64($l5 + 280, $l7);
$t151 = __loadI64($l5 + 560);
__storeI64($l5 + 272, $t151);
$t152 = __loadI64($l5 + 552);
__storeI64($l5 + 264, $t152);
$t153 = ($l7 > 0);
if ($t153) { break 2; }
$t154 = ($l7 === -5764607523034234880);
if ($t154) { break 2; }
break 3;
} while (false);
do {
$t155 = __loadI64($l5 + 568);
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
do {
$t157 = __loadI64($l0 + 368);
$t158 = ($t157 < 1);
if ($t158) { break 1; }
F64::run(($l0 + 352) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 356, 0);
__storeI32($l0 + 352, 1097345);
__storeI64($l0 + 364, 0);
__storeI32($l0 + 372, 0);
break 52;
} while (false);
F73::run(($l5 + 264) & 0xFFFFFFFF);
} while (false);
do {
$t159 = __loadI64($l5 + 568);
$t160 = ($t159 < 1);
if ($t160) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 352) & 0xFFFFFFFF;
do {
$t161 = __loadI64($l0 + 368);
$t162 = ($t161 < 1);
if ($t162) { break 1; }
F64::run($l1);
} while (false);
$t163 = __loadI64($l5 + 280);
__storeI64($l1 + 16, $t163);
$t164 = __loadI64($l5 + 272);
__storeI64($l1 + 8, $t164);
$t165 = __loadI64($l5 + 264);
__storeI64($l1, $t165);
break 50;
} while (false);
do {
$t166 = __loadI64($l5 + 568);
$t167 = ($t166 < 1);
if ($t167) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
do {
$t168 = __loadI64($l0 + 392);
$t169 = ($t168 < 1);
if ($t169) { break 1; }
F64::run(($l0 + 376) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 380, 0);
__storeI32($l0 + 376, 1097345);
__storeI64($l0 + 388, 0);
__storeI32($l0 + 396, 0);
break 49;
} while (false);
$t170 = __loadI64($l5 + 568);
$l7 = $t170;
__storeI64($l5 + 304, $l7);
$t171 = __loadI64($l5 + 560);
__storeI64($l5 + 296, $t171);
$t172 = __loadI64($l5 + 552);
__storeI64($l5 + 288, $t172);
do {
do {
$t173 = ($l7 > 0);
if ($t173) { break 1; }
$t174 = ($l7 !== -5764607523034234880);
if ($t174) { break 2; }
} while (false);
F73::run(($l5 + 288) & 0xFFFFFFFF);
} while (false);
do {
$t175 = __loadI64($l5 + 568);
$t176 = ($t175 < 1);
if ($t176) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 376) & 0xFFFFFFFF;
do {
$t177 = __loadI64($l0 + 392);
$t178 = ($t177 < 1);
if ($t178) { break 1; }
F64::run($l1);
} while (false);
$t179 = __loadI64($l5 + 304);
__storeI64($l1 + 16, $t179);
$t180 = __loadI64($l5 + 296);
__storeI64($l1 + 8, $t180);
$t181 = __loadI64($l5 + 288);
__storeI64($l1, $t181);
break 48;
} while (false);
do {
do {
$t182 = $l1;
if ($t182) { break 1; }
$t183 = __loadI64($l5 + 544);
$l7 = $t183;
$t184 = __loadI64($l5 + 536);
$l1 = (int)(($l7 < -6917529027641081856));
$l11 = ($l1) ? ((__shru64($l7, 56)) & 31) : $t184;
$t185 = __loadI32($l5 + 528);
$l2 = ($l1) ? (($l5 + 528) & 0xFFFFFFFF) : $t185;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = 0;
$t186 = !__ltu64($l12, $l11);
if ($t186) { break 3; }
$l1 = ($l2 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t187 = ($l11 === $l7);
if ($t187) { break 4; }
do {
do {
$t188 = __loadI648U($l1);
$l8 = $t188;
$t189 = __ltu64(32, $l8);
if ($t189) { break 1; }
$t190 = (((__shru64(4294981120, $l8)) & 0xFFFFFFFF)) & 1;
if ($t190) { break 2; }
} while (false);
$l12 = (__ltu64($l7, $l11)) ? $l11 : $l7;
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t191 = !__ltu64($l8, $l11);
if ($t191) { break 1; }
$t192 = __loadI648U($l1);
$l13 = $t192;
$t193 = __ltu64(32, $l13);
if ($t193) { break 2; }
$t194 = (((((__shru64(4294981120, $l13)) & 0xFFFFFFFF)) & 1) === 0);
if ($t194) { break 2; }
$l12 = $l8;
} while (false);
F524::run(($l5 + 192) & 0xFFFFFFFF, ($l5 + 528) & 0xFFFFFFFF, $l7, $l12, 1, 3829674283);
$t195 = __loadI32($l5 + 196);
__storeI32($l5 + 628, $t195);
$t196 = __loadI32($l5 + 192);
$l9 = $t196;
__storeI32($l5 + 624, $l9);
$t197 = __loadI64($l5 + 208);
$l7 = $t197;
$t198 = __loadI64($l5 + 200);
$l10 = (int)(($l7 < -6917529027641081856));
$l7 = __add64((($l10) ? ((__shru64($l7, 56)) & 31) : $t198), -4);
$l1 = ($l7 & 0xFFFFFFFF);
$t199 = __ltu64(2, $l7);
if ($t199) { continue 5; }
do {
do {
do {
$t200 = $l1;
if ($t200 === 0) { break 2; } elseif ($t200 === 1) { continue 8; } elseif ($t200 === 2) { break 1; } else { break 2; }
} while (false);
$l1 = ($l10) ? (($l5 + 624) & 0xFFFFFFFF) : $l9;
$t201 = F21::run($l1, 1058784, 6);
$t202 = $t201;
if ($t202) { break 2; }
$l6 = 1;
break 9;
} while (false);
$t203 = __loadI32((($l10) ? (($l5 + 624) & 0xFFFFFFFF) : $l9));
$t204 = ($t203 !== 1819044198);
if ($t204) { continue 6; }
break 8;
} while (false);
$t205 = F21::run($l1, 1055763, 6);
$t206 = $t205;
if ($t206) { continue 5; }
break 7;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
break;
}
} while (false);
$t207 = __loadI64($l5 + 544);
$t208 = ($t207 < 1);
if ($t208) { break 48; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 48;
} while (false);
do {
$t209 = __loadI64($l5 + 544);
$t210 = ($t209 < 1);
if ($t210) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 489, $l6);
break 47;
} while (false);
do {
$t211 = __loadI64($l5 + 544);
$t212 = ($t211 < 1);
if ($t212) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 489, 0);
break 46;
} while (false);
$l1 = 0;
$t213 = __loadI64($l5 + 544);
$t214 = ($t213 < 1);
if ($t214) { break 3; }
break 2;
} while (false);
$l1 = 0;
do {
$t215 = __loadI64($l5 + 544);
$l7 = $t215;
$t216 = __loadI64($l5 + 536);
$l6 = (int)(($l7 < -6917529027641081856));
$t217 = ((($l6) ? ((__shru64($l7, 56)) & 31) : $t216) !== 18);
if ($t217) { break 1; }
$t218 = __loadI32($l5 + 528);
$t219 = F21::run(($l6) ? (($l5 + 528) & 0xFFFFFFFF) : $t218, 1058772, 18);
$l1 = (int)(($t219 === 0));
} while (false);
$t220 = ($l7 < 1);
if ($t220) { break 2; }
} while (false);
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 488, $l1);
break 42;
} while (false);
$l1 = 0;
$t221 = __loadI64($l5 + 544);
$t222 = ($t221 < 1);
if ($t222) { break 3; }
break 2;
} while (false);
$l1 = 0;
do {
$t223 = __loadI64($l5 + 544);
$l7 = $t223;
$t224 = __loadI64($l5 + 536);
$l6 = (int)(($l7 < -6917529027641081856));
$t225 = ((($l6) ? ((__shru64($l7, 56)) & 31) : $t224) !== 7);
if ($t225) { break 1; }
$t226 = __loadI32($l5 + 528);
$t227 = F21::run(($l6) ? (($l5 + 528) & 0xFFFFFFFF) : $t226, 1058541, 7);
$l1 = (int)(($t227 === 0));
} while (false);
$t228 = ($l7 < 1);
if ($t228) { break 2; }
} while (false);
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 487, $l1);
break 38;
} while (false);
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
do {
$t229 = ($l10 === 0);
if ($t229) { break 1; }
do {
$t230 = __loadI64($l5 + 544);
$t231 = ($t230 < 1);
if ($t231) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
$t232 = __loadI64($l0 + 200);
$t233 = ($t232 < 1);
if ($t233) { break 1; }
F64::run(($l0 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 200, 0);
__storeI64($l0 + 192, 4);
__storeI32($l0 + 188, 0);
__storeI32($l0 + 184, 1054303);
break 37;
} while (false);
do {
$t234 = $l1;
if ($t234) { break 1; }
$l1 = ($l0 + 184) & 0xFFFFFFFF;
do {
$t235 = __loadI64($l0 + 200);
$t236 = ($t235 < 1);
if ($t236) { break 1; }
F64::run($l1);
} while (false);
$t237 = __loadI64($l5 + 544);
__storeI64($l1 + 16, $t237);
$t238 = __loadI64($l5 + 536);
__storeI64($l1 + 8, $t238);
$t239 = __loadI64($l5 + 528);
__storeI64($l1, $t239);
break 37;
} while (false);
$t240 = __loadI64($l5 + 544);
$t241 = ($t240 < 1);
if ($t241) { break 36; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 36;
} while (false);
do {
$t242 = $l1;
if ($t242) { break 1; }
$l1 = ($l0 + 160) & 0xFFFFFFFF;
do {
$t243 = __loadI64($l0 + 176);
$t244 = ($t243 < 1);
if ($t244) { break 1; }
F64::run($l1);
} while (false);
$t245 = __loadI64($l5 + 544);
__storeI64($l1 + 16, $t245);
$t246 = __loadI64($l5 + 536);
__storeI64($l1 + 8, $t246);
$t247 = __loadI64($l5 + 528);
__storeI64($l1, $t247);
break 36;
} while (false);
$t248 = __loadI64($l5 + 544);
$t249 = ($t248 < 1);
if ($t249) { break 35; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 35;
} while (false);
do {
$t250 = __loadI64($l5 + 544);
$t251 = ($t250 < 1);
if ($t251) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
$t252 = __loadI64($l0 + 176);
$t253 = ($t252 < 1);
if ($t253) { break 1; }
F64::run(($l0 + 160) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 176, 0);
__storeI64($l0 + 168, 5);
__storeI32($l0 + 164, 0);
__storeI32($l0 + 160, 1050812);
break 34;
} while (false);
do {
$t254 = $l1;
if ($t254) { break 1; }
$t255 = F63::run(1240456, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t255;
do {
$t256 = __loadI64($l5 + 544);
$t257 = ($t256 < 1);
if ($t257) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 482, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
break 34;
} while (false);
$t258 = __loadI64($l5 + 544);
$t259 = ($t258 < 1);
if ($t259) { break 33; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 33;
} while (false);
do {
$t260 = __loadI64($l5 + 544);
$t261 = ($t260 < 1);
if ($t261) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 482, 0);
break 32;
} while (false);
do {
$t262 = ($l7 < 1);
if ($t262) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
$t263 = __loadI64($l5 + 568);
$t264 = ($t263 < 1);
if ($t264) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 472, 400);
break 31;
} while (false);
$t265 = __loadI64($l5 + 568);
$t266 = ($t265 < 1);
if ($t266) { break 30; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 30;
} while (false);
$t267 = __loadF64($l0 + 440);
$l3 = $t267;
F1949::run(($l5 + 176) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $l3, $l4);
$t268 = __loadI64($l5 + 184);
$l7 = $t268;
$t269 = __loadI64($l5 + 176);
$l8 = $t269;
do {
$t270 = __loadI64($l5 + 568);
$t271 = ($t270 < 1);
if ($t271) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t272 = ($l8 !== 1);
if ($t272) { break 29; }
$t273 = (((int)(((\unpack('e', \pack('q', $l7))[1]) > (0.0)))) === 0);
if ($t273) { break 29; }
__storeI64($l0 + 440, $l7);
break 29;
} while (false);
$t274 = __loadI64($l5 + 568);
$t275 = ($t274 < 1);
if ($t275) { break 28; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 28;
} while (false);
F1207::run(($l5 + 464) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, 44);
do {
$t276 = __loadI64($l5 + 568);
$t277 = ($t276 < 1);
if ($t277) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 456, 0);
__storeI64($l5 + 448, 0);
__storeI64($l5 + 440, 0);
$t278 = __loadI64($l5 + 472);
$l13 = $t278;
$l8 = $l13;
$t279 = __loadI32($l5 + 464);
$l2 = $t279;
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t280 = ($l8 === 0);
if ($t280) { break 2; }
F65::run(($l5 + 152) & 0xFFFFFFFF, $l1);
$t281 = __loadI64($l5 + 168);
$l7 = $t281;
__storeI64($l5 + 432, $l7);
$t282 = __loadI64($l5 + 160);
$l11 = $t282;
__storeI64($l5 + 424, $l11);
$t283 = __loadI64($l5 + 152);
__storeI64($l5 + 416, $t283);
do {
do {
$t284 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l11) === 0);
if ($t284) { break 1; }
$t285 = F74::run(($l5 + 440) & 0xFFFFFFFF, 24, 2743731083);
$l6 = $t285;
$t286 = __loadI64($l5 + 432);
__storeI64($l6 + 16, $t286);
$t287 = __loadI64($l5 + 424);
__storeI64($l6 + 8, $t287);
$t288 = __loadI64($l5 + 416);
__storeI64($l6, $t288);
break 2;
} while (false);
$t289 = ($l7 < 1);
if ($t289) { break 1; }
F64::run(($l5 + 416) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l8, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t290 = __loadI64($l5 + 480);
F347::run($l2, $l13, $t290);
do {
$t291 = __loadI64($l5 + 448);
$t292 = ($t291 === 0);
if ($t292) { break 1; }
$t293 = __loadI32($l0 + 136);
$t294 = __loadI64($l0 + 144);
$t295 = __loadI64($l0 + 152);
F347::run($t293, $t294, $t295);
$t296 = __loadI64($l5 + 456);
__storeI64($l0 + 152, $t296);
$t297 = __loadI64($l5 + 448);
__storeI64($l0 + 144, $t297);
$t298 = __loadI64($l5 + 440);
__storeI64($l0 + 136, $t298);
break 28;
} while (false);
$t299 = __loadI32($l5 + 440);
$t300 = __loadI64($l5 + 456);
F347::run($t299, 0, $t300);
break 27;
} while (false);
do {
$t301 = $l1;
if ($t301) { break 1; }
$t302 = __loadF64($l0 + 440);
F1949::run(($l5 + 136) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $t302, $l4);
$t303 = __loadI64($l5 + 144);
$l7 = $t303;
$t304 = __loadI64($l5 + 136);
$l8 = $t304;
do {
$t305 = __loadI64($l5 + 568);
$t306 = ($t305 < 1);
if ($t306) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeF64($l0 + 408, (($l8 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l7))[1]));
break 27;
} while (false);
$t307 = __loadI64($l5 + 568);
$t308 = ($t307 < 1);
if ($t308) { break 26; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 26;
} while (false);
do {
$t309 = __loadI64($l5 + 568);
$t310 = ($t309 < 1);
if ($t310) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 408, 0);
break 25;
} while (false);
$t311 = __loadI64($l5 + 336);
$l7 = $t311;
$t312 = __loadI64($l5 + 328);
$l8 = $t312;
$t313 = __loadI32($l5 + 324);
$l1 = $t313;
$t314 = __loadI32($l5 + 320);
$l6 = $t314;
} while (false);
do {
$t315 = __loadI64($l0 + 128);
$t316 = ($t315 === 0);
if ($t316) { break 1; }
$t317 = __loadI6432U($l0 + 112);
F85::run($t317);
} while (false);
__storeI64($l0 + 128, $l7);
__storeI64($l0 + 120, $l8);
__storeI32($l0 + 116, $l1);
__storeI32($l0 + 112, $l6);
break 23;
} while (false);
$t318 = __loadI64($l5 + 568);
$t319 = ($t318 < 1);
if ($t319) { break 22; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 22;
} while (false);
do {
$t320 = __loadI64($l5 + 568);
$t321 = ($t320 < 1);
if ($t321) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 112) & 0xFFFFFFFF;
do {
$t322 = __loadI64($l0 + 128);
$t323 = ($t322 === 0);
if ($t323) { break 1; }
$t324 = __loadI6432U($l1);
F85::run($t324);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
break 21;
} while (false);
do {
$t325 = $l1;
if ($t325) { break 1; }
$l1 = 0;
do {
$t326 = __loadI64($l5 + 544);
$l7 = $t326;
$t327 = __loadI64($l5 + 536);
$l6 = (int)(($l7 < -6917529027641081856));
$t328 = ((($l6) ? ((__shru64($l7, 56)) & 31) : $t327) !== 7);
if ($t328) { break 1; }
$t329 = __loadI32($l5 + 528);
$t330 = F21::run(($l6) ? (($l5 + 528) & 0xFFFFFFFF) : $t329, 1059842, 7);
$l1 = (int)(($t330 === 0));
} while (false);
do {
$t331 = ($l7 < 1);
if ($t331) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 481, $l1);
break 21;
} while (false);
$t332 = __loadI64($l5 + 544);
$t333 = ($t332 < 1);
if ($t333) { break 20; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 20;
} while (false);
do {
$t334 = __loadI64($l5 + 544);
$t335 = ($t334 < 1);
if ($t335) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 481, 0);
break 19;
} while (false);
do {
$t336 = $l1;
if ($t336) { break 1; }
$t337 = F63::run(1239904, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t337;
do {
$t338 = __loadI64($l5 + 544);
$t339 = ($t338 < 1);
if ($t339) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 480, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
break 19;
} while (false);
$t340 = __loadI64($l5 + 544);
$t341 = ($t340 < 1);
if ($t341) { break 18; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 18;
} while (false);
do {
$t342 = __loadI64($l5 + 544);
$t343 = ($t342 < 1);
if ($t343) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 480, 0);
break 17;
} while (false);
do {
$t344 = $l1;
if ($t344) { break 1; }
$t345 = F63::run(1239952, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t345;
do {
$t346 = __loadI64($l5 + 544);
$t347 = ($t346 < 1);
if ($t347) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 479, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
break 17;
} while (false);
$t348 = __loadI64($l5 + 544);
$t349 = ($t348 < 1);
if ($t349) { break 16; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 16;
} while (false);
do {
$t350 = __loadI64($l5 + 544);
$t351 = ($t350 < 1);
if ($t351) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 479, 0);
break 15;
} while (false);
do {
$t352 = $l1;
if ($t352) { break 1; }
$t353 = __loadF64($l0 + 440);
F1949::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $t353, $l4);
$t354 = __loadI64($l5 + 128);
$l8 = $t354;
$t355 = __loadI64($l5 + 120);
$l7 = $t355;
do {
$t356 = __loadI64($l5 + 568);
$t357 = ($t356 < 1);
if ($t357) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t358 = ($l7 !== 1);
if ($t358) { break 15; }
$t359 = F152::run(0.0, \unpack('e', \pack('q', $l8))[1]);
__storeF64($l0 + 400, $t359);
break 15;
} while (false);
$t360 = __loadI64($l5 + 568);
$t361 = ($t360 < 1);
if ($t361) { break 14; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 14;
} while (false);
do {
$t362 = __loadI64($l5 + 568);
$t363 = ($t362 < 1);
if ($t363) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 400, 4607182418800017408);
break 13;
} while (false);
do {
$t364 = $l1;
if ($t364) { break 1; }
$t365 = __loadI32($l0 + 474);
$t366 = F2021::run(($l5 + 552) & 0xFFFFFFFF, $t365);
$l7 = $t366;
do {
$t367 = __loadI64($l5 + 568);
$t368 = ($t367 < 1);
if ($t368) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t369 = (($l7 & 255) !== 1);
if ($t369) { break 13; }
__storeI6432($l0 + 474, __shru64($l7, 8));
break 13;
} while (false);
$t370 = __loadI64($l5 + 568);
$t371 = ($t370 < 1);
if ($t371) { break 12; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 12;
} while (false);
do {
$t372 = __loadI64($l5 + 568);
$t373 = ($t372 < 1);
if ($t373) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 474, 4278190080);
break 11;
} while (false);
do {
$t374 = $l1;
if ($t374) { break 1; }
$t375 = F386::run(1239880, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t375;
do {
$t376 = __loadI64($l5 + 544);
$t377 = ($t376 < 1);
if ($t377) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 485, ($l1 ^ 4294967295) & 1);
break 11;
} while (false);
$t378 = __loadI64($l5 + 544);
$t379 = ($t378 < 1);
if ($t379) { break 10; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t380 = __loadI64($l5 + 544);
$t381 = ($t380 < 1);
if ($t381) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 485, 1);
break 9;
} while (false);
do {
$t382 = ($l7 < 1);
if ($t382) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
do {
$t383 = ($l10 === 0);
if ($t383) { break 1; }
do {
$t384 = __loadI64($l5 + 568);
$t385 = ($t384 < 1);
if ($t385) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l10 = (int)(($l6 === 3));
$l1 = ($l10) ? 4278190080 : 0;
$l14 = 1097345;
$l7 = 0;
$l8 = 0;
$l2 = 0;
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
$t386 = $l1;
if ($t386) { break 1; }
F65::run(($l5 + 80) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$t387 = __loadI64($l5 + 96);
$l11 = $t387;
__storeI64($l5 + 696, $l11);
$t388 = __loadI64($l5 + 88);
$l13 = $t388;
__storeI64($l5 + 688, $l13);
$t389 = __loadI32($l5 + 84);
__storeI32($l5 + 684, $t389);
$t390 = __loadI32($l5 + 80);
$l9 = $t390;
__storeI32($l5 + 680, $l9);
F1706::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 680) & 0xFFFFFFFF);
__storeI32($l5 + 660, 0);
$t391 = __loadI64($l5 + 72);
$l7 = $t391;
__storeI64($l5 + 672, $l7);
$t392 = __loadI64($l5 + 64);
$l8 = $t392;
__storeI64($l5 + 664, $l8);
$t393 = __loadI32($l5 + 56);
$l1 = $t393;
__storeI32($l5 + 656, $l1);
do {
do {
do {
$l2 = (int)(($l7 < -6917529027641081856));
$l8 = ($l2) ? ((__shru64($l7, 56)) & 31) : $l8;
$t394 = ($l8 !== 4);
if ($t394) { break 1; }
$t395 = __loadI32((($l2) ? (($l5 + 656) & 0xFFFFFFFF) : $l1));
$t396 = ($t395 === 1701736302);
if ($t396) { break 2; }
} while (false);
$l13 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l13;
$t397 = ($l13 !== 0);
if ($t397) { break 2; }
} while (false);
do {
$t398 = ($l7 < 1);
if ($t398) { break 1; }
F64::run(($l5 + 656) & 0xFFFFFFFF);
} while (false);
$l14 = 1097345;
$l8 = 0;
$t399 = ($l11 < 1);
if ($t399) { break 8; }
F64::run(($l5 + 680) & 0xFFFFFFFF);
break 8;
} while (false);
$l2 = 0;
do {
$t400 = ($l8 !== 12);
if ($t400) { break 1; }
$t401 = F21::run((($l7 < -6917529027641081856)) ? (($l5 + 656) & 0xFFFFFFFF) : $l1, 1053324, 12);
$l2 = (int)(($t401 === 0));
} while (false);
do {
$t402 = ($l7 < 1);
if ($t402) { break 1; }
F64::run(($l5 + 656) & 0xFFFFFFFF);
} while (false);
do {
$t403 = ($l2 === 0);
if ($t403) { break 1; }
$l2 = 0;
$l14 = 1097345;
$l9 = 1;
$l8 = 0;
$t404 = ($l11 < 1);
if ($t404) { break 7; }
F64::run(($l5 + 680) & 0xFFFFFFFF);
$l2 = 0;
break 7;
} while (false);
F1003::run(($l5 + 40) & 0xFFFFFFFF, ($l5 + 680) & 0xFFFFFFFF, 1244304);
do {
do {
$t405 = __loadI64($l5 + 40);
$t406 = ($t405 !== 0);
if ($t406) { break 1; }
$t407 = __loadI64($l5 + 48);
$l7 = $t407;
break 2;
} while (false);
$l7 = __add64($l13, -1);
} while (false);
$l7 = __add64($l7, 1);
$t408 = ($l7 === 0);
if ($t408) { break 2; }
$t409 = __ltu64($l13, $l7);
if ($t409) { break 3; }
$l1 = (($l11 < -6917529027641081856)) ? (($l5 + 680) & 0xFFFFFFFF) : $l9;
do {
$t410 = ($l7 === $l13);
if ($t410) { break 1; }
$t411 = __loadI328S((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t412 = (__s32($t411) <= __s32(4294967231));
if ($t412) { break 5; }
} while (false);
__storeI64($l5 + 616, -5764607523034234880);
__storeI32($l5 + 604, 0);
__storeI32($l5 + 600, $l1);
__storeI64($l5 + 608, $l7);
F2465::run(($l5 + 624) & 0xFFFFFFFF, ($l5 + 600) & 0xFFFFFFFF);
$t413 = __loadI328U($l5 + 624);
$l14 = $t413;
$l7 = ($l14) ? $l7 : 0;
$l1 = ($l7 & 0xFFFFFFFF);
$t414 = __loadI32($l5 + 680);
$t415 = __loadI64($l5 + 696);
$l8 = $t415;
$l9 = (int)(($l8 < -6917529027641081856));
$l2 = ($l9) ? (($l5 + 680) & 0xFFFFFFFF) : $t414;
do {
$t416 = __loadI64($l5 + 688);
$l8 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t416;
$t417 = ($l8 === $l7);
if ($t417) { break 1; }
$t418 = __loadI328S((($l2 + $l1) & 0xFFFFFFFF));
$t419 = (__s32($t418) <= __s32(4294967231));
if ($t419) { break 6; }
} while (false);
__storeI64($l5 + 592, -5764607523034234880);
__storeI32($l5 + 580, 0);
__storeI64($l5 + 584, __sub64($l8, $l7));
__storeI32($l5 + 576, ($l2 + $l1) & 0xFFFFFFFF);
$t420 = __loadI32($l0 + 474);
$t421 = F2021::run(($l5 + 576) & 0xFFFFFFFF, $t420);
$l7 = $t421;
do {
$t422 = __loadI64($l5 + 696);
$t423 = ($t422 < 1);
if ($t423) { break 1; }
F64::run(($l5 + 680) & 0xFFFFFFFF);
} while (false);
$l8 = $l7 & 255;
$l1 = ((__shru64($l7, 8)) & 0xFFFFFFFF);
do {
do {
$t424 = $l14;
if ($t424) { break 1; }
$t425 = (((int)(($l8 === 0))) === 0);
if ($t425) { break 2; }
$l15 = 1;
$l1 = 0;
break 11;
} while (false);
$l1 = (($l8 === 0)) ? 0 : $l1;
} while (false);
$l10 = $l14 ^ 1;
$t426 = __loadI64($l5 + 648);
$l7 = ($l14) ? $t426 : 0;
$t427 = __loadI64($l5 + 640);
$l8 = ($l14) ? $t427 : 0;
$l9 = 0;
$t428 = __loadI32($l5 + 636);
$l2 = ($l14) ? $t428 : 0;
$t429 = __loadI32($l5 + 632);
$l14 = ($l14) ? $t429 : 1097345;
break 8;
} while (false);
$t430 = __loadI64($l5 + 568);
$t431 = ($t430 < 1);
if ($t431) { break 17; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 17;
} while (false);
F45::run(996565143, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(996565143, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(996565143, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(996565143, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$l1 = 0;
$l10 = 1;
break 2;
} while (false);
$l2 = 0;
$l7 = 0;
$l1 = 0;
$l9 = 0;
$l10 = 0;
} while (false);
$l15 = 0;
} while (false);
do {
$t432 = __loadI64($l5 + 568);
$t433 = ($t432 < 1);
if ($t433) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t434 = $l15;
if ($t434) { break 9; }
} while (false);
do {
$t435 = ($l6 !== 3);
if ($t435) { break 1; }
F64::run(($l0 + 48) & 0xFFFFFFFF);
__storeI328($l0 + 77, $l9);
__storeI328($l0 + 76, $l10);
__storeI32($l0 + 72, $l1);
__storeI64($l0 + 64, $l7);
__storeI64($l0 + 56, $l8);
__storeI32($l0 + 52, $l2);
__storeI32($l0 + 48, $l14);
$t436 = __loadI3216U($l5 + 494);
__storeI3216($l0 + 78, $t436);
break 9;
} while (false);
F64::run(($l0 + 80) & 0xFFFFFFFF);
__storeI328($l0 + 109, $l9);
__storeI328($l0 + 108, $l10);
__storeI32($l0 + 104, $l1);
__storeI64($l0 + 96, $l7);
__storeI64($l0 + 88, $l8);
__storeI32($l0 + 84, $l2);
__storeI32($l0 + 80, $l14);
$t437 = __loadI3216U($l5 + 494);
__storeI3216($l0 + 110, $t437);
break 8;
} while (false);
$l7 = 4607182418800017408;
$t438 = __loadI64($l5 + 568);
$t439 = ($t438 < 1);
if ($t439) { break 2; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 2;
} while (false);
F64::run(($l5 + 552) & 0xFFFFFFFF);
$t440 = ($l8 !== 1);
if ($t440) { break 6; }
$t441 = ($l6 === 11);
if ($t441) { break 2; }
} while (false);
$t442 = ($l6 !== 12);
if ($t442) { break 2; }
__storeI64($l0 + 424, $l7);
break 5;
} while (false);
__storeI64($l0 + 416, $l7);
break 4;
} while (false);
__storeI64($l0 + 432, $l7);
break 3;
} while (false);
$t443 = __loadI328U($l5 + 496);
$t444 = ($t443 === 0);
if ($t444) { break 2; }
} while (false);
$l1 = ($l5 + 504) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
$t445 = ($l6 + 4294967270) & 0xFFFFFFFF;
if ($t445 === 0) { break 1; } elseif ($t445 === 1) { break 6; } elseif ($t445 === 2) { break 6; } elseif ($t445 === 3) { break 7; } elseif ($t445 === 4) { break 2; } elseif ($t445 === 5) { break 3; } elseif ($t445 === 6) { break 4; } elseif ($t445 === 7) { break 5; } else { break 6; }
} while (false);
$l6 = ($l0 + 208) & 0xFFFFFFFF;
do {
$t446 = __loadI64($l0 + 224);
$t447 = ($t446 < 1);
if ($t447) { break 1; }
F64::run($l6);
} while (false);
$t448 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t448);
$t449 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t449);
$t450 = __loadI64($l1);
__storeI64($l6, $t450);
break 7;
} while (false);
$l6 = ($l0 + 280) & 0xFFFFFFFF;
do {
$t451 = __loadI64($l0 + 296);
$t452 = ($t451 < 1);
if ($t452) { break 1; }
F64::run($l6);
} while (false);
$t453 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t453);
$t454 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t454);
$t455 = __loadI64($l1);
__storeI64($l6, $t455);
break 6;
} while (false);
$l6 = ($l0 + 304) & 0xFFFFFFFF;
do {
$t456 = __loadI64($l0 + 320);
$t457 = ($t456 < 1);
if ($t457) { break 1; }
F64::run($l6);
} while (false);
$t458 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t458);
$t459 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t459);
$t460 = __loadI64($l1);
__storeI64($l6, $t460);
break 5;
} while (false);
$l6 = ($l0 + 328) & 0xFFFFFFFF;
do {
$t461 = __loadI64($l0 + 344);
$t462 = ($t461 < 1);
if ($t462) { break 1; }
F64::run($l6);
} while (false);
$t463 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t463);
$t464 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t464);
$t465 = __loadI64($l1);
__storeI64($l6, $t465);
break 4;
} while (false);
$l6 = ($l0 + 232) & 0xFFFFFFFF;
do {
$t466 = __loadI64($l0 + 248);
$t467 = ($t466 < 1);
if ($t467) { break 1; }
F64::run($l6);
} while (false);
$t468 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t468);
$t469 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t469);
$t470 = __loadI64($l1);
__storeI64($l6, $t470);
break 3;
} while (false);
$l6 = ($l0 + 256) & 0xFFFFFFFF;
do {
$t471 = __loadI64($l0 + 272);
$t472 = ($t471 < 1);
if ($t472) { break 1; }
F64::run($l6);
} while (false);
$t473 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t473);
$t474 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t474);
$t475 = __loadI64($l1);
__storeI64($l6, $t475);
break 2;
} while (false);
$t476 = __loadI64($l1 + 16);
$l7 = $t476;
__storeI64($l5 + 384, $l7);
$t477 = __loadI64($l1 + 8);
__storeI64($l5 + 376, $t477);
$t478 = __loadI64($l1);
__storeI64($l5 + 368, $t478);
do {
do {
$t479 = ($l7 > 0);
if ($t479) { break 1; }
$t480 = ($l7 !== -5764607523034234880);
if ($t480) { break 2; }
} while (false);
F73::run(($l5 + 368) & 0xFFFFFFFF);
} while (false);
$l6 = ($l0 + 280) & 0xFFFFFFFF;
do {
$t481 = __loadI64($l0 + 296);
$t482 = ($t481 < 1);
if ($t482) { break 1; }
F64::run($l6);
} while (false);
$t483 = __loadI64($l5 + 384);
__storeI64($l6 + 16, $t483);
$t484 = __loadI64($l5 + 376);
__storeI64($l6 + 8, $t484);
$t485 = __loadI64($l5 + 368);
__storeI64($l6, $t485);
$t486 = __loadI64($l1);
__storeI64($l5 + 344, $t486);
$t487 = __loadI64($l1 + 8);
__storeI64($l5 + 352, $t487);
$t488 = __loadI64($l1 + 16);
$l7 = $t488;
__storeI64($l5 + 360, $l7);
do {
do {
$t489 = ($l7 > 0);
if ($t489) { break 1; }
$t490 = ($l7 !== -5764607523034234880);
if ($t490) { break 2; }
} while (false);
F73::run(($l5 + 344) & 0xFFFFFFFF);
} while (false);
$l6 = ($l0 + 304) & 0xFFFFFFFF;
do {
$t491 = __loadI64($l0 + 320);
$t492 = ($t491 < 1);
if ($t492) { break 1; }
F64::run($l6);
} while (false);
$t493 = __loadI64($l5 + 360);
__storeI64($l6 + 16, $t493);
$t494 = __loadI64($l5 + 352);
__storeI64($l6 + 8, $t494);
$t495 = __loadI64($l5 + 344);
__storeI64($l6, $t495);
$l6 = ($l0 + 328) & 0xFFFFFFFF;
do {
$t496 = __loadI64($l0 + 344);
$t497 = ($t496 < 1);
if ($t497) { break 1; }
F64::run($l6);
} while (false);
$t498 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t498);
$t499 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t499);
$t500 = __loadI64($l1);
__storeI64($l6, $t500);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 704) & 0xFFFFFFFF;
}
}
