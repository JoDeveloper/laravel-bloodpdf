<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1345 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
$l10 = 0;
$l10 = 0;
$l11 = 4000000000;
$l12 = (($l5 & 255) + 4294967295) & 0xFFFFFFFF;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B7; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
if (((F1427::run($l2, $l3, $l4, ($l0 + 1112) & 0xFFFFFFFF)) & 1)) { goto B13; }
goto B12;
B14:
$t4 = $l12;
if ($t4 === 0) { goto B22; } elseif ($t4 === 1) { goto B24; } elseif ($t4 === 2) { goto B23; } else { goto B13; }
B24:
if (((namespace\__loadI328U((($l0 + 1614) & 0xFFFFFFFF))))) { goto B13; }
goto B12;
B23:
if (((namespace\__loadI328U((($l0 + 1613) & 0xFFFFFFFF))))) { goto B12; }
if ((((namespace\__loadI328U((($l0 + 1614) & 0xFFFFFFFF))) === 0))) { goto B13; }
goto B12;
B22:
if ((((namespace\__loadI328U((($l0 + 1613) & 0xFFFFFFFF))) !== 1))) { goto B12; }
B13:
if ((($l8 === 0))) { goto B45; }
if (((((F74::run($l0, $l8)) & 65535) === 0))) { goto B12; }
B45:
$t16 = namespace\__loadI3216U((($l0 + 1604) & 0xFFFFFFFF));
$t17 = namespace\__loadI3216U((($l0 + 1606) & 0xFFFFFFFF));
$t18 = namespace\__loadI328U((($l0 + 1612) & 0xFFFFFFFF));
$t19 = namespace\__loadF64((($l0 + 1592) & 0xFFFFFFFF));
$l5 = (F1430::run($l6, $l7, $l9, $t16, $t17, $t18, $t19));
if ((($l5 >= $l11))) { goto B12; }
$l10 = (namespace\__loadI32((($l0 + 1600) & 0xFFFFFFFF)));
$l13 = 1;
$l11 = $l5;
if ((($l5 === 0))) { goto B7; }
B12:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 1624) & 0xFFFFFFFF;
continue 1;
}
B7:
return ($l10 << (32 & 63)) | ($l13 & 255);
}
}
