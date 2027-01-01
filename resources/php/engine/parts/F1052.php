<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1052 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 24) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 88, $l5);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t1);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t2);
F670::run($l4, ($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
$l10 = ($l0 + 8) & 0xFFFFFFFF;
__storeI32($l4 + 52, $l8);
__storeI32($l4 + 48, $l9);
__storeI64($l4 + 64, $l6);
__storeI64($l4 + 56, $l7);
do {
do {
do {
do {
do {
do {
$l8 = (int)(($l6 < -6917529027641081856));
$l7 = ($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7;
$t8 = ($l7 !== 11);
if ($t8) { break 1; }
do {
$l9 = ($l8) ? (($l4 + 48) & 0xFFFFFFFF) : $l9;
$t9 = F21::run($l9, 1051169, 11);
$t10 = $t9;
if ($t10) { break 1; }
do {
$t11 = ($l6 < 1);
if ($t11) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI328($l0 + 24, 5);
__storeI64($l10 + 8, 0);
__storeI328($l0, 1);
break 7;
} while (false);
do {
$t12 = F21::run($l9, 1051145, 11);
$t13 = $t12;
if ($t13) { break 1; }
do {
$t14 = ($l6 < 1);
if ($t14) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI328($l0 + 24, 6);
__storeI64($l10 + 8, 0);
__storeI328($l0, 1);
break 7;
} while (false);
$t15 = F21::run($l9, 1051157, 11);
$t16 = $t15;
if ($t16) { break 2; }
do {
$t17 = ($l6 < 1);
if ($t17) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI328($l0 + 24, 7);
__storeI64($l10 + 8, 0);
__storeI328($l0, 1);
break 6;
} while (false);
do {
do {
do {
do {
do {
$t18 = (($l3 & 1) === 0);
if ($t18) { break 1; }
$t19 = ($l7 === 22);
if ($t19) { break 3; }
$t20 = ($l7 === 14);
if ($t20) { break 5; }
$t21 = ($l7 !== 7);
if ($t21) { break 6; }
$l9 = (($l6 < -6917529027641081856)) ? (($l4 + 48) & 0xFFFFFFFF) : $l9;
$t22 = F21::run($l9, 1051173, 7);
$t23 = $t22;
if ($t23) { break 2; }
do {
$t24 = ($l6 < 1);
if ($t24) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI328($l0 + 24, 9);
__storeI64($l10 + 8, 0);
__storeI328($l0, 1);
break 10;
} while (false);
$t25 = ($l7 === 22);
if ($t25) { break 2; }
$t26 = ($l7 === 14);
if ($t26) { break 4; }
$t27 = ($l7 !== 7);
if ($t27) { break 5; }
$l9 = (($l6 < -6917529027641081856)) ? (($l4 + 48) & 0xFFFFFFFF) : $l9;
} while (false);
$t28 = F21::run($l9, 1056581, 7);
$t29 = $t28;
if ($t29) { break 4; }
$t30 = ($l6 >= 1);
if ($t30) { break 2; }
break 6;
} while (false);
$t31 = F21::run((($l6 < -6917529027641081856)) ? (($l4 + 48) & 0xFFFFFFFF) : $l9, 1058732, 22);
$t32 = $t31;
if ($t32) { break 3; }
$t33 = ($l6 < 1);
if ($t33) { break 5; }
} while (false);
F64::run(($l4 + 48) & 0xFFFFFFFF);
break 4;
} while (false);
$t34 = F21::run((($l6 < -6917529027641081856)) ? (($l4 + 48) & 0xFFFFFFFF) : $l9, 1058740, 14);
$l9 = (int)(($t34 === 0));
break 2;
} while (false);
$l9 = 0;
} while (false);
do {
$t35 = ($l6 < 1);
if ($t35) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
$t36 = ($l9 === 0);
if ($t36) { break 2; }
} while (false);
__storeI64($l10, 0);
__storeI328($l0 + 24, 10);
__storeI64($l10 + 8, 0);
__storeI328($l0, 1);
break 2;
} while (false);
F891::run($l0, $l1, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
