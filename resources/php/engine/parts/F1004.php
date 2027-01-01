<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1004 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = F63::run(1228336, $l1);
$l1 = $t0;
$t1 = ($l1 > 18);
if ($t1) { break 1; }
$t2 = __loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 1228360);
$l1 = ($l0 + $t2) & 0xFFFFFFFF;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t3);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t4);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t5);
} while (false);
}
}
