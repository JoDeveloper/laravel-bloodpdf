<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1168 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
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
$l13 = 0;
$l14 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
if (($addr = $l1 + 3112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$l5 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$t3 = !(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI32((($t4 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t5;
} while (false);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$t7 = !(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
$l5 = ($l8 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = __loadI64((($l5 + 2352) & 0xFFFFFFFF));
$l9 = $t9;
$l10 = ((($l9 >> 56) & 255)) & 31;
$t10 = __loadI64((($l5 + 2344) & 0xFFFFFFFF));
$l11 = $t10;
$t11 = (((($l9 < -6917529027641081856)) ? $l10 : $l11) === 0);
if ($t11) { break 2; }
F482::run(($l3 + 8) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l2);
do {
do {
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t12;
$t13 = (($l12 & 255) !== 1);
if ($t13) { break 1; }
$l2 = 0;
do {
$l12 = (($l12 >> 32) & 4294967295);
$t14 = !(($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = __loadI32((($t15 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t16;
} while (false);
do {
$t17 = !(($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
__storeI32($l3 + 28, 0);
$l2 = ($l8 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t18 = __loadI64((($l2 + 2352) & 0xFFFFFFFF));
$l7 = $t18;
$l13 = (int)(($l7 === 0));
$l6 = ($l13) ? 0 : -5764607523034234880;
__storeI64($l3 + 40, $l6);
$l8 = ($l2 + 2336) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = (int)(($l7 < -6917529027641081856));
$l8 = ($l14) ? $l8 : $t19;
__storeI32($l3 + 24, $l8);
$t20 = __loadI64((($l2 + 2344) & 0xFFFFFFFF));
$l7 = ($l14) ? (((($l7 >> 56) & 255)) & 31) : $t20;
__storeI64($l3 + 32, $l7);
$t21 = $l13;
if ($t21) { break 3; }
F73::run(($l3 + 24) & 0xFFFFFFFF);
$t22 = __loadI64((($l5 + 2352) & 0xFFFFFFFF));
$l9 = $t22;
$l10 = ((($l9 >> 56) & 255)) & 31;
$t23 = __loadI64((($l5 + 2344) & 0xFFFFFFFF));
$l11 = $t23;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t24;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t25;
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
break 3;
} while (false);
F48::run(58792872, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
__storeI64($l3 + 28, 0);
$l8 = 1097352;
__storeI32($l3 + 24, 1097352);
__storeI64($l3 + 36, 0);
__storeI32($l3 + 44, 0);
$l7 = 0;
} while (false);
$l2 = ($l5 + 2336) & 0xFFFFFFFF;
do {
do {
$l13 = (int)(($l9 < -6917529027641081856));
$l14 = (int)(($l6 < -6917529027641081856));
$l9 = ($l14) ? (((($l6 >> 56) & 255)) & 31) : $l7;
$t27 = ((($l13) ? $l10 : $l11) === $l9);
if ($t27) { break 1; }
$l13 = 0;
break 2;
} while (false);
do {
$t28 = (((int)(($l9 === 0))) === 0);
if ($t28) { break 1; }
$l13 = 1;
break 2;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t30 = F21::run(($l13) ? $l2 : $t29, ($l14) ? (($l3 + 24) & 0xFFFFFFFF) : $l8, ($l9 & 0xFFFFFFFF));
$l13 = (int)(($t30 === 0));
} while (false);
do {
$t31 = ($l6 < 1);
if ($t31) { break 1; }
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
$t32 = $l13;
if ($t32) { break 3; }
$t33 = __loadI64((($l5 + 2352) & 0xFFFFFFFF));
$l9 = $t33;
$t34 = __loadI64((($l5 + 2344) & 0xFFFFFFFF));
$l14 = (int)(($l9 < -6917529027641081856));
$l6 = ($l14) ? (((($l9 >> 56) & 255)) & 31) : $t34;
$l13 = ($l6 & 0xFFFFFFFF);
$t35 = __loadI32((($l5 + 2336) & 0xFFFFFFFF));
$l5 = ($l14) ? $l2 : $t35;
if (($addr = $l1 + 3104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l4 === 0);
if ($t37) { break 4; }
do {
do {
$t38 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l9 = $t38;
$t39 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l9 < -6917529027641081856));
$t40 = ((($l2) ? (((($l9 >> 56) & 255)) & 31) : $t39) !== $l6);
if ($t40) { break 1; }
$t41 = ($l6 === 0);
if ($t41) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t43 = F21::run(($l2) ? $l1 : $t42, $l5, $l13);
$t44 = ($t43 === 0);
if ($t44) { break 2; }
} while (false);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 16, $t45);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 8, $t46);
$l8 = 1;
break 3;
} while (false);
F48::run(58792872, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
} while (false);
__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
