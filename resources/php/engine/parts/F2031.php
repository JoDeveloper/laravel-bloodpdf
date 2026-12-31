<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2031 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2009::run($l3, $l2, 0);
$t0 = __loadI64($l3 + 8);
$l4 = $t0;
$t1 = __loadI64($l3);
$l5 = $t1;
F2010::run($l5, $l1, $l2);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
