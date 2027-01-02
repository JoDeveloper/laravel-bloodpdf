<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2698 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2682::run($l3, $l2, 0);
$l4 = (namespace\__loadI64($l3 + 8));
$l5 = (namespace\__loadI64($l3));
F2680::run($l5, $l1, $l2);
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
