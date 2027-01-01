<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1270 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l3 = 0;
if ((($l1 < 14))) { goto B3; }
if (((($l2 & 65535) <= 599))) { goto B3; }
$t2 = namespace\__loadI64($l0 + 32);
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
if ((!(($l1 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B3; }
$l1 = ((namespace\__loadI32($l0 + 24)) + ((($l1 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI3216U($l1 + 1606));
$l1 = (namespace\__loadI3216U($l1 + 1604));
$l3 = (int)((((($l3 > $l1)) ? $l3 : $l1) < 600));
B3:
return $l3;
}
}
