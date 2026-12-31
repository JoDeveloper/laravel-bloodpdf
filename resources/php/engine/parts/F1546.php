<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1546 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$t0 = F21::run($l1, 360.0);
$l1 = $t0;
$l3 = (($l3 < (0.0))) ? (0.0) : ((($l3 > (1.0))) ? (1.0) : $l3);
do {
do {
$l2 = (($l2 < (0.0))) ? (0.0) : ((($l2 > (1.0))) ? (1.0) : $l2);
$t1 = ($l2 != (0.0));
if ($t1) { break 1; }
$l2 = $l3;
$l1 = $l3;
break 2;
} while (false);
$l4 = __fdiv(((($l1 < (0.0))) ? ($l1 + (360.0)) : $l1), (360.0));
do {
do {
$t2 = (((int)(($l3 < (0.5)))) === 0);
if ($t2) { break 1; }
$l1 = $l3 * ($l2 + (1.0));
break 2;
} while (false);
$l1 = ($l2 + $l3) - ($l2 * $l3);
} while (false);
$l5 = ($l3 + $l3) - $l1;
$t3 = F1547::run($l5, $l1, $l4 + (0.3333333333333333));
$l3 = $t3;
$t4 = F1547::run($l5, $l1, $l4);
$l2 = $t4;
$t5 = F1547::run($l5, $l1, $l4 + (-0.3333333333333333));
$l1 = $t5;
} while (false);
__storeF64($l0 + 16, $l1);
__storeF64($l0 + 8, $l2);
__storeF64($l0, $l3);
}
}
