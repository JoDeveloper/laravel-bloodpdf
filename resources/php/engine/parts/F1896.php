<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1896 {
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
$l2 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 696, 0);
__storeI64($l2 + 688, 0);
__storeI64($l2 + 680, 0);
F1236::run(($l2 + 656) & 0xFFFFFFFF, $l1, 59);
$l3 = ((($l2 + 272) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$l5 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === $l4);
if ($t1) { break 2; }
if (($addr = $l2 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F65::run(($l2 + 248) & 0xFFFFFFFF, ($t2 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI64($l2 + 648, $l6);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
__storeI64($l2 + 640, $l7);
if (($addr = $l2 + 252) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 636, $t5);
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
__storeI32($l2 + 632, $l1);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
do {
$l8 = (int)(($l6 < -6917529027641081856));
$l9 = ($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7;
$t7 = (((int)(($l9 === 0))) === 0);
if ($t7) { break 1; }
$t8 = ($l6 < 1);
if ($t8) { continue 2; }
F64::run(($l2 + 632) & 0xFFFFFFFF);
continue 2;
} while (false);
$l7 = 0;
$l8 = ($l8) ? (($l2 + 632) & 0xFFFFFFFF) : $l1;
$l1 = $l8;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l9 === $l7);
if ($t9) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 === 58);
if ($t11) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 2;
} while (false);
break;
}
__storeI64($l2 + 400, $l9);
__storeI32($l2 + 396, 0);
__storeI32($l2 + 392, $l8);
__storeI64($l2 + 408, (($l6 === 0)) ? 0 : -5764607523034234880);
F521::run(($l2 + 224) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF, 0, $l7, 1, 872228409);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 528, $t12);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 520, $t13);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 512, $t14);
F65::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 512) & 0xFFFFFFFF);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t15;
__storeI64($l2 + 504, $l6);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 496, $t16);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 488, $t17);
F1744::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
__storeI32($l2 + 612, 0);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t18;
__storeI64($l2 + 624, $l9);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t19;
__storeI64($l2 + 616, $l10);
if (($addr = $l2 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 608, $t20);
do {
$t21 = ($l6 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 372, 0);
if (($addr = $l2 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
__storeI64($l2 + 384, (($l6 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l6 < -6917529027641081856));
__storeI32($l2 + 368, ($l1) ? (($l2 + 632) & 0xFFFFFFFF) : $t23);
if (($addr = $l2 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l1) ? (((($l6 >> 56) & 255)) & 31) : $t24;
__storeI64($l2 + 376, $l6);
F521::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 368) & 0xFFFFFFFF, (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1)), $l6, 1, 872228409);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 480, $t25);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 472, $t26);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 464, $t27);
F65::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 464) & 0xFFFFFFFF);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t28;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
if (($addr = $l2 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t30;
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t31;
do {
if (($addr = $l2 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l2 + 632) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 600, $l7);
__storeI64($l2 + 592, $l6);
__storeI32($l2 + 588, $l1);
__storeI32($l2 + 584, $l8);
F1744::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 584) & 0xFFFFFFFF);
__storeI32($l2 + 564, 0);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t34;
__storeI64($l2 + 576, $l7);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 568, $t35);
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 560, $t36);
$t37 = F887::run(($l2 + 560) & 0xFFFFFFFF, 1240960);
$l1 = $t37;
do {
$t38 = ($l7 < 1);
if ($t38) { break 1; }
F64::run(($l2 + 560) & 0xFFFFFFFF);
} while (false);
$t39 = (($l1 & 1) === 0);
if ($t39) { break 3; }
__storeI32($l2 + 348, 0);
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t40;
__storeI64($l2 + 360, (($l7 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l2 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l7 < -6917529027641081856));
__storeI32($l2 + 344, ($l1) ? (($l2 + 584) & 0xFFFFFFFF) : $t41);
if (($addr = $l2 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l1) ? (((($l7 >> 56) & 255)) & 31) : $t42;
__storeI64($l2 + 352, $l7);
$l6 = (\is_int($v64 = $l7 + -9) ? $v64 : __add64($l7, -9));
$t43 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t43) { break 6; }
F521::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 344) & 0xFFFFFFFF, 0, $l6, 1, 872228409);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 456, $t44);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 448, $t45);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 440, $t46);
F65::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 440) & 0xFFFFFFFF);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t47;
__storeI64($l2 + 552, $l7);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t48;
__storeI64($l2 + 544, $l6);
if (($addr = $l2 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 540, $t49);
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t50;
__storeI32($l2 + 536, $l1);
$t51 = F887::run(($l2 + 536) & 0xFFFFFFFF, 1240624);
$t52 = (($t51 & 1) === 0);
if ($t52) { break 2; }
__storeI32($l2 + 324, 0);
__storeI64($l2 + 336, (($l7 === 0)) ? 0 : -5764607523034234880);
$l8 = (int)(($l7 < -6917529027641081856));
__storeI32($l2 + 320, ($l8) ? (($l2 + 536) & 0xFFFFFFFF) : $l1);
$l7 = ($l8) ? (((($l7 >> 56) & 255)) & 31) : $l6;
__storeI64($l2 + 328, $l7);
$l6 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t53 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t53) { break 7; }
F521::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 320) & 0xFFFFFFFF, 0, $l6, 1, 872228409);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 432, $t54);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 424, $t55);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 416, $t56);
F65::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 416) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t57;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t58;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t59;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t60;
do {
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F64::run(($l2 + 536) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run(($l2 + 584) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 600, $l7);
__storeI64($l2 + 592, $l6);
__storeI32($l2 + 588, $l1);
__storeI32($l2 + 584, $l8);
break 3;
} while (false);
$t65 = ($l6 < 1);
if ($t65) { continue 3; }
F64::run(($l2 + 632) & 0xFFFFFFFF);
continue 3;
} while (false);
$t66 = ($l7 < 1);
if ($t66) { break 1; }
F64::run(($l2 + 536) & 0xFFFFFFFF);
} while (false);
do {
do {
$t67 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) === 0);
if ($t67) { break 1; }
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t68;
if (($addr = $l2 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = (((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t69) === 0);
if ($t70) { break 2; }
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t71);
if (($addr = $l2 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t72);
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t73);
if (($addr = $l2 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 272, $t74);
if (($addr = $l2 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t75);
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 288, $t76);
$t77 = F74::run(($l2 + 680) & 0xFFFFFFFF, 48, 872228409);
__copy($__bloodpdfEngineM, $t77, ($l2 + 272) & 0xFFFFFFFF, 48);
continue 3;
} while (false);
do {
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l2 + 584) & 0xFFFFFFFF);
} while (false);
$t80 = ($l9 < 1);
if ($t80) { continue 2; }
F64::run(($l2 + 608) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
$t81 = ($l7 < 1);
if ($t81) { break 1; }
F64::run(($l2 + 584) & 0xFFFFFFFF);
} while (false);
$t82 = ($l9 < 1);
if ($t82) { continue 1; }
F64::run(($l2 + 608) & 0xFFFFFFFF);
continue 1;
}
} while (false);
if (($addr = $l2 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t83, $l4, $t84);
if (($addr = $l2 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t85);
if (($addr = $l2 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t86);
if (($addr = $l2 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t87);
$__bloodpdfEngineG0 = ($l2 + 704) & 0xFFFFFFFF;
return;
} while (false);
F45::run(436114204, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(436114204, 86);
throw new \RuntimeException('wasm trap: unreachable');
}
}
