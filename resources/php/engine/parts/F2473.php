<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2473 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = 0;
do {
$l5 = (\is_int($v64 = $l2 + 6) ? $v64 : __add64($l2, 6));
$t0 = (($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = (($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = F256::run($l0, $l1, $l2);
$t3 = (((($t2 + 4294967292) & 0xFFFFFFFF) & 65535) < 65533);
if ($t3) { break 1; }
$t4 = F261::run($l0, $l1, (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2)));
$l6 = $t4;
$t5 = F261::run($l0, $l1, (\is_int($v64 = $l2 + 4) ? $v64 : __add64($l2, 4)));
$l4 = ((($t5 & 65535) << (32 & 63)) | (($l6 & 65535) << (16 & 63))) | 1;
} while (false);
return $l4;
}
}
