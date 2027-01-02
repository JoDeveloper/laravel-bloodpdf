<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2386 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 1;
if (($addr = $l0 + 107) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 64)) { goto B2; }
$l2 = (F1886::run((namespace\__loadI328U((($l0 + 106) & 0xFFFFFFFF))), $l1));
B2:
return $l2;
}
}
