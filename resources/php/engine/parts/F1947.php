<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1947 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = 0;
if ((($l4 < 10))) { goto B7; }
$l6 = $l3;
$l7 = (\is_int($v64 = $l4 + $l6) ? $v64 : namespace\__add64($l4, $l6));
if (((($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = (namespace\f695($l1, $l2, (\is_int($v64 = $l6 + 6) ? $v64 : namespace\__add64($l6, 6))));
$l3 = (namespace\f695($l1, $l2, (\is_int($v64 = $l6 + 8) ? $v64 : namespace\__add64($l6, 8))));
$l8 = namespace\__add64(($l4 & 65535), $l6);
if ((namespace\__ltu64($l7, ((\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2)))))) { goto B7; }
$l6 = namespace\__add64(($l3 & 65535), $l6);
$l9 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
if (((($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B7; }
$l2 = (namespace\f695($l1, $l2, $l6)) & 65535;
if ((namespace\__ltu64($l7, (namespace\__add64(($l2 << (1 & 63)), $l9))))) { goto B7; }
namespace\__storeI64($l0 + 32, $l7);
namespace\__storeI64($l0 + 24, $l2);
namespace\__storeI64($l0 + 16, $l6);
namespace\__storeI64($l0 + 8, $l8);
$l5 = 1;
B7:
namespace\__storeI328($l0, $l5);
}
}
