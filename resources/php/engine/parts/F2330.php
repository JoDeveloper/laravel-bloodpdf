<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2330 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0.0;
$l8 = 0;
do {
$t0 = __loadF64($l1);
$l7 = $t0;
$t1 = ($l7 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 12);
$l8 = $t2;
$t3 = ($l8 < 2);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 11);
$t5 = (($t4 & 255) === 0);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 8);
$l1 = $t6;
do {
$t7 = ($l8 !== 2);
if ($t7) { break 1; }
F1814::run($l0, $l2, $l1);
return;
} while (false);
F1934::run($l0, $l3, $l4, $l5, $l6, $l1, $l7, $l8);
} while (false);
}
}
