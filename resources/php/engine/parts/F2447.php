<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2447 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 56, 0);
__storeI64($l3 + 48, 0);
__storeI64($l3 + 40, 0);
F938::run(($l3 + 24) & 0xFFFFFFFF, $l1, $l2, 1);
do {
$t0 = __loadI648U($l3 + 24);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
F133::run(($l3 + 40) & 0xFFFFFFFF, $l2 | 2147483648);
} while (false);
do {
$t2 = ($l2 === 4294967295);
if ($t2) { break 1; }
F2449::run($l1, $l2, ($l3 + 40) & 0xFFFFFFFF, 0);
F938::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 0);
$t3 = __loadI648U($l3 + 8);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
F133::run(($l3 + 40) & 0xFFFFFFFF, $l2 | 3221225472);
} while (false);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t5);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t6);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t7);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
