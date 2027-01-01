<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2613 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = F2605::run($l1, $l2, $t0);
$l5 = $t1;
__storeI64($l4 + 8, 0);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t2 = F2612::run($l1, $l2, $l5, ($l4 + 8) & 0xFFFFFFFF);
$l7 = $t2;
$t3 = ($l7 === 0);
if ($t3) { break 1; }
__storeI64($l3, $l7);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t4);
$l1 = 0;
break 2;
} while (false);
F2673::run($l6, $l1, $l2, $l3, $l5, 1266592);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
