<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1536 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 !== 0);
if ($t0) { break 1; }
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, 0);
__storeI64($l3 + 24, 0);
break 2;
} while (false);
$t1 = F270::run($l2, 1, 2102627401);
$l4 = $t1;
__storeI64($l3 + 40, $l2);
__storeI64($l3 + 32, $l2);
__storeI6432($l3 + 24, $l4);
__storeI32($l3 + 28, 0);
F1998::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t2 = __loadI32($l3 + 8);
$t3 = __loadI64($l3 + 16);
F1596::run($t2, $t3, $l1, $l2);
} while (false);
$t4 = __loadI64($l3 + 40);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l3 + 32);
__storeI64($l0 + 8, $t5);
$t6 = __loadI64($l3 + 24);
__storeI64($l0, $t6);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
