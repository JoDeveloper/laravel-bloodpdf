<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F674 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 96, 0);
__storeI64($l5 + 88, 0);
__storeI64($l5 + 80, 0);
__storeI64($l5 + 72, 0);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = (((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t1) === 0);
if ($t2) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t3);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t4);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t5);
do {
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$t7 = ($l7 > 0);
if ($t7) { break 1; }
$t8 = ($l7 !== -5764607523034234880);
if ($t8) { break 2; }
} while (false);
F73::run($l6);
} while (false);
__storeI328($l0, 1);
break 2;
} while (false);
F666::run(($l5 + 152) & 0xFFFFFFFF, $l1, $l2, 1223944);
do {
do {
do {
if (($addr = $l5 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
if (($addr = $l5 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 200, $t11);
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 192, $t12);
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 184, $t13);
F65::run(($l5 + 48) & 0xFFFFFFFF, ($l5 + 184) & 0xFFFFFFFF);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t14;
__storeI64($l5 + 144, $l7);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
__storeI64($l5 + 136, $l8);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 128, $t16);
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l8;
$t17 = ($l7 >= 1);
if ($t17) { break 2; }
break 3;
} while (false);
do {
$t18 = (($l3 & 1) === 0);
if ($t18) { break 1; }
$l6 = 4294967295;
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t19;
$t20 = !(($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = __loadI32((((($t21 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l6 = $t22;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l6;
$t23 = ($l4 === 4294967295);
if ($t23) { break 2; }
do {
$t24 = F483::run($l1, $l4, 1247616);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 1; }
F673::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l4);
__storeI32($l5 + 108, 0);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t26;
__storeI64($l5 + 120, $l7);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 112, $t27);
if (($addr = $l5 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 104, $t28);
F65::run($l5, ($l5 + 104) & 0xFFFFFFFF);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t29;
if (($addr = $l5 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t30;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t31;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t32);
__storeI64($l0 + 16, $l8);
__storeI32($l0 + 12, $l6);
__storeI32($l0 + 8, $l4);
do {
$t33 = ($l7 < 1);
if ($t33) { break 1; }
F64::run(($l5 + 104) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
break 6;
} while (false);
$l6 = 4294967295;
$t34 = !(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t34) { continue 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t36 = __loadI32((((($t35 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l6 = $t36;
continue 1;
}
} while (false);
F666::run(($l5 + 72) & 0xFFFFFFFF, $l1, $l2, 1247616);
do {
do {
if (($addr = $l5 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = $t37;
if ($t38) { break 1; }
$l7 = 0;
$l4 = 0;
$l6 = 1097352;
$l8 = 0;
break 2;
} while (false);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t39;
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t40;
if (($addr = $l5 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t41;
if (($addr = $l5 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t42;
} while (false);
__storeI64($l0 + 24, $l8);
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 12, $l4);
__storeI32($l0 + 8, $l6);
__storeI328($l0, 1);
break 3;
} while (false);
F64::run(($l5 + 128) & 0xFFFFFFFF);
} while (false);
do {
$t43 = (((int)(($l8 === 0))) === 0);
if ($t43) { break 1; }
do {
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 < 1);
if ($t45) { break 1; }
F64::run(($l5 + 184) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t46);
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t47);
if (($addr = $l5 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t48);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
}
}
