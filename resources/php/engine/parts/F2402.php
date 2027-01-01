<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2402 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineG0;
$l13 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
if (((F1398::run($l6)) & 1)) { goto B5; }
F2412::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, 0, $l12);
goto B4;
B5:
F2401::run(($l13 + 8) & 0xFFFFFFFF, $l6, $l9, $l10, $l11);
if ((((namespace\__loadI328U($l13 + 8)) === 0))) { goto B13; }
namespace\__storeI64($l13 + 56, (namespace\__loadI64($l13 + 32)));
namespace\__storeI64($l13 + 48, (namespace\__loadI64($l13 + 24)));
namespace\__storeI64($l13 + 40, (namespace\__loadI64($l13 + 16)));
F2412::run($l0, $l1, $l2, $l3, $l4, $l5, ($l13 + 40) & 0xFFFFFFFF, $l7, $l8, 1, $l12);
if ((((namespace\__loadI64($l13 + 56)) < 1))) { goto B4; }
namespace\f64(($l13 + 40) & 0xFFFFFFFF);
goto B4;
B13:
$t9 = F1655::run($l0, $l1, $l5, 1236272, $l12);
B4:
$__bloodpdfEngineG0 = ($l13 + 64) & 0xFFFFFFFF;
}
}
