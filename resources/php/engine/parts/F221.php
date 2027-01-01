<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F221 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F182::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
$t0 = F195::run(($l3 + 8) & 0xFFFFFFFF, $l2);
$l2 = $t0;
do {
if (($addr = $l3 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F178::run(($l3 + 8) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l2;
}
}
