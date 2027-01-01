<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2662 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
__storeI64($l3, $l4);
$t0 = F2711::run($l1, $l2, $l3, 1);
$l3 = $t0;
__storeI328($l0, 0);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t1);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t2);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
__storeI64($l0 + 48, $l2);
$l5 = $l3 & 255;
do {
do {
$t4 = ($l2 > 0);
if ($t4) { break 1; }
$t5 = ($l2 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F73::run(($l0 + 32) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 64, $l5);
__storeI64($l0 + 56, $l4);
}
}
