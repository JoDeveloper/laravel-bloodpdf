<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1665 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$l0 = (($l0 + 4294967295) & 0xFFFFFFFF) & 255;
$t0 = ($l0 >= 13);
if ($t0) { break 1; }
$t1 = (((6151 >> ($l0 & 31)) & 1) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
if (($addr = $l1 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
return 684 >> ($t2 & 31);
}
}
