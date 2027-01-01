<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1347 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = 1;
do {
$t0 = __loadF64($l0 + 16);
$l6 = $t0;
$t1 = (((int)(($l6 >= (0.0)))) === 0);
if ($t1) { break 1; }
$l5 = 0;
$t2 = __loadF64($l0);
$l7 = $t2;
$t3 = (((int)(($l1 >= $l7))) === 0);
if ($t3) { break 1; }
$t4 = (((int)(($l3 <= ($l7 + $l6)))) === 0);
if ($t4) { break 1; }
$t5 = __loadF64($l0 + 8);
$l1 = $t5;
$t6 = (((int)(($l2 >= $l1))) === 0);
if ($t6) { break 1; }
$t7 = __loadF64($l0 + 24);
$t8 = (((int)(($l4 <= ($l1 + $t7)))) === 0);
if ($t8) { break 1; }
$l5 = 1;
} while (false);
return $l5;
}
}
