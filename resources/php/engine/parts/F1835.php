<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1835 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 1984) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$l5 = (\is_int($v64 = $l4 - $l2) ? $v64 : __sub64($l4, $l2));
$t1 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l6 = 0;
$l7 = 0;
do {
$t2 = ($l5 === 0);
if ($t2) { break 1; }
F78::run(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 624, $l5, 0, 406923017);
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
} while (false);
__storeI64($l3 + 1976, $l6);
__storeI64($l3 + 1968, 0);
__storeI32($l3 + 1964, 0);
__storeI32($l3 + 1960, $l7);
$l7 = ($l3 + 64) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
F1963::run(($l3 + 56) & 0xFFFFFFFF, $l1);
do {
if (($addr = $l3 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 1336) & 0xFFFFFFFF, $l7, 624);
F60::run(($l3 + 1960) & 0xFFFFFFFF, ($l3 + 1336) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
continue 1;
}
} while (false);
$l2 = 0;
$l1 = 0;
do {
if (($addr = $l3 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
$t10 = ($l4 === 0);
if ($t10) { break 1; }
F78::run(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 624, $l4, 0, 406923017);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t11;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t12;
} while (false);
__storeI64($l3 + 1328, $l2);
__storeI64($l3 + 1320, 0);
__storeI32($l3 + 1316, 0);
__storeI32($l3 + 1312, $l1);
$l1 = ($l3 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l4 === 0);
if ($t13) { break 3; }
F1963::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 1960) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = $t14;
if ($t15) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 688) & 0xFFFFFFFF, $l1, 624);
F60::run(($l3 + 1312) & 0xFFFFFFFF, ($l3 + 688) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
continue 1;
}
} while (false);
F45::run(203461508, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 1960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t17, 0, $t18);
if (($addr = $l3 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t19);
if (($addr = $l3 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t20);
if (($addr = $l3 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t21);
$__bloodpdfEngineG0 = ($l3 + 1984) & 0xFFFFFFFF;
}
}
