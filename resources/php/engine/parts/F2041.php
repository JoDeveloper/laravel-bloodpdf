<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2041 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run($l2, $l0);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 40, $t0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 32, $t1);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 24, $t2);
do {
do {
$t3 = F887::run(($l2 + 24) & 0xFFFFFFFF, 1246584);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$t5 = F2043::run(($l2 + 24) & 0xFFFFFFFF, $l1 * (100.0));
$l1 = $t5;
do {
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$l1 = __fdiv($l1, (100.0));
break 2;
} while (false);
$t8 = F2043::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$l1 = $t8;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 <= 0);
if ($t10) { break 1; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l1;
}
}
