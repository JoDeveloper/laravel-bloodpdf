<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1548 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$l2 = (($l2 < (0.0))) ? (0.0) : ((($l2 > (1.0))) ? (1.0) : $l2);
$l3 = (($l3 < (0.0))) ? (0.0) : ((($l3 > (1.0))) ? (1.0) : $l3);
$l5 = $l2 + $l3;
$t0 = (((int)(($l5 >= (1.0)))) === 0);
if ($t0) { break 1; }
$l3 = __fdiv($l2, $l5);
$l1 = $l3;
$l5 = $l3;
break 2;
} while (false);
F1546::run(($l4 + 8) & 0xFFFFFFFF, $l1, 1.0, 0.5);
$l3 = ((1.0) - $l2) - $l3;
$t1 = __loadF64($l4 + 24);
$l5 = $l2 + ($l3 * $t1);
$t2 = __loadF64($l4 + 16);
$l1 = $l2 + ($l3 * $t2);
$t3 = __loadF64($l4 + 8);
$l3 = $l2 + ($l3 * $t3);
} while (false);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l1);
__storeF64($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
