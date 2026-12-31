<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1568 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F851::run(($l0 + 192) & 0xFFFFFFFF);
F853::run(($l0 + 216) & 0xFFFFFFFF);
F2318::run(($l0 + 240) & 0xFFFFFFFF);
F179::run(($l0 + 264) & 0xFFFFFFFF);
F179::run(($l0 + 288) & 0xFFFFFFFF);
F179::run(($l0 + 360) & 0xFFFFFFFF);
F179::run(($l0 + 384) & 0xFFFFFFFF);
F179::run(($l0 + 408) & 0xFFFFFFFF);
F179::run(($l0 + 432) & 0xFFFFFFFF);
F124::run(($l0 + 456) & 0xFFFFFFFF);
do {
$t0 = __loadI64($l0 + 496);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 488);
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 480) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
$t4 = __loadI32($l0 + 480);
F2228::run(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 24, 8, 1);
$t5 = __loadI64($l1 + 8);
$l2 = $t5;
$t6 = __loadI64($l1 + 16);
$l4 = $t6;
$t7 = __loadI64($l1 + 24);
__storeI64($l0 + 496, $t7);
__storeI64($l0 + 488, $l4);
__storeI32($l0 + 484, 0);
__storeI6432($l0 + 480, $l2);
} while (false);
F2319::run($l0);
F857::run(($l0 + 504) & 0xFFFFFFFF);
F853::run(($l0 + 528) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
