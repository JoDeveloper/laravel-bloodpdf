<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F843 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l8 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 72, 0);
__storeI64($l8 + 64, 0);
__storeI64($l8 + 56, 0);
F1074::run(($l8 + 56) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
F848::run(($l8 + 56) & 0xFFFFFFFF, 1239032, $l2);
F98::run(($l8 + 56) & 0xFFFFFFFF, 1068001, 6);
__storeI64($l8 + 48, 0);
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, 0);
do {
$t0 = __loadI328U($l7);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
F1390::run(($l8 + 32) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
} while (false);
F98::run(($l8 + 32) & 0xFFFFFFFF, 1094157, 8);
$t2 = __loadI32($l8 + 56);
$l2 = $t2;
$t3 = __loadI64($l8 + 64);
$l9 = $t3;
$t4 = __loadI32($l8 + 32);
$l10 = $t4;
$t5 = __loadI64($l8 + 40);
$l11 = $t5;
$t6 = F1077::run($l0, (($l9 === 0)) ? 1298368 : $l2, $l9, (($l11 === 0)) ? 1298368 : $l10, $l11, 0);
$l7 = $t6;
do {
$t7 = __loadI64($l8 + 48);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
F85::run($l10);
} while (false);
do {
$t9 = __loadI64($l8 + 72);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
F85::run($l2);
} while (false);
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
F848::run(($l8 + 8) & 0xFFFFFFFF, 1239056, $l7);
F98::run(($l8 + 8) & 0xFFFFFFFF, 1068001, 6);
$t11 = F847::run($l0, ($l8 + 8) & 0xFFFFFFFF);
$t12 = F1364::run($l1, $t11);
$l0 = $t12;
$__bloodpdfEngineG0 = ($l8 + 80) & 0xFFFFFFFF;
return $l0;
}
}
