<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2028 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 12, 0);
__storeI32($l6 + 8, 1097352);
__storeI64($l6 + 20, 0);
__storeI32($l6 + 28, 0);
if (($addr = $l1 + 3600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 4, $t0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l4 === 0);
if ($t1) { break 2; }
F882::run($l1, $l2, $l3, $l5, 1, 0, ($l6 + 4) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t2);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t3);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
