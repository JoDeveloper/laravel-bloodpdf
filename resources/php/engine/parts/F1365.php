<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1365 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F666::run(($l4 + 96) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
if (($addr = $l4 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 88, $t2);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t3);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t4);
F65::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
__storeI64($l4 + 64, $l5);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
__storeI64($l4 + 56, $l6);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 48, $t7);
do {
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
do {
$t10 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6) !== 0);
if ($t10) { break 1; }
$t11 = ($l5 < 1);
if ($t11) { break 2; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
F671::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
do {
$t14 = ($l5 < 1);
if ($t14) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
$l5 = (($l7 === 0)) ? $l3 : $l6;
$l3 = (($l5 === 0)) ? $l3 : (($l5 & 0xFFFFFFFF));
} while (false);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return $l3;
}
}
