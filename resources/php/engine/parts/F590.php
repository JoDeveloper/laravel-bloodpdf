<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F590 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l8 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
$t0 = __loadI32($l5);
$t1 = __loadI64($l5 + 8);
$l9 = $t1;
F993::run(($l8 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, (($l9 === 0)) ? 437376 : $t0, $l9, 0);
F994::run($l0, ($l8 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6);
$t2 = __loadI32($l8 + 8);
$t3 = __loadI64($l8 + 16);
$t4 = __loadI64($l8 + 24);
F995::run($t2, $t3, $t4);
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
}
}
