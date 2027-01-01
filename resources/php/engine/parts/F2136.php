<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2136 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 16, $l5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t1);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2);
$l1 = ($l4 + 24) & 0xFFFFFFFF;
do {
do {
$t3 = ($l5 > 0);
if ($t3) { break 1; }
$t4 = ($l5 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F73::run($l4);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t5);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t6);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t7);
do {
do {
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
$t9 = ($l5 > 0);
if ($t9) { break 1; }
$t10 = ($l5 !== -5764607523034234880);
if ($t10) { break 2; }
} while (false);
F73::run($l1);
} while (false);
__storeI64($l4 + 48, 0);
__storeI328($l4 + 72, 1);
__storeI64($l4 + 56, 0);
__storeI32($l4 + 64, 0);
__storeI32($l4 + 68, $l3);
$t11 = F74::run($l0, 80, 2532400137);
__copy($__bloodpdfEngineM, $t11, $l4, 80);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
