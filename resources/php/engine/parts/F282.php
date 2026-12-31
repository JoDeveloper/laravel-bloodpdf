<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F282 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
$t0 = __loadI64($l1 + 8);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l3 = $t2;
$t3 = __loadI32($l1);
$l4 = $t3;
$t4 = __loadI64($l1 + 8);
$l5 = __add64($t4, -1);
__copy($__bloodpdfEngineM, $l2, ($l4 + (__mul32((($l5 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, 136);
$t5 = ($l3 === 0);
if ($t5) { break 2; }
__storeI64($l1 + 8, $l5);
break 3;
} while (false);
__storeI328($l0, 1);
break 3;
} while (false);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 152, 0);
__storeI64($l2 + 144, $l5);
__storeI32($l2 + 136, $l4);
F283::run(($l2 + 136) & 0xFFFFFFFF, $l5, $l5, 3782364905);
$t6 = __loadI32($l2 + 136);
__storeI32($l1, $t6);
$t7 = __loadI64($l2 + 144);
__storeI64($l1 + 8, $t7);
$t8 = __loadI64($l2 + 152);
__storeI64($l1 + 16, $t8);
F284::run($l2);
} while (false);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, $l2, 136);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
