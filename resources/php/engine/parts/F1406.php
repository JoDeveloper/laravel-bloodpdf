<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1406 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l8 = 0.15;
do {
$l7 = $l7 * (0.017453292519943295);
$t0 = F1410::run($l7);
$l9 = $l1 - $l3;
$l10 = $t0 * (-$l9);
$l1 = $l6 * (0.017453292519943295);
$t1 = F1411::run($l1);
$l6 = $t1;
$l2 = $l2 - $l4;
$t2 = F1410::run($l1);
$l11 = $t2;
$l1 = (1.0) - (__fdiv((($l10 * $l6) + ($l2 * $l11)), $l5));
$t3 = ($l1 < (0.15));
if ($t3) { break 1; }
$t4 = ($l1 != $l1);
if ($t4) { break 1; }
$l8 = $l1;
$t5 = ($l1 != (0.15));
if ($t5) { break 1; }
$l8 = 0.15;
} while (false);
__storeF64($l0 + 8, $l4 + (__fdiv((($l2 * $l6) - ($l10 * $l11)), $l8)));
$t6 = F1411::run($l7);
__storeF64($l0, $l3 + (__fdiv(($l9 * $t6), $l8)));
}
}
