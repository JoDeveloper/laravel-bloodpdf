<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1509 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$t0 = __loadF64($l1);
$l2 = $t0;
$t1 = F1550::run($l2);
$l3 = $t1;
$t2 = __loadF64($l1 + 8);
$l4 = $t2;
$t3 = F1550::run($l4);
$l5 = $t3;
$t4 = __loadF64($l1 + 16);
$t5 = F1550::run($l2 + $t4);
$l2 = $t5;
$t6 = __loadF64($l1 + 24);
$t7 = F1550::run($l4 + $t6);
$l4 = $t7;
$t8 = F152::run(0.0, $l2 - $l3);
$l2 = $t8;
$t9 = F152::run(0.0, $l4 - $l5);
__storeF64($l0 + 24, $t9);
__storeF64($l0 + 16, $l2);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l3);
}
}
