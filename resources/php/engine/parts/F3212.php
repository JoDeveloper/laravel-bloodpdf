<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3212 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 4);
if ($t1) { break 1; }
F64::run(($l0 + 8) & 0xFFFFFFFF);
F64::run(($l0 + 32) & 0xFFFFFFFF);
F64::run(($l0 + 144) & 0xFFFFFFFF);
} while (false);
}
}
