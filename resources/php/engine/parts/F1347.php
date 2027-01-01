<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1347 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
$l4 = 0.0;
if ((($l1 < 14))) { goto B3; }
if (((($l2 & 255) === 0))) { goto B3; }
$t2 = namespace\__loadI64($l0 + 32);
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
if ((!(($l1 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B3; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l0 + 24)) + ((($l1 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1612) & 0xFFFFFFFF))))) { goto B3; }
$l4 = (($l3 < (0.0))) ? (((($l2 & 255) === 2)) ? (0.0) : (0.25)) : (0.25);
B3:
return $l4;
}
}
