<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1615 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
do {
$t0 = ((128 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$t2 = ($l7 === 0);
if ($t2) { break 1; }
do {
do {
do {
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
$t4 = !(($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l9 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t5;
$t6 = __loadI32((((($l10 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l11 = $t6;
$l12 = ($l4 & 0xFFFFFFFF);
$l13 = ($l12 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l11;
$t7 = ($l2 === 4294967295);
if ($t7) { break 6; }
$t8 = ($l7 === 0);
if ($t8) { break 6; }
$t9 = !(($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
$l14 = ($l10 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t10;
if (($addr = $l14 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 !== 1);
if ($t12) { continue 1; }
__storeI32($l6, ($l7 + 4294967295) & 0xFFFFFFFF);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t13;
$t14 = !(($l4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t14) { break 4; }
do {
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = F1604::run($l0, $l1, $l2, ($t15 + $l13) & 0xFFFFFFFF, $l5, $l6);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
do {
$t18 = ($l9 !== $l15);
if ($t18) { break 1; }
$s0 = 1;
return $s0;
} while (false);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = !(($l4 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN));
if ($t20) { break 6; }
$l14 = 1;
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = __loadI328U((($t21 + $l12) & 0xFFFFFFFF));
$t23 = F1611::run($l0, $l1, $l2, $t22, $l3, $l9, $l5, $l6);
$t24 = $t23 & 1;
if ($t24) { break 8; }
} while (false);
$l14 = 1;
$t25 = F1615::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
$t26 = $t25 & 1;
if ($t26) { break 7; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t27;
continue 1;
}
} while (false);
F48::run(1597168157, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1597168157, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1597168157, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1597168157, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
} while (false);
return $l14;
}
}
