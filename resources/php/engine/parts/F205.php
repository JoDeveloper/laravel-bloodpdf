<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F205 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$t0 = __loadF64($l0 + 8);
$t1 = __loadF64($l0 + 24);
$t2 = __loadF64($l0 + 48);
$l2 = $t2;
$t3 = __loadF64($l0 + 56);
$l1 = __fdiv(($l1 - $l2), ($t3 - $l2));
$l1 = (($l1 < (0.0))) ? (0.0) : ((($l1 > (1.0))) ? (1.0) : $l1);
$t4 = __loadI328U($l0 + 81);
return $t0 + ($t1 * (($t4) ? $l1 : ((1.0) - $l1)));
}
}
