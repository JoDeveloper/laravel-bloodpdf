<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2480 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
$l7 = 0;
$l8 = 0;
$l5 = 0;
$l6 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B4; }
if (((($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B4; }
$t2 = namespace\f695($l0, $l1, $l2);
if ((!namespace\__ltu64($l3, ($t2 & 65535)))) { goto B4; }
$l6 = namespace\__add64(($l3 << (2 & 63)), $l6);
$l3 = (\is_int($v64 = $l6 + 4) ? $v64 : namespace\__add64($l6, 4));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B4; }
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B4; }
$l7 = (namespace\f695($l0, $l1, $l6));
$l8 = (namespace\f695($l0, $l1, (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2))));
if (((($l8 & 65535) === 0))) { goto B4; }
$l1 = (F2481::run($l0, $l1, namespace\__add64($l2, ($l8 & 65535)), $l4));
if (((($l1 & 255) !== 1))) { goto B4; }
$l5 = ((($l1 & 281474976645120) | ($l7 & 65535)) << (16 & 63)) | 1;
B4:
return $l5;
}
}
