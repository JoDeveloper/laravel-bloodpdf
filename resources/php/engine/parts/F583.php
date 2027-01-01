<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F583 {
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
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI64($l1 + 8);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
F78::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, $l5, 0, 1787710321);
$t2 = __loadI32($l2 + 8);
$l3 = $t2;
$t3 = __loadI64($l2 + 24);
$l4 = $t3;
} while (false);
__storeI64($l2 + 152, $l4);
__storeI64($l2 + 144, 0);
__storeI32($l2 + 140, 0);
__storeI32($l2 + 136, $l3);
$t4 = __loadI64($l1 + 16);
$l6 = $t4;
$l4 = $l5;
$t5 = __loadI32($l1);
$l7 = $t5;
$l1 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l4 === 0);
if ($t6) { break 2; }
__copy($__bloodpdfEngineM, ($l2 + 32) & 0xFFFFFFFF, $l1, 104);
do {
$t7 = ($l6 !== 0);
if ($t7) { break 1; }
F332::run(($l2 + 32) & 0xFFFFFFFF);
} while (false);
$t8 = F283::run(($l2 + 136) & 0xFFFFFFFF, 112, 1787710321);
$l3 = $t8;
__storeI328($l3, 1);
__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 104);
$t9 = __loadI64($l2 + 144);
__storeI64($l2 + 144, __add64($t9, 1));
$l4 = __add64($l4, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t10 = __loadI64(0 + 1298136);
$l4 = $t10;
$l8 = $l4 & 4294967295;
__storeI64(0 + 1298136, ((($l8 === 4294967295)) ? 4294967295 : (__add64($l8, 1))) | ($l4 & -4294967296));
F154::run($l7, ($l7) ? ((($l6 === 0)) ? $l5 : 0) : $l5, $l6);
__storeI6432(0 + 1298136, $l4);
$t11 = __loadI64($l2 + 136);
__storeI64($l0, $t11);
$t12 = __loadI64($l2 + 144);
__storeI64($l0 + 8, $t12);
$t13 = __loadI64($l2 + 152);
__storeI64($l0 + 16, $t13);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
