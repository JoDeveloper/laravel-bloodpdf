<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2082 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
__storeI64($l3, $l4);
$t0 = F2068::run($l1, $l2, $l3, 1);
$l3 = $t0;
__storeI328($l0, 0);
$t1 = __loadI64($l5);
__storeI64($l0 + 32, $t1);
$t2 = __loadI64($l5 + 8);
__storeI64($l0 + 40, $t2);
$t3 = __loadI64($l5 + 16);
$l2 = $t3;
__storeI64($l0 + 48, $l2);
$l5 = $l3 & 255;
do {
do {
$t4 = ($l2 > 0);
if ($t4) { break 1; }
$t5 = ($l2 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F179::run(($l0 + 32) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 64, $l5);
__storeI64($l0 + 56, $l4);
}
}
