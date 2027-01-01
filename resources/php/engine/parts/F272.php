<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F272 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
$l6 = 0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l3 = __add64($l2, ((((($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l5 : ((\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1)))) << (2 & 63)));
$t2 = __ltu64($l1, ((\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2))));
if ($t2) { break 1; }
$t3 = F256::run($l0, $l1, $l3);
$l6 = $t3;
} while (false);
return $l6;
}
}
