<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F469 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 152);
$l3 = $t0;
$t1 = __loadI328U($l0 + 456);
$t2 = __loadI328U($l0 + 457);
$t3 = __loadI328U($l0 + 458);
$t4 = __loadI328U($l0 + 459);
F1107::run(($l2 + 672) & 0xFFFFFFFF, $l1, ($l0 + 256) & 0xFFFFFFFF, $t1, $t2, $t3, $t4);
$l4 = 0;
do {
$t5 = ($l3 === 0);
if ($t5) { break 1; }
$t6 = F721::run($l3, 4, 1580435971);
$l4 = ($t6 & 0xFFFFFFFF);
} while (false);
do {
$t7 = __loadI64($l0 + 2272);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI6432U($l0 + 2256);
F70::run($t9);
} while (false);
__storeI64($l0 + 2272, $l3);
__storeI64($l0 + 2264, $l3);
__storeI32($l0 + 2260, 0);
__storeI32($l0 + 2256, $l4);
$t10 = __loadI32($l1 + 264);
$l5 = $t10;
F68::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 16, 1580435971);
$t11 = __loadI64($l2 + 16);
$l3 = $t11;
$t12 = __loadI32($l2 + 8);
$l4 = $t12;
__storeI64($l4 + 8, -4294967296);
__storeI32($l4 + 4, $l5);
__storeI32($l4, $l5);
__storeI64($l2 + 656, 1);
__storeI32($l2 + 652, 0);
__storeI64($l2 + 664, $l3);
__storeI32($l2 + 648, $l4);
F406::run(($l2 + 24) & 0xFFFFFFFF);
$l4 = ($l0 + 792) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 336) & 0xFFFFFFFF, $l4, 312);
__copy($__bloodpdfEngineM, $l4, ($l2 + 24) & 0xFFFFFFFF, 312);
F538::run($l0, $l1, ($l2 + 672) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF, ($l2 + 648) & 0xFFFFFFFF);
do {
$t13 = __loadI64($l2 + 664);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l2 + 648);
F70::run($t15);
} while (false);
F539::run(($l2 + 672) & 0xFFFFFFFF);
F407::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l2 + 336) & 0xFFFFFFFF, 312);
$__bloodpdfEngineG0 = ($l2 + 912) & 0xFFFFFFFF;
}
}
