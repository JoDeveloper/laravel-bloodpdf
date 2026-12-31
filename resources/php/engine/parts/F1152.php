<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1152 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1155::run($l0, $l1);
do {
$t0 = __loadI32($l0 + 8);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l1);
$l3 = $t2;
$t3 = __loadI328U($l0);
$l4 = $t3;
do {
$t4 = __loadI64($l1 + 8);
$l5 = $t4;
$t5 = __loadI64($l1 + 16);
$l6 = $t5;
$t6 = __ltu64($l5, $l6);
if ($t6) { break 1; }
F68::run($l2, $l3, $l5, $l6, 1, 3740981143);
$t7 = __loadI32($l2);
$l3 = $t7;
$t8 = __loadI64($l2 + 8);
$l6 = $t8;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l6);
__storeI32($l1, $l3);
} while (false);
__storeI32($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l1 + 8, __add64($l5, 1));
__storeI328((($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
