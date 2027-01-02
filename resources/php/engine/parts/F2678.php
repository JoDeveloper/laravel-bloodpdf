<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2678 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ((int)(($l1 === 0))) | ((int)(($l3 < 1)));
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B17; }
if (($l8)) { goto B17; }
if ((((281474976710655 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B16; }
if ((!namespace\__ltu64($l5, ((\is_int($v64 = 281474976710656 - $l2) ? $v64 : namespace\__sub64(281474976710656, $l2)))))) { goto B16; }
$l9 = (\is_int($v64 = $l5 + $l2) ? $v64 : namespace\__add64($l5, $l2));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B17; }
$l10 = 0;
$l11 = 0;
if (((($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B31; }
$l12 = (\is_int($v64 = $l4 - $l1) ? $v64 : namespace\__sub64($l4, $l1));
if ((!namespace\__ltu64($l12, ((\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8)))))) { goto B31; }
if (((($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B17; }
if ((namespace\__ltu64(((\is_int($v64 = $l2 - $l12) ? $v64 : namespace\__sub64($l2, $l12))), $l5))) { goto B17; }
$l11 = 1;
$l10 = $l12;
B31:
F2679::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l9, $l6);
$l12 = (namespace\__loadI64($l7 + 56));
$l1 = (namespace\__loadI64($l7 + 48));
if ((($l11 === 0))) { goto B49; }
$l4 = (\is_int($v64 = $l1 + $l10) ? $v64 : namespace\__add64($l1, $l10));
if (((($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B15; }
B49:
$l2 = (\is_int($v64 = $l1 + $l2) ? $v64 : namespace\__add64($l1, $l2));
if (((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B14; }
F2680::run($l2, $l4, $l5);
$l8 = ((int)(($l1 === 0))) & ((int)(($l12 > -6917529027641081857)));
$l6 = ($l8) ? 0 : $l12;
$l3 = ($l8) ? 0 : $l9;
if ((($l12 < -6917529027641081856))) { goto B63; }
if ((((int)(((2147483647 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) | ((int)(($l6 > 2147483647))))) { goto B11; }
B63:
$l11 = ($l8) ? 1098283 : (($l1 & 0xFFFFFFFF));
$l13 = ($l8) ? 0 : ((((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF));
goto B10;
B17:
if ((($l2 !== 0))) { goto B74; }
F1008::run(($l7 + 8) & 0xFFFFFFFF, $l4, $l5, $l6);
$l6 = (namespace\__loadI64($l7 + 24));
$l3 = (namespace\__loadI64($l7 + 16));
$l13 = (namespace\__loadI32($l7 + 12));
$l11 = (namespace\__loadI32($l7 + 8));
goto B73;
B74:
if ((((281474976710655 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
if ((!namespace\__ltu64($l5, ((\is_int($v64 = 281474976710656 - $l2) ? $v64 : namespace\__sub64(281474976710656, $l2)))))) { goto B13; }
$l3 = (\is_int($v64 = $l5 + $l2) ? $v64 : namespace\__add64($l5, $l2));
if ((((23 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B92; }
$l5 = (F2681::run($l1, $l2, $l4, 0, ((($l3 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN))) ? $l3 : 8));
$l6 = 0;
$l12 = 0;
if (((($l3 ^ \PHP_INT_MIN) < (9 ^ \PHP_INT_MIN)))) { goto B100; }
$l6 = (F2681::run($l1, $l2, $l4, 8, namespace\__add64((((($l3 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN))) ? $l3 : 16), -8)));
if ((!(($l3 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B105; }
$l12 = 0;
goto B100;
B105:
$l12 = (F2681::run($l1, $l2, $l4, 16, (\is_int($v64 = $l3 + -16) ? $v64 : namespace\__add64($l3, -16))));
B100:
$l2 = (($l3 << (56 & 63)) | $l12) | (PHP_INT_MIN);
$l13 = ((int)(($l5 === 0))) & ((int)(namespace\__ltu64(-6917529027641081857, $l2)));
$l3 = ($l13) ? 0 : $l6;
if ((namespace\__ltu64($l2, -6917529027641081856))) { goto B117; }
if ((!(($l3 ^ \PHP_INT_MIN) < (2147483648 ^ \PHP_INT_MIN)))) { goto B11; }
B117:
$l6 = ($l13) ? 0 : $l2;
$l11 = ($l13) ? 1098283 : (($l5 & 0xFFFFFFFF));
$l13 = ($l13) ? 0 : ((((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF));
goto B73;
B92:
F2682::run(($l7 + 32) & 0xFFFFFFFF, $l3, $l6);
$l6 = (namespace\__loadI64($l7 + 40));
$l12 = (namespace\__loadI64($l7 + 32));
F2680::run($l12, $l1, $l2);
F2680::run((\is_int($v64 = $l12 + $l2) ? $v64 : namespace\__add64($l12, $l2)), $l4, $l5);
if ((($l6 < -6917529027641081856))) { goto B135; }
if ((((int)(((2147483647 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) | ((int)(($l6 > 2147483647))))) { goto B11; }
B135:
$l11 = ($l12 & 0xFFFFFFFF);
$l13 = 0;
B73:
if (($l8)) { goto B10; }
if (((((int)((($l1 & 7) === 0))) === 0))) { goto B12; }
F16::run(($l1 & 0xFFFFFFFF));
goto B10;
B16:
F24::run(7, $l6);
namespace\__trap();
B15:
namespace\f45(476116580, 99);
namespace\__trap();
B14:
namespace\f45(476116580, 105);
namespace\__trap();
B13:
F24::run(7, $l6);
namespace\__trap();
B12:
F24::run(19, 0);
B11:
namespace\__trap();
B10:
namespace\__storeI32($l0, $l11);
namespace\__storeI32($l0 + 4, $l13);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
