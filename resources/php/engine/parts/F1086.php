<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1086 {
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
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 0);
__storeI64($l2 + 24, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l4) ? $l1 : $t2;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t3 = !(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
$l7 = ($l3 & 0xFFFFFFFF);
$l4 = ($l6 + $l7) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t4;
$t5 = ($l8 > 32);
if ($t5) { break 1; }
$t6 = (((((__shru64(4294981120, $l8)) & 0xFFFFFFFF)) & 1) === 0);
if ($t6) { break 1; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 7;
} while (false);
$t7 = ($l8 !== 46);
if ($t7) { break 2; }
$l4 = ($l6 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = ($l5 !== $l3);
if ($t8) { break 1; }
$l3 = $l5;
break 7;
} while (false);
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 !== 46);
if ($t10) { break 6; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t13, 0, $t14);
__storeI328($l0, 0);
break 3;
} while (false);
__storeI328($l0, 1);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t15);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t16);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t17);
break 2;
} while (false);
$t18 = F2096::run($l8);
$l7 = $t18;
do {
do {
$t19 = (__s32((__s8_32($l8 & 255))) < __s32(0));
if ($t19) { break 1; }
$t20 = (($l7 & 1) === 0);
if ($t20) { break 2; }
} while (false);
$l9 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t21 = ($l5 !== $l9);
if ($t21) { break 1; }
$l9 = $l5;
break 5;
} while (false);
do {
$t22 = __loadI328S($l4);
$l8 = $t22;
$t23 = F2096::run($l8);
$t24 = $t23 & 1;
if ($t24) { break 1; }
$t25 = (($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) > __s32(4294967295));
if ($t25) { break 5; }
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t26, $t27, $t28);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F67::run($l2, $l1, $l3, $l9);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t29;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t30;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t31;
$t32 = F74::run(($l2 + 24) & 0xFFFFFFFF, 24, 2169310339);
$l4 = $t32;
__storeI64($l4 + 16, $l11);
__storeI64($l4 + 8, $l10);
__storeI64($l4, $l3);
$l3 = $l9;
continue 2;
} while (false);
$t33 = F280::run(($l2 + 24) & 0xFFFFFFFF, 24, 2169310339);
$l4 = $t33;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 1);
__storeI32($l4 + 4, 0);
__storeI32($l4, 1088627);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 32, (\is_int($v64 = $t34 + 1) ? $v64 : __add64($t34, 1)));
continue 1;
}
}
}
