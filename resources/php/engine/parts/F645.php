<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F645 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0;
$t0 = namespace\__loadI64($l1 + 264);
$l4 = (namespace\__loadI32($l0 + 84));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B2; }
$l1 = ((namespace\__loadI32($l1 + 256)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = 2294967296;
$l0 = (namespace\__loadI32((($l0 + 92) & 0xFFFFFFFF)));
if ((($l0 === 4294967295))) { goto B11; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
$l5 = (namespace\__loadI32((((($l2 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF)));
B11:
$l4 = (namespace\__loadI328U((($l1 + 3036) & 0xFFFFFFFF)));
if ((($l4 > 4))) { goto B22; }
$l0 = 1;
if ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 22)) { goto B21; }
B22:
$l0 = 1;
if (((F1671::run($l1, $l5)) & 1)) { goto B21; }
if (((namespace\__loadI328U($l1 + 3038)))) { goto B21; }
if (((namespace\__loadI328U($l1 + 3039)))) { goto B21; }
$l0 = (int)(((namespace\__loadI328U($l1 + 3040)) !== 0));
B21:
$s0 = $l0;
return $s0;
B2:
namespace\f48(262239600, 1);
namespace\__trap();
}
}
