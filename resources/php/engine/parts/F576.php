<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F576 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l4 === 0))) { goto B7; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
F614::run($l0, ($l3 + 8) & 0xFFFFFFFF, $l2);
B7:
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
