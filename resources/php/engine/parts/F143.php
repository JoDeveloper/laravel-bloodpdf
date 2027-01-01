<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F143 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$t0 = __loadF64($l1 + 2696);
$t1 = __loadI328U((($l1 + 2708) & 0xFFFFFFFF));
$t2 = F887::run($t0, $t1);
$l2 = $t2;
$t3 = __loadF64($l1 + 2712);
$t4 = __loadI328U((($l1 + 2724) & 0xFFFFFFFF));
$t5 = F887::run($t3, $t4);
$l3 = $t5;
$t6 = __loadF64($l1 + 2728);
$t7 = __loadI328U((($l1 + 2740) & 0xFFFFFFFF));
$t8 = F887::run($t6, $t7);
$l4 = $t8;
$t9 = __loadF64($l1 + 2744);
$t10 = __loadI328U((($l1 + 2756) & 0xFFFFFFFF));
$t11 = F887::run($t9, $t10);
__storeF64($l0 + 24, $t11);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l3);
__storeF64($l0, $l2);
}
}
