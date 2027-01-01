<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F667 {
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
$l5 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F666::run(($l5 + 640) & 0xFFFFFFFF, $l1, $l2, 1217632);
$l6 = 0;
$l7 = 1097352;
do {
do {
do {
if (($addr = $l5 + 640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l5 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 632, $t2);
if (($addr = $l5 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 624, $t3);
if (($addr = $l5 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 616, $t4);
F65::run(($l5 + 152) & 0xFFFFFFFF, ($l5 + 616) & 0xFFFFFFFF);
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
__storeI64($l5 + 608, $l8);
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
__storeI64($l5 + 600, $l9);
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 592, $t7);
do {
if (($addr = $l5 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l5 + 616) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
do {
$t10 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9) !== 0);
if ($t10) { break 1; }
$t11 = ($l8 < 1);
if ($t11) { break 3; }
F64::run(($l5 + 592) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12;
if ($t13) { break 1; }
$l11 = ($l5 + 544) & 0xFFFFFFFF;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t14;
$l7 = 0;
$l6 = 26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l9 === 0);
if ($t15) { break 2; }
do {
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t17 = __loadI328U((($t16 + $l6) & 0xFFFFFFFF));
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
F666::run(($l5 + 536) & 0xFFFFFFFF, $l1, $l7, 1234920);
if (($addr = $l5 + 536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 584, $t21);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 576, $t22);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 568, $t23);
F65::run(($l5 + 128) & 0xFFFFFFFF, ($l5 + 568) & 0xFFFFFFFF);
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t24;
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t25;
if (($addr = $l5 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t26;
if (($addr = $l5 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t27;
do {
if (($addr = $l5 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l5 + 568) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 516, $l13);
__storeI32($l5 + 512, $l14);
__storeI64($l5 + 528, $l10);
__storeI64($l5 + 520, $l12);
do {
do {
$t30 = (((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l12) === 0);
if ($t30) { break 1; }
$t31 = F378::run($l3, ($l5 + 512) & 0xFFFFFFFF);
$t32 = (((int)((($t31 & 255) === 0))) === 0);
if ($t32) { break 2; }
F381::run($l3, $l14, $l13, $l12, $l10, $l7);
break 3;
} while (false);
$t33 = ($l10 < 1);
if ($t33) { break 2; }
F64::run(($l5 + 512) & 0xFFFFFFFF);
break 2;
} while (false);
$t34 = ($l10 < 1);
if ($t34) { break 1; }
F64::run(($l5 + 512) & 0xFFFFFFFF);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l6 = ($l6 + 28) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l4, 1);
} while (false);
$l9 = 0;
__storeI64($l5 + 504, 0);
__storeI64($l5 + 496, 0);
__storeI64($l5 + 488, 0);
F668::run(($l5 + 464) & 0xFFFFFFFF, ($l5 + 592) & 0xFFFFFFFF);
do {
$t35 = ($l8 < 1);
if ($t35) { break 1; }
F64::run(($l5 + 592) & 0xFFFFFFFF);
} while (false);
$l14 = ($l5 + 392) & 0xFFFFFFFF;
if (($addr = $l5 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t36;
if (($addr = $l5 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t37;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = !(($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t38) { break 2; }
$l6 = ($l11 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t39 = ($l10 !== $l9);
if ($t39) { break 1; }
$l8 = $l10;
$l9 = $l8;
break 2;
} while (false);
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t40;
$t41 = ($l7 === 32);
if ($t41) { break 2; }
$t42 = ($l7 === 9);
if ($t42) { break 2; }
$t43 = ($l7 === 10);
if ($t43) { break 2; }
$t44 = ($l7 === 13);
if ($t44) { break 2; }
$l8 = $l9;
} while (false);
$l12 = ((($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l10;
$l13 = ($l8 & 0xFFFFFFFF);
$l7 = ($l11 + $l13) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t45 = ($l12 !== $l9);
if ($t45) { break 1; }
$l9 = $l10;
break 5;
} while (false);
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t46;
$t47 = ($l6 === 32);
if ($t47) { break 4; }
$t48 = ($l6 === 9);
if ($t48) { break 4; }
$t49 = ($l6 === 10);
if ($t49) { break 4; }
$t50 = ($l6 === 13);
if ($t50) { break 4; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
$t51 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t51) { continue 1; }
do {
do {
$t52 = (((int)(($l10 === 0))) === 0);
if ($t52) { break 1; }
$l6 = 1298688;
break 2;
} while (false);
$l6 = ($l11 + $l13) & 0xFFFFFFFF;
} while (false);
F669::run(($l5 + 280) & 0xFFFFFFFF, $l6, (\is_int($v64 = $l9 - $l8) ? $v64 : __sub64($l9, $l8)));
do {
do {
if (($addr = $l5 + 280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 === 0);
if ($t54) { break 1; }
$l8 = 0;
$l6 = 0;
$l7 = 1097352;
$l12 = 0;
break 2;
} while (false);
if (($addr = $l5 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t55;
if (($addr = $l5 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t56;
if (($addr = $l5 + 292) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t57;
if (($addr = $l5 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t58;
} while (false);
__storeI64($l5 + 448, $l8);
__storeI32($l5 + 444, $l6);
__storeI32($l5 + 440, $l7);
__storeI64($l5 + 456, $l12);
$t59 = F378::run($l3, ($l5 + 440) & 0xFFFFFFFF);
$l8 = $t59;
do {
$t60 = ($l12 < 1);
if ($t60) { break 1; }
F64::run(($l5 + 440) & 0xFFFFFFFF);
} while (false);
$t61 = (($l8 & 255) !== 1);
if ($t61) { continue 1; }
$l6 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
F666::run(($l5 + 384) & 0xFFFFFFFF, $l1, $l6, 1217608);
do {
do {
do {
if (($addr = $l5 + 384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$t63 = ($t62 === 0);
if ($t63) { break 1; }
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 432, $t64);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 424, $t65);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 416, $t66);
F65::run(($l5 + 104) & 0xFFFFFFFF, ($l5 + 416) & 0xFFFFFFFF);
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t67;
__storeI64($l5 + 352, $l12);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t68;
__storeI64($l5 + 344, $l8);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 336, $t69);
$l8 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l8;
do {
$t70 = ($l12 < 1);
if ($t70) { break 1; }
F64::run(($l5 + 336) & 0xFFFFFFFF);
} while (false);
do {
$t71 = ($l8 === 0);
if ($t71) { break 1; }
F65::run(($l5 + 80) & 0xFFFFFFFF, ($l5 + 416) & 0xFFFFFFFF);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t72;
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t73;
if (($addr = $l5 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t74;
if (($addr = $l5 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t75;
if (($addr = $l5 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 < 1);
if ($t77) { break 4; }
$l13 = ($l5 + 416) & 0xFFFFFFFF;
break 3;
} while (false);
if (($addr = $l5 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l5 + 416) & 0xFFFFFFFF);
} while (false);
F673::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l6);
__storeI32($l5 + 316, 0);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 328, $t80);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 320, $t81);
if (($addr = $l5 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 312, $t82);
F65::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 312) & 0xFFFFFFFF);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t83;
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t84;
if (($addr = $l5 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t85;
if (($addr = $l5 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t86;
if (($addr = $l5 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = ($t87 < 1);
if ($t88) { break 2; }
$l13 = ($l5 + 312) & 0xFFFFFFFF;
} while (false);
F64::run($l13);
} while (false);
__storeI32($l5 + 360, $l7);
__storeI32($l5 + 364, $l6);
__storeI64($l5 + 368, $l8);
__storeI64($l5 + 376, $l12);
do {
do {
$t89 = (((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l8) === 0);
if ($t89) { break 1; }
do {
if (($addr = $l5 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 === 0);
if ($t91) { break 1; }
F99::run(($l5 + 488) & 0xFFFFFFFF, 32);
} while (false);
F187::run(($l5 + 488) & 0xFFFFFFFF, ($l5 + 360) & 0xFFFFFFFF);
$t92 = ($l12 < 1);
if ($t92) { continue 3; }
break 2;
} while (false);
$t93 = ($l12 < 1);
if ($t93) { continue 2; }
} while (false);
F64::run(($l5 + 360) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
if (($addr = $l5 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 === 0);
if ($t95) { break 1; }
F85::run($l11);
} while (false);
if (($addr = $l5 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t96;
if (($addr = $l5 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F232::run(($l5 + 280) & 0xFFFFFFFF, $l11, $t97);
do {
do {
if (($addr = $l5 + 280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
$t99 = $t98;
if ($t99) { break 1; }
if (($addr = $l5 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t100;
if (($addr = $l5 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t101;
if (($addr = $l5 + 292) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t102;
if (($addr = $l5 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t103;
if (($addr = $l5 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = (((int)(($t104 === 0))) === 0);
if ($t105) { break 2; }
break 5;
} while (false);
$l10 = 0;
$l6 = 0;
$l7 = 1097352;
$l9 = 0;
if (($addr = $l5 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 === 0);
if ($t107) { break 4; }
} while (false);
F85::run($l11);
break 3;
} while (false);
$l10 = 0;
} while (false);
$l9 = 0;
} while (false);
__storeI32($l5 + 256, $l7);
__storeI32($l5 + 260, $l6);
__storeI64($l5 + 264, $l10);
__storeI64($l5 + 272, $l9);
do {
$t108 = (((int)((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) === 0))) === 0);
if ($t108) { break 1; }
do {
$t109 = ($l9 < 1);
if ($t109) { break 1; }
F64::run(($l5 + 256) & 0xFFFFFFFF);
} while (false);
F666::run(($l5 + 200) & 0xFFFFFFFF, $l1, $l2, 1217608);
$l6 = 0;
$l7 = 1097352;
do {
do {
if (($addr = $l5 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = ($t110 === 0);
if ($t111) { break 1; }
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 248, $t112);
if (($addr = $l5 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 240, $t113);
if (($addr = $l5 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 232, $t114);
F65::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t115;
__storeI64($l5 + 192, $l9);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t116;
__storeI64($l5 + 184, $l10);
if (($addr = $l5 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t117;
__storeI32($l5 + 180, $l11);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t118;
__storeI32($l5 + 176, $l13);
do {
if (($addr = $l5 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t120 = ($t119 < 1);
if ($t120) { break 1; }
F64::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
do {
$t121 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) === 0);
if ($t121) { break 1; }
$l7 = $l13;
$l6 = $l11;
break 4;
} while (false);
$l10 = 0;
$t122 = ($l9 < 1);
if ($t122) { break 2; }
F64::run(($l5 + 176) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
} while (false);
$l9 = 0;
} while (false);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l10);
__storeI64($l0 + 16, $l9);
$__bloodpdfEngineG0 = ($l5 + 672) & 0xFFFFFFFF;
}
}
