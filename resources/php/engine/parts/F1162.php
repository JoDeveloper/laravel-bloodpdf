<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1162 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F103::run($l0, $l1);
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, 4);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, 307360);
F89::run($l0, ($l3 + 24) & 0xFFFFFFFF);
F94::run($l0, $l2);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 3);
__storeI32($l3 + 4, 0);
__storeI32($l3, 306691);
F89::run($l0, $l3);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
