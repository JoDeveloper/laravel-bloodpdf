<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1485 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 3304);
$l3 = $t1;
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 3312);
$l4 = $t3;
$t4 = __loadI32($l0 + 3296);
$l1 = $t4;
$l3 = __add64($l3, -1);
__copy($__bloodpdfEngineM, ($l2 + 120) & 0xFFFFFFFF, ($l1 + (__mul32((($l3 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
do {
$t5 = ($l4 !== 0);
if ($t5) { break 1; }
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, $l3);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l1);
F2078::run($l2, $l3, $l3);
$t6 = __loadI64($l2 + 8);
$l3 = $t6;
$t7 = __loadI32($l2);
$l1 = $t7;
$t8 = __loadI64($l2 + 16);
__storeI64($l0 + 3312, $t8);
__storeI32($l0 + 3300, 0);
__storeI32($l0 + 3296, $l1);
F73::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 3304, $l3);
$l0 = ($l2 + 7) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l0, ($l2 + 120) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, $l0, 56);
F64::run(($l2 + 64) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
}
}
