<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1619 {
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
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
do {
do {
$l6 = $l2 & 255;
$t0 = ($l6 > 4);
if ($t0) { break 1; }
$t1 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 19;
if ($t1) { break 2; }
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
__storeI64($l5 + 72, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 64, $t3);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 56, $t4);
do {
do {
$t5 = ($l7 > 0);
if ($t5) { break 1; }
$t6 = ($l7 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F73::run(($l5 + 56) & 0xFFFFFFFF);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
} while (false);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
if (($addr = $l5 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t9;
if (($addr = $l5 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
break 2;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l7 < -6917529027641081856));
$l9 = ($l6) ? (((($l7 >> 56) & 255)) & 31) : $t12;
$l7 = 0;
$l10 = $l3 & 1;
$l11 = (int)((($l2 & 255) === 4));
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l6) ? $l1 : $t13;
$l6 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l10 === 0);
if ($t14) { break 2; }
$t15 = !(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t16;
$t17 = ($l3 === 9);
if ($t17) { break 1; }
$t18 = ($l3 === 32);
if ($t18) { break 1; }
$t19 = $l11;
if ($t19) { break 3; }
$t20 = ($l3 > 13);
if ($t20) { break 3; }
$t21 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 13312) === 0);
if ($t21) { break 3; }
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
$l6 = ((((($l9 & 0xFFFFFFFF)) + $l12) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l10 = $l4 & 1;
$l11 = (int)((($l2 & 255) === 4));
$l8 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l10 === 0);
if ($t22) { break 2; }
$t23 = !(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t23) { break 2; }
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t24;
$t25 = ($l3 === 9);
if ($t25) { break 1; }
$t26 = ($l3 === 32);
if ($t26) { break 1; }
$t27 = $l11;
if ($t27) { break 3; }
$t28 = ($l3 > 13);
if ($t28) { break 3; }
$t29 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 13312) === 0);
if ($t29) { break 3; }
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t30 = ($l7 !== 0);
if ($t30) { break 1; }
$t31 = ($l8 !== $l9);
if ($t31) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t32;
__storeI64($l5 + 48, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 40, $t33);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 32, $t34);
do {
do {
$t35 = ($l7 > 0);
if ($t35) { break 1; }
$t36 = ($l7 !== -5764607523034234880);
if ($t36) { break 2; }
} while (false);
F73::run(($l5 + 32) & 0xFFFFFFFF);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t37;
} while (false);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t38;
if (($addr = $l5 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t39;
if (($addr = $l5 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t40;
break 2;
} while (false);
$t41 = (($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t41) { break 2; }
$t42 = (($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t42) { break 2; }
do {
$t43 = ($l7 === $l9);
if ($t43) { break 1; }
$t44 = __loadI328S((($l12 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = (($t44 >= 0x80000000 ? $t44 - 0x100000000 : $t44) <= __s32(4294967231));
if ($t45) { break 4; }
} while (false);
do {
$t46 = ($l8 === $l9);
if ($t46) { break 1; }
$t47 = __loadI328S((($l12 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t48 = (($t47 >= 0x80000000 ? $t47 - 0x100000000 : $t47) <= __s32(4294967231));
if ($t48) { break 5; }
} while (false);
F642::run(($l5 + 8) & 0xFFFFFFFF, ($l12 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l7) ? $v64 : __sub64($l8, $l7)), 2106947255);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t49;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t50;
if (($addr = $l5 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t51;
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t52;
} while (false);
__storeI32($l0, $l3);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1053473627, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1053473627, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1053473627, 139);
throw new \RuntimeException('wasm trap: unreachable');
}
}
