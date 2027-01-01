<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2375 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l8 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
$l9 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t1 = (($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
} while (false);
do {
$t2 = !(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
__storeI64($l8 + 400, 0);
__storeI32($l8 + 388, 0);
$l10 = $l4 & 1;
__storeI64($l8 + 392, ($l10) ? 2 : 1);
__storeI32($l8 + 384, ($l10) ? 1061224 : 1061183);
$l11 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = ($l10) ? 16 : 8;
$t3 = __loadF64((($l11 + $l12) & 0xFFFFFFFF));
$l13 = $t3;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t4;
F187::run($l0, ($l8 + 384) & 0xFFFFFFFF);
F2376::run(($l8 + 216) & 0xFFFFFFFF, $l3, $l14, $l13);
if (($addr = $l8 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t5;
__storeI64($l8 + 376, $l15);
if (($addr = $l8 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 368, $t6);
if (($addr = $l8 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 360, $t7);
F187::run($l0, ($l8 + 360) & 0xFFFFFFFF);
do {
$t8 = ($l15 < 1);
if ($t8) { break 1; }
F64::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t10;
$l16 = (int)(($l15 < -6917529027641081856));
$l11 = ($l16) ? $l5 : $t9;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = __add64((($l16) ? (((($l15 >> 56) & 255)) & 31) : $t11), -5);
$l7 = $l7 & 1;
$l18 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t12 = ($l2 === $l18);
if ($t12) { break 1; }
do {
do {
$t13 = ($l10 === 0);
if ($t13) { break 1; }
$l15 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t14 = !(($l9 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
F45::run(464204333, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
} while (false);
$t15 = !(($l15 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
$l5 = ($l1 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t16;
$t17 = __loadF64((($l5 + $l12) & 0xFFFFFFFF));
$l20 = $t17;
do {
do {
do {
do {
$t18 = ((1 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
do {
do {
$t19 = ($l17 & 0xFFFFFFFF);
if ($t19 === 0) { break 2; } elseif ($t19 === 1) { break 1; } else { break 2; }
} while (false);
do {
$t20 = F21::run($l11, 1058519, 6);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = F21::run($l11, 1057872, 6);
$t23 = $t22;
if ($t23) { break 3; }
$t24 = $l10;
if ($t24) { break 5; }
break 9;
} while (false);
__storeI64($l8 + 568, 0);
__storeI64($l8 + 560, 2);
__storeI32($l8 + 556, 0);
__storeI32($l8 + 552, 1061224);
$l14 = ($l14 + $l19) * (0.5);
F2376::run(($l8 + 144) & 0xFFFFFFFF, $l3, $l14, $l13);
if (($addr = $l8 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 352, $t25);
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 344, $t26);
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 336, $t27);
F191::run(($l8 + 336) & 0xFFFFFFFF, ($l8 + 552) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l8 + 336) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 552) & 0xFFFFFFFF, 1061224, 2, 928408667);
F2376::run(($l8 + 120) & 0xFFFFFFFF, $l3, $l14, $l20);
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 328, $t30);
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 320, $t31);
if (($addr = $l8 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 312, $t32);
F191::run(($l8 + 312) & 0xFFFFFFFF, ($l8 + 552) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 < 1);
if ($t34) { break 1; }
F64::run(($l8 + 312) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 552) & 0xFFFFFFFF, 1061224, 2, 928408667);
F187::run($l0, ($l8 + 552) & 0xFFFFFFFF);
if (($addr = $l8 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 < 1);
if ($t36) { break 10; }
F64::run(($l8 + 552) & 0xFFFFFFFF);
break 10;
} while (false);
$t37 = F21::run($l11, 1053583, 5);
$t38 = ($t37 === 0);
if ($t38) { break 2; }
} while (false);
$t39 = ($l7 === 0);
if ($t39) { break 3; }
$l21 = __fdiv(($l19 - $l14), (3.0));
$t40 = F2377::run($l1, $l2, $l9, $l4);
F2376::run(($l8 + 48) & 0xFFFFFFFF, $l3, $l14 + $l21, $l13 + ($l21 * $t40));
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 496, $t41);
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 488, $t42);
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 480, $t43);
$t44 = F2377::run($l1, $l2, $l15, $l4);
F2376::run(($l8 + 24) & 0xFFFFFFFF, $l3, $l19 - $l21, $l20 - ($l21 * $t44));
__storeI64($l8 + 448, 0);
__storeI64($l8 + 440, 2);
__storeI32($l8 + 436, 0);
__storeI32($l8 + 432, 1065477);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 472, $t45);
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 464, $t46);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 456, $t47);
F191::run(($l8 + 480) & 0xFFFFFFFF, ($l8 + 432) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 < 1);
if ($t49) { break 1; }
F64::run(($l8 + 480) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 432) & 0xFFFFFFFF, 1093912, 1, 928408667);
F191::run(($l8 + 456) & 0xFFFFFFFF, ($l8 + 432) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F64::run(($l8 + 456) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 432) & 0xFFFFFFFF, 1093912, 1, 928408667);
F187::run($l0, ($l8 + 432) & 0xFFFFFFFF);
if (($addr = $l8 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 < 1);
if ($t53) { break 8; }
F64::run(($l8 + 432) & 0xFFFFFFFF);
break 8;
} while (false);
$t54 = $l10;
if ($t54) { break 5; }
} while (false);
F2376::run(($l8 + 168) & 0xFFFFFFFF, $l3, $l14, $l20);
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t55;
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t56;
if (($addr = $l8 + 172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t57;
if (($addr = $l8 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t58;
break 5;
} while (false);
do {
$t59 = (((int)(($l6 > (0.0)))) === 0);
if ($t59) { break 1; }
__storeI64($l8 + 424, 0);
__storeI64($l8 + 416, 2);
__storeI32($l8 + 412, 0);
__storeI32($l8 + 408, 1065477);
$l21 = $l6 * ($l19 - $l14);
F2376::run(($l8 + 96) & 0xFFFFFFFF, $l3, $l14 + $l21, $l13);
if (($addr = $l8 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 304, $t60);
if (($addr = $l8 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 296, $t61);
if (($addr = $l8 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 288, $t62);
F191::run(($l8 + 288) & 0xFFFFFFFF, ($l8 + 408) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run(($l8 + 288) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 408) & 0xFFFFFFFF, 1093912, 1, 928408667);
F2376::run(($l8 + 72) & 0xFFFFFFFF, $l3, $l19 - $l21, $l20);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 280, $t65);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 272, $t66);
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 264, $t67);
F191::run(($l8 + 264) & 0xFFFFFFFF, ($l8 + 408) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 < 1);
if ($t69) { break 1; }
F64::run(($l8 + 264) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 408) & 0xFFFFFFFF, 1093912, 1, 928408667);
F187::run($l0, ($l8 + 408) & 0xFFFFFFFF);
if (($addr = $l8 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 < 1);
if ($t71) { break 6; }
F64::run(($l8 + 408) & 0xFFFFFFFF);
break 6;
} while (false);
F187::run($l0, 1245912);
break 5;
} while (false);
$__bloodpdfEngineG0 = ($l8 + 576) & 0xFFFFFFFF;
return;
} while (false);
F48::run(464204333, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2376::run(($l8 + 192) & 0xFFFFFFFF, $l3, $l19, $l13);
if (($addr = $l8 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t72;
if (($addr = $l8 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t73;
if (($addr = $l8 + 196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t74;
if (($addr = $l8 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t75;
} while (false);
__storeI32($l8 + 528, $l16);
__storeI64($l8 + 520, 0);
__storeI64($l8 + 512, 2);
__storeI32($l8 + 508, 0);
__storeI32($l8 + 504, 1061224);
__storeI32($l8 + 532, $l5);
__storeI64($l8 + 536, $l22);
__storeI64($l8 + 544, $l9);
F191::run(($l8 + 528) & 0xFFFFFFFF, ($l8 + 504) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 < 1);
if ($t77) { break 1; }
F64::run(($l8 + 528) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 504) & 0xFFFFFFFF, 1061224, 2, 928408667);
F187::run($l0, ($l8 + 504) & 0xFFFFFFFF);
if (($addr = $l8 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l8 + 504) & 0xFFFFFFFF);
} while (false);
F2376::run($l8, $l3, $l19, $l20);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t80;
__storeI64($l8 + 256, $l9);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 248, $t81);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 240, $t82);
F187::run($l0, ($l8 + 240) & 0xFFFFFFFF);
do {
$t83 = ($l9 < 1);
if ($t83) { break 1; }
F64::run(($l8 + 240) & 0xFFFFFFFF);
} while (false);
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
$l13 = $l20;
$l14 = $l19;
$l9 = $l15;
continue 1;
}
} while (false);
F48::run(464204333, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(464204333, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
