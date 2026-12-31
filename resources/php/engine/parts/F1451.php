<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1451 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
$l3 = ($l1 + 768) & 0xFFFFFFFF;
$t0 = F492::run($l3, $l2);
$l4 = $t0;
$t1 = (($l4 & 255) !== 1);
if ($t1) { break 1; }
$s0 = $l4 & -4294967295;
return $s0;
} while (false);
$l4 = 0;
do {
$t2 = __loadI328U($l1 + 908);
$t3 = $t2;
if ($t3) { break 1; }
F1330::run($l0, $l1);
$t4 = F492::run($l3, $l2);
$l4 = $t4;
} while (false);
return $l4;
}
}
