<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2066 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l0 + 5672);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 5664);
$l6 = $t2;
do {
$t3 = __loadI64($l0 + 5680);
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l6);
F698::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1859549491);
$t5 = __loadI32($l4 + 8);
$l6 = $t5;
$t6 = __loadI64($l4 + 16);
$l5 = $t6;
$t7 = __loadI64($l4 + 24);
__storeI64($l0 + 5680, $t7);
__storeI64($l0 + 5672, $l5);
__storeI32($l0 + 5668, 0);
__storeI32($l0 + 5664, $l6);
} while (false);
F2067::run(($l6 + 280) & 0xFFFFFFFF, $l6, ($l0 + 3440) & 0xFFFFFFFF, ($l0 + 3376) & 0xFFFFFFFF, $l1, $l2, $l3);
F1054::run($l6);
break 2;
} while (false);
F2067::run(($l0 + 3088) & 0xFFFFFFFF, ($l0 + 2808) & 0xFFFFFFFF, ($l0 + 3440) & 0xFFFFFFFF, ($l0 + 3376) & 0xFFFFFFFF, $l1, $l2, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
