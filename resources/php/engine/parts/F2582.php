<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2582 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l5 = 0;
$l3 = 0;
$l4 = (F2782::run($l1, 0, ((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN))) ? $l2 : 8));
if ((!(($l2 ^ \PHP_INT_MIN) < (9 ^ \PHP_INT_MIN)))) { goto B7; }
$l5 = 0;
goto B6;
B7:
$l5 = (F2782::run($l1, 8, namespace\__add64((((($l2 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN))) ? $l2 : 16), -8)));
if (((($l2 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = (F2782::run($l1, 16, (\is_int($v64 = $l2 + -16) ? $v64 : namespace\__add64($l2, -16))));
B6:
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0, $l4);
namespace\__storeI64($l0 + 16, (($l2 << (56 & 63)) | $l3) | (PHP_INT_MIN));
}
}
