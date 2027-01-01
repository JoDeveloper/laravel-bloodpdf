<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2386 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = F1353::run($l1);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$l2 = ($l0 + 8) & 0xFFFFFFFF;
$t2 = __loadI64($l1 + 16);
__storeI64($l2 + 16, $t2);
$t3 = __loadI64($l1 + 8);
__storeI64($l2 + 8, $t3);
$t4 = __loadI64($l1);
__storeI64($l2, $t4);
do {
do {
$t5 = __loadI64($l0 + 24);
$l6 = $t5;
$t6 = ($l6 > 0);
if ($t6) { break 1; }
$t7 = ($l6 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run($l2);
} while (false);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 56, 0);
__storeI328($l5 + 24, 0);
__storeI32($l5 + 16, 0);
__storeI328($l5 + 20, 0);
__storeI64($l5 + 8, 0);
$t8 = __loadI32($l2 + 144);
$t9 = __loadI64($l2 + 152);
$l6 = $t9;
F1785::run($l0, $l1, 1298368, 0, (($l6 === 0)) ? 1298368 : $t8, $l6, $l3, $l4, ($l5 + 56) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, 0);
do {
$t10 = __loadI328U($l5 + 24);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
F972::run(($l5 + 24) & 0xFFFFFFFF);
} while (false);
F347::run(0, 0, 0);
F347::run(0, 0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
