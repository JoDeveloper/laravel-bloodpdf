<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2490 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l2 + 48) & 0xFFFFFFFF;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l3 === $l8);
if ($t0) { break 2; }
$t1 = __loadI32((($l6 + 4294967284) & 0xFFFFFFFF));
$l12 = $t1;
do {
do {
$t2 = ($l8 !== 0);
if ($t2) { break 1; }
$t3 = __loadI32((($l6 + 4294967292) & 0xFFFFFFFF));
$l10 = $t3;
$t4 = __loadI32((($l6 + 4294967288) & 0xFFFFFFFF));
$l11 = $t4;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
$l7 = $l12;
break 2;
} while (false);
$t6 = __loadI32((($l6 + 4294967292) & 0xFFFFFFFF));
$l13 = $t6;
$l10 = ((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) > ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10))) ? $l13 : $l10;
$t7 = __loadI32((($l6 + 4294967288) & 0xFFFFFFFF));
$l13 = $t7;
$l11 = ((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11))) ? $l13 : $l11;
$l7 = ((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7))) ? $l12 : $l7;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t8;
$l9 = ((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > ($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9))) ? $l12 : $l9;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 56, 0);
F98::run(($l5 + 56) & 0xFFFFFFFF, 1094465, 234);
$l6 = ($l2 + 52) & 0xFFFFFFFF;
$l8 = $l3;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l8 === 0);
if ($t9) { break 2; }
$l15 = 1;
do {
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = $t10;
if ($t11) { break 1; }
$t12 = __loadI64((($l6 + 4294967260) & 0xFFFFFFFF));
$l15 = $t12;
$t13 = __loadI64((($l6 + 4294967252) & 0xFFFFFFFF));
$l15 = ((int)((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t13) !== 0)));
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + $l15) ? $v64 : __add64($l14, $l15));
continue 1;
}
} while (false);
do {
$t14 = ($l14 === 0);
if ($t14) { break 1; }
$l16 = ($l2 + 4294967232) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = !(($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
$l8 = (\is_int($v64 = $l14 - $l17) ? $v64 : __sub64($l14, $l17));
$l18 = ((($l8 ^ \PHP_INT_MIN) < (100 ^ \PHP_INT_MIN))) ? $l8 : 100;
F726::run(($l5 + 56) & 0xFFFFFFFF, $l18);
F98::run(($l5 + 56) & 0xFFFFFFFF, 1093937, 13);
$l8 = 0;
$l19 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l16 + (((($l8 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l3 === $l8);
if ($t16) { break 2; }
$t17 = __loadI64((($l6 + 80) & 0xFFFFFFFF));
$l15 = $t17;
$t18 = __loadI64((($l6 + 72) & 0xFFFFFFFF));
$l13 = (int)(($l15 < -6917529027641081856));
$l15 = ($l13) ? (((($l15 >> 56) & 255)) & 31) : $t18;
$l12 = ($l6 + 64) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
do {
$t19 = __loadI32((($l6 + 116) & 0xFFFFFFFF));
$l21 = $t19;
$t20 = $l21;
if ($t20) { break 1; }
$l6 = $l12;
$t21 = ($l15 === 0);
if ($t21) { continue 2; }
} while (false);
break;
}
do {
$t22 = (($l20 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$t23 = !(($l19 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t23) { break 1; }
F99::run(($l5 + 56) & 0xFFFFFFFF, 60);
if (($addr = $l12 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
F1793::run(($l5 + 56) & 0xFFFFFFFF, $t24);
F98::run(($l5 + 56) & 0xFFFFFFFF, 1068467, 3);
do {
do {
$t25 = ($l15 === 0);
if ($t25) { break 1; }
__storeI64($l5 + 48, 0);
__storeI64($l5 + 40, $l15);
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 32, ($l13) ? $l12 : $t26);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = F719::run(($l5 + 32) & 0xFFFFFFFF);
$l6 = $t27;
$t28 = ($l6 === 1114112);
if ($t28) { break 3; }
F1777::run(($l5 + 56) & 0xFFFFFFFF, $l6);
continue 1;
}
} while (false);
F1777::run(($l5 + 56) & 0xFFFFFFFF, $l21);
} while (false);
F98::run(($l5 + 56) & 0xFFFFFFFF, 1097045, 2);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 2;
} while (false);
break;
}
F98::run(($l5 + 56) & 0xFFFFFFFF, 1093951, 10);
$l17 = (\is_int($v64 = $l18 + $l17) ? $v64 : __add64($l18, $l17));
continue 1;
}
} while (false);
F98::run(($l5 + 56) & 0xFFFFFFFF, 1094700, 62);
if (($addr = $l5 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t30;
$t31 = F1124::run($l1, 1097352, 0, (($l8 === 0)) ? 1298688 : $l6, $l8, $l4);
$l12 = $t31;
do {
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 === 0);
if ($t33) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
F98::run(($l5 + 8) & 0xFFFFFFFF, 1060466, 42);
F2014::run(($l5 + 8) & 0xFFFFFFFF, ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7), ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11), ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10), ($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9));
F98::run(($l5 + 8) & 0xFFFFFFFF, 1068363, 49);
$l6 = ($l2 + 28) & 0xFFFFFFFF;
$l8 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l8 === 0);
if ($t34) { break 2; }
$t35 = __loadI648U((($l6 + 28) & 0xFFFFFFFF));
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1812::run(($l5 + 8) & 0xFFFFFFFF, 1247544, $t35, $t36);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F98::run(($l5 + 8) & 0xFFFFFFFF, 1088252, 48);
$l6 = ($l2 + 56) & 0xFFFFFFFF;
$l8 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l8 === 0);
if ($t37) { break 2; }
$t38 = __loadI648U($l6);
F1422::run(($l5 + 8) & 0xFFFFFFFF, 1247544, $t38);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1422::run(($l5 + 8) & 0xFFFFFFFF, 1246416, $l3);
F98::run(($l5 + 8) & 0xFFFFFFFF, 1060744, 10);
$l6 = ($l2 + 32) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l3 === $l8);
if ($t39) { break 2; }
do {
$t40 = ($l8 === 0);
if ($t40) { break 1; }
F99::run(($l5 + 8) & 0xFFFFFFFF, 32);
} while (false);
$t41 = __loadI6432S($l6);
F2015::run(($l5 + 8) & 0xFFFFFFFF, $t41);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F904::run(($l5 + 8) & 0xFFFFFFFF, 1247184, $l12);
F98::run(($l5 + 8) & 0xFFFFFFFF, 1068101, 3);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t42);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t43);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t44);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
