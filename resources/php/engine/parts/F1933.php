<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1933 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l14 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = ((($l7 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN))) ? $l7 : 64;
$l16 = ($l8 + 8) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l3 + -4) ? $v64 : namespace\__add64($l3, -4));
$l18 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l19 = ($l10 + 1) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l13 + 8));
$l21 = (namespace\__loadI64($l8));
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l15))) { goto B30; }
$l10 = (namespace\__loadI32($l12));
if ((($l10 === 0))) { goto B30; }
namespace\__storeI32($l12, ($l10 + 4294967295) & 0xFFFFFFFF);
$l7 = namespace\__add64(($l22 << (2 & 63)), $l6);
if (((($l17 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B30; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l10 = (namespace\f720($l1, $l2, $l7));
$l23 = (namespace\f720($l1, $l2, (\is_int($v64 = $l7 + 2) ? $v64 : namespace\__add64($l7, 2))));
$l7 = $l10 & 65535;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 1; }
$l10 = $l10 & 65535;
if ((($l10 >= 8))) { goto B29; }
$l10 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64((($l8 + $l10) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI64($l13 + 8));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { continue 1; }
F1929::run($l14, $l0, $l1, $l2, $l3, $l4, $l5, $l23, $l24, 0, $l19, $l11, $l12, $l13);
if ((((namespace\__loadI64($l14)) === 0))) { continue 1; }
$l24 = (namespace\__loadI64($l13 + 8));
if ((($l24 === $l25))) { continue 1; }
$l26 = (\is_int($v64 = $l24 - $l25) ? $v64 : namespace\__sub64($l24, $l25));
$l27 = (\is_int($v64 = $l25 - $l24) ? $v64 : namespace\__sub64($l25, $l24));
$l10 = ($l16 + $l10) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l7))) { continue 2; }
if ((!(($l25 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B77; }
if ((!(($l7 ^ \PHP_INT_MIN) < (7 ^ \PHP_INT_MIN)))) { goto B28; }
$l28 = (namespace\__loadI64($l10));
$l29 = (\is_int($v64 = $l28 + $l26) ? $v64 : namespace\__add64($l28, $l26));
if (((($l29 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B27; }
namespace\__storeI64($l10, $l29);
goto B76;
B77:
if ((((6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B26; }
$l28 = (namespace\__loadI64($l10));
if (((($l28 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B76; }
namespace\__storeI64($l10, (\is_int($v64 = $l28 - $l27) ? $v64 : namespace\__sub64($l28, $l27)));
B76:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
break;
}
B30:
$l7 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l10 = (int)(($l7 === 0));
$l22 = (namespace\__loadI64($l13 + 8));
if (((($l20 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B25; }
$l22 = $l7;
if (($l10)) { goto B22; }
goto B24;
B29:
namespace\f48(43030340, 66);
namespace\__trap();
B28:
namespace\f48(43030340, 119);
namespace\__trap();
B27:
namespace\f45(43030340, 118);
namespace\__trap();
B26:
namespace\f48(43030340, 127);
namespace\__trap();
B25:
if (($l10)) { goto B23; }
$l22 = namespace\__add64($l7, ((\is_int($v64 = $l22 - $l20) ? $v64 : namespace\__sub64($l22, $l20))));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B24; }
namespace\f45(43030340, 154);
namespace\__trap();
B24:
$__bloodpdfEngineG0 = ($l14 + 16) & 0xFFFFFFFF;
$s0 = $l22;
return $s0;
B23:
namespace\f45(43030340, 155);
namespace\__trap();
B22:
namespace\f45(43030340, 161);
namespace\__trap();
}
}
