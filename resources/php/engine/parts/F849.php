<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F849 {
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
$t8 = namespace\__loadF64($l0 + 40);
$t9 = namespace\__loadF64($l1 + 40);
if ((($t8 != $t9))) { goto B11; }
$t11 = namespace\__loadF64($l0 + 48);
$t12 = namespace\__loadF64($l1 + 48);
if ((($t11 != $t12))) { goto B11; }
$t14 = namespace\__loadI328U($l0 + 56);
$t15 = namespace\__loadI328U($l1 + 56);
if ((($t14 !== $t15))) { goto B11; }
$t17 = namespace\__loadI328U($l0 + 57);
$t18 = namespace\__loadI328U($l1 + 57);
if ((($t17 !== $t18))) { goto B11; }
$t20 = namespace\__loadI328U($l0 + 58);
$t21 = namespace\__loadI328U($l1 + 58);
if ((($t20 !== $t21))) { goto B11; }
$t23 = namespace\__loadI32($l0 + 8);
$l2 = (namespace\__loadI64($l0 + 16));
$t25 = namespace\__loadI32($l1 + 8);
$l3 = (namespace\__loadI64($l1 + 16));
$s0 = (F861::run((($l2 === 0)) ? 1299072 : $t23, $l2, (($l3 === 0)) ? 1299072 : $t25, $l3));
return $s0;
B11:
return 0;
}
}
