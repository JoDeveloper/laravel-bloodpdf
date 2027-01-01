<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2776 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 8, $l1);
F2778::run($l0, ($l2 + 8) & 0xFFFFFFFF, 1819047278, 0, 0, 4);
$t0 = __loadI64($l2 + 8);
$l1 = $t0;
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
