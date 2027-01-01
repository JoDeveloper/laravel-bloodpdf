<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2728 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l17 = 0.0;
do {
do {
do {
do {
do {
do {
do {
$t0 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$l5 = ($l3 & 0xFFFFFFFF);
$l6 = ($l1 + $l5) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t1;
$t2 = ($l7 === 46);
if ($t2) { break 1; }
$t3 = (((($l7 + 4294967238) & 0xFFFFFFFF) & 255) < 246);
if ($t3) { break 6; }
} while (false);
$l8 = $l3;
$l7 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === $l8);
if ($t4) { break 2; }
do {
do {
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t5;
$l14 = ($l5 + 4294967248) & 0xFFFFFFFF;
$l15 = $l14 & 255;
$t6 = ($l15 > 9);
if ($t6) { break 1; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t7 = !(($l12 ^ \PHP_INT_MIN) < (19 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
$l5 = ((int)(($l13 !== 0))) | ((int)(($l15 !== 0)));
$l13 = ($l5) ? (__add64(((\is_int($v64 = $l13 * 10) ? $v64 : __mul64($l13, 10))), ($l14 & 255))) : $l13;
$l12 = (\is_int($v64 = $l12 + $l5) ? $v64 : __add64($l12, $l5));
$l11 = __sub64($l11, ($l7 & 1));
break 3;
} while (false);
$l14 = ((int)(($l5 !== 46))) | $l7;
$l7 = 1;
$t8 = (($l14 & 1) === 0);
if ($t8) { break 2; }
$l12 = 1;
$t9 = (((int)(($l10 === 0))) === 0);
if ($t9) { break 5; }
$l10 = $l8;
break 12;
} while (false);
$l11 = __add64($l11, ((($l7 ^ 4294967295)) & 1));
$l9 = 1;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$l16 = 0;
$l8 = $l2;
$t10 = (((int)(($l10 === 0))) === 0);
if ($t10) { break 5; }
$l12 = 1;
$l10 = $l2;
break 8;
} while (false);
do {
$t11 = (($l5 | 32) === 101);
if ($t11) { break 1; }
$l16 = 0;
$l10 = $l8;
break 4;
} while (false);
$l5 = 0;
do {
$l10 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t12 = !(($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
do {
$t13 = __loadI328U((($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t13;
$t14 = ($l6 !== 45);
if ($t14) { break 1; }
$l10 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
$l5 = 1;
break 2;
} while (false);
$l10 = ((($l6 & 255) === 43)) ? ((\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2))) : $l10;
} while (false);
$t15 = !(($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t15) { break 6; }
$l6 = ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = (((($t16 + 4294967238) & 0xFFFFFFFF) & 255) < 246);
if ($t17) { break 6; }
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t18 = ($l2 !== $l10);
if ($t18) { break 1; }
$l10 = $l2;
break 4;
} while (false);
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l7 = ($t19 + 4294967248) & 0xFFFFFFFF;
$t20 = (($l7 & 255) > 9);
if ($t20) { break 3; }
$l16 = (($l16 < 1000000000000)) ? (__add64(((\is_int($v64 = $l16 * 10) ? $v64 : __mul64($l16, 10))), ($l7 & 255))) : $l16;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
F48::run(713143897, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = (($l16 < 1000000000000)) ? $l16 : 1000000000000;
$l16 = ($l5) ? ((\is_int($v64 = 0 - $l16) ? $v64 : __sub64(0, $l16))) : $l16;
} while (false);
$t21 = (($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t21) { break 4; }
} while (false);
do {
do {
$t22 = (((int)(($l13 === 0))) === 0);
if ($t22) { break 1; }
$l17 = 0.0;
break 2;
} while (false);
$l10 = (\is_int($v64 = $l16 + $l11) ? $v64 : __add64($l16, $l11));
do {
$t23 = $l9 & 1;
if ($t23) { break 1; }
do {
$l6 = (int)(((9007199254740992 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
$t24 = $l6;
if ($t24) { break 1; }
$t25 = __ltu64(44, ((\is_int($v64 = $l10 + 22) ? $v64 : __add64($l10, 22))));
if ($t25) { break 1; }
$l6 = ($l10 & 0xFFFFFFFF);
$l17 = __u64tof($l13);
do {
$t26 = ($l10 < 0);
if ($t26) { break 1; }
$t27 = __loadF64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$l17 = $t27 * $l17;
break 4;
} while (false);
$t28 = __loadF64(((1288128 - (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = __fdiv($l17, $t28);
break 3;
} while (false);
$t29 = $l6;
if ($t29) { break 1; }
$t30 = __ltu64(14, ((\is_int($v64 = $l10 + -23) ? $v64 : __add64($l10, -23))));
if ($t30) { break 1; }
do {
$t31 = __loadF64((((((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1287952) & 0xFFFFFFFF));
$l11 = __sat_u64($t31);
$t32 = ($l11 === 0);
if ($t32) { break 1; }
$t33 = __ltu64((__divu64(9007199254740992, $l11)), $l13);
if ($t33) { break 2; }
$t34 = F2729::run($l13, $l10);
$l17 = $t34;
break 3;
} while (false);
F46::run(713143897, 407);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t35 = F2729::run($l13, $l10);
$t36 = F2730::run($l1, $l2, $l3, $l8, $l16, $t35);
$l17 = $t36;
} while (false);
$l10 = \unpack('q', \pack('e', ($l4 * $l17)))[1];
$l12 = 0;
break 3;
} while (false);
do {
do {
$l6 = $l7 | 32;
$t37 = ($l6 !== 105);
if ($t37) { break 1; }
$l13 = 8;
$l6 = 1049835;
break 2;
} while (false);
do {
$t38 = ($l6 !== 110);
if ($t38) { break 1; }
$l13 = 3;
$l6 = 1054941;
break 2;
} while (false);
$l13 = 0;
$l6 = 1097352;
} while (false);
$l2 = (\is_int($v64 = $l2 - $l3) ? $v64 : __sub64($l2, $l3));
$l7 = ($l1 + $l5) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l13 === $l8);
if ($t39) { break 2; }
do {
$t40 = ($l2 !== $l8);
if ($t40) { break 1; }
$l13 = $l2;
break 3;
} while (false);
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = (($t41 | 32) === $t42);
if ($t43) { break 1; }
$l13 = $l8;
break 3;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$l10 = (\is_int($v64 = $l13 + $l3) ? $v64 : __add64($l13, $l3));
} while (false);
$l12 = 1;
} while (false);
__storeI64($l0 + 8, $l10);
__storeI64($l0, $l12);
}
}
