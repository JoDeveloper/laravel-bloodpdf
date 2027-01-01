<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2313 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI32($l0);
$l4 = (namespace\__loadI64($l0 + 16));
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? $l0 : $t0;
$t2 = namespace\__loadI64($l0 + 8);
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2;
if ((($l4 !== $l2))) { goto B14; }
$l5 = 1;
if ((($l2 === 0))) { goto B13; }
if ((((namespace\f21($l6, $l1, ($l2 & 0xFFFFFFFF))) === 0))) { goto B13; }
B14:
if (((((namespace\f66($l0, 1233144)) & 1) === 0))) { goto B26; }
if ((!((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B12; }
if ((($l4 === 2))) { goto B32; }
$t11 = namespace\__loadI328S((($l6 + 2) & 0xFFFFFFFF));
if (((($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) <= namespace\__s32(4294967231)))) { goto B11; }
B32:
$l4 = (\is_int($v64 = $l4 + -2) ? $v64 : namespace\__add64($l4, -2));
$l6 = ($l6 + 2) & 0xFFFFFFFF;
B26:
namespace\__storeI64($l3 + 24, -5764607523034234880);
namespace\__storeI64($l3 + 16, $l2);
$l5 = 0;
namespace\__storeI32($l3 + 12, 0);
namespace\__storeI32($l3 + 8, $l1);
if (((((namespace\f66(($l3 + 8) & 0xFFFFFFFF, 1233144)) & 1) === 0))) { goto B47; }
if ((!((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B10; }
if ((($l2 === 2))) { goto B53; }
$t17 = namespace\__loadI328S((($l1 + 2) & 0xFFFFFFFF));
if (((($t17 >= 0x80000000 ? $t17 - 0x100000000 : $t17) <= namespace\__s32(4294967231)))) { goto B9; }
B53:
$l2 = (\is_int($v64 = $l2 + -2) ? $v64 : namespace\__add64($l2, -2));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
B47:
if ((($l4 !== $l2))) { goto B13; }
if (((((int)(($l4 === 0))) === 0))) { goto B65; }
$l5 = 1;
goto B13;
B65:
$l5 = (int)(((namespace\f21($l6, $l1, ($l4 & 0xFFFFFFFF))) === 0));
B13:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
B12:
namespace\f48(522694334, 13);
namespace\__trap();
B11:
namespace\f52(522694334, 13);
namespace\__trap();
B10:
namespace\f48(522694334, 28);
namespace\__trap();
B9:
namespace\f52(522694334, 28);
namespace\__trap();
}
}
