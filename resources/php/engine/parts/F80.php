<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F80 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F82::run($l3, $l1, $l2);
$t0 = __loadI64($l3 + 8);
$t1 = __loadI328U($l3);
$t2 = __loadI328U($l3 + 24);
$l2 = ((int)(($t1 === 1))) & ((int)(($t2 === 1)));
__storeI64($l0 + 8, ($l2) ? $t0 : 0);
__storeI64($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
