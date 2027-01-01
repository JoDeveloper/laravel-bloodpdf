<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2022 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = __loadI32($l1 + 80);
$t1 = __loadI64((($l1 + 88) & 0xFFFFFFFF));
$t2 = F535::run($l1, $t0, $t1, $l2);
$l5 = $t2;
$t3 = __loadI64($l1 + 112);
$t4 = !__ltu64($l5, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 104);
$l1 = ($t5 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t6 = __loadI64($l1);
__storeI64($l3 + 8, $t6);
$t7 = __loadI64($l1 + 8);
__storeI64($l3 + 16, $t7);
$t8 = __loadI64($l1 + 16);
__storeI64($l3 + 24, $t8);
F1727::run(($l3 + 8) & 0xFFFFFFFF);
$t9 = __loadI64($l3 + 24);
__storeI64($l0 + 24, $t9);
$t10 = __loadI64($l3 + 16);
__storeI64($l0 + 16, $t10);
$t11 = __loadI64($l3 + 8);
__storeI64($l0 + 8, $t11);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
