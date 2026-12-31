<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F561 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F297::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2);
$t0 = F302::run(($l4 + 24) & 0xFFFFFFFF, $l3);
$l3 = $t0;
do {
$t1 = __loadI328U($l4 + 24);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F292::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
F303::run($l4, $l3);
$t3 = __loadI32($l4 + 4);
$l2 = $t3;
$t4 = __loadI64($l4 + 8);
$l5 = $t4;
$t5 = __loadI64($l4 + 16);
$l6 = $t5;
$t6 = __loadI32($l4);
__storeI32($l0, $t6);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, $l2);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
