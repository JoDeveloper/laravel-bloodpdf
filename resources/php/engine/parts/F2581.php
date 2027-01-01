<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2581 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
do {
$t0 = ($l3 > 0);
if ($t0) { break 1; }
$t1 = ($l3 === -5764607523034234880);
if ($t1) { break 1; }
$l5 = $l1;
$l6 = $l2;
break 2;
} while (false);
$l6 = 0;
$l3 = 0;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
do {
$t3 = ((23 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
F2582::run($l4, $l1, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
break 2;
} while (false);
F2583::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
