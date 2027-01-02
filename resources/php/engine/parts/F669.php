<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F669 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l6 = 0;
$l5 = (namespace\__loadI32($l0 + 84));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B4; }
$l6 = 1;
$l1 = ($l1 + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 3109)) === 1))) { goto B3; }
if (((namespace\__loadI328U($l1 + 600)))) { goto B2; }
if (((namespace\__loadI328U($l1 + 176)))) { goto B2; }
if (((namespace\__loadI328U($l1 + 1016)))) { goto B2; }
if ((((namespace\__loadI64((($l1 + 2560) & 0xFFFFFFFF))) !== 0))) { goto B2; }
if ((((namespace\__loadI64((($l1 + 1816) & 0xFFFFFFFF))) !== 0))) { goto B2; }
$l0 = (namespace\__loadI32($l0 + 92));
if ((($l0 === 4294967295))) { goto B3; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B3; }
if ((((namespace\__loadI64((((($l3 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 200) & 0xFFFFFFFF))) === 0))) { goto B3; }
goto B2;
B4:
namespace\f48(1988432148, 1);
namespace\__trap();
B3:
$l6 = 0;
B2:
return $l6;
}
}
