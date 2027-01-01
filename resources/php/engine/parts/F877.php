<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F877 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 24) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 152, $l3);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 144, $l4);
if (($addr = $l2 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 140, $t2);
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI32($l2 + 136, $l1);
$l5 = 0;
do {
do {
$l6 = (int)(($l3 < -6917529027641081856));
$l4 = ($l6) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t4 = ($l4 !== 0);
if ($t4) { break 1; }
$l1 = 0;
$l6 = 1097352;
do {
$t5 = ($l3 < 1);
if ($t5) { break 1; }
F64::run(($l2 + 136) & 0xFFFFFFFF);
$l5 = 0;
} while (false);
$l3 = 0;
break 2;
} while (false);
F158::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 0);
__storeI32($l2 + 76, 0);
__storeI64($l2 + 88, (($l3 === 0)) ? 0 : -5764607523034234880);
__storeI32($l2 + 72, ($l6) ? (($l2 + 136) & 0xFFFFFFFF) : $l1);
__storeI64($l2 + 80, $l4);
do {
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
$t7 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
F521::run($l2, ($l2 + 72) & 0xFFFFFFFF, 0, $l3, 0, 3370878313);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
__storeI64($l2 + 96, $l5);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
__storeI64($l2 + 112, $l3);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t10;
__storeI64($l2 + 104, $l4);
__storeI64($l2 + 64, $l3);
__storeI64($l2 + 48, $l5);
__storeI64($l2 + 56, $l4);
do {
do {
$t11 = ($l3 > 0);
if ($t11) { break 1; }
$t12 = ($l3 !== -5764607523034234880);
if ($t12) { break 2; }
} while (false);
F73::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t13 = ($l3 < 1);
if ($t13) { break 1; }
F64::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F64::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
if (($addr = $l2 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t18;
if (($addr = $l2 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t19;
break 2;
} while (false);
F48::run(1685439156, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
