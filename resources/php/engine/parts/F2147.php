<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2147 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
$l3 = (\is_int($v64 = $l0 + -1023) ? $v64 : namespace\__add64($l0, -1023));
if ((((52 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2; }
if (((((int)(((($l1 << (12 & 63)) << ($l3 & 63)) === 0))) === 0))) { goto B2; }
$l2 = namespace\__shru64(($l1 | 4503599627370496), ((\is_int($v64 = 1075 - $l0) ? $v64 : namespace\__sub64(1075, $l0))));
B2:
return $l2;
}
}
