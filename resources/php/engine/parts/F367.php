<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F367 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, $l1, 144);
F368::run(($l3 + 48) & 0xFFFFFFFF);
do {
$t0 = __loadI64((($l2 + 136) & 0xFFFFFFFF));
$l4 = $t0;
$t1 = __loadI64((($l2 + 128) & 0xFFFFFFFF));
$t2 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t1) === 0);
if ($t2) { break 1; }
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
__storeI64($l3 + 40, $l4);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 32, $t4);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 24, $t5);
do {
do {
$t6 = ($l4 > 0);
if ($t6) { break 1; }
$t7 = ($l4 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l3 + 48) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 64, $t10);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 56, $t11);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 48, $t12);
} while (false);
do {
$t13 = __loadI64((($l2 + 160) & 0xFFFFFFFF));
$l4 = $t13;
$t14 = __loadI64((($l2 + 152) & 0xFFFFFFFF));
$t15 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t14) === 0);
if ($t15) { break 1; }
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
__storeI64($l3 + 16, $l4);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t17);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t18);
do {
do {
$t19 = ($l4 > 0);
if ($t19) { break 1; }
$t20 = ($l4 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F73::run($l3);
} while (false);
$l2 = ($l3 + 72) & 0xFFFFFFFF;
do {
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F64::run($l2);
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t23);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t24);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t25);
} while (false);
do {
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t26;
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t27) !== 0);
if ($t28) { break 1; }
do {
$t29 = ($l4 < 1);
if ($t29) { break 1; }
F64::run(($l3 + 144) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 160, 0);
__storeI64($l3 + 152, 14);
__storeI32($l3 + 148, 0);
__storeI32($l3 + 144, 1088464);
} while (false);
do {
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t30;
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t31) !== 0);
if ($t32) { break 1; }
do {
$t33 = ($l4 < 1);
if ($t33) { break 1; }
F64::run(($l3 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 184, 0);
__storeI64($l3 + 176, 27);
__storeI32($l3 + 172, 0);
__storeI32($l3 + 168, 1089231);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l3 + 48) & 0xFFFFFFFF, 144);
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
}
}
