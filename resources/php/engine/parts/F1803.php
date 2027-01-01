<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1803 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
do {
do {
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t0;
$t1 = ($l4 === 1);
if ($t1) { break 1; }
if (($addr = $l2 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t2;
$t3 = ($l5 !== 1);
if ($t3) { break 2; }
} while (false);
__storeI64($l0, 0);
__storeI328($l0 + 16, 0);
__storeI64($l0 + 7, 0);
return;
} while (false);
$l6 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$t5 = ($l7 <= (0.0));
if ($t5) { break 1; }
$l6 = 0.0;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
$t7 = ($l8 <= (0.0));
if ($t7) { break 2; }
$t8 = $l4;
if ($t8) { break 6; }
$t9 = ($l5 === 0);
if ($t9) { break 3; }
break 5;
} while (false);
$l1 = 0;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
$t11 = (((int)(($l8 <= (0.0)))) === 0);
if ($t11) { break 3; }
break 8;
} while (false);
$t12 = $l4;
if ($t12) { break 5; }
} while (false);
$l1 = 0;
break 6;
} while (false);
$l3 = 0;
$l9 = 0;
$l10 = 0;
$t13 = ($l5 === 0);
if ($t13) { break 6; }
} while (false);
if (($addr = $l2 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t14;
if (($addr = $l2 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t15;
if (($addr = $l2 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t16;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t17;
$l9 = $l5;
$l6 = $l8;
break 5;
} while (false);
$t18 = $l5;
if ($t18) { break 2; }
} while (false);
__storeI328($l0 + 16, 1);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t19);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t20);
return;
} while (false);
do {
$t21 = F1807::run($l1, $l2);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t23);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t24);
__storeI328($l0 + 16, ($l3 ^ 4294967295) & 1);
return;
} while (false);
$t25 = F1810::run($l7, $l4);
$l4 = $t25;
$t26 = F1810::run($l8, $l5);
$l5 = $t26;
do {
$t27 = (($l3 & 1) === 0);
if ($t27) { break 1; }
do {
$t28 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) <= ($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5));
if ($t28) { break 1; }
__storeI328($l0 + 16, 1);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t29);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t30);
return;
} while (false);
__storeI328($l0 + 16, 0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t31);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t32);
return;
} while (false);
do {
$t33 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < ($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5));
if ($t33) { break 1; }
__storeI328($l0 + 16, 1);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t34);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t35);
return;
} while (false);
__storeI328($l0 + 16, 0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t36);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t37);
return;
} while (false);
$l3 = 0;
$l9 = 0;
$l10 = 0;
} while (false);
__storeI328($l0 + 16, 0);
__storeI328($l0 + 15, $l4);
__storeI328($l0 + 14, $l1);
__storeI328($l0 + 13, $l3);
__storeI328($l0 + 12, $l9);
__storeI32($l0 + 8, $l10);
__storeF64($l0, $l6);
}
}
