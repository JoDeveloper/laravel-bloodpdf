<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2717 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$l3 = (\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2));
$t1 = (($l3 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
$t2 = __loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = $t2;
$l3 = ((__add64($l3, 5063812098665367110)) | (__add64($l3, -3472328296227680304))) & -9187201950435737472;
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$s0 = __add64((__shru64((__ctz64($l3)), 3)), $l2);
return $s0;
} while (false);
do {
$l4 = (\is_int($v64 = $l2 + 8) ? $v64 : __add64($l2, 8));
$t4 = __loadI64((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = $t4;
$l3 = ((__add64($l3, 5063812098665367110)) | (__add64($l3, -3472328296227680304))) & -9187201950435737472;
$t5 = ($l3 === 0);
if ($t5) { break 1; }
$s0 = __add64((__shru64((__ctz64($l3)), 3)), $l4);
return $s0;
} while (false);
$t6 = F2691::run($l0, $l1, (\is_int($v64 = $l2 + 16) ? $v64 : __add64($l2, 16)));
$s0 = $t6;
return $s0;
} while (false);
$t7 = ((7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
} while (false);
$t8 = F2691::run($l0, $l1, $l2);
$s0 = $t8;
return $s0;
} while (false);
do {
$t9 = __loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = $t9;
$l3 = ((__add64($l3, 5063812098665367110)) | (__add64($l3, -3472328296227680304))) & -9187201950435737472;
$t10 = ($l3 === 0);
if ($t10) { break 1; }
$s0 = __add64((__shru64((__ctz64($l3)), 3)), $l2);
return $s0;
} while (false);
$t11 = F2691::run($l0, $l1, (\is_int($v64 = $l2 + 8) ? $v64 : __add64($l2, 8)));
return $t11;
}
}
