<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1974 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = F66::run($l1, 1240744);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F67::run(($l2 + 8) & 0xFFFFFFFF, $l1, 8, (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t3);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
__storeI64($l2 + 72, $l3);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
__storeI64($l2 + 64, $l4);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
__storeI32($l2 + 60, $l5);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
__storeI32($l2 + 56, $l6);
$t8 = F1043::run(($l2 + 56) & 0xFFFFFFFF);
$t9 = F1044::run(1243736, $t8);
$t10 = $t9 & 1;
if ($t10) { break 2; }
$t11 = ($l3 < 1);
if ($t11) { break 1; }
F64::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
__storeI64($l2 + 48, $l3);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 40, $t13);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 32, $t14);
do {
do {
$t15 = ($l3 > 0);
if ($t15) { break 1; }
$t16 = ($l3 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F73::run(($l2 + 32) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
} while (false);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t18;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t19;
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t20;
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l5);
__storeI32($l0, $l6);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
