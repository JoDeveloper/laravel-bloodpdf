<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F858 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
$l1 = $l1 & 9223372036854775807;
if ((($l1 !== 0))) { goto B2; }
$l5 = 1;
goto B1;
B2:
$l5 = 0;
if (((($l3 & 1) === 0))) { goto B1; }
if (((($l4 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B1; }
$l4 = $l0 << (3 & 63);
$l1 = namespace\__sub64($l4, (namespace\__add64((namespace\__shru64($l4, ((((32767 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 3 : 2))), $l1)));
$s0 = ((int)((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) & ((int)(!namespace\__ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2))), $l0)));
return $s0;
B1:
return $l5;
}
}
