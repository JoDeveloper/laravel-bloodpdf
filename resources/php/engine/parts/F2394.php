<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2394 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
$t0 = ($l1 !== 1);
if ($t0) { break 1; }
F670::run($l2, $l0);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
__storeI64($l2 + 40, $l1);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
__storeI64($l2 + 32, $l4);
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 28, $t3);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t4;
__storeI32($l2 + 24, $l0);
$l3 = 0;
do {
$l5 = (int)(($l1 < -6917529027641081856));
$t5 = ((($l5) ? (((($l1 >> 56) & 255)) & 31) : $l4) !== 9);
if ($t5) { break 1; }
$t6 = F21::run(($l5) ? (($l2 + 24) & 0xFFFFFFFF) : $l0, 1059156, 9);
$l3 = (int)(($t6 === 0));
} while (false);
$t7 = ($l1 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l3;
}
}
