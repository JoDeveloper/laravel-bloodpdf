<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2461 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
do {
do {
$t0 = __loadI64($l3 + 1424);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
F2022::run($l4, $l3, $l2);
do {
$t2 = __loadI328U($l4);
$t3 = $t2;
if ($t3) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
$t4 = __loadI64($l4 + 24);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l4 + 16);
__storeI64($l0 + 8, $t5);
$t6 = __loadI64($l4 + 8);
__storeI64($l0, $t6);
break 2;
} while (false);
F2466::run($l0, $l1, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
