<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F129 {
public static function run($l0, $l1) {
$l3 = 0;
$l2 = 1;
if (((namespace\__loadI328U((($l0 + 3051) & 0xFFFFFFFF))))) { goto B3; }
if (((namespace\__loadI328U($l0 + 600)))) { goto B3; }
if (((namespace\__loadI328U($l0 + 176)))) { goto B3; }
$l3 = (namespace\__loadI64((($l0 + 2544) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l0 + 2536) & 0xFFFFFFFF));
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t7) !== 0))) { goto B3; }
if ((((namespace\__loadI64((($l0 + 1816) & 0xFFFFFFFF))) !== 0))) { goto B3; }
$l2 = 1;
if (((F2046::run($l0)) & 1)) { goto B3; }
$t13 = namespace\__loadF64($l0 + 2720);
$t14 = namespace\__loadI328U((($l0 + 2732) & 0xFFFFFFFF));
if ((((F976::run($t13, $t14)) > (0.0)))) { goto B3; }
$t17 = namespace\__loadF64($l0 + 2736);
$t18 = namespace\__loadI328U((($l0 + 2748) & 0xFFFFFFFF));
if ((((F976::run($t17, $t18)) > (0.0)))) { goto B3; }
$t21 = namespace\__loadF64($l0 + 2752);
$t22 = namespace\__loadI328U((($l0 + 2764) & 0xFFFFFFFF));
if ((((F976::run($t21, $t22)) > (0.0)))) { goto B3; }
$t25 = namespace\__loadF64($l0 + 2768);
$t26 = namespace\__loadI328U((($l0 + 2780) & 0xFFFFFFFF));
if ((((F976::run($t25, $t26)) > (0.0)))) { goto B3; }
if ((((namespace\f245(($l0 + 1784) & 0xFFFFFFFF, $l1)) > (0.0)))) { goto B3; }
if ((((namespace\f245(($l0 + 1736) & 0xFFFFFFFF, $l1)) > (0.0)))) { goto B3; }
if ((((namespace\f245(($l0 + 1712) & 0xFFFFFFFF, $l1)) > (0.0)))) { goto B3; }
if ((((namespace\f245(($l0 + 1760) & 0xFFFFFFFF, $l1)) > (0.0)))) { goto B3; }
if ((((namespace\__loadI328U((($l0 + 1704) & 0xFFFFFFFF))) === 0))) { goto B57; }
if ((((namespace\f245(($l0 + 1688) & 0xFFFFFFFF, $l1)) != (0.0)))) { goto B3; }
B57:
$l2 = 0;
if ((((namespace\__loadI328U((($l0 + 1656) & 0xFFFFFFFF))) === 0))) { goto B3; }
if ((((namespace\f245(($l0 + 1640) & 0xFFFFFFFF, $l1)) == (0.0)))) { goto B3; }
$l2 = 1;
B3:
return $l2;
}
}
