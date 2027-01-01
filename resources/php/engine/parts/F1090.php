<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1090 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F65::run(($l1 + 24) & 0xFFFFFFFF, $l0);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
__storeI64($l1 + 64, $l2);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 56, $t1);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 48, $t2);
F670::run($l1, ($l1 + 48) & 0xFFFFFFFF);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
__storeI64($l1 + 88, $l3);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 80, $t4);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 72, $t5);
do {
$t6 = ($l2 < 1);
if ($t6) { break 1; }
F64::run(($l1 + 48) & 0xFFFFFFFF);
} while (false);
$t7 = F63::run(1238496, ($l1 + 72) & 0xFFFFFFFF);
$l0 = $t7;
do {
$t8 = ($l3 < 1);
if ($t8) { break 1; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
} while (false);
$l4 = 21;
do {
$t9 = ($l0 > 21);
if ($t9) { break 1; }
if (($addr = $l0 + 1239000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t10;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l4;
}
}
