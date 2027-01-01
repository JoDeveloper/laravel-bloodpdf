<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1205 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = __loadI328U($l1 + 3049);
$l2 = $t0;
$t1 = ($l2 !== 2);
if ($t1) { break 1; }
$l3 = 0;
$t2 = __loadF64($l1 + 2952);
$t3 = ($t2 < (0.0));
if ($t3) { break 2; }
} while (false);
$l3 = $l2;
} while (false);
$t4 = __loadI32($l1 + 1952);
$t5 = __loadI64((($l1 + 1960) & 0xFFFFFFFF));
$t6 = __loadI3216U($l1 + 3012);
$t7 = __loadF64($l1 + 2960);
$t8 = F1102::run($l0, $t4, $t5, $t6, $l3, $t7);
return $t8;
}
}
