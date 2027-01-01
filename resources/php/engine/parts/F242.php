<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F242 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F182::run(($l2 + 48) & 0xFFFFFFFF, $l1, 1234272);
$t0 = F195::run(($l2 + 48) & 0xFFFFFFFF, 1.0);
$l3 = $t0;
do {
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F178::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t3 = (((int)(($l3 < (1.0)))) === 0);
if ($t3) { break 1; }
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 10);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, 1090207);
F208::run($l2, (($l3 < (0.0))) ? (0.0) : $l3);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
__storeI64($l2 + 40, $l4);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 32, $t5);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 24, $t6);
F191::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
do {
$t7 = ($l4 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 104) & 0xFFFFFFFF, 1091186, 1, 4122274715);
F187::run($l0, ($l2 + 104) & 0xFFFFFFFF);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
