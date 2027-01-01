<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2141 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 48) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 136, $l3);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 128, $l4);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 120, $t2);
do {
do {
do {
do {
do {
do {
$t3 = F887::run(($l2 + 120) & 0xFFFFFFFF, 1229936);
$t4 = $t3 & 1;
if ($t4) { break 1; }
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
__storeI64($l2 + 88, $l4);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 80, $t6);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 72, $t7);
$t8 = ($l4 <= 0);
if ($t8) { break 2; }
break 3;
} while (false);
do {
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$l5 = (\is_int($v64 = $l4 + -2) ? $v64 : __add64($l4, -2));
$t9 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
F67::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, 0, $l5);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 88, $t10);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 80, $t11);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 72, $t12);
$t13 = ($l3 < 1);
if ($t13) { break 6; }
break 5;
} while (false);
F45::run(1219215623, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = ($l4 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F73::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$t15 = ($l3 < 1);
if ($t15) { break 2; }
} while (false);
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 112, $t16);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 104, $t17);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 96, $t18);
F889::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t19;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
do {
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F64::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
$l1 = ((int)(($l4 === 1))) & ((int)(((\unpack('e', \pack('q', $l3))[1]) >= (0.0))));
__storeI64($l0 + 8, ($l1) ? $l3 : 0);
__storeI64($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
}
}
