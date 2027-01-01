<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2206 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 80, 0);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 56, 0);
F1895::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
do {
if (($addr = $l5 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
__storeI64($l5 + 152, $l6);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 144, $t3);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 136, $t4);
do {
$t5 = ($l6 > 0);
if ($t5) { break 1; }
$t6 = ($l6 !== -5764607523034234880);
if ($t6) { break 3; }
} while (false);
F73::run(($l5 + 136) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 152, $t7);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 144, $t8);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 136, $t9);
} while (false);
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 128, $t10);
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 120, $t11);
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 112, $t12);
F65::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 112) & 0xFFFFFFFF);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
__storeI64($l5 + 104, $l6);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 96, $t14);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 88, $t15);
do {
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 < 1);
if ($t17) { break 1; }
F64::run(($l5 + 112) & 0xFFFFFFFF);
} while (false);
F1744::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t18;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t19;
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
do {
$t21 = ($l6 < 1);
if ($t21) { break 1; }
F64::run(($l5 + 88) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l4);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
}
}
