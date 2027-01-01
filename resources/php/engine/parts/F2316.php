<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2316 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 1760) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l0 + 6504);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$l5 = ($l0 + 6496) & 0xFFFFFFFF;
$t2 = __loadI328U($l0 + 2808);
$l6 = $t2;
__storeI328($l0 + 2808, 0);
do {
$t3 = ($l6 === 0);
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 888) & 0xFFFFFFFF, ($l0 + 2816) & 0xFFFFFFFF, 872);
$t4 = __loadI328U($l0 + 6900);
$l6 = $t4;
F2317::run(($l0 + 3688) & 0xFFFFFFFF, $l2);
$t5 = __loadI32($l0 + 6496);
$t6 = __loadI32($l0 + 4344);
F1070::run(($l3 + 1168) & 0xFFFFFFFF, ($l3 + 888) & 0xFFFFFFFF, ($l0 + 4320) & 0xFFFFFFFF, ($l0 + 4256) & 0xFFFFFFFF, $t5, $l4, 0, $l4, $l1, $l2, 1298368, 0, 1298368, 0, 1298368, 0, 1298368, 0, 1298368, 0, $l6, 0, $t6);
F1071::run(0, 0, 0);
F455::run($l5, 0);
F1078::run(($l3 + 888) & 0xFFFFFFFF);
$t7 = __loadI328U($l0 + 2808);
$l5 = $t7;
__copy($__bloodpdfEngineM, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 888) & 0xFFFFFFFF, 872);
do {
$t8 = ($l5 !== 1);
if ($t8) { break 1; }
F431::run(($l0 + 2808) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 2808, 1);
__copy($__bloodpdfEngineM, ($l0 + 2809) & 0xFFFFFFFF, ($l3 + 9) & 0xFFFFFFFF, 879);
break 2;
} while (false);
$t9 = __loadI328U($l0 + 6900);
$l6 = $t9;
$l0 = ($l0 + 3688) & 0xFFFFFFFF;
F2317::run($l0, $l2);
F466::run($l0, $l1, $l2, $l5, $l6, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 1760) & 0xFFFFFFFF;
}
}
