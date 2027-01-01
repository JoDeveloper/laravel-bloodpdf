<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1814 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l0 + 32) & 0xFFFFFFFF;
do {
do {
if (($addr = $l1 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t0;
$t1 = (((($l9 + 4294967295) & 0xFFFFFFFF) & 255) > 1);
if ($t1) { break 1; }
do {
do {
$t2 = (($l9 & 255) !== 2);
if ($t2) { break 1; }
F1552::run(($l7 + 64) & 0xFFFFFFFF, $l3, ($l2 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 88, $t3);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 80, $t4);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 72, $t5);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 64, $t6);
} while (false);
F1549::run(($l7 + 192) & 0xFFFFFFFF, ($l7 + 64) & 0xFFFFFFFF);
F1402::run(($l7 + 128) & 0xFFFFFFFF, $l5, ($l2 + 64) & 0xFFFFFFFF);
do {
do {
$t7 = (($l9 & 255) !== 2);
if ($t7) { break 1; }
F1402::run($l7, ($l7 + 128) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, $l7, ($l7 + 128) & 0xFFFFFFFF, 64);
} while (false);
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t8);
if (($addr = $l7 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t9);
if (($addr = $l7 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t10);
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t11);
__copy($__bloodpdfEngineM, $l8, $l7, 64);
break 2;
} while (false);
$t12 = F1419::run($l5);
$l3 = $t12;
do {
do {
$t13 = $l6 & 1;
if ($t13) { break 1; }
$t14 = (($l3 & 1) === 0);
if ($t14) { break 2; }
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t15);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t16);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t17);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t18);
__copy($__bloodpdfEngineM, $l8, $l5, 64);
break 2;
} while (false);
if (($addr = $l1 + 3027) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l3 = (int)(($t19 !== 255));
$t20 = F1815::run(($l1 + 2696) & 0xFFFFFFFF, $l3);
$l10 = $t20;
$t21 = F1815::run(($l1 + 2728) & 0xFFFFFFFF, $l3);
$l11 = $t21;
$t22 = F1815::run(($l1 + 2744) & 0xFFFFFFFF, $l3);
$l12 = $t22;
$t23 = F1815::run(($l1 + 2712) & 0xFFFFFFFF, $l3);
$l13 = $t23;
__storeF64($l7 + 120, $l12);
__storeF64($l7 + 112, $l11);
__storeF64($l7 + 104, $l13);
__storeF64($l7 + 96, $l10);
F1552::run($l0, $l4, ($l7 + 96) & 0xFFFFFFFF);
F1402::run($l8, $l5, ($l7 + 96) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 224) & 0xFFFFFFFF;
}
}
