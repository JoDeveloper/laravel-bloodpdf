<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1893 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1895::run(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l3);
if (((namespace\__loadI328U($l6 + 24)))) { goto B8; }
$l7 = 0;
$l8 = 0;
goto B7;
B8:
namespace\__storeI64($l6 + 72, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l6 + 64, (namespace\__loadI64($l6 + 40)));
namespace\__storeI64($l6 + 56, (namespace\__loadI64($l6 + 32)));
$t5 = namespace\__loadF64($l1 + 264);
F1982::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, $l4, $l5, $t5);
$l8 = (namespace\__loadI64($l6 + 16));
$l7 = (namespace\__loadI64($l6 + 8));
if ((((namespace\__loadI64($l6 + 72)) <= 0))) { goto B7; }
namespace\f64(($l6 + 56) & 0xFFFFFFFF);
B7:
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
