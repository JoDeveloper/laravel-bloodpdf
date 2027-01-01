<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2529 {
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
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
do {
do {
$t0 = !(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l6 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
F2550::run($l0, $l6);
$l7 = 0;
do {
if (($addr = $l0 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ((int)(($t1 !== 0))) & ((int)(($t2 === 0)));
$t3 = $l8;
if ($t3) { break 1; }
if (($addr = $l0 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = $t4;
if ($t5) { break 1; }
$t6 = F2546::run($l0);
$l7 = $t6;
} while (false);
$t7 = F2534::run($l0);
$l9 = $t7;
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
if (($addr = $l0 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = !(($l9 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
do {
$l10 = $l7 & 255;
$t10 = ($l10 !== 0);
if ($t10) { break 1; }
if (($addr = $l0 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI32((($t11 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t12;
$t13 = ($l9 === 4294967295);
if ($t13) { break 1; }
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $l9;
$t15 = !(($l11 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN));
if ($t15) { break 3; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t16 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t17 = __loadI328U((($l12 + 26) & 0xFFFFFFFF));
$t18 = ($t17 !== 2);
if ($t18) { break 1; }
$t19 = __loadI6432U($l12 + 16);
$l13 = $t19;
$t20 = __loadI6432U($l12 + 12);
$l14 = (\is_int($v64 = $l13 + $t20) ? $v64 : __add64($l13, $t20));
if (($addr = $l0 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($l14 !== $t21);
if ($t22) { break 1; }
$l8 = ($l0 + 368) & 0xFFFFFFFF;
do {
$t23 = (($l4 & 1) === 0);
if ($t23) { break 1; }
F2548::run($l1, $l2, $l3, 0, $l8);
break 12;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t24;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l7 < -6917529027641081856));
$l7 = ($l4) ? (((($l7 >> 56) & 255)) & 31) : $t25;
$t26 = !(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t26) { break 10; }
F48::run(827890246, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l0 + 368) & 0xFFFFFFFF;
if (($addr = $l0 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t27;
do {
$t28 = $l4 & 1;
if ($t28) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t29;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l13 < -6917529027641081856));
$l13 = ($l4) ? (((($l13 >> 56) & 255)) & 31) : $t30;
$t31 = !(($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t31) { break 4; }
F48::run(827890246, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2548::run($l1, $l2, $l3, 0, $l9);
break 4;
} while (false);
F48::run(827890246, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827890246, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l4) ? $l1 : $t32;
$l1 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t33 = __loadI328S($l1);
$t34 = (($t33 >= 0x80000000 ? $t33 - 0x100000000 : $t33) <= __s32(4294967231));
if ($t34) { break 2; }
do {
$t35 = ($l3 === $l13);
if ($t35) { break 1; }
$t36 = __loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t37 = (($t36 >= 0x80000000 ? $t36 - 0x100000000 : $t36) <= __s32(4294967231));
if ($t37) { break 4; }
} while (false);
F98::run($l9, $l1, $l6);
} while (false);
if (($addr = $l0 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t38;
$l2 = (\is_int($v64 = $l3 - $l11) ? $v64 : __sub64($l3, $l11));
$t39 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t39) { break 3; }
$t40 = ($l2 === 0);
if ($t40) { break 7; }
do {
if (($addr = $l0 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 === 0);
if ($t42) { break 1; }
$t43 = !(($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t43) { break 8; }
__storeI64($l0 + 376, $l11);
break 8;
} while (false);
do {
$t44 = ($l10 !== 1);
if ($t44) { break 1; }
$l12 = (((($l7 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? 0 : $l2;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l11 & 0xFFFFFFFF);
$l1 = ($t45 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l3 === 0);
if ($t46) { break 2; }
$t47 = ($l3 === 0);
if ($t47) { break 6; }
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$l4 = ($t48 + 4294967287) & 0xFFFFFFFF;
$t49 = ($l4 > 23);
if ($t49) { break 1; }
$t50 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t50) { break 2; }
} while (false);
$t51 = F2547::run($l0, $l12, 2, 0, 0, $l9, ($l2 & 0xFFFFFFFF));
break 10;
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t52 = F2538::run($l0, 2, 0, $l8, ($l11 & 0xFFFFFFFF), ($l2 & 0xFFFFFFFF));
break 7;
} while (false);
F52::run(827890246, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(827890246, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(827890246, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(974986058, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l4) ? $l1 : $t53;
$l1 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t54 = __loadI328S($l1);
$t55 = (($t54 >= 0x80000000 ? $t54 - 0x100000000 : $t54) <= __s32(4294967231));
if ($t55) { break 3; }
do {
$t56 = ($l3 === $l7);
if ($t56) { break 1; }
$t57 = __loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t58 = (($t57 >= 0x80000000 ? $t57 - 0x100000000 : $t57) <= __s32(4294967231));
if ($t58) { break 5; }
} while (false);
F98::run($l8, $l1, $l6);
} while (false);
if (($addr = $l0 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t59;
$l2 = (\is_int($v64 = $l3 - $l14) ? $v64 : __sub64($l3, $l14));
$t60 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t60) { break 4; }
$l3 = (\is_int($v64 = $l13 + $l2) ? $v64 : __add64($l13, $l2));
$t61 = (($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t61) { break 5; }
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t62;
$t63 = !(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t63) { break 6; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t64;
$l4 = ($l3 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l2);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l1);
F665::run(($l5 + 8) & 0xFFFFFFFF, $l2, $l2, 1655780493);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t67;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t68;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 288, $t69);
__storeI64($l0 + 280, $l3);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l1);
} while (false);
__storeI32((((($l1 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF), $l4);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
F52::run(827890246, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(827890246, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(827890246, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(827890246, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827890246, 119);
throw new \RuntimeException('wasm trap: unreachable');
}
}
