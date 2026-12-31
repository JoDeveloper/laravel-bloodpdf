<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1163 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F109::run($l0, $l1, $l2);
__storeI64($l5 + 40, 0);
__storeI64($l5 + 32, 3);
__storeI32($l5 + 28, 0);
__storeI32($l5 + 24, 304987);
F89::run($l0, ($l5 + 24) & 0xFFFFFFFF);
F109::run($l0, $l3, $l4);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 5);
__storeI32($l5 + 4, 0);
__storeI32($l5, 307300);
F89::run($l0, $l5);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
