<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2263 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l0 + 4200);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l3 = ($l1 & 0xFFFFFFFF);
$l4 = ($l0 + 4112) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 192) & 0xFFFFFFFF, $l4, 128);
$l0 = 0;
__fill($__bloodpdfEngineM, $l4, 0, 128);
__fill($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, 0, 128);
$l5 = ($l2 + 40) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l3 === $l0);
if ($t2) { break 2; }
F2022::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF, $l0);
do {
$t3 = __loadI328U($l2 + 32);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI64($l5);
__storeI64($l2 + 8, $t5);
$t6 = __loadI64($l5 + 8);
__storeI64($l2 + 16, $t6);
$t7 = __loadI64($l5 + 16);
__storeI64($l2 + 24, $t7);
$t8 = __loadI64($l2 + 56);
$l1 = $t8;
$t9 = __loadI64($l2 + 48);
$l6 = $t9;
$t10 = __loadI32($l2 + 40);
$l7 = $t10;
F1727::run(($l2 + 8) & 0xFFFFFFFF);
F326::run($l7, $l6, $l1);
F708::run(($l2 + 64) & 0xFFFFFFFF, $l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F2271::run(($l2 + 192) & 0xFFFFFFFF);
F2271::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 64) & 0xFFFFFFFF, 128);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 320) & 0xFFFFFFFF;
}
}
