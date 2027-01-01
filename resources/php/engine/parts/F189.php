<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F189 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 88, $l5);
__storeI64($l6 + 80, $l4);
__storeI32($l6 + 76, $l3);
__storeI32($l6 + 72, $l2);
F235::run(($l6 + 40) & 0xFFFFFFFF, $l1);
do {
do {
if (($addr = $l6 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l6 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
if (($addr = $l6 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
$t6 = ($l5 < 1);
if ($t6) { break 2; }
F64::run(($l6 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
F238::run(($l6 + 24) & 0xFFFFFFFF, $l1);
do {
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 === 1);
if ($t8) { break 1; }
$l7 = $l5;
break 2;
} while (false);
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F208::run($l6, \unpack('e', \pack('q', $t9))[1]);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
if (($addr = $l6 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
$t14 = ($l5 < 1);
if ($t14) { break 1; }
F64::run(($l6 + 72) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l3);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
