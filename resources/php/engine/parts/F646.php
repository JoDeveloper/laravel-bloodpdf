<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F646 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0;
$t0 = namespace\__loadI64($l1 + 264);
$l4 = (namespace\__loadI32($l0 + 84));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B4; }
$l5 = 1;
$l1 = ((namespace\__loadI32($l1 + 256)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 3085)) === 1))) { goto B3; }
if (((namespace\__loadI328U($l1 + 600)))) { goto B2; }
if (((namespace\__loadI328U($l1 + 176)))) { goto B2; }
if (((namespace\__loadI328U($l1 + 1016)))) { goto B2; }
if ((((namespace\__loadI64((($l1 + 2536) & 0xFFFFFFFF))) !== 0))) { goto B2; }
if ((((namespace\__loadI64((($l1 + 1792) & 0xFFFFFFFF))) !== 0))) { goto B2; }
$l1 = (namespace\__loadI32($l0 + 92));
if ((($l1 === 4294967295))) { goto B3; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B3; }
if ((((namespace\__loadI64((((($l2 + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 200) & 0xFFFFFFFF))) === 0))) { goto B3; }
goto B2;
B4:
namespace\f48(1988432148, 1);
namespace\__trap();
B3:
$l5 = 0;
B2:
return $l5;
}
}
