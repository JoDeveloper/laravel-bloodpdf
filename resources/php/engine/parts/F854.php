<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F854 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l2 = 0;
do {
$t0 = __loadF64($l1);
$l3 = $t0;
$t1 = __loadF64($l1 + 24);
$l4 = $t1;
$t2 = __loadF64($l1 + 8);
$l5 = $t2;
$t3 = __loadF64($l1 + 16);
$l6 = $t3;
$l7 = ($l3 * $l4) - ($l5 * $l6);
$t4 = ((\abs($l7)) < (1.0E-12));
if ($t4) { break 1; }
$l7 = __fdiv((1.0), $l7);
__storeF64($l0 + 32, $l3 * $l7);
__storeF64($l0 + 24, $l7 * (-$l6));
__storeF64($l0 + 16, $l7 * (-$l5));
__storeF64($l0 + 8, $l4 * $l7);
$t5 = __loadF64($l1 + 32);
$l8 = $t5;
$t6 = __loadF64($l1 + 40);
$t7 = $l5 * $l8;
$l5 = $t6;
__storeF64($l0 + 48, $l7 * ($t7 - ($l3 * $l5)));
__storeF64($l0 + 40, $l7 * (($l6 * $l5) - ($l4 * $l8)));
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
}
}
