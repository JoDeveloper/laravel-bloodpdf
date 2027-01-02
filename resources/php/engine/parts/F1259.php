<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1259 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l1 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B3; }
if (($addr = $l1 + 3063) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B3; }
if (($addr = $l1 + 3064) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B2; }
B3:
$l1 = 1;
if ((((namespace\__loadF64($l0 + 16)) <= (0.0)))) { goto B1; }
if ((((namespace\__loadF64($l0 + 24)) <= (0.0)))) { goto B1; }
B2:
$l1 = 0;
B1:
return $l1;
}
}
