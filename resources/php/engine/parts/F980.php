<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F980 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((($l13 === 0))) { goto B27; }
namespace\f20(($l12 + 16) & 0xFFFFFFFF, $l13, 0, $l9, 0);
if (((((int)(((namespace\__loadI64($l12 + 24)) === 0))) === 0))) { goto B32; }
$l14 = (namespace\__loadI64($l12 + 16));
if ((($l14 !== 0))) { goto B37; }
namespace\__zero24($l12 + 40);
goto B36;
B37:
$l15 = ((F265::run($l14, 24, 4015475511)) & 0xFFFFFFFF);
$l16 = $l15;
$l13 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI64($l16 + 7, 0);
namespace\__storeI64($l16, 0);
namespace\__storeI3216((($l16 + 20) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l16 + 16) & 0xFFFFFFFF), 4294967295);
$l16 = ($l16 + 24) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((($l13 !== 0))) { continue 1; }
break;
}
namespace\__store24($l12 + 40, $l14, $l14, $l15);
B36:
namespace\f20($l12, $l10, 0, (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1)), 0);
if (((((int)(((namespace\__loadI64($l12 + 8)) === 0))) === 0))) { goto B69; }
$l11 = $l11 & 1;
$l14 = (namespace\__loadI64($l12));
if ((($l14 !== 0))) { goto B75; }
$l16 = ($l12 + 64) & 0xFFFFFFFF;
namespace\__zero24($l16);
goto B74;
B75:
$l15 = ((F265::run($l14, 24, 4015475511)) & 0xFFFFFFFF);
$l16 = $l15;
$l13 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI64($l16 + 7, 0);
namespace\__storeI64($l16, 0);
namespace\__storeI3216((($l16 + 20) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l16 + 16) & 0xFFFFFFFF), 4294967295);
$l16 = ($l16 + 24) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((($l13 !== 0))) { continue 1; }
break;
}
namespace\__store24($l12 + 64, $l14, $l14, $l15);
B74:
namespace\__storeI328($l12 + 104, $l11);
namespace\__storeI64($l12 + 96, $l9);
namespace\__storeI64($l12 + 88, $l10);
$l13 = 0;
$l17 = 0;
$l11 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 !== $l3))) { goto B115; }
$l13 = 0;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 !== $l3))) { goto B125; }
$l16 = ($l2 + 32) & 0xFFFFFFFF;
$l15 = (((($l3 & 0xFFFFFFFF)) ^ 4294967295) - $l11) & 0xFFFFFFFF;
$l14 = ($l11 ^ 4294967295);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 0))) { goto B136; }
$l18 = $l15;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 !== $l5))) { goto B148; }
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B145; }
$t18 = namespace\__loadI64($l1 + 736);
$l16 = (namespace\__loadI32((($l6 + 16) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B142; }
$l19 = (namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF)));
$l14 = (namespace\__loadI64($l6));
$l16 = ((namespace\__loadI32($l1 + 728)) + ((($l16 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F978::run($l16)) & 1) === 0))) { goto B165; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B165; }
$l18 = (\is_int($v64 = $l9 - $l14) ? $v64 : namespace\__sub64($l9, $l14));
F2565::run(($l12 + 40) & 0xFFFFFFFF, 0, $l14, $l10, ((($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? $l18 : $l19, $l16, $l11, 0);
B165:
if ((($l13 === 0))) { goto B141; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B148:
$t28 = namespace\__loadI64($l1 + 736);
$l16 = ($l4 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI32($l16 + 16));
if ((!(($l20 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B144; }
$l14 = (namespace\__loadI64($l16 + 8));
$l13 = (namespace\__loadI64($l16));
$l16 = ((namespace\__loadI32($l1 + 728)) + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F978::run($l16)) & 1) === 0))) { goto B195; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B195; }
$l21 = (\is_int($v64 = $l9 - $l13) ? $v64 : namespace\__sub64($l9, $l13));
$l14 = ((($l21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l21 : $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B195; }
F2565::run(($l12 + 40) & 0xFFFFFFFF, 0, $l13, $l10, 1, $l16, $l11, 0);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B195:
if ((($l19 === $l18))) { goto B143; }
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B145:
if (((((F978::run($l8)) & 1) === 0))) { goto B223; }
F2565::run(($l12 + 40) & 0xFFFFFFFF, 0, 0, $l10, $l9, $l8, $l11, 0);
B223:
namespace\__copy($__bloodpdfEngineM, $l0, ($l12 + 40) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l12 + 112) & 0xFFFFFFFF;
return;
B144:
namespace\f48(2007737755, 350);
namespace\__trap();
B143:
namespace\f45(2007737755, 388);
namespace\__trap();
B142:
namespace\f48(2007737755, 400);
namespace\__trap();
B141:
namespace\f45(2007737755, 433);
namespace\__trap();
B136:
$l19 = (namespace\__loadI64((($l16 + 4294967272) & 0xFFFFFFFF)));
if ((($l19 === 0))) { goto B246; }
if ((((namespace\__loadI328U((($l16 + 4294967288) & 0xFFFFFFFF))) === 0))) { goto B246; }
$t45 = namespace\__loadI64($l1 + 736);
$l20 = (namespace\__loadI32($l16));
if ((!(($l20 ^ \PHP_INT_MIN) < ($t45 ^ \PHP_INT_MIN)))) { goto B245; }
$l20 = ((namespace\__loadI32($l1 + 728)) + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F978::run($l20)) & 1) === 0))) { goto B246; }
F2565::run(($l12 + 40) & 0xFFFFFFFF, $l13, 0, $l19, $l9, $l20, $l11, 0);
B246:
if ((($l14 === 0))) { goto B133; }
$l19 = (\is_int($v64 = $l13 + $l19) ? $v64 : namespace\__add64($l13, $l19));
if (((($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B132; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l16 = ($l16 + 40) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l13 = $l19;
continue 1;
B245:
break;
}
namespace\f48(2007737755, 307);
namespace\__trap();
B133:
namespace\f45(2007737755, 333);
namespace\__trap();
B132:
namespace\f45(2007737755, 338);
namespace\__trap();
B125:
$l22 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l19 = ($l11 ^ 4294967295);
$l20 = ($l2 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l20 + 8));
$l13 = 0;
$l16 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l13))) { goto B297; }
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l16) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l15 + 4) & 0xFFFFFFFF))))) { goto B302; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l23 === 4294967295))) { goto B302; }
$l15 = 0;
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l23 ^ \PHP_INT_MIN) < ($t60 ^ \PHP_INT_MIN)))) { goto B315; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B315:
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l15 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B296; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F978::run($l15)) & 1) === 0))) { goto B302; }
$l21 = (\is_int($v64 = $l18 + $l13) ? $v64 : namespace\__add64($l18, $l13));
if (((($l21 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B122; }
F2565::run(($l12 + 40) & 0xFFFFFFFF, $l21, 0, 1, $l9, $l15, $l11, 0);
B302:
if ((($l19 === $l13))) { goto B121; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l16 = ($l16 + 32) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B297:
$l14 = (\is_int($v64 = $l18 + $l14) ? $v64 : namespace\__add64($l18, $l14));
if (((($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B120; }
$l13 = $l22;
$l18 = $l14;
continue 1;
B296:
break;
}
namespace\f48(2007737755, 248);
namespace\__trap();
B122:
namespace\f45(2007737755, 260);
namespace\__trap();
B121:
namespace\f45(2007737755, 273);
namespace\__trap();
B120:
namespace\f45(2007737755, 278);
namespace\__trap();
B115:
$l24 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l25 = ($l2 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l26 = (namespace\__loadI64($l25 + 8));
$l27 = 0;
$l28 = 60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === $l27))) { goto B378; }
$l29 = (\is_int($v64 = $l26 - $l27) ? $v64 : namespace\__sub64($l26, $l27));
$l30 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l31 = (\is_int($v64 = $l17 + $l27) ? $v64 : namespace\__add64($l17, $l27));
$l32 = (int)((($l31 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)));
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l33 = ($l16 + $l28) & 0xFFFFFFFF;
$l34 = ($l11 ^ 4294967295);
$l15 = ($l16 + (((($l27 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l22))) { goto B377; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI6416U($l16 + 22));
if ((($l14 === 0))) { goto B399; }
if (($addr = $l16 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { goto B399; }
$l21 = (namespace\__loadI6432U($l16 + 4));
$l19 = (\is_int($v64 = $l9 - $l21) ? $v64 : namespace\__sub64($l9, $l21));
$l19 = ((($l9 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? 0 : $l19;
$l18 = (namespace\__loadI6416U($l16 + 20));
$l18 = ((($l19 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? $l19 : $l18;
if ((($l18 === 0))) { goto B399; }
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l15 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\ord($__bloodpdfEngineM[$addr]));
$l14 = ((($l29 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l29 : $l14;
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B426; }
if (((($l16 & 1) === 0))) { goto B426; }
if ((((namespace\__loadI328U($l1 + 4999)) !== 1))) { goto B399; }
B426:
$l20 = 0;
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l23 ^ \PHP_INT_MIN) < ($t91 ^ \PHP_INT_MIN)))) { goto B437; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B437:
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l20 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN)))) { goto B451; }
if (($l32)) { goto B450; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l16 & 1) === 0))) { goto B448; }
if (((namespace\__loadI328U($l1 + 4999)))) { goto B448; }
$l19 = (\is_int($v64 = $l14 + $l27) ? $v64 : namespace\__add64($l14, $l27));
$l16 = $l33;
$l14 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B399; }
if ((((namespace\__loadI328U($l16)) !== 1))) { goto B473; }
$l16 = ($l16 + 32) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B473:
break;
}
$l35 = (\is_int($v64 = $l17 + $l14) ? $v64 : namespace\__add64($l17, $l14));
if (((($l35 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B449; }
$l14 = (\is_int($v64 = $l19 - $l14) ? $v64 : namespace\__sub64($l19, $l14));
goto B447;
B451:
namespace\f48(2007737755, 111);
namespace\__trap();
B450:
namespace\f45(2007737755, 119);
namespace\__trap();
B449:
namespace\f45(2007737755, 169);
namespace\__trap();
B448:
$l35 = $l31;
B447:
F2565::run(($l12 + 40) & 0xFFFFFFFF, $l35, $l21, $l14, $l18, ($l23 + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l11, 1);
B399:
if ((($l13 === $l34))) { goto B502; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
B502:
break;
}
namespace\f45(2007737755, 200);
namespace\__trap();
B378:
$l14 = (\is_int($v64 = $l17 + $l26) ? $v64 : namespace\__add64($l17, $l26));
if (((($l14 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B514; }
$l13 = $l24;
$l17 = $l14;
continue 2;
B514:
namespace\f45(2007737755, 205);
namespace\__trap();
B377:
$l28 = ($l28 + 32) & 0xFFFFFFFF;
$l27 = $l30;
continue 1;
}
break;
}
B69:
namespace\f45(2007737755, 13);
namespace\__trap();
B32:
namespace\f45(2007737755, 3);
namespace\__trap();
B27:
namespace\f45(2007737755, 4);
namespace\__trap();
}
}
