<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1323 {
public static function run($l0, $l1) {
$l2 = (($l1 >> 11) & 9007199254740991);
$t0 = namespace\__loadI64($l0 + 56);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B2; }
$l1 = $l1 & 2047;
$l0 = ((namespace\__loadI32($l0 + 48)) + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t3 = namespace\__loadI64($l0 + 8);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B1; }
$s0 = (namespace\__loadF32((((namespace\__loadI32($l0)) + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
return $s0;
B2:
namespace\f48(1509228210, 0);
namespace\__trap();
B1:
namespace\f48(1509228210, 0);
namespace\__trap();
}
}
