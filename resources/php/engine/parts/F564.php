<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F564 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 1;
do {
$t0 = __loadI328U((($l0 + 1488) & 0xFFFFFFFF));
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI328U((($l0 + 1560) & 0xFFFFFFFF));
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l0 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t4;
} while (false);
return $l1;
}
}
