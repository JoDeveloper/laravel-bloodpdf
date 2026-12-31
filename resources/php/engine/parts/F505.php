<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F505 {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 8);
$l3 = $t0;
$l4 = __mul32((($l3 & 0xFFFFFFFF)), 24);
$t1 = __loadI64($l1 + 16);
$l5 = $t1;
$t2 = __loadI64($l0 + 80);
$l6 = $t2;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l6 === 0);
if ($t3) { break 2; }
F520::run(($l2 + 64) & 0xFFFFFFFF, 22);
__storeI64($l2 + 56, 0);
__storeI64($l2 + 48, 15);
__storeI32($l2 + 44, 0);
__storeI32($l2 + 40, 301646);
F89::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF);
$t4 = __loadI32($l0 + 72);
$t5 = __loadI32((($t4 + $l7) & 0xFFFFFFFF));
F824::run(($l2 + 64) & 0xFFFFFFFF, $t5);
F567::run(($l2 + 16) & 0xFFFFFFFF, ($l2 + 64) & 0xFFFFFFFF);
$t6 = __loadI32($l1);
$l8 = $t6;
$t7 = __loadI64($l2 + 32);
$l9 = $t7;
$t8 = __loadI64($l2 + 24);
$l10 = $t8;
$t9 = __loadI32($l2 + 16);
$l11 = $t9;
do {
$t10 = __ltu64($l3, $l5);
if ($t10) { break 1; }
F68::run($l2, $l8, $l3, $l5, 24, 503607319);
$t11 = __loadI32($l2);
$l8 = $t11;
$t12 = __loadI64($l2 + 8);
$l5 = $t12;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l5);
__storeI32($l1, $l8);
} while (false);
$l8 = ($l8 + $l4) & 0xFFFFFFFF;
__storeI32($l8, $l11);
$l3 = __add64($l3, 1);
__storeI64($l1 + 8, $l3);
__storeI64((($l8 + 16) & 0xFFFFFFFF), $l9);
__storeI64((($l8 + 8) & 0xFFFFFFFF), $l10);
__storeI32((($l8 + 4) & 0xFFFFFFFF), 0);
$l6 = __add64($l6, -1);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
