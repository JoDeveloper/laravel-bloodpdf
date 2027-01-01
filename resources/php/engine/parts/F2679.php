<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2679 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l12 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__storeI64($l12 + 72, $l6);
__storeI64($l12 + 64, $l5);
__storeI32($l12 + 56, $l4);
__storeI64($l12 + 48, $l9);
__storeI64($l12 + 40, $l8);
__storeI32($l12 + 32, $l7);
do {
do {
$t0 = F2693::run($l0, $l1, $l2, $l3, ($l12 + 56) & 0xFFFFFFFF, ($l12 + 32) & 0xFFFFFFFF, $l11);
$l6 = $t0;
$t1 = (((int)(($l6 === 0))) === 0);
if ($t1) { break 1; }
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2681::run($t2, $t3, $t4);
if (($addr = $l12 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2694::run($t5, $t6, $t7);
break 2;
} while (false);
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 24, $t8);
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t9);
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t10);
$t11 = F74::run($l10, 56, 1583044579);
$l4 = $t11;
__storeI328($l4, 5);
if (($addr = $l12 + 1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1, $t12);
if (($addr = $l12 + 9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 9, $t13);
if (($addr = $l12 + 17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 17, $t14);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 24, $t15);
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 32, $t16);
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 40, $t17);
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 48, $t18);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 80) & 0xFFFFFFFF;
return $l6;
}
}
