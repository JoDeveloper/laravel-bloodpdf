<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1911 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
$t0 = namespace\__loadI64($l0 + 504);
if ((!namespace\__ltu64(($l5 & 65535), $t0))) { goto B2; }
$s0 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 496)) + ($l5 & 65535)) & 0xFFFFFFFF)));
return $s0;
B2:
$l0 = 0;
if ((($l3 === 0))) { goto B12; }
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B12; }
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l3 + 6) ? $v64 : namespace\__add64($l3, 6)))))) { goto B12; }
$l6 = (namespace\f695($l1, $l2, (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4))));
if (((($l6 & 65535) === 0))) { goto B12; }
$l0 = (F1908::run($l1, $l2, namespace\__add64($l3, ($l6 & 65535)), $l4, $l5));
B12:
return $l0;
}
}
