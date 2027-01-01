<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F270 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
$l8 = (\is_int($v64 = $l3 + 4) ? $v64 : __add64($l3, 4));
$t0 = (($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l9 = 0;
$l10 = 65535;
do {
$t1 = (($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = (($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = F256::run($l1, $l2, $l3);
$l11 = $t3;
$l10 = 65535;
$l12 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
$t4 = F256::run($l1, $l2, $l12);
$l13 = $t4;
$t5 = (($l13 & 65535) === 0);
if ($t5) { break 1; }
$l14 = $l13 & 65535;
$l10 = 65535;
do {
do {
$t6 = (($l11 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } else { break 3; }
} while (false);
$l15 = $l14 << (1 & 63);
$l3 = (\is_int($v64 = $l15 + $l8) ? $v64 : __add64($l15, $l8));
$t7 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
$t8 = (($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
$t9 = F256::run($l1, $l2, $l8);
$l10 = $t9;
$t10 = F256::run($l1, $l2, (\is_int($v64 = $l12 + $l15) ? $v64 : __add64($l12, $l15)));
$l9 = $t10;
$t11 = ($l5 === 0);
if ($t11) { break 2; }
$t12 = ($l7 === 0);
if ($t12) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l14 === 0);
if ($t13) { break 3; }
do {
$t14 = F256::run($l1, $l2, $l8);
$l11 = $t14;
$t15 = !__ltu64(($l11 & 65535), $l7);
if ($t15) { break 1; }
$l11 = ($l6 + ((($l11 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t16 | $l5);
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l8 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
continue 1;
}
} while (false);
$l15 = (\is_int($v64 = $l14 * 6) ? $v64 : __mul64($l14, 6));
$l12 = (\is_int($v64 = $l15 + $l8) ? $v64 : __add64($l15, $l8));
$t17 = (($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
$t18 = (($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$t19 = F256::run($l1, $l2, $l8);
$l10 = $t19;
$t20 = F256::run($l1, $l2, (\is_int($v64 = $l3 + $l15) ? $v64 : __add64($l3, $l15)));
$l9 = $t20;
$t21 = ($l5 === 0);
if ($t21) { break 1; }
$t22 = ($l7 === 0);
if ($t22) { break 1; }
$l15 = (\is_int($v64 = $l3 + 6) ? $v64 : __add64($l3, 6));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l4 === $l14);
if ($t23) { break 2; }
$l3 = (\is_int($v64 = $l4 * 6) ? $v64 : __mul64($l4, 6));
$t24 = F256::run($l1, $l2, (\is_int($v64 = $l3 + $l8) ? $v64 : __add64($l3, $l8)));
$l11 = $t24;
$t25 = F256::run($l1, $l2, (\is_int($v64 = $l3 + $l15) ? $v64 : __add64($l3, $l15)));
$l3 = $t25 & 65535;
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1))) : $l7;
$l12 = __sub64($l3, ($l11 & 65535));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? 0 : $l12;
$l11 = ($l6 + ((($l11 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l3 === 0);
if ($t26) { break 2; }
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t27 | $l5);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
__storeI3216($l0 + 2, $l9);
__storeI3216($l0, $l10);
return;
} while (false);
F45::run(1261920036, 4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
