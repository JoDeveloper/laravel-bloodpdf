<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2454 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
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
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
do {
if (($addr = $l0 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
__storeI64($l0 + 456, 0);
if (($addr = $l0 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
__storeI64($l0 + 464, 0);
if (($addr = $l0 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
__storeI64($l0 + 472, 0);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 72, 0);
__storeI64($l1 + 80, 0);
$l5 = ($l0 + 280) & 0xFFFFFFFF;
$l6 = ($l2 + 24) & 0xFFFFFFFF;
if (($addr = $l0 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
if (($addr = $l0 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l0 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
if (($addr = $l0 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
$l11 = 0;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l3 === $l11);
if ($t9) { break 2; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t10;
$l14 = $l13;
$t11 = !(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t11) { break 4; }
do {
$t12 = ($l7 !== 0);
if ($t12) { break 1; }
__storeI64($l1 + 104, 0);
__storeI64($l1 + 96, $l8);
__storeI32($l1 + 92, 0);
__storeI32($l1 + 88, $l9);
F2455::run(($l1 + 88) & 0xFFFFFFFF, $l8, $l8);
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t13;
if (($addr = $l1 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
if (($addr = $l1 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t15;
__storeI64($l0 + 656, $l7);
__storeI64($l0 + 648, $l8);
__storeI32($l0 + 644, 0);
__storeI32($l0 + 640, $l9);
} while (false);
$l13 = ($l9 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l13 + 4, ($l11 & 0xFFFFFFFF));
__storeI32($l13, $l10);
F726::run(($l1 + 64) & 0xFFFFFFFF, $l14);
F99::run(($l1 + 64) & 0xFFFFFFFF, 32);
F726::run(($l1 + 64) & 0xFFFFFFFF, $l12);
F99::run(($l1 + 64) & 0xFFFFFFFF, 10);
$t16 = __loadI64((($l6 + 4294967280) & 0xFFFFFFFF));
$l14 = __add64(((\is_int($v64 = $t16 + $l12) ? $v64 : __add64($t16, $l12))), 1);
$t17 = (($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t17) { break 5; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l6 = ($l6 + 32) & 0xFFFFFFFF;
$l12 = $l14;
continue 1;
}
} while (false);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 40, 0);
F98::run(($l1 + 40) & 0xFFFFFFFF, 1093115, 17);
F726::run(($l1 + 40) & 0xFFFFFFFF, $l3);
F98::run(($l1 + 40) & 0xFFFFFFFF, 1091297, 8);
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F726::run(($l1 + 40) & 0xFFFFFFFF, $t18);
$l11 = $l3;
$l6 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l11 === 0);
if ($t19) { break 2; }
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 32, $t20);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 24, $t21);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t22);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t23);
do {
$t24 = ($l4 !== 0);
if ($t24) { break 1; }
F284::run(($l1 + 8) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t26;
F212::run(($l1 + 64) & 0xFFFFFFFF, (($l12 === 0)) ? 1298688 : $t25, $l12);
F721::run(($l1 + 8) & 0xFFFFFFFF);
F99::run(($l1 + 64) & 0xFFFFFFFF, 10);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l6 = ($l6 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t27 = __loadI64(0 + 1298456);
$l11 = $t27;
$l12 = $l11 & 4294967295;
__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1)))) | ($l11 & -4294967296));
F723::run($l2, ($l2) ? ((($l4 === 0)) ? $l3 : 0) : $l3, $l4);
__storeI6432(0 + 1298456, $l11);
if (($addr = $l1 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t28;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t29;
if (($addr = $l1 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t30;
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t31;
$t32 = F1124::run($l5, (($l11 === 0)) ? 1298688 : $l6, $l11, (($l12 === 0)) ? 1298688 : $l13, $l12, 1);
do {
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 === 0);
if ($t34) { break 1; }
F85::run($l6);
} while (false);
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 === 0);
if ($t36) { break 1; }
F85::run($l13);
} while (false);
F1125::run($l0);
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1577328733, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1577328733, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
