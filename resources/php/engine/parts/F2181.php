<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2181 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$l6 = \unpack('q', \pack('e', $l2))[1];
$l7 = 1;
break 2;
} while (false);
F2180::run(($l5 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l3, $l4);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
__storeI64($l5 + 56, $l8);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 48, $t3);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 40, $t4);
F2173::run($l5, ($l5 + 40) & 0xFFFFFFFF);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$t7 = ($l8 <= 0);
if ($t7) { break 1; }
F64::run(($l5 + 40) & 0xFFFFFFFF);
} while (false);
__storeI64($l0, $l7);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
