<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F179 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$t0 = __loadI64($l0 + 16);
$l2 = $t0;
$t1 = ($l2 > 0);
if ($t1) { break 1; }
$t2 = ($l2 !== -5764607523034234880);
if ($t2) { break 2; }
} while (false);
$t3 = __loadI6432U($l0);
$t4 = __loadI64($l0 + 8);
F2029::run(($l1 + 8) & 0xFFFFFFFF, $t3, $t4, $l2);
$t5 = __loadI64($l1 + 8);
$l2 = $t5;
$t6 = __loadI64($l1 + 16);
$l3 = $t6;
$t7 = __loadI64($l1 + 24);
__storeI64($l0 + 16, $t7);
__storeI64($l0 + 8, $l3);
__storeI6432($l0, $l2);
__storeI6432($l0 + 4, __shru64($l2, 32));
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
