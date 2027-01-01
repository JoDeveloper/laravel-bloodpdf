<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F217 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 5);
if ($t1) { break 1; }
F182::run($l0, $l1, 1238928);
return;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l1, 56);
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 < 2);
if ($t3) { break 1; }
F244::run($l0);
} while (false);
}
}
