<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1397 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$t0 = __loadF64($l1 + 8);
$l3 = $t0;
$t1 = __loadF64($l2 + 16);
$l4 = $t1;
$t2 = __loadF64($l1 + 24);
$l5 = $t2;
$t3 = __loadF64($l2 + 24);
$l6 = $t3;
__storeF64($l0 + 24, ($l3 * $l4) + ($l5 * $l6));
$t4 = __loadF64($l1);
$l7 = $t4;
$t5 = __loadF64($l1 + 16);
$t6 = $l4 * $l7;
$l4 = $t5;
__storeF64($l0 + 16, $t6 + ($l6 * $l4));
$t7 = __loadF64($l2);
$l6 = $t7;
$t8 = __loadF64($l2 + 8);
$l8 = $t8;
__storeF64($l0 + 8, ($l3 * $l6) + ($l5 * $l8));
__storeF64($l0, ($l7 * $l6) + ($l4 * $l8));
$t9 = __loadF64($l2 + 32);
$l6 = $t9;
$t10 = __loadF64($l2 + 40);
$t11 = $l3 * $l6;
$l3 = $t10;
$t12 = __loadF64($l1 + 40);
__storeF64($l0 + 40, ($t11 + ($l5 * $l3)) + $t12);
$t13 = __loadF64($l1 + 32);
__storeF64($l0 + 32, $t13 + (($l7 * $l6) + ($l4 * $l3)));
}
}
