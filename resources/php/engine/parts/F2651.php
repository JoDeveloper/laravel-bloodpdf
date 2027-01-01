<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2651 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
if (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B1; }
$l5 = (\is_int($v64 = $l1 - $l4) ? $v64 : namespace\__sub64($l1, $l4));
if (((($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B4; }
$l3 = (F2590::run(($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5, $l2, $l3));
$l1 = ((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l3 + $l4) ? $v64 : namespace\__add64($l3, $l4))) : $l1;
B4:
$s0 = $l1;
return $s0;
B1:
F49::run(1848859256);
namespace\__trap();
}
}
