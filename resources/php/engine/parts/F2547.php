<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2547 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
do {
do {
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t0;
$l9 = $l1;
$t1 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
do {
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t3;
$t4 = ($l10 === 4294967295);
if ($t4) { break 1; }
if (($addr = $l0 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = !(($l9 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
} while (false);
$t7 = F2538::run($l0, $l2, $l3, $l4, $l5, $l6);
$l11 = $t7;
break 6;
} while (false);
$t8 = F74::run(($l0 + 272) & 0xFFFFFFFF, 28, 2683657749);
$l11 = $t8;
__storeI328($l11 + 27, $l4 & 1);
__storeI328($l11 + 26, $l2);
__storeI3216($l11 + 24, $l3);
__storeI32($l11 + 20, 0);
__storeI32($l11 + 16, $l6);
__storeI32($l11 + 12, $l5);
__storeI32($l11 + 8, $l1);
__storeI32($l11 + 4, 4294967295);
__storeI32($l11, $l10);
$t9 = F74::run(($l0 + 296) & 0xFFFFFFFF, 4, 2683657749);
__storeI32($t9, 4294967295);
if (($addr = $l0 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = !(($l9 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t11) { break 2; }
if (($addr = $l0 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t13 = __loadI32((($t12 + $l11) & 0xFFFFFFFF));
$l1 = $t13;
$t14 = F74::run(($l0 + 320) & 0xFFFFFFFF, 4, 2683657749);
__storeI32($t14, $l1);
if (($addr = $l0 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = !(($l9 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN));
if ($t16) { break 3; }
if (($addr = $l0 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 + $l11) & 0xFFFFFFFF;
$l11 = ($l8 & 0xFFFFFFFF);
__storeI32($t18, $l11);
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
do {
do {
$t21 = ($l1 === 4294967295);
if ($t21) { break 1; }
$t22 = !(($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t22) { break 2; }
do {
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l7 + 24, 0);
__storeI64($l7 + 16, $l9);
__storeI32($l7 + 12, 0);
__storeI32($l7 + 8, $l4);
F665::run(($l7 + 8) & 0xFFFFFFFF, $l9, $l9, 2683657749);
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t25;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t26;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 288, $t27);
__storeI64($l0 + 280, $l9);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l4);
} while (false);
__storeI32((((($l4 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $l11);
break 7;
} while (false);
$t28 = !(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t28) { break 5; }
do {
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 !== 0);
if ($t30) { break 1; }
__storeI64($l7 + 24, 0);
__storeI64($l7 + 16, $l9);
__storeI32($l7 + 12, 0);
__storeI32($l7 + 8, $l4);
F665::run(($l7 + 8) & 0xFFFFFFFF, $l9, $l9, 2683657749);
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t31;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t32;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 288, $t33);
__storeI64($l0 + 280, $l9);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l4);
} while (false);
__storeI32((((($l4 + ((($l10 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l11);
break 6;
} while (false);
F48::run(1341828874, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1341828874, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1341828874, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1341828874, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1341828874, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l11;
}
}
