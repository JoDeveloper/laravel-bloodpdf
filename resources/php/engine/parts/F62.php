<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F62 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 120) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 232, $l3);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 224, $l4);
if (($addr = $l2 + 124) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
__storeI32($l2 + 220, $l1);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI32($l2 + 216, $l5);
$l6 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
do {
do {
$t4 = F66::run(($l2 + 216) & 0xFFFFFFFF, 1216224);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F67::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 5, $l6);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
__storeI64($l2 + 208, $l6);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 200, $t7);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 192, $t8);
do {
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
F65::run($l2, ($l2 + 192) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t12;
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t13;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
$t15 = ($l6 < 1);
if ($t15) { break 2; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
break 2;
} while (false);
$t16 = (($l6 ^ \PHP_INT_MIN) < (7 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
$t17 = F66::run(($l2 + 216) & 0xFFFFFFFF, 1216200);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 1; }
F67::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 2, 7);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t19;
__storeI64($l2 + 160, $l3);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
__storeI64($l2 + 152, $l4);
if (($addr = $l2 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 148, $t21);
if (($addr = $l2 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t22;
__storeI32($l2 + 144, $l5);
$l1 = 0;
do {
$l7 = (int)(($l3 < -6917529027641081856));
$t23 = ((($l7) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 5);
if ($t23) { break 1; }
$t24 = F21::run(($l7) ? (($l2 + 144) & 0xFFFFFFFF) : $l5, 1092864, 5);
$l1 = (int)(($t24 === 0));
} while (false);
do {
$t25 = ($l3 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 144) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t26;
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t27;
do {
$t28 = $l1;
if ($t28) { break 1; }
if (($addr = $l2 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t29;
if (($addr = $l2 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t30;
break 2;
} while (false);
F67::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 7, (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t31;
__storeI64($l2 + 184, $l6);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 176, $t32);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 168, $t33);
do {
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 < 1);
if ($t35) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t36;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t37;
if (($addr = $l2 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t38;
if (($addr = $l2 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t39;
$t40 = ($l6 < 1);
if ($t40) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l1);
__storeI32($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 240) & 0xFFFFFFFF;
}
}
