<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F946 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0.0;
$l2 = 0;
$l1 = 0.0;
if (($addr = $l0 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B4; }
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l2 === 0))) { goto B4; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l2 === 1)) ? (0.0) : $t4;
B4:
return $l1;
}
}
