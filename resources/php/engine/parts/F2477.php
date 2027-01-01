<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2477 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 360, 0);
__storeI64($l4 + 352, 0);
__storeI64($l4 + 344, 0);
__fill($__bloodpdfEngineM, ($l4 + 240) & 0xFFFFFFFF, 0, 97);
__fill($__bloodpdfEngineM, ($l4 + 80) & 0xFFFFFFFF, 0, 129);
__storeI32($l4 + 40, 0);
__storeI328($l4 + 48, 0);
__storeI328($l4 + 44, 0);
__storeI64($l4 + 32, 0);
F1824::run($l4, $l1, $l2, $l3, 1298688, 0, 4294967295, ($l4 + 80) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 0);
do {
if (($addr = $l4 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
F1024::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
F2111::run(($l4 + 80) & 0xFFFFFFFF);
F344::run(0, 0, 0);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t3;
__storeI64($l0 + 16, ($l2) ? $t2 : 0);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, ($l2) ? $t4 : 0);
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 4, ($l2) ? $t5 : 0);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, ($l2) ? $t6 : 1097352);
$__bloodpdfEngineG0 = ($l4 + 368) & 0xFFFFFFFF;
}
}
