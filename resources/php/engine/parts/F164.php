<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F164 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 1;
if ((((namespace\__loadI64((($l0 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B2; }
if (($addr = $l0 + 824) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2; }
if (($addr = $l0 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2; }
if (($addr = $l0 + 952) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\ord($__bloodpdfEngineM[$addr]));
B2:
return $l1;
}
}
