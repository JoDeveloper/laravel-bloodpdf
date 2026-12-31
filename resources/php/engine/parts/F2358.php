<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2358 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F2425::run($l0);
F124::run(($l0 + 24) & 0xFFFFFFFF);
F124::run(($l0 + 48) & 0xFFFFFFFF);
do {
$t0 = __loadI64($l0 + 88);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 80);
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 72) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
$t4 = __loadI32($l0 + 72);
F2228::run(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 4, 1, 1);
$t5 = __loadI64($l1 + 8);
$l2 = $t5;
$t6 = __loadI64($l1 + 16);
$l4 = $t6;
$t7 = __loadI64($l1 + 24);
__storeI64($l0 + 88, $t7);
__storeI64($l0 + 80, $l4);
__storeI32($l0 + 76, 0);
__storeI6432($l0 + 72, $l2);
} while (false);
F2426::run(($l0 + 96) & 0xFFFFFFFF);
F2426::run(($l0 + 120) & 0xFFFFFFFF);
F179::run(($l0 + 144) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
