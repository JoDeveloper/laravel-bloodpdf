<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1538 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = __add64($l2, 1);
$l1 = ($l1 + 4294967184) & 0xFFFFFFFF;
$l3 = ($l0 + 8) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l2 = __add64($l2, -1);
$t0 = (((int)(($l2 === 0))) === 0);
if ($t0) { break 1; }
$l1 = 0;
break 3;
} while (false);
$l4 = ($l1 + 112) & 0xFFFFFFFF;
$l5 = ($l1 + 112) & 0xFFFFFFFF;
$l1 = $l5;
$t1 = __loadI328U($l4);
$t2 = ($t1 !== 11);
if ($t2) { continue 1; }
break;
}
$t3 = __loadI64($l5 + 24);
__storeI64($l3 + 16, $t3);
$t4 = __loadI64($l5 + 8);
__storeI64($l3, $t4);
$t5 = __loadI64($l5 + 16);
__storeI64($l3 + 8, $t5);
$t6 = __loadI328U($l5 + 32);
$l1 = $t6;
do {
do {
$t7 = __loadI64($l0 + 24);
$l2 = $t7;
$t8 = ($l2 > 0);
if ($t8) { break 1; }
$t9 = ($l2 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run($l3);
} while (false);
__storeI328($l0 + 32, $l1);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
}
}
