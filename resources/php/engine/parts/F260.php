<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F260 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F262::run(($l4 + 12) & 0xFFFFFFFF, $l1, $l2, $l3);
$l3 = 1;
do {
do {
if (($addr = $l4 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$l3 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t3);
$l3 = 0;
break 2;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058597);
} while (false);
__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
