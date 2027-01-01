<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F98 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 24, -5764607523034234880);
__storeI64($l3 + 16, $l2);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l1);
F187::run($l0, ($l3 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
