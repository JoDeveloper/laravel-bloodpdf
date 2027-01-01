<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1522 {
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
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (int)(($l7 < -6917529027641081856));
$l9 = ($l8) ? (((($l7 >> 56) & 255)) & 31) : $t1;
$t2 = ($l9 !== 0);
if ($t2) { break 1; }
do {
$t3 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) <= __s32(0));
if ($t3) { break 1; }
$l7 = (\is_int($v64 = $l0 + -1) ? $v64 : __add64($l0, -1));
break 4;
} while (false);
$l7 = 0;
$t4 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) > __s32(4294967295));
if ($t4) { break 3; }
$l10 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t5 = ($l10 < $l2);
if ($t5) { break 2; }
$l7 = ($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0);
$t6 = (int)(($l7 < 0));
$l7 = (\is_int($v64 = $l10 + $l7) ? $v64 : __add64($l10, $l7));
$t7 = ($t6 === ((int)(($l7 < $l10))));
if ($t7) { break 3; }
F45::run(1244023243, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l8) ? $l1 : $t8;
$l12 = ($l9 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t9 = ($l6 === $l4);
if ($t9) { break 1; }
$l13 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l14 = ($l3 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l7 === 0);
if ($t11) { break 3; }
do {
do {
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t12 + $l1) & 0xFFFFFFFF;
$t13 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l10 = $t13;
$t14 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l10 < -6917529027641081856));
$t15 = ((($l15) ? (((($l10 >> 56) & 255)) & 31) : $t14) !== $l9);
if ($t15) { break 1; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t17 = F21::run(($l15) ? $l8 : $t16, $l11, $l12);
$t18 = ($t17 === 0);
if ($t18) { break 2; }
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t19 = F74::run(($l5 + 8) & 0xFFFFFFFF, 8, 2488046487);
__storeI64($t19, $l6);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
$t21 = ($l7 === 0);
if ($t21) { break 1; }
$t22 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < __s32(0));
if ($t22) { break 2; }
$l1 = (($l0 > 1)) ? $l0 : 1;
$l10 = $l1;
$t23 = (($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t23) { break 3; }
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t24;
$t25 = __loadI64((((($l8 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l7 = $t25;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 === 0);
if ($t27) { break 10; }
F85::run($l8);
break 10;
} while (false);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 === 0);
if ($t29) { break 5; }
$t30 = __loadI6432U($l5 + 8);
F85::run($t30);
break 5;
} while (false);
$t31 = ($l0 === 2147483648);
if ($t31) { break 2; }
do {
$l10 = ((0 - $l0) & 0xFFFFFFFF);
$t32 = (($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t33;
$t34 = __loadI64((((($l1 + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t34;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 === 0);
if ($t36) { break 9; }
F85::run($l1);
break 9;
} while (false);
do {
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = __loadI6432U($l5 + 8);
F85::run($t39);
} while (false);
$l7 = (\is_int($v64 = $l7 - $l10) ? $v64 : __sub64($l7, $l10));
break 8;
} while (false);
do {
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$t42 = __loadI6432U($l5 + 8);
F85::run($t42);
} while (false);
$l7 = (\is_int($v64 = $l10 - $l7) ? $v64 : __sub64($l10, $l7));
$l10 = (\is_int($v64 = $l2 + $l7) ? $v64 : __add64($l2, $l7));
$t43 = (((int)(($l7 < 0))) !== ((int)(($l10 < $l2))));
if ($t43) { break 2; }
$l7 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$t44 = ($l7 < $l10);
if ($t44) { break 7; }
F45::run(1244023243, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1244023243, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1244023243, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l2;
break 4;
} while (false);
$l6 = $l13;
continue 1;
}
} while (false);
F45::run(1244023243, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return $l7;
}
}
