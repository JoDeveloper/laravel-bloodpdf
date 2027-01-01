<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2608 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0;
if ((($l6 === 0))) { goto B5; }
$l7 = (\is_int($v64 = $l2 + $l6) ? $v64 : namespace\__add64($l2, $l6));
if (((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B4; }
if (((($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B3; }
$l1 = (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6));
if (((($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2; }
if (((($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B1; }
F2609::run(($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l7 - $l2) ? $v64 : namespace\__sub64($l7, $l2)), ($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l1 - $l5) ? $v64 : namespace\__sub64($l1, $l5)), $l6);
B5:
return;
B4:
namespace\f45(1912515232, 8);
namespace\__trap();
B3:
namespace\f48(1912515232, 5);
namespace\__trap();
B2:
namespace\f45(1912515232, 14);
namespace\__trap();
B1:
namespace\f48(1912515232, 11);
namespace\__trap();
}
}
