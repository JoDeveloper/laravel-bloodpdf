<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F968 {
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
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
$l7 = (\is_int($v64 = $l2 + 4) ? $v64 : __add64($l2, 4));
$t0 = (($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = (($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
do {
do {
$t2 = F256::run($l0, $l1, $l2);
$t3 = (($t2 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 4; }
} while (false);
$l8 = (\is_int($v64 = $l2 + 6) ? $v64 : __add64($l2, 6));
$t4 = (($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t4) { break 3; }
$t5 = (($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t5) { break 3; }
$t6 = F256::run($l0, $l1, (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2)));
$l9 = $t6;
$t7 = F256::run($l0, $l1, $l7);
$l10 = $t7;
$t8 = (($l4 & 65535) < ($l9 & 65535));
if ($t8) { break 3; }
$l9 = ($l4 - $l9) & 0xFFFFFFFF;
$t9 = (($l9 & 65535) >= ($l10 & 65535));
if ($t9) { break 3; }
$l7 = __add64((($l9 & 65535) << (1 & 63)), $l8);
$l2 = (\is_int($v64 = $l7 + 2) ? $v64 : __add64($l7, 2));
$t10 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t10) { break 3; }
$t11 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t11) { break 2; }
break 3;
} while (false);
$t12 = F256::run($l0, $l1, (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2)));
$l8 = $t12 & 65535;
$l2 = __add64(((\is_int($v64 = $l8 * 6) ? $v64 : __mul64($l8, 6))), $l7);
$t13 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t13) { break 2; }
$t14 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = !(($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t15) { break 3; }
$l11 = __add64((__shru64(((\is_int($v64 = $l8 - $l3) ? $v64 : __sub64($l8, $l3))), 1)), $l3);
F20::run($l5, $l11, 0, 6, 0);
do {
do {
do {
do {
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = (((int)(($t16 === 0))) === 0);
if ($t17) { break 1; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (\is_int($v64 = $l7 + $t18) ? $v64 : __add64($l7, $t18));
$t19 = (($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t19) { break 2; }
$t20 = F256::run($l0, $l1, $l2);
$l9 = $t20;
$l12 = (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2));
$t21 = (($l12 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t21) { break 3; }
$t22 = F256::run($l0, $l1, $l12);
$l10 = $t22;
do {
$l13 = $l4 & 65535;
$t23 = ($l13 >= ($l9 & 65535));
if ($t23) { break 1; }
$l8 = $l11;
continue 6;
} while (false);
$t24 = ($l13 > ($l10 & 65535));
if ($t24) { break 4; }
$l7 = (\is_int($v64 = $l2 + 4) ? $v64 : __add64($l2, 4));
$t25 = !(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t25) { break 6; }
F45::run(234056085, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(234056085, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(234056085, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(234056085, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
$t26 = F256::run($l0, $l1, $l7);
$l6 = $t26;
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
}
}
