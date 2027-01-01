<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1781 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F65::run($l6, $l1);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
__storeI64($l6 + 72, $l7);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
__storeI64($l6 + 64, $l8);
if (($addr = $l6 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 60, $t2);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI32($l6 + 56, $l1);
do {
do {
do {
$l9 = (int)(($l7 < -6917529027641081856));
$l8 = __add64((($l9) ? (((($l7 >> 56) & 255)) & 31) : $l8), -5);
$t4 = ((6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l1 = ($l9) ? (($l6 + 56) & 0xFFFFFFFF) : $l1;
do {
do {
do {
do {
do {
do {
$t5 = ($l8 & 0xFFFFFFFF);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 5; } elseif ($t5 === 2) { break 7; } elseif ($t5 === 3) { break 7; } elseif ($t5 === 4) { break 7; } elseif ($t5 === 5) { break 4; } elseif ($t5 === 6) { break 2; } else { break 1; }
} while (false);
$t6 = F21::run($l1, 1056482, 5);
$t7 = ($t6 === 0);
if ($t7) { break 2; }
break 6;
} while (false);
$t8 = F21::run($l1, 1057147, 11);
$t9 = $t8;
if ($t9) { break 5; }
} while (false);
do {
$t10 = ($l7 < 1);
if ($t10) { break 1; }
F64::run(($l6 + 56) & 0xFFFFFFFF);
} while (false);
$l1 = 1;
__storeI328($l0 + 16, 1);
__storeF64($l0 + 8, $l2);
break 6;
} while (false);
$t11 = F21::run($l1, 1057116, 10);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
break 3;
} while (false);
$t13 = F21::run($l1, 1051721, 6);
$t14 = $t13;
if ($t14) { break 2; }
} while (false);
do {
$t15 = ($l7 < 1);
if ($t15) { break 1; }
F64::run(($l6 + 56) & 0xFFFFFFFF);
} while (false);
$l1 = 1;
$t16 = (($l5 & 1) === 0);
if ($t16) { break 2; }
__storeI328($l0 + 16, 1);
__storeF64($l0 + 8, $l3);
break 3;
} while (false);
F1079::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, $l4, 12.0, $l2, $l3);
do {
$t17 = ($l7 < 1);
if ($t17) { break 1; }
F64::run(($l6 + 56) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
if (($addr = $l6 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t22;
__storeI328($l0 + 16, 0);
__storeF64($l0 + 8, $l2);
$l1 = 1;
break 2;
} while (false);
$l1 = 0;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
