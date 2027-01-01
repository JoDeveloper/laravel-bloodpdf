<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2684 {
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
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$l8 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t1;
$t2 = ($l9 === 45);
if ($t2) { break 1; }
$t3 = (((($l9 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t3) { break 2; }
} while (false);
$t4 = __ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2))), 10);
if ($t4) { break 6; }
$l7 = __add64($l2, (((int)(($l9 === 45)))));
$l9 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t5;
$t6 = (((($l10 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t6) { break 6; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
$l11 = __shru64((__ctz64((((__add64($l11, 5063812098665367110)) | (__add64($l11, -3472328296227680304))) & -9187201950435737472))), 3);
$l7 = (\is_int($v64 = $l11 + $l7) ? $v64 : __add64($l11, $l7));
$t8 = __loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t8;
do {
$t9 = (($l10 & 255) !== 48);
if ($t9) { break 1; }
$t10 = ($l11 !== 1);
if ($t10) { break 7; }
} while (false);
do {
$t11 = F2690::run($l9, $l3);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$t13 = (($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t13) { break 3; }
F642::run(($l6 + 8) & 0xFFFFFFFF, $l8, (\is_int($v64 = $l7 - $l2) ? $v64 : __sub64($l7, $l2)), 2248119431);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t14;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
$t17 = F74::run($l4, 56, 2248119431);
$l0 = $t17;
__storeI64($l0 + 24, $l11);
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l2);
__storeI328($l0, 2);
__storeI328($l5, $l9);
break 8;
} while (false);
$t18 = (($l9 & 255) !== 46);
if ($t18) { break 6; }
$l11 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t19 = __ltu64(((\is_int($v64 = $l1 - $l11) ? $v64 : __sub64($l1, $l11))), 17);
if ($t19) { break 3; }
do {
$t20 = __loadI64((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = $t20;
$l12 = ((__add64($l12, 5063812098665367110)) | (__add64($l12, -3472328296227680304))) & -9187201950435737472;
$t21 = ($l12 === 0);
if ($t21) { break 1; }
$l7 = __add64((__shru64((__ctz64($l12)), 3)), $l11);
break 6;
} while (false);
do {
$l13 = (\is_int($v64 = $l7 + 9) ? $v64 : __add64($l7, 9));
$t22 = __loadI64((($l0 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = $t22;
$l12 = ((__add64($l12, 5063812098665367110)) | (__add64($l12, -3472328296227680304))) & -9187201950435737472;
$t23 = ($l12 === 0);
if ($t23) { break 1; }
$l7 = __add64((__shru64((__ctz64($l12)), 3)), $l13);
break 6;
} while (false);
$t24 = F2691::run($l0, $l1, (\is_int($v64 = $l7 + 17) ? $v64 : __add64($l7, 17)));
$l7 = $t24;
break 5;
} while (false);
$l11 = (\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2));
do {
$t25 = ($l9 !== 34);
if ($t25) { break 1; }
$t26 = (($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
$l12 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t27 = F2623::run($l0, $l1, $l12);
$l11 = $t27;
$t28 = !(($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t28) { break 7; }
$t29 = __loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t30 = ($t29 !== 34);
if ($t30) { break 7; }
$t31 = !(($l2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t31) { break 4; }
F642::run(($l6 + 56) & 0xFFFFFFFF, ($l0 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l11 - $l12) ? $v64 : __sub64($l11, $l12)), 2248119431);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t32;
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t33;
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t34;
$t35 = F74::run($l4, 56, 2248119431);
$l9 = $t35;
__storeI64($l9 + 24, $l12);
__storeI64($l9 + 16, $l7);
__storeI64($l9 + 8, $l2);
__storeI328($l9, 3);
$l9 = 0;
do {
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t36 = !(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
$t37 = __loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t37;
} while (false);
__storeI328($l5, $l9);
break 7;
} while (false);
$l10 = ($l9 + 4294967194) & 0xFFFFFFFF;
$t38 = (($l10 & 255) > 14);
if ($t38) { break 6; }
do {
$t39 = (((1 << (($l10 & 255) & 63)) & 16385) === 0);
if ($t39) { break 1; }
$l1 = ((int)(($l9 !== 116)));
$l12 = $l1 | 4;
$t40 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t40) { break 7; }
$t41 = __loadI32((($l0 + ((((\is_int($v64 = $l2 + $l1) ? $v64 : __add64($l2, $l1))) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = (int)(($l9 === 116));
$t42 = ($t41 !== (($l9) ? 1702195828 : 1702063201));
if ($t42) { break 7; }
$l2 = (\is_int($v64 = $l12 + $l2) ? $v64 : __add64($l12, $l2));
$t43 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t43;
$t44 = F2690::run($l0, $l3);
$t45 = (($t44 & 1) === 0);
if ($t45) { break 7; }
$t46 = F74::run($l4, 56, 2248119431);
$l4 = $t46;
__storeI328($l4 + 8, $l9);
__storeI328($l4, 1);
__storeI328($l5, $l0);
$l7 = $l2;
break 7;
} while (false);
$t47 = ($l9 !== 110);
if ($t47) { break 6; }
$t48 = (($l11 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN));
if ($t48) { break 6; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 !== 1819047278);
if ($t50) { break 6; }
$l2 = (\is_int($v64 = $l2 + 4) ? $v64 : __add64($l2, 4));
$t51 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t51;
$t52 = F2690::run($l0, $l3);
$t53 = (($t52 & 1) === 0);
if ($t53) { break 6; }
$t54 = F74::run($l4, 56, 2248119431);
$l9 = $t54;
__storeI328($l5, $l0);
__storeI328($l9, 0);
$l7 = $l2;
break 6;
} while (false);
F48::run(1124059715, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = F2691::run($l0, $l1, $l11);
$l7 = $t55;
break 2;
} while (false);
F48::run(1124059715, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t56 = !(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t56) { break 1; }
$t57 = !(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t57) { break 1; }
$t58 = __loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t58;
$t59 = F2690::run($l9, $l3);
$t60 = (($t59 & 1) === 0);
if ($t60) { break 1; }
F642::run(($l6 + 32) & 0xFFFFFFFF, $l8, (\is_int($v64 = $l7 - $l2) ? $v64 : __sub64($l7, $l2)), 2248119431);
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t61;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t62;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t63;
$t64 = F74::run($l4, 56, 2248119431);
$l0 = $t64;
__storeI64($l0 + 24, $l11);
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l2);
__storeI328($l0, 2);
__storeI328($l5, $l9);
break 2;
} while (false);
$t65 = F2692::run($l0, $l1, $l2, $l3, $l4, $l5);
$l7 = $t65;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
return $l7;
}
}
