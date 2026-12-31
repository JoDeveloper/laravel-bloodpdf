<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F832 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 48);
__storeI64($l3 + 56, 1);
F838::run($l0, $l1, $l2, 1, ($l3 + 8) & 0xFFFFFFFF);
F513::run(($l3 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
