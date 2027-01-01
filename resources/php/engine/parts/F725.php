<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F725 {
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
$l4 = ($__bloodpdfEngineG0 - 1200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (($l3 & 1)) { goto B67; }
if ((($l6 === 0))) { goto B67; }
$t4 = namespace\__loadI32($l2);
$l7 = ((((($l6 & 0xFFFFFFFF)) + ((($l5 < -6917529027641081856)) ? $l2 : $t4)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B67; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
goto B66;
}
B67:
$l8 = 0;
B66:
if (((namespace\__loadI328U($l1 + 852)))) { goto B90; }
if (($l3 & 1)) { goto B94; }
if (((($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B90; }
B94:
namespace\__storeI328($l1 + 852, 1);
if (((($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B90; }
$t13 = namespace\__loadI32($l2);
$l7 = (($l5 < -6917529027641081856)) ? $l2 : $t13;
if ((((namespace\__loadI328U($l7)) !== 239))) { goto B90; }
if ((((namespace\__loadI328U((($l7 + 1) & 0xFFFFFFFF))) !== 187))) { goto B90; }
if ((((namespace\__loadI328U((($l7 + 2) & 0xFFFFFFFF))) !== 191))) { goto B90; }
namespace\__storeI64($l1 + 808, 3);
B90:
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
$l32 = (namespace\__loadI64($l1 + 808));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B159; }
$l6 = $l32;
goto B158;
B159:
$l33 = ($l32 & 0xFFFFFFFF);
$l7 = ($l25 + $l33) & 0xFFFFFFFF;
$l34 = 0;
$l5 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l5))) { goto B172; }
$l5 = $l6;
goto B169;
B172:
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l9 === 38))) { goto B179; }
if ((($l9 === 60))) { goto B169; }
goto B178;
B179:
$l34 = 1;
B178:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B169:
if ((!(($l32 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B196; }
$l35 = $l3 & 1;
if (($l35)) { goto B201; }
if ((($l5 === $l6))) { goto B200; }
B201:
$l7 = (namespace\__loadI328U($l1 + 642));
$l36 = $l5;
goto B199;
B200:
$l36 = $l6;
if (((($l34 & 1) === 0))) { goto B214; }
$l37 = (namespace\__ltu64(((\is_int($v64 = $l32 + 32) ? $v64 : namespace\__add64($l32, 32))), $l6)) ? $l12 : $l32;
$l7 = $l29;
$l36 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l37 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B220; }
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l38 = (namespace\__loadI328U($l7));
$l9 = ($l38 + 4294967287) & 0xFFFFFFFF;
if ((($l9 > 29))) { goto B226; }
if ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B220; }
if ((($l9 === 29))) { goto B214; }
B226:
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l38 !== 59))) { continue 1; }
break;
}
B220:
$l36 = $l6;
B214:
$l7 = (namespace\__loadI328U($l1 + 642));
if ((!(($l32 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B199; }
if (((($l7 & 1) === 0))) { goto B199; }
$l37 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l36 = (((namespace\__loadI328U((($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 13)) ? $l37 : $l36;
$l7 = 1;
B199:
if ((!(($l32 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B256; }
if (((($l7 & 1) === 0))) { goto B256; }
namespace\__storeI328($l1 + 642, 0);
$l7 = (namespace\__loadI328U((($l25 + $l33) & 0xFFFFFFFF)));
if ((($l7 !== 13))) { goto B263; }
$l37 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (((($l37 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B262; }
$l32 = $l37;
goto B256;
B263:
$l32 = namespace\__add64($l32, (((int)(($l7 === 10)))));
goto B256;
B262:
$l32 = (((namespace\__loadI328U((($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 10)) ? ((\is_int($v64 = $l32 + 2) ? $v64 : namespace\__add64($l32, 2))) : $l37;
B256:
if ((!(($l32 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B280; }
F2538::run($l1, $l2, $l32, $l36, $l34);
B280:
if (($l35)) { goto B196; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B196; }
namespace\__storeI328($l0, 0);
namespace\__storeI64($l1 + 808, $l36);
goto B141;
B196:
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B293; }
$l6 = $l5;
goto B158;
B293:
namespace\__storeI328($l1 + 642, 0);
$l36 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if (($l3 & 1)) { goto B301; }
$l7 = 0;
$l9 = (int)(!(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l9)) { goto B305; }
$l7 = (namespace\__loadI328U((($l25 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B305; }
if (((($l7 & 255) === 47))) { goto B301; }
B305:
$l32 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
$l34 = (int)(!(($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l34)) { goto B316; }
if ((((namespace\__loadI328U((($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 62))) { goto B316; }
$l7 = $l7 & 255;
if ((((int)(($l7 !== 63))) & ((int)(($l7 !== 33))))) { goto B301; }
B316:
if (($l9)) { goto B142; }
$l39 = ($l25 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l35 = (namespace\__loadI328S($l39));
if ((($l35 !== 33))) { goto B332; }
if (($l34)) { goto B338; }
if ((((namespace\__loadI328U((($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B338; }
if ((((namespace\__loadI328U((($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B338; }
F1936::run(($l4 + 432) & 0xFFFFFFFF, $l2, 1248872, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4)));
$t69 = namespace\__loadI64($l4 + 440);
$l32 = (((namespace\__loadI64($l4 + 432)) === 0)) ? $t69 : $l6;
$l37 = (\is_int($v64 = $l32 + 3) ? $v64 : namespace\__add64($l32, 3));
if (((($l37 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B330; }
if (((($l6 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B142; }
goto B301;
B338:
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 8) ? $v64 : namespace\__add64($l5, 8))), $l6))) { goto B358; }
if (((((F2282::run($l2, $l5, 1248944)) & 1) === 0))) { goto B358; }
F1936::run(($l4 + 448) & 0xFFFFFFFF, $l2, 1248512, (\is_int($v64 = $l5 + 9) ? $v64 : namespace\__add64($l5, 9)));
$t76 = namespace\__loadI64($l4 + 456);
$l32 = (((namespace\__loadI64($l4 + 448)) === 0)) ? $t76 : $l6;
$l37 = (\is_int($v64 = $l32 + 3) ? $v64 : namespace\__add64($l32, 3));
if (((($l37 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B331; }
if (((($l6 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B142; }
goto B301;
B358:
if (($l34)) { goto B142; }
$l7 = ($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7)) !== 91))) { goto B377; }
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 9) ? $v64 : namespace\__add64($l5, 9))), $l6))) { goto B142; }
B377:
$l32 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B142; }
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
goto B301;
}
B332:
if (((($l35 & 4294967279) !== 47))) { goto B399; }
$l32 = (\is_int($v64 = $l11 - $l5) ? $v64 : namespace\__sub64($l11, $l5));
$l7 = ($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l32 === 0))) { goto B142; }
$l32 = (\is_int($v64 = $l32 + -1) ? $v64 : namespace\__add64($l32, -1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
goto B301;
}
B399:
if ((((((($l35 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B301; }
$l7 = $l39;
$l32 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B142; }
$l38 = (namespace\__loadI328S($l7));
if (((F2283::run($l38)) & 1)) { goto B425; }
$l9 = 0;
$l37 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B142; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\ord($__bloodpdfEngineM[$addr]));
$l33 = $l9 & 255;
if ((($l33 === 0))) { goto B441; }
$l9 = (($l34 === $l33)) ? 0 : $l9;
goto B440;
B441:
if ((($l34 === 34))) { goto B448; }
if ((($l34 === 39))) { goto B448; }
if ((($l34 === 62))) { goto B453; }
$l9 = 0;
goto B440;
B453:
$l32 = (\is_int($v64 = $l32 - $l36) ? $v64 : namespace\__sub64($l32, $l36));
if ((((8 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B301; }
if (((((1 << ($l32 & 63)) & 352) === 0))) { goto B301; }
if (((($l35 >= 0x80000000 ? $l35 - 0x100000000 : $l35) <= namespace\__s32(4294967231)))) { goto B465; }
if (((($l38 >= 0x80000000 ? $l38 - 0x100000000 : $l38) <= namespace\__s32(4294967231)))) { goto B464; }
F685::run(($l4 + 504) & 0xFFFFFFFF, $l39, $l32, 3546845631);
$l40 = (namespace\__loadI64($l4 + 520));
namespace\__storeI64($l4 + 1168, $l40);
namespace\__storeI64($l4 + 1160, (namespace\__loadI64($l4 + 512)));
namespace\__storeI64($l4 + 1152, (namespace\__loadI64($l4 + 504)));
F887::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 1152) & 0xFFFFFFFF);
$l32 = (namespace\__loadI64($l4 + 496));
namespace\__storeI64($l4 + 1192, $l32);
$l41 = (namespace\__loadI64($l4 + 488));
namespace\__storeI64($l4 + 1184, $l41);
namespace\__storeI32($l4 + 1180, (namespace\__loadI32($l4 + 484)));
$l7 = (namespace\__loadI32($l4 + 480));
namespace\__storeI32($l4 + 1176, $l7);
if ((($l40 < 1))) { goto B490; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B490:
$l9 = (int)(($l32 < -6917529027641081856));
$l40 = namespace\__add64((($l9) ? (((($l32 >> 56) & 255)) & 31) : $l41), -5);
if ((((1 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B497; }
$t115 = ($l40 & 0xFFFFFFFF);
if ($t115 === 0) { goto B503; } elseif ($t115 === 1) { goto B502; } else { goto B503; }
B503:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1058666, 5)))) { goto B497; }
goto B496;
B502:
if ((((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1050824, 6)) === 0))) { goto B496; }
B497:
if (((((F2539::run(($l4 + 1176) & 0xFFFFFFFF)) & 1) === 0))) { goto B495; }
B496:
$l40 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
F2540::run(($l4 + 464) & 0xFFFFFFFF, $l2, $l40, ($l4 + 1176) & 0xFFFFFFFF);
$l37 = (namespace\__loadI64($l4 + 472));
$l41 = (namespace\__loadI64($l4 + 464));
if ((($l32 < 1))) { goto B526; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B526:
if ((!(($l40 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B142; }
if (((($l6 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B142; }
if (((($l41 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B301; }
goto B142;
B495:
if ((($l32 < 1))) { goto B301; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
goto B301;
B465:
namespace\f52(1773422815, 305);
namespace\__trap();
B464:
namespace\f52(1773422815, 305);
namespace\__trap();
B448:
$l9 = $l34;
B440:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
continue 1;
}
B425:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
continue 1;
}
B331:
namespace\f45(1773422815, 87);
namespace\__trap();
B330:
namespace\f45(1773422815, 59);
namespace\__trap();
B301:
if (((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B157; }
F2541::run($l1);
B158:
namespace\__storeI64($l1 + 808, $l6);
if (((($l3 & 1) === 0))) { goto B156; }
namespace\__storeI328($l0, 2);
goto B141;
B157:
$l33 = ($l25 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l33) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\ord($__bloodpdfEngineM[$addr]));
$l32 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
$l9 = (int)(!(($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l9)) { goto B582; }
if ((($l7 !== 33))) { goto B582; }
if ((((namespace\__loadI328U((($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B582; }
if ((((namespace\__loadI328U((($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B582; }
$l32 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
F1936::run(($l4 + 8) & 0xFFFFFFFF, $l2, 1248872, $l32);
$t138 = namespace\__loadI64($l4 + 16);
$l5 = (((namespace\__loadI64($l4 + 8)) === 0)) ? $t138 : $l6;
F2542::run($l1, $l2, $l32, $l5);
$l32 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
if (((($l32 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B155; }
$l32 = ((($l6 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l6 : $l32;
continue 1;
B582:
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 8) ? $v64 : namespace\__add64($l5, 8))), $l6))) { goto B610; }
if ((($l7 !== 33))) { goto B610; }
if (((((F2282::run($l2, $l5, 1248944)) & 1) === 0))) { goto B609; }
$l32 = (\is_int($v64 = $l5 + 9) ? $v64 : namespace\__add64($l5, 9));
F1936::run(($l4 + 24) & 0xFFFFFFFF, $l2, 1248512, $l32);
$t145 = namespace\__loadI64($l4 + 32);
$l5 = (((namespace\__loadI64($l4 + 24)) === 0)) ? $t145 : $l6;
$t147 = namespace\__loadI32($l1 + 600);
$t148 = namespace\__loadI32($l1 + 604);
if ((((int)(($t147 !== 0))) & ((int)(($t148 === 0))))) { goto B625; }
if ((((namespace\__loadI32($l1 + 608)) === 0))) { goto B624; }
B625:
F2538::run($l1, $l2, $l32, $l5, 0);
goto B623;
B624:
F2542::run($l1, $l2, $l32, $l5);
B623:
$l32 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
if (((($l32 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B154; }
$l32 = ((($l6 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l6 : $l32;
continue 1;
B610:
if ((($l7 === 63))) { goto B609; }
if ((($l7 === 47))) { goto B608; }
if ((($l7 !== 33))) { goto B607; }
B609:
$l32 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l7 = ($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B656; }
$l32 = $l6;
continue 2;
B656:
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 === 62))) { continue 2; }
continue 1;
}
B608:
$l36 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B671; }
if ((((namespace\__loadI328U((($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 116))) { goto B671; }
if ((((namespace\__loadI328U((($l25 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 62))) { goto B671; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B671; }
if (($addr = $l1 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l36 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l36 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B671; }
$l7 = $l23;
$l9 = (namespace\__loadI328U((($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 === 100))) { goto B691; }
if ((($l9 !== 114))) { goto B671; }
$l7 = $l24;
B691:
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l34 = (namespace\__loadI32((($t172 + (((($l32 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l34 ^ \PHP_INT_MIN) < ($t171 ^ \PHP_INT_MIN)))) { goto B153; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l34 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l34 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t176 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t177 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($t176 !== $t177))) { goto B671; }
if (($addr = $l34 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B671; }
namespace\__storeI64($l1 + 448, $l32);
$l32 = (\is_int($v64 = $l5 + 5) ? $v64 : namespace\__add64($l5, 5));
if ((($l9 !== 114))) { continue 1; }
if (($addr = $l1 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { continue 1; }
if (((namespace\__loadI32($l1 + 832)))) { continue 1; }
$t186 = F2543::run($l1);
$t187 = namespace\__loadI32($l1 + 816);
if ((($t186 !== $t187))) { continue 1; }
if (((((F2544::run($l1)) & 1) === 0))) { continue 1; }
namespace\__storeI64($l1 + 808, $l32);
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
goto B141;
B671:
$l36 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l32 = ((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l36;
$l7 = ($l26 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B764; }
$l36 = $l32;
goto B145;
B764:
$l9 = ((namespace\__loadI328U($l7)) + 4294967287) & 0xFFFFFFFF;
if ((($l9 > 23))) { goto B145; }
if ((((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B145; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
continue 1;
}
B607:
if ((((((($l7 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B781; }
if ((($l7 !== 116))) { goto B146; }
if (($l9)) { goto B146; }
if (($addr = $l1 + 600) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\unpack('V', $__bloodpdfEngineM, $addr)[1]))) { goto B146; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B146; }
$l7 = (namespace\__loadI328U((($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l34 = ($l5 & 0xFFFFFFFF);
$l9 = (namespace\__loadI328U((($l26 + $l34) & 0xFFFFFFFF)));
if ((($l9 !== 114))) { goto B798; }
if ((($l7 === 62))) { goto B148; }
B798:
if ((($l9 !== 100))) { goto B146; }
if ((($l7 === 62))) { goto B809; }
if ((($l7 !== 32))) { goto B146; }
B809:
$l9 = (F2543::run($l1));
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l9 ^ \PHP_INT_MIN) < ($t216 ^ \PHP_INT_MIN)))) { goto B152; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t219 = namespace\__loadI3216U((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
if (($addr = $l1 + 632) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t220 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($t219 !== $t220))) { goto B146; }
if ((($l7 !== 62))) { goto B828; }
if (($addr = $l1 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B147; }
if (((namespace\__loadI32($l1 + 832)))) { goto B147; }
$t227 = namespace\__loadI32($l1 + 784);
$l7 = (namespace\__loadI32($l1 + 828));
$l9 = ($t227 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l1 + 792));
$l32 = $l7;
$l36 = ((($l32 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l32;
$l32 = (\is_int($v64 = $l36 - $l32) ? $v64 : namespace\__sub64($l36, $l32));
$l34 = ($l36 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l32 === 0))) { goto B851; }
if (((namespace\__loadI32($l9)))) { goto B850; }
$l34 = $l7;
B851:
$l7 = ($l34 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B150; }
namespace\__storeI32($l1 + 828, $l7);
goto B147;
B850:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B151; }
namespace\__storeI32($l1 + 828, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + -1) ? $v64 : namespace\__add64($l32, -1));
continue 1;
}
B828:
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 12) ? $v64 : namespace\__add64($l5, 12))), $l6))) { goto B146; }
if (((((F2282::run($l2, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4)), 1249088)) & 1) === 0))) { goto B146; }
$l37 = (\is_int($v64 = $l5 + 11) ? $v64 : namespace\__add64($l5, 11));
$l40 = ((($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l37;
$l7 = ($l28 + $l34) & 0xFFFFFFFF;
$l32 = $l37;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B885; }
$l32 = $l40;
goto B149;
B885:
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t240 = ((\ord($__bloodpdfEngineM[$addr])) + 4294967262) & 0xFFFFFFFF;
if ($t240 === 0) { goto B149; } elseif ($t240 === 1) { goto B891; } elseif ($t240 === 2) { goto B891; } elseif ($t240 === 3) { goto B891; } elseif ($t240 === 4) { goto B146; } else { goto B891; }
B891:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
continue 1;
}
B781:
F2541::run($l1);
$l32 = $l36;
continue 1;
B156:
namespace\__storeI328($l0, 0);
goto B141;
B155:
namespace\f45(874170571, 461);
namespace\__trap();
B154:
namespace\f45(874170571, 534);
namespace\__trap();
B153:
namespace\f48(874170571, 669);
namespace\__trap();
B152:
namespace\f48(874170571, 1168);
namespace\__trap();
B151:
namespace\f45(874170571, 1222);
namespace\__trap();
B150:
namespace\f45(874170571, 1232);
namespace\__trap();
B149:
$l40 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B146; }
$l34 = ($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l34) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 34))) { goto B146; }
if ((((namespace\__loadI328U((($l25 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 62))) { goto B146; }
if (($addr = $l1 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B938; }
if (((namespace\__loadI32($l1 + 832)))) { goto B938; }
$t250 = namespace\__loadI32($l1 + 784);
$l7 = (namespace\__loadI32($l1 + 828));
$l9 = ($t250 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l1 + 792));
$l5 = $l7;
$l36 = ((($l5 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l5;
$l5 = (\is_int($v64 = $l36 - $l5) ? $v64 : namespace\__sub64($l36, $l5));
$l33 = ($l36 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B960; }
if (((namespace\__loadI32($l9)))) { goto B959; }
$l33 = $l7;
B960:
$l7 = ($l33 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B956; }
namespace\__storeI32($l1 + 828, $l7);
goto B938;
B959:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B974; }
namespace\__storeI32($l1 + 828, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
continue 1;
B974:
break;
}
namespace\f45(874170571, 1362);
namespace\__trap();
B956:
namespace\f45(874170571, 1372);
namespace\__trap();
B938:
if (($addr = $l1 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l5 = (\is_int($v64 = $l32 - $l37) ? $v64 : namespace\__sub64($l32, $l37));
$l33 = ($l5 & 0xFFFFFFFF);
if ((($l33 === 0))) { goto B996; }
$l7 = ($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t260 = namespace\__loadI328S($l7);
if (((($t260 >= 0x80000000 ? $t260 - 0x100000000 : $t260) <= namespace\__s32(4294967231)))) { goto B995; }
$t262 = namespace\__loadI328S($l34);
if (((($t262 >= 0x80000000 ? $t262 - 0x100000000 : $t262) <= namespace\__s32(4294967231)))) { goto B994; }
namespace\f98($l21, $l7, $l5);
B996:
if (($addr = $l1 + 636) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l34 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
$l7 = (namespace\f74($l20, 12, 1748341143));
namespace\__storeI32($l7 + 8, $l33);
namespace\__storeI32($l7 + 4, $l9);
namespace\__storeI32($l7, $l34);
$l32 = (F2545::run($l1, $l2, (\is_int($v64 = $l32 + 2) ? $v64 : namespace\__add64($l32, 2)), 1));
continue 1;
B995:
namespace\f52(874170571, 1396);
namespace\__trap();
B994:
namespace\f52(874170571, 1396);
namespace\__trap();
B148:
$l7 = (F2543::run($l1));
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l7 ^ \PHP_INT_MIN) < ($t268 ^ \PHP_INT_MIN)))) { goto B1030; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t271 = namespace\__loadI3216U((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
if (($addr = $l1 + 624) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t272 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($t271 !== $t272))) { goto B146; }
F2546::run($l1);
if (($addr = $l1 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B1043; }
if (((namespace\__loadI32($l1 + 832)))) { goto B1043; }
namespace\__storeI32($l1 + 828, 0);
B1043:
if (($addr = $l1 + 632) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t278 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t280 = F2547::run($l1, 1, $t278, 0, $t279, 0);
if (($addr = $l1 + 632) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t281 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t282 = F2548::run($l1, $t280, $t281, 0);
$l32 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
continue 1;
B1030:
namespace\f48(874170571, 1088);
namespace\__trap();
B147:
$l32 = (F2545::run($l1, $l2, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4)), 0));
continue 1;
B146:
$l37 = ((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l36;
$l7 = $l33;
$l32 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1085; }
if (((F2283::run((namespace\__loadI328U($l7)))) & 1)) { goto B1084; }
$l37 = $l32;
B1085:
$l42 = (F2549::run($l2, $l36, $l37)) & 1;
if (($l42)) { goto B1080; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1098; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1081; }
B1098:
namespace\f48(874170571, 1473);
namespace\__trap();
B1084:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
continue 1;
}
B1081:
$t292 = namespace\__loadI328S($l33);
if (((($t292 >= 0x80000000 ? $t292 - 0x100000000 : $t292) <= namespace\__s32(4294967231)))) { goto B1074; }
if ((($l37 === $l6))) { goto B1115; }
$t295 = namespace\__loadI328S((($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t295 >= 0x80000000 ? $t295 - 0x100000000 : $t295) <= namespace\__s32(4294967231)))) { goto B1075; }
B1115:
F685::run(($l4 + 408) & 0xFFFFFFFF, $l33, (\is_int($v64 = $l37 - $l36) ? $v64 : namespace\__sub64($l37, $l36)), 1748341143);
$l40 = (namespace\__loadI64($l4 + 424));
namespace\__storeI64($l4 + 904, $l40);
namespace\__storeI64($l4 + 896, (namespace\__loadI64($l4 + 416)));
namespace\__storeI64($l4 + 888, (namespace\__loadI64($l4 + 408)));
F887::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 888) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 400));
$l32 = (namespace\__loadI64($l4 + 392));
$l9 = (namespace\__loadI32($l4 + 388));
$l7 = (namespace\__loadI32($l4 + 384));
if ((($l40 < 1))) { goto B1139; }
namespace\f64(($l4 + 888) & 0xFFFFFFFF);
B1139:
namespace\__storeI32($l4 + 964, $l9);
namespace\__storeI64($l4 + 976, $l5);
namespace\__storeI64($l4 + 968, $l32);
$l9 = (int)(($l5 < -6917529027641081856));
$l43 = ($l9) ? (((($l5 >> 56) & 255)) & 31) : $l32;
namespace\__storeI32($l4 + 960, $l7);
$l33 = ($l9) ? (($l4 + 960) & 0xFFFFFFFF) : $l7;
goto B1079;
B1080:
namespace\__store24($l4 + 960, 0, 0, 1098060);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1076; }
if (((($l6 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1076; }
$t307 = namespace\__loadI328S($l33);
if (((($t307 >= 0x80000000 ? $t307 - 0x100000000 : $t307) <= namespace\__s32(4294967231)))) { goto B1077; }
if ((($l37 === $l6))) { goto B1164; }
$t310 = namespace\__loadI328S((($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t310 >= 0x80000000 ? $t310 - 0x100000000 : $t310) <= namespace\__s32(4294967231)))) { goto B1078; }
B1164:
$l43 = (\is_int($v64 = $l37 - $l36) ? $v64 : namespace\__sub64($l37, $l36));
B1079:
$l44 = 0;
$l35 = 0;
$l45 = (int)(($l43 !== 3));
if (($l45)) { goto B1175; }
$l35 = (int)(((namespace\f21($l33, 1056994, 3)) === 0));
B1175:
$t314 = namespace\__loadI32($l1 + 600);
$t315 = namespace\__loadI32($l1 + 604);
$l46 = (((int)(($t314 !== 0))) & ((int)(($t315 === 0)))) | $l35;
$l47 = (namespace\__loadI64($l1 + 376));
$l5 = (namespace\__loadI64($l1 + 352));
$l41 = $l5 & 4294967295;
$l48 = (\is_int($v64 = 1 - $l41) ? $v64 : namespace\__sub64(1, $l41));
$l38 = namespace\__mul32((($l5 & 0xFFFFFFFF)), 12);
$l32 = $l37;
$l40 = $l37;
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l50 = 0;
if ((!(($l40 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1208; }
$l7 = ($l25 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B1208; }
$l34 = (namespace\__loadI328U($l7));
$l9 = ($l34 + 4294967287) & 0xFFFFFFFF;
if ((($l9 > 23))) { goto B1217; }
if ((((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B1217; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l5 = $l32;
continue 1;
B1217:
break;
}
if ((($l34 === 47))) { goto B1232; }
$l9 = $l7;
$l51 = $l5;
if ((($l34 !== 62))) { goto B1207; }
$l32 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
goto B1208;
B1232:
$l32 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = $l32;
if ((!(($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { continue 1; }
$l40 = $l32;
if ((((namespace\__loadI328U((($l7 + 1) & 0xFFFFFFFF))) !== 62))) { continue 1; }
$l32 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l50 = 1;
B1208:
$l5 = (namespace\__loadI64($l1 + 352));
$l52 = (\is_int($v64 = $l5 - $l41) ? $v64 : namespace\__sub64($l5, $l41));
if (((($l5 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B1205; }
if ((((namespace\__loadI32($l1 + 612)) === 0))) { goto B1204; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1261; }
namespace\__storeI64($l1 + 352, $l41);
B1261:
$t333 = namespace\__loadI64($l1 + 376);
if ((!(($l47 ^ \PHP_INT_MIN) < ($t333 ^ \PHP_INT_MIN)))) { goto B1266; }
namespace\__storeI64($l1 + 376, $l47);
B1266:
$l7 = 1;
if ((($l43 !== 8))) { goto B1273; }
$t336 = namespace\__loadI64($l33);
$l7 = $l50 | ((int)(($t336 !== 7310575213499737460)));
B1273:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B1279; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B1279:
if (($l7)) { continue 2; }
$l7 = ((namespace\__loadI32($l1 + 612)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B1206; }
namespace\__storeI32($l1 + 612, $l7);
continue 2;
B1207:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l51 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1298; }
$l40 = $l6;
goto B1295;
B1298:
$l34 = (namespace\__loadI328U($l9));
$l39 = ($l34 + 4294967287) & 0xFFFFFFFF;
if ((($l39 > 23))) { goto B1305; }
if ((((1 << ($l39 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B1304; }
B1305:
$l34 = ($l34 + 4294967249) & 0xFFFFFFFF;
if ((($l34 > 15))) { goto B1314; }
if ((((1 << ($l34 & 31)) & 0xFFFFFFFF) & 49153)) { goto B1304; }
B1314:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1));
$l51 = $l32;
continue 1;
B1304:
break;
}
if ((($l51 === $l5))) { goto B1294; }
$l40 = $l51;
B1295:
if (($l46 & 1)) { goto B1333; }
if (((((F2549::run($l2, $l5, $l40)) & 1) === 0))) { goto B1332; }
B1333:
$l53 = (F2550::run($l1, $l2, $l5, $l40));
goto B1202;
B1332:
$t353 = namespace\__loadI328S($l7);
if (((($t353 >= 0x80000000 ? $t353 - 0x100000000 : $t353) >= namespace\__s32(4294967232)))) { goto B1203; }
namespace\f52(776167931, 156);
namespace\__trap();
B1294:
$l32 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = $l32;
continue 1;
B1206:
namespace\f45(874170571, 1551);
namespace\__trap();
B1205:
namespace\f45(776167931, 665);
namespace\__trap();
B1204:
$l39 = (int)(($l43 !== 4));
if ((($l39 | $l46) & 1)) { goto B1365; }
if ((((namespace\__loadI32($l33)) === 1819112552))) { goto B1371; }
if ((((namespace\__loadI32($l33)) === 1684104552))) { goto B1371; }
if ((((namespace\__loadI32($l33)) !== 2036625250))) { goto B1370; }
B1371:
if ((((F2551::run($l1)) !== 0))) { goto B1369; }
B1370:
if ((((namespace\__loadI32($l33)) !== 1819112552))) { goto B1365; }
if (((((namespace\__loadI64($l1 + 448)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B1365; }
$t368 = namespace\__loadI64($l1 + 280);
$l7 = (namespace\__loadI32((((namespace\__loadI32($l1 + 440)) + 4) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t368 ^ \PHP_INT_MIN)))) { goto B1364; }
$t372 = namespace\__loadI64($l1 + 400);
$l7 = (namespace\__loadI3216U((((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t372 ^ \PHP_INT_MIN)))) { goto B1363; }
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
$t378 = namespace\__loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t378) !== 4))) { goto B1365; }
$t380 = namespace\__loadI32($l7);
if ((((namespace\__loadI32((($l9) ? $l7 : $t380))) !== 1819112552))) { goto B1365; }
B1369:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B1417; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B1417:
$t385 = namespace\__loadI64($l1 + 352);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t385 ^ \PHP_INT_MIN)))) { goto B1423; }
namespace\__storeI64($l1 + 352, $l41);
B1423:
$t387 = namespace\__loadI64($l1 + 376);
if ((!(($l47 ^ \PHP_INT_MIN) < ($t387 ^ \PHP_INT_MIN)))) { continue 2; }
namespace\__storeI64($l1 + 376, $l47);
continue 2;
B1365:
$l54 = $l46 & 1;
if ((($l54 === 0))) { goto B1435; }
if ((($l35 === 0))) { goto B1439; }
$l44 = (F2552::run($l1, 1249040));
goto B1360;
B1439:
$l44 = (F2550::run($l1, $l2, $l36, $l37));
goto B1360;
B1435:
if (($l42)) { goto B1362; }
$l44 = (F2552::run($l1, ($l4 + 960) & 0xFFFFFFFF));
goto B1361;
B1364:
namespace\f48(874170571, 1603);
namespace\__trap();
B1363:
namespace\f48(874170571, 1598);
namespace\__trap();
B1362:
$l44 = (F2550::run($l1, $l2, $l36, $l37));
B1361:
namespace\__storeI64($l4 + 664, -5764607523034234880);
namespace\__storeI64($l4 + 656, $l43);
namespace\__storeI32($l4 + 652, 0);
namespace\__storeI32($l4 + 648, $l33);
if (((namespace\__loadI32($l1 + 600)))) { goto B1469; }
if ((((namespace\__loadI64($l1 + 472)) !== 0))) { goto B1469; }
$t400 = namespace\__loadI64($l1 + 424);
if ((!namespace\__ltu64(($l44 & 65535), $t400))) { goto B1486; }
$t402 = namespace\__loadI32($l1 + 416);
$l7 = $l44 & 65535;
$l9 = (namespace\__loadI32((($t402 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l9 & 74) === 0))) { goto B1469; }
$t405 = namespace\__loadI3216U($l1 + 628);
if ((($l7 === $t405))) { goto B1497; }
$t407 = namespace\__loadI3216U($l1 + 630);
if ((($l7 === ($t407 & 65535)))) { goto B1497; }
if (((($l9 & 2) === 0))) { goto B1504; }
F2553::run($l1, 1249232, 256);
B1504:
$t410 = namespace\__loadI3216U($l24);
if ((($l7 !== $t410))) { goto B1496; }
$l7 = (F2543::run($l1));
$t413 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t413 ^ \PHP_INT_MIN)))) { goto B1481; }
$t416 = namespace\__loadI3216U((((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t417 = namespace\__loadI3216U($l1 + 624);
if ((($t416 === $t417))) { goto B1469; }
F2553::run($l1, 1249208, 16384);
F2553::run($l1, 1248680, 16384);
F2553::run($l1, 1248968, 16384);
F2553::run($l1, 1248392, 32768);
F2553::run($l1, 1248416, 32768);
$l7 = (F2543::run($l1));
$t420 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t420 ^ \PHP_INT_MIN)))) { goto B1480; }
$l7 = ((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) !== 1))) { goto B1469; }
$t425 = namespace\__loadI64($l1 + 400);
$l7 = (namespace\__loadI3216U($l7 + 24));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t425 ^ \PHP_INT_MIN)))) { goto B1479; }
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
$t430 = namespace\__loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t430) !== 5))) { goto B1469; }
$t432 = namespace\__loadI32($l7);
if (((namespace\f21(($l9) ? $l7 : $t432, 1059049, 5)))) { goto B1469; }
$t435 = namespace\__loadI3216U($l1 + 624);
$t436 = F2547::run($l1, 1, $t435, 0, 0, 0);
$t437 = namespace\__loadI3216U($l1 + 624);
$t438 = F2548::run($l1, $t436, $t437, 0);
goto B1469;
B1497:
$l7 = (F2543::run($l1));
$t440 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t440 ^ \PHP_INT_MIN)))) { goto B1485; }
$l7 = (namespace\__loadI3216U((((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
$t444 = namespace\__loadI3216U($l1 + 632);
if ((($l7 === $t444))) { goto B1469; }
$t446 = namespace\__loadI64($l1 + 424);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t446 ^ \PHP_INT_MIN)))) { goto B1484; }
if (((namespace\__loadI328U((((namespace\__loadI32($l1 + 416)) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & 48)) { goto B1574; }
F2553::run($l1, 1249208, 8192);
F2553::run($l1, 1248680, 8192);
B1574:
$l7 = (F2543::run($l1));
$t452 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t452 ^ \PHP_INT_MIN)))) { goto B1483; }
$l7 = ((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) !== 1))) { goto B1469; }
$t457 = namespace\__loadI64($l1 + 400);
$l7 = (namespace\__loadI3216U($l7 + 24));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t457 ^ \PHP_INT_MIN)))) { goto B1482; }
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
$t462 = namespace\__loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t462) !== 5))) { goto B1469; }
$t464 = namespace\__loadI32($l7);
$l7 = ($l9) ? $l7 : $t464;
$t465 = namespace\__loadI6432U((($l7 + 1) & 0xFFFFFFFF));
$t466 = namespace\__loadI6432U($l7);
$l5 = ($t465 << (32 & 63)) | $t466;
if ((($l5 === 7233173975518767220))) { goto B1605; }
if ((($l5 === 8747238844642845300))) { goto B1605; }
if ((($l5 === 8390047116561442420))) { goto B1605; }
if ((($l5 !== 7308324465885208948))) { goto B1469; }
$t471 = namespace\__loadI3216U($l1 + 624);
$t472 = F2547::run($l1, 1, $t471, 0, 0, 0);
$t473 = namespace\__loadI3216U($l1 + 624);
$t474 = F2548::run($l1, $t472, $t473, 0);
$t475 = namespace\__loadI3216U($l1 + 632);
$t476 = F2547::run($l1, 1, $t475, 0, 0, 0);
$t477 = namespace\__loadI3216U($l1 + 632);
$t478 = F2548::run($l1, $t476, $t477, 0);
goto B1469;
B1605:
$t479 = namespace\__loadI3216U($l1 + 632);
$t480 = F2547::run($l1, 1, $t479, 0, 0, 0);
$t481 = namespace\__loadI3216U($l1 + 632);
$t482 = F2548::run($l1, $t480, $t481, 0);
goto B1469;
B1496:
if (((($l9 & 8) === 0))) { goto B1476; }
$l7 = (F2543::run($l1));
$t485 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t485 ^ \PHP_INT_MIN)))) { goto B1478; }
$t487 = namespace\__loadI64($l1 + 424);
$l7 = (namespace\__loadI3216U((((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t487 ^ \PHP_INT_MIN)))) { goto B1477; }
if (((((namespace\__loadI328U((((namespace\__loadI32($l1 + 416)) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & 8) === 0))) { goto B1469; }
F2554::run($l1);
goto B1469;
B1486:
namespace\f48(1771844996, 15);
namespace\__trap();
B1485:
namespace\f48(1771844996, 48);
namespace\__trap();
B1484:
namespace\f48(1771844996, 66);
namespace\__trap();
B1483:
namespace\f48(1771844996, 89);
namespace\__trap();
B1482:
namespace\f48(1771844996, 101);
namespace\__trap();
B1481:
namespace\f48(1771844996, 198);
namespace\__trap();
B1480:
namespace\f48(1771844996, 237);
namespace\__trap();
B1479:
namespace\f48(1771844996, 249);
namespace\__trap();
B1478:
namespace\f48(1771844996, 285);
namespace\__trap();
B1477:
namespace\f48(1771844996, 294);
namespace\__trap();
B1476:
$t495 = (namespace\f63(1248896, ($l4 + 648) & 0xFFFFFFFF));
if ($t495 === 0) { goto B1686; } elseif ($t495 === 1) { goto B1687; } elseif ($t495 === 2) { goto B1685; } elseif ($t495 === 3) { goto B1685; } elseif ($t495 === 4) { goto B1688; } elseif ($t495 === 5) { goto B1689; } elseif ($t495 === 6) { goto B1691; } elseif ($t495 === 7) { goto B1691; } elseif ($t495 === 8) { goto B1691; } elseif ($t495 === 9) { goto B1691; } elseif ($t495 === 10) { goto B1690; } elseif ($t495 === 11) { goto B1692; } else { goto B1469; }
B1692:
F2553::run($l1, 1248824, 65536);
goto B1469;
B1691:
F2553::run($l1, 1249208, 32768);
F2553::run($l1, 1248680, 32768);
F2553::run($l1, 1248968, 32768);
F2553::run($l1, 1248776, 32768);
F2553::run($l1, 1248656, 32768);
F2553::run($l1, 1248584, 32768);
B1690:
F2553::run($l1, 1248392, 32768);
F2553::run($l1, 1248416, 32768);
goto B1469;
B1689:
F2553::run($l1, 1248464, 4096);
F2553::run($l1, 1249184, 4096);
goto B1469;
B1688:
F2553::run($l1, 1248464, 2048);
goto B1469;
B1687:
F2553::run($l1, 1248488, 512);
goto B1469;
B1686:
F2553::run($l1, 1248368, 131072);
goto B1469;
B1685:
F2553::run($l1, 1248632, 1024);
F2553::run($l1, 1249160, 1024);
B1469:
$l34 = (namespace\__loadI32($l1 + 816));
if ((($l34 === 4294967295))) { goto B1727; }
if (((namespace\__loadI32($l1 + 832)))) { goto B1727; }
$t500 = namespace\__loadI3216U($l1 + 624);
if (((($l44 & 65535) === $t500))) { goto B1735; }
if ((($l43 !== 5))) { goto B1727; }
if ((((namespace\f21($l33, 1060423, 5)) === 0))) { goto B1735; }
if (((namespace\f21($l33, 1050892, 5)))) { goto B1727; }
B1735:
$t507 = namespace\__loadI64($l1 + 448);
$l5 = (\is_int($v64 = $t507 + 1) ? $v64 : namespace\__add64($t507, 1));
$l7 = (namespace\__loadI32($l1 + 440));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B1752; }
$l9 = (namespace\__loadI32($l7));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
if ((($l9 !== $l34))) { continue 1; }
goto B1727;
}
B1752:
namespace\__storeI64($l1 + 584, 0);
namespace\__storeI32($l1 + 816, 4294967295);
B1727:
$t512 = namespace\__loadI3216U($l24);
if (((($l44 & 65535) !== $t512))) { goto B1360; }
F2546::run($l1);
B1360:
$l53 = ($l52 & 0xFFFFFFFF);
$l49 = $l46 ^ 1;
if (($l39)) { goto B1796; }
if ((($l53 === 0))) { goto B1796; }
if ((((((int)(((namespace\__loadI32($l33)) === 1635018093))) & $l49) === 0))) { goto B1796; }
if (((namespace\__loadI32($l1 + 612)))) { goto B1796; }
$l51 = 0;
namespace\__storeI64($l31, 0);
namespace\__storeI64($l31 + 8, 0);
namespace\__storeI32($l31 + 16, 0);
namespace\__storeI64($l30, 0);
namespace\__storeI64($l30 + 8, 0);
namespace\__storeI32($l30 + 16, 0);
$l42 = 1098060;
namespace\__storeI32($l4 + 1176, 1098060);
namespace\__storeI32($l4 + 1152, 1098060);
$l5 = $l52 & 4294967295;
$l55 = 0;
$l48 = 0;
$l47 = 0;
$l36 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B1822; }
$t521 = namespace\__loadI64($l1 + 352);
if ((!(($l36 ^ \PHP_INT_MIN) < ($t521 ^ \PHP_INT_MIN)))) { goto B1795; }
$t523 = namespace\__loadI64($l1 + 400);
$l7 = ((namespace\__loadI32($l1 + 344)) + $l38) & 0xFFFFFFFF;
$l34 = (namespace\__loadI32($l7));
if ((!(($l34 ^ \PHP_INT_MIN) < ($t523 ^ \PHP_INT_MIN)))) { goto B1794; }
$l35 = (namespace\__loadI32((($l7 + 8) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI32((($l7 + 4) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 1096, -5764607523034234880);
namespace\__storeI32($l4 + 1084, 0);
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l34 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t530 = namespace\__loadI32($l7);
$l37 = (namespace\__loadI64($l7 + 16));
$l34 = (int)(($l37 < -6917529027641081856));
$l39 = ($l34) ? $l7 : $t530;
namespace\__storeI32($l4 + 1080, $l39);
$t532 = namespace\__loadI64($l7 + 8);
$l37 = ($l34) ? (((($l37 >> 56) & 255)) & 31) : $t532;
namespace\__storeI64($l4 + 1088, $l37);
if (((((F440::run(($l4 + 1080) & 0xFFFFFFFF, 1248920)) & 1) === 0))) { goto B1855; }
$l37 = $l35;
$l40 = (namespace\__loadI64($l1 + 376));
if ((namespace\__ltu64($l40, ((\is_int($v64 = $l37 + $l9) ? $v64 : namespace\__add64($l37, $l9)))))) { goto B1793; }
$t537 = namespace\__loadI32($l21);
F682::run(($l4 + 288) & 0xFFFFFFFF, (((($l40 === 0)) ? 1299392 : $t537) + $l9) & 0xFFFFFFFF, $l37);
namespace\__storeI64($l4 + 1144, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 1136, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 1128, (namespace\__loadI64($l4 + 288)));
namespace\f65(($l4 + 264) & 0xFFFFFFFF, ($l4 + 1128) & 0xFFFFFFFF);
$l37 = (namespace\__loadI64($l4 + 280));
$l40 = (namespace\__loadI64($l4 + 272));
$l7 = (namespace\__loadI32($l4 + 268));
$l9 = (namespace\__loadI32($l4 + 264));
if ((((namespace\__loadI64($l4 + 1144)) < 1))) { goto B1881; }
namespace\f64(($l4 + 1128) & 0xFFFFFFFF);
B1881:
namespace\__storeI64($l4 + 1112, $l40);
namespace\__storeI32($l4 + 1108, $l7);
namespace\__storeI32($l4 + 1104, $l9);
namespace\__storeI64($l4 + 1120, $l37);
F887::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF);
$l40 = (namespace\__loadI64($l4 + 256));
$l47 = (namespace\__loadI64($l4 + 248));
$l7 = (namespace\__loadI32($l4 + 244));
$l42 = (namespace\__loadI32($l4 + 240));
if ((($l37 < 1))) { goto B1900; }
namespace\f64(($l4 + 1104) & 0xFFFFFFFF);
B1900:
if ((($l51 < 1))) { goto B1905; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B1905:
namespace\__storeI64($l4 + 1192, $l40);
namespace\__storeI64($l4 + 1184, $l47);
namespace\__storeI32($l4 + 1180, $l7);
namespace\__storeI32($l4 + 1176, $l42);
$l51 = $l40;
goto B1854;
B1855:
namespace\__storeI64($l4 + 1072, -5764607523034234880);
namespace\__storeI64($l4 + 1064, $l37);
namespace\__storeI32($l4 + 1060, 0);
namespace\__storeI32($l4 + 1056, $l39);
if (((((F440::run(($l4 + 1056) & 0xFFFFFFFF, 1248560)) & 1) === 0))) { goto B1854; }
$l37 = $l35;
$l40 = (namespace\__loadI64($l1 + 376));
if ((namespace\__ltu64($l40, ((\is_int($v64 = $l37 + $l9) ? $v64 : namespace\__add64($l37, $l9)))))) { goto B1792; }
$t557 = namespace\__loadI32($l21);
F682::run(($l4 + 312) & 0xFFFFFFFF, (((($l40 === 0)) ? 1299392 : $t557) + $l9) & 0xFFFFFFFF, $l37);
$l7 = (int)(($l48 < 1));
$l48 = (namespace\__loadI64($l4 + 328));
$l55 = (namespace\__loadI64($l4 + 320));
$l9 = (namespace\__loadI32($l4 + 316));
$l34 = (namespace\__loadI32($l4 + 312));
if (($l7)) { goto B1940; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1940:
namespace\__storeI64($l4 + 1168, $l48);
namespace\__storeI64($l4 + 1160, $l55);
namespace\__storeI32($l4 + 1156, $l9);
namespace\__storeI32($l4 + 1152, $l34);
B1854:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l38 = ($l38 + 12) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
continue 1;
}
B1822:
if (((((($l48 < -6917529027641081856)) ? (((($l48 >> 56) & 255)) & 31) : $l55) !== 0))) { goto B1956; }
if ((($l48 < 1))) { goto B1959; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1959:
if ((($l51 < 1))) { goto B1796; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
goto B1796;
B1956:
$l7 = 0;
$l9 = (int)(($l51 < -6917529027641081856));
$l5 = namespace\__add64((($l9) ? (((($l51 >> 56) & 255)) & 31) : $l47), -6);
if ((((5 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1970; }
$t567 = ($l5 & 0xFFFFFFFF);
if ($t567 === 0) { goto B1978; } elseif ($t567 === 1) { goto B1976; } elseif ($t567 === 2) { goto B1975; } elseif ($t567 === 3) { goto B1970; } elseif ($t567 === 4) { goto B1970; } elseif ($t567 === 5) { goto B1977; } else { goto B1978; }
B1978:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l42, 1053654, 6)))) { goto B1970; }
$l5 = (namespace\__loadI64($l1 + 40));
$t571 = namespace\__loadI64($l1 + 32);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t571) !== 0))) { goto B1970; }
if ((($l51 < 1))) { goto B1990; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l1 + 40));
B1990:
if ((($l5 < 1))) { goto B1997; }
namespace\f64($l17);
B1997:
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l17, (namespace\__loadI64($l4 + 1152)));
goto B1796;
B1977:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l42, 1054685, 11)))) { goto B1970; }
$l5 = (namespace\__loadI64($l1 + 64));
$t582 = namespace\__loadI64($l1 + 56);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t582) !== 0))) { goto B1970; }
if ((($l51 < 1))) { goto B2018; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l1 + 64));
B2018:
if ((($l5 < 1))) { goto B2025; }
namespace\f64($l18);
B2025:
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l18, (namespace\__loadI64($l4 + 1152)));
goto B1796;
B1976:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l42, 1052303, 7)))) { goto B1970; }
if ((($l51 < 1))) { goto B2041; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B2041:
if ((((namespace\__loadI64($l1 + 64)) < 1))) { goto B2046; }
namespace\f64($l18);
B2046:
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l18, (namespace\__loadI64($l4 + 1152)));
goto B1796;
B1975:
$l7 = (int)(((namespace\__loadI64((($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l42))) === 8314896635104159083));
B1970:
if ((($l51 < 1))) { goto B2063; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B2063:
if ((($l7 === 0))) { goto B2069; }
$l5 = (namespace\__loadI64($l1 + 88));
$t602 = namespace\__loadI64($l1 + 80);
if (((((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t602) === 0))) === 0))) { goto B2068; }
if ((($l5 < 1))) { goto B2077; }
namespace\f64($l16);
B2077:
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l16, (namespace\__loadI64($l4 + 1152)));
goto B1796;
B2069:
if ((($l48 < 1))) { goto B1796; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
goto B1796;
B2068:
if ((($l48 < 1))) { goto B1796; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1796:
$t610 = namespace\__loadI64($l1 + 424);
if ((!namespace\__ltu64(($l44 & 65535), $t610))) { goto B1791; }
$t612 = namespace\__loadI32($l1 + 416);
$l56 = $l44 & 65535;
$l42 = (namespace\__loadI32((($t612 + (($l56 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l39 = $l46 | ((int)((($l42 & 1) === 0)));
if (((($l50 & $l39) !== 1))) { goto B2102; }
if (($l54)) { goto B2110; }
$l39 = 1;
$t616 = namespace\__loadI3216U($l1 + 638);
$t617 = namespace\__loadI32($l1 + 608);
if ((((((int)(($l56 === $t616))) | ((int)(($t617 !== 0)))) !== 1))) { goto B2102; }
B2110:
$l39 = 0;
B2102:
$l9 = ($l41 & 0xFFFFFFFF);
$l7 = $l42 & 128;
$t619 = namespace\__loadI32($l1 + 612);
if (((($l49 & ((int)(($t619 === 0)))) !== 1))) { goto B2124; }
if (($l7)) { goto B2124; }
$l5 = (F2555::run($l1));
if (((($l5 & 255) !== 1))) { goto B2124; }
$l57 = (F2556::run($l1, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF), 1, $l44, 0, $l9, $l53));
goto B2123;
B2124:
$l57 = (F2547::run($l1, 1, $l44, $l46, $l9, $l53));
B2123:
if ((((($l39 & $l49) & 1) === 0))) { goto B2141; }
if (((namespace\__loadI32($l1 + 612)))) { goto B2141; }
if (($l7)) { goto B2141; }
namespace\__storeI64($l4 + 640, -5764607523034234880);
namespace\__storeI64($l4 + 632, $l43);
namespace\__storeI32($l4 + 628, 0);
namespace\__storeI32($l4 + 624, $l33);
$l7 = (namespace\f365(1248608, ($l4 + 624) & 0xFFFFFFFF));
$l5 = (namespace\__loadI64($l1 + 544));
if (((($l7 & 1) === 0))) { goto B2158; }
if (((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B2157; }
B2158:
if ((($l43 !== 1))) { goto B2141; }
if ((((namespace\__loadI328U($l33)) !== 112))) { goto B2141; }
if ((($l5 === 0))) { goto B2141; }
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2171; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2171:
$t640 = F2548::run($l1, $l57, $l44, 0);
$l36 = (namespace\__loadI64($l1 + 544));
$l5 = 0;
$l7 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === $l5))) { continue 3; }
$t643 = namespace\__loadI64($l1 + 544);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t643 ^ \PHP_INT_MIN)))) { goto B1790; }
$l9 = ((namespace\__loadI32($l1 + 536)) + $l7) & 0xFFFFFFFF;
$l34 = (namespace\__loadI3216U((($l9 + 4294967288) & 0xFFFFFFFF)));
$t647 = namespace\__loadI32((($l9 + 4294967292) & 0xFFFFFFFF));
$t648 = namespace\__loadI32($l9);
$t649 = F2547::run($l1, 1, $l34, 0, $t647, $t648);
$t650 = F2548::run($l1, $t649, $l34, 0);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B2157:
$l7 = (namespace\f74($l15, 12, 1748341143));
namespace\__storeI32($l7 + 8, $l53);
namespace\__storeI32($l7 + 4, $l9);
namespace\__storeI3216($l7, $l44);
B2141:
$t652 = namespace\__loadI32($l1 + 816);
if ((($l46 | ((int)(($t652 === 4294967295)))) & 1)) { goto B2208; }
if ((($l43 !== 5))) { goto B2212; }
if (((namespace\f21($l33, 1059049, 5)))) { goto B2212; }
$l7 = ((namespace\__loadI32($l1 + 832)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B1789; }
namespace\__storeI32($l1 + 832, $l7);
goto B2208;
B2212:
if (((namespace\__loadI32($l1 + 832)))) { goto B2208; }
$t661 = namespace\__loadI3216U($l24);
if ((($l56 !== $t661))) { goto B2228; }
namespace\__storeI32($l1 + 828, 0);
goto B2208;
B2228:
$t663 = namespace\__loadI3216U($l1 + 628);
if ((($l56 === $t663))) { goto B2235; }
$t665 = namespace\__loadI3216U($l1 + 630);
if ((($l56 !== ($t665 & 65535)))) { goto B2208; }
B2235:
$t667 = namespace\__loadI32($l1 + 784);
$l7 = (namespace\__loadI32($l1 + 828));
$l9 = ($t667 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l47 = (namespace\__loadI64($l1 + 792));
$l5 = $l7;
$l36 = ((($l5 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN))) ? $l47 : $l5;
$l5 = (\is_int($v64 = $l36 - $l5) ? $v64 : namespace\__sub64($l36, $l5));
$l58 = ($l36 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B2258; }
if (((namespace\__loadI32($l9)))) { goto B2257; }
$l58 = $l7;
B2258:
if (($l53)) { goto B2254; }
$l59 = 1;
goto B2253;
B2257:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B1788; }
namespace\__storeI32($l1 + 828, $l7);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B2254:
$l37 = namespace\__add64(($l52 & 4294967295), $l41);
$l60 = (namespace\__loadI32($l1 + 368));
$l51 = (namespace\__loadI64($l1 + 376));
$l49 = (namespace\__loadI32($l1 + 620));
$l53 = (namespace\__loadI32($l1 + 616));
$l61 = (namespace\__loadI32($l1 + 344));
$l40 = (namespace\__loadI64($l1 + 352));
$l59 = 1;
$l62 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l37))) { goto B2295; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B2295; }
$l7 = ($l61 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$l50 = (namespace\__loadI32($l7));
if ((((((int)(($l50 === $l53))) | ((int)(($l50 === $l49)))) !== 1))) { goto B2302; }
$l9 = (namespace\__loadI32($l7 + 8));
if ((($l9 === 0))) { goto B2302; }
$l7 = (namespace\__loadI32($l7 + 4));
$l5 = (\is_int($v64 = $l51 - $l7) ? $v64 : namespace\__sub64($l51, $l7));
$l36 = ((($l51 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l7 = ($l60 + $l7) & 0xFFFFFFFF;
$l5 = $l9;
$l34 = 0;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B2321; }
if ((($l36 === 0))) { goto B2321; }
$l38 = (((namespace\__loadI328U($l7)) + 4294967248) & 0xFFFFFFFF) & 255;
$l9 = (int)(($l38 < 10));
if (($l9)) { goto B2329; }
if (((($l34 & 1) === 0))) { goto B2328; }
goto B2320;
B2329:
if ((($l35 > 99999))) { goto B2328; }
$l35 = (((($l35 * 10) & 0xFFFFFFFF)) + $l38) & 0xFFFFFFFF;
B2328:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l34 = $l9;
continue 1;
}
B2321:
if (((($l34 & 1) === 0))) { goto B2302; }
B2320:
if ((($l50 !== $l49))) { goto B2353; }
$l59 = ($l35) ? ((($l35 < 1000)) ? $l35 : 1000) : $l59;
goto B2302;
B2353:
$l62 = (($l35 < 65534)) ? $l35 : 65534;
B2302:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
continue 1;
}
B2295:
if (($l62)) { goto B2365; }
namespace\__storeI328($l1 + 853, 1);
goto B2253;
B2365:
if ((($l62 === 1))) { goto B2253; }
if ((($l58 > 999))) { goto B2253; }
$l7 = ($l58 + $l59) & 0xFFFFFFFF;
$l36 = ((($l7 < 1000)) ? $l7 : 1000);
if ((!(($l47 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B2375; }
F1646::run($l22, (\is_int($v64 = $l36 - $l47) ? $v64 : namespace\__sub64($l36, $l47)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(((namespace\__loadI64($l1 + 792)) ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B2381; }
namespace\__storeI32((namespace\f74($l22, 4, 1748341143)), 0);
continue 1;
}
B2381:
$l58 = (namespace\__loadI32($l1 + 828));
B2375:
$l5 = $l58;
$l36 = ((($l5 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l5;
$l7 = ($l58 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === $l5))) { goto B2398; }
$l37 = (namespace\__loadI64($l1 + 792));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1787; }
$l9 = (namespace\__loadI32($l1 + 784));
$t708 = namespace\__loadI32((($l9 + $l7) & 0xFFFFFFFF));
if ((($l62 <= $t708))) { goto B2407; }
if ((((namespace\__loadI64($l1 + 800)) !== 0))) { goto B2413; }
namespace\__store24($l4 + 1176, 0, $l37, $l9);
F569::run(($l4 + 1176) & 0xFFFFFFFF, $l37, $l37, 1748341143);
$l9 = (namespace\__loadI32($l4 + 1176));
$l37 = (namespace\__loadI64($l4 + 1184));
namespace\__store24($l1 + 784, (namespace\__loadI64($l4 + 1192)), $l37, $l9);
B2413:
namespace\__storeI32((($l9 + $l7) & 0xFFFFFFFF), $l62);
B2407:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B2398:
$l58 = (namespace\__loadI32($l1 + 828));
B2253:
if ((($l58 > 99999))) { goto B2208; }
namespace\__storeI32($l1 + 828, ($l58 + $l59) & 0xFFFFFFFF);
B2208:
if (((($l39 & 1) === 0))) { goto B2448; }
$l7 = (F2548::run($l1, $l57, $l44, $l46));
if ((($l54 === 0))) { goto B2447; }
$l9 = 0;
if ((($l43 !== 5))) { goto B2456; }
$l9 = (int)(((namespace\f21($l33, 1058666, 5)) === 0));
B2456:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2462; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2462:
if ((($l9 === 0))) { continue 2; }
F2540::run(($l4 + 88) & 0xFFFFFFFF, $l2, $l32, 1248296);
$l5 = (namespace\__loadI64($l4 + 96));
$l36 = (namespace\__loadI64($l4 + 88));
if ((!(($l32 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B2473; }
if (((($l7 & 1) === 0))) { goto B2478; }
F2538::run($l1, $l2, $l32, $l36, 0);
B2478:
if (((namespace\__loadI32($l1 + 612)))) { goto B2473; }
if (((($l6 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1778; }
$l9 = ($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t732 = namespace\__loadI328S($l9);
if (((($t732 >= 0x80000000 ? $t732 - 0x100000000 : $t732) <= namespace\__s32(4294967231)))) { goto B1777; }
if ((($l36 === $l6))) { goto B2492; }
$t735 = namespace\__loadI328S((($l25 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t735 >= 0x80000000 ? $t735 - 0x100000000 : $t735) <= namespace\__s32(4294967231)))) { goto B1776; }
B2492:
namespace\__storeI64($l4 + 544, -5764607523034234880);
namespace\__storeI32($l4 + 532, 0);
namespace\__storeI32($l4 + 528, $l9);
$l37 = (\is_int($v64 = $l36 - $l32) ? $v64 : namespace\__sub64($l36, $l32));
namespace\__storeI64($l4 + 536, $l37);
namespace\f65(($l4 + 64) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
$l32 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 832, $l32);
$l36 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 824, $l36);
namespace\__storeI64($l4 + 816, (namespace\__loadI64($l4 + 64)));
$l36 = (($l32 < -6917529027641081856)) ? (((($l32 >> 56) & 255)) & 31) : $l36;
if ((($l32 < 1))) { goto B2514; }
namespace\f64(($l4 + 816) & 0xFFFFFFFF);
B2514:
if ((($l36 === 0))) { goto B2473; }
F685::run(($l4 + 40) & 0xFFFFFFFF, $l9, $l37, 1748341143);
$l32 = (namespace\__loadI64($l4 + 40));
$l36 = (namespace\__loadI64($l4 + 48));
$l37 = (namespace\__loadI64($l4 + 56));
$l9 = (namespace\f74($l13, 24, 1748341143));
namespace\__storeI64($l9 + 16, $l37);
namespace\__storeI64($l9 + 8, $l36);
namespace\__storeI64($l9, $l32);
B2473:
if (((($l7 & 1) === 0))) { goto B2446; }
F2554::run($l1);
$l32 = $l5;
continue 2;
B2448:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { continue 2; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
continue 2;
B2447:
$t749 = namespace\__loadI3216U($l1 + 624);
if ((($l56 !== $t749))) { goto B2547; }
F2546::run($l1);
goto B2546;
B2547:
$t751 = namespace\__loadI3216U($l1 + 626);
if ((($l56 !== $t751))) { goto B2546; }
if ((((namespace\__loadI32($l1 + 836)) !== 4294967295))) { goto B2546; }
if (((namespace\__loadI328U($l1 + 855)) & 1)) { goto B2546; }
if (((namespace\__loadI32($l1 + 600)))) { goto B2546; }
namespace\__storeI32($l1 + 836, $l57);
namespace\__storeI64($l1 + 840, 0);
namespace\__storeI32($l1 + 704, $l57);
namespace\__storeI64($l1 + 696, (namespace\__loadI64($l1 + 376)));
namespace\__storeI64($l1 + 688, (namespace\__loadI64($l1 + 352)));
namespace\__storeI64($l1 + 680, (namespace\__loadI64($l1 + 280)));
B2546:
if (($l45)) { goto B2576; }
if (((namespace\f21($l33, 1058191, 3)))) { goto B2576; }
namespace\__storeI328($l1 + 642, 1);
B2576:
if (((($l42 & 4) === 0))) { goto B2584; }
namespace\__storeI64($l4 + 616, -5764607523034234880);
namespace\__storeI32($l4 + 604, 0);
namespace\__storeI32($l4 + 600, $l33);
namespace\__storeI64($l4 + 608, $l43);
F2540::run(($l4 + 224) & 0xFFFFFFFF, $l2, $l32, ($l4 + 600) & 0xFFFFFFFF);
$l36 = (namespace\__loadI64($l4 + 232));
$l5 = (namespace\__loadI64($l4 + 224));
if ((($l43 !== 8))) { goto B2596; }
if ((((namespace\__loadI64($l33)) !== 7018141357218227572))) { goto B2596; }
if ((!(($l32 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2596; }
if ((!(($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1786; }
$l9 = (namespace\__loadI328U((($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 !== 13))) { goto B2607; }
$l37 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (((($l37 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2606; }
$l32 = $l37;
goto B2596;
B2607:
$l32 = namespace\__add64($l32, (((int)(($l9 === 10)))));
goto B2596;
B2606:
if ((!(($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1785; }
$l32 = (((namespace\__loadI328U((($l25 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 10)) ? ((\is_int($v64 = $l32 + 2) ? $v64 : namespace\__add64($l32, 2))) : $l37;
B2596:
namespace\__storeI64($l4 + 592, -5764607523034234880);
namespace\__storeI64($l4 + 584, $l43);
namespace\__storeI32($l4 + 580, 0);
namespace\__storeI32($l4 + 576, $l33);
$l34 = (int)(!(($l32 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
if (((($l7 ^ 4294967295) | $l34) & 1)) { goto B2630; }
$t779 = F2539::run(($l4 + 576) & 0xFFFFFFFF);
F2538::run($l1, $l2, $l32, $l5, $t779);
B2630:
$l9 = 0;
if ((($l43 !== 5))) { goto B2642; }
$l9 = (namespace\f21($l33, 1058666, 5));
if (($l34)) { goto B2647; }
if (($l9)) { goto B2647; }
if ((((namespace\__loadI32($l1 + 612)) === 0))) { goto B2641; }
B2647:
$l9 = (int)(((namespace\f21($l33, 1058755, 5)) === 0));
B2642:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2659; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2659:
$t789 = namespace\__loadI32($l1 + 612);
if (((($l9 & ((int)(($t789 === 0)))) === 0))) { goto B2638; }
if (($l34)) { goto B2638; }
$l37 = (namespace\__loadI64($l1 + 16));
$t793 = namespace\__loadI64($l1 + 8);
if (((((($l37 < -6917529027641081856)) ? (((($l37 >> 56) & 255)) & 31) : $t793) !== 0))) { goto B2638; }
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1781; }
$l9 = ($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t796 = namespace\__loadI328S($l9);
if (((($t796 >= 0x80000000 ? $t796 - 0x100000000 : $t796) <= namespace\__s32(4294967231)))) { goto B1780; }
if ((($l5 === $l6))) { goto B2681; }
$t799 = namespace\__loadI328S((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t799 >= 0x80000000 ? $t799 - 0x100000000 : $t799) <= namespace\__s32(4294967231)))) { goto B1779; }
B2681:
F685::run(($l4 + 200) & 0xFFFFFFFF, $l9, (\is_int($v64 = $l5 - $l32) ? $v64 : namespace\__sub64($l5, $l32)), 1748341143);
$l5 = (namespace\__loadI64($l4 + 216));
namespace\__storeI64($l4 + 856, $l5);
$l32 = (namespace\__loadI64($l4 + 208));
namespace\__storeI64($l4 + 848, $l32);
namespace\__storeI64($l4 + 840, (namespace\__loadI64($l4 + 200)));
if (((namespace\f322(($l4 + 840) & 0xFFFFFFFF, 1248536)) & 1)) { goto B2640; }
$l5 = (namespace\__loadI64($l4 + 856));
namespace\__storeI64($l4 + 1192, $l5);
namespace\__storeI64($l4 + 1184, (namespace\__loadI64($l4 + 848)));
namespace\__storeI64($l4 + 1176, (namespace\__loadI64($l4 + 840)));
if ((($l5 > 0))) { goto B2708; }
if ((($l5 !== -5764607523034234880))) { goto B2707; }
B2708:
namespace\f73(($l4 + 1176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 1192));
B2707:
$l32 = (namespace\__loadI64($l4 + 1184));
$l9 = (namespace\__loadI32($l4 + 1180));
$l34 = (namespace\__loadI32($l4 + 1176));
goto B2639;
B2641:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2726; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2726:
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1784; }
$l9 = ($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t818 = namespace\__loadI328S($l9);
if (((($t818 >= 0x80000000 ? $t818 - 0x100000000 : $t818) <= namespace\__s32(4294967231)))) { goto B1783; }
if ((($l5 === $l6))) { goto B2738; }
$t821 = namespace\__loadI328S((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t821 >= 0x80000000 ? $t821 - 0x100000000 : $t821) <= namespace\__s32(4294967231)))) { goto B1782; }
B2738:
namespace\__storeI64($l4 + 568, -5764607523034234880);
namespace\__storeI32($l4 + 556, 0);
namespace\__storeI32($l4 + 552, $l9);
$l37 = (\is_int($v64 = $l5 - $l32) ? $v64 : namespace\__sub64($l5, $l32));
namespace\__storeI64($l4 + 560, $l37);
namespace\f65(($l4 + 128) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 144));
namespace\__storeI64($l4 + 880, $l5);
$l32 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 872, $l32);
namespace\__storeI64($l4 + 864, (namespace\__loadI64($l4 + 128)));
$l32 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l32;
if ((($l5 < 1))) { goto B2760; }
namespace\f64(($l4 + 864) & 0xFFFFFFFF);
B2760:
if ((($l32 === 0))) { goto B2638; }
F685::run(($l4 + 104) & 0xFFFFFFFF, $l9, $l37, 1748341143);
$l5 = (namespace\__loadI64($l4 + 104));
$l32 = (namespace\__loadI64($l4 + 112));
$l37 = (namespace\__loadI64($l4 + 120));
$l9 = (namespace\f74($l13, 24, 1748341143));
namespace\__storeI64($l9 + 16, $l37);
namespace\__storeI64($l9 + 8, $l32);
namespace\__storeI64($l9, $l5);
goto B2638;
B2640:
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l32;
namespace\f97(($l4 + 1176) & 0xFFFFFFFF, $l5);
F2557::run(($l4 + 840) & 0xFFFFFFFF, 0, $l5, 0, ($l4 + 1176) & 0xFFFFFFFF);
$l33 = (namespace\__loadI32($l4 + 1176));
$l5 = (namespace\__loadI64($l4 + 1184));
F682::run(($l4 + 176) & 0xFFFFFFFF, (($l5 === 0)) ? 1299392 : $l33, $l5);
$l5 = (namespace\__loadI64($l4 + 192));
$l32 = (namespace\__loadI64($l4 + 184));
$l9 = (namespace\__loadI32($l4 + 180));
$l34 = (namespace\__loadI32($l4 + 176));
if ((((namespace\__loadI64($l4 + 1192)) === 0))) { goto B2639; }
namespace\f85($l33);
B2639:
if ((((namespace\__loadI64($l4 + 856)) < 1))) { goto B2802; }
namespace\f64(($l4 + 840) & 0xFFFFFFFF);
B2802:
namespace\__storeI64($l4 + 952, $l5);
namespace\__storeI64($l4 + 944, $l32);
namespace\__storeI32($l4 + 940, $l9);
namespace\__storeI32($l4 + 936, $l34);
namespace\f65(($l4 + 152) & 0xFFFFFFFF, ($l4 + 936) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 168));
namespace\__storeI64($l4 + 928, $l5);
$l32 = (namespace\__loadI64($l4 + 160));
namespace\__storeI64($l4 + 920, $l32);
namespace\__storeI64($l4 + 912, (namespace\__loadI64($l4 + 152)));
if ((((namespace\__loadI64($l4 + 952)) < 1))) { goto B2821; }
namespace\f64(($l4 + 936) & 0xFFFFFFFF);
B2821:
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l32) === 0))) { goto B2827; }
if ((((namespace\__loadI64($l1 + 16)) < 1))) { goto B2830; }
namespace\f64($l1);
B2830:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l4 + 928)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l4 + 920)));
namespace\__storeI64($l1, (namespace\__loadI64($l4 + 912)));
goto B2638;
B2827:
if ((($l5 < 1))) { goto B2638; }
namespace\f64(($l4 + 912) & 0xFFFFFFFF);
B2638:
if (((($l7 & 1) === 0))) { goto B2848; }
F2554::run($l1);
$l32 = $l36;
continue 2;
B2848:
F2558::run($l1);
$l32 = $l36;
continue 2;
B2584:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { continue 2; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
continue 2;
B2446:
F2558::run($l1);
$l32 = $l5;
continue 2;
B1795:
namespace\f48(2033683269, 21);
namespace\__trap();
B1794:
namespace\f48(2033683269, 26);
namespace\__trap();
B1793:
namespace\f48(2033683269, 49);
namespace\__trap();
B1792:
namespace\f48(2033683269, 77);
namespace\__trap();
B1791:
namespace\f48(874170571, 1762);
namespace\__trap();
B1790:
namespace\f48(874170571, 1898);
namespace\__trap();
B1789:
namespace\f45(874170571, 1938);
namespace\__trap();
B1788:
namespace\f45(874170571, 1992);
namespace\__trap();
B1787:
namespace\f48(874170571, 2078);
namespace\__trap();
B1786:
namespace\f48(874170571, 2181);
namespace\__trap();
B1785:
namespace\f48(874170571, 2197);
namespace\__trap();
B1784:
namespace\f48(874170571, 2253);
namespace\__trap();
B1783:
namespace\f52(874170571, 2253);
namespace\__trap();
B1782:
namespace\f52(874170571, 2253);
namespace\__trap();
B1781:
namespace\f48(874170571, 2290);
namespace\__trap();
B1780:
namespace\f52(874170571, 2290);
namespace\__trap();
B1779:
namespace\f52(874170571, 2290);
namespace\__trap();
B1778:
namespace\f48(874170571, 2358);
namespace\__trap();
B1777:
namespace\f52(874170571, 2358);
namespace\__trap();
B1776:
namespace\f52(874170571, 2358);
namespace\__trap();
B1203:
if ((($l40 === $l6))) { goto B2929; }
$t858 = namespace\__loadI328S((($l25 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t858 >= 0x80000000 ? $t858 - 0x100000000 : $t858) <= namespace\__s32(4294967231)))) { goto B1201; }
B2929:
F685::run(($l4 + 360) & 0xFFFFFFFF, $l7, (\is_int($v64 = $l40 - $l5) ? $v64 : namespace\__sub64($l40, $l5)), 1552335863);
$l52 = (namespace\__loadI64($l4 + 376));
namespace\__storeI64($l4 + 1144, $l52);
namespace\__storeI64($l4 + 1136, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 1128, (namespace\__loadI64($l4 + 360)));
F887::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 1128) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 352));
$l55 = (namespace\__loadI64($l4 + 344));
$l7 = (namespace\__loadI32($l4 + 340));
$l9 = (namespace\__loadI32($l4 + 336));
if ((($l52 < 1))) { goto B2953; }
namespace\f64(($l4 + 1128) & 0xFFFFFFFF);
B2953:
namespace\__storeI64($l4 + 1160, $l55);
namespace\__storeI32($l4 + 1156, $l7);
namespace\__storeI32($l4 + 1152, $l9);
namespace\__storeI64($l4 + 1168, $l5);
$l53 = (F2552::run($l1, ($l4 + 1152) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B1202; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1202:
$l50 = $l53 & 65535;
$l7 = ((((($l6 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? $l6 : $l51) & 0xFFFFFFFF);
$l34 = ($l26 + $l7) & 0xFFFFFFFF;
$l9 = ($l27 + $l7) & 0xFFFFFFFF;
$l7 = ($l25 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l40))) { goto B2975; }
$l55 = (namespace\__loadI64($l1 + 376));
$l39 = 0;
$l40 = $l6;
goto B1200;
B2975:
$l39 = ((namespace\__loadI328U($l7)) + 4294967287) & 0xFFFFFFFF;
if ((($l39 > 23))) { goto B2984; }
if ((((((1 << ($l39 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B2984; }
$l34 = ($l34 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l32 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
$l40 = $l32;
continue 1;
B2984:
break;
}
$l55 = (namespace\__loadI64($l1 + 376));
$l39 = 0;
if ((!(($l40 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1200; }
if ((((namespace\__loadI328U((($l25 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 61))) { goto B1200; }
$l5 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
$l32 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B3013; }
$l40 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = (namespace\__loadI328U($l9));
if ((((($l7 + 4294967287) & 0xFFFFFFFF) < 2))) { goto B3012; }
if ((((($l7 + 4294967284) & 0xFFFFFFFF) < 2))) { goto B3012; }
$t883 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t883 === 0) { goto B3012; } elseif ($t883 === 1) { goto B3024; } elseif ($t883 === 2) { goto B3023; } else { goto B3025; }
B3025:
if ((($l7 === 39))) { goto B3023; }
B3024:
$l51 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l32 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l32 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3037; }
$l32 = $l51;
goto B3034;
B3037:
$l7 = (namespace\__loadI328U($l9));
$l34 = ($l7 + 4294967287) & 0xFFFFFFFF;
if ((($l34 > 23))) { goto B3043; }
if ((((1 << ($l34 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B3034; }
B3043:
if ((($l7 === 62))) { goto B3034; }
$l40 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if ((($l7 !== 47))) { goto B3055; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3055; }
if ((((namespace\__loadI328U((($l9 + 1) & 0xFFFFFFFF))) === 62))) { goto B3034; }
B3055:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l32 = $l40;
continue 1;
}
B3034:
F2557::run($l2, $l5, $l32, 1, $l21);
$l5 = (namespace\__loadI64($l1 + 376));
$l40 = (\is_int($v64 = $l5 - $l55) ? $v64 : namespace\__sub64($l5, $l55));
if (((($l5 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B3070; }
$l39 = ($l40 & 0xFFFFFFFF);
goto B3013;
B3070:
namespace\f45(776167931, 423);
namespace\__trap();
B3023:
$l32 = ((($l40 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l40;
$l9 = 0;
$l40 = namespace\__add64(((\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1))), 2);
$l5 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l54 = (int)(!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l54)) { goto B3092; }
$l39 = (namespace\__loadI328U($l34));
if ((($l39 !== $l7))) { goto B3091; }
$l32 = $l5;
B3092:
$l5 = (\is_int($v64 = $l32 - $l40) ? $v64 : namespace\__sub64($l32, $l40));
F2559::run($l1, $l5);
if (($l9 & 1)) { goto B3105; }
$l39 = 0;
if ((!(($l40 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B3086; }
if ((($l40 === $l6))) { goto B3104; }
$t902 = namespace\__loadI328S((($l25 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t902 >= 0x80000000 ? $t902 - 0x100000000 : $t902) > namespace\__s32(4294967231)))) { goto B3104; }
namespace\f52(776167931, 304);
namespace\__trap();
B3105:
$l5 = (namespace\__loadI64($l1 + 376));
F2557::run($l2, $l40, $l32, 1, $l21);
$l40 = (namespace\__loadI64($l1 + 376));
$l5 = (\is_int($v64 = $l40 - $l5) ? $v64 : namespace\__sub64($l40, $l5));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3088; }
namespace\f45(776167931, 335);
namespace\__trap();
B3104:
if ((($l32 === $l6))) { goto B3130; }
$t908 = namespace\__loadI328S((($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t908 >= 0x80000000 ? $t908 - 0x100000000 : $t908) <= namespace\__s32(4294967231)))) { goto B3087; }
B3130:
namespace\f98($l21, ($l25 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5);
$l39 = ($l5 & 0xFFFFFFFF);
goto B3086;
B3091:
$l34 = ($l34 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l9 = ((int)(($l39 === 38))) | $l9;
continue 1;
}
B3088:
$l39 = ($l5 & 0xFFFFFFFF);
goto B3086;
B3087:
namespace\f52(776167931, 304);
namespace\__trap();
B3086:
if (($l54)) { goto B3013; }
$t911 = namespace\__loadI328U((($l25 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l32 = namespace\__add64($l32, (((int)(($t911 === $l7)))));
B3013:
$l40 = $l32;
goto B1200;
B3012:
$l34 = ($l34 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l5 = $l40;
continue 1;
}
B1201:
namespace\f52(776167931, 156);
namespace\__trap();
B1200:
if (($l44 & 1)) { goto B3172; }
$l5 = (namespace\__loadI64($l1 + 352));
$l51 = (\is_int($v64 = $l5 - $l41) ? $v64 : namespace\__sub64($l5, $l41));
if (((($l5 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B3177; }
if ((((15 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B3183; }
$l7 = ((namespace\__loadI32($l20)) + $l38) & 0xFFFFFFFF;
$l5 = namespace\__add64($l48, (((($l41 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l41));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((((int)(($l5 === 0))) === 0))) { goto B3191; }
$l44 = 0;
goto B3171;
B3191:
$l9 = (namespace\__loadI32($l7));
$l7 = ($l7 + 12) & 0xFFFFFFFF;
if ((($l9 !== $l50))) { continue 1; }
break;
}
$l44 = 0;
continue 1;
B3183:
$l7 = (namespace\__loadI32($l1 + 596));
if ((($l7 !== 4294967295))) { goto B3176; }
$l51 = (namespace\__loadI64($l1 + 520));
if (((((int)(((namespace\__loadI64($l1 + 528)) === 0))) === 0))) { goto B3215; }
if ((($l51 === 0))) { goto B3214; }
$l7 = (namespace\__loadI32($l1 + 512));
namespace\__store24($l4 + 1176, 0, $l51, $l7);
F569::run(($l4 + 1176) & 0xFFFFFFFF, $l51, $l51, 1552335863);
$l7 = (namespace\__loadI32($l4 + 1176));
$l5 = (namespace\__loadI64($l4 + 1184));
namespace\__store24($l1 + 512, (namespace\__loadI64($l4 + 1192)), $l5, $l7);
B3215:
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l51 === 0))) { goto B3239; }
namespace\__storeI32((((namespace\__loadI32($l19)) + $l7) & 0xFFFFFFFF), 0);
$l51 = (\is_int($v64 = $l51 + -1) ? $v64 : namespace\__add64($l51, -1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B3239:
$l5 = (namespace\__loadI64($l1 + 352));
B3214:
$l49 = 1;
goto B3175;
B3177:
namespace\f45(776167931, 435);
namespace\__trap();
B3176:
$l49 = ($l7 + 1) & 0xFFFFFFFF;
B3175:
namespace\__storeI32($l1 + 596, $l49);
$l63 = ((($l41 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l41;
$l52 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l52 === $l63))) { goto B3172; }
$t934 = namespace\__loadI64($l1 + 352);
if ((!(($l52 ^ \PHP_INT_MIN) < ($t934 ^ \PHP_INT_MIN)))) { goto B3170; }
$l5 = (namespace\__loadI64($l1 + 520));
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 344)) + (namespace\__mul32((($l52 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF)));
$l51 = $l9;
if (((($l51 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3272; }
F1646::run($l19, namespace\__add64(((\is_int($v64 = $l51 - $l5) ? $v64 : namespace\__sub64($l51, $l5))), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (namespace\__loadI64($l1 + 520));
if (((($l51 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3272; }
namespace\__storeI32((namespace\f74($l19, 4, 1552335863)), 0);
continue 1;
}
B3272:
if ((!(($l51 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1196; }
$l7 = (namespace\__loadI32($l19));
if ((((namespace\__loadI64($l1 + 528)) !== 0))) { goto B3297; }
namespace\__store24($l4 + 1176, 0, $l5, $l7);
F569::run(($l4 + 1176) & 0xFFFFFFFF, $l5, $l5, 1552335863);
$l7 = (namespace\__loadI32($l4 + 1176));
$l5 = (namespace\__loadI64($l4 + 1184));
namespace\__store24($l1 + 512, (namespace\__loadI64($l4 + 1192)), $l5, $l7);
B3297:
namespace\__storeI32((($l7 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l49);
$l52 = (\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1));
continue 1;
}
B3172:
$l5 = (namespace\__loadI64($l1 + 520));
$l51 = $l53 & 65535;
if (((($l51 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3321; }
F1646::run($l19, namespace\__add64(((\is_int($v64 = $l51 - $l5) ? $v64 : namespace\__sub64($l51, $l5))), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (namespace\__loadI64($l1 + 520));
if (((($l51 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3321; }
namespace\__storeI32((namespace\f74($l19, 4, 1552335863)), 0);
continue 1;
}
B3321:
if ((!(($l51 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1195; }
$l44 = 1;
$l7 = (namespace\__loadI32($l19));
$l9 = ($l50 << (2 & 31)) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($l7 + $l9) & 0xFFFFFFFF))) === $l49))) { continue 1; }
if ((((namespace\__loadI64($l1 + 528)) !== 0))) { goto B3348; }
namespace\__store24($l4 + 1176, 0, $l5, $l7);
F569::run(($l4 + 1176) & 0xFFFFFFFF, $l5, $l5, 1552335863);
$l7 = (namespace\__loadI32($l4 + 1176));
$l5 = (namespace\__loadI64($l4 + 1184));
namespace\__store24($l1 + 512, (namespace\__loadI64($l4 + 1192)), $l5, $l7);
B3348:
namespace\__storeI32((($l7 + $l9) & 0xFFFFFFFF), $l49);
$l44 = 1;
B3171:
$l7 = (namespace\f74($l20, 12, 1552335863));
namespace\__storeI32($l7 + 8, $l39);
namespace\__storeI6432($l7 + 4, $l55);
namespace\__storeI32($l7, $l50);
continue 1;
B3170:
break;
}
namespace\f48(776167931, 543);
namespace\__trap();
B1196:
namespace\f48(776167931, 584);
namespace\__trap();
B1195:
namespace\f48(776167931, 640);
namespace\__trap();
B1078:
namespace\f52(874170571, 1483);
namespace\__trap();
B1077:
namespace\f52(874170571, 1483);
namespace\__trap();
B1076:
namespace\f48(874170571, 1483);
namespace\__trap();
B1075:
namespace\f52(874170571, 1473);
namespace\__trap();
B1074:
namespace\f52(874170571, 1473);
namespace\__trap();
B145:
$l37 = ((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l36;
$l34 = ($l36 & 0xFFFFFFFF);
$l7 = ($l25 + $l34) & 0xFFFFFFFF;
$l5 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === $l5))) { goto B3410; }
if (((F2283::run((namespace\__loadI328U($l7)))) & 1)) { goto B3409; }
$l37 = $l5;
B3410:
$l5 = ((($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l37;
$l33 = ($l37 & 0xFFFFFFFF);
$l7 = ($l25 + $l33) & 0xFFFFFFFF;
$l32 = $l37;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l32))) { goto B3426; }
$l32 = $l6;
goto B3423;
B3426:
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
break;
}
B3423:
if ((!(($l36 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { continue 2; }
if ((($l36 === $l6))) { goto B3450; }
$t974 = namespace\__loadI328S((($l25 + $l34) & 0xFFFFFFFF));
if (((($t974 >= 0x80000000 ? $t974 - 0x100000000 : $t974) <= namespace\__s32(4294967231)))) { goto B3449; }
B3450:
if ((($l37 === $l6))) { goto B3457; }
$t977 = namespace\__loadI328S((($l25 + $l33) & 0xFFFFFFFF));
if (((($t977 >= 0x80000000 ? $t977 - 0x100000000 : $t977) <= namespace\__s32(4294967231)))) { goto B3448; }
B3457:
$l5 = (\is_int($v64 = $l37 - $l36) ? $v64 : namespace\__sub64($l37, $l36));
$l7 = ($l25 + $l34) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l1 + 612)) === 0))) { goto B3466; }
namespace\__storeI64($l4 + 808, -5764607523034234880);
namespace\__storeI64($l4 + 800, $l5);
namespace\__storeI32($l4 + 796, 0);
namespace\__storeI32($l4 + 792, $l7);
if (((((F440::run(($l4 + 792) & 0xFFFFFFFF, 1248704)) & 1) === 0))) { continue 2; }
$l9 = (namespace\__loadI32($l1 + 612));
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l9))) { goto B3447; }
namespace\__storeI32($l1 + 612, $l7);
if (($l7)) { continue 2; }
F2560::run($l1, 1248704);
continue 2;
B3466:
if ((((namespace\__loadI32($l1 + 816)) !== 4294967295))) { goto B3488; }
$l9 = 0;
goto B3444;
B3488:
namespace\__storeI64($l4 + 784, -5764607523034234880);
namespace\__storeI64($l4 + 776, $l5);
namespace\__storeI32($l4 + 772, 0);
namespace\__storeI32($l4 + 768, $l7);
$l9 = (F440::run(($l4 + 768) & 0xFFFFFFFF, 1248968));
if ((((namespace\__loadI32($l1 + 816)) === 4294967295))) { goto B3444; }
namespace\__storeI64($l4 + 760, -5764607523034234880);
namespace\__storeI64($l4 + 752, $l5);
namespace\__storeI32($l4 + 748, 0);
namespace\__storeI32($l4 + 744, $l7);
if (((F440::run(($l4 + 744) & 0xFFFFFFFF, 1248656)) & 1)) { goto B3509; }
namespace\__storeI64($l4 + 736, -5764607523034234880);
namespace\__storeI64($l4 + 728, $l5);
namespace\__storeI32($l4 + 724, 0);
namespace\__storeI32($l4 + 720, $l7);
$l34 = (F440::run(($l4 + 720) & 0xFFFFFFFF, 1248752));
namespace\__storeI64($l4 + 712, -5764607523034234880);
namespace\__storeI64($l4 + 704, $l5);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI32($l4 + 696, $l7);
F2560::run($l1, ($l4 + 696) & 0xFFFFFFFF);
if (($l34 & 1)) { goto B3508; }
goto B3443;
B3509:
namespace\__storeI64($l4 + 712, -5764607523034234880);
namespace\__storeI64($l4 + 704, $l5);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI32($l4 + 696, $l7);
F2560::run($l1, ($l4 + 696) & 0xFFFFFFFF);
B3508:
if ((((namespace\__loadI32($l1 + 832)) === 0))) { goto B3446; }
namespace\__storeI64($l4 + 688, -5764607523034234880);
namespace\__storeI64($l4 + 680, $l5);
namespace\__storeI32($l4 + 676, 0);
namespace\__storeI32($l4 + 672, $l7);
if (((((F440::run(($l4 + 672) & 0xFFFFFFFF, 1248752)) & 1) === 0))) { continue 2; }
$l7 = (namespace\__loadI32($l1 + 832));
$l9 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l7))) { goto B3445; }
namespace\__storeI32($l1 + 832, $l9);
continue 2;
B3449:
namespace\f52(874170571, 828);
namespace\__trap();
B3448:
namespace\f52(874170571, 828);
namespace\__trap();
B3447:
namespace\f45(874170571, 849);
namespace\__trap();
B3446:
namespace\__storeI64($l1 + 584, 0);
namespace\__storeI32($l1 + 816, 4294967295);
continue 2;
B3445:
namespace\f45(874170571, 909);
namespace\__trap();
B3444:
namespace\__storeI64($l4 + 712, -5764607523034234880);
namespace\__storeI64($l4 + 704, $l5);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI32($l4 + 696, $l7);
F2560::run($l1, ($l4 + 696) & 0xFFFFFFFF);
B3443:
if (((($l9 & 1) === 0))) { goto B3576; }
if ((((namespace\__loadI32($l1 + 832)) === 0))) { goto B3575; }
B3576:
$l9 = (namespace\__loadI32($l1 + 816));
goto B3574;
B3575:
$t1005 = F2543::run($l1);
$l9 = (namespace\__loadI32($l1 + 816));
if ((($t1005 !== $l9))) { goto B3574; }
if (((((F2544::run($l1)) & 1) === 0))) { continue 2; }
namespace\__storeI64($l1 + 808, $l32);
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
goto B141;
B3574:
if ((($l9 !== 4294967295))) { continue 2; }
if (((namespace\__loadI32($l1 + 824)))) { continue 2; }
if ((((namespace\__loadI32($l1 + 836)) === 4294967295))) { continue 2; }
if (((namespace\__loadI328U($l1 + 855)) & 1)) { continue 2; }
if (((namespace\__loadI32($l1 + 600)))) { continue 2; }
if (((((int)(((namespace\__loadI64($l1 + 472)) === 0))) === 0))) { continue 2; }
$t1027 = F2543::run($l1);
$t1028 = namespace\__loadI32($l1 + 836);
if ((($t1027 !== $t1028))) { continue 2; }
namespace\__storeI64($l4 + 1192, -5764607523034234880);
namespace\__storeI64($l4 + 1184, $l5);
namespace\__storeI32($l4 + 1180, 0);
namespace\__storeI32($l4 + 1176, $l7);
if (((F440::run(($l4 + 1176) & 0xFFFFFFFF, 1248296)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1168, -5764607523034234880);
namespace\__storeI64($l4 + 1160, $l5);
namespace\__storeI32($l4 + 1156, 0);
namespace\__storeI32($l4 + 1152, $l7);
if (((F440::run(($l4 + 1152) & 0xFFFFFFFF, 1248440)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1144, -5764607523034234880);
namespace\__storeI64($l4 + 1136, $l5);
namespace\__storeI32($l4 + 1132, 0);
namespace\__storeI32($l4 + 1128, $l7);
if (((F440::run(($l4 + 1128) & 0xFFFFFFFF, 1248344)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1120, -5764607523034234880);
namespace\__storeI64($l4 + 1112, $l5);
namespace\__storeI32($l4 + 1108, 0);
namespace\__storeI32($l4 + 1104, $l7);
if (((F440::run(($l4 + 1104) & 0xFFFFFFFF, 1249016)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1096, -5764607523034234880);
namespace\__storeI64($l4 + 1088, $l5);
namespace\__storeI32($l4 + 1084, 0);
namespace\__storeI32($l4 + 1080, $l7);
if (((F440::run(($l4 + 1080) & 0xFFFFFFFF, 1248320)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1072, -5764607523034234880);
namespace\__storeI64($l4 + 1064, $l5);
namespace\__storeI32($l4 + 1060, 0);
namespace\__storeI32($l4 + 1056, $l7);
if (((F440::run(($l4 + 1056) & 0xFFFFFFFF, 1248704)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1048, -5764607523034234880);
namespace\__storeI64($l4 + 1040, $l5);
namespace\__storeI32($l4 + 1036, 0);
namespace\__storeI32($l4 + 1032, $l7);
if (((F440::run(($l4 + 1032) & 0xFFFFFFFF, 1248824)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1024, -5764607523034234880);
namespace\__storeI64($l4 + 1016, $l5);
namespace\__storeI32($l4 + 1012, 0);
namespace\__storeI32($l4 + 1008, $l7);
if (((F440::run(($l4 + 1008) & 0xFFFFFFFF, 1248992)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1000, -5764607523034234880);
namespace\__storeI64($l4 + 992, $l5);
namespace\__storeI32($l4 + 988, 0);
namespace\__storeI32($l4 + 984, $l7);
if (((F440::run(($l4 + 984) & 0xFFFFFFFF, 1248728)) & 1)) { continue 2; }
$l7 = ((namespace\__loadI32($l1 + 840)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B3698; }
namespace\__storeI32($l1 + 840, $l7);
$t1050 = namespace\__loadI32($l1 + 848);
if ((($l7 < $t1050))) { continue 2; }
namespace\__storeI64($l1 + 808, $l32);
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
goto B141;
B3698:
namespace\f45(874170571, 1005);
namespace\__trap();
B3409:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
break;
}
B142:
namespace\__storeI328($l0, 0);
namespace\__storeI64($l1 + 808, $l5);
B141:
$__bloodpdfEngineG0 = ($l4 + 1200) & 0xFFFFFFFF;
}
}
