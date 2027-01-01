<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2710 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = ($l5 === 0);
if ($t0) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2599::run($t1, $t2, 0, $l1, $l2, 0, $l5);
} while (false);
__storeI64($l6 + 8, $l5);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
$l8 = $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$l9 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = !(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t7 = __loadI328U((($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t8 = ($t7 !== 92);
if ($t8) { break 1; }
do {
$t9 = F2602::run($l1, $l2, ($l6 + 8) & 0xFFFFFFFF, $l2, 0);
$l5 = $t9;
$t10 = (($l5 & 255) === 0);
if ($t10) { break 1; }
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, 6);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1053233);
__storeI328($l0, 1);
__storeI64($l0 + 64, (\is_int($v64 = $l9 + $l4) ? $v64 : __add64($l9, $l4)));
break 14;
} while (false);
$l10 = (($l5 >> 32) & 4294967295);
do {
$t11 = ((549755813887 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$t12 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t12) { break 3; }
__storeI648((($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l10);
$l9 = 1;
break 10;
} while (false);
do {
$t13 = ((8796093022207 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
do {
$t14 = (($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$t15 = !__ltu64(((\is_int($v64 = $l7 - $l8) ? $v64 : __sub64($l7, $l8))), 2);
if ($t15) { break 5; }
} while (false);
F48::run(1033193304, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
$t16 = ((4785074604081151 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t16) { break 9; }
$t17 = (($l5 & 8998403161718784) === 237494511599616);
if ($t17) { break 9; }
$l9 = (\is_int($v64 = $l7 - $l8) ? $v64 : __sub64($l7, $l8));
do {
$t18 = ((281474976710655 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
do {
$t19 = (($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
$t20 = !(($l9 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t20) { break 6; }
} while (false);
F48::run(1033193304, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = (($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t21) { break 5; }
$t22 = (($l9 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t22) { break 5; }
$l11 = ($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328((($l11 + 3) & 0xFFFFFFFF), ((($l10 & 0xFFFFFFFF)) & 63) | 128);
__storeI328($l11, ((((($l5 >> 50) & 16383)) & 0xFFFFFFFF)) | 240);
__storeI328((($l11 + 2) & 0xFFFFFFFF), (((((($l5 >> 38) & 67108863)) & 0xFFFFFFFF)) & 63) | 128);
__storeI328((($l11 + 1) & 0xFFFFFFFF), (((((($l5 >> 44) & 1048575)) & 0xFFFFFFFF)) & 63) | 128);
$l9 = 4;
break 9;
} while (false);
$t23 = F2623::run($l1, $l2, $l9);
$l10 = $t23;
$t24 = !(($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t24) { break 6; }
do {
$l12 = ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t25 = __loadI328S($l12);
$l11 = $t25;
$t26 = (($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > __s32(4294967295));
if ($t26) { break 1; }
do {
$t27 = F2619::run($l1, $l2, $l10);
$l5 = $t27;
$t28 = !(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
$t29 = __loadI328U((($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t30 = ($t29 === 92);
if ($t30) { break 1; }
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, 13);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1053233);
__storeI328($l0, 1);
__storeI64($l0 + 64, (\is_int($v64 = $l5 + $l4) ? $v64 : __add64($l5, $l4)));
break 14;
} while (false);
$t31 = (($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t31) { break 6; }
$t32 = (($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t32) { break 6; }
$t33 = F2626::run($l12, (\is_int($v64 = $l5 - $l10) ? $v64 : __sub64($l5, $l10)));
$t34 = $t33 & 1;
if ($t34) { break 8; }
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, 6);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1053233);
__storeI328($l0, 1);
__storeI64($l0 + 64, (\is_int($v64 = $l9 + $l4) ? $v64 : __add64($l9, $l4)));
break 13;
} while (false);
$t35 = ($l11 === 92);
if ($t35) { break 6; }
__storeI328($l0 + 8, 0);
__storeI328($l0 + 72, 13);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 3);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1053233);
__storeI328($l0, 1);
__storeI64($l0 + 64, (\is_int($v64 = $l10 + $l4) ? $v64 : __add64($l10, $l4)));
break 12;
} while (false);
F48::run(1033193304, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328((($l11 + 1) & 0xFFFFFFFF), ((($l10 & 0xFFFFFFFF)) & 63) | 128);
__storeI328($l11, ((((($l5 >> 38) & 67108863)) & 0xFFFFFFFF)) | 192);
$l9 = 2;
break 6;
} while (false);
$l11 = ($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328((($l11 + 2) & 0xFFFFFFFF), ((($l10 & 0xFFFFFFFF)) & 63) | 128);
__storeI328($l11, ((((($l5 >> 44) & 1048575)) & 0xFFFFFFFF)) | 224);
__storeI328((($l11 + 1) & 0xFFFFFFFF), (((((($l5 >> 38) & 67108863)) & 0xFFFFFFFF)) & 63) | 128);
$l9 = 3;
break 5;
} while (false);
F48::run(1033193304, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1781641591, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l10;
} while (false);
$t36 = ($l5 === $l9);
if ($t36) { continue 3; }
$l10 = (\is_int($v64 = $l5 - $l9) ? $v64 : __sub64($l5, $l9));
F2599::run($l3, $l7, $l8, $l1, $l2, $l9, $l10);
__storeI64($l6 + 8, $l5);
$l8 = (\is_int($v64 = $l10 + $l8) ? $v64 : __add64($l10, $l8));
continue 3;
} while (false);
$l8 = (\is_int($v64 = $l9 + $l8) ? $v64 : __add64($l9, $l8));
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t37;
continue 1;
}
break;
}
} while (false);
__storeI64($l0 + 8, $l8);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
