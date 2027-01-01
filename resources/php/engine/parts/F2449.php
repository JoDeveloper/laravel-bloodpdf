<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2449 {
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l3 >= 33);
if ($t0) { break 1; }
$l5 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI32((((($t3 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l5 = $t4;
} while (false);
$l7 = ($l0 + 1472) & 0xFFFFFFFF;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l5 === 4294967295);
if ($t5) { break 2; }
do {
do {
do {
$l9 = $l5;
$t6 = !(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t7 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t8 = __loadI328U((($l3 + 26) & 0xFFFFFFFF));
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
F873::run($l4, $l7, $l5);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
__storeI64($l4 + 40, $l10);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 32, $t11);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 24, $t12);
$t13 = F1353::run(($l4 + 24) & 0xFFFFFFFF);
$l1 = $t13;
do {
$t14 = ($l10 < 1);
if ($t14) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
$t15 = $l1 & 1;
if ($t15) { break 1; }
$l1 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = !(($l9 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t19 = __loadI32((($t18 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t19;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = !(($l1 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t21) { break 3; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t23 = __loadI328U((((($t22 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t24 = ($t23 !== 19);
if ($t24) { break 1; }
F2449::run($l0, $l5, $l2, $l8);
break 4;
} while (false);
F133::run($l2, $l5);
break 3;
} while (false);
F48::run(138432098, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(138432098, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = __loadI32((($l3 + 8) & 0xFFFFFFFF));
$l5 = $t25;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
