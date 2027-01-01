<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1471 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t0;
do {
do {
do {
do {
if (($addr = $l0 + 52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
if (($addr = $l0 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = (($t3 & 255) === ($l3 & 255));
if ($t4) { break 2; }
} while (false);
if (($addr = $l2 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t5;
break 2;
} while (false);
if (($addr = $l0 + 57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t6;
if (($addr = $l2 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t7;
$t8 = ($l5 !== $l4);
if ($t8) { break 1; }
$l4 = $l5;
if (($addr = $l0 + 58) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t9 === $t10);
if ($t11) { break 2; }
} while (false);
F1442::run($l1, $l2);
__storeI328($l0 + 57, $l4);
__storeI328($l0 + 56, $l3);
__storeI328($l0 + 52, 1);
if (($addr = $l2 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 58, $t12);
} while (false);
}
}
