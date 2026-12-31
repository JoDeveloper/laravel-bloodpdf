<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1155 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l0);
$l4 = $t1;
$t2 = __loadI32($l0 + 8);
$l5 = $t2;
$t3 = __loadI64($l1 + 8);
$l6 = $t3;
$l7 = ($l6 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l5 < 8);
if ($t4) { break 2; }
$t5 = __loadI32($l1);
$l8 = $t5;
do {
$t6 = __ltu64($l6, $l3);
if ($t6) { break 1; }
F68::run($l2, $l8, $l6, $l3, 1, 445888933);
$t7 = __loadI32($l2);
$l8 = $t7;
$t8 = __loadI64($l2 + 8);
$l3 = $t8;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l3);
__storeI32($l1, $l8);
} while (false);
$l6 = __add64($l6, 1);
__storeI64($l1 + 8, $l6);
__storeI328((($l8 + $l7) & 0xFFFFFFFF), ($l4 & 0xFFFFFFFF));
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
__storeI32($l0 + 8, $l5);
$l4 = __shru64($l4, 8);
__storeI64($l0, $l4);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
