<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1563 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1694::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 1, 1);
$l2 = (namespace\__loadI32($l3 + 12));
$l4 = (namespace\__loadI64($l3 + 16));
$l5 = (namespace\__loadI64($l3 + 24));
namespace\__storeI32($l0, (namespace\__loadI32($l3 + 8)));
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI32($l0 + 4, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
