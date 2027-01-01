<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F122 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 40, $l4);
__storeI64($l5 + 32, $l3);
__storeI32($l5 + 28, $l2);
__storeI32($l5 + 24, $l1);
do {
do {
$l6 = ($l0 + 920) & 0xFFFFFFFF;
$t0 = F381::run($l6, ($l5 + 24) & 0xFFFFFFFF);
$l7 = $t0;
$t1 = (($l7 & 255) !== 1);
if ($t1) { break 1; }
$l0 = ((__shru64($l7, 32)) & 0xFFFFFFFF);
$t2 = ($l4 < 1);
if ($t2) { break 2; }
F64::run(($l5 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$t3 = __loadI64($l5 + 24);
__storeI64($l5, $t3);
$t4 = __loadI64($l5 + 32);
__storeI64($l5 + 8, $t4);
$t5 = __loadI64($l5 + 40);
$l7 = $t5;
__storeI64($l5 + 16, $l7);
$l8 = ($l0 + 1328) & 0xFFFFFFFF;
$t6 = __loadI32($l0 + 1336);
$l0 = $t6;
do {
do {
$t7 = ($l7 > 0);
if ($t7) { break 1; }
$t8 = ($l7 !== -5764607523034234880);
if ($t8) { break 2; }
} while (false);
F73::run($l5);
} while (false);
$t9 = F74::run($l8, 24, 2950132361);
$l8 = $t9;
$t10 = __loadI64($l5 + 16);
__storeI64($l8 + 16, $t10);
$t11 = __loadI64($l5 + 8);
__storeI64($l8 + 8, $t11);
$t12 = __loadI64($l5);
__storeI64($l8, $t12);
F384::run($l6, $l1, $l2, $l3, $l4, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
return $l0;
}
}
