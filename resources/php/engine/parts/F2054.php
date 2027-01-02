<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2054 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l9 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__zero24($l9 + 120);
namespace\__storeI64($l9 + 96, 0);
namespace\__storeI64($l9 + 104, 0);
namespace\__storeI64($l9 + 112, 0);
namespace\__storeI64($l9 + 88, 0);
$l10 = (((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : 1;
$l11 = ($l1 + 2496) & 0xFFFFFFFF;
$l12 = ($l4 & 0xFFFFFFFF);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l3))) { goto B31; }
$l13 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l14 = (namespace\__loadI32((($l2 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) > namespace\__s32(4294967294)))) { goto B39; }
namespace\f128(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 1;
B39:
if (($addr = $l1 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $l14;
if ((!(($l15 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B32; }
$l5 = $l13;
if (($addr = $l1 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = ((namespace\__loadI328U((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { goto B54; } elseif ($t7 === 1) { goto B55; } else { continue 1; }
B55:
namespace\f128(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 1;
B54:
F906::run(($l9 + 8) & 0xFFFFFFFF, $l11, $l14);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l9 + 80, $l5);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l9 + 72, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l9 + 64, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l16 = (F1351::run(($l9 + 64) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B79; }
namespace\f64(($l9 + 64) & 0xFFFFFFFF);
B79:
$l5 = $l13;
if (($l16 & 1)) { continue 1; }
$l16 = 0;
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l15 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B88; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B88:
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l16 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B33; }
$l5 = $l13;
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l16 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l17 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l16 === 20))) { continue 1; }
$l5 = $l13;
if (($addr = $l17 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 6) === 2))) { continue 1; }
if ((($l16 === 14))) { goto B116; }
namespace\f128(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 1;
B116:
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 === 0))) { goto B123; }
$t28 = namespace\__loadI32($l9 + 96);
$t29 = namespace\__loadI32($l6);
$t30 = namespace\__loadI64($l6 + 8);
F2055::run($l1, $t28, $l5, $l4, $t29, $t30, ($l9 + 88) & 0xFFFFFFFF, $l7, $l8, ($l9 + 120) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 104, 0);
B123:
$l18 = (F2056::run($l11, $l14, 1231440));
$l19 = 1;
$l5 = (F2057::run($l11, $l14, 1231296));
if (((($l5 & 255) !== 1))) { goto B138; }
$l19 = $l10;
$l5 = (($l5 >> 32) & 4294967295);
if ((($l5 === 0))) { goto B138; }
$l19 = ((namespace\__s32((($l5 & 0xFFFFFFFF))) > namespace\__s32(0))) ? $l5 : 1;
B138:
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l15 = ((($l5 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l5;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l16 = ($l21 + (((($l5 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l5))) { goto B164; }
if (((namespace\__loadI3216U($l16)))) { goto B163; }
$l15 = $l5;
B164:
$l5 = (\is_int($v64 = 16384 - $l15) ? $v64 : namespace\__sub64(16384, $l15));
$l22 = (((16383 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? 1 : (((($l18 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l18 : $l5);
$l23 = ((($l15 ^ \PHP_INT_MIN) < (16383 ^ \PHP_INT_MIN))) ? $l15 : 16383;
$l18 = (\is_int($v64 = $l22 + $l23) ? $v64 : namespace\__add64($l22, $l23));
if (((($l19 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B176; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B179; }
F1047::run($l6, (\is_int($v64 = $l18 - $l20) ? $v64 : namespace\__sub64($l18, $l20)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (namespace\__loadI64($l6 + 8));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B183; }
namespace\__storeI3216((namespace\f69($l6, 2, 1133354655)), 0);
continue 1;
}
B183:
$l21 = (namespace\__loadI32($l6));
B179:
$l5 = (\is_int($v64 = $l20 - $l23) ? $v64 : namespace\__sub64($l20, $l23));
$l15 = ((($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l16 = ($l21 + (((($l23 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = ((((($l19 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l19 : 65535) & 0xFFFFFFFF);
$l21 = $l24 & 65535;
$l5 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B176; }
if ((($l15 === 0))) { goto B160; }
if ((((namespace\__loadI3216U($l16)) >= $l21))) { goto B210; }
namespace\__storeI3216($l16, $l24);
B210:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l16 = ($l16 + 2) & 0xFFFFFFFF;
continue 1;
}
B176:
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((!(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B222; }
namespace\__storeI64($l7, $l18);
B222:
namespace\__storeI6416($l9 + 56, $l22);
namespace\__storeI6432($l9 + 40, $l23);
namespace\__storeI32($l9 + 36, $l14);
namespace\__storeI328($l9 + 61, 0);
namespace\__storeI32($l9 + 44, $l12);
namespace\__storeI64($l9 + 48, 0);
if (($addr = $l17 + 3082) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI328($l9 + 60, (\ord($__bloodpdfEngineM[$addr])));
namespace\__storeI6416($l9 + 58, ((($l19 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l19 : 65535);
F1925::run(($l9 + 120) & 0xFFFFFFFF, ($l9 + 36) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 88, $l18);
$l5 = $l13;
continue 2;
B163:
$l16 = ($l16 + 2) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B160:
break;
}
namespace\f48(566677327, 267);
namespace\__trap();
B33:
namespace\f48(566677327, 75);
namespace\__trap();
B32:
namespace\f48(566677327, 26);
namespace\__trap();
B31:
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 === 0))) { goto B262; }
$l14 = (namespace\__loadI32($l9 + 96));
$t57 = namespace\__loadI32($l6);
$t58 = namespace\__loadI64($l6 + 8);
F2055::run($l1, $l14, $l5, $l4, $t57, $t58, ($l9 + 88) & 0xFFFFFFFF, $l7, $l8, ($l9 + 120) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l9 + 112)) === 0))) === 0))) { goto B261; }
goto B260;
B262:
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B260; }
$l14 = (namespace\__loadI32($l9 + 96));
B261:
namespace\f80($l14);
B260:
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B293; }
$l1 = (namespace\__loadI3216U($l14));
if ((($l1 === 0))) { goto B298; }
namespace\__storeI3216($l14, ($l1 + 4294967295) & 0xFFFFFFFF);
B298:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l14 = ($l14 + 2) & 0xFFFFFFFF;
continue 1;
}
B293:
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l9 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$__bloodpdfEngineG0 = ($l9 + 144) & 0xFFFFFFFF;
}
}
