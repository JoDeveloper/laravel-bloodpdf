<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1100 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F62::run($l1, $l0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
__storeI64($l1 + 40, $l2);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 32, $t1);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 24, $t2);
$t3 = F63::run(1225416, ($l1 + 24) & 0xFFFFFFFF);
$l0 = $t3;
do {
$t4 = ($l2 < 1);
if ($t4) { break 1; }
F64::run(($l1 + 24) & 0xFFFFFFFF);
} while (false);
$l3 = 8;
do {
$t5 = ($l0 > 11);
if ($t5) { break 1; }
if (($addr = $l0 + 1225722) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t6;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l3;
}
}
