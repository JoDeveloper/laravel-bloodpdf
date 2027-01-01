<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2306 {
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
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l1 === 0))) { goto B30; }
$l5 = ((($l4 + 80) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
namespace\f75(($l4 + 40) & 0xFFFFFFFF, 0, 0, 0, 72, 1145882689);
$l6 = (namespace\__loadI64($l4 + 48));
$l7 = (namespace\__loadI32($l4 + 40));
namespace\__storeI64($l7 + 4, 0);
namespace\__storeI32($l7, 1098060);
namespace\__storeI64($l7 + 12, 0);
namespace\__storeI32($l7 + 20, 0);
namespace\__storeI32($l7 + 24, 1098060);
namespace\__fill($__bloodpdfEngineM, ($l7 + 28) & 0xFFFFFFFF, 0, 44);
namespace\__store24($l4 + 328, $l6, 1, $l7);
$l8 = ((($l4 + 80) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
$l9 = 1;
$l10 = 1;
$l11 = 1;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l1))) { goto B54; }
$l13 = ($l0 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
F1028::run(($l4 + 152) & 0xFFFFFFFF, $l13, 46);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l14 = 0;
$l15 = 0;
$l16 = (namespace\__loadI64($l4 + 168));
$l17 = (namespace\__loadI64($l4 + 160));
$l18 = (namespace\__loadI32($l4 + 152));
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ($l18 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l15))) { goto B82; }
if ((((63 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B82; }
namespace\f65(($l4 + 16) & 0xFFFFFFFF, $l20);
$l6 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 320, $l6);
$l21 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 312, $l21);
namespace\__storeI32($l4 + 308, (namespace\__loadI32($l4 + 20)));
$l22 = (namespace\__loadI32($l4 + 16));
namespace\__storeI32($l4 + 304, $l22);
$l23 = (int)(($l6 < -6917529027641081856));
$l24 = ($l23) ? (((($l6 >> 56) & 255)) & 31) : $l21;
if ((($l24 !== 0))) { goto B101; }
if ((($l6 < 1))) { goto B106; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
B106:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l20 = ($l20 + 24) & 0xFFFFFFFF;
continue 1;
B101:
break;
}
$l25 = $l14;
if ((!(($l25 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B81; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l26 = (($l14 * 72) & 0xFFFFFFFF);
$l20 = ($l7 + $l26) & 0xFFFFFFFF;
$t16 = namespace\__loadI32((($l20 + 48) & 0xFFFFFFFF));
$l21 = (namespace\__loadI64((($l20 + 56) & 0xFFFFFFFF)));
$l20 = (($l21 === 0)) ? 1299392 : $t16;
$l27 = ($l23) ? (($l4 + 304) & 0xFFFFFFFF) : $l22;
$l28 = ($l24 & 0xFFFFFFFF);
$l14 = ($l10 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B131; }
$l23 = (namespace\__loadI32($l20));
if ((($l23 >= $l14))) { goto B80; }
$l22 = ($l7 + ((($l23 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l22 + 16));
$t22 = namespace\__loadI64($l22 + 8);
$l29 = (int)(($l11 < -6917529027641081856));
if ((((($l29) ? (((($l11 >> 56) & 255)) & 31) : $t22) !== $l24))) { goto B141; }
$t24 = namespace\__loadI32($l22);
if ((((namespace\f21(($l29) ? $l22 : $t24, $l27, $l28)) === 0))) { goto B140; }
B141:
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l20 = ($l20 + 4) & 0xFFFFFFFF;
continue 1;
B140:
break;
}
if ((($l6 < 1))) { goto B79; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
goto B79;
B131:
namespace\__zero24($l5);
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l4 + 312)));
$l21 = (namespace\__loadI64($l4 + 320));
namespace\__storeI64($l4 + 96, $l21);
if ((($l21 > 0))) { goto B78; }
if ((($l21 === -5764607523034234880))) { goto B78; }
goto B77;
B82:
namespace\f325($l18, $l17, $l16);
continue 2;
B81:
namespace\f48(572941344, 61);
namespace\__trap();
B80:
namespace\f48(572941344, 74);
namespace\__trap();
B79:
$l14 = $l23;
goto B76;
B78:
namespace\f73(($l4 + 80) & 0xFFFFFFFF);
B77:
if ((($l6 < 1))) { goto B195; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
B195:
namespace\__storeI64($l8, 0);
namespace\__storeI64($l8 + 8, 0);
namespace\__storeI32($l8 + 16, 0);
namespace\__storeI32($l4 + 104, 1098060);
$t34 = namespace\f74(($l4 + 328) & 0xFFFFFFFF, 72, 1145882689);
namespace\__copy($__bloodpdfEngineM, $t34, ($l4 + 80) & 0xFFFFFFFF, 72);
$l9 = (namespace\__loadI64($l4 + 336));
if ((!(($l25 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B75; }
$l7 = (namespace\__loadI32($l4 + 328));
F925::run(((($l7 + $l26) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF, $l14);
$l10 = $l9;
B76:
$l11 = $l10;
if ((($l15 !== $l17))) { continue 1; }
$l6 = (namespace\__loadI64($l13 + 16));
namespace\__storeI64($l4 + 72, $l6);
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l13 + 8)));
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l13)));
$l21 = $l14;
if ((($l6 > 0))) { goto B227; }
if ((($l6 !== -5764607523034234880))) { goto B226; }
B227:
namespace\f73(($l4 + 56) & 0xFFFFFFFF);
B226:
if ((!(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B55; }
$l22 = ($l7 + ((($l14 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = ($l22 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l22 + 40) & 0xFFFFFFFF))) < 1))) { goto B239; }
namespace\f64($l20);
B239:
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l20, (namespace\__loadI64($l4 + 56)));
$l10 = $l9;
$l11 = $l9;
continue 1;
B75:
break;
}
break;
}
namespace\f48(572941344, 110);
namespace\__trap();
B55:
namespace\f48(572941344, 126);
namespace\__trap();
B54:
namespace\__fill($__bloodpdfEngineM, ($l4 + 176) & 0xFFFFFFFF, 0, 128);
namespace\f75($l4, 0, 0, 0, 16, 2514292609);
$l6 = (namespace\__loadI64($l4 + 8));
$l20 = (namespace\__loadI32($l4));
namespace\__storeI64($l20 + 8, 0);
namespace\__storeI32($l20, 0);
namespace\__storeI64($l4 + 384, 1);
namespace\__storeI32($l4 + 380, 0);
namespace\__storeI64($l4 + 392, $l6);
namespace\__storeI32($l4 + 376, $l20);
$l29 = ($l9 & 0xFFFFFFFF);
$l14 = 1;
$l6 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B284; }
$t53 = namespace\__loadI32($l4 + 376);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l20 = ($t53 + (((($l6 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l22 = (namespace\__loadI32($l20));
if ((($l22 < $l29))) { goto B283; }
namespace\f48(1257146304, 20);
namespace\__trap();
B284:
if ((((namespace\__loadI64($l4 + 392)) === 0))) { goto B297; }
namespace\f85((namespace\__loadI6432U($l4 + 376)));
B297:
$t59 = namespace\__loadI64($l4 + 336);
$t60 = namespace\__loadI64($l4 + 344);
F2308::run($l7, $t59, $t60);
$l20 = ($l2 + 100) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B280; }
if ((((namespace\__loadI32($l20)) === 0))) { goto B312; }
$l6 = (namespace\__loadI64((($l20 + 4294967260) & 0xFFFFFFFF)));
$t65 = namespace\__loadI64((($l20 + 4294967252) & 0xFFFFFFFF));
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t65) === 0))) { goto B312; }
$l6 = (F359::run(($l4 + 176) & 0xFFFFFFFF, ($l20 + 4294967244) & 0xFFFFFFFF));
if (((($l6 & 255) !== 1))) { goto B312; }
namespace\__storeI6432($l20, (($l6 >> 32) & 4294967295));
B312:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l20 = ($l20 + 104) & 0xFFFFFFFF;
continue 1;
}
B283:
$l15 = (namespace\__loadI64($l20 + 8));
$l23 = ($l7 + ((($l22 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t70 = namespace\__loadI64($l23 + 56);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t70 ^ \PHP_INT_MIN)))) { goto B332; }
namespace\__storeI64($l20 + 8, (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)));
$l20 = (namespace\__loadI32((((namespace\__loadI32($l23 + 48)) + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l22 = (namespace\f74(($l4 + 376) & 0xFFFFFFFF, 16, 2514292609));
namespace\__storeI64($l22 + 8, 0);
namespace\__storeI32($l22, $l20);
$l6 = (namespace\__loadI64($l4 + 384));
continue 1;
B332:
namespace\__storeI64($l4 + 384, $l6);
if ((($l22 === 0))) { continue 1; }
$l15 = (namespace\__loadI64((($l23 + 40) & 0xFFFFFFFF)));
$t78 = namespace\__loadI64((($l23 + 32) & 0xFFFFFFFF));
if (((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t78) === 0))) { continue 1; }
$l15 = (namespace\__loadI64($l23 + 40));
namespace\__storeI64($l4 + 368, $l15);
namespace\__storeI64($l4 + 360, (namespace\__loadI64($l23 + 32)));
namespace\__storeI64($l4 + 352, (namespace\__loadI64($l23 + 24)));
if ((($l15 > 0))) { goto B367; }
if ((($l15 !== -5764607523034234880))) { goto B366; }
B367:
namespace\f73(($l4 + 352) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l4 + 368));
B366:
$t86 = namespace\__loadI32($l4 + 352);
$t87 = namespace\__loadI32($l4 + 356);
$t88 = namespace\__loadI64($l4 + 360);
F363::run(($l4 + 176) & 0xFFFFFFFF, $t86, $t87, $t88, $l15, $l14);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
if (($l14)) { continue 1; }
break;
}
namespace\f45(1257146304, 80);
namespace\__trap();
B280:
F297::run(($l4 + 176) & 0xFFFFFFFF);
B30:
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
