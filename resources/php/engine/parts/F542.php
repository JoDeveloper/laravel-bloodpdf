<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F542 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = ($l2 !== 0);
if ($t0) { break 1; }
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI6432U($l1);
F85::run($t3);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l3 = ($l1 + 24) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = __loadI6432U($l3);
F85::run($t6);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l1 + 48) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI6432U($l3);
F85::run($t9);
} while (false);
$l4 = 0;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l2 = 0;
break 2;
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
do {
$t11 = F2695::run($l2);
$l4 = $t11;
$t12 = (($l4 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
$t13 = __ltu64(($l5 << (3 & 63)), $l4);
if ($t13) { break 1; }
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 > -1);
if ($t15) { break 1; }
$l5 = __sub64($l4, (__shru64($l4, ((((262143 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? 3 : 2))));
$t16 = ((3758096383 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
$t17 = !__ltu64(((\is_int($v64 = $l5 - $l2) ? $v64 : __sub64($l5, $l2))), ((($l4 >> 3) & 2305843009213693951)));
if ($t17) { break 1; }
$t18 = F2695::run($l5);
$l4 = $t18;
} while (false);
$l2 = __add64((__sub64($l4, (__add64($l2, (__shru64($l4, ((((262143 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? 3 : 2))))))), 1);
} while (false);
__storeI64($l0, $l4);
__storeI64($l0 + 8, $l2);
}
}
