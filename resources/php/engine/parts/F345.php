<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F345 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__bloodpdfEngineG0 - 2176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F309::run(($l7 + 120) & 0xFFFFFFFF);
do {
$t0 = F346::run($l1);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
if (($addr = $l1 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
__storeI64($l7 + 64, $l8);
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 56, $t3);
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 48, $t4);
do {
do {
$t5 = ($l8 > 0);
if ($t5) { break 1; }
$t6 = ($l8 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F73::run(($l7 + 48) & 0xFFFFFFFF);
} while (false);
$l9 = ($l7 + 2000) & 0xFFFFFFFF;
do {
if (($addr = $l7 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 < 1);
if ($t8) { break 1; }
F64::run($l9);
} while (false);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t9);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t10);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t11);
if (($addr = $l1 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 24, $t12);
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 32, $t13);
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
__storeI64($l7 + 40, $l8);
do {
do {
$t15 = ($l8 > 0);
if ($t15) { break 1; }
$t16 = ($l8 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F73::run(($l7 + 24) & 0xFFFFFFFF);
} while (false);
$l1 = ($l7 + 2024) & 0xFFFFFFFF;
do {
if (($addr = $l7 + 2040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run($l1);
} while (false);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t19);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t20);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t21);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t22);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t23);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t24;
__storeI64($l7 + 16, $l8);
do {
do {
$t25 = ($l8 > 0);
if ($t25) { break 1; }
$t26 = ($l8 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run($l7);
} while (false);
$l1 = ($l7 + 2048) & 0xFFFFFFFF;
do {
if (($addr = $l7 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F64::run($l1);
} while (false);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t29);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t30);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t31);
F347::run(($l7 + 120) & 0xFFFFFFFF, $l3, $l4, 1, $l6);
__storeI64($l7 + 112, 0);
__storeI64($l7 + 104, 0);
__storeI64($l7 + 96, 0);
__storeI64($l7 + 72, 0);
__storeI64($l7 + 80, 0);
__storeI64($l7 + 88, 0);
F312::run(($l7 + 120) & 0xFFFFFFFF, 0, $l4, $l5, 0, ($l7 + 96) & 0xFFFFFFFF, ($l7 + 72) & 0xFFFFFFFF, $l6);
if (($addr = $l7 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F348::run($t32, $t33, $t34);
if (($addr = $l7 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t35, $t36, $t37);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l7 + 120) & 0xFFFFFFFF, 2056);
$__bloodpdfEngineG0 = ($l7 + 2176) & 0xFFFFFFFF;
}
}
