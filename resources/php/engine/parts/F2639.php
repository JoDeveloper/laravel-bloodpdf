<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2639 {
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
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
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
$t5 = (((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t4) !== $l6);
if ($t5) { break 1; }
do {
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t7;
$t8 = (($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = (($l5 < -6917529027641081856)) ? $l2 : $t9;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l7 < -6917529027641081856)) ? $l3 : $t10;
$t11 = F21::run($l2, $l3, ($l6 & 0xFFFFFFFF));
$t12 = ($t11 === 0);
if ($t12) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = (($l8 < -6917529027641081856)) ? $l1 : $t13;
$t14 = F2645::run($l10, $l9, $l2, $l6, 0);
$l5 = $t14;
$t15 = ($l5 !== $l9);
if ($t15) { break 2; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
__storeI64($l4 + 72, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 64, $t17);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 56, $t18);
do {
do {
$t19 = ($l7 > 0);
if ($t19) { break 1; }
$t20 = ($l7 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F73::run(($l4 + 56) & 0xFFFFFFFF);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t21;
} while (false);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t22;
if (($addr = $l4 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t23;
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t24;
break 3;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t25;
__storeI64($l4 + 96, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 88, $t26);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t27);
do {
do {
$t28 = ($l7 > 0);
if ($t28) { break 1; }
$t29 = ($l7 !== -5764607523034234880);
if ($t29) { break 2; }
} while (false);
F73::run(($l4 + 80) & 0xFFFFFFFF);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t30;
} while (false);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t31;
if (($addr = $l4 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t32;
if (($addr = $l4 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t33;
break 2;
} while (false);
do {
$t34 = ((23 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, 0);
__storeI64($l4 + 104, 0);
F2643::run(($l4 + 104) & 0xFFFFFFFF, 0, $l10, $l9, 0, $l9);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = !(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t35) { break 2; }
F2643::run(($l4 + 104) & 0xFFFFFFFF, $l5, $l3, $l6, 0, $l6);
$t36 = F2645::run($l10, $l9, $l2, $l6, (\is_int($v64 = $l5 + $l6) ? $v64 : __add64($l5, $l6)));
$l5 = $t36;
continue 1;
}
} while (false);
F642::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, $l9, 4284111841);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t37;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t38;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t39;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t40;
break 2;
} while (false);
F78::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 0, $l9, 1, 4284111841);
$t41 = !(($l9 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN));
if ($t41) { break 3; }
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t42;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t43;
do {
$l11 = ($l9 & 0xFFFFFFFF);
$t44 = ($l11 === 0);
if ($t44) { break 1; }
__copy($__bloodpdfEngineM, $l1, $l10, $l11);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = !(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t45) { break 2; }
F2599::run($l1, $l9, $l5, $l3, $l6, 0, $l6);
$t46 = F2645::run($l10, $l9, $l2, $l6, (\is_int($v64 = $l5 + $l6) ? $v64 : __add64($l5, $l6)));
$l5 = $t46;
continue 1;
}
} while (false);
$l2 = 0;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return;
} while (false);
F49::run(2142055920);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2142055920, 105);
throw new \RuntimeException('wasm trap: unreachable');
}
}
