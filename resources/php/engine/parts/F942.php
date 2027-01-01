<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F942 {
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
$l15 = ((F293::run($l14, 24, 4015475511)) & 0xFFFFFFFF);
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
$l15 = ((F293::run($l14, 24, 4015475511)) & 0xFFFFFFFF);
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
$l19 = $l15;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 !== $l5))) { goto B149; }
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B146; }
$t18 = namespace\__loadI64($l1 + 264);
$l16 = (namespace\__loadI32((($l6 + 16) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B142; }
$l21 = (namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF)));
$l14 = (namespace\__loadI64($l6));
$l16 = ((namespace\__loadI32($l1 + 256)) + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F941::run($l16)) & 1) === 0))) { goto B166; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B166; }
$l18 = (\is_int($v64 = $l9 - $l14) ? $v64 : namespace\__sub64($l9, $l14));
F2459::run(($l12 + 40) & 0xFFFFFFFF, 0, $l14, $l10, ((($l18 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l18 : $l21, $l16, $l11, 0);
B166:
if ((($l13 === 0))) { goto B141; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B149:
$t28 = namespace\__loadI64($l1 + 264);
$l16 = ($l4 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l22 = (namespace\__loadI32($l16 + 16));
if ((!(($l22 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B145; }
$l18 = (namespace\__loadI64($l16 + 8));
$l21 = (namespace\__loadI64($l16));
$l16 = ((namespace\__loadI32($l1 + 256)) + ((($l22 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F941::run($l16)) & 1) === 0))) { goto B196; }
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l13))) { goto B196; }
$l14 = (\is_int($v64 = $l21 + $l13) ? $v64 : namespace\__add64($l21, $l13));
if (((($l14 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B144; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B210; }
F2459::run(($l12 + 40) & 0xFFFFFFFF, 0, $l14, $l10, 1, $l16, $l11, 0);
B210:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B196:
if ((($l20 === $l19))) { goto B143; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B146:
if (((((F941::run($l8)) & 1) === 0))) { goto B227; }
F2459::run(($l12 + 40) & 0xFFFFFFFF, 0, 0, $l10, $l9, $l8, $l11, 0);
B227:
namespace\__copy($__bloodpdfEngineM, $l0, ($l12 + 40) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l12 + 112) & 0xFFFFFFFF;
return;
B145:
namespace\f48(2007737755, 350);
namespace\__trap();
B144:
namespace\f45(2007737755, 365);
namespace\__trap();
B143:
namespace\f45(2007737755, 385);
namespace\__trap();
B142:
namespace\f48(2007737755, 397);
namespace\__trap();
B141:
namespace\f45(2007737755, 430);
namespace\__trap();
B136:
$l21 = (namespace\__loadI64((($l16 + 4294967272) & 0xFFFFFFFF)));
if ((($l21 === 0))) { goto B253; }
if ((((namespace\__loadI328U((($l16 + 4294967288) & 0xFFFFFFFF))) === 0))) { goto B253; }
$t46 = namespace\__loadI64($l1 + 264);
$l22 = (namespace\__loadI32($l16));
if ((!(($l22 ^ \PHP_INT_MIN) < ($t46 ^ \PHP_INT_MIN)))) { goto B252; }
$l22 = ((namespace\__loadI32($l1 + 256)) + ((($l22 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F941::run($l22)) & 1) === 0))) { goto B253; }
F2459::run(($l12 + 40) & 0xFFFFFFFF, $l13, 0, $l21, $l9, $l22, $l11, 0);
B253:
if ((($l14 === 0))) { goto B133; }
$l21 = (\is_int($v64 = $l13 + $l21) ? $v64 : namespace\__add64($l13, $l21));
if (((($l21 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B132; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l16 = ($l16 + 40) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l13 = $l21;
continue 1;
B252:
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
$l19 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l21 = ($l11 ^ 4294967295);
$l22 = ($l2 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l22 + 8));
$l13 = 0;
$l16 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l13))) { goto B304; }
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l16) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l15 + 4) & 0xFFFFFFFF))))) { goto B309; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l23 === 4294967295))) { goto B309; }
$l15 = 0;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l23 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN)))) { goto B322; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B322:
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l15 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B303; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F941::run($l15)) & 1) === 0))) { goto B309; }
$l20 = (\is_int($v64 = $l18 + $l13) ? $v64 : namespace\__add64($l18, $l13));
if (((($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B122; }
F2459::run(($l12 + 40) & 0xFFFFFFFF, $l20, 0, 1, $l9, $l15, $l11, 0);
B309:
if ((($l21 === $l13))) { goto B121; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l16 = ($l16 + 32) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B304:
$l14 = (\is_int($v64 = $l18 + $l14) ? $v64 : namespace\__add64($l18, $l14));
if (((($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B120; }
$l13 = $l19;
$l18 = $l14;
continue 1;
B303:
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
if ((($l26 === $l27))) { goto B385; }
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
$l19 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l19))) { goto B384; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI6416U($l16 + 22));
if ((($l14 === 0))) { goto B406; }
if (($addr = $l16 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { goto B406; }
$l20 = (namespace\__loadI6432U($l16 + 4));
$l21 = (\is_int($v64 = $l9 - $l20) ? $v64 : namespace\__sub64($l9, $l20));
$l21 = ((($l9 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l18 = (namespace\__loadI6416U($l16 + 20));
$l18 = ((($l21 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? $l21 : $l18;
if ((($l18 === 0))) { goto B406; }
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l16 = (namespace\__loadI328U((($l15 + 28) & 0xFFFFFFFF)));
$l14 = ((($l29 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l29 : $l14;
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B432; }
if (((($l16 & 1) === 0))) { goto B432; }
if ((((namespace\__loadI328U($l1 + 3667)) !== 1))) { goto B406; }
B432:
$l22 = 0;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l23 ^ \PHP_INT_MIN) < ($t92 ^ \PHP_INT_MIN)))) { goto B443; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B443:
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l22 ^ \PHP_INT_MIN) < ($t96 ^ \PHP_INT_MIN)))) { goto B457; }
if (($l32)) { goto B456; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l16 & 1) === 0))) { goto B454; }
if (((namespace\__loadI328U($l1 + 3667)))) { goto B454; }
$l21 = (\is_int($v64 = $l14 + $l27) ? $v64 : namespace\__add64($l14, $l27));
$l16 = $l33;
$l14 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B406; }
if ((((namespace\__loadI328U($l16)) !== 1))) { goto B479; }
$l16 = ($l16 + 32) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B479:
break;
}
$l35 = (\is_int($v64 = $l17 + $l14) ? $v64 : namespace\__add64($l17, $l14));
if (((($l35 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B455; }
$l14 = (\is_int($v64 = $l21 - $l14) ? $v64 : namespace\__sub64($l21, $l14));
goto B453;
B457:
namespace\f48(2007737755, 111);
namespace\__trap();
B456:
namespace\f45(2007737755, 119);
namespace\__trap();
B455:
namespace\f45(2007737755, 169);
namespace\__trap();
B454:
$l35 = $l31;
B453:
F2459::run(($l12 + 40) & 0xFFFFFFFF, $l35, $l20, $l14, $l18, ($l23 + ((($l22 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l11, 1);
B406:
if ((($l13 === $l34))) { goto B508; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
B508:
break;
}
namespace\f45(2007737755, 200);
namespace\__trap();
B385:
$l14 = (\is_int($v64 = $l17 + $l26) ? $v64 : namespace\__add64($l17, $l26));
if (((($l14 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B520; }
$l13 = $l24;
$l17 = $l14;
continue 2;
B520:
namespace\f45(2007737755, 205);
namespace\__trap();
B384:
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
