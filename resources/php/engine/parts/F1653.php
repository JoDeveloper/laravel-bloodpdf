<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1653 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l0 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t0;
if (($addr = $l0 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
F2387::run(($l5 + 48) & 0xFFFFFFFF, $l2, $l6, $t1);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
__storeI64($l5 + 136, $l7);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 128, $t3);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 120, $t4);
F65::run(($l5 + 24) & 0xFFFFFFFF, $l3);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
__storeI64($l5 + 88, $l8);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t6);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 72, $t7);
F670::run($l5, ($l5 + 72) & 0xFFFFFFFF);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
__storeI64($l5 + 112, $l9);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t9;
__storeI64($l5 + 104, $l10);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 96, $t10);
do {
$t11 = ($l8 < 1);
if ($t11) { break 1; }
F64::run(($l5 + 72) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t12 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) !== 0);
if ($t12) { break 1; }
do {
$t13 = ($l9 < 1);
if ($t13) { break 1; }
F64::run(($l5 + 96) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t14 = ($l7 < 1);
if ($t14) { break 3; }
break 2;
} while (false);
$t15 = F1042::run($l0, $l1, ($l5 + 120) & 0xFFFFFFFF, $l3, ($l5 + 96) & 0xFFFFFFFF, $l6, $l4);
$l0 = $t15;
do {
$t16 = ($l9 < 1);
if ($t16) { break 1; }
F64::run(($l5 + 96) & 0xFFFFFFFF);
} while (false);
$t17 = ($l7 < 1);
if ($t17) { break 2; }
} while (false);
F64::run(($l5 + 120) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 144) & 0xFFFFFFFF;
return $l0;
}
}
