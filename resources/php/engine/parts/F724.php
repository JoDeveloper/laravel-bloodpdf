<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F724 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F78::run(($l5 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 3804511395);
if (($addr = $l5 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
} while (false);
__storeI64($l5 + 104, $l7);
__storeI64($l5 + 96, 0);
__storeI32($l5 + 92, 0);
__storeI32($l5 + 88, $l6);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$t5 = ((($l6 + 1) & 0xFFFFFFFF) < 2);
if ($t5) { break 1; }
$t6 = ((($l6 + 4294901762) & 0xFFFFFFFF) < 2);
if ($t6) { break 1; }
$t7 = ($l6 === 65279);
if ($t7) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
$t9 = F74::run(($l5 + 88) & 0xFFFFFFFF, 8, 3804511395);
__storeI64($t9, $l7);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
$l9 = (((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : 1;
if (($addr = $l5 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
$l11 = $l10;
$l2 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t12 = ($l2 === $l9);
if ($t12) { break 1; }
$l7 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l1 = ($l10 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 6) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l12 = $t13;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t14;
if (($addr = $l1 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l14 = $t15;
$l6 = $l14 & 65535;
$l1 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t16 = (((int)(($l2 === 0))) === 0);
if ($t16) { break 1; }
$l2 = 0;
break 4;
} while (false);
$t17 = __loadI3216U((($l1 + 4) & 0xFFFFFFFF));
$t18 = ($t17 <= $l6);
if ($t18) { break 3; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l1 + 8) & 0xFFFFFFFF), $t19);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F97::run(($l5 + 64) & 0xFFFFFFFF, __add64(((\is_int($v64 = $l8 * 20) ? $v64 : __mul64($l8, 20))), 512));
F98::run(($l5 + 64) & 0xFFFFFFFF, 1094220, 244);
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t20 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
$l2 = (\is_int($v64 = $l9 + 100) ? $v64 : __add64($l9, 100));
$l15 = ((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l2 : $l8;
$l2 = (\is_int($v64 = $l15 - $l9) ? $v64 : __sub64($l15, $l9));
$t21 = !(($l15 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t21) { break 2; }
F45::run(1902255697, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 === 0);
if ($t23) { break 1; }
F85::run($l10);
} while (false);
F98::run(($l5 + 64) & 0xFFFFFFFF, 1094700, 62);
F264::run($l5, ($l5 + 64) & 0xFFFFFFFF);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t24;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t25;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t26);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l2);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
} while (false);
F726::run(($l5 + 64) & 0xFFFFFFFF, $l2);
F98::run(($l5 + 64) & 0xFFFFFFFF, 1093937, 13);
$l16 = ((($l15 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l9 === $l16);
if ($t27) { break 2; }
$l6 = ($l10 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t28;
if (($addr = $l6 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
F99::run(($l5 + 64) & 0xFFFFFFFF, 60);
F727::run(($l5 + 64) & 0xFFFFFFFF, $l6);
F98::run(($l5 + 64) & 0xFFFFFFFF, 1068467, 3);
do {
do {
do {
do {
$t30 = (($l1 & 3221225472) === 1073741824);
if ($t30) { break 1; }
$l6 = ($l1 + 4294903040) & 0xFFFFFFFF;
$t31 = ($l6 >= 3);
if ($t31) { break 2; }
$l11 = 102;
$l6 = (((($l6 * 3) & 0xFFFFFFFF)) + 102) & 0xFFFFFFFF;
break 3;
} while (false);
$l1 = $l1 & 1073741823;
$t32 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t32) { break 3; }
$l6 = ($l3 + ((($l1 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t33;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t34;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = !(($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t35) { break 4; }
F119::run(($l5 + 48) & 0xFFFFFFFF, $l6, $l2);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t36;
do {
if (($addr = $l5 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t37;
$t38 = ($l1 < 65536);
if ($t38) { break 1; }
F727::run(($l5 + 64) & 0xFFFFFFFF, (((($l1 + 67043328) & 0xFFFFFFFF) >> (10 & 31)) + 4294957056) & 0xFFFFFFFF);
$l1 = ($l1 & 1023) | 4294958080;
} while (false);
F727::run(($l5 + 64) & 0xFFFFFFFF, $l1);
continue 1;
}
} while (false);
do {
do {
$t39 = ((($l1 + 4294902027) & 0xFFFFFFFF) < 8);
if ($t39) { break 1; }
$t40 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > __s32(4294967295));
if ($t40) { break 2; }
$l6 = $l1 & 32767;
$l11 = ($l1 >> (15 & 31)) & 32767;
break 3;
} while (false);
$l11 = 1604;
do {
$t41 = ($l1 >= 65271);
if ($t41) { break 1; }
$l6 = 1570;
break 3;
} while (false);
$l6 = (($l1 < 65273)) ? 1571 : ((($l1 < 65275)) ? 1573 : 1575);
break 2;
} while (false);
do {
$t42 = ($l1 !== 58744);
if ($t42) { break 1; }
$l6 = 1410;
$l11 = 1400;
break 2;
} while (false);
do {
$t43 = ($l1 < 65536);
if ($t43) { break 1; }
$l6 = ($l1 & 1023) | 4294958080;
$l11 = (($l1 >> (10 & 31)) + 4294956992) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = 0;
$l11 = $l1;
} while (false);
F727::run(($l5 + 64) & 0xFFFFFFFF, $l11);
$t44 = (($l6 & 65535) === 0);
if ($t44) { break 1; }
F727::run(($l5 + 64) & 0xFFFFFFFF, $l6);
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
F98::run(($l5 + 64) & 0xFFFFFFFF, 1097045, 2);
continue 1;
}
} while (false);
F98::run(($l5 + 64) & 0xFFFFFFFF, 1093951, 10);
$l9 = $l15;
continue 1;
}
} while (false);
$l1 = ($l10 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l1 + 6, $l12);
__storeI3216($l1 + 4, $l14);
__storeI32($l1, $l13);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l2 = $l7;
continue 1;
}
}
}
