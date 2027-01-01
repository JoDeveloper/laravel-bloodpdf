<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F208 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
__storeI64($l3 + 72, $l4);
$t1 = __loadI64($l1 + 8);
__storeI64($l3 + 64, $t1);
$t2 = __loadI64($l1);
__storeI64($l3 + 56, $t2);
do {
do {
$t3 = ($l4 > 0);
if ($t3) { break 1; }
$t4 = ($l4 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F73::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
$t5 = F74::run($l0, 24, 124518313);
$l1 = $t5;
$t6 = __loadI64($l3 + 72);
__storeI64($l1 + 16, $t6);
$t7 = __loadI64($l3 + 64);
__storeI64($l1 + 8, $t7);
$t8 = __loadI64($l3 + 56);
__storeI64($l1, $t8);
__copy($__bloodpdfEngineM, $l3, $l2, 56);
do {
$t9 = __loadI328U($l3);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F247::run($l3);
} while (false);
$t11 = F74::run(($l0 + 24) & 0xFFFFFFFF, 56, 124518313);
__copy($__bloodpdfEngineM, $t11, $l3, 56);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
