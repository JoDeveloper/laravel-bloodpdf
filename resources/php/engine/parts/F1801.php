<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1801 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
$l4 = 0;
$t0 = namespace\__loadI64($l1 + 1424);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B3; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B3:
$t4 = namespace\__loadI64($l1 + 264);
if (((($l4 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B11; }
namespace\f48(119401826, 7);
namespace\__trap();
B11:
$t6 = namespace\__loadI32($l1 + 256);
$t7 = namespace\__loadI32(((($l3 & 255) << (2 & 31)) & 0xFFFFFFFF) + 1225044);
F583::run($l0, ((($t6 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + $t7) & 0xFFFFFFFF);
}
}
