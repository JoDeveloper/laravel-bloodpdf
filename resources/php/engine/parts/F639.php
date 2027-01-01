<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F639 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
do {
$t0 = ($l2 !== 0);
if ($t0) { break 1; }
$l1 = 0;
$l5 = 1097352;
$l2 = 0;
break 2;
} while (false);
F669::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
do {
if (($addr = $l3 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2) { break 1; }
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
if (($addr = $l3 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
if (($addr = $l3 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
break 2;
} while (false);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2627::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, $t7);
$l1 = 0;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t8;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
} while (false);
__storeI32($l0, $l5);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
