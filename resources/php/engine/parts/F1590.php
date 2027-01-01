<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1590 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l0);
$l3 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$l5 = __add64($l4, 8);
$t2 = __loadI64($l0 + 16);
$l6 = $t2;
$t3 = !__ltu64($l6, $l5);
if ($t3) { break 1; }
$l7 = $l6 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l4, $l6, $l4, (__ltu64($l7, $l5)) ? $l5 : $l7, 1, 3483200809);
$t4 = __loadI32($l2 + 8);
$l3 = $t4;
$t5 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
