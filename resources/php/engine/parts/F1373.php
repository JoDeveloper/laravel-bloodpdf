<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1373 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__storeI328($l4 + 31, 0);
F958::run($l4, $l1, $l2, $l3, ($l4 + 31) & 0xFFFFFFFF);
$l3 = (namespace\__loadI32($l4 + 4));
$l5 = (namespace\__loadI64($l4 + 8));
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l4)));
namespace\__storeI64($l0 + 16, $l6);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI32($l0 + 4, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
