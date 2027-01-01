<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F700 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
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
__storeI32($l2 + 220, $t2);
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI32($l2 + 216, $l5);
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t4 = ($l4 !== 0);
if ($t4) { break 1; }
do {
$t5 = ($l3 < 1);
if ($t5) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 4, 0);
__storeI32($l0, 1097352);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
__storeI64($l0 + 28, 0);
__storeI32($l0 + 24, 1097352);
__storeI64($l0 + 36, 0);
__storeI32($l0 + 44, 0);
break 2;
} while (false);
$l1 = ($l0 + 24) & 0xFFFFFFFF;
do {
$t6 = F66::run(($l2 + 216) & 0xFFFFFFFF, 1235688);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t8);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t9);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t10);
__storeI64($l0 + 4, 0);
__storeI32($l0, 1097352);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
break 2;
} while (false);
F670::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
__storeI64($l2 + 208, $l6);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 200, $t12);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 192, $t13);
do {
do {
do {
$t14 = F66::run(($l2 + 192) & 0xFFFFFFFF, 1227504);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 1; }
$t16 = ($l6 < 1);
if ($t16) { break 2; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = F66::run(($l2 + 192) & 0xFFFFFFFF, 1227744);
$l7 = $t17;
do {
$t18 = ($l6 < 1);
if ($t18) { break 1; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
} while (false);
$t19 = (($l7 & 1) === 0);
if ($t19) { break 2; }
} while (false);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t20);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t21);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t22);
__storeI64($l0 + 4, 0);
__storeI32($l0, 1097352);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
break 2;
} while (false);
$l1 = (($l3 < -6917529027641081856)) ? (($l2 + 216) & 0xFFFFFFFF) : $l5;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t23 = ($l4 !== $l3);
if ($t23) { break 1; }
$l3 = $l4;
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t24;
$t25 = ((int)(($l5 < 33))) & (((__shru64(4294981120, $l5)) & 0xFFFFFFFF));
if ($t25) { break 2; }
$t26 = ($l5 === 40);
if ($t26) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
F67::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 0, $l3);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t27;
__storeI64($l2 + 184, $l6);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 176, $t28);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 168, $t29);
F65::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t30;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t31;
if (($addr = $l2 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t32;
if (($addr = $l2 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t33;
do {
$t34 = ($l6 < 1);
if ($t34) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
F67::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, $l3, $l4);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t35;
__storeI64($l2 + 160, $l3);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 152, $t36);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 144, $t37);
do {
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
F65::run($l2, ($l2 + 144) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t40;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t41;
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t42;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t43;
do {
$t44 = ($l3 < 1);
if ($t44) { break 1; }
F64::run(($l2 + 144) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 40, $l4);
__storeI64($l0 + 32, $l6);
__storeI32($l0 + 28, $l7);
__storeI32($l0 + 24, $l10);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l9);
__storeI32($l0 + 4, $l1);
__storeI32($l0, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 240) & 0xFFFFFFFF;
}
}
