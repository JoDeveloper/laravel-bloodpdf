<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F768 {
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
F769::run($l0, $l1, $l2, $l3);
$l4 = 0;
goto B5;
B17:
$t7 = namespace\__loadI32($l0 + 80);
F536::run($l5, $l0, $t7, $l6, $l1, $l3);
$l7 = (namespace\__loadI32($l5 + 12));
if (((namespace\__loadI328U($l5)))) { goto B29; }
$l4 = $l7;
goto B6;
B29:
$t11 = namespace\__loadI32($l5 + 8);
$t12 = namespace\__loadI64($l5 + 16);
$t13 = namespace\__loadI328U($l5 + 24);
$l4 = (F770::run($l0, $t11, $l7, $t12, $t13, $l1, $l2));
goto B5;
B6:
$l3 = (namespace\__loadI64($l0 + 112));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B43; }
$l1 = (namespace\__loadI32($l0 + 104));
if ((((namespace\__loadI64($l0 + 120)) !== 0))) { goto B50; }
namespace\__store24($l5, 0, $l3, $l1);
F771::run($l5, $l3, $l3);
$l1 = (namespace\__loadI32($l5));
$l3 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l0 + 104, (namespace\__loadI64($l5 + 16)), $l3, $l1);
B50:
$l0 = ($l1 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t23 = namespace\__loadI32($l0);
$t24 = namespace\__loadI64($l0 + 8);
$t25 = namespace\__loadI64($l0 + 16);
F323::run($t23, $t24, $t25);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
goto B5;
B43:
namespace\f48(908190259, 53);
namespace\__trap();
B5:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return $l4;
}
}
