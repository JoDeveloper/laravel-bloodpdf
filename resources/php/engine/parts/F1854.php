<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1854 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 <= (0.0));
if ($t1) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 <= (0.0));
if ($t3) { break 1; }
if (($addr = $l5 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = (($t4 & 255) === 0);
if ($t5) { break 1; }
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 <= (0.0));
if ($t7) { break 1; }
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 <= (0.0));
if ($t9) { break 1; }
F78::run(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 56, 24, 0, 1863948707);
__storeI64($l6 + 656, 0);
__storeI32($l6 + 652, 0);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 664, $t10);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l6 + 648, $t11);
F1848::run(($l6 + 648) & 0xFFFFFFFF, $l1, $l2);
F1848::run(($l6 + 648) & 0xFFFFFFFF, $l3, $l4);
__storeI328($l6 + 432, 0);
__storeI328($l6 + 32, 0);
__storeI328($l6 + 352, 0);
__storeI328($l6 + 512, 0);
__storeI328($l6 + 192, 0);
__fill($__bloodpdfEngineM, ($l6 + 552) & 0xFFFFFFFF, 0, 48);
__storeI32($l6 + 639, 0);
__storeI64($l6 + 632, 0);
__storeI3216($l6 + 643, 0);
__storeI64($l6 + 600, 4607182418800017408);
__storeI328($l6 + 645, 0);
__storeI64($l6 + 624, 4607182418800017408);
__storeI64($l6 + 616, 4607182418800017408);
__storeI64($l6 + 608, 0);
if (($addr = $l6 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 552, $t12);
if (($addr = $l6 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 560, $t13);
if (($addr = $l6 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 568, $t14);
__storeI328($l6 + 642, 1);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 633, $t15);
__storeI328($l6 + 632, 1);
F1414::run($l0, ($l6 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1553::run($l0, $l1, $l2, $t16);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 672) & 0xFFFFFFFF;
}
}
