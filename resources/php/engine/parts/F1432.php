<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1432 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = __loadI32($l0);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 8);
$l2 = $t2;
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 16);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l2 === 0);
if ($t6) { break 2; }
$l2 = __add64($l2, -1);
F1433::run($l1);
$l1 = ($l1 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 8, 0);
} while (false);
return;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
}
}
