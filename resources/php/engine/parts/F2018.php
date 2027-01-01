<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2018 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l9 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__storeI64($l9 + 136, 0);
__storeI64($l9 + 128, 0);
__storeI64($l9 + 120, 0);
__storeI64($l9 + 96, 0);
__storeI64($l9 + 104, 0);
__storeI64($l9 + 112, 0);
__storeI64($l9 + 88, 0);
$l10 = (((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : 1;
$l11 = ($l1 + 1472) & 0xFFFFFFFF;
$l12 = ($l4 & 0xFFFFFFFF);
$l5 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l5 === $l3);
if ($t0) { break 6; }
$l13 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
do {
$t1 = __loadI32((($l2 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t1;
$t2 = (($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) > __s32(4294967294));
if ($t2) { break 1; }
F133::run(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 2;
} while (false);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $l14;
$t4 = !(($l15 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 5; }
$l5 = $l13;
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI328U((((($t5 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t7 = ($t6 + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 1; } else { continue 3; }
} while (false);
F133::run(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 2;
} while (false);
F873::run(($l9 + 8) & 0xFFFFFFFF, $l11, $l14);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
__storeI64($l9 + 80, $l5);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 72, $t9);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 64, $t10);
$t11 = F1353::run(($l9 + 64) & 0xFFFFFFFF);
$l16 = $t11;
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F64::run(($l9 + 64) & 0xFFFFFFFF);
} while (false);
$l5 = $l13;
$t13 = $l16 & 1;
if ($t13) { continue 1; }
$l16 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = !(($l15 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t17 = __loadI32((($t16 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t17;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = !(($l16 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN));
if ($t19) { break 4; }
$l5 = $l13;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = ($t20 + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l17 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t21;
$t22 = ($l16 === 20);
if ($t22) { continue 1; }
$l5 = $l13;
if (($addr = $l17 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = (($t23 & 6) === 2);
if ($t24) { continue 1; }
do {
$t25 = ($l16 === 14);
if ($t25) { break 1; }
F133::run(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 2;
} while (false);
do {
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t26;
$t27 = ($l5 === 0);
if ($t27) { break 1; }
if (($addr = $l9 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2019::run($l1, $t28, $l5, $l4, $t29, $t30, ($l9 + 88) & 0xFFFFFFFF, $l7, $l8, ($l9 + 120) & 0xFFFFFFFF);
__storeI64($l9 + 104, 0);
} while (false);
$t31 = F2020::run($l11, $l14, 1248552);
$l18 = $t31;
$l19 = 1;
do {
$t32 = F2021::run($l11, $l14, 1248144);
$l5 = $t32;
$t33 = (($l5 & 255) !== 1);
if ($t33) { break 1; }
$l19 = $l10;
$t34 = (($l5 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
$l5 = (($l5 >> 32) & 4294967295);
$l19 = ((__s32((($l5 & 0xFFFFFFFF))) > __s32(0))) ? $l5 : 1;
} while (false);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t35;
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t36;
$l20 = ((($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l5;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t37;
$l16 = ($l21 + (((($l5 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t38 = ($l20 === $l5);
if ($t38) { break 1; }
if (($addr = $l16) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t40 = $t39;
if ($t40) { break 2; }
$l20 = $l5;
} while (false);
$l22 = (\is_int($v64 = $l20 + $l18) ? $v64 : __add64($l20, $l18));
$l16 = (int)((($l22 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
do {
do {
$t41 = (($l19 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t41) { break 1; }
$t42 = $l16;
if ($t42) { break 5; }
do {
$t43 = !(($l15 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t43) { break 1; }
F1006::run($l6, (\is_int($v64 = $l22 - $l15) ? $v64 : __sub64($l22, $l15)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t44;
$t45 = !(($l15 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t45) { break 2; }
$t46 = F74::run($l6, 2, 1133354655);
__storeI3216($t46, 0);
continue 1;
}
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t47;
} while (false);
$l5 = (\is_int($v64 = $l15 - $l20) ? $v64 : __sub64($l15, $l20));
$l15 = ((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l16 = ($l21 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l23 = ((((($l19 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l19 : 65535) & 0xFFFFFFFF);
$l21 = $l23 & 65535;
$l5 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l5 === 0);
if ($t48) { break 3; }
$t49 = ($l15 === 0);
if ($t49) { break 8; }
do {
if (($addr = $l16) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 >= $l21);
if ($t51) { break 1; }
__storeI3216($l16, $l23);
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l16 = ($l16 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t52 = $l16;
if ($t52) { break 7; }
} while (false);
do {
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = !(($t53 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
__storeI64($l7, $l22);
} while (false);
__storeI6416($l9 + 56, $l18);
__storeI6432($l9 + 40, $l20);
__storeI32($l9 + 36, $l14);
__storeI328($l9 + 61, 0);
__storeI32($l9 + 44, $l12);
__storeI64($l9 + 48, 0);
if (($addr = $l17 + 3058) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l9 + 60, $t55);
__storeI6416($l9 + 58, ((($l19 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l19 : 65535);
F1903::run(($l9 + 120) & 0xFFFFFFFF, ($l9 + 36) & 0xFFFFFFFF);
__storeI64($l9 + 88, $l22);
$l5 = $l13;
continue 4;
} while (false);
$l16 = ($l16 + 2) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
break;
}
F45::run(566677327, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(566677327, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(566677327, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(566677327, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(566677327, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t56;
$t57 = ($l5 === 0);
if ($t57) { break 1; }
if (($addr = $l9 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t58;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2019::run($l1, $l14, $l5, $l4, $t59, $t60, ($l9 + 88) & 0xFFFFFFFF, $l7, $l8, ($l9 + 120) & 0xFFFFFFFF);
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = (((int)(($t61 === 0))) === 0);
if ($t62) { break 2; }
break 3;
} while (false);
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 === 0);
if ($t64) { break 2; }
if (($addr = $l9 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t65;
} while (false);
F85::run($l14);
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t66;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t67;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l5 === 0);
if ($t68) { break 2; }
do {
if (($addr = $l14) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t69;
$t70 = ($l1 === 0);
if ($t70) { break 1; }
__storeI3216($l14, ($l1 + 4294967295) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l14 = ($l14 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t71);
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t72);
if (($addr = $l9 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t73);
$__bloodpdfEngineG0 = ($l9 + 144) & 0xFFFFFFFF;
}
}
