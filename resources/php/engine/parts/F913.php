<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F913 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l6 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 1.0;
do {
$t0 = ($l5 < (1.0));
if ($t0) { break 1; }
$t1 = ($l5 != $l5);
if ($t1) { break 1; }
$l7 = $l5;
$t2 = ($l5 != (1.0));
if ($t2) { break 1; }
$l7 = 1.0;
} while (false);
$l8 = ($l6 + 144) & 0xFFFFFFFF;
F78::run(($l6 + 48) & 0xFFFFFFFF, 0, 0, 0, 40, $l2, 0, 1571345671);
__storeI64($l6 + 384, 0);
__storeI32($l6 + 380, 0);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 392, $t3);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l6 + 376, $t4);
$l9 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l9 === 0);
if ($t5) { break 2; }
$t6 = F74::run(($l6 + 376) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t6, $l1, 40);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t7 = (($l2 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
F914::run(($l6 + 376) & 0xFFFFFFFF, $l4);
do {
if (($addr = $l6 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
$t9 = ((1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t10);
if (($addr = $l6 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t11);
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t12);
break 3;
} while (false);
__storeI64($l6 + 368, 0);
__storeI64($l6 + 360, 0);
__storeI64($l6 + 352, 0);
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
$t13 = (($l3 & 1) === 0);
if ($t13) { break 1; }
if (($addr = $l6 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t14;
$l1 = ($l11 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t15 = __loadF64((($l1 + 4294967256) & 0xFFFFFFFF));
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t16;
$l12 = $t15 - $l5;
$t17 = (((int)(($l12 <= (0.0005)))) === 0);
if ($t17) { break 2; }
$t18 = __loadI32((($l1 + 4294967288) & 0xFFFFFFFF));
$l3 = $t18;
do {
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 === 0);
if ($t20) { break 1; }
F85::run($l11);
} while (false);
F75::run(($l6 + 32) & 0xFFFFFFFF, 0, 1, 0, 40, 1571345671);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t21;
if (($addr = $l6 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t22;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeI328($l1 + 38, 0);
__storeI3216($l1 + 36, 0);
__storeI32($l1 + 32, $l3);
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, 2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
__storeI64((($l1 + 48) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 40) & 0xFFFFFFFF), 4607182418800017408);
__storeI64((($l1 + 56) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 64) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 76) & 0xFFFFFFFF), 0);
__storeI32((($l1 + 72) & 0xFFFFFFFF), $l3);
break 12;
} while (false);
if (($addr = $l6 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t23;
$t24 = ($l7 > (1.0001));
if ($t24) { break 2; }
break 8;
} while (false);
$t25 = F915::run(__fdiv(((0.0) - $l5), $l12));
$l2 = $t25;
$t26 = F915::run(__fdiv(($l7 - $l5), $l12));
$l9 = $t26;
$l13 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$t27 = ($l13 < $l9);
if ($t27) { break 3; }
$l9 = (\is_int($v64 = $l13 - $l2) ? $v64 : __sub64($l13, $l2));
$t28 = (((int)(($l13 < $l2))) !== ((int)(($l9 < 0))));
if ($t28) { break 4; }
do {
$t29 = ($l9 < 65);
if ($t29) { break 1; }
$l13 = (\is_int($v64 = $l2 + 64) ? $v64 : __add64($l2, 64));
$t30 = ($l13 < $l2);
if ($t30) { break 6; }
} while (false);
$l5 = __fdiv($l12, $l7);
$l14 = $l5 + (1.0);
$l15 = -$l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l2 > $l13);
if ($t31) { break 3; }
$l4 = $l12 * ((float)$l2);
$l9 = $l10;
$l1 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l9 === 0);
if ($t32) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = __fdiv(($l4 + $t33), $l7);
$t34 = (((int)(($l5 >= $l15))) === 0);
if ($t34) { break 1; }
$t35 = (((int)(($l5 <= $l14))) === 0);
if ($t35) { break 1; }
$t36 = __loadI32((($l1 + 32) & 0xFFFFFFFF));
$l16 = $t36;
$t37 = F74::run(($l6 + 352) & 0xFFFFFFFF, 40, 1571345671);
$l3 = $t37;
__storeI64($l3 + 8, 0);
__storeF64($l3, $l5);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 24, 0);
__storeI328($l3 + 38, 0);
__storeI3216($l3 + 36, 0);
__storeI32($l3 + 32, $l16);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t38 = ($l9 < $l2);
if ($t38) { break 7; }
$l2 = $l9;
continue 1;
}
} while (false);
$l9 = $l10;
$l1 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l9 === 0);
if ($t39) { break 7; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l1, __fdiv($t40, $l7));
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t41;
$t42 = (($l2 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t42) { break 5; }
if (($addr = $l6 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t43;
break 6;
} while (false);
F45::run(785672835, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(785672835, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(785672835, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(785672835, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = $l11;
$l2 = $l10;
} while (false);
$l10 = 0;
__storeI64($l6 + 344, 0);
__storeI64($l6 + 336, 0);
__storeI64($l6 + 328, 0);
do {
do {
do {
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 > (0.0));
if ($t45) { break 1; }
$l1 = ($l17 + 4294967288) & 0xFFFFFFFF;
$l3 = 0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l9;
$l18 = $l3;
$l9 = $l10;
$t46 = ($l2 === $l9);
if ($t46) { break 2; }
$l10 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l16 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = 1;
$l19 = ($l1 + 40) & 0xFFFFFFFF;
$l1 = $l19;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t47;
$t48 = ($l5 <= (1.0E-9));
if ($t48) { continue 1; }
break;
}
$l1 = ($l13 & 0xFFFFFFFF);
do {
$t49 = (($l18 & 1) === 0);
if ($t49) { break 1; }
$l3 = ($l17 + ((($l1 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t50;
$t51 = (((int)(($l7 < (-1.0E-9)))) === 0);
if ($t51) { break 1; }
$l5 = $l5 - $l7;
$t52 = (((int)(($l5 > (1.0E-9)))) === 0);
if ($t52) { break 1; }
F884::run(($l6 + 324) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, $l19, __fdiv(((0.0) - $l7), $l5));
if (($addr = $l6 + 324) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t53;
break 5;
} while (false);
$t54 = __loadI32((((($l17 + ((($l1 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF));
$l3 = $t54;
break 3;
} while (false);
$t55 = __loadI32((((($l17 + (__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l3 = $t55;
break 2;
} while (false);
if (($addr = $l17 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t56;
} while (false);
__storeI32($l6 + 324, $l3);
} while (false);
$t57 = F74::run(($l6 + 328) & 0xFFFFFFFF, 40, 1571345671);
$l1 = $t57;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, $l3);
$l9 = $l2;
$l1 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l9 === 0);
if ($t58) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t59;
$t60 = (((int)(($l5 > (0.0001)))) === 0);
if ($t60) { break 1; }
$t61 = (((int)(($l5 < (0.9999)))) === 0);
if ($t61) { break 1; }
$t62 = __loadI32((($l1 + 32) & 0xFFFFFFFF));
$l16 = $t62;
$t63 = F74::run(($l6 + 328) & 0xFFFFFFFF, 40, 1571345671);
$l3 = $t63;
__storeI64($l3 + 8, 0);
__storeF64($l3, $l5);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 24, 0);
__storeI328($l3 + 38, 0);
__storeI3216($l3 + 36, 0);
__storeI32($l3 + 32, $l16);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 >= (1.0));
if ($t65) { break 1; }
$l1 = $l17;
$l9 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l9;
$t66 = ($l2 === $l10);
if ($t66) { break 2; }
$l9 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t67;
$t68 = (((int)(($l5 >= (0.999999999)))) === 0);
if ($t68) { continue 1; }
break;
}
do {
$l3 = ($l17 + (__mul32(((((\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1))) & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t69;
$t70 = (((int)(($l7 >= (0.999999999)))) === 0);
if ($t70) { break 1; }
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 320, $t71);
break 4;
} while (false);
do {
$l5 = $l5 - $l7;
$t72 = (((int)(($l5 <= (1.0E-9)))) === 0);
if ($t72) { break 1; }
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 320, $t73);
break 4;
} while (false);
F884::run(($l6 + 320) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF, __fdiv(((1.0) - $l7), $l5));
break 3;
} while (false);
$t74 = __loadI32((((($l17 + (__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
__storeI32($l6 + 320, $t74);
break 2;
} while (false);
if (($addr = $l17 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 320, $t75);
} while (false);
do {
if (($addr = $l6 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 === 0);
if ($t77) { break 1; }
$t78 = __loadI6432U($l6 + 352);
F85::run($t78);
} while (false);
do {
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t80 = ($t79 === 0);
if ($t80) { break 1; }
F85::run($l11);
} while (false);
if (($addr = $l6 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t81;
$t82 = F74::run(($l6 + 328) & 0xFFFFFFFF, 40, 1571345671);
$l1 = $t82;
__storeI64($l1 + 8, 0);
__storeI64($l1, 4607182418800017408);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 24, 0);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, $l3);
do {
if (($addr = $l6 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t83;
$t84 = ($l10 === 0);
if ($t84) { break 1; }
F78::run(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 40, $l10, 0, 1571345671);
__storeI64($l6 + 304, 0);
__storeI32($l6 + 300, 0);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 312, $t85);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l6 + 296, $t86);
if (($addr = $l6 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t87;
__copy($__bloodpdfEngineM, ($l6 + 152) & 0xFFFFFFFF, $l19, 40);
$t88 = F74::run(($l6 + 296) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t88, ($l6 + 152) & 0xFFFFFFFF, 40);
$l1 = ($l6 + 120) & 0xFFFFFFFF;
$l3 = ((($l6 + 216) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l16 = ((($l6 + 256) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l2 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t89 = ($l2 === $l10);
if ($t89) { break 1; }
$l11 = ($l19 + (__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 256) & 0xFFFFFFFF, ($l11 + 4294967256) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l6 + 216) & 0xFFFFFFFF, $l11, 40);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t91;
$l4 = $t90 - $l7;
$t92 = (((int)(($l4 > (0.002)))) === 0);
if ($t92) { break 2; }
if (($addr = $l6 + 291) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t93 & 255;
$t94 = ($l11 === 0);
if ($t94) { break 2; }
if (($addr = $l6 + 251) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t95 & 255;
$t96 = ($l18 === 0);
if ($t96) { break 2; }
$t97 = ($l11 === $l18);
if ($t97) { break 2; }
do {
if (($addr = $l6 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = ($t98 !== $t99);
if ($t100) { break 1; }
if (($addr = $l6 + 289) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t101 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 249) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$t103 = ($t101 !== $t102);
if ($t103) { break 1; }
if (($addr = $l6 + 290) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6 + 250) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
$t106 = ($t104 === $t105);
if ($t106) { break 3; }
} while (false);
$l9 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t107 = ($l9 === 12);
if ($t107) { break 3; }
$l5 = __fdiv((__u64tof($l9)), (12.0));
F884::run($l8, $l16, $l3, $l5);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1 + 16, 0);
__storeI328($l6 + 150, 0);
__storeI3216($l6 + 148, 0);
__storeF64($l6 + 112, $l7 + ($l4 * $l5));
$t108 = F74::run(($l6 + 296) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t108, ($l6 + 112) & 0xFFFFFFFF, 40);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t110 = ($t109 === 0);
if ($t110) { break 1; }
F85::run($l19);
} while (false);
__storeI64($l6 + 208, 0);
__storeI64($l6 + 200, 0);
__storeI64($l6 + 192, 0);
if (($addr = $l6 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t111;
$t112 = ($l9 === 0);
if ($t112) { break 3; }
if (($addr = $l6 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t113;
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, $l11, 40);
$t114 = F74::run(($l6 + 192) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t114, ($l6 + 72) & 0xFFFFFFFF, 40);
$l3 = ($l11 + 40) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t115 = ($l9 === 0);
if ($t115) { break 1; }
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t116;
$l10 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t117 = (($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t117) { break 9; }
$t118 = __loadI32((($l3 + 32) & 0xFFFFFFFF));
$l16 = $t118;
if (($addr = $l6 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t119;
$t120 = __loadF64((($l1 + (__mul32((($l10 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF));
$l7 = $t120;
$t121 = ($l9 !== 1);
if ($t121) { break 2; }
$l5 = 1.0;
$t122 = (((int)(($l7 >= (0.9999)))) === 0);
if ($t122) { break 3; }
$t123 = !((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t123) { break 3; }
$l1 = ($l1 + (__mul32((($l2 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l8 = ($l1 + 4294967264) & 0xFFFFFFFF;
__storeI64($l8, 0);
__storeI64((($l1 + 4294967256) & 0xFFFFFFFF), 4607180617360166460);
__storeI64($l8 + 8, 0);
__storeI64($l8 + 16, 0);
__storeI328((($l1 + 4294967294) & 0xFFFFFFFF), 0);
__storeI3216((($l1 + 4294967292) & 0xFFFFFFFF), 0);
break 3;
} while (false);
do {
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t125 = ($t124 === 0);
if ($t125) { break 1; }
F85::run($l11);
} while (false);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t126);
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t127);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t128);
break 11;
} while (false);
do {
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t129;
$t130 = (((int)(($l5 <= ($l7 + (0.0001))))) === 0);
if ($t130) { break 1; }
$l5 = $l7 + (0.0002);
$t131 = ($l5 < (0.9997));
if ($t131) { break 1; }
$l5 = 0.9997;
} while (false);
$t132 = (((int)(($l5 > $l7))) === 0);
if ($t132) { break 2; }
$t133 = (((int)(($l5 < (0.9998)))) === 0);
if ($t133) { break 2; }
} while (false);
$t134 = F74::run(($l6 + 192) & 0xFFFFFFFF, 40, 1571345671);
$l1 = $t134;
__storeI64($l1 + 8, 0);
__storeF64($l1, $l5);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 24, 0);
__storeI328($l1 + 38, 0);
__storeI3216($l1 + 36, 0);
__storeI32($l1 + 32, $l16);
} while (false);
$l3 = ($l3 + 40) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
continue 1;
}
} while (false);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t135 = F74::run(($l6 + 296) & 0xFFFFFFFF, 40, 1571345671);
__copy($__bloodpdfEngineM, $t135, ($l6 + 216) & 0xFFFFFFFF, 40);
continue 1;
}
} while (false);
F48::run(785672835, 359);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(785672835, 375);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l6 + 312, 0);
__storeI64($l6 + 304, 0);
__storeI64($l6 + 296, 0);
F48::run(785672835, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t136);
if (($addr = $l6 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t137);
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t138);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 400) & 0xFFFFFFFF;
}
}
