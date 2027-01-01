<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1413 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F78::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 56, 5, 0, 2714000461);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t1);
__storeI64($l0 + 8, 0);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l3);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1300::run($l0, $t2, $t3);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l3 = 3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l3 === 0);
if ($t4) { break 2; }
$t5 = __loadF64((($l1 + 4294967288) & 0xFFFFFFFF));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1301::run($l0, $t5, $t6);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1302::run($l0);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
