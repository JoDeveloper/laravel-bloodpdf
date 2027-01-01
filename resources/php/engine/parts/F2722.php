<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2722 {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ((15 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI6432U($l0);
F85::run($t3);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$l4 = ($l0 + 24) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = __loadI6432U($l4);
F85::run($t6);
} while (false);
__storeI64($l4, 0);
__storeI64($l0 + 72, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4 + 16, 0);
break 2;
} while (false);
do {
$l5 = $l1 & -16;
$t7 = !(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
$t9 = (($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
$l8 = ((($l1 >> 3) & 2305843009213693951)) & 2305843009213693950;
$t11 = ($l7 === $l8);
if ($t11) { break 1; }
$t12 = F292::run($l8, 8, 1194070857);
$l4 = ($t12 & 0xFFFFFFFF);
do {
$l9 = (($l1 & 0xFFFFFFFF)) & 4294967280;
$t13 = ($l9 === 0);
if ($t13) { break 1; }
__fill($__bloodpdfEngineM, $l4, 128, $l9);
} while (false);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l0);
F85::run($t16);
} while (false);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
do {
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 === $l5);
if ($t18) { break 1; }
$t19 = F267::run($l5, 4, 1194070857);
$l4 = ($t19 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = __loadI6432U($l0 + 24);
F85::run($t22);
} while (false);
__storeI64($l0 + 40, $l5);
__storeI64($l0 + 32, $l5);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l4);
} while (false);
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t23;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t24;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l8);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l4);
F534::run(($l3 + 8) & 0xFFFFFFFF, $l8, $l8, 1194070857);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t27;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t28;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t29);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
do {
$t30 = ($l7 !== $l8);
if ($t30) { break 1; }
$l1 = $l8;
$l9 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l1 === 0);
if ($t31) { break 2; }
__storeI64($l9, -9187201950435737472);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = (int)(($l6 === 0));
$l7 = 0;
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t32;
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 !== 0);
if ($t34) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l5);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l11);
F527::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 1194070857);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t35;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t36;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t37);
__storeI64($l0 + 32, $l1);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l11);
} while (false);
$l12 = ($l9) ? 1298688 : $l10;
$l13 = (\is_int($v64 = $l5 + 4294967295) ? $v64 : __add64($l5, 4294967295));
$l5 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l14 = (\is_int($v64 = $l8 + -2) ? $v64 : __add64($l8, -2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t38 = ($l7 === $l6);
if ($t38) { break 1; }
$l10 = ($l7 & 0xFFFFFFFF);
$t39 = __loadI6432U((($l12 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t39;
$l15 = (($l8 >> 25) & 549755813887);
do {
$l1 = $l5 & $l8;
$l9 = ($l4 + (((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t40;
$l17 = $l16 & -9187201950435737472;
$t41 = ($l17 === 0);
if ($t41) { break 1; }
$l8 = __ctz64($l17);
__storeI64($l9, (($l15 | 128) << (($l8 & 56) & 63)) ^ $l16);
break 3;
} while (false);
do {
$l1 = ($l8 ^ 1) & $l5;
$l9 = ($l4 + (((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t42;
$l17 = $l16 & -9187201950435737472;
$t43 = ($l17 === 0);
if ($t43) { break 1; }
$l8 = __ctz64($l17);
__storeI64($l9, (($l15 | 128) << (($l8 & 56) & 63)) ^ $l16);
break 3;
} while (false);
$l1 = __add64(($l14 & $l8), 2);
$l8 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = $l1 & $l14;
$l9 = ($l4 + (((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t44;
$l17 = $l16 & -9187201950435737472;
$t45 = ($l17 === 0);
if ($t45) { break 1; }
$l8 = __ctz64($l17);
__storeI64($l9, (($l15 | 128) << (($l8 & 56) & 63)) ^ $l16);
break 4;
} while (false);
do {
$l16 = ($l1 | 1) & $l5;
$l9 = ($l4 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t46;
$l18 = $l17 & -9187201950435737472;
$t47 = ($l18 === 0);
if ($t47) { break 1; }
$l8 = __ctz64($l18);
__storeI64($l9, (($l15 | 128) << (($l8 & 56) & 63)) ^ $l17);
$l1 = $l16;
break 4;
} while (false);
$l1 = (\is_int($v64 = $l8 + $l1) ? $v64 : __add64($l8, $l1));
$l8 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
continue 1;
}
} while (false);
__storeI64($l0 + 72, (\is_int($v64 = $l2 - $l6) ? $v64 : __sub64($l2, $l6)));
break 4;
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
__storeI32((($l11 + ((((((((($l8 >> 3) & 2305843009213693951)) | ($l1 << (3 & 63))) & $l13) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
continue 1;
}
} while (false);
F51::run(597035428, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
