<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F633 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = F406::run($l3);
$l5 = $t0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
F78::run(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 2157428637);
$t2 = __loadI64($l4 + 40);
$l7 = $t2;
$t3 = __loadI32($l4 + 24);
$l6 = $t3;
F78::run($l4, 0, 0, 0, 8, $l2, 0, 2157428637);
$t4 = __loadI32($l4);
$l8 = $t4;
$t5 = __loadI64($l4 + 16);
$l9 = $t5;
} while (false);
$l5 = $l5 * (0.45);
__storeI64($l4 + 88, $l7);
__storeI64($l4 + 80, 0);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, $l6);
__storeI64($l4 + 64, $l9);
__storeI64($l4 + 56, 0);
__storeI32($l4 + 52, 0);
__storeI32($l4 + 48, $l8);
$l6 = ($l3 + 5832) & 0xFFFFFFFF;
$l3 = ($l3 + 4992) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l2 === 0);
if ($t6) { break 2; }
$t7 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
F894::run(($l4 + 72) & 0xFFFFFFFF, $t7);
$t8 = F606::run($l1, $l3, $l6, $l5);
F894::run(($l4 + 48) & 0xFFFFFFFF, $t8);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t9 = __loadI64($l4 + 88);
__storeI64($l0 + 16, $t9);
$t10 = __loadI64($l4 + 80);
__storeI64($l0 + 8, $t10);
$t11 = __loadI64($l4 + 72);
__storeI64($l0, $t11);
$t12 = __loadI64($l4 + 48);
__storeI64($l0 + 24, $t12);
$t13 = __loadI64($l4 + 56);
__storeI64($l0 + 32, $t13);
$t14 = __loadI64($l4 + 64);
__storeI64($l0 + 40, $t14);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
