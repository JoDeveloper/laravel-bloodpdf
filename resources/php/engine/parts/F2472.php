<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2472 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = 0;
do {
$l6 = (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2));
$t0 = (($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = (($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = F256::run($l0, $l1, $l2);
$t3 = !__ltu64($l3, ($t2 & 65535));
if ($t3) { break 1; }
$l6 = __add64(($l3 << (2 & 63)), $l6);
$l3 = (\is_int($v64 = $l6 + 4) ? $v64 : __add64($l6, 4));
$t4 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$t5 = (($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$t6 = F256::run($l0, $l1, $l6);
$l7 = $t6;
$t7 = F256::run($l0, $l1, (\is_int($v64 = $l6 + 2) ? $v64 : __add64($l6, 2)));
$l8 = $t7;
$t8 = (($l8 & 65535) === 0);
if ($t8) { break 1; }
$t9 = F2473::run($l0, $l1, __add64($l2, ($l8 & 65535)), $l4);
$l1 = $t9;
$t10 = (($l1 & 255) !== 1);
if ($t10) { break 1; }
$l5 = ((($l1 & 281474976645120) | ($l7 & 65535)) << (16 & 63)) | 1;
} while (false);
return $l5;
}
}
