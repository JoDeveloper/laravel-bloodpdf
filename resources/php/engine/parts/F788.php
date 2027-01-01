<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F788 {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 3236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l0 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
if (($addr = $l0 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
$l7 = ((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l7 : $l8;
$l9 = ((($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l7;
$l10 = ((int)(($l2 !== 2294967296))) & ((int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < __s32(0))));
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
$l12 = ($l0 + 2144) & 0xFFFFFFFF;
$l13 = ($l0 + 1304) & 0xFFFFFFFF;
$l14 = ($l0 + 2808) & 0xFFFFFFFF;
$l15 = ($l0 + 2616) & 0xFFFFFFFF;
$l16 = ($l1 & 0xFFFFFFFF);
$l2 = (($l16 * 920) & 0xFFFFFFFF);
$l16 = (($l16 * 248) & 0xFFFFFFFF);
$l17 = ((($l6 + 24) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ($l6 + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l9 === $l1);
if ($t6) { break 2; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
$t8 = !(($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t9;
$t10 = __loadI64((((($l19 + $l2) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$t11 = ($t10 === 0);
if ($t11) { break 1; }
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l7);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 104, $l19);
F559::run(($l6 + 104) & 0xFFFFFFFF, $l7, $l7, 1760136909);
if (($addr = $l6 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t14;
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t15;
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t16);
__storeI64($l0 + 2648, $l7);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l19);
} while (false);
$l19 = ($l19 + $l2) & 0xFFFFFFFF;
$l20 = ($l19 + 592) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
__storeI64($l20, 0);
$l20 = ($l19 + 600) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t18;
__storeI64($l20, 0);
$l19 = ($l19 + 608) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t19;
__storeI64($l19, 0);
__storeI64($l6 + 96, $l21);
__storeI64($l6 + 88, $l8);
__storeI64($l6 + 80, $l7);
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
F452::run($l14, 0);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = !(($l1 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN));
if ($t22) { break 5; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F755::run(($l6 + 48) & 0xFFFFFFFF, ($t23 + $l2) & 0xFFFFFFFF);
F330::run($l14, ($l6 + 80) & 0xFFFFFFFF, $l13, $l12, $l11, $l15, $l3, $l4, $l5, ($l6 + 48) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t24;
$t25 = ($l8 === 0);
if ($t25) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = !(($l1 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN));
if ($t27) { break 7; }
if (($addr = $l0 + 2880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t28;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($t29 + $l2) & 0xFFFFFFFF;
$t30 = __loadF64((($l20 + 472) & 0xFFFFFFFF));
$l22 = $t30;
$t31 = __loadF64((($l20 + 464) & 0xFFFFFFFF));
$l23 = $t31;
if (($addr = $l0 + 3260) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t32;
do {
if (($addr = $l0 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 !== 0);
if ($t34) { break 1; }
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l8);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 104, $l19);
F757::run(($l6 + 104) & 0xFFFFFFFF, $l8, $l8, 1760136909);
if (($addr = $l6 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t35;
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t36;
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2896, $t37);
__storeI64($l0 + 2888, $l8);
__storeI32($l0 + 2884, 0);
__storeI32($l0 + 2880, $l19);
} while (false);
$t38 = F758::run($l0, $l19, $l23, $l22, $l14, $l3, $l20);
$l19 = $t38;
if (($addr = $l0 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t39;
do {
do {
do {
$t40 = ($l10 === 0);
if ($t40) { break 1; }
$t41 = !(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t41) { break 11; }
__storeI64($l17, 0);
__storeI64($l17 + 8, 0);
__storeI32($l6 + 24, $l19);
if (($addr = $l0 + 2952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t42;
$l20 = ($l6 + 24) & 0xFFFFFFFF;
$l24 = 120;
if (($addr = $l0 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = ($t43 === 0);
if ($t44) { break 2; }
break 3;
} while (false);
$t45 = !(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t45) { break 11; }
__storeI64($l18, 0);
__storeI64($l18 + 8, 0);
__storeI32($l6, $l19);
if (($addr = $l0 + 2952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t46;
$l20 = $l6;
$l24 = 144;
if (($addr = $l0 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = (((int)(($t47 === 0))) === 0);
if ($t48) { break 2; }
} while (false);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l8);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 104, $l19);
F759::run(($l6 + 104) & 0xFFFFFFFF, $l8, $l8, 1760136909);
if (($addr = $l6 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t49;
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t50;
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2968, $t51);
__storeI64($l0 + 2960, $l8);
__storeI32($l0 + 2956, 0);
__storeI32($l0 + 2952, $l19);
} while (false);
F760::run(((($l19 + $l24) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF, $l20);
} while (false);
F458::run($l15, $l7);
} while (false);
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$l2 = ($l2 + 920) & 0xFFFFFFFF;
$l16 = ($l16 + 248) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
return;
} while (false);
F48::run(880068454, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 121);
throw new \RuntimeException('wasm trap: unreachable');
}
}
