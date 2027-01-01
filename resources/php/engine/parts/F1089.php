<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1089 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F62::run(($l1 + 8) & 0xFFFFFFFF, $l0);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
__storeI64($l1 + 72, $l2);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
__storeI64($l1 + 64, $l3);
if (($addr = $l1 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 60, $t2);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t3;
__storeI32($l1 + 56, $l0);
do {
do {
$l3 = __add64(((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $l3), -13);
$t4 = ((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
do {
do {
$t5 = ($l3 & 0xFFFFFFFF);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 1; }
} while (false);
$t6 = F21::run((($l2 < -6917529027641081856)) ? (($l1 + 56) & 0xFFFFFFFF) : $l0, 1058109, 13);
$t7 = ($t6 === 0);
if ($t7) { break 2; }
break 3;
} while (false);
$t8 = F21::run((($l2 < -6917529027641081856)) ? (($l1 + 56) & 0xFFFFFFFF) : $l0, 1058094, 14);
$t9 = $t8;
if ($t9) { break 2; }
} while (false);
$l0 = 7;
$t10 = ($l2 < 1);
if ($t10) { break 2; }
F64::run(($l1 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 40, 87);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, 1081294);
$t11 = F63::run(($l1 + 32) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF);
$l4 = $t11;
do {
$t12 = ($l2 < 1);
if ($t12) { break 1; }
F64::run(($l1 + 56) & 0xFFFFFFFF);
} while (false);
$l0 = 8;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t13 = ($l4 >= 10);
if ($t13) { break 1; }
if (($addr = $l4 + 1239022) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t14;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l0;
}
}
