<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1379 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l2 >= 14);
if ($t0) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
do {
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l2 + 4294967282) & 0xFFFFFFFF;
$t2 = (($l2 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t3 + ((($l2 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $l3 & 65535;
$t5 = (($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
if (($addr = $l2 + 1160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l3 & 65535) << (1 & 31)) & 0xFFFFFFFF;
$t7 = __loadI3216U((($t6 + $l3) & 0xFFFFFFFF));
$l1 = $t7;
do {
do {
if (($addr = $l2 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = !(($l5 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
if (($addr = $l2 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI3216U((($t10 + $l3) & 0xFFFFFFFF));
$l3 = $t11;
$t12 = ($l3 !== 65535);
if ($t12) { break 2; }
} while (false);
$t13 = F276::run($l2, $l1);
$l3 = $t13;
} while (false);
$l6 = (float)($l3 & 65535);
do {
$t14 = (($l1 & 65535) !== 65535);
if ($t14) { break 1; }
__fill($__bloodpdfEngineM, ($l0 + 16) & 0xFFFFFFFF, 0, 40);
__storeI328($l0, 1);
__storeF64($l0 + 8, $l6);
break 2;
} while (false);
F1403::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l1);
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t18;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
__storeF64($l0 + 40, $l10);
__storeF64($l0 + 32, $l7);
__storeF64($l0 + 24, $l8);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l6);
__storeI328($l0, 1);
__storeI328($l0 + 48, ((int)(($l7 > $l9))) & ((int)(($l10 > $l8))));
break 2;
} while (false);
__storeF64($l0 + 8, $l6);
__storeI328($l0, 1);
__fill($__bloodpdfEngineM, ($l0 + 16) & 0xFFFFFFFF, 0, 40);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
