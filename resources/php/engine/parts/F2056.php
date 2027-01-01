<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2056 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 48) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 184, $l3);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 176, $l4);
if (($addr = $l2 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 172, $t2);
if (($addr = $l2 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI32($l2 + 168, $l1);
$l5 = 0;
do {
do {
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t4 = ($l4 !== 0);
if ($t4) { break 1; }
$t5 = ($l3 < 1);
if ($t5) { break 2; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
break 2;
} while (false);
F1885::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF, 0);
if (($addr = $l2 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 === 1);
if ($t7) { break 2; }
$l5 = 0;
$t8 = ($l3 < 1);
if ($t8) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
break 2;
} while (false);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
__storeI32($l2 + 76, 0);
__storeI64($l2 + 88, (($l3 === 0)) ? 0 : -5764607523034234880);
__storeI32($l2 + 72, (($l3 < -6917529027641081856)) ? (($l2 + 168) & 0xFFFFFFFF) : $l1);
__storeI64($l2 + 80, $l4);
do {
$t11 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
F48::run(742123190, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F521::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, $l5, $l4, 1, 1484246381);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 112, $t12);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 104, $t13);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 96, $t14);
F65::run($l2, ($l2 + 96) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t15;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t16;
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t18;
do {
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 < 1);
if ($t20) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 124, $l7);
__storeI32($l2 + 120, $l1);
__storeI64($l2 + 136, $l3);
__storeI64($l2 + 128, $l5);
do {
do {
$l7 = (int)(($l3 < -6917529027641081856));
$l4 = ($l7) ? (((($l3 >> 56) & 255)) & 31) : $l5;
$t21 = ($l4 !== 1);
if ($t21) { break 1; }
$t22 = __loadI328U((($l7) ? (($l2 + 120) & 0xFFFFFFFF) : $l1));
$t23 = ($t22 !== 37);
if ($t23) { break 1; }
do {
$t24 = ($l3 < 1);
if ($t24) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
$l6 = __fdiv($l6, (100.0));
break 2;
} while (false);
do {
$t25 = ($l3 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
$l3 = 0;
$t26 = (((int)(($l4 === 0))) === 0);
if ($t26) { break 2; }
} while (false);
$t27 = F372::run($l6, 0.0, 1.0);
$l3 = \unpack('q', \pack('e', $t27))[1];
$l5 = 1;
} while (false);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 192) & 0xFFFFFFFF;
}
}
