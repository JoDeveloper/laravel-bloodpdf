<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2187 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI64($l1 + 176);
if (((($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = 0;
$l1 = 0;
$l5 = 1098293;
$l2 = 0;
goto B6;
B7:
$t2 = namespace\__loadI64($l1 + 224);
$l5 = (namespace\__loadI32((((namespace\__loadI32($l1 + 168)) + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B18; }
$l1 = ((namespace\__loadI32($l1 + 216)) + ((($l5 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l1)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l1 + 8)));
$l2 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 24, $l2);
if ((($l2 > 0))) { goto B34; }
if ((($l2 !== -5764607523034234880))) { goto B17; }
B34:
namespace\f115(($l3 + 8) & 0xFFFFFFFF);
$l2 = (namespace\__loadI64($l3 + 24));
goto B17;
B18:
$l2 = 0;
namespace\__storeI64($l3 + 12, 0);
namespace\__storeI32($l3 + 8, 1098293);
namespace\__storeI64($l3 + 20, 0);
namespace\__storeI32($l3 + 28, 0);
B17:
$l4 = (namespace\__loadI64($l3 + 16));
$l1 = (namespace\__loadI32($l3 + 12));
$l5 = (namespace\__loadI32($l3 + 8));
B6:
namespace\__storeI32($l0, $l5);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
