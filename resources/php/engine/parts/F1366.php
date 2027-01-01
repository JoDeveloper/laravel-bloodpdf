<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1366 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0.0;
$l9 = 0.0;
$l7 = $l7 * (0.017453292519943295);
$t0 = F1370::run($l7);
$l8 = $t0;
$t1 = F1371::run($l7);
$l7 = $t1;
$l2 = $l2 - $l4;
$l6 = $l6 * (0.017453292519943295);
$t2 = F1370::run($l6);
$l9 = $t2;
$l1 = $l1 - $l3;
$l7 = $l7 * (-$l1);
$t3 = F1371::run($l6);
$l6 = $t3;
$t4 = F152::run(0.15, (1.0) - (__fdiv((($l7 * $l9) + ($l2 * $l6)), $l5)));
$t5 = ($l2 * $l9) - ($l7 * $l6);
$l2 = $t4;
__storeF64($l0 + 8, $l4 + (__fdiv($t5, $l2)));
__storeF64($l0, $l3 + (__fdiv(($l1 * $l8), $l2)));
}
}
