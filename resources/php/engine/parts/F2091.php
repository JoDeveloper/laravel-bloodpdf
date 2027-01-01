<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2091 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 <= 15);
if ($t0) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
F65::run(($l3 + 8) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l3 + 184, $l4);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
__storeI64($l3 + 176, $l5);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 168, $t3);
do {
$t4 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0);
if ($t4) { break 1; }
do {
$t5 = ($l4 < 1);
if ($t5) { break 1; }
F64::run(($l3 + 168) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l3 + 160, 0);
__storeI64($l3 + 152, 0);
__storeI64($l3 + 144, 0);
F688::run(($l3 + 120) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF, 44);
do {
$t6 = ($l4 < 1);
if ($t6) { break 1; }
F64::run(($l3 + 168) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
do {
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
$t9 = ($l5 !== 0);
if ($t9) { break 1; }
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l6, 0, $t10);
F2098::run(0, 0, 0);
__storeI328($l0, 0);
break 2;
} while (false);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = ($l3 + 40) & 0xFFFFFFFF;
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t11;
$l4 = $l5;
$l2 = $l6;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l4 === 0);
if ($t12) { break 2; }
F1765::run(($l3 + 32) & 0xFFFFFFFF, $l2, $l1);
if (($addr = $l3 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 === 0);
if ($t14) { break 4; }
if (($addr = $l3 + 116) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t15;
if ($t16) { break 3; }
$t17 = F74::run(($l3 + 144) & 0xFFFFFFFF, 80, 2577038087);
__copy($__bloodpdfEngineM, $t17, $l7, 80);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l6, $l5, $l8);
__storeI328($l0, 1);
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t18);
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t19);
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t20);
break 3;
} while (false);
F2095::run($l7);
F344::run($l6, $l5, $l8);
if (($addr = $l3 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2098::run($t21, $t22, $t23);
__storeI328($l0, 0);
break 2;
} while (false);
F344::run($l6, $l5, $l8);
if (($addr = $l3 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2098::run($t24, $t25, $t26);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
}
}
