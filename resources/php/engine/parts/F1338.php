<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1338 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l5 = 1;
do {
$t0 = __loadF64($l0 + 16);
$l6 = $t0;
$t1 = (((int)(($l6 >= (0.0)))) === 0);
if ($t1) { break 1; }
$l5 = 0;
$t2 = (((int)(($l6 > (0.0)))) === 0);
if ($t2) { break 1; }
$t3 = __loadF64($l0 + 24);
$l7 = $t3;
$t4 = (((int)(($l7 > (0.0)))) === 0);
if ($t4) { break 1; }
$t5 = __loadF64($l0);
$l8 = $t5;
$t6 = (((int)(($l3 > $l8))) === 0);
if ($t6) { break 1; }
$t7 = (((int)(($l1 < ($l6 + $l8)))) === 0);
if ($t7) { break 1; }
$t8 = __loadF64($l0 + 8);
$l6 = $t8;
$l5 = ((int)(($l4 > $l6))) & ((int)(($l2 < ($l7 + $l6))));
} while (false);
return $l5;
}
}
