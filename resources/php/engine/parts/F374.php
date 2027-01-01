<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F374 {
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
$l4 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 528) & 0xFFFFFFFF, 0, 128);
$t0 = namespace\__loadI32($l1);
$l5 = (namespace\__loadI64($l1 + 8));
$l6 = ((F375::run((($l5 === 0)) ? 1298688 : $t0, $l5)) + 1) & 0xFFFFFFFF;
if ((($l6 === 0))) { goto B32; }
$l7 = ($l4 + 256) & 0xFFFFFFFF;
$l8 = ($l4 + 248) & 0xFFFFFFFF;
$l9 = ($l4 + 9) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l0 + 32));
$l5 = $l10;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l10))) { goto B47; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B48; }
$l12 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l13 = (namespace\__loadI32($l0 + 24));
$l14 = namespace\__mul32((($l11 & 0xFFFFFFFF)), 920);
$l15 = (namespace\__loadI64((((($l13 + $l14) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF)));
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== $l15))) { goto B66; }
$l11 = $l12;
continue 2;
B66:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B49; }
$l17 = (namespace\__loadI64((((($l13 + $l14) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B50; }
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B78; }
namespace\__store24($l4, 0, $l5, $l13);
F376::run($l4, $l5, $l5);
$l13 = (namespace\__loadI32($l4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l0 + 24, (namespace\__loadI64($l4 + 16)), $l5, $l13);
$l17 = (namespace\__loadI64((((($l13 + $l14) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF)));
B78:
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B99; }
$l18 = ($l13 + $l14) & 0xFFFFFFFF;
$l19 = ($l18 + 640) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l19));
$l20 = ($l18 + 656) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l20)) !== 0))) { goto B106; }
namespace\__store24($l4, 0, $l17, $l13);
F377::run($l4, $l17, $l17, 3257869369);
$l13 = (namespace\__loadI32($l4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l20, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64((($l18 + 648) & 0xFFFFFFFF), $l5);
namespace\__storeI32((($l18 + 644) & 0xFFFFFFFF), 0);
namespace\__storeI32($l19, $l13);
B106:
$l21 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l22 = namespace\__mul32((($l16 & 0xFFFFFFFF)), 608);
$l13 = ($l13 + $l22) & 0xFFFFFFFF;
$l23 = (namespace\__loadI32((($l13 + 300) & 0xFFFFFFFF)));
$l18 = ($l13 + 296) & 0xFFFFFFFF;
$l20 = (namespace\__loadI32($l18));
$l17 = 0;
namespace\__storeI64($l18, 0);
$l18 = ($l13 + 304) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l18));
namespace\__storeI64($l18, 0);
$l13 = ($l13 + 312) & 0xFFFFFFFF;
$l25 = (namespace\__loadI64($l13));
namespace\__storeI64($l13, 0);
$l26 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l17 & 0xFFFFFFFF);
$l13 = ((($l20 + ((($l18 * 472) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l17))) { goto B158; }
$l5 = (namespace\__loadI64($l13 + 16));
namespace\__storeI64($l4 + 136, $l5);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l13 + 8)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l13)));
if ((($l5 > 0))) { goto B169; }
if ((($l5 !== -5764607523034234880))) { goto B168; }
B169:
namespace\f73(($l4 + 120) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 136));
B168:
namespace\__storeI64($l4 + 520, (namespace\__loadI64($l4 + 136)));
$l27 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 512, $l27);
namespace\__storeI64($l4 + 504, (namespace\__loadI64($l4 + 120)));
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l27) !== 0))) { goto B186; }
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B153; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
goto B153;
B186:
$l5 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l27 = (F378::run(($l4 + 528) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF));
if (((($l27 & 255) === 1))) { goto B150; }
F296::run($l4, $l2, $l6, ($l4 + 504) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4)) === 0))) { goto B201; }
namespace\__storeI64($l4 + 496, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l4 + 488, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 480, (namespace\__loadI64($l4 + 8)));
namespace\__store24($l4 + 456, 0, 28, 1093563);
namespace\f191(($l4 + 480) & 0xFFFFFFFF, ($l4 + 456) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 496)) < 1))) { goto B216; }
namespace\f64(($l4 + 480) & 0xFFFFFFFF);
B216:
$l19 = (namespace\f74($l3, 24, 3257869369));
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l4 + 472)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l4 + 464)));
namespace\__storeI64($l19, (namespace\__loadI64($l4 + 456)));
goto B154;
B201:
$l19 = (namespace\__loadI328U($l4 + 8));
namespace\__copy($__bloodpdfEngineM, ($l4 + 241) & 0xFFFFFFFF, $l9, 111);
if ((($l19 !== 1))) { goto B154; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 352) & 0xFFFFFFFF, $l8, 104);
F379::run(($l4 + 352) & 0xFFFFFFFF, 1217112, $l3);
namespace\__copy($__bloodpdfEngineM, $l4, $l8, 104);
if (((namespace\__loadI328U($l4)))) { goto B240; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 144) & 0xFFFFFFFF, $l7, 96);
if (((((int)(($l25 === 0))) === 0))) { goto B245; }
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 8, $l26);
$l23 = 0;
namespace\__storeI32($l4 + 4, 0);
namespace\__storeI32($l4, $l20);
F380::run($l4, $l26, $l26, 3257869369);
$l25 = (namespace\__loadI64($l4 + 16));
$l26 = (namespace\__loadI64($l4 + 8));
$l20 = (namespace\__loadI32($l4));
B245:
$l13 = ($l20 + ((($l18 * 472) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32((($l13 + 468) & 0xFFFFFFFF), $l6);
namespace\__storeI328((($l13 + 467) & 0xFFFFFFFF), 0);
namespace\__storeI3216((($l13 + 465) & 0xFFFFFFFF), 0);
namespace\__storeI328((($l13 + 464) & 0xFFFFFFFF), 1);
$t64 = namespace\__loadI32($l4 + 504);
$t65 = namespace\__loadI32($l4 + 508);
$t66 = namespace\__loadI64($l4 + 512);
$t67 = namespace\__loadI64($l4 + 520);
F381::run(($l4 + 528) & 0xFFFFFFFF, $t64, $t65, $t66, $t67, $l6);
$t68 = F68::run($l1, 96, 3257869369);
namespace\__copy($__bloodpdfEngineM, $t68, ($l4 + 144) & 0xFFFFFFFF, 96);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
if ((($l6 === 0))) { goto B157; }
goto B149;
B240:
F286::run($l4);
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B153; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
goto B153;
B158:
$l5 = (namespace\__loadI64($l0 + 32));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B156; }
$l13 = (namespace\__loadI32($l0 + 24));
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B291; }
namespace\__store24($l4, 0, $l5, $l13);
F376::run($l4, $l5, $l5);
$l13 = (namespace\__loadI32($l4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__store24($l0 + 24, (namespace\__loadI64($l4 + 16)), $l5, $l13);
B291:
$l18 = ($l13 + $l14) & 0xFFFFFFFF;
$l28 = ($l18 + 648) & 0xFFFFFFFF;
$l17 = (namespace\__loadI64($l28));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B155; }
$l29 = ($l18 + 640) & 0xFFFFFFFF;
$l19 = (namespace\__loadI32($l29));
$l30 = ($l18 + 656) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l30)) !== 0))) { goto B319; }
namespace\__store24($l4, 0, $l17, $l19);
F377::run($l4, $l17, $l17, 3257869369);
$l19 = (namespace\__loadI32($l4));
$l17 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l30, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l28, $l17);
namespace\__storeI32((($l18 + 644) & 0xFFFFFFFF), 0);
namespace\__storeI32($l29, $l19);
B319:
$l18 = ($l19 + $l22) & 0xFFFFFFFF;
$l19 = ($l18 + 296) & 0xFFFFFFFF;
$t88 = namespace\__loadI32($l19);
$l22 = ($l18 + 304) & 0xFFFFFFFF;
$t89 = namespace\__loadI64($l22);
$l28 = ($l18 + 312) & 0xFFFFFFFF;
$t90 = namespace\__loadI64($l28);
F382::run($t88, $t89, $t90);
namespace\__storeI64($l28, $l25);
namespace\__storeI64($l22, $l26);
namespace\__storeI32((($l18 + 300) & 0xFFFFFFFF), $l23);
namespace\__storeI32($l19, $l20);
$l16 = $l21;
continue 3;
B157:
namespace\f45(1628934684, 112);
namespace\__trap();
B156:
namespace\f48(1628934684, 117);
namespace\__trap();
B155:
namespace\f48(1628934684, 117);
namespace\__trap();
B154:
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B153; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B153:
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l13 = ($l13 + 472) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
continue 1;
}
B150:
if ((((namespace\__loadI64($l4 + 520)) < 1))) { goto B374; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B374:
$l19 = (((($l27 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((((int)(($l25 === 0))) === 0))) { goto B381; }
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 8, $l26);
$l23 = 0;
namespace\__storeI32($l4 + 4, 0);
namespace\__storeI32($l4, $l20);
F380::run($l4, $l26, $l26, 3257869369);
$l25 = (namespace\__loadI64($l4 + 16));
$l26 = (namespace\__loadI64($l4 + 8));
$l20 = (namespace\__loadI32($l4));
B381:
$l13 = ($l20 + ((($l18 * 472) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328((($l13 + 467) & 0xFFFFFFFF), 0);
namespace\__storeI3216((($l13 + 465) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l13 + 468) & 0xFFFFFFFF), $l19);
namespace\__storeI328((($l13 + 464) & 0xFFFFFFFF), 1);
B149:
$l17 = $l5;
continue 1;
}
B99:
break;
}
break;
}
namespace\f48(1628934684, 22);
namespace\__trap();
B50:
namespace\f48(1628934684, 30);
namespace\__trap();
B49:
namespace\f48(1628934684, 30);
namespace\__trap();
B48:
namespace\f48(1628934684, 15);
namespace\__trap();
B47:
F316::run(($l4 + 528) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 656) & 0xFFFFFFFF;
return;
B32:
namespace\f45(1628934684, 3);
namespace\__trap();
}
}
