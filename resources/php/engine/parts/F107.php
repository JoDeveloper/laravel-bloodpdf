<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F107 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI6432U($l0);
F2373::run(($l4 + 24) & 0xFFFFFFFF, $t0, $l1, $l2, 24, 8, $l3);
$t1 = __loadI32($l4 + 24);
$l3 = $t1;
$t2 = __loadI64($l4 + 32);
$l2 = $t2;
$t3 = __loadI64($l4 + 40);
__storeI64($l0 + 16, $t3);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === 0);
if ($t4) { break 2; }
do {
$t5 = __loadI64($l3 + 16);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
do {
$t7 = __loadI64($l3 + 8);
$l1 = $t7;
$t8 = ($l1 !== 0);
if ($t8) { break 1; }
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
$t9 = __loadI32($l3);
F2373::run($l4, $t9, $l1, $l1, 32, 8, 1);
$t10 = __loadI64($l4);
$l1 = $t10;
$t11 = __loadI64($l4 + 8);
$l5 = $t11;
$t12 = __loadI64($l4 + 16);
__storeI64((($l3 + 16) & 0xFFFFFFFF), $t12);
__storeI64((($l3 + 8) & 0xFFFFFFFF), $l5);
__storeI32((($l3 + 4) & 0xFFFFFFFF), 0);
__storeI6432($l3, $l1);
} while (false);
$l2 = __add64($l2, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
