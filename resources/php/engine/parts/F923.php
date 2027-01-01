<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F923 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 1;
do {
if (($addr = $l0 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = (((($t0 + 4294967295) & 0xFFFFFFFF) & 255) < 3);
if ($t1) { break 1; }
if (($addr = $l0 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l1 = 14 >> ($t2 & 31);
} while (false);
return $l1;
}
}
