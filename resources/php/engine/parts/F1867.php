<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1867 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
$l7 = 0;
do {
do {
$t0 = F2077::run($l1, $l2, $l3, $l4, $l5, 1.0, 0.0, 0.0, 1.0, 0, ($l6 + 8) & 0xFFFFFFFF);
$t1 = $t0 & 1;
if ($t1) { break 1; }
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 === 0);
if ($t3) { break 2; }
$t4 = __loadI6432U($l6 + 8);
F85::run($t4);
break 2;
} while (false);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t5);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t6);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t7);
$l7 = 1;
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
