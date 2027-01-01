<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2331 {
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$l6 = 0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$l8 = $l7;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l9 = __add64((__shru64(((\is_int($v64 = $l8 - $l6) ? $v64 : __sub64($l8, $l6))), 1)), $l6);
$t3 = !(($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
do {
$l10 = ($l9 & 0xFFFFFFFF);
$t4 = __loadI32((($l5 + ((($l10 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = $t4;
$t5 = ($l1 >= $l11);
if ($t5) { break 1; }
$l8 = $l9;
continue 8;
} while (false);
$t6 = ($l1 > $l11);
if ($t6) { break 6; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 === 0);
if ($t8) { break 8; }
break 9;
} while (false);
$t9 = F74::run($l0, 12, 1428114609);
$l11 = $t9;
__storeI3216($l11 + 8, $l3);
__storeI32($l11 + 4, $l2);
__storeI32($l11, $l1);
$l11 = __mul32((($l7 & 0xFFFFFFFF)), 12);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
$l8 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t13 = !(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t13) { break 4; }
$l10 = ((($l5 + $l11) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 16, $t14);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t15);
$t16 = !(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t16) { break 5; }
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 !== 0);
if ($t18) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l9);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l5);
F2343::run(($l4 + 24) & 0xFFFFFFFF, $l9, $l9, 1428114609);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t19;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t21);
__storeI64($l0 + 8, $l9);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$l10 = ($l5 + $l11) & 0xFFFFFFFF;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 8, $t22);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t23);
$l11 = ($l11 + 4294967284) & 0xFFFFFFFF;
$l7 = $l8;
continue 1;
}
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t24;
$t25 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t25) { break 4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t26;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l7);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l11);
F2343::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l7, 1428114609);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t29;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t30;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t31);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
$l11 = ($l11 + (__mul32((($l6 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
break 9;
} while (false);
F48::run(714057304, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(714057304, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(714057304, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(714057304, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l7);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l5);
F2343::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l7, 1428114609);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t33;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t34);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$l11 = ($l5 + ((($l10 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
} while (false);
__storeI32($l11, $l1);
__storeI3216($l11 + 8, $l3);
__storeI32($l11 + 4, $l2);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
