<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F175 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = F2605::run($l1, $l2, $t0);
$l7 = $t1;
$t2 = (($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
__storeI64($l0 + 64, $l7);
__storeI328($l0 + 8, 0);
__storeI64($l3, $l7);
__storeI328($l0 + 72, 11);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 12);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1057544);
break 2;
} while (false);
$l8 = ($l0 + 16) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
$l10 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t3;
$t4 = ($l11 === 123);
if ($t4) { break 1; }
$t5 = ($l11 === 45);
if ($t5) { break 4; }
$t6 = ($l11 === 91);
if ($t6) { break 2; }
$t7 = ($l11 !== 34);
if ($t7) { break 3; }
do {
$l5 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t8 = F2623::run($l1, $l2, $l5);
$l4 = $t8;
$t9 = !(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$t10 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t11 = ($t10 !== 34);
if ($t11) { break 1; }
__storeI64($l3, (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1)));
$t12 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t12) { break 7; }
F642::run(($l6 + 32) & 0xFFFFFFFF, ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l5) ? $v64 : __sub64($l4, $l5)), 3037630051);
if (($addr = $l6 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t13;
if (($addr = $l6 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t16);
__storeI64($l0 + 24, $l2);
__storeI32($l0 + 20, $l3);
__storeI32($l0 + 16, $l1);
__storeI328($l0 + 8, 3);
$l11 = 0;
break 11;
} while (false);
F2706::run(($l6 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l7, $l4, 1276664);
$l1 = ($l6 + 64) & 0xFFFFFFFF;
do {
if (($addr = $l6 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = $t17;
if ($t18) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t19);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t20);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t21);
__storeI328($l9, 3);
$l11 = 0;
break 11;
} while (false);
__copy($__bloodpdfEngineM, $l9, $l1, 72);
break 9;
} while (false);
$l12 = 0;
__storeI64($l6 + 240, 0);
$l11 = 0;
__storeI328($l6 + 264, 0);
__storeI64($l6 + 248, 0);
__storeI64($l6 + 256, $l5);
__storeI64($l6 + 216, 0);
__storeI64($l6 + 224, 0);
__storeI64($l6 + 232, 0);
__storeI64($l6 + 192, 0);
__storeI64($l6 + 200, 0);
__storeI64($l6 + 208, 0);
$l5 = 0;
$l13 = 0;
$l14 = 0;
$l10 = 0;
do {
$t22 = F2674::run($l1, $l2, $l7, $l4, ($l6 + 240) & 0xFFFFFFFF);
$l7 = $t22;
$t23 = ($l7 === 0);
if ($t23) { break 1; }
do {
$t24 = !(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
$t25 = __loadI328U((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t26 = ($t25 !== 125);
if ($t26) { break 1; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
break 9;
} while (false);
$t27 = F2693::run($l1, $l2, $l7, (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1)), ($l6 + 216) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF, ($l6 + 240) & 0xFFFFFFFF);
$l7 = $t27;
$t28 = ($l7 !== 0);
if ($t28) { break 8; }
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t29;
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t30;
if (($addr = $l6 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t31;
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t32;
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t33;
if (($addr = $l6 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t34;
} while (false);
F2681::run($l10, $l14, $l13);
F2694::run($l11, $l5, $l12);
F2718::run($l9, $l1, $l2, $l3, ($l6 + 240) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l6 + 160, 0);
$l11 = 0;
__storeI328($l6 + 184, 0);
__storeI64($l6 + 168, 0);
__storeI64($l6 + 176, $l5);
__storeI64($l6 + 136, 0);
__storeI64($l6 + 144, 0);
__storeI64($l6 + 152, 0);
do {
$t35 = F2680::run($l1, $l2, $l7, $l4, ($l6 + 136) & 0xFFFFFFFF, ($l6 + 160) & 0xFFFFFFFF);
$l7 = $t35;
$t36 = ($l7 !== 0);
if ($t36) { break 1; }
if (($addr = $l6 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2681::run($t37, $t38, $t39);
F2718::run($l9, $l1, $l2, $l3, ($l6 + 160) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l3, $l7);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t40);
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t41);
if (($addr = $l6 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t42);
__storeI328($l9, 4);
break 8;
} while (false);
$t43 = (((($l11 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t43) { break 2; }
} while (false);
do {
$t44 = F2661::run($l1, $l2, $l7);
$l4 = $t44;
$t45 = ($l4 === 0);
if ($t45) { break 1; }
$t46 = F2609::run($l1, $l2, $l4);
$t47 = (($t46 & 1) === 0);
if ($t47) { break 1; }
__storeI64($l3, $l4);
$t48 = (($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t48) { break 4; }
$t49 = (($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t49) { break 4; }
F642::run(($l6 + 8) & 0xFFFFFFFF, $l10, (\is_int($v64 = $l4 - $l7) ? $v64 : __sub64($l4, $l7)), 3037630051);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t50;
if (($addr = $l6 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t51;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t52;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t53);
__storeI64($l0 + 24, $l2);
__storeI32($l0 + 20, $l3);
__storeI32($l0 + 16, $l1);
__storeI328($l0 + 8, 2);
$l11 = 0;
break 7;
} while (false);
F2673::run($l9, $l1, $l2, $l3, $l7, 1276664);
break 5;
} while (false);
do {
do {
do {
$t54 = ($l11 === 102);
if ($t54) { break 1; }
$t55 = ($l11 === 110);
if ($t55) { break 2; }
$t56 = ($l11 !== 116);
if ($t56) { break 3; }
$t57 = __ltu64(((\is_int($v64 = $l2 - $l7) ? $v64 : __sub64($l2, $l7))), 4);
if ($t57) { break 3; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 !== 1702195828);
if ($t59) { break 3; }
$l4 = (\is_int($v64 = $l7 + 4) ? $v64 : __add64($l7, 4));
$t60 = F2609::run($l1, $l2, $l4);
$t61 = (($t60 & 1) === 0);
if ($t61) { break 3; }
__storeI328($l9, 1);
__storeI64($l3, $l4);
__storeI328($l8, 1);
$l11 = 0;
break 8;
} while (false);
$t62 = F2713::run($l1, $l2, $l7);
$t63 = (($t62 & 1) === 0);
if ($t63) { break 2; }
$l4 = (\is_int($v64 = $l7 + 5) ? $v64 : __add64($l7, 5));
$t64 = F2609::run($l1, $l2, $l4);
$t65 = (($t64 & 1) === 0);
if ($t65) { break 2; }
__storeI328($l9, 1);
__storeI64($l3, $l4);
$l11 = 0;
__storeI328($l8, 0);
break 7;
} while (false);
$t66 = __ltu64(((\is_int($v64 = $l2 - $l7) ? $v64 : __sub64($l2, $l7))), 4);
if ($t66) { break 1; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t68 = ($t67 !== 1819047278);
if ($t68) { break 1; }
$l4 = (\is_int($v64 = $l7 + 4) ? $v64 : __add64($l7, 4));
$t69 = F2609::run($l1, $l2, $l4);
$t70 = (($t69 & 1) === 0);
if ($t70) { break 1; }
$l11 = 0;
__storeI328($l9, 0);
__storeI64($l3, $l4);
break 6;
} while (false);
F2673::run($l9, $l1, $l2, $l3, $l7, 1276664);
break 4;
} while (false);
F48::run(1518815025, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1518815025, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l3, $l7);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t71);
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t72);
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t73);
$l1 = ($l0 + 40) & 0xFFFFFFFF;
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t74);
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t75);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t76);
__storeI328($l9, 5);
$l11 = 0;
break 2;
} while (false);
$l11 = 1;
} while (false);
__storeI328($l0, $l11);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
}
}
