<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F528 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
$t0 = namespace\__loadI64($l0 + 152);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B6; }
$t2 = namespace\__loadI64($l0 + 224);
$l1 = (namespace\__loadI3216U((((((namespace\__loadI32($l0 + 144)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B6; }
$l0 = ((namespace\__loadI32($l0 + 216)) + ((($l1 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l0 + 16));
$t8 = namespace\__loadI64($l0 + 8);
$l1 = (int)(($l4 < -6917529027641081856));
$l5 = ($l1) ? (((($l4 >> 56) & 255)) & 31) : $t8;
$l4 = (namespace\__loadI64($l2 + 16));
$t10 = namespace\__loadI64($l2 + 8);
$l6 = (int)(($l4 < -6917529027641081856));
if ((($l5 !== (($l6) ? (((($l4 >> 56) & 255)) & 31) : $t10)))) { goto B6; }
if ((($l5 === 0))) { goto B29; }
$t13 = namespace\__loadI32($l0);
$t14 = namespace\__loadI32($l2);
if (((namespace\f21(($l1) ? $l0 : $t13, ($l6) ? $l2 : $t14, ($l5 & 0xFFFFFFFF))))) { goto B6; }
B29:
$l3 = 1;
B6:
return $l3;
}
}
