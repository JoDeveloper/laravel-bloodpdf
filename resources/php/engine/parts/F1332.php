<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1332 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l3 + 16);
$l5 = $t0;
__storeI64($l4 + 32, $l5);
$t1 = __loadI64($l3 + 8);
__storeI64($l4 + 24, $t1);
$t2 = __loadI64($l3);
__storeI64($l4 + 16, $t2);
do {
do {
$t3 = ($l5 > 0);
if ($t3) { break 1; }
$t4 = ($l5 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F73::run(($l4 + 16) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 8, 0);
F1344::run($l0, $l1, $l2, ($l4 + 8) & 0xFFFFFFFF, 1244952);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
