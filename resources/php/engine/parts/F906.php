<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F906 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
F905::run($l0, $t0);
F99::run($l0, 32);
if (($addr = $l1 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
F905::run($l0, $t1);
F99::run($l0, 32);
if (($addr = $l1 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
F905::run($l0, $t2);
}
}
