<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2362 {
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
$l4 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 352) & 0xFFFFFFFF, 0, 160);
__fill($__bloodpdfEngineM, $l4, 48, 352);
$l5 = 0;
do {
do {
do {
do {
$t0 = ($l3 < 0);
if ($t0) { break 1; }
$l5 = (($l3 >> 5) & 576460752303423487);
$l6 = ((($l4 + 352) & 0xFFFFFFFF) + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = $l3 & 31;
$l7 = ($l2 & 4294967295) << ($l3 & 63);
__storeI6432($l6, $l7);
$l8 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l2 = __add64(((($l7 >> 32) & 4294967295)), (((($l2 >> 32) & 4294967295)) << ($l3 & 63)));
$l9 = ($l2 & 0xFFFFFFFF);
__storeI32((((($l4 + 352) & 0xFFFFFFFF) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
do {
do {
$t1 = (($l2 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
__storeI6432((($l6 + 8) & 0xFFFFFFFF), (($l2 >> 32) & 4294967295));
$l2 = (\is_int($v64 = $l5 + 3) ? $v64 : __add64($l5, 3));
break 2;
} while (false);
$l2 = ($l9) ? ((\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2))) : $l8;
} while (false);
$t2 = F2667::run(($l4 + 352) & 0xFFFFFFFF, $l2, $l4);
$l2 = $t2;
do {
$t3 = (($l1 & 1) === 0);
if ($t3) { break 1; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t4 = !(($l2 ^ \PHP_INT_MIN) < (352 ^ \PHP_INT_MIN));
if ($t4) { break 3; }
__storeI328((($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
} while (false);
F2668::run($l0, $l4, $l2, 320);
break 4;
} while (false);
do {
do {
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
__storeI6432($l4 + 352, $l2);
$l7 = 1;
do {
$t6 = (($l2 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
__storeI6432($l4 + 356, (($l2 >> 32) & 4294967295));
$l7 = 2;
} while (false);
$t7 = F2669::run(($l4 + 352) & 0xFFFFFFFF, $l7, 625, 0);
$l7 = $t7;
$t8 = ($l7 === 0);
if ($t8) { break 1; }
$t9 = ((40 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
do {
$l6 = ((($l4 + 352) & 0xFFFFFFFF) + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t10 = __loadI32((($l6 + 4294967292) & 0xFFFFFFFF));
$l10 = $t10 >> (28 & 31);
$t11 = ($l10 === 0);
if ($t11) { break 1; }
$t12 = ($l7 === 40);
if ($t12) { break 3; }
__storeI32($l6, $l10);
} while (false);
$l2 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l2 & 0xFFFFFFFF);
do {
do {
$t13 = ((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$l9 = 0;
$l2 = 0;
$t14 = $l6;
if ($t14 === 0) { break 4; } elseif ($t14 === 1) { break 2; } else { break 4; }
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t15 = __loadI32((((((($l6 << (2 & 31)) & 0xFFFFFFFF) + (($l4 + 352) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l9 = $t15 >> (28 & 31);
} while (false);
$l6 = ((($l4 + 352) & 0xFFFFFFFF) + (((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6, (($t16 << (4 & 31)) & 0xFFFFFFFF) | $l9);
continue 1;
}
} while (false);
$l5 = __add64($l7, (((int)(($l10 !== 0)))));
} while (false);
$l2 = 0;
$l8 = (\is_int($v64 = 0 - $l3) ? $v64 : __sub64(0, $l3));
$l11 = 1;
do {
$l3 = $l3 ^ -1;
$l7 = (($l3 >> 5) & 576460752303423487);
$t17 = !(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
$t18 = __loadI32((((($l4 + 352) & 0xFFFFFFFF) + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = (int)((($t18 & ((1 << ((($l3 & 0xFFFFFFFF)) & 31)) & 0xFFFFFFFF)) === 0));
} while (false);
$l7 = (($l8 >> 5) & 576460752303423487);
$t19 = !(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t19) { break 4; }
$l12 = ($l7 & 0xFFFFFFFF);
$l13 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l3 = __add64((((($l7 ^ \PHP_INT_MIN) < (40 ^ \PHP_INT_MIN))) ? $l7 : 40), -40);
$l10 = (($l8 & 0xFFFFFFFF)) & 31;
$l14 = (32 - $l10) & 0xFFFFFFFF;
$l6 = ($l4 + 352) & 0xFFFFFFFF;
$l2 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t20 = ($l5 !== $l2);
if ($t20) { break 1; }
$l6 = ((((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) - (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (($l4 + 352) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l7 - $l5) ? $v64 : __sub64($l7, $l5));
$l2 = __add64(((\is_int($v64 = $l5 - $l7) ? $v64 : __sub64($l5, $l7))), 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t21 = ($l2 !== 1);
if ($t21) { break 1; }
$l2 = 0;
break 9;
} while (false);
do {
$t22 = !((-41 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t23;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t24 = ($l9 === 0);
if ($t24) { continue 2; }
break 9;
} while (false);
break;
}
F48::run(1925663791, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
do {
do {
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t25 = !(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
$t26 = ($l10 === 0);
if ($t26) { break 1; }
$t27 = !(($l2 ^ \PHP_INT_MIN) < (40 ^ \PHP_INT_MIN));
if ($t27) { break 2; }
$t28 = __loadI32((((($l6 + $l13) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l9 = ($t28 << ($l14 & 31)) & 0xFFFFFFFF;
} while (false);
$t29 = ($l3 === 0);
if ($t29) { break 3; }
$t30 = __loadI32((($l6 + $l13) & 0xFFFFFFFF));
__storeI32($l6, ($t30 >> ($l10 & 31)) | $l9);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1925663791, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1925663791, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1255856699, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1255856699, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931710791, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t31 = $l11;
if ($t31) { break 1; }
$t32 = F2669::run(($l4 + 352) & 0xFFFFFFFF, $l2, 1, 1);
$l2 = $t32;
} while (false);
$t33 = F2667::run(($l4 + 352) & 0xFFFFFFFF, $l2, $l4);
$l2 = $t33;
$l5 = ((($l2 ^ \PHP_INT_MIN) < (315 ^ \PHP_INT_MIN))) ? $l2 : 315;
$l2 = (\is_int($v64 = $l5 + -316) ? $v64 : __add64($l5, -316));
$l6 = ((((($l5 & 0xFFFFFFFF)) + $l4) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l3 = $l5;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l2 === 0);
if ($t34) { break 2; }
$t35 = !__ltu64(((\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1))), 352);
if ($t35) { break 3; }
$l9 = ($l6 + 1) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l6, $t36);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l6 = $l9;
continue 1;
}
} while (false);
__storeI328($l4 + 315, 46);
$l3 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l6 = ($l4 + 319) & 0xFFFFFFFF;
$l2 = 321;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t37 = !(($l2 ^ \PHP_INT_MIN) < (317 ^ \PHP_INT_MIN));
if ($t37) { break 1; }
$l2 = 315;
break 3;
} while (false);
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t38;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t39 = ($l9 === 48);
if ($t39) { continue 1; }
break;
}
} while (false);
do {
$t40 = (($l1 & 1) === 0);
if ($t40) { break 1; }
$l3 = (\is_int($v64 = $l5 + -2) ? $v64 : __add64($l5, -2));
$t41 = !(($l3 ^ \PHP_INT_MIN) < (352 ^ \PHP_INT_MIN));
if ($t41) { break 3; }
__storeI328((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
} while (false);
F2668::run($l0, $l4, $l3, $l2);
break 3;
} while (false);
F48::run(1931710791, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1931710791, 336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 512) & 0xFFFFFFFF;
}
}
