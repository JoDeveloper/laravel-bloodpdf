<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F17 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$l3 = __mul64($l1, $l0);
$t0 = __ltu64(2147483647, $l3);
if ($t0) { break 1; }
$l1 = ($l3 & 0xFFFFFFFF);
$t1 = F2::run($l1, 16);
$l0 = $t1;
$t2 = ($l0 === 0);
if ($t2) { break 1; }
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = ($l1 === 0);
if ($t4) { break 1; }
__fill($__bloodpdfEngineM, $l0, 0, $l1);
} while (false);
$l2 = $l0;
} while (false);
return $l2;
}
}
