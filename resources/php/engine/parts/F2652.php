<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2652 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
if (((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B22; }
$l6 = (namespace\__loadI64($l1 + 16));
$l7 = (namespace\__loadI64($l1 + 8));
$l8 = (namespace\__loadI32($l1));
$l9 = (\is_int($v64 = $l5 + -2) ? $v64 : namespace\__add64($l5, -2));
if ((((3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B33; }
$t5 = ($l9 & 0xFFFFFFFF);
if ($t5 === 0) { goto B38; } elseif ($t5 === 1) { goto B33; } elseif ($t5 === 2) { goto B33; } elseif ($t5 === 3) { goto B37; } else { goto B38; }
B38:
$l9 = ((($l6 >> 56) & 255)) & 31;
$l10 = (int)(($l6 < -6917529027641081856));
$l11 = ($l10) ? $l9 : $l7;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B21; }
$l10 = ($l10) ? $l1 : $l8;
if ((((namespace\__loadI328U((($l10 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 116))) { goto B32; }
$l12 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B20; }
$l10 = (namespace\__loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$t11 = ($l10 + 4294967196) & 0xFFFFFFFF;
if ($t11 === 0) { goto B56; } elseif ($t11 === 1) { goto B32; } elseif ($t11 === 2) { goto B32; } elseif ($t11 === 3) { goto B32; } elseif ($t11 === 4) { goto B54; } else { goto B55; }
B56:
$l1 = (namespace\__loadI3216U($l0 + 628));
goto B11;
B55:
if ((($l10 !== 114))) { goto B32; }
$l1 = (namespace\__loadI3216U($l0 + 632));
goto B11;
B54:
$l1 = (namespace\__loadI3216U($l0 + 630));
goto B11;
B37:
$l9 = ((($l6 >> 56) & 255)) & 31;
$l10 = (int)(($l6 < -6917529027641081856));
$l11 = ($l10) ? $l9 : $l7;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B19; }
$l10 = ($l10) ? $l1 : $l8;
if ((((namespace\__loadI328U((($l10 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 99))) { goto B32; }
$l12 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B18; }
if ((((namespace\__loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 108))) { goto B32; }
$l12 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B17; }
if ((((namespace\__loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 97))) { goto B32; }
$l12 = (\is_int($v64 = $l2 + 3) ? $v64 : namespace\__add64($l2, 3));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B16; }
if ((((namespace\__loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 115))) { goto B32; }
$l12 = (\is_int($v64 = $l2 + 4) ? $v64 : namespace\__add64($l2, 4));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B15; }
if ((((namespace\__loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 115))) { goto B32; }
$l1 = (namespace\__loadI3216U($l0 + 636));
goto B11;
B33:
$l9 = ((($l6 >> 56) & 255)) & 31;
B32:
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B14; }
$l10 = (int)(($l6 < -6917529027641081856));
$l6 = ($l10) ? $l9 : $l7;
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B14; }
$l1 = ($l10) ? $l1 : $l8;
if ((($l2 === $l6))) { goto B122; }
$t35 = namespace\__loadI328S((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t35 >= 0x80000000 ? $t35 - 0x100000000 : $t35) <= namespace\__s32(4294967231)))) { goto B13; }
B122:
if ((($l3 === $l6))) { goto B129; }
$t38 = namespace\__loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t38 >= 0x80000000 ? $t38 - 0x100000000 : $t38) <= namespace\__s32(4294967231)))) { goto B12; }
B129:
namespace\__storeI64($l4 + 48, -5764607523034234880);
namespace\__storeI64($l4 + 40, $l5);
namespace\__storeI32($l4 + 36, 0);
$l1 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l4 + 32, $l1);
$l8 = ($l0 + 144) & 0xFFFFFFFF;
$l2 = (F334::run($l8, ($l4 + 32) & 0xFFFFFFFF));
if (((($l2 & 255) !== 1))) { goto B141; }
$l1 = (((($l2 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B11;
B141:
F710::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l5, 2504745795);
$l2 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 72, $l2);
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l4 + 8)));
$l1 = (F2378::run(($l0 + 392) & 0xFFFFFFFF, ($l0 + 416) & 0xFFFFFFFF, $l8, ($l4 + 56) & 0xFFFFFFFF));
if ((($l2 < 1))) { goto B11; }
namespace\f64(($l4 + 56) & 0xFFFFFFFF);
goto B11;
B22:
namespace\f45(1252372897, 1);
namespace\__trap();
B21:
namespace\f48(1252372897, 10);
namespace\__trap();
B20:
namespace\f48(1252372897, 18);
namespace\__trap();
B19:
namespace\f48(1252372897, 59);
namespace\__trap();
B18:
namespace\f48(1252372897, 64);
namespace\__trap();
B17:
namespace\f48(1252372897, 71);
namespace\__trap();
B16:
namespace\f48(1252372897, 78);
namespace\__trap();
B15:
namespace\f48(1252372897, 85);
namespace\__trap();
B14:
namespace\f48(1252372897, 96);
namespace\__trap();
B13:
namespace\f52(1252372897, 96);
namespace\__trap();
B12:
namespace\f52(1252372897, 96);
namespace\__trap();
B11:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}
