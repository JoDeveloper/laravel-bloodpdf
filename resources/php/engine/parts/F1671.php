<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1671 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 1;
if ((($l1 !== 2294967296))) { goto B3; }
if (($addr = $l0 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) > 2))) { goto B3; }
if (($addr = $l0 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) < (0.999)))) { goto B3; }
$l1 = (F169::run($l0));
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B3; }
if (($l1 & 1)) { goto B3; }
if (($addr = $l0 + 3111) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2; }
if (($addr = $l0 + 3044) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2; }
$l2 = 1;
if ((((namespace\__loadI64((($l0 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B3; }
$l2 = 1;
if (((F588::run($l0)) & 1)) { goto B3; }
if (($addr = $l0 + 3045) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B3; }
if (($addr = $l0 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B3; }
if (($addr = $l0 + 3048) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\ord($__bloodpdfEngineM[$addr]));
B3:
$s0 = $l2;
return $s0;
B2:
return 1;
}
}
