<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F990 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l13 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 200, 0);
__storeI64($l13 + 192, 0);
__storeI64($l13 + 184, 0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = (\is_int($v64 = $t0 + 1) ? $v64 : __add64($t0, 1));
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t1 + 4294967216) & 0xFFFFFFFF;
$l16 = ($l13 + 40) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$t2 = ($l14 === 0);
if ($t2) { break 2; }
$l15 = ($l15 + 80) & 0xFFFFFFFF;
$t3 = F66::run($l15, 1240648);
$t4 = (($t3 & 1) === 0);
if ($t4) { continue 1; }
break;
}
__storeI64($l13 + 232, 0);
__storeI64($l13 + 240, 0);
__storeI64($l13 + 248, 0);
F545::run($l13, $l5, $l4);
$l14 = 1;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t5;
$t6 = (($l21 & 255) !== 1);
if ($t6) { break 3; }
$l21 = (($l21 >> 32) & 4294967295);
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = (($l21 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
F48::run(359610531, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l5 + 256, 1);
$t9 = F987::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l13 + 184) & 0xFFFFFFFF, 0, $l12);
if (($addr = $l13 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F323::run($t10, $t11, $t12);
__storeI328($l5 + 256, 0);
break 5;
} while (false);
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = !(($l21 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
if (($addr = $l5 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t16 = __loadI32((($t15 + $l22) & 0xFFFFFFFF));
$l15 = $t16;
$l18 = $l15;
$l15 = (($l15 * 24) & 0xFFFFFFFF);
if (($addr = $l5 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadI6432U((($t17 + $l22) & 0xFFFFFFFF));
$l21 = $t18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l21 === 0);
if ($t19) { break 2; }
if (($addr = $l5 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = !(($l18 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t21) { break 5; }
if (($addr = $l5 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($t22 + $l15) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 208, $t23);
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 216, $t24);
if (($addr = $l22 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t25;
__storeI64($l13 + 224, $l17);
do {
do {
$t26 = ($l17 > 0);
if ($t26) { break 1; }
$t27 = ($l17 !== -5764607523034234880);
if ($t27) { break 2; }
} while (false);
F73::run(($l13 + 208) & 0xFFFFFFFF);
} while (false);
$t28 = F74::run(($l13 + 232) & 0xFFFFFFFF, 24, 719221063);
$l22 = $t28;
if (($addr = $l13 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t29);
if (($addr = $l13 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t30);
if (($addr = $l13 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t31);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l13 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t32;
if (($addr = $l13 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t33;
if (($addr = $l13 + 236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t34;
if (($addr = $l13 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t35;
} while (false);
$l23 = ($l13 + 104) & 0xFFFFFFFF;
$l22 = ((($l13 + 16) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l15 = $l20;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = !(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t36) { break 2; }
F998::run(($l13 + 96) & 0xFFFFFFFF, $l5, $l15);
do {
do {
if (($addr = $l13 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
if (($addr = $l13 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t39;
F972::run($l23);
$t40 = (($l24 & 1) === 0);
if ($t40) { break 2; }
} while (false);
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t41;
__storeI64($l13 + 32, $l21);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 24, $t42);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t43);
do {
do {
$t44 = ($l21 > 0);
if ($t44) { break 1; }
$t45 = ($l21 !== -5764607523034234880);
if ($t45) { break 2; }
} while (false);
F73::run(($l13 + 16) & 0xFFFFFFFF);
} while (false);
$t46 = __loadI64((($l15 + 40) & 0xFFFFFFFF));
__storeI64($l16 + 16, $t46);
$t47 = __loadI64((($l15 + 32) & 0xFFFFFFFF));
__storeI64($l16 + 8, $t47);
$t48 = __loadI64((($l15 + 24) & 0xFFFFFFFF));
__storeI64($l16, $t48);
do {
do {
if (($addr = $l13 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t49;
$t50 = ($l21 > 0);
if ($t50) { break 1; }
$t51 = ($l21 !== -5764607523034234880);
if ($t51) { break 2; }
} while (false);
F73::run($l16);
} while (false);
__storeI328($l22 + 24, 0);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t52 = F74::run($l2, 80, 3618188365);
__copy($__bloodpdfEngineM, $t52, ($l13 + 16) & 0xFFFFFFFF, 80);
} while (false);
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
$l15 = ($l15 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l5 + 128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 !== 1);
if ($t54) { break 1; }
F999::run(($l5 + 128) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 152, $l17);
__storeI64($l5 + 144, $l18);
__storeI32($l5 + 140, $l19);
__storeI32($l5 + 136, $l20);
__storeI328($l5 + 128, 1);
$t55 = F987::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l13 + 184) & 0xFFFFFFFF, 0, $l12);
if (($addr = $l13 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F323::run($t56, $t57, $t58);
if (($addr = $l5 + 128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t59;
__storeI328($l5 + 128, 0);
$t60 = ($l15 === 0);
if ($t60) { break 3; }
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t61;
if (($addr = $l5 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t62;
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t63;
F1000::run($l5, $l4, (($l14 === 0)) ? 1298688 : $l15, $l14);
F344::run($l15, $l14, $l21);
break 3;
} while (false);
F48::run(359610531, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(359610531, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l13 + 256) & 0xFFFFFFFF;
}
}
