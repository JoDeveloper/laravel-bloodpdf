<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F379 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 + 4294967294) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } else { break 5; }
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$t2 = F383::run(1217184, $l0);
$t3 = $t2 & 1;
if ($t3) { break 2; }
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, 7);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, 1054388);
break 3;
} while (false);
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, 7);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, 1054388);
break 2;
} while (false);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
__storeI64($l3 + 40, $l4);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 32, $t5);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 24, $t6);
do {
$t7 = ($l4 > 0);
if ($t7) { break 1; }
$t8 = ($l4 !== -5764607523034234880);
if ($t8) { break 2; }
} while (false);
F73::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 88, $t9);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 80, $t10);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 72, $t11);
__storeI64($l3 + 52, 0);
__storeI32($l3 + 48, 1097352);
__storeI64($l3 + 60, 0);
__storeI32($l3 + 68, 0);
F191::run($l1, ($l3 + 48) & 0xFFFFFFFF);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 23);
__storeI32($l3 + 4, 0);
__storeI32($l3, 1093539);
F191::run($l3, ($l3 + 48) & 0xFFFFFFFF);
F191::run(($l3 + 72) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 < 1);
if ($t13) { break 1; }
F64::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
F186::run(($l3 + 48) & 0xFFFFFFFF, 1089382, 18, 3117564401);
F342::run($l2, ($l3 + 48) & 0xFFFFFFFF);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F64::run(($l3 + 48) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
