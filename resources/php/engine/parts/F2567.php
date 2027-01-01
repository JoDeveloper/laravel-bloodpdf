<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2567 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
$t0 = (($l2 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l3 = ($l2 & 0xFFFFFFFF);
$t1 = ($l3 === 0);
if ($t1) { break 2; }
__copy($__bloodpdfEngineM, ($l0 & 0xFFFFFFFF), ($l1 & 0xFFFFFFFF), $l3);
return;
} while (false);
do {
$t2 = (($l2 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l3 = ($l0 & 0xFFFFFFFF);
$l4 = ($l1 & 0xFFFFFFFF);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t3);
$t4 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
__storeI64((($l3 + 8) & 0xFFFFFFFF), $t4);
$l5 = ($l2 & 0xFFFFFFFF);
do {
$t5 = !((24 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l6 = ($l5 + 4294967280) & 0xFFFFFFFF;
$t6 = __loadI64((($l4 + $l6) & 0xFFFFFFFF));
__storeI64((($l3 + $l6) & 0xFFFFFFFF), $t6);
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t7 = __loadI64((($l4 + $l5) & 0xFFFFFFFF));
__storeI64((($l3 + $l5) & 0xFFFFFFFF), $t7);
return;
} while (false);
do {
$t8 = ((7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$t9 = ((3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
$l3 = ($l0 & 0xFFFFFFFF);
$l4 = ($l1 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l2 === 0);
if ($t10) { break 3; }
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l3, $t11);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = ($l0 & 0xFFFFFFFF);
$l4 = ($l1 & 0xFFFFFFFF);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t12);
$l5 = ((($l2 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t13 = __loadI64((($l4 + $l5) & 0xFFFFFFFF));
__storeI64((($l3 + $l5) & 0xFFFFFFFF), $t13);
} while (false);
return;
} while (false);
$t14 = F2564::run($l1, 0);
F2781::run($l0, 0, $t14);
$l2 = (\is_int($v64 = $l2 + -4) ? $v64 : __add64($l2, -4));
$t15 = F2564::run($l1, $l2);
F2781::run($l0, $l2, $t15);
}
}
