<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2404 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 > 1);
if ($t1) { break 1; }
__storeI64($l0, 0);
return;
} while (false);
do {
if (($addr = $l0 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
__storeI64($l0, 4612248968380809216);
} while (false);
do {
if (($addr = $l0 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
__storeI32($l0 + 8, $l1);
} while (false);
}
}
