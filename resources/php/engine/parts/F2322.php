<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2322 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
$t0 = __loadI64($l0 + 16);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 8);
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t4 = __loadI32($l0);
F2228::run(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 240, 8, 1);
$t5 = __loadI32($l1 + 8);
$l3 = $t5;
$t6 = __loadI64($l1 + 16);
$l2 = $t6;
$t7 = __loadI64($l1 + 24);
__storeI64($l0 + 16, $t7);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
$l0 = ($l3 + 72) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l2 === 0);
if ($t8) { break 2; }
$l2 = __add64($l2, -1);
F179::run($l0);
$l0 = ($l0 + 240) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
