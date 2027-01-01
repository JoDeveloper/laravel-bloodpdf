<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1731 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ((\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1))) & 63;
$l4 = __sub64(((((56 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? 120 : 56), $l4);
F97::run(($l3 + 72) & 0xFFFFFFFF, __add64(((\is_int($v64 = $l2 + $l4) ? $v64 : __add64($l2, $l4))), 9));
F212::run(($l3 + 72) & 0xFFFFFFFF, $l1, $l2);
$l1 = 128;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F99::run(($l3 + 72) & 0xFFFFFFFF, $l1);
$t0 = ($l4 === 0);
if ($t0) { break 2; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l1 = 0;
continue 1;
}
} while (false);
$l2 = $l2 << (3 & 63);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l4 === 64);
if ($t1) { break 2; }
F99::run(($l3 + 72) & 0xFFFFFFFF, ((__shru64($l2, $l4)) & 0xFFFFFFFF));
$l4 = (\is_int($v64 = $l4 + 8) ? $v64 : __add64($l4, 8));
continue 1;
}
} while (false);
if (($addr = $l3 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 64);
$l7 = (($l6 === 0)) ? 1298688 : $l5;
$l8 = (\is_int($v64 = $l6 + 2) ? $v64 : __add64($l6, 2));
$l9 = (\is_int($v64 = $l6 + 3) ? $v64 : __add64($l6, 3));
$l10 = 1732584193;
$l11 = 4023233417;
$l12 = 2562383102;
$l13 = 271733878;
$l14 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = !(($l14 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t4) { break 5; }
$l2 = (($l9 >> 2) & 4611686018427387903);
$l15 = (($l8 >> 2) & 4611686018427387903);
$l1 = 0;
$l4 = -64;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t5 = ($l4 !== 0);
if ($t5) { break 1; }
$l16 = 0;
$l4 = 0;
$l15 = 5;
$l2 = 1;
$l17 = 0;
$l18 = $l10;
$l19 = $l11;
$l1 = $l12;
$l20 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = $l20;
$l20 = $l1;
$l1 = $l19;
$t6 = ($l4 === 64);
if ($t6) { break 2; }
do {
do {
$t7 = ((15 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l19 = (($l20 ^ $l21) & $l1) ^ $l21;
$l22 = $l4;
break 2;
} while (false);
do {
$t8 = ((31 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l22 = $l2 & 15;
$l19 = (($l1 ^ $l20) & $l21) ^ $l20;
break 2;
} while (false);
do {
$t9 = ((47 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$l22 = $l15 & 15;
$l19 = ($l20 ^ $l1) ^ $l21;
break 2;
} while (false);
$l22 = $l17 & 15;
$l19 = ($l1 | ($l21 ^ 4294967295)) ^ $l20;
} while (false);
$t10 = __loadI32((($l16 + 1223968) & 0xFFFFFFFF));
$t11 = __loadI32((((($l3 + 8) & 0xFFFFFFFF) + (((($l22 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t12 = __loadI32((($l16 + 1224224) & 0xFFFFFFFF));
$l19 = ((__rotl32((((((($l19 + $l18) & 0xFFFFFFFF) + $t10) & 0xFFFFFFFF) + $t11) & 0xFFFFFFFF), $t12)) + $l1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l2 = (\is_int($v64 = $l2 + 5) ? $v64 : __add64($l2, 5));
$l15 = (\is_int($v64 = $l15 + 3) ? $v64 : __add64($l15, 3));
$l17 = (\is_int($v64 = $l17 + 7) ? $v64 : __add64($l17, 7));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l18 = $l21;
continue 1;
}
} while (false);
$l7 = ($l7 + 64) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -64) ? $v64 : __add64($l8, -64));
$l9 = (\is_int($v64 = $l9 + -64) ? $v64 : __add64($l9, -64));
$l14 = (\is_int($v64 = $l14 + 64) ? $v64 : __add64($l14, 64));
$l13 = ($l21 + $l13) & 0xFFFFFFFF;
$l12 = ($l20 + $l12) & 0xFFFFFFFF;
$l11 = ($l1 + $l11) & 0xFFFFFFFF;
$l10 = ($l18 + $l10) & 0xFFFFFFFF;
continue 3;
} while (false);
do {
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$t14 = ($l15 === 0);
if ($t14) { break 4; }
$l17 = (\is_int($v64 = $l14 + $l4) ? $v64 : __add64($l14, $l4));
$t15 = !__ltu64(((\is_int($v64 = $l17 + 66) ? $v64 : __add64($l17, 66))), $l6);
if ($t15) { break 5; }
$t16 = !__ltu64(((\is_int($v64 = $l17 + 67) ? $v64 : __add64($l17, 67))), $l6);
if ($t16) { break 6; }
$t17 = __loadI32((($l7 + $l1) & 0xFFFFFFFF));
__storeI32((((($l3 + 8) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF), $t17);
$l4 = (\is_int($v64 = $l4 + 4) ? $v64 : __add64($l4, 4));
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
F48::run(724064141, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(724064141, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(724064141, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(724064141, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 === 0);
if ($t19) { break 1; }
F85::run($l5);
} while (false);
__storeI64($l0 + 8, (((($l13 << (32 & 63)) | (($l12 & 4278190080))) | (($l12 & 16711680))) | (($l12 & 65280))) | (($l12 & 255)));
__storeI64($l0, (((($l11 << (32 & 63)) | (($l10 & 4278190080))) | (($l10 & 16711680))) | (($l10 & 65280))) | (($l10 & 255)));
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
