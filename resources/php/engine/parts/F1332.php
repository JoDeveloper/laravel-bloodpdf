<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1332 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (($l1 >> 11) & 9007199254740991);
$l5 = (namespace\__loadI64($l0 + 56));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B7; }
$l1 = $l1 & 2047;
$l6 = (namespace\__loadI32($l0 + 48));
$l7 = ($l4 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 64)) !== 0))) { goto B17; }
namespace\__store24($l3 + 8, 0, $l5, $l6);
F1340::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 90695905);
$l6 = (namespace\__loadI32($l3 + 8));
$l4 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 48, (namespace\__loadI64($l3 + 24)), $l4, $l6);
B17:
$l0 = ($l6 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l0 + 8));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
$l6 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B43; }
namespace\__store24($l3 + 8, 0, $l4, $l6);
F1341::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 90695905);
$l6 = (namespace\__loadI32($l3 + 8));
$l4 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0, (namespace\__loadI64($l3 + 24)), $l4, $l6);
B43:
namespace\__storeF32((($l6 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
B7:
namespace\f48(45347952, 1);
namespace\__trap();
B6:
namespace\f48(45347952, 0);
namespace\__trap();
}
}
