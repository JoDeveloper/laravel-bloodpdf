<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2538 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($addr = $l0 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
$t1 = F2534::run($l0);
$l8 = $t1;
$t2 = F74::run(($l0 + 272) & 0xFFFFFFFF, 28, 3307835485);
$l9 = $t2;
__storeI328($l9 + 27, $l3 & 1);
__storeI328($l9 + 26, $l1);
__storeI3216($l9 + 24, $l2);
__storeI32($l9 + 20, 0);
__storeI32($l9 + 16, $l5);
__storeI32($l9 + 12, $l4);
__storeI64($l9 + 4, -1);
__storeI32($l9, $l8);
$t3 = F74::run(($l0 + 296) & 0xFFFFFFFF, 4, 3307835485);
__storeI32($t3, 4294967295);
do {
do {
do {
if (($addr = $l0 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $l8;
$t5 = !(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l0 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI32((($t6 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t7;
$t8 = F74::run(($l0 + 320) & 0xFFFFFFFF, 4, 3307835485);
__storeI32($t8, $l9);
do {
do {
$t9 = ($l9 === 4294967295);
if ($t9) { break 1; }
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
$t11 = !(($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t11) { break 5; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
do {
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 !== 0);
if ($t14) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l10);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l3);
F665::run(($l6 + 8) & 0xFFFFFFFF, $l10, $l10, 3307835485);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t15;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 288, $t17);
__storeI64($l0 + 280, $l10);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l3);
} while (false);
__storeI32((((($l3 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $l7);
break 2;
} while (false);
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t18;
$t19 = !(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t19) { break 3; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
do {
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l11);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l9);
F665::run(($l6 + 8) & 0xFFFFFFFF, $l11, $l11, 3307835485);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t23;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t24;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 288, $t25);
__storeI64($l0 + 280, $l10);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l9);
} while (false);
__storeI32((((($l9 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l7);
} while (false);
if (($addr = $l0 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t26;
do {
if (($addr = $l0 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
if (($addr = $l0 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t29;
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, $l10);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, $l9);
F527::run(($l6 + 8) & 0xFFFFFFFF, $l10, $l10, 3307835485);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t30;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 312, $t32);
__storeI64($l0 + 304, $l10);
__storeI32($l0 + 300, 0);
__storeI32($l0 + 296, $l9);
} while (false);
__storeI32((($l9 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F48::run(1653917742, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1653917742, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1653917742, 49);
throw new \RuntimeException('wasm trap: unreachable');
}
}
