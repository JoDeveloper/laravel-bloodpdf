<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2055 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
if (($addr = $l1 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = __loadI64((($l1 + 88) & 0xFFFFFFFF));
$t2 = F532::run($l1, $t0, $t1, $l2);
$l5 = $t2;
if (($addr = $l1 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($l5 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l1 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t5 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t6);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t7);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 24, $t8);
F681::run(($l3 + 8) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t9);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t10);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t11);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
