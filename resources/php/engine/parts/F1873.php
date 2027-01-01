<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1873 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l12 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
$t1 = !(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
F1871::run(($l12 + 32) & 0xFFFFFFFF, (\is_int($v64 = $l13 - $l8) ? $v64 : __sub64($l13, $l8)), $l9, $l10, $l11);
F1872::run($l0, ($l12 + 32) & 0xFFFFFFFF);
F962::run($l1, 0);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
continue 1;
}
} while (false);
$l5 = 65536;
do {
do {
do {
$l11 = ((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l6;
$t4 = __ltu64((__divu64(65536, $l13)), $l11);
if ($t4) { break 1; }
$t5 = ($l11 === 0);
if ($t5) { break 2; }
$l5 = (\is_int($v64 = $l13 * $l11) ? $v64 : __mul64($l13, $l11));
} while (false);
$t6 = F267::run($l5, 1, 3895699521);
$l11 = $t6;
__storeI64($l12 + 24, $l5);
__storeI64($l12 + 16, $l5);
__storeI32($l12 + 12, 0);
__storeI6432($l12 + 8, $l11);
break 2;
} while (false);
__storeI64($l12 + 24, 0);
__storeI64($l12 + 16, 0);
__storeI64($l12 + 8, 0);
} while (false);
$l0 = ($l3 + 16) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l4 === 0);
if ($t7) { break 2; }
$t8 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$t9 = __loadI64((($l0 + 4294967288) & 0xFFFFFFFF));
$t10 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1874::run(($l12 + 8) & 0xFFFFFFFF, $l13, $t8, $t9, $t10, $t11);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l0 = ($l0 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI6432U($l2);
F85::run($t14);
} while (false);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t15);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t16);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t17);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 96) & 0xFFFFFFFF;
return $l13;
}
}
