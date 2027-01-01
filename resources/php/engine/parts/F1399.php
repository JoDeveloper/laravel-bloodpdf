<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1399 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$t0 = __loadF64($l1);
$l3 = $t0;
$t1 = __loadF64($l1 + 8);
$l4 = $t1;
$l5 = $l2 + $l2;
$t2 = __loadF64($l1 + 16);
$t3 = F152::run(0.0, $l5 + $t2);
$l6 = $t3;
$t4 = __loadF64($l1 + 24);
$t5 = F152::run(0.0, $l5 + $t4);
__storeF64($l0 + 24, $t5);
__storeF64($l0 + 16, $l6);
__storeF64($l0 + 8, $l4 - $l2);
__storeF64($l0, $l3 - $l2);
}
}
