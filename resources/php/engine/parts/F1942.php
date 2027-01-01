<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1942 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
do {
if (($addr = $l1 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = ($t0 >= $l5);
if ($t2) { break 1; }
F90::run($l1, $l2, $l3, $l5);
} while (false);
do {
do {
$t3 = ($l5 >= 32);
if ($t3) { break 1; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
$l5 = $l2 & (((4294967295 << ($l5 & 31)) & 0xFFFFFFFF) ^ 4294967295);
$t6 = !(($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
do {
do {
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = __loadI32((($t7 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t8;
$l4 = $l5 & 31;
if (($addr = $l1 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t9;
$t10 = ((($l4 + 4294967295) & 0xFFFFFFFF) >= $l6);
if ($t10) { break 1; }
__storeI32($l1 + 20, ($l6 - $l4) & 0xFFFFFFFF);
__storeI32($l1 + 16, $l2 >> ($l4 & 31));
$l1 = $l5 >> (5 & 31);
$l4 = 0;
break 2;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 30);
__storeI32($l0 + 12, 0);
$l4 = 1;
$l1 = 1055443;
} while (false);
__storeI328($l0, $l4);
__storeI32($l0 + 8, $l1);
return;
} while (false);
F47::run(1910039146, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1910039146, 21);
throw new \RuntimeException('wasm trap: unreachable');
}
}
