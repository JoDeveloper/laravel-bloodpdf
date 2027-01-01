<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F95 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0.0;
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t3 + ((($l1 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = F1303::run($l1, $l6);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$t6 = F79::run($l1, $l2);
$l0 = $t6;
$t7 = F79::run($l1, $l3);
$l9 = $t7;
$t8 = F1016::run($l1, $l2, $l0, $l6);
$l10 = $t8;
$t9 = F1016::run($l1, $l3, $l9, $l6);
$l6 = $t9;
$l11 = 1;
do {
$t10 = (($l5 & 1) === 0);
if ($t10) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t12;
F1309::run(($l7 + 16) & 0xFFFFFFFF, (($l12 === 0)) ? 1298688 : $t11, $l12, (($l0 << (16 & 31)) & 0xFFFFFFFF) | ($l9 & 65535));
$t13 = __loadI648U($l7 + 16);
$l11 = (int)(($t13 === 0));
} while (false);
$t14 = ((int)((($l10 & 65535) === ($l0 & 65535)))) & ((int)((($l6 & 65535) === ($l9 & 65535))));
if ($t14) { break 1; }
$t15 = ($l11 === 0);
if ($t15) { break 1; }
$t16 = F1310::run($l1, $l10, $l6);
$l8 = __fdiv($t16, (1000.0));
do {
$t17 = ($l4 <= (0.0));
if ($t17) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l8 = $l8 * $l4;
break 2;
} while (false);
$l6 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l9 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l0 = ((int)(($l6 < 95))) & ((int)(($l9 < 95)));
do {
do {
do {
$t18 = (($l5 & 1) === 0);
if ($t18) { break 1; }
$t19 = ($l0 === 0);
if ($t19) { break 1; }
$t20 = F1311::run($l1, $l2);
$t21 = $t20 & 1;
if ($t21) { break 3; }
if (($addr = $l1 + 785) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 !== 1);
if ($t23) { break 1; }
$t24 = ($l2 === 32);
if ($t24) { break 3; }
$t25 = ($l3 !== 32);
if ($t25) { break 2; }
break 3;
} while (false);
$t26 = ($l0 === 0);
if ($t26) { break 2; }
} while (false);
if (($addr = $l1 + 784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 !== 1);
if ($t28) { break 2; }
do {
do {
do {
do {
$t29 = __loadI64((($l1 + 1432) & 0xFFFFFFFF));
$l12 = $t29;
$t30 = ($l12 === 0);
if ($t30) { break 1; }
$l13 = __add64(((\is_int($v64 = $l6 * 95) ? $v64 : __mul64($l6, 95))), $l9);
$t31 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t31) { break 2; }
if (($addr = $l1 + 1424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t33 = __loadI3216U((($t32 + (((($l13 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l0 = $t33;
$t34 = ($l0 === 0);
if ($t34) { break 6; }
$t35 = ($l0 === 32768);
if ($t35) { break 1; }
if (($addr = $l1 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l8 = __fdiv((__fdiv((((float)__s32((__s16_32($l0 & 65535)))) * (1000.0)), ((float)$t36))), (1000.0));
do {
$t37 = ($l4 <= (0.0));
if ($t37) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l8 = $l4 * $l8;
break 6;
} while (false);
if (($addr = $l1 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t38;
$t39 = !(($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t39) { break 2; }
$t40 = !(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t40) { break 3; }
if (($addr = $l1 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t41;
$t42 = __loadI3216U((($l0 + (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t43 = __loadI3216U((($l0 + (($l3 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t44 = F1312::run($l1, ((($l2 << (8 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (($t42 << (16 & 31)) & 0xFFFFFFFF) | $t43);
$l8 = __fdiv($t44, (1000.0));
do {
$t45 = ($l4 <= (0.0));
if ($t45) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l8 = $l8 * $l4;
break 5;
} while (false);
F48::run(110980064, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(110980064, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(110980064, 213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t46 = ($l4 <= (0.0));
if ($t46) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$t47 = F79::run($l1, $l2);
$l0 = $t47;
$t48 = F79::run($l1, $l3);
$l2 = $t48;
do {
do {
$t49 = (($l5 & 1) === 0);
if ($t49) { break 1; }
$t50 = __loadI64((($l1 + 264) & 0xFFFFFFFF));
$l12 = $t50;
$t51 = ($l12 === 0);
if ($t51) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1309::run($l7, $t52, $l12, (($l0 << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535));
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = (($t53 & 255) !== 1);
if ($t54) { break 1; }
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l8 = __fdiv((((float)__s32(((__s32((($t55 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF))) * (1000.0)), ((float)$t56));
break 2;
} while (false);
$t57 = F1310::run($l1, $l0, $l2);
$l8 = $t57;
} while (false);
$l8 = $l4 * (__fdiv($l8, (1000.0)));
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l8;
}
}
