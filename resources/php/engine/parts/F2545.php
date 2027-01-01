<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2545 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
do {
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$t1 = !((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
__storeI64($l0 + 448, $l2);
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI32((($t3 + (((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t4;
$t5 = !(($l3 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
do {
do {
do {
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t6 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
if (($addr = $l0 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
$t10 = $l4;
if ($t10) { break 2; }
} while (false);
do {
if (($addr = $l3 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
if (($addr = $l0 + 580) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t13 = ($l3 !== $t12);
if ($t13) { break 1; }
if (($addr = $l0 + 552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
$t15 = $l4;
if ($t15) { break 3; }
} while (false);
if (($addr = $l0 + 582) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t17 = ($l3 !== $t16);
if ($t17) { break 3; }
if (($addr = $l0 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t18;
$t19 = ($l3 === 0);
if ($t19) { break 3; }
__storeI32($l0 + 556, ($l3 + 4294967295) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI32($l0 + 544, ($l4 + 4294967295) & 0xFFFFFFFF);
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = __loadI3216U((($l3 + 24) & 0xFFFFFFFF));
$l3 = $t21;
$t22 = !(($l3 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t22) { break 4; }
if (($addr = $l0 + 548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t23;
$t24 = ($l4 === 0);
if ($t24) { break 2; }
__storeI64($l1 + 24, -5764607523034234880);
__storeI32($l1 + 12, 0);
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t25 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t27;
$l5 = (int)(($l2 < -6917529027641081856));
__storeI32($l1 + 8, ($l5) ? $l3 : $t26);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, ($l5) ? (((($l2 >> 56) & 255)) & 31) : $t28);
$t29 = F299::run(($l1 + 8) & 0xFFFFFFFF, 1248432);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 2; }
__storeI32($l0 + 548, ($l4 + 4294967295) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI32($l0 + 552, ($l4 + 4294967295) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1922018177, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1922018177, 47);
throw new \RuntimeException('wasm trap: unreachable');
}
}
