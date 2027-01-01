<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F422 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
__copy($__bloodpdfEngineM, $l2, ($l5 + (__mul32((($l3 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF, 920);
do {
$t4 = ($l4 !== 0);
if ($t4) { break 1; }
__storeI64($l2 + 936, 0);
__storeI64($l2 + 928, $l3);
__storeI32($l2 + 924, 0);
__storeI32($l2 + 920, $l5);
F559::run(($l2 + 920) & 0xFFFFFFFF, $l3, $l3, 1627311993);
if (($addr = $l2 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
if (($addr = $l2 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
if (($addr = $l2 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t7);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l5);
F443::run($l2);
} while (false);
__storeI328($l0, 0);
__storeI64($l1 + 8, $l3);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, $l2, 920);
break 2;
} while (false);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 944) & 0xFFFFFFFF;
}
}
