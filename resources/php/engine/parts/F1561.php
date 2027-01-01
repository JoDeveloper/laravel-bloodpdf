<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1561 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__zero24($l7 + 8);
if ((($l3 <= (0.0)))) { goto B12; }
if ((($l4 <= (0.0)))) { goto B12; }
$l5 = (namespace\f374($l5, 0.0, $l3 * (0.5)));
$l6 = (namespace\f374($l6, 0.0, $l4 * (0.5)));
if (((((int)(($l5 <= (1.0E-6)))) === 0))) { goto B11; }
if (((((int)(($l6 <= (1.0E-6)))) === 0))) { goto B11; }
F1300::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2);
$l3 = $l1 + $l3;
F1301::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l2);
$l4 = $l2 + $l4;
F1301::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l4);
F1301::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l4);
F1302::run(($l7 + 8) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 8)));
goto B10;
B12:
namespace\__zero24($l0);
goto B10;
B11:
$l8 = $l1 + $l5;
F1300::run(($l7 + 8) & 0xFFFFFFFF, $l8, $l2);
$l9 = $l1 + $l3;
$l3 = $l9 - $l5;
F1301::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l2);
$l10 = $l2 + $l6;
F1904::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l10, $l5, $l6, -1.5707963267948966, 0.0);
$l2 = $l2 + $l4;
$l4 = $l2 - $l6;
F1301::run(($l7 + 8) & 0xFFFFFFFF, $l9, $l4);
F1904::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, 0.0, 1.5707963267948966);
F1301::run(($l7 + 8) & 0xFFFFFFFF, $l8, $l2);
F1904::run(($l7 + 8) & 0xFFFFFFFF, $l8, $l4, $l5, $l6, 1.5707963267948966, 3.141592653589793);
F1301::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l10);
F1904::run(($l7 + 8) & 0xFFFFFFFF, $l8, $l10, $l5, $l6, 3.141592653589793, 4.71238898038469);
F1302::run(($l7 + 8) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 8)));
B10:
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
