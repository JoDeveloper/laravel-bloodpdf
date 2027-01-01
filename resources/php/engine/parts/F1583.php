<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1583 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__storeI64($l12 + 488, 0);
__storeI64($l12 + 480, 0);
__storeI64($l12 + 472, 0);
$l13 = ((($l12 + 408) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l12 + 440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l15 = ((($l12 + 344) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l12 + 376) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l12 + 312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ((($l12 + 128) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l19 = (($l12 + 256) & 0xFFFFFFFF) | 1;
$l20 = ($l12 + 268) & 0xFFFFFFFF;
$l21 = ((($l12 + 256) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
$l22 = 32;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 9; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 1; } elseif ($t2 === 4) { break 6; } elseif ($t2 === 5) { break 3; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 7; } elseif ($t2 === 8) { break 8; } elseif ($t2 === 9) { break 21; } elseif ($t2 === 10) { break 21; } elseif ($t2 === 11) { break 21; } elseif ($t2 === 12) { break 21; } elseif ($t2 === 13) { break 21; } elseif ($t2 === 14) { break 21; } elseif ($t2 === 15) { break 21; } else { break 4; }
} while (false);
$t3 = __loadI64((($l1 + 24) & 0xFFFFFFFF));
$l23 = $t3;
$t4 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l22 = (int)(($l23 < -6917529027641081856));
$t5 = ((($l22) ? (((($l23 >> 56) & 255)) & 31) : $t4) !== 5);
if ($t5) { break 20; }
$l24 = ($l1 + 8) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = F21::run(($l22) ? $l24 : $t6, 1058432, 5);
$t8 = $t7;
if ($t8) { break 20; }
$t9 = F1594::run(($l12 + 472) & 0xFFFFFFFF, $l5);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 20; }
break 22;
} while (false);
$l22 = 56;
} while (false);
$t11 = __loadI64((($l1 + 24) & 0xFFFFFFFF));
$l23 = $t11;
$t12 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l25 = (int)(($l23 < -6917529027641081856));
$l23 = __add64((($l25) ? (((($l23 >> 56) & 255)) & 31) : $t12), -4);
$t13 = ((1 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t13) { break 18; }
$l24 = ($l1 + 8) & 0xFFFFFFFF;
$t14 = __loadI328U((($l1 + $l22) & 0xFFFFFFFF));
$l22 = $t14;
do {
do {
$t15 = ($l23 & 0xFFFFFFFF);
if ($t15 === 0) { break 1; } elseif ($t15 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t17 = __loadI32((($l25) ? $l24 : $t16));
$t18 = ($t17 !== 1701273968);
if ($t18) { break 19; }
F807::run(($l12 + 80) & 0xFFFFFFFF, $l22, $l3);
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 200, $t19);
if (($addr = $l12 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 192, $t20);
if (($addr = $l12 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 184, $t21);
$t22 = F1594::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 184) & 0xFFFFFFFF);
$l22 = $t22;
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 < 1);
if ($t24) { break 15; }
F64::run(($l12 + 184) & 0xFFFFFFFF);
$t25 = (($l22 & 1) === 0);
if ($t25) { break 19; }
break 21;
} while (false);
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = F21::run(($l25) ? $l24 : $t26, 1053074, 5);
$t28 = $t27;
if ($t28) { break 18; }
F807::run(($l12 + 104) & 0xFFFFFFFF, $l22, $l4);
if (($addr = $l12 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 176, $t29);
if (($addr = $l12 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 168, $t30);
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 160, $t31);
$t32 = F1594::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 160) & 0xFFFFFFFF);
$l22 = $t32;
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 < 1);
if ($t34) { break 14; }
F64::run(($l12 + 160) & 0xFFFFFFFF);
$t35 = (($l22 & 1) === 0);
if ($t35) { break 18; }
break 20;
} while (false);
$t36 = F1594::run(($l12 + 472) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t37 = (($t36 & 1) === 0);
if ($t37) { break 17; }
break 19;
} while (false);
F1595::run(($l12 + 56) & 0xFFFFFFFF, $l4);
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 224, $t38);
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 216, $t39);
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 208, $t40);
$t41 = F1594::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 208) & 0xFFFFFFFF);
$l22 = $t41;
if (($addr = $l12 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 < 1);
if ($t43) { break 12; }
F64::run(($l12 + 208) & 0xFFFFFFFF);
$t44 = (($l22 & 1) === 0);
if ($t44) { break 16; }
break 18;
} while (false);
$l22 = ($l1 + 8) & 0xFFFFFFFF;
$t45 = __loadI328U((($l1 + 32) & 0xFFFFFFFF));
$t46 = $t45;
if ($t46 === 0) { break 7; } elseif ($t46 === 1) { break 4; } elseif ($t46 === 2) { break 6; } elseif ($t46 === 3) { break 5; } else { break 7; }
} while (false);
$t47 = F1594::run(($l12 + 472) & 0xFFFFFFFF, 1221280);
$t48 = (($t47 & 1) === 0);
if ($t48) { break 14; }
break 16;
} while (false);
$t49 = F1594::run(($l12 + 472) & 0xFFFFFFFF, 1221304);
$t50 = $t49 & 1;
if ($t50) { break 15; }
break 13;
} while (false);
F1595::run(($l12 + 32) & 0xFFFFFFFF, $l3);
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 248, $t51);
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 240, $t52);
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 232, $t53);
$t54 = F1594::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF);
$l22 = $t54;
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 < 1);
if ($t56) { break 8; }
F64::run(($l12 + 232) & 0xFFFFFFFF);
$t57 = (($l22 & 1) === 0);
if ($t57) { break 12; }
break 14;
} while (false);
F1596::run(($l12 + 256) & 0xFFFFFFFF, $l6, $l7, $l22);
if (($addr = $l12 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t58;
if (($addr = $l19 + 23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 151, $t59);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 144, $t60);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 136, $t61);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 128, $t62);
$t63 = $l24;
if ($t63) { break 6; }
break 10;
} while (false);
do {
$t64 = F1597::run($l8, $l9, $l22);
$t65 = (($t64 & 1) === 0);
if ($t65) { break 1; }
__storeI64($l20, 0);
__storeI64($l20 + 8, 0);
__storeI32($l20 + 16, 0);
__storeI32($l12 + 264, 1097352);
break 5;
} while (false);
F1596::run(($l12 + 312) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = $l17;
if (($addr = $l12 + 312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$t67 = $t66;
if ($t67) { break 3; }
break 7;
} while (false);
F1596::run(($l12 + 376) & 0xFFFFFFFF, $l10, $l11, $l22);
$l24 = $l16;
if (($addr = $l12 + 376) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$t69 = $t68;
if ($t69) { break 2; }
F1596::run(($l12 + 344) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = $l15;
if (($addr = $l12 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$t71 = ($t70 === 0);
if ($t71) { break 6; }
break 2;
} while (false);
F1596::run(($l12 + 440) & 0xFFFFFFFF, $l8, $l9, $l22);
$l24 = $l14;
if (($addr = $l12 + 440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$t73 = $t72;
if ($t73) { break 1; }
F1596::run(($l12 + 408) & 0xFFFFFFFF, $l6, $l7, $l22);
$l24 = $l13;
if (($addr = $l12 + 408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t74 = \ord($__bloodpdfEngineM[$addr]);
$t75 = ($t74 === 0);
if ($t75) { break 5; }
} while (false);
if (($addr = $l24 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t76);
if (($addr = $l24 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t77);
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t78);
} while (false);
__storeI328($l12 + 256, 1);
if (($addr = $l19 + 23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 151, $t79);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 144, $t80);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 136, $t81);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 128, $t82);
} while (false);
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 304, $t83);
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 296, $t84);
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 288, $t85);
$t86 = F1594::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 288) & 0xFFFFFFFF);
$l22 = $t86;
if (($addr = $l12 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = ($t87 >= 1);
if ($t88) { break 3; }
} while (false);
$t89 = (($l22 & 1) === 0);
if ($t89) { break 4; }
break 6;
} while (false);
__storeI328($l12 + 256, 0);
break 2;
} while (false);
F64::run(($l12 + 288) & 0xFFFFFFFF);
$t90 = (($l22 & 1) === 0);
if ($t90) { break 2; }
break 4;
} while (false);
$t91 = __loadI64((($l1 + 24) & 0xFFFFFFFF));
$l23 = $t91;
$t92 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l24 = (int)(($l23 < -6917529027641081856));
$l23 = __add64((($l24) ? (((($l23 >> 56) & 255)) & 31) : $t92), -5);
$t93 = ((3 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t93) { break 1; }
do {
do {
do {
do {
$t94 = ($l23 & 0xFFFFFFFF);
if ($t94 === 0) { break 3; } elseif ($t94 === 1) { break 5; } elseif ($t94 === 2) { break 2; } elseif ($t94 === 3) { break 1; } else { break 3; }
} while (false);
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t96 = __loadI64((($l24) ? $l22 : $t95));
$t97 = ($t96 === 7308344291588534116);
if ($t97) { break 3; }
break 4;
} while (false);
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t99 = F21::run(($l24) ? $l22 : $t98, 1056922, 7);
$t100 = $t99;
if ($t100) { break 3; }
break 2;
} while (false);
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t102 = F21::run(($l24) ? $l22 : $t101, 1058432, 5);
$t103 = $t102;
if ($t103) { break 2; }
} while (false);
$t104 = F1594::run(($l12 + 472) & 0xFFFFFFFF, $l5);
$t105 = $t104 & 1;
if ($t105) { break 3; }
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l12 + 472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t106;
if (($addr = $l12 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t107;
F639::run(($l12 + 8) & 0xFFFFFFFF, (($l2 === 0)) ? 1298688 : $l19, $l2);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t108;
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t109;
if (($addr = $l12 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t110;
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t111;
do {
if (($addr = $l12 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = ($t112 === 0);
if ($t113) { break 1; }
F85::run($l19);
} while (false);
__storeI32($l0, $l22);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l23);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l12 + 496) & 0xFFFFFFFF;
}
}
