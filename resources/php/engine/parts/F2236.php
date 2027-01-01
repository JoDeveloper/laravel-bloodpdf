<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2236 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F182::run(($l9 + 136) & 0xFFFFFFFF, $l1, 1233960);
F189::run($l9, ($l9 + 136) & 0xFFFFFFFF, 1053570, 0, 6, 0);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
if (($addr = $l9 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
do {
if (($addr = $l9 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 < 2);
if ($t5) { break 1; }
F178::run(($l9 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 232, $l10);
__storeI64($l9 + 224, $l11);
__storeI32($l9 + 220, $l12);
__storeI32($l9 + 216, $l13);
F182::run(($l9 + 80) & 0xFFFFFFFF, $l1, 1233696);
$t6 = F195::run(($l9 + 80) & 0xFFFFFFFF, 4.0);
$l14 = $t6;
do {
if (($addr = $l9 + 80) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 < 2);
if ($t8) { break 1; }
F178::run(($l9 + 80) & 0xFFFFFFFF);
} while (false);
F182::run(($l9 + 24) & 0xFFFFFFFF, $l1, 1245840);
$t9 = F195::run(($l9 + 24) & 0xFFFFFFFF, 11.0);
$l15 = $t9;
do {
if (($addr = $l9 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 < 2);
if ($t11) { break 1; }
F178::run(($l9 + 24) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$l16 = (($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l16 + -3) ? $v64 : __add64($l16, -3));
$t12 = ((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
do {
do {
do {
do {
$t13 = ($l11 & 0xFFFFFFFF);
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 3; } elseif ($t13 === 2) { break 2; } else { break 1; }
} while (false);
$l13 = (($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13;
$t14 = F21::run($l13, 1059339, 3);
$l17 = ($t14) ? (0.0) : (1.0);
$l5 = $l5 * $l17;
$t15 = F21::run($l13, 1054172, 3);
$t16 = ($t15 === 0);
if ($t16) { break 5; }
break 6;
} while (false);
$l13 = (($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13;
$t17 = F21::run($l13, 1050812, 5);
$l17 = ($t17) ? (0.0) : (-1.0);
$t18 = F21::run($l13, 1051657, 5);
$t19 = $t18;
if ($t19) { break 2; }
$l13 = 0;
$l5 = 1.0;
break 6;
} while (false);
$l17 = 0.0;
$t20 = __loadI32(((($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13));
$t21 = ($t20 !== 1952867692);
if ($t21) { break 1; }
$l13 = 0;
$l5 = -1.0;
break 5;
} while (false);
$l5 = $l5 * $l17;
break 3;
} while (false);
$l17 = 0.0;
$l5 = $l5 * (0.0);
$t22 = ($l16 !== 6);
if ($t22) { break 2; }
$t23 = F21::run((($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13, 1055137, 6);
$l13 = (int)(($t23 === 0));
break 3;
} while (false);
$l17 = -1.0;
$t24 = ($l10 < 1);
if ($t24) { break 3; }
F64::run(($l9 + 216) & 0xFFFFFFFF);
break 3;
} while (false);
$l13 = 0;
} while (false);
do {
$t25 = ($l10 < 1);
if ($t25) { break 1; }
F64::run(($l9 + 216) & 0xFFFFFFFF);
} while (false);
$l17 = ($l13) ? (1.0) : ($l6 * $l17);
} while (false);
__storeI64($l9 + 208, 0);
__storeI32($l9 + 196, 0);
$l13 = (int)(($l5 > (0.25)));
$l12 = (int)(($l5 < (-0.25)));
__storeI64($l9 + 200, ($l12) ? 3 : (($l13) ? 5 : 6));
__storeI32($l9 + 192, ($l12) ? 1059339 : (($l13) ? 1050812 : 1058519));
F204::run($l0, $l2, $l3 + ($l14 * $l5), $l4 + (($l14 + ($l15 * (0.5))) * $l17), ($l9 + 192) & 0xFFFFFFFF, $l1, $l7, $l15, $l8);
$__bloodpdfEngineG0 = ($l9 + 240) & 0xFFFFFFFF;
}
}
