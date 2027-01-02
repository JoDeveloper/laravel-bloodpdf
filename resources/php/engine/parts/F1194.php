<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1194 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l8 = 0;
if ((((namespace\__loadI328U($l0 + 3495)) === 1))) { goto B10; }
$t2 = namespace\__loadI64($l0 + 2872);
$l9 = (namespace\__loadI32($l0 + 3448));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B9; }
$l10 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824));
$l9 = ($l0 + 4424) & 0xFFFFFFFF;
$t7 = namespace\__loadI32($l0 + 4672);
$l11 = (namespace\__loadI64($l0 + 4680));
$t9 = namespace\__loadF64($l0 + 4864);
$t10 = namespace\__loadF64($l0 + 4896);
$t11 = namespace\__loadI328U($l0 + 5035);
$t12 = namespace\__loadI32($l0 + 5016);
$t13 = namespace\__loadF64($l0 + 4952);
$t14 = namespace\__loadI64($l0 + 4960);
$t15 = namespace\__loadI328U($l0 + 5037);
$t16 = namespace\__loadI32($l0 + 4624);
$l12 = (namespace\__loadI64($l0 + 4632));
F852::run($l0, $l9, (($l11 === 0)) ? 1299584 : $t7, $l11, $t9, $t10, $l2, $t11, $t12, $t13, $t14, $t15, $l1, (($l12 === 0)) ? 1299584 : $t16, $l12, $l5, $l6, $l7);
if (((namespace\__loadI328U($l0 + 3495)))) { goto B10; }
$l6 = 0;
if (((($l3 & 255) === 0))) { goto B41; }
if ((((namespace\__loadI64($l0 + 3088)) === 0))) { goto B41; }
$t23 = namespace\__loadI32($l0 + 3080);
$t24 = namespace\__loadI64($l0 + 4976);
$l6 = (F1193::run($t23, $t24, $l4));
B41:
$t26 = namespace\__loadI328U($l0 + 3500);
$t27 = namespace\__loadI32($l0 + 3472);
$t28 = namespace\__loadI64($l0 + 3416);
$l5 = (namespace\__loadI32($l0 + 3448));
$l7 = $l5;
$l8 = (($l6 & $t26) & ((int)(($t27 === 0)))) & ((int)(($t28 === $l7)));
if ((($l8 !== 1))) { goto B52; }
F493::run(($l0 + 1944) & 0xFFFFFFFF, ($l0 + 4536) & 0xFFFFFFFF);
$t31 = namespace\__loadI64($l0 + 4944);
F494::run(($l0 + 2840) & 0xFFFFFFFF, $t31);
$l5 = (namespace\__loadI32($l0 + 3448));
$l7 = $l5;
B52:
$t33 = namespace\__loadI64($l0 + 2872);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN)))) { goto B8; }
$l2 = ($l0 + 5037) & 0xFFFFFFFF;
$l1 = ($l0 + 4960) & 0xFFFFFFFF;
$l3 = ($l0 + 4952) & 0xFFFFFFFF;
$l13 = ($l0 + 5016) & 0xFFFFFFFF;
if (((($l6 & 1) === 0))) { goto B76; }
if ((((namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824)) == $l10))) { goto B76; }
$l8 = 1;
B76:
$t39 = namespace\__loadI32($l0 + 4648);
$l7 = (namespace\__loadI64($l0 + 4656));
$t41 = namespace\__loadF64($l0 + 4864);
$t42 = namespace\__loadF64($l0 + 4896);
$t43 = namespace\__loadF64($l0 + 4904);
$t44 = namespace\__loadI328U($l0 + 5036);
$t45 = namespace\__loadF64($l0 + 4928);
F853::run($l0, $l9, (($l7 === 0)) ? 1299584 : $t39, $l7, $t41, $t42, $t43, $t44, $t45, $l13, $l3, $l1, $l2, ($l0 + 4968) & 0xFFFFFFFF);
$t46 = namespace\__loadI32($l0 + 4792);
$l7 = (namespace\__loadI64($l0 + 4800));
$t48 = namespace\__loadI64($l0 + 4976);
$t49 = F1203::run($l0, $l9, (($l7 === 0)) ? 1299584 : $t46, $l7, $t48);
B10:
$s0 = $l8;
return $s0;
B9:
namespace\f48(1253297486, 9);
namespace\__trap();
B8:
namespace\f48(1253297486, 117);
namespace\__trap();
}
}
