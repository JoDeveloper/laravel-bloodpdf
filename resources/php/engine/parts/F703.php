<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F703 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 72, $l3);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 64, $l4);
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
__storeI32($l2 + 60, $l5);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI32($l2 + 56, $l1);
do {
$l6 = (int)(($l3 < -6917529027641081856));
$l7 = ($l6) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$t4 = (($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l6 = ($l6) ? (($l2 + 56) & 0xFFFFFFFF) : $l1;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t5 = __loadI328U((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t5;
do {
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t6;
$t7 = ($l6 !== 34);
if ($t7) { break 1; }
$t8 = (($l8 & 255) === 34);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = ($l6 !== 39);
if ($t9) { break 2; }
$t10 = (($l8 & 255) !== 39);
if ($t10) { break 2; }
} while (false);
F67::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF, 1, $l7);
$l6 = (int)(($l3 < 1));
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t12;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t13;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t14;
$t15 = $l6;
if ($t15) { break 1; }
F64::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
