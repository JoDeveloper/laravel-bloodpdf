<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F992 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 56, 0);
__storeI64($l7 + 48, 0);
__storeI64($l7 + 40, 0);
F68::run($l7, 0, 0, 0, 104, 2349545625);
$t0 = __loadI64($l7 + 8);
$l8 = $t0;
$t1 = __loadI32($l7);
$l9 = $t1;
__copy($__bloodpdfEngineM, $l9, $l1, 104);
__storeI64($l7 + 32, $l8);
__storeI64($l7 + 24, 1);
__storeI32($l7 + 20, 0);
__storeI32($l7 + 16, $l9);
$t2 = __loadI32($l5);
$t3 = __loadI64($l5 + 8);
$l8 = $t3;
F993::run(($l7 + 40) & 0xFFFFFFFF, ($l7 + 16) & 0xFFFFFFFF, $l2, $l3, (($l8 === 0)) ? 437376 : $t2, $l8, 0);
F994::run($l0, ($l7 + 40) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6);
$t4 = __loadI32($l7 + 40);
$t5 = __loadI64($l7 + 48);
$t6 = __loadI64($l7 + 56);
F995::run($t4, $t5, $t6);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
