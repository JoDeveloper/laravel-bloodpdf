<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1702 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((((int)(($l1 === 0))) === 0))) { goto B23; }
namespace\f95($l0, 48);
goto B22;
B23:
$l3 = $l1;
if ((($l1 > -1))) { goto B30; }
if ((($l1 === (PHP_INT_MIN)))) { goto B21; }
$l3 = (\is_int($v64 = 0 - $l1) ? $v64 : namespace\__sub64(0, $l1));
B30:
if ((((4294967295 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B38; }
$l4 = (namespace\__divu((($l3 & 0xFFFFFFFF)), 1000));
goto B37;
B38:
$l4 = namespace\__divu64($l3, 1000);
B37:
$l5 = namespace\__sub64($l3, ((\is_int($v64 = $l4 * 1000) ? $v64 : namespace\__mul64($l4, 1000))));
if (((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B20; }
$l6 = ($l5 & 0xFFFFFFFF);
if ((((999999 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B50; }
$l3 = 0;
$l5 = 0;
if ((($l6 === 0))) { goto B55; }
$l7 = namespace\__remu($l6, 10);
$l3 = (($l7) ? ($l7 | 48) : 0);
$l8 = namespace\__remu((namespace\__divu($l6, 10)), 10);
if (($l7 | $l8)) { goto B61; }
$l9 = ((int)(($l7 !== 0)));
goto B60;
B61:
$l9 = ($l7) ? 2 : 1;
$l3 = ($l3 << (8 & 63)) | (($l8 | 48));
B60:
$l5 = ((((((namespace\__divu($l6, 100)) + 48) & 0xFFFFFFFF)) << (8 & 63)) | ($l3 << (16 & 63))) | 46;
$l3 = (\is_int($v64 = $l9 + 2) ? $v64 : namespace\__add64($l9, 2));
B55:
$l7 = ($l4 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((($l3 === 0))) { goto B19; }
$l8 = namespace\__divu($l7, 10);
$l5 = ($l5 << (8 & 63)) | (((((namespace\__mul32($l8, 4294967286)) + $l7) & 0xFFFFFFFF) | 48));
$l6 = (int)(($l7 > 9));
$l7 = $l8;
if (($l6)) { continue 1; }
break;
}
if ((($l1 > -1))) { goto B88; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((($l3 === 0))) { goto B18; }
$l5 = ($l5 << (8 & 63)) | 45;
B88:
F1700::run($l0, $l5);
$l4 = (\is_int($v64 = 8 - $l3) ? $v64 : namespace\__sub64(8, $l3));
if ((!(($l4 ^ \PHP_INT_MIN) < (9 ^ \PHP_INT_MIN)))) { goto B17; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l4 = (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B16; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B22; }
namespace\__storeI64($l0 + 8, $l4);
goto B22;
B50:
namespace\__storeI32($l2 + 24, 0);
namespace\__zero24($l2);
if ((($l4 === 0))) { goto B116; }
$l3 = 12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l4 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN)))) { goto B120; }
$l5 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B15; }
$l9 = namespace\__divu64($l4, 10);
namespace\__storeI328((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), (((namespace\__add64(((\is_int($v64 = $l9 * 246) ? $v64 : namespace\__mul64($l9, 246))), $l4)) & 0xFFFFFFFF)) | 48);
$l3 = $l5;
$l4 = $l9;
continue 1;
}
B120:
$l7 = ($l4 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B115; }
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
$l8 = namespace\__divu($l7, 10);
namespace\__storeI328((($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((((($l8 * 246) & 0xFFFFFFFF)) + $l7) & 0xFFFFFFFF) | 48);
$l3 = $l4;
$l7 = $l8;
continue 1;
}
B116:
namespace\__storeI328($l2 + 11, 48);
$l3 = 11;
B115:
if ((($l1 <= -1))) { goto B154; }
$l4 = $l3;
goto B153;
B154:
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B13; }
namespace\__storeI328((($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
B153:
if (($l6)) { goto B166; }
$l5 = -12;
goto B165;
B166:
namespace\__storeI328($l2 + 12, 46);
namespace\__storeI328($l2 + 13, ((namespace\__divu($l6, 100)) + 48) & 0xFFFFFFFF);
$l7 = namespace\__divu($l6, 10);
$l8 = namespace\__remu($l7, 10);
$l7 = ((namespace\__mul32($l7, 4294967286)) + $l6) & 0xFFFFFFFF;
if (($l8 | $l7)) { goto B174; }
$l5 = -14;
goto B165;
B174:
namespace\__storeI328($l2 + 14, $l8 | 48);
if (($l7)) { goto B184; }
$l5 = -15;
goto B165;
B184:
namespace\__storeI328($l2 + 15, $l7 | 48);
$l5 = -16;
B165:
namespace\f205($l0, ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, 16);
$l3 = (namespace\__loadI64($l0 + 8));
$l4 = namespace\__add64((namespace\__sub64($l3, ((\is_int($v64 = $l4 + $l5) ? $v64 : namespace\__add64($l4, $l5))))), -16);
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B12; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B22; }
namespace\__storeI64($l0 + 8, $l4);
B22:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B21:
namespace\f45(2138061954, 20);
namespace\__trap();
B20:
namespace\f45(2138061954, 40);
namespace\__trap();
B19:
namespace\f45(2138061954, 154);
namespace\__trap();
B18:
namespace\f45(2138061954, 184);
namespace\__trap();
B17:
namespace\f45(2138061954, 196);
namespace\__trap();
B16:
namespace\f45(2138061954, 193);
namespace\__trap();
B15:
namespace\f45(2138061954, 234);
namespace\__trap();
B14:
namespace\f45(2138061954, 266);
namespace\__trap();
B13:
namespace\f45(2138061954, 292);
namespace\__trap();
B12:
namespace\f45(2138061954, 397);
namespace\__trap();
}
}
