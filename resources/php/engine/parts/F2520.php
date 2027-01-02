<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2520 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__storeI64($l7 + 32, $l5);
namespace\__storeI64($l7 + 24, $l4);
namespace\__storeI32($l7 + 20, $l3);
namespace\__storeI32($l7 + 16, $l2);
$l8 = (F334::run($l0, ($l7 + 16) & 0xFFFFFFFF));
if (((($l8 & 255) !== 1))) { goto B12; }
$l4 = (($l8 >> 32) & 4294967295);
if ((($l5 < 1))) { goto B18; }
namespace\f64(($l7 + 16) & 0xFFFFFFFF);
B18:
$l5 = (namespace\__loadI64($l1 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B23; }
$l2 = ($l4 & 0xFFFFFFFF);
$l3 = (namespace\__loadI32($l1));
if ((((namespace\__loadI64($l1 + 16)) !== 0))) { goto B31; }
namespace\__store24($l7 + 40, 0, $l5, $l3);
F2521::run(($l7 + 40) & 0xFFFFFFFF, $l5, $l5);
$l3 = (namespace\__loadI32($l7 + 40));
$l5 = (namespace\__loadI64($l7 + 48));
namespace\__store24($l1, (namespace\__loadI64($l7 + 56)), $l5, $l3);
B31:
F959::run(($l3 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6);
goto B11;
B23:
namespace\f48(1080536743, 6);
namespace\__trap();
B12:
$l9 = (namespace\__loadI32($l1 + 8));
namespace\f70($l7, 0, 0, 0, 4, 2161073487);
$l8 = (namespace\__loadI64($l7 + 8));
$l10 = (namespace\__loadI32($l7));
namespace\__storeI32($l10, $l6);
$l1 = (namespace\f69($l1, 24, 2161073487));
namespace\__store24($l1, $l8, 1, $l10);
F338::run($l0, $l2, $l3, $l4, $l5, $l9);
B11:
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
