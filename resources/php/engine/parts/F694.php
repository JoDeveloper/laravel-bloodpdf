<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F694 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = F341::run($l1, 1235784);
$t1 = $t0 & 1;
if ($t1) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
__storeI64($l2 + 48, $l3);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 40, $t3);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 32, $t4);
do {
do {
$t5 = ($l3 > 0);
if ($t5) { break 1; }
$t6 = ($l3 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F73::run(($l2 + 32) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
} while (false);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t9;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
break 2;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l3 < -6917529027641081856));
$l7 = ($l6) ? (((($l3 >> 56) & 255)) & 31) : $t13;
F97::run(($l2 + 56) & 0xFFFFFFFF, $l7);
$l8 = ($l6) ? $l1 : $l5;
$l9 = ($l8 + 2) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = 0;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l4 & 0xFFFFFFFF);
$l5 = ($l9 + $l1) & 0xFFFFFFFF;
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$l3 = $l4;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t14 = !(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$l4 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t15;
$t16 = ($l6 !== 92);
if ($t16) { break 1; }
$t17 = (($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t17) { break 3; }
} while (false);
do {
$l1 = $l11 & 255;
$t18 = ($l1 === 0);
if ($t18) { break 1; }
$l11 = (($l6 === $l1)) ? 0 : $l11;
continue 8;
} while (false);
$l11 = $l6;
$t19 = ($l6 === 34);
if ($t19) { continue 7; }
$l11 = $l6;
$t20 = ($l6 === 39);
if ($t20) { continue 7; }
$t21 = ($l6 !== 47);
if ($t21) { break 6; }
$t22 = !(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t22) { break 6; }
$t23 = __loadI328U((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t24 = ($t23 !== 42);
if ($t24) { break 6; }
$t25 = (($l3 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t25) { break 4; }
F212::run(($l2 + 56) & 0xFFFFFFFF, ($l8 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l3 - $l10) ? $v64 : __sub64($l3, $l10)));
F99::run(($l2 + 56) & 0xFFFFFFFF, 32);
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l4 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t26 = (($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
$l10 = $l7;
continue 10;
} while (false);
do {
do {
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 !== 42);
if ($t28) { break 1; }
$t29 = __loadI328U((($l5 + 1) & 0xFFFFFFFF));
$t30 = ($t29 === 47);
if ($t30) { break 2; }
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = $l4;
continue 2;
} while (false);
break;
}
$l10 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
continue 8;
} while (false);
$t31 = (($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t31) { break 4; }
F212::run(($l2 + 56) & 0xFFFFFFFF, ($l8 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l7 - $l10) ? $v64 : __sub64($l7, $l10)));
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t32;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t33;
F639::run(($l2 + 8) & 0xFFFFFFFF, (($l3 === 0)) ? 1298688 : $l6, $l3);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t34;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t35;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t36;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t37;
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 === 0);
if ($t39) { break 8; }
F85::run($l6);
break 8;
} while (false);
$l5 = ($l5 + 2) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
continue 1;
}
} while (false);
F48::run(1391325613, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1391325613, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = 0;
continue 1;
}
break;
}
} while (false);
__storeI32($l0, $l5);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
