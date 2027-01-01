<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1058 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l4 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 144) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 488, $t0);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 480, $t1);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 472, $t2);
F670::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l4 + 464, $l5);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 456, $t4);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 448, $t5);
$t6 = F341::run(($l4 + 448) & 0xFFFFFFFF, 1236064);
$l1 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 448) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l6 = $l1 & 1;
$t8 = ($l6 === 0);
if ($t8) { break 1; }
F1048::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF, 1236064);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
F1048::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF, 1236016);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 2; }
} while (false);
F64::run(($l4 + 472) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
if (($addr = $l4 + 416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 408, $t15);
if (($addr = $l4 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 400, $t16);
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 392, $t17);
F688::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF, 44);
do {
if (($addr = $l4 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 392) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
do {
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t21;
$t22 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l7, $l8, $t23);
break 2;
} while (false);
F704::run(($l4 + 168) & 0xFFFFFFFF, $l7);
$l9 = 0.0;
$l10 = 0.5;
$l5 = 0;
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t24;
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t25;
do {
do {
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t26;
$t27 = ($l13 === 0);
if ($t27) { break 1; }
$t28 = F1092::run($l12, $l2);
$t29 = (($t28 & 255) === 1);
if ($t29) { break 1; }
F670::run(($l4 + 96) & 0xFFFFFFFF, $l12);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t30;
__storeI64($l4 + 360, $l14);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t31;
__storeI64($l4 + 352, $l15);
if (($addr = $l4 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 348, $t32);
if (($addr = $l4 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t33;
__storeI32($l4 + 344, $l16);
$l1 = 0;
do {
do {
$l15 = __add64(((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l15), -2);
$t34 = ((2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
do {
do {
do {
do {
$t35 = ($l15 & 0xFFFFFFFF);
if ($t35 === 0) { break 2; } elseif ($t35 === 1) { break 5; } elseif ($t35 === 2) { break 1; } else { break 2; }
} while (false);
$t36 = __loadI32(((($l14 < -6917529027641081856)) ? (($l4 + 344) & 0xFFFFFFFF) : $l16));
$t37 = ($t36 !== 1836020326);
if ($t37) { break 4; }
$t38 = ($l14 >= 1);
if ($t38) { break 2; }
break 5;
} while (false);
$l1 = (($l14 < -6917529027641081856)) ? (($l4 + 344) & 0xFFFFFFFF) : $l16;
if (($addr = $l1) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 !== 29793);
if ($t40) { break 2; }
$t41 = ($l14 < 1);
if ($t41) { break 4; }
} while (false);
F64::run(($l4 + 344) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($t42 === 28265));
} while (false);
do {
$t43 = ($l14 < 1);
if ($t43) { break 1; }
F64::run(($l4 + 344) & 0xFFFFFFFF);
} while (false);
$l17 = 1;
$l18 = 1;
$l19 = 0.5;
$t44 = ($l1 === 0);
if ($t44) { break 3; }
} while (false);
$l20 = ($l12 + 24) & 0xFFFFFFFF;
$l21 = (($l4 + 296) & 0xFFFFFFFF) | 4;
$l9 = 0.0;
$l10 = 0.5;
$l17 = 1;
$l14 = 0;
$l18 = 1;
$l19 = 0.5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t45 = (($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t45) { break 1; }
$l5 = 1;
break 4;
} while (false);
$l22 = __mul32((($l14 & 0xFFFFFFFF)), 24);
F670::run(($l4 + 72) & 0xFFFFFFFF, ($l12 + $l22) & 0xFFFFFFFF);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t46;
__storeI64($l4 + 336, $l5);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t47;
__storeI64($l4 + 328, $l15);
if (($addr = $l4 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 324, $t48);
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t49;
__storeI32($l4 + 320, $l16);
$l1 = 0;
do {
$l23 = (int)(($l5 < -6917529027641081856));
$l15 = __add64((($l23) ? (((($l5 >> 56) & 255)) & 31) : $l15), -2);
$t50 = ((2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t50) { break 1; }
do {
do {
$t51 = ($l15 & 0xFFFFFFFF);
if ($t51 === 0) { break 2; } elseif ($t51 === 1) { break 3; } elseif ($t51 === 2) { break 1; } else { break 2; }
} while (false);
$t52 = __loadI32((($l23) ? (($l4 + 320) & 0xFFFFFFFF) : $l16));
$t53 = ($t52 !== 1836020326);
if ($t53) { break 2; }
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t54 = !(($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t54) { break 2; }
do {
$t55 = ($l5 < 1);
if ($t55) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
F670::run(($l4 + 48) & 0xFFFFFFFF, ($l12 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 208, $t56);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 200, $t57);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 192, $t58);
F886::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t59;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t60;
do {
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F64::run(($l4 + 192) & 0xFFFFFFFF);
} while (false);
$l9 = (($l15 === 1)) ? (\unpack('e', \pack('q', $l5))[1]) : $l9;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
continue 3;
} while (false);
$t63 = __loadI3216U((($l23) ? (($l4 + 320) & 0xFFFFFFFF) : $l16));
$l1 = (int)(($t63 === 29793));
} while (false);
do {
$t64 = ($l5 < 1);
if ($t64) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
do {
do {
$t65 = ($l1 === 0);
if ($t65) { break 1; }
__storeI64($l21, 0);
__storeI64($l21 + 8, 0);
__storeI32($l21 + 16, 0);
__storeI32($l4 + 296, 1097352);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l1 = ($l20 + $l22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t66 = !(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t66) { break 3; }
F670::run(($l4 + 8) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t67;
__storeI64($l4 + 288, $l5);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t68;
__storeI64($l4 + 280, $l15);
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 276, $t69);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t70;
__storeI32($l4 + 272, $l23);
$l16 = 0;
do {
$l22 = (int)(($l5 < -6917529027641081856));
$l15 = __add64((($l22) ? (((($l5 >> 56) & 255)) & 31) : $l15), -2);
$t71 = ((2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t71) { break 1; }
do {
do {
$t72 = ($l15 & 0xFFFFFFFF);
if ($t72 === 0) { break 1; } elseif ($t72 === 1) { break 3; } elseif ($t72 === 2) { break 2; } else { break 1; }
} while (false);
$t73 = __loadI3216U((($l22) ? (($l4 + 272) & 0xFFFFFFFF) : $l23));
$t74 = ($t73 !== 28265);
if ($t74) { break 2; }
$t75 = ($l5 < 1);
if ($t75) { break 5; }
F64::run(($l4 + 272) & 0xFFFFFFFF);
break 5;
} while (false);
$t76 = __loadI32((($l22) ? (($l4 + 272) & 0xFFFFFFFF) : $l23));
$l16 = (int)(($t76 === 1836020326));
} while (false);
do {
$t77 = ($l5 < 1);
if ($t77) { break 1; }
F64::run(($l4 + 272) & 0xFFFFFFFF);
} while (false);
$t78 = $l16;
if ($t78) { break 3; }
do {
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t79;
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t80) === 0);
if ($t81) { break 1; }
F186::run(($l4 + 296) & 0xFFFFFFFF, 1093912, 1, 76399595);
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t83 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l5 = $t83;
$l16 = (int)(($l5 < -6917529027641081856));
$t84 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F92::run(($l4 + 296) & 0xFFFFFFFF, ($l16) ? $l1 : $t82, ($l16) ? (((($l5 >> 56) & 255)) & 31) : $t84, 76399595);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 2;
} while (false);
do {
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t85;
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t86) === 0);
if ($t87) { break 1; }
F1989::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF, $l3);
do {
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F64::run(($l4 + 296) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t90;
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t91;
if (($addr = $l4 + 248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t92;
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t93;
continue 2;
} while (false);
$t94 = ($l5 < 1);
if ($t94) { continue 1; }
F64::run(($l4 + 296) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l17 = 1;
$l18 = 1;
$l19 = 0.5;
} while (false);
F344::run($l12, $l13, $l11);
$l1 = 0;
F1986::run(($l4 + 216) & 0xFFFFFFFF, $l7, $l8, $l5, $l2, $l3, 1, 0);
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l7, $l8, $t95);
do {
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = ((1 ^ \PHP_INT_MIN) < ($t96 ^ \PHP_INT_MIN));
if ($t97) { break 1; }
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 === 0);
if ($t99) { break 2; }
$t100 = __loadI6432U($l4 + 216);
F85::run($t100);
break 2;
} while (false);
__storeI328($l0 + 58, $l6);
__storeF64($l0 + 48, $l10);
__storeF64($l0 + 40, $l19);
__storeF64($l0 + 32, $l9);
$l1 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t101);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t102);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t103);
$l1 = 1;
__storeI328($l0 + 57, $l17 & 1);
__storeI328($l0 + 56, $l18 & 1);
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 496) & 0xFFFFFFFF;
}
}
