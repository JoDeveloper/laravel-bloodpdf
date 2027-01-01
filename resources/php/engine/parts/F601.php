<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F601 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI32($l0 + 3208, $l1);
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t2 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = __loadI64((($l1 + 568) & 0xFFFFFFFF));
__storeI64($l3 + 8, $t3);
$t4 = __loadI64((($l1 + 576) & 0xFFFFFFFF));
__storeI64($l3 + 16, $t4);
$t5 = __loadI64((($l1 + 584) & 0xFFFFFFFF));
$l4 = $t5;
__storeI64($l3 + 24, $l4);
do {
do {
$t6 = ($l4 > 0);
if ($t6) { break 1; }
$t7 = ($l4 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l3 + 8) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 2688) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run($l1);
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t10);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t11);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t12);
__storeF64($l0 + 3144, $l2);
__storeI3216($l0 + 3253, 1);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1858755412, 8);
throw new \RuntimeException('wasm trap: unreachable');
}
}
