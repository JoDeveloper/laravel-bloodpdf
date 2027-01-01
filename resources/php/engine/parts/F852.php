<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F852 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
if (((namespace\__loadI328U($l0)))) { goto B3; }
$s0 = (int)(((namespace\__loadI328U($l1)) === 0));
return $s0;
B3:
if ((((namespace\__loadI328U($l1)) === 0))) { goto B11; }
$t5 = namespace\__loadF64($l0 + 32);
$t6 = namespace\__loadF64($l1 + 32);
if ((($t5 != $t6))) { goto B11; }
$t8 = namespace\__loadI328U($l0 + 72);
$t9 = namespace\__loadI328U($l1 + 72);
if ((($t8 !== $t9))) { goto B11; }
$t11 = namespace\__loadI328U($l0 + 74);
$t12 = namespace\__loadI328U($l1 + 74);
if ((($t11 !== $t12))) { goto B11; }
$t14 = namespace\__loadI32($l0 + 8);
$l2 = (namespace\__loadI64($l0 + 16));
$t16 = namespace\__loadI32($l1 + 8);
$l3 = (namespace\__loadI64($l1 + 16));
$s0 = (F866::run((($l2 === 0)) ? 1298688 : $t14, $l2, (($l3 === 0)) ? 1298688 : $t16, $l3));
return $s0;
B11:
return 0;
}
}
