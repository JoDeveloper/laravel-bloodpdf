<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F206 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l3 + 72, $l4);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 64, $t1);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 56, $t2);
do {
do {
$t3 = ($l4 > 0);
if ($t3) { break 1; }
$t4 = ($l4 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F73::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
$t5 = F74::run($l0, 24, 124518313);
$l1 = $t5;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t6);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t7);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t8);
__copy($__bloodpdfEngineM, $l3, $l2, 56);
do {
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F244::run($l3);
} while (false);
$t11 = F74::run(($l0 + 24) & 0xFFFFFFFF, 56, 124518313);
__copy($__bloodpdfEngineM, $t11, $l3, 56);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
