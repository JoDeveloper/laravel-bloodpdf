<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F745 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI6432U($l0);
F2335::run(($l3 + 8) & 0xFFFFFFFF, $t0, $l1, $l2, 232, 8, 1530653211);
$t1 = __loadI32($l3 + 8);
$l4 = $t1;
$t2 = __loadI64($l3 + 16);
$l2 = $t2;
$t3 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t3);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === 0);
if ($t4) { break 2; }
F54::run($l4, 11);
$l2 = __add64($l2, -1);
$l4 = ($l4 + 232) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
