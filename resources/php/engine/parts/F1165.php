<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1165 {
public static function run($l0, $l1) {
$l3 = 0;
$l4 = 0;
$l2 = 1;
if (((F1225::run($l0, $l1)) & 1)) { goto B4; }
$l3 = (namespace\__loadI64($l0 + 16));
$t3 = namespace\__loadI64($l0 + 8);
$l4 = namespace\__add64(((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t3), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B8; }
$t5 = ($l4 & 0xFFFFFFFF);
if ($t5 === 0) { goto B16; } elseif ($t5 === 1) { goto B15; } else { goto B16; }
B16:
$t6 = namespace\__loadI32($l0);
if (((namespace\f21((($l3 < -6917529027641081856)) ? $l0 : $t6, 1057181, 3)))) { goto B8; }
goto B4;
B15:
$t9 = namespace\__loadI32($l0);
if ((((namespace\__loadI32(((($l3 < -6917529027641081856)) ? $l0 : $t9))) === 1752457581))) { goto B4; }
B8:
$l2 = (F1228::run($l0));
B4:
return $l2;
}
}
