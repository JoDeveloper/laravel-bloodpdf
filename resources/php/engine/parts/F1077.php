<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1077 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F670::run(($l3 + 96) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l3 + 232, $l4);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 224, $t1);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 216, $t2);
$l5 = 0;
do {
$t3 = F66::run(($l3 + 216) & 0xFFFFFFFF, 1220672);
$t4 = $t3 & 1;
if ($t4) { break 1; }
F1075::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, 1220600);
do {
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 !== 0);
if ($t6) { break 1; }
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
break 2;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t9;
} while (false);
F67::run(($l3 + 56) & 0xFFFFFFFF, $l1, 0, $l5);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
__storeI64($l3 + 160, $l6);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 152, $t11);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 144, $t12);
F65::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
if (($addr = $l3 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t15;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
do {
$t17 = ($l6 < 1);
if ($t17) { break 1; }
F64::run(($l3 + 144) & 0xFFFFFFFF);
} while (false);
$l11 = ($l3 + 192) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t18;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t19;
$t20 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
$t21 = (((int)(($l5 === 0))) === 0);
if ($t21) { break 2; }
$t22 = F66::run(($l3 + 216) & 0xFFFFFFFF, 1220672);
$l12 = $t22;
do {
$t23 = ($l4 < 1);
if ($t23) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
$l4 = 3;
$t24 = (($l12 & 1) === 0);
if ($t24) { break 3; }
break 4;
} while (false);
do {
$t25 = ($l4 < 1);
if ($t25) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
__storeI328($l3 + 208, 2);
__storeI64($l3 + 176, 4632233691727265792);
__storeI64($l3 + 168, 0);
__storeI328($l3 + 184, 2);
__storeI64($l3 + 200, 4632233691727265792);
__storeI64($l3 + 192, 0);
break 4;
} while (false);
$t26 = ($l4 < 1);
if ($t26) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
$l4 = (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4));
} while (false);
F67::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l6);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t27;
__storeI64($l3 + 136, $l5);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 128, $t28);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 120, $t29);
F1063::run(($l3 + 168) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l2, 50.0);
$t30 = ($l5 < 1);
if ($t30) { break 1; }
F64::run(($l3 + 120) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l10);
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t31);
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t32);
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t33);
__storeI32($l0 + 4, $l9);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t34);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 56, $t35);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t36);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
