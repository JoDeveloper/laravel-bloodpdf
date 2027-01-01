<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2600 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = (($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
$t2 = (($l4 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l5 = 0;
do {
$t3 = (($l4 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l6 = ((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l3 : $l1;
$l1 = (\is_int($v64 = $l4 + -64) ? $v64 : __add64($l4, -64));
$l5 = 0;
$l7 = $l2;
$l8 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = (($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
$l3 = (\is_int($v64 = $l5 + 64) ? $v64 : __add64($l5, 64));
$t5 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 24, $t6);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t7);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t8);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t9);
$t10 = __loadI64((($l7 + 56) & 0xFFFFFFFF));
__storeI64((($l8 + 56) & 0xFFFFFFFF), $t10);
$t11 = __loadI64((($l7 + 48) & 0xFFFFFFFF));
__storeI64((($l8 + 48) & 0xFFFFFFFF), $t11);
$t12 = __loadI64((($l7 + 40) & 0xFFFFFFFF));
__storeI64((($l8 + 40) & 0xFFFFFFFF), $t12);
$t13 = __loadI64((($l7 + 32) & 0xFFFFFFFF));
__storeI64((($l8 + 32) & 0xFFFFFFFF), $t13);
$l7 = ($l7 + 64) & 0xFFFFFFFF;
$l8 = ($l8 + 64) & 0xFFFFFFFF;
$l5 = $l3;
continue 1;
}
} while (false);
do {
do {
$l3 = $l5 | 32;
$t14 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$l3 = $l5;
break 2;
} while (false);
$l8 = ($l5 & 0xFFFFFFFF);
$l7 = ($l0 + $l8) & 0xFFFFFFFF;
$l8 = ($l2 + $l8) & 0xFFFFFFFF;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 24, $t15);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t16);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t17);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t18);
} while (false);
$t19 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t19) { break 2; }
$l8 = ((($l4 & 0xFFFFFFFF)) + 4294967264) & 0xFFFFFFFF;
$l7 = ($l0 + $l8) & 0xFFFFFFFF;
$l8 = ($l2 + $l8) & 0xFFFFFFFF;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 24, $t20);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t21);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t22);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t23);
return;
} while (false);
do {
$t24 = (($l4 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t25);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t26);
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967280) & 0xFFFFFFFF;
$l8 = ($l0 + $l7) & 0xFFFFFFFF;
$l7 = ($l2 + $l7) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t27);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t28);
return;
} while (false);
do {
$t29 = (($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t30);
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t31 = __loadI64((($l2 + $l7) & 0xFFFFFFFF));
__storeI64((($l0 + $l7) & 0xFFFFFFFF), $t31);
return;
} while (false);
do {
$t32 = (($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t33);
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t34 = __loadI32((($l2 + $l7) & 0xFFFFFFFF));
__storeI32((($l0 + $l7) & 0xFFFFFFFF), $t34);
return;
} while (false);
do {
$t35 = (($l4 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
if (($addr = $l2) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0, $t36);
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t37 = __loadI328U((($l2 + $l7) & 0xFFFFFFFF));
__storeI328((($l0 + $l7) & 0xFFFFFFFF), $t37);
return;
} while (false);
$t38 = ($l4 !== 1);
if ($t38) { break 1; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0, $t39);
} while (false);
}
}
