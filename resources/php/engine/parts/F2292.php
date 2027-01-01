<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2292 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
if (($addr = $l0 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l3 = ($l1 & 0xFFFFFFFF);
$l4 = ($l0 + 1304) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 192) & 0xFFFFFFFF, $l4, 128);
$l0 = 0;
__fill($__bloodpdfEngineM, $l4, 0, 128);
__fill($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, 0, 128);
$l5 = ($l2 + 40) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l3 === $l0);
if ($t2) { break 2; }
F2055::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF, $l0);
do {
if (($addr = $l2 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t5);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t6);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 24, $t7);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t8;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t9;
if (($addr = $l2 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
F681::run(($l2 + 8) & 0xFFFFFFFF);
F323::run($l7, $l6, $l1);
F767::run(($l2 + 64) & 0xFFFFFFFF, $l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F2300::run(($l2 + 192) & 0xFFFFFFFF);
F2300::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 64) & 0xFFFFFFFF, 128);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 320) & 0xFFFFFFFF;
}
}
