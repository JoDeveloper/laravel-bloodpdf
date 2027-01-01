<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1138 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$t0 = __loadI32($l2 + 1952);
$t1 = __loadI64((($l2 + 1960) & 0xFFFFFFFF));
$t2 = __loadI3216U($l2 + 3012);
$t3 = __loadI328U($l2 + 3049);
$t4 = F1126::run($l1, $t0, $t1, $t2, $t3, 100.0);
$l3 = $t4;
$t5 = __loadF64($l2 + 2808);
$l4 = $t5;
$t6 = F117::run($l1, $l3, $l4);
$l5 = $t6;
$t7 = F118::run($l1, $l3, $l4);
$l6 = $t7;
$t8 = F1685::run($l1, $l3, $l4);
__storeF64($l0 + 24, $t8);
__storeF64($l0 + 16, -$l6);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l4);
}
}
