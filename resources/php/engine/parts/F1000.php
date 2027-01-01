<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1000 {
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
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F545::run($l4, $l0, $l1);
$l5 = ($l3 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = (($l6 & 255) !== 1);
if ($t1) { break 1; }
do {
$l6 = (($l6 >> 32) & 4294967295);
if (($addr = $l0 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = (($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
F48::run(1179602771, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t4;
$l8 = ($l6 & 0xFFFFFFFF);
$t5 = __loadI32((($l1 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t6 = ($t5 === $l5);
if ($t6) { break 3; }
if (($addr = $l0 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
$t8 = !(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
if (($addr = $l0 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t9;
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t10;
do {
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l9);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, $l10);
F527::run(($l4 + 88) & 0xFFFFFFFF, $l9, $l9, 2359205543);
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 176, $t15);
__storeI64($l0 + 168, $l6);
__storeI32($l0 + 164, 0);
__storeI32($l0 + 160, $l10);
} while (false);
$l12 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l10 + $l12) & 0xFFFFFFFF), $l11);
do {
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l7);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, $l1);
F527::run(($l4 + 88) & 0xFFFFFFFF, $l7, $l7, 2359205543);
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t18;
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t19;
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 200, $t20);
__storeI64($l0 + 192, $l6);
__storeI32($l0 + 188, 0);
__storeI32($l0 + 184, $l1);
} while (false);
$l8 = ($l0 + 208) & 0xFFFFFFFF;
__storeI32((($l1 + $l12) & 0xFFFFFFFF), $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l3 === 0);
if ($t21) { break 5; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
__storeI64($l4 + 56, $l6);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 48, $t23);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 40, $t24);
do {
do {
$t25 = ($l6 > 0);
if ($t25) { break 1; }
$t26 = ($l6 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l4 + 40) & 0xFFFFFFFF);
} while (false);
$t27 = F74::run($l8, 24, 2359205543);
$l5 = $t27;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t28);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t29);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t30);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t31;
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t32;
$t33 = F74::run(($l0 + 160) & 0xFFFFFFFF, 4, 2359205543);
__storeI6432($t33, $l6);
$t34 = F74::run(($l0 + 184) & 0xFFFFFFFF, 4, 2359205543);
__storeI32($t34, $l5);
$l8 = ($l0 + 208) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l3 === 0);
if ($t35) { break 2; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t36;
__storeI64($l4 + 32, $l6);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 24, $t37);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t38);
do {
do {
$t39 = ($l6 > 0);
if ($t39) { break 1; }
$t40 = ($l6 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F73::run(($l4 + 16) & 0xFFFFFFFF);
} while (false);
$t41 = F74::run($l8, 24, 2359205543);
$l5 = $t41;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t42);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t43);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t44);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F291::run($l0, $l1, ($l7 & 0xFFFFFFFF));
break 3;
} while (false);
F48::run(1179602771, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = !(($l6 ^ \PHP_INT_MIN) < ($t45 ^ \PHP_INT_MIN));
if ($t46) { break 2; }
if (($addr = $l0 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t48 = __loadI32((($t47 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t48;
$l8 = (($l5 * 24) & 0xFFFFFFFF);
$l6 = $l5;
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t49;
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t50;
if (($addr = $l0 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t51;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l3 === 0);
if ($t52) { break 2; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t53;
__storeI64($l4 + 80, $l7);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t54);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 64, $t55);
do {
do {
$t56 = ($l7 > 0);
if ($t56) { break 1; }
$t57 = ($l7 !== -5764607523034234880);
if ($t57) { break 2; }
} while (false);
F73::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
$t58 = !(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t58) { break 4; }
do {
$t59 = ($l13 !== 0);
if ($t59) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l9);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, $l1);
F1304::run(($l4 + 88) & 0xFFFFFFFF, $l9, $l9, 2359205543);
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t60;
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t61;
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t62;
__storeI64($l0 + 224, $l13);
__storeI64($l0 + 216, $l9);
__storeI32($l0 + 212, 0);
__storeI32($l0 + 208, $l1);
} while (false);
do {
$l5 = ($l1 + $l8) & 0xFFFFFFFF;
$t63 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run($l5);
} while (false);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t65);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t66);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t67);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l8 = ($l8 + 24) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1179602771, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1179602771, 32);
throw new \RuntimeException('wasm trap: unreachable');
}
}
