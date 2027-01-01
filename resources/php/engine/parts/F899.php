<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F899 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l8 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 72, 0);
__storeI64($l8 + 64, 0);
__storeI64($l8 + 56, 0);
F1121::run(($l8 + 56) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
F904::run(($l8 + 56) & 0xFFFFFFFF, 1239312, $l2);
F98::run(($l8 + 56) & 0xFFFFFFFF, 1068013, 6);
__storeI64($l8 + 48, 0);
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, 0);
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
F1430::run(($l8 + 32) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
} while (false);
F98::run(($l8 + 32) & 0xFFFFFFFF, 1094140, 8);
if (($addr = $l8 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
if (($addr = $l8 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t4;
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t5;
$t6 = F1124::run($l0, (($l9 === 0)) ? 1298688 : $l2, $l9, (($l11 === 0)) ? 1298688 : $l10, $l11, 0);
$l7 = $t6;
do {
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 === 0);
if ($t8) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 === 0);
if ($t10) { break 1; }
F85::run($l2);
} while (false);
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
F904::run(($l8 + 8) & 0xFFFFFFFF, 1239336, $l7);
F98::run(($l8 + 8) & 0xFFFFFFFF, 1068013, 6);
$t11 = F903::run($l0, ($l8 + 8) & 0xFFFFFFFF);
$t12 = F1404::run($l1, $t11);
$l0 = $t12;
$__bloodpdfEngineG0 = ($l8 + 80) & 0xFFFFFFFF;
return $l0;
}
}
