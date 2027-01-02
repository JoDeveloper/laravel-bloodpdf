<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2877 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ((!(($l1 ^ \PHP_INT_MIN) < (320 ^ \PHP_INT_MIN)))) { goto B7; }
$l2 = (($l1 >> 5) & 576460752303423487);
$l3 = (\is_int($v64 = 8 - $l2) ? $v64 : namespace\__sub64(8, $l2));
if ((!(($l3 ^ \PHP_INT_MIN) < (10 ^ \PHP_INT_MIN)))) { goto B6; }
$l4 = ($l2 & 0xFFFFFFFF);
$l5 = (namespace\__loadI6432U((($l0 + ((((9 - $l4) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l6 = 0;
$l3 = (namespace\__loadI6432U((($l0 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l2 = $l1 & 31;
if ((($l2 !== 0))) { goto B20; }
$s0 = ($l3 << (32 & 63)) | $l5;
return $s0;
B20:
if ((((255 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B27; }
$l6 = (namespace\__loadI6432U((($l0 + ((((7 - $l4) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B27:
$s0 = (($l3 << (((\is_int($v64 = 32 - $l2) ? $v64 : namespace\__sub64(32, $l2))) & 63)) | (namespace\__shru64($l5, $l2))) | ($l6 << (((\is_int($v64 = 64 - $l2) ? $v64 : namespace\__sub64(64, $l2))) & 63));
return $s0;
B7:
namespace\f48(2013635073, 10);
namespace\__trap();
B6:
namespace\f48(2013635073, 17);
namespace\__trap();
}
}
