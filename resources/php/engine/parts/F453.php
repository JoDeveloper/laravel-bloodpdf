<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F453 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI64($l0 + 2928));
namespace\__storeI64($l1 + 24, $l2);
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l0 + 2920)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l0 + 2912)));
if ((($l2 > 0))) { goto B13; }
if ((($l2 !== -5764607523034234880))) { goto B12; }
B13:
namespace\f115(($l1 + 8) & 0xFFFFFFFF);
$l2 = (namespace\__loadI64($l1 + 24));
F603::run($l0, ($l1 + 8) & 0xFFFFFFFF);
if ((($l2 < 1))) { goto B11; }
namespace\f64(($l1 + 8) & 0xFFFFFFFF);
goto B11;
B12:
F603::run($l0, ($l1 + 8) & 0xFFFFFFFF);
B11:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
