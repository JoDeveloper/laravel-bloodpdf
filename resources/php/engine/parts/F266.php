<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F266 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 72, 0);
__storeI64($l7 + 64, 0);
__storeI64($l7 + 56, 0);
do {
do {
$l8 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
$t0 = (($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$t1 = !(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
do {
$t2 = F256::run($l1, $l2, $l3);
$l9 = $t2 & 65535;
$l10 = __add64($l8, ((\is_int($v64 = $l9 * 6) ? $v64 : __mul64($l9, 6))));
$t3 = (($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
$t4 = (($l4 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t5 = ($l11 === $l9);
if ($t5) { break 1; }
$l12 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l10 = 0;
$l13 = 0;
$l14 = __add64(((\is_int($v64 = $l11 * 6) ? $v64 : __mul64($l11, 6))), $l8);
$t6 = F255::run($l1, $l2, $l14);
$l15 = $t6;
$l16 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === $l10);
if ($t7) { break 3; }
do {
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === $l15);
if ($t9) { break 1; }
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 2;
} while (false);
break;
}
$l11 = $l12;
$t10 = (($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < __s32(0));
if ($t10) { continue 3; }
do {
$l11 = (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4));
$t11 = (($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
do {
$t12 = F256::run($l1, $l2, $l11);
$l14 = __add64($l3, ($t12 & 65535));
$t13 = (($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
do {
$l17 = (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4));
$t14 = (($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$l11 = $l12;
$t15 = (($l4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t15) { continue 6; }
do {
$t16 = F256::run($l1, $l2, (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2)));
$l18 = $t16 & 65535;
$l14 = __add64($l17, ($l18 << (1 & 63)));
$t17 = (($l14 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
$l11 = $l12;
$t18 = (($l4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t18) { continue 7; }
$l11 = 0;
$l19 = ($l10 & 0xFFFFFFFF);
$l15 = $l19 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l11 === $l18);
if ($t19) { break 7; }
$l14 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t20 = F256::run($l1, $l2, __add64(($l11 << (1 & 63)), $l17));
$l20 = $t20;
if (($addr = $l7 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t21;
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t22;
$l13 = $l20 & 65535;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l10 === 0);
if ($t23) { break 2; }
do {
if (($addr = $l16) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 !== $l13);
if ($t25) { break 1; }
$t26 = __loadI328U((($l16 + 2) & 0xFFFFFFFF));
$t27 = ($t26 === $l15);
if ($t27) { break 4; }
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t28 = F74::run(($l7 + 56) & 0xFFFFFFFF, 4, 1337846489);
$l16 = $t28;
__storeI328($l16 + 2, $l19);
__storeI3216($l16, $l20);
} while (false);
$l11 = $l14;
continue 1;
}
} while (false);
F45::run(668923244, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668923244, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668923244, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668923244, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
$t30 = (($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
$l10 = 0;
F78::run(($l7 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l6, 0, 1337846489);
__storeI64($l7 + 40, 0);
__storeI32($l7 + 36, 0);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 48, $t31);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l7 + 32, $t32);
$l2 = $l6 << (8 & 63);
if (($addr = $l7 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t33;
$l16 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l2 === $l10);
if ($t34) { break 2; }
$t35 = __loadI6416U($l16);
$l11 = $t35;
$t36 = __loadI648U((($l16 + 2) & 0xFFFFFFFF));
$l14 = $t36;
$t37 = F74::run(($l7 + 32) & 0xFFFFFFFF, 8, 1337846489);
__storeI64($t37, $l14 | (($l11 << (32 & 63)) | $l10));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 256) ? $v64 : __add64($l10, 256));
continue 1;
}
} while (false);
if (($addr = $l7 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t38;
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t39;
F273::run($l15, $l10);
$l16 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t40 = ($l10 === 0);
if ($t40) { break 1; }
$t41 = (((int)(($l6 === 0))) === 0);
if ($t41) { break 2; }
F48::run(668923244, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 === 0);
if ($t43) { break 3; }
F85::run($l15);
break 3;
} while (false);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t44;
__storeI648((($l13 + 2) & 0xFFFFFFFF), $l11);
__storeI6416($l13, (($l11 >> 32) & 4294967295));
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t45);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t46);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t47);
break 6;
} while (false);
$l11 = $l12;
continue 1;
}
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
F45::run(668923244, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668923244, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
}
}
