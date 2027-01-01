<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2030 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
do {
if (($addr = $l1 + 3107) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$l6 = 0;
$l1 = 1097352;
$l7 = 0;
break 2;
} while (false);
do {
if (($addr = $l1 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = (($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 2456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $l2;
$l7 = (($l7 >> 1) & 9223372036854775807);
$l1 = ($t4 + (__mul32((((((((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l6 : ((\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1)))) << (1 & 63)) | ((($l3 ^ 4294967295)) & 1)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t6);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
__storeI64($l4 + 24, $l7);
do {
do {
$t8 = ($l7 > 0);
if ($t8) { break 1; }
$t9 = ($l7 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l4 + 8) & 0xFFFFFFFF);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t13;
break 2;
} while (false);
$l1 = $l3 & 1;
$l1 = ($l2) ? (($l1) ? 1049010 : 1049006) : (($l1) ? 1049002 : 1048998);
$l7 = 0;
$l6 = 3;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
