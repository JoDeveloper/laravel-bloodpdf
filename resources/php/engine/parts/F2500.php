<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2500 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$t0 = __loadF64($l0 + 40);
$l2 = $t0;
$t1 = __loadF64($l0 + 48);
$l1 = __fdiv(($l1 - $l2), ($t1 - $l2));
$l1 = (($l1 < (0.0))) ? (0.0) : ((($l1 > (1.0))) ? (1.0) : $l1);
$t2 = __loadI328U($l0 + 66);
$l1 = ($t2) ? ((1.0) - $l1) : $l1;
do {
$t3 = __loadI328U($l0 + 64);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadF64($l0);
$t6 = __loadF64($l0 + 16);
$s0 = $t5 + ($l1 * $t6);
return $s0;
} while (false);
$t7 = __loadF64($l0 + 8);
$t8 = __loadF64($l0 + 24);
return $t7 + (((1.0) - $l1) * $t8);
}
}
