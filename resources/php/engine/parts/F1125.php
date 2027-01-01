<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1125 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = __loadI64($l0 + 8);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 16);
$t3 = ($t2 === 0);
if ($t3) { break 2; }
$t4 = __loadI32($l0);
$l2 = $t4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l1 === 0);
if ($t5) { break 2; }
$l1 = __add64($l1, -1);
F1222::run($l2);
$l2 = ($l2 + 352) & 0xFFFFFFFF;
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
