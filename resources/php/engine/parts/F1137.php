<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1137 {
public static function run($l0, $l1, $l2) {
$l3 = 1;
$t0 = namespace\__loadI64($l0 + 2560);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B3; }
$l0 = ((namespace\__loadI32($l0 + 2552)) + (namespace\__mul32((($l1 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI64((($l0 + 88) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
$l1 = (F1145::run((namespace\__loadI32((($l0 + 80) & 0xFFFFFFFF))), $l1, $l2));
$l3 = (\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2));
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2; }
B3:
$s0 = $l3;
return $s0;
B2:
namespace\f45(1559070336, 19);
namespace\__trap();
}
}
