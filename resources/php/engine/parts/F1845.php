<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1845 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l0);
$l3 = $t1;
do {
$t2 = __loadI64($l0 + 8);
$l4 = $t2;
$l1 = __add64($l4, $l1);
$l1 = (__ltu64($l4, $l1)) ? $l1 : $l4;
$t3 = __loadI64($l0 + 16);
$l5 = $t3;
$t4 = !__ltu64($l5, $l1);
if ($t4) { break 1; }
$l6 = $l5 << (1 & 63);
F138::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, 56, (($l5 < 1)) ? $l1 : ((__ltu64($l6, $l1)) ? $l1 : $l6), 0, 2751369887);
$t5 = __loadI32($l2 + 8);
$l3 = $t5;
$t6 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t6);
__storeI64($l0 + 8, $l4);
__storeI32($l0, $l3);
} while (false);
$t7 = ($l3 === 0);
if ($t7) { break 1; }
$t8 = !__ltu64($l4, $l4);
if ($t8) { break 1; }
$l3 = ($l3 + (__mul32((($l4 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l1 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l4 === $l1);
if ($t9) { break 2; }
do {
$t10 = __loadI328U($l3);
$t11 = ($t10 < 2);
if ($t11) { break 1; }
F292::run($l3);
} while (false);
$l1 = __add64($l1, -1);
$l3 = ($l3 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 8, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
