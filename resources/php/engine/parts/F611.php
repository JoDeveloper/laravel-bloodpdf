<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F611 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
if (($addr = $l1 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
do {
if (($addr = $l1 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l6);
F559::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 3203927417);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2656, $t7);
__storeI64($l1 + 2648, $l5);
__storeI32($l1 + 2644, 0);
__storeI32($l1 + 2640, $l6);
} while (false);
F782::run($l0, ((($l6 + ((($l2 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1601963708, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
