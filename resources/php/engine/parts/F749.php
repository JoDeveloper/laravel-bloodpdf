<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F749 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l4 = ($__bloodpdfEngineG0 - 1200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (($l3 & 1)) { goto B68; }
if ((($l6 === 0))) { goto B68; }
$t4 = namespace\__loadI32($l2);
$l7 = ((((($l6 & 0xFFFFFFFF)) + ((($l5 < -6917529027641081856)) ? $l2 : $t4)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B68; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
goto B67;
}
B68:
$l8 = 0;
B67:
if (((namespace\__loadI328U($l1 + 852)))) { goto B91; }
if (($l3 & 1)) { goto B95; }
if (((($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B91; }
B95:
namespace\__storeI328($l1 + 852, 1);
if (((($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B91; }
$t13 = namespace\__loadI32($l2);
$l7 = (($l5 < -6917529027641081856)) ? $l2 : $t13;
if ((((namespace\__loadI328U($l7)) !== 239))) { goto B91; }
if ((((namespace\__loadI328U((($l7 + 1) & 0xFFFFFFFF))) !== 187))) { goto B91; }
if ((((namespace\__loadI328U((($l7 + 2) & 0xFFFFFFFF))) !== 191))) { goto B91; }
namespace\__storeI64($l1 + 808, 3);
B91:
$l10 = ($l0 + 24) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l6 + -2) ? $v64 : namespace\__add64($l6, -2));
$l12 = (\is_int($v64 = $l6 + -32) ? $v64 : namespace\__add64($l6, -32));
$l13 = ($l1 + 560) & 0xFFFFFFFF;
$l14 = ($l1 + 680) & 0xFFFFFFFF;
$l15 = ($l1 + 536) & 0xFFFFFFFF;
$l16 = ($l1 + 72) & 0xFFFFFFFF;
$l17 = ($l1 + 24) & 0xFFFFFFFF;
$l18 = ($l1 + 48) & 0xFFFFFFFF;
$l19 = ($l1 + 512) & 0xFFFFFFFF;
$l20 = ($l1 + 344) & 0xFFFFFFFF;
$l21 = ($l1 + 368) & 0xFFFFFFFF;
$l22 = ($l1 + 784) & 0xFFFFFFFF;
$l23 = ($l1 + 628) & 0xFFFFFFFF;
$l24 = ($l1 + 632) & 0xFFFFFFFF;
$t20 = namespace\__loadI32($l2);
$l25 = (($l5 < -6917529027641081856)) ? $l2 : $t20;
$l26 = ($l25 + 2) & 0xFFFFFFFF;
$l27 = ($l25 + 1) & 0xFFFFFFFF;
$l28 = ($l25 + 11) & 0xFFFFFFFF;
$l29 = ((((($l6 & 0xFFFFFFFF)) + $l25) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l30 = (($l4 + 1152) & 0xFFFFFFFF) | 4;
$l31 = (($l4 + 1176) & 0xFFFFFFFF) | 4;
$l32 = (($l4 + 960) & 0xFFFFFFFF) | 4;
$l33 = (namespace\__loadI64($l1 + 808));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B160; }
$l6 = $l33;
goto B159;
B160:
$l34 = ($l33 & 0xFFFFFFFF);
$l7 = ($l25 + $l34) & 0xFFFFFFFF;
$l35 = 0;
$l5 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l5))) { goto B173; }
$l5 = $l6;
goto B170;
B173:
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l9 === 38))) { goto B180; }
if ((($l9 === 60))) { goto B170; }
goto B179;
B180:
$l35 = 1;
B179:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B170:
if ((!(($l33 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B197; }
$l36 = $l3 & 1;
if (($l36)) { goto B202; }
if ((($l5 === $l6))) { goto B201; }
B202:
$l7 = (namespace\__loadI328U($l1 + 642));
$l37 = $l5;
goto B200;
B201:
$l37 = $l6;
if (((($l35 & 1) === 0))) { goto B215; }
$l38 = (namespace\__ltu64(((\is_int($v64 = $l33 + 32) ? $v64 : namespace\__add64($l33, 32))), $l6)) ? $l12 : $l33;
$l7 = $l29;
$l37 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l38 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B221; }
$l37 = (\is_int($v64 = $l37 + -1) ? $v64 : namespace\__add64($l37, -1));
$l39 = (namespace\__loadI328U($l7));
$l9 = ($l39 + 4294967287) & 0xFFFFFFFF;
if ((($l9 > 29))) { goto B227; }
if ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B221; }
if ((($l9 === 29))) { goto B215; }
B227:
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l39 !== 59))) { continue 1; }
break;
}
B221:
$l37 = $l6;
B215:
$l7 = (namespace\__loadI328U($l1 + 642));
if ((!(($l33 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B200; }
if (((($l7 & 1) === 0))) { goto B200; }
$l38 = (\is_int($v64 = $l37 + -1) ? $v64 : namespace\__add64($l37, -1));
$l37 = (((namespace\__loadI328U((($l25 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 13)) ? $l38 : $l37;
$l7 = 1;
B200:
if ((!(($l33 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B257; }
if (((($l7 & 1) === 0))) { goto B257; }
namespace\__storeI328($l1 + 642, 0);
$l7 = (namespace\__loadI328U((($l25 + $l34) & 0xFFFFFFFF)));
if ((($l7 !== 13))) { goto B264; }
$l38 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
if (((($l38 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B263; }
$l33 = $l38;
goto B257;
B264:
$l33 = namespace\__add64($l33, (((int)(($l7 === 10)))));
goto B257;
B263:
$l33 = (((namespace\__loadI328U((($l25 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 10)) ? ((\is_int($v64 = $l33 + 2) ? $v64 : namespace\__add64($l33, 2))) : $l38;
B257:
if ((!(($l33 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B281; }
F2640::run($l1, $l2, $l33, $l37, $l35);
B281:
if (($l36)) { goto B197; }
if ((!(($l37 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B197; }
namespace\__storeI328($l0, 0);
namespace\__storeI64($l1 + 808, $l37);
goto B143;
B197:
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B294; }
$l6 = $l5;
goto B159;
B294:
namespace\__storeI328($l1 + 642, 0);
$l37 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if (($l3 & 1)) { goto B302; }
$l7 = 0;
$l9 = (int)(!(($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l9)) { goto B306; }
$l7 = (namespace\__loadI328U((($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B306; }
if (((($l7 & 255) === 47))) { goto B302; }
B306:
$l33 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
$l35 = (int)(!(($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l35)) { goto B317; }
if ((((namespace\__loadI328U((($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 62))) { goto B317; }
$l7 = $l7 & 255;
if ((((int)(($l7 !== 63))) & ((int)(($l7 !== 33))))) { goto B302; }
B317:
if (($l9)) { goto B329; }
$l40 = ($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = (namespace\__loadI328S($l40));
if ((($l36 !== 33))) { goto B334; }
if (($l35)) { goto B340; }
if ((((namespace\__loadI328U((((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF))) !== 45))) { goto B340; }
if ((((namespace\__loadI328U((($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B340; }
F1958::run(($l4 + 432) & 0xFFFFFFFF, $l2, 1249088, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4)));
$t69 = namespace\__loadI64($l4 + 440);
$l33 = (((namespace\__loadI64($l4 + 432)) === 0)) ? $t69 : $l6;
$l38 = (\is_int($v64 = $l33 + 3) ? $v64 : namespace\__add64($l33, 3));
if ((!(($l38 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B332; }
namespace\f45(1773422815, 59);
namespace\__trap();
B340:
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 8) ? $v64 : namespace\__add64($l5, 8))), $l6))) { goto B359; }
if (((((F2341::run($l2, $l5, 1249160)) & 1) === 0))) { goto B359; }
F1958::run(($l4 + 448) & 0xFFFFFFFF, $l2, 1248752, (\is_int($v64 = $l5 + 9) ? $v64 : namespace\__add64($l5, 9)));
$t75 = namespace\__loadI64($l4 + 456);
$l33 = (((namespace\__loadI64($l4 + 448)) === 0)) ? $t75 : $l6;
$l38 = (\is_int($v64 = $l33 + 3) ? $v64 : namespace\__add64($l33, 3));
if (((($l38 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B333; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B302; }
goto B329;
B359:
if (($l35)) { goto B329; }
$l7 = ($l5 & 0xFFFFFFFF);
if ((((namespace\__loadI328U((((($l25 + $l7) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF))) !== 91))) { goto B378; }
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 9) ? $v64 : namespace\__add64($l5, 9))), $l6))) { goto B329; }
B378:
$l7 = ($l26 + $l7) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B329; }
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
goto B302;
}
B334:
if (((($l36 & 4294967279) !== 47))) { goto B401; }
$l33 = (\is_int($v64 = $l11 - $l5) ? $v64 : namespace\__sub64($l11, $l5));
$l7 = ($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === 0))) { goto B329; }
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
goto B302;
}
B401:
if ((((((($l36 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B302; }
$l7 = $l40;
$l33 = $l37;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B329; }
$l39 = (namespace\__loadI328S($l7));
if (((F2342::run($l39)) & 1)) { goto B427; }
$l9 = 0;
$l38 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l38 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B329; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l35 = (\ord($__bloodpdfEngineM[$addr]));
$l34 = $l9 & 255;
if ((($l34 === 0))) { goto B443; }
$l9 = (($l35 === $l34)) ? 0 : $l9;
goto B442;
B443:
if ((($l35 === 34))) { goto B450; }
if ((($l35 === 39))) { goto B450; }
if ((($l35 === 62))) { goto B455; }
$l9 = 0;
goto B442;
B455:
$l33 = (\is_int($v64 = $l33 - $l37) ? $v64 : namespace\__sub64($l33, $l37));
if ((((8 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B302; }
if (((((1 << ($l33 & 63)) & 352) === 0))) { goto B302; }
if (((($l36 >= 0x80000000 ? $l36 - 0x100000000 : $l36) <= namespace\__s32(4294967231)))) { goto B467; }
if (((($l39 >= 0x80000000 ? $l39 - 0x100000000 : $l39) <= namespace\__s32(4294967231)))) { goto B466; }
F710::run(($l4 + 504) & 0xFFFFFFFF, $l40, $l33, 3546845631);
$l41 = (namespace\__loadI64($l4 + 520));
namespace\__storeI64($l4 + 1168, $l41);
namespace\__storeI64($l4 + 1160, (namespace\__loadI64($l4 + 512)));
namespace\__storeI64($l4 + 1152, (namespace\__loadI64($l4 + 504)));
F284::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 1152) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 496));
namespace\__storeI64($l4 + 1192, $l33);
$l42 = (namespace\__loadI64($l4 + 488));
namespace\__storeI64($l4 + 1184, $l42);
namespace\__storeI32($l4 + 1180, (namespace\__loadI32($l4 + 484)));
$l7 = (namespace\__loadI32($l4 + 480));
namespace\__storeI32($l4 + 1176, $l7);
if ((($l41 < 1))) { goto B492; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B492:
$l9 = (int)(($l33 < -6917529027641081856));
$l41 = namespace\__add64((($l9) ? (((($l33 >> 56) & 255)) & 31) : $l42), -5);
if ((((1 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B499; }
$t114 = ($l41 & 0xFFFFFFFF);
if ($t114 === 0) { goto B505; } elseif ($t114 === 1) { goto B504; } else { goto B505; }
B505:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1058842, 5)))) { goto B499; }
goto B498;
B504:
if ((((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1050838, 6)) === 0))) { goto B498; }
B499:
if (((((F2641::run(($l4 + 1176) & 0xFFFFFFFF)) & 1) === 0))) { goto B497; }
B498:
$l41 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
F2642::run(($l4 + 464) & 0xFFFFFFFF, $l2, $l41, ($l4 + 1176) & 0xFFFFFFFF);
$l38 = (namespace\__loadI64($l4 + 472));
$l42 = (namespace\__loadI64($l4 + 464));
if ((($l33 < 1))) { goto B528; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B528:
if ((!(($l41 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B329; }
if (((($l6 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B329; }
if ((!(($l42 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B329; }
goto B302;
B497:
if ((($l33 < 1))) { goto B302; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
goto B302;
B467:
namespace\f52(1773422815, 305);
namespace\__trap();
B466:
namespace\f52(1773422815, 305);
namespace\__trap();
B450:
$l9 = $l35;
B442:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
continue 1;
}
B427:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
continue 1;
}
B333:
namespace\f45(1773422815, 87);
namespace\__trap();
B332:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B302; }
B329:
namespace\__storeI328($l0, 0);
namespace\__storeI64($l1 + 808, $l5);
goto B143;
B302:
if (((($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B158; }
F2643::run($l1);
B159:
namespace\__storeI64($l1 + 808, $l6);
if (((($l3 & 1) === 0))) { goto B157; }
namespace\__storeI328($l0, 2);
goto B143;
B158:
$l34 = ($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l34) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\ord($__bloodpdfEngineM[$addr]));
$l33 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
$l9 = (int)(!(($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l9)) { goto B588; }
if ((($l7 !== 33))) { goto B588; }
if ((((namespace\__loadI328U((((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF))) !== 45))) { goto B588; }
if ((((namespace\__loadI328U((($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B588; }
$l33 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
F1958::run(($l4 + 8) & 0xFFFFFFFF, $l2, 1249088, $l33);
$t138 = namespace\__loadI64($l4 + 16);
$l5 = (((namespace\__loadI64($l4 + 8)) === 0)) ? $t138 : $l6;
F2644::run($l1, $l2, $l33, $l5);
$l33 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
if (((($l33 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B156; }
$l33 = ((($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN))) ? $l6 : $l33;
continue 1;
B588:
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 8) ? $v64 : namespace\__add64($l5, 8))), $l6))) { goto B616; }
if ((($l7 !== 33))) { goto B616; }
if (((((F2341::run($l2, $l5, 1249160)) & 1) === 0))) { goto B615; }
$l33 = (\is_int($v64 = $l5 + 9) ? $v64 : namespace\__add64($l5, 9));
F1958::run(($l4 + 24) & 0xFFFFFFFF, $l2, 1248752, $l33);
$t145 = namespace\__loadI64($l4 + 32);
$l5 = (((namespace\__loadI64($l4 + 24)) === 0)) ? $t145 : $l6;
$t147 = namespace\__loadI32($l1 + 600);
$t148 = namespace\__loadI32($l1 + 604);
if ((((int)(($t147 !== 0))) & ((int)(($t148 === 0))))) { goto B631; }
if ((((namespace\__loadI32($l1 + 608)) === 0))) { goto B630; }
B631:
F2640::run($l1, $l2, $l33, $l5, 0);
goto B629;
B630:
F2644::run($l1, $l2, $l33, $l5);
B629:
$l33 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
if (((($l33 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B155; }
$l33 = ((($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN))) ? $l6 : $l33;
continue 1;
B616:
if ((($l7 === 63))) { goto B615; }
if ((($l7 === 47))) { goto B614; }
if ((($l7 !== 33))) { goto B613; }
B615:
$l33 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l7 = ($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B662; }
$l33 = $l6;
continue 2;
B662:
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 === 62))) { continue 2; }
continue 1;
}
B614:
$l37 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
if ((!(($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B677; }
if ((((namespace\__loadI328U((((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF))) !== 116))) { goto B677; }
if ((((namespace\__loadI328U((($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 62))) { goto B677; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B677; }
if (($addr = $l1 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l37 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l37 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B677; }
$l7 = $l23;
$l9 = (namespace\__loadI328U((($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 === 100))) { goto B697; }
if ((($l9 !== 114))) { goto B677; }
$l7 = $l24;
B697:
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = (\is_int($v64 = $l37 + -1) ? $v64 : namespace\__add64($l37, -1));
$l35 = (namespace\__loadI32((($t172 + (((($l33 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l35 ^ \PHP_INT_MIN) < ($t171 ^ \PHP_INT_MIN)))) { goto B154; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l35 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l35 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l35 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t176 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t177 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($t176 !== $t177))) { goto B677; }
if (($addr = $l35 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B677; }
namespace\__storeI64($l1 + 448, $l33);
$l33 = (\is_int($v64 = $l5 + 5) ? $v64 : namespace\__add64($l5, 5));
if ((($l9 !== 114))) { continue 1; }
if (($addr = $l1 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { continue 1; }
if (((namespace\__loadI32($l1 + 832)))) { continue 1; }
$t186 = F2645::run($l1);
$t187 = namespace\__loadI32($l1 + 816);
if ((($t186 !== $t187))) { continue 1; }
if (((((F2646::run($l1)) & 1) === 0))) { continue 1; }
namespace\__storeI64($l1 + 808, $l33);
namespace\__storeI328($l0 + 20, 1);
namespace\__storeI328($l0, 1);
$l5 = (namespace\__loadI64($l1 + 648));
namespace\__storeI64($l10, $l5);
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l1 + 656)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l1 + 664)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l1 + 672)));
namespace\__storeI32($l0 + 16, (namespace\__loadI32($l1 + 824)));
namespace\__storeI6432($l0 + 12, $l5);
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l1 + 816)));
goto B143;
B677:
$l37 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l33 = ((($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l37;
$l7 = ($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B770; }
$l37 = $l33;
goto B146;
B770:
$l9 = ((namespace\__loadI328U($l7)) + 4294967287) & 0xFFFFFFFF;
if ((($l9 > 23))) { goto B146; }
if ((((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B146; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
continue 1;
}
B613:
if ((((((($l7 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B787; }
if ((($l7 !== 116))) { goto B147; }
if (($l9)) { goto B147; }
if (($addr = $l1 + 600) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\unpack('V', $__bloodpdfEngineM, $addr)[1]))) { goto B147; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B147; }
$l7 = (namespace\__loadI328U((($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l35 = ($l5 & 0xFFFFFFFF);
$l9 = (namespace\__loadI328U((((($l25 + $l35) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF)));
if ((($l9 !== 114))) { goto B804; }
if ((($l7 === 62))) { goto B149; }
B804:
if ((($l9 !== 100))) { goto B147; }
if ((($l7 === 62))) { goto B815; }
if ((($l7 !== 32))) { goto B147; }
B815:
$l9 = (F2645::run($l1));
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l9 ^ \PHP_INT_MIN) < ($t216 ^ \PHP_INT_MIN)))) { goto B153; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t219 = namespace\__loadI3216U((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24);
if (($addr = $l1 + 632) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t220 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($t219 !== $t220))) { goto B147; }
if ((($l7 !== 62))) { goto B834; }
if (($addr = $l1 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B148; }
if (((namespace\__loadI32($l1 + 832)))) { goto B148; }
$t227 = namespace\__loadI32($l1 + 784);
$l7 = (namespace\__loadI32($l1 + 828));
$l9 = ($t227 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l37 = (namespace\__loadI64($l1 + 792));
$l33 = $l7;
$l37 = ((($l33 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN))) ? $l37 : $l33;
$l33 = (\is_int($v64 = $l37 - $l33) ? $v64 : namespace\__sub64($l37, $l33));
$l35 = ($l37 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === 0))) { goto B857; }
if (((namespace\__loadI32($l9)))) { goto B856; }
$l35 = $l7;
B857:
$l7 = ($l35 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B151; }
namespace\__storeI32($l1 + 828, $l7);
goto B148;
B856:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B152; }
namespace\__storeI32($l1 + 828, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
continue 1;
}
B834:
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 12) ? $v64 : namespace\__add64($l5, 12))), $l6))) { goto B147; }
if (((((F2341::run($l2, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4)), 1249304)) & 1) === 0))) { goto B147; }
$l38 = (\is_int($v64 = $l5 + 11) ? $v64 : namespace\__add64($l5, 11));
$l41 = ((($l38 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l38;
$l7 = ($l28 + $l35) & 0xFFFFFFFF;
$l33 = $l38;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B891; }
$l33 = $l41;
goto B150;
B891:
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t240 = ((\ord($__bloodpdfEngineM[$addr])) + 4294967262) & 0xFFFFFFFF;
if ($t240 === 0) { goto B150; } elseif ($t240 === 1) { goto B897; } elseif ($t240 === 2) { goto B897; } elseif ($t240 === 3) { goto B897; } elseif ($t240 === 4) { goto B147; } else { goto B897; }
B897:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
continue 1;
}
B787:
F2643::run($l1);
$l33 = $l37;
continue 1;
B157:
namespace\__storeI328($l0, 0);
goto B143;
B156:
namespace\f45(874170571, 461);
namespace\__trap();
B155:
namespace\f45(874170571, 534);
namespace\__trap();
B154:
namespace\f48(874170571, 669);
namespace\__trap();
B153:
namespace\f48(874170571, 1168);
namespace\__trap();
B152:
namespace\f45(874170571, 1222);
namespace\__trap();
B151:
namespace\f45(874170571, 1232);
namespace\__trap();
B150:
$l41 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B147; }
$l35 = ($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l35) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 34))) { goto B147; }
if ((((namespace\__loadI328U((($l25 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 62))) { goto B147; }
if (($addr = $l1 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B944; }
if (((namespace\__loadI32($l1 + 832)))) { goto B944; }
$t250 = namespace\__loadI32($l1 + 784);
$l7 = (namespace\__loadI32($l1 + 828));
$l9 = ($t250 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l37 = (namespace\__loadI64($l1 + 792));
$l5 = $l7;
$l37 = ((($l5 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN))) ? $l37 : $l5;
$l5 = (\is_int($v64 = $l37 - $l5) ? $v64 : namespace\__sub64($l37, $l5));
$l34 = ($l37 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B966; }
if (((namespace\__loadI32($l9)))) { goto B965; }
$l34 = $l7;
B966:
$l7 = ($l34 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B962; }
namespace\__storeI32($l1 + 828, $l7);
goto B944;
B965:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B980; }
namespace\__storeI32($l1 + 828, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
continue 1;
B980:
break;
}
namespace\f45(874170571, 1362);
namespace\__trap();
B962:
namespace\f45(874170571, 1372);
namespace\__trap();
B944:
if (($addr = $l1 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l5 = (\is_int($v64 = $l33 - $l38) ? $v64 : namespace\__sub64($l33, $l38));
$l34 = ($l5 & 0xFFFFFFFF);
if ((($l34 === 0))) { goto B1002; }
$l7 = ($l25 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t260 = namespace\__loadI328S($l7);
if (((($t260 >= 0x80000000 ? $t260 - 0x100000000 : $t260) <= namespace\__s32(4294967231)))) { goto B1001; }
$t262 = namespace\__loadI328S($l35);
if (((($t262 >= 0x80000000 ? $t262 - 0x100000000 : $t262) <= namespace\__s32(4294967231)))) { goto B1000; }
namespace\f94($l21, $l7, $l5);
B1002:
if (($addr = $l1 + 636) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l35 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
$l7 = (namespace\f69($l20, 12, 1748341143));
namespace\__storeI32($l7 + 8, $l34);
namespace\__storeI32($l7 + 4, $l9);
namespace\__storeI32($l7, $l35);
$l33 = (F2647::run($l1, $l2, (\is_int($v64 = $l33 + 2) ? $v64 : namespace\__add64($l33, 2)), 1));
continue 1;
B1001:
namespace\f52(874170571, 1396);
namespace\__trap();
B1000:
namespace\f52(874170571, 1396);
namespace\__trap();
B149:
$l7 = (F2645::run($l1));
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l7 ^ \PHP_INT_MIN) < ($t268 ^ \PHP_INT_MIN)))) { goto B1036; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t271 = namespace\__loadI3216U((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24);
if (($addr = $l1 + 624) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t272 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($t271 !== $t272))) { goto B147; }
F2648::run($l1);
if (($addr = $l1 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B1049; }
if (((namespace\__loadI32($l1 + 832)))) { goto B1049; }
namespace\__storeI32($l1 + 828, 0);
B1049:
if (($addr = $l1 + 632) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t278 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t280 = F2649::run($l1, 1, $t278, 0, $t279, 0);
if (($addr = $l1 + 632) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t281 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t282 = F2650::run($l1, $t280, $t281, 0);
$l33 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
continue 1;
B1036:
namespace\f48(874170571, 1088);
namespace\__trap();
B148:
$l33 = (F2647::run($l1, $l2, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4)), 0));
continue 1;
B147:
$l38 = ((($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l37;
$l7 = $l34;
$l33 = $l37;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1091; }
if (((F2342::run((namespace\__loadI328U($l7)))) & 1)) { goto B1090; }
$l38 = $l33;
B1091:
$l43 = (F2651::run($l2, $l37, $l38)) & 1;
if (($l43)) { goto B1086; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1104; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1087; }
B1104:
namespace\f48(874170571, 1473);
namespace\__trap();
B1090:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
continue 1;
}
B1087:
$t292 = namespace\__loadI328S($l34);
if (((($t292 >= 0x80000000 ? $t292 - 0x100000000 : $t292) <= namespace\__s32(4294967231)))) { goto B1080; }
if ((($l38 === $l6))) { goto B1121; }
$t295 = namespace\__loadI328S((($l25 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t295 >= 0x80000000 ? $t295 - 0x100000000 : $t295) <= namespace\__s32(4294967231)))) { goto B1081; }
B1121:
F710::run(($l4 + 408) & 0xFFFFFFFF, $l34, (\is_int($v64 = $l38 - $l37) ? $v64 : namespace\__sub64($l38, $l37)), 1748341143);
$l41 = (namespace\__loadI64($l4 + 424));
namespace\__storeI64($l4 + 904, $l41);
namespace\__storeI64($l4 + 896, (namespace\__loadI64($l4 + 416)));
namespace\__storeI64($l4 + 888, (namespace\__loadI64($l4 + 408)));
F284::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 888) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 400));
$l33 = (namespace\__loadI64($l4 + 392));
$l9 = (namespace\__loadI32($l4 + 388));
$l7 = (namespace\__loadI32($l4 + 384));
if ((($l41 < 1))) { goto B1145; }
namespace\f64(($l4 + 888) & 0xFFFFFFFF);
B1145:
namespace\__storeI32($l4 + 964, $l9);
namespace\__storeI64($l4 + 976, $l5);
namespace\__storeI64($l4 + 968, $l33);
$l9 = (int)(($l5 < -6917529027641081856));
$l44 = ($l9) ? (((($l5 >> 56) & 255)) & 31) : $l33;
namespace\__storeI32($l4 + 960, $l7);
$l34 = ($l9) ? (($l4 + 960) & 0xFFFFFFFF) : $l7;
goto B1085;
B1086:
namespace\__storeI64($l32, 0);
namespace\__storeI64($l32 + 8, 0);
namespace\__storeI32($l32 + 16, 0);
namespace\__storeI32($l4 + 960, 1098293);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1082; }
if (((($l6 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1082; }
$t307 = namespace\__loadI328S($l34);
if (((($t307 >= 0x80000000 ? $t307 - 0x100000000 : $t307) <= namespace\__s32(4294967231)))) { goto B1083; }
if ((($l38 === $l6))) { goto B1170; }
$t310 = namespace\__loadI328S((($l25 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t310 >= 0x80000000 ? $t310 - 0x100000000 : $t310) <= namespace\__s32(4294967231)))) { goto B1084; }
B1170:
$l44 = (\is_int($v64 = $l38 - $l37) ? $v64 : namespace\__sub64($l38, $l37));
B1085:
$l45 = 0;
$l36 = 0;
$l46 = (int)(($l44 !== 3));
if (($l46)) { goto B1181; }
$l36 = (int)(((namespace\f21($l34, 1057144, 3)) === 0));
B1181:
$t314 = namespace\__loadI32($l1 + 600);
$t315 = namespace\__loadI32($l1 + 604);
$l47 = (((int)(($t314 !== 0))) & ((int)(($t315 === 0)))) | $l36;
$l48 = (namespace\__loadI64($l1 + 376));
$l5 = (namespace\__loadI64($l1 + 352));
$l42 = $l5 & 4294967295;
$l49 = (\is_int($v64 = 1 - $l42) ? $v64 : namespace\__sub64(1, $l42));
$l39 = namespace\__mul32((($l5 & 0xFFFFFFFF)), 12);
$l33 = $l38;
$l41 = $l38;
$l50 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l51 = 0;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1214; }
$l7 = ($l25 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B1214; }
$l35 = (namespace\__loadI328U($l7));
$l9 = ($l35 + 4294967287) & 0xFFFFFFFF;
if ((($l9 > 23))) { goto B1223; }
if ((((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B1223; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l5 = $l33;
continue 1;
B1223:
break;
}
if ((($l35 === 47))) { goto B1238; }
$l9 = $l7;
$l52 = $l5;
if ((($l35 !== 62))) { goto B1213; }
$l33 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
goto B1214;
B1238:
$l33 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l41 = $l33;
if ((!(($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { continue 1; }
$l41 = $l33;
if ((((namespace\__loadI328U((($l7 + 1) & 0xFFFFFFFF))) !== 62))) { continue 1; }
$l33 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l51 = 1;
B1214:
$l5 = (namespace\__loadI64($l1 + 352));
$l53 = (\is_int($v64 = $l5 - $l42) ? $v64 : namespace\__sub64($l5, $l42));
if (((($l5 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B1211; }
if ((((namespace\__loadI32($l1 + 612)) === 0))) { goto B1210; }
if ((!(($l42 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1267; }
namespace\__storeI64($l1 + 352, $l42);
B1267:
$t333 = namespace\__loadI64($l1 + 376);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t333 ^ \PHP_INT_MIN)))) { goto B1272; }
namespace\__storeI64($l1 + 376, $l48);
B1272:
$l7 = 1;
if ((($l44 !== 8))) { goto B1279; }
$t336 = namespace\f21($l34, 1058215, 8);
$l7 = $l51 | ((int)(($t336 !== 0)));
B1279:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B1285; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B1285:
if (($l7)) { continue 2; }
$l7 = ((namespace\__loadI32($l1 + 612)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B1212; }
namespace\__storeI32($l1 + 612, $l7);
continue 2;
B1213:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l52 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1304; }
$l41 = $l6;
goto B1301;
B1304:
$l35 = (namespace\__loadI328U($l9));
$l40 = ($l35 + 4294967287) & 0xFFFFFFFF;
if ((($l40 > 23))) { goto B1311; }
if ((((1 << ($l40 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B1310; }
B1311:
$l35 = ($l35 + 4294967249) & 0xFFFFFFFF;
if ((($l35 > 15))) { goto B1320; }
if ((((1 << ($l35 & 31)) & 0xFFFFFFFF) & 49153)) { goto B1310; }
B1320:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1));
$l52 = $l33;
continue 1;
B1310:
break;
}
if ((($l52 === $l5))) { goto B1300; }
$l41 = $l52;
B1301:
if (($l47 & 1)) { goto B1339; }
if (((((F2651::run($l2, $l5, $l41)) & 1) === 0))) { goto B1338; }
B1339:
$l54 = (F2652::run($l1, $l2, $l5, $l41));
goto B1208;
B1338:
$t353 = namespace\__loadI328S($l7);
if (((($t353 >= 0x80000000 ? $t353 - 0x100000000 : $t353) >= namespace\__s32(4294967232)))) { goto B1209; }
namespace\f52(776167931, 156);
namespace\__trap();
B1300:
$l33 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l41 = $l33;
continue 1;
B1212:
namespace\f45(874170571, 1551);
namespace\__trap();
B1211:
namespace\f45(776167931, 665);
namespace\__trap();
B1210:
$l40 = (int)(($l44 !== 4));
if ((($l40 | $l47) & 1)) { goto B1371; }
if ((((namespace\f21($l34, 1055995, 4)) === 0))) { goto B1377; }
if ((((namespace\f21($l34, 1060615, 4)) === 0))) { goto B1377; }
if (((namespace\f21($l34, 1050021, 4)))) { goto B1376; }
B1377:
if ((((F2653::run($l1)) !== 0))) { goto B1375; }
B1376:
if (((namespace\f21($l34, 1055995, 4)))) { goto B1371; }
if (((((namespace\__loadI64($l1 + 448)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B1371; }
$t368 = namespace\__loadI64($l1 + 280);
$l7 = (namespace\__loadI32((((namespace\__loadI32($l1 + 440)) + 4) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t368 ^ \PHP_INT_MIN)))) { goto B1370; }
$t372 = namespace\__loadI64($l1 + 400);
$l7 = (namespace\__loadI3216U((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t372 ^ \PHP_INT_MIN)))) { goto B1369; }
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
$t378 = namespace\__loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t378) !== 4))) { goto B1371; }
$t380 = namespace\__loadI32($l7);
if (((namespace\f21(($l9) ? $l7 : $t380, 1055995, 4)))) { goto B1371; }
B1375:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B1423; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B1423:
$t385 = namespace\__loadI64($l1 + 352);
if ((!(($l42 ^ \PHP_INT_MIN) < ($t385 ^ \PHP_INT_MIN)))) { goto B1429; }
namespace\__storeI64($l1 + 352, $l42);
B1429:
$t387 = namespace\__loadI64($l1 + 376);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t387 ^ \PHP_INT_MIN)))) { continue 2; }
namespace\__storeI64($l1 + 376, $l48);
continue 2;
B1371:
$l55 = $l47 & 1;
if ((($l55 === 0))) { goto B1441; }
if ((($l36 === 0))) { goto B1445; }
$l45 = (F2654::run($l1, 1249256));
goto B1366;
B1445:
$l45 = (F2652::run($l1, $l2, $l37, $l38));
goto B1366;
B1441:
if (($l43)) { goto B1368; }
$l45 = (F2654::run($l1, ($l4 + 960) & 0xFFFFFFFF));
goto B1367;
B1370:
namespace\f48(874170571, 1603);
namespace\__trap();
B1369:
namespace\f48(874170571, 1598);
namespace\__trap();
B1368:
$l45 = (F2652::run($l1, $l2, $l37, $l38));
B1367:
namespace\__storeI64($l4 + 664, -5764607523034234880);
namespace\__storeI64($l4 + 656, $l44);
namespace\__storeI32($l4 + 652, 0);
namespace\__storeI32($l4 + 648, $l34);
if (((namespace\__loadI32($l1 + 600)))) { goto B1475; }
if ((((namespace\__loadI64($l1 + 472)) !== 0))) { goto B1475; }
$t400 = namespace\__loadI64($l1 + 424);
if ((!namespace\__ltu64(($l45 & 65535), $t400))) { goto B1492; }
$t402 = namespace\__loadI32($l1 + 416);
$l7 = $l45 & 65535;
$l9 = (namespace\__loadI32((($t402 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l9 & 74) === 0))) { goto B1475; }
$t405 = namespace\__loadI3216U($l1 + 628);
if ((($l7 === $t405))) { goto B1503; }
$t407 = namespace\__loadI3216U($l1 + 630);
if ((($l7 === ($t407 & 65535)))) { goto B1503; }
if (((($l9 & 2) === 0))) { goto B1510; }
F2655::run($l1, 1249448, 256);
B1510:
$t410 = namespace\__loadI3216U($l24);
if ((($l7 !== $t410))) { goto B1502; }
$l7 = (F2645::run($l1));
$t413 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t413 ^ \PHP_INT_MIN)))) { goto B1487; }
$t416 = namespace\__loadI3216U((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24);
$t417 = namespace\__loadI3216U($l1 + 624);
if ((($t416 === $t417))) { goto B1475; }
F2655::run($l1, 1249424, 16384);
F2655::run($l1, 1248920, 16384);
F2655::run($l1, 1249184, 16384);
F2655::run($l1, 1248632, 32768);
F2655::run($l1, 1248656, 32768);
$l7 = (F2645::run($l1));
$t420 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t420 ^ \PHP_INT_MIN)))) { goto B1486; }
$l7 = ((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) !== 1))) { goto B1475; }
$t425 = namespace\__loadI64($l1 + 400);
$l7 = (namespace\__loadI3216U($l7 + 24));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t425 ^ \PHP_INT_MIN)))) { goto B1485; }
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
$t430 = namespace\__loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t430) !== 5))) { goto B1475; }
$t432 = namespace\__loadI32($l7);
if (((namespace\f21(($l9) ? $l7 : $t432, 1059228, 5)))) { goto B1475; }
$t435 = namespace\__loadI3216U($l1 + 624);
$t436 = F2649::run($l1, 1, $t435, 0, 0, 0);
$t437 = namespace\__loadI3216U($l1 + 624);
$t438 = F2650::run($l1, $t436, $t437, 0);
goto B1475;
B1503:
$l7 = (F2645::run($l1));
$t440 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t440 ^ \PHP_INT_MIN)))) { goto B1491; }
$l7 = (namespace\__loadI3216U((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24));
$t444 = namespace\__loadI3216U($l1 + 632);
if ((($l7 === $t444))) { goto B1475; }
$t446 = namespace\__loadI64($l1 + 424);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t446 ^ \PHP_INT_MIN)))) { goto B1490; }
if (((namespace\__loadI328U((((namespace\__loadI32($l1 + 416)) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & 48)) { goto B1580; }
F2655::run($l1, 1249424, 8192);
F2655::run($l1, 1248920, 8192);
B1580:
$l7 = (F2645::run($l1));
$t452 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t452 ^ \PHP_INT_MIN)))) { goto B1489; }
$l7 = ((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) !== 1))) { goto B1475; }
$t457 = namespace\__loadI64($l1 + 400);
$l7 = (namespace\__loadI3216U($l7 + 24));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t457 ^ \PHP_INT_MIN)))) { goto B1488; }
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
$t462 = namespace\__loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t462) !== 5))) { goto B1475; }
$t464 = namespace\__loadI32($l7);
$l7 = ($l9) ? $l7 : $t464;
$t465 = namespace\__loadI6432U((($l7 + 1) & 0xFFFFFFFF));
$t466 = namespace\__loadI6432U($l7);
$l5 = ($t465 << (32 & 63)) | $t466;
if ((($l5 === 7233173975518767220))) { goto B1611; }
if ((($l5 === 8747238844642845300))) { goto B1611; }
if ((($l5 === 8390047116561442420))) { goto B1611; }
if ((($l5 !== 7308324465885208948))) { goto B1475; }
$t471 = namespace\__loadI3216U($l1 + 624);
$t472 = F2649::run($l1, 1, $t471, 0, 0, 0);
$t473 = namespace\__loadI3216U($l1 + 624);
$t474 = F2650::run($l1, $t472, $t473, 0);
$t475 = namespace\__loadI3216U($l1 + 632);
$t476 = F2649::run($l1, 1, $t475, 0, 0, 0);
$t477 = namespace\__loadI3216U($l1 + 632);
$t478 = F2650::run($l1, $t476, $t477, 0);
goto B1475;
B1611:
$t479 = namespace\__loadI3216U($l1 + 632);
$t480 = F2649::run($l1, 1, $t479, 0, 0, 0);
$t481 = namespace\__loadI3216U($l1 + 632);
$t482 = F2650::run($l1, $t480, $t481, 0);
goto B1475;
B1502:
if (((($l9 & 8) === 0))) { goto B1482; }
$l7 = (F2645::run($l1));
$t485 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t485 ^ \PHP_INT_MIN)))) { goto B1484; }
$t487 = namespace\__loadI64($l1 + 424);
$l7 = (namespace\__loadI3216U((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t487 ^ \PHP_INT_MIN)))) { goto B1483; }
if (((((namespace\__loadI328U((((namespace\__loadI32($l1 + 416)) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & 8) === 0))) { goto B1475; }
F2656::run($l1);
goto B1475;
B1492:
namespace\f48(1771844996, 15);
namespace\__trap();
B1491:
namespace\f48(1771844996, 48);
namespace\__trap();
B1490:
namespace\f48(1771844996, 66);
namespace\__trap();
B1489:
namespace\f48(1771844996, 89);
namespace\__trap();
B1488:
namespace\f48(1771844996, 101);
namespace\__trap();
B1487:
namespace\f48(1771844996, 198);
namespace\__trap();
B1486:
namespace\f48(1771844996, 237);
namespace\__trap();
B1485:
namespace\f48(1771844996, 249);
namespace\__trap();
B1484:
namespace\f48(1771844996, 285);
namespace\__trap();
B1483:
namespace\f48(1771844996, 294);
namespace\__trap();
B1482:
$t495 = (namespace\f63(1249112, ($l4 + 648) & 0xFFFFFFFF));
if ($t495 === 0) { goto B1692; } elseif ($t495 === 1) { goto B1693; } elseif ($t495 === 2) { goto B1691; } elseif ($t495 === 3) { goto B1691; } elseif ($t495 === 4) { goto B1694; } elseif ($t495 === 5) { goto B1695; } elseif ($t495 === 6) { goto B1697; } elseif ($t495 === 7) { goto B1697; } elseif ($t495 === 8) { goto B1697; } elseif ($t495 === 9) { goto B1697; } elseif ($t495 === 10) { goto B1696; } elseif ($t495 === 11) { goto B1698; } else { goto B1475; }
B1698:
F2655::run($l1, 1249064, 65536);
goto B1475;
B1697:
F2655::run($l1, 1249424, 32768);
F2655::run($l1, 1248920, 32768);
F2655::run($l1, 1249184, 32768);
F2655::run($l1, 1249016, 32768);
F2655::run($l1, 1248896, 32768);
F2655::run($l1, 1248824, 32768);
B1696:
F2655::run($l1, 1248632, 32768);
F2655::run($l1, 1248656, 32768);
goto B1475;
B1695:
F2655::run($l1, 1248704, 4096);
F2655::run($l1, 1249400, 4096);
goto B1475;
B1694:
F2655::run($l1, 1248704, 2048);
goto B1475;
B1693:
F2655::run($l1, 1248728, 512);
goto B1475;
B1692:
F2655::run($l1, 1248608, 131072);
goto B1475;
B1691:
F2655::run($l1, 1248872, 1024);
F2655::run($l1, 1249376, 1024);
B1475:
$l35 = (namespace\__loadI32($l1 + 816));
if ((($l35 === 4294967295))) { goto B1733; }
if (((namespace\__loadI32($l1 + 832)))) { goto B1733; }
$t500 = namespace\__loadI3216U($l1 + 624);
if (((($l45 & 65535) === $t500))) { goto B1741; }
if ((($l44 !== 5))) { goto B1733; }
if ((((namespace\f21($l34, 1060614, 5)) === 0))) { goto B1741; }
if (((namespace\f21($l34, 1050906, 5)))) { goto B1733; }
B1741:
$t507 = namespace\__loadI64($l1 + 448);
$l5 = (\is_int($v64 = $t507 + 1) ? $v64 : namespace\__add64($t507, 1));
$l7 = (namespace\__loadI32($l1 + 440));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B1758; }
$l9 = (namespace\__loadI32($l7));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
if ((($l9 !== $l35))) { continue 1; }
goto B1733;
}
B1758:
namespace\__storeI64($l1 + 584, 0);
namespace\__storeI32($l1 + 816, 4294967295);
B1733:
$t512 = namespace\__loadI3216U($l24);
if (((($l45 & 65535) !== $t512))) { goto B1366; }
F2648::run($l1);
B1366:
$l54 = ($l53 & 0xFFFFFFFF);
$l50 = $l47 ^ 1;
if (($l40)) { goto B1802; }
$l7 = (namespace\f21($l34, 1060797, 4));
if ((($l54 === 0))) { goto B1802; }
if ((((((int)(($l7 === 0))) & $l50) === 0))) { goto B1802; }
if (((namespace\__loadI32($l1 + 612)))) { goto B1802; }
$l52 = 0;
namespace\__storeI64($l31, 0);
namespace\__storeI64($l31 + 8, 0);
namespace\__storeI32($l31 + 16, 0);
namespace\__storeI64($l30, 0);
namespace\__storeI64($l30 + 8, 0);
namespace\__storeI32($l30 + 16, 0);
$l43 = 1098293;
namespace\__storeI32($l4 + 1176, 1098293);
namespace\__storeI32($l4 + 1152, 1098293);
$l5 = $l53 & 4294967295;
$l56 = 0;
$l49 = 0;
$l48 = 0;
$l37 = $l42;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B1829; }
$t521 = namespace\__loadI64($l1 + 352);
if ((!(($l37 ^ \PHP_INT_MIN) < ($t521 ^ \PHP_INT_MIN)))) { goto B1801; }
$t523 = namespace\__loadI64($l1 + 400);
$l7 = ((namespace\__loadI32($l1 + 344)) + $l39) & 0xFFFFFFFF;
$l35 = (namespace\__loadI32($l7));
if ((!(($l35 ^ \PHP_INT_MIN) < ($t523 ^ \PHP_INT_MIN)))) { goto B1800; }
$l36 = (namespace\__loadI32((($l7 + 8) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI32((($l7 + 4) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 1096, -5764607523034234880);
namespace\__storeI32($l4 + 1084, 0);
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l35 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t530 = namespace\__loadI32($l7);
$l38 = (namespace\__loadI64($l7 + 16));
$l35 = (int)(($l38 < -6917529027641081856));
$l40 = ($l35) ? $l7 : $t530;
namespace\__storeI32($l4 + 1080, $l40);
$t532 = namespace\__loadI64($l7 + 8);
$l38 = ($l35) ? (((($l38 >> 56) & 255)) & 31) : $t532;
namespace\__storeI64($l4 + 1088, $l38);
if (((((F421::run(($l4 + 1080) & 0xFFFFFFFF, 1249136)) & 1) === 0))) { goto B1862; }
$l38 = $l36;
$l41 = (namespace\__loadI64($l1 + 376));
if ((namespace\__ltu64($l41, ((\is_int($v64 = $l38 + $l9) ? $v64 : namespace\__add64($l38, $l9)))))) { goto B1799; }
$t537 = namespace\__loadI32($l21);
F706::run(($l4 + 288) & 0xFFFFFFFF, (((($l41 === 0)) ? 1299584 : $t537) + $l9) & 0xFFFFFFFF, $l38);
namespace\__storeI64($l4 + 1144, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 1136, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 1128, (namespace\__loadI64($l4 + 288)));
namespace\f65(($l4 + 264) & 0xFFFFFFFF, ($l4 + 1128) & 0xFFFFFFFF);
$l38 = (namespace\__loadI64($l4 + 280));
$l41 = (namespace\__loadI64($l4 + 272));
$l7 = (namespace\__loadI32($l4 + 268));
$l9 = (namespace\__loadI32($l4 + 264));
if ((((namespace\__loadI64($l4 + 1144)) < 1))) { goto B1888; }
namespace\f64(($l4 + 1128) & 0xFFFFFFFF);
B1888:
namespace\__storeI64($l4 + 1112, $l41);
namespace\__storeI32($l4 + 1108, $l7);
namespace\__storeI32($l4 + 1104, $l9);
namespace\__storeI64($l4 + 1120, $l38);
F284::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF);
$l41 = (namespace\__loadI64($l4 + 256));
$l48 = (namespace\__loadI64($l4 + 248));
$l7 = (namespace\__loadI32($l4 + 244));
$l43 = (namespace\__loadI32($l4 + 240));
if ((($l38 < 1))) { goto B1907; }
namespace\f64(($l4 + 1104) & 0xFFFFFFFF);
B1907:
if ((($l52 < 1))) { goto B1912; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B1912:
namespace\__storeI64($l4 + 1192, $l41);
namespace\__storeI64($l4 + 1184, $l48);
namespace\__storeI32($l4 + 1180, $l7);
namespace\__storeI32($l4 + 1176, $l43);
$l52 = $l41;
goto B1861;
B1862:
namespace\__storeI64($l4 + 1072, -5764607523034234880);
namespace\__storeI64($l4 + 1064, $l38);
namespace\__storeI32($l4 + 1060, 0);
namespace\__storeI32($l4 + 1056, $l40);
if (((((F421::run(($l4 + 1056) & 0xFFFFFFFF, 1248800)) & 1) === 0))) { goto B1861; }
$l38 = $l36;
$l41 = (namespace\__loadI64($l1 + 376));
if ((namespace\__ltu64($l41, ((\is_int($v64 = $l38 + $l9) ? $v64 : namespace\__add64($l38, $l9)))))) { goto B1798; }
$t557 = namespace\__loadI32($l21);
F706::run(($l4 + 312) & 0xFFFFFFFF, (((($l41 === 0)) ? 1299584 : $t557) + $l9) & 0xFFFFFFFF, $l38);
$l7 = (int)(($l49 < 1));
$l49 = (namespace\__loadI64($l4 + 328));
$l56 = (namespace\__loadI64($l4 + 320));
$l9 = (namespace\__loadI32($l4 + 316));
$l35 = (namespace\__loadI32($l4 + 312));
if (($l7)) { goto B1947; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1947:
namespace\__storeI64($l4 + 1168, $l49);
namespace\__storeI64($l4 + 1160, $l56);
namespace\__storeI32($l4 + 1156, $l9);
namespace\__storeI32($l4 + 1152, $l35);
B1861:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l39 = ($l39 + 12) & 0xFFFFFFFF;
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
continue 1;
}
B1829:
if (((((($l49 < -6917529027641081856)) ? (((($l49 >> 56) & 255)) & 31) : $l56) !== 0))) { goto B1963; }
if ((($l49 < 1))) { goto B1966; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1966:
if ((($l52 < 1))) { goto B1802; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
goto B1802;
B1963:
$l7 = 0;
$l9 = (int)(($l52 < -6917529027641081856));
$l5 = namespace\__add64((($l9) ? (((($l52 >> 56) & 255)) & 31) : $l48), -6);
if ((((5 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1977; }
$t567 = ($l5 & 0xFFFFFFFF);
if ($t567 === 0) { goto B1985; } elseif ($t567 === 1) { goto B1983; } elseif ($t567 === 2) { goto B1982; } elseif ($t567 === 3) { goto B1977; } elseif ($t567 === 4) { goto B1977; } elseif ($t567 === 5) { goto B1984; } else { goto B1985; }
B1985:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l43, 1053729, 6)))) { goto B1977; }
$l5 = (namespace\__loadI64($l1 + 40));
$t571 = namespace\__loadI64($l1 + 32);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t571) !== 0))) { goto B1977; }
if ((($l52 < 1))) { goto B1997; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l1 + 40));
B1997:
if ((($l5 < 1))) { goto B2004; }
namespace\f64($l17);
B2004:
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l17, (namespace\__loadI64($l4 + 1152)));
goto B1802;
B1984:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l43, 1054778, 11)))) { goto B1977; }
$l5 = (namespace\__loadI64($l1 + 64));
$t582 = namespace\__loadI64($l1 + 56);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t582) !== 0))) { goto B1977; }
if ((($l52 < 1))) { goto B2025; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l1 + 64));
B2025:
if ((($l5 < 1))) { goto B2032; }
namespace\f64($l18);
B2032:
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l18, (namespace\__loadI64($l4 + 1152)));
goto B1802;
B1983:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l43, 1052360, 7)))) { goto B1977; }
if ((($l52 < 1))) { goto B2048; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B2048:
if ((((namespace\__loadI64($l1 + 64)) < 1))) { goto B2053; }
namespace\f64($l18);
B2053:
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l18, (namespace\__loadI64($l4 + 1152)));
goto B1802;
B1982:
$l7 = (int)(((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l43, 1053398, 8)) === 0));
B1977:
if ((($l52 < 1))) { goto B2070; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B2070:
if ((($l7 === 0))) { goto B2076; }
$l5 = (namespace\__loadI64($l1 + 88));
$t602 = namespace\__loadI64($l1 + 80);
if (((((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t602) === 0))) === 0))) { goto B2075; }
if ((($l5 < 1))) { goto B2084; }
namespace\f64($l16);
B2084:
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l16, (namespace\__loadI64($l4 + 1152)));
goto B1802;
B2076:
if ((($l49 < 1))) { goto B1802; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
goto B1802;
B2075:
if ((($l49 < 1))) { goto B1802; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1802:
$t610 = namespace\__loadI64($l1 + 424);
if ((!namespace\__ltu64(($l45 & 65535), $t610))) { goto B1797; }
$t612 = namespace\__loadI32($l1 + 416);
$l57 = $l45 & 65535;
$l43 = (namespace\__loadI32((($t612 + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l40 = $l47 | ((int)((($l43 & 1) === 0)));
if (((($l51 & $l40) !== 1))) { goto B2109; }
if (($l55)) { goto B2117; }
$l40 = 1;
$t616 = namespace\__loadI3216U($l1 + 638);
$t617 = namespace\__loadI32($l1 + 608);
if ((((((int)(($l57 === $t616))) | ((int)(($t617 !== 0)))) !== 1))) { goto B2109; }
B2117:
$l40 = 0;
B2109:
$l9 = ($l42 & 0xFFFFFFFF);
$l7 = $l43 & 128;
$t619 = namespace\__loadI32($l1 + 612);
if (((($l50 & ((int)(($t619 === 0)))) !== 1))) { goto B2131; }
if (($l7)) { goto B2131; }
$l5 = (F2657::run($l1));
if (((($l5 & 255) !== 1))) { goto B2131; }
$l58 = (F2658::run($l1, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF), 1, $l45, $l9, $l54));
goto B2130;
B2131:
$l58 = (F2649::run($l1, 1, $l45, $l47, $l9, $l54));
B2130:
if ((((($l40 & $l50) & 1) === 0))) { goto B2148; }
if (((namespace\__loadI32($l1 + 612)))) { goto B2148; }
if (($l7)) { goto B2148; }
namespace\__storeI64($l4 + 640, -5764607523034234880);
namespace\__storeI64($l4 + 632, $l44);
namespace\__storeI32($l4 + 628, 0);
namespace\__storeI32($l4 + 624, $l34);
$l7 = (namespace\f341(1248848, ($l4 + 624) & 0xFFFFFFFF));
$l5 = (namespace\__loadI64($l1 + 544));
if (((($l7 & 1) === 0))) { goto B2165; }
if (((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B2164; }
B2165:
if ((($l44 !== 1))) { goto B2148; }
if ((((namespace\__loadI328U($l34)) !== 112))) { goto B2148; }
if ((($l5 === 0))) { goto B2148; }
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2178; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2178:
$t640 = F2650::run($l1, $l58, $l45, 0);
$l37 = (namespace\__loadI64($l1 + 544));
$l5 = 0;
$l7 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === $l5))) { continue 3; }
$t643 = namespace\__loadI64($l1 + 544);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t643 ^ \PHP_INT_MIN)))) { goto B1796; }
$l9 = ((namespace\__loadI32($l1 + 536)) + $l7) & 0xFFFFFFFF;
$l35 = (namespace\__loadI3216U((($l9 + 4294967288) & 0xFFFFFFFF)));
$t647 = namespace\__loadI32((($l9 + 4294967292) & 0xFFFFFFFF));
$t648 = namespace\__loadI32($l9);
$t649 = F2649::run($l1, 1, $l35, 0, $t647, $t648);
$t650 = F2650::run($l1, $t649, $l35, 0);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B2164:
$l7 = (namespace\f69($l15, 12, 1748341143));
namespace\__storeI32($l7 + 8, $l54);
namespace\__storeI32($l7 + 4, $l9);
namespace\__storeI3216($l7, $l45);
B2148:
$t652 = namespace\__loadI32($l1 + 816);
if ((($l47 | ((int)(($t652 === 4294967295)))) & 1)) { goto B2215; }
if ((($l44 !== 5))) { goto B2219; }
if (((namespace\f21($l34, 1059228, 5)))) { goto B2219; }
$l7 = ((namespace\__loadI32($l1 + 832)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B1795; }
namespace\__storeI32($l1 + 832, $l7);
goto B2215;
B2219:
if (((namespace\__loadI32($l1 + 832)))) { goto B2215; }
$t661 = namespace\__loadI3216U($l24);
if ((($l57 !== $t661))) { goto B2235; }
namespace\__storeI32($l1 + 828, 0);
goto B2215;
B2235:
$t663 = namespace\__loadI3216U($l1 + 628);
if ((($l57 === $t663))) { goto B2242; }
$t665 = namespace\__loadI3216U($l1 + 630);
if ((($l57 !== ($t665 & 65535)))) { goto B2215; }
B2242:
$t667 = namespace\__loadI32($l1 + 784);
$l7 = (namespace\__loadI32($l1 + 828));
$l9 = ($t667 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l48 = (namespace\__loadI64($l1 + 792));
$l5 = $l7;
$l37 = ((($l5 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? $l48 : $l5;
$l5 = (\is_int($v64 = $l37 - $l5) ? $v64 : namespace\__sub64($l37, $l5));
$l59 = ($l37 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B2265; }
if (((namespace\__loadI32($l9)))) { goto B2264; }
$l59 = $l7;
B2265:
if (($l54)) { goto B2261; }
$l60 = 1;
goto B2260;
B2264:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B1794; }
namespace\__storeI32($l1 + 828, $l7);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B2261:
$l38 = namespace\__add64(($l53 & 4294967295), $l42);
$l61 = (namespace\__loadI32($l1 + 368));
$l52 = (namespace\__loadI64($l1 + 376));
$l50 = (namespace\__loadI32($l1 + 620));
$l54 = (namespace\__loadI32($l1 + 616));
$l62 = (namespace\__loadI32($l1 + 344));
$l41 = (namespace\__loadI64($l1 + 352));
$l60 = 1;
$l63 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l42 === $l38))) { goto B2302; }
if ((!(($l42 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B2302; }
$l7 = ($l62 + (namespace\__mul32((($l42 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$l51 = (namespace\__loadI32($l7));
if ((((((int)(($l51 === $l54))) | ((int)(($l51 === $l50)))) !== 1))) { goto B2309; }
$l9 = (namespace\__loadI32($l7 + 8));
if ((($l9 === 0))) { goto B2309; }
$l7 = (namespace\__loadI32($l7 + 4));
$l5 = (\is_int($v64 = $l52 - $l7) ? $v64 : namespace\__sub64($l52, $l7));
$l37 = ((($l52 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l7 = ($l61 + $l7) & 0xFFFFFFFF;
$l5 = $l9;
$l35 = 0;
$l36 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B2328; }
if ((($l37 === 0))) { goto B2328; }
$l39 = (((namespace\__loadI328U($l7)) + 4294967248) & 0xFFFFFFFF) & 255;
$l9 = (int)(($l39 < 10));
if (($l9)) { goto B2336; }
if (((($l35 & 1) === 0))) { goto B2335; }
goto B2327;
B2336:
if ((($l36 > 99999))) { goto B2335; }
$l36 = (((($l36 * 10) & 0xFFFFFFFF)) + $l39) & 0xFFFFFFFF;
B2335:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l37 = (\is_int($v64 = $l37 + -1) ? $v64 : namespace\__add64($l37, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l35 = $l9;
continue 1;
}
B2328:
if (((($l35 & 1) === 0))) { goto B2309; }
B2327:
if ((($l51 !== $l50))) { goto B2360; }
$l60 = ($l36) ? ((($l36 < 1000)) ? $l36 : 1000) : $l60;
goto B2309;
B2360:
$l63 = (($l36 < 65534)) ? $l36 : 65534;
B2309:
$l42 = (\is_int($v64 = $l42 + 1) ? $v64 : namespace\__add64($l42, 1));
continue 1;
}
B2302:
if (($l63)) { goto B2372; }
namespace\__storeI328($l1 + 853, 1);
goto B2260;
B2372:
if ((($l63 === 1))) { goto B2260; }
if ((($l59 > 999))) { goto B2260; }
$l7 = ($l59 + $l60) & 0xFFFFFFFF;
$l37 = ((($l7 < 1000)) ? $l7 : 1000);
if ((!(($l48 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B2382; }
F2294::run($l22, (\is_int($v64 = $l37 - $l48) ? $v64 : namespace\__sub64($l37, $l48)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(((namespace\__loadI64($l1 + 792)) ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B2388; }
namespace\__storeI32((namespace\f69($l22, 4, 1748341143)), 0);
continue 1;
}
B2388:
$l59 = (namespace\__loadI32($l1 + 828));
B2382:
$l5 = $l59;
$l37 = ((($l5 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN))) ? $l37 : $l5;
$l7 = ($l59 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === $l5))) { goto B2405; }
$l38 = (namespace\__loadI64($l1 + 792));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1793; }
$l9 = (namespace\__loadI32($l1 + 784));
$t708 = namespace\__loadI32((($l9 + $l7) & 0xFFFFFFFF));
if ((($l63 <= $t708))) { goto B2414; }
if ((((namespace\__loadI64($l1 + 800)) !== 0))) { goto B2420; }
namespace\__store24($l4 + 1176, 0, $l38, $l9);
namespace\f579(($l4 + 1176) & 0xFFFFFFFF, $l38, $l38, 1748341143);
$l9 = (namespace\__loadI32($l4 + 1176));
$l38 = (namespace\__loadI64($l4 + 1184));
namespace\__store24($l1 + 784, (namespace\__loadI64($l4 + 1192)), $l38, $l9);
B2420:
namespace\__storeI32((($l9 + $l7) & 0xFFFFFFFF), $l63);
B2414:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B2405:
$l59 = (namespace\__loadI32($l1 + 828));
B2260:
if ((($l59 > 99999))) { goto B2215; }
namespace\__storeI32($l1 + 828, ($l59 + $l60) & 0xFFFFFFFF);
B2215:
if (((($l40 & 1) === 0))) { goto B2455; }
$l7 = (F2650::run($l1, $l58, $l45, $l47));
if ((($l55 === 0))) { goto B2454; }
$l9 = 0;
if ((($l44 !== 5))) { goto B2463; }
$l9 = (int)(((namespace\f21($l34, 1058842, 5)) === 0));
B2463:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2469; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2469:
if ((($l9 === 0))) { continue 2; }
F2642::run(($l4 + 88) & 0xFFFFFFFF, $l2, $l33, 1248536);
$l5 = (namespace\__loadI64($l4 + 96));
$l37 = (namespace\__loadI64($l4 + 88));
if ((!(($l33 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B2480; }
if (((($l7 & 1) === 0))) { goto B2485; }
F2640::run($l1, $l2, $l33, $l37, 0);
B2485:
if (((namespace\__loadI32($l1 + 612)))) { goto B2480; }
if (((($l6 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1784; }
$l9 = ($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t732 = namespace\__loadI328S($l9);
if (((($t732 >= 0x80000000 ? $t732 - 0x100000000 : $t732) <= namespace\__s32(4294967231)))) { goto B1783; }
if ((($l37 === $l6))) { goto B2499; }
$t735 = namespace\__loadI328S((($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t735 >= 0x80000000 ? $t735 - 0x100000000 : $t735) <= namespace\__s32(4294967231)))) { goto B1782; }
B2499:
namespace\__storeI64($l4 + 544, -5764607523034234880);
namespace\__storeI32($l4 + 532, 0);
namespace\__storeI32($l4 + 528, $l9);
$l38 = (\is_int($v64 = $l37 - $l33) ? $v64 : namespace\__sub64($l37, $l33));
namespace\__storeI64($l4 + 536, $l38);
namespace\f65(($l4 + 64) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 832, $l33);
$l37 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 824, $l37);
namespace\__storeI64($l4 + 816, (namespace\__loadI64($l4 + 64)));
$l37 = (($l33 < -6917529027641081856)) ? (((($l33 >> 56) & 255)) & 31) : $l37;
if ((($l33 < 1))) { goto B2521; }
namespace\f64(($l4 + 816) & 0xFFFFFFFF);
B2521:
if ((($l37 === 0))) { goto B2480; }
F710::run(($l4 + 40) & 0xFFFFFFFF, $l9, $l38, 1748341143);
$l33 = (namespace\__loadI64($l4 + 40));
$l37 = (namespace\__loadI64($l4 + 48));
$l38 = (namespace\__loadI64($l4 + 56));
$l9 = (namespace\f69($l13, 24, 1748341143));
namespace\__storeI64($l9 + 16, $l38);
namespace\__storeI64($l9 + 8, $l37);
namespace\__storeI64($l9, $l33);
B2480:
if (((($l7 & 1) === 0))) { goto B2453; }
F2656::run($l1);
$l33 = $l5;
continue 2;
B2455:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { continue 2; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
continue 2;
B2454:
$t749 = namespace\__loadI3216U($l1 + 624);
if ((($l57 !== $t749))) { goto B2554; }
F2648::run($l1);
goto B2553;
B2554:
$t751 = namespace\__loadI3216U($l1 + 626);
if ((($l57 !== $t751))) { goto B2553; }
if ((((namespace\__loadI32($l1 + 836)) !== 4294967295))) { goto B2553; }
if (((namespace\__loadI328U($l1 + 855)) & 1)) { goto B2553; }
if (((namespace\__loadI32($l1 + 600)))) { goto B2553; }
namespace\__storeI32($l1 + 836, $l58);
namespace\__storeI64($l1 + 840, 0);
namespace\__storeI32($l1 + 704, $l58);
namespace\__storeI64($l1 + 696, (namespace\__loadI64($l1 + 376)));
namespace\__storeI64($l1 + 688, (namespace\__loadI64($l1 + 352)));
namespace\__storeI64($l1 + 680, (namespace\__loadI64($l1 + 280)));
B2553:
if (($l46)) { goto B2583; }
if (((namespace\f21($l34, 1058353, 3)))) { goto B2583; }
namespace\__storeI328($l1 + 642, 1);
B2583:
if (((($l43 & 4) === 0))) { goto B2591; }
namespace\__storeI64($l4 + 616, -5764607523034234880);
namespace\__storeI32($l4 + 604, 0);
namespace\__storeI32($l4 + 600, $l34);
namespace\__storeI64($l4 + 608, $l44);
F2642::run(($l4 + 224) & 0xFFFFFFFF, $l2, $l33, ($l4 + 600) & 0xFFFFFFFF);
$l37 = (namespace\__loadI64($l4 + 232));
$l5 = (namespace\__loadI64($l4 + 224));
if ((($l44 !== 8))) { goto B2603; }
if (((namespace\f21($l34, 1060973, 8)))) { goto B2603; }
if ((!(($l33 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2603; }
if ((!(($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1792; }
$l9 = (namespace\__loadI328U((($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 !== 13))) { goto B2614; }
$l38 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
if (((($l38 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2613; }
$l33 = $l38;
goto B2603;
B2614:
$l33 = namespace\__add64($l33, (((int)(($l9 === 10)))));
goto B2603;
B2613:
if ((!(($l38 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1791; }
$l33 = (((namespace\__loadI328U((($l25 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 10)) ? ((\is_int($v64 = $l33 + 2) ? $v64 : namespace\__add64($l33, 2))) : $l38;
B2603:
namespace\__storeI64($l4 + 592, -5764607523034234880);
namespace\__storeI64($l4 + 584, $l44);
namespace\__storeI32($l4 + 580, 0);
namespace\__storeI32($l4 + 576, $l34);
$l35 = (int)(!(($l33 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
if (((($l7 ^ 4294967295) | $l35) & 1)) { goto B2637; }
$t779 = F2641::run(($l4 + 576) & 0xFFFFFFFF);
F2640::run($l1, $l2, $l33, $l5, $t779);
B2637:
$l9 = 0;
if ((($l44 !== 5))) { goto B2649; }
$l9 = (namespace\f21($l34, 1058842, 5));
if (($l35)) { goto B2654; }
if (($l9)) { goto B2654; }
if ((((namespace\__loadI32($l1 + 612)) === 0))) { goto B2648; }
B2654:
$l9 = (int)(((namespace\f21($l34, 1058934, 5)) === 0));
B2649:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2666; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2666:
$t789 = namespace\__loadI32($l1 + 612);
if (((($l9 & ((int)(($t789 === 0)))) === 0))) { goto B2645; }
if (($l35)) { goto B2645; }
$l38 = (namespace\__loadI64($l1 + 16));
$t793 = namespace\__loadI64($l1 + 8);
if (((((($l38 < -6917529027641081856)) ? (((($l38 >> 56) & 255)) & 31) : $t793) !== 0))) { goto B2645; }
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1787; }
$l9 = ($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t796 = namespace\__loadI328S($l9);
if (((($t796 >= 0x80000000 ? $t796 - 0x100000000 : $t796) <= namespace\__s32(4294967231)))) { goto B1786; }
if ((($l5 === $l6))) { goto B2688; }
$t799 = namespace\__loadI328S((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t799 >= 0x80000000 ? $t799 - 0x100000000 : $t799) <= namespace\__s32(4294967231)))) { goto B1785; }
B2688:
F710::run(($l4 + 200) & 0xFFFFFFFF, $l9, (\is_int($v64 = $l5 - $l33) ? $v64 : namespace\__sub64($l5, $l33)), 1748341143);
$l5 = (namespace\__loadI64($l4 + 216));
namespace\__storeI64($l4 + 856, $l5);
$l33 = (namespace\__loadI64($l4 + 208));
namespace\__storeI64($l4 + 848, $l33);
namespace\__storeI64($l4 + 840, (namespace\__loadI64($l4 + 200)));
if (((namespace\f325(($l4 + 840) & 0xFFFFFFFF, 1248776)) & 1)) { goto B2647; }
$l5 = (namespace\__loadI64($l4 + 856));
namespace\__storeI64($l4 + 1192, $l5);
namespace\__storeI64($l4 + 1184, (namespace\__loadI64($l4 + 848)));
namespace\__storeI64($l4 + 1176, (namespace\__loadI64($l4 + 840)));
if ((($l5 > 0))) { goto B2715; }
if ((($l5 !== -5764607523034234880))) { goto B2714; }
B2715:
namespace\f115(($l4 + 1176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 1192));
B2714:
$l33 = (namespace\__loadI64($l4 + 1184));
$l9 = (namespace\__loadI32($l4 + 1180));
$l35 = (namespace\__loadI32($l4 + 1176));
goto B2646;
B2648:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2733; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2733:
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1790; }
$l9 = ($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t818 = namespace\__loadI328S($l9);
if (((($t818 >= 0x80000000 ? $t818 - 0x100000000 : $t818) <= namespace\__s32(4294967231)))) { goto B1789; }
if ((($l5 === $l6))) { goto B2745; }
$t821 = namespace\__loadI328S((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t821 >= 0x80000000 ? $t821 - 0x100000000 : $t821) <= namespace\__s32(4294967231)))) { goto B1788; }
B2745:
namespace\__storeI64($l4 + 568, -5764607523034234880);
namespace\__storeI32($l4 + 556, 0);
namespace\__storeI32($l4 + 552, $l9);
$l38 = (\is_int($v64 = $l5 - $l33) ? $v64 : namespace\__sub64($l5, $l33));
namespace\__storeI64($l4 + 560, $l38);
namespace\f65(($l4 + 128) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 144));
namespace\__storeI64($l4 + 880, $l5);
$l33 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 872, $l33);
namespace\__storeI64($l4 + 864, (namespace\__loadI64($l4 + 128)));
$l33 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l33;
if ((($l5 < 1))) { goto B2767; }
namespace\f64(($l4 + 864) & 0xFFFFFFFF);
B2767:
if ((($l33 === 0))) { goto B2645; }
F710::run(($l4 + 104) & 0xFFFFFFFF, $l9, $l38, 1748341143);
$l5 = (namespace\__loadI64($l4 + 104));
$l33 = (namespace\__loadI64($l4 + 112));
$l38 = (namespace\__loadI64($l4 + 120));
$l9 = (namespace\f69($l13, 24, 1748341143));
namespace\__storeI64($l9 + 16, $l38);
namespace\__storeI64($l9 + 8, $l33);
namespace\__storeI64($l9, $l5);
goto B2645;
B2647:
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l33;
namespace\f93(($l4 + 1176) & 0xFFFFFFFF, $l5);
F2659::run(($l4 + 840) & 0xFFFFFFFF, 0, $l5, 0, ($l4 + 1176) & 0xFFFFFFFF);
$l34 = (namespace\__loadI32($l4 + 1176));
$l5 = (namespace\__loadI64($l4 + 1184));
F706::run(($l4 + 176) & 0xFFFFFFFF, (($l5 === 0)) ? 1299584 : $l34, $l5);
$l5 = (namespace\__loadI64($l4 + 192));
$l33 = (namespace\__loadI64($l4 + 184));
$l9 = (namespace\__loadI32($l4 + 180));
$l35 = (namespace\__loadI32($l4 + 176));
if ((((namespace\__loadI64($l4 + 1192)) === 0))) { goto B2646; }
namespace\f80($l34);
B2646:
if ((((namespace\__loadI64($l4 + 856)) < 1))) { goto B2809; }
namespace\f64(($l4 + 840) & 0xFFFFFFFF);
B2809:
namespace\__storeI64($l4 + 952, $l5);
namespace\__storeI64($l4 + 944, $l33);
namespace\__storeI32($l4 + 940, $l9);
namespace\__storeI32($l4 + 936, $l35);
namespace\f65(($l4 + 152) & 0xFFFFFFFF, ($l4 + 936) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 168));
namespace\__storeI64($l4 + 928, $l5);
$l33 = (namespace\__loadI64($l4 + 160));
namespace\__storeI64($l4 + 920, $l33);
namespace\__storeI64($l4 + 912, (namespace\__loadI64($l4 + 152)));
if ((((namespace\__loadI64($l4 + 952)) < 1))) { goto B2828; }
namespace\f64(($l4 + 936) & 0xFFFFFFFF);
B2828:
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l33) === 0))) { goto B2834; }
if ((((namespace\__loadI64($l1 + 16)) < 1))) { goto B2837; }
namespace\f64($l1);
B2837:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l4 + 928)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l4 + 920)));
namespace\__storeI64($l1, (namespace\__loadI64($l4 + 912)));
goto B2645;
B2834:
if ((($l5 < 1))) { goto B2645; }
namespace\f64(($l4 + 912) & 0xFFFFFFFF);
B2645:
if (((($l7 & 1) === 0))) { goto B2855; }
F2656::run($l1);
$l33 = $l37;
continue 2;
B2855:
F2660::run($l1);
$l33 = $l37;
continue 2;
B2591:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { continue 2; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
continue 2;
B2453:
F2660::run($l1);
$l33 = $l5;
continue 2;
B1801:
namespace\f48(2033683269, 21);
namespace\__trap();
B1800:
namespace\f48(2033683269, 26);
namespace\__trap();
B1799:
namespace\f48(2033683269, 49);
namespace\__trap();
B1798:
namespace\f48(2033683269, 77);
namespace\__trap();
B1797:
namespace\f48(874170571, 1762);
namespace\__trap();
B1796:
namespace\f48(874170571, 1898);
namespace\__trap();
B1795:
namespace\f45(874170571, 1938);
namespace\__trap();
B1794:
namespace\f45(874170571, 1992);
namespace\__trap();
B1793:
namespace\f48(874170571, 2078);
namespace\__trap();
B1792:
namespace\f48(874170571, 2181);
namespace\__trap();
B1791:
namespace\f48(874170571, 2197);
namespace\__trap();
B1790:
namespace\f48(874170571, 2253);
namespace\__trap();
B1789:
namespace\f52(874170571, 2253);
namespace\__trap();
B1788:
namespace\f52(874170571, 2253);
namespace\__trap();
B1787:
namespace\f48(874170571, 2290);
namespace\__trap();
B1786:
namespace\f52(874170571, 2290);
namespace\__trap();
B1785:
namespace\f52(874170571, 2290);
namespace\__trap();
B1784:
namespace\f48(874170571, 2358);
namespace\__trap();
B1783:
namespace\f52(874170571, 2358);
namespace\__trap();
B1782:
namespace\f52(874170571, 2358);
namespace\__trap();
B1209:
if ((($l41 === $l6))) { goto B2936; }
$t858 = namespace\__loadI328S((($l25 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t858 >= 0x80000000 ? $t858 - 0x100000000 : $t858) <= namespace\__s32(4294967231)))) { goto B1207; }
B2936:
F710::run(($l4 + 360) & 0xFFFFFFFF, $l7, (\is_int($v64 = $l41 - $l5) ? $v64 : namespace\__sub64($l41, $l5)), 1552335863);
$l53 = (namespace\__loadI64($l4 + 376));
namespace\__storeI64($l4 + 1144, $l53);
namespace\__storeI64($l4 + 1136, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 1128, (namespace\__loadI64($l4 + 360)));
F284::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 1128) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 352));
$l56 = (namespace\__loadI64($l4 + 344));
$l7 = (namespace\__loadI32($l4 + 340));
$l9 = (namespace\__loadI32($l4 + 336));
if ((($l53 < 1))) { goto B2960; }
namespace\f64(($l4 + 1128) & 0xFFFFFFFF);
B2960:
namespace\__storeI64($l4 + 1160, $l56);
namespace\__storeI32($l4 + 1156, $l7);
namespace\__storeI32($l4 + 1152, $l9);
namespace\__storeI64($l4 + 1168, $l5);
$l54 = (F2654::run($l1, ($l4 + 1152) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B1208; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1208:
$l51 = $l54 & 65535;
$l7 = ((((($l6 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN))) ? $l6 : $l52) & 0xFFFFFFFF);
$l35 = ($l26 + $l7) & 0xFFFFFFFF;
$l9 = ($l27 + $l7) & 0xFFFFFFFF;
$l7 = ($l25 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l41))) { goto B2982; }
$l56 = (namespace\__loadI64($l1 + 376));
$l40 = 0;
$l41 = $l6;
goto B1206;
B2982:
$l40 = ((namespace\__loadI328U($l7)) + 4294967287) & 0xFFFFFFFF;
if ((($l40 > 23))) { goto B2991; }
if ((((((1 << ($l40 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B2991; }
$l35 = ($l35 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l41 = $l33;
continue 1;
B2991:
break;
}
$l56 = (namespace\__loadI64($l1 + 376));
$l40 = 0;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1206; }
if ((((namespace\__loadI328U((($l25 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 61))) { goto B1206; }
$l5 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l33 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B3020; }
$l41 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = (namespace\__loadI328U($l9));
if ((((($l7 + 4294967287) & 0xFFFFFFFF) < 2))) { goto B3019; }
if ((((($l7 + 4294967284) & 0xFFFFFFFF) < 2))) { goto B3019; }
$t883 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t883 === 0) { goto B3019; } elseif ($t883 === 1) { goto B3031; } elseif ($t883 === 2) { goto B3030; } else { goto B3032; }
B3032:
if ((($l7 === 39))) { goto B3030; }
B3031:
$l52 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l33 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3044; }
$l33 = $l52;
goto B3041;
B3044:
$l7 = (namespace\__loadI328U($l9));
$l35 = ($l7 + 4294967287) & 0xFFFFFFFF;
if ((($l35 > 23))) { goto B3050; }
if ((((1 << ($l35 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B3041; }
B3050:
if ((($l7 === 62))) { goto B3041; }
$l41 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
if ((($l7 !== 47))) { goto B3062; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3062; }
if ((((namespace\__loadI328U((($l9 + 1) & 0xFFFFFFFF))) === 62))) { goto B3041; }
B3062:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l33 = $l41;
continue 1;
}
B3041:
F2659::run($l2, $l5, $l33, 1, $l21);
$l5 = (namespace\__loadI64($l1 + 376));
$l41 = (\is_int($v64 = $l5 - $l56) ? $v64 : namespace\__sub64($l5, $l56));
if (((($l5 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B3077; }
$l40 = ($l41 & 0xFFFFFFFF);
goto B3020;
B3077:
namespace\f45(776167931, 423);
namespace\__trap();
B3030:
$l33 = ((($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l41;
$l9 = 0;
$l41 = namespace\__add64(((\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1))), 2);
$l5 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l55 = (int)(!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l55)) { goto B3099; }
$l40 = (namespace\__loadI328U($l35));
if ((($l40 !== $l7))) { goto B3098; }
$l33 = $l5;
B3099:
$l5 = (\is_int($v64 = $l33 - $l41) ? $v64 : namespace\__sub64($l33, $l41));
F2661::run($l1, $l5);
if (($l9 & 1)) { goto B3112; }
$l40 = 0;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B3093; }
if ((($l41 === $l6))) { goto B3111; }
$t902 = namespace\__loadI328S((($l25 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t902 >= 0x80000000 ? $t902 - 0x100000000 : $t902) > namespace\__s32(4294967231)))) { goto B3111; }
namespace\f52(776167931, 304);
namespace\__trap();
B3112:
$l5 = (namespace\__loadI64($l1 + 376));
F2659::run($l2, $l41, $l33, 1, $l21);
$l41 = (namespace\__loadI64($l1 + 376));
$l5 = (\is_int($v64 = $l41 - $l5) ? $v64 : namespace\__sub64($l41, $l5));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3095; }
namespace\f45(776167931, 335);
namespace\__trap();
B3111:
if ((($l33 === $l6))) { goto B3137; }
$t908 = namespace\__loadI328S((($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t908 >= 0x80000000 ? $t908 - 0x100000000 : $t908) <= namespace\__s32(4294967231)))) { goto B3094; }
B3137:
namespace\f94($l21, ($l25 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5);
$l40 = ($l5 & 0xFFFFFFFF);
goto B3093;
B3098:
$l35 = ($l35 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l9 = ((int)(($l40 === 38))) | $l9;
continue 1;
}
B3095:
$l40 = ($l5 & 0xFFFFFFFF);
goto B3093;
B3094:
namespace\f52(776167931, 304);
namespace\__trap();
B3093:
if (($l55)) { goto B3020; }
$t911 = namespace\__loadI328U((($l25 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l33 = namespace\__add64($l33, (((int)(($t911 === $l7)))));
B3020:
$l41 = $l33;
goto B1206;
B3019:
$l35 = ($l35 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l5 = $l41;
continue 1;
}
B1207:
namespace\f52(776167931, 156);
namespace\__trap();
B1206:
if (($l45 & 1)) { goto B3179; }
$l5 = (namespace\__loadI64($l1 + 352));
$l52 = (\is_int($v64 = $l5 - $l42) ? $v64 : namespace\__sub64($l5, $l42));
if (((($l5 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B3184; }
if ((((15 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B3190; }
$l7 = ((namespace\__loadI32($l20)) + $l39) & 0xFFFFFFFF;
$l5 = namespace\__add64($l49, (((($l42 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l42));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((((int)(($l5 === 0))) === 0))) { goto B3198; }
$l45 = 0;
goto B3178;
B3198:
$l9 = (namespace\__loadI32($l7));
$l7 = ($l7 + 12) & 0xFFFFFFFF;
if ((($l9 !== $l51))) { continue 1; }
break;
}
$l45 = 0;
continue 1;
B3190:
$l7 = (namespace\__loadI32($l1 + 596));
if ((($l7 !== 4294967295))) { goto B3183; }
$l52 = (namespace\__loadI64($l1 + 520));
if (((((int)(((namespace\__loadI64($l1 + 528)) === 0))) === 0))) { goto B3222; }
if ((($l52 === 0))) { goto B3221; }
$l7 = (namespace\__loadI32($l1 + 512));
namespace\__store24($l4 + 1176, 0, $l52, $l7);
namespace\f579(($l4 + 1176) & 0xFFFFFFFF, $l52, $l52, 1552335863);
$l7 = (namespace\__loadI32($l4 + 1176));
$l5 = (namespace\__loadI64($l4 + 1184));
namespace\__store24($l1 + 512, (namespace\__loadI64($l4 + 1192)), $l5, $l7);
B3222:
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l52 === 0))) { goto B3246; }
namespace\__storeI32((((namespace\__loadI32($l19)) + $l7) & 0xFFFFFFFF), 0);
$l52 = (\is_int($v64 = $l52 + -1) ? $v64 : namespace\__add64($l52, -1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B3246:
$l5 = (namespace\__loadI64($l1 + 352));
B3221:
$l50 = 1;
goto B3182;
B3184:
namespace\f45(776167931, 435);
namespace\__trap();
B3183:
$l50 = ($l7 + 1) & 0xFFFFFFFF;
B3182:
namespace\__storeI32($l1 + 596, $l50);
$l64 = ((($l42 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l42;
$l53 = $l42;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 === $l64))) { goto B3179; }
$t934 = namespace\__loadI64($l1 + 352);
if ((!(($l53 ^ \PHP_INT_MIN) < ($t934 ^ \PHP_INT_MIN)))) { goto B3177; }
$l5 = (namespace\__loadI64($l1 + 520));
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 344)) + (namespace\__mul32((($l53 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF)));
$l52 = $l9;
if (((($l52 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3279; }
F2294::run($l19, namespace\__add64(((\is_int($v64 = $l52 - $l5) ? $v64 : namespace\__sub64($l52, $l5))), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (namespace\__loadI64($l1 + 520));
if (((($l52 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3279; }
namespace\__storeI32((namespace\f69($l19, 4, 1552335863)), 0);
continue 1;
}
B3279:
if ((!(($l52 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1202; }
$l7 = (namespace\__loadI32($l19));
if ((((namespace\__loadI64($l1 + 528)) !== 0))) { goto B3304; }
namespace\__store24($l4 + 1176, 0, $l5, $l7);
namespace\f579(($l4 + 1176) & 0xFFFFFFFF, $l5, $l5, 1552335863);
$l7 = (namespace\__loadI32($l4 + 1176));
$l5 = (namespace\__loadI64($l4 + 1184));
namespace\__store24($l1 + 512, (namespace\__loadI64($l4 + 1192)), $l5, $l7);
B3304:
namespace\__storeI32((($l7 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l50);
$l53 = (\is_int($v64 = $l53 + 1) ? $v64 : namespace\__add64($l53, 1));
continue 1;
}
B3179:
$l5 = (namespace\__loadI64($l1 + 520));
$l52 = $l54 & 65535;
if (((($l52 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3328; }
F2294::run($l19, namespace\__add64(((\is_int($v64 = $l52 - $l5) ? $v64 : namespace\__sub64($l52, $l5))), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (namespace\__loadI64($l1 + 520));
if (((($l52 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3328; }
namespace\__storeI32((namespace\f69($l19, 4, 1552335863)), 0);
continue 1;
}
B3328:
if ((!(($l52 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1201; }
$l45 = 1;
$l7 = (namespace\__loadI32($l19));
$l9 = ($l51 << (2 & 31)) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($l7 + $l9) & 0xFFFFFFFF))) === $l50))) { continue 1; }
if ((((namespace\__loadI64($l1 + 528)) !== 0))) { goto B3355; }
namespace\__store24($l4 + 1176, 0, $l5, $l7);
namespace\f579(($l4 + 1176) & 0xFFFFFFFF, $l5, $l5, 1552335863);
$l7 = (namespace\__loadI32($l4 + 1176));
$l5 = (namespace\__loadI64($l4 + 1184));
namespace\__store24($l1 + 512, (namespace\__loadI64($l4 + 1192)), $l5, $l7);
B3355:
namespace\__storeI32((($l7 + $l9) & 0xFFFFFFFF), $l50);
$l45 = 1;
B3178:
$l7 = (namespace\f69($l20, 12, 1552335863));
namespace\__storeI32($l7 + 8, $l40);
namespace\__storeI6432($l7 + 4, $l56);
namespace\__storeI32($l7, $l51);
continue 1;
B3177:
break;
}
namespace\f48(776167931, 543);
namespace\__trap();
B1202:
namespace\f48(776167931, 584);
namespace\__trap();
B1201:
namespace\f48(776167931, 640);
namespace\__trap();
B1084:
namespace\f52(874170571, 1483);
namespace\__trap();
B1083:
namespace\f52(874170571, 1483);
namespace\__trap();
B1082:
namespace\f48(874170571, 1483);
namespace\__trap();
B1081:
namespace\f52(874170571, 1473);
namespace\__trap();
B1080:
namespace\f52(874170571, 1473);
namespace\__trap();
B146:
$l38 = ((($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l37;
$l35 = ($l37 & 0xFFFFFFFF);
$l7 = ($l25 + $l35) & 0xFFFFFFFF;
$l5 = $l37;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === $l5))) { goto B3417; }
if (((F2342::run((namespace\__loadI328U($l7)))) & 1)) { goto B3416; }
$l38 = $l5;
B3417:
$l5 = ((($l38 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l38;
$l34 = ($l38 & 0xFFFFFFFF);
$l7 = ($l25 + $l34) & 0xFFFFFFFF;
$l33 = $l38;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l33))) { goto B3433; }
$l33 = $l6;
goto B3430;
B3433:
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
break;
}
B3430:
if ((!(($l37 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { continue 2; }
if ((($l37 === $l6))) { goto B3457; }
$t974 = namespace\__loadI328S((($l25 + $l35) & 0xFFFFFFFF));
if (((($t974 >= 0x80000000 ? $t974 - 0x100000000 : $t974) <= namespace\__s32(4294967231)))) { goto B3456; }
B3457:
if ((($l38 === $l6))) { goto B3464; }
$t977 = namespace\__loadI328S((($l25 + $l34) & 0xFFFFFFFF));
if (((($t977 >= 0x80000000 ? $t977 - 0x100000000 : $t977) <= namespace\__s32(4294967231)))) { goto B3455; }
B3464:
$l5 = (\is_int($v64 = $l38 - $l37) ? $v64 : namespace\__sub64($l38, $l37));
$l7 = ($l25 + $l35) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l1 + 612)) === 0))) { goto B3473; }
namespace\__storeI64($l4 + 808, -5764607523034234880);
namespace\__storeI64($l4 + 800, $l5);
namespace\__storeI32($l4 + 796, 0);
namespace\__storeI32($l4 + 792, $l7);
if (((((F421::run(($l4 + 792) & 0xFFFFFFFF, 1248944)) & 1) === 0))) { continue 2; }
$l9 = (namespace\__loadI32($l1 + 612));
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l9))) { goto B3454; }
namespace\__storeI32($l1 + 612, $l7);
if (($l7)) { continue 2; }
F2662::run($l1, 1248944);
continue 2;
B3473:
if ((((namespace\__loadI32($l1 + 816)) !== 4294967295))) { goto B3495; }
$l9 = 0;
goto B3451;
B3495:
namespace\__storeI64($l4 + 784, -5764607523034234880);
namespace\__storeI64($l4 + 776, $l5);
namespace\__storeI32($l4 + 772, 0);
namespace\__storeI32($l4 + 768, $l7);
$l9 = (F421::run(($l4 + 768) & 0xFFFFFFFF, 1249184));
if ((((namespace\__loadI32($l1 + 816)) === 4294967295))) { goto B3451; }
namespace\__storeI64($l4 + 760, -5764607523034234880);
namespace\__storeI64($l4 + 752, $l5);
namespace\__storeI32($l4 + 748, 0);
namespace\__storeI32($l4 + 744, $l7);
if (((F421::run(($l4 + 744) & 0xFFFFFFFF, 1248896)) & 1)) { goto B3516; }
namespace\__storeI64($l4 + 736, -5764607523034234880);
namespace\__storeI64($l4 + 728, $l5);
namespace\__storeI32($l4 + 724, 0);
namespace\__storeI32($l4 + 720, $l7);
$l35 = (F421::run(($l4 + 720) & 0xFFFFFFFF, 1248992));
namespace\__storeI64($l4 + 712, -5764607523034234880);
namespace\__storeI64($l4 + 704, $l5);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI32($l4 + 696, $l7);
F2662::run($l1, ($l4 + 696) & 0xFFFFFFFF);
if (($l35 & 1)) { goto B3515; }
goto B3450;
B3516:
namespace\__storeI64($l4 + 712, -5764607523034234880);
namespace\__storeI64($l4 + 704, $l5);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI32($l4 + 696, $l7);
F2662::run($l1, ($l4 + 696) & 0xFFFFFFFF);
B3515:
if ((((namespace\__loadI32($l1 + 832)) === 0))) { goto B3453; }
namespace\__storeI64($l4 + 688, -5764607523034234880);
namespace\__storeI64($l4 + 680, $l5);
namespace\__storeI32($l4 + 676, 0);
namespace\__storeI32($l4 + 672, $l7);
if (((((F421::run(($l4 + 672) & 0xFFFFFFFF, 1248992)) & 1) === 0))) { continue 2; }
$l7 = (namespace\__loadI32($l1 + 832));
$l9 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l7))) { goto B3452; }
namespace\__storeI32($l1 + 832, $l9);
continue 2;
B3456:
namespace\f52(874170571, 828);
namespace\__trap();
B3455:
namespace\f52(874170571, 828);
namespace\__trap();
B3454:
namespace\f45(874170571, 849);
namespace\__trap();
B3453:
namespace\__storeI64($l1 + 584, 0);
namespace\__storeI32($l1 + 816, 4294967295);
continue 2;
B3452:
namespace\f45(874170571, 909);
namespace\__trap();
B3451:
namespace\__storeI64($l4 + 712, -5764607523034234880);
namespace\__storeI64($l4 + 704, $l5);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI32($l4 + 696, $l7);
F2662::run($l1, ($l4 + 696) & 0xFFFFFFFF);
B3450:
if (((($l9 & 1) === 0))) { goto B3583; }
if ((((namespace\__loadI32($l1 + 832)) === 0))) { goto B3582; }
B3583:
$l9 = (namespace\__loadI32($l1 + 816));
goto B3581;
B3582:
$t1005 = F2645::run($l1);
$l9 = (namespace\__loadI32($l1 + 816));
if ((($t1005 !== $l9))) { goto B3581; }
if (((((F2646::run($l1)) & 1) === 0))) { continue 2; }
namespace\__storeI64($l1 + 808, $l33);
namespace\__storeI328($l0 + 20, 1);
namespace\__storeI328($l0, 1);
$l5 = (namespace\__loadI64($l1 + 648));
namespace\__storeI64($l10, $l5);
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l1 + 656)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l1 + 664)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l1 + 672)));
namespace\__storeI32($l0 + 16, (namespace\__loadI32($l1 + 824)));
namespace\__storeI6432($l0 + 12, $l5);
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l1 + 816)));
goto B143;
B3581:
if ((($l9 !== 4294967295))) { continue 2; }
if (((namespace\__loadI32($l1 + 824)))) { continue 2; }
if ((((namespace\__loadI32($l1 + 836)) === 4294967295))) { continue 2; }
if (((namespace\__loadI328U($l1 + 855)) & 1)) { continue 2; }
if (((namespace\__loadI32($l1 + 600)))) { continue 2; }
if (((((int)(((namespace\__loadI64($l1 + 472)) === 0))) === 0))) { continue 2; }
$t1027 = F2645::run($l1);
$t1028 = namespace\__loadI32($l1 + 836);
if ((($t1027 !== $t1028))) { continue 2; }
namespace\__storeI64($l4 + 1192, -5764607523034234880);
namespace\__storeI64($l4 + 1184, $l5);
namespace\__storeI32($l4 + 1180, 0);
namespace\__storeI32($l4 + 1176, $l7);
if (((F421::run(($l4 + 1176) & 0xFFFFFFFF, 1248536)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1168, -5764607523034234880);
namespace\__storeI64($l4 + 1160, $l5);
namespace\__storeI32($l4 + 1156, 0);
namespace\__storeI32($l4 + 1152, $l7);
if (((F421::run(($l4 + 1152) & 0xFFFFFFFF, 1248680)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1144, -5764607523034234880);
namespace\__storeI64($l4 + 1136, $l5);
namespace\__storeI32($l4 + 1132, 0);
namespace\__storeI32($l4 + 1128, $l7);
if (((F421::run(($l4 + 1128) & 0xFFFFFFFF, 1248584)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1120, -5764607523034234880);
namespace\__storeI64($l4 + 1112, $l5);
namespace\__storeI32($l4 + 1108, 0);
namespace\__storeI32($l4 + 1104, $l7);
if (((F421::run(($l4 + 1104) & 0xFFFFFFFF, 1249232)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1096, -5764607523034234880);
namespace\__storeI64($l4 + 1088, $l5);
namespace\__storeI32($l4 + 1084, 0);
namespace\__storeI32($l4 + 1080, $l7);
if (((F421::run(($l4 + 1080) & 0xFFFFFFFF, 1248560)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1072, -5764607523034234880);
namespace\__storeI64($l4 + 1064, $l5);
namespace\__storeI32($l4 + 1060, 0);
namespace\__storeI32($l4 + 1056, $l7);
if (((F421::run(($l4 + 1056) & 0xFFFFFFFF, 1248944)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1048, -5764607523034234880);
namespace\__storeI64($l4 + 1040, $l5);
namespace\__storeI32($l4 + 1036, 0);
namespace\__storeI32($l4 + 1032, $l7);
if (((F421::run(($l4 + 1032) & 0xFFFFFFFF, 1249064)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1024, -5764607523034234880);
namespace\__storeI64($l4 + 1016, $l5);
namespace\__storeI32($l4 + 1012, 0);
namespace\__storeI32($l4 + 1008, $l7);
if (((F421::run(($l4 + 1008) & 0xFFFFFFFF, 1249208)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1000, -5764607523034234880);
namespace\__storeI64($l4 + 992, $l5);
namespace\__storeI32($l4 + 988, 0);
namespace\__storeI32($l4 + 984, $l7);
if (((F421::run(($l4 + 984) & 0xFFFFFFFF, 1248968)) & 1)) { continue 2; }
$l7 = ((namespace\__loadI32($l1 + 840)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B3705; }
namespace\__storeI32($l1 + 840, $l7);
$t1050 = namespace\__loadI32($l1 + 848);
if ((($l7 < $t1050))) { continue 2; }
namespace\__storeI64($l1 + 808, $l33);
namespace\__storeI328($l1 + 854, 1);
namespace\__storeI328($l0 + 20, 0);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l10, (namespace\__loadI64($l14)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l14 + 16)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l14 + 24)));
namespace\__storeI32($l0 + 16, (namespace\__loadI32($l1 + 844)));
namespace\__storeI6432($l0 + 12, (namespace\__loadI64($l1 + 680)));
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l1 + 836)));
goto B143;
B3705:
namespace\f45(874170571, 1005);
namespace\__trap();
B3416:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
break;
}
B143:
$__bloodpdfEngineG0 = ($l4 + 1200) & 0xFFFFFFFF;
}
}
