<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1786 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l6 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI64((($l3 + 528) & 0xFFFFFFFF));
$l7 = $t0;
$l8 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === 0);
if ($t1) { break 2; }
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
$t2 = (($l5 & 1) === 0);
if ($t2) { break 1; }
$l10 = 1;
do {
if (($addr = $l3 + 320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = $t3;
if ($t4) { break 1; }
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t5;
} while (false);
do {
if (($addr = $l3 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
if (($addr = $l3 + 601) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 <= 16777215);
if ($t9) { break 1; }
if (($addr = $l3 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t11 = (((int)(($t10 > (0.0)))) === 0);
if ($t11) { break 1; }
$l11 = 1;
break 2;
} while (false);
$l11 = 0;
} while (false);
do {
do {
$t12 = (($l8 & 1) === 0);
if ($t12) { break 1; }
do {
do {
if (($addr = $l3 + 400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = $t13;
if ($t14) { break 1; }
if (($addr = $l3 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t15;
if ($t16) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
if (($addr = $l3 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t18 = (((int)(($t17 > (0.0)))) === 0);
if ($t18) { break 1; }
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t20 = (((int)(($t19 > (0.0)))) === 0);
if ($t20) { break 1; }
$l9 = 1;
} while (false);
if (($addr = $l3 + 605) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
if (($addr = $l3 + 606) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 <= 16777215);
if ($t24) { break 1; }
if (($addr = $l3 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t26 = (((int)(($t25 > (0.0)))) === 0);
if ($t26) { break 1; }
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t28 = (((int)(($t27 > (0.0)))) === 0);
if ($t28) { break 1; }
$l12 = 1;
break 2;
} while (false);
$t29 = (($l10 | ($l9 | $l11)) !== 1);
if ($t29) { break 3; }
$l12 = 0;
} while (false);
do {
if (($addr = $l3 + 613) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = (($l8 & ($l5 & (($l9 | $l12) & (($l10 | $l11) & $t30)))) !== 1);
if ($t31) { break 1; }
$l8 = 0;
F1786::run($l0, $l1, $l2, $l3, $l4, 0);
$l5 = 1;
continue 2;
} while (false);
break;
}
$l13 = $l10 ^ 1;
$l10 = 0;
$l8 = 0;
do {
$t32 = (($l5 & 1) === 0);
if ($t32) { break 1; }
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l3 + 320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
if (($addr = $l3 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t35;
F1787::run(($l6 + 528) & 0xFFFFFFFF, $l8, $l7);
$l10 = ($l3 + 328) & 0xFFFFFFFF;
F1417::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 528) & 0xFFFFFFFF, $l4, $l10);
if (($addr = $l6 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 === 1);
if ($t37) { break 2; }
$t38 = __loadI64((($l3 + 336) & 0xFFFFFFFF));
$l14 = $t38;
$t39 = ($l14 === 0);
if ($t39) { break 6; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t41 = __loadI32((((($t40 + (__mul32((($l14 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l8 = $t41;
break 4;
} while (false);
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = $t42;
if ($t43) { break 2; }
break 5;
} while (false);
if (($addr = $l6 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t44;
if (($addr = $l6 + 372) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t45;
if (($addr = $l6 + 368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t46;
if (($addr = $l6 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t47;
if (($addr = $l6 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t48;
F98::run($l2, 1094001, 2);
$l10 = 0;
if (($addr = $l3 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1788::run($l0, $l1, $l2, $l19, $l18, $t49, 0, $l17, $l16);
F1431::run($l2, $l8, $l7, $l4);
if (($addr = $l3 + 610) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t50;
F98::run($l2, ($l8) ? 1094039 : 1094034, ($l8) ? 5 : 4);
F1475::run($l2, $l15);
break 5;
} while (false);
if (($addr = $l3 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t51;
F1787::run(($l6 + 496) & 0xFFFFFFFF, $l10, $l7);
F909::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 496) & 0xFFFFFFFF, $l4, ($l3 + 8) & 0xFFFFFFFF, 0.0);
if (($addr = $l6 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$t53 = ($t52 === 1);
if ($t53) { break 2; }
$t54 = __loadI64((($l3 + 72) & 0xFFFFFFFF));
$l14 = $t54;
$t55 = ($l14 === 0);
if ($t55) { break 3; }
if (($addr = $l3 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t57 = __loadI32((((($t56 + (__mul32((($l14 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l8 = $t57;
} while (false);
$l10 = 1;
break 4;
} while (false);
if (($addr = $l6 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t58;
__copy($__bloodpdfEngineM, ($l6 + 441) & 0xFFFFFFFF, ($l6 + 353) & 0xFFFFFFFF, 55);
if (($addr = $l6 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t59;
if (($addr = $l6 + 428) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t60;
if (($addr = $l6 + 424) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t61;
if (($addr = $l6 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t62;
if (($addr = $l6 + 408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t63;
F98::run($l2, 1094001, 2);
F1431::run($l2, $l10, $l7, $l4);
if (($addr = $l3 + 610) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t64;
F98::run($l2, ($l10) ? 1094039 : 1094034, ($l10) ? 5 : 4);
$l10 = 0;
if (($addr = $l3 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1788::run($l0, $l1, $l2, $l19, $l18, $t65, 0, $l17, $l16);
do {
$t66 = ($l8 !== 1);
if ($t66) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 296) & 0xFFFFFFFF, ($l6 + 448) & 0xFFFFFFFF, 48);
F1430::run($l2, ($l6 + 296) & 0xFFFFFFFF);
} while (false);
F1475::run($l2, $l15);
break 2;
} while (false);
$l10 = 0;
} while (false);
$l8 = 0;
} while (false);
do {
$t67 = (($l11 & $l13) !== 1);
if ($t67) { break 1; }
$t68 = __loadI6432U($l3 + 600);
$l14 = $t68;
$t69 = __loadI648U((($l3 + 604) & 0xFFFFFFFF));
$l8 = ((__shru64(($l14 | ($t69 << (32 & 63))), 8)) & 0xFFFFFFFF);
$l10 = ($l14 & 0xFFFFFFFF);
} while (false);
$l13 = $l9 ^ 1;
do {
do {
do {
do {
$t70 = (($l5 & ((int)((($l10 & 255) === 1)))) !== 1);
if ($t70) { break 1; }
$t71 = ($l8 < 16777216);
if ($t71) { break 1; }
if (($addr = $l3 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t72;
$t73 = (((int)(($l18 > (0.0)))) === 0);
if ($t73) { break 1; }
$l11 = 1;
do {
$t74 = (($l12 & $l13) === 0);
if ($t74) { break 1; }
$l5 = 1;
break 3;
} while (false);
do {
if (($addr = $l3 + 480) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$t76 = $t75;
if ($t76) { break 1; }
$l5 = 0;
break 3;
} while (false);
__storeI32($l6 + 292, $l8);
F98::run($l2, 1094001, 2);
$l10 = ($l3 + 488) & 0xFFFFFFFF;
do {
$l18 = (__fdiv(((float)($l8 >> (24 & 31))), (255.0))) * $l18;
$t77 = (((int)(($l18 < (0.999)))) === 0);
if ($t77) { break 1; }
$t78 = F896::run($l0, $l1, $l18, $l18);
F1426::run($l2, $t78);
} while (false);
if (($addr = $l3 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1431::run($l2, $t79, $l7, $l4);
if (($addr = $l3 + 610) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t80;
F98::run($l2, ($l3) ? 1094039 : 1094034, ($l3) ? 5 : 4);
F1442::run($l2, ($l6 + 292) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l6 + 56) & 0xFFFFFFFF, 0, 64);
__storeI64($l6 + 96, -4647714812233515008);
__storeI64($l6 + 88, -4647714812233515008);
F1420::run($l2, $l10, ($l6 + 56) & 0xFFFFFFFF, $l4, 8);
F98::run($l2, 1094848, 4);
break 5;
} while (false);
$t81 = (($l12 & $l13) !== 1);
if ($t81) { break 3; }
$l11 = 0;
$l5 = 1;
$t82 = __loadI64((($l3 + 552) & 0xFFFFFFFF));
$l14 = $t82;
$t83 = ($l14 === 0);
if ($t83) { break 1; }
if (($addr = $l3 + 611) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = $t84;
if ($t85) { break 1; }
if (($addr = $l3 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t86;
$t87 = (((int)(($l20 > (0.0)))) === 0);
if ($t87) { break 1; }
$t88 = (((int)(($l20 <= (1.5)))) === 0);
if ($t88) { break 1; }
$t89 = ($l7 !== 2);
if ($t89) { break 1; }
$l5 = 1;
if (($addr = $l3 + 605) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
$t91 = ($t90 !== 1);
if ($t91) { break 1; }
if (($addr = $l3 + 606) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t92;
__storeI32($l6 + 288, $l13);
if (($addr = $l3 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t93;
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
$t95 = $t94;
if ($t95) { break 1; }
$l5 = 1;
$t96 = __loadI328U((($l12 + 56) & 0xFFFFFFFF));
$t97 = ($t96 !== 1);
if ($t97) { break 1; }
$t98 = __loadF64((($l12 + 72) & 0xFFFFFFFF));
$l21 = $t98;
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t99;
$l23 = \abs(($l21 - $l22));
$t100 = __loadF64((($l12 + 64) & 0xFFFFFFFF));
$l24 = $t100;
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t101;
$l26 = \abs(($l24 - $l25));
$l15 = ((int)(($l23 < (0.0001)))) & ((int)(($l26 > (0.0001))));
do {
$t102 = ((int)(($l26 < (0.0001)))) & ((int)(($l23 > (0.0001))));
if ($t102) { break 1; }
$t103 = ($l15 === 0);
if ($t103) { break 2; }
} while (false);
$l13 = $l13 >> (24 & 31);
if (($addr = $l3 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t104;
$l27 = $l14;
$l28 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t105 = ($l27 === 0);
if ($t105) { break 2; }
do {
do {
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t106;
$t107 = (((int)(($l18 >= (0.0)))) === 0);
if ($t107) { break 1; }
$t108 = ($l18 != (0.0));
if ($t108) { break 2; }
} while (false);
$l18 = 0.0;
} while (false);
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$l28 = $l28 + $l18;
continue 1;
}
} while (false);
$t109 = (((int)(($l28 > (0.0001)))) === 0);
if ($t109) { break 1; }
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t110;
if (($addr = $l3 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t111;
F98::run($l2, 1094001, 2);
$t112 = F22::run($l18, $l28);
$l18 = $t112;
$l30 = (($l18 < (0.0))) ? ($l28 + $l18) : $l18;
$l28 = ($l15) ? $l26 : $l23;
$l10 = (int)(($l21 >= $l22));
$l11 = (int)(($l24 >= $l25));
do {
$l18 = $l29 * (__fdiv(((float)$l13), (255.0)));
$t113 = (((int)(($l18 < (0.999)))) === 0);
if ($t113) { break 1; }
$t114 = F896::run($l0, $l1, $l18, $l18);
F1426::run($l2, $t114);
} while (false);
$l29 = ($l10) ? (1.0) : (-1.0);
$l31 = ($l11) ? (1.0) : (-1.0);
F1442::run($l2, ($l6 + 288) & 0xFFFFFFFF);
$l18 = $l20 * (0.5);
$l32 = $l18 + $l22;
$l33 = $l22 - $l18;
$l34 = $l18 + $l25;
$l35 = $l25 - $l18;
$l36 = \unpack('q', \pack('e', $l28))[1];
$l18 = -$l30;
$l10 = 0;
$l27 = 0;
$l37 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t115 = (((int)(($l18 < $l28))) === 0);
if ($t115) { break 2; }
$l23 = 0.0;
$l26 = 0.0;
do {
if (($addr = $l3 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t117 = __loadF64((($t116 + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t117;
$t118 = (((int)(($l20 >= (0.0)))) === 0);
if ($t118) { break 1; }
$l26 = $l20;
$t119 = ($l20 != (0.0));
if ($t119) { break 1; }
$l26 = 0.0;
} while (false);
do {
$t120 = (((int)(($l18 >= (0.0)))) === 0);
if ($t120) { break 1; }
$l23 = $l18;
$t121 = ($l18 != (0.0));
if ($t121) { break 1; }
$l23 = 0.0;
} while (false);
$l20 = $l28;
do {
$l18 = $l18 + $l26;
$t122 = ($l28 < $l18);
if ($t122) { break 1; }
$l20 = $l28;
$t123 = ($l18 != $l18);
if ($t123) { break 1; }
$l20 = $l18;
$t124 = ($l28 != $l18);
if ($t124) { break 1; }
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | $l36)))[1];
} while (false);
do {
$t125 = (($l37 & 1) & 0xFFFFFFFF);
if ($t125) { break 1; }
$t126 = (((int)(($l20 > ($l23 + (0.0001))))) === 0);
if ($t126) { break 1; }
do {
do {
do {
$t127 = ($l15 === 0);
if ($t127) { break 1; }
$l23 = $l25 + ($l31 * $l23);
$l21 = $l23;
do {
$l20 = $l25 + ($l31 * $l20);
$t128 = ($l23 < $l20);
if ($t128) { break 1; }
$l21 = $l23;
$t129 = ($l20 != $l20);
if ($t129) { break 1; }
$l21 = $l20;
$t130 = ($l23 != $l20);
if ($t130) { break 1; }
$l21 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l23))[1]))))[1];
} while (false);
$t131 = ($l23 > $l20);
if ($t131) { break 2; }
$t132 = ($l20 != $l20);
if ($t132) { break 2; }
do {
$t133 = ($l23 == $l20);
if ($t133) { break 1; }
$l24 = $l33;
$l23 = $l20;
$l26 = $l32;
break 4;
} while (false);
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
break 2;
} while (false);
$l26 = $l22 + ($l29 * $l23);
$l24 = $l26;
do {
$l20 = $l22 + ($l29 * $l20);
$t134 = ($l26 < $l20);
if ($t134) { break 1; }
$l24 = $l26;
$t135 = ($l20 != $l20);
if ($t135) { break 1; }
$l24 = $l20;
$t136 = ($l26 != $l20);
if ($t136) { break 1; }
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
do {
$t137 = ($l26 > $l20);
if ($t137) { break 1; }
$t138 = ($l20 != $l20);
if ($t138) { break 1; }
do {
$t139 = ($l26 == $l20);
if ($t139) { break 1; }
$l21 = $l35;
$l23 = $l34;
$l26 = $l20;
break 4;
} while (false);
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
$l21 = $l35;
$l23 = $l34;
break 2;
} while (false);
$l24 = $l33;
$l26 = $l32;
} while (false);
$l20 = $l4 - $l24;
$l26 = $l4 - $l26;
F1438::run($l2, $l21, $l20, $l23, $l20, $l23, $l26, $l21, $l26, 1244352, 1244184, 1225104);
$l10 = 1;
} while (false);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l27 = (($l27 === $l14)) ? 0 : $l27;
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : __add64($l37, 1));
$t140 = ($l37 !== 4097);
if ($t140) { continue 1; }
break;
}
} while (false);
$t141 = (($l10 & 1) === 0);
if ($t141) { break 2; }
F98::run($l2, 1094205, 2);
break 2;
} while (false);
F98::run($l2, 1094001, 2);
$l20 = 1.0;
$l18 = 1.0;
do {
$t142 = (($l10 & 255) !== 1);
if ($t142) { break 1; }
if (($addr = $l3 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = (__fdiv(((float)($l8 >> (24 & 31))), (255.0))) * $t143;
} while (false);
do {
if (($addr = $l3 + 605) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t144 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t144;
$t145 = ($l12 !== 1);
if ($t145) { break 1; }
if (($addr = $l3 + 609) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = (__fdiv(((float)$t146), (255.0))) * $t147;
} while (false);
do {
do {
$t148 = $l11 & ((int)(($l18 < (0.999))));
if ($t148) { break 1; }
$t149 = (($l5 & ((int)(($l20 < (0.999))))) === 0);
if ($t149) { break 2; }
} while (false);
$t150 = F896::run($l0, $l1, $l18, $l20);
F1426::run($l2, $t150);
} while (false);
do {
$t151 = (($l11 & ((int)((($l10 & 255) === 1)))) !== 1);
if ($t151) { break 1; }
__storeI32($l6 + 284, $l8);
F1442::run($l2, ($l6 + 284) & 0xFFFFFFFF);
} while (false);
do {
$t152 = ($l5 === 0);
if ($t152) { break 1; }
do {
$t153 = ($l12 !== 1);
if ($t153) { break 1; }
if (($addr = $l3 + 606) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 280, $t154);
F1445::run($l2, ($l6 + 280) & 0xFFFFFFFF);
} while (false);
F1789::run($l2, $l3);
} while (false);
if (($addr = $l3 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1431::run($l2, $t155, $l7, $l4);
do {
do {
do {
$t156 = $l5 & $l11;
if ($t156) { break 1; }
$t157 = ($l11 === 0);
if ($t157) { break 2; }
if (($addr = $l3 + 610) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t158 = \ord($__bloodpdfEngineM[$addr]);
$t159 = ($t158 === 0);
if ($t159) { break 3; }
F98::run($l2, 1097053, 3);
break 4;
} while (false);
do {
if (($addr = $l3 + 610) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t160 = \ord($__bloodpdfEngineM[$addr]);
$t161 = ($t160 !== 1);
if ($t161) { break 1; }
F98::run($l2, 1097057, 3);
break 4;
} while (false);
F98::run($l2, 1094972, 2);
break 3;
} while (false);
F98::run($l2, 1094831, 2);
break 2;
} while (false);
F98::run($l2, 1094205, 2);
} while (false);
F98::run($l2, 1094861, 2);
} while (false);
$t162 = ($l9 === 0);
if ($t162) { break 1; }
if (($addr = $l3 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t163;
F1787::run(($l6 + 248) & 0xFFFFFFFF, $l9, $l7);
if (($addr = $l3 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t164;
if (($addr = $l3 + 612) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t165 = \ord($__bloodpdfEngineM[$addr]);
$l18 = ($t165) ? $l18 : ($l18 * (5.0));
do {
do {
if (($addr = $l3 + 400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t166 = \ord($__bloodpdfEngineM[$addr]);
$t167 = ($t166 === 0);
if ($t167) { break 1; }
if (($addr = $l6 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t168;
if (($addr = $l3 + 473) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t169 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t169;
__storeF64($l6 + 224, ($l10) ? ($l20 - $l18) : $l20);
if (($addr = $l6 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t170;
__storeF64($l6 + 216, ($l10) ? ($l20 - $l18) : $l20);
$l18 = $l18 + $l18;
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t171;
__storeF64($l6 + 240, ($l10) ? ($l18 + $l20) : $l20);
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t172;
__storeF64($l6 + 232, ($l10) ? ($l18 + $l20) : $l20);
$l10 = ($l3 + 408) & 0xFFFFFFFF;
F1417::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 216) & 0xFFFFFFFF, $l4, $l10);
do {
if (($addr = $l6 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t173 = \ord($__bloodpdfEngineM[$addr]);
$t174 = ($t173 !== 1);
if ($t174) { break 1; }
__storeI328($l6, 0);
if (($addr = $l6 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t178 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 372) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1790::run($l0, $l1, $l2, $l3, $l4, $t175, $l6, $t176, $t177, $t178, $t179);
break 4;
} while (false);
$t180 = __loadI64((($l3 + 416) & 0xFFFFFFFF));
$l14 = $t180;
$t181 = (((int)(($l14 === 0))) === 0);
if ($t181) { break 2; }
break 3;
} while (false);
if (($addr = $l3 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t182 = \ord($__bloodpdfEngineM[$addr]);
$t183 = ($t182 === 0);
if ($t183) { break 2; }
F909::run(($l6 + 344) & 0xFFFFFFFF, $l0, $l1, ($l6 + 248) & 0xFFFFFFFF, $l4, ($l3 + 168) & 0xFFFFFFFF, $l18);
do {
if (($addr = $l6 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t184 = \ord($__bloodpdfEngineM[$addr]);
$t185 = ($t184 !== 1);
if ($t185) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 128) & 0xFFFFFFFF, ($l6 + 352) & 0xFFFFFFFF, 88);
if (($addr = $l6 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t187 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t189 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1790::run($l0, $l1, $l2, $l3, $l4, $t186, ($l6 + 128) & 0xFFFFFFFF, $t187, $t188, $t189, $t190);
break 3;
} while (false);
$t191 = __loadI64((($l3 + 232) & 0xFFFFFFFF));
$l14 = $t191;
$t192 = ($l14 === 0);
if ($t192) { break 2; }
$l10 = ($l3 + 224) & 0xFFFFFFFF;
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t194 = __loadI32((((($t193 + (__mul32((($l14 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l10 = $t194;
__storeI32($l6 + 124, $l10);
$l10 = $l10 >> (24 & 31);
$t195 = ($l10 === 0);
if ($t195) { break 1; }
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = (__fdiv(((float)$l10), (255.0))) * $t196;
$t197 = (((int)(($l18 > (0.0)))) === 0);
if ($t197) { break 1; }
F98::run($l2, 1094001, 2);
do {
$t198 = (((int)(($l18 < (0.999)))) === 0);
if ($t198) { break 1; }
$t199 = F896::run($l0, $l1, 1.0, $l18);
F1426::run($l2, $t199);
} while (false);
F1445::run($l2, ($l6 + 124) & 0xFFFFFFFF);
F1789::run($l2, $l3);
F1431::run($l2, $l9, $l7, $l4);
F98::run($l2, 1094859, 4);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 560) & 0xFFFFFFFF;
}
}
