<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1241 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
do {
do {
do {
do {
$t0 = (($l3 ^ \PHP_INT_MIN) < (54 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 66);
if ($t2) { break 1; }
$t3 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t4 = ($t3 === 77);
if ($t4) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1053902);
break 2;
} while (false);
$t5 = F1253::run($l2, 10);
$l4 = $t5;
$t6 = F1253::run($l2, 14);
$l5 = $t6;
$t7 = F1253::run($l2, 18);
$l6 = $t7;
$t8 = F1253::run($l2, 22);
$l7 = $t8;
$t9 = F1254::run($l2, $l3, 28);
$l8 = $t9;
$t10 = F1253::run($l2, 30);
$l9 = $t10;
do {
do {
$t11 = ($l5 < 40);
if ($t11) { break 1; }
do {
$l5 = $l8 & 65535;
$t12 = ($l5 === 32);
if ($t12) { break 1; }
$t13 = ($l5 !== 24);
if ($t13) { break 2; }
} while (false);
$t14 = ($l9 === 0);
if ($t14) { break 2; }
$t15 = (($l8 & 65535) !== 32);
if ($t15) { break 1; }
$t16 = ($l9 === 3);
if ($t16) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 22);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1052120);
break 2;
} while (false);
do {
do {
$l5 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) >> (31 & 31)) & 0xFFFFFFFF;
$l10 = (($l7 ^ $l5) - $l5) & 0xFFFFFFFF;
$t17 = ((((16384 - $l10) & 0xFFFFFFFF) | ((16384 - $l6) & 0xFFFFFFFF)) > 16383);
if ($t17) { break 1; }
$l11 = $l10;
$l12 = $l6;
$l13 = (\is_int($v64 = $l11 * $l12) ? $v64 : __mul64($l11, $l12));
$t18 = (($l13 ^ \PHP_INT_MIN) < (67108865 ^ \PHP_INT_MIN));
if ($t18) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 22);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1052618);
break 2;
} while (false);
do {
$l14 = (($l8 & 65528) >> (3 & 31));
$l15 = (__add64(((\is_int($v64 = $l14 * $l12) ? $v64 : __mul64($l14, $l12))), 3)) & 35184372088828;
$l16 = $l4;
$t19 = !__ltu64($l3, (__add64(((\is_int($v64 = $l15 * $l11) ? $v64 : __mul64($l15, $l11))), $l16)));
if ($t19) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 24);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1059718);
break 2;
} while (false);
do {
do {
$t20 = ($l13 !== 0);
if ($t20) { break 1; }
$l17 = (int)((($l8 & 65535) === 32));
$l18 = 0;
$l13 = 0;
$l19 = 0;
$l20 = 0;
break 2;
} while (false);
$l20 = (\is_int($v64 = $l13 * 3) ? $v64 : __mul64($l13, 3));
$t21 = F267::run($l20, 1, 4222018321);
$l19 = ($t21 & 0xFFFFFFFF);
$l18 = 0;
do {
$t22 = (($l8 & 65535) === 32);
if ($t22) { break 1; }
$l17 = 0;
$l13 = 0;
break 2;
} while (false);
$t23 = F292::run($l13, 1, 4222018321);
$l18 = ($t23 & 0xFFFFFFFF);
do {
$l5 = ($l13 & 0xFFFFFFFF);
$t24 = ($l5 === 0);
if ($t24) { break 1; }
__fill($__bloodpdfEngineM, $l18, 255, $l5);
} while (false);
$l17 = 1;
} while (false);
$l21 = ($l0 + 56) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l16 + 2) ? $v64 : __add64($l16, 2));
$l23 = ($l14 & 0xFFFFFFFF);
$l24 = 0;
$l25 = 4294967295;
$l26 = 0;
$l27 = -1;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t25 = ($l24 === $l11);
if ($t25) { break 1; }
$l29 = __mul64((((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < __s32(0))) ? $l24 : (__add64(($l24 ^ -1), $l11))), $l15);
$l30 = (\is_int($v64 = $l22 + $l29) ? $v64 : __add64($l22, $l29));
$l31 = (\is_int($v64 = $l29 + $l16) ? $v64 : __add64($l29, $l16));
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = __mul64($l14, ((\is_int($v64 = $l29 + -1) ? $v64 : __add64($l29, -1))));
$l33 = (\is_int($v64 = $l14 * $l29) ? $v64 : __mul64($l14, $l29));
$l34 = (\is_int($v64 = $l33 + 2) ? $v64 : __add64($l33, 2));
$l5 = ($l29 & 0xFFFFFFFF);
$l9 = ($l25 + $l5) & 0xFFFFFFFF;
$l35 = ($l2 + ((((\is_int($v64 = $l30 + $l33) ? $v64 : __add64($l30, $l33))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = ($l2 + ((((\is_int($v64 = $l31 + $l33) ? $v64 : __add64($l31, $l33))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = ($l19 + (__mul32((($l26 + $l5) & 0xFFFFFFFF), 3))) & 0xFFFFFFFF;
$l8 = 0;
$l33 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l12 === $l29);
if ($t26) { break 7; }
$t27 = !__ltu64(((\is_int($v64 = $l34 + $l33) ? $v64 : __add64($l34, $l33))), $l3);
if ($t27) { break 4; }
$t28 = __loadI328U((($l35 + $l8) & 0xFFFFFFFF));
__storeI328($l5, $t28);
$l4 = ($l36 + $l8) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
__storeI328((($l5 + 2) & 0xFFFFFFFF), $t29);
$t30 = __loadI328U((($l4 + 1) & 0xFFFFFFFF));
__storeI328((($l5 + 1) & 0xFFFFFFFF), $t30);
$l8 = ($l8 + $l23) & 0xFFFFFFFF;
$l5 = ($l5 + 3) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l33 + $l14) ? $v64 : __add64($l33, $l14));
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$t31 = ($l17 === 0);
if ($t31) { continue 1; }
break;
}
$l33 = __add64(((\is_int($v64 = $l32 + $l33) ? $v64 : __add64($l32, $l33))), 3);
$t32 = !(($l33 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t32) { break 4; }
$t33 = !__ltu64(((\is_int($v64 = $l27 + $l29) ? $v64 : __add64($l27, $l29))), $l13);
if ($t33) { break 5; }
$t34 = __loadI328U((($l2 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t34;
__storeI328((($l18 + $l9) & 0xFFFFFFFF), $l5);
$l28 = ((int)(($l5 !== 255))) | $l28;
continue 1;
}
} while (false);
do {
do {
$t35 = (($l28 & 1) === 0);
if ($t35) { break 1; }
$l8 = $l18;
break 2;
} while (false);
$l5 = (int)(($l13 === 0));
$l13 = 0;
$l8 = 0;
$t36 = $l5;
if ($t36) { break 1; }
F85::run($l18);
} while (false);
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
__storeI32($l0 + 80, $l1);
__storeI32($l0 + 88, $l10);
__storeI32($l0 + 84, $l6);
__storeI3216($l0 + 96, 257);
$l5 = 0;
__storeI3216($l0 + 102, 0);
__storeI32($l0 + 98, 134217728);
__storeI64($l0 + 48, $l13);
__storeI64($l0 + 40, $l13);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l8);
__storeI64($l0 + 24, $l20);
__storeI64($l0 + 16, $l20);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l19);
__storeI32($l0 + 92, 0);
break 7;
} while (false);
F48::run(2111009160, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2111009160, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2111009160, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = ($l26 + $l6) & 0xFFFFFFFF;
$l25 = ($l25 + $l6) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + $l12) ? $v64 : __add64($l27, $l12));
continue 1;
}
} while (false);
$l5 = 1;
} while (false);
__storeI328($l0, $l5);
}
}
