<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F185 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < (100 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
do {
$t1 = (($l1 ^ \PHP_INT_MIN) < (10000000000000000 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
__storeI64($l2 + 116, 3472328296227680304);
__storeI32($l2 + 124, 808464432);
$l3 = __divu64($l1, 100000000);
$l4 = ((__add64(((\is_int($v64 = $l3 * 4194967296) ? $v64 : __mul64($l3, 4194967296))), $l1)) & 0xFFFFFFFF);
$l5 = __divu($l4, 10000);
$l6 = ((__mul32((((($l5 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 108, ((((($l6 << (8 & 31)) & 0xFFFFFFFF) + (__mul32(((((($l6 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l1 = __divu64($l1, 10000000000000000);
$l7 = ((__add64(((\is_int($v64 = $l1 * 4194967296) ? $v64 : __mul64($l1, 4194967296))), $l3)) & 0xFFFFFFFF);
$l6 = __divu($l7, 10000);
$l8 = ((__mul32((((($l6 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l6 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 100, ((((($l8 << (8 & 31)) & 0xFFFFFFFF) + (__mul32(((((($l8 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l5 = ((__mul32($l5, 4294957296)) + $l4) & 0xFFFFFFFF;
$l5 = ((__mul32((((($l5 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 112, ((((($l5 << (8 & 31)) & 0xFFFFFFFF) + (__mul32(((((($l5 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l5 = ((__mul32($l6, 4294957296)) + $l7) & 0xFFFFFFFF;
$l5 = ((__mul32((((($l5 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 104, ((((($l5 << (8 & 31)) & 0xFFFFFFFF) + (__mul32(((((($l5 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l5 = ($l1 & 0xFFFFFFFF);
$l5 = ((__mul32((((($l5 * 5243) & 0xFFFFFFFF)) >> (19 & 31)), 4288413697)) + (($l5 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ((((($l5 << (8 & 31)) & 0xFFFFFFFF) + (__mul32(((((($l5 * 103) & 0xFFFFFFFF)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF;
__storeI32($l2 + 96, $l5);
$l5 = (__ctz32((($l5 & 4278190079) ^ 825241648))) >> (3 & 31);
F642::run(($l2 + 8) & 0xFFFFFFFF, ((($l2 + 96) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF, ((20 - $l5) & 0xFFFFFFFF), 2911014497);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
__storeI64($l2 + 88, $l1);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
__storeI64($l2 + 80, $l3);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI32($l2 + 76, $l6);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
__storeI32($l2 + 72, $l5);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t7) !== 0)));
if ($t8) { break 2; }
$t9 = !__ltu64($l1, -6917529027641081856);
if ($t9) { break 2; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l5);
break 4;
} while (false);
__storeI64($l2 + 80, 0);
$t10 = F2616::run($l1);
$l3 = $t10;
do {
do {
$t11 = (($l1 ^ \PHP_INT_MIN) < (100000000 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
F2617::run(($l2 + 56) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 80, $t12);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t13;
break 2;
} while (false);
$t14 = F2151::run(($l1 & 0xFFFFFFFF));
$l1 = __shru64($t14, ((\is_int($v64 = $l3 * 56) ? $v64 : __mul64($l3, 56))));
} while (false);
__storeI64($l2 + 72, $l1);
$t15 = !(($l3 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN));
if ($t15) { break 4; }
F642::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, $l3, 2911014497);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t16;
__storeI64($l2 + 112, $l1);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
__storeI64($l2 + 104, $l3);
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t18;
__storeI32($l2 + 100, $l6);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t19;
__storeI32($l2 + 96, $l5);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t21) !== 0)));
if ($t22) { break 1; }
$t23 = __ltu64(-6917529027641081857, $l1);
if ($t23) { break 1; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l5);
break 4;
} while (false);
$l6 = (int)(($l1 < -6917529027641081856));
F469::run($l0, ($l6) ? (($l2 + 96) & 0xFFFFFFFF) : $l5, ($l6) ? (((($l1 >> 56) & 255)) & 31) : $l3, 2911014497);
$t24 = ($l1 < 1);
if ($t24) { break 3; }
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 < 1);
if ($t26) { break 3; }
F64::run(($l2 + 96) & 0xFFFFFFFF);
break 3;
} while (false);
$l6 = (int)(($l1 < -6917529027641081856));
F469::run($l0, ($l6) ? (($l2 + 72) & 0xFFFFFFFF) : $l5, ($l6) ? (((($l1 >> 56) & 255)) & 31) : $l3, 2911014497);
$t27 = ($l1 < 1);
if ($t27) { break 2; }
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 < 1);
if ($t29) { break 2; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
$l5 = (int)((($l1 ^ \PHP_INT_MIN) < (10 ^ \PHP_INT_MIN)));
F469::run($l0, ((((($l1 << (1 & 63)) | $l5) & 0xFFFFFFFF)) + 1087407) & 0xFFFFFFFF, ($l5) ? 1 : 2, 2286894327);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1455507248, 72);
throw new \RuntimeException('wasm trap: unreachable');
}
}
