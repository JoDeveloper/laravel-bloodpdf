<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1610 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 80, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, 0);
$l3 = 1;
do {
$t0 = F1605::run($l0, $l1, 1243872);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$l3 = 1;
$t2 = F1605::run($l0, $l1, 1221256);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$l3 = 0;
$t4 = F1605::run($l0, $l1, 1243968);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F666::run(($l2 + 56) & 0xFFFFFFFF, $l0, $l1, 1246128);
do {
do {
if (($addr = $l2 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
$l4 = 0;
$l5 = 4;
$l1 = 0;
$l0 = 1050532;
break 2;
} while (false);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
if (($addr = $l2 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
if (($addr = $l2 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t11;
} while (false);
__storeI64($l2 + 120, $l5);
__storeI32($l2 + 116, $l1);
__storeI32($l2 + 112, $l0);
__storeI64($l2 + 128, $l4);
F65::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
__storeI64($l2 + 104, $l5);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 96, $t13);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 88, $t14);
do {
$t15 = ($l4 < 1);
if ($t15) { break 1; }
F64::run(($l2 + 112) & 0xFFFFFFFF);
} while (false);
F670::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
__storeI64($l2 + 152, $l4);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 144, $t17);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 136, $t18);
do {
$t19 = ($l5 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 88) & 0xFFFFFFFF);
} while (false);
$t20 = F383::run(1221136, ($l2 + 136) & 0xFFFFFFFF);
$l1 = $t20;
do {
$t21 = ($l4 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
$l3 = $l1 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
return $l3;
}
}
