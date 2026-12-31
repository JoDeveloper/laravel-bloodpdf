<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1876 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l0);
$l3 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$t2 = __loadI64($l0 + 16);
$l5 = $t2;
$t3 = __ltu64($l4, $l5);
if ($t3) { break 1; }
F68::run($l2, $l3, $l4, $l5, 584, 3958349051);
$t4 = __loadI32($l2);
$l3 = $t4;
$t5 = __loadI64($l2 + 8);
$l5 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l5);
__storeI32($l0, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32((($l4 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, $l1, 584);
__storeI64($l0 + 8, __add64($l4, 1));
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
