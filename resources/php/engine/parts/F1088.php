<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1088 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__fill($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, 0, 40);
F1105::run(($l2 + 8) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
do {
do {
if (($addr = $l2 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
if (($addr = $l2 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
__storeI32($l0 + 72, 0);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F64::run($l0);
} while (false);
__storeI64($l0 + 4, 0);
__storeI32($l0, 1097352);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
__storeI32($l0 + 76, (($l1 > 1)) ? $l1 : 1);
do {
if (($addr = $l0 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l0 + 48) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 64, $l3);
__storeI64($l0 + 56, $l4);
__storeI64($l0 + 48, $l5);
break 2;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
__storeI32($l0 + 72, $l1);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run($l0);
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l5);
$t13 = $l1;
if ($t13) { break 1; }
$t14 = (((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 0);
if ($t14) { break 1; }
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = $t15;
if ($t16) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = (((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t18) !== 0);
if ($t19) { break 1; }
__storeI32($l0 + 76, 1);
do {
if (($addr = $l0 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l0 + 48) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 52, 0);
__storeI32($l0 + 48, 1097352);
__storeI64($l0 + 60, 0);
__storeI32($l0 + 68, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
