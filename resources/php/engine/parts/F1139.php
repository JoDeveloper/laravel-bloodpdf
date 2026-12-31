<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1139 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$t0 = __loadI32($l2 + 1848);
$t1 = __loadI64((($l2 + 1856) & 0xFFFFFFFF));
$t2 = __loadI3216U($l2 + 2828);
$t3 = __loadI328U($l2 + 2865);
$t4 = F158::run($l1, $t0, $t1, $t2, $t3, 100.0);
$l3 = $t4;
$t5 = __loadF64($l2 + 2632);
$l4 = $t5;
$t6 = F235::run($l1, $l3, $l4);
$l5 = $t6;
$t7 = F236::run($l1, $l3, $l4);
$l6 = $t7;
$t8 = F1209::run($l1, $l3, $l4);
__storeF64($l0 + 24, $t8);
__storeF64($l0 + 16, -$l6);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l4);
}
}
