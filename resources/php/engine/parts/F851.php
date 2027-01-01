<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F851 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t0;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($l3 !== $t1);
if ($t2) { break 1; }
$l2 = 1;
$t3 = ($l3 !== 6);
if ($t3) { break 1; }
$l2 = 0;
if (($addr = $l0 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t4 !== $t5);
if ($t6) { break 1; }
if (($addr = $l0 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l2 = (int)((($t7 & 255) === $t8));
} while (false);
return $l2;
}
}
