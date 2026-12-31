<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1250 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = !__ltu64($l3, $l2);
if ($t0) { break 1; }
$l5 = __sub64($l2, $l3);
$l8 = ($l1 + (__mul32((($l3 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
$l6 = 0;
$l7 = 0;
$l1 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === $l3);
if ($t1) { break 2; }
do {
$t2 = __ltu64($l3, $l6);
if ($t2) { break 1; }
F180::run($l4, $l7, $l3, $l6, 96, 1063451357);
$t3 = __loadI32($l4);
$l7 = $t3;
$t4 = __loadI64($l4 + 8);
$l6 = $t4;
} while (false);
__copy($__bloodpdfEngineM, ($l7 + $l1) & 0xFFFFFFFF, ($l8 + $l1) & 0xFFFFFFFF, 96);
$l1 = ($l1 + 96) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
