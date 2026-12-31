<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F536 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l1 + 2256) & 0xFFFFFFFF;
do {
do {
$t0 = __loadI64($l2 + 152);
$l7 = $t0;
$t1 = __loadI64($l1 + 2264);
$l8 = $t1;
$t2 = !__ltu64($l8, $l7);
if ($t2) { break 1; }
F555::run($l6, __sub64($l7, $l8));
$t3 = __loadI64($l1 + 2264);
$l8 = $t3;
$l7 = (__ltu64($l7, $l8)) ? $l8 : $l7;
$l9 = ((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t4 = __loadI64($l1 + 2272);
$l10 = $t4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l7 === $l8);
if ($t5) { break 3; }
$t6 = __loadI32($l6);
$l11 = $t6;
do {
$t7 = __ltu64($l8, $l10);
if ($t7) { break 1; }
F68::run($l5, $l11, $l8, $l10, 4, 2962238985);
$t8 = __loadI32($l5);
$l11 = $t8;
$t9 = __loadI64($l5 + 8);
$l10 = $t9;
__storeI64($l1 + 2256, 0);
__storeI64($l1 + 2272, $l10);
__storeI32($l1 + 2256, $l11);
} while (false);
$l8 = __add64($l8, 1);
__storeI64($l1 + 2264, $l8);
__storeI32((($l11 + $l9) & 0xFFFFFFFF), 0);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t10 = !__ltu64($l7, $l8);
if ($t10) { break 1; }
$t11 = __loadI32($l6);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI64($l6 + 8);
$t14 = !__ltu64($l7, $t13);
if ($t14) { break 1; }
__storeI64($l1 + 2264, $l7);
} while (false);
$t15 = __loadI328U($l1 + 456);
$t16 = __loadI328U($l1 + 457);
$t17 = __loadI328U($l1 + 458);
$t18 = __loadI328U($l1 + 459);
F556::run($l0, $l2, ($l1 + 256) & 0xFFFFFFFF, $l3, $l4, $t15, $t16, $t17, $t18);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
