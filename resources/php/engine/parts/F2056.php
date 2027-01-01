<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2056 {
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
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 136, 0);
__storeI64($l3 + 128, 0);
__storeI64($l3 + 120, 0);
do {
do {
$t0 = ($l2 <= 15);
if ($t0) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F970::run(($l3 + 96) & 0xFFFFFFFF, $l1, 44);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l3 + 16) & 0xFFFFFFFF;
$t1 = __loadI64($l3 + 112);
$l5 = $t1;
$t2 = __loadI64($l3 + 104);
$l6 = $t2;
$l7 = $l6;
$t3 = __loadI32($l3 + 96);
$l8 = $t3;
$l2 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t4 = ($l7 === 0);
if ($t4) { break 1; }
F1725::run(($l3 + 8) & 0xFFFFFFFF, $l2, $l1);
$t5 = __loadI328U($l3 + 8);
$t6 = ($t5 === 0);
if ($t6) { break 3; }
$t7 = __loadI328U($l3 + 92);
$t8 = $t7;
if ($t8) { break 2; }
$t9 = F74::run(($l3 + 120) & 0xFFFFFFFF, 80, 1233380763);
__copy($__bloodpdfEngineM, $t9, $l4, 80);
break 3;
} while (false);
F347::run($l8, $l6, $l5);
$t10 = __loadI64($l3 + 136);
__storeI64($l0 + 16, $t10);
$t11 = __loadI64($l3 + 128);
__storeI64($l0 + 8, $t11);
$t12 = __loadI64($l3 + 120);
__storeI64($l0, $t12);
break 4;
} while (false);
F2059::run($l4);
} while (false);
$l7 = __add64($l7, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
