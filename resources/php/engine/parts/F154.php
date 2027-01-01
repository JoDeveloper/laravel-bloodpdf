<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F154 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 1;
do {
if (($addr = $l0 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = F155::run($l0);
$l1 = $t2;
} while (false);
return $l1;
}
}
