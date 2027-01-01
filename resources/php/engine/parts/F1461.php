<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1461 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F895::run(($l2 + 13) & 0xFFFFFFFF, $l0, $l1);
if (($addr = $l2 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t0;
if (($addr = $l2 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t1;
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return ($l3 | $l0) ^ 1;
}
}
