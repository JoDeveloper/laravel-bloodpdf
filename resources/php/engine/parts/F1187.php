<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1187 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = __loadI328U($l1 + 336);
$t1 = $t0;
if ($t1) { break 1; }
$l6 = 0;
$l7 = 0;
break 2;
} while (false);
$t2 = __loadI328U($l1 + 3037);
__storeF64($l5 + 24, ($t2) ? ($l2 + $l4) : $l2);
__storeI64($l5 + 16, 1);
F1033::run($l5, ($l1 + 344) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, $l3);
$t3 = __loadI64($l5 + 8);
$l7 = $t3;
$t4 = __loadI64($l5);
$l6 = $t4;
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
