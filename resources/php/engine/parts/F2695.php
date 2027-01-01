<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2695 {
public static function run($l0, $l1, $l2, $l3) {
if ((($l2 === $l1))) { goto B2; }
$l3 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
if (((($l3 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN)))) { goto B2; }
$l1 = (\is_int($v64 = $l2 - $l1) ? $v64 : namespace\__sub64($l2, $l1));
$l2 = (namespace\__loadI64($l0 + 8));
if ((!(($l3 ^ \PHP_INT_MIN) < (4503599627370496 ^ \PHP_INT_MIN)))) { goto B12; }
$l2 = namespace\__divu64(((\is_int($v64 = $l2 * $l3) ? $v64 : namespace\__mul64($l2, $l3))), $l1);
goto B11;
B12:
if (((((int)(($l2 === 0))) === 0))) { goto B18; }
F46::run(1455049326, 32);
namespace\__trap();
B18:
$l2 = namespace\__add64((namespace\__divu64($l1, $l2)), 1);
if ((($l2 === 0))) { goto B1; }
$l2 = namespace\__divu64($l3, $l2);
B11:
$l3 = namespace\__shru64((((($l3 ^ \PHP_INT_MIN) < (1048607 ^ \PHP_INT_MIN))) ? $l3 : 1048607), 5);
$l2 = namespace\__add64((namespace\__add64($l2, ((($l2 >> 4) & 1152921504606846975)))), 8);
$l2 = ((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l3 : $l2;
if (((($l2 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN)))) { goto B2; }
F2188::run($l0, $l2);
B2:
return;
B1:
F46::run(1455049326, 29);
namespace\__trap();
}
}
