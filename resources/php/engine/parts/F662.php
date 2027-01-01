<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F662 {
public static function run($l0, $l1) {
$l3 = 0;
$t0 = namespace\__loadI64($l1 + 264);
$l2 = (namespace\__loadI32($l0 + 84));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B2; }
$l3 = 0;
if ((((namespace\__loadI328U($l0 + 102)) !== 4))) { goto B9; }
$l3 = (int)(((namespace\__loadI328U((((((namespace\__loadI32($l1 + 256)) + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3070) & 0xFFFFFFFF))) < 2));
B9:
$s0 = $l3;
return $s0;
B2:
namespace\f48(821433828, 1);
namespace\__trap();
}
}
