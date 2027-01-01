<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2339 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$t0 = F68::run($l0, 32, 1088152717);
$l2 = $t0;
$t1 = __loadI64($l1 + 24);
__storeI64($l2 + 24, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l2 + 16, $t2);
$t3 = __loadI64($l1 + 8);
__storeI64($l2 + 8, $t3);
$t4 = __loadI64($l1);
__storeI64($l2, $t4);
$t5 = __loadF64($l0 + 24);
$t6 = __loadF64($l1 + 8);
$t7 = __loadF64($l1 + 24);
$t8 = F152::run($t5, $t6 + $t7);
__storeF64($l0 + 24, $t8);
}
}
