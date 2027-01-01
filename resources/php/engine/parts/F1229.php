<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1229 {
public static function run($l0, $l1) {
$l3 = 0;
$l2 = 1;
if (($l1 & 1)) { goto B3; }
$l3 = (namespace\__loadI64($l0 + 16));
$t2 = namespace\__loadI64($l0 + 8);
$l1 = (int)(($l3 < -6917529027641081856));
if ((((($l1) ? (((($l3 >> 56) & 255)) & 31) : $t2) !== 3))) { goto B6; }
$t4 = namespace\__loadI32($l0);
$l0 = ($l1) ? $l0 : $t4;
if ((((namespace\f21($l0, 1056994, 3)) === 0))) { goto B3; }
if ((((namespace\f21($l0, 1062056, 3)) === 0))) { goto B3; }
B6:
$l2 = 0;
B3:
return $l2;
}
}
