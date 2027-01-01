<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F226 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F182::run(($l10 + 184) & 0xFFFFFFFF, $l1, 1234104);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l10 + 184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t0;
$t1 = ($l1 !== 5);
if ($t1) { break 1; }
F182::run(($l10 + 104) & 0xFFFFFFFF, ($l10 + 184) & 0xFFFFFFFF, 1246248);
if (($addr = $l10 + 104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t2;
if (($addr = $l10 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l11 = ((int)(($l1 === 1))) & $t3;
do {
$t4 = ($l1 < 2);
if ($t4) { break 1; }
F178::run(($l10 + 104) & 0xFFFFFFFF);
} while (false);
$t5 = ($l11 === 0);
if ($t5) { break 6; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t6;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = (((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t7) === 0);
if ($t8) { break 6; }
F182::run(($l10 + 48) & 0xFFFFFFFF, ($l10 + 184) & 0xFFFFFFFF, 1234200);
$l11 = 0;
F189::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 48) & 0xFFFFFFFF, 1053570, 0, 6, 0);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t10;
if (($addr = $l10 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t11;
if (($addr = $l10 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t12;
do {
if (($addr = $l10 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 < 2);
if ($t14) { break 1; }
F178::run(($l10 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l10 + 164, $l14);
__storeI32($l10 + 160, $l1);
__storeI64($l10 + 176, $l12);
__storeI64($l10 + 168, $l13);
$l13 = __add64(((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l13), -3);
$t15 = ((2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t15) { break 4; }
$t16 = ($l13 & 0xFFFFFFFF);
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 4; } elseif ($t16 === 2) { break 2; } else { break 3; }
} while (false);
$t17 = ($l1 < 2);
if ($t17) { break 6; }
break 5;
} while (false);
$t18 = F21::run((($l12 < -6917529027641081856)) ? (($l10 + 160) & 0xFFFFFFFF) : $l1, 1050812, 5);
$l11 = (int)(($t18 === 0));
break 2;
} while (false);
$t19 = F21::run((($l12 < -6917529027641081856)) ? (($l10 + 160) & 0xFFFFFFFF) : $l1, 1059339, 3);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = ($l12 < 1);
if ($t21) { break 2; }
F64::run(($l10 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t22 = ($l12 < 1);
if ($t22) { break 1; }
F64::run(($l10 + 160) & 0xFFFFFFFF);
} while (false);
$l7 = ($l11) ? $l6 : (($l6 + $l7) * (0.5));
} while (false);
F2234::run(($l10 + 8) & 0xFFFFFFFF, $l3, $l4, $l7, $l5);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t25 = F218::run($l5);
$t26 = F219::run($l5);
F2236::run($l0, ($l10 + 184) & 0xFFFFFFFF, $l2, $t23, $t24, $t25, $t26, $l8, $l9);
} while (false);
F178::run(($l10 + 184) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 240) & 0xFFFFFFFF;
}
}
