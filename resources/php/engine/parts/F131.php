<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F131 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 3);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, 273660);
F89::run($l0, ($l2 + 24) & 0xFFFFFFFF);
F93::run($l0, $l1);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 6);
__storeI32($l2 + 4, 0);
__storeI32($l2, 307313);
F89::run($l0, $l2);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
