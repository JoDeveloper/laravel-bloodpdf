<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2135 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__storeI64($l3 + 112, 0);
__storeI64($l3 + 104, 0);
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, 0);
F1895::run(($l3 + 88) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
do {
if (($addr = $l3 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$l2 = 0;
$l1 = 1097352;
$l5 = 0;
break 2;
} while (false);
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l3 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t4;
if (($addr = $l3 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
} while (false);
__storeI64($l3 + 128, $l4);
__storeI32($l3 + 124, $l2);
__storeI32($l3 + 120, $l1);
__storeI64($l3 + 136, $l5);
F1980::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF);
do {
$t6 = ($l5 < 1);
if ($t6) { break 1; }
F64::run(($l3 + 120) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 168) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF, 40);
F1981::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
do {
do {
if (($addr = $l3 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 160, $t9);
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 152, $t10);
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 144, $t11);
__storeI64($l3 + 184, 0);
__storeI64($l3 + 192, 0);
__storeI64($l3 + 200, 0);
$t12 = F341::run(($l3 + 144) & 0xFFFFFFFF, 1229528);
$l2 = $t12;
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 < 1);
if ($t14) { break 2; }
F64::run(($l3 + 144) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = 0;
if (($addr = $l3 + 168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
F1983::run(($l3 + 168) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
return $l2;
}
}
