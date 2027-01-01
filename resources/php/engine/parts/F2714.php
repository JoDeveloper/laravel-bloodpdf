<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2714 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = F2717::run($l1, $l2, $l3);
$l3 = $t0;
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
$t2 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t2;
$t3 = ($l5 !== 46);
if ($t3) { break 1; }
F2715::run($l4, $l1, $l2, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)), 0);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
break 3;
} while (false);
$t6 = (($l5 & 223) !== 69);
if ($t6) { break 1; }
F2716::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t8;
break 2;
} while (false);
$l2 = 0;
} while (false);
__storeI64($l0, $l2);
__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
