<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F134 {
public static function run($l0, $l1) {
$l3 = 0;
$l2 = 1;
if (((namespace\__loadI328U((($l0 + 3027) & 0xFFFFFFFF))))) { goto B3; }
if (((namespace\__loadI328U($l0 + 600)))) { goto B3; }
if (((namespace\__loadI328U($l0 + 176)))) { goto B3; }
$l3 = (namespace\__loadI64((($l0 + 2520) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l0 + 2512) & 0xFFFFFFFF));
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t7) !== 0))) { goto B3; }
if ((((namespace\__loadI64((($l0 + 1792) & 0xFFFFFFFF))) !== 0))) { goto B3; }
$l2 = 1;
if (((F2013::run($l0)) & 1)) { goto B3; }
$t13 = namespace\__loadF64($l0 + 2696);
$t14 = namespace\__loadI328U((($l0 + 2708) & 0xFFFFFFFF));
if ((((F941::run($t13, $t14)) > (0.0)))) { goto B3; }
$t17 = namespace\__loadF64($l0 + 2712);
$t18 = namespace\__loadI328U((($l0 + 2724) & 0xFFFFFFFF));
if ((((F941::run($t17, $t18)) > (0.0)))) { goto B3; }
$t21 = namespace\__loadF64($l0 + 2728);
$t22 = namespace\__loadI328U((($l0 + 2740) & 0xFFFFFFFF));
if ((((F941::run($t21, $t22)) > (0.0)))) { goto B3; }
$t25 = namespace\__loadF64($l0 + 2744);
$t26 = namespace\__loadI328U((($l0 + 2756) & 0xFFFFFFFF));
if ((((F941::run($t25, $t26)) > (0.0)))) { goto B3; }
if ((((namespace\f252(($l0 + 1760) & 0xFFFFFFFF, $l1)) > (0.0)))) { goto B3; }
if ((((namespace\f252(($l0 + 1712) & 0xFFFFFFFF, $l1)) > (0.0)))) { goto B3; }
if ((((namespace\f252(($l0 + 1688) & 0xFFFFFFFF, $l1)) > (0.0)))) { goto B3; }
if ((((namespace\f252(($l0 + 1736) & 0xFFFFFFFF, $l1)) > (0.0)))) { goto B3; }
if ((((namespace\__loadI328U((($l0 + 1680) & 0xFFFFFFFF))) === 0))) { goto B57; }
if ((((namespace\f252(($l0 + 1664) & 0xFFFFFFFF, $l1)) != (0.0)))) { goto B3; }
B57:
$l2 = 0;
if ((((namespace\__loadI328U((($l0 + 1632) & 0xFFFFFFFF))) === 0))) { goto B3; }
if ((((namespace\f252(($l0 + 1616) & 0xFFFFFFFF, $l1)) == (0.0)))) { goto B3; }
$l2 = 1;
B3:
return $l2;
}
}
