<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1921 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__zero24($l5 + 8);
if ((($l3 <= (0.0)))) { goto B8; }
if ((($l4 <= (0.0)))) { goto B8; }
F1470::run(($l5 + 8) & 0xFFFFFFFF, $l1 + $l3, $l2);
F1924::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0.0, 1.5707963267948966);
F1924::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1.5707963267948966, 3.141592653589793);
F1924::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 3.141592653589793, 4.71238898038469);
F1924::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 4.71238898038469, 6.283185307179586);
F1472::run(($l5 + 8) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 8)));
goto B7;
B8:
namespace\__zero24($l0);
B7:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
