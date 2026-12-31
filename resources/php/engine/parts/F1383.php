<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1383 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI328($l5 + 8, ($l4 & 1) ? 4 : 5);
F1445::run($l0, $l1, $l2, ($l5 + 8) & 0xFFFFFFFF, $l3);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
