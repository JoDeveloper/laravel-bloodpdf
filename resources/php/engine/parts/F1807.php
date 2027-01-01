<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1807 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeF64($l7 + 56, $l6);
__storeF64($l7 + 48, $l5);
__storeF64($l7 + 40, $l4);
__storeF64($l7 + 32, $l3);
__storeF64($l7 + 24, $l2);
__storeF64($l7 + 16, $l1);
__storeI328($l7 + 8, 2);
F1853::run($l0, ($l7 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
