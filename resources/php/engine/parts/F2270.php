<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2270 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l4 = ($l1 + 1472) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l4, 128);
__fill($__bloodpdfEngineM, $l4, 0, 128);
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
do {
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l0 = 0;
break 2;
} while (false);
__storeI64($l2 + 152, 0);
__storeI64($l2 + 144, $l3);
__storeI32($l2 + 140, 0);
__storeI32($l2 + 136, $l4);
F749::run(($l2 + 136) & 0xFFFFFFFF, $l3, $l3, 761359409);
if (($addr = $l2 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t7);
__storeI64($l0 + 2864, $l3);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l4);
$l0 = (int)(($l3 === 0));
} while (false);
$l5 = ($l4 + 1640) & 0xFFFFFFFF;
F622::run($l5);
__copy($__bloodpdfEngineM, $l5, ($l2 + 8) & 0xFFFFFFFF, 128);
$l5 = ($l1 + 1600) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l5, 128);
__fill($__bloodpdfEngineM, $l5, 0, 128);
$t8 = $l0;
if ($t8) { break 2; }
$l0 = ($l4 + 1768) & 0xFFFFFFFF;
F622::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l2 + 8) & 0xFFFFFFFF, 128);
$l0 = ($l1 + 1728) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l0, 128);
__fill($__bloodpdfEngineM, $l0, 0, 128);
$l0 = ($l4 + 1896) & 0xFFFFFFFF;
F622::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l2 + 8) & 0xFFFFFFFF, 128);
$l0 = ($l1 + 1856) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l0, 128);
__fill($__bloodpdfEngineM, $l0, 0, 128);
$l0 = ($l4 + 2024) & 0xFFFFFFFF;
F622::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l2 + 8) & 0xFFFFFFFF, 128);
$l1 = ($l1 + 1984) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l1, 128);
__fill($__bloodpdfEngineM, $l1, 0, 128);
$l1 = ($l4 + 2152) & 0xFFFFFFFF;
F622::run($l1);
__copy($__bloodpdfEngineM, $l1, ($l2 + 8) & 0xFFFFFFFF, 128);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
return;
} while (false);
F48::run(380679704, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
