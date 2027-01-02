<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F856 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l8 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__storeI64($l8 + 56, $l4);
namespace\__storeI64($l8 + 48, $l3);
namespace\__storeI32($l8 + 44, $l2);
namespace\__storeI32($l8 + 40, $l1);
$l9 = (namespace\__loadI64($l0 + 88));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B14; }
if (((((F857::run(((namespace\__loadI32($l0 + 80)) + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, ($l8 + 40) & 0xFFFFFFFF)) & 1) === 0))) { goto B14; }
if ((($l4 < 1))) { goto B13; }
namespace\f64(($l8 + 40) & 0xFFFFFFFF);
goto B13;
B14:
if ((!(((namespace\__loadI64($l0 + 8)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B28; }
F858::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = 0;
goto B11;
B28:
$t8 = namespace\__loadI32($l0 + 80);
F859::run(($l8 + 8) & 0xFFFFFFFF, $l0, $t8, $l9, ($l8 + 40) & 0xFFFFFFFF, $l6);
$l10 = (namespace\__loadI32($l8 + 20));
if (((namespace\__loadI328U($l8 + 8)))) { goto B12; }
if ((($l4 < 1))) { goto B43; }
namespace\f64(($l8 + 40) & 0xFFFFFFFF);
B43:
$l7 = $l10;
B13:
$l4 = (namespace\__loadI64($l0 + 112));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B10; }
$l2 = (namespace\__loadI32($l0 + 104));
if ((((namespace\__loadI64($l0 + 120)) !== 0))) { goto B56; }
namespace\__store24($l8 + 8, 0, $l4, $l2);
namespace\f579(($l8 + 8) & 0xFFFFFFFF, $l4, $l4, 1816380519);
$l2 = (namespace\__loadI32($l8 + 8));
$l4 = (namespace\__loadI64($l8 + 16));
namespace\__store24($l0 + 104, (namespace\__loadI64($l8 + 24)), $l4, $l2);
B56:
namespace\__storeI32((($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
goto B11;
B12:
$t21 = namespace\__loadI32($l8 + 16);
$t22 = namespace\__loadI64($l8 + 24);
$t23 = namespace\__loadI328U($l8 + 32);
$l7 = (F860::run($l0, $t21, $l10, $t22, $t23, $l1, $l2, $l3, $l4, $l5));
B11:
$__bloodpdfEngineG0 = ($l8 + 64) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
B10:
namespace\f48(908190259, 53);
namespace\__trap();
}
}
