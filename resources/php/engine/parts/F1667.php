<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1667 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
F282::run(($l4 + 8) & 0xFFFFFFFF, 96, $l3, 2795045457);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
} while (false);
__storeI64($l4 + 216, $l6);
__storeI64($l4 + 208, 0);
__storeI32($l4 + 204, 0);
__storeI32($l4 + 200, $l5);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === 0);
if ($t3) { break 2; }
$t4 = F68::run(($l4 + 200) & 0xFFFFFFFF, 96, 2795045457);
__copy($__bloodpdfEngineM, $t4, $l2, 96);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__fill($__bloodpdfEngineM, ($l4 + 152) & 0xFFFFFFFF, 0, 48);
__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, $l1, 104);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 144, $t5);
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 136, $t6);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 128, $t7);
F1670::run($l0, ($l4 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
}
}
