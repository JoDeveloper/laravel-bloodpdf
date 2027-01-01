<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2626 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$t0 = ((34 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l2 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l3 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = (($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = __loadI328S($l6);
$l7 = $t2;
$t3 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < __s32(0));
if ($t3) { break 1; }
$l8 = (\is_int($v64 = $l2 - $l4) ? $v64 : __sub64($l2, $l4));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = (($l8 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t4) { continue 3; }
do {
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5 & -9187201950435737472;
$t6 = ($l9 === 0);
if ($t6) { break 1; }
$l4 = __add64((__shru64((__ctz64($l9)), 3)), $l4);
continue 4;
} while (false);
$l8 = (\is_int($v64 = $l8 + -8) ? $v64 : __add64($l8, -8));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 8) ? $v64 : __add64($l4, 8));
continue 1;
}
} while (false);
do {
do {
$t7 = (((($l7 + 31) & 0xFFFFFFFF) & 255) > 11);
if ($t7) { break 1; }
$l8 = (\is_int($v64 = $l1 - $l4) ? $v64 : __sub64($l1, $l4));
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = (($l8 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = (((($t9 + 31) & 0xFFFFFFFF) & 255) > 11);
if ($t10) { break 2; }
$l5 = 0;
$t11 = __loadI328S((($l6 + 1) & 0xFFFFFFFF));
$t12 = (($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) > __s32(4294967231));
if ($t12) { break 4; }
$t13 = __loadI328S((($l6 + 2) & 0xFFFFFFFF));
$t14 = (($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) > __s32(4294967231));
if ($t14) { break 4; }
$l8 = (\is_int($v64 = $l8 + -3) ? $v64 : __add64($l8, -3));
$l6 = ($l6 + 3) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 3) ? $v64 : __add64($l4, 3));
continue 1;
}
} while (false);
$t15 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t15) { continue 3; }
$t16 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t17 = (((($t16 + 31) & 0xFFFFFFFF) & 255) >= 12);
if ($t17) { continue 3; }
$s0 = 0;
return $s0;
} while (false);
do {
$t18 = ($l7 < 4294967264);
if ($t18) { break 1; }
do {
do {
do {
do {
do {
$t19 = ($l7 >= 4294967280);
if ($t19) { break 1; }
$l5 = 0;
$t20 = __ltu64(((\is_int($v64 = $l1 - $l4) ? $v64 : __sub64($l1, $l4))), 3);
if ($t20) { break 7; }
$t21 = __loadI328S((($l6 + 1) & 0xFFFFFFFF));
$l10 = $t21;
$t22 = (($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) > __s32(4294967231));
if ($t22) { break 7; }
$t23 = __loadI328S((($l6 + 2) & 0xFFFFFFFF));
$t24 = (($t23 >= 0x80000000 ? $t23 - 0x100000000 : $t23) > __s32(4294967231));
if ($t24) { break 7; }
$t25 = ($l7 !== 4294967264);
if ($t25) { break 2; }
$t26 = ($l10 < 4294967200);
if ($t26) { break 7; }
break 3;
} while (false);
$l5 = 0;
$t27 = ($l7 > 4294967284);
if ($t27) { break 6; }
$t28 = __ltu64(((\is_int($v64 = $l1 - $l4) ? $v64 : __sub64($l1, $l4))), 4);
if ($t28) { break 6; }
$t29 = __loadI328S((($l6 + 1) & 0xFFFFFFFF));
$l10 = $t29;
$t30 = (($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) > __s32(4294967231));
if ($t30) { break 6; }
$t31 = __loadI328S((($l6 + 2) & 0xFFFFFFFF));
$t32 = (($t31 >= 0x80000000 ? $t31 - 0x100000000 : $t31) > __s32(4294967231));
if ($t32) { break 6; }
$t33 = __loadI328S((($l6 + 3) & 0xFFFFFFFF));
$t34 = (($t33 >= 0x80000000 ? $t33 - 0x100000000 : $t33) > __s32(4294967231));
if ($t34) { break 6; }
$t35 = ($l7 !== 4294967280);
if ($t35) { break 3; }
$t36 = ($l10 >= 4294967184);
if ($t36) { break 4; }
break 6;
} while (false);
$t37 = ($l7 !== 4294967277);
if ($t37) { break 1; }
$t38 = ($l10 > 4294967199);
if ($t38) { break 5; }
} while (false);
$l4 = (\is_int($v64 = $l4 + 3) ? $v64 : __add64($l4, 3));
continue 5;
} while (false);
$t39 = ($l7 !== 4294967284);
if ($t39) { break 1; }
$t40 = ($l10 > 4294967183);
if ($t40) { break 3; }
} while (false);
$l4 = (\is_int($v64 = $l4 + 4) ? $v64 : __add64($l4, 4));
continue 3;
} while (false);
$l5 = 0;
$t41 = ($l7 < 4294967234);
if ($t41) { break 1; }
$l8 = (\is_int($v64 = $l1 - $l4) ? $v64 : __sub64($l1, $l4));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = (($l8 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t42) { break 2; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = (((($t43 + 62) & 0xFFFFFFFF) & 255) > 29);
if ($t44) { break 2; }
$t45 = __loadI328S((($l6 + 1) & 0xFFFFFFFF));
$t46 = (($t45 >= 0x80000000 ? $t45 - 0x100000000 : $t45) > __s32(4294967231));
if ($t46) { break 3; }
$l8 = (\is_int($v64 = $l8 + -2) ? $v64 : __add64($l8, -2));
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
continue 1;
}
} while (false);
$t47 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t47) { continue 2; }
$t48 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t49 = (((($t48 + 62) & 0xFFFFFFFF) & 255) >= 30);
if ($t49) { continue 2; }
} while (false);
break;
}
$s0 = $l5;
return $s0;
} while (false);
$t50 = F2597::run($l0, $l1);
return $t50;
}
}
