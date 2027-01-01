<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1823 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l1 + 48) & 0xFFFFFFFF;
F65::run(($l2 + 80) & 0xFFFFFFFF, $l3);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l2 + 216, $l4);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
__storeI64($l2 + 208, $l5);
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 204, $t2);
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI32($l2 + 200, $l6);
F65::run(($l2 + 56) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
__storeI64($l2 + 192, $l7);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 184, $t5);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 176, $t6);
F703::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
__storeI64($l2 + 168, $l8);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 160, $t8);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 152, $t9);
do {
$t10 = ($l7 < 1);
if ($t10) { break 1; }
F64::run(($l2 + 176) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
__storeI64($l2 + 144, $l7);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t12;
__storeI64($l2 + 136, $l9);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 132, $t13);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
__storeI32($l2 + 128, $l10);
do {
$t15 = ($l8 < 1);
if ($t15) { break 1; }
F64::run(($l2 + 152) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$l11 = (int)(($l7 < -6917529027641081856));
$t16 = ((($l11) ? (((($l7 >> 56) & 255)) & 31) : $l9) !== 8);
if ($t16) { break 1; }
$t17 = __loadI64((($l11) ? (($l2 + 128) & 0xFFFFFFFF) : $l10));
$l1 = (int)(($t17 === 4496972215512034364));
} while (false);
do {
$t18 = ($l7 < 1);
if ($t18) { break 1; }
F64::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t19 = ($l1 === 0);
if ($t19) { break 1; }
$l1 = 0;
$l7 = __add64(((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5), -1);
$t20 = ((2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t20) { break 5; }
$t21 = ($l7 & 0xFFFFFFFF);
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 3; } elseif ($t21 === 2) { break 4; } else { break 2; }
} while (false);
$t22 = ($l4 < 1);
if ($t22) { break 5; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
break 5;
} while (false);
$t23 = __loadI328U(((($l4 < -6917529027641081856)) ? (($l2 + 200) & 0xFFFFFFFF) : $l6));
$t24 = ($t23 !== 48);
if ($t24) { break 3; }
$l7 = 0;
$l8 = 3;
$l3 = 0;
$l1 = 1050207;
$t25 = ($l4 < 1);
if ($t25) { break 5; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$l10 = (($l4 < -6917529027641081856)) ? (($l2 + 200) & 0xFFFFFFFF) : $l6;
if (($addr = $l10) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 !== 12331);
if ($t27) { break 1; }
$l7 = 0;
$l8 = 3;
$l3 = 0;
$l1 = 1050207;
$t28 = ($l4 < 1);
if ($t28) { break 5; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
break 5;
} while (false);
if (($addr = $l10) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 !== 12333);
if ($t30) { break 2; }
$l7 = 0;
$l8 = 3;
$l3 = 0;
$l1 = 1050207;
$t31 = ($l4 < 1);
if ($t31) { break 4; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
break 4;
} while (false);
$t32 = F21::run((($l4 < -6917529027641081856)) ? (($l2 + 200) & 0xFFFFFFFF) : $l6, 1088480, 3);
$l1 = (int)(($t32 === 0));
} while (false);
do {
$t33 = ($l4 < 1);
if ($t33) { break 1; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
$t34 = ($l1 === 0);
if ($t34) { break 1; }
$l7 = 0;
$l8 = 3;
$l3 = 0;
$l1 = 1050207;
break 2;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t35;
__storeI64($l2 + 120, $l7);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 112, $t36);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 104, $t37);
do {
do {
$t38 = ($l7 > 0);
if ($t38) { break 1; }
$t39 = ($l7 !== -5764607523034234880);
if ($t39) { break 2; }
} while (false);
F73::run(($l2 + 104) & 0xFFFFFFFF);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t40;
} while (false);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t41;
if (($addr = $l2 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t42;
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t43;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l3);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
}
}
