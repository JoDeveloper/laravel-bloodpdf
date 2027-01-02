<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F667 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l6 = 0;
$l5 = (namespace\__loadI32($l0 + 84));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B2; }
$l1 = ($l1 + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = 2294967296;
$l0 = (namespace\__loadI32((($l0 + 92) & 0xFFFFFFFF)));
if ((($l0 === 4294967295))) { goto B9; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B9; }
$l6 = (namespace\__loadI32((($l3 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656));
B9:
$l5 = (namespace\__loadI328U((($l1 + 3060) & 0xFFFFFFFF)));
if ((($l5 > 4))) { goto B20; }
$l0 = 1;
if ((((1 << ($l5 & 31)) & 0xFFFFFFFF) & 22)) { goto B19; }
B20:
$l0 = 1;
if (((F1739::run($l1, $l6)) & 1)) { goto B19; }
if (((namespace\__loadI328U($l1 + 3062)))) { goto B19; }
if (((namespace\__loadI328U($l1 + 3063)))) { goto B19; }
$l0 = (int)(((namespace\__loadI328U($l1 + 3064)) !== 0));
B19:
$s0 = $l0;
return $s0;
B2:
namespace\f48(262239600, 1);
namespace\__trap();
}
}
