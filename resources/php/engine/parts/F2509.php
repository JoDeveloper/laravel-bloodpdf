<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2509 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 0;
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l2 === 0))) { goto B4; }
if ((($l2 === 1))) { goto B4; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.0)))) === 0))) { goto B4; }
if (($addr = $l0 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (int)(((\ord($__bloodpdfEngineM[$addr])) !== 0));
B4:
return $l1;
}
}
