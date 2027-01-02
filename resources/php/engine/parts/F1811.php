<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1811 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0.0;
$l6 = (namespace\__loadI64($l3 + 264));
if ((!(($l0 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B8; }
$l3 = (namespace\__loadI32($l3 + 256));
$l0 = ($l3 + ((($l0 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 3060)) !== 1))) { goto B8; }
$l5 = -1.0;
if ((((namespace\__loadI328U($l1 + 106)) === 11))) { goto B20; }
$l7 = (namespace\__loadI32($l1 + 84));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B20; }
if ((((namespace\__loadI328U((((($l3 + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1512) & 0xFFFFFFFF))) === 0))) { goto B20; }
$t11 = namespace\__loadI64($l2 + 136);
$l3 = (namespace\__loadI32($l1 + 88));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B7; }
$l5 = 0.0;
$t14 = namespace\__loadF64($l1 + 24);
$l3 = ((namespace\__loadI32($l2 + 128)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t16 = namespace\__loadF64($l3 + 64);
$t17 = namespace\__loadF64($l3 + 80);
$t18 = namespace\__loadF64($l3 + 32);
$t19 = namespace\__loadF64($l3 + 48);
$l8 = ((($t14 - $t16) - $t17) - $t18) - $t19;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B20; }
$l5 = $l8;
if ((($l8 != (0.0)))) { goto B20; }
$l5 = 0.0;
B20:
F961::run($l4, $l0, 0.0, $l5, 0);
$l5 = (namespace\__loadF64($l4 + 8));
B8:
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
B7:
namespace\f48(107825070, 54);
namespace\__trap();
}
}
