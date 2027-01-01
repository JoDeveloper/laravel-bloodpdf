<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1962 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0.0;
$l14 = 0.0;
do {
$t0 = F1635::run($l3, $l2);
$t1 = F22::run(__fdiv(($t0 * (180.0)), (3.141592653589793)), 360.0);
$l13 = $t1;
$t2 = (((int)(($l13 < (0.0)))) === 0);
if ($t2) { break 1; }
$l13 = $l13 + (360.0);
$t3 = ($l13 != (360.0));
if ($t3) { break 1; }
$l13 = 0.0;
} while (false);
do {
$t4 = F1635::run($l6, $l5);
$t5 = F22::run(__fdiv(($t4 * (180.0)), (3.141592653589793)), 360.0);
$l14 = $t5;
$t6 = (((int)(($l14 < (0.0)))) === 0);
if ($t6) { break 1; }
$l14 = $l14 + (360.0);
$t7 = ($l14 != (360.0));
if ($t7) { break 1; }
$l14 = 0.0;
} while (false);
$t8 = F855::run($l5, $l6);
$l6 = $t8;
$t9 = F855::run($l2, $l3);
$l2 = $t9;
$t10 = F1957::run($l13, (int)(($l2 <= $l11)), $l14, (int)(($l6 <= $l11)), $l7, $l8, $l12);
$l13 = __fdiv(($t10 * (3.141592653589793)), (180.0));
$t11 = F220::run($l13);
$l14 = $t11;
$l2 = ($l9 * $l2) + ($l10 * $l6);
$t12 = F221::run($l13);
__storeF64($l0 + 16, $l2 * $t12);
__storeF64($l0 + 8, $l2 * $l14);
__storeF64($l0, ($l1 * $l9) + ($l4 * $l10));
}
}
