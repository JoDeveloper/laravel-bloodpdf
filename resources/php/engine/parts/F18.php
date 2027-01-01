<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F18 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$l3 = __mul64($l1, $l0);
$t0 = __ltu64(2147483647, $l3);
if ($t0) { break 1; }
$l2 = 0;
$t1 = __loadI32(0 + 1292420);
$l1 = $t1;
$l4 = ($l3 & 0xFFFFFFFF);
$t2 = F3::run($l4, 16);
$l0 = $t2;
$t3 = ($l0 === 0);
if ($t3) { break 1; }
do {
$l2 = ($l1 - $l0) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? 0 : $l2;
$l2 = (($l2 < $l4)) ? $l2 : $l4;
$t4 = ($l2 === 0);
if ($t4) { break 1; }
$t5 = ($l2 === 0);
if ($t5) { break 1; }
__fill($__bloodpdfEngineM, $l0, 0, $l2);
} while (false);
$l2 = $l0;
} while (false);
return $l2;
}
}
