<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1652 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F59::run(($l1 + 32) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l1 + 48);
$l2 = $t0;
__storeI64($l1 + 96, $l2);
$t1 = __loadI64($l1 + 40);
__storeI64($l1 + 88, $t1);
$t2 = __loadI64($l1 + 32);
__storeI64($l1 + 80, $t2);
F60::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 80) & 0xFFFFFFFF);
$t3 = __loadI64($l1 + 24);
$l3 = $t3;
__storeI64($l1 + 120, $l3);
$t4 = __loadI64($l1 + 16);
__storeI64($l1 + 112, $t4);
$t5 = __loadI64($l1 + 8);
__storeI64($l1 + 104, $t5);
do {
$t6 = ($l2 < 1);
if ($t6) { break 1; }
F61::run(($l1 + 80) & 0xFFFFFFFF);
} while (false);
__storeI64($l1 + 72, 0);
__storeI64($l1 + 64, 172);
__storeI32($l1 + 60, 0);
__storeI32($l1 + 56, 297954);
$t7 = F58::run(($l1 + 56) & 0xFFFFFFFF, ($l1 + 104) & 0xFFFFFFFF);
$l0 = $t7;
do {
$t8 = ($l3 < 1);
if ($t8) { break 1; }
F61::run(($l1 + 104) & 0xFFFFFFFF);
} while (false);
$l4 = 14;
do {
$t9 = ($l0 > 14);
if ($t9) { break 1; }
$t10 = __loadI328U($l0 + 384168);
$l4 = $t10;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 128) & 0xFFFFFFFF;
return $l4;
}
}
