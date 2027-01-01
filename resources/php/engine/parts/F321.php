<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F321 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
$l3 = 0;
if (((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $l1) === 0))) { goto B5; }
if (((((int)(((namespace\__loadF64($l0 + 16)) > (0.0)))) === 0))) { goto B5; }
if (((((int)(((namespace\__loadF64($l0 + 24)) > (0.0)))) === 0))) { goto B5; }
$l4 = (((namespace\__loadI328U($l0 + 102)) + 4294967295) & 0xFFFFFFFF) & 255;
if ((($l4 >= 13))) { goto B4; }
$l3 = 1;
if (((((6149 >> ($l4 & 31)) & 1) === 0))) { goto B4; }
B5:
$s0 = $l3;
return $s0;
B4:
return (int)(((namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF))) === 0));
}
}
