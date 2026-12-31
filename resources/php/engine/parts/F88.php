<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F88 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l0 + 24);
$l3 = $t0;
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$t2 = !__ltu64($l3, $l4);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$l5 = $t3;
do {
$t4 = __loadI64($l0 + 16);
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
__storeI64($l2 + 56, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, $l4);
__storeI32($l2 + 56, $l5);
F1638::run(($l2 + 56) & 0xFFFFFFFF, $l4, $l4, 782840609);
$t6 = __loadI32($l2 + 56);
$l5 = $t6;
__storeI32($l0, $l5);
$t7 = __loadI64($l2 + 64);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l2 + 72);
__storeI64($l0 + 16, $t8);
} while (false);
__storeI328((($l5 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
break 2;
} while (false);
F921::run(($l2 + 32) & 0xFFFFFFFF, $l0);
$t9 = __loadI32($l2 + 32);
$t10 = __loadI64($l2 + 40);
$t11 = __loadI64($l2 + 48);
F2165::run(($l2 + 8) & 0xFFFFFFFF, $t9, $t10, $t11, $l3, $l4, $l1);
$t12 = __loadI64($l2 + 24);
$l4 = $t12;
$t13 = __loadI64($l2 + 16);
$l6 = $t13;
$t14 = __loadI32($l2 + 8);
$l1 = $t14;
do {
$t15 = __loadI64($l0 + 16);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = __loadI6432U($l0);
F70::run($t17);
} while (false);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l6);
__storeI32($l0, $l1);
} while (false);
__storeI64($l0 + 24, __add64($l3, 1));
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
