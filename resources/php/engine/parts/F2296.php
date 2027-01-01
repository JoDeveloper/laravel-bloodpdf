<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2296 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l11 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\__storeI64($l11 + 56, $l4);
namespace\__storeI64($l11 + 48, $l3);
namespace\__storeI32($l11 + 44, $l2);
namespace\__storeI32($l11 + 40, $l1);
$l12 = (namespace\__loadI64($l0 + 88));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B14; }
if (((((F835::run(((namespace\__loadI32($l0 + 80)) + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, ($l11 + 40) & 0xFFFFFFFF)) & 1) === 0))) { goto B14; }
if ((($l4 < 1))) { goto B13; }
namespace\f64(($l11 + 40) & 0xFFFFFFFF);
goto B13;
B14:
if ((!(((namespace\__loadI64($l0 + 8)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B28; }
F1694::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$l10 = 0;
goto B11;
B28:
$t8 = namespace\__loadI32($l0 + 80);
F837::run(($l11 + 8) & 0xFFFFFFFF, $l0, $t8, $l12, ($l11 + 40) & 0xFFFFFFFF, $l9);
$l13 = (namespace\__loadI32($l11 + 20));
if (((namespace\__loadI328U($l11 + 8)))) { goto B12; }
if ((($l4 < 1))) { goto B43; }
namespace\f64(($l11 + 40) & 0xFFFFFFFF);
B43:
$l10 = $l13;
B13:
$l4 = (namespace\__loadI64($l0 + 112));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B10; }
$l2 = (namespace\__loadI32($l0 + 104));
if ((((namespace\__loadI64($l0 + 120)) !== 0))) { goto B56; }
namespace\__store24($l11 + 8, 0, $l4, $l2);
F1304::run(($l11 + 8) & 0xFFFFFFFF, $l4, $l4, 1816380519);
$l2 = (namespace\__loadI32($l11 + 8));
$l4 = (namespace\__loadI64($l11 + 16));
namespace\__store24($l0 + 104, (namespace\__loadI64($l11 + 24)), $l4, $l2);
B56:
$l0 = ($l2 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 16)) < 1))) { goto B75; }
namespace\f64($l0);
B75:
namespace\__storeI64($l0 + 16, $l8);
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI32($l0, $l5);
goto B11;
B12:
$t23 = namespace\__loadI32($l11 + 16);
$t24 = namespace\__loadI64($l11 + 24);
$t25 = namespace\__loadI328U($l11 + 32);
$l10 = (F1695::run($l0, $t23, $l13, $t24, $t25, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8));
B11:
$__bloodpdfEngineG0 = ($l11 + 64) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
B10:
namespace\f48(908190259, 53);
namespace\__trap();
}
}
