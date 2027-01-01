<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F628 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0;
$l4 = (namespace\__loadI32($l0 + 84));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B4; }
$l5 = 7;
$l4 = (namespace\__loadI328U((((($l1 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF)));
if ((($l4 === 7))) { goto B2; }
$l5 = (namespace\__loadI328U($l0 + 102));
if ((($l5 === 3))) { goto B3; }
if ((($l3 > 31))) { goto B3; }
if (($l5)) { goto B3; }
if ((((namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF))) === 0))) { goto B3; }
$l0 = (namespace\__loadI32($l0 + 32));
if ((((namespace\__loadI328U($l0 + 102)) === 3))) { goto B3; }
$l5 = 7;
if (((((F628::run($l0, $l1, $l2, ($l3 + 1) & 0xFFFFFFFF)) & 255) !== 7))) { goto B3; }
goto B2;
B4:
namespace\f48(323838332, 1);
namespace\__trap();
B3:
$l5 = $l4;
B2:
return $l5;
}
}
