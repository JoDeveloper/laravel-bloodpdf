<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1086 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1087::run(($l2 + 32) & 0xFFFFFFFF, $l0, $l1);
$l3 = ($l1 & 0xFFFFFFFF);
$t0 = F1088::run($l0, ($l2 + 32) & 0xFFFFFFFF);
$l4 = $t0;
do {
$t1 = __loadI64($l0 + 104);
$l1 = $t1;
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$l5 = ($l0 + 96) & 0xFFFFFFFF;
$t3 = __loadI32($l5);
F1089::run(($l2 + 20) & 0xFFFFFFFF, $t3, $l1, $l3);
$t4 = __loadI328U($l2 + 20);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadI32($l2 + 24);
$l6 = $t6;
$t7 = __loadI3216U($l2 + 28);
$l7 = $t7;
$t8 = F74::run($l5, 12, 931853697);
$l5 = $t8;
__storeI3216($l5 + 8, $l7);
__storeI32($l5 + 4, $l6);
__storeI32($l5, $l4);
} while (false);
do {
$t9 = __loadI64($l0 + 152);
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 1; }
$l0 = ($l0 + 144) & 0xFFFFFFFF;
$t11 = __loadI32($l0);
F1089::run(($l2 + 8) & 0xFFFFFFFF, $t11, $l1, $l3);
$t12 = __loadI328U($l2 + 8);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadI32($l2 + 12);
$l3 = $t14;
$t15 = __loadI3216U($l2 + 16);
$l5 = $t15;
$t16 = F74::run($l0, 12, 931853697);
$l0 = $t16;
__storeI3216($l0 + 8, $l5);
__storeI32($l0 + 4, $l3);
__storeI32($l0, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l4;
}
}
