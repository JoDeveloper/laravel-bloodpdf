<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F89 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0;
$l2 = 0.0;
$t0 = namespace\__loadI64($l0 + 216);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = (($l1 >> 9) & 36028797018963967);
$t2 = namespace\__loadI64($l0 + 8);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B5; }
$l1 = $l1 & 511;
$l0 = ((namespace\__loadI32($l0)) + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t5 = namespace\__loadI64($l0 + 8);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B4; }
$l2 = (namespace\__loadF64((((namespace\__loadI32($l0)) + (((($l1 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B6:
$s0 = $l2;
return $s0;
B5:
namespace\f48(92413995, 6);
namespace\__trap();
B4:
namespace\f48(92413995, 6);
namespace\__trap();
}
}
