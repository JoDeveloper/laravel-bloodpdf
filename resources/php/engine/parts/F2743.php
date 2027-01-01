<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2743 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 1;
do {
$t0 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$t1 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t2 = (($t1 & 223) === 69);
if ($t2) { break 1; }
$l2 = $l3;
break 2;
} while (false);
$l6 = 1;
do {
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t3 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l2 = $l3;
break 2;
} while (false);
do {
$t4 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t4;
$l3 = __add64($l3, (((int)((((($l7 + 4294967253) & 0xFFFFFFFF) & 253) === 0)))));
$t5 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l8 = (\is_int($v64 = $l2 - $l3) ? $v64 : __sub64($l2, $l3));
do {
$t6 = (($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$t7 = ((4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
do {
$t8 = __loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l9 = ($t8 ^ 808464432) & ((4294967295 << ((__mul32((($l8 & 0xFFFFFFFF)), 24)) & 31)) & 0xFFFFFFFF);
$t9 = ((((($l9 + 101058054) & 0xFFFFFFFF) | $l9) & 4042322160) === 0);
if ($t9) { break 1; }
F2747::run($l5, $l1, $l2, $l3, 0, (int)((($l7 & 255) === 45)));
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t10;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
break 4;
} while (false);
$l6 = 0;
$l2 = ((__mul32(((((($l9 * 2561) & 0xFFFFFFFF)) >> (8 & 31)) & 16711935), 6553601)) >> (16 & 31));
$l2 = __add64((((($l7 & 255) === 45)) ? ((\is_int($v64 = 0 - $l2) ? $v64 : __sub64(0, $l2))) : $l2), $l4);
break 3;
} while (false);
$t12 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = ($t12 + 4294967248) & 0xFFFFFFFF;
$t13 = (($l9 & 255) > 9);
if ($t13) { break 1; }
do {
$t14 = ($l8 !== 1);
if ($t14) { break 1; }
$l6 = 0;
$l2 = $l9 & 255;
$l2 = __add64((((($l7 & 255) === 45)) ? ((\is_int($v64 = 0 - $l2) ? $v64 : __sub64(0, $l2))) : $l2), $l4);
break 3;
} while (false);
F2747::run(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)), $l9 & 255, (int)((($l7 & 255) === 45)));
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($t15 !== 0));
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = __add64((($l1) ? 0 : $l4), $t16);
$l6 = $l1;
break 2;
} while (false);
$l2 = $l3;
} while (false);
__storeI64($l0, $l6);
__storeI64($l0 + 8, $l2);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
