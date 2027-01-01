<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2403 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l11 = ($__bloodpdfEngineG0 - 15792) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
F65::run(($l11 + 48) & 0xFFFFFFFF, $l6);
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
__storeI64($l11 + 15784, $l12);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 15776, $t1);
if (($addr = $l11 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 15768, $t2);
do {
do {
$t3 = F299::run(($l11 + 15768) & 0xFFFFFFFF, 1235592);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
do {
$t5 = ($l12 < 1);
if ($t5) { break 1; }
F64::run(($l11 + 15768) & 0xFFFFFFFF);
} while (false);
F2399::run($l2, $l1, $l3, $l4, $l10);
__copy($__bloodpdfEngineM, ($l11 + 3200) & 0xFFFFFFFF, $l2, 3136);
F2405::run(($l11 + 3200) & 0xFFFFFFFF, $l2);
do {
do {
if (($addr = $l11 + 3200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
F983::run(($l11 + 6336) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 6336) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 6336) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 12640) & 0xFFFFFFFF, ($l11 + 6336) & 0xFFFFFFFF, 3128);
if (($addr = $l0 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
F2387::run($l11, $l5, $t8, $t9);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
__storeI64($l11 + 12632, $l12);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
__storeI64($l11 + 12624, $l4);
if (($addr = $l11 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 12620, $t12);
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
__storeI32($l11 + 12616, $l10);
do {
$l2 = (int)(($l12 < -6917529027641081856));
$t14 = ((($l2) ? (((($l12 >> 56) & 255)) & 31) : $l4) !== 3);
if ($t14) { break 1; }
$t15 = F21::run(($l2) ? (($l11 + 12616) & 0xFFFFFFFF) : $l10, 1055687, 3);
$t16 = $t15;
if ($t16) { break 1; }
do {
$t17 = ($l12 < 1);
if ($t17) { break 1; }
F64::run(($l11 + 12616) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3104) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t18;
if (($addr = $l0 + 3106) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t19;
__copy($__bloodpdfEngineM, ($l11 + 72) & 0xFFFFFFFF, ($l11 + 6336) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 72) & 0xFFFFFFFF);
F865::run(($l11 + 6336) & 0xFFFFFFFF);
F865::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l11 + 72) & 0xFFFFFFFF, 3128);
__storeI328($l0 + 3106, $l2);
__storeI3216($l0 + 3104, $l10);
break 3;
} while (false);
F2406::run($l0, ($l11 + 12640) & 0xFFFFFFFF, ($l11 + 12616) & 0xFFFFFFFF);
do {
$t20 = ($l12 < 1);
if ($t20) { break 1; }
F64::run(($l11 + 12616) & 0xFFFFFFFF);
} while (false);
F865::run(($l11 + 12640) & 0xFFFFFFFF);
break 2;
} while (false);
$t21 = F299::run(($l11 + 15768) & 0xFFFFFFFF, 1235544);
$l2 = $t21;
do {
$t22 = ($l12 < 1);
if ($t22) { break 1; }
F64::run(($l11 + 15768) & 0xFFFFFFFF);
} while (false);
do {
$t23 = (($l2 & 1) === 0);
if ($t23) { break 1; }
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2401::run(($l11 + 9488) & 0xFFFFFFFF, $l1, $l3, $l4, $t24, $t25, $t26, $t27, 0, $l7, $l8);
if (($addr = $l0 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
F2387::run(($l11 + 24) & 0xFFFFFFFF, $l5, $t28, $t29);
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t30;
__storeI64($l11 + 9480, $l12);
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t31;
__storeI64($l11 + 9472, $l4);
if (($addr = $l11 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 9468, $t32);
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t33;
__storeI32($l11 + 9464, $l10);
do {
$l2 = (int)(($l12 < -6917529027641081856));
$t34 = ((($l2) ? (((($l12 >> 56) & 255)) & 31) : $l4) !== 3);
if ($t34) { break 1; }
$t35 = F21::run(($l2) ? (($l11 + 9464) & 0xFFFFFFFF) : $l10, 1055687, 3);
$t36 = $t35;
if ($t36) { break 1; }
do {
$t37 = ($l12 < 1);
if ($t37) { break 1; }
F64::run(($l11 + 9464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3104) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t38;
if (($addr = $l0 + 3106) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t39;
__copy($__bloodpdfEngineM, ($l11 + 72) & 0xFFFFFFFF, ($l11 + 9488) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 72) & 0xFFFFFFFF);
F865::run(($l11 + 9488) & 0xFFFFFFFF);
F865::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l11 + 72) & 0xFFFFFFFF, 3128);
__storeI328($l0 + 3106, $l2);
__storeI3216($l0 + 3104, $l10);
break 3;
} while (false);
F2406::run($l0, ($l11 + 9488) & 0xFFFFFFFF, ($l11 + 9464) & 0xFFFFFFFF);
do {
$t40 = ($l12 < 1);
if ($t40) { break 1; }
F64::run(($l11 + 9464) & 0xFFFFFFFF);
} while (false);
F865::run(($l11 + 9488) & 0xFFFFFFFF);
break 2;
} while (false);
$t41 = F1653::run($l0, $l1, $l5, $l6, $l10);
$l2 = $t41;
$t42 = (($l9 & 1) === 0);
if ($t42) { break 1; }
$t43 = $l2 & 1;
if ($t43) { break 1; }
$t44 = F1653::run($l0, $l1, $l5, 1235568, $l10);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 15792) & 0xFFFFFFFF;
}
}
