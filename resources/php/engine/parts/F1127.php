<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1127 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI328U($l2 + 3051);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 2808);
$t3 = F1301::run($l0, $l1, $t2);
$s0 = $t3;
return $s0;
} while (false);
do {
$t4 = __loadI328U($l2 + 3050);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadF64($l2 + 2816);
$t7 = __loadF64($l2 + 2808);
$s0 = ((\floor((($t6 * (\floor(((($t7 * (1.3333333333333333)) * (64.0)) + (0.5))))) + (1.0E-9)))) * (0.015625)) * (0.75);
return $s0;
} while (false);
$t8 = __loadF64($l2 + 2816);
return ((\floor(((($t8 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
}
}
