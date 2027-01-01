<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F457 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !(($l3 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
do {
do {
do {
do {
do {
$t3 = (((int)(($l3 === 0))) === 0);
if ($t3) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 === 0);
if ($t5) { break 2; }
F1960::run($l0, 1);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
$t7 = ($l4 === 0);
if ($t7) { break 3; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F106::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3449520645);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t12;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t13);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 6; }
__storeI64($l5 + 8, 0);
break 6;
} while (false);
$l6 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l4 = (($l6 >> 9) & 36028797018963967);
F1960::run($l0, (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1)));
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
$t17 = !(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t17) { break 3; }
$l6 = __sub64($l3, ($l6 & -512));
$t18 = (($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t18) { break 4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t19;
$l8 = ($l4 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l7);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F106::run(($l2 + 8) & 0xFFFFFFFF, $l7, $l7, 3449520645);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t22;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t23;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t24);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$l5 = ((($l5 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = !(($l6 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t26) { break 5; }
__storeI64($l5, $l6);
break 5;
} while (false);
F1960::run($l0, 0);
break 4;
} while (false);
F48::run(1724760322, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1724760322, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1724760322, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 216, $l3);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t27;
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = !(($l3 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
do {
do {
$l5 = (int)(($l3 === 0));
$t30 = ($l5 === 0);
if ($t30) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 === 0);
if ($t32) { break 1; }
F1961::run(($l0 + 24) & 0xFFFFFFFF, 1);
do {
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t33;
$t34 = ($l4 === 0);
if ($t34) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t35;
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 !== 0);
if ($t37) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F1314::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3449520645);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t38;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t39;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t40);
__storeI64($l0 + 32, $l4);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l5);
} while (false);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 === 0);
if ($t42) { break 3; }
__storeI64($l5 + 8, 0);
break 3;
} while (false);
F48::run(1724760322, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l4 = (($l6 >> 13) & 2251799813685247);
F1961::run(($l0 + 24) & 0xFFFFFFFF, ($l5) ? 0 : ((\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1))));
$t43 = $l5;
if ($t43) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t44;
$t45 = !(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t45) { break 3; }
$l6 = __sub64($l3, ($l6 & -8192));
$t46 = (($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t46) { break 4; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t47;
$l8 = ($l4 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 !== 0);
if ($t49) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l7);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F1314::run(($l2 + 8) & 0xFFFFFFFF, $l7, $l7, 3449520645);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t50;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t51;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t52);
__storeI64($l0 + 32, $l4);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l5);
} while (false);
$l5 = ($l5 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = !(($l6 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
__storeI64($l5 + 8, $l6);
} while (false);
__storeI64($l0 + 224, $l3);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t55;
if (($addr = $l0 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t57 = !(($l3 ^ \PHP_INT_MIN) < ($t56 ^ \PHP_INT_MIN));
if ($t57) { break 6; }
$l5 = (int)(($l3 === 0));
$t58 = ($l5 === 0);
if ($t58) { break 4; }
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 === 0);
if ($t60) { break 4; }
F1962::run(($l0 + 48) & 0xFFFFFFFF, 1);
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t61;
$t62 = ($l4 === 0);
if ($t62) { break 3; }
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t63;
do {
if (($addr = $l0 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 !== 0);
if ($t65) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F1335::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3449520645);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t66;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t67;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t68);
__storeI64($l0 + 56, $l4);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l5);
} while (false);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = ($t69 === 0);
if ($t70) { break 5; }
__storeI64($l5 + 8, 0);
break 5;
} while (false);
F48::run(1724760322, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1724760322, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1724760322, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l4 = (($l6 >> 11) & 9007199254740991);
F1962::run(($l0 + 48) & 0xFFFFFFFF, ($l5) ? 0 : ((\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1))));
$t71 = $l5;
if ($t71) { break 1; }
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t72;
$t73 = !(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t73) { break 3; }
$l6 = __sub64($l3, ($l6 & -2048));
$t74 = (($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t74) { break 4; }
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t75;
$l8 = ($l4 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 !== 0);
if ($t77) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l7);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F1335::run(($l2 + 8) & 0xFFFFFFFF, $l7, $l7, 3449520645);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t78;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t79;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t80);
__storeI64($l0 + 56, $l4);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l5);
} while (false);
$l5 = ((($l5 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = !(($l6 ^ \PHP_INT_MIN) < ($t81 ^ \PHP_INT_MIN));
if ($t82) { break 1; }
__storeI64($l5, $l6);
} while (false);
__storeI64($l0 + 232, $l3);
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t83;
if (($addr = $l0 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = !(($l3 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN));
if ($t85) { break 1; }
__storeI64($l0 + 80, $l3);
} while (false);
do {
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t86;
if (($addr = $l0 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = !(($l3 ^ \PHP_INT_MIN) < ($t87 ^ \PHP_INT_MIN));
if ($t88) { break 1; }
__storeI64($l0 + 104, $l3);
} while (false);
do {
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t89;
if (($addr = $l0 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = !(($l3 ^ \PHP_INT_MIN) < ($t90 ^ \PHP_INT_MIN));
if ($t91) { break 1; }
__storeI64($l0 + 128, $l3);
} while (false);
do {
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t92;
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = !(($l3 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN));
if ($t94) { break 1; }
__storeI64($l0 + 152, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1724760322, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1724760322, 205);
throw new \RuntimeException('wasm trap: unreachable');
}
}
