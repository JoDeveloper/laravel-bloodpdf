<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2630 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 2;
do {
$t0 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t2 = ($t1 !== 34);
if ($t2) { break 1; }
$l6 = 1;
$t3 = F2623::run($l1, $l2, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
$l3 = $t3;
$t4 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
$t5 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = ($t5 !== 34);
if ($t6) { break 1; }
$l5 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l6 = 0;
break 2;
} while (false);
F2629::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, 1, ($l4 + 31) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
