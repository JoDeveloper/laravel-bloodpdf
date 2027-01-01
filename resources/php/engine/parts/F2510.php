<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2510 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = 0.0;
$t0 = F2506::run($l1, 0.0);
$l9 = $t0;
if (($addr = $l1 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t1;
F209::run($l0, $l2, $l3, ($l1) ? $l9 : $l4, ($l1) ? $l4 : $l9, ($l1) ? $l9 : $l5, ($l1) ? $l5 : $l9, $l6, $l7, $l8);
}
}
