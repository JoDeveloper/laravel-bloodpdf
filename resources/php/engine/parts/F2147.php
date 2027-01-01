<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2147 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$l3 = (\is_int($v64 = $l0 + -1023) ? $v64 : __add64($l0, -1023));
$t0 = ((52 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = (((int)(((($l1 << (12 & 63)) << ($l3 & 63)) === 0))) === 0);
if ($t1) { break 1; }
$l2 = __shru64(($l1 | 4503599627370496), ((\is_int($v64 = 1075 - $l0) ? $v64 : __sub64(1075, $l0))));
} while (false);
return $l2;
}
}
