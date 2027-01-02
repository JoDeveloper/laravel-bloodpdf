<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1902 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (F1901::run($l1, $l2));
$l2 = (namespace\__loadI64($l1 + 16));
$t2 = namespace\__loadI64($l1 + 8);
$l5 = (int)(($l2 < -6917529027641081856));
$l6 = ($l5) ? (((($l2 >> 56) & 255)) & 31) : $t2;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B14; }
$t4 = namespace\__loadI32($l1);
$l7 = ($l5) ? $l1 : $t4;
$l1 = ($l4 & 0xFFFFFFFF);
$l8 = ($l7 + $l1) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328S($l8));
$l5 = (int)((((($l9 + 4294967253) & 0xFFFFFFFF) & 253) === 0));
$l1 = ($l7 + (($l5 + $l1) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = $l5;
$l10 = (\is_int($v64 = $l4 + $l2) ? $v64 : namespace\__add64($l4, $l2));
$l11 = ((($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l10;
$l10 = (\is_int($v64 = $l4 - $l11) ? $v64 : namespace\__sub64($l4, $l11));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l10 + $l2) ? $v64 : namespace\__add64($l10, $l2))) === 0))) { goto B37; }
$l12 = (namespace\__loadI328U($l1));
if (((((($l12 + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B42; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l5 = 1;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
B42:
break;
}
if (((($l12 & 255) === 46))) { goto B54; }
$l11 = (\is_int($v64 = $l4 + $l2) ? $v64 : namespace\__add64($l4, $l2));
goto B37;
B54:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = namespace\__add64(((\is_int($v64 = $l4 + $l2) ? $v64 : namespace\__add64($l4, $l2))), 1);
$l12 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l12;
$l11 = $l2;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B37; }
$l12 = 1;
$l2 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l13 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if (((((($l13 + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { continue 1; }
break;
}
B37:
if (((($l5 & 1) === 0))) { goto B14; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B82; }
if (((((namespace\__loadI328U((($l7 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) | 32) !== 101))) { goto B82; }
$l10 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B88; }
$l10 = ((((namespace\__loadI328U((($l7 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967253) & 0xFFFFFFFF) & 253) ? $l10 : ((\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2)));
B88:
$l2 = (\is_int($v64 = $l6 - $l10) ? $v64 : namespace\__sub64($l6, $l10));
$l2 = ((($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? 0 : $l2;
$l1 = ($l7 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l11;
if ((($l2 === 0))) { goto B81; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l5 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l10 = $l11;
if (((((($l5 + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { continue 1; }
goto B81;
}
B82:
$l14 = $l11;
B81:
if (((($l14 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B118; }
if (((($l6 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B118; }
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) <= namespace\__s32(4294967231)))) { goto B117; }
if ((($l14 === $l6))) { goto B125; }
$t26 = namespace\__loadI328S((($l7 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t26 >= 0x80000000 ? $t26 - 0x100000000 : $t26) <= namespace\__s32(4294967231)))) { goto B116; }
B125:
namespace\__storeI64($l3 + 40, -5764607523034234880);
$l1 = 0;
namespace\__storeI32($l3 + 28, 0);
namespace\__storeI32($l3 + 24, $l8);
namespace\__storeI64($l3 + 32, (\is_int($v64 = $l14 - $l4) ? $v64 : namespace\__sub64($l14, $l4)));
F925::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 8)) !== 1))) { goto B13; }
$l2 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l0 + 16, $l14);
namespace\__storeI64($l0 + 8, $l2);
$l1 = 1;
goto B13;
B118:
namespace\f48(2099029273, 187);
namespace\__trap();
B117:
namespace\f52(2099029273, 187);
namespace\__trap();
B116:
namespace\f52(2099029273, 187);
namespace\__trap();
B14:
$l1 = 0;
B13:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
