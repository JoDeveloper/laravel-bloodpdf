<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1469 {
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
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 0);
__storeI64($l4 + 48, 0);
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = F1616::run((($l6 === 0)) ? 1298688 : $l5, $l6);
$l7 = $t2;
do {
do {
do {
do {
do {
do {
do {
$t3 = (($l2 & 1) === 0);
if ($t3) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
F1600::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l8);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
if (($addr = $l4 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t8;
do {
do {
do {
if (($addr = $l1 + 300) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = __loadI64((($l1 + 200) & 0xFFFFFFFF));
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l12 = 1;
break 2;
} while (false);
$t13 = $l3 & 1;
if ($t13) { break 2; }
$t14 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$t15 = ($t14 === 0);
if ($t15) { break 2; }
$l12 = 0;
} while (false);
$l13 = 0.0;
do {
$l14 = $l2 & 1;
$t16 = ($l14 === 0);
if ($t16) { break 1; }
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = __fdiv(($t17 * (1000.0)), $t18);
} while (false);
$l15 = 0;
$l16 = 0;
$l17 = $l3 & 1;
$l18 = 0;
$l3 = 0;
$l7 = 0;
$l2 = 0;
$l19 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t19 = ($l8 === $l16);
if ($t19) { break 1; }
do {
$t20 = $l17;
if ($t20) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = (($l16 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN));
if ($t22) { break 3; }
} while (false);
$l20 = 0;
$t23 = $l15 & 1;
if ($t23) { break 3; }
$l15 = 0;
break 4;
} while (false);
do {
$t24 = ($l9 === 0);
if ($t24) { break 1; }
F85::run($l11);
} while (false);
do {
$t25 = (($l2 & 1) === 0);
if ($t25) { break 1; }
F98::run($l0, 1094878, 5);
} while (false);
do {
$t26 = (($l15 & 1) === 0);
if ($t26) { break 1; }
F98::run($l0, 1093995, 5);
} while (false);
$t27 = (((int)(((\abs($l19)) > (0.001)))) === 0);
if ($t27) { break 7; }
F98::run($l0, 1093931, 5);
break 7;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI328U((($t28 + $l7) & 0xFFFFFFFF));
$l20 = $t29;
$t30 = (($l15 & 1) === $l20);
if ($t30) { break 2; }
} while (false);
do {
$t31 = (($l2 & 1) === 0);
if ($t31) { break 1; }
F98::run($l0, 1094878, 5);
} while (false);
F98::run($l0, ($l20) ? 1093974 : 1093995, 5);
$l2 = 0;
$l15 = $l20;
} while (false);
$l21 = 0.0;
do {
$t32 = ($l12 === 0);
if ($t32) { break 1; }
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = !(($l16 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t37 = __loadF32((($t36 + $l18) & 0xFFFFFFFF));
$l21 = __fdiv(($t35 * $t37), (1000.0));
} while (false);
do {
do {
do {
do {
$t38 = (((int)(((\abs(($l21 - $l19))) > (0.001)))) === 0);
if ($t38) { break 1; }
do {
$t39 = (($l2 & 1) === 0);
if ($t39) { break 1; }
F98::run($l0, 1094878, 5);
} while (false);
F729::run($l0, $l21);
F98::run($l0, 1093932, 4);
$l19 = $l21;
break 2;
} while (false);
$t40 = $l2 & 1;
if ($t40) { break 2; }
} while (false);
F98::run($l0, 1068337, 2);
break 2;
} while (false);
F99::run($l0, 60);
} while (false);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t42 = __loadI3216U((($t41 + $l3) & 0xFFFFFFFF));
F1629::run($l0, $t42);
F99::run($l0, 62);
do {
$l22 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$t43 = !(($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t43) { break 1; }
$l23 = 0.0;
$l21 = 0.0;
do {
$t44 = !(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t44) { break 1; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t45;
} while (false);
do {
$t46 = ($l14 === 0);
if ($t46) { break 1; }
$t47 = !(($l16 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t47) { break 7; }
$t48 = __loadI328U((($l11 + $l7) & 0xFFFFFFFF));
$l23 = ($t48) ? $l13 : (0.0);
} while (false);
$l21 = $l21 + $l23;
$t49 = (((int)(((\abs($l21)) > (0.001)))) === 0);
if ($t49) { break 1; }
F99::run($l0, 32);
F729::run($l0, -$l21);
F99::run($l0, 32);
} while (false);
$l18 = ($l18 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 2) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l2 = 1;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l16 = $l22;
continue 1;
}
} while (false);
do {
do {
do {
$t50 = $l7 & 1;
if ($t50) { break 1; }
$t51 = $l2 & 1;
if ($t51) { break 2; }
do {
$t52 = ($l9 === 0);
if ($t52) { break 1; }
F85::run($l11);
} while (false);
F99::run($l0, 60);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1626::run($l0, (($l8 === 0)) ? 1298688 : $t53, $l8);
F98::run($l0, 1094119, 5);
break 5;
} while (false);
$l23 = 0.0;
$t54 = (($l2 & 1) === 0);
if ($t54) { break 2; }
} while (false);
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = __fdiv(($t55 * (1000.0)), $t56);
} while (false);
F98::run($l0, 1068337, 2);
$l24 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$t57 = (($l8 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t57) { break 4; }
$l25 = 0;
$l7 = $l2 & 1;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l25 & 0xFFFFFFFF);
$l3 = ($l11 + $l18) & 0xFFFFFFFF;
$l2 = ($l5 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l22;
$t58 = ($l24 === $l16);
if ($t58) { break 2; }
$l19 = 0.0;
$l21 = 0.0;
do {
$t59 = !(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t59) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t60;
} while (false);
do {
$t61 = ($l7 === 0);
if ($t61) { break 1; }
$t62 = !(($l16 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t62) { break 9; }
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$l19 = ($t63) ? $l23 : (0.0);
} while (false);
$l22 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l21 = $l21 + $l19;
$t64 = (((int)(((\abs($l21)) > (0.001)))) === 0);
if ($t64) { continue 1; }
break;
}
$t65 = !(($l16 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t65) { break 8; }
$t66 = (($l22 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t66) { break 8; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1626::run($l0, ($t67 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, (\is_int($v64 = $l22 - $l25) ? $v64 : __sub64($l22, $l25)));
F98::run($l0, 1093514, 2);
F729::run($l0, -$l21);
F98::run($l0, 1068468, 2);
$l25 = $l22;
continue 2;
} while (false);
break;
}
do {
$t68 = ($l9 === 0);
if ($t68) { break 1; }
F85::run($l11);
} while (false);
$t69 = (($l8 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t69) { break 7; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1626::run($l0, (($l8 === 0)) ? 1298688 : (($t70 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), (\is_int($v64 = $l8 - $l25) ? $v64 : __sub64($l8, $l25)));
F98::run($l0, 1094870, 6);
break 2;
} while (false);
do {
$t71 = $l7 & 1;
if ($t71) { break 1; }
F1631::run($l0, ($l1 + 120) & 0xFFFFFFFF);
F98::run($l0, 1094120, 4);
break 2;
} while (false);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 0);
if (($addr = $l1 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t73;
$l2 = (int)(($l16 < -6917529027641081856));
__storeI32($l4, ($l2) ? (($l1 + 120) & 0xFFFFFFFF) : $t72);
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, ($l2) ? (((($l16 >> 56) & 255)) & 31) : $t74);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t75 = F719::run($l4);
$l1 = $t75;
$t76 = ($l1 === 1114112);
if ($t76) { break 2; }
$t77 = F74::run(($l4 + 24) & 0xFFFFFFFF, 4, 1719449387);
__storeI32($t77, $l1);
continue 1;
}
} while (false);
F98::run($l0, 1089961, 2);
$l22 = 0;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t78;
$l16 = $l10;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t79;
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l22;
$t80 = ($l16 === 0);
if ($t80) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1632::run($l0, $t81);
do {
$l22 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t82 = !(($l22 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t82) { break 1; }
$t83 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t83) { break 1; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t84;
$t85 = (((int)(((\abs($l21)) > (0.001)))) === 0);
if ($t85) { break 1; }
F98::run($l0, 1093911, 2);
F729::run($l0, -$l21);
F98::run($l0, 1089976, 2);
} while (false);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 === 0);
if ($t87) { break 1; }
F85::run($l2);
} while (false);
F98::run($l0, 1094877, 6);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
F48::run(859724693, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(859724693, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(859724693, 283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(859724693, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(859724693, 325);
throw new \RuntimeException('wasm trap: unreachable');
}
}
