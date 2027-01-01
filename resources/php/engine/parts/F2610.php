<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2610 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if (((($l1 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B5; }
if ((namespace\__ltu64(((\is_int($v64 = $l1 + -4) ? $v64 : namespace\__add64($l1, -4))), $l2))) { goto B5; }
$l3 = 4294967295;
$l0 = (namespace\__loadI32((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l4 = (namespace\__loadI328U((((($l0 >> (8 & 31)) & 255) + 1250052) & 0xFFFFFFFF)));
$l5 = (namespace\__loadI328U(((($l0 & 255) + 1250052) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI328U((((($l0 >> (16 & 31)) & 255) + 1250052) & 0xFFFFFFFF)));
$l0 = (namespace\__loadI328U(((($l0 >> (24 & 31)) + 1250052) & 0xFFFFFFFF)));
if (((((($l4 | $l5) | $l6) | $l0) >= 16))) { goto B11; }
$l3 = (((($l4 << (8 & 31)) & 0xFFFFFFFF) | (($l5 << (12 & 31)) & 0xFFFFFFFF)) | (($l6 << (4 & 31)) & 0xFFFFFFFF)) | $l0;
B11:
$s0 = $l3;
return $s0;
B5:
namespace\f48(1620115838, 1);
namespace\__trap();
}
}
