<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2153 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
do {
$l8 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t0 = ((15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$t1 = (($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
do {
$t2 = !(($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l2 = 3472328296227680304;
$l1 = (3472328296227680304 << (($l4 << (3 & 63)) & 63)) | $l1;
break 2;
} while (false);
$t3 = ((15 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l2 = (3472328296227680304 << ((__add64(($l4 << (3 & 63)), -64)) & 63)) | $l2;
} while (false);
do {
$t4 = ((7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l4 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
$l1 = $l1 ^ (30 << (($l5 << (3 & 63)) & 63));
$l9 = 3472328296227680304;
break 5;
} while (false);
do {
$t5 = ((15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l4 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
$l2 = $l2 ^ (30 << ((__add64(($l5 << (3 & 63)), -64)) & 63));
$l9 = 3472328296227680304;
break 5;
} while (false);
$l4 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
$l9 = 12334;
break 4;
} while (false);
$t6 = (($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
do {
$t7 = ((15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l9 = ($l3 << (8 & 63)) | ((($l2 >> 56) & 255));
$l5 = __add64(($l5 << (3 & 63)), -64);
$l3 = -1 << ($l5 & 63);
$l2 = (($l2 & ($l3 ^ -1)) | (46 << ($l5 & 63))) | (($l3 & $l2) << (8 & 63));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
break 4;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l9 = ($l3 << (8 & 63)) | 46;
break 3;
} while (false);
$l9 = 0;
do {
$t8 = __ltu64($l6, ((\is_int($v64 = 0 - $l5) ? $v64 : __sub64(0, $l5))));
if ($t8) { break 1; }
$l6 = (\is_int($v64 = 2 - $l5) ? $v64 : __sub64(2, $l5));
$l5 = $l6 << (3 & 63);
$l8 = (\is_int($v64 = 0 - $l5) ? $v64 : __sub64(0, $l5));
$l9 = (__shru64($l2, $l8)) | ($l3 << ($l5 & 63));
$l2 = (__shru64($l1, $l8)) | ($l2 << ($l5 & 63));
$l1 = (((-1 << ($l5 & 63)) ^ -1) & 13563782407138864) | ($l1 << ($l5 & 63));
$l4 = (\is_int($v64 = $l6 + $l4) ? $v64 : __add64($l6, $l4));
break 3;
} while (false);
do {
do {
$t9 = !(($l4 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$l2 = 0;
$l4 = 1;
break 2;
} while (false);
$l9 = ($l3 << (8 & 63)) | ((($l2 >> 56) & 255));
$l2 = ($l2 << (8 & 63)) | ((($l1 >> 56) & 255));
$l1 = (($l1 & 255) | (($l1 << (8 & 63)) & -65536)) | 11776;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
} while (false);
$l10 = (int)(($l8 < 0));
$t10 = __loadI6432U(((((((((($l10) ? ((\is_int($v64 = 1 - $l5) ? $v64 : __sub64(1, $l5))) : $l8) & 0xFFFFFFFF)) & 511) << (2 & 31)) & 0xFFFFFFFF) + 1259960) & 0xFFFFFFFF));
$l3 = $t10;
$l7 = $l7 & 1;
$l6 = ($l10) ? 2 : (($l7) ? 2 : 1);
$l5 = (($l3 & 16777215) << (($l6 << (3 & 63)) & 63)) | (($l10) ? 11621 : (($l7) ? 11109 : 101));
do {
do {
$t11 = (($l4 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$l9 = ($l5 << (($l4 << (3 & 63)) & 63)) | $l9;
break 2;
} while (false);
$l8 = $l4 << (3 & 63);
do {
$t12 = (($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
$l8 = $l8 & 56;
$l9 = (__shru64(((($l5 >> 1) & 9223372036854775807)), ($l8 ^ 63))) | $l9;
$l2 = ($l5 << ($l8 & 63)) | $l2;
break 2;
} while (false);
$l1 = ($l5 << ($l8 & 63)) | $l1;
$l2 = (__shru64($l5, (((\is_int($v64 = 0 - $l8) ? $v64 : __sub64(0, $l8))) & 56))) | $l2;
} while (false);
$l4 = __add64(((\is_int($v64 = $l4 + $l6) ? $v64 : __add64($l4, $l6))), ((($l3 >> 24) & 1099511627775)));
break 2;
} while (false);
$l9 = ($l3 << (8 & 63)) | ((($l2 >> 56) & 255));
$l2 = ($l2 << (8 & 63)) | ((($l1 >> 56) & 255));
$l5 = $l5 << (3 & 63);
$l3 = -1 << ($l5 & 63);
$l1 = (($l1 & ($l3 ^ -1)) | (46 << ($l5 & 63))) | (($l3 & $l1) << (8 & 63));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
} while (false);
__storeI64($l0 + 24, $l4);
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l1);
}
}
