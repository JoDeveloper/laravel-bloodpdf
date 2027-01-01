<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2189 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI64($l0 + 88));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B7; }
if ((((namespace\__loadI32((((namespace\__loadI32($l0 + 80)) + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === $l1))) { goto B6; }
B7:
if ((!(((namespace\__loadI64($l0 + 8)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B17; }
F2191::run($l0, $l1, $l2, $l3);
goto B5;
B17:
$t7 = namespace\__loadI32($l0 + 80);
F536::run($l5, $l0, $t7, $l6, $l1, $l3);
$l7 = (namespace\__loadI32($l5 + 12));
if (((namespace\__loadI328U($l5)))) { goto B28; }
$l4 = $l7;
goto B6;
B28:
$t11 = namespace\__loadI32($l5 + 8);
$t12 = namespace\__loadI64($l5 + 16);
$t13 = namespace\__loadI328U($l5 + 24);
F2192::run($l0, $t11, $l7, $t12, $t13, $l1, $l2);
goto B5;
B6:
$t14 = namespace\__loadI64($l0 + 112);
if (((($l4 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B41; }
namespace\f48(908190259, 53);
namespace\__trap();
B41:
$l0 = ((namespace\__loadI32($l0 + 104)) + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 16)));
B5:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
