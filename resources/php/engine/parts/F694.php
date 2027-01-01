<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F694 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l9 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__storeI64($l9 + 24, 0);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9 + 32, 0);
__storeI64($l9 + 40, 0);
F2038::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l9 + 32) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, $l8);
$__bloodpdfEngineG0 = ($l9 + 48) & 0xFFFFFFFF;
}
}
