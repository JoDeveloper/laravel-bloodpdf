<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1525 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 3304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$t2 = ($l3 === 0);
if ($t2) { break 1; }
if (($addr = $l0 + 3312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l0 + 3296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t4;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
__copy($__bloodpdfEngineM, ($l2 + 120) & 0xFFFFFFFF, ($l1 + (__mul32((($l3 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
do {
$t5 = ($l4 !== 0);
if ($t5) { break 1; }
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, $l3);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l1);
F2113::run($l2, $l3, $l3);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3312, $t8);
__storeI32($l0 + 3300, 0);
__storeI32($l0 + 3296, $l1);
F73::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 3304, $l3);
$l0 = ($l2 + 7) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l0, ($l2 + 120) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, $l0, 56);
F64::run(($l2 + 64) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
}
}
