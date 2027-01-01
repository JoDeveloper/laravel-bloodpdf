<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F207 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = F245::run($l1, 1245264);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 4);
if ($t3) { break 1; }
$t4 = F184::run($l1);
$l4 = $t4;
$t5 = ($l4 === 0);
if ($t5) { break 1; }
F193::run(($l3 + 24) & 0xFFFFFFFF, $l1, __remu64($l2, $l4));
F189::run($l3, ($l3 + 24) & 0xFFFFFFFF, 1059850, 0, 7, 0);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
if (($addr = $l3 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t9;
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 < 2);
if ($t11) { break 2; }
F178::run(($l3 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$l4 = 7;
$l1 = 1088022;
do {
$l2 = __remu64($l2, 9);
$t12 = ((7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
$t13 = __loadI32((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 1217080);
$l1 = $t13;
} while (false);
$l2 = 0;
$l5 = 0;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
