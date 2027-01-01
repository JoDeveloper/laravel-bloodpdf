<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1363 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 32, $l5);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 24, $t1);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2);
do {
do {
$t3 = ($l5 > 0);
if ($t3) { break 1; }
$t4 = ($l5 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F73::run(($l4 + 16) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 8, 0);
F1375::run($l0, $l1, $l2, ($l4 + 8) & 0xFFFFFFFF, 1244976);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
