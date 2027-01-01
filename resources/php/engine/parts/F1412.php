<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1412 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
if (($addr = $l2 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
__storeI328($l3 + 424, 0);
__storeI328($l3 + 24, 0);
__storeI328($l3 + 344, 0);
__storeI328($l3 + 504, 0);
__storeI328($l3 + 184, 0);
__fill($__bloodpdfEngineM, ($l3 + 544) & 0xFFFFFFFF, 0, 48);
__storeI32($l3 + 631, 0);
__storeI64($l3 + 624, 0);
__storeI3216($l3 + 635, 0);
__storeI64($l3 + 592, 4607182418800017408);
__storeI328($l3 + 637, 0);
__storeI64($l3 + 616, 4607182418800017408);
__storeI64($l3 + 608, 4607182418800017408);
__storeI64($l3 + 600, 0);
F1413::run($l3, $l1);
__storeI328($l3 + 624, 1);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 560, $t2);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 552, $t3);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 544, $t4);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 625, $t5);
F1414::run($l0, ($l3 + 24) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 640) & 0xFFFFFFFF;
}
}
