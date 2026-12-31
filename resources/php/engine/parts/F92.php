<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F92 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 216, 0);
__storeI64($l6 + 208, 0);
__storeI64($l6 + 200, 0);
__storeI64($l6 + 192, 0);
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, 42);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, 305143);
F89::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 168) & 0xFFFFFFFF);
F93::run(($l6 + 192) & 0xFFFFFFFF, $l2);
__storeI64($l6 + 160, 0);
__storeI64($l6 + 152, 4);
__storeI32($l6 + 148, 0);
__storeI32($l6 + 144, 273414);
F89::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 144) & 0xFFFFFFFF);
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
__storeI64($l6 + 136, 0);
__storeI64($l6 + 128, 16);
__storeI32($l6 + 124, 0);
__storeI32($l6 + 120, 306645);
F89::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
F94::run(($l6 + 192) & 0xFFFFFFFF, $l4);
__storeI64($l6 + 112, 0);
__storeI64($l6 + 104, 3);
__storeI32($l6 + 100, 0);
__storeI32($l6 + 96, 306658);
F89::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 96) & 0xFFFFFFFF);
F94::run(($l6 + 192) & 0xFFFFFFFF, $l5 * ((1.0) - $l4));
__storeI64($l6 + 88, 0);
__storeI64($l6 + 80, 1);
__storeI32($l6 + 76, 0);
__storeI32($l6 + 72, 272768);
F89::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 72) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 64, 0);
__storeI64($l6 + 56, 3);
__storeI32($l6 + 52, 0);
__storeI32($l6 + 48, 278521);
F89::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
$t1 = __loadI64($l6 + 216);
$l7 = $t1;
$t2 = __loadI64($l6 + 200);
$l8 = $t2;
$t3 = __loadI32($l6 + 192);
$l2 = $t3;
$t4 = __loadI64($l6 + 208);
__storeI64($l6 + 40, $t4);
__storeI32($l6 + 24, $l2);
__storeI64($l6 + 32, ($l2) ? ((__ltu64($l7, $l8)) ? $l7 : $l8) : $l8);
$t5 = F95::run($l0, ($l6 + 24) & 0xFFFFFFFF);
$l3 = $t5;
$t6 = __loadI32($l1 + 96);
$l2 = $t6;
do {
$t7 = __loadI64($l1 + 104);
$l8 = $t7;
$t8 = __loadI64($l1 + 112);
$l7 = $t8;
$t9 = __ltu64($l8, $l7);
if ($t9) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l2, $l8, $l7, 4, 77876215);
$t10 = __loadI32($l6 + 8);
$l2 = $t10;
$t11 = __loadI64($l6 + 16);
$l7 = $t11;
__storeI64($l1 + 96, 0);
__storeI64($l1 + 112, $l7);
__storeI32($l1 + 96, $l2);
} while (false);
__storeI64($l1 + 104, __add64($l8, 1));
$l1 = ($l8 & 0xFFFFFFFF);
__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
$__bloodpdfEngineG0 = ($l6 + 224) & 0xFFFFFFFF;
return $l1;
}
}
