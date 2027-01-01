<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2021 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F666::run(($l3 + 208) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
do {
if (($addr = $l3 + 208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 200, $t2);
if (($addr = $l3 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 192, $t3);
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 184, $t4);
F65::run(($l3 + 64) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
if (($addr = $l3 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
if (($addr = $l3 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t8;
do {
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 164, $l1);
__storeI32($l3 + 160, $l2);
__storeI64($l3 + 176, $l4);
__storeI64($l3 + 168, $l5);
$l6 = 0;
do {
$l7 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$t11 = ($l7 !== 0);
if ($t11) { break 1; }
$t12 = ($l4 < 1);
if ($t12) { break 3; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
$t13 = F66::run(($l3 + 160) & 0xFFFFFFFF, 1233312);
$l0 = $t13;
$t14 = $l0 & 1;
if ($t14) { break 1; }
$t15 = F66::run(($l3 + 160) & 0xFFFFFFFF, 1235736);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 2; }
} while (false);
__storeI64($l3 + 96, $l7);
__storeI32($l3 + 92, 0);
__storeI64($l3 + 104, (($l4 === 0)) ? 0 : -5764607523034234880);
__storeI32($l3 + 88, (($l4 < -6917529027641081856)) ? (($l3 + 160) & 0xFFFFFFFF) : $l2);
F521::run(($l3 + 40) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, 1, $l7, 1, 2383992483);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 128, $t17);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 120, $t18);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 112, $t19);
F65::run(($l3 + 16) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
if (($addr = $l3 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t22;
if (($addr = $l3 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t23;
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 140, $l1);
__storeI32($l3 + 136, $l2);
__storeI64($l3 + 152, $l4);
__storeI64($l3 + 144, $l5);
$l6 = 0;
do {
$t26 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0);
if ($t26) { break 1; }
$t27 = ($l4 < 1);
if ($t27) { break 3; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
break 3;
} while (false);
F671::run($l3, ($l3 + 136) & 0xFFFFFFFF);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t28;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
do {
$t30 = ($l4 < 1);
if ($t30) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$t31 = ($l6 !== 1);
if ($t31) { break 1; }
$l4 = ((($l5 ^ \PHP_INT_MIN) < (2000000000 ^ \PHP_INT_MIN))) ? $l5 : 2000000000;
$l6 = ((($l0 & 1) ? ((\is_int($v64 = 0 - $l4) ? $v64 : __sub64(0, $l4))) : $l4) << (32 & 63)) | 1;
break 2;
} while (false);
$l6 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
return $l6;
}
}
