<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2050 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI32($l3 + 24, 0);
__storeI64($l3 + 16, 0);
$l1 = ($l1 + 64) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
F2048::run(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, $l1);
$t1 = __loadI32($l3 + 12);
__storeI32($l3 + 24, $t1);
$t2 = __loadI64($l3 + 4);
__storeI64($l3 + 16, $t2);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t3 = __loadI32($l3 + 24);
__storeI32($l0 + 8, $t3);
$t4 = __loadI64($l3 + 16);
__storeI64($l0, $t4);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
