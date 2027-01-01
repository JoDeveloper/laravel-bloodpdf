<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2696 {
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
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (__add64(((\is_int($v64 = $l1 * 631305) ? $v64 : __mul64($l1, 631305))), -261663)) >> (21 & 63);
$l4 = (((586 - (((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF;
$t0 = __loadI64((($l4 + 1266632) & 0xFFFFFFFF));
$l5 = __add64($t0, (((int)(__ltu64(((\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1))), -56)))));
$l1 = __add64((__shru64(((\is_int($v64 = $l3 * 31812785) ? $v64 : __mul64($l3, 31812785))), 19)), $l1);
$l6 = 9007199254740993 << ($l1 & 63);
F20::run(($l2 + 80) & 0xFFFFFFFF, $l5, 0, $l6, 0);
$t1 = __loadI64((($l4 + 1266624) & 0xFFFFFFFF));
$l7 = $t1;
F20::run(($l2 + 112) & 0xFFFFFFFF, $l7, 0, $l6, 0);
$l6 = 18014398509481983 << ($l1 & 63);
F20::run(($l2 + 64) & 0xFFFFFFFF, $l5, 0, $l6, 0);
F20::run(($l2 + 96) & 0xFFFFFFFF, $l7, 0, $l6, 0);
do {
do {
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = __add64((((int)(__ltu64(($t2 ^ -1), $t3)))), $t4);
$l8 = __divu64($l6, 10);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (\is_int($v64 = $l9 + $t6) ? $v64 : __add64($l9, $t6));
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = __add64((((int)((($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))))), $t7);
$l9 = __add64(((($l9 >> 1) & 9223372036854775807)), (((int)(((($l9 & 1) | $l10) !== 0)))));
$t8 = __ltu64(((\is_int($v64 = $l8 * 10) ? $v64 : __mul64($l8, 10))), $l9);
if ($t8) { break 1; }
F2698::run(($l2 + 48) & 0xFFFFFFFF, $l8, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
break 2;
} while (false);
$l1 = 9007199254740992 << (($l1 & 63) & 63);
F20::run(($l2 + 16) & 0xFFFFFFFF, $l5, 0, $l1, 0);
F20::run($l2, $l7, 0, $l1, 0);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (\is_int($v64 = $l5 + $t12) ? $v64 : __add64($l5, $t12));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = __add64((((int)((($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))))), $t13);
$l1 = __add64($l5, (((((int)(__ltu64((PHP_INT_MIN), $l1))) | (((int)(($l1 === (PHP_INT_MIN)))) & (($l5 & 0xFFFFFFFF))))) & 1));
$l1 = ((($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l9;
F2698::run(($l2 + 32) & 0xFFFFFFFF, ((($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l1 : $l6, $l3);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
} while (false);
__storeI64($l0, $l1);
__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
