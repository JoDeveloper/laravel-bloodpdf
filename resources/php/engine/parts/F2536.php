<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2536 {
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
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$l6 = ($l5 - $l3) & 0xFFFFFFFF;
$t1 = ($l6 > $l5);
if ($t1) { break 1; }
if (($addr = $l0 + 572) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t3 = F2538::run($l0, 1, $t2, 0, $l6, $l3);
$l6 = $t3;
if (($addr = $l0 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = $t4;
if ($t5) { break 3; }
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ((127 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 3; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l7 < -6917529027641081856));
$l8 = ($l3) ? (((($l7 >> 56) & 255)) & 31) : $t9;
$l9 = ((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l2;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ((($l3) ? $l1 : $t10) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t11 = ($l9 !== $l7);
if ($t11) { break 1; }
$l7 = $l9;
break 4;
} while (false);
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t12;
$t13 = ($l5 === 38);
if ($t13) { break 3; }
$t14 = ($l5 === 60);
if ($t14) { break 3; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
F45::run(664811337, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = (\is_int($v64 = $l7 + 5) ? $v64 : __add64($l7, 5));
$t15 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t15) { break 3; }
$t16 = (($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
$t17 = F2286::run($l1, $l7, 1248096);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 1; }
do {
$t19 = !(($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
if (($addr = $l0 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
$l7 = (\is_int($v64 = $l7 - $l2) ? $v64 : __sub64($l7, $l2));
F2550::run($l0, $l7);
F2553::run(($l0 + 368) & 0xFFFFFFFF, $l1, $l2, $l7);
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t21;
$l8 = $l6;
$t22 = !(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t22) { break 5; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t23;
$l3 = ($l2 & 0xFFFFFFFF);
do {
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l2);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F665::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l2, 1329622675);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t26;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t27;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 288, $t28);
__storeI64($l0 + 280, $l2);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l5);
} while (false);
__storeI32((((($l5 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l3);
if (($addr = $l0 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t29;
$t30 = !(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t30) { break 6; }
$l1 = ($l0 + 272) & 0xFFFFFFFF;
$l11 = ($l0 + 296) & 0xFFFFFFFF;
if (($addr = $l0 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t31;
do {
if (($addr = $l0 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 !== 0);
if ($t33) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l2);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F527::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l2, 1329622675);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t34;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t35;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 312, $t36);
__storeI64($l0 + 304, $l2);
__storeI32($l0 + 300, 0);
__storeI32($l0 + 296, $l5);
} while (false);
__storeI32((($l5 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
$t37 = F74::run($l1, 28, 1329622675);
$l3 = $t37;
__storeI64($l3 + 20, 562949953421312);
__storeI6432($l3 + 16, $l7);
__storeI32($l3 + 12, $l10);
__storeI64($l3 + 4, -1);
__storeI32($l3, $l6);
$t38 = F74::run($l11, 4, 1329622675);
__storeI32($t38, 4294967295);
$t39 = F74::run(($l0 + 320) & 0xFFFFFFFF, 4, 1329622675);
__storeI32($t39, 4294967295);
} while (false);
$l2 = $l9;
break 2;
} while (false);
if (($addr = $l0 + 572) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t41 = F2539::run($l0, $l6, $t40, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F45::run(664811337, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(664811337, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(664811337, 108);
throw new \RuntimeException('wasm trap: unreachable');
}
}
