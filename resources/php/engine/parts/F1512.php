<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1512 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$t0 = __loadF64($l1);
$l3 = $t0;
$t1 = __loadF64($l1 + 8);
$l4 = $t1;
$t2 = __loadF64($l1 + 16);
$t3 = __loadF64($l2 + 24);
$l5 = $t3;
$t4 = __loadF64($l2 + 8);
$t5 = F152::run(0.0, ($t2 - $l5) - $t4);
$l6 = $t5;
$t6 = __loadF64($l1 + 24);
$t7 = __loadF64($l2);
$l7 = $t7;
$t8 = __loadF64($l2 + 16);
$t9 = F152::run(0.0, ($t6 - $l7) - $t8);
__storeF64($l0 + 24, $t9);
__storeF64($l0 + 16, $l6);
__storeF64($l0 + 8, $l4 + $l7);
__storeF64($l0, $l3 + $l5);
}
}
