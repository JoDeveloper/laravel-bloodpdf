<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1553 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
$l6 = 0;
if ((($l3 === 0))) { goto B2; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B2; }
$l3 = namespace\__add64($l2, ((((($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l5 : ((\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1)))) << (2 & 63)));
if ((namespace\__ltu64($l1, ((\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2)))))) { goto B2; }
$l6 = (namespace\f720($l0, $l1, $l3));
B2:
return $l6;
}
}
