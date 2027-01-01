<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2373 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 5);
if ($t1) { break 1; }
F182::run(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
$t2 = F195::run(($l2 + 8) & 0xFFFFFFFF, 0.0);
$l3 = $t2;
if (($addr = $l2 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 < 2);
if ($t4) { break 2; }
F178::run(($l2 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t5 = F195::run($l0, 6.0);
$l3 = $t5;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l3;
}
}
