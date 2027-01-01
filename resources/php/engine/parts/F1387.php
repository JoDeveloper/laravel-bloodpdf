<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1387 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l8 = ($__bloodpdfEngineG0 - 1808) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 288) & 0xFFFFFFFF, 0, 48);
do {
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1388::run(($l8 + 336) & 0xFFFFFFFF, $l3, $t2, $t3);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 336) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF, 1472);
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 32) & 0xFFFFFFFF, 0, 128);
F1389::run(($l8 + 288) & 0xFFFFFFFF, $l3, $l4, $l5, $l2, $l6, ($l8 + 336) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF, 1);
do {
do {
if (($addr = $l8 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l7 = ($l8 + 312) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
__storeI64($l7, 0);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
__storeI64($l7 + 8, 0);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
__storeI64($l7 + 16, 0);
__storeI64($l8 + 24, $l11);
__storeI64($l8 + 16, $l10);
__storeI64($l8 + 8, $l9);
F1390::run(($l8 + 160) & 0xFFFFFFFF, $l1, ($l8 + 8) & 0xFFFFFFFF);
F1389::run(($l8 + 32) & 0xFFFFFFFF, $l3, $l4, $l5, $l2, $l6, ($l8 + 336) & 0xFFFFFFFF, ($l8 + 160) & 0xFFFFFFFF, 1);
F338::run(($l8 + 336) & 0xFFFFFFFF);
if (($addr = $l8 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1391::run($t9, $t10, $t11, 0, 0, 0);
__copy($__bloodpdfEngineM, ($l8 + 288) & 0xFFFFFFFF, ($l8 + 32) & 0xFFFFFFFF, 48);
if (($addr = $l8 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1392::run($t12, $t13, $t14);
break 2;
} while (false);
if (($addr = $l8 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1392::run($t15, 0, $t16);
F338::run(($l8 + 336) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t17);
if (($addr = $l8 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t18);
if (($addr = $l8 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t19);
$__bloodpdfEngineG0 = ($l8 + 1808) & 0xFFFFFFFF;
}
}
