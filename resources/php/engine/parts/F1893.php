<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1893 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1895::run(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
do {
if (($addr = $l6 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$l7 = 0;
$l8 = 0;
break 2;
} while (false);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 72, $t2);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 64, $t3);
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 56, $t4);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1982::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, $l4, $l5, $t5);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 <= 0);
if ($t9) { break 1; }
F64::run(($l6 + 56) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 8, $l8);
__storeI64($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
