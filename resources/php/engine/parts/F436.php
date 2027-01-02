<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F436 {
public static function run($l0, $l1) {
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$t0 = namespace\__loadI64($l0 + 2328);
$l2 = (namespace\__loadI32($l1 + 88));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B7; }
$l2 = ((namespace\__loadI32($l0 + 2320)) + ((($l2 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l0 + 2872) & 0xFFFFFFFF))) === 0))) { goto B15; }
$l3 = (namespace\__loadI32($l0 + 2864));
$l4 = (namespace\__loadF64($l3 + 864));
if ((($l4 == (1.0)))) { goto B15; }
if ((($l4 > (0.0)))) { goto B6; }
B15:
$l4 = (namespace\__loadF64($l0 + 3432));
if ((($l4 > (0.0)))) { goto B5; }
$t12 = namespace\__loadF64($l2 + 24);
$t13 = namespace\__loadF64($l1 + 16);
$t14 = namespace\__loadF64($l2 + 8);
$l4 = ($t12 + $t13) + $t14;
goto B5;
B7:
namespace\f48(2120152133, 1);
namespace\__trap();
B6:
$l4 = (\ceil((((namespace\__fdiv((namespace\__loadF64($l3 + 840)), $l4)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
B5:
$t16 = namespace\__loadI64($l0 + 1592);
$l1 = (namespace\__loadI32($l1 + 84));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B44; }
$l5 = (namespace\f245(((((namespace\__loadI32($l0 + 1584)) + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1616) & 0xFFFFFFFF, $l4));
$l6 = (namespace\f440($l0));
$l4 = 0.0;
if (((((int)(((namespace\__loadF64($l2)) <= $l6))) === 0))) { goto B56; }
$l6 = (F455::run($l0));
$l4 = (namespace\__loadF64($l2));
$l4 = (($l4 < ($l6 * (0.5)))) ? $l4 : ((($l4 > ($l5 + (0.01)))) ? $l4 : (0.0));
B56:
$s0 = $l4;
return $s0;
B44:
namespace\f48(2120152133, 56);
namespace\__trap();
}
}
