<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F307 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 === 3);
if ($t1) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
$t2 = __loadI64($l1 + 24);
$l3 = $t2;
__storeI64($l2 + 24, $l3);
$t3 = __loadI64($l1 + 16);
__storeI64($l2 + 16, $t3);
$t4 = __loadI64($l1 + 8);
__storeI64($l2 + 8, $t4);
do {
do {
$t5 = ($l3 > 0);
if ($t5) { break 1; }
$t6 = ($l3 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F179::run(($l2 + 8) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
$t7 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t8);
$t9 = __loadI64($l2 + 24);
__storeI64($l0 + 24, $t9);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
