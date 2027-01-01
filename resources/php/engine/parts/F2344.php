<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2344 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0.0;
$l8 = 0;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l7 <= (0.0)))) { goto B3; }
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l8 < 2))) { goto B3; }
if (($addr = $l1 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 255) === 0))) { goto B3; }
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l8 !== 2))) { goto B21; }
F1853::run($l0, $l2, $l1);
return;
B21:
F1970::run($l0, $l3, $l4, $l5, $l6, $l1, $l7, $l8);
B3:
}
}
