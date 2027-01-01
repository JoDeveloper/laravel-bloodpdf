<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F518 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
if (($addr = $l3 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t0;
$t1 = (((200 >> ($l6 & 31)) & 1) === 0);
if ($t1) { break 1; }
do {
do {
$l6 = ($l6 + 4294967293) & 0xFFFFFFFF;
$t2 = ($l6 <= 4);
if ($t2) { break 1; }
$l7 = 6;
$l6 = 1059805;
break 2;
} while (false);
$t3 = __loadI64((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1217328);
$l7 = $t3;
$t4 = __loadI32((($l6 << (2 & 31)) & 0xFFFFFFFF) + 1217304);
$l6 = $t4;
} while (false);
__storeI64($l5 + 176, $l7);
__storeI32($l5 + 172, 0);
__storeI32($l5 + 168, $l6);
__storeI64($l5 + 184, 0);
do {
$t5 = (((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $l1) !== 0);
if ($t5) { break 1; }
__storeI64($l5 + 160, 0);
__storeI64($l5 + 152, 14);
__storeI32($l5 + 148, 0);
__storeI32($l5 + 144, 1089964);
F191::run(($l5 + 168) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
F186::run(($l5 + 144) & 0xFFFFFFFF, 1089401, 65, 3948039185);
$t6 = F74::run($l4, 24, 3948039185);
$l6 = $t6;
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t7);
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t8);
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t9);
} while (false);
do {
$t10 = __loadI64((($l3 + 64) & 0xFFFFFFFF));
$l2 = $t10;
$t11 = __loadI64((($l3 + 56) & 0xFFFFFFFF));
$t12 = (((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t11) !== 0);
if ($t12) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = (((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t14) !== 0);
if ($t15) { break 1; }
__storeI64($l5 + 136, 0);
__storeI64($l5 + 128, 14);
__storeI32($l5 + 124, 0);
__storeI32($l5 + 120, 1089964);
F191::run(($l5 + 168) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF);
F186::run(($l5 + 120) & 0xFFFFFFFF, 1089078, 58, 3948039185);
$t16 = F74::run($l4, 24, 3948039185);
$l3 = $t16;
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t17);
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t18);
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t19);
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t20;
$l7 = (((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : 1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t21;
$l2 = 1;
$l8 = 0;
$l3 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l3;
$l3 = ($l6 + (__mul32((($l2 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l7 === $l2);
if ($t22) { break 2; }
do {
do {
do {
$t23 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l1 = $t23;
$t24 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l0 = (int)(($l1 < -6917529027641081856));
$l1 = ($l0) ? (((($l1 >> 56) & 255)) & 31) : $t24;
$t25 = ($l1 !== 6);
if ($t25) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = F21::run(($l0) ? $l3 : $t26, 1057861, 6);
$t28 = $t27;
if ($t28) { break 2; }
$t29 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l1 = $t29;
$t30 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
$l9 = __add64($l9, (((int)((((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t30) === 0)))));
break 2;
} while (false);
$t31 = ($l1 !== 2);
if ($t31) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t33 = __loadI6416U((($l0) ? $l3 : $t32));
$l1 = __rotl64(((\is_int($v64 = $t33 + -12616) ? $v64 : __add64($t33, -12616))), 56);
$t34 = (($l1 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN));
if ($t34) { break 2; }
} while (false);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l11 = ($l1 & 0xFFFFFFFF);
$l3 = ($l11 + 1) & 0xFFFFFFFF;
$l0 = $l8 & 1;
$l8 = 1;
$t35 = $l0;
if ($t35) { continue 2; }
$l8 = 0;
$l0 = $l10 & 255;
$t36 = ($l0 >= ($l11 & 255));
if ($t36) { continue 2; }
do {
do {
$t37 = $l0;
if ($t37) { break 1; }
__storeI64($l5 + 112, 0);
__storeI64($l5 + 104, 14);
__storeI32($l5 + 100, 0);
__storeI32($l5 + 96, 1089964);
F191::run(($l5 + 168) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF);
F186::run(($l5 + 96) & 0xFFFFFFFF, 1061415, 32, 3948039185);
F519::run($l3, ($l5 + 96) & 0xFFFFFFFF);
F186::run(($l5 + 96) & 0xFFFFFFFF, 1088301, 14, 3948039185);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 40, $t38);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 32, $t39);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 24, $t40);
$l0 = ($l5 + 24) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l5 + 88, 0);
__storeI64($l5 + 80, 14);
__storeI32($l5 + 76, 0);
__storeI32($l5 + 72, 1089964);
F191::run(($l5 + 168) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
F186::run(($l5 + 72) & 0xFFFFFFFF, 1061379, 35, 3948039185);
F519::run($l10, ($l5 + 72) & 0xFFFFFFFF);
F186::run(($l5 + 72) & 0xFFFFFFFF, 1061448, 5, 3948039185);
F519::run($l3, ($l5 + 72) & 0xFFFFFFFF);
F186::run(($l5 + 72) & 0xFFFFFFFF, 1089663, 1, 3948039185);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t41);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t42);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t43);
$l0 = $l5;
} while (false);
$t44 = F74::run($l4, 24, 3948039185);
$l8 = $t44;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t45);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t46);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t47);
$l8 = 1;
continue 2;
} while (false);
break;
}
do {
$t48 = ($l9 === 0);
if ($t48) { break 1; }
__storeI64($l5 + 64, 0);
__storeI64($l5 + 56, 14);
__storeI32($l5 + 52, 0);
__storeI32($l5 + 48, 1089964);
F191::run(($l5 + 168) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
do {
if (($addr = $l5 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 < 1);
if ($t50) { break 1; }
F64::run(($l5 + 168) & 0xFFFFFFFF);
} while (false);
F186::run(($l5 + 48) & 0xFFFFFFFF, 1093592, 3, 3948039185);
F185::run(($l5 + 48) & 0xFFFFFFFF, $l9);
F186::run(($l5 + 48) & 0xFFFFFFFF, 1088912, 99, 3948039185);
$t51 = F74::run($l4, 24, 3948039185);
$l3 = $t51;
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t52);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t53);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t54);
break 2;
} while (false);
if (($addr = $l5 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 < 1);
if ($t56) { break 1; }
F64::run(($l5 + 168) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
