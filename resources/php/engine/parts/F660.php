<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F660 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = (($l1 & 255) === 2);
if ($t1) { break 2; }
} while (false);
$l2 = $l1 & 255;
$t2 = __loadI32((($l2 << (2 & 31)) & 0xFFFFFFFF) + 384292);
__storeI32($l3 + 8, $t2);
$t3 = __loadI648U($l2 + 384288);
$l4 = $t3;
$l2 = ($l3 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 11);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, 305684);
F89::run($l0, ($l3 + 56) & 0xFFFFFFFF);
F93::run($l0, $l2);
__storeI32($l3 + 32, 272681);
$l4 = 5;
$l2 = ($l3 + 32) & 0xFFFFFFFF;
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, $l4);
__storeI32($l2 + 4, 0);
F89::run($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
