<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1811 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__fill($__bloodpdfEngineM, ($l2 + 24) & 0xFFFFFFFF, 0, 40);
F973::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 32);
__storeI64($l2, $t0);
$t1 = __loadI64($l2 + 40);
__storeI64($l2 + 8, $t1);
$t2 = __loadI64($l2 + 48);
__storeI64($l2 + 16, $t2);
do {
do {
$t3 = __loadI328U($l2 + 56);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI32($l2 + 60);
$l1 = $t5;
do {
$t6 = __loadI64($l2 + 16);
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F61::run($l2);
} while (false);
__storeI32($l0 + 48, 0);
do {
$t8 = __loadI64($l0 + 16);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F61::run($l0);
} while (false);
__storeI64($l0 + 4, 0);
__storeI32($l0, 309776);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
__storeI32($l0 + 52, (($l1 > 1)) ? $l1 : 1);
break 2;
} while (false);
$t10 = __loadI32($l2 + 24);
__storeI32($l0 + 48, $t10);
do {
$t11 = __loadI64($l0 + 16);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F61::run($l0);
} while (false);
$t13 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t13);
$t14 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t14);
$t15 = __loadI64($l2);
__storeI64($l0, $t15);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
