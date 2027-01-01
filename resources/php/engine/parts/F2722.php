<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2722 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l1 + 8);
$l4 = $t0;
$l2 = __add64($l4, $l2);
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l1 + 16);
$l5 = $t2;
$t3 = __ltu64($l5, $l2);
if ($t3) { break 1; }
__storeI64($l1 + 8, $l2);
break 2;
} while (false);
$t4 = __loadI32($l1);
$l6 = $l5 << (1 & 63);
F78::run(($l3 + 8) & 0xFFFFFFFF, $t4, $l4, $l5, $l4, (($l5 < 1)) ? $l2 : ((__ltu64($l6, $l2)) ? $l2 : $l6), 1, 2244765095);
$t5 = __loadI64($l3 + 8);
$l5 = $t5;
$t6 = __loadI64($l3 + 24);
__storeI64($l1 + 16, $t6);
__storeI64($l1 + 8, $l2);
__storeI32($l1 + 4, 0);
__storeI6432($l1, $l5);
} while (false);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
