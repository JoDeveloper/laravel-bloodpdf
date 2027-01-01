<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1609 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = namespace\__loadI64($l0 + 152);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = 0;
$t2 = namespace\__loadI64($l0 + 224);
$l1 = ((namespace\__loadI32($l0 + 144)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI3216U($l1 + 24));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B4; }
$l0 = ((namespace\__loadI32($l0 + 216)) + ((($l4 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1 + 27)) & 1)) { goto B20; }
$l5 = (namespace\__loadI64($l0 + 16));
$t10 = namespace\__loadI64($l0 + 8);
$l1 = (int)(($l5 < -6917529027641081856));
$t11 = namespace\__loadI64($l2 + 16);
$t12 = ($l1) ? (((($l5 >> 56) & 255)) & 31) : $t10;
$l5 = $t11;
$t13 = namespace\__loadI64($l2 + 8);
$l4 = (int)(($l5 < -6917529027641081856));
$l5 = ($l4) ? (((($l5 >> 56) & 255)) & 31) : $t13;
if ((($t12 !== $l5))) { goto B4; }
if (((((int)(($l5 === 0))) === 0))) { goto B5; }
$s0 = 1;
return $s0;
B20:
$s0 = (F440::run($l0, $l2));
return $s0;
B6:
namespace\f48(1130116292, 4);
namespace\__trap();
B5:
$t17 = namespace\__loadI32($l0);
$t18 = namespace\__loadI32($l2);
$l3 = (int)(((namespace\f21(($l1) ? $l0 : $t17, ($l4) ? $l2 : $t18, ($l5 & 0xFFFFFFFF))) === 0));
B4:
return $l3;
}
}
