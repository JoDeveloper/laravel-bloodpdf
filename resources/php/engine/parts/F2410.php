<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2410 {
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$t0 = F267::run($l2, 1, 3221789689);
$l6 = $t0;
F78::run($l4, 0, 0, 0, 4, $l2, 0, 3221789689);
__storeI64($l4 + 32, 0);
__storeI32($l4 + 28, 0);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 40, $t1);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l4 + 24, $t2);
$l7 = $l2;
$l8 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l7 === 0);
if ($t3) { break 2; }
do {
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = F74::run(($l4 + 24) & 0xFFFFFFFF, 4, 3221789689);
__storeI32($t6, $l5);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = ($l6 & 0xFFFFFFFF);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
$l10 = ($l6 & 0xFFFFFFFF);
do {
do {
do {
$t8 = ((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
do {
do {
$t9 = $l10;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 === 0);
if ($t11) { break 4; }
$t12 = __loadI6432U($l4 + 24);
F85::run($t12);
break 4;
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t13;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
do {
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 === 0);
if ($t16) { break 1; }
F85::run($l5);
} while (false);
$t17 = !(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t17) { break 2; }
__storeI328((($l9 + $l8) & 0xFFFFFFFF), 1);
break 3;
} while (false);
$l11 = ($l2 & 0xFFFFFFFF);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
$l13 = $l12;
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t19 = ($l7 === $l6);
if ($t19) { break 1; }
$t20 = __loadI32((($l12 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t20;
$t21 = ($l14 >= $l11);
if ($t21) { break 3; }
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t22 = __loadI32((($l1 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t22;
$l8 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t23 = (((int)(($l7 === 0))) === 0);
if ($t23) { break 1; }
$l7 = 0;
break 6;
} while (false);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t24;
$t25 = ($l5 >= $l11);
if ($t25) { break 3; }
$t26 = __loadI32((($l1 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t27 = ($t26 <= $l16);
if ($t27) { break 5; }
__storeI32((($l8 + 4) & 0xFFFFFFFF), $l5);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t28 = F267::run($l6, 4, 3221789689);
$l17 = $t28;
$l16 = ($l17 & 0xFFFFFFFF);
$l8 = 0;
$l7 = $l6;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l7 === 0);
if ($t29) { break 2; }
$t30 = __loadI32((($l12 + $l8) & 0xFFFFFFFF));
$l5 = $t30;
$t31 = ($l5 >= $l11);
if ($t31) { break 3; }
$t32 = __loadI32((($l1 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32((($l16 + $l8) & 0xFFFFFFFF), $t32);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t33;
$l8 = ($l16 + 4) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l5 + $t34) & 0xFFFFFFFF;
$t35 = ($l1 < $l5);
if ($t35) { break 1; }
__storeI32($l16, $l1);
$l15 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l18 = (((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : 1;
$l7 = 0;
$l19 = 2;
$l5 = 1;
$l20 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t36 = ($l18 === $l20);
if ($t36) { break 1; }
do {
do {
do {
$t37 = !(($l19 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t37) { break 1; }
$t38 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t38) { break 8; }
$t39 = __loadI32((($l16 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t40 = __loadI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t40;
$t41 = ($t39 >= $l1);
if ($t41) { break 2; }
} while (false);
$t42 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t42) { break 6; }
$l1 = ($l16 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8, $t43);
__storeI32($l1, $l5);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
break 2;
} while (false);
__storeI32($l8, $l1);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
} while (false);
do {
$t44 = !(($l19 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t44) { break 1; }
do {
$t45 = (($l7 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t45) { break 1; }
$t46 = __loadI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t46;
break 8;
} while (false);
$t47 = __loadI32((($l16 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t48 = __loadI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t48;
$t49 = ($t47 >= $l1);
if ($t49) { break 7; }
} while (false);
$t50 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t50) { break 3; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t51;
$l13 = ($l16 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l1 + $t52) & 0xFFFFFFFF;
$t53 = ($l14 < $l1);
if ($t53) { break 2; }
__storeI32($l8, $l14);
__storeI32($l13, $l5);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
break 7;
} while (false);
$l5 = 0;
$l19 = (\is_int($v64 = $l6 + -2) ? $v64 : __add64($l6, -2));
__storeI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
do {
do {
do {
$t54 = (($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
$l8 = ((((($l10 << (2 & 31)) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$l7 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t55;
$t56 = !(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t56) { break 4; }
$t57 = __loadI32((($l16 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = ($t57 + 1) & 0xFFFFFFFF;
$t58 = ($l1 === 0);
if ($t58) { break 3; }
__storeI32($l8, $l1);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t59 = ($l6 !== $l7);
if ($t59) { continue 1; }
break;
}
} while (false);
$l7 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t60 = ($l7 < 1);
if ($t60) { break 1; }
$l8 = ($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = (($l19 < -1)) ? $l19 : -1;
$l18 = (\is_int($v64 = $l19 - $l21) ? $v64 : __sub64($l19, $l21));
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t61 = ($l19 >= 0);
if ($t61) { break 1; }
$l19 = $l21;
break 6;
} while (false);
$t62 = !(($l19 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t62) { break 4; }
do {
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 === $l5);
if ($t64) { break 1; }
$l18 = $l20;
break 6;
} while (false);
$l22 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t65 = ($l22 < $l20);
if ($t65) { break 3; }
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
$l20 = $l22;
continue 1;
}
} while (false);
do {
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 > $l3);
if ($t67) { break 1; }
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t68 = ($l6 === 0);
if ($t68) { break 1; }
$t69 = __loadI32((($l12 + $l8) & 0xFFFFFFFF));
$l5 = $t69;
$t70 = ($l5 < $l11);
if ($t70) { break 2; }
F48::run(1610894844, 405);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l17 & 4294967295);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t72 = ($t71 === 0);
if ($t72) { break 26; }
F85::run($l12);
break 26;
} while (false);
$t73 = __loadI32((($l16 + $l8) & 0xFFFFFFFF));
__storeI328((($l9 + $l5) & 0xFFFFFFFF), $t73);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t74 = F267::run(64, 4, 3221789689);
$l22 = $t74;
$l13 = ($l22 & 0xFFFFFFFF);
$l7 = $l6;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t75 = ($l7 === 0);
if ($t75) { break 2; }
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t76;
$l8 = ($l13 + ((((($l8 < 63)) ? $l8 : 63) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t77 + 1) & 0xFFFFFFFF;
$t78 = ($l5 === 0);
if ($t78) { break 3; }
__storeI32($l8, $l5);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l17 & 4294967295);
$l20 = $l3;
$l7 = (\is_int($v64 = $l20 + -63) ? $v64 : __add64($l20, -63));
$l16 = ($l13 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l16 + 4) & 0xFFFFFFFF;
$l18 = (($l3 + 1) & 0xFFFFFFFF);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t79 = ($l7 !== 0);
if ($t79) { break 1; }
$l8 = ($l13 + 4) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = ($l7 === -1);
if ($t80) { break 4; }
$t81 = __loadI6432U($l8);
$l19 = __add64($l15, ($t81 << ($l7 & 63)));
$t82 = (($l19 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t82) { break 5; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l15 = $l19;
continue 1;
}
} while (false);
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t83;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l5 + $t84) & 0xFFFFFFFF;
$t85 = ($l1 < $l5);
if ($t85) { break 4; }
__storeI32($l16, $l1);
__storeI32($l8, 0);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l19 = 1 << ($l20 & 63);
$l20 = (($l3 + 4294967295) & 0xFFFFFFFF);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t86 = ($l15 !== $l19);
if ($t86) { break 1; }
$l16 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l7 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = ($l7 === $l18);
if ($t87) { break 3; }
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l8 = ($l16 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l7 & 0xFFFFFFFF);
$t88 = __loadI6432U((($l13 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t88;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t89 = (((int)(($l7 === 0))) === 0);
if ($t89) { break 1; }
$l7 = $l15;
continue 3;
} while (false);
do {
$t90 = ($l6 === 0);
if ($t90) { break 1; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t91;
$t92 = ($l5 >= $l11);
if ($t92) { break 4; }
__storeI328((($l9 + $l5) & 0xFFFFFFFF), $l1);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
F45::run(1610894844, 602);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 605);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l22 & 4294967295);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = ($t93 === 0);
if ($t94) { break 30; }
F85::run($l12);
break 30;
} while (false);
do {
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t95;
$l5 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t96 = ($l5 > $l8);
if ($t96) { break 1; }
__storeI32($l16, $l5);
$l8 = $l16;
$l7 = $l20;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t97 = ($l7 === 0);
if ($t97) { break 2; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l5 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l8 = $l1;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t98;
$t99 = ($l5 === 0);
if ($t99) { continue 1; }
break;
}
__storeI32($l1, ($l5 + 4294967295) & 0xFFFFFFFF);
$l5 = ($l1 + 4) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t100;
$l1 = ($l8 + 2) & 0xFFFFFFFF;
$t101 = ($l1 < $l8);
if ($t101) { break 4; }
__storeI32($l5, $l1);
} while (false);
$l7 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$t102 = (($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t102) { break 4; }
$l15 = $l7;
continue 2;
} while (false);
break;
}
F45::run(1610894844, 517);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 558);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 576);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 487);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 464);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 445);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 343);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l16 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t103 = ($l7 <= $l18);
if ($t103) { break 2; }
$t104 = !(($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t104) { break 3; }
__storeI32($l8, $l5);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
continue 1;
}
} while (false);
$t105 = ((__add64($l18, 4611686018427387904)) <= -1);
if ($t105) { break 3; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t106 = ($l5 === 0);
if ($t106) { break 4; }
$l7 = $l18 << (1 & 63);
continue 2;
} while (false);
break;
}
F48::run(1610894844, 360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 381);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 386);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 281);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 282);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t107;
$l1 = ($l13 + $l1) & 0xFFFFFFFF;
$t108 = ($l1 >= $l13);
if ($t108) { break 1; }
F45::run(1610894844, 238);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l8, $l1);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 1;
}
} while (false);
F45::run(1610894844, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32((($l12 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l7 = $l15;
continue 1;
}
} while (false);
F48::run(1610894844, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
