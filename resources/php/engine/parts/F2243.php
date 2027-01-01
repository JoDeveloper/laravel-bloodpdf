<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2243 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$l4 = 0;
if (($addr = $l0 + 2832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2836) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 456) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 457) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 458) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 459) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
F1644::run(($l2 + 672) & 0xFFFFFFFF, $l1, ($l0 + 256) & 0xFFFFFFFF, 4294967295, 0, $t1, $t2, $t3, $t4, $t5, $t6);
do {
$t7 = ($l3 === 0);
if ($t7) { break 1; }
$t8 = F267::run($l3, 4, 1580435971);
$l4 = ($t8 & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI6432U($l0 + 2296);
F85::run($t11);
} while (false);
__storeI64($l0 + 2312, $l3);
__storeI64($l0 + 2304, $l3);
__storeI32($l0 + 2300, 0);
__storeI32($l0 + 2296, $l4);
if (($addr = $l1 + 276) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
F75::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 16, 1580435971);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t15;
__storeI64($l4 + 8, -4294967296);
__storeI32($l4 + 4, $l6);
__storeI32($l4, (($l5 === 4294967295)) ? $l6 : $l5);
__storeI64($l2 + 656, 1);
__storeI32($l2 + 652, 0);
__storeI64($l2 + 664, $l3);
__storeI32($l2 + 648, $l4);
F437::run(($l2 + 24) & 0xFFFFFFFF);
$l4 = ($l0 + 464) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 336) & 0xFFFFFFFF, $l4, 312);
__copy($__bloodpdfEngineM, $l4, ($l2 + 24) & 0xFFFFFFFF, 312);
F1641::run($l0, $l1, ($l2 + 672) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF, ($l2 + 648) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = __loadI6432U($l2 + 648);
F85::run($t18);
} while (false);
F1642::run(($l2 + 672) & 0xFFFFFFFF);
F438::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 336) & 0xFFFFFFFF, 312);
$__bloodpdfEngineG0 = ($l2 + 912) & 0xFFFFFFFF;
}
}
