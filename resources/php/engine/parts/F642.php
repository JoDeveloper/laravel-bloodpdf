<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F642 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ((15 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
do {
$t1 = (($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
$l5 = 0;
$t3 = ($l2 === 8);
if ($t3) { break 2; }
$t4 = __loadI64((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l5 = __shru64($t4, (__sub64(128, ($l2 << (3 & 63)))));
break 2;
} while (false);
do {
$t5 = (($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l3 = (\is_int($v64 = $l2 + -4) ? $v64 : __add64($l2, -4));
$t6 = __loadI6432U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = __loadI6432U($l1);
$l3 = ($t6 << (($l3 << (3 & 63)) & 63)) | $t7;
$l5 = 0;
break 2;
} while (false);
do {
$t8 = (($l2 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$t9 = __loadI6416U($l1);
$l3 = $t9;
$l5 = 0;
$t10 = ($l2 === 2);
if ($t10) { break 2; }
$t11 = __loadI648U($l1 + 2);
$l3 = ($t11 << (16 & 63)) | $l3;
break 2;
} while (false);
$l5 = 0;
do {
$t12 = (((int)(($l2 === 0))) === 0);
if ($t12) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t13 = __loadI648U($l1);
$l3 = $t13;
} while (false);
$l2 = ($l2 << (56 & 63)) | (PHP_INT_MIN);
$l1 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l6 = ($l3 & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t14 = ((23 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
$l7 = 0;
do {
$t17 = ($l2 === 16);
if ($t17) { break 1; }
$t18 = __loadI64((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l7 = __shru64($t18, (__sub64(192, ($l2 << (3 & 63)))));
} while (false);
$l2 = (($l2 << (56 & 63)) | $l7) | (PHP_INT_MIN);
$l1 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l6 = ($l3 & 0xFFFFFFFF);
break 2;
} while (false);
F969::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t19;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t20;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t21;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
