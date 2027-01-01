<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F285 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l4 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 152) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 656, $l5);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
__storeI64($l4 + 648, $l6);
if (($addr = $l4 + 156) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 644, $t2);
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
__storeI32($l4 + 640, $l2);
do {
do {
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l6 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $l6;
$t4 = ((4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
$t5 = ($l5 < 1);
if ($t5) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 27);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1050721);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t6 = ($l6 === 5);
if ($t6) { break 1; }
$t7 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 640) & 0xFFFFFFFF) : $l2) + 5) & 0xFFFFFFFF));
$t8 = (($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7) <= __s32(4294967231));
if ($t8) { break 2; }
} while (false);
__storeI64($l4 + 192, -5764607523034234880);
__storeI64($l4 + 184, 5);
__storeI32($l4 + 180, 0);
__storeI32($l4 + 176, ($l7) ? (($l4 + 640) & 0xFFFFFFFF) : $l2);
do {
$t9 = F299::run(($l4 + 176) & 0xFFFFFFFF, 1225784);
$t10 = $t9 & 1;
if ($t10) { break 1; }
do {
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1087371);
break 7;
} while (false);
$l8 = ($l0 + 16) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l6 = 5;
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l10 < -6917529027641081856));
$l11 = ($l2) ? (((($l10 >> 56) & 255)) & 31) : $t14;
$l5 = (((5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : 5;
if (($addr = $l4 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l2) ? (($l4 + 640) & 0xFFFFFFFF) : $t15;
$l2 = ($l7 + 5) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l5 === $l6);
if ($t16) { break 2; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t17 === 44);
if ($t18) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
do {
$t19 = ($l10 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 41);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1053282);
break 7;
} while (false);
__storeI64($l4 + 336, $l11);
__storeI32($l4 + 332, 0);
__storeI32($l4 + 328, $l7);
__storeI64($l4 + 344, (($l10 === 0)) ? 0 : -5764607523034234880);
F521::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 328) & 0xFFFFFFFF, 5, $l6, 0, 3903768239);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
__storeI64($l4 + 616, $l10);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
__storeI64($l4 + 632, $l5);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t22;
__storeI64($l4 + 624, $l11);
__storeI64($l4 + 368, $l5);
__storeI64($l4 + 352, $l10);
__storeI64($l4 + 360, $l11);
do {
do {
$t23 = ($l5 > 0);
if ($t23) { break 1; }
$t24 = ($l5 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F73::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
do {
$t25 = ($l5 < 1);
if ($t25) { break 1; }
F64::run(($l4 + 616) & 0xFFFFFFFF);
} while (false);
F670::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 608, $t26);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 600, $t27);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 592, $t28);
do {
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l12 = 0;
__storeI32($l4 + 308, 0);
$l5 = 0;
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
__storeI64($l4 + 320, (($l10 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l4 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l10 < -6917529027641081856));
__storeI32($l4 + 304, ($l2) ? (($l4 + 640) & 0xFFFFFFFF) : $t32);
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l2) ? (((($l10 >> 56) & 255)) & 31) : $t33;
__storeI64($l4 + 312, $l10);
F521::run(($l4 + 80) & 0xFFFFFFFF, ($l4 + 304) & 0xFFFFFFFF, (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1)), $l10, 1, 3903768239);
__storeI64($l4 + 560, 0);
__storeI64($l4 + 552, 10);
__storeI32($l4 + 548, 0);
__storeI32($l4 + 544, 1054785);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t34;
__storeI64($l4 + 584, $l13);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t35;
__storeI64($l4 + 576, $l14);
if (($addr = $l4 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 572, $t36);
if (($addr = $l4 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t37;
__storeI32($l4 + 568, $l15);
F1236::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 592) & 0xFFFFFFFF, 59);
do {
if (($addr = $l4 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F64::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t40;
if (($addr = $l4 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l16 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l11 === $l5);
if ($t42) { break 2; }
F65::run(($l4 + 56) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t43;
__storeI64($l4 + 512, $l6);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t44;
__storeI64($l4 + 504, $l10);
if (($addr = $l4 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 500, $t45);
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t46;
__storeI32($l4 + 496, $l7);
$l17 = (int)(($l6 < -6917529027641081856));
$l10 = ($l17) ? (((($l6 >> 56) & 255)) & 31) : $l10;
do {
do {
do {
$t47 = (((int)(($l5 === 0))) === 0);
if ($t47) { break 1; }
$t48 = ($l10 === 0);
if ($t48) { break 2; }
do {
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 < 1);
if ($t50) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 560, $t51);
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 552, $t52);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 544, $t53);
break 3;
} while (false);
do {
$t54 = ($l10 !== 6);
if ($t54) { break 1; }
$t55 = F21::run(($l17) ? (($l4 + 496) & 0xFFFFFFFF) : $l7, 1088052, 6);
$l12 = ((int)(($t55 === 0))) | $l12;
} while (false);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$t56 = ($l6 < 1);
if ($t56) { continue 5; }
F64::run(($l4 + 496) & 0xFFFFFFFF);
continue 5;
} while (false);
$t57 = ($l6 < 1);
if ($t57) { break 1; }
F64::run(($l4 + 496) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
if (($addr = $l4 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l16, $l11, $t58);
$t59 = $l12 & 1;
if ($t59) { break 2; }
$l2 = (int)(($l13 < -6917529027641081856));
$l10 = ($l2) ? (((($l13 >> 56) & 255)) & 31) : $l14;
F97::run(($l4 + 200) & 0xFFFFFFFF, $l10);
$l7 = ($l2) ? (($l4 + 568) & 0xFFFFFFFF) : $l15;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = !(($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t60) { break 2; }
$l6 = 1;
do {
$l17 = ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l17) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t61;
$t62 = ($l2 !== 37);
if ($t62) { break 1; }
$l2 = 37;
$l11 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
$t63 = !(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t63) { break 1; }
$t64 = __loadI328U((($l17 + 1) & 0xFFFFFFFF));
$t65 = F1237::run($t64);
$l17 = $t65;
$t66 = __loadI328U((($l7 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t67 = F1237::run($t66);
$l16 = $t67;
$t68 = (__s32(($l17 | $l16)) < __s32(0));
if ($t68) { break 1; }
$l2 = $l16 | (($l17 << (4 & 31)) & 0xFFFFFFFF);
$l6 = 3;
} while (false);
F99::run(($l4 + 200) & 0xFFFFFFFF, $l2);
$l5 = (\is_int($v64 = $l6 + $l5) ? $v64 : __add64($l6, $l5));
continue 1;
}
} while (false);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t69;
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t70;
if (($addr = $l4 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t71;
if (($addr = $l4 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t72;
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 < 1);
if ($t74) { break 4; }
break 3;
} while (false);
F52::run(1951884119, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14;
F97::run(($l4 + 200) & 0xFFFFFFFF, __add64((__shru64(((\is_int($v64 = $l11 * 3) ? $v64 : __mul64($l11, 3))), 2)), 4));
F78::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, 256, 0, 3845529395);
__storeI64($l4 + 672, 0);
__storeI32($l4 + 668, 0);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 680, $t75);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l4 + 664, $t76);
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t77 = ($l2 !== 256);
if ($t77) { break 1; }
$l5 = 0;
if (($addr = $l4 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t78;
if (($addr = $l4 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t79;
$l18 = (($l13 < -6917529027641081856)) ? (($l4 + 568) & 0xFFFFFFFF) : $l15;
$l2 = $l18;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4));
$t80 = (($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t80) { break 2; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t81;
$t82 = !(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t82) { break 8; }
$t83 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$l16 = $t83;
$t84 = !(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t84) { break 7; }
$t85 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$l12 = $t85;
$t86 = !(($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t86) { break 6; }
$t87 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$l15 = $t87;
$t88 = !(($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t88) { break 5; }
do {
$t89 = __loadI32((($l7 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t89;
$t90 = __loadI32((($l7 + (($l17 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t90;
$t91 = __loadI32((($l7 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t91;
$t92 = __loadI32((($l7 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t92;
$t93 = (((($l16 | $l17) | $l12) | $l15) <= 63);
if ($t93) { break 1; }
if (($addr = $l4 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = (((int)(($t94 === 0))) === 0);
if ($t95) { break 4; }
break 5;
} while (false);
$t96 = (($l16 << (12 & 31)) & 0xFFFFFFFF) | (($l17 << (18 & 31)) & 0xFFFFFFFF);
$l17 = ($l12 << (6 & 31)) & 0xFFFFFFFF;
$l16 = $t96 | $l17;
F99::run(($l4 + 200) & 0xFFFFFFFF, $l16 >> (16 & 31));
F99::run(($l4 + 200) & 0xFFFFFFFF, $l16 >> (8 & 31));
F99::run(($l4 + 200) & 0xFFFFFFFF, $l15 | $l17);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = $l10;
continue 1;
}
} while (false);
if (($addr = $l4 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t98 = ($t97 === 0);
if ($t98) { break 2; }
} while (false);
F85::run($l7);
} while (false);
$l6 = ((($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l5;
$l2 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l2;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l18 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t99 = ($l6 === $l5);
if ($t99) { break 2; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t100;
$l7 = ($l17 + 4294967287) & 0xFFFFFFFF;
$t101 = ($l7 > 23);
if ($t101) { break 3; }
$t102 = ((((1 << ($l7 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t102) { break 3; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t103;
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t104;
if (($addr = $l4 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t105;
if (($addr = $l4 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t106;
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 >= 1);
if ($t108) { break 10; }
break 11;
} while (false);
do {
$t109 = ($l17 !== 61);
if ($t109) { break 1; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l16 = 1;
continue 2;
} while (false);
break;
}
do {
do {
do {
$t110 = (($l16 & 1) === 0);
if ($t110) { break 1; }
$l5 = 34;
$l2 = 1056887;
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = (((int)(($t111 === 0))) === 0);
if ($t112) { break 2; }
break 13;
} while (false);
$t113 = F1238::run($l17);
$l2 = $t113;
$t114 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > __s32(4294967295));
if ($t114) { break 2; }
$l5 = 24;
$l2 = 1053633;
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 === 0);
if ($t116) { break 12; }
} while (false);
$t117 = __loadI6432U($l4 + 200);
F85::run($t117);
break 11;
} while (false);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l12 = $l2 | (($l12 << (6 & 31)) & 0xFFFFFFFF);
$l2 = ($l15 + 6) & 0xFFFFFFFF;
$t118 = ($l2 < 8);
if ($t118) { continue 1; }
$l2 = ($l15 + 4294967294) & 0xFFFFFFFF;
F99::run(($l4 + 200) & 0xFFFFFFFF, $l12 >> ($l2 & 31));
continue 1;
}
} while (false);
F48::run(1922764697, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1922764697, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1922764697, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1922764697, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t119 = F1238::run($l2);
$l7 = $t119;
$t120 = F74::run(($l4 + 664) & 0xFFFFFFFF, 4, 3845529395);
__storeI32($t120, ((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < __s32(0))) ? 64 : $l7);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F64::run(($l4 + 640) & 0xFFFFFFFF);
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
$t121 = F63::run(1220336, ($l4 + 544) & 0xFFFFFFFF);
$t122 = $t121;
if ($t122 === 0) { break 1; } elseif ($t122 === 1) { break 2; } elseif ($t122 === 2) { break 2; } elseif ($t122 === 3) { break 3; } elseif ($t122 === 4) { break 3; } elseif ($t122 === 5) { break 4; } elseif ($t122 === 6) { break 6; } elseif ($t122 === 7) { break 8; } elseif ($t122 === 8) { break 7; } elseif ($t122 === 9) { break 9; } elseif ($t122 === 10) { break 10; } elseif ($t122 === 11) { break 11; } elseif ($t122 === 12) { break 12; } elseif ($t122 === 13) { break 13; } elseif ($t122 === 14) { break 14; } else { break 15; }
} while (false);
$l2 = (($l5 === 0)) ? 1298688 : $l7;
F1239::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
if (($addr = $l4 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t123 = \ord($__bloodpdfEngineM[$addr]);
$t124 = $t123;
if ($t124) { break 4; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
break 19;
} while (false);
$l2 = (($l5 === 0)) ? 1298688 : $l7;
F1240::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
if (($addr = $l4 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t125 = \ord($__bloodpdfEngineM[$addr]);
$t126 = $t125;
if ($t126) { break 3; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
break 18;
} while (false);
$l2 = (($l5 === 0)) ? 1298688 : $l7;
F1241::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
if (($addr = $l4 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$t128 = $t127;
if ($t128) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
break 17;
} while (false);
$l2 = (($l5 === 0)) ? 1298688 : $l7;
F1242::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
if (($addr = $l4 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$t130 = $t129;
if ($t130) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
break 16;
} while (false);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t131;
if (($addr = $l4 + 212) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t132;
if (($addr = $l4 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t133;
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t134;
__storeI64($l4 + 488, $l11);
__storeI64($l4 + 480, $l10);
__storeI32($l4 + 476, $l17);
__storeI32($l4 + 472, $l16);
do {
do {
$t135 = F1243::run($l2, $l5);
$t136 = (($t135 & 1) === 0);
if ($t136) { break 1; }
do {
$t137 = ($l11 < 1);
if ($t137) { break 1; }
F64::run(($l4 + 472) & 0xFFFFFFFF);
} while (false);
F1244::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
$l2 = ($l4 + 208) & 0xFFFFFFFF;
if (($addr = $l4 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$t139 = $t138;
if ($t139) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, $l2, 96);
break 17;
} while (false);
do {
$t140 = ($l6 === 0);
if ($t140) { break 1; }
F85::run($l7);
} while (false);
do {
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t143);
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t144);
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t145);
break 18;
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t146);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t147);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t148);
do {
$t149 = ($l6 === 0);
if ($t149) { break 1; }
F85::run($l7);
} while (false);
$l2 = 1;
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 < 1);
if ($t151) { break 18; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
break 18;
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t153 = ($t152 < 1);
if ($t153) { break 13; }
break 12;
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t155 = ($t154 < 1);
if ($t155) { break 10; }
break 9;
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t157 = ($t156 >= 1);
if ($t157) { break 10; }
break 11;
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t159 = ($t158 >= 1);
if ($t159) { break 7; }
break 8;
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t161 = ($t160 >= 1);
if ($t161) { break 6; }
break 7;
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 >= 1);
if ($t163) { break 5; }
break 6;
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t165 = ($t164 >= 1);
if ($t165) { break 4; }
break 5;
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t167 = ($t166 >= 1);
if ($t167) { break 3; }
break 4;
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 >= 1);
if ($t169) { break 2; }
break 3;
} while (false);
do {
$l17 = (($l5 === 0)) ? 1298688 : $l7;
$t170 = F1243::run($l17, $l5);
$t171 = (($t170 & 1) === 0);
if ($t171) { break 1; }
do {
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 < 1);
if ($t173) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
F1244::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l17, $l5, $l3);
$l2 = ($l4 + 208) & 0xFFFFFFFF;
do {
if (($addr = $l4 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t174 = \ord($__bloodpdfEngineM[$addr]);
$t175 = $t174;
if ($t175) { break 1; }
__copy($__bloodpdfEngineM, $l8, $l2, 96);
do {
$t176 = ($l6 === 0);
if ($t176) { break 1; }
F85::run($l7);
} while (false);
$l2 = 0;
__storeI328($l9, 0);
break 10;
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t177);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t178);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t179);
$l2 = 1;
$t180 = ($l6 === 0);
if ($t180) { break 9; }
F85::run($l7);
break 9;
} while (false);
__storeI328($l0 + 8, 3);
if (($addr = $l4 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t181);
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t182);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t183);
__storeI64($l0 + 56, $l6);
__storeI64($l0 + 48, $l5);
__storeI32($l0 + 44, $l2);
__storeI32($l0 + 40, $l7);
$l2 = 0;
break 8;
} while (false);
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 32, $l6);
__storeI64($l0 + 24, $l5);
__storeI32($l0 + 20, $l2);
__storeI32($l0 + 16, $l7);
__storeI328($l0 + 8, 2);
$l2 = 0;
break 6;
} while (false);
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
F639::run(($l4 + 8) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l7, $l5);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t184;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t185;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t186;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t187);
__storeI64($l0 + 24, $l5);
__storeI32($l0 + 20, $l17);
__storeI32($l0 + 16, $l2);
do {
$t188 = ($l6 === 0);
if ($t188) { break 1; }
F85::run($l7);
} while (false);
__storeI328($l9, 1);
$l2 = 0;
break 4;
} while (false);
do {
$t189 = ($l6 === 0);
if ($t189) { break 1; }
F85::run($l7);
} while (false);
do {
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t191 = ($t190 < 1);
if ($t191) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
__storeI328($l9, 0);
__copy($__bloodpdfEngineM, $l8, ($l4 + 376) & 0xFFFFFFFF, 96);
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, $l5);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l2);
do {
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t193 = ($t192 < 1);
if ($t193) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t195 = ($t194 < 1);
if ($t195) { break 2; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 688) & 0xFFFFFFFF;
}
}
