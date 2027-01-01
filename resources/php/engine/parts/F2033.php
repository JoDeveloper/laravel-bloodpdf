<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2033 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l1 <= 3999);
if ($t0) { break 1; }
F1555::run(($l3 + 8) & 0xFFFFFFFF, $l1);
$t1 = __loadI64($l3 + 24);
$l4 = $t1;
$t2 = __loadI64($l3 + 16);
$l5 = $t2;
$t3 = __loadI32($l3 + 12);
$l1 = $t3;
$t4 = __loadI32($l3 + 8);
$l2 = $t4;
break 2;
} while (false);
$l4 = 0;
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 0);
__storeI64($l3 + 56, 0);
$l6 = ($l2 & 1) ? 0 : 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t5 = ($l4 === 13);
if ($t5) { break 1; }
$l7 = ((($l4 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t6 = __loadI3216U((($l7 + 1228480) & 0xFFFFFFFF));
$l2 = $t6;
$l8 = ($l7 + 1093164) & 0xFFFFFFFF;
$l9 = ($l7 + 1093165) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l1 < $l2);
if ($t7) { break 3; }
$t8 = __loadI328U($l8);
F99::run(($l3 + 56) & 0xFFFFFFFF, $t8 | $l6);
do {
$t9 = __loadI328U($l9);
$l7 = $t9;
$t10 = ($l7 === 32);
if ($t10) { break 1; }
F99::run(($l3 + 56) & 0xFFFFFFFF, $l7 | $l6);
} while (false);
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F267::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
$t11 = __loadI64($l3 + 48);
$l4 = $t11;
$t12 = __loadI64($l3 + 40);
$l5 = $t12;
$t13 = __loadI32($l3 + 36);
$l1 = $t13;
$t14 = __loadI32($l3 + 32);
$l2 = $t14;
break 3;
} while (false);
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
