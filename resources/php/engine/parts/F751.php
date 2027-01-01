<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F751 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 8));
if (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B13; }
namespace\f454($l0, $l2);
goto B12;
B13:
namespace\f78(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)), 0, 4112080675);
$l5 = (namespace\__loadI32($l0));
$l6 = (namespace\__loadI64($l3 + 8));
$l7 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l0, 0);
$l8 = (namespace\__loadI64($l0 + 16));
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l3 + 256, 0);
namespace\__storeI32($l3 + 252, 0);
namespace\__storeI64($l3 + 264, $l7);
namespace\__storeI6432($l3 + 248, $l6);
namespace\__copy($__bloodpdfEngineM, ($l3 + 144) & 0xFFFFFFFF, $l2, 104);
$l9 = 1;
$l10 = $l5;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l6))) { goto B41; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, $l10, 104);
if ((($l8 !== 0))) { goto B47; }
F310::run(($l3 + 32) & 0xFFFFFFFF);
B47:
if ((($l1 !== $l6))) { goto B52; }
$l11 = $l9 & 255;
$l9 = 0;
if ((($l11 === 0))) { goto B52; }
namespace\f454(($l3 + 248) & 0xFFFFFFFF, $l2);
B52:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l10 = ($l10 + 104) & 0xFFFFFFFF;
namespace\f454(($l3 + 248) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
continue 1;
}
B41:
namespace\__storeI328($l3 + 136, $l9);
if (((($l9 & 255) !== 1))) { goto B68; }
F613::run(($l3 + 136) & 0xFFFFFFFF);
B68:
$l6 = (namespace\__loadI64(0 + 1299160));
$l1 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l1 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1)))) | ($l6 & -4294967296));
namespace\f154($l5, ($l5) ? ((($l8 === 0)) ? $l4 : 0) : $l4, $l8);
namespace\__storeI6432(0 + 1299160, $l6);
$t12 = namespace\__loadI32($l0);
$t13 = namespace\__loadI64($l0 + 8);
$t14 = namespace\__loadI64($l0 + 16);
namespace\f154($t12, $t13, $t14);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 264)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 256)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 248)));
B12:
$__bloodpdfEngineG0 = ($l3 + 272) & 0xFFFFFFFF;
}
}
