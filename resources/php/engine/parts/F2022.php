<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2022 {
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
$l9 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__zero24($l9 + 120);
namespace\__storeI64($l9 + 96, 0);
namespace\__storeI64($l9 + 104, 0);
namespace\__storeI64($l9 + 112, 0);
namespace\__storeI64($l9 + 88, 0);
$l10 = (((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : 1;
$l11 = ($l1 + 1472) & 0xFFFFFFFF;
$l12 = ($l4 & 0xFFFFFFFF);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l3))) { goto B30; }
$l13 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l14 = (namespace\__loadI32((($l2 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) > namespace\__s32(4294967294)))) { goto B40; }
namespace\f134(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 1;
B40:
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $l14;
if ((!(($l15 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B31; }
$l5 = $l13;
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = ((namespace\__loadI328U((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { goto B55; } elseif ($t7 === 1) { goto B56; } else { continue 1; }
B56:
namespace\f134(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 1;
B55:
F869::run(($l9 + 8) & 0xFFFFFFFF, $l11, $l14);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l9 + 80, $l5);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l9 + 72, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l9 + 64, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l16 = (F1353::run(($l9 + 64) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B80; }
namespace\f64(($l9 + 64) & 0xFFFFFFFF);
B80:
$l5 = $l13;
if (($l16 & 1)) { continue 1; }
$l16 = 0;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l15 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B89; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B89:
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l16 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B32; }
$l5 = $l13;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l17 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l16 === 20))) { continue 1; }
$l5 = $l13;
if (($addr = $l17 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 6) === 2))) { continue 1; }
if ((($l16 === 14))) { goto B117; }
namespace\f134(($l9 + 96) & 0xFFFFFFFF, $l14);
$l5 = $l13;
continue 1;
B117:
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 === 0))) { goto B124; }
$t28 = namespace\__loadI32($l9 + 96);
$t29 = namespace\__loadI32($l6);
$t30 = namespace\__loadI64($l6 + 8);
F2023::run($l1, $t28, $l5, $l4, $t29, $t30, ($l9 + 88) & 0xFFFFFFFF, $l7, $l8, ($l9 + 120) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 104, 0);
B124:
$l18 = (F2024::run($l11, $l14, 1248936));
$l19 = 1;
$l5 = (F2025::run($l11, $l14, 1248528));
if (((($l5 & 255) !== 1))) { goto B139; }
$l19 = $l10;
if (((($l5 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN)))) { goto B139; }
$l5 = (($l5 >> 32) & 4294967295);
$l19 = ((namespace\__s32((($l5 & 0xFFFFFFFF))) > namespace\__s32(0))) ? $l5 : 1;
B139:
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l20 = ((($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l5;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l16 = ($l21 + (((($l5 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l5))) { goto B165; }
if (((namespace\__loadI3216U($l16)))) { goto B164; }
$l20 = $l5;
B165:
$l22 = (\is_int($v64 = $l20 + $l18) ? $v64 : namespace\__add64($l20, $l18));
$l16 = (int)((($l22 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
if (((($l19 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B176; }
if (($l16)) { goto B161; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B181; }
F1006::run($l6, (\is_int($v64 = $l22 - $l15) ? $v64 : namespace\__sub64($l22, $l15)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = (namespace\__loadI64($l6 + 8));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B185; }
namespace\__storeI3216((namespace\f74($l6, 2, 1133354655)), 0);
continue 1;
}
B185:
$l21 = (namespace\__loadI32($l6));
B181:
$l5 = (\is_int($v64 = $l15 - $l20) ? $v64 : namespace\__sub64($l15, $l20));
$l15 = ((($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l16 = ($l21 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l23 = ((((($l19 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l19 : 65535) & 0xFFFFFFFF);
$l21 = $l23 & 65535;
$l5 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B175; }
if ((($l15 === 0))) { goto B34; }
if ((((namespace\__loadI3216U($l16)) >= $l21))) { goto B212; }
namespace\__storeI3216($l16, $l23);
B212:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l16 = ($l16 + 2) & 0xFFFFFFFF;
continue 1;
}
B176:
if (($l16)) { goto B33; }
B175:
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((!(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B227; }
namespace\__storeI64($l7, $l22);
B227:
namespace\__storeI6416($l9 + 56, $l18);
namespace\__storeI6432($l9 + 40, $l20);
namespace\__storeI32($l9 + 36, $l14);
namespace\__storeI328($l9 + 61, 0);
namespace\__storeI32($l9 + 44, $l12);
namespace\__storeI64($l9 + 48, 0);
if (($addr = $l17 + 3058) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI328($l9 + 60, (\ord($__bloodpdfEngineM[$addr])));
namespace\__storeI6416($l9 + 58, ((($l19 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l19 : 65535);
F1905::run(($l9 + 120) & 0xFFFFFFFF, ($l9 + 36) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 88, $l22);
$l5 = $l13;
continue 2;
B164:
$l16 = ($l16 + 2) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B161:
break;
}
namespace\f45(566677327, 193);
namespace\__trap();
B34:
namespace\f48(566677327, 237);
namespace\__trap();
B33:
namespace\f45(566677327, 253);
namespace\__trap();
B32:
namespace\f48(566677327, 75);
namespace\__trap();
B31:
namespace\f48(566677327, 26);
namespace\__trap();
B30:
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 === 0))) { goto B273; }
$l14 = (namespace\__loadI32($l9 + 96));
$t59 = namespace\__loadI32($l6);
$t60 = namespace\__loadI64($l6 + 8);
F2023::run($l1, $l14, $l5, $l4, $t59, $t60, ($l9 + 88) & 0xFFFFFFFF, $l7, $l8, ($l9 + 120) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l9 + 112)) === 0))) === 0))) { goto B272; }
goto B271;
B273:
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B271; }
$l14 = (namespace\__loadI32($l9 + 96));
B272:
namespace\f85($l14);
B271:
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B304; }
$l1 = (namespace\__loadI3216U($l14));
if ((($l1 === 0))) { goto B309; }
namespace\__storeI3216($l14, ($l1 + 4294967295) & 0xFFFFFFFF);
B309:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l14 = ($l14 + 2) & 0xFFFFFFFF;
continue 1;
}
B304:
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l9 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$__bloodpdfEngineG0 = ($l9 + 144) & 0xFFFFFFFF;
}
}
