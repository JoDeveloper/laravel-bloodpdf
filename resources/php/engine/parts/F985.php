<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F985 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l2 + 32) & 0xFFFFFFFF;
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$l5 = 0;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l4 === 0);
if ($t1) { break 2; }
if (($addr = $l1 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($t2 + $l5) & 0xFFFFFFFF, 56);
F986::run(($l2 + 8) & 0xFFFFFFFF);
$l7 = 0;
if (($addr = $l2 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t3;
if (($addr = $l1 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t4;
$l10 = ($l9) ? (($l8) ? 6 : 0) : (($l8) ? 4 : 2);
do {
$t5 = $l9;
if ($t5) { break 1; }
if (($addr = $l1 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
do {
$t7 = $l8;
if ($t7) { break 1; }
$l7 = ($l7) ? $l7 : 4294967295;
break 2;
} while (false);
$l7 = ($l7) ? ($l7 ^ 4294967295) : 0;
} while (false);
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t9;
if (($addr = $l1 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
$t11 = F280::run($l0, 80, 3650444213);
$l8 = $t11;
__storeI328($l8 + 72, $l10);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t12);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t13);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t14);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t15;
__storeI64($l3, 0);
__storeI64($l8 + 24, $l13);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t16;
__storeI64($l3 + 8, 0);
__storeI64($l8 + 32, $l13);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t17;
__storeI64($l3 + 16, 0);
__storeI64($l8 + 40, $l13);
__storeI64($l2 + 8, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 24, 0);
__storeI32($l8 + 68, $l6);
__storeI32($l8 + 64, $l12);
__storeI32($l8 + 60, $l9);
__storeI64($l8 + 52, $l11);
__storeI32($l8 + 48, $l7);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, (\is_int($v64 = $t18 + 1) ? $v64 : __add64($t18, 1)));
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
