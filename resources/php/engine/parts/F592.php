<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F592 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l12 = 0;
$l13 = 0;
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l4 = $l4 + $l5;
$l13 = 0;
$l7 = $l7 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l1 !== $l13);
if ($t0) { break 1; }
$l13 = $l1;
break 3;
} while (false);
$l5 = 0.0;
do {
$t1 = ($l7 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadF64((($l0 + 4294967280) & 0xFFFFFFFF));
$l5 = $t2 - $l6;
$t3 = (((int)(($l5 >= (0.0)))) === 0);
if ($t3) { break 1; }
$t4 = ($l5 != (0.0));
if ($t4) { break 2; }
} while (false);
$l5 = 0.0;
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t6 = $l2 + $l5;
$l5 = $t5;
$l2 = $t6 + $l5;
$t7 = (((int)(((((($l12 === $l13)) ? $l3 : (0.0)) + $l2) <= $l4))) === 0);
if ($t7) { break 2; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t8 = __loadF64((($l0 + 4294967280) & 0xFFFFFFFF));
$l6 = $l5 + $t8;
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
do {
$t9 = ($l13 === 0);
if ($t9) { break 1; }
$t10 = $l10 & 1;
if ($t10) { break 3; }
$t11 = !(($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
$t12 = (($l13 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
break 3;
} while (false);
$t13 = $l10 & 1;
if ($t13) { break 2; }
} while (false);
$l1 = -1;
break 2;
} while (false);
$l12 = (((1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : 1;
$t14 = !(($l12 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$l1 = (\is_int($v64 = $l1 - $l12) ? $v64 : __sub64($l1, $l12));
$t15 = (($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
break 3;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$l1 = (\is_int($v64 = $l9 - $l1) ? $v64 : __sub64($l9, $l1));
do {
$t16 = (($l11 & 1) === 0);
if ($t16) { break 1; }
$t17 = !(($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t17) { break 2; }
$l13 = (\is_int($v64 = $l12 - $l1) ? $v64 : __sub64($l12, $l1));
$l13 = ((($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l8;
$s0 = ((($l1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? (((($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l13 : $l12) : $l8;
return $s0;
} while (false);
$t18 = !(($l1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$l13 = (\is_int($v64 = $l12 - $l1) ? $v64 : __sub64($l12, $l1));
$s0 = ((($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l12 : $l13;
return $s0;
} while (false);
return $l12;
}
}
