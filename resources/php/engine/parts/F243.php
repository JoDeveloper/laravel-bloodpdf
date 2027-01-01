<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F243 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F184::run(($l3 + 72) & 0xFFFFFFFF, $l1, 1239768);
F249::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l3 + 40);
$l4 = $t0;
__storeI64($l3 + 168, $l4);
$t1 = __loadI64($l3 + 32);
__storeI64($l3 + 160, $t1);
$t2 = __loadI64($l3 + 24);
__storeI64($l3 + 152, $t2);
do {
$t3 = __loadI328U($l3 + 72);
$t4 = ($t3 < 2);
if ($t4) { break 1; }
F180::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 144, 0);
__storeI64($l3 + 136, 7);
__storeI32($l3 + 132, 0);
__storeI32($l3 + 128, 1090618);
F192::run($l3, ($l3 + 152) & 0xFFFFFFFF);
$t5 = __loadI64($l3 + 16);
$l5 = $t5;
__storeI64($l3 + 64, $l5);
$t6 = __loadI64($l3 + 8);
__storeI64($l3 + 56, $t6);
$t7 = __loadI64($l3);
__storeI64($l3 + 48, $t7);
do {
$t8 = ($l4 < 1);
if ($t8) { break 1; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
F193::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F64::run(($l3 + 48) & 0xFFFFFFFF);
} while (false);
F188::run(($l3 + 128) & 0xFFFFFFFF, 1091203, 1, 554770247);
F189::run($l0, ($l3 + 128) & 0xFFFFFFFF);
do {
$t10 = __loadI64($l3 + 144);
$t11 = ($t10 < 1);
if ($t11) { break 1; }
F64::run(($l3 + 128) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
