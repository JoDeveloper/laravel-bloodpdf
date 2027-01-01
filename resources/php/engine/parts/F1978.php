<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1978 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1895::run(($l3 + 48) & 0xFFFFFFFF, $l1, $l2, 1231792);
do {
do {
do {
do {
if (($addr = $l3 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 40, $t2);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 32, $t3);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 24, $t4);
F1900::run($l3, ($l3 + 24) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 < 1);
if ($t6) { break 1; }
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !((3 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
do {
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t9;
$t10 = __loadF64((($l2 + 16) & 0xFFFFFFFF));
$l4 = $t10;
$t11 = (((int)(($l4 > (0.0)))) === 0);
if ($t11) { break 1; }
$t12 = __loadF64((($l2 + 24) & 0xFFFFFFFF));
$l5 = $t12;
$t13 = (((int)(($l5 > (0.0)))) === 0);
if ($t13) { break 3; }
$t14 = __loadF64((($l2 + 8) & 0xFFFFFFFF));
$l6 = $t14;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t15;
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 1; }
F85::run($l2);
} while (false);
__storeF64($l0 + 32, $l5);
__storeF64($l0 + 24, $l4);
__storeF64($l0 + 16, $l6);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 7;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 === 0);
if ($t19) { break 5; }
break 4;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 === 0);
if ($t21) { break 4; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t22;
break 3;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = (((int)(($t23 === 0))) === 0);
if ($t24) { break 2; }
break 3;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
F85::run($l2);
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
