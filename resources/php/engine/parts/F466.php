<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F466 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l0 + 32);
$l3 = $t0;
do {
do {
$t1 = __loadI64($l0 + 40);
$t2 = ($t1 !== 0);
if ($t2) { break 1; }
$t3 = ($l3 === 0);
if ($t3) { break 2; }
__storeI64($l2 + 8, 0);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l3);
$t4 = __loadI32($l0 + 24);
__storeI32($l2 + 8, $t4);
F237::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l3, 3999085105);
$t5 = __loadI32($l2 + 8);
__storeI32($l0 + 24, $t5);
$t6 = __loadI64($l2 + 16);
__storeI64($l0 + 32, $t6);
$t7 = __loadI64($l2 + 24);
__storeI64($l0 + 40, $t7);
} while (false);
$l1 = $l1 & 1;
$t8 = __loadI32($l0 + 24);
$l0 = ($t8 + 1376) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l3 === 0);
if ($t9) { break 2; }
__storeI328($l0, $l1);
$l3 = __add64($l3, -1);
$l0 = ($l0 + 1384) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
