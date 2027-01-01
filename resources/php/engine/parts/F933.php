<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F933 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 140, 0);
__storeI32($l4 + 136, 1097352);
__storeI64($l4 + 148, 0);
__storeI32($l4 + 156, 0);
F191::run($l1, ($l4 + 136) & 0xFFFFFFFF);
F186::run(($l4 + 136) & 0xFFFFFFFF, 1054172, 3, 493310323);
__storeI64($l4 + 116, 0);
__storeI32($l4 + 112, 1097352);
__storeI64($l4 + 124, 0);
__storeI32($l4 + 132, 0);
F191::run($l1, ($l4 + 112) & 0xFFFFFFFF);
F186::run(($l4 + 112) & 0xFFFFFFFF, 1051657, 5, 493310323);
__storeI64($l4 + 92, 0);
__storeI32($l4 + 88, 1097352);
__storeI64($l4 + 100, 0);
__storeI32($l4 + 108, 0);
F191::run($l1, ($l4 + 88) & 0xFFFFFFFF);
F186::run(($l4 + 88) & 0xFFFFFFFF, 1055137, 6, 493310323);
__storeI64($l4 + 68, 0);
__storeI32($l4 + 64, 1097352);
__storeI64($l4 + 76, 0);
__storeI32($l4 + 84, 0);
F191::run($l1, ($l4 + 64) & 0xFFFFFFFF);
F186::run(($l4 + 64) & 0xFFFFFFFF, 1051826, 4, 493310323);
F928::run($l0, ($l4 + 136) & 0xFFFFFFFF);
F928::run($l0, ($l4 + 112) & 0xFFFFFFFF);
F928::run($l0, ($l4 + 88) & 0xFFFFFFFF);
F928::run($l0, ($l4 + 64) & 0xFFFFFFFF);
F704::run(($l4 + 8) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
do {
do {
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$t3 = __ltu64(-5, ((\is_int($v64 = $l6 + -5) ? $v64 : __add64($l6, -5))));
if ($t3) { break 1; }
F344::run($l1, $l6, $l5);
do {
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 < 1);
if ($t5) { break 1; }
F64::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 88) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 < 1);
if ($t11) { break 3; }
$l0 = ($l4 + 136) & 0xFFFFFFFF;
break 2;
} while (false);
F934::run(($l4 + 32) & 0xFFFFFFFF, $l6);
do {
do {
do {
do {
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t12;
$t13 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t15;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t16;
F932::run($l0, ($l4 + 136) & 0xFFFFFFFF, ($l1 + (__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
do {
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run(($l4 + 136) & 0xFFFFFFFF);
} while (false);
$t19 = !(($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t19) { break 2; }
F932::run($l0, ($l4 + 112) & 0xFFFFFFFF, ($l1 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
do {
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$t22 = !(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t22) { break 3; }
F932::run($l0, ($l4 + 88) & 0xFFFFFFFF, ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
do {
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F64::run(($l4 + 88) & 0xFFFFFFFF);
} while (false);
$t25 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t25) { break 4; }
F932::run($l0, ($l4 + 64) & 0xFFFFFFFF, ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
F344::run($l1, $l6, $l5);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 < 1);
if ($t27) { break 6; }
$l0 = ($l4 + 64) & 0xFFFFFFFF;
break 5;
} while (false);
F48::run(246655161, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(246655161, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(246655161, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(246655161, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 160) & 0xFFFFFFFF;
}
}
