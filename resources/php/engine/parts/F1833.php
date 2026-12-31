<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1833 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F93::run($l0, $l1);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 273414);
F89::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
