<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1716 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
do {
$t0 = ($l4 === 0);
if ($t0) { break 1; }
F282::run(($l5 + 8) & 0xFFFFFFFF, 96, $l4, 3981850977);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
} while (false);
__storeI64($l5 + 152, $l7);
__storeI64($l5 + 144, 0);
__storeI32($l5 + 140, 0);
__storeI32($l5 + 136, $l6);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l4 === 0);
if ($t3) { break 2; }
$t4 = F68::run(($l5 + 136) & 0xFFFFFFFF, 96, 3981850977);
__copy($__bloodpdfEngineM, $t4, $l3, 96);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l3 = ($l3 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ((($l5 + 28) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, $l2, 104);
$t5 = F74::run($l0, 184, 3981850977);
$l3 = $t5;
__storeI32($l3, $l1);
__copy($__bloodpdfEngineM, ($l3 + 4) & 0xFFFFFFFF, ($l5 + 28) & 0xFFFFFFFF, 108);
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 128, $t6);
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 120, $t7);
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 112, $t8);
__fill($__bloodpdfEngineM, ($l3 + 136) & 0xFFFFFFFF, 0, 48);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
}
}
