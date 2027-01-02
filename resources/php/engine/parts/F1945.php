<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1945 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__storeI64($l9 + 24, $l4);
namespace\__storeI32($l9 + 12, $l2);
namespace\__storeI64($l9 + 16, $l3);
$l2 = (int)(($l4 < -6917529027641081856));
$l10 = ($l2) ? (((($l4 >> 56) & 255)) & 31) : $l3;
$l11 = ($l10 & 0xFFFFFFFF);
namespace\__storeI32($l9 + 8, $l1);
$l12 = ($l2) ? (($l9 + 8) & 0xFFFFFFFF) : $l1;
$l13 = (namespace\__loadI64($l0 + 8));
$l3 = 1;
$l14 = (namespace\__loadI32($l0));
$l1 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B26; }
$l15 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$t4 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l15 < -6917529027641081856));
if ((((($l2) ? (((($l15 >> 56) & 255)) & 31) : $t4) !== $l10))) { goto B31; }
if ((($l10 === 0))) { goto B38; }
$t7 = namespace\__loadI32($l1);
if (((namespace\f21(($l2) ? $l1 : $t7, $l12, $l11)))) { goto B31; }
B38:
if ((($l4 < 1))) { goto B46; }
namespace\f64(($l9 + 8) & 0xFFFFFFFF);
B46:
$l1 = ($l14 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 16)) < 1))) { goto B51; }
namespace\f64($l1);
B51:
namespace\__storeI64($l1 + 16, $l8);
namespace\__storeI64($l1 + 8, $l7);
namespace\__storeI32($l1 + 4, $l6);
namespace\__storeI32($l1, $l5);
goto B25;
B31:
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
B26:
$l1 = (namespace\f69($l0, 24, 368105221));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l9 + 24)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l1, (namespace\__loadI64($l9 + 8)));
$l1 = (namespace\f69($l0, 24, 368105221));
namespace\__storeI64($l1 + 16, $l8);
namespace\__storeI64($l1 + 8, $l7);
namespace\__storeI32($l1 + 4, $l6);
namespace\__storeI32($l1, $l5);
B25:
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
}
}
