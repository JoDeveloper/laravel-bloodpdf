<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F155 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 1;
do {
$t0 = F168::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI64((($l0 + 1936) & 0xFFFFFFFF));
$t3 = ($t2 !== 0);
if ($t3) { break 1; }
$t4 = __loadI64((($l0 + 1816) & 0xFFFFFFFF));
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
if (($addr = $l0 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
if (($addr = $l0 + 3048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 1; }
if (($addr = $l0 + 3046) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t10;
} while (false);
return $l1;
}
}
