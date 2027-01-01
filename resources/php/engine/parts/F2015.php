<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2015 {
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
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = ($l1 < 0);
if ($t0) { break 1; }
F726::run($l0, $l1);
break 2;
} while (false);
do {
$l1 = (\is_int($v64 = 0 - $l1) ? $v64 : __sub64(0, $l1));
$t1 = ((9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
F718::run($l0, (((($l1 & 0xFFFFFFFF)) << (8 & 31)) & 0xFFFFFFFF) | 12333);
break 2;
} while (false);
do {
$t2 = ((99 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l3 = ((($l1 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t3 = __loadI328U((($l3 + 1276688) & 0xFFFFFFFF));
$l4 = ($t3 << (8 & 31)) & 0xFFFFFFFF;
$t4 = __loadI328U((($l3 + 1276689) & 0xFFFFFFFF));
$l5 = $t4;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
$l6 = (\is_int($v64 = $l1 + 3) ? $v64 : __add64($l1, 3));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
$t8 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l8 = $l7 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l1, $l7, $l1, ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l8, 1, 1221769007);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t10);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
} while (false);
__storeI64($l0 + 8, $l6);
$l0 = ($l3 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI3216($l0, $l4 | 45);
__storeI328((($l0 + 2) & 0xFFFFFFFF), $l5);
break 2;
} while (false);
F2723::run($l0, $l1, 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
