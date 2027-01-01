<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1928 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1344::run(($l5 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
if ((((namespace\__loadI64($l5 + 48)) !== 1))) { goto B15; }
$t2 = namespace\__loadI64($l5 + 56);
namespace\f20($l5, $t2, 0, 3, 0);
if ((((namespace\__loadI64($l5 + 8)) === 0))) { goto B21; }
namespace\f45(1318246139, 12);
namespace\__trap();
B21:
$l2 = (namespace\__loadI64($l5));
$l3 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B14; }
$t7 = namespace\__loadI64($l0 + 1480);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B13; }
$l2 = (namespace\__loadI64($l0 + 1576));
$l1 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1472)) + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l6 = $l1 >> (8 & 31);
$l3 = (\is_int($v64 = $l2 - $l6) ? $v64 : namespace\__sub64($l2, $l6));
$l2 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? 0 : $l3;
$l0 = ((namespace\__loadI32($l0 + 1568)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = ($l1 & 255);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B10; }
if ((($l2 === 0))) { goto B12; }
namespace\__storeI32($l5 + 120, (namespace\__loadI32($l0 + 24)));
namespace\__storeI64($l5 + 112, (namespace\__loadI64($l0 + 16)));
namespace\__storeI64($l5 + 104, (namespace\__loadI64($l0 + 8)));
namespace\__storeI64($l5 + 96, (namespace\__loadI64($l0)));
$l1 = (namespace\f74($l4, 28, 2636492279));
namespace\__storeI32($l1 + 24, (namespace\__loadI32($l5 + 120)));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l5 + 112)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l1, (namespace\__loadI64($l5 + 96)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l0 = ($l0 + 28) & 0xFFFFFFFF;
continue 1;
}
B15:
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B77; }
$l7 = (namespace\__loadI64($l1 + 16));
$t26 = namespace\__loadI64($l1 + 8);
$l6 = (int)(($l7 < -6917529027641081856));
$l7 = ($l6) ? (((($l7 >> 56) & 255)) & 31) : $t26;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
B77:
namespace\f48(1318246139, 38);
namespace\__trap();
B14:
namespace\f45(1318246139, 11);
namespace\__trap();
B13:
namespace\f48(1318246139, 8);
namespace\__trap();
B12:
namespace\f48(1318246139, 31);
namespace\__trap();
B11:
$t28 = namespace\__loadI32($l1);
$l1 = ($l6) ? $l1 : $t28;
if ((($l2 === $l7))) { goto B102; }
$t30 = namespace\__loadI328S((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t30 >= 0x80000000 ? $t30 - 0x100000000 : $t30) <= namespace\__s32(4294967231)))) { goto B9; }
B102:
if ((($l3 === $l7))) { goto B109; }
$t33 = namespace\__loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t33 >= 0x80000000 ? $t33 - 0x100000000 : $t33) <= namespace\__s32(4294967231)))) { goto B8; }
B109:
F685::run(($l5 + 24) & 0xFFFFFFFF, ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2)), 2636492279);
$l3 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 144, $l3);
namespace\__storeI64($l5 + 136, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l5 + 128, (namespace\__loadI64($l5 + 24)));
F1544::run(($l5 + 152) & 0xFFFFFFFF, $l0, ($l5 + 128) & 0xFFFFFFFF, 1, 1, 0);
if ((($l3 < 1))) { goto B125; }
namespace\f64(($l5 + 128) & 0xFFFFFFFF);
B125:
$l3 = (namespace\__loadI64($l5 + 160));
$l6 = (namespace\__loadI32($l5 + 152));
$l0 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B135; }
namespace\__storeI32($l5 + 88, (namespace\__loadI32($l0 + 24)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l0 + 16)));
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l0 + 8)));
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l0)));
$l1 = (namespace\f74($l4, 28, 2636492279));
namespace\__storeI32($l1 + 24, (namespace\__loadI32($l5 + 88)));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l5 + 80)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l1, (namespace\__loadI64($l5 + 64)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l0 = ($l0 + 28) & 0xFFFFFFFF;
continue 1;
}
B135:
if ((((namespace\__loadI64($l5 + 168)) === 0))) { goto B10; }
namespace\f85($l6);
B10:
$__bloodpdfEngineG0 = ($l5 + 176) & 0xFFFFFFFF;
return;
B9:
namespace\f52(1318246139, 38);
namespace\__trap();
B8:
namespace\f52(1318246139, 38);
namespace\__trap();
}
}
