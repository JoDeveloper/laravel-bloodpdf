<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1764 {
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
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
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
__storeI32($l7 + 8, $l9);
F189::run(($l8 + 120) & 0xFFFFFFFF, $l1, $l2);
$t5 = __loadI64($l8 + 136);
$l11 = $t5;
__storeI64($l8 + 608, $l11);
$t6 = __loadI64($l8 + 128);
$l12 = $t6;
__storeI64($l8 + 600, $l12);
$t7 = __loadI32($l8 + 124);
__storeI32($l8 + 596, $t7);
$t8 = __loadI32($l8 + 120);
$l13 = $t8;
__storeI32($l8 + 592, $l13);
$l14 = (int)(($l11 < -6917529027641081856));
$l15 = ($l14) ? (($l8 + 592) & 0xFFFFFFFF) : $l13;
$l16 = 0;
$l17 = 1;
do {
do {
do {
do {
$l18 = ($l14) ? ((__shru64($l11, 56)) & 31) : $l12;
$l12 = __add64($l18, -2);
$t9 = !__ltu64(8, $l12);
if ($t9) { break 1; }
$l14 = 1;
break 2;
} while (false);
$l14 = 1;
do {
do {
do {
do {
do {
do {
$t10 = ($l12 & 0xFFFFFFFF);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 7; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 6; } elseif ($t10 === 4) { break 4; } elseif ($t10 === 5) { break 3; } elseif ($t10 === 6) { break 7; } elseif ($t10 === 7) { break 7; } elseif ($t10 === 8) { break 5; } else { break 1; }
} while (false);
$l17 = 1;
$t11 = __loadI328U(((((($l11 < -6917529027641081856)) ? (($l8 + 592) & 0xFFFFFFFF) : $l13) + 1) & 0xFFFFFFFF));
$t12 = __loadI328U($l15);
$l13 = ((($t11 << (8 & 31)) & 0xFFFFFFFF) | $t12) & 65535;
$t13 = ($l13 === 26989);
if ($t13) { break 7; }
$t14 = ($l13 === 28269);
if ($t14) { break 7; }
$l14 = 1;
$l19 = 1;
$l20 = 1;
$t15 = ($l13 !== 28525);
if ($t15) { break 6; }
break 8;
} while (false);
$l16 = 0;
$l17 = 0;
do {
$t16 = __loadI32($l15);
$t17 = ($t16 === 1752457581);
if ($t17) { break 1; }
$t18 = __loadI32($l15);
$l17 = (int)(($t18 !== 2003792493));
} while (false);
$t19 = __loadI32($l15);
$l14 = $t19;
$l14 = ((int)(($l14 !== 1651864429))) & ((int)(($l14 !== 1886745453)));
break 5;
} while (false);
$l17 = 1;
$l16 = 0;
$l14 = 1;
$l19 = 0;
$l20 = 0;
$t20 = __loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 592) & 0xFFFFFFFF) : $l13) + 3) & 0xFFFFFFFF));
$t21 = __loadI6432U($l15);
$t22 = ((($t20 << (32 & 63)) | $t21) !== 8103509970918929261);
if ($t22) { break 4; }
break 6;
} while (false);
$l17 = 1;
$l16 = 0;
$l14 = 1;
$l19 = 0;
$l20 = 0;
$t23 = __loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 592) & 0xFFFFFFFF) : $l13) + 2) & 0xFFFFFFFF));
$t24 = __loadI6432U($l15);
$t25 = ((($t23 << (32 & 63)) | $t24) !== 8243105118265701741);
if ($t25) { break 3; }
break 5;
} while (false);
$l17 = 1;
$l16 = 0;
$l14 = 1;
$l19 = 0;
$l20 = 0;
$t26 = F20::run($l15, 266234, 10);
$t27 = ($t26 === 0);
if ($t27) { break 4; }
break 2;
} while (false);
$l14 = 1;
$l19 = 0;
$t28 = F20::run($l15, 263578, 5);
$l17 = (int)(($t28 !== 0));
$t29 = __loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 592) & 0xFFFFFFFF) : $l13) + 1) & 0xFFFFFFFF));
$t30 = __loadI6432U($l15);
$l12 = ($t29 << (32 & 63)) | $t30;
$l16 = (int)(($l12 === 8392569456515445869));
$l20 = $l16;
$t31 = ($l12 === 8243124913787268973);
if ($t31) { break 3; }
} while (false);
do {
$t32 = ($l17 === 0);
if ($t32) { break 1; }
$t33 = ($l14 === 0);
if ($t33) { break 1; }
$l19 = $l14;
$l20 = $l16;
$t34 = $l16;
if ($t34) { break 3; }
do {
do {
$l12 = __add64($l18, -5);
$t35 = __ltu64(4, $l12);
if ($t35) { break 1; }
do {
do {
do {
$t36 = ($l12 & 0xFFFFFFFF);
if ($t36 === 0) { break 1; } elseif ($t36 === 1) { break 4; } elseif ($t36 === 2) { break 4; } elseif ($t36 === 3) { break 4; } elseif ($t36 === 4) { break 2; } else { break 1; }
} while (false);
$l20 = 0;
$l19 = 1;
$t37 = F20::run($l15, 272297, 5);
$t38 = $t37;
if ($t38) { break 2; }
break 4;
} while (false);
$t39 = F20::run($l15, 265980, 9);
$t40 = $t39;
if ($t40) { break 2; }
$l20 = 0;
$l19 = 1;
break 3;
} while (false);
$l17 = 1;
$t41 = F20::run($l15, 263828, 5);
$t42 = ($t41 === 0);
if ($t42) { break 5; }
} while (false);
do {
$t43 = ($l11 < 1);
if ($t43) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 5;
} while (false);
$l17 = 1;
break 3;
} while (false);
$l19 = $l14;
$l20 = $l16;
break 2;
} while (false);
$l19 = 1;
$l20 = 1;
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 536) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 584, 1);
F520::run(($l8 + 504) & 0xFFFFFFFF, 16);
$l21 = ($l6 + 1) & 0xFFFFFFFF;
$t44 = __loadI32($l1 + 144);
$l6 = ((($t44 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l22 = 0;
$l23 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = __loadI32($l6);
$l13 = $t45;
$l6 = $l13;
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
$t46 = ($l6 === 4294967295);
if ($t46) { break 2; }
do {
$t47 = $l9;
if ($t47) { break 1; }
F118::run(($l8 + 504) & 0xFFFFFFFF);
$t48 = __loadI32($l8 + 536);
$t49 = __loadI64($l8 + 544);
$t50 = __loadI64($l8 + 552);
F1436::run($t48, $t49, $t50);
F1766::run($l22, $l12, $l23);
do {
$t51 = ($l11 < 1);
if ($t51) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 13;
} while (false);
$t52 = !__ltu64($l6, $l10);
if ($t52) { break 3; }
do {
$t53 = __loadI32($l1 + 144);
$l14 = ($t53 + (__mul32($l6, 28))) & 0xFFFFFFFF;
$t54 = __loadI328U($l14 + 26);
$l16 = $t54;
$t55 = ($l16 !== 1);
if ($t55) { break 1; }
do {
$t56 = ($l18 === 9);
if ($t56) { break 1; }
$l6 = $l13;
break 11;
} while (false);
$t57 = F20::run($l15, 265980, 9);
$t58 = $t57;
if ($t58) { break 10; }
$t59 = ($l12 === 0);
if ($t59) { break 10; }
__storeI64($l8 + 256, 0);
__storeI64($l8 + 248, 10);
__storeI32($l8 + 244, 0);
__storeI32($l8 + 240, 267265);
do {
$t60 = F545::run($l1, $l6, ($l8 + 240) & 0xFFFFFFFF);
$t61 = $t60 & 1;
if ($t61) { break 1; }
__storeI64($l8 + 232, 0);
__storeI64($l8 + 224, 14);
__storeI32($l8 + 220, 0);
__storeI32($l8 + 216, 268265);
$t62 = F545::run($l1, $l6, ($l8 + 216) & 0xFFFFFFFF);
$t63 = (($t62 & 1) === 0);
if ($t63) { break 11; }
} while (false);
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
__storeI32($l7 + 8, $l9);
$t64 = __loadI32($l14 + 8);
$l6 = $t64;
continue 2;
} while (false);
break;
}
__storeI32($l7 + 8, ($l9 + 4294967295) & 0xFFFFFFFF);
$t65 = ($l16 !== 2);
if ($t65) { break 9; }
F1225::run(($l8 + 96) & 0xFFFFFFFF, $l1, $l6);
$t66 = __loadI64($l8 + 112);
$l24 = $t66;
__storeI64($l8 + 440, $l24);
$t67 = __loadI64($l8 + 104);
$l25 = $t67;
__storeI64($l8 + 432, $l25);
$t68 = __loadI64($l8 + 96);
__storeI64($l8 + 424, $t68);
do {
$t69 = __loadI64($l7);
$l26 = $t69;
$l25 = (($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $l25;
$t70 = !__ltu64($l26, $l25);
if ($t70) { break 1; }
do {
$t71 = ($l24 < 1);
if ($t71) { break 1; }
F61::run(($l8 + 424) & 0xFFFFFFFF);
} while (false);
F118::run(($l8 + 504) & 0xFFFFFFFF);
$t72 = __loadI32($l8 + 536);
$t73 = __loadI64($l8 + 544);
$t74 = __loadI64($l8 + 552);
F1436::run($t72, $t73, $t74);
F1766::run($l22, $l12, $l23);
do {
$t75 = ($l11 < 1);
if ($t75) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 12;
} while (false);
__storeI64($l7, __sub64($l26, $l25));
$t76 = $l20;
if ($t76) { break 5; }
F59::run(($l8 + 72) & 0xFFFFFFFF, ($l8 + 424) & 0xFFFFFFFF);
$t77 = __loadI64($l8 + 88);
$l24 = $t77;
__storeI64($l8 + 208, $l24);
$t78 = __loadI64($l8 + 80);
$l25 = $t78;
__storeI64($l8 + 200, $l25);
$t79 = __loadI64($l8 + 72);
__storeI64($l8 + 192, $t79);
$t80 = __loadI64($l8 + 440);
$t81 = ($t80 >= 1);
if ($t81) { break 6; }
break 7;
} while (false);
do {
$t82 = ($l20 === 0);
if ($t82) { break 1; }
$t83 = __loadI32($l8 + 536);
$t84 = __loadI64($l8 + 544);
$t85 = __loadI64($l8 + 552);
F1436::run($t83, $t84, $t85);
F1766::run($l22, $l12, $l23);
F567::run(($l8 + 32) & 0xFFFFFFFF, ($l8 + 504) & 0xFFFFFFFF);
__storeI32($l8 + 404, 0);
$t86 = __loadI64($l8 + 48);
$l12 = $t86;
__storeI64($l8 + 416, $l12);
$t87 = __loadI64($l8 + 40);
__storeI64($l8 + 408, $t87);
$t88 = __loadI32($l8 + 32);
__storeI32($l8 + 400, $t88);
F59::run(($l8 + 8) & 0xFFFFFFFF, ($l8 + 400) & 0xFFFFFFFF);
$t89 = __loadI64($l8 + 24);
$l10 = $t89;
$t90 = __loadI64($l8 + 16);
$l18 = $t90;
$t91 = __loadI32($l8 + 12);
$l9 = $t91;
$t92 = __loadI32($l8 + 8);
$l7 = $t92;
do {
$t93 = ($l12 < 1);
if ($t93) { break 1; }
F61::run(($l8 + 400) & 0xFFFFFFFF);
} while (false);
$l12 = 0;
__storeI64($l8 + 184, 0);
__storeI64($l8 + 176, 11);
__storeI32($l8 + 172, 0);
__storeI32($l8 + 168, 264278);
F157::run(($l8 + 616) & 0xFFFFFFFF, $l1, $l2, ($l8 + 168) & 0xFFFFFFFF);
do {
do {
$t94 = __loadI328U($l8 + 616);
$t95 = $t94;
if ($t95) { break 1; }
__storeI64($l8 + 268, 0);
__storeI32($l8 + 264, 309776);
__storeI64($l8 + 276, 0);
__storeI32($l8 + 284, 0);
$l23 = 0;
break 2;
} while (false);
$t96 = __loadI64($l8 + 640);
$l12 = $t96;
__storeI64($l8 + 280, $l12);
$t97 = __loadI64($l8 + 632);
$l23 = $t97;
__storeI64($l8 + 272, $l23);
$t98 = __loadI64($l8 + 624);
__storeI64($l8 + 264, $t98);
} while (false);
$l6 = 1;
do {
$l1 = (int)(($l12 < -6917529027641081856));
$t99 = ((($l1) ? ((__shru64($l12, 56)) & 31) : $l23) !== 6);
if ($t99) { break 1; }
$t100 = __loadI32($l8 + 264);
$t101 = F20::run(($l1) ? (($l8 + 264) & 0xFFFFFFFF) : $t100, 268421, 6);
$l6 = (int)(($t101 !== 0));
} while (false);
do {
$t102 = ($l12 < 1);
if ($t102) { break 1; }
F61::run(($l8 + 264) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 152, $l18);
__storeI32($l8 + 148, $l9);
__storeI32($l8 + 144, $l7);
__storeI64($l8 + 160, $l10);
F1765::run($l0, $l3, $l4, ($l8 + 592) & 0xFFFFFFFF, ($l8 + 144) & 0xFFFFFFFF, $l5, $l6);
do {
$t103 = ($l10 < 1);
if ($t103) { break 1; }
F61::run(($l8 + 144) & 0xFFFFFFFF);
} while (false);
$t104 = ($l11 < 1);
if ($t104) { break 11; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
break 11;
} while (false);
F118::run(($l8 + 504) & 0xFFFFFFFF);
do {
$t105 = $l17;
if ($t105) { break 1; }
F1766::run($l22, $l12, $l23);
$l6 = 1;
do {
$t106 = ($l18 !== 5);
if ($t106) { break 1; }
$t107 = F20::run($l15, 263578, 5);
$l6 = (int)(($t107 !== 0));
} while (false);
do {
$t108 = ($l11 < 1);
if ($t108) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
do {
$t109 = __loadI64($l8 + 544);
$l12 = $t109;
$t110 = $l6 | ((int)(($l12 === 0)));
if ($t110) { break 1; }
F1767::run($l0, ($l8 + 536) & 0xFFFFFFFF, $l5);
$t111 = __loadI32($l8 + 536);
$t112 = __loadI64($l8 + 552);
F1436::run($t111, $l12, $t112);
break 12;
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l8 + 536) & 0xFFFFFFFF, 56);
break 11;
} while (false);
$t113 = __loadI32($l8 + 536);
$t114 = __loadI64($l8 + 544);
$t115 = __loadI64($l8 + 552);
F1436::run($t113, $t114, $t115);
$t116 = ($l18 === 9);
if ($t116) { break 2; }
break 3;
} while (false);
F41::run(2010205049, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t117 = F20::run($l15, 265980, 9);
$t118 = $t117;
if ($t118) { break 1; }
do {
$t119 = ($l11 < 1);
if ($t119) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
do {
$t120 = ($l12 === 1);
if ($t120) { break 1; }
F1766::run($l22, $l12, $l23);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 9;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l22, 56);
F1766::run($l22, 0, $l23);
break 8;
} while (false);
do {
$t121 = $l19;
if ($t121) { break 1; }
$l10 = 2;
$l7 = 0;
do {
do {
$l18 = __add64($l18, -4);
$t122 = __ltu64(6, $l18);
if ($t122) { break 1; }
$l1 = 0;
$l9 = 0;
do {
do {
do {
do {
do {
$t123 = ($l18 & 0xFFFFFFFF);
if ($t123 === 0) { break 3; } elseif ($t123 === 1) { break 5; } elseif ($t123 === 2) { break 4; } elseif ($t123 === 3) { break 1; } elseif ($t123 === 4) { break 7; } elseif ($t123 === 5) { break 7; } elseif ($t123 === 6) { break 2; } else { break 3; }
} while (false);
$t124 = F20::run($l15, 266786, 7);
$t125 = $t124;
if ($t125) { break 5; }
$l10 = 3;
$l9 = 1;
$l1 = 0;
$l7 = 1;
break 6;
} while (false);
$t126 = F20::run($l15, 266234, 10);
$l6 = $t126;
$l10 = ($l6) ? 2 : 3;
$l1 = (int)(($l6 === 0));
$l9 = $l1;
$l7 = $l1;
break 5;
} while (false);
$t127 = __loadI32($l15);
$l6 = $t127;
$l7 = (int)(($l6 === 1886745453));
$l9 = (int)(($l6 === 1651864429));
$l1 = 0;
break 4;
} while (false);
$t128 = F20::run($l15, 266535, 6);
$t129 = $t128;
if ($t129) { break 2; }
$l1 = 1;
$l9 = 1;
break 3;
} while (false);
$t130 = F20::run($l15, 266245, 5);
$t131 = $t130;
if ($t131) { break 1; }
$l1 = 1;
$l9 = 0;
$l7 = 1;
break 2;
} while (false);
$l1 = 0;
$l9 = 0;
} while (false);
do {
do {
$t132 = ($l12 === $l10);
if ($t132) { break 1; }
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 2;
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 616) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 664, 1);
$l10 = __add64($l12, -1);
$l6 = ($l22 + 80) & 0xFFFFFFFF;
$t133 = __loadF64($l22 + 24);
$l27 = $t133;
$l28 = $l27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t134 = ($l10 === 0);
if ($t134) { break 2; }
$l10 = __add64($l10, -1);
$t135 = __loadF64($l6);
$t136 = F55::run($l28, $t135);
$l28 = $t136;
$l6 = ($l6 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1768::run(($l8 + 616) & 0xFFFFFFFF, $l22, ($l1) ? (($l28 - $l27) * (0.5)) : (0.0), 0.0);
do {
$t137 = ($l9 === 0);
if ($t137) { break 1; }
$l6 = ($l22 + 56) & 0xFFFFFFFF;
do {
do {
$t138 = ($l1 === 0);
if ($t138) { break 1; }
$t139 = __loadF64($l22 + 40);
$t140 = __loadF64((($l22 + 88) & 0xFFFFFFFF));
$l27 = ($l5 * (0.06)) + ($t139 + $t140);
$t141 = __loadF64((($l22 + 80) & 0xFFFFFFFF));
$l29 = ($l28 - $t141) * (0.5);
break 2;
} while (false);
$t142 = __loadF64((($l22 + 88) & 0xFFFFFFFF));
$t143 = __loadF64($l22 + 40);
$t144 = F55::run(($l5 * (0.04)) + $t142, $t143 + ($l5 * (-0.2)));
$l27 = $t144;
$t145 = __loadF64($l22 + 24);
$l29 = $t145;
} while (false);
F1768::run(($l8 + 616) & 0xFFFFFFFF, $l6, $l29, $l27);
} while (false);
do {
$t146 = ($l7 === 0);
if ($t146) { break 1; }
$l6 = ($l22 + (__mul32((($l12 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l9 = ($l6 + 4294967240) & 0xFFFFFFFF;
do {
do {
$t147 = ($l1 === 0);
if ($t147) { break 1; }
$t148 = __loadF64($l22 + 32);
$t149 = __loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$l27 = ($l5 * (0.06)) + ($t148 + $t149);
$t150 = __loadF64((($l6 + 4294967264) & 0xFFFFFFFF));
$l28 = ($l28 - $t150) * (0.5);
break 2;
} while (false);
$t151 = __loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$t152 = __loadF64($l22 + 32);
$t153 = F55::run(($l5 * (0.04)) + $t151, $t152 + ($l5 * (-0.08)));
$l27 = $t153;
$t154 = __loadF64($l22 + 24);
$l28 = $t154;
} while (false);
F1768::run(($l8 + 616) & 0xFFFFFFFF, $l9, $l28, -$l27);
} while (false);
$t155 = __loadF64($l8 + 640);
__storeF64($l8 + 640, ($l5 * (0.05)) + $t155);
__copy($__bloodpdfEngineM, $l0, ($l8 + 616) & 0xFFFFFFFF, 56);
} while (false);
F1766::run($l22, $l12, $l23);
$t156 = ($l11 < 1);
if ($t156) { break 8; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t157 = ($l12 === 2);
if ($t157) { break 1; }
F1766::run($l22, $l12, $l23);
do {
$t158 = ($l11 < 1);
if ($t158) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 8;
} while (false);
$l6 = 0;
do {
$t159 = ($l18 !== 5);
if ($t159) { break 1; }
$t160 = F20::run($l15, 263828, 5);
$l6 = (int)(($t160 === 0));
} while (false);
do {
$t161 = ($l11 < 1);
if ($t161) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
do {
$t162 = ($l6 === 0);
if ($t162) { break 1; }
F1767::run(($l8 + 344) & 0xFFFFFFFF, $l22, $l5);
__fill($__bloodpdfEngineM, ($l8 + 288) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 336, 1);
$t163 = __loadF64((($l22 + 80) & 0xFFFFFFFF));
F1768::run(($l8 + 288) & 0xFFFFFFFF, ($l8 + 344) & 0xFFFFFFFF, $t163, 0.0);
$t164 = __loadF64($l8 + 384);
$l28 = $t164;
$t165 = __loadF64($l8 + 376);
$l5 = $t165;
$t166 = __loadI32($l8 + 344);
$t167 = __loadI64($l8 + 352);
$t168 = __loadI64($l8 + 360);
F1436::run($t166, $t167, $t168);
$t169 = __loadF64((($l22 + 96) & 0xFFFFFFFF));
F1768::run(($l8 + 288) & 0xFFFFFFFF, ($l22 + 56) & 0xFFFFFFFF, 0.0, ((($l5 + $l28) * (0.45)) - $l5) - $t169);
F1766::run($l22, 2, $l23);
__copy($__bloodpdfEngineM, $l0, ($l8 + 288) & 0xFFFFFFFF, 56);
break 8;
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 616) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 664, 1);
$t170 = __loadF64($l22 + 24);
$l27 = $t170;
$t171 = __loadF64((($l22 + 80) & 0xFFFFFFFF));
$l29 = $t171;
$t172 = F55::run($l27, $l29);
$l28 = ($l5 * (0.28)) + $t172;
$t173 = __loadF64($l22 + 40);
$t174 = ($l28 - $l27) * (0.5);
$l27 = $l5 * (0.09);
F1768::run(($l8 + 616) & 0xFFFFFFFF, $l22, $t174, (-$t173) - $l27);
$t175 = __loadF64((($l22 + 88) & 0xFFFFFFFF));
F1768::run(($l8 + 616) & 0xFFFFFFFF, ($l22 + 56) & 0xFFFFFFFF, ($l28 - $l29) * (0.5), $l27 + $t175);
F1769::run(($l8 + 616) & 0xFFFFFFFF, $l5 * (0.04), 0.0, $l28 + ($l5 * (-0.08)), $l5 * (0.065));
__storeF64($l8 + 640, $l28);
__copy($__bloodpdfEngineM, $l0, ($l8 + 616) & 0xFFFFFFFF, 56);
F1766::run($l22, 2, $l23);
break 7;
} while (false);
do {
$t176 = __loadI64($l8 + 528);
$l26 = $t176;
$l25 = __add64($l26, $l25);
$t177 = __ltu64($l25, $l26);
if ($t177) { break 1; }
do {
$t178 = !__ltu64(4096, $l25);
if ($t178) { break 1; }
do {
$t179 = ($l24 < 1);
if ($t179) { break 1; }
F61::run(($l8 + 424) & 0xFFFFFFFF);
} while (false);
F118::run(($l8 + 504) & 0xFFFFFFFF);
$t180 = __loadI32($l8 + 536);
$t181 = __loadI64($l8 + 544);
$t182 = __loadI64($l8 + 552);
F1436::run($t180, $t181, $t182);
F1766::run($l22, $l12, $l23);
do {
$t183 = ($l11 < 1);
if ($t183) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 8;
} while (false);
F89::run(($l8 + 504) & 0xFFFFFFFF, ($l8 + 424) & 0xFFFFFFFF);
$t184 = __loadI64($l8 + 440);
$t185 = ($t184 < 1);
if ($t185) { break 5; }
F61::run(($l8 + 424) & 0xFFFFFFFF);
break 5;
} while (false);
F38::run(2010205049, 296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l8 + 424) & 0xFFFFFFFF);
} while (false);
$l25 = (($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $l25;
do {
$t186 = ($l24 < 1);
if ($t186) { break 1; }
F61::run(($l8 + 192) & 0xFFFFFFFF);
} while (false);
$t187 = ($l25 === 0);
if ($t187) { break 2; }
F118::run(($l8 + 504) & 0xFFFFFFFF);
$t188 = __loadI32($l8 + 536);
$t189 = __loadI64($l8 + 544);
$t190 = __loadI64($l8 + 552);
F1436::run($t188, $t189, $t190);
F1766::run($l22, $l12, $l23);
do {
$t191 = ($l11 < 1);
if ($t191) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 4;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t192 = $l20 | ($l17 & ((int)(__ltu64(2, $l12))));
if ($t192) { break 1; }
$t193 = ($l19 === 0);
if ($t193) { break 2; }
$l28 = $l5;
$t194 = ($l18 !== 5);
if ($t194) { break 8; }
$t195 = F20::run($l15, 263828, 5);
$t196 = $t195;
if ($t196) { break 3; }
$t197 = ($l12 === 0);
if ($t197) { break 3; }
break 5;
} while (false);
F118::run(($l8 + 504) & 0xFFFFFFFF);
$t198 = __loadI32($l8 + 536);
$t199 = __loadI64($l8 + 544);
$t200 = __loadI64($l8 + 552);
F1436::run($t198, $t199, $t200);
F1766::run($l22, $l12, $l23);
do {
$t201 = ($l11 < 1);
if ($t201) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 10;
} while (false);
$t202 = ($l12 !== 0);
if ($t202) { break 2; }
$l28 = $l5;
$t203 = ($l18 !== 5);
if ($t203) { break 6; }
} while (false);
$t204 = F20::run($l15, 272297, 5);
$l9 = ($t204) ? 0 : 4294967295;
break 3;
} while (false);
$l27 = 0.7;
$t205 = ($l18 !== 5);
if ($t205) { break 3; }
} while (false);
$l9 = 1;
} while (false);
$t206 = F20::run($l15, 272297, 5);
$l16 = $t206;
$l28 = $l5;
$t207 = (($l9 & 1) === 0);
if ($t207) { break 2; }
$l27 = ($l16) ? (0.7) : (0.91);
} while (false);
$l28 = 4.0;
do {
$l27 = $l5 * $l27;
$l24 = \unpack('q', \pack('e', $l27))[1];
$t208 = __ltu64(9218868437227405312, ($l24 & 9223372036854775807));
if ($t208) { break 1; }
do {
$t209 = (((int)(($l27 > (4.0)))) === 0);
if ($t209) { break 1; }
$l28 = $l27;
break 2;
} while (false);
$l28 = (($l27 < (4.0))) ? (4.0) : (\unpack('e', \pack('q', ($l24 & 4616189618054758400)))[1]);
} while (false);
$t210 = F54::run($l5, $l28);
$l28 = $t210;
} while (false);
F1764::run(($l8 + 448) & 0xFFFFFFFF, $l1, $l6, $l3, $l4, $l28, $l21, $l7);
do {
$t211 = __loadI328U($l8 + 496);
$t212 = $t211;
if ($t212) { break 1; }
$t213 = __loadI32($l8 + 448);
$t214 = __loadI64($l8 + 456);
$t215 = __loadI64($l8 + 464);
F1436::run($t213, $t214, $t215);
F118::run(($l8 + 504) & 0xFFFFFFFF);
$t216 = __loadI32($l8 + 536);
$t217 = __loadI64($l8 + 544);
$t218 = __loadI64($l8 + 552);
F1436::run($t216, $t217, $t218);
F1766::run($l22, $l12, $l23);
do {
$t219 = ($l11 < 1);
if ($t219) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 4;
} while (false);
do {
$t220 = $l17;
if ($t220) { break 1; }
$t221 = __loadF64($l8 + 560);
F1768::run(($l8 + 536) & 0xFFFFFFFF, ($l8 + 448) & 0xFFFFFFFF, $t221, 0.0);
$t222 = __loadI32($l8 + 448);
$t223 = __loadI64($l8 + 456);
$t224 = __loadI64($l8 + 464);
F1436::run($t222, $t223, $t224);
break 2;
} while (false);
do {
$t225 = __ltu64($l12, $l23);
if ($t225) { break 1; }
F68::run(($l8 + 56) & 0xFFFFFFFF, $l22, $l12, $l23, 56, 4020410099);
$t226 = __loadI32($l8 + 56);
$l22 = $t226;
$t227 = __loadI64($l8 + 64);
$l23 = $t227;
} while (false);
__copy($__bloodpdfEngineM, ($l22 + (__mul32((($l12 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, ($l8 + 448) & 0xFFFFFFFF, 56);
$l12 = __add64($l12, 1);
} while (false);
$l6 = ($l14 + 8) & 0xFFFFFFFF;
$t228 = __loadI32($l7 + 8);
$l9 = $t228;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l8 + 672) & 0xFFFFFFFF;
}
}
