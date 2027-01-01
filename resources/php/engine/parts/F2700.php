<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2700 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F2702::run($l0, $l1, $l2, $l3, $l4, $l5);
do {
$t0 = __loadI328U($l0);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 56);
$l5 = $t2;
__storeI64($l7 + 40, $l5);
$t3 = __loadI64($l0 + 48);
__storeI64($l7 + 32, $t3);
$t4 = __loadI64($l0 + 40);
__storeI64($l7 + 24, $t4);
$l3 = ($l0 + 40) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t5 = __loadI328U($l0 + 72);
$t6 = ($t5 + 4294967285) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 3; } elseif ($t6 === 2) { break 1; } else { break 3; }
} while (false);
$t7 = ($l5 < 1);
if ($t7) { break 4; }
break 3;
} while (false);
$t8 = ($l5 >= 1);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = __loadI64($l7 + 40);
__storeI64($l7 + 16, $t9);
$t10 = __loadI64($l7 + 32);
__storeI64($l7 + 8, $t10);
$t11 = __loadI64($l7 + 24);
__storeI64($l7, $t11);
break 3;
} while (false);
F64::run(($l7 + 24) & 0xFFFFFFFF);
} while (false);
$t12 = __loadI64($l6 + 16);
$l5 = $t12;
__storeI64($l7 + 16, $l5);
$t13 = __loadI64($l6 + 8);
__storeI64($l7 + 8, $t13);
$t14 = __loadI64($l6);
__storeI64($l7, $t14);
do {
$t15 = ($l5 > 0);
if ($t15) { break 1; }
$t16 = ($l5 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F73::run($l7);
} while (false);
$t17 = __loadI64($l7 + 16);
__storeI64($l3 + 16, $t17);
$t18 = __loadI64($l7 + 8);
__storeI64($l3 + 8, $t18);
$t19 = __loadI64($l7);
__storeI64($l3, $t19);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
}
}
