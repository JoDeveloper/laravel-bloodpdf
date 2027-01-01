<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F728 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 152));
$l5 = (namespace\__loadI64($l0 + 200));
$l6 = (namespace\__loadI64($l0 + 208));
$l7 = (namespace\__loadI64($l2 + 8));
$l8 = (namespace\__loadI64($l2 + 16));
$l9 = (namespace\f74(($l0 + 144) & 0xFFFFFFFF, 28, 776222275));
namespace\__storeI64($l9 + 20, 562949953421312);
namespace\__storeI64($l9 + 4, -1);
namespace\__storeI32($l9, $l1);
$l10 = (int)(($l8 < -6917529027641081856));
$l8 = ($l10) ? (((($l8 >> 56) & 255)) & 31) : $l7;
namespace\__storeI6432($l9 + 16, $l8);
namespace\__storeI6432($l9 + 12, (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l5);
$t6 = namespace\__loadI32($l2);
F534::run(($l0 + 192) & 0xFFFFFFFF, ($l10) ? $l2 : $t6, $l8, 776222275);
$l6 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B26; }
$l2 = (namespace\__loadI32($l0 + 144));
if ((((namespace\__loadI64($l0 + 160)) !== 0))) { goto B33; }
namespace\__store24($l3 + 8, 0, $l6, $l2);
F734::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l6, 776222275);
$l2 = (namespace\__loadI32($l3 + 8));
$l6 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 144, (namespace\__loadI64($l3 + 24)), $l6, $l2);
B33:
$l0 = ($l4 & 0xFFFFFFFF);
namespace\__storeI32((((($l2 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l0);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
B26:
namespace\f48(388111137, 27);
namespace\__trap();
}
}
