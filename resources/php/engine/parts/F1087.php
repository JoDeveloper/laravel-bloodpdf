<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1087 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
$t4 = ($t3 === 0);
if ($t4) { break 1; }
if (($addr = $l2 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
__storeI32($l0 + 80, 0);
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F64::run(($l0 + 24) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 28, 0);
__storeI32($l0 + 24, 1097352);
__storeI64($l0 + 36, 0);
__storeI32($l0 + 44, 0);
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
__storeI32($l0 + 80, $l1);
$l6 = (($l3 >> 56) & 255);
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l0 + 24) & 0xFFFFFFFF);
} while (false);
$l7 = (int)(($l3 < -6917529027641081856));
$l6 = $l6 & 31;
__storeI64($l0 + 40, $l3);
__storeI64($l0 + 32, $l4);
__storeI64($l0 + 24, $l5);
do {
if (($addr = $l0 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F64::run(($l0 + 48) & 0xFFFFFFFF);
} while (false);
$l3 = ($l7) ? $l6 : $l4;
__storeI64($l0 + 52, 0);
__storeI32($l0 + 48, 1097352);
__storeI64($l0 + 60, 0);
__storeI32($l0 + 68, 0);
do {
do {
do {
$t15 = $l1;
if ($t15) { break 1; }
$t16 = ($l3 === 0);
if ($t16) { break 2; }
} while (false);
if (($addr = $l0 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
$t18 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < __s32(1));
if ($t18) { break 2; }
$t19 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) <= ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7));
if ($t19) { break 2; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = (($l3 | ((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t21)) !== 0);
if ($t22) { break 2; }
__storeI32($l0 + 76, ($l1 - $l7) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI32($l0 + 76, 1);
break 2;
} while (false);
__storeI32($l0 + 76, 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
