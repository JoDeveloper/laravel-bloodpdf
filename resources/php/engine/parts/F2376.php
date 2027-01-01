<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2376 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
__storeI64($l4 + 220, 0);
__storeI32($l4 + 216, 1097352);
__storeI64($l4 + 228, 0);
__storeI32($l4 + 236, 0);
F208::run(($l4 + 24) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
__storeI64($l4 + 184, $l5);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t2);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t3);
F191::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
do {
$t4 = ($l5 < 1);
if ($t4) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 216) & 0xFFFFFFFF, 1093912, 1, 1122630775);
F208::run($l4, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
__storeI64($l4 + 160, $l5);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t6);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 144, $t7);
F191::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
do {
$t8 = ($l5 < 1);
if ($t8) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 216) & 0xFFFFFFFF;
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
if (($addr = $l4 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
break 2;
} while (false);
__storeI64($l4 + 196, 0);
__storeI32($l4 + 192, 1097352);
__storeI64($l4 + 204, 0);
__storeI32($l4 + 212, 0);
F208::run(($l4 + 72) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
__storeI64($l4 + 136, $l5);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 128, $t13);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 120, $t14);
F191::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
do {
$t15 = ($l5 < 1);
if ($t15) { break 1; }
F64::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 192) & 0xFFFFFFFF, 1093912, 1, 1122630775);
F208::run(($l4 + 48) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t16;
__storeI64($l4 + 112, $l5);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 104, $t17);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 96, $t18);
F191::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
do {
$t19 = ($l5 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 192) & 0xFFFFFFFF;
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t20;
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t21;
if (($addr = $l4 + 196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t22;
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, $l7);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t23);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
