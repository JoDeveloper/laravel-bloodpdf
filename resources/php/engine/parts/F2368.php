<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2368 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l4 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 352) & 0xFFFFFFFF, 0, 160);
namespace\__fill($__bloodpdfEngineM, $l4, 48, 352);
$l5 = 0;
if ((($l3 < 0))) { goto B21; }
$l5 = (($l3 >> 5) & 576460752303423487);
$l6 = ((($l4 + 352) & 0xFFFFFFFF) + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = $l3 & 31;
$l7 = ($l2 & 4294967295) << ($l3 & 63);
namespace\__storeI6432($l6, $l7);
$l8 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l2 = namespace\__add64(((($l7 >> 32) & 4294967295)), (((($l2 >> 32) & 4294967295)) << ($l3 & 63)));
$l9 = ($l2 & 0xFFFFFFFF);
namespace\__storeI32((((($l4 + 352) & 0xFFFFFFFF) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
if (((($l2 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN)))) { goto B34; }
namespace\__storeI6432((($l6 + 8) & 0xFFFFFFFF), (($l2 >> 32) & 4294967295));
$l2 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
goto B33;
B34:
$l2 = ($l9) ? ((\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2))) : $l8;
B33:
$l2 = (F2673::run(($l4 + 352) & 0xFFFFFFFF, $l2, $l4));
if (((($l1 & 1) === 0))) { goto B45; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if ((!(($l2 ^ \PHP_INT_MIN) < (352 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\__storeI328((($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
B45:
F2674::run($l0, $l4, $l2, 320);
goto B18;
B21:
if ((($l2 === 0))) { goto B58; }
namespace\__storeI6432($l4 + 352, $l2);
$l7 = 1;
if (((($l2 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN)))) { goto B63; }
namespace\__storeI6432($l4 + 356, (($l2 >> 32) & 4294967295));
$l7 = 2;
B63:
$l7 = (F2675::run(($l4 + 352) & 0xFFFFFFFF, $l7, 625, 0));
if ((($l7 === 0))) { goto B58; }
if ((((40 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B56; }
$l6 = ((($l4 + 352) & 0xFFFFFFFF) + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32((($l6 + 4294967292) & 0xFFFFFFFF))) >> (28 & 31);
if ((($l10 === 0))) { goto B75; }
if ((($l7 === 40))) { goto B57; }
namespace\__storeI32($l6, $l10);
B75:
$l2 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l2 & 0xFFFFFFFF);
if ((((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B91; }
$l9 = 0;
$l2 = 0;
$t14 = $l6;
if ($t14 === 0) { goto B86; } elseif ($t14 === 1) { goto B90; } else { goto B86; }
B91:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l9 = (namespace\__loadI32((((((($l6 << (2 & 31)) & 0xFFFFFFFF) + (($l4 + 352) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF))) >> (28 & 31);
B90:
$l6 = ((($l4 + 352) & 0xFFFFFFFF) + (((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l6, (((namespace\__loadI32($l6)) << (4 & 31)) & 0xFFFFFFFF) | $l9);
continue 1;
}
B86:
$l5 = namespace\__add64($l7, (((int)(($l10 !== 0)))));
B58:
$l2 = 0;
$l8 = (\is_int($v64 = 0 - $l3) ? $v64 : namespace\__sub64(0, $l3));
$l11 = 1;
$l3 = $l3 ^ -1;
$l7 = (($l3 >> 5) & 576460752303423487);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B114; }
$l11 = (int)((((namespace\__loadI32((((($l4 + 352) & 0xFFFFFFFF) + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & ((1 << ((($l3 & 0xFFFFFFFF)) & 31)) & 0xFFFFFFFF)) === 0));
B114:
$l7 = (($l8 >> 5) & 576460752303423487);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B19; }
$l12 = ($l7 & 0xFFFFFFFF);
$l13 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l3 = namespace\__add64((((($l7 ^ \PHP_INT_MIN) < (40 ^ \PHP_INT_MIN))) ? $l7 : 40), -40);
$l10 = (($l8 & 0xFFFFFFFF)) & 31;
$l14 = (32 - $l10) & 0xFFFFFFFF;
$l6 = ($l4 + 352) & 0xFFFFFFFF;
$l2 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l2))) { goto B135; }
$l6 = ((((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) - (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (($l4 + 352) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l7 - $l5) ? $v64 : namespace\__sub64($l7, $l5));
$l2 = namespace\__add64(((\is_int($v64 = $l5 - $l7) ? $v64 : namespace\__sub64($l5, $l7))), 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 1))) { goto B143; }
$l2 = 0;
goto B19;
B143:
if ((!((-41 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B149; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l9 = (namespace\__loadI32($l6));
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
if ((($l9 === 0))) { continue 1; }
goto B19;
B149:
break;
}
namespace\f48(1925663791, 68);
namespace\__trap();
B135:
$l9 = 0;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B167; }
if ((($l10 === 0))) { goto B167; }
if ((!(($l2 ^ \PHP_INT_MIN) < (40 ^ \PHP_INT_MIN)))) { goto B166; }
$l9 = ((namespace\__loadI32((((($l6 + $l13) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF))) << ($l14 & 31)) & 0xFFFFFFFF;
B167:
if ((($l3 === 0))) { goto B132; }
namespace\__storeI32($l6, ((namespace\__loadI32((($l6 + $l13) & 0xFFFFFFFF))) >> ($l10 & 31)) | $l9);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
B166:
break;
}
namespace\f48(1925663791, 34);
namespace\__trap();
B132:
namespace\f48(1925663791, 51);
namespace\__trap();
B57:
namespace\f48(1255856699, 38);
namespace\__trap();
B56:
namespace\f48(1255856699, 25);
namespace\__trap();
B20:
namespace\f48(1931710791, 104);
namespace\__trap();
B19:
if (($l11)) { goto B203; }
$l2 = (F2675::run(($l4 + 352) & 0xFFFFFFFF, $l2, 1, 1));
B203:
$l2 = (F2673::run(($l4 + 352) & 0xFFFFFFFF, $l2, $l4));
$l5 = ((($l2 ^ \PHP_INT_MIN) < (315 ^ \PHP_INT_MIN))) ? $l2 : 315;
$l2 = (\is_int($v64 = $l5 + -316) ? $v64 : namespace\__add64($l5, -316));
$l6 = ((((($l5 & 0xFFFFFFFF)) + $l4) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l3 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B217; }
if ((!namespace\__ltu64(((\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1))), 352))) { goto B216; }
$l9 = ($l6 + 1) & 0xFFFFFFFF;
namespace\__storeI328($l6, (namespace\__loadI328U($l9)));
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l6 = $l9;
continue 1;
}
B217:
namespace\__storeI328($l4 + 315, 46);
$l3 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = ($l4 + 319) & 0xFFFFFFFF;
$l2 = 321;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if ((!(($l2 ^ \PHP_INT_MIN) < (317 ^ \PHP_INT_MIN)))) { goto B240; }
$l2 = 315;
goto B237;
B240:
$l9 = (namespace\__loadI328U($l6));
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
if ((($l9 === 48))) { continue 1; }
break;
}
B237:
if (((($l1 & 1) === 0))) { goto B255; }
$l3 = (\is_int($v64 = $l5 + -2) ? $v64 : namespace\__add64($l5, -2));
if ((!(($l3 ^ \PHP_INT_MIN) < (352 ^ \PHP_INT_MIN)))) { goto B215; }
namespace\__storeI328((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
B255:
F2674::run($l0, $l4, $l3, $l2);
goto B18;
B216:
namespace\f48(1931710791, 262);
namespace\__trap();
B215:
namespace\f48(1931710791, 336);
namespace\__trap();
B18:
$__bloodpdfEngineG0 = ($l4 + 512) & 0xFFFFFFFF;
}
}
