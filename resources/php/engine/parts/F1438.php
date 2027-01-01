<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1438 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, $l3, 0, 59);
__storeI328($l3 + 55, 1);
$t0 = __loadF64($l1 + 216);
$l4 = $t0;
$t1 = F1445::run($l4);
__storeI64($l3 + 32, $t1);
$t2 = F1445::run($l2);
__storeI64($l3 + 40, $t2);
$t3 = __loadI32($l1 + 192);
$t4 = __loadI64($l1 + 200);
$l5 = $t4;
F1446::run($l3, $l0, (($l5 === 0)) ? 1298624 : $t3, $l5, $l4, $l2);
F661::run($l3);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
