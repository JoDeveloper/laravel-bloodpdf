<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1779 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$l12 = ($l0 + 4294967272) & 0xFFFFFFFF;
$l13 = $l3 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t0 = (((int)(($l11 === 0))) === 0);
if ($t0) { break 1; }
$l13 = 2;
break 3;
} while (false);
$l12 = ($l12 + 24) & 0xFFFFFFFF;
$t1 = F299::run($l12, $l2);
$t2 = (($t1 & 1) === 0);
if ($t2) { continue 1; }
break;
}
__storeI64($l10 + 120, 0);
__storeI64($l10 + 112, 0);
__storeI64($l10 + 104, 0);
$l14 = ($l9 + 1) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l1 === 0);
if ($t3) { break 2; }
do {
do {
$t4 = F299::run($l0, $l2);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
if (($addr = $l10 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
if (($addr = $l10 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
F639::run(($l10 + 32) & 0xFFFFFFFF, (($l11 === 0)) ? 1298688 : $l9, $l11);
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 96, $t8);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 88, $t9);
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 80, $t10);
$t11 = F991::run(($l10 + 80) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8, $l14);
$l12 = $t11;
do {
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 < 1);
if ($t13) { break 1; }
F64::run(($l10 + 80) & 0xFFFFFFFF);
} while (false);
if (($addr = $l10 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t14;
do {
$t15 = ($l3 ^ $l12) & 1;
if ($t15) { break 1; }
$t16 = ($l11 === 0);
if ($t16) { break 6; }
F85::run($l9);
break 6;
} while (false);
do {
$t17 = ($l11 === 0);
if ($t17) { break 1; }
F85::run($l9);
} while (false);
__storeI64($l10 + 120, 0);
__storeI64($l10 + 112, 0);
__storeI64($l10 + 104, 0);
break 2;
} while (false);
do {
if (($addr = $l10 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 === 0);
if ($t19) { break 1; }
F99::run(($l10 + 104) & 0xFFFFFFFF, 32);
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t21 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$l11 = $t21;
$l12 = (int)(($l11 < -6917529027641081856));
$t22 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
F98::run(($l10 + 104) & 0xFFFFFFFF, ($l12) ? $l0 : $t20, ($l12) ? (((($l11 >> 56) & 255)) & 31) : $t22);
} while (false);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l10 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t23;
if (($addr = $l10 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t24;
F639::run(($l10 + 8) & 0xFFFFFFFF, (($l11 === 0)) ? 1298688 : $l0, $l11);
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t25;
__storeI64($l10 + 72, $l11);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 64, $t26);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 56, $t27);
do {
if (($addr = $l10 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 === 0);
if ($t29) { break 1; }
F85::run($l0);
} while (false);
$t30 = F991::run(($l10 + 56) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8, $l14);
$l0 = $t30;
do {
$t31 = ($l11 < 1);
if ($t31) { break 1; }
F64::run(($l10 + 56) & 0xFFFFFFFF);
} while (false);
$l13 = $l0 & 1;
} while (false);
$__bloodpdfEngineG0 = ($l10 + 128) & 0xFFFFFFFF;
return $l13;
}
}
