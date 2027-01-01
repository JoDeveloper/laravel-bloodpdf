<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2097 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F2149::run($l1, $l2, $l3, $l4);
do {
do {
$t0 = __loadI64($l4 + 32);
$l2 = $t0;
$t1 = ($l2 !== 0);
if ($t1) { break 1; }
__storeI64($l5 + 40, 0);
__storeI64($l5 + 32, 0);
__storeI64($l5 + 24, 0);
break 2;
} while (false);
$t2 = F270::run($l2, 1, 1743424031);
$l6 = $t2;
__storeI64($l5 + 40, $l2);
__storeI64($l5 + 32, $l2);
__storeI32($l5 + 28, 0);
__storeI6432($l5 + 24, $l6);
F1998::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t3 = __loadI32($l5 + 8);
$t4 = __loadI64($l5 + 16);
$t5 = __loadI32($l4 + 24);
F1596::run($t3, $t4, $t5, $l2);
} while (false);
$t6 = __loadI64($l5 + 40);
__storeI64($l0 + 16, $t6);
$t7 = __loadI64($l5 + 32);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l5 + 24);
__storeI64($l0, $t8);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
