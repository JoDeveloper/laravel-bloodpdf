<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2692 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = F2661::run($l0, $l1, $l2);
$l8 = $t0;
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = !(($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = __loadI328U((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t3;
$t4 = F2690::run($l9, $l3);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F642::run(($l6 + 8) & 0xFFFFFFFF, ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l2) ? $v64 : __sub64($l8, $l2)), 2414365139);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
$t9 = F74::run($l4, 56, 2414365139);
$l0 = $t9;
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l2);
__storeI328($l0, 2);
__storeI328($l5, $l9);
$l7 = $l8;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l7;
}
}
