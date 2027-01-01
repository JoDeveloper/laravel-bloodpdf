<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F152 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 1;
do {
if (($addr = $l0 + 2988) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 !== 4294967295);
if ($t1) { break 1; }
if (($addr = $l0 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l0 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
if (($addr = $l0 + 3061) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t6;
} while (false);
return $l1;
}
}
