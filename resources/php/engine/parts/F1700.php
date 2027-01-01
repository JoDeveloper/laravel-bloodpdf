<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1700 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$t0 = __loadF64($l0);
$t1 = __loadF64($l1);
$t2 = __loadF64($l0 + 24);
$l2 = $t2;
$t3 = __loadF64($l1 + 16);
$l3 = $t3;
$t4 = F152::run($t1, $l2 + $l3);
$t5 = F152::run($t0, $t4);
__storeF64($l0, $t5);
do {
$t6 = __loadI328U($l0 + 32);
$l4 = $t6;
$t7 = ($l4 !== 1);
if ($t7) { break 1; }
$t8 = __loadF64($l0 + 16);
__storeF64($l0 + 16, $l3 + $t8);
} while (false);
$t9 = __loadI328U($l1 + 32);
$l5 = $t9;
__storeI328($l0 + 32, $l5 & $l4);
$t10 = __loadF64($l1 + 24);
$l3 = $t10;
__storeF64($l0 + 24, ($l5) ? ($l2 + $l3) : $l3);
}
}
