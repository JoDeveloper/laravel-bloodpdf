<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1034 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l0 + 8);
$l4 = $t0;
$l5 = 32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l4 === 0);
if ($t1) { break 2; }
$t2 = __loadI32($l0);
$l6 = $t2;
F1030::run(($l3 + 4) & 0xFFFFFFFF, ($l6 + $l5) & 0xFFFFFFFF, $l1, $l2);
do {
$t3 = __loadI64($l0 + 16);
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l3 + 8, 0);
__storeI64($l3 + 24, 0);
__storeI32($l3 + 8, $l6);
$t5 = __loadI64($l0 + 8);
$l7 = $t5;
__storeI64($l3 + 16, $l7);
F1035::run(($l3 + 8) & 0xFFFFFFFF, $l7, $l7, 3898545973);
$t6 = __loadI32($l3 + 8);
$l6 = $t6;
__storeI32($l0, $l6);
$t7 = __loadI64($l3 + 16);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t8);
} while (false);
$t9 = __loadI32($l3 + 4);
__storeI32((($l6 + $l5) & 0xFFFFFFFF), $t9);
$l4 = __add64($l4, -1);
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
