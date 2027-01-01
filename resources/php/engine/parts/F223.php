<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F223 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F235::run(($l6 + 136) & 0xFFFFFFFF, $l1);
do {
do {
do {
if (($addr = $l6 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l6 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 184, $t2);
if (($addr = $l6 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 176, $t3);
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 168, $t4);
$l7 = 0;
__storeI64($l6 + 112, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 128, 0);
break 2;
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
__storeI64($l6 + 80, $l7);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 72, $t6);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 64, $t7);
do {
do {
$t8 = ($l7 > 0);
if ($t8) { break 1; }
$t9 = ($l7 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l6 + 64) & 0xFFFFFFFF);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
} while (false);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t11;
if (($addr = $l6 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t12;
if (($addr = $l6 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t13;
break 2;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l8 < -6917529027641081856));
$l10 = ($l1) ? (((($l8 >> 56) & 255)) & 31) : $t15;
$t16 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l7 & 0xFFFFFFFF);
$l11 = ((($l1) ? (($l6 + 168) & 0xFFFFFFFF) : $t17) + $l9) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t18;
$t19 = ($l1 !== 123);
if ($t19) { break 3; }
$l1 = 123;
$l8 = (\is_int($v64 = $l7 + 2) ? $v64 : __add64($l7, 2));
$t20 = !(($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t20) { break 3; }
$l12 = (\is_int($v64 = $l7 + 7) ? $v64 : __add64($l7, 7));
$t21 = (($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t21) { break 2; }
$t22 = __loadI328U((($l11 + 6) & 0xFFFFFFFF));
$t23 = ($t22 !== 125);
if ($t23) { break 2; }
F521::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 168) & 0xFFFFFFFF, $l7, $l12, 1, 179529115);
if (($addr = $l6 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 92, $t24);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t25;
__storeI32($l6 + 88, $l1);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t26;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = (int)(($l10 < -6917529027641081856));
$t28 = ((($l11) ? (((($l10 >> 56) & 255)) & 31) : $t27) !== 7);
if ($t28) { break 2; }
$t29 = F21::run(($l11) ? (($l6 + 88) & 0xFFFFFFFF) : $l1, 1049788, 7);
$t30 = $t29;
if ($t30) { break 2; }
F187::run(($l6 + 112) & 0xFFFFFFFF, $l4);
$l7 = $l12;
continue 5;
} while (false);
do {
$t31 = ($l8 < 1);
if ($t31) { break 1; }
F64::run(($l6 + 168) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t32;
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F232::run(($l6 + 32) & 0xFFFFFFFF, $l11, $t33);
if (($addr = $l6 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = $t34;
if ($t35) { break 5; }
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t36;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t37;
if (($addr = $l6 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t38;
if (($addr = $l6 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t39;
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 === 0);
if ($t41) { break 6; }
F85::run($l11);
break 6;
} while (false);
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (($t43 < -6917529027641081856)) ? (($l6 + 168) & 0xFFFFFFFF) : $t42;
$t44 = __loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = ($t44 === 125);
if ($t45) { break 2; }
$t46 = __loadI328U((($l1 + $l9) & 0xFFFFFFFF));
$l1 = $t46;
} while (false);
F99::run(($l6 + 112) & 0xFFFFFFFF, $l1);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 2;
} while (false);
$l11 = $l2;
do {
do {
do {
do {
do {
$l8 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t47 = __loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t48 = ($t47 + 4294967199) & 0xFFFFFFFF;
if ($t48 === 0) { break 5; } elseif ($t48 === 1) { break 4; } elseif ($t48 === 2) { break 2; } elseif ($t48 === 3) { break 3; } else { break 1; }
} while (false);
$t49 = __loadI328U((($l1 + $l9) & 0xFFFFFFFF));
F99::run(($l6 + 112) & 0xFFFFFFFF, $t49);
$l7 = $l8;
continue 5;
} while (false);
$l11 = $l4;
break 3;
} while (false);
$l11 = $l5;
break 2;
} while (false);
$l11 = $l3;
} while (false);
F187::run(($l6 + 112) & 0xFFFFFFFF, $l11);
$l7 = (\is_int($v64 = $l7 + 3) ? $v64 : __add64($l7, 3));
continue 1;
}
} while (false);
$l8 = 0;
$l1 = 0;
$l9 = 1097352;
do {
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 === 0);
if ($t51) { break 1; }
F85::run($l11);
} while (false);
$l7 = 0;
} while (false);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, $l1);
__storeI32($l0, $l9);
$__bloodpdfEngineG0 = ($l6 + 192) & 0xFFFFFFFF;
}
}
