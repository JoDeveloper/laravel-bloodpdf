<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1709 {
public static function run($l0, $l1, $l2) {
$l4 = 0;
$l3 = (namespace\__loadI32($l0 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B2; }
$l4 = 0;
if (((namespace\__loadI328U($l0 + 106)))) { goto B8; }
$l0 = ($l1 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 3108)) === 2))) { goto B8; }
if (((F164::run($l0)) & 1)) { goto B8; }
$l4 = (int)(((namespace\__loadI328U($l0 + 3062)) === 0));
B8:
$s0 = $l4;
return $s0;
B2:
namespace\f48(854686291, 1);
namespace\__trap();
}
}
