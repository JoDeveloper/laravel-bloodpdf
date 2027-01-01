<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2302 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32($l0);
$l4 = $t0;
$l5 = 32;
$t1 = __loadI64($l0 + 8);
$l6 = $t1;
$l7 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l6 === 0);
if ($t2) { break 2; }
F2301::run(($l3 + 4) & 0xFFFFFFFF, ($l4 + $l5) & 0xFFFFFFFF, $l1, $l2);
do {
$t3 = __loadI64($l0 + 16);
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l7);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l4);
F1633::run(($l3 + 8) & 0xFFFFFFFF, $l7, $l7, 3898545973);
$t5 = __loadI32($l3 + 8);
$l4 = $t5;
$t6 = __loadI64($l3 + 16);
$l7 = $t6;
$t7 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t7);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
$t8 = __loadI32($l3 + 4);
__storeI32((($l4 + $l5) & 0xFFFFFFFF), $t8);
$l6 = __add64($l6, -1);
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
