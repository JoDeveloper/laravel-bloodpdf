<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F245 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F184::run(($l2 + 48) & 0xFFFFFFFF, $l1, 1233952);
$t0 = F197::run(($l2 + 48) & 0xFFFFFFFF, 1.0);
$l3 = $t0;
do {
$t1 = __loadI328U($l2 + 48);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F180::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t3 = (((int)(($l3 < (1.0)))) === 0);
if ($t3) { break 1; }
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 10);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, 1090195);
F210::run($l2, (($l3 < (0.0))) ? (0.0) : $l3);
$t4 = __loadI64($l2 + 16);
$l4 = $t4;
__storeI64($l2 + 40, $l4);
$t5 = __loadI64($l2 + 8);
__storeI64($l2 + 32, $t5);
$t6 = __loadI64($l2);
__storeI64($l2 + 24, $t6);
F193::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
do {
$t7 = ($l4 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
F188::run(($l2 + 104) & 0xFFFFFFFF, 1091174, 1, 4122274715);
F189::run($l0, ($l2 + 104) & 0xFFFFFFFF);
$t8 = __loadI64($l2 + 120);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
