<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F384 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l0 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l0 + 96, 0);
if (($addr = $l0 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
__storeI64($l0 + 104, 0);
if (($addr = $l0 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
__storeI64($l0 + 112, 0);
$l8 = $l6;
$l0 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l8 === 0);
if ($t3) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 176) & 0xFFFFFFFF, $l0, 64);
do {
$t4 = ($l7 !== 0);
if ($t4) { break 1; }
F385::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
__storeI64($l4 + 48, $l9);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 40, $t6);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 32, $t7);
do {
do {
$t8 = ($l9 > 0);
if ($t8) { break 1; }
$t9 = ($l9 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l4 + 32) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t10);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t11);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t12);
$l10 = 0;
F287::run($l4, $l2, ($l4 + 176) & 0xFFFFFFFF, 0);
do {
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = $t13;
if ($t14) { break 1; }
$l11 = 0;
$l12 = 1097352;
$l9 = 0;
break 2;
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t15;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t17;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
} while (false);
__storeI32($l4 + 132, $l10);
__storeI32($l4 + 128, $l12);
__storeI64($l4 + 144, $l9);
__storeI64($l4 + 136, $l11);
do {
do {
$t19 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l11) === 0);
if ($t19) { break 1; }
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, 6);
__storeI32($l4 + 108, 0);
__storeI32($l4 + 104, 1089988);
F191::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 104) & 0xFFFFFFFF, 1093596, 3, 1085635961);
F191::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F64::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
$t24 = F74::run($l3, 24, 1085635961);
$l10 = $t24;
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t25);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t26);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t27);
break 2;
} while (false);
do {
$t28 = ($l9 < 1);
if ($t28) { break 1; }
F64::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l0 = ($l0 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t31 = __loadI64(0 + 1298456);
$l9 = $t31;
$l8 = $l9 & 4294967295;
__storeI64(0 + 1298456, ((($l8 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1)))) | ($l9 & -4294967296));
F386::run($l5, ($l5) ? ((($l7 === 0)) ? $l6 : 0) : $l6, $l7);
__storeI6432(0 + 1298456, $l9);
if (($addr = $l1 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F283::run(($l4 + 80) & 0xFFFFFFFF, $l2, $t32, $t33);
if (($addr = $l1 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F387::run($t34, $t35, $t36);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 48, 0);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t37;
$l9 = $l8;
if (($addr = $l4 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t38;
$l0 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l9 === 0);
if ($t39) { break 2; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t40);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 64, $t41);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 56, $t42);
$t43 = F74::run($l3, 24, 1085635961);
$l10 = $t43;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t44);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t45);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t46);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t47 = __loadI64(0 + 1298456);
$l9 = $t47;
$l11 = $l9 & 4294967295;
__storeI64(0 + 1298456, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1)))) | ($l9 & -4294967296));
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t48;
F344::run($l12, ($l12) ? ((($l11 === 0)) ? $l8 : 0) : $l8, $l11);
__storeI6432(0 + 1298456, $l9);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
