<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F937 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = F483::run($l1, $l2, 1247664);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
F666::run(($l4 + 72) & 0xFFFFFFFF, $l1, $l2, 1232176);
if (($addr = $l4 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 120, $t4);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 112, $t5);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 104, $t6);
F65::run($l4, ($l4 + 104) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
__storeI64($l4 + 64, $l5);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
__storeI64($l4 + 56, $l6);
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t9;
__storeI32($l4 + 52, $l2);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
__storeI32($l4 + 48, $l1);
do {
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
$t13 = (((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6) === 0))) === 0);
if ($t13) { break 2; }
$t14 = ($l5 < 1);
if ($t14) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
__storeI64($l4 + 40, $l5);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 32, $t16);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 24, $t17);
do {
do {
$t18 = ($l5 > 0);
if ($t18) { break 1; }
$t19 = ($l5 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F73::run(($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t20;
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t21;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t23;
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, $l2);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
