<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F801 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l2 + 16);
$l4 = $t0;
$t1 = __loadI64($l2 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$t2 = ($l6 !== 0);
if ($t2) { break 1; }
F138::run($l3, 0, 0, 0, 24, 1, 0, 2426699135);
$t3 = __loadI64($l1 + 16);
$l4 = $t3;
__storeI64($l3 + 360, $l4);
$t4 = __loadI64($l1);
__storeI64($l3 + 344, $t4);
$t5 = __loadI64($l1 + 8);
__storeI64($l3 + 352, $t5);
$t6 = __loadI32($l3);
$l7 = $t6;
$t7 = __loadI64($l3 + 16);
$l8 = $t7;
do {
do {
$t8 = ($l4 > 0);
if ($t8) { break 1; }
$t9 = ($l4 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F179::run(($l3 + 344) & 0xFFFFFFFF);
} while (false);
$t10 = __loadI64($l3 + 360);
__storeI64($l7 + 16, $t10);
$t11 = __loadI64($l3 + 352);
__storeI64($l7 + 8, $t11);
$t12 = __loadI64($l3 + 344);
__storeI64($l7, $t12);
$l9 = 1;
break 2;
} while (false);
do {
$t13 = __loadI64($l1 + 16);
$l9 = $t13;
$t14 = __loadI64($l1 + 8);
$l10 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t14;
$t15 = __loadI32($l2);
$t16 = __loadI328S((($l5) ? $l2 : $t15));
$l11 = $t16;
$t17 = F2138::run($l1, 0, $l10, $l2, (int)(($l6 === 1)), $l11);
$l4 = $t17;
$t18 = ($l4 !== $l10);
if ($t18) { break 1; }
F138::run(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, 1, 0, 2426699135);
$t19 = __loadI64($l1 + 16);
$l4 = $t19;
__storeI64($l3 + 336, $l4);
$t20 = __loadI64($l1);
__storeI64($l3 + 320, $t20);
$t21 = __loadI64($l1 + 8);
__storeI64($l3 + 328, $t21);
$t22 = __loadI32($l3 + 24);
$l7 = $t22;
$t23 = __loadI64($l3 + 40);
$l8 = $t23;
do {
do {
$t24 = ($l4 > 0);
if ($t24) { break 1; }
$t25 = ($l4 !== -5764607523034234880);
if ($t25) { break 2; }
} while (false);
F179::run(($l3 + 320) & 0xFFFFFFFF);
} while (false);
$t26 = __loadI64($l3 + 336);
__storeI64($l7 + 16, $t26);
$t27 = __loadI64($l3 + 328);
__storeI64($l7 + 8, $t27);
$t28 = __loadI64($l3 + 320);
__storeI64($l7, $t28);
$l9 = 1;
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
$t29 = ($l6 !== 1);
if ($t29) { break 1; }
$t30 = (__s32($l11) < __s32(0));
if ($t30) { break 5; }
$t31 = __loadI32($l1);
$l12 = (($l9 < -6917529027641081856)) ? $l1 : $t31;
do {
do {
do {
$l13 = __add64($l4, 1);
$l9 = __sub64($l10, $l13);
$t32 = __ltu64($l9, 256);
if ($t32) { break 1; }
$t33 = __ltu64($l10, $l13);
if ($t33) { break 12; }
$t34 = F1356::run(($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l9, $l11);
$l9 = __add64($t34, 2);
$t35 = (((int)(($l9 === 0))) === 0);
if ($t35) { break 2; }
$l8 = 0;
$l7 = 0;
break 3;
} while (false);
$l9 = (__ltu64(31, $l10)) ? 8 : 4;
} while (false);
F138::run(($l3 + 208) & 0xFFFFFFFF, 0, 0, 0, 24, $l9, 0, 1562390989);
$t36 = __loadI32($l3 + 208);
$l7 = $t36;
$t37 = __loadI64($l3 + 224);
$l8 = $t37;
} while (false);
$t38 = __ltu64($l10, $l4);
if ($t38) { break 2; }
F803::run(($l3 + 184) & 0xFFFFFFFF, $l12, $l4, 1562390989);
$t39 = __loadI64($l3 + 200);
$l4 = $t39;
$t40 = __loadI64($l3 + 192);
$l9 = $t40;
$t41 = __loadI32($l3 + 188);
$l2 = $t41;
$t42 = __loadI32($l3 + 184);
$l5 = $t42;
do {
$t43 = ($l8 !== 0);
if ($t43) { break 1; }
F68::run(($l3 + 168) & 0xFFFFFFFF, $l7, 0, 0, 24, 1562390989);
$t44 = __loadI32($l3 + 168);
$l7 = $t44;
$t45 = __loadI64($l3 + 176);
$l8 = $t45;
} while (false);
__storeI64($l7 + 16, $l4);
__storeI64($l7 + 8, $l9);
__storeI32($l7 + 4, $l2);
__storeI32($l7, $l5);
do {
$t46 = __ltu64(63, $l10);
if ($t46) { break 1; }
$l6 = 1;
$l9 = $l13;
break 11;
} while (false);
$l14 = __add64($l10, -64);
$l15 = $l11 & 255;
$l6 = 1;
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = __ltu64($l14, $l13);
if ($t47) { break 11; }
$l2 = ($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t48 = __loadI328U((($l2 + 48) & 0xFFFFFFFF));
$l5 = $t48;
$t49 = __loadI328U((($l2 + 49) & 0xFFFFFFFF));
$l16 = $t49;
$t50 = __loadI328U((($l2 + 50) & 0xFFFFFFFF));
$l17 = $t50;
$t51 = __loadI328U((($l2 + 51) & 0xFFFFFFFF));
$l18 = $t51;
$t52 = __loadI328U((($l2 + 52) & 0xFFFFFFFF));
$l19 = $t52;
$t53 = __loadI328U((($l2 + 53) & 0xFFFFFFFF));
$l20 = $t53;
$t54 = __loadI328U((($l2 + 54) & 0xFFFFFFFF));
$l21 = $t54;
$t55 = __loadI328U((($l2 + 55) & 0xFFFFFFFF));
$l22 = $t55;
$t56 = __loadI328U((($l2 + 56) & 0xFFFFFFFF));
$l23 = $t56;
$t57 = __loadI328U((($l2 + 57) & 0xFFFFFFFF));
$l24 = $t57;
$t58 = __loadI328U((($l2 + 58) & 0xFFFFFFFF));
$l25 = $t58;
$t59 = __loadI328U((($l2 + 59) & 0xFFFFFFFF));
$l26 = $t59;
$t60 = __loadI328U((($l2 + 60) & 0xFFFFFFFF));
$l27 = $t60;
$t61 = __loadI328U((($l2 + 61) & 0xFFFFFFFF));
$l28 = $t61;
$t62 = __loadI328U((($l2 + 62) & 0xFFFFFFFF));
$l29 = $t62;
$t63 = __loadI328U((($l2 + 63) & 0xFFFFFFFF));
$l30 = $t63;
$t64 = __loadI328U((($l2 + 35) & 0xFFFFFFFF));
$l31 = $t64;
$t65 = __loadI328U((($l2 + 34) & 0xFFFFFFFF));
$l32 = $t65;
$t66 = __loadI328U((($l2 + 33) & 0xFFFFFFFF));
$l33 = $t66;
$t67 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$l34 = $t67;
$t68 = __loadI328U((($l2 + 36) & 0xFFFFFFFF));
$l35 = $t68;
$t69 = __loadI328U((($l2 + 37) & 0xFFFFFFFF));
$l36 = $t69;
$t70 = __loadI328U((($l2 + 38) & 0xFFFFFFFF));
$l37 = $t70;
$t71 = __loadI328U((($l2 + 39) & 0xFFFFFFFF));
$l38 = $t71;
$t72 = __loadI328U((($l2 + 40) & 0xFFFFFFFF));
$l39 = $t72;
$t73 = __loadI328U((($l2 + 41) & 0xFFFFFFFF));
$l40 = $t73;
$t74 = __loadI328U((($l2 + 42) & 0xFFFFFFFF));
$l41 = $t74;
$t75 = __loadI328U((($l2 + 43) & 0xFFFFFFFF));
$l42 = $t75;
$t76 = __loadI328U((($l2 + 44) & 0xFFFFFFFF));
$l43 = $t76;
$t77 = __loadI328U((($l2 + 45) & 0xFFFFFFFF));
$l44 = $t77;
$t78 = __loadI328U((($l2 + 46) & 0xFFFFFFFF));
$l45 = $t78;
$t79 = __loadI328U((($l2 + 47) & 0xFFFFFFFF));
$l46 = $t79;
$t80 = __loadI328U($l2 + 16);
$l47 = $t80;
$t81 = __loadI328U($l2 + 17);
$l48 = $t81;
$t82 = __loadI328U($l2 + 18);
$l49 = $t82;
$t83 = __loadI328U($l2 + 19);
$l50 = $t83;
$t84 = __loadI328U($l2 + 20);
$l51 = $t84;
$t85 = __loadI328U($l2 + 21);
$l52 = $t85;
$t86 = __loadI328U($l2 + 22);
$l53 = $t86;
$t87 = __loadI328U($l2 + 23);
$l54 = $t87;
$t88 = __loadI328U($l2 + 24);
$l55 = $t88;
$t89 = __loadI328U($l2 + 25);
$l56 = $t89;
$t90 = __loadI328U($l2 + 26);
$l57 = $t90;
$t91 = __loadI328U($l2 + 27);
$l58 = $t91;
$t92 = __loadI328U($l2 + 28);
$l59 = $t92;
$t93 = __loadI328U($l2 + 29);
$l60 = $t93;
$t94 = __loadI328U($l2 + 30);
$l61 = $t94;
$t95 = __loadI328U($l2 + 31);
$l62 = $t95;
$t96 = __loadI328U($l2);
$t97 = __loadI328U($l2 + 1);
$t98 = __loadI328U($l2 + 2);
$t99 = __loadI328U($l2 + 3);
$t100 = __loadI328U($l2 + 4);
$t101 = __loadI328U($l2 + 5);
$t102 = __loadI328U($l2 + 6);
$t103 = __loadI328U($l2 + 7);
$t104 = __loadI328U($l2 + 8);
$t105 = __loadI328U($l2 + 9);
$t106 = __loadI328U($l2 + 10);
$t107 = __loadI328U($l2 + 11);
$t108 = __loadI328U($l2 + 12);
$t109 = __loadI328U($l2 + 13);
$t110 = __loadI328U($l2 + 14);
$t111 = __loadI328U($l2 + 15);
$t112 = F748::run((0 - ((int)(($t96 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t97 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t98 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t99 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t100 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t101 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t102 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t103 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t104 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t105 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t106 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t107 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t108 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t109 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t110 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($t111 === $l15)))) & 0xFFFFFFFF);
$l2 = $t112;
$t113 = F748::run((0 - ((int)(($l47 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l48 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l49 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l50 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l51 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l52 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l53 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l54 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l55 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l56 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l57 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l58 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l59 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l60 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l61 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l62 === $l15)))) & 0xFFFFFFFF);
$l47 = $t113;
$t114 = F748::run((0 - ((int)(($l34 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l41 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l42 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l43 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l44 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l45 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l46 === $l15)))) & 0xFFFFFFFF);
$t115 = F748::run((0 - ((int)(($l5 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l15)))) & 0xFFFFFFFF);
$l4 = ((($t114 | (($t115 << (16 & 31)) & 0xFFFFFFFF))) << (32 & 63)) | (($l2 | (($l47 << (16 & 31)) & 0xFFFFFFFF)));
$l5 = __mul32((($l6 & 0xFFFFFFFF)), 24);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t116 = ($l4 === 0);
if ($t116) { break 2; }
$l63 = __add64((__ctz64($l4)), $l13);
$t117 = __ltu64($l10, $l63);
if ($t117) { break 6; }
$t118 = __ltu64($l63, $l9);
if ($t118) { break 6; }
F803::run(($l3 + 144) & 0xFFFFFFFF, ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l63, $l9), 1562390989);
$t119 = __loadI64($l3 + 160);
$l9 = $t119;
$t120 = __loadI64($l3 + 152);
$l64 = $t120;
$t121 = __loadI32($l3 + 148);
$l16 = $t121;
$t122 = __loadI32($l3 + 144);
$l17 = $t122;
do {
$t123 = __ltu64($l6, $l8);
if ($t123) { break 1; }
$t124 = ($l6 === -1);
if ($t124) { break 8; }
F68::run(($l3 + 128) & 0xFFFFFFFF, $l7, $l6, $l8, 24, 1562390989);
$t125 = __loadI32($l3 + 128);
$l7 = $t125;
$t126 = __loadI64($l3 + 136);
$l8 = $t126;
} while (false);
$l2 = ($l7 + $l5) & 0xFFFFFFFF;
__storeI32($l2, $l17);
__storeI64((($l2 + 16) & 0xFFFFFFFF), $l9);
__storeI64((($l2 + 8) & 0xFFFFFFFF), $l64);
__storeI32((($l2 + 4) & 0xFFFFFFFF), $l16);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l9 = __add64($l63, 1);
$l6 = __add64($l6, 1);
$l4 = (__add64($l4, -1)) & $l4;
continue 1;
}
} while (false);
$l13 = __add64($l13, 64);
continue 1;
}
} while (false);
$t127 = __loadI32($l1);
$l5 = $t127;
F138::run(($l3 + 296) & 0xFFFFFFFF, 0, 0, 0, 24, (__ltu64(31, $l10)) ? 8 : 4, 0, 2426699135);
$t128 = __ltu64($l10, $l4);
if ($t128) { break 5; }
$t129 = __loadI64($l3 + 312);
$l8 = $t129;
$t130 = __loadI64($l3 + 296);
$l63 = $t130;
$l12 = (($l9 < -6917529027641081856)) ? $l1 : $l5;
F803::run(($l3 + 272) & 0xFFFFFFFF, $l12, $l4, 2426699135);
$t131 = __loadI32($l3 + 272);
$l5 = $t131;
$t132 = __loadI32($l3 + 276);
$l15 = $t132;
$t133 = __loadI64($l3 + 280);
$l9 = $t133;
$l7 = ($l63 & 0xFFFFFFFF);
$t134 = __loadI64($l3 + 288);
__storeI64($l7 + 16, $t134);
__storeI64($l7 + 8, $l9);
__storeI32($l7 + 4, $l15);
__storeI32($l7, $l5);
$l15 = 40;
$l9 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l63 = __add64($l4, $l6);
$t135 = F2138::run($l1, $l63, $l10, $l2, 0, $l11);
$l4 = $t135;
$t136 = __ltu64($l4, $l63);
if ($t136) { break 7; }
$t137 = __ltu64($l10, $l4);
if ($t137) { break 7; }
F803::run(($l3 + 248) & 0xFFFFFFFF, ($l12 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l4, $l63), 2426699135);
$t138 = __loadI64($l3 + 264);
$l63 = $t138;
$t139 = __loadI64($l3 + 256);
$l64 = $t139;
$t140 = __loadI32($l3 + 252);
$l16 = $t140;
$t141 = __loadI32($l3 + 248);
$l17 = $t141;
do {
$t142 = __ltu64($l9, $l8);
if ($t142) { break 1; }
$t143 = ($l9 === -1);
if ($t143) { break 9; }
F68::run(($l3 + 232) & 0xFFFFFFFF, $l7, $l9, $l8, 24, 2426699135);
$t144 = __loadI32($l3 + 232);
$l7 = $t144;
$t145 = __loadI64($l3 + 240);
$l8 = $t145;
} while (false);
$l5 = ($l7 + $l15) & 0xFFFFFFFF;
__storeI64($l5, $l63);
__storeI64((($l5 + 4294967288) & 0xFFFFFFFF), $l64);
__storeI32((($l5 + 4294967284) & 0xFFFFFFFF), $l16);
__storeI32((($l5 + 4294967280) & 0xFFFFFFFF), $l17);
$l15 = ($l15 + 24) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
$t146 = ($l4 !== $l10);
if ($t146) { continue 1; }
break 11;
}
} while (false);
F41::run(781195494, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(781195494, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(781195494, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F42::run(781195494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1213349567, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1213349567, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1213349567, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(781195494, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = __mul32((($l6 & 0xFFFFFFFF)), 24);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t147 = !__ltu64($l13, $l10);
if ($t147) { break 2; }
$t148 = F2139::run($l1, $l13, $l10, $l11);
$l4 = $t148;
$t149 = !__ltu64($l4, $l10);
if ($t149) { break 2; }
$t150 = __ltu64($l4, $l9);
if ($t150) { break 4; }
F803::run(($l3 + 64) & 0xFFFFFFFF, ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l4, $l9), 1562390989);
$t151 = __loadI64($l3 + 80);
$l9 = $t151;
$t152 = __loadI64($l3 + 72);
$l63 = $t152;
$t153 = __loadI32($l3 + 68);
$l15 = $t153;
$t154 = __loadI32($l3 + 64);
$l16 = $t154;
do {
$t155 = __ltu64($l6, $l8);
if ($t155) { break 1; }
$t156 = ($l6 === -1);
if ($t156) { break 6; }
F68::run(($l3 + 48) & 0xFFFFFFFF, $l7, $l6, $l8, 24, 1562390989);
$t157 = __loadI32($l3 + 48);
$l7 = $t157;
$t158 = __loadI64($l3 + 56);
$l8 = $t158;
} while (false);
$l2 = ($l7 + $l5) & 0xFFFFFFFF;
__storeI32($l2, $l16);
__storeI64((($l2 + 16) & 0xFFFFFFFF), $l9);
__storeI64((($l2 + 8) & 0xFFFFFFFF), $l63);
__storeI32((($l2 + 4) & 0xFFFFFFFF), $l15);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$l13 = __add64($l4, 1);
$l9 = $l13;
continue 1;
}
} while (false);
$t159 = __ltu64($l10, $l9);
if ($t159) { break 4; }
F803::run(($l3 + 104) & 0xFFFFFFFF, ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l10, $l9), 1562390989);
$t160 = __loadI64($l3 + 120);
$l4 = $t160;
$t161 = __loadI64($l3 + 112);
$l9 = $t161;
$t162 = __loadI32($l3 + 108);
$l5 = $t162;
$t163 = __loadI32($l3 + 104);
$l15 = $t163;
do {
$t164 = __ltu64($l6, $l8);
if ($t164) { break 1; }
$t165 = ($l6 === -1);
if ($t165) { break 6; }
F68::run(($l3 + 88) & 0xFFFFFFFF, $l7, $l6, $l8, 24, 1562390989);
$t166 = __loadI32($l3 + 88);
$l7 = $t166;
$t167 = __loadI64($l3 + 96);
$l8 = $t167;
} while (false);
$l2 = ($l7 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l2 + 16, $l4);
__storeI64($l2 + 8, $l9);
__storeI32($l2 + 4, $l5);
__storeI32($l2, $l15);
$l9 = __add64($l6, 1);
} while (false);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l9);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
$__bloodpdfEngineG0 = ($l3 + 368) & 0xFFFFFFFF;
return;
} while (false);
F41::run(781195494, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(781195494, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(781195494, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(781195494, 170);
throw new \RuntimeException('wasm trap: unreachable');
}
}
