<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2123 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = ($l3 != (0.0));
if ($t0) { break 1; }
$t1 = ($l4 == (0.0));
if ($t1) { break 2; }
} while (false);
if (($addr = $l0 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$l7 = ((($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l1;
if (($addr = $l0 + 3176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l1 & 0xFFFFFFFF);
$l10 = ($l8 + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l7 === $l1);
if ($t4) { break 2; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
do {
do {
$t5 = __loadI328U((($l10 + 133) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
$t7 = __loadI32((($l10 + 128) & 0xFFFFFFFF));
$t8 = ($t7 === 0);
if ($t8) { break 2; }
} while (false);
$l10 = ($l10 + 136) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l10 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l3 + $t9;
do {
if (($addr = $l0 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l6);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l8);
F172::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2565578991);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3192, $t14);
__storeI64($l0 + 3184, $l6);
__storeI32($l0 + 3180, 0);
__storeI32($l0 + 3176, $l8);
} while (false);
$l10 = ($l8 + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64((($l10 + 88) & 0xFFFFFFFF), $l11);
$l10 = ($l10 + 96) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10, $l4 + $t15);
continue 2;
} while (false);
break;
}
if (($addr = $l0 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
$l1 = ((($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l2;
if (($addr = $l0 + 3200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l2 & 0xFFFFFFFF);
$l10 = ($l8 + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l1 === $l2);
if ($t18) { break 3; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
do {
do {
$t19 = __loadI328U((($l10 + 133) & 0xFFFFFFFF));
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$t21 = __loadI32((($l10 + 128) & 0xFFFFFFFF));
$t22 = ($t21 === 0);
if ($t22) { break 2; }
} while (false);
$l10 = ($l10 + 136) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l10 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l3 + $t23;
do {
if (($addr = $l0 + 3216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l7);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l8);
F172::run(($l5 + 8) & 0xFFFFFFFF, $l7, $l7, 2565578991);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t27;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3216, $t28);
__storeI64($l0 + 3208, $l7);
__storeI32($l0 + 3204, 0);
__storeI32($l0 + 3200, $l8);
} while (false);
$l10 = ($l8 + ((($l9 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64((($l10 + 88) & 0xFFFFFFFF), $l11);
$l10 = ($l10 + 96) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l10, $l4 + $t29);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
