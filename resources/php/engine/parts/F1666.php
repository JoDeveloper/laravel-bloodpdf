<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1666 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 1;
do {
if (($addr = $l0 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0 & 64;
if ($t1) { break 1; }
$t2 = __loadI328U((($l0 + 102) & 0xFFFFFFFF));
$t3 = F1665::run($t2, $l1);
$l2 = $t3;
} while (false);
return $l2;
}
}
