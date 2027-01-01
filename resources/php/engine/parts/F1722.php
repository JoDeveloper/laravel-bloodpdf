<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1722 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F666::run($l5, ($l1 + 1472) & 0xFFFFFFFF, $l3, 1223944);
do {
do {
do {
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l1 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = (((int)((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t3) === 0))) === 0);
if ($t4) { break 2; }
do {
$t5 = ($l6 < 1);
if ($t5) { break 1; }
F64::run($l1);
} while (false);
__storeI64($l0, 0);
__storeI32($l0 + 48, 0);
__storeI64($l0 + 8, 0);
__storeI328($l0 + 16, 0);
break 3;
} while (false);
__storeI32($l0 + 48, 0);
__storeI64($l0 + 8, 4622945017495814144);
__storeI64($l0, 4622945017495814144);
__storeI328($l0 + 16, 0);
break 2;
} while (false);
if (($addr = $l4 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI64((($l4 + 1960) & 0xFFFFFFFF));
if (($addr = $l4 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t11 = F1173::run($l2, $t6, $t7, $t8, $t9, $t10);
$l3 = $t11;
$t12 = F1174::run($l2, $l3, $l4);
$l7 = $t12;
if (($addr = $l4 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = F1184::run($l2, $l3, $l1, $t13, $t14, $t15, $t16);
$l8 = $t17;
__storeI328($l0 + 16, 1);
__storeI32($l0 + 48, $l3);
__storeF64($l0 + 8, $l7);
__storeF64($l0, $l8);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t18);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t19);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t20);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
