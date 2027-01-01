<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1943 {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l1 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$l6 = ($l4 + 160) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 91) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
F20::run(($l4 + 32) & 0xFFFFFFFF, $l2, 0, $l3, 0);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = (((int)(($t3 === 0))) === 0);
if ($t4) { break 4; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
$t6 = __loadI6432U($l1 + 80);
$l8 = (\is_int($v64 = $l7 + $t6) ? $v64 : __add64($l7, $t6));
$t7 = (($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t7) { break 5; }
$l7 = (\is_int($v64 = $l8 + 64) ? $v64 : __add64($l8, 64));
$t8 = (($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t8) { break 6; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
F259::run(($l4 + 48) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $t9, $l8, $l7);
$l9 = ($l4 + 56) & 0xFFFFFFFF;
if (($addr = $l4 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = $t11;
if ($t12) { break 3; }
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t13);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t14);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t15);
break 2;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t16);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t17);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t18);
F284::run($l6);
} while (false);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t19;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t20;
if (($addr = $l4 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t21;
if (($addr = $l1 + 94) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 > 9);
if ($t23) { break 5; }
if (($addr = $l4 + 164) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t24;
break 6;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 200, $t25);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 192, $t26);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 184, $t27);
F64::run(($l4 + 184) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 6;
} while (false);
F45::run(549303976, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(549303976, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(549303976, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = __loadI6432U($l1 + 80);
$l13 = $t28;
$l14 = (\is_int($v64 = $l3 * $l5) ? $v64 : __mul64($l3, $l5));
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
F20::run(($l4 + 16) & 0xFFFFFFFF, $l13, 0, $l15, 0);
do {
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = (((int)(($t29 === 0))) === 0);
if ($t30) { break 1; }
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = !(($l11 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
do {
$t33 = ($l10 === 0);
if ($t33) { break 1; }
F85::run($l12);
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
F97::run(($l4 + 128) & 0xFFFFFFFF, (\is_int($v64 = $l14 * $l13) ? $v64 : __mul64($l14, $l13)));
do {
do {
$t34 = $l5;
if ($t34) { break 1; }
$l8 = 0;
__storeI64($l4 + 104, 0);
$l1 = 0;
$l16 = 0;
break 2;
} while (false);
$t35 = F267::run($l14, 1, 1098607953);
$l8 = $t35;
$t36 = F267::run($l14, 1, 1098607953);
$l7 = $t36;
__storeI32($l4 + 108, 0);
$l1 = ($l8 & 0xFFFFFFFF);
$l16 = ($l7 & 0xFFFFFFFF);
$l8 = $l14;
} while (false);
__storeI64($l4 + 120, $l14);
__storeI64($l4 + 112, $l14);
__storeI32($l4 + 104, $l16);
$l17 = (($l11 === 0)) ? 1298688 : $l12;
$l18 = ((__mul32($l5, (($l3 & 0xFFFFFFFF)))) + 1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = $l12;
$l19 = 1;
$l20 = $l14;
$l21 = $l8;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t37 = ($l13 === $l7);
if ($t37) { break 1; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
F1248::run(($l4 + 48) & 0xFFFFFFFF, $t38, $l17, $l11, $l19, (($l8 === 0)) ? 1298688 : $l1, $l8, (int)(($l7 !== 0)), $l14, $l3, ($l4 + 104) & 0xFFFFFFFF);
if (($addr = $l4 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = ($t39 === 0);
if ($t40) { break 2; }
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 96, $t41);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 88, $t42);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t43);
F64::run(($l4 + 80) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$t46 = __loadI6432U($l4 + 104);
F85::run($t46);
} while (false);
do {
$t47 = ($l21 === 0);
if ($t47) { break 1; }
F85::run($l1);
} while (false);
do {
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$t50 = __loadI6432U($l4 + 128);
F85::run($t50);
} while (false);
do {
$t51 = ($l10 === 0);
if ($t51) { break 1; }
F85::run($l12);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
do {
$t52 = ($l20 === 0);
if ($t52) { break 1; }
F85::run($l16);
} while (false);
do {
$t53 = ($l21 === 0);
if ($t53) { break 1; }
F85::run($l1);
} while (false);
do {
$t54 = ($l10 === 0);
if ($t54) { break 1; }
F85::run($l12);
} while (false);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t55;
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t56;
if (($addr = $l4 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t57;
if (($addr = $l4 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t58;
break 4;
} while (false);
if (($addr = $l4 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t59;
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t60;
F1246::run(($l4 + 128) & 0xFFFFFFFF, (($l22 === 0)) ? 1298688 : $l9, $l22);
__storeI64($l4 + 112, $l8);
__storeI32($l4 + 104, $l1);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t61;
__storeI64($l4 + 120, $l21);
if (($addr = $l4 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t62;
__storeI32($l4 + 108, $l5);
$l6 = ($l6 + $l18) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + $l15) ? $v64 : __add64($l19, $l15));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l16 = $l1;
$l20 = $l21;
$l1 = $l9;
$l5 = $l24;
$l8 = $l22;
$l21 = $l23;
continue 1;
}
} while (false);
F45::run(549303976, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F20::run($l4, $l2, 0, $l3, 0);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = (((int)(($t63 === 0))) === 0);
if ($t64) { break 2; }
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = !(($l11 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN));
if ($t66) { break 1; }
do {
$t67 = ($l10 === 0);
if ($t67) { break 1; }
F85::run($l12);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l0 + 24, $l10);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 12, $l1);
__storeI32($l0 + 8, $l12);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
} while (false);
F45::run(549303976, 130);
throw new \RuntimeException('wasm trap: unreachable');
}
}
