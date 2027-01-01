<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F889 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 16) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 56, $l3);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 48, $l4);
if (($addr = $l2 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 44, $t2);
if (($addr = $l2 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI32($l2 + 40, $l1);
$l5 = (int)(($l3 < -6917529027641081856));
$l6 = ($l5) ? (($l2 + 40) & 0xFFFFFFFF) : $l1;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$l11 = ($l5) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t4 = ($l11 === 0);
if ($t4) { break 1; }
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t5;
$t6 = ($l1 !== 45);
if ($t6) { break 1; }
$l10 = 1;
$l9 = 1;
break 2;
} while (false);
$l10 = ((int)((($l1 & 255) === 43)));
$l9 = 0;
} while (false);
$l12 = ((($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l10;
$l1 = ($l6 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = 0;
$l4 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l12 === $l10);
if ($t7) { break 2; }
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t8;
$l14 = ($l5 + 4294967248) & 0xFFFFFFFF;
$t9 = (($l14 & 255) < 10);
if ($t9) { break 1; }
$l14 = $l8 | ((int)(($l5 !== 46)));
$l8 = 1;
$t10 = (($l14 & 1) === 0);
if ($t10) { break 2; }
$t11 = (($l13 & 1) === 0);
if ($t11) { break 5; }
$t12 = (($l5 | 32) === 101);
if ($t12) { break 7; }
$t13 = ($l3 < 1);
if ($t13) { break 15; }
F64::run(($l2 + 40) & 0xFFFFFFFF);
break 15;
} while (false);
do {
$t14 = ((99999999999999999 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$l4 = __add64(((\is_int($v64 = $l4 * 10) ? $v64 : __mul64($l4, 10))), ($l14 & 255));
$l13 = 1;
$l5 = $l8 & 1;
$l8 = 0;
$t15 = ($l5 === 0);
if ($t15) { break 2; }
$l15 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t16 = ($l15 >= $l7);
if ($t16) { break 8; }
$l8 = 1;
$l13 = 1;
$l7 = $l15;
break 2;
} while (false);
$l13 = 1;
do {
$t17 = (($l8 & 1) === 0);
if ($t17) { break 1; }
$l8 = 1;
break 2;
} while (false);
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t18 = ($l15 < $l7);
if ($t18) { break 8; }
$l8 = 0;
$l7 = $l15;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
$t19 = $l13 & 1;
if ($t19) { break 2; }
} while (false);
$l12 = 0;
$l16 = 0;
$t20 = ($l3 < 1);
if ($t20) { break 14; }
F64::run(($l2 + 40) & 0xFFFFFFFF);
$l16 = 0;
$l12 = 0;
break 14;
} while (false);
$t21 = ($l3 < 1);
if ($t21) { break 10; }
F64::run(($l2 + 40) & 0xFFFFFFFF);
break 10;
} while (false);
$l5 = 0;
do {
$l17 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t22 = !(($l17 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$l5 = 1;
do {
$t23 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$l1 = $t23;
$t24 = ($l1 !== 45);
if ($t24) { break 1; }
$l17 = (\is_int($v64 = $l10 + 2) ? $v64 : __add64($l10, 2));
break 2;
} while (false);
$l17 = ((($l1 & 255) === 43)) ? ((\is_int($v64 = $l10 + 2) ? $v64 : __add64($l10, 2))) : $l17;
$l5 = 0;
} while (false);
$l10 = ((($l17 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l17;
$l1 = ($l6 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = 0;
$l12 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l10 === $l12);
if ($t25) { break 2; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t26;
$t27 = ($l8 <= 47);
if ($t27) { break 5; }
$t28 = ($l8 >= 58);
if ($t28) { break 6; }
do {
$t29 = ($l15 >= 10000);
if ($t29) { break 1; }
F20::run($l2, $l15, $l15 >> (63 & 63), 10, 0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t31;
$t32 = ($t30 !== ($l15 >> (63 & 63)));
if ($t32) { break 8; }
$l15 = __add64($l15, (((($l8 + 4294967248) & 0xFFFFFFFF)) & 255));
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
$t33 = ($l3 < 1);
if ($t33) { break 7; }
break 6;
} while (false);
F45::run(518866817, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(518866817, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l12;
$t34 = ($l3 >= 1);
if ($t34) { break 3; }
break 4;
} while (false);
$l10 = $l12;
$t35 = ($l3 >= 1);
if ($t35) { break 2; }
break 3;
} while (false);
F45::run(518866817, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l2 + 40) & 0xFFFFFFFF);
} while (false);
$l12 = 0;
$l16 = 0;
$t36 = ($l10 === $l17);
if ($t36) { break 5; }
$l12 = ($l5) ? ((\is_int($v64 = 0 - $l15) ? $v64 : __sub64(0, $l15))) : $l15;
$t37 = (int)(($l12 < 0));
$l12 = (\is_int($v64 = $l7 + $l12) ? $v64 : __add64($l7, $l12));
$t38 = ($t37 !== ((int)(($l12 < $l7))));
if ($t38) { break 3; }
$l7 = $l12;
} while (false);
$l12 = 0;
$l16 = 0;
$t39 = (($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t39) { break 4; }
} while (false);
$l18 = __u64tof($l4);
do {
$t40 = ($l4 === 0);
if ($t40) { break 1; }
$t41 = ($l7 === 0);
if ($t41) { break 1; }
$l10 = $l7;
do {
$t42 = ($l7 > -1);
if ($t42) { break 1; }
$t43 = ($l7 === (PHP_INT_MIN));
if ($t43) { break 4; }
$l10 = (\is_int($v64 = 0 - $l7) ? $v64 : __sub64(0, $l7));
} while (false);
$l10 = ((($l10 ^ \PHP_INT_MIN) < (400 ^ \PHP_INT_MIN))) ? $l10 : 400;
$l19 = 1.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = ($l10 === 0);
if ($t44) { break 2; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l19 = $l19 * (10.0);
continue 1;
}
} while (false);
do {
do {
$t45 = ($l7 > -1);
if ($t45) { break 1; }
$l18 = __fdiv($l18, $l19);
break 2;
} while (false);
$l18 = $l19 * $l18;
} while (false);
$l12 = 0;
$l16 = 0;
$t46 = ((\abs($l18)) == (INF));
if ($t46) { break 4; }
} while (false);
$l16 = \unpack('q', \pack('e', (($l9) ? (-$l18) : $l18)))[1];
$l12 = 1;
break 3;
} while (false);
F45::run(518866817, 232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(518866817, 269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0, $l12);
__storeI64($l0 + 8, $l16);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
