<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F539 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$l4 = (((13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : 13;
if (($addr = $l0 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = __loadI6432U($l0 + 48);
$l6 = $l5 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $t3, $l3, $l5, 4, (($l5 < 1)) ? $l4 : (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l6), 0, 4048674437);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t5);
__storeI32($l0 + 52, 0);
__storeI6432($l0 + 48, $l4);
} while (false);
$l7 = ($l0 + 48) & 0xFFFFFFFF;
do {
$t6 = ($l3 === 0);
if ($t6) { break 1; }
__storeI64($l0 + 56, 0);
} while (false);
$t7 = F74::run($l7, 4, 4048674437);
__storeI6432($t7, $l1);
$t8 = F292::run(2, 8, 4048674437);
$l7 = ($t8 & 0xFFFFFFFF);
__storeI64($l7, (((($l1 >> 25) & 549755813887)) & 127) | -9187201950435737600);
__storeI64($l7 + 8, -9187201950435737472);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI6432U($l0);
F85::run($t11);
} while (false);
__storeI64($l0 + 16, 2);
__storeI64($l0 + 8, 2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
$t12 = F267::run(16, 4, 4048674437);
$l3 = $t12;
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l0 + 24);
F85::run($t15);
} while (false);
__storeI64($l0 + 72, 11);
__storeI64($l0 + 40, 16);
__storeI64($l0 + 32, 16);
__storeI32($l0 + 28, 0);
__storeI6432($l0 + 24, $l3);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
