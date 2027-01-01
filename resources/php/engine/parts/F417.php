<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F417 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
__storeI64($l1 + 24, $l2);
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t1);
if (($addr = $l0 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t2);
do {
do {
do {
$t3 = ($l2 > 0);
if ($t3) { break 1; }
$t4 = ($l2 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F73::run(($l1 + 8) & 0xFFFFFFFF);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
F547::run($l0, ($l1 + 8) & 0xFFFFFFFF);
$t6 = ($l2 < 1);
if ($t6) { break 2; }
F64::run(($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
F547::run($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
