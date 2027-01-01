<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2723 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = $l2 & 255;
do {
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < (10000000000000000 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l5 = __add64((__add64((((int)(__ltu64($l1, -8446744073709551616)))), (((int)(__ltu64($l1, 1000000000000000000)))))), (((int)((($l1 ^ \PHP_INT_MIN) < (100000000000000000 ^ \PHP_INT_MIN))))));
$l6 = (\is_int($v64 = 20 - $l5) ? $v64 : __sub64(20, $l5));
$l7 = ($l5 & 0xFFFFFFFF);
$l8 = ((__divu64($l1, 10000000000000000)) & 0xFFFFFFFF);
break 2;
} while (false);
$l8 = 0;
$t1 = F2616::run($l1);
$l6 = $t1;
$l7 = 0;
} while (false);
F2724::run(($l3 + 24) & 0xFFFFFFFF, $l0, (\is_int($v64 = $l6 + $l4) ? $v64 : __add64($l6, $l4)));
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2;
do {
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
$t5 = !(($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
__storeI64($l0 + 8, $l10);
$l5 = $l10;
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
do {
$t6 = (($l2 & 255) === 0);
if ($t6) { break 1; }
$t7 = !(($l9 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t8;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t11;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t13);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI328((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
} while (false);
$l9 = (\is_int($v64 = $l9 + $l4) ? $v64 : __add64($l9, $l4));
do {
$t14 = ((99999999 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
F2628::run(($l3 + 40) & 0xFFFFFFFF, ($l1 & 0xFFFFFFFF), $l6);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
do {
$t16 = ($l6 !== 8);
if ($t16) { break 1; }
$t17 = (($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t17) { break 4; }
$t18 = __ltu64(((\is_int($v64 = $l5 + -8) ? $v64 : __add64($l5, -8))), $l9);
if ($t18) { break 4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t19;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t22;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t23;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t24);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI64((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
break 10;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t25;
$t26 = ((3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t26) { break 7; }
do {
$t27 = (($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
$t28 = !__ltu64(((\is_int($v64 = $l5 + -2) ? $v64 : __add64($l5, -2))), $l9);
if ($t28) { break 9; }
} while (false);
F48::run(1626211662, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = (($l1 ^ \PHP_INT_MIN) < (10000000000000000 ^ \PHP_INT_MIN));
if ($t29) { break 5; }
$t30 = F2675::run($l8);
__storeI32($l3 + 56, $t30);
$l6 = __divu64($l1, 100000000);
$l2 = ((__add64(((\is_int($v64 = $l8 * 4194967296) ? $v64 : __mul64($l8, 4194967296))), $l6)) & 0xFFFFFFFF);
$l8 = __divu($l2, 10000);
$t31 = F2675::run($l8);
__storeI32($l3 + 60, $t31);
$t32 = F2675::run(((__mul32($l8, 4294957296)) + $l2) & 0xFFFFFFFF);
__storeI32($l3 + 64, $t32);
$l2 = ((__add64(((\is_int($v64 = $l6 * 4194967296) ? $v64 : __mul64($l6, 4194967296))), $l1)) & 0xFFFFFFFF);
$l8 = __divu($l2, 10000);
$t33 = F2675::run($l8);
__storeI32($l3 + 68, $t33);
$t34 = __loadI64((((($l3 + 56) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
$l1 = $t34;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t35;
$t36 = F2675::run(((__mul32($l8, 4294957296)) + $l2) & 0xFFFFFFFF);
$l7 = $t36;
do {
do {
$t37 = (($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t37) { break 1; }
$l6 = (\is_int($v64 = $l5 + -8) ? $v64 : __add64($l5, -8));
$t38 = !(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t38) { break 2; }
} while (false);
F48::run(1626211662, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t39;
$l8 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 !== 0);
if ($t41) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t42;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t43;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t44;
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
$l6 = (\is_int($v64 = $l5 + -8) ? $v64 : __add64($l5, -8));
$l8 = (int)(($l11 === 0));
} while (false);
__storeI64((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
$t45 = (($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t45) { break 3; }
$l1 = (\is_int($v64 = $l10 + -12) ? $v64 : __add64($l10, -12));
$t46 = (($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t46) { break 3; }
do {
$t47 = ($l8 === 0);
if ($t47) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t48;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t49;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t50);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI64((($l2 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l4);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t51;
$t52 = (($l1 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t52) { break 4; }
$l5 = (\is_int($v64 = $l10 + -4) ? $v64 : __add64($l10, -4));
$t53 = __ltu64(((\is_int($v64 = $l1 + -4) ? $v64 : __add64($l1, -4))), $l5);
if ($t53) { break 4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t54;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 !== 0);
if ($t56) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l1);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l1, $l1, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t57;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t58;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t59);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI32((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
break 8;
} while (false);
F48::run(1626211662, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626211662, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626211662, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626211662, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2618::run(($l3 + 8) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t60;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t61;
do {
$t62 = ($l6 === 16);
if ($t62) { break 1; }
$l6 = $l6 << (3 & 63);
$l1 = (__shru64($l1, ((\is_int($v64 = 0 - $l6) ? $v64 : __sub64(0, $l6))))) | ($l4 << ($l6 & 63));
} while (false);
do {
do {
$t63 = (($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t63) { break 1; }
$l6 = (\is_int($v64 = $l5 + -8) ? $v64 : __add64($l5, -8));
$t64 = !(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t64) { break 2; }
} while (false);
F48::run(1626211662, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t65;
$l8 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 !== 0);
if ($t67) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t68;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t69;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t70;
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
$l6 = (\is_int($v64 = $l5 + -8) ? $v64 : __add64($l5, -8));
$l8 = (int)(($l11 === 0));
} while (false);
__storeI64((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
do {
$t71 = (($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t71) { break 1; }
$l1 = (\is_int($v64 = $l10 + -8) ? $v64 : __add64($l10, -8));
$t72 = (($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t72) { break 1; }
do {
$t73 = ($l8 === 0);
if ($t73) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t74;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t75;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t76);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI64((($l2 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l4);
break 4;
} while (false);
F48::run(1626211662, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t77 = (($l5 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t77) { break 1; }
$l6 = (\is_int($v64 = $l5 + -4) ? $v64 : __add64($l5, -4));
$t78 = (($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t78) { break 1; }
if (($addr = $l3 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t79;
$l8 = ($l1 & 0xFFFFFFFF);
$l7 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 !== 0);
if ($t81) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t82;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t83;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t84;
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
$l6 = (\is_int($v64 = $l5 + -4) ? $v64 : __add64($l5, -4));
$l7 = (int)(($l1 === 0));
} while (false);
__storeI32((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
$t85 = (($l5 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t85) { break 2; }
$l1 = (\is_int($v64 = $l10 + -4) ? $v64 : __add64($l10, -4));
$t86 = (($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t86) { break 2; }
do {
$t87 = ($l7 === 0);
if ($t87) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t88;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t89;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t90);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI32((($l2 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l12);
break 4;
} while (false);
F48::run(1626211662, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626211662, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l1 & 0xFFFFFFFF);
$l7 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t92 = ($t91 !== 0);
if ($t92) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t93;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t94;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t95;
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
$l7 = (int)(($l6 === 0));
} while (false);
__storeI3216((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
$l6 = (\is_int($v64 = $l9 + 2) ? $v64 : __add64($l9, 2));
$t96 = !(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t96) { break 2; }
$l8 = (((($l1 >> 16) & 281474976710655)) & 0xFFFFFFFF);
do {
$t97 = ($l7 === 0);
if ($t97) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1955::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t98;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t99;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t100);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI328((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1626211662, 90);
throw new \RuntimeException('wasm trap: unreachable');
}
}
