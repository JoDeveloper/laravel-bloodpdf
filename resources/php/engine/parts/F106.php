<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F106 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
__storeI64($l3 + 64, 0);
__storeI64($l3 + 56, 15);
__storeI32($l3 + 52, 0);
__storeI32($l3 + 48, 306200);
F89::run($l1, ($l3 + 48) & 0xFFFFFFFF);
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
F93::run($l1, $l4);
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, 8);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, 307393);
F89::run($l1, ($l3 + 24) & 0xFFFFFFFF);
$t2 = __loadI32($l0);
$l1 = $t2;
do {
$t3 = __loadI64($l0 + 16);
$l5 = $t3;
$t4 = __ltu64($l4, $l5);
if ($t4) { break 1; }
F68::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l5, 4, 877220337);
$t5 = __loadI32($l3 + 8);
$l1 = $t5;
$t6 = __loadI64($l3 + 16);
$l5 = $t6;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l5);
__storeI32($l0, $l1);
} while (false);
__storeI64($l0 + 8, __add64($l4, 1));
__storeI32((($l1 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
break 2;
} while (false);
__storeI64($l3 + 88, 0);
__storeI64($l3 + 80, 14);
__storeI32($l3 + 76, 0);
__storeI32($l3 + 72, 307378);
F89::run($l1, ($l3 + 72) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
