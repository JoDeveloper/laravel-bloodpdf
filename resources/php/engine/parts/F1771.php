<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1771 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l2 = 0;
do {
$t0 = __loadF64($l0);
$l3 = $t0;
$t1 = __loadF64($l1);
$l4 = $t1;
$t2 = __loadF64($l1 + 16);
$t3 = (((int)(($l3 < ($l4 + $t2)))) === 0);
if ($t3) { break 1; }
$t4 = __loadF64($l0 + 8);
$l5 = $t4;
$t5 = __loadF64($l1 + 8);
$l6 = $t5;
$t6 = __loadF64($l1 + 24);
$t7 = (((int)(($l5 < ($l6 + $t6)))) === 0);
if ($t7) { break 1; }
$t8 = __loadF64($l0 + 16);
$t9 = (((int)((($l3 + $t8) > $l4))) === 0);
if ($t9) { break 1; }
$t10 = __loadF64($l0 + 24);
$t11 = (((int)((($l5 + $t10) > $l6))) === 0);
if ($t11) { break 1; }
$l2 = 1;
} while (false);
return $l2;
}
}
