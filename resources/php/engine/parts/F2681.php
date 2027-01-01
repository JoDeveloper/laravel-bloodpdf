<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2681 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
$l5 = 0;
if (((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B4; }
$l4 = (namespace\__loadI64($l0 + 16));
$t2 = namespace\__loadI64($l0 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2;
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B4; }
$t4 = namespace\__loadI32($l0);
$l4 = (F2599::run(($l5) ? $l0 : $t4, $l4, $l1, $l2, $l3));
if (((($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B3; }
$s0 = $l4;
return $s0;
B4:
F49::run(848203105);
namespace\__trap();
B3:
F50::run(848203105, 8);
namespace\__trap();
}
}
