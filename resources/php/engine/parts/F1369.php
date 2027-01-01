<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1369 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeF64($l3 + 24, $l2);
__storeF64($l3 + 16, $l2);
__storeF64($l3 + 8, $l2);
__storeF64($l3, $l2);
F1370::run($l0, $l1, $l3);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
