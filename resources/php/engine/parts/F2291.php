<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2291 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l2 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l1 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
__storeI64($l0 + 2304, $l1);
} while (false);
$l4 = ($l0 + 1216) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F622::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1344) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F622::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1472) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F622::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1600) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F622::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1728) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F622::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1856) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F622::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1984) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
F622::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l5 = 0;
__fill($__bloodpdfEngineM, ($l2 + 240) & 0xFFFFFFFF, 0, 128);
__storeI64($l2 + 232, 0);
__storeI64($l2 + 224, 0);
__storeI64($l2 + 216, 0);
__storeI64($l2 + 192, 0);
__storeI64($l2 + 200, 0);
__storeI64($l2 + 208, 0);
__storeI64($l2 + 168, 0);
__storeI64($l2 + 176, 0);
__storeI64($l2 + 184, 0);
$l6 = ($l0 + 984) & 0xFFFFFFFF;
$l7 = ($l0 + 960) & 0xFFFFFFFF;
$l8 = ($l0 + 936) & 0xFFFFFFFF;
$l9 = ($l0 + 776) & 0xFFFFFFFF;
if (($addr = $l0 + 984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2;
if (($addr = $l0 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3;
if (($addr = $l0 + 960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t4;
if (($addr = $l0 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t5;
if (($addr = $l0 + 936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t6;
if (($addr = $l0 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l5;
$t8 = ($l16 === $l3);
if ($t8) { break 2; }
F545::run($l2, $l9, $l16);
$l5 = ($l16 + 1) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t9;
$t10 = (($l1 & 255) !== 1);
if ($t10) { continue 1; }
$l1 = (($l1 >> 32) & 4294967295);
$t11 = !(($l1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t11) { break 4; }
$t12 = !(($l1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t12) { break 3; }
$l17 = ((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t13 = __loadI32((($l14 + $l17) & 0xFFFFFFFF));
$l4 = $t13;
$t14 = __loadI32((($l12 + $l17) & 0xFFFFFFFF));
$l17 = $t14;
if (($addr = $l2 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t15;
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t16;
$t17 = F74::run(($l2 + 216) & 0xFFFFFFFF, 4, 2502992345);
__storeI6432($t17, $l1);
$t18 = F74::run(($l2 + 192) & 0xFFFFFFFF, 4, 2502992345);
__storeI32($t18, $l17);
$l1 = (\is_int($v64 = $l11 - $l4) ? $v64 : __sub64($l11, $l4));
$l19 = ((($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? 0 : $l1;
$l4 = ($l10 + ((($l4 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l1 === 0);
if ($t19) { break 2; }
$t20 = ($l19 === 0);
if ($t20) { break 7; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t21;
__storeI64($l2 + 32, $l20);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 24, $t22);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t23);
do {
do {
$t24 = ($l20 > 0);
if ($t24) { break 1; }
$t25 = ($l20 !== -5764607523034234880);
if ($t25) { break 2; }
} while (false);
F73::run(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t26 = F74::run(($l2 + 168) & 0xFFFFFFFF, 24, 2502992345);
$l17 = $t26;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t27);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t28);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t29);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F291::run(($l2 + 240) & 0xFFFFFFFF, $l16, $l18);
continue 1;
}
} while (false);
F622::run($l9);
__copy($__bloodpdfEngineM, $l9, ($l2 + 240) & 0xFFFFFFFF, 128);
do {
if (($addr = $l0 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = ($t30 === 0);
if ($t31) { break 1; }
F85::run($l14);
} while (false);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t32);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t33);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t34);
do {
if (($addr = $l0 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 === 0);
if ($t36) { break 1; }
F85::run($l12);
} while (false);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t37);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t38);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t39);
if (($addr = $l0 + 984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t40, $t41, $t42);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t43);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t44);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t45);
$l4 = ($l0 + 2112) & 0xFFFFFFFF;
F622::run($l4);
__fill($__bloodpdfEngineM, $l4, 0, 128);
if (($addr = $l0 + 2328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t46;
$t47 = ($l1 === 0);
if ($t47) { break 5; }
if (($addr = $l0 + 2336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 === 0);
if ($t49) { break 4; }
if (($addr = $l0 + 2320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t50;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l1 === 0);
if ($t51) { break 2; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
F2299::run($l4);
$l4 = ($l4 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 2328, 0);
break 5;
} while (false);
F48::run(1251496172, 95);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1251496172, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1251496172, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l0 + 2320) & 0xFFFFFFFF;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
} while (false);
if (($addr = $l0 + 2360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t52;
if (($addr = $l0 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t53;
if (($addr = $l0 + 2344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t54;
$l4 = 0;
$l1 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = ($l1 === 64);
if ($t55) { break 2; }
$t56 = !(($l1 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t56) { break 3; }
do {
$t57 = ($l20 !== 0);
if ($t57) { break 1; }
__storeI64($l2 + 56, 0);
__storeI64($l2 + 48, $l19);
__storeI32($l2 + 44, 0);
__storeI32($l2 + 40, $l17);
F527::run(($l2 + 40) & 0xFFFFFFFF, $l19, $l19, 2502992345);
if (($addr = $l2 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t58;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t59;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t60;
__storeI64($l0 + 2360, $l20);
__storeI64($l0 + 2352, $l19);
__storeI32($l0 + 2348, 0);
__storeI32($l0 + 2344, $l17);
} while (false);
__storeI32((($l17 + $l4) & 0xFFFFFFFF), 4294967295);
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F169::run(($l0 + 2368) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l2 + 368) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1251496172, 167);
throw new \RuntimeException('wasm trap: unreachable');
}
}
