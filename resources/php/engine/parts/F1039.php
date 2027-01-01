<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1039 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = F1041::run($t0);
if (($addr = $l0 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = F1041::run($t2);
if (($addr = $l0 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = F1041::run($t4);
return (($t1 * (0.2126)) + ($t3 * (0.7152))) + ($t5 * (0.0722));
}
}
