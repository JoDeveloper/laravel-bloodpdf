<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2328 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$l5 = ($l0 + 2808) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
if (($addr = $l0 + 3260) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t4;
if (($addr = $l0 + 2880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
do {
if (($addr = $l0 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = (((int)(($t6 === 0))) === 0);
if ($t7) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l6);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l8);
F757::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l6, 2006663973);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2896, $t10);
__storeI64($l0 + 2888, $l4);
__storeI32($l0 + 2884, 0);
__storeI32($l0 + 2880, $l8);
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
$t12 = ($l4 === 0);
if ($t12) { break 3; }
} while (false);
F2329::run($l0, $l2);
if (($addr = $l0 + 2808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1117::run(($l8 + 280) & 0xFFFFFFFF, $l8, ($l0 + 632) & 0xFFFFFFFF, ($l0 + 568) & 0xFFFFFFFF, $t13, $l4, 0, $l4, $l1, $l2, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, $l7, 0, $t14);
F1118::run(0, 0, 0);
F452::run($l5, 0);
F1125::run($l8);
break 2;
} while (false);
if (($addr = $l0 + 3260) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t15;
F2329::run($l0, $l2);
F463::run($l0, $l1, $l2, $l5, $l8, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
