<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1462 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$t0 = __loadF64($l7 + 24);
$l9 = $t0;
$t1 = __loadF64($l7 + 16);
$l10 = $t1;
$t2 = __loadF64($l7);
$l11 = $t2;
$l12 = $l11 - $l8;
$t3 = __loadF64($l7 + 8);
$l13 = $t3;
$l14 = $l13 - $l8;
F1461::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l12, $l14);
$l10 = $l8 + ($l11 + $l10);
F1461::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l10, $l14);
$l8 = $l8 + ($l13 + $l9);
F1461::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l10, $l8);
F1461::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l12, $l8);
}
}
