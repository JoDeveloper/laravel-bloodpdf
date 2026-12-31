<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F258 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
F272::run(((($l0 + (__mul32((($l1 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF, $l3);
break 2;
} while (false);
$t1 = __loadI32($l2);
$l0 = $t1;
do {
$t2 = __loadI64($l2 + 8);
$l1 = $t2;
$t3 = __loadI64($l2 + 16);
$l5 = $t3;
$t4 = __ltu64($l1, $l5);
if ($t4) { break 1; }
F68::run($l4, $l0, $l1, $l5, 104, 2123598223);
$t5 = __loadI32($l4);
$l0 = $t5;
$t6 = __loadI64($l4 + 8);
$l5 = $t6;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l5);
__storeI32($l2, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l1 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, $l3, 104);
__storeI64($l2 + 8, __add64($l1, 1));
} while (false);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
