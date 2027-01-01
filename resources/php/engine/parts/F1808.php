<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1808 {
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
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 3416) & 0xFFFFFFFF;
do {
do {
if (($addr = $l1 + 3424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$l7 = $l3;
$t1 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t2 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 4294967295);
if ($t4) { break 1; }
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t5);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t6);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t7);
break 2;
} while (false);
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = !(($l7 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t10 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t11 = F1369::run($l2, $l9);
$l8 = $t11;
if (($addr = $l9 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t13 = F116::run($l2, $l8, $t12);
$l10 = $t13;
if (($addr = $l9 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = F117::run($l2, $l8, $t14);
$l11 = -$t15;
$t16 = F1174::run($l2, $l8, $l9);
$l12 = $t16;
$l9 = 0;
do {
$t17 = ($l8 < 14);
if ($t17) { break 1; }
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(__ltu64(((($l8 + 4294967282) & 0xFFFFFFFF)), $t18));
} while (false);
F140::run(($l4 + 32) & 0xFFFFFFFF, $l9, $l12, $l10, $l11);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 95);
__storeI32($l4 + 52, 0);
__storeI32($l4 + 48, 1049201);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l10 + $t19;
$t20 = F1371::run($l2, $l8, ($l4 + 48) & 0xFFFFFFFF);
$l9 = $t20 & 1;
do {
$t21 = ($l3 > 2047);
if ($t21) { break 1; }
do {
$t22 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
do {
if (($addr = $l1 + 3432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t23;
$t24 = (($l7 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
$t25 = __loadI6432U($l1 + 3416);
$l14 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l15 = $l13 << (1 & 63);
F78::run(($l4 + 8) & 0xFFFFFFFF, $t25, $l6, $l13, 24, ((($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l15, 0, 1164100693);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t26;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3432, $t27);
__storeI32($l1 + 3420, 0);
__storeI6432($l1 + 3416, $l13);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t28) { break 2; }
$t29 = F74::run($l5, 24, 233210267);
$l2 = $t29;
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
__storeI328($l2 + 20, 0);
__storeI32($l2 + 16, 4294967295);
if (($addr = $l1 + 3424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t30;
continue 1;
}
} while (false);
$t31 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t31) { break 3; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t32;
do {
if (($addr = $l1 + 3432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 !== 0);
if ($t34) { break 1; }
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, $l6);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, $l2);
F2114::run(($l4 + 72) & 0xFFFFFFFF, $l6, $l6);
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t35;
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t36;
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3432, $t37);
__storeI64($l1 + 3424, $l6);
__storeI32($l1 + 3420, 0);
__storeI32($l1 + 3416, $l2);
} while (false);
$l2 = ($l2 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI328($l2 + 20, $l9);
__storeI32($l2 + 16, $l8);
__storeF64($l2 + 8, $l12);
__storeF64($l2, $l10);
} while (false);
__storeI328($l0 + 20, $l9);
__storeI32($l0 + 16, $l8);
__storeF64($l0 + 8, $l12);
__storeF64($l0, $l10);
break 3;
} while (false);
F48::run(116605133, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(116605133, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
