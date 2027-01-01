<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2001 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI32($l0);
$l2 = $t0;
$l3 = 36;
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$l5 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
$t3 = __loadI328U((((($l2 + $l3) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l6 = $t3;
do {
$t4 = __loadI64($l0 + 16);
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, $l5);
__storeI32($l1 + 12, 0);
__storeI32($l1 + 8, $l2);
F1633::run(($l1 + 8) & 0xFFFFFFFF, $l5, $l5, 1647649705);
$t6 = __loadI32($l1 + 8);
$l2 = $t6;
$t7 = __loadI64($l1 + 16);
$l5 = $t7;
$t8 = __loadI64($l1 + 24);
__storeI64($l0 + 16, $t8);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
$l7 = ($l2 + $l3) & 0xFFFFFFFF;
__storeI328($l7, 0);
__storeI32((($l7 + 4294967292) & 0xFFFFFFFF), (((($l6 << (16 & 31)) & 0xFFFFFFFF) | (($l6 << (8 & 31)) & 0xFFFFFFFF)) | $l6) | 4278190080);
$l4 = __add64($l4, -1);
$l3 = ($l3 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
