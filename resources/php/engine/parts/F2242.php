<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2242 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 5616) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI328U($l0);
$l6 = $t0;
__storeI328($l0, 0);
do {
do {
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$l6 = ($l0 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l5 + 2816) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 2800);
$l7 = ($l5 + 3792) & 0xFFFFFFFF;
F340::run($l7);
__copy($__bloodpdfEngineM, $l7, $l1, 280);
$l1 = ($l5 + 5344) & 0xFFFFFFFF;
do {
$t2 = __loadI64($l5 + 5360);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l5 + 5344);
F85::run($t4);
} while (false);
$t5 = __loadI64($l2 + 16);
__storeI64($l1 + 16, $t5);
$t6 = __loadI64($l2 + 8);
__storeI64($l1 + 8, $t6);
$t7 = __loadI64($l2);
__storeI64($l1, $t7);
$l2 = ($l5 + 4072) & 0xFFFFFFFF;
F624::run($l2);
__copy($__bloodpdfEngineM, $l2, $l3, 128);
$l2 = ($l5 + 4200) & 0xFFFFFFFF;
F624::run($l2);
__copy($__bloodpdfEngineM, $l2, $l4, 128);
__copy($__bloodpdfEngineM, ($l5 + 16) & 0xFFFFFFFF, ($l5 + 2816) & 0xFFFFFFFF, 2800);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l6, ($l5 + 9) & 0xFFFFFFFF, 2807);
break 2;
} while (false);
F624::run($l4);
F624::run($l3);
do {
$t8 = __loadI64($l2 + 16);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI6432U($l2);
F85::run($t10);
} while (false);
F340::run($l1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 5616) & 0xFFFFFFFF;
}
}
