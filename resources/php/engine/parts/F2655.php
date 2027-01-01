<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2655 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
do {
do {
do {
do {
do {
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2))), $l4);
if ($t1) { break 1; }
do {
$t2 = ((3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = ($l4 === 2);
if ($t3) { break 7; }
$l5 = 0;
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t4 !== $t5);
if ($t6) { break 6; }
$t7 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t8 = __loadI328U((($l3 + 1) & 0xFFFFFFFF));
$t9 = ($t7 !== $t8);
if ($t9) { break 6; }
$t10 = __loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t11 = __loadI328U((($l3 + 2) & 0xFFFFFFFF));
$s0 = (int)(($t10 === $t11));
return $s0;
} while (false);
$t12 = (($l4 ^ \PHP_INT_MIN) < (9 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
do {
$t13 = !(($l4 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$t14 = __loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t14 !== $t15);
if ($t16) { break 4; }
$t17 = __loadI64((((($l0 + ((((\is_int($v64 = $l4 + $l2) ? $v64 : __add64($l4, $l2))) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t18 = __loadI64((((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$s0 = (int)(($t17 === $t18));
return $s0;
} while (false);
$t19 = __loadI64((((($l0 + ((((\is_int($v64 = $l4 + $l2) ? $v64 : __add64($l4, $l2))) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t20 = __loadI64((((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l5 = (int)(($t19 === $t20));
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = (($l5 & 1) === 0);
if ($t21) { break 4; }
$t22 = (($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t22) { break 7; }
$l2 = (\is_int($v64 = $l2 + 8) ? $v64 : __add64($l2, 8));
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($t23 === $t24));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F49::run(1392129244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = __loadI32((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t25 === $t26);
if ($t27) { break 2; }
} while (false);
$s0 = 0;
return $s0;
} while (false);
$t28 = __loadI32((((($l0 + ((((\is_int($v64 = $l4 + $l2) ? $v64 : __add64($l4, $l2))) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t29 = __loadI32((((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l5 = (int)(($t28 === $t29));
} while (false);
$s0 = $l5;
return $s0;
} while (false);
return 1;
}
}
