<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F869 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
do {
do {
$l1 = $l1 & 9223372036854775807;
$t0 = ($l1 !== 0);
if ($t0) { break 1; }
$l5 = 1;
break 2;
} while (false);
$l5 = 0;
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
$t2 = (($l4 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l4 = $l0 << (3 & 63);
$l1 = __sub64($l4, (__add64((__shru64($l4, ((((32767 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 3 : 2))), $l1)));
$s0 = ((int)((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) & ((int)(!__ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2))), $l0)));
return $s0;
} while (false);
return $l5;
}
}
