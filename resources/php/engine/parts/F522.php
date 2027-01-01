<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F522 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
$t0 = (((int)(($l4 === 0))) === 0);
if ($t0) { break 1; }
$l11 = 0;
break 2;
} while (false);
$t1 = F267::run($l4, 16, 3891308017);
$l11 = ($t1 & 0xFFFFFFFF);
} while (false);
do {
$t2 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l12 = ($l7 + (($l9 & 1) ? 2728 : 2696)) & 0xFFFFFFFF;
$l1 = ($l1 + (((($l3 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === $l13);
if ($t4) { break 2; }
$l3 = 0;
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t5 + (__mul32((($l2 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$t7 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$t8 = __loadI6432U((($l5 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t8;
} while (false);
$t9 = __loadI6416U($l9 + 20);
$l14 = $t9;
if (($addr = $l9 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
do {
do {
$t11 = !(($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
F523::run(($l10 + 16) & 0xFFFFFFFF, ($l12 + (__mul32((($l3 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l10 + 23, 0);
__storeI64($l10 + 16, 0);
} while (false);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l3 = $l9;
$l14 = (\is_int($v64 = $l14 + $l3) ? $v64 : __add64($l14, $l3));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l14 : $l4;
$l3 = (\is_int($v64 = $l14 - $l3) ? $v64 : __sub64($l14, $l3));
$l3 = ((($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? 0 : $l3;
$l9 = ($l11 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l3 === 0);
if ($t12) { continue 2; }
F524::run($l10, $l9, ($l10 + 16) & 0xFFFFFFFF);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t13);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t14);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
$__bloodpdfEngineG0 = ($l10 + 32) & 0xFFFFFFFF;
}
}
