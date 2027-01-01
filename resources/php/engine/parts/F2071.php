<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2071 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((($l1 < 0))) { goto B9; }
F185::run($l0, $l1);
goto B8;
B9:
$l3 = (\is_int($v64 = 0 - $l1) ? $v64 : namespace\__sub64(0, $l1));
if ((((99 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B15; }
if ((((9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B19; }
$l1 = $l3 << (1 & 63);
F2615::run($l0, 1087884, 20, $l1, (\is_int($v64 = $l1 + 2) ? $v64 : namespace\__add64($l1, 2)));
goto B8;
B19:
$l1 = (\is_int($v64 = $l1 * -3) ? $v64 : namespace\__mul64($l1, -3));
F2615::run($l0, 1087608, 270, (\is_int($v64 = $l1 + -30) ? $v64 : namespace\__add64($l1, -30)), (\is_int($v64 = $l1 + -27) ? $v64 : namespace\__add64($l1, -27)));
goto B8;
B15:
namespace\__storeI64($l2 + 88, 0);
$l1 = (F2616::run($l3));
if (((($l3 ^ \PHP_INT_MIN) < (100000000 ^ \PHP_INT_MIN)))) { goto B34; }
F2617::run(($l2 + 32) & 0xFFFFFFFF, $l3, $l1);
$l3 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 88, (($l3 >> 56) & 255));
$t6 = namespace\__loadI64($l2 + 32);
$t7 = $l3 << (8 & 63);
$l3 = $t6;
$l4 = $t7 | ((($l3 >> 56) & 255));
goto B33;
B34:
$l3 = namespace\__shru64((F2151::run(($l3 & 0xFFFFFFFF))), ((\is_int($v64 = $l1 * 56) ? $v64 : namespace\__mul64($l1, 56))));
$l4 = (($l3 >> 56) & 255);
B33:
namespace\__storeI64($l2 + 80, $l4);
namespace\__storeI64($l2 + 72, ($l3 << (8 & 63)) | 45);
F642::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1)), 2145488621);
$l1 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 64, $l1);
$l3 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 56, $l3);
$l5 = (namespace\__loadI32($l2 + 12));
namespace\__storeI32($l2 + 52, $l5);
$l6 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 48, $l6);
$l4 = (namespace\__loadI64($l0 + 16));
$t14 = namespace\__loadI64($l0 + 8);
if ((((int)(($l4 !== (PHP_INT_MIN)))) & ((int)((($l4 | $t14) !== 0))))) { goto B66; }
if ((namespace\__ltu64(-6917529027641081857, $l1))) { goto B66; }
namespace\__storeI64($l0 + 16, $l1);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI32($l0, $l6);
goto B8;
B66:
$l5 = (int)(($l1 < -6917529027641081856));
F469::run($l0, ($l5) ? (($l2 + 48) & 0xFFFFFFFF) : $l6, ($l5) ? (((($l1 >> 56) & 255)) & 31) : $l3, 2145488621);
if ((($l1 < 1))) { goto B8; }
if ((((namespace\__loadI64($l2 + 64)) < 1))) { goto B8; }
namespace\f64(($l2 + 48) & 0xFFFFFFFF);
B8:
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
