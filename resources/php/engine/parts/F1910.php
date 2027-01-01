<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1910 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l14 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = ((($l7 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN))) ? $l7 : 64;
$l16 = ($l8 + 8) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l3 + -4) ? $v64 : __add64($l3, -4));
$l18 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l19 = ($l10 + 1) & 0xFFFFFFFF;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t0;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1;
$l22 = 0;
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
$t2 = ($l22 === $l15);
if ($t2) { break 2; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
$t4 = ($l10 === 0);
if ($t4) { break 2; }
__storeI32($l12, ($l10 + 4294967295) & 0xFFFFFFFF);
$l7 = __add64(($l22 << (2 & 63)), $l6);
$t5 = (($l17 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$t6 = F256::run($l1, $l2, $l7);
$l10 = $t6;
$t7 = F256::run($l1, $l2, (\is_int($v64 = $l7 + 2) ? $v64 : __add64($l7, 2)));
$l23 = $t7;
$l7 = $l10 & 65535;
$t8 = !(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t8) { continue 1; }
$l10 = $l10 & 65535;
$t9 = ($l10 >= 8);
if ($t9) { break 3; }
$l10 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$t10 = __loadI64((($l8 + $l10) & 0xFFFFFFFF));
$l24 = $t10;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t11;
$t12 = !(($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t12) { continue 1; }
F1906::run($l14, $l0, $l1, $l2, $l3, $l4, $l5, $l23, $l24, 0, $l19, $l11, $l12, $l13);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 === 0);
if ($t14) { continue 1; }
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t15;
$t16 = ($l24 === $l25);
if ($t16) { continue 1; }
$l26 = (\is_int($v64 = $l24 - $l25) ? $v64 : __sub64($l24, $l25));
$l27 = (\is_int($v64 = $l25 - $l24) ? $v64 : __sub64($l25, $l24));
$l10 = ($l16 + $l10) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l18 === $l7);
if ($t17) { continue 2; }
do {
do {
$t18 = !(($l25 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$t19 = !(($l7 ^ \PHP_INT_MIN) < (7 ^ \PHP_INT_MIN));
if ($t19) { break 7; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t20;
$l29 = (\is_int($v64 = $l28 + $l26) ? $v64 : __add64($l28, $l26));
$t21 = (($l29 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t21) { break 8; }
__storeI64($l10, $l29);
break 2;
} while (false);
$t22 = ((6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t22) { break 8; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t23;
$t24 = (($l28 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
__storeI64($l10, (\is_int($v64 = $l28 - $l27) ? $v64 : __sub64($l28, $l27)));
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l7 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l10 = (int)(($l7 === 0));
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t25;
$t26 = (($l20 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t26) { break 5; }
$l22 = $l7;
$t27 = $l10;
if ($t27) { break 8; }
break 6;
} while (false);
F48::run(43030340, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(43030340, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(43030340, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(43030340, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l10;
if ($t28) { break 2; }
$l22 = __add64($l7, ((\is_int($v64 = $l22 - $l20) ? $v64 : __sub64($l22, $l20))));
$t29 = !(($l22 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
F45::run(43030340, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l14 + 16) & 0xFFFFFFFF;
$s0 = $l22;
return $s0;
} while (false);
F45::run(43030340, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(43030340, 161);
throw new \RuntimeException('wasm trap: unreachable');
}
}
