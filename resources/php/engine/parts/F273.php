<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F273 {
public static function run($l0) {
$l1 = 0;
$l1 = 0;
$l2 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
if ((namespace\__ltu64((($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1), 5))) { goto B3; }
$t3 = namespace\__loadI32($l0);
$l0 = ($l3) ? $l0 : $t3;
if (((((namespace\__loadI328U($l0)) & 223) !== 68))) { goto B3; }
if (((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) & 223) !== 65))) { goto B3; }
if (((((namespace\__loadI328U((($l0 + 2) & 0xFFFFFFFF))) & 223) !== 84))) { goto B3; }
if (((((namespace\__loadI328U((($l0 + 3) & 0xFFFFFFFF))) & 223) !== 65))) { goto B3; }
$l1 = (int)(((namespace\__loadI328U((($l0 + 4) & 0xFFFFFFFF))) === 58));
B3:
return $l1;
}
}
