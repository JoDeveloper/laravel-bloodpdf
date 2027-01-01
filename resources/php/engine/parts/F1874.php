<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1874 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (\is_int($v64 = $l2 + $l4) ? $v64 : __add64($l2, $l4));
$l8 = (int)((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
do {
do {
do {
do {
do {
$t0 = ($l1 !== 0);
if ($t0) { break 1; }
$t1 = $l8;
if ($t1) { break 2; }
break 4;
} while (false);
$t2 = $l8;
if ($t2) { break 2; }
$l9 = 65536;
$t3 = !__ltu64((__divu64(65536, $l1)), $l7);
if ($t3) { break 3; }
break 4;
} while (false);
F45::run(1786421239, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1786421239, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F20::run(($l6 + 48) & 0xFFFFFFFF, $l7, 0, $l1, 0);
do {
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 === 0);
if ($t5) { break 1; }
F45::run(1786421239, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
$l9 = ((($l9 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN))) ? $l9 : 65536;
} while (false);
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
$t8 = !(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
$t10 = !(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$t11 = __loadI6432U($l0);
$l11 = $l7 << (1 & 63);
F78::run(($l6 + 24) & 0xFFFFFFFF, $t11, $l10, $l7, 1, ((($l11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l11, 0, 1164100693);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t12;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t13);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l7);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = !(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
F962::run($l0, 0);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t15;
continue 1;
}
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t16;
$l13 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l13 === $l4);
if ($t17) { break 2; }
$l9 = 0;
$l7 = (\is_int($v64 = $l2 + $l13) ? $v64 : __add64($l2, $l13));
F20::run($l6, $l7, 0, $l1, 0);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l0 = (int)((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (int)(($t18 !== 0));
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l5 === $l9);
if ($t20) { continue 2; }
$t21 = $l0;
if ($t21) { break 4; }
$t22 = $l8;
if ($t22) { break 5; }
$l7 = (\is_int($v64 = $l3 + $l9) ? $v64 : __add64($l3, $l9));
$t23 = (($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t23) { break 6; }
$l7 = (\is_int($v64 = $l11 + $l7) ? $v64 : __add64($l11, $l7));
$t24 = (($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t24) { break 7; }
do {
$t25 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
__storeI328((($l12 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1786421239, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1786421239, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1786421239, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1786421239, 60);
throw new \RuntimeException('wasm trap: unreachable');
}
}
