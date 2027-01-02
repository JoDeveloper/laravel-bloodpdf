<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2145 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (namespace\__loadI64($l0 + 4576));
$l9 = ($l0 + 3352) & 0xFFFFFFFF;
F597::run(($l7 + 8) & 0xFFFFFFFF, $l9, $l1);
$l10 = (namespace\__loadI64($l7 + 8));
if (((($l10 & 255) !== 1))) { goto B12; }
$l10 = (($l10 >> 32) & 4294967295);
$l11 = $l8;
goto B11;
B12:
$l12 = (namespace\f69(($l0 + 4568) & 0xFFFFFFFF, 24, 670308231));
namespace\__zero24($l12);
F264::run($l9, $l1, ($l8 & 0xFFFFFFFF));
$l11 = (namespace\__loadI64($l0 + 4576));
$l10 = $l8;
B11:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B31; }
F2146::run(($l7 + 24) & 0xFFFFFFFF, $l0);
namespace\__storeI32($l7 + 72, $l2);
namespace\__storeI328($l7 + 80, $l5 & 1);
namespace\__storeF64($l7 + 56, $l4);
namespace\__storeF64($l7 + 48, $l3);
namespace\__storeF64($l7 + 64, $l6);
namespace\__storeI328($l7 + 81, (namespace\__loadI328U($l0 + 5005)));
namespace\__storeI32($l7 + 76, (namespace\__loadI32($l0 + 4944)));
$l1 = (namespace\__loadI32($l0 + 4568));
if ((((namespace\__loadI64($l0 + 4584)) !== 0))) { goto B46; }
namespace\__store24($l7 + 88, 0, $l11, $l1);
F2147::run(($l7 + 88) & 0xFFFFFFFF, $l11, $l11);
$l1 = (namespace\__loadI32($l7 + 88));
$l8 = (namespace\__loadI64($l7 + 96));
namespace\__store24($l0 + 4568, (namespace\__loadI64($l7 + 104)), $l8, $l1);
B46:
$t14 = F247::run(($l1 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, 64, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t14, ($l7 + 24) & 0xFFFFFFFF, 64);
$__bloodpdfEngineG0 = ($l7 + 112) & 0xFFFFFFFF;
return;
B31:
namespace\f48(335154115, 30);
namespace\__trap();
}
}
