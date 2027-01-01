<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F454 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
do {
$l8 = (\is_int($v64 = $l4 + $l2) ? $v64 : __add64($l4, $l2));
$t0 = ($l8 === 0);
if ($t0) { break 1; }
F78::run(($l5 + 8) & 0xFFFFFFFF, 0, 0, 0, 48, $l8, 0, 226903485);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
} while (false);
$l9 = ((($l5 + 56) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
__storeI64($l5 + 120, $l7);
__storeI64($l5 + 112, 0);
__storeI32($l5 + 108, 0);
__storeI32($l5 + 104, $l6);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === 0);
if ($t4) { break 4; }
$t5 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l2 = $t5;
__storeI64($l5 + 48, $l2);
$t6 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l5 + 40, $t6);
$t7 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l5 + 32, $t7);
do {
do {
$t8 = ($l2 > 0);
if ($t8) { break 1; }
$t9 = ($l2 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l5 + 32) & 0xFFFFFFFF);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t10;
} while (false);
if (($addr = $l5 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1577::run(($l5 + 104) & 0xFFFFFFFF, $l3, $t11, $t12, $t13, $l2);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l3 = ($l3 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t14;
__storeI64($l5 + 72, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 64, $t15);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 56, $t16);
do {
do {
$t17 = ($l7 > 0);
if ($t17) { break 1; }
$t18 = ($l7 !== -5764607523034234880);
if ($t18) { break 2; }
} while (false);
F73::run(($l5 + 56) & 0xFFFFFFFF);
} while (false);
$t19 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
__storeI64($l9 + 16, $t19);
$t20 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
__storeI64($l9 + 8, $t20);
$t21 = __loadI64((($l1 + 24) & 0xFFFFFFFF));
__storeI64($l9, $t21);
do {
do {
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t22;
$t23 = ($l7 > 0);
if ($t23) { break 1; }
$t24 = ($l7 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F73::run($l9);
} while (false);
$t25 = F74::run(($l5 + 104) & 0xFFFFFFFF, 48, 226903485);
__copy($__bloodpdfEngineM, $t25, ($l5 + 56) & 0xFFFFFFFF, 48);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t26);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t27);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t28);
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
}
}
