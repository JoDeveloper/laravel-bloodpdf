<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F124 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = $l1;
$l6 = (\is_int($v64 = $l5 + -14) ? $v64 : namespace\__add64($l5, -14));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B2; }
$t1 = namespace\__loadI64($l0 + 32);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B1; }
$l0 = (F277::run(((namespace\__loadI32($l0 + 24)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF, $l2));
if ((($l3 <= (0.0)))) { goto B13; }
$l3 = (namespace\__fdiv((\floor((($l3 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B13:
$s0 = $l4 + (namespace\__fdiv(($l3 * ((float)($l0 & 65535))), (1000.0)));
return $s0;
B2:
namespace\f45(1831882056, 6);
namespace\__trap();
B1:
namespace\f48(1831882056, 2);
namespace\__trap();
}
}
