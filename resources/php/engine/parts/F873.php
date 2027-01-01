<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F873 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = (($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l4 = 0;
$l1 = 0;
$l2 = 1097352;
$l5 = 0;
break 2;
} while (false);
do {
do {
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI3216U((((($t3 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l2 = $t4;
$t5 = !(($l2 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t6 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t8);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
__storeI64($l3 + 24, $l5);
do {
$t10 = ($l5 > 0);
if ($t10) { break 1; }
$t11 = ($l5 !== -5764607523034234880);
if ($t11) { break 3; }
} while (false);
F73::run(($l3 + 8) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
break 2;
} while (false);
$l5 = 0;
__storeI64($l3 + 12, 0);
__storeI32($l3 + 8, 1097352);
__storeI64($l3 + 20, 0);
__storeI32($l3 + 28, 0);
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t14;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
