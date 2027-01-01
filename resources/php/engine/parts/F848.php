<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F848 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$t0 = F100::run($l0);
$l2 = $t0;
$t1 = F68::run(($l0 + 176) & 0xFFFFFFFF, 32, 3696236135);
$l0 = $t1;
__storeI32($l0 + 24, $l2);
$t2 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t2);
$t3 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t3);
$t4 = __loadI64($l1);
__storeI64($l0, $t4);
return $l2;
}
}
