<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F484 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 4, 0);
__storeI32($l3, 309776);
__storeI64($l3 + 12, 0);
__storeI32($l3 + 20, 0);
F596::run(($l3 + 24) & 0xFFFFFFFF, $l1, $l2, 0, $l3, 0, 0);
$t0 = __loadI328U($l2 + 276);
F597::run($l0, $t0, ($l3 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l3 + 592) & 0xFFFFFFFF;
}
}
