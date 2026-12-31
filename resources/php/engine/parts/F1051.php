<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1051 {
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
$t1 = __loadI64($l0 + 3032);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 3040);
$l3 = $t3;
$t4 = __loadI32($l0 + 3024);
$l1 = $t4;
$t5 = __loadI64($l0 + 3032);
$l4 = __add64($t5, -1);
__copy($__bloodpdfEngineM, ($l2 + 104) & 0xFFFFFFFF, ($l1 + (__mul32((($l4 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, 48);
do {
do {
$t6 = ($l3 === 0);
if ($t6) { break 1; }
__storeI64($l0 + 3032, $l4);
break 2;
} while (false);
__storeI64($l2 + 152, 0);
__storeI64($l2 + 168, 0);
__storeI64($l2 + 160, $l4);
__storeI32($l2 + 152, $l1);
F1052::run(($l2 + 152) & 0xFFFFFFFF, $l4, $l4);
$t7 = __loadI32($l2 + 152);
__storeI32($l0 + 3024, $t7);
$t8 = __loadI64($l2 + 160);
__storeI64($l0 + 3032, $t8);
$t9 = __loadI64($l2 + 168);
__storeI64($l0 + 3040, $t9);
F179::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$l0 = ($l2 + 8) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l0, ($l2 + 104) & 0xFFFFFFFF, 48);
__copy($__bloodpdfEngineM, ($l2 + 56) & 0xFFFFFFFF, $l0, 48);
F61::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
}
}
