<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F104 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI328U($l2);
$l4 = $t0;
do {
do {
$t1 = __loadI328U($l0 + 60);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadI328U($l0 + 64);
$t4 = (($t3 & 255) !== ($l4 & 255));
if ($t4) { break 1; }
$t5 = __loadI328U($l0 + 65);
$t6 = __loadI328U($l2 + 1);
$t7 = ($t5 !== $t6);
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 66);
$t9 = __loadI328U($l2 + 2);
$t10 = ($t8 === $t9);
if ($t10) { break 2; }
} while (false);
F103::run($l1, $l2);
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 4);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, 306892);
F89::run($l1, ($l3 + 8) & 0xFFFFFFFF);
__storeI328($l0 + 64, $l4);
__storeI328($l0 + 60, 1);
$t11 = __loadI3216U($l2 + 1);
__storeI3216($l0 + 65, $t11);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
