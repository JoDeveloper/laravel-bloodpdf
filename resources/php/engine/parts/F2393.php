<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2393 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l13 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
do {
do {
$t0 = F1393::run($l6);
$t1 = $t0 & 1;
if ($t1) { break 1; }
F2403::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, 0, $l12);
break 2;
} while (false);
F2392::run(($l13 + 8) & 0xFFFFFFFF, $l6, $l9, $l10, $l11);
do {
if (($addr = $l13 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 56, $t4);
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 48, $t5);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 40, $t6);
F2403::run($l0, $l1, $l2, $l3, $l4, $l5, ($l13 + 40) & 0xFFFFFFFF, $l7, $l8, 1, $l12);
if (($addr = $l13 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 < 1);
if ($t8) { break 2; }
F64::run(($l13 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
$t9 = F1653::run($l0, $l1, $l5, 1235568, $l12);
} while (false);
$__bloodpdfEngineG0 = ($l13 + 64) & 0xFFFFFFFF;
}
}
