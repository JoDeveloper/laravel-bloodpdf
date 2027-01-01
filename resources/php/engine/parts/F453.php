<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F453 {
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
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F462::run($l0, $l3);
$l5 = ($l0 + 72) & 0xFFFFFFFF;
$l6 = ($l1 + 48) & 0xFFFFFFFF;
if (($addr = $l1 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$l8 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l8 === 0);
if ($t2) { break 2; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$t4 = F74::run($l5, 6, 2153415755);
$l10 = $t4;
__storeI328($l10 + 4, 0);
__storeI32($l10, $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 === 0);
if ($t6) { break 1; }
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 157) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
F463::run($l0, $t7, $t8, $l2, $t9, 1);
if (($addr = $l0 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
$l11 = (\is_int($v64 = $l8 - $l7) ? $v64 : __sub64($l8, $l7));
$l8 = ((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? 0 : $l11;
$l3 = __mul32((($l7 & 0xFFFFFFFF)), 6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l8 === 0);
if ($t11) { break 2; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = __loadI32((($t12 + $l3) & 0xFFFFFFFF));
$l9 = $t13;
$t14 = F74::run($l6, 4, 2153415755);
__storeI32($t14, $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l3 = ($l3 + 6) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
if (($addr = $l1 + 157) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = $t17 & 1;
if ($t18) { break 2; }
} while (false);
if (($addr = $l0 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t19;
$t20 = ($l8 === 0);
if ($t20) { break 2; }
if (($addr = $l0 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t21;
$l10 = ($l1 + 24) & 0xFFFFFFFF;
F464::run($l10, $l8);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l8 === 0);
if ($t22) { break 3; }
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t23;
$t24 = F74::run($l10, 1, 2153415755);
__storeI328($t24, $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t25;
if (($addr = $l0 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t26;
if (($addr = $l1 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 8, $t27);
$t28 = __loadI6432U($l1 + 136);
__storeI64($l4, $t28);
$l9 = (int)(($l11 === 0));
$l5 = ($l9) ? 1298688 : $l3;
$l10 = ($l1 + 24) & 0xFFFFFFFF;
do {
do {
$t29 = $l9;
if ($t29) { break 1; }
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t30) { break 3; }
$l8 = (\is_int($v64 = $l11 - $l7) ? $v64 : __sub64($l11, $l7));
$l8 = ((($l8 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l8 : 65535;
$l12 = (\is_int($v64 = $l8 + $l7) ? $v64 : __add64($l8, $l7));
F465::run($l4, $l10, (int)(!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))), 3);
F369::run($l4, $l10);
$t31 = F74::run($l10, 1, 1437812315);
__storeI648($t31, $l8);
$t32 = F74::run($l10, 1, 1437812315);
__storeI648($t32, (($l8 >> 8) & 72057594037927935));
$t33 = F74::run($l10, 1, 1437812315);
$l3 = (($l8 & 0xFFFFFFFF)) ^ 65535;
__storeI328($t33, $l3);
$l9 = $l3 >> (8 & 31);
$l3 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = F74::run($l10, 1, 1437812315);
__storeI328($t34, $l9);
do {
$t35 = (((int)(($l8 === 0))) === 0);
if ($t35) { break 1; }
$l7 = $l12;
continue 3;
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t36;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F465::run($l4, $l10, 3, 10);
F369::run($l4, $l10);
$l11 = 0;
} while (false);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t39 = F466::run($t37, $t38, $l5, $l11);
$l8 = $t39;
$t40 = F74::run($l10, 1, 1437812315);
$l7 = $l8 | ((($l8 >> 16) & 281474976710655));
__storeI648($t40, (($l7 >> 24) & 1099511627775));
$t41 = F74::run($l10, 1, 1437812315);
__storeI648($t41, (($l7 >> 16) & 281474976710655));
$t42 = F74::run($l10, 1, 1437812315);
__storeI648($t42, (($l8 >> 8) & 72057594037927935));
$t43 = F74::run($l10, 1, 1437812315);
__storeI648($t43, $l8);
__storeI328($l1 + 152, 0);
__storeI64($l1 + 144, 1);
__storeI64($l1 + 136, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
