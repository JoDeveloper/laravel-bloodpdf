<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F392 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 12, 0);
__storeI32($l3 + 8, 309776);
__storeI64($l3 + 20, 0);
__storeI32($l3 + 28, 0);
F558::run($l0, $l1, $l2, 0, ($l3 + 8) & 0xFFFFFFFF, 0, 1.0, 0);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
