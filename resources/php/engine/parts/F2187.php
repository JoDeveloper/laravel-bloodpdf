<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2187 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l3 = __add64($l3, 1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l3 = __add64($l3, -1);
$t0 = (((int)(($l3 === 0))) === 0);
if ($t0) { break 1; }
$l3 = 0;
$l2 = 0;
$l4 = 1097374;
$l6 = 0;
break 3;
} while (false);
$t1 = __loadI32($l2);
F1857::run($l5, $l1, $t1, $l4);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t2 = __loadI328U($l5);
$t3 = ($t2 === 0);
if ($t3) { continue 1; }
break;
}
$t4 = __loadI64($l5 + 24);
$l6 = $t4;
$t5 = __loadI64($l5 + 16);
$l3 = $t5;
$t6 = __loadI32($l5 + 12);
$l2 = $t6;
$t7 = __loadI32($l5 + 8);
$l4 = $t7;
} while (false);
__storeI32($l0, $l4);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
