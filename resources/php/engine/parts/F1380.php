<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1380 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI328U($l2 + 3);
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
F1381::run($l3, $l1);
__storeI328($l3 + 624, 1);
$t2 = __loadI64($l3 + 16);
__storeI64($l3 + 560, $t2);
$t3 = __loadI64($l3 + 8);
__storeI64($l3 + 552, $t3);
$t4 = __loadI64($l3);
__storeI64($l3 + 544, $t4);
$t5 = __loadI32($l2);
__storeI32($l3 + 625, $t5);
F1382::run($l0, ($l3 + 24) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 640) & 0xFFFFFFFF;
}
}
