<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2684 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B11; }
$l8 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l8));
if ((($l9 === 45))) { goto B20; }
if (((((($l9 + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B19; }
B20:
if ((namespace\__ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2))), 10))) { goto B14; }
$l7 = namespace\__add64($l2, (((int)(($l9 === 45)))));
$l9 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI328U($l9));
if (((((($l10 + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B14; }
$l11 = (namespace\__loadI64($l9));
$l11 = namespace\__shru64((namespace\__ctz64((((namespace\__add64($l11, 5063812098665367110)) | (namespace\__add64($l11, -3472328296227680304))) & -9187201950435737472))), 3);
$l7 = (\is_int($v64 = $l11 + $l7) ? $v64 : namespace\__add64($l11, $l7));
$l9 = (namespace\__loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l10 & 255) !== 48))) { goto B43; }
if ((($l11 !== 1))) { goto B14; }
B43:
if (((((F2690::run($l9, $l3)) & 1) === 0))) { goto B49; }
if (((($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B18; }
F642::run(($l6 + 8) & 0xFFFFFFFF, $l8, (\is_int($v64 = $l7 - $l2) ? $v64 : namespace\__sub64($l7, $l2)), 2248119431);
$l2 = (namespace\__loadI64($l6 + 8));
$l1 = (namespace\__loadI64($l6 + 16));
$l11 = (namespace\__loadI64($l6 + 24));
$l0 = (namespace\f74($l4, 56, 2248119431));
namespace\__storeI64($l0 + 24, $l11);
namespace\__storeI64($l0 + 16, $l1);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI328($l0, 2);
namespace\__storeI328($l5, $l9);
goto B11;
B49:
if (((($l9 & 255) !== 46))) { goto B14; }
$l11 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((namespace\__ltu64(((\is_int($v64 = $l1 - $l11) ? $v64 : namespace\__sub64($l1, $l11))), 17))) { goto B17; }
$l12 = (namespace\__loadI64((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l12 = ((namespace\__add64($l12, 5063812098665367110)) | (namespace\__add64($l12, -3472328296227680304))) & -9187201950435737472;
if ((($l12 === 0))) { goto B76; }
$l7 = namespace\__add64((namespace\__shru64((namespace\__ctz64($l12)), 3)), $l11);
goto B15;
B76:
$l13 = (\is_int($v64 = $l7 + 9) ? $v64 : namespace\__add64($l7, 9));
$l12 = (namespace\__loadI64((($l0 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l12 = ((namespace\__add64($l12, 5063812098665367110)) | (namespace\__add64($l12, -3472328296227680304))) & -9187201950435737472;
if ((($l12 === 0))) { goto B85; }
$l7 = namespace\__add64((namespace\__shru64((namespace\__ctz64($l12)), 3)), $l13);
goto B15;
B85:
$l7 = (F2691::run($l0, $l1, (\is_int($v64 = $l7 + 17) ? $v64 : namespace\__add64($l7, 17))));
goto B15;
B19:
$l11 = (\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2));
if ((($l9 !== 34))) { goto B100; }
if (((($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B100; }
$l12 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l11 = (F2623::run($l0, $l1, $l12));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B11; }
if ((((namespace\__loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 34))) { goto B11; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B16; }
F642::run(($l6 + 56) & 0xFFFFFFFF, ($l0 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l11 - $l12) ? $v64 : namespace\__sub64($l11, $l12)), 2248119431);
$l2 = (namespace\__loadI64($l6 + 56));
$l7 = (namespace\__loadI64($l6 + 64));
$l12 = (namespace\__loadI64($l6 + 72));
$l9 = (namespace\f74($l4, 56, 2248119431));
namespace\__storeI64($l9 + 24, $l12);
namespace\__storeI64($l9 + 16, $l7);
namespace\__storeI64($l9 + 8, $l2);
namespace\__storeI328($l9, 3);
$l9 = 0;
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B129; }
$l9 = (namespace\__loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
B129:
namespace\__storeI328($l5, $l9);
goto B11;
B100:
$l10 = ($l9 + 4294967194) & 0xFFFFFFFF;
if (((($l10 & 255) > 14))) { goto B11; }
if (((((1 << (($l10 & 255) & 63)) & 16385) === 0))) { goto B142; }
$l1 = ((int)(($l9 !== 116)));
$l12 = $l1 | 4;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B11; }
$t41 = namespace\__loadI32((($l0 + ((((\is_int($v64 = $l2 + $l1) ? $v64 : namespace\__add64($l2, $l1))) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = (int)(($l9 === 116));
if ((($t41 !== (($l9) ? 1702195828 : 1702063201)))) { goto B11; }
$l2 = (\is_int($v64 = $l12 + $l2) ? $v64 : namespace\__add64($l12, $l2));
$l0 = (namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((F2690::run($l0, $l3)) & 1) === 0))) { goto B11; }
$l4 = (namespace\f74($l4, 56, 2248119431));
namespace\__storeI328($l4 + 8, $l9);
namespace\__storeI328($l4, 1);
namespace\__storeI328($l5, $l0);
$l7 = $l2;
goto B11;
B142:
if ((($l9 !== 110))) { goto B11; }
if (((($l11 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN)))) { goto B11; }
if ((((namespace\__loadI32($l8)) !== 1819047278))) { goto B11; }
$l2 = (\is_int($v64 = $l2 + 4) ? $v64 : namespace\__add64($l2, 4));
$l0 = (namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((F2690::run($l0, $l3)) & 1) === 0))) { goto B11; }
$l9 = (namespace\f74($l4, 56, 2248119431));
namespace\__storeI328($l5, $l0);
namespace\__storeI328($l9, 0);
$l7 = $l2;
goto B11;
B18:
namespace\f48(1124059715, 81);
namespace\__trap();
B17:
$l7 = (F2691::run($l0, $l1, $l11));
goto B15;
B16:
namespace\f48(1124059715, 227);
namespace\__trap();
B15:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B14; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B14; }
$l9 = (namespace\__loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((F2690::run($l9, $l3)) & 1) === 0))) { goto B14; }
F642::run(($l6 + 32) & 0xFFFFFFFF, $l8, (\is_int($v64 = $l7 - $l2) ? $v64 : namespace\__sub64($l7, $l2)), 2248119431);
$l2 = (namespace\__loadI64($l6 + 32));
$l1 = (namespace\__loadI64($l6 + 40));
$l11 = (namespace\__loadI64($l6 + 48));
$l0 = (namespace\f74($l4, 56, 2248119431));
namespace\__storeI64($l0 + 24, $l11);
namespace\__storeI64($l0 + 16, $l1);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI328($l0, 2);
namespace\__storeI328($l5, $l9);
goto B11;
B14:
$l7 = (F2692::run($l0, $l1, $l2, $l3, $l4, $l5));
B11:
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
return $l7;
}
}
