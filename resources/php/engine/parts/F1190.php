<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1190 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 112, 16384);
__storeI32($l6 + 120, 1024);
F1686::run(($l6 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, 0, ($l6 + 112) & 0xFFFFFFFF);
$l2 = ($l6 + 56) & 0xFFFFFFFF;
do {
$t0 = __loadI328U($l6 + 104);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
$t2 = __loadI32($l6 + 56);
$t3 = __loadI64($l6 + 64);
$t4 = __loadI64($l6 + 72);
F1193::run($t2, $t3, $t4);
F1687::run($l6, $l3, $l4, 1223264, 1223336, $l5, 0);
__storeI328($l6 + 48, 0);
$l2 = $l6;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l2, 56);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
}
}
