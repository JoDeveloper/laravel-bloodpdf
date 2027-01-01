<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2054 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 24) & 0xFFFFFFFF, $l0);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 64, $l3);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 56, $t1);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t2);
F1744::run($l2, ($l2 + 48) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t5;
do {
$t6 = ($l3 < 1);
if ($t6) { break 1; }
F64::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, $l0);
__storeI64($l2 + 88, $l4);
__storeI64($l2 + 80, $l5);
do {
do {
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l5 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$t7 = ($l5 === 0);
if ($t7) { break 1; }
$l0 = ($l6) ? (($l2 + 72) & 0xFFFFFFFF) : $l0;
$l3 = (\is_int($v64 = $l5 + -11) ? $v64 : __add64($l5, -11));
$t8 = !((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
$t9 = ($l5 !== 4);
if ($t9) { break 3; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 !== 1701736302);
if ($t11) { break 3; }
} while (false);
$l5 = 0;
$t12 = ($l4 < 1);
if ($t12) { break 3; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
$t13 = ($l3 & 0xFFFFFFFF);
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 2; } else { break 1; }
} while (false);
$t14 = F21::run($l0, 1051181, 11);
$t15 = $t14;
if ($t15) { break 2; }
$l5 = 1;
$t16 = ($l4 < 1);
if ($t16) { break 3; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 3;
} while (false);
$t17 = F21::run($l0, 1053324, 12);
$t18 = $t17;
if ($t18) { break 1; }
do {
$t19 = ($l4 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$l5 = ($l1 << (8 & 63)) | 1;
break 2;
} while (false);
$t20 = F1092::run(($l2 + 72) & 0xFFFFFFFF, $l1);
$l5 = $t20;
$t21 = ($l4 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return $l5;
}
}
