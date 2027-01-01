<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1262 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l10 = 0;
do {
$l11 = (int)(($l1 === 0));
$t0 = $l11;
if ($t0) { break 1; }
$t1 = F292::run($l1, 1, 3253753787);
$l10 = ($t1 & 0xFFFFFFFF);
$l12 = ($l1 & 0xFFFFFFFF);
$t2 = ($l12 === 0);
if ($t2) { break 1; }
__fill($__bloodpdfEngineM, $l10, 1, $l12);
} while (false);
$l13 = 0;
$l14 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l13 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l1 === $l13);
if ($t3) { break 2; }
$t4 = ($l7 === $l13);
if ($t4) { break 5; }
do {
do {
$t5 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t6 = $t5;
if ($t6) { break 1; }
$t7 = !(($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t7) { break 6; }
$t8 = __loadI328U((($l2 + $l12) & 0xFFFFFFFF));
$t9 = $t8;
if ($t9) { break 2; }
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
__storeI328((($l10 + $l12) & 0xFFFFFFFF), 0);
$l14 = 1;
continue 2;
} while (false);
break;
}
$t10 = (($l14 & 1) === 0);
if ($t10) { break 4; }
$l15 = $l8 - $l9;
$l16 = 0;
$l8 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l16 === 64);
if ($t11) { break 4; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = 0.0;
$l17 = 0;
$l18 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l17 & 0xFFFFFFFF);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l14;
$l13 = $l17;
$t12 = ($l1 === $l13);
if ($t12) { break 2; }
$t13 = ($l7 === $l13);
if ($t13) { break 3; }
$l14 = ($l12 + 1) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t14 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t15 = $t14;
if ($t15) { continue 1; }
break;
}
do {
$t16 = __loadI328U((($l10 + $l12) & 0xFFFFFFFF));
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = __loadF64((($l0 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $l18 - $t18;
continue 6;
} while (false);
$t19 = (($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t19) { break 4; }
F48::run(1626876893, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0.0;
$t20 = ($l18 <= (0.0));
if ($t20) { break 8; }
$t21 = ($l9 <= (0.0));
if ($t21) { break 8; }
do {
do {
$t22 = ($l9 < (1.0));
if ($t22) { break 1; }
$t23 = ($l9 != $l9);
if ($t23) { break 1; }
$t24 = ($l9 != (1.0));
if ($t24) { break 2; }
} while (false);
$l9 = 1.0;
} while (false);
$l8 = __fdiv($l18, $l9);
$l19 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l13 & 0xFFFFFFFF);
$l12 = ($l10 + $l14) & 0xFFFFFFFF;
$l20 = ($l14 << (3 & 31)) & 0xFFFFFFFF;
$l14 = ($l4 + $l20) & 0xFFFFFFFF;
$l20 = ($l0 + $l20) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l1 === $l13);
if ($t25) { break 2; }
do {
do {
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = $t26;
if ($t27) { break 1; }
$t28 = !(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t28) { break 7; }
do {
do {
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t29;
$t30 = (((int)(($l9 >= (0.0)))) === 0);
if ($t30) { break 1; }
$t31 = ($l9 != (0.0));
if ($t31) { break 2; }
} while (false);
$l9 = 0.0;
} while (false);
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t33 = (($l8 * $l9) < ($t32 + (-0.0001)));
if ($t33) { break 2; }
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l20 = ($l20 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l19 = 1;
__storeI328($l12, 1);
continue 2;
} while (false);
break;
}
$t34 = $l19 & 1;
if ($t34) { continue 5; }
break 8;
} while (false);
F48::run(1626876893, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t35 = __loadF64((($l4 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t35;
$t36 = (((int)(($l8 >= (0.0)))) === 0);
if ($t36) { break 1; }
$t37 = ($l8 != (0.0));
if ($t37) { break 2; }
} while (false);
$l8 = 0.0;
} while (false);
$l9 = $l9 + $l8;
continue 1;
}
break;
}
} while (false);
F48::run(1626876893, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = 0;
$l21 = 0;
$l9 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l17 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l14;
$l13 = $l17;
$t38 = ($l1 === $l13);
if ($t38) { break 2; }
$t39 = ($l7 === $l13);
if ($t39) { break 3; }
$l14 = ($l12 + 1) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t40 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t41 = $t40;
if ($t41) { continue 1; }
break;
}
do {
$t42 = __loadI328U((($l10 + $l12) & 0xFFFFFFFF));
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$t44 = __loadF64((($l0 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $l15 - $t44;
continue 9;
} while (false);
$t45 = (($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t45) { break 7; }
F48::run(1626876893, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = !((1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t46) { break 5; }
$t47 = (((int)(($l9 >= (1.0)))) === 0);
if ($t47) { break 5; }
$t48 = (((int)(($l15 > (0.0)))) === 0);
if ($t48) { break 5; }
$t49 = F1251::run($l15 * (85.33333333333333));
$l17 = __sat_s64($t49);
$l22 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l13 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = ($l1 === $l13);
if ($t50) { break 10; }
$t51 = ($l7 === $l13);
if ($t51) { break 4; }
do {
do {
$t52 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t53 = $t52;
if ($t53) { break 1; }
$t54 = __loadI328U((($l10 + $l12) & 0xFFFFFFFF));
$t55 = ($t54 !== 1);
if ($t55) { break 2; }
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t56 = !(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t56) { break 4; }
do {
do {
$l12 = ($l12 << (3 & 31)) & 0xFFFFFFFF;
$t57 = __loadF64((($l4 + $l12) & 0xFFFFFFFF));
$l8 = $t57;
$t58 = (((int)(($l8 >= (0.0)))) === 0);
if ($t58) { break 1; }
$t59 = ($l8 != (0.0));
if ($t59) { break 2; }
} while (false);
$l8 = 0.0;
} while (false);
$l3 = $l17;
do {
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$t60 = ($l22 === $l21);
if ($t60) { break 1; }
$l3 = $l17;
$t61 = ($l9 <= $l8);
if ($t61) { break 1; }
$l3 = __sat_s64((\floor((__fdiv(($l8 * ((float)$l17)), $l9)))));
} while (false);
$t62 = (int)(($l17 < $l3));
$l17 = (\is_int($v64 = $l17 - $l3) ? $v64 : __sub64($l17, $l3));
$t63 = ($t62 !== ((int)(($l17 < 0))));
if ($t63) { break 5; }
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l9 = $l9 - $l8;
$l8 = ((float)$l3) * (0.01171875);
$l12 = ($l0 + $l12) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t65 = (((int)(($l8 > $t64))) === 0);
if ($t65) { continue 1; }
__storeF64($l12, $l8);
continue 1;
}
} while (false);
F48::run(1626876893, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1626876893, 264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t66 = $l11;
if ($t66) { break 1; }
F85::run($l10);
} while (false);
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l1 === $l13);
if ($t67) { break 7; }
do {
$t68 = ($l7 === $l13);
if ($t68) { break 1; }
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$t70 = $t69;
if ($t70) { break 1; }
$t71 = !(($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t71) { break 4; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$t73 = ($t72 !== 1);
if ($t73) { break 1; }
$t74 = !(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t74) { break 5; }
do {
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t75;
$t76 = (((int)(($l9 >= (0.0)))) === 0);
if ($t76) { break 1; }
$t77 = ($l9 != (0.0));
if ($t77) { break 2; }
} while (false);
$l9 = 0.0;
} while (false);
$t78 = F619::run($l8 * $l9);
$l9 = $t78;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t80 = (((int)(($l9 > $t79))) === 0);
if ($t80) { break 1; }
__storeF64($l0, $l9);
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1626876893, 298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t81 = __loadF64((($l4 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t81;
$t82 = (((int)(($l18 >= (0.0)))) === 0);
if ($t82) { break 1; }
$t83 = ($l18 != (0.0));
if ($t83) { break 2; }
} while (false);
$l18 = 0.0;
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l9 = $l9 + $l18;
continue 1;
}
} while (false);
$t84 = $l11;
if ($t84) { break 1; }
F85::run($l10);
} while (false);
}
}
