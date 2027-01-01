<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2486 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
$t0 = $l1;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } else { break 3; }
} while (false);
F1098::run(($l5 + 48) & 0xFFFFFFFF, $l2, $l4);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 !== 1);
if ($t2) { break 3; }
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI328($l0 + 13, 1);
__storeI64($l0, $l6);
break 3;
} while (false);
F65::run(($l5 + 88) & 0xFFFFFFFF, $l2);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l5 + 152, $l6);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 144, $t5);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 136, $t6);
F670::run(($l5 + 64) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
__storeI64($l5 + 128, $l7);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 120, $t8);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 112, $t9);
do {
$t10 = ($l6 < 1);
if ($t10) { break 1; }
F64::run(($l5 + 136) & 0xFFFFFFFF);
} while (false);
do {
$t11 = F1097::run(($l5 + 112) & 0xFFFFFFFF);
$l2 = $t11 & 255;
$t12 = ($l2 === 10);
if ($t12) { break 1; }
__storeI328($l0 + 12, $l2);
} while (false);
$t13 = ($l7 < 1);
if ($t13) { break 2; }
F64::run(($l5 + 112) & 0xFFFFFFFF);
break 2;
} while (false);
F65::run(($l5 + 24) & 0xFFFFFFFF, $l2);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
__storeI64($l5 + 176, $l8);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 168, $t15);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 160, $t16);
F670::run($l5, ($l5 + 160) & 0xFFFFFFFF);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t18;
if (($addr = $l5 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t19;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t20;
do {
$t21 = ($l8 < 1);
if ($t21) { break 1; }
F64::run(($l5 + 160) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 188, $l4);
__storeI32($l5 + 184, $l1);
__storeI64($l5 + 200, $l6);
__storeI64($l5 + 192, $l7);
$l4 = 0;
do {
$l9 = (int)(($l6 < -6917529027641081856));
$t22 = ((($l9) ? (((($l6 >> 56) & 255)) & 31) : $l7) !== 12);
if ($t22) { break 1; }
$t23 = F21::run(($l9) ? (($l5 + 184) & 0xFFFFFFFF) : $l1, 1053324, 12);
$l4 = (int)(($t23 === 0));
} while (false);
do {
$t24 = ($l6 < 1);
if ($t24) { break 1; }
F64::run(($l5 + 184) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$t25 = $l4;
if ($t25) { break 1; }
$t26 = F1092::run($l2, $l3);
$l6 = $t26;
$t27 = (($l6 & 255) !== 1);
if ($t27) { break 2; }
$l3 = (((($l6 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l1 = 1;
} while (false);
__storeI328($l0 + 14, $l1);
__storeI32($l0 + 8, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
}
}
