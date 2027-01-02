<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2189 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 24) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 136, $l3);
$l4 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 128, $l4);
namespace\__storeI32($l2 + 124, (namespace\__loadI32($l2 + 28)));
$l1 = (namespace\__loadI32($l2 + 24));
namespace\__storeI32($l2 + 120, $l1);
$l5 = (int)(($l3 < -6917529027641081856));
$l6 = ($l5) ? (($l2 + 120) & 0xFFFFFFFF) : $l1;
$l7 = ($l5) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if (((((int)(($l7 === 0))) === 0))) { goto B30; }
$l8 = 0;
goto B29;
B30:
$l8 = ((int)(((namespace\__loadI328U($l6)) === 43)));
B29:
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l8;
$l1 = ($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l4))) { goto B47; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l5 = (namespace\__loadI328U($l1));
$l10 = ($l1 + 1) & 0xFFFFFFFF;
$l1 = $l10;
if (((((($l5 + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { continue 1; }
break;
}
$l9 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((($l9 === $l8))) { goto B46; }
if (((($l5 & 255) === 46))) { goto B45; }
$l11 = $l9;
goto B44;
B47:
$l11 = $l9;
if (((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B44; }
B46:
$l4 = 0;
$l1 = 0;
$l5 = 1098293;
if ((($l3 < 1))) { goto B76; }
namespace\f64(($l2 + 120) & 0xFFFFFFFF);
$l4 = 0;
B76:
$l9 = 0;
goto B43;
B45:
$l11 = ((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l4;
$l12 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B91; }
if (((((((namespace\__loadI328U($l10)) + 4294967248) & 0xFFFFFFFF) & 255) <= 9))) { goto B90; }
$l11 = $l4;
B91:
$l9 = ((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l9;
goto B44;
B90:
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B44:
namespace\f67($l2, ($l2 + 120) & 0xFFFFFFFF, $l8, $l9);
namespace\__storeI64($l2 + 112, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l2 + 104, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l2 + 96, (namespace\__loadI64($l2)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B117; }
$l1 = (namespace\__loadI328U((($l6 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l3 < 1))) { goto B122; }
namespace\f64(($l2 + 120) & 0xFFFFFFFF);
B122:
if (((($l1 & 255) === 37))) { goto B116; }
goto B115;
B117:
if ((($l3 < 1))) { goto B115; }
namespace\f64(($l2 + 120) & 0xFFFFFFFF);
goto B115;
B116:
namespace\__storeI64($l2 + 76, 0);
namespace\__storeI32($l2 + 72, 1098293);
namespace\__storeI64($l2 + 84, 0);
namespace\__storeI32($l2 + 92, 0);
namespace\f184(($l2 + 96) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 112)) < 1))) { goto B141; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
B141:
namespace\f179(($l2 + 72) & 0xFFFFFFFF, 1091032, 1, 1807571641);
$l5 = ($l2 + 72) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l2 + 88));
$l4 = (namespace\__loadI64($l2 + 80));
$l1 = (namespace\__loadI32($l2 + 76));
goto B114;
B115:
namespace\__storeI64($l2 + 52, 0);
namespace\__storeI32($l2 + 48, 1098293);
namespace\__storeI64($l2 + 60, 0);
namespace\__storeI32($l2 + 68, 0);
namespace\f184(($l2 + 96) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 112)) < 1))) { goto B162; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
B162:
namespace\f179(($l2 + 48) & 0xFFFFFFFF, 1050217, 2, 1807571641);
$l5 = ($l2 + 48) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l2 + 64));
$l4 = (namespace\__loadI64($l2 + 56));
$l1 = (namespace\__loadI32($l2 + 52));
B114:
$l5 = (namespace\__loadI32($l5));
B43:
namespace\__storeI32($l0, $l5);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l9);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
}
}
