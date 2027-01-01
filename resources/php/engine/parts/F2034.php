<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2034 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 0);
__storeI64($l3 + 56, 0);
$l2 = ($l2 & 1) ? 65 : 97;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t1 = $l1;
$l1 = __divu($l1, 26);
F1341::run(($l3 + 56) & 0xFFFFFFFF, ($l2 + (($t1 + (__mul32($l1, 230))) & 0xFFFFFFFF)) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t2 = __loadI64($l3 + 64);
$l4 = $t2;
F97::run(($l3 + 32) & 0xFFFFFFFF, $l4);
$t3 = __loadI32($l3 + 56);
$l2 = $t3;
$l1 = ((((($l4 & 0xFFFFFFFF)) + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === 0);
if ($t4) { break 2; }
$t5 = __loadI328U($l1);
F99::run(($l3 + 32) & 0xFFFFFFFF, $t5);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l4 = __add64($l4, -1);
continue 1;
}
} while (false);
do {
$t6 = __loadI64($l3 + 72);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
F85::run($l2);
} while (false);
F267::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t8 = __loadI32($l3 + 12);
$l1 = $t8;
$t9 = __loadI64($l3 + 16);
$l4 = $t9;
$t10 = __loadI64($l3 + 24);
$l5 = $t10;
$t11 = __loadI32($l3 + 8);
__storeI32($l0, $t11);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
