<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2685 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 72, 0);
__storeI64($l6 + 64, 0);
__storeI64($l6 + 56, 0);
$l1 = ((($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN))) ? $l1 : 8;
F868::run(($l6 + 56) & 0xFFFFFFFF, $l1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
__storeI64($l6 + 48, $l7);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 40, $t2);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 32, $t3);
do {
do {
$t4 = ($l7 > 0);
if ($t4) { break 1; }
$t5 = ($l7 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F73::run(($l6 + 32) & 0xFFFFFFFF);
} while (false);
$t6 = F74::run(($l6 + 56) & 0xFFFFFFFF, 24, 3084062311);
$l8 = $t6;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t7);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t8);
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t9);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 24, $t10);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t11);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t12);
$t13 = F74::run($l5, 56, 3084062311);
$l0 = $t13;
__storeI328($l0, 5);
__storeI64($l0 + 48, $l4);
__storeI64($l0 + 40, $l3);
__storeI32($l0 + 32, $l2);
if (($addr = $l6 + 1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1, $t14);
if (($addr = $l6 + 9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 9, $t15);
if (($addr = $l6 + 17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 17, $t16);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t17);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
