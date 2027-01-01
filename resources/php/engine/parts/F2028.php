<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2028 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F2031::run($l10, $l0, $l1, $l2);
$l11 = (namespace\__loadI64($l10 + 8));
$l12 = (namespace\__loadI64($l10));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B11; }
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
$l4 = ($l12 & 0xFFFFFFFF);
$l0 = ($l1 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l8 + 8));
$l13 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l13))) { goto B42; }
if ((($l12 === $l5))) { goto B24; }
$t10 = namespace\__loadI32($l0);
namespace\f134($l8, $t10);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
B42:
$l13 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l13 === 0))) { goto B23; }
if ((!(((namespace\__loadI64($l7)) ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B60; }
namespace\__storeI64($l7, (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)));
B60:
if ((!(($l12 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B22; }
namespace\__storeI32($l10 + 40, 65537);
namespace\__storeI3216($l10 + 44, 257);
namespace\__storeI6432($l10 + 28, $l3);
namespace\__storeI32($l10 + 36, (((\is_int($v64 = $l11 - $l12) ? $v64 : namespace\__sub64($l11, $l12))) & 0xFFFFFFFF));
namespace\__storeI32($l10 + 32, $l15);
$l0 = (namespace\__loadI32((($l1 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeI32($l10 + 20, ((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < namespace\__s32(4294967295))) ? ($l0 & 1073741823) : $l0);
namespace\__storeI6432($l10 + 24, $l14);
F1905::run($l9, ($l10 + 20) & 0xFFFFFFFF);
namespace\__storeI64($l6, (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)));
goto B11;
B27:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
namespace\__storeI64($l6, $l13);
$l0 = ($l0 + 2) & 0xFFFFFFFF;
continue 1;
}
B24:
namespace\f48(1505498557, 43);
namespace\__trap();
B23:
namespace\f45(1505498557, 54);
namespace\__trap();
B22:
namespace\f48(1505498557, 67);
namespace\__trap();
B11:
$__bloodpdfEngineG0 = ($l10 + 48) & 0xFFFFFFFF;
}
}
