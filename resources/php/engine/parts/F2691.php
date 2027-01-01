<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2691 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = (\is_int($v64 = $l1 + -8) ? $v64 : __add64($l1, -8));
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (int)((($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t0 = $l4;
if ($t0) { break 1; }
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
} while (false);
$l5 = ((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 3; }
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = (((($t3 + 4294967248) & 0xFFFFFFFF) & 255) <= 9);
if ($t4) { break 1; }
$s0 = $l2;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
continue 1;
}
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$l5 = ((__add64($l5, 5063812098665367110)) | (__add64($l5, -3472328296227680304))) & -9187201950435737472;
$t6 = ($l5 === 0);
if ($t6) { break 2; }
$l5 = __add64((__shru64((__ctz64($l5)), 3)), $l2);
} while (false);
$s0 = $l5;
return $s0;
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 8) ? $v64 : __add64($l2, 8));
continue 1;
}
return $s0;
}
}
