<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1099 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 168, 0);
__storeI64($l2 + 160, 0);
__storeI64($l2 + 152, 0);
__storeI64($l2 + 144, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, 24);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, 305823);
F89::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF);
$t0 = __loadI3216U($l1);
F94::run(($l2 + 144) & 0xFFFFFFFF, __fdiv(((float)$t0), (1000.0)));
__storeI64($l2 + 112, 0);
__storeI64($l2 + 104, 5);
__storeI32($l2 + 100, 0);
__storeI32($l2 + 96, 306238);
F89::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
$t1 = __loadI3216U($l1 + 2);
F94::run(($l2 + 144) & 0xFFFFFFFF, __fdiv(((float)$t1), (1000.0)));
do {
$t2 = __loadI328U($l1 + 4);
$l1 = $t2;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, 5);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, 305894);
F89::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
do {
do {
$t4 = ($l1 <= 15);
if ($t4) { break 1; }
$l1 = 268428;
$l3 = 7;
break 2;
} while (false);
$l1 = (($l1 + 4294967295) & 0xFFFFFFFF) & 255;
$t5 = __loadI648U($l1 + 379000);
$l3 = $t5;
$t6 = __loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 379016);
$l1 = $t6;
} while (false);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, $l3);
__storeI32($l2 + 52, 0);
__storeI32($l2 + 48, $l1);
F89::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 3);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, 278521);
F89::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t7 = __loadI64($l2 + 168);
$l4 = $t7;
$t8 = __loadI64($l2 + 152);
$l3 = $t8;
$t9 = __loadI32($l2 + 144);
$l1 = $t9;
$t10 = __loadI64($l2 + 160);
__storeI64($l2 + 16, $t10);
__storeI32($l2, $l1);
__storeI64($l2 + 8, ($l1) ? ((__ltu64($l4, $l3)) ? $l4 : $l3) : $l3);
$t11 = F95::run($l0, $l2);
$l1 = $t11;
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return $l1;
}
}
