<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2584 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$t1 = ($l3 !== 1);
if ($t1) { break 1; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2;
do {
$t3 = ((15 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$t4 = F2591::run($l0, $l1, 0, $l1, $l2);
$s0 = $t4;
return $s0;
} while (false);
$t5 = F2646::run($l0, $l1, $l2);
$s0 = $t5;
return $s0;
} while (false);
$l4 = (\is_int($v64 = $l1 - $l3) ? $v64 : __sub64($l1, $l3));
do {
$l5 = (\is_int($v64 = $l3 + -4) ? $v64 : __add64($l3, -4));
$t6 = ((4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
do {
$t7 = ((30 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = __loadI32((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = F2647::run($l0, $l1, 0, $l5, $t8, $t9);
$s0 = $t10;
return $s0;
} while (false);
$t11 = F2648::run($l0, $l1, $l2, $l3);
$s0 = $t11;
return $s0;
} while (false);
do {
$t12 = (($l4 ^ \PHP_INT_MIN) < (31 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
$t13 = F2649::run($l0, $l1, $l2, $l3);
$s0 = $t13;
return $s0;
} while (false);
do {
$t14 = ((3 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$t15 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$l6 = $t15;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t16;
do {
$t17 = ($l3 !== 2);
if ($t17) { break 1; }
$l3 = 0;
$l2 = $l7 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t18) { break 4; }
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 !== $l2);
if ($t20) { break 1; }
$t21 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t22 = ($t21 !== ($l6 & 255));
if ($t22) { break 1; }
$s0 = $l3;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
$l3 = 0;
$l7 = $l7 & 255;
$t23 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$l2 = $t23 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t24) { break 3; }
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = ($t25 !== $l7);
if ($t26) { break 1; }
$t27 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t28 = ($t27 !== ($l6 & 255));
if ($t28) { break 1; }
$t29 = __loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t30 = ($t29 !== $l2);
if ($t30) { break 1; }
$s0 = $l3;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
do {
$t31 = ($l1 !== $l3);
if ($t31) { break 1; }
$t32 = F2650::run($l0, $l1, $l2, $l1);
$s0 = ($t32 & 1) ? 0 : $l1;
return $s0;
} while (false);
$t33 = F2651::run($l0, $l1, $l2, $l3);
$l1 = $t33;
} while (false);
return $l1;
}
}
