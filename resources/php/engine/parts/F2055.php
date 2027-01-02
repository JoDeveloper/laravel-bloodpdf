<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2055 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F2058::run($l10, $l0, $l1, $l2);
$l11 = (namespace\__loadI64($l10 + 8));
$l12 = (namespace\__loadI64($l10));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B12; }
$l13 = (namespace\__loadI64($l6));
$l14 = ((($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l13;
$l0 = ($l4 + (((($l13 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l13))) { goto B28; }
if (((namespace\__loadI3216U($l0)))) { goto B27; }
$l14 = $l13;
B28:
$l5 = ((($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l2;
$l15 = ((($l14 ^ \PHP_INT_MIN) < (16383 ^ \PHP_INT_MIN))) ? $l14 : 16383;
$l4 = ($l12 & 0xFFFFFFFF);
$l0 = ($l1 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l8 + 8));
$l13 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l13))) { goto B43; }
if ((($l12 === $l5))) { goto B24; }
$t10 = namespace\__loadI32($l0);
namespace\f128($l8, $t10);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
B43:
$t11 = namespace\__loadI64($l7);
if (((($l15 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B58; }
namespace\__storeI64($l7, (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)));
B58:
if ((!(($l12 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B23; }
namespace\__storeI32($l10 + 40, 65537);
namespace\__storeI6432($l10 + 24, $l15);
namespace\__storeI3216($l10 + 44, 257);
namespace\__storeI6432($l10 + 28, $l3);
namespace\__storeI32($l10 + 36, (((\is_int($v64 = $l11 - $l12) ? $v64 : namespace\__sub64($l11, $l12))) & 0xFFFFFFFF));
namespace\__storeI32($l10 + 32, $l16);
$l0 = (namespace\__loadI32((($l1 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeI32($l10 + 20, ((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < namespace\__s32(4294967295))) ? ($l0 & 1073741823) : $l0);
F1925::run($l9, ($l10 + 20) & 0xFFFFFFFF);
if ((((16383 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B12; }
namespace\__storeI64($l6, (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)));
goto B12;
B27:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
namespace\__storeI64($l6, $l13);
$l0 = ($l0 + 2) & 0xFFFFFFFF;
continue 1;
}
B24:
namespace\f48(1505498557, 52);
namespace\__trap();
B23:
namespace\f48(1505498557, 76);
namespace\__trap();
B12:
$__bloodpdfEngineG0 = ($l10 + 48) & 0xFFFFFFFF;
}
}
