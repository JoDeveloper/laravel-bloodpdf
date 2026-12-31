<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F650 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F89::run($l0, $l1);
F93::run($l0, $l2);
F88::run($l0, 32);
F93::run($l0, $l3);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 4);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, 273414);
F89::run($l0, ($l4 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
