<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F239 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F182::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2);
$t0 = F195::run(($l4 + 24) & 0xFFFFFFFF, $l3);
$l3 = $t0;
do {
if (($addr = $l4 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F178::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
F208::run($l4, $l3);
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t6);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, $l2);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
