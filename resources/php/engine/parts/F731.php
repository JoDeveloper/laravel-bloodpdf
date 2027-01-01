<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F731 {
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
$l4 = ($__bloodpdfEngineG0 - 1200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (($l3 & 1)) { goto B65; }
if ((($l6 === 0))) { goto B65; }
$t4 = namespace\__loadI32($l2);
$l7 = ((((($l6 & 0xFFFFFFFF)) + ((($l5 < -6917529027641081856)) ? $l2 : $t4)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B65; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
goto B64;
}
B65:
$l8 = 0;
B64:
if (((namespace\__loadI328U($l1 + 796)))) { goto B88; }
if (($l3 & 1)) { goto B92; }
if (((($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B88; }
B92:
namespace\__storeI328($l1 + 796, 1);
if (((($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B88; }
$t13 = namespace\__loadI32($l2);
$l7 = (($l5 < -6917529027641081856)) ? $l2 : $t13;
if ((((namespace\__loadI328U($l7)) !== 239))) { goto B88; }
if ((((namespace\__loadI328U((($l7 + 1) & 0xFFFFFFFF))) !== 187))) { goto B88; }
if ((((namespace\__loadI328U((($l7 + 2) & 0xFFFFFFFF))) !== 191))) { goto B88; }
namespace\__storeI64($l1 + 752, 3);
B88:
$l10 = ($l0 + 24) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l6 + -2) ? $v64 : namespace\__add64($l6, -2));
$l12 = (\is_int($v64 = $l6 + -32) ? $v64 : namespace\__add64($l6, -32));
$l13 = ($l1 + 512) & 0xFFFFFFFF;
$l14 = ($l1 + 624) & 0xFFFFFFFF;
$l15 = ($l1 + 488) & 0xFFFFFFFF;
$l16 = ($l1 + 72) & 0xFFFFFFFF;
$l17 = ($l1 + 24) & 0xFFFFFFFF;
$l18 = ($l1 + 48) & 0xFFFFFFFF;
$l19 = ($l1 + 344) & 0xFFFFFFFF;
$l20 = ($l1 + 368) & 0xFFFFFFFF;
$l21 = ($l1 + 728) & 0xFFFFFFFF;
$l22 = ($l1 + 572) & 0xFFFFFFFF;
$l23 = ($l1 + 576) & 0xFFFFFFFF;
$t20 = namespace\__loadI32($l2);
$l24 = (($l5 < -6917529027641081856)) ? $l2 : $t20;
$l25 = ($l24 + 2) & 0xFFFFFFFF;
$l26 = ($l24 + 1) & 0xFFFFFFFF;
$l27 = ($l24 + 11) & 0xFFFFFFFF;
$l28 = ((((($l6 & 0xFFFFFFFF)) + $l24) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l29 = (($l4 + 1152) & 0xFFFFFFFF) | 4;
$l30 = (($l4 + 1176) & 0xFFFFFFFF) | 4;
$l31 = (namespace\__loadI64($l1 + 752));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B156; }
$l6 = $l31;
goto B155;
B156:
$l32 = ($l31 & 0xFFFFFFFF);
$l7 = ($l24 + $l32) & 0xFFFFFFFF;
$l33 = 0;
$l5 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l5))) { goto B169; }
$l5 = $l6;
goto B166;
B169:
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l9 === 38))) { goto B176; }
if ((($l9 === 60))) { goto B166; }
goto B175;
B176:
$l33 = 1;
B175:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B166:
if ((!(($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B193; }
$l34 = $l3 & 1;
if (($l34)) { goto B198; }
if ((($l5 === $l6))) { goto B197; }
B198:
$l7 = (namespace\__loadI328U($l1 + 584));
$l35 = $l5;
goto B196;
B197:
$l35 = $l6;
if (((($l33 & 1) === 0))) { goto B211; }
$l36 = (namespace\__ltu64(((\is_int($v64 = $l31 + 32) ? $v64 : namespace\__add64($l31, 32))), $l6)) ? $l12 : $l31;
$l7 = $l28;
$l35 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l36 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B217; }
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l37 = (namespace\__loadI328U($l7));
$l9 = ($l37 + 4294967287) & 0xFFFFFFFF;
if ((($l9 > 29))) { goto B223; }
if ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B217; }
if ((($l9 === 29))) { goto B211; }
B223:
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l37 !== 59))) { continue 1; }
break;
}
B217:
$l35 = $l6;
B211:
$l7 = (namespace\__loadI328U($l1 + 584));
if ((!(($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B196; }
if (((($l7 & 1) === 0))) { goto B196; }
$l36 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l35 = (((namespace\__loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 13)) ? $l36 : $l35;
$l7 = 1;
B196:
if ((!(($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B253; }
if (((($l7 & 1) === 0))) { goto B253; }
namespace\__storeI328($l1 + 584, 0);
$l7 = (namespace\__loadI328U((($l24 + $l32) & 0xFFFFFFFF)));
if ((($l7 !== 13))) { goto B260; }
$l36 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
if (((($l36 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B259; }
$l31 = $l36;
goto B253;
B260:
$l31 = namespace\__add64($l31, (((int)(($l7 === 10)))));
goto B253;
B259:
$l31 = (((namespace\__loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 10)) ? ((\is_int($v64 = $l31 + 2) ? $v64 : namespace\__add64($l31, 2))) : $l36;
B253:
if ((!(($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B277; }
F2535::run($l1, $l2, $l31, $l35, $l33);
B277:
if (($l34)) { goto B193; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B193; }
namespace\__storeI328($l0, 0);
namespace\__storeI64($l1 + 752, $l35);
goto B138;
B193:
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B290; }
$l6 = $l5;
goto B155;
B290:
namespace\__storeI328($l1 + 584, 0);
$l35 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if (($l3 & 1)) { goto B298; }
$l7 = 0;
$l9 = (int)(!(($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l9)) { goto B302; }
$l7 = (namespace\__loadI328U((($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B302; }
if (((($l7 & 255) === 47))) { goto B298; }
B302:
$l31 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
$l33 = (int)(!(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l33)) { goto B313; }
if ((((namespace\__loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 62))) { goto B313; }
$l7 = $l7 & 255;
if ((((int)(($l7 !== 63))) & ((int)(($l7 !== 33))))) { goto B298; }
B313:
if (($l9)) { goto B139; }
$l38 = ($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l34 = (namespace\__loadI328S($l38));
if ((($l34 !== 33))) { goto B329; }
if (($l33)) { goto B335; }
if ((((namespace\__loadI328U((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B335; }
if ((((namespace\__loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B335; }
F1936::run(($l4 + 432) & 0xFFFFFFFF, $l2, 1248552, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4)));
$t69 = namespace\__loadI64($l4 + 440);
$l31 = (((namespace\__loadI64($l4 + 432)) === 0)) ? $t69 : $l6;
$l36 = (\is_int($v64 = $l31 + 3) ? $v64 : namespace\__add64($l31, 3));
if (((($l36 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B327; }
if (((($l6 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B139; }
goto B298;
B335:
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 8) ? $v64 : namespace\__add64($l5, 8))), $l6))) { goto B355; }
if (((((F2279::run($l2, $l5, 1248624)) & 1) === 0))) { goto B355; }
F1936::run(($l4 + 448) & 0xFFFFFFFF, $l2, 1248192, (\is_int($v64 = $l5 + 9) ? $v64 : namespace\__add64($l5, 9)));
$t76 = namespace\__loadI64($l4 + 456);
$l31 = (((namespace\__loadI64($l4 + 448)) === 0)) ? $t76 : $l6;
$l36 = (\is_int($v64 = $l31 + 3) ? $v64 : namespace\__add64($l31, 3));
if (((($l36 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B328; }
if (((($l6 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B139; }
goto B298;
B355:
if (($l33)) { goto B139; }
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7)) !== 91))) { goto B374; }
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 9) ? $v64 : namespace\__add64($l5, 9))), $l6))) { goto B139; }
B374:
$l31 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B139; }
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
goto B298;
}
B329:
if (((($l34 & 4294967279) !== 47))) { goto B396; }
$l31 = (\is_int($v64 = $l11 - $l5) ? $v64 : namespace\__sub64($l11, $l5));
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l31 === 0))) { goto B139; }
$l31 = (\is_int($v64 = $l31 + -1) ? $v64 : namespace\__add64($l31, -1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
goto B298;
}
B396:
if ((((((($l34 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B298; }
$l7 = $l38;
$l31 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B139; }
$l37 = (namespace\__loadI328S($l7));
if (((F2280::run($l37)) & 1)) { goto B422; }
$l9 = 0;
$l36 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B139; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\ord($__bloodpdfEngineM[$addr]));
$l32 = $l9 & 255;
if ((($l32 === 0))) { goto B438; }
$l9 = (($l33 === $l32)) ? 0 : $l9;
goto B437;
B438:
if ((($l33 === 34))) { goto B445; }
if ((($l33 === 39))) { goto B445; }
if ((($l33 === 62))) { goto B450; }
$l9 = 0;
goto B437;
B450:
$l31 = (\is_int($v64 = $l31 - $l35) ? $v64 : namespace\__sub64($l31, $l35));
if ((((8 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B298; }
if (((((1 << ($l31 & 63)) & 352) === 0))) { goto B298; }
if (((($l34 >= 0x80000000 ? $l34 - 0x100000000 : $l34) <= namespace\__s32(4294967231)))) { goto B462; }
if (((($l37 >= 0x80000000 ? $l37 - 0x100000000 : $l37) <= namespace\__s32(4294967231)))) { goto B461; }
F701::run(($l4 + 504) & 0xFFFFFFFF, $l38, $l31, 3546845631);
$l39 = (namespace\__loadI64($l4 + 520));
namespace\__storeI64($l4 + 1168, $l39);
namespace\__storeI64($l4 + 1160, (namespace\__loadI64($l4 + 512)));
namespace\__storeI64($l4 + 1152, (namespace\__loadI64($l4 + 504)));
F884::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 1152) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l4 + 496));
namespace\__storeI64($l4 + 1192, $l31);
$l40 = (namespace\__loadI64($l4 + 488));
namespace\__storeI64($l4 + 1184, $l40);
namespace\__storeI32($l4 + 1180, (namespace\__loadI32($l4 + 484)));
$l7 = (namespace\__loadI32($l4 + 480));
namespace\__storeI32($l4 + 1176, $l7);
if ((($l39 < 1))) { goto B487; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B487:
$l9 = (int)(($l31 < -6917529027641081856));
$l39 = namespace\__add64((($l9) ? (((($l31 >> 56) & 255)) & 31) : $l40), -5);
if ((((1 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B494; }
$t115 = ($l39 & 0xFFFFFFFF);
if ($t115 === 0) { goto B500; } elseif ($t115 === 1) { goto B499; } else { goto B500; }
B500:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1058542, 5)))) { goto B494; }
goto B493;
B499:
if ((((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1050824, 6)) === 0))) { goto B493; }
B494:
if (((((F2536::run(($l4 + 1176) & 0xFFFFFFFF)) & 1) === 0))) { goto B492; }
B493:
$l39 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
F2537::run(($l4 + 464) & 0xFFFFFFFF, $l2, $l39, ($l4 + 1176) & 0xFFFFFFFF);
$l36 = (namespace\__loadI64($l4 + 472));
$l40 = (namespace\__loadI64($l4 + 464));
if ((($l31 < 1))) { goto B523; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B523:
if ((!(($l39 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B139; }
if (((($l6 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B139; }
if (((($l40 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B298; }
goto B139;
B492:
if ((($l31 < 1))) { goto B298; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
goto B298;
B462:
namespace\f52(1773422815, 305);
namespace\__trap();
B461:
namespace\f52(1773422815, 305);
namespace\__trap();
B445:
$l9 = $l33;
B437:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
continue 1;
}
B422:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
continue 1;
}
B328:
namespace\f45(1773422815, 87);
namespace\__trap();
B327:
namespace\f45(1773422815, 59);
namespace\__trap();
B298:
if (((($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B154; }
F2538::run($l1);
B155:
namespace\__storeI64($l1 + 752, $l6);
if (((($l3 & 1) === 0))) { goto B153; }
namespace\__storeI328($l0, 2);
goto B138;
B154:
$l32 = ($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l32) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\ord($__bloodpdfEngineM[$addr]));
$l31 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
$l9 = (int)(!(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l9)) { goto B579; }
if ((($l7 !== 33))) { goto B579; }
if ((((namespace\__loadI328U((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B579; }
if ((((namespace\__loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B579; }
$l31 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
F1936::run(($l4 + 8) & 0xFFFFFFFF, $l2, 1248552, $l31);
$t138 = namespace\__loadI64($l4 + 16);
$l5 = (((namespace\__loadI64($l4 + 8)) === 0)) ? $t138 : $l6;
F2539::run($l1, $l2, $l31, $l5);
$l31 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
if (((($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B152; }
$l31 = ((($l6 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l6 : $l31;
continue 1;
B579:
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 8) ? $v64 : namespace\__add64($l5, 8))), $l6))) { goto B607; }
if ((($l7 !== 33))) { goto B607; }
if (((((F2279::run($l2, $l5, 1248624)) & 1) === 0))) { goto B606; }
$l31 = (\is_int($v64 = $l5 + 9) ? $v64 : namespace\__add64($l5, 9));
F1936::run(($l4 + 24) & 0xFFFFFFFF, $l2, 1248192, $l31);
$t145 = namespace\__loadI64($l4 + 32);
$l5 = (((namespace\__loadI64($l4 + 24)) === 0)) ? $t145 : $l6;
$t147 = namespace\__loadI32($l1 + 544);
$t148 = namespace\__loadI32($l1 + 548);
if ((((int)(($t147 !== 0))) & ((int)(($t148 === 0))))) { goto B622; }
if ((((namespace\__loadI32($l1 + 552)) === 0))) { goto B621; }
B622:
F2535::run($l1, $l2, $l31, $l5, 0);
goto B620;
B621:
F2539::run($l1, $l2, $l31, $l5);
B620:
$l31 = (\is_int($v64 = $l5 + 3) ? $v64 : namespace\__add64($l5, 3));
if (((($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B151; }
$l31 = ((($l6 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l6 : $l31;
continue 1;
B607:
if ((($l7 === 63))) { goto B606; }
if ((($l7 === 47))) { goto B605; }
if ((($l7 !== 33))) { goto B604; }
B606:
$l31 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B653; }
$l31 = $l6;
continue 2;
B653:
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 === 62))) { continue 2; }
continue 1;
}
B605:
$l35 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
if ((!(($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B668; }
if ((((namespace\__loadI328U((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 116))) { goto B668; }
if ((((namespace\__loadI328U((($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 62))) { goto B668; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B668; }
if (($addr = $l1 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l35 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l35 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B668; }
$l7 = $l22;
$l9 = (namespace\__loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 === 100))) { goto B688; }
if ((($l9 !== 114))) { goto B668; }
$l7 = $l23;
B688:
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l33 = (namespace\__loadI32((($t172 + (((($l31 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l33 ^ \PHP_INT_MIN) < ($t171 ^ \PHP_INT_MIN)))) { goto B150; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l33 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l33 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t176 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t177 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($t176 !== $t177))) { goto B668; }
if (($addr = $l33 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B668; }
namespace\__storeI64($l1 + 448, $l31);
$l31 = (\is_int($v64 = $l5 + 5) ? $v64 : namespace\__add64($l5, 5));
if ((($l9 !== 114))) { continue 1; }
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { continue 1; }
if (((namespace\__loadI32($l1 + 776)))) { continue 1; }
$t186 = F2540::run($l1);
$t187 = namespace\__loadI32($l1 + 760);
if ((($t186 !== $t187))) { continue 1; }
if (((((F2541::run($l1)) & 1) === 0))) { continue 1; }
namespace\__storeI64($l1 + 752, $l31);
namespace\__storeI328($l0 + 20, 1);
namespace\__storeI328($l0, 1);
$l5 = (namespace\__loadI64($l1 + 592));
namespace\__storeI64($l10, $l5);
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l1 + 600)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l1 + 608)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l1 + 616)));
namespace\__storeI32($l0 + 16, (namespace\__loadI32($l1 + 768)));
namespace\__storeI6432($l0 + 12, $l5);
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l1 + 760)));
goto B138;
B668:
$l35 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l31 = ((($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l35;
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B761; }
$l35 = $l31;
goto B142;
B761:
$l9 = ((namespace\__loadI328U($l7)) + 4294967287) & 0xFFFFFFFF;
if ((($l9 > 23))) { goto B142; }
if ((((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B142; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
continue 1;
}
B604:
if ((((((($l7 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B778; }
if ((($l7 !== 116))) { goto B143; }
if (($l9)) { goto B143; }
if (($addr = $l1 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\unpack('V', $__bloodpdfEngineM, $addr)[1]))) { goto B143; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B143; }
$l7 = (namespace\__loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l33 = ($l5 & 0xFFFFFFFF);
$l9 = (namespace\__loadI328U((($l25 + $l33) & 0xFFFFFFFF)));
if ((($l9 !== 114))) { goto B795; }
if ((($l7 === 62))) { goto B145; }
B795:
if ((($l9 !== 100))) { goto B143; }
if ((($l7 === 62))) { goto B806; }
if ((($l7 !== 32))) { goto B143; }
B806:
$l9 = (F2540::run($l1));
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l9 ^ \PHP_INT_MIN) < ($t216 ^ \PHP_INT_MIN)))) { goto B149; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t219 = namespace\__loadI3216U((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t220 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($t219 !== $t220))) { goto B143; }
if ((($l7 !== 62))) { goto B825; }
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B144; }
if (((namespace\__loadI32($l1 + 776)))) { goto B144; }
$t227 = namespace\__loadI32($l1 + 728);
$l7 = (namespace\__loadI32($l1 + 772));
$l9 = ($t227 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l35 = (namespace\__loadI64($l1 + 736));
$l31 = $l7;
$l35 = ((($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l31;
$l31 = (\is_int($v64 = $l35 - $l31) ? $v64 : namespace\__sub64($l35, $l31));
$l33 = ($l35 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l31 === 0))) { goto B848; }
if (((namespace\__loadI32($l9)))) { goto B847; }
$l33 = $l7;
B848:
$l7 = ($l33 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B147; }
namespace\__storeI32($l1 + 772, $l7);
goto B144;
B847:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B148; }
namespace\__storeI32($l1 + 772, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + -1) ? $v64 : namespace\__add64($l31, -1));
continue 1;
}
B825:
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 12) ? $v64 : namespace\__add64($l5, 12))), $l6))) { goto B143; }
if (((((F2279::run($l2, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4)), 1248768)) & 1) === 0))) { goto B143; }
$l36 = (\is_int($v64 = $l5 + 11) ? $v64 : namespace\__add64($l5, 11));
$l39 = ((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l36;
$l7 = ($l27 + $l33) & 0xFFFFFFFF;
$l31 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B882; }
$l31 = $l39;
goto B146;
B882:
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t240 = ((\ord($__bloodpdfEngineM[$addr])) + 4294967262) & 0xFFFFFFFF;
if ($t240 === 0) { goto B146; } elseif ($t240 === 1) { goto B888; } elseif ($t240 === 2) { goto B888; } elseif ($t240 === 3) { goto B888; } elseif ($t240 === 4) { goto B143; } else { goto B888; }
B888:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
continue 1;
}
B778:
F2538::run($l1);
$l31 = $l35;
continue 1;
B153:
namespace\__storeI328($l0, 0);
goto B138;
B152:
namespace\f45(874170571, 461);
namespace\__trap();
B151:
namespace\f45(874170571, 534);
namespace\__trap();
B150:
namespace\f48(874170571, 669);
namespace\__trap();
B149:
namespace\f48(874170571, 1168);
namespace\__trap();
B148:
namespace\f45(874170571, 1222);
namespace\__trap();
B147:
namespace\f45(874170571, 1232);
namespace\__trap();
B146:
$l39 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
if ((!(($l39 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B143; }
$l33 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l33) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 34))) { goto B143; }
if ((((namespace\__loadI328U((($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 62))) { goto B143; }
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B935; }
if (((namespace\__loadI32($l1 + 776)))) { goto B935; }
$t250 = namespace\__loadI32($l1 + 728);
$l7 = (namespace\__loadI32($l1 + 772));
$l9 = ($t250 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l35 = (namespace\__loadI64($l1 + 736));
$l5 = $l7;
$l35 = ((($l5 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l5;
$l5 = (\is_int($v64 = $l35 - $l5) ? $v64 : namespace\__sub64($l35, $l5));
$l32 = ($l35 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B957; }
if (((namespace\__loadI32($l9)))) { goto B956; }
$l32 = $l7;
B957:
$l7 = ($l32 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B953; }
namespace\__storeI32($l1 + 772, $l7);
goto B935;
B956:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B971; }
namespace\__storeI32($l1 + 772, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
continue 1;
B971:
break;
}
namespace\f45(874170571, 1362);
namespace\__trap();
B953:
namespace\f45(874170571, 1372);
namespace\__trap();
B935:
if (($addr = $l1 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l5 = (\is_int($v64 = $l31 - $l36) ? $v64 : namespace\__sub64($l31, $l36));
$l32 = ($l5 & 0xFFFFFFFF);
if ((($l32 === 0))) { goto B993; }
$l7 = ($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t260 = namespace\__loadI328S($l7);
if (((($t260 >= 0x80000000 ? $t260 - 0x100000000 : $t260) <= namespace\__s32(4294967231)))) { goto B992; }
$t262 = namespace\__loadI328S($l33);
if (((($t262 >= 0x80000000 ? $t262 - 0x100000000 : $t262) <= namespace\__s32(4294967231)))) { goto B991; }
namespace\f98($l20, $l7, $l5);
B993:
if (($addr = $l1 + 578) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
$l7 = (namespace\f74($l19, 12, 1748341143));
namespace\__storeI32($l7 + 8, $l32);
namespace\__storeI32($l7 + 4, $l9);
namespace\__storeI32($l7, $l33);
$l31 = (F2542::run($l1, $l2, (\is_int($v64 = $l31 + 2) ? $v64 : namespace\__add64($l31, 2)), 1));
continue 1;
B992:
namespace\f52(874170571, 1396);
namespace\__trap();
B991:
namespace\f52(874170571, 1396);
namespace\__trap();
B145:
$l7 = (F2540::run($l1));
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l7 ^ \PHP_INT_MIN) < ($t268 ^ \PHP_INT_MIN)))) { goto B1027; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t271 = namespace\__loadI3216U((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
if (($addr = $l1 + 568) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t272 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($t271 !== $t272))) { goto B143; }
F2543::run($l1);
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B1040; }
if (((namespace\__loadI32($l1 + 776)))) { goto B1040; }
namespace\__storeI32($l1 + 772, 0);
B1040:
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t278 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t280 = F2544::run($l1, 1, $t278, 0, $t279, 0);
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t281 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t282 = F2545::run($l1, $t280, $t281, 0);
$l31 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
continue 1;
B1027:
namespace\f48(874170571, 1088);
namespace\__trap();
B144:
$l31 = (F2542::run($l1, $l2, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4)), 0));
continue 1;
B143:
$l39 = ((($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l35;
$l7 = $l32;
$l31 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1082; }
if (((F2280::run((namespace\__loadI328U($l7)))) & 1)) { goto B1081; }
$l39 = $l31;
B1082:
$l41 = (F2546::run($l2, $l35, $l39)) & 1;
if (($l41)) { goto B1077; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1095; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1078; }
B1095:
namespace\f48(874170571, 1473);
namespace\__trap();
B1081:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
continue 1;
}
B1078:
$t292 = namespace\__loadI328S($l32);
if (((($t292 >= 0x80000000 ? $t292 - 0x100000000 : $t292) <= namespace\__s32(4294967231)))) { goto B1071; }
if ((($l39 === $l6))) { goto B1112; }
$t295 = namespace\__loadI328S((($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t295 >= 0x80000000 ? $t295 - 0x100000000 : $t295) <= namespace\__s32(4294967231)))) { goto B1072; }
B1112:
F701::run(($l4 + 408) & 0xFFFFFFFF, $l32, (\is_int($v64 = $l39 - $l35) ? $v64 : namespace\__sub64($l39, $l35)), 1748341143);
$l36 = (namespace\__loadI64($l4 + 424));
namespace\__storeI64($l4 + 904, $l36);
namespace\__storeI64($l4 + 896, (namespace\__loadI64($l4 + 416)));
namespace\__storeI64($l4 + 888, (namespace\__loadI64($l4 + 408)));
F884::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 888) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 400));
$l31 = (namespace\__loadI64($l4 + 392));
$l9 = (namespace\__loadI32($l4 + 388));
$l7 = (namespace\__loadI32($l4 + 384));
if ((($l36 < 1))) { goto B1136; }
namespace\f64(($l4 + 888) & 0xFFFFFFFF);
B1136:
namespace\__storeI32($l4 + 964, $l9);
namespace\__storeI64($l4 + 976, $l5);
namespace\__storeI64($l4 + 968, $l31);
$l9 = (int)(($l5 < -6917529027641081856));
$l42 = ($l9) ? (((($l5 >> 56) & 255)) & 31) : $l31;
namespace\__storeI32($l4 + 960, $l7);
$l32 = ($l9) ? (($l4 + 960) & 0xFFFFFFFF) : $l7;
goto B1076;
B1077:
namespace\__store24($l4 + 960, 0, 0, 1097744);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1073; }
if (((($l6 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1073; }
$t307 = namespace\__loadI328S($l32);
if (((($t307 >= 0x80000000 ? $t307 - 0x100000000 : $t307) <= namespace\__s32(4294967231)))) { goto B1074; }
if ((($l39 === $l6))) { goto B1161; }
$t310 = namespace\__loadI328S((($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t310 >= 0x80000000 ? $t310 - 0x100000000 : $t310) <= namespace\__s32(4294967231)))) { goto B1075; }
B1161:
$l42 = (\is_int($v64 = $l39 - $l35) ? $v64 : namespace\__sub64($l39, $l35));
B1076:
$l38 = 0;
$l43 = (int)(($l42 !== 3));
if (($l43)) { goto B1171; }
$l38 = (int)(((namespace\f21($l32, 1056916, 3)) === 0));
B1171:
$t314 = namespace\__loadI32($l1 + 544);
$t315 = namespace\__loadI32($l1 + 548);
$l44 = (((int)(($t314 !== 0))) & ((int)(($t315 === 0)))) | $l38;
$l45 = (namespace\__loadI64($l1 + 376));
$l5 = (namespace\__loadI64($l1 + 352));
$l40 = $l5 & 4294967295;
$l46 = (\is_int($v64 = 1 - $l40) ? $v64 : namespace\__sub64(1, $l40));
$l37 = namespace\__mul32((($l5 & 0xFFFFFFFF)), 12);
$l31 = $l39;
$l36 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l47 = 0;
if ((!(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1198; }
$l7 = ($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B1198; }
$l33 = (namespace\__loadI328U($l7));
$l9 = ($l33 + 4294967287) & 0xFFFFFFFF;
if ((($l9 > 23))) { goto B1207; }
if ((((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B1207; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l5 = $l31;
continue 1;
B1207:
break;
}
if ((($l33 === 47))) { goto B1222; }
$l9 = $l7;
$l48 = $l5;
if ((($l33 !== 62))) { goto B1197; }
$l31 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
goto B1198;
B1222:
$l31 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l36 = $l31;
if ((!(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { continue 1; }
$l36 = $l31;
if ((((namespace\__loadI328U((($l7 + 1) & 0xFFFFFFFF))) !== 62))) { continue 1; }
$l31 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l47 = 1;
B1198:
$l5 = (namespace\__loadI64($l1 + 352));
$l49 = (\is_int($v64 = $l5 - $l40) ? $v64 : namespace\__sub64($l5, $l40));
if (((($l5 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1195; }
if ((((namespace\__loadI32($l1 + 556)) === 0))) { goto B1194; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1251; }
namespace\__storeI64($l1 + 352, $l40);
B1251:
$t333 = namespace\__loadI64($l1 + 376);
if ((!(($l45 ^ \PHP_INT_MIN) < ($t333 ^ \PHP_INT_MIN)))) { goto B1256; }
namespace\__storeI64($l1 + 376, $l45);
B1256:
$l7 = 1;
if ((($l42 !== 8))) { goto B1263; }
$t336 = namespace\__loadI64($l32);
$l7 = $l47 | ((int)(($t336 !== 7310575213499737460)));
B1263:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B1269; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B1269:
if (($l7)) { continue 2; }
$l7 = ((namespace\__loadI32($l1 + 556)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B1196; }
namespace\__storeI32($l1 + 556, $l7);
continue 2;
B1197:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l48 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1286; }
$l36 = $l6;
goto B1193;
B1286:
$l33 = (namespace\__loadI328U($l9));
$l34 = ($l33 + 4294967287) & 0xFFFFFFFF;
if ((($l34 > 23))) { goto B1293; }
if ((((1 << ($l34 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B1292; }
B1293:
$l33 = ($l33 + 4294967249) & 0xFFFFFFFF;
if ((($l33 > 15))) { goto B1302; }
if ((((1 << ($l33 & 31)) & 0xFFFFFFFF) & 49153)) { goto B1292; }
B1302:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1));
$l48 = $l31;
continue 1;
B1292:
break;
}
$l36 = $l48;
if ((($l48 !== $l5))) { goto B1193; }
$l31 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l36 = $l31;
continue 1;
B1196:
namespace\f45(874170571, 1551);
namespace\__trap();
B1195:
namespace\f45(776167931, 478);
namespace\__trap();
B1194:
$l34 = (int)(($l42 !== 4));
if ((($l34 | $l44) & 1)) { goto B1334; }
if ((((namespace\__loadI32($l32)) === 1819112552))) { goto B1340; }
if ((((namespace\__loadI32($l32)) === 1684104552))) { goto B1340; }
if ((((namespace\__loadI32($l32)) !== 2036625250))) { goto B1339; }
B1340:
if ((((F2547::run($l1)) !== 0))) { goto B1338; }
B1339:
if ((((namespace\__loadI32($l32)) !== 1819112552))) { goto B1334; }
if (((((namespace\__loadI64($l1 + 448)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B1334; }
$t362 = namespace\__loadI64($l1 + 280);
$l7 = (namespace\__loadI32((((namespace\__loadI32($l1 + 440)) + 4) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t362 ^ \PHP_INT_MIN)))) { goto B1333; }
$t366 = namespace\__loadI64($l1 + 400);
$l7 = (namespace\__loadI3216U((((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t366 ^ \PHP_INT_MIN)))) { goto B1332; }
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
$t372 = namespace\__loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t372) !== 4))) { goto B1334; }
$t374 = namespace\__loadI32($l7);
if ((((namespace\__loadI32((($l9) ? $l7 : $t374))) !== 1819112552))) { goto B1334; }
B1338:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B1386; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B1386:
$t379 = namespace\__loadI64($l1 + 352);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t379 ^ \PHP_INT_MIN)))) { goto B1392; }
namespace\__storeI64($l1 + 352, $l40);
B1392:
$t381 = namespace\__loadI64($l1 + 376);
if ((!(($l45 ^ \PHP_INT_MIN) < ($t381 ^ \PHP_INT_MIN)))) { continue 2; }
namespace\__storeI64($l1 + 376, $l45);
continue 2;
B1334:
$l50 = $l44 & 1;
if ((($l50 === 0))) { goto B1404; }
if ((($l38 === 0))) { goto B1408; }
$l41 = (F2548::run($l1, 1248720));
goto B1329;
B1408:
$l41 = (F2549::run($l1, $l2, $l35, $l39));
goto B1329;
B1404:
if (($l41)) { goto B1331; }
$l41 = (F2548::run($l1, ($l4 + 960) & 0xFFFFFFFF));
goto B1330;
B1333:
namespace\f48(874170571, 1603);
namespace\__trap();
B1332:
namespace\f48(874170571, 1598);
namespace\__trap();
B1331:
$l41 = (F2549::run($l1, $l2, $l35, $l39));
B1330:
namespace\__storeI64($l4 + 664, -5764607523034234880);
namespace\__storeI64($l4 + 656, $l42);
namespace\__storeI32($l4 + 652, 0);
namespace\__storeI32($l4 + 648, $l32);
if (((namespace\__loadI32($l1 + 544)))) { goto B1438; }
if ((((namespace\__loadI64($l1 + 472)) !== 0))) { goto B1438; }
$l5 = (namespace\__loadI64($l1 + 424));
if ((!namespace\__ltu64(($l41 & 65535), $l5))) { goto B1455; }
$l33 = (namespace\__loadI32($l1 + 416));
$l7 = $l41 & 65535;
$l9 = (namespace\__loadI32((($l33 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l9 & 74) === 0))) { goto B1438; }
$t399 = namespace\__loadI3216U($l1 + 572);
if ((($l7 === $t399))) { goto B1468; }
$t401 = namespace\__loadI3216U($l1 + 574);
if ((($l7 === ($t401 & 65535)))) { goto B1468; }
if (((($l9 & 2) === 0))) { goto B1475; }
F2550::run($l1, 1248912, 256);
B1475:
$t404 = namespace\__loadI3216U($l23);
if ((($l7 !== $t404))) { goto B1467; }
$l7 = (F2540::run($l1));
$t407 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t407 ^ \PHP_INT_MIN)))) { goto B1450; }
$t410 = namespace\__loadI3216U((((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t411 = namespace\__loadI3216U($l1 + 568);
if ((($t410 === $t411))) { goto B1438; }
F2550::run($l1, 1248888, 16384);
F2550::run($l1, 1248360, 16384);
F2550::run($l1, 1248648, 16384);
F2550::run($l1, 1248072, 32768);
F2550::run($l1, 1248096, 32768);
$l7 = (F2540::run($l1));
$t414 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t414 ^ \PHP_INT_MIN)))) { goto B1449; }
$l7 = ((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) !== 1))) { goto B1438; }
$t419 = namespace\__loadI64($l1 + 400);
$l7 = (namespace\__loadI3216U($l7 + 24));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t419 ^ \PHP_INT_MIN)))) { goto B1448; }
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
$t424 = namespace\__loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t424) !== 5))) { goto B1438; }
$t426 = namespace\__loadI32($l7);
if (((namespace\f21(($l9) ? $l7 : $t426, 1058925, 5)))) { goto B1438; }
$t429 = namespace\__loadI3216U($l1 + 568);
$t430 = F2544::run($l1, 1, $t429, 0, 0, 0);
$t431 = namespace\__loadI3216U($l1 + 568);
$t432 = F2545::run($l1, $t430, $t431, 0);
goto B1438;
B1468:
$l7 = (F2540::run($l1));
$l35 = (namespace\__loadI64($l1 + 280));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B1454; }
$l7 = (namespace\__loadI3216U((((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
$t438 = namespace\__loadI3216U($l1 + 576);
if ((($l7 === $t438))) { goto B1438; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1453; }
if (((namespace\__loadI328U((($l33 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & 48)) { goto B1545; }
F2550::run($l1, 1248888, 8192);
F2550::run($l1, 1248360, 8192);
$l35 = (namespace\__loadI64($l1 + 280));
B1545:
$l7 = (F2540::run($l1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B1452; }
$l7 = ((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 26)) !== 1))) { goto B1438; }
$t449 = namespace\__loadI64($l1 + 400);
$l7 = (namespace\__loadI3216U($l7 + 24));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t449 ^ \PHP_INT_MIN)))) { goto B1451; }
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l7 + 16));
$t454 = namespace\__loadI64($l7 + 8);
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t454) !== 5))) { goto B1438; }
$t456 = namespace\__loadI32($l7);
$l7 = ($l9) ? $l7 : $t456;
$t457 = namespace\__loadI6432U((($l7 + 1) & 0xFFFFFFFF));
$t458 = namespace\__loadI6432U($l7);
$l5 = ($t457 << (32 & 63)) | $t458;
if ((($l5 === 7233173975518767220))) { goto B1576; }
if ((($l5 === 8747238844642845300))) { goto B1576; }
if ((($l5 === 8390047116561442420))) { goto B1576; }
if ((($l5 !== 7308324465885208948))) { goto B1438; }
$t463 = namespace\__loadI3216U($l1 + 568);
$t464 = F2544::run($l1, 1, $t463, 0, 0, 0);
$t465 = namespace\__loadI3216U($l1 + 568);
$t466 = F2545::run($l1, $t464, $t465, 0);
$t467 = namespace\__loadI3216U($l1 + 576);
$t468 = F2544::run($l1, 1, $t467, 0, 0, 0);
$t469 = namespace\__loadI3216U($l1 + 576);
$t470 = F2545::run($l1, $t468, $t469, 0);
goto B1438;
B1576:
$t471 = namespace\__loadI3216U($l1 + 576);
$t472 = F2544::run($l1, 1, $t471, 0, 0, 0);
$t473 = namespace\__loadI3216U($l1 + 576);
$t474 = F2545::run($l1, $t472, $t473, 0);
goto B1438;
B1467:
if (((($l9 & 8) === 0))) { goto B1445; }
$l7 = (F2540::run($l1));
$t477 = namespace\__loadI64($l1 + 280);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t477 ^ \PHP_INT_MIN)))) { goto B1447; }
$t479 = namespace\__loadI64($l1 + 424);
$l7 = (namespace\__loadI3216U((((((namespace\__loadI32($l1 + 272)) + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t479 ^ \PHP_INT_MIN)))) { goto B1446; }
if (((((namespace\__loadI328U((((namespace\__loadI32($l1 + 416)) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & 8) === 0))) { goto B1438; }
F2551::run($l1);
goto B1438;
B1455:
namespace\f48(1771844996, 15);
namespace\__trap();
B1454:
namespace\f48(1771844996, 48);
namespace\__trap();
B1453:
namespace\f48(1771844996, 66);
namespace\__trap();
B1452:
namespace\f48(1771844996, 89);
namespace\__trap();
B1451:
namespace\f48(1771844996, 101);
namespace\__trap();
B1450:
namespace\f48(1771844996, 198);
namespace\__trap();
B1449:
namespace\f48(1771844996, 237);
namespace\__trap();
B1448:
namespace\f48(1771844996, 249);
namespace\__trap();
B1447:
namespace\f48(1771844996, 285);
namespace\__trap();
B1446:
namespace\f48(1771844996, 294);
namespace\__trap();
B1445:
$t487 = (namespace\f63(1248576, ($l4 + 648) & 0xFFFFFFFF));
if ($t487 === 0) { goto B1657; } elseif ($t487 === 1) { goto B1658; } elseif ($t487 === 2) { goto B1656; } elseif ($t487 === 3) { goto B1656; } elseif ($t487 === 4) { goto B1659; } elseif ($t487 === 5) { goto B1660; } elseif ($t487 === 6) { goto B1662; } elseif ($t487 === 7) { goto B1662; } elseif ($t487 === 8) { goto B1662; } elseif ($t487 === 9) { goto B1662; } elseif ($t487 === 10) { goto B1661; } elseif ($t487 === 11) { goto B1663; } else { goto B1438; }
B1663:
F2550::run($l1, 1248504, 65536);
goto B1438;
B1662:
F2550::run($l1, 1248888, 32768);
F2550::run($l1, 1248360, 32768);
F2550::run($l1, 1248648, 32768);
F2550::run($l1, 1248456, 32768);
F2550::run($l1, 1248336, 32768);
F2550::run($l1, 1248264, 32768);
B1661:
F2550::run($l1, 1248072, 32768);
F2550::run($l1, 1248096, 32768);
goto B1438;
B1660:
F2550::run($l1, 1248144, 4096);
F2550::run($l1, 1248864, 4096);
goto B1438;
B1659:
F2550::run($l1, 1248144, 2048);
goto B1438;
B1658:
F2550::run($l1, 1248168, 512);
goto B1438;
B1657:
F2550::run($l1, 1248048, 131072);
goto B1438;
B1656:
F2550::run($l1, 1248312, 1024);
F2550::run($l1, 1248840, 1024);
B1438:
$l33 = (namespace\__loadI32($l1 + 760));
if ((($l33 === 4294967295))) { goto B1698; }
if (((namespace\__loadI32($l1 + 776)))) { goto B1698; }
$t492 = namespace\__loadI3216U($l1 + 568);
if (((($l41 & 65535) === $t492))) { goto B1706; }
if ((($l42 !== 5))) { goto B1698; }
if ((((namespace\f21($l32, 1060263, 5)) === 0))) { goto B1706; }
if (((namespace\f21($l32, 1050892, 5)))) { goto B1698; }
B1706:
$t499 = namespace\__loadI64($l1 + 448);
$l5 = (\is_int($v64 = $t499 + 1) ? $v64 : namespace\__add64($t499, 1));
$l7 = (namespace\__loadI32($l1 + 440));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B1723; }
$l9 = (namespace\__loadI32($l7));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
if ((($l9 !== $l33))) { continue 1; }
goto B1698;
}
B1723:
namespace\__storeI64($l1 + 536, 0);
namespace\__storeI32($l1 + 760, 4294967295);
B1698:
$t504 = namespace\__loadI3216U($l23);
if (((($l41 & 65535) !== $t504))) { goto B1329; }
F2543::run($l1);
B1329:
$l51 = ($l49 & 0xFFFFFFFF);
$l52 = $l44 ^ 1;
if (($l34)) { goto B1767; }
if ((($l51 === 0))) { goto B1767; }
if ((((((int)(((namespace\__loadI32($l32)) === 1635018093))) & $l52) === 0))) { goto B1767; }
if (((namespace\__loadI32($l1 + 556)))) { goto B1767; }
$l48 = 0;
namespace\__storeI64($l30, 0);
namespace\__storeI64($l30 + 8, 0);
namespace\__storeI32($l30 + 16, 0);
namespace\__storeI64($l29, 0);
namespace\__storeI64($l29 + 8, 0);
namespace\__storeI32($l29 + 16, 0);
$l53 = 1097744;
namespace\__storeI32($l4 + 1176, 1097744);
namespace\__storeI32($l4 + 1152, 1097744);
$l5 = $l49 & 4294967295;
$l54 = 0;
$l46 = 0;
$l45 = 0;
$l35 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B1793; }
$t513 = namespace\__loadI64($l1 + 352);
if ((!(($l35 ^ \PHP_INT_MIN) < ($t513 ^ \PHP_INT_MIN)))) { goto B1766; }
$t515 = namespace\__loadI64($l1 + 400);
$l7 = ((namespace\__loadI32($l1 + 344)) + $l37) & 0xFFFFFFFF;
$l33 = (namespace\__loadI32($l7));
if ((!(($l33 ^ \PHP_INT_MIN) < ($t515 ^ \PHP_INT_MIN)))) { goto B1765; }
$l34 = (namespace\__loadI32((($l7 + 8) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI32((($l7 + 4) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 1096, -5764607523034234880);
namespace\__storeI32($l4 + 1084, 0);
$l7 = ((namespace\__loadI32($l1 + 392)) + ((($l33 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t522 = namespace\__loadI32($l7);
$l36 = (namespace\__loadI64($l7 + 16));
$l33 = (int)(($l36 < -6917529027641081856));
$l38 = ($l33) ? $l7 : $t522;
namespace\__storeI32($l4 + 1080, $l38);
$t524 = namespace\__loadI64($l7 + 8);
$l36 = ($l33) ? (((($l36 >> 56) & 255)) & 31) : $t524;
namespace\__storeI64($l4 + 1088, $l36);
if (((((F300::run(($l4 + 1080) & 0xFFFFFFFF, 1248600)) & 1) === 0))) { goto B1826; }
$l36 = $l34;
$l39 = (namespace\__loadI64($l1 + 376));
if ((namespace\__ltu64($l39, ((\is_int($v64 = $l36 + $l9) ? $v64 : namespace\__add64($l36, $l9)))))) { goto B1764; }
$t529 = namespace\__loadI32($l20);
F698::run(($l4 + 288) & 0xFFFFFFFF, (((($l39 === 0)) ? 1299072 : $t529) + $l9) & 0xFFFFFFFF, $l36);
namespace\__storeI64($l4 + 1144, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 1136, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 1128, (namespace\__loadI64($l4 + 288)));
namespace\f65(($l4 + 264) & 0xFFFFFFFF, ($l4 + 1128) & 0xFFFFFFFF);
$l36 = (namespace\__loadI64($l4 + 280));
$l39 = (namespace\__loadI64($l4 + 272));
$l7 = (namespace\__loadI32($l4 + 268));
$l9 = (namespace\__loadI32($l4 + 264));
if ((((namespace\__loadI64($l4 + 1144)) < 1))) { goto B1852; }
namespace\f64(($l4 + 1128) & 0xFFFFFFFF);
B1852:
namespace\__storeI64($l4 + 1112, $l39);
namespace\__storeI32($l4 + 1108, $l7);
namespace\__storeI32($l4 + 1104, $l9);
namespace\__storeI64($l4 + 1120, $l36);
F884::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF);
$l39 = (namespace\__loadI64($l4 + 256));
$l45 = (namespace\__loadI64($l4 + 248));
$l7 = (namespace\__loadI32($l4 + 244));
$l53 = (namespace\__loadI32($l4 + 240));
if ((($l36 < 1))) { goto B1871; }
namespace\f64(($l4 + 1104) & 0xFFFFFFFF);
B1871:
if ((($l48 < 1))) { goto B1876; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B1876:
namespace\__storeI64($l4 + 1192, $l39);
namespace\__storeI64($l4 + 1184, $l45);
namespace\__storeI32($l4 + 1180, $l7);
namespace\__storeI32($l4 + 1176, $l53);
$l48 = $l39;
goto B1825;
B1826:
namespace\__storeI64($l4 + 1072, -5764607523034234880);
namespace\__storeI64($l4 + 1064, $l36);
namespace\__storeI32($l4 + 1060, 0);
namespace\__storeI32($l4 + 1056, $l38);
if (((((F300::run(($l4 + 1056) & 0xFFFFFFFF, 1248240)) & 1) === 0))) { goto B1825; }
$l36 = $l34;
$l39 = (namespace\__loadI64($l1 + 376));
if ((namespace\__ltu64($l39, ((\is_int($v64 = $l36 + $l9) ? $v64 : namespace\__add64($l36, $l9)))))) { goto B1763; }
$t549 = namespace\__loadI32($l20);
F698::run(($l4 + 312) & 0xFFFFFFFF, (((($l39 === 0)) ? 1299072 : $t549) + $l9) & 0xFFFFFFFF, $l36);
$l7 = (int)(($l46 < 1));
$l46 = (namespace\__loadI64($l4 + 328));
$l54 = (namespace\__loadI64($l4 + 320));
$l9 = (namespace\__loadI32($l4 + 316));
$l33 = (namespace\__loadI32($l4 + 312));
if (($l7)) { goto B1911; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1911:
namespace\__storeI64($l4 + 1168, $l46);
namespace\__storeI64($l4 + 1160, $l54);
namespace\__storeI32($l4 + 1156, $l9);
namespace\__storeI32($l4 + 1152, $l33);
B1825:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l37 = ($l37 + 12) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
continue 1;
}
B1793:
if (((((($l46 < -6917529027641081856)) ? (((($l46 >> 56) & 255)) & 31) : $l54) !== 0))) { goto B1927; }
if ((($l46 < 1))) { goto B1930; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1930:
if ((($l48 < 1))) { goto B1767; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
goto B1767;
B1927:
$l7 = 0;
$l9 = (int)(($l48 < -6917529027641081856));
$l5 = namespace\__add64((($l9) ? (((($l48 >> 56) & 255)) & 31) : $l45), -6);
if ((((5 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1941; }
$t559 = ($l5 & 0xFFFFFFFF);
if ($t559 === 0) { goto B1949; } elseif ($t559 === 1) { goto B1947; } elseif ($t559 === 2) { goto B1946; } elseif ($t559 === 3) { goto B1941; } elseif ($t559 === 4) { goto B1941; } elseif ($t559 === 5) { goto B1948; } else { goto B1949; }
B1949:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53, 1053612, 6)))) { goto B1941; }
$l5 = (namespace\__loadI64($l1 + 40));
$t563 = namespace\__loadI64($l1 + 32);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t563) !== 0))) { goto B1941; }
if ((($l48 < 1))) { goto B1961; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l1 + 40));
B1961:
if ((($l5 < 1))) { goto B1968; }
namespace\f64($l17);
B1968:
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l17, (namespace\__loadI64($l4 + 1152)));
goto B1767;
B1948:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53, 1054643, 11)))) { goto B1941; }
$l5 = (namespace\__loadI64($l1 + 64));
$t574 = namespace\__loadI64($l1 + 56);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t574) !== 0))) { goto B1941; }
if ((($l48 < 1))) { goto B1989; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l1 + 64));
B1989:
if ((($l5 < 1))) { goto B1996; }
namespace\f64($l18);
B1996:
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l18, (namespace\__loadI64($l4 + 1152)));
goto B1767;
B1947:
if (((namespace\f21(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53, 1052261, 7)))) { goto B1941; }
if ((($l48 < 1))) { goto B2012; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B2012:
if ((((namespace\__loadI64($l1 + 64)) < 1))) { goto B2017; }
namespace\f64($l18);
B2017:
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l18, (namespace\__loadI64($l4 + 1152)));
goto B1767;
B1946:
$l7 = (int)(((namespace\__loadI64((($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53))) === 8314896635104159083));
B1941:
if ((($l48 < 1))) { goto B2034; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B2034:
if ((($l7 === 0))) { goto B2040; }
$l5 = (namespace\__loadI64($l1 + 88));
$t594 = namespace\__loadI64($l1 + 80);
if (((((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t594) === 0))) === 0))) { goto B2039; }
if ((($l5 < 1))) { goto B2048; }
namespace\f64($l16);
B2048:
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l16, (namespace\__loadI64($l4 + 1152)));
goto B1767;
B2040:
if ((($l46 < 1))) { goto B1767; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
goto B1767;
B2039:
if ((($l46 < 1))) { goto B1767; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B1767:
$t602 = namespace\__loadI64($l1 + 424);
if ((!namespace\__ltu64(($l41 & 65535), $t602))) { goto B1762; }
$t604 = namespace\__loadI32($l1 + 416);
$l55 = $l41 & 65535;
$l53 = (namespace\__loadI32((($t604 + (($l55 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l38 = $l44 | ((int)((($l53 & 1) === 0)));
if (((($l47 & $l38) !== 1))) { goto B2073; }
if (($l50)) { goto B2081; }
$l38 = 1;
$t608 = namespace\__loadI3216U($l1 + 580);
$t609 = namespace\__loadI32($l1 + 552);
if ((((((int)(($l55 === $t608))) | ((int)(($t609 !== 0)))) !== 1))) { goto B2073; }
B2081:
$l38 = 0;
B2073:
$l9 = ($l40 & 0xFFFFFFFF);
$l7 = $l53 & 128;
$t611 = namespace\__loadI32($l1 + 556);
if (((($l52 & ((int)(($t611 === 0)))) !== 1))) { goto B2095; }
if (($l7)) { goto B2095; }
$l5 = (F2552::run($l1));
if (((($l5 & 255) !== 1))) { goto B2095; }
$l56 = (F2553::run($l1, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF), 1, $l41, 0, $l9, $l51));
goto B2094;
B2095:
$l56 = (F2544::run($l1, 1, $l41, $l44, $l9, $l51));
B2094:
if ((((($l38 & $l52) & 1) === 0))) { goto B2112; }
if (((namespace\__loadI32($l1 + 556)))) { goto B2112; }
if (($l7)) { goto B2112; }
namespace\__storeI64($l4 + 640, -5764607523034234880);
namespace\__storeI64($l4 + 632, $l42);
namespace\__storeI32($l4 + 628, 0);
namespace\__storeI32($l4 + 624, $l32);
$l7 = (namespace\f386(1248288, ($l4 + 624) & 0xFFFFFFFF));
$l5 = (namespace\__loadI64($l1 + 496));
if (((($l7 & 1) === 0))) { goto B2129; }
if (((($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B2128; }
B2129:
if ((($l42 !== 1))) { goto B2112; }
if ((((namespace\__loadI328U($l32)) !== 112))) { goto B2112; }
if ((($l5 === 0))) { goto B2112; }
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2142; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2142:
$t632 = F2545::run($l1, $l56, $l41, 0);
$l35 = (namespace\__loadI64($l1 + 496));
$l5 = 0;
$l7 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l35 === $l5))) { continue 3; }
$t635 = namespace\__loadI64($l1 + 496);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t635 ^ \PHP_INT_MIN)))) { goto B1761; }
$l9 = ((namespace\__loadI32($l1 + 488)) + $l7) & 0xFFFFFFFF;
$l33 = (namespace\__loadI3216U((($l9 + 4294967288) & 0xFFFFFFFF)));
$t639 = namespace\__loadI32((($l9 + 4294967292) & 0xFFFFFFFF));
$t640 = namespace\__loadI32($l9);
$t641 = F2544::run($l1, 1, $l33, 0, $t639, $t640);
$t642 = F2545::run($l1, $t641, $l33, 0);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B2128:
$l7 = (namespace\f74($l15, 12, 1748341143));
namespace\__storeI32($l7 + 8, $l51);
namespace\__storeI32($l7 + 4, $l9);
namespace\__storeI3216($l7, $l41);
B2112:
$t644 = namespace\__loadI32($l1 + 760);
if ((($l44 | ((int)(($t644 === 4294967295)))) & 1)) { goto B2179; }
if ((($l42 !== 5))) { goto B2183; }
if (((namespace\f21($l32, 1058925, 5)))) { goto B2183; }
$l7 = ((namespace\__loadI32($l1 + 776)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B1760; }
namespace\__storeI32($l1 + 776, $l7);
goto B2179;
B2183:
if (((namespace\__loadI32($l1 + 776)))) { goto B2179; }
$t653 = namespace\__loadI3216U($l23);
if ((($l55 !== $t653))) { goto B2199; }
namespace\__storeI32($l1 + 772, 0);
goto B2179;
B2199:
$t655 = namespace\__loadI3216U($l1 + 572);
if ((($l55 === $t655))) { goto B2206; }
$t657 = namespace\__loadI3216U($l1 + 574);
if ((($l55 !== ($t657 & 65535)))) { goto B2179; }
B2206:
$t659 = namespace\__loadI32($l1 + 728);
$l7 = (namespace\__loadI32($l1 + 772));
$l9 = ($t659 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l45 = (namespace\__loadI64($l1 + 736));
$l5 = $l7;
$l35 = ((($l5 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN))) ? $l45 : $l5;
$l5 = (\is_int($v64 = $l35 - $l5) ? $v64 : namespace\__sub64($l35, $l5));
$l57 = ($l35 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B2229; }
if (((namespace\__loadI32($l9)))) { goto B2228; }
$l57 = $l7;
B2229:
if (($l51)) { goto B2225; }
$l58 = 1;
goto B2224;
B2228:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B1759; }
namespace\__storeI32($l1 + 772, $l7);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B2225:
$l36 = namespace\__add64(($l49 & 4294967295), $l40);
$l59 = (namespace\__loadI32($l1 + 368));
$l48 = (namespace\__loadI64($l1 + 376));
$l52 = (namespace\__loadI32($l1 + 564));
$l51 = (namespace\__loadI32($l1 + 560));
$l60 = (namespace\__loadI32($l1 + 344));
$l39 = (namespace\__loadI64($l1 + 352));
$l58 = 1;
$l61 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l36))) { goto B2266; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B2266; }
$l7 = ($l60 + (namespace\__mul32((($l40 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$l47 = (namespace\__loadI32($l7));
if ((((((int)(($l47 === $l51))) | ((int)(($l47 === $l52)))) !== 1))) { goto B2273; }
$l9 = (namespace\__loadI32($l7 + 8));
if ((($l9 === 0))) { goto B2273; }
$l7 = (namespace\__loadI32($l7 + 4));
$l5 = (\is_int($v64 = $l48 - $l7) ? $v64 : namespace\__sub64($l48, $l7));
$l35 = ((($l48 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l7 = ($l59 + $l7) & 0xFFFFFFFF;
$l5 = $l9;
$l33 = 0;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B2292; }
if ((($l35 === 0))) { goto B2292; }
$l37 = (((namespace\__loadI328U($l7)) + 4294967248) & 0xFFFFFFFF) & 255;
$l9 = (int)(($l37 < 10));
if (($l9)) { goto B2300; }
if (((($l33 & 1) === 0))) { goto B2299; }
goto B2291;
B2300:
if ((($l34 > 99999))) { goto B2299; }
$l34 = (((($l34 * 10) & 0xFFFFFFFF)) + $l37) & 0xFFFFFFFF;
B2299:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l33 = $l9;
continue 1;
}
B2292:
if (((($l33 & 1) === 0))) { goto B2273; }
B2291:
if ((($l47 !== $l52))) { goto B2324; }
$l58 = ($l34) ? ((($l34 < 1000)) ? $l34 : 1000) : $l58;
goto B2273;
B2324:
$l61 = (($l34 < 65534)) ? $l34 : 65534;
B2273:
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
continue 1;
}
B2266:
if (($l61)) { goto B2336; }
namespace\__storeI328($l1 + 797, 1);
goto B2224;
B2336:
if ((($l61 === 1))) { goto B2224; }
if ((($l57 > 999))) { goto B2224; }
$l7 = ($l57 + $l58) & 0xFFFFFFFF;
$l35 = ((($l7 < 1000)) ? $l7 : 1000);
if ((!(($l45 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B2346; }
F1640::run($l21, (\is_int($v64 = $l35 - $l45) ? $v64 : namespace\__sub64($l35, $l45)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(((namespace\__loadI64($l1 + 736)) ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B2352; }
namespace\__storeI32((namespace\f74($l21, 4, 1748341143)), 0);
continue 1;
}
B2352:
$l57 = (namespace\__loadI32($l1 + 772));
B2346:
$l5 = $l57;
$l35 = ((($l5 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l5;
$l7 = ($l57 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l35 === $l5))) { goto B2369; }
$l36 = (namespace\__loadI64($l1 + 736));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1758; }
$l9 = (namespace\__loadI32($l1 + 728));
$t700 = namespace\__loadI32((($l9 + $l7) & 0xFFFFFFFF));
if ((($l61 <= $t700))) { goto B2378; }
if ((((namespace\__loadI64($l1 + 744)) !== 0))) { goto B2384; }
namespace\__store24($l4 + 1176, 0, $l36, $l9);
F586::run(($l4 + 1176) & 0xFFFFFFFF, $l36, $l36, 1748341143);
$l9 = (namespace\__loadI32($l4 + 1176));
$l36 = (namespace\__loadI64($l4 + 1184));
namespace\__store24($l1 + 728, (namespace\__loadI64($l4 + 1192)), $l36, $l9);
B2384:
namespace\__storeI32((($l9 + $l7) & 0xFFFFFFFF), $l61);
B2378:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B2369:
$l57 = (namespace\__loadI32($l1 + 772));
B2224:
if ((($l57 > 99999))) { goto B2179; }
namespace\__storeI32($l1 + 772, ($l57 + $l58) & 0xFFFFFFFF);
B2179:
if (((($l38 & 1) === 0))) { goto B2419; }
$l7 = (F2545::run($l1, $l56, $l41, $l44));
if ((($l50 === 0))) { goto B2418; }
$l9 = 0;
if ((($l42 !== 5))) { goto B2427; }
$l9 = (int)(((namespace\f21($l32, 1058542, 5)) === 0));
B2427:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2433; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2433:
if ((($l9 === 0))) { continue 2; }
F2537::run(($l4 + 88) & 0xFFFFFFFF, $l2, $l31, 1247976);
$l5 = (namespace\__loadI64($l4 + 96));
$l35 = (namespace\__loadI64($l4 + 88));
if ((!(($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B2444; }
if (((($l7 & 1) === 0))) { goto B2449; }
F2535::run($l1, $l2, $l31, $l35, 0);
B2449:
if (((namespace\__loadI32($l1 + 556)))) { goto B2444; }
if (((($l6 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B1749; }
$l9 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t724 = namespace\__loadI328S($l9);
if (((($t724 >= 0x80000000 ? $t724 - 0x100000000 : $t724) <= namespace\__s32(4294967231)))) { goto B1748; }
if ((($l35 === $l6))) { goto B2463; }
$t727 = namespace\__loadI328S((($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t727 >= 0x80000000 ? $t727 - 0x100000000 : $t727) <= namespace\__s32(4294967231)))) { goto B1747; }
B2463:
namespace\__storeI64($l4 + 544, -5764607523034234880);
namespace\__storeI32($l4 + 532, 0);
namespace\__storeI32($l4 + 528, $l9);
$l36 = (\is_int($v64 = $l35 - $l31) ? $v64 : namespace\__sub64($l35, $l31));
namespace\__storeI64($l4 + 536, $l36);
namespace\f65(($l4 + 64) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 832, $l31);
$l35 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 824, $l35);
namespace\__storeI64($l4 + 816, (namespace\__loadI64($l4 + 64)));
$l35 = (($l31 < -6917529027641081856)) ? (((($l31 >> 56) & 255)) & 31) : $l35;
if ((($l31 < 1))) { goto B2485; }
namespace\f64(($l4 + 816) & 0xFFFFFFFF);
B2485:
if ((($l35 === 0))) { goto B2444; }
F701::run(($l4 + 40) & 0xFFFFFFFF, $l9, $l36, 1748341143);
$l31 = (namespace\__loadI64($l4 + 40));
$l35 = (namespace\__loadI64($l4 + 48));
$l36 = (namespace\__loadI64($l4 + 56));
$l9 = (namespace\f74($l13, 24, 1748341143));
namespace\__storeI64($l9 + 16, $l36);
namespace\__storeI64($l9 + 8, $l35);
namespace\__storeI64($l9, $l31);
B2444:
if (((($l7 & 1) === 0))) { goto B2417; }
F2551::run($l1);
$l31 = $l5;
continue 2;
B2419:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { continue 2; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
continue 2;
B2418:
$t741 = namespace\__loadI3216U($l1 + 568);
if ((($l55 !== $t741))) { goto B2518; }
F2543::run($l1);
goto B2517;
B2518:
$t743 = namespace\__loadI3216U($l1 + 570);
if ((($l55 !== $t743))) { goto B2517; }
if ((((namespace\__loadI32($l1 + 780)) !== 4294967295))) { goto B2517; }
if (((namespace\__loadI328U($l1 + 799)) & 1)) { goto B2517; }
if (((namespace\__loadI32($l1 + 544)))) { goto B2517; }
namespace\__storeI32($l1 + 780, $l56);
namespace\__storeI64($l1 + 784, 0);
namespace\__storeI32($l1 + 648, $l56);
namespace\__storeI64($l1 + 640, (namespace\__loadI64($l1 + 376)));
namespace\__storeI64($l1 + 632, (namespace\__loadI64($l1 + 352)));
namespace\__storeI64($l1 + 624, (namespace\__loadI64($l1 + 280)));
B2517:
if (($l43)) { goto B2547; }
if (((namespace\f21($l32, 1058067, 3)))) { goto B2547; }
namespace\__storeI328($l1 + 584, 1);
B2547:
if (((($l53 & 4) === 0))) { goto B2555; }
namespace\__storeI64($l4 + 616, -5764607523034234880);
namespace\__storeI32($l4 + 604, 0);
namespace\__storeI32($l4 + 600, $l32);
namespace\__storeI64($l4 + 608, $l42);
F2537::run(($l4 + 224) & 0xFFFFFFFF, $l2, $l31, ($l4 + 600) & 0xFFFFFFFF);
$l35 = (namespace\__loadI64($l4 + 232));
$l5 = (namespace\__loadI64($l4 + 224));
if ((($l42 !== 8))) { goto B2567; }
if ((((namespace\__loadI64($l32)) !== 7018141357218227572))) { goto B2567; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2567; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1757; }
$l9 = (namespace\__loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 !== 13))) { goto B2578; }
$l36 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
if (((($l36 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2577; }
$l31 = $l36;
goto B2567;
B2578:
$l31 = namespace\__add64($l31, (((int)(($l9 === 10)))));
goto B2567;
B2577:
if ((!(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1756; }
$l31 = (((namespace\__loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 10)) ? ((\is_int($v64 = $l31 + 2) ? $v64 : namespace\__add64($l31, 2))) : $l36;
B2567:
namespace\__storeI64($l4 + 592, -5764607523034234880);
namespace\__storeI64($l4 + 584, $l42);
namespace\__storeI32($l4 + 580, 0);
namespace\__storeI32($l4 + 576, $l32);
$l33 = (int)(!(($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
if (((($l7 ^ 4294967295) | $l33) & 1)) { goto B2601; }
$t771 = F2536::run(($l4 + 576) & 0xFFFFFFFF);
F2535::run($l1, $l2, $l31, $l5, $t771);
B2601:
$l9 = 0;
if ((($l42 !== 5))) { goto B2613; }
$l9 = (namespace\f21($l32, 1058542, 5));
if (($l33)) { goto B2618; }
if (($l9)) { goto B2618; }
if ((((namespace\__loadI32($l1 + 556)) === 0))) { goto B2612; }
B2618:
$l9 = (int)(((namespace\f21($l32, 1058631, 5)) === 0));
B2613:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2630; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2630:
$t781 = namespace\__loadI32($l1 + 556);
if (((($l9 & ((int)(($t781 === 0)))) === 0))) { goto B2609; }
if (($l33)) { goto B2609; }
$l36 = (namespace\__loadI64($l1 + 16));
$t785 = namespace\__loadI64($l1 + 8);
if (((((($l36 < -6917529027641081856)) ? (((($l36 >> 56) & 255)) & 31) : $t785) !== 0))) { goto B2609; }
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1752; }
$l9 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t788 = namespace\__loadI328S($l9);
if (((($t788 >= 0x80000000 ? $t788 - 0x100000000 : $t788) <= namespace\__s32(4294967231)))) { goto B1751; }
if ((($l5 === $l6))) { goto B2652; }
$t791 = namespace\__loadI328S((($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t791 >= 0x80000000 ? $t791 - 0x100000000 : $t791) <= namespace\__s32(4294967231)))) { goto B1750; }
B2652:
F701::run(($l4 + 200) & 0xFFFFFFFF, $l9, (\is_int($v64 = $l5 - $l31) ? $v64 : namespace\__sub64($l5, $l31)), 1748341143);
$l5 = (namespace\__loadI64($l4 + 216));
namespace\__storeI64($l4 + 856, $l5);
$l31 = (namespace\__loadI64($l4 + 208));
namespace\__storeI64($l4 + 848, $l31);
namespace\__storeI64($l4 + 840, (namespace\__loadI64($l4 + 200)));
if (((namespace\f343(($l4 + 840) & 0xFFFFFFFF, 1248216)) & 1)) { goto B2611; }
$l5 = (namespace\__loadI64($l4 + 856));
namespace\__storeI64($l4 + 1192, $l5);
namespace\__storeI64($l4 + 1184, (namespace\__loadI64($l4 + 848)));
namespace\__storeI64($l4 + 1176, (namespace\__loadI64($l4 + 840)));
if ((($l5 > 0))) { goto B2679; }
if ((($l5 !== -5764607523034234880))) { goto B2678; }
B2679:
namespace\f73(($l4 + 1176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 1192));
B2678:
$l31 = (namespace\__loadI64($l4 + 1184));
$l9 = (namespace\__loadI32($l4 + 1180));
$l33 = (namespace\__loadI32($l4 + 1176));
goto B2610;
B2612:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B2697; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B2697:
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1755; }
$l9 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t810 = namespace\__loadI328S($l9);
if (((($t810 >= 0x80000000 ? $t810 - 0x100000000 : $t810) <= namespace\__s32(4294967231)))) { goto B1754; }
if ((($l5 === $l6))) { goto B2709; }
$t813 = namespace\__loadI328S((($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t813 >= 0x80000000 ? $t813 - 0x100000000 : $t813) <= namespace\__s32(4294967231)))) { goto B1753; }
B2709:
namespace\__storeI64($l4 + 568, -5764607523034234880);
namespace\__storeI32($l4 + 556, 0);
namespace\__storeI32($l4 + 552, $l9);
$l36 = (\is_int($v64 = $l5 - $l31) ? $v64 : namespace\__sub64($l5, $l31));
namespace\__storeI64($l4 + 560, $l36);
namespace\f65(($l4 + 128) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 144));
namespace\__storeI64($l4 + 880, $l5);
$l31 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 872, $l31);
namespace\__storeI64($l4 + 864, (namespace\__loadI64($l4 + 128)));
$l31 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l31;
if ((($l5 < 1))) { goto B2731; }
namespace\f64(($l4 + 864) & 0xFFFFFFFF);
B2731:
if ((($l31 === 0))) { goto B2609; }
F701::run(($l4 + 104) & 0xFFFFFFFF, $l9, $l36, 1748341143);
$l5 = (namespace\__loadI64($l4 + 104));
$l31 = (namespace\__loadI64($l4 + 112));
$l36 = (namespace\__loadI64($l4 + 120));
$l9 = (namespace\f74($l13, 24, 1748341143));
namespace\__storeI64($l9 + 16, $l36);
namespace\__storeI64($l9 + 8, $l31);
namespace\__storeI64($l9, $l5);
goto B2609;
B2611:
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l31;
namespace\f97(($l4 + 1176) & 0xFFFFFFFF, $l5);
F2554::run(($l4 + 840) & 0xFFFFFFFF, 0, $l5, 0, ($l4 + 1176) & 0xFFFFFFFF);
$l32 = (namespace\__loadI32($l4 + 1176));
$l5 = (namespace\__loadI64($l4 + 1184));
F698::run(($l4 + 176) & 0xFFFFFFFF, (($l5 === 0)) ? 1299072 : $l32, $l5);
$l5 = (namespace\__loadI64($l4 + 192));
$l31 = (namespace\__loadI64($l4 + 184));
$l9 = (namespace\__loadI32($l4 + 180));
$l33 = (namespace\__loadI32($l4 + 176));
if ((((namespace\__loadI64($l4 + 1192)) === 0))) { goto B2610; }
namespace\f85($l32);
B2610:
if ((((namespace\__loadI64($l4 + 856)) < 1))) { goto B2773; }
namespace\f64(($l4 + 840) & 0xFFFFFFFF);
B2773:
namespace\__storeI64($l4 + 952, $l5);
namespace\__storeI64($l4 + 944, $l31);
namespace\__storeI32($l4 + 940, $l9);
namespace\__storeI32($l4 + 936, $l33);
namespace\f65(($l4 + 152) & 0xFFFFFFFF, ($l4 + 936) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 168));
namespace\__storeI64($l4 + 928, $l5);
$l31 = (namespace\__loadI64($l4 + 160));
namespace\__storeI64($l4 + 920, $l31);
namespace\__storeI64($l4 + 912, (namespace\__loadI64($l4 + 152)));
if ((((namespace\__loadI64($l4 + 952)) < 1))) { goto B2792; }
namespace\f64(($l4 + 936) & 0xFFFFFFFF);
B2792:
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l31) === 0))) { goto B2798; }
if ((((namespace\__loadI64($l1 + 16)) < 1))) { goto B2801; }
namespace\f64($l1);
B2801:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l4 + 928)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l4 + 920)));
namespace\__storeI64($l1, (namespace\__loadI64($l4 + 912)));
goto B2609;
B2798:
if ((($l5 < 1))) { goto B2609; }
namespace\f64(($l4 + 912) & 0xFFFFFFFF);
B2609:
if (((($l7 & 1) === 0))) { goto B2819; }
F2551::run($l1);
$l31 = $l35;
continue 2;
B2819:
F2555::run($l1);
$l31 = $l35;
continue 2;
B2555:
if ((((namespace\__loadI64($l4 + 976)) < 1))) { continue 2; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
continue 2;
B2417:
F2555::run($l1);
$l31 = $l5;
continue 2;
B1766:
namespace\f48(2033683269, 21);
namespace\__trap();
B1765:
namespace\f48(2033683269, 26);
namespace\__trap();
B1764:
namespace\f48(2033683269, 49);
namespace\__trap();
B1763:
namespace\f48(2033683269, 77);
namespace\__trap();
B1762:
namespace\f48(874170571, 1762);
namespace\__trap();
B1761:
namespace\f48(874170571, 1898);
namespace\__trap();
B1760:
namespace\f45(874170571, 1938);
namespace\__trap();
B1759:
namespace\f45(874170571, 1992);
namespace\__trap();
B1758:
namespace\f48(874170571, 2078);
namespace\__trap();
B1757:
namespace\f48(874170571, 2181);
namespace\__trap();
B1756:
namespace\f48(874170571, 2197);
namespace\__trap();
B1755:
namespace\f48(874170571, 2253);
namespace\__trap();
B1754:
namespace\f52(874170571, 2253);
namespace\__trap();
B1753:
namespace\f52(874170571, 2253);
namespace\__trap();
B1752:
namespace\f48(874170571, 2290);
namespace\__trap();
B1751:
namespace\f52(874170571, 2290);
namespace\__trap();
B1750:
namespace\f52(874170571, 2290);
namespace\__trap();
B1749:
namespace\f48(874170571, 2358);
namespace\__trap();
B1748:
namespace\f52(874170571, 2358);
namespace\__trap();
B1747:
namespace\f52(874170571, 2358);
namespace\__trap();
B1193:
if (($l44 & 1)) { goto B2904; }
if (((((F2546::run($l2, $l5, $l36)) & 1) === 0))) { goto B2903; }
B2904:
$l7 = (F2549::run($l1, $l2, $l5, $l36));
goto B2902;
B2903:
$t853 = namespace\__loadI328S($l7);
if (((($t853 >= 0x80000000 ? $t853 - 0x100000000 : $t853) >= namespace\__s32(4294967232)))) { goto B2915; }
namespace\f52(776167931, 149);
namespace\__trap();
B2915:
if ((($l36 === $l6))) { goto B2922; }
$t856 = namespace\__loadI328S((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t856 >= 0x80000000 ? $t856 - 0x100000000 : $t856) <= namespace\__s32(4294967231)))) { goto B2901; }
B2922:
F701::run(($l4 + 360) & 0xFFFFFFFF, $l7, (\is_int($v64 = $l36 - $l5) ? $v64 : namespace\__sub64($l36, $l5)), 1552335863);
$l49 = (namespace\__loadI64($l4 + 376));
namespace\__storeI64($l4 + 1168, $l49);
namespace\__storeI64($l4 + 1160, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 1152, (namespace\__loadI64($l4 + 360)));
F884::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 1152) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 352));
$l54 = (namespace\__loadI64($l4 + 344));
$l7 = (namespace\__loadI32($l4 + 340));
$l9 = (namespace\__loadI32($l4 + 336));
if ((($l49 < 1))) { goto B2946; }
namespace\f64(($l4 + 1152) & 0xFFFFFFFF);
B2946:
namespace\__storeI64($l4 + 1184, $l54);
namespace\__storeI32($l4 + 1180, $l7);
namespace\__storeI32($l4 + 1176, $l9);
namespace\__storeI64($l4 + 1192, $l5);
$l7 = (F2548::run($l1, ($l4 + 1176) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B2902; }
namespace\f64(($l4 + 1176) & 0xFFFFFFFF);
B2902:
$l53 = $l7 & 65535;
$l7 = ((((($l6 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? $l6 : $l48) & 0xFFFFFFFF);
$l33 = ($l25 + $l7) & 0xFFFFFFFF;
$l9 = ($l26 + $l7) & 0xFFFFFFFF;
$l7 = ($l24 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l36))) { goto B2968; }
$l47 = (namespace\__loadI32($l1 + 376));
$l34 = 0;
$l36 = $l6;
goto B2900;
B2968:
$l34 = ((namespace\__loadI328U($l7)) + 4294967287) & 0xFFFFFFFF;
if ((($l34 > 23))) { goto B2977; }
if ((((((1 << ($l34 & 31)) & 0xFFFFFFFF) & 8388635) === 0))) { goto B2977; }
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
$l36 = $l31;
continue 1;
B2977:
break;
}
$l48 = (namespace\__loadI64($l1 + 376));
$l47 = ($l48 & 0xFFFFFFFF);
$l34 = 0;
if ((!(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B2900; }
if ((((namespace\__loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 61))) { goto B2900; }
$l5 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
$l31 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B3007; }
$l36 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = (namespace\__loadI328U($l9));
if ((((($l7 + 4294967287) & 0xFFFFFFFF) < 2))) { goto B3006; }
if ((((($l7 + 4294967284) & 0xFFFFFFFF) < 2))) { goto B3006; }
$t881 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t881 === 0) { goto B3006; } elseif ($t881 === 1) { goto B3018; } elseif ($t881 === 2) { goto B3017; } else { goto B3019; }
B3019:
if ((($l7 === 39))) { goto B3017; }
B3018:
$l49 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l31 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3031; }
$l31 = $l49;
goto B3028;
B3031:
$l7 = (namespace\__loadI328U($l9));
$l33 = ($l7 + 4294967287) & 0xFFFFFFFF;
if ((($l33 > 23))) { goto B3037; }
if ((((1 << ($l33 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B3028; }
B3037:
if ((($l7 === 62))) { goto B3028; }
$l36 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
if ((($l7 !== 47))) { goto B3049; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3049; }
if ((((namespace\__loadI328U((($l9 + 1) & 0xFFFFFFFF))) === 62))) { goto B3028; }
B3049:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l31 = $l36;
continue 1;
}
B3028:
F2554::run($l2, $l5, $l31, 1, $l20);
$l5 = (namespace\__loadI64($l1 + 376));
$l36 = (\is_int($v64 = $l5 - $l48) ? $v64 : namespace\__sub64($l5, $l48));
if (((($l5 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B3064; }
$l34 = ($l36 & 0xFFFFFFFF);
goto B3007;
B3064:
namespace\f45(776167931, 416);
namespace\__trap();
B3017:
$l31 = ((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l36;
$l9 = 0;
$l36 = namespace\__add64(((\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1))), 2);
$l5 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l52 = (int)(!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l52)) { goto B3086; }
$l34 = (namespace\__loadI328U($l33));
if ((($l34 !== $l7))) { goto B3085; }
$l31 = $l5;
B3086:
$l5 = (\is_int($v64 = $l31 - $l36) ? $v64 : namespace\__sub64($l31, $l36));
F2556::run($l1, $l5);
if (($l9 & 1)) { goto B3099; }
$l34 = 0;
if ((!(($l36 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B3080; }
if ((($l36 === $l6))) { goto B3098; }
$t900 = namespace\__loadI328S((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t900 >= 0x80000000 ? $t900 - 0x100000000 : $t900) > namespace\__s32(4294967231)))) { goto B3098; }
namespace\f52(776167931, 297);
namespace\__trap();
B3099:
$l5 = (namespace\__loadI64($l1 + 376));
F2554::run($l2, $l36, $l31, 1, $l20);
$l36 = (namespace\__loadI64($l1 + 376));
$l5 = (\is_int($v64 = $l36 - $l5) ? $v64 : namespace\__sub64($l36, $l5));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3082; }
namespace\f45(776167931, 328);
namespace\__trap();
B3098:
if ((($l31 === $l6))) { goto B3124; }
$t906 = namespace\__loadI328S((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t906 >= 0x80000000 ? $t906 - 0x100000000 : $t906) <= namespace\__s32(4294967231)))) { goto B3081; }
B3124:
namespace\f98($l20, ($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5);
$l34 = ($l5 & 0xFFFFFFFF);
goto B3080;
B3085:
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l9 = ((int)(($l34 === 38))) | $l9;
continue 1;
}
B3082:
$l34 = ($l5 & 0xFFFFFFFF);
goto B3080;
B3081:
namespace\f52(776167931, 297);
namespace\__trap();
B3080:
if (($l52)) { goto B3007; }
$t909 = namespace\__loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = namespace\__add64($l31, (((int)(($t909 === $l7)))));
B3007:
$l36 = $l31;
goto B2900;
B3006:
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l5 = $l36;
continue 1;
}
B2901:
namespace\f52(776167931, 149);
namespace\__trap();
B2900:
$l7 = ((namespace\__loadI32($l1 + 344)) + $l37) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l1 + 352));
$l5 = namespace\__add64($l46, (((($l40 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l40));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B3169; }
$l9 = (namespace\__loadI32($l7));
$l7 = ($l7 + 12) & 0xFFFFFFFF;
if ((($l9 === $l53))) { continue 2; }
continue 1;
}
B3169:
$l7 = (namespace\f74($l19, 12, 1552335863));
namespace\__storeI32($l7 + 8, $l34);
namespace\__storeI32($l7 + 4, $l47);
namespace\__storeI32($l7, $l53);
continue 1;
}
B1075:
namespace\f52(874170571, 1483);
namespace\__trap();
B1074:
namespace\f52(874170571, 1483);
namespace\__trap();
B1073:
namespace\f48(874170571, 1483);
namespace\__trap();
B1072:
namespace\f52(874170571, 1473);
namespace\__trap();
B1071:
namespace\f52(874170571, 1473);
namespace\__trap();
B142:
$l36 = ((($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l35;
$l33 = ($l35 & 0xFFFFFFFF);
$l7 = ($l24 + $l33) & 0xFFFFFFFF;
$l5 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === $l5))) { goto B3213; }
if (((F2280::run((namespace\__loadI328U($l7)))) & 1)) { goto B3212; }
$l36 = $l5;
B3213:
$l5 = ((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l36;
$l32 = ($l36 & 0xFFFFFFFF);
$l7 = ($l24 + $l32) & 0xFFFFFFFF;
$l31 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l31))) { goto B3229; }
$l31 = $l6;
goto B3226;
B3229:
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 !== 62))) { continue 1; }
break;
}
B3226:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { continue 2; }
if ((($l35 === $l6))) { goto B3253; }
$t925 = namespace\__loadI328S((($l24 + $l33) & 0xFFFFFFFF));
if (((($t925 >= 0x80000000 ? $t925 - 0x100000000 : $t925) <= namespace\__s32(4294967231)))) { goto B3252; }
B3253:
if ((($l36 === $l6))) { goto B3260; }
$t928 = namespace\__loadI328S((($l24 + $l32) & 0xFFFFFFFF));
if (((($t928 >= 0x80000000 ? $t928 - 0x100000000 : $t928) <= namespace\__s32(4294967231)))) { goto B3251; }
B3260:
$l5 = (\is_int($v64 = $l36 - $l35) ? $v64 : namespace\__sub64($l36, $l35));
$l7 = ($l24 + $l33) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l1 + 556)) === 0))) { goto B3269; }
namespace\__storeI64($l4 + 808, -5764607523034234880);
namespace\__storeI64($l4 + 800, $l5);
namespace\__storeI32($l4 + 796, 0);
namespace\__storeI32($l4 + 792, $l7);
if (((((F300::run(($l4 + 792) & 0xFFFFFFFF, 1248384)) & 1) === 0))) { continue 2; }
$l9 = (namespace\__loadI32($l1 + 556));
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l9))) { goto B3250; }
namespace\__storeI32($l1 + 556, $l7);
if (($l7)) { continue 2; }
F2557::run($l1, 1248384);
continue 2;
B3269:
if ((((namespace\__loadI32($l1 + 760)) !== 4294967295))) { goto B3291; }
$l9 = 0;
goto B3247;
B3291:
namespace\__storeI64($l4 + 784, -5764607523034234880);
namespace\__storeI64($l4 + 776, $l5);
namespace\__storeI32($l4 + 772, 0);
namespace\__storeI32($l4 + 768, $l7);
$l9 = (F300::run(($l4 + 768) & 0xFFFFFFFF, 1248648));
if ((((namespace\__loadI32($l1 + 760)) === 4294967295))) { goto B3247; }
namespace\__storeI64($l4 + 760, -5764607523034234880);
namespace\__storeI64($l4 + 752, $l5);
namespace\__storeI32($l4 + 748, 0);
namespace\__storeI32($l4 + 744, $l7);
if (((F300::run(($l4 + 744) & 0xFFFFFFFF, 1248336)) & 1)) { goto B3312; }
namespace\__storeI64($l4 + 736, -5764607523034234880);
namespace\__storeI64($l4 + 728, $l5);
namespace\__storeI32($l4 + 724, 0);
namespace\__storeI32($l4 + 720, $l7);
$l33 = (F300::run(($l4 + 720) & 0xFFFFFFFF, 1248432));
namespace\__storeI64($l4 + 712, -5764607523034234880);
namespace\__storeI64($l4 + 704, $l5);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI32($l4 + 696, $l7);
F2557::run($l1, ($l4 + 696) & 0xFFFFFFFF);
if (($l33 & 1)) { goto B3311; }
goto B3246;
B3312:
namespace\__storeI64($l4 + 712, -5764607523034234880);
namespace\__storeI64($l4 + 704, $l5);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI32($l4 + 696, $l7);
F2557::run($l1, ($l4 + 696) & 0xFFFFFFFF);
B3311:
if ((((namespace\__loadI32($l1 + 776)) === 0))) { goto B3249; }
namespace\__storeI64($l4 + 688, -5764607523034234880);
namespace\__storeI64($l4 + 680, $l5);
namespace\__storeI32($l4 + 676, 0);
namespace\__storeI32($l4 + 672, $l7);
if (((((F300::run(($l4 + 672) & 0xFFFFFFFF, 1248432)) & 1) === 0))) { continue 2; }
$l7 = (namespace\__loadI32($l1 + 776));
$l9 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l7))) { goto B3248; }
namespace\__storeI32($l1 + 776, $l9);
continue 2;
B3252:
namespace\f52(874170571, 828);
namespace\__trap();
B3251:
namespace\f52(874170571, 828);
namespace\__trap();
B3250:
namespace\f45(874170571, 849);
namespace\__trap();
B3249:
namespace\__storeI64($l1 + 536, 0);
namespace\__storeI32($l1 + 760, 4294967295);
continue 2;
B3248:
namespace\f45(874170571, 909);
namespace\__trap();
B3247:
namespace\__storeI64($l4 + 712, -5764607523034234880);
namespace\__storeI64($l4 + 704, $l5);
namespace\__storeI32($l4 + 700, 0);
namespace\__storeI32($l4 + 696, $l7);
F2557::run($l1, ($l4 + 696) & 0xFFFFFFFF);
B3246:
if (((($l9 & 1) === 0))) { goto B3379; }
if ((((namespace\__loadI32($l1 + 776)) === 0))) { goto B3378; }
B3379:
$l9 = (namespace\__loadI32($l1 + 760));
goto B3377;
B3378:
$t956 = F2540::run($l1);
$l9 = (namespace\__loadI32($l1 + 760));
if ((($t956 !== $l9))) { goto B3377; }
if (((((F2541::run($l1)) & 1) === 0))) { continue 2; }
namespace\__storeI64($l1 + 752, $l31);
namespace\__storeI328($l0 + 20, 1);
namespace\__storeI328($l0, 1);
$l5 = (namespace\__loadI64($l1 + 592));
namespace\__storeI64($l10, $l5);
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l1 + 600)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l1 + 608)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l1 + 616)));
namespace\__storeI32($l0 + 16, (namespace\__loadI32($l1 + 768)));
namespace\__storeI6432($l0 + 12, $l5);
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l1 + 760)));
goto B138;
B3377:
if ((($l9 !== 4294967295))) { continue 2; }
if (((namespace\__loadI32($l1 + 768)))) { continue 2; }
if ((((namespace\__loadI32($l1 + 780)) === 4294967295))) { continue 2; }
if (((namespace\__loadI328U($l1 + 799)) & 1)) { continue 2; }
if (((namespace\__loadI32($l1 + 544)))) { continue 2; }
if (((((int)(((namespace\__loadI64($l1 + 472)) === 0))) === 0))) { continue 2; }
$t978 = F2540::run($l1);
$t979 = namespace\__loadI32($l1 + 780);
if ((($t978 !== $t979))) { continue 2; }
namespace\__storeI64($l4 + 1192, -5764607523034234880);
namespace\__storeI64($l4 + 1184, $l5);
namespace\__storeI32($l4 + 1180, 0);
namespace\__storeI32($l4 + 1176, $l7);
if (((F300::run(($l4 + 1176) & 0xFFFFFFFF, 1247976)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1168, -5764607523034234880);
namespace\__storeI64($l4 + 1160, $l5);
namespace\__storeI32($l4 + 1156, 0);
namespace\__storeI32($l4 + 1152, $l7);
if (((F300::run(($l4 + 1152) & 0xFFFFFFFF, 1248120)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1144, -5764607523034234880);
namespace\__storeI64($l4 + 1136, $l5);
namespace\__storeI32($l4 + 1132, 0);
namespace\__storeI32($l4 + 1128, $l7);
if (((F300::run(($l4 + 1128) & 0xFFFFFFFF, 1248024)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1120, -5764607523034234880);
namespace\__storeI64($l4 + 1112, $l5);
namespace\__storeI32($l4 + 1108, 0);
namespace\__storeI32($l4 + 1104, $l7);
if (((F300::run(($l4 + 1104) & 0xFFFFFFFF, 1248696)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1096, -5764607523034234880);
namespace\__storeI64($l4 + 1088, $l5);
namespace\__storeI32($l4 + 1084, 0);
namespace\__storeI32($l4 + 1080, $l7);
if (((F300::run(($l4 + 1080) & 0xFFFFFFFF, 1248000)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1072, -5764607523034234880);
namespace\__storeI64($l4 + 1064, $l5);
namespace\__storeI32($l4 + 1060, 0);
namespace\__storeI32($l4 + 1056, $l7);
if (((F300::run(($l4 + 1056) & 0xFFFFFFFF, 1248384)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1048, -5764607523034234880);
namespace\__storeI64($l4 + 1040, $l5);
namespace\__storeI32($l4 + 1036, 0);
namespace\__storeI32($l4 + 1032, $l7);
if (((F300::run(($l4 + 1032) & 0xFFFFFFFF, 1248504)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1024, -5764607523034234880);
namespace\__storeI64($l4 + 1016, $l5);
namespace\__storeI32($l4 + 1012, 0);
namespace\__storeI32($l4 + 1008, $l7);
if (((F300::run(($l4 + 1008) & 0xFFFFFFFF, 1248672)) & 1)) { continue 2; }
namespace\__storeI64($l4 + 1000, -5764607523034234880);
namespace\__storeI64($l4 + 992, $l5);
namespace\__storeI32($l4 + 988, 0);
namespace\__storeI32($l4 + 984, $l7);
if (((F300::run(($l4 + 984) & 0xFFFFFFFF, 1248408)) & 1)) { continue 2; }
$l7 = ((namespace\__loadI32($l1 + 784)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B3501; }
namespace\__storeI32($l1 + 784, $l7);
$t1001 = namespace\__loadI32($l1 + 792);
if ((($l7 < $t1001))) { continue 2; }
namespace\__storeI64($l1 + 752, $l31);
namespace\__storeI328($l1 + 798, 1);
namespace\__storeI328($l0 + 20, 0);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l10, (namespace\__loadI64($l14)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l14 + 16)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l14 + 24)));
namespace\__storeI32($l0 + 16, (namespace\__loadI32($l1 + 788)));
namespace\__storeI6432($l0 + 12, (namespace\__loadI64($l1 + 624)));
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l1 + 780)));
goto B138;
B3501:
namespace\f45(874170571, 1005);
namespace\__trap();
B3212:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
break;
}
B139:
namespace\__storeI328($l0, 0);
namespace\__storeI64($l1 + 752, $l5);
B138:
$__bloodpdfEngineG0 = ($l4 + 1200) & 0xFFFFFFFF;
}
}
