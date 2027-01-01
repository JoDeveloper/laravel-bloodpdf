<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F566 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B3; }
if ((((namespace\__loadF64($l0 + 16)) != (0.0)))) { goto B3; }
if ((((namespace\__loadF64($l0 + 24)) != (0.0)))) { goto B3; }
if (((namespace\__loadI3216U($l0 + 100)))) { goto B3; }
if ((((namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF))) !== 0))) { goto B3; }
$t10 = namespace\__loadI32($l0 + 84);
$t11 = namespace\__loadI32($l1 + 304);
$l2 = (int)(($t10 === $t11));
B3:
return $l2;
}
}
