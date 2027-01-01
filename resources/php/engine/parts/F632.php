<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F632 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 56, 0);
__storeI64($l3 + 48, 0);
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 24, 0);
F145::run($l0, $l1, ($l3 + 32) & 0xFFFFFFFF, $l2, 0, 0, 0, ($l3 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
