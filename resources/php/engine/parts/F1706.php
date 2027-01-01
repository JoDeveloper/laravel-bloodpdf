<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1706 {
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
$l3 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = ($l2 > 255);
if ($t0) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = (((int)(($l4 === 0))) === 0);
if ($t2) { break 2; }
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t3, $t4, $t5);
break 2;
} while (false);
$l5 = ($l3 + 128) & 0xFFFFFFFF;
F581::run(($l3 + 440) & 0xFFFFFFFF, $l1);
$l6 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l1 = ((__mul32((($l4 & 0xFFFFFFFF)), 112)) + 4294967184) & 0xFFFFFFFF;
$l7 = ($l3 + 336) & 0xFFFFFFFF;
$l8 = ($l3 + 16) & 0xFFFFFFFF;
if (($addr = $l3 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
if (($addr = $l3 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
if (($addr = $l3 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t9 = ($l6 === -1);
if ($t9) { break 1; }
$t10 = (($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t10) { break 2; }
F48::run(1855588059, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F600::run($l10, $l4, $l9);
break 3;
} while (false);
do {
$t11 = ($l9 !== 0);
if ($t11) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l4);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l10);
F583::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 3711176119);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t12;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
} while (false);
$l11 = ($l10 + $l1) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t15;
__copy($__bloodpdfEngineM, ($l3 + 329) & 0xFFFFFFFF, ($l11 + 1) & 0xFFFFFFFF, 111);
__storeI328($l11, 0);
do {
$t16 = ($l12 === 0);
if ($t16) { break 1; }
__copy($__bloodpdfEngineM, $l8, $l7, 104);
__storeI328($l3 + 8, 0);
__fill($__bloodpdfEngineM, $l5, 0, 72);
__storeI3216($l3 + 200, 0);
__storeI32($l3 + 120, $l2);
F1701::run($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l1 = ($l1 + 4294967184) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 464) & 0xFFFFFFFF;
}
}
