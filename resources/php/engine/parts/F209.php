<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F209 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = F248::run($l1, 1244984);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = __loadI328U($l1);
$t3 = ($t2 !== 4);
if ($t3) { break 1; }
$t4 = F186::run($l1);
$l4 = $t4;
$t5 = ($l4 === 0);
if ($t5) { break 1; }
F195::run(($l3 + 24) & 0xFFFFFFFF, $l1, __remu64($l2, $l4));
F191::run($l3, ($l3 + 24) & 0xFFFFFFFF, 1059850, 0, 7, 0);
$t6 = __loadI64($l3 + 16);
$l2 = $t6;
$t7 = __loadI64($l3 + 8);
$l4 = $t7;
$t8 = __loadI32($l3 + 4);
$l5 = $t8;
$t9 = __loadI32($l3);
$l1 = $t9;
$t10 = __loadI328U($l3 + 24);
$t11 = ($t10 < 2);
if ($t11) { break 2; }
F180::run(($l3 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$l4 = 7;
$l1 = 1088039;
do {
$l2 = __remu64($l2, 9);
$t12 = __ltu64(7, $l2);
if ($t12) { break 1; }
$t13 = __loadI32((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 1217080);
$l1 = $t13;
} while (false);
$l2 = 0;
$l5 = 0;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
