<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2042 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 1097352;
$t0 = namespace\__loadI64($l1 + 176);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B11; }
$l7 = ((namespace\__loadI32($l1 + 168)) + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l7 + 8));
if (($l8)) { goto B15; }
$l4 = 0;
goto B11;
B15:
$l9 = $l8;
$l5 = (namespace\__loadI32($l7 + 4));
$l4 = (\is_int($v64 = $l9 + $l5) ? $v64 : namespace\__add64($l9, $l5));
$l2 = (namespace\__loadI64($l1 + 208));
$t7 = namespace\__loadI64($l1 + 200);
$l6 = (int)(($l2 < -6917529027641081856));
$l2 = ($l6) ? (((($l2 >> 56) & 255)) & 31) : $t7;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B25; }
$l4 = 0;
$l5 = 0;
$l6 = 1097352;
goto B11;
B25:
$t9 = namespace\__loadI32($l1 + 192);
$l6 = ($l6) ? (($l1 + 192) & 0xFFFFFFFF) : $t9;
$l1 = ($l6 + $l5) & 0xFFFFFFFF;
$t10 = namespace\__loadI328S($l1);
if (((($t10 >= 0x80000000 ? $t10 - 0x100000000 : $t10) <= namespace\__s32(4294967231)))) { goto B43; }
if ((($l4 === $l2))) { goto B50; }
$t13 = namespace\__loadI328S((($l6 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) <= namespace\__s32(4294967231)))) { goto B42; }
B50:
F642::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l9, 2393856555);
$l2 = (namespace\__loadI64($l3 + 24));
$l4 = (namespace\__loadI64($l3 + 16));
$l5 = (namespace\__loadI32($l3 + 12));
$l6 = (namespace\__loadI32($l3 + 8));
goto B10;
B43:
namespace\f52(1196928277, 41);
namespace\__trap();
B42:
namespace\f52(1196928277, 41);
namespace\__trap();
B11:
$l2 = 0;
B10:
namespace\__storeI32($l0, $l6);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
