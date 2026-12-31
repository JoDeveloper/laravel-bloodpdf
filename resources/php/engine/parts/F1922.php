<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1922 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
$t0 = __loadI328U($l0);
$t1 = ($t0 !== 5);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 24);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
do {
$t4 = __loadI64($l0 + 16);
$l2 = $t4;
$t5 = ($l2 !== 0);
if ($t5) { break 1; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t6 = __loadI32($l0 + 8);
F2228::run(($l1 + 8) & 0xFFFFFFFF, $t6, $l2, $l2, 48, 8, 1);
$t7 = __loadI64($l1 + 8);
$l2 = $t7;
$t8 = __loadI64($l1 + 16);
$l3 = $t8;
$t9 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t9);
__storeI64($l0 + 16, $l3);
__storeI32($l0 + 12, 0);
__storeI6432($l0 + 8, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
