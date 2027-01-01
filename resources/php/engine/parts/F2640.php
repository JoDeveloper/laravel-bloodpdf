<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2640 {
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
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
$t2 = (($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t4;
$t5 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l9 < -6917529027641081856));
$l9 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t7;
$t8 = !(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
__storeI64($l4 + 96, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 88, $t10);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t11);
do {
do {
$t12 = ($l7 > 0);
if ($t12) { break 1; }
$t13 = ($l7 !== -5764607523034234880);
if ($t13) { break 2; }
} while (false);
F73::run(($l4 + 80) & 0xFFFFFFFF);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t14;
} while (false);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l4 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
if (($addr = $l4 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
break 2;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($l10) ? $l1 : $t18;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = (($l5 < -6917529027641081856)) ? $l2 : $t19;
$t20 = F2645::run($l10, $l9, $l2, $l6, 0);
$l11 = $t20;
$t21 = ($l11 !== $l9);
if ($t21) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t22;
__storeI64($l4 + 72, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 64, $t23);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 56, $t24);
do {
do {
$t25 = ($l7 > 0);
if ($t25) { break 1; }
$t26 = ($l7 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l4 + 56) & 0xFFFFFFFF);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t27;
} while (false);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t28;
if (($addr = $l4 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t29;
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t30;
break 2;
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l7 < -6917529027641081856)) ? $l3 : $t31;
do {
$t32 = ((23 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, 0);
__storeI64($l4 + 104, 0);
F2643::run(($l4 + 104) & 0xFFFFFFFF, 0, $l10, $l9, 0, $l11);
$l7 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F2643::run(($l4 + 104) & 0xFFFFFFFF, $l11, $l1, $l8, 0, $l8);
$l5 = (\is_int($v64 = $l7 + $l6) ? $v64 : __add64($l7, $l6));
$l11 = (\is_int($v64 = $l11 + $l8) ? $v64 : __add64($l11, $l8));
$t33 = F2645::run($l10, $l9, $l2, $l6, $l5);
$l7 = $t33;
$l12 = (\is_int($v64 = $l7 - $l5) ? $v64 : __sub64($l7, $l5));
F2643::run(($l4 + 104) & 0xFFFFFFFF, $l11, $l10, $l9, $l5, $l12);
$l11 = (\is_int($v64 = $l12 + $l11) ? $v64 : __add64($l12, $l11));
$t34 = ($l7 !== $l9);
if ($t34) { continue 1; }
break;
}
$t35 = !(($l11 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN));
if ($t35) { break 4; }
F642::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, $l11, 2485271981);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t36;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t37;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t38;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t39;
break 2;
} while (false);
F78::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 0, $l9, 1, 2485271981);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t40;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t41;
$l3 = ($l13 & 0xFFFFFFFF);
F2599::run($l3, $l9, 0, $l10, $l9, 0, $l11);
do {
$l14 = (int)(($l8 === 0));
$t42 = $l14;
if ($t42) { break 1; }
F2599::run($l3, $l9, $l11, $l1, $l8, 0, $l8);
} while (false);
$l5 = (\is_int($v64 = $l11 + $l8) ? $v64 : __add64($l11, $l8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = (\is_int($v64 = $l11 + $l6) ? $v64 : __add64($l11, $l6));
do {
$t43 = F2645::run($l10, $l9, $l2, $l6, $l12);
$l11 = $t43;
$t44 = ($l12 === $l11);
if ($t44) { break 1; }
$l15 = (\is_int($v64 = $l11 - $l12) ? $v64 : __sub64($l11, $l12));
F2599::run($l3, $l9, $l5, $l10, $l9, $l12, $l15);
$l5 = (\is_int($v64 = $l15 + $l5) ? $v64 : __add64($l15, $l5));
} while (false);
do {
$t45 = ($l11 === $l9);
if ($t45) { break 1; }
$t46 = $l14;
if ($t46) { continue 2; }
F2599::run($l3, $l9, $l5, $l1, $l8, 0, $l8);
$l5 = (\is_int($v64 = $l5 + $l8) ? $v64 : __add64($l5, $l8));
continue 2;
} while (false);
break;
}
$t47 = (($l9 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t47) { break 4; }
do {
$t48 = ($l5 !== 0);
if ($t48) { break 1; }
F85::run($l13 & 4294967295);
$l3 = 0;
$l7 = 0;
} while (false);
$l10 = 0;
} while (false);
__storeI32($l0, $l3);
__storeI32($l0 + 4, $l10);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return;
} while (false);
F49::run(1242635990);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1242635990, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1242635990, 224);
throw new \RuntimeException('wasm trap: unreachable');
}
}
