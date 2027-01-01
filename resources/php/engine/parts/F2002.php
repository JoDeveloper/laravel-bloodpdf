<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2002 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l1 + 8);
$l3 = $t0;
$t1 = (((int)(($l3 === 0))) === 0);
if ($t1) { break 1; }
$l4 = 1298624;
break 2;
} while (false);
$t2 = __loadI32($l1);
$l4 = $t2;
$t3 = __loadI64($l1 + 16);
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l3);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l4);
F1923::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l3, 943634705);
$t5 = __loadI32($l2 + 8);
$l4 = $t5;
$t6 = __loadI64($l2 + 16);
$l5 = $t6;
$t7 = __loadI64($l2 + 24);
__storeI64($l1 + 16, $t7);
__storeI64($l1 + 8, $l5);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l4);
} while (false);
__storeI64($l0 + 8, $l3);
__storeI32($l0, $l4);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
