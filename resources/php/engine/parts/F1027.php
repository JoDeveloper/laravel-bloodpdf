<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1027 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1897::run($l3, $l1, $l2, 0);
$t0 = __loadI64($l3);
$l4 = $t0;
$t1 = __loadI64($l3 + 8);
__storeI64($l0 + 8, $t1);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
