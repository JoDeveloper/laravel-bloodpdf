<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1361 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l4 + 32, $l5);
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l3)));
if ((($l5 > 0))) { goto B12; }
if ((($l5 !== -5764607523034234880))) { goto B11; }
B12:
namespace\f115(($l4 + 16) & 0xFFFFFFFF);
B11:
namespace\__storeI328($l4 + 8, 0);
F1377::run($l0, $l1, $l2, ($l4 + 8) & 0xFFFFFFFF, 1245920);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
