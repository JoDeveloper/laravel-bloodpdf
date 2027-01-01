<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F271 {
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
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
do {
$l6 = (\is_int($v64 = $l3 + 4) ? $v64 : __add64($l3, 4));
$t0 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
do {
do {
do {
do {
$t1 = (($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = (($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = F256::run($l1, $l2, $l3);
$l7 = $t3;
$t4 = F256::run($l1, $l2, (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2)));
$l8 = $t4 & 65535;
$t5 = (($l7 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 3; } else { break 4; }
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
$l3 = __add64(($l8 << (1 & 63)), $l6);
$t6 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
$t7 = (($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l8 === 0);
if ($t8) { break 3; }
$t9 = F256::run($l1, $l2, $l6);
$l7 = $t9;
$t10 = F74::run(($l5 + 8) & 0xFFFFFFFF, 2, 2025561743);
__storeI3216($t10, $l7);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : __add64($l6, 2));
continue 1;
}
} while (false);
$l9 = __add64(((\is_int($v64 = $l8 * 6) ? $v64 : __mul64($l8, 6))), $l6);
$t11 = (($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$t12 = (($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
$l9 = (\is_int($v64 = $l3 + 6) ? $v64 : __add64($l3, 6));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l3 === $l8);
if ($t13) { break 2; }
$l4 = (\is_int($v64 = $l3 * 6) ? $v64 : __mul64($l3, 6));
$t14 = F256::run($l1, $l2, (\is_int($v64 = $l4 + $l6) ? $v64 : __add64($l4, $l6)));
$l7 = $t14;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t15 = F256::run($l1, $l2, (\is_int($v64 = $l4 + $l9) ? $v64 : __add64($l4, $l9)));
$l10 = $t15 & 65535;
$l7 = $l7 & 65535;
$t16 = ($l10 < $l7);
if ($t16) { continue 1; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = __ltu64(65536, (__add64($t17, ((((($l10 - $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF)))));
if ($t18) { continue 1; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l10 === $l7);
if ($t19) { continue 2; }
$t20 = F74::run(($l5 + 8) & 0xFFFFFFFF, 2, 2025561743);
__storeI3216($t20, $l7);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t21);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t22);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t23);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1012780871, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
