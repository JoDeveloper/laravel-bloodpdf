<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1082 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F65::run(($l1 + 24) & 0xFFFFFFFF, $l0);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
__storeI64($l1 + 88, $l2);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 80, $t1);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 72, $t2);
F670::run($l1, ($l1 + 72) & 0xFFFFFFFF);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
__storeI64($l1 + 64, $l3);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
__storeI64($l1 + 56, $l4);
if (($addr = $l1 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 52, $t5);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t6;
__storeI32($l1 + 48, $l0);
do {
do {
do {
do {
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t7 = ((4 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
do {
$t8 = ($l4 & 0xFFFFFFFF);
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 2; } elseif ($t8 === 4) { break 1; } else { break 3; }
} while (false);
$t9 = __loadI32(((($l3 < -6917529027641081856)) ? (($l1 + 48) & 0xFFFFFFFF) : $l0));
$t10 = ($t9 !== 1869903201);
if ($t10) { break 1; }
$t11 = ($l3 >= 1);
if ($t11) { break 3; }
break 4;
} while (false);
do {
$t12 = F66::run(($l1 + 48) & 0xFFFFFFFF, 1233408);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$t14 = ($l3 >= 1);
if ($t14) { break 3; }
break 4;
} while (false);
$t15 = F887::run(($l1 + 48) & 0xFFFFFFFF, 1233456);
$l0 = $t15;
do {
$t16 = ($l3 < 1);
if ($t16) { break 1; }
F64::run(($l1 + 48) & 0xFFFFFFFF);
} while (false);
$t17 = $l0 & 1;
if ($t17) { break 3; }
$t18 = F1027::run(($l1 + 72) & 0xFFFFFFFF);
$t19 = (($t18 & 255) === 0);
if ($t19) { break 4; }
$l0 = 0;
$t20 = ($l2 < 1);
if ($t20) { break 5; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
break 5;
} while (false);
$t21 = ($l3 < 1);
if ($t21) { break 2; }
} while (false);
F64::run(($l1 + 48) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t22 = ($l2 < 1);
if ($t22) { break 2; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t23 = F341::run(($l1 + 72) & 0xFFFFFFFF, 1244232);
$t24 = $t23 & 1;
if ($t24) { break 1; }
$t25 = F341::run(($l1 + 72) & 0xFFFFFFFF, 1233432);
$l0 = $t25;
do {
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
} while (false);
$l0 = $l0 ^ 1;
break 2;
} while (false);
$l0 = 0;
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l0;
}
}
