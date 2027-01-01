<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1037 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((($l1 > 127))) { goto B21; }
namespace\__storeI328((namespace\f74($l0, 1, 3107494405)), $l1);
goto B20;
B21:
if ((($l1 > 2047))) { goto B32; }
F2733::run(($l2 + 8) & 0xFFFFFFFF, $l0, 2);
$l3 = (namespace\__loadI64($l2 + 8));
$l4 = (namespace\__loadI64($l0 + 8));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B31; }
namespace\f48(1553747202, 23);
namespace\__trap();
B32:
if ((($l1 > 1114111))) { goto B30; }
if (((($l1 & 2095104) === 55296))) { goto B30; }
if ((($l1 >= 65536))) { goto B28; }
F2733::run(($l2 + 40) & 0xFFFFFFFF, $l0, 3);
$l3 = (namespace\__loadI64($l2 + 40));
$l4 = (namespace\__loadI64($l0 + 8));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B29; }
namespace\f48(1553747202, 102);
namespace\__trap();
B31:
$l5 = ($l1 >> (6 & 31)) | 4294967232;
$l6 = (namespace\__loadI32($l0));
$l7 = (namespace\__loadI64($l2 + 16));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B66; }
namespace\__store24($l2 + 72, 0, $l4, $l6);
F1961::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
$l6 = (namespace\__loadI32($l2 + 72));
$l4 = (namespace\__loadI64($l2 + 80));
namespace\__store24($l0, (namespace\__loadI64($l2 + 88)), $l4, $l6);
B66:
namespace\__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B19; }
namespace\__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1 & 63) | 128);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\__storeI64($l0 + 8, $l7);
goto B20;
B30:
F2733::run(($l2 + 24) & 0xFFFFFFFF, $l0, 3);
$l3 = (namespace\__loadI64($l2 + 24));
$l4 = (namespace\__loadI64($l0 + 8));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B18; }
$l1 = (namespace\__loadI32($l0));
$l7 = (namespace\__loadI64($l2 + 32));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B106; }
namespace\__store24($l2 + 72, 0, $l4, $l1);
F1961::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
$l1 = (namespace\__loadI32($l2 + 72));
$l4 = (namespace\__loadI64($l2 + 80));
namespace\__store24($l0, (namespace\__loadI64($l2 + 88)), $l4, $l1);
B106:
namespace\__storeI328((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 239);
$l8 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B17; }
namespace\__storeI328((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 191);
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B16; }
namespace\__storeI328((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 189);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\__storeI64($l0 + 8, $l7);
goto B20;
B29:
$l5 = ($l1 >> (12 & 31)) | 4294967264;
$l6 = (namespace\__loadI32($l0));
$l7 = (namespace\__loadI64($l2 + 48));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B144; }
namespace\__store24($l2 + 72, 0, $l4, $l6);
F1961::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
$l6 = (namespace\__loadI32($l2 + 72));
$l4 = (namespace\__loadI64($l2 + 80));
namespace\__store24($l0, (namespace\__loadI64($l2 + 88)), $l4, $l6);
B144:
namespace\__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l8 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B15; }
namespace\__storeI328((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (6 & 31)) & 63) | 128);
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
namespace\__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1 & 63) | 128);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\__storeI64($l0 + 8, $l7);
goto B20;
B28:
F2733::run(($l2 + 56) & 0xFFFFFFFF, $l0, 4);
$l3 = (namespace\__loadI64($l2 + 56));
$l4 = (namespace\__loadI64($l0 + 8));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B13; }
$l5 = ($l1 >> (18 & 31)) | 4294967280;
$l6 = (namespace\__loadI32($l0));
$l7 = (namespace\__loadI64($l2 + 64));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B189; }
namespace\__store24($l2 + 72, 0, $l4, $l6);
F1961::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
$l6 = (namespace\__loadI32($l2 + 72));
$l4 = (namespace\__loadI64($l2 + 80));
namespace\__store24($l0, (namespace\__loadI64($l2 + 88)), $l4, $l6);
B189:
namespace\__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l8 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B12; }
namespace\__storeI328((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (12 & 31)) & 63) | 128);
$l8 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B11; }
namespace\__storeI328((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (6 & 31)) & 63) | 128);
$l3 = (\is_int($v64 = $l3 + 3) ? $v64 : namespace\__add64($l3, 3));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B10; }
namespace\__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1 & 63) | 128);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\__storeI64($l0 + 8, $l7);
B20:
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
B19:
namespace\f48(1553747202, 33);
namespace\__trap();
B18:
namespace\f48(1553747202, 68);
namespace\__trap();
B17:
namespace\f48(1553747202, 73);
namespace\__trap();
B16:
namespace\f48(1553747202, 80);
namespace\__trap();
B15:
namespace\f48(1553747202, 112);
namespace\__trap();
B14:
namespace\f48(1553747202, 126);
namespace\__trap();
B13:
namespace\f48(1553747202, 149);
namespace\__trap();
B12:
namespace\f48(1553747202, 159);
namespace\__trap();
B11:
namespace\f48(1553747202, 173);
namespace\__trap();
B10:
namespace\f48(1553747202, 187);
namespace\__trap();
}
}
