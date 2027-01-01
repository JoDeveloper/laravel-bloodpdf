<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1655 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2404::run(($l0 + 2696) & 0xFFFFFFFF, $t0);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2404::run(($l0 + 2712) & 0xFFFFFFFF, $t1);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2404::run(($l0 + 2728) & 0xFFFFFFFF, $t2);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2404::run(($l0 + 2744) & 0xFFFFFFFF, $t3);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2404::run(($l0 + 2776) & 0xFFFFFFFF, $t4);
do {
if (($addr = $l0 + 2772) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 > 1);
if ($t6) { break 1; }
__storeI64($l0 + 2760, 0);
return;
} while (false);
do {
if (($addr = $l0 + 2773) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7;
if ($t8) { break 1; }
__storeI64($l0 + 2760, 4612248968380809216);
} while (false);
do {
if (($addr = $l0 + 2774) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10) { break 1; }
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 2768, $t11);
} while (false);
}
}
