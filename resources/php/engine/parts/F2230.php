<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2230 {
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
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l0 + 80);
$l3 = $t0;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l3 === 0);
if ($t1) { break 2; }
F97::run(($l2 + 24) & 0xFFFFFFFF, 22);
F98::run(($l2 + 24) & 0xFFFFFFFF, 1088752, 15);
$t2 = __loadI32($l0 + 72);
$t3 = __loadI32((($t2 + $l4) & 0xFFFFFFFF));
F668::run(($l2 + 24) & 0xFFFFFFFF, $t3);
F267::run($l2, ($l2 + 24) & 0xFFFFFFFF);
$t4 = __loadI32($l2);
$l5 = $t4;
$t5 = __loadI64($l2 + 8);
$l6 = $t5;
$t6 = __loadI64($l2 + 16);
$l7 = $t6;
$t7 = F74::run($l1, 24, 503607319);
$l8 = $t7;
__storeI64($l8 + 16, $l7);
__storeI64($l8 + 8, $l6);
__storeI32($l8 + 4, 0);
__storeI32($l8, $l5);
$l3 = __add64($l3, -1);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
