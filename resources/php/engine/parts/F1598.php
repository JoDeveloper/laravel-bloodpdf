<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1598 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = __loadI64($l2 + 152);
$l5 = $t0;
$t1 = __loadI64($l1 + 2304);
$l6 = $t1;
$t2 = !__ltu64($l6, $l5);
if ($t2) { break 1; }
$l7 = ($l1 + 2296) & 0xFFFFFFFF;
F1602::run($l7, __sub64($l5, $l6));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = __loadI64($l1 + 2304);
$t4 = !__ltu64($t3, $l5);
if ($t4) { break 3; }
$t5 = F74::run($l7, 4, 2962238985);
__storeI32($t5, 0);
continue 1;
}
} while (false);
$t6 = !__ltu64($l5, $l6);
if ($t6) { break 1; }
__storeI64($l1 + 2304, $l5);
} while (false);
$t7 = __loadI32($l1 + 2832);
$t8 = __loadI32($l1 + 2836);
$t9 = __loadI328U($l1 + 456);
$t10 = __loadI328U($l1 + 457);
$t11 = __loadI328U($l1 + 458);
$t12 = __loadI328U($l1 + 459);
F1603::run($l0, $l2, ($l1 + 256) & 0xFFFFFFFF, $l3, $l4, $t7, $t8, $t9, $t10, $t11, $t12);
}
}
