<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F853 {
public static function run($l0, $l1) {
$l3 = 0;
$l4 = 0;
$l2 = (namespace\__loadI328U($l1));
if (((namespace\__loadI328U($l0)))) { goto B5; }
$s0 = (int)((($l2 & 255) === 0));
return $s0;
B5:
if (((($l2 & 1) === 0))) { goto B12; }
$t4 = namespace\__loadF64($l0 + 88);
$t5 = namespace\__loadF64($l1 + 88);
if ((($t4 != $t5))) { goto B12; }
$t7 = namespace\__loadF64($l0 + 96);
$t8 = namespace\__loadF64($l1 + 96);
if ((($t7 != $t8))) { goto B12; }
$t10 = namespace\__loadF64($l0 + 104);
$t11 = namespace\__loadF64($l1 + 104);
if ((($t10 != $t11))) { goto B12; }
$t13 = namespace\__loadF64($l0 + 112);
$t14 = namespace\__loadF64($l1 + 112);
if ((($t13 != $t14))) { goto B12; }
$t16 = namespace\__loadF64($l0 + 120);
$t17 = namespace\__loadF64($l1 + 120);
if ((($t16 != $t17))) { goto B12; }
$t19 = namespace\__loadF64($l0 + 128);
$t20 = namespace\__loadF64($l1 + 128);
if ((($t19 != $t20))) { goto B12; }
$t22 = namespace\__loadF64($l0 + 136);
$t23 = namespace\__loadF64($l1 + 136);
if ((($t22 != $t23))) { goto B12; }
$t25 = namespace\__loadI328U($l0 + 144);
$t26 = namespace\__loadI328U($l1 + 144);
if ((($t25 !== $t26))) { goto B12; }
$t28 = namespace\__loadI328U($l0 + 145);
$t29 = namespace\__loadI328U($l1 + 145);
if ((($t28 !== $t29))) { goto B12; }
$t31 = namespace\__loadI328U($l0 + 146);
$t32 = namespace\__loadI328U($l1 + 146);
if ((($t31 !== $t32))) { goto B12; }
$t34 = namespace\__loadI328U($l0 + 147);
$t35 = namespace\__loadI328U($l1 + 147);
if ((($t34 !== $t35))) { goto B12; }
$t37 = namespace\__loadI328U($l0 + 148);
$t38 = namespace\__loadI328U($l1 + 148);
if ((($t37 !== $t38))) { goto B12; }
$t40 = namespace\__loadI328U($l0 + 149);
$t41 = namespace\__loadI328U($l1 + 149);
if ((($t40 !== $t41))) { goto B12; }
$t43 = namespace\__loadI328U($l0 + 150);
$t44 = namespace\__loadI328U($l1 + 150);
if ((($t43 !== $t44))) { goto B12; }
$t46 = namespace\__loadI328U($l0 + 151);
$t47 = namespace\__loadI328U($l1 + 151);
if ((($t46 !== $t47))) { goto B12; }
$t49 = namespace\__loadI32($l0 + 64);
$l3 = (namespace\__loadI64($l0 + 72));
$t51 = namespace\__loadI32($l1 + 64);
$l4 = (namespace\__loadI64($l1 + 72));
$s0 = (F866::run((($l3 === 0)) ? 1298688 : $t49, $l3, (($l4 === 0)) ? 1298688 : $t51, $l4));
return $s0;
B12:
return 0;
}
}
