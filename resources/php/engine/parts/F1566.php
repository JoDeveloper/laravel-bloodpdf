<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1566 {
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
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI64($l0 + 8);
$l2 = $t0;
$l3 = 36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l2 === 0);
if ($t1) { break 2; }
$t2 = __loadI32($l0);
$l4 = $t2;
$t3 = __loadI328U((((($l4 + $l3) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l5 = $t3;
do {
$t4 = __loadI64($l0 + 16);
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
__storeI64($l1 + 8, 0);
__storeI64($l1 + 24, 0);
__storeI32($l1 + 8, $l4);
$t6 = __loadI64($l0 + 8);
$l6 = $t6;
__storeI64($l1 + 16, $l6);
F1035::run(($l1 + 8) & 0xFFFFFFFF, $l6, $l6, 1647649705);
$t7 = __loadI32($l1 + 8);
$l4 = $t7;
__storeI32($l0, $l4);
$t8 = __loadI64($l1 + 16);
__storeI64($l0 + 8, $t8);
$t9 = __loadI64($l1 + 24);
__storeI64($l0 + 16, $t9);
} while (false);
__storeI32((((($l4 + $l3) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), (((($l5 << (16 & 31)) & 0xFFFFFFFF) | (($l5 << (8 & 31)) & 0xFFFFFFFF)) | $l5) | 4278190080);
__storeI328((($l4 + $l3) & 0xFFFFFFFF), 0);
$l2 = __add64($l2, -1);
$l3 = ($l3 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
