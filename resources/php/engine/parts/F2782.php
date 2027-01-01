<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2782 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = (($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __loadI64((((($l0 & 0xFFFFFFFF)) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$s0 = $t1;
return $s0;
} while (false);
do {
$t2 = (((int)(($l2 === 0))) === 0);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t3 = (($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$t4 = F2564::run($l0, $l1);
$t5 = F2564::run($l0, __add64(((\is_int($v64 = $l1 + $l2) ? $v64 : __add64($l1, $l2))), -4));
$s0 = $t4 | ($t5 << ((__add64(($l2 << (3 & 63)), -32)) & 63));
return $s0;
} while (false);
$l3 = ((($l0 & 0xFFFFFFFF)) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI648U($l3);
$l1 = $t6;
do {
$l2 = (\is_int($v64 = $l2 + -2) ? $v64 : __add64($l2, -2));
$t7 = ((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
do {
do {
$t8 = ($l2 & 0xFFFFFFFF);
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 1; } else { break 2; }
} while (false);
$t9 = __loadI648U((($l3 + 1) & 0xFFFFFFFF));
$t10 = __loadI648U((($l3 + 2) & 0xFFFFFFFF));
$s0 = (($t9 << (8 & 63)) | ($t10 << (16 & 63))) | $l1;
return $s0;
} while (false);
$t11 = __loadI648U((($l3 + 1) & 0xFFFFFFFF));
$l1 = ($t11 << (8 & 63)) | $l1;
} while (false);
return $l1;
}
}
