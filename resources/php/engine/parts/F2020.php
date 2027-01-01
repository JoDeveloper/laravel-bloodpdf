<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2020 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = F381::run($l0, $l1);
$t1 = (($t0 & 255) !== 0);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l4 = $t2;
__storeI64($l3 + 24, $l4);
$t3 = __loadI64($l1 + 8);
__storeI64($l3 + 16, $t3);
$t4 = __loadI64($l1);
__storeI64($l3 + 8, $t4);
do {
do {
$t5 = ($l4 > 0);
if ($t5) { break 1; }
$t6 = ($l4 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F73::run(($l3 + 8) & 0xFFFFFFFF);
$t7 = __loadI64($l3 + 24);
$l4 = $t7;
} while (false);
$t8 = __loadI32($l3 + 8);
$t9 = __loadI32($l3 + 12);
$t10 = __loadI64($l3 + 16);
F384::run($l0, $t8, $t9, $t10, $l4, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
