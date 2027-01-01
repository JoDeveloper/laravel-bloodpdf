<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2303 {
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
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l1 === 0))) { goto B29; }
$l5 = ((($l4 + 72) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
namespace\f75(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 72, 1145882689);
$l6 = (namespace\__loadI64($l4 + 64));
$l7 = (namespace\__loadI32($l4 + 56));
namespace\__storeI64($l7 + 4, 0);
namespace\__storeI32($l7, 1097744);
namespace\__storeI64($l7 + 12, 0);
namespace\__storeI32($l7 + 20, 0);
namespace\__storeI32($l7 + 24, 1097744);
namespace\__fill($__bloodpdfEngineM, ($l7 + 28) & 0xFFFFFFFF, 0, 44);
namespace\__store24($l4 + 376, $l6, 1, $l7);
$l8 = ((($l4 + 72) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l9 = 1;
$l10 = 1;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l1))) { goto B52; }
F1024::run(($l4 + 144) & 0xFFFFFFFF, ($l0 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, 46);
$l12 = 0;
namespace\__storeI64($l4 + 352, 0);
namespace\__storeI64($l4 + 360, 0);
namespace\__storeI64($l4 + 368, 0);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l13 = 0;
$l14 = (namespace\__loadI64($l4 + 160));
$l15 = (namespace\__loadI64($l4 + 152));
$l16 = (namespace\__loadI32($l4 + 144));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l17 = ($l9 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l16 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l12))) { goto B81; }
namespace\f65(($l4 + 32) & 0xFFFFFFFF, $l18);
$l6 = (namespace\__loadI64($l4 + 48));
namespace\__storeI64($l4 + 344, $l6);
$l19 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 336, $l19);
namespace\__storeI32($l4 + 332, (namespace\__loadI32($l4 + 36)));
$l20 = (namespace\__loadI32($l4 + 32));
namespace\__storeI32($l4 + 328, $l20);
$l21 = ((($l6 >> 56) & 255)) & 31;
if (((((int)((((($l6 < -6917529027641081856)) ? $l21 : $l19) === 0))) === 0))) { goto B80; }
if ((($l6 < 1))) { goto B101; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
B101:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l18 = ($l18 + 24) & 0xFFFFFFFF;
continue 1;
}
B81:
if ((((namespace\__loadI64($l4 + 368)) === 0))) { goto B111; }
namespace\f85((namespace\__loadI6432U($l4 + 352)));
B111:
namespace\f346($l16, $l15, $l14);
continue 3;
B80:
if ((((namespace\__loadI64($l4 + 360)) === 0))) { goto B121; }
namespace\f99(($l4 + 352) & 0xFFFFFFFF, 46);
$l6 = (namespace\__loadI64($l4 + 344));
$l21 = ((($l6 >> 56) & 255)) & 31;
$l20 = (namespace\__loadI32($l4 + 328));
$l19 = (namespace\__loadI64($l4 + 336));
B121:
$l18 = (int)(($l6 < -6917529027641081856));
namespace\f98(($l4 + 352) & 0xFFFFFFFF, ($l18) ? (($l4 + 328) & 0xFFFFFFFF) : $l20, ($l18) ? $l21 : $l19);
$t22 = namespace\__loadI32($l4 + 352);
$l6 = (namespace\__loadI64($l4 + 360));
F698::run(($l4 + 8) & 0xFFFFFFFF, (($l6 === 0)) ? 1299072 : $t22, $l6);
$l22 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 320, $l22);
namespace\__storeI64($l4 + 312, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 304, (namespace\__loadI64($l4 + 8)));
$l23 = $l13;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B76; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l24 = (($l13 * 72) & 0xFFFFFFFF);
$l18 = ($l7 + $l24) & 0xFFFFFFFF;
$t28 = namespace\__loadI32((($l18 + 48) & 0xFFFFFFFF));
$l6 = (namespace\__loadI64((($l18 + 56) & 0xFFFFFFFF)));
$l18 = (($l6 === 0)) ? 1299072 : $t28;
$l25 = (namespace\__loadI64($l4 + 344));
$t31 = namespace\__loadI64($l4 + 336);
$l20 = (int)(($l25 < -6917529027641081856));
$l21 = ($l20) ? (((($l25 >> 56) & 255)) & 31) : $t31;
$l26 = ($l21 & 0xFFFFFFFF);
$t32 = namespace\__loadI32($l4 + 328);
$l27 = ($l20) ? (($l4 + 328) & 0xFFFFFFFF) : $t32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B165; }
$l13 = (namespace\__loadI32($l18));
if ((($l13 >= $l17))) { goto B75; }
$l20 = ($l7 + ((($l13 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = (namespace\__loadI64($l20 + 16));
$t37 = namespace\__loadI64($l20 + 8);
$l28 = (int)(($l19 < -6917529027641081856));
if ((((($l28) ? (((($l19 >> 56) & 255)) & 31) : $t37) !== $l21))) { goto B175; }
if ((($l21 === 0))) { goto B174; }
$t40 = namespace\__loadI32($l20);
if ((((namespace\f21(($l28) ? $l20 : $t40, $l27, $l26)) === 0))) { goto B174; }
B175:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 1;
B174:
break;
}
if ((($l22 < 1))) { goto B196; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
$l25 = (namespace\__loadI64($l4 + 344));
B196:
$l10 = $l9;
if ((($l25 < 1))) { continue 1; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
$l10 = $l9;
continue 1;
B165:
break;
}
namespace\__zero24($l5);
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l4 + 328)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 336)));
$l6 = (namespace\__loadI64($l4 + 344));
namespace\__storeI64($l4 + 88, $l6);
if ((($l6 > 0))) { goto B74; }
if ((($l6 === -5764607523034234880))) { goto B74; }
goto B73;
B76:
namespace\f48(572941344, 64);
namespace\__trap();
B75:
namespace\f48(572941344, 77);
namespace\__trap();
B74:
namespace\f73(($l4 + 72) & 0xFFFFFFFF);
$l25 = (namespace\__loadI64($l4 + 344));
B73:
if ((($l25 < 1))) { goto B238; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
B238:
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l4 + 320)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l4 + 312)));
namespace\__storeI64($l8, (namespace\__loadI64($l4 + 304)));
$t56 = namespace\f74(($l4 + 376) & 0xFFFFFFFF, 72, 1145882689);
namespace\__copy($__bloodpdfEngineM, $t56, ($l4 + 72) & 0xFFFFFFFF, 72);
$l9 = (namespace\__loadI64($l4 + 384));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B251; }
$l7 = (namespace\__loadI32($l4 + 376));
F922::run(((($l7 + $l24) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF, $l17);
$l10 = $l9;
$l13 = $l17;
continue 1;
B251:
break;
}
break;
}
namespace\f48(572941344, 113);
namespace\__trap();
B52:
namespace\__fill($__bloodpdfEngineM, ($l4 + 176) & 0xFFFFFFFF, 0, 128);
namespace\__storeI32($l4 + 172, 1);
F1967::run($l7, $l9, 0, ($l4 + 172) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$t60 = namespace\__loadI64($l4 + 392);
F2305::run($l7, $l9, $t60);
$l18 = ($l2 + 100) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B276; }
if ((((namespace\__loadI32($l18)) === 0))) { goto B281; }
$l6 = (namespace\__loadI64((($l18 + 4294967260) & 0xFFFFFFFF)));
$t65 = namespace\__loadI64((($l18 + 4294967252) & 0xFFFFFFFF));
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t65) === 0))) { goto B281; }
$l6 = (F380::run(($l4 + 176) & 0xFFFFFFFF, ($l18 + 4294967244) & 0xFFFFFFFF));
if (((($l6 & 255) !== 1))) { goto B281; }
namespace\__storeI6432($l18, (($l6 >> 32) & 4294967295));
B281:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 1;
}
B276:
F318::run(($l4 + 176) & 0xFFFFFFFF);
B29:
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
