<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1260 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeF64($l3 + 24, $l2);
__storeF64($l3 + 16, $l1);
__storeI328($l3 + 8, 0);
F1850::run($l0, ($l3 + 8) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
