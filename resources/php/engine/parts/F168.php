<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F168 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 1;
do {
$t0 = __loadI64((($l0 + 1912) & 0xFFFFFFFF));
$t1 = ($t0 !== 0);
if ($t1) { break 1; }
if (($addr = $l0 + 824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l0 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
if (($addr = $l0 + 952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t6;
} while (false);
return $l1;
}
}
