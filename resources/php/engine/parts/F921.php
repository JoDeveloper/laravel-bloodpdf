<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F921 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = __loadI64($l1 + 8);
$l2 = $t0;
__storeI64($l1 + 8, 0);
$t1 = __loadI32($l1);
$l3 = $t1;
__storeI32($l1, 0);
$t2 = __loadI64($l1 + 16);
$l4 = $t2;
__storeI64($l1 + 16, 0);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l2);
__storeI32($l0, $l3);
}
}
