<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2083 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 8);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, 304058);
F316::run(($l4 + 32) & 0xFFFFFFFF, $l3);
$t0 = __loadI64($l4 + 40);
$l3 = $t0;
do {
do {
$t1 = __loadI64($l4 + 48);
$l5 = $t1;
$t2 = ($l5 < 1);
if ($t2) { break 1; }
$l6 = __add64($l3, 18);
$t3 = __ltu64($l5, $l6);
if ($t3) { break 1; }
$t4 = __loadI32($l4 + 32);
$l7 = ($t4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI64(0 + 269369);
__storeI64($l7, $t5);
$t6 = __loadI64(0 + 269377);
__storeI64($l7 + 8, $t6);
$t7 = __loadI3216U(0 + 269385);
__storeI3216($l7 + 16, $t7);
__storeI64($l4 + 40, $l6);
break 2;
} while (false);
__storeI64($l4 + 72, $l5);
__storeI64($l4 + 64, $l3);
$t8 = __loadI64($l4 + 32);
__storeI64($l4 + 56, $t8);
F301::run(($l4 + 8) & 0xFFFFFFFF, (($l4 + 56) & 0xFFFFFFFF), 269369, 18, 2949002701);
$t9 = __loadI64($l4 + 24);
__storeI64($l4 + 48, $t9);
$t10 = __loadI64($l4 + 16);
__storeI64($l4 + 40, $t10);
$t11 = __loadI64($l4 + 8);
__storeI64($l4 + 32, $t11);
} while (false);
__storeI328($l0, 0);
__storeI64($l0 + 56, $l1);
$t12 = __loadI64($l4 + 32);
__storeI64($l0 + 32, $t12);
$t13 = __loadI64($l4 + 40);
__storeI64($l0 + 40, $t13);
$t14 = __loadI64($l4 + 48);
__storeI64($l0 + 48, $t14);
__storeI328($l0 + 64, ($l2 & 1) ? 0 : 2);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
