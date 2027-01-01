<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1240 {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
$t0 = (($l3 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 255);
if ($t2) { break 1; }
$t3 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t4 = ($t3 !== 216);
if ($t4) { break 1; }
$l5 = ($l0 + 56) & 0xFFFFFFFF;
$l6 = ($l0 + 8) & 0xFFFFFFFF;
$l7 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l8 = 2;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t5) { break 3; }
do {
do {
do {
$l10 = ($l8 & 0xFFFFFFFF);
$t6 = __loadI328U((($l2 + $l10) & 0xFFFFFFFF));
$t7 = ($t6 !== 255);
if ($t7) { break 1; }
$l10 = ($l7 + $l10) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l8;
$t8 = ($l3 === $l11);
if ($t8) { break 7; }
$l8 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t9;
$t10 = ($l12 === 255);
if ($t10) { continue 1; }
break;
}
$t11 = ($l12 < 2);
if ($t11) { continue 4; }
$t12 = (((($l12 + 48) & 0xFFFFFFFF) & 255) < 10);
if ($t12) { break 2; }
do {
$l13 = (\is_int($v64 = $l11 + 3) ? $v64 : __add64($l11, 3));
$t13 = !(($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1051230);
break 8;
} while (false);
$t14 = F1252::run($l2, $l3, $l8);
$l14 = $t14;
$l15 = $l14 & 65535;
$t15 = ($l15 < 2);
if ($t15) { break 3; }
$l8 = __add64($l8, ($l14 & 65535));
$t16 = (($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t16) { break 3; }
do {
$t17 = ($l12 !== 238);
if ($t17) { break 1; }
$t18 = ($l15 <= 13);
if ($t18) { break 1; }
$t19 = __loadI328U((($l2 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t20 = ($t19 !== 65);
if ($t20) { continue 5; }
$t21 = __loadI328U((($l10 + 4) & 0xFFFFFFFF));
$t22 = ($t21 !== 100);
if ($t22) { continue 5; }
$t23 = __loadI328U((($l10 + 5) & 0xFFFFFFFF));
$t24 = ($t23 !== 111);
if ($t24) { continue 5; }
$t25 = __loadI328U((($l10 + 6) & 0xFFFFFFFF));
$t26 = ($t25 !== 98);
if ($t26) { continue 5; }
$t27 = __loadI328U((($l10 + 7) & 0xFFFFFFFF));
$l9 = ((int)(($t27 === 101))) | $l9;
continue 5;
} while (false);
do {
do {
$t28 = (($l12 & 252) === 192);
if ($t28) { break 1; }
do {
$l15 = ($l12 + 4294967099) & 0xFFFFFFFF;
$t29 = ($l15 > 6);
if ($t29) { break 1; }
$t30 = ($l15 !== 3);
if ($t30) { break 2; }
} while (false);
$t31 = (((($l12 + 51) & 0xFFFFFFFF) & 255) > 2);
if ($t31) { break 2; }
} while (false);
do {
$t32 = (($l14 & 65535) > 7);
if ($t32) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 25);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1053714);
break 9;
} while (false);
$t33 = __loadI328U((($l2 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t33;
$t34 = F1252::run($l2, $l3, (\is_int($v64 = $l11 + 4) ? $v64 : __add64($l11, 4)));
$l7 = $t34;
do {
$t35 = F1252::run($l2, $l3, (\is_int($v64 = $l11 + 6) ? $v64 : __add64($l11, 6)));
$l15 = $t35;
$t36 = (((((16384 - $l15) & 0xFFFFFFFF) | ((16384 - $l7) & 0xFFFFFFFF)) & 65535) < 16384);
if ($t36) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 23);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1052664);
break 9;
} while (false);
$l12 = 0;
$l16 = 0;
do {
do {
do {
do {
$t37 = __loadI328U((($l10 + 8) & 0xFFFFFFFF));
$l10 = $t37;
$t38 = ($l10 + 4294967295) & 0xFFFFFFFF;
if ($t38 === 0) { break 4; } elseif ($t38 === 1) { break 2; } elseif ($t38 === 2) { break 3; } elseif ($t38 === 3) { break 1; } else { break 2; }
} while (false);
$l16 = 2;
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 32);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1050913);
break 10;
} while (false);
$l16 = 1;
} while (false);
F97::run(($l4 + 8) & 0xFFFFFFFF, $l3);
F212::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l3);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
__storeI328($l0 + 96, 0);
__storeI32($l0 + 80, $l1);
__storeI328($l0 + 101, $l14);
__storeI32($l0 + 88, $l7 & 65535);
__storeI32($l0 + 84, $l15 & 65535);
__storeI328($l0 + 97, $l16);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t39);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t40);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t41);
__storeI3216($l0 + 102, 0);
__storeI3216($l0 + 99, 0);
__storeI328($l0 + 98, ((int)(($l10 === 4))) & $l9);
__storeI32($l0 + 92, 0);
break 9;
} while (false);
$t42 = ($l12 !== 218);
if ($t42) { continue 4; }
break 6;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 3;
} while (false);
$t43 = ($l12 !== 217);
if ($t43) { continue 2; }
break 4;
} while (false);
break;
}
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 34);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1056120);
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 23);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1053690);
break 2;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1053843);
} while (false);
$l12 = 1;
} while (false);
__storeI328($l0, $l12);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
