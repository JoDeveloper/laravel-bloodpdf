<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2574 {
public static function run($l0, $l1, $l2, $l3, $l4) {
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B0; }
$s0 = (F2788::run($l2, (\is_int($v64 = $l3 - $l1) ? $v64 : namespace\__sub64($l3, $l1)), $l4));
return $s0;
B0:
if ((namespace\__ltu64($l1, ((\is_int($v64 = $l4 + $l3) ? $v64 : namespace\__add64($l4, $l3)))))) { goto B7; }
$s0 = (F2788::run($l0, $l3, $l4));
return $s0;
B7:
$l1 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
$t4 = F2788::run($l0, $l3, $l1);
$t5 = F2788::run($l2, 0, (\is_int($v64 = $l4 - $l1) ? $v64 : namespace\__sub64($l4, $l1)));
return $t4 | ($t5 << (($l1 << (3 & 63)) & 63));
}
}
