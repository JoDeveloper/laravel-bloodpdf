<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1739 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 1;
if ((($l1 !== 2294967296))) { goto B3; }
if (($addr = $l0 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) > 2))) { goto B3; }
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) < (0.999)))) { goto B3; }
$l1 = (F164::run($l0));
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B3; }
if (($l1 & 1)) { goto B3; }
if (($addr = $l0 + 3135) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2; }
if (($addr = $l0 + 3068) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2; }
$l2 = 1;
if ((((namespace\__loadI64((($l0 + 1960) & 0xFFFFFFFF))) !== 0))) { goto B3; }
$l2 = 1;
if (((F599::run($l0)) & 1)) { goto B3; }
if (($addr = $l0 + 3069) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B3; }
if (($addr = $l0 + 3071) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B3; }
if (($addr = $l0 + 3072) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\ord($__bloodpdfEngineM[$addr]));
B3:
$s0 = $l2;
return $s0;
B2:
return 1;
}
}
