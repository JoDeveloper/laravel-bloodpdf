<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F822 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F547::run($l3, ($l1 + 488) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l3);
$l4 = $t0;
__storeI64($l0 + 8, 0);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
