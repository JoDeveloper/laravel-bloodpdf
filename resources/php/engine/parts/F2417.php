<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2417 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((!(($l1 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B36; }
$l7 = (F2501::run($l4, $l1));
$l8 = (namespace\__loadI32($l3 + 8));
if ((($l8 >= 64))) { goto B41; }
$l9 = ($l0 + 4) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l1 + -8) ? $v64 : namespace\__add64($l1, -8));
$l11 = ($l8 + 3) & 0xFFFFFFFF;
$l12 = ($l0 - (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = ($l12 + 4) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l3)) | ((($l2 & 1) ? 3 : 2) << ($l8 & 63));
$l15 = (namespace\__loadI64($l4 + 16));
$l16 = (namespace\__loadI64($l4 + 8));
$l17 = (namespace\__loadI32($l4));
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l18 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B64; }
if ((namespace\__ltu64($l1, ((\is_int($v64 = $l18 + 4) ? $v64 : namespace\__add64($l18, 4)))))) { goto B63; }
$l19 = ($l18 & 0xFFFFFFFF);
$l20 = (namespace\__loadI32((($l0 + $l19) & 0xFFFFFFFF)));
$l8 = (namespace\__mul32($l20, 2654435761)) >> (19 & 31);
if ((!(($l8 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B69; }
$l21 = (\is_int($v64 = $l7 + $l18) ? $v64 : namespace\__add64($l7, $l18));
if (((($l21 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B76; }
$l8 = ($l8 << (1 & 31)) & 0xFFFFFFFF;
$l22 = (namespace\__loadI3216U((($l17 + $l8) & 0xFFFFFFFF)));
$l23 = $l22;
$l24 = ($l21 & 0xFFFFFFFF);
if ((($l15 !== 0))) { goto B85; }
namespace\__store24($l6 + 216, 0, $l16, $l17);
F1325::run(($l6 + 216) & 0xFFFFFFFF, $l16, $l16, 2281497913);
$l17 = (namespace\__loadI32($l6 + 216));
$l16 = (namespace\__loadI64($l6 + 224));
$l15 = (namespace\__loadI64($l6 + 232));
namespace\__store24($l4, $l15, $l16, $l17);
B85:
namespace\__storeI3216((($l17 + $l8) & 0xFFFFFFFF), $l24);
if (((($l23 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B63; }
$l25 = (\is_int($v64 = $l23 - $l7) ? $v64 : namespace\__sub64($l23, $l7));
if ((!(($l25 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B63; }
if ((((namespace\__loadI32((($l0 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== $l20))) { goto B63; }
$l26 = (\is_int($v64 = $l18 - $l25) ? $v64 : namespace\__sub64($l18, $l25));
$l8 = ($l13 + $l22) & 0xFFFFFFFF;
$l24 = ($l9 + $l19) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l1 - $l18) ? $v64 : namespace\__sub64($l1, $l18));
$l23 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = (\is_int($v64 = $l23 + 8) ? $v64 : namespace\__add64($l23, 8));
if (((($l21 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B130; }
if (((($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B134; }
if (((($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B129; }
if ((namespace\__ltu64($l10, ((\is_int($v64 = $l25 + $l23) ? $v64 : namespace\__add64($l25, $l23)))))) { goto B129; }
if ((namespace\__ltu64($l10, ((\is_int($v64 = $l18 + $l23) ? $v64 : namespace\__add64($l18, $l23)))))) { goto B128; }
$l28 = (namespace\__loadI64($l8));
$l29 = (namespace\__loadI64($l24));
if ((($l28 === $l29))) { goto B127; }
$l23 = namespace\__add64((namespace\__shru64((namespace\__ctz64(($l29 ^ $l28))), 3)), $l23);
B134:
$l8 = ($l12 + (($l22 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = ($l0 + ((((\is_int($v64 = $l23 + $l18) ? $v64 : namespace\__add64($l23, $l18))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B153; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B153; }
$t32 = namespace\__loadI328U($l8);
$t33 = namespace\__loadI328U($l24);
if ((($t32 !== $t33))) { goto B153; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l24 = ($l24 + 1) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
continue 1;
}
B153:
$l8 = ($l23 & 0xFFFFFFFF);
if ((($l8 <= 3))) { goto B63; }
if ((($l8 >= 259))) { goto B124; }
if ((($l11 >= 64))) { goto B123; }
$l20 = ($l26 & 0xFFFFFFFF);
$l22 = (namespace\__loadI32((((($l8 << (2 & 31)) & 0xFFFFFFFF) + 1236704) & 0xFFFFFFFF)));
$l24 = (($l22 >> (16 & 31)) + $l11) & 0xFFFFFFFF;
if ((!(($l26 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN)))) { goto B182; }
$l19 = ($l20 + 4294967295) & 0xFFFFFFFF;
if ((($l19 > $l20))) { goto B122; }
if ((($l24 >= 64))) { goto B121; }
$l20 = ($l24 + 5) & 0xFFFFFFFF;
$l21 = (namespace\__loadI648U((($l19 + 1238316) & 0xFFFFFFFF))) << ($l24 & 63);
goto B181;
B182:
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l19 = (int)(($l20 > 15));
$l2 = ($l19) ? 4 : 0;
$l19 = ($l19) ? ($l20 >> (4 & 31)) : $l20;
$l30 = (int)(($l19 > 3));
$l2 = (($l30) ? ($l2 | 2) : $l2) | ((int)(((($l30) ? ($l19 >> (2 & 31)) : $l19) > 1)));
$l19 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ((($l19 > $l2))) { goto B120; }
if ((($l24 >= 64))) { goto B119; }
$t45 = namespace\__loadI328U(((((($l2 << (1 & 31)) & 0xFFFFFFFF) | (($l20 >> ($l19 & 31)) & 1)) + 1238316) & 0xFFFFFFFF));
$l21 = ((((($l20 & (((4294967295 << ($l19 & 31)) & 0xFFFFFFFF) ^ 4294967295)) << (5 & 31)) & 0xFFFFFFFF) | $t45)) << ($l24 & 63);
$l20 = ((($l19 + $l24) & 0xFFFFFFFF) + 5) & 0xFFFFFFFF;
B181:
$l23 = $l23 & 4294967295;
$l21 = $l21 | ((($l22 & 65535)) << ($l11 & 63));
if ((($l8 > 6))) { goto B212; }
if ((namespace\__ltu64($l1, ((\is_int($v64 = $l18 + 5) ? $v64 : namespace\__add64($l18, 5)))))) { goto B212; }
$l27 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l11 = (namespace\__mul32((namespace\__loadI32((($l0 + (($l27 & 0xFFFFFFFF))) & 0xFFFFFFFF))), 2654435761)) >> (19 & 31);
if ((!(($l11 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B118; }
$l8 = (((\is_int($v64 = $l27 + $l7) ? $v64 : namespace\__add64($l27, $l7))) & 0xFFFFFFFF);
if ((($l15 !== 0))) { goto B223; }
namespace\__store24($l6 + 216, 0, $l16, $l17);
F1325::run(($l6 + 216) & 0xFFFFFFFF, $l16, $l16, 2281497913);
$l17 = (namespace\__loadI32($l6 + 216));
$l16 = (namespace\__loadI64($l6 + 224));
$l15 = (namespace\__loadI64($l6 + 232));
namespace\__store24($l4, $l15, $l16, $l17);
B223:
namespace\__storeI3216((($l17 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
B212:
$l11 = $l20;
goto B62;
B130:
namespace\f45(1140748956, 109);
namespace\__trap();
B129:
namespace\f48(1140748956, 115);
namespace\__trap();
B128:
namespace\f48(1140748956, 120);
namespace\__trap();
B127:
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
$l23 = $l21;
continue 1;
}
B124:
namespace\f48(1140748956, 200);
namespace\__trap();
B123:
F47::run(1140748956, 210);
namespace\__trap();
B122:
namespace\f45(1140748956, 239);
namespace\__trap();
B121:
F47::run(1140748956, 233);
namespace\__trap();
B120:
namespace\f45(1140748956, 317);
namespace\__trap();
B119:
F47::run(1140748956, 354);
namespace\__trap();
B118:
namespace\f48(1140748956, 389);
namespace\__trap();
B76:
namespace\f45(1140748956, 63);
namespace\__trap();
B69:
namespace\f48(1140748956, 52);
namespace\__trap();
B64:
namespace\__storeI64($l3, $l14);
namespace\__storeI32($l3 + 8, ($l11 + 7) & 0xFFFFFFFF);
F322::run($l3, $l5);
goto B35;
B63:
if ((($l11 <= 63))) { goto B294; }
F47::run(1140748956, 418);
namespace\__trap();
B294:
$l8 = (namespace\__loadI3216U((((((namespace\__loadI328U((($l0 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF))) << (1 & 31)) & 0xFFFFFFFF) + 1237740) & 0xFFFFFFFF)));
$l21 = (($l8 & 4095)) << ($l11 & 63);
$l23 = 1;
$l11 = (($l8 >> (12 & 31)) + $l11) & 0xFFFFFFFF;
B62:
$l18 = (\is_int($v64 = $l23 + $l18) ? $v64 : namespace\__add64($l23, $l18));
$l14 = $l21 | $l14;
if ((($l11 < 32))) { continue 1; }
F722::run($l5, ($l14 & 0xFFFFFFFF));
$l11 = ($l11 + 4294967264) & 0xFFFFFFFF;
$l14 = (($l14 >> 32) & 4294967295);
continue 1;
}
B41:
F47::run(1140748956, 11);
namespace\__trap();
B36:
$l21 = (F2501::run($l4, $l1));
if ((((namespace\__loadI64($l4 + 56)) === 0))) { goto B322; }
namespace\__storeI64($l4 + 56, 0);
B322:
$l17 = ($l4 + 48) & 0xFFFFFFFF;
$l9 = ($l0 + 4) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l1 + -5) ? $v64 : namespace\__add64($l1, -5));
$l10 = (\is_int($v64 = $l1 + -4) ? $v64 : namespace\__add64($l1, -4));
$l13 = ($l0 - (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ($l13 + 4) & 0xFFFFFFFF;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l23 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B345; }
$l24 = ($l23 & 0xFFFFFFFF);
$l11 = ($l0 + $l24) & 0xFFFFFFFF;
if ((!(($l10 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B350; }
$l11 = (namespace\__loadI328U($l11));
goto B338;
B350:
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l27 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l20 = (namespace\__mul32($l11, 2654435761)) >> (19 & 31);
if ((!(($l20 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B341; }
$l14 = (\is_int($v64 = $l21 + $l23) ? $v64 : namespace\__add64($l21, $l23));
if (((($l14 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B342; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l20 = ($l20 << (1 & 31)) & 0xFFFFFFFF;
$l19 = (namespace\__loadI3216U((($l8 + $l20) & 0xFFFFFFFF)));
$l18 = $l19;
$l22 = ($l14 & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B377; }
namespace\__store24($l6 + 216, 0, $l27, $l8);
F1325::run(($l6 + 216) & 0xFFFFFFFF, $l27, $l27, 2306936221);
$l8 = (namespace\__loadI32($l6 + 216));
$l14 = (namespace\__loadI64($l6 + 224));
namespace\__store24($l4, (namespace\__loadI64($l6 + 232)), $l14, $l8);
B377:
namespace\__storeI3216((($l8 + $l20) & 0xFFFFFFFF), $l22);
if (((($l18 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B338; }
$l18 = (\is_int($v64 = $l18 - $l21) ? $v64 : namespace\__sub64($l18, $l21));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B338; }
$l28 = (\is_int($v64 = $l23 - $l18) ? $v64 : namespace\__sub64($l23, $l18));
if ((((32767 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B338; }
if ((((namespace\__loadI32((($l0 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== $l11))) { goto B338; }
$l18 = (\is_int($v64 = $l1 - $l23) ? $v64 : namespace\__sub64($l1, $l23));
$l14 = ((($l18 ^ \PHP_INT_MIN) < (258 ^ \PHP_INT_MIN))) ? $l18 : 258;
$l8 = ($l12 + $l19) & 0xFFFFFFFF;
$l24 = ($l9 + $l24) & 0xFFFFFFFF;
$l18 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = (\is_int($v64 = $l18 + 8) ? $v64 : namespace\__add64($l18, 8));
if (((($l14 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B414; }
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l25 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
$l18 = $l27;
if ((($l25 === $l7))) { continue 1; }
break;
}
$l18 = namespace\__add64((namespace\__shru64((namespace\__ctz64(($l7 ^ $l25))), 3)), ((\is_int($v64 = $l27 + -8) ? $v64 : namespace\__add64($l27, -8))));
B414:
$l8 = ($l13 + (($l19 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = ($l0 + ((((\is_int($v64 = $l18 + $l23) ? $v64 : namespace\__add64($l18, $l23))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B437; }
if ((!(($l18 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B437; }
$t86 = namespace\__loadI328U($l8);
$t87 = namespace\__loadI328U($l24);
if ((($t86 !== $t87))) { goto B437; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l24 = ($l24 + 1) & 0xFFFFFFFF;
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
continue 1;
}
B437:
$l8 = ($l18 & 0xFFFFFFFF);
if ((($l8 < 4))) { goto B338; }
$l11 = ($l28 & 0xFFFFFFFF);
$l24 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l24 > $l11))) { goto B343; }
namespace\__storeI32((namespace\f69($l17, 4, 2306936221)), ($l24 | (($l8 << (16 & 31)) & 0xFFFFFFFF)) | 2147483648);
$l18 = $l18 & 4294967295;
if ((($l8 > 6))) { goto B337; }
if (((($l29 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B337; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l27 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l14 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l8 = (namespace\__mul32((namespace\__loadI32((($l0 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF))), 2654435761)) >> (19 & 31);
if ((!(($l8 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B344; }
$l24 = (((\is_int($v64 = $l14 + $l21) ? $v64 : namespace\__add64($l14, $l21))) & 0xFFFFFFFF);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B480; }
namespace\__store24($l6 + 216, 0, $l27, $l11);
F1325::run(($l6 + 216) & 0xFFFFFFFF, $l27, $l27, 2306936221);
$l11 = (namespace\__loadI32($l6 + 216));
$l14 = (namespace\__loadI64($l6 + 224));
namespace\__store24($l4, (namespace\__loadI64($l6 + 232)), $l14, $l11);
B480:
namespace\__storeI3216((($l11 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l24);
goto B337;
B345:
$l30 = (namespace\__loadI32($l4 + 52));
$l12 = (namespace\__loadI32($l4 + 48));
namespace\__storeI64($l17, 0);
$l26 = (namespace\__loadI64($l4 + 56));
namespace\__storeI64($l17 + 8, 0);
$l31 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l17 + 16, 0);
$l16 = (namespace\f266(286, 4, 2418488019));
$l0 = ($l16 & 0xFFFFFFFF);
$l32 = (namespace\f266(30, 4, 2418488019));
$l22 = ($l32 & 0xFFFFFFFF);
$l23 = $l26;
$l11 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B528; }
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) <= namespace\__s32(4294967295)))) { goto B534; }
if ((($l8 >= 286))) { goto B525; }
$l8 = ($l0 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + 1) & 0xFFFFFFFF;
if ((($l24 === 0))) { goto B522; }
namespace\__storeI32($l8, $l24);
goto B533;
B534:
$l24 = ($l8 >> (16 & 31)) & 511;
if ((($l24 >= 259))) { goto B523; }
$t116 = namespace\__loadI328U((($l24 + 1236424) & 0xFFFFFFFF));
$l24 = ((($l0 + (($t116 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 1028) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + 1) & 0xFFFFFFFF;
if ((($l20 === 0))) { goto B524; }
namespace\__storeI32($l24, $l20);
$l18 = (F2502::run($l8 & 65535));
if ((!namespace\__ltu64(($l18 & 4294967294), 30))) { goto B526; }
$l8 = ($l22 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + 1) & 0xFFFFFFFF;
if ((($l24 === 0))) { goto B527; }
namespace\__storeI32($l8, $l24);
B533:
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
B528:
namespace\__storeI32((($l0 + 1024) & 0xFFFFFFFF), 1);
F2503::run($l0, 286, 286);
F2503::run($l22, 30, 30);
F2504::run(($l6 + 192) & 0xFFFFFFFF, $l0, 286, 15);
F2504::run(($l6 + 168) & 0xFFFFFFFF, $l22, 30, 15);
$l19 = (namespace\__loadI32($l6 + 192));
$l11 = ($l19 + 285) & 0xFFFFFFFF;
$l27 = 287;
$l28 = (namespace\__loadI64($l6 + 200));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if ((!(($l27 ^ \PHP_INT_MIN) < (258 ^ \PHP_INT_MIN)))) { goto B594; }
$l27 = 257;
goto B591;
B594:
if ((!((285 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B590; }
$l8 = (namespace\__loadI328U($l11));
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l8 === 0))) { continue 1; }
break;
}
B591:
$l13 = (namespace\__loadI32($l6 + 168));
$l11 = ($l13 + 29) & 0xFFFFFFFF;
$l10 = 31;
$l25 = (namespace\__loadI64($l6 + 176));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if ((!(($l10 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B621; }
$l10 = 1;
goto B618;
B621:
if ((!((29 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B617; }
$l8 = (namespace\__loadI328U($l11));
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l8 === 0))) { continue 1; }
break;
}
B618:
$l23 = (\is_int($v64 = $l10 + $l27) ? $v64 : namespace\__add64($l10, $l27));
namespace\f93(($l6 + 144) & 0xFFFFFFFF, $l23);
if (((($l28 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B640; }
$l33 = (($l28 === 0)) ? 1299584 : $l19;
F1417::run(($l6 + 144) & 0xFFFFFFFF, $l33, $l27);
if (((($l25 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B645; }
$l34 = (($l25 === 0)) ? 1299584 : $l13;
F1417::run(($l6 + 144) & 0xFFFFFFFF, $l13, $l10);
namespace\f93(($l6 + 120) & 0xFFFFFFFF, $l23);
namespace\f93(($l6 + 96) & 0xFFFFFFFF, $l23);
$l24 = (namespace\__loadI32($l6 + 144));
$l21 = (namespace\__loadI64($l6 + 152));
$l20 = (((($l21 === 0)) ? 1299584 : $l24) + 1) & 0xFFFFFFFF;
$l1 = 0;
$l7 = (\is_int($v64 = 0 - $l21) ? $v64 : namespace\__sub64(0, $l21));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B659; }
$l18 = (\is_int($v64 = $l7 + $l1) ? $v64 : namespace\__add64($l7, $l1));
$l14 = (\is_int($v64 = $l21 - $l1) ? $v64 : namespace\__sub64($l21, $l1));
$l8 = ($l1 & 0xFFFFFFFF);
$l11 = ($l20 + $l8) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U((($l24 + $l8) & 0xFFFFFFFF)));
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((((\is_int($v64 = $l18 + $l23) ? $v64 : namespace\__add64($l18, $l23))) === 0))) === 0))) { goto B674; }
$l23 = $l14;
$l1 = $l21;
goto B671;
B674:
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== ($l8 & 255)))) { goto B681; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
continue 1;
B681:
break;
}
$l1 = (\is_int($v64 = $l1 + $l23) ? $v64 : namespace\__add64($l1, $l23));
B671:
if (((($l8 & 255) === 0))) { goto B695; }
namespace\__storeI328((namespace\f69(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523)), $l8);
namespace\__storeI328((namespace\f69(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523)), 0);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!((2 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B694; }
namespace\__storeI328((namespace\f69(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523)), 16);
$t149 = namespace\f69(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523);
$l18 = ((($l23 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? $l23 : 6;
namespace\__storeI328($t149, ((($l18 & 0xFFFFFFFF)) + 4294967293) & 0xFFFFFFFF);
$l23 = (\is_int($v64 = $l23 - $l18) ? $v64 : namespace\__sub64($l23, $l18));
continue 1;
}
B695:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l23 ^ \PHP_INT_MIN) < (11 ^ \PHP_INT_MIN)))) { goto B716; }
namespace\__storeI328((namespace\f69(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523)), 18);
$t152 = namespace\f69(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523);
$l18 = ((($l23 ^ \PHP_INT_MIN) < (138 ^ \PHP_INT_MIN))) ? $l23 : 138;
namespace\__storeI328($t152, ((($l18 & 0xFFFFFFFF)) + 4294967285) & 0xFFFFFFFF);
$l23 = (\is_int($v64 = $l23 - $l18) ? $v64 : namespace\__sub64($l23, $l18));
continue 1;
}
B716:
if (((($l23 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B730; }
namespace\__storeI328((namespace\f69(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523)), 17);
namespace\__storeI328((namespace\f69(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523)), ((($l23 & 0xFFFFFFFF)) + 4294967293) & 0xFFFFFFFF);
$l23 = 0;
B730:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { continue 2; }
namespace\__storeI328((namespace\f69(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523)), 0);
namespace\__storeI328((namespace\f69(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523)), 0);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
continue 1;
}
B694:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { continue 2; }
namespace\__storeI328((namespace\f69(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523)), $l8);
namespace\__storeI328((namespace\f69(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523)), 0);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
continue 1;
}
break;
}
B659:
if ((((namespace\__loadI64($l6 + 160)) === 0))) { goto B765; }
namespace\f80($l24);
B765:
$l18 = (namespace\f266(19, 4, 2418488019));
$l20 = ($l18 & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l6 + 128));
$l23 = $l15;
$l9 = (namespace\__loadI32($l6 + 120));
$l11 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B782; }
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l8 >= 19))) { goto B780; }
$l8 = ($l20 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + 1) & 0xFFFFFFFF;
if ((($l24 === 0))) { goto B781; }
namespace\__storeI32($l8, $l24);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B782:
$l23 = 19;
F2503::run($l20, 19, 19);
F2504::run(($l6 + 72) & 0xFFFFFFFF, $l20, 19, 7);
namespace\f80($l18 & 4294967295);
$l24 = (namespace\__loadI32($l6 + 72));
$l21 = (namespace\__loadI64($l6 + 80));
$l11 = 18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l23;
if ((!(($l14 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN)))) { goto B817; }
$l35 = 4;
goto B814;
B817:
$l8 = (namespace\__loadI328U(((((($l11 < 18)) ? $l11 : 18) + 1244712) & 0xFFFFFFFF)));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B813; }
$l23 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l24 + $l8) & 0xFFFFFFFF))) === 0))) { continue 1; }
break;
}
$l35 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
B814:
$l23 = namespace\__add64(((\is_int($v64 = $l35 * 3) ? $v64 : namespace\__mul64($l35, 3))), 14);
$l18 = $l15;
$l11 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 !== 0))) { goto B849; }
$l18 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = ($l18 & 0xFFFFFFFF);
$l8 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l11 = ($l0 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = $l18;
if ((($l7 === 286))) { goto B846; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l18 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
if ((($l20 === 0))) { continue 1; }
break;
}
$l29 = 0;
if (((($l7 ^ \PHP_INT_MIN) < (257 ^ \PHP_INT_MIN)))) { goto B875; }
$l11 = ($l8 + 4294967039) & 0xFFFFFFFF;
if ((($l11 > 28))) { goto B878; }
if ((((1 << ($l11 & 31)) & 0xFFFFFFFF) & 268435711)) { goto B875; }
B878:
$l29 = (namespace\__shru64(((\is_int($v64 = $l7 + 4294967035) ? $v64 : namespace\__add64($l7, 4294967035))), 2)) & 1073741823;
B875:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B843; }
$t187 = namespace\__loadI648U((($l19 + $l8) & 0xFFFFFFFF));
$l7 = $l20;
$l36 = namespace\__add64($l23, (namespace\__mul64(((\is_int($v64 = $l29 + $t187) ? $v64 : namespace\__add64($l29, $t187))), $l7)));
if (((($l36 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B844; }
$t189 = namespace\__loadI3216U((((($l8 << (1 & 31)) & 0xFFFFFFFF) + 1237740) & 0xFFFFFFFF));
$l23 = namespace\__add64($l1, (namespace\__mul64((namespace\__add64($l29, (($t189 >> (12 & 31))))), $l7)));
if (((($l23 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B845; }
$l1 = $l23;
$l23 = $l36;
continue 1;
}
B849:
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\ord($__bloodpdfEngineM[$addr]));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B840; }
$t193 = namespace\__loadI648U((($l24 + $l8) & 0xFFFFFFFF));
$l1 = (\is_int($v64 = $l23 + $t193) ? $v64 : namespace\__add64($l23, $t193));
if (((($l1 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B841; }
$l23 = 0;
$l8 = (($l8 + 4294967280) & 0xFFFFFFFF) & 255;
if ((($l8 > 2))) { goto B913; }
$l23 = (namespace\__loadI64((($l8 << (3 & 31)) & 0xFFFFFFFF) + 1238616));
B913:
$l23 = (\is_int($v64 = $l1 + $l23) ? $v64 : namespace\__add64($l1, $l23));
if (((($l23 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B842; }
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B846:
namespace\f80($l16 & 4294967295);
$l11 = $l13;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 30))) { goto B934; }
if ((($l25 === $l18))) { goto B931; }
$l7 = ((($l18 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN))) ? 0 : ((namespace\__shru64(((\is_int($v64 = $l18 + 4294967294) ? $v64 : namespace\__add64($l18, 4294967294))), 1)) & 2147483647);
$t200 = namespace\__loadI648U($l11);
$l29 = (namespace\__loadI6432U($l22));
$l16 = namespace\__add64($l23, (namespace\__mul64(((\is_int($v64 = $l7 + $t200) ? $v64 : namespace\__add64($l7, $t200))), $l29)));
if (((($l16 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B932; }
$l23 = namespace\__add64($l1, (namespace\__mul64(((\is_int($v64 = $l7 + 5) ? $v64 : namespace\__add64($l7, 5))), $l29)));
if (((($l23 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B933; }
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l22 = ($l22 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l1 = $l23;
$l23 = $l16;
continue 1;
}
B934:
namespace\f80($l32 & 4294967295);
if (((($l23 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B340; }
if ((((namespace\__loadI64($l6 + 88)) === 0))) { goto B962; }
namespace\f80($l24);
B962:
if ((((namespace\__loadI64($l6 + 112)) === 0))) { goto B968; }
namespace\f80((namespace\__loadI6432U($l6 + 96)));
B968:
if ((((namespace\__loadI64($l6 + 136)) === 0))) { goto B975; }
namespace\f80($l9);
B975:
if ((((namespace\__loadI64($l6 + 184)) === 0))) { goto B981; }
namespace\f80($l13);
B981:
if ((((namespace\__loadI64($l6 + 208)) === 0))) { goto B987; }
namespace\f80($l19);
B987:
F501::run($l3, $l5, ($l2 & 1) ? 3 : 2, 3);
namespace\__zero24($l17);
$l23 = $l26;
$l8 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B1004; }
$l11 = (namespace\__loadI32($l8));
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > namespace\__s32(4294967295)))) { goto B1008; }
$l24 = ($l11 >> (16 & 31)) & 511;
if ((($l24 >= 259))) { goto B1002; }
$l24 = (namespace\__loadI32((((($l24 << (2 & 31)) & 0xFFFFFFFF) + 1236704) & 0xFFFFFFFF)));
F501::run($l3, $l5, $l24 & 65535, $l24 >> (16 & 31));
$l18 = (F2502::run($l11 & 65535));
if (((($l18 & 4294967264) === 0))) { goto B1007; }
namespace\f48(2081683867, 56);
namespace\__trap();
B1008:
if ((($l11 <= 287))) { goto B1003; }
namespace\f48(2081683867, 80);
namespace\__trap();
B1007:
$t224 = namespace\__loadI328U((((($l18 & 0xFFFFFFFF)) + 1238316) & 0xFFFFFFFF));
F501::run($l3, $l5, $t224, 5);
$l18 = (($l18 >> 32) & 4294967295);
if ((($l18 === 0))) { goto B1001; }
$l24 = ($l18 & 0xFFFFFFFF);
F501::run($l3, $l5, $l11 & (((4294967295 << ($l24 & 31)) & 0xFFFFFFFF) ^ 4294967295), $l24);
goto B1001;
B1004:
F501::run($l3, $l5, 0, 7);
goto B339;
B1003:
$l11 = (namespace\__loadI3216U((((($l11 << (1 & 31)) & 0xFFFFFFFF) + 1237740) & 0xFFFFFFFF)));
F501::run($l3, $l5, $l11 & 4095, $l11 >> (12 & 31));
goto B1001;
B1002:
namespace\f48(2081683867, 29);
namespace\__trap();
B1001:
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
B933:
namespace\f45(1209244009, 387);
namespace\__trap();
B932:
namespace\f45(1209244009, 375);
namespace\__trap();
B931:
namespace\f48(1209244009, 381);
namespace\__trap();
B845:
namespace\f45(1209244009, 352);
namespace\__trap();
B844:
namespace\f45(1209244009, 340);
namespace\__trap();
B843:
namespace\f48(1209244009, 346);
namespace\__trap();
B842:
namespace\f45(1209244009, 281);
namespace\__trap();
B841:
namespace\f45(1209244009, 272);
namespace\__trap();
B840:
namespace\f48(1209244009, 275);
namespace\__trap();
B813:
namespace\f48(1209244009, 237);
namespace\__trap();
B781:
namespace\f45(1209244009, 214);
namespace\__trap();
B780:
namespace\f48(1209244009, 215);
namespace\__trap();
B645:
namespace\f48(1209244009, 179);
namespace\__trap();
B640:
namespace\f48(1209244009, 172);
namespace\__trap();
B617:
namespace\f48(1209244009, 149);
namespace\__trap();
B590:
namespace\f48(1209244009, 124);
namespace\__trap();
B527:
namespace\f45(1209244009, 76);
namespace\__trap();
B526:
namespace\f48(1209244009, 77);
namespace\__trap();
B525:
namespace\f48(1209244009, 89);
namespace\__trap();
B524:
namespace\f45(1209244009, 59);
namespace\__trap();
B523:
namespace\f48(1209244009, 51);
namespace\__trap();
B522:
namespace\f45(1209244009, 88);
namespace\__trap();
B344:
namespace\f48(1153468110, 222);
namespace\__trap();
B343:
namespace\f45(1153468110, 196);
namespace\__trap();
B342:
namespace\f45(1153468110, 50);
namespace\__trap();
B341:
namespace\f48(1153468110, 39);
namespace\__trap();
B340:
F2505::run(($l6 + 48) & 0xFFFFFFFF, $l33, $l28);
F2505::run(($l6 + 24) & 0xFFFFFFFF, $l34, $l25);
F2505::run($l6, (($l21 === 0)) ? 1299584 : $l24, $l21);
F501::run($l3, $l5, ($l2 & 1) ? 5 : 4, 3);
F501::run($l3, $l5, ((($l27 & 0xFFFFFFFF)) + 4294967039) & 0xFFFFFFFF, 5);
F501::run($l3, $l5, ((($l10 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF, 5);
F501::run($l3, $l5, ((($l35 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF, 4);
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B1143; }
$l8 = (namespace\__loadI328U(((((($l11 < 18)) ? $l11 : 18) + 1244712) & 0xFFFFFFFF)));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B1142; }
$t230 = namespace\__loadI328U((($l24 + $l8) & 0xFFFFFFFF));
F501::run($l3, $l5, $t230, 3);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
B1143:
$l23 = 0;
$l8 = 0;
$l17 = (namespace\__loadI32($l6 + 96));
$l14 = (namespace\__loadI64($l6 + 104));
$l0 = (namespace\__loadI32($l6));
$l1 = (namespace\__loadI64($l6 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l23))) { goto B1173; }
$l11 = (namespace\__loadI328U((($l9 + $l8) & 0xFFFFFFFF)));
$l18 = $l11;
if (((($l18 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B1172; }
namespace\f48(1209244009, 488);
namespace\__trap();
B1173:
if ((((namespace\__loadI64($l6 + 16)) === 0))) { goto B1184; }
namespace\f80($l0);
B1184:
if ((((namespace\__loadI64($l6 + 88)) === 0))) { goto B1190; }
namespace\f80($l24);
B1190:
if ((((namespace\__loadI64($l6 + 112)) === 0))) { goto B1196; }
namespace\f80($l17);
B1196:
if ((((namespace\__loadI64($l6 + 136)) === 0))) { goto B1202; }
namespace\f80($l9);
B1202:
$l11 = (namespace\__loadI32($l3 + 8));
$l23 = (namespace\__loadI64($l3));
$l9 = (namespace\__loadI32($l6 + 24));
$l27 = (namespace\__loadI64($l6 + 32));
$l20 = (namespace\__loadI32($l6 + 48));
$l21 = (namespace\__loadI64($l6 + 56));
$l18 = $l26;
$l24 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B1242; }
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) <= namespace\__s32(4294967295)))) { goto B1240; }
$l1 = $l8;
if (((($l1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B1241; }
namespace\f48(1209244009, 694);
namespace\__trap();
B1242:
if ((((namespace\__loadI64($l6 + 40)) === 0))) { goto B1256; }
namespace\f80($l9);
B1256:
if ((((namespace\__loadI64($l6 + 184)) === 0))) { goto B1262; }
namespace\f80($l13);
B1262:
namespace\__storeI32($l3 + 8, $l11);
namespace\__storeI64($l3, $l23);
if ((!((256 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B1231; }
$l11 = (namespace\__loadI3216U((($l20 + 512) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l6 + 64)) === 0))) { goto B1274; }
namespace\f80($l20);
B1274:
$l8 = (namespace\__loadI328U((($l19 + 256) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l6 + 208)) === 0))) { goto B1282; }
namespace\f80($l19);
B1282:
F501::run($l3, $l5, $l11, $l8);
goto B339;
B1241:
if ((($l11 >= 64))) { goto B1239; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B1238; }
$t269 = namespace\__loadI328U((($l19 + $l8) & 0xFFFFFFFF));
$l0 = ($l11 + $t269) & 0xFFFFFFFF;
$l23 = ((namespace\__loadI6416U((($l20 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << ($l11 & 63)) | $l23;
goto B1228;
B1240:
$l22 = ($l8 >> (16 & 31)) & 511;
if ((($l22 >= 259))) { goto B1237; }
$l0 = (namespace\__loadI328U((($l22 + 1236424) & 0xFFFFFFFF)));
$l17 = ($l0 + 257) & 0xFFFFFFFF;
$l1 = $l17;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B1236; }
if ((($l11 >= 64))) { goto B1235; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B1234; }
$l23 = ((namespace\__loadI6416U((($l20 + (($l17 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << ($l11 & 63)) | $l23;
$t277 = namespace\__loadI328U((($l19 + $l17) & 0xFFFFFFFF));
$l17 = ($l11 + $t277) & 0xFFFFFFFF;
if ((($l0 > 28))) { goto B1318; }
if ((((1 << ($l0 & 31)) & 0xFFFFFFFF) & 268435711)) { goto B1230; }
B1318:
$l11 = (($l0 + 4294967292) & 0xFFFFFFFF) >> (2 & 31);
if ((($l11 === 0))) { goto B1230; }
$t281 = namespace\__loadI3216U(((((((($l0 < 28)) ? $l0 : 28) << (1 & 31)) & 0xFFFFFFFF) + 1223464) & 0xFFFFFFFF));
$l0 = ($l22 - $t281) & 0xFFFFFFFF;
if ((($l0 > $l22))) { goto B1233; }
if ((($l17 >= 64))) { goto B1232; }
$l11 = ($l17 + $l11) & 0xFFFFFFFF;
$l23 = ($l0 << ($l17 & 63)) | $l23;
goto B1229;
B1239:
F47::run(1209244009, 692);
namespace\__trap();
B1238:
namespace\f48(1209244009, 705);
namespace\__trap();
B1237:
namespace\f48(1209244009, 556);
namespace\__trap();
B1236:
namespace\f48(1209244009, 572);
namespace\__trap();
B1235:
F47::run(1209244009, 570);
namespace\__trap();
B1234:
namespace\f48(1209244009, 582);
namespace\__trap();
B1233:
namespace\f45(1209244009, 600);
namespace\__trap();
B1232:
F47::run(1209244009, 598);
namespace\__trap();
B1231:
namespace\f48(1209244009, 741);
namespace\__trap();
B1230:
$l11 = $l17;
B1229:
if ((($l11 < 32))) { goto B1366; }
F722::run($l5, ($l23 & 0xFFFFFFFF));
$l11 = ($l11 + 4294967264) & 0xFFFFFFFF;
$l23 = (($l23 >> 32) & 4294967295);
B1366:
$l1 = (F2502::run($l8 & 65535));
$l14 = $l1 & 4294967295;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1225; }
if ((($l11 >= 64))) { goto B1224; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B1223; }
$l0 = ($l1 & 0xFFFFFFFF);
$l23 = ((namespace\__loadI6416U((($l9 + (($l0 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << ($l11 & 63)) | $l23;
$t290 = namespace\__loadI328U((($l13 + $l0) & 0xFFFFFFFF));
$l11 = ($l11 + $t290) & 0xFFFFFFFF;
$l1 = (($l1 >> 32) & 4294967295);
if (((((int)(($l1 === 0))) === 0))) { goto B1387; }
$l0 = $l11;
goto B1228;
B1387:
if ((($l11 >= 64))) { goto B1222; }
$l17 = ($l1 & 0xFFFFFFFF);
$l0 = ($l11 + $l17) & 0xFFFFFFFF;
$l23 = ((($l8 & (((4294967295 << ($l17 & 31)) & 0xFFFFFFFF) ^ 4294967295))) << ($l11 & 63)) | $l23;
B1228:
if ((($l0 >= 32))) { goto B1401; }
$l11 = $l0;
goto B1400;
B1401:
F722::run($l5, ($l23 & 0xFFFFFFFF));
$l11 = ($l0 + 4294967264) & 0xFFFFFFFF;
$l23 = (($l23 >> 32) & 4294967295);
B1400:
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l24 = ($l24 + 4) & 0xFFFFFFFF;
continue 1;
}
B1225:
namespace\f48(1209244009, 646);
namespace\__trap();
B1224:
F47::run(1209244009, 644);
namespace\__trap();
B1223:
namespace\f48(1209244009, 657);
namespace\__trap();
B1222:
F47::run(1209244009, 670);
namespace\__trap();
B1172:
if ((!(($l18 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B1428; }
$t295 = namespace\__loadI3216U((($l0 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t296 = namespace\__loadI328U((($l24 + $l11) & 0xFFFFFFFF));
F501::run($l3, $l5, $t295, $t296);
$t297 = ($l11 + 4294967280) & 0xFFFFFFFF;
if ($t297 === 0) { goto B1438; } elseif ($t297 === 1) { goto B1437; } elseif ($t297 === 2) { goto B1436; } else { goto B1434; }
B1438:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1442; }
$l11 = 2;
goto B1435;
B1442:
namespace\f48(1209244009, 503);
namespace\__trap();
B1437:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1451; }
$l11 = 3;
goto B1435;
B1451:
namespace\f48(1209244009, 515);
namespace\__trap();
B1436:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1169; }
$l11 = 7;
B1435:
$t301 = namespace\__loadI328U((($l17 + $l8) & 0xFFFFFFFF));
F501::run($l3, $l5, $t301, $l11);
B1434:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
B1428:
break;
}
namespace\f48(1209244009, 492);
namespace\__trap();
B1169:
namespace\f48(1209244009, 527);
namespace\__trap();
B1142:
namespace\f48(1209244009, 468);
namespace\__trap();
B339:
F322::run($l3, $l5);
namespace\__storeI64($l4 + 64, $l31);
namespace\__storeI64($l4 + 56, $l26);
namespace\__storeI32($l4 + 52, $l30);
namespace\__storeI32($l4 + 48, $l12);
goto B35;
B338:
namespace\__storeI32((namespace\f69($l17, 4, 2306936221)), $l11 & 255);
$l18 = 1;
B337:
$l23 = (\is_int($v64 = $l18 + $l23) ? $v64 : namespace\__add64($l18, $l23));
continue 1;
}
B35:
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
}
}
