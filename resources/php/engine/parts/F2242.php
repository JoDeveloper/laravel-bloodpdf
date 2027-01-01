<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2242 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 5616) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U($l0);
$l3 = $t0;
__storeI328($l0, 0);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 2816) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 2800);
$l3 = ($l1 + 1472) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
$l3 = ($l2 + 4456) & 0xFFFFFFFF;
F625::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l2 + 8) & 0xFFFFFFFF, 128);
$l3 = ($l1 + 1600) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
$l3 = ($l2 + 4584) & 0xFFFFFFFF;
F625::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l2 + 8) & 0xFFFFFFFF, 128);
$l3 = ($l1 + 1728) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
$l3 = ($l2 + 4712) & 0xFFFFFFFF;
F625::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l2 + 8) & 0xFFFFFFFF, 128);
$l3 = ($l1 + 1856) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
$l3 = ($l2 + 4840) & 0xFFFFFFFF;
F625::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l2 + 8) & 0xFFFFFFFF, 128);
$l1 = ($l1 + 1984) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l1, 128);
__fill($__bloodpdfEngineM, $l1, 0, 128);
$l1 = ($l2 + 4968) & 0xFFFFFFFF;
F625::run($l1);
__copy($__bloodpdfEngineM, $l1, ($l2 + 8) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l2 + 15) & 0xFFFFFFFF, ($l2 + 2816) & 0xFFFFFFFF, 2800);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 2807);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 5616) & 0xFFFFFFFF;
}
}
