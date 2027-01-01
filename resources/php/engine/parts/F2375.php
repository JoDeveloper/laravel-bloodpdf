<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2375 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 24, 0);
$l3 = (__ltu64($l2, $l3)) ? $l2 : $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l3 === 0);
if ($t0) { break 2; }
$t1 = __loadI32($l1);
F979::run(($l4 + 24) & 0xFFFFFFFF, $t1);
$l3 = __add64($l3, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F267::run($l4, ($l4 + 24) & 0xFFFFFFFF);
$t2 = __loadI32($l4 + 4);
$l1 = $t2;
$t3 = __loadI64($l4 + 8);
$l3 = $t3;
$t4 = __loadI64($l4 + 16);
$l2 = $t4;
$t5 = __loadI32($l4);
__storeI32($l0, $t5);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
