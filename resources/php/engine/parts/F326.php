<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F326 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 104, 0);
__storeI64($l3 + 96, 5);
__storeI32($l3 + 92, 0);
__storeI32($l3 + 88, 266142);
do {
do {
$t0 = F638::run($l1, ($l3 + 88) & 0xFFFFFFFF);
$l4 = $t0;
$t1 = (($l4 & 255) !== 1);
if ($t1) { break 1; }
$l1 = ((__shru64($l4, 32)) & 0xFFFFFFFF);
$t2 = __loadI328U($l1);
$t3 = ($t2 !== 4);
if ($t3) { break 1; }
$t4 = F313::run($l1);
$l4 = $t4;
$t5 = ($l4 === 0);
if ($t5) { break 1; }
F305::run(($l3 + 32) & 0xFFFFFFFF, $l1, __remu64($l2, $l4));
F314::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, 272180, 0, 7, 0);
$t6 = __loadI64($l3 + 24);
$l2 = $t6;
$t7 = __loadI64($l3 + 16);
$l4 = $t7;
$t8 = __loadI32($l3 + 12);
$l5 = $t8;
$t9 = __loadI32($l3 + 8);
$l1 = $t9;
$t10 = __loadI328U($l3 + 32);
$t11 = ($t10 < 2);
if ($t11) { break 2; }
F292::run(($l3 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
$l4 = 7;
$l1 = 301003;
do {
$l2 = __remu64($l2, 9);
$t12 = __ltu64(7, $l2);
if ($t12) { break 1; }
$t13 = __loadI32((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 378724);
$l1 = $t13;
} while (false);
$l2 = 0;
$l5 = 0;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
