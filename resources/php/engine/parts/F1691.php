<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1691 {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l8 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 144, 0);
__storeI64($l8 + 136, 0);
__storeI64($l8 + 128, 0);
__storeI64($l8 + 120, 0);
do {
do {
do {
$t0 = ($l6 > 24);
if ($t0) { break 1; }
$t1 = __loadI32($l7 + 8);
$l9 = $t1;
$t2 = ($l9 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 152);
$l10 = $t3;
$t4 = __ltu64($l2, $l10);
if ($t4) { break 2; }
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 2;
} while (false);
__storeI32($l7 + 8, ($l9 + 4294967295) & 0xFFFFFFFF);
F816::run(($l8 + 96) & 0xFFFFFFFF, $l1, $l2);
$t5 = __loadI64($l8 + 112);
$l11 = $t5;
__storeI64($l8 + 560, $l11);
$t6 = __loadI64($l8 + 104);
$l12 = $t6;
__storeI64($l8 + 552, $l12);
$t7 = __loadI32($l8 + 100);
__storeI32($l8 + 548, $t7);
$t8 = __loadI32($l8 + 96);
$l13 = $t8;
__storeI32($l8 + 544, $l13);
$l9 = (int)(($l11 < -6917529027641081856));
$l14 = ($l9) ? (($l8 + 544) & 0xFFFFFFFF) : $l13;
$l15 = 0;
$l16 = 1;
do {
do {
do {
do {
$l12 = ($l9) ? ((__shru64($l11, 56)) & 31) : $l12;
$l17 = __add64($l12, -2);
$t9 = !__ltu64(8, $l17);
if ($t9) { break 1; }
$l9 = 1;
break 2;
} while (false);
$l9 = 1;
do {
do {
do {
do {
do {
do {
$t10 = ($l17 & 0xFFFFFFFF);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 7; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 6; } elseif ($t10 === 4) { break 4; } elseif ($t10 === 5) { break 3; } elseif ($t10 === 6) { break 7; } elseif ($t10 === 7) { break 7; } elseif ($t10 === 8) { break 5; } else { break 1; }
} while (false);
$l16 = 1;
$t11 = __loadI328U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 1) & 0xFFFFFFFF));
$t12 = __loadI328U($l14);
$l13 = ((($t11 << (8 & 31)) & 0xFFFFFFFF) | $t12) & 65535;
$t13 = ($l13 === 26989);
if ($t13) { break 7; }
$t14 = ($l13 === 28269);
if ($t14) { break 7; }
$l9 = 1;
$l18 = 1;
$l19 = 1;
$t15 = ($l13 !== 28525);
if ($t15) { break 6; }
break 8;
} while (false);
$l15 = 0;
$l16 = 0;
do {
$t16 = __loadI32($l14);
$t17 = ($t16 === 1752457581);
if ($t17) { break 1; }
$t18 = __loadI32($l14);
$l16 = (int)(($t18 !== 2003792493));
} while (false);
$t19 = __loadI32($l14);
$l9 = $t19;
$l9 = ((int)(($l9 !== 1651864429))) & ((int)(($l9 !== 1886745453)));
break 5;
} while (false);
$l16 = 1;
$l15 = 0;
$l9 = 1;
$l18 = 0;
$l19 = 0;
$t20 = __loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 3) & 0xFFFFFFFF));
$t21 = __loadI6432U($l14);
$t22 = ((($t20 << (32 & 63)) | $t21) !== 8103509970918929261);
if ($t22) { break 4; }
break 6;
} while (false);
$l16 = 1;
$l15 = 0;
$l9 = 1;
$l18 = 0;
$l19 = 0;
$t23 = __loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 2) & 0xFFFFFFFF));
$t24 = __loadI6432U($l14);
$t25 = ((($t23 << (32 & 63)) | $t24) !== 8243105118265701741);
if ($t25) { break 3; }
break 5;
} while (false);
$l16 = 1;
$l15 = 0;
$l9 = 1;
$l18 = 0;
$l19 = 0;
$t26 = F21::run($l14, 1053481, 10);
$t27 = ($t26 === 0);
if ($t27) { break 4; }
break 2;
} while (false);
$l9 = 1;
$l18 = 0;
$t28 = F21::run($l14, 1050657, 5);
$l16 = (int)(($t28 !== 0));
$t29 = __loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 1) & 0xFFFFFFFF));
$t30 = __loadI6432U($l14);
$l17 = ($t29 << (32 & 63)) | $t30;
$l15 = (int)(($l17 === 8392569456515445869));
$l19 = $l15;
$t31 = ($l17 === 8243124913787268973);
if ($t31) { break 3; }
} while (false);
do {
$t32 = ($l16 === 0);
if ($t32) { break 1; }
$t33 = ($l9 === 0);
if ($t33) { break 1; }
$l18 = $l9;
$l19 = $l15;
$t34 = $l15;
if ($t34) { break 3; }
do {
do {
$l17 = __add64($l12, -5);
$t35 = __ltu64(4, $l17);
if ($t35) { break 1; }
do {
do {
do {
$t36 = ($l17 & 0xFFFFFFFF);
if ($t36 === 0) { break 1; } elseif ($t36 === 1) { break 4; } elseif ($t36 === 2) { break 4; } elseif ($t36 === 3) { break 4; } elseif ($t36 === 4) { break 2; } else { break 1; }
} while (false);
$l19 = 0;
$l18 = 1;
$t37 = F21::run($l14, 1060002, 5);
$t38 = $t37;
if ($t38) { break 2; }
break 4;
} while (false);
$t39 = F21::run($l14, 1053195, 9);
$t40 = $t39;
if ($t40) { break 2; }
$l19 = 0;
$l18 = 1;
break 3;
} while (false);
$l16 = 1;
$t41 = F21::run($l14, 1050880, 5);
$t42 = ($t41 === 0);
if ($t42) { break 5; }
} while (false);
do {
$t43 = ($l11 < 1);
if ($t43) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 5;
} while (false);
$l16 = 1;
break 3;
} while (false);
$l18 = $l9;
$l19 = $l15;
break 2;
} while (false);
$l18 = 1;
$l19 = 1;
} while (false);
__storeI64($l8 + 536, 0);
__storeI64($l8 + 528, 0);
__storeI64($l8 + 520, 0);
__fill($__bloodpdfEngineM, ($l8 + 464) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 512, 1);
F97::run(($l8 + 440) & 0xFFFFFFFF, 16);
$l20 = ($l6 + 1) & 0xFFFFFFFF;
$t44 = __loadI32($l1 + 144);
$t45 = __loadI32((((($t44 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l6 = $t45;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t46 = ($l6 === 4294967295);
if ($t46) { break 1; }
do {
$t47 = __loadI32($l7 + 8);
$l15 = $t47;
$t48 = $l15;
if ($t48) { break 1; }
do {
$t49 = __loadI64($l8 + 456);
$t50 = ($t49 === 0);
if ($t50) { break 1; }
$t51 = __loadI6432U($l8 + 440);
F85::run($t51);
} while (false);
$t52 = __loadI32($l8 + 464);
$t53 = __loadI64($l8 + 472);
$t54 = __loadI64($l8 + 480);
F1169::run($t52, $t53, $t54);
$t55 = __loadI32($l8 + 520);
$t56 = __loadI64($l8 + 528);
$t57 = __loadI64($l8 + 536);
F1843::run($t55, $t56, $t57);
do {
$t58 = ($l11 < 1);
if ($t58) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 9;
} while (false);
$l17 = $l6;
$t59 = !__ltu64($l17, $l10);
if ($t59) { break 2; }
do {
$t60 = __loadI32($l1 + 144);
$l9 = ($t60 + (__mul32($l6, 28))) & 0xFFFFFFFF;
$t61 = __loadI328U((($l9 + 26) & 0xFFFFFFFF));
$l13 = $t61;
$t62 = ($l13 !== 1);
if ($t62) { break 1; }
do {
$t63 = ($l12 !== 9);
if ($t63) { break 1; }
$t64 = F21::run($l14, 1053195, 9);
$t65 = $t64;
if ($t65) { break 1; }
$t66 = __loadI64($l8 + 528);
$t67 = ($t66 === 0);
if ($t67) { break 1; }
do {
$t68 = F486::run($l1, $l6, 1224856);
$t69 = $t68 & 1;
if ($t69) { break 1; }
$t70 = F486::run($l1, $l6, 1224904);
$t71 = (($t70 & 1) === 0);
if ($t71) { break 2; }
} while (false);
$l6 = 4294967295;
do {
$t72 = !__ltu64($l17, $l10);
if ($t72) { break 1; }
$t73 = __loadI32((($l9 + 8) & 0xFFFFFFFF));
$l6 = $t73;
} while (false);
__storeI32($l7 + 8, ($l15 + 4294967295) & 0xFFFFFFFF);
continue 9;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t74 = $l19;
if ($t74) { break 1; }
$t75 = __loadI64($l8 + 528);
$l17 = $t75;
$t76 = $l16 & ((int)(__ltu64(2, $l17)));
if ($t76) { break 1; }
$t77 = ($l18 === 0);
if ($t77) { break 2; }
$l21 = $l5;
$t78 = ($l12 !== 5);
if ($t78) { break 8; }
$t79 = F21::run($l14, 1050880, 5);
$t80 = $t79;
if ($t80) { break 3; }
$t81 = ($l17 === 0);
if ($t81) { break 3; }
break 5;
} while (false);
do {
$t82 = __loadI64($l8 + 456);
$t83 = ($t82 === 0);
if ($t83) { break 1; }
$t84 = __loadI6432U($l8 + 440);
F85::run($t84);
} while (false);
$t85 = __loadI32($l8 + 464);
$t86 = __loadI64($l8 + 472);
$t87 = __loadI64($l8 + 480);
F1169::run($t85, $t86, $t87);
$t88 = __loadI32($l8 + 520);
$t89 = __loadI64($l8 + 528);
$t90 = __loadI64($l8 + 536);
F1843::run($t88, $t89, $t90);
do {
$t91 = ($l11 < 1);
if ($t91) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 16;
} while (false);
$t92 = ($l17 !== 0);
if ($t92) { break 2; }
$l21 = $l5;
$t93 = ($l12 !== 5);
if ($t93) { break 6; }
} while (false);
$t94 = F21::run($l14, 1060002, 5);
$l15 = (int)(($t94 === 0));
break 3;
} while (false);
$l21 = 0.7;
$t95 = ($l12 !== 5);
if ($t95) { break 3; }
} while (false);
$l15 = 1;
} while (false);
$t96 = F21::run($l14, 1060002, 5);
$l13 = $t96;
$l21 = $l5;
$t97 = ($l15 === 0);
if ($t97) { break 2; }
$l21 = ($l13) ? (0.7) : (0.91);
} while (false);
$t98 = F152::run($l5 * $l21, 4.0);
$t99 = F157::run($l5, $t98);
$l21 = $t99;
} while (false);
F1691::run(($l8 + 384) & 0xFFFFFFFF, $l1, $l6, $l3, $l4, $l21, $l20, $l7);
do {
$t100 = __loadI328U($l8 + 432);
$t101 = $t100;
if ($t101) { break 1; }
$t102 = __loadI32($l8 + 384);
$t103 = __loadI64($l8 + 392);
$t104 = __loadI64($l8 + 400);
F1169::run($t102, $t103, $t104);
do {
$t105 = __loadI64($l8 + 456);
$t106 = ($t105 === 0);
if ($t106) { break 1; }
$t107 = __loadI6432U($l8 + 440);
F85::run($t107);
} while (false);
$t108 = __loadI32($l8 + 464);
$t109 = __loadI64($l8 + 472);
$t110 = __loadI64($l8 + 480);
F1169::run($t108, $t109, $t110);
$t111 = __loadI32($l8 + 520);
$t112 = __loadI64($l8 + 536);
F1843::run($t111, $l17, $t112);
do {
$t113 = ($l11 < 1);
if ($t113) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 10;
} while (false);
do {
$t114 = $l16;
if ($t114) { break 1; }
$t115 = __loadF64($l8 + 488);
F1844::run(($l8 + 464) & 0xFFFFFFFF, ($l8 + 384) & 0xFFFFFFFF, $t115, 0.0);
$t116 = __loadI32($l8 + 384);
$t117 = __loadI64($l8 + 392);
$t118 = __loadI64($l8 + 400);
F1169::run($t116, $t117, $t118);
break 8;
} while (false);
$t119 = F74::run(($l8 + 520) & 0xFFFFFFFF, 56, 4020410099);
__copy($__bloodpdfEngineM, $t119, ($l8 + 384) & 0xFFFFFFFF, 56);
break 7;
} while (false);
__storeI32($l7 + 8, ($l15 + 4294967295) & 0xFFFFFFFF);
$t120 = ($l13 === 2);
if ($t120) { break 5; }
break 6;
} while (false);
do {
do {
do {
do {
do {
$t121 = ($l19 === 0);
if ($t121) { break 1; }
$t122 = __loadI32($l8 + 464);
$t123 = __loadI64($l8 + 472);
$t124 = __loadI64($l8 + 480);
F1169::run($t122, $t123, $t124);
$t125 = __loadI32($l8 + 520);
$t126 = __loadI64($l8 + 528);
$t127 = __loadI64($l8 + 536);
F1843::run($t125, $t126, $t127);
F267::run(($l8 + 24) & 0xFFFFFFFF, ($l8 + 440) & 0xFFFFFFFF);
__storeI32($l8 + 340, 0);
$t128 = __loadI64($l8 + 40);
$l10 = $t128;
__storeI64($l8 + 352, $l10);
$t129 = __loadI64($l8 + 32);
__storeI64($l8 + 344, $t129);
$t130 = __loadI32($l8 + 24);
__storeI32($l8 + 336, $t130);
F65::run($l8, ($l8 + 336) & 0xFFFFFFFF);
$t131 = __loadI64($l8 + 16);
$l12 = $t131;
$t132 = __loadI64($l8 + 8);
$l22 = $t132;
$t133 = __loadI32($l8 + 4);
$l7 = $t133;
$t134 = __loadI32($l8);
$l9 = $t134;
do {
$t135 = ($l10 < 1);
if ($t135) { break 1; }
F64::run(($l8 + 336) & 0xFFFFFFFF);
} while (false);
F673::run(($l8 + 120) & 0xFFFFFFFF, $l1, $l2, 1224832);
$t136 = __loadI328U($l8 + 120);
$t137 = $t136;
if ($t137) { break 2; }
$l10 = 0;
__storeI64($l8 + 204, 0);
__storeI32($l8 + 200, 1097345);
__storeI64($l8 + 212, 0);
__storeI32($l8 + 220, 0);
$l17 = 0;
break 3;
} while (false);
do {
$t138 = __loadI64($l8 + 456);
$t139 = ($t138 === 0);
if ($t139) { break 1; }
$t140 = __loadI6432U($l8 + 440);
F85::run($t140);
} while (false);
$t141 = $l16;
if ($t141) { break 4; }
$t142 = __loadI32($l8 + 520);
$t143 = __loadI64($l8 + 528);
$t144 = __loadI64($l8 + 536);
F1843::run($t142, $t143, $t144);
$l6 = 1;
do {
$t145 = ($l12 !== 5);
if ($t145) { break 1; }
$t146 = F21::run($l14, 1050657, 5);
$l6 = (int)(($t146 !== 0));
} while (false);
do {
$t147 = ($l11 < 1);
if ($t147) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
$t148 = __loadI64($l8 + 472);
$l10 = $t148;
$t149 = $l6 | ((int)(($l10 === 0)));
if ($t149) { break 3; }
F1845::run($l0, ($l8 + 464) & 0xFFFFFFFF, $l5);
$t150 = __loadI32($l8 + 464);
$t151 = __loadI64($l8 + 480);
F1169::run($t150, $l10, $t151);
break 11;
} while (false);
$t152 = __loadI64($l8 + 144);
$l10 = $t152;
__storeI64($l8 + 216, $l10);
$t153 = __loadI64($l8 + 136);
$l17 = $t153;
__storeI64($l8 + 208, $l17);
$t154 = __loadI64($l8 + 128);
__storeI64($l8 + 200, $t154);
} while (false);
$l6 = 1;
do {
$l1 = (int)(($l10 < -6917529027641081856));
$t155 = ((($l1) ? ((__shru64($l10, 56)) & 31) : $l17) !== 6);
if ($t155) { break 1; }
$t156 = __loadI32($l8 + 200);
$t157 = F21::run(($l1) ? (($l8 + 200) & 0xFFFFFFFF) : $t156, 1055763, 6);
$l6 = (int)(($t157 !== 0));
} while (false);
do {
$t158 = ($l10 < 1);
if ($t158) { break 1; }
F64::run(($l8 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 160, $l22);
__storeI32($l8 + 156, $l7);
__storeI32($l8 + 152, $l9);
__storeI64($l8 + 168, $l12);
F1692::run($l0, $l3, $l4, ($l8 + 544) & 0xFFFFFFFF, ($l8 + 152) & 0xFFFFFFFF, $l5, $l6);
do {
$t159 = ($l12 < 1);
if ($t159) { break 1; }
F64::run(($l8 + 152) & 0xFFFFFFFF);
} while (false);
$t160 = ($l11 < 1);
if ($t160) { break 9; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
break 9;
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l8 + 464) & 0xFFFFFFFF, 56);
break 8;
} while (false);
$t161 = __loadI32($l8 + 464);
$t162 = __loadI64($l8 + 472);
$t163 = __loadI64($l8 + 480);
F1169::run($t161, $t162, $t163);
$t164 = ($l12 === 9);
if ($t164) { break 2; }
break 3;
} while (false);
F48::run(2010205049, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t165 = F21::run($l14, 1053195, 9);
$t166 = $t165;
if ($t166) { break 1; }
do {
$t167 = ($l11 < 1);
if ($t167) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
$t168 = __loadI32($l8 + 520);
$l6 = $t168;
do {
$t169 = __loadI64($l8 + 528);
$l10 = $t169;
$t170 = ($l10 === 1);
if ($t170) { break 1; }
$t171 = __loadI64($l8 + 536);
F1843::run($l6, $l10, $t171);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 6;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l6, 56);
$t172 = __loadI64($l8 + 536);
F1843::run($l6, 0, $t172);
break 5;
} while (false);
do {
$t173 = $l18;
if ($t173) { break 1; }
$l17 = 2;
$l15 = 0;
do {
do {
$l10 = __add64($l12, -4);
$t174 = !__ltu64(6, $l10);
if ($t174) { break 1; }
$l1 = 0;
$l9 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = 0;
do {
do {
do {
do {
do {
do {
$t175 = ($l10 & 0xFFFFFFFF);
if ($t175 === 0) { break 2; } elseif ($t175 === 1) { break 4; } elseif ($t175 === 2) { break 3; } elseif ($t175 === 3) { break 5; } elseif ($t175 === 4) { break 7; } elseif ($t175 === 5) { break 7; } elseif ($t175 === 6) { break 1; } else { break 2; }
} while (false);
$l1 = 0;
$l9 = 0;
$t176 = F21::run($l14, 1053481, 10);
$t177 = $t176;
if ($t177) { break 6; }
$l1 = 1;
break 5;
} while (false);
$t178 = __loadI32($l14);
$l6 = $t178;
$l15 = (int)(($l6 === 1886745453));
$l9 = (int)(($l6 === 1651864429));
$l1 = 0;
break 5;
} while (false);
$t179 = F21::run($l14, 1053770, 6);
$l1 = (int)(($t179 === 0));
$l9 = $l1;
break 4;
} while (false);
$l9 = 0;
$t180 = F21::run($l14, 1053492, 5);
$l1 = (int)(($t180 === 0));
$l15 = $l1;
break 3;
} while (false);
$l1 = 0;
$l9 = 0;
$l15 = 0;
$t181 = F21::run($l14, 1054026, 7);
$t182 = $t181;
if ($t182) { break 2; }
} while (false);
$l17 = 3;
$l9 = 1;
$l15 = 1;
} while (false);
do {
do {
$t183 = __loadI64($l8 + 528);
$l12 = $t183;
$t184 = ($l12 === $l17);
if ($t184) { break 1; }
__fill($__bloodpdfEngineM, $l0, 0, 49);
$t185 = __loadI32($l8 + 520);
$l7 = $t185;
break 2;
} while (false);
$t186 = __loadI32($l8 + 520);
$l7 = $t186;
__fill($__bloodpdfEngineM, ($l8 + 568) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 616, 1);
$l10 = __add64($l17, -1);
$l6 = ($l7 + 80) & 0xFFFFFFFF;
$t187 = __loadF64($l7 + 24);
$l23 = $t187;
$l21 = $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t188 = ($l10 === 0);
if ($t188) { break 2; }
$l10 = __add64($l10, -1);
$t189 = __loadF64($l6);
$t190 = F152::run($l21, $t189);
$l21 = $t190;
$l6 = ($l6 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1844::run(($l8 + 568) & 0xFFFFFFFF, $l7, ($l1) ? (($l21 - $l23) * (0.5)) : (0.0), 0.0);
do {
$t191 = ($l9 === 0);
if ($t191) { break 1; }
$l6 = ($l7 + 56) & 0xFFFFFFFF;
do {
do {
$t192 = ($l1 === 0);
if ($t192) { break 1; }
$t193 = __loadF64($l7 + 40);
$t194 = __loadF64((($l7 + 88) & 0xFFFFFFFF));
$l23 = ($l5 * (0.06)) + ($t193 + $t194);
$t195 = __loadF64((($l7 + 80) & 0xFFFFFFFF));
$l24 = ($l21 - $t195) * (0.5);
break 2;
} while (false);
$t196 = __loadF64((($l7 + 88) & 0xFFFFFFFF));
$t197 = __loadF64($l7 + 40);
$t198 = F152::run(($l5 * (0.04)) + $t196, $t197 + ($l5 * (-0.2)));
$l23 = $t198;
$t199 = __loadF64($l7 + 24);
$l24 = $t199;
} while (false);
F1844::run(($l8 + 568) & 0xFFFFFFFF, $l6, $l24, $l23);
} while (false);
do {
$t200 = ($l15 === 0);
if ($t200) { break 1; }
$l6 = ($l7 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l9 = ($l6 + 4294967240) & 0xFFFFFFFF;
do {
do {
$t201 = ($l1 === 0);
if ($t201) { break 1; }
$t202 = __loadF64($l7 + 32);
$t203 = __loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$l23 = ($l5 * (0.06)) + ($t202 + $t203);
$t204 = __loadF64((($l6 + 4294967264) & 0xFFFFFFFF));
$l21 = ($l21 - $t204) * (0.5);
break 2;
} while (false);
$t205 = __loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$t206 = __loadF64($l7 + 32);
$t207 = F152::run(($l5 * (0.04)) + $t205, $t206 + ($l5 * (-0.08)));
$l23 = $t207;
$t208 = __loadF64($l7 + 24);
$l21 = $t208;
} while (false);
F1844::run(($l8 + 568) & 0xFFFFFFFF, $l9, $l21, -$l23);
} while (false);
$t209 = __loadF64($l8 + 592);
__storeF64($l8 + 592, ($l5 * (0.05)) + $t209);
__copy($__bloodpdfEngineM, $l0, ($l8 + 568) & 0xFFFFFFFF, 56);
} while (false);
$t210 = __loadI64($l8 + 536);
F1843::run($l7, $l12, $t210);
$t211 = ($l11 < 1);
if ($t211) { break 5; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t212 = __loadI64($l8 + 528);
$l10 = $t212;
$t213 = ($l10 === 2);
if ($t213) { break 1; }
$t214 = __loadI32($l8 + 520);
$t215 = __loadI64($l8 + 536);
F1843::run($t214, $l10, $t215);
do {
$t216 = ($l11 < 1);
if ($t216) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 5;
} while (false);
$l7 = 0;
do {
$t217 = ($l12 !== 5);
if ($t217) { break 1; }
$t218 = F21::run($l14, 1050880, 5);
$l7 = (int)(($t218 === 0));
} while (false);
do {
$t219 = ($l11 < 1);
if ($t219) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
$t220 = __loadI32($l8 + 520);
$l6 = $t220;
do {
$t221 = ($l7 === 0);
if ($t221) { break 1; }
F1845::run(($l8 + 280) & 0xFFFFFFFF, $l6, $l5);
__fill($__bloodpdfEngineM, ($l8 + 224) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 272, 1);
$t222 = __loadF64((($l6 + 80) & 0xFFFFFFFF));
F1844::run(($l8 + 224) & 0xFFFFFFFF, ($l8 + 280) & 0xFFFFFFFF, $t222, 0.0);
$t223 = __loadF64($l8 + 320);
$l21 = $t223;
$t224 = __loadF64($l8 + 312);
$l5 = $t224;
$t225 = __loadI32($l8 + 280);
$t226 = __loadI64($l8 + 288);
$t227 = __loadI64($l8 + 296);
F1169::run($t225, $t226, $t227);
$t228 = __loadF64((($l6 + 96) & 0xFFFFFFFF));
F1844::run(($l8 + 224) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, 0.0, ((($l5 + $l21) * (0.45)) - $l5) - $t228);
$t229 = __loadI64($l8 + 536);
F1843::run($l6, 2, $t229);
__copy($__bloodpdfEngineM, $l0, ($l8 + 224) & 0xFFFFFFFF, 56);
break 5;
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 568) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 616, 1);
$t230 = __loadF64($l6 + 24);
$l23 = $t230;
$t231 = __loadF64((($l6 + 80) & 0xFFFFFFFF));
$l24 = $t231;
$t232 = F152::run($l23, $l24);
$l21 = ($l5 * (0.28)) + $t232;
$t233 = __loadF64($l6 + 40);
$t234 = ($l21 - $l23) * (0.5);
$l23 = $l5 * (0.09);
F1844::run(($l8 + 568) & 0xFFFFFFFF, $l6, $t234, (-$t233) - $l23);
$t235 = __loadF64((($l6 + 88) & 0xFFFFFFFF));
F1844::run(($l8 + 568) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, ($l21 - $l24) * (0.5), $l23 + $t235);
F1846::run(($l8 + 568) & 0xFFFFFFFF, $l5 * (0.04), 0.0, $l21 + ($l5 * (-0.08)), $l5 * (0.065));
__storeF64($l8 + 592, $l21);
__copy($__bloodpdfEngineM, $l0, ($l8 + 568) & 0xFFFFFFFF, 56);
$t236 = __loadI64($l8 + 536);
F1843::run($l6, 2, $t236);
break 4;
} while (false);
F474::run(($l8 + 72) & 0xFFFFFFFF, $l1, $l6);
$t237 = __loadI64($l8 + 88);
$l17 = $t237;
__storeI64($l8 + 376, $l17);
$t238 = __loadI64($l8 + 80);
$l22 = $t238;
__storeI64($l8 + 368, $l22);
$t239 = __loadI64($l8 + 72);
__storeI64($l8 + 360, $t239);
do {
$t240 = __loadI64($l7);
$l25 = $t240;
$l22 = (($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l22;
$t241 = !__ltu64($l25, $l22);
if ($t241) { break 1; }
do {
$t242 = ($l17 < 1);
if ($t242) { break 1; }
F64::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
do {
$t243 = __loadI64($l8 + 456);
$t244 = ($t243 === 0);
if ($t244) { break 1; }
$t245 = __loadI6432U($l8 + 440);
F85::run($t245);
} while (false);
$t246 = __loadI32($l8 + 464);
$t247 = __loadI64($l8 + 472);
$t248 = __loadI64($l8 + 480);
F1169::run($t246, $t247, $t248);
$t249 = __loadI32($l8 + 520);
$t250 = __loadI64($l8 + 528);
$t251 = __loadI64($l8 + 536);
F1843::run($t249, $t250, $t251);
do {
$t252 = ($l11 < 1);
if ($t252) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 4;
} while (false);
__storeI64($l7, __sub64($l25, $l22));
do {
do {
do {
$t253 = $l19;
if ($t253) { break 1; }
F65::run(($l8 + 48) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF);
$t254 = __loadI64($l8 + 64);
$l17 = $t254;
__storeI64($l8 + 192, $l17);
$t255 = __loadI64($l8 + 56);
$l22 = $t255;
__storeI64($l8 + 184, $l22);
$t256 = __loadI64($l8 + 48);
__storeI64($l8 + 176, $t256);
$t257 = __loadI64($l8 + 376);
$t258 = ($t257 >= 1);
if ($t258) { break 2; }
break 3;
} while (false);
do {
$t259 = __loadI64($l8 + 448);
$l25 = $t259;
$l22 = __add64($l25, $l22);
$t260 = __ltu64($l22, $l25);
if ($t260) { break 1; }
do {
$t261 = !__ltu64(4096, $l22);
if ($t261) { break 1; }
do {
$t262 = ($l17 < 1);
if ($t262) { break 1; }
F64::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
do {
$t263 = __loadI64($l8 + 456);
$t264 = ($t263 === 0);
if ($t264) { break 1; }
$t265 = __loadI6432U($l8 + 440);
F85::run($t265);
} while (false);
$t266 = __loadI32($l8 + 464);
$t267 = __loadI64($l8 + 472);
$t268 = __loadI64($l8 + 480);
F1169::run($t266, $t267, $t268);
$t269 = __loadI32($l8 + 520);
$t270 = __loadI64($l8 + 528);
$t271 = __loadI64($l8 + 536);
F1843::run($t269, $t270, $t271);
do {
$t272 = ($l11 < 1);
if ($t272) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 7;
} while (false);
F189::run(($l8 + 440) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF);
$t273 = __loadI64($l8 + 376);
$t274 = ($t273 < 1);
if ($t274) { break 4; }
F64::run(($l8 + 360) & 0xFFFFFFFF);
break 4;
} while (false);
F45::run(2010205049, 296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
$l22 = (($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $l22;
do {
$t275 = ($l17 < 1);
if ($t275) { break 1; }
F64::run(($l8 + 176) & 0xFFFFFFFF);
} while (false);
$t276 = ($l22 === 0);
if ($t276) { break 1; }
do {
$t277 = __loadI64($l8 + 456);
$t278 = ($t277 === 0);
if ($t278) { break 1; }
$t279 = __loadI6432U($l8 + 440);
F85::run($t279);
} while (false);
$t280 = __loadI32($l8 + 464);
$t281 = __loadI64($l8 + 472);
$t282 = __loadI64($l8 + 480);
F1169::run($t280, $t281, $t282);
$t283 = __loadI32($l8 + 520);
$t284 = __loadI64($l8 + 528);
$t285 = __loadI64($l8 + 536);
F1843::run($t283, $t284, $t285);
do {
$t286 = ($l11 < 1);
if ($t286) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 3;
} while (false);
$t287 = __loadI32((($l9 + 8) & 0xFFFFFFFF));
$l6 = $t287;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l8 + 624) & 0xFFFFFFFF;
}
}
