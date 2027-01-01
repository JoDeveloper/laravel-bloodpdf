<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F739 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
$l4 = 4294967295;
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((((($t2 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l4 = $t3;
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === 4294967295);
if ($t4) { break 2; }
$t5 = F74::run(($l3 + 8) & 0xFFFFFFFF, 4, 4200064557);
__storeI32($t5, $l4);
$t6 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = __loadI32((((($t7 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l4 = $t8;
continue 1;
}
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t9);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t10);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t11);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2100032278, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
