<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2020 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F666::run(($l3 + 96) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
do {
if (($addr = $l3 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$l4 = 1;
break 2;
} while (false);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 88, $t2);
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 80, $t3);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 72, $t4);
F65::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
__storeI64($l3 + 64, $l5);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 56, $t6);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 48, $t7);
do {
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
F671::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t10;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F64::run(($l3 + 48) & 0xFFFFFFFF);
} while (false);
$l4 = (((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : 1;
$l4 = (($l6 === 0)) ? 1 : (((($l4 ^ \PHP_INT_MIN) < (1000 ^ \PHP_INT_MIN))) ? $l4 : 1000);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
return $l4;
}
}
