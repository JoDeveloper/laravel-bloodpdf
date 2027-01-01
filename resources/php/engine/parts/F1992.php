<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1992 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 12, 0);
__storeI32($l6 + 8, 1097374);
__storeI64($l6 + 20, 0);
__storeI32($l6 + 28, 0);
$t0 = __loadI32($l1 + 3600);
__storeI32($l6 + 4, $t0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l4 === 0);
if ($t1) { break 2; }
F824::run($l1, $l2, $l3, $l5, 1, 0, ($l6 + 4) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
$l4 = __add64($l4, -1);
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t2 = __loadI64($l6 + 24);
__storeI64($l0 + 16, $t2);
$t3 = __loadI64($l6 + 16);
__storeI64($l0 + 8, $t3);
$t4 = __loadI64($l6 + 8);
__storeI64($l0, $t4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
